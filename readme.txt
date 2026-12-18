=== Spinnaker Dialog Lightboxes ===
Contributors: seamonsterdeneb
Tags: lightbox, pdf, image, accessible, popup
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.4.5
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Accessible lightboxes for images and PDFs using the HTML dialog element. Add classes to create instant lightboxes!

== Description ==

A spinnaker is a special type of sail that is flown in front of the main sails. It's packed away when not in use, but when the wind is right, it can be unfurled to provide a powerful boost. This plugin is named Spinnaker because it allows you to keep your images and PDFs neatly tucked away, ready to be "unfurled" into a beautiful, accessible lightbox when your users need them.

Spinnaker is a lightweight, modern, and highly accessible plugin that turns any image or PDF link into a fully-featured dialog lightbox. It's built with accessibility as a priority, ensuring a seamless experience for users with keyboards and screen readers.

**Image Lightbox Features:**

* Converts any `<img>` tag into a clickable lightbox trigger.
* Displays a large, scrollable version of your image that fills the viewport without forcing double-scrollbars.
* Adds scroll-arrow buttons for easy navigation of oversized images.
* Supports custom initial image positioning (e.g., center, top, bottom, left, right).
* Displays image credits as a "placard," with support for links.
* Provides a "Download" button for the full-size image.
* Fully localizable UI text in Spanish, Russian, Vietnamese, Simplified Chinese, Arabic, Korean, and Somali.
* Works Great With Polly Alt: Want help writing standards-based alt text or detailed long descriptions for complex images? Pair Spinnaker with our companion plugin, Polly Alt, which adds AI-assisted text transcription directly inside Spinnaker's lightbox settings panel and Media Library workflows.

**PDF Lightbox Features:**

* Converts any `<a>` tag pointing to a PDF into a lightbox trigger.
* Displays the PDF in an embedded viewer right on your site.
* Includes a "Download" button.
* Supports page builder modules (like DIVI) where you can only add a class to the container.
* Tracks PDF views and downloads, with stats available in the WordPress admin.
* Fully localizable UI text in Spanish, Russian, Vietnamese, Simplified Chinese, Arabic, Korean, and Somali.

== Installation ==

1. Upload the `spinnaker-dialog-lightboxes.zip` in your Wordpress plugins dashboard.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Navigate to Settings > Spinnaker Lightbox to configure options and view stats.

== Usage ==

### Image Lightbox

