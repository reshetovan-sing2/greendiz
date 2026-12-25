<?php
/**
 * Security Hardening & Safe Output Helpers.
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

/**
 * Remove unnecessary WordPress discovery and version meta tags from <head>.
 */
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );
remove_action( 'template_redirect', 'wp_shortlink_header', 11 );

add_filter( 'the_generator', '__return_empty_string' );

/**
 * Disable XML-RPC and pingback header to shrink brute-force / DDoS surface.
 */
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter(
	'wp_headers',
	static function ( array $headers ): array {
		unset( $headers['X-Pingback'] );
		return $headers;
	}
);

/**
 * 152-FZ (RKN) privacy hardening: prevent unsolicited browser requests to foreign servers
 * (WordPress.org DNS prefetch, oEmbed discovery, and external Gravatar servers).
 */
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'wp_oembed_add_host_js' );

add_filter(
	'wp_resource_hints',
	static function ( array $urls, string $relation_type ): array {
		if ( in_array( $relation_type, array( 'dns-prefetch', 'preconnect' ), true ) ) {
			return array_values(
				array_filter(
					$urls,
					static function ( $item ): bool {
						$href = is_array( $item ) ? (string) ( $item['href'] ?? '' ) : (string) $item;
						return ! preg_match( '#(s\.w\.org|gravatar\.com|fonts\.googleapis\.com|fonts\.gstatic\.com)#i', $href );
					}
				)
			);
		}
		return $urls;
	},
	10,
	2
);

add_filter(
	'pre_get_avatar_data',
	static function ( array $args ): array {
		if ( ! is_admin() ) {
			$args['url']          = '';
			$args['found_avatar'] = false;
		}
		return $args;
	}
);

/**
 * Send baseline HTTP security headers on front-end responses.
 */
function greendiz_send_security_headers(): void {
	if ( is_admin() || headers_sent() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
}
add_action( 'send_headers', 'greendiz_send_security_headers' );

/**
 * Block public author archive enumeration (/?author=1) for unauthenticated visitors.
 */
function greendiz_block_author_enumeration(): void {
	if ( is_admin() || is_user_logged_in() ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public query var guard.
	if ( isset( $_GET['author'] ) && is_numeric( $_GET['author'] ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'greendiz_block_author_enumeration', 1 );

/**
 * Restrict unauthenticated REST API user listing (prevents login username leakage).
 *
 * @param array<string, mixed> $endpoints Registered REST endpoints.
 * @return array<string, mixed>
 */
function greendiz_restrict_rest_users( array $endpoints ): array {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
}
add_filter( 'rest_endpoints', 'greendiz_restrict_rest_users' );

/**
 * Safe ACF field accessor — never throws fatal errors if ACF is inactive.
 *
 * @param string          $selector Field name or key.
 * @param int|string|bool $post_id  Post ID, 'option', or false for current post.
 * @param mixed           $default  Fallback value when empty.
 * @return mixed
 */
function greendiz_field( string $selector, $post_id = false, $default = '' ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $default;
	}
	$value = get_field( $selector, $post_id );
	if ( null === $value || '' === $value || ( is_array( $value ) && empty( $value ) ) ) {
		return $default;
	}
	return $value;
}

/**
 * Safe URL helper allowing only http, https, mailto, tel, and local hash/relative paths.
 *
 * @param string $url Raw URL string.
 * @return string Escaped safe URL or empty string.
 */
function greendiz_safe_url( string $url ): string {
	$url = trim( $url );
	if ( '' === $url ) {
		return '';
	}
	if ( str_starts_with( $url, '#' ) || str_starts_with( $url, '/' ) ) {
		return esc_url( $url );
	}
	return esc_url( $url, array( 'http', 'https', 'mailto', 'tel' ) );
}

/**
 * Validate and sanitize a CSS HEX color value.
 *
 * @param string $hex     Input color.
 * @param string $default Fallback HEX color.
 * @return string
 */
function greendiz_safe_hex( string $hex, string $default = '#e7e2d8' ): string {
	$clean = sanitize_hex_color( trim( $hex ) );
	return $clean ? $clean : $default;
}

/**
 * Encode data to safe inline JSON suitable for <script type="application/ld+json">.
 *
 * @param mixed $data Structured array/object.
 * @return string
 */
function greendiz_json_ld_encode( $data ): string {
	$flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
	$json  = wp_json_encode( $data, $flags );
	return is_string( $json ) ? $json : '{}';
}
