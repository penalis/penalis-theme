<?php
/**
 * Single post header (category pills, H1 title, meta with avatar, optional excerpt).
 * Note: Featured image is intentionally omitted on single posts (matching Penalis UX).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<header class="pn-article-header">
	<?php penalis_theme_category_pills( false ); ?>

	<h1 class="pn-article-title"><?php the_title(); ?></h1>

	<?php
	penalis_theme_post_meta(
		array(
			'author'     => true,
			'avatar'     => true,
			'date'       => true,
			'short_date' => false,
			'views'      => true,
		)
	);
	?>

	<?php if ( has_excerpt() ) : ?>
		<div class="pn-article-excerpt">
			<?php echo wp_kses_post( wpautop( get_the_excerpt() ) ); ?>
		</div>
	<?php endif; ?>
</header>
