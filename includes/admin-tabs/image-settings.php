<?php
/**
 * Renders the 'Image Settings' tab content.
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

// The $img_trigger_height variable is passed directly from admin-page.php
?>

<form method="post" action="?page=spinnaker-settings&tab=image_settings">
    <?php wp_nonce_field( 'spinnaker_save_image_settings', 'spinnaker_image_settings_nonce' ); ?>

    <div class="spinnaker-settings-section">
        <h2 style="margin-top:0;"><?php esc_html_e( 'Image Trigger Settings', 'spinnaker-dialog-lightboxes' ); ?></h2>
        <table class="form-table">
            <tr>
                <th scope="row"><label for="spinnaker_img_trigger_height"><?php esc_html_e( 'Thumbnail Height', 'spinnaker-dialog-lightboxes' ); ?></label></th>
                <td>
                <input type="number" id="spinnaker_img_trigger_height" name="spinnaker_img_trigger_height" value="<?php echo esc_attr( $img_trigger_height ); ?>" class="small-text"> px
                <p class="description"><?php esc_html_e( 'Set the height of the clickable image thumbnails. Default is 200.', 'spinnaker-dialog-lightboxes' ); ?></p>
                </td>
            </tr>
        </table>
    </div>

    <p><input type="submit" class="button button-primary" value="<?php esc_attr_e( 'Save Image Settings', 'spinnaker-dialog-lightboxes' ); ?>"></p>
</form>
