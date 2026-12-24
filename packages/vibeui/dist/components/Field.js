'use client';
import { cn } from "../lib/cn.js";
import "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Field.tsx
function FieldLabel({ labelId, htmlFor, label, required = false, description, descriptionId, labelClassName, descriptionClassName }) {
	if (!label && !description) return null;
	return /* @__PURE__ */ jsxs(Fragment, { children: [label ? /* @__PURE__ */ jsxs("label", {
		id: labelId,
		htmlFor,
		className: cn("block text-xs font-semibold text-foreground mb-1.5 select-none", labelClassName),
		children: [label, required ? /* @__PURE__ */ jsx("span", {
			className: "text-destructive font-bold ml-0.5",
			"aria-hidden": "true",
			children: "*"
		}) : null]
	}) : null, description ? /* @__PURE__ */ jsx("p", {
		id: descriptionId,
		className: cn("mb-1.5 text-xs text-muted-foreground", descriptionClassName),
		children: description
	}) : null] });
}
function FieldMessage({ id, error, info, marginClassName = "mt-1.5", className }) {
	const errorMessage = typeof error === "string" && error.trim() !== "" ? error : null;
	if (errorMessage) return /* @__PURE__ */ jsxs("p", {
		id: id ? `${id}-error` : void 0,
		role: "alert",
		className: cn(marginClassName, "text-xs font-medium text-destructive flex items-center gap-1", className),
		children: [/* @__PURE__ */ jsxs("svg", {
			className: "size-3.5 shrink-0",
			"aria-hidden": "true",
			xmlns: "http://www.w3.org/2000/svg",
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: "1.5",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			children: [
				/* @__PURE__ */ jsx("circle", {
					cx: "12",
					cy: "12",
					r: "10"
				}),
				/* @__PURE__ */ jsx("line", {
					x1: "12",
					y1: "7.5",
					x2: "12",
					y2: "12.75"
				}),
				/* @__PURE__ */ jsx("circle", {
					cx: "12",
					cy: "16.25",
					r: "1.15",
					fill: "currentColor",
					stroke: "none"
				})
			]
		}), /* @__PURE__ */ jsx("span", { children: errorMessage })]
	});
	if (info !== void 0 && info !== null && info !== "") return /* @__PURE__ */ jsx("p", {
		id: id ? `${id}-info` : void 0,
		className: cn(marginClassName, "text-xs text-muted-foreground"),
		children: info
	});
	return null;
}
function buildDescribedBy(id, options) {
	const ids = [];
	const hasErrorMessage = typeof options.error === "string" && options.error.trim() !== "";
	if (hasErrorMessage) ids.push(`${id}-error`);
	if (options.description !== void 0 && options.description !== null && options.description !== "") ids.push(`${id}-description`);
	if (options.info !== void 0 && options.info !== null && options.info !== "" && !hasErrorMessage) ids.push(`${id}-info`);
	return ids.length > 0 ? ids.join(" ") : void 0;
}
//#endregion
export { FieldLabel, FieldMessage, buildDescribedBy };
