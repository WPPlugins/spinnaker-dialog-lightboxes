<?php
/**
 * Enqueues the plugin's scripts and stylesheets.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function spinnaker_enqueue_scripts() {
    $css_file    = 'assets/css/spinnaker.css';
    $css_version = file_exists( SPINNAKER_PLUGIN_PATH . $css_file ) ? filemtime( SPINNAKER_PLUGIN_PATH . $css_file ) : SPINNAKER_VERSION;
    
    $js_file     = 'assets/js/spinnaker.js';
    $js_version  = file_exists( SPINNAKER_PLUGIN_PATH . $js_file ) ? filemtime( SPINNAKER_PLUGIN_PATH . $js_file ) : SPINNAKER_VERSION;

    // Enqueue the stylesheet
    wp_enqueue_style(
        'spinnaker-lightbox-style',
        SPINNAKER_PLUGIN_URL . $css_file,
        array(),
        $css_version
    );

    // Enqueue the JavaScript file
    wp_enqueue_script(
        'spinnaker-lightbox-script',
        SPINNAKER_PLUGIN_URL . $js_file,
        array(),
        $js_version,
        true
    );

    // Prepare data to be passed to JavaScript
    $localized_data = array(
        'ajax_url'   => admin_url( 'admin-ajax.php' ),
        'post_url'   => is_singular() ? get_permalink() : '',
        'post_title' => is_singular() ? get_the_title() : '',
        'nonce'      => wp_create_nonce( 'spinnaker_track_pdf_nonce' ),
    );

    // Pass the data to the script
    wp_localize_script( 'spinnaker-lightbox-script', 'spinnakerData', $localized_data );
}
add_action( 'wp_enqueue_scripts', 'spinnaker_enqueue_scripts' );

/**
 * Enqueues admin scripts and styles.
 */
function spinnaker_enqueue_admin_scripts( $hook ) {
    // Only load on our settings page
    if ( 'settings_page_spinnaker-settings' !== $hook ) {
        return;
    }

    $js_file    = 'assets/js/spinnaker-admin.js';
    $js_version = file_exists( SPINNAKER_PLUGIN_PATH . $js_file ) ? filemtime( SPINNAKER_PLUGIN_PATH . $js_file ) : SPINNAKER_VERSION;

    wp_enqueue_script(
        'spinnaker-admin-script',
        SPINNAKER_PLUGIN_URL . $js_file,
        array(),
        $js_version,
        true
    );

    // Localize script with nonce and translations
    wp_localize_script(
        'spinnaker-admin-script',
        'spinnakerAdminData',
        array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'spinnaker_delete_pdf_stats_nonce' ),
            'strings'  => array(
                'confirmDelete' => __( 'Are you sure you want to delete the stats for', 'spinnaker-dialog-lightboxes' ),
                'cannotUndo'    => __( 'This action cannot be undone.', 'spinnaker-dialog-lightboxes' ),
                'errorDeleting' => __( 'Error deleting row:', 'spinnaker-dialog-lightboxes' ),
                'unknownError'  => __( 'Unknown error', 'spinnaker-dialog-lightboxes' ),
                'errorOccurred'  => __( 'An error occurred. Please try again.', 'spinnaker-dialog-lightboxes' ),
                'noStats'       => __( 'No PDF stats tracked yet.', 'spinnaker-dialog-lightboxes' ),
            ),
        )
    );
}
add_action( 'admin_enqueue_scripts', 'spinnaker_enqueue_admin_scripts' );

/**
 * Enqueues Gutenberg block editor enhancements for core/image.
 */
function spinnaker_enqueue_block_editor_assets() {
    $js_file    = 'assets/js/spinnaker-editor.js';
    $js_version = file_exists( SPINNAKER_PLUGIN_PATH . $js_file ) ? filemtime( SPINNAKER_PLUGIN_PATH . $js_file ) : SPINNAKER_VERSION;

    wp_enqueue_script(
        'spinnaker-block-editor',
        SPINNAKER_PLUGIN_URL . $js_file,
        array( 'wp-blocks', 'wp-element', 'wp-compose', 'wp-block-editor', 'wp-components', 'wp-hooks', 'wp-i18n' ),
        $js_version,
        true
    );
}
add_action( 'enqueue_block_editor_assets', 'spinnaker_enqueue_block_editor_assets' );
