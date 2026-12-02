<?php // phpcs:ignore WordPress.Files.FileName.InvalidClassFileName -- File name intentionally keeps the class-mis-* pattern (keep-list); the wp.org prefix rule applies to symbols, not file names.
/**
 * Core plugin bootstrap.
 *
 * @package MakeItStatic
 */

defined( 'ABSPATH' ) || exit;

/**
 * Loads all plugin classes and wires their hooks.
 */
final class MISPUB_Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var MISPUB_Plugin|null
	 */
	private static ?MISPUB_Plugin $instance = null;

	/**
	 * Returns the singleton instance.
	 *
	 * @return MISPUB_Plugin
	 */
	public static function instance(): MISPUB_Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Requires class files and hooks bootstrap into plugins_loaded.
	 */
	private function __construct() {
		$this->load_dependencies();
		add_action( 'plugins_loaded', array( $this, 'init' ) );
	}

	/**
	 * Loads every component class file.
	 */
	private function load_dependencies(): void {
		$files = array(
			'class-mis-settings.php',
			'class-mis-signer.php',
			'class-mis-api-client.php',
			'class-mis-job-store.php',
			'class-mis-poller.php',
			'class-mis-publisher.php',
			'class-mis-post-ui.php',
			'class-mis-admin.php',
		);

		foreach ( $files as $file ) {
			$path = MISPUB_PLUGIN_DIR . 'includes/' . $file;
			if ( file_exists( $path ) ) {
				require_once $path;
			}
		}
	}

	/**
	 * Calls each component's register() method once its class is available.
	 */
	public function init(): void {
		$components = array(
			'MISPUB_Settings',
			'MISPUB_Publisher',
			'MISPUB_Poller',
			'MISPUB_Admin',
			'MISPUB_Post_UI',
		);

		foreach ( $components as $class ) {
			if ( class_exists( $class ) && is_callable( array( $class, 'register' ) ) ) {
				call_user_func( array( $class, 'register' ) );
			}
		}
	}
}
