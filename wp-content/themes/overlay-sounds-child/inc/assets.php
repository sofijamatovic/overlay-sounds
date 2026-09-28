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
 * The word "between" from the brand line as Veljko's SVG lettering.
 *
 * The real word stays in the HTML for screen readers and search (visually hidden);
 * the SVG is decorative (aria-hidden) and follows the parent's transforms and filters.
 *
 * @return string Escaped HTML.
 */
function overlay_sounds_between() {
	return sprintf(
		'<span class="os-between"><span class="screen-reader-text">%1$s</span><img class="os-between__img" src="%2$s" width="698" height="261" alt="" aria-hidden="true" decoding="async"></span>',
		esc_html__( 'between', 'overlay-sounds-child' ),
		esc_url( get_stylesheet_directory_uri() . '/assets/img/between.svg' )
	);
}

/**
 * Favicons from the brand icon, unless a Site Icon is set in the Customizer.
 * The SVG switches between the black and white icon with the browser theme.
 */
function overlay_sounds_favicons() {
	if ( has_site_icon() ) {
		return;
	}

	$img = get_stylesheet_directory_uri() . '/assets/img/';
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( $img . 'favicon.svg' ) );
	printf( '<link rel="icon" href="%s" sizes="32x32" type="image/png">' . "\n", esc_url( $img . 'favicon-32.png' ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( $img . 'apple-touch-icon.png' ) );
}
add_action( 'wp_head', 'overlay_sounds_favicons', 2 );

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
