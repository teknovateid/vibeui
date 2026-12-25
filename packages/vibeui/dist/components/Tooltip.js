'use client';
import { cn } from "../lib/cn.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Tooltip.tsx
var VIEWPORT_PADDING = 8;
var ARROW_EDGE_PADDING = 10;
var DEFAULT_CLOSE_DELAY = 100;
var supportsHintCache;
function supportsNativePopover() {
	return typeof HTMLElement !== "undefined" && Object.hasOwn(HTMLElement.prototype, "popover");
}
function supportsHintPopover() {
	if (supportsHintCache !== void 0) return supportsHintCache;
	if (!supportsNativePopover() || typeof document === "undefined") {
		supportsHintCache = false;
		return false;
	}
	const probe = document.createElement("div");
	probe.popover = "hint";
	supportsHintCache = probe.popover === "hint";
	return supportsHintCache;
}
function clamp(value, min, max) {
	return Math.max(min, Math.min(value, Math.max(min, max)));
}
function normalizeText(value) {
	return String(value ?? "").replace(/\s+/g, " ").trim();
}
function Tooltip({ id, content, position = "top", variant = "default", delay = 180, offset = 6, arrow = true, toggletip = false, disabled = false, open: controlledOpen, defaultOpen = false, onOpenChange, className, panelClassName, children }) {
	const reactId = React$1.useId();
	const tooltipId = id ?? `vibe-tooltip-${reactId.replace(/:/g, "")}`;
	const triggerRef = React$1.useRef(null);
	const panelRef = React$1.useRef(null);
	const openTimerRef = React$1.useRef(null);
	const closeTimerRef = React$1.useRef(null);
	const [uncontrolledOpen, setUncontrolledOpen] = React$1.useState(defaultOpen);
	const [resolvedPlacement, setResolvedPlacement] = React$1.useState(position);
	const isControlled = controlledOpen !== void 0;
	const isOpen = !disabled && (isControlled ? controlledOpen : uncontrolledOpen);
	const clearTimers = React$1.useCallback(() => {
		if (openTimerRef.current) {
			clearTimeout(openTimerRef.current);
			openTimerRef.current = null;
		}
		if (closeTimerRef.current) {
			clearTimeout(closeTimerRef.current);
			closeTimerRef.current = null;
		}
	}, []);
	const setOpenState = React$1.useCallback((next) => {
		clearTimers();
		if (!isControlled) setUncontrolledOpen(next);
		onOpenChange?.(next);
	}, [
		clearTimers,
		isControlled,
		onOpenChange
	]);
	const positionPanel = React$1.useCallback(() => {
		if (typeof window === "undefined") return;
		const triggerEl = triggerRef.current;
		const panelEl = panelRef.current;
		if (!triggerEl || !panelEl) return;
		const tr = triggerEl.getBoundingClientRect();
		const vw = window.innerWidth || 1024;
		const vh = window.innerHeight || 768;
		panelEl.style.position = "fixed";
		panelEl.style.inset = "auto";
		panelEl.style.margin = "0";
		panelEl.style.maxWidth = `calc(100vw - ${VIEWPORT_PADDING * 2}px)`;
		const pr = panelEl.getBoundingClientRect();
		const space = {
			top: tr.top - VIEWPORT_PADDING,
			bottom: vh - tr.bottom - VIEWPORT_PADDING,
			left: tr.left - VIEWPORT_PADDING,
			right: vw - tr.right - VIEWPORT_PADDING
		};
		let side = position;
		if (side === "top" && space.top < pr.height + offset && space.bottom > space.top) side = "bottom";
		else if (side === "bottom" && space.bottom < pr.height + offset && space.top > space.bottom) side = "top";
		else if (side === "left" && space.left < pr.width + offset && space.right > space.left) side = "right";
		else if (side === "right" && space.right < pr.width + offset && space.left > space.right) side = "left";
		let top = 0;
		let left = 0;
		if (side === "top" || side === "bottom") {
			top = clamp(side === "top" ? tr.top - offset - pr.height : tr.bottom + offset, VIEWPORT_PADDING, vh - pr.height - VIEWPORT_PADDING);
			left = clamp(tr.left + (tr.width - pr.width) / 2, VIEWPORT_PADDING, vw - pr.width - VIEWPORT_PADDING);
		} else {
			left = clamp(side === "left" ? tr.left - offset - pr.width : tr.right + offset, VIEWPORT_PADDING, vw - pr.width - VIEWPORT_PADDING);
			top = clamp(tr.top + (tr.height - pr.height) / 2, VIEWPORT_PADDING, vh - pr.height - VIEWPORT_PADDING);
		}
		panelEl.style.top = `${Math.round(top)}px`;
		panelEl.style.left = `${Math.round(left)}px`;
		panelEl.dataset.placement = side;
		setResolvedPlacement(side);
		if (arrow) {
			const arrowX = clamp(tr.left + tr.width / 2 - left, ARROW_EDGE_PADDING, pr.width - ARROW_EDGE_PADDING);
			const arrowY = clamp(tr.top + tr.height / 2 - top, ARROW_EDGE_PADDING, pr.height - ARROW_EDGE_PADDING);
			panelEl.style.setProperty("--vibe-tooltip-arrow-x", `${Math.round(arrowX)}px`);
			panelEl.style.setProperty("--vibe-tooltip-arrow-y", `${Math.round(arrowY)}px`);
		}
	}, [
		arrow,
		offset,
		position
	]);
	React$1.useLayoutEffect(() => {
		const panelEl = panelRef.current;
		if (!panelEl) return;
		if (isOpen) {
			const targetPopoverType = toggletip && !supportsHintPopover() ? "auto" : supportsHintPopover() ? "hint" : "manual";
			if (supportsNativePopover()) panelEl.setAttribute("popover", targetPopoverType);
			panelEl.hidden = false;
			if (supportsNativePopover() && typeof panelEl.showPopover === "function") try {
				if (!panelEl.matches(":popover-open")) panelEl.showPopover();
			} catch {}
			positionPanel();
			panelEl.setAttribute("data-open", "true");
			window.addEventListener("scroll", positionPanel, {
				capture: true,
				passive: true
			});
			const onResize = () => setOpenState(false);
			window.addEventListener("resize", onResize, { passive: true });
			return () => {
				window.removeEventListener("scroll", positionPanel, { capture: true });
				window.removeEventListener("resize", onResize);
			};
		}
		panelEl.removeAttribute("data-open");
		if (supportsNativePopover() && typeof panelEl.hidePopover === "function") try {
			if (panelEl.matches(":popover-open")) panelEl.hidePopover();
		} catch {}
		panelEl.hidden = true;
	}, [
		isOpen,
		positionPanel,
		setOpenState,
		toggletip
	]);
	React$1.useEffect(() => {
		if (!isOpen || typeof document === "undefined") return;
		const onKeyDown = (event) => {
			if (event.key === "Escape" && !event.defaultPrevented) setOpenState(false);
		};
		const onPointerDown = (event) => {
			if (!toggletip) return;
			const target = event.target;
			if (target && (triggerRef.current?.contains(target) || panelRef.current?.contains(target))) return;
			setOpenState(false);
		};
		document.addEventListener("keydown", onKeyDown);
		document.addEventListener("mousedown", onPointerDown);
		return () => {
			document.removeEventListener("keydown", onKeyDown);
			document.removeEventListener("mousedown", onPointerDown);
		};
	}, [
		isOpen,
		setOpenState,
		toggletip
	]);
	React$1.useEffect(() => () => clearTimers(), [clearTimers]);
	if (disabled) return /* @__PURE__ */ jsx(Fragment, { children });
	const scheduleOpen = () => {
		if (closeTimerRef.current) {
			clearTimeout(closeTimerRef.current);
			closeTimerRef.current = null;
		}
		if (isOpen) return;
		if (delay <= 0) {
			setOpenState(true);
			return;
		}
		openTimerRef.current = setTimeout(() => setOpenState(true), delay);
	};
	const scheduleClose = (ms = DEFAULT_CLOSE_DELAY) => {
		if (openTimerRef.current) {
			clearTimeout(openTimerRef.current);
			openTimerRef.current = null;
		}
		closeTimerRef.current = setTimeout(() => setOpenState(false), ms);
	};
	const childEl = React$1.isValidElement(children) ? children : null;
	const childName = childEl ? normalizeText(childEl.props["aria-label"] ?? (typeof childEl.props.children === "string" ? childEl.props.children : "")) : "";
	const plainContent = typeof content === "string" || typeof content === "number" ? normalizeText(content) : "";
	const shouldDescribe = !toggletip && !(plainContent && childName && plainContent === childName) && !(childEl && childEl.props["aria-describedby"]);
	const triggerNode = childEl ? React$1.cloneElement(childEl, toggletip ? {
		"aria-expanded": isOpen,
		"aria-controls": tooltipId,
		onClick: (event) => {
			childEl.props.onClick?.(event);
			setOpenState(!isOpen);
		}
	} : shouldDescribe ? { "aria-describedby": isOpen ? tooltipId : void 0 } : {}) : children;
	return /* @__PURE__ */ jsxs("span", {
		ref: triggerRef,
		className: cn("vibe-tooltip-wrap inline-flex items-center", className),
		onPointerEnter: (e) => {
			if (e.pointerType !== "touch") scheduleOpen();
		},
		onPointerLeave: () => {
			if (!toggletip) scheduleClose(DEFAULT_CLOSE_DELAY);
		},
		onFocus: scheduleOpen,
		onBlur: (e) => {
			const next = e.relatedTarget;
			if (next && (triggerRef.current?.contains(next) || panelRef.current?.contains(next))) return;
			scheduleClose(60);
		},
		children: [triggerNode, /* @__PURE__ */ jsx("div", {
			ref: panelRef,
			id: tooltipId,
			role: "tooltip",
			hidden: !isOpen,
			"data-variant": variant,
			"data-placement": resolvedPlacement,
			onPointerEnter: () => {
				if (closeTimerRef.current) {
					clearTimeout(closeTimerRef.current);
					closeTimerRef.current = null;
				}
			},
			onPointerLeave: () => {
				if (!toggletip) scheduleClose(DEFAULT_CLOSE_DELAY);
			},
			className: cn("vibe-tooltip-panel fixed", panelClassName),
			children: /* @__PURE__ */ jsxs("div", {
				className: "vibe-tooltip-surface",
				children: [content, arrow && /* @__PURE__ */ jsx("span", {
					className: "vibe-tooltip-arrow",
					"aria-hidden": "true"
				})]
			})
		})]
	});
}
//#endregion
export { Tooltip };
