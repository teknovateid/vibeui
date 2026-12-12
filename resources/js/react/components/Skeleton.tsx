import * as React from 'react';
import { cn } from '../lib/cn';

export type SkeletonVariant = 'text' | 'circle' | 'avatar' | 'rect' | 'card' | 'button';

export interface SkeletonProps extends React.HTMLAttributes<HTMLDivElement> {
    variant?: SkeletonVariant;
    lines?: number;
    width?: string;
    height?: string;
    rounded?: string;
    animated?: boolean;
    label?: string;
    ref?: React.Ref<HTMLDivElement>;
}

const DEFAULT_ROUNDED: Record<SkeletonVariant, string> = {
    text: 'rounded-md',
    circle: 'rounded-full',
    avatar: 'rounded-full',
    rect: 'rounded-md',
    card: 'rounded-xl',
    button: 'rounded-lg',
};

const SHAPE_DEFAULTS: Record<Exclude<SkeletonVariant, 'card'>, string> = {
    text: 'h-4 w-full',
    circle: 'size-10',
    avatar: 'size-10',
    rect: 'h-24 w-full',
    button: 'h-9 w-24',
};

export function Skeleton({
    variant = 'text',
    lines = 1,
    width,
    height,
    rounded,
    animated = true,
    label,
    ref,
    style,
    className,
    'aria-label': ariaLabel,
    ...props
}: SkeletonProps) {
    const lineCount = Math.max(1, Math.floor(lines));
    const animClass = animated ? 'vibe-skeleton-animated' : '';
    const roundedClass = rounded ?? DEFAULT_ROUNDED[variant] ?? 'rounded-md';
    const resolvedLabel = ariaLabel ?? label;
    const mergedStyle: React.CSSProperties | undefined =
        width !== undefined || height !== undefined || style !== undefined
            ? { ...(width !== undefined ? { width } : {}), ...(height !== undefined ? { height } : {}), ...style }
            : undefined;

    if (variant === 'card') {
        return (
            <div
                ref={ref}
                aria-busy="true"
                role={resolvedLabel ? 'status' : undefined}
                aria-label={resolvedLabel}
                style={mergedStyle}
                className={cn(
                    'vibe-skeleton vibe-skeleton-card bg-card border border-border rounded-xl p-4 space-y-3',
                    animClass,
                    className,
                )}
                {...props}
            >
                <div className="flex items-center gap-3" aria-hidden="true">
                    <div className="vibe-skeleton-item size-10 rounded-full shrink-0" />
                    <div className="flex-1 space-y-2">
                        <div className="vibe-skeleton-item h-3.5 w-1/2 rounded-md" />
                        <div className="vibe-skeleton-item h-3 w-1/3 rounded-md" />
                    </div>
                </div>
                <div className="space-y-2 pt-1" aria-hidden="true">
                    <div className="vibe-skeleton-item h-3 w-full rounded-md" />
                    <div className="vibe-skeleton-item h-3 w-11/12 rounded-md" />
                    <div className="vibe-skeleton-item h-3 w-2/3 rounded-md" />
                </div>
            </div>
        );
    }

    if (variant === 'text' && lineCount > 1) {
        return (
            <div
                ref={ref}
                aria-busy="true"
                role={resolvedLabel ? 'status' : undefined}
                aria-label={resolvedLabel}
                style={mergedStyle}
                className={cn('vibe-skeleton flex flex-col gap-2 w-full', animClass, className)}
                {...props}
            >
                {Array.from({ length: lineCount }, (_, idx) => {
                    const lineWidth = idx === lineCount - 1 ? 'w-2/3' : idx % 2 === 1 ? 'w-11/12' : 'w-full';
                    return (
                        <div
                            key={idx}
                            aria-hidden="true"
                            className={cn('vibe-skeleton-item h-3.5', lineWidth, roundedClass)}
                        />
                    );
                })}
            </div>
        );
    }

    return (
        <div
            ref={ref}
            {...(resolvedLabel
                ? { role: 'status', 'aria-busy': true, 'aria-label': resolvedLabel }
                : { 'aria-hidden': true })}
            style={mergedStyle}
            className={cn(
                'vibe-skeleton vibe-skeleton-item',
                SHAPE_DEFAULTS[variant],
                roundedClass,
                animClass,
                className,
            )}
            {...props}
        />
    );
}
