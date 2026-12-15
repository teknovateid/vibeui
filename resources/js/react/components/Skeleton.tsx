import * as React from 'react';
import { cn } from '../lib/cn';

export type SkeletonVariant = 'text' | 'circle' | 'avatar' | 'rect' | 'card' | 'button';

export interface SkeletonProps extends React.HTMLAttributes<HTMLDivElement> {
    variant?: SkeletonVariant;
    lines?: number;
    width?: string;
    height?: string;
    rounded?: string;
    animated?: boolean;
    loading?: boolean;
    label?: string;
    children?: React.ReactNode;
    ref?: React.Ref<HTMLDivElement>;
}

const DEFAULT_ROUNDED: Record<SkeletonVariant, string> = {
    text: 'rounded-md',
    circle: 'rounded-full',
    avatar: 'rounded-full',
    rect: 'rounded-md',
    card: 'rounded-xl',
    button: 'rounded-lg',
};

const SHAPE_DEFAULTS: Record<Exclude<SkeletonVariant, 'card'>, string> = {
    text: 'h-4 w-full',
    circle: 'size-10',
    avatar: 'size-10',
    rect: 'h-24 w-full',
    button: 'h-9 w-24',
};

const BLOCK_CONTAINER_TAGS = new Set([
    'div',
    'section',
    'article',
    'header',
    'footer',
    'aside',
    'main',
    'ul',
    'ol',
    'li',
    'form',
    'table',
    'blockquote',
]);

