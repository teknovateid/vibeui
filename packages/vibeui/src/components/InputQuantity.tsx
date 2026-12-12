import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';
import {
    INPUT_SIZE_CONFIG,
    getFieldAnimationClass,
    getInputVariantClasses,
    type InputAnimation,
    type InputSize,
    type InputVariant,
} from './Input';

export type InputQuantityLayout = 'split' | 'grouped' | 'stacked' | 'gap' | 'separated' | 'subtle' | 'minimal';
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
    animation?: InputAnimation;
    allowZero?: boolean;
    longPress?: boolean;
    required?: boolean;
    disabled?: boolean;
    readOnly?: boolean;
    wrapperClassName?: string;
    className?: string;
}

export const InputQuantity = React.forwardRef<HTMLInputElement, InputQuantityProps>(function InputQuantity(
    {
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
        animation = false,
        allowZero = true,
        longPress = true,
        required = false,
        disabled = false,
        readOnly = false,
        wrapperClassName,
        className,
    },
    ref,
) {
    const reactId = React.useId();
    const inputId = id ?? name ?? `vibe-quantity-${reactId}`;
    const formError = useFieldError(errorName ?? name ?? '');
    const resolvedError = error !== undefined ? error : formError;
    const hasError = Boolean(resolvedError);
    const sc = INPUT_SIZE_CONFIG[size] ?? INPUT_SIZE_CONFIG.md;
    const describedBy = buildDescribedBy(inputId, { error: resolvedError, description, info });
    const resolvedMin = allowZero ? min : Math.max(1, min);
    const resolvedLayout =
        layout === 'separated' ? 'gap' : layout === 'minimal' ? 'subtle' : layout;

    const [uncontrolled, setUncontrolled] = React.useState(() =>
        Math.max(resolvedMin, max !== undefined ? Math.min(max, defaultValue) : defaultValue),
    );
    const current = value !== undefined ? value : uncontrolled;
    const [draft, setDraft] = React.useState(() => String(current));
    const currentRef = React.useRef(current);
    currentRef.current = current;

    React.useEffect(() => {
        setDraft(String(current));
    }, [current]);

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
            setDraft(String(clamped));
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

    const focusBtnClass = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring';

    const btnClass =
        resolvedLayout === 'subtle'
            ? cn(
                  'inline-flex items-center justify-center h-full bg-background hover:bg-card text-foreground shadow-2xs transition-all duration-150 cursor-pointer disabled:opacity-30 disabled:pointer-events-none select-none',
                  focusBtnClass,
                  btnWidthClass,
                  radiusClass,
              )
            : resolvedLayout === 'gap'
              ? cn(
                    'inline-flex items-center justify-center h-full border bg-card text-foreground hover:bg-muted shadow-2xs transition-colors cursor-pointer disabled:opacity-30 disabled:pointer-events-none select-none',
                    hasError ? 'border-destructive/70' : 'border-input',
                    focusBtnClass,
                    btnWidthClass,
                    radiusClass,
                )
              : resolvedLayout === 'split'
                ? cn(
                      'inline-flex items-center justify-center h-full bg-muted/50 hover:bg-muted text-foreground transition-colors cursor-pointer disabled:opacity-40 disabled:pointer-events-none select-none',
                      focusBtnClass,
                      btnWidthClass,
                  )
                : cn(
                      'inline-flex items-center justify-center h-full text-muted-foreground hover:text-foreground hover:bg-muted/70 transition-colors cursor-pointer disabled:opacity-30 disabled:pointer-events-none select-none',
                      focusBtnClass,
                      btnWidthClass,
                  );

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

    const animClass = getFieldAnimationClass(animation, hasError);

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
                    resolvedLayout === 'subtle' ? 'p-1' : sc.heightText,
                    resolvedLayout === 'gap'
                        ? 'gap-2 bg-transparent border-0 shadow-none'
                        : resolvedLayout === 'subtle'
                          ? cn(
                                'gap-2 bg-muted/50 border',
                                isPill ? 'rounded-full' : 'rounded-xl',
                                hasError ? 'border-destructive' : 'border-border/40',
                            )
                          : cn('overflow-hidden', radiusClass, getInputVariantClasses(variant, hasError)),
                    disabled && 'opacity-60 pointer-events-none bg-muted/40 cursor-not-allowed select-none',
                    !disabled && readOnly && 'bg-muted/20 cursor-default',
                    animClass,
                    className,
                )}
            >
                {resolvedLayout === 'split' || resolvedLayout === 'gap' || resolvedLayout === 'subtle' || resolvedLayout === 'grouped' ? (
                    <button
                        type="button"
                        tabIndex={-1}
                        aria-label="Decrease quantity"
                        disabled={disabled || readOnly || atMin}
                        {...stepHandlers(-step)}
                        className={cn(
                            btnClass,
                            resolvedLayout === 'subtle' && sc.heightText,
                            (resolvedLayout === 'split' || resolvedLayout === 'grouped') &&
                                (hasError ? 'border-r border-destructive' : 'border-r border-border'),
                        )}
                    >
                        {MinusIcon}
                    </button>
                ) : null}

                <div
                    className={cn(
                        'inline-flex items-center gap-1 px-3 h-full',
                        resolvedLayout === 'gap' && cn(radiusClass, getInputVariantClasses(variant, hasError)),
                        resolvedLayout === 'subtle' && sc.heightText,
                    )}
                >
                    <input
                        ref={ref}
                        id={inputId}
                        name={name}
                        type="text"
                        inputMode={stepPrecision > 0 ? 'decimal' : 'numeric'}
                        pattern={stepPrecision === 0 ? '[0-9]*' : undefined}
                        value={draft}
                        placeholder={placeholder}
                        required={required}
                        disabled={disabled}
                        readOnly={readOnly}
                        aria-invalid={hasError ? 'true' : 'false'}
                        aria-describedby={describedBy}
                        onChange={(e) => {
                            const raw = e.currentTarget.value;
                            setDraft(raw);
                            if (raw === '' || raw === '-' || raw.endsWith('.')) return;
                            const parsed = Number.parseFloat(raw);
                            if (Number.isFinite(parsed)) {
                                if (value === undefined) setUncontrolled(parsed);
                                currentRef.current = parsed;
                                onValueChange?.(parsed);
                            }
                        }}
                        onBlur={(e) => {
                            const parsed = Number.parseFloat(e.currentTarget.value);
                            if (!Number.isFinite(parsed) || e.currentTarget.value.trim() === '') {
                                commit(resolvedMin);
                            } else {
                                commit(parsed);
                            }
                        }}
                        onKeyDown={(e) => {
                            if (disabled || readOnly) return;
                            if (e.key === 'ArrowUp') {
                                e.preventDefault();
                                commit(currentRef.current + step);
                            } else if (e.key === 'ArrowDown') {
                                e.preventDefault();
                                commit(currentRef.current - step);
                            }
                        }}
                        className={cn(
                            'w-12 bg-transparent border-0 text-center font-semibold tabular-nums focus:outline-none select-all disabled:cursor-not-allowed',
                            sc.inputFont,
                        )}
                    />
                    {unit ? <span className={cn('text-muted-foreground select-none', sc.affixText)}>{unit}</span> : null}
                </div>

                {resolvedLayout === 'stacked' ? (
                    <div
                        className={cn(
                            'flex flex-col h-full border-l w-7',
                            hasError ? 'border-destructive divide-destructive' : 'border-border/70 divide-border/70',
                            'divide-y',
                        )}
                    >
                        <button
                            type="button"
                            tabIndex={-1}
                            aria-label="Increase quantity"
                            disabled={disabled || readOnly || atMax}
                            {...stepHandlers(step)}
                            className={cn(
                                'flex-1 flex items-center justify-center text-muted-foreground hover:text-foreground hover:bg-muted cursor-pointer disabled:opacity-30 disabled:pointer-events-none',
                                focusBtnClass,
                            )}
                        >
                            {ChevronUpIcon}
                        </button>
                        <button
                            type="button"
                            tabIndex={-1}
                            aria-label="Decrease quantity"
                            disabled={disabled || readOnly || atMin}
                            {...stepHandlers(-step)}
                            className={cn(
                                'flex-1 flex items-center justify-center text-muted-foreground hover:text-foreground hover:bg-muted cursor-pointer disabled:opacity-30 disabled:pointer-events-none',
                                focusBtnClass,
                            )}
                        >
                            {ChevronDownIcon}
                        </button>
                    </div>
                ) : (
                    <button
                        type="button"
                        tabIndex={-1}
                        aria-label="Increase quantity"
                        disabled={disabled || readOnly || atMax}
                        {...stepHandlers(step)}
                        className={cn(
                            btnClass,
                            resolvedLayout === 'subtle' && sc.heightText,
                            (resolvedLayout === 'split' || resolvedLayout === 'grouped') &&
                                (hasError ? 'border-l border-destructive' : 'border-l border-border'),
                        )}
                    >
                        {PlusIcon}
                    </button>
                )}
            </div>

            <FieldMessage id={inputId} error={resolvedError} info={info} />
        </div>
    );
});
