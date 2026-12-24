'use client';
import { cn } from "../lib/cn.js";
import { Button, ButtonGroup } from "./Button.js";
import { Badge } from "./Badge.js";
import { Empty } from "./Empty.js";
import { Card } from "./Card.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/GridList.tsx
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
var GridList = React$1.forwardRef(function GridList({ id, title, description, badge, badgeVariant = "secondary", header, actions, layout: controlledLayout, defaultLayout = "list", onLayoutChange, persist = false, showSwitcher = true, gridClassName = "grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4", listClassName = "flex flex-col gap-4", className, children, ...props }, ref) {
	const reactId = React$1.useId();
	const listId = id ?? `vibe-grid-list-${reactId}`;
	const storageKey = persist ? `vibe-grid-list:${listId}` : null;
	const isControlled = controlledLayout !== void 0;
	const [uncontrolledLayout, setUncontrolledLayout] = React$1.useState(() => {
		if (!storageKey || typeof window === "undefined") return defaultLayout;
		try {
			const val = window.localStorage.getItem(storageKey);
			return val === "grid" || val === "list" ? val : defaultLayout;
		} catch {
			return defaultLayout;
		}
	});
	const layout = isControlled ? controlledLayout : uncontrolledLayout;
	const changeLayout = (next) => {
		if (!isControlled) setUncontrolledLayout(next);
		onLayoutChange?.(next);
		if (storageKey && typeof window !== "undefined") try {
			window.localStorage.setItem(storageKey, next);
		} catch {}
	};
	const activeBtnCls = "bg-muted text-card-foreground shadow-2xs font-semibold ring-1 ring-border/60";
	const inactiveBtnCls = "text-muted-foreground hover:text-card-foreground hover:bg-muted/50 font-medium";
	const baseBtnCls = "inline-flex items-center gap-1.5 px-3 py-1.5 text-xs transition-all duration-200 rounded-md";
	return /* @__PURE__ */ jsxs("div", {
		ref,
		className: cn("vibe-grid-list w-full mx-auto", className),
		...props,
		children: [header || title || description || badge || actions || showSwitcher ? /* @__PURE__ */ jsxs("div", {
			className: "flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-3",
			children: [/* @__PURE__ */ jsx("div", {
				className: "w-full min-w-0",
				children: header ? header : title || description || badge ? /* @__PURE__ */ jsxs("div", {
					className: "space-y-1 min-w-0",
					children: [title || badge ? /* @__PURE__ */ jsxs("div", {
						className: "flex items-center gap-2",
						children: [title ? /* @__PURE__ */ jsx("h3", {
							className: "text-base sm:text-lg font-semibold text-foreground tracking-tight",
							children: title
						}) : null, badge ? /* @__PURE__ */ jsx(Badge, {
							variant: badgeVariant,
							size: "sm",
							className: "rounded-full",
							children: badge
						}) : null]
					}) : null, description ? /* @__PURE__ */ jsx("p", {
						className: "text-xs sm:text-sm text-muted-foreground",
						children: description
					}) : null]
				}) : null
			}), /* @__PURE__ */ jsxs("div", {
				className: "flex items-center gap-2 shrink-0 sm:ml-auto",
				children: [actions ? /* @__PURE__ */ jsx("div", {
					className: "flex items-center gap-2",
					children: actions
				}) : null, showSwitcher ? /* @__PURE__ */ jsxs(ButtonGroup, {
					variant: "surface",
					size: "md",
					className: "rounded-lg shrink-0",
					"aria-label": "Grid / List",
					children: [/* @__PURE__ */ jsxs(Button, {
						type: "button",
						size: "sm",
						variant: "plain",
						"aria-label": "Grid layout",
						"aria-pressed": layout === "grid",
						onClick: () => changeLayout("grid"),
						className: cn(baseBtnCls, layout === "grid" ? activeBtnCls : inactiveBtnCls),
						children: [/* @__PURE__ */ jsxs("svg", {
							className: "size-4 shrink-0",
							viewBox: "0 0 24 24",
							fill: "none",
							stroke: "currentColor",
							strokeWidth: "1.5",
							strokeLinecap: "round",
							strokeLinejoin: "round",
							"aria-hidden": "true",
							children: [
								/* @__PURE__ */ jsx("rect", {
									width: "7",
									height: "7",
									x: "3",
									y: "3",
									rx: "2"
								}),
								/* @__PURE__ */ jsx("rect", {
									width: "7",
									height: "7",
									x: "14",
									y: "3",
									rx: "2"
								}),
								/* @__PURE__ */ jsx("rect", {
									width: "7",
									height: "7",
									x: "3",
									y: "14",
									rx: "2"
								}),
								/* @__PURE__ */ jsx("rect", {
									width: "7",
									height: "7",
									x: "14",
									y: "14",
									rx: "2"
								})
							]
						}), /* @__PURE__ */ jsx("span", { children: "Grid" })]
					}), /* @__PURE__ */ jsxs(Button, {
						type: "button",
						size: "sm",
						variant: "plain",
						"aria-label": "List layout",
						"aria-pressed": layout === "list",
						onClick: () => changeLayout("list"),
						className: cn(baseBtnCls, layout === "list" ? activeBtnCls : inactiveBtnCls),
						children: [/* @__PURE__ */ jsx("svg", {
							className: "size-4 shrink-0",
							viewBox: "0 0 24 24",
							fill: "none",
							stroke: "currentColor",
							strokeWidth: "1.5",
							strokeLinecap: "round",
							strokeLinejoin: "round",
							"aria-hidden": "true",
							children: /* @__PURE__ */ jsx("path", { d: "M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01" })
						}), /* @__PURE__ */ jsx("span", { children: "List" })]
					})]
				}) : null]
			})]
		}) : null, /* @__PURE__ */ jsx("div", {
			className: layout === "grid" ? gridClassName : listClassName,
			children
		})]
	});
});
GridList.displayName = "GridList";
var GridListCard = React$1.forwardRef(function GridListCard({ variant = "default", padding = "sm", hover = true, title, titleTag = "h4", description, header, actions, footer, className, children, ...props }, ref) {
	const TitleTag = VALID_TITLE_TAGS.includes(titleTag) ? titleTag : "h4";
	return /* @__PURE__ */ jsxs(Card, {
		ref,
		variant,
		padding,
		className: cn("vibe-grid-list-card transition-all duration-200", hover && "hover:shadow-xs hover:border-border/80", className),
		...props,
		children: [
			(title || description || header || actions) && /* @__PURE__ */ jsxs("div", {
				className: "flex items-start justify-between gap-3 mb-2",
				children: [header ?? /* @__PURE__ */ jsxs("div", {
					className: "space-y-1 min-w-0",
					children: [title ? /* @__PURE__ */ jsx(TitleTag, {
						className: "font-semibold text-sm text-foreground tracking-tight",
						children: title
					}) : null, description ? /* @__PURE__ */ jsx("p", {
						className: "text-xs text-muted-foreground leading-relaxed",
						children: description
					}) : null]
				}), actions ? /* @__PURE__ */ jsx("div", {
					className: "shrink-0 flex items-center gap-2",
					children: actions
				}) : null]
			}),
			children,
			footer ? /* @__PURE__ */ jsx("div", {
				className: "pt-3 mt-3 border-t border-border/50 flex items-center justify-between text-xs text-muted-foreground",
				children: footer
			}) : null
		]
	});
});
GridListCard.displayName = "GridListCard";
var GridListItem = React$1.forwardRef(function GridListItem({ className, ...props }, ref) {
	return /* @__PURE__ */ jsx(GridListCard, {
		ref,
		className: cn("vibe-grid-list-item", className),
		...props
	});
});
GridListItem.displayName = "GridListItem";
var GridListEmpty = React$1.forwardRef(function GridListEmpty({ title = "No data available", description, icon = "search", variant = "default", size = "md", actions, className, children, ...props }, ref) {
	return /* @__PURE__ */ jsx(Empty, {
		ref,
		variant,
		size,
		icon,
		titleTag: "p",
		title,
		description,
		actions,
		className: cn("vibe-grid-list-empty col-span-full py-12", className),
		...props,
		children
	});
});
GridListEmpty.displayName = "GridListEmpty";
//#endregion
export { GridList, GridListCard, GridListEmpty, GridListItem };
