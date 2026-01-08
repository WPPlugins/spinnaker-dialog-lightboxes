<?php
/**
 * AJAX handlers for Spinnaker Dialog Lightboxes.
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * AJAX handler for tracking PDF views.
 */
function spinnaker_track_pdf_view_callback() {
    // Verify nonce for security
    // FIX: Added sanitize_text_field() around the nonce POST variable
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'spinnaker_track_pdf_nonce' ) ) {
        wp_send_json_error( array( 'message' => 'Invalid security token.' ) );
    }

    if ( ! isset( $_POST['filename'] ) ) {
        wp_send_json_error( array( 'message' => 'Missing filename' ) );
    }

    $filename = sanitize_text_field( wp_unslash( $_POST['filename'] ) );
    $stats = get_option( 'spinnaker_download_stats', array() );

    if ( ! isset( $stats[ $filename ] ) ) {
        $stats[ $filename ] = array( 'views' => 0, 'downloads' => 0, 'latest_viewed' => '', 'latest_download' => '' );
    }

    $stats[ $filename ]['views'] = isset( $stats[ $filename ]['views'] ) ? intval( $stats[ $filename ]['views'] ) + 1 : 1;
    $stats[ $filename ]['latest_viewed'] = current_time( 'mysql' );

    update_option( 'spinnaker_download_stats', $stats );
    wp_send_json_success();
}
add_action( 'wp_ajax_spinnaker_track_pdf_view', 'spinnaker_track_pdf_view_callback' );
add_action( 'wp_ajax_nopriv_spinnaker_track_pdf_view', 'spinnaker_track_pdf_view_callback' );

/**
 * AJAX handler for tracking PDF downloads.
 */
function spinnaker_track_pdf_download_callback() {
    // Verify nonce for security
    // FIX: Added sanitize_text_field() around the nonce POST variable
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'spinnaker_track_pdf_nonce' ) ) {
        wp_send_json_error( array( 'message' => 'Invalid security token.' ) );
    }

    if ( ! isset( $_POST['filename'] ) ) {
        wp_send_json_error( array( 'message' => 'Missing filename' ) );
    }

    $filename = sanitize_text_field( wp_unslash( $_POST['filename'] ) );
    $stats = get_option( 'spinnaker_download_stats', array() );

    if ( ! isset( $stats[ $filename ] ) ) {
        $stats[ $filename ] = array( 'views' => 0, 'downloads' => 0, 'latest_viewed' => '', 'latest_download' => '' );
    }

    $stats[ $filename ]['downloads'] = isset( $stats[ $filename ]['downloads'] ) ? intval( $stats[ $filename ]['downloads'] ) + 1 : 1;
    $stats[ $filename ]['latest_download'] = current_time( 'mysql' );

    update_option( 'spinnaker_download_stats', $stats );
    wp_send_json_success();
}
add_action( 'wp_ajax_spinnaker_track_pdf_download', 'spinnaker_track_pdf_download_callback' );
add_action( 'wp_ajax_nopriv_spinnaker_track_pdf_download', 'spinnaker_track_pdf_download_callback' );

/**
 * AJAX handler for deleting PDF stats from the admin page.
 */
function spinnaker_delete_pdf_stats_callback() {
    // FIX: Added sanitize_text_field() around the nonce POST variable
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'spinnaker_delete_pdf_stats_nonce' ) ) {
        wp_send_json_error( array( 'message' => 'Invalid security token.' ) );
    }
    
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( array( 'message' => 'You do not have permission to perform this action.' ) );
    }

    if ( ! isset( $_POST['filename'] ) ) {
        wp_send_json_error( array( 'message' => 'Missing filename' ) );
    }

    $filename = sanitize_text_field( wp_unslash( $_POST['filename'] ) );
    $stats = get_option( 'spinnaker_download_stats', array() );

    if ( isset( $stats[ $filename ] ) ) {
        unset( $stats[ $filename ] );
        update_option( 'spinnaker_download_stats', $stats );
        wp_send_json_success();
    } else {
        wp_send_json_error( array( 'message' => 'Stats not found for filename: ' . esc_html( $filename ) ) );
    }
}
add_action( 'wp_ajax_spinnaker_delete_pdf_stats', 'spinnaker_delete_pdf_stats_callback' );