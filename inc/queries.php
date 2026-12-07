<?php
/**
 * Reusable WP_Query builders for Penalis Theme.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve current page number safely for both archive and static front-page pagination.
 *
 * @return int
 */
function penalis_theme_current_paged() {
	$paged = (int) get_query_var( 'paged' );
	if ( $paged < 1 ) {
		$paged = (int) get_query_var( 'page' );
	}

	return max( 1, $paged );
}

/**
 * Fetch top popular posts for the Homepage strip (4 posts ordered by Penalis_Views).
 *
 * @param int $count Number of posts.
 * @return WP_Query
 */
function penalis_theme_query_popular_strip( $count = 4 ) {
	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => absint( $count ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);

	if ( class_exists( 'Penalis_Views' ) || function_exists( 'pvc_get_post_views' ) ) {
		$args['orderby'] = 'post_views';
		$args['order']   = 'DESC';
	} else {
		$args['orderby'] = 'date';
		$args['order']   = 'DESC';
	}

	return new WP_Query( $args );
}

/**
 * Fetch 6 rotating hero posts from the Sastra category for the Homepage 3x2 grid.
 *
 * Uses a short transient of shuffled IDs to avoid expensive SQL ORDER BY RAND()
 * on every uncached hit while keeping fresh editorial rotation.
 *
 * @param int   $count       Number of hero cards.
 * @param int[] $exclude_ids Post IDs already displayed above.
 * @return WP_Query
 */
function penalis_theme_query_sastra_hero( $count = 6, $exclude_ids = array() ) {
	$count       = absint( $count );
	$exclude_ids = array_values( array_filter( array_map( 'absint', (array) $exclude_ids ) ) );
	$cache_key   = 'pn_sastra_hero_ids_v1';
	$pool_ids    = get_transient( $cache_key );

	if ( ! is_array( $pool_ids ) || empty( $pool_ids ) ) {
		$pool_ids = get_posts(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'category_name'       => 'sastra',
				'posts_per_page'      => 36,
				'orderby'             => 'rand',
				'fields'              => 'ids',
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
		if ( is_array( $pool_ids ) && ! empty( $pool_ids ) ) {
			set_transient( $cache_key, $pool_ids, 10 * MINUTE_IN_SECONDS );
		}
	}

	$picked = array_values( array_diff( (array) $pool_ids, $exclude_ids ) );
	$picked = array_slice( $picked, 0, $count );

	if ( ! empty( $picked ) ) {
		return new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'post__in'            => $picked,
				'orderby'             => 'post__in',
				'posts_per_page'      => $count,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
	}

	return new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'category_name'       => 'sastra',
			'posts_per_page'      => $count,
			'post__not_in'        => $exclude_ids,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
}

/**
 * Fetch paginated latest posts for the Homepage main feed (8 per page).
 *
 * @param int $per_page Posts per page.
 * @return WP_Query
 */
function penalis_theme_query_latest_feed( $per_page = 8 ) {
	return new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => absint( $per_page ),
			'paged'               => penalis_theme_current_paged(),
			'ignore_sticky_posts' => true,
		)
	);
}

/**
 * Fetch compact posts for a single category block on the Homepage right column.
 *
 * @param string $category_slug Category slug.
 * @param int    $count         Number of posts.
 * @return WP_Query
 */
function penalis_theme_query_category_block( $category_slug, $count = 3 ) {
	return new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'category_name'       => sanitize_title( $category_slug ),
			'posts_per_page'      => absint( $count ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
}

/**
 * Fetch 8 rotating editorial picks for the right sticky sidebar.
 *
 * @param int $count      Number of items.
 * @param int $exclude_id Optional current post ID to omit.
 * @return WP_Query
 */
function penalis_theme_query_sidebar_random( $count = 8, $exclude_id = 0 ) {
	$count      = absint( $count );
	$exclude_id = absint( $exclude_id );
	$cache_key  = 'pn_sidebar_rand_ids_v1';
	$pool_ids   = get_transient( $cache_key );

	if ( ! is_array( $pool_ids ) || empty( $pool_ids ) ) {
		$pool_ids = get_posts(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => 24,
				'orderby'             => 'rand',
				'fields'              => 'ids',
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
		if ( is_array( $pool_ids ) && ! empty( $pool_ids ) ) {
			set_transient( $cache_key, $pool_ids, 10 * MINUTE_IN_SECONDS );
		}
	}

	$picked = array_values(
		array_filter(
			(array) $pool_ids,
			static function ( $id ) use ( $exclude_id ) {
				return (int) $id !== $exclude_id;
			}
		)
	);
	$picked = array_slice( $picked, 0, $count );

	if ( ! empty( $picked ) ) {
		return new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'post__in'            => $picked,
				'orderby'             => 'post__in',
				'posts_per_page'      => $count,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
	}

	return new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => $count,
			'post__not_in'        => $exclude_id ? array( $exclude_id ) : array(),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
}
