<?php
/*
Plugin Name: Disable Successful Update Emails
Description: Disables auto-update emails for core, plugins, and themes unless an update fails (or a core update is marked critical).
Version: 1.0.1
Author: Localboost
Author URI: https://localboost.com/
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

GitHub Plugin URI: joethomas/disable-successful-update-emails
Primary Branch: main

*/

defined( 'ABSPATH' ) || exit;

/**
 * Core: only suppress the "success" email. Keep WordPress' default for others.
 *
 * @param bool  $send        Whether to send the email.
 * @param string $type       'success' | 'fail' | 'manual' | 'critical'.
 * @param object $core_update
 * @param mixed  $result
 * @return bool
 */
function joe_dsue_disable_successful_core_update_emails( $send, $type, $core_update, $result ) {
	if ( 'success' === $type ) {
		return false; // suppress success notices
	}
	return $send; // defer to WP/default for fail/critical/manual
}
add_filter( 'auto_core_update_send_email', 'joe_dsue_disable_successful_core_update_emails', 10, 4 );

/**
 * Plugins/Themes: send email only if any update failed; otherwise suppress.
 *
 * @param bool  $send
 * @param array $update_results Array of results; each ->result is true or WP_Error.
 * @return bool
 */
function joe_dsue_send_only_on_failure_for_plugins_themes( $send, $update_results = null ) {
	if ( is_array( $update_results ) ) {
		foreach ( $update_results as $update_result ) {
			// If any item failed (usually a WP_Error), send the email.
			if ( true !== $update_result->result ) {
				return true;
			}
		}
	}
	// All successes (or nothing ran): suppress.
	return false;
}
add_filter( 'auto_plugin_update_send_email', 'joe_dsue_send_only_on_failure_for_plugins_themes', 10, 2 );
add_filter( 'auto_theme_update_send_email',  'joe_dsue_send_only_on_failure_for_plugins_themes', 10, 2 );

// Uncomment to disable the post-run summary email entirely.
// add_filter( 'automatic_updates_send_debug_email', '__return_false' );
