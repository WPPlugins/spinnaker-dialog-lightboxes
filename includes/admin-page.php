<?php
/**
 * Admin settings and usage page for Spinnaker Dialog Lightboxes.
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Adds the admin menu page for the plugin under the 'Settings' menu.
 */
function spinnaker_add_admin_menu() {
    add_options_page(
        __( 'Spinnaker Dialog Lightboxes', 'spinnaker-dialog-lightboxes' ),
        __( 'Spinnaker Lightbox', 'spinnaker-dialog-lightboxes' ),
        'manage_options',
        'spinnaker-settings',
        'spinnaker_render_settings_page'
    );
}
add_action( 'admin_menu', 'spinnaker_add_admin_menu' );

/**
 * Enqueue styles specifically for the Admin Settings page.
 */
function spinnaker_enqueue_admin_assets( $hook ) {
    // Only load on our specific settings page
    if ( 'settings_page_spinnaker-settings' !== $hook ) {
        return;
    }

    $css_path = SPINNAKER_PLUGIN_PATH . 'assets/css/admin.css';
    $css_url  = SPINNAKER_PLUGIN_URL . 'assets/css/admin.css';
    $version  = file_exists( $css_path ) ? filemtime( $css_path ) : SPINNAKER_VERSION;

    wp_enqueue_style( 'spinnaker-admin-styles', $css_url, array(), $version );
}
add_action( 'admin_enqueue_scripts', 'spinnaker_enqueue_admin_assets' );

/**
 * Renders the main settings page with a tabbed interface.
 */
function spinnaker_render_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    // Handle Image settings submission
    if ( isset( $_POST['spinnaker_image_settings_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['spinnaker_image_settings_nonce'] ) ), 'spinnaker_save_image_settings' ) ) {
        if ( isset( $_POST['spinnaker_img_trigger_height'] ) ) {
            $input = sanitize_text_field( wp_unslash( $_POST['spinnaker_img_trigger_height'] ) );
            $clean_val = strtolower( trim( $input ) );

            // Validate: accept 'auto', a positive integer, or a valid CSS measurement (e.g. 200px, 15rem, 50vh)
            if ( $clean_val === 'auto' ) {
                $height = 'auto';
            } elseif ( is_numeric( $clean_val ) && (int) $clean_val > 0 ) {
                $height = absint( $clean_val );
            } elseif ( preg_match( '/^(\d+)(px|vh|rem|em|%)?$/', $clean_val ) ) {
                $height = $clean_val;
            } else {
                $height = 200; // Safe fallback
            }

            update_option( 'spinnaker_img_trigger_height', $height );
            echo '<div class="updated"><p>' . esc_html__( 'Image settings saved.', 'spinnaker-dialog-lightboxes' ) . '</p></div>';
        }
    }
    
    // Sanitize tab parameter
    $active_tab = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'usage';
    ?>
    <div class="wrap spinnaker-settings-wrap">
        <h1><?php esc_html_e( 'Spinnaker Lightbox Settings & Stats', 'spinnaker-dialog-lightboxes' ); ?></h1>

        <nav class="nav-tab-wrapper">
            <a href="?page=spinnaker-settings&tab=usage" class="nav-tab <?php echo ( $active_tab === 'usage' ) ? 'nav-tab-active' : ''; ?>"><?php esc_html_e( 'Usage', 'spinnaker-dialog-lightboxes' ); ?></a>
            <a href="?page=spinnaker-settings&tab=pdf_stats" class="nav-tab <?php echo ( $active_tab === 'pdf_stats' ) ? 'nav-tab-active' : ''; ?>"><?php esc_html_e( 'PDF Stats', 'spinnaker-dialog-lightboxes' ); ?></a>
        </nav>

        <div class="spinnaker-tab-content">
            <?php
            
            switch ( $active_tab ) {
                case 'pdf_stats':
                    $stats = get_option( 'spinnaker_download_stats', array() );
                    include( SPINNAKER_PLUGIN_PATH . 'includes/admin-tabs/pdf-stats.php' );
                    break;
                case 'usage':
                default:
                    include( SPINNAKER_PLUGIN_PATH . 'includes/admin-tabs/usage.php' );
                    break;
            }
            ?>
        </div>

        <?php if ( ! defined( 'POLLY_ALT_VERSION' ) ) : ?>
            <div class="notice notice-info inline" style="margin-top: 20px; padding: 12px 16px;">
                <p>
                    <strong>🦜 <?php esc_html_e( 'Need help writing alt text & long descriptions?', 'spinnaker-dialog-lightboxes' ); ?></strong><br>
                    <?php
                    printf(
                        /* translators: %s: link to search for Polly Alt in WordPress */
                        esc_html__( 'Install our companion plugin, %s, to generate standards-based alternative text and complete, structured transcriptions right inside Spinnaker\'s Screen Reader Description field.', 'spinnaker-dialog-lightboxes' ),
                        '<a href="' . esc_url( admin_url( 'plugin-install.php?s=Polly+Alt&tab=search&type=term' ) ) . '"><strong>' . esc_html__( 'Polly Alt', 'spinnaker-dialog-lightboxes' ) . '</strong></a>'
                    );
                    ?>
                </p>
            </div>
        <?php endif; ?>
    </div>
    <?php
}