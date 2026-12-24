'use client';
import { cn } from "../lib/cn.js";
import { useOptionalVibeAlert } from "../lib/alert-context.js";
import { VibeMotion } from "../lib/motion-engine.js";
import { canAnimateElement, playManagedMotion } from "../lib/motion.js";
import { DropdownItem, handleMenuKeyDown } from "./Dropdown.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
import { createPortal } from "react-dom";
//#region src/components/ContextMenu.tsx
function assignRef(ref, node) {
	if (typeof ref === "function") ref(node);
	else if (ref && typeof ref === "object") ref.current = node;
}
function getOwnContextMenuItems(container) {
	if (!container) return [];
	return Array.from(container.querySelectorAll("[role=\"menuitem\"]:not([disabled]):not([aria-disabled=\"true\"])")).filter((el) => el.closest("[role=\"menu\"]") === container);
}
var OPEN_CONTEXT_EVENT = "vibe:context:open";
var CLOSE_CONTEXT_EVENT = "vibe:context:close";
function openContextMenu(menu, x, y, data) {
	if (typeof window === "undefined") return;
	window.dispatchEvent(new CustomEvent(OPEN_CONTEXT_EVENT, { detail: {
		menu,
		x,
		y,
		data
	} }));
}
function closeContextMenu(menu = "*") {
	if (typeof window === "undefined") return;
	window.dispatchEvent(new CustomEvent(CLOSE_CONTEXT_EVENT, { detail: menu }));
}
function bindContextMenu(menu, data) {
	return (event) => {
		event.preventDefault();
		openContextMenu(menu, event.clientX, event.clientY, data);
	};
}
var ContextMenuContext = React$1.createContext(null);
function useContextMenuData() {
	return React$1.useContext(ContextMenuContext)?.data ?? {};
}
var ContextMenu = React$1.forwardRef(function ContextMenu({ id, closeOnClick = true, animation = "auto", children, className }, forwardedRef) {
	const [open, setOpen] = React$1.useState(false);
	const [coords, setCoords] = React$1.useState({
		x: 0,
		y: 0
	});
	const [data, setData] = React$1.useState({});
	const rootRef = React$1.useRef(null);
	const menuRef = React$1.useRef(null);
	const openedAtRef = React$1.useRef(0);
	const previousFocusRef = React$1.useRef(null);
	const openAt = React$1.useCallback((clientX, clientY, payload = {}) => {
		const vw = typeof window !== "undefined" ? window.innerWidth : 1024;
		const vh = typeof window !== "undefined" ? window.innerHeight : 768;
		if (typeof document !== "undefined" && document.activeElement instanceof HTMLElement) previousFocusRef.current = document.activeElement;
		openedAtRef.current = Date.now();
		setData(payload);
		setCoords({
			x: Math.max(8, Math.min(clientX, vw - 220)),
			y: Math.max(8, Math.min(clientY, vh - 220))
		});
		setOpen(true);
	}, []);
	React$1.useEffect(() => {
		if (!id || typeof window === "undefined") return;
		const handleOpen = (e) => {
			const detail = e.detail;
			if (!detail || detail.menu !== id) return;
			openAt(detail.x ?? 0, detail.y ?? 0, detail.data ?? {});
		};
		const handleClose = (e) => {
			const target = e.detail;
			if (!target || target === id || target === "*") setOpen(false);
		};
		window.addEventListener(OPEN_CONTEXT_EVENT, handleOpen);
		window.addEventListener(CLOSE_CONTEXT_EVENT, handleClose);
		return () => {
			window.removeEventListener(OPEN_CONTEXT_EVENT, handleOpen);
			window.removeEventListener(CLOSE_CONTEXT_EVENT, handleClose);
		};
	}, [id, openAt]);
	React$1.useLayoutEffect(() => {
		if (!open || !menuRef.current || typeof window === "undefined") return;
		const rect = menuRef.current.getBoundingClientRect();
		const pad = 8;
		const vw = window.innerWidth;
		const vh = window.innerHeight;
		let nextX = coords.x;
		let nextY = coords.y;
		if (nextX + rect.width > vw - pad) nextX = Math.max(pad, coords.x - rect.width);
		if (nextY + rect.height > vh - pad) nextY = Math.max(pad, coords.y - rect.height);
		if (nextX !== coords.x || nextY !== coords.y) setCoords({
			x: nextX,
			y: nextY
		});
	}, [
		open,
		coords.x,
		coords.y
	]);
	React$1.useEffect(() => {
		if (!open) return;
		getOwnContextMenuItems(menuRef.current)[0]?.focus({ preventScroll: true });
		const closeOnOutside = (e) => {
			if (Date.now() - openedAtRef.current < 80) return;
			const target = e.target;
			if (menuRef.current?.contains(target)) return;
			if (rootRef.current?.contains(target)) return;
			setOpen(false);
		};
		const closeOnEscape = (e) => {
			if (e.key === "Escape") {
				if (e.defaultPrevented) return;
				e.preventDefault();
				setOpen(false);
				if (previousFocusRef.current?.isConnected) previousFocusRef.current.focus();
				previousFocusRef.current = null;
			}
		};
		const closeOnScrollOrResize = () => {
			if (Date.now() - openedAtRef.current > 60) setOpen(false);
		};
		document.addEventListener("mousedown", closeOnOutside);
		document.addEventListener("keydown", closeOnEscape);
		window.addEventListener("scroll", closeOnScrollOrResize, true);
		window.addEventListener("resize", closeOnScrollOrResize);
		return () => {
			document.removeEventListener("mousedown", closeOnOutside);
			document.removeEventListener("keydown", closeOnEscape);
			window.removeEventListener("scroll", closeOnScrollOrResize, true);
			window.removeEventListener("resize", closeOnScrollOrResize);
		};
	}, [open]);
	return /* @__PURE__ */ jsx(ContextMenuContext.Provider, {
		value: {
			id,
			open,
			animation,
			x: coords.x,
			y: coords.y,
			data,
			closeOnClick,
			setOpen,
			openAt,
			menuRef
		},
		children: /* @__PURE__ */ jsx("div", {
			ref: (node) => {
				rootRef.current = node;
				assignRef(forwardedRef, node);
			},
			className: cn("vibe-context relative", className),
			children
		})
	});
});
ContextMenu.displayName = "ContextMenu";
var ContextMenuTrigger = React$1.forwardRef(function ContextMenuTrigger({ menu, data, className, children, onContextMenu, ...props }, ref) {
	const ctx = React$1.useContext(ContextMenuContext);
	return /* @__PURE__ */ jsx("div", {
		ref,
		onContextMenu: (e) => {
			onContextMenu?.(e);
			if (e.defaultPrevented) return;
			e.preventDefault();
			if (menu) {
				openContextMenu(menu, e.clientX, e.clientY, data);
				return;
			}
			if (!ctx) throw new Error("ContextMenuTrigger without `menu` prop must be rendered inside <ContextMenu>.");
			ctx.openAt(e.clientX, e.clientY, data ?? {});
		},
		className,
		...props,
		children
	});
});
ContextMenuTrigger.displayName = "ContextMenuTrigger";
var WIDTH_CLASSES = {
	"36": "w-36",
	"40": "w-40",
	"44": "w-44",
	"48": "w-48",
	xs: "w-48",
	"52": "w-52",
	"56": "w-56",
	sm: "w-56",
	"64": "w-64",
	md: "w-64",
	"72": "w-72",
	"80": "w-80",
	lg: "w-80",
	"96": "w-96",
	xl: "w-96",
	auto: "w-max min-w-40",
	fit: "w-max min-w-40",
	max: "w-max min-w-40"
};
var ContextMenuContent = React$1.forwardRef(function ContextMenuContent({ width, className, children, onKeyDown, ...props }, forwardedRef) {
	const ctx = React$1.useContext(ContextMenuContext);
	const surfaceRef = React$1.useRef(null);
	React$1.useLayoutEffect(() => {
		const el = surfaceRef.current;
		if (!ctx?.open || !el || !canAnimateElement(ctx.animation)) return;
		el.style.transformOrigin = "top left";
		const ctrl = playManagedMotion(el, {
			opacity: [.001, 1],
			scale: [.95, 1],
			y: [-6, 0]
		}, VibeMotion.SPRING.popover);
		return () => ctrl?.stop?.();
	}, [
		ctx?.open,
		ctx?.x,
		ctx?.y,
		ctx?.animation
	]);
	if (!ctx || !ctx.open) return null;
	const widthCls = width ? WIDTH_CLASSES[width] ?? (width.startsWith("w-") ? width : `w-${width}`) : void 0;
	const { "aria-label": ariaLabel, "aria-labelledby": ariaLabelledBy, ...restProps } = props;
	const panel = /* @__PURE__ */ jsx("div", {
		ref: (node) => {
			ctx.menuRef.current = node;
			assignRef(forwardedRef, node);
		},
		role: "menu",
		"aria-orientation": "vertical",
		"aria-label": ariaLabel ?? (ariaLabelledBy ? void 0 : "Context menu"),
		"aria-labelledby": ariaLabelledBy,
		tabIndex: -1,
		onKeyDown: (e) => {
			onKeyDown?.(e);
			if (!e.defaultPrevented) handleMenuKeyDown(e, () => ctx.setOpen(false));
		},
		style: {
			left: ctx.x,
			top: ctx.y
		},
		className: cn("fixed z-50 shadow-lg", widthCls ?? "w-48"),
		children: /* @__PURE__ */ jsx("div", {
			ref: surfaceRef,
			className: cn("vibe-context-menu w-full flex flex-col gap-0.5 shadow-sm p-1 bg-popover text-popover-foreground border border-border animate-vibe-fade-up", className),
			...restProps,
			children
		})
	});
	if (typeof document !== "undefined") return createPortal(panel, document.body);
	return panel;
});
ContextMenuContent.displayName = "ContextMenuContent";
var ContextMenuItem = React$1.forwardRef(function ContextMenuItem({ closeOnClick, className, onClick, ...props }, ref) {
	const ctx = React$1.useContext(ContextMenuContext);
	const shouldClose = closeOnClick ?? ctx?.closeOnClick ?? true;
	return /* @__PURE__ */ jsx(DropdownItem, {
		ref,
		className: cn("vibe-context-item", className),
		onClick: (e) => {
			onClick?.(e);
			if (shouldClose && !e.defaultPrevented) ctx?.setOpen(false);
		},
		...props
	});
});
ContextMenuItem.displayName = "ContextMenuItem";
var ContextMenuItemDelete = React$1.forwardRef(function ContextMenuItemDelete({ confirm = true, confirmTitle = "Delete item?", confirmMessage = "This action cannot be undone.", confirmText = "Delete", cancelText = "Cancel", destructive = true, url, method = "DELETE", headers, onConfirm, onSuccess, onError, icon, className, onClick, closeOnClick = true, children = "Delete", ...props }, ref) {
	const ctx = React$1.useContext(ContextMenuContext);
	const vibeAlert = useOptionalVibeAlert();
	const handleClick = async (e) => {
		onClick?.(e);
		if (e.defaultPrevented) return;
		const snapshotData = ctx?.data ?? {};
		if (closeOnClick) ctx?.setOpen(false);
		if (!onConfirm && !url) return;
		if (confirm) {
			let confirmed = true;
			if (vibeAlert) confirmed = await vibeAlert.confirm({
				title: confirmTitle,
				message: confirmMessage,
				confirmText,
				cancelText,
				destructive
			});
			else if (typeof window !== "undefined" && typeof window.confirm === "function") confirmed = window.confirm(`${confirmTitle}\n${confirmMessage}`);
			if (!confirmed) return;
		}
		try {
			if (onConfirm) await onConfirm(snapshotData);
			if (url) {
				const mergedHeaders = new Headers(headers);
				if (!mergedHeaders.has("Accept")) mergedHeaders.set("Accept", "application/json");
				if (typeof document !== "undefined" && !mergedHeaders.has("X-CSRF-TOKEN")) {
					const csrfToken = document.querySelector("meta[name=\"csrf-token\"]")?.content;
					if (csrfToken) mergedHeaders.set("X-CSRF-TOKEN", csrfToken);
				}
				const response = await fetch(url, {
					method,
					headers: mergedHeaders
				});
				const payload = (response.headers?.get?.("content-type") ?? "").includes("application/json") ? await response.json().catch(() => null) : await response.text().catch(() => null);
				if (!response.ok) throw Object.assign(/* @__PURE__ */ new Error(`Delete request failed (${response.status})`), {
					response,
					payload
				});
				onSuccess?.(payload, response);
			}
		} catch (err) {
			onError?.(err);
		}
	};
	return /* @__PURE__ */ jsx(DropdownItem, {
		ref,
		destructive,
		icon: icon ?? /* @__PURE__ */ jsx("svg", {
			className: "size-4 shrink-0 text-destructive",
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: "1.5",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: /* @__PURE__ */ jsx("path", { d: "M9.17 4a3.001 3.001 0 0 1 5.66 0M20.5 6H3.5m15.333 2.5l-.46 6.899c-.177 2.655-.265 3.983-1.13 4.792C16.378 21 15.047 21 12.387 21h-.774c-2.66 0-3.991 0-4.856-.809-.865-.809-.953-2.137-1.13-4.792L5.167 8.5M9.5 11l.5 5m4.5-5l-.5 5" })
		}),
		className: cn("vibe-context-item vibe-context-delete text-destructive hover:text-destructive hover:bg-destructive/15 dark:hover:bg-destructive/25 focus-visible:bg-destructive/15 focus-visible:text-destructive active:bg-destructive/25", className),
		onClick: (e) => {
			handleClick(e);
		},
		...props,
		children
	});
});
ContextMenuItemDelete.displayName = "ContextMenuItemDelete";
var ContextMenuSubContext = React$1.createContext(null);
var ContextMenuSub = React$1.forwardRef(function ContextMenuSub({ align = "right", width = "48", className, children }, forwardedRef) {
	const parentCtx = React$1.useContext(ContextMenuContext);
	const subMenuId = `vibe-context-sub-${React$1.useId()}`;
	const [open, setOpen] = React$1.useState(false);
	const [flipLeft, setFlipLeft] = React$1.useState(align === "left");
	const ref = React$1.useRef(null);
	const triggerRef = React$1.useRef(null);
	const pendingSubFocusRef = React$1.useRef(false);
	React$1.useEffect(() => {
		if (parentCtx && !parentCtx.open) {
			pendingSubFocusRef.current = false;
			setOpen(false);
		}
	}, [parentCtx]);
	const handleEnter = () => {
		if (align === "left") setFlipLeft(true);
		else if (ref.current && typeof window !== "undefined") {
			const rect = ref.current.getBoundingClientRect();
			setFlipLeft(rect.right + 190 > window.innerWidth - 8);
		} else setFlipLeft(false);
		setOpen(true);
	};
	const handleKeyDown = (e) => {
		if (e.key === "ArrowRight") {
			e.preventDefault();
			e.stopPropagation();
			pendingSubFocusRef.current = true;
			handleEnter();
		} else if (e.key === "ArrowLeft") {
			e.preventDefault();
			e.stopPropagation();
			pendingSubFocusRef.current = false;
			setOpen(false);
			triggerRef.current?.focus();
		} else if (e.key === "Escape" && open) {
			e.preventDefault();
			e.stopPropagation();
			pendingSubFocusRef.current = false;
			setOpen(false);
			triggerRef.current?.focus();
		}
	};
	return /* @__PURE__ */ jsx(ContextMenuSubContext.Provider, {
		value: {
			open,
			setOpen,
			flipLeft,
			width,
			triggerRef,
			subMenuId,
			pendingSubFocusRef
		},
		children: /* @__PURE__ */ jsx("div", {
			ref: (node) => {
				ref.current = node;
				assignRef(forwardedRef, node);
			},
			className: cn("vibe-context-sub relative w-full", className),
			onMouseEnter: handleEnter,
			onMouseLeave: () => setOpen(false),
			onKeyDown: handleKeyDown,
			children
		})
	});
});
ContextMenuSub.displayName = "ContextMenuSub";
var ContextMenuSubTrigger = React$1.forwardRef(function ContextMenuSubTrigger({ className, children, onClick, ...props }, forwardedRef) {
	const sub = React$1.useContext(ContextMenuSubContext);
	return /* @__PURE__ */ jsxs("button", {
		ref: (node) => {
			if (sub) sub.triggerRef.current = node;
			assignRef(forwardedRef, node);
		},
		type: "button",
		role: "menuitem",
		"aria-haspopup": "menu",
		"aria-expanded": sub?.open ?? false,
		"aria-controls": sub?.subMenuId,
		tabIndex: -1,
		onClick: (e) => {
			onClick?.(e);
			if (!e.defaultPrevented && sub) {
				sub.pendingSubFocusRef.current = false;
				sub.setOpen(!sub.open);
			}
		},
		className: cn("vibe-context-sub-trigger w-full flex items-center justify-between gap-2 rounded-md px-3 py-1.5 min-h-9 text-left text-sm font-normal text-foreground hover:bg-muted hover:text-foreground focus-visible:bg-muted focus-visible:text-foreground transition-colors cursor-pointer", className),
		...props,
		children: [/* @__PURE__ */ jsx("span", {
			className: "flex items-center gap-2 min-w-0 truncate",
			children
		}), /* @__PURE__ */ jsx("svg", {
			className: cn("size-4 shrink-0 text-muted-foreground transition-transform duration-200", sub?.open && "rotate-90"),
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: "1.5",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: /* @__PURE__ */ jsx("path", { d: "M9 5l7 7-7 7" })
		})]
	});
});
ContextMenuSubTrigger.displayName = "ContextMenuSubTrigger";
var ContextMenuSubItems = React$1.forwardRef(function ContextMenuSubItems({ width, className, children, onKeyDown, ...props }, forwardedRef) {
	const sub = React$1.useContext(ContextMenuSubContext);
	const parentCtx = React$1.useContext(ContextMenuContext);
	const innerMenuRef = React$1.useRef(null);
	const subPanelRef = React$1.useRef(null);
	React$1.useEffect(() => {
		if (!sub?.open || !sub.pendingSubFocusRef.current) return;
		sub.pendingSubFocusRef.current = false;
		getOwnContextMenuItems(innerMenuRef.current)[0]?.focus();
	}, [sub?.open, sub]);
	React$1.useLayoutEffect(() => {
		const el = subPanelRef.current;
		if (!sub?.open || !el || !canAnimateElement(parentCtx?.animation)) return;
		el.style.transformOrigin = sub.flipLeft ? "right top" : "left top";
		const ctrl = playManagedMotion(el, {
			opacity: [.001, 1],
			scale: [.95, 1],
			x: [sub.flipLeft ? 6 : -6, 0]
		}, VibeMotion.SPRING.popover);
		return () => ctrl?.stop?.();
	}, [
		sub?.open,
		sub?.flipLeft,
		parentCtx?.animation
	]);
	if (!sub?.open) return null;
	const resolvedWidth = width ?? sub.width ?? "48";
	return /* @__PURE__ */ jsx("div", {
		ref: (node) => {
			subPanelRef.current = node;
			assignRef(forwardedRef, node);
		},
		onKeyDown: (e) => {
			onKeyDown?.(e);
			if (e.defaultPrevented || e.key === "ArrowLeft" || e.key === "Escape") return;
			handleMenuKeyDown(e, () => {
				sub.setOpen(false);
				parentCtx?.setOpen(false);
			});
		},
		className: cn("vibe-context-sub-menu absolute top-0 z-50 rounded-md shadow-lg animate-vibe-fade-up", WIDTH_CLASSES[resolvedWidth] ?? (resolvedWidth.startsWith("w-") ? resolvedWidth : `w-${resolvedWidth}`), sub.flipLeft ? "right-full mr-1" : "left-full ml-1", className),
		...props,
		children: /* @__PURE__ */ jsx("div", {
			ref: innerMenuRef,
			id: sub.subMenuId,
			className: "flex flex-col gap-0.5 rounded-md shadow-sm p-1 bg-popover text-popover-foreground border border-border",
			role: "menu",
			"aria-orientation": "vertical",
			children
		})
	});
});
ContextMenuSubItems.displayName = "ContextMenuSubItems";
var ContextMenuLabel = React$1.forwardRef(function ContextMenuLabel({ className, ...props }, ref) {
	return /* @__PURE__ */ jsx("div", {
		ref,
		className: cn("vibe-context-static vibe-context-label px-3 py-1.5 text-xs font-semibold text-muted-foreground uppercase tracking-wider select-none", className),
		...props
	});
});
ContextMenuLabel.displayName = "ContextMenuLabel";
var ContextMenuSeparator = React$1.forwardRef(function ContextMenuSeparator({ className, ...props }, ref) {
	return /* @__PURE__ */ jsx("hr", {
		ref,
		"aria-hidden": "true",
		className: cn("vibe-context-divider h-px my-1 border-0 bg-border", className),
		...props
	});
});
ContextMenuSeparator.displayName = "ContextMenuSeparator";
//#endregion
export { ContextMenu, ContextMenuContent, ContextMenuItem, ContextMenuItemDelete, ContextMenuLabel, ContextMenuSeparator, ContextMenuSub, ContextMenuSubItems, ContextMenuSubTrigger, ContextMenuTrigger, bindContextMenu, closeContextMenu, openContextMenu, useContextMenuData };
