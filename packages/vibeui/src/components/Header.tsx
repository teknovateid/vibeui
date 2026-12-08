import * as React from 'react';
import { cn } from '../lib/cn';

export type HeaderVariant = 'default' | 'glass' | 'bordered' | 'transparent' | 'primary';
export type HeaderSize = 'sm' | 'md' | 'lg';

export interface HeaderProps extends React.HTMLAttributes<HTMLElement> {
    variant?: HeaderVariant;
    size?: HeaderSize;
    sticky?: boolean;
    brand?: React.ReactNode;
    actions?: React.ReactNode;
}

const HEADER_VARIANTS: Record<HeaderVariant, string> = {
    default: 'bg-header text-header-foreground border-b border-header-border',
    glass: 'bg-header/80 text-header-foreground backdrop-blur-md border-b border-header-border/70',
    bordered: 'bg-card text-card-foreground border border-border rounded-xl',
    transparent: 'bg-transparent text-foreground border-b border-transparent',
    primary: 'bg-primary text-primary-foreground border-b border-primary/80',
};

const HEADER_SIZES: Record<HeaderSize, string> = {
    sm: 'h-12 px-4',
    md: 'h-14 px-5',
    lg: 'h-16 px-6',
};

export function Header({
    variant = 'default',
    size = 'md',
    sticky = false,
    brand,
    actions,
    className,
    children,
    ...props
}: HeaderProps) {
    return (
        <header
            className={cn(
                'vibe-header flex w-full items-center justify-between gap-4 transition-colors',
                sticky && 'sticky top-0 z-40',
                HEADER_VARIANTS[variant] ?? HEADER_VARIANTS.default,
                HEADER_SIZES[size] ?? HEADER_SIZES.md,
                className,
            )}
            {...props}
        >
            {brand ? <div className="flex items-center gap-2.5 shrink-0 font-semibold">{brand}</div> : null}
            {children ? <div className="flex items-center gap-2 min-w-0 flex-1">{children}</div> : <div className="flex-1" />}
            {actions ? <div className="flex items-center gap-2 shrink-0">{actions}</div> : null}
        </header>
    );
}
