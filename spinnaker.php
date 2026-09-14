<?php
/*
Plugin Name: Spinnaker Dialog Lightboxes
Description: An accessible, keyboard-friendly lightbox for both images and PDFs using the HTML <code>dialog</code> element. Simply add the right class to any image or PDF link to create an instant lightbox!
Version: 1.2.5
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
define( 'SPINNAKER_VERSION', '1.2' );
define( 'SPINNAKER_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'SPINNAKER_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );

// Include other plugin files
require_once SPINNAKER_PLUGIN_PATH . "includes/enqueue-scripts.php";
require_once SPINNAKER_PLUGIN_PATH . "includes/admin-page.php";
require_once SPINNAKER_PLUGIN_PATH . "includes/ajax-handlers.php";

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

/**
 * Output all custom CSS variables.
 * * REVIEW FIX: Moved from wp_head <style> tag to wp_add_inline_style()
 */
function spinnaker_add_dynamic_styles()
{
    // Get Image settings
    $img_height = get_option("spinnaker_img_trigger_height", "200");

    $custom_css =
        ":root{ --spinnaker-img-trigger-height: " .
        esc_attr($img_height) .
        "px; }";

    // MATCHED: This now matches the handle 'spinnaker-lightbox-style'
    // found in your existing includes/enqueue-scripts.php
    wp_add_inline_style("spinnaker-lightbox-style", $custom_css);
}
add_action("wp_enqueue_scripts", "spinnaker_add_dynamic_styles", 20);
