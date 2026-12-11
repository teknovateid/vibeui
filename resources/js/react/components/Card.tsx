import { useState, type HTMLAttributes, type ReactNode } from 'react';
import { cn } from '../lib/cn';

export type CardVariant = 'default' | 'outline' | 'ghost' | 'flat' | 'muted' | 'elevated' | 'container';
export type CardPadding = 'none' | 'sm' | 'md' | 'lg';

const CARD_VARIANTS: Record<CardVariant, string> = {
    default: 'bg-card border border-border shadow-2xs',
    outline: 'bg-transparent border border-border shadow-none',
    ghost: 'bg-transparent border-transparent shadow-none',
    flat: 'bg-muted/50 border-transparent shadow-none',
    muted: 'bg-muted/50 border-transparent shadow-none',
    elevated: 'bg-card border border-border/80 shadow-md',
    container: 'bg-container text-container-foreground border border-container-border shadow-xs',
};

const CARD_PADDING: Record<CardPadding, string> = {
    none: 'p-0',
    sm: 'p-3',
    md: 'p-4',
    lg: 'p-6',
};

export interface CardProps extends HTMLAttributes<HTMLDivElement> {
    variant?: CardVariant;
    padding?: CardPadding;
}

export function Card({ variant = 'default', padding = 'md', className, children, ...rest }: CardProps) {
    return (
        <div className={cn('vibe-card text-card-foreground', CARD_PADDING[padding] ?? CARD_PADDING.md, CARD_VARIANTS[variant], className)} {...rest}>
            {children}
        </div>
    );
}

export function CardHeader({ className, children, ...rest }: HTMLAttributes<HTMLDivElement>) {
    return (
        <div className={cn('vibe-card-header flex flex-col gap-1.5 pb-2 border-b border-border', className)} {...rest}>
            {children}
        </div>
    );
}

export function CardTitle({ className, children, ...rest }: HTMLAttributes<HTMLHeadingElement>) {
    return (
        <h3 className={cn('vibe-card-title font-semibold text-base sm:text-lg leading-none tracking-tight text-foreground', className)} {...rest}>
            {children}
        </h3>
    );
}

export function CardDescription({ className, children, ...rest }: HTMLAttributes<HTMLParagraphElement>) {
    return (
        <p className={cn('vibe-card-description text-sm text-muted-foreground leading-relaxed', className)} {...rest}>
            {children}
        </p>
    );
}

export function CardContent({ className, children, ...rest }: HTMLAttributes<HTMLDivElement>) {
    return (
        <div className={cn('vibe-card-content text-sm text-card-foreground py-4', className)} {...rest}>
            {children}
        </div>
    );
}

export function CardFooter({ className, children, ...rest }: HTMLAttributes<HTMLDivElement>) {
    return (
        <div className={cn('vibe-card-footer flex items-center justify-between gap-3 pt-4 border-t border-border', className)} {...rest}>
            {children}
        </div>
    );
}

export type CardAlertVariant = 'default' | 'neutral' | 'info' | 'success' | 'warning' | 'destructive' | 'danger' | 'error' | 'primary';
export type CardAlertAppearance = 'subtle' | 'soft' | 'outline' | 'solid' | 'filled' | 'accent-left' | 'border-left';
export type CardAlertSize = 'sm' | 'md' | 'lg';

const ALERT_TONES: Record<'subtle' | 'outline' | 'solid' | 'accent-left', Record<string, string>> = {
    solid: {
        info: 'bg-info text-info-foreground border-transparent shadow-xs',
        success: 'bg-success text-success-foreground border-transparent shadow-xs',
        warning: 'bg-warning text-warning-foreground border-transparent shadow-xs',
        destructive: 'bg-destructive text-destructive-foreground border-transparent shadow-xs',
        primary: 'bg-primary text-primary-foreground border-transparent shadow-xs',
        default: 'bg-foreground text-background border-transparent shadow-xs',
    },
    outline: {
        info: 'bg-transparent border border-info/50 text-info',
        success: 'bg-transparent border border-success/50 text-success',
        warning: 'bg-transparent border border-warning/50 text-warning',
        destructive: 'bg-transparent border border-destructive/50 text-destructive',
        primary: 'bg-transparent border border-primary/50 text-primary',
        default: 'bg-transparent border border-border text-foreground',
    },
    'accent-left': {
        info: 'bg-info/10 border border-info/20 border-s-4 border-s-info text-foreground',
        success: 'bg-success/10 border border-success/20 border-s-4 border-s-success text-foreground',
        warning: 'bg-warning/10 border border-warning/20 border-s-4 border-s-warning text-foreground',
        destructive: 'bg-destructive/10 border border-destructive/20 border-s-4 border-s-destructive text-foreground',
        primary: 'bg-primary/10 border border-primary/20 border-s-4 border-s-primary text-foreground',
        default: 'bg-muted/50 border border-border border-s-4 border-s-foreground text-foreground',
    },
    subtle: {
        info: 'bg-info/10 border border-info/20 text-info',
        success: 'bg-success/10 border border-success/20 text-success',
        warning: 'bg-warning/10 border border-warning/20 text-warning',
        destructive: 'bg-destructive/10 border border-destructive/20 text-destructive',
        primary: 'bg-primary/10 border border-primary/20 text-primary',
        default: 'bg-muted/60 border border-border/80 text-foreground',
    },
};

