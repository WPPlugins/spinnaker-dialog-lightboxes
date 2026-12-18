<?php
/*
Plugin Name: Spinnaker Dialog Lightboxes
Description: An accessible, keyboard-friendly lightbox for both images and PDFs using the HTML <code>dialog</code> element. Simply add the right class to any image or PDF link to create an instant lightbox!
Version: 1.4.5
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
define( 'SPINNAKER_VERSION', '1.4.5' );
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

/**
 * Inject Spinnaker lightbox class and attributes into core/image blocks on render.
 */
function spinnaker_render_image_block( $block_content, $block ) {
    if ( empty( $block['attrs']['spinnakerLightbox'] ) ) {
        return $block_content;
    }

    if ( ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
        return $block_content;
    }

    $tags = new WP_HTML_Tag_Processor( $block_content );

    // Add container trigger class to the outer <figure>
    if ( $tags->next_tag( 'figure' ) ) {
        $tags->add_class( 'image-lightbox-trigger-container' );
    }

    // Add data-position attribute to the inner <img> if non-default
    $allowed_positions = array( 'top', 'bottom', 'left', 'right', 'center' );$position = isset( $block['attrs']['spinnakerPosition'] ) ?$block['attrs']['spinnakerPosition'] : 'center';
    if ( $tags->next_tag( 'img' ) ) {
        if ( $position &&$position !== 'center' && in_array( $position,$allowed_positions, true ) ) {
            $tags->set_attribute( 'data-position',$position );
        }

        // Move block title (or attachment Description / post_content) to data-description
        // and strip title so it never renders as a tooltip or redundant screen reader attribute.
        $description = '';
        if ( ! empty( $block['attrs']['title'] ) ) {
            $description = (string)$block['attrs']['title'];
        } elseif ( $tags->get_attribute( 'title' ) ) {
            $description = (string)$tags->get_attribute( 'title' );
        } elseif ( ! empty( $block['attrs']['id'] ) ) {
            $attachment = get_post( absint($block['attrs']['id'] ) );
            if ( $attachment && 'attachment' === $attachment->post_type && '' !== trim($attachment->post_content ) ) {
                $description = wp_strip_all_tags($attachment->post_content );
            }
        }

        if ( '' !== trim( $description ) ) {$tags->set_attribute( 'data-description', $description );$tags->remove_attribute( 'title' );
        }
    }

    return $tags->get_updated_html();
}
add_filter( 'render_block_core/image', 'spinnaker_render_image_block', 10, 2 );
