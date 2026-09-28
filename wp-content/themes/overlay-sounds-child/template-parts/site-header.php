<?php
/**
 * Site header: icon + wordmark, Shop, Kits, Account, Cart.
 *
 * Without JavaScript the menu is always visible (it wraps under the logo on mobile);
 * nav.js turns it into a full-screen menu below 900px.
 *
 * @package Overlay_Sounds_Child
 */

defined( 'ABSPATH' ) || exit;

$overlay_sounds_icon = get_stylesheet_directory_uri() . '/assets/img/icon-white-';
$overlay_sounds_kits = overlay_sounds_get_kit_menu_items();
$overlay_sounds_wc   = function_exists( 'wc_get_page_permalink' );
?>
<header id="os-header" class="os-header<?php echo is_front_page() ? ' is-home' : ''; ?>">
	<div class="os-header__inner">
		<a class="os-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<img
				class="os-brand__icon"
				src="<?php echo esc_url( $overlay_sounds_icon . '96.webp' ); ?>"
				srcset="<?php echo esc_url( $overlay_sounds_icon . '96.webp' ); ?> 1x, <?php echo esc_url( $overlay_sounds_icon . '192.webp' ); ?> 2x"
				width="36"
				height="36"
				alt=""
			>
			<span class="os-brand__word"><?php esc_html_e( 'Overlay Sounds', 'overlay-sounds-child' ); ?></span>
		</a>

		<button class="os-nav-toggle" type="button" aria-expanded="false" aria-controls="os-nav" hidden>
			<span class="os-nav-toggle__bars" aria-hidden="true"></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'overlay-sounds-child' ); ?></span>
		</button>

		<nav id="os-nav" class="os-nav" aria-label="<?php esc_attr_e( 'Main', 'overlay-sounds-child' ); ?>">
			<ul class="os-nav__list">
				<?php if ( $overlay_sounds_wc ) : ?>
					<li class="os-nav__item">
						<a class="os-nav__link os-nav__link--shop" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Shop', 'overlay-sounds-child' ); ?></a>
					</li>
				<?php endif; ?>

				<?php if ( $overlay_sounds_kits ) : ?>
					<li class="os-nav__item os-nav__item--kits">
						<details class="os-kits">
							<summary class="os-nav__link os-nav__link--line os-kits__toggle"><?php esc_html_e( 'Kits', 'overlay-sounds-child' ); ?></summary>
							<div class="os-kits__panel">
								<ul class="os-kits__grid">
									<?php foreach ( $overlay_sounds_kits as $overlay_sounds_kit ) : ?>
										<li class="os-kits__card">
											<a class="os-kits__link" href="<?php echo esc_url( overlay_sounds_term_url( $overlay_sounds_kit['term'] ) ); ?>">
												<span class="os-kits__cover">
													<?php
													if ( $overlay_sounds_kit['image_id'] ) {
														echo wp_get_attachment_image(
															$overlay_sounds_kit['image_id'],
															'woocommerce_thumbnail',
															false,
															array(
																'alt'     => '',
																'loading' => 'lazy',
																'sizes'   => '(min-width: 900px) 12rem, 40vw',
															)
														);
													}
													?>
												</span>
												<span class="os-kits__name"><?php echo esc_html( $overlay_sounds_kit['term']->name ); ?></span>
												<span class="os-kits__count">
													<?php
													echo esc_html(
														sprintf(
															/* translators: %d: number of kits in the category. */
															_n( '%d kit', '%d kits', (int) $overlay_sounds_kit['term']->count, 'overlay-sounds-child' ),
															(int) $overlay_sounds_kit['term']->count
														)
													);
													?>
												</span>
											</a>
										</li>
									<?php endforeach; ?>
								</ul>
								<?php if ( $overlay_sounds_wc ) : ?>
									<a class="os-kits__all" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'All kits', 'overlay-sounds-child' ); ?></a>
								<?php endif; ?>
							</div>
						</details>
					</li>
				<?php endif; ?>

				<?php if ( $overlay_sounds_wc ) : ?>
					<li class="os-nav__item">
						<a class="os-nav__link os-nav__link--line" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'Account', 'overlay-sounds-child' ); ?></a>
					</li>
					<li class="os-nav__item">
						<a class="os-nav__link os-nav__link--line os-cart-link" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
							<?php esc_html_e( 'Cart', 'overlay-sounds-child' ); ?>
							<?php echo overlay_sounds_cart_count_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped when built. ?>
						</a>
					</li>
				<?php endif; ?>
			</ul>
		</nav>
	</div>
</header>
