<?php
/**
 * Site header shell.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#EFB93F">
	<meta name="format-detection" content="telephone=no">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="pn-site">
	<a class="skip-link screen-reader-text" href="#content">
		<?php esc_html_e( 'Langsung ke konten', 'penalis-theme' ); ?>
	</a>

	<?php
	if ( ! penalis_theme_do_elementor_location( 'header' ) ) {
		get_template_part( 'template-parts/header/site-header' );
		get_template_part( 'template-parts/header/mobile-drawer' );
		get_template_part( 'template-parts/header/search-modal' );
	}
	?>

	<div id="content" class="pn-site-content">
