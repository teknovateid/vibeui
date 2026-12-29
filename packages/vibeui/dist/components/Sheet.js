'use client';
import { cn } from "../lib/cn.js";
import { useDialogController } from "../hooks/useDialogController.js";
import { Button } from "./Button.js";
import { VibeMotion } from "../lib/motion-engine.js";
import { canAnimateElement, hasWaapiSupport, playManagedMotion, presetManagedMotion } from "../lib/motion.js";
import { useResizableSize } from "../hooks/useResizableSize.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Sheet.tsx
var OPEN_SHEET_EVENT = "vibe:sheet:open";
var CLOSE_SHEET_EVENT = "vibe:sheet:close";
var TOGGLE_SHEET_EVENT = "vibe:sheet:toggle";
var CLOSE_SHEET_GROUP_EVENT = "close-sheet-group";
var SHEET_GROUP_CHANGE_EVENT = "sheet-group-change";
var DEFAULT_SHEET_GROUP_CONFIG = {
	closeMode: "one",
	escapeMode: "one",
	stackedEffect: true,
	singleBackdrop: true,
	underlayClick: "dismiss",
	offset: 16,
	maxVisibleDepth: 3,
	baseZIndex: 60,
	zStep: 10
};
var reactSheetGroups = /* @__PURE__ */ new Map();
var SheetGroupContext = React$1.createContext(null);
function lockReactGroupDismiss(group, channel) {
	if (!group) return;
	const key = channel === "escape" ? "_dismissEscapeLock" : "_dismissClickLock";
	group[key] = true;
	window.setTimeout(() => {
		group[key] = false;
	}, 0);
}
function isReactGroupDismissLocked(group, channel) {
	if (!group) return false;
	return Boolean(channel === "escape" ? group._dismissEscapeLock : group._dismissClickLock);
}
function ensureReactSheetGroup(groupId, configPatch) {
	let group = reactSheetGroups.get(groupId);
	if (!group) {
		group = {
			id: groupId,
			config: {
				id: groupId,
				...DEFAULT_SHEET_GROUP_CONFIG
			},
			entries: /* @__PURE__ */ new Map(),
			stack: [],
			_lastSig: "",
			_dismissClickLock: false,
			_dismissEscapeLock: false
		};
		reactSheetGroups.set(groupId, group);
	}
	if (configPatch) {
		const nextCloseMode = configPatch.closeMode === "all" ? "all" : "one";
		const nextEscapeMode = configPatch.escapeMode === "all" || configPatch.escapeMode === "one" ? configPatch.escapeMode : nextCloseMode;
		group.config = {
			...group.config,
			...configPatch,
			id: groupId,
			closeMode: nextCloseMode,
			escapeMode: nextEscapeMode,
			maxVisibleDepth: Math.max(1, Number(configPatch.maxVisibleDepth ?? group.config.maxVisibleDepth) || 3),
			baseZIndex: Number(configPatch.baseZIndex ?? group.config.baseZIndex) || 60,
			zStep: Math.max(1, Number(configPatch.zStep ?? group.config.zStep) || 10),
			offset: Number.isFinite(Number(configPatch.offset)) ? Number(configPatch.offset) : group.config.offset,
			underlayClick: configPatch.underlayClick === "focus" ? "focus" : "dismiss"
		};
		syncReactGroupVisuals(group);
	}
	return group;
}
function resetReactSheetGroupStyles(el) {
	if (!el) return;
	el.classList.remove("vibe-sheet-underlay", "vibe-sheet-backdrop-ghost", "vibe-sheet-backdrop-passthrough");
	el.style.zIndex = "";
	el.style.removeProperty("--vibe-sheet-depth");
	el.style.removeProperty("--vibe-sheet-offset");
}
function syncReactGroupVisuals(group) {
	group.stack = group.stack.filter((id) => {
		const entry = group.entries.get(id);
		return Boolean(entry && entry.isOpen());
	});
	const activeIds = new Set(group.stack);
	for (const [id, entry] of group.entries.entries()) if (!activeIds.has(id)) resetReactSheetGroupStyles(entry.getElement());
	const total = group.stack.length;
	group.stack.forEach((id, index) => {
		const el = group.entries.get(id)?.getElement() ?? null;
		if (!el) return;
		const depth = total - 1 - index;
		const clampedDepth = Math.min(depth, Math.max(1, group.config.maxVisibleDepth));
		const z = group.config.baseZIndex + index * group.config.zStep;
		el.style.zIndex = String(z);
		const isGhost = Boolean(group.config.singleBackdrop && index > 0);
		el.classList.toggle("vibe-sheet-backdrop-ghost", isGhost);
		const isUnderlay = Boolean(group.config.stackedEffect && depth > 0);
		el.classList.toggle("vibe-sheet-underlay", isUnderlay);
		if (isUnderlay) {
			el.style.setProperty("--vibe-sheet-depth", String(clampedDepth));
			el.style.setProperty("--vibe-sheet-offset", `${group.config.offset}px`);
		} else {
			el.style.removeProperty("--vibe-sheet-depth");
			el.style.removeProperty("--vibe-sheet-offset");
		}
	});
	const sig = group.stack.join("|");
	if (sig !== group._lastSig) {
		group._lastSig = sig;
		if (typeof window !== "undefined") window.dispatchEvent(new CustomEvent(SHEET_GROUP_CHANGE_EVENT, { detail: {
			id: group.id,
			stack: [...group.stack],
			count: total,
			topId: total > 0 ? group.stack[total - 1] : null
		} }));
	}
}
function promoteReactSheetInGroup(groupId, sheetId, reorderTopLayer = false) {
	const group = ensureReactSheetGroup(groupId);
	if (!group.entries.has(sheetId)) return;
	group.stack = group.stack.filter((id) => id !== sheetId);
	group.stack.push(sheetId);
	if (reorderTopLayer) group.entries.get(sheetId)?.reopenOnTop?.();
	syncReactGroupVisuals(group);
}
function removeReactSheetFromGroup(groupId, sheetId) {
	const group = reactSheetGroups.get(groupId);
	if (!group) return;
	group.stack = group.stack.filter((id) => id !== sheetId);
	resetReactSheetGroupStyles(group.entries.get(sheetId)?.getElement() ?? null);
	syncReactGroupVisuals(group);
}
function isTopInReactGroup(groupId, sheetId) {
	if (!groupId) return true;
	const group = reactSheetGroups.get(groupId);
	if (!group || group.stack.length === 0) return true;
	return group.stack[group.stack.length - 1] === sheetId;
}
function findUnderlayEntryByPoint(group, excludeId, point) {
	if (!point) return null;
	for (let i = group.stack.length - 1; i >= 0; i--) {
		const id = group.stack[i];
		if (id === excludeId) continue;
		const entry = group.entries.get(id);
		const el = entry?.getElement();
		if (!el) continue;
		const rect = el.getBoundingClientRect();
		if (rect.width > 0 && rect.height > 0 && point.clientX >= rect.left && point.clientX <= rect.right && point.clientY >= rect.top && point.clientY <= rect.bottom) return entry ?? null;
	}
	return null;
}
function closeSheetGroup(groupId) {
	const group = reactSheetGroups.get(groupId);
	if (!group) return;
	const order = [...group.stack].reverse();
	for (const id of order) {
		const entry = group.entries.get(id);
		if (!entry || !entry.isOpen()) continue;
		if (!entry.isDismissible()) {
			entry.triggerPop();
			break;
		}
		entry.close();
	}
}
function closeTopSheet(groupId) {
	const group = reactSheetGroups.get(groupId);
	if (!group || group.stack.length === 0) return;
	const topId = group.stack[group.stack.length - 1];
	group.entries.get(topId)?.close();
}
function getSheetGroupStack(groupId) {
	const group = reactSheetGroups.get(groupId);
	return group ? [...group.stack] : [];
}
function getSheetGroupCount(groupId) {
	return reactSheetGroups.get(groupId)?.stack.length ?? 0;
}
function getSheetGroupTop(groupId) {
	const group = reactSheetGroups.get(groupId);
	if (!group || group.stack.length === 0) return null;
	return group.stack[group.stack.length - 1];
}
/** Coordinates stacked `<Sheet>` overlays with dynamic z-index/top-layer order, single backdrop, depth offset, and `one`/`all` dismissal. */
function SheetGroup({ id, closeMode = "one", escapeMode, stackedEffect = true, singleBackdrop = true, underlayClick = "dismiss", offset = 16, maxVisibleDepth = 3, baseZIndex = 60, zStep = 10, children }) {
	const reactId = React$1.useId();
	const groupId = id ?? `vibe-sheet-group-${reactId}`;
	const resolvedEscapeMode = escapeMode ?? closeMode;
	const config = React$1.useMemo(() => ({
		id: groupId,
		closeMode,
		escapeMode: resolvedEscapeMode,
		stackedEffect,
		singleBackdrop,
		underlayClick,
		offset,
		maxVisibleDepth,
		baseZIndex,
		zStep
	}), [
		baseZIndex,
		closeMode,
		groupId,
		maxVisibleDepth,
		offset,
		resolvedEscapeMode,
		singleBackdrop,
		stackedEffect,
		underlayClick,
		zStep
	]);
	React$1.useLayoutEffect(() => {
		ensureReactSheetGroup(groupId, config);
	}, [config, groupId]);
	React$1.useEffect(() => {
		if (typeof window === "undefined") return;
		const onCloseGroup = (e) => {
			if (extractSheetEventTarget(e.detail) === groupId) closeSheetGroup(groupId);
		};
		window.addEventListener(CLOSE_SHEET_GROUP_EVENT, onCloseGroup);
		return () => {
			window.removeEventListener(CLOSE_SHEET_GROUP_EVENT, onCloseGroup);
			const group = reactSheetGroups.get(groupId);
			if (group && group.entries.size === 0) reactSheetGroups.delete(groupId);
		};
	}, [groupId]);
	return /* @__PURE__ */ jsx(SheetGroupContext.Provider, {
		value: config,
		children
	});
}
SheetGroup.displayName = "SheetGroup";
function extractSheetEventTarget(detail) {
	if (typeof detail === "string") return detail;
	if (Array.isArray(detail)) return typeof detail[0] === "string" ? detail[0] : void 0;
	if (detail && typeof detail === "object") {
		const obj = detail;
		if (typeof obj.id === "string") return obj.id;
		const first = Object.values(obj)[0];
		return typeof first === "string" ? first : void 0;
	}
}
function normalizeSheetAnimation(animation) {
	if (!animation || animation === "false" || animation === "none") return false;
	if (animation === true || animation === "auto") return "slide";
	return animation;
}
function openSheet(id) {
	if (typeof window === "undefined") return;
	window.dispatchEvent(new CustomEvent(OPEN_SHEET_EVENT, { detail: id }));
}
function closeSheet(id = "*") {
	if (typeof window === "undefined") return;
	window.dispatchEvent(new CustomEvent(CLOSE_SHEET_EVENT, { detail: id }));
}
function toggleSheet(id) {
	if (typeof window === "undefined") return;
	window.dispatchEvent(new CustomEvent(TOGGLE_SHEET_EVENT, { detail: id }));
}
function closeAllSheets() {
	closeSheet("*");
}
var SheetContext = React$1.createContext(null);
/** Shared resizer strip matching Blade `sheet-body.blade.php` edge handle & active hairline. */
var SheetResizeHandle = React$1.forwardRef(function SheetResizeHandle({ edge, isResizing, valueNow, valueMin, valueMax, onStartResize, onStepResize, label = "Resize panel", children, className }, ref) {
	const isHorizontal = edge === "left" || edge === "right";
	const hasCustomIndicator = children !== void 0 && children !== null;
	return /* @__PURE__ */ jsx("div", {
		ref,
		role: "separator",
		tabIndex: 0,
		"aria-label": label,
		"aria-orientation": isHorizontal ? "vertical" : "horizontal",
		"aria-valuenow": Math.round(valueNow),
		"aria-valuemin": Math.round(valueMin),
		"aria-valuemax": Math.round(valueMax),
		onMouseDown: onStartResize,
		onTouchStart: onStartResize,
		onKeyDown: onStepResize,
		className: cn("vibe-sheet-resize-handle absolute z-30 items-center justify-center group/resizer touch-none select-none [-webkit-user-select:none] focus-visible:outline-none", hasCustomIndicator ? isHorizontal ? "hidden md:inline-flex" : "inline-flex" : isHorizontal ? "hidden md:flex" : "flex", hasCustomIndicator ? edge === "left" ? "top-1/2 -translate-y-1/2 right-0 translate-x-1/2 cursor-col-resize" : edge === "right" ? "top-1/2 -translate-y-1/2 left-0 -translate-x-1/2 cursor-col-resize" : edge === "top" ? "left-1/2 -translate-x-1/2 bottom-0 translate-y-1/2 cursor-row-resize" : "left-1/2 -translate-x-1/2 top-0 -translate-y-1/2 cursor-row-resize" : edge === "left" ? "inset-y-0 -right-2.5 w-5 cursor-col-resize" : edge === "right" ? "inset-y-0 -left-2.5 w-5 cursor-col-resize" : edge === "top" ? "inset-x-0 -bottom-2.5 h-5 cursor-row-resize" : "inset-x-0 -top-2.5 h-5 cursor-row-resize", className),
		children: children ?? /* @__PURE__ */ jsx("div", { className: cn("rounded-full transition-opacity duration-150", isHorizontal ? "h-full w-0.5" : "w-full h-0.5", isResizing ? "opacity-100 bg-primary" : "opacity-0 group-hover/resizer:opacity-100 group-focus-visible/resizer:opacity-100 bg-muted-foreground/60") })
	});
});
SheetResizeHandle.displayName = "SheetResizeHandle";
var SHEET_POSITION_CLASSES = {
	right: "inset-y-0 right-0 left-auto h-dvh max-h-dvh border-l",
	left: "inset-y-0 left-0 right-auto h-dvh max-h-dvh border-r",
	top: "inset-x-0 top-0 bottom-auto w-full max-w-full border-b",
	bottom: "inset-x-0 bottom-0 top-auto w-full max-w-full border-t"
};
var SHEET_VARIANT_CLASSES = {
	default: "bg-card text-card-foreground border-border",
	card: "bg-card text-card-foreground border-border",
	muted: "bg-muted text-muted-foreground border-border",
	sidebar: "vibe-sheet-variant-sidebar bg-sidebar text-sidebar-foreground border-sidebar-border"
};
var NUMERIC_PRESET_MAP = {
	sm: 300,
	md: 380,
	lg: 500,
	xl: 640,
	"2xl": 768
};
var HORIZONTAL_SIZES = {
	sm: "w-full max-w-[300px]",
	md: "w-full max-w-[380px]",
	lg: "w-full max-w-[500px]",
	xl: "w-full max-w-[640px]",
	"2xl": "w-full max-w-[768px]",
	full: "w-full max-w-full"
};
var VERTICAL_SIZES = {
	sm: "max-h-[300px]",
	md: "max-h-[380px]",
	lg: "max-h-[500px]",
	xl: "max-h-[640px]",
	"2xl": "max-h-[768px]",
	full: "h-dvh max-h-dvh"
};
function hasSheetLayoutSlots(children, depth = 0) {
	if (depth > 2) return false;
	return React$1.Children.toArray(children).some((child) => {
		if (!React$1.isValidElement(child)) return false;
		if (child.type === SheetHeader || child.type === SheetContent || child.type === SheetFooter) return true;
		if ((child.type === React$1.Fragment || child.type === "form") && child.props?.children) return hasSheetLayoutSlots(child.props.children, depth + 1);
		return false;
	});
}
function hasSheetHandleChild(children, depth = 0) {
	if (depth > 4) return false;
	return React$1.Children.toArray(children).some((child) => {
		if (!React$1.isValidElement(child)) return false;
		if (child.type === SheetHandle) return true;
		if (child.props?.children) return hasSheetHandleChild(child.props.children, depth + 1);
		return false;
	});
}
var Sheet = React$1.forwardRef(function Sheet({ id, group: groupProp, open: controlledOpen, defaultOpen, onOpenChange, position = "right", size = "md", variant = "default", layout = "fixed", behavior = "collapsible", animation = "slide", resizable = false, resizeHandle = "auto", showToggle = false, minSize = 180, maxSize = 640, minifiedSize = 80, minified: controlledMinified, onMinifiedChange, persist = false, backdrop = true, backdropClassName, dismissible, closeOnOutsideClick, showClose, dismissibleButton, title, description, footer, style, className, children, ...props }, forwardedRef) {
	const reactId = React$1.useId();
	const sheetId = id ?? `vibe-sheet-${reactId}`;
	const groupCtx = React$1.useContext(SheetGroupContext);
	const resolvedGroupId = groupProp ?? groupCtx?.id ?? null;
	const titleId = `${sheetId}-title`;
	const descId = `${sheetId}-description`;
	const isHorizontal = position === "left" || position === "right";
	const isFixed = layout === "fixed";
	const isAbsolute = layout === "absolute";
	const isOverlay = isFixed || isAbsolute;
	const resolvedDismissible = closeOnOutsideClick ?? dismissible ?? isOverlay;
	const resolvedShowClose = showClose ?? dismissibleButton ?? true;
	const normalizedAnimation = normalizeSheetAnimation(animation);
	const persistStorageKey = persist && id ? `vibe-sheet:${id}` : null;
	const isControlled = controlledOpen !== void 0;
	const [uncontrolledOpen, setUncontrolledOpen] = React$1.useState(() => {
		if (!isControlled && persistStorageKey && typeof window !== "undefined") try {
			const raw = window.localStorage.getItem(persistStorageKey);
			if (raw) {
				const parsed = JSON.parse(raw);
				if (typeof parsed.open === "boolean") return parsed.open;
			}
		} catch {}
		return defaultOpen !== void 0 ? defaultOpen : true;
	});
	const effectiveOpen = behavior === "static" ? true : isControlled ? controlledOpen : uncontrolledOpen;
	const effectiveOpenRef = React$1.useRef(effectiveOpen);
	effectiveOpenRef.current = effectiveOpen;
	const setOpen = React$1.useCallback((next) => {
		if (!isControlled) setUncontrolledOpen(next);
		onOpenChange?.(next);
	}, [isControlled, onOpenChange]);
	React$1.useEffect(() => {
		if (typeof window === "undefined") return;
		const onOpen = (e) => {
			if (extractSheetEventTarget(e.detail) === sheetId) setOpen(true);
		};
		const onClose = (e) => {
			const target = extractSheetEventTarget(e.detail);
			if (!target || target === sheetId || target === "*") setOpen(false);
		};
		const onToggle = (e) => {
			if (extractSheetEventTarget(e.detail) === sheetId) setOpen(!effectiveOpenRef.current);
		};
		window.addEventListener(OPEN_SHEET_EVENT, onOpen);
		window.addEventListener(CLOSE_SHEET_EVENT, onClose);
		window.addEventListener(TOGGLE_SHEET_EVENT, onToggle);
		window.addEventListener("open-sheet", onOpen);
		window.addEventListener("close-sheet", onClose);
		window.addEventListener("toggle-sheet", onToggle);
		return () => {
			window.removeEventListener(OPEN_SHEET_EVENT, onOpen);
			window.removeEventListener(CLOSE_SHEET_EVENT, onClose);
			window.removeEventListener(TOGGLE_SHEET_EVENT, onToggle);
			window.removeEventListener("open-sheet", onOpen);
			window.removeEventListener("close-sheet", onClose);
			window.removeEventListener("toggle-sheet", onToggle);
		};
	}, [setOpen, sheetId]);
	const dimensionLimitClasses = variant === "sidebar" ? isHorizontal ? "max-w-[calc(100vw-3rem)] md:max-w-full max-h-full" : "max-h-[calc(100dvh-3rem)] md:max-h-full max-w-full" : "max-w-full max-h-full";
	const initialNumericPx = typeof size === "number" ? size : size === "full" ? 420 : NUMERIC_PRESET_MAP[size] ?? 350;
	const [customSizePx, setCustomSizePx] = React$1.useState(() => {
		if (persistStorageKey && typeof window !== "undefined") try {
			const raw = window.localStorage.getItem(persistStorageKey);
			if (raw) {
				const parsed = JSON.parse(raw);
				if (typeof parsed.sizePx === "number" && Number.isFinite(parsed.sizePx)) return parsed.sizePx;
			}
		} catch {}
		return initialNumericPx;
	});
	const [uncontrolledMinified, setUncontrolledMinified] = React$1.useState(() => {
		if (persistStorageKey && typeof window !== "undefined") try {
			const raw = window.localStorage.getItem(persistStorageKey);
			if (raw) {
				const parsed = JSON.parse(raw);
				if (typeof parsed.minified === "boolean") return parsed.minified;
			}
		} catch {}
		return false;
	});
	const isMinified = (controlledMinified ?? uncontrolledMinified) && behavior === "minify";
	React$1.useEffect(() => {
		if (!persistStorageKey || typeof window === "undefined") return;
		try {
			window.localStorage.setItem(persistStorageKey, JSON.stringify({
				sizePx: customSizePx,
				minified: isMinified,
				open: effectiveOpen
			}));
		} catch {}
	}, [
		customSizePx,
		effectiveOpen,
		isMinified,
		persistStorageKey
	]);
	const getSlideEnterKeyframes = React$1.useCallback(() => {
		if (position === "left") return {
			x: ["-100%", "0%"],
			opacity: [.6, 1]
		};
		if (position === "top") return {
			y: ["-100%", "0%"],
			opacity: [.6, 1]
		};
		if (position === "bottom") return {
			y: ["100%", "0%"],
			opacity: [.6, 1]
		};
		return {
			x: ["100%", "0%"],
			opacity: [.6, 1]
		};
	}, [position]);
	const getSlideExitKeyframes = React$1.useCallback((startOpacity = 1) => {
		if (position === "left") return {
			x: ["0%", "-100%"],
			opacity: [startOpacity, 0]
		};
		if (position === "top") return {
			y: ["0%", "-100%"],
			opacity: [startOpacity, 0]
		};
		if (position === "bottom") return {
			y: ["0%", "100%"],
			opacity: [startOpacity, 0]
		};
		return {
			x: ["0%", "100%"],
			opacity: [startOpacity, 0]
		};
	}, [position]);
	const getSheetEntrySpec = React$1.useCallback(() => {
		if (normalizedAnimation === "slide") return {
			keyframes: getSlideEnterKeyframes(),
			options: VibeMotion.SPRING.sheet,
			centerOrigin: false
		};
		if (normalizedAnimation === "fade-up") return {
			keyframes: {
				opacity: [.001, 1],
				y: [14, 0]
			},
			options: {
				duration: .34,
				ease: VibeMotion.EASE.outExpo
			},
			centerOrigin: false
		};
		if (normalizedAnimation === "pop") return {
			keyframes: {
				opacity: [
					.001,
					1,
					1
				],
				scale: [
					.92,
					1.018,
					1
				]
			},
			options: {
				duration: .38,
				times: [
					0,
					.62,
					1
				],
				ease: VibeMotion.EASE.outExpo
			},
			centerOrigin: false
		};
		if (normalizedAnimation === "bounce") return {
			keyframes: {
				opacity: [
					.001,
					1,
					1,
					1,
					1
				],
				scale: [
					.88,
					1.03,
					.985,
					1.008,
					1
				]
			},
			options: {
				duration: .52,
				times: [
					0,
					.42,
					.68,
					.86,
					1
				],
				ease: VibeMotion.EASE.outQuart
			},
			centerOrigin: false
		};
		if (normalizedAnimation === "wobble") return {
			keyframes: {
				opacity: [
					.001,
					1,
					1,
					1,
					1,
					1
				],
				rotate: [
					-2.4,
					2,
					-1.3,
					.8,
					-.35,
					0
				]
			},
			options: {
				duration: .54,
				ease: VibeMotion.EASE.outQuart
			},
			centerOrigin: true
		};
		if (normalizedAnimation === "shake") return {
			keyframes: {
				opacity: [
					.001,
					1,
					1,
					1,
					1,
					1
				],
				x: [
					0,
					-10,
					8,
					-5,
					3,
					0
				]
			},
			options: {
				duration: .46,
				ease: VibeMotion.EASE.outQuart
			},
			centerOrigin: false
		};
		if (normalizedAnimation === "pulse") return {
			keyframes: { opacity: [.001, 1] },
			options: {
				duration: .28,
				ease: VibeMotion.EASE.outExpo
			},
			centerOrigin: false
		};
		return null;
	}, [normalizedAnimation, getSlideEnterKeyframes]);
	const shouldWaapiEntry = Boolean(normalizedAnimation && normalizedAnimation !== "pulse" && canAnimateElement(normalizedAnimation) && hasWaapiSupport());
	const isManagedMotion = shouldWaapiEntry || !normalizedAnimation;
	const useCssEntryFallback = Boolean(normalizedAnimation && (!shouldWaapiEntry || normalizedAnimation === "pulse"));
	const resolvedDismissibleRef = React$1.useRef(resolvedDismissible);
	resolvedDismissibleRef.current = resolvedDismissible;
	const triggerGroupPopRef = React$1.useRef(() => {});
	const setOpenRef = React$1.useRef(setOpen);
	setOpenRef.current = setOpen;
	const handleGroupDismiss = React$1.useCallback((reason, point) => {
		if (!resolvedGroupId) return false;
		const group = reactSheetGroups.get(resolvedGroupId);
		if (!group) return false;
		const channel = reason === "escape" ? "escape" : "click";
		if (isReactGroupDismissLocked(group, channel)) return true;
		if (!isTopInReactGroup(resolvedGroupId, sheetId)) return true;
		if (reason === "backdrop" && group.config.underlayClick === "focus") {
			const hit = findUnderlayEntryByPoint(group, sheetId, point);
			if (hit) {
				lockReactGroupDismiss(group, "click");
				promoteReactSheetInGroup(resolvedGroupId, hit.id, true);
				return true;
			}
		}
		const mode = reason === "escape" ? group.config.escapeMode : group.config.closeMode;
		lockReactGroupDismiss(group, channel);
		if (mode === "all") {
			closeSheetGroup(resolvedGroupId);
			return true;
		}
		setOpenRef.current(false);
		return true;
	}, [resolvedGroupId, sheetId]);
	const { dialogRef, popping, entranceSettled, requestClose, dialogEventProps } = useDialogController({
		open: isFixed ? effectiveOpen : false,
		onOpenChange: (next) => {
			if (!next && resolvedGroupId) {
				const group = reactSheetGroups.get(resolvedGroupId);
				if (group && effectiveOpenRef.current) lockReactGroupDismiss(group, "click");
			}
			setOpen(next);
		},
		onDismiss: resolvedGroupId ? handleGroupDismiss : void 0,
		dismissible: resolvedDismissible,
		shouldUseManagedMotion: isManagedMotion,
		onEnter: (dialog, markSettled) => {
			if (!shouldWaapiEntry) return;
			const spec = getSheetEntrySpec();
			if (!spec) {
				presetManagedMotion(normalizedAnimation, dialog, {
					keepManagedClass: true,
					onSettled: markSettled
				});
				return;
			}
			VibeMotion.reset?.(dialog);
			if (spec.centerOrigin) dialog.style.transformOrigin = "center";
			if (backdrop && typeof dialog.animate === "function") try {
				const backdropAnim = dialog.animate([{ opacity: 0 }, { opacity: 1 }], {
					duration: 240,
					easing: "ease-out",
					fill: "both",
					pseudoElement: "::backdrop"
				});
				Promise.resolve(backdropAnim?.finished).catch(() => {}).finally(() => {
					try {
						backdropAnim?.cancel?.();
					} catch {}
				});
			} catch {}
			playManagedMotion(dialog, spec.keyframes, {
				...spec.options,
				keepManagedClass: true,
				onSettled: () => {
					dialog.style.transformOrigin = "";
					markSettled();
				}
			});
		},
		onExit: (dialog, finishClose) => {
			if (!canAnimateElement(normalizedAnimation) || !hasWaapiSupport()) return false;
			if (dialog.getBoundingClientRect().width === 0) return false;
			const rawOpacity = Number.parseFloat(window.getComputedStyle(dialog).opacity);
			const startOpacity = Number.isFinite(rawOpacity) && rawOpacity > 0 ? Math.min(1, rawOpacity) : 1;
			dialog.style.transformOrigin = "";
			dialog.classList.add("is-closing", "vibe-motion-managed");
			let backdropAnim = null;
			if (backdrop && typeof dialog.animate === "function") try {
				backdropAnim = dialog.animate([{ opacity: startOpacity }, { opacity: 0 }], {
					duration: 420,
					easing: "cubic-bezier(0.4, 0, 0.2, 1)",
					fill: "forwards",
					pseudoElement: "::backdrop"
				});
			} catch {
				backdropAnim = null;
			}
			const exitCtrl = playManagedMotion(dialog, getSlideExitKeyframes(startOpacity), {
				duration: .42,
				ease: [
					.4,
					0,
					.2,
					1
				],
				keepTransform: true,
				keepManagedClass: true
			});
			Promise.race([Promise.allSettled([exitCtrl?.finished, backdropAnim?.finished].filter(Boolean)), new Promise((resolve) => window.setTimeout(resolve, 600))]).finally(() => {
				finishClose();
				try {
					backdropAnim?.cancel?.();
				} catch {}
				VibeMotion.reset?.(dialog);
			});
			return true;
		},
		onPop: (dialog) => {
			if (!canAnimateElement(normalizedAnimation)) return;
			playManagedMotion(dialog, position === "top" || position === "bottom" ? { y: [
				0,
				position === "top" ? 6 : -6,
				0
			] } : { x: [
				0,
				position === "left" ? 6 : -6,
				0
			] }, {
				duration: .28,
				ease: "outExpo",
				keepManagedClass: true
			});
		}
	});
	const absRef = React$1.useRef(null);
	const previousFocusRef = React$1.useRef(null);
	const [absMounted, setAbsMounted] = React$1.useState(isAbsolute && effectiveOpen);
	triggerGroupPopRef.current = () => {
		const el = isAbsolute ? absRef.current : dialogRef.current;
		if (!el) return;
		el.classList.remove("animate-vibe-dismiss-pop");
		el.offsetWidth;
		el.classList.add("animate-vibe-dismiss-pop");
		if (canAnimateElement(normalizedAnimation)) playManagedMotion(el, position === "top" || position === "bottom" ? { y: [
			0,
			position === "top" ? 6 : -6,
			0
		] } : { x: [
			0,
			position === "left" ? 6 : -6,
			0
		] }, {
			duration: .28,
			ease: "outExpo",
			keepManagedClass: true
		});
		window.setTimeout(() => el.classList.remove("animate-vibe-dismiss-pop"), 450);
	};
	React$1.useLayoutEffect(() => {
		if (!resolvedGroupId || !isOverlay) return;
		const group = ensureReactSheetGroup(resolvedGroupId);
		const entry = {
			id: sheetId,
			isOpen: () => effectiveOpenRef.current,
			isDismissible: () => resolvedDismissibleRef.current,
			close: () => setOpenRef.current(false),
			triggerPop: () => triggerGroupPopRef.current(),
			getElement: () => isAbsolute ? absRef.current : dialogRef.current,
			reopenOnTop: isFixed ? () => {
				const dlg = dialogRef.current;
				if (dlg && dlg.open && typeof dlg.close === "function" && typeof dlg.showModal === "function") {
					dlg.close();
					dlg.showModal();
				}
			} : void 0
		};
		group.entries.set(sheetId, entry);
		return () => {
			const current = reactSheetGroups.get(resolvedGroupId);
			if (!current) return;
			current.entries.delete(sheetId);
			current.stack = current.stack.filter((sid) => sid !== sheetId);
			resetReactSheetGroupStyles(entry.getElement());
			syncReactGroupVisuals(current);
			if (current.entries.size === 0 && current.stack.length === 0) reactSheetGroups.delete(resolvedGroupId);
		};
	}, [
		dialogRef,
		isAbsolute,
		isFixed,
		isOverlay,
		resolvedGroupId,
		sheetId
	]);
	React$1.useLayoutEffect(() => {
		if (!resolvedGroupId || !isOverlay) return;
		if (effectiveOpen) promoteReactSheetInGroup(resolvedGroupId, sheetId);
		else removeReactSheetFromGroup(resolvedGroupId, sheetId);
	}, [
		effectiveOpen,
		isOverlay,
		resolvedGroupId,
		sheetId
	]);
	React$1.useLayoutEffect(() => {
		if (!isAbsolute) return;
		if (effectiveOpen) setAbsMounted(true);
		const node = absRef.current;
		if (effectiveOpen) {
			if (!node || !shouldWaapiEntry) return;
			node.classList.remove("is-closing");
			const spec = getSheetEntrySpec();
			if (!spec) {
				const ctrl = presetManagedMotion(normalizedAnimation, node, { keepManagedClass: true });
				return () => ctrl?.stop?.();
			}
			VibeMotion.reset?.(node);
			if (spec.centerOrigin) node.style.transformOrigin = "center";
			const ctrl = playManagedMotion(node, spec.keyframes, {
				...spec.options,
				keepManagedClass: true,
				onSettled: () => {
					node.style.transformOrigin = "";
				}
			});
			return () => {
				node.style.transformOrigin = "";
				ctrl?.stop?.();
			};
		}
		if (!absMounted || !node || !shouldWaapiEntry || !canAnimateElement(normalizedAnimation)) {
			if (absMounted) setAbsMounted(false);
			return;
		}
		if (node.getBoundingClientRect().width === 0) {
			setAbsMounted(false);
			return;
		}
		let cancelled = false;
		const rawOpacity = Number.parseFloat(window.getComputedStyle(node).opacity);
		const startOpacity = Number.isFinite(rawOpacity) && rawOpacity > 0 ? Math.min(1, rawOpacity) : 1;
		node.style.transformOrigin = "";
		node.classList.add("is-closing", "vibe-motion-managed");
		const exitCtrl = playManagedMotion(node, getSlideExitKeyframes(startOpacity), {
			duration: .42,
			ease: [
				.4,
				0,
				.2,
				1
			],
			keepTransform: true,
			keepManagedClass: true
		});
		Promise.race([Promise.resolve(exitCtrl?.finished).catch(() => {}), new Promise((resolve) => window.setTimeout(resolve, 600))]).finally(() => {
			if (cancelled) return;
			node.classList.remove("is-closing");
			VibeMotion.reset?.(node);
			setAbsMounted(false);
		});
		return () => {
			cancelled = true;
			exitCtrl?.stop?.();
		};
	}, [
		absMounted,
		effectiveOpen,
		getSheetEntrySpec,
		getSlideExitKeyframes,
		isAbsolute,
		normalizedAnimation,
		shouldWaapiEntry
	]);
	React$1.useEffect(() => {
		if (!isAbsolute || !effectiveOpen) return;
		const active = typeof document !== "undefined" ? document.activeElement : null;
		if (active && (!absRef.current || !absRef.current.contains(active))) previousFocusRef.current = active;
		const autoTarget = absRef.current?.querySelector("[autofocus]");
		if (autoTarget) autoTarget.focus({ preventScroll: true });
		const onKeyDown = (e) => {
			if (e.key === "Escape" && resolvedDismissible) {
				if (resolvedGroupId && handleGroupDismiss("escape")) {
					e.preventDefault();
					return;
				}
				e.preventDefault();
				setOpen(false);
			}
		};
		const onPointerDown = (e) => {
			if (!resolvedDismissible || !absRef.current) return;
			if (!absRef.current.contains(e.target)) {
				if (resolvedGroupId && handleGroupDismiss("backdrop", {
					clientX: e.clientX,
					clientY: e.clientY
				})) return;
				setOpen(false);
			}
		};
		document.addEventListener("keydown", onKeyDown);
		document.addEventListener("mousedown", onPointerDown);
		return () => {
			document.removeEventListener("keydown", onKeyDown);
			document.removeEventListener("mousedown", onPointerDown);
			if (previousFocusRef.current?.isConnected) previousFocusRef.current.focus();
			previousFocusRef.current = null;
		};
	}, [
		effectiveOpen,
		handleGroupDismiss,
		isAbsolute,
		resolvedDismissible,
		resolvedGroupId,
		setOpen
	]);
	React$1.useEffect(() => {
		if (!effectiveOpen || !isOverlay) return;
		const autoTarget = dialogRef.current?.querySelector("[autofocus]");
		if (autoTarget) autoTarget.focus();
	}, [
		dialogRef,
		effectiveOpen,
		isOverlay
	]);
	const handleMinifiedChange = React$1.useCallback((nextMinified) => {
		if (controlledMinified === void 0) setUncontrolledMinified(nextMinified);
		onMinifiedChange?.(nextMinified);
	}, [controlledMinified, onMinifiedChange]);
	const { isResizing, isSnapping, startResize, stepResize, minBound, maxBound } = useResizableSize({
		enabled: resizable,
		edge: position,
		size: customSizePx,
		onSizeChange: setCustomSizePx,
		minSize,
		maxSize,
		behavior,
		minifiedSize,
		isMinified,
		isCollapsed: !effectiveOpen,
		onMinifiedChange: handleMinifiedChange,
		onCollapsedChange: (collapsed) => setOpen(!collapsed),
		desktopOnly: isHorizontal
	});
	const hasCompoundSlots = hasSheetLayoutSlots(children);
	const hasCustomHandle = hasSheetHandleChild(children) || hasSheetHandleChild(title);
	const isCustomEdgeNode = resizeHandle !== void 0 && resizeHandle !== null && resizeHandle !== false && resizeHandle !== "auto" && resizeHandle !== "edge" && resizeHandle !== "both" && resizeHandle !== "none";
	const showEdgeResizeHandle = resizable && (isCustomEdgeNode ? true : resizeHandle === "none" || resizeHandle === false ? false : resizeHandle === "edge" || resizeHandle === "both" ? true : !hasCustomHandle);
	const resolvedSizeStyle = (() => {
		if (isMinified) return isHorizontal ? {
			width: `${minifiedSize}px`,
			...style
		} : {
			height: `${minifiedSize}px`,
			...style
		};
		if (resizable || typeof size === "number") return isHorizontal ? {
			width: `${customSizePx}px`,
			maxWidth: isOverlay ? "calc(100vw - 3rem)" : "100%",
			...style
		} : {
			height: `${customSizePx}px`,
			maxHeight: isOverlay ? "calc(100dvh - 3rem)" : "100dvh",
			...style
		};
		return style;
	})();
	const slideAnimClass = normalizedAnimation === "slide" ? `animate-vibe-slide-${position}` : normalizedAnimation ? `animate-vibe-${normalizedAnimation}` : "";
	const closeOverlay = React$1.useCallback(() => {
		if (isAbsolute) {
			setOpen(false);
			return;
		}
		requestClose();
	}, [
		isAbsolute,
		setOpen,
		requestClose
	]);
	const sheetContextValue = React$1.useMemo(() => ({
		requestClose: closeOverlay,
		minified: isMinified,
		resizable,
		isResizing,
		position,
		valueNow: isMinified ? minifiedSize : customSizePx,
		valueMin: minBound,
		valueMax: maxBound,
		onStartResize: startResize,
		onStepResize: stepResize
	}), [
		closeOverlay,
		customSizePx,
		isMinified,
		isResizing,
		maxBound,
		minBound,
		minifiedSize,
		position,
		resizable,
		startResize,
		stepResize
	]);
	const bodyTree = /* @__PURE__ */ jsxs(Fragment, { children: [
		/* @__PURE__ */ jsxs("div", {
			className: "vibe-sheet-body flex-1 flex flex-col w-full h-full min-w-0 max-h-full min-h-0 overflow-visible group-[.is-collapsed]/sheet:overflow-hidden",
			children: [
				title || description || resolvedShowClose ? title || description ? /* @__PURE__ */ jsxs("div", {
					className: "vibe-sheet-header flex items-center justify-between gap-4 px-4 py-3 border-b border-border group-[.vibe-sheet-variant-sidebar]/sheet:border-sidebar-border shrink-0",
					children: [/* @__PURE__ */ jsxs("div", {
						className: "space-y-0.5 min-w-0",
						children: [title ? /* @__PURE__ */ jsx("h3", {
							id: titleId,
							className: "text-base font-semibold text-foreground truncate",
							children: title
						}) : null, description ? /* @__PURE__ */ jsx("p", {
							id: descId,
							className: "text-xs text-muted-foreground",
							children: description
						}) : null]
					}), resolvedShowClose ? /* @__PURE__ */ jsx(Button, {
						type: "button",
						variant: "ghost",
						size: "icon-sm",
						onClick: closeOverlay,
						"aria-label": "Close panel",
						className: "vibe-sheet-close text-muted-foreground hover:text-foreground cursor-pointer rounded-lg shrink-0",
						children: /* @__PURE__ */ jsx("svg", {
							className: "size-4",
							viewBox: "0 0 24 24",
							fill: "none",
							stroke: "currentColor",
							strokeWidth: "1.5",
							strokeLinecap: "round",
							strokeLinejoin: "round",
							"aria-hidden": "true",
							children: /* @__PURE__ */ jsx("path", { d: "M19 5L5 19M19 19L5 5" })
						})
					}) : null]
				}) : /* @__PURE__ */ jsx("div", {
					className: "absolute top-3 inset-e-3 z-30 pointer-events-auto transition-opacity duration-200 group-[.is-collapsed]/sheet:hidden group-[.is-collapsed]/sheet:opacity-0 group-[.is-minified]/sheet:hidden",
					children: /* @__PURE__ */ jsx(Button, {
						type: "button",
						variant: "ghost",
						size: "icon-sm",
						onClick: closeOverlay,
						"aria-label": "Close panel",
						className: "vibe-sheet-close text-muted-foreground hover:text-foreground cursor-pointer rounded-lg shrink-0",
						children: /* @__PURE__ */ jsx("svg", {
							className: "size-4",
							viewBox: "0 0 24 24",
							fill: "none",
							stroke: "currentColor",
							strokeWidth: "1.5",
							strokeLinecap: "round",
							strokeLinejoin: "round",
							"aria-hidden": "true",
							children: /* @__PURE__ */ jsx("path", { d: "M19 5L5 19M19 19L5 5" })
						})
					})
				}) : null,
				children ? hasCompoundSlots ? children : /* @__PURE__ */ jsx(SheetContent, { children }) : null,
				footer ? /* @__PURE__ */ jsx(SheetFooter, { children: footer }) : null
			]
		}),
		showToggle && behavior !== "static" ? /* @__PURE__ */ jsx(Button, {
			type: "button",
			variant: "secondary",
			size: "icon-sm",
			onClick: () => {
				if (behavior === "minify") handleMinifiedChange(!isMinified);
				else setOpen(!effectiveOpen);
			},
			"aria-label": "Toggle panel",
			"aria-expanded": effectiveOpen && !isMinified,
			className: cn("vibe-sheet-toggle absolute rounded-full w-6 h-6 flex items-center justify-center text-muted-foreground hover:text-foreground shadow-sm z-30 transition-colors p-0", position === "left" ? "-right-3 top-4" : position === "right" ? "-left-3 top-4" : position === "top" ? "-bottom-3 left-1/2 -translate-x-1/2" : "-top-3 left-1/2 -translate-x-1/2"),
			children: /* @__PURE__ */ jsx("svg", {
				className: cn("size-4 transition-transform duration-300", (position === "left" && !(effectiveOpen && !isMinified) || position === "right" && effectiveOpen && !isMinified) && "rotate-180", (position === "top" && effectiveOpen && !isMinified || position === "bottom" && !(effectiveOpen && !isMinified)) && "rotate-90", (position === "bottom" && effectiveOpen && !isMinified || position === "top" && !(effectiveOpen && !isMinified)) && "-rotate-90"),
				viewBox: "0 0 24 24",
				fill: "none",
				stroke: "currentColor",
				strokeWidth: "1.5",
				strokeLinecap: "round",
				strokeLinejoin: "round",
				"aria-hidden": "true",
				children: /* @__PURE__ */ jsx("path", { d: "M15 19l-7-7 7-7" })
			})
		}) : null,
		showEdgeResizeHandle ? /* @__PURE__ */ jsx(SheetResizeHandle, {
			edge: position,
			isResizing,
			valueNow: isMinified ? minifiedSize : customSizePx,
			valueMin: minBound,
			valueMax: maxBound,
			onStartResize: startResize,
			onStepResize: stepResize,
			children: isCustomEdgeNode ? resizeHandle : void 0
		}) : null
	] });
	const assignForwardedRef = (node) => {
		if (typeof forwardedRef === "function") forwardedRef(node);
		else if (forwardedRef) forwardedRef.current = node;
	};
	const { "aria-labelledby": callerAriaLabelledBy, "aria-describedby": callerAriaDescribedBy, ...restProps } = props;
	const ariaLabelledBy = callerAriaLabelledBy ?? (props["aria-label"] ? void 0 : title ? titleId : void 0);
	const ariaDescribedBy = callerAriaDescribedBy ?? (description ? descId : void 0);
	if (!isOverlay) {
		if (!effectiveOpen) return null;
		return /* @__PURE__ */ jsx(SheetContext.Provider, {
			value: sheetContextValue,
			children: /* @__PURE__ */ jsx("aside", {
				ref: assignForwardedRef,
				id: sheetId,
				"aria-labelledby": ariaLabelledBy,
				"aria-describedby": ariaDescribedBy,
				style: resolvedSizeStyle,
				className: cn("vibe-sheet group/sheet relative flex flex-col shrink-0", resizable ? "overflow-visible" : "overflow-hidden", `vibe-sheet-${layout}`, `vibe-sheet-${position}`, `vibe-sheet-variant-${variant}`, variant === "sidebar" && "vibe-sheet-sidebar", dimensionLimitClasses, isMinified ? "is-minified" : "is-expanded", SHEET_VARIANT_CLASSES[variant], layout === "sticky" && (isHorizontal ? "sticky top-0 h-dvh" : "sticky left-0 w-full"), position === "left" ? "border-r" : position === "right" ? "border-l order-last" : position === "top" ? "border-b w-full" : "border-t w-full order-last", !resizable && !isMinified && typeof size !== "number" && (isHorizontal ? HORIZONTAL_SIZES[size] ?? HORIZONTAL_SIZES.md : VERTICAL_SIZES[size] ?? VERTICAL_SIZES.md), (!isResizing || isSnapping) && "transition-[width,height] duration-200 ease-out motion-reduce:transition-none", className),
				children: bodyTree
			})
		});
	}
	if (isAbsolute) {
		if (!effectiveOpen && !absMounted) return null;
		const absPositionClasses = position === "left" ? "left-0 top-0 bottom-0 h-full border-r" : position === "top" ? "top-0 left-0 right-0 w-full border-b" : position === "bottom" ? "bottom-0 left-0 right-0 w-full border-t" : "right-0 top-0 bottom-0 h-full border-l";
		return /* @__PURE__ */ jsx(SheetContext.Provider, {
			value: sheetContextValue,
			children: /* @__PURE__ */ jsx("div", {
				ref: (node) => {
					absRef.current = node;
					assignForwardedRef(node);
				},
				id: sheetId,
				role: "dialog",
				"aria-modal": "false",
				"aria-labelledby": ariaLabelledBy,
				"aria-describedby": ariaDescribedBy,
				style: resolvedSizeStyle,
				className: cn("vibe-sheet vibe-sheet-absolute group/sheet absolute z-60 flex flex-col shrink-0 shadow-2xl", resizable ? "overflow-visible" : "overflow-hidden", `vibe-sheet-${position}`, `vibe-sheet-variant-${variant}`, variant === "sidebar" && "vibe-sheet-sidebar", dimensionLimitClasses, effectiveOpen ? "is-expanded" : "is-closing pointer-events-none", SHEET_VARIANT_CLASSES[variant], absPositionClasses, !resizable && typeof size !== "number" && (isHorizontal ? HORIZONTAL_SIZES[size] ?? HORIZONTAL_SIZES.md : VERTICAL_SIZES[size] ?? VERTICAL_SIZES.md), isManagedMotion && "vibe-motion-managed", useCssEntryFallback && effectiveOpen && slideAnimClass, className),
				children: bodyTree
			})
		});
	}
	const dialogAttrs = { closedby: resolvedDismissible ? "any" : "none" };
	return /* @__PURE__ */ jsx(SheetContext.Provider, {
		value: sheetContextValue,
		children: /* @__PURE__ */ jsx("div", {
			className: "vibe-sheet-root contents",
			children: /* @__PURE__ */ jsx("dialog", {
				ref: (node) => {
					dialogRef.current = node;
					assignForwardedRef(node);
				},
				id: sheetId,
				"aria-labelledby": ariaLabelledBy,
				"aria-describedby": ariaDescribedBy,
				style: resolvedSizeStyle,
				...dialogAttrs,
				...dialogEventProps,
				className: cn("vibe-sheet vibe-sheet-fixed group/sheet m-0 fixed open:flex flex-col shadow-2xl", backdrop ? "backdrop:bg-black/50 backdrop:backdrop-blur-xs" : "backdrop:bg-transparent backdrop:backdrop-blur-none", resizable ? "overflow-visible" : "overflow-hidden", `vibe-sheet-${position}`, `vibe-sheet-variant-${variant}`, variant === "sidebar" && "vibe-sheet-sidebar", dimensionLimitClasses, effectiveOpen ? "is-expanded" : "is-collapsed", SHEET_VARIANT_CLASSES[variant], SHEET_POSITION_CLASSES[position], !resizable && typeof size !== "number" && (isHorizontal ? HORIZONTAL_SIZES[size] ?? HORIZONTAL_SIZES.md : VERTICAL_SIZES[size] ?? VERTICAL_SIZES.md), isManagedMotion && "vibe-motion-managed", useCssEntryFallback && effectiveOpen && (normalizedAnimation === "pulse" || !entranceSettled) && slideAnimClass, popping && "animate-vibe-dismiss-pop", backdropClassName, className),
				...restProps,
				children: bodyTree
			})
		})
	});
});
Sheet.displayName = "Sheet";
var SheetHeader = React$1.forwardRef(function SheetHeader({ className, ...props }, ref) {
	return /* @__PURE__ */ jsx("div", {
		ref,
		className: cn("vibe-sheet-header flex items-center justify-between gap-4 px-4 py-3 border-b border-border group-[.vibe-sheet-variant-sidebar]/sheet:border-sidebar-border shrink-0", className),
		...props
	});
});
SheetHeader.displayName = "SheetHeader";
var SheetTitle = React$1.forwardRef(function SheetTitle({ className, ...props }, ref) {
	return /* @__PURE__ */ jsx("h3", {
		ref,
		className: cn("text-base font-semibold text-foreground truncate", className),
		...props
	});
});
SheetTitle.displayName = "SheetTitle";
var SheetDescription = React$1.forwardRef(function SheetDescription({ className, ...props }, ref) {
	return /* @__PURE__ */ jsx("p", {
		ref,
		className: cn("text-xs text-muted-foreground", className),
		...props
	});
});
SheetDescription.displayName = "SheetDescription";
var SheetContent = React$1.forwardRef(function SheetContent({ className, ...props }, ref) {
	return /* @__PURE__ */ jsx("div", {
		ref,
		className: cn("vibe-sheet-content flex-1 overflow-y-auto min-h-0 p-4 text-sm scrollbar", className),
		...props
	});
});
SheetContent.displayName = "SheetContent";
var SheetFooter = React$1.forwardRef(function SheetFooter({ className, ...props }, ref) {
	return /* @__PURE__ */ jsx("div", {
		ref,
		className: cn("vibe-sheet-footer px-4 py-3 border-t border-border group-[.vibe-sheet-variant-sidebar]/sheet:border-sidebar-border flex flex-col-reverse sm:flex-row sm:justify-end gap-2 shrink-0 mt-auto", className),
		...props
	});
});
SheetFooter.displayName = "SheetFooter";
/** Custom in-sheet drag handle (default pill or custom SVG/children) bound to the parent Sheet resize controller. */
var SheetHandle = React$1.forwardRef(function SheetHandle({ children, label = "Resize panel", className, onMouseDown, onTouchStart, onKeyDown, ...props }, ref) {
	const ctx = React$1.useContext(SheetContext);
	const position = ctx?.position ?? "right";
	const isHorizontal = position === "left" || position === "right";
	const isResizing = ctx?.isResizing ?? false;
	return /* @__PURE__ */ jsx("div", {
		ref,
		role: "separator",
		tabIndex: 0,
		"aria-label": label,
		"aria-orientation": isHorizontal ? "vertical" : "horizontal",
		"aria-valuenow": Math.round(ctx?.valueNow ?? 0),
		"aria-valuemin": Math.round(ctx?.valueMin ?? 0),
		"aria-valuemax": Math.round(ctx?.valueMax ?? 0),
		onMouseDown: (event) => {
			onMouseDown?.(event);
			if (!event.defaultPrevented) ctx?.onStartResize?.(event);
		},
		onTouchStart: (event) => {
			onTouchStart?.(event);
			if (!event.defaultPrevented) ctx?.onStartResize?.(event);
		},
		onKeyDown: (event) => {
			onKeyDown?.(event);
			if (!event.defaultPrevented) ctx?.onStepResize?.(event);
		},
		className: cn("vibe-sheet-custom-handle group/handle inline-flex w-fit shrink-0 self-center items-center justify-center p-1.5 touch-none select-none [-webkit-user-select:none] rounded-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring", isHorizontal ? "cursor-col-resize" : "cursor-row-resize", className),
		...props,
		children: children ?? /* @__PURE__ */ jsx("span", {
			"aria-hidden": "true",
			className: cn("block rounded-full transition-colors bg-muted-foreground/30 group-hover/handle:bg-muted-foreground/60", isHorizontal ? "w-1.5 h-10" : "h-1.5 w-12", isResizing && "bg-primary!")
		})
	});
});
SheetHandle.displayName = "SheetHandle";
var SheetClose = React$1.forwardRef(function SheetClose({ children, onClick, className, ...props }, ref) {
	const ctx = React$1.useContext(SheetContext);
	return /* @__PURE__ */ jsx(Button, {
		ref,
		type: "button",
		variant: "secondary",
		onClick: (e) => {
			onClick?.(e);
			if (!e.defaultPrevented) ctx?.requestClose();
		},
		className,
		...props,
		children: children ?? "Close"
	});
});
SheetClose.displayName = "SheetClose";
//#endregion
export { Sheet, SheetClose, SheetContent, SheetDescription, SheetFooter, SheetGroup, SheetHandle, SheetHeader, SheetResizeHandle, SheetTitle, closeAllSheets, closeSheet, closeSheetGroup, closeTopSheet, getSheetGroupCount, getSheetGroupStack, getSheetGroupTop, openSheet, toggleSheet };
