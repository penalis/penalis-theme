<?php
/**
 * Native Contact Form backend handler (`template-contact.php`).
 *
 * Sends contact emails via `wp_mail()` (compatible with FluentSMTP / Zoho Mail)
 * with nonce verification, honeypot, signed minimum-time trap, transient IP rate
 * limiting, optional Turnstile verification, strict MIME/extension attachment
 * validation, and immediate cleanup of temporary uploaded files.
 *
 * @package Penalis_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Contact form upload and rate-limit configuration.
 *
 * @return array<string,mixed>
 */
function penalis_theme_contact_config() {
	return array(
		'max_files'         => 3,
		'max_file_size'     => 5 * 1024 * 1024,  // 5 MB per file.
		'max_total_size'    => 10 * 1024 * 1024, // 10 MB total raw (~13.3 MB Base64).
		'min_submit_sec'    => 2,
		'max_token_age_sec' => 12 * HOUR_IN_SECONDS,
		'rate_limit_max'    => 5,
		'rate_limit_window' => 15 * MINUTE_IN_SECONDS,
		'allowed_mimes'     => array(
			'pdf'          => 'application/pdf',
			'doc'          => 'application/msword',
			'docx'         => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
			'jpg|jpeg|jpe' => 'image/jpeg',
			'png'          => 'image/png',
			'webp'         => 'image/webp',
			'txt'          => 'text/plain',
			'zip'          => 'application/zip',
		),
		'allowed_exts'      => array( 'pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'webp', 'txt', 'zip' ),
	);
}

/**
 * Whether the contact form should use the configured Turnstile integration.
 *
 * @return bool
 */
function penalis_theme_contact_turnstile_enabled() {
	return function_exists( 'cfturnstile_field_show' )
		&& function_exists( 'cfturnstile_check' )
		&& '' !== trim( (string) get_option( 'cfturnstile_key', '' ) )
		&& '' !== trim( (string) get_option( 'cfturnstile_secret', '' ) )
		&& 'no' !== get_option( 'cfturnstile_tested' )
		&& ( ! function_exists( 'cfturnstile_whitelisted' ) || ! cfturnstile_whitelisted() )
		&& ! apply_filters( 'cfturnstile_widget_disable', false ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Third-party Simple Cloudflare Turnstile hook.
}

/**
 * Let contact.js reset its CAPTCHA after the AJAX request settles.
 *
 * @param string $selectors Form selectors already excluded from automatic reset.
 * @return string
 */
function penalis_theme_contact_turnstile_skip_auto_reset( $selectors ) {
	return $selectors ? $selectors . ', #pn-contact-form' : '#pn-contact-form';
}
add_filter( 'cfturnstile_token_refresh_skip_forms', 'penalis_theme_contact_turnstile_skip_auto_reset' );

/**
 * Verify the contact form's CAPTCHA with Simple Cloudflare Turnstile.
 *
 * @return bool
 */
function penalis_theme_contact_verify_turnstile() {
	if ( ! penalis_theme_contact_turnstile_enabled() ) {
		return true;
	}

	// The plugin also reads these POST fields directly for its outage policies.
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- Caller verifies contact form nonce before invoking Turnstile verification.
	foreach ( array( 'cf-turnstile-response', 'cfturnstile_failsafe', 'g-recaptcha-response' ) as $field ) {
		if ( isset( $_POST[ $field ] ) && ! is_string( $_POST[ $field ] ) ) {
			return false;
		}
	}

	$token    = isset( $_POST['cf-turnstile-response'] ) ? sanitize_text_field( wp_unslash( $_POST['cf-turnstile-response'] ) ) : '';
	$failsafe = isset( $_POST['cfturnstile_failsafe'] ) ? sanitize_text_field( wp_unslash( $_POST['cfturnstile_failsafe'] ) ) : '';
	// phpcs:enable WordPress.Security.NonceVerification.Missing
	if ( '' === $token && ! in_array( $failsafe, array( 'allow', 'recaptcha' ), true ) ) {
		return false;
	}

	$result = cfturnstile_check( $token, 'penalis-contact' );
	return true === ( $result['success'] ?? false );
}

/**
 * Emit no-cache headers on the Contact page so WP Super Cache never caches
 * stale nonces or signed timestamp tokens.
 *
 * @return void
 */
function penalis_theme_contact_nocache_headers() {
	if ( is_admin() || ! is_page_template( 'template-contact.php' ) ) {
		return;
	}

	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- WP Super Cache constant.
	}

	if ( ! headers_sent() ) {
		nocache_headers();
		header( 'Cache-Control: no-store, private', true );
	}
}
add_action( 'template_redirect', 'penalis_theme_contact_nocache_headers', 1 );

/**
 * Generate a signed timestamp token for minimum-time spam protection.
 *
 * @return string Format "<unix_ts>.<hmac>".
 */
function penalis_theme_contact_timestamp_token() {
	$ts  = time();
	$sig = wp_hash( 'penalis_contact_ts:' . $ts, 'nonce' );

	return $ts . '.' . $sig;
}

/**
 * Verify a signed timestamp token.
 *
 * @param string $token Raw token from POST.
 * @return true|WP_Error
 */
function penalis_theme_contact_verify_timestamp( $token ) {
	$cfg   = penalis_theme_contact_config();
	$parts = explode( '.', trim( (string) $token ), 2 );
	if ( 2 !== count( $parts ) || ! ctype_digit( $parts[0] ) ) {
		return new WP_Error( 'invalid_token', __( 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.', 'penalis-theme' ) );
	}

	$ts       = (int) $parts[0];
	$expected = wp_hash( 'penalis_contact_ts:' . $ts, 'nonce' );
	if ( ! hash_equals( $expected, $parts[1] ) ) {
		return new WP_Error( 'invalid_token', __( 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.', 'penalis-theme' ) );
	}

	$elapsed = time() - $ts;
	if ( $elapsed < (int) $cfg['min_submit_sec'] ) {
		return new WP_Error( 'too_fast', __( 'Pengiriman terlalu cepat. Tunggu beberapa detik lalu coba kirim ulang.', 'penalis-theme' ) );
	}

	if ( $elapsed > (int) $cfg['max_token_age_sec'] ) {
		return new WP_Error( 'expired_token', __( 'Sesi formulir sudah kedaluwarsa. Muat ulang halaman lalu coba lagi.', 'penalis-theme' ) );
	}

	return true;
}

/**
 * Resolve client IP safely for rate limiting.
 *
 * Reuses Penalis Platform's trusted-proxy IP resolver when available, falling
 * back to validated REMOTE_ADDR otherwise.
 *
 * @return string
 */
function penalis_theme_contact_client_ip() {
	$ip = '';

	if ( class_exists( 'Penalis_Rate_Limiter' ) && method_exists( 'Penalis_Rate_Limiter', 'client_ip' ) ) {
		$ip = (string) Penalis_Rate_Limiter::client_ip();
	} else {
		$remote = isset( $_SERVER['REMOTE_ADDR'] ) ? trim( sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) ) : '';
		$ip     = false !== filter_var( $remote, FILTER_VALIDATE_IP ) ? $remote : '';
	}

	$ip = '' !== $ip ? $ip : 'unknown';

	return (string) apply_filters( 'penalis_theme_contact_client_ip', $ip );
}

/**
 * Whether an external object cache with atomic increment primitives is active.
 *
 * @return bool
 */
function penalis_theme_contact_use_ext_cache() {
	return function_exists( 'wp_using_ext_object_cache' )
		&& wp_using_ext_object_cache()
		&& function_exists( 'wp_cache_get' )
		&& function_exists( 'wp_cache_add' )
		&& function_exists( 'wp_cache_incr' );
}

/**
 * Run a callback under a per-key MySQL advisory lock on the transient fallback path.
 *
 * @param string   $key      Rate-limit key.
 * @param callable $callback Critical section callback.
 * @return mixed
 */
function penalis_theme_contact_with_lock( $key, callable $callback ) {
	global $wpdb;

	$can_lock  = is_object( $wpdb ) && method_exists( $wpdb, 'get_var' ) && method_exists( $wpdb, 'prepare' );
	$lock_name = substr( 'penalis_contact_rl_' . md5( (string) $key ), 0, 64 );
	$acquired  = false;

	if ( $can_lock ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Atomic MySQL advisory lock for rate limiter.
		$acquired = '1' === (string) $wpdb->get_var(
			$wpdb->prepare( 'SELECT GET_LOCK( %s, %d )', $lock_name, 2 )
		);
	}

	try {
		return $callback();
	} finally {
		if ( $acquired ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Atomic MySQL advisory lock release.
			$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK( %s )', $lock_name ) );
		}
	}
}

/**
 * Read-only check whether the client IP has already exceeded the contact rate limit.
 *
 * @param string $ip     Client IP.
 * @param int    $limit  Maximum attempts per window.
 * @param int    $window Window duration in seconds.
 * @return bool
 */
function penalis_theme_contact_is_rate_limited( $ip, $limit, $window ) {
	$limit  = (int) $limit;
	$window = max( 1, (int) $window );
	$key    = 'penalis_contact_rl_' . md5( (string) $ip );

	if ( $limit <= 0 ) {
		return true;
	}

	if ( penalis_theme_contact_use_ext_cache() ) {
		$cache_key = $key . '_' . intdiv( time(), $window );
		return (int) wp_cache_get( $cache_key, 'penalis_contact_rl' ) >= $limit;
	}

	$row = get_transient( $key );
	$now = time();

	if ( ! is_array( $row ) || ! isset( $row['count'], $row['until'] ) || (int) $row['until'] <= $now ) {
		return false;
	}

	return (int) $row['count'] >= $limit;
}

/**
 * Atomically check and consume one contact submission slot in a fixed window.
 *
 * @param string $ip     Client IP.
 * @param int    $limit  Maximum attempts per window.
 * @param int    $window Window duration in seconds.
 * @return bool True if allowed and consumed, false when rate-limited.
 */
function penalis_theme_contact_consume_rate_limit( $ip, $limit, $window ) {
	$limit  = (int) $limit;
	$window = max( 1, (int) $window );
	$key    = 'penalis_contact_rl_' . md5( (string) $ip );

	if ( $limit <= 0 ) {
		return false;
	}

	if ( penalis_theme_contact_use_ext_cache() ) {
		$cache_key = $key . '_' . intdiv( time(), $window );
		if ( (int) wp_cache_get( $cache_key, 'penalis_contact_rl' ) >= $limit ) {
			return false;
		}

		wp_cache_add( $cache_key, 0, 'penalis_contact_rl', $window + 1 );
		$new_count = (int) wp_cache_incr( $cache_key, 1, 'penalis_contact_rl' );

		return $new_count <= $limit;
	}

	return (bool) penalis_theme_contact_with_lock(
		$key,
		static function () use ( $key, $limit, $window ) {
			$now = time();
			$row = get_transient( $key );

			if ( ! is_array( $row ) || ! isset( $row['count'], $row['until'] ) || (int) $row['until'] <= $now ) {
				$row = array(
					'count' => 0,
					'until' => $now + $window,
				);
			}

			if ( (int) $row['count'] >= $limit ) {
				return false;
			}

			++$row['count'];
			set_transient( $key, $row, max( 1, (int) $row['until'] - $now ) );

			return true;
		}
	);
}

/**
 * Strip line breaks from single-line header/subject inputs to prevent header injection.
 *
 * @param string $value Raw string.
 * @return string
 */
function penalis_theme_contact_clean_header_value( $value ) {
	$cleaned = str_replace( array( "\r", "\n", '%0a', '%0d' ), ' ', (string) $value );
	return trim( preg_replace( '/\s+/', ' ', $cleaned ) );
}

/**
 * Normalize PHP's multi-file `$_FILES['attachments']` structure into a flat list.
 *
 * @param array<string,mixed> $files_entry Raw `$_FILES['attachments']`.
 * @return array<int,array<string,mixed>>
 */
function penalis_theme_contact_normalize_files( array $files_entry ) {
	if ( empty( $files_entry['name'] ) ) {
		return array();
	}

	if ( ! is_array( $files_entry['name'] ) ) {
		if ( UPLOAD_ERR_NO_FILE === (int) $files_entry['error'] ) {
			return array();
		}
		return array( $files_entry );
	}

	$normalized = array();
	$count      = count( $files_entry['name'] );

	for ( $i = 0; $i < $count; $i++ ) {
		$error = isset( $files_entry['error'][ $i ] ) ? (int) $files_entry['error'][ $i ] : UPLOAD_ERR_NO_FILE;
		if ( UPLOAD_ERR_NO_FILE === $error ) {
			continue;
		}
		$normalized[] = array(
			'name'     => isset( $files_entry['name'][ $i ] ) ? (string) $files_entry['name'][ $i ] : '',
			'type'     => isset( $files_entry['type'][ $i ] ) ? (string) $files_entry['type'][ $i ] : '',
			'tmp_name' => isset( $files_entry['tmp_name'][ $i ] ) ? (string) $files_entry['tmp_name'][ $i ] : '',
			'error'    => $error,
			'size'     => isset( $files_entry['size'][ $i ] ) ? (int) $files_entry['size'][ $i ] : 0,
		);
	}

	return $normalized;
}

/**
 * Validate and stage uploaded attachments into an isolated temp directory.
 *
 * @param array<int,array<string,mixed>> $files Normalized file entries.
 * @return array{dir:string,files:string[],names:string[]}|WP_Error
 */
function penalis_theme_contact_stage_attachments( array $files ) {
	$result = array(
		'dir'   => '',
		'files' => array(),
		'names' => array(),
	);

	if ( empty( $files ) ) {
		return $result;
	}

	$cfg = penalis_theme_contact_config();
	if ( count( $files ) > (int) $cfg['max_files'] ) {
		return new WP_Error(
			'too_many_files',
			sprintf(
				/* translators: %d: max files */
				__( 'Maksimal %d file lampiran dalam sekali kirim.', 'penalis-theme' ),
				(int) $cfg['max_files']
			)
		);
	}

	$total_size = 0;
	$validated  = array();

	foreach ( $files as $file ) {
		if ( UPLOAD_ERR_OK !== (int) $file['error'] ) {
			return new WP_Error( 'upload_error', __( 'Gagal memproses salah satu file lampiran. Pastikan ukurannya tidak melebihi batas.', 'penalis-theme' ) );
		}

		$tmp_name = (string) $file['tmp_name'];
		if ( '' === $tmp_name || ! is_uploaded_file( $tmp_name ) || ! is_readable( $tmp_name ) ) {
			return new WP_Error( 'upload_invalid', __( 'File lampiran tidak valid.', 'penalis-theme' ) );
		}

		$size = (int) filesize( $tmp_name );
		if ( $size <= 0 ) {
			return new WP_Error( 'upload_empty', __( 'File lampiran kosong tidak dapat dikirim.', 'penalis-theme' ) );
		}

		if ( $size > (int) $cfg['max_file_size'] ) {
			return new WP_Error( 'file_too_large', __( 'Ukuran setiap file lampiran maksimal 5 MB.', 'penalis-theme' ) );
		}

		$total_size += $size;
		if ( $total_size > (int) $cfg['max_total_size'] ) {
			return new WP_Error( 'total_too_large', __( 'Total ukuran semua lampiran maksimal 10 MB.', 'penalis-theme' ) );
		}

		$safe_name = sanitize_file_name( (string) $file['name'] );
		if ( '' === $safe_name ) {
			return new WP_Error( 'invalid_filename', __( 'Nama file lampiran tidak valid.', 'penalis-theme' ) );
		}

		$check = wp_check_filetype_and_ext( $tmp_name, $safe_name, $cfg['allowed_mimes'] );
		$ext   = isset( $check['ext'] ) ? strtolower( (string) $check['ext'] ) : '';
		$type  = isset( $check['type'] ) ? (string) $check['type'] : '';

		// Some ZIP files report application/x-zip-compressed; normalize safely when extension is zip.
		if ( '' === $ext || '' === $type || ! in_array( $ext, $cfg['allowed_exts'], true ) ) {
			return new WP_Error(
				'invalid_file_type',
				sprintf(
					/* translators: %s: filename */
					__( 'Format file "%s" tidak didukung. Gunakan PDF, DOC/DOCX, JPG, PNG, WEBP, TXT, atau ZIP.', 'penalis-theme' ),
					$safe_name
				)
			);
		}

		$validated[] = array(
			'tmp_name' => $tmp_name,
			'name'     => $safe_name,
		);
	}

	$temp_dir = trailingslashit( get_temp_dir() ) . 'penalis-contact-' . wp_generate_password( 12, false, false );
	if ( ! wp_mkdir_p( $temp_dir ) ) {
		return new WP_Error( 'temp_dir_failed', __( 'Gagal menyiapkan lampiran sementara di server.', 'penalis-theme' ) );
	}

	$result['dir'] = $temp_dir;
	$used_names    = array();

	foreach ( $validated as $index => $item ) {
		$filename = $item['name'];
		if ( isset( $used_names[ strtolower( $filename ) ] ) ) {
			$filename = ( $index + 1 ) . '-' . $filename;
		}
		$used_names[ strtolower( $filename ) ] = true;

		$dest = trailingslashit( $temp_dir ) . $filename;
		// phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		if ( ! @move_uploaded_file( $item['tmp_name'], $dest ) ) {
			penalis_theme_contact_cleanup_attachments( $result );
			return new WP_Error( 'move_failed', __( 'Gagal memproses file lampiran.', 'penalis-theme' ) );
		}

		$result['files'][] = $dest;
		$result['names'][] = $filename;
	}

	return $result;
}

/**
 * Delete all staged temporary attachment files and their containing directory.
 *
 * @param array{dir:string,files:string[],names:string[]} $staged Staged attachment data.
 * @return void
 */
function penalis_theme_contact_cleanup_attachments( array $staged ) {
	if ( ! empty( $staged['files'] ) ) {
		foreach ( $staged['files'] as $path ) {
			if ( is_string( $path ) && file_exists( $path ) ) {
				wp_delete_file( $path );
			}
		}
	}

	if ( ! empty( $staged['dir'] ) && is_dir( $staged['dir'] ) ) {
		// phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, WordPress.WP.AlternativeFunctions.file_system_operations_rmdir
		@rmdir( $staged['dir'] );
	}
}

/**
 * Handle AJAX contact form submissions from `template-contact.php`.
 *
 * @return void
 */
function penalis_theme_handle_contact_submit() {
	if ( ! headers_sent() ) {
		nocache_headers();
		header( 'Cache-Control: no-store, private', true );
	}

	if ( 'POST' !== strtoupper( isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '' ) ) {
		wp_send_json_error( array( 'message' => __( 'Metode permintaan tidak valid.', 'penalis-theme' ) ), 405 );
	}

	if ( ! check_ajax_referer( 'penalis_contact_submit', 'nonce', false ) ) {
		wp_send_json_error(
			array( 'message' => __( 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.', 'penalis-theme' ) ),
			403
		);
	}

	// Silent success when honeypot is filled by bots.
	$honeypot = isset( $_POST['website_url'] ) ? trim( (string) wp_unslash( $_POST['website_url'] ) ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	if ( '' !== $honeypot ) {
		wp_send_json_success(
			array( 'message' => __( 'Terima kasih! Pesan kamu sudah berhasil dikirim ke redaksi Penalis.', 'penalis-theme' ) )
		);
	}

	$ts_token = isset( $_POST['ts_token'] ) ? sanitize_text_field( wp_unslash( $_POST['ts_token'] ) ) : '';
	$ts_check = penalis_theme_contact_verify_timestamp( $ts_token );
	if ( is_wp_error( $ts_check ) ) {
		wp_send_json_error( array( 'message' => $ts_check->get_error_message() ), 400 );
	}

	$cfg       = penalis_theme_contact_config();
	$client_ip = penalis_theme_contact_client_ip();
	if ( penalis_theme_contact_is_rate_limited( $client_ip, (int) $cfg['rate_limit_max'], (int) $cfg['rate_limit_window'] ) ) {
		wp_send_json_error(
			array( 'message' => __( 'Kamu sudah mengirim beberapa pesan dalam waktu singkat. Mohon tunggu 15 menit sebelum mengirim pesan lagi.', 'penalis-theme' ) ),
			429
		);
	}

	$name    = isset( $_POST['nama'] ) ? penalis_theme_contact_clean_header_value( sanitize_text_field( wp_unslash( $_POST['nama'] ) ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$subject = isset( $_POST['subject'] ) ? penalis_theme_contact_clean_header_value( sanitize_text_field( wp_unslash( $_POST['subject'] ) ) ) : '';
	$message = isset( $_POST['pesan'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['pesan'] ) ) ) : '';

	if ( mb_strlen( $name ) < 2 || mb_strlen( $name ) > 120 ) {
		wp_send_json_error( array( 'message' => __( 'Nama wajib diisi (2–120 karakter).', 'penalis-theme' ) ), 400 );
	}

	if ( '' === $email || ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Alamat email tidak valid.', 'penalis-theme' ) ), 400 );
	}

	if ( mb_strlen( $subject ) < 3 || mb_strlen( $subject ) > 180 ) {
		wp_send_json_error( array( 'message' => __( 'Subject wajib diisi (3–180 karakter).', 'penalis-theme' ) ), 400 );
	}

	if ( mb_strlen( $message ) < 10 || mb_strlen( $message ) > 5000 ) {
		wp_send_json_error( array( 'message' => __( 'Pesan wajib diisi (minimal 10 karakter, maksimal 5.000 karakter).', 'penalis-theme' ) ), 400 );
	}

	if ( ! penalis_theme_contact_verify_turnstile() ) {
		wp_send_json_error(
			array( 'message' => __( 'Verifikasi keamanan gagal. Silakan coba lagi.', 'penalis-theme' ) ),
			403
		);
	}

	$raw_files = isset( $_FILES['attachments'] ) && is_array( $_FILES['attachments'] ) ? $_FILES['attachments'] : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$files     = penalis_theme_contact_normalize_files( $raw_files );
	$staged    = penalis_theme_contact_stage_attachments( $files );
	if ( is_wp_error( $staged ) ) {
		wp_send_json_error( array( 'message' => $staged->get_error_message() ), 400 );
	}

	$recipient = sanitize_email( (string) penalis_theme_opt( 'footer_email' ) );
	if ( '' === $recipient || ! is_email( $recipient ) ) {
		$recipient = sanitize_email( (string) get_option( 'admin_email' ) );
	}

	$mail_subject = sprintf( '[Kontak Penalis] %s', $subject );
	$safe_reply   = str_replace( array( '"', '<', '>' ), '', $name );
	$headers      = array(
		'Content-Type: text/plain; charset=UTF-8',
		sprintf( 'Reply-To: %s <%s>', $safe_reply, $email ),
	);

	$body_lines = array(
		$message,
		'',
		'--',
		sprintf( 'Nama pengirim : %s', $name ),
		sprintf( 'Email pengirim: %s', $email ),
	);
	if ( ! empty( $staged['names'] ) ) {
		$body_lines[] = sprintf( 'Lampiran (%d)  : %s', count( $staged['names'] ), implode( ', ', $staged['names'] ) );
	}
	$body_lines[] = sprintf( 'Dikirim dari halaman Kontak %s. Balas email ini untuk menghubungi pengirim secara langsung.', home_url( '/' ) );

	if ( ! penalis_theme_contact_consume_rate_limit( $client_ip, (int) $cfg['rate_limit_max'], (int) $cfg['rate_limit_window'] ) ) {
		penalis_theme_contact_cleanup_attachments( $staged );
		wp_send_json_error(
			array( 'message' => __( 'Kamu sudah mengirim beberapa pesan dalam waktu singkat. Mohon tunggu 15 menit sebelum mengirim pesan lagi.', 'penalis-theme' ) ),
			429
		);
	}

	$sent = false;
	try {
		$sent = wp_mail( $recipient, $mail_subject, implode( "\n", $body_lines ), $headers, $staged['files'] );
	} finally {
		penalis_theme_contact_cleanup_attachments( $staged );
	}

	if ( ! $sent ) {
		wp_send_json_error(
			array(
				'message' => __( 'Maaf, email gagal dikirim saat ini. Kamu bisa menghubungi kami langsung lewat WhatsApp atau email di samping.', 'penalis-theme' ),
			),
			500
		);
	}

	wp_send_json_success(
		array(
			'message'  => __( 'Terima kasih! Pesan kamu sudah berhasil dikirim. Tim Penalis akan membalas melalui email yang kamu cantumkan.', 'penalis-theme' ),
			'ts_token' => penalis_theme_contact_timestamp_token(),
		)
	);
}
add_action( 'wp_ajax_penalis_contact_submit', 'penalis_theme_handle_contact_submit' );
add_action( 'wp_ajax_nopriv_penalis_contact_submit', 'penalis_theme_handle_contact_submit' );
