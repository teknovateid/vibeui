'use client';
import { cn } from "../lib/cn.js";
import { Button } from "./Button.js";
import { Empty } from "./Empty.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Grid.tsx
var GridContext = React$1.createContext(null);
function useGrid() {
	return React$1.useContext(GridContext);
}
var GRID_GAPS = {
	"2": "gap-2",
	"3": "gap-3",
	"4": "gap-4",
	"6": "gap-6",
	"8": "gap-8"
};
var VALID_TITLE_TAGS = [
	"h1",
	"h2",
	"h3",
	"h4",
	"h5",
	"h6",
	"div",
	"p",
	"span"
];
var Grid = React$1.forwardRef(function Grid({ id, cols = 12, gap = "4", responsive = true, reorderable = false, resizable = false, persist = true, storageKey, dragHandle = "hover", className, style, children, ...props }, ref) {
	const reactId = React$1.useId();
	const gridId = id ?? `vibe-grid-${reactId}`;
	const resolvedStorageKey = persist ? storageKey ?? `vibe-grid:${gridId}` : null;
	const [order, setOrder] = React$1.useState(() => {
		if (!resolvedStorageKey || typeof window === "undefined") return [];
		try {
			const raw = window.localStorage.getItem(resolvedStorageKey);
			const parsed = raw ? JSON.parse(raw) : null;
			return Array.isArray(parsed?.order) ? parsed.order : [];
		} catch {
			return [];
		}
	});
	const [spans, setSpans] = React$1.useState(() => {
		if (!resolvedStorageKey || typeof window === "undefined") return {};
		try {
			const raw = window.localStorage.getItem(resolvedStorageKey);
			const parsed = raw ? JSON.parse(raw) : null;
			return parsed?.spans && typeof parsed.spans === "object" ? parsed.spans : {};
		} catch {
			return {};
		}
	});
	const [draggingId, setDraggingId] = React$1.useState(null);
	const [dragOverId, setDragOverId] = React$1.useState(null);
	const defaultsRef = React$1.useRef({});
	React$1.useEffect(() => {
		if (!resolvedStorageKey || typeof window === "undefined") return;
		try {
			window.localStorage.setItem(resolvedStorageKey, JSON.stringify({
				order,
				spans
			}));
		} catch {}
	}, [
		order,
		resolvedStorageKey,
		spans
	]);
	const registerItem = React$1.useCallback((itemId, defaultSpan) => {
		defaultsRef.current[itemId] = defaultSpan;
		setOrder((prev) => prev.includes(itemId) ? prev : [...prev, itemId]);
	}, []);
	const dropOn = React$1.useCallback((targetId) => {
		if (!draggingId || draggingId === targetId) return;
		setOrder((prev) => {
			const list = [...prev];
			const from = list.indexOf(draggingId);
			const to = list.indexOf(targetId);
			if (from === -1 || to === -1) return prev;
			const [moved] = list.splice(from, 1);
			list.splice(to, 0, moved);
			return list;
		});
		setDraggingId(null);
		setDragOverId(null);
	}, [draggingId]);
	const resizeSpan = React$1.useCallback((itemId, nextSpan) => {
		setSpans((prev) => ({
			...prev,
			[itemId]: nextSpan
		}));
	}, []);
	const resetLayout = React$1.useCallback(() => {
		setOrder(Object.keys(defaultsRef.current));
		setSpans({});
		if (resolvedStorageKey && typeof window !== "undefined") try {
			window.localStorage.removeItem(resolvedStorageKey);
		} catch {}
	}, [resolvedStorageKey]);
	const ctxValue = React$1.useMemo(() => ({
		cols,
		reorderable,
		resizable,
		dragHandle,
		order,
		spans,
		draggingId,
		dragOverId,
		registerItem,
		startDrag: (itemId) => setDraggingId(itemId),
		dragOver: (itemId) => setDragOverId(itemId),
		endDrag: () => {
			setDraggingId(null);
			setDragOverId(null);
		},
		dropOn,
		resizeSpan,
		resetLayout
	}), [
		cols,
		dragHandle,
		dragOverId,
		draggingId,
		dropOn,
		order,
		registerItem,
		reorderable,
		resetLayout,
		resizable,
		resizeSpan,
		spans
	]);
	return /* @__PURE__ */ jsx(GridContext.Provider, {
		value: ctxValue,
		children: /* @__PURE__ */ jsx("div", {
			ref,
			id: gridId,
			style: {
				"--grid-cols": cols,
				...style
			},
			className: cn("vibe-grid vibe-grid-board grid w-full relative transition-all duration-150", responsive && "vibe-grid-responsive", GRID_GAPS[gap] ?? GRID_GAPS["4"], className),
			...props,
			children
		})
	});
});
Grid.displayName = "Grid";
var GridItem = React$1.forwardRef(function GridItem({ colSpan, rowSpan = 1, title, description, variant = "default", padding = "default", className, style, children, ...props }, ref) {
	const variantCls = variant === "outline" ? "bg-transparent border border-border shadow-none" : variant === "flat" || variant === "muted" ? "bg-muted/50 border-transparent shadow-none" : variant === "elevated" ? "bg-card border border-border/80 shadow-md" : "bg-card border border-border shadow-2xs";
	const padCls = padding === "none" ? "p-0" : padding === "sm" ? "p-3 sm:p-4" : padding === "lg" ? "p-6 sm:p-8" : "p-4 sm:p-5";
	return /* @__PURE__ */ jsxs("div", {
		ref,
		style: {
			...colSpan !== void 0 ? {
				"--vibe-col-span": colSpan,
				gridColumn: `span var(--vibe-col-span, ${colSpan})`
			} : {},
			...rowSpan !== 1 ? {
				"--vibe-row-span": rowSpan,
				gridRow: `span var(--vibe-row-span, ${rowSpan})`
			} : {},
			...style
		},
		className: cn("vibe-grid-card vibe-grid-item group relative flex flex-col min-w-0 text-card-foreground overflow-hidden select-text", colSpan !== void 0 && `vibe-grid-col-span-${colSpan}`, variantCls, padCls, className),
		...props,
		children: [title || description ? /* @__PURE__ */ jsxs("div", {
			className: "mb-2 min-w-0",
			children: [title ? /* @__PURE__ */ jsx("h3", {
				className: "text-sm font-semibold text-foreground tracking-tight truncate",
				children: title
			}) : null, description ? /* @__PURE__ */ jsx("p", {
				className: "text-xs text-muted-foreground truncate",
				children: description
			}) : null]
		}) : null, children]
	});
});
GridItem.displayName = "GridItem";
var GridCard = React$1.forwardRef(function GridCard({ id, title, titleTag = "h3", description, header, actions, footer, colSpan = 4, rowSpan = 1, minColSpan = 2, maxColSpan = 12, resizable: cardResizable = true, reorderable: cardReorderable = true, dragHandle: cardDragHandle, variant = "default", padding = "default", className, style, children, ...props }, ref) {
	const reactId = React$1.useId();
	const cardId = id ?? `card-${reactId}`;
	const grid = useGrid();
	React$1.useEffect(() => {
		grid?.registerItem(cardId, colSpan);
	}, [
		cardId,
		colSpan,
		grid
	]);
	const currentSpan = grid?.spans[cardId] ?? colSpan;
	const orderIdx = grid ? grid.order.indexOf(cardId) : -1;
	const canReorder = Boolean(grid?.reorderable && cardReorderable);
	const canResize = Boolean(grid?.resizable && cardResizable);
	const effectiveDragHandle = cardDragHandle ?? grid?.dragHandle ?? "hover";
	const isDragged = grid?.draggingId === cardId;
	const isDragOver = grid?.dragOverId === cardId && grid?.draggingId !== cardId;
	const lockType = grid && (!cardReorderable || !cardResizable) ? !cardReorderable && !cardResizable ? "both" : !cardReorderable ? "reorder" : "resize" : "none";
	const TitleTag = VALID_TITLE_TAGS.includes(titleTag) ? titleTag : "h3";
	const variantCls = variant === "outline" ? "bg-transparent border border-border shadow-none" : variant === "flat" || variant === "muted" ? "bg-muted/50 border-transparent shadow-none" : variant === "elevated" ? "bg-card border border-border/80 shadow-md" : "bg-card border border-border shadow-2xs";
	const bodyPadding = padding === "none" ? "p-0" : padding === "sm" ? "p-3 sm:p-4" : padding === "lg" ? "p-6 sm:p-8" : "p-4 sm:p-5";
	const headerPadding = padding === "none" ? "px-0 pt-0 pb-2" : padding === "sm" ? "px-3 sm:px-4 pt-3 sm:pt-4 pb-2" : padding === "lg" ? "px-6 sm:px-8 pt-6 sm:pt-8 pb-3" : "px-4 sm:px-5 pt-4 sm:pt-5 pb-2.5";
	const footerPadding = padding === "none" ? "px-0 pb-0 pt-2" : padding === "sm" ? "px-3 sm:px-4 pb-3 sm:pb-4 pt-2" : padding === "lg" ? "px-6 sm:px-8 pb-6 sm:pb-8 pt-3" : "px-4 sm:px-5 pb-4 sm:pb-5 pt-2.5";
	const maxCols = Math.min(maxColSpan, grid?.cols ?? 12);
	const hasHeaderBar = Boolean(header || title || description || actions || canReorder || canResize);
	return /* @__PURE__ */ jsxs("div", {
		ref,
		draggable: hasHeaderBar ? void 0 : canReorder,
		onDragStart: !hasHeaderBar && canReorder ? (e) => {
			e.dataTransfer?.setData("text/plain", cardId);
			grid?.startDrag(cardId);
		} : void 0,
		onDragEnd: !hasHeaderBar ? () => grid?.endDrag() : void 0,
		onDragOver: (e) => {
			if (!canReorder) return;
			e.preventDefault();
			grid?.dragOver(cardId);
		},
		onDrop: (e) => {
			if (!canReorder) return;
			e.preventDefault();
			grid?.dropOn(cardId);
		},
		style: {
			"--vibe-col-span": currentSpan,
			"--vibe-row-span": rowSpan,
			gridColumn: `span var(--vibe-col-span, ${currentSpan})`,
			gridRow: `span var(--vibe-row-span, ${rowSpan})`,
			order: orderIdx !== -1 ? orderIdx + 1 : 1,
			...style
		},
		className: cn("vibe-grid-card vibe-grid-item group group/gridcard relative flex flex-col min-w-0 text-card-foreground overflow-hidden min-h-[120px] select-text transition-all duration-200 ease-out", `vibe-grid-col-span-${currentSpan}`, variantCls, isDragged && "opacity-25 scale-[0.97] saturate-0", isDragOver && "scale-[1.015] shadow-lg ring-1 ring-primary/50 border-primary/30", className),
		...props,
		children: [
			header ? /* @__PURE__ */ jsx("div", {
				draggable: canReorder,
				onDragStart: (e) => {
					if (!canReorder) return;
					e.dataTransfer?.setData("text/plain", cardId);
					grid?.startDrag(cardId);
				},
				onDragEnd: () => grid?.endDrag(),
				className: cn("group/header flex items-center justify-between border-b border-border/60", headerPadding, canReorder && "cursor-grab active:cursor-grabbing select-none hover:bg-muted/30 transition-colors touch-none"),
				children: header
			}) : hasHeaderBar ? /* @__PURE__ */ jsxs("div", {
				draggable: canReorder,
				onDragStart: (e) => {
					if (!canReorder) return;
					e.dataTransfer?.setData("text/plain", cardId);
					grid?.startDrag(cardId);
				},
				onDragEnd: () => grid?.endDrag(),
				className: cn("group/header flex items-center justify-between gap-2 border-b border-border/50", headerPadding, canReorder && "cursor-grab active:cursor-grabbing select-none hover:bg-muted/30 transition-colors touch-none"),
				children: [/* @__PURE__ */ jsxs("div", {
					className: "min-w-0 flex-1",
					children: [title ? /* @__PURE__ */ jsx(TitleTag, {
						className: "text-sm font-semibold text-foreground tracking-tight truncate",
						children: title
					}) : null, description ? /* @__PURE__ */ jsx("p", {
						className: "text-xs text-muted-foreground truncate",
						children: description
					}) : null]
				}), /* @__PURE__ */ jsxs("div", {
					className: "flex items-center gap-1 shrink-0",
					children: [
						actions ? /* @__PURE__ */ jsx("div", {
							className: "flex items-center gap-1 shrink-0",
							onMouseDown: (e) => e.stopPropagation(),
							onDragStart: (e) => {
								e.stopPropagation();
								e.preventDefault();
							},
							children: actions
						}) : null,
						canResize && /* @__PURE__ */ jsxs("div", {
							className: "flex items-center gap-1 opacity-0 group-hover/gridcard:opacity-100 focus-within:opacity-100 transition-opacity shrink-0",
							onMouseDown: (e) => e.stopPropagation(),
							children: [
								/* @__PURE__ */ jsx(Button, {
									type: "button",
									variant: "ghost",
									size: "icon-xs",
									"aria-label": "Decrease card width",
									disabled: currentSpan <= minColSpan,
									onClick: () => grid?.resizeSpan(cardId, Math.max(minColSpan, currentSpan - 1)),
									children: "−"
								}),
								/* @__PURE__ */ jsx("span", {
									className: "text-[10px] font-mono text-muted-foreground",
									children: currentSpan
								}),
								/* @__PURE__ */ jsx(Button, {
									type: "button",
									variant: "ghost",
									size: "icon-xs",
									"aria-label": "Increase card width",
									disabled: currentSpan >= maxCols,
									onClick: () => grid?.resizeSpan(cardId, Math.min(maxCols, currentSpan + 1)),
									children: "+"
								})
							]
						}),
						lockType !== "none" ? /* @__PURE__ */ jsx("div", {
							"aria-hidden": "true",
							title: lockType === "reorder" ? "Position locked" : lockType === "resize" ? "Size locked" : "Locked",
							className: "vibe-grid-card-lock hidden group-hover/header:flex size-7 rounded-md text-muted-foreground/50 hover:text-muted-foreground items-center justify-center shrink-0 transition-all duration-150 pointer-events-none",
							children: /* @__PURE__ */ jsxs("svg", {
								className: "size-3.5 pointer-events-none",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: "1.5",
								strokeLinecap: "round",
								strokeLinejoin: "round",
								children: [/* @__PURE__ */ jsx("rect", {
									width: "18",
									height: "12",
									x: "3",
									y: "10",
									rx: "3"
								}), /* @__PURE__ */ jsx("path", { d: "M7 10V7a5 5 0 0 1 10 0v3" })]
							})
						}) : null,
						canReorder && effectiveDragHandle !== "hidden" && /* @__PURE__ */ jsx("div", {
							"aria-hidden": "true",
							className: cn("vibe-drag-handle size-7 rounded-md text-muted-foreground/60 hover:text-foreground hover:bg-muted/50 items-center justify-center shrink-0 transition-all duration-150 pointer-events-none", effectiveDragHandle === "visible" ? "flex" : "flex md:hidden md:group-hover/header:flex"),
							children: /* @__PURE__ */ jsxs("svg", {
								className: "size-4 pointer-events-none",
								viewBox: "0 0 24 24",
								children: [
									/* @__PURE__ */ jsx("circle", {
										cx: "9",
										cy: "6",
										r: "1.2",
										fill: "currentColor"
									}),
									/* @__PURE__ */ jsx("circle", {
										cx: "9",
										cy: "12",
										r: "1.2",
										fill: "currentColor"
									}),
									/* @__PURE__ */ jsx("circle", {
										cx: "9",
										cy: "18",
										r: "1.2",
										fill: "currentColor"
									}),
									/* @__PURE__ */ jsx("circle", {
										cx: "15",
										cy: "6",
										r: "1.2",
										fill: "currentColor"
									}),
									/* @__PURE__ */ jsx("circle", {
										cx: "15",
										cy: "12",
										r: "1.2",
										fill: "currentColor"
									}),
									/* @__PURE__ */ jsx("circle", {
										cx: "15",
										cy: "18",
										r: "1.2",
										fill: "currentColor"
									})
								]
							})
						})
					]
				})]
			}) : null,
			/* @__PURE__ */ jsx("div", {
				className: cn("flex-1", bodyPadding),
				children
			}),
			footer ? /* @__PURE__ */ jsx("div", {
				className: cn("border-t border-border/50 bg-muted/20", footerPadding),
				children: footer
			}) : null,
			canResize && /* @__PURE__ */ jsx("div", {
				"aria-hidden": "true",
				className: "vibe-grid-resize-handle hidden lg:flex absolute bottom-0 right-0 size-10 pointer-events-none items-end justify-end p-2.5 text-muted-foreground/0 group-hover/gridcard:text-muted-foreground/35 rounded-tl-xl transition-all select-none z-20",
				children: /* @__PURE__ */ jsx("svg", {
					className: "size-3.5",
					viewBox: "0 0 24 24",
					fill: "none",
					stroke: "currentColor",
					strokeWidth: "1.5",
					strokeLinecap: "round",
					strokeLinejoin: "round",
					children: /* @__PURE__ */ jsx("path", { d: "M21 15l-6 6M21 9l-12 12" })
				})
			})
		]
	});
});
GridCard.displayName = "GridCard";
var GridToolbar = React$1.forwardRef(function GridToolbar({ title, description, showReset = true, resetLabel = "Reset layout", className, style, children, ...props }, ref) {
	const grid = useGrid();
	return /* @__PURE__ */ jsxs("div", {
		ref,
		style: {
			order: 0,
			...style
		},
		className: cn("vibe-grid-toolbar col-span-full w-full flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-2 border-b border-border/50", className),
		...props,
		children: [(title || description) && /* @__PURE__ */ jsxs("div", {
			className: "space-y-0.5 min-w-0",
			children: [title ? /* @__PURE__ */ jsx("h3", {
				className: "text-base sm:text-lg font-semibold text-foreground tracking-tight",
				children: title
			}) : null, description ? /* @__PURE__ */ jsx("p", {
				className: "text-xs sm:text-sm text-muted-foreground",
				children: description
			}) : null]
		}), /* @__PURE__ */ jsxs("div", {
			className: "flex items-center gap-2 shrink-0 sm:ml-auto",
			children: [children, showReset && grid ? /* @__PURE__ */ jsxs(Button, {
				type: "button",
				variant: "secondary",
				size: "sm",
				onClick: grid.resetLayout,
				children: [/* @__PURE__ */ jsx("svg", {
					className: "size-3.5",
					viewBox: "0 0 24 24",
					fill: "none",
					stroke: "currentColor",
					strokeWidth: "1.5",
					"aria-hidden": "true",
					children: /* @__PURE__ */ jsx("path", {
						d: "M19.728 10.686A8 8 0 1 0 12 20a7.97 7.97 0 0 0 5.657-2.343M19.728 10.686V5m0 5.686H14.042",
						strokeLinecap: "round",
						strokeLinejoin: "round"
					})
				}), /* @__PURE__ */ jsx("span", { children: resetLabel })]
			}) : null]
		})]
	});
});
GridToolbar.displayName = "GridToolbar";
/**
* Full-span empty-state fallback rendered inside Grid boards when no widgets exist.
*/
var GridEmpty = React$1.forwardRef(function GridEmpty({ variant = "dashed", title, description, action, actions, children, className, style, locale, ...props }, ref) {
	const isId = locale ? String(locale).toLowerCase().startsWith("id") : typeof document !== "undefined" && document.documentElement.lang?.toLowerCase().startsWith("id");
	return /* @__PURE__ */ jsx(Empty, {
		ref,
		variant,
		title: (title === void 0 || title === null || title === "") && (description === void 0 || description === null || description === "") && !action && !actions && !children ? isId ? "Belum ada widget atau item" : "No widgets or items yet" : title,
		description,
		action,
		actions,
		locale,
		className: cn("vibe-grid-empty col-span-full", className),
		style: {
			gridColumn: "1 / -1",
			...style
		},
		...props,
		children
	});
});
GridEmpty.displayName = "GridEmpty";
//#endregion
export { Grid, GridCard, GridEmpty, GridItem, GridToolbar, useGrid };
