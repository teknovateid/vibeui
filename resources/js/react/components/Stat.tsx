import * as React from 'react';
import { cn } from '../lib/cn';

export type StatVariant = 'default' | 'outline' | 'flat' | 'elevated';
export type StatTrend = 'up' | 'down' | 'neutral';

export interface StatProps extends React.HTMLAttributes<HTMLDivElement> {
    label: React.ReactNode;
    value: React.ReactNode;
    change?: React.ReactNode;
    trend?: StatTrend;
    description?: React.ReactNode;
    icon?: React.ReactNode;
    variant?: StatVariant;
}

const STAT_VARIANTS: Record<StatVariant, string> = {
    default: 'vibe-card border border-border bg-card shadow-xs',
    outline: 'vibe-card border border-border bg-transparent shadow-none',
    flat: 'vibe-card border border-transparent bg-muted/50 shadow-none',
    elevated: 'vibe-card border border-border/80 bg-card shadow-md',
};

const TREND_CLASSES: Record<StatTrend, string> = {
    up: 'bg-success/15 text-success',
    down: 'bg-destructive/15 text-destructive',
    neutral: 'bg-muted text-muted-foreground',
};

export function Stat({
    label,
    value,
    change,
    trend = 'neutral',
    description,
    icon,
    variant = 'default',
    className,
    ...props
}: StatProps) {
    return (
        <div
            className={cn(
                'vibe-stat p-4 space-y-2 transition-colors',
                STAT_VARIANTS[variant] ?? STAT_VARIANTS.default,
                className,
            )}
            {...props}
        >
            <div className="flex items-center justify-between gap-2">
                <span className="text-xs font-medium text-muted-foreground">{label}</span>
                {icon ? (
                    <span className="inline-flex size-7 items-center justify-center rounded-lg bg-muted text-muted-foreground">
                        {icon}
                    </span>
                ) : null}
            </div>

            <div className="flex flex-wrap items-baseline gap-2">
                <span className="text-2xl font-bold tracking-tight text-foreground tabular-nums">
                    {value}
                </span>
                {change ? (
                    <span
                        className={cn(
                            'inline-flex items-center gap-0.5 rounded-full px-2 py-0.5 text-[11px] font-semibold tabular-nums',
                            TREND_CLASSES[trend],
                        )}
                    >
                        {trend === 'up' ? '↑ ' : trend === 'down' ? '↓ ' : ''}
                        {change}
                    </span>
                ) : null}
            </div>

            {description ? <p className="text-xs text-muted-foreground">{description}</p> : null}
        </div>
    );
}
