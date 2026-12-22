import * as React from 'react';
import { cn } from '../lib/cn';
import { canAnimateElement, hasWaapiSupport, playManagedMotion, VibeMotion } from '../lib/motion';

export type StatVariant = 'default' | 'outline' | 'flat' | 'muted' | 'elevated';
export type StatTrend = 'up' | 'down' | 'neutral' | 'positive' | 'negative' | 'success' | 'destructive';

export interface StatProps extends Omit<React.HTMLAttributes<HTMLElement>, 'title'> {
    label?: React.ReactNode;
    title?: React.ReactNode;
    value?: React.ReactNode;
    change?: React.ReactNode;
    trend?: StatTrend;
    description?: React.ReactNode;
    icon?: React.ReactNode;
    variant?: StatVariant;
    animation?: boolean | 'auto';
    href?: string;
    target?: string;
    rel?: string;
    ref?: React.Ref<HTMLAnchorElement | HTMLDivElement>;
    renderAnchor?: (props: React.AnchorHTMLAttributes<HTMLAnchorElement> & { children: React.ReactNode }) => React.ReactNode;
}

const STAT_VARIANTS: Record<StatVariant, string> = {
    default: 'bg-card border border-border shadow-2xs',
    outline: 'bg-transparent border border-border shadow-none',
    flat: 'bg-muted/50 border border-transparent shadow-none',
    muted: 'bg-muted/50 border border-transparent shadow-none',
    elevated: 'bg-card border border-border/80 shadow-md',
};

function resolveTrendStyle(trend: StatTrend): { className: string; dir: 'up' | 'down' | 'neutral' } {
    if (trend === 'up' || trend === 'positive' || trend === 'success') {
        return { className: 'bg-success/10 text-success border-success/20', dir: 'up' };
    }
    if (trend === 'down' || trend === 'negative' || trend === 'destructive') {
        return { className: 'bg-destructive/10 text-destructive border-destructive/20', dir: 'down' };
    }
    return { className: 'bg-muted text-muted-foreground border-border/60', dir: 'neutral' };
}

export function Stat({
    label,
    title,
    value,
    change,
    trend = 'neutral',
    description,
    icon,
    variant = 'default',
    animation = 'auto',
    href,
    target,
    rel,
    ref,
    renderAnchor,
    className,
    children,
    ...props
}: StatProps) {
    const displayLabel = label ?? title;
    const trendStyle = resolveTrendStyle(trend);
    const hasChange = change !== undefined && change !== null;
    const hasDescription = description !== undefined && description !== null && description !== '';
    const rootRef = React.useRef<HTMLElement | null>(null);
    const valueRef = React.useRef<HTMLDivElement | null>(null);
    const iconRef = React.useRef<HTMLDivElement | null>(null);
    const trendRef = React.useRef<HTMLSpanElement | null>(null);

    React.useEffect(() => {
        const root = rootRef.current;
        if (!root || !canAnimateElement(animation) || !hasWaapiSupport()) return;
        let stopReveal: (() => void) | undefined;
        let countCtrl: { stop?: () => void } | null = null;
        let iconCtrl: { stop?: () => void } | null = null;
        let trendCtrl: { stop?: () => void } | null = null;

        stopReveal = VibeMotion.onReveal(root, () => {
            const v = valueRef.current;
            if (v && /\d/.test(v.textContent ?? '')) {
                countCtrl = VibeMotion.countTo(v);
            }
            if (iconRef.current) {
                iconCtrl = playManagedMotion(
                    iconRef.current,
                    { scale: [0.82, 1.06, 1] },
                    { ease: 'bouncy', duration: 0.45 },
                );
            }
            if (trendRef.current) {
                trendCtrl = playManagedMotion(
                    trendRef.current,
                    { opacity: [0.001, 1], y: [4, 0] },
                    { duration: 0.3, ease: 'outExpo', delay: 0.12 },
                );
            }
        });

        return () => {
            stopReveal?.();
            countCtrl?.stop?.();
            iconCtrl?.stop?.();
            trendCtrl?.stop?.();
        };
    }, [animation, value]);

    const content = (
        <>
            <div className="flex items-start justify-between gap-3">
                <div className="min-w-0 space-y-1">
                    {displayLabel ? (
                        <p className="vibe-stat-label text-xs sm:text-sm font-medium text-muted-foreground truncate">
                            {displayLabel}
                        </p>
                    ) : null}
                    {value !== undefined && value !== null ? (
                        <div ref={valueRef} className="vibe-stat-value text-2xl sm:text-3xl font-bold tracking-tight text-foreground tabular-nums">
                            {value}
                        </div>
                    ) : null}
                </div>
                {icon ? (
                    <div
                        ref={iconRef}
                        className="vibe-stat-icon shrink-0 size-10 rounded-lg bg-muted/70 text-muted-foreground border border-border/60 flex items-center justify-center [&>svg]:size-5"
                        aria-hidden="true"
                    >
                        {icon}
                    </div>
                ) : null}
            </div>

            {hasChange || hasDescription ? (
                <div className="vibe-stat-meta flex flex-wrap items-center gap-2 text-xs">
                    {hasChange ? (
                        <span
                            ref={trendRef}
                            className={cn(
                                'vibe-stat-trend inline-flex items-center gap-1 rounded-full border px-2 py-0.5 font-medium tabular-nums',
                                trendStyle.className,
                            )}
                        >
                            {trendStyle.dir === 'up' ? (
                                <svg className="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <path d="m7 17 10-10" />
                                    <path d="M7 7h10v10" />
                                </svg>
                            ) : trendStyle.dir === 'down' ? (
                                <svg className="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <path d="m7 7 10 10" />
                                    <path d="M17 7v10H7" />
                                </svg>
                            ) : null}
                            <span>{change}</span>
                        </span>
                    ) : null}
                    {hasDescription ? <span className="vibe-stat-description text-muted-foreground">{description}</span> : null}
                </div>
            ) : null}

            {children ? <div className="vibe-stat-extra pt-1">{children}</div> : null}
        </>
    );

    const classes = cn(
        'vibe-stat flex flex-col gap-3 rounded-xl p-4 sm:p-5 text-card-foreground transition-colors',
        STAT_VARIANTS[variant] ?? STAT_VARIANTS.default,
        href && 'hover:border-primary/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background',
        className,
    );

    if (href) {
        const anchorProps: React.AnchorHTMLAttributes<HTMLAnchorElement> = {
            ...(props as React.AnchorHTMLAttributes<HTMLAnchorElement>),
            href,
            ...(target !== undefined ? { target } : {}),
            ...(rel !== undefined ? { rel } : {}),
            className: classes,
        };
        if (renderAnchor) {
            return <>{renderAnchor({ ...anchorProps, children: content })}</>;
        }
        return (
            <a
                ref={(node) => {
                    rootRef.current = node;
                    if (typeof ref === 'function') ref(node);
                    else if (ref && typeof ref === 'object') (ref as React.MutableRefObject<HTMLAnchorElement | HTMLDivElement | null>).current = node;
                }}
                {...anchorProps}
            >
                {content}
            </a>
        );
    }

    return (
        <div
            ref={(node) => {
                rootRef.current = node;
                if (typeof ref === 'function') ref(node);
                else if (ref && typeof ref === 'object') (ref as React.MutableRefObject<HTMLAnchorElement | HTMLDivElement | null>).current = node;
            }}
            className={classes}
            {...(props as React.HTMLAttributes<HTMLDivElement>)}
        >
            {content}
        </div>
    );
}

