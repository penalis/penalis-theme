<?php
/**
 * Single post body (prose content, multi-page links, tags, and extension hook).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="pn-article-prose entry-content">
	<?php
	the_content();

	wp_link_pages(
		array(
			'before'      => '<nav class="pn-page-links" aria-label="' . esc_attr__( 'Halaman artikel', 'penalis-theme' ) . '"><span>' . esc_html__( 'Halaman:', 'penalis-theme' ) . '</span>',
			'after'       => '</nav>',
			'link_before' => '<span class="pn-page-link-num">',
			'link_after'  => '</span>',
		)
	);
	?>
</div>

<?php if ( has_tag() ) : ?>
	<div class="pn-article-tags">
		<span class="pn-article-tags-label"><?php esc_html_e( 'Tag:', 'penalis-theme' ); ?></span>
		<div class="pn-article-tags-list">
			<?php the_tags( '', '' ); ?>
		</div>
	</div>
<?php endif; ?>

<?php
/**
 * Fires after single article content and tags inside the main article card.
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Shared ecosystem hook implemented by penalis-platform.
do_action( 'penalis_after_article_content' );
