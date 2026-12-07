<?php
/**
 * Archive template (Category, Tag, Date, Taxonomy — 2-column list1 + sticky sidebar).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( ! penalis_theme_do_elementor_location( 'archive' ) ) :
	?>
	<div class="pn-main pn-archive-page">
		<div class="pn-container">
			<div class="pn-layout-split">
				<main id="primary" class="pn-content-col" role="main">
					<header class="pn-archive-header pn-card">
						<?php the_archive_title( '<h1 class="pn-archive-title">', '</h1>' ); ?>
						<?php the_archive_description( '<div class="pn-archive-desc">', '</div>' ); ?>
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
											'show_cat'  => ! is_category(),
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
