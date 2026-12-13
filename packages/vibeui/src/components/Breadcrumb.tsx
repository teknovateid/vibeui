import * as React from 'react';
import { cn } from '../lib/cn';

export type BreadcrumbSeparatorType = 'chevron' | 'slash' | 'arrow' | 'dot' | '>' | '/' | '->' | '•';

export interface BreadcrumbItemData {
    label: React.ReactNode;
    href?: string;
    current?: boolean;
    active?: boolean;
}

export interface BreadcrumbProps extends Omit<React.HTMLAttributes<HTMLElement>, 'title'> {
    items?: BreadcrumbItemData[];
    separator?: BreadcrumbSeparatorType | React.ReactNode;
    maxItems?: number;
    homeHref?: string;
    homeLabel?: React.ReactNode;
    showHome?: boolean;
    title?: boolean | React.ReactNode;
    titleTag?: 'h1' | 'h2' | 'h3' | 'h4' | 'span' | 'div';
    titleClassName?: string;
    appName?: string;
    actions?: React.ReactNode;
    wrap?: boolean;
    auto?: boolean;
    pathname?: string;
    routeLabels?: Record<string, string>;
    hideNumericIds?: boolean;
    renderLink?: (item: BreadcrumbItemData, className: string) => React.ReactNode;
}

interface BreadcrumbContextValue {
    separator: BreadcrumbSeparatorType | React.ReactNode;
    renderLink?: BreadcrumbProps['renderLink'];
}

const BreadcrumbContext = React.createContext<BreadcrumbContextValue>({
    separator: 'chevron',
});

function renderSeparatorIcon(separator: BreadcrumbSeparatorType | React.ReactNode): React.ReactNode {
    if (React.isValidElement(separator)) return separator;
    if (separator === 'slash' || separator === '/') {
        return (
            <svg className="size-3.5 rtl:-scale-x-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="M16 4 8 20" />
            </svg>
        );
    }
    if (separator === 'arrow' || separator === '->') {
        return (
            <svg className="size-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="M4 12h16m0 0-6-6m6 6-6 6" />
            </svg>
        );
    }
    if (separator === 'dot' || separator === '•') {
        return (
            <svg className="size-1.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <circle cx="12" cy="12" r="4" />
            </svg>
        );
    }
    if (separator === 'chevron' || separator === '>') {
        return (
            <svg className="size-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="m9 5 7 7-7 7" />
            </svg>
        );
    }
    return <span className="text-xs select-none leading-none">{separator}</span>;
}

function isNumericOrUuidSegment(segment: string): boolean {
    if (/^\d+$/.test(segment)) return true;
    return /^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i.test(segment);
}

function headlineSegment(segment: string): string {
    return segment
        .replace(/[-_]+/g, ' ')
        .trim()
        .replace(/\b\w/g, (c) => c.toUpperCase());
}

export interface BreadcrumbItemProps extends React.LiHTMLAttributes<HTMLLIElement> {
    href?: string;
    active?: boolean;
    current?: boolean;
    separator?: BreadcrumbSeparatorType | React.ReactNode;
    wrapperClassName?: string;
    renderLink?: BreadcrumbProps['renderLink'];
}

export const BreadcrumbItem = React.forwardRef<HTMLLIElement, BreadcrumbItemProps>(function BreadcrumbItem(
    {
        href,
        active = false,
        current,
        separator,
        wrapperClassName,
        renderLink,
        className,
        children,
        ...props
    },
    ref,
) {
    const ctx = React.useContext(BreadcrumbContext);
    const resolvedSeparator = separator ?? ctx.separator;
    const isCurrent = Boolean(current ?? active);
    const linkRenderer = renderLink ?? ctx.renderLink;

    const linkClasses = cn(
        'vibe-breadcrumb-link relative inline-flex items-center gap-1.5 transition-colors hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:z-1 rounded',
        isCurrent ? 'text-foreground font-semibold is-active forced-colors:underline' : 'text-muted-foreground hover:underline underline-offset-4',
        className,
    );

    const spanClasses = cn(
        'vibe-breadcrumb-link inline-flex items-center gap-1.5',
        isCurrent ? 'text-foreground font-semibold is-active forced-colors:underline' : 'text-muted-foreground',
        className,
    );

    return (
        <li
            ref={ref}
            className={cn(
                'vibe-breadcrumb-item inline-flex items-center gap-2 sm:gap-2.5 group shrink-0 whitespace-nowrap',
                wrapperClassName,
            )}
            {...props}
        >
            <span
                aria-hidden="true"
                className="vibe-breadcrumb-separator text-muted-foreground/60 shrink-0 group-first:hidden flex items-center justify-center"
            >
                {renderSeparatorIcon(resolvedSeparator)}
            </span>

            {href ? (
                linkRenderer ? (
                    linkRenderer({ label: children, href, current: isCurrent }, linkClasses)
                ) : (
                    <a href={href} aria-current={isCurrent ? 'page' : undefined} className={linkClasses}>
                        {children}
                    </a>
                )
            ) : (
                <span aria-current={isCurrent ? 'page' : undefined} className={spanClasses}>
                    {children}
                </span>
            )}
        </li>
    );
});

