import * as React from 'react';
import { cn } from '../lib/cn';

export type EmptyVariant = 'default' | 'card' | 'dashed' | 'compact';
export type EmptySize = 'sm' | 'md' | 'lg';

export interface EmptyProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    title?: React.ReactNode;
    description?: React.ReactNode;
    icon?: React.ReactNode;
    action?: React.ReactNode;
    variant?: EmptyVariant;
    size?: EmptySize;
}

const EMPTY_VARIANTS: Record<EmptyVariant, string> = {
    default: 'bg-transparent',
    card: 'vibe-card border border-border bg-card shadow-xs',
    dashed: 'border border-dashed border-border bg-muted/20 rounded-xl',
    compact: 'border border-border/60 bg-muted/30 rounded-xl',
};

const EMPTY_SIZES: Record<EmptySize, { pad: string; iconWrap: string; title: string; desc: string }> = {
    sm: { pad: 'px-4 py-6', iconWrap: 'size-9', title: 'text-sm', desc: 'text-xs' },
    md: { pad: 'px-6 py-10', iconWrap: 'size-12', title: 'text-base', desc: 'text-sm' },
    lg: { pad: 'px-8 py-14', iconWrap: 'size-14', title: 'text-lg', desc: 'text-sm' },
};

export function Empty({
    title = 'No results found',
    description = 'Try adjusting your filters or create a new entry.',
    icon,
    action,
    variant = 'dashed',
    size = 'md',
    className,
    children,
    ...props
}: EmptyProps) {
    const sc = EMPTY_SIZES[size] ?? EMPTY_SIZES.md;

    return (
        <div
            className={cn(
                'vibe-empty flex flex-col items-center justify-center text-center w-full',
                sc.pad,
                EMPTY_VARIANTS[variant] ?? EMPTY_VARIANTS.dashed,
                className,
            )}
            {...props}
        >
            <div className={cn('mb-3 flex items-center justify-center rounded-full bg-muted text-muted-foreground', sc.iconWrap)}>
                {icon ?? (
                    <svg className="size-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                        <path d="M22 12h-6l-2 3h-4l-2-3H2" strokeLinecap="round" strokeLinejoin="round" />
                        <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z" />
                    </svg>
                )}
            </div>
            {title ? <h3 className={cn('font-semibold text-foreground', sc.title)}>{title}</h3> : null}
            {description ? (
                <p className={cn('mt-1 max-w-md text-muted-foreground leading-relaxed', sc.desc)}>
                    {description}
                </p>
            ) : null}
            {action || children ? (
                <div className="mt-4 flex flex-wrap items-center justify-center gap-2">
                    {action}
                    {children}
                </div>
            ) : null}
        </div>
    );
}
