<?php
/**
 * Static Front Page — Konsep 1: Editorial Magazine Modern.
 *
 * 1. Asymmetric 60/40 Hero (1 Lead Utama + 5 Karya Terbaru)
 * 2. Live #KalimatHariIni strip (conditional, from penalis-platform)
 * 3. Open Penalis Event banner (conditional, from penalis-event)
 * 4. 65/35 Split: Latest Feed with category bar + Sticky Editorial Sidebar
 *    (Artikel Redaksi or Paling Banyak Dibaca, Anambul Instagram, Penalis Podcast, Ajakan Menulis)
 * 5. Active Contributors strip
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$penalis_is_first_page        = 1 === penalis_theme_current_paged();
$penalis_editorial_author_ids = penalis_theme_editorial_author_ids();
$penalis_hero_query           = $penalis_is_first_page ? penalis_theme_query_home_hero( 6 ) : null;
$penalis_hero_ids             = ( $penalis_hero_query instanceof WP_Query && ! empty( $penalis_hero_query->posts ) )
	? wp_list_pluck( $penalis_hero_query->posts, 'ID' )
	: array();
?>
<main id="primary" class="pn-main pn-home-page" role="main">
	<div class="pn-container pn-home-stack">
		<h1 class="screen-reader-text"><?php bloginfo( 'name' ); ?> — <?php bloginfo( 'description' ); ?></h1>

		<?php if ( $penalis_is_first_page ) : ?>
			<?php
			get_template_part(
				'template-parts/home/hero-editorial',
				null,
				array( 'query' => $penalis_hero_query )
			);

			get_template_part( 'template-parts/home/daily-quotes-strip' );
			get_template_part( 'template-parts/home/open-event-banner' );
			?>
		<?php endif; ?>

		<div class="pn-layout-split">
			<div class="pn-home-primary">
				<?php
				get_template_part(
					'template-parts/home/latest-feed',
					null,
					array( 'exclude_ids' => $penalis_is_first_page ? $penalis_hero_ids : array() )
				);
				?>
			</div>

			<aside class="pn-sidebar" aria-label="<?php esc_attr_e( 'Sidebar Editorial Beranda', 'penalis-theme' ); ?>">
				<div class="pn-sidebar-sticky">
					<?php
					if ( $penalis_editorial_author_ids ) {
						get_template_part( 'template-parts/home/editorial-feed', null, array( 'author_ids' => $penalis_editorial_author_ids ) );
					} else {
						get_template_part( 'template-parts/home/popular-ranked' );
					}
					get_template_part( 'template-parts/home/instagram-embed' );
					get_template_part( 'template-parts/home/podcast-embed' );
					get_template_part( 'template-parts/home/writer-cta' );
					?>
				</div>
			</aside>
		</div>

		<?php if ( $penalis_is_first_page ) : ?>
			<?php get_template_part( 'template-parts/home/contributors-strip' ); ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
