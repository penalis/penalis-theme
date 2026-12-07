<?php
/**
 * Card: Top Popular Strip item (100px square thumb + 3-line title + date).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'pn-card-strip pn-card' ); ?>>
	<a class="pn-card-strip-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php penalis_theme_card_thumbnail( 'penalis-thumb-sm' ); ?>
	</a>
	<div class="pn-card-strip-body">
		<h3 class="pn-card-strip-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>
		<?php
		penalis_theme_post_meta(
			array(
				'author'     => false,
				'date'       => true,
				'short_date' => true,
				'views'      => false,
			)
		);
		?>
	</div>
</article>
