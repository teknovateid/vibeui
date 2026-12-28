/**
 * Vibe UI - Popover Component
 * Floating interactive panel with 8-direction viewport-aware positioning,
 * auto-aligned directional arrow, hover-intent delays, Top Layer escape,
 * single-active coordination, and Livewire navigation cleanup.
 */
import { extractEventTarget } from './core.js';

const VIEWPORT_PADDING = 8;
const ARROW_EDGE_PADDING = 14;
const HOVER_OPEN_DELAY = 120;
const HOVER_CLOSE_DELAY = 180;
const SYNTHETIC_CLICK_GUARD = 150;

const registry = new Map();
let activeInstance = null;
let listenersBound = false;
let supportsDisplayTransitionCache;

function canTransitionDisplay() {
    if (supportsDisplayTransitionCache !== undefined) return supportsDisplayTransitionCache;
    if (typeof window === 'undefined' || !window.CSS?.supports?.('transition-behavior', 'allow-discrete') || !document.body) {
        return false;
    }
    const probe = document.createElement('div');
    probe.style.cssText = 'transition: display 1s allow-discrete !important; display: block;';
    document.body.appendChild(probe);
    getComputedStyle(probe).display;
    probe.style.display = 'none';
    supportsDisplayTransitionCache = getComputedStyle(probe).display === 'block';
    probe.remove();
    return supportsDisplayTransitionCache;
}

function supportsTopLayerExit() {
    return typeof window !== 'undefined'
        && Boolean(window.CSS?.supports?.('overlay', 'auto'))
        && canTransitionDisplay();
}

function supportsNativePopover() {
    return typeof HTMLElement !== 'undefined' && Object.hasOwn(HTMLElement.prototype, 'popover');
}

function clamp(value, min, max) {
    return Math.max(min, Math.min(value, Math.max(min, max)));
}

function parsePlacement(position) {
    const pos = String(position || 'bottom');
    if (pos === 'top' || pos === 'top-start' || pos === 'top-end') {
        return { side: 'top', align: pos.includes('start') ? 'start' : pos.includes('end') ? 'end' : 'center' };
    }
    if (pos === 'left') return { side: 'left', align: 'center' };
    if (pos === 'right') return { side: 'right', align: 'center' };
    return { side: 'bottom', align: pos.includes('start') ? 'start' : pos.includes('end') ? 'end' : 'center' };
}

function bindGlobalListeners() {
    if (listenersBound || typeof document === 'undefined') return;
    listenersBound = true;

    // Delegated close trigger support: vibe:popover-close or vibe:popover-close="id"
    document.addEventListener('click', (event) => {
        const trigger = event.target?.closest?.('[vibe\\:popover-close]');
        if (!trigger) return;
        const targetId = (trigger.getAttribute('vibe:popover-close') || '').trim();
        if (targetId) {
            const inst = registry.get(targetId);
            if (inst) inst.close(false);
            return;
        }
        const host = trigger.closest('[vibe\\:popover-root], .vibe-popover');
        const id = host?.id;
        if (id && registry.has(id)) {
            registry.get(id).close(false);
        }
    });

    // Clean up open popovers before Livewire SPA swaps
    document.addEventListener('livewire:navigating', () => {
        closeAll(true);
    });
}

function closeAll(immediate = false) {
    registry.forEach((inst) => {
        if (inst.open) {
            inst.close(false, immediate);
        }
    });
    activeInstance = null;
}

function getInstanceHandle(id) {
    const inst = registry.get(id);
    if (!inst) return null;
    return {
        open: () => inst.show(),
        close: () => inst.close(false),
        toggle: () => inst.toggle(),
        on: (eventName, handler) => {
            if (!inst.$el || typeof handler !== 'function') return () => {};
            const domEvent = eventName === 'opened' || eventName === 'closed'
                ? `vibe-popover-${eventName}`
                : eventName;
            const listener = (e) => handler(e.detail || { id });
            inst.$el.addEventListener(domEvent, listener);
            return () => inst.$el?.removeEventListener(domEvent, listener);
        },
    };
}

