<?php
/**
 * Replace the empty-cart content of the Cart page (Cart block) with a short message
 * and a button to the shop. Only the inner blocks of woocommerce/empty-cart-block
 * change; the filled cart and the rest of the Cart block stay as WooCommerce made them.
 *
 * Run with WP-CLI only:  wp eval-file scripts/setup-empty-cart.php
 * Safe to run again: skipped when the new content is already there.
 * The previous content is kept as a page revision.
 *
 * @package Overlay_Sounds
 */

defined( 'WP_CLI' ) || exit;

if ( ! function_exists( 'wc_get_page_id' ) ) {
	WP_CLI::error( 'WooCommerce is not active.' );
}

$overlay_sounds_cart_id = wc_get_page_id( 'cart' );
$overlay_sounds_page    = $overlay_sounds_cart_id > 0 ? get_post( $overlay_sounds_cart_id ) : null;

if ( ! $overlay_sounds_page ) {
	WP_CLI::error( 'Cart page not found.' );
}
if ( false !== strpos( $overlay_sounds_page->post_content, 'os-empty-cart' ) ) {
	WP_CLI::success( "Cart page #{$overlay_sounds_cart_id} already has the new empty state. Nothing changed." );
	return;
}
if ( false === strpos( $overlay_sounds_page->post_content, 'wp:woocommerce/empty-cart-block' ) ) {
	WP_CLI::error( "Cart page #{$overlay_sounds_cart_id} has no Cart block empty state. Nothing changed." );
}

$overlay_sounds_shop_url = esc_url( wc_get_page_permalink( 'shop' ) );
$overlay_sounds_title    = esc_html__( 'Your cart is empty', 'overlay-sounds-child' );
$overlay_sounds_text     = esc_html__( 'Find your next kit in the shop.', 'overlay-sounds-child' );
$overlay_sounds_button   = esc_html__( 'Browse all kits', 'overlay-sounds-child' );

$overlay_sounds_inner = <<<HTML
<!-- wp:heading {"textAlign":"center","className":"with-empty-cart-icon wc-block-cart__empty-cart__title os-empty-cart__title"} -->
<h2 class="wp-block-heading has-text-align-center with-empty-cart-icon wc-block-cart__empty-cart__title os-empty-cart__title">{$overlay_sounds_title}</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"os-empty-cart__text"} -->
<p class="has-text-align-center os-empty-cart__text">{$overlay_sounds_text}</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"os-empty-cart__button"} -->
<div class="wp-block-button os-empty-cart__button"><a class="wp-block-button__link wp-element-button" href="{$overlay_sounds_shop_url}">{$overlay_sounds_button}</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
HTML;

// Replace only what is between the empty-cart-block wrapper tags.
$overlay_sounds_new = preg_replace(
	'#(<!-- wp:woocommerce/empty-cart-block -->\s*<div class="wp-block-woocommerce-empty-cart-block">).*?(</div>\s*<!-- /wp:woocommerce/empty-cart-block -->)#s',
	'$1' . str_replace( '$', '\$', $overlay_sounds_inner ) . '$2',
	$overlay_sounds_page->post_content,
	1,
	$overlay_sounds_count
);

if ( 1 !== $overlay_sounds_count || null === $overlay_sounds_new ) {
	WP_CLI::error( 'Could not find the expected empty-cart markup. Nothing changed.' );
}

wp_save_post_revision( $overlay_sounds_cart_id );
$overlay_sounds_result = wp_update_post(
	array(
		'ID'           => $overlay_sounds_cart_id,
		'post_content' => wp_slash( $overlay_sounds_new ), // wp_update_post() unslashes its input.
	),
	true
);

if ( is_wp_error( $overlay_sounds_result ) ) {
	WP_CLI::error( $overlay_sounds_result->get_error_message() );
}

WP_CLI::success( "Updated the empty cart on page #{$overlay_sounds_cart_id} (previous version saved as a revision)." );
