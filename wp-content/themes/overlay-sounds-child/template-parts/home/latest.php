<?php
/**
 * Home [6] Latest kits: horizontal row of the newest products (native scroll + snap,
 * swipe on mobile, keyboard-scrollable).
 *
 * @package Overlay_Sounds_Child
 */

defined( 'ABSPATH' ) || exit;

$overlay_sounds_latest = overlay_sounds_home_latest_products( 8 );
if ( ! $overlay_sounds_latest ) {
	return;
}

$overlay_sounds_shop = wc_get_page_permalink( 'shop' );
?>
<section class="os-section os-latest" aria-labelledby="os-latest-title">
	<div class="os-latest__head">
		<h2 id="os-latest-title" class="os-section__title"><?php esc_html_e( 'Latest kits', 'overlay-sounds-child' ); ?></h2>
		<a class="os-link-arrow" href="<?php echo esc_url( $overlay_sounds_shop ); ?>"><?php esc_html_e( 'View all', 'overlay-sounds-child' ); ?></a>
	</div>

	<div class="os-latest__scroller" tabindex="0" role="region" aria-label="<?php esc_attr_e( 'Latest kits, scroll horizontally', 'overlay-sounds-child' ); ?>">
		<ul class="os-latest__row">
			<?php foreach ( $overlay_sounds_latest as $overlay_sounds_product ) : ?>
				<li class="os-card">
					<a class="os-card__link" href="<?php echo esc_url( $overlay_sounds_product->get_permalink() ); ?>">
						<span class="os-card__cover">
							<?php
							echo overlay_sounds_kses_image(
								$overlay_sounds_product->get_image(
									'woocommerce_thumbnail',
									array(
										'loading' => 'lazy',
										'sizes'   => '(min-width: 900px) 22vw, 70vw',
									)
								)
							);
							?>
						</span>
						<span class="os-card__name"><?php echo esc_html( $overlay_sounds_product->get_name() ); ?></span>
						<span class="os-card__price"><?php echo wp_kses_post( $overlay_sounds_product->get_price_html() ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
