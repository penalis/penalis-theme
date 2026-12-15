<?php
/**
 * Lightweight WordPress Customizer settings for Penalis Theme.
 *
 * Replaces the heavy Redux Framework options with native, minimal theme mods.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Retrieve a Penalis Theme option with sensible defaults matching localhost:2121.
 *
 * @param string $key Setting key.
 * @return mixed
 */
function penalis_theme_opt( $key ) {
	$defaults = array(
		'ga4_measurement_id'              => 'G-GZCZ2HDCER',
		'footer_about'                    => 'Platform pegiat literasi yang membawa semangat kebermanfaatan dengan memberi inspirasi dan gagasan melalui karya tulis yang dirayakan.',
		'footer_phone'                    => '+62 897-7797-650',
		'footer_instagram'                => 'penaliscom',
		'editorial_email'                 => 'redaktur@penalis.com',
		'footer_email'                    => 'admin@penalis.com',
		'footer_copyright'                => 'Copyright © 2021-{year} Penalis Komunitas Seni',
		'footer_subcopy'                  => 'All Rights Reserved',
		'show_footer_badges'              => true,
		'podcast_heading'                 => 'Penalis Podcast',
		'podcast_channel_url'             => '',
		'podcast_title'                   => 'Dua Generasi, Satu Resah Perihal Puisi dan Kehidupan',
		'podcast_youtube_id'              => 'QcDiz_VK2gA',
		'podcast_duration'                => '53:12',
		'podcast_2_title'                 => '',
		'podcast_2_youtube_id'            => '',
		'podcast_2_duration'              => '',
		'podcast_3_title'                 => '',
		'podcast_3_youtube_id'            => '',
		'podcast_3_duration'              => '',
		'podcast_4_title'                 => '',
		'podcast_4_youtube_id'            => '',
		'podcast_4_duration'              => '',
		'instagram_heading'               => 'Anambul',
		'instagram_description'           => 'Agenda main bulanan Penalis untuk seru-seruan bareng komunitas.',
		'instagram_post_url'              => '',
		'about_team_heading'              => 'Tim Penalis',
		'about_team_subtitle'             => 'Para penggerak di balik ruang karya tulis, kurasi, program, dan komunitas Penalis.',
		'about_team_entries'              => "jaxson | Founder | CEO\nerland | Co-Founder | Technology\nbaharian | Senator | Partnership\namirolisa | Senator | Editorial\nrochristagustina | Senator | Media\nmiroliaa | Senator | Program\nio | Senator | Community\npratama | Senator | Community\nkarnawijayendra1 | Senator | Community\nrevan-ramiro | Senator | Community\nadi | Senator | Community",
		'about_include_unlisted_senators' => true,
	);

	$default = array_key_exists( $key, $defaults ) ? $defaults[ $key ] : '';

	return get_theme_mod( 'penalis_' . $key, $default );
}

/**
 * Return the title used by the editorial sidebar and archive.
 *
 * @return string
 */
function penalis_theme_editorial_title() {
	$title = trim( (string) get_theme_mod( 'penalis_editorial_title', '' ) );
	return '' === $title ? __( 'Artikel Redaksi', 'penalis-theme' ) : $title;
}

/**
 * Register Customizer panels and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @return void
 */
