import * as FilePondModule from 'filepond';
import FilePondPluginImagePreview from 'filepond-plugin-image-preview';
import FilePondPluginFileValidateSize from 'filepond-plugin-file-validate-size';
import FilePondPluginFileValidateType from 'filepond-plugin-file-validate-type';
import FilePondPluginImageCrop from 'filepond-plugin-image-crop';
import FilePondPluginImageResize from 'filepond-plugin-image-resize';
import FilePondPluginImageTransform from 'filepond-plugin-image-transform';
import FilePondPluginFileEncode from 'filepond-plugin-file-encode';

import '../../css/vibe/filepond.css';
import {
    evalCallback,
    bindDialogLightDismissFallback,
    isSafeUrl,
    isSameOriginUrl,
    buildApiRequest,
    buildApiHeadersSync,
    applyApiRequestToXhr,
    appendUrlParams,
} from './core';

function isCloudSignedUrl(url) {
    return typeof url === 'string' && (
        url.includes('X-Amz-Signature')
        || url.includes('AWSAccessKeyId')
        || url.includes('GoogleAccessId')
        || url.includes('X-Goog-Signature')
    );
}

const FilePond = FilePondModule.create ? FilePondModule : (FilePondModule.default || FilePondModule);
const resolvePlugin = (p) => (typeof p === 'function' ? p : (p && p.default ? p.default : p));
const SVG_NS = 'http://www.w3.org/2000/svg';

function createSvg(attrs, children) {
    const svg = document.createElementNS(SVG_NS, 'svg');
    Object.entries(attrs).forEach(([k, v]) => svg.setAttribute(k, String(v)));
    children.forEach(([tag, cAttrs]) => {
        const node = document.createElementNS(SVG_NS, tag);
        Object.entries(cAttrs).forEach(([k, v]) => node.setAttribute(k, String(v)));
        svg.appendChild(node);
    });
    return svg;
}

function createDocIconWrapper(badgeClass, badgeLabel) {
    const wrap = document.createElement('div');
    wrap.className = 'filepond--doc-icon-wrapper';
    wrap.appendChild(createSvg({ class: 'filepond--doc-sheet-svg', viewBox: '0 0 32 38', fill: 'none' }, [
        ['path', { d: 'M2 4C2 2.89543 2.89543 2 4 2H19.5858C20.1163 2 20.625 2.21071 21 2.58579L29.4142 11C29.7893 11.375 30 11.8837 30 12.4142V34C30 35.1046 29.1046 36 28 36H4C2.89543 36 2 35.1046 2 34V4Z', class: 'filepond--doc-sheet-bg', stroke: 'currentColor', 'stroke-width': '1.75' }],
        ['path', { d: 'M19 2V10C19 11.1046 19.8954 12 21 12H29', stroke: 'currentColor', 'stroke-width': '1.75', 'stroke-linejoin': 'round' }],
    ]));
    const badge = document.createElement('span');
    badge.className = `filepond--ext-badge ${badgeClass}`;
    badge.textContent = badgeLabel;
    wrap.appendChild(badge);
    return wrap;
}

// Register plugins globally
if (FilePond && typeof FilePond.registerPlugin === 'function') {
    FilePond.registerPlugin(
        resolvePlugin(FilePondPluginFileValidateSize),
        resolvePlugin(FilePondPluginFileValidateType),
        resolvePlugin(FilePondPluginImagePreview),
        resolvePlugin(FilePondPluginImageCrop),
        resolvePlugin(FilePondPluginImageResize),
        resolvePlugin(FilePondPluginImageTransform),
        resolvePlugin(FilePondPluginFileEncode)
    );
}

// Expose FilePond to window for custom user scripts
window.FilePond = FilePond;

/**
 * Global lightbox modal for viewing full-size image previews
 */
function openImageLightbox(src, title, i18n = {}) {
    if (!isSafeUrl(src, true, true)) return;
    let backdrop = document.getElementById('vibe-filepond-lightbox');
    const closeText = i18n.close || 'Close';
    const previewAlt = title || i18n.image_preview || 'Image preview';

    if (!backdrop) {
        backdrop = document.createElement('dialog');
        backdrop.id = 'vibe-filepond-lightbox';
        backdrop.setAttribute('closedby', 'any');
        backdrop.className = 'filepond--lightbox-backdrop';

        const closeButton = document.createElement('button');
        closeButton.type = 'button';
        closeButton.className = 'filepond--lightbox-close';
        closeButton.title = closeText;
        closeButton.setAttribute('aria-label', closeText);
        closeButton.appendChild(createSvg({
            class: 'w-5 h-5',
            viewBox: '0 0 24 24',
            fill: 'none',
            stroke: 'currentColor',
            'stroke-width': '2.5',
            'stroke-linecap': 'round',
            'stroke-linejoin': 'round',
        }, [
            ['line', { x1: '18', y1: '6', x2: '6', y2: '18' }],
            ['line', { x1: '6', y1: '6', x2: '18', y2: '18' }],
        ]));

        const content = document.createElement('div');
        content.className = 'filepond--lightbox-content';
        const imgNode = document.createElement('img');
        imgNode.className = 'filepond--lightbox-img';
        imgNode.src = '';
        imgNode.alt = '';
        const captionNode = document.createElement('div');
        captionNode.className = 'filepond--lightbox-caption';
        content.append(imgNode, captionNode);
        backdrop.append(closeButton, content);
        document.body.appendChild(backdrop);

        const close = () => {
            backdrop.classList.remove('active');
            if (backdrop.open) backdrop.close();
        };

        closeButton.addEventListener('click', (e) => {
            e.stopPropagation();
            close();
        });

        backdrop.addEventListener('close', () => {
            backdrop.classList.remove('active');
        });

        bindDialogLightDismissFallback(backdrop, close);
    }

    const closeBtn = backdrop.querySelector('.filepond--lightbox-close');
    if (closeBtn) {
        closeBtn.setAttribute('title', closeText);
        closeBtn.setAttribute('aria-label', closeText);
    }

    const img = backdrop.querySelector('.filepond--lightbox-img');
    const cap = backdrop.querySelector('.filepond--lightbox-caption');
    img.src = src;
    img.alt = previewAlt;
    cap.textContent = title || '';

    if (typeof backdrop.showModal === 'function') {
        if (!backdrop.open) backdrop.showModal();
    } else {
        backdrop.setAttribute('open', '');
    }
    requestAnimationFrame(() => {
        backdrop.classList.add('active');
    });
}

// Blob URL tracking is per-instance (see _blobUrls in vibeFilepond) to prevent
// cross-instance revocation bugs where destroying one instance breaks others.
// [FIX BUG-4] Helper registers a URL into the given per-instance Set.
function registerCreatedBlobUrl(url, blobUrlSet) {
    if (url && typeof url === 'string' && url.startsWith('blob:') && blobUrlSet instanceof Set) {
        blobUrlSet.add(url);
    }
    return url;
}

// [FIX WARN-1] FilePond FileStatus enum with fallback for version compatibility.
// Using the enum prevents silent breakage if FilePond changes numeric status values.
const FileStatus = (FilePondModule && FilePondModule.FileStatus) || {
    INIT: 1,
    IDLE: 2,
    PROCESSING: 3,
    PROCESSING_COMPLETE: 5,
    PROCESSING_ERROR: 6,
    LOADING: 7,
    LOAD_ERROR: 8,
    PROCESSING_QUEUED: 9
};

const FileOrigin = (FilePondModule && FilePondModule.FileOrigin) || {
    INPUT: 1,
    LIMBO: 2,
    LOCAL: 3
};

function isSameOrigin(url) {
    if (!url || typeof url !== 'string') return false;
    if (url.startsWith('/') && !url.startsWith('//')) return true;
    try {
        const parsed = new URL(url, window.location.origin);
        return parsed.origin === window.location.origin;
    } catch (e) {
        return false;
    }
}

function resolveUploadMimeType(fileName, rawType) {
    if (rawType && typeof rawType === 'string' && rawType.trim() !== '') {
        return rawType.trim();
    }

    const ext = (String(fileName || '').split('.').pop() || '').toLowerCase();
    const extMap = {
        mp4: 'video/mp4',
        webm: 'video/webm',
        mov: 'video/quicktime',
        m4v: 'video/x-m4v',
        ogg: 'video/ogg',
        ogv: 'video/ogg',
        jpg: 'image/jpeg',
        jpeg: 'image/jpeg',
        png: 'image/png',
        webp: 'image/webp',
        gif: 'image/gif',
        avif: 'image/avif',
        svg: 'image/svg+xml',
    };

    return extMap[ext] || 'application/octet-stream';
}

/**
 * Attaches modern preview thumbnail for images or document icon with badge for other files
 */
