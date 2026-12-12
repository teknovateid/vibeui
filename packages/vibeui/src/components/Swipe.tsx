import * as React from 'react';
import { cn } from '../lib/cn';

export type SwipeSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl';
export type SwipeVariant = 'primary' | 'success' | 'destructive' | 'danger' | 'warning' | 'info' | 'secondary';

export interface SwipeProps {
    id?: string;
    name?: string;
    value?: string;
    type?: 'button' | 'submit';
    label?: string;
    confirmedLabel?: string;
    loadingLabel?: string;
    size?: SwipeSize;
    variant?: SwipeVariant;
    threshold?: number;
    autoReset?: boolean | number;
    loading?: boolean;
    disabled?: boolean;
    readOnly?: boolean;
    haptic?: boolean;
    icon?: React.ReactNode;
    confirmedIcon?: React.ReactNode;
    loadingIcon?: React.ReactNode;
    wrapperClassName?: string;
    onConfirm?: () => void | Promise<void>;
    onReset?: () => void;
    children?: React.ReactNode;
    ref?: React.Ref<HTMLDivElement>;
    className?: string;
}

const SWIPE_SIZES: Record<
    SwipeSize,
    {
        height: string;
        knobSize: string;
        knobLeft: string;
        knobPx: number;
        offsetPx: number;
        text: string;
        icon: string;
        hintIcon: string;
        trackRadius: string;
        handleRadius: string;
        fillRadius: string;
    }
> = {
    xs: {
        height: 'h-8',
        knobSize: 'size-6',
        knobLeft: 'left-1',
        knobPx: 24,
        offsetPx: 8,
        text: 'text-[11px]',
        icon: 'size-3.5',
        hintIcon: 'size-3',
        trackRadius: 'rounded-md',
        handleRadius: 'rounded-sm',
        fillRadius: 'rounded-l-md',
    },
    sm: {
        height: 'h-9',
        knobSize: 'size-7',
        knobLeft: 'left-1',
        knobPx: 28,
        offsetPx: 8,
        text: 'text-xs',
        icon: 'size-4',
        hintIcon: 'size-3.5',
        trackRadius: 'rounded-md',
        handleRadius: 'rounded-sm',
        fillRadius: 'rounded-l-md',
    },
    md: {
        height: 'h-11',
        knobSize: 'size-9',
        knobLeft: 'left-1',
        knobPx: 36,
        offsetPx: 8,
        text: 'text-xs sm:text-sm font-medium',
        icon: 'size-4.5',
        hintIcon: 'size-3.5',
        trackRadius: 'rounded-lg',
        handleRadius: 'rounded-md',
        fillRadius: 'rounded-l-lg',
    },
    lg: {
        height: 'h-12',
        knobSize: 'size-10',
        knobLeft: 'left-1',
        knobPx: 40,
        offsetPx: 8,
        text: 'text-sm font-semibold',
        icon: 'size-5',
        hintIcon: 'size-4',
        trackRadius: 'rounded-lg',
        handleRadius: 'rounded-md',
        fillRadius: 'rounded-l-lg',
    },
    xl: {
        height: 'h-14',
        knobSize: 'size-12',
        knobLeft: 'left-1',
        knobPx: 48,
        offsetPx: 8,
        text: 'text-base font-semibold',
        icon: 'size-6',
        hintIcon: 'size-4.5',
        trackRadius: 'rounded-xl',
        handleRadius: 'rounded-lg',
        fillRadius: 'rounded-l-xl',
    },
};

const SWIPE_VARIANTS: Record<
    SwipeVariant,
    {
        track: string;
        fill: string;
        handle: string;
        confirmedTrack: string;
        confirmedHandle: string;
        textColor: string;
    }
