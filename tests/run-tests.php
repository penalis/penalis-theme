<?php
/**
 * Standalone PHP unit tests for Penalis Theme contact-form security helpers.
 *
 * Run via: `php tests/run-tests.php`
 *
 * @package Penalis_Theme
 */

define( 'ABSPATH', __DIR__ . '/../' );

if ( ! defined( 'MINUTE_IN_SECONDS' ) ) {
	define( 'MINUTE_IN_SECONDS', 60 );
}
if ( ! defined( 'HOUR_IN_SECONDS' ) ) {
	define( 'HOUR_IN_SECONDS', 3600 );
}

$GLOBALS['penalis_theme_test_transients']            = array();
$GLOBALS['penalis_theme_test_transient_expirations'] = array();
$GLOBALS['penalis_theme_test_cache']                 = array();
$GLOBALS['penalis_theme_test_ext_cache']             = false;
$GLOBALS['penalis_theme_test_filters']               = array();
$GLOBALS['penalis_theme_test_mods']                  = array();

if ( ! class_exists( 'WP_Error' ) ) {
	class WP_Error {
		public $code;
		public $message;

		public function __construct( $code = '', $message = '' ) {
			$this->code    = (string) $code;
			$this->message = (string) $message;
		}

		public function get_error_code() {
			return $this->code;
		}
	}
}

if ( ! function_exists( 'is_wp_error' ) ) {
	function is_wp_error( $thing ) {
		return $thing instanceof WP_Error;
	}
}

if ( ! function_exists( '__' ) ) {
	function __( $text, $domain = 'default' ) {
		return (string) $text;
	}
}

if ( ! function_exists( 'add_action' ) ) {
	function add_action( $hook, $callback, $priority = 10, $args = 1 ) {
		return true;
	}
}

if ( ! function_exists( 'add_filter' ) ) {
	function add_filter( $hook, $callback, $priority = 10, $args = 1 ) {
		$GLOBALS['penalis_theme_test_filters'][ $hook ][ $priority ][] = $callback;
		return true;
	}
}

if ( ! function_exists( 'apply_filters' ) ) {
	function apply_filters( $hook, $value, ...$args ) {
		if ( empty( $GLOBALS['penalis_theme_test_filters'][ $hook ] ) ) {
			return $value;
		}
		ksort( $GLOBALS['penalis_theme_test_filters'][ $hook ] );
		foreach ( $GLOBALS['penalis_theme_test_filters'][ $hook ] as $callbacks ) {
			foreach ( $callbacks as $cb ) {
				$value = $cb( $value, ...$args );
			}
		}
		return $value;
	}
}

if ( ! function_exists( 'wp_unslash' ) ) {
	function wp_unslash( $value ) {
		return $value;
	}
}

if ( ! function_exists( 'sanitize_text_field' ) ) {
	function sanitize_text_field( $str ) {
		return trim( (string) $str );
	}
}

if ( ! function_exists( 'wp_hash' ) ) {
	function wp_hash( $data, $scheme = 'auth' ) {
		return hash_hmac( 'md5', (string) $data, 'test-key-' . $scheme );
	}
}

if ( ! function_exists( 'get_transient' ) ) {
	function get_transient( $name ) {
		return array_key_exists( $name, $GLOBALS['penalis_theme_test_transients'] )
			? $GLOBALS['penalis_theme_test_transients'][ $name ]
			: false;
	}
}

if ( ! function_exists( 'set_transient' ) ) {
	function set_transient( $name, $value, $expiration = 0 ) {
		$GLOBALS['penalis_theme_test_transients'][ $name ]            = $value;
		$GLOBALS['penalis_theme_test_transient_expirations'][ $name ] = (int) $expiration;
		return true;
	}
}

if ( ! function_exists( 'wp_using_ext_object_cache' ) ) {
	function wp_using_ext_object_cache() {
		return ! empty( $GLOBALS['penalis_theme_test_ext_cache'] );
	}
}

if ( ! function_exists( 'wp_cache_get' ) ) {
	function wp_cache_get( $key, $group = '' ) {
		$k = $group . ':' . $key;
		return array_key_exists( $k, $GLOBALS['penalis_theme_test_cache'] )
			? $GLOBALS['penalis_theme_test_cache'][ $k ]
			: false;
	}
}