export const Breadcrumb = React.forwardRef<HTMLElement, BreadcrumbProps>(function Breadcrumb(
    {
        items = [],
        separator = 'chevron',
        maxItems,
        homeHref = '/',
        homeLabel = 'Home',
        showHome,
        title,
        titleTag,
        titleClassName,
        appName = 'App',
        actions,
        wrap = false,
        auto = false,
        pathname,
        routeLabels = {},
        hideNumericIds = false,
        renderLink,
        className,
        children,
        'aria-label': ariaLabel,
        ...props
    },
    ref,
) {
    const autoItems = React.useMemo<BreadcrumbItemData[]>(() => {
        if (!auto || React.Children.count(children) > 0 || items.length > 0) return items;
        const resolvedPath =
            pathname ?? (typeof window !== 'undefined' ? window.location.pathname : '/');
        const segments = resolvedPath.split('/').filter(Boolean);
        const list: BreadcrumbItemData[] = [
            {
                label: homeLabel,
                href: segments.length === 0 ? undefined : homeHref,
                current: segments.length === 0,
            },
        ];

        const visible: Array<{ label: string; href: string }> = [];
        let acc = '';
        for (const seg of segments) {
            acc += `/${seg}`;
            if (hideNumericIds && isNumericOrUuidSegment(seg)) continue;
            const custom = routeLabels[seg] ?? routeLabels[acc.slice(1)] ?? routeLabels[acc];
            visible.push({
                label: custom ?? headlineSegment(seg),
                href: acc,
            });
        }

        visible.forEach((entry, idx) => {
            const isLast = idx === visible.length - 1;
            list.push({
                label: entry.label,
                href: isLast ? undefined : entry.href,
                current: isLast,
            });
        });

        return list;
    }, [auto, children, hideNumericIds, homeHref, homeLabel, items, pathname, routeLabels]);

    const visibleItems = React.useMemo(() => {
        if (!maxItems || autoItems.length <= maxItems || maxItems < 3) return autoItems;
        return [
            autoItems[0],
            { label: '…', href: undefined, current: false },
            ...autoItems.slice(-(maxItems - 2)),
        ];
    }, [autoItems, maxItems]);

    const hasChildren = React.Children.count(children) > 0;
    const hasItems = hasChildren || visibleItems.length > 0;
    const shouldShowHome = showHome ?? (!auto && !hasChildren);
    const resolvedTitle = title === true ? appName : title;

    const navElement = hasItems ? (
        <nav
            ref={!resolvedTitle ? ref : undefined}
            aria-label={ariaLabel ?? 'Breadcrumb'}
            className={cn(
                'flex flex-col gap-1.5 text-sm font-medium text-muted-foreground min-w-0',
                !resolvedTitle && cn('vibe-breadcrumb inline-flex', className),
            )}
            {...(!resolvedTitle ? props : undefined)}
        >
            {resolvedTitle ? (() => {
                const Tag = titleTag ?? 'h2';
                return (
                    <Tag className={cn('text-xl md:text-2xl font-bold text-foreground leading-tight', titleClassName)}>
                        {resolvedTitle}
                    </Tag>
                );
            })() : null}

            <ol
                className={cn(
                    'vibe-breadcrumb-list flex items-center gap-2 sm:gap-2.5 min-w-0 list-none p-0 m-0',
                    wrap ? 'flex-wrap' : 'flex-nowrap overflow-x-auto hide-scroll',
                )}
            >
                {shouldShowHome && !hasChildren ? (
                    <li className="vibe-breadcrumb-item inline-flex items-center gap-2 sm:gap-2.5 group shrink-0">
                        {renderLink ? (
                            renderLink(
                                { label: homeLabel, href: homeHref },
                                'relative inline-flex items-center text-muted-foreground hover:text-foreground transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:z-1 rounded',
                            )
                        ) : (
                            <a
                                href={homeHref}
                                aria-label={typeof homeLabel === 'string' ? homeLabel : 'Home'}
                                className="relative inline-flex items-center text-muted-foreground hover:text-foreground transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:z-1 rounded"
                            >
                                <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
                                    <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                    <polyline points="9 22 9 12 15 12 15 22" />
                                </svg>
                            </a>
                        )}
                    </li>
                ) : null}

                {visibleItems.map((item, idx) => {
                    const isLast = item.current ?? item.active ?? idx === visibleItems.length - 1;
                    return (
                        <BreadcrumbItem
                            key={idx}
                            href={item.href}
                            current={isLast}
                            separator={separator}
                            renderLink={renderLink}
                        >
                            {item.label}
                        </BreadcrumbItem>
                    );
                })}

                {children}
            </ol>
        </nav>
    ) : null;

    if (resolvedTitle && !hasItems) {
        const Tag = titleTag ?? 'span';
        const titleNode = React.createElement(
            Tag,
            {
                ...(!actions ? { ref, ...props } : undefined),
                className: cn('vibe-breadcrumb text-xl md:text-2xl font-bold text-foreground leading-none inline-flex items-center min-w-0', titleClassName, !actions && className),
            },
            resolvedTitle,
        );
        if (actions) {
            return (
                <div ref={ref as React.Ref<HTMLDivElement>} className={cn('vibe-breadcrumb flex items-center justify-between w-full gap-4', className)} {...props}>
                    {titleNode}
                    <div className="shrink-0">{actions}</div>
                </div>
            );
        }
        return titleNode;
    }

    if (!navElement) return null;

    if (resolvedTitle) {
        return (
            <BreadcrumbContext.Provider value={{ separator, renderLink }}>
                <div ref={ref as React.Ref<HTMLDivElement>} className={cn('vibe-breadcrumb flex flex-wrap gap-4 items-center justify-between w-full', className)} {...props}>
                    {navElement}
                    {actions ? <div className="shrink-0">{actions}</div> : null}
                </div>
            </BreadcrumbContext.Provider>
        );
    }

    return <BreadcrumbContext.Provider value={{ separator, renderLink }}>{navElement}</BreadcrumbContext.Provider>;
});

BreadcrumbItem.displayName = 'BreadcrumbItem';
Breadcrumb.displayName = 'Breadcrumb';
