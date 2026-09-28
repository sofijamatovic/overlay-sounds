<?php
/**
 * Shop, category and product pages; restyled cart, checkout and account.
 *
 * Everything goes through WooCommerce/Kadence hooks and filters. The only template
 * override is woocommerce/content-product.php (the product card).
 *
 * @package Overlay_Sounds_Child
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

/*
 * Kadence options, forced in code (kept in the repo instead of the Customizer):
 * no big archive title banner, no result count / ordering / grid toggle row.
 */
add_filter( 'theme_mod_product_archive_title', '__return_false' );
add_filter( 'theme_mod_product_archive_show_results_count', '__return_false' );
add_filter( 'theme_mod_product_archive_show_order', '__return_false' );
add_filter( 'theme_mod_product_archive_toggle', '__return_false' );

/**
 * Remove the hover zoom on the product image (the cover is shown large instead).
 */
function overlay_sounds_product_gallery_support() {
	remove_theme_support( 'wc-product-gallery-zoom' );
}
add_action( 'after_setup_theme', 'overlay_sounds_product_gallery_support', 20 );

/**
 * Whether the current request is a WooCommerce page that uses shop.css.
 *
 * @return bool
 */
function overlay_sounds_is_shop_context() {
	return is_woocommerce() || is_cart() || is_checkout() || is_account_page();
}

/**
 * Enqueue shop styles on WooCommerce pages.
 */
