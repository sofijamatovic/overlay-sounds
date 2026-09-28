<?php
/**
 * Home [4] Categories: large tiles, revealed one by one while pinned (home.js).
 * Without JS or with reduced motion all tiles are simply visible.
 *
 * @package Overlay_Sounds_Child
 */

defined( 'ABSPATH' ) || exit;

$overlay_sounds_cats = overlay_sounds_get_kit_categories();
if ( ! $overlay_sounds_cats ) {
	return;
}
?>
<section class="os-section os-cats" aria-labelledby="os-cats-title">
	<div class="os-cats__inner">
		<h2 id="os-cats-title" class="os-section__title"><?php esc_html_e( 'Kits', 'overlay-sounds-child' ); ?></h2>

		<ul class="os-cats__grid">
			<?php foreach ( $overlay_sounds_cats as $overlay_sounds_index => $overlay_sounds_cat ) : ?>
				<li class="os-cats__tile" style="--i: <?php echo absint( $overlay_sounds_index ); ?>">
					<a class="os-cats__link" href="<?php echo esc_url( overlay_sounds_term_url( $overlay_sounds_cat ) ); ?>">
						<span class="os-cats__name"><?php echo esc_html( $overlay_sounds_cat->name ); ?></span>
						<span class="os-cats__count">
							<?php
							echo esc_html(
								sprintf(
									/* translators: %d: number of kits in the category. */
									_n( '%d kit', '%d kits', (int) $overlay_sounds_cat->count, 'overlay-sounds-child' ),
									(int) $overlay_sounds_cat->count
								)
							);
							?>
						</span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
