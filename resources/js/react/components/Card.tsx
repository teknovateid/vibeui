import { useState, type HTMLAttributes, type ReactNode, type Ref } from 'react';
import { cn } from '../lib/cn';
import { Empty, type EmptyProps } from './Empty';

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
    ref?: Ref<HTMLDivElement>;
}

export function Card({ variant = 'default', padding = 'md', ref, className, children, ...rest }: CardProps) {
    return (
        <div ref={ref} className={cn('vibe-card text-card-foreground', CARD_PADDING[padding] ?? CARD_PADDING.md, CARD_VARIANTS[variant], className)} {...rest}>
            {children}
        </div>
    );
}

export function CardHeader({ ref, className, children, ...rest }: HTMLAttributes<HTMLDivElement> & { ref?: Ref<HTMLDivElement> }) {
    return (
        <div ref={ref} className={cn('vibe-card-header flex flex-col gap-1.5 pb-2 border-b border-border', className)} {...rest}>
            {children}
        </div>
    );
}

export function CardTitle({ ref, className, children, ...rest }: HTMLAttributes<HTMLHeadingElement> & { ref?: Ref<HTMLHeadingElement> }) {
    return (
        <h3 ref={ref} className={cn('vibe-card-title font-semibold text-base sm:text-lg leading-none tracking-tight text-foreground', className)} {...rest}>
            {children}
        </h3>
    );
}

export function CardDescription({ ref, className, children, ...rest }: HTMLAttributes<HTMLParagraphElement> & { ref?: Ref<HTMLParagraphElement> }) {
    return (
        <p ref={ref} className={cn('vibe-card-description text-sm text-muted-foreground leading-relaxed', className)} {...rest}>
            {children}
        </p>
    );
}

export function CardContent({ ref, className, children, ...rest }: HTMLAttributes<HTMLDivElement> & { ref?: Ref<HTMLDivElement> }) {
    return (
        <div ref={ref} className={cn('vibe-card-content text-sm text-card-foreground py-4', className)} {...rest}>
            {children}
        </div>
    );
}

