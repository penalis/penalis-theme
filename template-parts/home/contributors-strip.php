<?php
/**
 * Homepage Section 5: Community writers ranked by their past 30 days of work.
 *
 * Desktop renders vertically across 2 columns (#1-#3 left, #4-#6 right) with
 * razor-straight dividers on `<li>` and rounded hover states on inner `<a>`.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$penalis_contributors = penalis_theme_get_featured_contributors( 6 );
if ( empty( $penalis_contributors ) ) {
	return;
}

$penalis_authors_url = penalis_theme_community_url( 'authors' );
$penalis_authors_cta = __( 'Lihat semua penulis', 'penalis-theme' );
$penalis_has_badge   = class_exists( 'Penalis_Authors' ) && method_exists( 'Penalis_Authors', 'verified_badge_html' );
?>
<section class="pn-home-contributors pn-card" aria-labelledby="pn-home-contributors-heading">
	<div class="pn-section-head">
		<div>
			<h2 id="pn-home-contributors-heading" class="pn-section-title"><?php esc_html_e( 'Penulis Aktif 30 Hari Terakhir', 'penalis-theme' ); ?></h2>
			<p class="pn-section-sub"><?php esc_html_e( 'Berdasarkan jumlah karya terbit', 'penalis-theme' ); ?></p>
		</div>
		<a class="pn-section-more pn-contributors-more" href="<?php echo esc_url( $penalis_authors_url ); ?>">
			<?php echo esc_html( $penalis_authors_cta ); ?> <span aria-hidden="true">→</span>
		</a>
	</div>

	<ol class="pn-contributors-list">
		<?php
		$penalis_rank = 0;
		foreach ( $penalis_contributors as $penalis_author ) :
			++$penalis_rank;
			$a_name     = (string) ( $penalis_author['displayName'] ?? '' );
			$a_url      = (string) ( $penalis_author['authorUrl'] ?? '' );
			$a_avatar   = (string) ( $penalis_author['avatarUrl'] ?? '' );
			$a_count    = (int) ( $penalis_author['postCount'] ?? 0 );
			$a_verified = ! empty( $penalis_author['isVerified'] );

			$rank_class = 'pn-contrib-rank';
			if ( 1 === $penalis_rank ) {
				$rank_class .= ' pn-contrib-rank--first';
			} elseif ( $penalis_rank <= 3 ) {
				$rank_class .= ' pn-contrib-rank--top';
			}
			?>
			<li class="pn-contrib-item">
				<a class="pn-contrib-row" href="<?php echo esc_url( $a_url ); ?>">
					<?php
					/* translators: %d: contributor rank number */
					$rank_label = sprintf( __( 'Peringkat %d', 'penalis-theme' ), $penalis_rank );
					?>
					<span class="<?php echo esc_attr( $rank_class ); ?>" aria-label="<?php echo esc_attr( $rank_label ); ?>">
						#<?php echo esc_html( (string) $penalis_rank ); ?>
					</span>
					<span class="pn-contrib-avatar">
						<?php if ( '' !== $a_avatar ) : ?>
							<img src="<?php echo esc_url( $a_avatar ); ?>" alt="<?php echo esc_attr( $a_name ); ?>" width="44" height="44" loading="lazy">
						<?php else : ?>
							<span class="pn-contrib-initial" aria-hidden="true">
								<?php echo esc_html( strtoupper( mb_substr( $a_name, 0, 1 ) ) ); ?>
							</span>
						<?php endif; ?>
					</span>
					<span class="pn-contrib-info">
						<span class="pn-contrib-name">
							<?php echo esc_html( $a_name ); ?>
							<?php
							if ( $a_verified && $penalis_has_badge ) {
								echo Penalis_Authors::verified_badge_html( '0.28em' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							}
							?>
						</span>
						<span class="pn-contrib-meta">
							<?php
							printf(
								/* translators: %s: published works count */
								esc_html__( '%s karya', 'penalis-theme' ),
								esc_html( number_format_i18n( $a_count ) )
							);
							?>
						</span>
					</span>
				</a>
			</li>
		<?php endforeach; ?>
	</ol>
	<div class="pn-section-footer pn-contributors-footer">
		<a class="pn-section-more" href="<?php echo esc_url( $penalis_authors_url ); ?>">
			<?php echo esc_html( $penalis_authors_cta ); ?> <span aria-hidden="true">→</span>
		</a>
	</div>
</section>
