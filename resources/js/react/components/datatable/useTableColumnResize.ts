import * as React from 'react';

export interface TableColumnResizeLimits {
    minWidth?: number;
    maxWidth?: number;
    initialWidth?: number;
}

export interface UseTableColumnResizeOptions {
    tableRef: React.RefObject<HTMLTableElement | null>;
    enabled: boolean;
    columnKeys: string[];
    controlledWidths?: Record<string, number>;
    defaultWidths?: Record<string, number>;
    onWidthsChange?: (widths: Record<string, number>) => void;
    minWidth?: number;
    maxWidth?: number;
    columnLimits?: Record<string, TableColumnResizeLimits>;
    declaredWidths?: Record<string, number | string>;
    storageKey?: string;
    onAnnounce?: (message: string) => void;
}

function readStoredWidths(storageKey?: string): Record<string, number> {
    if (!storageKey || typeof window === 'undefined') return {};
    try {
        const raw = window.localStorage.getItem(`${storageKey}:widths`);
        if (!raw) return {};
        const parsed = JSON.parse(raw);
        if (!parsed || typeof parsed !== 'object' || Array.isArray(parsed)) return {};
        const clean: Record<string, number> = {};
        for (const [key, val] of Object.entries(parsed)) {
            if (typeof val === 'number' && Number.isFinite(val) && val > 0) {
                clean[key] = Math.round(val);
            }
        }
        return clean;
    } catch {
        return {};
    }
}

function writeStoredWidths(storageKey: string | undefined, widths: Record<string, number>) {
    if (!storageKey || typeof window === 'undefined') return;
    try {
        if (Object.keys(widths).length === 0) {
            window.localStorage.removeItem(`${storageKey}:widths`);
        } else {
            window.localStorage.setItem(`${storageKey}:widths`, JSON.stringify(widths));
        }
    } catch {
        // Ignore storage quota or private mode failures
    }
}

function clampWidth(value: number, min: number, max?: number): number {
    const rounded = Math.round(value);
    const withMin = Math.max(min, rounded);
    return typeof max === 'number' && Number.isFinite(max) && max >= min ? Math.min(max, withMin) : withMin;
}

function parseWidthPx(value: number | string | undefined): number | undefined {
    if (typeof value === 'number' && Number.isFinite(value) && value > 0) return Math.round(value);
    if (typeof value === 'string') {
        const trimmed = value.trim();
        if (/^\d+(\.\d+)?(px)?$/.test(trimmed)) {
            const parsed = Number.parseFloat(trimmed);
            if (Number.isFinite(parsed) && parsed > 0) return Math.round(parsed);
        }
    }
    return undefined;
}

function syncTableWidthFromColgroup(
    table: HTMLTableElement | null,
    options?: {
        activeColIndex?: number;
        snapshotWidths?: Record<string, number>;
        columnKeys?: string[];
    },
) {
    if (!table) return;
    const cols = Array.from(table.querySelectorAll<HTMLTableColElement>('colgroup > col'));
    if (cols.length === 0) return;

    const ths = Array.from(table.querySelectorAll<HTMLTableCellElement>('thead tr:first-child > th'));
    const keys = options?.columnKeys ?? [];
    const snapshot = options?.snapshotWidths;
    const lastIdx = cols.length - 1;
    const colWidths: number[] = [];
    let hasAll = true;
    let total = 0;

    for (let i = 0; i < cols.length; i++) {
        const col = cols[i];
        const colKey = ths[i]?.getAttribute('data-vibe-col-key') || keys[i] || '';
        const parsedInline = Number.parseFloat(col.style.width);
        const snapVal = colKey && snapshot ? snapshot[colKey] : undefined;
        const val =
            Number.isFinite(parsedInline) && parsedInline > 0
                ? parsedInline
                : typeof snapVal === 'number' && Number.isFinite(snapVal) && snapVal > 0
                  ? snapVal
                  : 0;
        if (val > 0) {
            colWidths.push(val);
            total += val;
        } else {
            hasAll = false;
            colWidths.push(0);
        }
    }

    if (total === 0) {
        table.style.width = '';
        return;
    }

    const wrapperWidth = table.parentElement?.clientWidth ?? 0;
    const resizingLastCol = options?.activeColIndex === lastIdx;

    if (hasAll && wrapperWidth > 0 && total < wrapperWidth && !resizingLastCol) {
        for (let i = 0; i < lastIdx; i++) {
            cols[i].style.width = `${Math.round(colWidths[i])}px`;
        }
        cols[lastIdx].style.width = '';
        table.style.width = '100%';
    } else if (hasAll && total > 0) {
        for (let i = 0; i < cols.length; i++) {
            cols[i].style.width = `${Math.round(colWidths[i])}px`;
        }
        table.style.width = `${Math.round(total)}px`;
    } else if (total > 0 && wrapperWidth > 0 && total < wrapperWidth) {
        table.style.width = '100%';
    }
}

