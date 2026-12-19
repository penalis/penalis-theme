<?php
/**
 * Comments template (Bahasa Indonesia UI, without Website field).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() || ( ! have_comments() && ! comments_open() ) ) {
	return;
}
?>
<section id="comments" class="pn-comments pn-card" aria-label="<?php echo esc_attr__( 'Komentar', 'penalis-theme' ); ?>">
	<?php if ( have_comments() ) : ?>
		<h2 class="pn-comments-title">
			<?php
			$penalis_comment_count = (int) get_comments_number();
			printf(
				/* translators: %s: comment count */
				esc_html__( '%s Komentar', 'penalis-theme' ),
				esc_html( number_format_i18n( $penalis_comment_count ) )
			);
			?>
		</h2>

		<ol class="pn-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 42,
					'callback'    => 'penalis_theme_comment_callback',
				)
			);
			?>
		</ol>

		<?php
		the_comments_navigation(
			array(
				'prev_text' => '&larr; ' . esc_html__( 'Komentar lama', 'penalis-theme' ),
				'next_text' => esc_html__( 'Komentar baru', 'penalis-theme' ) . ' &rarr;',
			)
		);
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="pn-no-comments"><?php esc_html_e( 'Komentar ditutup.', 'penalis-theme' ); ?></p>
	<?php endif; ?>

	<?php
	$penalis_commenter = wp_get_current_commenter();
	$penalis_req       = (bool) get_option( 'require_name_email' );
	$penalis_html_req  = $penalis_req ? ' required="required"' : '';

	$penalis_fields = array(
		'author' => sprintf(
			'<p class="comment-form-author"><label for="author" class="screen-reader-text">%2$s</label><input id="author" name="author" type="text" value="%1$s" placeholder="%2$s" size="30" maxlength="245"%3$s /></p>',
			esc_attr( $penalis_commenter['comment_author'] ),
			esc_attr__( 'Nama Kamu', 'penalis-theme' ),
			$penalis_html_req
		),
		'email'  => sprintf(
			'<p class="comment-form-email"><label for="email" class="screen-reader-text">%2$s</label><input id="email" name="email" type="email" value="%1$s" placeholder="%2$s" size="30" maxlength="100" aria-describedby="email-notes"%3$s /></p>',
			esc_attr( $penalis_commenter['comment_author_email'] ),
			esc_attr__( 'Email Kamu', 'penalis-theme' ),
			$penalis_html_req
		),
	);

	if ( has_action( 'set_comment_cookies', 'wp_set_comment_cookies' ) && get_option( 'show_comments_cookies_opt_in' ) ) {
		$penalis_consent           = empty( $penalis_commenter['comment_author_email'] ) ? '' : ' checked="checked"';
		$penalis_fields['cookies'] = sprintf(
			'<p class="comment-form-cookies-consent"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"%1$s /><label for="wp-comment-cookies-consent">%2$s</label></p>',
			$penalis_consent,
			esc_html__( 'Simpan nama dan email saya di browser ini untuk komentar berikutnya.', 'penalis-theme' )
		);
	}

	$penalis_current_user  = wp_get_current_user();
	$penalis_user_identity = $penalis_current_user->exists() ? $penalis_current_user->display_name : '';
	$penalis_permalink     = get_permalink();
	$penalis_redirect_url  = $penalis_permalink ? $penalis_permalink : '';
	$penalis_logout_url    = wp_logout_url( $penalis_redirect_url );
	$penalis_login_url     = ( class_exists( 'Penalis_Dashboard' ) && method_exists( 'Penalis_Dashboard', 'dashboard_url' ) )
		? Penalis_Dashboard::dashboard_url()
		: wp_login_url( $penalis_redirect_url );

	comment_form(
		array(
			'title_reply_before'   => '<h3 id="reply-title" class="pn-comment-reply-title">',
			'title_reply_after'    => '</h3>',
			'title_reply'          => esc_html__( 'Berikan Komentar', 'penalis-theme' ),
			/* translators: %s: comment author display name */
			'title_reply_to'       => esc_html__( 'Balas komentar %s', 'penalis-theme' ),
			'cancel_reply_link'    => esc_html__( 'Batalkan balasan', 'penalis-theme' ),
			'must_log_in'          => '<p class="must-log-in">' . sprintf(
				wp_kses(
					/* translators: %s: login URL */
					__( 'Kamu harus <a href="%s">masuk</a> untuk memberikan komentar.', 'penalis-theme' ),
					array( 'a' => array( 'href' => array() ) )
				),
				esc_url( $penalis_login_url )
			) . '</p>',
			'logged_in_as'         => sprintf(
				'<p class="logged-in-as">%1$s <strong>%2$s</strong> &middot; <a href="%3$s">%4$s</a></p>',
				esc_html__( 'Berkomentar sebagai', 'penalis-theme' ),
				esc_html( $penalis_user_identity ),
				esc_url( $penalis_logout_url ),
				esc_html__( 'Logout', 'penalis-theme' )
			),
			'comment_notes_before' => '<p class="comment-notes">' . esc_html__( 'Alamat email tidak akan dipublikasikan.', 'penalis-theme' ) . '</p>',
			'label_submit'         => esc_html__( 'Kirim Komentar', 'penalis-theme' ),
			'class_submit'         => 'pn-btn-primary',
			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Core WordPress filter.
			'fields'               => apply_filters( 'comment_form_default_fields', $penalis_fields ),
			'comment_field'        => sprintf(
				'<p class="comment-form-comment"><label for="comment" class="screen-reader-text">%1$s</label><textarea id="comment" name="comment" placeholder="%1$s" cols="45" rows="6" maxlength="65525" required="required"></textarea></p>',
				esc_attr__( 'Tulis Komentar Kamu', 'penalis-theme' )
			),
		)
	);
	?>
</section>
