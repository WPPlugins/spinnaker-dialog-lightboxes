<?php
/*
Plugin Name: Spinnaker Dialog Lightboxes
Description: An accessible, keyboard-friendly lightbox for both images and PDFs using the HTML <code>dialog</code> element. Simply add the right class to any image or PDF link to create an instant lightbox!
Version: 1.3.1
Author: Captain Accessible, SeaMonster Studios
Author URI: https://seamonsterstudios.com/deneb-pulsipher/
License: GPL2+
Text Domain: spinnaker-dialog-lightboxes
*/

// Exit if accessed directly
if (!defined("ABSPATH")) {
    exit();
}

// Define plugin constants
define( 'SPINNAKER_VERSION', '1.3.1' );
define( 'SPINNAKER_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'SPINNAKER_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );

// Include other plugin files
require_once SPINNAKER_PLUGIN_PATH . "includes/enqueue-scripts.php";
require_once SPINNAKER_PLUGIN_PATH . "includes/admin-page.php";
require_once SPINNAKER_PLUGIN_PATH . "includes/ajax-handlers.php";

/**
 * Check if the server supports PDF to Image conversion.
*/
function spinnaker_supports_pdf_preview() {
    return extension_loaded('imagick') && class_exists('Imagick');
    }
    
/**
 * Get the preview image for a PDF attachment.
*/
function spinnaker_get_pdf_preview_url($attachment_id) {
    // Check for a custom meta field first (Manual Override)
    $custom_preview = get_post_meta($attachment_id, 'spinnaker_custom_preview', true);
    if ($custom_preview) return $custom_preview;
    
    // Fallback to standard WordPress thumbnail if available
    $thumb = wp_get_attachment_image_src($attachment_id, 'medium');
    return $thumb ? $thumb[0] : SPINNAKER_PLUGIN_URL . 'assets/pdf-icon.png';
    }
        
/**
 * Runs on plugin activation.
 */
function spinnaker_activate()
{
    if (!get_option("spinnaker_install_date")) {
        update_option("spinnaker_install_date", current_time("mysql"));
    }
    if (!get_option("spinnaker_download_stats")) {
        update_option("spinnaker_download_stats", []);
    }
}
register_activation_hook(__FILE__, "spinnaker_activate");

/**
 * Add a link to the settings page from the plugin row.
 */
function spinnaker_plugin_action_links($links)
{
    $settings_url = admin_url("options-general.php?page=spinnaker-settings");
    $settings_link =
        '<a href="' .
        esc_url($settings_url) .
        '">' .
        __("Settings & Stats", "spinnaker-dialog-lightboxes") .
        "</a>";
    array_unshift($links, $settings_link);
    return $links;
}
add_filter(
    "plugin_action_links_" . plugin_basename(__FILE__),
    "spinnaker_plugin_action_links",
);
