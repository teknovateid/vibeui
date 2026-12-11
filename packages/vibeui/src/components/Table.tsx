import * as React from 'react';
import { cn } from '../lib/cn';
import { useOptionalVibeAlert } from './Alert';
import { Button } from './Button';
import { useShiftDragRowSelection } from './datatable/useShiftDragRowSelection';
import { Modal } from './Modal';

export type TableVariant = 'default' | 'striped' | 'bordered' | 'flush';

interface TableSortState {
    colIndex: number;
    direction: 'asc' | 'desc';
}

interface TableContextValue {
    selectable: boolean;
    selectedKeys: string[];
    registerRowKey: (key: string, defaultSelected: boolean) => void;
    sortState: TableSortState | null;
    onTriggerDomSort: (th: HTMLTableCellElement) => void;
    onCheckboxChange: (cb: HTMLInputElement) => void;
}

const TableContext = React.createContext<TableContextValue | null>(null);
const TEXT_COLLATOR = new Intl.Collator(undefined, { numeric: true, sensitivity: 'base' });

export interface TableProps extends React.TableHTMLAttributes<HTMLTableElement> {
    variant?: TableVariant;
    dense?: boolean;
    hoverable?: boolean;
    caption?: React.ReactNode;
    wrapperClassName?: string;
    selectable?: boolean;
    dragSelect?: boolean;
    selectedKeys?: string[];
    defaultSelectedKeys?: string[];
    onSelectionChange?: (keys: string[]) => void;
    confirmUnselectLabels?: {
        title?: string;
        message?: string;
        confirm?: string;
        cancel?: string;
    };
    dragLabels?: {
        selecting?: string;
        deselecting?: string;
    };
}

function getBodyDataRows(table: HTMLTableElement): HTMLTableRowElement[] {
    const tbody = table.querySelector('tbody');
    if (!tbody) return [];
    return Array.from(tbody.querySelectorAll<HTMLTableRowElement>('tr')).filter(
        (row) => row.closest('table') === table && !row.classList.contains('vibe-table-empty') && !row.closest('tfoot'),
    );
}

function getRowSelectionCheckbox(row: HTMLTableRowElement): HTMLInputElement | null {
    const boxes = row.querySelectorAll<HTMLInputElement>('input[type="checkbox"]');
    for (const cb of boxes) {
        if (!cb.closest('.vibe-editable')) return cb;
    }
    return null;
}

