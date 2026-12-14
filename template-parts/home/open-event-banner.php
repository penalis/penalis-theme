<?php
/**
 * Homepage Section 3: Conditional Open Event Announcement Banner (from penalis-event).
 *
 * Automatically omitted when no event edition is currently open for registration.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$penalis_event = penalis_theme_get_open_event();
if ( ! is_array( $penalis_event ) ) {
	return;
}

$ev_series = trim( (string) ( $penalis_event['seriesName'] ?? '' ) );
$ev_name   = trim( (string) ( $penalis_event['name'] ?? '' ) );
$ev_title  = ( '' !== $ev_series && '' !== $ev_name ) ? ( $ev_series . ' — ' . $ev_name ) : ( '' !== $ev_name ? $ev_name : $ev_series );
$ev_url    = (string) ( $penalis_event['url'] ?? '' );
$ev_date   = trim( (string) ( $penalis_event['dateLabel'] ?? '' ) );
$ev_time   = trim( (string) ( $penalis_event['timeLabel'] ?? '' ) );
$ev_venue  = trim( (string) ( $penalis_event['venue'] ?? '' ) );
$ev_seats  = (int) ( $penalis_event['remainingSeats'] ?? 0 );
$ev_cap    = max( 1, (int) ( $penalis_event['capacity'] ?? 1 ) );

$ev_meta_parts = array_filter( array( $ev_date, $ev_time, $ev_venue ) );
/* translators: %s: event title */
$ev_section_label = sprintf( __( 'Pengumuman event: %s', 'penalis-theme' ), $ev_title );
?>
<section class="pn-home-event" aria-label="<?php echo esc_attr( $ev_section_label ); ?>">
	<div class="pn-home-event__body">
		<div class="pn-home-event__eyebrow">
			<span class="pn-home-event__kicker"><?php esc_html_e( 'Event Penalis Selanjutnya', 'penalis-theme' ); ?></span>
			<span class="pn-home-event__pill"><?php esc_html_e( 'Pendaftaran Dibuka', 'penalis-theme' ); ?></span>
		</div>
		<h2 class="pn-home-event__title">
			<a href="<?php echo esc_url( $ev_url ); ?>"><?php echo esc_html( $ev_title ); ?></a>
		</h2>
		<p class="pn-home-event__meta">
			<?php if ( ! empty( $ev_meta_parts ) ) : ?>
				<span><?php echo esc_html( implode( ' · ', $ev_meta_parts ) ); ?></span>
				<span aria-hidden="true">·</span>
			<?php endif; ?>
			<strong class="pn-home-event__seats">
				<?php
				echo esc_html(
					sprintf(
						/* translators: 1: remaining seats, 2: total capacity */
						__( 'Tersisa %1$d dari %2$d slot', 'penalis-theme' ),
						$ev_seats,
						$ev_cap
					)
				);
				?>
			</strong>
		</p>
	</div>

	<div class="pn-home-event__action">
		<a class="pn-btn-primary" href="<?php echo esc_url( $ev_url ); ?>">
			<?php esc_html_e( 'Daftar Sekarang →', 'penalis-theme' ); ?>
		</a>
	</div>
</section>
