<?php
/**
 * Homepage Sidebar: Monthly Instagram Post Embed (e.g. Anambul).
 *
 * Configurable via Customizer -> Pengaturan Penalis Theme -> Beranda: Anambul (Instagram).
 * Automatically omitted when no valid Instagram post URL is configured.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$penalis_ig_data = penalis_theme_parse_instagram_embed( penalis_theme_opt( 'instagram_post_url' ) );
if ( null === $penalis_ig_data ) {
	return;
}

$penalis_ig_heading = trim( (string) penalis_theme_opt( 'instagram_heading' ) );
if ( '' === $penalis_ig_heading ) {
	$penalis_ig_heading = __( 'Anambul', 'penalis-theme' );
}

$penalis_ig_desc = trim( (string) penalis_theme_opt( 'instagram_description' ) );
?>
<section class="pn-home-instagram pn-card" aria-label="<?php echo esc_attr( $penalis_ig_heading ); ?>">
	<div class="pn-section-head">
		<h2 class="pn-section-title"><?php echo esc_html( $penalis_ig_heading ); ?></h2>
	</div>

	<?php if ( '' !== $penalis_ig_desc ) : ?>
		<p class="pn-instagram-desc"><?php echo esc_html( $penalis_ig_desc ); ?></p>
	<?php endif; ?>

	<?php
	/* translators: %s: Instagram section heading */
	$instagram_iframe_title = sprintf( __( 'Embed Instagram: %s', 'penalis-theme' ), $penalis_ig_heading );
	?>
	<div class="pn-instagram-frame">
		<iframe
			class="pn-instagram-iframe"
			src="<?php echo esc_url( $penalis_ig_data['embed_url'] ); ?>"
			title="<?php echo esc_attr( $instagram_iframe_title ); ?>"
			loading="lazy"
			scrolling="no"
			referrerpolicy="no-referrer-when-downgrade"
		></iframe>
	</div>
</section>
