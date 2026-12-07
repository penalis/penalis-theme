<?php
/**
 * Quick search modal overlay.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div id="pn-search-modal" class="pn-search-modal" hidden aria-hidden="true">
	<div class="pn-search-backdrop" data-pn-search-close></div>
	<div class="pn-search-dialog pn-card" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Pencarian artikel', 'penalis-theme' ); ?>">
		<div class="pn-search-dialog-head">
			<span class="pn-search-dialog-title"><?php esc_html_e( 'Temukan Tulisan Menarik', 'penalis-theme' ); ?></span>
			<button type="button" class="pn-icon-btn" aria-label="<?php esc_attr_e( 'Tutup pencarian', 'penalis-theme' ); ?>" data-pn-search-close>
				<?php echo penalis_theme_icon( 'close', 19 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>
		<?php get_search_form(); ?>
	</div>
</div>
