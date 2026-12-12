import * as React from 'react';
import { cn } from '../lib/cn';

export type EmptyVariant = 'default' | 'card' | 'dashed' | 'compact';
export type EmptySize = 'sm' | 'md' | 'lg';
export type EmptyIconPreset = 'inbox' | 'search' | 'folder' | 'users' | 'file';

export interface EmptyProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    title?: React.ReactNode;
    description?: React.ReactNode;
    icon?: EmptyIconPreset | React.ReactNode;
    action?: React.ReactNode;
    actions?: React.ReactNode;
    variant?: EmptyVariant;
    size?: EmptySize;
    ref?: React.Ref<HTMLDivElement>;
}

const EMPTY_VARIANTS: Record<EmptyVariant, string> = {
    default: 'bg-transparent border border-border/60 rounded-xl',
    card: 'bg-card border border-border rounded-xl shadow-2xs',
    dashed: 'bg-muted/25 border border-dashed border-border rounded-xl',
    compact: 'bg-transparent border-0',
};

const EMPTY_SIZES: Record<EmptySize, { pad: string; iconWrap: string; title: string; desc: string }> = {
    sm: { pad: 'px-4 py-6 gap-2.5', iconWrap: 'size-10 rounded-lg [&>svg]:size-5', title: 'text-sm', desc: 'text-xs' },
    md: { pad: 'px-6 py-10 gap-3', iconWrap: 'size-12 rounded-xl [&>svg]:size-6', title: 'text-sm sm:text-base', desc: 'text-xs sm:text-sm' },
    lg: { pad: 'px-8 py-14 gap-4', iconWrap: 'size-14 rounded-2xl [&>svg]:size-7', title: 'text-lg', desc: 'text-sm' },
};

function renderPresetIcon(preset: EmptyIconPreset) {
    switch (preset) {
        case 'search':
            return (
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-3.5-3.5" />
                </svg>
            );
        case 'folder':
            return (
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                    <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z" />
                </svg>
            );
        case 'users':
            return (
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
            );
        case 'file':
            return (
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                    <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2Z" />
                    <polyline points="14 2 14 8 20 8" />
                </svg>
            );
        default:
            return (
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                    <polyline points="22 12 16 12 14 15 10 15 8 12 2 12" />
                    <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z" />
                </svg>
            );
    }
}

export function Empty({
    title,
    description,
    icon = 'inbox',
    action,
    actions,
    variant = 'default',
    size = 'md',
    ref,
    className,
    children,
    ...props
}: EmptyProps) {
    const sc = EMPTY_SIZES[size] ?? EMPTY_SIZES.md;
    const resolvedActions = actions ?? action;
    const isPreset =
        typeof icon === 'string' && ['inbox', 'search', 'folder', 'users', 'file'].includes(icon);
    const showIcon = icon !== false && icon !== null && icon !== undefined && icon !== '' && icon !== 'none';

    return (
        <div
            ref={ref}
            className={cn(
                'vibe-empty flex flex-col items-center justify-center text-center w-full',
                sc.pad,
                EMPTY_VARIANTS[variant] ?? EMPTY_VARIANTS.default,
                className,
            )}
            {...props}
        >
            {showIcon && (
                <div
                    aria-hidden="true"
                    className={cn(
                        'vibe-empty-icon inline-flex items-center justify-center bg-muted/70 text-muted-foreground border border-border/60',
                        sc.iconWrap,
                    )}
                >
                    {isPreset ? renderPresetIcon(icon as EmptyIconPreset) : icon}
                </div>
            )}
            {title ? <h3 className={cn('vibe-empty-title font-semibold text-foreground', sc.title)}>{title}</h3> : null}
            {description ? (
                <p className={cn('vibe-empty-description max-w-sm text-muted-foreground leading-relaxed', sc.desc)}>
                    {description}
                </p>
            ) : null}
            {resolvedActions || children ? (
                <div className="vibe-empty-actions mt-1 flex flex-wrap items-center justify-center gap-2">
                    {resolvedActions}
                    {children}
                </div>
            ) : null}
        </div>
    );
}
