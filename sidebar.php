<?php
/**
 * Right sticky sidebar (8 rotating editorial picks + optional widget area).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$exclude_id    = is_singular( 'post' ) ? (int) get_the_ID() : 0;
$sidebar_query = penalis_theme_query_sidebar_random( 8, $exclude_id );
?>
<aside id="secondary" class="pn-sidebar" role="complementary" aria-label="<?php esc_attr_e( 'Sidebar artikel', 'penalis-theme' ); ?>">
	<div class="pn-sidebar-sticky">
		<?php if ( $sidebar_query->have_posts() ) : ?>
			<section class="pn-widget pn-card">
				<h2 class="pn-widget-title"><?php esc_html_e( 'Tulisan Lainnya', 'penalis-theme' ); ?></h2>
				<div class="pn-sidebar-list">
					<?php
					while ( $sidebar_query->have_posts() ) :
						$sidebar_query->the_post();
						get_template_part( 'template-parts/cards/card-sidebar' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</section>
		<?php endif; ?>

		<?php
		if ( is_active_sidebar( 'penalis-sidebar' ) ) {
			dynamic_sidebar( 'penalis-sidebar' );
		}
		?>
	</div>
</aside>
