<?php
/**
 * Tests nonce and capability enforcement on settings save.
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SettingsSaveSecurityTest extends TestCase
{
    private EASY_TAX_IMAGES $plugin;

    protected function setUp(): void
    {
        parent::setUp();
        eti_reset_test_globals();

        $_POST = [];
        $_GET  = [];

        require_once ETI_PLUGIN_FILE;
        $this->plugin = EASY_TAX_IMAGES::instance();
    }

    protected function tearDown(): void
    {
        $_POST = [];
        $_GET  = [];
        parent::tearDown();
    }

    public function test_does_not_save_options_without_valid_nonce(): void
    {
        $GLOBALS['eti_test_admin_referer_valid'] = false;
        $GLOBALS['eti_test_current_user_can']['manage_options'] = true;

        $_POST = [
            'option_page' => 'easy-tax-images-settings',
            'eti_options'   => [
                'excluded_taxonomies_featured' => ['category' => 'category'],
            ],
        ];

        $this->plugin->admin_init();

        $this->assertArrayNotHasKey('eti_options', $GLOBALS['eti_test_options']);
        $this->assertSame([], $GLOBALS['eti_test_update_option_calls']);
    }

    public function test_does_not_save_options_without_manage_options_capability(): void
    {
        $GLOBALS['eti_test_admin_referer_valid'] = true;
        $GLOBALS['eti_test_current_user_can']['manage_options'] = false;

        $_POST = [
            'option_page' => 'easy-tax-images-settings',
            '_wpnonce'    => 'valid-nonce',
            'eti_options'   => [
                'default_featured_image' => 'https://example.com/evil.jpg',
            ],
        ];

        $this->plugin->admin_init();

        $this->assertArrayNotHasKey('eti_options', $GLOBALS['eti_test_options']);
        $this->assertSame([], $GLOBALS['eti_test_update_option_calls']);
    }

    public function test_register_setting_uses_sanitize_callback_for_eti_options(): void
    {
        if (!method_exists($this->plugin, 'register_plugin_settings')) {
            $this->markTestSkipped('register_plugin_settings() hook not implemented yet.');
        }

        $this->plugin->register_plugin_settings();

        $this->assertArrayHasKey('eti_options', $GLOBALS['eti_test_registered_settings']);
        $args = $GLOBALS['eti_test_registered_settings']['eti_options']['args'];
        $this->assertArrayHasKey('sanitize_callback', $args);
        $this->assertTrue(is_callable($args['sanitize_callback']));
    }

    public function test_save_taxonomy_image_sanitizes_posted_urls(): void
    {
        if (!function_exists('eti_sanitize_image_url')) {
            $this->markTestSkipped('eti_sanitize_image_url() not implemented yet.');
        }

        $_POST = [
            'taxonomy_featured_image' => 'javascript:alert(1)',
            'taxonomy_cover_image'    => 'https://example.com/cover.png',
        ];

        $this->plugin->save_taxonomy_image(99);

        $this->assertSame('', get_option('taxonomy_featured_image_99'));
        $this->assertSame('https://example.com/cover.png', get_option('taxonomy_cover_image_99'));
    }

    public function test_admin_init_does_not_call_update_option_directly_when_using_register_setting(): void
    {
        $source = file_get_contents(ETI_PLUGIN_FILE);
        $this->assertNotFalse($source);

        // After hardening, raw update_option in admin_init must be removed.
        $this->assertDoesNotMatchRegularExpression(
            '/admin_init\s*\([^)]*\)\s*\{[^}]*update_option\s*\(\s*[\'"]eti_options[\'"]/s',
            $source,
            'admin_init must not call update_option("eti_options") directly; use register_setting instead.'
        );
    }
}
