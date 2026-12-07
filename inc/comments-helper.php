<?php
/**
 * Comment form customization and callback (Indonesian UI, no Website field).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Remove Website/URL field from default comment form fields.
 *
 * @param array $fields Default fields.
 * @return array
 */
function penalis_theme_remove_comment_url_field( $fields ) {
	unset( $fields['url'] );

	if ( isset( $fields['cookies'] ) ) {
		$commenter = wp_get_current_commenter();
		$consent   = empty( $commenter['comment_author_email'] ) ? '' : ' checked="checked"';

		$fields['cookies'] = sprintf(
			'<p class="comment-form-cookies-consent"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"%1$s /><label for="wp-comment-cookies-consent">%2$s</label></p>',
			$consent,
			esc_html__( 'Simpan nama dan email saya di browser ini untuk komentar berikutnya.', 'penalis-theme' )
		);
	}

	return $fields;
}
add_filter( 'comment_form_default_fields', 'penalis_theme_remove_comment_url_field' );
add_filter( 'comment_form_fields', 'penalis_theme_remove_comment_url_field', 20 );

/**
 * Custom callback for rendering individual comments.
 *
 * @param WP_Comment $comment Comment object.
 * @param array      $args    Display arguments.
 * @param int        $depth   Nesting depth.
 * @return void
 */
function penalis_theme_comment_callback( $comment, $args, $depth ) {
	$tag = ( 'div' === $args['style'] ) ? 'div' : 'li';
	?>
	<<?php echo esc_attr( $tag ); ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( 'pn-comment-item', $comment ); ?>>
		<article id="div-comment-<?php comment_ID(); ?>" class="pn-comment-body">
			<div class="pn-comment-avatar">
				<?php echo get_avatar( $comment, 42, '', '', array( 'class' => 'pn-avatar-img' ) ); ?>
			</div>
			<div class="pn-comment-main">
				<header class="pn-comment-meta">
					<span class="pn-comment-author"><?php echo get_comment_author_link( $comment ); ?></span>
					<a class="pn-comment-date" href="<?php echo esc_url( get_comment_link( $comment, $args ) ); ?>">
						<time datetime="<?php echo esc_attr( get_comment_time( DATE_W3C ) ); ?>">
							<?php
							printf(
								/* translators: 1: date, 2: time */
								esc_html__( '%1$s pukul %2$s', 'penalis-theme' ),
								esc_html( get_comment_date( '', $comment ) ),
								esc_html( get_comment_time() )
							);
							?>
						</time>
					</a>
				</header>

				<?php if ( '0' === (string) $comment->comment_approved ) : ?>
					<p class="pn-comment-awaiting">
						<?php esc_html_e( 'Komentarmu sedang menunggu moderasi.', 'penalis-theme' ); ?>
					</p>
				<?php endif; ?>

				<div class="pn-comment-content">
					<?php comment_text(); ?>
				</div>

				<div class="pn-comment-actions">
					<?php
					comment_reply_link(
						array_merge(
							$args,
							array(
								'reply_text' => esc_html__( 'Balas', 'penalis-theme' ),
								'depth'      => $depth,
								'max_depth'  => $args['max_depth'],
							)
						)
					);
					edit_comment_link( esc_html__( 'Edit', 'penalis-theme' ), ' · ', '' );
					?>
				</div>
			</div>
		</article>
	<?php
}
