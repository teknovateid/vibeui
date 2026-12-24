'use client';
import { cn } from "../lib/cn.js";
import "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Empty.tsx
var EMPTY_VARIANTS = {
	default: "bg-transparent border border-border/60 rounded-xl",
	card: "bg-card border border-border rounded-xl shadow-2xs",
	dashed: "bg-muted/25 border border-dashed border-border rounded-xl",
	compact: "bg-transparent border-0"
};
var EMPTY_SIZES = {
	sm: {
		pad: "px-4 py-6 gap-2.5",
		iconWrap: "size-10 rounded-lg [&>svg]:size-5",
		title: "text-sm",
		desc: "text-xs"
	},
	md: {
		pad: "px-6 py-10 gap-3",
		iconWrap: "size-12 rounded-xl [&>svg]:size-6",
		title: "text-sm sm:text-base",
		desc: "text-xs sm:text-sm"
	},
	lg: {
		pad: "px-8 py-14 gap-4",
		iconWrap: "size-14 rounded-2xl [&>svg]:size-7",
		title: "text-lg",
		desc: "text-sm"
	}
};
function renderPresetIcon(preset) {
	switch (preset) {
		case "search": return /* @__PURE__ */ jsxs("svg", {
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: "1.5",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: [/* @__PURE__ */ jsx("circle", {
				cx: "11",
				cy: "11",
				r: "7"
			}), /* @__PURE__ */ jsx("path", { d: "m20 20-3.5-3.5" })]
		});
		case "folder": return /* @__PURE__ */ jsx("svg", {
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: "1.5",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: /* @__PURE__ */ jsx("path", { d: "M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z" })
		});
		case "users": return /* @__PURE__ */ jsxs("svg", {
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: "1.5",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: [
				/* @__PURE__ */ jsx("path", { d: "M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" }),
				/* @__PURE__ */ jsx("circle", {
					cx: "9",
					cy: "7",
					r: "4"
				}),
				/* @__PURE__ */ jsx("path", { d: "M22 21v-2a4 4 0 0 0-3-3.87" }),
				/* @__PURE__ */ jsx("path", { d: "M16 3.13a4 4 0 0 1 0 7.75" })
			]
		});
		case "file": return /* @__PURE__ */ jsxs("svg", {
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: "1.5",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: [/* @__PURE__ */ jsx("path", { d: "M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2Z" }), /* @__PURE__ */ jsx("polyline", { points: "14 2 14 8 20 8" })]
		});
		case "database": return /* @__PURE__ */ jsxs("svg", {
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: "1.5",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: [
				/* @__PURE__ */ jsx("ellipse", {
					cx: "12",
					cy: "5",
					rx: "9",
					ry: "3"
				}),
				/* @__PURE__ */ jsx("path", { d: "M3 5v14a9 3 0 0 0 18 0V5" }),
				/* @__PURE__ */ jsx("path", { d: "M3 12a9 3 0 0 0 18 0" })
			]
		});
		case "chart": return /* @__PURE__ */ jsxs("svg", {
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: "1.5",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: [/* @__PURE__ */ jsx("path", { d: "M3 3v18h18" }), /* @__PURE__ */ jsx("path", { d: "m19 9-5 5-4-4-3 3" })]
		});
		case "checklist": return /* @__PURE__ */ jsxs("svg", {
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: "1.5",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: [/* @__PURE__ */ jsx("rect", {
				width: "18",
				height: "18",
				x: "3",
				y: "3",
				rx: "3"
			}), /* @__PURE__ */ jsx("path", { d: "M8 9h8M8 13h8M8 17h5" })]
		});
		default: return /* @__PURE__ */ jsxs("svg", {
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: "1.5",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: [/* @__PURE__ */ jsx("polyline", { points: "22 12 16 12 14 15 10 15 8 12 2 12" }), /* @__PURE__ */ jsx("path", { d: "M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z" })]
		});
	}
}
function Empty({ title, description, icon = "inbox", action, actions, variant = "default", size = "md", titleTag = "h3", locale, ref, className, children, ...props }) {
	const sc = EMPTY_SIZES[size] ?? EMPTY_SIZES.md;
	const resolvedActions = actions ?? action;
	const isPreset = typeof icon === "string" && [
		"inbox",
		"search",
		"folder",
		"users",
		"file",
		"database",
		"chart",
		"checklist"
	].includes(icon);
	const showIcon = icon !== false && icon !== null && icon !== void 0 && icon !== "" && icon !== "none";
	const TitleTag = titleTag;
	const isId = locale ? String(locale).toLowerCase().startsWith("id") : typeof document !== "undefined" && document.documentElement.lang?.toLowerCase().startsWith("id");
	const resolvedTitle = (title === void 0 || title === null || title === "") && (description === void 0 || description === null || description === "") && !resolvedActions && !children ? isId ? "Belum ada data" : "No data available" : title;
	return /* @__PURE__ */ jsxs("div", {
		ref,
		className: cn("vibe-empty flex flex-col items-center justify-center text-center w-full", sc.pad, EMPTY_VARIANTS[variant] ?? EMPTY_VARIANTS.default, className),
		...props,
		children: [
			showIcon && /* @__PURE__ */ jsx("div", {
				"aria-hidden": "true",
				className: cn("vibe-empty-icon inline-flex items-center justify-center bg-muted/70 text-muted-foreground border border-border/60", sc.iconWrap),
				children: isPreset ? renderPresetIcon(icon) : icon
			}),
			resolvedTitle ? /* @__PURE__ */ jsx(TitleTag, {
				className: cn("vibe-empty-title font-semibold text-foreground", sc.title),
				children: resolvedTitle
			}) : null,
			description ? /* @__PURE__ */ jsx("p", {
				className: cn("vibe-empty-description max-w-sm text-muted-foreground leading-relaxed", sc.desc),
				children: description
			}) : null,
			resolvedActions || children ? /* @__PURE__ */ jsxs("div", {
				className: "vibe-empty-actions mt-1 flex flex-wrap items-center justify-center gap-2",
				children: [resolvedActions, children]
			}) : null
		]
	});
}
//#endregion
export { Empty };
