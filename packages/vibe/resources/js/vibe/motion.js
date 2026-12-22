/**
 * Vibe UI - Motion Utility Engine (`VibeMotion`)
 * Extensible, interrupt-safe animation runtime powered by `motion`,
 * shared across Blade (`window.VibeMotion` / `$vibe.motion`) and React (`vibeui`).
 */
import { animate as motionEngineAnimate, scroll as motionEngineScroll, spring } from 'motion';

export const MOTION_EASE = {
    outExpo: [0.16, 1, 0.3, 1],
    outQuart: [0.22, 1, 0.36, 1],
    exit: [0.32, 0.72, 0, 1],
};

export const MOTION_SPRING = {
    snappy: { type: spring, stiffness: 420, damping: 28 },
    popover: { type: spring, stiffness: 450, damping: 17, mass: 0.58 },
    bouncy: { type: spring, stiffness: 460, damping: 16 },
    soft: { type: spring, stiffness: 280, damping: 26 },
    sheet: { type: spring, stiffness: 360, damping: 28, mass: 0.9 },
};

const BUILTIN_PRESETS = {
    'fade-in': () => ({
        keyframes: { opacity: [0.001, 1] },
        options: { duration: 0.42, ease: MOTION_EASE.outExpo },
    }),
    'fade-up': ({ distance = 14 } = {}) => ({
        keyframes: { opacity: [0.001, 1], y: [distance, 0] },
        options: { duration: 0.48, ease: MOTION_EASE.outExpo },
    }),
    'fade-down': ({ distance = 14 } = {}) => ({
        keyframes: { opacity: [0.001, 1], y: [-distance, 0] },
        options: { duration: 0.48, ease: MOTION_EASE.outExpo },
    }),
    'slide-left': ({ distance = 36 } = {}) => ({
        keyframes: { opacity: [0.001, 1], x: [distance, 0] },
        options: { duration: 0.5, ease: MOTION_EASE.outQuart },
    }),
    'slide-right': ({ distance = 36 } = {}) => ({
        keyframes: { opacity: [0.001, 1], x: [-distance, 0] },
        options: { duration: 0.5, ease: MOTION_EASE.outQuart },
    }),
    'zoom-in': ({ scale = 0.92 } = {}) => ({
        keyframes: { opacity: [0.001, 1], scale: [scale, 1] },
        options: { duration: 0.44, ease: MOTION_EASE.outExpo },
    }),
    'zoom-out': ({ scale = 1.08 } = {}) => ({
        keyframes: { opacity: [0.001, 1], scale: [scale, 1] },
        options: { duration: 0.44, ease: MOTION_EASE.outExpo },
    }),
    'blur-in': ({ distance = 10 } = {}) => ({
        keyframes: { opacity: [0.001, 1], y: [distance, 0], filter: ['blur(8px)', 'blur(0px)'] },
        options: { duration: 0.56, ease: MOTION_EASE.outExpo },
    }),
    'flip-up': ({ distance = 12 } = {}) => ({
        keyframes: { opacity: [0.001, 1], y: [distance, 0], rotateX: [16, 0] },
        options: { duration: 0.54, ease: MOTION_EASE.outExpo },
    }),
    pop: ({ scale = 0.88 } = {}) => ({
        keyframes: { opacity: [0.001, 1], scale: [scale, 1] },
        options: { ...MOTION_SPRING.bouncy },
    }),
    bounce: ({ scale = 1.09 } = {}) => ({
        keyframes: { scale: [1, scale, 0.97, 1] },
        options: { duration: 0.5, times: [0, 0.32, 0.68, 1], ease: MOTION_EASE.outExpo },
    }),
    pulse: ({ scale = 1.045 } = {}) => ({
        keyframes: { scale: [1, scale, 1], opacity: [1, 0.82, 1] },
        options: { duration: 0.6, times: [0, 0.45, 1], ease: MOTION_EASE.outQuart },
    }),
    shake: ({ distance = 6 } = {}) => ({
        keyframes: { x: [0, -distance, distance, -distance * 0.65, distance * 0.65, 0] },
        options: { duration: 0.42, ease: MOTION_EASE.outQuart },
    }),
    wiggle: () => ({
        keyframes: { rotate: [0, -4, 4, -2.5, 2.5, 0] },
        options: { duration: 0.48, ease: MOTION_EASE.outQuart },
    }),
    float: ({ distance = 6 } = {}) => ({
        keyframes: { y: [0, -distance, 0] },
        options: { duration: 2.2, ease: 'easeInOut', repeat: Infinity },
    }),
};

