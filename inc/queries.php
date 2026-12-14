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
 * Keep unique IDs for existing users with the Author role.
 *
 * @param mixed $ids Submitted account IDs.
 * @return int[]
 */
function penalis_theme_sanitize_editorial_author_ids( $ids ) {
	if ( ! is_array( $ids ) ) {
		return array();
	}

	return array_values(
		array_filter(
			wp_parse_id_list( $ids ),
			static function ( $id ) {
				$user = get_userdata( $id );
				return $user && in_array( 'author', $user->roles, true );
			}
		)
	);
}

/**
 * Use the prior selection as the initial value of the checkbox group.
 *
 * @return int[]
 */
function penalis_theme_legacy_editorial_author_ids() {
	return penalis_theme_sanitize_editorial_author_ids( array( get_theme_mod( 'penalis_home_editorial_author_id', 0 ) ) );
}

/**
 * Return the shared selection for the homepage and editorial archive.
 *
 * @return int[]
 */
function penalis_theme_editorial_author_ids() {
	$ids = get_theme_mod( 'penalis_home_editorial_author_ids', null );
	return null === $ids ? penalis_theme_legacy_editorial_author_ids() : penalis_theme_sanitize_editorial_author_ids( $ids );
}

/**
 * Keep the homepage community queries in the same order and author scope.
 *
 * @return array
 */
function penalis_theme_home_community_query_args() {
	return array(
		'author__not_in'      => penalis_theme_editorial_author_ids(),
		'ignore_sticky_posts' => true,
		'orderby'             => array(
			'date' => 'DESC',
			'ID'   => 'DESC',
		),
	);
}

/**
 * Number of newest posts reserved for the Homepage asymmetric hero (1 lead + 5 picks).
 *
 * @return int
 */
function penalis_theme_home_hero_count() {
	return 6;
}

/**
 * Fetch the latest community posts for the homepage hero (1 lead + 5 picks by default).
 *
 * @param int|null $count Total hero posts (defaults to penalis_theme_home_hero_count()).
 * @return WP_Query
 */
function penalis_theme_query_home_hero( $count = null ) {
	$count = null === $count ? penalis_theme_home_hero_count() : absint( $count );

	return new WP_Query(
		penalis_theme_home_community_query_args() + array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => $count,
			'no_found_rows'  => true,
		)
	);
}

/**
 * Keep the main homepage query synchronized with the 6-post Hero offset when
 * WordPress is set to "Your latest posts" (`show_on_front = posts`).
 *
 * Ensures Rank Math `<title>` ("Page X of Y"), pagination links, and the final
 * page boundary all agree with `Settings -> Reading -> posts_per_page` without
 * duplicating hero posts on page 1 or skipping/duplicating posts on page 2+.
 *
 * @param WP_Query $query Main query instance.
 * @return void
 */
function penalis_theme_adjust_home_main_query( WP_Query $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_home() || $query->is_feed() ) {
		return;
	}

	if ( 'posts' !== get_option( 'show_on_front' ) ) {
		return;
	}

	$hero_offset = penalis_theme_home_hero_count();
	$per_page    = max( 1, (int) get_option( 'posts_per_page', 12 ) );
	$paged       = max( 1, (int) $query->get( 'paged' ) );

	foreach ( penalis_theme_home_community_query_args() as $key => $value ) {
		$query->set( $key, $value );
	}
	$query->set( 'posts_per_page', $per_page );
	$query->set( 'offset', $hero_offset + ( ( $paged - 1 ) * $per_page ) );
	$query->set( 'penalis_home_offset', $hero_offset );
}
add_action( 'pre_get_posts', 'penalis_theme_adjust_home_main_query' );

/**
 * Subtract the Hero offset from `found_posts` on the adjusted homepage main query
 * so WordPress calculates `max_num_pages` accurately.
 *
 * @param int      $found_posts Total matching posts before offset adjustment.
 * @param WP_Query $query       Query instance.
 * @return int
 */
function penalis_theme_adjust_home_found_posts( $found_posts, WP_Query $query ) {
	$offset = (int) $query->get( 'penalis_home_offset' );
	if ( $offset > 0 ) {
		return max( 0, (int) $found_posts - $offset );
	}

	return $found_posts;
}
add_filter( 'found_posts', 'penalis_theme_adjust_home_found_posts', 10, 2 );

/**
 * Fetch paginated latest posts for the Homepage main feed, synced to
 * `Settings -> Reading -> posts_per_page` and offset past the 6 Hero posts.
 *
 * Reuses the already-adjusted main `$wp_query` when `show_on_front = posts`
 * (avoiding an extra SQL query), and runs an identically offset `WP_Query`
 * when using a static front page.
 *
 * @param int|null $per_page    Optional override (null/0 uses WP `posts_per_page`).
 * @param int[]    $exclude_ids Deprecated; offset handles Hero exclusion cleanly.
 * @return WP_Query
 */
