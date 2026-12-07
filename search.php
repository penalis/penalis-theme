<?php
/**
 * Search results template (2-column list1 with category pill + sticky sidebar).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( ! penalis_theme_do_elementor_location( 'archive' ) ) :
	?>
	<div class="pn-main pn-search-page">
		<div class="pn-container">
			<div class="pn-layout-split">
				<main id="primary" class="pn-content-col" role="main">
					<header class="pn-archive-header pn-card">
						<h1 class="pn-archive-title">
							<?php
							printf(
								/* translators: %s: search query */
								esc_html__( 'Hasil pencarian: "%s"', 'penalis-theme' ),
								esc_html( get_search_query() )
							);
							?>
						</h1>
						<div class="pn-archive-search-box">
							<?php get_search_form(); ?>
						</div>
					</header>

					<?php if ( have_posts() ) : ?>
						<section class="pn-archive-feed pn-card">
							<div class="pn-list-stack">
								<?php
								while ( have_posts() ) :
									the_post();
									get_template_part(
										'template-parts/cards/card-list',
										null,
										array(
											'show_cat'  => true,
											'title_tag' => 'h2',
										)
									);
								endwhile;
								?>
							</div>
							<?php penalis_theme_pagination(); ?>
						</section>
					<?php else : ?>
						<?php get_template_part( 'template-parts/content-none' ); ?>
					<?php endif; ?>
				</main>

				<?php get_sidebar(); ?>
			</div>
		</div>
	</div>
	<?php
endif;

get_footer();
