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
    const autoScroll = Boolean(config.autoScroll);
    const i18n = config.i18n && typeof config.i18n === 'object' ? config.i18n : getDefaultChatI18n();

    return {
        observer: null,
        _userNearBottom: true,

        init() {
            const list = this.$refs?.log || this.$el;
            if (!list) return;

            const onScroll = () => {
                const distance = list.scrollHeight - list.scrollTop - list.clientHeight;
                this._userNearBottom = distance <= 120;
            };
            list.addEventListener('scroll', onScroll, { passive: true });
            this._cleanupScroll = () => list.removeEventListener('scroll', onScroll);

            if (autoScroll && typeof MutationObserver !== 'undefined') {
                this.scrollToBottom(true);
                this.observer = new MutationObserver((mutations) => {
                    let hasOutgoingAddition = false;
                    let addedAny = false;
                    mutations.forEach((m) => {
                        if (m.addedNodes.length > 0) {
                            addedAny = true;
                            m.addedNodes.forEach((node) => {
                                if (node instanceof Element && (node.classList.contains('vibe-chat-row-end') || node.querySelector?.('.vibe-chat-row-end'))) {
                                    hasOutgoingAddition = true;
                                }
                            });
                        }
                    });
                    if (addedAny && (this._userNearBottom || hasOutgoingAddition)) {
                        this.scrollToBottom(false);
                    }
                });
                this.observer.observe(list, { childList: true, subtree: false });
            }
        },

        destroy() {
            if (this.observer) {
                this.observer.disconnect();
                this.observer = null;
            }
            if (typeof this._cleanupScroll === 'function') {
                this._cleanupScroll();
            }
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
