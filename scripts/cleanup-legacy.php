<?php
/**
 * One-off cleanup after dropping Dokan: trash legacy pages and the test product,
 * and remove menu items that point to them.
 *
 * Run with WP-CLI only:  wp eval-file scripts/cleanup-legacy.php
 * Safe to run again: already-trashed items are reported and skipped.
 *
 * @package Overlay_Sounds
 */

defined( 'WP_CLI' ) || exit;

$overlay_sounds_done    = array();
$overlay_sounds_skipped = array();

// Pages to trash: ID => expected title. Trashed only when the title matches.
$overlay_sounds_pages = array(
	10 => 'Dashboard',
	11 => 'Store List',
	12 => 'My Orders',
	13 => 'Vendor Onboarding',
	2  => 'Sample Page',
);

// Collect targets (ID => title) first, so menu items can be matched before trashing.
$overlay_sounds_targets = array();

foreach ( $overlay_sounds_pages as $overlay_sounds_id => $overlay_sounds_expected ) {
	$overlay_sounds_post = get_post( $overlay_sounds_id );

	if ( ! $overlay_sounds_post || 'page' !== $overlay_sounds_post->post_type ) {
		$overlay_sounds_skipped[] = "Page #$overlay_sounds_id: not found";
		continue;
	}
	if ( 'trash' === $overlay_sounds_post->post_status ) {
		$overlay_sounds_skipped[] = "Page #$overlay_sounds_id \"{$overlay_sounds_post->post_title}\": already in Trash";
		continue;
	}
	if ( $overlay_sounds_post->post_title !== $overlay_sounds_expected ) {
		$overlay_sounds_skipped[] = "Page #$overlay_sounds_id: title is \"{$overlay_sounds_post->post_title}\", expected \"$overlay_sounds_expected\"";
		continue;
	}
	$overlay_sounds_targets[ $overlay_sounds_id ] = 'page "' . $overlay_sounds_post->post_title . '"';
}

// Test product "brz auto" (matched by exact title, any status except trash).
$overlay_sounds_products = get_posts(
	array(
		'post_type'      => 'product',
		'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
		'title'          => 'brz auto',
		'posts_per_page' => -1,
		'fields'         => 'ids',
	)
);

if ( ! $overlay_sounds_products ) {
	$overlay_sounds_skipped[] = 'Product "brz auto": not found (or already in Trash)';
}
foreach ( $overlay_sounds_products as $overlay_sounds_id ) {
	$overlay_sounds_targets[ $overlay_sounds_id ] = 'product "brz auto"';
}

// Menu items pointing to the targets (by object ID, or custom links to their URLs).
$overlay_sounds_urls = array();
foreach ( array_keys( $overlay_sounds_targets ) as $overlay_sounds_id ) {
	$overlay_sounds_urls[] = untrailingslashit( (string) get_permalink( $overlay_sounds_id ) );
}

foreach ( wp_get_nav_menus() as $overlay_sounds_menu ) {
	foreach ( (array) wp_get_nav_menu_items( $overlay_sounds_menu->term_id ) as $overlay_sounds_item ) {
		$overlay_sounds_by_id  = 'post_type' === $overlay_sounds_item->type && isset( $overlay_sounds_targets[ (int) $overlay_sounds_item->object_id ] );
		$overlay_sounds_by_url = 'custom' === $overlay_sounds_item->type && in_array( untrailingslashit( $overlay_sounds_item->url ), $overlay_sounds_urls, true );

		if ( $overlay_sounds_by_id || $overlay_sounds_by_url ) {
			wp_delete_post( $overlay_sounds_item->ID, true ); // Menu items have no Trash.
			$overlay_sounds_done[] = "Removed menu item \"{$overlay_sounds_item->title}\" from menu \"{$overlay_sounds_menu->name}\"";
		}
	}
}

// Trash (not delete) pages and product. Orders are not touched.
foreach ( $overlay_sounds_targets as $overlay_sounds_id => $overlay_sounds_label ) {
	if ( wp_trash_post( $overlay_sounds_id ) ) {
		$overlay_sounds_done[] = "Trashed $overlay_sounds_label (#$overlay_sounds_id)";
	} else {
		$overlay_sounds_skipped[] = "Could not trash $overlay_sounds_label (#$overlay_sounds_id)";
	}
}

WP_CLI::log( '--- Done (' . count( $overlay_sounds_done ) . ')' );
foreach ( $overlay_sounds_done as $overlay_sounds_line ) {
	WP_CLI::log( '  ' . $overlay_sounds_line );
}
WP_CLI::log( '--- Skipped (' . count( $overlay_sounds_skipped ) . ')' );
foreach ( $overlay_sounds_skipped as $overlay_sounds_line ) {
	WP_CLI::log( '  ' . $overlay_sounds_line );
}
WP_CLI::success( 'Cleanup finished. Orders were not modified.' );