> = {
    primary: {
        track: 'border-border/80 bg-muted/40 dark:bg-muted/20 text-muted-foreground',
        fill: 'bg-primary/20 dark:bg-primary/25 border-r-2 border-primary',
        handle: 'bg-primary text-primary-foreground shadow-sm hover:bg-primary/90 active:scale-95',
        confirmedTrack: 'border-primary/50 bg-primary/10 text-primary',
        confirmedHandle: 'bg-primary text-primary-foreground shadow-sm',
        textColor: 'text-foreground/80 dark:text-foreground/70',
    },
    success: {
        track: 'border-border/80 bg-muted/40 dark:bg-muted/20 text-muted-foreground',
        fill: 'bg-success/20 dark:bg-success/25 border-r-2 border-success',
        handle: 'bg-success text-success-foreground shadow-sm hover:brightness-105 active:scale-95',
        confirmedTrack: 'border-success/50 bg-success/10 text-success',
        confirmedHandle: 'bg-success text-success-foreground shadow-sm',
        textColor: 'text-foreground/80 dark:text-foreground/70',
    },
    destructive: {
        track: 'border-border/80 bg-muted/40 dark:bg-muted/20 text-muted-foreground',
        fill: 'bg-destructive/20 dark:bg-destructive/25 border-r-2 border-destructive',
        handle: 'bg-destructive text-destructive-foreground shadow-sm hover:brightness-105 active:scale-95',
        confirmedTrack: 'border-destructive/50 bg-destructive/10 text-destructive',
        confirmedHandle: 'bg-destructive text-destructive-foreground shadow-sm',
        textColor: 'text-foreground/80 dark:text-foreground/70',
    },
    danger: {
        track: 'border-border/80 bg-muted/40 dark:bg-muted/20 text-muted-foreground',
        fill: 'bg-destructive/20 dark:bg-destructive/25 border-r-2 border-destructive',
        handle: 'bg-destructive text-destructive-foreground shadow-sm hover:brightness-105 active:scale-95',
        confirmedTrack: 'border-destructive/50 bg-destructive/10 text-destructive',
        confirmedHandle: 'bg-destructive text-destructive-foreground shadow-sm',
        textColor: 'text-foreground/80 dark:text-foreground/70',
    },
    warning: {
        track: 'border-border/80 bg-muted/40 dark:bg-muted/20 text-muted-foreground',
        fill: 'bg-warning/20 dark:bg-warning/25 border-r-2 border-warning',
        handle: 'bg-warning text-warning-foreground shadow-sm hover:brightness-105 active:scale-95',
        confirmedTrack: 'border-warning/50 bg-warning/10 text-warning',
        confirmedHandle: 'bg-warning text-warning-foreground shadow-sm',
        textColor: 'text-foreground/80 dark:text-foreground/70',
    },
    info: {
        track: 'border-border/80 bg-muted/40 dark:bg-muted/20 text-muted-foreground',
        fill: 'bg-info/20 dark:bg-info/25 border-r-2 border-info',
        handle: 'bg-info text-info-foreground shadow-sm hover:brightness-105 active:scale-95',
        confirmedTrack: 'border-info/50 bg-info/10 text-info',
        confirmedHandle: 'bg-info text-info-foreground shadow-sm',
        textColor: 'text-foreground/80 dark:text-foreground/70',
    },
    secondary: {
        track: 'border-border/80 bg-muted/40 dark:bg-muted/20 text-muted-foreground',
        fill: 'bg-secondary/40 dark:bg-secondary/50 border-r-2 border-border',
        handle: 'bg-secondary text-secondary-foreground shadow-2xs border border-border/80 hover:bg-secondary/90 active:scale-95',
        confirmedTrack: 'border-border bg-muted/80 text-foreground',
        confirmedHandle: 'bg-secondary text-secondary-foreground shadow-2xs',
        textColor: 'text-foreground/80 dark:text-foreground/70',
    },
};

