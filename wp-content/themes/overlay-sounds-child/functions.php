<?php
/**
 * Overlay Sounds child theme functions.
 *
 * @package Overlay_Sounds_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue the child theme stylesheet after Kadence's global styles.
 *
 * Kadence enqueues its own stylesheets, so only the child style.css is loaded here.
 */
function overlay_sounds_child_enqueue_styles() {
	wp_enqueue_style(
		'overlay-sounds-child',
		get_stylesheet_uri(),
		array( 'kadence-global' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'overlay_sounds_child_enqueue_styles', 20 );