const presetRegistry = new Map(Object.entries(BUILTIN_PRESETS));
const PRESET_ALIASES = {
    fadeIn: 'fade-in',
    fadeUp: 'fade-up',
    fadeDown: 'fade-down',
    slideLeft: 'slide-left',
    slideRight: 'slide-right',
    zoomIn: 'zoom-in',
    zoomOut: 'zoom-out',
    blurIn: 'blur-in',
    flipUp: 'flip-up',
    popIn: 'pop',
};
const customPresetOptions = new Map();
const activeElementAnimations = new WeakMap();
const activeControls = new Set();
const activeObservers = new Set();
const activeCleanups = new Set();
const activePageCleanups = new Set();
let initializedElements = new WeakSet();
let initializedStaggerElements = new WeakSet();
let activePageBlocks = new WeakSet();

export function isReducedMotion() {
    if (typeof window === 'undefined') return false;
    if (window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches) {
        return true;
    }
    try {
        const raw = window.localStorage?.getItem('vibe-appearance');
        if (raw) {
            const parsed = JSON.parse(raw);
            if (parsed && parsed.reduceMotion === true) {
                return true;
            }
        }
    } catch {
        // Ignore storage errors
    }
    return false;
}

function createNoopControl() {
    const resolved = Promise.resolve();
    return {
        finished: resolved,
        stop() {},
        pause() {},
        play() {},
        then(onFulfilled, onRejected) {
            return resolved.then(onFulfilled, onRejected);
        },
    };
}

export function safeAnimate(target, keyframes, options = {}) {
    if (typeof window === 'undefined' || typeof document === 'undefined') {
        return createNoopControl();
    }
    try {
        const resolvedOpts = isReducedMotion()
            ? { ...options, duration: 0, delay: 0, repeat: 0 }
            : options;
        return motionEngineAnimate(target, keyframes, resolvedOpts);
    } catch {
        // Fallback for non-WAAPI runtimes such as minimal jsdom test environments
        if (typeof target === 'number' && typeof keyframes === 'number') {
            options?.onUpdate?.(keyframes);
            options?.onComplete?.();
        } else {
            for (const el of resolveElements(target)) {
                if (keyframes && typeof keyframes === 'object' && 'opacity' in keyframes) {
                    const op = Array.isArray(keyframes.opacity) ? keyframes.opacity.at(-1) : keyframes.opacity;
                    if (op !== undefined && el.style) el.style.opacity = String(op);
                }
            }
        }
        return createNoopControl();
    }
}

export function resolveElements(target) {
    if (!target || typeof document === 'undefined') return [];
    if (typeof target === 'string') {
        try {
            return Array.from(document.querySelectorAll(target));
        } catch {
            return [];
        }
    }
    if (typeof Element !== 'undefined' && target instanceof Element) {
        return [target];
    }
    if (typeof target[Symbol.iterator] === 'function') {
        return Array.from(target).filter((el) => typeof Element !== 'undefined' && el instanceof Element);
    }
    return [];
}

function resolveFirstElement(target) {
    return resolveElements(target)[0] || null;
}

function parseNumeric(val, fallback) {
    if (val === null || val === undefined || val === '') return fallback;
    const n = Number.parseFloat(val);
    return Number.isFinite(n) ? n : fallback;
}

function parseRepeat(val) {
    if (val === null || val === undefined || val === '' || val === 'none' || val === 'false') {
        return undefined;
    }
    if (val === Infinity || val === 'infinite' || val === 'Infinity') {
        return Infinity;
    }
    const n = Number.parseInt(String(val), 10);
    return Number.isFinite(n) && n > 0 ? n : undefined;
}

function resolveEase(ease) {
    if (!ease) return null;
    if (typeof ease === 'string') {
        if (MOTION_SPRING[ease]) return { ...MOTION_SPRING[ease], _isSpring: true };
        if (MOTION_EASE[ease]) return { ease: MOTION_EASE[ease], _isSpring: false };
        return { ease, _isSpring: false };
    }
    return { ease, _isSpring: false };
}

function wrapControlGroup(controls) {
    const valid = controls.filter(Boolean);
    const arr = Object.assign([...valid], {
        finished: Promise.all(valid.map((c) => c?.finished).filter(Boolean)),
        stop() {
            valid.forEach((c) => c?.stop?.());
        },
        pause() {
            valid.forEach((c) => c?.pause?.());
        },
        play() {
            valid.forEach((c) => c?.play?.());
        },
    });
    return arr;
}