export function Table({
    variant = 'default',
    dense = false,
    hoverable = true,
    caption,
    wrapperClassName,
    className,
    selectable = false,
    dragSelect,
    selectedKeys: controlledSelectedKeys,
    defaultSelectedKeys = [],
    onSelectionChange,
    confirmUnselectLabels,
    dragLabels,
    children,
    ...props
}: TableProps) {
    const tableRef = React.useRef<HTMLTableElement | null>(null);
    const optionalAlert = useOptionalVibeAlert();
    const [uncontrolledSelected, setUncontrolledSelected] = React.useState<string[]>(defaultSelectedKeys);
    const activeSelectedKeys = controlledSelectedKeys ?? uncontrolledSelected;
    const [orderedKeys, setOrderedKeys] = React.useState<string[]>([]);
    const [statusAnnouncement, setStatusAnnouncement] = React.useState('');
    const [sortState, setSortState] = React.useState<TableSortState | null>(null);
    const [confirmModalState, setConfirmModalState] = React.useState<{
        open: boolean;
        count: number;
        resolver: ((ok: boolean) => void) | null;
    }>({ open: false, count: 0, resolver: null });
    const seededInitialRowsRef = React.useRef(false);

    const commitSelection = React.useCallback(
        (nextKeys: string[], announce = true) => {
            if (controlledSelectedKeys === undefined) {
                setUncontrolledSelected(nextKeys);
            }
            onSelectionChange?.(nextKeys);
            if (announce) {
                setStatusAnnouncement(nextKeys.length > 0 ? `${nextKeys.length} rows selected` : 'Selection cleared');
            }
        },
        [controlledSelectedKeys, onSelectionChange],
    );

    const requestConfirm = React.useCallback(
        (count: number) => {
            const title = confirmUnselectLabels?.title ?? 'Deselect Data?';
            const message = (confirmUnselectLabels?.message ?? 'Are you sure you want to clear :count selected items?').replace(
                ':count',
                String(count),
            );
            const confirmText = confirmUnselectLabels?.confirm ?? 'Deselect';
            const cancelText = confirmUnselectLabels?.cancel ?? 'Cancel';

            if (optionalAlert) {
                return optionalAlert.confirm({
                    title,
                    message,
                    confirmText,
                    cancelText,
                    destructive: true,
                });
            }
            return new Promise<boolean>((resolve) => {
                setConfirmModalState({ open: true, count, resolver: resolve });
            });
        },
        [confirmUnselectLabels, optionalAlert],
    );

    const syncOrderedAndCheckboxes = React.useCallback(
        (activeKeys: string[]) => {
            const table = tableRef.current;
            if (!table || !selectable) return;
            const rows = getBodyDataRows(table);
            const activeSet = new Set(activeKeys);
            const keys: string[] = [];
            let selectedCountOnTable = 0;

            rows.forEach((row, idx) => {
                const pk = row.getAttribute('data-row-pk') ?? row.id ?? String(idx);
                if (!row.hasAttribute('data-row-pk')) {
                    row.setAttribute('data-row-pk', pk);
                }
                keys.push(pk);

                const isSelected = activeSet.has(pk);
                if (isSelected) selectedCountOnTable++;

                const cb = getRowSelectionCheckbox(row);
                if (cb && cb.checked !== isSelected) {
                    cb.checked = isSelected;
                }
            });

            setOrderedKeys((prev) =>
                prev.length === keys.length && prev.every((k, i) => k === keys[i]) ? prev : keys,
            );

            const masterCb = table.querySelector<HTMLInputElement>('thead input[type="checkbox"]');
            if (masterCb && masterCb.closest('table') === table && keys.length > 0) {
                masterCb.checked = selectedCountOnTable > 0 && selectedCountOnTable === keys.length;
                masterCb.indeterminate = selectedCountOnTable > 0 && selectedCountOnTable < keys.length;
            }
        },
        [selectable],
    );

    const selectableKeySet = React.useMemo(() => new Set(orderedKeys), [orderedKeys]);
    const enableDragSelect = selectable && (dragSelect ?? true);

    useShiftDragRowSelection({
        tableRef,
        enabled: enableDragSelect,
        escapeEnabled: selectable,
        orderedKeys,
        selectableKeys: selectableKeySet,
        selectedKeys: activeSelectedKeys,
        selectedTotalCount: activeSelectedKeys.length,
        onCommitSelection: (nextKeys) => commitSelection(nextKeys, true),
        onRequestEscapeConfirm: async (count) => {
            const ok = await requestConfirm(count);
            if (ok) commitSelection([], true);
        },
        formatDragLabel: (selectMode, rangeCount) =>
            (selectMode
                ? (dragLabels?.selecting ?? 'Selecting :count rows')
                : (dragLabels?.deselecting ?? 'Deselecting :count rows')
            ).replace(':count', String(rangeCount)),
    });

    React.useLayoutEffect(() => {
        const table = tableRef.current;
        if (!table || !selectable) return;

        if (!seededInitialRowsRef.current && controlledSelectedKeys === undefined && defaultSelectedKeys.length === 0) {
            seededInitialRowsRef.current = true;
            const rows = getBodyDataRows(table);
            const preselected: string[] = [];
            rows.forEach((row, idx) => {
                const pk = row.getAttribute('data-row-pk') ?? row.id ?? String(idx);
                const cb = getRowSelectionCheckbox(row);
                if (row.classList.contains('is-selected') || cb?.checked) {
                    preselected.push(pk);
                }
            });
            if (preselected.length > 0) {
                setUncontrolledSelected(preselected);
                syncOrderedAndCheckboxes(preselected);
                return;
            }
        }

        syncOrderedAndCheckboxes(activeSelectedKeys);
    }, [activeSelectedKeys, children, controlledSelectedKeys, defaultSelectedKeys.length, selectable, syncOrderedAndCheckboxes]);

    const onCheckboxChange = React.useCallback(
        (cb: HTMLInputElement) => {
            const table = tableRef.current;
            if (!table || !selectable || cb.closest('.vibe-editable')) return;
            const thead = table.querySelector('thead');
            if (thead && thead.contains(cb)) {
                const nextChecked = Boolean(cb.checked);
                commitSelection(nextChecked ? [...orderedKeys] : [], true);
                return;
            }
            const row = cb.closest<HTMLTableRowElement>('tr[data-row-pk]');
            if (!row) return;
            const pk = row.getAttribute('data-row-pk') ?? '';
            if (!pk) return;
            const next = cb.checked
                ? Array.from(new Set([...activeSelectedKeys, pk]))
                : activeSelectedKeys.filter((k) => k !== pk);
            commitSelection(next, true);
        },
        [activeSelectedKeys, commitSelection, orderedKeys, selectable],
    );

    const handleNativeChange: React.FormEventHandler<HTMLTableElement> = (event) => {
        const target = event.target;
        if (target instanceof HTMLInputElement && target.type === 'checkbox') {
            onCheckboxChange(target);
        }
    };

    const onTriggerDomSort = React.useCallback((th: HTMLTableCellElement) => {
        const table = tableRef.current;
        if (!table) return;
        const tbody = table.querySelector('tbody');
        if (!tbody) return;

        const colIndex = th.cellIndex;
        setSortState((prev) => {
            const nextDir: 'asc' | 'desc' = prev && prev.colIndex === colIndex && prev.direction === 'asc' ? 'desc' : 'asc';
            const rows = getBodyDataRows(table);
            if (rows.length > 1) {
                const getVal = (row: HTMLTableRowElement) => {
                    const cell = row.children[colIndex] as HTMLElement | undefined;
                    return cell ? (cell.innerText || cell.textContent || '').trim() : '';
                };
                const cleanVal = (v: string) => v.replace(/[$€£¥%,\s]/g, '');
                const isNumeric = (v: string) => {
                    if (!v.trim()) return false;
                    const cleaned = cleanVal(v);
                    return !Number.isNaN(Number(cleaned)) && !Number.isNaN(Number.parseFloat(cleaned));
                };
                const isColNumeric = rows.every((r) => {
                    const v = getVal(r);
                    return v === '' || isNumeric(v);
                });

                rows.sort((a, b) => {
                    const va = getVal(a);
                    const vb = getVal(b);
                    if (isColNumeric) {
                        const na = isNumeric(va) ? Number.parseFloat(cleanVal(va)) : 0;
                        const nb = isNumeric(vb) ? Number.parseFloat(cleanVal(vb)) : 0;
                        return nextDir === 'asc' ? na - nb : nb - na;
                    }
                    const cmp = TEXT_COLLATOR.compare(va, vb);
                    return nextDir === 'asc' ? cmp : -cmp;
                });

                const maybeMoveBefore = (tbody as unknown as { moveBefore?: (node: Node, child: Node | null) => void }).moveBefore;
                if (typeof maybeMoveBefore === 'function') {
                    rows.forEach((row) => maybeMoveBefore.call(tbody, row, null));
                } else {
                    const frag = document.createDocumentFragment();
                    rows.forEach((row) => frag.appendChild(row));
                    tbody.appendChild(frag);
                }
            }

            const headerText = (th.innerText || th.textContent || '').trim() || `Column ${colIndex + 1}`;
            setStatusAnnouncement(`${headerText} sorted ${nextDir === 'asc' ? 'ascending' : 'descending'}`);
            return { colIndex, direction: nextDir };
        });
    }, []);

    const registerRowKey = React.useCallback((_key: string, _defaultSelected: boolean) => {
        // Maintained declaratively through layout sync above
    }, []);

    const containerSurface =
        variant === 'flush'
            ? 'vibe-table-flush w-full overflow-x-auto'
            : 'w-full overflow-x-auto border border-table-border bg-card text-card-foreground shadow-2xs';

    const variantClasses = (() => {
        if (variant === 'striped') return '[&_tbody_tr:nth-child(even)]:bg-muted/40 dark:[&_tbody_tr:nth-child(even)]:bg-muted/20';
        if (variant === 'bordered') return 'border-collapse [&_th]:border [&_th]:border-table-border [&_td]:border [&_td]:border-table-border';
        return '';
    })();

    const confirmMsg = (confirmUnselectLabels?.message ?? 'Are you sure you want to clear :count selected items?').replace(
        ':count',
        String(confirmModalState.count),
    );

    return (
        <TableContext.Provider
            value={{
                selectable,
                selectedKeys: activeSelectedKeys,
                registerRowKey,
                sortState,
                onTriggerDomSort,
                onCheckboxChange,
            }}
        >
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
                <div className="vibe-table-status sr-only" role="status" aria-live="polite">
                    {statusAnnouncement}
                </div>
                <table
                    ref={tableRef}
                    onChange={handleNativeChange}
                    className={cn(
                        'vibe-table w-full text-left text-sm caption-bottom select-text',
                        selectable && 'vibe-table-selectable vibe-datatable-drag-select',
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

            {!optionalAlert ? (
                <Modal
                    open={confirmModalState.open}
                    onOpenChange={(nextOpen) => {
                        if (!nextOpen) {
                            confirmModalState.resolver?.(false);
                            setConfirmModalState({ open: false, count: 0, resolver: null });
                        }
                    }}
                    size="sm"
                    title={confirmUnselectLabels?.title ?? 'Deselect Data?'}
                    description={confirmMsg}
                    footer={
                        <>
                            <Button
                                variant="secondary"
                                onClick={() => {
                                    confirmModalState.resolver?.(false);
                                    setConfirmModalState({ open: false, count: 0, resolver: null });
                                }}
                            >
                                {confirmUnselectLabels?.cancel ?? 'Cancel'}
                            </Button>
                            <Button
                                variant="destructive"
                                onClick={() => {
                                    confirmModalState.resolver?.(true);
                                    setConfirmModalState({ open: false, count: 0, resolver: null });
                                }}
                            >
                                {confirmUnselectLabels?.confirm ?? 'Deselect'}
                            </Button>
                        </>
                    }
                />
            ) : null}
        </TableContext.Provider>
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
    return <tbody className={cn('vibe-table-rows divide-y divide-table-border text-foreground', className)} {...props} />;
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
    value?: string | number;
}

export function TableRow({ selected = false, clickable = false, value, className, ...props }: TableRowProps) {
    const tableCtx = React.useContext(TableContext);
    const rowPk = value !== undefined ? String(value) : undefined;
    const isSelected = Boolean(selected || (rowPk && tableCtx?.selectable && tableCtx.selectedKeys.includes(rowPk)));

    return (
        <tr
            data-row-pk={rowPk}
            aria-selected={tableCtx?.selectable ? (isSelected ? 'true' : 'false') : undefined}
            className={cn(
                'vibe-table-row group/row transition-colors',
                isSelected && 'is-selected bg-primary/5 hover:bg-primary/10 dark:bg-primary/10 dark:hover:bg-primary/15',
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
    sorted,
    direction = null,
    onSort,
    className,
    children,
    ...props
}: TableHeadProps) {
    const thRef = React.useRef<HTMLTableCellElement | null>(null);
    const tableCtx = React.useContext(TableContext);

    const isControlledSort = sorted !== undefined || onSort !== undefined;
    const isDomMatch =
        !isControlledSort &&
        Boolean(sortable && thRef.current && tableCtx?.sortState && thRef.current.cellIndex === tableCtx.sortState.colIndex);

    const activeSorted = isControlledSort ? Boolean(sorted) : isDomMatch;
    const activeDirection = isControlledSort ? direction : isDomMatch ? tableCtx?.sortState?.direction ?? null : null;

    const alignClass = align === 'center' ? 'text-center' : align === 'right' ? 'text-right' : 'text-left';
    const sortedClass =
        activeSorted && activeDirection === 'asc'
            ? 'is-sorted-asc'
            : activeSorted && activeDirection === 'desc'
              ? 'is-sorted-desc'
              : '';

    return (
        <th
            ref={thRef}
            aria-sort={sortable && activeSorted && activeDirection ? (activeDirection === 'asc' ? 'ascending' : 'descending') : undefined}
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
                    onClick={() => {
                        if (onSort) {
                            onSort();
                        } else if (thRef.current) {
                            tableCtx?.onTriggerDomSort(thRef.current);
                        }
                    }}
                    className={cn(
                        'inline-flex items-center gap-1.5 w-full font-semibold text-foreground select-none cursor-pointer group/col hover:text-foreground/90 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-sm',
                        align === 'center' ? 'justify-center' : align === 'right' ? 'justify-end' : 'justify-start',
                    )}
                >
                    <span>{children}</span>
                    <span className="inline-flex shrink-0">
                        {activeSorted && activeDirection === 'asc' ? (
                            <svg className="size-3.5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M19 15l-7-6-7 6" />
                            </svg>
                        ) : activeSorted && activeDirection === 'desc' ? (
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

export interface TableEmptyProps extends React.HTMLAttributes<HTMLTableRowElement> {
    colSpan?: number;
    title?: string;
    description?: string;
    icon?: React.ReactNode;
    children?: React.ReactNode;
}

export function TableEmpty({
    colSpan = 100,
    title = 'No data available',
    description,
    icon,
    children,
    className,
    ...props
}: TableEmptyProps) {
    return (
        <tr className={cn('vibe-table-row vibe-table-empty hover:bg-transparent!', className)} {...props}>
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
