<?php
/**
 * Portable container wp-config.php for Nile Route on Coolify.
 *
 * Uses SQLite by default (with optional external MySQL/MariaDB via env vars),
 * respects reverse-proxy HTTPS headers (Coolify Traefik/Caddy), derives dynamic
 * site URLs when WP_HOME/WP_SITEURL are not pinned, and stores runtime salts outside Git.
 */

$nile_default_data_dir = is_dir( '/var/www/site-data' )
	? '/var/www/site-data'
	: ( dirname( __DIR__ ) . '/work/site-data' );
$nile_data_dir         = getenv( 'NILE_DATA_DIR' ) ?: $nile_default_data_dir;
if ( ! is_dir( $nile_data_dir ) ) {
	@mkdir( $nile_data_dir, 0775, true );
}

// Database configuration: SQLite by default, or MySQL/MariaDB when DB_ENGINE=mysql or WORDPRESS_DB_HOST is set.
$nile_db_engine = getenv( 'DB_ENGINE' ) ?: ( getenv( 'WORDPRESS_DB_HOST' ) ? 'mysql' : 'sqlite' );
define( 'DB_ENGINE', $nile_db_engine );
define( 'DB_PATH', getenv( 'DB_PATH' ) ?: ( $nile_data_dir . '/nile-route.sqlite' ) );
define( 'DB_NAME', getenv( 'DB_NAME' ) ?: ( getenv( 'WORDPRESS_DB_NAME' ) ?: 'nile_route' ) );
define( 'DB_USER', getenv( 'DB_USER' ) ?: ( getenv( 'WORDPRESS_DB_USER' ) ?: 'sqlite' ) );
define( 'DB_PASSWORD', getenv( 'DB_PASSWORD' ) ?: ( getenv( 'WORDPRESS_DB_PASSWORD' ) ?: '' ) );
define( 'DB_HOST', getenv( 'DB_HOST' ) ?: ( getenv( 'WORDPRESS_DB_HOST' ) ?: 'localhost' ) );
define( 'DB_CHARSET', getenv( 'DB_CHARSET' ) ?: 'utf8mb4' );
define( 'DB_COLLATE', getenv( 'DB_COLLATE' ) ?: '' );

if ( ! defined( 'WP_DEFAULT_THEME' ) ) {
	define( 'WP_DEFAULT_THEME', 'nile-route' );
}
if ( ! defined( 'FS_METHOD' ) ) {
	define( 'FS_METHOD', 'direct' );
}

// Respect reverse-proxy TLS termination (Coolify Traefik/Caddy).
if (
	( isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) && false !== stripos( (string) $_SERVER['HTTP_X_FORWARDED_PROTO'], 'https' ) )
	|| ( isset( $_SERVER['HTTP_X_FORWARDED_SSL'] ) && 'on' === strtolower( (string) $_SERVER['HTTP_X_FORWARDED_SSL'] ) )
	|| ( isset( $_SERVER['HTTP_X_FORWARDED_PORT'] ) && '443' === trim( explode( ',', (string) $_SERVER['HTTP_X_FORWARDED_PORT'] )[0] ) )
) {
	$_SERVER['HTTPS']       = 'on';
	$_SERVER['SERVER_PORT'] = 443;
} elseif ( isset( $_SERVER['HTTP_X_FORWARDED_PORT'] ) && '80' === trim( explode( ',', (string) $_SERVER['HTTP_X_FORWARDED_PORT'] )[0] ) ) {
	$_SERVER['SERVER_PORT'] = 80;
}

if ( ! function_exists( 'nile_route_env_origin' ) ) {
	function nile_route_env_origin( array $keys ): string {
		foreach ( $keys as $key ) {
			$raw = getenv( $key );
			if ( ! is_string( $raw ) || '' === trim( $raw ) ) {
				continue;
			}
			$first = trim( explode( ',', $raw )[0] );
			if ( '' === $first ) {
				continue;
			}
			if ( ! preg_match( '#^https?://#i', $first ) ) {
				$first = 'https://' . ltrim( $first, '/' );
			}
			return rtrim( $first, '/' );
		}
		return '';
	}
}

$nile_env_home    = getenv( 'WP_HOME' );
$nile_env_siteurl = getenv( 'WP_SITEURL' );
if ( is_string( $nile_env_home ) && '' !== trim( $nile_env_home ) ) {
	define( 'WP_HOME', rtrim( trim( $nile_env_home ), '/' ) );
}
if ( is_string( $nile_env_siteurl ) && '' !== trim( $nile_env_siteurl ) ) {
	define( 'WP_SITEURL', rtrim( trim( $nile_env_siteurl ), '/' ) );
}

