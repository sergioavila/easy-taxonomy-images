<?php
/**
 * Client-side URL validation test cases for assets/js/eti-admin.js.
 *
 * No JS test runner exists in this plugin. These PHPUnit tests document the
 * expected behavior of the client-side validator and mirror its rules in PHP
 * so the Developer can keep server and client validation aligned.
 *
 * Manual browser verification checklist (eti-admin.js):
 * 1. Typing javascript:alert(1) into .eti_image_url and blurring rejects/clears the field.
 * 2. Typing data:text/html,... into .eti_image_url and blurring rejects/clears the field.
 * 3. Pasting https://example.com/image.jpg is accepted and preview img src updates.
 * 4. wp_localize_script placeholder URLs must never contain unescaped quotes or script.
 * 5. Remove-image uses eti.cover_placeholder for cover fields, eti.featured_placeholder for featured.
 * 6. Quick-edit cover column reads .cover_thumb img, not .thumb img.
 */

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class JsUrlValidationTestCases extends TestCase
{
    /**
     * Mirror of the expected eti_is_valid_image_url() logic in eti-admin.js.
     * Developer should keep JS and this reference implementation in sync.
     */
    private static function clientUrlValidator(string $url): bool
    {
        $url = trim($url);

        if ($url === '') {
            return true;
        }

        $parsed = wp_parse_url($url);
        if ($parsed === false || empty($parsed['scheme'])) {
            return false;
        }

        $scheme = strtolower((string) $parsed['scheme']);

        return in_array($scheme, ['http', 'https'], true);
    }

    #[DataProvider('clientRejectsProvider')]
    public function test_client_validator_rejects_dangerous_urls(string $url): void
    {
        $this->assertFalse(
            self::clientUrlValidator($url),
            "Client validator must reject: {$url}"
        );
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function clientRejectsProvider(): iterable
    {
        yield 'javascript' => ['javascript:alert(1)'];
        yield 'data uri' => ['data:text/html,<script>alert(1)</script>'];
        yield 'vbscript' => ['vbscript:msgbox(1)'];
        yield 'relative path' => ['/wp-content/uploads/x.jpg'];
        yield 'missing scheme' => ['//example.com/image.png'];
    }

    #[DataProvider('clientAcceptsProvider')]
    public function test_client_validator_accepts_http_https(string $url): void
    {
        $this->assertTrue(
            self::clientUrlValidator($url),
            "Client validator must accept: {$url}"
        );
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function clientAcceptsProvider(): iterable
    {
        yield 'https' => ['https://example.com/wp-content/uploads/photo.jpg'];
        yield 'http' => ['http://cdn.example.org/logo.png'];
        yield 'empty is allowed' => [''];
    }

    public function test_localized_placeholder_urls_must_be_safe_for_js_context(): void
    {
        eti_reset_test_globals();
        $GLOBALS['eti_test_options']['eti_options'] = [
            'default_featured_image' => 'https://example.com/featured.jpg',
            'default_cover_image'    => 'https://example.com/cover.jpg',
        ];

        require_once ETI_PLUGIN_FILE;
        $plugin = EASY_TAX_IMAGES::instance();

        $featured = $plugin->placeholder('taxonomy_featured_image');
        $cover    = $plugin->placeholder('taxonomy_cover_image');

        foreach ([$featured, $cover] as $url) {
            $this->assertStringNotContainsString('"', (string) $url);
            $this->assertStringNotContainsString("'", (string) $url);
            $this->assertStringNotContainsString('</script>', strtolower((string) $url));
            $this->assertStringNotContainsString('javascript:', strtolower((string) $url));
        }
    }

    public function test_quick_edit_cover_selector_uses_cover_thumb_column(): void
    {
        $js = file_get_contents(ETI_PLUGIN_DIR . 'assets/js/eti-admin.js');
        $this->assertNotFalse($js);

        $this->assertStringContainsString(
            '.cover_thumb img',
            $js,
            'Quick-edit cover image must read from .cover_thumb img, not .thumb img.'
        );
    }

    public function test_remove_image_uses_correct_placeholder_per_field(): void
    {
        $js = file_get_contents(ETI_PLUGIN_DIR . 'assets/js/eti-admin.js');
        $this->assertNotFalse($js);

        $this->assertStringContainsString(
            'cover_placeholder',
            $js,
            'Cover image removal must use eti.cover_placeholder.'
        );
    }
}
