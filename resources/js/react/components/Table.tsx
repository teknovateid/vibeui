import * as React from 'react';
import { cn } from '../lib/cn';
import { Button } from './Button';

export type TableVariant = 'default' | 'striped' | 'bordered' | 'flush';

export interface TableProps extends React.TableHTMLAttributes<HTMLTableElement> {
    variant?: TableVariant;
    dense?: boolean;
    hoverable?: boolean;
    caption?: React.ReactNode;
    wrapperClassName?: string;
}

export function Table({
    variant = 'default',
    dense = false,
    hoverable = true,
    caption,
    wrapperClassName,
    className,
    children,
    ...props
}: TableProps) {
    const containerSurface =
        variant === 'flush'
            ? 'vibe-table-flush w-full overflow-x-auto'
            : 'w-full overflow-x-auto border border-table-border bg-card text-card-foreground shadow-2xs';

    const variantClasses = (() => {
        if (variant === 'striped') return '[&_tbody_tr:nth-child(even)]:bg-muted/40 dark:[&_tbody_tr:nth-child(even)]:bg-muted/20';
        if (variant === 'bordered') return 'border-collapse [&_th]:border [&_th]:border-table-border [&_td]:border [&_td]:border-table-border';
        return '';
    })();

    return (
        <div
            role="region"
            tabIndex={0}
            aria-label={typeof caption === 'string' ? caption : 'Table'}
            className={cn(
                'vibe-table-wrapper focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                containerSurface,
                wrapperClassName,
            )}
        >
            <table
                className={cn(
                    'vibe-table w-full text-left text-sm caption-bottom select-text',
                    dense ? '[&_th]:py-2 [&_th]:px-3 [&_td]:py-2 [&_td]:px-3 text-xs' : '[&_th]:py-3 [&_th]:px-4 [&_td]:py-3.5 [&_td]:px-4',
                    variantClasses,
                    hoverable && '[&_tbody_tr]:transition-colors [&_tbody_tr:hover]:bg-table-row-hover',
                    className,
                )}
                {...props}
            >
                {caption ? <caption className="mt-4 text-xs text-muted-foreground p-3">{caption}</caption> : null}
                {children}
            </table>
        </div>
    );
}

export interface TableHeaderProps extends React.HTMLAttributes<HTMLTableSectionElement> {
    sticky?: boolean;
}

export function TableHeader({ sticky = false, className, ...props }: TableHeaderProps) {
    return (
        <thead
            className={cn(
                'vibe-table-header border-b border-table-border bg-table-header text-table-header-foreground font-medium text-xs',
                sticky && 'sticky top-0 bg-table-header z-10 shadow-2xs',
                className,
            )}
            {...props}
        />
    );
}

export function TableBody({ className, ...props }: React.HTMLAttributes<HTMLTableSectionElement>) {
    return <tbody className={cn('vibe-table-rows divide-y divide-table-border', className)} {...props} />;
}

export function TableFooter({ className, ...props }: React.HTMLAttributes<HTMLTableSectionElement>) {
    return (
        <tfoot
            className={cn('vibe-table-footer border-t-2 border-table-border bg-table-footer font-medium text-xs text-table-header-foreground', className)}
            {...props}
        />
    );
}

export interface TableRowProps extends React.HTMLAttributes<HTMLTableRowElement> {
    selected?: boolean;
    clickable?: boolean;
}

export function TableRow({ selected = false, clickable = false, className, ...props }: TableRowProps) {
    return (
        <tr
            className={cn(
                'vibe-table-row group/row transition-colors',
                selected && 'is-selected bg-primary/5 hover:bg-primary/10 dark:bg-primary/10 dark:hover:bg-primary/15',
                clickable && 'cursor-pointer active:bg-muted/70',
                className,
            )}
            {...props}
        />
    );
}

export interface TableHeadProps extends React.ThHTMLAttributes<HTMLTableCellElement> {
    align?: 'left' | 'center' | 'right';
    sortable?: boolean;
    sorted?: boolean;
    direction?: 'asc' | 'desc' | null;
    onSort?: () => void;
}

