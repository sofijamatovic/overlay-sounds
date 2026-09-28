<?php
/**
 * Styles, scripts and font preloading. Everything is served from the theme (no CDNs).
 *
 * @package Overlay_Sounds_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Bundled GSAP version (see assets/vendor/VERSIONS.md).
 */
const OVERLAY_SOUNDS_GSAP_VERSION = '3.15.0';

/**
 * Cache-busting version for a theme file, based on its modification time.
 *
 * @param string $path Path relative to the child theme directory.
 * @return string
 */
function overlay_sounds_asset_version( $path ) {
	$file = get_stylesheet_directory() . '/' . $path;

	return file_exists( $file ) ? (string) filemtime( $file ) : wp_get_theme()->get( 'Version' );
}

/**
 * Enqueue base styles and register GSAP for templates that need it.
 */
function overlay_sounds_enqueue_assets() {
	$uri = get_stylesheet_directory_uri();

	wp_enqueue_style(
		'overlay-sounds-tokens',
		$uri . '/assets/css/tokens.css',
		array( 'kadence-global' ),
		overlay_sounds_asset_version( 'assets/css/tokens.css' )
	);

	wp_enqueue_style(
		'overlay-sounds-base',
		$uri . '/assets/css/base.css',
		array( 'overlay-sounds-tokens' ),
		overlay_sounds_asset_version( 'assets/css/base.css' )
	);

	// Child style.css (theme header only for now), kept last so it can override everything.
	wp_enqueue_style(
		'overlay-sounds-child',
		get_stylesheet_uri(),
		array( 'overlay-sounds-base' ),
		wp_get_theme()->get( 'Version' )
	);

	// Registered only; templates that animate enqueue them explicitly.
	wp_register_script(
		'gsap',
		$uri . '/assets/vendor/gsap.min.js',
		array(),
		OVERLAY_SOUNDS_GSAP_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_register_script(
		'gsap-scrolltrigger',
		$uri . '/assets/vendor/ScrollTrigger.min.js',
		array( 'gsap' ),
		OVERLAY_SOUNDS_GSAP_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'overlay_sounds_enqueue_assets', 20 );

/**
 * Preload the display font only (DESIGN.md: preload only the display font).
 */
function overlay_sounds_preload_fonts() {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( get_stylesheet_directory_uri() . '/assets/fonts/Anton-Regular.woff2' )
	);
}
add_action( 'wp_head', 'overlay_sounds_preload_fonts', 1 );