if ( PHP_SAPI !== 'cli' ) {
	$nile_scheme   = ( ! empty( $_SERVER['HTTPS'] ) && 'off' !== $_SERVER['HTTPS'] ) ? 'https' : 'http';
	$nile_raw_host = $_SERVER['HTTP_X_FORWARDED_HOST'] ?? $_SERVER['HTTP_HOST'] ?? 'localhost';
	$nile_raw_host = trim( explode( ',', (string) $nile_raw_host )[0] );
	$nile_host     = preg_replace( '/[^A-Za-z0-9.\-:]/', '', $nile_raw_host );
	$nile_internal_port = getenv( 'PORT' );
	$nile_fwd_port      = isset( $_SERVER['HTTP_X_FORWARDED_PORT'] ) ? trim( explode( ',', (string) $_SERVER['HTTP_X_FORWARDED_PORT'] )[0] ) : '';
	$nile_is_proxied    = ( '' !== $nile_fwd_port ) || ! empty( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) || ! empty( $_SERVER['HTTP_X_FORWARDED_HOST'] );
	if ( in_array( $nile_fwd_port, array( '80', '443' ), true ) ) {
		$nile_host = preg_replace( '/:\d+$/', '', $nile_host );
	} elseif (
		is_string( $nile_internal_port )
		&& preg_match( '/^\d+$/', $nile_internal_port )
		&& ! in_array( $nile_internal_port, array( '80', '443' ), true )
		&& $nile_is_proxied
		&& $nile_fwd_port !== $nile_internal_port
	) {
		$nile_host = preg_replace( '/:' . preg_quote( $nile_internal_port, '/' ) . '$/', '', $nile_host );
	}
	if ( '' === $nile_host ) {
		$nile_host = 'localhost';
	}
	$_SERVER['HTTP_HOST'] = $nile_host;
	$nile_origin          = $nile_scheme . '://' . $nile_host;
	if ( ! defined( 'WP_HOME' ) ) {
		define( 'WP_HOME', $nile_origin );
	}
	if ( ! defined( 'WP_SITEURL' ) ) {
		define( 'WP_SITEURL', $nile_origin );
	}
} elseif ( PHP_SAPI === 'cli' && ( ! defined( 'WP_HOME' ) || ! defined( 'WP_SITEURL' ) ) ) {
	$nile_cli_origin = nile_route_env_origin(
		array( 'WP_HOME', 'WP_SITEURL', 'SITE_URL', 'SERVICE_URL_WORDPRESS', 'COOLIFY_URL', 'COOLIFY_FQDN', 'SERVICE_FQDN_WORDPRESS' )
	);
	if ( '' !== $nile_cli_origin ) {
		if ( ! defined( 'WP_HOME' ) ) {
			define( 'WP_HOME', $nile_cli_origin );
		}
		if ( ! defined( 'WP_SITEURL' ) ) {
			define( 'WP_SITEURL', $nile_cli_origin );
		}
	}
}

define( 'WP_ENVIRONMENT_TYPE', getenv( 'WP_ENVIRONMENT_TYPE' ) ?: 'production' );

// Runtime-generated salts persisted outside Git in NILE_DATA_DIR/.wp-salts.php.
$nile_salts_file  = $nile_data_dir . '/.wp-salts.php';
$nile_salt_names  = array(
	'AUTH_KEY',
	'SECURE_AUTH_KEY',
	'LOGGED_IN_KEY',
	'NONCE_KEY',
	'AUTH_SALT',
	'SECURE_AUTH_SALT',
	'LOGGED_IN_SALT',
	'NONCE_SALT',
);
if ( ! is_file( $nile_salts_file ) ) {
	$nile_salts_code = "<?php\n";
	foreach ( $nile_salt_names as $nile_key ) {
		$nile_env_val     = getenv( 'WP_' . $nile_key ) ?: getenv( $nile_key );
		$nile_val         = $nile_env_val ?: bin2hex( random_bytes( 32 ) );
		$nile_salts_code .= "if ( ! defined( '" . $nile_key . "' ) ) { define( '" . $nile_key . "', " . var_export( $nile_val, true ) . " ); }\n";
	}
	$nile_tmp_salts = $nile_salts_file . '.' . getmypid() . '.tmp';
	if ( false !== @file_put_contents( $nile_tmp_salts, $nile_salts_code, LOCK_EX ) ) {
		@chmod( $nile_tmp_salts, 0640 );
		@rename( $nile_tmp_salts, $nile_salts_file );
	}
}
if ( is_file( $nile_salts_file ) ) {
	require_once $nile_salts_file;
}
foreach ( $nile_salt_names as $nile_key ) {
	if ( ! defined( $nile_key ) ) {
		define( $nile_key, getenv( 'WP_' . $nile_key ) ?: ( getenv( $nile_key ) ?: bin2hex( random_bytes( 32 ) ) ) );
	}
}

$table_prefix = getenv( 'WP_TABLE_PREFIX' ) ?: 'wp_';

if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', filter_var( getenv( 'WP_DEBUG' ) ?: 'false', FILTER_VALIDATE_BOOLEAN ) );
}
if ( ! defined( 'WP_DEBUG_LOG' ) ) {
	define( 'WP_DEBUG_LOG', filter_var( getenv( 'WP_DEBUG_LOG' ) ?: 'false', FILTER_VALIDATE_BOOLEAN ) );
}
if ( ! defined( 'WP_DEBUG_DISPLAY' ) ) {
	define( 'WP_DEBUG_DISPLAY', filter_var( getenv( 'WP_DEBUG_DISPLAY' ) ?: 'false', FILTER_VALIDATE_BOOLEAN ) );
}

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
