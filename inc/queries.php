<?php
/**
 * Reusable WP_Query builders and plugin data bridges for Penalis Theme.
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
 * Fetch the 6 latest published posts for the Homepage asymmetric hero (1 lead + 5 picks).
 *
 * @param int $count Total hero posts (default 6: 1 lead + 5 sidebar picks).
 * @return WP_Query
 */
function penalis_theme_query_home_hero( $count = 6 ) {
	return new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => absint( $count ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
}

/**
 * Fetch paginated latest posts for the Homepage main feed (8 per page).
 *
 * Optionally excludes hero post IDs on page 1 so articles never duplicate above the fold,
 * while keeping pagination offset accurate on subsequent pages.
 *
 * @param int   $per_page    Posts per page.
 * @param int[] $exclude_ids Post IDs shown in the Hero section.
 * @return WP_Query
 */
function penalis_theme_query_latest_feed( $per_page = 8, array $exclude_ids = array() ) {
	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => absint( $per_page ),
		'paged'               => penalis_theme_current_paged(),
		'ignore_sticky_posts' => true,
	);

	$clean_exclude = array_values( array_filter( array_map( 'absint', $exclude_ids ) ) );
	if ( ! empty( $clean_exclude ) ) {
		$args['post__not_in'] = $clean_exclude;
	}

	return new WP_Query( $args );
}

/**
 * Fetch top popular posts ordered by Penalis_Views (used for ranked 01-05 sidebar list).
 *
 * @param int $count Number of posts.
 * @return WP_Query
 */
