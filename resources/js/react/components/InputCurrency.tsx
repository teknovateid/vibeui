import * as React from 'react';
import { Input, type InputProps } from './Input';
import { formatNumericDisplay, parseNumericString } from '../lib/number-format';

export interface InputCurrencyProps
    extends Omit<InputProps, 'type' | 'value' | 'defaultValue' | 'onChange' | 'inputMode'> {
    thousandSeparator?: string;
    decimalSeparator?: string;
    precision?: number;
    allowNegative?: boolean;
    value?: string | number | null;
    defaultValue?: string | number | null;
    onValueChange?: (raw: string, numeric: number | null) => void;
}

export function InputCurrency({
    name,
    prefix = 'Rp',
    thousandSeparator = '.',
    decimalSeparator = ',',
    precision = 0,
    allowNegative = false,
    value,
    defaultValue = '',
    onValueChange,
    placeholder = '0',
    ...props
}: InputCurrencyProps) {
    const formatOpts = React.useMemo(
        () => ({ thousandSeparator, decimalSeparator, precision, allowNegative }),
        [allowNegative, decimalSeparator, precision, thousandSeparator],
    );

    const [uncontrolledDisplay, setUncontrolledDisplay] = React.useState(() =>
        formatNumericDisplay(defaultValue, formatOpts),
    );
    const [rawValue, setRawValue] = React.useState(() => parseNumericString(defaultValue, formatOpts).raw);

    const displayValue =
        value !== undefined ? formatNumericDisplay(value, formatOpts) : uncontrolledDisplay;

    const currentRaw =
        value !== undefined ? parseNumericString(value, formatOpts).raw : rawValue;

    return (
        <>
            {name ? <input type="hidden" name={name} value={currentRaw} /> : null}
            <Input
                {...props}
                type="text"
                inputMode={precision > 0 ? 'decimal' : 'numeric'}
                prefix={prefix}
                placeholder={placeholder}
                value={displayValue}
                onChange={(e) => {
                    const parsed = parseNumericString(e.currentTarget.value, formatOpts);
                    const formatted = formatNumericDisplay(parsed.raw, {
                        ...formatOpts,
                        padDecimals: false,
                    });
                    if (value === undefined) {
                        setUncontrolledDisplay(formatted);
                        setRawValue(parsed.raw);
                    }
                    onValueChange?.(parsed.raw, parsed.numeric);
                }}
                onBlur={() => {
                    if (precision > 0 && value === undefined && rawValue !== '') {
                        setUncontrolledDisplay(formatNumericDisplay(rawValue, { ...formatOpts, padDecimals: true }));
                    }
                }}
            />
        </>
    );
}
