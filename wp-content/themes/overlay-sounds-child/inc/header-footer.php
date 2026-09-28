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
 * Product categories for the Kits menu, footer and home: non-empty, without the
 * default "Uncategorized", in the brand order (Drum, Multi, Loop, Free; others after).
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

	if ( is_wp_error( $terms ) ) {
		return array();
	}

	// Drop terms without a valid link, so templates never pass a WP_Error to esc_url().
	$terms = array_values(
		array_filter(
			$terms,
			static function ( $term ) {
				return '' !== overlay_sounds_term_url( $term );
			}
		)
	);

	$order = array( 'drum-kits', 'multi-kits', 'loop-kits', 'free-kits' );
	usort(
		$terms,
		static function ( $a, $b ) use ( $order ) {
			$pos_a = array_search( $a->slug, $order, true );
			$pos_b = array_search( $b->slug, $order, true );
			$pos_a = false === $pos_a ? PHP_INT_MAX : $pos_a;
			$pos_b = false === $pos_b ? PHP_INT_MAX : $pos_b;

			return $pos_a <=> $pos_b;
		}
	);

	return $terms;
}

/**
 * URL of a term, or '' if WordPress returns an error (callers skip the link then).
 *
 * @param WP_Term $term Term.
 * @return string
 */
function overlay_sounds_term_url( $term ) {
	$url = get_term_link( $term );

	return is_wp_error( $url ) ? '' : $url;
}

/**
 * Kits mega menu data: each category with the cover of its newest kit.
 *
 * Cover image IDs are cached in a transient that is cleared whenever a product
 * or product category changes (see overlay_sounds_flush_kit_menu_cache()).
 *
 * @return array[] List of [ 'term' => WP_Term, 'image_id' => int ].
 */
function overlay_sounds_get_kit_menu_items() {
	$terms = overlay_sounds_get_kit_categories();
	if ( ! $terms || ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	$covers = get_transient( 'overlay_sounds_kit_menu_covers' );
	if ( ! is_array( $covers ) ) {
		$covers = array();
		foreach ( $terms as $term ) {
			$ids = wc_get_products(
				array(
					'status'     => 'publish',
					'visibility' => 'catalog',
					'category'   => array( $term->slug ),
					'limit'      => 1,
					'orderby'    => 'date',
					'order'      => 'DESC',
					'return'     => 'ids',
				)
			);

			$covers[ $term->term_id ] = $ids ? absint( get_post_thumbnail_id( $ids[0] ) ) : 0;
		}
		set_transient( 'overlay_sounds_kit_menu_covers', $covers, 12 * HOUR_IN_SECONDS );
	}

	$items = array();
	foreach ( $terms as $term ) {
		$items[] = array(
			'term'     => $term,
			'image_id' => isset( $covers[ $term->term_id ] ) ? absint( $covers[ $term->term_id ] ) : 0,
		);
	}

	return $items;
}

/**
 * Clear the Kits menu cover cache.
 */
function overlay_sounds_flush_kit_menu_cache() {
	delete_transient( 'overlay_sounds_kit_menu_covers' );
}

/**
 * Clear the Kits menu cache when a product (not any post) is trashed, restored or deleted.
 *
 * @param int $post_id Post ID.
 */
function overlay_sounds_flush_kit_menu_cache_for_product( $post_id ) {
	if ( 'product' === get_post_type( $post_id ) ) {
		overlay_sounds_flush_kit_menu_cache();
	}
}
add_action( 'save_post_product', 'overlay_sounds_flush_kit_menu_cache' );
add_action( 'woocommerce_update_product', 'overlay_sounds_flush_kit_menu_cache' );
add_action( 'trashed_post', 'overlay_sounds_flush_kit_menu_cache_for_product' );
add_action( 'untrashed_post', 'overlay_sounds_flush_kit_menu_cache_for_product' );
add_action( 'before_delete_post', 'overlay_sounds_flush_kit_menu_cache_for_product' );
add_action( 'created_product_cat', 'overlay_sounds_flush_kit_menu_cache' );
add_action( 'edited_product_cat', 'overlay_sounds_flush_kit_menu_cache' );
add_action( 'delete_product_cat', 'overlay_sounds_flush_kit_menu_cache' );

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
 * Social profiles (footer). External links open in a new tab.
 *
 * `label` is the full name (used in aria-label), `short` the visible text,
 * `icon` a key for overlay_sounds_social_icon().
 *
 * @return array[] List of [ 'label', 'short', 'url', 'icon' ].
 */
function overlay_sounds_get_social_links() {
	return array(
		array(
			'label' => __( 'Overlay Sounds on Instagram', 'overlay-sounds-child' ),
			'short' => '@overlaysounds',
			'url'   => 'https://www.instagram.com/overlaysounds/',
			'icon'  => 'instagram',
		),
		array(
			'label' => __( 'Makavel on Instagram', 'overlay-sounds-child' ),
			'short' => '@prodmakavel',
			'url'   => 'https://www.instagram.com/prodmakavel/',
			'icon'  => 'instagram',
		),
		array(
			'label' => __( 'Makavel on YouTube', 'overlay-sounds-child' ),
			'short' => __( 'YouTube', 'overlay-sounds-child' ),
			'url'   => 'https://www.youtube.com/@prod.makavel',
			'icon'  => 'youtube',
		),
	);
}

/**
 * Inline social icon (Tabler Icons, MIT license; paths copied, no CDN).
 *
 * @param string $name Icon key: instagram|youtube.
 * @return string SVG markup (static, decorative).
 */
function overlay_sounds_social_icon( $name ) {
	$paths = array(
		'instagram' => '<path d="M4 8a4 4 0 0 1 4 -4h8a4 4 0 0 1 4 4v8a4 4 0 0 1 -4 4h-8a4 4 0 0 1 -4 -4z"/><path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0"/><path d="M16.5 7.5v.01"/>',
		'youtube'   => '<path d="M2 8a4 4 0 0 1 4 -4h12a4 4 0 0 1 4 4v8a4 4 0 0 1 -4 4h-12a4 4 0 0 1 -4 -4v-8z"/><path d="M10 9l5 3l-5 3z"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return '<svg class="os-social__icon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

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
