<?php
/**
 * Home [1] Hero: Veljko's background (hero-3 without text) over a CSS gradient fallback,
 * "BUILT Between SOUNDS" as real HTML text in the theme fonts, one button.
 *
 * The background is the LCP image: preloaded in <head> (inc/home.php), never lazy.
 * TODO: switch "Between" to Veljko's SVG or font once available (option a/c).
 *
 * @package Overlay_Sounds_Child
 */

defined( 'ABSPATH' ) || exit;

$overlay_sounds_shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$overlay_sounds_bg   = overlay_sounds_hero_bg();
?>
<section class="os-hero" aria-labelledby="os-hero-title">
	<div class="os-hero__bg" aria-hidden="true">
		<img
			class="os-hero__img"
			src="<?php echo esc_url( $overlay_sounds_bg['src'] ); ?>"
			srcset="<?php echo esc_attr( $overlay_sounds_bg['srcset'] ); ?>"
			sizes="<?php echo esc_attr( $overlay_sounds_bg['sizes'] ); ?>"
			width="1920"
			height="900"
			alt=""
			fetchpriority="high"
			decoding="async"
		>
	</div>

	<div class="os-hero__content">
		<h1 id="os-hero-title" class="os-hero__title">
			<span class="os-hero__title-inner">
				<?php esc_html_e( 'Built', 'overlay-sounds-child' ); ?>
				<?php echo overlay_sounds_between(); ?>
				<?php esc_html_e( 'Sounds', 'overlay-sounds-child' ); ?>
			</span>
		</h1>

		<p class="os-hero__cta">
			<a class="os-btn os-btn--glass" href="<?php echo esc_url( $overlay_sounds_shop ); ?>"><?php echo overlay_sounds_brand_button_label( __( 'Shop kits', 'overlay-sounds-child' ) ); ?></a>
		</p>
	</div>
</section>
