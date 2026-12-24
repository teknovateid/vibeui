'use client';
import { cn } from "../lib/cn.js";
import { FieldLabel, FieldMessage, buildDescribedBy } from "./Field.js";
import { useFieldError } from "./Form.js";
import { INPUT_SIZE_CONFIG, getFieldAnimationClass, getInputVariantClasses } from "./Input.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/InputMultiple.tsx
var CHIP_COLORS = [
	"bg-info/15 text-info border-info/30 hover:bg-info/20",
	"bg-primary/15 text-primary border-primary/30 hover:bg-primary/20",
	"bg-success/15 text-success border-success/30 hover:bg-success/20",
	"bg-warning/15 text-warning border-warning/30 hover:bg-warning/20",
	"bg-purple-500/15 text-purple-600 dark:text-purple-400 border-purple-500/30 hover:bg-purple-500/20",
	"bg-pink-500/15 text-pink-600 dark:text-pink-400 border-pink-500/30 hover:bg-pink-500/20",
	"bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border-emerald-500/30 hover:bg-emerald-500/20",
	"bg-cyan-500/15 text-cyan-600 dark:text-cyan-400 border-cyan-500/30 hover:bg-cyan-500/20"
];
var STATIC_CHIP_VARIANTS = {
	default: "bg-muted/80 text-foreground border-border/70 hover:bg-muted",
	primary: "bg-primary text-primary-foreground border-transparent shadow-2xs",
	secondary: "bg-muted/80 text-foreground border-border/70 hover:bg-muted",
	outline: "bg-transparent text-foreground border-border hover:bg-muted",
	info: "bg-info/15 text-info border-info/30 hover:bg-info/20",
	success: "bg-success/15 text-success border-success/30 hover:bg-success/20",
	warning: "bg-warning/15 text-warning border-warning/30 hover:bg-warning/20",
	destructive: "bg-destructive/15 text-destructive border-destructive/30 hover:bg-destructive/20"
};
var TAG_BADGE_SIZES = {
	xs: {
		chip: "h-5 px-1.5 text-[10px] gap-1 rounded-sm",
		removeIcon: "size-2.5"
	},
	sm: {
		chip: "h-5.5 px-2 text-[11px] gap-1 rounded-sm",
		removeIcon: "size-2.5"
	},
	md: {
		chip: "h-6 px-2 text-xs gap-1.5 rounded-md",
		removeIcon: "size-3"
	},
	lg: {
		chip: "h-6.5 px-2.5 text-xs gap-1.5 rounded-md",
		removeIcon: "size-3"
	},
	xl: {
		chip: "h-7 px-3 text-sm gap-2 rounded-lg",
		removeIcon: "size-3.5"
	}
};
var TAG_CONTAINER_SIZES = {
	xs: {
		base: "min-h-7 py-0.5 gap-1 text-xs",
		padX: "px-2.5"
	},
	sm: {
		base: "min-h-8 py-1 gap-1.5 text-xs",
		padX: "px-3"
	},
	md: {
		base: "min-h-9 py-1 gap-1.5 text-sm",
		padX: "px-3.5"
	},
	lg: {
		base: "min-h-10 py-1.5 gap-2 text-sm",
		padX: "px-4"
	},
	xl: {
		base: "min-h-11 py-1.5 gap-2.5 text-base",
		padX: "px-5"
	}
};
function escapeRegExpChar(str) {
	return str.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
}
var InputMultiple = React$1.forwardRef(function InputMultiple({ id, name, label, description, info, error, errorName, value, defaultValue = [], onValueChange, placeholder = "Type & press Enter...", separator = ",", postSeparator, delimiters = [
	",",
	"Enter",
	";"
], maxItems, min, max, allowDuplicates = false, caseSensitive = false, clearable = false, copyable = false, badgeVariant = "auto", colorCycle = true, postFormat = "csv", size = "md", variant = "primary", animation = false, disabled = false, readOnly = false, required = false, wrapperClassName, className }, ref) {
	const reactId = React$1.useId();
	const inputId = id ?? name ?? `vibe-multiple-${reactId}`;
	const formError = useFieldError(errorName ?? name ?? "");
	const resolvedError = error !== void 0 ? error : formError;
	const hasError = Boolean(resolvedError);
	const sc = INPUT_SIZE_CONFIG[size] ?? INPUT_SIZE_CONFIG.md;
	const containerSize = TAG_CONTAINER_SIZES[size] ?? TAG_CONTAINER_SIZES.md;
	const badgeSize = TAG_BADGE_SIZES[size] ?? TAG_BADGE_SIZES.md;
	const describedBy = buildDescribedBy(inputId, {
		error: resolvedError,
		description,
		info
	});
	const limit = maxItems ?? max;
	const [uncontrolled, setUncontrolled] = React$1.useState(defaultValue);
	const [draft, setDraft] = React$1.useState("");
	const [copied, setCopied] = React$1.useState(false);
	const [statusMessage, setStatusMessage] = React$1.useState("");
	const inputRef = React$1.useRef(null);
	const setRefs = React$1.useCallback((node) => {
		inputRef.current = node;
		if (typeof ref === "function") ref(node);
		else if (ref) ref.current = node;
	}, [ref]);
	const tags = value !== void 0 ? value : uncontrolled;
	const announce = React$1.useCallback((message) => {
		setStatusMessage("");
		window.setTimeout(() => setStatusMessage(message), 20);
	}, []);
	const charSeps = React$1.useMemo(() => {
		const list = Array.isArray(delimiters) && delimiters.length > 0 ? [...delimiters] : [separator, ";"];
		if (separator && !list.includes(separator)) list.push(separator);
		return list.filter((s) => s !== "Enter").map(escapeRegExpChar);
	}, [delimiters, separator]);
	const parseItems = React$1.useCallback((raw) => {
		if (!raw) return [];
		const escaped = charSeps.length > 0 ? charSeps : [","];
		const regex = new RegExp(`[${escaped.join("")}\\r\\n]+`, "g");
		return raw.split(regex).map((s) => s.trim()).filter(Boolean);
	}, [charSeps]);
	const commit = (next) => {
		if (value === void 0) setUncontrolled(next);
		onValueChange?.(next);
	};
	const hasTag = (candidate, list) => {
		if (caseSensitive) return list.includes(candidate);
		const lower = candidate.toLowerCase();
		return list.some((t) => t.toLowerCase() === lower);
	};
	const addTags = (tokens) => {
		if (disabled || readOnly || tokens.length === 0) return;
		const merged = [...tags];
		let added = 0;
		let lastAdded = "";
		for (const token of tokens) {
			const clean = token.trim();
			if (!clean) continue;
			if (limit !== void 0 && merged.length >= limit) break;
			if (!allowDuplicates && hasTag(clean, merged)) continue;
			merged.push(clean);
			added += 1;
			lastAdded = clean;
		}
		if (added > 0) {
			commit(merged);
			announce(added === 1 ? `Added ${lastAdded}. ${merged.length} items.` : `Added ${added} items. ${merged.length} items.`);
		}
	};
	const addTag = (raw) => {
		if (disabled || readOnly) return;
		const tokens = parseItems(raw);
		if (tokens.length > 0) addTags(tokens);
		setDraft("");
	};
	const removeAt = (idx) => {
		if (disabled || readOnly) return;
		if (min !== void 0 && tags.length <= min) return;
		const removed = tags[idx];
		const next = tags.filter((_, i) => i !== idx);
		commit(next);
		if (removed !== void 0) announce(`Removed ${removed}. ${next.length} items.`);
		window.setTimeout(() => inputRef.current?.focus(), 0);
	};
	return /* @__PURE__ */ jsxs("div", {
		className: cn("vibe-input-multiple w-full", wrapperClassName),
		children: [
			/* @__PURE__ */ jsx(FieldLabel, {
				htmlFor: inputId,
				label,
				required,
				description,
				descriptionId: description ? `${inputId}-description` : void 0
			}),
			name && postFormat === "array" ? tags.map((tag, idx) => /* @__PURE__ */ jsx("input", {
				type: "hidden",
				name: name.endsWith("[]") ? name : `${name}[]`,
				value: tag
			}, `${tag}-${idx}`)) : name ? /* @__PURE__ */ jsx("input", {
				type: "hidden",
				name,
				value: postFormat === "json" ? JSON.stringify(tags) : tags.join(postSeparator ?? separator)
			}) : null,
			/* @__PURE__ */ jsxs("div", {
				onClick: () => inputRef.current?.focus(),
				className: cn("vibe-input-control relative w-full flex flex-wrap items-center transition-colors duration-150 cursor-text", containerSize.base, variant === "flush" ? "rounded-none px-0" : `${sc.radius} ${containerSize.padX}`, getInputVariantClasses(variant, hasError), disabled && "opacity-50 pointer-events-none bg-muted/40 cursor-not-allowed", !disabled && readOnly && "bg-muted/20 cursor-default", getFieldAnimationClass(animation, hasError), className),
				children: [
					tags.map((tag, idx) => {
						const chipTone = badgeVariant === "auto" || badgeVariant === "cycle" ? colorCycle || badgeVariant === "cycle" ? CHIP_COLORS[idx % CHIP_COLORS.length] : STATIC_CHIP_VARIANTS.default : STATIC_CHIP_VARIANTS[badgeVariant] ?? STATIC_CHIP_VARIANTS.default;
						const lockedByMin = min !== void 0 && tags.length <= min;
						return /* @__PURE__ */ jsxs("span", {
							className: cn("vibe-badge inline-flex items-center border font-medium select-none transition-colors shrink-0 max-w-full", badgeSize.chip, chipTone),
							children: [/* @__PURE__ */ jsx("span", {
								className: "truncate max-w-50",
								children: tag
							}), !disabled && !readOnly ? /* @__PURE__ */ jsx("button", {
								type: "button",
								"aria-label": `Remove ${tag}`,
								disabled: lockedByMin,
								onClick: (e) => {
									e.stopPropagation();
									removeAt(idx);
								},
								className: "relative inline-flex size-3.5 items-center justify-center rounded-xs hover:text-destructive hover:bg-destructive/10 transition-colors cursor-pointer leading-none shrink-0 before:content-[''] before:absolute before:-inset-1.5 before:min-w-6 before:min-h-6 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-30 disabled:cursor-not-allowed",
								children: /* @__PURE__ */ jsx("svg", {
									className: badgeSize.removeIcon,
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "2.25",
									"aria-hidden": "true",
									children: /* @__PURE__ */ jsx("path", {
										strokeLinecap: "round",
										strokeLinejoin: "round",
										d: "M18 6 6 18M6 6l12 12"
									})
								})
							}) : null]
						}, `${tag}-${idx}`);
					}),
					/* @__PURE__ */ jsx("input", {
						ref: setRefs,
						id: inputId,
						type: "text",
						value: draft,
						disabled,
						readOnly,
						required: required && tags.length === 0,
						placeholder: tags.length === 0 ? placeholder : "",
						"aria-invalid": hasError ? "true" : "false",
						"aria-describedby": describedBy,
						onPaste: (e) => {
							if (disabled || readOnly) return;
							const text = e.clipboardData?.getData("text");
							if (!text) return;
							if (!(charSeps.length > 0 && new RegExp(`[${charSeps.join("")}\\r\\n]`).test(text))) return;
							e.preventDefault();
							addTags(parseItems(text));
							setDraft("");
						},
						onChange: (e) => {
							const val = e.currentTarget.value;
							if (charSeps.length > 0 && new RegExp(`[${charSeps.join("")}]`).test(val)) {
								addTags(parseItems(val));
								setDraft("");
								return;
							}
							setDraft(val);
						},
						onKeyDown: (e) => {
							if (disabled || readOnly) return;
							if (e.key === "Enter" && (e.nativeEvent.isComposing || e.keyCode === 229)) {
								e.preventDefault();
								return;
							}
							if (e.key === "Enter" || e.key === separator || delimiters.includes(e.key)) {
								e.preventDefault();
								addTag(draft);
							} else if (e.key === "Backspace" && draft === "" && tags.length > 0) {
								e.preventDefault();
								removeAt(tags.length - 1);
							}
						},
						onBlur: () => addTag(draft),
						className: cn("flex-1 min-w-25 bg-transparent border-0 p-0 focus:outline-none focus:ring-0 text-foreground placeholder:text-muted-foreground font-medium leading-none", sc.inputFont)
					}),
					(copyable || clearable) && tags.length > 0 && !disabled ? /* @__PURE__ */ jsxs("div", {
						className: "ml-auto inline-flex items-center gap-1 shrink-0",
						onClick: (e) => e.stopPropagation(),
						children: [copyable ? /* @__PURE__ */ jsx("button", {
							type: "button",
							"aria-label": "Copy all tags",
							title: copied ? "Copied!" : "Copy all tags",
							onClick: (e) => {
								e.stopPropagation();
								const text = tags.join(postSeparator ?? separator);
								if (typeof navigator !== "undefined" && navigator.clipboard) navigator.clipboard.writeText(text).then(() => {
									setCopied(true);
									announce("Copied tags.");
									window.setTimeout(() => setCopied(false), 1800);
								}).catch(() => {
									announce("Failed to copy tags.");
								});
							},
							className: "inline-flex min-w-6 min-h-6 p-1 items-center justify-center rounded-md text-muted-foreground hover:text-foreground hover:bg-muted transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
							children: copied ? /* @__PURE__ */ jsx("svg", {
								className: "size-3.5 text-success",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: "2",
								"aria-hidden": "true",
								children: /* @__PURE__ */ jsx("path", {
									strokeLinecap: "round",
									strokeLinejoin: "round",
									d: "M5 13l4 4L19 7"
								})
							}) : /* @__PURE__ */ jsxs("svg", {
								className: "size-3.5",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: "1.75",
								"aria-hidden": "true",
								children: [/* @__PURE__ */ jsx("rect", {
									x: "9",
									y: "9",
									width: "13",
									height: "13",
									rx: "2"
								}), /* @__PURE__ */ jsx("path", { d: "M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" })]
							})
						}) : null, clearable && !readOnly && (min === void 0 || tags.length > min) ? /* @__PURE__ */ jsx("button", {
							type: "button",
							"aria-label": "Clear all tags",
							title: "Clear all tags",
							onClick: (e) => {
								e.stopPropagation();
								if (min !== void 0 && min > 0) commit(tags.slice(0, min));
								else commit([]);
								setDraft("");
								announce("All tags cleared.");
								window.setTimeout(() => inputRef.current?.focus(), 0);
							},
							className: "inline-flex min-w-6 min-h-6 p-1 items-center justify-center rounded-md text-muted-foreground hover:text-destructive hover:bg-destructive/10 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
							children: /* @__PURE__ */ jsx("svg", {
								className: "size-3.5",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: "2",
								"aria-hidden": "true",
								children: /* @__PURE__ */ jsx("path", {
									strokeLinecap: "round",
									strokeLinejoin: "round",
									d: "M18 6 6 18M6 6l12 12"
								})
							})
						}) : null]
					}) : null
				]
			}),
			/* @__PURE__ */ jsx("p", {
				role: "status",
				"aria-live": "polite",
				className: "sr-only",
				children: statusMessage
			}),
			/* @__PURE__ */ jsx(FieldMessage, {
				id: inputId,
				error: resolvedError,
				info
			})
		]
	});
});
var InputTags = InputMultiple;
//#endregion
export { InputMultiple, InputTags };
