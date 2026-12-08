import * as React from 'react';
import { cn } from '../lib/cn';

export type SkeletonVariant = 'text' | 'circle' | 'avatar' | 'rect' | 'card' | 'button';

export interface SkeletonProps extends React.HTMLAttributes<HTMLDivElement> {
    variant?: SkeletonVariant;
    lines?: number;
    width?: string;
    height?: string;
    animated?: boolean;
}

const VARIANT_CLASSES: Record<SkeletonVariant, string> = {
    text: 'h-4 w-full rounded-md',
    circle: 'size-10 rounded-full',
    avatar: 'size-10 rounded-full',
    rect: 'h-24 w-full rounded-xl',
    card: 'h-36 w-full rounded-xl border border-border/50',
    button: 'h-9 w-24 rounded-lg',
};

export function Skeleton({
    variant = 'text',
    lines = 1,
    width,
    height,
    animated = true,
    style,
    className,
    ...props
}: SkeletonProps) {
    const pulse = animated ? 'animate-pulse' : '';

    if (variant === 'text' && lines > 1) {
        return (
            <div className={cn('space-y-2 w-full', className)} aria-busy="true" {...props}>
                {Array.from({ length: lines }, (_, idx) => (
                    <div
                        key={idx}
                        className={cn(
                            'vibe-skeleton bg-muted',
                            VARIANT_CLASSES.text,
                            pulse,
                            idx === lines - 1 && 'w-3/4',
                        )}
                    />
                ))}
            </div>
        );
    }

    return (
        <div
            aria-busy="true"
            style={{ width, height, ...style }}
            className={cn(
                'vibe-skeleton bg-muted',
                VARIANT_CLASSES[variant] ?? VARIANT_CLASSES.text,
                pulse,
                className,
            )}
            {...props}
        />
    );
}
