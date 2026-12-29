/**
 * Vibe UI - Shared Core Utilities
 * Consolidates storage, event normalization, clipboard, safe DOM/HTML, audio,
 * dialog fallbacks, scroll utilities, and accessible form error syncing.
 */

import {
    DEFAULT_ALERT_SOUNDS,
    DEFAULT_TOAST_SOUNDS,
    SOUND_PRESETS,
    getSoundPresets,
    isAudioUrl,
    playAudioFeedback,
    preloadAudioFeedback,
    registerSound,
    registerSounds,
    resolveAudioFeedback,
    unregisterSound,
} from './sound.js';
import {
    MOTION_EASE,
    MOTION_SPRING,
    VibeMotion,
    animateTableBody,
    countMotionTo,
    destroyVibeMotion,
    getMotionPresets,
    initVibeMotion,
    isReducedMotion,
    onRevealMotion,
    playMotion,
    presetMotion,
    registerMotion,
    scrollMotion,
    sequenceMotion,
    staggerMotion,
    unregisterMotion,
} from './motion.js';

const getPrefix = () => (typeof window !== 'undefined' && window.VIBE_PREFIX) || 'vibe';

export function extractEventTarget(detail) {
    if (Array.isArray(detail)) return detail[0];
    if (detail !== null && typeof detail === 'object') return Object.values(detail)[0];
    return detail;
}

export function evalCallback(cb, args = [], paramNames = ['$vibe', 'data', 'response', '$el']) {
    if (!cb) return;
    if (typeof cb === 'function') {
        return cb(...args);
    }
    if (typeof cb === 'string') {
        const trimmed = cb.trim();
        if (!trimmed) return;
        if (args.length === 0 && (trimmed.startsWith('function') || trimmed.includes('=>'))) {
            // eslint-disable-next-line no-new-func
            const fn = new Function('return (' + trimmed + ')')();
            return typeof fn === 'function' ? fn() : fn;
        }
        const names = paramNames.slice(0, args.length);
        // eslint-disable-next-line no-new-func
        return (new Function(...names, trimmed))(...args);
    }
}

export function parseCallbackExpression(fn) {
    if (typeof fn === 'function') return fn;
    if (typeof fn !== 'string') return null;
    const trimmed = fn.trim();
    if (!trimmed) return null;
    if (trimmed.startsWith('function') || trimmed.startsWith('(') || trimmed.includes('=>')) {
        // eslint-disable-next-line no-new-func
        const parsed = new Function('return (' + trimmed + ')')();
        return typeof parsed === 'function' ? parsed : null;
    }
    if (typeof window !== 'undefined' && /^[a-zA-Z_$][a-zA-Z0-9_$]*(\.[a-zA-Z_$][a-zA-Z0-9_$]*)*$/.test(trimmed)) {
        const parts = trimmed.split('.');
        let parent = window;
        for (let i = 0; i < parts.length - 1; i++) {
            parent = parent?.[parts[i]];
            if (!parent) return null;
        }
        const candidate = parent?.[parts[parts.length - 1]];
        if (typeof candidate === 'function') {
            return candidate.bind(parent);
        }
    }
    return null;
}

export const VibeStorage = {
    getEngine(type = 'local') {
        try {
            return type === 'session' ? window.sessionStorage : window.localStorage;
        } catch {
            return null;
        }
    },

    readArray(key, type = 'local') {
        try {
            const raw = this.getEngine(type)?.getItem(key);
            if (!raw) return [];
            const parsed = JSON.parse(raw);
            return Array.isArray(parsed) ? parsed : [];
        } catch {
            return [];
        }
    },

    writeArray(key, items, type = 'local') {
        try {
            this.getEngine(type)?.setItem(key, JSON.stringify(items));
        } catch {}
    },

    findItem(key, id, type = 'local') {
        return this.readArray(key, type).find((i) => i && i.id === id) || null;
    },

    upsertItem(key, id, buildEntry, type = 'local') {
        const items = this.readArray(key, type);
        const index = items.findIndex((i) => i && i.id === id);
        const current = index >= 0 ? items[index] : {};
        const entry = typeof buildEntry === 'function' ? buildEntry(current) : { ...current, ...buildEntry, id };
        if (index >= 0) {
            items[index] = entry;
        } else {
            items.push(entry);
        }
        this.writeArray(key, items, type);
        return entry;
    },

    removeItem(key, id, type = 'local') {
        if (!id) {
            try {
                this.getEngine(type)?.removeItem(key);
            } catch {}
            return;
        }
        const items = this.readArray(key, type).filter((i) => i && i.id !== id);
        this.writeArray(key, items, type);
    },

    pruneExpired(items, field = 'expired') {
        const now = Date.now();
        return (Array.isArray(items) ? items : []).filter((i) => {
            if (!i) return false;
            const exp = i[field];
            if (!exp) return true;
            const ts = typeof exp === 'number' ? exp : new Date(exp).getTime();
            return ts > now;
        });
    },
};

export {
    MOTION_EASE,
    MOTION_SPRING,
    VibeMotion,
    animateTableBody,
    countMotionTo,
    destroyVibeMotion,
    getMotionPresets,
    initVibeMotion,
    isReducedMotion,
    onRevealMotion,
    playMotion,
    presetMotion,
    registerMotion,
    scrollMotion,
    sequenceMotion,
    staggerMotion,
    unregisterMotion,
};

export {
    DEFAULT_ALERT_SOUNDS,
    DEFAULT_TOAST_SOUNDS,
    SOUND_PRESETS,
    getSoundPresets,
    isAudioUrl,
    playAudioFeedback,
    preloadAudioFeedback,
    registerSound,
    registerSounds,
    resolveAudioFeedback,
    unregisterSound,
};

export function decodeHtml(str) {
    if (!str || typeof str !== 'string' || !str.includes('&')) return str || '';
    const doc = new DOMParser().parseFromString(str, 'text/html');
    return doc.documentElement.textContent || '';
}

const SAFE_HTML_TAGS = new Set([
    'a', 'abbr', 'b', 'blockquote', 'br', 'code', 'dd', 'del', 'div', 'dl', 'dt',
    'em', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'hr', 'i', 'img', 'ins', 'kbd',
    'li', 'mark', 'ol', 'p', 'pre', 'q', 's', 'small', 'span', 'strong', 'sub',
    'sup', 'table', 'tbody', 'td', 'tfoot', 'th', 'thead', 'tr', 'u', 'ul',
    'svg', 'path', 'circle', 'rect', 'line', 'polyline', 'polygon', 'g',
]);

const SAFE_HTML_ATTRS = new Set([
    'class', 'id', 'title', 'alt', 'href', 'src', 'target', 'rel', 'width', 'height',
    'viewbox', 'fill', 'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin',
    'd', 'cx', 'cy', 'r', 'x', 'y', 'rx', 'ry', 'x1', 'y1', 'x2', 'y2', 'points',
    'xmlns', 'aria-hidden', 'aria-label', 'role',
]);

export function sanitizeHtmlFragment(html) {
    const doc = new DOMParser().parseFromString(String(html ?? ''), 'text/html');
    const frag = document.createDocumentFragment();

    const walk = (srcParent, destParent) => {
        for (const node of Array.from(srcParent.childNodes)) {
            if (node.nodeType === Node.TEXT_NODE) {
                destParent.appendChild(document.createTextNode(node.textContent || ''));
                continue;
            }
            if (node.nodeType !== Node.ELEMENT_NODE) continue;

            const tag = node.tagName.toLowerCase();
            if (!SAFE_HTML_TAGS.has(tag)) {
                // Keep plain text children for non-executable wrapper tags, drop script/style/iframe completely
                if (!['script', 'style', 'iframe', 'object', 'embed', 'template'].includes(tag)) {
                    walk(node, destParent);
                }
                continue;
            }

            const clean = tag === 'svg' || destParent.namespaceURI === 'http://www.w3.org/2000/svg'
                ? document.createElementNS('http://www.w3.org/2000/svg', tag)
                : document.createElement(tag);

            for (const attr of Array.from(node.attributes)) {
                const name = attr.name.toLowerCase();
                if (name.startsWith('on') || !SAFE_HTML_ATTRS.has(name)) continue;
                const val = attr.value.replace(/[\u0000-\u0020]+/g, '');
                if ((name === 'href' || name === 'src') && !val.startsWith('#') && !isSafeUrl(val, true, false)) {
                    continue;
                }
                clean.setAttribute(attr.name, attr.value);
            }
            walk(node, clean);
            destParent.appendChild(clean);
        }
    };

    walk(doc.body, frag);
    return frag;
}

export function setSafeHtml(el, html) {
    if (!el) return;
    const content = html !== null && html !== undefined ? String(html) : '';
    if (!content) {
        el.replaceChildren();
        return;
    }
    if ('setHTML' in Element.prototype) {
        el.setHTML(content);
        return;
    }
    el.replaceChildren(sanitizeHtmlFragment(content));
}

export function isSafeUrl(url, allowDataImage = false, allowBlob = false) {
    if (!url || typeof url !== 'string') return false;
    const trimmed = url.trim();
    if (trimmed.startsWith('/') && !trimmed.startsWith('//')) return true;
    if (allowDataImage && /^data:image\/(png|jpeg|jpg|webp|gif|avif);/i.test(trimmed)) return true;
    try {
        const parsed = new URL(trimmed, window.location.origin);
        return parsed.protocol === 'http:' || parsed.protocol === 'https:' || (allowBlob && parsed.protocol === 'blob:');
    } catch {
        return false;
    }
}

export function getScrollContainer(el) {
    const docsScroll = document.getElementById('docs-main-scroll');
    if (docsScroll && (!el || docsScroll.contains(el))) {
        const docsStyle = window.getComputedStyle(docsScroll);
        if (docsStyle.overflowY === 'auto' || docsStyle.overflowY === 'scroll') {
            return docsScroll;
        }
    }
    let parent = el ? el.parentElement : null;
    while (parent && parent !== document.body && parent !== document.documentElement) {
        const style = window.getComputedStyle(parent);
        if (style.overflowY === 'auto' || style.overflowY === 'scroll') return parent;
        parent = parent.parentElement;
    }
    return window;
}

export function getStickyHeaderOffset(scrollContainer, defaultOffset = 40) {
    let stickyHeader = (scrollContainer && scrollContainer !== window)
        ? scrollContainer.querySelector('header.sticky, header.vibe-header-variant-sticky, .has-sticky-header > header')
        : document.querySelector('header.sticky, header.vibe-header-variant-sticky, header.topbar-header');
    if (stickyHeader && (!scrollContainer || scrollContainer === window)) {
        const pos = window.getComputedStyle(stickyHeader).position;
        if (pos !== 'sticky' && pos !== 'fixed') {
            stickyHeader = null;
        }
    }
    return stickyHeader ? ((stickyHeader.offsetHeight || 56) + 24) : defaultOffset;
}

const copyTimers = new WeakMap();
let lastClipboardAnnouncement = '';

function legacyCopyText(text) {
    const previousFocus = document.activeElement;
    const field = Object.assign(document.createElement('textarea'), { value: text });
    field.setAttribute('readonly', '');
    field.style.cssText = 'position:fixed;inset-block-start:0;opacity:0';
    document.body.append(field);
    field.select();
    try {
        return document.execCommand('copy');
    } finally {
        field.remove();
        previousFocus?.focus?.({ preventScroll: true });
    }
}

function resolveCopyPayload(button, target = null) {
    const inlineValue = button?.getAttribute?.('vibe:clipboard:value') ?? button?.getAttribute?.('value');
    if (inlineValue !== undefined && inlineValue !== null && inlineValue !== '') {
        return String(inlineValue);
    }

    if (target) {
        if (target.matches?.('input, textarea, select')) {
            return String(target.value ?? '');
        }
        const targetCopyVal = target.getAttribute?.('vibe:clipboard:value');
        if (targetCopyVal !== undefined && targetCopyVal !== null && targetCopyVal !== '') {
            return String(targetCopyVal);
        }
        return String(target.innerText ?? target.textContent ?? '').trim();
    }

    return '';
}

export async function copyToClipboard(text, options = {}) {
    const {
        button = null,
        statusEl = null,
        copiedText = 'Copied',
        failedText = 'Copy failed',
        duration = 2000,
        toast = false,
        toastSuccess = null,
        toastError = null,
    } = options;

    const value = String(text ?? '');
    if (!value) return false;

    let ok = false;
    try {
        if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(value);
            ok = true;
        } else {
            ok = legacyCopyText(value);
        }
    } catch {
        try {
            ok = legacyCopyText(value);
        } catch {
            ok = false;
        }
    }

    if (button) {
        clearTimeout(copyTimers.get(button));
        button.classList.remove('is-copied', 'is-failed');
        void button.offsetWidth;
        button.classList.add(ok ? 'is-copied' : 'is-failed');
    }

    if (statusEl) {
        let message = ok ? copiedText : failedText;
        if (message === lastClipboardAnnouncement) {
            message += '\u00A0';
        }
        lastClipboardAnnouncement = message;
        statusEl.textContent = '';
        requestAnimationFrame(() => {
            statusEl.textContent = message;
        });
    }

    if (toast && typeof window !== 'undefined' && window.$vibe?.toast) {
        if (ok && typeof window.$vibe.toast.success === 'function') {
            window.$vibe.toast.success(toastSuccess || copiedText);
        } else if (!ok && typeof window.$vibe.toast.error === 'function') {
            window.$vibe.toast.error(toastError || failedText);
        }
    }

    if (button) {
        button.dispatchEvent(new CustomEvent(ok ? 'vibe:clipboard-copied' : 'vibe:clipboard-failed', {
            bubbles: true,
            detail: { value, ok },
        }));
    }

    if (button || statusEl) {
        const keyTarget = button || statusEl;
        clearTimeout(copyTimers.get(keyTarget));
        copyTimers.set(keyTarget, setTimeout(() => {
            button?.classList.remove('is-copied', 'is-failed');
            if (statusEl) statusEl.textContent = '';
        }, duration));
    }

    return ok;
}

