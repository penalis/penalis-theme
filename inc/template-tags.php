<?php
/**
 * Template helper tags: SVG logo, icons, Indonesian dates, post views, meta, pagination.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the official Penalis inline SVG wordmark.
 *
 * @param int $width  Intrinsic width attribute.
 * @param int $height Intrinsic height attribute.
 * @return string
 */
function penalis_theme_get_logo_svg( $width = 132, $height = 30 ) {
	return sprintf(
		'<svg xmlns="http://www.w3.org/2000/svg" width="%d" height="%d" viewBox="0 0 218 50" fill="none" role="img" aria-label="Penalis" class="pn-logo-svg"><path fill="#EFB93F" fill-rule="nonzero" d="M61 25c3,0 6,2 6,5l-13 0c1,-3 4,-5 7,-5zm15 14l-10 0c-1,2 -3,3 -5,3 -4,0 -6,-2 -7,-6l23 0c0,-1 0,-2 0,-3 0,-10 -7,-16 -16,-16 -10,0 -16,6 -16,16 0,11 6,17 16,17 8,0 14,-5 15,-11zm28 11l10 0 0 -19c0,-9 -5,-14 -13,-14 -4,0 -7,2 -9,4l0 -4 -10 0 0 33 10 0 0 -18c0,-4 2,-7 6,-7 4,0 6,3 6,7l0 18zm14 -17c0,11 6,17 14,17 5,0 9,-2 10,-5l0 5 10 0 0 -33 -10 0 0 5c-1,-3 -5,-5 -10,-5 -8,0 -14,6 -14,16zm24 0c0,6 -3,8 -7,8 -3,0 -7,-2 -7,-8 0,-5 4,-8 7,-8 4,0 7,3 7,8zm17 17l10 0 0 -43 -10 0 0 43zm16 0l10 0 0 -33 -10 0 0 33zm5 -36c4,0 6,-3 6,-6 0,-3 -2,-5 -6,-5 -3,0 -6,2 -6,5 0,3 3,6 6,6zm38 26c0,-12 -18,-8 -18,-13 0,-2 2,-3 4,-3 3,0 4,2 5,4l9 0c-1,-7 -5,-11 -14,-11 -8,0 -13,4 -13,10 0,12 18,8 18,13 0,2 -2,3 -4,3 -3,0 -5,-2 -5,-4l-10 0c0,6 6,11 15,11 8,0 13,-4 13,-10z"/><polygon fill="#EFB93F" points="0,10 10,10 10,40 20,40 20,50 10,50 0,50 0,40"/><path fill="#EFB93F" d="M10 0l15 0c10,0 19,10 19,20 -1,11 -9,20 -19,20l-5 0 0 -10 5 0c4,-1 9,-5 9,-10 0,-4 -3,-9 -9,-10l-15 0 0 -10z"/></svg>',
		absint( $width ),
		absint( $height )
	);
}

/**
 * Render crisp inline SVG UI icons without icon font bloat.
 *
 * @param string $name Icon identifier.
 * @param int    $size Icon width/height in px.
 * @return string
 */
