<?php
/**
 * Sanitization helpers for Easy Taxonomy Images.
 *
 * @package Easy_Taxonomy_Images
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize an image URL, allowing only http/https schemes.
 *
 * @param mixed $url Raw URL value.
 * @return string Sanitized URL or empty string when invalid.
 */
function eti_sanitize_image_url( $url ): string {
	$url = trim( (string) $url );

	if ( $url === '' ) {
		return '';
	}

	$parsed = wp_parse_url( $url );
	if ( $parsed === false || empty( $parsed['scheme'] ) ) {
		return '';
	}

	$scheme = strtolower( (string) $parsed['scheme'] );
	if ( ! in_array( $scheme, array( 'http', 'https' ), true ) ) {
		return '';
	}

	return esc_url_raw( $url );
}

/**
 * Sanitize plugin options submitted from the settings screen.
 *
 * @param mixed $input Raw options array.
 * @return array<string, mixed> Sanitized options.
 */
function eti_sanitize_options( $input ): array {
	$sanitized = array(
		'excluded_taxonomies_featured' => array(),
		'excluded_taxonomies_cover'    => array(),
		'default_featured_image'       => '',
		'default_cover_image'          => '',
	);

	if ( ! is_array( $input ) ) {
		return $sanitized;
	}

	$valid_taxonomies = get_taxonomies();

	if ( ! empty( $input['excluded_taxonomies_featured'] ) && is_array( $input['excluded_taxonomies_featured'] ) ) {
		foreach ( $input['excluded_taxonomies_featured'] as $value ) {
			$tax = sanitize_key( (string) $value );
			if ( $tax !== '' && in_array( $tax, $valid_taxonomies, true ) ) {
				$sanitized['excluded_taxonomies_featured'][ $tax ] = $tax;
			}
		}
	}

	if ( ! empty( $input['excluded_taxonomies_cover'] ) && is_array( $input['excluded_taxonomies_cover'] ) ) {
		foreach ( $input['excluded_taxonomies_cover'] as $value ) {
			$tax = sanitize_key( (string) $value );
			if ( $tax !== '' && in_array( $tax, $valid_taxonomies, true ) ) {
				$sanitized['excluded_taxonomies_cover'][ $tax ] = $tax;
			}
		}
	}

	if ( isset( $input['default_featured_image'] ) ) {
		$sanitized['default_featured_image'] = eti_sanitize_image_url( $input['default_featured_image'] );
	}

	if ( isset( $input['default_cover_image'] ) ) {
		$sanitized['default_cover_image'] = eti_sanitize_image_url( $input['default_cover_image'] );
	}

	return $sanitized;
}

/**
 * Sanitize user-supplied HTML attribute values for image output.
 *
 * @param mixed $value Raw attribute value.
 * @return string Sanitized attribute value.
 */
function eti_sanitize_html_attribute( $value ): string {
	$value = sanitize_text_field( (string) $value );

	return preg_replace( '/on\w+\s*=/i', '', $value ) ?? '';
}
