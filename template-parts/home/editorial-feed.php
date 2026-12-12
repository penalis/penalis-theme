<?php
/**
 * Homepage sidebar: latest posts from the selected editorial accounts.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$penalis_editorial_author_ids = $args['author_ids'] ?? array();
$penalis_editorial            = penalis_theme_query_editorial( $penalis_editorial_author_ids, 5 );
if ( ! $penalis_editorial->have_posts() ) {
	return;
}

$penalis_editorial_archive_url = penalis_theme_editorial_archive_url();
$penalis_editorial_title       = penalis_theme_editorial_title();
$penalis_editorial_cta_label   = sprintf(
	/* translators: %s: Editorial archive title. */
	__( 'Lihat semua artikel di %s', 'penalis-theme' ),
	$penalis_editorial_title
);
?>
<section class="pn-widget pn-card" aria-labelledby="pn-editorial-heading">
	<h2 id="pn-editorial-heading" class="pn-widget-title"><?php echo esc_html( $penalis_editorial_title ); ?></h2>
	<ul class="pn-ranked-list" role="list">
		<?php while ( $penalis_editorial->have_posts() ) : ?>
			<?php
			$penalis_editorial->the_post();
			$penalis_primary_cat = penalis_theme_get_primary_category();
			?>
			<li class="pn-ranked-item">
				<div class="pn-ranked-body">
					<?php if ( $penalis_primary_cat instanceof WP_Term ) : ?>
						<a class="pn-category-link" href="<?php echo esc_url( get_category_link( $penalis_primary_cat->term_id ) ); ?>">
							<?php echo esc_html( $penalis_primary_cat->name ); ?>
						</a>
					<?php endif; ?>
					<h3 class="pn-ranked-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<?php penalis_theme_post_meta( array( 'author' => count( $penalis_editorial_author_ids ) > 1 ) ); ?>
				</div>
			</li>
		<?php endwhile; ?>
		<?php wp_reset_postdata(); ?>
	</ul>
	<?php if ( $penalis_editorial_archive_url ) : ?>
		<div class="pn-section-footer">
			<a class="pn-section-more" href="<?php echo esc_url( $penalis_editorial_archive_url ); ?>" aria-label="<?php echo esc_attr( $penalis_editorial_cta_label ); ?>">
				<?php esc_html_e( 'Lihat semua artikel', 'penalis-theme' ); ?> <span aria-hidden="true">→</span>
			</a>
		</div>
	<?php endif; ?>
</section>
