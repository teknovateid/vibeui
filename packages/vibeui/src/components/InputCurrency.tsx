import * as React from 'react';
import { cn } from '../lib/cn';
import { Input, type InputProps } from './Input';
import { formatNumericDisplay, parseInitialNumeric, parseNumericString } from '../lib/number-format';

export interface InputCurrencyProps
    extends Omit<InputProps, 'type' | 'value' | 'defaultValue' | 'onChange' | 'inputMode'> {
    thousandSeparator?: string;
    decimalSeparator?: string;
    precision?: number;
    allowNegative?: boolean;
    integer?: boolean;
    stripDecimals?: boolean;
    round?: boolean;
    raw?: boolean;
    keepFormat?: boolean;
    value?: string | number | null;
    defaultValue?: string | number | null;
    onValueChange?: (raw: string, numeric: number | null) => void;
}

export const InputCurrency = React.forwardRef<HTMLInputElement, InputCurrencyProps>(function InputCurrency(
    {
        name,
        prefix = 'Rp',
        suffix,
        thousandSeparator = '.',
        decimalSeparator = ',',
        precision = 0,
        allowNegative = false,
        integer = false,
        stripDecimals = false,
        round = false,
        raw = true,
        keepFormat = false,
        value,
        defaultValue = '',
        onValueChange,
        placeholder = '0',
        wrapperClassName,
        className,
        onBlur: userOnBlur,
        ...props
    },
    ref,
) {
    const resolvedPrecision = integer || stripDecimals ? 0 : precision;
    const isRawSubmit = raw && !keepFormat;

    const formatOpts = React.useMemo(
        () => ({
            thousandSeparator,
            decimalSeparator,
            precision: resolvedPrecision,
            allowNegative,
        }),
        [allowNegative, decimalSeparator, resolvedPrecision, thousandSeparator],
    );

    const normalizeValue = React.useCallback(
        (rawInput: string, numericVal: number | null) => {
            if (resolvedPrecision === 0 && numericVal !== null) {
                const whole = round ? Math.round(numericVal) : Math.trunc(numericVal);
                return { raw: String(whole), numeric: whole };
            }
            return { raw: rawInput, numeric: numericVal };
        },
        [resolvedPrecision, round],
    );

    const initialParsed = React.useMemo(() => {
        const parsed = parseInitialNumeric(defaultValue, formatOpts);
        return normalizeValue(parsed.raw, parsed.numeric);
    }, [defaultValue, formatOpts, normalizeValue]);

    const [uncontrolledDisplay, setUncontrolledDisplay] = React.useState(() =>
        formatNumericDisplay(initialParsed.raw, formatOpts),
    );
    const [rawValue, setRawValue] = React.useState(() => initialParsed.raw);

    const controlledParsed = React.useMemo(() => {
        if (value === undefined) return null;
        const parsed = parseInitialNumeric(value, formatOpts);
        return normalizeValue(parsed.raw, parsed.numeric);
    }, [formatOpts, normalizeValue, value]);

    const displayValue =
        controlledParsed !== null
            ? formatNumericDisplay(controlledParsed.raw, formatOpts)
            : uncontrolledDisplay;

    const currentRaw = controlledParsed !== null ? controlledParsed.raw : rawValue;
    const submittedValue = isRawSubmit ? currentRaw : displayValue;

    return (
        <>
            {name ? <input type="hidden" name={name} value={submittedValue} /> : null}
            <Input
                {...props}
                ref={ref}
                errorName={props.errorName ?? name}
                type="text"
                inputMode={resolvedPrecision > 0 ? 'decimal' : 'numeric'}
                prefix={prefix}
                suffix={suffix}
                placeholder={placeholder}
                value={displayValue}
                wrapperClassName={cn('vibe-input-currency', wrapperClassName)}
                className={cn('tabular-nums', className)}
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
                onBlur={(e) => {
                    if (resolvedPrecision > 0 && value === undefined && rawValue !== '') {
                        setUncontrolledDisplay(formatNumericDisplay(rawValue, { ...formatOpts, padDecimals: true }));
                    }
                    userOnBlur?.(e);
                }}
            />
        </>
    );
});
