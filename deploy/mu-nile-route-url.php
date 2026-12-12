<?php
/**
 * Must-use plugin to normalize local dev URLs (http://localhost:4367) to the live Coolify origin.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function nile_route_is_local_host( string $origin ): bool {
	$host = strtolower( (string) wp_parse_url( $origin, PHP_URL_HOST ) );
	return '' === $host || in_array( $host, array( 'localhost', '127.0.0.1', '::1' ), true );
}

function nile_route_replace_origin_value( $value, string $old_origin, string $new_origin ) {
	if ( is_string( $value ) ) {
		return str_replace( $old_origin, $new_origin, $value );
	}
	if ( is_array( $value ) ) {
		foreach ( $value as $k => $v ) {
			$value[ $k ] = nile_route_replace_origin_value( $v, $old_origin, $new_origin );
		}
		return $value;
	}
	if ( is_object( $value ) ) {
		foreach ( get_object_vars( $value ) as $prop => $v ) {
			$value->$prop = nile_route_replace_origin_value( $v, $old_origin, $new_origin );
		}
		return $value;
	}
	return $value;
}

function nile_route_sync_origin_urls( string $target_origin ): void {
	global $wpdb;

	$target_origin = rtrim( trim( $target_origin ), '/' );
	if ( '' === $target_origin || ! preg_match( '#^https?://#i', $target_origin ) || nile_route_is_local_host( $target_origin ) ) {
		return;
	}

	$last_origin = rtrim( (string) get_option( 'nile_route_last_origin', '' ), '/' );
	$db_siteurl  = rtrim( (string) $wpdb->get_var( "SELECT option_value FROM {$wpdb->options} WHERE option_name = 'siteurl' LIMIT 1" ), '/' );
	$db_home     = rtrim( (string) $wpdb->get_var( "SELECT option_value FROM {$wpdb->options} WHERE option_name = 'home' LIMIT 1" ), '/' );

	$old_origins = array_unique(
		array_filter(
			array( 'http://localhost:4367', $last_origin, $db_siteurl, $db_home ),
			static function ( $origin ) use ( $target_origin ) {
				return '' !== $origin && $origin !== $target_origin && preg_match( '#^https?://#i', $origin );
			}
		)
	);

	foreach ( $old_origins as $old_origin ) {
		$like = '%' . $wpdb->esc_like( $old_origin ) . '%';

		$options = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT option_id, option_name, option_value FROM {$wpdb->options} WHERE option_value LIKE %s",
				$like
			)
		);
		foreach ( (array) $options as $row ) {
			$decoded = maybe_unserialize( $row->option_value );
			$updated = nile_route_replace_origin_value( $decoded, $old_origin, $target_origin );
			$encoded = maybe_serialize( $updated );
			if ( $encoded !== $row->option_value ) {
				$wpdb->update(
					$wpdb->options,
					array( 'option_value' => $encoded ),
					array( 'option_id' => (int) $row->option_id )
				);
			}
		}

		foreach ( array( $wpdb->postmeta, $wpdb->termmeta ) as $meta_table ) {
			$meta_rows = $wpdb->get_results(
				$wpdb->prepare(
					"SELECT meta_id, meta_value FROM {$meta_table} WHERE meta_value LIKE %s",
					$like
				)
			);
			foreach ( (array) $meta_rows as $row ) {
				$decoded = maybe_unserialize( $row->meta_value );
				$updated = nile_route_replace_origin_value( $decoded, $old_origin, $target_origin );
				$encoded = maybe_serialize( $updated );
				if ( $encoded !== $row->meta_value ) {
					$wpdb->update(
						$meta_table,
						array( 'meta_value' => $encoded ),
						array( 'meta_id' => (int) $row->meta_id )
					);
				}
			}
		}

		$post_rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT ID, guid, post_content, post_excerpt FROM {$wpdb->posts} WHERE guid LIKE %s OR post_content LIKE %s OR post_excerpt LIKE %s",
				$like,
				$like,
				$like
			)
		);
		foreach ( (array) $post_rows as $row ) {
			$new_guid    = str_replace( $old_origin, $target_origin, (string) $row->guid );
			$new_content = str_replace( $old_origin, $target_origin, (string) $row->post_content );
			$new_excerpt = str_replace( $old_origin, $target_origin, (string) $row->post_excerpt );
			if ( $new_guid !== $row->guid || $new_content !== $row->post_content || $new_excerpt !== $row->post_excerpt ) {
				$wpdb->update(
					$wpdb->posts,
					array(
						'guid'         => $new_guid,
						'post_content' => $new_content,
						'post_excerpt' => $new_excerpt,
					),
					array( 'ID' => (int) $row->ID )
				);
			}
		}
	}

	if ( $db_siteurl !== $target_origin ) {
		$wpdb->update( $wpdb->options, array( 'option_value' => $target_origin ), array( 'option_name' => 'siteurl' ) );
	}
	if ( $db_home !== $target_origin ) {
		$wpdb->update( $wpdb->options, array( 'option_value' => $target_origin ), array( 'option_name' => 'home' ) );
	}

	if ( $last_origin !== $target_origin ) {
		update_option( 'nile_route_last_origin', $target_origin, true );
	}

	wp_cache_flush();
}

add_action(
	'init',
	static function (): void {
		if ( PHP_SAPI === 'cli' || wp_installing() ) {
			return;
		}
		$origin = rtrim( home_url(), '/' );
		if ( nile_route_is_local_host( $origin ) ) {
			return;
		}
		$last = rtrim( (string) get_option( 'nile_route_last_origin', '' ), '/' );
		if ( $last === $origin ) {
			return;
		}

		$data_dir  = defined( 'DB_PATH' ) ? dirname( DB_PATH ) : sys_get_temp_dir();
		$lock_file = @fopen( $data_dir . '/.url-sync.lock', 'c+' );
		if ( $lock_file ) {
			@flock( $lock_file, LOCK_EX );
			if ( rtrim( (string) get_option( 'nile_route_last_origin', '' ), '/' ) !== $origin ) {
				nile_route_sync_origin_urls( $origin );
			}
			@flock( $lock_file, LOCK_UN );
			@fclose( $lock_file );
		} else {
			nile_route_sync_origin_urls( $origin );
		}
	},
	1
);