function attachOffscreenAutoPause(el, ctrl) {
    if (typeof IntersectionObserver === 'undefined' || !el || !ctrl) return;
    const observer = new IntersectionObserver(
        (entries) => {
            if (entries.some((entry) => entry.isIntersecting)) {
                ctrl.play?.();
            } else {
                ctrl.pause?.();
            }
        },
        { threshold: 0 },
    );
    observer.observe(el);
    activeObservers.add(observer);
    const origStop = ctrl.stop?.bind(ctrl);
    ctrl.stop = () => {
        observer.disconnect();
        activeObservers.delete(observer);
        origStop?.();
    };
}

export function playMotion(target, keyframes, options = {}) {
    const elements = resolveElements(target);
    if (elements.length === 0 || !keyframes) {
        return wrapControlGroup([]);
    }

    const {
        keepTransform = false,
        ease,
        repeat,
        ...rest
    } = options;

    const resolvedRepeat = parseRepeat(repeat);
    const resolvedEase = resolveEase(ease);
    const animOpts = { ...rest };

    if (resolvedEase) {
        const { _isSpring, ...easeProps } = resolvedEase;
        if (_isSpring && resolvedRepeat !== Infinity) {
            delete animOpts.ease;
            delete animOpts.duration;
            Object.assign(animOpts, easeProps);
        } else if (!_isSpring) {
            delete animOpts.type;
            delete animOpts.stiffness;
            delete animOpts.damping;
            delete animOpts.mass;
            Object.assign(animOpts, easeProps);
        }
    }

    if (resolvedRepeat !== undefined) {
        animOpts.repeat = resolvedRepeat;
        if (animOpts.type === spring) {
            delete animOpts.type;
            delete animOpts.stiffness;
            delete animOpts.damping;
            delete animOpts.mass;
            animOpts.duration = animOpts.duration ?? 0.6;
            animOpts.ease = animOpts.ease ?? MOTION_EASE.outQuart;
        }
    }

    const reduced = isReducedMotion();
    if (reduced) {
        const controls = elements.map((el) => {
            activeElementAnimations.get(el)?.stop?.();
            activeElementAnimations.delete(el);
            if (!keepTransform && el.style) {
                el.style.transform = '';
                el.style.filter = '';
            }
            if ('opacity' in keyframes && el.style) {
                const finalOpacity = Array.isArray(keyframes.opacity) ? keyframes.opacity.at(-1) : keyframes.opacity;
                if (finalOpacity !== undefined) {
                    el.style.opacity = String(finalOpacity);
                }
            }
            return createNoopControl();
        });
        return wrapControlGroup(controls);
    }

    return wrapControlGroup(
        elements.map((el) => {
            activeElementAnimations.get(el)?.stop?.();
            let stopped = false;
            const ctrl = safeAnimate(el, keyframes, animOpts);
            if (!ctrl) return null;

            const origStop = ctrl.stop?.bind(ctrl);
            ctrl.stop = () => {
                stopped = true;
                activeControls.delete(ctrl);
                if (activeElementAnimations.get(el) === ctrl) {
                    activeElementAnimations.delete(el);
                }
                origStop?.();
            };

            activeElementAnimations.set(el, ctrl);
            activeControls.add(ctrl);

            if (animOpts.repeat === Infinity) {
                attachOffscreenAutoPause(el, ctrl);
            } else {
                ctrl.finished
                    ?.then?.(() => {
                        activeControls.delete(ctrl);
                        if (activeElementAnimations.get(el) === ctrl) {
                            activeElementAnimations.delete(el);
                        }
                        if (!stopped && !keepTransform && el.isConnected && el.style) {
                            el.style.transform = '';
                            el.style.filter = '';
                        }
                    })
                    ?.catch?.(() => {
                        activeControls.delete(ctrl);
                        if (activeElementAnimations.get(el) === ctrl) {
                            activeElementAnimations.delete(el);
                        }
                    });
            }

            return ctrl;
        }),
    );
}

export function registerMotion(name, definition, defaultOpts = {}) {
    if (typeof name !== 'string') return false;
    const rawKey = name.trim();
    const key = PRESET_ALIASES[rawKey] || rawKey;
    if (!key) return false;
    if (typeof definition !== 'function' && (!definition || typeof definition !== 'object')) {
        return false;
    }
    const storedDef =
        typeof definition === 'function' || 'keyframes' in definition
            ? definition
            : { keyframes: definition };
    presetRegistry.set(key, storedDef);
    if (defaultOpts && Object.keys(defaultOpts).length > 0) {
        customPresetOptions.set(key, defaultOpts);
    } else {
        customPresetOptions.delete(key);
    }
    return true;
}

export function unregisterMotion(name) {
    if (typeof name !== 'string') return false;
    const rawKey = name.trim();
    const key = PRESET_ALIASES[rawKey] || rawKey;
    if (Object.prototype.hasOwnProperty.call(BUILTIN_PRESETS, key)) {
        return false;
    }
    customPresetOptions.delete(key);
    return presetRegistry.delete(key);
}

