'use client';
import { cn } from "../lib/cn.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/List.tsx
var VARIANT_CLASSES = {
	bordered: "vibe-list-surface bg-card border border-border text-card-foreground shadow-2xs overflow-hidden",
	divided: "vibe-list-surface bg-card border border-border text-card-foreground shadow-2xs overflow-hidden divide-y divide-border/70",
	flush: "bg-transparent text-foreground divide-y divide-border/70",
	default: "bg-transparent text-foreground flex flex-col gap-1.5"
};
var MARKER_CLASSES = {
	none: "list-none",
	disc: "list-disc list-inside",
	decimal: "list-decimal list-inside"
};
var List = React$1.forwardRef(function List({ as = "ul", variant = "divided", size = "md", marker = "none", hover = false, horizontal = false, className, children, ...rest }, ref) {
	const normalizedMarker = as === "dl" ? "none" : marker;
	const baseVariant = VARIANT_CLASSES[variant];
	const variantClass = horizontal && (variant === "divided" || variant === "flush") ? baseVariant.replace("divide-y divide-border/70", "") : baseVariant;
	const layoutClass = horizontal ? variant === "divided" || variant === "flush" ? "flex flex-wrap items-stretch divide-y-0 divide-x divide-border/70" : "flex flex-wrap items-center gap-2" : "";
	return React$1.createElement(as, {
		...rest,
		ref,
		"data-variant": variant,
		"data-size": size,
		"data-hover": hover ? "true" : "false",
		className: cn("vibe-list group/vlist w-full", variantClass, MARKER_CLASSES[normalizedMarker], layoutClass, className)
	}, children);
});
var ITEM_PAD_CLASS = "px-4 py-3 group-data-[size=sm]/vlist:px-3 group-data-[size=sm]/vlist:py-2 group-data-[size=lg]/vlist:px-5 group-data-[size=lg]/vlist:py-4";
var ListItem = React$1.forwardRef(function ListItem({ title, description, leading, trailing, href, renderAnchor, onClick, active = false, disabled = false, className, children, ...rest }, ref) {
	const isLink = Boolean(href) && !disabled;
	const isButton = !isLink && Boolean(onClick) && !disabled;
	const isInteractive = isLink || isButton;
	const hasStructured = Boolean(title) || Boolean(description) || Boolean(leading) || Boolean(trailing);
	const stateClass = cn(active && "bg-muted/70 text-foreground font-medium", disabled && "opacity-50 pointer-events-none select-none", !disabled && !active && "group-data-[hover=true]/vlist:hover:bg-muted/50 transition-colors", isInteractive && "hover:bg-muted/50 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-ring");
	const innerContent = /* @__PURE__ */ jsxs(Fragment, { children: [
		leading ? /* @__PURE__ */ jsx("span", {
			className: "shrink-0 inline-flex items-center justify-center",
			children: leading
		}) : null,
		/* @__PURE__ */ jsxs("span", {
			className: "min-w-0 flex-1",
			children: [
				title ? /* @__PURE__ */ jsx("span", {
					className: "block text-sm font-medium text-foreground truncate",
					children: title
				}) : null,
				description ? /* @__PURE__ */ jsx("span", {
					className: "block text-xs text-muted-foreground leading-relaxed mt-0.5",
					children: description
				}) : null,
				children
			]
		}),
		trailing ? /* @__PURE__ */ jsx("span", {
			className: "shrink-0 inline-flex items-center gap-2 text-xs text-muted-foreground",
			children: trailing
		}) : null
	] });
	return /* @__PURE__ */ jsx("li", {
		ref,
		"aria-current": active ? "true" : void 0,
		"aria-disabled": disabled ? "true" : void 0,
		className: cn("vibe-list-item relative", !isInteractive && cn(ITEM_PAD_CLASS, stateClass), className),
		...rest,
		children: isLink && href ? renderAnchor ? renderAnchor({
			href,
			"aria-current": active ? "true" : void 0,
			onClick,
			className: cn("flex items-center gap-3 w-full text-left", ITEM_PAD_CLASS, stateClass),
			children: innerContent
		}) : /* @__PURE__ */ jsx("a", {
			href,
			"aria-current": active ? "true" : void 0,
			onClick,
			className: cn("flex items-center gap-3 w-full text-left", ITEM_PAD_CLASS, stateClass),
			children: innerContent
		}) : isButton ? /* @__PURE__ */ jsx("button", {
			type: "button",
			"aria-current": active ? "true" : void 0,
			onClick,
			className: cn("flex items-center gap-3 w-full text-left cursor-pointer", ITEM_PAD_CLASS, stateClass),
			children: innerContent
		}) : hasStructured ? /* @__PURE__ */ jsx("div", {
			className: "flex items-center gap-3 w-full",
			children: innerContent
		}) : children
	});
});
function ListHeader({ actions, className, children, ...rest }) {
	return /* @__PURE__ */ jsxs("li", {
		role: "presentation",
		className: cn("vibe-list-header flex items-center justify-between gap-3 bg-muted/40 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-muted-foreground group-data-[size=sm]/vlist:px-3 group-data-[size=sm]/vlist:py-1.5 group-data-[size=lg]/vlist:px-5 group-data-[size=lg]/vlist:py-2.5", className),
		...rest,
		children: [/* @__PURE__ */ jsx("span", {
			className: "min-w-0 truncate",
			children
		}), actions ? /* @__PURE__ */ jsx("span", {
			className: "shrink-0 inline-flex items-center gap-1.5 normal-case tracking-normal font-normal",
			children: actions
		}) : null]
	});
}
function ListDetail({ label, value, stacked = false, className, children, ...rest }) {
	return /* @__PURE__ */ jsxs("div", {
		className: cn("vibe-list-detail", ITEM_PAD_CLASS, stacked ? "flex flex-col gap-1" : "grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4 items-baseline", className),
		...rest,
		children: [/* @__PURE__ */ jsx("dt", {
			className: "text-xs font-medium text-muted-foreground sm:col-span-1",
			children: label
		}), /* @__PURE__ */ jsx("dd", {
			className: cn("text-sm text-foreground min-w-0", !stacked && "sm:col-span-2"),
			children: children ?? value
		})]
	});
}
function ListEmpty({ title, description, className, children, ...rest }) {
	return /* @__PURE__ */ jsxs("li", {
		className: cn("vibe-list-empty px-4 py-8 text-center flex flex-col items-center justify-center gap-1.5", className),
		...rest,
		children: [
			title ? /* @__PURE__ */ jsx("p", {
				className: "text-sm font-medium text-foreground",
				children: title
			}) : null,
			description ? /* @__PURE__ */ jsx("p", {
				className: "text-xs text-muted-foreground max-w-sm leading-relaxed",
				children: description
			}) : null,
			children ? /* @__PURE__ */ jsx("div", {
				className: "mt-2 flex flex-wrap items-center justify-center gap-2",
				children
			}) : null
		]
	});
}
//#endregion
export { List, ListDetail, ListEmpty, ListHeader, ListItem };
