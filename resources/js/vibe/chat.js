/**
 * Vibe UI - Chat & Chat Bubble Engine (<vibe:chat> & <vibe:chat.bubble>)
 * Smart bottom auto-scroll (skipping jumps if user scrolled up > 120px),
 * lightbox gallery handoff for image attachments, and reaction/retry events.
 */

function prefersReducedMotion() {
    return typeof window !== 'undefined'
        && typeof window.matchMedia === 'function'
        && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

export function getDefaultChatI18n() {
    if (typeof window !== 'undefined' && window.VibeChatI18n && typeof window.VibeChatI18n === 'object') {
        return window.VibeChatI18n;
    }
    return {
        copied_toast: 'Message copied to clipboard.',
    };
}

export function vibeChat(config = {}) {
    const chatId = config.id || '';
    const autoScroll = Boolean(config.autoScroll);
    const i18n = config.i18n && typeof config.i18n === 'object' ? config.i18n : getDefaultChatI18n();

    return {
        ready: false,
        _readyRaf1: null,
        _readyRaf2: null,
        observer: null,
        resizeObserver: null,
        _floatingObserver: null,
        _userNearBottom: true,
        _blockingConfirmations: null,
        _cleanupHandlers: [],

        init() {
            const rootEl = this.$el;
            const list = this.$refs?.log || rootEl;
            if (!list) return;
            this._blockingConfirmations = new Map();

            const syncBlockingLock = () => {
                if (!rootEl) return;
                const firstEntry = this._blockingConfirmations?.entries?.().next?.()?.value || null;
                const locked = Boolean(this._blockingConfirmations && this._blockingConfirmations.size > 0);
                const targetId = firstEntry ? firstEntry[0] : '';
                const message = firstEntry ? firstEntry[1] : '';
                const promptEl = rootEl.querySelector('[vibe\\:textarea\\:prompt]');
                if (promptEl) {
                    promptEl.dispatchEvent(new CustomEvent('vibe:prompt-lock', {
                        bubbles: false,
                        detail: { locked, targetId, message },
                    }));
                }
            };
            this._syncBlockingLock = syncBlockingLock;

            const syncFloatingInsets = () => {
                if (!rootEl) return;
                const directChildren = Array.from(rootEl.children || []);
                const floatHdr = directChildren.find((el) => el.classList?.contains('vibe-chat-header-floating'));
                const floatFtr = directChildren.find(
                    (el) => el.classList?.contains('vibe-chat-footer-floating') || el.classList?.contains('vibe-chat-composer-floating'),
                );
                if (floatHdr) {
                    const topH = floatHdr.offsetHeight || 60;
                    rootEl.style.setProperty('--vibe-chat-floating-top', `${Math.ceil(topH + 24)}px`);
                } else {
                    rootEl.style.removeProperty('--vibe-chat-floating-top');
                }
                if (floatFtr) {
                    const botH = floatFtr.offsetHeight || 156;
                    rootEl.style.setProperty('--vibe-chat-floating-bottom', `${Math.ceil(botH + 12)}px`);
                } else {
                    rootEl.style.removeProperty('--vibe-chat-floating-bottom');
                }
            };
            syncFloatingInsets();

            const onScroll = () => {
                const distance = list.scrollHeight - list.scrollTop - list.clientHeight;
                this._userNearBottom = distance <= 120;
            };
            list.addEventListener('scroll', onScroll, { passive: true });
            this._cleanupHandlers.push(() => list.removeEventListener('scroll', onScroll));

            const onMediaLoad = (event) => {
                const tag = event?.target?.tagName;
                if ((tag === 'IMG' || tag === 'VIDEO') && autoScroll && this._userNearBottom) {
                    this.scrollToBottom(false);
                }
            };
            list.addEventListener('load', onMediaLoad, true);
            this._cleanupHandlers.push(() => list.removeEventListener('load', onMediaLoad, true));

            const onDetailsToggle = () => {
                if (autoScroll && this._userNearBottom) {
                    this.scrollToBottom(false);
                }
            };
            list.addEventListener('toggle', onDetailsToggle, true);
            this._cleanupHandlers.push(() => list.removeEventListener('toggle', onDetailsToggle, true));

            if (typeof ResizeObserver !== 'undefined') {
                this.resizeObserver = new ResizeObserver(() => {
                    syncFloatingInsets();
                    if (autoScroll && this._userNearBottom) {
                        this.scrollToBottom(true);
                    }
                });
                this.resizeObserver.observe(list);
                Array.from(list.children).forEach((child) => {
                    if (child instanceof Element) this.resizeObserver.observe(child);
                });
                if (rootEl) {
                    Array.from(rootEl.children).forEach((child) => {
                        if (
                            child instanceof Element
                            && (child.classList.contains('vibe-chat-header')
                                || child.classList.contains('vibe-chat-footer')
                                || child.classList.contains('vibe-chat-composer'))
                        ) {
                            this.resizeObserver.observe(child);
                        }
                    });
                }
            }

            if (typeof MutationObserver !== 'undefined' && rootEl) {
                this._floatingObserver = new MutationObserver(() => syncFloatingInsets());
                Array.from(rootEl.children).forEach((child) => {
                    if (
                        child instanceof Element
                        && (child.classList.contains('vibe-chat-header')
                            || child.classList.contains('vibe-chat-footer')
                            || child.classList.contains('vibe-chat-composer'))
                    ) {
                        this._floatingObserver.observe(child, { attributes: true, attributeFilter: ['class'] });
                    }
                });
            }

            if (autoScroll && typeof MutationObserver !== 'undefined') {
                this.scrollToBottom(true);
                this.observer = new MutationObserver((mutations) => {
                    let hasOutgoingAddition = false;
                    let hasServerAddition = false;
                    let addedAny = false;
                    const serverAddedNodes = [];
                    const optLayer = this.$refs?.optimistic;

                    mutations.forEach((m) => {
                        m.removedNodes.forEach((node) => {
                            if (!(node instanceof Element) || !this._blockingConfirmations?.size) return;
                            const confirms = node.hasAttribute('vibe:confirm')
                                ? [node]
                                : Array.from(node.querySelectorAll?.('[vibe\\:confirm]') || []);
                            let changed = false;
                            confirms.forEach((el) => {
                                const cid = el.getAttribute('vibe:confirm');
                                if (cid && this._blockingConfirmations.delete(cid)) {
                                    changed = true;
                                }
                            });
                            if (changed) syncBlockingLock();
                        });
                        m.addedNodes.forEach((node) => {
                            if (!(node instanceof Element)) return;
                            addedAny = true;
                            if (this.resizeObserver) this.resizeObserver.observe(node);

                            const isOpt = node === optLayer
                                || (optLayer && optLayer.contains(node))
                                || node.hasAttribute('vibe:chat:optimistic');
                            if (!isOpt) {
                                hasServerAddition = true;
                                serverAddedNodes.push(node);
                            }
                            if (node.classList.contains('vibe-chat-row-end') || node.querySelector?.('.vibe-chat-row-end')) {
                                hasOutgoingAddition = true;
                            }
                        });
                    });

                    if (hasServerAddition) {
                        const optimisticTexts = optLayer
                            ? Array.from(optLayer.querySelectorAll('[vibe\\:chat\\:optimistic] .vibe-chat-text'))
                                  .map((el) => (el.textContent || '').trim())
                                  .filter(Boolean)
                            : [];
                        if (optimisticTexts.length > 0) {
                            const remaining = [...optimisticTexts];
                            serverAddedNodes.forEach((node) => {
                                const outgoingRows = node.classList.contains('vibe-chat-row-end')
                                    ? [node]
                                    : Array.from(node.querySelectorAll?.('.vibe-chat-row-end') || []);
                                outgoingRows.forEach((row) => {
                                    const txt = (row.querySelector('.vibe-chat-text')?.textContent || '').trim();
                                    const matchIdx = txt ? remaining.indexOf(txt) : -1;
                                    if (matchIdx !== -1) {
                                        row.classList.add('vibe-chat-no-enter');
                                        remaining.splice(matchIdx, 1);
                                    }
                                });
                            });
                        }
                        this.clearOptimisticMessages();
                    }
                    if (addedAny && (this._userNearBottom || hasOutgoingAddition)) {
                        this.scrollToBottom(false);
                    }
                });
                this.observer.observe(list, { childList: true, subtree: false });
            }

            if (typeof window !== 'undefined') {
                const matchesTarget = (event) => !event?.detail?.id || event.detail.id === chatId;
                const onScrollReq = (event) => {
                    if (!matchesTarget(event)) return;
                    if (event.detail?.force !== false) this._userNearBottom = true;
                    this.scrollToBottom(Boolean(event.detail?.instant));
                };
                const onOptimistic = (event) => {
                    if (matchesTarget(event)) this.addOptimisticMessage(event.detail || {});
                };
                const onOptimisticClear = (event) => {
                    if (matchesTarget(event)) this.clearOptimisticMessages();
                };

                [this.$el, window].filter(Boolean).forEach((target) => {
                    target.addEventListener('vibe:chat-scroll', onScrollReq);
                    target.addEventListener('vibe:chat-optimistic', onOptimistic);
                    target.addEventListener('vibe:chat-optimistic-clear', onOptimisticClear);
                    this._cleanupHandlers.push(() => {
                        target.removeEventListener('vibe:chat-scroll', onScrollReq);
                        target.removeEventListener('vibe:chat-optimistic', onOptimistic);
                        target.removeEventListener('vibe:chat-optimistic-clear', onOptimisticClear);
                    });
                });

                if (this.$el) {
                    const onReplyClick = (event) => {
                        const targetId = event?.detail?.targetId;
                        if (!targetId) return;
                        const escaped = typeof CSS !== 'undefined' && typeof CSS.escape === 'function'
                            ? CSS.escape(String(targetId))
                            : String(targetId).replace(/([^a-zA-Z0-9_-])/g, '\\$1');
                        const row = this.$el.querySelector(`#${escaped}`) || document.getElementById(String(targetId));
                        if (!row) return;
                        const behavior = prefersReducedMotion() ? 'auto' : 'smooth';
                        if (typeof row.scrollIntoView === 'function') {
                            row.scrollIntoView({ behavior, block: 'center' });
                        }
                        const highlightEl = row.querySelector('.vibe-chat-bubble') || row;
                        highlightEl.classList.add('vibe-chat-reply-highlight');
                        setTimeout(() => {
                            highlightEl.classList.remove('vibe-chat-reply-highlight');
                        }, 1400);
                    };
                    this.$el.addEventListener('vibe:chat-reply-click', onReplyClick);
                    this._cleanupHandlers.push(() => this.$el?.removeEventListener('vibe:chat-reply-click', onReplyClick));

                    const onBlockingChange = (event) => {
                        const cid = event?.detail?.id;
                        if (!cid || !this._blockingConfirmations) return;
                        if (event.detail.blocking) {
                            this._blockingConfirmations.set(String(cid), String(event.detail.message || ''));
                        } else {
                            this._blockingConfirmations.delete(String(cid));
                        }
                        syncBlockingLock();
                    };
                    this.$el.addEventListener('vibe:chat-blocking-change', onBlockingChange);
                    this._cleanupHandlers.push(() => this.$el?.removeEventListener('vibe:chat-blocking-change', onBlockingChange));

                    const onConfirmResize = () => {
                        if (autoScroll && this._userNearBottom) {
                            this.scrollToBottom(false);
                        }
                    };
                    this.$el.addEventListener('vibe:chat-confirm-resize', onConfirmResize);
                    this._cleanupHandlers.push(() => this.$el?.removeEventListener('vibe:chat-confirm-resize', onConfirmResize));
                }
            }

            if (typeof requestAnimationFrame === 'function') {
                this._readyRaf1 = requestAnimationFrame(() => {
                    this._readyRaf2 = requestAnimationFrame(() => {
                        this.ready = true;
                    });
                });
            } else {
                this.ready = true;
            }
        },

        destroy() {
            if (typeof cancelAnimationFrame === 'function') {
                if (this._readyRaf1) cancelAnimationFrame(this._readyRaf1);
                if (this._readyRaf2) cancelAnimationFrame(this._readyRaf2);
            }
            this._readyRaf1 = null;
            this._readyRaf2 = null;
            if (this.observer) {
                this.observer.disconnect();
                this.observer = null;
            }
            if (this.resizeObserver) {
                this.resizeObserver.disconnect();
                this.resizeObserver = null;
            }
            if (this._floatingObserver) {
                this._floatingObserver.disconnect();
                this._floatingObserver = null;
            }
            this._cleanupHandlers.forEach((fn) => {
                try { fn(); } catch {}
            });
            this._cleanupHandlers = [];
        },

        scrollToBottom(instant = false) {
            const list = this.$refs?.log || this.$el;
            if (!list) return;
            const behavior = instant || prefersReducedMotion() ? 'auto' : 'smooth';
            requestAnimationFrame(() => {
                if (typeof list.scrollTo === 'function') {
                    list.scrollTo({ top: list.scrollHeight, behavior });
                } else {
                    list.scrollTop = list.scrollHeight;
                }
            });
        },

        addOptimisticMessage(payload = {}) {
            const container = this.$refs?.optimistic || this.$refs?.log || this.$el;
            if (!container || typeof document === 'undefined') return null;

            const rawText = payload?.text !== undefined && payload?.text !== null ? String(payload.text).trim() : '';
            const showTyping = Boolean(payload?.showTyping);
            if (!rawText && !showTyping) return null;

            if (rawText) {
                const row = document.createElement('div');
                row.className = 'vibe-chat-row vibe-chat-row-end flex items-start gap-2.5 w-full';
                row.setAttribute('vibe:chat:optimistic', 'true');

                const col = document.createElement('div');
                col.className = 'vibe-chat-col flex flex-col gap-1 min-w-0 max-w-[85%] sm:max-w-[75%]';

                if (payload?.name) {
                    const meta = document.createElement('div');
                    meta.className = 'vibe-chat-meta flex items-center gap-1.5 px-1 text-xs';
                    const author = document.createElement('span');
                    author.className = 'font-semibold text-foreground';
                    author.textContent = String(payload.name);
                    meta.appendChild(author);
                    col.appendChild(meta);
                }

                const bubble = document.createElement('div');
                bubble.className = 'vibe-chat-bubble relative min-w-0 leading-relaxed px-3.5 py-2.5 text-sm rounded-2xl rounded-tr-xs bg-primary text-primary-foreground shadow-2xs vibe-chat-bubble-tail';
                const textEl = document.createElement('div');
                textEl.className = 'vibe-chat-text wrap-anywhere whitespace-pre-wrap';
                textEl.textContent = rawText;
                bubble.appendChild(textEl);
                col.appendChild(bubble);

                if (payload?.showStatus !== false) {
                    const statusRow = document.createElement('div');
                    statusRow.className = 'vibe-chat-status w-full flex items-center justify-end gap-1.5 px-1 text-[11px] text-muted-foreground';
                    const statusLabel = document.createElement('span');
                    statusLabel.textContent = i18n?.status?.sending || 'Sending...';
                    statusRow.appendChild(statusLabel);
                    col.appendChild(statusRow);
                }

                row.appendChild(col);
                container.appendChild(row);
            }

            if (showTyping) {
                const typingRow = document.createElement('div');
                typingRow.className = 'vibe-chat-row vibe-chat-row-start vibe-chat-typing flex items-start gap-2.5 w-full';
                typingRow.setAttribute('role', 'status');
                typingRow.setAttribute('vibe:chat:optimistic', 'true');
                typingRow.setAttribute('aria-label', String(payload?.typingLabel || i18n?.typing || 'Typing...'));

                const col = document.createElement('div');
                col.className = 'vibe-chat-col flex flex-col gap-1 min-w-0';
                const bubble = document.createElement('div');
                bubble.className = 'vibe-chat-bubble px-3.5 py-3 inline-flex items-center gap-1.5 rounded-2xl rounded-tl-xs bg-secondary text-secondary-foreground border border-border/50 vibe-chat-bubble-tail';

                for (let i = 0; i < 3; i++) {
                    const dot = document.createElement('span');
                    dot.className = 'vibe-chat-typing-dot size-1.5 rounded-full bg-current opacity-60';
                    dot.setAttribute('aria-hidden', 'true');
                    bubble.appendChild(dot);
                }
                if (payload?.typingLabel) {
                    const labelEl = document.createElement('span');
                    labelEl.className = 'ml-1.5 text-xs text-muted-foreground';
                    labelEl.textContent = String(payload.typingLabel);
                    bubble.appendChild(labelEl);
                }
                col.appendChild(bubble);
                typingRow.appendChild(col);
                container.appendChild(typingRow);
            }

            this._userNearBottom = true;
            this.scrollToBottom(false);
            return container;
        },

        clearOptimisticMessages() {
            const optLayer = this.$refs?.optimistic;
            if (optLayer) {
                optLayer.replaceChildren();
            }
            const list = this.$refs?.log || this.$el;
            list?.querySelectorAll?.('[vibe\\:chat\\:optimistic]')?.forEach((node) => node.remove());
        },

        openAttachmentLightbox(items = [], index = 0) {
            const store = (window.Alpine && window.Alpine.store)
                ? window.Alpine.store('vibeImageLightbox')
                : window.VibeImageLightbox;
            if (!store || !Array.isArray(items) || items.length === 0) return;

            const normalized = items.map((item) => ({
                src: item.src || item.url || '',
                alt: item.alt || item.name || '',
                caption: item.name ? (item.size ? `${item.name} (${item.size})` : item.name) : '',
            })).filter((item) => item.src);

            if (normalized.length === 0) return;
            if (normalized.length === 1 && typeof store.openStandalone === 'function') {
                store.openStandalone(normalized[0]);
            } else if (typeof store.openWithItems === 'function') {
                store.openWithItems(normalized, index);
            }
        },

        toggleReaction(bubbleEl, emoji, active) {
            const el = bubbleEl || this.$el;
            if (!el) return;
            el.dispatchEvent(new CustomEvent('vibe:chat-reaction', {
                bubbles: true,
                detail: { emoji, active: !active },
            }));
        },

        retryMessage(bubbleEl, id = null) {
            const el = bubbleEl || this.$el;
            if (!el) return;
            el.dispatchEvent(new CustomEvent('vibe:chat-retry', {
                bubbles: true,
                detail: { id },
            }));
        },

        editMessage(bubbleEl, id = null, text = '') {
            const el = bubbleEl || this.$el;
            if (!el) return;
            el.dispatchEvent(new CustomEvent('vibe:chat-edit', {
                bubbles: true,
                detail: { id, text: String(text || '') },
            }));
        },

        deleteMessage(bubbleEl, id = null, text = '') {
            const el = bubbleEl || this.$el;
            if (!el) return;
            el.dispatchEvent(new CustomEvent('vibe:chat-delete', {
                bubbles: true,
                detail: { id, text: String(text || '') },
            }));
        },

        triggerAction(bubbleEl, action, detail = {}) {
            const el = bubbleEl || this.$el;
            if (!el) return;
            el.dispatchEvent(new CustomEvent('vibe:chat-action', {
                bubbles: true,
                detail: { action, ...detail },
            }));
        },

        async copyMessage(text) {
            if (!text || typeof navigator === 'undefined' || !navigator.clipboard) return;
            try {
                await navigator.clipboard.writeText(String(text));
                const el = this.$el;
                if (el) {
                    el.dispatchEvent(new CustomEvent('vibe:chat-copy', {
                        bubbles: true,
                        detail: { text: String(text) },
                    }));
                }
                if (window.$vibe?.toast?.success) {
                    window.$vibe.toast.success(i18n.copied_toast || 'Message copied to clipboard.');
                }
            } catch {}
        },
    };
}

const TERMINAL_CONFIRM_STATUSES = ['approved', 'answered', 'rejected', 'skipped', 'expired'];

function parseExpiresAtMs(expiresAt, ttl) {
    if (expiresAt !== undefined && expiresAt !== null && expiresAt !== '') {
        if (typeof expiresAt === 'number' && Number.isFinite(expiresAt)) {
            return expiresAt < 1e12 ? expiresAt * 1000 : expiresAt;
        }
        const raw = String(expiresAt).trim();
        if (/^\d+$/.test(raw)) {
            const num = Number(raw);
            return num < 1e12 ? num * 1000 : num;
        }
        const parsed = Date.parse(raw);
        if (!Number.isNaN(parsed)) {
            return parsed;
        }
    }
    if (ttl !== undefined && ttl !== null && ttl !== '') {
        const secs = Number(ttl);
        if (Number.isFinite(secs) && secs > 0) {
            return Date.now() + secs * 1000;
        }
    }
    return null;
}

function deepCloneJson(value, fallback) {
    if (value === undefined || value === null) return fallback;
    try {
        return JSON.parse(JSON.stringify(value));
    } catch {
        return fallback;
    }
}

function formatHHMM(date = new Date()) {
    const h = String(date.getHours()).padStart(2, '0');
    const m = String(date.getMinutes()).padStart(2, '0');
    return `${h}:${m}`;
}

export function vibeChatConfirm(config = {}) {
    const confirmI18n = config.i18n && typeof config.i18n === 'object'
        ? config.i18n
        : (getDefaultChatI18n()?.confirm || {});

    const initialParams = config.params && typeof config.params === 'object' ? deepCloneJson(config.params, {}) : {};
    const initialHasNested = Object.values(initialParams).some((v) => v !== null && typeof v === 'object');
    const initialMultiple = Boolean(config.multiple);
    let initialSelected = initialMultiple ? [] : '';
    if (initialMultiple) {
        initialSelected = Array.isArray(config.selected)
            ? config.selected.map(String)
            : (config.selected !== undefined && config.selected !== null && config.selected !== '' ? [String(config.selected)] : []);
    } else if (config.selected !== undefined && config.selected !== null) {
        initialSelected = Array.isArray(config.selected) ? String(config.selected[0] ?? '') : String(config.selected);
    }

    const expiresAtMs = parseExpiresAtMs(config.expiresAt, config.ttl);

    return {
        id: config.id || '',
        type: ['action', 'code', 'question', 'summary'].includes(config.type) ? config.type : 'action',
        tool: config.tool || null,
        risk: ['info', 'warning', 'destructive'].includes(config.risk) ? config.risk : 'info',
        status: config.status || 'pending',
        activeDecision: null,
        errorMessage: config.errorMessage || '',
        resolvedBy: config.resolvedBy || '',
        resolvedAt: config.resolvedAt || '',
        resolvedSummary: config.resolvedSummary || '',
        autoResolve: Boolean(config.autoResolve),
        blocking: Boolean(config.blocking),
        blockingMessage: config.blockingMessage || confirmI18n.blocking_notice || 'Please respond to the pending confirmation before sending a new message.',
        escapeToReject: Boolean(config.escapeToReject),
        i18n: confirmI18n,

        paramsView: config.paramsView === 'json' ? 'json' : 'table',
        originalParams: deepCloneJson(initialParams, {}),
        editableParams: Boolean(config.editableParams),
        isEditingParams: false,
        editedParams: deepCloneJson(initialParams, {}),
        hasNestedParams: initialHasNested,
        editedJson: JSON.stringify(initialParams, null, 2),
        paramsError: '',
        edited: false,

        remember: false,
        code: typeof config.code === 'string' ? config.code : '',
        language: config.language || null,

        multiple: initialMultiple,
        options: Array.isArray(config.options) ? config.options : [],
        selected: initialSelected,
        otherSelected: false,
        otherText: '',

        summaryCount: Number(config.summaryCount || 0),
        totalText: config.totalText || null,

        expiresAtMs,
        remainingSeconds: expiresAtMs !== null ? Math.max(0, Math.ceil((expiresAtMs - Date.now()) / 1000)) : null,
        _timer: null,
        _warnedSoon: false,
        _observers: [],
        _cleanupHandlers: [],
        announcement: '',

        get isTerminal() {
            return TERMINAL_CONFIRM_STATUSES.includes(this.status);
        },

        get isSubmitting() {
            return this.status === 'submitting';
        },

        get isLocked() {
            return this.isTerminal || this.isSubmitting;
        },

        get canSubmitQuestion() {
            if (this.type !== 'question') return true;
            const hasOption = this.multiple
                ? Array.isArray(this.selected) && this.selected.length > 0
                : String(this.selected || '').trim() !== '';
            const hasOther = this.otherSelected && String(this.otherText || '').trim().length > 0;
            return hasOption || hasOther;
        },

        get formattedRemaining() {
            if (this.remainingSeconds === null) return '';
            const secs = Math.max(0, Number(this.remainingSeconds));
            const mins = Math.floor(secs / 60);
            const rem = secs % 60;
            return `${String(mins).padStart(2, '0')}:${String(rem).padStart(2, '0')}`;
        },

        get isExpiringSoon() {
            return this.remainingSeconds !== null && this.remainingSeconds > 0 && this.remainingSeconds <= 30;
        },

        get resolvedBadgeVariant() {
            switch (this.status) {
                case 'approved':
                case 'answered':
                    return 'success';
                case 'rejected':
                    return 'destructive';
                case 'expired':
                    return 'warning';
                default:
                    return 'secondary';
            }
        },

        get resolvedStatusLabel() {
            return this.i18n?.status?.[this.status] || (this.status ? this.status.charAt(0).toUpperCase() + this.status.slice(1) : '');
        },

        get displayResolvedSummary() {
            if (this.resolvedSummary) return this.resolvedSummary;
            if (this.status === 'answered') {
                return this.formatQuestionAnswer();
            }
            if (this.remember && this.status === 'approved') {
                return this.i18n?.resolved_session || 'Allowed for session';
            }
            return '';
        },

        init() {
            this.syncPropsFromDom();

            if (typeof MutationObserver !== 'undefined' && this.$el) {
                const observer = new MutationObserver(() => this.syncPropsFromDom());
                observer.observe(this.$el, {
                    attributes: true,
                    attributeFilter: [
                        'vibe:confirm:status',
                        'vibe:confirm:error',
                        'vibe:confirm:resolved-by',
                        'vibe:confirm:resolved-at',
                        'vibe:confirm:resolved-summary',
                        'vibe:confirm:blocking',
                    ],
                });
                this._observers.push(observer);
            }

            if (typeof window !== 'undefined') {
                const onUpdate = (event) => {
                    const d = event?.detail;
                    if (!d || (d.id && d.id !== this.id)) return;
                    if (d.status) this.status = String(d.status);
                    if (d.errorMessage !== undefined) this.errorMessage = String(d.errorMessage || '');
                    if (d.resolvedBy !== undefined) this.resolvedBy = String(d.resolvedBy || '');
                    if (d.resolvedAt !== undefined) this.resolvedAt = String(d.resolvedAt || '');
                    if (d.resolvedSummary !== undefined) this.resolvedSummary = String(d.resolvedSummary || '');
                    if (this.isTerminal) {
                        this.stopTimer();
                        this.isEditingParams = false;
                        this.announceStatus(this.status);
                    }
                    this.notifyBlocking();
                };

                [this.$el, window].filter(Boolean).forEach((target) => {
                    target.addEventListener('vibe:chat-confirm-update', onUpdate);
                    this._cleanupHandlers.push(() => target.removeEventListener('vibe:chat-confirm-update', onUpdate));
                });

                if (window.Livewire && typeof window.Livewire.hook === 'function') {
                    const offMorph = window.Livewire.hook('morphed', ({ el }) => {
                        if (!this.$el || (el && !el.contains(this.$el) && el !== this.$el && !this.$el.contains(el))) return;
                        this.$nextTick(() => this.syncPropsFromDom());
                    });
                    if (typeof offMorph === 'function') {
                        this._cleanupHandlers.push(offMorph);
                    }
                }
            }

            if (this.expiresAtMs !== null && !this.isTerminal) {
                this.tickExpiry();
                if (!this.isTerminal) {
                    this._timer = setInterval(() => this.tickExpiry(), 1000);
                }
            }

            if (this.blocking && !this.isTerminal) {
                this.$nextTick(() => this.notifyBlocking());
            }

            if (typeof this.$cleanup === 'function') {
                this.$cleanup(() => this.destroy());
            }
        },

        destroy() {
            this.stopTimer();
            this._observers.forEach((o) => {
                try { o.disconnect(); } catch {}
            });
            this._observers = [];
            this._cleanupHandlers.forEach((fn) => {
                try { fn(); } catch {}
            });
            this._cleanupHandlers = [];
            if (this.blocking && this.$el) {
                this.$el.dispatchEvent(new CustomEvent('vibe:chat-blocking-change', {
                    bubbles: true,
                    detail: { id: this.id, blocking: false, message: '' },
                }));
            }
        },

        stopTimer() {
            if (this._timer) {
                clearInterval(this._timer);
                this._timer = null;
            }
        },

        syncPropsFromDom() {
            const el = this.$el;
            if (!el) return;
            const prevStatus = this.status;
            const prevBlocking = this.blocking;

            if (el.hasAttribute('vibe:confirm:status')) {
                const nextStatus = el.getAttribute('vibe:confirm:status');
                if (nextStatus) this.status = nextStatus;
            }
            if (el.hasAttribute('vibe:confirm:error')) {
                this.errorMessage = el.getAttribute('vibe:confirm:error') || '';
            }
            if (el.hasAttribute('vibe:confirm:resolved-by')) {
                this.resolvedBy = el.getAttribute('vibe:confirm:resolved-by') || '';
            }
            if (el.hasAttribute('vibe:confirm:resolved-at')) {
                this.resolvedAt = el.getAttribute('vibe:confirm:resolved-at') || '';
            }
            if (el.hasAttribute('vibe:confirm:resolved-summary')) {
                this.resolvedSummary = el.getAttribute('vibe:confirm:resolved-summary') || '';
            }
            if (el.hasAttribute('vibe:confirm:blocking')) {
                const val = el.getAttribute('vibe:confirm:blocking');
                this.blocking = val === '1' || val === 'true';
            }

            if (this.isTerminal) {
                this.stopTimer();
                this.isEditingParams = false;
            }

            if (prevStatus !== this.status || prevBlocking !== this.blocking) {
                if (prevStatus !== this.status) this.announceStatus(this.status);
                this.notifyBlocking();
            }
        },

        notifyBlocking() {
            if (!this.$el) return;
            this.$el.dispatchEvent(new CustomEvent('vibe:chat-blocking-change', {
                bubbles: true,
                detail: {
                    id: this.id,
                    blocking: Boolean(this.blocking && !this.isTerminal),
                    message: this.blockingMessage,
                },
            }));
        },

        notifyResize() {
            if (!this.$el) return;
            this.$nextTick(() => {
                this.$el?.dispatchEvent(new CustomEvent('vibe:chat-confirm-resize', {
                    bubbles: true,
                    detail: { id: this.id },
                }));
            });
        },

        announceStatus(statusKey) {
            const label = this.i18n?.status?.[statusKey] || statusKey;
            this.announcement = '';
            setTimeout(() => {
                this.announcement = label;
            }, 25);
        },

        tickExpiry() {
            if (this.expiresAtMs === null || this.isTerminal) {
                this.stopTimer();
                return;
            }
            const rem = Math.max(0, Math.ceil((this.expiresAtMs - Date.now()) / 1000));
            this.remainingSeconds = rem;
            if (rem > 0 && rem <= 30 && !this._warnedSoon) {
                this._warnedSoon = true;
                this.announcement = '';
                setTimeout(() => {
                    this.announcement = this.i18n?.expiring_soon || 'Confirmation expiring soon';
                }, 25);
            }
            if (rem <= 0) {
                this.stopTimer();
                this.status = 'expired';
                this.isEditingParams = false;
                this.announceStatus('expired');
                this.notifyBlocking();
                this.$el?.dispatchEvent(new CustomEvent('vibe:chat-confirm-expired', {
                    bubbles: true,
                    detail: {
                        id: this.id,
                        type: this.type,
                        tool: this.tool || null,
                    },
                }));
            }
        },

        setParamsView(view) {
            if (view === 'json' && this.isEditingParams) {
                this.editedJson = JSON.stringify(this.editedParams, null, 2);
            } else if (view === 'table' && this.isEditingParams && !this.hasNestedParams) {
                try {
                    const parsed = JSON.parse(this.editedJson || '{}');
                    if (parsed && typeof parsed === 'object' && !Array.isArray(parsed)) {
                        this.editedParams = parsed;
                        this.paramsError = '';
                    }
                } catch {}
            }
            this.paramsView = view;
            this.notifyResize();
        },

        toggleEditParams() {
            if (this.isLocked || !this.editableParams) return;
            if (this.isEditingParams) {
                if (this.paramsView === 'json' || this.hasNestedParams) {
                    try {
                        const parsed = JSON.parse(this.editedJson || '{}');
                        this.editedParams = parsed;
                        this.paramsError = '';
                    } catch {
                        this.paramsError = this.i18n?.invalid_json || 'Invalid JSON syntax.';
                        return;
                    }
                }
                this.isEditingParams = false;
            } else {
                this.paramsError = '';
                this.editedJson = JSON.stringify(this.editedParams, null, 2);
                this.isEditingParams = true;
            }
            this.notifyResize();
        },

        updateParamValue(key, rawValue, valueType = 'string') {
            let nextVal = rawValue;
            if (valueType === 'number') {
                const n = Number(rawValue);
                nextVal = rawValue === '' || Number.isNaN(n) ? rawValue : n;
            } else if (valueType === 'boolean') {
                nextVal = Boolean(rawValue);
            }
            this.editedParams = { ...this.editedParams, [key]: nextVal };
            this.editedJson = JSON.stringify(this.editedParams, null, 2);
            this.edited = true;
        },

        updateJsonParams(rawJson) {
            this.editedJson = rawJson;
            this.edited = true;
            try {
                const parsed = JSON.parse(rawJson || '{}');
                this.editedParams = parsed;
                this.paramsError = '';
            } catch {
                this.paramsError = this.i18n?.invalid_json || 'Invalid JSON syntax.';
            }
        },

        toggleChipOption(value) {
            if (this.isLocked) return;
            const strVal = String(value);
            if (this.multiple) {
                const list = Array.isArray(this.selected) ? [...this.selected] : [];
                const idx = list.indexOf(strVal);
                if (idx >= 0) {
                    list.splice(idx, 1);
                } else {
                    list.push(strVal);
                }
                this.selected = list;
            } else {
                this.selected = strVal;
                this.otherSelected = false;
            }
        },

        isOptionSelected(value) {
            const strVal = String(value);
            return this.multiple
                ? Array.isArray(this.selected) && this.selected.includes(strVal)
                : String(this.selected || '') === strVal;
        },

        formatQuestionAnswer() {
            const parts = [];
            const lookupLabel = (val) => {
                const found = this.options.find((o) => String(o.value) === String(val));
                return found ? String(found.label ?? found.value) : String(val);
            };
            if (this.multiple && Array.isArray(this.selected)) {
                this.selected.forEach((v) => parts.push(lookupLabel(v)));
            } else if (!this.multiple && this.selected) {
                parts.push(lookupLabel(this.selected));
            }
            if (this.otherSelected && String(this.otherText || '').trim() !== '') {
                parts.push(String(this.otherText).trim());
            }
            return parts.join(', ');
        },

        buildPayload() {
            if (this.type === 'action') {
                if (this.isEditingParams && (this.paramsView === 'json' || this.hasNestedParams)) {
                    try {
                        const parsed = JSON.parse(this.editedJson || '{}');
                        this.editedParams = parsed;
                        this.paramsError = '';
                        return deepCloneJson(parsed, {});
                    } catch {
                        this.paramsError = this.i18n?.invalid_json || 'Invalid JSON syntax.';
                        return null;
                    }
                }
                return deepCloneJson(this.edited ? this.editedParams : this.originalParams, {});
            }
            if (this.type === 'code') {
                return {
                    language: this.language || null,
                    code: this.code,
                };
            }
            if (this.type === 'question') {
                return {
                    selected: this.multiple ? [...(this.selected || [])] : (this.selected || null),
                    other: this.otherSelected ? String(this.otherText || '').trim() : '',
                    answer: this.formatQuestionAnswer(),
                };
            }
            return {
                summaryCount: this.summaryCount,
                total: this.totalText,
            };
        },

        submitDecision(decision) {
            if (this.isTerminal || this.status === 'submitting') return;
            if (this.type === 'question' && decision === 'answered' && !this.canSubmitQuestion) return;

            const payload = this.buildPayload();
            if (payload === null && this.type === 'action') return;

            this.activeDecision = decision;
            this.errorMessage = '';
            this.isEditingParams = false;

            if (this.autoResolve) {
                this.status = decision;
                if (!this.resolvedAt) this.resolvedAt = formatHHMM();
                if (decision === 'answered' && !this.resolvedSummary) {
                    this.resolvedSummary = this.formatQuestionAnswer();
                } else if (decision === 'approved' && this.remember && !this.resolvedSummary) {
                    this.resolvedSummary = this.i18n?.resolved_session || 'Allowed for session';
                }
                this.stopTimer();
                this.announceStatus(decision);
                this.notifyBlocking();
            } else {
                this.status = 'submitting';
            }

            this.$el?.dispatchEvent(new CustomEvent('vibe:chat-confirm', {
                bubbles: true,
                detail: {
                    id: this.id,
                    type: this.type,
                    tool: this.tool || null,
                    decision,
                    payload,
                    remember: Boolean(this.remember),
                    edited: Boolean(this.edited),
                },
            }));
        },

        handleKeydown(event) {
            if (event.key !== 'Escape') return;
            if (this.isEditingParams) {
                event.preventDefault();
                event.stopPropagation();
                this.isEditingParams = false;
                this.paramsError = '';
                this.notifyResize();
                return;
            }
            if (this.escapeToReject && !this.isLocked) {
                event.preventDefault();
                event.stopPropagation();
                this.submitDecision('rejected');
            }
        },
    };
}

if (typeof window !== 'undefined') {
    window.vibeChat = vibeChat;
    window.vibeChatConfirm = vibeChatConfirm;
    if (window.Alpine && typeof window.Alpine.data === 'function') {
        window.Alpine.data('vibeChat', vibeChat);
        window.Alpine.data('vibeChatConfirm', vibeChatConfirm);
    }
    window.dispatchEvent(new CustomEvent('vibe-chat-ready'));
}

export { vibeChatConfirm as confirm };
export default vibeChat;
