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
 * Pure inclusive range computation for Shift+Drag marquee row selection.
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

interface RegisteredTableEntry {
    table: HTMLElement;
    isEscapeEnabled: () => boolean;
    getSelectedCount: () => number;
    requestEscapeConfirm: (count: number) => void;
}

const registeredSelectionTables = new Map<HTMLElement, RegisteredTableEntry>();
let coordinatorAttached = false;
let lastInteractedSelectionTable: HTMLElement | null = null;
let confirmCooldownUntil = 0;

function hasOpenBlockingOverlay(): boolean {
    if (typeof document === 'undefined') return false;
    const alertDialogs = Array.from(document.querySelectorAll('[role="alertdialog"]'));
    if (alertDialogs.some((el) => el.getBoundingClientRect().height > 0)) {
        return true;
    }
    const openDialogs = Array.from(
        document.querySelectorAll('dialog[open], .vibe-modal[open], .vibe-modal-container[open], .vibe-lightbox-dialog[open], [role="dialog"]'),
    );
    for (const d of openDialogs) {
        const style = window.getComputedStyle(d);
        if (style.display !== 'none' && style.visibility !== 'hidden') {
            return true;
        }
    }
    return false;
}

function isFocusedEditableControl(): boolean {
    if (typeof document === 'undefined') return false;
    const active = document.activeElement;
    if (!(active instanceof HTMLElement)) return false;
    const tag = active.tagName;
    if (tag === 'INPUT') {
        const type = (active as HTMLInputElement).type;
        if (type !== 'checkbox' && type !== 'radio') return true;
        if (active.closest('.search-data, .vibe-search-input, [role="search"], .vibe-datatable-filter-popover')) {
            return true;
        }
        return false;
    }
    if (tag === 'TEXTAREA' || tag === 'SELECT') return true;
    if (active.isContentEditable) return true;
    return false;
}

function hasOpenMenuOrPopover(): boolean {
    if (typeof document === 'undefined') return false;
    const candidates = Array.from(
        document.querySelectorAll(
            '.vibe-dropdown-menu, .vibe-select-dropdown, .vibe-context-menu, .vibe-date-time-popover, [role="menu"], [role="listbox"]',
        ),
    );
    if (candidates.some((el) => (el as HTMLElement).offsetParent !== null)) return true;
    if (document.querySelector('[role="combobox"][aria-expanded="true"]')) return true;
    return false;
}

function isActiveTextSelectionOrTyping(): boolean {
    if (typeof window === 'undefined' || typeof document === 'undefined') return false;
    const sel = window.getSelection?.();
    if (sel && !sel.isCollapsed && sel.toString().trim() !== '') {
        return true;
    }
    const active = document.activeElement;
    if (active instanceof HTMLElement) {
        if (active.tagName === 'INPUT' || active.tagName === 'TEXTAREA' || active.tagName === 'SELECT') {
            return active.tagName !== 'INPUT' || !['checkbox', 'radio'].includes((active as HTMLInputElement).type);
        }
        if (active.closest('[contenteditable="true"], [role="textbox"], [role="searchbox"]')) {
            return true;
        }
    }
    return false;
}

function findTargetSelectionTable(): RegisteredTableEntry | null {
    const candidates = Array.from(registeredSelectionTables.values()).filter(
        (entry) =>
            document.contains(entry.table) &&
            entry.isEscapeEnabled() &&
            entry.getSelectedCount() > 0,
    );
    if (candidates.length === 0) return null;

    const active = document.activeElement;
    if (active instanceof Element) {
        for (const entry of candidates) {
            if (entry.table.contains(active)) return entry;
        }
    }
    if (lastInteractedSelectionTable) {
        const hit = candidates.find((c) => c.table === lastInteractedSelectionTable);
        if (hit) return hit;
    }
    return candidates[candidates.length - 1];
}

function ensureSelectionEscapeCoordinator() {
    if (coordinatorAttached || typeof document === 'undefined' || typeof window === 'undefined') return;
    coordinatorAttached = true;

    const seenCaptureEscapeEvents = new WeakSet<KeyboardEvent>();

    const handleCaptureEscape = (event: KeyboardEvent) => {
        if (event.key !== 'Escape' || event.defaultPrevented || event.repeat) return;
        seenCaptureEscapeEvents.add(event);
        if (Date.now() < confirmCooldownUntil) return;
        if (hasOpenBlockingOverlay() || isFocusedEditableControl() || hasOpenMenuOrPopover()) return;
        if (isActiveTextSelectionOrTyping()) return;
        if (registeredSelectionTables.size === 0) return;

        const target = findTargetSelectionTable();
        if (!target) return;

        event.preventDefault();
        confirmCooldownUntil = Date.now() + 200;
        target.requestEscapeConfirm(target.getSelectedCount());
    };

    const handleBubbleEscape = (event: KeyboardEvent) => {
        if (seenCaptureEscapeEvents.has(event)) {
            return;
        }
        if (event.key !== 'Escape' || event.defaultPrevented || event.repeat) return;
        if (Date.now() < confirmCooldownUntil) return;
        if (hasOpenBlockingOverlay() || isFocusedEditableControl() || hasOpenMenuOrPopover()) return;
        if (isActiveTextSelectionOrTyping()) return;
        if (registeredSelectionTables.size === 0) return;

        const target = findTargetSelectionTable();
        if (!target) return;

        event.preventDefault();
        confirmCooldownUntil = Date.now() + 200;
        target.requestEscapeConfirm(target.getSelectedCount());
    };

    document.addEventListener('keydown', handleCaptureEscape, true);
    window.addEventListener('keydown', handleCaptureEscape, true);
    window.addEventListener('keydown', handleBubbleEscape, false);
}