function penalis_theme_icon( $name, $size = 16 ) {
	$size  = absint( $size );
	$paths = array(
		'search'        => '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.35-4.35"/>',
		'sun'           => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>',
		'moon'          => '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>',
		'menu'          => '<path d="M4 6h16M4 12h16M4 18h16"/>',
		'close'         => '<path d="M18 6 6 18M6 6l12 12"/>',
		'eye'           => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
		'calendar'      => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
		'arrow-up'      => '<path d="m18 15-6-6-6 6"/>',
		'chevron-down'  => '<path d="m6 9 6 6 6-6"/>',
		'chevron-left'  => '<path d="m15 18-6-6 6-6"/>',
		'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
		'play'          => '<polygon points="6 4 20 12 6 20 6 4" fill="currentColor" stroke="none"/>',
		'phone'         => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
		'mail'          => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
		'whatsapp'      => '<path fill="currentColor" stroke="none" fill-rule="evenodd" clip-rule="evenodd" d="M20.463,3.488C18.217,1.24,15.231,0.001,12.05,0C5.495,0,0.16,5.334,0.157,11.892c-0.001,2.096,0.547,4.142,1.588,5.946L0.057,24l6.304-1.654c1.737,0.948,3.693,1.447,5.683,1.448h0.005c6.554,0,11.89-5.335,11.893-11.893C23.944,8.724,22.708,5.735,20.463,3.488zM12.05,21.785h-0.004c-1.774,0-3.513-0.477-5.031-1.378l-0.361-0.214l-3.741,0.981l0.999-3.648l-0.235-0.374c-0.99-1.574-1.512-3.393-1.511-5.26c0.002-5.45,4.437-9.884,9.889-9.884c2.64,0,5.122,1.03,6.988,2.898c1.866,1.869,2.893,4.352,2.892,6.993C21.932,17.351,17.498,21.785,12.05,21.785zM17.472,14.382c-0.297-0.149-1.758-0.868-2.031-0.967c-0.272-0.099-0.47-0.149-0.669,0.148s-0.767,0.967-0.941,1.166c-0.173,0.198-0.347,0.223-0.644,0.074c-0.297-0.149-1.255-0.462-2.39-1.475c-0.883-0.788-1.48-1.761-1.653-2.059s-0.018-0.458,0.13-0.606c0.134-0.133,0.297-0.347,0.446-0.521C9.87,9.97,9.919,9.846,10.019,9.647c0.099-0.198,0.05-0.372-0.025-0.521C9.919,8.978,9.325,7.515,9.078,6.92c-0.241-0.58-0.486-0.501-0.669-0.51C8.236,6.401,8.038,6.4,7.839,6.4c-0.198,0-0.52,0.074-0.792,0.372c-0.272,0.298-1.04,1.017-1.04,2.479c0,1.463,1.065,2.876,1.213,3.074c0.148,0.198,2.095,3.2,5.076,4.487c0.709,0.306,1.263,0.489,1.694,0.626c0.712,0.226,1.36,0.194,1.872,0.118c0.571-0.085,1.758-0.719,2.006-1.413c0.248-0.694,0.248-1.29,0.173-1.413C17.967,14.605,17.769,14.531,17.472,14.382z"/>',
		'instagram'     => '<rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>',
		'paperclip'     => '<path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/>',
		'send'          => '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%2$s</svg>',
		$size,
		$paths[ $name ]
	);
}

/**
 * Format today's date in Indonesian (e.g. "Senin, 7 Desember 2026").
 *
 * @return string
 */
function penalis_theme_current_date_id() {
	$days = array(
		'Sunday'    => 'Minggu',
		'Monday'    => 'Senin',
		'Tuesday'   => 'Selasa',
		'Wednesday' => 'Rabu',
		'Thursday'  => 'Kamis',
		'Friday'    => 'Jumat',
		'Saturday'  => 'Sabtu',
	);

	$months = array(
		1  => 'Januari',
		2  => 'Februari',
		3  => 'Maret',
		4  => 'April',
		5  => 'Mei',
		6  => 'Juni',
		7  => 'Juli',
		8  => 'Agustus',
		9  => 'September',
		10 => 'Oktober',
		11 => 'November',
		12 => 'Desember',
	);

	$en_day    = wp_date( 'l' );
	$day_num   = wp_date( 'j' );
	$month_num = (int) wp_date( 'n' );
	$year      = wp_date( 'Y' );

	$id_day   = isset( $days[ $en_day ] ) ? $days[ $en_day ] : $en_day;
	$id_month = isset( $months[ $month_num ] ) ? $months[ $month_num ] : wp_date( 'F' );

	return sprintf( '%s, %s %s %s', $id_day, $day_num, $id_month, $year );
}

/**
 * Get post view count from Penalis_Views (with fallback to pvc_get_post_views).
 *
 * @param int|null $post_id Optional post ID.
 * @return int
 */
