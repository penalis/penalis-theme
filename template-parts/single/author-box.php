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
?>
<section class="pn-author-box pn-card" aria-label="<?php echo esc_attr__( 'Tentang Penulis', 'penalis-theme' ); ?>">
	<a class="pn-author-box-avatar" href="<?php echo esc_url( $penalis_author_url ); ?>" tabindex="-1" aria-hidden="true">
		<?php echo get_avatar( $penalis_author_id, 56, '', $penalis_author_name, array( 'class' => 'pn-avatar-img' ) ); ?>
	</a>
	<div class="pn-author-box-body">
		<div class="pn-author-box-kicker"><?php esc_html_e( 'Penulis', 'penalis-theme' ); ?></div>
		<h2 class="pn-author-box-name">
			<a href="<?php echo esc_url( $penalis_author_url ); ?>"><?php echo esc_html( $penalis_author_name ); ?></a>
		</h2>
		<p class="pn-author-box-bio"><?php echo esc_html( $penalis_author_bio ); ?></p>
	</div>
</section>
