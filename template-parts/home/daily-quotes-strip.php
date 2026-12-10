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
			<h2 class="pn-section-title pn-home-quotes__title"><span class="pn-home-quotes__hash">#</span><?php esc_html_e( 'KalimatHariIni', 'penalis-theme' ); ?></h2>
			<p class="pn-section-sub"><?php esc_html_e( 'Kalimat terbaru dari para Penulis', 'penalis-theme' ); ?></p>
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
			$q_created = (int) ( $penalis_q['createdAt'] ?? 0 );
			$q_time    = ( $q_created > 0 && class_exists( 'Penalis_Daily_Quotes' ) && method_exists( 'Penalis_Daily_Quotes', 'format_relative_time' ) )
				? (string) Penalis_Daily_Quotes::format_relative_time( $q_created )
				: '';
			?>
			<article class="pn-quote-card">
				<header class="pn-quote-card__head">
					<a class="pn-quote-card__author" href="<?php echo esc_url( $q_url ); ?>">
						<?php if ( '' !== $q_avatar ) : ?>
							<img class="pn-quote-card__avatar" src="<?php echo esc_url( $q_avatar ); ?>" alt="" width="36" height="36" loading="lazy">
						<?php endif; ?>
						<span class="pn-quote-card__byline">
							<span class="pn-quote-card__name"><?php echo esc_html( $q_author ); ?></span>
							<?php if ( '' !== $q_time ) : ?>
								<time class="pn-quote-card__time" datetime="<?php echo esc_attr( gmdate( 'c', $q_created ) ); ?>"><?php echo esc_html( $q_time ); ?></time>
							<?php endif; ?>
						</span>
					</a>
				</header>
				<blockquote class="pn-quote-card__text"><?php echo esc_html( $q_text ); ?></blockquote>
			</article>
		<?php endforeach; ?>
	</div>
</section>
