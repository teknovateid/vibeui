'use client';
import { cn } from "../lib/cn.js";
import { VibeMotion } from "../lib/motion-engine.js";
import { canAnimateElement, hasWaapiSupport, playManagedMotion } from "../lib/motion.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Stat.tsx
var STAT_VARIANTS = {
	default: "bg-card border border-border shadow-2xs",
	outline: "bg-transparent border border-border shadow-none",
	flat: "bg-muted/50 border border-transparent shadow-none",
	muted: "bg-muted/50 border border-transparent shadow-none",
	elevated: "bg-card border border-border/80 shadow-md"
};
function resolveTrendStyle(trend) {
	if (trend === "up" || trend === "positive" || trend === "success") return {
		className: "bg-success/10 text-success border-success/20",
		dir: "up"
	};
	if (trend === "down" || trend === "negative" || trend === "destructive") return {
		className: "bg-destructive/10 text-destructive border-destructive/20",
		dir: "down"
	};
	return {
		className: "bg-muted text-muted-foreground border-border/60",
		dir: "neutral"
	};
}
function Stat({ label, title, value, change, trend = "neutral", description, icon, variant = "default", animation = "auto", href, target, rel, ref, renderAnchor, className, children, ...props }) {
	const displayLabel = label ?? title;
	const trendStyle = resolveTrendStyle(trend);
	const hasChange = change !== void 0 && change !== null;
	const hasDescription = description !== void 0 && description !== null && description !== "";
	const rootRef = React$1.useRef(null);
	const valueRef = React$1.useRef(null);
	const iconRef = React$1.useRef(null);
	const trendRef = React$1.useRef(null);
	React$1.useEffect(() => {
		const root = rootRef.current;
		if (!root || !canAnimateElement(animation) || !hasWaapiSupport()) return;
		let stopReveal;
		let countCtrl = null;
		let iconCtrl = null;
		let trendCtrl = null;
		stopReveal = VibeMotion.onReveal(root, () => {
			const v = valueRef.current;
			if (v && /\d/.test(v.textContent ?? "")) countCtrl = VibeMotion.countTo(v);
			if (iconRef.current) iconCtrl = playManagedMotion(iconRef.current, { scale: [
				.82,
				1.06,
				1
			] }, {
				ease: "bouncy",
				duration: .45
			});
			if (trendRef.current) trendCtrl = playManagedMotion(trendRef.current, {
				opacity: [.001, 1],
				y: [4, 0]
			}, {
				duration: .3,
				ease: "outExpo",
				delay: .12
			});
		});
		return () => {
			stopReveal?.();
			countCtrl?.stop?.();
			iconCtrl?.stop?.();
			trendCtrl?.stop?.();
		};
	}, [animation, value]);
	const content = /* @__PURE__ */ jsxs(Fragment, { children: [
		/* @__PURE__ */ jsxs("div", {
			className: "flex items-start justify-between gap-3",
			children: [/* @__PURE__ */ jsxs("div", {
				className: "min-w-0 space-y-1",
				children: [displayLabel ? /* @__PURE__ */ jsx("p", {
					className: "vibe-stat-label text-xs sm:text-sm font-medium text-muted-foreground truncate",
					children: displayLabel
				}) : null, value !== void 0 && value !== null ? /* @__PURE__ */ jsx("div", {
					ref: valueRef,
					className: "vibe-stat-value text-2xl sm:text-3xl font-bold tracking-tight text-foreground tabular-nums",
					children: value
				}) : null]
			}), icon ? /* @__PURE__ */ jsx("div", {
				ref: iconRef,
				className: "vibe-stat-icon shrink-0 size-10 rounded-lg bg-muted/70 text-muted-foreground border border-border/60 flex items-center justify-center [&>svg]:size-5",
				"aria-hidden": "true",
				children: icon
			}) : null]
		}),
		hasChange || hasDescription ? /* @__PURE__ */ jsxs("div", {
			className: "vibe-stat-meta flex flex-wrap items-center gap-2 text-xs",
			children: [hasChange ? /* @__PURE__ */ jsxs("span", {
				ref: trendRef,
				className: cn("vibe-stat-trend inline-flex items-center gap-1 rounded-full border px-2 py-0.5 font-medium tabular-nums", trendStyle.className),
				children: [trendStyle.dir === "up" ? /* @__PURE__ */ jsxs("svg", {
					className: "size-3",
					viewBox: "0 0 24 24",
					fill: "none",
					stroke: "currentColor",
					strokeWidth: "2",
					strokeLinecap: "round",
					strokeLinejoin: "round",
					"aria-hidden": "true",
					children: [/* @__PURE__ */ jsx("path", { d: "m7 17 10-10" }), /* @__PURE__ */ jsx("path", { d: "M7 7h10v10" })]
				}) : trendStyle.dir === "down" ? /* @__PURE__ */ jsxs("svg", {
					className: "size-3",
					viewBox: "0 0 24 24",
					fill: "none",
					stroke: "currentColor",
					strokeWidth: "2",
					strokeLinecap: "round",
					strokeLinejoin: "round",
					"aria-hidden": "true",
					children: [/* @__PURE__ */ jsx("path", { d: "m7 7 10 10" }), /* @__PURE__ */ jsx("path", { d: "M17 7v10H7" })]
				}) : null, /* @__PURE__ */ jsx("span", { children: change })]
			}) : null, hasDescription ? /* @__PURE__ */ jsx("span", {
				className: "vibe-stat-description text-muted-foreground",
				children: description
			}) : null]
		}) : null,
		children ? /* @__PURE__ */ jsx("div", {
			className: "vibe-stat-extra pt-1",
			children
		}) : null
	] });
	const classes = cn("vibe-stat flex flex-col gap-3 rounded-xl p-4 sm:p-5 text-card-foreground transition-colors", STAT_VARIANTS[variant] ?? STAT_VARIANTS.default, href && "hover:border-primary/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background", className);
	if (href) {
		const anchorProps = {
			...props,
			href,
			...target !== void 0 ? { target } : {},
			...rel !== void 0 ? { rel } : {},
			className: classes
		};
		if (renderAnchor) return /* @__PURE__ */ jsx(Fragment, { children: renderAnchor({
			...anchorProps,
			children: content
		}) });
		return /* @__PURE__ */ jsx("a", {
			ref: (node) => {
				rootRef.current = node;
				if (typeof ref === "function") ref(node);
				else if (ref && typeof ref === "object") ref.current = node;
			},
			...anchorProps,
			children: content
		});
	}
	return /* @__PURE__ */ jsx("div", {
		ref: (node) => {
			rootRef.current = node;
			if (typeof ref === "function") ref(node);
			else if (ref && typeof ref === "object") ref.current = node;
		},
		className: classes,
		...props,
		children: content
	});
}
//#endregion
export { Stat };
