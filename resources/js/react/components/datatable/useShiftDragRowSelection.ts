import * as React from 'react';

export interface ComputeDragRangeOptions {
    orderedKeys: string[];
    anchorKey: string;
    targetKey: string;
    baseKeys: Set<string>;
    selectMode: boolean;
    selectableKeys?: Set<string>;
}

export interface ComputeDragRangeResult {
    nextKeys: string[];
    rangeKeys: string[];
    deselectedAny: boolean;
}

/**
 * Pure inclusive range computation for Shift+Click and Shift+Drag row selection.
 * Mirrors resources/js/vibe/core.js attachShiftDragRowSelection semantics so
 * backtracking while dragging reverts previously painted rows cleanly.
 */
export function computeDragRangeSelection({
    orderedKeys,
    anchorKey,
    targetKey,
    baseKeys,
    selectMode,
    selectableKeys,
}: ComputeDragRangeOptions): ComputeDragRangeResult {
    const startIdx = orderedKeys.indexOf(anchorKey);
    const endIdx = orderedKeys.indexOf(targetKey);
    const next = new Set(baseKeys);

    if (startIdx === -1 || endIdx === -1) {
        return {
            nextKeys: Array.from(next),
            rangeKeys: [],
            deselectedAny: false,
        };
    }

    const lo = Math.min(startIdx, endIdx);
    const hi = Math.max(startIdx, endIdx);
    const rangeKeys: string[] = [];
    let deselectedAny = false;

    for (let idx = lo; idx <= hi; idx++) {
        const key = orderedKeys[idx];
        if (selectableKeys && !selectableKeys.has(key)) continue;
        rangeKeys.push(key);
        if (selectMode) {
            next.add(key);
        } else if (next.delete(key)) {
            deselectedAny = true;
        }
    }

    return {
        nextKeys: Array.from(next),
        rangeKeys,
        deselectedAny,
    };
}

function isInteractiveTarget(target: EventTarget | null): boolean {
    if (!(target instanceof Element)) return false;
    return Boolean(
        target.closest(
            'a[href], button:not(.vibe-editable-trigger), input, select, textarea, label, [role="button"]:not(.vibe-editable-trigger), .vibe-editable-editor, [contenteditable="true"]',
        ),
    );
}

export interface UseShiftDragRowSelectionOptions {
    tableRef: React.RefObject<HTMLTableElement | null>;
    enabled: boolean;
    escapeEnabled: boolean;
    orderedKeys: string[];
    selectableKeys: Set<string>;
    selectedKeys: string[];
    selectedTotalCount: number;
    onCommitSelection: (nextKeys: string[], meta: { selectMode: boolean; deselectedAny: boolean }) => void;
    onRequestEscapeConfirm: (count: number) => void;
    formatDragLabel: (selectMode: boolean, rangeCount: number) => string;
}

/**
 * Coordinates Shift+Click range selection, Shift+Drag marquee row selection
 * (with floating cursor pill & edge auto-scrolling), and Escape-to-unselect.
 */
