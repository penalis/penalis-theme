<?php
/**
 * Elementor & Elementor Pro coexistence helpers.
 *
 * Allows existing pure-Elementor pages (Tentang, Kontak Kami, Submit Karya Tulis,
 * Join Komunitas) and Elementor Pro Theme Builder templates (404, Single Page) to
 * render seamlessly while Elementor Pro is active, and fall back cleanly to native
 * Penalis Theme templates once Elementor is retired.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register core Elementor Pro Theme Builder locations.
 *
 * Header and Footer remain natively controlled by Penalis Theme unless explicitly
 * assigned in Elementor Pro Theme Builder; single/archive/404 are supported cleanly.
 *
 * @param \ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $elementor_theme_manager Manager instance.
 * @return void
 */
function penalis_theme_register_elementor_locations( $elementor_theme_manager ) {
	if ( method_exists( $elementor_theme_manager, 'register_all_core_location' ) ) {
		$elementor_theme_manager->register_all_core_location();
	}
}
add_action( 'elementor/theme/register_locations', 'penalis_theme_register_elementor_locations' );

/**
 * Helper to check and render an Elementor Pro Theme Builder location.
 *
 * @param string $location Core location name (e.g. 'single', 'archive', 'header', 'footer').
 * @return bool True when Elementor Pro rendered the location.
 */
function penalis_theme_do_elementor_location( $location ) {
	if ( function_exists( 'elementor_theme_do_location' ) ) {
		return (bool) elementor_theme_do_location( $location );
	}

	return false;
}

/**
 * Determine whether the given post/page is edited with Elementor.
 *
 * @param int|null $post_id Optional post ID.
 * @return bool
 */
function penalis_theme_is_elementor_page( $post_id = null ) {
	if ( ! class_exists( '\Elementor\Plugin' ) ) {
		return false;
	}

	$post_id = $post_id ? (int) $post_id : get_the_ID();
	if ( ! $post_id ) {
		return false;
	}

	$document = \Elementor\Plugin::$instance->documents->get( $post_id );

	return $document && $document->is_built_with_elementor();
}

/**
 * Skip loading unused Elementor frontend assets on native PHP theme templates
 * (Homepage, About, and Contact page templates).
 *
 * Pages migrated off Elementor may retain legacy `_elementor_data` metadata as
 * backup while rendering 100% natively without invoking Elementor widgets.
 *
 * @return void
 */
function penalis_theme_dequeue_elementor_on_front_page() {
	if ( ( ! is_front_page() && ! is_page_template( array( 'template-about.php', 'template-contact.php' ) ) ) || is_admin() ) {
		return;
	}

	// Never interfere when previewing inside Elementor editor.
	if ( isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}

	global $wp_styles, $wp_scripts;

	if ( $wp_styles instanceof WP_Styles ) {
		foreach ( (array) $wp_styles->queue as $handle ) {
			if ( 0 === strpos( (string) $handle, 'elementor-' ) || 0 === strpos( (string) $handle, 'e-' ) || 'penalis-elementor-compat' === $handle ) {
				wp_dequeue_style( $handle );
			}
		}
	}

	if ( $wp_scripts instanceof WP_Scripts ) {
		foreach ( (array) $wp_scripts->queue as $handle ) {
			if ( 0 === strpos( (string) $handle, 'elementor-' ) ) {
				wp_dequeue_script( $handle );
			}
		}
	}
}
add_action( 'wp_enqueue_scripts', 'penalis_theme_dequeue_elementor_on_front_page', 9999 );
add_action( 'wp_print_styles', 'penalis_theme_dequeue_elementor_on_front_page', 1 );
