/**
 * Vibe UI - AI Prompt Textarea Engine (<vibe:textarea.prompt>)
 * Handles clipboard file paste, drag & drop, file previews, lightbox integration,
 * DataTransfer syncing for forms/Livewire, field-sizing fallback, and IME-safe submit.
 */

const EXTENSION_TYPE_MAP = {
    pdf: 'pdf',
    doc: 'doc',
    docx: 'doc',
    odt: 'doc',
    rtf: 'doc',
    txt: 'text',
    md: 'text',
    csv: 'sheet',
    xls: 'sheet',
    xlsx: 'sheet',
    js: 'code',
    ts: 'code',
    jsx: 'code',
    tsx: 'code',
    php: 'code',
    py: 'code',
    html: 'code',
    css: 'code',
    json: 'code',
    xml: 'code',
    sql: 'code',
    yml: 'code',
    yaml: 'code',
    zip: 'archive',
    rar: 'archive',
    '7z': 'archive',
    tar: 'archive',
    gz: 'archive',
    mp3: 'audio',
    wav: 'audio',
    ogg: 'audio',
    mp4: 'video',
    webm: 'video',
    mov: 'video',
};

function formatBytes(bytes) {
    if (!bytes || bytes <= 0) return '0 B';
    const k = 1024;
    const units = ['B', 'KB', 'MB', 'GB'];
    const i = Math.min(Math.floor(Math.log(bytes) / Math.log(k)), units.length - 1);
    return `${parseFloat((bytes / Math.pow(k, i)).toFixed(1))} ${units[i]}`;
}

function resolveExtension(name, mime) {
    if (name && name.includes('.')) {
        const ext = name.split('.').pop().trim().toLowerCase();
        if (ext && ext.length <= 8) return ext;
    }
    if (mime && mime.includes('/')) {
        const sub = mime.split('/').pop().split('+')[0].trim().toLowerCase();
        if (sub === 'jpeg') return 'jpg';
        if (sub === 'plain') return 'txt';
        if (sub) return sub.slice(0, 8);
    }
    return 'file';
}

function matchesAccept(file, acceptString) {
    if (!acceptString || typeof acceptString !== 'string') return true;
    const tokens = acceptString.split(',').map((t) => t.trim().toLowerCase()).filter(Boolean);
    if (tokens.length === 0) return true;

    const fileName = (file.name || '').toLowerCase();
    const fileMime = (file.type || '').toLowerCase();

    return tokens.some((token) => {
        if (token === '*' || token === '*/*') return true;
        if (token.startsWith('.')) return fileName.endsWith(token);
        if (token.endsWith('/*')) {
            const prefix = token.slice(0, -1);
            return fileMime.startsWith(prefix);
        }
        return fileMime === token;
    });
}

function notifyToast(type, message, title) {
    if (typeof window === 'undefined' || !message) return;
    if (window.$vibe?.toast && typeof window.$vibe.toast[type] === 'function') {
        title ? window.$vibe.toast[type](message, title) : window.$vibe.toast[type](message);
        return;
    }
    if (window.vibeToast && typeof window.vibeToast[type] === 'function') {
        title ? window.vibeToast[type](message, title) : window.vibeToast[type](message);
    }
}

function hasDraggedFiles(event) {
    const types = event?.dataTransfer?.types;
    if (!types) return false;
    return Array.from(types).includes('Files');
}

function extractDroppedFiles(dataTransfer) {
    const files = [];
    let hasUnsupportedEntry = false;
    const rawItems = dataTransfer?.items ? Array.from(dataTransfer.items) : [];

    if (rawItems.length > 0) {
        for (const item of rawItems) {
            if (item.kind !== 'file') {
                hasUnsupportedEntry = true;
                continue;
            }
            const entry = typeof item.webkitGetAsEntry === 'function' ? item.webkitGetAsEntry() : null;
            if (entry && entry.isDirectory) {
                hasUnsupportedEntry = true;
                continue;
            }
            const file = item.getAsFile();
            if (file) files.push(file);
        }
    }

    if (files.length === 0 && !hasUnsupportedEntry && dataTransfer?.files?.length) {
        return { files: Array.from(dataTransfer.files), hasUnsupportedEntry };
    }

    return { files, hasUnsupportedEntry };
}