export function getMotionPresets() {
    return Array.from(presetRegistry.keys());
}

export function presetMotion(name, target, options = {}) {
    const resolvedName = PRESET_ALIASES[name] || name;
    const def = presetRegistry.get(resolvedName);
    if (!def) return wrapControlGroup([]);

    const defaults = customPresetOptions.get(resolvedName) || {};
    const merged = { ...defaults, ...options };
    const {
        distance,
        scale,
        delay,
        duration,
        ease,
        repeat,
        keepTransform,
        ...extra
    } = merged;

    const resolved = typeof def === 'function' ? def({ distance, scale, ...extra }) : def;
    if (!resolved || !resolved.keyframes) {
        return wrapControlGroup([]);
    }

    const finalOptions = { ...(resolved.options || {}) };
    if (delay !== undefined) finalOptions.delay = delay;
    if (duration !== undefined) finalOptions.duration = duration;
    if (ease !== undefined) finalOptions.ease = ease;
    if (repeat !== undefined) finalOptions.repeat = repeat;
    if (keepTransform !== undefined) finalOptions.keepTransform = keepTransform;

    return playMotion(target, resolved.keyframes, finalOptions);
}

export function staggerMotion(targets, presetOrFn = 'fade-up', options = {}) {
    const elements = resolveElements(targets);
    if (elements.length === 0) return wrapControlGroup([]);

    const { step: explicitStep, stagger: staggerAlias, delay = 0, ...rest } = options;
    const step = explicitStep ?? staggerAlias ?? 0.06;

    return wrapControlGroup(
        elements.map((el, index) => {
            const itemDelay = delay + index * step;
            if (typeof presetOrFn === 'function') {
                return presetOrFn(el, index, { ...rest, delay: itemDelay });
            }
            return presetMotion(presetOrFn, el, { ...rest, delay: itemDelay });
        }),
    );
}

export function sequenceMotion(steps = []) {
    let cancelled = false;
    const running = [];

    const finished = (async () => {
        for (const rawStep of steps) {
            if (cancelled) break;
            const step = Array.isArray(rawStep)
                ? {
                      target: rawStep[0],
                      ...(typeof rawStep[1] === 'object' && rawStep[1] !== null
                          ? { keyframes: rawStep[1] }
                          : { preset: rawStep[1] }),
                      options: rawStep[2] || {},
                  }
                : rawStep;
            if (!step?.target) continue;

            let ctrl = null;
            if (step.keyframes) {
                ctrl = playMotion(step.target, step.keyframes, step.options || {});
            } else if (step.preset === 'count') {
                const { from = 0, to, ...countOpts } = step.options || {};
                ctrl = countMotionTo(step.target, from, to, countOpts);
            } else if (step.preset) {
                ctrl = presetMotion(step.preset, step.target, step.options || {});
            }

            if (ctrl) {
                running.push(ctrl);
                if (step.wait !== false && ctrl.finished) {
                    try {
                        await ctrl.finished;
                    } catch {
                        // Ignore cancelled step rejections
                    }
                }
            }
        }
    })();

    return {
        finished,
        stop() {
            cancelled = true;
            running.forEach((ctrl) => ctrl?.stop?.());
        },
    };
}

export function onRevealMotion(target, callback, { once = true, threshold = 0.1, rootMargin = '0px' } = {}) {
    const elements = resolveElements(target);
    if (elements.length === 0 || typeof callback !== 'function') {
        return () => {};
    }

    if (typeof IntersectionObserver === 'undefined' || isReducedMotion()) {
        elements.forEach((el) => {
            if (typeof requestAnimationFrame === 'function') {
                requestAnimationFrame(() => {
                    if (el.isConnected) callback(el);
                });
            } else if (el.isConnected) {
                callback(el);
            }
        });
        return () => {};
    }

    const revealed = new WeakSet();
    const observer = new IntersectionObserver(
        (entries) => {
            for (const entry of entries) {
                if (!entry.isIntersecting) continue;
                const el = entry.target;
                if (once && revealed.has(el)) continue;
                revealed.add(el);
                if (once) observer.unobserve(el);
                requestAnimationFrame(() => {
                    if (el.isConnected) callback(el);
                });
            }
        },
        { threshold, rootMargin },
    );

    elements.forEach((el) => observer.observe(el));
    activeObservers.add(observer);

    const disconnect = () => {
        observer.disconnect();
        activeObservers.delete(observer);
        activeCleanups.delete(disconnect);
    };
    activeCleanups.add(disconnect);
    return disconnect;
}

