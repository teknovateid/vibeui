'use client';
import { cn } from "../lib/cn.js";
import { formatNumericDisplay, parseInitialNumeric, parseNumericString } from "../lib/number-format.js";
import { Input } from "./Input.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/InputCurrency.tsx
var InputCurrency = React$1.forwardRef(function InputCurrency({ name, prefix = "Rp", suffix, thousandSeparator = ".", decimalSeparator = ",", precision = 0, allowNegative = false, integer = false, stripDecimals = false, round = false, raw = true, keepFormat = false, value, defaultValue = "", onValueChange, placeholder = "0", wrapperClassName, className, onBlur: userOnBlur, ...props }, ref) {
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
	const normalizeValue = React$1.useCallback((rawInput, numericVal) => {
		if (resolvedPrecision === 0 && numericVal !== null) {
			const whole = round ? Math.round(numericVal) : Math.trunc(numericVal);
			return {
				raw: String(whole),
				numeric: whole
			};
		}
		return {
			raw: rawInput,
			numeric: numericVal
		};
	}, [resolvedPrecision, round]);
	const initialParsed = React$1.useMemo(() => {
		const parsed = parseInitialNumeric(defaultValue, formatOpts);
		return normalizeValue(parsed.raw, parsed.numeric);
	}, [
		defaultValue,
		formatOpts,
		normalizeValue
	]);
	const [uncontrolledDisplay, setUncontrolledDisplay] = React$1.useState(() => formatNumericDisplay(initialParsed.raw, formatOpts));
	const [rawValue, setRawValue] = React$1.useState(() => initialParsed.raw);
	const controlledParsed = React$1.useMemo(() => {
		if (value === void 0) return null;
		const parsed = parseInitialNumeric(value, formatOpts);
		return normalizeValue(parsed.raw, parsed.numeric);
	}, [
		formatOpts,
		normalizeValue,
		value
	]);
	const displayValue = controlledParsed !== null ? formatNumericDisplay(controlledParsed.raw, formatOpts) : uncontrolledDisplay;
	const currentRaw = controlledParsed !== null ? controlledParsed.raw : rawValue;
	return /* @__PURE__ */ jsxs(Fragment, { children: [name ? /* @__PURE__ */ jsx("input", {
		type: "hidden",
		name,
		value: isRawSubmit ? currentRaw : displayValue
	}) : null, /* @__PURE__ */ jsx(Input, {
		...props,
		ref,
		errorName: props.errorName ?? name,
		type: "text",
		inputMode: resolvedPrecision > 0 ? "decimal" : "numeric",
		prefix,
		suffix,
		placeholder,
		value: displayValue,
		wrapperClassName: cn("vibe-input-currency", wrapperClassName),
		className: cn("tabular-nums", className),
		onChange: (e) => {
			const parsed = parseNumericString(e.currentTarget.value, formatOpts);
			const formatted = formatNumericDisplay(parsed.raw, {
				...formatOpts,
				padDecimals: false
			});
			if (value === void 0) {
				setUncontrolledDisplay(formatted);
				setRawValue(parsed.raw);
			}
			onValueChange?.(parsed.raw, parsed.numeric);
		},
		onBlur: (e) => {
			if (resolvedPrecision > 0 && value === void 0 && rawValue !== "") setUncontrolledDisplay(formatNumericDisplay(rawValue, {
				...formatOpts,
				padDecimals: true
			}));
			userOnBlur?.(e);
		}
	})] });
});
//#endregion
export { InputCurrency };
