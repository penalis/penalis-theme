<?php
/**
 * Card: Sidebar compact item (72px square thumbnail + title + author & views).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'pn-card-sidebar' ); ?>>
	<a class="pn-card-sidebar-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php penalis_theme_card_thumbnail( 'penalis-thumb-sm' ); ?>
	</a>
	<div class="pn-card-sidebar-body">
		<h3 class="pn-card-sidebar-title">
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
</article>
