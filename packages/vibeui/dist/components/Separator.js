'use client';
import { cn } from "../lib/cn.js";
import "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Separator.tsx
function Separator({ orientation = "horizontal", text, decorative = false, ref, className, children, ...props }) {
	if (orientation === "vertical") return /* @__PURE__ */ jsx("div", {
		ref,
		role: decorative ? "none" : "separator",
		"aria-orientation": decorative ? void 0 : "vertical",
		className: cn("vibe-separator vibe-separator-vertical inline-block self-stretch w-px bg-border my-1 shrink-0", className),
		...props
	});
	const hasText = text !== void 0 && text !== null && text !== "";
	const hasChildren = children !== void 0 && children !== null && children !== false && children !== "";
	const labelContent = hasText ? text : children;
	if (hasText || hasChildren) return /* @__PURE__ */ jsxs("div", {
		ref,
		role: decorative ? "none" : void 0,
		className: cn("vibe-separator vibe-separator-horizontal relative flex items-center w-full my-4 text-xs select-none", className),
		...props,
		children: [
			/* @__PURE__ */ jsx("div", {
				className: "grow border-t border-border",
				"aria-hidden": "true"
			}),
			/* @__PURE__ */ jsx("span", {
				className: "shrink-0 px-3 text-muted-foreground font-medium uppercase tracking-wider text-[11px]",
				children: labelContent
			}),
			/* @__PURE__ */ jsx("div", {
				className: "grow border-t border-border",
				"aria-hidden": "true"
			})
		]
	});
	return /* @__PURE__ */ jsx("div", {
		ref,
		role: decorative ? "none" : "separator",
		"aria-orientation": decorative ? void 0 : "horizontal",
		className: cn("vibe-separator vibe-separator-horizontal w-full border-t border-border my-4 shrink-0", className),
		...props
	});
}
//#endregion
export { Separator };
