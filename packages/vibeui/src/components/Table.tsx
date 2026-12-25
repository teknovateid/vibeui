import * as React from 'react';
import { cn } from '../lib/cn';
import { animateTableBody } from '../lib/motion';
import { useOptionalVibeAlert } from './Alert';
import { Button } from './Button';
import { Empty, type EmptyIconPreset, type EmptySize, type EmptyVariant } from './Empty';
import { useShiftDragRowSelection } from './datatable/useShiftDragRowSelection';
import { usePinnedColumns } from './datatable/usePinnedColumns';
import { useTableColumnResize, type TableColumnResizeLimits } from './datatable/useTableColumnResize';
import { Modal } from './Modal';

export type TableVariant = 'default' | 'striped' | 'bordered' | 'flush';
export type TableSize = 'sm' | 'md' | 'lg';

interface TableSortState {
    colIndex: number;
    direction: 'asc' | 'desc';
}

interface TableContextValue {
    selectable: boolean;
    registerRowKey: (key: string, defaultSelected: boolean) => void;
    sortState: TableSortState | null;
    onTriggerDomSort: (th: HTMLTableCellElement) => void;
    onCheckboxChange: (cb: HTMLInputElement) => void;
    resizable: boolean;
    reorderRows: boolean;
    reorderColumns: boolean;
    columnWidths: Record<string, number>;
    activeResizeKey: string | null;
    registerColumnMeta: (key: string, meta: TableColumnResizeLimits & { width?: number | string }) => void;
    startResize: (key: string, colIndex: number, event: React.PointerEvent<HTMLElement>) => void;
    resetColumnWidth: (key: string) => void;
    handleResizeKeyDown: (key: string, colIndex: number, event: React.KeyboardEvent<HTMLElement>) => void;
    startColReorderDrag: (th: HTMLTableCellElement, handle: HTMLElement, event: React.PointerEvent<HTMLElement>, immediate?: boolean) => void;
    handleColReorderKeyDown: (th: HTMLTableCellElement, handle: HTMLElement, event: React.KeyboardEvent<HTMLElement>) => void;
    startRowReorderDrag: (tr: HTMLTableRowElement, handle: HTMLElement, event: React.PointerEvent<HTMLElement>) => void;
    handleRowReorderKeyDown: (tr: HTMLTableRowElement, handle: HTMLElement, event: React.KeyboardEvent<HTMLElement>) => void;
}

const TableContext = React.createContext<TableContextValue | null>(null);
const TableSelectionContext = React.createContext<ReadonlySet<string> | null>(null);
const TableSectionContext = React.createContext<'header' | 'body' | 'footer' | null>(null);
const TEXT_COLLATOR = new Intl.Collator(undefined, { numeric: true, sensitivity: 'base' });
const tableRowCheckboxCache = new WeakMap<HTMLTableRowElement, HTMLInputElement | null>();

export interface TableProps extends React.TableHTMLAttributes<HTMLTableElement> {
    variant?: TableVariant;
    dense?: boolean;
    size?: TableSize;
    onSizeChange?: (size: TableSize) => void;
    showSizeControl?: boolean;
    hoverable?: boolean;
    caption?: React.ReactNode;
    wrapperClassName?: string;
    containerClass?: string;
    selectable?: boolean;
    dragSelect?: boolean;
    selectedKeys?: string[];
    defaultSelectedKeys?: string[];
    onSelectionChange?: (keys: string[]) => void;
    resizable?: boolean;
    minColumnWidth?: number;
    columnWidths?: Record<string, number>;
    defaultColumnWidths?: Record<string, number>;
    onColumnWidthsChange?: (widths: Record<string, number>) => void;
    reorderRows?: boolean;
    onRowReorder?: (fromIndex: number, toIndex: number, orderedValues: string[]) => void;
    reorderColumns?: boolean;
    onColumnReorder?: (fromIndex: number, toIndex: number, orderedKeys: string[]) => void;
    storageKey?: string;
    stickyHeader?: boolean;
    stickyFooter?: boolean;
    maxHeight?: number | string;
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
    animation?: boolean;
}

function moveDomNodeBefore(container: Element, item: Element, refNode: Element | null) {
    const maybeMoveBefore = (container as unknown as { moveBefore?: (n: Node, ref: Node | null) => void }).moveBefore;
    if (typeof maybeMoveBefore === 'function') {
        try {
            maybeMoveBefore.call(container, item, refNode);
            return;
        } catch {
            // Fall through to standard DOM insert
        }
    }
    if (refNode) {
        refNode.before(item);
    } else {
        container.append(item);
    }
}

function tableHasMergedCells(table: HTMLTableElement): boolean {
    return Array.from(table.querySelectorAll('th[colspan], td[colspan], th[rowspan], td[rowspan]')).some((cell) => {
        const cs = Number.parseInt(cell.getAttribute('colspan') || '1', 10);
        const rs = Number.parseInt(cell.getAttribute('rowspan') || '1', 10);
        return cs > 1 || rs > 1;
    });
}

function getHeaderColKey(th: Element, idx: number): string {
    return th.getAttribute('data-vibe-col-key') || (th.textContent || '').trim().toLowerCase().replace(/[^a-z0-9]+/g, '_') || String(idx);
}

function moveTableColumnDom(table: HTMLTableElement, fromIdx: number, toIdx: number): boolean {
    if (fromIdx === toIdx || fromIdx < 0 || toIdx < 0 || tableHasMergedCells(table)) return false;
    const colgroup = table.querySelector(':scope > colgroup');
    if (colgroup) {
        const cols = Array.from(colgroup.children);
        const srcCol = cols[fromIdx];
        const refCol = toIdx > fromIdx ? (cols[toIdx + 1] ?? null) : (cols[toIdx] ?? null);
        if (srcCol) moveDomNodeBefore(colgroup, srcCol, refCol);
    }
    table.querySelectorAll(':scope > thead > tr, :scope > tbody > tr, :scope > tfoot > tr').forEach((tr) => {
        const cells = Array.from(tr.children);
        const srcCell = cells[fromIdx];
        if (!srcCell) return;
        const refCell = toIdx > fromIdx ? (cells[toIdx + 1] ?? null) : (cells[toIdx] ?? null);
        moveDomNodeBefore(tr, srcCell, refCell);
    });
    return true;
}

