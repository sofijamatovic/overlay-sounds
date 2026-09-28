<?php
/**
 * Home page: brand story (see DESIGN.md, "Home page").
 *
 * Kadence's header.php already opens <main>, so the sections live in a <div id="main">
 * (also the target of Kadence's "Skip to content" link). The footer is section [8].
 *
 * @package Overlay_Sounds_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div id="main" class="os-home">
	<?php
	get_template_part( 'template-parts/home/hero' );
	get_template_part( 'template-parts/home/marquee' );
	get_template_part( 'template-parts/home/featured' );
	get_template_part( 'template-parts/home/categories' );
	get_template_part( 'template-parts/home/story' );
	get_template_part( 'template-parts/home/latest' );
	get_template_part( 'template-parts/home/newsletter' );
	?>
</div>
<?php
get_footer();
