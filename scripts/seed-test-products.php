<?php
/**
 * Seed test categories and products for local development.
 *
 * Run with WP-CLI only:  wp eval-file scripts/seed-test-products.php
 * Safe to run again: products are matched by SKU and skipped if they already exist.
 *
 * Creates:
 * - product categories Drum Kits, Multi Kits, Loop Kits, Free Kits;
 * - generated 1200x1200 PNG covers (PHP GD: gradient, grain, kit name in Anton);
 * - a small test zip per product (README.txt only) in the protected woocommerce_uploads dir;
 * - four virtual + downloadable products (download limit 5, no expiry).
 *
 * @package Overlay_Sounds
 */

defined( 'WP_CLI' ) || exit;

// phpcs:disable WordPress.WP.AlternativeFunctions -- local dev script writing temp files and zips.

if ( ! class_exists( 'WooCommerce' ) ) {
	WP_CLI::error( 'WooCommerce is not active.' );
}
if ( ! function_exists( 'imagecreatetruecolor' ) || ! function_exists( 'imagettftext' ) || ! function_exists( 'imagepng' ) ) {
	WP_CLI::error( 'PHP GD with FreeType and PNG support is not available. Covers cannot be generated; nothing was changed.' );
}
if ( ! class_exists( 'ZipArchive' ) ) {
	WP_CLI::error( 'PHP ZipArchive is not available. Test zips cannot be created; nothing was changed.' );
}

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$overlay_sounds_theme_dir = get_stylesheet_directory();
$overlay_sounds_font      = $overlay_sounds_theme_dir . '/assets/fonts/Anton-Regular.ttf';

if ( ! file_exists( $overlay_sounds_font ) ) {
	WP_CLI::error( "Font not found: $overlay_sounds_font" );
}

/**
 * Convert "#rrggbb" to [r, g, b].
 *
 * @param string $hex Hex color.
 * @return int[]
 */
function overlay_sounds_seed_rgb( $hex ) {
	$hex = ltrim( $hex, '#' );

	return array( hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ) );
}

/**
 * Generate a cover PNG and return its temp file path.
 *
 * @param string $name  Kit name (drawn large).
 * @param string $label Small label under the name (e.g. "DRUM KIT").
 * @param string $from  Top-left gradient color.
 * @param string $to    Bottom-right gradient color.
 * @param string $ink   Text color.
 * @param string $font  Path to Anton TTF.
 * @return string
 */
function overlay_sounds_seed_cover( $name, $label, $from, $to, $ink, $font ) {
	$size = 1200;
	$im   = imagecreatetruecolor( $size, $size );
	$a    = overlay_sounds_seed_rgb( $from );
	$b    = overlay_sounds_seed_rgb( $to );

	// Diagonal gradient, drawn as anti-diagonal lines (x + y = const).
	$steps = 2 * $size;
	for ( $i = 0; $i < $steps; $i++ ) {
		$t = $i / ( $steps - 1 );
		$t = $t * $t * ( 3 - 2 * $t ); // Smoothstep for a softer blend.
		$c = imagecolorallocate(
			$im,
			(int) round( $a[0] + ( $b[0] - $a[0] ) * $t ),
			(int) round( $a[1] + ( $b[1] - $a[1] ) * $t ),
			(int) round( $a[2] + ( $b[2] - $a[2] ) * $t )
		);
		imageline( $im, max( 0, $i - $size + 1 ), min( $i, $size - 1 ), min( $i, $size - 1 ), max( 0, $i - $size + 1 ), $c );
	}

	// Grain: random light and dark specks.
	imagealphablending( $im, true );
	$light = imagecolorallocatealpha( $im, 255, 255, 255, 100 );
	$dark  = imagecolorallocatealpha( $im, 0, 0, 0, 96 );
	for ( $i = 0; $i < 260000; $i++ ) {
		imagesetpixel( $im, wp_rand( 0, $size - 1 ), wp_rand( 0, $size - 1 ), ( $i % 2 ) ? $light : $dark );
	}

	$ink_rgb = overlay_sounds_seed_rgb( $ink );
	$text    = imagecolorallocate( $im, $ink_rgb[0], $ink_rgb[1], $ink_rgb[2] );
	$margin  = 90;

	// Small brand line, top-left.
	imagettftext( $im, 30, 0, $margin, $margin + 30, $text, $font, 'OVERLAY SOUNDS' );

	// Kit name: largest size that fits the width.
	$max_w = $size - 2 * $margin;
	for ( $pt = 260; $pt > 60; $pt -= 4 ) {
		$box = imagettfbbox( $pt, 0, $font, $name );
		if ( ( $box[2] - $box[0] ) <= $max_w ) {
			break;
		}
	}
	$w = $box[2] - $box[0];
	$h = $box[1] - $box[7];
	$y = (int) ( ( $size + $h ) / 2 );
	imagettftext( $im, $pt, 0, (int) ( ( $size - $w ) / 2 ) - $box[0], $y, $text, $font, $name );

	// Label under the name.
	$lbox = imagettfbbox( 34, 0, $font, $label );
	imagettftext( $im, 34, 0, (int) ( ( $size - ( $lbox[2] - $lbox[0] ) ) / 2 ), $y + 90, $text, $font, $label );

	$file = wp_tempnam( 'overlay-cover' );
	imagepng( $im, $file, 6 );
	imagedestroy( $im );

	return $file;
}

