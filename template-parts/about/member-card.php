<?php
/**
 * Minimalist About page team member item (Avatar -> Role -> Name -> Division).
 *
 * Expects `$args['member']` from `penalis_theme_get_about_team()`.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$penalis_member = isset( $args['member'] ) && is_array( $args['member'] ) ? $args['member'] : array();
if ( empty( $penalis_member['id'] ) ) {
	return;
}

$penalis_is_featured = ! empty( $penalis_member['is_featured'] );
$penalis_avatar_size = $penalis_is_featured ? 88 : 78;
$penalis_variant     = $penalis_is_featured ? 'featured' : 'member';
?>
<a class="pn-team-member pn-team-member--<?php echo esc_attr( $penalis_variant ); ?>" href="<?php echo esc_url( $penalis_member['author_url'] ); ?>">
	<span class="pn-team-member__avatar">
		<?php
		echo get_avatar(
			(int) $penalis_member['id'],
			$penalis_avatar_size,
			'',
			$penalis_member['display_name'],
			array( 'class' => 'pn-team-member__avatar-img' )
		);
		?>
	</span>

	<span class="pn-team-member__role pn-team-member__role--<?php echo esc_attr( $penalis_variant ); ?>">
		<?php echo esc_html( $penalis_member['role'] ); ?>
	</span>

	<span class="pn-team-member__name"><?php echo esc_html( $penalis_member['display_name'] ); ?></span>

	<?php if ( '' !== $penalis_member['division'] ) : ?>
		<span class="pn-team-member__division"><?php echo esc_html( $penalis_member['division'] ); ?></span>
	<?php endif; ?>
</a>