const ALERT_SIZES: Record<CardAlertSize, { card: string; icon: string; title: string; desc: string }> = {
    sm: { card: 'p-3 text-xs gap-2.5', icon: 'size-4 mt-0.5', title: 'text-xs font-semibold', desc: 'text-xs leading-relaxed' },
    md: { card: 'p-4 text-sm gap-3', icon: 'size-5 mt-0.5', title: 'text-sm font-semibold', desc: 'text-xs sm:text-sm leading-relaxed' },
    lg: { card: 'p-5 text-base gap-4', icon: 'size-6 mt-0.5', title: 'text-base font-semibold', desc: 'text-sm leading-relaxed' },
};

function CardAlertIcon({ variant }: { variant: string }) {
    if (variant === 'success') {
        return (
            <svg className="size-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <path d="m8.5 12.5 2 2 5-5" />
            </svg>
        );
    }
    if (variant === 'warning') {
        return (
            <svg className="size-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="M5.312 10.762C8.23 5.587 9.69 3 12 3c2.31 0 3.77 2.587 6.688 7.762l.364.644c2.425 4.3 3.638 6.45 2.542 8.022C20.498 21 17.786 21 12.364 21h-.728c-5.422 0-8.134 0-9.23-1.572-1.096-1.572.117-3.722 2.542-8.022l.364-.644Z" />
                <path d="M12 8v5M12 16h.01" />
            </svg>
        );
    }
    if (variant === 'destructive') {
        return (
            <svg className="size-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <path d="m14.5 9.5-5 5m0-5 5 5" />
            </svg>
        );
    }
    return (
        <svg className="size-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10" />
            <path d="M12 7v6M12 16h.01" />
        </svg>
    );
}

export interface CardAlertProps {
    variant?: CardAlertVariant;
    appearance?: CardAlertAppearance;
    size?: CardAlertSize;
    title?: string;
    description?: string;
    icon?: ReactNode | boolean;
    sparkles?: boolean;
    dismissible?: boolean;
    children?: ReactNode;
    className?: string;
}

export function CardAlert({
    variant = 'default',
    appearance = 'subtle',
    size = 'md',
    title,
    description,
    icon = true,
    sparkles = false,
    dismissible = false,
    children,
    className,
}: CardAlertProps) {
    const [visible, setVisible] = useState(true);
    if (!visible) return null;

    const normVariant =
        variant === 'danger' || variant === 'error'
            ? 'destructive'
            : variant === 'neutral'
              ? 'default'
              : variant;
    const normAppearance =
        appearance === 'border-left'
            ? 'accent-left'
            : appearance === 'soft'
              ? 'subtle'
              : appearance === 'filled'
                ? 'solid'
                : appearance;
    const sc = ALERT_SIZES[size];
    const toneClass = (ALERT_TONES[normAppearance] ?? ALERT_TONES.subtle)[normVariant] ?? ALERT_TONES.subtle.default;
    const descTone =
        normAppearance === 'solid'
            ? 'opacity-90'
            : normAppearance === 'accent-left' || normVariant === 'default'
              ? 'text-muted-foreground'
              : 'text-foreground/80';

    return (
        <div role="alert" className={cn('vibe-card-alert relative flex items-start w-full overflow-hidden', sc.card, toneClass, className)}>
            {sparkles && (
                <span aria-hidden="true" className="pointer-events-none absolute -right-4 -top-4 size-16 rounded-full bg-current opacity-10 blur-xl" />
            )}
            {icon !== false && (
                <div className={cn('shrink-0 flex items-center justify-center', sc.icon)}>
                    {icon === true || icon === null ? <CardAlertIcon variant={normVariant} /> : icon}
                </div>
            )}
            <div className="flex-1 min-w-0 space-y-1">
                {title ? <p className={sc.title}>{title}</p> : null}
                {description ? <p className={cn(sc.desc, descTone)}>{description}</p> : null}
                {children ? <div className={cn(sc.desc, descTone)}>{children}</div> : null}
            </div>
            {dismissible && (
                <button
                    type="button"
                    onClick={() => setVisible(false)}
                    aria-label="Dismiss alert"
                    className="shrink-0 size-5 rounded-md inline-flex items-center justify-center opacity-70 hover:opacity-100 hover:bg-foreground/10 cursor-pointer"
                >
                    <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                        <path d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
            )}
        </div>
    );
}
