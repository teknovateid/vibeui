import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';
import type { ControlSize, ControlVariant } from './Checkbox';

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
    marks?: boolean | Array<string | number>;
    checkpoints?: number[];
    strict?: boolean;
    disabled?: boolean;
    readOnly?: boolean;
    wrapperClassName?: string;
    className?: string;
}

const RANGE_SIZES: Record<ControlSize, { track: string; thumb: string; text: string }> = {
    xs: { track: '4px', thumb: '12px', text: 'text-xs' },
    sm: { track: '5px', thumb: '14px', text: 'text-xs' },
    md: { track: '6px', thumb: '16px', text: 'text-sm' },
    lg: { track: '8px', thumb: '18px', text: 'text-sm' },
    xl: { track: '10px', thumb: '22px', text: 'text-base' },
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

export function Range({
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
    strict = false,
    disabled = false,
    readOnly = false,
    wrapperClassName,
    className,
}: RangeProps) {
    const reactId = React.useId();
    const inputId = id ?? name ?? `vibe-range-${reactId}`;
    const formError = useFieldError(errorName ?? name ?? '');
    const resolvedError = error !== undefined ? error : formError;
    const hasError = Boolean(resolvedError);
    const sc = RANGE_SIZES[size] ?? RANGE_SIZES.md;
    const colorToken = hasError ? 'var(--destructive)' : RANGE_COLORS[variant] ?? RANGE_COLORS.primary;
    const describedBy = buildDescribedBy(inputId, { error: resolvedError, description, info });

    const [uncontrolled, setUncontrolled] = React.useState(defaultValue);
    const current = value !== undefined ? value : uncontrolled;
    const isDual = Array.isArray(current);

    const span = Math.max(1, max - min);
    const low = isDual ? Math.min(current[0], current[1]) : current;
    const high = isDual ? Math.max(current[0], current[1]) : current;
    const pctLow = ((low - min) / span) * 100;
    const pctHigh = ((high - min) / span) * 100;

    const numericCheckpoints = React.useMemo(() => {
        if (checkpoints && checkpoints.length > 0) return checkpoints;
        if (Array.isArray(marks)) {
            const parsed = marks
                .map((m) => (typeof m === 'number' ? m : Number.parseFloat(String(m))))
                .filter((n) => Number.isFinite(n));
            if (parsed.length === marks.length && parsed.length > 0) return parsed;
        }
        if (strict && step > 0) {
            const pts: number[] = [];
            for (let v = min; v <= max; v += step) pts.push(Number(v.toFixed(6)));
            if (pts[pts.length - 1] !== max) pts.push(max);
            return pts;
        }
        return null;
    }, [checkpoints, marks, max, min, step, strict]);

    const applyStrict = (raw: number): number => {
        if (!strict || !numericCheckpoints || numericCheckpoints.length === 0) return raw;
        return snapToNearest(raw, numericCheckpoints);
    };

    const commit = (next: number | [number, number]) => {
        if (value === undefined) setUncontrolled(next);
        onValueChange?.(next);
    };

    const formatBadge = (n: number) => `${valuePrefix}${n}${valueSuffix}`;

    const trackBackground = isDual
        ? `linear-gradient(to right, var(--muted) ${pctLow}%, ${colorToken} ${pctLow}%, ${colorToken} ${pctHigh}%, var(--muted) ${pctHigh}%)`
        : `linear-gradient(to right, ${colorToken} ${pctHigh}%, var(--muted) ${pctHigh}%)`;

    const checkpointLabels: Array<{ label: string; numericVal: number | null }> = React.useMemo(() => {
        if (checkpoints && checkpoints.length > 0) {
            return checkpoints.map((n) => ({ label: formatBadge(n), numericVal: n }));
        }
        if (Array.isArray(marks)) {
            return marks.map((m, idx) => {
                const n = typeof m === 'number' ? m : Number.parseFloat(String(m));
                return {
                    label: String(m),
                    numericVal: Number.isFinite(n)
                        ? n
                        : min + (marks.length > 1 ? (idx / (marks.length - 1)) * (max - min) : 0),
                };
            });
        }
        if (marks === true) {
            const mid = Math.round((min + max) / 2);
            return [
                { label: formatBadge(min), numericVal: min },
                { label: formatBadge(mid), numericVal: mid },
                { label: formatBadge(max), numericVal: max },
            ];
        }
        return [];
    }, [checkpoints, marks, max, min, valuePrefix, valueSuffix]);

    return (
        <div className={cn('vibe-range w-full space-y-1.5', wrapperClassName)}>
            <div className="flex items-center justify-between gap-2">
                <FieldLabel
                    htmlFor={inputId}
                    label={label}
                    description={description}
                    descriptionId={description ? `${inputId}-description` : undefined}
                />
                {showValue ? (
                    <span className={cn('vibe-range-value rounded-md bg-muted/70 px-2 py-0.5 font-mono font-semibold tabular-nums text-foreground', sc.text)}>
                        {isDual ? `${formatBadge(low)} – ${formatBadge(high)}` : formatBadge(high)}
                    </span>
                ) : null}
            </div>

            {isDual && name ? (
                <>
                    <input type="hidden" name={`${name}[]`} value={low} />
                    <input type="hidden" name={`${name}[]`} value={high} />
                </>
            ) : null}

            <div
                className={cn('relative flex items-center py-2', disabled && 'opacity-50 pointer-events-none', className)}
                style={
                    {
                        '--range-track-height': sc.track,
                        '--range-thumb-size': sc.thumb,
                        '--range-active-color': colorToken,
                    } as React.CSSProperties
                }
            >
                <div
                    aria-hidden="true"
                    className="pointer-events-none absolute inset-x-0 rounded-full"
                    style={{ height: sc.track, background: trackBackground }}
                />

                {isDual ? (
                    <>
                        <input
                            id={inputId}
                            type="range"
                            min={min}
                            max={max}
                            step={strict && numericCheckpoints ? 'any' : step}
                            value={low}
                            disabled={disabled}
                            aria-label={typeof label === 'string' ? `${label} minimum` : 'Minimum value'}
                            aria-valuetext={formatBadge(low)}
                            aria-describedby={describedBy}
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
                            step={strict && numericCheckpoints ? 'any' : step}
                            value={high}
                            disabled={disabled}
                            aria-label={typeof label === 'string' ? `${label} maximum` : 'Maximum value'}
                            aria-valuetext={formatBadge(high)}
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
                        id={inputId}
                        name={name}
                        type="range"
                        min={min}
                        max={max}
                        step={strict && numericCheckpoints ? 'any' : step}
                        value={high}
                        disabled={disabled}
                        aria-valuetext={formatBadge(high)}
                        aria-invalid={hasError ? 'true' : 'false'}
                        aria-describedby={describedBy}
                        onChange={(e) => {
                            if (!readOnly) commit(applyStrict(Number(e.currentTarget.value)));
                        }}
                        className="vibe-range-slider relative z-10 w-full bg-transparent [&::-webkit-slider-runnable-track]:bg-transparent [&::-moz-range-track]:bg-transparent [&::-moz-range-progress]:bg-transparent"
                    />
                )}
            </div>

            {checkpointLabels.length > 0 ? (
                <div className="flex items-center justify-between text-[11px] text-muted-foreground tabular-nums">
                    {checkpointLabels.map((m, i) => (
                        <button
                            key={`${m.label}-${i}`}
                            type="button"
                            disabled={disabled || readOnly || m.numericVal === null}
                            onClick={() => {
                                if (disabled || readOnly || m.numericVal === null) return;
                                if (isDual) {
                                    const dLow = Math.abs(m.numericVal - low);
                                    const dHigh = Math.abs(m.numericVal - high);
                                    commit(dLow <= dHigh ? [m.numericVal, high] : [low, m.numericVal]);
                                } else {
                                    commit(m.numericVal);
                                }
                            }}
                            className="hover:text-foreground transition-colors cursor-pointer disabled:pointer-events-none"
                        >
                            {m.label}
                        </button>
                    ))}
                </div>
            ) : (minLabel !== undefined || maxLabel !== undefined) ? (
                <div className="flex items-center justify-between text-[11px] text-muted-foreground tabular-nums">
                    <span>{minLabel}</span>
                    <span>{maxLabel}</span>
                </div>
            ) : null}

            <FieldMessage id={inputId} error={resolvedError} info={info} />
        </div>
    );
}
