<?php
/**
 * Single post author bio box (shown when the author has filled in a biography).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$penalis_author_id  = (int) get_the_author_meta( 'ID' );
$penalis_author_bio = trim( (string) get_the_author_meta( 'description', $penalis_author_id ) );

if ( ! $penalis_author_id || '' === $penalis_author_bio ) {
	return;
}

$penalis_author_name = get_the_author_meta( 'display_name', $penalis_author_id );
$penalis_author_url  = get_author_posts_url( $penalis_author_id );
$penalis_is_verified = class_exists( 'Penalis_Authors' )
	&& method_exists( 'Penalis_Authors', 'is_user_verified' )
	&& method_exists( 'Penalis_Authors', 'verified_badge_html' )
	&& Penalis_Authors::is_user_verified( $penalis_author_id );
$penalis_is_senator  = class_exists( 'Penalis_Authors' )
	&& method_exists( 'Penalis_Authors', 'is_user_senator' )
	&& method_exists( 'Penalis_Authors', 'senator_badge_html' )
	&& Penalis_Authors::is_user_senator( $penalis_author_id );
?>
<section class="pn-author-box pn-card" aria-label="<?php echo esc_attr__( 'Tentang Penulis', 'penalis-theme' ); ?>">
	<div class="pn-author-box-head">
		<a class="pn-author-box-avatar" href="<?php echo esc_url( $penalis_author_url ); ?>" tabindex="-1" aria-hidden="true">
			<?php echo get_avatar( $penalis_author_id, 54, '', $penalis_author_name, array( 'class' => 'pn-avatar-img' ) ); ?>
		</a>
		<div class="pn-author-box-identity">
			<div class="pn-author-box-kicker"><?php esc_html_e( 'Ditulis oleh', 'penalis-theme' ); ?></div>
			<h2 class="pn-author-box-name">
				<a href="<?php echo esc_url( $penalis_author_url ); ?>"><?php echo esc_html( $penalis_author_name ); ?></a>
				<?php
				if ( $penalis_is_verified ) {
					echo Penalis_Authors::verified_badge_html( '0.34em' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG helper from Penalis_Authors.
				}
				if ( $penalis_is_senator ) {
					echo Penalis_Authors::senator_badge_html( $penalis_is_verified ? '0.18em' : '0.34em' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG helper from Penalis_Authors.
				}
				?>
			</h2>
		</div>
	</div>
	<p class="pn-author-box-bio"><?php echo esc_html( $penalis_author_bio ); ?></p>
</section>