function getBodyDataRows(table: HTMLTableElement): HTMLTableRowElement[] {
    const tbody = table.querySelector('tbody');
    if (!tbody) return [];
    return Array.from(tbody.querySelectorAll<HTMLTableRowElement>('tr')).filter(
        (row) => row.closest('table') === table && !row.classList.contains('vibe-table-empty') && !row.closest('tfoot'),
    );
}

function getRowSelectionCheckbox(row: HTMLTableRowElement): HTMLInputElement | null {
    const cached = tableRowCheckboxCache.get(row);
    if (cached !== undefined && (cached === null || cached.isConnected !== false)) {
        return cached;
    }
    const boxes = row.querySelectorAll<HTMLInputElement>('input[type="checkbox"]');
    let resolved: HTMLInputElement | null = null;
    for (const cb of boxes) {
        if (!cb.closest('.vibe-editable')) {
            resolved = cb;
            break;
        }
    }
    tableRowCheckboxCache.set(row, resolved);
    return resolved;
}

function mergeRefs<T>(...refs: Array<React.Ref<T> | undefined>): React.RefCallback<T> {
    return (node) => {
        for (const ref of refs) {
            if (typeof ref === 'function') ref(node);
            else if (ref && typeof ref === 'object') (ref as React.MutableRefObject<T | null>).current = node;
        }
    };
}

