import * as React from 'react';

const SKELETON_WIDTHS = [30, 65, 45, 75, 40, 55, 80, 50];

export function DataTableLazySkeleton() {
    return (
        <div className="vibe-datatable-root w-full space-y-4 animate-pulse antialiased select-none" aria-hidden="true">
            <div className="flex flex-col sm:flex-row items-center justify-between gap-3 p-1">
                <div className="vibe-datatable-skeleton-control h-9 w-64 bg-muted-foreground/12 dark:bg-muted-foreground/20 rounded-lg border border-border/60" />
                <div className="flex items-center gap-2">
                    <div className="vibe-datatable-skeleton-control h-9 w-24 bg-muted-foreground/12 dark:bg-muted-foreground/20 rounded-lg border border-border/60" />
                    <div className="vibe-datatable-skeleton-control h-9 w-20 bg-muted-foreground/12 dark:bg-muted-foreground/20 rounded-lg border border-border/60" />
                </div>
            </div>
            <div className="vibe-datatable-wrapper w-full overflow-hidden border border-table-border bg-card shadow-2xs">
                <div className="h-10 bg-table-header border-b border-table-border flex items-center px-4 gap-6">
                    <div className="h-3 w-12 bg-muted-foreground/25 dark:bg-muted-foreground/35 rounded" />
                    <div className="h-3 w-32 bg-muted-foreground/25 dark:bg-muted-foreground/35 rounded" />
                    <div className="h-3 w-40 bg-muted-foreground/25 dark:bg-muted-foreground/35 rounded" />
                    <div className="h-3 w-24 bg-muted-foreground/25 dark:bg-muted-foreground/35 rounded" />
                </div>
                <div className="divide-y divide-table-border">
                    {[0, 1, 2, 3, 4].map((idx) => (
                        <div key={idx} className="h-12 flex items-center px-4 gap-6">
                            <div className="h-3.5 w-10 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded" />
                            <div className="h-3.5 w-28 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded" />
                            <div className="h-3.5 w-36 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded" />
                            <div className="h-3.5 w-24 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded" />
                        </div>
                    ))}
                </div>
            </div>
        </div>
    );
}

export function DataTableLoadingRows({
    rowCount = 5,
    columnCount,
    prefixCells = 0,
    collapseCellClassName,
}: {
    rowCount?: number;
    columnCount: number;
    prefixCells?: number;
    collapseCellClassName?: string;
}) {
    const safeRows = Math.min(Math.max(rowCount, 3), 10);
    return (
        <>
            {Array.from({ length: safeRows }, (_, rIdx) => (
                <tr key={`skeleton-row-${rIdx}`} className="animate-pulse border-b border-border/60 select-none" aria-hidden="true">
                    {Array.from({ length: prefixCells }, (_, pIdx) => (
                        <td key={`sk-pre-${pIdx}`} className="py-3.5 px-4">
                            <div className="size-4 rounded bg-muted-foreground/15 dark:bg-muted-foreground/20 mx-auto" />
                        </td>
                    ))}
                    {collapseCellClassName ? (
                        <td className={`py-3.5 px-4 ${collapseCellClassName}`}>
                            <div className="size-4 rounded bg-muted-foreground/15 dark:bg-muted-foreground/20 mx-auto" />
                        </td>
                    ) : null}
                    {Array.from({ length: columnCount }, (_, cIdx) => (
                        <td key={`sk-col-${cIdx}`} className="py-3.5 px-4 align-middle">
                            <div
                                className="h-3.5 rounded bg-muted-foreground/15 dark:bg-muted-foreground/20"
                                style={{ width: `${SKELETON_WIDTHS[(rIdx + cIdx) % SKELETON_WIDTHS.length]}%` }}
                            />
                        </td>
                    ))}
                </tr>
            ))}
        </>
    );
}