export function useShiftDragRowSelection({
    tableRef,
    enabled,
    escapeEnabled,
    orderedKeys,
    selectableKeys,
    selectedKeys,
    selectedTotalCount,
    onCommitSelection,
    onRequestEscapeConfirm,
    formatDragLabel,
}: UseShiftDragRowSelectionOptions) {
    const anchorKeyRef = React.useRef<string | null>(null);
    const lastInteractedRef = React.useRef(false);
    const orderedKeysRef = React.useRef(orderedKeys);
    const selectableKeysRef = React.useRef(selectableKeys);
    const selectedKeysRef = React.useRef(selectedKeys);
    const onCommitRef = React.useRef(onCommitSelection);
    const formatDragLabelRef = React.useRef(formatDragLabel);
    const onEscapeConfirmRef = React.useRef(onRequestEscapeConfirm);

    orderedKeysRef.current = orderedKeys;
    selectableKeysRef.current = selectableKeys;
    selectedKeysRef.current = selectedKeys;
    onCommitRef.current = onCommitSelection;
    formatDragLabelRef.current = formatDragLabel;
    onEscapeConfirmRef.current = onRequestEscapeConfirm;

    React.useEffect(() => {
        if (!escapeEnabled || selectedTotalCount === 0) return;

        const onKeyDown = (event: KeyboardEvent) => {
            if (event.key !== 'Escape' || event.defaultPrevented || event.repeat || event.metaKey || event.ctrlKey || event.altKey || event.isComposing) {
                return;
            }
            if (typeof document !== 'undefined') {
                if (document.querySelector('dialog[open]')) return;
                const active = document.activeElement;
                const table = tableRef.current;
                const scopeRoot = table?.closest('.vibe-datatable-root, .vibe-table-wrapper') ?? table;
                const inFocusedScope = Boolean(scopeRoot && active && scopeRoot.contains(active));
                if (!inFocusedScope && !lastInteractedRef.current) return;
            }
            event.preventDefault();
            onEscapeConfirmRef.current(selectedTotalCount);
        };

        window.addEventListener('keydown', onKeyDown);
        return () => window.removeEventListener('keydown', onKeyDown);
    }, [escapeEnabled, selectedTotalCount, tableRef]);

    React.useEffect(() => {
        const table = tableRef.current;
        if (!table || !enabled || typeof window === 'undefined' || typeof document === 'undefined') {
            return;
        }

        const DRAG_THRESHOLD_PX = 2;
        let dragState: {
            anchorKey: string;
            targetKey: string;
            selectMode: boolean;
            baseKeys: Set<string>;
            startX: number;
            startY: number;
            clientX: number;
            clientY: number;
            started: boolean;
            activeRange: Set<string>;
        } | null = null;
        let pillEl: HTMLDivElement | null = null;
        let rafScrollId: number | null = null;
        let lastScrollTickAt = 0;
        let suppressNextClick = false;

        const updateShiftReadyCursor = (shiftKey: boolean) => {
            table.classList.toggle('vibe-table-shift-ready', shiftKey);
        };

        const removePill = () => {
            if (pillEl) {
                pillEl.remove();
                pillEl = null;
            }
        };

        const syncPill = (selectMode: boolean, count: number, x: number, y: number) => {
            if (!pillEl) {
                pillEl = document.createElement('div');
                pillEl.className = 'vibe-drag-select-indicator';
                pillEl.setAttribute('aria-hidden', 'true');
                document.body.appendChild(pillEl);
            }
            pillEl.classList.toggle('is-deselect', !selectMode);
            pillEl.textContent = formatDragLabelRef.current(selectMode, count);
            const vw = window.innerWidth || 1024;
            const vh = window.innerHeight || 768;
            const px = x + 164 > vw ? Math.max(8, x - 160) : x + 14;
            const py = y + 40 > vh ? Math.max(8, y - 34) : y + 14;
            pillEl.style.transform = `translate3d(${Math.round(px)}px, ${Math.round(py)}px, 0)`;
        };

        const clearPreviewClasses = () => {
            table.classList.remove('vibe-table-drag-selecting');
            document.body.classList.remove('vibe-body-drag-selecting');
            table.querySelectorAll('tbody > tr[data-row-pk]').forEach((tr) => {
                tr.classList.remove('vibe-row-drag-selecting', 'vibe-row-drag-deselecting');
            });
        };

        const applyPreview = (rangeKeys: string[], selectMode: boolean) => {
            const inRange = new Set(rangeKeys);
            table.querySelectorAll('tbody > tr[data-row-pk]').forEach((tr) => {
                const pk = tr.getAttribute('data-row-pk') || '';
                const hit = inRange.has(pk);
                tr.classList.toggle('vibe-row-drag-selecting', hit && selectMode);
                tr.classList.toggle('vibe-row-drag-deselecting', hit && !selectMode);
            });
        };

        const stopAutoScroll = () => {
            if (rafScrollId !== null) {
                cancelAnimationFrame(rafScrollId);
                rafScrollId = null;
            }
            lastScrollTickAt = 0;
        };

        const updateFromCoordinates = (clientX: number, clientY: number) => {
            if (!dragState) return;
            const rows = Array.from(table.querySelectorAll<HTMLTableRowElement>('tbody > tr[data-row-pk]'));
            if (rows.length === 0) return;

            let hitRow: HTMLTableRowElement | null = null;
            for (const row of rows) {
                const rect = row.getBoundingClientRect();
                if (clientY >= rect.top && clientY <= rect.bottom) {
                    hitRow = row;
                    break;
                }
            }
            if (!hitRow) {
                const firstRect = rows[0].getBoundingClientRect();
                const lastRect = rows[rows.length - 1].getBoundingClientRect();
                if (clientY < firstRect.top) hitRow = rows[0];
                else if (clientY > lastRect.bottom) hitRow = rows[rows.length - 1];
            }

            const nextTargetKey = hitRow?.getAttribute('data-row-pk');
            if (nextTargetKey && selectableKeysRef.current.has(nextTargetKey)) {
                dragState.targetKey = nextTargetKey;
            }

            const result = computeDragRangeSelection({
                orderedKeys: orderedKeysRef.current,
                anchorKey: dragState.anchorKey,
                targetKey: dragState.targetKey,
                baseKeys: dragState.baseKeys,
                selectMode: dragState.selectMode,
                selectableKeys: selectableKeysRef.current,
            });
            dragState.activeRange = new Set(result.rangeKeys);
            applyPreview(result.rangeKeys, dragState.selectMode);
            syncPill(dragState.selectMode, result.rangeKeys.length, clientX, clientY);
        };

        const tickAutoScroll = (now: number) => {
            if (!dragState || !dragState.started) {
                stopAutoScroll();
                return;
            }
            const dt = lastScrollTickAt ? Math.min(0.05, (now - lastScrollTickAt) / 1000) : 0.016;
            lastScrollTickAt = now;
            const vh = window.innerHeight || 768;
            const edge = 72;
            let dy = 0;
            if (dragState.clientY < edge) dy = -((edge - dragState.clientY) / edge) * 900 * dt;
            else if (dragState.clientY > vh - edge) dy = ((dragState.clientY - (vh - edge)) / edge) * 900 * dt;

            if (dy !== 0) {
                window.scrollBy(0, dy);
                updateFromCoordinates(dragState.clientX, dragState.clientY);
            }
            rafScrollId = requestAnimationFrame(tickAutoScroll);
        };

        const finishDrag = (commit: boolean) => {
            stopAutoScroll();
            const active = dragState;
            dragState = null;
            removePill();
            clearPreviewClasses();

            if (!active) return;

            if (commit && (active.started || active.anchorKey)) {
                const result = computeDragRangeSelection({
                    orderedKeys: orderedKeysRef.current,
                    anchorKey: active.anchorKey,
                    targetKey: active.targetKey,
                    baseKeys: active.baseKeys,
                    selectMode: active.selectMode,
                    selectableKeys: selectableKeysRef.current,
                });
                onCommitRef.current(result.nextKeys, {
                    selectMode: active.selectMode,
                    deselectedAny: result.deselectedAny,
                });
                anchorKeyRef.current = active.targetKey;
                suppressNextClick = true;
                queueMicrotask(() => {
                    suppressNextClick = false;
                });
            }
        };

        const onMouseDown = (event: MouseEvent) => {
            if (event.button !== 0 || !event.shiftKey) return;
            if (isInteractiveTarget(event.target)) return;

            const tr = (event.target as Element | null)?.closest('tr[data-row-pk]');
            const pk = tr?.getAttribute('data-row-pk');
            if (!pk || !selectableKeysRef.current.has(pk)) return;

            event.preventDefault();
            lastInteractedRef.current = true;
            const baseKeys = new Set(selectedKeysRef.current);
            const anchor = anchorKeyRef.current && orderedKeysRef.current.includes(anchorKeyRef.current)
                ? anchorKeyRef.current
                : pk;
            const selectMode = !baseKeys.has(pk);

            dragState = {
                anchorKey: anchor,
                targetKey: pk,
                selectMode,
                baseKeys,
                startX: event.clientX,
                startY: event.clientY,
                clientX: event.clientX,
                clientY: event.clientY,
                started: false,
                activeRange: new Set([pk]),
            };

            table.classList.add('vibe-table-drag-selecting');
            document.body.classList.add('vibe-body-drag-selecting');
            updateFromCoordinates(event.clientX, event.clientY);
        };

        const onMouseMove = (event: MouseEvent) => {
            updateShiftReadyCursor(event.shiftKey);
            if (!dragState) return;
            dragState.clientX = event.clientX;
            dragState.clientY = event.clientY;
            const dist = Math.hypot(event.clientX - dragState.startX, event.clientY - dragState.startY);
            if (!dragState.started && dist >= DRAG_THRESHOLD_PX) {
                dragState.started = true;
                rafScrollId = requestAnimationFrame(tickAutoScroll);
            }
            updateFromCoordinates(event.clientX, event.clientY);
        };

        const onMouseUp = () => {
            if (dragState) {
                finishDrag(true);
            }
        };

        const onClickCapture = (event: MouseEvent) => {
            if (suppressNextClick) {
                event.preventDefault();
                event.stopPropagation();
                suppressNextClick = false;
                return;
            }
            const cb = (event.target as Element | null)?.closest('td.vibe-datatable-bulk-cell input[type="checkbox"]');
            if (cb) {
                const tr = cb.closest('tr[data-row-pk]');
                const pk = tr?.getAttribute('data-row-pk');
                if (pk && !event.shiftKey) {
                    anchorKeyRef.current = pk;
                    lastInteractedRef.current = true;
                }
            }
        };

        const onKeyEvent = (event: KeyboardEvent) => {
            updateShiftReadyCursor(event.shiftKey);
            if (event.key === 'Escape' && dragState) {
                event.preventDefault();
                finishDrag(false);
            }
        };

        table.addEventListener('mousedown', onMouseDown);
        document.addEventListener('mousemove', onMouseMove);
        document.addEventListener('mouseup', onMouseUp);
        table.addEventListener('click', onClickCapture, true);
        window.addEventListener('keydown', onKeyEvent);
        window.addEventListener('keyup', onKeyEvent);

        return () => {
            finishDrag(false);
            updateShiftReadyCursor(false);
            table.removeEventListener('mousedown', onMouseDown);
            document.removeEventListener('mousemove', onMouseMove);
            document.removeEventListener('mouseup', onMouseUp);
            table.removeEventListener('click', onClickCapture, true);
            window.removeEventListener('keydown', onKeyEvent);
            window.removeEventListener('keyup', onKeyEvent);
        };
    }, [enabled, tableRef]);

    const recordRowCheckboxClick = React.useCallback((rowKey: string, shiftKey: boolean) => {
        lastInteractedRef.current = true;
        if (!shiftKey || !anchorKeyRef.current || !orderedKeysRef.current.includes(anchorKeyRef.current)) {
            anchorKeyRef.current = rowKey;
            return false;
        }
        const baseKeys = new Set(selectedKeysRef.current);
        const selectMode = !baseKeys.has(rowKey);
        const result = computeDragRangeSelection({
            orderedKeys: orderedKeysRef.current,
            anchorKey: anchorKeyRef.current,
            targetKey: rowKey,
            baseKeys,
            selectMode,
            selectableKeys: selectableKeysRef.current,
        });
        onCommitRef.current(result.nextKeys, {
            selectMode,
            deselectedAny: result.deselectedAny,
        });
        anchorKeyRef.current = rowKey;
        return true;
    }, []);

    return { recordRowCheckboxClick };
}