export function TableHead({
    align = 'left',
    sortable = false,
    sorted = false,
    direction = null,
    onSort,
    className,
    children,
    ...props
}: TableHeadProps) {
    const alignClass = align === 'center' ? 'text-center' : align === 'right' ? 'text-right' : 'text-left';
    const sortedClass = sorted && direction === 'asc' ? 'is-sorted-asc' : sorted && direction === 'desc' ? 'is-sorted-desc' : '';

    return (
        <th
            aria-sort={sortable && sorted && direction ? (direction === 'asc' ? 'ascending' : 'descending') : undefined}
            className={cn(
                'vibe-table-column font-semibold text-foreground select-none transition-colors whitespace-nowrap',
                alignClass,
                sortable && 'vibe-table-column-sortable group/col hover:text-foreground/90 cursor-pointer',
                sortedClass,
                className,
            )}
            {...props}
        >
            {sortable ? (
                <button
                    type="button"
                    onClick={onSort}
                    className={cn(
                        'inline-flex items-center gap-1.5 w-full font-semibold text-foreground select-none cursor-pointer group/col hover:text-foreground/90 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-sm',
                        align === 'center' ? 'justify-center' : align === 'right' ? 'justify-end' : 'justify-start',
                    )}
                >
                    <span>{children}</span>
                    <span className="inline-flex shrink-0">
                        {sorted && direction === 'asc' ? (
                            <svg className="size-3.5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M19 15l-7-6-7 6" />
                            </svg>
                        ) : sorted && direction === 'desc' ? (
                            <svg className="size-3.5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M19 9l-7 6-7-6" />
                            </svg>
                        ) : (
                            <svg className="size-3.5 text-muted-foreground/40 group-hover/col:text-muted-foreground transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M16 9.5l-4-4-4 4M8 14.5l4 4 4-4" />
                            </svg>
                        )}
                    </span>
                </button>
            ) : (
                children
            )}
        </th>
    );
}

export interface TableCellProps extends React.TdHTMLAttributes<HTMLTableCellElement> {
    align?: 'left' | 'center' | 'right';
    variant?: 'default' | 'strong' | 'muted';
    nowrap?: boolean;
}

export function TableCell({ align = 'left', variant = 'default', nowrap = false, className, ...props }: TableCellProps) {
    const alignClass = align === 'center' ? 'text-center' : align === 'right' ? 'text-right' : 'text-left';
    const variantClass = variant === 'strong' ? 'font-semibold text-foreground' : variant === 'muted' ? 'text-muted-foreground' : 'text-foreground';

    return (
        <td
            className={cn('vibe-table-cell align-middle', alignClass, variantClass, nowrap && 'whitespace-nowrap', className)}
            {...props}
        />
    );
}

export interface TableEmptyProps {
    colSpan: number;
    title?: string;
    description?: string;
    icon?: React.ReactNode;
    children?: React.ReactNode;
}

export function TableEmpty({
    colSpan,
    title = 'No data available',
    description,
    icon,
    children,
}: TableEmptyProps) {
    return (
        <tr className="vibe-table-row vibe-table-empty hover:bg-transparent!">
            <td colSpan={colSpan} className="py-12 px-4 text-center">
                <div className="flex flex-col items-center justify-center gap-2 max-w-sm mx-auto">
                    {icon ? (
                        <div className="text-muted-foreground/60 mb-1">{icon}</div>
                    ) : (
                        <div className="size-10 rounded-full bg-muted flex items-center justify-center text-muted-foreground/70 mb-1">
                            <svg className="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <circle cx="11.5" cy="11.5" r="9.5" />
                                <path d="M18.5 18.5L22 22" />
                            </svg>
                        </div>
                    )}
                    <p className="text-sm font-semibold text-foreground">{title}</p>
                    {description ? <p className="text-xs text-muted-foreground leading-relaxed">{description}</p> : null}
                    {children ? <div className="mt-2">{children}</div> : null}
                </div>
            </td>
        </tr>
    );
}

export interface TablePaginationProps {
    page: number;
    totalPages: number;
    onPageChange: (nextPage: number) => void;
    totalItems?: number;
    className?: string;
}

export function TablePagination({
    page,
    totalPages,
    onPageChange,
    totalItems,
    className,
}: TablePaginationProps) {
    return (
        <div className={cn('flex flex-wrap items-center justify-between gap-3 px-1 pt-3 text-xs text-muted-foreground', className)}>
            <div>
                Page <span className="font-semibold text-foreground">{page}</span> of{' '}
                <span className="font-semibold text-foreground">{Math.max(1, totalPages)}</span>
                {totalItems !== undefined ? ` (${totalItems} items)` : null}
            </div>
            <div className="flex items-center gap-1.5">
                <Button
                    variant="secondary"
                    size="xs"
                    disabled={page <= 1}
                    onClick={() => onPageChange(Math.max(1, page - 1))}
                >
                    Previous
                </Button>
                <Button
                    variant="secondary"
                    size="xs"
                    disabled={page >= totalPages}
                    onClick={() => onPageChange(Math.min(totalPages, page + 1))}
                >
                    Next
                </Button>
            </div>
        </div>
    );
}
