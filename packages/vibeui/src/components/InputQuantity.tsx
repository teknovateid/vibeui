import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';
import { INPUT_SIZE_CONFIG, getInputVariantClasses, type InputSize, type InputVariant } from './Input';

export type InputQuantityLayout = 'split' | 'grouped' | 'stacked';
export type InputQuantityVariant = Extract<InputVariant, 'default' | 'primary' | 'outline' | 'filled' | 'ghost'>;

export interface InputQuantityProps {
    id?: string;
    name?: string;
    label?: React.ReactNode;
    description?: React.ReactNode;
    info?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    value?: number;
    defaultValue?: number;
    onValueChange?: (value: number) => void;
    min?: number;
    max?: number;
    step?: number;
    unit?: string;
    layout?: InputQuantityLayout;
    variant?: InputQuantityVariant;
    size?: InputSize;
    allowZero?: boolean;
    disabled?: boolean;
    readOnly?: boolean;
    wrapperClassName?: string;
    className?: string;
}

export function InputQuantity({
    id,
    name,
    label,
    description,
    info,
    error,
    errorName,
    value,
    defaultValue = 1,
    onValueChange,
    min = 0,
    max,
    step = 1,
    unit,
    layout = 'split',
    variant = 'default',
    size = 'md',
    allowZero = true,
    disabled = false,
    readOnly = false,
    wrapperClassName,
    className,
}: InputQuantityProps) {
    const reactId = React.useId();
    const inputId = id ?? name ?? `vibe-quantity-${reactId}`;
    const formError = useFieldError(errorName ?? name ?? '');
    const resolvedError = error !== undefined ? error : formError;
    const hasError = Boolean(resolvedError);
    const sc = INPUT_SIZE_CONFIG[size] ?? INPUT_SIZE_CONFIG.md;
    const describedBy = buildDescribedBy(inputId, { error: resolvedError, description, info });
    const resolvedMin = allowZero ? min : Math.max(1, min);

    const [uncontrolled, setUncontrolled] = React.useState(() =>
        Math.max(resolvedMin, max !== undefined ? Math.min(max, defaultValue) : defaultValue),
    );
    const current = value !== undefined ? value : uncontrolled;
    const holdRef = React.useRef<number | null>(null);

    const commit = React.useCallback(
        (next: number) => {
            let clamped = Math.max(resolvedMin, next);
            if (max !== undefined) clamped = Math.min(max, clamped);
            if (value === undefined) setUncontrolled(clamped);
            onValueChange?.(clamped);
        },
        [max, onValueChange, resolvedMin, value],
    );

    const stopHold = React.useCallback(() => {
        if (holdRef.current !== null) {
            window.clearInterval(holdRef.current);
            holdRef.current = null;
        }
    }, []);

    React.useEffect(() => stopHold, [stopHold]);

    const startHold = (delta: number) => {
        if (disabled || readOnly) return;
        let val = current + delta;
        commit(val);
        stopHold();
        holdRef.current = window.setInterval(() => {
            val += delta;
            commit(val);
        }, 120);
    };

    const atMin = current <= resolvedMin;
    const atMax = max !== undefined && current >= max;

    const btnClass =
        'inline-flex items-center justify-center px-2.5 h-full text-muted-foreground hover:text-foreground hover:bg-muted/70 transition-colors cursor-pointer disabled:opacity-40 disabled:pointer-events-none select-none';

    return (
        <div className={cn('vibe-input-quantity w-full', wrapperClassName)}>
            <FieldLabel
                htmlFor={inputId}
                label={label}
                description={description}
                descriptionId={description ? `${inputId}-description` : undefined}
            />

            <div
                className={cn(
                    'vibe-input-control inline-flex items-center overflow-hidden transition-colors duration-150',
                    sc.heightText,
                    sc.radius,
                    getInputVariantClasses(variant, hasError),
                    disabled && 'opacity-50 pointer-events-none',
                    className,
                )}
            >
                {layout === 'split' ? (
                    <button
                        type="button"
                        aria-label="Decrease quantity"
                        disabled={disabled || readOnly || atMin}
                        onPointerDown={() => startHold(-step)}
                        onPointerUp={stopHold}
                        onPointerLeave={stopHold}
                        onPointerCancel={stopHold}
                        className={cn(btnClass, 'border-r border-border/70')}
                    >
                        −
                    </button>
                ) : null}

                <div className="inline-flex items-center gap-1 px-3 h-full">
                    <input
                        id={inputId}
                        name={name}
                        type="number"
                        min={resolvedMin}
                        max={max}
                        step={step}
                        value={current}
                        disabled={disabled}
                        readOnly={readOnly}
                        aria-invalid={hasError ? 'true' : 'false'}
                        aria-describedby={describedBy}
                        onChange={(e) => {
                            const parsed = Number.parseFloat(e.currentTarget.value);
                            if (Number.isFinite(parsed)) commit(parsed);
                        }}
                        className={cn(
                            'w-12 bg-transparent border-0 text-center font-medium tabular-nums focus:outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none',
                            sc.inputFont,
                        )}
                    />
                    {unit ? <span className={cn('text-muted-foreground select-none', sc.affixText)}>{unit}</span> : null}
                </div>

                {layout === 'grouped' ? (
                    <div className="inline-flex h-full border-l border-border/70">
                        <button
                            type="button"
                            aria-label="Decrease quantity"
                            disabled={disabled || readOnly || atMin}
                            onClick={() => commit(current - step)}
                            className={cn(btnClass, 'border-r border-border/70')}
                        >
                            −
                        </button>
                        <button
                            type="button"
                            aria-label="Increase quantity"
                            disabled={disabled || readOnly || atMax}
                            onClick={() => commit(current + step)}
                            className={btnClass}
                        >
                            +
                        </button>
                    </div>
                ) : layout === 'stacked' ? (
                    <div className="flex flex-col h-full border-l border-border/70 w-7">
                        <button
                            type="button"
                            aria-label="Increase quantity"
                            disabled={disabled || readOnly || atMax}
                            onClick={() => commit(current + step)}
                            className="flex-1 flex items-center justify-center text-[10px] leading-none hover:bg-muted cursor-pointer disabled:opacity-40 border-b border-border/70"
                        >
                            ▲
                        </button>
                        <button
                            type="button"
                            aria-label="Decrease quantity"
                            disabled={disabled || readOnly || atMin}
                            onClick={() => commit(current - step)}
                            className="flex-1 flex items-center justify-center text-[10px] leading-none hover:bg-muted cursor-pointer disabled:opacity-40"
                        >
                            ▼
                        </button>
                    </div>
                ) : (
                    <button
                        type="button"
                        aria-label="Increase quantity"
                        disabled={disabled || readOnly || atMax}
                        onPointerDown={() => startHold(step)}
                        onPointerUp={stopHold}
                        onPointerLeave={stopHold}
                        onPointerCancel={stopHold}
                        className={cn(btnClass, 'border-l border-border/70')}
                    >
                        +
                    </button>
                )}
            </div>

            <FieldMessage id={inputId} error={resolvedError} info={info} />
        </div>
    );
}
