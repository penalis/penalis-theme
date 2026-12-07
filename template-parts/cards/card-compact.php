<?php
/**
 * Card: Compact text-only item (no thumbnail, author + date + views).
 * Used in Homepage right-column category blocks.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'pn-card-compact' ); ?>>
	<h4 class="pn-card-compact-title">
		<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
	</h4>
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
</article>
