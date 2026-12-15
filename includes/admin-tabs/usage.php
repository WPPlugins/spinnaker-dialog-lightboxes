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
<p><strong><?php esc_html_e( 'For Gutenberg Block Editor (Recommended):', 'spinnaker-dialog-lightboxes' ); ?></strong></p>
<ol>
    <li><?php esc_html_e( 'Select any Image block in the editor.', 'spinnaker-dialog-lightboxes' ); ?></li>
    <li><?php esc_html_e( 'In the block sidebar\'s first tab (Media / Content), open the Spinnaker Lightbox panel and toggle "Make lightbox" on.', 'spinnaker-dialog-lightboxes' ); ?></li>
    <li><?php esc_html_e( 'Switch to the block sidebar\'s second tab (Settings, the gear icon) to customize your lightbox options:', 'spinnaker-dialog-lightboxes' ); ?>
        <ul>
            <li><strong><?php esc_html_e( 'Initial Scroll Position:', 'spinnaker-dialog-lightboxes' ); ?></strong> <?php esc_html_e( 'Choose where oversized images start scrolled (Center, Top, Bottom, Left, or Right).', 'spinnaker-dialog-lightboxes' ); ?></li>
            <li><strong><?php esc_html_e( 'Screen Reader Description:', 'spinnaker-dialog-lightboxes' ); ?></strong> <?php esc_html_e( 'Enter a longer visual description announced when the lightbox opens (automatically synced with the image\'s title attribute).', 'spinnaker-dialog-lightboxes' ); ?></li>
            <li><strong><?php esc_html_e( 'Caption / Image Attribution:', 'spinnaker-dialog-lightboxes' ); ?></strong> <?php
                /* translators: %s: HTML anchor example */
                $spinnaker_usage_credit_help = esc_html__( 'Prepopulated from your Media Library caption and synced with the block caption. Supports HTML links (e.g., %s), which automatically open in a new tab with an accessible external-link icon.', 'spinnaker-dialog-lightboxes' );
                echo wp_kses_post( sprintf( $spinnaker_usage_credit_help, '<code>&lt;a href="https://example.com"&gt;Photo by Jane Doe&lt;/a&gt;</code>' ) );
            ?></li>
        </ul>
    </li>
</ol>
<p><strong><?php esc_html_e( 'For Classic Editor, Custom HTML, & Page Builders (like DIVI):', 'spinnaker-dialog-lightboxes' ); ?></strong> 
    <?php
    /* translators: 1: class name, 2: HTML tag, 3: container class name */
    $spinnaker_usage_text_1 = esc_html__( 'To make a standalone image open in a lightbox, add the class %1$s directly to the %2$s tag. If you can only add a class to a wrapper container or page builder module, add %3$s to the container—Spinnaker will find the first image inside it and turn it into a lightbox.', 'spinnaker-dialog-lightboxes' );
    echo wp_kses_post( sprintf( $spinnaker_usage_text_1, '<code>image-lightbox-trigger</code>', '<code>&lt;img&gt;</code>', '<code>image-lightbox-trigger-container</code>' ) );
    ?>
</p>
<div class="spinnaker-settings-section" style="background: #f0f6fc; border-left: 4px solid #72aee6; padding: 12px 16px; margin: 20px 0;">
    <h4 style="margin: 0 0 8px 0;"><?php esc_html_e( '💡 Pro-Tip: Packing the Sail', 'spinnaker-dialog-lightboxes' ); ?></h4>
    <p style="margin: 0; line-height: 1.5;">
        <?php esc_html_e( 'To keep your post layouts clean and economize page space, we recommend inserting images at a smaller size (like "Thumbnail" or "Medium") in your editor. Spinnaker will keep your thumbnail compact on the page, but will automatically fetch and unfurl the full-resolution original inside the lightbox when activated by visitors!', 'spinnaker-dialog-lightboxes' ); ?>
    </p>
</div>

<h4><?php esc_html_e( 'Accessibility & Descriptions:', 'spinnaker-dialog-lightboxes' ); ?></h4>
<p><?php esc_html_e( 'Spinnaker automatically detects if you have added an image description or title. If one is found, the button label changes from "Expand" to "Expand image and description" to alert screen reader users that more information is available inside.', 'spinnaker-dialog-lightboxes' ); ?></p>
<ul>
    <li><strong><?php esc_html_e( 'Standard Usage (Title & Alt text):', 'spinnaker-dialog-lightboxes' ); ?></strong> 
        <?php
        $spinnaker_usage_text_5 = esc_html__('For extended descriptions for optional screen reader consumption, use the image\'s standard "Title" attribute in addition to a more limited "Alt text". The plugin will automatically use this text as the full description inside the dialog.', 'spinnaker-dialog-lightboxes');
        echo wp_kses_post( $spinnaker_usage_text_5 ); ?>
    </li>
    <li><strong><?php esc_html_e( 'Important Note on Captions:', 'spinnaker-dialog-lightboxes' ); ?></strong> 
        <?php
        $spinnaker_usage_caption_note = esc_html__('Captions attached to your images will be automatically extracted and moved inside the lightbox as a visible credit note. Please note that this process hides the caption from the main page flow.', 'spinnaker-dialog-lightboxes');
        $spinnaker_usage_caption_tip = esc_html__('💡 Pro-tip: You can include HTML links or formatting in your standard image caption to easily credit photo authors without needing custom code!', 'spinnaker-dialog-lightboxes');
        echo wp_kses_post( '<em>' . $spinnaker_usage_caption_note . '</em><br><br>' . $spinnaker_usage_caption_tip ); ?>
    </li>
