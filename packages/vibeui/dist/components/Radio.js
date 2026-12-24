'use client';
import { cn } from "../lib/cn.js";
import { FieldMessage, buildDescribedBy } from "./Field.js";
import { useFieldError } from "./Form.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Radio.tsx
var RadioGroupContext = React$1.createContext(null);
var GRID_COL_CLASSES = {
	1: "grid grid-cols-1 gap-3",
	2: "grid grid-cols-1 sm:grid-cols-2 gap-3",
	3: "grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3",
	4: "grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3"
};
var RadioGroup = React$1.forwardRef(function RadioGroup({ name, value, defaultValue, onValueChange, label, legend, description, required = false, error, errorName, disabled, orientation = "vertical", columns = 2, className, children, ...props }, ref) {
	const generatedName = React$1.useId();
	const resolvedName = name ?? `vibe-radio-group-${generatedName}`;
	const groupId = props.id ?? `vibe-radio-group-${generatedName}`;
	const formError = useFieldError(errorName ?? name ?? "");
	const resolvedError = error !== void 0 ? error : formError;
	const hasError = Boolean(resolvedError);
	const [uncontrolledValue, setUncontrolledValue] = React$1.useState(defaultValue);
	const currentValue = value !== void 0 ? value : uncontrolledValue;
	const resolvedLegend = legend ?? label;
	const describedBy = buildDescribedBy(groupId, {
		error: resolvedError,
		description
	});
	const handleValueChange = React$1.useCallback((nextVal) => {
		if (value === void 0) setUncontrolledValue(nextVal);
		onValueChange?.(nextVal);
	}, [value, onValueChange]);
	const layoutClass = orientation === "grid" ? GRID_COL_CLASSES[columns] ?? GRID_COL_CLASSES[2] : orientation === "horizontal" ? "flex flex-wrap items-center gap-4 sm:gap-6" : "flex flex-col gap-2.5";
	return /* @__PURE__ */ jsx(RadioGroupContext.Provider, {
		value: {
			name: resolvedName,
			value: currentValue,
			defaultValue,
			onValueChange: handleValueChange,
			disabled
		},
		children: /* @__PURE__ */ jsxs("fieldset", {
			ref,
			disabled,
			"aria-invalid": hasError ? "true" : void 0,
			"aria-describedby": describedBy,
			className: cn("vibe-radio-group space-y-2", className),
			...props,
			children: [
				resolvedLegend ? /* @__PURE__ */ jsxs("legend", {
					className: "text-xs font-semibold text-foreground select-none",
					children: [resolvedLegend, required ? /* @__PURE__ */ jsx("span", {
						className: "text-destructive font-bold ml-0.5",
						"aria-hidden": "true",
						children: "*"
					}) : null]
				}) : null,
				description ? /* @__PURE__ */ jsx("p", {
					id: `${groupId}-description`,
					className: "text-xs text-muted-foreground",
					children: description
				}) : null,
				/* @__PURE__ */ jsx("div", {
					className: cn(layoutClass, "pt-0.5"),
					children
				}),
				/* @__PURE__ */ jsx(FieldMessage, {
					id: groupId,
					error: resolvedError,
					marginClassName: "mt-1"
				})
			]
		})
	});
});
var RADIO_SIZES = {
	xs: {
		outer: "size-3",
		dot: "size-1",
		label: "text-xs",
		desc: "text-[10px]"
	},
	sm: {
		outer: "size-3.5",
		dot: "size-1.5",
		label: "text-xs",
		desc: "text-[11px]"
	},
	md: {
		outer: "size-4",
		dot: "size-2",
		label: "text-sm",
		desc: "text-xs"
	},
	lg: {
		outer: "size-4.5",
		dot: "size-2",
		label: "text-sm",
		desc: "text-xs"
	},
	xl: {
		outer: "size-5",
		dot: "size-2.5",
		label: "text-base",
		desc: "text-sm"
	}
};
var OUTER_COLORS = {
	primary: "border-input dark:border-foreground/30 hover:border-foreground/50 bg-background peer-checked:border-primary text-primary peer-checked:bg-primary/5",
	secondary: "border-input dark:border-foreground/30 hover:border-foreground/50 bg-background peer-checked:border-secondary-foreground/80 text-secondary-foreground peer-checked:bg-secondary/40",
	success: "border-input dark:border-foreground/30 hover:border-foreground/50 bg-background peer-checked:border-success text-success peer-checked:bg-success/5",
	warning: "border-input dark:border-foreground/30 hover:border-foreground/50 bg-background peer-checked:border-warning text-warning peer-checked:bg-warning/5",
	danger: "border-input dark:border-foreground/30 hover:border-foreground/50 bg-background peer-checked:border-destructive text-destructive peer-checked:bg-destructive/5",
	destructive: "border-input dark:border-foreground/30 hover:border-foreground/50 bg-background peer-checked:border-destructive text-destructive peer-checked:bg-destructive/5",
	info: "border-input dark:border-foreground/30 hover:border-foreground/50 bg-background peer-checked:border-info text-info peer-checked:bg-info/5"
};
var DOT_COLORS = {
	primary: "bg-primary",
	secondary: "bg-secondary-foreground",
	success: "bg-success",
	warning: "bg-warning",
	danger: "bg-destructive",
	destructive: "bg-destructive",
	info: "bg-info"
};
var RADIO_CARD_COLORS = {
	primary: "has-checked:border-primary has-checked:ring-1 has-checked:ring-primary/20 has-checked:bg-primary/5 has-checked:hover:border-primary has-checked:hover:bg-primary/10",
	secondary: "has-checked:border-secondary-foreground/70 has-checked:ring-1 has-checked:ring-secondary-foreground/20 has-checked:bg-secondary/40 has-checked:hover:border-secondary-foreground/80 has-checked:hover:bg-secondary/60",
	success: "has-checked:border-success has-checked:ring-1 has-checked:ring-success/20 has-checked:bg-success/5 has-checked:hover:border-success has-checked:hover:bg-success/10",
	warning: "has-checked:border-warning has-checked:ring-1 has-checked:ring-warning/20 has-checked:bg-warning/5 has-checked:hover:border-warning has-checked:hover:bg-warning/10",
	danger: "has-checked:border-destructive has-checked:ring-1 has-checked:ring-destructive/20 has-checked:bg-destructive/5 has-checked:hover:border-destructive has-checked:hover:bg-destructive/10",
	destructive: "has-checked:border-destructive has-checked:ring-1 has-checked:ring-destructive/20 has-checked:bg-destructive/5 has-checked:hover:border-destructive has-checked:hover:bg-destructive/10",
	info: "has-checked:border-info has-checked:ring-1 has-checked:ring-info/20 has-checked:bg-info/5 has-checked:hover:border-info has-checked:hover:bg-info/10"
};
var Radio = React$1.forwardRef(function Radio({ id, name, value, checked, label, description, error, errorName, info, size = "md", variant = "primary", color, card = false, indicator = true, hideIndicator = false, disabled = false, onChange, wrapperClassName, className, children, ...props }, ref) {
	const reactId = React$1.useId();
	const group = React$1.useContext(RadioGroupContext);
	const resolvedName = name ?? group?.name;
	const radioId = id ?? `vibe-radio-${reactId}`;
	const isDisabled = disabled || Boolean(group?.disabled);
	const isChecked = checked !== void 0 ? checked : group && group.value !== void 0 && value !== void 0 ? group.value === String(value) : void 0;
	const formError = useFieldError(errorName ?? resolvedName ?? "");
	const resolvedError = error !== void 0 ? error : formError;
	const hasError = Boolean(resolvedError);
	const resolvedVariant = color ?? variant;
	const showIndicator = indicator && !hideIndicator;
	const sc = RADIO_SIZES[size] ?? RADIO_SIZES.md;
	const outerColor = hasError ? "border-destructive bg-background peer-checked:border-destructive text-destructive" : OUTER_COLORS[resolvedVariant] ?? OUTER_COLORS.primary;
	const dotColor = hasError ? "bg-destructive" : DOT_COLORS[resolvedVariant] ?? DOT_COLORS.primary;
	const describedBy = buildDescribedBy(radioId, {
		error: resolvedError,
		description,
		info
	});
	const inputElement = /* @__PURE__ */ jsx("input", {
		ref,
		id: radioId,
		type: "radio",
		name: resolvedName,
		value,
		checked: isChecked,
		disabled: isDisabled,
		"aria-invalid": hasError ? "true" : "false",
		"aria-describedby": describedBy,
		onChange: (event) => {
			onChange?.(event);
			if (group?.onValueChange && value !== void 0) group.onValueChange(String(value));
		},
		className: "peer sr-only",
		...props
	});
	const circleElement = /* @__PURE__ */ jsx("div", {
		className: cn(sc.outer, outerColor, "rounded-full border transition-all duration-150 flex items-center justify-center shadow-2xs peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-1 peer-focus-visible:ring-offset-background peer-disabled:opacity-50 peer-disabled:pointer-events-none pointer-events-none peer-checked:[&_.radio-dot]:scale-100"),
		children: /* @__PURE__ */ jsx("span", { className: cn("radio-dot rounded-full scale-0 transition-transform duration-150", sc.dot, dotColor) })
	});
	return /* @__PURE__ */ jsxs("div", {
		className: cn("vibe-radio", wrapperClassName),
		children: [card ? /* @__PURE__ */ jsxs("label", {
			htmlFor: radioId,
			className: cn("vibe-radio-card relative h-full flex items-start gap-3 p-3.5 border transition-all duration-150 cursor-pointer select-none shadow-2xs has-focus-visible:ring-2 has-focus-visible:ring-ring has-disabled:opacity-50 has-disabled:pointer-events-none", hasError ? "border-destructive/60 bg-destructive/5" : "border-border bg-muted hover:bg-muted/80 hover:border-border/80", RADIO_CARD_COLORS[resolvedVariant] ?? RADIO_CARD_COLORS.primary, className),
			children: [showIndicator ? /* @__PURE__ */ jsxs("div", {
				className: cn("relative flex items-center justify-center shrink-0 mt-0.5", sc.outer),
				children: [inputElement, circleElement]
			}) : inputElement, /* @__PURE__ */ jsxs("div", {
				className: "flex-1 min-w-0",
				children: [
					label ? /* @__PURE__ */ jsx("div", {
						className: cn(sc.label, "font-medium text-foreground leading-snug"),
						children: label
					}) : null,
					description ? /* @__PURE__ */ jsx("p", {
						id: `${radioId}-description`,
						className: cn(sc.desc, "text-muted-foreground leading-relaxed mt-0.5"),
						children: description
					}) : null,
					children ? /* @__PURE__ */ jsx("div", {
						className: cn(label || description ? "mt-1.5" : cn(sc.label, "font-medium text-foreground leading-snug")),
						children
					}) : null
				]
			})]
		}) : /* @__PURE__ */ jsxs("label", {
			htmlFor: radioId,
			className: cn("inline-flex gap-2.5 select-none has-disabled:opacity-50 has-disabled:cursor-not-allowed has-disabled:pointer-events-none", description ? "items-start" : "items-center", isDisabled ? "cursor-not-allowed opacity-50 pointer-events-none" : "cursor-pointer", className),
			children: [showIndicator ? /* @__PURE__ */ jsxs("div", {
				className: cn("relative flex items-center justify-center shrink-0", sc.outer, description && "mt-0.5"),
				children: [inputElement, circleElement]
			}) : inputElement, label || description || children ? /* @__PURE__ */ jsxs("div", {
				className: "flex flex-col",
				children: [label || children ? /* @__PURE__ */ jsx("span", {
					className: cn(sc.label, "font-medium leading-tight", hasError ? "text-destructive" : "text-foreground"),
					children: label ?? children
				}) : null, description ? /* @__PURE__ */ jsx("span", {
					id: `${radioId}-description`,
					className: cn(sc.desc, "text-muted-foreground mt-0.5 leading-normal"),
					children: description
				}) : null]
			}) : null]
		}), /* @__PURE__ */ jsx(FieldMessage, {
			id: radioId,
			error: resolvedError,
			info,
			marginClassName: "mt-1"
		})]
	});
});
//#endregion
export { Radio, RadioGroup };