function isSelectionCheckboxCell(target: EventTarget | null): boolean {
    if (!(target instanceof Element)) return false;
    return Boolean(target.closest('td.vibe-datatable-bulk-cell, td.vibe-table-select-cell'));
}

function isInteractiveTarget(target: EventTarget | null): boolean {
    if (!(target instanceof Element)) return false;
    if (target.closest('.vibe-table-resize-handle, .vibe-table-reorder-handle')) {
        return true;
    }
    if (isSelectionCheckboxCell(target)) {
        return Boolean(target.closest('a[href], button:not(.vibe-editable-trigger), select, textarea, .vibe-editable-editor'));
    }
    return Boolean(
        target.closest(
            'a[href], button:not(.vibe-editable-trigger), input, select, textarea, label, [role="button"]:not(.vibe-editable-trigger), .vibe-editable-editor, [contenteditable="true"]',
        ),
    );
}

function isCheckboxControlTarget(target: EventTarget | null): boolean {
    if (!(target instanceof Element)) return false;
    if (target.closest('input[type="checkbox"]')) return true;
    const lbl = target.closest('label');
    return Boolean(lbl?.querySelector('input[type="checkbox"]'));
}

function getRowSelectionCheckbox(tr: Element): HTMLInputElement | null {
    const bulkCellCb = tr.querySelector<HTMLInputElement>('td.vibe-datatable-bulk-cell input[type="checkbox"], td.vibe-table-select-cell input[type="checkbox"]');
    if (bulkCellCb) return bulkCellCb;
    return tr.querySelector<HTMLInputElement>('td input[type="checkbox"]');
}

interface CachedVerticalScroller {
    el: HTMLElement;
    top: number;
    bottom: number;
    initScrollTop: number;
}

interface CachedHorizontalScroller {
    el: HTMLElement;
    left: number;
    right: number;
}

interface CachedScrollContainers {
    vertical: CachedVerticalScroller | null;
    horizontal: CachedHorizontalScroller | null;
    initWinY: number;
}

function findScrollContainer(table: HTMLElement): CachedScrollContainers {
    let vertical: CachedVerticalScroller | null = null;
    let horizontal: CachedHorizontalScroller | null = null;
    let current = table.parentElement;

    while (current && current !== document.body && current !== document.documentElement) {
        const style = window.getComputedStyle(current);
        const canH = !horizontal && /(auto|scroll)/.test(style.overflowX) && current.scrollWidth > current.clientWidth + 1;
        const canV = !vertical && /(auto|scroll)/.test(style.overflowY) && current.scrollHeight > current.clientHeight + 1;
        if (canH || canV) {
            const rect = current.getBoundingClientRect();
            if (canH) {
                horizontal = { el: current, left: rect.left, right: rect.right };
            }
            if (canV) {
                vertical = { el: current, top: rect.top, bottom: rect.bottom, initScrollTop: Number(current.scrollTop) || 0 };
            }
        }
        if (vertical && horizontal) break;
        current = current.parentElement;
    }

    const initWinY = typeof window.scrollY === 'number' ? window.scrollY : 0;
    return { vertical, horizontal, initWinY };
}

function getVerticalScrollDelta(scrollContainers: CachedScrollContainers | null): number {
    if (!scrollContainers) return 0;
    let delta = 0;
    if (scrollContainers.vertical) {
        delta += (Number(scrollContainers.vertical.el.scrollTop) || 0) - scrollContainers.vertical.initScrollTop;
    }
    const curWinY = typeof window.scrollY === 'number' ? window.scrollY : 0;
    delta += curWinY - scrollContainers.initWinY;
    return delta;
}

