<?php
/**
 * Renders the 'Usage' tab content on the settings page.
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;
?>

<div class="spinnaker-settings-section">
    <h2 style="margin-top:0;"><?php esc_html_e( 'About Spinnaker', 'spinnaker-dialog-lightboxes' ); ?></h2>
    <p><?php esc_html_e( 'A spinnaker is a special type of sail that is flown in front of the main sails. It\'s packed away when not in use, but when the wind is right, it can be unfurled to provide a powerful boost. This plugin is named Spinnaker because it allows you to keep your images and PDFs neatly tucked away, ready to be "unfurled" into a beautiful, accessible lightbox when your users need them.', 'spinnaker-dialog-lightboxes' ); ?></p>
</div>

<h2><?php esc_html_e( 'How to Use Spinnaker', 'spinnaker-dialog-lightboxes' ); ?></h2>

<h3><?php esc_html_e( 'Image Lightbox', 'spinnaker-dialog-lightboxes' ); ?></h3>
<p>
    <?php
    /* translators: 1: class name, 2: HTML tag */
    $spinnaker_usage_text_1 = esc_html__( 'To make an image open in a lightbox, add the class %1$s to the %2$s tag itself.', 'spinnaker-dialog-lightboxes' );
    echo wp_kses_post( sprintf( $spinnaker_usage_text_1, '<code>image-lightbox-trigger</code>', '<code>&lt;img&gt;</code>' ) );
    ?>
</p>
<p><strong><?php esc_html_e( 'For Gutenberg Block Editor:', 'spinnaker-dialog-lightboxes' ); ?></strong> 
    <?php
    /* translators: 1: HTML tag, 2: class name */
    $spinnaker_usage_text_2 = esc_html__( 'Gutenberg wraps images in a %1$s element. Add the class %2$s to the figure wrapper: Select the image block, open the "Advanced" panel in the block settings, and add %2$s to the "Additional CSS class(es)" field.', 'spinnaker-dialog-lightboxes' );
    echo wp_kses_post( sprintf( $spinnaker_usage_text_2, '<code>&lt;figure&gt;</code>', '<code>image-lightbox-trigger-container</code>' ) );
    ?>
</p>
<p><strong><?php esc_html_e( 'For Page Builders (like DIVI):', 'spinnaker-dialog-lightboxes' ); ?></strong> 
    <?php
    /* translators: 1: class name */
    $spinnaker_usage_text_3 = esc_html__( 'If you can only add a class to the container/module holding the image, add the class %1$s to the container. The plugin will find the first image inside it and turn it into a lightbox.', 'spinnaker-dialog-lightboxes' );
    echo wp_kses_post( sprintf( $spinnaker_usage_text_3, '<code>image-lightbox-trigger-container</code>' ) );
    ?>
</p>

<h4><?php esc_html_e( 'Accessibility & Descriptions:', 'spinnaker-dialog-lightboxes' ); ?></h4>
<p><?php esc_html_e( 'Spinnaker automatically detects if you have added a description. If one is found, the button label changes from "Expand" to "Expand image and description" to alert screen reader users that more information is available inside.', 'spinnaker-dialog-lightboxes' ); ?></p>
<ul>
    <li><strong><?php esc_html_e( 'Gutenberg/Standard:', 'spinnaker-dialog-lightboxes' ); ?></strong> 
        <?php
        /* translators: %s: caption explanation */
        $spinnaker_usage_text_5 = esc_html__('For descriptions, use the image\'s "Title" attribute. The plugin will automatically use this text as a description. %s', 'spinnaker-dialog-lightboxes');
        echo wp_kses_post( sprintf( 
            $spinnaker_usage_text_5,
            '<em>' . esc_html__('Captions will appear as visible notes in the lightbox. This is good for including credits or other information that should be visible to all users.', 'spinnaker-dialog-lightboxes') . '</em>'
        ) ); ?>
    </li>
    <li><strong><?php esc_html_e( 'Advanced (HTML):', 'spinnaker-dialog-lightboxes' ); ?></strong> 
        <?php
        /* translators: 1: attribute name, 2: attribute name, 3: attribute name */
        $spinnaker_usage_text_4 = esc_html__('Use the %1$s attribute for longer text that you don\'t want appearing as a standard browser tooltip. For credits, use %2$s and optionally %3$s.', 'spinnaker-dialog-lightboxes');
        echo wp_kses_post( sprintf( 
            $spinnaker_usage_text_4, 
            '<code>data-description</code>',
            '<code>data-credit</code>',
            '<code>data-credit-link</code>'
        ) ); ?>
    </li>
</ul>