// [FIX BUG-4] Accepts per-instance blobUrlSet to avoid global Set cross-contamination
function attachCustomFileIcon(item, blobUrlSet, forceUpdate = false, comp = null) {
    if (!item) return;

    const findItemEl = () => {
        if (comp && comp.pond && comp.pond.element) {
            const root = comp.pond.element;
            const byId = document.getElementById(`filepond--item-${item.id}`);
            if (byId && root.contains(byId)) return byId;

            const allItems = Array.from(root.querySelectorAll('li.filepond--item'));
            const matched = allItems.find(el => {
                const elId = el.id || '';
                const dataId = el.getAttribute('data-filepond-item-id') || '';
                return elId === `filepond--item-${item.id}` ||
                       dataId === String(item.id) ||
                       elId.endsWith(`-${item.id}`);
            });
            if (matched) return matched;

            if (typeof comp.pond.getFiles === 'function') {
                const files = comp.pond.getFiles();
                const idx = files.findIndex(f => String(f.id) === String(item.id) || f === item);
                if (idx !== -1 && allItems[idx]) return allItems[idx];
            }
        }
        if (item.element && item.element.querySelector) return item.element;
        if (item.id) {
            return document.getElementById(`filepond--item-${item.id}`);
        }
        return null;
    };

    const formatBytes = (bytes, decimals = 1) => {
        if (!+bytes) return '0 B';
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['B', 'KB', 'MB', 'GB', 'TB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return `${parseFloat((bytes / Math.pow(k, i)).toFixed(dm))} ${sizes[i]}`;
    };

    const render = () => {
        try {
            const itemEl = findItemEl();
            if (!itemEl) return;

            const i18n = comp?.config?.i18n || {};

            // Check if avatar mode
            const wrapper = itemEl.closest('.vibe-filepond-avatar') || itemEl.closest('.vibe-filepond.vibe-filepond-avatar');
            const rootEl = itemEl.closest('.filepond--root');
            const isAvatar = Boolean(wrapper || (rootEl && (rootEl.classList.contains('vibe-filepond-avatar') || rootEl.dataset.stylePanelLayout?.includes('circle'))));

            const fileWrapper = itemEl.querySelector('.filepond--file');
            if (!fileWrapper) return;

        const file = item.file;
        let name = (file && file.name) ? file.name : (item.filename || '');
        if (!name && typeof item.source === 'string') {
            try {
                name = decodeURIComponent(item.source.split('/').pop().split('?')[0]);
            } catch (e) {
                name = item.source.split('/').pop().split('?')[0];
            }
        }

        // Special handling for Avatar Mode:
        // Render crisp circular <img> inside avatar wrapper to display preloaded S3 images and local uploads without canvas CORS blanking
        if (isAvatar) {
            let avatarImgUrl = null;
            if (file instanceof File || file instanceof Blob) {
                if (file.size > 0) {
                    avatarImgUrl = URL.createObjectURL(file);
                    registerCreatedBlobUrl(avatarImgUrl, blobUrlSet);
                }
            }
            if (!avatarImgUrl) {
                if (typeof item.source === 'string' && item.source.length > 0) {
                    avatarImgUrl = item.source;
                } else if (typeof item.file === 'string' && item.file.length > 0) {
                    avatarImgUrl = item.file;
                }
            }

            const showAvatarFallback = () => {
                let fallback = fileWrapper.querySelector('.filepond--avatar-fallback');
                if (!fallback) {
                    fallback = document.createElement('div');
                    fallback.className = 'filepond--avatar-fallback';
                    const icon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                    icon.setAttribute('viewBox', '0 0 24 24');
                    icon.setAttribute('width', '26');
                    icon.setAttribute('height', '26');
                    icon.setAttribute('fill', 'none');
                    icon.setAttribute('stroke', 'currentColor');
                    icon.setAttribute('stroke-width', '1.75');
                    icon.setAttribute('stroke-linecap', 'round');
                    icon.setAttribute('stroke-linejoin', 'round');
                    icon.setAttribute('aria-hidden', 'true');
                    icon.innerHTML = '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>';
                    const labelEl = document.createElement('span');
                    labelEl.className = 'filepond--avatar-fallback-name';
                    fallback.appendChild(icon);
                    fallback.appendChild(labelEl);
                    fileWrapper.prepend(fallback);
                }
                const labelEl = fallback.querySelector('.filepond--avatar-fallback-name');
                if (labelEl) {
                    labelEl.textContent = name || 'Avatar';
                }
            };

            const hideAvatarFallback = () => {
                const fallback = fileWrapper.querySelector('.filepond--avatar-fallback');
                if (fallback) fallback.remove();
            };

            if (avatarImgUrl) {
                let avatarImg = fileWrapper.querySelector('.filepond--avatar-preview-img');
                if (!avatarImg) {
                    avatarImg = document.createElement('img');
                    avatarImg.className = 'filepond--avatar-preview-img';
                    avatarImg.alt = name || 'Avatar preview';
                    fileWrapper.prepend(avatarImg);
                }
                avatarImg.onload = () => {
                    avatarImg.style.display = '';
                    hideAvatarFallback();
                };
                avatarImg.onerror = () => {
                    avatarImg.style.display = 'none';
                    showAvatarFallback();
                };
                if (avatarImg.src !== avatarImgUrl) {
                    avatarImg.style.display = '';
                    hideAvatarFallback();
                    avatarImg.src = avatarImgUrl;
                } else if (avatarImg.complete && avatarImg.naturalWidth === 0) {
                    avatarImg.style.display = 'none';
                    showAvatarFallback();
                }
            } else {
                const staleImg = fileWrapper.querySelector('.filepond--avatar-preview-img');
                if (staleImg) staleImg.remove();
                showAvatarFallback();
            }
            return;
        }

        const ext = (name.split('.').pop() || '').toUpperCase();
        const isImage = (file && file.type && file.type.startsWith('image/')) ||
                        ['JPG', 'JPEG', 'PNG', 'GIF', 'WEBP', 'SVG', 'AVIF'].includes(ext);

        // Ensure filename is visible
        const infoMain = itemEl.querySelector('.filepond--file-info-main');
        if (infoMain && (!infoMain.textContent.trim() || infoMain.textContent === 'undefined') && name) {
            infoMain.textContent = name;
        }

        // Sanitize and ensure size text is accurate (never allow NaN GB to display)
        const infoSub = itemEl.querySelector('.filepond--file-info-sub');
        const calculatedSize = (file && typeof file.size === 'number' && !isNaN(file.size) && file.size > 0)
            ? file.size
            : (item.fileSize && !isNaN(item.fileSize) && item.fileSize > 0 ? item.fileSize : 0);

        if (infoSub) {
            if (calculatedSize > 0) {
                infoSub.textContent = formatBytes(calculatedSize);
                infoSub.style.display = '';
            } else if (infoSub.textContent.includes('NaN')) {
                infoSub.textContent = '';
            }

            if (!infoSub._sanitizedObserver) {
                infoSub._sanitizedObserver = new MutationObserver(() => {
                    if (infoSub.textContent.includes('NaN')) {
                        const latestFile = item.file;
                        const latestSize = (latestFile && typeof latestFile.size === 'number' && !isNaN(latestFile.size) && latestFile.size > 0)
                            ? latestFile.size
                            : (item.fileSize && !isNaN(item.fileSize) && item.fileSize > 0 ? item.fileSize : 0);
                        infoSub.textContent = latestSize > 0 ? formatBytes(latestSize) : '';
                    }
                });
                infoSub._sanitizedObserver.observe(infoSub, { childList: true, characterData: true, subtree: true });
            }
        }

        // Auto-fetch file size in background only for same-origin URLs if size is unknown
        const remoteSource = (typeof item.source === 'string' && item.source.length > 0)
            ? item.source
            : (typeof item.file === 'string' ? item.file : null);
        if (calculatedSize <= 0 && remoteSource && !item._sizeFetchStarted && isSameOrigin(remoteSource)) {
            item._sizeFetchStarted = true;
            buildApiRequest({
                component: 'filepond.head',
                el: comp?.$el || rootEl || null,
                url: remoteSource,
                method: 'HEAD',
                headers: comp?.config?.headers,
                params: comp?.config?.params,
                credentials: comp?.config?.credentials,
                beforeRequest: comp?.config?.beforeRequest,
                defaults: {},
            })
                .then(req => fetch(req.url, req.fetchOptions))
                .then(res => {
                    const len = res.headers.get('content-length');
                    if (len && +len > 0) {
                        const bytes = +len;
                        item.fileSize = bytes;
                        if (item.file && typeof item.file === 'object') {
                            item.file.size = bytes;
                        }
                        if (infoSub) {
                            infoSub.textContent = formatBytes(bytes);
                            infoSub.style.display = '';
                        }
                    }
                })
                .catch(() => {});
        }

        // Inject / Update Reorder Controls (Handle + Up/Down arrows)
        const isReorderEnabled = Boolean(
            (comp && (comp.config?.reorder || comp.config?.allowReorder)) ||
            rootEl?.classList.contains('allow-reorder') ||
            rootEl?.classList.contains('filepond--allow-reorder')
        );

        let handleGroup = fileWrapper.querySelector('.filepond--reorder-group');
        if (isReorderEnabled && !isAvatar) {
            fileWrapper.removeAttribute('draggable');
            const liItemEl = fileWrapper.closest('li.filepond--item');
            if (liItemEl) {
                liItemEl.removeAttribute('draggable');
            }

            if (!handleGroup) {
                const dragTitle = i18n.reorder_drag_title || 'Tahan dan seret untuk memindahkan urutan';
                const dragAria = i18n.reorder_drag_aria || 'Geser urutan';
                const upTitle = i18n.reorder_up || 'Pindah ke atas';
                const downTitle = i18n.reorder_down || 'Pindah ke bawah';

                handleGroup = document.createElement('div');
                handleGroup.className = 'filepond--reorder-group';
                handleGroup.setAttribute('data-filepond-reorder-handle', '');

                const dragHandle = document.createElement('div');
                dragHandle.className = 'filepond--reorder-handle';
                dragHandle.title = dragTitle;
                dragHandle.setAttribute('aria-label', dragAria);
                dragHandle.appendChild(createSvg({
                    width: '14', height: '14', viewBox: '0 0 24 24', fill: 'none',
                    stroke: 'currentColor', 'stroke-width': '2', 'stroke-linecap': 'round', 'stroke-linejoin': 'round',
                }, [
                    ['circle', { cx: '9', cy: '5', r: '1' }],
                    ['circle', { cx: '9', cy: '12', r: '1' }],
                    ['circle', { cx: '9', cy: '19', r: '1' }],
                    ['circle', { cx: '15', cy: '5', r: '1' }],
                    ['circle', { cx: '15', cy: '12', r: '1' }],
                    ['circle', { cx: '15', cy: '19', r: '1' }],
                ]));

                const arrows = document.createElement('div');
                arrows.className = 'filepond--reorder-arrows';

                const makeReorderBtn = (cls, title, points) => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = `filepond--reorder-btn ${cls}`;
                    btn.title = title;
                    btn.setAttribute('aria-label', title);
                    btn.appendChild(createSvg({
                        width: '10', height: '10', viewBox: '0 0 24 24', fill: 'none',
                        stroke: 'currentColor', 'stroke-width': '3', 'stroke-linecap': 'round', 'stroke-linejoin': 'round',
                    }, [['polyline', { points }]]));
                    return btn;
                };

                const upBtn = makeReorderBtn('filepond--reorder-btn-up', upTitle, '18 15 12 9 6 15');
                const downBtn = makeReorderBtn('filepond--reorder-btn-down', downTitle, '6 9 12 15 18 9');
                arrows.append(upBtn, downBtn);
                handleGroup.append(dragHandle, arrows);

                const preventDrag = (e) => {
                    e.stopPropagation();
                };
                upBtn.addEventListener('mousedown', preventDrag);
                downBtn.addEventListener('mousedown', preventDrag);
                upBtn.addEventListener('dragstart', (e) => { e.preventDefault(); e.stopPropagation(); });
                downBtn.addEventListener('dragstart', (e) => { e.preventDefault(); e.stopPropagation(); });

                upBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    e.preventDefault();
                    if (comp && typeof comp.moveUp === 'function') {
                        comp.moveUp(item.id);
                    }
                });

                downBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    e.preventDefault();
                    if (comp && typeof comp.moveDown === 'function') {
                        comp.moveDown(item.id);
                    }
                });

                // Insert AFTER icon container if it exists, otherwise prepend
                // This preserves icon visibility after reorder
                const existingIcon = fileWrapper.querySelector('.filepond--custom-file-icon');
                if (existingIcon) {
                    existingIcon.after(handleGroup);
                } else {
                    fileWrapper.prepend(handleGroup);
                }
            }
        } else if (handleGroup) {
            handleGroup.remove();
            handleGroup = null;
        }

        // Inject / Update Custom Download Action Button
        let downloadBtn = fileWrapper.querySelector('.filepond--action-download-item');
        if (!downloadBtn) {
            const downloadTitle = i18n.download_file || 'Unduh berkas';
            downloadBtn = document.createElement('button');
            downloadBtn.type = 'button';
            downloadBtn.className = 'filepond--file-action-button filepond--action-download-item';
            downloadBtn.setAttribute('title', downloadTitle);
            downloadBtn.setAttribute('aria-label', downloadTitle);
            const downloadIcon = createSvg({
                width: '18', height: '18', viewBox: '0 0 24 24', fill: 'none',
                stroke: 'currentColor', 'stroke-width': '2.2', 'stroke-linecap': 'round', 'stroke-linejoin': 'round',
            }, [
                ['path', { d: 'M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4' }],
                ['polyline', { points: '7 10 12 15 17 10' }],
                ['line', { x1: '12', y1: '15', x2: '12', y2: '3' }],
            ]);
            downloadBtn.replaceChildren(downloadIcon);

            // Only show download button for preloaded files or successfully uploaded files
            const isPreloaded = item.origin === FileOrigin.LOCAL || item.origin === FileOrigin.LIMBO || (typeof item.source === 'string' && (item.source.startsWith('http') || item.source.startsWith('/')));
            const isComplete = item.status === FileStatus.PROCESSING_COMPLETE || Boolean(item.serverId);
            if (!isPreloaded && !isComplete) {
                downloadBtn.style.display = 'none';
            } else {
                downloadBtn.style.display = '';
            }

            downloadBtn.addEventListener('click', async (e) => {
                e.stopPropagation();
                e.preventDefault();

                // Visual loading state on the button
                downloadBtn.disabled = true;
                downloadBtn.replaceChildren(createSvg({
                    class: 'animate-spin', width: '16', height: '16', viewBox: '0 0 24 24',
                    fill: 'none', stroke: 'currentColor', 'stroke-width': '2.5',
                }, [
                    ['circle', { class: 'opacity-25', cx: '12', cy: '12', r: '10', stroke: 'currentColor', 'stroke-width': '4' }],
                    ['path', { class: 'opacity-75', fill: 'currentColor', d: 'M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z' }],
                ]));

                const restoreBtn = () => {
                    downloadBtn.disabled = false;
                    downloadBtn.replaceChildren(downloadIcon);
                };

                const currentFile = item.file;
                const dlFilename = (currentFile && currentFile.name)
                    ? currentFile.name
                    : (item.filename || (typeof item.source === 'string' ? decodeURIComponent(item.source.split('/').pop().split('?')[0]) : 'file'));

                const triggerBlobDownload = (blobObj, filename) => {
                    const blobUrl = URL.createObjectURL(blobObj);
                    const a = document.createElement('a');
                    a.href = blobUrl;
                    a.download = filename;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    setTimeout(() => URL.revokeObjectURL(blobUrl), 3000);
                };

                // 1. If previously downloaded blob is cached on item or in-memory File/Blob
                if (item._downloadBlob instanceof Blob) {
                    triggerBlobDownload(item._downloadBlob, dlFilename);
                    restoreBtn();
                    return;
                }

                if (currentFile instanceof Blob || currentFile instanceof File) {
                    try {
                        triggerBlobDownload(currentFile, dlFilename);
                        restoreBtn();
                        return;
                    } catch (err) {}
                }

                // 2. Resolve remote URL from source, file, or metadata
                const metaUrl = (typeof item.getMetadata === 'function') ? (item.getMetadata('url') || item.getMetadata('fileUrl')) : null;
                const remoteUrl = (typeof item.source === 'string' && item.source.length > 0)
                    ? item.source
                    : (typeof item.file === 'string' ? item.file : (metaUrl || null));

                if (remoteUrl) {
                    let blob = null;

                    // Strategy A: Bypass browser disk-cache collision with cache: 'no-store' & cache-buster
                    try {
                        const isS3Signed = remoteUrl.includes('X-Amz-Signature') || remoteUrl.includes('AWSAccessKeyId');
                        const separator = remoteUrl.includes('?') ? '&' : '?';
                        const fetchUrl = isS3Signed ? remoteUrl : `${remoteUrl}${separator}_vibe_dl=${Date.now()}`;
                        const res = await fetch(fetchUrl, {
                            mode: 'cors',
                            credentials: 'omit',
                            cache: 'no-store'
                        });
                        if (res.ok) {
                            blob = await res.blob();
                        }
                    } catch (e) {}

                    // Strategy B: Standard fetch if Strategy A didn't resolve
                    if (!blob) {
                        try {
                            const req = isCloudSignedUrl(remoteUrl)
                                ? { url: remoteUrl, fetchOptions: { mode: 'cors' } }
                                : await buildApiRequest({
                                    component: 'filepond.download',
                                    el: comp?.$el || rootEl || null,
                                    url: remoteUrl,
                                    method: 'GET',
                                    headers: comp?.config?.headers,
                                    params: comp?.config?.params,
                                    credentials: comp?.config?.credentials,
                                    beforeRequest: comp?.config?.beforeRequest,
                                    defaults: {},
                                    fetchOptions: { mode: 'cors' },
                                });
                            const res = await fetch(req.url, req.fetchOptions);
                            if (res.ok) blob = await res.blob();
                        } catch (e) {}
                    }

                    // Strategy C: Canvas extraction for images (only on same-origin to prevent canvas tainted CORS errors)
                    if (!blob && isImage && isSameOrigin(remoteUrl)) {
                        try {
                            blob = await new Promise((resolve, reject) => {
                                const img = new Image();
                                img.crossOrigin = 'anonymous';
                                img.onload = () => {
                                    try {
                                        const canvas = document.createElement('canvas');
                                        canvas.width = img.naturalWidth || img.width;
                                        canvas.height = img.naturalHeight || img.height;
                                        const ctx = canvas.getContext('2d');
                                        ctx.drawImage(img, 0, 0);
                                        const mimeType = (file && file.type) || (dlFilename.toLowerCase().endsWith('.png') ? 'image/png' : 'image/jpeg');
                                        canvas.toBlob((b) => {
                                            if (b) resolve(b);
                                            else reject(new Error('Canvas toBlob failed'));
                                        }, mimeType);
                                    } catch (err) {
                                        reject(err);
                                    }
                                };
                                img.onerror = reject;
                                const separator = remoteUrl.includes('?') ? '&' : '?';
                                img.src = `${remoteUrl}${separator}_canvas_dl=${Date.now()}`;
                            });
                        } catch (e) {}
                    }

                    // If any strategy succeeded in getting a blob, download it!
                    if (blob) {
                        item._downloadBlob = blob;
                        triggerBlobDownload(blob, dlFilename);
                        restoreBtn();
                        return;
                    }

                    // Strategy D: Backend proxy download endpoint if available
                    try {
                        const proxyEndpoint = window.VIBE_FILEPOND_DOWNLOAD_URL || '/docs/blade/filepond/download';
                        const proxyUrl = `${proxyEndpoint}?url=${encodeURIComponent(remoteUrl)}&name=${encodeURIComponent(dlFilename)}`;
                        const a = document.createElement('a');
                        a.href = proxyUrl;
                        a.download = dlFilename;
                        document.body.appendChild(a);
                        a.click();
                        a.remove();
                        restoreBtn();
                        return;
                    } catch (e) {}

                    // Strategy E: Fallback anchor navigation
                    const a = document.createElement('a');
                    a.href = remoteUrl;
                    a.download = dlFilename;
                    a.target = '_blank';
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                }

                restoreBtn();
            });

            fileWrapper.appendChild(downloadBtn);
        }

        // Custom File Icon or Image Thumbnail
        const existingIcon = fileWrapper.querySelector('.filepond--custom-file-icon');
        if (existingIcon) {
            const isThumb = existingIcon.classList.contains('filepond--thumbnail-preview-container');
            if (isThumb && !forceUpdate) return;
            if (!isImage && !forceUpdate) return;
            if (isImage && (file instanceof Blob || file instanceof File)) {
                existingIcon.remove();
            } else if (!forceUpdate) {
                return;
            } else {
                existingIcon.remove();
            }
        }

        let iconContainer = document.createElement('div');
        iconContainer.className = 'filepond--custom-file-icon';

        const insertIcon = () => {
            // Always insert icon BEFORE the reorder handle group so icon stays visible
            const existingHandle = fileWrapper.querySelector('.filepond--reorder-group');
            if (existingHandle && existingHandle.parentNode === fileWrapper) {
                fileWrapper.insertBefore(iconContainer, existingHandle);
            } else {
                fileWrapper.prepend(iconContainer);
            }
        };

        if (isImage) {
            // Determine image source URL
            let imgUrl = null;
            if (file instanceof Blob || file instanceof File) {
                try {
                    imgUrl = registerCreatedBlobUrl(URL.createObjectURL(file), blobUrlSet);
                } catch (e) {
                    imgUrl = null;
                }
            } else if (typeof item.source === 'string' && item.source.length > 0) {
                imgUrl = item.source;
            } else if (typeof item.file === 'string' && item.file.length > 0) {
                imgUrl = item.file;
            }

            if (imgUrl && isSafeUrl(imgUrl, true, true)) {
                iconContainer.classList.add('filepond--thumbnail-preview-container');
                const previewTitle = i18n.click_to_preview || 'Klik untuk melihat pratinjau penuh';
                iconContainer.setAttribute('title', previewTitle);

                const thumbWrap = document.createElement('div');
                thumbWrap.className = 'filepond--thumbnail-wrapper';
                const imgEl = document.createElement('img');
                imgEl.src = imgUrl;
                imgEl.alt = name;
                imgEl.className = 'filepond--thumbnail-img';

                const overlay = document.createElement('div');
                overlay.className = 'filepond--thumbnail-overlay';
                overlay.appendChild(createSvg({
                    class: 'filepond--thumbnail-zoom-icon', viewBox: '0 0 24 24', fill: 'none',
                    stroke: 'currentColor', 'stroke-width': '2.5', 'stroke-linecap': 'round', 'stroke-linejoin': 'round',
                }, [
                    ['circle', { cx: '11', cy: '11', r: '8' }],
                    ['line', { x1: '21', y1: '21', x2: '16.65', y2: '16.65' }],
                    ['line', { x1: '11', y1: '8', x2: '11', y2: '14' }],
                    ['line', { x1: '8', y1: '11', x2: '14', y2: '11' }],
                ]));

                thumbWrap.append(imgEl, overlay);
                iconContainer.replaceChildren(thumbWrap);

                imgEl.onerror = () => {
                    if (imgUrl && imgUrl.startsWith('blob:')) return;
                    const fallback = document.createElement('div');
                    fallback.className = 'filepond--custom-file-icon';
                    fallback.appendChild(createDocIconWrapper('filepond-badge-img', ext.slice(0, 4) || 'IMG'));
                    iconContainer.replaceWith(fallback);
                };

                iconContainer.addEventListener('click', (e) => {
                    e.stopPropagation();
                    openImageLightbox(imgUrl, name, i18n);
                });

                insertIcon();
                return;
            }
        }

        // Non-image or fallback: Document Sheet Icon with Colored Badge
        let badgeClass = 'filepond-badge-generic';
        if (['PDF'].includes(ext)) badgeClass = 'filepond-badge-pdf';
        else if (['DOC', 'DOCX', 'TXT', 'RTF', 'ODT'].includes(ext)) badgeClass = 'filepond-badge-doc';
        else if (['XLS', 'XLSX', 'CSV', 'ODS'].includes(ext)) badgeClass = 'filepond-badge-sheet';
        else if (['PPT', 'PPTX', 'KEY'].includes(ext)) badgeClass = 'filepond-badge-pres';
        else if (['ZIP', 'RAR', '7Z', 'TAR', 'GZ'].includes(ext)) badgeClass = 'filepond-badge-zip';
        else if (['MP4', 'MOV', 'AVI', 'MKV', 'WEBM'].includes(ext)) badgeClass = 'filepond-badge-video';
        else if (['MP3', 'WAV', 'OGG', 'FLAC', 'AAC'].includes(ext)) badgeClass = 'filepond-badge-audio';
        else if (['JPG', 'JPEG', 'PNG', 'GIF', 'WEBP', 'SVG'].includes(ext)) badgeClass = 'filepond-badge-img';

        iconContainer.replaceChildren(createDocIconWrapper(badgeClass, ext.slice(0, 4) || 'FILE'));

        insertIcon();
        } catch (err) {
            console.warn('FilePond icon render warning:', err);
        }
    };

    render();
    requestAnimationFrame(() => {
        render();
        setTimeout(render, 60);
    });
}

