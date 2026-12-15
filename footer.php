<?php
/**
 * Site footer shell (3-column editorial cards + bottom copyright & legal menu + scroll-to-top).
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$about_text   = (string) penalis_theme_opt( 'footer_about' );
$phone        = trim( (string) penalis_theme_opt( 'footer_phone' ) );
$phone_digits = preg_replace( '/[^0-9]/', '', $phone );
$instagram    = ltrim( trim( (string) penalis_theme_opt( 'footer_instagram' ) ), '@' );
$email        = sanitize_email( (string) penalis_theme_opt( 'footer_email' ) );
$copyright    = str_replace( '{year}', wp_date( 'Y' ), (string) penalis_theme_opt( 'footer_copyright' ) );
$subcopy      = trim( (string) penalis_theme_opt( 'footer_subcopy' ) );
?>
	</div><!-- #content -->

	<?php if ( ! penalis_theme_do_elementor_location( 'footer' ) ) : ?>
		<footer id="colophon" class="pn-footer" role="contentinfo">
			<div class="pn-container">
				<div class="pn-footer-grid">
					<section class="pn-footer-card pn-footer-about pn-card">
						<a class="pn-footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
							<?php echo penalis_theme_get_logo_svg( 176, 40 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
						<?php if ( '' !== $about_text ) : ?>
							<p class="pn-footer-desc"><?php echo esc_html( $about_text ); ?></p>
						<?php endif; ?>
						<ul class="pn-footer-contact">
							<?php if ( '' !== $phone && '' !== $phone_digits ) : ?>
								<li>
									<?php echo penalis_theme_icon( 'whatsapp', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<a href="<?php echo esc_url( 'https://wa.me/' . $phone_digits ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $phone ); ?></a>
								</li>
							<?php endif; ?>
							<?php if ( '' !== $instagram ) : ?>
								<li>
									<?php echo penalis_theme_icon( 'instagram', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<a href="<?php echo esc_url( 'https://www.instagram.com/' . rawurlencode( $instagram ) . '/' ); ?>" target="_blank" rel="noopener noreferrer">@<?php echo esc_html( $instagram ); ?></a>
								</li>
							<?php endif; ?>
							<?php if ( '' !== $email ) : ?>
								<li>
									<?php echo penalis_theme_icon( 'mail', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a>
								</li>
							<?php endif; ?>
						</ul>
					</section>

					<section class="pn-footer-card pn-footer-search pn-card">
						<h2 class="pn-footer-heading"><?php esc_html_e( 'Temukan Tulisan Menarik', 'penalis-theme' ); ?></h2>
						<?php get_search_form(); ?>
					</section>

					<section class="pn-footer-card pn-footer-links pn-card">
						<h2 class="pn-footer-heading"><?php esc_html_e( 'Tautan', 'penalis-theme' ); ?></h2>
						<?php
						$footer_menu_args = array(
							'container'   => false,
							'menu_class'  => 'pn-footer-menu-list',
							'depth'       => 1,
							'fallback_cb' => false,
						);

						if ( has_nav_menu( 'footer_menu' ) ) {
							$footer_menu_args['theme_location'] = 'footer_menu';
						} else {
							$footer_menu_args['menu'] = 'menu-page';
						}
						wp_nav_menu( $footer_menu_args );
						?>
					</section>
				</div>

				<div class="pn-footer-bottom">
					<p class="pn-footer-copy">
						<?php echo esc_html( $copyright ); ?>
						<?php if ( '' !== $subcopy ) : ?>
							<br><?php echo esc_html( $subcopy ); ?>
						<?php endif; ?>
					</p>
					<?php
					if ( has_nav_menu( 'footer_legal_menu' ) ) {
						wp_nav_menu(
							array(
								'theme_location'       => 'footer_legal_menu',
								'container'            => 'nav',
								'container_class'      => 'pn-footer-legal',
								'container_aria_label' => __( 'Tautan Legal', 'penalis-theme' ),
								'menu_class'           => 'pn-footer-legal-list',
								'depth'                => 1,
								'fallback_cb'          => false,
							)
						);
					}
					?>
				</div>
			</div>
		</footer>
	<?php endif; ?>

	<button
		type="button"
		id="pn-scroll-top"
		class="pn-scroll-top"
		aria-label="<?php esc_attr_e( 'Kembali ke atas', 'penalis-theme' ); ?>"
		hidden
	>
		<?php echo penalis_theme_icon( 'arrow-up', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</button>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
