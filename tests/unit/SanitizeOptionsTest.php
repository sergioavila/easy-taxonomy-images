<?php
/**
 * Tests for eti_sanitize_options() in lib/sanitize.php.
 *
 * @covers eti_sanitize_options
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SanitizeOptionsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        eti_reset_test_globals();
        $GLOBALS['eti_test_taxonomies'] = ['category', 'post_tag', 'product_cat', 'custom_tax'];
    }

    public function test_sanitize_options_function_exists(): void
    {
        $this->assertTrue(
            function_exists('eti_sanitize_options'),
            'Developer must implement eti_sanitize_options() in lib/sanitize.php'
        );
    }

    public function test_keeps_valid_taxonomy_slugs_in_excluded_arrays(): void
    {
        if (!function_exists('eti_sanitize_options')) {
            $this->markTestSkipped('eti_sanitize_options() not implemented yet.');
        }

        $input = [
            'excluded_taxonomies_featured' => [
                'category' => 'category',
                'post_tag' => 'post_tag',
            ],
            'excluded_taxonomies_cover' => [
                'product_cat' => 'product_cat',
            ],
        ];

        $sanitized = eti_sanitize_options($input);

        $this->assertArrayHasKey('category', $sanitized['excluded_taxonomies_featured']);
        $this->assertArrayHasKey('post_tag', $sanitized['excluded_taxonomies_featured']);
        $this->assertArrayHasKey('product_cat', $sanitized['excluded_taxonomies_cover']);
    }

    public function test_removes_invalid_taxonomy_slugs(): void
    {
        if (!function_exists('eti_sanitize_options')) {
            $this->markTestSkipped('eti_sanitize_options() not implemented yet.');
        }

        $input = [
            'excluded_taxonomies_featured' => [
                'category'        => 'category',
                'fake_taxonomy'   => 'fake_taxonomy',
                '<script>alert(1)</script>' => '<script>alert(1)</script>',
            ],
            'excluded_taxonomies_cover' => [
                'not_a_real_tax' => 'not_a_real_tax',
            ],
        ];

        $sanitized = eti_sanitize_options($input);

        $this->assertArrayHasKey('category', $sanitized['excluded_taxonomies_featured']);
        $this->assertArrayNotHasKey('fake_taxonomy', $sanitized['excluded_taxonomies_featured']);
        $this->assertArrayNotHasKey('<script>alert(1)</script>', $sanitized['excluded_taxonomies_featured']);
        $this->assertSame([], $sanitized['excluded_taxonomies_cover']);
    }

    public function test_sanitizes_default_featured_image_url(): void
    {
        if (!function_exists('eti_sanitize_options')) {
            $this->markTestSkipped('eti_sanitize_options() not implemented yet.');
        }

        $input = [
            'default_featured_image' => 'javascript:alert(1)',
        ];

        $sanitized = eti_sanitize_options($input);

        $this->assertSame('', $sanitized['default_featured_image']);
    }

    public function test_sanitizes_default_cover_image_url(): void
    {
        if (!function_exists('eti_sanitize_options')) {
            $this->markTestSkipped('eti_sanitize_options() not implemented yet.');
        }

        $input = [
            'default_cover_image' => 'https://example.com/cover.jpg',
        ];

        $sanitized = eti_sanitize_options($input);

        $this->assertSame('https://example.com/cover.jpg', $sanitized['default_cover_image']);
    }

    public function test_rejects_data_uri_in_default_images(): void
    {
        if (!function_exists('eti_sanitize_options')) {
            $this->markTestSkipped('eti_sanitize_options() not implemented yet.');
        }

        $input = [
            'default_featured_image' => 'data:image/svg+xml,<svg onload=alert(1)>',
            'default_cover_image'    => 'data:text/html,<img src=x onerror=alert(1)>',
        ];

        $sanitized = eti_sanitize_options($input);

        $this->assertSame('', $sanitized['default_featured_image']);
        $this->assertSame('', $sanitized['default_cover_image']);
    }
}
