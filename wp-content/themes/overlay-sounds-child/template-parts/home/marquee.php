<?php
/**
 * Home [2] Marquee: endless strip (CSS animation, stops with reduced motion).
 * The moving copy is decorative; screen readers get the text once.
 *
 * @package Overlay_Sounds_Child
 */

defined( 'ABSPATH' ) || exit;

$overlay_sounds_items = array(
	__( 'Overlay Sounds', 'overlay-sounds-child' ),
	__( 'Built between sounds', 'overlay-sounds-child' ),
);
?>
<section class="os-marquee" aria-label="<?php esc_attr_e( 'Overlay Sounds, built between sounds', 'overlay-sounds-child' ); ?>">
	<div class="os-marquee__track" aria-hidden="true">
		<?php for ( $overlay_sounds_half = 0; $overlay_sounds_half < 2; $overlay_sounds_half++ ) : ?>
			<div class="os-marquee__group">
				<?php for ( $overlay_sounds_i = 0; $overlay_sounds_i < 3; $overlay_sounds_i++ ) : ?>
					<?php foreach ( $overlay_sounds_items as $overlay_sounds_item ) : ?>
						<span class="os-marquee__item"><?php echo esc_html( $overlay_sounds_item ); ?></span>
						<span class="os-marquee__star">&#10022;</span>
					<?php endforeach; ?>
				<?php endfor; ?>
			</div>
		<?php endfor; ?>
	</div>
</section>
