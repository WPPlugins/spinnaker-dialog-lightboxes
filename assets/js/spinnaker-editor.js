/**
 * Spinnaker Dialog Lightboxes - Gutenberg Image Block Integration
 * - Places "Make lightbox" toggle on the primary Settings tab (no layout shift).
 * - Populates Position, Screen Reader Description (synced to `title`), and
 *   HTML-capable Caption / Image Attribution (synced to `caption`) on the second tab.
 */
( function ( wp ) {
    'use strict';

    const { addFilter } = wp.hooks;
    const { createElement: el, Fragment, useEffect } = wp.element;
    const { createHigherOrderComponent } = wp.compose;
    const { InspectorControls } = wp.blockEditor;
    const { PanelBody, ToggleControl, SelectControl, TextareaControl } = wp.components;
    const { __ } = wp.i18n;

    // 1. Register custom attributes on core/image
    addFilter(
        'blocks.registerBlockType',
        'spinnaker/image-lightbox-attributes',
        function ( settings, name ) {
            if ( name !== 'core/image' ) {
                return settings;
            }

            return Object.assign( {}, settings, {
                attributes: Object.assign( {}, settings.attributes, {
                    spinnakerLightbox: {
                        type: 'boolean',
                        default: false,
                    },
                    spinnakerPosition: {
                        type: 'string',
                        default: 'center',
                    },
                    spinnakerCredit: {
                        type: 'string',
                        default: '',
                    },
                } ),
            } );
        }
    );

    // 2. Inject Spinnaker controls into core/image InspectorControls
    const withSpinnakerControls = createHigherOrderComponent( function ( BlockEdit ) {
        return function ( props ) {
            if ( props.name !== 'core/image' ) {
                return el( BlockEdit, props );
            }

            const { attributes, setAttributes, isSelected } = props;
            const {
                spinnakerLightbox,
                spinnakerPosition,
                spinnakerCredit,
                caption,
                title,
            } = attributes;

            // Prepopulate and keep Credit synced with block Caption (preserving HTML like <a> tags)
            useEffect( function () {
                const currentCaption = caption || '';
                if ( currentCaption !== ( spinnakerCredit || '' ) ) {
                    setAttributes( { spinnakerCredit: currentCaption } );
                }
            }, [ caption ] );

            // Hide the single-line native "Title attribute" input under Advanced
            // since our multi-line Screen Reader Description syncs directly to `title`.
            useEffect( function () {
                if ( ! isSelected ) return;
                const styleId = 'spinnaker-hide-native-title-style';
                if ( ! document.getElementById( styleId ) ) {
                    const style = document.createElement( 'style' );
                    style.id = styleId;
                    style.textContent =
                        '.block-editor-block-inspector__advanced .components-base-control:has(input[id*="inspector-text-control"]) { display: none; }';
                    document.head.appendChild( style );
                }
            }, [ isSelected ] );

            function onCreditChange( newCredit ) {
                // Keep raw HTML in spinnakerCredit while typing, and mirror to block caption
                setAttributes( {
                    spinnakerCredit: newCredit,
                    caption: newCredit,
                } );
            }

            function onDescriptionChange( newDescription ) {
                setAttributes( {
                    title: newDescription,
                } );
            }

            // When lightbox is enabled and Screen Reader Description (title) is empty,
            // pull the attachment's native Description (post_content) as the default.
            useEffect( function () {
                if ( ! spinnakerLightbox || ! attributes.id || ( title && title.trim() !== '' ) ) {
                    return;
                }
                if ( wp.media && wp.media.attachment ) {
                    const attachment = wp.media.attachment( attributes.id );
                    const applyDesc = function () {
                        const nativeDesc = ( attachment.get( 'description' ) || '' ).trim();
                        if ( nativeDesc ) {
                            setAttributes( { title: nativeDesc } );
                        }
                    };
                    if ( attachment.get( 'description' ) !== undefined ) {
                        applyDesc();
                    } else {
                        attachment.fetch().done( applyDesc );
                    }
                }
            }, [ spinnakerLightbox, attributes.id ] );

            return el(
                Fragment,
                null,
                el( BlockEdit, props ),

                // FIRST TAB (Settings): Only the clean "Make lightbox" toggle (zero layout shift)
                el(
                    InspectorControls,
                    { group: 'content' },
                    el(
                        PanelBody,
                        {
                            title: __( 'Spinnaker Lightbox', 'spinnaker-dialog-lightboxes' ),
                            initialOpen: true,
                        },
                        el( ToggleControl, {
                            label: __( 'Make lightbox', 'spinnaker-dialog-lightboxes' ),
                            help: spinnakerLightbox
                                ? __( 'Enabled — configure lightbox options in the Settings/Gear tab.', 'spinnaker-dialog-lightboxes' )
                                : __( 'Enable to open this image in an accessible Spinnaker lightbox.', 'spinnaker-dialog-lightboxes' ),
                            checked: !! spinnakerLightbox,
                            onChange: function ( val ) {
                                setAttributes( { spinnakerLightbox: val } );
                            },
                        } )
                    )
                ),

                // SECOND TAB (Styles): Populated with all additional lightbox fields when toggled on
                spinnakerLightbox &&
                    el(
                        InspectorControls,
                        { group: 'default' },
                        el(
                            PanelBody,
                            {
                                title: __( 'Spinnaker Lightbox Options', 'spinnaker-dialog-lightboxes' ),
                                initialOpen: true,
                            },
                            el( SelectControl, {
                                label: __( 'Initial Scroll Position', 'spinnaker-dialog-lightboxes' ),
                                value: spinnakerPosition || 'center',
                                options: [
                                    { label: __( 'Center (default)', 'spinnaker-dialog-lightboxes' ), value: 'center' },
                                    { label: __( 'Top', 'spinnaker-dialog-lightboxes' ), value: 'top' },
                                    { label: __( 'Bottom', 'spinnaker-dialog-lightboxes' ), value: 'bottom' },
                                    { label: __( 'Left', 'spinnaker-dialog-lightboxes' ), value: 'left' },
                                    { label: __( 'Right', 'spinnaker-dialog-lightboxes' ), value: 'right' },
                                ],
                                onChange: function ( val ) {
                                    setAttributes( { spinnakerPosition: val } );
                                },
                            } ),
                            el( TextareaControl, {
                                label: __( 'Screen Reader Description', 'spinnaker-dialog-lightboxes' ),
                                help: __(
                                    'Syncs with the image Title attribute (converted to data-description on the frontend). Use for longer visual descriptions announced when the lightbox opens.',
                                    'spinnaker-dialog-lightboxes'
                                ),
                                rows: 4,
                                value: title || '',
                                onChange: onDescriptionChange,
                            } ),
                            el( 'div', {
                                className: 'polly-spinnaker-desc-slot',
                                'data-attachment-id': attributes.id || '',
                            } ),
                            el( TextareaControl, {
                                label: __( 'Caption / Image Attribution', 'spinnaker-dialog-lightboxes' ),
                                help: __(
                                    'Prepopulated from the Media Library caption and synced with the block caption. Supports HTML links (e.g., <a href="https://example.com">Photo by Jane Doe</a>), which automatically open in a new tab.',
                                    'spinnaker-dialog-lightboxes'
                                ),
                                rows: 3,
                                value: spinnakerCredit || '',
                                onChange: onCreditChange,
                            } )
                        )
                    )
            );
        };
    }, 'withSpinnakerControls' );

    addFilter(
        'editor.BlockEdit',
        'spinnaker/with-image-lightbox-controls',
        withSpinnakerControls
    );
} )( window.wp );