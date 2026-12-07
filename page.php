<?php
/**
 * Standard Page template (full-width card for Gutenberg pages; seamless pass-through for Elementor pages).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( ! penalis_theme_do_elementor_location( 'single' ) ) :
	?>
	<main id="primary" class="pn-main pn-page-view" role="main">
		<?php
		while ( have_posts() ) :
			the_post();
			if ( penalis_theme_is_elementor_page() ) :
				?>
				<div class="pn-elementor-page">
					<?php the_content(); ?>
				</div>
				<?php
			else :
				?>
				<div class="pn-container pn-container--narrow">
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'pn-article-card pn-card' ); ?>>
						<header class="pn-article-header">
							<h1 class="pn-article-title"><?php the_title(); ?></h1>
						</header>

						<div class="pn-article-prose entry-content">
							<?php
							the_content();

							wp_link_pages(
								array(
									'before'      => '<nav class="pn-page-links"><span class="pn-page-links-label">' . esc_html__( 'Halaman:', 'penalis-theme' ) . '</span>',
									'after'       => '</nav>',
									'link_before' => '<span>',
									'link_after'  => '</span>',
								)
							);
							?>
						</div>
					</article>

					<?php
					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
					?>
				</div>
				<?php
			endif;
		endwhile;
		?>
	</main>
	<?php
endif;

get_footer();
