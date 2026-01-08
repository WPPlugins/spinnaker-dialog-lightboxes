<?php
/**
 * Renders the 'PDF Stats' tab content on the settings page.
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

// The $stats variable is passed directly from admin-page.php
?>

<div class="spinnaker-settings-section">
    <h2 style="margin-top:0;"><?php esc_html_e( 'PDF Download & View Stats', 'spinnaker-dialog-lightboxes' ); ?></h2>
    <p><?php esc_html_e( 'This table tracks how many times each PDF has been viewed in the lightbox and downloaded.', 'spinnaker-dialog-lightboxes' ); ?></p>
    
    <div class="pdf-stats-container">
        <table class="widefat fixed pdf-stats-table">
            <thead>
                <tr>
                    <th><?php esc_html_e( 'PDF File', 'spinnaker-dialog-lightboxes' ); ?></th>
                    <th><?php esc_html_e( 'Times Viewed', 'spinnaker-dialog-lightboxes' ); ?></th>
                    <th><?php esc_html_e( 'Latest View', 'spinnaker-dialog-lightboxes' ); ?></th>
                    <th><?php esc_html_e( 'Times Downloaded', 'spinnaker-dialog-lightboxes' ); ?></th>
                    <th><?php esc_html_e( 'Latest Download', 'spinnaker-dialog-lightboxes' ); ?></th>
                    <th><?php esc_html_e( 'Actions', 'spinnaker-dialog-lightboxes' ); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if ( ! empty( $stats ) ) : ?>
                    <?php foreach ( $stats as $spinnaker_file => $spinnaker_data ) : ?>
                        <?php
                        $spinnaker_views = isset( $spinnaker_data['views'] ) ? intval( $spinnaker_data['views'] ) : 0;
                        $spinnaker_downloads = isset( $spinnaker_data['downloads'] ) ? intval( $spinnaker_data['downloads'] ) : 0;
                        $spinnaker_latest_view = isset( $spinnaker_data['latest_viewed'] ) && $spinnaker_data['latest_viewed'] ? gmdate( 'm/d/Y H:i', strtotime( $spinnaker_data['latest_viewed'] ) ) : __( 'never', 'spinnaker-dialog-lightboxes' );
                        $spinnaker_latest_download = isset( $spinnaker_data['latest_download'] ) && $spinnaker_data['latest_download'] ? gmdate( 'm/d/Y H:i', strtotime( $spinnaker_data['latest_download'] ) ) : __( 'never', 'spinnaker-dialog-lightboxes' );
                        ?>
                        <tr data-filename="<?php echo esc_attr( $spinnaker_file ); ?>">
                            <td><?php echo esc_html( $spinnaker_file ); ?></td>
                            <td><?php echo esc_html( number_format_i18n( $spinnaker_views ) ); ?></td>
                            <td><?php echo esc_html( $spinnaker_latest_view ); ?></td>
                            <td><?php echo esc_html( number_format_i18n( $spinnaker_downloads ) ); ?></td>
                            <td><?php echo esc_html( $spinnaker_latest_download ); ?></td>
                            <td><button class="delete-row-btn" data-filename="<?php echo esc_attr( $spinnaker_file ); ?>"><?php esc_html_e( 'Delete', 'spinnaker-dialog-lightboxes' ); ?></button></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr><td colspan="6"><?php esc_html_e( 'No PDF stats tracked yet.', 'spinnaker-dialog-lightboxes' ); ?></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
