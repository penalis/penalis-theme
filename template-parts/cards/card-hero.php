<?php
/**
 * Card: Sastra Hero overlay card (height 260px, author + date + views).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'pn-card-hero' ); ?>>
	<a class="pn-card-hero-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php penalis_theme_card_thumbnail( 'penalis-hero' ); ?>
	</a>
	<div class="pn-card-hero-overlay">
		<?php penalis_theme_category_pills( true ); ?>
		<h3 class="pn-card-hero-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>
		<?php
		penalis_theme_post_meta(
			array(
				'author'     => true,
				'date'       => true,
				'short_date' => true,
				'views'      => true,
			)
		);
		?>
	</div>
</article>
