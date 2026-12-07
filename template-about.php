<?php
/**
 * Template Name: Tentang Penalis
 * Template Post Type: page
 *
 * Native Penalis Theme About page: Gutenberg editorial story card on top +
 * unified single-card "Tim Penalis" showcase below (2 featured founders on top,
 * senators grid underneath).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$penalis_team         = penalis_theme_get_about_team();
$penalis_featured     = isset( $penalis_team['featured'] ) ? $penalis_team['featured'] : array();
$penalis_members      = isset( $penalis_team['members'] ) ? $penalis_team['members'] : array();
$penalis_has_team     = ! empty( $penalis_featured ) || ! empty( $penalis_members );
$penalis_team_heading = trim( (string) penalis_theme_opt( 'about_team_heading' ) );
$penalis_team_sub     = trim( (string) penalis_theme_opt( 'about_team_subtitle' ) );
?>
<main id="primary" class="pn-main pn-about-page" role="main">
	<div class="pn-container pn-about-container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'pn-about-story pn-card' ); ?>>
				<header class="pn-about-story__head">
					<h1 class="pn-about-story__title"><?php the_title(); ?></h1>
				</header>

				<div class="pn-article-prose pn-about-prose entry-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>

		<?php if ( $penalis_has_team ) : ?>
			<section class="pn-about-team pn-card" aria-labelledby="pn-about-team-heading">
				<header class="pn-about-team__head">
					<h2 id="pn-about-team-heading" class="pn-section-title">
						<?php echo esc_html( '' !== $penalis_team_heading ? $penalis_team_heading : __( 'Tim Penalis', 'penalis-theme' ) ); ?>
					</h2>
					<?php if ( '' !== $penalis_team_sub ) : ?>
						<p class="pn-about-team__sub"><?php echo esc_html( $penalis_team_sub ); ?></p>
					<?php endif; ?>
				</header>

				<?php if ( ! empty( $penalis_featured ) ) : ?>
					<div class="pn-team-grid pn-team-grid--featured">
						<?php
						foreach ( $penalis_featured as $penalis_founder ) {
							get_template_part(
								'template-parts/about/member-card',
								null,
								array( 'member' => $penalis_founder )
							);
						}
						?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $penalis_featured ) && ! empty( $penalis_members ) ) : ?>
					<hr class="pn-team-divider" aria-hidden="true" />
				<?php endif; ?>

				<?php if ( ! empty( $penalis_members ) ) : ?>
					<div class="pn-team-grid pn-team-grid--members">
						<?php
						foreach ( $penalis_members as $penalis_senator ) {
							get_template_part(
								'template-parts/about/member-card',
								null,
								array( 'member' => $penalis_senator )
							);
						}
						?>
					</div>
				<?php endif; ?>
			</section>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
