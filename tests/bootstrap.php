<?php
/**
 * PHPUnit bootstrap for Easy Taxonomy Images security tests.
 *
 * Provides minimal WordPress function stubs so unit tests can run without
 * a full WordPress installation. Integration tests against a live WP install
 * should use the official wordpress-develop test suite instead.
 */

declare(strict_types=1);

define('ABSPATH', __DIR__ . '/../');
define('ETI_PLUGIN_FILE', dirname(__DIR__) . '/easy-taxonomy-images.php');
define('ETI_PLUGIN_DIR', dirname(__DIR__) . '/');
define('ETI_PLUGIN_PATH', ETI_PLUGIN_DIR);
define('ETI_PLUGIN_URL', 'http://example.org/wp-content/plugins/easy-taxonomy-images/');

require_once __DIR__ . '/helpers/wp-stubs.php';

$sanitize_file = ETI_PLUGIN_DIR . 'lib/sanitize.php';
if (is_readable($sanitize_file)) {
    require_once $sanitize_file;
}