function resolveAutoScrollContainer(el) {
    if (typeof document === 'undefined') return undefined;
    const docsScroll = document.getElementById('docs-main-scroll');
    if (docsScroll && (!el || docsScroll.contains(el))) {
        const cs = window.getComputedStyle(docsScroll);
        if (cs.overflowY === 'auto' || cs.overflowY === 'scroll') {
            return docsScroll;
        }
    }
    let parent = el?.parentElement || null;
    while (parent && parent !== document.body && parent !== document.documentElement) {
        const cs = window.getComputedStyle(parent);
        if (cs.overflowY === 'auto' || cs.overflowY === 'scroll') {
            return parent;
        }
        parent = parent.parentElement;
    }
    return undefined;
}

export function scrollMotion(targetOrCallback, keyframes, options = {}) {
    if (typeof window === 'undefined' || typeof document === 'undefined' || isReducedMotion()) {
        return () => {};
    }

    let stopScroll = null;
    const opts = { ...options };

    if (typeof opts.container === 'string') {
        opts.container = document.querySelector(opts.container) || undefined;
    } else if (opts.container === 'auto') {
        const refEl = typeof targetOrCallback === 'function' ? opts.target : resolveFirstElement(targetOrCallback);
        opts.container = resolveAutoScrollContainer(refEl);
    }

    if (typeof opts.target === 'string') {
        opts.target = document.querySelector(opts.target) || undefined;
    }

    try {
        if (typeof targetOrCallback === 'function') {
            stopScroll = motionEngineScroll(targetOrCallback, opts);
        } else {
            const elements = resolveElements(targetOrCallback);
            if (elements.length === 0 || !keyframes) return () => {};
            if (opts.container === undefined && !opts.source) {
                const autoContainer = resolveAutoScrollContainer(elements[0]);
                if (autoContainer) opts.container = autoContainer;
            }
            const anim = safeAnimate(elements, keyframes, { ease: 'linear', ...(opts.animate || {}) });
            stopScroll = motionEngineScroll(anim, opts);
        }
    } catch {
        return () => {};
    }

    const cleanup = () => {
        try {
            stopScroll?.();
        } catch {}
        activeCleanups.delete(cleanup);
    };
    activeCleanups.add(cleanup);
    return cleanup;
}

function parseNumericToken(raw) {
    const match = String(raw ?? '').trim().match(/^([^\d\-+]*?)([\-+]?[\d,]+(?:\.\d+)?)(.*)$/);
    if (!match) return null;
    const prefix = match[1];
    const numStr = match[2];
    const suffix = match[3];
    const hasComma = numStr.includes(',');
    const decimals = numStr.includes('.') ? numStr.split('.')[1].length : 0;
    const number = Number.parseFloat(numStr.replace(/,/g, ''));
    if (!Number.isFinite(number)) return null;
    return { prefix, number, decimals, hasComma, suffix };
}

function formatNumericToken(val, token) {
    const [intPart, decPart] = val.toFixed(token.decimals).split('.');
    const formattedInt = token.hasComma ? intPart.replace(/\B(?=(\d{3})+(?!\d))/g, ',') : intPart;
    return `${token.prefix}${formattedInt}${decPart === undefined ? '' : `.${decPart}`}${token.suffix}`;
}