if ( ! function_exists( 'wp_cache_add' ) ) {
	function wp_cache_add( $key, $data, $group = '', $expire = 0 ) {
		$k = $group . ':' . $key;
		if ( array_key_exists( $k, $GLOBALS['penalis_theme_test_cache'] ) ) {
			return false;
		}
		$GLOBALS['penalis_theme_test_cache'][ $k ] = $data;
		return true;
	}
}

if ( ! function_exists( 'wp_cache_incr' ) ) {
	function wp_cache_incr( $key, $offset = 1, $group = '' ) {
		$k = $group . ':' . $key;
		if ( ! array_key_exists( $k, $GLOBALS['penalis_theme_test_cache'] ) ) {
			return false;
		}
		$GLOBALS['penalis_theme_test_cache'][ $k ] = (int) $GLOBALS['penalis_theme_test_cache'][ $k ] + (int) $offset;
		return $GLOBALS['penalis_theme_test_cache'][ $k ];
	}
}

$GLOBALS['wpdb'] = new class() {
	public function prepare( $query, ...$args ) {
		return $query;
	}
	public function get_var( $query ) {
		return '1';
	}
};

if ( ! function_exists( 'get_theme_mod' ) ) {
	function get_theme_mod( $name, $default_value = false ) {
		return array_key_exists( $name, $GLOBALS['penalis_theme_test_mods'] )
			? $GLOBALS['penalis_theme_test_mods'][ $name ]
			: $default_value;
	}
}

if ( ! function_exists( 'wp_parse_url' ) ) {
	function wp_parse_url( $url, $component = -1 ) {
		return parse_url( $url, $component );
	}
}

if ( ! function_exists( 'wp_parse_str' ) ) {
	function wp_parse_str( $input_string, &$result ) {
		parse_str( (string) $input_string, $result );
	}
}

if ( ! function_exists( 'esc_url_raw' ) ) {
	function esc_url_raw( $url ) {
		return trim( (string) $url );
	}
}

if ( ! function_exists( 'rest_sanitize_boolean' ) ) {
	function rest_sanitize_boolean( $value ) {
		return (bool) $value;
	}
}

require_once __DIR__ . '/../inc/contact-form.php';
require_once __DIR__ . '/../inc/customizer.php';

$passed = 0;
$failed = 0;

function assert_true( $condition, $message ) {
	global $passed, $failed;
	if ( $condition ) {
		++$passed;
	} else {
		++$failed;
		fwrite( STDERR, "FAIL: {$message}\n" );
	}
}

function assert_same( $expected, $actual, $message ) {
	if ( $expected === $actual ) {
		assert_true( true, $message );
		return;
	}

	assert_true(
		false,
		sprintf( '%s (expected %s, got %s)', $message, var_export( $expected, true ), var_export( $actual, true ) )
	);
}

// 1. Header injection sanitization.
assert_same(
	'Halo Penalis Bcc: evil@example.com',
	penalis_theme_contact_clean_header_value( "Halo\r\nPenalis%0a%0dBcc: evil@example.com" ),
	'Strips CR/LF and URL-encoded newline sequences from single-line headers'
);

// 2. Client IP fallback & filter.
$_SERVER['REMOTE_ADDR'] = '198.51.100.12';
assert_same( '198.51.100.12', penalis_theme_contact_client_ip(), 'Accepts valid REMOTE_ADDR' );
$_SERVER['REMOTE_ADDR'] = 'not-an-ip';
assert_same( 'unknown', penalis_theme_contact_client_ip(), 'Rejects malformed REMOTE_ADDR to unknown' );

add_filter(
	'penalis_theme_contact_client_ip',
	static function () {
		return '203.0.113.99';
	}
);
assert_same( '203.0.113.99', penalis_theme_contact_client_ip(), 'Applies penalis_theme_contact_client_ip filter' );

