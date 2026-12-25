'use client';
import { cn } from "../lib/cn.js";
import { useVibeTheme } from "../hooks/useVibeTheme.js";
import { Button } from "../components/Button.js";
import { usePageMotion } from "../lib/motion.js";
import { useResizableSize } from "../hooks/useResizableSize.js";
import { Sheet, SheetResizeHandle } from "../components/Sheet.js";
import { SidebarMinifiedContext } from "../lib/sidebar-context.js";
import { Nav, NavGroup, NavItem, NavLabel } from "../components/Nav.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/layouts/SidebarLayout.tsx
function DefaultBrandMiniEmblem({ className }) {
	return /* @__PURE__ */ jsx("div", {
		className: cn("flex items-center justify-center size-8 rounded-md p-1.5 bg-card dark:bg-muted border border-border/80 dark:border-transparent shadow-2xs text-foreground shrink-0", className),
		"aria-label": "Vibe UI",
		children: /* @__PURE__ */ jsx("svg", {
			className: "size-full",
			viewBox: "0 0 24 24",
			fill: "none",
			"aria-hidden": "true",
			children: /* @__PURE__ */ jsx("path", {
				d: "M4.5 5.5 12 19l7.5-13.5h-4L12 12.2 8.5 5.5h-4Z",
				fill: "currentColor"
			})
		})
	});
}
function isEditableKeyTarget(target) {
	if (!(target instanceof Element)) return false;
	return target instanceof HTMLElement && target.isContentEditable || Boolean(target.closest("input, textarea, select, [contenteditable=\"true\"], .tox-tinymce"));
}
function hasActiveNavBranch(item) {
	if (item.active) return true;
	return Boolean(item.children?.some(hasActiveNavBranch));
}
var SidebarLayout = React$1.forwardRef(function SidebarLayout({ brand, brandMini, groups = [], shell = "inset", sidebarPosition = "left", sidebarHeaderExtra, sidebarContent, headerStart, headerCenter, headerContent, headerActions, subHeader, footer, sidebarFooter, frameOverlays, skipToContent = true, mainContentId = "vibe-main-content", mainScrollId = "docs-main-scroll", skipToContentLabel = "Skip to content", collapsible = false, behavior = "collapsible", resizable = true, persist = false, sidebarId, defaultSize = 260, minSize = 150, maxSize = 420, minifiedSize = 76, collapsed: controlledCollapsed, defaultCollapsed = false, onCollapsedChange, containerMaxWidth, showThemeToggle = true, labels, renderLink, className, headerClassName, mainClassName, children }, ref) {
	const reactId = React$1.useId();
	const drawerId = sidebarId ?? `vibe-sidebar-${reactId}`;
	const storageKey = persist ? `vibe-layout:${drawerId}` : null;
	const [mobileOpen, setMobileOpen] = React$1.useState(false);
	const [uncontrolledCollapsed, setUncontrolledCollapsed] = React$1.useState(() => {
		if (!storageKey || typeof window === "undefined") return defaultCollapsed;
		try {
			const raw = window.localStorage.getItem(storageKey);
			const parsed = raw ? JSON.parse(raw) : null;
			return typeof parsed?.collapsed === "boolean" ? parsed.collapsed : defaultCollapsed;
		} catch {
			return defaultCollapsed;
		}
	});
	const [sidebarWidth, setSidebarWidth] = React$1.useState(() => {
		if (!storageKey || typeof window === "undefined") return defaultSize;
		try {
			const raw = window.localStorage.getItem(storageKey);
			const parsed = raw ? JSON.parse(raw) : null;
			return typeof parsed?.width === "number" ? Math.max(minSize, Math.min(maxSize, parsed.width)) : defaultSize;
		} catch {
			return defaultSize;
		}
	});
	const { isDark, toggle } = useVibeTheme();
	const isInset = shell === "inset";
	const isFloating = shell === "floating";
	const isFramed = isInset || isFloating;
	const isRightSidebar = sidebarPosition === "right";
	const rootRef = React$1.useRef(null);
	const shellFrameRef = React$1.useRef(null);
	const scrollMainRef = React$1.useRef(null);
	const setRootRef = React$1.useCallback((node) => {
		rootRef.current = node;
		if (typeof ref === "function") ref(node);
		else if (ref) ref.current = node;
	}, [ref]);
	React$1.useEffect(() => {
		const root = rootRef.current;
		if (!root) return;
		if (!isFramed) {
			root.style.removeProperty("--vibe-scrollbar-width");
			return;
		}
		const frame = shellFrameRef.current;
		const scrollEl = scrollMainRef.current;
		if (!frame || !scrollEl) {
			root.style.removeProperty("--vibe-scrollbar-width");
			return;
		}
		const update = () => {
			const sbWidth = Math.abs(frame.getBoundingClientRect().right - scrollEl.getBoundingClientRect().right) < 2 ? Math.max(0, scrollEl.offsetWidth - scrollEl.clientWidth) : 0;
			root.style.setProperty("--vibe-scrollbar-width", `${sbWidth}px`);
		};
		update();
		if (typeof ResizeObserver !== "undefined") {
			const ro = new ResizeObserver(update);
			ro.observe(scrollEl);
			if (scrollEl.firstElementChild) ro.observe(scrollEl.firstElementChild);
			return () => ro.disconnect();
		}
		window.addEventListener("resize", update, { passive: true });
		return () => window.removeEventListener("resize", update);
	}, [isFramed, isRightSidebar]);
	const isCollapsed = controlledCollapsed !== void 0 ? controlledCollapsed : uncontrolledCollapsed;
	const isMinified = isCollapsed && behavior === "minify";
	const isHiddenCollapsed = isCollapsed && behavior !== "minify";
	React$1.useEffect(() => {
		if (!storageKey || typeof window === "undefined") return;
		try {
			window.localStorage.setItem(storageKey, JSON.stringify({
				collapsed: isCollapsed,
				width: sidebarWidth
			}));
		} catch {}
	}, [
		isCollapsed,
		sidebarWidth,
		storageKey
	]);
	const setCollapsedState = React$1.useCallback((next) => {
		if (controlledCollapsed === void 0) setUncontrolledCollapsed(next);
		onCollapsedChange?.(next);
	}, [controlledCollapsed, onCollapsedChange]);
	const toggleCollapsed = React$1.useCallback(() => {
		if (behavior === "static") return;
		setCollapsedState(!isCollapsed);
	}, [
		behavior,
		isCollapsed,
		setCollapsedState
	]);
	const mainMotionRef = React$1.useRef(null);
	usePageMotion(mainMotionRef);
	React$1.useEffect(() => {
		if (!collapsible || behavior === "static" || typeof document === "undefined") return;
		const onKeyDown = (e) => {
			if (!(e.metaKey || e.ctrlKey) || e.altKey || e.shiftKey) return;
			if (e.key.toLowerCase() !== "b") return;
			if (isEditableKeyTarget(e.target)) return;
			e.preventDefault();
			toggleCollapsed();
		};
		document.addEventListener("keydown", onKeyDown);
		return () => document.removeEventListener("keydown", onKeyDown);
	}, [
		behavior,
		collapsible,
		toggleCollapsed
	]);
	const { isResizing, isSnapping, startResize, stepResize, minBound, maxBound } = useResizableSize({
		enabled: resizable,
		edge: sidebarPosition,
		size: sidebarWidth,
		onSizeChange: setSidebarWidth,
		minSize,
		maxSize,
		behavior,
		minifiedSize,
		isMinified,
		isCollapsed: isHiddenCollapsed,
		onMinifiedChange: (minified) => setCollapsedState(minified),
		onCollapsedChange: (nextCollapsed) => setCollapsedState(nextCollapsed),
		desktopOnly: true
	});
	const adaptRenderLink = (item) => renderLink ? ({ className: linkCls, children: linkChildren }) => renderLink(item, linkCls, linkChildren) : void 0;
	const renderNavTree = (minified) => /* @__PURE__ */ jsx(SidebarMinifiedContext.Provider, {
		value: minified,
		children: /* @__PURE__ */ jsxs("div", {
			className: "vibe-sheet-body flex-1 flex flex-col w-full h-full min-w-0 max-h-full min-h-0",
			children: [
				/* @__PURE__ */ jsx("div", {
					className: cn("vibe-sheet-header sidebar-header flex items-center justify-between minified:justify-center minified:px-0 h-14 min-h-14 px-4 py-0 shrink-0", isInset ? "border-none" : "border-b border-sidebar-border"),
					children: minified ? brandMini ?? /* @__PURE__ */ jsx(DefaultBrandMiniEmblem, {}) : /* @__PURE__ */ jsx("div", {
						className: "truncate",
						children: brand
					})
				}),
				sidebarHeaderExtra && !minified ? /* @__PURE__ */ jsx("div", {
					className: "px-3 pt-1 pb-2 shrink-0",
					children: sidebarHeaderExtra
				}) : null,
				/* @__PURE__ */ jsx("div", {
					className: cn("vibe-sheet-content scroll-sidebar vibe-scroll flex-1 overflow-y-auto overflow-x-hidden py-2 scrollbar", minified ? "px-0" : "pl-3 pr-1.5"),
					children: sidebarContent ? sidebarContent : /* @__PURE__ */ jsx(Nav, {
						"aria-label": "Sidebar navigation",
						className: cn("space-y-4", minified && "px-0 items-center"),
						children: groups.map((group, gIdx) => /* @__PURE__ */ jsxs("div", {
							className: "space-y-0.5 w-full",
							children: [group.label && !minified ? /* @__PURE__ */ jsx(NavLabel, {
								collapsible: group.collapsible,
								defaultOpen: group.defaultOpen ?? true,
								children: group.label
							}) : null, group.items.map((item) => item.children && item.children.length > 0 ? /* @__PURE__ */ jsx(NavGroup, {
								title: item.label,
								icon: item.icon,
								defaultOpen: hasActiveNavBranch(item),
								children: item.children.map((sub) => /* @__PURE__ */ jsx(NavItem, {
									href: sub.href,
									active: sub.active,
									icon: sub.icon,
									badge: sub.badge,
									renderLink: adaptRenderLink(sub),
									children: sub.label
								}, sub.id ?? sub.href))
							}, item.id ?? item.href) : /* @__PURE__ */ jsx(NavItem, {
								href: item.href,
								active: item.active,
								icon: item.icon,
								badge: minified ? void 0 : item.badge,
								renderLink: adaptRenderLink(item),
								title: minified ? item.label : void 0,
								children: item.label
							}, item.id ?? item.href))]
						}, group.label ?? gIdx))
					})
				}),
				sidebarFooter ? /* @__PURE__ */ jsx("div", {
					className: "vibe-sheet-footer shrink-0 border-t border-sidebar-border px-0 py-3 mt-auto",
					children: sidebarFooter
				}) : null
			]
		})
	});
	const desktopWidth = isHiddenCollapsed ? 0 : isMinified ? minifiedSize : sidebarWidth;
	const sidebarStateClass = isMinified ? "sidebar-state-minified" : isHiddenCollapsed ? "sidebar-state-collapsed" : "sidebar-state-expanded";
	const sheetStateClass = isMinified ? "is-minified" : isHiddenCollapsed ? "is-collapsed" : "is-expanded";
	const shellFrameClasses = isFloating ? cn("shell-frame flex h-dvh w-full overflow-hidden relative md:p-3 md:gap-3 in-[.sidebar-state-collapsed]:md:gap-0", isRightSidebar ? "md:ps-0" : "md:pe-0") : isInset ? cn("shell-frame flex h-dvh w-full overflow-hidden relative md:py-3 md:gap-0", isRightSidebar ? "in-[.sidebar-state-collapsed]:md:pe-3" : "in-[.sidebar-state-collapsed]:md:ps-3") : "shell-frame flex h-dvh w-full overflow-hidden relative";
	const maxWidthStyle = containerMaxWidth ? { maxWidth: containerMaxWidth } : void 0;
	return /* @__PURE__ */ jsxs("div", {
		ref: setRootRef,
		className: cn("layout-root layout-sidebar layout-group-panel", isInset ? "shell-inset" : isFloating ? "shell-floating" : "shell-flush", sidebarStateClass, "flex h-dvh overflow-clip w-full text-foreground", isFramed ? "bg-background md:bg-(--vibe-shell-bg,color-mix(in_oklab,var(--muted)_45%,var(--background)))" : "bg-background", className),
		children: [skipToContent ? /* @__PURE__ */ jsx("a", {
			href: `#${mainContentId}`,
			className: "sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-100 focus:px-3.5 focus:py-2 focus:rounded-lg focus:bg-primary focus:text-primary-foreground focus:text-xs focus:font-semibold focus:shadow-lg",
			children: skipToContentLabel
		}) : null, /* @__PURE__ */ jsxs("div", {
			ref: shellFrameRef,
			className: shellFrameClasses,
			children: [
				/* @__PURE__ */ jsxs("aside", {
					id: drawerId,
					"aria-label": "Sidebar navigation",
					style: { width: desktopWidth },
					className: cn("vibe-sheet vibe-sheet-variant-sidebar vibe-sheet-sidebar vibe-sheet-relative group/sheet sidebar relative hidden md:flex md:shrink-0 md:flex-col z-30", `vibe-sheet-${sidebarPosition}`, sheetStateClass, (!isResizing || isSnapping) && "transition-[width] duration-200 ease-out motion-reduce:transition-none", isHiddenCollapsed || !resizable ? "overflow-hidden" : "overflow-visible", isRightSidebar && "order-2", isInset && "bg-transparent text-sidebar-foreground border-r-0", isFloating && "bg-sidebar text-sidebar-foreground border border-sidebar-border rounded-5xl shadow-[0_4px_16px_-4px_rgb(0_0_0/0.06)]", shell === "flush" && (isRightSidebar ? "border-l border-sidebar-border bg-sidebar text-sidebar-foreground" : "border-r border-sidebar-border bg-sidebar text-sidebar-foreground"), isHiddenCollapsed && "md:border-0"),
					children: [/* @__PURE__ */ jsx("div", {
						style: { width: isMinified ? minifiedSize : sidebarWidth },
						className: cn("h-full flex flex-col min-h-0 overflow-hidden", (!isResizing || isSnapping) && "transition-[width] duration-200 ease-out motion-reduce:transition-none", isFloating && "rounded-5xl"),
						children: renderNavTree(isMinified)
					}), resizable && !isHiddenCollapsed ? /* @__PURE__ */ jsx(SheetResizeHandle, {
						edge: sidebarPosition,
						isResizing,
						valueNow: desktopWidth,
						valueMin: minBound,
						valueMax: maxBound,
						onStartResize: startResize,
						onStepResize: stepResize,
						label: labels?.resizeSidebar ?? "Resize sidebar"
					}) : null]
				}),
				/* @__PURE__ */ jsx(Sheet, {
					id: `${drawerId}-mobile`,
					open: mobileOpen,
					onOpenChange: setMobileOpen,
					position: isRightSidebar ? "right" : "left",
					variant: "sidebar",
					size: 280,
					showClose: false,
					className: "p-0 md:hidden shadow-xl",
					children: /* @__PURE__ */ jsx("div", {
						className: "h-full overflow-y-auto flex flex-col",
						onClick: (event) => {
							if (event.target?.closest("a[href]")) setMobileOpen(false);
						},
						children: renderNavTree(false)
					})
				}),
				/* @__PURE__ */ jsx("div", {
					ref: scrollMainRef,
					id: mainScrollId,
					style: {
						"--docs-toc-top": "5rem",
						"--docs-subtabs-top": isFramed ? "calc(3.5rem + 1px)" : "3.5rem"
					},
					className: cn("scroll-main vibe-scroll group/docs flex flex-col flex-1 min-w-0 h-full min-h-0 overflow-y-auto overscroll-y-contain overflow-x-hidden scrollbar scroll-pt-18 has-sticky-header", isFramed && (isRightSidebar ? "md:py-0 md:pe-0.5 md:ps-3" : "md:py-0 md:ps-0.5 md:pe-3")),
					children: /* @__PURE__ */ jsxs("div", {
						className: cn("main-shell flex flex-col flex-auto shrink-0 min-w-0 w-full bg-background", isFramed && "md:my-0 md:rounded-5xl md:shadow-[0_1px_3px_0_rgb(0_0_0/0.05),0_1px_2px_-1px_rgb(0_0_0/0.03)] md:overflow-visible"),
						children: [
							/* @__PURE__ */ jsxs("div", {
								className: cn("sticky-header-container shell-top-cap sticky top-0 z-40", isFramed && "md:mx-0 md:bg-(--vibe-shell-bg,color-mix(in_oklab,var(--muted)_45%,var(--background)))"),
								children: [/* @__PURE__ */ jsxs("header", {
									className: cn("vibe-header vibe-header-variant-header sticky-header layout-header flex items-center justify-between gap-3 h-14 min-h-14 py-0 sm:py-0 px-3 sm:px-4 shrink-0", !isFramed ? "border-b border-border/80 bg-background/85 backdrop-blur-md" : "bg-background text-foreground shadow-none border-b-0 md:h-14.25 md:min-h-14.25 md:rounded-t-5xl md:border-t md:border-x md:border-(--vibe-shell-border,color-mix(in_oklab,var(--border)_80%,transparent))", headerClassName),
									children: [
										/* @__PURE__ */ jsxs("div", {
											className: "vibe-header-heading gap-2 flex items-center min-w-0",
											children: [
												/* @__PURE__ */ jsx(Button, {
													variant: "ghost",
													size: "icon-md",
													className: "md:hidden text-muted-foreground hover:text-foreground transition-colors shrink-0",
													onClick: () => setMobileOpen(true),
													"aria-label": labels?.openMenu ?? "Open navigation menu",
													"aria-expanded": mobileOpen,
													"aria-controls": `${drawerId}-mobile`,
													children: /* @__PURE__ */ jsxs("svg", {
														className: "size-5",
														viewBox: "0 0 24 24",
														fill: "none",
														stroke: "currentColor",
														strokeWidth: "1.75",
														"aria-hidden": "true",
														children: [
															/* @__PURE__ */ jsx("line", {
																x1: "4",
																x2: "20",
																y1: "6",
																y2: "6"
															}),
															/* @__PURE__ */ jsx("line", {
																x1: "4",
																x2: "20",
																y1: "12",
																y2: "12"
															}),
															/* @__PURE__ */ jsx("line", {
																x1: "4",
																x2: "20",
																y1: "18",
																y2: "18"
															})
														]
													})
												}),
												collapsible && behavior !== "static" ? /* @__PURE__ */ jsx(Button, {
													variant: "ghost",
													size: "icon-md",
													className: "hidden md:inline-flex text-muted-foreground hover:text-foreground transition-colors shrink-0",
													onClick: toggleCollapsed,
													"aria-label": isCollapsed ? labels?.expandSidebar ?? "Expand sidebar" : labels?.collapseSidebar ?? "Collapse sidebar",
													"aria-expanded": !isCollapsed,
													"aria-controls": drawerId,
													children: isCollapsed ? /* @__PURE__ */ jsxs("svg", {
														className: "size-5",
														viewBox: "0 0 24 24",
														fill: "none",
														stroke: "currentColor",
														strokeWidth: "1.5",
														"aria-hidden": "true",
														children: [/* @__PURE__ */ jsx("path", {
															strokeLinecap: "round",
															strokeLinejoin: "round",
															d: "M10.5 9L13.5 12L10.5 15"
														}), /* @__PURE__ */ jsx("path", {
															d: "M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z",
															opacity: ".5"
														})]
													}) : /* @__PURE__ */ jsxs("svg", {
														className: "size-5",
														viewBox: "0 0 24 24",
														fill: "none",
														stroke: "currentColor",
														strokeWidth: "1.5",
														"aria-hidden": "true",
														children: [/* @__PURE__ */ jsx("path", {
															strokeLinecap: "round",
															strokeLinejoin: "round",
															d: "M13.5 9L10.5 12L13.5 15"
														}), /* @__PURE__ */ jsx("path", {
															d: "M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z",
															opacity: ".5"
														})]
													})
												}) : null,
												headerStart ?? headerContent
											]
										}),
										headerCenter ? /* @__PURE__ */ jsx("div", {
											className: "hidden lg:flex items-center justify-center min-w-0",
											children: headerCenter
										}) : null,
										/* @__PURE__ */ jsxs("div", {
											className: "vibe-header-actions flex items-center h-full relative gap-1.5 shrink-0",
											children: [headerActions, showThemeToggle ? /* @__PURE__ */ jsx(Button, {
												variant: "ghost",
												size: "icon-sm",
												className: "text-muted-foreground hover:text-foreground",
												onClick: toggle,
												"aria-label": labels?.toggleTheme ?? (isDark ? "Switch to light mode" : "Switch to dark mode"),
												children: isDark ? /* @__PURE__ */ jsxs("svg", {
													className: "size-4",
													viewBox: "0 0 24 24",
													fill: "none",
													stroke: "currentColor",
													strokeWidth: "1.75",
													"aria-hidden": "true",
													children: [/* @__PURE__ */ jsx("circle", {
														cx: "12",
														cy: "12",
														r: "4"
													}), /* @__PURE__ */ jsx("path", { d: "M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" })]
												}) : /* @__PURE__ */ jsx("svg", {
													className: "size-4",
													viewBox: "0 0 24 24",
													fill: "none",
													stroke: "currentColor",
													strokeWidth: "1.75",
													"aria-hidden": "true",
													children: /* @__PURE__ */ jsx("path", { d: "M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" })
												})
											}) : null]
										})
									]
								}), subHeader ? /* @__PURE__ */ jsx("div", {
									className: cn("border-y border-border/60 bg-background/90", isFramed && "md:border-x md:border-x-(--vibe-shell-border,color-mix(in_oklab,var(--border)_80%,transparent))"),
									children: /* @__PURE__ */ jsx("div", {
										style: maxWidthStyle,
										className: "main-container content-max-width mx-auto w-full px-4 sm:px-6 py-2",
										children: subHeader
									})
								}) : null]
							}),
							/* @__PURE__ */ jsx("main", {
								ref: mainMotionRef,
								id: mainContentId,
								tabIndex: -1,
								className: cn("main-content-wrap p-[clamp(1rem,2vw,1.5rem)] bg-background flex-1 min-w-0 w-full outline-none", isFramed && "md:overflow-x-clip md:border-x md:border-(--vibe-shell-border,color-mix(in_oklab,var(--border)_80%,transparent))", mainClassName),
								children: /* @__PURE__ */ jsx("div", {
									style: maxWidthStyle,
									className: "main-container content-max-width mx-auto w-full",
									children
								})
							}),
							footer ? /* @__PURE__ */ jsx("footer", {
								className: cn("border-t border-border bg-card/40 mt-auto", isFramed && "md:border-x md:border-x-(--vibe-shell-border,color-mix(in_oklab,var(--border)_80%,transparent))"),
								children: /* @__PURE__ */ jsx("div", {
									style: maxWidthStyle,
									className: "main-container content-max-width mx-auto w-full px-4 sm:px-6 py-4 text-xs text-muted-foreground",
									children: footer
								})
							}) : null,
							isFramed ? /* @__PURE__ */ jsx("div", {
								className: "shell-bottom-cap hidden md:block sticky bottom-0 z-40 shrink-0 h-(--radius-5xl,1.5rem) -mt-(--radius-5xl,1.5rem) mx-0 overflow-hidden pointer-events-none",
								"aria-hidden": "true",
								children: /* @__PURE__ */ jsx("div", { className: "shell-bottom-ring size-full rounded-b-5xl border-x border-b border-t-0 border-(--vibe-shell-border,color-mix(in_oklab,var(--border)_80%,transparent)) shadow-[0_0_0_var(--radius-5xl,1.5rem)_var(--vibe-shell-bg,color-mix(in_oklab,var(--muted)_45%,var(--background)))]" })
							}) : null
						]
					})
				}),
				frameOverlays
			]
		})]
	});
});
SidebarLayout.displayName = "SidebarLayout";
//#endregion
export { DefaultBrandMiniEmblem, SidebarLayout, hasActiveNavBranch, isEditableKeyTarget };
