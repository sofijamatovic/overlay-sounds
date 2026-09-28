<?php
/**
 * Site footer: the "finale". Same ink as the page above, blue light rising from the
 * bottom (the hero background, flipped), one compact row of links, the brand line
 * across the full width, and a thin bottom bar.
 *
 * Home gets the full-size version; all other pages use the compact modifier
 * (smaller brand line) so it does not dominate shopping pages.
 *
 * @package Overlay_Sounds_Child
 */

defined( 'ABSPATH' ) || exit;

$overlay_sounds_icon    = get_stylesheet_directory_uri() . '/assets/img/icon-white.svg';
$overlay_sounds_light   = get_stylesheet_directory_uri() . '/assets/img/hero-bg-';
$overlay_sounds_cats    = overlay_sounds_get_kit_categories();
$overlay_sounds_legal   = overlay_sounds_get_legal_links();
$overlay_sounds_wc      = function_exists( 'wc_get_page_permalink' );
$overlay_sounds_social  = overlay_sounds_get_social_links();
$overlay_sounds_compact = ! is_front_page();
?>
<footer class="os-footer<?php echo $overlay_sounds_compact ? ' os-footer--compact' : ''; ?>">
	<div class="os-footer__light" aria-hidden="true">
		<img
			src="<?php echo esc_url( $overlay_sounds_light . '960.webp' ); ?>"
			srcset="<?php echo esc_url( $overlay_sounds_light . '960.webp' ); ?> 960w, <?php echo esc_url( $overlay_sounds_light . '1920.webp' ); ?> 1920w"
			sizes="100vw"
			width="1920"
			height="900"
			alt=""
			loading="lazy"
			decoding="async"
		>
	</div>

	<div class="os-footer__top">
		<a class="os-footer__home" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img class="os-footer__icon" src="<?php echo esc_url( $overlay_sounds_icon ); ?>" width="40" height="40" alt="<?php esc_attr_e( 'Overlay Sounds home', 'overlay-sounds-child' ); ?>" loading="lazy">
		</a>

		<?php if ( $overlay_sounds_wc ) : ?>
			<nav class="os-footer__nav" aria-label="<?php esc_attr_e( 'Footer', 'overlay-sounds-child' ); ?>">
				<ul>
					<li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Shop', 'overlay-sounds-child' ); ?></a></li>
					<?php foreach ( $overlay_sounds_cats as $overlay_sounds_cat ) : ?>
						<li><a href="<?php echo esc_url( overlay_sounds_term_url( $overlay_sounds_cat ) ); ?>"><?php echo esc_html( $overlay_sounds_cat->name ); ?></a></li>
					<?php endforeach; ?>
					<li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'Account', 'overlay-sounds-child' ); ?></a></li>
					<li><a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'Cart', 'overlay-sounds-child' ); ?></a></li>
				</ul>
			</nav>
		<?php endif; ?>

		<ul class="os-social" aria-label="<?php esc_attr_e( 'Social', 'overlay-sounds-child' ); ?>">
			<?php foreach ( $overlay_sounds_social as $overlay_sounds_link ) : ?>
				<li>
					<a
						class="os-social__link"
						href="<?php echo esc_url( $overlay_sounds_link['url'] ); ?>"
						target="_blank"
						rel="noopener noreferrer"
						aria-label="<?php echo esc_attr( sprintf( /* translators: %s: e.g. "Makavel on YouTube". */ __( '%s, opens in a new tab', 'overlay-sounds-child' ), $overlay_sounds_link['label'] ) ); ?>"
					>
						<?php echo overlay_sounds_social_icon( $overlay_sounds_link['icon'] ); ?>
						<span><?php echo esc_html( $overlay_sounds_link['short'] ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>

	<p class="os-footer__slogan">
		<span class="os-footer__slogan-line"><?php esc_html_e( 'Built', 'overlay-sounds-child' ); ?> <?php echo overlay_sounds_between(); ?></span>
		<span class="os-footer__slogan-line"><?php esc_html_e( 'Sounds', 'overlay-sounds-child' ); ?></span>
	</p>

	<div class="os-footer__bar">
		<p class="os-footer__copy">
			<?php
			/* translators: %s: current year. */
			echo esc_html( sprintf( __( '© %s Overlay Sounds', 'overlay-sounds-child' ), wp_date( 'Y' ) ) );
			?>
			<span class="os-footer__credit"><?php esc_html_e( 'Site by smatovic', 'overlay-sounds-child' ); ?></span>
		</p>
		<ul class="os-footer__meta">
			<?php foreach ( $overlay_sounds_legal as $overlay_sounds_page ) : ?>
				<li><a href="<?php echo esc_url( $overlay_sounds_page['url'] ); ?>"><?php echo esc_html( $overlay_sounds_page['title'] ); ?></a></li>
			<?php endforeach; ?>
			<?php // TODO: legal links appear here once Terms, Refund policy or Privacy policy is published. ?>
			<li><a class="os-to-top" href="#wrapper"><?php esc_html_e( 'Back to top', 'overlay-sounds-child' ); ?></a></li>
		</ul>
	</div>
</footer>