export function CardFooter({ ref, className, children, ...rest }: HTMLAttributes<HTMLDivElement> & { ref?: Ref<HTMLDivElement> }) {
    return (
        <div ref={ref} className={cn('vibe-card-footer flex items-center justify-between gap-3 pt-4 border-t border-border', className)} {...rest}>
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

const ALERT_SIZES: Record<CardAlertSize, { card: string; icon: string; title: string; desc: string; close: string }> = {
    sm: { card: 'p-3 text-xs gap-2.5', icon: 'size-4 mt-0.5', title: 'text-xs font-semibold', desc: 'text-xs leading-relaxed', close: 'size-4 p-0.5' },
    md: { card: 'p-4 text-sm gap-3', icon: 'size-5 mt-0.5', title: 'text-sm font-semibold', desc: 'text-xs sm:text-sm leading-relaxed', close: 'size-4.5 p-0.5' },
    lg: { card: 'p-5 text-base gap-4', icon: 'size-6 mt-0.5', title: 'text-base font-semibold', desc: 'text-sm leading-relaxed', close: 'size-5 p-0.5' },
};

const ALERT_ROUNDED: Record<NonNullable<CardAlertProps['rounded']>, string> = {
    none: 'rounded-none',
    sm: 'rounded-sm',
    md: 'rounded-md',
    lg: 'rounded-lg',
    xl: 'rounded-xl',
    '2xl': 'rounded-2xl',
    full: 'rounded-3xl',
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
                <line x1="12" y1="8.5" x2="12" y2="13.25" />
                <circle cx="12" cy="16.75" r="1.15" fill="currentColor" stroke="none" />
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
    if (variant === 'primary') {
        return (
            <svg className="size-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="M9.153 5.408C10.42 3.136 11.053 2 12 2c.947 0 1.58 3.136 2.847 5.408l.328.588c.36.646.54.969.82 1.182.282.213.631.292 1.33.45l.637.144c2.459.557 3.689.835 3.981 1.776.293.94-.545 1.921-2.222 3.882l-.434.507c-.476.557-.714.836-.821 1.18-.108.345-.072.717 0 1.46l.066.677c.253 2.617.38 3.925-.386 4.507-.766.581-1.918.051-4.22-1.009l-.596-.275C12.674 20.176 12.347 20.025 12 20.025s-.674.15-1.329.452l-.595.274c-2.303 1.06-3.455 1.59-4.221 1.01-.766-.582-.64-1.89-.386-4.508l.065-.677c.072-.743.036-1.115-.072-1.46-.107-.344-.345-.623-.82-1.18l-.435-.507C2.96 11.42 2.122 10.44 2.415 9.5c.292-.941 1.522-1.22 3.98-1.776l.637-.144c.7-.158 1.049-.237 1.33-.45.28-.213.46-.536.82-1.182l.328-.588Z" />
            </svg>
        );
    }
    return (
        <svg className="size-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="7.5" x2="12" y2="12.75" />
            <circle cx="12" cy="16.25" r="1.15" fill="currentColor" stroke="none" />
        </svg>
    );
}

export interface CardAlertProps extends Omit<HTMLAttributes<HTMLDivElement>, 'title'> {
    variant?: CardAlertVariant;
    appearance?: CardAlertAppearance;
    size?: CardAlertSize;
    title?: ReactNode;
    description?: ReactNode;
    icon?: ReactNode | boolean;
    actions?: ReactNode;
    rounded?: 'none' | 'sm' | 'md' | 'lg' | 'xl' | '2xl' | 'full';
    animation?: boolean | 'auto' | 'shake' | 'pop' | 'bounce' | 'pulse' | 'wobble';
    sparkles?: boolean;
    dismissible?: boolean;
    closeLabel?: string;
    onDismiss?: () => void;
    ref?: Ref<HTMLDivElement>;
}

export function CardAlert({
    variant = 'default',
    appearance = 'subtle',
    size = 'md',
    title,
    description,
    icon = true,
    actions,
    rounded,
    animation = false,
    sparkles = false,
    dismissible = false,
    closeLabel = 'Close',
    onDismiss,
    ref,
    children,
    className,
    role,
    ...rest
}: CardAlertProps) {
    const [visible, setVisible] = useState(true);
    if (!visible) return null;

    const normVariant =
        variant === 'danger' || variant === 'error'
            ? 'destructive'
            : variant === 'neutral'
              ? 'default'
              : variant;
    const resolvedRole = role ?? (normVariant === 'destructive' || normVariant === 'warning' ? 'alert' : 'status');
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
            : normAppearance === 'outline'
              ? 'text-foreground/80 dark:text-foreground/90'
              : normAppearance === 'accent-left' || normVariant === 'default'
                ? 'text-muted-foreground'
                : 'text-foreground/80 dark:text-foreground/90';

    const closeBtnTone =
        normAppearance === 'solid'
            ? 'text-current opacity-70 hover:opacity-100 hover:bg-black/10 dark:hover:bg-white/10'
            : normVariant === 'default'
              ? 'text-muted-foreground hover:text-foreground hover:bg-muted'
              : 'text-current opacity-75 hover:opacity-100 hover:bg-current/10';

    const animCls =
        animation === true || animation === 'auto'
            ? normVariant === 'destructive'
                ? 'animate-vibe-shake'
                : normVariant === 'success'
                  ? 'animate-vibe-pop'
                  : normVariant === 'warning'
                    ? 'animate-vibe-pulse'
                    : 'animate-vibe-shake'
            : animation === 'shake'
              ? 'animate-vibe-shake'
              : animation === 'pop' || animation === 'bounce'
                ? 'animate-vibe-pop'
                : animation === 'pulse'
                  ? 'animate-vibe-pulse'
                  : animation === 'wobble'
                    ? 'animate-vibe-wobble'
                    : '';

    return (
        <div
            ref={ref}
            role={resolvedRole}
            className={cn(
                'vibe-card-alert relative flex items-start w-full',
                sparkles && 'overflow-hidden',
                sc.card,
                rounded && ALERT_ROUNDED[rounded],
                toneClass,
                animCls,
                className,
            )}
            {...rest}
        >
            {sparkles && (
                <span aria-hidden="true" className="pointer-events-none absolute -right-4 -top-4 size-16 rounded-full bg-current opacity-10 blur-xl" />
            )}
            {icon !== false && (
                <div aria-hidden="true" className={cn('shrink-0 flex items-center justify-center', sc.icon)}>
                    {icon === true || icon === null ? <CardAlertIcon variant={normVariant} /> : icon}
                </div>
            )}
            <div className="flex-1 min-w-0 space-y-1">
                {title ? <div className={sc.title}>{title}</div> : null}
                {description ? <div className={cn(sc.desc, descTone)}>{description}</div> : null}
                {children ? <div className={cn(sc.desc, descTone)}>{children}</div> : null}
                {actions ? <div className="pt-2 flex items-center flex-wrap gap-2">{actions}</div> : null}
            </div>
            {dismissible && (
                <button
                    type="button"
                    onClick={() => {
                        setVisible(false);
                        onDismiss?.();
                    }}
                    title={closeLabel}
                    aria-label={closeLabel}
                    className={cn(
                        'vibe-card-alert-close min-w-6 min-h-6 -m-1 shrink-0 inline-flex items-center justify-center rounded-lg transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                        closeBtnTone,
                    )}
                >
                    <svg className={sc.close} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                        <path d="M19 5L5 19M19 19L5 5" />
                    </svg>
                </button>
            )}
        </div>
    );
}

export type CardEmptyProps = EmptyProps;

/**
 * Empty-state fallback tailored for placement inside a Card or CardContent.
 */
export function CardEmpty({
    variant = 'compact',
    title,
    description,
    action,
    actions,
    children,
    className,
    locale,
    ...rest
}: CardEmptyProps) {
    const isId = locale
        ? String(locale).toLowerCase().startsWith('id')
        : typeof document !== 'undefined' && document.documentElement.lang?.toLowerCase().startsWith('id');
    const isBare =
        (title === undefined || title === null || title === '') &&
        (description === undefined || description === null || description === '') &&
        !action &&
        !actions &&
        !children;
    const resolvedTitle = isBare ? (isId ? 'Belum ada item di kartu ini' : 'No items in this card') : title;

    return (
        <Empty
            variant={variant}
            title={resolvedTitle}
            description={description}
            action={action}
            actions={actions}
            locale={locale}
            className={cn('vibe-card-empty', className)}
            {...rest}
        >
            {children}
        </Empty>
    );
}
