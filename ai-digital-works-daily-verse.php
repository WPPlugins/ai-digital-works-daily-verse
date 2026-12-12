<?php
/**
 * Plugin Name:       AI Digital Works Daily Verse
 * Description:       Shows a different Bible verse every day from a built-in list of 400 public-domain verses (KJV or WEB). No external services, cache-friendly. Shortcode, block and widget.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            AI Digital Works
 * Author URI:        https://aidigitalworks.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       ai-digital-works-daily-verse
 * Domain Path:       /languages
 *
 * @package AIDigitalWorksDailyVerse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AIDWDV_VERSION', '1.0.0' );
define( 'AIDWDV_FILE', __FILE__ );
define( 'AIDWDV_DIR', plugin_dir_path( __FILE__ ) );
define( 'AIDWDV_URL', plugin_dir_url( __FILE__ ) );

require_once AIDWDV_DIR . 'includes/functions.php';
require_once AIDWDV_DIR . 'includes/class-aidwdv-widget.php';
require_once AIDWDV_DIR . 'includes/settings.php';

add_action( 'init', 'aidwdv_init' );
add_action( 'widgets_init', 'aidwdv_register_widget' );
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'aidwdv_action_links' );
