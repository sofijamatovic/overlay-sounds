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

/*
 * ---------------------------------------------------------------------------
 * Cart, checkout and account: own page headings (no Kadence title banner),
 * cart item info, order summary panel. WooCommerce block structure is unchanged;
 * everything goes through filters, block attributes and CSS.
 * ---------------------------------------------------------------------------
 */

/**
 * Hide Kadence's page title banner on cart, checkout and account pages.
 *
 * @param mixed $value Stored option value (null when unset).
 * @return mixed
 */
function overlay_sounds_hide_wc_page_title( $value ) {
	if ( is_cart() || is_checkout() || is_account_page() ) {
		return false;
	}

	return $value;
}
add_filter( 'theme_mod_page_title', 'overlay_sounds_hide_wc_page_title' );

/**
 * Page heading markup: Anton title, optional small meta line.
 *
 * @param string $title Title (plain text).
 * @param string $meta  Optional meta HTML (already escaped).
 * @return string
 */
function overlay_sounds_page_heading( $title, $meta = '' ) {
	return '<header class="os-page-head"><h1 class="os-page-head__title">' . esc_html( $title ) . '</h1>' . $meta . '</header>';
}

/**
 * "1 kit" / "3 kits" line under the cart title. cart.js keeps it in sync when items
 * are removed (it reads the singular/plural formats from the data attributes).
 *
 * @return string
 */
function overlay_sounds_cart_count_meta() {
	$count = WC()->cart ? absint( WC()->cart->get_cart_contents_count() ) : 0;

	return sprintf(
		'<p class="os-page-head__meta" data-os-cart-count data-singular="%1$s" data-plural="%2$s"%3$s>%4$s</p>',
		/* translators: %d: number of kits (singular). */
		esc_attr__( '%d kit', 'overlay-sounds-child' ),
		/* translators: %d: number of kits (plural). */
		esc_attr__( '%d kits', 'overlay-sounds-child' ),
		$count ? '' : ' hidden',
		/* translators: %d: number of kits in the cart. */
		esc_html( sprintf( _n( '%d kit', '%d kits', $count, 'overlay-sounds-child' ), $count ) )
	);
}

/**
 * Trust notes under the checkout button in the cart summary (static HTML;
 * the Cart block renders non-block markup as is).
 *
 * @return string
 */
function overlay_sounds_cart_assurance() {
	$items = array(
		'lock'     => __( 'Secure payment with PayPal', 'overlay-sounds-child' ),
		'download' => __( 'Instant download after payment', 'overlay-sounds-child' ),
		'account'  => __( 'Access your kits from your account anytime', 'overlay-sounds-child' ),
	);
	$icons = array(
		'lock'     => '<path d="M7 11V8a5 5 0 0 1 10 0v3"/><rect x="5" y="11" width="14" height="10" rx="2"/>',
		'download' => '<path d="M12 4v11"/><path d="m7 10 5 5 5-5"/><path d="M5 20h14"/>',
		'account'  => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
	);

	$html = '<ul class="os-assurance">';
	foreach ( $items as $key => $text ) {
		$html .= '<li><svg class="os-assurance__icon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">' . $icons[ $key ] . '</svg><span>' . esc_html( $text ) . '</span></li>';
	}

	return $html . '</ul>';
}

/**
 * Add our headings to the Cart and Checkout blocks and the trust notes after the
 * cart's checkout button.
 *
 * @param string $content Rendered block HTML.
 * @param array  $block   Parsed block.
 * @return string
 */
function overlay_sounds_render_wc_blocks( $content, $block ) {
	switch ( $block['blockName'] ) {
		case 'woocommerce/cart':
			return overlay_sounds_page_heading( __( 'Your cart', 'overlay-sounds-child' ), overlay_sounds_cart_count_meta() ) . $content;
		case 'woocommerce/checkout':
			return overlay_sounds_page_heading( __( 'Checkout', 'overlay-sounds-child' ) ) . $content;
		case 'woocommerce/proceed-to-checkout-block':
			return $content . overlay_sounds_cart_assurance();
	}

	return $content;
}
add_filter( 'render_block', 'overlay_sounds_render_wc_blocks', 20, 2 );

