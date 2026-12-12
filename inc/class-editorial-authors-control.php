<?php
/**
 * Customizer checkbox group for the editorial accounts.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Save all checked accounts in a single theme mod.
 */
class Penalis_Theme_Editorial_Authors_Control extends WP_Customize_Control {
	/** Enqueue the checkbox binding in the Customizer controls frame. */
	public function enqueue() {
		$script = 'assets/js/editorial-authors-control.js';
		wp_enqueue_script( 'penalis-editorial-authors-control', PENALIS_THEME_URI . $script, array( 'customize-controls' ), penalis_theme_asset_version( $script ), true );
	}

	/** Output the account choices and the current selection. */
	protected function render_content() {
		$selected_ids   = (array) $this->value();
		$description_id = $this->id . '-description';
		?>
		<fieldset aria-describedby="<?php echo esc_attr( $description_id ); ?>">
			<legend class="customize-control-title"><?php echo esc_html( $this->label ); ?></legend>
			<p id="<?php echo esc_attr( $description_id ); ?>" class="description customize-control-description"><?php echo esc_html( $this->description ); ?></p>
			<?php if ( empty( $this->choices ) ) : ?>
				<p><?php esc_html_e( 'Belum ada akun dengan role Author.', 'penalis-theme' ); ?></p>
			<?php endif; ?>
			<?php foreach ( $this->choices as $author_id => $label ) : ?>
				<div>
					<label>
						<input type="checkbox" value="<?php echo esc_attr( $author_id ); ?>" <?php checked( in_array( (int) $author_id, $selected_ids, true ) ); ?>>
						<?php echo esc_html( $label ); ?>
					</label>
				</div>
			<?php endforeach; ?>
		</fieldset>
		<?php
	}
}
