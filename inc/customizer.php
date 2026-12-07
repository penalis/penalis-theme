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
		'ga4_measurement_id' => 'G-GZCZ2HDCER',
		'footer_about'       => 'Platform pegiat literasi yang membawa semangat kebermanfaatan dengan memberi inspirasi dan gagasan melalui karya tulis yang dirayakan.',
		'footer_phone'       => '+62 897-7797-650',
		'footer_email'       => 'admin@penalis.com',
		'footer_copyright'   => 'Copyright © 2021-{year} Penalis Komunitas Seni',
		'footer_subcopy'     => 'All Rights Reserved',
		'show_footer_badges' => true,
		'podcast_heading'    => 'Penalis Podcast',
		'podcast_title'      => 'Dua Generasi, Satu Resah Perihal Puisi dan Kehidupan',
		'podcast_youtube_id' => 'QcDiz_VK2gA',
		'podcast_duration'   => '53:12',
	);

	$default = array_key_exists( $key, $defaults ) ? $defaults[ $key ] : '';

	return get_theme_mod( 'penalis_' . $key, $default );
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

	// Section: Homepage Podcast.
	$wp_customize->add_section(
		'penalis_podcast_section',
		array(
			'title' => __( 'Beranda: Penalis Podcast', 'penalis-theme' ),
			'panel' => 'penalis_theme_panel',
		)
	);

	$podcast_fields = array(
		'podcast_heading'    => array( 'Judul Seksi', 'text' ),
		'podcast_title'      => array( 'Judul Episode', 'text' ),
		'podcast_youtube_id' => array( 'YouTube Video ID (contoh: QcDiz_VK2gA)', 'text' ),
		'podcast_duration'   => array( 'Durasi (contoh: 53:12)', 'text' ),
	);

	foreach ( $podcast_fields as $key => $meta ) {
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
				'label'   => $meta[0],
				'section' => 'penalis_podcast_section',
				'type'    => $meta[1],
			)
		);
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
		'footer_email'     => array( 'Email Redaksi', 'email', 'sanitize_email' ),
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
}
add_action( 'customize_register', 'penalis_theme_customize_register' );
