<?php
/**
 * Mobile offcanvas navigation drawer (300px).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div id="pn-mobile-drawer" class="pn-drawer" hidden aria-hidden="true">
	<div class="pn-drawer-backdrop" data-pn-drawer-close></div>
	<div class="pn-drawer-panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu navigasi mobile', 'penalis-theme' ); ?>">
		<div class="pn-drawer-head">
			<a class="pn-brand-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php echo penalis_theme_get_logo_svg( 116, 27 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
			<button type="button" class="pn-icon-btn" aria-label="<?php esc_attr_e( 'Tutup menu', 'penalis-theme' ); ?>" data-pn-drawer-close>
				<?php echo penalis_theme_icon( 'close', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>

		<nav class="pn-drawer-nav" aria-label="<?php esc_attr_e( 'Menu mobile', 'penalis-theme' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => has_nav_menu( 'mobile_menu' ) ? 'mobile_menu' : 'main_menu',
					'container'      => false,
					'menu_class'     => 'pn-mobile-nav-list',
					'fallback_cb'    => false,
					'depth'          => 3,
				)
			);
			?>
		</nav>

		<div class="pn-drawer-foot">
			<button type="button" class="pn-drawer-theme-btn" data-pn-theme-toggle aria-pressed="false">
				<span class="pn-theme-icon-sun"><?php echo penalis_theme_icon( 'sun', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="pn-theme-icon-moon"><?php echo penalis_theme_icon( 'moon', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="pn-drawer-theme-label" data-pn-theme-label>Mode Gelap</span>
			</button>
			<p class="pn-drawer-date"><?php echo esc_html( penalis_theme_current_date_id() ); ?></p>
		</div>
	</div>
</div>
