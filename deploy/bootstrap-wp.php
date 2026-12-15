<?php
/**
 * Idempotent CLI bootstrapper for Nile Route WordPress (SQLite or MySQL).
 *
 * Ensures SQLite database tables exist (installing only if empty), provisions required
 * admin accounts, enforces active theme, enables pretty permalinks (/%postname%/) and
 * flushes rewrite rules, optionally updates admin credentials via WP_ADMIN_PASSWORD,
 * and syncs live Coolify origin URLs when configured.
 */

if ( PHP_SAPI !== 'cli' ) {
	http_response_code( 403 );
	exit( "CLI only\n" );
}

if ( ! defined( 'WP_HTTP_BLOCK_EXTERNAL' ) ) {
	define( 'WP_HTTP_BLOCK_EXTERNAL', true );
}
@set_time_limit( 120 );

$wp_root = ( isset( $argv[1] ) && '' !== $argv[1] ) ? $argv[1] : getenv( 'NILE_WP_ROOT' );
if ( ! $wp_root || ! is_dir( $wp_root ) ) {
	$candidate_html = '/var/www/html';
	$candidate_site = dirname( __DIR__ ) . '/site';
	$wp_root        = is_file( $candidate_html . '/wp-load.php' ) ? $candidate_html : $candidate_site;
}
if ( isset( $argv[2] ) && '' !== $argv[2] && ! getenv( 'NILE_DATA_DIR' ) ) {
	putenv( 'NILE_DATA_DIR=' . $argv[2] );
}

if ( ! is_file( $wp_root . '/wp-load.php' ) ) {
	fwrite( STDERR, "Could not locate WordPress root.\n" );
	exit( 1 );
}

$_SERVER['HTTP_HOST']      = $_SERVER['HTTP_HOST'] ?? 'localhost';
$_SERVER['REQUEST_URI']    = $_SERVER['REQUEST_URI'] ?? '/';
$_SERVER['SERVER_NAME']    = $_SERVER['SERVER_NAME'] ?? 'localhost';
$_SERVER['REQUEST_METHOD'] = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ( ! function_exists( 'wp_new_blog_notification' ) ) {
	function wp_new_blog_notification( $blog_title, $blog_url, $user_id, $password ) {}
}

$data_dir     = getenv( 'NILE_DATA_DIR' ) ?: ( is_dir( '/var/www/site-data' ) ? '/var/www/site-data' : dirname( __DIR__ ) . '/work/site-data' );
$db_engine    = getenv( 'DB_ENGINE' ) ?: ( getenv( 'WORDPRESS_DB_HOST' ) ? 'mysql' : 'sqlite' );
$db_path      = getenv( 'DB_PATH' ) ?: ( $data_dir . '/nile-route.sqlite' );
$table_prefix = getenv( 'WP_TABLE_PREFIX' ) ?: 'wp_';

$already_installed = false;
if ( 'sqlite' === $db_engine ) {
	if ( is_file( $db_path ) && filesize( $db_path ) > 0 && class_exists( 'PDO' ) ) {
		try {
			$pdo = new PDO( 'sqlite:' . $db_path );
			$tbl = $pdo->query( "SELECT name FROM sqlite_master WHERE type='table' AND name=" . $pdo->quote( $table_prefix . 'options' ) );
			if ( $tbl && false !== $tbl->fetchColumn() ) {
				$already_installed = true;
			}
			$pdo = null;
		} catch ( Throwable $e ) {
			$already_installed = false;
		}
	}
} else {
	$already_installed = true;
}

if ( ! $already_installed ) {
	define( 'WP_INSTALLING', true );
}

require_once $wp_root . '/wp-load.php';

if ( ! function_exists( 'nile_route_sync_origin_urls' ) && is_file( __DIR__ . '/mu-nile-route-url.php' ) ) {
	require_once __DIR__ . '/mu-nile-route-url.php';
}

if ( ! function_exists( 'nile_route_force_admin_account' ) ) {
	function nile_route_force_admin_account( string $username, string $email, string $password_hash, string $marker_option ): void {
		global $wpdb;

		$existing = get_user_by( 'login', $username );
		if ( get_option( $marker_option ) === '1' && $existing ) {
			return;
		}

		if ( ! $existing ) {
			$target_email = email_exists( $email ) ? ( $username . '+admin@nilerou.com' ) : $email;
			$user_id      = wp_insert_user(
				array(
					'user_login'   => $username,
					'user_pass'    => wp_generate_password( 32, true, true ),
					'user_email'   => $target_email,
					'display_name' => $username,
					'role'         => 'administrator',
				)
			);
			if ( is_wp_error( $user_id ) ) {
				fwrite( STDERR, "Failed to create admin user {$username}: " . $user_id->get_error_message() . "\n" );
				return;
			}
			$existing = get_user_by( 'id', $user_id );
		}

		if ( $existing ) {
			$existing->set_role( 'administrator' );
			$wpdb->update(
				$wpdb->users,
				array( 'user_pass' => $password_hash ),
				array( 'ID' => (int) $existing->ID )
			);
			clean_user_cache( $existing->ID );
			update_option( $marker_option, '1', false );
		}
	}
}

if ( 'sqlite' === ( defined( 'DB_ENGINE' ) ? DB_ENGINE : 'mysql' ) ) {
	$sqlite_dir = dirname( DB_PATH );
	if ( ! is_dir( $sqlite_dir ) ) {
		@mkdir( $sqlite_dir, 0775, true );
	}
	if ( ! is_file( $sqlite_dir . '/.htaccess' ) ) {
		@file_put_contents( $sqlite_dir . '/.htaccess', "DENY FROM ALL\n" );
	}
	if ( ! is_file( $sqlite_dir . '/index.php' ) ) {
		@file_put_contents( $sqlite_dir . '/index.php', "<?php // Silence is golden.\n" );
	}
}

