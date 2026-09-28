/**
 * Cart / checkout blocks, via WooCommerce's public extension points only:
 * - "Go to checkout" label (registerCheckoutFilters);
 * - keeps the "1 kit" line under the cart title in sync with the cart store.
 */
( function () {
	'use strict';

	var settings = window.overlaySoundsCart || {};
	var checkout = window.wc && window.wc.blocksCheckout;

	if ( checkout && checkout.registerCheckoutFilters && settings.checkoutLabel ) {
		checkout.registerCheckoutFilters( 'overlay-sounds', {
			proceedToCheckoutButtonLabel: function () {
				return settings.checkoutLabel;
			},
		} );
	}

	var meta = document.querySelector( '[data-os-cart-count]' );
	var data = window.wp && window.wp.data;
	if ( ! meta || ! data || ! data.select( 'wc/store/cart' ) ) {
		return;
	}

	var last = null;
	data.subscribe( function () {
		var cart = data.select( 'wc/store/cart' ).getCartData();
		var count = cart && typeof cart.itemsCount === 'number' ? cart.itemsCount : null;
		if ( null === count || count === last ) {
			return;
		}
		last = count;
		var format = 1 === count ? meta.dataset.singular : meta.dataset.plural;
		meta.textContent = format.replace( '%d', String( count ) );
		meta.hidden = 0 === count;
	} );
}() );