function penalis_theme_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'penalis_theme_panel',
		array(
			'title'    => __( 'Pengaturan Penalis Theme', 'penalis-theme' ),
			'priority' => 30,
		)
	);

	$wp_customize->add_section(
		'penalis_home_editorial_section',
		array(
			'title' => __( 'Beranda: Artikel Redaksi', 'penalis-theme' ),
			'panel' => 'penalis_theme_panel',
		)
	);

	$wp_customize->add_setting(
		'penalis_editorial_title',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'penalis_editorial_title',
		array(
			'label'       => __( 'Judul', 'penalis-theme' ),
			'description' => __( 'Judul ini tampil di sidebar beranda dan halaman arsip.', 'penalis-theme' ),
			'section'     => 'penalis_home_editorial_section',
			'type'        => 'text',
			'input_attrs' => array( 'placeholder' => __( 'Artikel Redaksi', 'penalis-theme' ) ),
		)
	);

	$editorial_authors = get_users(
		array(
			'role'    => 'author',
			'orderby' => 'display_name',
			'fields'  => array( 'ID', 'display_name', 'user_login' ),
		)
	);
	$author_choices    = array();
	foreach ( $editorial_authors as $author ) {
		$author_choices[ $author->ID ] = sprintf( '%s (%s)', $author->display_name, $author->user_login );
	}

	$wp_customize->add_setting(
		'penalis_home_editorial_author_ids',
		array(
			'default'           => penalis_theme_legacy_editorial_author_ids(),
			'sanitize_callback' => 'penalis_theme_sanitize_editorial_author_ids',
		)
	);
	require_once PENALIS_THEME_DIR . 'inc/class-editorial-authors-control.php';
	$wp_customize->add_control(
		new Penalis_Theme_Editorial_Authors_Control(
			$wp_customize,
			'penalis_home_editorial_author_ids',
			array(
				'label'       => __( 'Akun Redaksi', 'penalis-theme' ),
				'description' => __( 'Centang akun Author untuk menampilkan artikelnya di sidebar dan arsip. Artikel dari akun terpilih dikecualikan dari Hero dan Jelajahi Karya.', 'penalis-theme' ),
				'section'     => 'penalis_home_editorial_section',
				'choices'     => $author_choices,
			)
		)
	);

	// Section: Homepage Instagram (Anambul).
	$wp_customize->add_section(
		'penalis_instagram_section',
		array(
			'title'       => __( 'Beranda: Anambul (Instagram)', 'penalis-theme' ),
			'description' => __( 'Tampilkan 1 embed postingan Instagram (mis. jadwal Anambul bulanan) di sidebar beranda. Kosongkan URL untuk menyembunyikan.', 'penalis-theme' ),
			'panel'       => 'penalis_theme_panel',
		)
	);

	$instagram_fields = array(
		'instagram_heading'     => array(
			'label'       => __( 'Judul Seksi', 'penalis-theme' ),
			'type'        => 'text',
			'sanitize'    => 'sanitize_text_field',
			'description' => '',
		),
		'instagram_description' => array(
			'label'       => __( 'Deskripsi Singkat (opsional)', 'penalis-theme' ),
			'type'        => 'textarea',
			'sanitize'    => 'sanitize_textarea_field',
			'description' => '',
		),
		'instagram_post_url'    => array(
			'label'       => __( 'URL Post Instagram', 'penalis-theme' ),
			'type'        => 'text',
			'sanitize'    => 'sanitize_text_field',
			'description' => __( 'Tempel tautan postingan Instagram (contoh: https://www.instagram.com/p/XXXXXXXXX/). Kosongkan untuk menyembunyikan.', 'penalis-theme' ),
		),
	);

	foreach ( $instagram_fields as $key => $meta ) {
		$wp_customize->add_setting(
			'penalis_' . $key,
			array(
				'default'           => penalis_theme_opt( $key ),
				'sanitize_callback' => $meta['sanitize'],
			)
		);
		$wp_customize->add_control(
			'penalis_' . $key,
			array(
				'label'       => $meta['label'],
				'description' => $meta['description'],
				'section'     => 'penalis_instagram_section',
				'type'        => $meta['type'],
			)
		);
	}

	// Section: Homepage Podcast.
	$wp_customize->add_section(
		'penalis_podcast_section',
		array(
			'title'       => __( 'Beranda: Penalis Podcast', 'penalis-theme' ),
			'description' => __( 'Atur hingga 4 episode video YouTube untuk ditampilkan sebagai playlist vertikal di sidebar beranda. Kosongkan slot yang tidak digunakan. Anda dapat mengisi URL YouTube penuh maupun Video ID.', 'penalis-theme' ),
			'panel'       => 'penalis_theme_panel',
		)
	);

	$wp_customize->add_setting(
		'penalis_podcast_heading',
		array(
			'default'           => penalis_theme_opt( 'podcast_heading' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'penalis_podcast_heading',
		array(
			'label'   => __( 'Judul Seksi', 'penalis-theme' ),
			'section' => 'penalis_podcast_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'penalis_podcast_channel_url',
		array(
			'default'           => penalis_theme_opt( 'podcast_channel_url' ),
			'sanitize_callback' => 'penalis_theme_sanitize_youtube_channel_url',
		)
	);
	$wp_customize->add_control(
		'penalis_podcast_channel_url',
		array(
			'label'       => __( 'Link Channel / Playlist YouTube (opsional)', 'penalis-theme' ),
			'description' => __( 'Jika diisi, tautan "Lihat di YouTube" akan tampil di bagian bawah kartu.', 'penalis-theme' ),
			'section'     => 'penalis_podcast_section',
			'type'        => 'url',
			'input_attrs' => array( 'placeholder' => 'https://www.youtube.com/@penaliscom' ),
		)
	);

	for ( $slot = 1; $slot <= 4; $slot++ ) {
		$prefix        = 1 === $slot ? 'podcast' : 'podcast_' . $slot;
		$is_optional   = $slot > 1 ? __( ' (opsional)', 'penalis-theme' ) : '';
		$slot_controls = array(
			$prefix . '_title'      => array(
				/* translators: 1: episode slot number, 2: optional suffix */
				'label'       => sprintf( __( 'Episode %1$d — Judul%2$s', 'penalis-theme' ), $slot, $is_optional ),
				'type'        => 'text',
				'description' => '',
			),
			$prefix . '_youtube_id' => array(
				/* translators: 1: episode slot number, 2: optional suffix */
				'label'       => sprintf( __( 'Episode %1$d — URL atau Video ID YouTube%2$s', 'penalis-theme' ), $slot, $is_optional ),
				'type'        => 'text',
				'description' => 1 === $slot ? __( 'Contoh: https://www.youtube.com/watch?v=QcDiz_VK2gA atau QcDiz_VK2gA', 'penalis-theme' ) : '',
			),
			$prefix . '_duration'   => array(
				/* translators: 1: episode slot number, 2: optional suffix */
				'label'       => sprintf( __( 'Episode %1$d — Durasi%2$s', 'penalis-theme' ), $slot, $is_optional ),
				'type'        => 'text',
				'description' => 1 === $slot ? __( 'Contoh: 53:12', 'penalis-theme' ) : '',
			),
		);

		foreach ( $slot_controls as $key => $meta ) {
			$wp_customize->add_setting(
				'penalis_' . $key,
				array(
					'default'           => penalis_theme_opt( $key ),
					'sanitize_callback' => 'sanitize_text_field',
				)
			);
			$wp_customize->add_control(
				'penalis_' . $key,
				array(
					'label'       => $meta['label'],
					'description' => $meta['description'],
					'section'     => 'penalis_podcast_section',
					'type'        => $meta['type'],
				)
			);
		}
	}

	// Section: Footer.
	$wp_customize->add_section(
		'penalis_footer_section',
		array(
			'title' => __( 'Footer & Kontak', 'penalis-theme' ),
			'panel' => 'penalis_theme_panel',
		)
	);

	$footer_fields = array(
		'footer_about'     => array( 'Deskripsi Singkat Penalis', 'textarea', 'sanitize_textarea_field' ),
		'footer_phone'     => array( 'Nomor Telepon / WhatsApp', 'text', 'sanitize_text_field' ),
		'footer_instagram' => array( 'Username Instagram (tanpa @)', 'text', 'sanitize_text_field' ),
		'editorial_email'  => array( 'Email Redaksi (Halaman Kontak)', 'email', 'sanitize_email' ),
		'footer_email'     => array( 'Email Admin (Footer & Halaman Kontak)', 'email', 'sanitize_email' ),
		'footer_copyright' => array( 'Teks Copyright (gunakan {year})', 'text', 'sanitize_text_field' ),
		'footer_subcopy'   => array( 'Baris Kedua Copyright', 'text', 'sanitize_text_field' ),
	);

	foreach ( $footer_fields as $key => $meta ) {
		$wp_customize->add_setting(
			'penalis_' . $key,
			array(
				'default'           => penalis_theme_opt( $key ),
				'sanitize_callback' => $meta[2],
			)
		);
		$wp_customize->add_control(
			'penalis_' . $key,
			array(
				'label'   => $meta[0],
				'section' => 'penalis_footer_section',
				'type'    => $meta[1],
			)
		);
	}

	$wp_customize->add_setting(
		'penalis_show_footer_badges',
		array(
			'default'           => true,
			'sanitize_callback' => 'rest_sanitize_boolean',
		)
	);
	$wp_customize->add_control(
		'penalis_show_footer_badges',
		array(
			'label'   => __( 'Tampilkan badge DMCA & Seedbacklink di Footer', 'penalis-theme' ),
			'section' => 'penalis_footer_section',
			'type'    => 'checkbox',
		)
	);

	// Section: Analytics.
	$wp_customize->add_section(
		'penalis_analytics_section',
		array(
			'title' => __( 'Analitik (GA4)', 'penalis-theme' ),
			'panel' => 'penalis_theme_panel',
		)
	);

	$wp_customize->add_setting(
		'penalis_ga4_measurement_id',
		array(
			'default'           => 'G-GZCZ2HDCER',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'penalis_ga4_measurement_id',
		array(
			'label'       => __( 'GA4 Measurement ID', 'penalis-theme' ),
			'description' => __( 'Kosongkan untuk menonaktifkan Google Analytics.', 'penalis-theme' ),
			'section'     => 'penalis_analytics_section',
			'type'        => 'text',
		)
	);

	// Section: About Page Team.
	$wp_customize->add_section(
		'penalis_about_team_section',
		array(
			'title'       => __( 'Halaman Tentang: Tim Penalis', 'penalis-theme' ),
			'description' => __( 'Atur susunan tim untuk halaman yang memakai template "Tentang Penalis". Foto, nama, dan tautan profil diambil otomatis dari akun penulis.', 'penalis-theme' ),
			'panel'       => 'penalis_theme_panel',
		)
	);

	$about_text_fields = array(
		'about_team_heading'  => array( 'Judul Seksi Tim', 'text', 'sanitize_text_field' ),
		'about_team_subtitle' => array( 'Subjudul Seksi (opsional)', 'text', 'sanitize_text_field' ),
	);

	foreach ( $about_text_fields as $key => $meta ) {
		$wp_customize->add_setting(
			'penalis_' . $key,
			array(
				'default'           => penalis_theme_opt( $key ),
				'sanitize_callback' => $meta[2],
			)
		);
		$wp_customize->add_control(
			'penalis_' . $key,
			array(
				'label'   => $meta[0],
				'section' => 'penalis_about_team_section',
				'type'    => $meta[1],
			)
		);
	}

	$wp_customize->add_setting(
		'penalis_about_team_entries',
		array(
			'default'           => penalis_theme_opt( 'about_team_entries' ),
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'penalis_about_team_entries',
		array(
			'label'       => __( 'Daftar Anggota Tim', 'penalis-theme' ),
			'description' => __( 'Satu baris per orang dengan format: username | Peran | Divisi. Peran yang mengandung "Founder" otomatis ditempatkan di baris teratas.', 'penalis-theme' ),
			'section'     => 'penalis_about_team_section',
			'type'        => 'textarea',
			'input_attrs' => array(
				'rows'  => 12,
				'style' => 'font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 12px; line-height: 1.5;',
			),
		)
	);

	$wp_customize->add_setting(
		'penalis_about_include_unlisted_senators',
		array(
			'default'           => true,
			'sanitize_callback' => 'rest_sanitize_boolean',
		)
	);
	$wp_customize->add_control(
		'penalis_about_include_unlisted_senators',
		array(
			'label'   => __( 'Otomatis tampilkan Senator lain yang belum ditulis di daftar', 'penalis-theme' ),
			'section' => 'penalis_about_team_section',
			'type'    => 'checkbox',
		)
	);
}
add_action( 'customize_register', 'penalis_theme_customize_register' );

/**
 * Parse an Instagram post/reel URL or shortcode into a safe embed structure.
 *
 * Accepts formats such as:
 * - https://www.instagram.com/p/SHORTCODE/
 * - https://www.instagram.com/penaliscom/p/SHORTCODE/?igsh=...
 * - https://www.instagram.com/reel/SHORTCODE/
 * - SHORTCODE
 *
 * @param string $raw Raw URL or shortcode from Customizer.
 * @return array{type: string, shortcode: string, embed_url: string, permalink: string}|null
 */
function penalis_theme_parse_instagram_embed( $raw ) {
	$raw = trim( (string) $raw );
	if ( '' === $raw ) {
		return null;
	}

	$type      = '';
	$shortcode = '';

	if ( preg_match( '~(?:https?://)?(?:www\.)?instagram\.com/(?:[A-Za-z0-9._-]+/)?(p|reel|tv)/([A-Za-z0-9_-]{5,40})~i', $raw, $matches ) ) {
		$type      = strtolower( $matches[1] );
		$shortcode = $matches[2];
	} elseif ( preg_match( '/^[A-Za-z0-9_-]{5,40}$/', $raw ) ) {
		$type      = 'p';
		$shortcode = $raw;
	}

	if ( '' === $type || '' === $shortcode ) {
		return null;
	}

	$permalink = sprintf( 'https://www.instagram.com/%s/%s/', $type, $shortcode );

	return array(
		'type'      => $type,
		'shortcode' => $shortcode,
		'embed_url' => $permalink . 'embed/',
		'permalink' => $permalink,
	);
}

/**
 * Extract a validated YouTube video ID from a URL or bare video ID.
 *
 * Accepts watch?v=, youtu.be/<id>, /embed/<id>, /live/<id>, /shorts/<id>,
 * /v/<id>, and bare 6-20 char YouTube IDs. Rejects non-YouTube hosts.
 *
 * @param string $raw Raw YouTube URL or video ID.
 * @return string Validated video ID, or empty string when invalid.
 */
function penalis_theme_parse_youtube_id( $raw ) {
	$raw = trim( (string) $raw );
	if ( '' === $raw ) {
		return '';
	}

	if ( preg_match( '/^[A-Za-z0-9_-]{6,20}$/', $raw ) ) {
		return $raw;
	}

	if ( ! preg_match( '~^https?://~i', $raw ) ) {
		$raw = 'https://' . ltrim( $raw, '/' );
	}

	$parts = wp_parse_url( $raw );
	if ( ! is_array( $parts ) || empty( $parts['host'] ) ) {
		return '';
	}

	$host          = strtolower( (string) $parts['host'] );
	$allowed_hosts = array(
		'youtube.com',
		'www.youtube.com',
		'm.youtube.com',
		'music.youtube.com',
		'youtu.be',
		'www.youtu.be',
		'youtube-nocookie.com',
		'www.youtube-nocookie.com',
	);

	if ( ! in_array( $host, $allowed_hosts, true ) ) {
		return '';
	}

	$video_id = '';
	$path     = trim( (string) ( $parts['path'] ?? '' ), '/' );

	if ( 'youtu.be' === $host || 'www.youtu.be' === $host ) {
		$segments = '' !== $path ? explode( '/', $path ) : array();
		$video_id = $segments[0] ?? '';
	} else {
		if ( ! empty( $parts['query'] ) ) {
			$query_vars = array();
			wp_parse_str( (string) $parts['query'], $query_vars );
			if ( isset( $query_vars['v'] ) && is_string( $query_vars['v'] ) ) {
				$video_id = $query_vars['v'];
			}
		}

		if ( '' === $video_id && preg_match( '~^(?:embed|live|shorts|v)/([A-Za-z0-9_-]{6,20})(?:/|$)~', $path, $matches ) ) {
			$video_id = $matches[1];
		}
	}

	$video_id = trim( (string) $video_id );

	return preg_match( '/^[A-Za-z0-9_-]{6,20}$/', $video_id ) ? $video_id : '';
}

/**
 * Sanitize an optional YouTube channel or playlist URL from Customizer input.
 *
 * @param mixed $raw Raw URL string.
 * @return string Safe YouTube http(s) URL, or empty string when invalid/blank.
 */
function penalis_theme_sanitize_youtube_channel_url( $raw ) {
	$raw = trim( (string) $raw );
	if ( '' === $raw ) {
		return '';
	}

	$parts = wp_parse_url( $raw );
	if ( ! is_array( $parts ) || empty( $parts['scheme'] ) || empty( $parts['host'] ) ) {
		return '';
	}

	$scheme = strtolower( (string) $parts['scheme'] );
	$host   = strtolower( (string) $parts['host'] );

	if ( ! in_array( $scheme, array( 'http', 'https' ), true ) ) {
		return '';
	}

	$allowed_hosts = array(
		'youtube.com',
		'www.youtube.com',
		'm.youtube.com',
		'youtu.be',
		'www.youtu.be',
	);

	if ( ! in_array( $host, $allowed_hosts, true ) ) {
		return '';
	}

	return esc_url_raw( $raw );
}

/**
 * Collect up to 4 configured, deduplicated Penalis Podcast episodes.
 *
 * @return array<int,array{id: string, title: string, duration: string, poster: string, thumb: string}>
 */
function penalis_theme_podcast_episodes() {
	$episodes = array();
	$seen_ids = array();

	for ( $slot = 1; $slot <= 4; $slot++ ) {
		$prefix   = 1 === $slot ? 'podcast' : 'podcast_' . $slot;
		$video_id = penalis_theme_parse_youtube_id( penalis_theme_opt( $prefix . '_youtube_id' ) );

		if ( '' === $video_id || isset( $seen_ids[ $video_id ] ) ) {
			continue;
		}

		$seen_ids[ $video_id ] = true;
		$title                 = trim( (string) penalis_theme_opt( $prefix . '_title' ) );
		if ( '' === $title ) {
			/* translators: %d: episode number */
			$title = sprintf( __( 'Episode %d', 'penalis-theme' ), $slot );
		}

		$encoded_id = rawurlencode( $video_id );
		$episodes[] = array(
			'id'       => $video_id,
			'title'    => $title,
			'duration' => trim( (string) penalis_theme_opt( $prefix . '_duration' ) ),
			'poster'   => sprintf( 'https://img.youtube.com/vi/%s/hqdefault.jpg', $encoded_id ),
			'thumb'    => sprintf( 'https://img.youtube.com/vi/%s/mqdefault.jpg', $encoded_id ),
		);
	}

	return $episodes;
}
