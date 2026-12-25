<?php
defined( 'ABSPATH' ) || exit;

function greendiz_consent_version(): string {
	$settings = greendiz_get_settings();
	$page_id  = url_to_postid( $settings['analytics_consent_url'] );
	if ( ! $page_id || 'publish' !== get_post_status( $page_id ) ) {
		return '';
	}
	$modified = get_post_modified_time( 'U', true, $page_id );
	return 'v1-' . $settings['yandex_metrika_id'] . '-' . $page_id . '-' . (int) $modified;
}

function greendiz_setup_consent_log(): void {
	global $wpdb;
	if ( '1' !== get_option( 'greendiz_consent_schema' ) ) {
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table = $wpdb->prefix . 'greendiz_consent';
		dbDelta( "CREATE TABLE $table (
			receipt char(36) NOT NULL,
			revision varchar(100) NOT NULL,
			granted_at datetime NOT NULL,
			expires_at datetime NOT NULL,
			revoked_at datetime DEFAULT NULL,
			PRIMARY KEY  (receipt),
			KEY expiry (expires_at)
		) {$wpdb->get_charset_collate()};" );
		if ( $wpdb->last_error ) {
			return;
		}
		update_option( 'greendiz_consent_schema', '1' );
	}
	if ( ! wp_next_scheduled( 'greendiz_clean_consent_log' ) ) {
		wp_schedule_event( time() + DAY_IN_SECONDS, 'daily', 'greendiz_clean_consent_log' );
	}
}
add_action( 'init', 'greendiz_setup_consent_log' );
add_action( 'switch_theme', static function () {
	wp_clear_scheduled_hook( 'greendiz_clean_consent_log' );
} );
add_action( 'greendiz_clean_consent_log', static function () {
	global $wpdb;
	$cutoff = gmdate( 'Y-m-d H:i:s', time() - 30 * DAY_IN_SECONDS );
	$wpdb->query( $wpdb->prepare(
		"DELETE FROM {$wpdb->prefix}greendiz_consent WHERE expires_at < %s OR revoked_at < %s",
		$cutoff, $cutoff
	) );
} );

function greendiz_record_consent( WP_REST_Request $request ) {
	global $wpdb;
	$table = $wpdb->prefix . 'greendiz_consent';
	$data  = $request->get_json_params();
	$now   = gmdate( 'Y-m-d H:i:s' );
	if ( 'revoke' === ( $data['action'] ?? '' ) && wp_is_uuid( $data['receipt'] ?? '', 4 ) ) {
		$result = $wpdb->update( $table, array( 'revoked_at' => $now ), array(
			'receipt'    => $data['receipt'],
			'revoked_at' => null,
		) );
		if ( false !== $result ) {
			return new WP_REST_Response( array( 'revoked' => true ), 200, array( 'Cache-Control' => 'no-store' ) );
		}
	} elseif ( 'grant' === ( $data['action'] ?? '' ) && ! empty( greendiz_get_settings()['yandex_metrika_id'] )
		&& ! empty( $data['version'] ) && greendiz_consent_version() === $data['version'] ) {
		// Short-lived rate limit. No IP addresses in consent records.
		$key = 'gd_limit_' . wp_hash( $_SERVER['REMOTE_ADDR'] ?? '' );
		$count = (int) get_transient( $key );
		if ( $count >= 30 ) {
			return new WP_Error( 'limit', 'Повторите позже.', array( 'status' => 429 ) );
		}
		set_transient( $key, $count + 1, MINUTE_IN_SECONDS );
		$receipt = wp_generate_uuid4();
		$result  = $wpdb->query( $wpdb->prepare(
			"INSERT INTO $table (receipt, revision, granted_at, expires_at) VALUES (%s, %s, %s, DATE_ADD(%s, INTERVAL 6 MONTH))",
			$receipt, $data['version'], $now, $now
		) );
		if ( 1 === $result ) {
			return new WP_REST_Response( array( 'receipt' => $receipt ), 201, array( 'Cache-Control' => 'no-store' ) );
		}
	} else {
		return new WP_Error( 'invalid_choice', 'Обновите страницу.', array( 'status' => 400 ) );
	}
	return new WP_Error( 'log_unavailable', 'Не удалось сохранить выбор.', array( 'status' => 503 ) );
}

add_action( 'rest_api_init', static function () {
	register_rest_route( 'greendiz/v1', '/consent', array(
		'methods'             => 'POST',
		'permission_callback' => static function ( WP_REST_Request $request ): bool {
			$home   = wp_parse_url( home_url() );
			$origin = $home['scheme'] . '://' . $home['host'] . ( isset( $home['port'] ) ? ':' . $home['port'] : '' );
			return get_http_origin() === $origin
				&& $request->is_json_content_type() && strlen( $request->get_body() ) <= 512;
		},
		'callback'            => 'greendiz_record_consent',
	) );
} );