export async function triggerClipboardCopy(button, target = null) {
    if (!button || button.disabled) return false;

    const resolvedTarget = target || (button.hasAttribute('commandfor')
        ? document.getElementById(button.getAttribute('commandfor'))
        : null);
    const text = resolveCopyPayload(button, resolvedTarget);
    if (!text) return false;

    const host = button.closest('[vibe\\:clipboard], .vibe-clipboard') || button.parentElement;
    const statusEl = host?.querySelector('[vibe\\:clipboard\\:status], .vibe-clipboard-status')
        || (button.nextElementSibling?.getAttribute('role') === 'status' ? button.nextElementSibling : null);

    const rawDuration = Number(button.getAttribute('vibe:clipboard:duration'));
    const toastAttr = button.getAttribute('vibe:clipboard:toast');
    const hasToast = Boolean(toastAttr && toastAttr !== 'false' && toastAttr !== '0');

    return copyToClipboard(text, {
        button,
        statusEl,
        copiedText: button.getAttribute('vibe:clipboard:copied-text') || 'Copied!',
        failedText: button.getAttribute('vibe:clipboard:failed-text') || 'Copy failed',
        duration: Number.isFinite(rawDuration) && rawDuration > 0 ? rawDuration : 2000,
        toast: hasToast,
        toastSuccess: (hasToast && toastAttr !== 'true' && toastAttr !== '1') ? toastAttr : (button.getAttribute('vibe:clipboard:copied-toast') || null),
        toastError: button.getAttribute('vibe:clipboard:failed-toast') || null,
    });
}

export function initClipboardCommands() {
    if (typeof document === 'undefined' || document._vibeClipboardBound) return;
    document._vibeClipboardBound = true;

    // Use native Invoker Commands when targeting an element, plus click fallback for older engines or inline values
    document.addEventListener('command', (event) => {
        if (typeof event.command === 'string' && event.command.startsWith('--copy')) {
            triggerClipboardCopy(event.source, event.target);
        }
    }, true);

    document.addEventListener('click', (event) => {
        if (event.defaultPrevented) return;
        const button = event.target?.closest?.('button[command^="--copy"]');
        if (!button) return;
        if ('CommandEvent' in window && button.hasAttribute('commandfor')) return;
        triggerClipboardCopy(button);
    });
}

const VIBE_BUTTON_ANIMATION_CLASSES = [
    'animate-vibe-shake',
    'animate-vibe-pop',
    'animate-vibe-bounce',
    'animate-vibe-wobble',
    'animate-vibe-pulse',
];

export function replayButtonAnimation(button) {
    if (!button || button.disabled || button.getAttribute('aria-disabled') === 'true' || button.classList.contains('is-loading')) {
        return false;
    }
    if (typeof window !== 'undefined' && window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches) {
        return false;
    }

    const activeClasses = VIBE_BUTTON_ANIMATION_CLASSES.filter((cls) => button.classList.contains(cls));
    if (activeClasses.length === 0) return false;

    button.classList.remove(...activeClasses);
    void button.offsetWidth;
    button.classList.add(...activeClasses);

    return true;
}

export function initButtonAnimations() {
    if (typeof document === 'undefined' || document._vibeButtonAnimBound) return;
    document._vibeButtonAnimBound = true;

    document.addEventListener('click', (event) => {
        const button = event.target?.closest?.('.vibe-button');
        if (button) {
            replayButtonAnimation(button);
        }
    });
}

export const VibeClipboard = {
    copy: copyToClipboard,
    copyFromTrigger: triggerClipboardCopy,
    resolveTargetValue: resolveCopyPayload,
    init: initClipboardCommands,
};

export function bindDialogLightDismissFallback(dialogEl, onDismiss) {
    if (!dialogEl || ('closedBy' in HTMLDialogElement.prototype)) return;
    if (dialogEl._vibeLightDismissBound) return;
    dialogEl._vibeLightDismissBound = true;

    const isOutside = (e) => {
        const r = dialogEl.getBoundingClientRect();
        return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
    };

    let pressedOutside = false;
    dialogEl.addEventListener('pointerdown', (e) => {
        pressedOutside = isOutside(e);
    });
    dialogEl.addEventListener('pointerup', (e) => {
        if (pressedOutside && isOutside(e)) {
            onDismiss?.();
        }
        pressedOutside = false;
    });
}

export function hasClippingAncestor(el) {
    if (typeof window === 'undefined' || !el) return false;
    let p = el.parentElement || null;
    while (p && p !== document.body && p !== document.documentElement) {
        const cs = window.getComputedStyle(p);
        if (/(auto|scroll|hidden|clip)/.test(`${cs.overflow}${cs.overflowX}${cs.overflowY}`)) {
            return true;
        }
        p = p.parentElement;
    }
    return false;
}

export function resetFloatingPopover(floatingEl) {
    if (!floatingEl || !floatingEl._vibeFixed) return;
    if (typeof floatingEl.matches === 'function') {
        try {
            if (floatingEl.matches(':popover-open') && typeof floatingEl.hidePopover === 'function') {
                floatingEl.hidePopover();
            }
        } catch {}
    }
    floatingEl.removeAttribute('popover');
    floatingEl.style.position = '';
    floatingEl.style.inset = '';
    floatingEl.style.margin = '';
    floatingEl.style.top = '';
    floatingEl.style.left = '';
    floatingEl.style.width = '';
    floatingEl.style.maxWidth = '';
    floatingEl._vibeFixed = false;
}

export function positionFloatingPopover(anchorEl, floatingEl, options = {}) {
    if (typeof window === 'undefined' || !anchorEl || !floatingEl) {
        return { fixed: false, openUp: false };
    }

    const { align = 'start', placement = 'auto', gap = 6, matchAnchorWidth = false } = options;
    if (!hasClippingAncestor(anchorEl)) {
        resetFloatingPopover(floatingEl);
        return { fixed: false, openUp: false };
    }

    const ar = anchorEl.getBoundingClientRect();
    floatingEl.style.position = 'fixed';
    floatingEl.style.inset = 'auto';
    floatingEl.style.margin = '0';
    floatingEl.style.maxWidth = 'calc(100vw - 16px)';
    if (matchAnchorWidth && ar.width > 0) {
        floatingEl.style.width = `${Math.round(ar.width)}px`;
    } else {
        floatingEl.style.width = '';
    }

    if (typeof HTMLElement !== 'undefined' && Object.hasOwn(HTMLElement.prototype, 'popover') && typeof floatingEl.showPopover === 'function') {
        if (floatingEl.getAttribute('popover') !== 'manual') {
            floatingEl.setAttribute('popover', 'manual');
        }
        try {
            if (!floatingEl.matches(':popover-open')) {
                floatingEl.showPopover();
            }
        } catch {}
    }
    floatingEl._vibeFixed = true;

    const mr = floatingEl.getBoundingClientRect();
    const vw = window.innerWidth || 1024;
    const vh = window.innerHeight || 768;
    const spaceBelow = vh - ar.bottom - 8;
    const spaceAbove = ar.top - 8;
    const openUp = placement === 'top'
        ? (spaceAbove >= mr.height || spaceAbove > spaceBelow)
        : placement === 'bottom'
            ? false
            : (spaceBelow < mr.height + gap && spaceAbove > spaceBelow);

    const top = openUp
        ? Math.max(8, ar.top - gap - mr.height)
        : Math.min(Math.max(8, vh - mr.height - 8), ar.bottom + gap);

    let left = align === 'end' ? (ar.right - mr.width) : ar.left;
    if (align !== 'end' && left + mr.width > vw - 8) {
        left = ar.right - mr.width;
    }
    left = Math.max(8, Math.min(left, Math.max(8, vw - mr.width - 8)));

    floatingEl.style.top = `${Math.round(top)}px`;
    floatingEl.style.left = `${Math.round(left)}px`;

    return { fixed: true, openUp };
}

/**
 * Accessible form error synchronization matching :user-invalid with aria-invalid,
 * dynamic aria-describedby linking, and one polite page-level live region.
 */
