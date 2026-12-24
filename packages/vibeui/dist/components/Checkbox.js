'use client';
import { cn } from "../lib/cn.js";
import { FieldMessage, buildDescribedBy } from "./Field.js";
import { useFieldError } from "./Form.js";
import { ChoiceGroupBase, useChoiceGroupContext, useChoiceGroupItem } from "./ChoiceGroup.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Checkbox.tsx
var CHECKBOX_SIZES = {
	xs: {
		box: "size-3 rounded-xs",
		icon: "size-2",
		label: "text-xs",
		desc: "text-[10px]"
	},
	sm: {
		box: "size-3.5 rounded-sm",
		icon: "size-2.5",
		label: "text-xs",
		desc: "text-[11px]"
	},
	md: {
		box: "size-4 rounded-sm",
		icon: "size-3",
		label: "text-sm",
		desc: "text-xs"
	},
	lg: {
		box: "size-4.5 rounded-sm",
		icon: "size-3.5",
		label: "text-sm",
		desc: "text-xs"
	},
	xl: {
		box: "size-5 rounded-md",
		icon: "size-4",
		label: "text-base",
		desc: "text-sm"
	}
};
var BOX_COLORS = {
	primary: "border-input dark:border-foreground/30 hover:border-foreground/50 bg-transparent text-primary-foreground peer-checked:bg-primary peer-checked:border-primary peer-indeterminate:bg-primary peer-indeterminate:border-primary",
	secondary: "border-input dark:border-foreground/30 hover:border-foreground/50 bg-transparent text-background peer-checked:bg-secondary-foreground peer-checked:border-secondary-foreground peer-indeterminate:bg-secondary-foreground peer-indeterminate:border-secondary-foreground",
	success: "border-input dark:border-foreground/30 hover:border-foreground/50 bg-transparent text-success-foreground peer-checked:bg-success peer-checked:border-success peer-indeterminate:bg-success peer-indeterminate:border-success",
	warning: "border-input dark:border-foreground/30 hover:border-foreground/50 bg-transparent text-warning-foreground peer-checked:bg-warning peer-checked:border-warning peer-indeterminate:bg-warning peer-indeterminate:border-warning",
	danger: "border-input dark:border-foreground/30 hover:border-foreground/50 bg-transparent text-destructive-foreground peer-checked:bg-destructive peer-checked:border-destructive peer-indeterminate:bg-destructive peer-indeterminate:border-destructive",
	destructive: "border-input dark:border-foreground/30 hover:border-foreground/50 bg-transparent text-destructive-foreground peer-checked:bg-destructive peer-checked:border-destructive peer-indeterminate:bg-destructive peer-indeterminate:border-destructive",
	info: "border-input dark:border-foreground/30 hover:border-foreground/50 bg-transparent text-info-foreground peer-checked:bg-info peer-checked:border-info peer-indeterminate:bg-info peer-indeterminate:border-info"
};
var CARD_CHECKED_COLORS = {
	primary: "has-checked:border-primary has-checked:ring-1 has-checked:ring-primary/20 has-checked:bg-primary/5 has-checked:hover:border-primary has-checked:hover:bg-primary/10",
	secondary: "has-checked:border-secondary-foreground/70 has-checked:ring-1 has-checked:ring-secondary-foreground/20 has-checked:bg-secondary/40 has-checked:hover:border-secondary-foreground/80 has-checked:hover:bg-secondary/60",
	success: "has-checked:border-success has-checked:ring-1 has-checked:ring-success/20 has-checked:bg-success/5 has-checked:hover:border-success has-checked:hover:bg-success/10",
	warning: "has-checked:border-warning has-checked:ring-1 has-checked:ring-warning/20 has-checked:bg-warning/5 has-checked:hover:border-warning has-checked:hover:bg-warning/10",
	danger: "has-checked:border-destructive has-checked:ring-1 has-checked:ring-destructive/20 has-checked:bg-destructive/5 has-checked:hover:border-destructive has-checked:hover:bg-destructive/10",
	destructive: "has-checked:border-destructive has-checked:ring-1 has-checked:ring-destructive/20 has-checked:bg-destructive/5 has-checked:hover:border-destructive has-checked:hover:bg-destructive/10",
	info: "has-checked:border-info has-checked:ring-1 has-checked:ring-info/20 has-checked:bg-info/5 has-checked:hover:border-info has-checked:hover:bg-info/10"
};
var Checkbox = React$1.forwardRef(function Checkbox({ id, name, label, description, error, errorName, info, size = "md", variant = "primary", color, card = false, indicator = true, hideIndicator = false, indeterminate = false, disabled = false, onChange, onCheckedChange, wrapperClassName, className, children, ...props }, ref) {
	const reactId = React$1.useId();
	const checkboxId = id ?? `vibe-checkbox-${reactId}`;
	const innerRef = React$1.useRef(null);
	const isGroupAll = Boolean(props["data-vibe-group-all"]);
	React$1.useImperativeHandle(ref, () => innerRef.current);
	const { resolvedDisabled, resolvedChecked, resolvedIndeterminate, handleChange } = useChoiceGroupItem({
		inputRef: innerRef,
		value: props.value,
		checkedProp: props.checked,
		disabled,
		isGroupAll,
		onChange,
		onCheckedChange
	});
	const effectiveIndeterminate = resolvedIndeterminate ?? indeterminate;
	React$1.useEffect(() => {
		if (innerRef.current && innerRef.current.indeterminate !== effectiveIndeterminate) innerRef.current.indeterminate = effectiveIndeterminate;
	}, [effectiveIndeterminate]);
	const formError = useFieldError(errorName ?? name ?? "");
	const resolvedError = error !== void 0 ? error : formError;
	const hasError = Boolean(resolvedError);
	const resolvedVariant = color ?? variant;
	const showIndicator = indicator && !hideIndicator;
	const sc = CHECKBOX_SIZES[size] ?? CHECKBOX_SIZES.md;
	const boxColor = hasError ? "border-destructive bg-transparent text-destructive-foreground peer-checked:bg-destructive peer-checked:border-destructive peer-indeterminate:bg-destructive peer-indeterminate:border-destructive" : BOX_COLORS[resolvedVariant] ?? BOX_COLORS.primary;
	const describedBy = buildDescribedBy(checkboxId, {
		error: resolvedError,
		description,
		info
	});
	const hasText = Boolean(label || description || children);
	const inputElement = /* @__PURE__ */ jsx("input", {
		ref: innerRef,
		id: checkboxId,
		name,
		type: "checkbox",
		disabled: resolvedDisabled,
		"aria-invalid": hasError ? "true" : "false",
		"aria-describedby": describedBy,
		onChange: handleChange,
		className: "peer sr-only",
		...props,
		...resolvedChecked !== void 0 ? { checked: resolvedChecked } : {}
	});
	const indicatorElement = /* @__PURE__ */ jsxs("div", {
		className: cn("vibe-checkbox-box relative border transition-colors duration-150 flex items-center justify-center shadow-2xs pointer-events-none", sc.box, boxColor, "peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-1 peer-focus-visible:ring-offset-background peer-disabled:opacity-50 peer-disabled:pointer-events-none", "peer-checked:[&_.check-icon]:opacity-100 peer-checked:[&_.check-icon]:scale-100", "peer-indeterminate:[&_.check-icon]:opacity-0! peer-indeterminate:[&_.check-icon]:scale-75!", "peer-indeterminate:[&_.indeterminate-icon]:opacity-100 peer-indeterminate:[&_.indeterminate-icon]:scale-100"),
		children: [/* @__PURE__ */ jsx("svg", {
			className: cn("check-icon stroke-2 pointer-events-none fill-none stroke-current shrink-0 absolute inset-0 m-auto opacity-0 scale-75 transition-all duration-100 ease-out", sc.icon),
			viewBox: "0 0 24 24",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: /* @__PURE__ */ jsx("path", { d: "M4 12l5 5L20 7" })
		}), /* @__PURE__ */ jsx("svg", {
			className: cn("indeterminate-icon stroke-2 pointer-events-none fill-none stroke-current shrink-0 absolute inset-0 m-auto opacity-0 scale-75 transition-all duration-100 ease-out", sc.icon),
			viewBox: "0 0 24 24",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: /* @__PURE__ */ jsx("path", { d: "M6 12h12" })
		})]
	});
	return /* @__PURE__ */ jsxs("div", {
		className: cn("vibe-checkbox", card ? "w-full" : !hasText ? "inline-flex items-center justify-center" : "w-fit", wrapperClassName),
		children: [card ? /* @__PURE__ */ jsxs("label", {
			htmlFor: checkboxId,
			className: cn("vibe-checkbox-card relative h-full flex items-start gap-3 p-3.5 border transition-all duration-150 cursor-pointer select-none shadow-2xs has-focus-visible:ring-2 has-focus-visible:ring-ring has-disabled:opacity-50 has-disabled:pointer-events-none", hasError ? "border-destructive/60 bg-destructive/5" : "border-border bg-muted hover:bg-muted/80 hover:border-border/80", CARD_CHECKED_COLORS[resolvedVariant] ?? CARD_CHECKED_COLORS.primary, className),
			children: [showIndicator ? /* @__PURE__ */ jsxs("div", {
				className: cn("relative flex items-center justify-center shrink-0 mt-0.5", sc.box),
				children: [inputElement, indicatorElement]
			}) : inputElement, /* @__PURE__ */ jsxs("div", {
				className: "flex-1 min-w-0",
				children: [
					label ? /* @__PURE__ */ jsx("div", {
						className: cn(sc.label, "font-medium text-foreground leading-snug"),
						children: label
					}) : null,
					description ? /* @__PURE__ */ jsx("p", {
						id: `${checkboxId}-description`,
						className: cn(sc.desc, "text-muted-foreground mt-0.5 leading-relaxed"),
						children: description
					}) : null,
					children ? /* @__PURE__ */ jsx("div", {
						className: cn(label || description ? "mt-1.5" : cn(sc.label, "font-medium text-foreground leading-snug")),
						children
					}) : null
				]
			})]
		}) : /* @__PURE__ */ jsxs("label", {
			htmlFor: checkboxId,
			className: cn("inline-flex gap-2.5 select-none has-disabled:opacity-50 has-disabled:cursor-not-allowed has-disabled:pointer-events-none", description ? "items-start" : "items-center", resolvedDisabled ? "cursor-not-allowed opacity-50 pointer-events-none" : "cursor-pointer", className),
			children: [showIndicator ? /* @__PURE__ */ jsxs("div", {
				className: cn("relative flex items-center justify-center shrink-0", sc.box, description && "mt-0.5"),
				children: [inputElement, indicatorElement]
			}) : inputElement, hasText ? /* @__PURE__ */ jsxs("div", {
				className: "flex flex-col",
				children: [label || children ? /* @__PURE__ */ jsx("span", {
					className: cn(sc.label, "font-medium leading-normal", hasError ? "text-destructive" : "text-foreground"),
					children: label ?? children
				}) : null, description ? /* @__PURE__ */ jsx("span", {
					id: `${checkboxId}-description`,
					className: cn(sc.desc, "text-muted-foreground mt-0.5 leading-normal"),
					children: description
				}) : null]
			}) : null]
		}), /* @__PURE__ */ jsx(FieldMessage, {
			id: checkboxId,
			error: resolvedError,
			info,
			marginClassName: "mt-1"
		})]
	});
});
var CheckboxGroupAll = React$1.forwardRef(function CheckboxGroupAll({ label = "Select all", ...props }, ref) {
	const group = useChoiceGroupContext();
	return /* @__PURE__ */ jsx(Checkbox, {
		ref,
		label,
		variant: props.variant ?? group?.variant,
		size: props.size ?? group?.size,
		"data-vibe-group-all": "true",
		...props
	});
});
var CheckboxGroup = React$1.forwardRef(function CheckboxGroup(props, ref) {
	return /* @__PURE__ */ jsx(ChoiceGroupBase, {
		ref,
		mode: "checkbox",
		baseClassName: "vibe-checkbox-group",
		renderAllControl: ({ label, description, variant, size, disabled }) => /* @__PURE__ */ jsx(CheckboxGroupAll, {
			label,
			description,
			variant,
			size,
			disabled
		}),
		...props
	});
});
//#endregion
export { Checkbox, CheckboxGroup, CheckboxGroupAll };