function overlay_sounds_enqueue_shop() {
	if ( ! overlay_sounds_is_shop_context() ) {
		return;
	}

	wp_enqueue_style(
		'overlay-sounds-shop',
		get_stylesheet_directory_uri() . '/assets/css/shop.css',
		array( 'overlay-sounds-header-footer' ),
		overlay_sounds_asset_version( 'assets/css/shop.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'overlay_sounds_enqueue_shop', 30 );

/**
 * Our own heading for the shop and category archives, with the category filter row.
 */
function overlay_sounds_shop_header() {
	if ( ! is_shop() && ! is_product_taxonomy() ) {
		return;
	}
	get_template_part( 'template-parts/shop/archive-header' );
}
add_action( 'woocommerce_before_main_content', 'overlay_sounds_shop_header', 20 );

/**
 * Product grid wrapper (replaces Kadence's grid classes; columns are set in shop.css).
 *
 * @return string
 */
function overlay_sounds_product_loop_start() {
	return '<ul class="products os-grid">';
}
add_filter( 'woocommerce_product_loop_start', 'overlay_sounds_product_loop_start', 20 );

/**
 * Empty category / shop: short message and a button back to the shop.
 */
function overlay_sounds_no_products_found() {
	get_template_part(
		'template-parts/shop/empty-state',
		null,
		array(
			'message' => __( 'No kits here yet. New sounds are on the way.', 'overlay-sounds-child' ),
		)
	);
}
add_action( 'woocommerce_no_products_found', 'overlay_sounds_no_products_found' );

/**
 * Whether a product is a free kit (price exactly 0).
 *
 * @param WC_Product $product Product.
 * @return bool
 */
function overlay_sounds_is_free( $product ) {
	return $product instanceof WC_Product && '' !== $product->get_price() && 0.0 === (float) $product->get_price();
}

/**
 * Show "Free" instead of "0,00 €".
 *
 * @param string     $price_html Price HTML.
 * @param WC_Product $product    Product.
 * @return string
 */
function overlay_sounds_free_price_html( $price_html, $product ) {
	if ( overlay_sounds_is_free( $product ) ) {
		return '<span class="os-price-free">' . esc_html__( 'Free', 'overlay-sounds-child' ) . '</span>';
	}

	return $price_html;
}
add_filter( 'woocommerce_get_price_html', 'overlay_sounds_free_price_html', 20, 2 );

/**
 * "Get it free" instead of "Add to cart" for free kits (still goes through checkout).
 *
 * @param string     $text    Button text.
 * @param WC_Product $product Product.
 * @return string
 */
function overlay_sounds_free_button_text( $text, $product = null ) {
	if ( overlay_sounds_is_free( $product ) ) {
		return __( 'Get it free', 'overlay-sounds-child' );
	}

	return $text;
}
add_filter( 'woocommerce_product_add_to_cart_text', 'overlay_sounds_free_button_text', 20, 2 );
add_filter( 'woocommerce_product_single_add_to_cart_text', 'overlay_sounds_free_button_text', 20, 2 );

/**
 * Sale badge in the brand style ("Sale", no exclamation mark).
 *
 * @return string
 */
function overlay_sounds_sale_flash() {
	return '<span class="onsale os-badge">' . esc_html__( 'Sale', 'overlay-sounds-child' ) . '</span>';
}
add_filter( 'woocommerce_sale_flash', 'overlay_sounds_sale_flash', 20 );

/**
 * Preview mp3 URL for a product, or '' when it has none.
 *
 * Previews are not implemented yet; the card and product page only render the
 * player slot when this returns a URL. Only audio/mpeg attachments are accepted,
 * and never a file inside the protected woocommerce_uploads folder, so a
 * full-quality file can not end up as a public URL by mistake (CLAUDE.md).
 * TODO: add the preview field (overlay-sounds-core) and set `_overlay_sounds_preview_id`.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function overlay_sounds_get_preview_url( $product ) {
	$attachment_id = absint( $product->get_meta( '_overlay_sounds_preview_id' ) );
	if ( ! $attachment_id || 'audio/mpeg' !== get_post_mime_type( $attachment_id ) ) {
		return '';
	}

	$file = get_attached_file( $attachment_id );
	if ( ! $file ) {
		return '';
	}

	$upload    = wp_upload_dir();
	$protected = wp_normalize_path( trailingslashit( $upload['basedir'] ) . 'woocommerce_uploads/' );
	if ( 0 === stripos( wp_normalize_path( $file ), $protected ) ) {
		return '';
	}

	return (string) wp_get_attachment_url( $attachment_id );
}

/**
 * Primary category name for a product card.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function overlay_sounds_product_category_name( $product ) {
	$default = absint( get_option( 'default_product_cat', 0 ) );
	foreach ( $product->get_category_ids() as $term_id ) {
		if ( (int) $term_id !== $default ) {
			$term = get_term( $term_id, 'product_cat' );
			if ( $term && ! is_wp_error( $term ) ) {
				return $term->name;
			}
		}
	}

	return '';
}

/**
 * Remove default WooCommerce output we replace. WooCommerce registers its template
 * hooks on after_setup_theme (priority 11), so this runs after that.
 *
 * Single product becomes: cover, name, price, button, preview slot, "What's inside",
 * More kits (SKU/category meta and the tabs are removed).
 */
function overlay_sounds_adjust_wc_hooks() {
	remove_action( 'woocommerce_no_products_found', 'wc_no_products_found' );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
}
add_action( 'after_setup_theme', 'overlay_sounds_adjust_wc_hooks', 20 );

/**
 * Category label above the product title.
 */
function overlay_sounds_single_category() {
	global $product;
	$name = overlay_sounds_product_category_name( $product );
	if ( $name ) {
		echo '<p class="os-eyebrow os-product__cat">' . esc_html( $name ) . '</p>';
	}
}
add_action( 'woocommerce_single_product_summary', 'overlay_sounds_single_category', 4 );

/**
 * Preview player slot, rendered only when the product has a preview.
 */
function overlay_sounds_single_preview() {
	global $product;
	$url = overlay_sounds_get_preview_url( $product );
	if ( ! $url ) {
		return;
	}
	// TODO: replace with the styled preview player.
	printf(
		'<div class="os-preview"><audio controls preload="none" src="%s"></audio></div>',
		esc_url( $url )
	);
}
add_action( 'woocommerce_single_product_summary', 'overlay_sounds_single_preview', 35 );

/**
 * Full product description ("What's inside") below the summary.
 */
function overlay_sounds_single_details() {
	global $product;
	if ( ! $product->get_description() ) {
		return;
	}
	echo '<section class="os-product__details">';
	echo wp_kses_post( wpautop( $product->get_description() ) );
	echo '</section>';
}
add_action( 'woocommerce_after_single_product_summary', 'overlay_sounds_single_details', 10 );

/**
 * "More kits": 4 products, heading renamed.
 *
 * @param array $args Related products args.
 * @return array
 */
function overlay_sounds_related_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;

	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'overlay_sounds_related_args' );

/**
 * Related products heading.
 *
 * @return string
 */
function overlay_sounds_related_heading() {
	return __( 'More kits', 'overlay-sounds-child' );
}
add_filter( 'woocommerce_product_related_products_heading', 'overlay_sounds_related_heading' );

/**
 * Top up related products with the newest kits, so "More kits" is never empty
 * when a category has only one kit.
 *
 * @param int[] $related    Related product IDs.
 * @param int   $product_id Current product ID.
 * @param array $args       Limit and excluded IDs.
 * @return int[]
 */
function overlay_sounds_fill_related( $related, $product_id, $args ) {
	$limit = isset( $args['limit'] ) ? (int) $args['limit'] : 4;
	if ( count( $related ) >= $limit ) {
		return $related;
	}

	$exclude = array_map( 'absint', array_merge( array( $product_id ), (array) $related, isset( $args['excluded_ids'] ) ? (array) $args['excluded_ids'] : array() ) );
	$more    = wc_get_products(
		array(
			'status'     => 'publish',
			'visibility' => 'catalog',
			'exclude'    => $exclude,
			'limit'      => $limit - count( $related ),
			'orderby'    => 'date',
			'order'      => 'DESC',
			'return'     => 'ids',
		)
	);

	return array_merge( (array) $related, $more );
}
add_filter( 'woocommerce_related_products', 'overlay_sounds_fill_related', 10, 3 );
add_filter( 'woocommerce_product_related_posts_shuffle', '__return_false' );
