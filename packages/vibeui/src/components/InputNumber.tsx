import * as React from 'react';
import { cn } from '../lib/cn';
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

export const InputNumber = React.forwardRef<HTMLInputElement, InputNumberProps>(function InputNumber(
    {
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
        wrapperClassName,
        className,
        onKeyDown: userOnKeyDown,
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
        <div className="flex flex-col border-l border-border/60 pl-1 ml-2 self-stretch justify-center my-0.5 shrink-0 select-none">
            <button
                type="button"
                tabIndex={-1}
                aria-label="Increase value"
                disabled={disabled || readOnly || (max !== undefined && currentNumeric !== null && currentNumeric >= max)}
                onClick={(e) => {
                    e.stopPropagation();
                    stepBy(step);
                }}
                className="px-1.5 leading-none text-muted-foreground hover:text-foreground hover:bg-muted/60 rounded-xs transition-colors flex items-center justify-center flex-1 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-30 disabled:pointer-events-none"
            >
                <svg className="size-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                    <path d="m18 15-6-6-6 6" />
                </svg>
            </button>
            <button
                type="button"
                tabIndex={-1}
                aria-label="Decrease value"
                disabled={disabled || readOnly || (min !== undefined && currentNumeric !== null && currentNumeric <= min)}
                onClick={(e) => {
                    e.stopPropagation();
                    stepBy(-step);
                }}
                className="px-1.5 leading-none text-muted-foreground hover:text-foreground hover:bg-muted/60 rounded-xs transition-colors flex items-center justify-center flex-1 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-30 disabled:pointer-events-none"
            >
                <svg className="size-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                    <path d="m6 9 6 6 6-6" />
                </svg>
            </button>
        </div>
    ) : null;

    const combinedSuffix =
        suffix && stepperButtons ? (
            <span className="inline-flex items-center">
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
                ref={ref}
                errorName={props.errorName ?? name}
                disabled={disabled}
                readOnly={readOnly}
                type="text"
                inputMode={resolvedPrecision > 0 ? 'decimal' : 'numeric'}
                placeholder={placeholder}
                prefix={prefix}
                suffix={combinedSuffix}
                value={displayValue}
                wrapperClassName={cn('vibe-input-number', wrapperClassName)}
                className={cn('tabular-nums', className)}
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
                    userOnKeyDown?.(e);
                    if (e.defaultPrevented || !keyboard) return;
                    if (e.key === 'ArrowUp') {
                        e.preventDefault();
                        stepBy(step);
                    } else if (e.key === 'ArrowDown') {
                        e.preventDefault();
                        stepBy(-step);
                    }
                }}
                onBlur={(e) => {
                    if (clamp && currentNumeric !== null) {
                        applyNumeric(currentNumeric);
                    } else if (resolvedPrecision > 0 && value === undefined && currentNumeric !== null) {
                        setUncontrolledDisplay(formatNumericDisplay(currentNumeric, { ...formatOpts, padDecimals: true }));
                    }
                    userOnBlur?.(e);
                }}
            />
        </>
    );
});
