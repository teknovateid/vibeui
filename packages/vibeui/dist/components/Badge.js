'use client';
import { cn } from "../lib/cn.js";
import { useState } from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Badge.tsx
var VARIANT_CLASSES = {
	default: "bg-primary text-primary-foreground shadow-2xs",
	primary: "bg-primary text-primary-foreground shadow-2xs",
	secondary: "bg-secondary text-secondary-foreground",
	outline: "border border-border text-foreground bg-transparent",
	ghost: "text-muted-foreground hover:bg-muted hover:text-foreground",
	destructive: "bg-destructive/15 text-destructive border border-destructive/20",
	danger: "bg-destructive/15 text-destructive border border-destructive/20",
	success: "bg-success/15 text-success border border-success/20",
	warning: "bg-warning/15 text-warning border border-warning/20",
	info: "bg-info/15 text-info border border-info/20"
};
var SIZE_CLASSES = {
	xs: "h-4 px-1.5 text-[10px] gap-1",
	sm: "h-5 px-2 text-[11px] gap-1",
	md: "h-6 px-2.5 text-xs font-semibold gap-1.5",
	lg: "h-7 px-3 text-xs font-semibold gap-1.5",
	xl: "h-8 px-3.5 text-sm font-semibold gap-2"
};
var DOT_COLOR_CLASSES = {
	default: "bg-primary-foreground",
	primary: "bg-primary-foreground",
	secondary: "bg-secondary-foreground",
	outline: "bg-foreground",
	ghost: "bg-foreground",
	destructive: "bg-destructive",
	danger: "bg-destructive",
	success: "bg-success",
	warning: "bg-warning",
	info: "bg-info"
};
var ICON_SIZE_CLASSES = {
	xs: "size-2.5 [&>svg]:size-2.5",
	sm: "size-3 [&>svg]:size-3",
	md: "size-3.5 [&>svg]:size-3.5",
	lg: "size-3.5 [&>svg]:size-3.5",
	xl: "size-4 [&>svg]:size-4"
};
var DISMISS_SIZE_CLASSES = {
	xs: "size-2.5 [&>svg]:size-1.5",
	sm: "size-3 [&>svg]:size-2",
	md: "size-3.5 [&>svg]:size-2.5",
	lg: "size-4 [&>svg]:size-3",
	xl: "size-4.5 [&>svg]:size-3"
};
var ANIMATION_CLASSES = {
	pulse: "animate-vibe-pulse",
	pop: "animate-vibe-pop",
	bounce: "animate-vibe-pop",
	shake: "animate-vibe-shake",
	wobble: "animate-vibe-wobble"
};
function Badge({ variant = "default", size = "md", dot = false, dotPulse = false, pulse = false, animation = false, dismissible = false, onDismiss, dismissLabel = "Remove", icon, trailingIcon, prefix, suffix, href, target, rel, download, ref, className, children, ...rest }) {
	const [dismissed, setDismissed] = useState(false);
	if (dismissed) return null;
	const showDismiss = Boolean(dismissible || onDismiss);
	const sizeHook = size !== "md" ? `vibe-badge-${size}` : "";
	const dotSize = size === "lg" || size === "xl" ? "size-2" : "size-1.5";
	const animClass = animation ? ANIMATION_CLASSES[animation] : pulse ? "animate-vibe-pulse" : "";
	const classes = cn("vibe-badge inline-flex items-center justify-center font-medium select-none whitespace-nowrap transition-colors duration-150", sizeHook, SIZE_CLASSES[size], VARIANT_CLASSES[variant], href && !showDismiss && "cursor-pointer hover:opacity-90 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-1", href && showDismiss && "hover:opacity-90", animClass, className);
	const innerContent = /* @__PURE__ */ jsxs(Fragment, { children: [
		dot && /* @__PURE__ */ jsxs("span", {
			className: cn("relative flex shrink-0", dotSize),
			"aria-hidden": "true",
			children: [dotPulse && /* @__PURE__ */ jsx("span", { className: cn("absolute inline-flex size-full animate-ping rounded-full opacity-75", DOT_COLOR_CLASSES[variant]) }), /* @__PURE__ */ jsx("span", { className: cn("relative inline-flex rounded-full", dotSize, DOT_COLOR_CLASSES[variant]) })]
		}),
		icon && /* @__PURE__ */ jsx("span", {
			className: cn("flex items-center justify-center shrink-0 [&>svg]:shrink-0", ICON_SIZE_CLASSES[size]),
			"aria-hidden": "true",
			children: icon
		}),
		prefix && /* @__PURE__ */ jsx("span", {
			className: "font-medium opacity-80 select-none",
			children: prefix
		}),
		children && /* @__PURE__ */ jsx("span", {
			className: "inline-flex items-center gap-1",
			children
		}),
		suffix && /* @__PURE__ */ jsx("span", {
			className: "font-medium opacity-80 select-none",
			children: suffix
		}),
		trailingIcon && /* @__PURE__ */ jsx("span", {
			className: cn("flex items-center justify-center shrink-0 [&>svg]:shrink-0", ICON_SIZE_CLASSES[size]),
			"aria-hidden": "true",
			children: trailingIcon
		})
	] });
	const dismissButton = showDismiss ? /* @__PURE__ */ jsx("button", {
		type: "button",
		onClick: (e) => {
			e.stopPropagation();
			if (dismissible) setDismissed(true);
			onDismiss?.();
		},
		"aria-label": dismissLabel,
		className: cn("relative shrink-0 -mr-0.5 rounded-full inline-flex items-center justify-center opacity-70 hover:opacity-100 hover:bg-foreground/10 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring before:content-[''] before:absolute before:inset-1/2 before:-translate-1/2 before:size-6", DISMISS_SIZE_CLASSES[size]),
		children: /* @__PURE__ */ jsx("svg", {
			className: "stroke-current",
			"aria-hidden": "true",
			viewBox: "0 0 24 24",
			fill: "none",
			strokeWidth: "1.5",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			children: /* @__PURE__ */ jsx("path", { d: "M19 5L5 19M19 19L5 5" })
		})
	}) : null;
	if (href && showDismiss) return /* @__PURE__ */ jsxs("span", {
		ref,
		className: classes,
		...rest,
		children: [/* @__PURE__ */ jsx("a", {
			href,
			target,
			rel,
			download,
			className: "inline-flex items-center gap-[inherit] cursor-pointer active:scale-[0.98] focus-visible:outline-none focus-visible:underline",
			children: innerContent
		}), dismissButton]
	});
	if (href) return /* @__PURE__ */ jsx("a", {
		ref,
		href,
		target,
		rel,
		download,
		className: classes,
		...rest,
		children: innerContent
	});
	return /* @__PURE__ */ jsxs("span", {
		ref,
		className: classes,
		...rest,
		children: [innerContent, dismissButton]
	});
}
//#endregion
export { Badge };
