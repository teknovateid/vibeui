//#region src/lib/number-format.ts
/**
* Parses a localized user-typed numeric input string into a normalized raw string ("-1234.56") and float.
*/
function parseNumericString(input, { thousandSeparator = ".", decimalSeparator = ",", allowNegative = false } = {}) {
	if (input === null || input === void 0 || input === "") return {
		raw: "",
		numeric: null
	};
	if (typeof input === "number") {
		if (!Number.isFinite(input)) return {
			raw: "",
			numeric: null
		};
		const clamped = !allowNegative && input < 0 ? Math.abs(input) : input;
		return {
			raw: String(clamped),
			numeric: clamped
		};
	}
	let str = String(input).trim();
	const isNegative = allowNegative && str.startsWith("-");
	if (thousandSeparator) str = str.split(thousandSeparator).join("");
	if (decimalSeparator && decimalSeparator !== ".") str = str.replace(decimalSeparator, ".");
	str = str.replace(/[^0-9.]/g, "");
	const firstDot = str.indexOf(".");
	if (firstDot !== -1) str = str.slice(0, firstDot + 1) + str.slice(firstDot + 1).replace(/\./g, "");
	if (str === "" || str === ".") return {
		raw: isNegative ? "-" : "",
		numeric: null
	};
	const signed = isNegative ? `-${str}` : str;
	const parsed = Number.parseFloat(signed);
	return {
		raw: signed,
		numeric: Number.isFinite(parsed) ? parsed : null
	};
}
/**
* Parses an initial or programmatic value (`value` / `defaultValue` prop) safely without
* corrupting canonical dot-decimal strings (e.g. `"1234.56"`) under IDR `thousandSeparator = '.'`.
*/
function parseInitialNumeric(input, opts = {}) {
	if (input === null || input === void 0 || input === "") return {
		raw: "",
		numeric: null
	};
	if (typeof input === "number") return parseNumericString(input, opts);
	const trimmed = String(input).trim();
	const decSep = opts.decimalSeparator ?? ",";
	if ((opts.thousandSeparator ?? ".") === "." && decSep !== "." && !trimmed.includes(decSep) && /^-?\d+\.\d+$/.test(trimmed) && !/^-?\d{1,3}(\.\d{3})+$/.test(trimmed)) return parseNumericString(trimmed, {
		...opts,
		thousandSeparator: "",
		decimalSeparator: "."
	});
	return parseNumericString(trimmed, opts);
}
/**
* Formats a normalized raw numeric string or number with localized thousand/decimal separators.
*/
function formatNumericDisplay(input, { thousandSeparator = ".", decimalSeparator = ",", precision = 0, allowNegative = false, padDecimals = false } = {}) {
	const { raw, numeric } = parseNumericString(typeof input === "number" ? String(input) : input, {
		thousandSeparator: "",
		decimalSeparator: ".",
		allowNegative
	});
	if (raw === "" || raw === "-") return raw;
	const negative = raw.startsWith("-");
	const [intRaw = "0", decRaw] = (negative ? raw.slice(1) : raw).split(".");
	const intNormalized = intRaw.replace(/^0+(?=\d)/, "") || "0";
	const intGrouped = thousandSeparator ? intNormalized.replace(/\B(?=(\d{3})+(?!\d))/g, thousandSeparator) : intNormalized;
	let decPart = "";
	if (precision > 0) {
		if (padDecimals && numeric !== null) {
			const [, fixedDec = ""] = Math.abs(numeric).toFixed(precision).split(".");
			decPart = `${decimalSeparator}${fixedDec}`;
		} else if (decRaw !== void 0) decPart = `${decimalSeparator}${decRaw.slice(0, precision)}`;
	}
	return `${negative ? "-" : ""}${intGrouped}${decPart}`;
}
//#endregion
export { formatNumericDisplay, parseInitialNumeric, parseNumericString };
