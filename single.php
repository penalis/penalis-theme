<?php
/**
 * Single post template (2-column editorial layout: article card + sticky sidebar).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( ! penalis_theme_do_elementor_location( 'single' ) ) :
	?>
	<div class="pn-main pn-single-page">
		<div class="pn-container">
			<div class="pn-layout-split">
				<main id="primary" class="pn-content-col" role="main">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'pn-article-card pn-card' ); ?>>
							<?php
							get_template_part( 'template-parts/single/article-header' );
							get_template_part( 'template-parts/single/article-body' );
							?>
						</article>

						<?php
						get_template_part( 'template-parts/single/author-box' );

						if ( comments_open() || get_comments_number() ) {
							comments_template();
						}
					endwhile;
					?>
				</main>

				<?php get_sidebar(); ?>
			</div>
		</div>
	</div>
	<?php
endif;

get_footer();
