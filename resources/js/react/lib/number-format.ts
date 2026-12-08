export interface NumericFormatOptions {
    thousandSeparator?: string;
    decimalSeparator?: string;
    precision?: number;
    allowNegative?: boolean;
}

/**
 * Parses a localized numeric input string into a normalized raw string ("-1234.56") and float.
 */
export function parseNumericString(
    input: string | number | null | undefined,
    { thousandSeparator = '.', decimalSeparator = ',', allowNegative = false }: NumericFormatOptions = {},
): { raw: string; numeric: number | null } {
    if (input === null || input === undefined || input === '') {
        return { raw: '', numeric: null };
    }

    if (typeof input === 'number') {
        if (!Number.isFinite(input)) return { raw: '', numeric: null };
        const clamped = !allowNegative && input < 0 ? Math.abs(input) : input;
        return { raw: String(clamped), numeric: clamped };
    }

    let str = String(input).trim();
    const isNegative = allowNegative && str.startsWith('-');

    if (thousandSeparator) {
        str = str.split(thousandSeparator).join('');
    }
    if (decimalSeparator && decimalSeparator !== '.') {
        str = str.replace(decimalSeparator, '.');
    }

    str = str.replace(/[^0-9.]/g, '');
    const firstDot = str.indexOf('.');
    if (firstDot !== -1) {
        str = str.slice(0, firstDot + 1) + str.slice(firstDot + 1).replace(/\./g, '');
    }

    if (str === '' || str === '.') {
        return { raw: isNegative ? '-' : '', numeric: null };
    }

    const signed = isNegative ? `-${str}` : str;
    const parsed = Number.parseFloat(signed);

    return {
        raw: signed,
        numeric: Number.isFinite(parsed) ? parsed : null,
    };
}

/**
 * Formats a normalized raw numeric string or number with localized thousand/decimal separators.
 */
export function formatNumericDisplay(
    input: string | number | null | undefined,
    {
        thousandSeparator = '.',
        decimalSeparator = ',',
        precision = 0,
        allowNegative = false,
        padDecimals = false,
    }: NumericFormatOptions & { padDecimals?: boolean } = {},
): string {
    const { raw, numeric } = parseNumericString(
        typeof input === 'number' ? String(input) : input,
        { thousandSeparator: '', decimalSeparator: '.', allowNegative },
    );

    if (raw === '' || raw === '-') {
        return raw;
    }

    const negative = raw.startsWith('-');
    const unsigned = negative ? raw.slice(1) : raw;
    const [intRaw = '0', decRaw] = unsigned.split('.');

    const intNormalized = intRaw.replace(/^0+(?=\d)/, '') || '0';
    const intGrouped = thousandSeparator
        ? intNormalized.replace(/\B(?=(\d{3})+(?!\d))/g, thousandSeparator)
        : intNormalized;

    let decPart = '';
    if (precision > 0) {
        if (padDecimals && numeric !== null) {
            const fixed = Math.abs(numeric).toFixed(precision);
            const [, fixedDec = ''] = fixed.split('.');
            decPart = `${decimalSeparator}${fixedDec}`;
        } else if (decRaw !== undefined) {
            decPart = `${decimalSeparator}${decRaw.slice(0, precision)}`;
        }
    }

    return `${negative ? '-' : ''}${intGrouped}${decPart}`;
}