/**
 * Alpine.js FilePond Component Factory
 */
export function vibeFilepond(config = {}) {
    let statusMode = config.status !== undefined ? config.status : 'toast';
    if (statusMode === 'false') statusMode = false;
    if (statusMode === 'true') statusMode = 'toast';

    return {
        pond: null,
        input: null,
        config: config,
        statusMode: statusMode,
        uploadedKeys: [],
        activeUploads: new Set(),
        _blobUrls: new Set(), // [FIX BUG-4] Per-instance blob URL tracking
        _isNavigatingAway: false,
        _cleanupListeners: [],
        _lastNotifiedKey: null,
        _lastNotifiedTime: 0,

        // Reactive states for Alpine
        isUploading: false,
        fileCount: 0,
        files: [],
        hasError: Boolean(config.hasError),
        serverError: config.errorMessage || null, // Runtime error from server or validation

        init() {
            this.input = this.$refs.input || this.$el.querySelector('input[type="file"]');
            if (!this.input) return;

            if (typeof this.$cleanup === 'function') {
                this.$cleanup(() => this.destroy());
            }

            // Strip any accidental sr-only class from input element so FilePond does not inherit it
            if (this.input.classList && this.input.classList.contains('sr-only')) {
                this.input.classList.remove('sr-only');
            }

            // Sync config.name if input's name was changed externally (e.g. by dynamic-form auto-namespacing)
            if (this.input && this.input.name && this.input.name !== config.name) {
                config.name = this.input.name.replace(/\[\]$/, '');
            }

            if (FilePond && typeof FilePond.find === 'function') {
                const existing = FilePond.find(this.input);
                if (existing) {
                    this.pond = existing;
                    this.updateReactiveState();
                    const existingFallback = this.$el ? this.$el.querySelector('.filepond--fallback-dropzone') : null;
                    if (existingFallback) existingFallback.remove();
                    return;
                }
            }

            if (this.$el) {
                this.$el.__vibe_pond_inited = true;
            }

            const self = this;
            const pondOptions = this.buildPondOptions(config, self);

            this.pond = FilePond.create(this.input, pondOptions);
            this.updateReactiveState();

            // Initialize uploadedKeys from preloaded/existing files for Livewire & Alpine state
            const initialKeys = [];
            if (typeof config.existingFiles === 'string' && config.existingFiles.trim()) {
                initialKeys.push(config.existingFiles.trim());
            } else if (Array.isArray(config.existingFiles)) {
                config.existingFiles.forEach(f => {
                    if (typeof f === 'string' && f.trim()) initialKeys.push(f.trim());
                    else if (f && typeof f === 'object') initialKeys.push(f.source || f.url || f.key || '');
                });
            }
            if (initialKeys.length > 0) {
                this.uploadedKeys = [...new Set(initialKeys.filter(Boolean))];
            }

            // In avatar mode, ensure the root element has avatar class and clicking anywhere in the circle opens file picker
            if (config.avatar && this.pond.element) {
                this.pond.element.classList.add('vibe-filepond-avatar');
                this.pond.element.addEventListener('click', (e) => {
                    if (e.target.closest('.filepond--file-action-button') || e.target.closest('.filepond--action-remove-item')) {
                        return;
                    }
                    this.browse();
                });
            }

            if (config.dragHandle && this.pond.element) {
                this.pond.element.classList.remove('drag-handle-always', 'drag-handle-hover', 'drag-handle-hidden');
                this.pond.element.classList.add('drag-handle-' + config.dragHandle);
            }

            if ((config.reorder || config.allowReorder) && this.pond.element) {
                this.pond.element.classList.add('allow-reorder');
            }

            // Remove server-side fallback dropzone now that FilePond is mounted
            const fallbackEl = this.$el ? this.$el.querySelector('.filepond--fallback-dropzone') : null;
            if (fallbackEl) {
                fallbackEl.remove();
            }

            // Setup Upload Protection (Blocks submit & navigation while uploads are in progress)
            this.config = config;
            this.setupUploadProtection(config);

            if (config.reorder || config.allowReorder) {
                this.setupReordering();
            }

            if (this.$el) {
                const syncErrorStateFromDom = () => {
                    if (!this.$el) return;
                    this.hasError = this.$el.getAttribute('vibe:has-error') === '1';
                    this.serverError = this.$el.getAttribute('vibe:error-message') || null;
                };

                if (typeof MutationObserver === 'function') {
                    const errorObserver = new MutationObserver((mutations) => {
                        const hasErrorMutation = mutations.some(
                            (m) => m.type === 'attributes' && (m.attributeName === 'vibe:has-error' || m.attributeName === 'vibe:error-message')
                        );
                        if (!hasErrorMutation) return;
                        syncErrorStateFromDom();
                    });
                    errorObserver.observe(this.$el, {
                        attributes: true,
                        attributeFilter: ['vibe:has-error', 'vibe:error-message'],
                    });
                    this._cleanupListeners.push(() => errorObserver.disconnect());
                }

                if (typeof window !== 'undefined' && window.Livewire && typeof window.Livewire.hook === 'function') {
                    const unhookMorph = window.Livewire.hook('morphed', ({ el }) => {
                        if (this.$el && el && (el === this.$el || el.contains(this.$el))) {
                            syncErrorStateFromDom();
                        }
                    });
                    if (typeof unhookMorph === 'function') {
                        this._cleanupListeners.push(unhookMorph);
                    }
                }
            }


            // Listen for form storage restore event
            this._restoreHandler = (e) => {
                if (e.detail && (e.detail.name === config.name || e.detail.id === config.id)) {
                    this.loadExistingFiles(e.detail.value || e.detail.keys);
                }
            };
            if (this.$el) {
                this.$el.addEventListener('vibe-filepond-restore', this._restoreHandler);
            }

            // Also check enclosing form storage directly on mount if no files yet
            setTimeout(() => {
                try {
                    const form = this.$el ? this.$el.closest('form') : null;
                    if (form && form._x_dataStack && form._x_dataStack[0] && typeof form._x_dataStack[0].getStorageData === 'function') {
                        const formAlpine = form._x_dataStack[0];
                        if (formAlpine.saveToStorage && form.id) {
                            const storageArray = formAlpine.getStorageData() || [];
                            const myData = storageArray.find(item => item.id === form.id);
                            if (myData && myData.data) {
                                const savedVal = myData.data[config.name] !== undefined ? myData.data[config.name] : myData.data[`${config.name}[]`];
                                if (savedVal && (!this.uploadedKeys || this.uploadedKeys.length === 0)) {
                                    this.loadExistingFiles(savedVal);
                                }
                            }
                        }
                    }
                } catch (e) {}
            }, 100);

            // [FIX WARN-4] Always destroy pond on Livewire navigation to prevent memory leaks.
            // Previous condition was too restrictive and could leave FilePond instances alive.
            this._cleanupHandler = () => {
                this.destroyPondSync();
            };
            document.addEventListener('livewire:navigating', this._cleanupHandler);
        },

        destroyPondSync() {
            if (!this.pond && !this.input) return;
            // FilePond instance .destroy() is async (rAF); static FilePond.destroy(input) removes it synchronously.
            let destroyed = false;
            if (this.input && FilePond && typeof FilePond.destroy === 'function') {
                try {
                    destroyed = Boolean(FilePond.destroy(this.input));
                } catch (e) {}
            }
            if (!destroyed && this.pond) {
                try {
                    this.pond.destroy();
                } catch (e) {}
            }
            this.pond = null;
        },

        destroy() {
            // [FIX BUG-4] Revoke only this instance's blob URLs — not all instances'
            if (this._blobUrls) {
                this._blobUrls.forEach(url => { try { URL.revokeObjectURL(url); } catch (e) {} });
                this._blobUrls.clear();
            }
            if (this._autoProcessedItemIds) {
                this._autoProcessedItemIds.clear();
            }
            if (this._cleanupHandler) {
                document.removeEventListener('livewire:navigating', this._cleanupHandler);
            }
            if (this._restoreHandler && this.$el) {
                this.$el.removeEventListener('vibe-filepond-restore', this._restoreHandler);
            }
            if (Array.isArray(this._cleanupListeners)) {
                this._cleanupListeners.forEach(fn => {
                    try { fn(); } catch (e) {}
                });
                this._cleanupListeners = [];
            }
            this.destroyPondSync();
        },

        // Public Programmatic API
        browse() {
            if (this.pond && typeof this.pond.browse === 'function') {
                this.pond.browse();
            } else if (this.input) {
                this.input.click();
            }
        },

        clear() {
            this.serverError = null;
            this.hasError = false;
            this._lastNotifiedKey = null;
            this._lastNotifiedTime = 0;
            // Clear uploadedKeys before removeFiles() so onremovefile won't trigger a redundant wire:model revert.
            this.uploadedKeys = [];
            if (this.pond && typeof this.pond.removeFiles === 'function') {
                this.pond.removeFiles();
            }
            this.updateHiddenInputs(config);
            this.updateReactiveState();
        },

        setName(newName) {
            if (!newName) return;
            const cleanName = newName.replace(/\[\]$/, '');
            config.name = cleanName;
            if (this.input) {
                this.input.name = config.multiple ? `${cleanName}[]` : cleanName;
            }
            if (this.pond && typeof this.pond.setOptions === 'function') {
                this.pond.setOptions({ name: config.multiple ? `${cleanName}[]` : cleanName });
            }
            if (this.$el) {
                this.$el.querySelectorAll('input').forEach(inp => {
                    const isMultiple = inp.getAttribute('name')?.endsWith('[]');
                    inp.setAttribute('name', isMultiple ? `${cleanName}[]` : cleanName);
                });
            }
        },

        removeFiles() {
            this.clear();
        },

        loadExistingFiles(filesList) {
            if (!this.pond) return;
            const items = this.resolveInitialFiles(filesList);
            if (!items || items.length === 0) return;

            items.forEach(f => {
                const currentFiles = this.pond.getFiles();
                const exists = currentFiles.some(cur => (cur.serverId === f.source || cur.source === f.source));
                if (!exists) {
                    try {
                        this.pond.addFile(f.source, f.options).then(item => {
                            if (!this.uploadedKeys.includes(f.source)) {
                                if (this.config?.multiple) {
                                    this.uploadedKeys.push(f.source);
                                } else {
                                    this.uploadedKeys = [f.source];
                                }
                            }
                            this.updateReactiveState();
                            this.syncFormInputsOrder();
                        }).catch(e => {
                            // Suppress error if already loaded
                        });
                    } catch (e) {
                        console.warn('FilePond addFile error:', e);
                    }
                }
            });
        },

        getFiles() {
            return this.pond && typeof this.pond.getFiles === 'function' ? this.pond.getFiles() : [];
        },

        removeFile(query) {
            if (this.pond && typeof this.pond.removeFile === 'function') {
                this.pond.removeFile(query);
            }
            this.updateReactiveState();
        },

        processFiles() {
            if (this.pond && typeof this.pond.processFiles === 'function') {
                this.pond.processFiles();
            }
        },

        updateReactiveState() {
            this.isUploading = this.hasPendingUploads();
            this.fileCount = this.pond && typeof this.pond.getFiles === 'function' ? this.pond.getFiles().length : 0;
            this.files = this.pond && typeof this.pond.getFiles === 'function' ? this.pond.getFiles() : [];
        },

        extractErrorMessage(err) {
            if (!err) return null;
            const i18n = this.config?.i18n || {};
            if (typeof err === 'string') {
                const trimmed = err.trim();
                if (trimmed.startsWith('<') || trimmed.includes('<script') || trimmed.includes('<html')) {
                    return i18n.html_response_error || 'Server mengembalikan respons HTML / error (bukan JSON). Pastikan endpoint mengembalikan JSON dan jangan gunakan dd().';
                }
                try {
                    const parsed = JSON.parse(err);
                    return this.extractErrorMessage(parsed);
                } catch (e) {
                    return err;
                }
            }
            if (typeof err === 'object') {
                if (err.body) {
                    return this.extractErrorMessage(err.body);
                }
                if (err.errors && typeof err.errors === 'object') {
                    const firstField = Object.values(err.errors).flat();
                    if (firstField.length && firstField[0]) return String(firstField[0]);
                }
                if (err.message && typeof err.message === 'string') {
                    return err.message;
                }
                if (err.main) {
                    return err.main + (err.sub ? ': ' + err.sub : '');
                }
                if (err.type === 'error' && err.body) {
                    return this.extractErrorMessage(err.body);
                }
            }
            return i18n.generic_upload_error || 'An error occurred during upload';
        },

        // ==========================================
        // HELPER: Dispatch notification (toast or alert)
        // ==========================================
        notify(type, title, message) {
            if (!this.statusMode) return;
            const i18n = this.config?.i18n || {};

            if (this.statusMode === 'alert') {
                const defaultTitle = type === 'error'
                    ? (i18n.error_title || window.VibeCommonI18n?.error_title || 'An Error Occurred')
                    : (i18n.notice_title || window.VibeCommonI18n?.notice_title || 'Notice');
                window.dispatchEvent(new CustomEvent('alert', {
                    detail: { type, title: title || defaultTitle, message }
                }));
            } else {
                // Default: Toast notification
                if (window.$vibe && window.$vibe.toast) {
                    if (typeof window.$vibe.toast[type] === 'function') {
                        if (title && title !== message) {
                            window.$vibe.toast[type](message, title);
                        } else {
                            window.$vibe.toast[type](message);
                        }
                    } else {
                        const opts = (title && title !== message) ? { title } : {};
                        window.$vibe.toast(message, type, opts);
                    }
                } else {
                    const detail = { type, message };
                    if (title && title !== message) detail.title = title;
                    window.dispatchEvent(new CustomEvent('toast', { detail }));
                }
            }
        },

        // ==========================================
        // HELPER: Execute onError callback
        // ==========================================
        executeCallback(code, data, response) {
            if (!code) return;
            try {
                if (typeof code === 'function') {
                    evalCallback(code, [data, response]);
                    return;
                }
                evalCallback(code, [window.$vibe, data, response], ['$vibe', 'data', 'response']);
            } catch (e) {
                console.error('[vibeFilepond] onError callback error:', e);
            }
        },

        // ==========================================
        // HELPER: Parse HTTP error response into title + message
        // ==========================================
        parseErrorMessage(status, data, fallbackTitle = null, fallbackMessage = null) {
            const i18n = this.config?.i18n || {};
            const httpMap = i18n.http_errors || {};

            // 422 - Laravel Validation Error
            if (status === 422) {
                let message = '';
                if (data && data.message) {
                    message = data.message;
                } else if (data && data.errors && typeof data.errors === 'object') {
                    const errorLines = [];
                    Object.values(data.errors).forEach(fieldErrors => {
                        if (Array.isArray(fieldErrors)) {
                            fieldErrors.forEach(e => errorLines.push(e));
                        } else if (typeof fieldErrors === 'string') {
                            errorLines.push(fieldErrors);
                        }
                    });
                    if (errorLines.length > 0) {
                        const first = errorLines[0];
                        const remaining = errorLines.length - 1;
                        const suffix = httpMap.and_more_errors || '(:count more errors)';
                        message = remaining > 0 ? `${first} ${suffix.replace(':count', remaining)}` : first;
                    }
                }
                return {
                    title: fallbackTitle || (i18n.upload_failed || 'File Upload Failed'),
                    message: message || (httpMap['422'] && httpMap['422'].message) || fallbackMessage || (i18n.validation_failed || 'Validation Failed')
                };
            }

            // Direct O(1) hash map lookup
            const entry = httpMap[status];
            if (entry) {
                return {
                    title: entry.title || fallbackTitle,
                    message: (data && data.message) || entry.message || fallbackMessage
                };
            }

            // Generic HTTP status
            if (status) {
                const generic = httpMap.generic || { title: 'Error :status', message: 'Request failed (:status)' };
                return {
                    title: generic.title ? generic.title.replace(':status', status) : (fallbackTitle || `Error ${status}`),
                    message: (data && data.message) || (generic.message ? generic.message.replace(':status', status) : (fallbackMessage || `HTTP ${status}`))
                };
            }

            // Network error fallback
            if (status === 0 || status === null) {
                const net = httpMap.network || { title: (i18n.error_title || 'Network Error'), message: 'Unable to connect to the server.' };
                return {
                    title: fallbackTitle || net.title,
                    message: (data && data.message) || fallbackMessage || net.message
                };
            }

            return {
                title: fallbackTitle || (i18n.error_title || window.VibeCommonI18n?.error_title || 'An Error Occurred'),
                message: (data && data.message) || fallbackMessage || (i18n.process_error || 'An error occurred while processing the file.')
            };
        },

        // Centralized Error Notifier (deduplicated per file/error key)
        notifyError(payload = {}) {
            if (!this.statusMode) return;

            const fileId = payload.filename || payload.file?.name || (typeof payload.message === 'string' ? payload.message.slice(0, 40) : '') || 'filepond_err';
            const now = Date.now();

            if (this._lastNotifiedKey === fileId && (now - (this._lastNotifiedTime || 0)) < 600) {
                return;
            }
            this._lastNotifiedKey = fileId;
            this._lastNotifiedTime = now;

            const i18n = this.config?.i18n || {};
            const type = 'error';
            const title = payload.title || (i18n.upload_failed || 'File Upload Failed');
            const message = payload.message || (i18n.generic_upload_error || 'An error occurred while uploading the file.');

            this.notify(type, title, message);

            if (this.config?.onError) {
                this.executeCallback(this.config.onError, payload.data || payload.error || payload.message, payload);
            }
        },

        // Centralized Event Dispatcher
        fireEvent(action, data = {}) {
            const pondId = config.id || (this.input ? this.input.id : 'filepond');
            const name = config.name || (this.input ? this.input.name : '');
            const item = data.item || null;
            const file = data.file || (item ? (item.file instanceof File ? item.file : item.file) : null);
            const filename = data.filename || (file && file.name) || (item && item.filename) || (typeof data.file === 'string' ? data.file : '') || '';
            const size = data.size !== undefined ? data.size : ((file && file.size) ? file.size : (item && item.fileSize ? item.fileSize : 0));
            const type = data.type || (file && file.type) || (item && item.fileType ? item.fileType : '') || '';
            const key = data.key || (item && item.serverId) || (typeof data.file === 'string' ? data.file : null);
            const keys = Array.isArray(data.keys) ? data.keys : this.uploadedKeys;
            const progress = data.progress !== undefined ? data.progress : (action === 'success' ? 100 : 0);
            const loaded = data.loaded !== undefined ? data.loaded : Math.round((size || 0) * (progress / 100));
            const total = data.total !== undefined ? data.total : (size || 0);
            const error = data.error || null;

            const detail = {
                id: pondId,
                name: name,
                event: action, // 'add' | 'start' | 'progress' | 'success' | 'revert' | 'abort' | 'remove' | 'error'
                file: file,
                filename: filename,
                size: size,
                type: type,
                progress: progress,
                loaded: loaded,
                total: total,
                key: key,
                keys: keys,
                error: error,
                item: item,
                pond: this.pond
            };

            // [FIX DOUBLE-FIRE] Alpine's $dispatch fires a bubbling CustomEvent that naturally
            // propagates to window — so @vibe-filepond.window listeners catch it automatically.
            // Calling window.dispatchEvent separately fires a SECOND event on window, causing
            // every action to appear twice in event monitors. window.dispatchEvent is only used
            // as a fallback when $dispatch (Alpine context) is not available.

            const hasDispatch = typeof this.$dispatch === 'function';

            // 1. Unified Event: 'vibe-filepond'
            if (hasDispatch) {
                this.$dispatch('vibe-filepond', detail);
            } else {
                if (this.$el) this.$el.dispatchEvent(new CustomEvent('vibe-filepond', { detail, bubbles: true, composed: true }));
                window.dispatchEvent(new CustomEvent('vibe-filepond', { detail }));
            }

            // 2. Action Event: 'vibe-filepond:{action}'
            if (hasDispatch) {
                this.$dispatch(`vibe-filepond:${action}`, detail);
            } else {
                if (this.$el) this.$el.dispatchEvent(new CustomEvent(`vibe-filepond:${action}`, { detail, bubbles: true, composed: true }));
                window.dispatchEvent(new CustomEvent(`vibe-filepond:${action}`, { detail }));
            }

            // 3. Targeted Event: 'vibe-filepond:{id}:{action}'
            if (hasDispatch) {
                this.$dispatch(`vibe-filepond:${pondId}:${action}`, detail);
            } else {
                if (this.$el) this.$el.dispatchEvent(new CustomEvent(`vibe-filepond:${pondId}:${action}`, { detail, bubbles: true, composed: true }));
                window.dispatchEvent(new CustomEvent(`vibe-filepond:${pondId}:${action}`, { detail }));
            }

            // 4. Local shorthand: 'file-{action}' (element-scoped only, no window)
            if (hasDispatch) {
                this.$dispatch(`file-${action}`, detail);
            } else if (this.$el) {
                this.$el.dispatchEvent(new CustomEvent(`file-${action}`, { detail, bubbles: true, composed: true }));
            }

            // 5. Backward compatibility for legacy listeners
            if (action === 'add') {
                if (this.$dispatch) this.$dispatch('vibe-filepond-addfile', { item: file });
            } else if (action === 'start') {
                if (this.$dispatch) this.$dispatch('vibe-filepond-processfilestart', { item: file });
            } else if (action === 'success') {
                if (this.$dispatch) this.$dispatch('vibe-filepond-processfile', { item: file });
            } else if (action === 'abort') {
                if (this.$dispatch) this.$dispatch('vibe-filepond-processfileabort', { item: file });
            } else if (action === 'revert') {
                if (this.$dispatch) this.$dispatch('vibe-filepond-processfilerevert', { item: file });
            } else if (action === 'remove') {
                if (this.$dispatch) this.$dispatch('vibe-filepond-removefile', { item: file });
            } else if (action === 'error') {
                if (this.$dispatch) this.$dispatch('vibe-filepond-error', { error: error, item: item });
            }
        },

        buildPondOptions(cfg, self) {
            const rawName = cfg.name || (self.input ? self.input.name : null);
            const baseName = rawName ? rawName.replace(/\[\]$/, '') : null;
            const resolvedName = baseName ? (cfg.multiple ? `${baseName}[]` : baseName) : null;

            // Auto-upload trigger helper
            const hasAsyncServer = Boolean(cfg.presignUrl || cfg.server || cfg.wireModel);
            const isStoreAsFile = (cfg.storeAsFile !== null && cfg.storeAsFile !== undefined)
                ? Boolean(cfg.storeAsFile)
                : !hasAsyncServer;

            const triggerAutoProcess = (fileItem) => {
                if (!hasAsyncServer || isStoreAsFile || cfg.instantUpload === false) return;
                if (!fileItem || !fileItem.id) return;
                if (fileItem.origin === FileOrigin.LOCAL || fileItem.origin === 3) return;

                if (!self._autoProcessedItemIds) {
                    self._autoProcessedItemIds = new Set();
                }
                if (self._autoProcessedItemIds.has(fileItem.id)) return;

                const attemptProcess = (retries = 60) => {
                    if (!self.pond || typeof self.pond.processFile !== 'function' || typeof self.pond.getFile !== 'function') return;
                    const current = self.pond.getFile(fileItem.id);
                    if (!current) return;

                    // If already processing or completed, mark as processed and stop
                    if (current.status === FileStatus.PROCESSING || current.status === FileStatus.PROCESSING_COMPLETE) {
                        self._autoProcessedItemIds.add(fileItem.id);
                        return;
                    }

                    // If error state, do not attempt to process
                    if (current.status === FileStatus.PROCESSING_ERROR || current.status === FileStatus.LOAD_ERROR) {
                        return;
                    }

                    // If file has settled into IDLE or INIT ready state, start processing immediately
                    if (current.status === FileStatus.IDLE || current.status === FileStatus.INIT) {
                        self._autoProcessedItemIds.add(fileItem.id);
                        self.pond.processFile(fileItem.id);
                        return;
                    }

                    // Continue polling until plugins finish and status transitions to IDLE or timeout
                    if (retries > 0) {
                        setTimeout(() => attemptProcess(retries - 1), 50);
                    }
                };

                setTimeout(() => attemptProcess(), 25);
            };

            const options = {
                name: resolvedName,
                credits: false,
                className: cfg.className || '',
                allowMultiple: Boolean(cfg.multiple),
                maxFiles: cfg.maxFiles ? parseInt(cfg.maxFiles, 10) : null,
                disabled: Boolean(cfg.disabled),
                required: Boolean(cfg.required),
                // Disable FilePond's native destructive auto-remove on abort/cancel
                instantUpload: false,

                // File validation
                allowFileSizeValidation: Boolean(cfg.maxFileSize || cfg.minFileSize || cfg.maxTotalFileSize),
                maxFileSize: cfg.maxFileSize || null,
                minFileSize: cfg.minFileSize || null,
                maxTotalFileSize: cfg.maxTotalFileSize || null,

                allowFileTypeValidation: Boolean(cfg.acceptedFileTypes && cfg.acceptedFileTypes.length),
                acceptedFileTypes: Array.isArray(cfg.acceptedFileTypes)
                    ? cfg.acceptedFileTypes
                    : (cfg.acceptedFileTypes ? cfg.acceptedFileTypes.split(',').map(s => s.trim()) : null),

                // Image features
                // Native FilePond image preview plugin is ONLY needed for avatar circular mode.
                // Standard filepond cards already use attachCustomFileIcon with clean <img> thumbnails and lightbox zoom modal.
                // Setting allowImagePreview to true for standard cards causes FilePond to compute canvas dimensions
                // inside hidden 0x0 wrapper elements, which hangs the upload pipeline for raster images.
                allowImagePreview: Boolean(cfg.avatar),
                imagePreviewHeight: cfg.imagePreviewHeight ? parseInt(cfg.imagePreviewHeight, 10) : (cfg.avatar ? 130 : null),
                imagePreviewMinHeight: cfg.imagePreviewMinHeight ? parseInt(cfg.imagePreviewMinHeight, 10) : (cfg.avatar ? 130 : null),
                imagePreviewMaxHeight: cfg.imagePreviewMaxHeight ? parseInt(cfg.imagePreviewMaxHeight, 10) : (cfg.avatar ? 130 : null),
                // Exclude SVG from raster preview plugin (prevents getImageSize hanging; custom thumbnail renderer handles SVGs)
                imagePreviewFilterItem: (item) => {
                    const type = item.fileType || (item.file && item.file.type) || '';
                    const name = item.filename || (item.file && item.file.name) || '';
                    return !/svg/i.test(type) && !/\.svg$/i.test(name);
                },

                allowImageCrop: Boolean(cfg.imageCrop || cfg.imageCropAspectRatio || (cfg.avatar && cfg.imageCrop !== false)),
                imageCropAspectRatio: cfg.avatar ? '1:1' : (cfg.imageCropAspectRatio || null),

                allowImageResize: Boolean(cfg.imageResize || cfg.imageResizeTargetWidth || cfg.imageResizeTargetHeight || (cfg.avatar && cfg.imageResize !== false)),
                imageResizeTargetWidth: cfg.avatar ? 260 : (cfg.imageResizeTargetWidth ? parseInt(cfg.imageResizeTargetWidth, 10) : null),
                imageResizeTargetHeight: cfg.avatar ? 260 : (cfg.imageResizeTargetHeight ? parseInt(cfg.imageResizeTargetHeight, 10) : null),
                imageResizeMode: cfg.imageResizeMode || 'cover',

                allowImageTransform: Boolean(cfg.imageTransform || (cfg.avatar && cfg.imageTransform !== false)),
                imageTransformOutputQuality: cfg.imageQuality ? parseInt(cfg.imageQuality, 10) : null,
                // Exclude vector SVGs from raster canvas transformations
                imageTransformImageFilter: (file) => {
                    const type = (file && file.type) || '';
                    const name = (file && file.name) || '';
                    return !/svg/i.test(type) && !/\.svg$/i.test(name);
                },

                // File encode (base64)
                allowFileEncode: Boolean(cfg.encode),

                // Native form file sync (syncs FilePond files to native file input for form POST)
                // [FIX QA-3] Handle null (PHP null !== JS undefined) to allow Blade prop override
                storeAsFile: (cfg.storeAsFile !== null && cfg.storeAsFile !== undefined) ? Boolean(cfg.storeAsFile) : (!cfg.server && !cfg.presignUrl && !cfg.wireModel),

                // Avatar / Circle styling
                stylePanelLayout: cfg.avatar ? 'compact circle' : (cfg.panelLayout || null),
                styleLoadIndicatorPosition: cfg.avatar ? 'center bottom' : (cfg.loadIndicatorPosition || 'right'),
                styleProgressIndicatorPosition: cfg.avatar ? 'center bottom' : (cfg.progressIndicatorPosition || 'right'),
                styleButtonRemoveItemPosition: cfg.avatar ? 'center bottom' : (cfg.buttonRemoveItemPosition || 'right'),
                styleButtonProcessItemPosition: cfg.avatar ? 'center bottom' : (cfg.buttonProcessItemPosition || 'right'),

                // Modern crisp SVG icons (replaces FilePond's tiny 8px padded icons)
                iconRemove: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
                iconRetry: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/></svg>',
                iconProcess: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5"/><path d="m5 12 7-7 7 7"/></svg>',
                // Use X (remove) icon instead of back/undo arrow when uploaded:
                iconUndo: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',

                // Labels & Translations
                ...(cfg.labels || {}),

                // Preloaded / Existing Files
                files: this.resolveInitialFiles(cfg.existingFiles),

                // Callbacks & Events
                oninitfile: (item) => {
                    try {
                        attachCustomFileIcon(item, self._blobUrls, false, self); // [FIX BUG-4] pass per-instance set
                    } catch (e) {
                        console.warn('FilePond oninitfile attachCustomFileIcon warning:', e);
                    }
                },
                onaddfilestart: (item) => {
                    self.serverError = null;
                    self.hasError = false;
                    self._lastNotifiedKey = null;
                    self._lastNotifiedTime = 0;
                },
                onaddfile: (err, item) => {
                    try {
                        attachCustomFileIcon(item, self._blobUrls, false, self);
                    } catch (e) {
                        console.warn('FilePond onaddfile attachCustomFileIcon warning:', e);
                    }
                    self.syncFormInputsOrder();
                    self.updateArrowButtonStates();
                    self.updateReactiveState();
                    self.fireEvent('add', { item: item });

                    triggerAutoProcess(item);
                },
                onpreparefile: (item, output) => {
                    triggerAutoProcess(item);
                },
                onerror: (err, item, status) => {
                    self.hasError = true;
                    if (!self.serverError) {
                        self.serverError = self.extractErrorMessage(err);
                    }
                    self.fireEvent('error', { error: err, item: item, status: status });
                    if (err) {
                        const extractedMsg = self.serverError || self.extractErrorMessage(err);
                        self.notifyError({
                            title: self.config?.i18n?.invalid_file || self.config?.i18n?.upload_failed || 'Invalid File',
                            message: extractedMsg,
                            file: item?.file,
                            filename: item?.filename || item?.file?.name,
                            error: err,
                            status: status
                        });
                    }
                },
                onprocessfilestart: (item) => {
                    if (item && item.id) {
                        self.activeUploads.add(item.id);
                    }
                    self.updateReactiveState();
                    self.fireEvent('start', { item: item });
                },
                onprocessfileprogress: (item, progress) => {
                    const percent = Math.round((progress || 0) * 100);
                    const fileSize = item?.fileSize || (item?.file ? item.file.size : 0);
                    const loaded = Math.round(fileSize * (progress || 0));
                    self.fireEvent('progress', {
                        item: item,
                        progress: percent,
                        loaded: loaded,
                        total: fileSize,
                        filename: item?.filename || item?.file?.name,
                        size: fileSize,
                        file: item?.file
                    });
                },
                onprocessfile: (err, item) => {
                    if (item && item.id) {
                        self.activeUploads.delete(item.id);
                    }
                    self.updateReactiveState();
                    if (err) {
                        if (self._autoProcessedItemIds && item && item.id) {
                            self._autoProcessedItemIds.delete(item.id);
                        }
                        self.hasError = true;
                        if (!self.serverError) {
                            self.serverError = self.extractErrorMessage(err);
                        }
                        self.fireEvent('error', { error: err, item: item });
                        const extractedMsg = self.serverError || self.extractErrorMessage(err);
                        self.notifyError({
                            title: self.config?.i18n?.upload_failed || 'File Upload Failed',
                            message: extractedMsg,
                            file: item?.file,
                            filename: item?.filename || item?.file?.name,
                            error: err
                        });
                        // Ensure download button is hidden on failed upload
                        if (item && item.id && self.pond && self.pond.element) {
                            const itemEl = self.pond.element.querySelector(`[data-filepond-item-id="${item.id}"]`);
                            const dlBtn = itemEl?.querySelector('.filepond--action-download-item');
                            if (dlBtn) dlBtn.style.display = 'none';
                        }
                        return;
                    }
                    self.serverError = null; // clear any previous server error on successful upload
                    self.hasError = false;

                    // Reveal download button for successfully uploaded file
                    if (item && item.id && self.pond && self.pond.element) {
                        const itemEl = self.pond.element.querySelector(`[data-filepond-item-id="${item.id}"]`);
                        const dlBtn = itemEl?.querySelector('.filepond--action-download-item');
                        if (dlBtn) dlBtn.style.display = '';
                    }

                    self.syncFormInputsOrder();
                    self.updateArrowButtonStates();
                    self.fireEvent('success', { item: item, key: item?.serverId, progress: 100 });
                },
                onprocessfileabort: (item) => {
                    if (item && item.id) {
                        self.activeUploads.delete(item.id);
                        if (self._autoProcessedItemIds) {
                            self._autoProcessedItemIds.delete(item.id);
                        }
                    }
                    self.updateReactiveState();
                    self.serverError = null; // clear server error on abort
                    self.hasError = false;

                    // Ensure download button is hidden on aborted/cancelled uploads
                    if (item && item.id && self.pond && self.pond.element) {
                        const itemEl = self.pond.element.querySelector(`[data-filepond-item-id="${item.id}"]`);
                        const dlBtn = itemEl?.querySelector('.filepond--action-download-item');
                        if (dlBtn) dlBtn.style.display = 'none';
                    }

                    self.fireEvent('abort', { item: item });
                },
                onprocessfilerevert: (item) => {
                    if (item && item.id) {
                        self.activeUploads.delete(item.id);
                    }
                    self.updateReactiveState();
                    self.serverError = null; // clear server error on revert
                    self.hasError = false;
                    self.fireEvent('revert', { item: item, key: item?.serverId });

                    // When an already-uploaded file is reverted/cancelled by the user, remove it completely from the list
                    // so it doesn't leave the file in an awkward un-uploaded state with an "upload again" button.
                    if (self.pond && typeof self.pond.removeFile === 'function' && item && item.id) {
                        setTimeout(() => {
                            const fileInPond = typeof self.pond.getFile === 'function' ? self.pond.getFile(item.id) : null;
                            if (fileInPond) {
                                self.pond.removeFile(item.id);
                            }
                        }, 20);
                    }
                },
                onremovefile: (err, item) => {
                    if (item && item.id) {
                        self.activeUploads.delete(item.id);
                        if (self._autoProcessedItemIds) {
                            self._autoProcessedItemIds.delete(item.id);
                        }
                    }
                    const fileIdentifier = item?.serverId || item?.source || item?.file?.name;
                    if (fileIdentifier) {
                        self.handleUploadRevert(fileIdentifier, cfg);
                    }
                    self.syncFormInputsOrder();
                    self.updateArrowButtonStates();
                    self.updateReactiveState();
                    self.serverError = null; // clear server error when file is removed
                    self.hasError = false;
                    self.fireEvent('remove', { item: item });
                }
            };

            // Setup Server Handling (Presigned URL > Livewire wire:model > Standard server > Default)
            options.server = this.resolveServerConfig(cfg, self);

            return options;
        },

        resolveInitialFiles(files) {
            if (!files) return [];
            const normalize = (f) => {
                if (typeof f === 'string' && f.trim()) {
                    const clean = f.trim();
                    const cleanName = decodeURIComponent(clean.split('/').pop().split('?')[0]);
                    return {
                        source: clean,
                        options: {
                            type: 'local',
                            file: {
                                name: cleanName,
                            }
                        }
                    };
                }
                if (f && typeof f === 'object') {
                    if (f.source) return f;
                    const src = f.url || f.src || f.path;
                    if (src) {
                        const cleanName = f.name || decodeURIComponent(src.split('/').pop().split('?')[0]);
                        return {
                            source: src,
                            options: {
                                type: 'local',
                                file: {
                                    name: cleanName,
                                    size: f.size || undefined,
                                    type: f.type || undefined,
                                }
                            }
                        };
                    }
                }
                return f;
            };

            if (typeof files === 'string') {
                return [normalize(files)].filter(Boolean);
            }
            if (Array.isArray(files)) {
                return files.map(normalize).filter(Boolean);
            }
            if (typeof files === 'object') {
                return [normalize(files)].filter(Boolean);
            }
            return [];
        },

        resolveServerConfig(cfg, self) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            const universalFileLoader = (source, load, error, progress, abort, headers) => {
                const controller = new AbortController();
                const fetchPromise = isCloudSignedUrl(source)
                    ? fetch(source, { signal: controller.signal })
                    : buildApiRequest({
                        component: 'filepond.load',
                        el: self.$el,
                        url: source,
                        method: 'GET',
                        headers: cfg.headers,
                        params: cfg.params,
                        credentials: cfg.credentials,
                        beforeRequest: cfg.beforeRequest,
                        defaults: {},
                        fetchOptions: {
                            signal: controller.signal,
                            ...(cfg.request || {}),
                        },
                    }).then(req => fetch(req.url, req.fetchOptions));

                fetchPromise
                    .then(res => {
                        if (!res.ok) throw new Error(`HTTP ${res.status}`);
                        return res.blob();
                    })
                    .then(blob => {
                        const filename = decodeURIComponent(source.split('/').pop().split('?')[0]);
                        let fileObj = blob;
                        try {
                            const detectedType = blob.type || (/\.png$/i.test(filename) ? 'image/png' : (/\.jpe?g$/i.test(filename) ? 'image/jpeg' : (/\.pdf$/i.test(filename) ? 'application/pdf' : 'application/octet-stream')));
                            fileObj = new File([blob], filename, { type: detectedType });
                        } catch (e) {}
                        load(fileObj);

                        setTimeout(() => {
                            if (self.pond && typeof self.pond.getFiles === 'function') {
                                const files = self.pond.getFiles();
                                const matched = files.find(f => f.source === source || (f.file && f.file.name === filename));
                                if (matched) {
                                    attachCustomFileIcon(matched, self._blobUrls, true, self);
                                }
                            }
                        }, 50);
                    })
                    .catch(err => {
                        if (err.name !== 'AbortError') {
                            const filename = decodeURIComponent(source.split('/').pop().split('?')[0]);
                            const detectedType = (/\.png$/i.test(filename) ? 'image/png' : (/\.jpe?g$/i.test(filename) ? 'image/jpeg' : (/\.pdf$/i.test(filename) ? 'application/pdf' : 'application/octet-stream')));
                            let mockFile = null;
                            try {
                                mockFile = new File([''], filename, { type: detectedType });
                            } catch (e) {
                                mockFile = new Blob([''], { type: detectedType });
                            }
                            load(mockFile);

                            setTimeout(() => {
                                if (self.pond && typeof self.pond.getFiles === 'function') {
                                    const files = self.pond.getFiles();
                                    const matched = files.find(f => f.source === source || (f.file && f.file.name === filename));
                                    if (matched) {
                                        attachCustomFileIcon(matched, self._blobUrls, true, self);
                                    }
                                }
                            }, 50);
                        }
                    });

                return {
                    abort: () => {
                        controller.abort();
                        abort();
                    }
                };
            };

            // 1. Presigned URL Direct-to-Cloud Upload (S3, Cloudflare R2, GCS, MinIO)
            if (cfg.presignUrl) {
                return {
                    process: (fieldName, file, metadata, load, error, progress, abort) => {
                        const fileName = (file && file.name) || (metadata && metadata.name) || 'uploaded-file';
                        const fileSize = (file && typeof file.size === 'number') ? file.size : 0;
                        const fileType = resolveUploadMimeType(fileName, file && file.type);

                        const uploadId = (metadata && metadata.id) ? metadata.id : (fileName + '_' + fileSize + '_' + Math.random());
                        self.activeUploads.add(uploadId);
                        self.updateReactiveState();

                        // Immediately activate FilePond indicator (indeterminate busy spinner)
                        progress(false, 0, 0);

                        const startDetail = { name: fileName, filename: fileName, size: fileSize, type: fileType, file };
                        self.fireEvent('start', startDetail);
                        window.dispatchEvent(new CustomEvent('vibe-filepond-presigned-start', { detail: startDetail }));
                        if (self.$dispatch) self.$dispatch('vibe-filepond-presigned-start', startDetail);

                        const requestPayload = {
                            filename: fileName,
                            size: fileSize,
                            type: fileType
                        };

                        const xhrPresign = new XMLHttpRequest();
                        let xhrUpload = null;
                        let isAborted = false;

                        let presignUrl = cfg.presignUrl;
                        if (typeof presignUrl === 'string' && typeof window !== 'undefined' && window.location && window.location.protocol === 'https:' && presignUrl.startsWith('http:')) {
                            try {
                                const parsed = new URL(presignUrl, window.location.origin);
                                if (parsed.host === window.location.host) {
                                    presignUrl = presignUrl.replace(/^http:/, 'https:');
                                }
                            } catch (e) {}
                        }

                        xhrPresign.onload = () => {
                            if (xhrPresign.status >= 200 && xhrPresign.status < 300) {
                                // Guard against HTML responses (e.g. redirected by web middleware or session expiry)
                                const contentType = xhrPresign.getResponseHeader('Content-Type') || '';
                                if (contentType.includes('text/html') || (xhrPresign.responseText && xhrPresign.responseText.trim().startsWith('<'))) {
                                    self.activeUploads.delete(uploadId);
                                    self.updateReactiveState();
                                    self.hasError = true;
                                    const errMsg = self.config?.i18n?.presigned_html_error || 'Presigned endpoint returned HTML (not JSON). Ensure the endpoint returns JSON and does not call dd().';
                                    self.serverError = errMsg;
                                    error(errMsg);
                                    self.fireEvent('error', { error: errMsg, file, filename: fileName });
                                    window.dispatchEvent(new CustomEvent('vibe-filepond-presigned-error', { detail: { error: errMsg, status: xhrPresign.status } }));
                                    self.notifyError({
                                        title: self.config?.i18n?.presigned_failed || 'Failed to Request Upload URL',
                                        message: errMsg,
                                        file: file,
                                        filename: fileName,
                                        status: xhrPresign.status
                                    });
                                    return;
                                }

                                try {
                                    const response = JSON.parse(xhrPresign.responseText);
                                    let uploadUrl = response.url || response.upload_url || response.presigned_url;
                                    let customHeaders = response.headers || {};

                                    // If Laravel returned temporaryUploadUrl array directly ({ url: { url: '...', headers: {} } })
                                    if (uploadUrl && typeof uploadUrl === 'object') {
                                        if (uploadUrl.headers && Object.keys(customHeaders).length === 0) {
                                            customHeaders = uploadUrl.headers;
                                        }
                                        uploadUrl = uploadUrl.url || uploadUrl.upload_url || uploadUrl.presigned_url;
                                    }

                                    let fileKey = response.key || response.path || response.file_key;
                                    if (!fileKey && uploadUrl && typeof uploadUrl === 'string') {
                                        try {
                                            const parsedUrl = new URL(uploadUrl);
                                            const rawPath = decodeURIComponent(parsedUrl.pathname).replace(/^\//, '');
                                            const pathParts = rawPath.split('/');
                                            fileKey = pathParts.length > 1 ? pathParts.slice(1).join('/') : rawPath;
                                        } catch (e) {
                                            fileKey = fileName;
                                        }
                                    }
                                    if (!fileKey) fileKey = fileName;

                                    const method = response.method || cfg.presignMethod || 'PUT';

                                    if (!uploadUrl || typeof uploadUrl !== 'string') {
                                        self.activeUploads.delete(uploadId);
                                        self.updateReactiveState();
                                        self.hasError = true;
                                        const errMsg = self.config?.i18n?.missing_upload_url || 'Presigned response did not include an upload URL';
                                        self.serverError = errMsg;
                                        error(errMsg);
                                        self.fireEvent('error', { error: errMsg, file, filename: fileName });
                                        window.dispatchEvent(new CustomEvent('vibe-filepond-presigned-error', { detail: { error: errMsg } }));
                                        self.notifyError({
                                            title: self.config?.i18n?.presigned_failed || 'Failed to Request Upload URL',
                                            message: errMsg,
                                            file: file,
                                            filename: fileName,
                                            data: response
                                        });
                                        return;
                                    }

                                    // Upload direct to Cloud
                                    xhrUpload = new XMLHttpRequest();
                                    xhrUpload.open(method, uploadUrl, true);

                                    // Set Content-Type for PUT if required
                                    let uploadContentType = fileType;
                                    if (method.toUpperCase() === 'PUT' && uploadContentType) {
                                        try {
                                            xhrUpload.setRequestHeader('Content-Type', uploadContentType);
                                        } catch (e) {}
                                    }

                                    // Set custom presigned headers (ignoring forbidden headers like Host)
                                    const forbiddenHeaders = ['host', 'content-length', 'connection'];
                                    if (customHeaders && typeof customHeaders === 'object') {
                                        for (const [hKey, hVal] of Object.entries(customHeaders)) {
                                            if (hKey && !forbiddenHeaders.includes(hKey.toLowerCase())) {
                                                try {
                                                    xhrUpload.setRequestHeader(hKey, Array.isArray(hVal) ? hVal.join(', ') : String(hVal));
                                                } catch (e) {}
                                            }
                                        }
                                    }

                                    xhrUpload.upload.onprogress = (e) => {
                                        if (e.lengthComputable) {
                                            progress(true, e.loaded, e.total);
                                            const pct = Math.round((e.loaded / e.total) * 100);
                                            const progressDetail = { loaded: e.loaded, total: e.total, percentage: pct, progress: pct, fileKey, key: fileKey, filename: fileName, file };
                                            window.dispatchEvent(new CustomEvent('vibe-filepond-presigned-progress', { detail: progressDetail }));
                                            if (self.$dispatch) self.$dispatch('vibe-filepond-presigned-progress', progressDetail);
                                        }
                                    };

                                    xhrUpload.onload = () => {
                                        self.activeUploads.delete(uploadId);
                                        self.updateReactiveState();
                                        if (xhrUpload.status >= 200 && xhrUpload.status < 300) {
                                            progress(true, fileSize, fileSize);
                                            load(fileKey);
                                            self.handleUploadSuccess(fileKey, cfg, file, {
                                                url: uploadUrl.split('?')[0],
                                                isLocal: Boolean(response.is_local),
                                                filename: fileName,
                                                size: fileSize,
                                            });
                                        } else {
                                            self.hasError = true;
                                            const statusTpl = self.config?.i18n?.cloud_upload_failed_status || 'Direct upload gagal dengan HTTP :status';
                                            let cloudMsg = statusTpl.replace(':status', xhrUpload.status);
                                            if (xhrUpload.status === 403) {
                                                cloudMsg = self.config?.i18n?.cloud_forbidden || 'Akses cloud storage ditolak (HTTP 403). Periksa CORS bucket S3/R2 atau permission URL presigned.';
                                            } else if (xhrUpload.status === 400) {
                                                cloudMsg = self.config?.i18n?.cloud_bad_request || 'Invalid cloud upload request (HTTP 400). Check presigned headers.';
                                            }
                                            self.serverError = cloudMsg;
                                            error(cloudMsg);
                                            self.fireEvent('error', { error: cloudMsg, status: xhrUpload.status, file, filename: fileName });
                                            window.dispatchEvent(new CustomEvent('vibe-filepond-presigned-error', { detail: { error: cloudMsg, status: xhrUpload.status } }));
                                            self.notifyError({
                                                title: self.config?.i18n?.cloud_upload_failed || 'Cloud Storage Upload Failed',
                                                message: cloudMsg,
                                                file: file,
                                                filename: fileName,
                                                status: xhrUpload.status
                                            });
                                        }
                                    };

                                    xhrUpload.onerror = () => {
                                        self.activeUploads.delete(uploadId);
                                        self.updateReactiveState();
                                        self.hasError = true;
                                        const errMsg = self.config?.i18n?.cloud_network_error || 'Connection interrupted while uploading directly to cloud storage. Check your network.';
                                        self.serverError = errMsg;
                                        error(errMsg);
                                        self.fireEvent('error', { error: errMsg, file, filename: fileName });
                                        window.dispatchEvent(new CustomEvent('vibe-filepond-presigned-error', { detail: { error: errMsg } }));
                                        self.notifyError({
                                            title: self.config?.i18n?.cloud_upload_failed || 'Cloud Storage Upload Failed',
                                            message: errMsg,
                                            file: file,
                                            filename: fileName,
                                            status: 0
                                        });
                                    };

                                    xhrUpload.ontimeout = () => {
                                        self.activeUploads.delete(uploadId);
                                        self.updateReactiveState();
                                        self.hasError = true;
                                        const errMsg = self.config?.i18n?.cloud_timeout || 'Direct cloud upload timed out.';
                                        self.serverError = errMsg;
                                        error(errMsg);
                                        self.fireEvent('error', { error: errMsg, file, filename: fileName });
                                        window.dispatchEvent(new CustomEvent('vibe-filepond-presigned-error', { detail: { error: errMsg } }));
                                        self.notifyError({
                                            title: self.config?.i18n?.cloud_upload_failed || 'Cloud Storage Upload Failed',
                                            message: errMsg,
                                            file: file,
                                            filename: fileName
                                        });
                                    };

                                    xhrUpload.send(file);
                                } catch (e) {
                                    self.activeUploads.delete(uploadId);
                                    self.updateReactiveState();
                                    self.hasError = true;
                                    const jsonErrTpl = self.config?.i18n?.json_parse_error || 'Failed reading presigned JSON response: :message';
                                    const errMsg = jsonErrTpl.replace(':message', e.message);
                                    self.serverError = errMsg;
                                    error(errMsg);
                                    self.fireEvent('error', { error: errMsg, file, filename: fileName });
                                    window.dispatchEvent(new CustomEvent('vibe-filepond-presigned-error', { detail: { error: errMsg } }));
                                    self.notifyError({
                                        title: self.config?.i18n?.presigned_failed || 'Failed to Request Upload URL',
                                        message: errMsg,
                                        file: file,
                                        filename: fileName
                                    });
                                }
                            } else {
                                self.activeUploads.delete(uploadId);
                                self.updateReactiveState();
                                self.hasError = true;

                                let errData = null;
                                try {
                                    errData = JSON.parse(xhrPresign.responseText);
                                } catch (e) {
                                    errData = null;
                                }

                                const resText = (xhrPresign.responseText || '').trim();
                                const contentType = xhrPresign.getResponseHeader('Content-Type') || '';
                                let parsed = self.parseErrorMessage(
                                    xhrPresign.status,
                                    errData,
                                    self.config?.i18n?.presigned_failed || 'Failed to Request Upload URL',
                                    xhrPresign.statusText || self.config?.i18n?.presigned_failed || 'Failed to request presigned URL'
                                );

                                if (contentType.includes('text/html') || resText.startsWith('<') || resText.includes('<script') || resText.includes('<html')) {
                                    const htmlStatusTpl = self.config?.i18n?.presigned_html_status || 'Presigned endpoint returned HTML / HTTP :status error (not JSON). Ensure endpoint returns JSON.';
                                    parsed.message = htmlStatusTpl.replace(':status', xhrPresign.status);
                                } else if (!errData && resText) {
                                    parsed.message = resText;
                                }

                                self.serverError = parsed.message;
                                error(parsed.message);
                                self.fireEvent('error', { error: parsed.message, status: xhrPresign.status, file, filename: fileName, data: errData });
                                window.dispatchEvent(new CustomEvent('vibe-filepond-presigned-error', { detail: { error: parsed.message, status: xhrPresign.status, data: errData } }));
                                self.notifyError({
                                    title: parsed.title,
                                    message: parsed.message,
                                    file: file,
                                    filename: fileName,
                                    status: xhrPresign.status,
                                    data: errData
                                });
                            }
                        };

                        xhrPresign.onerror = () => {
                            self.activeUploads.delete(uploadId);
                            self.updateReactiveState();
                            self.hasError = true;
                            const netErr = self.config?.i18n?.presigned_network_error || 'Unable to connect to server to request presigned URL.';
                            const parsed = self.parseErrorMessage(0, null, self.config?.i18n?.presigned_failed || 'Failed to Request Upload URL', netErr);
                            self.serverError = parsed.message;
                            error(parsed.message);
                            self.fireEvent('error', { error: parsed.message, file, filename: fileName });
                            window.dispatchEvent(new CustomEvent('vibe-filepond-presigned-error', { detail: { error: parsed.message, status: 0 } }));
                            self.notifyError({
                                title: parsed.title,
                                message: parsed.message,
                                file: file,
                                filename: fileName,
                                status: 0
                            });
                        };

                        buildApiRequest({
                            component: 'filepond.presign',
                            el: self.$el,
                            url: presignUrl,
                            method: 'POST',
                            headers: cfg.headers,
                            params: cfg.params,
                            body: requestPayload,
                            credentials: cfg.credentials,
                            beforeRequest: cfg.beforeRequest,
                            fetchOptions: cfg.request,
                        }).then((req) => {
                            if (isAborted) return;
                            xhrPresign.open(req.method, req.url, true);
                            applyApiRequestToXhr(xhrPresign, req);
                            xhrPresign.send(req.body ?? JSON.stringify(requestPayload));
                        }).catch(() => {
                            if (!isAborted && typeof xhrPresign.onerror === 'function') {
                                xhrPresign.onerror();
                            }
                        });

                        return {
                            abort: () => {
                                isAborted = true;
                                self.activeUploads.delete(uploadId);
                                self.updateReactiveState();
                                if (xhrUpload) {
                                    try { xhrUpload.abort(); } catch (e) {}
                                }
                                try { xhrPresign.abort(); } catch (e) {}
                                abort();
                                self.fireEvent('abort', { filename: fileName, file });
                                window.dispatchEvent(new CustomEvent('vibe-filepond-presigned-abort'));
                            }
                        };
                    },

                    revert: (uniqueFileId, load, error) => {
                        self.handleUploadRevert(uniqueFileId, cfg);
                        load();
                    },

                    load: universalFileLoader,

                    remove: (source, load, error) => {
                        self.handleUploadRevert(source, cfg);
                        load();
                    }
                };
            }

            // 2. Native Livewire v3 Mode
            if (cfg.wireModel && self.$wire) {
                return {
                    process: (fieldName, file, metadata, load, error, progress, abort) => {
                        const uploadId = (metadata && metadata.id) ? metadata.id : (file.name + '_' + file.size + '_' + Math.random());
                        self.activeUploads.add(uploadId);
                        self.updateReactiveState();
                        self.fireEvent('start', { filename: file.name, size: file.size, type: file.type, file });

                        self.$wire.upload(
                            cfg.wireModel,
                            file,
                            (uploadedFilename) => {
                                self.activeUploads.delete(uploadId);
                                self.updateReactiveState();
                                load(uploadedFilename);
                                self.fireEvent('success', { file: uploadedFilename, filename: uploadedFilename, key: uploadedFilename });
                                self.$dispatch('vibe-filepond-uploaded', { file: uploadedFilename });
                            },
                            () => {
                                self.activeUploads.delete(uploadId);
                                self.updateReactiveState();
                                self.hasError = true;
                                const errMsg = self.config?.i18n?.livewire_failed || 'Livewire upload failed';
                                self.serverError = errMsg;
                                error(errMsg);
                                self.fireEvent('error', { error: errMsg, file });
                                self.$dispatch('vibe-filepond-error', { error: errMsg });
                                self.notifyError({
                                    title: self.config?.i18n?.upload_failed || 'File Upload Failed',
                                    message: errMsg,
                                    file: file,
                                    filename: file.name
                                });
                            },
                            (event) => {
                                progress(event.detail.progress, event.detail.progress, 100);
                                self.fireEvent('progress', { progress: event.detail.progress, filename: file.name, file });
                            }
                        );
                    },
                    revert: (filename, load) => {
                        if (typeof self.$wire.removeUpload === 'function') {
                            self.$wire.removeUpload(cfg.wireModel, filename, load);
                        } else {
                            load();
                        }
                        self.fireEvent('revert', { file: filename, filename: filename, key: filename });
                        self.$dispatch('vibe-filepond-reverted', { file: filename });
                    },
                    load: universalFileLoader,
                    remove: (source, load, error) => {
                        self.handleUploadRevert(source, cfg);
                        load();
                    }
                };
            }

            // 3. Custom Server Endpoint Config
            if (cfg.server) {
                const baseServer = (typeof cfg.server === 'string')
                    ? { url: cfg.server }
                    : { ...cfg.server };

                const resolveHeadersForServer = (extraHeaders, endpointUrl, method = 'POST') => () => {
                    const resolvedExtra = typeof extraHeaders === 'function' ? extraHeaders() : extraHeaders;
                    const resolvedUrl = endpointUrl || baseServer.url || (typeof window !== 'undefined' ? window.location.href : '');
                    return buildApiHeadersSync({
                        component: 'filepond',
                        el: self.$el,
                        url: resolvedUrl,
                        method,
                        headers: cfg.headers,
                        extraHeaders: resolvedExtra,
                        params: cfg.params,
                        credentials: cfg.credentials,
                        beforeRequest: cfg.beforeRequest,
                        defaults: (csrfToken && isSameOriginUrl(resolvedUrl) && method !== 'GET')
                            ? { 'X-CSRF-TOKEN': csrfToken }
                            : {},
                    });
                };

                if (baseServer.url && cfg.params) {
                    baseServer.url = appendUrlParams(baseServer.url, cfg.params);
                }

                ['process', 'revert', 'restore', 'fetch', 'patch'].forEach((actionKey) => {
                    const sub = baseServer[actionKey];
                    if (sub && typeof sub === 'object' && !Array.isArray(sub)) {
                        const subUrl = sub.url ? appendUrlParams(sub.url, cfg.params) : baseServer.url;
                        const subMethod = sub.method || (actionKey === 'revert' ? 'DELETE' : (actionKey === 'patch' ? 'PATCH' : (actionKey === 'restore' || actionKey === 'fetch' ? 'GET' : 'POST')));
                        baseServer[actionKey] = {
                            ...sub,
                            ...(sub.url ? { url: subUrl } : {}),
                            ...(sub.withCredentials === undefined && cfg.credentials === 'include' ? { withCredentials: true } : {}),
                            headers: resolveHeadersForServer(sub.headers ?? baseServer.headers, subUrl, subMethod),
                        };
                    }
                });

                return {
                    load: universalFileLoader,
                    remove: (source, load, error) => {
                        self.handleUploadRevert(source, cfg);
                        load();
                    },
                    ...(cfg.credentials === 'include' && baseServer.withCredentials === undefined ? { withCredentials: true } : {}),
                    ...baseServer,
                    headers: resolveHeadersForServer(baseServer.headers, baseServer.url, 'POST'),
                };
            }

            // 4. Standalone / Form mode with initial files loader
            const hasInitialFiles = Array.isArray(cfg.existingFiles) ? cfg.existingFiles.length > 0 : Boolean(cfg.existingFiles);
            if (hasInitialFiles) {
                return {
                    load: universalFileLoader,
                    remove: (source, load, error) => {
                        self.handleUploadRevert(source, cfg);
                        load();
                    }
                };
            }

            // 5. File Encode or Default (null means FilePond will not upload async)
            return null;
        },

        handleUploadSuccess(fileKey, cfg, fileObj = null, extraDetail = {}) {
            if (cfg.multiple) {
                if (!this.uploadedKeys.includes(fileKey)) {
                    this.uploadedKeys.push(fileKey);
                }
            } else {
                this.uploadedKeys = [fileKey];
            }

            const finalizeSuccess = () => {
                this.updateReactiveState();

                const successDetail = {
                    ...extraDetail,
                    key: fileKey,
                    keys: this.uploadedKeys,
                    file: fileObj,
                };

                // [FIX BUG-8] Guard against missing $dispatch in fallback Alpine context
                if (this.$dispatch) {
                    this.$dispatch('vibe-filepond-presigned-success', successDetail);
                } else {
                    window.dispatchEvent(new CustomEvent('vibe-filepond-presigned-success', { detail: successDetail }));
                }
                if (this.$el) {
                    this.$el.dispatchEvent(new CustomEvent('vibe-filepond-change', {
                        bubbles: true,
                        detail: { name: cfg.name, key: fileKey, keys: this.uploadedKeys }
                    }));
                    this.$el.dispatchEvent(new Event('input', { bubbles: true }));
                    this.$el.dispatchEvent(new Event('change', { bubbles: true }));
                }
            };

            // If Livewire wire:model is set with Presigned URL, commit key before notifying completion
            if (cfg.wireModel && this.$wire) {
                const val = cfg.multiple ? this.uploadedKeys : fileKey;
                const wireResult = this.$wire.set(cfg.wireModel, val);
                if (wireResult && typeof wireResult.then === 'function') {
                    wireResult.then(finalizeSuccess, finalizeSuccess);
                    return;
                }
            }

            finalizeSuccess();
        },

        handleUploadRevert(fileKey, cfg) {
            if (!fileKey) return;
            const previousLength = this.uploadedKeys.length;
            const nextKeys = this.uploadedKeys.filter(k => {
                if (k === fileKey) return false;
                try {
                    if (decodeURIComponent(k) === decodeURIComponent(fileKey)) return false;
                } catch (e) {}
                if (typeof k === 'string' && typeof fileKey === 'string') {
                    if (k.endsWith('/' + fileKey) || fileKey.endsWith('/' + k)) return false;
                }
                return true;
            });

            if (nextKeys.length === previousLength) {
                return;
            }

            this.uploadedKeys = nextKeys;

            if (cfg.wireModel && this.$wire) {
                const emptyVal = (typeof this.$wire.get === 'function' && typeof this.$wire.get(cfg.wireModel) === 'string')
                    ? ''
                    : null;
                const val = cfg.multiple ? this.uploadedKeys : (this.uploadedKeys[0] || emptyVal);
                this.$wire.set(cfg.wireModel, val);
            }

            this.updateReactiveState();

            // [FIX BUG-8] Guard against missing $dispatch in fallback Alpine context
            if (this.$dispatch) {
                this.$dispatch('vibe-filepond-presigned-revert', { key: fileKey, keys: this.uploadedKeys });
            } else {
                window.dispatchEvent(new CustomEvent('vibe-filepond-presigned-revert', { detail: { key: fileKey, keys: this.uploadedKeys } }));
            }
            if (this.$el) {
                this.$el.dispatchEvent(new CustomEvent('vibe-filepond-change', {
                    bubbles: true,
                    detail: { name: cfg.name, key: fileKey, keys: this.uploadedKeys }
                }));
                this.$el.dispatchEvent(new Event('input', { bubbles: true }));
                this.$el.dispatchEvent(new Event('change', { bubbles: true }));
            }
        },

        updateHiddenInputs(cfg) {
            // FilePond natively creates and manages hidden form input fields (<input type="hidden" name="...">)
            // for every preloaded file and uploaded server file inside its root element.
            // Keeping hiddenContainer clear prevents duplicate form input names and values from being submitted.
            const hiddenContainer = this.$refs.hiddenContainer;
            if (hiddenContainer) {
                hiddenContainer.replaceChildren();
            }
        },

        hasPendingUploads() {
            if (this.activeUploads && this.activeUploads.size > 0) {
                return true;
            }
            if (this.pond && typeof this.pond.getFiles === 'function') {
                try {
                    const files = this.pond.getFiles();
                    return files.some(item => {
                        const s = item.status;
                        // [FIX WARN-1] Use FileStatus enum (version-safe) instead of hardcoded numbers
                        return s === FileStatus.INIT ||
                               s === FileStatus.PROCESSING ||
                               s === FileStatus.LOADING ||
                               s === FileStatus.PROCESSING_QUEUED;
                    });
                } catch (e) {}
            }
            return false;
        },

        setupUploadProtection(cfg) {
            const protect = cfg.protect;
            if (!protect || !protect.enabled) return;

            const self = this;

            // 1. Form Submit Protection
            if (protect.protectSubmit !== false) {
                const handleSubmit = (e) => {
                    if (self._isNavigatingAway) return;

                    // Check if the submitted form contains this filepond instance
                    const form = self.$el ? self.$el.closest('form') : null;
                    const eventForm = e.target && e.target.tagName === 'FORM' ? e.target : e.target?.closest?.('form');

                    if (form && eventForm && (form === eventForm || form.contains(e.target))) {
                        if (self.hasPendingUploads()) {
                            e.preventDefault();
                            e.stopImmediatePropagation();
                            e.stopPropagation();
                            self.showSubmitBlockedAlert(protect);
                            return false;
                        }
                    }
                };

                // Capture phase ensures we intercept before form submit / button click handlers
                document.addEventListener('submit', handleSubmit, { capture: true });
                this._cleanupListeners.push(() => {
                    document.removeEventListener('submit', handleSubmit, { capture: true });
                });
            }

            // 2. Navigation Protection (Links, Livewire, & Popstate)
            if (protect.preventNavigation !== false) {
                const handleLinkNavigation = (e) => {
                    if (self._isNavigatingAway || window.__vibeFilepondBypassProtection) return;
                    if (!self.hasPendingUploads()) return;

                    const link = e.target.closest('a');
                    if (!link) return;

                    const href = link.getAttribute('href');
                    if (!href) return;

                    // Ignore anchor jumps on same page, javascript:, mailto:, tel:, new window, download
                    if (href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:')) return;
                    if (link.target && link.target !== '_self') return;
                    if (link.hasAttribute('download')) return;
                    if (e.button !== undefined && e.button !== 0) return;
                    if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

                    // Check if link target is current page URL (same page hash jump)
                    try {
                        const targetUrl = new URL(link.href, window.location.href);
                        const currentUrl = new URL(window.location.href);
                        if (targetUrl.origin === currentUrl.origin && targetUrl.pathname === currentUrl.pathname && targetUrl.search === currentUrl.search) {
                            return;
                        }
                    } catch (err) {}

                    // Intercept and prevent navigation completely
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    e.stopPropagation();

                    // Debounce alert between mousedown and click
                    if (e.type === 'click' || !self._lastAlertTime || (Date.now() - self._lastAlertTime > 600)) {
                        self._lastAlertTime = Date.now();
                        self.showNavigationBlockedAlert(link.href, protect);
                    }
                };

                // Intercept mousedown and click in capture phase (Livewire wire:navigate triggers on mousedown!)
                document.addEventListener('mousedown', handleLinkNavigation, { capture: true });
                document.addEventListener('click', handleLinkNavigation, { capture: true });
                this._cleanupListeners.push(() => {
                    document.removeEventListener('mousedown', handleLinkNavigation, { capture: true });
                    document.removeEventListener('click', handleLinkNavigation, { capture: true });
                });

                // Keydown navigation (Enter key on focused link)
                const handleKeyNavigation = (e) => {
                    if (e.key === 'Enter') {
                        handleLinkNavigation(e);
                    }
                };
                document.addEventListener('keydown', handleKeyNavigation, { capture: true });
                this._cleanupListeners.push(() => {
                    document.removeEventListener('keydown', handleKeyNavigation, { capture: true });
                });

                // Livewire / Alpine SPA cancelable event before navigation starts (livewire:navigate & alpine:navigate)
                const handleLivewireNavigate = (e) => {
                    if (self._isNavigatingAway || window.__vibeFilepondBypassProtection) return;
                    if (self.hasPendingUploads()) {
                        // Calling preventDefault on livewire:navigate or alpine:navigate cancels the navigation!
                        e.preventDefault();
                        e.stopImmediatePropagation();

                        let rawUrl = e.detail ? (e.detail.url || e.detail) : null;
                        let dest = rawUrl ? (rawUrl.href || rawUrl.toString()) : null;

                        if (!self._lastAlertTime || (Date.now() - self._lastAlertTime > 600)) {
                            self._lastAlertTime = Date.now();
                            self.showNavigationBlockedAlert(dest, protect);
                        }
                    }
                };
                document.addEventListener('livewire:navigate', handleLivewireNavigate, { capture: true });
                document.addEventListener('alpine:navigate', handleLivewireNavigate, { capture: true });
                this._cleanupListeners.push(() => {
                    document.removeEventListener('livewire:navigate', handleLivewireNavigate, { capture: true });
                    document.removeEventListener('alpine:navigate', handleLivewireNavigate, { capture: true });
                });

                // Popstate (Browser back / forward button)
                const handlePopState = (e) => {
                    if (self._isNavigatingAway || window.__vibeFilepondBypassProtection) return;
                    if (self.hasPendingUploads()) {
                        history.pushState(null, document.title, window.location.href);
                        if (!self._lastAlertTime || (Date.now() - self._lastAlertTime > 600)) {
                            self._lastAlertTime = Date.now();
                            self.showNavigationBlockedAlert(null, protect);
                        }
                    }
                };
                window.addEventListener('popstate', handlePopState);
                this._cleanupListeners.push(() => {
                    window.removeEventListener('popstate', handlePopState);
                });
            }

            // 3. Tab/Window Unload Protection (beforeunload)
            if (protect.preventUnload !== false) {
                const handleBeforeUnload = (e) => {
                    if (self._isNavigatingAway || window.__vibeFilepondBypassProtection) return;
                    if (self.hasPendingUploads()) {
                        e.preventDefault();
                        e.returnValue = '';
                        return '';
                    }
                };

                window.addEventListener('beforeunload', handleBeforeUnload);
                this._cleanupListeners.push(() => {
                    window.removeEventListener('beforeunload', handleBeforeUnload);
                });
            }
        },

        showSubmitBlockedAlert(protect = {}) {
            const i18n = this.config?.i18n || {};
            const title = protect.title || i18n.protect_title || 'Unggahan Belum Selesai';
            const message = protect.submitMessage || i18n.protect_submit_message || 'Berkas Anda masih dalam proses pengunggahan. Harap tunggu hingga semua berkas selesai diunggah sebelum mengirim formulir.';
            const stayBtnText = protect.understandButton || protect.stayButton || i18n.protect_understand_button || i18n.protect_stay_button || 'Mengerti';

            const hasVibeAlert = Boolean(document.getElementById('vibe-alert-container') || typeof window.vibeAlert === 'function');

            if (hasVibeAlert) {
                const payload = {
                    type: 'warning',
                    title: title,
                    message: message,
                    sound: true,
                    blocking: true,
                    confirmButton: {
                        text: stayBtnText
                    }
                };
                if (typeof window.vibeAlert === 'function') {
                    window.vibeAlert(payload);
                } else {
                    window.dispatchEvent(new CustomEvent('alert', { detail: payload }));
                }
            } else {
                alert(title + '\n\n' + message);
            }
        },

        showNavigationBlockedAlert(targetUrl, protect = {}) {
            const self = this;
            const i18n = this.config?.i18n || {};
            const title = protect.title || i18n.protect_title || 'Unggahan Belum Selesai';
            const message = protect.navigationMessage || i18n.protect_navigation_message || 'Berkas Anda masih dalam proses pengunggahan. Jika Anda meninggalkan halaman ini sekarang, proses unggah akan dibatalkan. Apakah Anda yakin ingin berpindah halaman?';
            const leaveBtnText = protect.leaveButton || i18n.protect_leave_button || 'Tinggalkan Halaman';
            const stayBtnText = protect.stayButton || i18n.protect_stay_button || 'Tetap di Sini';

            const hasVibeAlert = Boolean(document.getElementById('vibe-alert-container') || typeof window.vibeAlert === 'function');

            const proceed = () => {
                window.__vibeFilepondBypassProtection = true;
                self._isNavigatingAway = true;
                if (targetUrl) {
                    const dest = typeof targetUrl === 'string' ? targetUrl : (targetUrl.href || targetUrl.toString());
                    if (dest) {
                        window.location.href = dest;
                        return;
                    }
                }
                history.back();
            };

            if (hasVibeAlert) {
                const payload = {
                    type: 'confirm',
                    title: title,
                    message: message,
                    sound: true,
                    blocking: true,
                    confirmButton: {
                        text: leaveBtnText,
                        class: 'bg-destructive text-destructive-foreground hover:bg-destructive/90',
                        action: proceed
                    },
                    closeButton: {
                        text: stayBtnText
                    }
                };
                if (typeof window.vibeAlert === 'function') {
                    window.vibeAlert(payload);
                } else {
                    window.dispatchEvent(new CustomEvent('alert', { detail: payload }));
                }
            } else {
                if (confirm(title + '\n\n' + message)) {
                    proceed();
                }
            }
        },

        // =========================================================================
        // FilePond Item Reordering (Drag & Drop + Arrows + Input Order Sync)
        // =========================================================================

        setupReordering() {
            if (!this.pond || !this.pond.element) return;
            const root = this.pond.element;

            root.classList.add('allow-reorder', 'filepond--allow-reorder');

            this.bindPondReorderDrag();

            // Auto-sync form inputs when form submit starts
            const form = this.$el ? this.$el.closest('form') : null;
            if (form) {
                const submitHandler = () => {
                    this.syncFormInputsOrder();
                };
                form.addEventListener('submit', submitHandler, { capture: true });
                this._cleanupListeners.push(() => {
                    form.removeEventListener('submit', submitHandler, { capture: true });
                });
            }

            // Initial input order sync and button state update
            setTimeout(() => {
                this.syncFormInputsOrder();
                this.updateArrowButtonStates();
            }, 80);
        },

        findItemElement(itemId, fallbackIndex = null) {
            if (!this.pond || !this.pond.element) return null;
            const root = this.pond.element;

            // 1. Exact ID
            const direct = document.getElementById(`filepond--item-${itemId}`);
            if (direct && root.contains(direct)) return direct;

            // 2. Data attribute or ID suffix
            const allItems = Array.from(root.querySelectorAll('li.filepond--item'));
            const matched = allItems.find(el => {
                const elId = el.id || '';
                const dataId = el.getAttribute('data-filepond-item-id') || '';
                return elId === `filepond--item-${itemId}` ||
                       dataId === String(itemId) ||
                       elId.endsWith(`-${itemId}`);
            });
            if (matched) return matched;

            // 3. Fallback: match by index in pond.getFiles()
            if (typeof this.pond.getFiles === 'function') {
                const files = this.pond.getFiles();
                const idx = files.findIndex(f => String(f.id) === String(itemId) || f.id === itemId);
                if (idx !== -1 && allItems[idx]) return allItems[idx];
            }

            // 4. Numerical fallback
            if (fallbackIndex !== null && allItems[fallbackIndex]) {
                return allItems[fallbackIndex];
            }

            return null;
        },

        getItemIdFromElement(el) {
            if (!el) return null;
            const itemEl = el.closest('li.filepond--item');
            if (!itemEl) return null;

            // 1. Check data-filepond-item-id
            const dataId = itemEl.getAttribute('data-filepond-item-id');
            if (dataId) return dataId;

            // 2. Check id attribute (filepond--item-{id})
            const idAttr = itemEl.id || '';
            const match = idAttr.match(/filepond--item-(.+)$/);
            if (match) return match[1];

            // 3. Fallback by position among li.filepond--item
            if (this.pond && typeof this.pond.getFiles === 'function') {
                const allItems = Array.from(this.pond.element.querySelectorAll('li.filepond--item'));
                const idx = allItems.indexOf(itemEl);
                if (idx !== -1) {
                    const files = this.pond.getFiles();
                    if (files[idx]) return files[idx].id;
                }
            }

            return null;
        },

        bindPondReorderDrag() {
            if (!this.pond || !this.pond.element) return;
            if (this._reorderDragBound) return;
            this._reorderDragBound = true;

            const root = this.pond.element;
            const self = this;

            const isReorderAllowed = () => Boolean(
                self.config?.reorder ||
                self.config?.allowReorder ||
                root.classList.contains('allow-reorder') ||
                root.classList.contains('filepond--allow-reorder')
            );

            const getItems = () => {
                return Array.from(root.querySelectorAll('li.filepond--item'));
            };

            const onPointerDown = (e) => {
                if (!isReorderAllowed()) return;
                // Only primary mouse button (0) or touch/pen
                if (e.button !== undefined && e.button !== 0) return;

                // Drag from anywhere on the card
                const fromEl = e.target.closest('li.filepond--item');
                if (!fromEl || !root.contains(fromEl)) return;

                // Skip clicks on interactive controls
                const interactive = e.target.closest(
                    'button, a, input, select, textarea, ' +
                    '.filepond--file-action-button, .filepond--action-remove-item, ' +
                    '.filepond--action-download-item, .filepond--reorder-btn, ' +
                    '.filepond--thumbnail-overlay, ' +
                    '.filepond--action-abort-item-load, .filepond--action-retry-item-load, ' +
                    '.filepond--action-abort-item-processing, .filepond--action-retry-item-processing, ' +
                    '.filepond--action-revert-item-processing'
                );
                if (interactive) return;

                const items = getItems();
                if (items.length <= 1) return;

                fromEl.removeAttribute('draggable');
                Array.from(fromEl.querySelectorAll('[draggable]')).forEach(el => el.removeAttribute('draggable'));

                const startX = e.clientX;
                const startY = e.clientY;
                const initialRect = fromEl.getBoundingClientRect();
                const offsetX = startX - initialRect.left;
                const offsetY = startY - initialRect.top;

                let isDragging = false;
                let mirror = null;
                let mirrorPortal = null;
                let lastTargetItem = null;
                let didSuppressClick = false;

                const onPointerMove = (moveEv) => {
                    const dist = Math.hypot(moveEv.clientX - startX, moveEv.clientY - startY);

                    if (!isDragging) {
                        if (dist < 4) return;
                        isDragging = true;
                        didSuppressClick = true;

                        document.body.classList.add('select-none');
                        document.body.style.cursor = 'grabbing';

                        // 1. Create floating drag mirror portal with full .filepond--root context
                        const currentRect = fromEl.getBoundingClientRect();
                        const exactWidth = Math.round(currentRect.width);
                        const exactHeight = Math.round(currentRect.height);

                        const portal = document.createElement('div');
                        portal.className = root.className;
                        portal.classList.add('filepond--drag-mirror-portal', 'allow-reorder');
                        portal.style.width = `${exactWidth}px`;
                        portal.style.maxWidth = `${exactWidth}px`;
                        portal.style.minWidth = `${exactWidth}px`;
                        portal.style.height = `${exactHeight}px`;
                        portal.style.overflow = 'hidden';
                        portal.style.transform = `translate3d(${moveEv.clientX - offsetX}px, ${moveEv.clientY - offsetY}px, 0)`;

                        const list = document.createElement('ul');
                        list.className = 'filepond--list';
                        list.style.width = '100%';
                        list.style.maxWidth = '100%';
                        list.style.margin = '0';
                        list.style.padding = '0';
                        list.style.listStyle = 'none';

                        mirror = fromEl.cloneNode(true);
                        mirror.removeAttribute('id');
                        Array.from(mirror.querySelectorAll('[id]')).forEach(el => el.removeAttribute('id'));

                        mirror.style.width = '100%';
                        mirror.style.maxWidth = '100%';
                        mirror.style.margin = '0';
                        mirror.style.padding = '0';
                        mirror.style.position = 'relative';
                        mirror.style.transform = 'none';

                        const fileWrapper = mirror.querySelector('.filepond--file-wrapper');
                        if (fileWrapper) {
                            fileWrapper.style.width = '100%';
                            fileWrapper.style.maxWidth = '100%';
                            fileWrapper.style.boxSizing = 'border-box';
                            fileWrapper.style.overflow = 'hidden';
                        }

                        const fileInfo = mirror.querySelector('.filepond--file-info');
                        if (fileInfo) {
                            fileInfo.style.minWidth = '0';
                            fileInfo.style.overflow = 'hidden';
                            fileInfo.style.flex = '1 1 0%';
                        }
                        const infoMain = mirror.querySelector('.filepond--file-info-main');
                        if (infoMain) {
                            infoMain.style.whiteSpace = 'nowrap';
                            infoMain.style.overflow = 'hidden';
                            infoMain.style.textOverflow = 'ellipsis';
                            infoMain.style.display = 'block';
                            infoMain.style.maxWidth = '100%';
                        }

                        list.appendChild(mirror);
                        portal.appendChild(list);
                        document.body.appendChild(portal);
                        mirrorPortal = portal;

                        // 2. Mark original row with subtle ghost styling (matches dynamic-form opacity-40 scale-[0.99])
                        fromEl.classList.add('filepond--dragging', 'opacity-40', 'scale-[0.99]');
                    }

                    if (isDragging) {
                        moveEv.preventDefault();

                        if (mirrorPortal) {
                            const curX = moveEv.clientX - offsetX;
                            const curY = moveEv.clientY - offsetY;
                            mirrorPortal.style.transform = `translate3d(${curX}px, ${curY}px, 0)`;
                        }

                        // Use elementsFromPoint to reliably detect drop target item under cursor
                        const elements = document.elementsFromPoint(moveEv.clientX, moveEv.clientY);
                        let targetItem = null;
                        for (const el of elements) {
                            if (mirrorPortal && mirrorPortal.contains(el)) continue;
                            const item = el.closest('li.filepond--item');
                            if (item && root.contains(item) && item !== fromEl) {
                                targetItem = item;
                                break;
                            }
                        }

                        const currentItems = getItems();

                        if (targetItem) {
                            currentItems.forEach(el => {
                                if (el !== targetItem) {
                                    el.classList.remove('filepond--drag-over');
                                }
                            });
                            targetItem.classList.add('filepond--drag-over');
                            lastTargetItem = targetItem;
                        } else {
                            currentItems.forEach(el => el.classList.remove('filepond--drag-over'));
                            lastTargetItem = null;
                        }
                    }
                };

                const cleanupListeners = () => {
                    window.removeEventListener('pointermove', onPointerMove, { capture: true });
                    window.removeEventListener('pointerup', onPointerUp, { capture: true });
                    window.removeEventListener('pointercancel', onPointerCancel, { capture: true });

                    document.body.classList.remove('select-none');
                    document.body.style.cursor = '';

                    const currentItems = getItems();
                    currentItems.forEach(el => {
                        el.classList.remove(
                            'filepond--dragging', 'opacity-40', 'scale-[0.99]',
                            'filepond--drag-over'
                        );
                    });

                    if (mirrorPortal) {
                        mirrorPortal.remove();
                        mirrorPortal = null;
                        mirror = null;
                    }
                };

                const onPointerUp = (upEv) => {
                    const wasDragging = isDragging;
                    const dropTarget = lastTargetItem;

                    cleanupListeners();

                    if (didSuppressClick) {
                        const stopClick = (clickEv) => {
                            clickEv.stopPropagation();
                            clickEv.preventDefault();
                            window.removeEventListener('click', stopClick, true);
                        };
                        window.addEventListener('click', stopClick, true);
                        setTimeout(() => window.removeEventListener('click', stopClick, true), 120);
                    }

                    if (!wasDragging || !dropTarget || dropTarget === fromEl) {
                        return;
                    }

                    const currentItems = getItems();
                    const fromIndex = currentItems.indexOf(fromEl);
                    const toIndex = currentItems.indexOf(dropTarget);

                    if (fromIndex !== -1 && toIndex !== -1 && fromIndex !== toIndex) {
                        self.reorderItem(fromIndex, toIndex);
                    }
                };

                const onPointerCancel = () => {
                    cleanupListeners();
                };

                window.addEventListener('pointermove', onPointerMove, { capture: true });
                window.addEventListener('pointerup', onPointerUp, { capture: true });
                window.addEventListener('pointercancel', onPointerCancel, { capture: true });
            };

            root.addEventListener('pointerdown', onPointerDown, { capture: true });

            // Prevent native browser text/image dragging from interfering with pointer reorder
            const onNativeDragStart = (dragEv) => {
                if (dragEv.target.closest('li.filepond--item')) {
                    dragEv.preventDefault();
                }
            };
            root.addEventListener('dragstart', onNativeDragStart);

            this._cleanupListeners.push(() => {
                root.removeEventListener('pointerdown', onPointerDown, { capture: true });
                root.removeEventListener('dragstart', onNativeDragStart);
            });
        },

        reorderById(fromId, toId, onComplete = null) {
            if (!this.pond || fromId === toId) return false;
            const files = typeof this.pond.getFiles === 'function' ? this.pond.getFiles() : [];
            const fromIndex = files.findIndex(f => String(f.id) === String(fromId) || f.id === fromId || f.serverId === fromId);
            const toIndex = files.findIndex(f => String(f.id) === String(toId) || f.id === toId || f.serverId === toId);

            if (fromIndex === -1 || toIndex === -1 || fromIndex === toIndex) return false;

            this.reorderItem(fromIndex, toIndex, onComplete);
            return true;
        },

        highlightItem(el) {
            if (!el) return;
            const target = el.querySelector('.filepond--file-wrapper') || el;
            target.classList.add('filepond--reorder-highlight', 'ring-2', 'ring-primary/40', 'transition-all', 'duration-300');
            setTimeout(() => {
                target.classList.remove('filepond--reorder-highlight', 'ring-2', 'ring-primary/40');
            }, 600);
        },

        reorderItem(fromIndex, toIndex, onComplete = null) {
            if (!this.pond || fromIndex === toIndex) return;
            const files = typeof this.pond.getFiles === 'function' ? this.pond.getFiles() : [];
            const items = Array.from(this.pond.element ? this.pond.element.querySelectorAll('li.filepond--item') : []);

            if (fromIndex < 0 || toIndex < 0) return;
            if (items.length > 0 && (fromIndex >= items.length || toIndex >= items.length)) return;

            const fromItem = files[fromIndex] || null;
            const toItem = files[toIndex] || null;

            const fromEl = fromItem ? this.findItemElement(fromItem.id, fromIndex) : items[fromIndex];
            const toEl = toItem ? this.findItemElement(toItem.id, toIndex) : items[toIndex];

            // 1. Move in DOM immediately (matches dynamic-form)
            if (fromEl && toEl && fromEl.parentNode) {
                const container = fromEl.parentNode;
                if (fromIndex < toIndex) {
                    // Dragging DOWNWARDS: insert fromEl AFTER toEl
                    container.insertBefore(fromEl, toEl.nextSibling);
                } else {
                    // Dragging UPWARDS: insert fromEl BEFORE toEl
                    container.insertBefore(fromEl, toEl);
                }
            }

            // 2. Move in FilePond internal state using item ID or index
            if (typeof this.pond.moveFile === 'function') {
                if (fromItem && fromItem.id !== undefined) {
                    this.pond.moveFile(fromItem.id, toIndex);
                } else {
                    this.pond.moveFile(fromIndex, toIndex);
                }
            }

            // 3. Highlight moved item (matches dynamic-form highlightRow)
            if (fromEl) {
                this.highlightItem(fromEl);
            }

            // 4. Sync form inputs and buttons
            this.syncFormInputsOrder();
            this.updateArrowButtonStates();
            this.updateReactiveState();

            // 5. Fire reorder event
            const detail = {
                id: this.config?.id || (this.input ? this.input.id : 'filepond'),
                fromIndex,
                toIndex,
                files: this.pond.getFiles()
            };
            this.fireEvent('reorder', detail);

            if (typeof onComplete === 'function') {
                onComplete();
            }
        },

        moveUp(itemId) {
            if (!this.pond || typeof this.pond.getFiles !== 'function') return;
            const files = this.pond.getFiles();
            const idx = files.findIndex(f => String(f.id) === String(itemId) || f.id === itemId || f.serverId === itemId);
            if (idx > 0) {
                this.reorderItem(idx, idx - 1);
            }
        },

        moveDown(itemId) {
            if (!this.pond || typeof this.pond.getFiles !== 'function') return;
            const files = this.pond.getFiles();
            const idx = files.findIndex(f => String(f.id) === String(itemId) || f.id === itemId || f.serverId === itemId);
            if (idx !== -1 && idx < files.length - 1) {
                this.reorderItem(idx, idx + 1);
            }
        },

        updateArrowButtonStates() {
            if (!this.pond || !this.pond.element) return;
            const root = this.pond.element;
            const items = Array.from(root.querySelectorAll('li.filepond--item'));
            const total = items.length;

            items.forEach((itemEl, idx) => {
                const upBtn = itemEl.querySelector('.filepond--reorder-btn-up');
                const downBtn = itemEl.querySelector('.filepond--reorder-btn-down');

                if (upBtn) {
                    upBtn.disabled = (idx === 0);
                    if (idx === 0) {
                        upBtn.setAttribute('disabled', 'disabled');
                        upBtn.classList.add('opacity-40', 'pointer-events-none');
                    } else {
                        upBtn.removeAttribute('disabled');
                        upBtn.classList.remove('opacity-40', 'pointer-events-none');
                    }
                }
                if (downBtn) {
                    downBtn.disabled = (idx === total - 1);
                    if (idx === total - 1) {
                        downBtn.setAttribute('disabled', 'disabled');
                        downBtn.classList.add('opacity-40', 'pointer-events-none');
                    } else {
                        downBtn.removeAttribute('disabled');
                        downBtn.classList.remove('opacity-40', 'pointer-events-none');
                    }
                }
            });
        },

        syncFormInputsOrder() {
            if (!this.pond || typeof this.pond.getFiles !== 'function') return;
            const isReorderEnabled = Boolean(
                this.config?.reorder ||
                this.config?.allowReorder ||
                (this.pond.element && (this.pond.element.classList.contains('allow-reorder') || this.pond.element.classList.contains('filepond--allow-reorder')))
            );
            if (!isReorderEnabled) return;

            const baseName = (this.config?.name || (this.input ? this.input.name : '')).replace(/\[\]$/, '');
            if (!baseName) return;

            const files = this.pond.getFiles();
            const root = this.pond.element || this.$el;
            if (!root) return;

            // Collect all hidden inputs and file inputs created by FilePond
            const allInputs = Array.from(root.querySelectorAll(`input[name^="${baseName}"]`));
            const hiddenInputs = allInputs.filter(inp => inp.type === 'hidden');
            const fileInputs = allInputs.filter(inp => inp.type === 'file');

            // Track matched inputs so we don't assign twice
            const usedInputs = new Set();
            const cleanArrayName = this.config?.multiple ? `${baseName}[]` : baseName;
            const orderedInputs = [];

            files.forEach((fileItem) => {
                const fileObj = fileItem.file;
                const sourceVal = fileItem.serverId || (typeof fileItem.source === 'string' ? fileItem.source : null);

                let matchedInput = null;

                // Case 1: UploadedFile (File/Blob)
                if (fileObj instanceof File || (fileObj && typeof fileObj === 'object' && fileObj.name)) {
                    matchedInput = fileInputs.find(inp => {
                        if (usedInputs.has(inp)) return false;
                        if (inp.files && inp.files.length > 0) {
                            return inp.files[0].name === fileObj.name && (fileObj.size ? inp.files[0].size === fileObj.size : true);
                        }
                        return false;
                    });
                }

                // Case 2: Preloaded or Server-Uploaded string URL/Key
                if (!matchedInput && sourceVal) {
                    matchedInput = hiddenInputs.find(inp => {
                        if (usedInputs.has(inp)) return false;
                        return inp.value === sourceVal;
                    });
                }

                // Case 3: Fallback by item ID or filename match
                if (!matchedInput) {
                    matchedInput = allInputs.find(inp => {
                        if (usedInputs.has(inp)) return false;
                        if (sourceVal && inp.value && (inp.value.includes(sourceVal) || sourceVal.includes(inp.value))) return true;
                        if (fileItem.filename && inp.value && inp.value.includes(fileItem.filename)) return true;
                        return false;
                    });
                }

                // Case 4: Positional fallback from remaining unused inputs
                if (!matchedInput) {
                    matchedInput = allInputs.find(inp => !usedInputs.has(inp));
                }

                if (matchedInput) {
                    usedInputs.add(matchedInput);
                    // Use clean non-indexed name (e.g. "product_images[]") so PHP receives a natural sequential list
                    matchedInput.setAttribute('name', cleanArrayName);
                    matchedInput.name = cleanArrayName;
                    orderedInputs.push(matchedInput);
                }
            });

            // Physically reorder matched inputs in the DOM in the exact visual sequence
            orderedInputs.forEach(inp => {
                if (inp.parentNode) {
                    inp.parentNode.appendChild(inp);
                }
            });

            // Sync uploadedKeys for Livewire wire:model & Alpine state
            const currentOrderedKeys = [];
            files.forEach(f => {
                const k = f.serverId || (typeof f.source === 'string' ? f.source : null);
                if (k) currentOrderedKeys.push(k);
            });
            if (currentOrderedKeys.length > 0) {
                this.uploadedKeys = currentOrderedKeys;
                if (this.config?.wireModel && this.$wire) {
                    const val = this.config.multiple ? this.uploadedKeys : (this.uploadedKeys[0] || null);
                    this.$wire.set(this.config.wireModel, val);
                }
                if (this.$el) {
                    this.$el.dispatchEvent(new CustomEvent('vibe-filepond-change', {
                        bubbles: true,
                        detail: { name: this.config?.name, keys: this.uploadedKeys }
                    }));
                    this.$el.dispatchEvent(new Event('input', { bubbles: true }));
                    this.$el.dispatchEvent(new Event('change', { bubbles: true }));
                }
            }
        }
    };
}

window.vibeFilepond = vibeFilepond;

// Auto-register in Alpine & Window when available
function registerVibeFilepond() {
    if (typeof window !== 'undefined') {
        window.vibeFilepond = vibeFilepond;
        if (window.Alpine && typeof window.Alpine.data === 'function') {
            try {
                window.Alpine.data('vibeFilepond', vibeFilepond);
            } catch (e) {}
        }
    }
}

if (typeof window !== 'undefined') {
    registerVibeFilepond();
    document.addEventListener('alpine:init', registerVibeFilepond);
    document.addEventListener('livewire:init', registerVibeFilepond);
    document.addEventListener('livewire:navigated', registerVibeFilepond);
    window.dispatchEvent(new CustomEvent('vibe-filepond-ready'));
}