**For Gutenberg Block Editor (Recommended):**
1. Select any **Image** block in the editor.
2. In the block sidebar's first tab (**Media / Content**), open the **Spinnaker Lightbox** panel and toggle **Make lightbox** on.
3. Switch to the block sidebar's second tab (**Settings**, the gear icon) to customize your lightbox options:
   * **Initial Scroll Position:** Choose where oversized images start scrolled (`Center`, `Top`, `Bottom`, `Left`, or `Right`). It defaults to center.
   * **Screen Reader Description:** Enter a longer visual description announced when the lightbox opens (automatically synced with the image's `title` attribute).
   * **Caption / Image Attribution:** Prepopulated from your Media Library caption and synced with the block caption. Supports HTML links (e.g., `<a href="https://example.com">Photo by Jane Doe</a>`), which automatically open in a new tab with an accessible external-link indicator.

**For Classic Editor, Custom HTML, & Page Builders (like DIVI):**
To make a standalone image open in a lightbox, add the class `image-lightbox-trigger` directly to the `<img>` tag. If you can only add a class to a wrapper container or page builder module, add `image-lightbox-trigger-container` to the container; Spinnaker will find the first image inside it and turn it into a lightbox.

**Optional HTML Attributes (for manual HTML usage):**

* `data-description="…"`: A longer description for screen readers (if omitted, Spinnaker falls back to the image's `title` attribute and removes `title` on load to prevent duplicate announcements).
* `data-credit="…"`: The text or HTML for the credit placard (supports `<a>` links).
* `data-credit-link="…"`: A URL to make a whole plain-text credit placard a link.
* `data-position="…"`: Set the initial scroll position (`top`, `bottom`, `left`, `right`, or `center` default).

**Localization:**
To translate the UI text, add a language-specific class like `-es` (for Spanish) to the trigger class (e.g., `image-lightbox-trigger-es`).

* **Supported languages:** Spanish (`-es`), Russian (`-ru`), Vietnamese (`-vi`), Simplified Chinese (`-zh`), Arabic (`-ar`), Korean (`-ko`), and Somali (`-so`).

**Example HTML:**

    <img class="image-lightbox-trigger-es" src="…" alt="…" 
         data-description="Una descripción detallada de la imagen." 
         data-credit="Foto por Jane Doe" 
         data-credit-link="[https://example.com](https://example.com)"
         data-position="right">

### PDF Lightbox

To make a link to a PDF open in a lightbox, add the class `pdf-lightbox-trigger` to the `<a>` tag itself.

**For Page Builders (like DIVI):**
If you can only add a class to the container/module holding the link, add the class `pdf-lightbox-trigger-container` to the container. The plugin will find the correct PDF link inside it.

**Localization:**
To translate the UI text, add a language-specific class like `-es` (for Spanish) to the trigger class (e.g., `pdf-lightbox-trigger-es`).

* **Supported languages:** Spanish (`-es`), Russian (`-ru`), Vietnamese (`-vi`), Simplified Chinese (`-zh`), Arabic (`-ar`), Korean (`-ko`), and Somali (`-so`).

**Example HTML:**
`
<a href="/path/to/file.pdf" class="pdf-lightbox-trigger-es">Directorio</a>
`

== Frequently Asked Questions ==

= Does this plugin require shortcodes? =
No. Spinnaker works by adding CSS classes and optional data attributes directly to your images and links, making it fast and easy to use.

= Can I customize the appearance? =
Yes. You can modify the background and text color of the download and close buttons (white text on black background by default) by setting your colors in your site's styles with selectors of 'dialog>.spinnaker-close-button' and 'dialog>.spinnaker-download-button'. If your light brand color has good contrast against black, like light blue (#91ccef) for example, you could set these styles in the customizer: 
```
    dialog>.spinnaker-close-button, dialog>.spinnaker-download-button{
        color: #91ccef
    }
    dialog>.spinnaker-close-button:hover, dialog>.spinnaker-download-button:hover{
        background: #91ccef;
    }
```

= Is it accessible? =
Yes. Accessibility is a core feature. Spinnaker uses a native HTML `<dialog>` element, manages focus correctly, and provides screen reader-only text to ensure a great experience for all users.

== Screenshots ==

1. Page utilizing Spinnaker's dual functionality: Image and PDF lightboxes.
2. An example of the Image Lightbox unfurled, showcasing the download and close buttons.
3. An example of the PDF Lightbox displaying a document within the embedded viewer, showing easy dismiss options: close button, or clicking off the lightbox.
4. How to add a PDF trigger class using the Gutenberg editor's "Advanced" panel.
5. The Settings page where you can view view/download statistics and configure plugin options.

== Changelog ==

= 1.4.5 =
* Feature: Integrate cleanly with Polly Alt plugin to permit Polly to also suggest extended screen reader descriptions of complex images.
= 1.4 =
* Feature: Native Gutenberg Image block integration — toggle "Make lightbox" directly in the block's Media panel without manually adding CSS classes.
* Feature: Added Gutenberg Settings panel controls for initial scroll position, a multi-line Screen Reader Description field (synced to the image title attribute), and an HTML-capable Caption / Image Attribution field synced with the block caption.
* Accessibility: Replaced verbose "(opens in a new tab)" visual text on credit/attribution links with a compact external-link SVG icon while preserving screen-reader-only announcements.
* Fix: Resolved an issue where PDF download counts did not increment when clicking the desktop Download button inside the lightbox.
* Compatibility: Tested and verified with WordPress 7.2 and PHP 8.6.

= 1.3.1 =
* Compatibility: Tested and verified with WordPress 7.2 and PHP 8.6.
* Maintenance: Removed unused minified JavaScript files in favor of unminified source files.

= 1.0 =
* Initial public release.
* Combines image and PDF lightbox functionality into a single plugin.
* Adds scroll arrows and initial positioning for oversized images.
* Adds support for page builder containers.
* Adds localization for UI text.
