<?php
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;
global $wpdb;
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE 'ywa\_%' OR option_name LIKE '\_transient\_ywa\_%' OR option_name LIKE '\_transient\_timeout\_ywa\_%'" ); // phpcs:ignore
wp_clear_scheduled_hook( 'ywa_update_check' );