export const Table = React.forwardRef<HTMLTableElement, TableProps>(function Table(
    {
        variant = 'default',
        dense = false,
        size: controlledSize,
        onSizeChange,
        showSizeControl = false,
        hoverable = true,
        caption,
        wrapperClassName,
        containerClass,
        className,
        selectable = false,
        dragSelect,
        selectedKeys: controlledSelectedKeys,
        defaultSelectedKeys = [],
        onSelectionChange,
        resizable = false,
        minColumnWidth = 64,
        columnWidths: controlledColumnWidths,
        defaultColumnWidths,
        onColumnWidthsChange,
        reorderRows = false,
        onRowReorder,
        reorderColumns = false,
        onColumnReorder,
        storageKey,
        stickyHeader = false,
        stickyFooter = false,
        maxHeight,
        confirmUnselectLabels,
        dragLabels,
        animation = true,
        children,
        ...props
    },
    ref,
) {
    const tableRef = React.useRef<HTMLTableElement | null>(null);
    const optionalAlert = useOptionalVibeAlert();
    const [uncontrolledSize, setUncontrolledSize] = React.useState<TableSize>(controlledSize ?? (dense ? 'sm' : 'md'));
    const isSizeControlled = controlledSize !== undefined && onSizeChange !== undefined;
    const activeSize: TableSize = isSizeControlled ? controlledSize : uncontrolledSize;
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

    const [columnKeysOrder, setColumnKeysOrder] = React.useState<string[]>([]);
    const columnMetaRef = React.useRef<Record<string, TableColumnResizeLimits & { width?: number | string }>>({});
    const [columnMetaVersion, setColumnMetaVersion] = React.useState(0);

    const registerColumnMeta = React.useCallback(
        (key: string, meta: TableColumnResizeLimits & { width?: number | string }) => {
            const prev = columnMetaRef.current[key];
            if (!prev || prev.minWidth !== meta.minWidth || prev.maxWidth !== meta.maxWidth || prev.width !== meta.width) {
                columnMetaRef.current[key] = meta;
                setColumnMetaVersion((v) => v + 1);
            }
        },
        [],
    );

    const hasDeclaredWidths = React.useMemo(() => {
        void columnMetaVersion;
        return Object.values(columnMetaRef.current).some((m) => m.width !== undefined && m.width !== null);
    }, [columnMetaVersion]);

    React.useLayoutEffect(() => {
        const table = tableRef.current;
        if (!table || (!resizable && !hasDeclaredWidths && !reorderColumns)) return;
        const ths = Array.from(table.querySelectorAll<HTMLTableCellElement>('thead tr:first-child > th'));
        const keys = ths.map((th, idx) => getHeaderColKey(th, idx));
        setColumnKeysOrder((prev) =>
            prev.length === keys.length && prev.every((k, i) => k === keys[i]) ? prev : keys,
        );
    }, [children, hasDeclaredWidths, reorderColumns, resizable]);

    const declaredWidths = React.useMemo<Record<string, number | string>>(() => {
        void columnMetaVersion;
        const map: Record<string, number | string> = {};
        for (const [key, meta] of Object.entries(columnMetaRef.current)) {
            if (meta.width !== undefined && meta.width !== null) {
                map[key] = meta.width;
            }
        }
        return map;
    }, [columnMetaVersion]);

    const {
        widths: activeColumnWidths,
        activeResizeKey,
        hasExplicitWidths,
        startResize,
        resetColumnWidth,
        resetAllWidths,
        handleResizeKeyDown,
    } = useTableColumnResize({
        tableRef,
        enabled: resizable,
        columnKeys: columnKeysOrder,
        controlledWidths: controlledColumnWidths,
        defaultWidths: defaultColumnWidths,
        onWidthsChange: onColumnWidthsChange,
        minWidth: minColumnWidth,
        columnLimits: columnMetaRef.current,
        declaredWidths,
        storageKey,
        onAnnounce: setStatusAnnouncement,
    });

    const handleSizeSelect = (next: TableSize) => {
        if (!isSizeControlled) {
            setUncontrolledSize(next);
        }
        onSizeChange?.(next);
        setStatusAnnouncement(`Table size changed to ${next}`);
    };

    const rowKbStateRef = React.useRef<{ row: HTMLTableRowElement; handle: HTMLElement; startIdx: number; snapshot: HTMLTableRowElement[] } | null>(null);
    const colKbStateRef = React.useRef<{ th: HTMLTableCellElement; handle: HTMLElement; startIdx: number } | null>(null);

    const startRowReorderDrag = React.useCallback(
        (row: HTMLTableRowElement, handle: HTMLElement, event: React.PointerEvent<HTMLElement>) => {
            if (!reorderRows || event.button !== 0) return;
            const table = tableRef.current;
            if (!table) return;
            const rows = getBodyDataRows(table);
            const fromIdx = rows.indexOf(row);
            if (fromIdx < 0) return;

            event.preventDefault();
            event.stopPropagation();

            const pointerId = event.pointerId;
            let targetIdx = fromIdx;

            const clearMarkers = () => {
                table.querySelectorAll('tr.vibe-table-drop-top, tr.vibe-table-drop-bottom').forEach((tr) => {
                    tr.classList.remove('vibe-table-drop-top', 'vibe-table-drop-bottom');
                });
            };

            const onMove = (e: PointerEvent) => {
                if (e.pointerId !== pointerId) return;
                const currentRows = getBodyDataRows(table);
                clearMarkers();
                for (let i = 0; i < currentRows.length; i++) {
                    const rect = currentRows[i].getBoundingClientRect();
                    if (e.clientY < rect.top + rect.height / 2) {
                        if (i !== fromIdx) currentRows[i].classList.add('vibe-table-drop-top');
                        targetIdx = i > fromIdx ? i - 1 : i;
                        return;
                    }
                }
                const lastIdx = currentRows.length - 1;
                if (lastIdx >= 0 && lastIdx !== fromIdx) currentRows[lastIdx].classList.add('vibe-table-drop-bottom');
                targetIdx = lastIdx;
            };

            const cleanup = (commit: boolean) => {
                clearMarkers();
                row.classList.remove('vibe-table-row-dragging');
                document.body.classList.remove('vibe-body-table-reordering');
                document.removeEventListener('pointermove', onMove);
                document.removeEventListener('pointerup', onUp);
                document.removeEventListener('pointercancel', onCancel);
                document.removeEventListener('keydown', onEsc, true);
                try { if (handle.hasPointerCapture?.(pointerId)) handle.releasePointerCapture(pointerId); } catch {}

                if (commit && targetIdx !== fromIdx) {
                    const tbody = row.parentElement;
                    const currentRows = getBodyDataRows(table);
                    const refNode = targetIdx > fromIdx ? (currentRows[targetIdx + 1] ?? null) : (currentRows[targetIdx] ?? null);
                    if (tbody) moveDomNodeBefore(tbody, row, refNode);
                    handle.focus?.({ preventScroll: true });
                    const nextValues = getBodyDataRows(table).map((r, i) => r.getAttribute('data-row-pk') ?? r.id ?? String(i));
                    onRowReorder?.(fromIdx, targetIdx, nextValues);
                    setStatusAnnouncement(`Row moved from position ${fromIdx + 1} to ${targetIdx + 1}`);
                } else if (!commit) {
                    setStatusAnnouncement('Reorder cancelled');
                }
            };

            const onUp = (e: PointerEvent) => { if (e.pointerId === pointerId) cleanup(true); };
            const onCancel = (e: PointerEvent) => { if (e.pointerId === pointerId) cleanup(false); };
            const onEsc = (e: KeyboardEvent) => { if (e.key === 'Escape') { e.preventDefault(); e.stopPropagation(); cleanup(false); } };

            row.classList.add('vibe-table-row-dragging');
            document.body.classList.add('vibe-body-table-reordering');
            try { handle.setPointerCapture?.(pointerId); } catch {}
            document.addEventListener('pointermove', onMove);
            document.addEventListener('pointerup', onUp);
            document.addEventListener('pointercancel', onCancel);
            document.addEventListener('keydown', onEsc, true);
        },
        [onRowReorder, reorderRows],
    );

    const handleRowReorderKeyDown = React.useCallback(
        (row: HTMLTableRowElement, handle: HTMLElement, event: React.KeyboardEvent<HTMLElement>) => {
            if (!reorderRows) return;
            const table = tableRef.current;
            const tbody = row.parentElement;
            if (!table || !tbody) return;

            if (event.key === ' ' || event.key === 'Enter') {
                event.preventDefault();
                event.stopPropagation();
                if (!rowKbStateRef.current) {
                    const rows = getBodyDataRows(table);
                    rowKbStateRef.current = { row, handle, startIdx: rows.indexOf(row), snapshot: rows.slice() };
                    handle.setAttribute('aria-pressed', 'true');
                    row.classList.add('vibe-table-row-dragging');
                } else {
                    const st = rowKbStateRef.current;
                    const endIdx = getBodyDataRows(table).indexOf(st.row);
                    st.handle.setAttribute('aria-pressed', 'false');
                    st.row.classList.remove('vibe-table-row-dragging');
                    rowKbStateRef.current = null;
                    if (endIdx !== st.startIdx && endIdx >= 0) {
                        const nextValues = getBodyDataRows(table).map((r, i) => r.getAttribute('data-row-pk') ?? r.id ?? String(i));
                        onRowReorder?.(st.startIdx, endIdx, nextValues);
                        setStatusAnnouncement(`Row moved from position ${st.startIdx + 1} to ${endIdx + 1}`);
                    }
                }
                return;
            }

            if (event.key === 'Escape' && rowKbStateRef.current) {
                event.preventDefault();
                event.stopPropagation();
                const st = rowKbStateRef.current;
                st.snapshot.forEach((r) => moveDomNodeBefore(tbody, r, null));
                st.handle.setAttribute('aria-pressed', 'false');
                st.row.classList.remove('vibe-table-row-dragging');
                st.handle.focus?.({ preventScroll: true });
                rowKbStateRef.current = null;
                setStatusAnnouncement('Reorder cancelled');
                return;
            }

            if (rowKbStateRef.current && (event.key === 'ArrowUp' || event.key === 'ArrowDown')) {
                event.preventDefault();
                event.stopPropagation();
                const rows = getBodyDataRows(table);
                const idx = rows.indexOf(row);
                const nextIdx = event.key === 'ArrowUp' ? Math.max(0, idx - 1) : Math.min(rows.length - 1, idx + 1);
                if (nextIdx !== idx) {
                    const refNode = nextIdx > idx ? (rows[nextIdx + 1] ?? null) : rows[nextIdx];
                    moveDomNodeBefore(tbody, row, refNode);
                    row.scrollIntoView?.({ block: 'nearest', inline: 'nearest' });
                    handle.focus?.({ preventScroll: true });
                }
            }
        },
        [onRowReorder, reorderRows],
    );

    const startColReorderDrag = React.useCallback(
        (th: HTMLTableCellElement, handle: HTMLElement, event: React.PointerEvent<HTMLElement>, immediate = true) => {
            if (!reorderColumns || event.button !== 0) return;
            const table = tableRef.current;
            if (!table || tableHasMergedCells(table)) return;
            const ths = Array.from(table.querySelectorAll<HTMLTableCellElement>('thead tr:first-child > th'));
            const fromIdx = ths.indexOf(th);
            if (fromIdx < 0) return;

            if (immediate) {
                event.preventDefault();
                event.stopPropagation();
            }
            const pointerId = event.pointerId;
            const startX = event.clientX;
            let active = immediate;
            let targetIdx = fromIdx;

            const clearMarkers = () => {
                table.querySelectorAll('th.vibe-table-col-drop-start, th.vibe-table-col-drop-end').forEach((cell) => {
                    cell.classList.remove('vibe-table-col-drop-start', 'vibe-table-col-drop-end');
                });
            };

            const activate = () => {
                if (active) return;
                active = true;
                th.classList.add('vibe-table-col-dragging');
                document.body.classList.add('vibe-body-table-reordering');
                try { handle.setPointerCapture?.(pointerId); } catch {}
            };

            const onMove = (e: PointerEvent) => {
                if (e.pointerId !== pointerId) return;
                if (!active) {
                    if (Math.abs(e.clientX - startX) < 5) return;
                    activate();
                }
                const currentThs = Array.from(table.querySelectorAll<HTMLTableCellElement>('thead tr:first-child > th'));
                const rtl = typeof getComputedStyle === 'function' && getComputedStyle(table).direction === 'rtl';
                clearMarkers();
                for (let i = 0; i < currentThs.length; i++) {
                    const rect = currentThs[i].getBoundingClientRect();
                    const before = rtl ? e.clientX > rect.left + rect.width / 2 : e.clientX < rect.left + rect.width / 2;
                    if (before) {
                        if (i !== fromIdx) currentThs[i].classList.add('vibe-table-col-drop-start');
                        targetIdx = i > fromIdx ? i - 1 : i;
                        return;
                    }
                }
                const lastIdx = currentThs.length - 1;
                if (lastIdx >= 0 && lastIdx !== fromIdx) currentThs[lastIdx].classList.add('vibe-table-col-drop-end');
                targetIdx = lastIdx;
            };

            const cleanup = (commit: boolean) => {
                const wasActive = active;
                clearMarkers();
                th.classList.remove('vibe-table-col-dragging');
                document.body.classList.remove('vibe-body-table-reordering');
                document.removeEventListener('pointermove', onMove);
                document.removeEventListener('pointerup', onUp);
                document.removeEventListener('pointercancel', onCancel);
                document.removeEventListener('keydown', onEsc, true);
                try { if (handle.hasPointerCapture?.(pointerId)) handle.releasePointerCapture(pointerId); } catch {}

                if (wasActive && !immediate) {
                    const suppressClick = (clickEvt: MouseEvent) => {
                        clickEvt.preventDefault();
                        clickEvt.stopPropagation();
                    };
                    document.addEventListener('click', suppressClick, true);
                    setTimeout(() => document.removeEventListener('click', suppressClick, true), 0);
                }

                if (!wasActive) return;

                if (commit && targetIdx !== fromIdx && moveTableColumnDom(table, fromIdx, targetIdx)) {
                    handle.focus?.({ preventScroll: true });
                    const order = Array.from(table.querySelectorAll<HTMLTableCellElement>('thead tr:first-child > th')).map((cell, i) => getHeaderColKey(cell, i));
                    setColumnKeysOrder(order);
                    onColumnReorder?.(fromIdx, targetIdx, order);
                    setStatusAnnouncement(`Column moved from position ${fromIdx + 1} to ${targetIdx + 1}`);
                } else if (!commit) {
                    setStatusAnnouncement('Reorder cancelled');
                }
            };

            const onUp = (e: PointerEvent) => { if (e.pointerId === pointerId) cleanup(true); };
            const onCancel = (e: PointerEvent) => { if (e.pointerId === pointerId) cleanup(false); };
            const onEsc = (e: KeyboardEvent) => { if (active && e.key === 'Escape') { e.preventDefault(); e.stopPropagation(); cleanup(false); } };

            if (active) {
                th.classList.add('vibe-table-col-dragging');
                document.body.classList.add('vibe-body-table-reordering');
                try { handle.setPointerCapture?.(pointerId); } catch {}
            }
            document.addEventListener('pointermove', onMove);
            document.addEventListener('pointerup', onUp);
            document.addEventListener('pointercancel', onCancel);
            document.addEventListener('keydown', onEsc, true);
        },
        [onColumnReorder, reorderColumns],
    );

    const handleColReorderKeyDown = React.useCallback(
        (th: HTMLTableCellElement, handle: HTMLElement, event: React.KeyboardEvent<HTMLElement>) => {
            if (!reorderColumns) return;
            const table = tableRef.current;
            if (!table || tableHasMergedCells(table)) return;

            if (event.key === ' ' || event.key === 'Enter') {
                event.preventDefault();
                event.stopPropagation();
                if (!colKbStateRef.current) {
                    const ths = Array.from(table.querySelectorAll<HTMLTableCellElement>('thead tr:first-child > th'));
                    colKbStateRef.current = { th, handle, startIdx: ths.indexOf(th) };
                    handle.setAttribute('aria-pressed', 'true');
                    th.classList.add('vibe-table-col-dragging');
                } else {
                    const st = colKbStateRef.current;
                    const ths = Array.from(table.querySelectorAll<HTMLTableCellElement>('thead tr:first-child > th'));
                    const endIdx = ths.indexOf(st.th);
                    st.handle.setAttribute('aria-pressed', 'false');
                    st.th.classList.remove('vibe-table-col-dragging');
                    colKbStateRef.current = null;
                    if (endIdx !== st.startIdx && endIdx >= 0) {
                        const order = ths.map((cell, i) => getHeaderColKey(cell, i));
                        setColumnKeysOrder(order);
                        onColumnReorder?.(st.startIdx, endIdx, order);
                        setStatusAnnouncement(`Column moved from position ${st.startIdx + 1} to ${endIdx + 1}`);
                    }
                }
                return;
            }

            if (event.key === 'Escape' && colKbStateRef.current) {
                event.preventDefault();
                event.stopPropagation();
                const st = colKbStateRef.current;
                const ths = Array.from(table.querySelectorAll<HTMLTableCellElement>('thead tr:first-child > th'));
                const curIdx = ths.indexOf(st.th);
                if (curIdx !== st.startIdx && curIdx >= 0) moveTableColumnDom(table, curIdx, st.startIdx);
                st.handle.setAttribute('aria-pressed', 'false');
                st.th.classList.remove('vibe-table-col-dragging');
                st.handle.focus?.({ preventScroll: true });
                colKbStateRef.current = null;
                setStatusAnnouncement('Reorder cancelled');
                return;
            }

            if (colKbStateRef.current && (event.key === 'ArrowLeft' || event.key === 'ArrowRight')) {
                event.preventDefault();
                event.stopPropagation();
                const rtl = typeof getComputedStyle === 'function' && getComputedStyle(table).direction === 'rtl';
                const ths = Array.from(table.querySelectorAll<HTMLTableCellElement>('thead tr:first-child > th'));
                const idx = ths.indexOf(th);
                const dir = (event.key === 'ArrowRight' ? 1 : -1) * (rtl ? -1 : 1);
                const nextIdx = Math.max(0, Math.min(ths.length - 1, idx + dir));
                if (nextIdx !== idx && moveTableColumnDom(table, idx, nextIdx)) {
                    handle.focus?.({ preventScroll: true });
                }
            }
        },
        [onColumnReorder, reorderColumns],
    );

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
        if (!animation) return;
        animateTableBody(tableRef.current?.tBodies?.[0]);
    }, [animation]);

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

    const activeSelectedKeysRef = React.useRef(activeSelectedKeys);
    const orderedKeysRef = React.useRef(orderedKeys);
    activeSelectedKeysRef.current = activeSelectedKeys;
    orderedKeysRef.current = orderedKeys;

    const onCheckboxChange = React.useCallback(
        (cb: HTMLInputElement) => {
            const table = tableRef.current;
            if (!table || !selectable || cb.closest('.vibe-editable')) return;
            const thead = table.querySelector('thead');
            if (thead && thead.contains(cb)) {
                const nextChecked = Boolean(cb.checked);
                commitSelection(nextChecked ? [...orderedKeysRef.current] : [], true);
                return;
            }
            const row = cb.closest<HTMLTableRowElement>('tr[data-row-pk]');
            if (!row) return;
            const pk = row.getAttribute('data-row-pk') ?? '';
            if (!pk) return;
            const currentKeys = activeSelectedKeysRef.current;
            const next = cb.checked
                ? Array.from(new Set([...currentKeys, pk]))
                : currentKeys.filter((k) => k !== pk);
            commitSelection(next, true);
        },
        [commitSelection, selectable],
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
                    if (!cell) return '';
                    if (cell.dataset && cell.dataset.value !== undefined) {
                        return String(cell.dataset.value).trim();
                    }
                    const timeEl = cell.querySelector('time[datetime]');
                    if (timeEl) {
                        const dt = timeEl.getAttribute('datetime');
                        if (dt !== null && dt !== '') return dt.trim();
                    }
                    return (cell.innerText || cell.textContent || '').trim();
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
            setStatusAnnouncement(`Sorted by ${headerText}, ${nextDir === 'asc' ? 'ascending' : 'descending'}, ${rows.length} rows`);
            return { colIndex, direction: nextDir };
        });
    }, []);

    const registerRowKey = React.useCallback((_key: string, _defaultSelected: boolean) => {
        // Maintained declaratively through layout sync above
    }, []);

    const normalizedMaxHeight =
        maxHeight !== undefined && maxHeight !== null && String(maxHeight).trim() !== ''
            ? typeof maxHeight === 'number' || /^\d+(?:\.\d+)?$/.test(String(maxHeight).trim())
                ? `${String(maxHeight).trim()}px`
                : String(maxHeight).trim()
            : undefined;
    const hasExplicitHeightClass = /(?:^|\s)(?:!?(?:max-h|h)-)/.test(`${wrapperClassName ?? ''} ${containerClass ?? ''}`);
    const isScrollableViewport = Boolean(normalizedMaxHeight || stickyHeader || stickyFooter || hasExplicitHeightClass);
    const overflowClass = isScrollableViewport ? 'vibe-table-scrollable overflow-auto' : 'overflow-x-auto';

    usePinnedColumns(tableRef, {
        hasPinnedClass: 'vibe-table-has-pinned',
        deps: [columnKeysOrder, activeColumnWidths, activeSize, children],
    });

    const containerSurface =
        variant === 'flush'
            ? `vibe-table-flush w-full ${overflowClass}`
            : `w-full ${overflowClass} border border-table-border bg-card text-card-foreground shadow-2xs`;

    const variantClasses = (() => {
        if (variant === 'striped') return '[&_tbody_tr:nth-child(even)]:bg-muted/40 dark:[&_tbody_tr:nth-child(even)]:bg-muted/20';
        if (variant === 'bordered') return 'border-collapse [&_th]:border [&_th]:border-table-border [&_td]:border [&_td]:border-table-border';
        return '';
    })();

    const confirmMsg = (confirmUnselectLabels?.message ?? 'Are you sure you want to clear :count selected items?').replace(
        ':count',
        String(confirmModalState.count),
    );

    const activeSelectedSet = React.useMemo(() => new Set(activeSelectedKeys), [activeSelectedKeys]);

    const tableContextValue = React.useMemo(
        () => ({
            selectable,
            registerRowKey,
            sortState,
            onTriggerDomSort,
            onCheckboxChange,
            resizable,
            reorderRows,
            reorderColumns,
            columnWidths: activeColumnWidths,
            activeResizeKey,
            registerColumnMeta,
            startResize,
            resetColumnWidth,
            handleResizeKeyDown,
            startColReorderDrag,
            handleColReorderKeyDown,
            startRowReorderDrag,
            handleRowReorderKeyDown,
        }),
        [
            selectable,
            registerRowKey,
            sortState,
            onTriggerDomSort,
            onCheckboxChange,
            resizable,
            reorderRows,
            reorderColumns,
            activeColumnWidths,
            activeResizeKey,
            registerColumnMeta,
            startResize,
            resetColumnWidth,
            handleResizeKeyDown,
            startColReorderDrag,
            handleColReorderKeyDown,
            startRowReorderDrag,
            handleRowReorderKeyDown,
        ],
    );

    return (
        <TableContext.Provider value={tableContextValue}>
            <TableSelectionContext.Provider value={activeSelectedSet}>
            {showSizeControl ? (
                <div className="vibe-table-toolbar mb-2 flex flex-wrap items-center justify-between gap-2 text-xs">
                    <div
                        className="inline-flex items-center gap-0.5 rounded-lg border border-border bg-muted/40 p-0.5"
                        role="group"
                        aria-label="Table size"
                    >
                        {(
                            [
                                ['sm', 'Compact'],
                                ['md', 'Default'],
                                ['lg', 'Relaxed'],
                            ] as Array<[TableSize, string]>
                        ).map(([sz, label]) => (
                            <button
                                key={sz}
                                type="button"
                                aria-pressed={activeSize === sz}
                                onClick={() => handleSizeSelect(sz)}
                                className={cn(
                                    'rounded-md px-2.5 py-1 text-[11px] font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                                    activeSize === sz
                                        ? 'bg-background text-foreground shadow-2xs'
                                        : 'text-muted-foreground hover:text-foreground',
                                )}
                            >
                                {label}
                            </button>
                        ))}
                    </div>
                    {resizable && hasExplicitWidths ? (
                        <Button type="button" variant="secondary" size="xs" onClick={resetAllWidths}>
                            Reset widths
                        </Button>
                    ) : null}
                </div>
            ) : null}

            <div
                role="region"
                tabIndex={0}
                aria-label={typeof caption === 'string' ? caption : 'Table'}
                style={normalizedMaxHeight ? ({ '--vibe-table-max-height': normalizedMaxHeight } as React.CSSProperties) : undefined}
                className={cn(
                    'vibe-table-wrapper focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                    containerSurface,
                    containerClass,
                    wrapperClassName,
                )}
            >
                <div className="vibe-table-status sr-only" role="status" aria-live="polite">
                    {statusAnnouncement}
                </div>
                <table
                    ref={mergeRefs(tableRef, ref)}
                    onChange={handleNativeChange}
                    {...(animation ? {} : ({ 'vibe:table:animation': 'false' } as Record<string, string>))}
                    className={cn(
                        'vibe-table w-full text-left caption-bottom select-text',
                        `vibe-table-size-${activeSize}`,
                        selectable && 'vibe-table-selectable vibe-datatable-drag-select',
                        resizable && 'vibe-table-resizable',
                        reorderColumns && 'vibe-table-col-reorder',
                        hasExplicitWidths && 'vibe-table-resized',
                        stickyHeader && 'vibe-table-sticky-header',
                        stickyFooter && 'vibe-table-sticky-footer',
                        variantClasses,
                        hoverable && '[&_tbody_tr]:transition-colors [&_tbody_tr:hover]:bg-table-row-hover',
                        className,
                    )}
                    {...props}
                >
                    {caption ? <caption className="mt-4 text-xs text-muted-foreground p-3">{caption}</caption> : null}
                    {(resizable || hasDeclaredWidths) && columnKeysOrder.length > 0 ? (
                        <colgroup>
                            {columnKeysOrder.map((key) => {
                                if (resizable) {
                                    return <col key={key} />;
                                }
                                const explicit = activeColumnWidths[key];
                                const declared = columnMetaRef.current[key]?.width;
                                const styleWidth =
                                    explicit !== undefined
                                        ? `${explicit}px`
                                        : declared !== undefined
                                          ? typeof declared === 'number'
                                              ? `${declared}px`
                                              : declared
                                          : undefined;
                                return <col key={key} style={styleWidth ? { width: styleWidth } : undefined} />;
                            })}
                        </colgroup>
                    ) : null}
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
            </TableSelectionContext.Provider>
        </TableContext.Provider>
    );
});

