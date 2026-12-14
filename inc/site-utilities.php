<?php
/**
 * Operational site utilities migrated cleanly from atlas-child.
 *
 * Intentionally retired: WP_HTML_Compression regex minifier, legacy author
 * shortcodes, native-share-btn script, Google Funding Choices / AdSense,
 * login logo CSS (handled by penalis-login), and article user-select: none.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Output Google Analytics GA4 snippet when configured in Customizer.
 *
 * Skips logged-in administrators/editors to keep editorial sessions clean.
 *
 * @return void
 */
function penalis_theme_ga4_head() {
	if ( is_admin() || current_user_can( 'edit_others_posts' ) ) {
		return;
	}

	$ga4_id = trim( (string) penalis_theme_opt( 'ga4_measurement_id' ) );
	if ( '' === $ga4_id || ! preg_match( '/^G-[A-Z0-9]+$/i', $ga4_id ) ) {
		return;
	}
	?>
	<script async src="<?php echo esc_url( 'https://www.googletagmanager.com/gtag/js?id=' . rawurlencode( $ga4_id ) ); ?>"></script><?php // phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedScript -- Inline GA4 gtag loader in wp_head. ?>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		gtag('config', <?php echo wp_json_encode( $ga4_id ); ?>);
	</script>
	<?php
}
add_action( 'wp_head', 'penalis_theme_ga4_head', 5 );

/**
 * Hide frontend admin bar for clean reading experience.
 */
add_filter( 'show_admin_bar', '__return_false' );

/**
 * Hide the WordPress logo and its menu in wp-admin.
 */
add_action(
	'admin_bar_menu',
	static function ( WP_Admin_Bar $admin_bar ) {
		if ( is_admin() ) {
			$admin_bar->remove_node( 'wp-logo' );
		}
	},
	99
);

/**
 * Hide core update nag in wp-admin and disable admin email verification nag.
 */
add_action(
	'admin_menu',
	static function () {
		remove_action( 'admin_notices', 'update_nag', 3 );
	}
);
add_filter( 'admin_email_check_interval', '__return_false' );

/**
 * Customize wp-admin footer attribution.
 *
 * @return void
 */
function penalis_theme_admin_footer_text() {
	echo 'Penalis Community Platform. Proudly built by <a href="https://erland.me" target="_blank" rel="noopener noreferrer">Erland Ramdhani</a>.';
}
add_filter( 'admin_footer_text', 'penalis_theme_admin_footer_text' );

/**
 * Disable RSS/Atom feeds and strip feed discovery links from <head>.
 *
 * @return void
 */
function penalis_theme_disable_feeds() {
	wp_die(
		esc_html__( 'Situs ini tidak menyediakan RSS/Atom feed.', 'penalis-theme' ),
		esc_html__( 'Feed Tidak Tersedia', 'penalis-theme' ),
		array( 'response' => 410 )
	);
}
add_action( 'do_feed', 'penalis_theme_disable_feeds', 1 );
add_action( 'do_feed_rdf', 'penalis_theme_disable_feeds', 1 );
add_action( 'do_feed_rss', 'penalis_theme_disable_feeds', 1 );
add_action( 'do_feed_rss2', 'penalis_theme_disable_feeds', 1 );
add_action( 'do_feed_atom', 'penalis_theme_disable_feeds', 1 );
add_action( 'do_feed_rss2_comments', 'penalis_theme_disable_feeds', 1 );
add_action( 'do_feed_atom_comments', 'penalis_theme_disable_feeds', 1 );

remove_action( 'wp_head', 'feed_links', 2 );
remove_action( 'wp_head', 'feed_links_extra', 3 );

/**
 * Flush Redis Object Cache `alloptions` bucket when autoloaded options change.
 *
 * @param string $option Option name.
 * @return void
 */
function penalis_theme_clear_alloptions_cache( $option ) {
	if ( wp_installing() ) {
		return;
	}

	$alloptions = wp_load_alloptions();
	if ( isset( $alloptions[ $option ] ) ) {
		wp_cache_delete( 'alloptions', 'options' );
	}
}
add_action( 'added_option', 'penalis_theme_clear_alloptions_cache' );
add_action( 'updated_option', 'penalis_theme_clear_alloptions_cache' );
add_action( 'deleted_option', 'penalis_theme_clear_alloptions_cache' );
