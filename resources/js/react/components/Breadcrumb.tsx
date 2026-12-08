import * as React from 'react';
import { cn } from '../lib/cn';

export type BreadcrumbSeparatorType = 'chevron' | 'slash' | 'arrow' | 'dot';

export interface BreadcrumbItemData {
    label: React.ReactNode;
    href?: string;
    current?: boolean;
}

export interface BreadcrumbProps extends React.HTMLAttributes<HTMLElement> {
    items?: BreadcrumbItemData[];
    separator?: BreadcrumbSeparatorType;
    maxItems?: number;
    homeHref?: string;
    showHome?: boolean;
}

const SEPARATORS: Record<BreadcrumbSeparatorType, string> = {
    chevron: '›',
    slash: '/',
    arrow: '→',
    dot: '•',
};

export function Breadcrumb({
    items = [],
    separator = 'chevron',
    maxItems,
    homeHref = '/',
    showHome = true,
    className,
    children,
    ...props
}: BreadcrumbProps) {
    const visibleItems = React.useMemo(() => {
        if (!maxItems || items.length <= maxItems || maxItems < 3) return items;
        return [
            items[0],
            { label: '…', href: undefined, current: false },
            ...items.slice(-(maxItems - 2)),
        ];
    }, [items, maxItems]);

    const sepGlyph = SEPARATORS[separator] ?? SEPARATORS.chevron;

    return (
        <nav aria-label="Breadcrumbs" className={cn('vibe-breadcrumb', className)} {...props}>
            <ol className="flex flex-wrap items-center gap-1.5 text-xs sm:text-sm text-muted-foreground list-none p-0 m-0">
                {showHome ? (
                    <li className="inline-flex items-center">
                        <a
                            href={homeHref}
                            aria-label="Home"
                            className="inline-flex items-center text-muted-foreground hover:text-foreground transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded"
                        >
                            <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
                                <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                <polyline points="9 22 9 12 15 12 15 22" />
                            </svg>
                        </a>
                    </li>
                ) : null}

                {visibleItems.map((item, idx) => {
                    const isLast = item.current ?? idx === visibleItems.length - 1;
                    return (
                        <li key={idx} className="inline-flex items-center gap-1.5">
                            {(showHome || idx > 0) ? (
                                <span aria-hidden="true" className="text-muted-foreground/60 select-none">
                                    {sepGlyph}
                                </span>
                            ) : null}

                            {item.href ? (
                                <a
                                    href={item.href}
                                    aria-current={isLast ? 'page' : undefined}
                                    className={cn(
                                        'transition-colors rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                                        isLast
                                            ? 'font-semibold text-foreground'
                                            : 'text-muted-foreground hover:text-foreground hover:underline underline-offset-4',
                                    )}
                                >
                                    {item.label}
                                </a>
                            ) : (
                                <span
                                    aria-current={isLast ? 'page' : undefined}
                                    className={cn(isLast ? 'font-semibold text-foreground' : 'text-muted-foreground')}
                                >
                                    {item.label}
                                </span>
                            )}
                        </li>
                    );
                })}

                {children}
            </ol>
        </nav>
    );
}
