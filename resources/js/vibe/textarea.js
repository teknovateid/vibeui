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
        promptId: config.id || '',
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
        isLockedByConfirm: Boolean(config.locked),
        lockMessage: config.lockMessage || (i18n.locked_banner || 'Confirmation required before continuing.'),
        lockTargetId: config.lockTargetId || '',
        isReadonly: Boolean(config.readonly),
        isLoading: Boolean(config.loading),
        loadingMode: config.loadingMode === 'spinner' ? 'spinner' : 'stop',
        hasContext: Boolean(config.hasContext),
        canSubmitWhenEmpty: Boolean(config.canSubmitWhenEmpty),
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
        suggestionAutoSubmit: Boolean(config.suggestionAutoSubmit),
        mentionsEnabled: Boolean(config.mentionsEnabled),
        staticMentions: Boolean(config.staticMentions),
        mentionTriggers: Array.isArray(config.mentionTriggers) && config.mentionTriggers.length > 0 ? config.mentionTriggers : ['@'],
        mentionItems: Array.isArray(config.mentionItems) ? config.mentionItems : [],
        selectedMentions: Array.isArray(config.selectedMentions) ? config.selectedMentions : [],
        mentionControlledSelected: Boolean(config.mentionControlledSelected),
        mentionDebounce: config.mentionDebounce !== undefined ? Math.max(0, Number(config.mentionDebounce)) : 200,
        mentionMinChars: config.mentionMinChars !== undefined ? Math.max(0, Number(config.mentionMinChars)) : 0,
        mentionLoading: Boolean(config.mentionLoading),
        mentionInsertMode: config.mentionInsertMode === 'inline' ? 'inline' : 'chip',
        mentionOpen: false,
        mentionTrigger: '@',
        mentionQuery: '',
        mentionStart: -1,
        mentionActiveIndex: 0,
        mentionParent: null,
        _mentionTimer: null,
        _lastSearchedKey: null,
        _dismissedKey: null,
        supportsFieldSizing: typeof CSS !== 'undefined' && typeof CSS.supports === 'function' && CSS.supports('field-sizing', 'content'),
        _syncing: false,
        _pasteSeq: 0,
        _dragTimer: null,
        _cleanupFns: [],

        get hasContent() {
            return (this.value || '').trim().length > 0
                || this.files.length > 0
                || this.selectedMentions.length > 0
                || this.hasContext
                || this.canSubmitWhenEmpty;
        },

        get isEffectivelyDisabled() {
            return this.isDisabled || this.isLockedByConfirm;
        },

        get canSubmit() {
            return !this.isEffectivelyDisabled && !this.isReadonly && !this.isLoading && this.hasContent;
        },

        get mentionListboxId() {
            return `${this.promptId || 'prompt'}-mentions-listbox`;
        },

        mentionOptionId(idx) {
            return `${this.promptId || 'prompt'}-mention-option-${idx}`;
        },

        get filteredMentionItems() {
            const source = (this.mentionParent && Array.isArray(this.mentionParent.children))
                ? this.mentionParent.children
                : (Array.isArray(this.mentionItems) ? this.mentionItems : []);
            const q = (this.mentionQuery || '').trim().toLowerCase();

            return source.filter((item) => {
                if (!item || typeof item !== 'object') return false;
                if (item.trigger && this.mentionTrigger && item.trigger !== this.mentionTrigger) return false;
                if (!this.staticMentions && !this.mentionParent) return true;
                if (!q || this.mentionParent) return true;
                const hay = [item.label, item.name, item.subtitle, item.category]
                    .filter(Boolean)
                    .join(' ')
                    .toLowerCase();
                return hay.includes(q);
            });
        },

        init() {
            if (this.$refs.textarea) {
                if (!this.value && this.$refs.textarea.value) {
                    this.value = this.$refs.textarea.value;
                }
                this.count = (this.$refs.textarea.value || '').length;
                this.$nextTick(() => this.resize());
            }

            this.syncPropsFromDom();

            if (typeof MutationObserver !== 'undefined' && this.$el) {
                const attrObserver = new MutationObserver(() => this.syncPropsFromDom());
                attrObserver.observe(this.$el, {
                    attributes: true,
                    attributeFilter: [
                        'vibe:prompt:loading',
                        'vibe:prompt:loading-mode',
                        'vibe:prompt:has-context',
                        'vibe:prompt:can-submit-empty',
                        'vibe:prompt:disabled',
                        'vibe:prompt:locked',
                        'vibe:prompt:lock-message',
                        'vibe:prompt:readonly',
                        'vibe:prompt:mention-loading',
                    ],
                });
                this._cleanupFns.push(() => attrObserver.disconnect());

                if (this.$refs.mentionPayload) {
                    const payloadObserver = new MutationObserver(() => this.syncMentionPayload());
                    payloadObserver.observe(this.$refs.mentionPayload, { childList: true, characterData: true, subtree: true });
                    this._cleanupFns.push(() => payloadObserver.disconnect());
                }
            }

            if (typeof window !== 'undefined') {
                const matchesPrompt = (event) => !event?.detail?.id || event.detail.id === this.promptId;
                const onResetEvt = (event) => {
                    if (!matchesPrompt(event)) return;
                    const clearFiles = event?.detail?.clearFiles !== false;
                    if (clearFiles) {
                        this.resetAll();
                    } else {
                        this.resetTextOnly();
                    }
                };
                const onSyncEvt = (event) => {
                    if (!matchesPrompt(event)) return;
                    this.syncFromDom();
                    this.syncPropsFromDom();
                };
                const onLockEvt = (event) => {
                    if (!matchesPrompt(event)) return;
                    const detail = event?.detail || {};
                    this.isLockedByConfirm = Boolean(detail.locked);
                    if (detail.message !== undefined && detail.message !== '') {
                        this.lockMessage = String(detail.message);
                    } else if (!this.lockMessage) {
                        this.lockMessage = i18n.locked_banner || 'Confirmation required before continuing.';
                    }
                    this.lockTargetId = detail.targetId ? String(detail.targetId) : '';
                    if (this.isLockedByConfirm) {
                        this.closeMentions();
                    }
                };
                const onOutsideClick = (event) => {
                    if (this.mentionOpen && this.$el && !this.$el.contains(event.target)) {
                        this.closeMentions();
                    }
                };

                [this.$el, window].filter(Boolean).forEach((target) => {
                    target.addEventListener('vibe:prompt-reset', onResetEvt);
                    target.addEventListener('vibe:prompt-sync', onSyncEvt);
                    target.addEventListener('vibe:prompt-lock', onLockEvt);
                    this._cleanupFns.push(() => {
                        target.removeEventListener('vibe:prompt-reset', onResetEvt);
                        target.removeEventListener('vibe:prompt-sync', onSyncEvt);
                        target.removeEventListener('vibe:prompt-lock', onLockEvt);
                    });
                });
                document.addEventListener('click', onOutsideClick);
                this._cleanupFns.push(() => document.removeEventListener('click', onOutsideClick));

                if (window.Livewire && typeof window.Livewire.hook === 'function') {
                    const offMorph = window.Livewire.hook('morphed', ({ el }) => {
                        if (!this.$el || (el && !el.contains(this.$el) && el !== this.$el && !this.$el.contains(el))) return;
                        this.$nextTick(() => {
                            this.syncFromDom();
                            this.syncPropsFromDom();
                            this.syncMentionPayload();
                        });
                    });
                    if (typeof offMorph === 'function') {
                        this._cleanupFns.push(offMorph);
                    }
                }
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
            if (this._mentionTimer) {
                clearTimeout(this._mentionTimer);
                this._mentionTimer = null;
            }
            this.revokeAllUrls();
            this._cleanupFns.forEach((fn) => {
                try { fn(); } catch {}
            });
            this._cleanupFns = [];
        },

        syncPropsFromDom() {
            if (!this.$el) return;
            const readBool = (attr, current) => {
                if (!this.$el.hasAttribute(attr)) return current;
                const val = this.$el.getAttribute(attr);
                return val === '1' || val === 'true';
            };
            this.isLoading = readBool('vibe:prompt:loading', this.isLoading);
            this.hasContext = readBool('vibe:prompt:has-context', this.hasContext);
            this.canSubmitWhenEmpty = readBool('vibe:prompt:can-submit-empty', this.canSubmitWhenEmpty);
            this.isDisabled = readBool('vibe:prompt:disabled', this.isDisabled);
            this.isLockedByConfirm = readBool('vibe:prompt:locked', this.isLockedByConfirm);
            if (this.$el.hasAttribute('vibe:prompt:lock-message')) {
                const msg = this.$el.getAttribute('vibe:prompt:lock-message');
                if (msg) this.lockMessage = msg;
            }
            this.isReadonly = readBool('vibe:prompt:readonly', this.isReadonly);
            if (this.$el.hasAttribute('vibe:prompt:loading-mode')) {
                const mode = this.$el.getAttribute('vibe:prompt:loading-mode');
                this.loadingMode = mode === 'spinner' ? 'spinner' : 'stop';
            }
            if (this.mentionsEnabled) {
                this.mentionLoading = readBool('vibe:prompt:mention-loading', this.mentionLoading);
            }
        },

        syncMentionPayload() {
            const payloadEl = this.$refs?.mentionPayload;
            if (!payloadEl) return;
            try {
                const parsed = JSON.parse(payloadEl.textContent || '{}');
                if (Array.isArray(parsed.items)) {
                    this.mentionItems = parsed.items;
                    if (this.mentionActiveIndex >= this.filteredMentionItems.length) {
                        this.mentionActiveIndex = 0;
                    }
                }
                if (Array.isArray(parsed.selected) && this.mentionControlledSelected) {
                    this.selectedMentions = parsed.selected;
                }
            } catch {}
        },

        syncFromDom() {
            const el = this.$refs?.textarea;
            if (!el) return;
            this.value = el.value || '';
            this.count = this.value.length;
            if (this.supportsFieldSizing && this.value === '') {
                el.style.fieldSizing = 'fixed';
                el.style.height = '';
                void el.offsetHeight;
                el.style.fieldSizing = 'content';
            }
            this.resize();
        },

        resize() {
            const el = this.$refs.textarea;
            if (!el) return;
            if (this.supportsFieldSizing) {
                if ((el.value || '') === '') {
                    el.style.height = '';
                }
                return;
            }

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
            if (this.mentionsEnabled) {
                this.detectMention();
            }
        },

        openPicker() {
            if (this.isEffectivelyDisabled || this.isReadonly) return;
            this.$refs.fileInput?.click();
        },

        jumpToBlockingConfirm() {
            const scope = this.$el?.closest('.vibe-chat') || document;
            let target = null;
            if (this.lockTargetId) {
                const escaped = typeof CSS !== 'undefined' && typeof CSS.escape === 'function'
                    ? CSS.escape(this.lockTargetId)
                    : this.lockTargetId.replace(/([^a-zA-Z0-9_-])/g, '\\$1');
                target = scope.querySelector(`#${escaped}`) || document.getElementById(this.lockTargetId);
            }
            if (!target) {
                target = scope.querySelector('[vibe\\:confirm][vibe\\:confirm\\:blocking="1"]:not([vibe\\:confirm\\:status="approved"]):not([vibe\\:confirm\\:status="rejected"]):not([vibe\\:confirm\\:status="answered"]):not([vibe\\:confirm\\:status="skipped"]):not([vibe\\:confirm\\:status="expired"])');
            }
            if (!target) return;
            const reduced = typeof window !== 'undefined'
                && typeof window.matchMedia === 'function'
                && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (typeof target.scrollIntoView === 'function') {
                target.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'center' });
            }
            const focusable = target.querySelector('button:not([disabled]), input:not([disabled]), textarea:not([disabled]), summary');
            if (focusable && typeof focusable.focus === 'function') {
                focusable.focus({ preventScroll: true });
            } else {
                if (!target.hasAttribute('tabindex')) target.setAttribute('tabindex', '-1');
                target.focus?.({ preventScroll: true });
            }
        },

        handleFileChange(event) {
            if (this._syncing) return;
            this.addFiles(event.target.files);
        },

        syncDragging() {
            this.isDragging =
                Boolean(this.allowDrop) &&
                !this.isEffectivelyDisabled &&
                !this.isReadonly &&
                (this._composerDragging || this._pageDragging);
        },

        handleDragEnter() {
            if (!this.allowDrop || this.isEffectivelyDisabled || this.isReadonly) return;
            this.dragDepth += 1;
            this._composerDragging = true;
            this.syncDragging();
        },

        handleDragOver() {
            if (!this.allowDrop || this.isEffectivelyDisabled || this.isReadonly) return;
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
            if (!this.allowDrop || this.isEffectivelyDisabled || this.isReadonly) return;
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
            if (!this.allowPaste || this.isEffectivelyDisabled || this.isReadonly) return;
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

        resetTextOnly() {
            this.value = '';
            this.count = 0;
            this.closeMentions();
            if (this.$refs.textarea) {
                this.$refs.textarea.value = '';
                this.$nextTick(() => this.syncFromDom());
            }
        },

        resetAll() {
            this.resetTextOnly();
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

        detectMention() {
            if (!this.mentionsEnabled || this.isEffectivelyDisabled || this.isReadonly) return;
            const el = this.$refs?.textarea;
            if (!el) return;

            const cursor = typeof el.selectionStart === 'number' ? el.selectionStart : (el.value || '').length;
            const beforeCursor = (el.value || '').slice(0, cursor);

            let bestIndex = -1;
            let bestTrigger = '';

            for (const trig of this.mentionTriggers) {
                if (!trig) continue;
                let searchFrom = beforeCursor.length;
                while (searchFrom >= 0) {
                    const idx = beforeCursor.lastIndexOf(trig, searchFrom);
                    if (idx === -1) break;
                    const charBefore = idx === 0 ? '' : beforeCursor[idx - 1];
                    const validBoundary = idx === 0 || /[\s(\[{]/.test(charBefore);
                    if (validBoundary && idx > bestIndex) {
                        const segment = beforeCursor.slice(idx + trig.length);
                        if (!segment.includes('\n') && !/\s{2,}$/.test(segment) && segment.length <= 40) {
                            bestIndex = idx;
                            bestTrigger = trig;
                        }
                        break;
                    }
                    searchFrom = idx - 1;
                }
            }

            if (bestIndex === -1) {
                this._dismissedKey = null;
                this.closeMentions();
                return;
            }

            const query = beforeCursor.slice(bestIndex + bestTrigger.length);
            if (query.length < this.mentionMinChars) {
                this._dismissedKey = null;
                this.closeMentions();
                return;
            }

            const tokenKey = `${bestIndex}:${bestTrigger}:${query}`;
            if (this._dismissedKey === tokenKey) {
                return;
            }
            this._dismissedKey = null;

            if (this.mentionOpen && this.mentionTrigger === bestTrigger && this.mentionQuery === query && this.mentionStart === bestIndex) {
                return;
            }

            this.mentionTrigger = bestTrigger;
            this.mentionQuery = query;
            this.mentionStart = bestIndex;
            this.mentionParent = null;
            this.mentionActiveIndex = 0;
            this.mentionOpen = true;

            const searchKey = `${bestTrigger}:${query}`;
            if (this._lastSearchedKey === searchKey) return;
            this._lastSearchedKey = searchKey;

            if (this._mentionTimer) clearTimeout(this._mentionTimer);
            const emitSearch = () => {
                this.$el?.dispatchEvent(new CustomEvent('vibe:prompt-mention-search', {
                    bubbles: true,
                    detail: {
                        id: this.promptId,
                        trigger: bestTrigger,
                        query,
                    },
                }));
            };
            if (this.mentionDebounce === 0) {
                emitSearch();
            } else {
                this._mentionTimer = setTimeout(emitSearch, this.mentionDebounce);
            }
        },

        closeMentions() {
            const wasOpen = this.mentionOpen;
            this.mentionOpen = false;
            this.mentionParent = null;
            this.mentionActiveIndex = 0;
            this._lastSearchedKey = null;
            if (this._mentionTimer) {
                clearTimeout(this._mentionTimer);
                this._mentionTimer = null;
            }
            if (wasOpen) {
                this.$el?.dispatchEvent(new CustomEvent('vibe:prompt-mention-close', {
                    bubbles: true,
                    detail: { id: this.promptId },
                }));
            }
        },

        openMentionChildren(item) {
            if (!item || !Array.isArray(item.children) || item.children.length === 0) return;
            this.mentionParent = item;
            this.mentionActiveIndex = 0;
            this.$nextTick(() => this.scrollActiveMentionIntoView());
        },

        closeMentionChildren() {
            this.mentionParent = null;
            this.mentionActiveIndex = 0;
            this.$nextTick(() => this.scrollActiveMentionIntoView());
        },

        scrollActiveMentionIntoView() {
            const list = this.$refs?.mentionList;
            if (!list) return;
            const active = list.querySelector('[aria-selected="true"]');
            if (active && typeof active.scrollIntoView === 'function') {
                active.scrollIntoView({ block: 'nearest' });
            }
        },

        selectMention(item) {
            if (!item) return;
            const el = this.$refs?.textarea;
            const trigger = this.mentionTrigger || '@';
            const parent = this.mentionParent;
            const query = this.mentionQuery;
            const label = String(item.label ?? item.name ?? item.id ?? '');

            if (el && this.mentionStart >= 0) {
                const raw = el.value || '';
                const cursor = typeof el.selectionStart === 'number' ? el.selectionStart : raw.length;
                const before = raw.slice(0, this.mentionStart);
                const after = raw.slice(cursor);

                let insertion = '';
                if (this.mentionInsertMode === 'inline') {
                    insertion = `${trigger}${label} `;
                }
                const nextBefore = this.mentionInsertMode === 'chip' && before.endsWith(' ') && after.startsWith(' ')
                    ? before.slice(0, -1)
                    : before;
                const nextValue = `${nextBefore}${insertion}${after}`;
                const nextCaret = nextBefore.length + insertion.length;

                el.value = nextValue;
                this.value = nextValue;
                this.count = nextValue.length;
                try {
                    el.setSelectionRange(nextCaret, nextCaret);
                } catch {}
                el.dispatchEvent(new Event('input', { bubbles: true }));
                this.resize();
            }

            const entry = {
                ...item,
                trigger,
                parentId: parent?.id ?? null,
                parentLabel: parent ? (parent.label ?? parent.name ?? null) : null,
            };

            if (this.mentionInsertMode === 'chip' && !this.mentionControlledSelected) {
                const key = `${trigger}:${entry.id ?? label}`;
                const exists = this.selectedMentions.some(
                    (m) => `${m.trigger ?? '@'}:${m.id ?? m.label ?? m.name}` === key,
                );
                if (!exists) {
                    this.selectedMentions = [...this.selectedMentions, entry];
                }
            }

            this.closeMentions();
            this.$nextTick(() => this.$refs?.textarea?.focus());

            this.$el?.dispatchEvent(new CustomEvent('vibe:prompt-mention-select', {
                bubbles: true,
                detail: {
                    id: this.promptId,
                    trigger,
                    item: entry,
                    parent,
                    query,
                },
            }));
        },

        removeMention(index) {
            if (this.isEffectivelyDisabled || this.isReadonly) return;
            const item = this.selectedMentions[index];
            if (!item) return;

            if (!this.mentionControlledSelected) {
                const next = [...this.selectedMentions];
                next.splice(index, 1);
                this.selectedMentions = next;
            }

            this.$el?.dispatchEvent(new CustomEvent('vibe:prompt-mention-remove', {
                bubbles: true,
                detail: {
                    id: this.promptId,
                    item,
                    index,
                },
            }));
        },

        applySuggestion(suggestion) {
            if (this.isEffectivelyDisabled || this.isReadonly) return;
            const promptText = typeof suggestion === 'string'
                ? suggestion
                : String(suggestion?.prompt ?? suggestion?.label ?? '');
            const label = typeof suggestion === 'string'
                ? suggestion
                : String(suggestion?.label ?? suggestion?.prompt ?? '');

            const el = this.$refs?.textarea;
            if (el) {
                el.value = promptText;
                this.value = promptText;
                this.count = promptText.length;
                el.dispatchEvent(new Event('input', { bubbles: true }));
                this.resize();
                el.focus();
            } else {
                this.value = promptText;
                this.count = promptText.length;
            }

            this.$el?.dispatchEvent(new CustomEvent('vibe:prompt-suggestion', {
                bubbles: true,
                detail: {
                    id: this.promptId,
                    label,
                    prompt: promptText,
                    item: suggestion,
                },
            }));

            const shouldSubmit = typeof suggestion === 'object' && suggestion !== null && suggestion.submit !== undefined
                ? Boolean(suggestion.submit)
                : this.suggestionAutoSubmit;
            if (shouldSubmit && this.canSubmit) {
                this.$nextTick(() => this.dispatchSubmit(true));
            }
        },

        handleKeydown(event) {
            if (this.isEffectivelyDisabled || this.isReadonly) return;

            if (this.mentionsEnabled && this.mentionOpen) {
                const items = this.filteredMentionItems;
                if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    event.stopPropagation?.();
                    if (items.length > 0) {
                        this.mentionActiveIndex = (this.mentionActiveIndex + 1) % items.length;
                        this.$nextTick(() => this.scrollActiveMentionIntoView());
                    }
                    return;
                }
                if (event.key === 'ArrowUp') {
                    event.preventDefault();
                    event.stopPropagation?.();
                    if (items.length > 0) {
                        this.mentionActiveIndex = (this.mentionActiveIndex - 1 + items.length) % items.length;
                        this.$nextTick(() => this.scrollActiveMentionIntoView());
                    }
                    return;
                }
                if (event.key === 'ArrowRight' && items.length > 0) {
                    const current = items[this.mentionActiveIndex];
                    if (current && Array.isArray(current.children) && current.children.length > 0) {
                        event.preventDefault();
                        event.stopPropagation?.();
                        this.openMentionChildren(current);
                        return;
                    }
                }
                if (event.key === 'ArrowLeft' && this.mentionParent) {
                    event.preventDefault();
                    event.stopPropagation?.();
                    this.closeMentionChildren();
                    return;
                }
                if (event.key === 'Escape') {
                    event.preventDefault();
                    event.stopPropagation?.();
                    this._dismissedKey = `${this.mentionStart}:${this.mentionTrigger}:${this.mentionQuery}`;
                    this.closeMentions();
                    return;
                }
                if ((event.key === 'Enter' || event.key === 'Tab') && !event.shiftKey) {
                    event.preventDefault();
                    event.stopPropagation?.();
                    if (items.length > 0) {
                        this.selectMention(items[this.mentionActiveIndex] || items[0]);
                    } else {
                        this.closeMentions();
                    }
                    return;
                }
            }

            if (!this.enterToSubmit) return;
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
            if (this.isEffectivelyDisabled) {
                event.preventDefault();
                return;
            }

            if (this.isLoading) {
                event.preventDefault();
                if (this.loadingMode === 'stop') {
                    this.$el?.dispatchEvent(new CustomEvent('vibe:prompt-stop', {
                        bubbles: true,
                        detail: { value: this.value, files: this.files.map((item) => item.file), mentions: this.selectedMentions },
                    }));
                }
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
                id: this.promptId,
                value: this.value,
                files: this.files.map((item) => item.file),
                mentions: this.selectedMentions,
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

function registerVibePromptTextarea() {
    if (typeof window !== 'undefined' && window.Alpine && typeof window.Alpine.data === 'function') {
        window.Alpine.data('vibePromptTextarea', vibePromptTextarea);
    }
}

if (typeof window !== 'undefined') {
    window.vibePromptTextarea = vibePromptTextarea;
    registerVibePromptTextarea();
    document.addEventListener('alpine:init', registerVibePromptTextarea);
    document.addEventListener('livewire:init', registerVibePromptTextarea);
    window.dispatchEvent(new CustomEvent('vibe-prompt-ready'));
}

export default vibePromptTextarea;
