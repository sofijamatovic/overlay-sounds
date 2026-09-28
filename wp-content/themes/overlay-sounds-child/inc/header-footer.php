<?php
/**
 * Replace the Kadence header and footer with the Overlay Sounds templates.
 *
 * Kadence renders them through the `kadence_header` / `kadence_footer` actions,
 * so we swap the callbacks instead of overriding header.php / footer.php.
 *
 * @package Overlay_Sounds_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Swap Kadence's header/footer callbacks for ours.
 *
 * Runs on after_setup_theme because the parent theme registers its hooks after
 * the child theme's functions.php is loaded.
 */
function overlay_sounds_swap_header_footer() {
	remove_action( 'kadence_header', 'Kadence\header_markup' );
	remove_action( 'kadence_footer', 'Kadence\footer_markup' );
	remove_action( 'wp_footer', 'Kadence\scroll_up' );

	add_action( 'kadence_header', 'overlay_sounds_render_header' );
	add_action( 'kadence_footer', 'overlay_sounds_render_footer' );
}
add_action( 'after_setup_theme', 'overlay_sounds_swap_header_footer', 20 );

/**
 * Output the site header.
 */
function overlay_sounds_render_header() {
	get_template_part( 'template-parts/site-header' );
}

/**
 * Output the site footer.
 */
function overlay_sounds_render_footer() {
	get_template_part( 'template-parts/site-footer' );
}

/**
 * Enqueue header/footer styles, the navigation script and WooCommerce cart fragments.
 */
function overlay_sounds_enqueue_header_footer() {
	$uri = get_stylesheet_directory_uri();

	wp_enqueue_style(
		'overlay-sounds-header-footer',
		$uri . '/assets/css/header-footer.css',
		array( 'overlay-sounds-base' ),
		overlay_sounds_asset_version( 'assets/css/header-footer.css' )
	);

	wp_enqueue_script(
		'overlay-sounds-nav',
		$uri . '/assets/js/nav.js',
		array(),
		overlay_sounds_asset_version( 'assets/js/nav.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	// WooCommerce no longer loads cart fragments on every page; the header cart count needs it.
	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_script( 'wc-cart-fragments' );
	}
}
add_action( 'wp_enqueue_scripts', 'overlay_sounds_enqueue_header_footer', 25 );

/**
 * Product categories for the Kits menu: non-empty, without the default "Uncategorized".
 *
 * @return WP_Term[]
 */
function overlay_sounds_get_kit_categories() {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return array();
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'parent'     => 0,
			'exclude'    => array( absint( get_option( 'default_product_cat', 0 ) ) ),
			'orderby'    => 'name',
		)
	);

	return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * Number of items in the cart (0 when WooCommerce or the cart is unavailable).
 *
 * @return int
 */
function overlay_sounds_cart_count() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return 0;
	}

	return absint( WC()->cart->get_cart_contents_count() );
}

/**
 * Cart count badge markup. Also used as the AJAX cart fragment.
 *
 * @return string
 */
function overlay_sounds_cart_count_html() {
	$count = overlay_sounds_cart_count();

	return sprintf(
		'<span class="os-cart-count" data-count="%1$d"><span class="screen-reader-text">%2$s </span>%1$d</span>',
		$count,
		esc_html__( 'Items in cart:', 'overlay-sounds-child' )
	);
}

/**
 * Refresh the header cart count after AJAX add-to-cart.
 *
 * @param array $fragments Selector => HTML pairs.
 * @return array
 */
function overlay_sounds_cart_fragment( $fragments ) {
	$fragments['span.os-cart-count'] = overlay_sounds_cart_count_html();

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'overlay_sounds_cart_fragment' );

/**
 * Published legal pages for the footer, in display order.
 *
 * Only published pages are returned, so draft pages never produce broken links.
 * TODO: add Terms of Service once the page exists and is published.
 *
 * @return array[] List of [ 'title' => string, 'url' => string ].
 */
function overlay_sounds_get_legal_links() {
	$ids = array(
		absint( get_option( 'woocommerce_terms_page_id', 0 ) ),
		absint( get_option( 'woocommerce_refund_returns_page_id', 0 ) ),
		absint( get_option( 'wp_page_for_privacy_policy', 0 ) ),
	);

	$links = array();
	foreach ( array_unique( array_filter( $ids ) ) as $id ) {
		if ( 'publish' === get_post_status( $id ) ) {
			$links[] = array(
				'title' => get_the_title( $id ),
				'url'   => get_permalink( $id ),
			);
		}
	}

	return $links;
}
