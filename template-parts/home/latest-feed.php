<?php
/**
 * Homepage Section 4 Left: Latest Posts Feed with category quick-filter bar & pagination.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$penalis_exclude = isset( $args['exclude_ids'] ) && is_array( $args['exclude_ids'] ) ? $args['exclude_ids'] : array();
$penalis_feed    = penalis_theme_query_latest_feed( 8, $penalis_exclude );
$penalis_cats    = get_categories(
	array(
		'orderby'    => 'count',
		'order'      => 'DESC',
		'hide_empty' => true,
		'number'     => 6,
	)
);
?>
<section class="pn-home-feed pn-card" aria-label="<?php esc_attr_e( 'Tulisan Terbaru', 'penalis-theme' ); ?>">
	<div class="pn-feed-head">
		<h2 class="pn-section-title"><?php esc_html_e( 'Tulisan Terbaru', 'penalis-theme' ); ?></h2>

		<?php if ( ! empty( $penalis_cats ) ) : ?>
			<nav class="pn-cat-bar" aria-label="<?php esc_attr_e( 'Jelajahi kategori', 'penalis-theme' ); ?>">
				<a class="pn-cat-bar__item is-active" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-current="page">
					<?php esc_html_e( 'Semua', 'penalis-theme' ); ?>
				</a>
				<?php foreach ( $penalis_cats as $penalis_cat ) : ?>
					<a class="pn-cat-bar__item" href="<?php echo esc_url( get_category_link( $penalis_cat->term_id ) ); ?>">
						<?php echo esc_html( $penalis_cat->name ); ?>
					</a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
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
