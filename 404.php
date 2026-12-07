<?php
/**
 * 404 Not Found template (supports Elementor Pro 404 override with clean native fallback).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( ! penalis_theme_do_elementor_location( 'single' ) ) :
	?>
	<main id="primary" class="pn-main pn-404-page" role="main">
		<div class="pn-container pn-container--narrow">
			<?php get_template_part( 'template-parts/content-none' ); ?>
		</div>
	</main>
	<?php
endif;

get_footer();
