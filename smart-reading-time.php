<?php
/**
 * Plugin Name:       Smart Reading Time
 * Plugin URI:        https://github.com/asadujjamann/smart-reading-time
 * Description:       Displays estimated reading time on your posts. Customize words per minute, label, format, and position from Settings > Smart Reading Time.
 * Version:           1.0.0
 * Requires at least: 5.0
 * Requires PHP:      7.2
 * Author:            Asadujjaman
 * Author URI:        https://asadujjamann.github.io
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       smart-reading-time
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SRT_VERSION', '1.0.0' );
define( 'SRT_PATH', plugin_dir_path( __FILE__ ) );
define( 'SRT_URL', plugin_dir_url( __FILE__ ) );


if ( file_exists( SRT_PATH . 'includes/class-srt-core.php' ) ) {
    require_once SRT_PATH . 'includes/class-srt-core.php';
}
if ( file_exists( SRT_PATH . 'public/class-srt-frontend.php' ) ) {
    require_once SRT_PATH . 'public/class-srt-frontend.php';
}
if ( file_exists( SRT_PATH . 'admin/class-srt-admin.php' ) ) {
    require_once SRT_PATH . 'admin/class-srt-admin.php';
}


add_filter( 'plugin_action_links_' . plugin_basename(__FILE__), function( $links ) {
    $settings_link = '<a href="options-general.php?page=srt-settings">Settings</a>';
    array_unshift( $links, $settings_link );
    return $links;
});


/**
 * Bootstrap the plugin on plugins_loaded.
 */
function srt_init() {
	load_plugin_textdomain(
		'smart-reading-time',
		false,
		dirname( plugin_basename( __FILE__ ) ) . '/languages'
	);

	new SRT_Frontend();

	if ( is_admin() ) {
		new SRT_Admin();
	}
}
add_action( 'plugins_loaded', 'srt_init' );