/**
 * Resize a source image to a 1200x1200 JPEG temp file (center crop).
 *
 * @param string $source Source PNG path.
 * @return string
 */
function overlay_sounds_seed_cover_from_file( $source ) {
	$src  = imagecreatefromstring( file_get_contents( $source ) );
	$w    = imagesx( $src );
	$h    = imagesy( $src );
	$side = min( $w, $h );
	$dst  = imagecreatetruecolor( 1200, 1200 );
	imagecopyresampled( $dst, $src, (int) ( ( $w - $side ) / 2 ), (int) ( ( $h - $side ) / 2 ), 0, 0, 1200, 1200, $side, $side );

	$file = wp_tempnam( 'overlay-cover' );
	imagejpeg( $dst, $file, 90 );
	imagedestroy( $src );
	imagedestroy( $dst );

	return $file;
}

/**
 * Create a test zip in woocommerce_uploads and return its URL.
 *
 * @param string $sku  Product SKU (used as file name).
 * @param string $name Kit name.
 * @return string
 */
function overlay_sounds_seed_zip( $sku, $name ) {
	$upload = wp_upload_dir();
	$dir    = trailingslashit( $upload['basedir'] ) . 'woocommerce_uploads/overlay-seed';
	wp_mkdir_p( $dir );
	if ( ! file_exists( $dir . '/index.html' ) ) {
		file_put_contents( $dir . '/index.html', '' );
	}

	$file = $dir . '/' . strtolower( $sku ) . '.zip';
	$zip  = new ZipArchive();
	if ( true !== $zip->open( $file, ZipArchive::CREATE | ZipArchive::OVERWRITE ) ) {
		WP_CLI::error( "Could not create $file" );
	}
	$zip->addFromString(
		'README.txt',
		"OVERLAY SOUNDS - $name\n\nTest download for local development.\nThis is not a real sample pack.\n"
	);
	$zip->close();

	return trailingslashit( $upload['baseurl'] ) . 'woocommerce_uploads/overlay-seed/' . strtolower( $sku ) . '.zip';
}

/**
 * Build the long description with a "What's inside" section.
 *
 * @param string   $intro  Intro paragraph.
 * @param string[] $inside List items.
 * @return string
 */
function overlay_sounds_seed_description( $intro, $inside ) {
	$items = '';
	foreach ( $inside as $line ) {
		$items .= '<li>' . esc_html( $line ) . "</li>\n";
	}

	return '<p>' . esc_html( $intro ) . "</p>\n<h3>What's inside</h3>\n<ul>\n" . $items . '</ul>';
}

// ---------------------------------------------------------------------------
// Categories.
// ---------------------------------------------------------------------------

$overlay_sounds_cat_ids = array();
foreach ( array( 'Drum Kits', 'Multi Kits', 'Loop Kits', 'Free Kits' ) as $overlay_sounds_cat_name ) {
	$overlay_sounds_slug = sanitize_title( $overlay_sounds_cat_name );
	$overlay_sounds_term = get_term_by( 'slug', $overlay_sounds_slug, 'product_cat' );

	if ( $overlay_sounds_term ) {
		$overlay_sounds_cat_ids[ $overlay_sounds_cat_name ] = (int) $overlay_sounds_term->term_id;
		WP_CLI::log( "Category \"$overlay_sounds_cat_name\" exists (#{$overlay_sounds_term->term_id})" );
		continue;
	}

	$overlay_sounds_new = wp_insert_term( $overlay_sounds_cat_name, 'product_cat', array( 'slug' => $overlay_sounds_slug ) );
	if ( is_wp_error( $overlay_sounds_new ) ) {
		WP_CLI::error( "Could not create category $overlay_sounds_cat_name: " . $overlay_sounds_new->get_error_message() );
	}
	$overlay_sounds_cat_ids[ $overlay_sounds_cat_name ] = (int) $overlay_sounds_new['term_id'];
	WP_CLI::log( "Created category \"$overlay_sounds_cat_name\" (#{$overlay_sounds_new['term_id']})" );
}

