<?php
/**
 * Theme setup, menus, image sizes, and widget areas.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Configure theme defaults and WordPress feature support.
 *
 * @return void
 */
function penalis_theme_setup() {
	$GLOBALS['content_width'] = 800;

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Register navigation menus (preserving Atlas location keys for seamless migration).
	register_nav_menus(
		array(
			'main_menu'         => __( 'Menu Utama (Header)', 'penalis-theme' ),
			'mobile_menu'       => __( 'Menu Mobile (Drawer)', 'penalis-theme' ),
			'footer_menu'       => __( 'Menu Tautan (Footer)', 'penalis-theme' ),
			'footer_legal_menu' => __( 'Menu Legal (Footer Bawah)', 'penalis-theme' ),
		)
	);

	// Editorial thumbnail sizes.
	add_image_size( 'penalis-card', 560, 374, true );      // 3:2 list cards.
	add_image_size( 'penalis-hero', 640, 420, true );      // Sastra hero cards.
	add_image_size( 'penalis-thumb-sm', 200, 200, true );  // Strip & sidebar square thumbs.
}
add_action( 'after_setup_theme', 'penalis_theme_setup' );

/**
 * Register optional sidebar widget area.
 *
 * @return void
 */
function penalis_theme_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Sidebar Kanan (Tambahan)', 'penalis-theme' ),
			'id'            => 'penalis-sidebar',
			'description'   => __( 'Widget tambahan untuk sidebar kanan. Pencarian tersedia di header dan footer.', 'penalis-theme' ),
			'before_widget' => '<section id="%1$s" class="pn-widget pn-card %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="pn-widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'penalis_theme_widgets_init' );

/**
 * Hide the core Search widget in the public Penalis sidebar.
 *
 * @param array $sidebars_widgets Widgets by sidebar ID.
 * @return array
 */
function penalis_theme_filter_sidebar_widgets( $sidebars_widgets ) {
	if ( isset( $sidebars_widgets['penalis-sidebar'] ) ) {
		$sidebars_widgets['penalis-sidebar'] = array_values(
			array_filter(
				$sidebars_widgets['penalis-sidebar'],
				static function ( $widget_id ) {
					return ! str_starts_with( $widget_id, 'search-' );
				}
			)
		);
	}

	return $sidebars_widgets;
}
add_action(
	'template_redirect',
	static function () {
		add_filter( 'sidebars_widgets', 'penalis_theme_filter_sidebar_widgets' );
	}
);

/**
 * Preserve active menu assignments when switching from Atlas / Atlas Child.
 *
 * @return void
 */
function penalis_theme_after_switch() {
	$locations = get_nav_menu_locations();
	$updated   = false;

	if ( empty( $locations['main_menu'] ) ) {
		$header_menu = wp_get_nav_menu_object( 'Menu Header' );
		if ( $header_menu && ! is_wp_error( $header_menu ) ) {
			$locations['main_menu'] = (int) $header_menu->term_id;
			$updated                = true;
		}
	}

	if ( empty( $locations['mobile_menu'] ) && ! empty( $locations['main_menu'] ) ) {
		$locations['mobile_menu'] = (int) $locations['main_menu'];
		$updated                  = true;
	}

	if ( empty( $locations['footer_menu'] ) ) {
		$footer_menu = wp_get_nav_menu_object( 'menu-page' );
		if ( ! $footer_menu || is_wp_error( $footer_menu ) ) {
			$footer_menu = wp_get_nav_menu_object( 'Menu Page' );
		}
		if ( $footer_menu && ! is_wp_error( $footer_menu ) ) {
			$locations['footer_menu'] = (int) $footer_menu->term_id;
			$updated                  = true;
		}
	}

	if ( $updated ) {
		set_theme_mod( 'nav_menu_locations', $locations );
	}
}
add_action( 'after_switch_theme', 'penalis_theme_after_switch' );

/**
 * Restrict frontend search query to posts and pages (matching Atlas config).
 *
 * @param WP_Query $query Current query object.
 * @return void
 */
function penalis_theme_search_post_types( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
		$query->set( 'post_type', array( 'post', 'page' ) );
	}
}
add_action( 'pre_get_posts', 'penalis_theme_search_post_types' );