function penalis_theme_get_post_views( $post_id = null ) {
	$post_id = $post_id ? absint( $post_id ) : (int) get_the_ID();
	if ( ! $post_id ) {
		return 0;
	}

	if ( class_exists( 'Penalis_Views' ) && method_exists( 'Penalis_Views', 'get_views' ) ) {
		return max( 0, (int) Penalis_Views::get_views( $post_id ) );
	}

	if ( function_exists( 'pvc_get_post_views' ) ) {
		return max( 0, (int) pvc_get_post_views( $post_id ) );
	}

	return 0;
}

/**
 * Return primary category object for a post (preferring Rank Math primary term when available).
 *
 * @param int|null $post_id Optional post ID.
 * @return WP_Term|null
 */
function penalis_theme_get_primary_category( $post_id = null ) {
	$post_id = $post_id ? absint( $post_id ) : (int) get_the_ID();
	if ( ! $post_id ) {
		return null;
	}

	$primary_id = (int) get_post_meta( $post_id, 'rank_math_primary_category', true );
	if ( $primary_id > 0 ) {
		$term = get_term( $primary_id, 'category' );
		if ( $term instanceof WP_Term && ! is_wp_error( $term ) ) {
			return $term;
		}
	}

	$categories = get_the_category( $post_id );
	if ( ! empty( $categories ) && $categories[0] instanceof WP_Term ) {
		return $categories[0];
	}

	return null;
}

/**
 * Output category pills for a post.
 *
 * @param bool     $first_only Whether to output only the primary/first category pill.
 * @param int|null $post_id    Optional post ID.
 * @return void
 */
function penalis_theme_category_pills( $first_only = true, $post_id = null ) {
	$post_id = $post_id ? absint( $post_id ) : (int) get_the_ID();
	$cats    = get_the_category( $post_id );

	if ( empty( $cats ) ) {
		return;
	}

	if ( true === $first_only ) {
		$primary = penalis_theme_get_primary_category( $post_id );
		if ( $primary ) {
			$cats = array( $primary );
		} else {
			$cats = array_slice( $cats, 0, 1 );
		}
	}

	echo '<div class="pn-cat-pills">';
	foreach ( $cats as $cat ) {
		printf(
			'<a class="pn-cat-pill" href="%1$s">%2$s</a>',
			esc_url( get_category_link( $cat->term_id ) ),
			esc_html( $cat->name )
		);
	}
	echo '</div>';
}

/**
 * Output consistent post metadata row (author, optional avatar, date, views).
 *
 * @param array $args Display toggles.
 * @return void
 */
