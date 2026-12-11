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
    className?: string;
}

const SWIPE_SIZES: Record<SwipeSize, { track: string; thumb: string; text: string; icon: string }> = {
    xs: { track: 'h-9 rounded-lg', thumb: 'size-7 rounded-md', text: 'text-xs', icon: 'size-3.5' },
    sm: { track: 'h-10 rounded-lg', thumb: 'size-8 rounded-md', text: 'text-xs', icon: 'size-4' },
    md: { track: 'h-12 rounded-xl', thumb: 'size-10 rounded-lg', text: 'text-sm', icon: 'size-4' },
    lg: { track: 'h-14 rounded-xl', thumb: 'size-12 rounded-lg', text: 'text-sm', icon: 'size-5' },
    xl: { track: 'h-16 rounded-2xl', thumb: 'size-14 rounded-xl', text: 'text-base', icon: 'size-5' },
};

const SWIPE_VARIANTS: Record<SwipeVariant, { fill: string; thumb: string }> = {
    primary: { fill: 'bg-primary/15', thumb: 'bg-primary text-primary-foreground' },
    success: { fill: 'bg-success/20', thumb: 'bg-success text-success-foreground' },
    destructive: { fill: 'bg-destructive/15', thumb: 'bg-destructive text-destructive-foreground' },
    danger: { fill: 'bg-destructive/15', thumb: 'bg-destructive text-destructive-foreground' },
    warning: { fill: 'bg-warning/20', thumb: 'bg-warning text-warning-foreground' },
    info: { fill: 'bg-info/15', thumb: 'bg-info text-info-foreground' },
    secondary: { fill: 'bg-secondary', thumb: 'bg-secondary-foreground text-background' },
};

export function Swipe({
    id,
    name,
    value = '1',
    type = 'button',
    label = 'Slide to confirm',
    confirmedLabel = 'Confirmed',
    loadingLabel = 'Processing...',
    size = 'md',
    variant = 'primary',
    threshold = 0.85,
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
    className,
}: SwipeProps) {
    const trackRef = React.useRef<HTMLDivElement | null>(null);
    const [progress, setProgress] = React.useState(0);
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
        const delay = typeof autoReset === 'number' ? autoReset : 1800;
        const t = window.setTimeout(() => {
            setConfirmed(false);
            setProgress(0);
            onReset?.();
        }, delay);
        return () => window.clearTimeout(t);
    }, [autoReset, confirmed, isBusy, onReset]);

    const complete = React.useCallback(async () => {
        if (disabled || readOnly || isBusy || confirmed) return;
        if (haptic && typeof navigator !== 'undefined' && typeof navigator.vibrate === 'function') {
            try {
                navigator.vibrate(14);
            } catch {
                // ignore unsupported haptic errors
            }
        }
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
            setProgress(0);
        } finally {
            setInternalLoading(false);
        }
    }, [confirmed, disabled, haptic, isBusy, onConfirm, readOnly, type]);

    const maxOffset = () => {
        const track = trackRef.current;
        if (!track) return 200;
        return Math.max(40, track.clientWidth - (track.clientHeight - 8) - 8);
    };

    const offsetPx = progress * maxOffset();

    return (
        <div
            ref={trackRef}
            id={id}
            style={{ touchAction: 'pan-y' }}
            className={cn(
                'vibe-swipe relative w-full max-w-sm border border-border bg-muted/50 select-none overflow-hidden flex items-center p-1 transition-opacity',
                sc.track,
                isPill && 'rounded-full',
                disabled && 'opacity-50 pointer-events-none',
                wrapperClassName,
                className,
            )}
        >
            {name ? <input type="hidden" name={name} value={confirmed ? value : ''} /> : null}
            <div
                aria-hidden="true"
                className={cn('vibe-swipe-fill absolute inset-y-0 left-0 transition-[width]', !dragging && 'duration-200', vc.fill, isPill && 'rounded-full')}
                style={{ width: confirmed ? '100%' : `${Math.round(progress * 100)}%` }}
            />

            <span
                className={cn(
                    'pointer-events-none absolute inset-0 z-10 flex items-center justify-center px-12 text-center font-medium text-foreground/80',
                    sc.text,
                )}
            >
                {isBusy ? loadingLabel : confirmed ? confirmedLabel : label}
            </span>

            <button
                type="button"
                role="slider"
                aria-label={label}
                aria-valuemin={0}
                aria-valuemax={100}
                aria-valuenow={Math.round(progress * 100)}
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
                    setProgress(ratio);
                    if (ratio >= threshold) {
                        setDragging(false);
                        void complete();
                    }
                }}
                onPointerUp={() => {
                    if (!dragging) return;
                    setDragging(false);
                    if (progress < threshold) setProgress(0);
                }}
                onPointerCancel={() => {
                    if (!dragging) return;
                    setDragging(false);
                    setProgress(0);
                }}
                onKeyDown={(e) => {
                    if (isLocked) return;
                    if (e.key === 'Enter' || e.key === ' ' || e.key === 'ArrowRight' || e.key === 'End') {
                        e.preventDefault();
                        void complete();
                    } else if ((e.key === 'ArrowLeft' || e.key === 'Home') && confirmed && !isBusy) {
                        e.preventDefault();
                        setConfirmed(false);
                        setProgress(0);
                        onReset?.();
                    }
                }}
                style={{ transform: `translateX(${confirmed ? maxOffset() : offsetPx}px)`, touchAction: 'pan-y' }}
                className={cn(
                    'relative z-20 inline-flex shrink-0 items-center justify-center shadow-xs cursor-grab active:cursor-grabbing focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                    !dragging && 'transition-transform duration-200',
                    sc.thumb,
                    isPill && 'rounded-full',
                    vc.thumb,
                )}
            >
                {isBusy ? (
                    loadingIcon ?? (
                        <svg className={cn('animate-spin', sc.icon)} viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="3" />
                            <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
                        </svg>
                    )
                ) : confirmed ? (
                    confirmedIcon ?? (
                        <svg className={sc.icon} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                            <path d="M5 12l5 5L20 7" />
                        </svg>
                    )
                ) : (
                    icon ?? (
                        <svg className={sc.icon} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    )
                )}
            </button>
        </div>
    );
}

export type ButtonSwipeProps = SwipeProps;
export const ButtonSwipe = Swipe;
