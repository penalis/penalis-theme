<?php
/**
 * Dual Light/Dark Mode FOUC-free head bootstrapper.
 *
 * Cache-safe under WP Super Cache + Redis because theme preference is resolved
 * strictly on the client before first CSS paint using localStorage with
 * prefers-color-scheme fallback.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Print synchronous inline theme detection script early in <head>.
 *
 * @return void
 */
function penalis_theme_dark_mode_head_script() {
	?>
	<script>
	(function(){
		try {
			var key = 'penalis_theme';
			var stored = window.localStorage.getItem(key);
			var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
			var mode = (stored === 'dark' || stored === 'light') ? stored : (prefersDark ? 'dark' : 'light');
			document.documentElement.setAttribute('data-theme', mode);
			var meta = document.querySelector('meta[name="theme-color"]');
			if (meta) {
				meta.setAttribute('content', mode === 'dark' ? '#121316' : '#EFB93F');
			}
		} catch (e) {
			document.documentElement.setAttribute('data-theme', 'light');
		}
	})();
	</script>
	<?php
}
add_action( 'wp_head', 'penalis_theme_dark_mode_head_script', 1 );
