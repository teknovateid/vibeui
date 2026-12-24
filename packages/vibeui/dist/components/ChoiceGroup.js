'use client';
import { cn } from "../lib/cn.js";
import { FieldMessage, buildDescribedBy } from "./Field.js";
import { useFieldError } from "./Form.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/ChoiceGroup.tsx
var ChoiceGroupContext = React$1.createContext(null);
function useChoiceGroupContext() {
	return React$1.useContext(ChoiceGroupContext);
}
function useChoiceGroupItem({ inputRef, value, checkedProp, disabled, isGroupAll, onChange, onCheckedChange }) {
	const group = useChoiceGroupContext();
	const itemId = React$1.useId();
	const valueStr = value !== void 0 && !Array.isArray(value) ? String(value) : void 0;
	const valueRef = React$1.useRef(valueStr);
	const checkedPropRef = React$1.useRef(checkedProp);
	const disabledRef = React$1.useRef(disabled);
	const mountedRef = React$1.useRef(false);
	valueRef.current = valueStr;
	checkedPropRef.current = checkedProp;
	disabledRef.current = disabled;
	React$1.useEffect(() => {
		if (!group || isGroupAll) return;
		return group.registerItem({
			id: itemId,
			inputRef,
			getValue: () => valueRef.current,
			isDisabled: () => Boolean(disabledRef.current || group.disabled),
			getCheckedProp: () => checkedPropRef.current
		});
	}, [
		group,
		isGroupAll,
		itemId,
		inputRef
	]);
	React$1.useEffect(() => {
		if (!group || isGroupAll) return;
		if (!mountedRef.current) {
			mountedRef.current = true;
			return;
		}
		group.notifyItemChange();
	}, [
		group,
		isGroupAll,
		disabled,
		valueStr,
		checkedProp
	]);
	const resolvedDisabled = disabled || Boolean(group?.disabled);
	const isManagedByGroupValue = Boolean(group && !isGroupAll && group.hasValueControl && valueStr !== void 0 && checkedProp === void 0);
	const resolvedChecked = isGroupAll && group ? group.allChecked : isManagedByGroupValue && group ? group.values.includes(valueStr) : checkedProp;
	const handleChange = React$1.useCallback((event) => {
		const nextChecked = event.currentTarget.checked;
		onChange?.(event);
		onCheckedChange?.(nextChecked);
		if (!group) return;
		if (isGroupAll) {
			group.toggleAll(nextChecked);
			return;
		}
		if (group.hasValueControl && valueStr !== void 0 && checkedProp === void 0) {
			group.toggleValue(valueStr, nextChecked);
			return;
		}
		group.notifyItemChange();
	}, [
		onChange,
		onCheckedChange,
		group,
		isGroupAll,
		valueStr,
		checkedProp
	]);
	return {
		group,
		resolvedDisabled,
		resolvedChecked,
		resolvedIndeterminate: isGroupAll && group ? group.indeterminate : void 0,
		handleChange
	};
}
var GRID_COLS = {
	1: "grid-cols-1",
	2: "grid-cols-1 sm:grid-cols-2",
	3: "grid-cols-1 sm:grid-cols-2 md:grid-cols-3",
	4: "grid-cols-1 sm:grid-cols-2 md:grid-cols-4"
};
var ChoiceGroupBase = React$1.forwardRef(function ChoiceGroupBase({ mode, baseClassName, renderAllControl, name, label, legend, description, error, errorName, orientation = "vertical", columns = 2, required = false, disabled = false, value, defaultValue, onValueChange, checkAll = false, checkAllLabel, checkAllDescription, variant = "primary", size = "md", labelPlacement = "right", className, children, ...props }, ref) {
	const groupId = React$1.useId();
	const resolvedGroupId = props.id ?? `${baseClassName}-${groupId}`;
	const formError = useFieldError(errorName ?? name ?? "");
	const resolvedError = error !== void 0 ? error : formError;
	const hasError = Boolean(resolvedError);
	const describedBy = buildDescribedBy(resolvedGroupId, {
		error: resolvedError,
		description
	});
	const hasValueControl = value !== void 0 || defaultValue !== void 0;
	const [uncontrolledValues, setUncontrolledValues] = React$1.useState(() => defaultValue ?? []);
	const currentValues = value !== void 0 ? value : uncontrolledValues;
	const valuesRef = React$1.useRef(currentValues);
	valuesRef.current = currentValues;
	const onValueChangeRef = React$1.useRef(onValueChange);
	onValueChangeRef.current = onValueChange;
	const isControlledValue = value !== void 0;
	const itemsRef = React$1.useRef(/* @__PURE__ */ new Map());
	const applyingAllRef = React$1.useRef(false);
	const [, setRevision] = React$1.useState(0);
	const bumpRevision = React$1.useCallback(() => {
		setRevision((r) => r + 1);
	}, []);
	const registerItem = React$1.useCallback((item) => {
		itemsRef.current.set(item.id, item);
		bumpRevision();
		return () => {
			itemsRef.current.delete(item.id);
			bumpRevision();
		};
	}, [bumpRevision]);
	const notifyItemChange = React$1.useCallback(() => {
		if (applyingAllRef.current) return;
		bumpRevision();
	}, [bumpRevision]);
	const isItemChecked = React$1.useCallback((item) => {
		const val = item.getValue();
		const checkedProp = item.getCheckedProp();
		if (hasValueControl && val !== void 0 && checkedProp === void 0) return valuesRef.current.includes(val);
		if (checkedProp !== void 0) return checkedProp;
		return Boolean(item.inputRef.current?.checked);
	}, [hasValueControl]);
	const toggleValue = React$1.useCallback((itemValue, nextChecked) => {
		const base = valuesRef.current;
		const exists = base.includes(itemValue);
		const nextValues = nextChecked ? exists ? base : [...base, itemValue] : base.filter((v) => v !== itemValue);
		if (!isControlledValue) setUncontrolledValues(nextValues);
		onValueChangeRef.current?.(nextValues);
	}, [isControlledValue]);
	const toggleAll = React$1.useCallback((nextChecked) => {
		const items = Array.from(itemsRef.current.values());
		if (hasValueControl) {
			const enabledValues = /* @__PURE__ */ new Set();
			items.forEach((item) => {
				const val = item.getValue();
				if (val !== void 0 && !item.isDisabled()) enabledValues.add(val);
			});
			const preserved = valuesRef.current.filter((v) => !enabledValues.has(v));
			const nextValues = nextChecked ? Array.from(/* @__PURE__ */ new Set([...preserved, ...enabledValues])) : preserved;
			if (!isControlledValue) setUncontrolledValues(nextValues);
			onValueChangeRef.current?.(nextValues);
			return;
		}
		applyingAllRef.current = true;
		try {
			items.forEach((item) => {
				if (item.isDisabled()) return;
				const input = item.inputRef.current;
				if (!input) return;
				if (input.checked !== nextChecked) input.click();
			});
		} finally {
			applyingAllRef.current = false;
		}
		bumpRevision();
	}, [
		hasValueControl,
		isControlledValue,
		bumpRevision
	]);
	const enabledItems = Array.from(itemsRef.current.values()).filter((item) => !item.isDisabled());
	const totalCount = enabledItems.length;
	const checkedCount = enabledItems.filter((item) => isItemChecked(item)).length;
	const allChecked = totalCount > 0 && checkedCount === totalCount;
	const isMixed = totalCount > 0 && checkedCount > 0 && checkedCount < totalCount;
	const indeterminate = mode === "checkbox" && isMixed;
	const contextValue = React$1.useMemo(() => ({
		mode,
		disabled,
		hasValueControl,
		values: currentValues,
		toggleValue,
		registerItem,
		notifyItemChange,
		allChecked,
		indeterminate,
		toggleAll,
		variant,
		size,
		labelPlacement
	}), [
		mode,
		disabled,
		hasValueControl,
		currentValues,
		toggleValue,
		registerItem,
		notifyItemChange,
		allChecked,
		indeterminate,
		toggleAll,
		variant,
		size,
		labelPlacement
	]);
	const resolvedLegend = label ?? legend;
	const isCheckAllString = typeof checkAll === "string" && checkAll.trim().length > 0;
	const showCheckAll = Boolean(checkAll);
	const resolvedCheckAllLabel = checkAllLabel ?? (isCheckAllString ? checkAll : "Select all");
	const state = allChecked ? "all" : isMixed ? "mixed" : "none";
	const layoutClasses = orientation === "horizontal" ? "flex flex-wrap items-center gap-4 sm:gap-6" : orientation === "grid" ? cn("grid gap-3", GRID_COLS[columns] ?? GRID_COLS[2]) : "flex flex-col gap-2.5";
	return /* @__PURE__ */ jsx(ChoiceGroupContext.Provider, {
		value: contextValue,
		children: /* @__PURE__ */ jsxs("fieldset", {
			ref,
			disabled,
			"aria-invalid": hasError ? "true" : void 0,
			"aria-describedby": describedBy,
			"data-state": state,
			className: cn(baseClassName, "space-y-2", allChecked && "is-all", isMixed && "is-mixed", className),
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
					id: `${resolvedGroupId}-description`,
					className: "text-xs text-muted-foreground",
					children: description
				}) : null,
				showCheckAll ? /* @__PURE__ */ jsx("div", {
					className: "pb-2 border-b border-border/60",
					children: renderAllControl({
						label: resolvedCheckAllLabel,
						description: checkAllDescription,
						variant,
						size,
						labelPlacement,
						disabled
					})
				}) : null,
				/* @__PURE__ */ jsx("div", {
					className: cn(layoutClasses, "pt-0.5"),
					children
				}),
				/* @__PURE__ */ jsx(FieldMessage, {
					id: resolvedGroupId,
					error: resolvedError,
					marginClassName: "mt-1"
				})
			]
		})
	});
});
//#endregion
export { ChoiceGroupBase, useChoiceGroupContext, useChoiceGroupItem };
