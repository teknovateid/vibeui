'use client';
import { cn } from "../lib/cn.js";
import { VibeMotion } from "../lib/motion-engine.js";
import { canAnimateElement, playManagedMotion } from "../lib/motion.js";
import { useFloatingPosition } from "../hooks/useFloatingPosition.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Dropdown.tsx
function assignRef(ref, node) {
	if (typeof ref === "function") ref(node);
	else if (ref && typeof ref === "object") ref.current = node;
}
function getOwnMenuItems(container) {
	if (!container) return [];
	return Array.from(container.querySelectorAll("[role=\"menuitem\"]:not([disabled]):not([aria-disabled=\"true\"])")).filter((el) => el.closest("[role=\"menu\"]") === container && (el.offsetParent !== null || container.contains(el)));
}
var OPEN_DROPDOWN_EVENT = "vibe:dropdown:open";
var CLOSE_DROPDOWN_EVENT = "vibe:dropdown:close";
var TOGGLE_DROPDOWN_EVENT = "vibe:dropdown:toggle";
function extractDropdownEventTarget(detail) {
	if (typeof detail === "string") return detail;
	if (Array.isArray(detail)) return typeof detail[0] === "string" ? detail[0] : void 0;
	if (detail && typeof detail === "object") {
		const obj = detail;
		if (typeof obj.id === "string") return obj.id;
		const first = Object.values(obj)[0];
		return typeof first === "string" ? first : void 0;
	}
}
function openDropdown(id) {
	if (typeof window === "undefined") return;
	window.dispatchEvent(new CustomEvent(OPEN_DROPDOWN_EVENT, { detail: id }));
}
function closeDropdown(id = "*") {
	if (typeof window === "undefined") return;
	window.dispatchEvent(new CustomEvent(CLOSE_DROPDOWN_EVENT, { detail: id }));
}
function toggleDropdown(id) {
	if (typeof window === "undefined") return;
	window.dispatchEvent(new CustomEvent(TOGGLE_DROPDOWN_EVENT, { detail: id }));
}
function closeAllDropdowns() {
	closeDropdown("*");
}
var DropdownContext = React$1.createContext(null);
function useDropdownContext() {
	const ctx = React$1.useContext(DropdownContext);
	if (!ctx) throw new Error("Dropdown primitives must be rendered inside <Dropdown>.");
	return ctx;
}
var Dropdown = React$1.forwardRef(function Dropdown({ id, open: controlledOpen, onOpenChange, keyboard = true, animation = "auto", children, className }, forwardedRef) {
	const reactId = React$1.useId();
	const triggerId = id ? `${id}-trigger` : `vibe-dropdown-trigger-${reactId}`;
	const menuId = id ? `${id}-menu` : `vibe-dropdown-menu-${reactId}`;
	const popoverRef = React$1.useRef(null);
	const triggerRef = React$1.useRef(null);
	const pendingFocusRef = React$1.useRef(null);
	const rootRef = React$1.useRef(null);
	const [uncontrolledOpen, setUncontrolledOpen] = React$1.useState(false);
	const isControlled = controlledOpen !== void 0;
	const open = isControlled ? controlledOpen : uncontrolledOpen;
	const openRef = React$1.useRef(open);
	openRef.current = open;
	const setOpen = React$1.useCallback((next) => {
		if (!next) pendingFocusRef.current = null;
		if (!isControlled) setUncontrolledOpen(next);
		onOpenChange?.(next);
	}, [isControlled, onOpenChange]);
	React$1.useEffect(() => {
		if (!id || typeof window === "undefined") return;
		const onOpen = (e) => {
			if (extractDropdownEventTarget(e.detail) === id) setOpen(true);
		};
		const onClose = (e) => {
			const target = extractDropdownEventTarget(e.detail);
			if (!target || target === id || target === "*") setOpen(false);
		};
		const onToggle = (e) => {
			if (extractDropdownEventTarget(e.detail) === id) setOpen(!openRef.current);
		};
		window.addEventListener(OPEN_DROPDOWN_EVENT, onOpen);
		window.addEventListener(CLOSE_DROPDOWN_EVENT, onClose);
		window.addEventListener(TOGGLE_DROPDOWN_EVENT, onToggle);
		window.addEventListener("open-dropdown", onOpen);
		window.addEventListener("close-dropdown", onClose);
		window.addEventListener("toggle-dropdown", onToggle);
		return () => {
			window.removeEventListener(OPEN_DROPDOWN_EVENT, onOpen);
			window.removeEventListener(CLOSE_DROPDOWN_EVENT, onClose);
			window.removeEventListener(TOGGLE_DROPDOWN_EVENT, onToggle);
			window.removeEventListener("open-dropdown", onOpen);
			window.removeEventListener("close-dropdown", onClose);
			window.removeEventListener("toggle-dropdown", onToggle);
		};
	}, [id, setOpen]);
	React$1.useEffect(() => {
		if (!open) return;
		const onDocClick = (e) => {
			const target = e.target;
			if (!target) return;
			const insideRoot = rootRef.current?.contains(target) ?? false;
			const insidePopover = popoverRef.current?.contains(target) ?? false;
			if (!insideRoot && !insidePopover) setOpen(false);
		};
		const onKey = (e) => {
			if (keyboard && e.key === "Escape") {
				if (e.defaultPrevented) return;
				e.preventDefault();
				setOpen(false);
				triggerRef.current?.focus();
				if (!triggerRef.current) document.getElementById(triggerId)?.focus();
			}
		};
		document.addEventListener("mousedown", onDocClick);
		document.addEventListener("keydown", onKey);
		return () => {
			document.removeEventListener("mousedown", onDocClick);
			document.removeEventListener("keydown", onKey);
		};
	}, [
		keyboard,
		open,
		setOpen,
		triggerId
	]);
	return /* @__PURE__ */ jsx(DropdownContext.Provider, {
		value: {
			open,
			setOpen,
			animation,
			keyboard,
			triggerId,
			menuId,
			popoverRef,
			triggerRef,
			pendingFocusRef
		},
		children: /* @__PURE__ */ jsx("div", {
			ref: (node) => {
				rootRef.current = node;
				assignRef(forwardedRef, node);
			},
			id,
			className: cn("vibe-dropdown relative inline-block text-left", className),
			children
		})
	});
});
Dropdown.displayName = "Dropdown";
var DropdownTrigger = React$1.forwardRef(function DropdownTrigger({ children, className, asChild = false, onClick, onKeyDown, ...props }, forwardedRef) {
	const { open, setOpen, keyboard, triggerId, menuId, triggerRef, pendingFocusRef } = useDropdownContext();
	const handleTriggerClick = (e) => {
		onClick?.(e);
		if (!e.defaultPrevented) {
			pendingFocusRef.current = null;
			setOpen(!open);
		}
	};
	const handleTriggerKeyDown = (e) => {
		onKeyDown?.(e);
		if (e.defaultPrevented || !keyboard) return;
		if (e.key === "ArrowDown") {
			e.preventDefault();
			pendingFocusRef.current = "first";
			if (open) {
				getOwnMenuItems(document.getElementById(menuId))[0]?.focus();
				pendingFocusRef.current = null;
			} else setOpen(true);
		} else if (e.key === "ArrowUp") {
			e.preventDefault();
			pendingFocusRef.current = "last";
			if (open) {
				const items = getOwnMenuItems(document.getElementById(menuId));
				items[items.length - 1]?.focus();
				pendingFocusRef.current = null;
			} else setOpen(true);
		}
	};
	if (asChild && React$1.isValidElement(children)) {
		const childProps = children.props;
		return React$1.cloneElement(children, {
			id: childProps.id ?? triggerId,
			ref: (node) => {
				triggerRef.current = node;
				assignRef(forwardedRef, node);
			},
			"aria-haspopup": "menu",
			"aria-expanded": open,
			"aria-controls": menuId,
			onClick: (e) => {
				childProps.onClick?.(e);
				if (!e.defaultPrevented) {
					pendingFocusRef.current = null;
					setOpen(!open);
				}
			},
			onKeyDown: (e) => {
				childProps.onKeyDown?.(e);
				if (e.defaultPrevented || !keyboard) return;
				if (e.key === "ArrowDown") {
					e.preventDefault();
					pendingFocusRef.current = "first";
					if (open) {
						getOwnMenuItems(document.getElementById(menuId))[0]?.focus();
						pendingFocusRef.current = null;
					} else setOpen(true);
				} else if (e.key === "ArrowUp") {
					e.preventDefault();
					pendingFocusRef.current = "last";
					if (open) {
						const items = getOwnMenuItems(document.getElementById(menuId));
						items[items.length - 1]?.focus();
						pendingFocusRef.current = null;
					} else setOpen(true);
				}
			},
			className: cn("vibe-dropdown-trigger cursor-pointer", childProps.className, className)
		});
	}
	return /* @__PURE__ */ jsx("button", {
		ref: (node) => {
			triggerRef.current = node;
			assignRef(forwardedRef, node);
		},
		id: triggerId,
		type: "button",
		"aria-haspopup": "menu",
		"aria-expanded": open,
		"aria-controls": menuId,
		onClick: handleTriggerClick,
		onKeyDown: handleTriggerKeyDown,
		className: cn("vibe-dropdown-trigger cursor-pointer", className),
		...props,
		children
	});
});
DropdownTrigger.displayName = "DropdownTrigger";
var DROPDOWN_WIDTH_CLASSES = {
	"48": "w-48",
	xs: "w-48",
	"56": "w-56",
	"64": "w-64",
	sm: "w-64",
	"72": "w-72",
	"80": "w-80",
	md: "w-80",
	"96": "w-96",
	lg: "w-96",
	xl: "w-[28rem]",
	"2xl": "w-[32rem]",
	min: "min-w-min",
	full: "w-full"
};
function resolveDropdownWidthClass(width) {
	if (!width || width === "auto") return void 0;
	if (width in DROPDOWN_WIDTH_CLASSES) return DROPDOWN_WIDTH_CLASSES[width];
	if (width.startsWith("w-") || width.startsWith("max-w-") || width.startsWith("min-w-")) return width;
	return `w-${width}`;
}
function handleMenuKeyDown(event, onClose) {
	const items = getOwnMenuItems(event.currentTarget);
	if (items.length === 0) return;
	const current = items.indexOf(document.activeElement);
	if (event.key === "ArrowDown") {
		event.preventDefault();
		items[(current + 1) % items.length]?.focus();
	} else if (event.key === "ArrowUp") {
		event.preventDefault();
		items[(current - 1 + items.length) % items.length]?.focus();
	} else if (event.key === "Home") {
		event.preventDefault();
		items[0]?.focus();
	} else if (event.key === "End") {
		event.preventDefault();
		items[items.length - 1]?.focus();
	} else if (event.key === "Tab") onClose();
}
var DropdownMenu = React$1.forwardRef(function DropdownMenu({ align = "start", placement, width, variant = "default", className, children, onKeyDown, ...props }, forwardedRef) {
	const { open, triggerId, menuId, popoverRef, triggerRef, pendingFocusRef, setOpen, animation, keyboard } = useDropdownContext();
	const menuSurfaceRef = React$1.useRef(null);
	const resolvedAlign = align === "end" || align === "right" || align === "top-end" || align === "top-right" || align === "bottom-right" ? "end" : align === "center" || align === "top-center" || align === "bottom-center" ? "center" : "start";
	const { flippedUp } = useFloatingPosition({
		open,
		anchorRef: triggerRef,
		floatingRef: popoverRef,
		align: resolvedAlign,
		placement: placement ?? (align === "top" || align === "top-start" || align === "top-end" || align === "top-left" || align === "top-right" || align === "top-center" ? "top" : align === "bottom" || align === "bottom-left" || align === "bottom-right" || align === "bottom-center" ? "bottom" : "auto"),
		gap: 6
	});
	React$1.useLayoutEffect(() => {
		const surface = menuSurfaceRef.current;
		if (!open || !surface || !canAnimateElement(animation)) return;
		const alignOrigin = resolvedAlign === "end" ? "right" : resolvedAlign === "center" ? "center" : "left";
		surface.style.transformOrigin = `${flippedUp ? "bottom" : "top"} ${alignOrigin}`;
		const ctrl = playManagedMotion(surface, {
			opacity: [.001, 1],
			scale: [.95, 1],
			y: [flippedUp ? 6 : -6, 0]
		}, VibeMotion.SPRING.popover);
		return () => ctrl?.stop?.();
	}, [
		open,
		animation,
		flippedUp,
		resolvedAlign
	]);
	React$1.useEffect(() => {
		if (!open || !pendingFocusRef.current) return;
		const target = pendingFocusRef.current;
		pendingFocusRef.current = null;
		const items = getOwnMenuItems(menuSurfaceRef.current);
		if (items.length > 0) (target === "last" ? items[items.length - 1] : items[0])?.focus();
	}, [open, pendingFocusRef]);
	if (!open) return null;
	return /* @__PURE__ */ jsx("div", {
		ref: popoverRef,
		className: cn("vibe-dropdown-menu-panel vibe-dropdown-popover absolute z-50 min-w-48 bg-transparent border-0 p-0 overflow-visible", flippedUp ? "bottom-full mb-2" : "top-full mt-2", resolvedAlign === "end" ? flippedUp ? "right-0 origin-bottom-right" : "right-0 origin-top-right" : resolvedAlign === "center" ? flippedUp ? "left-1/2 -translate-x-1/2 origin-bottom" : "left-1/2 -translate-x-1/2 origin-top" : flippedUp ? "left-0 origin-bottom-left" : "left-0 origin-top-left", resolveDropdownWidthClass(width)),
		children: /* @__PURE__ */ jsx("div", {
			ref: (node) => {
				menuSurfaceRef.current = node;
				assignRef(forwardedRef, node);
			},
			id: menuId,
			role: "menu",
			"aria-orientation": "vertical",
			"aria-labelledby": triggerId,
			tabIndex: -1,
			onKeyDown: (e) => {
				onKeyDown?.(e);
				if (!e.defaultPrevented && keyboard) handleMenuKeyDown(e, () => setOpen(false));
			},
			className: cn("vibe-dropdown-items vibe-dropdown-menu flex flex-col gap-0.5 whitespace-normal normal-case tracking-normal font-normal text-left shadow-sm border border-border bg-popover text-popover-foreground focus:outline-none animate-vibe-fade-up", variant === "compact" ? "p-0.5" : "p-1", className),
			...props,
			children
		})
	});
});
DropdownMenu.displayName = "DropdownMenu";
var DropdownItem = React$1.forwardRef(function DropdownItem({ variant = "default", destructive = false, disabled, href, target, rel, icon, shortcut, className, onClick, children, ...props }, forwardedRef) {
	const ctx = React$1.useContext(DropdownContext);
	const itemClasses = cn("vibe-dropdown-item flex w-full items-center justify-start gap-2 rounded-md px-3 py-1.5 min-h-9 text-left text-sm font-normal transition-colors cursor-pointer focus:outline-none disabled:opacity-45 disabled:pointer-events-none", destructive || variant === "destructive" || typeof className === "string" && (className.includes("text-destructive") || className.includes("destructive")) ? "text-destructive hover:bg-destructive/10 hover:text-destructive focus-visible:bg-destructive/10 focus-visible:text-destructive active:bg-destructive/20" : "text-popover-foreground hover:bg-muted hover:text-foreground focus-visible:bg-muted focus-visible:text-foreground", disabled && "opacity-45 pointer-events-none", className);
	const content = /* @__PURE__ */ jsxs(Fragment, { children: [
		icon ? /* @__PURE__ */ jsx("span", {
			className: "size-4 shrink-0 text-current flex items-center justify-center",
			children: icon
		}) : null,
		icon !== void 0 || shortcut !== void 0 || typeof children === "string" || typeof children === "number" ? /* @__PURE__ */ jsx("span", {
			className: "flex-1 truncate",
			children
		}) : children,
		shortcut ? /* @__PURE__ */ jsx("span", {
			"aria-hidden": "true",
			className: "ml-auto font-mono text-[11px] text-muted-foreground",
			children: shortcut
		}) : null
	] });
	if (href) return /* @__PURE__ */ jsx("a", {
		ref: (node) => assignRef(forwardedRef, node),
		href: disabled ? void 0 : href,
		target,
		rel: rel ?? (target === "_blank" ? "noopener noreferrer" : void 0),
		role: "menuitem",
		"aria-disabled": disabled ? "true" : void 0,
		tabIndex: -1,
		onClick: (e) => {
			if (disabled) {
				e.preventDefault();
				return;
			}
			onClick?.(e);
			ctx?.setOpen(false);
		},
		className: itemClasses,
		children: content
	});
	return /* @__PURE__ */ jsx("button", {
		ref: (node) => assignRef(forwardedRef, node),
		type: "button",
		role: "menuitem",
		tabIndex: -1,
		disabled,
		onClick: (e) => {
			onClick?.(e);
			ctx?.setOpen(false);
		},
		className: itemClasses,
		...props,
		children: content
	});
});
DropdownItem.displayName = "DropdownItem";
var DropdownLabel = React$1.forwardRef(function DropdownLabel({ className, ...props }, ref) {
	return /* @__PURE__ */ jsx("div", {
		ref,
		className: cn("vibe-dropdown-label px-3 py-1.5 text-xs font-semibold text-muted-foreground uppercase tracking-wider select-none", className),
		...props
	});
});
DropdownLabel.displayName = "DropdownLabel";
var DropdownSeparator = React$1.forwardRef(function DropdownSeparator({ className, ...props }, ref) {
	return /* @__PURE__ */ jsx("hr", {
		ref,
		"aria-hidden": "true",
		className: cn("vibe-dropdown-divider h-px my-1 border-0 bg-border", className),
		...props
	});
});
DropdownSeparator.displayName = "DropdownSeparator";
var DropdownSubContext = React$1.createContext(null);
var DropdownSub = React$1.forwardRef(function DropdownSub({ label, defaultOpen = false, position = "absolute", align = "right", width = "48", className, children }, forwardedRef) {
	const parentCtx = React$1.useContext(DropdownContext);
	const subMenuId = `vibe-dropdown-sub-${React$1.useId()}`;
	const [subOpen, setSubOpen] = React$1.useState(defaultOpen);
	const triggerRef = React$1.useRef(null);
	const pendingSubFocusRef = React$1.useRef(false);
	const resolvedAlign = align === "left" ? "left" : "right";
	React$1.useEffect(() => {
		if (parentCtx && !parentCtx.open) {
			pendingSubFocusRef.current = false;
			setSubOpen(defaultOpen);
		}
	}, [parentCtx, defaultOpen]);
	const handleKeyDown = (e) => {
		if (parentCtx && !parentCtx.keyboard) return;
		if (e.key === "ArrowRight") {
			e.preventDefault();
			e.stopPropagation();
			pendingSubFocusRef.current = true;
			setSubOpen(true);
		} else if (e.key === "ArrowLeft") {
			e.preventDefault();
			e.stopPropagation();
			pendingSubFocusRef.current = false;
			setSubOpen(false);
			triggerRef.current?.focus();
		} else if (e.key === "Escape" && subOpen) {
			e.preventDefault();
			e.stopPropagation();
			pendingSubFocusRef.current = false;
			setSubOpen(false);
			triggerRef.current?.focus();
		}
	};
	const hasExplicitTrigger = React$1.Children.toArray(children).some((child) => React$1.isValidElement(child) && child.type === DropdownSubTrigger);
	return /* @__PURE__ */ jsx(DropdownSubContext.Provider, {
		value: {
			subOpen,
			setSubOpen,
			position,
			align: resolvedAlign,
			width,
			triggerRef,
			subMenuId,
			pendingSubFocusRef
		},
		children: /* @__PURE__ */ jsx("div", {
			ref: forwardedRef,
			onKeyDown: handleKeyDown,
			className: cn("vibe-dropdown-sub relative w-full", className),
			children: hasExplicitTrigger ? children : /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx(DropdownSubTrigger, { children: label }), /* @__PURE__ */ jsx(DropdownSubItems, {
				position,
				align: resolvedAlign,
				width,
				children
			})] })
		})
	});
});
DropdownSub.displayName = "DropdownSub";
var DropdownSubTrigger = React$1.forwardRef(function DropdownSubTrigger({ children, className, onClick, ...props }, forwardedRef) {
	const subCtx = React$1.useContext(DropdownSubContext);
	if (!subCtx) throw new Error("DropdownSubTrigger must be rendered inside <DropdownSub>.");
	return /* @__PURE__ */ jsxs("button", {
		ref: (node) => {
			subCtx.triggerRef.current = node;
			assignRef(forwardedRef, node);
		},
		type: "button",
		role: "menuitem",
		"aria-haspopup": "menu",
		"aria-expanded": subCtx.subOpen,
		"aria-controls": subCtx.subMenuId,
		tabIndex: -1,
		onClick: (e) => {
			e.stopPropagation();
			onClick?.(e);
			if (!e.defaultPrevented) {
				subCtx.pendingSubFocusRef.current = false;
				subCtx.setSubOpen((prev) => !prev);
			}
		},
		className: cn("vibe-dropdown-sub-trigger w-full flex items-center justify-between gap-2 rounded-md px-3 py-1.5 min-h-9 text-left text-sm font-normal text-foreground hover:bg-muted hover:text-foreground focus-visible:bg-muted focus-visible:text-foreground cursor-pointer transition-colors", className),
		...props,
		children: [/* @__PURE__ */ jsx("span", {
			className: "flex items-center gap-2 min-w-0 truncate",
			children
		}), /* @__PURE__ */ jsx("svg", {
			className: cn("size-4 shrink-0 text-muted-foreground transition-transform duration-200", subCtx.subOpen && "rotate-90"),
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
DropdownSubTrigger.displayName = "DropdownSubTrigger";
var DropdownSubItems = React$1.forwardRef(function DropdownSubItems({ position, align, width, className, children, onKeyDown, ...props }, forwardedRef) {
	const subCtx = React$1.useContext(DropdownSubContext);
	const parentCtx = React$1.useContext(DropdownContext);
	const menuRef = React$1.useRef(null);
	const innerMenuRef = React$1.useRef(null);
	const [dynamicPos, setDynamicPos] = React$1.useState("right");
	const resolvedPosition = position ?? subCtx?.position ?? "absolute";
	const resolvedAlign = align === "left" ? "left" : align === "right" ? "right" : subCtx?.align ?? "right";
	const resolvedWidth = width ?? subCtx?.width ?? "48";
	React$1.useLayoutEffect(() => {
		if (!subCtx?.subOpen || resolvedPosition !== "absolute") return;
		const menuEl = menuRef.current;
		if (!menuEl) return;
		const baseSide = resolvedAlign === "left" ? "left" : "right";
		setDynamicPos(baseSide);
		const rect = menuEl.getBoundingClientRect();
		if (baseSide === "right" && rect.right > window.innerWidth) {
			setDynamicPos("left");
			if (menuEl.getBoundingClientRect().left < 0) setDynamicPos("below");
		} else if (baseSide === "left" && rect.left < 0) setDynamicPos("below");
	}, [
		subCtx?.subOpen,
		resolvedPosition,
		resolvedAlign
	]);
	React$1.useEffect(() => {
		if (!subCtx?.subOpen || !subCtx.pendingSubFocusRef.current) return;
		subCtx.pendingSubFocusRef.current = false;
		getOwnMenuItems(innerMenuRef.current)[0]?.focus();
	}, [subCtx?.subOpen, subCtx]);
	React$1.useLayoutEffect(() => {
		const panel = menuRef.current;
		if (!subCtx?.subOpen || resolvedPosition !== "absolute" || !panel || !canAnimateElement(parentCtx?.animation)) return;
		panel.style.transformOrigin = dynamicPos === "left" ? "right top" : "left top";
		const ctrl = playManagedMotion(panel, {
			opacity: [.001, 1],
			scale: [.95, 1],
			x: [dynamicPos === "left" ? 6 : -6, 0]
		}, VibeMotion.SPRING.popover);
		return () => ctrl?.stop?.();
	}, [
		subCtx?.subOpen,
		resolvedPosition,
		dynamicPos,
		parentCtx?.animation
	]);
	if (!subCtx?.subOpen) return null;
	if (resolvedPosition === "tree") return /* @__PURE__ */ jsx("div", {
		ref: (node) => {
			menuRef.current = node;
			assignRef(forwardedRef, node);
		},
		className: cn("vibe-dropdown-sub-items relative w-full mt-1", className),
		children: /* @__PURE__ */ jsx("div", {
			ref: innerMenuRef,
			id: subCtx.subMenuId,
			role: "menu",
			"aria-orientation": "vertical",
			className: cn("pl-3 ml-3 flex flex-col gap-1", "[&>*]:relative [&>*:before]:content-[''] [&>*:before]:absolute [&>*:before]:top-0 [&>*:before]:-left-3 [&>*:before]:w-3 [&>*:before]:h-1/2 [&>*:before]:border-l [&>*:before]:border-b [&>*:before]:border-border [&>*:before]:rounded-bl-md [&>*:first-child:before]:-top-1 [&>*:first-child:before]:h-[calc(50%+0.25rem)] [&>*:not(:last-child):after]:content-[''] [&>*:not(:last-child):after]:absolute [&>*:not(:last-child):after]:top-0 [&>*:not(:last-child):after]:-left-3 [&>*:not(:last-child):after]:w-px [&>*:not(:last-child):after]:h-[calc(100%+0.25rem)] [&>*:not(:last-child):after]:bg-border"),
			onKeyDown: (e) => {
				onKeyDown?.(e);
				if (e.defaultPrevented || e.key === "ArrowLeft" || e.key === "Escape") return;
				handleMenuKeyDown(e, () => {
					subCtx.setSubOpen(false);
					parentCtx?.setOpen(false);
				});
			},
			...props,
			children
		})
	});
	return /* @__PURE__ */ jsx("div", {
		ref: (node) => {
			menuRef.current = node;
			assignRef(forwardedRef, node);
		},
		onKeyDown: (e) => {
			onKeyDown?.(e);
			if (e.defaultPrevented || e.key === "ArrowLeft" || e.key === "Escape") return;
			handleMenuKeyDown(e, () => {
				subCtx.setSubOpen(false);
				parentCtx?.setOpen(false);
			});
		},
		className: cn("vibe-dropdown-sub-items vibe-dropdown-sub-menu shadow-lg animate-vibe-fade-up", dynamicPos === "left" ? "absolute top-0 right-full mr-1 z-50" : dynamicPos === "below" ? "absolute top-0 left-0 mt-10 z-50" : "absolute top-0 left-full ml-1 z-50", resolveDropdownWidthClass(resolvedWidth) ?? "w-48", className),
		...props,
		children: /* @__PURE__ */ jsx("div", {
			ref: innerMenuRef,
			id: subCtx.subMenuId,
			className: "vibe-dropdown-sub-surface flex flex-col gap-0.5 shadow-sm p-1 bg-popover text-popover-foreground border border-border",
			role: "menu",
			"aria-orientation": "vertical",
			children
		})
	});
});
DropdownSubItems.displayName = "DropdownSubItems";
//#endregion
export { Dropdown, DropdownItem, DropdownLabel, DropdownMenu, DropdownSeparator, DropdownSub, DropdownSubItems, DropdownSubTrigger, DropdownTrigger, closeAllDropdowns, closeDropdown, handleMenuKeyDown, openDropdown, toggleDropdown };
