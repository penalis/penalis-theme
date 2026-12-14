<?php
/**
 * Template Name: Kontak Kami
 * Template Post Type: page
 *
 * Native Penalis Theme Contact page: 2-column desktop layout (left: Gutenberg intro +
 * direct WhatsApp/Instagram/Email cards; right: AJAX email form with attachments).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$penalis_phone           = trim( (string) penalis_theme_opt( 'footer_phone' ) );
$penalis_phone_href      = preg_replace( '/[^0-9]/', '', $penalis_phone );
$penalis_instagram       = ltrim( trim( (string) penalis_theme_opt( 'footer_instagram' ) ), '@' );
$penalis_editorial_email = sanitize_email( (string) penalis_theme_opt( 'editorial_email' ) );
$penalis_admin_email     = sanitize_email( (string) penalis_theme_opt( 'footer_email' ) );
$penalis_cfg             = penalis_theme_contact_config();
$penalis_accept          = '.' . implode( ',.', (array) $penalis_cfg['allowed_exts'] );
?>
<main id="primary" class="pn-main pn-contact-page" role="main">
	<div class="pn-container pn-contact-container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<div class="pn-contact-grid">
				<aside class="pn-contact-info pn-card" aria-label="<?php esc_attr_e( 'Informasi Kontak Penalis', 'penalis-theme' ); ?>">
					<header class="pn-contact-info__head">
						<h1 class="pn-contact-info__title"><?php the_title(); ?></h1>
					</header>

					<div class="pn-article-prose pn-contact-intro entry-content">
						<?php the_content(); ?>
					</div>

					<div class="pn-contact-channels">
						<?php if ( '' !== $penalis_phone && '' !== $penalis_phone_href ) : ?>
							<a
								class="pn-contact-channel"
								href="<?php echo esc_url( 'https://wa.me/' . $penalis_phone_href ); ?>"
								target="_blank"
								rel="noopener noreferrer"
							>
								<span class="pn-contact-channel__icon pn-contact-channel__icon--wa">
									<?php echo penalis_theme_icon( 'whatsapp', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
								<span class="pn-contact-channel__body">
									<span class="pn-contact-channel__label"><?php esc_html_e( 'WhatsApp', 'penalis-theme' ); ?></span>
									<span class="pn-contact-channel__value"><?php echo esc_html( $penalis_phone ); ?></span>
								</span>
							</a>
						<?php endif; ?>

						<?php if ( '' !== $penalis_instagram ) : ?>
							<a
								class="pn-contact-channel"
								href="<?php echo esc_url( 'https://www.instagram.com/' . rawurlencode( $penalis_instagram ) . '/' ); ?>"
								target="_blank"
								rel="noopener noreferrer"
							>
								<span class="pn-contact-channel__icon pn-contact-channel__icon--ig">
									<?php echo penalis_theme_icon( 'instagram', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
								<span class="pn-contact-channel__body">
									<span class="pn-contact-channel__label"><?php esc_html_e( 'Instagram', 'penalis-theme' ); ?></span>
									<span class="pn-contact-channel__value">@<?php echo esc_html( $penalis_instagram ); ?></span>
								</span>
							</a>
						<?php endif; ?>

						<?php if ( '' !== $penalis_editorial_email ) : ?>
							<a
								class="pn-contact-channel"
								href="<?php echo esc_url( 'mailto:' . $penalis_editorial_email ); ?>"
							>
								<span class="pn-contact-channel__icon pn-contact-channel__icon--mail">
									<?php echo penalis_theme_icon( 'mail', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
								<span class="pn-contact-channel__body">
									<span class="pn-contact-channel__label"><?php esc_html_e( 'Email Redaksi', 'penalis-theme' ); ?></span>
									<span class="pn-contact-channel__value"><?php echo esc_html( $penalis_editorial_email ); ?></span>
								</span>
							</a>
						<?php endif; ?>

						<?php if ( '' !== $penalis_admin_email ) : ?>
							<a
								class="pn-contact-channel"
								href="<?php echo esc_url( 'mailto:' . $penalis_admin_email ); ?>"
							>
								<span class="pn-contact-channel__icon pn-contact-channel__icon--mail">
									<?php echo penalis_theme_icon( 'mail', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
								<span class="pn-contact-channel__body">
									<span class="pn-contact-channel__label"><?php esc_html_e( 'Email Admin', 'penalis-theme' ); ?></span>
									<span class="pn-contact-channel__value"><?php echo esc_html( $penalis_admin_email ); ?></span>
								</span>
							</a>
						<?php endif; ?>
					</div>
				</aside>

				<section class="pn-contact-form-card pn-card" aria-labelledby="pn-contact-form-heading">
					<header class="pn-contact-form-card__head">
						<h2 id="pn-contact-form-heading" class="pn-section-title">
							<?php esc_html_e( 'Kirim Email Langsung', 'penalis-theme' ); ?>
						</h2>
						<p class="pn-contact-form-card__sub">
							<?php esc_html_e( 'Kamu juga dapat mengisi formulir di bawah ini untuk mengirim email langsung ke tim Penalis.', 'penalis-theme' ); ?>
						</p>
					</header>

					<form
						id="pn-contact-form"
						class="pn-contact-form"
						method="post"
						enctype="multipart/form-data"
						novalidate
					>
						<input type="hidden" name="action" value="penalis_contact_submit" />
						<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'penalis_contact_submit' ) ); ?>" />
						<input type="hidden" name="ts_token" value="<?php echo esc_attr( penalis_theme_contact_timestamp_token() ); ?>" />

						<div class="pn-contact-hp" aria-hidden="true">
							<label for="pn-contact-website">Website</label>
							<input id="pn-contact-website" name="website_url" type="text" tabindex="-1" autocomplete="off" value="" />
						</div>

						<div class="pn-contact-row pn-contact-row--2">
							<div class="pn-field">
								<label class="pn-field__label" for="pn-contact-nama">
									<?php esc_html_e( 'Nama', 'penalis-theme' ); ?> <span class="pn-field__req" aria-hidden="true">*</span>
								</label>
								<input
									id="pn-contact-nama"
									class="pn-field__input"
									name="nama"
									type="text"
									placeholder="<?php esc_attr_e( 'Nama lengkap kamu', 'penalis-theme' ); ?>"
									maxlength="120"
									autocomplete="name"
									required
								/>
							</div>

							<div class="pn-field">
								<label class="pn-field__label" for="pn-contact-email">
									<?php esc_html_e( 'Email', 'penalis-theme' ); ?> <span class="pn-field__req" aria-hidden="true">*</span>
								</label>
								<input
									id="pn-contact-email"
									class="pn-field__input"
									name="email"
									type="email"
									placeholder="<?php esc_attr_e( 'nama@email.com', 'penalis-theme' ); ?>"
									maxlength="150"
									autocomplete="email"
									required
								/>
							</div>
						</div>

						<div class="pn-field">
							<label class="pn-field__label" for="pn-contact-subject">
								<?php esc_html_e( 'Subject', 'penalis-theme' ); ?> <span class="pn-field__req" aria-hidden="true">*</span>
							</label>
							<input
								id="pn-contact-subject"
								class="pn-field__input"
								name="subject"
								type="text"
								placeholder="<?php esc_attr_e( 'Contoh: Penawaran kerja sama / Kritik & saran', 'penalis-theme' ); ?>"
								maxlength="180"
								required
							/>
						</div>

						<div class="pn-field">
							<label class="pn-field__label" for="pn-contact-pesan">
								<?php esc_html_e( 'Pesan', 'penalis-theme' ); ?> <span class="pn-field__req" aria-hidden="true">*</span>
							</label>
							<textarea
								id="pn-contact-pesan"
								class="pn-field__input pn-field__textarea"
								name="pesan"
								rows="6"
								placeholder="<?php esc_attr_e( 'Tulis pesan kamu di sini...', 'penalis-theme' ); ?>"
								maxlength="5000"
								required
							></textarea>
						</div>

						<div class="pn-field">
							<label class="pn-field__label" for="pn-contact-files">
								<?php esc_html_e( 'Lampiran Email', 'penalis-theme' ); ?>
								<span class="pn-field__opt"><?php esc_html_e( '(opsional)', 'penalis-theme' ); ?></span>
							</label>

							<div class="pn-dropzone" id="pn-contact-dropzone">
								<input
									id="pn-contact-files"
									class="pn-dropzone__input"
									name="attachments[]"
									type="file"
									multiple
									accept="<?php echo esc_attr( $penalis_accept ); ?>"
								/>
								<label class="pn-dropzone__trigger" for="pn-contact-files">
									<span class="pn-dropzone__icon">
										<?php echo penalis_theme_icon( 'paperclip', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</span>
									<span class="pn-dropzone__text">
										<strong><?php esc_html_e( 'Pilih file', 'penalis-theme' ); ?></strong>
										<?php esc_html_e( 'atau seret ke sini', 'penalis-theme' ); ?>
									</span>
								</label>
								<p class="pn-dropzone__hint">
									<?php esc_html_e( 'Maks. 3 file, maks. 5 MB/file (total 10 MB). Format: PDF, DOC/DOCX, JPG, PNG, WEBP, TXT, ZIP.', 'penalis-theme' ); ?>
								</p>
								<ul class="pn-file-list" id="pn-contact-file-list" hidden></ul>
							</div>
						</div>

						<?php
						if ( penalis_theme_contact_turnstile_enabled() ) {
							cfturnstile_field_show( '', '', 'penalis-contact', '-penalis-contact' );
						}
						?>

						<div id="pn-contact-status" class="pn-contact-status" role="status" aria-live="polite" hidden></div>

						<div class="pn-contact-actions">
							<button type="submit" id="pn-contact-submit" class="pn-btn-primary pn-contact-submit">
								<?php echo penalis_theme_icon( 'send', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span class="pn-contact-submit__label"><?php esc_html_e( 'Kirim Email', 'penalis-theme' ); ?></span>
							</button>
						</div>
					</form>
				</section>
			</div>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
