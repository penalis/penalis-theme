<?php
/**
 * Sticky sidebar with related posts on single posts and optional widgets.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$related_posts = is_singular( 'post' ) ? penalis_theme_query_sidebar_related( get_queried_object_id() ) : null;
$has_related   = $related_posts && $related_posts->have_posts();
$has_widgets   = is_active_sidebar( 'penalis-sidebar' );
if ( ! $has_related && ! $has_widgets ) {
	return;
}
?>
<aside id="secondary" class="pn-sidebar" role="complementary" aria-label="<?php esc_attr_e( 'Sidebar artikel', 'penalis-theme' ); ?>">
	<div class="pn-sidebar-sticky">
		<?php if ( $has_related ) : ?>
			<section class="pn-widget pn-card">
				<h2 class="pn-widget-title"><?php esc_html_e( 'Tulisan Lainnya', 'penalis-theme' ); ?></h2>
				<div class="pn-sidebar-list">
					<?php
					while ( $related_posts->have_posts() ) :
						$related_posts->the_post();
						get_template_part( 'template-parts/cards/card-sidebar' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</section>
		<?php endif; ?>

		<?php
		if ( $has_widgets ) {
			dynamic_sidebar( 'penalis-sidebar' );
		}
		?>
	</div>
</aside>