function penalis_theme_post_meta( array $args = array() ) {
	$defaults = array(
		'avatar'    => false,
		'author'    => true,
		'date'      => true,
		'views'     => true,
		'first_cat' => false,
		'class'     => '',
	);
	$opts     = wp_parse_args( $args, $defaults );
	$post_id  = (int) get_the_ID();
	$items    = array();

	if ( $opts['first_cat'] ) {
		$cat = penalis_theme_get_primary_category( $post_id );
		if ( $cat ) {
			$items[] = sprintf(
				'<span class="pn-meta-item pn-meta-cat"><a href="%1$s">%2$s</a></span>',
				esc_url( get_category_link( $cat->term_id ) ),
				esc_html( $cat->name )
			);
		}
	}

	if ( $opts['author'] ) {
		$author_id   = (int) get_the_author_meta( 'ID' );
		$author_name = get_the_author();
		$author_url  = get_author_posts_url( $author_id );
		$avatar_html = $opts['avatar'] ? get_avatar( $author_id, 28, '', $author_name, array( 'class' => 'pn-meta-avatar' ) ) : '';
		$items[]     = sprintf(
			'<span class="pn-meta-item pn-meta-author">%1$s<a href="%2$s">%3$s</a></span>',
			$avatar_html,
			esc_url( $author_url ),
			esc_html( $author_name )
		);
	}

	if ( $opts['date'] ) {
		$items[] = sprintf(
			'<span class="pn-meta-item pn-meta-date"><time datetime="%1$s">%2$s</time></span>',
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() )
		);
	}

	if ( $opts['views'] ) {
		$views   = penalis_theme_get_post_views( $post_id );
		$items[] = sprintf(
			'<span class="pn-meta-item pn-meta-views">%s</span>',
			esc_html(
				sprintf(
					/* translators: %s: formatted view count */
					__( '%s Views', 'penalis-theme' ),
					number_format_i18n( $views )
				)
			)
		);
	}

	if ( empty( $items ) ) {
		return;
	}

	$classes = trim( 'pn-post-meta ' . $opts['class'] );
	echo '<div class="' . esc_attr( $classes ) . '">' . implode( '<span class="pn-meta-sep" aria-hidden="true">&bull;</span>', $items ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Return poetry-safe trimmed excerpt preserving spaces across line breaks/blocks.
 *
 * @param int      $words   Word limit.
 * @param int|null $post_id Optional post ID.
 * @return string
 */
function penalis_theme_excerpt( $words = 24, $post_id = null ) {
	$post = get_post( $post_id );
	if ( ! $post instanceof WP_Post ) {
		return '';
	}

	$raw = has_excerpt( $post ) ? $post->post_excerpt : $post->post_content;
	$raw = strip_shortcodes( $raw );
	$raw = preg_replace( '/<br\s*\/?>/i', ' ', $raw );
	$raw = preg_replace( '/<\/(p|div|li|h[1-6]|blockquote)>/i', ' ', $raw );
	$raw = wp_strip_all_tags( $raw );
	$raw = html_entity_decode( $raw, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$raw = trim( preg_replace( '/\s+/u', ' ', $raw ) );

	return wp_trim_words( $raw, absint( $words ), '…' );
}

/**
 * Render post thumbnail or subtle editorial placeholder when missing.
 *
 * @param string $size        Registered image size.
 * @param string $extra_class Extra img classes.
 * @return void
 */
function penalis_theme_post_thumb( $size = 'penalis-card', $extra_class = '' ) {
	if ( has_post_thumbnail() ) {
		the_post_thumbnail(
			$size,
			array(
				'class'    => trim( 'pn-thumb-img ' . $extra_class ),
				'loading'  => 'lazy',
				'decoding' => 'async',
			)
		);
	} else {
		echo '<span class="pn-thumb-placeholder" aria-hidden="true">P</span>';
	}
}

/**
 * Alias for card templates expecting penalis_theme_card_thumbnail().
 *
 * @param string $size Registered image size.
 * @return void
 */
function penalis_theme_card_thumbnail( $size = 'penalis-card' ) {
	penalis_theme_post_thumb( $size );
}

/**
 * Alias for card templates expecting penalis_theme_clean_excerpt().
 *
 * @param int $words Word limit.
 * @return string
 */
function penalis_theme_clean_excerpt( $words = 24 ) {
	return penalis_theme_excerpt( $words );
}

/**
 * Render clean numeric pagination for either the main query or a custom WP_Query.
 *
 * @param WP_Query|null $query Optional custom query.
 * @return void
 */
function penalis_theme_pagination( $query = null ) {
	if ( ! $query instanceof WP_Query ) {
		global $wp_query;
		$query = $wp_query;
	}

	$total_pages = (int) $query->max_num_pages;
	if ( $total_pages <= 1 ) {
		return;
	}

	$current = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

	$links = paginate_links(
		array(
			'current'   => $current,
			'total'     => $total_pages,
			'mid_size'  => 1,
			'end_size'  => 1,
			'prev_text' => penalis_theme_icon( 'chevron-left', 16 ) . '<span class="screen-reader-text">' . esc_html__( 'Sebelumnya', 'penalis-theme' ) . '</span>',
			'next_text' => penalis_theme_icon( 'chevron-right', 16 ) . '<span class="screen-reader-text">' . esc_html__( 'Berikutnya', 'penalis-theme' ) . '</span>',
			'type'      => 'list',
		)
	);

	if ( $links ) {
		echo '<nav class="pn-pagination" aria-label="' . esc_attr__( 'Navigasi halaman', 'penalis-theme' ) . '">' . $links . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- paginate_links() with static SVG chevron icons.
	}
}
