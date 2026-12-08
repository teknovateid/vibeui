import * as React from 'react';
import { cn } from '../lib/cn';

export type SwipeSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl';
export type SwipeVariant = 'primary' | 'success' | 'destructive' | 'danger' | 'warning' | 'info' | 'secondary';

export interface SwipeProps {
    label?: string;
    confirmedLabel?: string;
    loadingLabel?: string;
    size?: SwipeSize;
    variant?: SwipeVariant;
    threshold?: number;
    autoReset?: boolean | number;
    loading?: boolean;
    disabled?: boolean;
    onConfirm?: () => void | Promise<void>;
    className?: string;
}

const SWIPE_SIZES: Record<SwipeSize, { track: string; thumb: string; text: string }> = {
    xs: { track: 'h-9 rounded-lg', thumb: 'size-7 rounded-md', text: 'text-xs' },
    sm: { track: 'h-10 rounded-lg', thumb: 'size-8 rounded-md', text: 'text-xs' },
    md: { track: 'h-12 rounded-xl', thumb: 'size-10 rounded-lg', text: 'text-sm' },
    lg: { track: 'h-14 rounded-xl', thumb: 'size-12 rounded-lg', text: 'text-sm' },
    xl: { track: 'h-16 rounded-2xl', thumb: 'size-14 rounded-xl', text: 'text-base' },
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
    label = 'Slide to confirm',
    confirmedLabel = 'Confirmed',
    loadingLabel = 'Processing...',
    size = 'md',
    variant = 'primary',
    threshold = 0.85,
    autoReset = false,
    loading = false,
    disabled = false,
    onConfirm,
    className,
}: SwipeProps) {
    const trackRef = React.useRef<HTMLDivElement | null>(null);
    const [progress, setProgress] = React.useState(0);
    const [confirmed, setConfirmed] = React.useState(false);
    const [dragging, setDragging] = React.useState(false);
    const startXRef = React.useRef(0);
    const isPill = typeof className === 'string' && className.includes('rounded-full');
    const sc = SWIPE_SIZES[size] ?? SWIPE_SIZES.md;
    const vc = SWIPE_VARIANTS[variant] ?? SWIPE_VARIANTS.primary;

    React.useEffect(() => {
        if (!confirmed || !autoReset) return;
        const delay = typeof autoReset === 'number' ? autoReset : 1800;
        const t = window.setTimeout(() => {
            setConfirmed(false);
            setProgress(0);
        }, delay);
        return () => window.clearTimeout(t);
    }, [autoReset, confirmed]);

    const complete = React.useCallback(() => {
        if (disabled || loading || confirmed) return;
        setProgress(1);
        setConfirmed(true);
        void onConfirm?.();
    }, [confirmed, disabled, loading, onConfirm]);

    const maxOffset = () => {
        const track = trackRef.current;
        if (!track) return 200;
        return Math.max(40, track.clientWidth - (track.clientHeight - 8) - 8);
    };

    const offsetPx = progress * maxOffset();

    return (
        <div
            ref={trackRef}
            className={cn(
                'vibe-swipe relative w-full max-w-sm border border-border bg-muted/50 select-none overflow-hidden flex items-center p-1 transition-opacity',
                sc.track,
                disabled && 'opacity-50 pointer-events-none',
                className,
            )}
        >
            <div
                aria-hidden="true"
                className={cn('vibe-swipe-fill absolute inset-y-0 left-0 transition-[width]', !dragging && 'duration-200', vc.fill, isPill && 'rounded-full')}
                style={{ width: confirmed ? '100%' : `${Math.round(progress * 100)}%` }}
            />

            <span className={cn('relative z-10 w-full text-center font-medium pointer-events-none text-foreground/80', sc.text)}>
                {loading ? loadingLabel : confirmed ? confirmedLabel : label}
            </span>

            <button
                type="button"
                role="slider"
                aria-label={label}
                aria-valuemin={0}
                aria-valuemax={100}
                aria-valuenow={Math.round(progress * 100)}
                disabled={disabled || loading}
                onPointerDown={(e) => {
                    if (disabled || loading || confirmed) return;
                    e.currentTarget.setPointerCapture(e.pointerId);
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
                        complete();
                    }
                }}
                onPointerUp={() => {
                    if (!dragging) return;
                    setDragging(false);
                    if (progress < threshold) setProgress(0);
                }}
                onKeyDown={(e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        complete();
                    }
                }}
                style={{ transform: `translateX(${confirmed ? maxOffset() : offsetPx}px)` }}
                className={cn(
                    'relative z-20 inline-flex shrink-0 items-center justify-center shadow-xs cursor-grab active:cursor-grabbing focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                    !dragging && 'transition-transform duration-200',
                    sc.thumb,
                    isPill && 'rounded-full',
                    vc.thumb,
                )}
            >
                {confirmed ? '✓' : '→'}
            </button>
        </div>
    );
}
