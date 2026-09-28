<?php
/**
 * Plugin Name:       Overlay Sounds Core
 * Description:       Business logic for the Overlay Sounds music store.
 * Version:           0.2.0
 * Requires at least: 6.5
 * Requires PHP:      8.2
 * Requires Plugins:  woocommerce
 * Text Domain:       overlay-sounds-core
 *
 * @package Overlay_Sounds_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Downloadable products (kits) are sold individually: one per order, no quantity field.
 * Buying the same kit twice gives the customer nothing extra.
 *
 * @param bool       $sold_individually Current value from the product settings.
 * @param WC_Product $product           Product.
 * @return bool
 */
function overlay_sounds_core_sold_individually( $sold_individually, $product ) {
	if ( $product instanceof WC_Product && $product->is_downloadable() ) {
		return true;
	}

	return $sold_individually;
}
add_filter( 'woocommerce_is_sold_individually', 'overlay_sounds_core_sold_individually', 10, 2 );