const BLOCK_TEXT_TAGS = new Set(['p', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6']);

const INLINE_PHRASING_TAGS = new Set([
    'span',
    'a',
    'strong',
    'em',
    'code',
    'small',
    'label',
    'time',
    'abbr',
    'b',
    'i',
    'u',
]);

function inferWrapperLayout(
    children: React.ReactNode,
    variant: SkeletonVariant,
    className?: string,
): { inlineHost: boolean; fitWidth: boolean; wrapperLayoutClass: string; innerLayoutClass: string } {
    const childEl = React.isValidElement<{ className?: string }>(children) ? children : null;
    const tag = childEl && typeof childEl.type === 'string' ? childEl.type : null;
    const childCls = childEl && typeof childEl.props?.className === 'string' ? childEl.props.className : '';
    const tokens = `${childCls} ${className ?? ''}`.trim().split(/\s+/);
    const wantsFullWidth = tokens.includes('w-full') || tokens.includes('flex-1');

    if (
        variant === 'card' ||
        wantsFullWidth ||
        (tag !== null && BLOCK_CONTAINER_TAGS.has(tag))
    ) {
        return {
            inlineHost: false,
            fitWidth: false,
            wrapperLayoutClass: 'flex flex-col min-w-0 w-full max-w-full',
            innerLayoutClass: 'flex flex-col min-w-0 w-full',
        };
    }

    if (tag !== null && BLOCK_TEXT_TAGS.has(tag)) {
        return {
            inlineHost: false,
            fitWidth: true,
            wrapperLayoutClass: 'flex flex-col min-w-0 w-fit max-w-full',
            innerLayoutClass: 'flex flex-col min-w-0 max-w-full',
        };
    }

    const inlineHost =
        typeof children === 'string' ||
        typeof children === 'number' ||
        (tag !== null && INLINE_PHRASING_TAGS.has(tag));

    return {
        inlineHost,
        fitWidth: true,
        wrapperLayoutClass: cn('inline-flex min-w-0 w-fit max-w-full', inlineHost && 'align-middle'),
        innerLayoutClass: inlineHost ? 'inline-flex min-w-0 max-w-full' : 'flex flex-col min-w-0 max-w-full',
    };
}

function renderSkeletonLineBars(
    lineCount: number,
    roundedClass: string,
    heightClass: string,
    inline = false,
) {
    const BarTag = inline ? 'span' : 'div';
    return Array.from({ length: lineCount }, (_, idx) => {
        const lineWidth = idx === lineCount - 1 ? 'w-2/3' : idx % 2 === 1 ? 'w-11/12' : 'w-full';
        return (
            <BarTag
                key={idx}
                aria-hidden={inline ? undefined : 'true'}
                className={cn('vibe-skeleton-item', heightClass, lineWidth, roundedClass)}
            />
        );
    });
}

export function Skeleton({
    variant = 'text',
    lines = 1,
    width,
    height,
    rounded,
    animated = true,
    loading,
    label,
    ref,
    style,
    className,
    children,
    'aria-label': ariaLabel,
    ...props
}: SkeletonProps) {
    const isLoading = loading ?? true;
    const hasChildren = children !== undefined && children !== null && typeof children !== 'boolean';
    const lineCount = Math.max(1, Math.floor(lines));
    const animClass = animated ? 'vibe-skeleton-animated' : '';
    const roundedClass = rounded ?? DEFAULT_ROUNDED[variant] ?? 'rounded-md';
    const resolvedLabel = ariaLabel ?? label;
    const mergedStyle: React.CSSProperties | undefined =
        width !== undefined || height !== undefined || style !== undefined
            ? { ...(width !== undefined ? { width } : {}), ...(height !== undefined ? { height } : {}), ...style }
            : undefined;

    if (hasChildren) {
        const { inlineHost, fitWidth, wrapperLayoutClass, innerLayoutClass } = inferWrapperLayout(
            children,
            variant,
            className,
        );
        const HostTag = inlineHost ? 'span' : 'div';
        const ContentTag = inlineHost ? 'span' : 'div';

        return (
            <HostTag
                ref={ref as React.Ref<HTMLDivElement & HTMLSpanElement>}
                aria-busy={isLoading ? 'true' : undefined}
                role={isLoading && resolvedLabel ? 'status' : undefined}
                aria-label={isLoading ? resolvedLabel : undefined}
                style={mergedStyle}
                className={cn(
                    'relative',
                    wrapperLayoutClass,
                    fitWidth && 'vibe-skeleton-fit',
                    roundedClass,
                    isLoading && cn('vibe-skeleton', animClass),
                    className,
                )}
                {...(props as React.HTMLAttributes<HTMLElement>)}
            >
                <ContentTag
                    key="content"
                    aria-hidden={isLoading ? 'true' : undefined}
                    inert={isLoading || undefined}
                    className={cn(
                        innerLayoutClass,
                        isLoading && 'invisible pointer-events-none select-none',
                    )}
                >
                    {children}
                </ContentTag>
                {isLoading ? (
                    lineCount > 1 ? (
                        <span
                            key="overlay"
                            aria-hidden="true"
                            className="pointer-events-none absolute inset-0 flex flex-col justify-evenly py-0.5"
                        >
                            {renderSkeletonLineBars(lineCount, roundedClass, 'h-3', true)}
                        </span>
                    ) : (
                        <span
                            key="overlay"
                            aria-hidden="true"
                            className={cn(
                                'vibe-skeleton-item pointer-events-none absolute inset-0',
                                roundedClass,
                            )}
                        />
                    )
                ) : null}
            </HostTag>
        );
    }

    if (!isLoading) {
        return null;
    }

    if (variant === 'card') {
        return (
            <div
                ref={ref}
                aria-busy="true"
                role={resolvedLabel ? 'status' : undefined}
                aria-label={resolvedLabel}
                style={mergedStyle}
                className={cn(
                    'vibe-skeleton vibe-skeleton-card bg-card border border-border rounded-xl p-4 space-y-3',
                    animClass,
                    className,
                )}
                {...props}
            >
                <div className="flex items-center gap-3" aria-hidden="true">
                    <div className="vibe-skeleton-item size-10 rounded-full shrink-0" />
                    <div className="flex-1 space-y-2">
                        <div className="vibe-skeleton-item h-3.5 w-1/2 rounded-md" />
                        <div className="vibe-skeleton-item h-3 w-1/3 rounded-md" />
                    </div>
                </div>
                <div className="space-y-2 pt-1" aria-hidden="true">
                    <div className="vibe-skeleton-item h-3 w-full rounded-md" />
                    <div className="vibe-skeleton-item h-3 w-11/12 rounded-md" />
                    <div className="vibe-skeleton-item h-3 w-2/3 rounded-md" />
                </div>
            </div>
        );
    }

    if (variant === 'text' && lineCount > 1) {
        return (
            <div
                ref={ref}
                aria-busy="true"
                role={resolvedLabel ? 'status' : undefined}
                aria-label={resolvedLabel}
                style={mergedStyle}
                className={cn('vibe-skeleton flex flex-col gap-2 w-full', animClass, className)}
                {...props}
            >
                {renderSkeletonLineBars(lineCount, roundedClass, 'h-3.5')}
            </div>
        );
    }

    return (
        <div
            ref={ref}
            {...(resolvedLabel
                ? { role: 'status', 'aria-busy': true, 'aria-label': resolvedLabel }
                : { 'aria-hidden': true })}
            style={mergedStyle}
            className={cn(
                'vibe-skeleton vibe-skeleton-item',
                SHAPE_DEFAULTS[variant],
                roundedClass,
                animClass,
                className,
            )}
            {...props}
        />
    );
}