function penalis_theme_query_popular_ranked( $count = 5 ) {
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
 * Fetch 8 rotating editorial picks for the right sticky sidebar on Single/Archive/Search.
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

/**
 * Retrieve up to 3 active 24-hour #KalimatHariIni quotes from penalis-platform.
 *
 * Returns an empty array safely when penalis-platform is inactive or no quotes are active.
 *
 * @param int $limit Max quotes to fetch.
 * @return array<int,array<string,mixed>>
 */
function penalis_theme_get_active_quotes( $limit = 3 ) {
	if ( ! class_exists( 'Penalis_Daily_Quotes' ) || ! method_exists( 'Penalis_Daily_Quotes', 'query_quotes' ) ) {
		return array();
	}

	$result = Penalis_Daily_Quotes::query_quotes(
		array(
			'per_page' => absint( $limit ),
			'page'     => 1,
		)
	);

	if ( ! is_array( $result ) || empty( $result['items'] ) || ! is_array( $result['items'] ) ) {
		return array();
	}

	return array_slice( $result['items'], 0, absint( $limit ) );
}

/**
 * Retrieve the next open Penalis community event (if any) via penalis-platform / penalis-event.
 *
 * @return array<string,mixed>|null
 */
function penalis_theme_get_open_event() {
	if ( class_exists( 'Penalis_Dashboard' ) && method_exists( 'Penalis_Dashboard', 'open_event_announcement' ) ) {
		$event = Penalis_Dashboard::open_event_announcement();
		return is_array( $event ) ? $event : null;
	}

	return null;
}

/**
 * Retrieve top active writers/contributors for the Homepage contributors strip.
 *
 * Uses Penalis_Authors::query_authors() when available, with a standard WP fallback.
 *
 * @param int $limit Number of contributors.
 * @return array<int,array<string,mixed>>
 */
function penalis_theme_get_featured_contributors( $limit = 6 ) {
	$limit = absint( $limit );

	if ( class_exists( 'Penalis_Authors' ) && method_exists( 'Penalis_Authors', 'query_authors' ) ) {
		$result = Penalis_Authors::query_authors(
			array(
				'per_page' => $limit,
				'page'     => 1,
			)
		);
		if ( is_array( $result ) && ! empty( $result['items'] ) && is_array( $result['items'] ) ) {
			return array_slice( $result['items'], 0, $limit );
		}
	}

	$users = get_users(
		array(
			'has_published_posts' => array( 'post' ),
			'orderby'             => 'post_count',
			'order'               => 'DESC',
			'number'              => $limit,
		)
	);

	$items = array();
	foreach ( $users as $user ) {
		if ( ! $user instanceof WP_User ) {
			continue;
		}
		$items[] = array(
			'id'          => (int) $user->ID,
			'displayName' => (string) $user->display_name,
			'avatarUrl'   => (string) get_avatar_url( $user->ID, array( 'size' => 96 ) ),
			'authorUrl'   => (string) get_author_posts_url( $user->ID ),
			'postCount'   => (int) count_user_posts( $user->ID, 'post', true ),
			'isVerified'  => false,
		);
	}

	return $items;
}

/**
 * Resolve clean URLs for Penalis community pages (with safe fallbacks).
 *
 * @param string $key One of 'quotes', 'authors', 'dashboard', 'editor', 'guide'.
 * @return string
 */
function penalis_theme_community_url( $key ) {
	switch ( $key ) {
		case 'quotes':
			if ( class_exists( 'Penalis_Daily_Quotes' ) && method_exists( 'Penalis_Daily_Quotes', 'page_url' ) ) {
				return (string) Penalis_Daily_Quotes::page_url();
			}
			return home_url( '/kalimat-hari-ini/' );

		case 'authors':
			if ( class_exists( 'Penalis_Author_Archive' ) && method_exists( 'Penalis_Author_Archive', 'directory_url' ) ) {
				return (string) Penalis_Author_Archive::directory_url();
			}
			return home_url( '/author/' );

		case 'guide':
			if ( class_exists( 'Penalis_Writer_Guide' ) && method_exists( 'Penalis_Writer_Guide', 'page_url' ) ) {
				return (string) Penalis_Writer_Guide::page_url();
			}
			return home_url( '/panduan/' );

		case 'editor':
			return home_url( '/dashboard/?view=editor' );

		case 'dashboard':
		default:
			return home_url( '/dashboard/' );
	}
}

/**
 * Normalize a single WP_User into a compact About-page team member array.
 *
 * @param WP_User $user     WordPress user object.
 * @param string  $role     Role label (e.g. 'Founder', 'Co-Founder', 'Senator').
 * @param string  $division Optional division label (e.g. 'CEO', 'Technology', 'Editorial').
 * @return array<string,mixed>
 */
function penalis_theme_build_about_member( WP_User $user, $role, $division = '' ) {
	$uid         = (int) $user->ID;
	$clean_role  = '' !== trim( (string) $role ) ? trim( (string) $role ) : __( 'Senator', 'penalis-theme' );
	$is_featured = false !== stripos( $clean_role, 'founder' );

	return array(
		'id'           => $uid,
		'display_name' => (string) $user->display_name,
		'username'     => (string) $user->user_nicename,
		'role'         => $clean_role,
		'division'     => trim( (string) $division ),
		'is_featured'  => $is_featured,
		'author_url'   => get_author_posts_url( $uid, $user->user_nicename ),
	);
}

/**
 * Resolve top-row founders and senator members for the About page template.
 *
 * Parses `penalis_about_team_entries` from Customizer (`username | Role | Division`),
 * hydrates live user profiles from WordPress, and optionally appends any remaining
 * Senator users (`_penalis_is_senator = 1`) not yet listed manually.
 *
 * @return array{featured: array<int,array<string,mixed>>, members: array<int,array<string,mixed>>}
 */
function penalis_theme_get_about_team() {
	$raw_entries      = (string) penalis_theme_opt( 'about_team_entries' );
	$include_unlisted = (bool) penalis_theme_opt( 'about_include_unlisted_senators' );
	$lines            = preg_split( '/\r\n|\r|\n/', $raw_entries );
	$seen_ids         = array();
	$result           = array(
		'featured' => array(),
		'members'  => array(),
	);

	if ( is_array( $lines ) ) {
		foreach ( $lines as $line ) {
			$line = trim( (string) $line );
			if ( '' === $line || 0 === strpos( $line, '#' ) ) {
				continue;
			}

			$parts  = array_map( 'trim', explode( '|', $line ) );
			$handle = isset( $parts[0] ) ? ltrim( $parts[0], '@' ) : '';
			if ( '' === $handle ) {
				continue;
			}

			$user = get_user_by( 'slug', $handle );
			if ( ! $user instanceof WP_User ) {
				$user = get_user_by( 'login', $handle );
			}
			if ( ! $user instanceof WP_User ) {
				continue;
			}

			$uid = (int) $user->ID;
			if ( isset( $seen_ids[ $uid ] ) ) {
				continue;
			}

			$role            = isset( $parts[1] ) && '' !== $parts[1] ? $parts[1] : __( 'Senator', 'penalis-theme' );
			$division        = isset( $parts[2] ) ? $parts[2] : '';
			$member          = penalis_theme_build_about_member( $user, $role, $division );
			$seen_ids[ $uid ] = true;

			if ( $member['is_featured'] ) {
				$result['featured'][] = $member;
			} else {
				$result['members'][] = $member;
			}
		}
	}

	if ( $include_unlisted ) {
		$unlisted_users = get_users(
			array(
				'meta_key'   => '_penalis_is_senator',
				'meta_value' => '1',
				'orderby'    => 'display_name',
				'order'      => 'ASC',
			)
		);

		foreach ( $unlisted_users as $senator_user ) {
			if ( ! $senator_user instanceof WP_User ) {
				continue;
			}
			$uid = (int) $senator_user->ID;
			if ( isset( $seen_ids[ $uid ] ) ) {
				continue;
			}
			$seen_ids[ $uid ]    = true;
			$result['members'][] = penalis_theme_build_about_member( $senator_user, __( 'Senator', 'penalis-theme' ), '' );
		}
	}

	return $result;
}
