import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';
import type { ControlSize, ControlVariant } from './Checkbox';

export interface RangeMark {
    value: number;
    label: string;
}

export interface RangeProps {
    id?: string;
    name?: string;
    label?: React.ReactNode;
    description?: React.ReactNode;
    info?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    min?: number;
    max?: number;
    step?: number;
    value?: number | [number, number];
    defaultValue?: number | [number, number];
    onValueChange?: (value: number | [number, number]) => void;
    size?: ControlSize;
    variant?: ControlVariant;
    showValue?: boolean;
    valuePrefix?: string;
    valueSuffix?: string;
    minLabel?: React.ReactNode;
    maxLabel?: React.ReactNode;
    marks?: boolean | Array<string | number | RangeMark> | Record<string | number, string>;
    checkpoints?: Array<number | RangeMark>;
    strict?: boolean;
    required?: boolean;
    disabled?: boolean;
    readOnly?: boolean;
    wrapperClassName?: string;
    className?: string;
}

const RANGE_SIZES: Record<ControlSize, { track: string; thumb: string; text: string }> = {
    xs: { track: '3px', thumb: '12px', text: 'text-xs' },
    sm: { track: '4px', thumb: '14px', text: 'text-xs' },
    md: { track: '6px', thumb: '16px', text: 'text-sm' },
    lg: { track: '8px', thumb: '20px', text: 'text-sm' },
    xl: { track: '10px', thumb: '24px', text: 'text-base' },
};

const RANGE_COLORS: Record<ControlVariant, string> = {
    primary: 'var(--primary)',
    secondary: 'var(--secondary-foreground)',
    success: 'var(--success)',
    warning: 'var(--warning)',
    danger: 'var(--destructive)',
    destructive: 'var(--destructive)',
    info: 'var(--info)',
};

function snapToNearest(val: number, points: number[]): number {
    let best = points[0];
    let bestDiff = Math.abs(val - best);
    for (let i = 1; i < points.length; i++) {
        const diff = Math.abs(val - points[i]);
        if (diff < bestDiff) {
            best = points[i];
            bestDiff = diff;
        }
    }
    return best;
}