// ---------------------------------------------------------------------------
// Products.
// ---------------------------------------------------------------------------

$overlay_sounds_products = array(
	array(
		'sku'      => 'OS-NIGHT-SHIFT',
		'name'     => 'NIGHT SHIFT',
		'label'    => 'DRUM KIT',
		'category' => 'Drum Kits',
		'price'    => '24.99',
		'featured' => false,
		'colors'   => array( '#2a0a4a', '#9fd8ff', '#f2f2f0' ),
		'short'    => 'Hard-hitting late-night drums: 808s, punchy kicks, crisp snares and hats.',
		'intro'    => 'A drum kit built for dark, bass-heavy beats. Every sound is tuned, trimmed and ready to drop into your DAW.',
		'inside'   => array( '180 one-shots', '808s, kicks, snares, hats and percussion', 'WAV, 24-bit' ),
	),
	array(
		'sku'      => 'OS-GLASS-HOUSE',
		'name'     => 'GLASS HOUSE',
		'label'    => 'LOOP KIT',
		'category' => 'Loop Kits',
		'price'    => '29.99',
		'featured' => false,
		'colors'   => array( '#0fb5b0', '#f4fffe', '#0e0e13' ),
		'short'    => 'Airy melodic loops with stems, from 130 to 160 BPM.',
		'intro'    => 'Glassy, melodic loops for bright and atmospheric beats. Each loop comes with its stems so you can flip it your way.',
		'inside'   => array( '25 melodic loops', '130-160 BPM', 'Stems included', 'WAV, 24-bit' ),
	),
	array(
		'sku'      => 'OS-COLD-START',
		'name'     => 'COLD START',
		'label'    => 'FREE KIT',
		'category' => 'Free Kits',
		'price'    => '0',
		'featured' => false,
		'colors'   => array( '#5b6570', '#ff7a1a', '#f2f2f0' ),
		'short'    => 'A free starter pack: 40 sounds to get your first beats going.',
		'intro'    => 'Everything you need to start: a compact selection of drums and one-shots, free to download.',
		'inside'   => array( '40 sounds', 'Drums and one-shots', 'WAV' ),
	),
	array(
		'sku'      => 'OS-MAYBACH',
		'name'     => 'MAYBACH',
		'label'    => 'MULTI KIT',
		'category' => 'Multi Kits',
		'price'    => '34.99',
		'featured' => true,
		'cover'    => $overlay_sounds_theme_dir . '/assets/source/Maybach Multi Kit Cover.png',
		'short'    => 'The complete Overlay Sounds multi kit: drums, melodies and one-shots in one pack.',
		// TODO: replace with Veljko's real contents for Maybach.
		'intro'    => 'A full multi kit with drums, melodic loops and one-shots, made to work together from the first bar.',
		'inside'   => array( 'Drum one-shots and 808s', 'Melodic loops with stems', 'One-shots and FX', 'WAV, 24-bit' ),
	),
);

$overlay_sounds_created = array();
$overlay_sounds_skipped = array();

