<?php
/**
 * Homepage Row 3 Right: 4 compact category blocks (3 posts each, no thumbs) + 6-category directory.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$penalis_home_cats = array(
	'budaya-agama'     => 'Budaya & Agama',
	'jurnalistik'      => 'Jurnalistik',
	'tips-tutorial'    => 'Tips & Tutorial',
	'teknologi-bisnis' => 'Teknologi & Bisnis',
);
?>
<aside class="pn-home-aside" aria-label="<?php echo esc_attr__( 'Kanal Kategori', 'penalis-theme' ); ?>">
	<?php foreach ( $penalis_home_cats as $penalis_slug => $penalis_fallback_name ) : ?>
		<?php
		$penalis_term  = get_category_by_slug( $penalis_slug );
		$penalis_label = $penalis_term instanceof WP_Term ? $penalis_term->name : $penalis_fallback_name;
		$penalis_link  = $penalis_term instanceof WP_Term ? get_category_link( $penalis_term->term_id ) : '';
		$penalis_query = penalis_theme_query_category_block( $penalis_slug, 3 );
		if ( ! $penalis_query->have_posts() ) {
			continue;
		}
		?>
		<section class="pn-cat-block pn-card">
			<div class="pn-section-head">
				<h2 class="pn-widget-title">
					<?php if ( $penalis_link ) : ?>
						<a href="<?php echo esc_url( $penalis_link ); ?>"><?php echo esc_html( $penalis_label ); ?></a>
					<?php else : ?>
						<?php echo esc_html( $penalis_label ); ?>
					<?php endif; ?>
				</h2>
				<?php if ( $penalis_link ) : ?>
					<a class="pn-section-more" href="<?php echo esc_url( $penalis_link ); ?>">
						<?php esc_html_e( 'Lihat semua', 'penalis-theme' ); ?>
					</a>
				<?php endif; ?>
			</div>

			<div class="pn-compact-stack">
				<?php
				while ( $penalis_query->have_posts() ) :
					$penalis_query->the_post();
					get_template_part( 'template-parts/cards/card-compact' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</section>
	<?php endforeach; ?>

	<?php
	$penalis_all_cats = get_categories(
		array(
			'orderby'    => 'name',
			'order'      => 'ASC',
			'hide_empty' => true,
			'number'     => 6,
		)
	);
	if ( ! empty( $penalis_all_cats ) ) :
		?>
		<section class="pn-cat-directory pn-card">
			<h2 class="pn-widget-title"><?php esc_html_e( 'Kategori', 'penalis-theme' ); ?></h2>
			<ul class="pn-tax-grid">
				<?php foreach ( $penalis_all_cats as $penalis_cat ) : ?>
					<li>
						<a class="pn-tax-item" href="<?php echo esc_url( get_category_link( $penalis_cat->term_id ) ); ?>">
							<span class="pn-tax-name"><?php echo esc_html( $penalis_cat->name ); ?></span>
							<span class="pn-tax-count"><?php echo esc_html( number_format_i18n( $penalis_cat->count ) ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>
</aside>