Table.displayName = 'Table';

export interface TableHeaderProps extends React.HTMLAttributes<HTMLTableSectionElement> {
    sticky?: boolean;
}

export const TableHeader = React.forwardRef<HTMLTableSectionElement, TableHeaderProps>(function TableHeader(
    { sticky = false, className, ...props },
    ref,
) {
    return (
        <TableSectionContext.Provider value="header">
            <thead
                ref={ref}
                className={cn(
                    'vibe-table-header border-b border-table-border bg-table-header text-table-header-foreground font-medium text-xs',
                    sticky && 'sticky top-0 bg-table-header z-10 shadow-2xs',
                    className,
                )}
                {...props}
            />
        </TableSectionContext.Provider>
    );
});

TableHeader.displayName = 'TableHeader';

export const TableBody = React.forwardRef<HTMLTableSectionElement, React.HTMLAttributes<HTMLTableSectionElement>>(
    function TableBody({ className, ...props }, ref) {
        return (
            <TableSectionContext.Provider value="body">
                <tbody ref={ref} className={cn('vibe-table-rows divide-y divide-table-border text-foreground', className)} {...props} />
            </TableSectionContext.Provider>
        );
    },
);

TableBody.displayName = 'TableBody';

export interface TableFooterProps extends React.HTMLAttributes<HTMLTableSectionElement> {
    sticky?: boolean;
}

