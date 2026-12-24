'use client';
import { cn } from "../lib/cn.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Skeleton.tsx
var DEFAULT_ROUNDED = {
	text: "rounded-md",
	circle: "rounded-full",
	avatar: "rounded-full",
	rect: "rounded-md",
	card: "rounded-xl",
	button: "rounded-lg"
};
var SHAPE_DEFAULTS = {
	text: "h-4 w-full",
	circle: "size-10",
	avatar: "size-10",
	rect: "h-24 w-full",
	button: "h-9 w-24"
};
var BLOCK_CONTAINER_TAGS = /* @__PURE__ */ new Set([
	"div",
	"section",
	"article",
	"header",
	"footer",
	"aside",
	"main",
	"ul",
	"ol",
	"li",
	"form",
	"table",
	"blockquote"
]);
var BLOCK_TEXT_TAGS = /* @__PURE__ */ new Set([
	"p",
	"h1",
	"h2",
	"h3",
	"h4",
	"h5",
	"h6"
]);
var INLINE_PHRASING_TAGS = /* @__PURE__ */ new Set([
	"span",
	"a",
	"strong",
	"em",
	"code",
	"small",
	"label",
	"time",
	"abbr",
	"b",
	"i",
	"u"
]);
function inferWrapperLayout(children, variant, className) {
	const childEl = React$1.isValidElement(children) ? children : null;
	const tag = childEl && typeof childEl.type === "string" ? childEl.type : null;
	const tokens = `${childEl && typeof childEl.props?.className === "string" ? childEl.props.className : ""} ${className ?? ""}`.trim().split(/\s+/);
	const wantsFullWidth = tokens.includes("w-full") || tokens.includes("flex-1");
	if (variant === "card" || wantsFullWidth || tag !== null && BLOCK_CONTAINER_TAGS.has(tag)) return {
		inlineHost: false,
		fitWidth: false,
		wrapperLayoutClass: "flex flex-col min-w-0 w-full max-w-full",
		innerLayoutClass: "flex flex-col min-w-0 w-full"
	};
	if (tag !== null && BLOCK_TEXT_TAGS.has(tag)) return {
		inlineHost: false,
		fitWidth: true,
		wrapperLayoutClass: "flex flex-col min-w-0 w-fit max-w-full",
		innerLayoutClass: "flex flex-col min-w-0 max-w-full"
	};
	const inlineHost = typeof children === "string" || typeof children === "number" || tag !== null && INLINE_PHRASING_TAGS.has(tag);
	return {
		inlineHost,
		fitWidth: true,
		wrapperLayoutClass: cn("inline-flex min-w-0 w-fit max-w-full", inlineHost && "align-middle"),
		innerLayoutClass: inlineHost ? "inline-flex min-w-0 max-w-full" : "flex flex-col min-w-0 max-w-full"
	};
}
function renderSkeletonLineBars(lineCount, roundedClass, heightClass, inline = false) {
	const BarTag = inline ? "span" : "div";
	return Array.from({ length: lineCount }, (_, idx) => {
		const lineWidth = idx === lineCount - 1 ? "w-2/3" : idx % 2 === 1 ? "w-11/12" : "w-full";
		return /* @__PURE__ */ jsx(BarTag, {
			"aria-hidden": inline ? void 0 : "true",
			className: cn("vibe-skeleton-item", heightClass, lineWidth, roundedClass)
		}, idx);
	});
}
function Skeleton({ variant = "text", lines = 1, width, height, rounded, animated = true, loading, label, ref, style, className, children, "aria-label": ariaLabel, ...props }) {
	const isLoading = loading ?? true;
	const hasChildren = children !== void 0 && children !== null && typeof children !== "boolean";
	const lineCount = Math.max(1, Math.floor(lines));
	const animClass = animated ? "vibe-skeleton-animated" : "";
	const roundedClass = rounded ?? DEFAULT_ROUNDED[variant] ?? "rounded-md";
	const resolvedLabel = ariaLabel ?? label;
	const mergedStyle = width !== void 0 || height !== void 0 || style !== void 0 ? {
		...width !== void 0 ? { width } : {},
		...height !== void 0 ? { height } : {},
		...style
	} : void 0;
	if (hasChildren) {
		const { inlineHost, fitWidth, wrapperLayoutClass, innerLayoutClass } = inferWrapperLayout(children, variant, className);
		const HostTag = inlineHost ? "span" : "div";
		const ContentTag = inlineHost ? "span" : "div";
		return /* @__PURE__ */ jsxs(HostTag, {
			ref,
			"aria-busy": isLoading ? "true" : void 0,
			role: isLoading && resolvedLabel ? "status" : void 0,
			"aria-label": isLoading ? resolvedLabel : void 0,
			style: mergedStyle,
			className: cn("relative", wrapperLayoutClass, fitWidth && "vibe-skeleton-fit", roundedClass, isLoading && cn("vibe-skeleton", animClass), className),
			...props,
			children: [/* @__PURE__ */ jsx(ContentTag, {
				"aria-hidden": isLoading ? "true" : void 0,
				inert: isLoading || void 0,
				className: cn(innerLayoutClass, isLoading && "invisible pointer-events-none select-none"),
				children
			}, "content"), isLoading ? lineCount > 1 ? /* @__PURE__ */ jsx("span", {
				"aria-hidden": "true",
				className: "pointer-events-none absolute inset-0 flex flex-col justify-evenly py-0.5",
				children: renderSkeletonLineBars(lineCount, roundedClass, "h-3", true)
			}, "overlay") : /* @__PURE__ */ jsx("span", {
				"aria-hidden": "true",
				className: cn("vibe-skeleton-item pointer-events-none absolute inset-0", roundedClass)
			}, "overlay") : null]
		});
	}
	if (!isLoading) return null;
	if (variant === "card") return /* @__PURE__ */ jsxs("div", {
		ref,
		"aria-busy": "true",
		role: resolvedLabel ? "status" : void 0,
		"aria-label": resolvedLabel,
		style: mergedStyle,
		className: cn("vibe-skeleton vibe-skeleton-card bg-card border border-border rounded-xl p-4 space-y-3", animClass, className),
		...props,
		children: [/* @__PURE__ */ jsxs("div", {
			className: "flex items-center gap-3",
			"aria-hidden": "true",
			children: [/* @__PURE__ */ jsx("div", { className: "vibe-skeleton-item size-10 rounded-full shrink-0" }), /* @__PURE__ */ jsxs("div", {
				className: "flex-1 space-y-2",
				children: [/* @__PURE__ */ jsx("div", { className: "vibe-skeleton-item h-3.5 w-1/2 rounded-md" }), /* @__PURE__ */ jsx("div", { className: "vibe-skeleton-item h-3 w-1/3 rounded-md" })]
			})]
		}), /* @__PURE__ */ jsxs("div", {
			className: "space-y-2 pt-1",
			"aria-hidden": "true",
			children: [
				/* @__PURE__ */ jsx("div", { className: "vibe-skeleton-item h-3 w-full rounded-md" }),
				/* @__PURE__ */ jsx("div", { className: "vibe-skeleton-item h-3 w-11/12 rounded-md" }),
				/* @__PURE__ */ jsx("div", { className: "vibe-skeleton-item h-3 w-2/3 rounded-md" })
			]
		})]
	});
	if (variant === "text" && lineCount > 1) return /* @__PURE__ */ jsx("div", {
		ref,
		"aria-busy": "true",
		role: resolvedLabel ? "status" : void 0,
		"aria-label": resolvedLabel,
		style: mergedStyle,
		className: cn("vibe-skeleton flex flex-col gap-2 w-full", animClass, className),
		...props,
		children: renderSkeletonLineBars(lineCount, roundedClass, "h-3.5")
	});
	return /* @__PURE__ */ jsx("div", {
		ref,
		...resolvedLabel ? {
			role: "status",
			"aria-busy": true,
			"aria-label": resolvedLabel
		} : { "aria-hidden": true },
		style: mergedStyle,
		className: cn("vibe-skeleton vibe-skeleton-item", SHAPE_DEFAULTS[variant], roundedClass, animClass, className),
		...props
	});
}
//#endregion
export { Skeleton };
