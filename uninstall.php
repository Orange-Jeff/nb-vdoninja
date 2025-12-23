<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package   VDO_Ninja_Shortcodes
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// Delete the plugin's settings from the options table.
delete_option( 'vdoninja_settings' );
