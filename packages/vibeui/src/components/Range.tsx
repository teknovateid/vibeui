import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import type { ControlSize, ControlVariant } from './Checkbox';

export interface RangeProps {
    id?: string;
    name?: string;
    label?: React.ReactNode;
    description?: React.ReactNode;
    info?: React.ReactNode;
    error?: string | boolean | null;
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
    marks?: boolean | string[];
    strict?: boolean;
    disabled?: boolean;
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

export function Range({
    id,
    name,
    label,
    description,
    info,
    error,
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
    marks = false,
    disabled = false,
    wrapperClassName,
    className,
}: RangeProps) {
    const reactId = React.useId();
    const inputId = id ?? name ?? `vibe-range-${reactId}`;
    const hasError = Boolean(error);
    const sc = RANGE_SIZES[size] ?? RANGE_SIZES.md;
    const colorToken = hasError ? 'var(--destructive)' : RANGE_COLORS[variant] ?? RANGE_COLORS.primary;
    const describedBy = buildDescribedBy(inputId, { error, description, info });

    const [uncontrolled, setUncontrolled] = React.useState(defaultValue);
    const current = value !== undefined ? value : uncontrolled;
    const isDual = Array.isArray(current);

    const span = Math.max(1, max - min);
    const low = isDual ? Math.min(current[0], current[1]) : current;
    const high = isDual ? Math.max(current[0], current[1]) : current;
    const pctLow = ((low - min) / span) * 100;
    const pctHigh = ((high - min) / span) * 100;

    const commit = (next: number | [number, number]) => {
        if (value === undefined) setUncontrolled(next);
        onValueChange?.(next);
    };

    const formatBadge = (n: number) => `${valuePrefix}${n}${valueSuffix}`;

    const trackBackground = isDual
        ? `linear-gradient(to right, var(--muted) ${pctLow}%, ${colorToken} ${pctLow}%, ${colorToken} ${pctHigh}%, var(--muted) ${pctHigh}%)`
        : `linear-gradient(to right, ${colorToken} ${pctHigh}%, var(--muted) ${pctHigh}%)`;

    const checkpointLabels = Array.isArray(marks)
        ? marks
        : marks === true
          ? [String(min), String(Math.round((min + max) / 2)), String(max)]
          : [];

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
                    <span className={cn('font-mono font-semibold tabular-nums text-foreground', sc.text)}>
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
                            step={step}
                            value={low}
                            disabled={disabled}
                            aria-label={typeof label === 'string' ? `${label} minimum` : 'Minimum value'}
                            aria-valuetext={formatBadge(low)}
                            aria-describedby={describedBy}
                            onChange={(e) => {
                                const nextLow = Math.min(Number(e.currentTarget.value), high);
                                commit([nextLow, high]);
                            }}
                            className="vibe-range-slider pointer-events-auto relative z-10 w-full bg-transparent [&::-webkit-slider-runnable-track]:bg-transparent [&::-moz-range-track]:bg-transparent [&::-moz-range-progress]:bg-transparent"
                        />
                        <input
                            type="range"
                            min={min}
                            max={max}
                            step={step}
                            value={high}
                            disabled={disabled}
                            aria-label={typeof label === 'string' ? `${label} maximum` : 'Maximum value'}
                            aria-valuetext={formatBadge(high)}
                            onChange={(e) => {
                                const nextHigh = Math.max(Number(e.currentTarget.value), low);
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
                        step={step}
                        value={high}
                        disabled={disabled}
                        aria-valuetext={formatBadge(high)}
                        aria-invalid={hasError ? 'true' : 'false'}
                        aria-describedby={describedBy}
                        onChange={(e) => commit(Number(e.currentTarget.value))}
                        className="vibe-range-slider relative z-10 w-full bg-transparent [&::-webkit-slider-runnable-track]:bg-transparent [&::-moz-range-track]:bg-transparent [&::-moz-range-progress]:bg-transparent"
                    />
                )}
            </div>

            {checkpointLabels.length > 0 ? (
                <div className="flex items-center justify-between text-[11px] text-muted-foreground tabular-nums">
                    {checkpointLabels.map((m, i) => (
                        <span key={`${m}-${i}`}>{m}</span>
                    ))}
                </div>
            ) : null}

            <FieldMessage id={inputId} error={error} info={info} />
        </div>
    );
}
