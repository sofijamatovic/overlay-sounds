<?php
/**
 * Site footer: icon + slogan, link columns, copyright.
 *
 * @package Overlay_Sounds_Child
 */

defined( 'ABSPATH' ) || exit;

$overlay_sounds_icon   = get_stylesheet_directory_uri() . '/assets/img/icon-white-';
$overlay_sounds_cats   = overlay_sounds_get_kit_categories();
$overlay_sounds_legal  = overlay_sounds_get_legal_links();
$overlay_sounds_wc     = function_exists( 'wc_get_page_permalink' );
$overlay_sounds_social = overlay_sounds_get_social_links();
?>
<footer class="os-footer">
	<div class="os-footer__inner">
		<div class="os-footer__brand">
			<img
				class="os-footer__icon"
				src="<?php echo esc_url( $overlay_sounds_icon . '96.webp' ); ?>"
				srcset="<?php echo esc_url( $overlay_sounds_icon . '96.webp' ); ?> 1x, <?php echo esc_url( $overlay_sounds_icon . '192.webp' ); ?> 2x"
				width="56"
				height="56"
				alt="<?php esc_attr_e( 'Overlay Sounds', 'overlay-sounds-child' ); ?>"
				loading="lazy"
			>
			<p class="os-footer__slogan">
				<?php esc_html_e( 'Built', 'overlay-sounds-child' ); ?>
				<span class="script"><?php esc_html_e( 'Between', 'overlay-sounds-child' ); ?></span>
				<?php esc_html_e( 'Sounds', 'overlay-sounds-child' ); ?>
			</p>
		</div>

		<div class="os-footer__cols">
			<?php if ( $overlay_sounds_wc ) : ?>
				<nav class="os-footer__col" aria-labelledby="os-footer-shop">
					<h2 id="os-footer-shop" class="os-footer__title"><?php esc_html_e( 'Shop', 'overlay-sounds-child' ); ?></h2>
					<ul>
						<li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'All kits', 'overlay-sounds-child' ); ?></a></li>
						<?php foreach ( $overlay_sounds_cats as $overlay_sounds_cat ) : ?>
							<li><a href="<?php echo esc_url( overlay_sounds_term_url( $overlay_sounds_cat ) ); ?>"><?php echo esc_html( $overlay_sounds_cat->name ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>

				<nav class="os-footer__col" aria-labelledby="os-footer-account">
					<h2 id="os-footer-account" class="os-footer__title"><?php esc_html_e( 'Account', 'overlay-sounds-child' ); ?></h2>
					<ul>
						<li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'My account', 'overlay-sounds-child' ); ?></a></li>
						<li><a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'Cart', 'overlay-sounds-child' ); ?></a></li>
					</ul>
				</nav>
			<?php endif; ?>

			<?php if ( $overlay_sounds_legal ) : ?>
				<nav class="os-footer__col" aria-labelledby="os-footer-legal">
					<h2 id="os-footer-legal" class="os-footer__title"><?php esc_html_e( 'Legal', 'overlay-sounds-child' ); ?></h2>
					<ul>
						<?php foreach ( $overlay_sounds_legal as $overlay_sounds_link ) : ?>
							<li><a href="<?php echo esc_url( $overlay_sounds_link['url'] ); ?>"><?php echo esc_html( $overlay_sounds_link['title'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>
			<?php // TODO: Legal column appears once Terms, Refund policy or Privacy policy is published. ?>

			<nav class="os-footer__col" aria-labelledby="os-footer-social">
				<h2 id="os-footer-social" class="os-footer__title"><?php esc_html_e( 'Social', 'overlay-sounds-child' ); ?></h2>
				<ul>
					<?php foreach ( $overlay_sounds_social as $overlay_sounds_link ) : ?>
						<li>
							<a
								href="<?php echo esc_url( $overlay_sounds_link['url'] ); ?>"
								target="_blank"
								rel="noopener noreferrer"
								aria-label="<?php echo esc_attr( sprintf( /* translators: %s: link text, e.g. "Makavel on YouTube". */ __( '%s (opens in a new tab)', 'overlay-sounds-child' ), $overlay_sounds_link['label'] ) ); ?>"
							><?php echo esc_html( $overlay_sounds_link['label'] ); ?></a>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>
		</div>
	</div>

	<div class="os-footer__bar">
		<p>
			<?php
			/* translators: %s: current year. */
			echo esc_html( sprintf( __( '© %s Overlay Sounds', 'overlay-sounds-child' ), wp_date( 'Y' ) ) );
			?>
		</p>
	</div>
</footer>
