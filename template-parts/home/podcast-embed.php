<?php
/**
 * Homepage Sidebar: Penalis Podcast (YouTube Lite Vertical Playlist Card).
 *
 * Supports up to 4 YouTube episodes plus an optional channel/playlist link,
 * loading 0 iframes on initial paint until a visitor clicks Play or picks an
 * episode from the list.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$penalis_episodes = penalis_theme_podcast_episodes();
if ( empty( $penalis_episodes ) ) {
	return;
}

$penalis_pod_heading = trim( (string) penalis_theme_opt( 'podcast_heading' ) );
if ( '' === $penalis_pod_heading ) {
	$penalis_pod_heading = __( 'Penalis Podcast', 'penalis-theme' );
}

$penalis_channel_url   = penalis_theme_sanitize_youtube_channel_url( penalis_theme_opt( 'podcast_channel_url' ) );
$penalis_first         = $penalis_episodes[0];
$penalis_episode_count = count( $penalis_episodes );

/* translators: %s: video title */
$penalis_play_label = sprintf( __( 'Putar video: %s', 'penalis-theme' ), $penalis_first['title'] );
?>
<section class="pn-home-podcast pn-card" data-pn-podcast-widget aria-label="<?php echo esc_attr( $penalis_pod_heading ); ?>">
	<div class="pn-section-head">
		<h2 class="pn-section-title"><?php echo esc_html( $penalis_pod_heading ); ?></h2>
		<span class="pn-podcast-duration">
			<?php
			printf(
				/* translators: %d: number of podcast episodes */
				esc_html__( '%d Episode', 'penalis-theme' ),
				(int) $penalis_episode_count
			);
			?>
		</span>
	</div>

	<div
		class="pn-podcast-player"
		data-pn-youtube-id="<?php echo esc_attr( $penalis_first['id'] ); ?>"
		data-pn-youtube-title="<?php echo esc_attr( $penalis_first['title'] ); ?>"
		role="button"
		tabindex="0"
		aria-label="<?php echo esc_attr( $penalis_play_label ); ?>"
	>
		<img
			class="pn-podcast-poster"
			src="<?php echo esc_url( $penalis_first['poster'] ); ?>"
			alt="<?php echo esc_attr( $penalis_first['title'] ); ?>"
			loading="lazy"
			decoding="async"
		>
		<span class="pn-podcast-play" aria-hidden="true">
			<svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
				<polygon points="6,4 20,12 6,20"/>
			</svg>
		</span>
	</div>

	<ul class="pn-podcast-list" aria-label="<?php esc_attr_e( 'Daftar episode podcast', 'penalis-theme' ); ?>">
		<?php foreach ( $penalis_episodes as $penalis_index => $penalis_ep ) : ?>
			<?php $penalis_is_first = ( 0 === $penalis_index ); ?>
			<li class="pn-podcast-list-row">
				<button
					type="button"
					class="pn-podcast-item<?php echo $penalis_is_first ? ' is-active' : ''; ?>"
					data-pn-podcast-item
					data-yt-id="<?php echo esc_attr( $penalis_ep['id'] ); ?>"
					data-yt-title="<?php echo esc_attr( $penalis_ep['title'] ); ?>"
					<?php echo $penalis_is_first ? 'aria-current="true"' : ''; ?>
				>
					<span class="pn-podcast-item-thumb" aria-hidden="true">
						<img
							src="<?php echo esc_url( $penalis_ep['thumb'] ); ?>"
							alt=""
							loading="lazy"
							decoding="async"
						>
						<span class="pn-podcast-item-play">
							<svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" focusable="false">
								<polygon points="6,4 20,12 6,20"/>
							</svg>
						</span>
					</span>
					<span class="pn-podcast-item-body">
						<span class="pn-podcast-item-title"><?php echo esc_html( $penalis_ep['title'] ); ?></span>
						<span class="pn-podcast-item-meta">
							<span class="pn-podcast-item-state" data-pn-podcast-state><?php echo $penalis_is_first ? esc_html__( 'Aktif', 'penalis-theme' ) : ''; ?></span>
							<?php if ( '' !== $penalis_ep['duration'] ) : ?>
								<span class="pn-podcast-item-duration"><?php echo esc_html( $penalis_ep['duration'] ); ?></span>
							<?php endif; ?>
						</span>
					</span>
				</button>
			</li>
		<?php endforeach; ?>
	</ul>

	<?php if ( '' !== $penalis_channel_url ) : ?>
		<div class="pn-section-footer pn-podcast-footer">
			<a
				class="pn-section-more pn-podcast-channel-link"
				href="<?php echo esc_url( $penalis_channel_url ); ?>"
				target="_blank"
				rel="noopener noreferrer"
			>
				<?php esc_html_e( 'Lihat semua di YouTube', 'penalis-theme' ); ?>
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
					<path d="M7 17 17 7"/>
					<path d="M7 7h10v10"/>
				</svg>
			</a>
		</div>
	<?php endif; ?>
</section>
