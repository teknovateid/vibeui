import * as React from 'react';
import { Input, type InputProps } from './Input';
import { formatNumericDisplay, parseInitialNumeric, parseNumericString } from '../lib/number-format';

export interface InputNumberProps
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
    integer = false,
    stripDecimals = false,
    round = false,
    raw = true,
    keepFormat = false,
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
    prefix,
    suffix,
    disabled,
    readOnly,
    ...props
}: InputNumberProps) {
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

    const clampNumber = React.useCallback(
        (num: number): number => {
            let next = num;
            if (min !== undefined && next < min) next = min;
            if (max !== undefined && next > max) next = max;
            if (resolvedPrecision === 0) {
                return round ? Math.round(next) : Math.trunc(next);
            }
            return Number(next.toFixed(resolvedPrecision));
        },
        [max, min, resolvedPrecision, round],
    );

    const initialParsed = React.useMemo(
        () => parseInitialNumeric(defaultValue, formatOpts),
        [defaultValue, formatOpts],
    );

    const [uncontrolledDisplay, setUncontrolledDisplay] = React.useState(() =>
        formatNumericDisplay(initialParsed.raw, formatOpts),
    );
    const [internalNumeric, setInternalNumeric] = React.useState<number | null>(
        () => initialParsed.numeric,
    );

    const controlledParsed = React.useMemo(
        () => (value !== undefined ? parseInitialNumeric(value, formatOpts) : null),
        [formatOpts, value],
    );

    const displayValue =
        controlledParsed !== null
            ? formatNumericDisplay(controlledParsed.raw, formatOpts)
            : uncontrolledDisplay;

    const currentNumeric = controlledParsed !== null ? controlledParsed.numeric : internalNumeric;
    const submittedValue = isRawSubmit ? (currentNumeric ?? '') : displayValue;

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
        <span className="inline-flex items-center gap-0.5 ml-1">
            <button
                type="button"
                aria-label="Decrease value"
                disabled={disabled || readOnly || (min !== undefined && currentNumeric !== null && currentNumeric <= min)}
                onClick={() => stepBy(-step)}
                className="inline-flex size-6 items-center justify-center rounded-sm text-muted-foreground hover:bg-muted hover:text-foreground disabled:opacity-40 cursor-pointer"
            >
                <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                </svg>
            </button>
            <button
                type="button"
                aria-label="Increase value"
                disabled={disabled || readOnly || (max !== undefined && currentNumeric !== null && currentNumeric >= max)}
                onClick={() => stepBy(step)}
                className="inline-flex size-6 items-center justify-center rounded-sm text-muted-foreground hover:bg-muted hover:text-foreground disabled:opacity-40 cursor-pointer"
            >
                <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="M12 5v14" />
                </svg>
            </button>
        </span>
    ) : null;

    const combinedSuffix =
        suffix && stepperButtons ? (
            <span className="inline-flex items-center gap-1">
                <span>{suffix}</span>
                {stepperButtons}
            </span>
        ) : (
            suffix ?? stepperButtons ?? undefined
        );

    return (
        <>
            {name ? <input type="hidden" name={name} value={submittedValue} /> : null}
            <Input
                {...props}
                errorName={props.errorName ?? name}
                disabled={disabled}
                readOnly={readOnly}
                type="text"
                inputMode={resolvedPrecision > 0 ? 'decimal' : 'numeric'}
                placeholder={placeholder}
                prefix={prefix}
                suffix={combinedSuffix}
                value={displayValue}
                onChange={(e) => {
                    const parsed = parseNumericString(e.currentTarget.value, formatOpts);
                    const formatted = formatNumericDisplay(parsed.raw, {
                        ...formatOpts,
                        padDecimals: false,
                    });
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
                    } else if (resolvedPrecision > 0 && value === undefined && currentNumeric !== null) {
                        setUncontrolledDisplay(formatNumericDisplay(currentNumeric, { ...formatOpts, padDecimals: true }));
                    }
                }}
            />
        </>
    );
}
