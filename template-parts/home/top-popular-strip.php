<?php
/**
 * Homepage Row 1: Top Popular Strip (4 posts ordered by views).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$penalis_popular = isset( $args['query'] ) && $args['query'] instanceof WP_Query
	? $args['query']
	: penalis_theme_query_popular_strip( 4 );

if ( ! $penalis_popular->have_posts() ) {
	return;
}
?>
<section class="pn-home-strip" aria-label="<?php echo esc_attr__( 'Tulisan Populer', 'penalis-theme' ); ?>">
	<div class="pn-strip-grid">
		<?php
		while ( $penalis_popular->have_posts() ) :
			$penalis_popular->the_post();
			get_template_part( 'template-parts/cards/card-strip' );
		endwhile;
		wp_reset_postdata();
		?>
	</div>
</section>
