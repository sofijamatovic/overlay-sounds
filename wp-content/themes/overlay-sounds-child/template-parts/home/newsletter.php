<?php
/**
 * Home [7] Newsletter: "Coming soon". The form is disabled and has no action,
 * so no data is sent or stored.
 *
 * TODO: connect to a real newsletter handler once one is chosen (nonce, consent, rate limit).
 *
 * @package Overlay_Sounds_Child
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="os-section os-newsletter" aria-labelledby="os-newsletter-title">
	<div class="os-newsletter__inner">
		<h2 id="os-newsletter-title" class="os-section__title"><?php esc_html_e( 'New kits first', 'overlay-sounds-child' ); ?></h2>
		<p id="os-newsletter-note" class="os-newsletter__note"><?php esc_html_e( 'Newsletter coming soon.', 'overlay-sounds-child' ); ?></p>

		<form class="os-newsletter__form" aria-describedby="os-newsletter-note">
			<label class="screen-reader-text" for="os-newsletter-email"><?php esc_html_e( 'Email address', 'overlay-sounds-child' ); ?></label>
			<input id="os-newsletter-email" class="os-newsletter__input" type="email" placeholder="<?php esc_attr_e( 'your@email.com', 'overlay-sounds-child' ); ?>" disabled>
			<button class="os-btn os-btn--glass" type="submit" disabled><?php echo overlay_sounds_brand_button_label( __( 'Coming soon', 'overlay-sounds-child' ) ); ?></button>
		</form>
	</div>
</section>
