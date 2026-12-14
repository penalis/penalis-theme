<?php
/**
 * Homepage Row 3 Left (Bottom): Penalis Podcast (YouTube Lite click-to-play facade).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$penalis_pod_heading  = (string) penalis_theme_opt( 'podcast_heading' );
$penalis_pod_title    = (string) penalis_theme_opt( 'podcast_title' );
$penalis_pod_yt_id    = trim( (string) penalis_theme_opt( 'podcast_youtube_id' ) );
$penalis_pod_duration = (string) penalis_theme_opt( 'podcast_duration' );

if ( '' === $penalis_pod_yt_id ) {
	return;
}

$penalis_thumb_url = sprintf( 'https://img.youtube.com/vi/%s/hqdefault.jpg', rawurlencode( $penalis_pod_yt_id ) );
?>
<section class="pn-home-podcast pn-card" aria-label="<?php echo esc_attr( $penalis_pod_heading ); ?>">
	<div class="pn-section-head">
		<h2 class="pn-section-title"><?php echo esc_html( $penalis_pod_heading ); ?></h2>
		<?php if ( '' !== trim( $penalis_pod_duration ) ) : ?>
			<span class="pn-podcast-duration"><?php echo esc_html( $penalis_pod_duration ); ?></span>
		<?php endif; ?>
	</div>

	<?php
	/* translators: %s: video title */
	$podcast_play_label = sprintf( __( 'Putar video: %s', 'penalis-theme' ), $penalis_pod_title );
	?>
	<div
		class="pn-podcast-player"
		data-pn-youtube-id="<?php echo esc_attr( $penalis_pod_yt_id ); ?>"
		data-pn-youtube-title="<?php echo esc_attr( $penalis_pod_title ); ?>"
		role="button"
		tabindex="0"
		aria-label="<?php echo esc_attr( $podcast_play_label ); ?>"
	>
		<img
			class="pn-podcast-poster"
			src="<?php echo esc_url( $penalis_thumb_url ); ?>"
			alt="<?php echo esc_attr( $penalis_pod_title ); ?>"
			loading="lazy"
			decoding="async"
		>
		<span class="pn-podcast-play" aria-hidden="true">
			<svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
				<polygon points="6,4 20,12 6,20"/>
			</svg>
		</span>
	</div>

	<?php if ( '' !== trim( $penalis_pod_title ) ) : ?>
		<p class="pn-podcast-caption"><?php echo esc_html( $penalis_pod_title ); ?></p>
	<?php endif; ?>
</section>
