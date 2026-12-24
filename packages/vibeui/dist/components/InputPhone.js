'use client';
import { cn } from "../lib/cn.js";
import { FieldLabel, FieldMessage, buildDescribedBy } from "./Field.js";
import { useFieldError } from "./Form.js";
import { INPUT_SIZE_CONFIG, getFieldAnimationClass, getInputVariantClasses } from "./Input.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/InputPhone.tsx
var PHONE_COUNTRIES = [
	{
		code: "ID",
		dial: "62",
		name: "Indonesia",
		mask: "###-####-####",
		placeholder: "812-3456-7890"
	},
	{
		code: "US",
		dial: "1",
		name: "United States",
		mask: "(###) ###-####",
		placeholder: "(555) 234-5678"
	},
	{
		code: "SG",
		dial: "65",
		name: "Singapore",
		mask: "#### ####",
		placeholder: "8123 4567"
	},
	{
		code: "MY",
		dial: "60",
		name: "Malaysia",
		mask: "##-### ####",
		placeholder: "12-345 6789"
	},
	{
		code: "GB",
		dial: "44",
		name: "United Kingdom",
		mask: "#### ######",
		placeholder: "7911 123456"
	},
	{
		code: "JP",
		dial: "81",
		name: "Japan",
		mask: "##-####-####",
		placeholder: "90-1234-5678"
	}
];
function normalizePhoneDigits(rawInput, dial, countryCode, preserveLeadingZero = false) {
	let digits = rawInput.replace(/\D/g, "");
	if (!digits) return "";
	if (!preserveLeadingZero && dial && digits.startsWith(dial) && digits.length > dial.length + 2) digits = digits.slice(dial.length);
	if (!preserveLeadingZero && countryCode === "ID" && digits.startsWith("0")) digits = digits.slice(1);
	return digits.slice(0, 14);
}
function applyMask(digits, mask) {
	if (!digits) return "";
	let result = "";
	let idx = 0;
	for (let i = 0; i < mask.length && idx < digits.length; i++) if (mask[i] === "#") result += digits[idx++];
	else result += mask[i];
	if (idx < digits.length) result += digits.slice(idx);
	return result;
}
var InputPhone = React$1.forwardRef(function InputPhone({ id, name, label, description, info, error, errorName, country = "ID", mask: maskProp, onCountryChange, value, defaultValue = "", onValueChange, size = "md", variant = "primary", animation = false, placeholder, clean = false, cleanPrefix = true, disabled = false, readOnly = false, required = false, wrapperClassName, className }, ref) {
	const reactId = React$1.useId();
	const inputId = id ?? name ?? `vibe-phone-${reactId}`;
	const formError = useFieldError(errorName ?? name ?? "");
	const resolvedError = error !== void 0 ? error : formError;
	const hasError = Boolean(resolvedError);
	const sc = INPUT_SIZE_CONFIG[size] ?? INPUT_SIZE_CONFIG.md;
	const describedBy = buildDescribedBy(inputId, {
		error: resolvedError,
		description,
		info
	});
	const [selectedCountry, setSelectedCountry] = React$1.useState(country);
	React$1.useEffect(() => {
		setSelectedCountry(country);
	}, [country]);
	const isNoCountry = selectedCountry.toUpperCase() === "NONE";
	const preset = isNoCountry ? null : PHONE_COUNTRIES.find((c) => c.code === selectedCountry) ?? PHONE_COUNTRIES[0];
	const resolvedMask = maskProp ?? preset?.mask ?? "###-####-####";
	const preserveLeadingZero = isNoCountry || resolvedMask.startsWith("0") || resolvedMask.startsWith("(0");
	const activeDial = preset?.dial ?? "";
	const activeCode = preset?.code ?? "NONE";
	const inputPlaceholder = maskProp ? maskProp.replace(/#/g, "0") : preset?.placeholder ?? "0812-3456-7890";
	const [uncontrolledDigits, setUncontrolledDigits] = React$1.useState(() => normalizePhoneDigits(defaultValue, activeDial, activeCode, preserveLeadingZero));
	const digits = value !== void 0 ? normalizePhoneDigits(value, activeDial, activeCode, preserveLeadingZero) : uncontrolledDigits;
	const formattedLocal = applyMask(digits, resolvedMask);
	const fullFormatted = !digits ? "" : activeDial && !resolvedMask.startsWith("+") && !preserveLeadingZero ? `+${activeDial} ${formattedLocal}` : formattedLocal;
	const isCleanMode = Boolean(clean);
	const usePrefix = clean === "local" ? false : cleanPrefix;
	const cleanDigits = !digits ? "" : !activeDial || preserveLeadingZero ? digits : usePrefix ? `${activeDial}${digits}` : activeCode === "ID" && !digits.startsWith("0") ? `0${digits}` : digits;
	const submittedValue = isCleanMode ? cleanDigits : fullFormatted;
	return /* @__PURE__ */ jsxs("div", {
		className: cn("vibe-input-phone w-full", wrapperClassName),
		children: [
			/* @__PURE__ */ jsx(FieldLabel, {
				htmlFor: inputId,
				label,
				required,
				description,
				descriptionId: description ? `${inputId}-description` : void 0
			}),
			name ? /* @__PURE__ */ jsx("input", {
				type: "hidden",
				name,
				value: submittedValue
			}) : null,
			/* @__PURE__ */ jsxs("div", {
				className: cn("vibe-input-control relative w-full flex items-center overflow-hidden transition-colors duration-150", variant === "flush" ? `${sc.heightText} rounded-none` : `${sc.heightText} ${sc.radius}`, getInputVariantClasses(variant, hasError), disabled && "opacity-50 pointer-events-none bg-muted/40 cursor-not-allowed", !disabled && readOnly && "bg-muted/20 cursor-default", getFieldAnimationClass(animation, hasError), className),
				children: [!isNoCountry && preset ? /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx("label", {
					className: "sr-only",
					htmlFor: `${inputId}-country`,
					children: "Country code"
				}), /* @__PURE__ */ jsx("select", {
					id: `${inputId}-country`,
					value: preset.code,
					disabled: disabled || readOnly,
					onChange: (e) => {
						const nextCode = e.currentTarget.value;
						setSelectedCountry(nextCode);
						onCountryChange?.(nextCode);
					},
					className: cn("h-full bg-transparent border-r border-border/70 px-2.5 text-muted-foreground font-medium focus:outline-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset cursor-pointer", sc.affixText),
					children: PHONE_COUNTRIES.map((c) => /* @__PURE__ */ jsxs("option", {
						value: c.code,
						children: [
							c.code,
							" +",
							c.dial
						]
					}, c.code))
				})] }) : null, /* @__PURE__ */ jsx("input", {
					ref,
					id: inputId,
					type: "tel",
					inputMode: "tel",
					autoComplete: "tel-national",
					disabled,
					readOnly,
					required,
					placeholder: placeholder ?? inputPlaceholder,
					value: formattedLocal,
					"aria-invalid": hasError ? "true" : "false",
					"aria-describedby": describedBy,
					onChange: (e) => {
						const raw = normalizePhoneDigits(e.currentTarget.value, activeDial, activeCode, preserveLeadingZero);
						if (value === void 0) setUncontrolledDigits(raw);
						const masked = applyMask(raw, resolvedMask);
						const nextFmt = !raw ? "" : activeDial && !resolvedMask.startsWith("+") && !preserveLeadingZero ? `+${activeDial} ${masked}` : masked;
						const nextClean = !raw ? "" : !activeDial || preserveLeadingZero ? raw : usePrefix ? `${activeDial}${raw}` : activeCode === "ID" && !raw.startsWith("0") ? `0${raw}` : raw;
						onValueChange?.(nextFmt, nextClean);
					},
					className: cn("w-full flex-1 min-w-0 h-full bg-transparent border-0 px-3 focus:outline-none focus:ring-0 tabular-nums", sc.inputFont, hasError ? "text-destructive placeholder:text-destructive/50" : "text-foreground placeholder:text-muted-foreground")
				})]
			}),
			/* @__PURE__ */ jsx(FieldMessage, {
				id: inputId,
				error: resolvedError,
				info
			})
		]
	});
});
//#endregion
export { InputPhone };