function penalis_theme_query_latest_feed( $per_page = null, array $exclude_ids = array() ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed -- Kept for backward signature compatibility.
	global $wp_query;

	if ( 'posts' === get_option( 'show_on_front' ) && $wp_query instanceof WP_Query && $wp_query->is_home() && (int) $wp_query->get( 'penalis_home_offset' ) > 0 ) {
		return $wp_query;
	}

	$per_page    = $per_page ? absint( $per_page ) : max( 1, (int) get_option( 'posts_per_page', 12 ) );
	$hero_offset = penalis_theme_home_hero_count();
	$paged       = penalis_theme_current_paged();

	return new WP_Query(
		penalis_theme_home_community_query_args() + array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => $per_page,
			'offset'              => $hero_offset + ( ( $paged - 1 ) * $per_page ),
			'penalis_home_offset' => $hero_offset,
		)
	);
}

/**
 * Fetch published posts from the selected editorial accounts.
 *
 * @param int[] $author_ids Selected editorial account IDs.
 * @param int   $per_page   Number of posts per page.
 * @param int   $page       Archive page number, or zero for the sidebar preview.
 * @return WP_Query
 */
function penalis_theme_query_editorial( array $author_ids, $per_page, $page = 0 ) {
	if ( empty( $author_ids ) ) {
		return new WP_Query();
	}

	return new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'author__in'          => $author_ids,
			'posts_per_page'      => $per_page,
			'paged'               => max( 1, $page ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => 0 === $page,
			'orderby'             => array(
				'date' => 'DESC',
				'ID'   => 'DESC',
			),
		)
	);
}

/**
 * Return the public editorial archive URL when its WordPress page is ready.
 *
 * @return string
 */
