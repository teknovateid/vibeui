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
}

const DEFAULT_ROUNDED: Record<SkeletonVariant, string> = {
    text: 'rounded-md',
    circle: 'rounded-full',
    avatar: 'rounded-full',
    rect: 'rounded-xl',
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
    style,
    className,
    ...props
}: SkeletonProps) {
    const animClass = animated ? 'vibe-skeleton-animated' : '';
    const roundedClass = rounded ?? DEFAULT_ROUNDED[variant] ?? 'rounded-md';

    if (variant === 'card') {
        return (
            <div
                aria-busy="true"
                aria-hidden="true"
                className={cn(
                    'vibe-skeleton vibe-skeleton-card bg-card border border-border rounded-xl p-4 space-y-3',
                    animClass,
                    className,
                )}
                {...props}
            >
                <div className="flex items-center gap-3">
                    <div className="vibe-skeleton-item bg-muted size-10 rounded-full shrink-0" />
                    <div className="flex-1 space-y-2">
                        <div className="vibe-skeleton-item bg-muted h-3.5 w-1/2 rounded-md" />
                        <div className="vibe-skeleton-item bg-muted h-3 w-1/3 rounded-md" />
                    </div>
                </div>
                <div className="space-y-2 pt-1">
                    <div className="vibe-skeleton-item bg-muted h-3 w-full rounded-md" />
                    <div className="vibe-skeleton-item bg-muted h-3 w-11/12 rounded-md" />
                    <div className="vibe-skeleton-item bg-muted h-3 w-2/3 rounded-md" />
                </div>
            </div>
        );
    }

    if (variant === 'text' && lines > 1) {
        return (
            <div className={cn('vibe-skeleton flex flex-col gap-2 w-full', animClass, className)} aria-busy="true" aria-hidden="true" {...props}>
                {Array.from({ length: lines }, (_, idx) => {
                    const lineWidth = idx === lines - 1 ? 'w-2/3' : idx % 2 === 1 ? 'w-11/12' : 'w-full';
                    return (
                        <div
                            key={idx}
                            className={cn('vibe-skeleton-item bg-muted h-3.5', lineWidth, roundedClass)}
                        />
                    );
                })}
            </div>
        );
    }

    return (
        <div
            aria-busy="true"
            aria-hidden="true"
            style={{ width, height, ...style }}
            className={cn(
                'vibe-skeleton vibe-skeleton-item bg-muted',
                SHAPE_DEFAULTS[variant],
                roundedClass,
                animClass,
                className,
            )}
            {...props}
        />
    );
}
