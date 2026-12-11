import * as React from 'react';
import { cn } from '../../lib/cn';
import { useVibeShortcut } from '../../hooks/useVibeShortcut';
import type { DataTableLabels, DataTablePaginationMethod } from './types';

function buildPageRange(currentPage: number, totalPages: number): Array<number | 'ellipsis-left' | 'ellipsis-right'> {
    if (totalPages <= 7) {
        return Array.from({ length: totalPages }, (_, i) => i + 1);
    }

    const pages: Array<number | 'ellipsis-left' | 'ellipsis-right'> = [1];
    const start = Math.max(2, currentPage - 1);
    const end = Math.min(totalPages - 1, currentPage + 1);

    if (start > 2) pages.push('ellipsis-left');
    for (let p = start; p <= end; p++) pages.push(p);
    if (end < totalPages - 1) pages.push('ellipsis-right');
    pages.push(totalPages);

    return pages;
}

export interface DataTablePaginationProps {
    tableId: string;
    pagination: boolean;
    paginationMethod: DataTablePaginationMethod;
    showDetails: boolean;
    page: number;
    totalPages: number;
    totalItems: number;
    from: number;
    to: number;
    currentCount: number;
    onPageChange: (nextPage: number) => void;
    keyboardShortcuts: boolean;
    isScopeActive: () => boolean;
    labels: Required<DataTableLabels>;
}

export function DataTablePagination({
    tableId,
    pagination,
    paginationMethod,
    showDetails,
    page,
    totalPages,
    totalItems,
    from,
    to,
    currentCount,
    onPageChange,
    keyboardShortcuts,
    isScopeActive,
    labels,
}: DataTablePaginationProps) {
    useVibeShortcut([
        {
            id: `${tableId}-prev-page`,
            keys: 'alt+arrowleft',
            available: () => keyboardShortcuts && pagination && page > 1 && isScopeActive(),
            action: () => onPageChange(Math.max(1, page - 1)),
        },
        {
            id: `${tableId}-next-page`,
            keys: 'alt+arrowright',
            available: () => keyboardShortcuts && pagination && page < totalPages && isScopeActive(),
            action: () => onPageChange(Math.min(totalPages, page + 1)),
        },
    ]);

    if (!showDetails && (!pagination || totalPages <= 1)) {
        return null;
    }

    const pageItems = paginationMethod === 'standard' ? buildPageRange(page, totalPages) : [];

    return (
        <div className="mt-3.5 flex flex-wrap items-center justify-between gap-3">
            {showDetails ? (
                <div className="text-xs text-muted-foreground">
                    {pagination && totalPages > 1 ? (
                        <p className="tabular-nums">
                            <span>{labels.showing}</span>{' '}
                            <span className="font-semibold text-foreground">{from}</span>{' '}
                            <span>{labels.to}</span>{' '}
                            <span className="font-semibold text-foreground">{to}</span>{' '}
                            {paginationMethod === 'standard' ? (
                                <>
                                    <span>{labels.of}</span>{' '}
                                    <span className="font-semibold text-foreground">{totalItems}</span>{' '}
                                </>
                            ) : null}
                            <span>{labels.results}</span>
                        </p>
                    ) : (
                        <p className="tabular-nums">
                            <span>{labels.showing}</span>{' '}
                            <span className="font-semibold text-foreground">{currentCount}</span>{' '}
                            <span>{labels.results}</span>
                        </p>
                    )}
                </div>
            ) : null}

            {pagination && totalPages > 1 ? (
                <nav role="navigation" aria-label="Pagination Navigation" className="vibe-datatable-pagination flex items-center gap-1.5 ml-auto sm:ml-0">
                    <button
                        type="button"
                        disabled={page <= 1}
                        onClick={() => onPageChange(Math.max(1, page - 1))}
                        aria-label={labels.previous}
                        className={cn(
                            'inline-flex size-8 items-center justify-center rounded-lg border border-border bg-background shadow-2xs transition-colors',
                            page <= 1
                                ? 'text-muted-foreground opacity-40 cursor-not-allowed'
                                : 'text-foreground hover:bg-muted cursor-pointer',
                        )}
                    >
                        <svg className="size-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                            <path d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>

                    {paginationMethod === 'standard' ? (
                        <div className="hidden sm:flex items-center gap-1">
                            {pageItems.map((entry) =>
                                typeof entry === 'string' ? (
                                    <span key={entry} className="inline-flex size-8 items-center justify-center text-xs font-medium text-muted-foreground" aria-hidden="true">
                                        ...
                                    </span>
                                ) : entry === page ? (
                                    <span
                                        key={entry}
                                        aria-current="page"
                                        className="inline-flex h-8 min-w-8 px-2.5 items-center justify-center rounded-lg bg-primary text-primary-foreground text-xs font-semibold shadow-2xs select-none tabular-nums"
                                    >
                                        {entry}
                                    </span>
                                ) : (
                                    <button
                                        key={entry}
                                        type="button"
                                        onClick={() => onPageChange(entry)}
                                        className="inline-flex h-8 min-w-8 px-2.5 items-center justify-center rounded-lg border border-border bg-background text-foreground hover:bg-muted text-xs font-medium shadow-2xs transition-colors cursor-pointer tabular-nums"
                                    >
                                        {entry}
                                    </button>
                                ),
                            )}
                        </div>
                    ) : null}

                    <button
                        type="button"
                        disabled={page >= totalPages}
                        onClick={() => onPageChange(Math.min(totalPages, page + 1))}
                        aria-label={labels.next}
                        className={cn(
                            'inline-flex size-8 items-center justify-center rounded-lg border border-border bg-background shadow-2xs transition-colors',
                            page >= totalPages
                                ? 'text-muted-foreground opacity-40 cursor-not-allowed'
                                : 'text-foreground hover:bg-muted cursor-pointer',
                        )}
                    >
                        <svg className="size-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                            <path d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </nav>
            ) : null}
        </div>
    );
}
