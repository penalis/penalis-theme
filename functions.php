<?php
/**
 * Penalis Theme bootstrapper.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PENALIS_THEME_VERSION', '1.3.0' );
define( 'PENALIS_THEME_DIR', trailingslashit( get_template_directory() ) );
define( 'PENALIS_THEME_URI', trailingslashit( get_template_directory_uri() ) );

$penalis_theme_includes = array(
	'inc/setup.php',
	'inc/assets.php',
	'inc/dark-mode.php',
	'inc/customizer.php',
	'inc/queries.php',
	'inc/template-tags.php',
	'inc/comments-helper.php',
	'inc/contact-form.php',
	'inc/elementor-compat.php',
	'inc/site-utilities.php',
);

foreach ( $penalis_theme_includes as $penalis_theme_file ) {
	$penalis_theme_path = PENALIS_THEME_DIR . $penalis_theme_file;
	if ( is_readable( $penalis_theme_path ) ) {
		require_once $penalis_theme_path;
	}
}