export function countMotionTo(
    target,
    from,
    to,
    { duration = 0.85, delay = 0, bounce = true, tickInterval = 95, format } = {},
) {
    const el = resolveFirstElement(target);
    if (!el) return null;

    const rawTo = to === undefined ? (readMotionAttr(el, 'to') ?? el.textContent) : to;
    const parsedToken = parseNumericToken(rawTo);
    if (!parsedToken && typeof to !== 'number') {
        return createNoopControl();
    }
    const token = parsedToken || {
        prefix: '',
        number: Number.parseFloat(String(rawTo ?? 0)) || 0,
        decimals: 0,
        hasComma: false,
        suffix: '',
    };
    const endValue = typeof to === 'number' ? to : token.number;
    const fromToken = from === undefined ? null : parseNumericToken(from);
    const startValue = typeof from === 'number' ? from : fromToken ? fromToken.number : 0;
    const formatter = typeof format === 'function' ? format : (v) => formatNumericToken(v, token);

    if (isReducedMotion()) {
        el.textContent = formatter(endValue);
        return createNoopControl();
    }

    activeElementAnimations.get(el)?.stop?.();
    if (delay > 0 && startValue === 0) {
        el.textContent = formatter(0);
    }

    if (typeof window !== 'undefined' && typeof getComputedStyle === 'function' && el.style) {
        const align = getComputedStyle(el).textAlign;
        el.style.transformOrigin =
            align === 'center' ? 'center center' : align === 'right' || align === 'end' ? 'right center' : 'left center';
    }

    let tickAnim = null;
    let lastRendered = el.textContent;
    let lastTickAt = 0;

    const ctrl = safeAnimate(startValue, endValue, {
        duration,
        delay,
        ease: MOTION_EASE.outExpo,
        onUpdate: (latest) => {
            const nextText = formatter(latest);
            if (nextText === lastRendered) return;
            lastRendered = nextText;
            el.textContent = nextText;
            if (!bounce) return;

            const now = typeof performance !== 'undefined' ? performance.now() : Date.now();
            if (now - lastTickAt >= tickInterval) {
                lastTickAt = now;
                tickAnim?.stop?.();
                tickAnim = safeAnimate(el, { scale: [1, 1.075, 1] }, { duration: 0.14, ease: MOTION_EASE.outExpo });
            }
        },
        onComplete: () => {
            el.textContent = formatter(endValue);
            if (bounce) {
                tickAnim?.stop?.();
                tickAnim = safeAnimate(
                    el,
                    { scale: [1, 1.09, 0.985, 1] },
                    { duration: 0.32, times: [0, 0.35, 0.7, 1], ease: MOTION_EASE.outExpo },
                );
                tickAnim.finished
                    ?.then?.(() => {
                        if (el.isConnected && el.style) el.style.transform = '';
                    })
                    ?.catch?.(() => {});
            } else if (el.isConnected && el.style) {
                el.style.transform = '';
            }
        },
    });

    const origStop = ctrl.stop?.bind(ctrl);
    ctrl.stop = () => {
        tickAnim?.stop?.();
        activeControls.delete(ctrl);
        if (activeElementAnimations.get(el) === ctrl) {
            activeElementAnimations.delete(el);
        }
        origStop?.();
    };

    activeElementAnimations.set(el, ctrl);
    activeControls.add(ctrl);
    ctrl.finished?.finally?.(() => {
        activeControls.delete(ctrl);
        if (activeElementAnimations.get(el) === ctrl) {
            activeElementAnimations.delete(el);
        }
    });

    return ctrl;
}

function readMotionAttr(el, suffix) {
    if (!el || typeof el.getAttribute !== 'function') return null;
    if (!suffix) {
        return el.getAttribute('vibe:motion') ?? el.getAttribute('data-vibe-motion');
    }
    if (suffix === 'stagger') {
        return el.getAttribute('vibe:motion:stagger') ?? el.getAttribute('data-vibe-motion-stagger');
    }
    return el.getAttribute(`vibe:motion:${suffix}`) ?? el.getAttribute(`data-motion-${suffix}`);
}

function extractElementOptions(el) {
    return {
        delay: parseNumeric(readMotionAttr(el, 'delay'), 0),
        duration: parseNumeric(readMotionAttr(el, 'duration'), undefined),
        distance: parseNumeric(readMotionAttr(el, 'distance'), undefined),
        scale: parseNumeric(readMotionAttr(el, 'scale'), undefined),
        ease: readMotionAttr(el, 'ease') || undefined,
        repeat: parseRepeat(readMotionAttr(el, 'repeat')),
    };
}

function executeElementMotion(el) {
    const preset = readMotionAttr(el, null);
    if (!preset) return;
    const opts = extractElementOptions(el);

    if (preset === 'count') {
        const rawFrom = readMotionAttr(el, 'from');
        const from = rawFrom === null ? 0 : parseNumeric(rawFrom, 0);
        const to = readMotionAttr(el, 'to') ?? undefined;
        const bounce = readMotionAttr(el, 'bounce') !== 'false';
        countMotionTo(el, from, to, {
            delay: opts.delay,
            ...(opts.duration !== undefined ? { duration: opts.duration } : {}),
            bounce,
        });
        return;
    }

    const rawKeyframes = readMotionAttr(el, 'keyframes');
    if (preset === 'custom' && rawKeyframes) {
        try {
            playMotion(el, JSON.parse(rawKeyframes), opts);
        } catch {
            // Ignore malformed JSON keyframes
        }
        return;
    }

    presetMotion(preset, el, opts);
}

function bindTrigger(el, trigger, once, threshold, run) {
    if (trigger === 'scroll') {
        onRevealMotion(el, run, { once, threshold });
        return;
    }
    if (trigger === 'hover' || trigger === 'click') {
        const evtName = trigger === 'hover' ? 'mouseenter' : 'click';
        const handler = () => run();
        el.addEventListener(evtName, handler, { once });
        const off = () => el.removeEventListener(evtName, handler);
        activeCleanups.add(off);
        return;
    }
    if (typeof requestAnimationFrame === 'function') {
        requestAnimationFrame(() => {
            if (el.isConnected) run();
        });
    } else if (el.isConnected) {
        run();
    }
}

