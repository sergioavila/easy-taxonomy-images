<?php
/**
 * Minimal WordPress function stubs for isolated PHPUnit runs.
 */

declare(strict_types=1);

if (!defined('OBJECT')) {
    define('OBJECT', 'OBJECT');
}

if (!function_exists('__')) {
    function __(string $text, $domain = 'default'): string
    {
        return $text;
    }
}

if (!function_exists('_e')) {
    function _e(string $text, $domain = 'default'): void
    {
        echo $text;
    }
}

if (!function_exists('add_filter')) {
    function add_filter($hook, $callback, $priority = 10, $accepted_args = 1): void
    {
        // no-op in unit tests
    }
}

if (!function_exists('add_action')) {
    function add_action($hook, $callback, $priority = 10, $accepted_args = 1): void
    {
        // no-op in unit tests
    }
}

if (!function_exists('do_action')) {
    function do_action(string $hook, ...$args): void
    {
        // no-op in unit tests
    }
}

if (!function_exists('is_admin')) {
    function is_admin(): bool
    {
        return true;
    }
}

if (!function_exists('apply_filters')) {
    function apply_filters(string $hook, $value, ...$args)
    {
        return $value;
    }
}

if (!function_exists('esc_url')) {
    function esc_url($url, $protocols = null, $_context = 'display'): string
    {
        $url = (string) $url;

        if ($url === '') {
            return '';
        }

        $parsed = wp_parse_url($url);
        if ($parsed === false || empty($parsed['scheme'])) {
            return '';
        }

        $scheme = strtolower($parsed['scheme']);
        if (!in_array($scheme, ['http', 'https'], true)) {
            return '';
        }

        return filter_var($url, FILTER_SANITIZE_URL) ?: '';
    }
}

if (!function_exists('esc_url_raw')) {
    function esc_url_raw($url, $protocols = null): string
    {
        return esc_url($url, $protocols, 'save');
    }
}

if (!function_exists('esc_attr')) {
    function esc_attr($text): string
    {
        return htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('esc_html')) {
    function esc_html($text): string
    {
        return htmlspecialchars((string) $text, ENT_NOQUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('wp_parse_url')) {
    function wp_parse_url($url, $component = -1)
    {
        return parse_url((string) $url, $component);
    }
}

if (!function_exists('sanitize_key')) {
    function sanitize_key(string $key): string
    {
        return strtolower(preg_replace('/[^a-z0-9_\-]/', '', $key) ?? '');
    }
}

if (!function_exists('sanitize_text_field')) {
    function sanitize_text_field($str): string
    {
        return trim(strip_tags((string) $str));
    }
}

if (!function_exists('current_user_can')) {
    function current_user_can(string $capability): bool
    {
        return $GLOBALS['eti_test_current_user_can'][$capability] ?? false;
    }
}

if (!function_exists('check_admin_referer')) {
    function check_admin_referer($action = -1, $query_arg = '_wpnonce'): bool
    {
        return (bool) ($GLOBALS['eti_test_admin_referer_valid'] ?? false);
    }
}

if (!function_exists('settings_fields')) {
    function settings_fields(string $option_group): void
    {
        echo '<input type="hidden" name="option_page" value="' . esc_attr($option_group) . '" />';
    }
}

if (!function_exists('admin_url')) {
    function admin_url(string $path = '', $scheme = 'admin'): string
    {
        return 'http://example.org/wp-admin/' . ltrim($path, '/');
    }
}

if (!function_exists('plugin_dir_url')) {
    function plugin_dir_url(string $file): string
    {
        return ETI_PLUGIN_URL;
    }
}

if (!function_exists('plugin_dir_path')) {
    function plugin_dir_path(string $file): string
    {
        return ETI_PLUGIN_DIR;
    }
}

if (!function_exists('get_taxonomies')) {
    function get_taxonomies($args = [], $output = 'names', $operator = 'and'): array
    {
        return $GLOBALS['eti_test_taxonomies'] ?? ['category', 'post_tag', 'product_cat'];
    }
}

if (!function_exists('get_option')) {
    function get_option(string $option, $default = false)
    {
        return $GLOBALS['eti_test_options'][$option] ?? $default;
    }
}

if (!function_exists('update_option')) {
    function update_option(string $option, $value, $autoload = null): bool
    {
        $GLOBALS['eti_test_options'][$option] = $value;
        $GLOBALS['eti_test_update_option_calls'][] = compact('option', 'value');

        return true;
    }
}

if (!function_exists('register_setting')) {
    function register_setting(string $option_group, string $option_name, array $args = []): void
    {
        $GLOBALS['eti_test_registered_settings'][$option_name] = [
            'option_group' => $option_group,
            'args'         => $args,
        ];
    }
}

if (!function_exists('wp_get_attachment_image_src')) {
    function wp_get_attachment_image_src($attachment_id, $size = 'thumbnail', $icon = false): ?array
    {
        return null;
    }
}

if (!function_exists('wp_get_attachment_image')) {
    function wp_get_attachment_image($attachment_id, $size = 'thumbnail', $icon = false, $attr = ''): string
    {
        return '';
    }
}

if (!function_exists('is_category')) {
    function is_category(): bool
    {
        return false;
    }
}

if (!function_exists('is_tax')) {
    function is_tax(): bool
    {
        return false;
    }
}

if (!function_exists('get_query_var')) {
    function get_query_var($var, $default = '')
    {
        return $default;
    }
}

if (!function_exists('get_term_by')) {
    function get_term_by($field, $value, $taxonomy = '', $output = OBJECT, $filter = 'raw')
    {
        return null;
    }
}

if (!function_exists('get_bloginfo')) {
    function get_bloginfo(string $show = '', $filter = 'raw'): string
    {
        return '6.4';
    }
}

if (!function_exists('checked')) {
    function checked($checked, $current = true, $echo = true): string
    {
        $result = ($checked == $current) ? ' checked="checked"' : '';

        if ($echo) {
            echo $result;
        }

        return $result;
    }
}

if (!function_exists('submit_button')) {
    function submit_button($text = null, $type = 'primary', $name = 'submit', $wrap = true, $other_attributes = null): void
    {
        echo '<input type="submit" value="' . esc_attr((string) $text) . '" />';
    }
}

/**
 * Reset mutable stub globals between tests.
 */
function eti_reset_test_globals(): void
{
    $GLOBALS['eti_test_options']               = [];
    $GLOBALS['eti_test_update_option_calls']   = [];
    $GLOBALS['eti_test_registered_settings']   = [];
    $GLOBALS['eti_test_taxonomies']            = ['category', 'post_tag', 'product_cat'];
    $GLOBALS['eti_test_current_user_can']      = ['manage_options' => true];
    $GLOBALS['eti_test_admin_referer_valid']   = true;
}

eti_reset_test_globals();
