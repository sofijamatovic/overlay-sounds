<?php
/**
 * Empty state: short message and a button to the shop.
 *
 * Expects $args['message'] (plain text).
 *
 * @package Overlay_Sounds_Child
 */

defined( 'ABSPATH' ) || exit;

$overlay_sounds_message = isset( $args['message'] ) ? $args['message'] : '';
?>
<div class="os-empty">
	<p class="os-empty__text"><?php echo esc_html( $overlay_sounds_message ); ?></p>
	<a class="os-btn" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Browse all kits', 'overlay-sounds-child' ); ?></a>
</div>
