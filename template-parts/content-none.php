<?php
/**
 * Empty state template part (search, 404, or empty archive).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="pn-empty-state pn-card">
	<?php if ( is_search() ) : ?>
		<h2><?php esc_html_e( 'Tulisan tidak ditemukan', 'penalis-theme' ); ?></h2>
		<p><?php esc_html_e( 'Maaf, tidak ada hasil yang cocok dengan kata kunci tersebut. Coba kata kunci lain di bawah ini.', 'penalis-theme' ); ?></p>
		<?php get_search_form(); ?>
	<?php elseif ( is_404() ) : ?>
		<h1><?php esc_html_e( '404 — Halaman Tidak Ditemukan', 'penalis-theme' ); ?></h1>
		<p><?php esc_html_e( 'Halaman yang kamu cari mungkin sudah dipindahkan atau dihapus. Coba cari tulisan lain atau kembali ke beranda.', 'penalis-theme' ); ?></p>
		<?php get_search_form(); ?>
		<p class="pn-empty-home-wrap">
			<a class="pn-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Kembali ke Beranda', 'penalis-theme' ); ?>
			</a>
		</p>
	<?php else : ?>
		<h2><?php esc_html_e( 'Belum ada tulisan di sini', 'penalis-theme' ); ?></h2>
		<p>
			<?php
			printf(
				wp_kses(
					/* translators: %s: writer editor URL */
					__( 'Menunggu publish tulisan terbaru. Submit karya tulismu <a href="%s">di sini</a>.', 'penalis-theme' ),
					array(
						'a' => array(
							'href' => array(),
						),
					)
				),
				esc_url( home_url( '/dashboard/?view=editor' ) )
			);
			?>
		</p>
	<?php endif; ?>
</div>
