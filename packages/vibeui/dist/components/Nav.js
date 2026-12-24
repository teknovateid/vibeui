'use client';
import { cn } from "../lib/cn.js";
import { useSidebarMinified } from "../lib/sidebar-context.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
import { createPortal } from "react-dom";
//#region src/components/Nav.tsx
var NavContext = React$1.createContext({
	variant: "sidebar",
	density: "default",
	indicator: false,
	pinnable: false,
	maxPin: void 0,
	inGroup: false,
	pinLabel: "Pin",
	unpinLabel: "Unpin",
	pinnedIds: [],
	togglePin: () => {},
	pinnedEntries: []
});
function getNodeText(node) {
	if (typeof node === "string" || typeof node === "number") return String(node);
	if (Array.isArray(node)) return node.map(getNodeText).join("");
	if (React$1.isValidElement(node)) return getNodeText(node.props.children);
	return "";
}
function useNavMotionReady() {
	const [ready, setReady] = React$1.useState(false);
	React$1.useEffect(() => {
		setReady(true);
	}, []);
	return ready;
}
function NavChevron({ open, ready, className, strokeWidth = 1.5 }) {
	return /* @__PURE__ */ jsx("svg", {
		className: cn("vibe-nav-chevron shrink-0", ready && "is-ready", !open && "-rotate-90", className),
		viewBox: "0 0 24 24",
		fill: "none",
		stroke: "currentColor",
		strokeWidth,
		strokeLinecap: "round",
		strokeLinejoin: "round",
		"aria-hidden": "true",
		children: /* @__PURE__ */ jsx("path", { d: "M19 9l-7 6-7-6" })
	});
}
var MINIFIED_ITEM_CLASSES = "minified:w-11! minified:h-11! minified:px-0! minified:py-0! minified:justify-center! minified:mx-auto! minified:gap-0! minified:overflow-visible!";
function NavCollapsible({ id, open, ready, minifiedExpanded = false, wrapperClassName, className, children }) {
	const isMinified = useSidebarMinified();
	const effectiveOpen = open || Boolean(minifiedExpanded && isMinified);
	return /* @__PURE__ */ jsx("div", {
		id,
		"aria-hidden": !effectiveOpen,
		inert: !effectiveOpen ? true : void 0,
		className: cn("vibe-nav-collapsible", open && "is-open", ready && "is-ready", minifiedExpanded && "minified:grid-rows-[1fr]!", wrapperClassName),
		children: /* @__PURE__ */ jsx("div", {
			className: cn("vibe-nav-collapsible-inner", minifiedExpanded && "minified:overflow-visible"),
			children: /* @__PURE__ */ jsx("div", {
				className: cn("vibe-nav-collapsible-content", className),
				children
			})
		})
	});
}
var Nav = React$1.forwardRef(function Nav({ variant = "sidebar", density = "default", indicator = false, pinnable = false, maxPin, storageKey = "vibe-nav-pinned", pinLabel = "Pin", unpinLabel = "Unpin", className, children, ...props }, ref) {
	const [pinnedEntries, setPinnedEntries] = React$1.useState(() => {
		if (!pinnable || typeof window === "undefined") return [];
		try {
			const raw = window.localStorage.getItem(storageKey);
			const parsed = raw ? JSON.parse(raw) : [];
			return Array.isArray(parsed) ? parsed : [];
		} catch {
			return [];
		}
	});
	const togglePin = React$1.useCallback((entry) => {
		setPinnedEntries((prev) => {
			const exists = prev.some((p) => p.id === entry.id);
			let next;
			if (exists) next = prev.filter((p) => p.id !== entry.id);
			else {
				if (maxPin !== void 0 && prev.length >= maxPin) return prev;
				next = [...prev, {
					id: entry.id,
					label: entry.label,
					href: entry.href,
					active: entry.active
				}];
			}
			if (typeof window !== "undefined") try {
				window.localStorage.setItem(storageKey, JSON.stringify(next));
			} catch {}
			return next;
		});
	}, [maxPin, storageKey]);
	const pinnedIds = React$1.useMemo(() => pinnedEntries.map((p) => p.id), [pinnedEntries]);
	return /* @__PURE__ */ jsx(NavContext.Provider, {
		value: {
			variant,
			density,
			indicator,
			pinnable,
			maxPin,
			inGroup: false,
			pinLabel,
			unpinLabel,
			pinnedIds,
			togglePin,
			pinnedEntries
		},
		children: /* @__PURE__ */ jsx("nav", {
			ref,
			"aria-label": props["aria-label"] ?? (props["aria-labelledby"] ? void 0 : "Navigation"),
			className: cn("vibe-nav flex flex-col gap-1 w-full", variant && `vibe-nav-variant-${variant}`, `vibe-nav-density-${density}`, indicator && "vibe-nav-indicator", className),
			...props,
			children
		})
	});
});
Nav.displayName = "Nav";
var NavLabel = React$1.forwardRef(function NavLabel({ collapsible = false, defaultOpen = true, open: controlledOpen, onToggle, className, children, title, ...props }, ref) {
	const contentId = React$1.useId();
	const [uncontrolledOpen, setUncontrolledOpen] = React$1.useState(defaultOpen);
	const isOpen = controlledOpen !== void 0 ? controlledOpen : uncontrolledOpen;
	const ready = useNavMotionReady();
	if (!collapsible) return /* @__PURE__ */ jsx("div", {
		ref,
		className: cn("minified:hidden! px-2.5 pt-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground first:pt-1", className),
		...props,
		children: title ?? children
	});
	const handleClick = () => {
		const next = !isOpen;
		if (controlledOpen === void 0) setUncontrolledOpen(next);
		onToggle?.(next);
	};
	return /* @__PURE__ */ jsxs("div", {
		ref,
		className: cn("vibe-nav-label w-full flex flex-col pt-2 first:pt-0 minified:pt-0 minified:border-none", className),
		...props,
		children: [/* @__PURE__ */ jsxs("button", {
			type: "button",
			"aria-expanded": isOpen,
			"aria-controls": title && children ? contentId : void 0,
			onClick: handleClick,
			className: "minified:hidden! flex items-center gap-2 w-full py-1.5 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-sm transition-colors group/nav-label cursor-pointer select-none",
			children: [/* @__PURE__ */ jsx(NavChevron, {
				open: isOpen,
				ready,
				className: "size-3",
				strokeWidth: 1.75
			}), /* @__PURE__ */ jsx("span", {
				className: "truncate",
				children: title ?? children
			})]
		}), title && children ? /* @__PURE__ */ jsx(NavCollapsible, {
			id: contentId,
			open: isOpen,
			ready,
			minifiedExpanded: true,
			className: "flex flex-col gap-1 pt-0.5 pb-1",
			children
		}) : null]
	});
});
NavLabel.displayName = "NavLabel";
var NavGroup = React$1.forwardRef(function NavGroup({ title, icon, active = false, defaultOpen = false, open: controlledOpen, onOpenChange, variant: propVariant, density: propDensity, indicator: propIndicator, children, className, ...props }, ref) {
	const contentId = React$1.useId();
	const flyoutId = React$1.useId();
	const isMinified = useSidebarMinified();
	const [uncontrolledOpen, setUncontrolledOpen] = React$1.useState(defaultOpen || active);
	const open = controlledOpen !== void 0 ? controlledOpen : uncontrolledOpen;
	const ready = useNavMotionReady();
	const triggerRef = React$1.useRef(null);
	const flyoutRef = React$1.useRef(null);
	const closeTimerRef = React$1.useRef(null);
	const [flyoutOpen, setFlyoutOpen] = React$1.useState(false);
	const [flyoutPos, setFlyoutPos] = React$1.useState(null);
	const clearCloseTimer = React$1.useCallback(() => {
		if (closeTimerRef.current !== null) {
			window.clearTimeout(closeTimerRef.current);
			closeTimerRef.current = null;
		}
	}, []);
	const openFlyout = React$1.useCallback(() => {
		clearCloseTimer();
		const rect = triggerRef.current?.getBoundingClientRect();
		if (!rect) return;
		const top = Math.max(8, Math.min(rect.top, window.innerHeight - 280));
		if (rect.right + 200 <= window.innerWidth) setFlyoutPos({
			top,
			left: rect.right + 10
		});
		else setFlyoutPos({
			top,
			right: Math.max(8, window.innerWidth - rect.left + 10)
		});
		setFlyoutOpen(true);
	}, [clearCloseTimer]);
	const scheduleCloseFlyout = React$1.useCallback(() => {
		clearCloseTimer();
		closeTimerRef.current = window.setTimeout(() => {
			setFlyoutOpen(false);
		}, 150);
	}, [clearCloseTimer]);
	React$1.useEffect(() => {
		if (!isMinified && flyoutOpen) {
			clearCloseTimer();
			setFlyoutOpen(false);
		}
	}, [
		isMinified,
		flyoutOpen,
		clearCloseTimer
	]);
	React$1.useEffect(() => () => clearCloseTimer(), [clearCloseTimer]);
	React$1.useEffect(() => {
		if (!flyoutOpen) return;
		const onKeyDown = (ev) => {
			if (ev.key !== "Escape") return;
			ev.preventDefault();
			const returnFocus = Boolean(flyoutRef.current && document.activeElement && flyoutRef.current.contains(document.activeElement));
			clearCloseTimer();
			setFlyoutOpen(false);
			if (returnFocus) triggerRef.current?.focus();
		};
		const onPointerDown = (ev) => {
			const target = ev.target;
			if (target && (triggerRef.current?.contains(target) || flyoutRef.current?.contains(target))) return;
			clearCloseTimer();
			setFlyoutOpen(false);
		};
		const onScroll = (ev) => {
			const target = ev.target;
			if (target && flyoutRef.current?.contains(target)) return;
			clearCloseTimer();
			setFlyoutOpen(false);
		};
		window.addEventListener("keydown", onKeyDown);
		document.addEventListener("pointerdown", onPointerDown);
		window.addEventListener("scroll", onScroll, true);
		return () => {
			window.removeEventListener("keydown", onKeyDown);
			document.removeEventListener("pointerdown", onPointerDown);
			window.removeEventListener("scroll", onScroll, true);
		};
	}, [flyoutOpen, clearCloseTimer]);
	const toggleOpen = () => {
		const next = !open;
		if (controlledOpen === void 0) setUncontrolledOpen(next);
		onOpenChange?.(next);
	};
	const parentCtx = React$1.useContext(NavContext);
	const variant = propVariant ?? parentCtx.variant;
	const density = propDensity ?? parentCtx.density;
	const indicator = propIndicator ?? parentCtx.indicator;
	const hasIndicator = indicator || variant === "line";
	const pad = density === "compact" ? "min-h-8 px-2.5 py-1 text-xs" : density === "relaxed" ? "min-h-11 sm:min-h-10 px-4 sm:px-3.5 py-2.5 text-sm" : "min-h-10 sm:min-h-9 px-3.5 sm:px-3 py-2 text-sm";
	const activeGroupCls = {
		sidebar: "bg-nav-active-bg text-nav-active-fg font-semibold",
		primary: "bg-primary text-primary-foreground font-semibold shadow-xs",
		subtle: "bg-muted text-foreground font-semibold",
		line: "bg-transparent text-foreground font-semibold"
	};
	const inactiveGroupCls = {
		sidebar: "text-muted-foreground hover:bg-nav-hover-bg hover:text-nav-hover-fg",
		primary: "text-muted-foreground hover:bg-primary/10 hover:text-primary",
		subtle: "text-muted-foreground hover:bg-muted/80 hover:text-foreground",
		line: "text-muted-foreground hover:bg-nav-hover-bg hover:text-nav-hover-fg"
	};
	const groupCtxValue = React$1.useMemo(() => ({
		...parentCtx,
		variant,
		density,
		indicator,
		inGroup: true
	}), [
		parentCtx,
		variant,
		density,
		indicator
	]);
	return /* @__PURE__ */ jsxs("div", {
		ref,
		className: cn("vibe-nav-group vibe-nav-type-group w-full flex flex-col", active && "vibe-nav-group-active", className),
		...props,
		children: [
			/* @__PURE__ */ jsxs("button", {
				ref: triggerRef,
				type: "button",
				"aria-expanded": isMinified ? flyoutOpen : open,
				"aria-controls": isMinified ? flyoutOpen ? flyoutId : void 0 : contentId,
				onClick: () => {
					if (isMinified) if (flyoutOpen) {
						clearCloseTimer();
						setFlyoutOpen(false);
					} else openFlyout();
					else toggleOpen();
				},
				onMouseEnter: () => {
					if (isMinified) openFlyout();
				},
				onMouseLeave: () => {
					if (isMinified) scheduleCloseFlyout();
				},
				className: cn("vibe-nav-group-trigger group/nav-item flex w-full items-center justify-between gap-2 rounded-lg font-medium relative overflow-hidden cursor-pointer select-none outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors duration-200", pad, MINIFIED_ITEM_CLASSES, active ? cn("vibe-nav-item-active", activeGroupCls[variant], hasIndicator && "before:absolute before:left-0 before:top-1.5 before:bottom-1.5 before:w-1 before:rounded-r-sm before:bg-nav-indicator") : inactiveGroupCls[variant]),
				children: [/* @__PURE__ */ jsxs("span", {
					className: "flex items-center gap-3 min-w-0 minified:gap-0",
					children: [icon ? /* @__PURE__ */ jsx("span", {
						"aria-hidden": "true",
						className: cn("vibe-nav-pin-icon w-5 h-5 flex items-center justify-center shrink-0 transition-colors duration-200", active ? "text-current" : "text-muted-foreground group-hover/nav-item:text-foreground"),
						children: icon
					}) : null, /* @__PURE__ */ jsx("span", {
						className: cn("truncate", icon && "minified:sr-only"),
						children: title
					})]
				}), /* @__PURE__ */ jsx(NavChevron, {
					open,
					ready,
					className: cn("size-3.5 minified:hidden!", active ? "text-current" : "text-muted-foreground group-hover/nav-item:text-foreground")
				})]
			}),
			/* @__PURE__ */ jsx(NavContext.Provider, {
				value: groupCtxValue,
				children: /* @__PURE__ */ jsx(NavCollapsible, {
					id: contentId,
					open,
					ready,
					wrapperClassName: "minified:hidden!",
					className: "vibe-nav-group-content flex flex-col gap-1 pt-1",
					children
				})
			}),
			isMinified && flyoutOpen && flyoutPos && typeof document !== "undefined" ? createPortal(/* @__PURE__ */ jsx(NavFlyoutContext.Provider, {
				value: true,
				children: /* @__PURE__ */ jsx(NavContext.Provider, {
					value: groupCtxValue,
					children: /* @__PURE__ */ jsxs("div", {
						id: flyoutId,
						ref: flyoutRef,
						onMouseEnter: clearCloseTimer,
						onMouseLeave: scheduleCloseFlyout,
						onClick: (e) => {
							if (e.target?.closest("a[href]")) {
								clearCloseTimer();
								setFlyoutOpen(false);
							}
						},
						style: {
							top: flyoutPos.top,
							left: flyoutPos.left,
							right: flyoutPos.right
						},
						className: "vibe-nav-flyout fixed z-99999 min-w-40 w-max max-w-55 p-1.5 rounded-lg bg-popover text-popover-foreground border border-border shadow-xl flex flex-col gap-0.5",
						children: [/* @__PURE__ */ jsx("div", {
							className: "px-2.5 py-1.5 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground border-b border-border/60 mb-1",
							children: title
						}), children]
					})
				})
			}), document.body) : null
		]
	});
});
NavGroup.displayName = "NavGroup";
var NAV_BADGE_COLORS = {
	vibe: "bg-secondary text-secondary-foreground",
	secondary: "bg-secondary text-secondary-foreground",
	primary: "bg-primary/15 text-primary border border-primary/20",
	success: "bg-success/15 text-success border border-success/20",
	green: "bg-success/15 text-success border border-success/20",
	info: "bg-info/15 text-info border border-info/20",
	blue: "bg-info/15 text-info border border-info/20",
	warning: "bg-warning/15 text-warning border border-warning/20",
	yellow: "bg-warning/15 text-warning border border-warning/20",
	destructive: "bg-destructive/15 text-destructive border border-destructive/20",
	danger: "bg-destructive/15 text-destructive border border-destructive/20",
	red: "bg-destructive/15 text-destructive border border-destructive/20"
};
var NavPinnedSectionContext = React$1.createContext(false);
var NavFlyoutContext = React$1.createContext(false);
var NavItem = React$1.forwardRef(function NavItem({ href, active = false, icon, badge, badgeColor = "vibe", variant: propVariant, density: propDensity, indicator: propIndicator, pinnable: itemPinnable, pinId, renderLink, className, children, onMouseEnter, onMouseLeave, onFocus, onBlur, onClick, ...restProps }, ref) {
	const ctx = React$1.useContext(NavContext);
	const inPinnedSection = React$1.useContext(NavPinnedSectionContext);
	const inFlyout = React$1.useContext(NavFlyoutContext);
	const isMinified = useSidebarMinified();
	const variant = propVariant ?? ctx.variant;
	const density = propDensity ?? ctx.density;
	const indicator = propIndicator ?? ctx.indicator;
	const { pinnable: navPinnable, inGroup, pinLabel, unpinLabel, pinnedIds, togglePin } = ctx;
	const pad = density === "compact" ? "min-h-8 px-2.5 py-1 text-xs" : density === "relaxed" ? "min-h-11 sm:min-h-10 px-4 sm:px-3.5 py-2.5 text-sm" : "min-h-10 sm:min-h-9 px-3.5 sm:px-3 py-2 text-sm";
	const hasIndicator = indicator || variant === "line";
	const showPin = Boolean(itemPinnable !== void 0 ? itemPinnable : navPinnable && !inGroup);
	const labelText = getNodeText(children).trim();
	const resolvedPinId = pinId ?? href ?? labelText;
	const isPinned = resolvedPinId ? pinnedIds.includes(resolvedPinId) : false;
	const showMinifiedTooltip = isMinified && !inGroup && !inFlyout && Boolean(labelText);
	const tooltipTimerRef = React$1.useRef(null);
	const [tooltipOpen, setTooltipOpen] = React$1.useState(false);
	const [tooltipPos, setTooltipPos] = React$1.useState(null);
	const clearTooltipTimer = React$1.useCallback(() => {
		if (tooltipTimerRef.current !== null) {
			window.clearTimeout(tooltipTimerRef.current);
			tooltipTimerRef.current = null;
		}
	}, []);
	const closeTooltipNow = React$1.useCallback(() => {
		clearTooltipTimer();
		setTooltipOpen(false);
	}, [clearTooltipTimer]);
	const openTooltip = React$1.useCallback((el) => {
		clearTooltipTimer();
		const rect = el.getBoundingClientRect();
		const top = rect.top + rect.height / 2;
		if (rect.right + 160 <= window.innerWidth) setTooltipPos({
			top,
			left: rect.right + 10
		});
		else setTooltipPos({
			top,
			right: Math.max(8, window.innerWidth - rect.left + 10)
		});
		setTooltipOpen(true);
	}, [clearTooltipTimer]);
	const scheduleCloseTooltip = React$1.useCallback(() => {
		clearTooltipTimer();
		tooltipTimerRef.current = window.setTimeout(() => {
			setTooltipOpen(false);
		}, 120);
	}, [clearTooltipTimer]);
	React$1.useEffect(() => {
		if (!showMinifiedTooltip && tooltipOpen) closeTooltipNow();
	}, [
		showMinifiedTooltip,
		tooltipOpen,
		closeTooltipNow
	]);
	React$1.useEffect(() => () => clearTooltipTimer(), [clearTooltipTimer]);
	React$1.useEffect(() => {
		if (!tooltipOpen) return;
		const onKeyDown = (ev) => {
			if (ev.key === "Escape") closeTooltipNow();
		};
		const onScroll = () => {
			closeTooltipNow();
		};
		window.addEventListener("keydown", onKeyDown);
		window.addEventListener("scroll", onScroll, true);
		return () => {
			window.removeEventListener("keydown", onKeyDown);
			window.removeEventListener("scroll", onScroll, true);
		};
	}, [tooltipOpen, closeTooltipNow]);
	const activeClasses = {
		sidebar: "bg-nav-active-bg text-nav-active-fg font-semibold",
		primary: "bg-primary text-primary-foreground font-semibold shadow-xs",
		subtle: "bg-muted text-foreground font-semibold",
		line: "bg-transparent text-foreground font-semibold"
	};
	const inactiveClasses = {
		sidebar: "text-muted-foreground hover:bg-nav-hover-bg hover:text-nav-hover-fg",
		primary: "text-muted-foreground hover:bg-primary/10 hover:text-primary",
		subtle: "text-muted-foreground hover:bg-muted/80 hover:text-foreground",
		line: "text-muted-foreground hover:bg-nav-hover-bg hover:text-nav-hover-fg"
	};
	const isPinnableRow = Boolean(showPin && resolvedPinId);
	const pillClass = cn("vibe-nav-item vibe-nav-type-item group/nav-item relative flex items-center rounded-lg transition-colors duration-200 font-medium w-full", isPinnableRow ? "gap-2 has-[>a:focus-visible]:outline-none has-[>a:focus-visible]:ring-2 has-[>a:focus-visible]:ring-ring" : "gap-3 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring", `vibe-nav-variant-${variant}`, `vibe-nav-density-${density}`, hasIndicator && "vibe-nav-indicator", pad, !inFlyout && MINIFIED_ITEM_CLASSES, active ? cn("vibe-nav-item-active font-semibold", activeClasses[variant], hasIndicator && "before:content-[\"\"] before:absolute before:left-0 before:top-1.5 before:bottom-1.5 before:w-1 before:rounded-r-sm before:bg-nav-indicator") : inactiveClasses[variant], className);
	const linkClass = isPinnableRow ? cn("flex-1 min-w-0 flex items-center gap-3 text-inherit cursor-pointer focus-visible:outline-none after:content-[\"\"] after:absolute after:inset-0 after:rounded-[inherit]", !inFlyout && "minified:flex-none! minified:justify-center! minified:gap-0!") : pillClass;
	const content = /* @__PURE__ */ jsxs(Fragment, { children: [
		icon ? /* @__PURE__ */ jsx("span", {
			"aria-hidden": "true",
			className: cn("vibe-nav-pin-icon shrink-0 flex items-center justify-center w-5 h-5 transition-colors duration-200", active ? "text-current" : "text-muted-foreground group-hover/nav-item:text-foreground"),
			children: icon
		}) : null,
		/* @__PURE__ */ jsx("span", {
			className: cn("flex-1 min-w-0 truncate", !inFlyout && icon && "minified:sr-only"),
			children
		}),
		badge ? /* @__PURE__ */ jsx("span", {
			className: cn("ml-auto flex items-center gap-2 shrink-0", !inFlyout && "minified:hidden!"),
			children: /* @__PURE__ */ jsx("span", {
				className: cn("inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-semibold rounded-sm leading-none", NAV_BADGE_COLORS[badgeColor] ?? NAV_BADGE_COLORS.vibe),
				children: badge
			})
		}) : null
	] });
	const handleAnchorClick = (e) => {
		if (tooltipOpen) closeTooltipNow();
		onClick?.(e);
	};
	const handleAnchorMouseEnter = (e) => {
		if (showMinifiedTooltip) openTooltip(e.currentTarget);
		onMouseEnter?.(e);
	};
	const handleAnchorMouseLeave = (e) => {
		if (showMinifiedTooltip) scheduleCloseTooltip();
		onMouseLeave?.(e);
	};
	const handleAnchorFocus = (e) => {
		if (showMinifiedTooltip) openTooltip(e.currentTarget);
		onFocus?.(e);
	};
	const handleAnchorBlur = (e) => {
		if (showMinifiedTooltip) closeTooltipNow();
		onBlur?.(e);
	};
	const linkElement = renderLink ? /* @__PURE__ */ jsx(Fragment, { children: renderLink({
		href,
		className: linkClass,
		children: content,
		"aria-current": active ? "page" : void 0
	}) }) : /* @__PURE__ */ jsx("a", {
		ref,
		href: href ?? "#",
		"aria-current": active ? "page" : void 0,
		className: linkClass,
		onClick: handleAnchorClick,
		onMouseEnter: isPinnableRow ? onMouseEnter : handleAnchorMouseEnter,
		onMouseLeave: isPinnableRow ? onMouseLeave : handleAnchorMouseLeave,
		onFocus: isPinnableRow ? onFocus : handleAnchorFocus,
		onBlur: isPinnableRow ? onBlur : handleAnchorBlur,
		...restProps,
		children: content
	});
	const tooltipPortal = showMinifiedTooltip && tooltipOpen && tooltipPos && typeof document !== "undefined" ? createPortal(/* @__PURE__ */ jsx("div", {
		"aria-hidden": "true",
		onMouseEnter: clearTooltipTimer,
		onMouseLeave: scheduleCloseTooltip,
		style: {
			top: tooltipPos.top,
			left: tooltipPos.left,
			right: tooltipPos.right
		},
		className: "vibe-nav-tooltip fixed pointer-events-auto z-99999 -translate-y-1/2 px-2.5 py-1.5 rounded-lg bg-popover text-popover-foreground border border-border text-xs font-medium shadow-xl whitespace-nowrap flex items-center gap-1.5",
		children: labelText
	}), document.body) : null;
	if (isPinnableRow) return /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsxs("div", {
		className: pillClass,
		onMouseEnter: (e) => {
			if (showMinifiedTooltip) openTooltip(e.currentTarget);
		},
		onMouseLeave: () => {
			if (showMinifiedTooltip) scheduleCloseTooltip();
		},
		onFocus: (e) => {
			if (showMinifiedTooltip) openTooltip(e.currentTarget);
		},
		onBlur: (e) => {
			if (showMinifiedTooltip && !e.currentTarget.contains(e.relatedTarget)) closeTooltipNow();
		},
		onClick: () => {
			if (tooltipOpen) closeTooltipNow();
		},
		children: [linkElement, /* @__PURE__ */ jsxs("button", {
			type: "button",
			onClick: (e) => {
				e.stopPropagation();
				togglePin({
					id: resolvedPinId,
					label: labelText || resolvedPinId,
					href,
					active
				});
			},
			"aria-pressed": isPinned,
			"aria-label": isPinned ? `${unpinLabel} ${labelText || resolvedPinId}` : `${pinLabel} ${labelText || resolvedPinId}`,
			title: isPinned ? unpinLabel : pinLabel,
			className: cn("vibe-nav-pin-btn group/pin relative z-10 -my-0.5 shrink-0 inline-flex size-6 items-center justify-center rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-[opacity,color,background-color,transform] duration-200 active:scale-90 cursor-pointer", !inFlyout && "minified:hidden!", active && variant === "primary" ? "text-primary-foreground/80 hover:text-primary-foreground hover:bg-primary-foreground/15" : "hover:bg-muted text-muted-foreground hover:text-foreground", isPinned && !inPinnedSection ? cn("is-pinned opacity-100", !(active && variant === "primary") && "text-foreground") : "opacity-100 lg:opacity-0 lg:group-hover/nav-item:opacity-100 focus-visible:opacity-100"),
			children: [
				/* @__PURE__ */ jsx("svg", {
					className: cn("size-3 pointer-events-none absolute inset-0 m-auto transition-[opacity,transform] duration-200 motion-reduce:transition-opacity", isPinned && !inPinnedSection ? "opacity-100 scale-100 rotate-0 group-hover/nav-item:opacity-0 group-hover/nav-item:scale-75 group-focus-visible/pin:opacity-0 group-focus-visible/pin:scale-75" : "opacity-0 scale-75 -rotate-12"),
					viewBox: "0 0 24 24",
					fill: "currentColor",
					"aria-hidden": "true",
					children: /* @__PURE__ */ jsx("path", { d: "M19.184 7.805l-2.965-2.967C14.192 2.809 13.18 1.795 12.09 2.035c-1.088.24-1.581 1.586-2.568 4.28L8.854 8.138c-.263.718-.395 1.077-.632 1.355a2.5 2.5 0 0 1-.36.331c-.296.213-.664.315-1.4.518-1.661.458-2.492.687-2.804 1.23-.136.235-.206.502-.204.773.004.627.613 1.236 1.83 2.455l1.415 1.416-4.476 4.48a.75.75 0 1 0 1.079 1.08l4.476-4.48 1.466 1.467c1.225 1.227 1.838 1.84 2.469 1.841.266 0 .527-.069.758-.201.548-.312.778-1.149 1.238-2.821.202-.735.304-1.103.516-1.399.093-.13.201-.248.322-.352.275-.239.632-.373 1.345-.641l1.844-.693c2.664-1.001 3.996-1.501 4.23-2.587.235-1.085-.77-2.092-2.783-4.106Z" })
				}),
				/* @__PURE__ */ jsxs("svg", {
					className: cn("size-3 pointer-events-none absolute inset-0 m-auto transition-[opacity,transform] duration-200 motion-reduce:transition-opacity", isPinned ? inPinnedSection ? "opacity-100 scale-100 rotate-0" : "opacity-0 scale-75 rotate-12 group-hover/nav-item:opacity-100 group-hover/nav-item:scale-100 group-hover/nav-item:rotate-0 group-focus-visible/pin:opacity-100 group-focus-visible/pin:scale-100 group-focus-visible/pin:rotate-0" : "opacity-0 scale-75 rotate-12"),
					viewBox: "0 0 24 24",
					fill: "none",
					stroke: "currentColor",
					strokeWidth: 1.5,
					strokeLinecap: "round",
					strokeLinejoin: "round",
					"aria-hidden": "true",
					children: [/* @__PURE__ */ jsx("path", { d: "M2 22l4.653-4.658M19.072 8.036L15.99 4.95C13.882 2.84 12.829 1.786 11.697 2.036c-1.131.25-1.644 1.65-2.67 4.45L8.332 8.382c-.273.746-.41 1.12-.656 1.408a2.5 2.5 0 0 1-.374.345c-.308.222-.69.327-1.457.538-1.726.476-2.589.714-2.914 1.279a1.5 1.5 0 0 0-.212.803c.004.652.637 1.286 1.903 2.553l4.117 4.12c1.274 1.276 1.911 1.914 2.567 1.915a1.5 1.5 0 0 0 .788-.208c.57-.325.809-1.195 1.288-2.934.21-.764.315-1.147.536-1.455.097-.134.209-.257.334-.366.286-.248.657-.387 1.399-.666l1.917-.72c2.77-1.04 4.154-1.56 4.398-2.69.244-1.128-.802-2.175-2.894-4.269Z" }), /* @__PURE__ */ jsx("path", { d: "M4 4l16 16" })]
				}),
				/* @__PURE__ */ jsx("svg", {
					className: cn("size-3 pointer-events-none absolute inset-0 m-auto transition-[opacity,transform] duration-200 motion-reduce:transition-opacity", !isPinned ? "opacity-100 scale-100 rotate-0" : "opacity-0 scale-75 -rotate-12"),
					viewBox: "0 0 24 24",
					fill: "none",
					stroke: "currentColor",
					strokeWidth: 1.5,
					strokeLinecap: "round",
					strokeLinejoin: "round",
					"aria-hidden": "true",
					children: /* @__PURE__ */ jsx("path", { d: "M2 22l4.653-4.658M19.072 8.036L15.99 4.95C13.882 2.84 12.829 1.786 11.697 2.036c-1.131.25-1.644 1.65-2.67 4.45L8.332 8.382c-.273.746-.41 1.12-.656 1.408a2.5 2.5 0 0 1-.374.345c-.308.222-.69.327-1.457.538-1.726.476-2.589.714-2.914 1.279a1.5 1.5 0 0 0-.212.803c.004.652.637 1.286 1.903 2.553l4.117 4.12c1.274 1.276 1.911 1.914 2.567 1.915a1.5 1.5 0 0 0 .788-.208c.57-.325.809-1.195 1.288-2.934.21-.764.315-1.147.536-1.455.097-.134.209-.257.334-.366.286-.248.657-.387 1.399-.666l1.917-.72c2.77-1.04 4.154-1.56 4.398-2.69.244-1.128-.802-2.175-2.894-4.269Z" })
				})
			]
		})]
	}), tooltipPortal] });
	if (renderLink && showMinifiedTooltip) return /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx("div", {
		className: "w-full",
		onMouseEnter: (e) => {
			const targetEl = e.currentTarget.firstElementChild ?? e.currentTarget;
			openTooltip(targetEl);
		},
		onMouseLeave: scheduleCloseTooltip,
		onFocus: (e) => {
			const targetEl = e.currentTarget.firstElementChild ?? e.currentTarget;
			openTooltip(targetEl);
		},
		onBlur: (e) => {
			if (!e.currentTarget.contains(e.relatedTarget)) closeTooltipNow();
		},
		onClick: () => {
			if (tooltipOpen) closeTooltipNow();
		},
		children: linkElement
	}), tooltipPortal] });
	return /* @__PURE__ */ jsxs(Fragment, { children: [linkElement, tooltipPortal] });
});
NavItem.displayName = "NavItem";
var NavPinned = React$1.forwardRef(function NavPinned({ title = "Pinned", defaultOpen = true, items, onItemSelect, resolveEntry, renderLink, className, children, ...props }, ref) {
	const contentId = React$1.useId();
	const ctx = React$1.useContext(NavContext);
	const [open, setOpen] = React$1.useState(defaultOpen);
	const ready = useNavMotionReady();
	const rawEntries = items ?? ctx.pinnedEntries;
	const entries = React$1.useMemo(() => resolveEntry ? rawEntries.map((entry) => resolveEntry(entry)) : rawEntries, [rawEntries, resolveEntry]);
	if (entries.length === 0 && !children) return null;
	return /* @__PURE__ */ jsxs("div", {
		ref,
		className: cn("vibe-nav-pinned vibe-nav-pinned-container w-full flex flex-col minified:border-none", ready && "is-ready", className),
		...props,
		children: [/* @__PURE__ */ jsxs("button", {
			type: "button",
			"aria-expanded": open,
			"aria-controls": contentId,
			onClick: () => setOpen((o) => !o),
			className: "minified:hidden! flex items-center justify-between gap-2 w-full py-1.5 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-sm transition-colors duration-200 group/nav-label cursor-pointer select-none",
			children: [/* @__PURE__ */ jsxs("span", {
				className: "flex items-center gap-2 min-w-0",
				children: [/* @__PURE__ */ jsx(NavChevron, {
					open,
					ready,
					className: "size-3",
					strokeWidth: 1.75
				}), /* @__PURE__ */ jsx("span", {
					className: "truncate",
					children: title
				})]
			}), ctx.maxPin ? /* @__PURE__ */ jsxs("span", {
				className: "font-normal normal-case tracking-normal text-muted-foreground mr-2 tabular-nums",
				children: [
					entries.length,
					" / ",
					ctx.maxPin
				]
			}) : null]
		}), /* @__PURE__ */ jsx(NavPinnedSectionContext.Provider, {
			value: true,
			children: /* @__PURE__ */ jsx(NavCollapsible, {
				id: contentId,
				open,
				ready,
				minifiedExpanded: true,
				className: cn("vibe-nav-pinned-items flex flex-col gap-1 pt-0.5 pb-1", ready && "is-ready"),
				children: children ?? entries.map((entry) => /* @__PURE__ */ jsx(NavItem, {
					href: entry.href,
					active: entry.active,
					icon: entry.icon,
					pinnable: ctx.pinnable,
					pinId: entry.id,
					renderLink,
					onClick: (e) => {
						if (onItemSelect) {
							e.preventDefault();
							onItemSelect(entry);
						}
					},
					children: entry.label
				}, entry.id))
			})
		})]
	});
});
NavPinned.displayName = "NavPinned";
var NavHistory = React$1.forwardRef(function NavHistory({ title = "Recent", defaultOpen = true, limit = 10, storageKey = "vibe-page-history", items: itemsProp, currentUrl, onClear, onRemoveItem, onSelect, className, ...props }, ref) {
	const contentId = React$1.useId();
	const [open, setOpen] = React$1.useState(defaultOpen);
	const ready = useNavMotionReady();
	const [stored, setStored] = React$1.useState(() => {
		if (itemsProp) return itemsProp;
		if (typeof window === "undefined") return [];
		try {
			const raw = window.localStorage.getItem(storageKey);
			const parsed = raw ? JSON.parse(raw) : [];
			return Array.isArray(parsed) ? parsed.slice(0, limit) : [];
		} catch {
			return [];
		}
	});
	React$1.useEffect(() => {
		if (itemsProp || typeof window === "undefined") return;
		const onStorage = (e) => {
			if (e.key !== storageKey) return;
			try {
				const parsed = e.newValue ? JSON.parse(e.newValue) : [];
				setStored(Array.isArray(parsed) ? parsed.slice(0, limit) : []);
			} catch {
				setStored([]);
			}
		};
		window.addEventListener("storage", onStorage);
		return () => window.removeEventListener("storage", onStorage);
	}, [
		itemsProp,
		limit,
		storageKey
	]);
	const entries = itemsProp ?? stored;
	if (entries.length === 0) return null;
	const resolvedCurrentUrl = currentUrl ?? (typeof window !== "undefined" ? window.location.pathname + window.location.search : "");
	const handleClear = () => {
		if (typeof window !== "undefined") try {
			window.localStorage.removeItem(storageKey);
		} catch {}
		setStored([]);
		onClear?.();
	};
	const handleRemoveItem = (entry) => {
		const next = entries.filter((item) => item.url !== entry.url);
		if (typeof window !== "undefined") try {
			window.localStorage.setItem(storageKey, JSON.stringify(next));
		} catch {}
		if (itemsProp === void 0) setStored(next);
		onRemoveItem?.(entry);
	};
	return /* @__PURE__ */ jsxs("div", {
		ref,
		className: cn("vibe-nav-history vibe-nav-history-container w-full flex flex-col minified:border-none", className),
		...props,
		children: [/* @__PURE__ */ jsxs("div", {
			className: "minified:hidden! flex items-center justify-between gap-2 py-1.5",
			children: [/* @__PURE__ */ jsxs("button", {
				type: "button",
				"aria-expanded": open,
				"aria-controls": contentId,
				onClick: () => setOpen((o) => !o),
				className: "flex items-center gap-2 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-sm transition-colors cursor-pointer select-none min-w-0",
				children: [
					/* @__PURE__ */ jsx(NavChevron, {
						open,
						ready,
						className: "size-3",
						strokeWidth: 1.75
					}),
					/* @__PURE__ */ jsxs("svg", {
						className: "size-3 shrink-0 opacity-75",
						viewBox: "0 0 24 24",
						fill: "none",
						stroke: "currentColor",
						strokeWidth: "1.75",
						"aria-hidden": "true",
						children: [/* @__PURE__ */ jsx("circle", {
							cx: "12",
							cy: "12",
							r: "9"
						}), /* @__PURE__ */ jsx("path", { d: "M12 7v5l3 2" })]
					}),
					/* @__PURE__ */ jsx("span", {
						className: "truncate",
						children: title
					})
				]
			}), /* @__PURE__ */ jsxs("div", {
				className: "flex items-center gap-1.5 shrink-0",
				children: [/* @__PURE__ */ jsxs("span", {
					className: "text-[11px] font-normal tabular-nums text-muted-foreground",
					children: [
						entries.length,
						" / ",
						limit
					]
				}), /* @__PURE__ */ jsx("button", {
					type: "button",
					onClick: handleClear,
					"aria-label": "Clear history",
					title: "Clear history",
					className: "inline-flex size-6 items-center justify-center rounded-sm text-muted-foreground hover:text-destructive hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer",
					children: /* @__PURE__ */ jsx("svg", {
						className: "size-3.5",
						viewBox: "0 0 24 24",
						fill: "none",
						stroke: "currentColor",
						strokeWidth: "1.75",
						"aria-hidden": "true",
						children: /* @__PURE__ */ jsx("path", { d: "M3 6h18M8 6V4h8v2M6 6v14a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V6" })
					})
				})]
			})]
		}), /* @__PURE__ */ jsx(NavCollapsible, {
			id: contentId,
			open,
			ready,
			minifiedExpanded: true,
			className: "flex flex-col gap-0.5 pt-0.5 pb-1",
			children: entries.slice(0, limit).map((item) => {
				const isActive = resolvedCurrentUrl === item.url;
				return /* @__PURE__ */ jsxs("div", {
					className: "group/hist relative flex items-center gap-1 rounded-md",
					children: [/* @__PURE__ */ jsx(NavItem, {
						href: item.url,
						active: isActive,
						density: "compact",
						icon: /* @__PURE__ */ jsxs("svg", {
							className: "size-4",
							viewBox: "0 0 24 24",
							fill: "none",
							stroke: "currentColor",
							strokeWidth: 1.5,
							strokeLinecap: "round",
							strokeLinejoin: "round",
							"aria-hidden": "true",
							children: [/* @__PURE__ */ jsx("circle", {
								cx: "12",
								cy: "12",
								r: "10"
							}), /* @__PURE__ */ jsx("path", { d: "M12 6v6l4 2" })]
						}),
						className: "flex-1 min-w-0",
						onClick: (e) => {
							if (onSelect) {
								e.preventDefault();
								onSelect(item);
							}
						},
						children: item.title
					}), /* @__PURE__ */ jsx("button", {
						type: "button",
						onClick: () => handleRemoveItem(item),
						"aria-label": `Remove ${item.title} from history`,
						title: "Remove from history",
						className: "minified:hidden! vibe-nav-history-delete shrink-0 inline-flex size-6 items-center justify-center rounded text-muted-foreground hover:text-foreground hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring opacity-0 pointer-events-none group-hover/hist:opacity-100 group-hover/hist:pointer-events-auto group-focus-within/hist:opacity-100 group-focus-within/hist:pointer-events-auto focus-visible:opacity-100 focus-visible:pointer-events-auto [@media(hover:none)]:opacity-100 [@media(hover:none)]:pointer-events-auto transition-opacity cursor-pointer",
						children: /* @__PURE__ */ jsx("svg", {
							className: "size-3.5",
							viewBox: "0 0 24 24",
							fill: "none",
							stroke: "currentColor",
							strokeWidth: "1.75",
							"aria-hidden": "true",
							children: /* @__PURE__ */ jsx("path", { d: "M18 6 6 18M6 6l12 12" })
						})
					})]
				}, item.url);
			})
		})]
	});
});
NavHistory.displayName = "NavHistory";
//#endregion
export { Nav, NavGroup, NavHistory, NavItem, NavLabel, NavPinned };