function initToolbarFocusgroup(bar) {
    if (!bar || ('focusGroup' in HTMLElement.prototype)) return null;

    const getAllControls = () => Array.from(bar.querySelectorAll('button, [role="button"], select'));
    const getItems = () => getAllControls()
        .filter((el) => !el.disabled && el.offsetParent !== null && !el.closest('[hidden], [role="menu"], [role="listbox"]'));

    const syncTabStops = (active) => {
        const all = getAllControls();
        const items = getItems();
        const resolvedActive = active && items.includes(active) ? active : items[0];
        all.forEach((el) => {
            el.tabIndex = el === resolvedActive ? 0 : -1;
        });
    };

    syncTabStops(getItems()[0]);

    const onFocusIn = (e) => {
        const items = getItems();
        if (items.includes(e.target)) syncTabStops(e.target);
    };

    const onKeyDown = (e) => {
        if (e.target.closest('[role="menu"], [role="listbox"], input, textarea')) return;
        const items = getItems();
        const idx = items.indexOf(document.activeElement);
        if (idx === -1 || items.length < 2) return;

        const rtl = getComputedStyle(bar).direction === 'rtl';
        const step = e.key === 'ArrowRight' ? (rtl ? -1 : 1)
            : e.key === 'ArrowLeft' ? (rtl ? 1 : -1)
            : e.key === 'Home' ? -idx
            : e.key === 'End' ? (items.length - 1 - idx)
            : 0;

        if (!step && e.key !== 'Home' && e.key !== 'End') return;
        e.preventDefault();
        const next = items[(idx + step + items.length) % items.length];
        if (next) {
            syncTabStops(next);
            next.focus();
        }
    };

    bar.addEventListener('focusin', onFocusIn);
    bar.addEventListener('keydown', onKeyDown);

    return () => {
        bar.removeEventListener('focusin', onFocusIn);
        bar.removeEventListener('keydown', onKeyDown);
    };
}

