<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package Spinnaker_Dialog_Lightboxes
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// Delete options registered by the plugin
delete_option( 'spinnaker_install_date' );
delete_option( 'spinnaker_download_stats' );
delete_option( 'spinnaker_img_trigger_height' );