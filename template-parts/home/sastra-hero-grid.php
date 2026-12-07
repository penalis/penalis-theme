<?php
/**
 * Homepage Row 2: 3-column × 2-row Hero Grid for category "Sastra" (6 cards).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$penalis_exclude = isset( $args['exclude_ids'] ) && is_array( $args['exclude_ids'] ) ? $args['exclude_ids'] : array();
$penalis_sastra  = penalis_theme_query_sastra_hero( 6, $penalis_exclude );

if ( ! $penalis_sastra->have_posts() ) {
	return;
}
?>
<section class="pn-home-hero" aria-label="<?php echo esc_attr__( 'Pilihan Sastra', 'penalis-theme' ); ?>">
	<div class="pn-hero-grid">
		<?php
		while ( $penalis_sastra->have_posts() ) :
			$penalis_sastra->the_post();
			get_template_part( 'template-parts/cards/card-hero' );
		endwhile;
		wp_reset_postdata();
		?>
	</div>
</section>
