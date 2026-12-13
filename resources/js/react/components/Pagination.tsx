import * as React from 'react';
import { cn } from '../lib/cn';
import { Button } from './Button';

export type PaginationMode = 'standard' | 'simple' | 'cursor';

export interface PaginationProps extends React.HTMLAttributes<HTMLDivElement> {
    currentPage: number;
    lastPage?: number;
    total?: number;
    perPage?: number;
    from?: number;
    to?: number;
    mode?: PaginationMode;
    hasMorePages?: boolean;
    hasPrevPage?: boolean;
    maxVisible?: number;
    scrollTo?: string | false;
    labels?: {
        navigation?: string;
        showing?: string;
        to?: string;
        of?: string;
        results?: string;
        previous?: string;
        next?: string;
        gotoPage?: string;
    };
    onPageChange?: (page: number) => void;
    onPrevious?: () => void;
    onNext?: () => void;
}

function buildPageWindow(current: number, last: number, maxVisible = 7): Array<number | '...'> {
    if (last <= maxVisible) {
        return Array.from({ length: last }, (_, i) => i + 1);
    }
    const items: Array<number | '...'> = [1];
    const side = Math.max(1, Math.floor((maxVisible - 3) / 2));
    const start = Math.max(2, current - side);
    const end = Math.min(last - 1, current + side);

    if (start > 2) items.push('...');
    for (let p = start; p <= end; p++) items.push(p);
    if (end < last - 1) items.push('...');
    if (last > 1) items.push(last);
    return items;
}

export const Pagination = React.forwardRef<HTMLDivElement, PaginationProps>(function Pagination(
    {
        currentPage,
        lastPage = 1,
        total,
        perPage = 15,
        from: fromProp,
        to: toProp,
        mode = 'standard',
        hasMorePages,
        hasPrevPage,
        maxVisible = 7,
        scrollTo = false,
        labels,
        onPageChange,
        onPrevious,
        onNext,
        className,
        ...props
    },
    ref,
) {
    const resolvedHasMore = hasMorePages ?? currentPage < lastPage;
    const resolvedHasPrev = hasPrevPage ?? currentPage > 1;
    const isSimpleOrCursor = mode === 'simple' || mode === 'cursor';

    if (lastPage <= 1 && !resolvedHasMore && !resolvedHasPrev && total === undefined) {
        return null;
    }

    const from = fromProp ?? (total === 0 ? 0 : (currentPage - 1) * perPage + 1);
    const to = toProp ?? (total !== undefined ? Math.min(currentPage * perPage, total) : currentPage * perPage);

    const scrollIfNeeded = (el: HTMLElement) => {
        if (!scrollTo || typeof document === 'undefined') return;
        const target = el.closest(scrollTo) || document.querySelector(scrollTo);
        const prefersReduced =
            typeof window !== 'undefined' &&
            typeof window.matchMedia === 'function' &&
            window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        target?.scrollIntoView?.({ behavior: prefersReduced ? 'auto' : 'smooth', block: 'start' });
    };

    const goPage = (page: number, el: HTMLElement) => {
        onPageChange?.(page);
        scrollIfNeeded(el);
    };

    const prevText = labels?.previous ?? 'Previous';
    const nextText = labels?.next ?? 'Next';
    const elements = isSimpleOrCursor ? [] : buildPageWindow(currentPage, Math.max(1, lastPage), maxVisible);

    return (
        <div ref={ref} className={cn('vibe-pagination w-full', className)} {...props}>
            <nav role="navigation" aria-label={labels?.navigation ?? 'Pagination Navigation'} className="flex items-center justify-between gap-4">
                <div className="flex justify-between flex-1 sm:hidden gap-2">
                    <Button
                        size="sm"
                        variant="secondary"
                        disabled={!resolvedHasPrev}
                        onClick={(e) => {
                            if (onPrevious) onPrevious();
                            else goPage(Math.max(1, currentPage - 1), e.currentTarget);
                        }}
                    >
                        {prevText}
                    </Button>
                    <Button
                        size="sm"
                        variant="secondary"
                        disabled={!resolvedHasMore}
                        onClick={(e) => {
                            if (onNext) onNext();
                            else goPage(currentPage + 1, e.currentTarget);
                        }}
                    >
                        {nextText}
                    </Button>
                </div>

                <div className="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between gap-4">
                    <p className="text-sm text-muted-foreground">
                        {isSimpleOrCursor ? (
                            total !== undefined ? (
                                <>
                                    <span>{labels?.showing ?? 'Showing'}</span>{' '}
                                    <span className="font-medium text-foreground">{from}</span>{' '}
                                    <span>{labels?.to ?? 'to'}</span>{' '}
                                    <span className="font-medium text-foreground">{to}</span>
                                </>
                            ) : (
                                <span>Page {currentPage}</span>
                            )
                        ) : (
                            total !== undefined && (
                                <>
                                    <span>{labels?.showing ?? 'Showing'}</span>{' '}
                                    <span className="font-medium text-foreground">{from}</span>{' '}
                                    <span>{labels?.to ?? 'to'}</span>{' '}
                                    <span className="font-medium text-foreground">{to}</span>{' '}
                                    <span>{labels?.of ?? 'of'}</span>{' '}
                                    <span className="font-medium text-foreground">{total}</span>{' '}
                                    <span>{labels?.results ?? 'results'}</span>
                                </>
                            )
                        )}
                    </p>

                    <span className="relative z-0 inline-flex rtl:flex-row-reverse gap-1.5 items-center">
                        <Button
                            size="icon-sm"
                            variant="secondary"
                            disabled={!resolvedHasPrev}
                            aria-label={prevText}
                            onClick={(e) => {
                                if (onPrevious) onPrevious();
                                else goPage(Math.max(1, currentPage - 1), e.currentTarget);
                            }}
                        >
                            <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M15 19l-7-7 7-7" />
                            </svg>
                        </Button>

                        {elements.map((item, idx) =>
                            item === '...' ? (
                                <Button key={`ellipsis-${idx}`} size="sm" variant="secondary" className="min-w-8" disabled aria-hidden="true" tabIndex={-1}>
                                    ...
                                </Button>
                            ) : (
                                <Button
                                    key={item}
                                    size="sm"
                                    variant={item === currentPage ? 'primary' : 'secondary'}
                                    aria-current={item === currentPage ? 'page' : undefined}
                                    aria-label={labels?.gotoPage ? labels.gotoPage.replace(':page', String(item)) : `Go to page ${item}`}
                                    className="min-w-8"
                                    onClick={(e) => item !== currentPage && goPage(item, e.currentTarget)}
                                >
                                    {item}
                                </Button>
                            ),
                        )}

                        <Button
                            size="icon-sm"
                            variant="secondary"
                            disabled={!resolvedHasMore}
                            aria-label={nextText}
                            onClick={(e) => {
                                if (onNext) onNext();
                                else goPage(currentPage + 1, e.currentTarget);
                            }}
                        >
                            <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M9 5l7 7-7 7" />
                            </svg>
                        </Button>
                    </span>
                </div>
            </nav>
        </div>
    );
});

Pagination.displayName = 'Pagination';