// 3. Hybrid fixed-window rate limiter (transient fallback + fixed TTL + Redis object cache).
$GLOBALS['penalis_theme_test_ext_cache'] = false;
$rl_ip  = '198.51.100.55';
$rl_key = 'penalis_contact_rl_' . md5( $rl_ip );
assert_true( ! penalis_theme_contact_is_rate_limited( $rl_ip, 2, 60 ), 'Fresh IP is not rate limited' );
assert_true( penalis_theme_contact_consume_rate_limit( $rl_ip, 2, 60 ), 'Transient consume 1 succeeds' );
$first_state = get_transient( $rl_key );
$first_state['until'] = time() + 10;
set_transient( $rl_key, $first_state, 10 );
assert_true( penalis_theme_contact_consume_rate_limit( $rl_ip, 2, 60 ), 'Transient consume 2 succeeds' );
$second_state = get_transient( $rl_key );
assert_same( $first_state['until'], $second_state['until'], 'Fixed-window transient preserves original until timestamp' );
assert_true( $GLOBALS['penalis_theme_test_transient_expirations'][ $rl_key ] <= 10, 'Fixed-window transient does not extend TTL' );
assert_true( penalis_theme_contact_is_rate_limited( $rl_ip, 2, 60 ), 'Read-only check detects rate-limited IP' );
assert_true( ! penalis_theme_contact_consume_rate_limit( $rl_ip, 2, 60 ), 'Transient consume 3 is blocked' );

$GLOBALS['penalis_theme_test_ext_cache'] = true;
$redis_ip = '198.51.100.66';
assert_true( penalis_theme_contact_consume_rate_limit( $redis_ip, 2, 60 ), 'Object-cache consume 1 succeeds' );
assert_true( penalis_theme_contact_consume_rate_limit( $redis_ip, 2, 60 ), 'Object-cache consume 2 succeeds' );
assert_true( penalis_theme_contact_is_rate_limited( $redis_ip, 2, 60 ), 'Object-cache read-only check reflects limit' );
assert_true( ! penalis_theme_contact_consume_rate_limit( $redis_ip, 2, 60 ), 'Object-cache consume 3 is blocked' );

// 4. Signed timestamp token validation.
$bad_token = penalis_theme_contact_verify_timestamp( 'invalid' );
assert_true( is_wp_error( $bad_token ) && 'invalid_token' === $bad_token->get_error_code(), 'Rejects malformed timestamp token' );

$fresh_token = penalis_theme_contact_timestamp_token();
$too_fast    = penalis_theme_contact_verify_timestamp( $fresh_token );
assert_true( is_wp_error( $too_fast ) && 'too_fast' === $too_fast->get_error_code(), 'Rejects instant submission (<2s)' );

$tampered = ( time() - 10 ) . '.' . explode( '.', $fresh_token, 2 )[1];
$tamper_r = penalis_theme_contact_verify_timestamp( $tampered );
assert_true( is_wp_error( $tamper_r ) && 'invalid_token' === $tamper_r->get_error_code(), 'Rejects tampered timestamp signature' );

$valid_ts    = time() - 10;
$valid_token = $valid_ts . '.' . wp_hash( 'penalis_contact_ts:' . $valid_ts, 'nonce' );
assert_same( true, penalis_theme_contact_verify_timestamp( $valid_token ), 'Accepts valid elapsed timestamp token' );

$expired_ts    = time() - ( 13 * HOUR_IN_SECONDS );
$expired_token = $expired_ts . '.' . wp_hash( 'penalis_contact_ts:' . $expired_ts, 'nonce' );
$expired_r     = penalis_theme_contact_verify_timestamp( $expired_token );
assert_true( is_wp_error( $expired_r ) && 'expired_token' === $expired_r->get_error_code(), 'Rejects expired timestamp token' );