foreach ( $overlay_sounds_products as $overlay_sounds_p ) {
	$overlay_sounds_existing = wc_get_product_id_by_sku( $overlay_sounds_p['sku'] );
	if ( $overlay_sounds_existing ) {
		$overlay_sounds_skipped[] = "{$overlay_sounds_p['name']} (SKU {$overlay_sounds_p['sku']} exists as #$overlay_sounds_existing)";
		continue;
	}

	$overlay_sounds_product = new WC_Product_Simple();
	$overlay_sounds_product->set_name( $overlay_sounds_p['name'] );
	$overlay_sounds_product->set_sku( $overlay_sounds_p['sku'] );
	$overlay_sounds_product->set_status( 'publish' );
	$overlay_sounds_product->set_catalog_visibility( 'visible' );
	$overlay_sounds_product->set_regular_price( $overlay_sounds_p['price'] );
	$overlay_sounds_product->set_virtual( true );
	$overlay_sounds_product->set_downloadable( true );
	$overlay_sounds_product->set_download_limit( 5 );
	$overlay_sounds_product->set_download_expiry( -1 );
	$overlay_sounds_product->set_featured( $overlay_sounds_p['featured'] );
	$overlay_sounds_product->set_category_ids( array( $overlay_sounds_cat_ids[ $overlay_sounds_p['category'] ] ) );
	$overlay_sounds_product->set_short_description( esc_html( $overlay_sounds_p['short'] ) );
	$overlay_sounds_product->set_description( overlay_sounds_seed_description( $overlay_sounds_p['intro'], $overlay_sounds_p['inside'] ) );

	// Downloadable test zip in the protected folder.
	$overlay_sounds_zip_url  = overlay_sounds_seed_zip( $overlay_sounds_p['sku'], $overlay_sounds_p['name'] );
	$overlay_sounds_download = new WC_Product_Download();
	$overlay_sounds_download->set_id( wp_generate_uuid4() );
	$overlay_sounds_download->set_name( $overlay_sounds_p['name'] . ' (test).zip' );
	$overlay_sounds_download->set_file( $overlay_sounds_zip_url );
	$overlay_sounds_product->set_downloads( array( $overlay_sounds_download ) );

	$overlay_sounds_product_id = $overlay_sounds_product->save();

	// Cover image.
	if ( isset( $overlay_sounds_p['cover'] ) ) {
		if ( ! file_exists( $overlay_sounds_p['cover'] ) ) {
			WP_CLI::warning( "Cover not found for {$overlay_sounds_p['name']}: {$overlay_sounds_p['cover']}" );
			$overlay_sounds_tmp = '';
		} else {
			$overlay_sounds_tmp = overlay_sounds_seed_cover_from_file( $overlay_sounds_p['cover'] );
			$overlay_sounds_ext = 'jpg';
		}
	} else {
		list( $overlay_sounds_from, $overlay_sounds_to, $overlay_sounds_ink ) = $overlay_sounds_p['colors'];
		$overlay_sounds_tmp = overlay_sounds_seed_cover( $overlay_sounds_p['name'], $overlay_sounds_p['label'], $overlay_sounds_from, $overlay_sounds_to, $overlay_sounds_ink, $overlay_sounds_font );
		$overlay_sounds_ext = 'png';
	}

	if ( $overlay_sounds_tmp ) {
		$overlay_sounds_image_id = media_handle_sideload(
			array(
				'name'     => sanitize_title( $overlay_sounds_p['name'] ) . '-cover.' . $overlay_sounds_ext,
				'tmp_name' => $overlay_sounds_tmp,
			),
			$overlay_sounds_product_id,
			$overlay_sounds_p['name'] . ' cover'
		);

		if ( is_wp_error( $overlay_sounds_image_id ) ) {
			WP_CLI::warning( "Cover upload failed for {$overlay_sounds_p['name']}: " . $overlay_sounds_image_id->get_error_message() );
			wp_delete_file( $overlay_sounds_tmp );
		} else {
			update_post_meta( $overlay_sounds_image_id, '_wp_attachment_image_alt', $overlay_sounds_p['name'] . ' ' . strtolower( $overlay_sounds_p['label'] ) . ' cover' );
			$overlay_sounds_product->set_image_id( $overlay_sounds_image_id );
			$overlay_sounds_product->save();
		}
	}

	$overlay_sounds_created[] = "{$overlay_sounds_p['name']} (#$overlay_sounds_product_id, {$overlay_sounds_p['price']} EUR, SKU {$overlay_sounds_p['sku']})";
}

WP_CLI::log( '--- Created (' . count( $overlay_sounds_created ) . ')' );
foreach ( $overlay_sounds_created as $overlay_sounds_line ) {
	WP_CLI::log( '  ' . $overlay_sounds_line );
}
WP_CLI::log( '--- Skipped (' . count( $overlay_sounds_skipped ) . ')' );
foreach ( $overlay_sounds_skipped as $overlay_sounds_line ) {
	WP_CLI::log( '  ' . $overlay_sounds_line );
}
WP_CLI::success( 'Seeding finished.' );
