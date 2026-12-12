<?php
/**
 * Template Name: Artikel Redaksi
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary" class="pn-main pn-archive-page">
	<div class="pn-container pn-content-col">
		<header class="pn-archive-header pn-card">
			<h1 id="pn-editorial-archive-heading" class="pn-archive-title"><?php echo esc_html( penalis_theme_editorial_title() ); ?></h1>
		</header>
		<?php if ( post_password_required() ) : ?>
			<?php echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress form markup. ?>
		<?php else : ?>
			<?php
			$penalis_editorial = penalis_theme_query_editorial(
				penalis_theme_editorial_author_ids(),
				max( 1, (int) get_option( 'posts_per_page', 10 ) ),
				penalis_theme_current_paged()
			);
			?>
			<?php if ( $penalis_editorial->have_posts() ) : ?>
				<section class="pn-archive-feed pn-card" aria-labelledby="pn-editorial-archive-heading">
					<div class="pn-list-stack">
						<?php
						while ( $penalis_editorial->have_posts() ) :
							$penalis_editorial->the_post();
							get_template_part( 'template-parts/cards/card-list', null, array( 'title_tag' => 'h2' ) );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
					<?php penalis_theme_pagination( $penalis_editorial ); ?>
				</section>
			<?php else : ?>
				<p class="pn-empty-state pn-card"><?php esc_html_e( 'Belum ada artikel redaksi di halaman ini.', 'penalis-theme' ); ?></p>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
