'use client';
import { cn } from "../lib/cn.js";
import { FieldLabel, FieldMessage, buildDescribedBy } from "./Field.js";
import { useFieldError } from "./Form.js";
import { useFloatingPosition } from "../hooks/useFloatingPosition.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Select.tsx
/** Declarative option marker for JSX composition inside `<Select>` and `<SelectGroup>`. */
function SelectOption(_props) {
	return null;
}
SelectOption.displayName = "SelectOption";
/** Declarative group marker for JSX composition inside `<Select>`. */
function SelectGroup(_props) {
	return null;
}
SelectGroup.displayName = "SelectGroup";
var SELECT_TRIGGER_SIZES = {
	xs: {
		single: "h-7",
		multi: "min-h-7 py-0.5",
		textClass: "text-xs",
		radius: "rounded-md",
		gap: "gap-1",
		pl: "pl-2.5",
		pr: "pr-7",
		prClear: "pr-11",
		flushPr: "pr-5",
		flushPrClear: "pr-9",
		chevron: "size-3.5",
		chevronPos: "right-2",
		badge: "h-5 px-1.5 text-[10px] gap-1 rounded-sm",
		badgeRemove: "size-2.5"
	},
	sm: {
		single: "h-8",
		multi: "min-h-8 py-1",
		textClass: "text-xs",
		radius: "rounded-md",
		gap: "gap-1.5",
		pl: "pl-3",
		pr: "pr-8",
		prClear: "pr-12",
		flushPr: "pr-6",
		flushPrClear: "pr-10",
		chevron: "size-3.5",
		chevronPos: "right-2.5",
		badge: "h-5.5 px-2 text-[11px] gap-1 rounded-sm",
		badgeRemove: "size-2.5"
	},
	md: {
		single: "h-9",
		multi: "min-h-9 py-1",
		textClass: "text-sm",
		radius: "rounded-lg",
		gap: "gap-2",
		pl: "pl-3.5",
		pr: "pr-9",
		prClear: "pr-13",
		flushPr: "pr-7",
		flushPrClear: "pr-12",
		chevron: "size-4",
		chevronPos: "right-3",
		badge: "h-6 px-2 text-xs gap-1.5 rounded-md",
		badgeRemove: "size-3"
	},
	lg: {
		single: "h-10",
		multi: "min-h-10 py-1.5",
		textClass: "text-sm",
		radius: "rounded-lg",
		gap: "gap-2",
		pl: "pl-4",
		pr: "pr-10",
		prClear: "pr-14",
		flushPr: "pr-8",
		flushPrClear: "pr-13",
		chevron: "size-4.5",
		chevronPos: "right-3",
		badge: "h-6.5 px-2.5 text-xs gap-1.5 rounded-md",
		badgeRemove: "size-3"
	},
	xl: {
		single: "h-11",
		multi: "min-h-11 py-1.5",
		textClass: "text-base",
		radius: "rounded-xl",
		gap: "gap-2.5",
		pl: "pl-5",
		pr: "pr-11",
		prClear: "pr-16",
		flushPr: "pr-9",
		flushPrClear: "pr-14",
		chevron: "size-5",
		chevronPos: "right-3.5",
		badge: "h-7 px-3 text-sm gap-2 rounded-lg",
		badgeRemove: "size-3.5"
	}
};
var DEFAULT_COLOR_CYCLE = [
	"info",
	"primary",
	"success",
	"warning",
	"secondary",
	"purple"
];
var CYCLE_TONE_CLASSES = {
	info: "bg-info/15 text-info border-info/30 hover:bg-info/20",
	primary: "bg-primary/15 text-primary border-primary/30 hover:bg-primary/20",
	success: "bg-success/15 text-success border-success/30 hover:bg-success/20",
	warning: "bg-warning/15 text-warning border-warning/30 hover:bg-warning/20",
	secondary: "bg-muted/80 text-foreground border-border/70 hover:bg-muted",
	purple: "bg-purple-500/15 text-purple-600 dark:text-purple-400 border-purple-500/30 hover:bg-purple-500/20",
	pink: "bg-pink-500/15 text-pink-600 dark:text-pink-400 border-pink-500/30 hover:bg-pink-500/20",
	emerald: "bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border-emerald-500/30 hover:bg-emerald-500/20",
	cyan: "bg-cyan-500/15 text-cyan-600 dark:text-cyan-400 border-cyan-500/30 hover:bg-cyan-500/20"
};
function getSelectBadgeTone(badgeVariant, idx, colorCycle) {
	if (badgeVariant === "primary") return "bg-primary text-primary-foreground border-transparent shadow-2xs";
	if (badgeVariant === "outline") return "bg-transparent text-foreground border-border hover:bg-muted";
	if (badgeVariant === "cycle") {
		const palette = colorCycle && colorCycle.length > 0 ? colorCycle : DEFAULT_COLOR_CYCLE;
		return CYCLE_TONE_CLASSES[palette[idx % palette.length]] ?? CYCLE_TONE_CLASSES.info;
	}
	return "bg-muted/80 text-foreground border-border/70 hover:bg-muted";
}
function getSelectVariantClasses(variant, hasError) {
	if (hasError) switch (variant) {
		case "filled": return "bg-destructive/10 border border-destructive text-destructive focus:bg-background focus:border-destructive focus:ring-2 focus:ring-destructive/20 focus-visible:bg-background focus-visible:border-destructive focus-visible:ring-2 focus-visible:ring-destructive/20";
		case "flush": return "border-b border-destructive text-destructive bg-transparent rounded-none focus:border-destructive focus:ring-0 focus-visible:border-destructive focus-visible:ring-0";
		case "ghost": return "border-transparent text-destructive bg-transparent focus:ring-2 focus:ring-destructive/20 focus-visible:ring-2 focus-visible:ring-destructive/20";
		default: return "border border-destructive bg-background text-destructive shadow-2xs focus:border-destructive focus:ring-2 focus:ring-destructive/20 focus-visible:border-destructive focus-visible:ring-2 focus-visible:ring-destructive/20";
	}
	switch (variant) {
		case "filled": return "bg-muted/60 border border-transparent text-foreground hover:bg-muted/80 focus:bg-background focus:border-primary focus:ring-2 focus:ring-primary/20 focus-visible:bg-background focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/20";
		case "flush": return "border-b border-input text-foreground bg-transparent rounded-none focus:border-primary focus-visible:border-primary";
		case "ghost": return "border-transparent text-foreground bg-transparent hover:bg-muted/40 focus:ring-2 focus:ring-primary/20 focus-visible:ring-2 focus-visible:ring-primary/20";
		case "outline": return "border border-input bg-background text-foreground shadow-2xs focus:border-ring focus:ring-2 focus:ring-ring/20 focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/20";
		default: return "border border-input bg-background text-foreground shadow-2xs focus:border-primary focus:ring-2 focus:ring-primary/20 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/20";
	}
}
function getSelectOpenClasses(variant, hasError) {
	if (variant === "flush") return hasError ? "!border-destructive ring-0" : "!border-primary ring-0";
	if (variant === "ghost") return hasError ? "ring-2 ring-destructive/20" : "ring-2 ring-primary/20";
	if (variant === "filled") return hasError ? "bg-background !border-destructive ring-2 ring-destructive/20" : "bg-background !border-primary ring-2 ring-primary/20";
	if (variant === "outline") return hasError ? "!border-destructive ring-2 ring-destructive/20" : "!border-ring ring-2 ring-ring/20";
	return hasError ? "!border-destructive ring-2 ring-destructive/20" : "!border-primary ring-2 ring-primary/20";
}
function isSafeSelectUrl(rawUrl) {
	const trimmed = rawUrl.trim();
	if (!trimmed) return false;
	if (trimmed.startsWith("/") || trimmed.startsWith("./") || trimmed.startsWith("../")) return true;
	if (/^data:image\/(png|jpeg|jpg|webp|gif|svg\+xml);/i.test(trimmed)) return true;
	try {
		const parsed = new URL(trimmed, "http://localhost");
		return parsed.protocol === "http:" || parsed.protocol === "https:";
	} catch {
		return false;
	}
}
function normalizeSelectValueList(raw, multiple, separator) {
	if (Array.isArray(raw)) return raw.map(String);
	if (typeof raw !== "string" || raw === "") return [];
	if (multiple && separator) return raw.split(separator).map((part) => part.trim()).filter(Boolean);
	return [raw];
}
function extractPlainText(node) {
	if (typeof node === "string" || typeof node === "number") return String(node);
	if (Array.isArray(node)) return node.map(extractPlainText).join("");
	if (React$1.isValidElement(node)) return extractPlainText(node.props.children);
	return "";
}
function collectOptionsFromChildren(children, groupName) {
	const collected = [];
	React$1.Children.forEach(children, (child) => {
		if (!React$1.isValidElement(child)) return;
		if (child.type === React$1.Fragment) {
			const fragProps = child.props;
			collected.push(...collectOptionsFromChildren(fragProps.children, groupName));
			return;
		}
		if (child.type === SelectGroup) {
			const gProps = child.props;
			collected.push(...collectOptionsFromChildren(gProps.children, gProps.label));
			return;
		}
		if (child.type === SelectOption) {
			const oProps = child.props;
			const fallbackLabel = extractPlainText(oProps.children).trim();
			collected.push({
				value: String(oProps.value),
				label: oProps.label ?? (fallbackLabel || String(oProps.value)),
				description: oProps.description,
				icon: oProps.icon,
				avatar: oProps.avatar,
				disabled: oProps.disabled,
				selected: oProps.selected,
				group: groupName
			});
		}
	});
	return collected;
}
function SelectAvatarOrIcon({ avatar, icon, alt, compact = false, mediaSize }) {
	const resolvedSize = mediaSize ?? (compact ? "compact" : "option");
	const imgSizeClass = resolvedSize === "compact" ? "size-3.5" : resolvedSize === "trigger" ? "size-5" : "size-6";
	if (avatar && isSafeSelectUrl(avatar)) return /* @__PURE__ */ jsx("img", {
		src: avatar,
		alt,
		className: cn("rounded-full object-cover shrink-0 border border-border/60", imgSizeClass)
	});
	if (!icon) return null;
	if (typeof icon === "string") {
		const trimmed = icon.trim();
		if (isSafeSelectUrl(trimmed) && (trimmed.startsWith("http") || trimmed.startsWith("/") || trimmed.startsWith("data:"))) return /* @__PURE__ */ jsx("img", {
			src: trimmed,
			alt,
			className: cn("rounded-full object-cover shrink-0 border border-border/60", imgSizeClass)
		});
		return /* @__PURE__ */ jsx("span", {
			className: cn("rounded-full bg-muted border border-border/60 flex items-center justify-center font-bold text-muted-foreground shrink-0", resolvedSize === "compact" ? "size-3.5 text-[8px]" : resolvedSize === "trigger" ? "size-5 text-[10px]" : "size-6 text-[10px]"),
			children: trimmed.slice(0, 2).toUpperCase()
		});
	}
	return /* @__PURE__ */ jsx("span", {
		className: cn("shrink-0 flex items-center justify-center text-muted-foreground group-hover:text-foreground transition-colors", compact ? "size-3 [&>svg]:size-3" : "size-4 [&>svg]:size-4"),
		"aria-hidden": "true",
		children: icon
	});
}
function SelectSelectedBadges({ items, sc, badgeVariant, colorCycle, disabled, min, onRemove }) {
	const lockedAtMin = min !== void 0 && items.length <= min;
	return /* @__PURE__ */ jsx(Fragment, { children: items.map((opt, idx) => /* @__PURE__ */ jsxs("span", {
		className: cn("inline-flex items-center font-medium border select-none transition-colors shrink-0 max-w-full", sc.badge, getSelectBadgeTone(badgeVariant, idx, colorCycle)),
		children: [
			/* @__PURE__ */ jsx(SelectAvatarOrIcon, {
				avatar: opt.avatar,
				icon: opt.icon,
				alt: "",
				compact: true
			}),
			/* @__PURE__ */ jsx("span", {
				className: "truncate max-w-44 sm:max-w-56",
				children: opt.label
			}),
			/* @__PURE__ */ jsx("button", {
				type: "button",
				disabled: disabled || lockedAtMin,
				"aria-label": `Remove ${opt.label}`,
				onClick: (event) => {
					event.stopPropagation();
					if (!disabled && !lockedAtMin) onRemove(opt.value);
				},
				className: cn("hover:text-destructive hover:bg-destructive/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-xs p-0.5 transition-colors cursor-pointer shrink-0", (disabled || lockedAtMin) && "opacity-30 cursor-not-allowed"),
				children: /* @__PURE__ */ jsx("svg", {
					className: sc.badgeRemove,
					viewBox: "0 0 24 24",
					fill: "none",
					stroke: "currentColor",
					strokeWidth: "1.75",
					strokeLinecap: "round",
					strokeLinejoin: "round",
					"aria-hidden": "true",
					children: /* @__PURE__ */ jsx("path", { d: "m16 8-8 8m0-8 8 8" })
				})
			})
		]
	}, opt.value)) });
}
function SelectTrailingControls({ sc, clearable, hasValue, disabled, open, hasError, onClear }) {
	return /* @__PURE__ */ jsxs("div", {
		className: cn("pointer-events-none absolute inset-y-0 flex items-center gap-1 text-muted-foreground", sc.chevronPos),
		children: [clearable && hasValue && !disabled ? /* @__PURE__ */ jsx("button", {
			type: "button",
			"aria-label": "Clear selection",
			onClick: (event) => {
				event.stopPropagation();
				onClear();
			},
			className: "pointer-events-auto min-w-6 min-h-6 rounded-md hover:bg-muted hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring inline-flex items-center justify-center transition-colors cursor-pointer",
			children: /* @__PURE__ */ jsxs("svg", {
				className: "size-3.5",
				viewBox: "0 0 24 24",
				fill: "none",
				stroke: "currentColor",
				strokeWidth: "1.5",
				strokeLinecap: "round",
				strokeLinejoin: "round",
				"aria-hidden": "true",
				children: [/* @__PURE__ */ jsx("circle", {
					cx: "12",
					cy: "12",
					r: "10"
				}), /* @__PURE__ */ jsx("path", { d: "m14.5 9.5-5 5m0-5 5 5" })]
			})
		}) : null, /* @__PURE__ */ jsx("svg", {
			className: cn(sc.chevron, "shrink-0 transition-transform duration-200 pointer-events-none", open && (hasError ? "rotate-180 text-destructive" : "rotate-180 text-primary")),
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: "1.5",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: /* @__PURE__ */ jsx("path", { d: "m19 9-7 6-7-6" })
		})]
	});
}
function SelectSearchInput({ inputRef, value, placeholder, loading = false, onChange, onClear }) {
	return /* @__PURE__ */ jsx("div", {
		className: "p-2 border-b border-border bg-muted/20",
		children: /* @__PURE__ */ jsxs("div", {
			className: "relative flex items-center",
			children: [
				/* @__PURE__ */ jsx("div", {
					className: "size-3.5 absolute left-2.5 text-muted-foreground pointer-events-none flex items-center justify-center",
					children: loading ? /* @__PURE__ */ jsx("svg", {
						className: "size-3.5 animate-spin text-primary",
						viewBox: "0 0 24 24",
						fill: "none",
						stroke: "currentColor",
						strokeWidth: "2.5",
						"aria-hidden": "true",
						children: /* @__PURE__ */ jsx("path", { d: "M21 12a9 9 0 1 1-6.219-8.56" })
					}) : /* @__PURE__ */ jsxs("svg", {
						className: "size-3.5",
						viewBox: "0 0 24 24",
						fill: "none",
						stroke: "currentColor",
						strokeWidth: "1.5",
						strokeLinecap: "round",
						strokeLinejoin: "round",
						"aria-hidden": "true",
						children: [/* @__PURE__ */ jsx("circle", {
							cx: "11.5",
							cy: "11.5",
							r: "9.5"
						}), /* @__PURE__ */ jsx("path", { d: "m20 20-2-2" })]
					})
				}),
				/* @__PURE__ */ jsx("input", {
					ref: inputRef,
					type: "text",
					"aria-label": placeholder,
					value,
					onChange: (event) => onChange(event.currentTarget.value),
					placeholder,
					className: "w-full h-8 pl-8 pr-7 text-xs rounded-md border border-input bg-background text-foreground placeholder:text-muted-foreground focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors"
				}),
				value.length > 0 ? /* @__PURE__ */ jsx("button", {
					type: "button",
					"aria-label": "Clear search",
					onClick: () => {
						onClear();
						inputRef.current?.focus();
					},
					className: "absolute right-1.5 rounded-sm text-muted-foreground hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring min-w-6 min-h-6 flex items-center justify-center cursor-pointer",
					children: /* @__PURE__ */ jsxs("svg", {
						className: "size-3.5",
						viewBox: "0 0 24 24",
						fill: "none",
						stroke: "currentColor",
						strokeWidth: "1.5",
						strokeLinecap: "round",
						strokeLinejoin: "round",
						"aria-hidden": "true",
						children: [/* @__PURE__ */ jsx("circle", {
							cx: "12",
							cy: "12",
							r: "10"
						}), /* @__PURE__ */ jsx("path", { d: "m14.5 9.5-5 5m0-5 5 5" })]
					})
				}) : null
			]
		})
	});
}
function SelectMultiCounter({ count, min, max, onReset }) {
	return /* @__PURE__ */ jsxs("div", {
		className: "px-3 py-1.5 text-xs font-medium border-b border-border bg-muted/30 flex items-center justify-between gap-2 select-none",
		children: [/* @__PURE__ */ jsxs("span", {
			className: "text-muted-foreground",
			children: [
				"Selected: ",
				/* @__PURE__ */ jsx("span", {
					className: "font-bold text-foreground",
					children: count
				}),
				max !== void 0 ? /* @__PURE__ */ jsxs("span", { children: [" / ", max] }) : null
			]
		}), /* @__PURE__ */ jsxs("div", {
			className: "flex items-center gap-2",
			children: [
				min !== void 0 && count < min ? /* @__PURE__ */ jsxs("span", {
					className: "text-[11px] text-muted-foreground font-medium",
					children: [
						"Min ",
						min,
						" required"
					]
				}) : null,
				max !== void 0 && count >= max ? /* @__PURE__ */ jsx("span", {
					className: "text-[11px] text-muted-foreground font-medium",
					children: "Max limit reached"
				}) : null,
				count > 0 && (min === void 0 || count > min) ? /* @__PURE__ */ jsx("button", {
					type: "button",
					onClick: (event) => {
						event.stopPropagation();
						onReset();
					},
					className: "text-[11px] px-1.5 py-0.5 rounded-xs text-muted-foreground hover:text-destructive focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer",
					children: "Reset"
				}) : null
			]
		})]
	});
}
function SelectOptionItem({ id, option, multiple, isSelected, isFocused, isDisabled, buttonRef, onHover, onSelect }) {
	const isDisabledOption = isDisabled;
	return /* @__PURE__ */ jsxs("button", {
		ref: buttonRef,
		id,
		type: "button",
		role: "option",
		tabIndex: -1,
		"aria-selected": isSelected,
		disabled: isDisabledOption,
		onMouseEnter: onHover,
		onClick: onSelect,
		className: cn("vibe-select-option group relative w-full flex items-center gap-2.5 px-3 sm:px-2.5 py-2.5 sm:py-1.5 text-sm sm:text-xs rounded-lg text-left select-none transition-colors focus:outline-none focus-visible:ring-1 focus-visible:ring-primary/40 focus-visible:ring-inset", isDisabledOption ? "opacity-40 cursor-not-allowed pointer-events-none" : "cursor-pointer", isSelected ? cn("text-foreground font-medium", multiple ? "bg-primary/10" : "bg-primary/15", isFocused ? cn(multiple ? "bg-primary/15" : "bg-primary/20", "ring-1 ring-primary/40 ring-inset") : !isDisabledOption && (multiple ? "hover:bg-primary/15" : "hover:bg-primary/20")) : cn("text-popover-foreground", isFocused && !isDisabledOption ? "bg-muted text-foreground ring-1 ring-foreground/15 ring-inset" : !isDisabledOption && "hover:bg-muted/70")),
		children: [
			/* @__PURE__ */ jsx(SelectAvatarOrIcon, {
				avatar: option.avatar,
				icon: option.icon,
				alt: option.label
			}),
			/* @__PURE__ */ jsxs("div", {
				className: "flex-1 min-w-0 text-left",
				children: [/* @__PURE__ */ jsx("span", {
					className: "block truncate font-medium",
					children: option.label
				}), option.description ? /* @__PURE__ */ jsx("span", {
					className: cn("block text-[11px] font-normal leading-snug truncate", isSelected ? "text-foreground/75" : "text-muted-foreground"),
					children: option.description
				}) : null]
			}),
			multiple ? /* @__PURE__ */ jsx("span", {
				className: cn("vibe-select-indicator shrink-0 size-4 rounded-sm border flex items-center justify-center transition-colors", isSelected ? "bg-primary border-primary text-primary-foreground" : "border-input bg-background"),
				"aria-hidden": "true",
				children: isSelected ? /* @__PURE__ */ jsx("svg", {
					className: "size-3",
					viewBox: "0 0 24 24",
					fill: "none",
					stroke: "currentColor",
					strokeWidth: "2",
					strokeLinecap: "round",
					strokeLinejoin: "round",
					children: /* @__PURE__ */ jsx("path", { d: "M4 12.611 8.923 17.5 20 6.5" })
				}) : null
			}) : /* @__PURE__ */ jsx("span", {
				className: "vibe-select-indicator shrink-0 flex items-center justify-center text-primary",
				"aria-hidden": "true",
				children: isSelected ? /* @__PURE__ */ jsx("svg", {
					className: "size-4",
					viewBox: "0 0 24 24",
					fill: "none",
					stroke: "currentColor",
					strokeWidth: "1.75",
					strokeLinecap: "round",
					strokeLinejoin: "round",
					children: /* @__PURE__ */ jsx("path", { d: "M4 12.611 8.923 17.5 20 6.5" })
				}) : null
			})
		]
	});
}
function findNextEnabledSelectIndex(items, selectedValues, multiple, max, startIdx, delta) {
	if (items.length === 0) return -1;
	const isRowDisabled = (opt) => Boolean(opt.disabled) || multiple && max !== void 0 && !selectedValues.includes(opt.value) && selectedValues.length >= max;
	let idx = startIdx;
	for (let step = 0; step < items.length; step++) {
		if (idx >= 0 && idx < items.length && !isRowDisabled(items[idx])) return idx;
		idx = (idx + delta + items.length) % items.length;
	}
	return -1;
}
/** Resolve the initial active option index when opening a Select listbox. */
function findInitialSelectActiveIndex(items, selectedValues, multiple, max) {
	if (!multiple && selectedValues.length > 0) {
		const selectedIdx = items.findIndex((opt) => !opt.disabled && selectedValues.includes(opt.value));
		if (selectedIdx >= 0) return selectedIdx;
	}
	return Math.max(0, findNextEnabledSelectIndex(items, selectedValues, multiple, max, 0, 1));
}
/** Shared keyboard handler for Select and SelectRemote (navigation + Enter/Space selection). */
function handleSelectKeyDown(event, ctx) {
	if (ctx.disabled || event.nativeEvent.isComposing) return;
	if (event.key === "Escape") {
		if (ctx.open) {
			event.stopPropagation();
			ctx.setOpen(false);
			ctx.clearSearch();
			requestAnimationFrame(() => ctx.triggerRef.current?.focus());
		}
		return;
	}
	if (!ctx.keyboard) return;
	if (!ctx.open && (event.key === "ArrowDown" || event.key === "ArrowUp" || event.key === "Enter" || event.key === " ")) {
		if (ctx.triggerRef.current && event.target !== ctx.triggerRef.current) return;
		event.preventDefault();
		if (event.key === " ") ctx.suppressSpaceKeyUpRef.current = true;
		ctx.setActiveIndex(findInitialSelectActiveIndex(ctx.options, ctx.selectedValues, ctx.multiple, ctx.max));
		ctx.setOpen(true);
		return;
	}
	if (!ctx.open) return;
	const isTypingInSearch = Boolean(ctx.searchable && ctx.searchInputRef.current && event.target === ctx.searchInputRef.current);
	const focusOption = (idx) => {
		ctx.setActiveIndex(idx);
		const el = ctx.optionRefs.current[idx];
		if (el) {
			el.focus?.({ preventScroll: true });
			el.scrollIntoView?.({ block: "nearest" });
		}
	};
	if (event.key === "ArrowDown") {
		event.preventDefault();
		const next = findNextEnabledSelectIndex(ctx.options, ctx.selectedValues, ctx.multiple, ctx.max, Math.min(ctx.activeIndex + 1, Math.max(0, ctx.options.length - 1)), 1);
		if (next >= 0) focusOption(next);
	} else if (event.key === "ArrowUp") {
		event.preventDefault();
		const firstEnabled = findNextEnabledSelectIndex(ctx.options, ctx.selectedValues, ctx.multiple, ctx.max, 0, 1);
		if (ctx.searchable && !isTypingInSearch && firstEnabled >= 0 && ctx.activeIndex <= firstEnabled) {
			ctx.searchInputRef.current?.focus();
			return;
		}
		const prev = findNextEnabledSelectIndex(ctx.options, ctx.selectedValues, ctx.multiple, ctx.max, Math.max(0, ctx.activeIndex - 1), -1);
		if (prev >= 0) focusOption(prev);
	} else if (event.key === "Home") {
		if (isTypingInSearch) return;
		event.preventDefault();
		const first = findNextEnabledSelectIndex(ctx.options, ctx.selectedValues, ctx.multiple, ctx.max, 0, 1);
		if (first >= 0) focusOption(first);
	} else if (event.key === "End") {
		if (isTypingInSearch) return;
		event.preventDefault();
		const last = findNextEnabledSelectIndex(ctx.options, ctx.selectedValues, ctx.multiple, ctx.max, Math.max(0, ctx.options.length - 1), -1);
		if (last >= 0) focusOption(last);
	} else if ((event.key === "Enter" || event.key === " " && !isTypingInSearch) && ctx.options[ctx.activeIndex]) {
		const targetOpt = ctx.options[ctx.activeIndex];
		if (Boolean(targetOpt.disabled) || ctx.multiple && ctx.max !== void 0 && !ctx.selectedValues.includes(targetOpt.value) && ctx.selectedValues.length >= ctx.max) return;
		event.preventDefault();
		if (event.key === " ") ctx.suppressSpaceKeyUpRef.current = true;
		ctx.onSelectOption(targetOpt);
	}
}
function handleSelectKeyUp(event, suppressSpaceKeyUpRef, searchInputRef) {
	if (event.key === " " && suppressSpaceKeyUpRef.current) {
		suppressSpaceKeyUpRef.current = false;
		if (event.target !== searchInputRef.current) event.preventDefault();
	}
}
var Select = React$1.forwardRef(function Select({ id, name, label, required = false, description, info, error, errorName, options, children, value, defaultValue, onValueChange, placeholder = "Select an option...", searchPlaceholder = "Search...", emptyText = "No matching options found.", multiple = false, searchable = false, clearable = false, placement = "auto", keyboard = true, separator, badgeVariant = "secondary", colorCycle, min, max, defaultOpen = false, disabled = false, readOnly = false, size = "md", variant = "primary", wrapperClassName, className, "aria-label": ariaLabel }, ref) {
	const reactId = React$1.useId();
	const selectId = id ?? name ?? `vibe-select-${reactId}`;
	const labelId = `${selectId}-label`;
	const listboxId = `${selectId}-listbox`;
	const resolvedOptions = React$1.useMemo(() => {
		const fromChildren = children ? collectOptionsFromChildren(children) : [];
		return options && options.length > 0 ? [...options, ...fromChildren] : fromChildren;
	}, [options, children]);
	const formError = useFieldError(errorName ?? name ?? "");
	const resolvedError = error !== void 0 ? error : formError;
	const [internalValue, setInternalValue] = React$1.useState(() => {
		if (defaultValue !== void 0) {
			if (multiple) return normalizeSelectValueList(defaultValue, true, separator);
			return Array.isArray(defaultValue) ? defaultValue[0] ?? "" : defaultValue;
		}
		const preselected = resolvedOptions.filter((opt) => opt.selected).map((opt) => opt.value);
		if (preselected.length > 0) return multiple ? preselected : preselected[0];
		return multiple ? [] : "";
	});
	const isControlled = value !== void 0;
	const currentValue = isControlled ? value : internalValue;
	const selectedValues = React$1.useMemo(() => normalizeSelectValueList(currentValue, multiple, separator), [
		currentValue,
		multiple,
		separator
	]);
	const [open, setOpen] = React$1.useState(defaultOpen);
	const [search, setSearch] = React$1.useState("");
	const [activeIndex, setActiveIndex] = React$1.useState(0);
	const rootRef = React$1.useRef(null);
	const triggerRef = React$1.useRef(null);
	const setTriggerRefs = React$1.useCallback((node) => {
		triggerRef.current = node;
		if (typeof ref === "function") ref(node);
		else if (ref) ref.current = node;
	}, [ref]);
	const floatingRef = React$1.useRef(null);
	const searchInputRef = React$1.useRef(null);
	const optionRefs = React$1.useRef([]);
	const suppressSpaceKeyUpRef = React$1.useRef(false);
	const { flippedUp } = useFloatingPosition({
		open,
		anchorRef: triggerRef,
		floatingRef,
		align: "start",
		placement,
		gap: 6,
		matchAnchorWidth: true
	});
	const filteredOptions = React$1.useMemo(() => {
		const q = search.trim().toLowerCase();
		if (!q) return resolvedOptions;
		return resolvedOptions.filter((opt) => opt.label.toLowerCase().includes(q) || opt.value.toLowerCase().includes(q) || Boolean(opt.group?.toLowerCase().includes(q)) || Boolean(opt.description?.toLowerCase().includes(q)));
	}, [resolvedOptions, search]);
	const groupedSections = React$1.useMemo(() => {
		const sections = [];
		const groupMap = /* @__PURE__ */ new Map();
		filteredOptions.forEach((option, flatIdx) => {
			const g = option.group ?? null;
			let sectionIdx = groupMap.get(g);
			if (sectionIdx === void 0) {
				sectionIdx = sections.length;
				groupMap.set(g, sectionIdx);
				sections.push({
					group: g,
					items: []
				});
			}
			sections[sectionIdx].items.push({
				option,
				flatIdx
			});
		});
		return sections;
	}, [filteredOptions]);
	const updateValue = React$1.useCallback((next) => {
		if (!isControlled) setInternalValue(next);
		onValueChange?.(next);
	}, [isControlled, onValueChange]);
	const selectOption = React$1.useCallback((option) => {
		if (disabled || readOnly || option.disabled) return;
		if (multiple) if (selectedValues.includes(option.value)) {
			if (min !== void 0 && selectedValues.length <= min) return;
			updateValue(selectedValues.filter((v) => v !== option.value));
		} else {
			if (max !== void 0 && selectedValues.length >= max) return;
			updateValue([...selectedValues, option.value]);
		}
		else {
			updateValue(option.value);
			setOpen(false);
			setSearch("");
			requestAnimationFrame(() => triggerRef.current?.focus());
		}
	}, [
		disabled,
		readOnly,
		multiple,
		selectedValues,
		min,
		max,
		updateValue
	]);
	const handleClear = React$1.useCallback(() => {
		if (disabled || readOnly) return;
		if (multiple) {
			if (min !== void 0 && min > 0) {
				if (selectedValues.length > min) updateValue(selectedValues.slice(0, min));
				return;
			}
			updateValue([]);
			return;
		}
		updateValue("");
	}, [
		disabled,
		multiple,
		min,
		selectedValues,
		updateValue
	]);
	React$1.useEffect(() => {
		if (!open) return;
		const handleOutsideClick = (event) => {
			if (rootRef.current && !rootRef.current.contains(event.target)) {
				setOpen(false);
				setSearch("");
			}
		};
		document.addEventListener("mousedown", handleOutsideClick);
		return () => document.removeEventListener("mousedown", handleOutsideClick);
	}, [open]);
	React$1.useEffect(() => {
		if (open && searchable) requestAnimationFrame(() => searchInputRef.current?.focus());
	}, [open, searchable]);
	const toggleOpen = () => {
		if (disabled || readOnly) return;
		if (open) {
			setOpen(false);
			setSearch("");
		} else {
			setActiveIndex(findInitialSelectActiveIndex(filteredOptions, selectedValues, multiple, max));
			setOpen(true);
		}
	};
	const handleKeyDown = (event) => handleSelectKeyDown(event, {
		disabled: disabled || readOnly,
		keyboard,
		open,
		searchable,
		multiple,
		max,
		options: filteredOptions,
		selectedValues,
		activeIndex,
		setOpen,
		setActiveIndex,
		clearSearch: () => setSearch(""),
		onSelectOption: selectOption,
		triggerRef,
		searchInputRef,
		optionRefs,
		suppressSpaceKeyUpRef
	});
	const hasError = Boolean(resolvedError);
	const sc = SELECT_TRIGGER_SIZES[size] ?? SELECT_TRIGGER_SIZES.md;
	const describedBy = buildDescribedBy(selectId, {
		error: resolvedError,
		description,
		info
	});
	const optionMap = React$1.useMemo(() => {
		const map = /* @__PURE__ */ new Map();
		resolvedOptions.forEach((opt) => map.set(opt.value, opt));
		return map;
	}, [resolvedOptions]);
	const selectedOptionObjects = React$1.useMemo(() => selectedValues.map((v) => optionMap.get(v) ?? {
		value: v,
		label: v
	}), [selectedValues, optionMap]);
	optionRefs.current.length = filteredOptions.length;
	const activeOptionId = open && filteredOptions[activeIndex] ? `${selectId}-opt-${activeIndex}` : void 0;
	const hasRightClear = clearable && selectedValues.length > 0 && !disabled && !readOnly;
	const triggerClasses = cn("vibe-select-trigger relative w-full flex items-center justify-between text-left transition-colors duration-150 focus:outline-none focus-visible:outline-none select-none cursor-pointer disabled:pointer-events-none disabled:opacity-50 disabled:bg-muted/40 disabled:cursor-not-allowed", multiple ? sc.multi : sc.single, sc.textClass, variant === "flush" ? cn("rounded-none pl-0", sc.gap, hasRightClear ? sc.flushPrClear : sc.flushPr) : cn(sc.radius, sc.pl, sc.gap, hasRightClear ? sc.prClear : sc.pr), getSelectVariantClasses(variant, hasError), open && getSelectOpenClasses(variant, hasError), disabled && "pointer-events-none opacity-50 bg-muted/40", !disabled && readOnly && "bg-muted/20 cursor-default", className);
	const triggerDisplay = /* @__PURE__ */ jsx("div", {
		className: cn("flex items-center min-w-0 flex-1", multiple ? "flex-wrap gap-1.5 py-0.5 sm:py-0" : "gap-2 truncate"),
		children: selectedOptionObjects.length === 0 ? /* @__PURE__ */ jsx("span", {
			className: "truncate text-muted-foreground",
			children: placeholder
		}) : multiple ? /* @__PURE__ */ jsx(SelectSelectedBadges, {
			items: selectedOptionObjects,
			sc,
			badgeVariant,
			colorCycle,
			disabled: disabled || readOnly,
			min,
			onRemove: (val) => updateValue(selectedValues.filter((v) => v !== val))
		}) : /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx(SelectAvatarOrIcon, {
			avatar: selectedOptionObjects[0]?.avatar,
			icon: selectedOptionObjects[0]?.icon,
			alt: "",
			mediaSize: "trigger"
		}), /* @__PURE__ */ jsx("span", {
			className: "truncate text-foreground font-medium",
			children: selectedOptionObjects[0]?.label
		})] })
	});
	const multiInputName = name ? name.endsWith("[]") ? name : `${name}[]` : void 0;
	return /* @__PURE__ */ jsxs("div", {
		ref: rootRef,
		className: cn("vibe-select", multiple ? "vibe-select-multiple" : "vibe-select-single", "relative w-full", wrapperClassName),
		"vibe:select": "",
		...multiple ? { "vibe:select:multiple": "" } : {},
		onKeyDown: handleKeyDown,
		onKeyUp: (event) => handleSelectKeyUp(event, suppressSpaceKeyUpRef, searchInputRef),
		children: [
			/* @__PURE__ */ jsx(FieldLabel, {
				labelId: label ? labelId : void 0,
				htmlFor: `${selectId}-trigger`,
				label,
				required,
				description,
				descriptionId: description ? `${selectId}-description` : void 0
			}),
			name ? multiple ? separator ? /* @__PURE__ */ jsx("input", {
				type: "hidden",
				name,
				value: selectedValues.join(separator)
			}) : selectedValues.map((val) => /* @__PURE__ */ jsx("input", {
				type: "hidden",
				name: multiInputName,
				value: val
			}, val)) : /* @__PURE__ */ jsx("input", {
				type: "hidden",
				name,
				value: selectedValues[0] ?? ""
			}) : null,
			/* @__PURE__ */ jsxs("div", {
				className: "relative",
				children: [
					multiple ? /* @__PURE__ */ jsx("div", {
						ref: setTriggerRefs,
						id: `${selectId}-trigger`,
						role: "combobox",
						tabIndex: disabled ? -1 : 0,
						"aria-label": !label ? ariaLabel : void 0,
						"aria-labelledby": label ? labelId : void 0,
						"aria-expanded": open,
						"aria-controls": open ? listboxId : void 0,
						"aria-haspopup": "listbox",
						"aria-activedescendant": activeOptionId,
						"aria-disabled": disabled || void 0,
						"aria-readonly": readOnly || void 0,
						"aria-required": required || void 0,
						"aria-invalid": hasError ? "true" : "false",
						"aria-describedby": describedBy,
						onClick: toggleOpen,
						className: triggerClasses,
						children: triggerDisplay
					}) : /* @__PURE__ */ jsx("button", {
						ref: setTriggerRefs,
						id: `${selectId}-trigger`,
						type: "button",
						role: "combobox",
						"aria-label": !label ? ariaLabel : void 0,
						"aria-expanded": open,
						"aria-controls": open ? listboxId : void 0,
						"aria-haspopup": "listbox",
						"aria-activedescendant": activeOptionId,
						"aria-readonly": readOnly || void 0,
						"aria-required": required || void 0,
						"aria-invalid": hasError ? "true" : "false",
						"aria-describedby": describedBy,
						disabled,
						onClick: toggleOpen,
						className: triggerClasses,
						children: triggerDisplay
					}),
					/* @__PURE__ */ jsx(SelectTrailingControls, {
						sc,
						clearable,
						hasValue: selectedValues.length > 0,
						disabled: disabled || readOnly,
						open,
						hasError,
						onClear: handleClear
					}),
					open ? /* @__PURE__ */ jsxs("div", {
						ref: floatingRef,
						className: cn("vibe-select-dropdown absolute left-0 right-0 z-50 w-full p-0 border border-border bg-popover text-popover-foreground shadow-xl overflow-hidden focus:outline-none animate-vibe-fade-up", flippedUp ? "bottom-full mb-1.5" : "top-full mt-1.5"),
						children: [
							searchable ? /* @__PURE__ */ jsx(SelectSearchInput, {
								inputRef: searchInputRef,
								value: search,
								placeholder: searchPlaceholder,
								onChange: (next) => {
									setSearch(next);
									setActiveIndex(0);
								},
								onClear: () => {
									setSearch("");
									setActiveIndex(0);
								}
							}) : null,
							multiple ? /* @__PURE__ */ jsx(SelectMultiCounter, {
								count: selectedValues.length,
								min,
								max,
								onReset: handleClear
							}) : null,
							/* @__PURE__ */ jsx("div", {
								id: listboxId,
								role: "listbox",
								"aria-multiselectable": multiple || void 0,
								className: "max-h-52 overflow-y-auto p-1 space-y-0.5 scrollbar focus:outline-none",
								children: filteredOptions.length === 0 ? /* @__PURE__ */ jsxs("div", {
									role: "status",
									"aria-live": "polite",
									className: "py-6 px-3 text-center text-xs text-muted-foreground",
									children: [/* @__PURE__ */ jsxs("svg", {
										className: "size-6 mx-auto mb-1.5 text-muted-foreground/50",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "1.5",
										strokeLinecap: "round",
										strokeLinejoin: "round",
										"aria-hidden": "true",
										children: [
											/* @__PURE__ */ jsx("circle", {
												cx: "11.5",
												cy: "11.5",
												r: "9.5"
											}),
											/* @__PURE__ */ jsx("path", { d: "m20 20-2-2" }),
											/* @__PURE__ */ jsx("path", { d: "M9 11.5h5" })
										]
									}), /* @__PURE__ */ jsx("span", { children: emptyText })]
								}) : groupedSections.map((section, sectionIdx) => /* @__PURE__ */ jsxs("div", {
									role: section.group ? "group" : void 0,
									"aria-label": section.group ?? void 0,
									className: section.group ? "vibe-select-group pt-1.5 first:pt-0.5" : void 0,
									children: [section.group ? /* @__PURE__ */ jsx("div", {
										className: "px-2.5 pt-1.5 pb-1 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground/75 select-none",
										children: section.group
									}) : null, /* @__PURE__ */ jsx("div", {
										className: section.group ? "space-y-0.5" : void 0,
										children: section.items.map(({ option: opt, flatIdx }) => {
											const isSelected = selectedValues.includes(opt.value);
											const isMaxLocked = multiple && max !== void 0 && !isSelected && selectedValues.length >= max;
											return /* @__PURE__ */ jsx(SelectOptionItem, {
												id: `${selectId}-opt-${flatIdx}`,
												option: opt,
												multiple,
												isSelected,
												isFocused: flatIdx === activeIndex,
												isDisabled: Boolean(opt.disabled) || isMaxLocked,
												buttonRef: (el) => {
													optionRefs.current[flatIdx] = el;
												},
												onHover: () => setActiveIndex(flatIdx),
												onSelect: () => selectOption(opt)
											}, opt.value);
										})
									})]
								}, section.group ?? `ungrouped-${sectionIdx}`))
							})
						]
					}) : null
				]
			}),
			/* @__PURE__ */ jsx(FieldMessage, {
				id: selectId,
				error: resolvedError,
				info
			})
		]
	});
});
//#endregion
export { DEFAULT_COLOR_CYCLE, SELECT_TRIGGER_SIZES, Select, SelectAvatarOrIcon, SelectGroup, SelectMultiCounter, SelectOption, SelectOptionItem, SelectSearchInput, SelectSelectedBadges, SelectTrailingControls, findInitialSelectActiveIndex, findNextEnabledSelectIndex, getSelectBadgeTone, getSelectOpenClasses, getSelectVariantClasses, handleSelectKeyDown, handleSelectKeyUp, isSafeSelectUrl, normalizeSelectValueList };
