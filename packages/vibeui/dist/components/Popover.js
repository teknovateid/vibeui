'use client';
import { cn } from "../lib/cn.js";
import { Button } from "./Button.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Popover.tsx
var VIEWPORT_PADDING = 8;
var ARROW_EDGE_PADDING = 14;
var HOVER_OPEN_DELAY = 120;
var HOVER_CLOSE_DELAY = 180;
var SYNTHETIC_CLICK_GUARD = 150;
var OPEN_POPOVER_EVENT = "vibe:popover:open";
var CLOSE_POPOVER_EVENT = "vibe:popover:close";
var TOGGLE_POPOVER_EVENT = "vibe:popover:toggle";
var activePopover = null;
function clamp(value, min, max) {
	return Math.max(min, Math.min(value, Math.max(min, max)));
}
function parsePlacement(position) {
	if (position === "top" || position === "top-start" || position === "top-end") return {
		side: "top",
		align: position.includes("start") ? "start" : position.includes("end") ? "end" : "center"
	};
	if (position === "left") return {
		side: "left",
		align: "center"
	};
	if (position === "right") return {
		side: "right",
		align: "center"
	};
	return {
		side: "bottom",
		align: position.includes("start") ? "start" : position.includes("end") ? "end" : "center"
	};
}
function extractTargetId(detail) {
	if (typeof detail === "string") return detail;
	if (Array.isArray(detail)) return typeof detail[0] === "string" ? detail[0] : void 0;
	if (detail && typeof detail === "object") {
		const obj = detail;
		if (typeof obj.id === "string") return obj.id;
		const first = Object.values(obj)[0];
		return typeof first === "string" ? first : void 0;
	}
}
function openPopover(id) {
	if (typeof window === "undefined") return;
	window.dispatchEvent(new CustomEvent(OPEN_POPOVER_EVENT, { detail: id }));
}
function closePopover(id = "*") {
	if (typeof window === "undefined") return;
	window.dispatchEvent(new CustomEvent(CLOSE_POPOVER_EVENT, { detail: id }));
}
function togglePopover(id) {
	if (typeof window === "undefined") return;
	window.dispatchEvent(new CustomEvent(TOGGLE_POPOVER_EVENT, { detail: id }));
}
function closeAllPopovers() {
	closePopover("*");
}
var PopoverContext = React$1.createContext(null);
function usePopoverClose() {
	const ctx = React$1.useContext(PopoverContext);
	return React$1.useCallback(() => ctx?.close(false), [ctx]);
}
function hasPopoverLayoutSlots(children, depth = 0) {
	if (depth > 2) return false;
	return React$1.Children.toArray(children).some((child) => {
		if (!React$1.isValidElement(child)) return false;
		if (child.type === PopoverHeader || child.type === PopoverContent || child.type === PopoverFooter) return true;
		if ((child.type === React$1.Fragment || child.type === "form") && child.props?.children) return hasPopoverLayoutSlots(child.props.children, depth + 1);
		return false;
	});
}
function supportsNativePopover() {
	return typeof HTMLElement !== "undefined" && Object.hasOwn(HTMLElement.prototype, "popover");
}
var Popover = React$1.forwardRef(function Popover({ id, title, description, trigger, footer, position = "bottom", width = "w-72", on = "click", hover = false, offset = 8, arrow = false, closeButton = false, closeOutside = true, closeOnEscape = true, bare = false, open: controlledOpen, defaultOpen = false, onOpenChange, className, panelClassName, children }, forwardedRef) {
	const reactId = React$1.useId();
	const popoverId = id ?? `vibe-popover-${reactId.replace(/:/g, "")}`;
	const panelId = `${popoverId}-panel`;
	const titleId = `${popoverId}-title`;
	const mode = hover || on === "hover" ? "hover" : "click";
	const widthClass = width.startsWith("w-") || width.startsWith("max-w-") ? width : `w-${width}`;
	const hasCompoundSlots = !bare && hasPopoverLayoutSlots(children);
	const hasPropHeader = !bare && (Boolean(title) || Boolean(description) || closeButton && !hasCompoundSlots);
	const showFloatingClose = !bare && closeButton && hasCompoundSlots && !hasPropHeader;
	const hasFooter = !bare && Boolean(footer);
	const rootRef = React$1.useRef(null);
	const triggerRef = React$1.useRef(null);
	const panelRef = React$1.useRef(null);
	const bodyRef = React$1.useRef(null);
	const lastTriggerTimeRef = React$1.useRef(0);
	const hoverOpenTimerRef = React$1.useRef(null);
	const hoverCloseTimerRef = React$1.useRef(null);
	const usingNativePopoverRef = React$1.useRef(false);
	const [uncontrolledOpen, setUncontrolledOpen] = React$1.useState(defaultOpen);
	const [bodyScrollable, setBodyScrollable] = React$1.useState(false);
	const [resolvedPlacement, setResolvedPlacement] = React$1.useState(parsePlacement(position).side);
	const isControlled = controlledOpen !== void 0;
	const isOpen = isControlled ? controlledOpen : uncontrolledOpen;
	const isOpenRef = React$1.useRef(isOpen);
	isOpenRef.current = isOpen;
	const assignRootRef = React$1.useCallback((node) => {
		rootRef.current = node;
		if (typeof forwardedRef === "function") forwardedRef(node);
		else if (forwardedRef) forwardedRef.current = node;
	}, [forwardedRef]);
	const clearHoverTimers = React$1.useCallback(() => {
		if (hoverOpenTimerRef.current) {
			clearTimeout(hoverOpenTimerRef.current);
			hoverOpenTimerRef.current = null;
		}
		if (hoverCloseTimerRef.current) {
			clearTimeout(hoverCloseTimerRef.current);
			hoverCloseTimerRef.current = null;
		}
	}, []);
	const setOpenState = React$1.useCallback((next, restoreFocus = false) => {
		clearHoverTimers();
		if (!isControlled) setUncontrolledOpen(next);
		onOpenChange?.(next);
		if (!next && restoreFocus) requestAnimationFrame(() => {
			const host = triggerRef.current;
			(host?.querySelector("button:not([disabled]), a[href], [tabindex]:not([tabindex=\"-1\"])") ?? host)?.focus();
		});
	}, [
		clearHoverTimers,
		isControlled,
		onOpenChange
	]);
	const close = React$1.useCallback((restoreFocus = false) => setOpenState(false, restoreFocus), [setOpenState]);
	const show = React$1.useCallback(() => {
		lastTriggerTimeRef.current = Date.now();
		if (activePopover && activePopover.id !== popoverId) {
			if (!Boolean(activePopover.root && rootRef.current && activePopover.root.contains(rootRef.current) || activePopover.panel && rootRef.current && activePopover.panel.contains(rootRef.current))) activePopover.close();
		}
		setOpenState(true);
	}, [popoverId, setOpenState]);
	const toggle = React$1.useCallback(() => {
		if (isOpenRef.current) close(false);
		else show();
	}, [close, show]);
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
		const { side: preferredSide, align } = parsePlacement(position);
		const space = {
			top: tr.top - VIEWPORT_PADDING,
			bottom: vh - tr.bottom - VIEWPORT_PADDING,
			left: tr.left - VIEWPORT_PADDING,
			right: vw - tr.right - VIEWPORT_PADDING
		};
		let side = preferredSide;
		if (side === "bottom" && space.bottom < pr.height + offset && space.top > space.bottom) side = "top";
		else if (side === "top" && space.top < pr.height + offset && space.bottom > space.top) side = "bottom";
		else if (side === "right" && space.right < pr.width + offset && space.left > space.right) side = "left";
		else if (side === "left" && space.left < pr.width + offset && space.right > space.left) side = "right";
		let top = 0;
		let left = 0;
		if (side === "top" || side === "bottom") {
			top = clamp(side === "top" ? tr.top - offset - pr.height : tr.bottom + offset, VIEWPORT_PADDING, vh - pr.height - VIEWPORT_PADDING);
			if (align === "start") left = tr.left;
			else if (align === "end") left = tr.right - pr.width;
			else left = tr.left + (tr.width - pr.width) / 2;
			left = clamp(left, VIEWPORT_PADDING, vw - pr.width - VIEWPORT_PADDING);
		} else {
			left = clamp(side === "left" ? tr.left - offset - pr.width : tr.right + offset, VIEWPORT_PADDING, vw - pr.width - VIEWPORT_PADDING);
			top = clamp(tr.top + (tr.height - pr.height) / 2, VIEWPORT_PADDING, vh - pr.height - VIEWPORT_PADDING);
		}
		panelEl.style.top = `${Math.round(top)}px`;
		panelEl.style.left = `${Math.round(left)}px`;
		panelEl.dataset.placement = side;
		setResolvedPlacement(side);
		const bodyEl = bodyRef.current ?? panelEl.querySelector(".vibe-popover-content");
		if (bodyEl) setBodyScrollable(bodyEl.scrollHeight > Math.round(vh * .75) + 1);
		if (arrow) {
			const arrowX = clamp(tr.left + tr.width / 2 - left, ARROW_EDGE_PADDING, pr.width - ARROW_EDGE_PADDING);
			const arrowY = clamp(tr.top + tr.height / 2 - top, ARROW_EDGE_PADDING, pr.height - ARROW_EDGE_PADDING);
			panelEl.style.setProperty("--vibe-popover-arrow-x", `${Math.round(arrowX)}px`);
			panelEl.style.setProperty("--vibe-popover-arrow-y", `${Math.round(arrowY)}px`);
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
			panelEl.hidden = false;
			if (supportsNativePopover() && typeof panelEl.showPopover === "function") {
				if (panelEl.getAttribute("popover") !== "manual") panelEl.setAttribute("popover", "manual");
				try {
					if (!panelEl.matches(":popover-open")) panelEl.showPopover();
					usingNativePopoverRef.current = true;
				} catch {
					usingNativePopoverRef.current = false;
				}
			}
			positionPanel();
			if (!panelEl.hasAttribute("aria-labelledby") && !panelEl.hasAttribute("aria-label")) {
				const headerEl = panelEl.querySelector(".vibe-popover-header");
				if (headerEl) {
					if (!headerEl.id) headerEl.id = titleId;
					panelEl.setAttribute("aria-labelledby", headerEl.id);
				}
			}
			if (!panelEl.hasAttribute("aria-describedby")) {
				const contentEl = panelEl.querySelector(".vibe-popover-content[id]");
				if (contentEl) panelEl.setAttribute("aria-describedby", contentEl.id);
			}
			panelEl.setAttribute("data-open", "true");
			activePopover = {
				id: popoverId,
				root: rootRef.current,
				panel: panelEl,
				close: () => close(false)
			};
			window.addEventListener("resize", positionPanel, { passive: true });
			window.addEventListener("scroll", positionPanel, {
				capture: true,
				passive: true
			});
			return () => {
				window.removeEventListener("resize", positionPanel);
				window.removeEventListener("scroll", positionPanel, { capture: true });
			};
		}
		panelEl.querySelectorAll?.("[popover]:popover-open").forEach((child) => {
			try {
				child.hidePopover?.();
			} catch {}
		});
		panelEl.removeAttribute("data-open");
		if (usingNativePopoverRef.current && typeof panelEl.hidePopover === "function") try {
			if (panelEl.matches(":popover-open")) panelEl.hidePopover();
		} catch {}
		panelEl.hidden = true;
		if (activePopover?.id === popoverId) activePopover = null;
	}, [
		close,
		isOpen,
		popoverId,
		positionPanel,
		titleId
	]);
	React$1.useEffect(() => {
		if (!isOpen || typeof document === "undefined") return;
		const onPointerDown = (event) => {
			if (!closeOutside) return;
			if (Date.now() - lastTriggerTimeRef.current < SYNTHETIC_CLICK_GUARD) return;
			const target = event.target;
			if (!target) return;
			if (rootRef.current?.contains(target) || panelRef.current?.contains(target)) return;
			if (target.closest?.(".flatpickr-calendar, .vibe-select-dropdown[popover], .vibe-date-time-panel[popover]")) return;
			close(false);
		};
		const onKeyDown = (event) => {
			if (event.key === "Escape" && closeOnEscape && !event.defaultPrevented) {
				event.preventDefault();
				close(true);
			}
		};
		document.addEventListener("mousedown", onPointerDown);
		window.addEventListener("keydown", onKeyDown);
		return () => {
			document.removeEventListener("mousedown", onPointerDown);
			window.removeEventListener("keydown", onKeyDown);
		};
	}, [
		close,
		closeOnEscape,
		closeOutside,
		isOpen
	]);
	React$1.useEffect(() => {
		if (typeof window === "undefined") return;
		const onOpen = (e) => {
			if (extractTargetId(e.detail) === popoverId) show();
		};
		const onClose = (e) => {
			const target = extractTargetId(e.detail);
			if (!target || target === "*" || target === popoverId) close(false);
		};
		const onToggle = (e) => {
			if (extractTargetId(e.detail) === popoverId) toggle();
		};
		window.addEventListener(OPEN_POPOVER_EVENT, onOpen);
		window.addEventListener(CLOSE_POPOVER_EVENT, onClose);
		window.addEventListener(TOGGLE_POPOVER_EVENT, onToggle);
		return () => {
			window.removeEventListener(OPEN_POPOVER_EVENT, onOpen);
			window.removeEventListener(CLOSE_POPOVER_EVENT, onClose);
			window.removeEventListener(TOGGLE_POPOVER_EVENT, onToggle);
		};
	}, [
		close,
		popoverId,
		show,
		toggle
	]);
	React$1.useEffect(() => () => clearHoverTimers(), [clearHoverTimers]);
	const handleMouseEnter = () => {
		if (mode !== "hover") return;
		if (hoverCloseTimerRef.current) {
			clearTimeout(hoverCloseTimerRef.current);
			hoverCloseTimerRef.current = null;
		}
		if (isOpenRef.current) return;
		hoverOpenTimerRef.current = setTimeout(show, HOVER_OPEN_DELAY);
	};
	const handleMouseLeave = () => {
		if (mode !== "hover") return;
		if (hoverOpenTimerRef.current) {
			clearTimeout(hoverOpenTimerRef.current);
			hoverOpenTimerRef.current = null;
		}
		hoverCloseTimerRef.current = setTimeout(() => close(false), HOVER_CLOSE_DELAY);
	};
	const handleFocusIn = () => {
		if (mode !== "hover") return;
		if (hoverCloseTimerRef.current) {
			clearTimeout(hoverCloseTimerRef.current);
			hoverCloseTimerRef.current = null;
		}
		if (!isOpenRef.current) show();
	};
	const handleFocusOut = (event) => {
		if (mode !== "hover" || !isOpenRef.current) return;
		const next = event.relatedTarget;
		if (next && (rootRef.current?.contains(next) || panelRef.current?.contains(next))) return;
		hoverCloseTimerRef.current = setTimeout(() => close(false), HOVER_CLOSE_DELAY);
	};
	const renderedTrigger = React$1.isValidElement(trigger) ? React$1.cloneElement(trigger, mode === "click" ? {
		"aria-expanded": isOpen,
		"aria-controls": panelId
	} : { "aria-describedby": panelId }) : trigger;
	const contextValue = React$1.useMemo(() => ({
		close,
		bodyScrollable
	}), [bodyScrollable, close]);
	return /* @__PURE__ */ jsx(PopoverContext.Provider, {
		value: contextValue,
		children: /* @__PURE__ */ jsxs("div", {
			ref: assignRootRef,
			id: popoverId,
			className: cn("vibe-popover relative inline-block text-left", className),
			onMouseEnter: handleMouseEnter,
			onMouseLeave: handleMouseLeave,
			onFocus: handleFocusIn,
			onBlur: handleFocusOut,
			children: [/* @__PURE__ */ jsx("div", {
				ref: triggerRef,
				className: "vibe-popover-trigger inline-block cursor-pointer",
				onClick: (event) => {
					if (mode === "hover") {
						if (event.nativeEvent.pointerType === "touch") toggle();
						return;
					}
					toggle();
				},
				onKeyDown: (event) => {
					if (mode === "click" && event.target === triggerRef.current && (event.key === "Enter" || event.key === " ")) {
						event.preventDefault();
						toggle();
					}
				},
				...!React$1.isValidElement(trigger) ? mode === "click" ? {
					role: "button",
					tabIndex: 0,
					"aria-expanded": isOpen,
					"aria-controls": panelId
				} : {
					tabIndex: 0,
					"aria-describedby": panelId
				} : {},
				children: renderedTrigger
			}), /* @__PURE__ */ jsx("div", {
				ref: panelRef,
				id: panelId,
				hidden: !isOpen,
				"data-placement": resolvedPlacement,
				role: mode === "hover" ? "tooltip" : void 0,
				"aria-labelledby": title && !bare ? titleId : void 0,
				onMouseEnter: handleMouseEnter,
				onMouseLeave: handleMouseLeave,
				onBlur: handleFocusOut,
				className: cn("vibe-popover-panel fixed z-50", widthClass, panelClassName),
				children: /* @__PURE__ */ jsxs("div", {
					className: "vibe-popover-surface relative flex flex-col bg-popover border border-border text-popover-foreground shadow-xl",
					children: [
						showFloatingClose && /* @__PURE__ */ jsx("div", {
							className: "absolute top-2.5 inset-e-2.5 z-20",
							children: /* @__PURE__ */ jsx(Button, {
								type: "button",
								variant: "ghost",
								size: "icon-sm",
								onClick: () => close(false),
								"aria-label": "Close popover",
								className: "vibe-popover-close size-6 shrink-0 rounded-md text-muted-foreground hover:bg-muted hover:text-foreground",
								children: /* @__PURE__ */ jsxs("svg", {
									className: "size-3.5",
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "2",
									strokeLinecap: "round",
									strokeLinejoin: "round",
									"aria-hidden": "true",
									children: [/* @__PURE__ */ jsx("path", { d: "M18 6 6 18" }), /* @__PURE__ */ jsx("path", { d: "m6 6 12 12" })]
								})
							})
						}),
						hasPropHeader && /* @__PURE__ */ jsxs(PopoverHeader, {
							className: "flex-row items-start justify-between gap-3",
							children: [/* @__PURE__ */ jsxs("div", {
								className: "min-w-0 flex-1 space-y-0.5",
								children: [title && /* @__PURE__ */ jsx(PopoverTitle, {
									id: titleId,
									children: title
								}), description && /* @__PURE__ */ jsx(PopoverDescription, { children: description })]
							}), closeButton && /* @__PURE__ */ jsx(Button, {
								type: "button",
								variant: "ghost",
								size: "icon-sm",
								onClick: () => close(false),
								"aria-label": "Close popover",
								className: "vibe-popover-close size-6 shrink-0 rounded-md text-muted-foreground hover:bg-muted hover:text-foreground",
								children: /* @__PURE__ */ jsxs("svg", {
									className: "size-3.5",
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "2",
									strokeLinecap: "round",
									strokeLinejoin: "round",
									"aria-hidden": "true",
									children: [/* @__PURE__ */ jsx("path", { d: "M18 6 6 18" }), /* @__PURE__ */ jsx("path", { d: "m6 6 12 12" })]
								})
							})]
						}),
						bare || hasCompoundSlots ? children : /* @__PURE__ */ jsx(PopoverContent, {
							ref: bodyRef,
							children
						}),
						hasFooter && /* @__PURE__ */ jsx(PopoverFooter, { children: footer }),
						arrow && /* @__PURE__ */ jsx("span", {
							className: "vibe-popover-arrow",
							"aria-hidden": "true"
						})
					]
				})
			})]
		})
	});
});
Popover.displayName = "Popover";
var PopoverHeader = React$1.forwardRef(function PopoverHeader({ className, ...props }, ref) {
	return /* @__PURE__ */ jsx("div", {
		ref,
		className: cn("vibe-popover-header relative z-10 flex flex-col gap-0.5 px-4 pt-3.5 pb-2.5 border-b border-border/60 rounded-t-[inherit] shrink-0", className),
		...props
	});
});
PopoverHeader.displayName = "PopoverHeader";
var PopoverTitle = React$1.forwardRef(function PopoverTitle({ className, ...props }, ref) {
	return /* @__PURE__ */ jsx("h3", {
		ref,
		className: cn("text-sm font-semibold leading-snug text-popover-foreground truncate", className),
		...props
	});
});
PopoverTitle.displayName = "PopoverTitle";
var PopoverDescription = React$1.forwardRef(function PopoverDescription({ className, ...props }, ref) {
	return /* @__PURE__ */ jsx("p", {
		ref,
		className: cn("text-xs leading-relaxed text-muted-foreground", className),
		...props
	});
});
PopoverDescription.displayName = "PopoverDescription";
var PopoverContent = React$1.forwardRef(function PopoverContent({ className, ...props }, ref) {
	return /* @__PURE__ */ jsx("div", {
		ref,
		className: cn("vibe-popover-content relative z-10 flex-1 min-h-0 max-h-[75dvh] p-4 text-sm text-popover-foreground", React$1.useContext(PopoverContext)?.bodyScrollable ? "overflow-y-auto scrollbar" : "overflow-visible", className),
		...props
	});
});
PopoverContent.displayName = "PopoverContent";
var PopoverFooter = React$1.forwardRef(function PopoverFooter({ className, ...props }, ref) {
	return /* @__PURE__ */ jsx("div", {
		ref,
		className: cn("vibe-popover-footer relative z-10 px-4 py-2.5 flex items-center justify-end gap-2 border-t border-border/60 bg-muted/30 rounded-b-[inherit] shrink-0", className),
		...props
	});
});
PopoverFooter.displayName = "PopoverFooter";
var PopoverClose = React$1.forwardRef(function PopoverClose({ children, onClick, className, ...props }, ref) {
	const ctx = React$1.useContext(PopoverContext);
	return /* @__PURE__ */ jsx(Button, {
		ref,
		type: "button",
		variant: "secondary",
		onClick: (e) => {
			onClick?.(e);
			if (!e.defaultPrevented) ctx?.close(false);
		},
		className,
		...props,
		children: children ?? "Close"
	});
});
PopoverClose.displayName = "PopoverClose";
//#endregion
export { Popover, PopoverClose, PopoverContent, PopoverDescription, PopoverFooter, PopoverHeader, PopoverTitle, closeAllPopovers, closePopover, openPopover, togglePopover, usePopoverClose };
