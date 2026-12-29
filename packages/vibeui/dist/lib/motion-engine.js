import { animate, cancelFrame, scroll, spring, visualElementStore } from "motion";
//#region src/lib/motion-engine.js
/**
* Vibe UI - Motion Utility Engine (`VibeMotion`)
* Extensible, interrupt-safe animation runtime powered by `motion`,
* shared across Blade (`window.VibeMotion` / `$vibe.motion`) and React (`vibeui`).
*/
var MOTION_EASE = {
	outExpo: [
		.16,
		1,
		.3,
		1
	],
	outQuart: [
		.22,
		1,
		.36,
		1
	],
	exit: [
		.32,
		.72,
		0,
		1
	]
};
var MOTION_SPRING = {
	snappy: {
		type: spring,
		stiffness: 420,
		damping: 28
	},
	popover: {
		type: spring,
		stiffness: 450,
		damping: 17,
		mass: .58
	},
	bouncy: {
		type: spring,
		stiffness: 460,
		damping: 16
	},
	soft: {
		type: spring,
		stiffness: 280,
		damping: 26
	},
	sheet: {
		type: spring,
		stiffness: 360,
		damping: 36,
		mass: .9
	}
};
var BUILTIN_PRESETS = {
	"fade-in": () => ({
		keyframes: { opacity: [.001, 1] },
		options: {
			duration: .42,
			ease: MOTION_EASE.outExpo
		}
	}),
	"fade-up": ({ distance = 18 } = {}) => ({
		keyframes: {
			opacity: [.001, 1],
			y: [distance, 0]
		},
		options: {
			duration: .48,
			ease: MOTION_EASE.outExpo
		}
	}),
	"fade-down": ({ distance = 18 } = {}) => ({
		keyframes: {
			opacity: [.001, 1],
			y: [-distance, 0]
		},
		options: {
			duration: .48,
			ease: MOTION_EASE.outExpo
		}
	}),
	"slide-left": ({ distance = 36 } = {}) => ({
		keyframes: {
			opacity: [.001, 1],
			x: [distance, 0]
		},
		options: {
			duration: .5,
			ease: MOTION_EASE.outQuart
		}
	}),
	"slide-right": ({ distance = 36 } = {}) => ({
		keyframes: {
			opacity: [.001, 1],
			x: [-distance, 0]
		},
		options: {
			duration: .5,
			ease: MOTION_EASE.outQuart
		}
	}),
	"zoom-in": ({ scale = .92 } = {}) => ({
		keyframes: {
			opacity: [.001, 1],
			scale: [scale, 1]
		},
		options: {
			duration: .46,
			ease: MOTION_EASE.outExpo
		}
	}),
	"zoom-out": ({ scale = 1.08 } = {}) => ({
		keyframes: {
			opacity: [.001, 1],
			scale: [scale, 1]
		},
		options: {
			duration: .46,
			ease: MOTION_EASE.outExpo
		}
	}),
	"blur-in": ({ distance = 16 } = {}) => ({
		keyframes: {
			opacity: [.001, 1],
			y: [distance, 0],
			filter: ["blur(12px)", "blur(0px)"]
		},
		options: {
			duration: .58,
			ease: MOTION_EASE.outExpo
		}
	}),
	"flip-up": ({ distance = 16 } = {}) => ({
		keyframes: {
			opacity: [.001, 1],
			transform: [`perspective(900px) translateY(${distance}px) rotateX(12deg)`, "perspective(900px) translateY(0px) rotateX(0deg)"]
		},
		options: {
			duration: .54,
			ease: MOTION_EASE.outExpo
		}
	}),
	pop: ({ scale = .88 } = {}) => ({
		keyframes: {
			opacity: [.001, 1],
			scale: [scale, 1]
		},
		options: { ...MOTION_SPRING.bouncy }
	}),
	bounce: ({ scale = 1.09 } = {}) => ({
		keyframes: { scale: [
			1,
			scale,
			.97,
			1
		] },
		options: {
			duration: .5,
			times: [
				0,
				.32,
				.68,
				1
			],
			ease: MOTION_EASE.outExpo
		}
	}),
	pulse: ({ scale = 1.045 } = {}) => ({
		keyframes: {
			scale: [
				1,
				scale,
				1
			],
			opacity: [
				1,
				.82,
				1
			]
		},
		options: {
			duration: .6,
			times: [
				0,
				.45,
				1
			],
			ease: MOTION_EASE.outQuart
		}
	}),
	shake: ({ distance = 6 } = {}) => ({
		keyframes: { x: [
			0,
			-distance,
			distance,
			-distance * .65,
			distance * .65,
			0
		] },
		options: {
			duration: .42,
			ease: MOTION_EASE.outQuart
		}
	}),
	wiggle: () => ({
		keyframes: { rotate: [
			0,
			-4,
			4,
			-2.5,
			2.5,
			0
		] },
		options: {
			duration: .48,
			ease: MOTION_EASE.outQuart
		}
	}),
	float: ({ distance = 6 } = {}) => ({
		keyframes: { y: [
			0,
			-distance,
			0
		] },
		options: {
			duration: 2.2,
			ease: "easeInOut",
			repeat: Infinity
		}
	})
};
var presetRegistry = new Map(Object.entries(BUILTIN_PRESETS));
var PRESET_ALIASES = {
	fadeIn: "fade-in",
	fadeUp: "fade-up",
	fadeDown: "fade-down",
	slideLeft: "slide-left",
	slideRight: "slide-right",
	zoomIn: "zoom-in",
	zoomOut: "zoom-out",
	blurIn: "blur-in",
	flipUp: "flip-up",
	popIn: "pop",
	wobble: "wiggle"
};
var customPresetOptions = /* @__PURE__ */ new Map();
var activeElementAnimations = /* @__PURE__ */ new WeakMap();
var activeControls = /* @__PURE__ */ new Set();
var activeObservers = /* @__PURE__ */ new Set();
var activeCleanups = /* @__PURE__ */ new Set();
var activePageCleanups = /* @__PURE__ */ new Set();
var initializedElements = /* @__PURE__ */ new WeakSet();
var initializedStaggerElements = /* @__PURE__ */ new WeakSet();
var activePageBlocks = /* @__PURE__ */ new WeakSet();
var runtimeMotionConfig = {
	enabled: null,
	page: null,
	feel: null,
	preset: null
};
var VALID_MOTION_FEELS = /* @__PURE__ */ new Set([
	"popover",
	"snappy",
	"soft",
	"outExpo"
]);
var CANONICAL_PAGE_PRESETS = {
	"fade-in": "fadeIn",
	fadeIn: "fadeIn",
	"fade-up": "fadeUp",
	fadeUp: "fadeUp",
	"fade-down": "fadeDown",
	fadeDown: "fadeDown",
	"slide-left": "slideLeft",
	slideLeft: "slideLeft",
	"slide-right": "slideRight",
	slideRight: "slideRight",
	"zoom-in": "zoomIn",
	zoomIn: "zoomIn",
	"zoom-out": "zoomOut",
	zoomOut: "zoomOut",
	"blur-in": "blurIn",
	blurIn: "blurIn",
	"flip-up": "flipUp",
	flipUp: "flipUp",
	pop: "popIn",
	popIn: "popIn"
};
var ENTRANCE_PRESETS = /* @__PURE__ */ new Set([
	"fade-in",
	"fade-up",
	"fade-down",
	"slide-left",
	"slide-right",
	"zoom-in",
	"zoom-out",
	"blur-in",
	"flip-up",
	"pop"
]);
function readThemeTokensForMotion() {
	if (typeof window === "undefined") return null;
	const prefix = window.VIBE_PREFIX || "vibe";
	const mode = window.VIBE_THEME_STORAGE_MODE || "hybrid";
	const g = window.VIBE_GLOBAL_THEME;
	const isLocked = !!(g && g.is_locked);
	if (mode !== "global_only" && (!isLocked || mode === "local_only")) try {
		const raw = window.localStorage?.getItem(`${prefix}-theme-tokens`);
		if (raw) {
			const parsed = JSON.parse(raw);
			if (parsed && typeof parsed === "object") return parsed;
		}
	} catch {}
	if (mode !== "local_only" && g?.tokens && typeof g.tokens === "object") return g.tokens;
	try {
		const legacyRaw = window.localStorage?.getItem("vibe-appearance");
		if (legacyRaw) {
			const parsed = JSON.parse(legacyRaw);
			if (parsed && typeof parsed === "object") return parsed;
		}
	} catch {}
	return null;
}
function syncMotionHtmlClasses() {
	if (typeof document === "undefined") return;
	const root = document.documentElement;
	if (!root) return;
	const tokens = readThemeTokensForMotion();
	if (runtimeMotionConfig.enabled !== null) root.classList.toggle("vibe-reduce-motion", !runtimeMotionConfig.enabled);
	else if (tokens && typeof tokens.reduceMotion === "boolean") root.classList.toggle("vibe-reduce-motion", tokens.reduceMotion);
	if (runtimeMotionConfig.page !== null) root.classList.toggle("vibe-no-page-motion", !runtimeMotionConfig.page);
	else if (tokens && typeof tokens.motionPage === "boolean") root.classList.toggle("vibe-no-page-motion", tokens.motionPage === false);
}
function configureMotion(options = {}) {
	if (!options || typeof options !== "object") return getMotionConfig();
	if ("enabled" in options) runtimeMotionConfig.enabled = options.enabled === null ? null : Boolean(options.enabled);
	if ("page" in options) runtimeMotionConfig.page = options.page === null ? null : Boolean(options.page);
	if ("feel" in options) runtimeMotionConfig.feel = options.feel && VALID_MOTION_FEELS.has(String(options.feel)) ? String(options.feel) : null;
	if ("preset" in options) runtimeMotionConfig.preset = CANONICAL_PAGE_PRESETS[options.preset ? String(options.preset).trim() : ""] || null;
	if (typeof document !== "undefined") {
		const root = document.documentElement;
		if (runtimeMotionConfig.enabled !== null) root.classList.toggle("vibe-reduce-motion", !runtimeMotionConfig.enabled);
		if (runtimeMotionConfig.page !== null) root.classList.toggle("vibe-no-page-motion", !runtimeMotionConfig.page);
	}
	return getMotionConfig();
}
function getDefaultPagePreset() {
	if (runtimeMotionConfig.preset && CANONICAL_PAGE_PRESETS[runtimeMotionConfig.preset]) return CANONICAL_PAGE_PRESETS[runtimeMotionConfig.preset];
	const tokens = readThemeTokensForMotion();
	if (typeof tokens?.motionPreset === "string") {
		const normalized = CANONICAL_PAGE_PRESETS[tokens.motionPreset.trim()];
		if (normalized) return normalized;
	}
	return "fadeUp";
}
function getMotionConfig() {
	const tokens = readThemeTokensForMotion();
	const feel = runtimeMotionConfig.feel ?? (typeof tokens?.motionFeel === "string" && VALID_MOTION_FEELS.has(tokens.motionFeel) ? tokens.motionFeel : "popover");
	const page = runtimeMotionConfig.page !== null ? runtimeMotionConfig.page : tokens?.motionPage !== false;
	return {
		enabled: !isReducedMotion(),
		page,
		feel,
		preset: getDefaultPagePreset()
	};
}
function isReducedMotion() {
	if (typeof window === "undefined") return false;
	if (window.matchMedia?.("(prefers-reduced-motion: reduce)")?.matches) return true;
	if (typeof document !== "undefined" && document.documentElement?.classList?.contains("vibe-reduce-motion")) return true;
	if (runtimeMotionConfig.enabled !== null) return !runtimeMotionConfig.enabled;
	const tokens = readThemeTokensForMotion();
	return Boolean(tokens && tokens.reduceMotion === true);
}
function isPageMotionEnabled() {
	if (isReducedMotion()) return false;
	if (typeof document !== "undefined" && document.documentElement?.classList?.contains("vibe-no-page-motion")) return false;
	if (runtimeMotionConfig.page !== null) return runtimeMotionConfig.page;
	return readThemeTokensForMotion()?.motionPage !== false;
}
function getDefaultMotionFeel() {
	if (runtimeMotionConfig.feel && VALID_MOTION_FEELS.has(runtimeMotionConfig.feel)) return runtimeMotionConfig.feel;
	const tokens = readThemeTokensForMotion();
	if (typeof tokens?.motionFeel === "string" && VALID_MOTION_FEELS.has(tokens.motionFeel)) return tokens.motionFeel;
	return null;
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
		}
	};
}
function safeAnimate(target, keyframes, options = {}) {
	if (typeof window === "undefined" || typeof document === "undefined") return createNoopControl();
	try {
		return animate(target, keyframes, isReducedMotion() ? {
			...options,
			duration: 0,
			delay: 0,
			repeat: 0
		} : options);
	} catch {
		if (typeof target === "number" && typeof keyframes === "number") {
			options?.onUpdate?.(keyframes);
			options?.onComplete?.();
		} else for (const el of resolveElements(target)) if (keyframes && typeof keyframes === "object" && "opacity" in keyframes) {
			const op = Array.isArray(keyframes.opacity) ? keyframes.opacity.at(-1) : keyframes.opacity;
			if (op !== void 0 && el.style) el.style.opacity = String(op);
		}
		return createNoopControl();
	}
}
function resolveElements(target) {
	if (!target || typeof document === "undefined") return [];
	if (typeof target === "string") try {
		return Array.from(document.querySelectorAll(target));
	} catch {
		return [];
	}
	if (typeof Element !== "undefined" && target instanceof Element) return [target];
	if (typeof target[Symbol.iterator] === "function") return Array.from(target).filter((el) => typeof Element !== "undefined" && el instanceof Element);
	return [];
}
function resolveFirstElement(target) {
	return resolveElements(target)[0] || null;
}
function parseNumeric(val, fallback) {
	if (val === null || val === void 0 || val === "") return fallback;
	const n = Number.parseFloat(val);
	return Number.isFinite(n) ? n : fallback;
}
function parseRepeat(val) {
	if (val === null || val === void 0 || val === "" || val === "none" || val === "false") return;
	if (val === Infinity || val === "infinite" || val === "Infinity") return Infinity;
	const n = Number.parseInt(String(val), 10);
	return Number.isFinite(n) && n > 0 ? n : void 0;
}
function resolveEase(ease) {
	if (!ease) return null;
	if (typeof ease === "string") {
		if (MOTION_SPRING[ease]) return {
			...MOTION_SPRING[ease],
			_isSpring: true
		};
		if (MOTION_EASE[ease]) return {
			ease: MOTION_EASE[ease],
			_isSpring: false
		};
		return {
			ease,
			_isSpring: false
		};
	}
	return {
		ease,
		_isSpring: false
	};
}
function wrapControlGroup(controls) {
	const valid = controls.filter(Boolean);
	return Object.assign([...valid], {
		finished: Promise.all(valid.map((c) => c?.finished).filter(Boolean)),
		stop() {
			valid.forEach((c) => c?.stop?.());
		},
		pause() {
			valid.forEach((c) => c?.pause?.());
		},
		play() {
			valid.forEach((c) => c?.play?.());
		}
	});
}
function attachOffscreenAutoPause(el, ctrl) {
	if (typeof IntersectionObserver === "undefined" || !el || !ctrl) return;
	const observer = new IntersectionObserver((entries) => {
		if (entries.some((entry) => entry.isIntersecting)) ctrl.play?.();
		else ctrl.pause?.();
	}, { threshold: 0 });
	observer.observe(el);
	activeObservers.add(observer);
	const origStop = ctrl.stop?.bind(ctrl);
	ctrl.stop = () => {
		observer.disconnect();
		activeObservers.delete(observer);
		origStop?.();
	};
}
function resetMotionVisualElement(el) {
	if (!el) return;
	try {
		const ve = visualElementStore?.get?.(el);
		if (ve) {
			if (typeof ve.render === "function") cancelFrame(ve.render);
			if ("numPending" in ve) ve.numPending = 0;
			if ("isAllPending" in ve) ve.isAllPending = false;
			ve.unmount?.();
			visualElementStore.delete(el);
		}
	} catch {}
}
function resetMotionElement(target) {
	for (const el of resolveElements(target)) {
		activeElementAnimations.get(el)?.stop?.();
		activeElementAnimations.delete(el);
		resetMotionVisualElement(el);
		if (el.style) {
			el.style.transform = "";
			el.style.filter = "";
			el.style.opacity = "";
		}
	}
}
function playMotion(target, keyframes, options = {}) {
	const elements = resolveElements(target);
	if (elements.length === 0 || !keyframes) return wrapControlGroup([]);
	const { keepTransform = false, ease, repeat, ...rest } = options;
	const resolvedRepeat = parseRepeat(repeat);
	const resolvedEase = resolveEase(ease);
	const hasFilterKeyframe = Boolean(keyframes && typeof keyframes === "object" && "filter" in keyframes);
	const hasOpacityKeyframe = Boolean(keyframes && typeof keyframes === "object" && "opacity" in keyframes);
	const finalOpacity = hasOpacityKeyframe ? Array.isArray(keyframes.opacity) ? keyframes.opacity.at(-1) : keyframes.opacity : void 0;
	const animOpts = { ...rest };
	if (resolvedEase) {
		const { _isSpring, ...easeProps } = resolvedEase;
		if (_isSpring && hasFilterKeyframe && resolvedRepeat !== Infinity) {
			delete animOpts.type;
			delete animOpts.stiffness;
			delete animOpts.damping;
			delete animOpts.mass;
			animOpts.ease = MOTION_EASE.outExpo;
			animOpts.duration = ease === "snappy" ? .4 : ease === "soft" ? .65 : .52;
		} else if (_isSpring && resolvedRepeat !== Infinity) {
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
	if (resolvedRepeat !== void 0) {
		animOpts.repeat = resolvedRepeat;
		if (animOpts.type === spring) {
			delete animOpts.type;
			delete animOpts.stiffness;
			delete animOpts.damping;
			delete animOpts.mass;
			animOpts.duration = animOpts.duration ?? .6;
			animOpts.ease = animOpts.ease ?? MOTION_EASE.outQuart;
		}
	}
	if (isReducedMotion()) return wrapControlGroup(elements.map((el) => {
		activeElementAnimations.get(el)?.stop?.();
		activeElementAnimations.delete(el);
		if (!keepTransform) {
			resetMotionVisualElement(el);
			if (el.style) {
				el.style.transform = "";
				el.style.filter = "";
			}
		}
		if ("opacity" in keyframes && el.style) {
			const finalOpacity = Array.isArray(keyframes.opacity) ? keyframes.opacity.at(-1) : keyframes.opacity;
			if (finalOpacity !== void 0) el.style.opacity = String(finalOpacity);
		}
		return createNoopControl();
	}));
	return wrapControlGroup(elements.map((el) => {
		activeElementAnimations.get(el)?.stop?.();
		if (!keepTransform) resetMotionVisualElement(el);
		const initialOpacity = hasOpacityKeyframe && Array.isArray(keyframes.opacity) ? keyframes.opacity[0] : void 0;
		if (initialOpacity !== null && initialOpacity !== void 0 && el.style) el.style.opacity = String(initialOpacity);
		let stopped = false;
		const ctrl = safeAnimate(el, keyframes, animOpts);
		if (!ctrl) return null;
		const clearInlineVisuals = (targetEl, resetOpacity = false) => {
			if (!targetEl?.isConnected || !targetEl.style) return;
			if (!keepTransform) {
				resetMotionVisualElement(targetEl);
				targetEl.style.transform = "";
				targetEl.style.filter = "";
			}
			if (resetOpacity && hasOpacityKeyframe && (finalOpacity === void 0 || Number(finalOpacity) >= .99)) targetEl.style.opacity = "";
		};
		const origStop = ctrl.stop?.bind(ctrl);
		ctrl.stop = () => {
			stopped = true;
			activeControls.delete(ctrl);
			if (activeElementAnimations.get(el) === ctrl) activeElementAnimations.delete(el);
			origStop?.();
			clearInlineVisuals(el, true);
		};
		activeElementAnimations.set(el, ctrl);
		activeControls.add(ctrl);
		if (animOpts.repeat === Infinity) attachOffscreenAutoPause(el, ctrl);
		else ctrl.finished?.then?.(() => {
			activeControls.delete(ctrl);
			if (activeElementAnimations.get(el) === ctrl) activeElementAnimations.delete(el);
			if (!stopped) clearInlineVisuals(el, true);
		})?.catch?.(() => {
			activeControls.delete(ctrl);
			if (activeElementAnimations.get(el) === ctrl) activeElementAnimations.delete(el);
			clearInlineVisuals(el, true);
		});
		return ctrl;
	}));
}
function registerMotion(name, definition, defaultOpts = {}) {
	if (typeof name !== "string") return false;
	const rawKey = name.trim();
	const key = PRESET_ALIASES[rawKey] || rawKey;
	if (!key) return false;
	if (typeof definition !== "function" && (!definition || typeof definition !== "object")) return false;
	const storedDef = typeof definition === "function" || "keyframes" in definition ? definition : { keyframes: definition };
	presetRegistry.set(key, storedDef);
	if (defaultOpts && Object.keys(defaultOpts).length > 0) customPresetOptions.set(key, defaultOpts);
	else customPresetOptions.delete(key);
	return true;
}
function unregisterMotion(name) {
	if (typeof name !== "string") return false;
	const rawKey = name.trim();
	const key = PRESET_ALIASES[rawKey] || rawKey;
	if (Object.prototype.hasOwnProperty.call(BUILTIN_PRESETS, key)) return false;
	customPresetOptions.delete(key);
	return presetRegistry.delete(key);
}
function getMotionPresets() {
	return Array.from(presetRegistry.keys());
}
function presetMotion(name, target, options = {}) {
	const resolvedName = PRESET_ALIASES[name] || name;
	const def = presetRegistry.get(resolvedName);
	if (!def) return wrapControlGroup([]);
	const { distance, scale, delay, duration, ease, repeat, keepTransform, ...extra } = {
		...customPresetOptions.get(resolvedName) || {},
		...options
	};
	const resolved = typeof def === "function" ? def({
		distance,
		scale,
		...extra
	}) : def;
	if (!resolved || !resolved.keyframes) return wrapControlGroup([]);
	const finalOptions = { ...resolved.options || {} };
	const configuredFeel = ease === void 0 && ENTRANCE_PRESETS.has(resolvedName) ? getDefaultMotionFeel() : null;
	if (configuredFeel) finalOptions.ease = configuredFeel;
	if (delay !== void 0) finalOptions.delay = delay;
	if (duration !== void 0) finalOptions.duration = duration;
	if (ease !== void 0) finalOptions.ease = ease;
	if (repeat !== void 0) finalOptions.repeat = repeat;
	if (keepTransform !== void 0) finalOptions.keepTransform = keepTransform;
	return playMotion(target, resolved.keyframes, finalOptions);
}
function staggerMotion(targets, presetOrFn = "fade-up", options = {}) {
	const elements = resolveElements(targets);
	if (elements.length === 0) return wrapControlGroup([]);
	const { step: explicitStep, stagger: staggerAlias, delay = 0, ...rest } = options;
	const step = explicitStep ?? staggerAlias ?? .06;
	return wrapControlGroup(elements.map((el, index) => {
		const itemDelay = delay + index * step;
		if (typeof presetOrFn === "function") return presetOrFn(el, index, {
			...rest,
			delay: itemDelay
		});
		return presetMotion(presetOrFn, el, {
			...rest,
			delay: itemDelay
		});
	}));
}
function resolveSequenceAt(at, cursor) {
	if (typeof at === "number" && Number.isFinite(at)) return Math.max(0, at);
	if (typeof at === "string") {
		const trimmed = at.trim();
		if (/^[+-]\d*\.?\d+$/.test(trimmed)) return Math.max(0, cursor + Number.parseFloat(trimmed));
		const parsed = Number.parseFloat(trimmed);
		if (Number.isFinite(parsed)) return Math.max(0, parsed);
	}
	return Math.max(0, cursor);
}
function estimateSequenceStepDuration(step) {
	if (typeof step.options?.duration === "number" && Number.isFinite(step.options.duration)) return Math.max(0, step.options.duration);
	if (step.options?.type === spring) return .36;
	if (step.preset) {
		const key = PRESET_ALIASES[step.preset] || step.preset;
		const def = presetRegistry.get(key);
		const opts = {
			...(typeof def === "function" ? def(step.options || {}) : def)?.options || {},
			...customPresetOptions.get(key) || {},
			...step.options || {}
		};
		if (typeof opts.duration === "number" && Number.isFinite(opts.duration)) return Math.max(0, opts.duration);
		if (opts.type === spring) return .36;
	}
	return .32;
}
function sequenceMotion(steps = []) {
	let cancelled = false;
	const running = [];
	const lastCtrlByEl = /* @__PURE__ */ new WeakMap();
	const seenEls = /* @__PURE__ */ new WeakSet();
	const pendingPromises = [];
	let timelineCursor = 0;
	const launchStep = (step, delayOffset = 0) => {
		const { at: _ignoredAt, ...cleanOpts } = step.options || {};
		const baseDelay = Number(cleanOpts.delay);
		const totalDelay = (Number.isFinite(baseDelay) ? baseDelay : 0) + delayOffset;
		if (totalDelay > 0) cleanOpts.delay = totalDelay;
		if (step.keyframes) return playMotion(step.target, step.keyframes, cleanOpts);
		if (step.preset === "count") {
			const { from = 0, to, ...countOpts } = cleanOpts;
			return countMotionTo(step.target, from, to, countOpts);
		}
		if (step.preset) return presetMotion(step.preset, step.target, cleanOpts);
		return null;
	};
	const parsedSteps = steps.map((rawStep) => Array.isArray(rawStep) ? {
		target: rawStep[0],
		...typeof rawStep[1] === "object" && rawStep[1] !== null ? { keyframes: rawStep[1] } : { preset: rawStep[1] },
		options: rawStep[2] || {}
	} : rawStep).filter((step) => step?.target);
	return {
		finished: (async () => {
			for (const step of parsedSteps) {
				if (cancelled) break;
				const elements = resolveElements(step.target);
				const hasCount = step.preset === "count";
				const overlapsEl = elements.some((el) => seenEls.has(el));
				const startAt = resolveSequenceAt(step.options?.at, timelineCursor);
				const duration = estimateSequenceStepDuration(step);
				if (!hasCount && !overlapsEl) {
					if (step.wait !== false) timelineCursor = Math.max(timelineCursor, startAt + duration);
					const ctrl = launchStep(step, startAt);
					if (ctrl) {
						running.push(ctrl);
						elements.forEach((el) => {
							seenEls.add(el);
							lastCtrlByEl.set(el, ctrl);
						});
						if (step.wait !== false && ctrl.finished) pendingPromises.push(Promise.resolve(ctrl.finished).catch(() => {}));
					}
					continue;
				}
				if (overlapsEl) {
					const prevEntries = elements.map((el) => ({
						el,
						ctrl: lastCtrlByEl.get(el)
					})).filter((entry) => entry.ctrl?.finished);
					if (prevEntries.length > 0) await Promise.all(prevEntries.map((entry) => Promise.resolve(entry.ctrl.finished).catch(() => {})));
					if (cancelled) break;
				}
				const ctrl = launchStep(step, 0);
				if (ctrl) {
					running.push(ctrl);
					elements.forEach((el) => {
						seenEls.add(el);
						lastCtrlByEl.set(el, ctrl);
					});
					if (step.wait !== false && ctrl.finished) try {
						await ctrl.finished;
					} catch {}
				}
			}
			if (pendingPromises.length > 0) await Promise.all(pendingPromises);
		})(),
		stop() {
			cancelled = true;
			running.forEach((ctrl) => ctrl?.stop?.());
		}
	};
}
var animatedTableBodies = /* @__PURE__ */ new WeakSet();
function animateTableBody(tbody, { force = false } = {}) {
	if (!tbody || typeof window === "undefined" || !tbody.isConnected) return null;
	const table = tbody.closest?.("table");
	if (table?.getAttribute?.("vibe:table:animation") === "false" || table?.getAttribute?.("vibe:datatable:animation") === "false") return null;
	if (typeof Element === "undefined" || typeof Element.prototype?.animate !== "function") return null;
	if (!force && animatedTableBodies.has(tbody)) return null;
	animatedTableBodies.add(tbody);
	return playMotion(tbody, {
		opacity: [.001, 1],
		y: [6, 0]
	}, {
		duration: .22,
		ease: "outExpo"
	});
}
function onRevealMotion(target, callback, { once = true, threshold = .1, rootMargin = "0px" } = {}) {
	const elements = resolveElements(target);
	if (elements.length === 0 || typeof callback !== "function") return () => {};
	if (typeof IntersectionObserver === "undefined" || isReducedMotion()) {
		elements.forEach((el) => {
			if (typeof requestAnimationFrame === "function") requestAnimationFrame(() => {
				if (el.isConnected) callback(el);
			});
			else if (el.isConnected) callback(el);
		});
		return () => {};
	}
	const revealed = /* @__PURE__ */ new WeakSet();
	const observer = new IntersectionObserver((entries) => {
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
	}, {
		threshold,
		rootMargin
	});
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
	if (typeof document === "undefined") return void 0;
	const docsScroll = document.getElementById("docs-main-scroll");
	if (docsScroll && (!el || docsScroll.contains(el))) {
		const cs = window.getComputedStyle(docsScroll);
		if (cs.overflowY === "auto" || cs.overflowY === "scroll") return docsScroll;
	}
	let parent = el?.parentElement || null;
	while (parent && parent !== document.body && parent !== document.documentElement) {
		const cs = window.getComputedStyle(parent);
		if (cs.overflowY === "auto" || cs.overflowY === "scroll") return parent;
		parent = parent.parentElement;
	}
}
function scrollMotion(targetOrCallback, keyframes, options = {}) {
	if (typeof window === "undefined" || typeof document === "undefined" || isReducedMotion()) return () => {};
	let stopScroll = null;
	const opts = { ...options };
	if (typeof opts.container === "string") opts.container = document.querySelector(opts.container) || void 0;
	else if (opts.container === "auto") opts.container = resolveAutoScrollContainer(typeof targetOrCallback === "function" ? opts.target : resolveFirstElement(targetOrCallback));
	if (typeof opts.target === "string") opts.target = document.querySelector(opts.target) || void 0;
	try {
		if (typeof targetOrCallback === "function") stopScroll = scroll(targetOrCallback, opts);
		else {
			const elements = resolveElements(targetOrCallback);
			if (elements.length === 0 || !keyframes) return () => {};
			if (opts.container === void 0 && !opts.source) {
				const autoContainer = resolveAutoScrollContainer(elements[0]);
				if (autoContainer) opts.container = autoContainer;
			}
			stopScroll = scroll(safeAnimate(elements, keyframes, {
				ease: "linear",
				...opts.animate || {}
			}), opts);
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
	const match = String(raw ?? "").trim().match(/^([^\d\-+]*?)([\-+]?[\d,]+(?:\.\d+)?)(.*)$/);
	if (!match) return null;
	const prefix = match[1];
	const numStr = match[2];
	const suffix = match[3];
	const hasComma = numStr.includes(",");
	const decimals = numStr.includes(".") ? numStr.split(".")[1].length : 0;
	const number = Number.parseFloat(numStr.replace(/,/g, ""));
	if (!Number.isFinite(number)) return null;
	return {
		prefix,
		number,
		decimals,
		hasComma,
		suffix
	};
}
function formatNumericToken(val, token) {
	const [intPart, decPart] = val.toFixed(token.decimals).split(".");
	const formattedInt = token.hasComma ? intPart.replace(/\B(?=(\d{3})+(?!\d))/g, ",") : intPart;
	return `${token.prefix}${formattedInt}${decPart === void 0 ? "" : `.${decPart}`}${token.suffix}`;
}
function countMotionTo(target, from, to, { duration = .85, delay = 0, bounce = true, tickInterval = 95, format } = {}) {
	const el = resolveFirstElement(target);
	if (!el) return null;
	const rawTo = to === void 0 ? readMotionAttr(el, "to") ?? el.textContent : to;
	const parsedToken = parseNumericToken(rawTo);
	if (!parsedToken && typeof to !== "number") return createNoopControl();
	const token = parsedToken || {
		prefix: "",
		number: Number.parseFloat(String(rawTo ?? 0)) || 0,
		decimals: 0,
		hasComma: false,
		suffix: ""
	};
	const endValue = typeof to === "number" ? to : token.number;
	const fromToken = from === void 0 ? null : parseNumericToken(from);
	const startValue = typeof from === "number" ? from : fromToken ? fromToken.number : 0;
	const formatter = typeof format === "function" ? format : (v) => formatNumericToken(v, token);
	if (isReducedMotion()) {
		el.textContent = formatter(endValue);
		return createNoopControl();
	}
	activeElementAnimations.get(el)?.stop?.();
	if (delay > 0 && startValue === 0) el.textContent = formatter(0);
	if (typeof window !== "undefined" && typeof getComputedStyle === "function" && el.style) {
		const align = getComputedStyle(el).textAlign;
		el.style.transformOrigin = align === "center" ? "center center" : align === "right" || align === "end" ? "right center" : "left center";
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
			const now = typeof performance !== "undefined" ? performance.now() : Date.now();
			if (now - lastTickAt >= tickInterval) {
				lastTickAt = now;
				tickAnim?.stop?.();
				tickAnim = safeAnimate(el, { scale: [
					1,
					1.075,
					1
				] }, {
					duration: .14,
					ease: MOTION_EASE.outExpo
				});
			}
		},
		onComplete: () => {
			el.textContent = formatter(endValue);
			if (bounce) {
				tickAnim?.stop?.();
				tickAnim = safeAnimate(el, { scale: [
					1,
					1.09,
					.985,
					1
				] }, {
					duration: .32,
					times: [
						0,
						.35,
						.7,
						1
					],
					ease: MOTION_EASE.outExpo
				});
				tickAnim.finished?.then?.(() => {
					if (el.isConnected && el.style) el.style.transform = "";
				})?.catch?.(() => {});
			} else if (el.isConnected && el.style) el.style.transform = "";
		}
	});
	const origStop = ctrl.stop?.bind(ctrl);
	ctrl.stop = () => {
		tickAnim?.stop?.();
		activeControls.delete(ctrl);
		if (activeElementAnimations.get(el) === ctrl) activeElementAnimations.delete(el);
		origStop?.();
	};
	activeElementAnimations.set(el, ctrl);
	activeControls.add(ctrl);
	ctrl.finished?.finally?.(() => {
		activeControls.delete(ctrl);
		if (activeElementAnimations.get(el) === ctrl) activeElementAnimations.delete(el);
	});
	return ctrl;
}
function readMotionAttr(el, suffix) {
	if (!el || typeof el.getAttribute !== "function") return null;
	if (!suffix) return el.getAttribute("vibe:motion") ?? el.getAttribute("data-vibe-motion");
	if (suffix === "stagger") return el.getAttribute("vibe:motion:stagger") ?? el.getAttribute("data-vibe-motion-stagger");
	return el.getAttribute(`vibe:motion:${suffix}`) ?? el.getAttribute(`data-motion-${suffix}`);
}
function extractElementOptions(el) {
	return {
		delay: parseNumeric(readMotionAttr(el, "delay"), 0),
		duration: parseNumeric(readMotionAttr(el, "duration"), void 0),
		distance: parseNumeric(readMotionAttr(el, "distance"), void 0),
		scale: parseNumeric(readMotionAttr(el, "scale"), void 0),
		ease: readMotionAttr(el, "ease") || void 0,
		repeat: parseRepeat(readMotionAttr(el, "repeat"))
	};
}
function executeElementMotion(el) {
	const preset = readMotionAttr(el, null);
	if (!preset) return;
	const opts = extractElementOptions(el);
	if (preset === "count") {
		const rawFrom = readMotionAttr(el, "from");
		const from = rawFrom === null ? 0 : parseNumeric(rawFrom, 0);
		const to = readMotionAttr(el, "to") ?? void 0;
		const bounce = readMotionAttr(el, "bounce") !== "false";
		countMotionTo(el, from, to, {
			delay: opts.delay,
			...opts.duration !== void 0 ? { duration: opts.duration } : {},
			bounce
		});
		return;
	}
	const rawKeyframes = readMotionAttr(el, "keyframes");
	if (preset === "custom" && rawKeyframes) {
		try {
			playMotion(el, JSON.parse(rawKeyframes), opts);
		} catch {}
		return;
	}
	presetMotion(preset, el, opts);
}
function bindTrigger(el, trigger, once, threshold, run) {
	if (trigger === "scroll") {
		onRevealMotion(el, run, {
			once,
			threshold
		});
		return;
	}
	if (trigger === "hover" || trigger === "click") {
		const evtName = trigger === "hover" ? "mouseenter" : "click";
		const handler = () => run();
		el.addEventListener(evtName, handler, { once });
		const off = () => el.removeEventListener(evtName, handler);
		activeCleanups.add(off);
		return;
	}
	if (typeof requestAnimationFrame === "function") requestAnimationFrame(() => {
		if (el.isConnected) run();
	});
	else if (el.isConnected) run();
}
function initVibeMotion(root = typeof document !== "undefined" ? document : null) {
	if (!root || typeof root.querySelectorAll !== "function") return () => {};
	root.querySelectorAll("[vibe\\:motion\\:stagger], [data-vibe-motion-stagger]").forEach((el) => {
		if (initializedStaggerElements.has(el)) return;
		initializedStaggerElements.add(el);
		const staggerAttr = readMotionAttr(el, "stagger") || "";
		const staggerAsNumber = Number.parseFloat(staggerAttr);
		const isNumericStep = staggerAttr !== "" && Number.isFinite(staggerAsNumber) && String(staggerAsNumber) === staggerAttr.trim();
		const preset = (isNumericStep ? readMotionAttr(el, null) : staggerAttr) || "fade-up";
		const step = isNumericStep ? staggerAsNumber : parseNumeric(readMotionAttr(el, "step"), .06);
		const trigger = readMotionAttr(el, "trigger") || "load";
		const once = readMotionAttr(el, "once") !== "false";
		const threshold = parseNumeric(readMotionAttr(el, "threshold"), .1);
		const opts = extractElementOptions(el);
		initializedElements.add(el);
		bindTrigger(el, trigger, once, threshold, () => {
			const explicitItems = el.querySelectorAll(":scope > .vibe-stagger-item, :scope > [vibe\\:motion\\:item], :scope > [data-motion-item]");
			staggerMotion(explicitItems.length > 0 ? explicitItems : el.children, preset, {
				...opts,
				step
			});
		});
	});
	root.querySelectorAll("[vibe\\:motion], [data-vibe-motion]").forEach((el) => {
		if (initializedElements.has(el)) return;
		initializedElements.add(el);
		bindTrigger(el, readMotionAttr(el, "trigger") || "load", readMotionAttr(el, "once") !== "false", parseNumeric(readMotionAttr(el, "threshold"), .1), () => executeElementMotion(el));
	});
	return () => destroyVibeMotion();
}
function destroyVibeMotion() {
	for (const cleanup of Array.from(activeCleanups)) try {
		cleanup();
	} catch {}
	activeCleanups.clear();
	for (const observer of activeObservers) observer.disconnect();
	activeObservers.clear();
	for (const cleanup of Array.from(activePageCleanups)) try {
		cleanup();
	} catch {}
	activePageCleanups.clear();
	for (const ctrl of Array.from(activeControls)) ctrl?.stop?.();
	activeControls.clear();
	initializedElements = /* @__PURE__ */ new WeakSet();
	initializedStaggerElements = /* @__PURE__ */ new WeakSet();
	activePageBlocks = /* @__PURE__ */ new WeakSet();
	clearPagePending();
}
function buildPageEntranceWaapi(presetName, feelName, el) {
	const resolvedName = PRESET_ALIASES[presetName] || presetName;
	const feel = VALID_MOTION_FEELS.has(feelName) ? feelName : "outExpo";
	const rect = typeof el?.getBoundingClientRect === "function" ? el.getBoundingClientRect() : null;
	const skipHeavyBlur = Boolean(rect && rect.height > 1200);
	const visualEasing = feel === "soft" ? "cubic-bezier(0.22, 1, 0.36, 1)" : feel === "snappy" ? "cubic-bezier(0.2, 0.9, 0.3, 1)" : "cubic-bezier(0.16, 1, 0.3, 1)";
	const transformEasing = feel === "popover" ? "cubic-bezier(0.22, 1.22, 0.36, 1)" : visualEasing;
	const baseDuration = feel === "snappy" ? 360 : feel === "soft" ? 620 : 480;
	switch (resolvedName) {
		case "fade-in": return [{
			keyframes: { opacity: [.001, 1] },
			duration: baseDuration,
			easing: visualEasing
		}];
		case "fade-down": return [{
			keyframes: {
				opacity: [.001, 1],
				transform: ["translate3d(0, -18px, 0)", "translate3d(0, 0, 0)"]
			},
			duration: baseDuration,
			easing: visualEasing
		}];
		case "slide-left": return [{
			keyframes: {
				opacity: [.001, 1],
				transform: ["translate3d(32px, 0, 0)", "translate3d(0, 0, 0)"]
			},
			duration: baseDuration,
			easing: "cubic-bezier(0.22, 1, 0.36, 1)"
		}];
		case "slide-right": return [{
			keyframes: {
				opacity: [.001, 1],
				transform: ["translate3d(-32px, 0, 0)", "translate3d(0, 0, 0)"]
			},
			duration: baseDuration,
			easing: "cubic-bezier(0.22, 1, 0.36, 1)"
		}];
		case "zoom-in": return [{
			keyframes: {
				opacity: [.001, 1],
				transform: ["scale(0.93)", "scale(1)"]
			},
			duration: baseDuration,
			easing: transformEasing
		}];
		case "zoom-out": return [{
			keyframes: {
				opacity: [.001, 1],
				transform: ["scale(1.06)", "scale(1)"]
			},
			duration: baseDuration,
			easing: transformEasing
		}];
		case "blur-in": return [{
			keyframes: skipHeavyBlur ? {
				opacity: [.001, 1],
				transform: ["translate3d(0, 18px, 0)", "translate3d(0, 0, 0)"]
			} : {
				opacity: [.001, 1],
				transform: ["translate3d(0, 16px, 0)", "translate3d(0, 0, 0)"],
				filter: ["blur(10px)", "blur(0px)"]
			},
			duration: feel === "snappy" ? 400 : feel === "soft" ? 640 : 560,
			easing: visualEasing
		}];
		case "flip-up": return [{
			keyframes: { transform: ["perspective(900px) translate3d(0, 16px, 0) rotateX(12deg)", "perspective(900px) translate3d(0, 0, 0) rotateX(0deg)"] },
			duration: Math.max(baseDuration, 520),
			easing: transformEasing
		}, {
			keyframes: { opacity: [.001, 1] },
			duration: Math.max(baseDuration, 440),
			easing: visualEasing
		}];
		case "pop": return [{
			keyframes: { transform: ["scale(0.9)", "scale(1)"] },
			duration: feel === "snappy" ? 340 : 460,
			easing: "cubic-bezier(0.22, 1.28, 0.36, 1)"
		}, {
			keyframes: { opacity: [.001, 1] },
			duration: feel === "snappy" ? 280 : 360,
			easing: visualEasing
		}];
		default: return [{
			keyframes: {
				opacity: [.001, 1],
				transform: ["translate3d(0, 18px, 0)", "translate3d(0, 0, 0)"]
			},
			duration: baseDuration,
			easing: visualEasing
		}];
	}
}
function animatePageBlockNative(el, presetName, feelName, delaySec = 0) {
	if (!el?.isConnected || typeof el.animate !== "function" || isReducedMotion()) return createNoopControl();
	activeElementAnimations.get(el)?.stop?.();
	const tracks = buildPageEntranceWaapi(presetName, feelName, el);
	const delayMs = Math.max(0, Math.round(delaySec * 1e3));
	const animations = [];
	for (const track of tracks) try {
		const anim = el.animate(track.keyframes, {
			duration: track.duration,
			delay: delayMs,
			easing: track.easing,
			fill: "backwards"
		});
		if (anim) animations.push(anim);
	} catch {}
	if (animations.length === 0) return createNoopControl();
	let cleaned = false;
	const clearVisuals = () => {
		if (cleaned) return;
		cleaned = true;
		activeControls.delete(ctrl);
		if (activeElementAnimations.get(el) === ctrl) activeElementAnimations.delete(el);
		if (el.style) {
			el.style.transform = "";
			el.style.filter = "";
			el.style.opacity = "";
		}
	};
	const ctrl = {
		finished: Promise.all(animations.map((anim) => anim?.finished?.catch?.(() => void 0) ?? Promise.resolve())).then(() => {
			clearVisuals();
		}),
		stop() {
			for (const anim of animations) try {
				anim?.cancel?.();
			} catch {}
			clearVisuals();
		},
		pause() {
			for (const anim of animations) try {
				anim?.pause?.();
			} catch {}
		},
		play() {
			for (const anim of animations) try {
				anim?.play?.();
			} catch {}
		}
	};
	activeElementAnimations.set(el, ctrl);
	activeControls.add(ctrl);
	return ctrl;
}
var pagePendingTimer = 0;
var clearPagePending = () => {
	if (pagePendingTimer) {
		clearTimeout(pagePendingTimer);
		pagePendingTimer = 0;
	}
	if (typeof document !== "undefined") document.documentElement?.classList?.remove("vibe-page-pending");
};
var markPagePending = () => {
	if (typeof document === "undefined" || !isPageMotionEnabled()) return;
	const root = document.documentElement;
	if (!root) return;
	root.classList.add("vibe-page-pending");
	if (pagePendingTimer) clearTimeout(pagePendingTimer);
	pagePendingTimer = setTimeout(() => {
		pagePendingTimer = 0;
		root.classList.remove("vibe-page-pending");
	}, 900);
};
function animatePage(root = typeof document !== "undefined" ? document : null, { force = false, deferFrame = false } = {}) {
	if (typeof window === "undefined" || !root || !isPageMotionEnabled()) {
		clearPagePending();
		return () => {};
	}
	if (typeof Element === "undefined" || typeof Element.prototype.animate !== "function") {
		clearPagePending();
		return () => {};
	}
	const scopeEl = root.nodeType === 9 ? root.body : root;
	if (!scopeEl) {
		clearPagePending();
		return () => {};
	}
	if (scopeEl.closest?.("[vibe\\:motion\\:page=\"false\"], [data-vibe-no-page-motion]")) {
		clearPagePending();
		return () => {};
	}
	const mainContainer = scopeEl.matches?.("#docs-content") ? scopeEl : scopeEl.querySelector?.("#docs-content") || scopeEl.querySelector?.(".auth-container") || (scopeEl.matches?.("main") ? scopeEl.querySelector(":scope > .main-container") || scopeEl : null) || scopeEl.querySelector?.("main .main-container") || scopeEl.querySelector?.("main");
	if (!mainContainer || mainContainer.closest?.("[vibe\\:motion\\:page=\"false\"], [data-vibe-no-page-motion]")) {
		clearPagePending();
		return () => {};
	}
	const filterVisible = (nodes) => Array.from(nodes).filter((el) => {
		if (!(el instanceof Element)) return false;
		const tag = el.tagName;
		if (tag === "SCRIPT" || tag === "STYLE" || tag === "TEMPLATE") return false;
		if (el.hasAttribute("hidden") || el.getAttribute("aria-hidden") === "true") return false;
		return true;
	});
	let candidateBlocks = filterVisible(mainContainer.children);
	let depth = 0;
	while (candidateBlocks.length === 1 && !mainContainer.matches("#docs-content, .auth-container") && candidateBlocks[0].tagName === "DIV" && !candidateBlocks[0].classList.contains("vibe-card") && candidateBlocks[0].children.length > 0 && depth < 3) {
		const inner = filterVisible(candidateBlocks[0].children);
		if (inner.length === 0) break;
		candidateBlocks = inner;
		depth++;
	}
	candidateBlocks = candidateBlocks.filter((el) => {
		if (el.hasAttribute("vibe:motion") || el.hasAttribute("data-vibe-motion")) return false;
		if (!force && activePageBlocks.has(el)) return false;
		return true;
	});
	const siblingAside = mainContainer.matches?.("#docs-content") ? mainContainer.parentElement?.querySelector?.(":scope > aside") : null;
	if (siblingAside instanceof Element && !siblingAside.hasAttribute("hidden") && siblingAside.getAttribute("aria-hidden") !== "true" && !siblingAside.hasAttribute("vibe:motion") && !siblingAside.hasAttribute("data-vibe-motion") && (force || !activePageBlocks.has(siblingAside))) candidateBlocks.push(siblingAside);
	if (candidateBlocks.length === 0) {
		clearPagePending();
		return () => {};
	}
	if (force) {
		for (const cleanup of Array.from(activePageCleanups)) try {
			cleanup();
		} catch {}
		activePageCleanups.clear();
	}
	const viewportLimit = (window.innerHeight || 800) * .96;
	const immediateBlocks = [];
	const scrollBlocks = [];
	candidateBlocks.forEach((el, idx) => {
		activePageBlocks.add(el);
		if (el === siblingAside) {
			immediateBlocks.push(el);
			return;
		}
		const rect = typeof el.getBoundingClientRect === "function" ? el.getBoundingClientRect() : null;
		if (idx < 3 || rect && rect.top < viewportLimit && rect.height >= 0) immediateBlocks.push(el);
		else scrollBlocks.push(el);
	});
	const pagePreset = getDefaultPagePreset();
	const pageEase = getDefaultMotionFeel() || "outExpo";
	const localCleanups = [];
	const shouldDefer = deferFrame && immediateBlocks.length > 0 && typeof requestAnimationFrame === "function" && typeof cancelAnimationFrame === "function" && document.visibilityState !== "hidden";
	let cancelled = false;
	let rafId = 0;
	let safetyTimer = 0;
	let savedOpacities = null;
	const clearPreHide = () => {
		if (!savedOpacities) return;
		for (const [el, prev] of savedOpacities) if (el?.style) el.style.opacity = prev;
		savedOpacities = null;
	};
	const startImmediate = () => {
		try {
			if (cancelled || immediateBlocks.length === 0 || !isPageMotionEnabled()) return;
			immediateBlocks.filter((el) => el.isConnected).forEach((el, idx) => {
				const ctrl = animatePageBlockNative(el, pagePreset, pageEase, idx * .065);
				localCleanups.push(() => ctrl?.stop?.());
			});
		} finally {
			clearPreHide();
			clearPagePending();
		}
	};
	if (shouldDefer) {
		savedOpacities = immediateBlocks.map((el) => {
			const prev = el.style ? el.style.opacity : "";
			if (el.style) el.style.opacity = "0.001";
			return [el, prev];
		});
		rafId = requestAnimationFrame(() => {
			rafId = 0;
			if (safetyTimer) {
				clearTimeout(safetyTimer);
				safetyTimer = 0;
			}
			if (cancelled) {
				clearPreHide();
				return;
			}
			startImmediate();
		});
		safetyTimer = setTimeout(() => {
			safetyTimer = 0;
			if (rafId) {
				cancelAnimationFrame(rafId);
				rafId = 0;
			}
			startImmediate();
		}, 64);
	} else if (immediateBlocks.length > 0) startImmediate();
	if (scrollBlocks.length > 0) {
		const stopReveal = onRevealMotion(scrollBlocks, (el) => {
			const ctrl = animatePageBlockNative(el, pagePreset, pageEase, 0);
			localCleanups.push(() => ctrl?.stop?.());
		}, {
			once: true,
			threshold: .01
		});
		localCleanups.push(stopReveal);
	}
	const cleanupAll = () => {
		cancelled = true;
		if (rafId) {
			cancelAnimationFrame(rafId);
			rafId = 0;
		}
		if (safetyTimer) {
			clearTimeout(safetyTimer);
			safetyTimer = 0;
		}
		clearPreHide();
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
var VibeMotion = {
	EASE: MOTION_EASE,
	SPRING: MOTION_SPRING,
	configure: configureMotion,
	getConfig: getMotionConfig,
	isReducedMotion,
	animate: safeAnimate,
	fadeIn: (target, opts) => presetMotion("fade-in", target, opts),
	fadeUp: (target, opts) => presetMotion("fade-up", target, opts),
	fadeDown: (target, opts) => presetMotion("fade-down", target, opts),
	slideLeft: (target, opts) => presetMotion("slide-left", target, opts),
	slideRight: (target, opts) => presetMotion("slide-right", target, opts),
	zoomIn: (target, opts) => presetMotion("zoom-in", target, opts),
	zoomOut: (target, opts) => presetMotion("zoom-out", target, opts),
	blurIn: (target, opts) => presetMotion("blur-in", target, opts),
	flipUp: (target, opts) => presetMotion("flip-up", target, opts),
	popIn: (target, opts) => presetMotion("pop", target, opts),
	bounce: (target, opts) => presetMotion("bounce", target, opts),
	pulse: (target, opts) => presetMotion("pulse", target, opts),
	shake: (target, opts) => presetMotion("shake", target, opts),
	wiggle: (target, opts) => presetMotion("wiggle", target, opts),
	wobble: (target, opts) => presetMotion("wobble", target, opts),
	float: (target, opts) => presetMotion("float", target, opts),
	preset: presetMotion,
	presets: getMotionPresets,
	register: registerMotion,
	unregister: unregisterMotion,
	play: playMotion,
	reset: resetMotionElement,
	stagger: staggerMotion,
	sequence: sequenceMotion,
	onReveal: onRevealMotion,
	scroll: scrollMotion,
	countTo: countMotionTo,
	init: initVibeMotion,
	animatePage,
	destroy: destroyVibeMotion
};
if (typeof window !== "undefined" && typeof document !== "undefined") {
	window.VibeMotion = VibeMotion;
	const boot = () => {
		syncMotionHtmlClasses();
		initVibeMotion(document);
		animatePage(document, { deferFrame: false });
		clearPagePending();
	};
	if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", boot, { once: true });
	else boot();
	if (!window.__vibeMotionLifecycleBound) {
		window.__vibeMotionLifecycleBound = true;
		let pendingSpaNavigation = false;
		document.addEventListener("livewire:navigating", (event) => {
			pendingSpaNavigation = true;
			destroyVibeMotion();
			if (typeof event?.detail?.onSwap === "function") event.detail.onSwap(markPagePending);
			else markPagePending();
		});
		document.addEventListener("livewire:navigated", () => {
			syncMotionHtmlClasses();
			initVibeMotion(document);
			if (pendingSpaNavigation) {
				pendingSpaNavigation = false;
				if (document.documentElement?.classList?.contains("vibe-page-pending")) animatePage(document, { deferFrame: false });
				else clearPagePending();
			}
		});
	}
}
//#endregion
export { MOTION_EASE, MOTION_SPRING, VibeMotion, VibeMotion as default, animatePage, animateTableBody, configureMotion, countMotionTo, destroyVibeMotion, getMotionConfig, getMotionPresets, initVibeMotion, isReducedMotion, onRevealMotion, playMotion, presetMotion, registerMotion, resetMotionElement, resolveElements, safeAnimate, scrollMotion, sequenceMotion, staggerMotion, unregisterMotion };