// 5. YouTube URL/ID parsing & podcast playlist collection.
assert_same( 'QcDiz_VK2gA', penalis_theme_parse_youtube_id( 'QcDiz_VK2gA' ), 'Accepts bare YouTube video ID' );
assert_same( 'QcDiz_VK2gA', penalis_theme_parse_youtube_id( 'https://www.youtube.com/watch?v=QcDiz_VK2gA&t=30s' ), 'Extracts ID from youtube.com/watch?v=' );
assert_same( 'QcDiz_VK2gA', penalis_theme_parse_youtube_id( 'https://m.youtube.com/watch?v=QcDiz_VK2gA' ), 'Extracts ID from mobile youtube.com/watch?v=' );
assert_same( 'QcDiz_VK2gA', penalis_theme_parse_youtube_id( 'https://youtu.be/QcDiz_VK2gA?si=abc123' ), 'Extracts ID from youtu.be short URL' );
assert_same( 'QcDiz_VK2gA', penalis_theme_parse_youtube_id( 'youtu.be/QcDiz_VK2gA' ), 'Extracts ID from schemeless youtu.be URL' );
assert_same( 'QcDiz_VK2gA', penalis_theme_parse_youtube_id( 'https://www.youtube.com/live/QcDiz_VK2gA?feature=share' ), 'Extracts ID from /live/ URL' );
assert_same( 'QcDiz_VK2gA', penalis_theme_parse_youtube_id( 'https://www.youtube.com/shorts/QcDiz_VK2gA' ), 'Extracts ID from /shorts/ URL' );
assert_same( 'QcDiz_VK2gA', penalis_theme_parse_youtube_id( 'https://www.youtube-nocookie.com/embed/QcDiz_VK2gA' ), 'Extracts ID from youtube-nocookie.com/embed/' );
assert_same( '', penalis_theme_parse_youtube_id( 'https://evil.example/watch?v=QcDiz_VK2gA' ), 'Rejects non-YouTube domain' );
assert_same( '', penalis_theme_parse_youtube_id( 'https://www.youtube.com/@penaliscom' ), 'Rejects channel URL without video ID' );
assert_same( '', penalis_theme_parse_youtube_id( 'bad id!' ), 'Rejects malformed ID string' );

assert_same(
	'https://www.youtube.com/@penaliscom',
	penalis_theme_sanitize_youtube_channel_url( 'https://www.youtube.com/@penaliscom' ),
	'Accepts valid YouTube channel URL'
);
assert_same(
	'',
	penalis_theme_sanitize_youtube_channel_url( 'https://evil.example/@penaliscom' ),
	'Rejects non-YouTube channel URL'
);
assert_same(
	'',
	penalis_theme_sanitize_youtube_channel_url( 'javascript:alert(1)' ),
	'Rejects javascript: scheme on channel URL'
);

$GLOBALS['penalis_theme_test_mods'] = array();
$default_episodes                   = penalis_theme_podcast_episodes();
assert_same( 1, count( $default_episodes ), 'Default theme mods produce 1 backward-compatible episode' );
assert_same( 'QcDiz_VK2gA', $default_episodes[0]['id'], 'Default slot 1 keeps existing YouTube ID' );

$GLOBALS['penalis_theme_test_mods'] = array(
	'penalis_podcast_title'        => 'Episode Satu',
	'penalis_podcast_youtube_id'   => 'https://youtu.be/AbCdEf12345',
	'penalis_podcast_duration'     => '53:12',
	'penalis_podcast_2_title'      => '',
	'penalis_podcast_2_youtube_id' => 'https://www.youtube.com/watch?v=ZyXwVu98765',
	'penalis_podcast_2_duration'   => '42:10',
	'penalis_podcast_3_title'      => 'Duplikat',
	'penalis_podcast_3_youtube_id' => 'AbCdEf12345',
	'penalis_podcast_4_title'      => 'Episode Empat',
	'penalis_podcast_4_youtube_id' => 'https://invalid.example/watch?v=Nope12345',
);
$multi_episodes = penalis_theme_podcast_episodes();
assert_same( 2, count( $multi_episodes ), 'Skips duplicate and invalid YouTube URLs across slots 1..4' );
assert_same( 'AbCdEf12345', $multi_episodes[0]['id'], 'Slot 1 parses full youtu.be URL' );
assert_same( 'Episode 2', $multi_episodes[1]['title'], 'Blank episode title falls back to Episode N' );
assert_same( '42:10', $multi_episodes[1]['duration'], 'Slot 2 keeps configured duration' );

echo sprintf( "Penalis Theme tests: %d passed, %d failed\n", $passed, $failed );
exit( $failed > 0 ? 1 : 0 );
