<?php
/**
 * Plugin Name:       Yoctobe WhatsApp
 * Plugin URI:        https://github.com/yoctobe/yoctobe-whatsapp
 * Description:       WhatsApp panel built to convert. The visitor picks what they need, WhatsApp opens with the message already written and a reference code, and the assistant on your business number takes it from there. English and French, with presets for Yoctobe, Promed HIS, Prolab LIS and BlackFlow.
 * Version:           1.0.2
 * Requires at least: 6.1
 * Requires PHP:      7.4
 * Author:            Yoctobe
 * Author URI:        https://yoctobe.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       yoctobe-whatsapp
 * Update URI:        https://github.com/yoctobe/yoctobe-whatsapp
 *
 * The QR code is drawn with qrcode-generator by Kazuhiko Arase (MIT licence, see assets/qr.js).
 */
defined( 'ABSPATH' ) || exit;

if ( defined( 'YWA_VER' ) ) {
	return;
}
define( 'YWA_VER', '1.0.2' );
define( 'YWA_FILE', __FILE__ );
define( 'YWA_DIR', plugin_dir_path( __FILE__ ) );
define( 'YWA_URL', plugin_dir_url( __FILE__ ) );

require YWA_DIR . 'inc/settings.php';
require YWA_DIR . 'inc/update.php';
require YWA_DIR . 'inc/admin.php';
require YWA_DIR . 'inc/front.php';
require YWA_DIR . 'inc/abilities.php';

register_activation_hook( __FILE__, 'ywa_activate' );
register_deactivation_hook( __FILE__, 'ywa_purge_cache' );