export function Swipe({
    id,
    name,
    value = '1',
    type = 'button',
    label = 'Slide to confirm',
    confirmedLabel = 'Confirmed',
    loadingLabel = 'Loading...',
    size = 'md',
    variant = 'primary',
    threshold = 0.88,
    autoReset = false,
    loading = false,
    disabled = false,
    readOnly = false,
    haptic = true,
    icon,
    confirmedIcon,
    loadingIcon,
    wrapperClassName,
    onConfirm,
    onReset,
    children,
    ref,
    className,
}: SwipeProps) {
    const trackRef = React.useRef<HTMLDivElement | null>(null);
    const [progress, setProgress] = React.useState(0);
    const latestProgressRef = React.useRef(0);
    const [confirmed, setConfirmed] = React.useState(false);
    const [internalLoading, setInternalLoading] = React.useState(false);
    const [dragging, setDragging] = React.useState(false);
    const startXRef = React.useRef(0);
    const isPill =
        (typeof className === 'string' && className.includes('rounded-full')) ||
        (typeof wrapperClassName === 'string' && wrapperClassName.includes('rounded-full'));
    const sc = SWIPE_SIZES[size] ?? SWIPE_SIZES.md;
    const vc = SWIPE_VARIANTS[variant] ?? SWIPE_VARIANTS.primary;
    const isBusy = loading || internalLoading;
    const isLocked = disabled || readOnly || isBusy;

    React.useEffect(() => {
        if (!confirmed || !autoReset || isBusy) return;
        const delay = typeof autoReset === 'number' ? autoReset : 2000;
        const t = window.setTimeout(() => {
            setConfirmed(false);
            latestProgressRef.current = 0;
            setProgress(0);
            onReset?.();
        }, delay);
        return () => window.clearTimeout(t);
    }, [autoReset, confirmed, isBusy, onReset]);

    const complete = React.useCallback(async () => {
        if (disabled || readOnly || isBusy || confirmed) return;
        if (haptic && typeof navigator !== 'undefined' && typeof navigator.vibrate === 'function') {
            try {
                navigator.vibrate([40, 60, 40]);
            } catch {
                // ignore unsupported haptic errors
            }
        }
        latestProgressRef.current = 1;
        setProgress(1);
        setInternalLoading(true);
        try {
            await onConfirm?.();
            setConfirmed(true);
            if (type === 'submit' && trackRef.current) {
                trackRef.current.closest('form')?.requestSubmit?.();
            }
        } catch {
            setConfirmed(false);
            latestProgressRef.current = 0;
            setProgress(0);
        } finally {
            setInternalLoading(false);
        }
    }, [confirmed, disabled, haptic, isBusy, onConfirm, readOnly, type]);

    const handleReset = React.useCallback(() => {
        setConfirmed(false);
        latestProgressRef.current = 0;
        setProgress(0);
        onReset?.();
    }, [onReset]);

    const maxOffset = () => {
        const track = trackRef.current;
        if (!track) return 200;
        return Math.max(40, track.clientWidth - sc.knobPx - sc.offsetPx);
    };

    const offsetPx = progress * maxOffset();
    const fillWidth = confirmed
        ? '100%'
        : progress > 0
          ? `calc(${offsetPx}px + ${sc.knobPx}px + ${sc.offsetPx}px)`
          : '0px';

    return (
        <div
            ref={ref}
            id={id}
            style={{ touchAction: 'pan-y' }}
            className={cn(
                'vibe-swipe relative inline-block w-full select-none touch-pan-y',
                disabled && 'opacity-60 pointer-events-none cursor-not-allowed',
                wrapperClassName,
                className,
            )}
        >
            {name ? <input type="hidden" name={name} value={confirmed ? value : ''} disabled={!confirmed || disabled} /> : null}
            <div
                ref={trackRef}
                role="group"
                aria-label={label}
                className={cn(
                    'vibe-swipe-track relative w-full overflow-hidden border shadow-xs transition-colors duration-200',
                    sc.height,
                    isPill ? 'rounded-full' : sc.trackRadius,
                    vc.track,
                    confirmed && vc.confirmedTrack,
                    (disabled || readOnly) && 'cursor-not-allowed',
                )}
            >
                {(progress > 0 || confirmed) && (
                    <div
                        aria-hidden="true"
                        className={cn(
                            'vibe-swipe-fill absolute inset-y-0 left-0 pointer-events-none transition-all duration-75',
                            isPill ? 'rounded-full' : sc.fillRadius,
                            !dragging && 'duration-300 ease-out',
                            vc.fill,
                        )}
                        style={{ width: fillWidth }}
                    />
                )}

                <div
                    className={cn(
                        'absolute inset-0 flex items-center justify-center text-center px-10 pointer-events-none transition-opacity duration-200',
                        sc.text,
                    )}
                    style={{ opacity: confirmed || isBusy ? 0 : Math.max(0, 1 - progress * 1.8) }}
                >
                    <span className={cn('inline-flex items-center gap-2 font-medium tracking-tight truncate', vc.textColor)}>
                        <span>{children ?? label}</span>
                        <span className="inline-flex items-center -space-x-1 opacity-40 shrink-0" aria-hidden="true">
                            <svg className={cn(sc.hintIcon, 'animate-pulse')} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round">
                                <polyline points="9 18 15 12 9 6" />
                            </svg>
                            <svg className={cn(sc.hintIcon, 'animate-pulse [animation-delay:200ms]')} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round">
                                <polyline points="9 18 15 12 9 6" />
                            </svg>
                        </span>
                    </span>
                </div>

                {confirmed && !isBusy ? (
                    <div className={cn('absolute inset-0 flex items-center justify-center text-center px-10 pointer-events-none font-semibold', sc.text)}>
                        <span className="inline-flex items-center gap-2 truncate">
                            <svg className={cn(sc.icon, 'shrink-0')} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                            <span>{confirmedLabel}</span>
                        </span>
                    </div>
                ) : null}

                {isBusy ? (
                    <div className={cn('absolute inset-0 flex items-center justify-center text-center px-10 pointer-events-none font-medium', sc.text)}>
                        <span className={cn('inline-flex items-center gap-2 truncate', vc.textColor)}>
                            {loadingIcon ?? (
                                <svg className={cn(sc.icon, 'animate-spin shrink-0 text-current')} viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
                                    <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                                </svg>
                            )}
                            <span>{loadingLabel}</span>
                        </span>
                    </div>
                ) : null}

                <button
                    type="button"
                    role="slider"
                    aria-label={label}
                    aria-valuemin={0}
                    aria-valuemax={100}
                    aria-valuenow={Math.round(progress * 100)}
                    aria-disabled={disabled || undefined}
                    aria-readonly={readOnly || undefined}
                    disabled={disabled || isBusy}
                    onPointerDown={(e) => {
                        if (isLocked || confirmed) return;
                        e.currentTarget.setPointerCapture?.(e.pointerId);
                        startXRef.current = e.clientX - offsetPx;
                        setDragging(true);
                    }}
                    onPointerMove={(e) => {
                        if (!dragging) return;
                        const max = maxOffset();
                        const next = Math.max(0, Math.min(max, e.clientX - startXRef.current));
                        const ratio = next / max;
                        latestProgressRef.current = ratio;
                        setProgress(ratio);
                    }}
                    onPointerUp={() => {
                        if (!dragging) return;
                        setDragging(false);
                        if (latestProgressRef.current >= threshold) {
                            void complete();
                        } else {
                            latestProgressRef.current = 0;
                            setProgress(0);
                        }
                    }}
                    onPointerCancel={() => {
                        if (!dragging) return;
                        setDragging(false);
                        latestProgressRef.current = 0;
                        setProgress(0);
                    }}
                    onKeyDown={(e) => {
                        if (isLocked) return;
                        if (e.key === 'Enter' || e.key === ' ' || e.key === 'End') {
                            e.preventDefault();
                            void complete();
                        } else if (e.key === 'ArrowRight' && !confirmed) {
                            e.preventDefault();
                            const next = Math.min(1, latestProgressRef.current + 0.15);
                            latestProgressRef.current = next;
                            setProgress(next);
                            if (next >= threshold) {
                                void complete();
                            }
                        } else if (e.key === 'ArrowLeft') {
                            e.preventDefault();
                            if (confirmed && !isBusy) {
                                handleReset();
                            } else {
                                const next = Math.max(0, latestProgressRef.current - 0.15);
                                latestProgressRef.current = next;
                                setProgress(next);
                            }
                        } else if (e.key === 'Home' && !isBusy) {
                            e.preventDefault();
                            handleReset();
                        }
                    }}
                    style={{ transform: `translate3d(${confirmed ? maxOffset() : offsetPx}px, -50%, 0)`, touchAction: 'pan-y' }}
                    className={cn(
                        'vibe-swipe-handle absolute top-1/2 flex items-center justify-center cursor-grab active:cursor-grabbing select-none z-10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2',
                        sc.knobLeft,
                        sc.knobSize,
                        isPill ? 'rounded-full' : sc.handleRadius,
                        dragging ? 'transition-none' : 'transition-transform duration-300 ease-out',
                        (confirmed || disabled || readOnly) && 'cursor-default',
                        vc.handle,
                        confirmed && vc.confirmedHandle,
                    )}
                >
                    {isBusy ? (
                        loadingIcon ?? (
                            <svg className={cn(sc.icon, 'animate-spin text-current')} viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
                                <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                            </svg>
                        )
                    ) : confirmed ? (
                        confirmedIcon ?? (
                            <svg className={sc.icon} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                        )
                    ) : (
                        <span className={cn('flex items-center justify-center pointer-events-none transition-transform duration-150', dragging && 'scale-110 translate-x-0.5')}>
                            {icon ?? (
                                <svg className={sc.icon} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <polyline points="13 17 18 12 13 7" />
                                    <polyline points="6 17 11 12 6 7" />
                                </svg>
                            )}
                        </span>
                    )}
                </button>
            </div>
            <span className="sr-only" role="status" aria-live="polite">
                {isBusy ? loadingLabel : confirmed ? confirmedLabel : ''}
            </span>
        </div>
    );
}

export type ButtonSwipeProps = SwipeProps;
export function ButtonSwipe({ className, ...props }: ButtonSwipeProps) {
    return <Swipe className={cn('vibe-button-swipe', className)} {...props} />;
}
