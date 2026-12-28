<?php
/**
 * Greendiz Theme Functions and Definitions.
 *
 * @package Greendiz
 */

defined( 'ABSPATH' ) || exit;

define( 'GREENDIZ_VERSION', '2.0.0' );
define( 'GREENDIZ_DIR', get_template_directory() );
define( 'GREENDIZ_URI', get_template_directory_uri() );

require_once GREENDIZ_DIR . '/inc/security.php';
require_once GREENDIZ_DIR . '/inc/post-types.php';
require_once GREENDIZ_DIR . '/inc/template-helpers.php';
require_once GREENDIZ_DIR . '/inc/related-articles.php';
require_once GREENDIZ_DIR . '/inc/tools-shortcodes.php';
require_once GREENDIZ_DIR . '/inc/seo-geo.php';
require_once GREENDIZ_DIR . '/inc/analytics.php';

/**
 * Core theme supports and image sizes.
 */
function greendiz_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'rank-math-breadcrumbs' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	add_image_size( 'greendiz-card', 1200, 750, true );
	add_image_size( 'greendiz-avatar', 160, 160, true );
}
add_action( 'after_setup_theme', 'greendiz_setup' );

/**
 * Enqueue front-end styles and scripts with cache busting via filemtime.
 */
function greendiz_enqueue_assets(): void {
	$css_path = GREENDIZ_DIR . '/assets/css/main.css';
	$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : GREENDIZ_VERSION;

	wp_enqueue_style(
		'greendiz-main',
		GREENDIZ_URI . '/assets/css/main.css',
		array(),
		$css_ver
	);

	if ( is_front_page() || is_page_template( 'page-front.php' ) || is_post_type_archive( 'portfolio' ) || is_singular( 'portfolio' ) ) {
		wp_enqueue_style(
			'greendiz-portfolio',
			GREENDIZ_URI . '/assets/css/portfolio.css',
			array( 'greendiz-main' ),
			(string) filemtime( GREENDIZ_DIR . '/assets/css/portfolio.css' )
		);
	}

	// Remove unused WordPress default block/emoji bloat on front-end for Core Web Vitals.
	if ( ! is_admin() ) {
		wp_dequeue_style( 'classic-theme-styles' );
		wp_dequeue_style( 'global-styles' );
		if ( ! is_singular( array( 'post', 'page' ) ) ) {
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'wp-block-library-theme' );
		}
	}

	$consent_js_path = GREENDIZ_DIR . '/assets/js/consent.js';
	if ( file_exists( $consent_js_path ) ) {
		wp_enqueue_script(
			'greendiz-consent',
			GREENDIZ_URI . '/assets/js/consent.js',
			array(),
			(string) filemtime( $consent_js_path ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	$main_js_path = GREENDIZ_DIR . '/assets/js/main.js';
	$main_js_ver  = file_exists( $main_js_path ) ? (string) filemtime( $main_js_path ) : GREENDIZ_VERSION;

	wp_enqueue_script(
		'greendiz-main',
		GREENDIZ_URI . '/assets/js/main.js',
		array(),
		$main_js_ver,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	$wp_js_path = GREENDIZ_DIR . '/assets/js/wp-interactive.js';
	$wp_js_ver  = file_exists( $wp_js_path ) ? (string) filemtime( $wp_js_path ) : GREENDIZ_VERSION;

	wp_enqueue_script(
		'greendiz-interactive',
		GREENDIZ_URI . '/assets/js/wp-interactive.js',
		array( 'greendiz-main' ),
		$wp_js_ver,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'greendiz_enqueue_assets' );

/**
 * Preload local Inter font files for fast First Contentful Paint and zero CLS.
 */
function greendiz_preload_fonts(): void {
	$fonts = array(
		'inter-regular.woff',
		'inter-bold.woff',
	);
	foreach ( $fonts as $font ) {
		if ( file_exists( GREENDIZ_DIR . '/assets/fonts/' . $font ) ) {
			printf(
				'<link rel="preload" href="%s" as="font" type="font/woff" crossorigin>' . "\n",
				esc_url( GREENDIZ_URI . '/assets/fonts/' . $font )
			);
		}
	}
}
add_action( 'wp_head', 'greendiz_preload_fonts', 2 );

/**
 * Remove emoji scripts and styles for cleaner HTML and faster load.
 */
function greendiz_disable_emojis(): void {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'greendiz_disable_emojis' );

/**
 * Flush rewrite rules cleanly once upon theme switch so /portfolio/ and /llms.txt work immediately.
 */
function greendiz_after_switch_theme(): void {
	greendiz_register_post_types();
	greendiz_register_llms_rewrite();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'greendiz_after_switch_theme' );