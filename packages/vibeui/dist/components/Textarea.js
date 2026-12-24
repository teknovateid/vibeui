'use client';
import { cn } from "../lib/cn.js";
import { FieldMessage, buildDescribedBy } from "./Field.js";
import { useFieldError } from "./Form.js";
import { getFieldAnimationClass } from "./Input.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Textarea.tsx
var SIZE_CLASSES = {
	xs: {
		textPad: "text-xs py-1.5",
		radius: "px-2.5 rounded-md"
	},
	sm: {
		textPad: "text-xs py-1.5",
		radius: "px-3 rounded-md"
	},
	md: {
		textPad: "text-sm py-2",
		radius: "px-3.5 rounded-lg"
	},
	lg: {
		textPad: "text-sm py-2.5",
		radius: "px-4 rounded-lg"
	},
	xl: {
		textPad: "text-base py-3",
		radius: "px-5 rounded-xl"
	}
};
function getVariantClasses(variant, hasError) {
	if (hasError) switch (variant) {
		case "filled": return "bg-destructive/10 border border-destructive text-destructive placeholder:text-destructive/50 focus-visible:bg-background focus-visible:border-destructive focus-visible:ring-2 focus-visible:ring-destructive/20";
		case "flush": return "border-b border-destructive text-destructive placeholder:text-destructive/50 bg-transparent focus-visible:border-destructive focus-visible:ring-0";
		case "ghost": return "border-transparent text-destructive placeholder:text-destructive/50 bg-transparent focus-visible:ring-2 focus-visible:ring-destructive/20";
		default: return "border border-destructive bg-background text-destructive placeholder:text-destructive/50 focus-visible:border-destructive focus-visible:ring-2 focus-visible:ring-destructive/20";
	}
	switch (variant) {
		case "filled": return "bg-muted/60 border border-transparent text-foreground hover:bg-muted/80 focus-visible:bg-background focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/20";
		case "flush": return "border-b border-input text-foreground bg-transparent focus-visible:border-primary focus-visible:ring-0";
		case "ghost": return "border-transparent text-foreground bg-transparent hover:bg-muted/40 focus-visible:bg-transparent focus-visible:ring-2 focus-visible:ring-primary/20";
		case "outline": return "border border-input bg-background text-foreground shadow-2xs focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/20";
		default: return "border border-input bg-background text-foreground shadow-2xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/20";
	}
}
var Textarea = React$1.forwardRef(function Textarea({ id, name, label, required, description, info, error, errorName, size = "md", variant = "primary", animation = false, autoResize = false, showCount = false, maxLength, value, defaultValue, onChange, wrapperClassName, className, style, rows = 3, ...props }, ref) {
	const reactId = React$1.useId();
	const textareaId = id ?? name ?? `vibe-textarea-${reactId}`;
	const innerRef = React$1.useRef(null);
	const setRefs = React$1.useCallback((node) => {
		innerRef.current = node;
		if (typeof ref === "function") ref(node);
		else if (ref) ref.current = node;
	}, [ref]);
	const initialLength = typeof value === "string" ? value.length : typeof defaultValue === "string" ? defaultValue.length : 0;
	const [charCount, setCharCount] = React$1.useState(initialLength);
	const [supportsFieldSizing, setSupportsFieldSizing] = React$1.useState(false);
	React$1.useEffect(() => {
		if (typeof CSS !== "undefined" && typeof CSS.supports === "function") setSupportsFieldSizing(CSS.supports("field-sizing", "content"));
	}, []);
	const syncHeight = React$1.useCallback((el) => {
		if (!el || !autoResize || supportsFieldSizing) return;
		el.style.height = "auto";
		el.style.height = `${el.scrollHeight + 2}px`;
	}, [autoResize, supportsFieldSizing]);
	React$1.useEffect(() => {
		if (typeof value === "string") setCharCount(value.length);
		syncHeight(innerRef.current);
	}, [value, syncHeight]);
	const formError = useFieldError(errorName ?? name ?? "");
	const resolvedError = error !== void 0 ? error : formError;
	const hasError = Boolean(resolvedError);
	const sc = SIZE_CLASSES[size] ?? SIZE_CLASSES.md;
	const sizeClasses = variant === "flush" ? `${sc.textPad} px-0 rounded-none` : `${sc.textPad} ${sc.radius}`;
	const describedBy = buildDescribedBy(textareaId, {
		error: resolvedError,
		description,
		info
	});
	return /* @__PURE__ */ jsxs("div", {
		className: cn("vibe-textarea w-full", wrapperClassName),
		children: [
			label ? /* @__PURE__ */ jsxs("div", {
				className: "flex items-center justify-between mb-1.5 select-none",
				children: [/* @__PURE__ */ jsxs("label", {
					htmlFor: textareaId,
					className: "block text-xs font-semibold text-foreground",
					children: [label, required ? /* @__PURE__ */ jsx("span", {
						className: "text-destructive font-bold ml-0.5",
						"aria-hidden": "true",
						children: "*"
					}) : null]
				}), showCount && maxLength ? /* @__PURE__ */ jsxs("span", {
					id: `${textareaId}-counter`,
					className: "text-[11px] font-mono tabular-nums text-muted-foreground ml-auto",
					children: [
						charCount,
						"/",
						maxLength
					]
				}) : null]
			}) : null,
			description ? /* @__PURE__ */ jsx("p", {
				id: `${textareaId}-description`,
				className: "mb-1.5 text-xs text-muted-foreground",
				children: description
			}) : null,
			/* @__PURE__ */ jsxs("div", {
				className: "relative",
				children: [/* @__PURE__ */ jsx("textarea", {
					ref: setRefs,
					id: textareaId,
					name,
					rows,
					required,
					maxLength,
					value,
					defaultValue,
					"aria-invalid": hasError ? "true" : "false",
					"aria-describedby": describedBy,
					style: autoResize ? {
						fieldSizing: "content",
						...style
					} : style,
					onChange: (event) => {
						setCharCount(event.currentTarget.value.length);
						syncHeight(event.currentTarget);
						onChange?.(event);
					},
					className: cn("vibe-textarea-control block w-full transition-colors duration-150 placeholder:text-muted-foreground focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50 disabled:bg-muted/40 read-only:bg-muted/20 read-only:cursor-default", autoResize && "resize-none", sizeClasses, getVariantClasses(variant, hasError), getFieldAnimationClass(animation, hasError), className),
					...props
				}), showCount && maxLength && !label ? /* @__PURE__ */ jsx("div", {
					className: "flex justify-end mt-1",
					children: /* @__PURE__ */ jsxs("span", {
						id: `${textareaId}-counter`,
						className: "text-[11px] font-mono tabular-nums text-muted-foreground",
						children: [
							charCount,
							"/",
							maxLength
						]
					})
				}) : null]
			}),
			/* @__PURE__ */ jsx(FieldMessage, {
				id: textareaId,
				error: resolvedError,
				info,
				marginClassName: "mt-1"
			})
		]
	});
});
//#endregion
export { Textarea };
