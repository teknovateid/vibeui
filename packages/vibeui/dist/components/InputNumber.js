'use client';
import { cn } from "../lib/cn.js";
import { formatNumericDisplay, parseInitialNumeric, parseNumericString } from "../lib/number-format.js";
import { Input } from "./Input.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/InputNumber.tsx
var InputNumber = React$1.forwardRef(function InputNumber({ name, thousandSeparator = ".", decimalSeparator = ",", precision = 0, allowNegative = false, integer = false, stripDecimals = false, round = false, raw = true, keepFormat = false, min, max, step = 1, clamp = false, stepper = false, keyboard = true, value, defaultValue = "", onValueChange, placeholder = "0", prefix, suffix, disabled, readOnly, wrapperClassName, className, onKeyDown: userOnKeyDown, onBlur: userOnBlur, ...props }, ref) {
	const resolvedPrecision = integer || stripDecimals ? 0 : precision;
	const isRawSubmit = raw && !keepFormat;
	const formatOpts = React$1.useMemo(() => ({
		thousandSeparator,
		decimalSeparator,
		precision: resolvedPrecision,
		allowNegative
	}), [
		allowNegative,
		decimalSeparator,
		resolvedPrecision,
		thousandSeparator
	]);
	const clampNumber = React$1.useCallback((num) => {
		let next = num;
		if (min !== void 0 && next < min) next = min;
		if (max !== void 0 && next > max) next = max;
		if (resolvedPrecision === 0) return round ? Math.round(next) : Math.trunc(next);
		return Number(next.toFixed(resolvedPrecision));
	}, [
		max,
		min,
		resolvedPrecision,
		round
	]);
	const initialParsed = React$1.useMemo(() => parseInitialNumeric(defaultValue, formatOpts), [defaultValue, formatOpts]);
	const [uncontrolledDisplay, setUncontrolledDisplay] = React$1.useState(() => formatNumericDisplay(initialParsed.raw, formatOpts));
	const [internalNumeric, setInternalNumeric] = React$1.useState(() => initialParsed.numeric);
	const controlledParsed = React$1.useMemo(() => value !== void 0 ? parseInitialNumeric(value, formatOpts) : null, [formatOpts, value]);
	const displayValue = controlledParsed !== null ? formatNumericDisplay(controlledParsed.raw, formatOpts) : uncontrolledDisplay;
	const currentNumeric = controlledParsed !== null ? controlledParsed.numeric : internalNumeric;
	const submittedValue = isRawSubmit ? currentNumeric ?? "" : displayValue;
	const applyNumeric = (next) => {
		const resolved = next !== null ? clampNumber(next) : null;
		const formatted = resolved !== null ? formatNumericDisplay(resolved, formatOpts) : "";
		if (value === void 0) {
			setUncontrolledDisplay(formatted);
			setInternalNumeric(resolved);
		}
		onValueChange?.(resolved);
	};
	const stepBy = (delta) => {
		if (disabled || readOnly) return;
		applyNumeric((currentNumeric ?? min ?? 0) + delta);
	};
	const stepperButtons = stepper ? /* @__PURE__ */ jsxs("div", {
		className: "flex flex-col border-l border-border/60 pl-1 ml-2 self-stretch justify-center my-0.5 shrink-0 select-none",
		children: [/* @__PURE__ */ jsx("button", {
			type: "button",
			tabIndex: -1,
			"aria-label": "Increase value",
			disabled: disabled || readOnly || max !== void 0 && currentNumeric !== null && currentNumeric >= max,
			onClick: (e) => {
				e.stopPropagation();
				stepBy(step);
			},
			className: "px-1.5 leading-none text-muted-foreground hover:text-foreground hover:bg-muted/60 rounded-xs transition-colors flex items-center justify-center flex-1 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-30 disabled:pointer-events-none",
			children: /* @__PURE__ */ jsx("svg", {
				className: "size-2.5",
				viewBox: "0 0 24 24",
				fill: "none",
				stroke: "currentColor",
				strokeWidth: "2.5",
				strokeLinecap: "round",
				strokeLinejoin: "round",
				"aria-hidden": "true",
				children: /* @__PURE__ */ jsx("path", { d: "m18 15-6-6-6 6" })
			})
		}), /* @__PURE__ */ jsx("button", {
			type: "button",
			tabIndex: -1,
			"aria-label": "Decrease value",
			disabled: disabled || readOnly || min !== void 0 && currentNumeric !== null && currentNumeric <= min,
			onClick: (e) => {
				e.stopPropagation();
				stepBy(-step);
			},
			className: "px-1.5 leading-none text-muted-foreground hover:text-foreground hover:bg-muted/60 rounded-xs transition-colors flex items-center justify-center flex-1 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-30 disabled:pointer-events-none",
			children: /* @__PURE__ */ jsx("svg", {
				className: "size-2.5",
				viewBox: "0 0 24 24",
				fill: "none",
				stroke: "currentColor",
				strokeWidth: "2.5",
				strokeLinecap: "round",
				strokeLinejoin: "round",
				"aria-hidden": "true",
				children: /* @__PURE__ */ jsx("path", { d: "m6 9 6 6 6-6" })
			})
		})]
	}) : null;
	const combinedSuffix = suffix && stepperButtons ? /* @__PURE__ */ jsxs("span", {
		className: "inline-flex items-center",
		children: [/* @__PURE__ */ jsx("span", { children: suffix }), stepperButtons]
	}) : suffix ?? stepperButtons ?? void 0;
	return /* @__PURE__ */ jsxs(Fragment, { children: [name ? /* @__PURE__ */ jsx("input", {
		type: "hidden",
		name,
		value: submittedValue
	}) : null, /* @__PURE__ */ jsx(Input, {
		...props,
		ref,
		errorName: props.errorName ?? name,
		disabled,
		readOnly,
		type: "text",
		inputMode: resolvedPrecision > 0 ? "decimal" : "numeric",
		placeholder,
		prefix,
		suffix: combinedSuffix,
		value: displayValue,
		wrapperClassName: cn("vibe-input-number", wrapperClassName),
		className: cn("tabular-nums", className),
		onChange: (e) => {
			const parsed = parseNumericString(e.currentTarget.value, formatOpts);
			const formatted = formatNumericDisplay(parsed.raw, {
				...formatOpts,
				padDecimals: false
			});
			if (value === void 0) {
				setUncontrolledDisplay(formatted);
				setInternalNumeric(parsed.numeric);
			}
			onValueChange?.(parsed.numeric);
		},
		onKeyDown: (e) => {
			userOnKeyDown?.(e);
			if (e.defaultPrevented || !keyboard) return;
			if (e.key === "ArrowUp") {
				e.preventDefault();
				stepBy(step);
			} else if (e.key === "ArrowDown") {
				e.preventDefault();
				stepBy(-step);
			}
		},
		onBlur: (e) => {
			if (clamp && currentNumeric !== null) applyNumeric(currentNumeric);
			else if (resolvedPrecision > 0 && value === void 0 && currentNumeric !== null) setUncontrolledDisplay(formatNumericDisplay(currentNumeric, {
				...formatOpts,
				padDecimals: true
			}));
			userOnBlur?.(e);
		}
	})] });
});
//#endregion
export { InputNumber };