export const TableFooter = React.forwardRef<HTMLTableSectionElement, TableFooterProps>(function TableFooter(
    { sticky = false, className, ...props },
    ref,
) {
    return (
        <TableSectionContext.Provider value="footer">
            <tfoot
                ref={ref}
                className={cn(
                    'vibe-table-footer border-t-2 border-table-border bg-table-footer font-medium text-xs text-table-header-foreground',
                    sticky && 'sticky bottom-0 bg-table-footer z-15 shadow-2xs',
                    className,
                )}
                {...props}
            />
        </TableSectionContext.Provider>
    );
});

TableFooter.displayName = 'TableFooter';

export interface TableRowProps extends React.HTMLAttributes<HTMLTableRowElement> {
    selected?: boolean;
    clickable?: boolean;
    value?: string | number;
    reorderable?: boolean;
}

export const TableRow = React.forwardRef<HTMLTableRowElement, TableRowProps>(function TableRow(
    { selected = false, clickable = false, value, reorderable, className, children, ...props },
    ref,
) {
    const rowRef = React.useRef<HTMLTableRowElement | null>(null);
    const tableCtx = React.useContext(TableContext);
    const selectedSet = React.useContext(TableSelectionContext);
    const sectionCtx = React.useContext(TableSectionContext);
    const rowPk = value !== undefined ? String(value) : undefined;
    const isSelected = Boolean(selected || (rowPk && tableCtx?.selectable && selectedSet?.has(rowPk)));
    const isRowReorderable = sectionCtx === 'body' && (reorderable ?? Boolean(tableCtx?.reorderRows));

    const enhancedChildren = React.useMemo(() => {
        if (!isRowReorderable || !tableCtx) return children;
        const arr = React.Children.toArray(children);
        if (arr.length === 0) return children;
        const first = arr[0];
        if (!React.isValidElement(first)) return children;
        const firstProps = first.props as { children?: React.ReactNode };
        const grip = (
            <button
                key="__vibe_row_grip"
                type="button"
                aria-pressed="false"
                aria-label={`Reorder row ${rowPk ?? ''}`.trim()}
                title="Reorder row (Space to pick up, arrows to move)"
                onPointerDown={(e) => {
                    if (rowRef.current) tableCtx.startRowReorderDrag(rowRef.current, e.currentTarget, e);
                }}
                onKeyDown={(e) => {
                    if (rowRef.current) tableCtx.handleRowReorderKeyDown(rowRef.current, e.currentTarget, e);
                }}
                onClick={(e) => e.stopPropagation()}
                className="vibe-table-reorder-handle inline-flex items-center justify-center size-5 mr-1.5 -ml-1 rounded text-muted-foreground/60 hover:text-foreground hover:bg-muted/80 align-middle focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
            >
                <svg className="size-3.5 pointer-events-none" aria-hidden="true" viewBox="0 0 24 24" fill="currentColor">
                    <circle cx="9" cy="6" r="1.5" />
                    <circle cx="15" cy="6" r="1.5" />
                    <circle cx="9" cy="12" r="1.5" />
                    <circle cx="15" cy="12" r="1.5" />
                    <circle cx="9" cy="18" r="1.5" />
                    <circle cx="15" cy="18" r="1.5" />
                </svg>
            </button>
        );
        arr[0] = React.cloneElement(first as React.ReactElement<{ children?: React.ReactNode }>, {
            children: (
                <>
                    {grip}
                    {firstProps.children}
                </>
            ),
        });
        return arr;
    }, [children, isRowReorderable, rowPk, tableCtx]);

    return (
        <tr
            ref={mergeRefs(rowRef, ref)}
            data-row-pk={rowPk}
            aria-selected={tableCtx?.selectable ? (isSelected ? 'true' : 'false') : undefined}
            className={cn(
                'vibe-table-row group/row transition-colors',
                isSelected && 'is-selected bg-primary/5 hover:bg-primary/10 dark:bg-primary/10 dark:hover:bg-primary/15',
                clickable && 'cursor-pointer active:bg-muted/70',
                className,
            )}
            {...props}
        >
            {enhancedChildren}
        </tr>
    );
});

