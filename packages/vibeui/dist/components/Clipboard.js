'use client';
import { cn } from "../lib/cn.js";
import { FieldLabel } from "./Field.js";
import { Button } from "./Button.js";
import { useOptionalVibeToast } from "./Toast.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Clipboard.tsx
var BOX_SIZES = {
	xs: {
		h: "h-7",
		text: "text-xs",
		radius: "rounded-md",
		pad: "pl-2.5 pr-1",
		trigger: "size-5",
		icon: "size-3.5",
		affix: "text-xs"
	},
	sm: {
		h: "h-8",
		text: "text-xs",
		radius: "rounded-md",
		pad: "pl-3 pr-1",
		trigger: "size-6",
		icon: "size-3.5",
		affix: "text-xs"
	},
	md: {
		h: "h-9",
		text: "text-sm",
		radius: "rounded-lg",
		pad: "pl-3.5 pr-1.5",
		trigger: "size-7",
		icon: "size-4",
		affix: "text-xs"
	},
	lg: {
		h: "h-10",
		text: "text-sm",
		radius: "rounded-lg",
		pad: "pl-4 pr-1.5",
		trigger: "size-7.5",
		icon: "size-4.5",
		affix: "text-sm"
	},
	xl: {
		h: "h-11",
		text: "text-base",
		radius: "rounded-xl",
		pad: "pl-5 pr-2",
		trigger: "size-8",
		icon: "size-5",
		affix: "text-sm"
	}
};
var BUBBLE_POSITIONS = {
	top: "bottom-full left-1/2 -translate-x-1/2 mb-1.5",
	bottom: "top-full left-1/2 -translate-x-1/2 mt-1.5",
	left: "right-full top-1/2 -translate-y-1/2 mr-1.5",
	right: "left-full top-1/2 -translate-y-1/2 ml-1.5"
};
async function copyTextToClipboard(text) {
	if (typeof navigator !== "undefined" && navigator.clipboard?.writeText) try {
		await navigator.clipboard.writeText(text);
		return true;
	} catch {}
	if (typeof document === "undefined") return false;
	const textarea = document.createElement("textarea");
	textarea.value = text;
	textarea.setAttribute("readonly", "");
	textarea.style.position = "fixed";
	textarea.style.opacity = "0";
	document.body.appendChild(textarea);
	textarea.select();
	let ok = false;
	try {
		ok = document.execCommand("copy");
	} catch {
		ok = false;
	}
	document.body.removeChild(textarea);
	return ok;
}
function Clipboard({ value, target, label, description, prefix, icon, variant = "outline", size = "md", mode, masked = false, disabled = false, buttonText, copyLabel, copiedText, copiedLabel, failedText, failedLabel, bubble = "top", toast: toastProp = false, duration = 2e3, ariaLabel, tooltip, showLabel = "Show value", hideLabel = "Hide value", children, ref, className, wrapperClassName, onCopy }) {
	const sourceId = `vibe-clipboard-${React$1.useId()}`;
	const toastApi = useOptionalVibeToast();
	const [status, setStatus] = React$1.useState("idle");
	const [revealed, setRevealed] = React$1.useState(false);
	const timerRef = React$1.useRef(null);
	const idleLabel = buttonText ?? copyLabel;
	const hasButtonText = Boolean(idleLabel || children);
	const doneLabel = copiedText ?? copiedLabel ?? "Copied!";
	const errLabel = failedText ?? failedLabel ?? "Failed";
	React$1.useEffect(() => {
		return () => {
			if (timerRef.current !== null) window.clearTimeout(timerRef.current);
		};
	}, []);
	const normalizedVariant = variant === "input" ? "field" : variant === "box" ? "code" : variant;
	const baseSize = size.startsWith("icon-") ? size.slice(5) : size;
	const isBoxMode = mode ? mode === "box" : normalizedVariant === "field" || normalizedVariant === "code";
	const showButtonLabel = !isBoxMode && hasButtonText;
	const resolvedAriaLabel = ariaLabel ?? tooltip ?? (typeof label === "string" && label.trim() !== "" ? `Copy ${label}` : "Copy value");
	const bs = BOX_SIZES[baseSize] ?? BOX_SIZES.md;
	const resolveTargetText = () => {
		if (target && typeof document !== "undefined") {
			let el = document.getElementById(target);
			if (!el) try {
				el = document.querySelector(target);
			} catch {
				el = null;
			}
			if (el) {
				if ("value" in el && typeof el.value === "string") return el.value;
				const text = el.textContent?.trim() ?? "";
				if (text !== "") return text;
			}
		}
		if (value !== void 0) return value;
		return "";
	};
	const handleCopy = async () => {
		if (disabled) return;
		const text = resolveTargetText();
		const ok = await copyTextToClipboard(text);
		setStatus(ok ? "copied" : "failed");
		if (ok) {
			onCopy?.(text);
			if (toastProp && toastApi) toastApi.success(typeof toastProp === "string" ? toastProp : doneLabel);
		} else if (toastProp && toastApi) toastApi.error(errLabel);
		if (timerRef.current !== null) window.clearTimeout(timerRef.current);
		timerRef.current = window.setTimeout(() => setStatus("idle"), Math.max(300, duration));
	};
	const buttonVariant = isBoxMode ? "ghost" : normalizedVariant === "outline" || normalizedVariant === "ghost" || normalizedVariant === "primary" || normalizedVariant === "secondary" || normalizedVariant === "surface" ? normalizedVariant : "outline";
	const iconSizeMap = {
		xs: "icon-xs",
		sm: "icon-sm",
		md: "icon-md",
		lg: "icon-lg",
		xl: "icon-xl"
	};
	const defaultIdleIcon = /* @__PURE__ */ jsxs("svg", {
		className: bs.icon,
		viewBox: "0 0 24 24",
		fill: "none",
		stroke: "currentColor",
		strokeWidth: "1.5",
		strokeLinecap: "round",
		strokeLinejoin: "round",
		"aria-hidden": "true",
		children: [/* @__PURE__ */ jsx("rect", {
			width: "13",
			height: "13",
			x: "9",
			y: "9",
			rx: "2"
		}), /* @__PURE__ */ jsx("path", { d: "M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" })]
	});
	const copyButton = /* @__PURE__ */ jsxs(Button, {
		type: "button",
		variant: buttonVariant,
		size: isBoxMode ? "icon-xs" : showButtonLabel ? baseSize : iconSizeMap[baseSize],
		disabled,
		onClick: handleCopy,
		"aria-label": !showButtonLabel ? resolvedAriaLabel : void 0,
		title: tooltip ?? (!showButtonLabel ? copyLabel ?? resolvedAriaLabel : void 0),
		className: cn("vibe-clipboard-trigger", status === "copied" && "is-copied", status === "failed" && "is-failed", isBoxMode && cn(bs.trigger, "relative p-0 rounded-md text-muted-foreground hover:text-foreground before:content-[''] before:absolute before:inset-1/2 before:-translate-1/2 before:size-6")),
		children: [
			/* @__PURE__ */ jsxs("span", {
				className: "vibe-clipboard-state-idle inline-flex items-center gap-1.5",
				children: [!isBoxMode && icon ? icon : defaultIdleIcon, showButtonLabel ? /* @__PURE__ */ jsx("span", { children: idleLabel ?? children }) : null]
			}),
			/* @__PURE__ */ jsxs("span", {
				className: "vibe-clipboard-state-copied items-center gap-1.5",
				children: [/* @__PURE__ */ jsx("svg", {
					className: bs.icon,
					viewBox: "0 0 24 24",
					fill: "none",
					stroke: "currentColor",
					strokeWidth: "2",
					strokeLinecap: "round",
					strokeLinejoin: "round",
					"aria-hidden": "true",
					children: /* @__PURE__ */ jsx("path", { d: "M4 12l5 5L20 7" })
				}), showButtonLabel ? /* @__PURE__ */ jsx("span", { children: doneLabel }) : null]
			}),
			/* @__PURE__ */ jsxs("span", {
				className: "vibe-clipboard-state-failed items-center gap-1.5",
				children: [/* @__PURE__ */ jsxs("svg", {
					className: bs.icon,
					viewBox: "0 0 24 24",
					fill: "none",
					stroke: "currentColor",
					strokeWidth: "2",
					strokeLinecap: "round",
					strokeLinejoin: "round",
					"aria-hidden": "true",
					children: [/* @__PURE__ */ jsx("circle", {
						cx: "12",
						cy: "12",
						r: "10"
					}), /* @__PURE__ */ jsx("path", { d: "M12 8v4m0 4h.01" })]
				}), showButtonLabel ? /* @__PURE__ */ jsx("span", { children: errLabel }) : null]
			})
		]
	});
	const statusRegion = /* @__PURE__ */ jsx("span", {
		role: "status",
		"aria-live": "polite",
		className: cn("vibe-clipboard-status", bubble ? cn("vibe-clipboard-tip absolute px-2 py-0.5 rounded-md text-[11px] font-medium bg-foreground text-background shadow-sm whitespace-nowrap z-20 select-none", BUBBLE_POSITIONS[bubble]) : "sr-only"),
		children: status === "copied" ? doneLabel : status === "failed" ? errLabel : ""
	});
	if (!isBoxMode) return /* @__PURE__ */ jsxs("span", {
		ref,
		className: cn("vibe-clipboard relative inline-flex items-center", wrapperClassName, className),
		children: [copyButton, statusRegion]
	});
	const boxSurfaceClasses = normalizedVariant === "code" ? "bg-muted/60 border-border font-mono" : "bg-background border-input focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20 shadow-2xs";
	const displayVal = value ?? "";
	return /* @__PURE__ */ jsxs("div", {
		ref,
		className: cn("vibe-clipboard-box w-full", wrapperClassName),
		children: [/* @__PURE__ */ jsx(FieldLabel, {
			htmlFor: sourceId,
			label,
			description,
			descriptionId: description ? `${sourceId}-description` : void 0
		}), /* @__PURE__ */ jsxs("div", {
			className: cn("vibe-clipboard relative flex items-center gap-2 w-full border transition-colors duration-150", bs.h, bs.text, bs.radius, bs.pad, boxSurfaceClasses, disabled && "opacity-50 pointer-events-none bg-muted/40", className),
			children: [
				icon || prefix ? /* @__PURE__ */ jsxs("span", {
					className: cn("inline-flex items-center gap-1.5 shrink-0 text-muted-foreground select-none", bs.affix),
					children: [icon ? /* @__PURE__ */ jsx("span", {
						"aria-hidden": "true",
						className: cn(bs.icon, "flex items-center justify-center shrink-0 [&>svg]:size-full"),
						children: icon
					}) : null, prefix ? /* @__PURE__ */ jsx("span", {
						className: "font-semibold",
						children: prefix
					}) : null]
				}) : null,
				normalizedVariant === "code" && !masked ? /* @__PURE__ */ jsx("code", {
					id: sourceId,
					className: "flex-1 min-w-0 truncate text-foreground select-all cursor-text",
					children: displayVal !== "" ? displayVal : children
				}) : /* @__PURE__ */ jsx("input", {
					id: sourceId,
					type: masked && !revealed ? "password" : "text",
					readOnly: true,
					disabled,
					value: displayVal,
					"aria-label": !label ? ariaLabel ?? tooltip ?? "Copy value" : void 0,
					"aria-describedby": description ? `${sourceId}-description` : void 0,
					className: cn("flex-1 min-w-0 h-full bg-transparent border-0 p-0 text-foreground focus:outline-none focus:ring-0 select-all cursor-text", normalizedVariant === "code" && "font-mono")
				}),
				/* @__PURE__ */ jsxs("div", {
					className: "relative inline-flex items-center gap-1 shrink-0",
					children: [
						masked ? /* @__PURE__ */ jsx("button", {
							type: "button",
							disabled,
							onClick: () => setRevealed((prev) => !prev),
							"aria-label": revealed ? hideLabel : showLabel,
							title: revealed ? hideLabel : showLabel,
							"aria-pressed": revealed,
							className: cn(bs.trigger, "relative inline-flex items-center justify-center rounded-md text-muted-foreground hover:text-foreground hover:bg-muted/80 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring before:content-[''] before:absolute before:inset-1/2 before:-translate-1/2 before:size-6"),
							children: revealed ? /* @__PURE__ */ jsx("svg", {
								className: bs.icon,
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: "1.5",
								strokeLinecap: "round",
								strokeLinejoin: "round",
								"aria-hidden": "true",
								children: /* @__PURE__ */ jsx("path", { d: "M2 2l20 20M9.88 9.88A3 3 0 1 0 14.12 14.12M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68M6.61 6.61A13.53 13.53 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61" })
							}) : /* @__PURE__ */ jsxs("svg", {
								className: bs.icon,
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: "1.5",
								strokeLinecap: "round",
								strokeLinejoin: "round",
								"aria-hidden": "true",
								children: [/* @__PURE__ */ jsx("path", { d: "M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" }), /* @__PURE__ */ jsx("circle", {
									cx: "12",
									cy: "12",
									r: "3"
								})]
							})
						}) : null,
						copyButton,
						statusRegion
					]
				})
			]
		})]
	});
}
//#endregion
export { Clipboard };
