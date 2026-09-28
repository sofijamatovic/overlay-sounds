<?php
/**
 * Product card in the shop grid (and "More kits"): cover, name, category, price.
 *
 * Child theme override of woocommerce/templates/content-product.php. The default
 * loop hooks are intentionally not fired here; the card markup is ours.
 * The play button slot is rendered only when the product has a preview.
 *
 * @package Overlay_Sounds_Child
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}

$overlay_sounds_link     = $product->get_permalink();
$overlay_sounds_category = overlay_sounds_product_category_name( $product );
$overlay_sounds_preview  = overlay_sounds_get_preview_url( $product );
?>
<li <?php wc_product_class( 'os-product-card', $product ); ?>>
	<a class="os-product-card__link" href="<?php echo esc_url( $overlay_sounds_link ); ?>">
		<span class="os-product-card__cover">
			<?php
			echo overlay_sounds_kses_image(
				$product->get_image(
					'woocommerce_thumbnail',
					array(
						'loading' => 'lazy',
						'sizes'   => '(min-width: 1200px) 22vw, (min-width: 768px) 30vw, 46vw',
					)
				)
			);
			?>
			<?php if ( $product->is_on_sale() ) : ?>
				<?php echo wp_kses_post( overlay_sounds_sale_flash() ); ?>
			<?php endif; ?>
		</span>
		<span class="os-product-card__name"><?php echo esc_html( $product->get_name() ); ?></span>
	</a>

	<?php if ( $overlay_sounds_category ) : ?>
		<span class="os-product-card__cat"><?php echo esc_html( $overlay_sounds_category ); ?></span>
	<?php endif; ?>

	<span class="os-product-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>

	<?php if ( $overlay_sounds_preview ) : ?>
		<?php // TODO: styled play button wired to the preview player. ?>
		<button class="os-product-card__play" type="button" data-preview="<?php echo esc_url( $overlay_sounds_preview ); ?>">
			<span class="screen-reader-text">
				<?php
				/* translators: %s: product name. */
				echo esc_html( sprintf( __( 'Play preview of %s', 'overlay-sounds-child' ), $product->get_name() ) );
				?>
			</span>
		</button>
	<?php endif; ?>
</li>
