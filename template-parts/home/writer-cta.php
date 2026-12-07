<?php
/**
 * Homepage Sidebar: Editorial Writer CTA Card ("Punya karya untuk dirayakan?").
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$penalis_editor_url = penalis_theme_community_url( 'editor' );
$penalis_guide_url  = penalis_theme_community_url( 'guide' );
?>
<section class="pn-writer-cta" aria-label="<?php esc_attr_e( 'Ajakan Menulis di Penalis', 'penalis-theme' ); ?>">
	<h2 class="pn-writer-cta__title"><?php esc_html_e( 'Punya karya untuk dirayakan?', 'penalis-theme' ); ?></h2>
	<p class="pn-writer-cta__desc">
		<?php esc_html_e( 'Kirim puisi, cerpen, esai, atau catatan refleksimu langsung lewat Dashboard Penulis Penalis.', 'penalis-theme' ); ?>
	</p>
	<div class="pn-writer-cta__actions">
		<a class="pn-btn-primary" href="<?php echo esc_url( $penalis_editor_url ); ?>">
			<?php esc_html_e( 'Mulai Menulis', 'penalis-theme' ); ?>
		</a>
		<a class="pn-btn-secondary" href="<?php echo esc_url( $penalis_guide_url ); ?>">
			<?php esc_html_e( 'Panduan Penulis', 'penalis-theme' ); ?>
		</a>
	</div>
</section>