export function initFormA11y() {
    if (typeof window === 'undefined' || window.__vibeFormA11yInitialized) return;
    window.__vibeFormA11yInitialized = true;

    const supportsUserInvalid = typeof CSS !== 'undefined' && CSS.supports?.('selector(:user-invalid)');
    const flagged = new WeakSet();
    const announced = new WeakSet();
    const serverInvalid = new WeakSet();
    let announcer = null;
    let announceTimer = null;
    let announcedField = null;

    const getAnnouncer = () => {
        if (announcer && announcer.isConnected) return announcer;
        announcer = document.createElement('div');
        announcer.setAttribute('aria-live', 'polite');
        announcer.className = 'sr-only';
        document.body?.appendChild(announcer);
        return announcer;
    };

    const linkError = (el, shown) => {
        const errorId = el.getAttribute?.('vibe:error');
        if (!errorId) return;
        const ids = (el.getAttribute('aria-describedby') || '')
            .split(/\s+/)
            .filter((id) => id && id !== errorId);
        if (shown) ids.push(errorId);
        if (ids.length) el.setAttribute('aria-describedby', ids.join(' '));
        else el.removeAttribute('aria-describedby');
    };

    const announceError = (el) => {
        const errorId = el.getAttribute?.('vibe:error');
        if (!errorId) return;
        const errorEl = document.getElementById(errorId);
        if (!errorEl) return;
        const labelEl = el.labels?.[0];
        const prefix = labelEl ? `${labelEl.textContent.replace(/\s+/g, ' ').trim()}: ` : '';
        const text = errorEl.textContent.replace(/\s+/g, ' ').trim();
        if (!text) return;

        const live = getAnnouncer();
        clearTimeout(announceTimer);
        live.textContent = '';
        announcedField = el;
        announceTimer = setTimeout(() => {
            live.textContent = prefix + text;
        }, 500);
    };

    const syncAria = (el, announce = false) => {
        if (!el || !el.matches?.('input:not([type="hidden"]):not([type="range"]), select, textarea')) return;
        if (serverInvalid.has(el)) return;

        let invalid = false;
        if (supportsUserInvalid) {
            invalid = el.matches(':user-invalid');
        } else if (flagged.has(el) && el.checkValidity) {
            invalid = !el.validity.valid;
        }

        if (invalid) {
            if (announce && !announced.has(el)) {
                announceError(el);
                announced.add(el);
            }
            el.setAttribute('aria-invalid', 'true');
            linkError(el, true);
            flagged.add(el);
        } else if (flagged.has(el) || el.getAttribute('aria-invalid') !== 'true') {
            el.setAttribute('aria-invalid', 'false');
            linkError(el, false);
            flagged.delete(el);
            announced.delete(el);
            if (announcedField === el && announcer) {
                clearTimeout(announceTimer);
                announcer.textContent = '';
            }
        }
    };

    const seedFields = () => {
        document.querySelectorAll('input:not([type="hidden"]):not([type="range"]), select, textarea').forEach((el) => {
            if (el.getAttribute('aria-invalid') === 'true') {
                serverInvalid.add(el);
            } else if (!el.hasAttribute('aria-invalid')) {
                el.setAttribute('aria-invalid', 'false');
            }
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', seedFields, { once: true });
    } else {
        seedFields();
    }
    document.addEventListener('livewire:navigated', seedFields);

    document.addEventListener('blur', (e) => {
        if (!supportsUserInvalid && e.target?.checkValidity) flagged.add(e.target);
        syncAria(e.target, true);
    }, true);

    document.addEventListener('input', (e) => {
        if (e.target && serverInvalid.has(e.target)) {
            serverInvalid.delete(e.target);
        }
        if (e.target?.hasAttribute?.('aria-invalid')) {
            syncAria(e.target, false);
        }
    });

    document.addEventListener('change', (e) => {
        if (!supportsUserInvalid && e.target?.checkValidity) flagged.add(e.target);
        syncAria(e.target, true);
    }, true);

    document.addEventListener('invalid', (e) => {
        announced.add(e.target);
        flagged.add(e.target);
        syncAria(e.target, false);
    }, true);

    document.addEventListener('reset', (e) => {
        setTimeout(() => {
            if (!e.target?.elements) return;
            Array.from(e.target.elements).forEach((el) => {
                flagged.delete(el);
                announced.delete(el);
                serverInvalid.delete(el);
                syncAria(el, false);
            });
        });
    }, true);
}

/**
 * Coordinates check-all / toggle-all controls inside [vibe:choice-group="checkbox|switch"] fieldsets,
 * synchronizing mixed indeterminate state for checkboxes and native input/change events for Livewire & Alpine.
 */
export function initChoiceGroups() {
    if (
        typeof window === 'undefined'
        || typeof document === 'undefined'
        || typeof document.addEventListener !== 'function'
        || window.__vibeChoiceGroupsInitialized
    ) {
        return;
    }
    window.__vibeChoiceGroupsInitialized = true;

    const GROUP_ATTR = 'vibe:choice-group';
    const GROUP_SELECTOR = '[vibe\\:choice-group]';
    const ALL_SELECTOR = '[vibe\\:group\\:all="true"], [data-vibe-group-all="true"]';
    const syncingGroups = new WeakSet();

    const isInputDisabled = (el) => {
        try {
            return Boolean(el?.disabled || el?.matches?.(':disabled'));
        } catch {
            return Boolean(el?.disabled || el?.closest?.('fieldset[disabled]'));
        }
    };

    const getGroupParts = (groupEl) => {
        const mode = groupEl.getAttribute(GROUP_ATTR) === 'switch' ? 'switch' : 'checkbox';
        const itemSelector = mode === 'switch'
            ? 'input[type="checkbox"][role="switch"], input[type="checkbox"][switch]'
            : 'input[type="checkbox"]:not([role="switch"]):not([switch])';

        const scoped = Array.from(groupEl.querySelectorAll(itemSelector))
            .filter((el) => el.closest(GROUP_SELECTOR) === groupEl);

        const masters = [];
        const children = [];

        scoped.forEach((el) => {
            if (el.matches(ALL_SELECTOR)) {
                masters.push(el);
            } else {
                children.push(el);
            }
        });

        return { mode, masters, children };
    };

    const computeAndSyncGroup = (groupEl, emitEvent = false) => {
        if (!groupEl || typeof groupEl.querySelectorAll !== 'function') return;
        const { mode, masters, children } = getGroupParts(groupEl);
        const enabledChildren = children.filter((el) => !isInputDisabled(el));
        const total = enabledChildren.length;
        const checkedCount = enabledChildren.filter((el) => el.checked).length;
        const allChecked = total > 0 && checkedCount === total;
        const isMixed = total > 0 && checkedCount > 0 && checkedCount < total;

        const state = allChecked ? 'all' : (isMixed ? 'mixed' : 'none');
        groupEl.setAttribute('vibe:choice-group:selected-count', String(checkedCount));
        groupEl.setAttribute('vibe:choice-group:total-count', String(total));
        groupEl.setAttribute('vibe:choice-group:state', state);
        groupEl.classList.toggle('is-all', allChecked);
        groupEl.classList.toggle('is-mixed', isMixed);

        masters.forEach((master) => {
            master.checked = allChecked;
            // role="switch" is strictly binary (on/off); mixed indeterminate styling belongs to checkboxes only.
            master.indeterminate = mode === 'checkbox' ? isMixed : false;
        });

        if (emitEvent) {
            groupEl.dispatchEvent(new CustomEvent('vibe:group-change', {
                bubbles: true,
                detail: {
                    mode,
                    checked: allChecked,
                    indeterminate: mode === 'checkbox' ? isMixed : false,
                    selectedValues: children.filter((el) => el.checked && el.value !== undefined).map((el) => el.value),
                    selectedCount: checkedCount,
                    totalCount: total,
                },
            }));
        }
    };

    const applyCheckAll = (groupEl, targetMaster, nextChecked) => {
        if (!groupEl || syncingGroups.has(groupEl)) return;
        syncingGroups.add(groupEl);
        try {
            const { children } = getGroupParts(groupEl);
            const enabledChildren = children.filter((el) => !isInputDisabled(el));

            if (targetMaster) {
                targetMaster.indeterminate = false;
            }

            enabledChildren.forEach((child) => {
                if (child.checked !== nextChecked) {
                    child.checked = nextChecked;
                    child.dispatchEvent(new Event('input', { bubbles: true }));
                    child.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });

            computeAndSyncGroup(groupEl, true);
        } finally {
            syncingGroups.delete(groupEl);
        }
    };

    const syncAllGroups = (root = document) => {
        if (!root) return;
        if (typeof root.matches === 'function' && root.matches(GROUP_SELECTOR)) {
            computeAndSyncGroup(root);
        }
        if (typeof root.querySelectorAll === 'function') {
            root.querySelectorAll(GROUP_SELECTOR).forEach((el) => computeAndSyncGroup(el));
        }
    };

    const startObserver = () => {
        if (typeof MutationObserver === 'undefined' || !document.body) return;
        let scheduled = false;
        const observer = new MutationObserver((mutations) => {
            if (scheduled) return;
            const hasRelevant = mutations.some((m) =>
                Array.from(m.addedNodes).some((node) =>
                    typeof node?.matches === 'function'
                    && (node.matches(GROUP_SELECTOR) || node.querySelector?.(GROUP_SELECTOR) || node.closest?.(GROUP_SELECTOR))
                )
            );
            if (!hasRelevant) return;
            scheduled = true;
            queueMicrotask(() => {
                scheduled = false;
                syncAllGroups();
            });
        });
        observer.observe(document.body, { childList: true, subtree: true });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            syncAllGroups();
            startObserver();
        }, { once: true });
    } else {
        syncAllGroups();
        startObserver();
    }

    document.addEventListener('livewire:navigated', () => syncAllGroups());

    document.addEventListener('change', (e) => {
        const target = e.target;
        if (!target || typeof target.matches !== 'function' || !target.matches('input[type="checkbox"]')) return;
        const groupEl = target.closest?.(GROUP_SELECTOR);
        if (!groupEl || syncingGroups.has(groupEl)) return;

        if (target.matches(ALL_SELECTOR)) {
            applyCheckAll(groupEl, target, Boolean(target.checked));
        } else {
            computeAndSyncGroup(groupEl, true);
        }
    });

    document.addEventListener('reset', (e) => {
        const form = e.target;
        if (!form || typeof form.querySelectorAll !== 'function') return;
        setTimeout(() => syncAllGroups(form));
    }, true);
}

const FORBIDDEN_XHR_HEADERS = new Set(['host', 'content-length', 'connection', 'origin', 'referer', 'user-agent']);
const REQUEST_INIT_KEYS = ['mode', 'cache', 'redirect', 'referrer', 'referrerPolicy', 'integrity', 'keepalive', 'priority'];

function getGlobalApiStore() {
    if (typeof window !== 'undefined') {
        if (!window.__vibeApiConfig) {
            window.__vibeApiConfig = {
                headers: [],
                params: [],
                credentials: null,
                beforeRequest: [],
            };
        }
        return window.__vibeApiConfig;
    }
    return { headers: [], params: [], credentials: null, beforeRequest: [] };
}

function getCsrfToken() {
    if (typeof document === 'undefined') return '';
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function isPlainObject(val) {
    if (!val || typeof val !== 'object' || Array.isArray(val)) return false;
    const proto = Object.getPrototypeOf(val);
    return proto === Object.prototype || proto === null;
}

export function isSameOriginUrl(url) {
    if (!url || typeof url !== 'string') return false;
    const trimmed = url.trim();
    if (!trimmed || trimmed === 'null') return false;
    if (trimmed.startsWith('/') && !trimmed.startsWith('//')) return true;
    if (typeof window === 'undefined' || !window.location?.origin || window.location.origin === 'null') return false;
    try {
        const parsed = new URL(trimmed, window.location.origin);
        return parsed.origin !== 'null' && parsed.origin === window.location.origin;
    } catch {
        return false;
    }
}

export function normalizeRequestMap(value, args = []) {
    if (!value) return {};
    if (typeof value === 'function') {
        return normalizeRequestMap(value(...args));
    }
    if (typeof value === 'string') {
        const trimmed = value.trim();
        if (!trimmed) return {};
        if (trimmed.startsWith('{')) {
            try {
                const parsed = JSON.parse(trimmed);
                return isPlainObject(parsed) ? parsed : {};
            } catch {
                // Fall through to callback expression parsing if JSON fails
            }
        }
        const fn = parseCallbackExpression(trimmed);
        if (typeof fn === 'function') {
            try {
                return normalizeRequestMap(fn(...args));
            } catch {
                return {};
            }
        }
        return {};
    }
    if (isPlainObject(value)) {
        return { ...value };
    }
    return {};
}

export function mergeRequestHeaders(...sources) {
    const result = {};
    const keyMap = {};

    for (const src of sources) {
        const map = isPlainObject(src) ? src : normalizeRequestMap(src);
        for (const [rawKey, val] of Object.entries(map)) {
            const key = String(rawKey).trim();
            if (!key) continue;
            const lower = key.toLowerCase();
            const existingKey = keyMap[lower];

            if (val === null || val === undefined || val === false) {
                if (existingKey) {
                    delete result[existingKey];
                    delete keyMap[lower];
                }
                continue;
            }

            if (existingKey && existingKey !== key) {
                delete result[existingKey];
            }
            result[key] = Array.isArray(val) ? val.join(', ') : String(val);
            keyMap[lower] = key;
        }
    }

    return result;
}

export function appendUrlParams(rawUrl, params) {
    const urlStr = String(rawUrl || '');
    const map = normalizeRequestMap(params);
    const entries = Object.entries(map);
    if (!urlStr || entries.length === 0) return urlStr;

    const origin = (typeof window !== 'undefined' && window.location?.origin) ? window.location.origin : 'http://localhost';
    const isAbsolute = /^[a-z][a-z0-9+.-]*:|^\/\//i.test(urlStr.trim());

    try {
        const parsed = new URL(urlStr, origin);
        for (const [key, val] of entries) {
            if (val === null || val === undefined) continue;
            if (Array.isArray(val)) {
                parsed.searchParams.delete(key);
                for (const item of val) {
                    if (item !== null && item !== undefined) {
                        parsed.searchParams.append(key, String(item));
                    }
                }
            } else {
                parsed.searchParams.set(key, String(val));
            }
        }
        return isAbsolute ? parsed.toString() : `${parsed.pathname}${parsed.search}${parsed.hash}`;
    } catch {
        return urlStr;
    }
}

export function configureApi(configOrFn = {}, opts = {}) {
    const store = getGlobalApiStore();
    if (opts?.reset) {
        store.headers = [];
        store.params = [];
        store.credentials = null;
        store.beforeRequest = [];
    }

    if (typeof configOrFn === 'function') {
        store.beforeRequest.push(configOrFn);
        return store;
    }

    if (!isPlainObject(configOrFn)) return store;
    if (configOrFn.headers !== undefined) store.headers.push(configOrFn.headers);
    if (configOrFn.params !== undefined) store.params.push(configOrFn.params);
    if (configOrFn.credentials !== undefined) store.credentials = configOrFn.credentials;
    if (configOrFn.beforeRequest) {
        if (Array.isArray(configOrFn.beforeRequest)) {
            store.beforeRequest.push(...configOrFn.beforeRequest);
        } else {
            store.beforeRequest.push(configOrFn.beforeRequest);
        }
    }
    return store;
}

function invokeRequestHookSync(hook, ctx) {
    if (!hook) return null;
    if (typeof hook === 'function') {
        return hook(ctx);
    }
    if (typeof hook === 'string') {
        const trimmed = hook.trim();
        if (!trimmed) return null;
        const fn = parseCallbackExpression(trimmed);
        if (typeof fn === 'function') {
            return fn(ctx, typeof window !== 'undefined' ? window.$vibe : undefined, ctx.el);
        }
        // Inline callback statement operating on `ctx`
        // eslint-disable-next-line no-new-func
        return (new Function('ctx', '$vibe', 'el', trimmed))(ctx, typeof window !== 'undefined' ? window.$vibe : undefined, ctx.el);
    }
    return null;
}

function applyHookResult(ctx, result) {
    if (!isPlainObject(result)) return;
    if (result.url !== undefined) ctx.url = result.url;
    if (result.method !== undefined) ctx.method = String(result.method).toUpperCase();
    if (result.credentials !== undefined) ctx.credentials = result.credentials;
    if (result.body !== undefined) ctx.body = result.body;
    if (result.signal !== undefined) ctx.signal = result.signal;
    if (result.params !== undefined) {
        ctx.params = { ...ctx.params, ...normalizeRequestMap(result.params, [ctx]) };
    }
    if (result.headers !== undefined) {
        ctx.headers = mergeRequestHeaders(ctx.headers, normalizeRequestMap(result.headers, [ctx]));
    }
    for (const key of REQUEST_INIT_KEYS) {
        if (result[key] !== undefined) ctx[key] = result[key];
    }
}

function createInitialRequestContext(config = {}) {
    const store = getGlobalApiStore();
    const useGlobal = config.useGlobal !== false;
    const rawUrl = String(config.url || '');
    const method = String(config.method || 'GET').toUpperCase();
    const csrfToken = typeof document !== 'undefined'
        ? (document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '')
        : '';

    const defaultHeaders = config.defaults !== undefined
        ? normalizeRequestMap(config.defaults)
        : { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' };

    const shouldAttachCsrf = config.csrf !== false
        && csrfToken
        && method !== 'GET'
        && method !== 'HEAD'
        && (config.csrf === true || isSameOriginUrl(rawUrl));

    const autoCsrf = shouldAttachCsrf ? { 'X-CSRF-TOKEN': csrfToken } : {};

    const globalHeaderSources = useGlobal ? store.headers : [];
    const globalParamSources = useGlobal ? store.params : [];

    const initialParams = Object.assign(
        {},
        ...globalParamSources.map((src) => normalizeRequestMap(src, [config])),
        normalizeRequestMap(config.params, [config])
    );

    const extraFetch = normalizeRequestMap(config.fetchOptions || config.request, [config]);

    const ctx = {
        url: rawUrl,
        method,
        headers: mergeRequestHeaders(
            defaultHeaders,
            autoCsrf,
            ...globalHeaderSources.map((src) => normalizeRequestMap(src, [config])),
            normalizeRequestMap(config.headers, [config]),
            normalizeRequestMap(config.extraHeaders, [config])
        ),
        params: initialParams,
        credentials: config.credentials ?? (useGlobal ? store.credentials : null) ?? undefined,
        body: config.body,
        signal: config.signal,
        component: config.component || null,
        el: config.el || null,
        query: config.query,
        searchParam: config.searchParam,
        ...extraFetch,
    };

    return ctx;
}

export function buildApiHeadersSync(config = {}, ...callbackArgs) {
    const ctx = createInitialRequestContext(config);
    const store = getGlobalApiStore();
    const hooks = [
        ...(config.useGlobal !== false ? store.beforeRequest : []),
        ...(config.beforeRequest ? [config.beforeRequest] : []),
    ];

    for (const hook of hooks) {
        try {
            const res = invokeRequestHookSync(hook, ctx, ...callbackArgs);
            if (res && typeof res.then !== 'function') {
                applyHookResult(ctx, res);
            }
        } catch (err) {
            console.warn('[VibeApi] Sync beforeRequest hook error:', err);
        }
    }

    return mergeRequestHeaders(ctx.headers);
}

export async function buildApiRequest(config = {}) {
    const ctx = createInitialRequestContext(config);
    const store = getGlobalApiStore();
    const hooks = [
        ...(config.useGlobal !== false ? store.beforeRequest : []),
        ...(config.beforeRequest ? [config.beforeRequest] : []),
    ];

    for (const hook of hooks) {
        const res = await invokeRequestHookSync(hook, ctx);
        applyHookResult(ctx, res);
    }

    const finalMethod = String(ctx.method || 'GET').toUpperCase();
    const finalUrl = appendUrlParams(ctx.url, ctx.params);
    let finalHeaders = mergeRequestHeaders(ctx.headers);
    let finalBody = ctx.body;

    if (finalMethod !== 'GET' && finalMethod !== 'HEAD' && finalBody !== undefined && finalBody !== null) {
        const isBinaryOrForm = (typeof FormData !== 'undefined' && finalBody instanceof FormData)
            || (typeof Blob !== 'undefined' && finalBody instanceof Blob)
            || (typeof URLSearchParams !== 'undefined' && finalBody instanceof URLSearchParams)
            || (typeof ArrayBuffer !== 'undefined' && finalBody instanceof ArrayBuffer)
            || ArrayBuffer.isView(finalBody)
            || typeof finalBody === 'string';

        if (!isBinaryOrForm && typeof finalBody === 'object') {
            finalBody = JSON.stringify(finalBody);
            if (!Object.keys(finalHeaders).some((k) => k.toLowerCase() === 'content-type')) {
                finalHeaders = mergeRequestHeaders(finalHeaders, { 'Content-Type': 'application/json' });
            }
        }
    } else if (finalMethod === 'GET' || finalMethod === 'HEAD') {
        finalBody = undefined;
    }

    const fetchOptions = {
        method: finalMethod,
        headers: finalHeaders,
    };

    if (ctx.credentials) fetchOptions.credentials = ctx.credentials;
    if (ctx.signal) fetchOptions.signal = ctx.signal;
    if (finalBody !== undefined) fetchOptions.body = finalBody;

    for (const key of REQUEST_INIT_KEYS) {
        if (ctx[key] !== undefined) fetchOptions[key] = ctx[key];
    }

    return {
        url: finalUrl,
        method: finalMethod,
        headers: finalHeaders,
        credentials: ctx.credentials,
        body: finalBody,
        fetchOptions,
    };
}

export async function apiFetch(urlOrConfig, extraConfig = {}) {
    const merged = typeof urlOrConfig === 'string'
        ? { url: urlOrConfig, ...extraConfig }
        : { ...(urlOrConfig || {}), ...extraConfig };
    const req = await buildApiRequest(merged);
    return fetch(req.url, req.fetchOptions);
}

export function applyApiRequestToXhr(xhr, req) {
    if (!xhr || !req) return;
    if (req.credentials === 'include') {
        xhr.withCredentials = true;
    } else if (req.credentials === 'omit' || req.credentials === 'same-origin') {
        xhr.withCredentials = false;
    }

    const headers = req.headers || {};
    for (const [key, val] of Object.entries(headers)) {
        if (!key || FORBIDDEN_XHR_HEADERS.has(key.toLowerCase())) continue;
        try {
            xhr.setRequestHeader(key, String(val));
        } catch {}
    }
}

export async function submitDeleteRequest(url, triggerEl = null, customOpts = {}) {
    const targetUrl = customOpts.url || url || triggerEl?.getAttribute('vibe:url');
    if (!targetUrl) return;

    const isAjax = customOpts.ajax !== undefined
        ? Boolean(customOpts.ajax)
        : triggerEl?.getAttribute('vibe:ajax') === 'true';

    const attrHeaders = triggerEl?.getAttribute('vibe:headers');
    const attrParams = triggerEl?.getAttribute('vibe:params');
    const attrCredentials = triggerEl?.getAttribute('vibe:credentials');
    const attrBeforeRequest = triggerEl?.getAttribute('vibe:before-request');
    const attrMethod = triggerEl?.getAttribute('vibe:method');
    const hasCustomRequest = Boolean(
        isAjax
        || attrHeaders
        || attrParams
        || attrCredentials
        || attrBeforeRequest
        || customOpts.headers
        || customOpts.params
        || customOpts.credentials
        || customOpts.beforeRequest
    );

    if (!hasCustomRequest && typeof document !== 'undefined') {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = targetUrl;
        const token = getCsrfToken() || triggerEl?.getAttribute('vibe:csrf-token') || '';
        const tokenInput = document.createElement('input');
        tokenInput.type = 'hidden';
        tokenInput.name = '_token';
        tokenInput.value = token;
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = String(customOpts.method || attrMethod || 'DELETE').toUpperCase();
        form.replaceChildren(tokenInput, methodInput);
        document.body.appendChild(form);
        form.submit();
        return;
    }

    const method = String(customOpts.method || attrMethod || 'DELETE').toUpperCase();
    const onSuccessStr = customOpts.onSuccess || triggerEl?.getAttribute('vibe:on-success');
    const onErrorStr = customOpts.onError || triggerEl?.getAttribute('vibe:on-error');

    if (triggerEl instanceof Element) {
        triggerEl.disabled = true;
        triggerEl.setAttribute('vibe:loading', 'true');
        triggerEl.classList.add('is-loading');
    }

    try {
        const req = await buildApiRequest({
            component: 'button.delete',
            el: triggerEl,
            url: targetUrl,
            method,
            headers: customOpts.headers ?? attrHeaders,
            params: customOpts.params ?? attrParams,
            credentials: customOpts.credentials ?? attrCredentials,
            beforeRequest: customOpts.beforeRequest ?? attrBeforeRequest,
            fetchOptions: customOpts.request,
        });

        const res = await fetch(req.url, req.fetchOptions);
        const contentType = res.headers.get('content-type') || '';
        const payload = contentType.includes('application/json')
            ? await res.json().catch(() => null)
            : await res.text().catch(() => null);

        if (!res.ok) {
            const msg = (payload && typeof payload === 'object' && payload.message)
                ? payload.message
                : `HTTP ${res.status}: ${res.statusText}`;
            const err = new Error(msg);
            err.status = res.status;
            err.data = payload;
            throw err;
        }

        triggerEl?.dispatchEvent(new CustomEvent('vibe:delete-success', {
            bubbles: true,
            detail: { url: req.url, data: payload, response: res },
        }));

        if (onSuccessStr) {
            evalCallback(onSuccessStr, [typeof window !== 'undefined' ? window.$vibe : undefined, payload, res, triggerEl], ['$vibe', 'data', 'response', '$el']);
        }

        return payload;
    } catch (err) {
        console.error('[VibeDelete] Error:', err);
        if (typeof window !== 'undefined' && window.$vibe?.toast?.error) {
            window.$vibe.toast.error(err?.message || 'Failed to delete item');
        }
        triggerEl?.dispatchEvent(new CustomEvent('vibe:delete-error', {
            bubbles: true,
            detail: { url: targetUrl, error: err },
        }));
        if (onErrorStr) {
            evalCallback(onErrorStr, [typeof window !== 'undefined' ? window.$vibe : undefined, err, null, triggerEl], ['$vibe', 'error', 'response', '$el']);
        }
    } finally {
        if (triggerEl instanceof Element) {
            triggerEl.disabled = false;
            triggerEl.removeAttribute('vibe:loading');
            triggerEl.classList.remove('is-loading');
        }
    }
}

export function notifyVibe(type, title, message, statusMode = 'toast', i18n = {}) {
    if (!statusMode || typeof window === 'undefined') return;

    if (statusMode === 'alert') {
        const resolvedTitle = title || (type === 'error'
            ? (i18n.error_title || window.VibeCommonI18n?.error_title || 'An Error Occurred')
            : (i18n.notice_title || window.VibeCommonI18n?.notice_title || 'Notice'));
        window.dispatchEvent(new CustomEvent('alert', {
            detail: { type, title: resolvedTitle, message }
        }));
        return;
    }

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

export function parseHttpError(status, data, i18n = {}, fieldKey = null) {
    const httpMap = (i18n && i18n.http_errors) || {};

    if (status === 422) {
        let message = '';
        if (fieldKey && data && data.errors && typeof data.errors === 'object') {
            const fieldErr = data.errors[fieldKey];
            if (Array.isArray(fieldErr) && fieldErr.length > 0) {
                message = String(fieldErr[0]);
            } else if (typeof fieldErr === 'string' && fieldErr !== '') {
                message = fieldErr;
            }
        }
        if (!message && data && data.message) {
            message = data.message;
        } else if (!message && data && data.errors && typeof data.errors === 'object') {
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
            title: null,
            message: message || (httpMap['422'] && httpMap['422'].message) || 'Validation Failed',
        };
    }

    const entry = httpMap[status];
    if (entry) {
        return {
            title: entry.title,
            message: (data && data.message) || entry.message,
        };
    }

    if (status) {
        const generic = httpMap.generic || { title: 'Error :status', message: 'Request failed (:status)' };
        return {
            title: generic.title.replace(':status', status),
            message: (data && data.message) || generic.message.replace(':status', status),
        };
    }

    return httpMap.network || { title: 'Network Error', message: 'Unable to connect to the server.' };
}

const shiftDragBoundTables = new WeakSet();
const registeredSelectionTables = new Map();
const blockedEscapeEvents = new WeakSet();
let lastInteractedSelectionTable = null;
let escapeCoordinatorBound = false;
let confirmCooldownUntil = 0;
let hoveredShiftController = null;
let shiftReadyGlobalBound = false;

const ensureGlobalShiftReadyListeners = () => {
    if (shiftReadyGlobalBound || typeof window === 'undefined') return;
    shiftReadyGlobalBound = true;
    window.addEventListener('keydown', (e) => {
        if (e.key === 'Shift' && !e.repeat) hoveredShiftController?.update(true);
    });
    window.addEventListener('keyup', (e) => {
        if (e.key === 'Shift') hoveredShiftController?.update(false);
    });
    window.addEventListener('blur', () => {
        if (hoveredShiftController) {
            hoveredShiftController.leave();
            hoveredShiftController = null;
        }
    });
};

const containsDomNode = (root, target) => {
    if (!root || !target) return false;
    if (typeof root.contains === 'function') return root.contains(target);
    let cur = target;
    while (cur) {
        if (cur === root) return true;
        cur = cur.parentNode || cur.parentElement;
    }
    return false;
};

const isDomElementVisible = (el) => {
    if (!el || el.nodeType !== 1) return false;
    if (el.getAttribute?.('aria-hidden') === 'true' && el.tagName !== 'DIALOG') return false;
    if (el.closest?.('[style*="display: none"], [style*="display:none"], .hidden, [hidden], .is-collapsed')) {
        return false;
    }
    if (typeof window !== 'undefined' && typeof window.getComputedStyle === 'function') {
        const cs = window.getComputedStyle(el);
        if (cs && (cs.display === 'none' || cs.visibility === 'hidden')) return false;
    } else if (el.style?.display === 'none' || el.style?.visibility === 'hidden') {
        return false;
    }
    if (typeof el.offsetWidth === 'number' || typeof el.offsetHeight === 'number') {
        return (el.offsetWidth || 0) > 0 || (el.offsetHeight || 0) > 0 || (el.getClientRects?.().length || 0) > 0;
    }
    return !el.classList?.contains?.('hidden') && !el.classList?.contains?.('is-collapsed');
};

/**
 * Returns true if any modal, dialog, overlay sheet, alertdialog, popover, dropdown,
 * context menu, date picker, lightbox, active drag, inline editor, or text input is open/active.
 */
export function hasOpenBlockingOverlay() {
    if (typeof document === 'undefined') return false;

    if (document.querySelector?.('.vibe-table-drag-selecting')) return true;

    const alertRoot = document.getElementById?.('vibe-alert-container');
    if (alertRoot?._x_dataStack?.some?.((s) => Array.isArray(s?.alerts) && s.alerts.length > 0)) {
        return true;
    }
    const alertDialogs = Array.from(document.querySelectorAll?.('[role="alertdialog"]') || []);
    if (alertDialogs.some(isDomElementVisible)) return true;

    if (typeof window !== 'undefined') {
        if (window.Alpine?.store?.('vibeLightbox')?.isOpen) return true;
        if (window.VibeModal?.isOpen?.('shortcut-list-modal')) return true;
    }
    const modals = Array.from(document.querySelectorAll?.(
        'dialog[open], .vibe-modal[open], .vibe-modal-container[open], .vibe-modal-container:not(dialog), .vibe-lightbox-dialog[open], [role="dialog"]'
    ) || []);
    if (modals.some((el) => (el.tagName === 'DIALOG' ? (el.open || el.hasAttribute?.('open')) : isDomElementVisible(el)))) {
        return true;
    }

    const sheets = Array.from(document.querySelectorAll?.(
        '.vibe-sheet.is-expanded.vibe-sheet-fixed, .vibe-sheet.is-expanded.vibe-sheet-absolute, .vibe-sheet.is-expanded.vibe-sheet-sidebar, .vibe-sheet-backdrop.opacity-100'
    ) || []);
    if (sheets.some((el) => {
        if (!isDomElementVisible(el)) return false;
        if (el.classList?.contains?.('vibe-sheet-backdrop')) return true;
        const pos = typeof window !== 'undefined' && typeof window.getComputedStyle === 'function'
            ? window.getComputedStyle(el)?.position
            : (el.classList?.contains?.('vibe-sheet-fixed') || el.classList?.contains?.('vibe-sheet-absolute') ? 'fixed' : 'relative');
        return pos === 'fixed' || pos === 'absolute';
    })) {
        return true;
    }

    try {
        if (document.querySelector?.('[popover]:popover-open')) return true;
    } catch {}

    const menus = Array.from(document.querySelectorAll?.(
        '.vibe-dropdown-menu, .vibe-select-dropdown, .vibe-context-menu, .vibe-date-time-popover, .vibe-date-time [x-ref="popover"], .flatpickr-calendar.open, [role="menu"], [role="listbox"]'
    ) || []);
    if (menus.some(isDomElementVisible)) return true;
    if (document.querySelector?.('[role="combobox"][aria-expanded="true"]')) return true;

    const editors = Array.from(document.querySelectorAll?.('.vibe-editable.is-editing, .vibe-editable-editor') || []);
    if (editors.some(isDomElementVisible)) return true;

    const active = document.activeElement;
    if (active && active !== document.body && active !== document.documentElement) {
        const tag = active.tagName;
        if (active.isContentEditable || tag === 'TEXTAREA' || tag === 'SELECT') return true;
        if (tag === 'INPUT') {
            const inputType = String(active.type || 'text').toLowerCase();
            if (inputType !== 'checkbox' && inputType !== 'radio' && inputType !== 'button' && inputType !== 'submit') {
                return true;
            }
        }
        if (active.closest?.('[contenteditable="true"], [role="textbox"], [role="searchbox"]')) {
            return true;
        }
    }

    return false;
}

const findTargetSelectionTable = () => {
    const candidates = [];
    for (const [tbl, adp] of registeredSelectionTables.entries()) {
        if (tbl.isConnected === false || (document.body && !containsDomNode(document.body, tbl))) {
            registeredSelectionTables.delete(tbl);
            continue;
        }
        if (!isDomElementVisible(tbl)) continue;
        const canEscape = adp.isEscapeEnabled ? adp.isEscapeEnabled() : (!adp.isEnabled || adp.isEnabled());
        if (!canEscape) continue;

        const count = typeof adp.getSelectedCount === 'function'
            ? Number(adp.getSelectedCount() || 0)
            : (adp.getSelectedKeys?.()?.length || 0);
        if (count > 0) {
            candidates.push({ tbl, adp, count });
        }
    }
    if (candidates.length === 0) return null;

    const active = document.activeElement;
    if (active) {
        const focused = candidates.find(({ tbl }) => {
            const scopeRoot = tbl.closest?.('.vibe-datatable-root, .vibe-table-wrapper') || tbl;
            return containsDomNode(scopeRoot, active);
        });
        if (focused) return focused;
    }

    if (lastInteractedSelectionTable) {
        const last = candidates.find(({ tbl }) => tbl === lastInteractedSelectionTable);
        if (last) return last;
    }

    return candidates[0];
};

const promptUnselectConfirmation = ({ tbl, adp, count }) => {
    const confirmTitle = tbl.getAttribute?.('vibe:datatable:confirm-unselect-title')
        || tbl.getAttribute?.('vibe:table:confirm-unselect-title')
        || 'Deselect Data?';
    const msgTpl = tbl.getAttribute?.('vibe:datatable:confirm-unselect-message')
        || tbl.getAttribute?.('vibe:table:confirm-unselect-message')
        || 'Are you sure you want to clear :count selected items?';
    const confirmMessage = String(msgTpl).replace(':count', String(count));
    const confirmText = tbl.getAttribute?.('vibe:datatable:confirm-unselect-confirm')
        || tbl.getAttribute?.('vibe:table:confirm-unselect-confirm')
        || 'Deselect';
    const cancelText = tbl.getAttribute?.('vibe:datatable:confirm-unselect-cancel')
        || tbl.getAttribute?.('vibe:table:confirm-unselect-cancel')
        || 'Cancel';

    const clearAction = () => {
        confirmCooldownUntil = 0;
        if (typeof adp.clearAllSelection === 'function') {
            adp.clearAllSelection();
        } else {
            adp.commitSelection?.(new Set(), { selectMode: false, deselectedAny: true, touchedRows: [], rowEntries: [] });
        }
    };

    const alertContainer = document.getElementById?.('vibe-alert-container');
    const hasVibeAlert = Boolean(alertContainer || typeof window.vibeAlert === 'function' || window.$vibe?.alert);

    if (hasVibeAlert) {
        confirmCooldownUntil = Date.now() + 250;
        const payload = {
            id: `vibe-unselect-confirm-${Date.now()}`,
            type: 'confirm',
            title: confirmTitle,
            message: confirmMessage,
            position: 'center',
            animation: 'shake',
            blocking: true,
            persist: false,
            closeOnOutside: false,
            confirmButton: {
                text: confirmText,
                class: 'bg-destructive text-destructive-foreground hover:bg-destructive/90',
                action: clearAction,
            },
            closeButton: {
                text: cancelText,
            },
        };
        if (alertContainer || typeof window.$vibe?.alert !== 'function') {
            window.dispatchEvent?.(new CustomEvent('alert', { detail: payload }));
        } else {
            window.$vibe.alert(payload);
        }
    } else if (typeof window.confirm === 'function') {
        confirmCooldownUntil = Date.now() + 150;
        if (window.confirm(`${confirmTitle}\n\n${confirmMessage}`)) {
            clearAction();
        }
    }
};

const ensureSelectionEscapeCoordinator = () => {
    if (escapeCoordinatorBound || typeof window === 'undefined' || typeof document === 'undefined') return;
    escapeCoordinatorBound = true;

    const handleCaptureEscape = (e) => {
        if (!e || e.key !== 'Escape') return;
        if (e.defaultPrevented || e.repeat || e.metaKey || e.ctrlKey || e.altKey || e.isComposing || e.keyCode === 229) {
            blockedEscapeEvents.add(e);
            return;
        }
        if (Date.now() < confirmCooldownUntil || hasOpenBlockingOverlay()) {
            blockedEscapeEvents.add(e);
        }
    };

    const handleBubbleEscape = (e) => {
        if (!e || e.key !== 'Escape') return;
        if (e.defaultPrevented || blockedEscapeEvents.has(e) || Date.now() < confirmCooldownUntil || hasOpenBlockingOverlay()) {
            return;
        }
        if (registeredSelectionTables.size === 0) return;

        const target = findTargetSelectionTable();
        if (!target) return;

        e.preventDefault?.();
        promptUnselectConfirmation(target);
    };

    document.addEventListener?.('keydown', handleCaptureEscape, true);
    window.addEventListener('keydown', handleCaptureEscape, true);
    window.addEventListener('keydown', handleBubbleEscape, false);
};

/**
 * Attach Shift+Click / Shift+Drag row selection and Escape-to-unselect confirmation
 * onto a <table> element using a table/DataTable adapter.
 */
export function attachShiftDragRowSelection(tableEl, adapter = {}) {
    if (!tableEl || typeof window === 'undefined' || typeof document === 'undefined') {
        return () => {};
    }
    if (shiftDragBoundTables.has(tableEl)) {
        return () => {};
    }
    shiftDragBoundTables.add(tableEl);
    registeredSelectionTables.set(tableEl, adapter);
    ensureSelectionEscapeCoordinator();
    ensureGlobalShiftReadyListeners();

    const DRAG_THRESHOLD_PX = 2;
    const HOLD_INDICATOR_MS = 55;
    const VIEWPORT_EDGE_PX = 84;
    const CONTAINER_EDGE_PX = 56;
    const HORIZONTAL_EDGE_PX = 48;
    const MIN_SCROLL_SPEED_PX_S = 260;
    const MAX_SCROLL_SPEED_PX_S = 2600;
    let state = null;
    let rafScrollId = null;
    let rafHoverSyncId = null;
    let rafMoveId = null;
    let rafPillMeasureId = null;
    let pendingMove = null;
    let lastScrollTickAt = 0;
    let scrollRemainderY = 0;
    let scrollRemainderX = 0;
    let holdIndicatorTimer = null;
    let activeSuppressClick = null;
    let dragIndicatorEl = null;
    let dragIndicatorSize = { w: 150, h: 28 };
    let lastIndicatorText = '';
    let pointerInsideTable = false;
    let lastShiftReady = false;

    const clearSuppressClick = () => {
        if (!activeSuppressClick) return;
        document.removeEventListener('click', activeSuppressClick, { capture: true });
        activeSuppressClick = null;
    };

    const formatIndicatorText = (selectMode, rangeCount) => {
        if (typeof adapter.formatDragLabel === 'function') {
            return adapter.formatDragLabel(selectMode, rangeCount);
        }
        const tpl = tableEl.getAttribute?.(selectMode ? 'vibe:datatable:drag-label-select' : 'vibe:datatable:drag-label-deselect')
            || tableEl.getAttribute?.(selectMode ? 'vibe:table:drag-label-select' : 'vibe:table:drag-label-deselect')
            || (selectMode ? 'Selecting :count rows' : 'Deselecting :count rows');
        return String(tpl).replace(':count', String(rangeCount));
    };

    const clearHoldIndicatorTimer = () => {
        if (holdIndicatorTimer !== null) {
            clearTimeout(holdIndicatorTimer);
            holdIndicatorTimer = null;
        }
    };

    const removeDragIndicator = () => {
        clearHoldIndicatorTimer();
        if (rafPillMeasureId !== null && typeof cancelAnimationFrame === 'function') {
            cancelAnimationFrame(rafPillMeasureId);
            rafPillMeasureId = null;
        }
        lastIndicatorText = '';
        if (!dragIndicatorEl) return;
        dragIndicatorEl.remove?.();
        dragIndicatorEl = null;
    };

    const positionDragIndicator = (clientX, clientY) => {
        if (!dragIndicatorEl) return;
        const vw = window.innerWidth || document.documentElement?.clientWidth || 1024;
        const vh = window.innerHeight || document.documentElement?.clientHeight || 768;
        const { w: pw, h: ph } = dragIndicatorSize;
        const x = clientX + 14 + pw > vw - 8 ? Math.max(8, clientX - pw - 12) : clientX + 14;
        const y = clientY + 14 + ph > vh - 8 ? Math.max(8, clientY - ph - 12) : clientY + 14;
        dragIndicatorEl.style.transform = `translate3d(${Math.round(x)}px, ${Math.round(y)}px, 0)`;
    };

    const updateDragIndicator = (selectMode, rangeCount, clientX, clientY) => {
        if (typeof document.createElement !== 'function' || !document.body || typeof document.body.appendChild !== 'function') {
            return;
        }
        const labelText = formatIndicatorText(selectMode, rangeCount);
        const created = !dragIndicatorEl;
        if (created) {
            dragIndicatorEl = document.createElement('div');
            dragIndicatorEl.setAttribute('class', 'vibe-drag-select-indicator');
            dragIndicatorEl.setAttribute('aria-hidden', 'true');
            document.body.appendChild(dragIndicatorEl);
        }
        dragIndicatorEl.classList?.toggle('is-deselect', !selectMode);
        if (created || labelText !== lastIndicatorText) {
            dragIndicatorEl.textContent = labelText;
            lastIndicatorText = labelText;
            // Measure lazily on next animation frame so drag activation never triggers synchronous layout reflow
            if (created) {
                dragIndicatorSize = { w: 168, h: 28 };
                if (typeof requestAnimationFrame === 'function' && rafPillMeasureId === null) {
                    const elRef = dragIndicatorEl;
                    rafPillMeasureId = requestAnimationFrame(() => {
                        rafPillMeasureId = null;
                        if (!dragIndicatorEl || dragIndicatorEl !== elRef || !state) return;
                        dragIndicatorSize = {
                            w: elRef.offsetWidth || 168,
                            h: elRef.offsetHeight || 28,
                        };
                        positionDragIndicator(state.lastX, state.lastY);
                    });
                }
            }
        }
        positionDragIndicator(clientX, clientY);
    };

    const isInputOrActiveEditor = (target) => {
        if (!target || typeof target.closest !== 'function') return false;
        return Boolean(target.closest(
            '.vibe-editable-editor, input:not([type="checkbox"]), textarea, select, option, [contenteditable="true"], [contenteditable=""]'
        ));
    };

    const updateShiftReady = (shiftHeld) => {
        const enabled = Boolean(
            shiftHeld
            && pointerInsideTable
            && !state
            && adapter.allowDrag !== false
            && (!adapter.isEnabled || adapter.isEnabled())
            && !isInputOrActiveEditor(document.activeElement)
        );
        if (enabled === lastShiftReady) return;
        lastShiftReady = enabled;
        tableEl.classList.toggle('vibe-table-shift-ready', enabled);
    };

    const getTotalVerticalScrollDelta = (scrollers) => {
        if (!scrollers) return 0;
        let delta = 0;
        for (const entry of scrollers.vertical) {
            delta += (Number(entry.el.scrollTop) || 0) - (entry.initScrollTop || 0);
        }
        const curWinY = typeof window.scrollY === 'number' ? window.scrollY : 0;
        delta += curWinY - (scrollers.initWinY || 0);
        return delta;
    };

    const readRowRect = (entry) => {
        if (!entry?.tr) return { top: 0, bottom: 0, height: 0 };
        const scrollers = state ? (state.scrollContainers ||= collectScrollContainers()) : null;
        if (entry._normRect && scrollers) {
            const delta = getTotalVerticalScrollDelta(scrollers);
            return {
                top: entry._normRect.top - delta,
                bottom: entry._normRect.bottom - delta,
                height: entry._normRect.height,
            };
        }
        const rect = typeof entry.tr.getBoundingClientRect === 'function'
            ? entry.tr.getBoundingClientRect()
            : { top: 0, bottom: 0, height: 0 };
        if (rect.height > 0 && scrollers) {
            const delta = getTotalVerticalScrollDelta(scrollers);
            entry._normRect = {
                top: rect.top + delta,
                bottom: rect.bottom + delta,
                height: rect.height,
            };
        }
        return rect;
    };

    const resolveHoverIndex = (clientY, eventTarget, rowEntries) => {
        const directTr = eventTarget?.closest?.('tr');
        if (directTr && state?.trToIdx?.has(directTr)) {
            return state.trToIdx.get(directTr);
        }

        const len = rowEntries.length;
        if (len === 0) return -1;

        let firstIdx = -1;
        let firstRect = null;
        for (let i = 0; i < len; i++) {
            const rect = readRowRect(rowEntries[i]);
            if (rect.height > 0) {
                firstIdx = rowEntries[i].idx;
                firstRect = rect;
                break;
            }
        }

        if (firstIdx === -1) {
            return rowEntries.findIndex((entry) => entry.tr === directTr);
        }

        let lastIdx = firstIdx;
        let lastRect = firstRect;
        for (let i = len - 1; i > firstIdx; i--) {
            const rect = readRowRect(rowEntries[i]);
            if (rect.height > 0) {
                lastIdx = rowEntries[i].idx;
                lastRect = rect;
                break;
            }
        }

        if (clientY <= firstRect.top) return firstIdx;
        if (clientY >= lastRect.bottom) return lastIdx;

        // Binary search monotonically stacked table rows in O(log N) to avoid O(N) layout thrashing on large tables
        let lo = firstIdx;
        let hi = lastIdx;
        let closestIdx = firstIdx;
        let closestDist = Infinity;

        while (lo <= hi) {
            let mid = (lo + hi) >> 1;
            let rect = readRowRect(rowEntries[mid]);

            if (rect.height <= 0) {
                let probeUp = mid - 1;
                let probeDown = mid + 1;
                while (probeUp >= lo || probeDown <= hi) {
                    if (probeDown <= hi) {
                        const r = readRowRect(rowEntries[probeDown]);
                        if (r.height > 0) { mid = probeDown; rect = r; break; }
                        probeDown++;
                    }
                    if (probeUp >= lo) {
                        const r = readRowRect(rowEntries[probeUp]);
                        if (r.height > 0) { mid = probeUp; rect = r; break; }
                        probeUp--;
                    }
                }
                if (rect.height <= 0) break;
            }

            if (clientY >= rect.top && clientY <= rect.bottom) {
                return rowEntries[mid].idx;
            }

            const midY = (rect.top + rect.bottom) / 2;
            const dist = Math.abs(clientY - midY);
            if (dist < closestDist) {
                closestDist = dist;
                closestIdx = rowEntries[mid].idx;
            }

            if (clientY < rect.top) {
                hi = mid - 1;
            } else {
                lo = mid + 1;
            }
        }

        return closestIdx;
    };

    const paintRow = (entry, inRange, selectMode) => {
        if (!entry) return;
        const previewSelected = inRange ? selectMode : entry.wasSelected;
        entry.tr.classList.toggle('vibe-row-drag-selecting', inRange && selectMode);
        entry.tr.classList.toggle('vibe-row-drag-deselecting', inRange && !selectMode);
        adapter.applyPreview?.(entry.tr, previewSelected, inRange);
    };

    const updatePreview = (hoverIdx) => {
        if (!state || hoverIdx < 0) return;
        const prevMin = state.prevMinIdx;
        const prevMax = state.prevMaxIdx;
        state.hoverIdx = hoverIdx;
        const minIdx = Math.min(state.anchorIdx, hoverIdx);
        const maxIdx = Math.max(state.anchorIdx, hoverIdx);
        const selectMode = state.anchorWillSelect;

        if (prevMin === null || prevMax === null) {
            for (let i = minIdx; i <= maxIdx; i++) {
                paintRow(state.rowEntries[i], true, selectMode);
            }
        } else {
            for (let i = prevMin, end = Math.min(prevMax, minIdx - 1); i <= end; i++) {
                paintRow(state.rowEntries[i], false, selectMode);
            }
            for (let i = Math.max(prevMin, maxIdx + 1); i <= prevMax; i++) {
                paintRow(state.rowEntries[i], false, selectMode);
            }
            for (let i = minIdx, end = Math.min(maxIdx, prevMin - 1); i <= end; i++) {
                paintRow(state.rowEntries[i], true, selectMode);
            }
            for (let i = Math.max(minIdx, prevMax + 1); i <= maxIdx; i++) {
                paintRow(state.rowEntries[i], true, selectMode);
            }
        }

        state.dirtyMinIdx = state.dirtyMinIdx === null ? minIdx : Math.min(state.dirtyMinIdx, minIdx);
        state.dirtyMaxIdx = state.dirtyMaxIdx === null ? maxIdx : Math.max(state.dirtyMaxIdx, maxIdx);
        state.prevMinIdx = minIdx;
        state.prevMaxIdx = maxIdx;
        state.rangeCount = maxIdx - minIdx + 1;
        if (state.dragActivated) {
            updateDragIndicator(selectMode, state.rangeCount, state.lastX, state.lastY);
        }
    };

    const stopScrollLoop = () => {
        if (rafScrollId !== null && typeof cancelAnimationFrame === 'function') {
            cancelAnimationFrame(rafScrollId);
            rafScrollId = null;
        }
        if (rafHoverSyncId !== null && typeof cancelAnimationFrame === 'function') {
            cancelAnimationFrame(rafHoverSyncId);
            rafHoverSyncId = null;
        }
        if (rafMoveId !== null && typeof cancelAnimationFrame === 'function') {
            cancelAnimationFrame(rafMoveId);
            rafMoveId = null;
        }
        pendingMove = null;
        lastScrollTickAt = 0;
        scrollRemainderY = 0;
        scrollRemainderX = 0;
    };

    const collectScrollContainers = () => {
        const vertical = [];
        const horizontal = [];
        const seen = new Set();

        const inspectCandidate = (el) => {
            if (!el || seen.has(el)) return;
            seen.add(el);
            const cs = typeof window.getComputedStyle === 'function' ? window.getComputedStyle(el) : null;
            const overflowY = cs?.overflowY || '';
            const overflowX = cs?.overflowX || '';
            const hasVScroll = typeof el.scrollHeight === 'number' && typeof el.clientHeight === 'number' && el.scrollHeight > el.clientHeight + 1;
            const hasHScroll = typeof el.scrollWidth === 'number' && typeof el.clientWidth === 'number' && el.scrollWidth > el.clientWidth + 1;
            const rect = (hasVScroll || hasHScroll) && typeof el.getBoundingClientRect === 'function'
                ? el.getBoundingClientRect()
                : null;

            if (hasVScroll && (cs ? /auto|scroll|overlay/.test(overflowY) : true)) {
                const isMainScroller = el.classList?.contains('scroll-main') || el.hasAttribute?.('vibe:scroll');
                const stickyHeaderEl = isMainScroller
                    ? el.querySelector?.('header.sticky, header.vibe-header-variant-sticky, .has-sticky-header > header')
                    : null;
                const stickyTop = stickyHeaderEl
                    ? (stickyHeaderEl.offsetHeight || stickyHeaderEl.getBoundingClientRect?.().height || 0)
                    : 0;
                vertical.push({
                    el,
                    top: rect ? rect.top : 0,
                    bottom: rect ? rect.bottom : 0,
                    hasRect: Boolean(rect && rect.height > 0),
                    initScrollTop: Number(el.scrollTop) || 0,
                    stickyTop,
                });
            }
            if (hasHScroll && (cs ? /auto|scroll|overlay/.test(overflowX) : true)) {
                horizontal.push({
                    el,
                    left: rect ? rect.left : 0,
                    right: rect ? rect.right : 0,
                    hasRect: Boolean(rect && rect.width > 0),
                });
            }
        };

        const explicit = adapter.getScrollContainer?.(tableEl);
        if (explicit) inspectCandidate(explicit);

        let cur = tableEl.parentElement || tableEl.parentNode;
        while (cur && cur !== document.body && cur !== document.documentElement) {
            inspectCandidate(cur);
            cur = cur.parentElement || cur.parentNode;
        }

        const docEl = document.scrollingElement || document.documentElement;
        const docScrollBehaviorSmooth = typeof window.getComputedStyle === 'function' && docEl
            ? window.getComputedStyle(docEl)?.scrollBehavior === 'smooth'
            : false;
        const initWinY = typeof window.scrollY === 'number' ? window.scrollY : (docEl?.scrollTop || 0);

        return { vertical, horizontal, docScrollBehaviorSmooth, initWinY };
    };

    const getVerticalEntryBounds = (entry, vh, winOffsetY) => {
        const top = entry.top - winOffsetY;
        const bottom = entry.bottom - winOffsetY;
        const vBot = vh > 0 ? Math.min(vh, bottom) : bottom;
        const vTop = Math.min(Math.max(0, vBot - 60), Math.max(0, top + entry.stickyTop));
        return { vTop, vBot };
    };

    const isNearScrollEdge = (x, y, scrollers, vw, vh) => {
        const curWinY = typeof window.scrollY === 'number' ? window.scrollY : 0;
        const winOffsetY = curWinY - (scrollers.initWinY || 0);

        for (const entry of scrollers.vertical) {
            if (!entry.hasRect) continue;
            const { vTop, vBot } = getVerticalEntryBounds(entry, vh, winOffsetY);
            const span = vBot - vTop;
            if (span > 0) {
                const activeEdge = Math.min(CONTAINER_EDGE_PX, Math.max(24, span * 0.25));
                if (y < vTop + activeEdge || y > vBot - activeEdge) return true;
            }
        }

        if (vh > 0) {
            const activeEdge = Math.min(VIEWPORT_EDGE_PX, Math.max(24, vh * 0.25));
            if (y < activeEdge || y > vh - activeEdge) return true;
        }

        for (const entry of scrollers.horizontal) {
            if (!entry.hasRect) continue;
            const hLeft = Math.max(0, entry.left);
            const hRight = vw > 0 ? Math.min(vw, entry.right) : entry.right;
            const span = hRight - hLeft;
            if (span > 0) {
                const activeEdge = Math.min(HORIZONTAL_EDGE_PX, Math.max(24, span * 0.25));
                if (x < hLeft + activeEdge || x > hRight - activeEdge) return true;
            }
        }

        return false;
    };

    const computeEdgeDelta = (pos, rangeStart, rangeEnd, edgePx, dtSec) => {
        const span = rangeEnd - rangeStart;
        if (span <= 0) return 0;
        const activeEdge = Math.min(edgePx, Math.max(24, span * 0.25));
        let intensity = 0;
        let dir = 0;

        if (pos < rangeStart + activeEdge) {
            dir = -1;
            intensity = (rangeStart + activeEdge - pos) / activeEdge;
        } else if (pos > rangeEnd - activeEdge) {
            dir = 1;
            intensity = (pos - (rangeEnd - activeEdge)) / activeEdge;
        }

        if (dir === 0 || intensity <= 0) return 0;
        const speed = MIN_SCROLL_SPEED_PX_S + (MAX_SCROLL_SPEED_PX_S - MIN_SCROLL_SPEED_PX_S) * Math.pow(Math.min(1.6, intensity), 1.35);
        return dir * speed * dtSec;
    };

    const scrollElementAxis = (el, axis, delta) => {
        if (!el || delta === 0) return false;
        const prop = axis === 'y' ? 'scrollTop' : 'scrollLeft';
        const limitProp = axis === 'y' ? 'scrollHeight' : 'scrollWidth';
        const viewProp = axis === 'y' ? 'clientHeight' : 'clientWidth';
        const posKey = axis === 'y' ? 'top' : 'left';
        const max = Math.max(0, (el[limitProp] || 0) - (el[viewProp] || 0));
        const prev = Number(el[prop]) || 0;
        if ((delta < 0 && prev <= 0) || (delta > 0 && prev >= max - 0.5)) return false;
        const next = Math.max(0, Math.min(max, prev + delta));
        if (typeof el.scrollTo === 'function') {
            try {
                el.scrollTo({ [posKey]: next, behavior: 'instant' });
            } catch {
                try {
                    el.scrollTo({ [posKey]: next });
                } catch {}
            }
            if ((Number(el[prop]) || 0) !== prev) return true;
        }
        el[prop] = next;
        return (Number(el[prop]) || 0) !== prev;
    };

    const tickAutoScroll = (now) => {
        rafScrollId = null;
        if (!state || !state.dragActivated) {
            lastScrollTickAt = 0;
            return;
        }

        const ts = typeof now === 'number' ? now : Date.now();
        const rawDtMs = lastScrollTickAt > 0 ? ts - lastScrollTickAt : 16.67;
        lastScrollTickAt = ts;
        const dtSec = Math.min(0.05, Math.max(0.004, rawDtMs / 1000));

        const x = state.lastX;
        const y = state.lastY;
        const vw = window.innerWidth || document.documentElement?.clientWidth || 0;
        const vh = window.innerHeight || document.documentElement?.clientHeight || 0;
        let scrolled = false;

        const scrollers = state.scrollContainers || collectScrollContainers();
        const docEl = document.scrollingElement || document.documentElement;
        const curWinY = typeof window.scrollY === 'number' ? window.scrollY : (docEl?.scrollTop || 0);
        const winOffsetY = curWinY - (scrollers.initWinY || 0);

        // 1. Vertical scroll: try innermost scrollable ancestor first, cascading outward cleanly
        for (const entry of scrollers.vertical) {
            if (!entry.hasRect) continue;
            const { vTop, vBot } = getVerticalEntryBounds(entry, vh, winOffsetY);
            const deltaY = computeEdgeDelta(y, vTop, vBot, CONTAINER_EDGE_PX, dtSec);
            if (deltaY !== 0) {
                const wholeY = Math.trunc(scrollRemainderY + deltaY);
                if (wholeY !== 0) {
                    if (scrollElementAxis(entry.el, 'y', wholeY)) {
                        scrollRemainderY = (scrollRemainderY + deltaY) - wholeY;
                        scrolled = true;
                        break;
                    }
                } else {
                    scrollRemainderY += deltaY;
                    scrolled = true;
                    break;
                }
            }
        }

        // 2. Fallback to window / document viewport scroll when inner containers did not scroll
        if (!scrolled && vh > 0 && typeof window.scrollBy === 'function') {
            const deltaY = computeEdgeDelta(y, 0, vh, VIEWPORT_EDGE_PX, dtSec);
            if (deltaY !== 0) {
                const wholeY = Math.trunc(scrollRemainderY + deltaY);
                if (wholeY !== 0) {
                    const prevY = curWinY;
                    const hasDocBounds = docEl && typeof docEl.scrollHeight === 'number';
                    const maxWinY = hasDocBounds ? Math.max(0, docEl.scrollHeight - vh) : Infinity;
                    const canScrollWin = (wholeY < 0 && prevY > 0) || (wholeY > 0 && prevY < maxWinY - 0.5);
                    if (canScrollWin) {
                        if (scrollers.docScrollBehaviorSmooth) {
                            window.scrollBy({ top: wholeY, left: 0, behavior: 'instant' });
                        } else {
                            window.scrollBy(0, wholeY);
                        }
                        const afterY = typeof window.scrollY === 'number' ? window.scrollY : (docEl?.scrollTop || 0);
                        if (afterY !== prevY || !hasDocBounds) {
                            scrollRemainderY = (scrollRemainderY + deltaY) - wholeY;
                            scrolled = true;
                        }
                    }
                } else {
                    scrollRemainderY += deltaY;
                    scrolled = true;
                }
            }
        }

        // 3. Optional horizontal edge auto-scroll for wide horizontal-scrolling tables
        for (const entry of scrollers.horizontal) {
            if (!entry.hasRect) continue;
            const hLeft = Math.max(0, entry.left);
            const hRight = vw > 0 ? Math.min(vw, entry.right) : entry.right;
            const deltaX = computeEdgeDelta(x, hLeft, hRight, HORIZONTAL_EDGE_PX, dtSec);
            if (deltaX !== 0) {
                const wholeX = Math.trunc(scrollRemainderX + deltaX);
                if (wholeX !== 0 && scrollElementAxis(entry.el, 'x', wholeX)) {
                    scrollRemainderX = (scrollRemainderX + deltaX) - wholeX;
                    scrolled = true;
                    break;
                }
            }
        }

        if (scrolled) {
            const idx = resolveHoverIndex(state.lastY, null, state.rowEntries);
            if (idx >= 0 && (idx !== state.hoverIdx || state.prevMinIdx === null)) {
                updatePreview(idx);
            }
            if (typeof requestAnimationFrame === 'function') {
                rafScrollId = requestAnimationFrame(tickAutoScroll);
            }
        } else {
            lastScrollTickAt = 0;
            scrollRemainderY = 0;
            scrollRemainderX = 0;
        }
    };

    const scheduleHoverSync = () => {
        if (!state || !state.dragActivated || rafHoverSyncId !== null || typeof requestAnimationFrame !== 'function') {
            return;
        }
        rafHoverSyncId = requestAnimationFrame(() => {
            rafHoverSyncId = null;
            if (!state || !state.dragActivated) return;
            const idx = resolveHoverIndex(state.lastY, null, state.rowEntries);
            if (idx >= 0 && (idx !== state.hoverIdx || state.prevMinIdx === null)) {
                updatePreview(idx);
            }
        });
    };

    const onActiveScroll = () => {
        // Keep drag-selection range synced if user wheels/trackpad-scrolls while holding Shift+Drag
        if (rafScrollId !== null) return;
        scheduleHoverSync();
    };

    const cleanupDrag = ({ commit = false } = {}) => {
        if (!state) return;
        if (commit && state.dragActivated && pendingMove) {
            const pendingIdx = resolveHoverIndex(pendingMove.y, pendingMove.target, state.rowEntries);
            if (pendingIdx >= 0) {
                state.hoverIdx = pendingIdx;
            }
        }
        const current = state;
        state = null;
        stopScrollLoop();
        removeDragIndicator();

        window.removeEventListener('mousemove', onMouseMove);
        window.removeEventListener('mouseup', onMouseUp);
        window.removeEventListener('blur', onCancel);
        window.removeEventListener('keydown', onKeyDown);
        window.removeEventListener('scroll', onActiveScroll, { capture: true });

        const isSingleShiftClick = commit && !current.dragActivated && !current.skipSingleClick;
        const willCommit = Boolean(commit && (current.dragActivated || isSingleShiftClick));

        tableEl.classList.remove('vibe-table-drag-selecting');
        if (current.dragStartHookCalled) {
            adapter.onDragEnd?.(current.rowEntries, { commit: willCommit });
        }
        if (current.bodyLocked) {
            document.body?.classList?.remove('vibe-body-drag-selecting');
        }
        current.dragRootEl?.classList?.remove('vibe-datatable-drag-active');
        const cleanStart = current.dirtyMinIdx !== null ? current.dirtyMinIdx : current.anchorIdx;
        const cleanEnd = current.dirtyMaxIdx !== null ? current.dirtyMaxIdx : current.anchorIdx;
        for (let i = cleanStart; i <= cleanEnd; i++) {
            const entry = current.rowEntries[i];
            if (!entry) continue;
            entry.tr.classList.remove('vibe-row-drag-selecting', 'vibe-row-drag-deselecting');
            adapter.clearPreview?.(entry.tr, { commit: willCommit });
        }

        if (!willCommit) {
            return;
        }

        // Suppress trailing native click after drag or Shift+Click release so links/triggers do not misfire
        clearSuppressClick();
        let suppressed = false;
        const suppressNextClick = (clickEvt) => {
            if (suppressed) return;
            suppressed = true;
            clearSuppressClick();
            clickEvt.preventDefault();
            clickEvt.stopPropagation();
            clickEvt.stopImmediatePropagation?.();
        };
        activeSuppressClick = suppressNextClick;
        document.addEventListener('click', suppressNextClick, { capture: true, once: true });
        setTimeout(clearSuppressClick, 0);

        try { window.getSelection?.()?.removeAllRanges(); } catch {}

        const minIdx = Math.min(current.anchorIdx, current.hoverIdx);
        const maxIdx = Math.max(current.anchorIdx, current.hoverIdx);
        const nextKeys = new Set(current.preDragAllKeys);
        const selectMode = current.anchorWillSelect;
        const touchedRows = [];
        const touchedEntries = [];

        for (let i = minIdx; i <= maxIdx; i++) {
            const entry = current.rowEntries[i];
            if (!entry) continue;
            if (selectMode) {
                nextKeys.add(entry.key);
            } else {
                nextKeys.delete(entry.key);
            }
            touchedRows.push(entry.tr);
            touchedEntries.push(entry);
        }

        adapter.commitSelection?.(nextKeys, {
            selectMode,
            deselectedAny: !selectMode,
            touchedRows,
            touchedEntries,
            rowEntries: current.rowEntries,
            anchorIdx: current.anchorIdx,
            hoverIdx: current.hoverIdx,
        });
    };

    const maybeScheduleAutoScroll = (clientX, clientY) => {
        if (!state || !state.dragActivated || rafScrollId !== null || typeof requestAnimationFrame !== 'function') {
            return;
        }
        const vw = window.innerWidth || document.documentElement?.clientWidth || 0;
        const vh = window.innerHeight || document.documentElement?.clientHeight || 0;
        if (state.scrollContainers && isNearScrollEdge(clientX, clientY, state.scrollContainers, vw, vh)) {
            rafScrollId = requestAnimationFrame(tickAutoScroll);
        }
    };

    const processPointerMove = (clientX, clientY, target) => {
        if (!state || !state.dragActivated) return;
        const hoverIdx = resolveHoverIndex(clientY, target, state.rowEntries);
        if (hoverIdx >= 0 && (hoverIdx !== state.hoverIdx || state.prevMinIdx === null)) {
            updatePreview(hoverIdx);
        } else {
            positionDragIndicator(clientX, clientY);
        }
        maybeScheduleAutoScroll(clientX, clientY);
    };

    const scheduleMoveFlush = () => {
        if (rafMoveId !== null || typeof requestAnimationFrame !== 'function') return;
        rafMoveId = requestAnimationFrame(() => {
            rafMoveId = null;
            const next = pendingMove;
            pendingMove = null;
            if (next && state && state.dragActivated) {
                processPointerMove(next.x, next.y, next.target);
                // Keep frame gate armed for the next frame so continuous pointer moves never run twice in 1 frame
                scheduleMoveFlush();
            }
        });
    };

    const activateDragSession = () => {
        if (!state || state.dragActivated) return;
        state.dragActivated = true;
        state.scrollContainers ||= collectScrollContainers();
        tableEl.classList.add('vibe-table-drag-selecting');
        if (!state.dragStartHookCalled) {
            state.dragStartHookCalled = true;
            adapter.onDragStart?.(state.rowEntries);
        }
        document.body?.classList?.add('vibe-body-drag-selecting');
        state.bodyLocked = true;
        const root = tableEl.closest?.('.vibe-datatable-root') || tableEl.parentElement;
        if (root) {
            root.classList?.add('vibe-datatable-drag-active');
            state.dragRootEl = root;
        }
    };

    const onMouseMove = (e) => {
        if (!state) return;
        if ((typeof e.buttons === 'number' && (e.buttons & 1) === 0)) {
            cleanupDrag({ commit: state.dragActivated });
            return;
        }
        if (!e.shiftKey && !state.dragActivated) {
            cleanupDrag({ commit: false });
            return;
        }

        state.lastX = e.clientX;
        state.lastY = e.clientY;

        if (!state.dragActivated) {
            const dist = Math.hypot(e.clientX - state.startX, e.clientY - state.startY);
            if (dist < DRAG_THRESHOLD_PX) return;
            clearHoldIndicatorTimer();
            activateDragSession();
            try { window.getSelection?.()?.removeAllRanges(); } catch {}
            updateDragIndicator(state.anchorWillSelect, state.rangeCount || 1, state.lastX, state.lastY);
            processPointerMove(e.clientX, e.clientY, e.target);
            scheduleMoveFlush();
            return;
        }

        if (typeof requestAnimationFrame !== 'function') {
            processPointerMove(e.clientX, e.clientY, e.target);
            return;
        }

        if (rafMoveId === null) {
            processPointerMove(e.clientX, e.clientY, e.target);
            scheduleMoveFlush();
        } else {
            pendingMove = { x: e.clientX, y: e.clientY, target: e.target };
        }
    };

    const onMouseUp = () => cleanupDrag({ commit: true });
    const onCancel = () => cleanupDrag({ commit: false });
    const onKeyDown = (e) => {
        if (e.key === 'Escape') {
            blockedEscapeEvents.add(e);
            cleanupDrag({ commit: false });
        }
    };

    const markLastInteracted = () => {
        lastInteractedSelectionTable = tableEl;
    };

    const onMouseDown = (e) => {
        lastInteractedSelectionTable = tableEl;
        clearSuppressClick();
        if (adapter.allowDrag === false) return;
        if (!e.shiftKey || e.button !== 0) return;
        if (adapter.isEnabled && !adapter.isEnabled()) return;
        if (isInputOrActiveEditor(e.target)) return;
        if (e.target?.closest?.('.vibe-table-resize-handle, .vibe-table-reorder-handle, [vibe\\:table\\:resize-handle], [vibe\\:table\\:reorder-handle], [vibe\\:table\\:drag-handle], [vibe\\:table\\:col-handle]')) {
            return;
        }

        const anchorTr = e.target?.closest?.('tr');
        if (!anchorTr) return;

        const rows = adapter.getRows ? adapter.getRows() : [];
        const anchorIdx = rows.indexOf(anchorTr);
        if (anchorIdx < 0) return;

        const initialSelected = adapter.getSelectedKeys ? adapter.getSelectedKeys() : [];
        const preDragAllKeys = new Set(Array.from(initialSelected).map(String));
        const trToIdx = new Map();
        const rowEntries = rows.map((tr, idx) => {
            trToIdx.set(tr, idx);
            const key = String(adapter.getRowKey ? adapter.getRowKey(tr, idx) : idx);
            const wasSelected = adapter.isSelected ? Boolean(adapter.isSelected(tr, key)) : preDragAllKeys.has(key);
            if (wasSelected) preDragAllKeys.add(key);
            return { tr, idx, key, wasSelected };
        });

        const isInteractiveControl = Boolean(
            e.target?.closest?.('a[href], button:not(.vibe-editable-trigger), [role="button"]:not(.vibe-editable-trigger), input[type="checkbox"]') ||
            e.target?.closest?.('label')?.querySelector?.('input, select, textarea')
        );

        // Prevent browser Shift+Click text range selection across table cells unless starting on a link/button/checkbox
        if (!isInteractiveControl) {
            e.preventDefault();
        }

        state = {
            startX: e.clientX,
            startY: e.clientY,
            lastX: e.clientX,
            lastY: e.clientY,
            anchorIdx,
            hoverIdx: anchorIdx,
            prevMinIdx: null,
            prevMaxIdx: null,
            dirtyMinIdx: null,
            dirtyMaxIdx: null,
            anchorWillSelect: !rowEntries[anchorIdx].wasSelected,
            rangeCount: 1,
            dragActivated: false,
            dragStartHookCalled: false,
            bodyLocked: false,
            dragRootEl: null,
            skipSingleClick: isInteractiveControl,
            preDragAllKeys,
            rowEntries,
            trToIdx,
            scrollContainers: null,
        };

        lastShiftReady = false;
        tableEl.classList.remove('vibe-table-shift-ready');
        if (!isInteractiveControl) {
            tableEl.classList.add('vibe-table-drag-selecting');
            state.dragStartHookCalled = true;
            adapter.onDragStart?.(rowEntries);
            updatePreview(anchorIdx);
            clearHoldIndicatorTimer();
            holdIndicatorTimer = setTimeout(() => {
                holdIndicatorTimer = null;
                if (!state || state.dragActivated) return;
                activateDragSession();
                updateDragIndicator(state.anchorWillSelect, state.rangeCount || 1, state.lastX, state.lastY);
                maybeScheduleAutoScroll(state.lastX, state.lastY);
            }, HOLD_INDICATOR_MS);
        }

        window.addEventListener('mousemove', onMouseMove);
        window.addEventListener('mouseup', onMouseUp);
        window.addEventListener('blur', onCancel);
        window.addEventListener('keydown', onKeyDown);
        window.addEventListener('scroll', onActiveScroll, { capture: true, passive: true });
    };

    const shiftController = {
        update: updateShiftReady,
        leave: () => {
            pointerInsideTable = false;
            updateShiftReady(false);
        },
    };
    const onTableEnter = (e) => {
        pointerInsideTable = true;
        hoveredShiftController = shiftController;
        updateShiftReady(Boolean(e?.shiftKey));
    };
    const onTableLeave = () => {
        pointerInsideTable = false;
        if (hoveredShiftController === shiftController) {
            hoveredShiftController = null;
        }
        updateShiftReady(false);
    };

    tableEl.addEventListener('mousedown', onMouseDown);
    tableEl.addEventListener('change', markLastInteracted);
    tableEl.addEventListener('focusin', markLastInteracted);
    tableEl.addEventListener('mouseenter', onTableEnter);
    tableEl.addEventListener('mouseleave', onTableLeave);

    return () => {
        clearSuppressClick();
        cleanupDrag({ commit: false });
        removeDragIndicator();
        lastShiftReady = false;
        tableEl.classList.remove('vibe-table-shift-ready');
        tableEl.removeEventListener('mousedown', onMouseDown);
        tableEl.removeEventListener('change', markLastInteracted);
        tableEl.removeEventListener('focusin', markLastInteracted);
        tableEl.removeEventListener('mouseenter', onTableEnter);
        tableEl.removeEventListener('mouseleave', onTableLeave);
        if (hoveredShiftController === shiftController) {
            hoveredShiftController = null;
        }
        if (lastInteractedSelectionTable === tableEl) {
            lastInteractedSelectionTable = null;
        }
        registeredSelectionTables.delete(tableEl);
        shiftDragBoundTables.delete(tableEl);
    };
}

const pinnedColumnObservers = new WeakMap();
const pinnedScrollWrappers = new WeakSet();

function syncPinnedWrapperScrollEdges(wrapper) {
    if (!wrapper) return;
    const maxScroll = Math.max(0, wrapper.scrollWidth - wrapper.clientWidth);
    const absLeft = Math.abs(wrapper.scrollLeft);
    wrapper.classList.toggle('vibe-table-scroll-start', maxScroll > 2 && absLeft > 2);
    wrapper.classList.toggle('vibe-table-scroll-end', maxScroll > 2 && (maxScroll - absLeft) > 2);
}

const pendingPinnedRafs = new WeakMap();

export function syncPinnedTableColumns(tableEl, options = {}) {
    if (!tableEl) return;
    const pinAttr = options.pinAttr || 'vibe:table:pin';
    const hasPinnedClass = options.hasPinnedClass || 'vibe-table-has-pinned';

    const headerRow = tableEl.querySelector(':scope > thead > tr:first-child');
    const ths = headerRow ? Array.from(headerRow.children).filter((el) => el.tagName === 'TH') : [];
    if (ths.length === 0) return;

    // Read all layout metrics BEFORE any DOM writes to avoid forced synchronous reflow.
    const specs = ths.map((th, idx) => {
        const raw = th.getAttribute(pinAttr);
        const side = raw === 'left' || raw === 'right'
            ? raw
            : (th.classList.contains('vibe-table-pin-left') ? 'left' : (th.classList.contains('vibe-table-pin-right') ? 'right' : null));
        const hidden = typeof getComputedStyle === 'function' && getComputedStyle(th).display === 'none';
        const width = hidden ? 0 : (th.getBoundingClientRect().width || th.offsetWidth || 0);
        return { idx, side, hidden, width, offset: 0, edge: false };
    });

    const wrapper = tableEl.parentElement;
    const isScrollableWrapper = Boolean(wrapper && wrapper.classList.contains('vibe-table-scrollable'));
    const theadH = isScrollableWrapper ? (headerRow?.parentElement?.getBoundingClientRect().height || 0) : 0;
    const tfootH = isScrollableWrapper ? (tableEl.querySelector(':scope > tfoot')?.getBoundingClientRect().height || 0) : 0;

    let leftAcc = 0;
    let lastLeftIdx = -1;
    for (let i = 0; i < specs.length; i++) {
        const s = specs[i];
        if (!s.hidden && s.side === 'left') {
            s.offset = Math.round(leftAcc);
            leftAcc += s.width;
            lastLeftIdx = i;
        }
    }
    if (lastLeftIdx >= 0) specs[lastLeftIdx].edge = true;

    let rightAcc = 0;
    let firstRightIdx = -1;
    for (let i = specs.length - 1; i >= 0; i--) {
        const s = specs[i];
        if (!s.hidden && s.side === 'right') {
            s.offset = Math.round(rightAcc);
            rightAcc += s.width;
            firstRightIdx = i;
        }
    }
    if (firstRightIdx >= 0) specs[firstRightIdx].edge = true;

    const hasAnyPinned = specs.some((s) => s.side === 'left' || s.side === 'right');
    if (tableEl.classList.contains(hasPinnedClass) !== hasAnyPinned) {
        tableEl.classList.toggle(hasPinnedClass, hasAnyPinned);
    }

    const rows = tableEl.querySelectorAll(':scope > thead > tr, :scope > tbody > tr, :scope > tfoot > tr');
    for (let r = 0; r < rows.length; r++) {
        const cells = rows[r].children;
        let hasColspan = false;
        for (let c = 0; c < cells.length; c++) {
            if (Number(cells[c].getAttribute('colspan') || 1) > 1) {
                hasColspan = true;
                break;
            }
        }
        if (hasColspan) continue;
        const limit = Math.min(specs.length, cells.length);
        for (let i = 0; i < limit; i++) {
            const cell = cells[i];
            const spec = specs[i];
            const wantLeft = spec.side === 'left';
            const wantRight = spec.side === 'right';
            const wantLeftEdge = wantLeft && spec.edge;
            const wantRightEdge = wantRight && spec.edge;
            const cl = cell.classList;
            if (cl.contains('vibe-table-pin-left') !== wantLeft) cl.toggle('vibe-table-pin-left', wantLeft);
            if (cl.contains('vibe-table-pin-right') !== wantRight) cl.toggle('vibe-table-pin-right', wantRight);
            if (cl.contains('vibe-table-pin-left-edge') !== wantLeftEdge) cl.toggle('vibe-table-pin-left-edge', wantLeftEdge);
            if (cl.contains('vibe-table-pin-right-edge') !== wantRightEdge) cl.toggle('vibe-table-pin-right-edge', wantRightEdge);
            if (spec.side) {
                const nextOffset = `${spec.offset}px`;
                if (cell.style.getPropertyValue('--vibe-pin-offset') !== nextOffset) {
                    cell.style.setProperty('--vibe-pin-offset', nextOffset);
                }
            } else if (cell.style.getPropertyValue('--vibe-pin-offset') !== '') {
                cell.style.removeProperty('--vibe-pin-offset');
            }
        }
    }

    if (wrapper) {
        if (isScrollableWrapper) {
            if (theadH > 0) {
                const nextTop = `${Math.ceil(theadH)}px`;
                if (wrapper.style.getPropertyValue('--vibe-table-sticky-top') !== nextTop) {
                    wrapper.style.setProperty('--vibe-table-sticky-top', nextTop);
                }
            }
            if (tfootH > 0) {
                const nextBottom = `${Math.ceil(tfootH)}px`;
                if (wrapper.style.getPropertyValue('--vibe-table-sticky-bottom') !== nextBottom) {
                    wrapper.style.setProperty('--vibe-table-sticky-bottom', nextBottom);
                }
            }
        }
        if (hasAnyPinned) {
            syncPinnedWrapperScrollEdges(wrapper);
            if (!pinnedScrollWrappers.has(wrapper)) {
                pinnedScrollWrappers.add(wrapper);
                wrapper.addEventListener('scroll', () => syncPinnedWrapperScrollEdges(wrapper), { passive: true });
            }
        }
    }

    if (hasAnyPinned && typeof ResizeObserver !== 'undefined' && !pinnedColumnObservers.has(tableEl)) {
        const ro = new ResizeObserver(() => {
            if (pendingPinnedRafs.has(tableEl)) return;
            const raf = typeof requestAnimationFrame === 'function'
                ? requestAnimationFrame(() => {
                      pendingPinnedRafs.delete(tableEl);
                      syncPinnedTableColumns(tableEl, options);
                  })
                : null;
            if (raf !== null) {
                pendingPinnedRafs.set(tableEl, raf);
            } else {
                syncPinnedTableColumns(tableEl, options);
            }
        });
        ro.observe(tableEl);
        pinnedColumnObservers.set(tableEl, ro);
    }
}

export function upgradeAlpineComponent(instance, real) {
    if (!instance || !real || typeof real !== 'object') return false;
    const rawTarget = (typeof window !== 'undefined' && window.Alpine?.raw)
        ? window.Alpine.raw(instance)
        : instance;
    const descriptors = Object.getOwnPropertyDescriptors(real);
    const dataUpdates = [];
    let realInit = null;

    for (const [key, desc] of Object.entries(descriptors)) {
        if (key === 'init' && typeof desc.value === 'function') {
            realInit = desc.value;
            continue;
        }
        if (key.startsWith('$')) continue;
        const isDataProp = 'value' in desc && typeof desc.value !== 'function';
        const targetDesc = Object.getOwnPropertyDescriptor(rawTarget, key);
        if (isDataProp && targetDesc) {
            // Preserve existing accessor descriptors (e.g. Livewire $wire.entangle)
            if ('value' in targetDesc) {
                dataUpdates.push([key, desc.value]);
            }
        } else {
            Object.defineProperty(rawTarget, key, desc);
        }
    }

    for (const [key, val] of dataUpdates) {
        instance[key] = val;
    }

    if (realInit) {
        rawTarget.init = realInit;
        instance.init();
    }
    return true;
}

export const VibeCore = {
    getPrefix,
    extractEventTarget,
    evalCallback,
    parseCallbackExpression,
    isSameOriginUrl,
    normalizeRequestMap,
    mergeRequestHeaders,
    appendUrlParams,
    configureApi,
    buildApiHeadersSync,
    buildApiRequest,
    apiFetch,
    applyApiRequestToXhr,
    submitDeleteRequest,
    notify: notifyVibe,
    parseHttpError,
    storage: VibeStorage,
    playAudio: playAudioFeedback,
    preloadAudio: preloadAudioFeedback,
    resolveAudio: resolveAudioFeedback,
    registerSound,
    registerSounds,
    unregisterSound,
    getSoundPresets,
    isAudioUrl,
    decodeHtml,
    sanitizeHtmlFragment,
    setSafeHtml,
    isSafeUrl,
    getScrollContainer,
    getStickyHeaderOffset,
    copy: copyToClipboard,
    clipboard: VibeClipboard,
    replayButtonAnimation,
    initButtonAnimations,
    bindDialogLightDismissFallback,
    bindLightDismissFallback: bindDialogLightDismissFallback,
    hasClippingAncestor,
    positionFloatingPopover,
    resetFloatingPopover,
    initFormA11y,
    initChoiceGroups,
    hasOpenBlockingOverlay,
    attachShiftDragRowSelection,
    syncPinnedTableColumns,
    upgradeAlpineComponent,
    motion: VibeMotion,
};

if (typeof window !== 'undefined') {
    window.VibeCore = VibeCore;
    window.VibeClipboard = VibeClipboard;
    window.VibeSound = {
        play: playAudioFeedback,
        preload: preloadAudioFeedback,
        resolve: resolveAudioFeedback,
        register: registerSound,
        registerAll: registerSounds,
        unregister: unregisterSound,
        presets: getSoundPresets,
        isAudioUrl,
    };
    initClipboardCommands();
    initButtonAnimations();
    initFormA11y();
    initChoiceGroups();
}

export default VibeCore;
