'use client';
import { cn } from "../lib/cn.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Breadcrumb.tsx
var BreadcrumbContext = React$1.createContext({ separator: "chevron" });
function renderSeparatorIcon(separator) {
	if (React$1.isValidElement(separator)) return separator;
	if (separator === "slash" || separator === "/") return /* @__PURE__ */ jsx("svg", {
		className: "size-3.5 rtl:-scale-x-100",
		viewBox: "0 0 24 24",
		fill: "none",
		stroke: "currentColor",
		strokeWidth: "1.5",
		strokeLinecap: "round",
		strokeLinejoin: "round",
		"aria-hidden": "true",
		children: /* @__PURE__ */ jsx("path", { d: "M16 4 8 20" })
	});
	if (separator === "arrow" || separator === "->") return /* @__PURE__ */ jsx("svg", {
		className: "size-4 rtl:rotate-180",
		viewBox: "0 0 24 24",
		fill: "none",
		stroke: "currentColor",
		strokeWidth: "1.5",
		strokeLinecap: "round",
		strokeLinejoin: "round",
		"aria-hidden": "true",
		children: /* @__PURE__ */ jsx("path", { d: "M4 12h16m0 0-6-6m6 6-6 6" })
	});
	if (separator === "dot" || separator === "•") return /* @__PURE__ */ jsx("svg", {
		className: "size-1.5",
		viewBox: "0 0 24 24",
		fill: "currentColor",
		"aria-hidden": "true",
		children: /* @__PURE__ */ jsx("circle", {
			cx: "12",
			cy: "12",
			r: "4"
		})
	});
	if (separator === "chevron" || separator === ">") return /* @__PURE__ */ jsx("svg", {
		className: "size-4 rtl:rotate-180",
		viewBox: "0 0 24 24",
		fill: "none",
		stroke: "currentColor",
		strokeWidth: "1.5",
		strokeLinecap: "round",
		strokeLinejoin: "round",
		"aria-hidden": "true",
		children: /* @__PURE__ */ jsx("path", { d: "m9 5 7 7-7 7" })
	});
	return /* @__PURE__ */ jsx("span", {
		className: "text-xs select-none leading-none",
		children: separator
	});
}
function isNumericOrUuidSegment(segment) {
	if (/^\d+$/.test(segment)) return true;
	return /^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i.test(segment);
}
function headlineSegment(segment) {
	return segment.replace(/[-_]+/g, " ").trim().replace(/\b\w/g, (c) => c.toUpperCase());
}
var BreadcrumbItem = React$1.forwardRef(function BreadcrumbItem({ href, active = false, current, separator, wrapperClassName, renderLink, className, children, ...props }, ref) {
	const ctx = React$1.useContext(BreadcrumbContext);
	const resolvedSeparator = separator ?? ctx.separator;
	const isCurrent = Boolean(current ?? active);
	const linkRenderer = renderLink ?? ctx.renderLink;
	const linkClasses = cn("vibe-breadcrumb-link relative inline-flex items-center gap-1.5 transition-colors hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:z-1 rounded", isCurrent ? "text-foreground font-semibold is-active forced-colors:underline" : "text-muted-foreground hover:underline underline-offset-4", className);
	const spanClasses = cn("vibe-breadcrumb-link inline-flex items-center gap-1.5", isCurrent ? "text-foreground font-semibold is-active forced-colors:underline" : "text-muted-foreground", className);
	return /* @__PURE__ */ jsxs("li", {
		ref,
		className: cn("vibe-breadcrumb-item inline-flex items-center gap-2 sm:gap-2.5 group shrink-0 whitespace-nowrap", wrapperClassName),
		...props,
		children: [/* @__PURE__ */ jsx("span", {
			"aria-hidden": "true",
			className: "vibe-breadcrumb-separator text-muted-foreground/60 shrink-0 group-first:hidden flex items-center justify-center",
			children: renderSeparatorIcon(resolvedSeparator)
		}), href ? linkRenderer ? linkRenderer({
			label: children,
			href,
			current: isCurrent
		}, linkClasses) : /* @__PURE__ */ jsx("a", {
			href,
			"aria-current": isCurrent ? "page" : void 0,
			className: linkClasses,
			children
		}) : /* @__PURE__ */ jsx("span", {
			"aria-current": isCurrent ? "page" : void 0,
			className: spanClasses,
			children
		})]
	});
});
var Breadcrumb = React$1.forwardRef(function Breadcrumb({ items = [], separator = "chevron", maxItems, homeHref = "/", homeLabel = "Home", showHome, title, titleTag, titleClassName, appName = "App", actions, wrap = false, auto = false, pathname, routeLabels = {}, hideNumericIds = false, renderLink, className, children, "aria-label": ariaLabel, ...props }, ref) {
	const autoItems = React$1.useMemo(() => {
		if (!auto || React$1.Children.count(children) > 0 || items.length > 0) return items;
		const segments = (pathname ?? (typeof window !== "undefined" ? window.location.pathname : "/")).split("/").filter(Boolean);
		const list = [{
			label: homeLabel,
			href: segments.length === 0 ? void 0 : homeHref,
			current: segments.length === 0
		}];
		const visible = [];
		let acc = "";
		for (const seg of segments) {
			acc += `/${seg}`;
			if (hideNumericIds && isNumericOrUuidSegment(seg)) continue;
			const custom = routeLabels[seg] ?? routeLabels[acc.slice(1)] ?? routeLabels[acc];
			visible.push({
				label: custom ?? headlineSegment(seg),
				href: acc
			});
		}
		visible.forEach((entry, idx) => {
			const isLast = idx === visible.length - 1;
			list.push({
				label: entry.label,
				href: isLast ? void 0 : entry.href,
				current: isLast
			});
		});
		return list;
	}, [
		auto,
		children,
		hideNumericIds,
		homeHref,
		homeLabel,
		items,
		pathname,
		routeLabels
	]);
	const visibleItems = React$1.useMemo(() => {
		if (!maxItems || autoItems.length <= maxItems || maxItems < 3) return autoItems;
		return [
			autoItems[0],
			{
				label: "…",
				href: void 0,
				current: false
			},
			...autoItems.slice(-(maxItems - 2))
		];
	}, [autoItems, maxItems]);
	const hasChildren = React$1.Children.count(children) > 0;
	const hasItems = hasChildren || visibleItems.length > 0;
	const shouldShowHome = showHome ?? (!auto && !hasChildren);
	const resolvedTitle = title === true ? appName : title;
	const navElement = hasItems ? /* @__PURE__ */ jsxs("nav", {
		ref: !resolvedTitle ? ref : void 0,
		"aria-label": ariaLabel ?? "Breadcrumb",
		className: cn("flex flex-col gap-1.5 text-sm font-medium text-muted-foreground min-w-0", !resolvedTitle && cn("vibe-breadcrumb inline-flex", className)),
		...!resolvedTitle ? props : void 0,
		children: [resolvedTitle ? (() => {
			return /* @__PURE__ */ jsx(titleTag ?? "h2", {
				className: cn("text-xl md:text-2xl font-bold text-foreground leading-tight", titleClassName),
				children: resolvedTitle
			});
		})() : null, /* @__PURE__ */ jsxs("ol", {
			className: cn("vibe-breadcrumb-list flex items-center gap-2 sm:gap-2.5 min-w-0 list-none p-0 m-0", wrap ? "flex-wrap" : "flex-nowrap overflow-x-auto hide-scroll"),
			children: [
				shouldShowHome && !hasChildren ? /* @__PURE__ */ jsx("li", {
					className: "vibe-breadcrumb-item inline-flex items-center gap-2 sm:gap-2.5 group shrink-0",
					children: renderLink ? renderLink({
						label: homeLabel,
						href: homeHref
					}, "relative inline-flex items-center text-muted-foreground hover:text-foreground transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:z-1 rounded") : /* @__PURE__ */ jsx("a", {
						href: homeHref,
						"aria-label": typeof homeLabel === "string" ? homeLabel : "Home",
						className: "relative inline-flex items-center text-muted-foreground hover:text-foreground transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:z-1 rounded",
						children: /* @__PURE__ */ jsxs("svg", {
							className: "size-3.5",
							viewBox: "0 0 24 24",
							fill: "none",
							stroke: "currentColor",
							strokeWidth: "1.75",
							"aria-hidden": "true",
							children: [/* @__PURE__ */ jsx("path", { d: "m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" }), /* @__PURE__ */ jsx("polyline", { points: "9 22 9 12 15 12 15 22" })]
						})
					})
				}) : null,
				visibleItems.map((item, idx) => {
					const isLast = item.current ?? item.active ?? idx === visibleItems.length - 1;
					return /* @__PURE__ */ jsx(BreadcrumbItem, {
						href: item.href,
						current: isLast,
						separator,
						renderLink,
						children: item.label
					}, idx);
				}),
				children
			]
		})]
	}) : null;
	if (resolvedTitle && !hasItems) {
		const Tag = titleTag ?? "span";
		const titleNode = React$1.createElement(Tag, {
			...!actions ? {
				ref,
				...props
			} : void 0,
			className: cn("vibe-breadcrumb text-xl md:text-2xl font-bold text-foreground leading-none inline-flex items-center min-w-0", titleClassName, !actions && className)
		}, resolvedTitle);
		if (actions) return /* @__PURE__ */ jsxs("div", {
			ref,
			className: cn("vibe-breadcrumb flex items-center justify-between w-full gap-4", className),
			...props,
			children: [titleNode, /* @__PURE__ */ jsx("div", {
				className: "shrink-0",
				children: actions
			})]
		});
		return titleNode;
	}
	if (!navElement) return null;
	if (resolvedTitle) return /* @__PURE__ */ jsx(BreadcrumbContext.Provider, {
		value: {
			separator,
			renderLink
		},
		children: /* @__PURE__ */ jsxs("div", {
			ref,
			className: cn("vibe-breadcrumb flex flex-wrap gap-4 items-center justify-between w-full", className),
			...props,
			children: [navElement, actions ? /* @__PURE__ */ jsx("div", {
				className: "shrink-0",
				children: actions
			}) : null]
		})
	});
	return /* @__PURE__ */ jsx(BreadcrumbContext.Provider, {
		value: {
			separator,
			renderLink
		},
		children: navElement
	});
});
BreadcrumbItem.displayName = "BreadcrumbItem";
Breadcrumb.displayName = "Breadcrumb";
//#endregion
export { Breadcrumb, BreadcrumbItem };
