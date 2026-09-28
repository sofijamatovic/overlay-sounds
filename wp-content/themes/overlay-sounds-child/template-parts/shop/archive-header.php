<?php
/**
 * Shop / category heading with the category filter as a row of links.
 * Replaces Kadence's archive title banner (disabled in inc/woocommerce.php).
 *
 * @package Overlay_Sounds_Child
 */

defined( 'ABSPATH' ) || exit;

$overlay_sounds_current = is_product_category() ? get_queried_object() : null;
$overlay_sounds_title   = $overlay_sounds_current ? single_term_title( '', false ) : __( 'All kits', 'overlay-sounds-child' );
$overlay_sounds_cats    = overlay_sounds_get_kit_categories();
$overlay_sounds_shop    = wc_get_page_permalink( 'shop' );
?>
<header class="os-shop-head">
	<p class="os-eyebrow"><?php esc_html_e( 'Shop', 'overlay-sounds-child' ); ?></p>
	<h1 class="os-shop-head__title"><?php echo esc_html( $overlay_sounds_title ); ?></h1>

	<?php if ( $overlay_sounds_current && term_description() ) : ?>
		<div class="os-shop-head__desc"><?php echo wp_kses_post( term_description() ); ?></div>
	<?php endif; ?>

	<?php if ( $overlay_sounds_cats ) : ?>
		<nav class="os-filter" aria-label="<?php esc_attr_e( 'Kit categories', 'overlay-sounds-child' ); ?>">
			<ul class="os-filter__list">
				<li>
					<a class="os-filter__link" href="<?php echo esc_url( $overlay_sounds_shop ); ?>"<?php echo is_shop() ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'All', 'overlay-sounds-child' ); ?></a>
				</li>
				<?php foreach ( $overlay_sounds_cats as $overlay_sounds_cat ) : ?>
					<?php $overlay_sounds_is_current = $overlay_sounds_current && (int) $overlay_sounds_current->term_id === (int) $overlay_sounds_cat->term_id; ?>
					<li>
						<a class="os-filter__link" href="<?php echo esc_url( overlay_sounds_term_url( $overlay_sounds_cat ) ); ?>"<?php echo $overlay_sounds_is_current ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $overlay_sounds_cat->name ); ?></a>
					</li>
				<?php endforeach; ?>
			</ul>
		</nav>
	<?php endif; ?>
</header>