TableRow.displayName = 'TableRow';

export interface TableHeadProps extends React.ThHTMLAttributes<HTMLTableCellElement> {
    align?: 'left' | 'center' | 'right';
    sortable?: boolean;
    sorted?: boolean;
    direction?: 'asc' | 'desc' | null;
    onSort?: () => void;
    columnKey?: string;
    width?: number | string;
    minWidth?: number;
    maxWidth?: number;
    resizable?: boolean;
    reorderable?: boolean;
    pin?: 'left' | 'right';
}

export const TableHead = React.forwardRef<HTMLTableCellElement, TableHeadProps>(function TableHead(
    {
        align = 'left',
        sortable = false,
        sorted,
        direction = null,
        onSort,
        columnKey,
        width,
        minWidth,
        maxWidth,
        resizable,
        reorderable,
        pin,
        scope,
        style,
        className,
        children,
        ...props
    },
    ref,
) {
    const thRef = React.useRef<HTMLTableCellElement | null>(null);
    const tableCtx = React.useContext(TableContext);
    const labelText = typeof children === 'string' ? children : '';
    const resolvedKey =
        columnKey || (labelText ? labelText.trim().toLowerCase().replace(/[^a-z0-9]+/g, '_') : '');

    React.useLayoutEffect(() => {
        if (!tableCtx || !resolvedKey) return;
        if (width !== undefined || minWidth !== undefined || maxWidth !== undefined) {
            tableCtx.registerColumnMeta(resolvedKey, { width, minWidth, maxWidth });
        }
    }, [maxWidth, minWidth, resolvedKey, tableCtx, width]);

    const isControlledSort = sorted !== undefined || onSort !== undefined;
    const isDomMatch =
        !isControlledSort &&
        Boolean(sortable && thRef.current && tableCtx?.sortState && thRef.current.cellIndex === tableCtx.sortState.colIndex);

    const activeSorted = isControlledSort ? Boolean(sorted) : isDomMatch;
    const activeDirection = isControlledSort ? direction : isDomMatch ? tableCtx?.sortState?.direction ?? null : null;
    const isResizable = resizable ?? Boolean(tableCtx?.resizable);
    const isReorderable = reorderable ?? Boolean(tableCtx?.reorderColumns);

    const alignClass = align === 'center' ? 'text-center' : align === 'right' ? 'text-right' : 'text-left';
    const sortedClass =
        activeSorted && activeDirection === 'asc'
            ? 'is-sorted-asc'
            : activeSorted && activeDirection === 'desc'
              ? 'is-sorted-desc'
              : '';

    const mergedStyle: React.CSSProperties | undefined =
        !isResizable && width !== undefined
            ? { width: typeof width === 'number' ? `${width}px` : width, ...style }
            : style;

    const resolvedPin = pin === 'left' || pin === 'right' ? pin : undefined;

    return (
        <th
            ref={mergeRefs(thRef, ref)}
            scope={scope ?? 'col'}
            data-vibe-col-key={resolvedKey || undefined}
            data-vibe-pin={resolvedPin}
            aria-sort={sortable && activeSorted && activeDirection ? (activeDirection === 'asc' ? 'ascending' : 'descending') : undefined}
            style={mergedStyle}
            onPointerDown={
                isReorderable && tableCtx
                    ? (e) => {
                          const target = e.target as HTMLElement | null;
                          if (target?.closest('.vibe-table-resize-handle, .vibe-table-col-handle, input, select, textarea, label')) return;
                          tableCtx.startColReorderDrag(e.currentTarget, e.currentTarget, e, false);
                      }
                    : undefined
            }
            className={cn(
                'vibe-table-column font-semibold text-foreground select-none transition-colors whitespace-nowrap',
                alignClass,
                sortable && 'vibe-table-column-sortable group/col hover:text-foreground/90 cursor-pointer',
                !resolvedPin && (isResizable || isReorderable) && 'relative',
                resolvedPin && `vibe-table-pin-${resolvedPin}`,
                sortedClass,
                className,
            )}
            {...props}
        >
            {isReorderable && tableCtx ? (
                <button
                    type="button"
                    aria-pressed="false"
                    aria-label={`Reorder column ${labelText || resolvedKey}`}
                    title="Reorder column (Space to pick up, left/right arrows to move)"
                    onPointerDown={(e) => {
                        if (thRef.current) tableCtx.startColReorderDrag(thRef.current, e.currentTarget, e, true);
                    }}
                    onKeyDown={(e) => {
                        if (thRef.current) tableCtx.handleColReorderKeyDown(thRef.current, e.currentTarget, e);
                    }}
                    onClick={(e) => e.stopPropagation()}
                    className="vibe-table-reorder-handle vibe-table-col-handle inline-flex items-center justify-center size-4 rounded text-muted-foreground/70 hover:text-foreground hover:bg-muted/80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                >
                    <svg className="size-3 pointer-events-none" aria-hidden="true" viewBox="0 0 24 24" fill="currentColor">
                        <circle cx="9" cy="6" r="1.5" />
                        <circle cx="15" cy="6" r="1.5" />
                        <circle cx="9" cy="12" r="1.5" />
                        <circle cx="15" cy="12" r="1.5" />
                        <circle cx="9" cy="18" r="1.5" />
                        <circle cx="15" cy="18" r="1.5" />
                    </svg>
                </button>
            ) : null}

            <div
                className={cn(
                    'inline-flex items-center gap-1 w-full min-w-0',
                    align === 'center' ? 'justify-center' : align === 'right' ? 'justify-end' : 'justify-start',
                )}
            >
                {sortable ? (
                    <button
                        type="button"
                        aria-description="Sortable"
                        onClick={() => {
                            if (onSort) {
                                onSort();
                            } else if (thRef.current) {
                                tableCtx?.onTriggerDomSort(thRef.current);
                            }
                        }}
                        className={cn(
                            'inline-flex items-center gap-1.5 min-w-0 flex-1 font-semibold text-foreground select-none cursor-pointer group/col hover:text-foreground/90 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-sm',
                            align === 'center' ? 'justify-center' : align === 'right' ? 'justify-end' : 'justify-start',
                        )}
                    >
                        <span className="truncate">{children}</span>
                        <span className="inline-flex shrink-0" aria-hidden="true">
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
                    <span className="truncate">{children}</span>
                )}
            </div>

            {isResizable && tableCtx ? (
                <button
                    type="button"
                    role="separator"
                    aria-orientation="vertical"
                    aria-label={`Resize column ${labelText || resolvedKey}`}
                    onPointerDown={(e) => {
                        if (thRef.current) {
                            const key = resolvedKey || String(thRef.current.cellIndex);
                            tableCtx.startResize(key, thRef.current.cellIndex, e);
                        }
                    }}
                    onDoubleClick={(e) => {
                        e.stopPropagation();
                        if (thRef.current) {
                            const key = resolvedKey || String(thRef.current.cellIndex);
                            tableCtx.resetColumnWidth(key);
                        }
                    }}
                    onKeyDown={(e) => {
                        if (thRef.current) {
                            const key = resolvedKey || String(thRef.current.cellIndex);
                            tableCtx.handleResizeKeyDown(key, thRef.current.cellIndex, e);
                        }
                    }}
                    onClick={(e) => e.stopPropagation()}
                    className={cn(
                        'vibe-table-resize-handle',
                        resolvedKey && tableCtx.activeResizeKey === resolvedKey && 'is-resizing',
                    )}
                />
            ) : null}
        </th>
    );
});

