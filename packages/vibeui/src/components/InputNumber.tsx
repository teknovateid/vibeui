import * as React from 'react';
import { Input, type InputProps } from './Input';
import { formatNumericDisplay, parseNumericString } from '../lib/number-format';

export interface InputNumberProps
    extends Omit<InputProps, 'type' | 'value' | 'defaultValue' | 'onChange' | 'inputMode'> {
    thousandSeparator?: string;
    decimalSeparator?: string;
    precision?: number;
    allowNegative?: boolean;
    min?: number;
    max?: number;
    step?: number;
    clamp?: boolean;
    stepper?: boolean;
    keyboard?: boolean;
    value?: number | string | null;
    defaultValue?: number | string | null;
    onValueChange?: (value: number | null) => void;
}

export function InputNumber({
    name,
    thousandSeparator = '.',
    decimalSeparator = ',',
    precision = 0,
    allowNegative = false,
    min,
    max,
    step = 1,
    clamp = false,
    stepper = false,
    keyboard = true,
    value,
    defaultValue = '',
    onValueChange,
    placeholder = '0',
    suffix,
    disabled,
    readOnly,
    ...props
}: InputNumberProps) {
    const formatOpts = React.useMemo(
        () => ({ thousandSeparator, decimalSeparator, precision, allowNegative }),
        [allowNegative, decimalSeparator, precision, thousandSeparator],
    );

    const [uncontrolledDisplay, setUncontrolledDisplay] = React.useState(() =>
        formatNumericDisplay(defaultValue, formatOpts),
    );
    const [internalNumeric, setInternalNumeric] = React.useState<number | null>(
        () => parseNumericString(defaultValue, formatOpts).numeric,
    );

    const clampNumber = React.useCallback(
        (num: number): number => {
            let next = num;
            if (min !== undefined && next < min) next = min;
            if (max !== undefined && next > max) next = max;
            return Number(next.toFixed(precision));
        },
        [max, min, precision],
    );

    const displayValue =
        value !== undefined ? formatNumericDisplay(value, formatOpts) : uncontrolledDisplay;

    const currentNumeric =
        value !== undefined ? parseNumericString(value, formatOpts).numeric : internalNumeric;

    const applyNumeric = (next: number | null) => {
        const resolved = next !== null ? clampNumber(next) : null;
        const formatted = resolved !== null ? formatNumericDisplay(resolved, formatOpts) : '';
        if (value === undefined) {
            setUncontrolledDisplay(formatted);
            setInternalNumeric(resolved);
        }
        onValueChange?.(resolved);
    };

    const stepBy = (delta: number) => {
        if (disabled || readOnly) return;
        const base = currentNumeric ?? min ?? 0;
        applyNumeric(base + delta);
    };

    const stepperButtons = stepper ? (
        <span className="inline-flex items-center gap-0.5">
            <button
                type="button"
                aria-label="Decrease value"
                disabled={disabled || readOnly}
                onClick={() => stepBy(-step)}
                className="inline-flex size-6 items-center justify-center rounded-sm text-muted-foreground hover:bg-muted hover:text-foreground cursor-pointer"
            >
                −
            </button>
            <button
                type="button"
                aria-label="Increase value"
                disabled={disabled || readOnly}
                onClick={() => stepBy(step)}
                className="inline-flex size-6 items-center justify-center rounded-sm text-muted-foreground hover:bg-muted hover:text-foreground cursor-pointer"
            >
                +
            </button>
        </span>
    ) : undefined;

    return (
        <>
            {name ? <input type="hidden" name={name} value={currentNumeric ?? ''} /> : null}
            <Input
                {...props}
                disabled={disabled}
                readOnly={readOnly}
                type="text"
                inputMode={precision > 0 ? 'decimal' : 'numeric'}
                placeholder={placeholder}
                suffix={suffix ?? stepperButtons}
                value={displayValue}
                onChange={(e) => {
                    const parsed = parseNumericString(e.currentTarget.value, formatOpts);
                    const formatted = formatNumericDisplay(parsed.raw, formatOpts);
                    if (value === undefined) {
                        setUncontrolledDisplay(formatted);
                        setInternalNumeric(parsed.numeric);
                    }
                    onValueChange?.(parsed.numeric);
                }}
                onKeyDown={(e) => {
                    if (!keyboard) return;
                    if (e.key === 'ArrowUp') {
                        e.preventDefault();
                        stepBy(step);
                    } else if (e.key === 'ArrowDown') {
                        e.preventDefault();
                        stepBy(-step);
                    }
                }}
                onBlur={() => {
                    if (clamp && currentNumeric !== null) {
                        applyNumeric(currentNumeric);
                    }
                }}
            />
        </>
    );
}