function isNearScrollEdge(
    clientX: number,
    clientY: number,
    scrollContainers: CachedScrollContainers,
    vh: number,
): boolean {
    const curWinY = typeof window.scrollY === 'number' ? window.scrollY : 0;
    const winOffsetY = curWinY - scrollContainers.initWinY;
    const { vertical, horizontal } = scrollContainers;

    if (vertical) {
        const vTop = vertical.top - winOffsetY;
        const vBot = vertical.bottom - winOffsetY;
        const span = vBot - vTop;
        if (span > 0) {
            const edgeY = Math.min(64, Math.max(24, span * 0.16));
            if (clientY < vTop + edgeY || clientY > vBot - edgeY) return true;
        }
    } else if (vh > 0) {
        const edgeY = 72;
        if (clientY < edgeY || clientY > vh - edgeY) return true;
    }

    if (horizontal) {
        const span = horizontal.right - horizontal.left;
        if (span > 0) {
            const edgeX = Math.min(56, Math.max(20, span * 0.12));
            if (clientX < horizontal.left + edgeX || clientX > horizontal.right - edgeX) return true;
        }
    }

    return false;
}

interface CachedRowEntry {
    tr: HTMLTableRowElement;
    idx: number;
    key: string;
    cb: HTMLInputElement | null;
    wasSelected: boolean;
    normRect?: { top: number; bottom: number; height: number };
}

function readCachedRowRect(entry: CachedRowEntry, scrollContainers: CachedScrollContainers | null): { top: number; bottom: number; height: number } {
    if (entry.normRect && scrollContainers) {
        const delta = getVerticalScrollDelta(scrollContainers);
        return {
            top: entry.normRect.top - delta,
            bottom: entry.normRect.bottom - delta,
            height: entry.normRect.height,
        };
    }
    const rect = entry.tr.getBoundingClientRect();
    if (rect.height > 0 && scrollContainers) {
        const delta = getVerticalScrollDelta(scrollContainers);
        entry.normRect = {
            top: rect.top + delta,
            bottom: rect.bottom + delta,
            height: rect.height,
        };
    }
    return rect;
}