</ul>

<div style="background-color: #fff8e1; border-left: 4px solid #ffb300; padding: 12px; margin: 20px 0;">
    <strong>⚠️ <?php esc_html_e( 'Note on Manual HTML Attributes:', 'spinnaker-dialog-lightboxes' ); ?></strong>
    <p style="margin: 4px 0 0 0; font-size: 0.95em; line-height: 1.4;"><?php esc_html_e( 'In Gutenberg, always use the Spinnaker Lightbox sidebar controls rather than editing block HTML directly, as manual changes in "Edit as HTML" mode can trigger block validation warnings. The optional data-* attributes below are intended for Custom HTML blocks, theme templates, and classic builders.', 'spinnaker-dialog-lightboxes' ); ?></p>
</div>

<h4>
    <?php
    /* translators: %s: HTML tag */
    $spinnaker_usage_text_6 = esc_html__( 'Optional Attributes (add to the %s tag via Custom HTML templates):', 'spinnaker-dialog-lightboxes' );
    echo wp_kses_post( sprintf( $spinnaker_usage_text_6, '<code>&lt;img&gt;</code>' ) );
    ?>
</h4>
<ul>
    <li><code>data-description="..."</code>: 
        <?php
        $spinnaker_usage_text_7 = esc_html__( 'A longer description specifically for screen readers. Note: If both a title and a data-description are provided, the fallback behavior may still cause native browser tooltips to appear.', 'spinnaker-dialog-lightboxes' );
        echo wp_kses_post( $spinnaker_usage_text_7 );
        ?>
    </li>
    <li><code>data-credit="..."</code>: 
        <?php
        $spinnaker_usage_text_8 = esc_html__( 'The text or HTML for the credit placard displayed inside the lightbox (supports anchor links).', 'spinnaker-dialog-lightboxes' );
        echo wp_kses_post( $spinnaker_usage_text_8 );
        ?>
    </li>
    <li><code>data-credit-link="..."</code>: 
        <?php
        $spinnaker_usage_text_9 = esc_html__( 'A URL to make a plain-text credit placard a clickable link.', 'spinnaker-dialog-lightboxes' );
        echo wp_kses_post( $spinnaker_usage_text_9 );
        ?>
    </li>
    <li><code>data-position="..."</code>: <?php 
        $spinnaker_position_options = [
            '<code>top</code>',
            '<code>bottom</code>',
            '<code>left</code>',
            '<code>right</code>',
            '<code>center</code> (default)'
        ];
        /* translators: 1-5: position options */
        $spinnaker_position_format = esc_html__('Set the initial scroll position for oversized images. Supported options: %1$s, %2$s, %3$s, %4$s, or %5$s.', 'spinnaker-dialog-lightboxes');
        $spinnaker_position_text = sprintf(
            $spinnaker_position_format,
            $spinnaker_position_options[0],
            $spinnaker_position_options[1],
            $spinnaker_position_options[2],
            $spinnaker_position_options[3],
            $spinnaker_position_options[4]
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
<p><?php esc_html_e( 'Supported codes:', 'spinnaker-dialog-lightboxes' ); ?> <code>-es</code> (Spanish), <code>-sp</code> (Spanish alt), <code>-ru</code> (Russian), <code>-vi</code> (Vietnamese), <code>-zh</code> (Chinese), <code>-ar</code> (Arabic), <code>-ko</code> (Korean), <code>-so</code> (Somali).</p>

<h4><?php esc_html_e( 'Example HTML:', 'spinnaker-dialog-lightboxes' ); ?></h4>
<pre><code><?php
$spinnaker_image_example = '<img class="image-lightbox-trigger" src="map.jpg" alt="Map of the park" title="A map of a park shows three main trails...">' . "\n\n" . 
'<img class="image-lightbox-trigger-es" src="photo.jpg" alt="Mapa de un parque" ' . "\n" . 
'    data-credit="Foto por Jane Doe" ' . "\n" . 
'    data-credit-link="https://example.com">';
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
<p><em>
    <?php
    /* translators: %s: CSS class name */
    $spinnaker_usage_css_tip = esc_html__( 'Tip: The description text is visually hidden (screen-reader only) by default. If you wish to make it visible, you can target %s inside the dialog, but you will need to reset the clip-path properties.', 'spinnaker-dialog-lightboxes' );
    echo wp_kses_post( sprintf( $spinnaker_usage_css_tip, '<code>.screen-reader-description</code>' ) );
    ?>
</em></p>

<h4><?php esc_html_e( 'Example Custom CSS:', 'spinnaker-dialog-lightboxes' ); ?></h4>
<pre><code><?php
$spinnaker_css_example = '/* Make the close button square */' . "\n" . 'dialog.spinnaker-dialog-lightbox > .spinnaker-close-button {' . "\n" . '    border-radius: 0;' . "\n" . '}' . "\n\n" . '/* Change the download button\'s hover color */' . "\n" . 'dialog.spinnaker-dialog-lightbox > .spinnaker-download-button:hover {' . "\n" . '    background: #0073aa;' . "\n" . '    color: #fff;' . "\n" . '}';
echo esc_html( $spinnaker_css_example );
?></code></pre>