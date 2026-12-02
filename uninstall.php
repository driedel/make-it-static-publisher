<?php
/**
 * Cleans up all plugin data on uninstall.
 *
 * @package MakeItStatic
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

/**
 * Removes plugin data for a single site.
 */
function mispub_uninstall_site(): void {
	global $wpdb;

	delete_option( 'mispub_settings' );
	delete_transient( 'mispub_pending_publish' );
	delete_transient( 'mispub_followup_publish' );

	wp_clear_scheduled_hook( 'mispub_poll_jobs' );
	wp_clear_scheduled_hook( 'mispub_run_publish' );

	// Table name is built from the prefix only; dbDelta-created, safe to drop.
	$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}mispub_jobs" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange -- Uninstall cleanup; the table is derived from $wpdb->prefix only and dropping the plugin's own table is the expected behavior.
}

if ( is_multisite() ) {
	$mispub_site_ids = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);

	foreach ( $mispub_site_ids as $mispub_site_id ) {
		switch_to_blog( (int) $mispub_site_id );
		mispub_uninstall_site();
		restore_current_blog();
	}
} else {
	mispub_uninstall_site();
}