export function vibePopover(config = {}) {
    return {
        id: null,
        position: 'bottom',
        offset: 8,
        mode: 'click',
        arrow: false,
        closeOutside: true,
        closeOnEscape: true,
        open: false,
        bodyScrollable: false,
        resolvedPlacement: 'bottom',
        _lastTriggerTime: 0,
        _hoverOpenTimer: null,
        _hoverCloseTimer: null,
        _closeToken: 0,
        _isClosing: false,
        _usingNativePopover: false,
        _onScroll: null,
        _onResize: null,
        ...config,

        get triggerEl() {
            return this.$refs.trigger || this.$el?.querySelector('.vibe-popover-trigger') || this.$el;
        },

        get panelEl() {
            return this.$refs.panel || document.getElementById(`${this.id}-panel`);
        },

        get focusTargetEl() {
            const trigger = this.triggerEl;
            if (!trigger) return null;
            return trigger.querySelector('button:not([disabled]), a[href], [tabindex]:not([tabindex="-1"])') || trigger;
        },

        init() {
            bindGlobalListeners();
            if (this.id) {
                registry.set(this.id, this);
            }

            this._onResize = () => {
                if (this.open) this.positionPanel();
            };
            this._onScroll = () => {
                if (this.open) this.positionPanel();
            };

            window.addEventListener('resize', this._onResize, { passive: true });
            window.addEventListener('scroll', this._onScroll, { capture: true, passive: true });

            if (typeof this.$cleanup === 'function') {
                this.$cleanup(() => this.destroy());
            }
        },

        destroy() {
            clearTimeout(this._hoverOpenTimer);
            clearTimeout(this._hoverCloseTimer);
            if (this._onResize) window.removeEventListener('resize', this._onResize);
            if (this._onScroll) window.removeEventListener('scroll', this._onScroll, { capture: true });
            this._hidePanelImmediate();
            if (this.id && registry.get(this.id) === this) {
                registry.delete(this.id);
            }
            if (activeInstance === this) {
                activeInstance = null;
            }
        },

        _emit(name) {
            this.$el?.dispatchEvent(new CustomEvent(`vibe-popover-${name}`, {
                bubbles: true,
                detail: { id: this.id },
            }));
        },

        _clearHoverTimers() {
            clearTimeout(this._hoverOpenTimer);
            clearTimeout(this._hoverCloseTimer);
            this._hoverOpenTimer = null;
            this._hoverCloseTimer = null;
        },

        _closeOtherActive() {
            if (!activeInstance || activeInstance === this) return;
            // Allow nested popovers to stay open inside their parent popover
            const otherPanel = activeInstance.panelEl;
            const otherRoot = activeInstance.$el;
            if ((otherRoot && otherRoot.contains(this.$el)) || (otherPanel && otherPanel.contains(this.$el))) {
                return;
            }
            if (activeInstance.open) {
                activeInstance.close(false);
            }
        },

        show() {
            this._clearHoverTimers();
            this._lastTriggerTime = Date.now();
            this._closeToken += 1;

            const panel = this.panelEl;
            if (!panel) return;

            this._closeOtherActive();

            this._isClosing = false;
            panel.removeAttribute('data-closing');
            panel.hidden = false;

            if (supportsNativePopover() && typeof panel.showPopover === 'function') {
                if (panel.getAttribute('popover') !== 'manual') {
                    panel.setAttribute('popover', 'manual');
                }
                try {
                    if (!panel.matches(':popover-open')) {
                        panel.showPopover();
                    }
                    this._usingNativePopover = true;
                } catch {
                    this._usingNativePopover = false;
                }
            } else {
                this._usingNativePopover = false;
            }

            const alreadyOpen = this.open;
            this.open = true;
            activeInstance = this;

            this.$nextTick(() => {
                if (!this.open) return;
                this.positionPanel();
                panel.setAttribute('data-open', 'true');
                if (!alreadyOpen) {
                    this._emit('opened');
                }
            });
        },

        toggle() {
            if (this.open && !this._isClosing) {
                this.close(false);
            } else {
                this.show();
            }
        },

        _hidePanelImmediate() {
            const panel = this.panelEl;
            if (!panel) return;
            panel.querySelectorAll?.('[popover]:popover-open').forEach((child) => {
                try { child.hidePopover(); } catch {}
            });
            panel.removeAttribute('data-open');
            panel.removeAttribute('data-closing');
            if (this._usingNativePopover && typeof panel.hidePopover === 'function') {
                try {
                    if (panel.matches(':popover-open')) {
                        panel.hidePopover();
                    }
                } catch {
                    // Ignore detached element guards
                }
            }
            panel.hidden = true;
            this._isClosing = false;
        },

        close(restoreFocus = false, immediate = false) {
            this._clearHoverTimers();
            if (!this.open && !this._isClosing) return;

            const panel = this.panelEl;
            const token = ++this._closeToken;
            this.open = false;
            if (activeInstance === this) {
                activeInstance = null;
            }

            const finish = () => {
                if (token !== this._closeToken || this.open) return;
                this._hidePanelImmediate();
                this._emit('closed');
                if (restoreFocus) {
                    this.$nextTick(() => {
                        const target = this.focusTargetEl;
                        if (target && target.isConnected && typeof target.focus === 'function') {
                            target.focus();
                        }
                    });
                }
            };

            if (!panel || immediate || !this._usingNativePopover || !supportsTopLayerExit()) {
                finish();
                return;
            }

            this._isClosing = true;
            panel.removeAttribute('data-open');
            panel.setAttribute('data-closing', '');

            const animations = typeof panel.getAnimations === 'function'
                ? panel.getAnimations({ subtree: true })
                : [];
            if (animations.length === 0) {
                finish();
                return;
            }

            Promise.race([
                Promise.allSettled(animations.map((a) => a.finished)),
                new Promise((resolve) => setTimeout(resolve, 260)),
            ]).then(finish);
        },

        handleTriggerClick(event) {
            if (this.mode === 'hover') {
                if (event?.pointerType === 'touch') {
                    this.toggle();
                }
                return;
            }
            this.toggle();
        },

        handleTriggerKeydown(event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                this.toggle();
            }
        },

        handleMouseEnter() {
            if (this.mode !== 'hover') return;
            clearTimeout(this._hoverCloseTimer);
            this._hoverCloseTimer = null;
            if (this.open && !this._isClosing) return;
            this._hoverOpenTimer = setTimeout(() => this.show(), HOVER_OPEN_DELAY);
        },

        handleMouseLeave() {
            if (this.mode !== 'hover') return;
            clearTimeout(this._hoverOpenTimer);
            this._hoverOpenTimer = null;
            this._hoverCloseTimer = setTimeout(() => this.close(false), HOVER_CLOSE_DELAY);
        },

        handleFocusIn() {
            if (this.mode !== 'hover') return;
            clearTimeout(this._hoverCloseTimer);
            this._hoverCloseTimer = null;
            // Never steal focus on hover/focus open (WCAG 3.2.1)
            if (!this.open || this._isClosing) {
                this.show();
            }
        },

        handleFocusOut(event) {
            if (this.mode !== 'hover' || !this.open) return;
            const next = event?.relatedTarget;
            if (next && (this.$el?.contains(next) || this.panelEl?.contains(next))) return;
            clearTimeout(this._hoverOpenTimer);
            this._hoverCloseTimer = setTimeout(() => this.close(false), HOVER_CLOSE_DELAY);
        },

        handleOutsideClick(event) {
            if (!this.open || !this.closeOutside) return;
            if (Date.now() - this._lastTriggerTime < SYNTHETIC_CLICK_GUARD) return;
            const target = event?.target;
            if (!target) return;
            if (this.$el?.contains(target) || this.panelEl?.contains(target)) return;
            // Keep open when interacting with detached pickers spawned from inside the popover
            if (target.closest?.('.flatpickr-calendar, .vibe-select-dropdown[popover], .vibe-date-time-panel[popover]')) return;
            this.close(false);
        },

        handleEscape(event) {
            if (!this.open || !this.closeOnEscape || event?.defaultPrevented) return;
            event.preventDefault();
            this.close(true);
        },

        handleWindowEvent(event, action) {
            const target = extractEventTarget(event?.detail);
            if (action === 'close' && (target === '*' || !target || target === this.id)) {
                this.close(false);
                return;
            }
            if (target !== this.id) return;
            if (action === 'open') this.show();
            else if (action === 'toggle') this.toggle();
        },

        positionPanel() {
            const trigger = this.triggerEl;
            const panel = this.panelEl;
            if (!trigger || !panel) return;

            const tr = trigger.getBoundingClientRect();
            const vw = window.innerWidth || 1024;
            const vh = window.innerHeight || 768;
            const gap = Number(this.offset) || 0;

            panel.style.position = 'fixed';
            panel.style.inset = 'auto';
            panel.style.margin = '0';
            panel.style.maxWidth = `calc(100vw - ${VIEWPORT_PADDING * 2}px)`;

            const pr = panel.getBoundingClientRect();
            const { side: preferredSide, align } = parsePlacement(this.position);

            const space = {
                top: tr.top - VIEWPORT_PADDING,
                bottom: vh - tr.bottom - VIEWPORT_PADDING,
                left: tr.left - VIEWPORT_PADDING,
                right: vw - tr.right - VIEWPORT_PADDING,
            };

            let side = preferredSide;
            if (side === 'bottom' && space.bottom < pr.height + gap && space.top > space.bottom) side = 'top';
            else if (side === 'top' && space.top < pr.height + gap && space.bottom > space.top) side = 'bottom';
            else if (side === 'right' && space.right < pr.width + gap && space.left > space.right) side = 'left';
            else if (side === 'left' && space.left < pr.width + gap && space.right > space.left) side = 'right';

            let top = 0;
            let left = 0;

            if (side === 'top' || side === 'bottom') {
                top = side === 'top' ? tr.top - gap - pr.height : tr.bottom + gap;
                top = clamp(top, VIEWPORT_PADDING, vh - pr.height - VIEWPORT_PADDING);

                if (align === 'start') left = tr.left;
                else if (align === 'end') left = tr.right - pr.width;
                else left = tr.left + (tr.width - pr.width) / 2;

                left = clamp(left, VIEWPORT_PADDING, vw - pr.width - VIEWPORT_PADDING);
            } else {
                left = side === 'left' ? tr.left - gap - pr.width : tr.right + gap;
                left = clamp(left, VIEWPORT_PADDING, vw - pr.width - VIEWPORT_PADDING);
                top = tr.top + (tr.height - pr.height) / 2;
                top = clamp(top, VIEWPORT_PADDING, vh - pr.height - VIEWPORT_PADDING);
            }

            panel.style.top = `${Math.round(top)}px`;
            panel.style.left = `${Math.round(left)}px`;
            panel.dataset.placement = side;
            this.resolvedPlacement = side;

            const body = this.$refs.body || panel.querySelector('.vibe-popover-content');
            if (body) {
                this.bodyScrollable = body.scrollHeight > Math.round(vh * 0.75) + 1;
            }

            if (this.arrow) {
                const arrowX = clamp((tr.left + tr.width / 2) - left, ARROW_EDGE_PADDING, pr.width - ARROW_EDGE_PADDING);
                const arrowY = clamp((tr.top + tr.height / 2) - top, ARROW_EDGE_PADDING, pr.height - ARROW_EDGE_PADDING);
                panel.style.setProperty('--vibe-popover-arrow-x', `${Math.round(arrowX)}px`);
                panel.style.setProperty('--vibe-popover-arrow-y', `${Math.round(arrowY)}px`);
            }
        },
    };
}

export const VibePopover = {
    get: (id) => getInstanceHandle(id),
    open: (id) => {
        const inst = registry.get(id);
        if (inst) inst.show();
        else window.dispatchEvent(new CustomEvent('open-popover', { detail: id }));
    },
    close: (id = null) => {
        if (!id) {
            activeInstance?.close(false);
            return;
        }
        const inst = registry.get(id);
        if (inst) inst.close(false);
        else window.dispatchEvent(new CustomEvent('close-popover', { detail: id }));
    },
    toggle: (id) => {
        const inst = registry.get(id);
        if (inst) inst.toggle();
        else window.dispatchEvent(new CustomEvent('toggle-popover', { detail: id }));
    },
    closeAll: () => closeAll(true),
};

if (typeof window !== 'undefined') {
    window.vibePopover = vibePopover;
    window.VibePopover = VibePopover;

    document.addEventListener('alpine:init', () => {
        if (window.Alpine && typeof window.Alpine.data === 'function') {
            window.Alpine.data('vibePopover', vibePopover);
        }
    });

    if (window.Alpine && typeof window.Alpine.data === 'function') {
        window.Alpine.data('vibePopover', vibePopover);
    }

    bindGlobalListeners();
}