function binarySearchCachedRowByY(
    entries: CachedRowEntry[],
    clientY: number,
    scrollContainers: CachedScrollContainers | null,
): CachedRowEntry | null {
    if (entries.length === 0) return null;
    let lo = 0;
    let hi = entries.length - 1;

    while (lo <= hi) {
        const mid = (lo + hi) >> 1;
        const rect = readCachedRowRect(entries[mid], scrollContainers);
        if (clientY < rect.top) {
            hi = mid - 1;
        } else if (clientY > rect.bottom) {
            lo = mid + 1;
        } else {
            return entries[mid];
        }
    }

    const firstRect = readCachedRowRect(entries[0], scrollContainers);
    const lastRect = readCachedRowRect(entries[entries.length - 1], scrollContainers);
    if (clientY < firstRect.top) return entries[0];
    if (clientY > lastRect.bottom) return entries[entries.length - 1];
    return entries[Math.max(0, Math.min(entries.length - 1, lo))];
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
 * Coordinates Shift+Click single-row toggle, zero-re-render Shift+Drag marquee
 * row selection (with 55ms/2px cursor pill, cached row DOM handles, O(1) hover
 * lookup + binary fallback, smooth ancestor/horizontal auto-scroll), and global
 * Escape-to-unselect confirmation matching resources/js/vibe/core.js.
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
    const orderedKeysRef = React.useRef(orderedKeys);
    const selectableKeysRef = React.useRef(selectableKeys);
    const selectedKeysRef = React.useRef(selectedKeys);
    const selectedTotalCountRef = React.useRef(selectedTotalCount);
    const escapeEnabledRef = React.useRef(escapeEnabled);
    const onCommitRef = React.useRef(onCommitSelection);
    const formatDragLabelRef = React.useRef(formatDragLabel);
    const onEscapeConfirmRef = React.useRef(onRequestEscapeConfirm);

    orderedKeysRef.current = orderedKeys;
    selectableKeysRef.current = selectableKeys;
    selectedKeysRef.current = selectedKeys;
    selectedTotalCountRef.current = selectedTotalCount;
    escapeEnabledRef.current = escapeEnabled;
    onCommitRef.current = onCommitSelection;
    formatDragLabelRef.current = formatDragLabel;
    onEscapeConfirmRef.current = onRequestEscapeConfirm;

    React.useEffect(() => {
        const table = tableRef.current;
        if (!table || !escapeEnabled) return;
        ensureSelectionEscapeCoordinator();
        registeredSelectionTables.set(table, {
            table,
            isEscapeEnabled: () => escapeEnabledRef.current,
            getSelectedCount: () => selectedTotalCountRef.current,
            requestEscapeConfirm: (count) => onEscapeConfirmRef.current(count),
        });
        return () => {
            registeredSelectionTables.delete(table);
            if (lastInteractedSelectionTable === table) {
                lastInteractedSelectionTable = null;
            }
        };
    }, [escapeEnabled, tableRef]);

    React.useEffect(() => {
        const table = tableRef.current;
        if (!table || !enabled || typeof window === 'undefined' || typeof document === 'undefined') {
            return;
        }

        const DRAG_THRESHOLD_PX = 2;
        const PILL_SHOW_DELAY_MS = 55;
        let pointerInsideTable = false;
        let shiftKeyDown = false;
        let lastShiftReadyState = false;
        let dragState: {
            startKey: string;
            targetKey: string;
            anchorTr: HTMLTableRowElement;
            anchorIdx: number;
            hoverIdx: number;
            prevMinIdx: number | null;
            prevMaxIdx: number | null;
            dirtyMinIdx: number | null;
            dirtyMaxIdx: number | null;
            selectMode: boolean;
            baseKeys: Set<string>;
            rowEntries: CachedRowEntry[] | null;
            trToIdx: Map<HTMLTableRowElement, number> | null;
            scrollContainers: CachedScrollContainers | null;
            dragRootEl: Element | null;
            bodyLocked: boolean;
            startX: number;
            startY: number;
            clientX: number;
            clientY: number;
            started: boolean;
            startedOnCheckbox: boolean;
            pillReady: boolean;
            pillTimerId: number | null;
        } | null = null;
        let pillEl: HTMLDivElement | null = null;
        let pillSize = { w: 156, h: 30 };
        let lastPillText = '';
        let rafScrollId: number | null = null;
        let rafMoveId: number | null = null;
        let rafPillMeasureId: number | null = null;
        let pendingMove: { x: number; y: number; target: EventTarget | null } | null = null;
        let lastScrollTickAt = 0;
        let suppressNextClick = false;
        let dragListenersAttached = false;

        const syncShiftReadyCursor = () => {
            const next = shiftKeyDown && pointerInsideTable && !dragState && !isFocusedEditableControl();
            if (next !== lastShiftReadyState) {
                lastShiftReadyState = next;
                table.classList.toggle('vibe-table-shift-ready', next);
            }
        };

        const removePill = () => {
            if (rafPillMeasureId !== null) {
                cancelAnimationFrame(rafPillMeasureId);
                rafPillMeasureId = null;
            }
            lastPillText = '';
            if (pillEl) {
                pillEl.remove();
                pillEl = null;
            }
        };

        const positionPill = (x: number, y: number) => {
            if (!pillEl) return;
            const vw = window.innerWidth || 1024;
            const vh = window.innerHeight || 768;
            const pw = pillSize.w;
            const ph = pillSize.h;
            const px = x + pw + 20 > vw ? Math.max(8, x - pw - 12) : x + 14;
            const py = y + ph + 20 > vh ? Math.max(8, y - ph - 12) : y + 14;
            pillEl.style.transform = `translate3d(${Math.round(px)}px, ${Math.round(py)}px, 0)`;
        };

        const syncPill = (selectMode: boolean, count: number, x: number, y: number) => {
            if (!dragState || !dragState.started || !dragState.pillReady) return;
            const labelText = formatDragLabelRef.current(selectMode, count);
            const created = !pillEl;
            if (created) {
                pillEl = document.createElement('div');
                pillEl.className = 'vibe-drag-select-indicator';
                pillEl.setAttribute('aria-hidden', 'true');
                document.body.appendChild(pillEl);
            }
            pillEl!.classList.toggle('is-deselect', !selectMode);
            if (created || labelText !== lastPillText) {
                pillEl!.textContent = labelText;
                lastPillText = labelText;
                if (created) {
                    pillSize = { w: 156, h: 30 };
                    if (typeof requestAnimationFrame === 'function' && rafPillMeasureId === null) {
                        const elRef = pillEl!;
                        rafPillMeasureId = requestAnimationFrame(() => {
                            rafPillMeasureId = null;
                            if (!pillEl || pillEl !== elRef || !dragState) return;
                            const rect = elRef.getBoundingClientRect();
                            pillSize = {
                                w: rect.width || 156,
                                h: rect.height || 30,
                            };
                            positionPill(dragState.clientX, dragState.clientY);
                        });
                    }
                }
            }
            positionPill(x, y);
        };

        const paintRow = (entry: CachedRowEntry | undefined, inRange: boolean, selectMode: boolean) => {
            if (!entry) return;
            const previewSelected = inRange ? selectMode : entry.wasSelected;
            entry.tr.classList.toggle('vibe-row-drag-selecting', inRange && selectMode);
            entry.tr.classList.toggle('vibe-row-drag-deselecting', inRange && !selectMode);
            entry.tr.classList.toggle('is-selected', previewSelected);
            if (entry.cb && entry.cb.checked !== previewSelected) {
                entry.cb.checked = previewSelected;
            }
        };

        const applyDeltaDomPreview = (hoverIdx: number) => {
            if (!dragState || !dragState.rowEntries || hoverIdx < 0) return;
            dragState.hoverIdx = hoverIdx;
            const entryAtHover = dragState.rowEntries[hoverIdx];
            if (entryAtHover) {
                dragState.targetKey = entryAtHover.key;
            }

            const minIdx = Math.min(dragState.anchorIdx, hoverIdx);
            const maxIdx = Math.max(dragState.anchorIdx, hoverIdx);
            const selectMode = dragState.selectMode;
            const prevMin = dragState.prevMinIdx;
            const prevMax = dragState.prevMaxIdx;

            if (prevMin === null || prevMax === null) {
                for (let i = minIdx; i <= maxIdx; i++) {
                    paintRow(dragState.rowEntries[i], true, selectMode);
                }
            } else {
                for (let i = prevMin, end = Math.min(prevMax, minIdx - 1); i <= end; i++) {
                    paintRow(dragState.rowEntries[i], false, selectMode);
                }
                for (let i = Math.max(prevMin, maxIdx + 1); i <= prevMax; i++) {
                    paintRow(dragState.rowEntries[i], false, selectMode);
                }
                for (let i = minIdx, end = Math.min(maxIdx, prevMin - 1); i <= end; i++) {
                    paintRow(dragState.rowEntries[i], true, selectMode);
                }
                for (let i = Math.max(minIdx, prevMax + 1); i <= maxIdx; i++) {
                    paintRow(dragState.rowEntries[i], true, selectMode);
                }
            }

            dragState.dirtyMinIdx = dragState.dirtyMinIdx === null ? minIdx : Math.min(dragState.dirtyMinIdx, minIdx);
            dragState.dirtyMaxIdx = dragState.dirtyMaxIdx === null ? maxIdx : Math.max(dragState.dirtyMaxIdx, maxIdx);
            dragState.prevMinIdx = minIdx;
            dragState.prevMaxIdx = maxIdx;
        };

        const clearDomPreview = (active: NonNullable<typeof dragState>, revertSelection: boolean) => {
            table.classList.remove('vibe-table-drag-selecting');
            if (active.bodyLocked) {
                document.body.classList.remove('vibe-body-drag-selecting');
            }
            active.dragRootEl?.classList.remove('vibe-datatable-drag-active');
            if (!active.rowEntries) return;
            const cleanStart = active.dirtyMinIdx !== null ? active.dirtyMinIdx : active.anchorIdx;
            const cleanEnd = active.dirtyMaxIdx !== null ? active.dirtyMaxIdx : active.anchorIdx;
            for (let i = cleanStart; i <= cleanEnd; i++) {
                const entry = active.rowEntries[i];
                if (!entry) continue;
                entry.tr.classList.remove('vibe-row-drag-selecting', 'vibe-row-drag-deselecting');
                if (revertSelection) {
                    entry.tr.classList.toggle('is-selected', entry.wasSelected);
                    if (entry.cb && entry.cb.checked !== entry.wasSelected) {
                        entry.cb.checked = entry.wasSelected;
                    }
                }
            }
        };

        const stopAutoScroll = () => {
            if (rafScrollId !== null) {
                cancelAnimationFrame(rafScrollId);
                rafScrollId = null;
            }
            if (rafMoveId !== null) {
                cancelAnimationFrame(rafMoveId);
                rafMoveId = null;
            }
            pendingMove = null;
            lastScrollTickAt = 0;
        };

        const resolveHoverEntry = (clientY: number, eventTarget: EventTarget | null, activeState: NonNullable<typeof dragState>) => {
            if (!activeState.rowEntries || !activeState.trToIdx) return null;
            let hitEntry: CachedRowEntry | null = null;
            const directTr = (eventTarget as Element | null)?.closest?.('tr[data-row-pk]') as HTMLTableRowElement | null;
            if (directTr) {
                const idx = activeState.trToIdx.get(directTr);
                if (idx !== undefined) {
                    hitEntry = activeState.rowEntries[idx] ?? null;
                }
            }
            if (!hitEntry) {
                hitEntry = binarySearchCachedRowByY(activeState.rowEntries, clientY, activeState.scrollContainers);
            }
            return hitEntry;
        };

        const updateFromCoordinates = (clientX: number, clientY: number, eventTarget: EventTarget | null = null) => {
            if (!dragState) return;
            const hitEntry = resolveHoverEntry(clientY, eventTarget, dragState);
            const hoverIdx = hitEntry ? hitEntry.idx : dragState.hoverIdx;
            if (dragState.started) {
                if (hoverIdx !== dragState.hoverIdx || dragState.prevMinIdx === null) {
                    applyDeltaDomPreview(hoverIdx);
                }
                const rangeCount = Math.abs(dragState.hoverIdx - dragState.anchorIdx) + 1;
                syncPill(dragState.selectMode, rangeCount, clientX, clientY);
            }
        };

        const maybeScheduleAutoScroll = (clientX: number, clientY: number) => {
            if (!dragState || !dragState.started || !dragState.scrollContainers || rafScrollId !== null || typeof requestAnimationFrame !== 'function') {
                return;
            }
            const vh = window.innerHeight || 768;
            if (isNearScrollEdge(clientX, clientY, dragState.scrollContainers, vh)) {
                rafScrollId = requestAnimationFrame(tickAutoScroll);
            }
        };

        const tickAutoScroll = (now: number) => {
            rafScrollId = null;
            if (!dragState || !dragState.started || !dragState.scrollContainers) {
                lastScrollTickAt = 0;
                return;
            }
            const dt = lastScrollTickAt ? Math.min(0.05, (now - lastScrollTickAt) / 1000) : 0.016;
            lastScrollTickAt = now;
            const vh = window.innerHeight || 768;
            const curWinY = typeof window.scrollY === 'number' ? window.scrollY : 0;
            const winOffsetY = curWinY - dragState.scrollContainers.initWinY;
            const { vertical, horizontal } = dragState.scrollContainers;

            let scrolled = false;

            if (vertical) {
                const vTop = vertical.top - winOffsetY;
                const vBot = vertical.bottom - winOffsetY;
                const edgeY = Math.min(64, Math.max(24, (vBot - vTop) * 0.16));
                if (dragState.clientY < vTop + edgeY) {
                    const ratio = Math.min(1, (vTop + edgeY - dragState.clientY) / edgeY);
                    const prev = vertical.el.scrollTop;
                    vertical.el.scrollTop -= ratio * 850 * dt;
                    if (vertical.el.scrollTop !== prev) scrolled = true;
                } else if (dragState.clientY > vBot - edgeY) {
                    const ratio = Math.min(1, (dragState.clientY - (vBot - edgeY)) / edgeY);
                    const prev = vertical.el.scrollTop;
                    vertical.el.scrollTop += ratio * 850 * dt;
                    if (vertical.el.scrollTop !== prev) scrolled = true;
                }
            } else {
                const edgeY = 72;
                let dy = 0;
                if (dragState.clientY < edgeY) dy = -((edgeY - dragState.clientY) / edgeY) * 900 * dt;
                else if (dragState.clientY > vh - edgeY) dy = ((dragState.clientY - (vh - edgeY)) / edgeY) * 900 * dt;
                if (dy !== 0) {
                    window.scrollBy(0, dy);
                    scrolled = true;
                }
            }

            if (horizontal) {
                const edgeX = Math.min(56, Math.max(20, (horizontal.right - horizontal.left) * 0.12));
                if (dragState.clientX < horizontal.left + edgeX) {
                    const ratio = Math.min(1, (horizontal.left + edgeX - dragState.clientX) / edgeX);
                    const prev = horizontal.el.scrollLeft;
                    horizontal.el.scrollLeft -= ratio * 650 * dt;
                    if (horizontal.el.scrollLeft !== prev) scrolled = true;
                } else if (dragState.clientX > horizontal.right - edgeX) {
                    const ratio = Math.min(1, (dragState.clientX - (horizontal.right - edgeX)) / edgeX);
                    const prev = horizontal.el.scrollLeft;
                    horizontal.el.scrollLeft += ratio * 650 * dt;
                    if (horizontal.el.scrollLeft !== prev) scrolled = true;
                }
            }

            if (scrolled) {
                updateFromCoordinates(dragState.clientX, dragState.clientY, null);
                rafScrollId = requestAnimationFrame(tickAutoScroll);
            } else {
                lastScrollTickAt = 0;
            }
        };

        const detachDragListeners = () => {
            if (!dragListenersAttached) return;
            dragListenersAttached = false;
            document.removeEventListener('mousemove', onMouseMove);
            document.removeEventListener('wheel', onWheelCapture, { capture: true });
            document.removeEventListener('mouseup', onMouseUp);
        };

        const attachDragListeners = () => {
            if (dragListenersAttached) return;
            dragListenersAttached = true;
            document.addEventListener('mousemove', onMouseMove);
            document.addEventListener('wheel', onWheelCapture, { capture: true, passive: true });
            document.addEventListener('mouseup', onMouseUp);
        };

        const finishDrag = (commit: boolean) => {
            detachDragListeners();
            const active = dragState;
            if (commit && active && active.started && pendingMove) {
                const hitEntry = resolveHoverEntry(pendingMove.y, pendingMove.target, active);
                if (hitEntry) {
                    active.hoverIdx = hitEntry.idx;
                    active.targetKey = hitEntry.key;
                }
            }
            stopAutoScroll();
            dragState = null;
            if (active?.pillTimerId) {
                window.clearTimeout(active.pillTimerId);
            }
            removePill();
            if (active) {
                const isSingleRowClick = commit && !active.started && !active.startedOnCheckbox;
                const willCommit = Boolean(commit && (active.started || isSingleRowClick));
                clearDomPreview(active, !willCommit);
                syncShiftReadyCursor();

                if (!willCommit) return;

                if (active.started) {
                    // Dragged across rows: commit inclusive range [startKey .. targetKey]
                    const result = computeDragRangeSelection({
                        orderedKeys: orderedKeysRef.current,
                        anchorKey: active.startKey,
                        targetKey: active.targetKey,
                        baseKeys: active.baseKeys,
                        selectMode: active.selectMode,
                        selectableKeys: selectableKeysRef.current,
                    });
                    onCommitRef.current(result.nextKeys, {
                        selectMode: active.selectMode,
                        deselectedAny: result.deselectedAny,
                    });
                    suppressNextClick = true;
                    window.setTimeout(() => {
                        suppressNextClick = false;
                    }, 0);
                } else if (isSingleRowClick) {
                    // Blade parity: Shift+Click on a non-checkbox row cell toggles ONLY that single row
                    const next = new Set(active.baseKeys);
                    if (active.selectMode) {
                        next.add(active.startKey);
                    } else {
                        next.delete(active.startKey);
                    }
                    onCommitRef.current(Array.from(next), {
                        selectMode: active.selectMode,
                        deselectedAny: !active.selectMode,
                    });
                    suppressNextClick = true;
                    window.setTimeout(() => {
                        suppressNextClick = false;
                    }, 0);
                }
            } else {
                syncShiftReadyCursor();
            }
        };

        const onMouseEnter = (event: MouseEvent) => {
            pointerInsideTable = true;
            shiftKeyDown = event.shiftKey;
            syncShiftReadyCursor();
        };

        const onMouseLeave = () => {
            pointerInsideTable = false;
            syncShiftReadyCursor();
        };

        const activateDragSession = (active: NonNullable<typeof dragState>) => {
            if (active.started) return;
            const domRows = Array.from(table.querySelectorAll<HTMLTableRowElement>('tbody > tr[data-row-pk]'));
            const rowEntries: CachedRowEntry[] = [];
            const trToIdx = new Map<HTMLTableRowElement, number>();

            for (let i = 0; i < domRows.length; i++) {
                const rowEl = domRows[i];
                const rowKey = rowEl.getAttribute('data-row-pk') || '';
                if (!selectableKeysRef.current.has(rowKey)) continue;
                const entryIdx = rowEntries.length;
                trToIdx.set(rowEl, entryIdx);
                rowEntries.push({
                    tr: rowEl,
                    idx: entryIdx,
                    key: rowKey,
                    cb: getRowSelectionCheckbox(rowEl),
                    wasSelected: active.baseKeys.has(rowKey),
                });
            }

            const anchorIdx = trToIdx.get(active.anchorTr) ?? -1;
            if (anchorIdx < 0) {
                finishDrag(false);
                return;
            }

            active.rowEntries = rowEntries;
            active.trToIdx = trToIdx;
            active.anchorIdx = anchorIdx;
            active.hoverIdx = anchorIdx;
            active.scrollContainers ||= findScrollContainer(table);
            active.started = true;
            active.pillReady = true;
            table.classList.add('vibe-table-drag-selecting');
            document.body.classList.add('vibe-body-drag-selecting');
            active.bodyLocked = true;
            const root = table.closest('.vibe-datatable-root') || table.parentElement?.parentElement || table.parentElement;
            if (root) {
                root.classList.add('vibe-datatable-drag-active');
                active.dragRootEl = root;
            }
            applyDeltaDomPreview(anchorIdx);
        };

        const onMouseDown = (event: MouseEvent) => {
            lastInteractedSelectionTable = table;
            if (event.button !== 0 || !event.shiftKey) return;
            if (isInteractiveTarget(event.target)) return;

            const tr = (event.target as Element | null)?.closest('tr[data-row-pk]') as HTMLTableRowElement | null;
            const pk = tr?.getAttribute('data-row-pk');
            if (!tr || !pk || !selectableKeysRef.current.has(pk)) return;

            const startedOnCheckbox = isCheckboxControlTarget(event.target);
            if (!startedOnCheckbox) {
                event.preventDefault();
            }

            const baseKeys = new Set(selectedKeysRef.current);
            const selectMode = !baseKeys.has(pk);

            dragState = {
                startKey: pk,
                targetKey: pk,
                anchorTr: tr,
                anchorIdx: -1,
                hoverIdx: -1,
                prevMinIdx: null,
                prevMaxIdx: null,
                dirtyMinIdx: null,
                dirtyMaxIdx: null,
                selectMode,
                baseKeys,
                rowEntries: null,
                trToIdx: null,
                scrollContainers: null,
                dragRootEl: null,
                bodyLocked: false,
                startX: event.clientX,
                startY: event.clientY,
                clientX: event.clientX,
                clientY: event.clientY,
                started: false,
                startedOnCheckbox,
                pillReady: false,
                pillTimerId: null,
            };

            attachDragListeners();

            if (!startedOnCheckbox) {
                table.classList.add('vibe-table-drag-selecting');
                dragState.pillTimerId = window.setTimeout(() => {
                    if (dragState && !dragState.started) {
                        activateDragSession(dragState);
                        if (!dragState || !dragState.started) return;
                        syncPill(dragState.selectMode, 1, dragState.clientX, dragState.clientY);
                        maybeScheduleAutoScroll(dragState.clientX, dragState.clientY);
                    }
                }, PILL_SHOW_DELAY_MS);
            }
            syncShiftReadyCursor();
        };

        const processPointerMove = (clientX: number, clientY: number, target: EventTarget | null) => {
            if (!dragState || !dragState.started) return;
            updateFromCoordinates(clientX, clientY, target);
            maybeScheduleAutoScroll(clientX, clientY);
        };

        const scheduleMoveFlush = () => {
            if (rafMoveId !== null || typeof requestAnimationFrame !== 'function') return;
            rafMoveId = requestAnimationFrame(() => {
                rafMoveId = null;
                const next = pendingMove;
                pendingMove = null;
                if (next && dragState && dragState.started) {
                    processPointerMove(next.x, next.y, next.target);
                    scheduleMoveFlush();
                }
            });
        };

        const onMouseMove = (event: MouseEvent) => {
            if (!dragState) return;
            if ((event.buttons & 1) === 0 && dragState.started) {
                finishDrag(true);
                return;
            }
            shiftKeyDown = event.shiftKey;
            dragState.clientX = event.clientX;
            dragState.clientY = event.clientY;
            const dist = Math.hypot(event.clientX - dragState.startX, event.clientY - dragState.startY);
            if (!dragState.started && dist >= DRAG_THRESHOLD_PX) {
                if (dragState.pillTimerId) {
                    window.clearTimeout(dragState.pillTimerId);
                    dragState.pillTimerId = null;
                }
                activateDragSession(dragState);
                if (!dragState || !dragState.started) return;
                try {
                    window.getSelection?.()?.removeAllRanges();
                } catch {
                    // ignore
                }
                processPointerMove(event.clientX, event.clientY, event.target);
                scheduleMoveFlush();
                return;
            }
            if (!dragState.started) return;

            if (typeof requestAnimationFrame !== 'function') {
                processPointerMove(event.clientX, event.clientY, event.target);
                return;
            }

            if (rafMoveId === null) {
                processPointerMove(event.clientX, event.clientY, event.target);
                scheduleMoveFlush();
            } else {
                pendingMove = { x: event.clientX, y: event.clientY, target: event.target };
            }
        };

        const onWheelCapture = () => {
            if (!dragState || !dragState.started || rafScrollId !== null) return;
            requestAnimationFrame(() => {
                if (dragState?.started) {
                    updateFromCoordinates(dragState.clientX, dragState.clientY, null);
                }
            });
        };

        const onMouseUp = () => {
            if (dragState) {
                finishDrag(true);
            }
        };

        const onClickCapture = (event: MouseEvent) => {
            lastInteractedSelectionTable = table;
            if (suppressNextClick) {
                event.preventDefault();
                event.stopPropagation();
                suppressNextClick = false;
            }
        };

        const onKeyEvent = (event: KeyboardEvent) => {
            if (event.repeat) return;
            if (shiftKeyDown !== event.shiftKey) {
                shiftKeyDown = event.shiftKey;
                if (pointerInsideTable) {
                    syncShiftReadyCursor();
                }
            }
            if (event.key === 'Escape' && dragState) {
                event.preventDefault();
                event.stopPropagation();
                finishDrag(false);
            }
        };

        table.addEventListener('mouseenter', onMouseEnter);
        table.addEventListener('mouseleave', onMouseLeave);
        table.addEventListener('mousedown', onMouseDown);
        table.addEventListener('click', onClickCapture, true);
        window.addEventListener('keydown', onKeyEvent);
        window.addEventListener('keyup', onKeyEvent);

        return () => {
            finishDrag(false);
            pointerInsideTable = false;
            shiftKeyDown = false;
            lastShiftReadyState = false;
            table.classList.remove('vibe-table-shift-ready');
            table.removeEventListener('mouseenter', onMouseEnter);
            table.removeEventListener('mouseleave', onMouseLeave);
            table.removeEventListener('mousedown', onMouseDown);
            table.removeEventListener('click', onClickCapture, true);
            window.removeEventListener('keydown', onKeyEvent);
            window.removeEventListener('keyup', onKeyEvent);
        };
    }, [enabled, tableRef]);

    return {};
}
