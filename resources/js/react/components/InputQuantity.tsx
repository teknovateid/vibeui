import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';
import { INPUT_SIZE_CONFIG, getInputVariantClasses, type InputSize, type InputVariant } from './Input';

export type InputQuantityLayout = 'split' | 'grouped' | 'stacked' | 'gap' | 'subtle';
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
    placeholder?: string;
    layout?: InputQuantityLayout;
    variant?: InputQuantityVariant;
    size?: InputSize;
    allowZero?: boolean;
    longPress?: boolean;
    required?: boolean;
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
    placeholder,
    layout = 'split',
    variant = 'default',
    size = 'md',
    allowZero = true,
    longPress = true,
    required = false,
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
    const currentRef = React.useRef(current);
    currentRef.current = current;

    const holdTimeoutRef = React.useRef<number | null>(null);
    const holdIntervalRef = React.useRef<number | null>(null);
    const pointerHandledRef = React.useRef(false);

    const stepPrecision = React.useMemo(() => {
        const s = String(step);
        return s.includes('.') ? s.split('.')[1].length : 0;
    }, [step]);

    const clampValue = React.useCallback(
        (next: number) => {
            const factor = Math.pow(10, stepPrecision);
            let clamped = Math.round(next * factor) / factor;
            clamped = Math.max(resolvedMin, clamped);
            if (max !== undefined) clamped = Math.min(max, clamped);
            return clamped;
        },
        [max, resolvedMin, stepPrecision],
    );

    const commit = React.useCallback(
        (next: number) => {
            const clamped = clampValue(next);
            currentRef.current = clamped;
            if (value === undefined) setUncontrolled(clamped);
            onValueChange?.(clamped);
        },
        [clampValue, onValueChange, value],
    );

    const stopHold = React.useCallback(() => {
        if (holdTimeoutRef.current !== null) {
            window.clearTimeout(holdTimeoutRef.current);
            holdTimeoutRef.current = null;
        }
        if (holdIntervalRef.current !== null) {
            window.clearInterval(holdIntervalRef.current);
            holdIntervalRef.current = null;
        }
    }, []);

    React.useEffect(() => stopHold, [stopHold]);

    const startHold = (delta: number) => {
        if (disabled || readOnly) return;
        pointerHandledRef.current = true;
        commit(currentRef.current + delta);
        stopHold();
        if (!longPress) return;
        holdTimeoutRef.current = window.setTimeout(() => {
            holdIntervalRef.current = window.setInterval(() => {
                commit(currentRef.current + delta);
            }, 90);
        }, 320);
    };

    const handleStepClick = (delta: number) => {
        if (disabled || readOnly) return;
        if (pointerHandledRef.current) {
            pointerHandledRef.current = false;
            return;
        }
        commit(currentRef.current + delta);
    };

    const stepHandlers = (delta: number) => ({
        onPointerDown: (e: React.PointerEvent<HTMLButtonElement>) => {
            if (e.button !== 0 && e.pointerType === 'mouse') return;
            startHold(delta);
        },
        onPointerUp: stopHold,
        onPointerLeave: stopHold,
        onPointerCancel: stopHold,
        onClick: () => handleStepClick(delta),
    });

    const atMin = current <= resolvedMin;
    const atMax = max !== undefined && current >= max;

    const isPill = Boolean(className?.includes('rounded-full'));
    const radiusClass = isPill ? 'rounded-full' : sc.radius;
    const btnWidthClass =
        size === 'xs'
            ? 'w-7'
            : size === 'sm'
              ? 'w-8'
              : size === 'lg'
                ? 'w-10'
                : size === 'xl'
                  ? 'w-11'
                  : 'w-9';

    const btnClass =
        layout === 'subtle'
            ? cn('inline-flex items-center justify-center h-full text-muted-foreground hover:text-foreground hover:bg-muted/50 transition-colors cursor-pointer disabled:opacity-40 disabled:pointer-events-none select-none', btnWidthClass, isPill ? 'rounded-full' : 'rounded-md')
            : layout === 'gap'
              ? cn(
                    'inline-flex items-center justify-center h-full border border-input bg-card text-foreground hover:bg-muted transition-colors cursor-pointer disabled:opacity-40 disabled:pointer-events-none select-none',
                    btnWidthClass,
                    radiusClass,
                )
              : layout === 'split'
                ? cn('inline-flex items-center justify-center h-full bg-muted/50 hover:bg-muted text-foreground transition-colors cursor-pointer disabled:opacity-40 disabled:pointer-events-none select-none', btnWidthClass)
                : cn('inline-flex items-center justify-center h-full text-muted-foreground hover:text-foreground hover:bg-muted/70 transition-colors cursor-pointer disabled:opacity-40 disabled:pointer-events-none select-none', btnWidthClass);

    const MinusIcon = (
        <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
            <path strokeLinecap="round" d="M5 12h14" />
        </svg>
    );
    const PlusIcon = (
        <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
            <path strokeLinecap="round" d="M12 5v14M5 12h14" />
        </svg>
    );
    const ChevronUpIcon = (
        <svg className="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.25" aria-hidden="true">
            <path strokeLinecap="round" strokeLinejoin="round" d="m18 15-6-6-6 6" />
        </svg>
    );
    const ChevronDownIcon = (
        <svg className="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.25" aria-hidden="true">
            <path strokeLinecap="round" strokeLinejoin="round" d="m6 9 6 6 6-6" />
        </svg>
    );

    return (
        <div className={cn('vibe-input-quantity w-full', wrapperClassName)}>
            <FieldLabel
                htmlFor={inputId}
                label={label}
                required={required}
                description={description}
                descriptionId={description ? `${inputId}-description` : undefined}
            />

            <div
                className={cn(
                    'vibe-input-control inline-flex items-center transition-colors duration-150',
                    sc.heightText,
                    layout === 'gap'
                        ? 'gap-1.5 bg-transparent border-0 shadow-none'
                        : layout === 'subtle'
                          ? cn('overflow-hidden bg-muted/40 border border-transparent', radiusClass)
                          : cn('overflow-hidden', radiusClass, getInputVariantClasses(variant, hasError)),
                    disabled && 'opacity-50 pointer-events-none',
                    className,
                )}
            >
                {layout === 'split' || layout === 'gap' || layout === 'subtle' ? (
                    <button
                        type="button"
                        aria-label="Decrease quantity"
                        disabled={disabled || readOnly || atMin}
                        {...stepHandlers(-step)}
                        className={cn(btnClass, layout === 'split' && 'border-r border-border')}
                    >
                        {MinusIcon}
                    </button>
                ) : null}

                <div
                    className={cn(
                        'inline-flex items-center gap-1 px-3 h-full',
                        layout === 'gap' && cn(radiusClass, getInputVariantClasses(variant, hasError)),
                    )}
                >
                    <input
                        id={inputId}
                        name={name}
                        type="number"
                        min={resolvedMin}
                        max={max}
                        step={step}
                        value={current}
                        placeholder={placeholder}
                        required={required}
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
                            {...stepHandlers(-step)}
                            className={cn(btnClass, 'border-r border-border/70')}
                        >
                            {MinusIcon}
                        </button>
                        <button
                            type="button"
                            aria-label="Increase quantity"
                            disabled={disabled || readOnly || atMax}
                            {...stepHandlers(step)}
                            className={btnClass}
                        >
                            {PlusIcon}
                        </button>
                    </div>
                ) : layout === 'stacked' ? (
                    <div className="flex flex-col h-full border-l border-border/70 w-7">
                        <button
                            type="button"
                            aria-label="Increase quantity"
                            disabled={disabled || readOnly || atMax}
                            {...stepHandlers(step)}
                            className="flex-1 flex items-center justify-center hover:bg-muted cursor-pointer disabled:opacity-40 disabled:pointer-events-none border-b border-border/70"
                        >
                            {ChevronUpIcon}
                        </button>
                        <button
                            type="button"
                            aria-label="Decrease quantity"
                            disabled={disabled || readOnly || atMin}
                            {...stepHandlers(-step)}
                            className="flex-1 flex items-center justify-center hover:bg-muted cursor-pointer disabled:opacity-40 disabled:pointer-events-none"
                        >
                            {ChevronDownIcon}
                        </button>
                    </div>
                ) : (
                    <button
                        type="button"
                        aria-label="Increase quantity"
                        disabled={disabled || readOnly || atMax}
                        {...stepHandlers(step)}
                        className={cn(btnClass, layout === 'split' && 'border-l border-border/70')}
                    >
                        {PlusIcon}
                    </button>
                )}
            </div>

            <FieldMessage id={inputId} error={resolvedError} info={info} />
        </div>
    );
}
