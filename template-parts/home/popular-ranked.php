<?php
/**
 * Homepage Sidebar: Ranked 01-05 "Paling Banyak Dibaca" (powered by Penalis_Views).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$penalis_popular = penalis_theme_query_popular_ranked( 5 );
if ( ! $penalis_popular->have_posts() ) {
	return;
}
?>
<section class="pn-widget pn-card pn-popular-ranked" aria-label="<?php esc_attr_e( 'Paling Banyak Dibaca', 'penalis-theme' ); ?>">
	<h2 class="pn-widget-title"><?php esc_html_e( 'Paling Banyak Dibaca', 'penalis-theme' ); ?></h2>
	<ol class="pn-ranked-list">
		<?php
		$penalis_rank = 0;
		while ( $penalis_popular->have_posts() ) :
			$penalis_popular->the_post();
			++$penalis_rank;
			?>
			<li class="pn-ranked-item">
				<span class="pn-ranked-num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $penalis_rank ) ); ?></span>
				<div class="pn-ranked-body">
					<h3 class="pn-ranked-title">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h3>
					<?php
					penalis_theme_post_meta(
						array(
							'author' => true,
							'date'   => false,
							'views'  => true,
						)
					);
					?>
				</div>
			</li>
		<?php endwhile; ?>
		<?php wp_reset_postdata(); ?>
	</ol>
</section>
