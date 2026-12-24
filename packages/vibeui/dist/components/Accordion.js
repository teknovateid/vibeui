'use client';
import { cn } from "../lib/cn.js";
import { Badge } from "./Badge.js";
import { canAnimateElement, playManagedMotion } from "../lib/motion.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Accordion.tsx
var AccordionContext = React$1.createContext({
	variant: "default",
	size: "md",
	chevron: true,
	chevronPosition: "right",
	type: "single",
	collapsible: true,
	disabled: false,
	animation: "auto",
	openValues: [],
	toggleValue: () => {},
	registerDefaultOpen: () => {}
});
var AccordionItemContext = React$1.createContext(null);
function useAccordionItemContext() {
	const ctx = React$1.useContext(AccordionItemContext);
	if (!ctx) throw new Error("AccordionHeading and AccordionContent must be rendered inside <AccordionItem>.");
	return ctx;
}
var ACCORDION_CONTAINER = {
	default: "border border-border bg-card shadow-2xs divide-y divide-border overflow-hidden",
	separated: "vibe-accordion-separated space-y-3",
	card: "vibe-accordion-separated space-y-3",
	flush: "vibe-accordion-flush divide-y divide-border border-b border-border",
	filled: "vibe-accordion-filled divide-y divide-border/60 bg-muted/35 border border-border/70 overflow-hidden",
	muted: "vibe-accordion-muted divide-y divide-border/60 bg-muted/35 border border-border/70 overflow-hidden"
};
var ACCORDION_SIZES = {
	xs: {
		trigger: "py-2 px-3 text-xs gap-2",
		content: "px-3 pb-2.5 pt-0 text-xs",
		chevron: "size-3"
	},
	sm: {
		trigger: "py-2.5 px-3.5 text-xs gap-2.5",
		content: "px-3.5 pb-3 pt-0 text-xs",
		chevron: "size-3.5"
	},
	md: {
		trigger: "py-3.5 px-4 text-sm gap-3",
		content: "px-4 pb-4 pt-0 text-sm",
		chevron: "size-4"
	},
	lg: {
		trigger: "py-4 px-5 text-base gap-3.5",
		content: "px-5 pb-5 pt-0.5 text-base",
		chevron: "size-4.5"
	},
	xl: {
		trigger: "py-4.5 px-5.5 text-base gap-4",
		content: "px-5.5 pb-6 pt-1 text-base",
		chevron: "size-5"
	}
};
function normalizeValueList(val) {
	if (val === void 0) return [];
	return Array.isArray(val) ? val : val !== "" ? [val] : [];
}
function mergeRefs(...refs) {
	return (node) => {
		for (const ref of refs) if (typeof ref === "function") ref(node);
		else if (ref && typeof ref === "object") ref.current = node;
	};
}
var Accordion = React$1.forwardRef(function Accordion({ type = "single", collapsible = true, disabled = false, variant = "default", size = "md", chevron = true, chevronPosition = "right", value, selected, defaultValue, onValueChange, animation = "auto", className, children, ...props }, ref) {
	const controlledInput = value ?? selected;
	const isControlled = controlledInput !== void 0;
	const hasExplicitDefault = defaultValue !== void 0;
	const [uncontrolledValues, setUncontrolledValues] = React$1.useState(() => normalizeValueList(defaultValue));
	const seededDefaultsRef = React$1.useRef(/* @__PURE__ */ new Set());
	const openValues = isControlled ? normalizeValueList(controlledInput) : uncontrolledValues;
	const commitValues = React$1.useCallback((nextList) => {
		if (!isControlled) setUncontrolledValues(nextList);
		if (onValueChange) onValueChange(type === "multiple" ? nextList : nextList[0] ?? "");
	}, [
		isControlled,
		onValueChange,
		type
	]);
	const toggleValue = React$1.useCallback((itemValue, itemDisabled = false) => {
		if (disabled || itemDisabled) return;
		const currentlyOpen = openValues.includes(itemValue);
		if (type === "multiple") {
			if (currentlyOpen) {
				if (!collapsible && openValues.length <= 1) return;
				commitValues(openValues.filter((v) => v !== itemValue));
			} else commitValues([...openValues, itemValue]);
			return;
		}
		if (currentlyOpen) {
			if (!collapsible) return;
			commitValues([]);
		} else commitValues([itemValue]);
	}, [
		collapsible,
		commitValues,
		disabled,
		openValues,
		type
	]);
	const registerDefaultOpen = React$1.useCallback((itemValue) => {
		if (isControlled || hasExplicitDefault || seededDefaultsRef.current.has(itemValue)) return;
		seededDefaultsRef.current.add(itemValue);
		setUncontrolledValues((prev) => {
			if (prev.includes(itemValue)) return prev;
			return type === "multiple" ? [...prev, itemValue] : prev.length === 0 ? [itemValue] : prev;
		});
	}, [
		hasExplicitDefault,
		isControlled,
		type
	]);
	return /* @__PURE__ */ jsx(AccordionContext.Provider, {
		value: {
			variant,
			size,
			chevron,
			chevronPosition,
			type,
			collapsible,
			disabled,
			animation,
			openValues,
			toggleValue,
			registerDefaultOpen
		},
		children: /* @__PURE__ */ jsx("div", {
			ref,
			className: cn("vibe-accordion w-full", ACCORDION_CONTAINER[variant] ?? ACCORDION_CONTAINER.default, className),
			...props,
			children
		})
	});
});
Accordion.displayName = "Accordion";
var AccordionHeading = React$1.forwardRef(function AccordionHeading({ headingLevel = "h3", subtitle, icon, badge, badgeVariant = "secondary", chevron: chevronOverride, chevronPosition: chevronPosOverride, className, children, onClick, ...props }, ref) {
	const accCtx = React$1.useContext(AccordionContext);
	const itemCtx = useAccordionItemContext();
	const sc = ACCORDION_SIZES[accCtx.size] ?? ACCORDION_SIZES.md;
	const showChevron = chevronOverride ?? accCtx.chevron;
	const resolvedChevronPos = chevronPosOverride ?? accCtx.chevronPosition;
	const isSeparated = accCtx.variant === "separated" || accCtx.variant === "card";
	const isNonCollapsibleOpen = !accCtx.collapsible && itemCtx.isOpen && (accCtx.type === "single" || accCtx.openValues.length <= 1);
	const HeadingTag = headingLevel;
	const chevronSvg = showChevron ? /* @__PURE__ */ jsx("span", {
		className: cn("shrink-0 text-muted-foreground transition-transform duration-200 ease-out inline-flex items-center justify-center", sc.chevron, itemCtx.isOpen && "rotate-180 text-foreground"),
		"aria-hidden": "true",
		children: /* @__PURE__ */ jsx("svg", {
			className: "size-full",
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: "1.5",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: /* @__PURE__ */ jsx("path", { d: "M19 9l-7 6-7-6" })
		})
	}) : null;
	return /* @__PURE__ */ jsx(HeadingTag, {
		className: "m-0 p-0 font-normal",
		children: /* @__PURE__ */ jsxs("button", {
			ref,
			id: itemCtx.headingId,
			type: "button",
			"aria-expanded": itemCtx.isOpen,
			"aria-disabled": isNonCollapsibleOpen ? "true" : void 0,
			"aria-controls": itemCtx.panelId,
			disabled: itemCtx.disabled,
			onClick: (e) => {
				onClick?.(e);
				if (!e.defaultPrevented) itemCtx.toggle();
			},
			className: cn("vibe-accordion-heading w-full flex items-center justify-between text-left font-medium transition-all duration-200 select-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring/50 focus-visible:ring-offset-1", sc.trigger, resolvedChevronPos === "left" && "flex-row-reverse", isSeparated && (itemCtx.isOpen ? "rounded-t-[inherit]" : "rounded-[inherit]"), itemCtx.disabled ? "cursor-not-allowed opacity-50" : isNonCollapsibleOpen ? "cursor-default text-foreground" : "cursor-pointer hover:bg-muted/40 text-foreground", className),
			...props,
			children: [/* @__PURE__ */ jsxs("div", {
				className: "flex items-center gap-2.5 min-w-0 flex-1",
				children: [icon ? /* @__PURE__ */ jsx("div", {
					className: "shrink-0 text-muted-foreground group-hover/item:text-foreground transition-colors flex items-center justify-center",
					"aria-hidden": "true",
					children: icon
				}) : null, /* @__PURE__ */ jsxs("div", {
					className: "min-w-0 flex-1 flex flex-col",
					children: [/* @__PURE__ */ jsxs("div", {
						className: "flex items-center gap-2 flex-wrap",
						children: [/* @__PURE__ */ jsx("span", {
							className: "truncate font-semibold text-foreground group-hover/item:text-foreground transition-colors",
							children
						}), badge !== void 0 && badge !== null ? /* @__PURE__ */ jsx(Badge, {
							variant: badgeVariant,
							size: "xs",
							className: "font-medium shrink-0",
							children: badge
						}) : null]
					}), subtitle ? /* @__PURE__ */ jsx("span", {
						className: "text-xs text-muted-foreground font-normal mt-0.5 truncate",
						children: subtitle
					}) : null]
				})]
			}), chevronSvg]
		})
	});
});
AccordionHeading.displayName = "AccordionHeading";
var AccordionTrigger = AccordionHeading;
var AccordionContent = React$1.forwardRef(function AccordionContent({ forceMount = false, className, children, ...props }, ref) {
	const accCtx = React$1.useContext(AccordionContext);
	const itemCtx = useAccordionItemContext();
	const sc = ACCORDION_SIZES[accCtx.size] ?? ACCORDION_SIZES.md;
	const regionRef = React$1.useRef(null);
	const innerRef = React$1.useRef(null);
	const wasOpenRef = React$1.useRef(itemCtx.isOpen);
	const animDisabled = accCtx.animation === false;
	React$1.useLayoutEffect(() => {
		const el = regionRef.current;
		if (!el) return;
		if (!itemCtx.isOpen && !forceMount) el.setAttribute("hidden", "until-found");
		else el.removeAttribute("hidden");
		const onBeforeMatch = () => {
			if (!itemCtx.isOpen && !itemCtx.disabled) itemCtx.toggle();
		};
		el.addEventListener("beforematch", onBeforeMatch);
		return () => el.removeEventListener("beforematch", onBeforeMatch);
	}, [itemCtx, forceMount]);
	React$1.useLayoutEffect(() => {
		const prev = wasOpenRef.current;
		wasOpenRef.current = itemCtx.isOpen;
		if (!prev && itemCtx.isOpen && innerRef.current && canAnimateElement(accCtx.animation)) {
			const ctrl = playManagedMotion(innerRef.current, {
				opacity: [.001, 1],
				y: [4, 0]
			}, {
				duration: .22,
				ease: "outExpo"
			});
			return () => ctrl?.stop?.();
		}
	}, [itemCtx.isOpen, accCtx.animation]);
	return /* @__PURE__ */ jsx("div", {
		ref: mergeRefs(regionRef, ref),
		id: itemCtx.panelId,
		role: "region",
		"aria-labelledby": itemCtx.headingId,
		className: cn("vibe-accordion-content grid overflow-hidden", animDisabled ? "transition-none duration-0" : "transition-[grid-template-rows,opacity] duration-200 ease-out", itemCtx.isOpen ? "grid-rows-[1fr] opacity-100" : "grid-rows-[0fr] opacity-0"),
		children: /* @__PURE__ */ jsx("div", {
			className: "overflow-hidden",
			children: /* @__PURE__ */ jsx("div", {
				ref: innerRef,
				className: cn("text-muted-foreground leading-relaxed", sc.content, className),
				...props,
				children
			})
		})
	});
});
AccordionContent.displayName = "AccordionContent";
var AccordionPanel = AccordionContent;
var AccordionItem = React$1.forwardRef(function AccordionItem({ value: providedValue, title, subtitle, icon, badge, badgeVariant = "secondary", defaultOpen = false, open = false, disabled = false, headingLevel = "h3", children, className, ...props }, ref) {
	const reactId = React$1.useId();
	const itemValue = providedValue ?? `item-${reactId}`;
	const headingId = `vibe-acc-head-${reactId.replace(/:/g, "")}`;
	const panelId = `vibe-acc-panel-${reactId.replace(/:/g, "")}`;
	const accCtx = React$1.useContext(AccordionContext);
	const isSeparated = accCtx.variant === "separated" || accCtx.variant === "card";
	const isOpen = accCtx.openValues.includes(itemValue);
	const effectiveDisabled = accCtx.disabled || disabled;
	React$1.useLayoutEffect(() => {
		if (defaultOpen || open) accCtx.registerDefaultOpen(itemValue);
	}, []);
	const toggle = React$1.useCallback(() => {
		accCtx.toggleValue(itemValue, effectiveDisabled);
	}, [
		accCtx,
		effectiveDisabled,
		itemValue
	]);
	const hasTitleShorthand = title !== void 0 && title !== null;
	return /* @__PURE__ */ jsx(AccordionItemContext.Provider, {
		value: {
			value: itemValue,
			isOpen,
			disabled: effectiveDisabled,
			headingId,
			panelId,
			toggle
		},
		children: /* @__PURE__ */ jsx("div", {
			ref,
			"data-accordion-item": "",
			"data-state": isOpen ? "open" : "closed",
			className: cn("vibe-accordion-item group/item w-full relative transition-colors", isSeparated && "vibe-accordion-card border border-border bg-card shadow-2xs transition-all duration-200 overflow-hidden", isSeparated && isOpen && "border-primary/40 ring-1 ring-primary/20 shadow-xs", effectiveDisabled && "opacity-60 pointer-events-none select-none", className),
			...props,
			children: hasTitleShorthand ? /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx(AccordionHeading, {
				headingLevel,
				subtitle,
				icon,
				badge,
				badgeVariant,
				children: title
			}), /* @__PURE__ */ jsx(AccordionContent, { children })] }) : children
		})
	});
});
AccordionItem.displayName = "AccordionItem";
//#endregion
export { Accordion, AccordionContent, AccordionHeading, AccordionItem, AccordionPanel, AccordionTrigger };
