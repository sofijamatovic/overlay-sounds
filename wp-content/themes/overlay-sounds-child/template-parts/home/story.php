<?php
/**
 * Home [5] About us: one scene. A full-bleed studio photo melts into the page and stays
 * (sticky) while the text scrolls over its faded edge: intro, three big beats, outro,
 * then the brand line across the full width, where the photo is released.
 *
 * The wording is the owner's and must not be edited; only the grouping is ours.
 * Motion lives in home.js; without JS or with reduced motion everything is visible.
 * DESIGN.md phase 2: move this text to fields the shop manager can edit.
 *
 * @package Overlay_Sounds_Child
 */

defined( 'ABSPATH' ) || exit;

$overlay_sounds_intro = array(
	__( 'OVERLAY SOUNDS was created for producers who are always looking for that one sound that changes everything.', 'overlay-sounds-child' ),
	__( 'Founded by Makavel, a producer who sees music as a way of life, the brand is built around passion, instinct and the desire to create something with its own identity.', 'overlay-sounds-child' ),
);

$overlay_sounds_beats = array(
	__( 'A loop can start an idea.', 'overlay-sounds-child' ),
	__( 'A texture can set the mood.', 'overlay-sounds-child' ),
	__( 'A small detail can turn an empty project into something worth finishing.', 'overlay-sounds-child' ),
);

$overlay_sounds_outro = array(
	__( "That's the feeling behind everything we make.", 'overlay-sounds-child' ),
	__( 'We focus on sounds with character — sounds you can flip, reshape and make your own.', 'overlay-sounds-child' ),
	__( 'Nothing is made just to fill space.', 'overlay-sounds-child' ),
	__( 'Every sound is there for a reason.', 'overlay-sounds-child' ),
);

// Studio photo: EXIF orientation applied, all metadata (incl. GPS) removed; see assets/img.
$overlay_sounds_photo = get_stylesheet_directory_uri() . '/assets/img/about-makavel-';
?>
<section class="os-story" aria-labelledby="os-story-title">
	<div class="os-story__scene">
		<div class="os-story__media">
			<div class="os-story__glow" aria-hidden="true"></div>
			<figure class="os-story__frame">
				<img
					class="os-story__img"
					src="<?php echo esc_url( $overlay_sounds_photo . '800.webp' ); ?>"
					srcset="<?php echo esc_url( $overlay_sounds_photo . '800.webp' ); ?> 800w, <?php echo esc_url( $overlay_sounds_photo . '1400.webp' ); ?> 1400w"
					sizes="(min-width: 900px) 55vw, 100vw"
					width="1400"
					height="1867"
					alt="<?php esc_attr_e( 'Makavel producing in his studio', 'overlay-sounds-child' ); ?>"
					loading="lazy"
					decoding="async"
				>
				<span class="os-story__shade" aria-hidden="true"></span>
			</figure>
		</div>

		<div class="os-story__content">
			<h2 id="os-story-title" class="os-story__eyebrow"><?php esc_html_e( 'About us', 'overlay-sounds-child' ); ?></h2>

			<p class="os-story__prose">
				<?php foreach ( $overlay_sounds_intro as $overlay_sounds_line ) : ?>
					<span class="os-story__line"><?php echo esc_html( $overlay_sounds_line ); ?></span>
				<?php endforeach; ?>
			</p>

			<div class="os-story__beats">
				<?php foreach ( $overlay_sounds_beats as $overlay_sounds_beat ) : ?>
					<p class="os-story__beat"><span class="os-story__beat-text"><?php echo esc_html( $overlay_sounds_beat ); ?></span></p>
				<?php endforeach; ?>
			</div>

			<p class="os-story__prose">
				<?php foreach ( $overlay_sounds_outro as $overlay_sounds_line ) : ?>
					<span class="os-story__line"><?php echo esc_html( $overlay_sounds_line ); ?></span>
				<?php endforeach; ?>
			</p>
		</div>
	</div>

	<p class="os-story__slogan">
		<?php esc_html_e( 'Built', 'overlay-sounds-child' ); ?>
		<span class="script"><?php esc_html_e( 'Between', 'overlay-sounds-child' ); ?></span>
		<?php esc_html_e( 'Sounds', 'overlay-sounds-child' ); ?>
	</p>
</section>