export function vibePromptTextarea(config = {}) {
    const i18n = config.i18n || {};

    return {
        value: typeof config.value === 'string' ? config.value : '',
        count: typeof config.value === 'string' ? config.value.length : 0,
        files: [],
        isDragging: false,
        dragDepth: 0,
        _windowDragDepth: 0,
        _composerDragging: false,
        _pageDragging: false,
        clientError: '',
        statusMessage: '',
        isDisabled: Boolean(config.disabled),
        isReadonly: Boolean(config.readonly),
        isLoading: Boolean(config.loading),
        multiple: config.multiple !== undefined ? Boolean(config.multiple) : true,
        accept: config.accept || null,
        maxFiles: config.maxFiles ? Number(config.maxFiles) : null,
        maxSizeBytes: config.maxSizeBytes ? Number(config.maxSizeBytes) : null,
        maxSizeLabel: config.maxSizeLabel || '',
        allowPaste: config.allowPaste !== undefined ? Boolean(config.allowPaste) : true,
        allowDrop: config.allowDrop !== undefined ? Boolean(config.allowDrop) : true,
        enterToSubmit: config.enterToSubmit !== undefined ? Boolean(config.enterToSubmit) : true,
        clearOnSubmit: Boolean(config.clearOnSubmit),
        lightboxEnabled: config.lightbox !== undefined ? Boolean(config.lightbox) : true,
        supportsFieldSizing: typeof CSS !== 'undefined' && typeof CSS.supports === 'function' && CSS.supports('field-sizing', 'content'),
        _syncing: false,
        _pasteSeq: 0,
        _dragTimer: null,
        _cleanupFns: [],

        get hasContent() {
            return (this.value || '').trim().length > 0 || this.files.length > 0;
        },

        get canSubmit() {
            return !this.isDisabled && !this.isReadonly && !this.isLoading && this.hasContent;
        },

        init() {
            if (this.$refs.textarea) {
                if (!this.value && this.$refs.textarea.value) {
                    this.value = this.$refs.textarea.value;
                }
                this.count = (this.$refs.textarea.value || '').length;
                this.$nextTick(() => this.resize());
            }

            const form = this.$el?.closest('form');
            if (form) {
                const onReset = () => this.$nextTick(() => this.resetAll());
                const onFormSuccess = () => {
                    if (this.clearOnSubmit) this.resetAll();
                };
                form.addEventListener('reset', onReset);
                form.addEventListener('vibe-success', onFormSuccess);
                this._cleanupFns.push(() => {
                    form.removeEventListener('reset', onReset);
                    form.removeEventListener('vibe-success', onFormSuccess);
                });
            }

            const cleanupToolbar = initToolbarFocusgroup(this.$refs.toolbar);
            if (cleanupToolbar) this._cleanupFns.push(cleanupToolbar);

            if (typeof window !== 'undefined' && this.allowDrop) {
                const isOverExternalDropzone = (target) => Boolean(target?.closest?.('.vibe-filepond'));

                const onWindowDragEnter = (event) => {
                    if (!this.allowDrop || this.isDisabled || this.isReadonly || !hasDraggedFiles(event)) return;
                    if (isOverExternalDropzone(event.target)) return;
                    this._windowDragDepth += 1;
                    this._pageDragging = true;
                    this.syncDragging();
                };

                const onWindowDragOver = (event) => {
                    if (!this.allowDrop || this.isDisabled || this.isReadonly || !hasDraggedFiles(event)) return;
                    if (isOverExternalDropzone(event.target)) {
                        this._pageDragging = false;
                        this.syncDragging();
                        return;
                    }
                    this._pageDragging = true;
                    this.syncDragging();
                };

                const onWindowDragLeave = (event) => {
                    if (!this.allowDrop) return;
                    this._windowDragDepth = Math.max(0, this._windowDragDepth - 1);
                    const leftViewport =
                        this._windowDragDepth <= 0 ||
                        (!event.relatedTarget && (event.target === document.documentElement || event.target === document)) ||
                        event.clientX <= 0 ||
                        event.clientY <= 0 ||
                        event.clientX >= window.innerWidth ||
                        event.clientY >= window.innerHeight;
                    if (leftViewport) {
                        this._windowDragDepth = 0;
                        this._pageDragging = false;
                        this.syncDragging();
                    }
                };

                const resetAllDragging = () => {
                    this.dragDepth = 0;
                    this._windowDragDepth = 0;
                    this._composerDragging = false;
                    this._pageDragging = false;
                    this.syncDragging();
                };

                window.addEventListener('dragenter', onWindowDragEnter);
                window.addEventListener('dragover', onWindowDragOver);
                window.addEventListener('dragleave', onWindowDragLeave);
                window.addEventListener('drop', resetAllDragging);
                window.addEventListener('dragend', resetAllDragging);
                window.addEventListener('blur', resetAllDragging);

                this._cleanupFns.push(() => {
                    window.removeEventListener('dragenter', onWindowDragEnter);
                    window.removeEventListener('dragover', onWindowDragOver);
                    window.removeEventListener('dragleave', onWindowDragLeave);
                    window.removeEventListener('drop', resetAllDragging);
                    window.removeEventListener('dragend', resetAllDragging);
                    window.removeEventListener('blur', resetAllDragging);
                });
            }

            if (typeof this.$cleanup === 'function') {
                this.$cleanup(() => this.destroy());
            }
        },

        destroy() {
            this.revokeAllUrls();
            this._cleanupFns.forEach((fn) => {
                try { fn(); } catch {}
            });
            this._cleanupFns = [];
        },

        resize() {
            const el = this.$refs.textarea;
            if (!el || this.supportsFieldSizing) return;

            el.style.height = 'auto';
            const maxH = parseFloat(window.getComputedStyle(el).maxHeight) || Number.POSITIVE_INFINITY;
            const nextH = Math.min(el.scrollHeight, maxH);
            el.style.height = `${nextH}px`;
            el.style.overflowY = el.scrollHeight > maxH ? 'auto' : 'hidden';
        },

        onInput(event) {
            this.value = event.target.value;
            this.count = this.value.length;
            this.resize();
        },

        openPicker() {
            if (this.isDisabled || this.isReadonly) return;
            this.$refs.fileInput?.click();
        },

        handleFileChange(event) {
            if (this._syncing) return;
            this.addFiles(event.target.files);
        },

        syncDragging() {
            this.isDragging =
                Boolean(this.allowDrop) &&
                !this.isDisabled &&
                !this.isReadonly &&
                (this._composerDragging || this._pageDragging);
        },

        handleDragEnter() {
            if (!this.allowDrop || this.isDisabled || this.isReadonly) return;
            this.dragDepth += 1;
            this._composerDragging = true;
            this.syncDragging();
        },

        handleDragOver() {
            if (!this.allowDrop || this.isDisabled || this.isReadonly) return;
            this._composerDragging = true;
            this.syncDragging();
        },

        handleDragLeave() {
            if (!this.allowDrop) return;
            this.dragDepth = Math.max(0, this.dragDepth - 1);
            if (this.dragDepth === 0) {
                this._composerDragging = false;
                this.syncDragging();
            }
        },

        handleDrop(event) {
            if (!this.allowDrop || this.isDisabled || this.isReadonly) return;
            this.dragDepth = 0;
            this._windowDragDepth = 0;
            this._composerDragging = false;
            this._pageDragging = false;
            this.syncDragging();

            const { files, hasUnsupportedEntry } = extractDroppedFiles(event.dataTransfer);
            if (files.length === 0) {
                const msg = i18n.unsupported_drop_error || 'Only supported files can be dropped here.';
                this.clientError = msg;
                this.announce(msg);
                notifyToast('error', msg, i18n.unsupported_file_title || 'Unsupported file');
                return;
            }

            this.addFiles(files, { fromDrop: true, hasUnsupportedEntry });
        },

        handlePaste(event) {
            if (!this.allowPaste || this.isDisabled || this.isReadonly) return;
            const cd = event.clipboardData;
            if (!cd) return;

            const extracted = [];
            if (cd.items && cd.items.length > 0) {
                for (const item of Array.from(cd.items)) {
                    if (item.kind === 'file') {
                        const file = item.getAsFile();
                        if (file) extracted.push(this.normalizeClipboardFile(file));
                    }
                }
            }
            if (extracted.length === 0 && cd.files && cd.files.length > 0) {
                for (const file of Array.from(cd.files)) {
                    extracted.push(this.normalizeClipboardFile(file));
                }
            }

            if (extracted.length === 0) return;

            const plainText = (cd.getData('text/plain') || '').trim();
            const isJustFilename = !plainText || extracted.some((f) => f.name === plainText);
            if (isJustFilename) {
                event.preventDefault();
            }

            this.addFiles(extracted);
        },

        normalizeClipboardFile(file) {
            const rawName = (file.name || '').trim();
            const needsName = !rawName || rawName === 'image.png' || rawName === 'blob';
            if (!needsName) return file;

            this._pasteSeq += 1;
            const ext = resolveExtension(rawName, file.type);
            const prefix = (file.type || '').startsWith('image/') ? 'pasted-image' : 'pasted-file';
            const nextName = `${prefix}-${this._pasteSeq}.${ext}`;
            try {
                return new File([file], nextName, {
                    type: file.type || 'application/octet-stream',
                    lastModified: file.lastModified || Date.now(),
                });
            } catch {
                return file;
            }
        },

        addFiles(fileList, meta = {}) {
            if (!fileList || fileList.length === 0) return;
            this.clientError = '';
            const incoming = Array.from(fileList);
            const rejections = [];
            if (meta.hasUnsupportedEntry) {
                rejections.push(i18n.unsupported_drop_error || 'Only supported files can be dropped here.');
            }

            if (!this.multiple) {
                const candidate = incoming[0];
                if (!this.validateFile(candidate)) {
                    if (this.clientError) rejections.push(this.clientError);
                    notifyToast('error', rejections[0], i18n.unsupported_file_title || 'Unsupported file');
                    return;
                }
                this.revokeAllUrls();
                this.files = [this.buildEntry(candidate)];
                this.syncInput();
                this.announceFiles(1);
                if (rejections.length > 0) {
                    this.clientError = rejections[0];
                    notifyToast('error', rejections[0], i18n.unsupported_file_title || 'Unsupported file');
                }
                return;
            }

            let added = 0;
            for (const file of incoming) {
                if (this.maxFiles && this.files.length >= this.maxFiles) {
                    const maxMsg = (i18n.file_max_files_error || 'Maximum :count files allowed.').replace(':count', this.maxFiles);
                    this.clientError = maxMsg;
                    rejections.push(maxMsg);
                    break;
                }
                if (!this.validateFile(file)) {
                    if (this.clientError) rejections.push(this.clientError);
                    continue;
                }

                const isDuplicate = this.files.some((item) =>
                    item.file.name === file.name &&
                    item.file.size === file.size &&
                    item.file.lastModified === file.lastModified
                );
                if (isDuplicate) continue;

                this.files.push(this.buildEntry(file));
                added += 1;
            }

            if (added > 0) {
                this.syncInput();
                this.announceFiles(added);
            }

            if (rejections.length > 0) {
                if (!this.clientError) this.clientError = rejections[0];
                const toastMsg = rejections.length > 1
                    ? `${rejections[0]} (+${rejections.length - 1})`
                    : rejections[0];
                notifyToast('error', toastMsg, i18n.unsupported_file_title || 'Unsupported file');
            }
        },

        validateFile(file) {
            if (this.accept && !matchesAccept(file, this.accept)) {
                this.clientError = (i18n.file_type_error || "File ':name' does not match accepted formats (:accept).")
                    .replace(':name', file.name || 'file')
                    .replace(':accept', this.accept);
                return false;
            }
            if (this.maxSizeBytes && file.size > this.maxSizeBytes) {
                this.clientError = (i18n.file_max_size_error || "File ':name' exceeds the :max limit.")
                    .replace(':name', file.name || 'file')
                    .replace(':max', this.maxSizeLabel || formatBytes(this.maxSizeBytes));
                return false;
            }
            return true;
        },

        buildEntry(file) {
            const isImage = (file.type || '').startsWith('image/');
            const ext = resolveExtension(file.name, file.type);
            return {
                id: `${Date.now()}-${Math.random().toString(36).slice(2, 8)}`,
                file,
                name: file.name || `file.${ext}`,
                ext: ext.toUpperCase(),
                category: isImage ? 'image' : (EXTENSION_TYPE_MAP[ext] || 'other'),
                size: formatBytes(file.size),
                type: file.type || '',
                isImage,
                previewUrl: isImage ? URL.createObjectURL(file) : null,
            };
        },

        removeFile(index) {
            if (this.isDisabled || this.isReadonly) return;
            const removed = this.files.splice(index, 1)[0];
            if (removed?.previewUrl) URL.revokeObjectURL(removed.previewUrl);
            this.clientError = '';
            this.syncInput();
            if (removed) {
                this.announce((i18n.status_removed || 'Removed :name.').replace(':name', removed.name));
            }
        },

        clearFiles() {
            if (this.isDisabled || this.isReadonly) return;
            this.revokeAllUrls();
            this.files = [];
            this.clientError = '';
            this.syncInput();
        },

        resetAll() {
            this.value = '';
            this.count = 0;
            if (this.$refs.textarea) {
                this.$refs.textarea.value = '';
                this.$nextTick(() => this.resize());
            }
            this.clearFiles();
        },

        revokeAllUrls() {
            this.files.forEach((f) => {
                if (f.previewUrl) URL.revokeObjectURL(f.previewUrl);
            });
        },

        syncInput() {
            const input = this.$refs.fileInput;
            if (!input) return;

            const form = this.$el?.closest('form');
            if (form && this.files.length > 0 && !form.hasAttribute('enctype')) {
                form.setAttribute('enctype', 'multipart/form-data');
            }

            this._syncing = true;
            try {
                if (this.files.length === 0) {
                    input.value = '';
                } else {
                    const dt = new DataTransfer();
                    this.files.forEach((item) => dt.items.add(item.file));
                    input.files = dt.files;
                }
                input.dispatchEvent(new Event('change', { bubbles: true }));
            } catch {}
            this._syncing = false;

            this.$el?.dispatchEvent(new CustomEvent('vibe:prompt-files-changed', {
                bubbles: true,
                detail: { files: this.files.map((item) => item.file) },
            }));
        },

        openLightbox(index) {
            if (!this.lightboxEnabled) return;
            const target = this.files[index];
            if (!target || !target.isImage || !target.previewUrl) return;

            const store = (window.Alpine && window.Alpine.store)
                ? window.Alpine.store('vibeImageLightbox')
                : window.VibeImageLightbox;
            if (!store) return;

            const imageEntries = this.files.filter((item) => item.isImage && item.previewUrl);
            const items = imageEntries.map((item) => ({
                src: item.previewUrl,
                alt: item.name,
                caption: `${item.name} (${item.size})`,
            }));
            const startIndex = Math.max(0, imageEntries.indexOf(target));
            if (items.length <= 1 && typeof store.openStandalone === 'function') {
                store.openStandalone(items[0]);
            } else if (typeof store.openWithItems === 'function') {
                store.openWithItems(items, startIndex);
            }
        },

        handleKeydown(event) {
            if (!this.enterToSubmit || this.isDisabled || this.isReadonly) return;
            if (event.key !== 'Enter' || event.shiftKey || event.ctrlKey || event.metaKey || event.altKey) return;

            if (event.isComposing || event.keyCode === 229) {
                event.preventDefault();
                return;
            }

            event.preventDefault();
            if (!this.canSubmit) return;
            this.dispatchSubmit(true);
        },

        handleActionClick(event) {
            if (this.isDisabled) {
                event.preventDefault();
                return;
            }

            if (this.isLoading) {
                event.preventDefault();
                this.$el?.dispatchEvent(new CustomEvent('vibe:prompt-stop', {
                    bubbles: true,
                    detail: { value: this.value, files: this.files.map((item) => item.file) },
                }));
                return;
            }

            if (!this.canSubmit) {
                event.preventDefault();
                const form = this.$el?.closest('form');
                if (form && this.$refs.textarea?.hasAttribute('required') && typeof form.reportValidity === 'function') {
                    form.reportValidity();
                }
                return;
            }

            const isNativeSubmit = event.currentTarget?.type === 'submit' && Boolean(this.$el?.closest('form'));
            if (!isNativeSubmit) {
                event.preventDefault();
                this.dispatchSubmit(true);
            } else {
                this.dispatchSubmit(false);
            }
        },

        dispatchSubmit(triggerFormSubmit) {
            const form = this.$el?.closest('form') || null;
            const detail = {
                value: this.value,
                files: this.files.map((item) => item.file),
                form,
                clear: () => this.resetAll(),
            };

            const submitEvent = new CustomEvent('vibe:prompt-submit', {
                bubbles: true,
                cancelable: true,
                detail,
            });
            const proceed = this.$el ? this.$el.dispatchEvent(submitEvent) : true;

            if (triggerFormSubmit && proceed && form) {
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    form.submit();
                }
            } else if (!form && proceed && this.clearOnSubmit) {
                this.resetAll();
            }
        },

        announceFiles(addedCount) {
            const msg = addedCount === 1
                ? (i18n.status_added_one || '1 file attached. Total :total.').replace(':total', this.files.length)
                : (i18n.status_added_many || ':count files attached. Total :total.')
                    .replace(':count', addedCount)
                    .replace(':total', this.files.length);
            this.announce(msg);
        },

        announce(text) {
            this.statusMessage = '';
            setTimeout(() => {
                this.statusMessage = text;
            }, 30);
        },
    };
}

if (typeof window !== 'undefined') {
    window.vibePromptTextarea = vibePromptTextarea;
    window.dispatchEvent(new CustomEvent('vibe-prompt-ready'));
}

export default vibePromptTextarea;