if ( ! $already_installed ) {
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$admin_user        = getenv( 'WP_ADMIN_USER' ) ?: 'nileroute';
	$admin_email       = getenv( 'WP_ADMIN_EMAIL' ) ?: 'ashrafmoon2000@gmail.com';
	$password_from_env = ( false !== getenv( 'WP_ADMIN_PASSWORD' ) && '' !== getenv( 'WP_ADMIN_PASSWORD' ) );
	$admin_pass        = $password_from_env ? getenv( 'WP_ADMIN_PASSWORD' ) : wp_generate_password( 24, false );

	wp_install( 'Nile Route', $admin_user, $admin_email, true, '', $admin_pass );

	if ( ! $password_from_env ) {
		$cred_file = $data_dir . '/ADMIN-INITIAL-LOGIN.txt';
		$cred_text = "Nile Route WordPress initial admin login\nUser: {$admin_user}\nPassword: {$admin_pass}\nLogin URL: /wp-admin/\n";
		@file_put_contents( $cred_file, $cred_text, LOCK_EX );
		@chmod( $cred_file, 0600 );
		fwrite( STDOUT, "=== Nile Route initial admin login (generated) ===\nUser: {$admin_user}\nPassword: {$admin_pass}\n===================================================\n" );
	}
}

nile_route_force_admin_account(
	'ashraf',
	'ashraf@nilerou.com',
	'$wp$2y$10$bGzwXr4SLwkI/cqWf0PzieUrb1i53E1P2WLfDnmJxtIcT8ZX040oK',
	'nile_route_ashraf_admin_v1'
);

$env_admin_pass = getenv( 'WP_ADMIN_PASSWORD' );
if ( $already_installed && false !== $env_admin_pass && '' !== $env_admin_pass ) {
	$admin_user  = getenv( 'WP_ADMIN_USER' ) ?: 'nileroute';
	$admin_email = getenv( 'WP_ADMIN_EMAIL' ) ?: 'ashrafmoon2000@gmail.com';
	$existing    = get_user_by( 'login', $admin_user );
	if ( $existing ) {
		wp_set_password( $env_admin_pass, $existing->ID );
		$existing->set_role( 'administrator' );
		if ( $existing->user_email !== $admin_email && ! email_exists( $admin_email ) ) {
			wp_update_user(
				array(
					'ID'         => $existing->ID,
					'user_email' => $admin_email,
				)
			);
		}
	} else {
		$new_id = wp_create_user( $admin_user, $env_admin_pass, $admin_email );
		if ( ! is_wp_error( $new_id ) ) {
			$new_user = new WP_User( $new_id );
			$new_user->set_role( 'administrator' );
		}
	}
}

if ( get_option( 'stylesheet' ) !== 'nile-route' ) {
	switch_theme( 'nile-route' );
}

if ( 'sqlite' === ( defined( 'DB_ENGINE' ) ? DB_ENGINE : 'mysql' ) ) {
	$active_plugins = get_option( 'active_plugins', array() );
	if ( ! is_array( $active_plugins ) ) {
		$active_plugins = array();
	}
	if ( ! in_array( 'sqlite-database-integration/load.php', $active_plugins, true ) && is_file( WP_PLUGIN_DIR . '/sqlite-database-integration/load.php' ) ) {
		$active_plugins[] = 'sqlite-database-integration/load.php';
		update_option( 'active_plugins', $active_plugins );
	}
}

if ( ! $already_installed ) {
	$theme_importer = get_template_directory() . '/inc/demo-importer.php';
	if ( is_file( $theme_importer ) ) {
		require_once get_template_directory() . '/inc/content.php';
		require_once $theme_importer;
		if ( function_exists( 'nile_route_register_content' ) ) {
			nile_route_register_content();
		}
		if ( function_exists( 'nile_route_run_demo_import' ) ) {
			wp_set_current_user( 1 );
			nile_route_run_demo_import();
		}
	}
}

$home_page = get_page_by_path( 'home', OBJECT, 'page' );
if ( $home_page && get_option( 'show_on_front' ) !== 'page' ) {
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', (int) $home_page->ID );
}

if ( get_option( 'nile_route_destinations_seeded_v1' ) !== '1' && function_exists( 'nile_route_seed_default_destinations_if_empty' ) ) {
	nile_route_seed_default_destinations_if_empty();
	update_option( 'nile_route_destinations_seeded_v1', '1', false );
}

$needs_rewrite_flush = false;
if ( ! get_option( 'permalink_structure' ) ) {
	update_option( 'permalink_structure', '/%postname%/' );
	$needs_rewrite_flush = true;
}
if ( empty( get_option( 'rewrite_rules' ) ) ) {
	$needs_rewrite_flush = true;
}
if ( $needs_rewrite_flush ) {
	if ( function_exists( 'nile_route_register_content' ) ) {
		nile_route_register_content();
	}
	global $wp_rewrite;
	$wp_rewrite->set_permalink_structure( '/%postname%/' );
	flush_rewrite_rules( false );
}

if ( function_exists( 'nile_route_env_origin' ) && function_exists( 'nile_route_sync_origin_urls' ) ) {
	$origin = nile_route_env_origin(
		array( 'WP_HOME', 'WP_SITEURL', 'SITE_URL', 'SERVICE_URL_WORDPRESS', 'COOLIFY_URL', 'COOLIFY_FQDN', 'SERVICE_FQDN_WORDPRESS' )
	);
	if ( '' !== $origin ) {
		nile_route_sync_origin_urls( $origin );
	}
}

exit( 0 );
