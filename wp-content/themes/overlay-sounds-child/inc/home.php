<?php
/**
 * Home page: assets and data helpers for front-page.php.
 *
 * @package Overlay_Sounds_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue home styles and the GSAP-driven home script (front page only).
 */
function overlay_sounds_enqueue_home() {
	if ( ! is_front_page() ) {
		return;
	}

	$uri = get_stylesheet_directory_uri();

	wp_enqueue_style(
		'overlay-sounds-home',
		$uri . '/assets/css/home.css',
		array( 'overlay-sounds-header-footer' ),
		overlay_sounds_asset_version( 'assets/css/home.css' )
	);

	wp_enqueue_script(
		'overlay-sounds-home',
		$uri . '/assets/js/home.js',
		array( 'gsap', 'gsap-scrolltrigger' ),
		overlay_sounds_asset_version( 'assets/js/home.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'overlay_sounds_enqueue_home', 30 );

/**
 * Hero background image sources (WebP, generated from assets/source).
 *
 * The image is shown with object-fit: cover at full viewport height, so in portrait
 * it is rendered about 2.13x the viewport height wide (1920 / 900).
 *
 * @return array{src: string, srcset: string, sizes: string}
 */
function overlay_sounds_hero_bg() {
	$base = get_stylesheet_directory_uri() . '/assets/img/';

	return array(
		'src'    => $base . 'hero-bg-1920.webp',
		'srcset' => esc_url( $base . 'hero-bg-960.webp' ) . ' 960w, ' . esc_url( $base . 'hero-bg-1920.webp' ) . ' 1920w',
		'sizes'  => '(orientation: portrait) 213vh, 100vw',
	);
}

/**
 * Preload the hero background (LCP image) on the home page.
 */
function overlay_sounds_preload_hero() {
	if ( ! is_front_page() ) {
		return;
	}

	$bg = overlay_sounds_hero_bg();
	printf(
		'<link rel="preload" as="image" href="%1$s" imagesrcset="%2$s" imagesizes="%3$s" type="image/webp" fetchpriority="high">' . "\n",
		esc_url( $bg['src'] ),
		esc_attr( $bg['srcset'] ),
		esc_attr( $bg['sizes'] )
	);
}
add_action( 'wp_head', 'overlay_sounds_preload_hero', 1 );

/**
 * Mark the document for the hero intro before first paint, so the title does not
 * flash sharp before GSAP blurs it. Skipped when the visitor prefers reduced motion.
 * A timeout reveals the content if home.js never runs (blocked or failed script).
 */
function overlay_sounds_home_intro_flag() {
	if ( ! is_front_page() ) {
		return;
	}

	wp_print_inline_script_tag(
		"(function(d){if(window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches){return;}" .
		"d.classList.add('os-anim');setTimeout(function(){d.classList.add('os-anim-done');},3000);}(document.documentElement));"
	);
}
add_action( 'wp_head', 'overlay_sounds_home_intro_flag', 2 );

/**
 * Inner markup of the glass brand button: the label twice, stacked, for the rolling
 * hover effect. The second copy is hidden from screen readers.
 *
 * @param string $label Plain-text label.
 * @return string Escaped HTML.
 */
function overlay_sounds_brand_button_label( $label ) {
	return sprintf(
		'<span class="os-btn__label"><span class="os-btn__text">%1$s</span><span class="os-btn__text os-btn__text--next" aria-hidden="true">%1$s</span></span>',
		esc_html( $label )
	);
}

/**
 * Escape product image markup while keeping responsive attributes
 * (wp_kses_post strips srcset/sizes/decoding).
 *
 * @param string $html Image HTML from WC_Product::get_image().
 * @return string
 */
function overlay_sounds_kses_image( $html ) {
	return wp_kses(
		$html,
		array(
			'img' => array(
				'src'           => true,
				'srcset'        => true,
				'sizes'         => true,
				'width'         => true,
				'height'        => true,
				'alt'           => true,
				'class'         => true,
				'loading'       => true,
				'decoding'      => true,
				'fetchpriority' => true,
			),
		)
	);
}

/**
 * The featured kit (latest published product marked as featured), or null.
 *
 * @return WC_Product|null
 */
function overlay_sounds_home_featured_product() {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return null;
	}

	$products = wc_get_products(
		array(
			'status'     => 'publish',
			'featured'   => true,
			'visibility' => 'catalog',
			'limit'      => 1,
			'orderby'    => 'date',
			'order'      => 'DESC',
		)
	);

	return $products ? $products[0] : null;
}

/**
 * Newest published products.
 *
 * @param int $limit Number of products.
 * @return WC_Product[]
 */
function overlay_sounds_home_latest_products( $limit = 8 ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	return wc_get_products(
		array(
			'status'     => 'publish',
			'visibility' => 'catalog',
			'limit'      => absint( $limit ),
			'orderby'    => 'date',
			'order'      => 'DESC',
		)
	);
}