export function initVibeMotion(root = typeof document !== 'undefined' ? document : null) {
    if (!root || typeof root.querySelectorAll !== 'function') return () => {};

    root.querySelectorAll('[vibe\\:motion\\:stagger], [data-vibe-motion-stagger]').forEach((el) => {
        if (initializedStaggerElements.has(el)) return;
        initializedStaggerElements.add(el);
        const staggerAttr = readMotionAttr(el, 'stagger') || '';
        const staggerAsNumber = Number.parseFloat(staggerAttr);
        const isNumericStep = staggerAttr !== '' && Number.isFinite(staggerAsNumber) && String(staggerAsNumber) === staggerAttr.trim();
        const preset = (isNumericStep ? readMotionAttr(el, null) : staggerAttr) || 'fade-up';
        const step = isNumericStep ? staggerAsNumber : parseNumeric(readMotionAttr(el, 'step'), 0.06);
        const trigger = readMotionAttr(el, 'trigger') || 'load';
        const once = readMotionAttr(el, 'once') !== 'false';
        const threshold = parseNumeric(readMotionAttr(el, 'threshold'), 0.1);
        const opts = extractElementOptions(el);
        initializedElements.add(el);
        bindTrigger(el, trigger, once, threshold, () => {
            const explicitItems = el.querySelectorAll(':scope > .vibe-stagger-item, :scope > [vibe\\:motion\\:item], :scope > [data-motion-item]');
            const targets = explicitItems.length > 0 ? explicitItems : el.children;
            staggerMotion(targets, preset, { ...opts, step });
        });
    });

    root.querySelectorAll('[vibe\\:motion], [data-vibe-motion]').forEach((el) => {
        if (initializedElements.has(el)) return;
        initializedElements.add(el);
        const trigger = readMotionAttr(el, 'trigger') || 'load';
        const once = readMotionAttr(el, 'once') !== 'false';
        const threshold = parseNumeric(readMotionAttr(el, 'threshold'), 0.1);
        bindTrigger(el, trigger, once, threshold, () => executeElementMotion(el));
    });

    return () => destroyVibeMotion();
}

export function destroyVibeMotion() {
    for (const cleanup of Array.from(activeCleanups)) {
        try {
            cleanup();
        } catch {}
    }
    activeCleanups.clear();

    for (const observer of activeObservers) {
        observer.disconnect();
    }
    activeObservers.clear();

    for (const cleanup of Array.from(activePageCleanups)) {
        try {
            cleanup();
        } catch {}
    }
    activePageCleanups.clear();

    for (const ctrl of Array.from(activeControls)) {
        ctrl?.stop?.();
    }
    activeControls.clear();
    initializedElements = new WeakSet();
    initializedStaggerElements = new WeakSet();
    activePageBlocks = new WeakSet();
}

