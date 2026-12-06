<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package Diviflow_Mega_Menu_Builder
 */

// If uninstall not called from WordPress, exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Clean up plugin options.
delete_option( 'diviflow_mm_settings' );