TableHead.displayName = 'TableHead';

export interface TableCellProps extends React.TdHTMLAttributes<HTMLTableCellElement> {
    align?: 'left' | 'center' | 'right';
    variant?: 'default' | 'strong' | 'muted';
    nowrap?: boolean;
    pin?: 'left' | 'right';
}

export const TableCell = React.forwardRef<HTMLTableCellElement, TableCellProps>(function TableCell(
    { align = 'left', variant = 'default', nowrap = false, pin, className, ...props },
    ref,
) {
    const resolvedPin = pin === 'left' || pin === 'right' ? pin : undefined;
    const alignClass = align === 'center' ? 'text-center' : align === 'right' ? 'text-right' : 'text-left';
    const variantClass = variant === 'strong' ? 'font-semibold text-foreground' : variant === 'muted' ? 'text-muted-foreground' : 'text-foreground';

    return (
        <td
            ref={ref}
            data-vibe-pin={resolvedPin}
            className={cn(
                'vibe-table-cell align-middle',
                alignClass,
                variantClass,
                nowrap && 'whitespace-nowrap',
                resolvedPin && `vibe-table-pin-${resolvedPin}`,
                className,
            )}
            {...props}
        />
    );
});

TableCell.displayName = 'TableCell';

export interface TableEmptyProps extends Omit<React.HTMLAttributes<HTMLTableRowElement>, 'title'> {
    colSpan?: number;
    title?: React.ReactNode;
    description?: React.ReactNode;
    icon?: EmptyIconPreset | React.ReactNode;
    variant?: EmptyVariant;
    size?: EmptySize;
    actions?: React.ReactNode;
    children?: React.ReactNode;
}