<h4>
    <?php
    /* translators: %s: HTML tag */
    $spinnaker_usage_text_6 = esc_html__( 'Optional Attributes (add to the %s tag):', 'spinnaker-dialog-lightboxes' );
    echo wp_kses_post( sprintf( $spinnaker_usage_text_6, '<code>&lt;img&gt;</code>' ) );
    ?>
</h4>
<ul>
    <li><code>data-description="..."</code>: 
        <?php
        /* translators: %s: priority explanation */
        $spinnaker_usage_text_7 = esc_html__( 'A longer description specifically for screen readers. %s', 'spinnaker-dialog-lightboxes' );
        echo wp_kses_post( sprintf( $spinnaker_usage_text_7, '<em>' . esc_html__( 'Priority is given to this attribute over the standard Title attribute.', 'spinnaker-dialog-lightboxes' ) . '</em>' ) );
        ?>
    </li>
    <li><code>data-credit="..."</code>: 
        <?php
        /* translators: %s: requirement explanation */
        $spinnaker_usage_text_8 = esc_html__( 'The text for the credit placard. %s', 'spinnaker-dialog-lightboxes' );
        echo wp_kses_post( sprintf( $spinnaker_usage_text_8, '<em>' . esc_html__( 'Requires HTML editing mode in Gutenberg. Alternatively, you can add a caption to the image that will be used as a credit.', 'spinnaker-dialog-lightboxes' ) . '</em>' ) );
        ?>
    </li>
    <li><code>data-credit-link="..."</code>: 
        <?php
        /* translators: %s: requirement explanation */
        $spinnaker_usage_text_9 = esc_html__( 'A URL to make the entire credit placard a link. %s', 'spinnaker-dialog-lightboxes' );
        echo wp_kses_post( sprintf( $spinnaker_usage_text_9, '<em>' . esc_html__( 'Requires HTML editing mode in Gutenberg.', 'spinnaker-dialog-lightboxes' ) . '</em>' ) );
        ?>
    </li>
    <li><code>data-position="..."</code>: <?php 
        $spinnaker_position_options = [
            '<code>left</code>',
            '<code>right</code>',
            '<code>top</code>',
            '<code>bottom</code>',
            '<code>center</code> (default)'
        ];
        /* translators: 1-5: position options, 6: requirement explanation */
        $spinnaker_position_format = esc_html__('Set the initial scroll position. Options: %1$s, %2$s, %3$s, %4$s, or %5$s. %6$s', 'spinnaker-dialog-lightboxes');
        $spinnaker_position_text = sprintf(
            $spinnaker_position_format,
            $spinnaker_position_options[0],
            $spinnaker_position_options[1],
            $spinnaker_position_options[2],
            $spinnaker_position_options[3],
            $spinnaker_position_options[4],
            '<em>' . esc_html__('Requires HTML editing mode in Gutenberg.', 'spinnaker-dialog-lightboxes') . '</em>'
        );
        echo wp_kses_post( $spinnaker_position_text );
    ?></li>
</ul>

<p><strong><?php esc_html_e( 'Localization:', 'spinnaker-dialog-lightboxes' ); ?></strong> 
    <?php
    /* translators: %s: example class name */
    $spinnaker_usage_text_10 = esc_html__( 'You can translate the entire interface (Download buttons, screen reader announcements, close buttons, etc.) by appending a language code to your trigger class. For example, use %s (for Spanish).', 'spinnaker-dialog-lightboxes' );
    echo wp_kses_post( sprintf( $spinnaker_usage_text_10, '<code>image-lightbox-trigger-es</code>' ) );
    ?>
</p>
<p><?php esc_html_e( 'Supported codes:', 'spinnaker-dialog-lightboxes' ); ?> <code>-es</code> (Spanish), <code>-ru</code> (Russian), <code>-vi</code> (Vietnamese), <code>-zh</code> (Chinese), <code>-ar</code> (Arabic), <code>-ko</code> (Korean), <code>-so</code> (Somali).</p>

<h4><?php esc_html_e( 'Example HTML:', 'spinnaker-dialog-lightboxes' ); ?></h4>
<pre><code><?php
$spinnaker_image_example = '<img class="image-lightbox-trigger" src="map.jpg" alt="Map of the park" title="The map shows three main trails...">' . "\n\n" . '<img class="image-lightbox-trigger-es" src="photo.jpg" alt="Landscape" ' . "\n" . '    data-credit="Foto por Jane Doe" ' . "\n" . '    data-credit-link="https://example.com">';
echo esc_html( $spinnaker_image_example );
?></code></pre>

<hr>