/**
 * Cart summary heading "Order summary" (block attribute; WooCommerce turns it into
 * data-content). Only when the owner has not set their own heading in the editor.
 *
 * @param array $parsed_block Parsed block.
 * @return array
 */
function overlay_sounds_wc_block_attributes( $parsed_block ) {
	if ( 'woocommerce/cart-order-summary-heading-block' === $parsed_block['blockName'] && empty( $parsed_block['attrs']['content'] ) ) {
		$parsed_block['attrs']['content'] = __( 'Order summary', 'overlay-sounds-child' );
	}

	return $parsed_block;
}
add_filter( 'render_block_data', 'overlay_sounds_wc_block_attributes' );

/**
 * My account heading (classic shortcode page).
 *
 * @param string $content Page content.
 * @return string
 */
function overlay_sounds_account_heading( $content ) {
	if ( is_account_page() && in_the_loop() && is_main_query() ) {
		return overlay_sounds_page_heading( __( 'My account', 'overlay-sounds-child' ) ) . $content;
	}

	return $content;
}
add_filter( 'the_content', 'overlay_sounds_account_heading', 5 );

/**
 * Cart/checkout line items: category and delivery note instead of the long description.
 *
 * @param array $item_data Item data rows.
 * @param array $cart_item Cart item.
 * @return array
 */
function overlay_sounds_cart_item_data( $item_data, $cart_item ) {
	$product = isset( $cart_item['data'] ) ? $cart_item['data'] : null;
	if ( ! $product instanceof WC_Product ) {
		return $item_data;
	}

	$category = overlay_sounds_product_category_name( $product );
	if ( $category ) {
		$item_data[] = array(
			'key'   => __( 'Category', 'overlay-sounds-child' ),
			'value' => $category,
		);
	}

	if ( $product->is_downloadable() ) {
		$item_data[] = array(
			'key'   => __( 'Delivery', 'overlay-sounds-child' ),
			'value' => __( 'Digital download, instant access after payment', 'overlay-sounds-child' ),
		);
	}

	return $item_data;
}
add_filter( 'woocommerce_get_item_data', 'overlay_sounds_cart_item_data', 10, 2 );

/**
 * Cart/checkout script: "Go to checkout" label and the live kit count.
 */
function overlay_sounds_enqueue_cart() {
	if ( ! is_cart() && ! is_checkout() ) {
		return;
	}

	wp_enqueue_script(
		'overlay-sounds-cart',
		get_stylesheet_directory_uri() . '/assets/js/cart.js',
		array( 'wp-data', 'wc-blocks-checkout', 'wc-blocks-data-store' ),
		overlay_sounds_asset_version( 'assets/js/cart.js' ),
		true
	);
	wp_localize_script(
		'overlay-sounds-cart',
		'overlaySoundsCart',
		array(
			'checkoutLabel' => __( 'Go to checkout', 'overlay-sounds-child' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'overlay_sounds_enqueue_cart', 30 );

/**
 * Login/register headings on My account (guests only): "Log in" and "Create account".
 * The register button shares the "Register" string, so it reads "Create account" too;
 * WooCommerce checks the field name, not the button text.
 */
function overlay_sounds_account_form_strings() {
	if ( is_account_page() && ! is_user_logged_in() ) {
		add_filter( 'gettext', 'overlay_sounds_account_gettext', 10, 3 );
	}
}
add_action( 'template_redirect', 'overlay_sounds_account_form_strings' );

/**
 * Replace the two WooCommerce form headings.
 *
 * @param string $translation Translated text.
 * @param string $text        Original text.
 * @param string $domain      Text domain.
 * @return string
 */
function overlay_sounds_account_gettext( $translation, $text, $domain ) {
	if ( 'woocommerce' !== $domain ) {
		return $translation;
	}
	if ( 'Login' === $text ) {
		return __( 'Log in', 'overlay-sounds-child' );
	}
	if ( 'Register' === $text ) {
		return __( 'Create account', 'overlay-sounds-child' );
	}

	return $translation;
}
