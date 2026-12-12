<?php
/**
 * Uninstall: remove plugin options.
 *
 * @package AIDigitalWorksDailyVerse
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Delete this plugin's options for the current site.
 */
function aidwdv_uninstall_site() {
	delete_option( 'aidwdv_settings' );
	delete_option( 'widget_aidwdv_daily_verse' );
}

if ( is_multisite() ) {
	$aidwdv_site_ids = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);
	foreach ( $aidwdv_site_ids as $aidwdv_site_id ) {
		switch_to_blog( $aidwdv_site_id );
		aidwdv_uninstall_site();
		restore_current_blog();
	}
} else {
	aidwdv_uninstall_site();
}
