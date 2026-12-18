/**
 * Spinnaker Dialog Lightboxes JS v1.4.5
 * Handles all frontend interactions for both image and PDF lightboxes.
 * Includes full accessibility (a11y), internationalization (i18n), and smart description detection.
 */
document.addEventListener('DOMContentLoaded', function() {
    // --- Global Settings & Data ---
    const settings = window.spinnakerData || {
        ajax_url: '',
        nonce: '',
        post_url: window.location.href,
        post_title: document.title
    };

    let lastFocusedElement;
    let scrollPosition = 0;

    /**
     * Calculates the width of the browser's scrollbar.
     */
    function getScrollbarWidth() {
        const outer = document.createElement('div');
        outer.style.visibility = 'hidden';
        outer.style.overflow = 'scroll';
        document.body.appendChild(outer);
        const inner = document.createElement('div');
        outer.appendChild(inner);
        const scrollbarWidth = (outer.offsetWidth - inner.offsetWidth);
        outer.parentNode.removeChild(outer);
        return scrollbarWidth;
    }

    /**
     * Toggles background scrolling and compensates for scrollbar width.
     * Uses a fixed-position lock to prevent the page from jumping to the top
     * (especially important on iOS/mobile).
     */
    function toggleBackgroundScrolling(disable) {
        const html = document.documentElement;
        const body = document.body;

        if (disable) {
            // Capture current scroll position
            scrollPosition = window.pageYOffset || html.scrollTop;
            const scrollbarWidth = getScrollbarWidth();

            // Add padding to prevent horizontal "shiver" when scrollbar disappears
            body.style.paddingRight = `${scrollbarWidth}px`;

            // Lock the body at the current scroll position using fixed positioning.
            // This prevents the browser from jumping to the top of the page.
            body.style.top = `-${scrollPosition}px`;
            body.style.position = 'fixed';
            body.style.width = '100%';

            // Ensure overflow is hidden on the HTML element for theme compatibility
            html.style.overflow = 'hidden';
        } else {
            // Remove the fixed-position lock
            body.style.position = '';
            body.style.top = '';
            body.style.width = '';
            body.style.paddingRight = '';
            html.style.overflow = '';

            // Manually restore the scroll position
            window.scrollTo(0, scrollPosition);
        }
    }

    /**
     * Gets localized text based on language class.
     */
    function getLocalizedText(classString, key) {
        const langMatch = classString.match(/(?:pdf-lightbox-trigger(?:-container)?-|image-lightbox-trigger(?:-container)?-)([a-z]{2})/);
        const langCode = langMatch ? langMatch[1] : null;

        const translations = {
            'es': {
                download: 'Descargar',
                preview: 'Vista previa de PDF',
                expand: 'Ampliar',
                expand_image: 'Ampliar imagen',
                expand_image_desc: 'Ampliar imagen y descripción',
                'image and description': 'imagen y descripción',
                untitled: 'Sin título',
                'image_dialog_label': 'Vista de imagen y descripción',
                'full_desc_prefix': 'Descripción completa de la imagen:',
                'close_dialog': 'Cerrar diálogo',
                'scroll_left': 'Desplazar a la izquierda',
                'scroll_right': 'Desplazar a la derecha',
                'scroll_up': 'Desplazar hacia arriba',
                'scroll_down': 'Desplazar hacia abajo',
                'loading_high_res': 'Cargando imagen de alta resolución…',
                'pdf_viewer_title': 'Visor de PDF',
                'pdf_mobile_notice': 'Para ver este PDF, haga clic en el botón de abajo para abrirlo en el visor nativo de su dispositivo.',
                'opens_new_tab': 'se abre en una nueva pestaña',
                'open_pdf': 'Abrir PDF'
            },
            'sp': {
                download: 'Descargar',
                preview: 'Vista previa de PDF',
                expand: 'Ampliar',
                expand_image: 'Ampliar imagen',
                expand_image_desc: 'Ampliar imagen y descripción',
                'image and description': 'imagen y descripción',
                untitled: 'Sin título',
                'image_dialog_label': 'Vista de imagen y descripción',
                'full_desc_prefix': 'Descripción completa de la imagen:',
                'close_dialog': 'Cerrar diálogo',
                'scroll_left': 'Desplazar a la izquierda',
                'scroll_right': 'Desplazar a la derecha',
                'scroll_up': 'Desplazar hacia arriba',
                'scroll_down': 'Desplazar hacia abajo',
                'loading_high_res': 'Cargando imagen de alta resolución…',
                'pdf_viewer_title': 'Visor de PDF',
                'pdf_mobile_notice': 'Para ver este PDF, haga clic en el botón de abajo para abrirlo en el visor nativo de su dispositivo.',
                'opens_new_tab': 'se abre en una nueva pestaña',
                'open_pdf': 'Abrir PDF'
            },
            'ru': {
                download: 'Скачать',
                preview: 'Предварительный просмотр PDF',
                expand: 'Развернуть',
                expand_image: 'Развернуть изображение',
                expand_image_desc: 'Развернуть изображение и описание',
                'image and description': 'изображение и описание',
                untitled: 'Без названия',
                'image_dialog_label': 'Просмотр изображения и описания',
                'full_desc_prefix': 'Полное описание изображения:',
                'close_dialog': 'Закрыть диалог',
                'scroll_left': 'Прокрутить влево',
                'scroll_right': 'Прокрутить вправо',
                'scroll_up': 'Прокрутить вверх',
                'scroll_down': 'Прокрутить вниз',
                'loading_high_res': 'Загрузка изображения высокого качества…',
                'pdf_viewer_title': 'Просмотрщик PDF',
                'pdf_mobile_notice': 'Чтобы просмотреть этот PDF-файл, нажмите кнопку ниже, чтобы открыть его в средстве просмотра вашего устройства.',
                'opens_new_tab': 'открывается в новой вкладке',
                'open_pdf': 'Открыть PDF'
            },
            'vi': {
                download: 'Tải xuống',
                preview: 'Xem trước PDF',
                expand: 'Mở rộng',
                expand_image: 'Mở rộng hình ảnh',
                expand_image_desc: 'Mở rộng hình ảnh và mô tả',
                'image and description': 'hình ảnh và mô tả',
                untitled: 'Không có tiêu đề',
                'image_dialog_label': 'Xem hình ảnh và mô tả',
                'full_desc_prefix': 'Mô tả đầy đủ hình ảnh:',
                'close_dialog': 'Đóng hộp thoại',
                'scroll_left': 'Cuộn sang trái',
                'scroll_right': 'Cuộn sang phải',
                'scroll_up': 'Cuộn lên',
                'scroll_down': 'Cuộn xuống',
                'loading_high_res': 'Đang tải hình ảnh độ phân giải cao…',
                'pdf_viewer_title': 'Trình xem PDF',
                'pdf_mobile_notice': 'Để xem tệp PDF này, vui lòng nhấp vào nút bên dưới để mở trong trình xem trên thiết bị của bạn.',
                'opens_new_tab': 'mở trong tab mới',
                'open_pdf': 'Mở PDF'
            },
            'zh': {
                download: '下载',
                preview: '预览 PDF',
                expand: '放大',
                expand_image: '放大图片',
                expand_image_desc: '放大图片和描述',
                'image and description': '图片和描述',
                untitled: '无标题',
                'image_dialog_label': '图片查看与描述',
                'full_desc_prefix': '完整图片描述：',
                'close_dialog': '关闭对话框',
                'scroll_left': '向左滚动',
                'scroll_right': '向右滚动',
                'scroll_up': '向上滚动',
                'scroll_down': '向下滚动',
                'loading_high_res': '正在加载高分辨率图片…',
                'pdf_viewer_title': 'PDF 查看器',
                'pdf_mobile_notice': '若要查看此 PDF，请点击下方按钮在设备的默认阅读器中打开。',
                'opens_new_tab': '在新标签页中打开',
                'open_pdf': '打开 PDF'
            },
            'ar': {
                download: 'تحميل',
                preview: 'معاينة PDF',
                expand: 'توسيع',
                expand_image: 'توسيع الصورة',
                expand_image_desc: 'توسيع الصورة والوصف',
                'image and description': 'الصورة والوصف',
                untitled: 'بدون عنوان',
                'image_dialog_label': 'عرض الصورة والوصف',
                'full_desc_prefix': 'وصف الصورة الكامل:',
                'close_dialog': 'إغلاق الحوار',
                'scroll_left': 'تمرير لليسار',
                'scroll_right': 'تمرير لليمين',
                'scroll_up': 'تمرير للأعلى',
                'scroll_down': 'تمرير للأسفل',
                'loading_high_res': 'جارٍ تحميل الصورة عالية الدقة…',
                'pdf_viewer_title': 'عارض PDF',
                'pdf_mobile_notice': 'لعرض ملف PDF هذا، يُرجى النقر على الزر أدناه لفتحه في العارض المدمج بجهازك.',
                'opens_new_tab': 'يفتح في علامة تبويب جديدة',
                'open_pdf': 'فتح PDF'
            },
            'ko': {
                download: '다운로드',
                preview: 'PDF 미리보기',
                expand: '확대',
                expand_image: '이미지 확대',
                expand_image_desc: '이미지 및 설명 확대',
                'image and description': '이미지 및 설명',
                untitled: '제목 없음',
                'image_dialog_label': '이미지 보기 및 설명',
                'full_desc_prefix': '전체 이미지 설명:',
                'close_dialog': '대화 상자 닫기',
                'scroll_left': '왼쪽으로 스크롤',
                'scroll_right': '오른쪽으로 스크롤',
                'scroll_up': '위로 스크롤',
                'scroll_down': '아래로 스크롤',
                'loading_high_res': '고해상도 이미지 로딩 중…',
                'pdf_viewer_title': 'PDF 뷰어',
                'pdf_mobile_notice': '이 PDF를 보려면 아래 버튼을 클릭하여 기기의 기본 뷰어에서 여세요.',
                'opens_new_tab': '새 탭에서 열림',
                'open_pdf': 'PDF 열기'
            },
            'so': {
                download: 'Soo dejiso',
                preview: 'Hordhac PDF',
                expand: 'Balaadhi',
                expand_image: 'Balaadhi sawirka',
                expand_image_desc: 'Balaadhi sawirka iyo sharaxaadda',
                'image and description': 'sawirka iyo sharaxaadda',
                untitled: 'Cinwaanka ma leh',
                'image_dialog_label': 'Muuqaalka Sawirka iyo Sharaxaadda',
                'full_desc_prefix': 'Sharaxaadda Sawirka oo Dhameystiran:',
                'close_dialog': 'Xir daaqadda',
                'scroll_left': 'U wareeg bidix',
                'scroll_right': 'U wareeg midig',
                'scroll_up': 'U wareeg kor',
                'scroll_down': 'U wareeg hoos',
                'loading_high_res': 'Sawirka tayada sare leh ayaa la soo dejinayaa…',
                'pdf_viewer_title': 'Daawadaha PDF',
                'pdf_mobile_notice': 'Si aad u aragto PDF-kan, fadlan guji badhanka hoose si aad ugu furto daawadaha qalabkaaga.',
                'opens_new_tab': 'waxay ku furmaysaa tab cusub',
                'open_pdf': 'Fur PDF'
            }
        };

        const defaults = {
            download: 'Download',
            preview: 'Preview PDF',
            expand: 'Expand',
            expand_image: 'Expand image',
            expand_image_desc: 'Expand image and description',
            'image and description': 'image and description',
            untitled: 'Untitled',
            'image_dialog_label': 'Image View and Description',
            'full_desc_prefix': 'Full Image Description:',
            'close_dialog': 'Close dialog',
            'scroll_left': 'Scroll left',
            'scroll_right': 'Scroll right',
            'scroll_up': 'Scroll up',
            'scroll_down': 'Scroll down',
            'loading_high_res': 'Loading high-resolution image…',
            'pdf_viewer_title': 'PDF Viewer',
            'pdf_mobile_notice': 'To view this PDF, please click the button below to open it in your device\'s native viewer.',
            'opens_new_tab': 'opens in a new tab',
            'open_pdf': 'Open PDF'
        };

        if (langCode && translations[langCode] && translations[langCode][key]) {
            return translations[langCode][key];
        }

        return defaults[key] || '';
    }

    /**
     * Sends an AJAX request to track a PDF event.
     */
    function trackPdfEvent(action, filename) {
        if (!settings.ajax_url || !settings.nonce) return;
        const formData = new URLSearchParams();
        formData.append('action', action);
        formData.append('filename', filename);
        formData.append('nonce', settings.nonce);
        fetch(settings.ajax_url, { method: 'POST', body: formData }).catch(e => console.error('Spinnaker Track Error:', e));
    }

    function initLightboxes() {
        // --- Setup Image Lightboxes ---
        document.querySelectorAll("img.image-lightbox-trigger, img[class*='image-lightbox-trigger-']").forEach((img, i) => {
            if (img.dataset.spinnakerProcessed) return;
            setupImage(img, i, img.className);
        });
        document.querySelectorAll("[class*='image-lightbox-trigger-container']").forEach((container, i) => {
            const img = container.querySelector('img');
            if (img && !img.dataset.spinnakerProcessed) setupImage(img, `container-${i}`, container.className);
        });

        // --- Setup PDF Lightboxes ---
        document.querySelectorAll("a.pdf-lightbox-trigger, a[class*='pdf-lightbox-trigger-']").forEach((link, i) => {
            if (link.dataset.spinnakerProcessed) return;
            setupPdfLink(link, i, link.className);
        });
        document.querySelectorAll("[class*='pdf-lightbox-trigger-container']").forEach((container, i) => {
            let link = container.querySelector('a[href$=".pdf"]') || container.querySelector('a[download]') || container.querySelector('a');
            if (link && !link.dataset.spinnakerProcessed) {
                setupPdfLink(link, `container-${i}`, container.className);
            }
        });
    }

    function setupImage(img, index, classString) {
        img.dataset.spinnakerProcessed = 'true';
        let figcaptionElement = null;
        const figure = img.closest('figure');
        if (figure) {
            const figcaption = figure.querySelector('figcaption');
            if (figcaption && figcaption.textContent.trim().length > 0) {
                figcaptionElement = figcaption;
                figcaption.style.display = 'none';
            }
        }
        const hasDescription = img.hasAttribute('data-description') || img.hasAttribute('title');
        const dialogId = `spinnaker-dialog-img-${index}`;
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'spinnaker-image-trigger';

        const untitledText = getLocalizedText(classString, 'untitled');
        const altText = img.alt || untitledText;

        let screenReaderText = hasDescription
            ? `${getLocalizedText(classString, 'expand')} ${altText} ${getLocalizedText(classString, 'image and description')}`
            : `${getLocalizedText(classString, 'expand_image')} ${altText}`;

        button.setAttribute('aria-label', screenReaderText);
        button.setAttribute('data-dialog-id', dialogId);

        // Ensure image fits comfortably inside the trigger button without overriding editor dimensions
        img.style.maxWidth = '100%';
        img.style.height = 'auto';
        img.style.display = 'block';

        img.parentNode.insertBefore(button, img);
        button.appendChild(img);

        const visualLabel = document.createElement('span');
        visualLabel.className = 'spinnaker-image-trigger-label';
        visualLabel.textContent = getLocalizedText(classString, 'expand') + ' ';
        if (hasDescription) {
            const srLabel = document.createElement('span');
            srLabel.className = 'screen-reader-description';
            srLabel.textContent = getLocalizedText(classString, 'image and description');
            visualLabel.appendChild(srLabel);
        }
        button.appendChild(visualLabel);

        const dialog = document.createElement('dialog');
        dialog.id = dialogId;
        dialog.className = 'spinnaker-dialog-lightbox';

        const closeBtn = document.createElement('button');
        closeBtn.id = `${dialogId}-close`;
        closeBtn.className = 'spinnaker-close-button';
        closeBtn.innerHTML = '&times;';
        closeBtn.setAttribute('aria-label', getLocalizedText(classString, 'close_dialog'));
        closeBtn.setAttribute('aria-labelledby', `${closeBtn.id} ${dialogId}-title`);
        dialog.appendChild(closeBtn);

        const srDesc = document.createElement('span');
        srDesc.className = 'screen-reader-description';
        let descText = img.getAttribute('data-description') || img.alt || '';
        const titleText = img.getAttribute('title');
        if (titleText && !img.getAttribute('data-description')) {
            descText = titleText;
            img.removeAttribute('title');
        }
        srDesc.textContent = `${getLocalizedText(classString, 'full_desc_prefix')} ${descText}`;
        dialog.appendChild(srDesc);

        const dialogTitle = document.createElement('h2');
        dialogTitle.id = `${dialogId}-title`;
        dialogTitle.className = 'screen-reader-description';
        dialogTitle.textContent = getLocalizedText(classString, 'image_dialog_label');
        dialog.appendChild(dialogTitle);
        dialog.setAttribute('aria-labelledby', dialogTitle.id);

        // Build dialog DOM immediately with the current thumbnail (instant open, 0ms blank wait)
        const imageWrapper = document.createElement('div');
        imageWrapper.className = 'spinnaker-image-wrapper';
        const dialogImage = document.createElement('img');
        dialogImage.className = 'spinnaker-dialog-image';
        dialogImage.src = img.src;
        dialogImage.alt = img.alt;
        imageWrapper.appendChild(dialogImage);
        dialog.appendChild(imageWrapper);

        const dataCredit = img.getAttribute('data-credit') || '';
        const creditLink = img.getAttribute('data-credit-link');
        if (figcaptionElement || dataCredit) {
            const creditContainer = document.createElement('div');
            creditContainer.className = 'spinnaker-credit-container';
            if (figcaptionElement) {
                const figElement = document.createElement('span');
                figElement.className = 'spinnaker-figcaption';

                // Safely clone all child nodes (preserving <a>, <em>, etc. without innerHTML)
                Array.from(figcaptionElement.childNodes).forEach(node => {
                    figElement.appendChild(node.cloneNode(true));
                });

                creditContainer.appendChild(figElement);
                if (dataCredit) {
                    const separator = document.createElement('span');
                    separator.className = 'spinnaker-credit-separator';
                    separator.textContent = ' • ';
                    creditContainer.appendChild(separator);
                }
            }
            if (dataCredit) {
                const hasLinks = /<a\s/i.test(dataCredit);
                const useAnchor = creditLink && !hasLinks;
                let creditElement = useAnchor ? document.createElement('a') : document.createElement('span');
                if (useAnchor) {
                    let processedLink = creditLink.trim();
                    if (!processedLink.match(/^https?:\/\//i)) processedLink = 'https://' + processedLink.replace(/^\/\//, '');
                    creditElement.href = processedLink;
                }
                creditElement.className = 'spinnaker-image-credit';
                creditElement.innerHTML = dataCredit;
                creditContainer.appendChild(creditElement);
            }
            // Ensure all links inside the credit container open in a new tab and inform the user
            const newTabSvg = '<svg class="spinnaker-new-tab-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display: inline-block; vertical-align: -0.125em; margin-left: 0.2em;"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" /><polyline points="15 3 21 3 21 9" /><line x1="10" y1="14" x2="21" y2="3" /></svg>';
            creditContainer.querySelectorAll('a').forEach(a => {
                a.setAttribute('target', '_blank');
                a.setAttribute('rel', 'noopener noreferrer');
                a.insertAdjacentHTML('beforeend', newTabSvg);

                const notice = document.createElement('span');
                notice.className = 'screen-reader-description';
                notice.textContent = ` (${getLocalizedText(classString, 'opens_new_tab')})`;
                a.appendChild(notice);
            });
            dialog.appendChild(creditContainer);
        }

        const downloadBtn = document.createElement('a');
        downloadBtn.className = 'spinnaker-download-button';
        downloadBtn.textContent = getLocalizedText(classString, 'download');
        downloadBtn.href = img.src;
        downloadBtn.setAttribute('download', '');
        dialog.appendChild(downloadBtn);

        // Loading badge overlay
        const loadingBadge = document.createElement('div');
        
        // Strip WordPress dimension suffix (e.g., -150x150)
        const fullSizeUrl = img.src.replace(/-\d+x\d+(?=\.[a-zA-Z0-9]{3,4}(?:$|\?))/i, '');
        const hasHighRes = fullSizeUrl !== img.src;
        
        loadingBadge.className = 'spinnaker-loading-badge';
        loadingBadge.setAttribute('aria-live', 'polite');
        loadingBadge.textContent = getLocalizedText(classString, 'loading_high_res');
        dialog.appendChild(loadingBadge);

        // Helper to adjust dialog image fit
        function fitDialogImage(naturalW, naturalH) {
            const scrollbarWidth = getScrollbarWidth();
            const adjW = (window.innerWidth * 0.9) - scrollbarWidth;
            const adjH = (window.innerHeight * 0.9) - scrollbarWidth;
            const viewportRatio = adjW / adjH;
            const imageRatio = naturalW / naturalH;

            dialogImage.style.height = imageRatio > viewportRatio ? `${adjH}px` : 'auto';
            dialogImage.style.width = imageRatio > viewportRatio ? 'auto' : `${adjW}px`;
        }

        // Initialize sizing based on existing thumbnail
        if (img.naturalWidth && img.naturalHeight) {
            fitDialogImage(img.naturalWidth, img.naturalHeight);
        }

        // Just-in-time prefetch handling
        let prefetchStarted = false;
        let highResReady = false;
        let highResImg = null;

        function startPrefetch() {
            if (prefetchStarted || !hasHighRes) return;
            prefetchStarted = true;

            highResImg = new window.Image();
            highResImg.onload = function() {
                highResReady = true;
                // Swap in the crisp image
                dialogImage.src = fullSizeUrl;
                dialogImage.classList.remove('spinnaker-is-loading');
                loadingBadge.style.display = 'none';
                fitDialogImage(highResImg.naturalWidth, highResImg.naturalHeight);
            };
            highResImg.onerror = function() {
                // If high-res fails to load, gracefully retain the thumbnail
                dialogImage.classList.remove('spinnaker-is-loading');
                loadingBadge.style.display = 'none';
            };
            highResImg.src = fullSizeUrl;
        }

        // Start prefetch only when user interacts with the trigger
        button.addEventListener('pointerenter', startPrefetch, { once: true });
        button.addEventListener('focus', startPrefetch, { once: true });

        // When dialog opens, check if high-res is still loading
        button.addEventListener('click', function() {
            startPrefetch(); // Fallback for direct clicks without prior hover/focus (e.g. mobile tap)
            if (hasHighRes && !highResReady) {
                dialogImage.classList.add('spinnaker-is-loading');
                loadingBadge.style.display = 'block';
            }
        });

        document.body.appendChild(dialog);
    }

    function setupPdfLink(link, index, classString) {
        link.dataset.spinnakerProcessed = 'true';
        
        // Restore the label
        const labelSpan = document.createElement('span');
        labelSpan.className = 'spinnaker-pdf-trigger-label';
        labelSpan.textContent = '\u00A0[' + getLocalizedText(classString, 'preview') + ']';
        link.appendChild(labelSpan);

        const dialogId = `spinnaker-dialog-pdf-${index}`;
        link.setAttribute('data-dialog-id', dialogId);
        
        const dialog = document.createElement('dialog');
        dialog.id = dialogId;
        dialog.className = 'spinnaker-dialog-lightbox';

        // Always append the mobile notice
        const mobileNotice = document.createElement('div');
        mobileNotice.className = 'spinnaker-mobile-notice';

        const noticeP = document.createElement('p');
        noticeP.textContent = getLocalizedText(classString, 'pdf_mobile_notice');
        mobileNotice.appendChild(noticeP);

        const openBtn = document.createElement('a');
        openBtn.href = link.getAttribute('href');
        openBtn.className = 'spinnaker-download-button';
        openBtn.target = '_blank';
        openBtn.textContent = getLocalizedText(classString, 'open_pdf');
        mobileNotice.appendChild(openBtn);

        dialog.appendChild(mobileNotice);

        // Always append the iframe
        const iframe = document.createElement('iframe');
        iframe.src = link.getAttribute('href');
        iframe.className = 'spinnaker-pdf-viewer';
        dialog.appendChild(iframe);

        const downloadBtn = document.createElement('a');
        downloadBtn.className = 'spinnaker-download-button';
        downloadBtn.textContent = getLocalizedText(classString, 'download');
        downloadBtn.href = link.getAttribute('href');
        downloadBtn.setAttribute('download', '');
        dialog.appendChild(downloadBtn);

        const closeBtn = document.createElement('button');
        closeBtn.className = 'spinnaker-close-button';
        closeBtn.innerHTML = '&times;';
        closeBtn.setAttribute('aria-label', getLocalizedText(classString, 'close_dialog'));
        dialog.appendChild(closeBtn);
        
        document.body.appendChild(dialog);
    }



    /**
     * Sets initial scroll position based on data-position and adds
     * directional scroll buttons when the image overflows the viewport.
     * Supports: left | right | top | bottom | center
     */
    function setupImageControls(dialog, imageWrapper, originalImg, classString) {
        requestAnimationFrame(() => {
            const position = originalImg.getAttribute('data-position') || 'center';

            if (position === 'right') {
                imageWrapper.scrollLeft = imageWrapper.scrollWidth;
            } else if (position === 'left') {
                imageWrapper.scrollLeft = 0;
            } else if (position === 'bottom') {
                imageWrapper.scrollTop = imageWrapper.scrollHeight;
            } else if (position === 'top') {
                imageWrapper.scrollTop = 0;
            } else if (position === 'center') {
                imageWrapper.scrollLeft = (imageWrapper.scrollWidth - imageWrapper.clientWidth) / 2;
                imageWrapper.scrollTop = (imageWrapper.scrollHeight - imageWrapper.clientHeight) / 2;
            }

            const hasHorizontalScroll = imageWrapper.scrollWidth > imageWrapper.clientWidth + 1;
            const hasVerticalScroll = imageWrapper.scrollHeight > imageWrapper.clientHeight + 1;

            let insertAfter = imageWrapper;
            const insertScrollBtn = (btn) => {
                insertAfter.insertAdjacentElement('afterend', btn);
                insertAfter = btn;
            };

            if (hasHorizontalScroll) {
                const scrollLeftBtn = document.createElement('button');
                scrollLeftBtn.className = 'spinnaker-scroll-button left';
                scrollLeftBtn.innerHTML = '<span class="spinnaker-scroll-icon" aria-hidden="true">&lt;</span>';
                scrollLeftBtn.setAttribute('aria-label', getLocalizedText(classString, 'scroll_left'));
                scrollLeftBtn.addEventListener('click', () => {
                    imageWrapper.scrollBy({ left: -200, behavior: 'smooth' });
                });
                insertScrollBtn(scrollLeftBtn);

                const scrollRightBtn = document.createElement('button');
                scrollRightBtn.className = 'spinnaker-scroll-button right';
                scrollRightBtn.innerHTML = '<span class="spinnaker-scroll-icon" aria-hidden="true">&gt;</span>';
                scrollRightBtn.setAttribute('aria-label', getLocalizedText(classString, 'scroll_right'));
                scrollRightBtn.addEventListener('click', () => {
                    imageWrapper.scrollBy({ left: 200, behavior: 'smooth' });
                });
                insertScrollBtn(scrollRightBtn);
            }

            if (hasVerticalScroll) {
                const scrollTopBtn = document.createElement('button');
                scrollTopBtn.className = 'spinnaker-scroll-button up';
                scrollTopBtn.innerHTML = '<span class="spinnaker-scroll-icon" aria-hidden="true">&lt;</span>';
                scrollTopBtn.setAttribute('aria-label', getLocalizedText(classString, 'scroll_up'));
                scrollTopBtn.addEventListener('click', () => {
                    imageWrapper.scrollBy({ top: -200, behavior: 'smooth' });
                });
                insertScrollBtn(scrollTopBtn);

                const scrollBottomBtn = document.createElement('button');
                scrollBottomBtn.className = 'spinnaker-scroll-button down';
                scrollBottomBtn.innerHTML = '<span class="spinnaker-scroll-icon" aria-hidden="true">&lt;</span>';
                scrollBottomBtn.setAttribute('aria-label', getLocalizedText(classString, 'scroll_down'));
                scrollBottomBtn.addEventListener('click', () => {
                    imageWrapper.scrollBy({ top: 200, behavior: 'smooth' });
                });
                insertScrollBtn(scrollBottomBtn);
            }
        });
    }

    function addEventListeners() {
        document.querySelectorAll('.spinnaker-image-trigger').forEach(button => {
            button.addEventListener('click', () => {
                const dialog = document.getElementById(button.dataset.dialogId);
                if (dialog) {
                    lastFocusedElement = button;
                    toggleBackgroundScrolling(true);
                    dialog.showModal();
                    const imageWrapper = dialog.querySelector('.spinnaker-image-wrapper');
                    const originalImg = button.querySelector('img');
                    if (imageWrapper && originalImg) {
                        setupImageControls(dialog, imageWrapper, originalImg, originalImg.className);
                    }
                    const closeBtn = dialog.querySelector('.spinnaker-close-button');
                    requestAnimationFrame(() => {
                        if (closeBtn) closeBtn.focus();
                    });
                }
            });
        });

        document.querySelectorAll("a[data-dialog-id*='spinnaker-dialog-pdf-']").forEach(link => {
            link.addEventListener('click', (event) => {
                event.preventDefault();
                const dialog = document.getElementById(link.dataset.dialogId);
                if (dialog) {
                    lastFocusedElement = link;
                    const pdfUrl = link.getAttribute('href');
                    const pdfFileName = pdfUrl.substring(pdfUrl.lastIndexOf('/') + 1);
                    trackPdfEvent('spinnaker_track_pdf_view', pdfFileName);
                    if (!dialog.querySelector('iframe')) {
                        const iframe = document.createElement('iframe');
                        iframe.className = 'spinnaker-pdf-viewer';
                        iframe.src = pdfUrl;
                        iframe.title = getLocalizedText(link.className, 'pdf_viewer_title');
                        dialog.appendChild(iframe);
                    }
                    toggleBackgroundScrolling(true);
                    dialog.showModal();

                    const downloadBtns = dialog.querySelectorAll('.spinnaker-download-button');
                    const desktopDownloadBtn = dialog.querySelector(':scope > .spinnaker-download-button');
                    if (desktopDownloadBtn) {
                        desktopDownloadBtn.focus();
                    }

                    downloadBtns.forEach(btn => {
                        btn.addEventListener('click', function trackDownload() {
                            trackPdfEvent('spinnaker_track_pdf_download', pdfFileName);
                        }, { once: true });
                    });
                }
            });
        });

        document.querySelectorAll('.spinnaker-dialog-lightbox').forEach(dialog => {
            dialog.querySelector('.spinnaker-close-button').addEventListener('click', () => dialog.close());
            dialog.addEventListener('click', (e) => {
                if (e.target === dialog) dialog.close();
            });

            dialog.addEventListener('keydown', (e) => {
                if (e.key !== 'Tab') return;
                const focusable = Array.from(dialog.querySelectorAll(
                    'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])'
                )).filter(el => el.offsetParent !== null);
                if (focusable.length === 0) return;

                const first = focusable[0];
                const last = focusable[focusable.length - 1];

                if (e.shiftKey && document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                } else if (!e.shiftKey && document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            });

            dialog.addEventListener('close', () => {
                const iframe = dialog.querySelector('iframe');
                if (iframe) iframe.remove();
                dialog.querySelectorAll('.spinnaker-scroll-button').forEach(btn => btn.remove());
                toggleBackgroundScrolling(false);

                if (lastFocusedElement) {
                    requestAnimationFrame(() => {
                        lastFocusedElement.focus({ preventScroll: true });
                        lastFocusedElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    });
                }
            });
        });
    }

    initLightboxes();
    addEventListeners();
});