export function animatePage(root = typeof document !== 'undefined' ? document : null, { force = false } = {}) {
    if (typeof window === 'undefined' || !root || isReducedMotion()) {
        return () => {};
    }
    if (typeof Element === 'undefined' || typeof Element.prototype.animate !== 'function') {
        return () => {};
    }

    const scopeEl = root.nodeType === 9 ? root.body : root;
    if (!scopeEl) return () => {};
    if (scopeEl.closest?.('[vibe\\:motion\\:page="false"], [data-vibe-no-page-motion]')) {
        return () => {};
    }

    for (const cleanup of Array.from(activePageCleanups)) {
        try {
            cleanup();
        } catch {}
    }
    activePageCleanups.clear();

    const mainContainer = scopeEl.matches?.('#docs-content')
        ? scopeEl
        : scopeEl.querySelector?.('#docs-content')
          || (scopeEl.matches?.('main') ? scopeEl.querySelector(':scope > .main-container') || scopeEl : null)
          || scopeEl.querySelector?.('main .main-container')
          || scopeEl.querySelector?.('main');

    if (!mainContainer || mainContainer.closest?.('[vibe\\:motion\\:page="false"], [data-vibe-no-page-motion]')) {
        return () => {};
    }

    let candidateBlocks = Array.from(mainContainer.children).filter((el) => {
        if (!(el instanceof Element)) return false;
        const tag = el.tagName;
        if (tag === 'SCRIPT' || tag === 'STYLE' || tag === 'TEMPLATE') return false;
        if (el.hasAttribute('hidden') || el.getAttribute('aria-hidden') === 'true') return false;
        return true;
    });

    if (
        candidateBlocks.length === 1
        && !mainContainer.matches('#docs-content')
        && candidateBlocks[0].tagName === 'DIV'
        && candidateBlocks[0].children.length > 1
    ) {
        candidateBlocks = Array.from(candidateBlocks[0].children).filter(
            (el) => el instanceof Element && !['SCRIPT', 'STYLE', 'TEMPLATE'].includes(el.tagName) && !el.hasAttribute('hidden'),
        );
    }

    candidateBlocks = candidateBlocks.filter((el) => {
        if (el.hasAttribute('vibe:motion') || el.hasAttribute('data-vibe-motion')) return false;
        if (!force && activePageBlocks.has(el)) return false;
        return true;
    });

    if (candidateBlocks.length === 0) return () => {};

    const viewportLimit = (window.innerHeight || 800) * 0.96;
    const immediateBlocks = [];
    const scrollBlocks = [];

    candidateBlocks.forEach((el, idx) => {
        activePageBlocks.add(el);
        const rect = typeof el.getBoundingClientRect === 'function' ? el.getBoundingClientRect() : null;
        if (idx < 3 || (rect && rect.top < viewportLimit && rect.height >= 0)) {
            immediateBlocks.push(el);
        } else {
            scrollBlocks.push(el);
        }
    });

    const localCleanups = [];
    if (immediateBlocks.length > 0) {
        const ctrl = staggerMotion(
            immediateBlocks,
            (el, index, opts) =>
                playMotion(
                    el,
                    { opacity: [0.001, 1], y: [14, 0] },
                    { duration: 0.44, ease: MOTION_EASE.outExpo, delay: opts.delay },
                ),
            { step: 0.055 },
        );
        localCleanups.push(() => ctrl?.stop?.());
    }

    if (scrollBlocks.length > 0) {
        const stopReveal = onRevealMotion(
            scrollBlocks,
            (el) => {
                const ctrl = playMotion(
                    el,
                    { opacity: [0.001, 1], y: [16, 0] },
                    { duration: 0.42, ease: MOTION_EASE.outExpo },
                );
                localCleanups.push(() => ctrl?.stop?.());
            },
            { once: true, threshold: 0.05 },
        );
        localCleanups.push(stopReveal);
    }

    const cleanupAll = () => {
        localCleanups.forEach((fn) => {
            try {
                fn();
            } catch {}
        });
        activePageCleanups.delete(cleanupAll);
    };
    activePageCleanups.add(cleanupAll);
    return cleanupAll;
}

export const VibeMotion = {
    EASE: MOTION_EASE,
    SPRING: MOTION_SPRING,
    isReducedMotion,
    animate: safeAnimate,
    fadeIn: (target, opts) => presetMotion('fade-in', target, opts),
    fadeUp: (target, opts) => presetMotion('fade-up', target, opts),
    fadeDown: (target, opts) => presetMotion('fade-down', target, opts),
    slideLeft: (target, opts) => presetMotion('slide-left', target, opts),
    slideRight: (target, opts) => presetMotion('slide-right', target, opts),
    zoomIn: (target, opts) => presetMotion('zoom-in', target, opts),
    zoomOut: (target, opts) => presetMotion('zoom-out', target, opts),
    blurIn: (target, opts) => presetMotion('blur-in', target, opts),
    flipUp: (target, opts) => presetMotion('flip-up', target, opts),
    popIn: (target, opts) => presetMotion('pop', target, opts),
    bounce: (target, opts) => presetMotion('bounce', target, opts),
    pulse: (target, opts) => presetMotion('pulse', target, opts),
    shake: (target, opts) => presetMotion('shake', target, opts),
    wiggle: (target, opts) => presetMotion('wiggle', target, opts),
    float: (target, opts) => presetMotion('float', target, opts),
    preset: presetMotion,
    presets: getMotionPresets,
    register: registerMotion,
    unregister: unregisterMotion,
    play: playMotion,
    stagger: staggerMotion,
    sequence: sequenceMotion,
    onReveal: onRevealMotion,
    scroll: scrollMotion,
    countTo: countMotionTo,
    init: initVibeMotion,
    animatePage,
    destroy: destroyVibeMotion,
};

if (typeof window !== 'undefined' && typeof document !== 'undefined') {
    window.VibeMotion = VibeMotion;

    const boot = () => {
        initVibeMotion(document);
        animatePage(document);
    };
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot, { once: true });
    } else {
        boot();
    }

    if (!window.__vibeMotionLifecycleBound) {
        window.__vibeMotionLifecycleBound = true;
        document.addEventListener('livewire:navigating', () => destroyVibeMotion());
        document.addEventListener('livewire:navigated', () => {
            initVibeMotion(document);
            animatePage(document);
        });
    }
}

export default VibeMotion;
