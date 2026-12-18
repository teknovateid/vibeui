/**
 * Vibe UI — Image Lightbox Manager (High-Performance Event Delegation Engine)
 * Features: 0 Alpine instances per thumbnail, O(1) page load, Datatable-ready (10,000+ items).
 * Supports: Zoom in/out, Pan & Drag, Next/Prev gallery navigation, Touch swipe, Keyboard accessibility.
 */

const LightboxStoreDefinition = {
    isOpen: false,
    currentIndex: 0,
    items: [],
    isStandalone: false,
    zoom: 1,
    panX: 0,
    panY: 0,
    isDragging: false,
    dragStartX: 0,
    dragStartY: 0,
    touchStartX: 0,
    touchStartY: 0,
    isDownloading: false,
    onSlideChange: null,
    onClose: null,

    get currentItem() {
        return (this.items && this.items[this.currentIndex]) ? this.items[this.currentIndex] : { src: '', alt: '', caption: '' };
    },

    get isSlideMode() {
        return Boolean(this.currentItem && this.currentItem.type === 'slide');
    },

    get total() {
        return this.items ? this.items.length : 0;
    },

    get hasNext() {
        return !this.isStandalone && this.total > 1;
    },

    get hasPrev() {
        return !this.isStandalone && this.total > 1;
    },

    openWithItems(items, initialIndex = 0, options = {}) {
        this.resetZoom();
        this.items = items || [];
        this.currentIndex = Math.max(0, Math.min(initialIndex, this.items.length - 1));
        this.isStandalone = this.items.length <= 1;
        this.onSlideChange = typeof options?.onSlideChange === 'function' ? options.onSlideChange : null;
        this.onClose = typeof options?.onClose === 'function' ? options.onClose : null;
        this.isOpen = true;
        document.body.style.overflow = 'hidden';
    },

    openStandalone(item, options = {}) {
        this.resetZoom();
        this.items = [item];
        this.currentIndex = 0;
        this.isStandalone = true;
        this.onSlideChange = null;
        this.onClose = typeof options?.onClose === 'function' ? options.onClose : null;
        this.isOpen = true;
        document.body.style.overflow = 'hidden';
    },

    pauseEmbeddedMedia() {
        if (typeof document === 'undefined') return;
        document.querySelectorAll('.vibe-lightbox-slide-stage video, .vibe-lightbox-slide-stage audio').forEach((media) => {
            if (typeof media.pause === 'function' && !media.paused) media.pause();
        });
    },

    close() {
        this.pauseEmbeddedMedia();
        const closedIndex = this.currentIndex;
        const closeCb = this.onClose;
        this.isOpen = false;
        this.resetZoom();
        this.onSlideChange = null;
        this.onClose = null;
        document.body.style.overflow = '';
        if (closeCb) {
            closeCb(closedIndex);
        }
    },

    next() {
        if (!this.hasNext) return;
        this.pauseEmbeddedMedia();
        this.resetZoom();
        this.currentIndex = (this.currentIndex + 1) % this.total;
        if (this.onSlideChange) {
            this.onSlideChange(this.currentIndex);
        }
    },

    prev() {
        if (!this.hasPrev) return;
        this.pauseEmbeddedMedia();
        this.resetZoom();
        this.currentIndex = (this.currentIndex - 1 + this.total) % this.total;
        if (this.onSlideChange) {
            this.onSlideChange(this.currentIndex);
        }
    },

    mountSlideContent(containerEl) {
        if (!containerEl || !this.isSlideMode) return;
        const item = this.currentItem;
        containerEl.replaceChildren();

        if (item.sourceEl && typeof item.sourceEl.cloneNode === 'function') {
            item.sourceEl.querySelectorAll('video, audio').forEach((media) => {
                if (typeof media.pause === 'function' && !media.paused) media.pause();
            });
            const clone = item.sourceEl.cloneNode(true);
            clone.removeAttribute('id');
            if (clone.style) {
                clone.style.transform = '';
                clone.style.opacity = '';
                clone.style.order = '';
            }
            clone.querySelectorAll('[id]').forEach((el) => el.removeAttribute('id'));
            clone.querySelectorAll('.vibe-slider-fullscreen-btn, [vibe\\:slider\\:fullscreen-btn]').forEach((el) => el.remove());

            // Ensure lazy-loaded media clones render visibly inside the fullscreen stage
            clone.querySelectorAll('img:not(.vibe-image-fallback)').forEach((img) => {
                img.loading = 'eager';
                img.classList.remove('opacity-0');
                img.classList.add('opacity-100');
                const sk = img.parentElement?.querySelector('.vibe-image-skeleton');
                if (sk) sk.style.display = 'none';
            });
            clone.querySelectorAll('video').forEach((video) => {
                video.removeAttribute('loading');
                if (video.preload === 'none') video.preload = 'metadata';
            });

            containerEl.appendChild(clone);

            const reducedMotion = typeof window !== 'undefined'
                && typeof window.matchMedia === 'function'
                && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            clone.querySelectorAll('video[autoplay]').forEach((video) => {
                if (reducedMotion) {
                    video.removeAttribute('autoplay');
                    if (typeof video.pause === 'function') video.pause();
                } else if (typeof video.play === 'function') {
                    const playPromise = video.play();
                    if (playPromise && typeof playPromise.catch === 'function') playPromise.catch(() => {});
                }
            });
            return;
        }

        if (item.html && typeof window !== 'undefined' && window.VibeCore?.setSafeHtml) {
            window.VibeCore.setSafeHtml(containerEl, item.html);
        }
    },

    zoomIn() {
        this.zoom = Math.min(3, Number((this.zoom + 0.5).toFixed(1)));
    },

    zoomOut() {
        this.zoom = Math.max(1, Number((this.zoom - 0.5).toFixed(1)));
        if (this.zoom === 1) {
            this.panX = 0;
            this.panY = 0;
        }
    },

    toggleZoom() {
        if (this.zoom > 1) {
            this.resetZoom();
        } else {
            this.zoom = 2;
        }
    },

    resetZoom() {
        this.zoom = 1;
        this.panX = 0;
        this.panY = 0;
        this.isDragging = false;
    },

    handleWheel(e) {
        if (!this.isOpen || this.isSlideMode) return;
        if (!e.ctrlKey && !e.metaKey) return;
        if (Math.abs(e.deltaY) < 1) return;
        e.preventDefault();
        const step = e.deltaY < 0 ? 0.25 : -0.25;
        const nextZoom = Math.min(3, Math.max(1, Number((this.zoom + step).toFixed(2))));
        this.zoom = nextZoom;
        if (nextZoom <= 1) {
            this.panX = 0;
            this.panY = 0;
        }
    },

    async download() {
        if (!this.currentItem || !this.currentItem.src || this.isDownloading) return;
        this.isDownloading = true;
        const url = this.currentItem.src;

        // Derive clean, safe filename
        let baseName = (this.currentItem.alt || 'downloaded-image')
            .trim()
            .toLowerCase()
            .replace(/[^a-z0-9_\-\s]/gi, '')
            .replace(/\s+/g, '-');
        if (!baseName || baseName === '-') baseName = 'image';

        const resolveExtension = (mime, rawUrl) => {
            if (mime.includes('png')) return 'png';
            if (mime.includes('webp')) return 'webp';
            if (mime.includes('svg')) return 'svg';
            if (mime.includes('gif')) return 'gif';
            if (mime.includes('avif')) return 'avif';
            if (mime.includes('jpeg') || mime.includes('jpg')) return 'jpg';
            const match = rawUrl.match(/\.([a-zA-Z0-9]{2,5})(?:[?#].*)?$/);
            return match && match[1] ? match[1].toLowerCase() : 'jpg';
        };

        const buildFilename = (mime) => {
            const ext = resolveExtension(mime || '', url);
            return baseName.endsWith('.' + ext) ? baseName : `${baseName}.${ext}`;
        };

        const triggerBlobDownload = (blob, filename) => {
            const blobUrl = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.style.display = 'none';
            a.href = blobUrl;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            setTimeout(() => URL.revokeObjectURL(blobUrl), 3000);
        };

        let sameOrigin = false;
        try {
            const parsed = new URL(url, window.location.href);
            sameOrigin = parsed.protocol === 'data:' || parsed.protocol === 'blob:' || parsed.origin === window.location.origin;
        } catch (e) {}

        try {
            // 1. Direct fetch (cache: 'no-store' + credentials: 'omit' bypasses non-CORS <img> disk cache on S3/CDN)
            try {
                const response = await fetch(
                    url,
                    sameOrigin ? {} : { mode: 'cors', credentials: 'omit', cache: 'no-store' },
                );
                if (response.ok) {
                    const blob = await response.blob();
                    if (blob.size > 0 && (!blob.type || !blob.type.includes('text/html'))) {
                        triggerBlobDownload(blob, buildFilename(blob.type));
                        return;
                    }
                }
            } catch (err) {}

            // 2. Same-origin Vibe proxy fallback when remote storage blocks CORS
            if (!sameOrigin && !url.startsWith('data:') && !url.startsWith('blob:')) {
                try {
                    const proxyEndpoint = window.VIBE_IMAGE_DOWNLOAD_URL || '/vibe-api/media/download';
                    const proxyUrl = `${proxyEndpoint}?url=${encodeURIComponent(url)}&name=${encodeURIComponent(baseName)}`;
                    const proxyRes = await fetch(proxyUrl, { credentials: 'same-origin' });
                    const proxyType = (proxyRes.headers.get('content-type') || '').toLowerCase();
                    if (proxyRes.ok && proxyType && !proxyType.includes('text/html')) {
                        const blob = await proxyRes.blob();
                        if (blob.size > 0) {
                            triggerBlobDownload(blob, buildFilename(blob.type || proxyType));
                            return;
                        }
                    }
                } catch (err) {}
            }

            // 3. Last-resort fallback (open cross-origin in new tab instead of hijacking the app)
            this.directDownload(url, buildFilename(''), sameOrigin);
        } finally {
            this.isDownloading = false;
        }
    },

    directDownload(url, filename, sameOrigin = false) {
        const a = document.createElement('a');
        a.style.display = 'none';
        a.href = url;
        a.download = filename;
        if (!sameOrigin) {
            a.target = '_blank';
            a.rel = 'noopener noreferrer';
        }
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    },

    handleMouseDown(e) {
        if (this.zoom <= 1) return;
        this.isDragging = true;
        this.dragStartX = e.clientX - this.panX;
        this.dragStartY = e.clientY - this.panY;

        const onMouseMove = (moveEvent) => {
            if (!this.isDragging) return;
            this.panX = moveEvent.clientX - this.dragStartX;
            this.panY = moveEvent.clientY - this.dragStartY;
        };

        const onMouseUp = () => {
            this.isDragging = false;
            window.removeEventListener('mousemove', onMouseMove);
            window.removeEventListener('mouseup', onMouseUp);
        };

        window.addEventListener('mousemove', onMouseMove);
        window.addEventListener('mouseup', onMouseUp);
    },

    handleTouchStart(e) {
        if (e.touches.length === 1) {
            this.touchStartX = e.touches[0].clientX;
            this.touchStartY = e.touches[0].clientY;
        }
    },

    handleTouchEnd(e) {
        if (this.zoom > 1 || !e.changedTouches.length) return;
        const deltaX = e.changedTouches[0].clientX - this.touchStartX;
        const deltaY = e.changedTouches[0].clientY - this.touchStartY;

        // Horizontal swipe threshold: 50px
        if (Math.abs(deltaX) > 50 && Math.abs(deltaY) < 60) {
            if (deltaX < 0) {
                this.next();
            } else {
                this.prev();
            }
        }
    }
};

function tryInitStore() {
    if (window.Alpine) {
        if (!window.Alpine.store('vibeImageLightbox')) {
            window.Alpine.store('vibeImageLightbox', LightboxStoreDefinition);
        }
        window.VibeImageLightbox = window.Alpine.store('vibeImageLightbox');
        return true;
    }
    return false;
}

if (!tryInitStore()) {
    document.addEventListener('alpine:init', tryInitStore);
    document.addEventListener('livewire:init', tryInitStore);
    document.addEventListener('livewire:navigated', tryInitStore);
    document.addEventListener('DOMContentLoaded', tryInitStore);
    let attempts = 0;
    const interval = setInterval(() => {
        if (tryInitStore() || ++attempts > 40) {
            clearInterval(interval);
        }
    }, 50);
}

function getStore() {
    return (window.Alpine && window.Alpine.store) ? window.Alpine.store('vibeImageLightbox') : window.VibeImageLightbox;
}

// Global Delegated Click Listener — Handles any number of images with 0 overhead
document.addEventListener('click', (e) => {
    // 1. Direct <vibe:image zoom> trigger
    let trigger = e.target.closest('.vibe-image-zoom, [vibe\\:image]');
    let isGallery = false;
    let galleryWrapper = null;

    // 2. Regular <img> inside <vibe:image.gallery> wrapper
    if (!trigger) {
        if (e.target.tagName === 'IMG' && !e.target.hasAttribute('vibe:image:ignore')) {
            galleryWrapper = e.target.closest('.vibe-image-gallery, [vibe\\:gallery]');
            if (galleryWrapper) {
                trigger = e.target;
                isGallery = true;
            }
        }
    }

    if (!trigger) return;

    // Don't open lightbox if thumbnail is in an error/fallback state
    const fallbackEl = trigger.querySelector ? trigger.querySelector('.vibe-image-fallback, [vibe\\:image\\:fallback]') : null;
    if (fallbackEl && fallbackEl.style.display !== 'none' && !trigger.querySelector('img:not(.vibe-image-fallback):not([vibe\\:image\\:fallback])')) {
        return;
    }

    e.preventDefault();
    const store = getStore();
    if (!store) return;

    if (isGallery && galleryWrapper) {
        // Collect all images within gallery wrapper
        const allItems = Array.from(galleryWrapper.querySelectorAll('.vibe-image-zoom, [vibe\\:image], img:not([vibe\\:image\\:ignore])'));
        // Filter out duplicate inner imgs from <vibe:image>
        const uniqueItems = allItems.filter(el => {
            if (el.tagName === 'IMG' && el.closest('.vibe-image-zoom, [vibe\\:image]')) return false;
            return true;
        });

        const items = uniqueItems.map(el => ({
            src: el.getAttribute('vibe:image:src') || el.getAttribute('src') || '',
            alt: el.getAttribute('vibe:image:alt') || el.getAttribute('alt') || '',
            caption: el.getAttribute('vibe:image:caption') || el.getAttribute('title') || el.getAttribute('alt') || ''
        })).filter(item => item.src && !item.src.includes('not-found'));

        const curIndex = uniqueItems.indexOf(trigger);
        store.openWithItems(items, curIndex >= 0 ? curIndex : 0);
    } else {
        const src = trigger.getAttribute('vibe:image:src') || trigger.getAttribute('src') || '';
        const alt = trigger.getAttribute('vibe:image:alt') || trigger.getAttribute('alt') || '';
        const caption = trigger.getAttribute('vibe:image:caption') || '';
        const group = trigger.getAttribute('vibe:image:group') || '';
        const sliderWrapper = trigger.closest('.vibe-slider[vibe\\:slider\\:group]');
        const sliderGroup = sliderWrapper?.getAttribute('vibe:slider:group') || '';
        const effectiveGroup = group && group !== 'default' ? group : sliderGroup;
        const isStandalone = trigger.hasAttribute('vibe:image:standalone') || (!effectiveGroup && !group);

        if (isStandalone) {
            store.openStandalone({ src, alt, caption });
        } else {
            const scopeRoot = sliderWrapper || document;
            const selector = effectiveGroup && group === effectiveGroup
                ? `[vibe\\:image\\:group="${effectiveGroup}"]`
                : '.vibe-image-zoom, [vibe\\:image]';
            const groupElements = Array.from(scopeRoot.querySelectorAll(selector));
            const items = groupElements.map(el => ({
                src: el.getAttribute('vibe:image:src') || el.getAttribute('src') || '',
                alt: el.getAttribute('vibe:image:alt') || el.getAttribute('alt') || '',
                caption: el.getAttribute('vibe:image:caption') || ''
            })).filter(item => item.src);
            const curIndex = groupElements.indexOf(trigger);
            store.openWithItems(items, curIndex >= 0 ? curIndex : 0);
        }
    }
});

// Global Keyboard Accessibility Handler (Enter / Space on focused thumbnail, Esc / Arrows for Lightbox)
document.addEventListener('keydown', (e) => {
    const store = getStore();

    // If Lightbox is open, handle lightbox keyboard navigation
    if (store && store.isOpen) {
        if (e.key === 'Escape') {
            store.close();
        } else if (e.key === 'ArrowRight') {
            store.next();
        } else if (e.key === 'ArrowLeft') {
            store.prev();
        } else if (!store.isSlideMode && (e.key === '+' || e.key === '=')) {
            store.zoomIn();
        } else if (!store.isSlideMode && e.key === '-') {
            store.zoomOut();
        }
        return;
    }

    // Enter / Space to open focused thumbnail
    if (e.key === 'Enter' || e.key === ' ') {
        const trigger = document.activeElement?.closest('.vibe-image-zoom, [vibe\\:image]');
        if (trigger) {
            e.preventDefault();
            trigger.click();
        }
    }
});

// Ctrl+Scroll (and trackpad pinch) zoom while Lightbox is open
document.addEventListener('wheel', (e) => {
    const store = getStore();
    if (store && store.isOpen) {
        store.handleWheel(e);
    }
}, { passive: false });

export default tryInitStore;