export const TableEmpty = React.forwardRef<HTMLTableRowElement, TableEmptyProps>(function TableEmpty(
    {
        colSpan = 100,
        title = 'No data available',
        description,
        icon = 'search',
        variant = 'compact',
        size = 'md',
        actions,
        children,
        className,
        ...props
    },
    ref,
) {
    return (
        <tr ref={ref} className={cn('vibe-table-row vibe-table-empty hover:bg-transparent!', className)} {...props}>
            <td colSpan={colSpan} className="p-0">
                <Empty
                    variant={variant}
                    size={size}
                    icon={icon}
                    titleTag="p"
                    title={title}
                    description={description}
                    actions={actions}
                    className="py-12 px-4"
                >
                    {children}
                </Empty>
            </td>
        </tr>
    );
});

TableEmpty.displayName = 'TableEmpty';

export interface TablePaginationProps {
    page: number;
    totalPages: number;
    onPageChange: (nextPage: number) => void;
    totalItems?: number;
    className?: string;
}

export const TablePagination = React.forwardRef<HTMLDivElement, TablePaginationProps>(function TablePagination(
    {
        page,
        totalPages,
        onPageChange,
        totalItems,
        className,
    },
    ref,
) {
    return (
        <div ref={ref} className={cn('flex flex-wrap items-center justify-between gap-3 px-1 pt-3 text-xs text-muted-foreground', className)}>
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
});

TablePagination.displayName = 'TablePagination';
