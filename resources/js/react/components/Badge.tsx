import type { HTMLAttributes, ReactNode } from 'react';
import { cn } from '../lib/cn';

export type BadgeVariant =
    | 'default'
    | 'primary'
    | 'secondary'
    | 'outline'
    | 'ghost'
    | 'destructive'
    | 'danger'
    | 'success'
    | 'warning'
    | 'info';

export type BadgeSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl';
export type BadgeAnimation = false | 'pulse' | 'pop' | 'bounce' | 'shake' | 'wobble';

const VARIANT_CLASSES: Record<BadgeVariant, string> = {
    default: 'bg-primary text-primary-foreground shadow-2xs',
    primary: 'bg-primary text-primary-foreground shadow-2xs',
    secondary: 'bg-secondary text-secondary-foreground',
    outline: 'border border-border text-foreground bg-transparent',
    ghost: 'text-muted-foreground hover:bg-muted hover:text-foreground',
    destructive: 'bg-destructive/15 text-destructive border border-destructive/20',
    danger: 'bg-destructive/15 text-destructive border border-destructive/20',
    success: 'bg-success/15 text-success border border-success/20',
    warning: 'bg-warning/15 text-warning border border-warning/20',
    info: 'bg-info/15 text-info border border-info/20',
};

const SIZE_CLASSES: Record<BadgeSize, string> = {
    xs: 'h-4 px-1.5 text-[10px] gap-1',
    sm: 'h-5 px-2 text-[11px] gap-1',
    md: 'h-6 px-2.5 text-xs font-semibold gap-1.5',
    lg: 'h-7 px-3 text-xs font-semibold gap-1.5',
    xl: 'h-8 px-3.5 text-sm font-semibold gap-2',
};

const DOT_COLOR_CLASSES: Record<BadgeVariant, string> = {
    default: 'bg-primary-foreground',
    primary: 'bg-primary-foreground',
    secondary: 'bg-secondary-foreground',
    outline: 'bg-foreground',
    ghost: 'bg-foreground',
    destructive: 'bg-destructive',
    danger: 'bg-destructive',
    success: 'bg-success',
    warning: 'bg-warning',
    info: 'bg-info',
};

const ICON_SIZE_CLASSES: Record<BadgeSize, string> = {
    xs: 'size-2.5 [&>svg]:size-2.5',
    sm: 'size-3 [&>svg]:size-3',
    md: 'size-3.5 [&>svg]:size-3.5',
    lg: 'size-3.5 [&>svg]:size-3.5',
    xl: 'size-4 [&>svg]:size-4',
};

const ANIMATION_CLASSES: Record<Exclude<BadgeAnimation, false>, string> = {
    pulse: 'animate-vibe-pulse',
    pop: 'animate-vibe-pop',
    bounce: 'animate-vibe-pop',
    shake: 'animate-vibe-shake',
    wobble: 'animate-vibe-wobble',
};

export interface BadgeProps extends Omit<HTMLAttributes<HTMLSpanElement>, 'prefix'> {
    variant?: BadgeVariant;
    size?: BadgeSize;
    dot?: boolean;
    dotPulse?: boolean;
    pulse?: boolean;
    animation?: BadgeAnimation;
    onDismiss?: () => void;
    dismissLabel?: string;
    icon?: ReactNode;
    trailingIcon?: ReactNode;
    prefix?: ReactNode;
    suffix?: ReactNode;
    href?: string;
}

export function Badge({
    variant = 'default',
    size = 'md',
    dot = false,
    dotPulse = false,
    pulse = false,
    animation = false,
    onDismiss,
    dismissLabel = 'Remove',
    icon,
    trailingIcon,
    prefix,
    suffix,
    href,
    className,
    children,
    ...rest
}: BadgeProps) {
    const sizeHook = size !== 'md' ? `vibe-badge-${size}` : '';
    const dotSize = size === 'lg' || size === 'xl' ? 'size-2' : 'size-1.5';
    const animClass = animation ? ANIMATION_CLASSES[animation] : pulse ? 'animate-vibe-pulse' : '';

    const classes = cn(
        'vibe-badge inline-flex items-center justify-center font-medium select-none whitespace-nowrap transition-colors duration-150',
        sizeHook,
        SIZE_CLASSES[size],
        VARIANT_CLASSES[variant],
        href && 'cursor-pointer hover:opacity-90 active:scale-[0.98]',
        animClass,
        className,
    );

    const content = (
        <>
            {dot && (
                <span className={cn('relative flex shrink-0', dotSize)} aria-hidden="true">
                    {dotPulse && (
                        <span className={cn('absolute inline-flex size-full animate-ping rounded-full opacity-75', DOT_COLOR_CLASSES[variant])} />
                    )}
                    <span className={cn('relative inline-flex rounded-full', dotSize, DOT_COLOR_CLASSES[variant])} />
                </span>
            )}
            {icon && <span className={cn('inline-flex items-center justify-center shrink-0', ICON_SIZE_CLASSES[size])} aria-hidden="true">{icon}</span>}
            {prefix && <span className="opacity-80">{prefix}</span>}
            {children && <span>{children}</span>}
            {suffix && <span className="opacity-80">{suffix}</span>}
            {trailingIcon && <span className={cn('inline-flex items-center justify-center shrink-0', ICON_SIZE_CLASSES[size])} aria-hidden="true">{trailingIcon}</span>}
            {onDismiss && (
                <button
                    type="button"
                    onClick={onDismiss}
                    aria-label={dismissLabel}
                    className="-mr-0.5 inline-flex size-3.5 items-center justify-center rounded-full hover:bg-foreground/15 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring cursor-pointer"
                >
                    <svg className="size-2.5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5">
                        <path d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
            )}
        </>
    );

    if (href) {
        return (
            <a href={href} className={classes}>
                {content}
            </a>
        );
    }

    return (
        <span className={classes} {...rest}>
            {content}
        </span>
    );
}
