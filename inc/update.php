<?php
/**
 * Updates from GitHub. The site reads the version number of the published plugin about once an hour. When it is newer,
 * WordPress's own updater downloads and installs it. Nothing has to be uploaded to the site.
 */
defined( 'ABSPATH' ) || exit;

defined( 'YWA_REPO' ) || define( 'YWA_REPO', 'yoctobe/yoctobe-whatsapp' );

function ywa_latest( $fresh = false ) {
	$v = $fresh ? false : get_transient( 'ywa_latest' );
	if ( false === $v ) {
		$url = apply_filters( 'ywa_update_version_url', 'https://raw.githubusercontent.com/' . YWA_REPO . '/main/yoctobe-whatsapp.php' );
		$r   = wp_remote_get( $url, array( 'timeout' => 10, 'limit_response_size' => 4096 ) );
		$v   = 200 === wp_remote_retrieve_response_code( $r ) && preg_match( '/^ \* Version:\s*(\d+(?:\.\d+){1,3})\s*$/m', wp_remote_retrieve_body( $r ), $m ) ? $m[1] : '';
		set_transient( 'ywa_latest', $v, $v ? 30 * MINUTE_IN_SECONDS : 10 * MINUTE_IN_SECONDS );
	}
	return $v;
}

add_filter( 'update_plugins_github.com', function ( $update, $data, $file ) {
	if ( plugin_basename( YWA_FILE ) !== $file ) {
		return $update;
	}
	$v = ywa_latest();
	return $v ? array(
		'slug'         => dirname( $file ),
		'version'      => $v,
		'url'          => 'https://github.com/' . YWA_REPO,
		'package'      => apply_filters( 'ywa_update_package_url', 'https://github.com/' . YWA_REPO . '/archive/refs/heads/main.zip', $v ),
		'requires'     => '6.1',
		'requires_php' => '7.4',
	) : $update;
}, 10, 3 );

add_filter( 'auto_update_plugin', function ( $on, $item ) {
	return isset( $item->plugin ) && plugin_basename( YWA_FILE ) === $item->plugin ? true : $on;
}, 10, 2 );

/** GitHub names the folder after the branch. Keep the folder this site already uses, and refuse a wrong or older package. */
add_filter( 'upgrader_source_selection', function ( $source, $remote, $upgrader, $extra = array() ) {
	global $wp_filesystem;
	if ( is_wp_error( $source ) || empty( $extra['plugin'] ) || plugin_basename( YWA_FILE ) !== $extra['plugin'] || ! $wp_filesystem ) {
		return $source;
	}
	$main = trailingslashit( $source ) . 'yoctobe-whatsapp.php';
	$code = $wp_filesystem->exists( $main ) ? (string) $wp_filesystem->get_contents( $main ) : '';
	if ( ! preg_match( '/^ \* Version:\s*(\d+(?:\.\d+){1,3})\s*$/m', $code, $m ) || ! $wp_filesystem->exists( trailingslashit( $source ) . 'inc/front.php' ) ) {
		return new WP_Error( 'ywa_package', 'The downloaded package is not Yoctobe WhatsApp.' );
	}
	if ( version_compare( $m[1], YWA_VER, '<' ) ) {
		return new WP_Error( 'ywa_stale', 'The downloaded package is older than the installed version.' );
	}
	$want = trailingslashit( $remote ) . dirname( $extra['plugin'] );
	if ( untrailingslashit( $source ) !== $want ) {
		if ( ! $wp_filesystem->move( untrailingslashit( $source ), $want, true ) ) {
			return new WP_Error( 'ywa_folder', 'The package folder could not be renamed.' );
		}
		$source = trailingslashit( $want );
	}
	return $source;
}, 20, 4 );

add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'ywa_update_check' ) ) {
		wp_schedule_event( time() + wp_rand( 60, 900 ), 'hourly', 'ywa_update_check' );
	}
} );
register_deactivation_hook( YWA_FILE, function () {
	wp_clear_scheduled_hook( 'ywa_update_check' );
} );

add_action( 'ywa_update_check', 'ywa_self_update' );
function ywa_self_update() {
	$v = ywa_latest( true );
	if ( ! $v || ! version_compare( $v, YWA_VER, '>' ) ) {
		return;
	}
	require_once ABSPATH . 'wp-admin/includes/admin.php';
	require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
	delete_site_transient( 'update_plugins' );
	wp_update_plugins();
	$list = get_site_transient( 'update_plugins' );
	$file = plugin_basename( YWA_FILE );
	if ( empty( $list->response[ $file ] ) ) {
		return;
	}
	if ( ! WP_Upgrader::create_lock( 'ywa_update', 10 * MINUTE_IN_SECONDS ) ) {
		return;
	}
	$done = ( new WP_Automatic_Updater() )->update( 'plugin', $list->response[ $file ] );
	WP_Upgrader::release_lock( 'ywa_update' );
	update_option( 'ywa_update_log', gmdate( 'Y-m-d H:i' ) . ' UTC: ' . YWA_VER . ' to ' . $v . ': ' . ( $done && ! is_wp_error( $done ) ? 'installed' : ( is_wp_error( $done ) ? $done->get_error_message() : 'not installed' ) ), false );
}

/** Address to call right after a release, so the site does not wait for the hourly check. At most one check a minute. */
add_action( 'rest_api_init', function () {
	register_rest_route( 'ywa/v1', '/update', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function () {
			if ( ! get_transient( 'ywa_ping' ) ) {
				set_transient( 'ywa_ping', 1, MINUTE_IN_SECONDS );
				wp_schedule_single_event( time() - 1, 'ywa_update_check', array( 'ping' ) );
				spawn_cron();
			}
			$r = new WP_REST_Response( array( 'installed' => YWA_VER, 'last' => (string) get_option( 'ywa_update_log', '' ) ) );
			$r->header( 'Cache-Control', 'no-store' );
			$r->header( 'X-LiteSpeed-Cache-Control', 'no-cache' );
			return $r;
		},
	) );
} );