<h3><?php esc_html_e( 'PDF Lightbox', 'spinnaker-dialog-lightboxes' ); ?></h3>
<p>
    <?php
    /* translators: 1: class name, 2: HTML tag */
    $spinnaker_usage_text_11 = esc_html__( 'To make a link to a PDF open in a lightbox, add the class %1$s to the %2$s tag itself.', 'spinnaker-dialog-lightboxes' );
    echo wp_kses_post( sprintf( $spinnaker_usage_text_11, '<code>pdf-lightbox-trigger</code>', '<code>&lt;a&gt;</code>' ) );
    ?>
</p>
<p><strong><?php esc_html_e( 'For Page Builders (like DIVI):', 'spinnaker-dialog-lightboxes' ); ?></strong> 
    <?php
    /* translators: 1: class name */
    $spinnaker_usage_text_12 = esc_html__( 'If you can only add a class to the container/module holding the link, add the class %1$s to the container. The plugin will find the correct PDF link inside it.', 'spinnaker-dialog-lightboxes' );
    echo wp_kses_post( sprintf( $spinnaker_usage_text_12, '<code>pdf-lightbox-trigger-container</code>' ) );
    ?>
</p>
<p><strong><?php esc_html_e( 'Localization:', 'spinnaker-dialog-lightboxes' ); ?></strong> 
    <?php
    /* translators: %s: class name */
    $spinnaker_usage_text_13 = esc_html__( 'To translate the "Preview PDF" label and download buttons, use a language-specific class like %s.', 'spinnaker-dialog-lightboxes' );
    echo wp_kses_post( sprintf( $spinnaker_usage_text_13, '<code>pdf-lightbox-trigger-es</code>' ) );
    ?>
</p>

<h4><?php esc_html_e( 'Example HTML:', 'spinnaker-dialog-lightboxes' ); ?></h4>
<pre><code><?php
$spinnaker_pdf_example = '<a href="/path/to/file.pdf" class="pdf-lightbox-trigger-es">Ver PDF</a>';
echo esc_html( $spinnaker_pdf_example );
?></code></pre>

<hr>

<h3><?php esc_html_e( 'Customizing the Appearance', 'spinnaker-dialog-lightboxes' ); ?></h3>
<p><?php esc_html_e( 'You can override the default styles by targeting the specific CSS classes in your theme\'s stylesheet (or under Appearance > Customize > Additional CSS).', 'spinnaker-dialog-lightboxes' ); ?></p>
<ul>
    <li><strong><?php esc_html_e( 'Close Button:', 'spinnaker-dialog-lightboxes' ); ?></strong> <code>dialog.spinnaker-dialog-lightbox > .spinnaker-close-button</code></li>
    <li><strong><?php esc_html_e( 'Download Button:', 'spinnaker-dialog-lightboxes' ); ?></strong> <code>dialog.spinnaker-dialog-lightbox > .spinnaker-download-button</code></li>
    <li><strong><?php esc_html_e( 'Scroll Buttons:', 'spinnaker-dialog-lightboxes' ); ?></strong> <code>dialog.spinnaker-dialog-lightbox > .spinnaker-scroll-button</code></li>
    <li><strong><?php esc_html_e( 'Credit/Caption Container:', 'spinnaker-dialog-lightboxes' ); ?></strong> <code>dialog.spinnaker-dialog-lightbox .spinnaker-credit-container</code></li>
    <li><strong><?php esc_html_e( 'Caption Text:', 'spinnaker-dialog-lightboxes' ); ?></strong> <code>.spinnaker-credit-container .spinnaker-figcaption</code></li>
    <li><strong><?php esc_html_e( 'Credit Text:', 'spinnaker-dialog-lightboxes' ); ?></strong> <code>.spinnaker-credit-container .spinnaker-image-credit</code></li>
    <li><strong><?php esc_html_e( 'PDF Preview Label:', 'spinnaker-dialog-lightboxes' ); ?></strong> <code>.spinnaker-pdf-trigger-label</code></li>
</ul>
<p><em><?php esc_html_e( 'Tip: The description text is visually hidden (screen-reader only) by default. If you wish to make it visible, you can target <code>.screen-reader-description</code> inside the dialog, but you will need to reset the clip-path properties.', 'spinnaker-dialog-lightboxes' ); ?></em></p>

<h4><?php esc_html_e( 'Example Custom CSS:', 'spinnaker-dialog-lightboxes' ); ?></h4>
<pre><code><?php
$spinnaker_css_example = '/* Make the close button square */' . "\n" . 'dialog.spinnaker-dialog-lightbox > .spinnaker-close-button {' . "\n" . '    border-radius: 0;' . "\n" . '}' . "\n\n" . '/* Change the download button\'s hover color */' . "\n" . 'dialog.spinnaker-dialog-lightbox > .spinnaker-download-button:hover {' . "\n" . '    background: #0073aa;' . "\n" . '    color: #fff;' . "\n" . '}';
echo esc_html( $spinnaker_css_example );
?></code></pre>