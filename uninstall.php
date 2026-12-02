<?php
/**
 * Remove plugin settings when the plugin is deleted.
 *
 * @package FrostDatesPlantingWindow
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'fdpw_settings' );
