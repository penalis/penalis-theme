<?php
/**
 * Homepage Section 1: Asymmetric 60/40 Editorial Hero (1 Lead + 4 Pilihan Redaksi).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$penalis_hero = isset( $args['query'] ) && $args['query'] instanceof WP_Query
	? $args['query']
	: penalis_theme_query_home_hero( 5 );

if ( ! $penalis_hero->have_posts() ) {
	return;
}

$penalis_posts = $penalis_hero->posts;
$penalis_lead  = array_shift( $penalis_posts );
?>
<section class="pn-mag-hero" aria-label="<?php esc_attr_e( 'Sorotan Utama dan Pilihan Redaksi', 'penalis-theme' ); ?>">
	<?php if ( $penalis_lead instanceof WP_Post ) : ?>
		<?php
		global $post;
		$post = $penalis_lead; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		setup_postdata( $post );
		?>
		<article <?php post_class( 'pn-mag-lead pn-card' ); ?>>
			<a class="pn-mag-lead__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
				<?php penalis_theme_card_thumbnail( 'large' ); ?>
				<span class="pn-mag-lead__badge"><?php esc_html_e( 'Sorotan Utama', 'penalis-theme' ); ?></span>
			</a>

			<div class="pn-mag-lead__body">
				<?php penalis_theme_category_pills( true ); ?>
				<h2 class="pn-mag-lead__title">
					<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
				</h2>
				<p class="pn-mag-lead__excerpt"><?php echo esc_html( penalis_theme_clean_excerpt( 28 ) ); ?></p>
				<?php
				penalis_theme_post_meta(
					array(
						'avatar' => true,
						'author' => true,
						'date'   => true,
						'views'  => true,
					)
				);
				?>
			</div>
		</article>
	<?php endif; ?>

	<?php if ( ! empty( $penalis_posts ) ) : ?>
		<div class="pn-mag-picks pn-card">
			<div class="pn-section-head">
				<h2 class="pn-section-title"><?php esc_html_e( 'Pilihan Redaksi', 'penalis-theme' ); ?></h2>
				<span class="pn-section-kicker"><?php esc_html_e( 'Sastra & Opini', 'penalis-theme' ); ?></span>
			</div>

			<div class="pn-mag-picks__list">
				<?php foreach ( $penalis_posts as $penalis_pick ) : ?>
					<?php
					$post = $penalis_pick; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
					setup_postdata( $post );
					$penalis_primary_cat = penalis_theme_get_primary_category();
					?>
					<article <?php post_class( 'pn-mag-pick' ); ?>>
						<a class="pn-mag-pick__thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php penalis_theme_card_thumbnail( 'penalis-thumb-sm' ); ?>
						</a>
						<div class="pn-mag-pick__body">
							<?php if ( $penalis_primary_cat instanceof WP_Term ) : ?>
								<a class="pn-mag-pick__cat" href="<?php echo esc_url( get_category_link( $penalis_primary_cat->term_id ) ); ?>">
									<?php echo esc_html( $penalis_primary_cat->name ); ?>
								</a>
							<?php endif; ?>
							<h3 class="pn-mag-pick__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
							<?php
							penalis_theme_post_meta(
								array(
									'author' => true,
									'date'   => false,
									'views'  => true,
								)
							);
							?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>
	<?php wp_reset_postdata(); ?>
</section>
