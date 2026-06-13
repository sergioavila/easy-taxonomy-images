<?php
/**
 * Tests for eti_sanitize_image_url() in lib/sanitize.php.
 *
 * @covers eti_sanitize_image_url
 */

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class SanitizeImageUrlTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        eti_reset_test_globals();
    }

    public function test_sanitize_image_url_function_exists(): void
    {
        $this->assertTrue(
            function_exists('eti_sanitize_image_url'),
            'Developer must implement eti_sanitize_image_url() in lib/sanitize.php'
        );
    }

    #[DataProvider('dangerousUrlProvider')]
    public function test_rejects_dangerous_protocols(string $url): void
    {
        if (!function_exists('eti_sanitize_image_url')) {
            $this->markTestSkipped('eti_sanitize_image_url() not implemented yet.');
        }

        $sanitized = eti_sanitize_image_url($url);

        $this->assertSame('', $sanitized, "Dangerous URL must be rejected: {$url}");
        $this->assertStringNotContainsString('javascript:', strtolower($sanitized));
        $this->assertStringNotContainsString('data:', strtolower($sanitized));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function dangerousUrlProvider(): iterable
    {
        yield 'javascript lowercase' => ['javascript:alert(document.cookie)'];
        yield 'javascript mixed case' => ['JavaScript:alert(1)'];
        yield 'javascript with leading spaces' => ['  javascript:alert(1)'];
        yield 'data uri html' => ['data:text/html,<script>alert(1)</script>'];
        yield 'data uri base64' => ['data:image/png;base64,iVBORw0KGgo='];
        yield 'vbscript' => ['vbscript:msgbox(1)'];
        yield 'file protocol' => ['file:///etc/passwd'];
        yield 'protocol-relative with script injection' => ['//evil.example.com/xss.svg" onload="alert(1)'];
    }

    #[DataProvider('validUrlProvider')]
    public function test_accepts_valid_http_https_urls(string $url, string $expected): void
    {
        if (!function_exists('eti_sanitize_image_url')) {
            $this->markTestSkipped('eti_sanitize_image_url() not implemented yet.');
        }

        $sanitized = eti_sanitize_image_url($url);

        $this->assertSame($expected, $sanitized);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function validUrlProvider(): iterable
    {
        yield 'https absolute' => [
            'https://example.com/wp-content/uploads/2024/photo.jpg',
            'https://example.com/wp-content/uploads/2024/photo.jpg',
        ];
        yield 'http absolute' => [
            'http://cdn.example.org/images/logo.png',
            'http://cdn.example.org/images/logo.png',
        ];
        yield 'https with query string' => [
            'https://images.example.com/thumb?w=150&h=150',
            'https://images.example.com/thumb?w=150&h=150',
        ];
    }

    public function test_empty_string_returns_empty(): void
    {
        if (!function_exists('eti_sanitize_image_url')) {
            $this->markTestSkipped('eti_sanitize_image_url() not implemented yet.');
        }

        $this->assertSame('', eti_sanitize_image_url(''));
    }

    public function test_rejects_url_without_scheme(): void
    {
        if (!function_exists('eti_sanitize_image_url')) {
            $this->markTestSkipped('eti_sanitize_image_url() not implemented yet.');
        }

        $this->assertSame('', eti_sanitize_image_url('/wp-content/uploads/image.jpg'));
    }
}
