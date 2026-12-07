<?php
/**
 * Main site header bar (Logo + Primary Nav + Search + Dark/Light Toggle + Date).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<header id="masthead" class="pn-header" role="banner">
	<div class="pn-container">
		<div class="pn-header-inner pn-card">
		<div class="pn-header-left">
			<button
				type="button"
				class="pn-icon-btn pn-menu-toggle"
				aria-label="<?php esc_attr_e( 'Buka menu navigasi', 'penalis-theme' ); ?>"
				aria-controls="pn-mobile-drawer"
				aria-expanded="false"
				data-pn-drawer-open
			>
				<?php echo penalis_theme_icon( 'menu', 21 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>

			<a class="pn-brand-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<?php echo penalis_theme_get_logo_svg( 128, 30 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>

			<nav class="pn-primary-nav" aria-label="<?php esc_attr_e( 'Navigasi utama', 'penalis-theme' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'main_menu',
						'container'      => false,
						'menu_class'     => 'pn-nav-list',
						'fallback_cb'    => false,
						'depth'          => 3,
					)
				);
				?>
			</nav>
		</div>

		<div class="pn-header-right">
			<button
				type="button"
				class="pn-icon-btn"
				aria-label="<?php esc_attr_e( 'Cari tulisan', 'penalis-theme' ); ?>"
				aria-controls="pn-search-modal"
				aria-expanded="false"
				data-pn-search-open
			>
				<?php echo penalis_theme_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>

			<button
				type="button"
				class="pn-icon-btn pn-theme-toggle"
				aria-label="<?php esc_attr_e( 'Ubah mode terang atau gelap', 'penalis-theme' ); ?>"
				aria-pressed="false"
				data-pn-theme-toggle
			>
				<span class="pn-theme-icon-sun"><?php echo penalis_theme_icon( 'sun', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="pn-theme-icon-moon"><?php echo penalis_theme_icon( 'moon', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</button>

			<span class="pn-header-divider" aria-hidden="true"></span>

			<div class="pn-header-date">
				<span><?php echo esc_html( penalis_theme_current_date_id() ); ?></span>
			</div>
		</div>
		</div>
	</div>
</header>
