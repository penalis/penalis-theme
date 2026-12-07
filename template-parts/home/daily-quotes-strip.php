<?php
/**
 * Homepage Section 2: Live #KalimatHariIni strip (auto-hidden when empty).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$penalis_quotes = penalis_theme_get_active_quotes( 3 );
if ( empty( $penalis_quotes ) ) {
	return;
}

$penalis_quotes_url = penalis_theme_community_url( 'quotes' );
$penalis_count      = count( $penalis_quotes );
?>
<section class="pn-home-quotes pn-card" aria-label="<?php esc_attr_e( '#KalimatHariIni', 'penalis-theme' ); ?>">
	<div class="pn-section-head">
		<div>
			<h2 class="pn-section-title pn-section-title--gold"><?php esc_html_e( '#KalimatHariIni', 'penalis-theme' ); ?></h2>
			<p class="pn-section-sub"><?php esc_html_e( 'Catatan pendek 24 jam dari penulis aktif Penalis', 'penalis-theme' ); ?></p>
		</div>
		<a class="pn-section-more" href="<?php echo esc_url( $penalis_quotes_url ); ?>">
			<?php esc_html_e( 'Lihat semua →', 'penalis-theme' ); ?>
		</a>
	</div>

	<div class="pn-quotes-grid pn-quotes-grid--<?php echo esc_attr( (string) min( 3, $penalis_count ) ); ?>">
		<?php foreach ( $penalis_quotes as $penalis_q ) : ?>
			<?php
			$q_text     = (string) ( $penalis_q['text'] ?? '' );
			$q_author   = (string) ( $penalis_q['displayName'] ?? '' );
			$q_url      = (string) ( $penalis_q['authorUrl'] ?? '' );
			$q_avatar   = (string) ( $penalis_q['avatarUrl'] ?? '' );
			$q_created  = (int) ( $penalis_q['createdAt'] ?? 0 );
			$q_verified = ! empty( $penalis_q['isVerified'] );
			$q_time     = ( $q_created > 0 && class_exists( 'Penalis_Daily_Quotes' ) && method_exists( 'Penalis_Daily_Quotes', 'format_relative_time' ) )
				? (string) Penalis_Daily_Quotes::format_relative_time( $q_created )
				: '';
			?>
			<blockquote class="pn-quote-card">
				<p class="pn-quote-card__text">&ldquo;<?php echo esc_html( $q_text ); ?>&rdquo;</p>
				<footer class="pn-quote-card__foot">
					<a class="pn-quote-card__author" href="<?php echo esc_url( $q_url ); ?>">
						<?php if ( '' !== $q_avatar ) : ?>
							<img class="pn-quote-card__avatar" src="<?php echo esc_url( $q_avatar ); ?>" alt="<?php echo esc_attr( $q_author ); ?>" width="26" height="26" loading="lazy">
						<?php endif; ?>
						<span class="pn-quote-card__name">
							<?php echo esc_html( $q_author ); ?>
							<?php
							if ( $q_verified && class_exists( 'Penalis_Authors' ) && method_exists( 'Penalis_Authors', 'verified_badge_html' ) ) {
								echo Penalis_Authors::verified_badge_html( '0.25em' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							}
							?>
						</span>
					</a>
					<?php if ( '' !== $q_time ) : ?>
						<span class="pn-quote-card__time"><?php echo esc_html( $q_time ); ?></span>
					<?php endif; ?>
				</footer>
			</blockquote>
		<?php endforeach; ?>
	</div>
</section>
