<?php
/**
 * Plugin Name:       Make it Static Publisher
 * Plugin URI:        https://github.com/driedel/make-it-static-publisher
 * Description:       Publishes your WordPress site as a static site via an external Make it Static API service (scrapes, optimizes assets, uploads to S3, optionally invalidates CloudFront).
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      8.1
 * Author:            Danilo Riedel
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       make-it-static-publisher
 * Domain Path:       /languages
 *
 * @package MakeItStatic
 */

defined( 'ABSPATH' ) || exit;

define( 'MISPUB_VERSION', '1.0.0' );
define( 'MISPUB_PLUGIN_FILE', __FILE__ );
define( 'MISPUB_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'MISPUB_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once MISPUB_PLUGIN_DIR . 'includes/class-mis-plugin.php';

/**
 * Runs on plugin activation: creates the jobs table and schedules the poller.
 */
function mispub_activate(): void {
	if ( class_exists( 'MISPUB_Job_Store' ) ) {
		MISPUB_Job_Store::install();
	}
	if ( class_exists( 'MISPUB_Poller' ) ) {
		MISPUB_Poller::activate();
	}
}
register_activation_hook( __FILE__, 'mispub_activate' );

/**
 * Runs on plugin deactivation: stops the poller and any pending publish event.
 */
function mispub_deactivate(): void {
	if ( class_exists( 'MISPUB_Poller' ) ) {
		MISPUB_Poller::deactivate();
	}
	wp_clear_scheduled_hook( 'mispub_run_publish' );
}
register_deactivation_hook( __FILE__, 'mispub_deactivate' );

MISPUB_Plugin::instance();
