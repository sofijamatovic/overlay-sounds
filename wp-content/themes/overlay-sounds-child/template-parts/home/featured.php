<?php
/**
 * Home [3] Featured kit: the WooCommerce product marked as featured.
 * Not rendered when no product is featured.
 *
 * @package Overlay_Sounds_Child
 */

defined( 'ABSPATH' ) || exit;

$overlay_sounds_featured = overlay_sounds_home_featured_product();
if ( ! $overlay_sounds_featured ) {
	return;
}

$overlay_sounds_link = $overlay_sounds_featured->get_permalink();
?>
<section class="os-section os-featured" aria-labelledby="os-featured-title">
	<div class="os-featured__inner">
		<a class="os-featured__cover" href="<?php echo esc_url( $overlay_sounds_link ); ?>" tabindex="-1" aria-hidden="true">
			<?php
			echo overlay_sounds_kses_image(
				$overlay_sounds_featured->get_image(
					'woocommerce_single',
					array(
						'loading' => 'lazy',
						'sizes'   => '(min-width: 900px) 50vw, 100vw',
					)
				)
			);
			?>
		</a>

		<div class="os-featured__body">
			<p class="os-eyebrow"><?php esc_html_e( 'Featured kit', 'overlay-sounds-child' ); ?></p>
			<h2 id="os-featured-title" class="os-featured__name">
				<a href="<?php echo esc_url( $overlay_sounds_link ); ?>"><?php echo esc_html( $overlay_sounds_featured->get_name() ); ?></a>
			</h2>
			<p class="os-featured__price"><?php echo wp_kses_post( $overlay_sounds_featured->get_price_html() ); ?></p>

			<?php if ( $overlay_sounds_featured->get_short_description() ) : ?>
				<div class="os-featured__text"><?php echo wp_kses_post( wpautop( $overlay_sounds_featured->get_short_description() ) ); ?></div>
			<?php endif; ?>

			<div class="os-featured__actions">
				<?php
				// Standard WooCommerce loop button (AJAX add to cart, plain link without JS).
				// The template function reads the global product, so set it and restore it.
				$overlay_sounds_prev = isset( $GLOBALS['product'] ) ? $GLOBALS['product'] : null;
				$GLOBALS['product']  = $overlay_sounds_featured; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- WooCommerce global, restored below.
				woocommerce_template_loop_add_to_cart();
				$GLOBALS['product'] = $overlay_sounds_prev; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- restoring the previous value.
				?>
				<?php // TODO: mp3 preview player (DESIGN.md) goes here. ?>
				<div class="os-preview-slot" data-product-id="<?php echo esc_attr( $overlay_sounds_featured->get_id() ); ?>">
					<?php esc_html_e( 'Preview coming soon', 'overlay-sounds-child' ); ?>
				</div>
			</div>
		</div>
	</div>
</section>