function penalis_theme_editorial_archive_url() {
	$page = get_page_by_path( 'artikel', OBJECT, 'page' );
	if ( ! $page || 'publish' !== $page->post_status || 'template-editorial.php' !== get_page_template_slug( $page ) || '' !== $page->post_password ) {
		return '';
	}

	return (string) get_permalink( $page );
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
 * Fetch published posts from the current post's primary category.
 *
 * @param int $post_id Current post ID.
 * @param int $count   Maximum number of related posts.
 * @return WP_Query
 */
function penalis_theme_query_sidebar_related( $post_id, $count = 8 ) {
	$post_id = absint( $post_id );
	$count   = absint( $count );
	if ( ! $post_id || ! $count ) {
		return new WP_Query();
	}

	$category = penalis_theme_get_primary_category( $post_id );
	if ( ! $category ) {
		return new WP_Query();
	}

	$category_ids = array( (int) $category->term_id );
	$cache_key    = 'pn_sidebar_related_ids_' . $category->term_id;
	$pool_ids     = get_transient( $cache_key );

	if ( ! is_array( $pool_ids ) ) {
		$pool_ids = get_posts(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'category__in'        => $category_ids,
				'posts_per_page'      => 24,
				'orderby'             => 'rand',
				'fields'              => 'ids',
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
		set_transient( $cache_key, $pool_ids, 10 * MINUTE_IN_SECONDS );
	}

	$picked = array_values( array_diff( $pool_ids, array( $post_id ) ) );
	if ( empty( $picked ) ) {
		return new WP_Query();
	}

	return new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'category__in'        => $category_ids,
			'post__in'            => $picked,
			'orderby'             => 'post__in',
			'posts_per_page'      => $count,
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
 * Retrieve the next open Penalis community event (if any) directly from
 * penalis-event, falling back to the legacy penalis-platform bridge.
 *
 * @return array<string,mixed>|null
 */
function penalis_theme_get_open_event() {
	if ( class_exists( 'Penalis_Event_Frontend' ) && method_exists( 'Penalis_Event_Frontend', 'open_event_announcement' ) ) {
		$event = Penalis_Event_Frontend::open_event_announcement();
		return is_array( $event ) ? $event : null;
	}

	if ( class_exists( 'Penalis_Dashboard' ) && method_exists( 'Penalis_Dashboard', 'open_event_announcement' ) ) {
		$event = Penalis_Dashboard::open_event_announcement();
		return is_array( $event ) ? $event : null;
	}

	return null;
}

/**
 * Rank community writers by works published in the last 30 days.
 *
 * @param int $limit Number of contributors.
 * @return array<int,array<string,mixed>>
 */
function penalis_theme_get_featured_contributors( $limit = 6 ) {
	global $wpdb;

	$limit = absint( $limit );
	if ( 0 === $limit ) {
		return array();
	}

	$now = current_datetime();
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- 30-day contributor aggregation over indexed post_date.
	$rows = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT post_author, COUNT(*) AS post_count
			FROM {$wpdb->posts}
			WHERE post_type = 'post' AND post_status = 'publish'
			AND post_date BETWEEN %s AND %s
			GROUP BY post_author
			ORDER BY post_count DESC, MAX(post_date) DESC, post_author ASC",
			$now->modify( '-30 days' )->format( 'Y-m-d H:i:s' ),
			$now->format( 'Y-m-d H:i:s' )
		)
	);
	if ( empty( $rows ) ) {
		return array();
	}

	$users       = get_users(
		array(
			'include'  => array_column( $rows, 'post_author' ),
			'role__in' => array( 'penalis_writer', 'contributor' ),
		)
	);
	$users_by_id = array_column( $users, null, 'ID' );

	$has_platform_policy = is_callable( array( 'Penalis_Policy', 'is_public_author_eligible' ) ) && is_callable( array( 'Penalis_Account_Status', 'get_status' ) );
	$has_platform_avatar = is_callable( array( 'Penalis_Avatar', 'get_url' ) );
	$has_platform_badge  = is_callable( array( 'Penalis_Authors', 'is_user_verified' ) );
	$items               = array();
	foreach ( $rows as $row ) {
		$user_id = (int) $row->post_author;
		$user    = $users_by_id[ $user_id ] ?? null;
		if ( ! $user || in_array( 'author', $user->roles, true ) ) {
			continue;
		}

		$post_count = (int) $row->post_count;
		$eligible   = $has_platform_policy
			? Penalis_Policy::is_public_author_eligible( $user->roles, Penalis_Account_Status::get_status( $user_id ), $post_count )
			: ! in_array( (string) get_user_meta( $user_id, '_penalis_account_status', true ), array( 'suspended', 'pending_verification', 'pending' ), true );
		if ( ! $eligible ) {
			continue;
		}

		$items[] = array(
			'id'          => $user_id,
			'displayName' => (string) $user->display_name,
			'avatarUrl'   => $has_platform_avatar ? Penalis_Avatar::get_url( $user_id ) : (string) get_avatar_url( $user_id, array( 'size' => 96 ) ),
			'authorUrl'   => (string) get_author_posts_url( $user_id, $user->user_nicename ),
			'postCount'   => $post_count,
			'isVerified'  => $has_platform_badge && Penalis_Authors::is_user_verified( $user_id ),
		);
		if ( count( $items ) === $limit ) {
			break;
		}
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
			if ( class_exists( 'Penalis_Dashboard' ) && method_exists( 'Penalis_Dashboard', 'dashboard_url' ) ) {
				return (string) Penalis_Dashboard::dashboard_url( array( 'view' => 'editor' ) );
			}
			return home_url( '/dashboard/?view=editor' );

		case 'dashboard':
		default:
			if ( class_exists( 'Penalis_Dashboard' ) && method_exists( 'Penalis_Dashboard', 'dashboard_url' ) ) {
				return (string) Penalis_Dashboard::dashboard_url();
			}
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

			$role             = isset( $parts[1] ) && '' !== $parts[1] ? $parts[1] : __( 'Senator', 'penalis-theme' );
			$division         = isset( $parts[2] ) ? $parts[2] : '';
			$member           = penalis_theme_build_about_member( $user, $role, $division );
			$seen_ids[ $uid ] = true;

			if ( $member['is_featured'] ) {
				$result['featured'][] = $member;
			} else {
				$result['members'][] = $member;
			}
		}
	}

	if ( $include_unlisted ) {
		$senator_meta_key   = class_exists( 'Penalis_Account_Status' ) ? Penalis_Account_Status::META_SENATOR : '_penalis_is_senator';
		$has_senator_helper = class_exists( 'Penalis_Authors' ) && method_exists( 'Penalis_Authors', 'is_user_senator' );
		$unlisted_users     = get_users(
			array(
				// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Bounded Senator lookup.
				'meta_key'   => $senator_meta_key,
				// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Bounded Senator lookup.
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
			if ( $has_senator_helper && ! Penalis_Authors::is_user_senator( $uid ) ) {
				continue;
			}
			$seen_ids[ $uid ]    = true;
			$result['members'][] = penalis_theme_build_about_member( $senator_user, __( 'Senator', 'penalis-theme' ), '' );
		}
	}

	return $result;
}
