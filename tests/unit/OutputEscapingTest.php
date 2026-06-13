<?php
/**
 * Tests that stored malicious image URLs are escaped on output.
 *
 * Covers display_images(), list-table columns, and admin form rendering.
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class OutputEscapingTest extends TestCase
{
    private const XSS_PAYLOAD = 'javascript:alert(String.fromCharCode(88,83,83))';

    private EASY_TAX_IMAGES $plugin;

    protected function setUp(): void
    {
        parent::setUp();
        eti_reset_test_globals();

        require_once ETI_PLUGIN_FILE;
        $this->plugin = EASY_TAX_IMAGES::instance();
    }

    public function test_display_images_escapes_malicious_stored_url(): void
    {
        $term_id = 42;
        $GLOBALS['eti_test_options']['taxonomy_featured_image_' . $term_id] = self::XSS_PAYLOAD;

        ob_start();
        $this->plugin->display_images($term_id, 'full', null, true, 'taxonomy_featured_image');
        $output = ob_get_clean();

        $this->assertStringNotContainsString('javascript:', strtolower($output));
        $this->assertDoesNotMatchRegularExpression('/onerror\s*=/i', $output);
        $this->assertStringNotContainsString('alert(', $output);
    }

    public function test_display_images_escapes_attr_values(): void
    {
        $term_id = 43;
        $GLOBALS['eti_test_options']['taxonomy_featured_image_' . $term_id] = 'https://example.com/safe.jpg';

        $attrs = [
            'alt'   => '"><script>alert(1)</script>',
            'class' => '"><img src=x onerror=alert(1)>',
            'title' => '" onmouseover="alert(1)',
        ];

        ob_start();
        $this->plugin->display_images($term_id, 'full', $attrs, true, 'taxonomy_featured_image');
        $output = ob_get_clean();

        $this->assertStringNotContainsString('<script>', $output);
        $this->assertStringNotContainsString('onerror=', strtolower($output));
        $this->assertStringNotContainsString('onmouseover=', strtolower($output));
        // Attribute values must be entity-encoded, not injected raw.
        $this->assertStringContainsString(esc_attr($attrs['alt']), $output);
        $this->assertStringNotContainsString($attrs['alt'], $output);
    }

    public function test_taxonomy_column_featured_escapes_img_src(): void
    {
        $term_id = 44;
        $GLOBALS['eti_test_options']['taxonomy_featured_image_' . $term_id] = self::XSS_PAYLOAD;

        $output = $this->plugin->taxonomy_column_featured('', 'thumb', $term_id);

        $this->assertStringNotContainsString('javascript:', strtolower($output));
        $this->assertStringNotContainsString('src="' . self::XSS_PAYLOAD . '"', $output);
    }

    public function test_taxonomy_column_cover_escapes_img_src(): void
    {
        $term_id = 45;
        $GLOBALS['eti_test_options']['taxonomy_cover_image_' . $term_id] = self::XSS_PAYLOAD;

        $output = $this->plugin->taxonomy_column_cover('', 'cover_thumb', $term_id);

        $this->assertStringNotContainsString('javascript:', strtolower($output));
        $this->assertStringNotContainsString('src="' . self::XSS_PAYLOAD . '"', $output);
    }

    public function test_edit_taxonomy_field_featured_escapes_value_attribute(): void
    {
        $term_id = 46;
        $malicious = '"><img src=x onerror=alert(1)>';
        $GLOBALS['eti_test_options']['taxonomy_featured_image_' . $term_id] = $malicious;

        $term = (object) ['term_id' => $term_id];

        ob_start();
        $this->plugin->edit_taxonomy_field_featured($term);
        $output = ob_get_clean();

        $this->assertStringNotContainsString('value="' . $malicious . '"', $output);
        $this->assertStringNotContainsString('onerror=', strtolower($output));
    }

    public function test_admin_page_escapes_default_image_urls(): void
    {
        $GLOBALS['eti_test_options']['eti_options'] = [
            'default_featured_image' => self::XSS_PAYLOAD,
            'default_cover_image'    => 'data:text/html,<script>alert(1)</script>',
        ];

        ob_start();
        include ETI_PLUGIN_DIR . 'lib/admin-page.php';
        $output = ob_get_clean();

        $this->assertStringNotContainsString('src="' . self::XSS_PAYLOAD . '"', $output);
        $this->assertStringNotContainsString('javascript:', strtolower($output));
        $this->assertStringNotContainsString('data:text/html', strtolower($output));
    }
}