export const Range = React.forwardRef<HTMLInputElement, RangeProps>(function Range(
    {
        id,
        name,
        label,
        description,
        info,
        error,
        errorName,
        min = 0,
        max = 100,
        step = 1,
        value,
        defaultValue = 50,
        onValueChange,
        size = 'md',
        variant = 'primary',
        showValue = true,
        valuePrefix = '',
        valueSuffix = '',
        minLabel,
        maxLabel,
        marks = false,
        checkpoints,
        strict,
        required = false,
        disabled = false,
        readOnly = false,
        wrapperClassName,
        className,
    },
    ref,
) {
    const reactId = React.useId();
    const inputId = id ?? name ?? `vibe-range-${reactId}`;
    const formError = useFieldError(errorName ?? name ?? '');
    const resolvedError = error !== undefined ? error : formError;
    const hasError = Boolean(resolvedError);
    const sc = RANGE_SIZES[size] ?? RANGE_SIZES.md;
    const colorToken = hasError ? 'var(--destructive)' : RANGE_COLORS[variant] ?? RANGE_COLORS.primary;
    const describedBy = buildDescribedBy(inputId, { error: resolvedError, description, info });
    const isStrict = strict !== undefined ? strict : Boolean(checkpoints && checkpoints.length > 0);

    const [uncontrolled, setUncontrolled] = React.useState(defaultValue);
    const current = value !== undefined ? value : uncontrolled;
    const isDual = Array.isArray(current);

    const span = Math.max(1e-6, max - min);
    const low = isDual ? Math.min(current[0], current[1]) : current;
    const high = isDual ? Math.max(current[0], current[1]) : current;
    const pctLow = Math.max(0, Math.min(100, ((low - min) / span) * 100));
    const pctHigh = Math.max(0, Math.min(100, ((high - min) / span) * 100));

    const formatBadge = React.useCallback(
        (n: number) => `${valuePrefix}${n}${valueSuffix}`,
        [valuePrefix, valueSuffix],
    );

    const resolvedMarks: Array<{ label: string; numericVal: number; percent: number }> = React.useMemo(() => {
        const pctFor = (n: number) => Math.max(0, Math.min(100, ((n - min) / span) * 100));

        if (checkpoints && checkpoints.length > 0) {
            return checkpoints.map((cp) =>
                typeof cp === 'number'
                    ? { label: formatBadge(cp), numericVal: cp, percent: pctFor(cp) }
                    : { label: cp.label, numericVal: cp.value, percent: pctFor(cp.value) },
            );
        }

        if (Array.isArray(marks)) {
            return marks.map((m, idx) => {
                if (typeof m === 'object' && m !== null) {
                    return { label: m.label, numericVal: m.value, percent: pctFor(m.value) };
                }
                const parsed = typeof m === 'number' ? m : Number.parseFloat(String(m));
                const numericVal = Number.isFinite(parsed)
                    ? parsed
                    : min + (marks.length > 1 ? (idx / (marks.length - 1)) * (max - min) : 0);
                const labelText =
                    typeof m === 'number' && valueSuffix && !String(m).includes(valueSuffix)
                        ? formatBadge(m)
                        : String(m);
                return { label: labelText, numericVal, percent: pctFor(numericVal) };
            });
        }

        if (marks && typeof marks === 'object') {
            return Object.entries(marks)
                .map(([k, lbl]) => {
                    const num = Number.parseFloat(k);
                    return Number.isFinite(num)
                        ? { label: String(lbl), numericVal: num, percent: pctFor(num) }
                        : null;
                })
                .filter((x): x is { label: string; numericVal: number; percent: number } => x !== null)
                .sort((a, b) => a.numericVal - b.numericVal);
        }

        if (marks === true) {
            const safeStep = step > 0 ? step : 1;
            const totalSteps = Math.floor((max - min) / safeStep) + 1;
            if (totalSteps > 1 && totalSteps <= 25) {
                const pts: Array<{ label: string; numericVal: number; percent: number }> = [];
                for (let v = min; v <= max + safeStep * 1e-6; v += safeStep) {
                    const rounded = Number(v.toFixed(6));
                    if (rounded > max) break;
                    pts.push({ label: formatBadge(rounded), numericVal: rounded, percent: pctFor(rounded) });
                }
                return pts;
            }
            const mid = Number(((min + max) / 2).toFixed(2));
            return [
                { label: formatBadge(min), numericVal: min, percent: 0 },
                { label: formatBadge(mid), numericVal: mid, percent: 50 },
                { label: formatBadge(max), numericVal: max, percent: 100 },
            ];
        }

        return [];
    }, [checkpoints, formatBadge, marks, max, min, span, step, valueSuffix]);

    const numericCheckpoints = React.useMemo(() => {
        if (!isStrict) return null;
        if (resolvedMarks.length > 0) return resolvedMarks.map((m) => m.numericVal);
        if (step > 0) {
            const pts: number[] = [];
            for (let v = min; v <= max + step * 1e-6; v += step) {
                const rounded = Number(v.toFixed(6));
                if (rounded <= max) pts.push(rounded);
            }
            if (pts[pts.length - 1] !== max) pts.push(max);
            return pts;
        }
        return null;
    }, [isStrict, max, min, resolvedMarks, step]);

    const applyStrict = (raw: number): number => {
        if (!isStrict || !numericCheckpoints || numericCheckpoints.length === 0) return raw;
        return snapToNearest(raw, numericCheckpoints);
    };

    const commit = (next: number | [number, number]) => {
        if (value === undefined) setUncontrolled(next);
        onValueChange?.(next);
    };

    const matchedStrictLabel = React.useMemo(() => {
        if (isDual || !isStrict || resolvedMarks.length === 0) return null;
        const found = resolvedMarks.find((m) => Math.abs(m.numericVal - high) < 1e-6);
        return found ? found.label : null;
    }, [high, isDual, isStrict, resolvedMarks]);

    const trackColor = hasError ? 'color-mix(in srgb, var(--destructive) 20%, transparent)' : 'var(--input)';
    const trackBackground = isDual
        ? `linear-gradient(to right, ${trackColor} ${pctLow}%, ${colorToken} ${pctLow}%, ${colorToken} ${pctHigh}%, ${trackColor} ${pctHigh}%)`
        : `linear-gradient(to right, ${colorToken} ${pctHigh}%, ${trackColor} ${pctHigh}%)`;

    const handleReadOnlyKeyDown = (e: React.KeyboardEvent<HTMLInputElement>) => {
        if (!readOnly) return;
        if (['ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End', 'PageUp', 'PageDown'].includes(e.key)) {
            e.preventDefault();
        }
    };

    return (
        <div className={cn('vibe-range w-full space-y-1.5', wrapperClassName)}>
            {(label || showValue) ? (
                <div className={cn('flex items-center select-none gap-2', label ? 'justify-between' : 'justify-end')}>
                    {label ? (
                        <label htmlFor={inputId} className="block text-xs font-semibold text-foreground">
                            {label}
                            {required ? <span className="text-destructive font-bold ml-0.5" aria-hidden="true">*</span> : null}
                        </label>
                    ) : null}
                    {showValue ? (
                        <span
                            className={cn(
                                'vibe-range-value rounded-md border px-2 py-0.5 text-xs font-mono font-medium tabular-nums shadow-2xs shrink-0',
                                hasError
                                    ? 'bg-destructive/10 text-destructive border-destructive/30'
                                    : 'bg-muted text-foreground border-border',
                            )}
                        >
                            {isDual
                                ? `${formatBadge(low)} – ${formatBadge(high)}`
                                : (matchedStrictLabel ?? formatBadge(high))}
                        </span>
                    ) : null}
                </div>
            ) : null}

            {description ? (
                <p id={`${inputId}-description`} className="text-xs text-muted-foreground">
                    {description}
                </p>
            ) : null}

            {isDual && name ? (
                <>
                    <input type="hidden" name={`${name}[]`} value={low} />
                    <input type="hidden" name={`${name}[]`} value={high} />
                </>
            ) : null}

            <div
                className={cn(
                    'relative flex items-center py-2',
                    disabled && 'opacity-50 pointer-events-none cursor-not-allowed',
                    readOnly && 'cursor-default',
                    className,
                )}
                style={
                    {
                        '--range-track-height': sc.track,
                        '--range-thumb-size': sc.thumb,
                        '--range-active-color': colorToken,
                        '--range-track-color': hasError
                            ? 'color-mix(in srgb, var(--destructive) 20%, transparent)'
                            : 'var(--input)',
                    } as React.CSSProperties
                }
            >
                <div
                    aria-hidden="true"
                    className="pointer-events-none absolute inset-x-0 rounded-full"
                    style={{ height: sc.track, background: trackBackground }}
                />

                {resolvedMarks.length > 0 ? (
                    <div
                        aria-hidden="true"
                        className="pointer-events-none absolute inset-x-0 top-1/2 -translate-y-1/2 z-0"
                        style={{ paddingInline: `calc(${sc.thumb} / 2)` }}
                    >
                        <div className="relative h-0 w-full">
                            {resolvedMarks.map((m, i) => {
                                if (m.percent <= 0 || m.percent >= 100) return null;
                                const isActive = isDual
                                    ? m.numericVal >= low && m.numericVal <= high
                                    : high >= m.numericVal;
                                return (
                                    <span
                                        key={`dot-${m.label}-${i}`}
                                        className={cn(
                                            'absolute top-1/2 -translate-y-1/2 -translate-x-1/2 size-1.5 rounded-full transition-colors duration-150',
                                            isActive ? 'bg-background shadow-2xs' : 'bg-muted-foreground/40',
                                        )}
                                        style={{ left: `${m.percent}%` }}
                                    />
                                );
                            })}
                        </div>
                    </div>
                ) : null}

                {isDual ? (
                    <>
                        <input
                            ref={ref}
                            id={inputId}
                            type="range"
                            min={min}
                            max={max}
                            step={isStrict && numericCheckpoints ? 'any' : step}
                            value={low}
                            disabled={disabled}
                            required={required}
                            aria-label={typeof label === 'string' ? `${label} minimum` : 'Minimum value'}
                            aria-valuetext={formatBadge(low)}
                            aria-invalid={hasError ? 'true' : 'false'}
                            aria-describedby={describedBy}
                            onKeyDown={handleReadOnlyKeyDown}
                            onChange={(e) => {
                                if (readOnly) return;
                                const snapped = applyStrict(Number(e.currentTarget.value));
                                const nextLow = Math.min(snapped, high);
                                commit([nextLow, high]);
                            }}
                            className="vibe-range-slider pointer-events-auto relative z-10 w-full bg-transparent [&::-webkit-slider-runnable-track]:bg-transparent [&::-moz-range-track]:bg-transparent [&::-moz-range-progress]:bg-transparent"
                        />
                        <input
                            type="range"
                            min={min}
                            max={max}
                            step={isStrict && numericCheckpoints ? 'any' : step}
                            value={high}
                            disabled={disabled}
                            aria-label={typeof label === 'string' ? `${label} maximum` : 'Maximum value'}
                            aria-valuetext={formatBadge(high)}
                            aria-invalid={hasError ? 'true' : 'false'}
                            aria-describedby={describedBy}
                            onKeyDown={handleReadOnlyKeyDown}
                            onChange={(e) => {
                                if (readOnly) return;
                                const snapped = applyStrict(Number(e.currentTarget.value));
                                const nextHigh = Math.max(snapped, low);
                                commit([low, nextHigh]);
                            }}
                            className="vibe-range-slider pointer-events-none [&::-webkit-slider-thumb]:pointer-events-auto [&::-moz-range-thumb]:pointer-events-auto absolute inset-x-0 z-20 w-full bg-transparent [&::-webkit-slider-runnable-track]:bg-transparent [&::-moz-range-track]:bg-transparent [&::-moz-range-progress]:bg-transparent"
                        />
                    </>
                ) : (
                    <input
                        ref={ref}
                        id={inputId}
                        name={name}
                        type="range"
                        min={min}
                        max={max}
                        step={isStrict && numericCheckpoints ? 'any' : step}
                        value={high}
                        disabled={disabled}
                        required={required}
                        aria-valuetext={matchedStrictLabel ?? formatBadge(high)}
                        aria-invalid={hasError ? 'true' : 'false'}
                        aria-describedby={describedBy}
                        onKeyDown={handleReadOnlyKeyDown}
                        onChange={(e) => {
                            if (!readOnly) commit(applyStrict(Number(e.currentTarget.value)));
                        }}
                        className={cn(
                            'vibe-range-slider relative z-10 w-full bg-transparent [&::-webkit-slider-runnable-track]:bg-transparent [&::-moz-range-track]:bg-transparent [&::-moz-range-progress]:bg-transparent',
                            readOnly ? 'pointer-events-none cursor-default' : 'cursor-pointer',
                        )}
                    />
                )}
            </div>

            {resolvedMarks.length > 0 ? (
                <div
                    className="relative w-full h-5 select-none"
                    style={{ paddingInline: `calc(${sc.thumb} / 2)` }}
                >
                    <div className="relative h-full w-full text-[11px] font-medium text-muted-foreground tabular-nums">
                        {resolvedMarks.map((m, i) => {
                            const isSelected = isDual
                                ? Math.abs(m.numericVal - low) < 1e-6 || Math.abs(m.numericVal - high) < 1e-6
                                : Math.abs(m.numericVal - high) < 1e-6;
                            const posStyle: React.CSSProperties =
                                m.percent <= 0
                                    ? { left: 0 }
                                    : m.percent >= 100
                                      ? { right: 0 }
                                      : { left: `${m.percent}%` };
                            return (
                                <button
                                    key={`${m.label}-${i}`}
                                    type="button"
                                    disabled={disabled || readOnly}
                                    onClick={() => {
                                        if (disabled || readOnly) return;
                                        if (isDual) {
                                            const dLow = Math.abs(m.numericVal - low);
                                            const dHigh = Math.abs(m.numericVal - high);
                                            commit(dLow <= dHigh ? [m.numericVal, high] : [low, m.numericVal]);
                                        } else {
                                            commit(m.numericVal);
                                        }
                                    }}
                                    style={posStyle}
                                    className={cn(
                                        'absolute top-0 rounded-xs hover:text-foreground transition-colors cursor-pointer disabled:pointer-events-none disabled:opacity-40 whitespace-nowrap focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:text-primary focus-visible:font-semibold',
                                        m.percent > 0 && m.percent < 100 && '-translate-x-1/2',
                                        isSelected && 'text-foreground font-semibold',
                                    )}
                                >
                                    {m.label}
                                </button>
                            );
                        })}
                    </div>
                </div>
            ) : (minLabel !== undefined || maxLabel !== undefined) ? (
                <div className="flex items-center justify-between text-[11px] text-muted-foreground font-medium tabular-nums">
                    <span>{minLabel}</span>
                    <span>{maxLabel}</span>
                </div>
            ) : null}

            <FieldMessage id={inputId} error={resolvedError} info={info} />
        </div>
    );
});
