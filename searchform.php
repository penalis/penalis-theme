<?php
/**
 * Accessible search form template.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$input_id = wp_unique_id( 'pn-search-' );
?>
<form role="search" method="get" class="pn-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $input_id ); ?>">
		<?php esc_html_e( 'Cari tulisan', 'penalis-theme' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $input_id ); ?>"
		class="pn-search-input"
		placeholder="<?php echo esc_attr__( 'Cari judul, topik, atau penulis…', 'penalis-theme' ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		name="s"
		autocomplete="off"
	>
	<button type="submit" class="pn-search-submit" aria-label="<?php esc_attr_e( 'Mulai pencarian', 'penalis-theme' ); ?>">
		<?php echo penalis_theme_icon( 'search', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</button>
</form>
