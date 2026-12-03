/**
 * Vibe UI - Shared Core Utilities
 * Consolidates storage, event normalization, clipboard, safe DOM/HTML, audio,
 * dialog fallbacks, scroll utilities, and accessible form error syncing.
 */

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

export function playAudioFeedback(sound) {
    if (!sound) return;
    if (typeof sound === 'string' && sound.length > 5) {
        try {
            const p = new Audio(sound).play();
            if (p !== undefined) p.catch((e) => console.warn('Audio play failed:', e));
        } catch (e) {
            console.warn('Audio play failed:', e);
        }
        return;
    }

    try {
        if (!window.vibeAudioContext || window.vibeAudioContext.state === 'closed') {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (AudioCtx) window.vibeAudioContext = new AudioCtx();
        }
        const ctx = window.vibeAudioContext;
        if (!ctx) return;
        if (ctx.state === 'suspended') ctx.resume().catch(() => {});

        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.connect(gain);
        gain.connect(ctx.destination);

        const now = ctx.currentTime;
        osc.type = 'sine';
        osc.frequency.setValueAtTime(800, now);
        osc.frequency.exponentialRampToValueAtTime(300, now + 0.12);

        gain.gain.setValueAtTime(0.3, now);
        gain.gain.exponentialRampToValueAtTime(0.001, now + 0.12);

        osc.start(now);
        osc.stop(now + 0.12);
    } catch (e) {
        console.warn('Web Audio API error:', e);
    }
}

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
                const val = attr.value.trim();
                if ((name === 'href' || name === 'src') && /^\s*(javascript|vbscript|data:(?!image\/(png|jpeg|jpg|webp|gif|avif);))/i.test(val)) {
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
    if (docsScroll && (!el || docsScroll.contains(el))) return docsScroll;
    let parent = el ? el.parentElement : null;
    while (parent && parent !== document.body && parent !== document.documentElement) {
        const style = window.getComputedStyle(parent);
        if (style.overflowY === 'auto' || style.overflowY === 'scroll') return parent;
        parent = parent.parentElement;
    }
    return window;
}

export function getStickyHeaderOffset(scrollContainer, defaultOffset = 40) {
    const stickyHeader = (scrollContainer && scrollContainer !== window)
        ? scrollContainer.querySelector('header.sticky, header.vibe-header-variant-sticky, .has-sticky-header > header')
        : document.querySelector('header.sticky, header.vibe-header-variant-sticky');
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
    decodeHtml,
    sanitizeHtmlFragment,
    setSafeHtml,
    isSafeUrl,
    getScrollContainer,
    getStickyHeaderOffset,
    copy: copyToClipboard,
    clipboard: VibeClipboard,
    bindDialogLightDismissFallback,
    bindLightDismissFallback: bindDialogLightDismissFallback,
    initFormA11y,
};

if (typeof window !== 'undefined') {
    window.VibeCore = VibeCore;
    window.VibeClipboard = VibeClipboard;
    initClipboardCommands();
    initFormA11y();
}

export default VibeCore;
