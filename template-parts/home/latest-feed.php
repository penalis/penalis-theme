<?php
/**
 * Homepage Row 3 Left (Top): Latest Posts Feed (8 posts per page, list1, no ads).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$penalis_feed = penalis_theme_query_latest_feed( 8 );
?>
<section class="pn-home-feed pn-card" aria-label="<?php echo esc_attr__( 'Tulisan Terbaru', 'penalis-theme' ); ?>">
	<div class="pn-section-head">
		<h2 class="pn-section-title"><?php esc_html_e( 'Tulisan Terbaru', 'penalis-theme' ); ?></h2>
	</div>

	<?php if ( $penalis_feed->have_posts() ) : ?>
		<div class="pn-list-stack">
			<?php
			while ( $penalis_feed->have_posts() ) :
				$penalis_feed->the_post();
				get_template_part(
					'template-parts/cards/card-list',
					null,
					array(
						'show_cat'  => true,
						'title_tag' => 'h3',
					)
				);
			endwhile;
			?>
		</div>

		<?php penalis_theme_pagination( $penalis_feed ); ?>
		<?php wp_reset_postdata(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content-none' ); ?>
	<?php endif; ?>
</section>
