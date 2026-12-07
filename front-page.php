<?php
/**
 * Static Front Page (Homepage) replicating the exact Penalis editorial layout:
 * Row 1: 4 popular posts strip (ordered by Penalis_Views)
 * Row 2: 3x2 Sastra hero cards
 * Row 3: 2-column grid (Left: 8 latest posts + Penalis Podcast | Right: 4 category blocks + 6 categories)
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$penalis_is_first_page = 1 === penalis_theme_current_paged();
$penalis_popular_query = $penalis_is_first_page ? penalis_theme_query_popular_strip( 4 ) : null;
$penalis_popular_ids   = ( $penalis_popular_query instanceof WP_Query && ! empty( $penalis_popular_query->posts ) )
	? wp_list_pluck( $penalis_popular_query->posts, 'ID' )
	: array();
?>
<main id="primary" class="pn-main pn-home-page" role="main">
	<div class="pn-container">
		<h1 class="screen-reader-text"><?php bloginfo( 'name' ); ?> — <?php bloginfo( 'description' ); ?></h1>

		<?php if ( $penalis_is_first_page ) : ?>
			<?php
			get_template_part(
				'template-parts/home/top-popular-strip',
				null,
				array( 'query' => $penalis_popular_query )
			);

			get_template_part(
				'template-parts/home/sastra-hero-grid',
				null,
				array( 'exclude_ids' => $penalis_popular_ids )
			);
			?>
		<?php endif; ?>

		<div class="pn-layout-split">
			<div class="pn-home-primary">
				<?php get_template_part( 'template-parts/home/latest-feed' ); ?>
				<?php
				if ( $penalis_is_first_page ) {
					get_template_part( 'template-parts/home/podcast-embed' );
				}
				?>
			</div>

			<?php get_template_part( 'template-parts/home/category-sidebar' ); ?>
		</div>
	</div>
</main>
<?php
get_footer();
