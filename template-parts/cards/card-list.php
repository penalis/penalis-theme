<?php
/**
 * Card: Editorial list1 item (3:2 thumbnail, category pill, title, 2-line excerpt, meta).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title_tag = isset( $args['title_tag'] ) && in_array( $args['title_tag'], array( 'h2', 'h3' ), true )
	? $args['title_tag']
	: 'h3';
$show_cat  = isset( $args['show_cat'] ) ? (bool) $args['show_cat'] : true;
?>
<article <?php post_class( 'pn-card-list' ); ?>>
	<a class="pn-card-list-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php penalis_theme_card_thumbnail( 'penalis-card' ); ?>
	</a>
	<div class="pn-card-list-body">
		<?php
		if ( $show_cat && 'post' === get_post_type() ) {
			penalis_theme_category_pills( true );
		}
		?>
		<<?php echo esc_attr( $title_tag ); ?> class="pn-card-list-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</<?php echo esc_attr( $title_tag ); ?>>

		<p class="pn-card-list-excerpt"><?php echo esc_html( penalis_theme_clean_excerpt( 24 ) ); ?></p>

		<?php
		if ( 'post' === get_post_type() ) {
			penalis_theme_post_meta(
				array(
					'author'     => true,
					'date'       => true,
					'short_date' => true,
					'views'      => true,
				)
			);
		}
		?>
	</div>
</article>