export function useTableColumnResize({
    tableRef,
    enabled,
    columnKeys,
    controlledWidths,
    defaultWidths,
    onWidthsChange,
    minWidth = 64,
    maxWidth,
    columnLimits,
    declaredWidths,
    storageKey,
    onAnnounce,
}: UseTableColumnResizeOptions) {
    const [uncontrolledWidths, setUncontrolledWidths] = React.useState<Record<string, number>>(() => ({
        ...(defaultWidths ?? {}),
        ...readStoredWidths(storageKey),
    }));
    const [activeResizeKey, setActiveResizeKey] = React.useState<string | null>(null);

    const activeWidths = controlledWidths ?? uncontrolledWidths;
    const activeWidthsRef = React.useRef(activeWidths);
    activeWidthsRef.current = activeWidths;

    const columnKeysRef = React.useRef(columnKeys);
    columnKeysRef.current = columnKeys;

    const controlledWidthsRef = React.useRef(controlledWidths);
    controlledWidthsRef.current = controlledWidths;

    const onWidthsChangeRef = React.useRef(onWidthsChange);
    onWidthsChangeRef.current = onWidthsChange;

    const onAnnounceRef = React.useRef(onAnnounce);
    onAnnounceRef.current = onAnnounce;

    const storageKeyRef = React.useRef(storageKey);
    storageKeyRef.current = storageKey;

    const columnLimitsRef = React.useRef(columnLimits);
    columnLimitsRef.current = columnLimits;

    const declaredWidthsRef = React.useRef(declaredWidths);
    declaredWidthsRef.current = declaredWidths;

    const minWidthRef = React.useRef(minWidth);
    minWidthRef.current = minWidth;

    const maxWidthRef = React.useRef(maxWidth);
    maxWidthRef.current = maxWidth;

    const dragStateRef = React.useRef<{
        pointerId: number;
        key: string;
        colIndex: number;
        startX: number;
        startWidth: number;
        min: number;
        max?: number;
        rtl: boolean;
        handle: HTMLElement | null;
        colEl: HTMLTableColElement | null;
        tableEl: HTMLTableElement | null;
        snapshotWidths: Record<string, number>;
        currentWidth: number;
        rafId: number | null;
        addedTableResized: boolean;
        addedDtResized: boolean;
    } | null>(null);

    const commitWidths = React.useCallback((next: Record<string, number>) => {
        if (controlledWidthsRef.current === undefined) {
            setUncontrolledWidths(next);
        }
        writeStoredWidths(storageKeyRef.current, next);
        onWidthsChangeRef.current?.(next);
        if (Object.keys(next).length === 0 && tableRef.current) {
            tableRef.current.style.width = '';
        }
    }, [tableRef]);

    const getColumnColElement = React.useCallback(
        (colIndex: number): HTMLTableColElement | null => {
            const table = tableRef.current;
            if (!table) return null;
            const cols = table.querySelectorAll<HTMLTableColElement>('colgroup > col');
            return cols[colIndex] ?? null;
        },
        [tableRef],
    );

    const captureBaselineIfNeeded = React.useCallback(
        (table: HTMLTableElement, targetKey: string): Record<string, number> => {
            const next = { ...activeWidthsRef.current };
            const ths = Array.from(table.querySelectorAll<HTMLTableCellElement>('thead tr:first-child > th'));
            const cols = table.querySelectorAll<HTMLTableColElement>('colgroup > col');
            const keys = columnKeysRef.current;
            const limitsMap = columnLimitsRef.current;
            const defaultMin = minWidthRef.current;
            const defaultMax = maxWidthRef.current;

            if (cols.length > 0 && ths.length > 0) {
                ths.forEach((th, idx) => {
                    const colKey = th.getAttribute('data-vibe-col-key') || keys[idx] || String(idx);
                    if (!colKey || colKey.startsWith('__prefix')) {
                        const rectWidth = th.getBoundingClientRect().width;
                        if (cols[idx] && rectWidth > 0 && !cols[idx].style.width) {
                            cols[idx].style.width = `${Math.round(rectWidth)}px`;
                        }
                        return;
                    }
                    if (next[colKey] === undefined || colKey === targetKey) {
                        const rectWidth = th.getBoundingClientRect().width;
                        if (rectWidth > 0 && next[colKey] === undefined) {
                            const lim = limitsMap?.[colKey];
                            next[colKey] = clampWidth(rectWidth, lim?.minWidth ?? defaultMin, lim?.maxWidth ?? defaultMax);
                            if (cols[idx]) {
                                cols[idx].style.width = `${next[colKey]}px`;
                            }
                        } else if (next[colKey] !== undefined && cols[idx]) {
                            cols[idx].style.width = `${next[colKey]}px`;
                        }
                    } else if (cols[idx]) {
                        cols[idx].style.width = `${next[colKey]}px`;
                    }
                });
            }
            return next;
        },
        [],
    );

    const cleanupDragRef = React.useRef<(commit: boolean) => void>(() => {});

    const onPointerMove = React.useCallback((event: PointerEvent) => {
        const st = dragStateRef.current;
        if (!st || event.pointerId !== st.pointerId) return;
        const deltaRaw = event.clientX - st.startX;
        const delta = st.rtl ? -deltaRaw : deltaRaw;
        st.currentWidth = clampWidth(st.startWidth + delta, st.min, st.max);

        if (st.rafId === null) {
            let ran = false;
            const id = requestAnimationFrame(() => {
                ran = true;
                const active = dragStateRef.current;
                if (!active) return;
                active.rafId = null;
                if (active.colEl) {
                    active.colEl.style.width = `${active.currentWidth}px`;
                }
                syncTableWidthFromColgroup(active.tableEl, {
                    activeColIndex: active.colIndex,
                    snapshotWidths: active.snapshotWidths,
                    columnKeys: columnKeysRef.current,
                });
            });
            if (!ran && dragStateRef.current === st) {
                st.rafId = id;
            }
        }
    }, []);

    const onPointerUp = React.useCallback((event: PointerEvent) => {
        const st = dragStateRef.current;
        if (!st || event.pointerId !== st.pointerId) return;
        cleanupDragRef.current(true);
    }, []);

    const onPointerCancel = React.useCallback((event: PointerEvent) => {
        const st = dragStateRef.current;
        if (!st || event.pointerId !== st.pointerId) return;
        cleanupDragRef.current(false);
    }, []);

    const onEscapeKey = React.useCallback((event: KeyboardEvent) => {
        if (event.key === 'Escape' && dragStateRef.current) {
            event.preventDefault();
            event.stopPropagation();
            cleanupDragRef.current(false);
        }
    }, []);

    const cleanupDrag = React.useCallback(
        (commit: boolean) => {
            const st = dragStateRef.current;
            if (!st) return;
            dragStateRef.current = null;

            if (st.rafId !== null) {
                cancelAnimationFrame(st.rafId);
            }

            if (typeof document !== 'undefined') {
                document.body.classList.remove('vibe-body-col-resizing');
                document.removeEventListener('pointermove', onPointerMove);
                document.removeEventListener('pointerup', onPointerUp);
                document.removeEventListener('pointercancel', onPointerCancel);
                document.removeEventListener('keydown', onEscapeKey, true);
            }

            try {
                if (st.handle && st.handle.hasPointerCapture?.(st.pointerId)) {
                    st.handle.releasePointerCapture(st.pointerId);
                }
            } catch {
                // Ignore if pointer capture already released
            }

            setActiveResizeKey(null);

            if (commit) {
                const finalWidths = { ...st.snapshotWidths, [st.key]: st.currentWidth };
                if (st.colEl) {
                    st.colEl.style.width = `${st.currentWidth}px`;
                }
                syncTableWidthFromColgroup(st.tableEl, {
                    activeColIndex: st.colIndex,
                    snapshotWidths: finalWidths,
                    columnKeys: columnKeysRef.current,
                });
                commitWidths(finalWidths);
                onAnnounceRef.current?.(`Column width set to ${st.currentWidth} pixels`);
            } else {
                // Restore original DOM width on cancel (Escape)
                if (st.colEl) {
                    const prev = activeWidthsRef.current[st.key];
                    st.colEl.style.width = prev ? `${prev}px` : '';
                }
                if (Object.keys(activeWidthsRef.current).length === 0 && st.tableEl) {
                    if (st.addedTableResized) st.tableEl.classList.remove('vibe-table-resized');
                    if (st.addedDtResized) st.tableEl.classList.remove('vibe-datatable-resized');
                    st.tableEl.style.width = '';
                } else {
                    syncTableWidthFromColgroup(st.tableEl, {
                        snapshotWidths: activeWidthsRef.current,
                        columnKeys: columnKeysRef.current,
                    });
                }
                onAnnounceRef.current?.('Column resize cancelled');
            }
        },
        [commitWidths, onEscapeKey, onPointerCancel, onPointerMove, onPointerUp],
    );

    cleanupDragRef.current = cleanupDrag;

    React.useEffect(() => {
        return () => {
            if (dragStateRef.current) {
                cleanupDragRef.current(false);
            }
        };
    }, []);

    React.useLayoutEffect(() => {
        if (!enabled || dragStateRef.current) return;
        const table = tableRef.current;
        if (!table) return;
        const cols = Array.from(table.querySelectorAll<HTMLTableColElement>('colgroup > col'));
        const ths = Array.from(table.querySelectorAll<HTMLTableCellElement>('thead tr:first-child > th'));
        const declared = declaredWidthsRef.current;
        const hasExplicit = Object.keys(activeWidths).length > 0;

        cols.forEach((col, idx) => {
            const key = ths[idx]?.getAttribute('data-vibe-col-key') || columnKeys[idx] || '';
            if (!key || key.startsWith('__prefix')) return;
            const explicit = activeWidths[key];
            if (explicit !== undefined) {
                col.style.width = `${Math.round(explicit)}px`;
            } else {
                const rawDeclared = declared?.[key];
                if (rawDeclared !== undefined && rawDeclared !== null) {
                    col.style.width = typeof rawDeclared === 'number' ? `${rawDeclared}px` : String(rawDeclared);
                } else {
                    col.style.width = '';
                }
            }
        });

        if (!hasExplicit) {
            table.style.width = '';
        } else {
            syncTableWidthFromColgroup(table, {
                snapshotWidths: activeWidths,
                columnKeys,
            });
        }
    }, [activeWidths, columnKeys, declaredWidths, enabled, tableRef]);

    const startResize = React.useCallback(
        (key: string, colIndex: number, event: React.PointerEvent<HTMLElement>) => {
            if (!enabled) return;
            if (event.button !== 0 || dragStateRef.current) return;
            event.preventDefault();
            event.stopPropagation();

            const table = tableRef.current;
            if (!table) return;

            const handle = event.currentTarget;
            const th = handle.closest('th');
            const rectWidth =
                th?.getBoundingClientRect().width ||
                activeWidthsRef.current[key] ||
                parseWidthPx(declaredWidthsRef.current?.[key]) ||
                120;
            const limits = columnLimitsRef.current?.[key];
            const min = limits?.minWidth ?? minWidthRef.current;
            const max = limits?.maxWidth ?? maxWidthRef.current;
            const snapshotWidths = captureBaselineIfNeeded(table, key);
            const colEl = getColumnColElement(colIndex);
            const rtl = typeof getComputedStyle === 'function' ? getComputedStyle(table).direction === 'rtl' : false;
            const startWidth = clampWidth(snapshotWidths[key] ?? rectWidth, min, max);
            const addedTableResized = !table.classList.contains('vibe-table-resized');
            const isDt = table.classList.contains('vibe-datatable-resizable');
            const addedDtResized = isDt && !table.classList.contains('vibe-datatable-resized');

            dragStateRef.current = {
                pointerId: event.pointerId,
                key,
                colIndex,
                startX: event.clientX,
                startWidth,
                min,
                max,
                rtl,
                handle,
                colEl,
                tableEl: table,
                snapshotWidths,
                currentWidth: startWidth,
                rafId: null,
                addedTableResized,
                addedDtResized,
            };

            setActiveResizeKey(key);
            table.classList.add('vibe-table-resized');
            if (isDt) {
                table.classList.add('vibe-datatable-resized');
            }
            syncTableWidthFromColgroup(table, {
                activeColIndex: colIndex,
                snapshotWidths,
                columnKeys: columnKeysRef.current,
            });
            document.body.classList.add('vibe-body-col-resizing');

            try {
                handle.setPointerCapture?.(event.pointerId);
            } catch {
                // jsdom does not implement setPointerCapture
            }

            document.addEventListener('pointermove', onPointerMove);
            document.addEventListener('pointerup', onPointerUp);
            document.addEventListener('pointercancel', onPointerCancel);
            document.addEventListener('keydown', onEscapeKey, true);
        },
        [
            captureBaselineIfNeeded,
            enabled,
            getColumnColElement,
            onEscapeKey,
            onPointerCancel,
            onPointerMove,
            onPointerUp,
            tableRef,
        ],
    );

    const resetColumnWidth = React.useCallback(
        (key: string) => {
            if (!enabled) return;
            const next = { ...activeWidthsRef.current };
            delete next[key];
            commitWidths(next);
            onAnnounceRef.current?.('Column width reset');
        },
        [commitWidths, enabled],
    );

    const resetAllWidths = React.useCallback(() => {
        if (!enabled) return;
        commitWidths({});
        onAnnounceRef.current?.('All column widths reset');
    }, [commitWidths, enabled]);

    const handleResizeKeyDown = React.useCallback(
        (key: string, colIndex: number, event: React.KeyboardEvent<HTMLElement>) => {
            if (!enabled) return;
            if (event.key === 'Home') {
                event.preventDefault();
                event.stopPropagation();
                resetColumnWidth(key);
                return;
            }
            if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;

            event.preventDefault();
            event.stopPropagation();
            const table = tableRef.current;
            const th = event.currentTarget.closest('th');
            const rtl = table && typeof getComputedStyle === 'function' ? getComputedStyle(table).direction === 'rtl' : false;
            const step = event.shiftKey ? 32 : 12;
            const delta = (event.key === 'ArrowRight' ? step : -step) * (rtl ? -1 : 1);
            const limits = columnLimitsRef.current?.[key];
            const min = limits?.minWidth ?? minWidthRef.current;
            const max = limits?.maxWidth ?? maxWidthRef.current;
            const baseWidth =
                activeWidthsRef.current[key] ??
                (th?.getBoundingClientRect().width ||
                    limits?.initialWidth ||
                    parseWidthPx(declaredWidthsRef.current?.[key]) ||
                    120);
            const nextWidth = clampWidth(baseWidth + delta, min, max);
            const colEl = getColumnColElement(colIndex);
            if (colEl) colEl.style.width = `${nextWidth}px`;
            const nextWidths = { ...activeWidthsRef.current, [key]: nextWidth };
            syncTableWidthFromColgroup(table, {
                activeColIndex: colIndex,
                snapshotWidths: nextWidths,
                columnKeys: columnKeysRef.current,
            });

            commitWidths(nextWidths);
            onAnnounceRef.current?.(`Column width set to ${nextWidth} pixels`);
        },
        [commitWidths, enabled, getColumnColElement, resetColumnWidth, tableRef],
    );

    const hasExplicitWidths = enabled && (Object.keys(activeWidths).length > 0 || activeResizeKey !== null);

    return {
        widths: activeWidths,
        activeResizeKey,
        hasExplicitWidths,
        startResize,
        resetColumnWidth,
        resetAllWidths,
        handleResizeKeyDown,
    };
}
