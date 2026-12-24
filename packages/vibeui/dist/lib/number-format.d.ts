export interface NumericFormatOptions {
    thousandSeparator?: string;
    decimalSeparator?: string;
    precision?: number;
    allowNegative?: boolean;
}
/**
 * Parses a localized user-typed numeric input string into a normalized raw string ("-1234.56") and float.
 */
export declare function parseNumericString(input: string | number | null | undefined, { thousandSeparator, decimalSeparator, allowNegative }?: NumericFormatOptions): {
    raw: string;
    numeric: number | null;
};
/**
 * Parses an initial or programmatic value (`value` / `defaultValue` prop) safely without
 * corrupting canonical dot-decimal strings (e.g. `"1234.56"`) under IDR `thousandSeparator = '.'`.
 */
export declare function parseInitialNumeric(input: string | number | null | undefined, opts?: NumericFormatOptions): {
    raw: string;
    numeric: number | null;
};
/**
 * Formats a normalized raw numeric string or number with localized thousand/decimal separators.
 */
export declare function formatNumericDisplay(input: string | number | null | undefined, { thousandSeparator, decimalSeparator, precision, allowNegative, padDecimals, }?: NumericFormatOptions & {
    padDecimals?: boolean;
}): string;
