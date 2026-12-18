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
        observer: null,
        resizeObserver: null,
        _floatingObserver: null,
        _userNearBottom: true,
        _cleanupHandlers: [],

        init() {
            const rootEl = this.$el;
            const list = this.$refs?.log || rootEl;
            if (!list) return;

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
                    const optLayer = this.$refs?.optimistic;

                    mutations.forEach((m) => {
                        m.addedNodes.forEach((node) => {
                            if (!(node instanceof Element)) return;
                            addedAny = true;
                            if (this.resizeObserver) this.resizeObserver.observe(node);

                            const isOpt = node === optLayer
                                || (optLayer && optLayer.contains(node))
                                || node.hasAttribute('vibe:chat:optimistic');
                            if (!isOpt) {
                                hasServerAddition = true;
                            }
                            if (node.classList.contains('vibe-chat-row-end') || node.querySelector?.('.vibe-chat-row-end')) {
                                hasOutgoingAddition = true;
                            }
                        });
                    });

                    if (hasServerAddition) {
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
                }
            }
        },

        destroy() {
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
                bubble.className = 'vibe-chat-bubble relative min-w-0 leading-relaxed px-3.5 py-2.5 text-sm bg-primary text-primary-foreground shadow-2xs vibe-chat-bubble-tail';
                const textEl = document.createElement('div');
                textEl.className = 'vibe-chat-text whitespace-pre-wrap';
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
                bubble.className = 'vibe-chat-bubble px-3.5 py-3 inline-flex items-center gap-1.5 bg-secondary text-secondary-foreground border border-border/50 vibe-chat-bubble-tail';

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

if (typeof window !== 'undefined') {
    window.vibeChat = vibeChat;
    if (window.Alpine && typeof window.Alpine.data === 'function') {
        window.Alpine.data('vibeChat', vibeChat);
    }
    window.dispatchEvent(new CustomEvent('vibe-chat-ready'));
}

export default vibeChat;
