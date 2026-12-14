<?php
/**
 * Frontend styles and scripts enqueueing.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return file modification time for cache-busting local theme assets.
 *
 * @param string $relative_path Path relative to theme root.
 * @return string
 */
function penalis_theme_asset_version( $relative_path ) {
	$full_path = PENALIS_THEME_DIR . ltrim( $relative_path, '/' );
	if ( is_readable( $full_path ) ) {
		return (string) filemtime( $full_path );
	}

	return PENALIS_THEME_VERSION;
}

/**
 * Add preconnect hints for Google Fonts.
 *
 * @param array  $urls          Resource hint URLs.
 * @param string $relation_type Hint type.
 * @return array
 */
function penalis_theme_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.googleapis.com',
		);
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}

	return $urls;
}
add_filter( 'wp_resource_hints', 'penalis_theme_resource_hints', 10, 2 );

/**
 * Enqueue modular theme CSS and lightweight vanilla JS.
 *
 * @return void
 */
function penalis_theme_enqueue_assets() {
	// Typography: Plus Jakarta Sans.
	wp_enqueue_style(
		'penalis-google-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap',
		array(),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts CSS2 URL rejects ?ver= query strings.
	);

	// Modular CSS stack (zero jQuery, strictly layered).
	wp_enqueue_style(
		'penalis-tokens',
		PENALIS_THEME_URI . 'assets/css/tokens.css',
		array(),
		penalis_theme_asset_version( 'assets/css/tokens.css' )
	);

	wp_enqueue_style(
		'penalis-base',
		PENALIS_THEME_URI . 'assets/css/base.css',
		array( 'penalis-tokens', 'penalis-google-fonts' ),
		penalis_theme_asset_version( 'assets/css/base.css' )
	);

	wp_enqueue_style(
		'penalis-layout',
		PENALIS_THEME_URI . 'assets/css/layout.css',
		array( 'penalis-base' ),
		penalis_theme_asset_version( 'assets/css/layout.css' )
	);

	wp_enqueue_style(
		'penalis-components',
		PENALIS_THEME_URI . 'assets/css/components.css',
		array( 'penalis-layout' ),
		penalis_theme_asset_version( 'assets/css/components.css' )
	);

	if ( is_singular() || is_404() ) {
		wp_enqueue_style(
			'penalis-single',
			PENALIS_THEME_URI . 'assets/css/single.css',
			array( 'penalis-components' ),
			penalis_theme_asset_version( 'assets/css/single.css' )
		);
	}

	if ( is_page_template( 'template-about.php' ) ) {
		wp_enqueue_style(
			'penalis-about',
			PENALIS_THEME_URI . 'assets/css/about.css',
			array( 'penalis-single' ),
			penalis_theme_asset_version( 'assets/css/about.css' )
		);
	}

	if ( is_page_template( 'template-contact.php' ) ) {
		wp_enqueue_style(
			'penalis-contact',
			PENALIS_THEME_URI . 'assets/css/contact.css',
			array( 'penalis-single' ),
			penalis_theme_asset_version( 'assets/css/contact.css' )
		);

		wp_enqueue_script(
			'penalis-contact',
			PENALIS_THEME_URI . 'assets/js/contact.js',
			array(),
			penalis_theme_asset_version( 'assets/js/contact.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		$contact_cfg = function_exists( 'penalis_theme_contact_config' ) ? penalis_theme_contact_config() : array();
		wp_localize_script(
			'penalis-contact',
			'penalisContactConfig',
			array(
				'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
				'maxFiles'     => isset( $contact_cfg['max_files'] ) ? (int) $contact_cfg['max_files'] : 3,
				'maxFileSize'  => isset( $contact_cfg['max_file_size'] ) ? (int) $contact_cfg['max_file_size'] : 5 * 1024 * 1024,
				'maxTotalSize' => isset( $contact_cfg['max_total_size'] ) ? (int) $contact_cfg['max_total_size'] : 10 * 1024 * 1024,
				'allowedExts'  => isset( $contact_cfg['allowed_exts'] ) ? (array) $contact_cfg['allowed_exts'] : array(),
			)
		);
	}

	// Single vanilla JS file (deferred).
	wp_enqueue_script(
		'penalis-theme',
		PENALIS_THEME_URI . 'assets/js/theme.js',
		array(),
		penalis_theme_asset_version( 'assets/js/theme.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'penalis_theme_enqueue_assets', 20 );

/**
 * Enqueue Elementor coexistence styles late so dark-mode overrides run after
 * Elementor's per-page generated CSS (`post-*.css`).
 *
 * @return void
 */
function penalis_theme_enqueue_elementor_compat() {
	if ( is_front_page() || is_page_template( array( 'template-about.php', 'template-contact.php' ) ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}

	wp_enqueue_style(
		'penalis-elementor-compat',
		PENALIS_THEME_URI . 'assets/css/elementor-compat.css',
		array( 'penalis-components' ),
		penalis_theme_asset_version( 'assets/css/elementor-compat.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'penalis_theme_enqueue_elementor_compat', 999 );
