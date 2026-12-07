<?php
/**
 * Main fallback template.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="pn-main pn-index-page">
	<div class="pn-container">
		<div class="pn-layout-split">
			<main id="primary" class="pn-content-col" role="main">
				<?php if ( have_posts() ) : ?>
					<section class="pn-archive-list pn-card">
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
get_footer();
