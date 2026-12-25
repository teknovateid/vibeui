/**
 * Vibe UI - Table Component Vanilla JS
 * Handles client-side table sorting, direction indicator toggling, row reordering,
 * and opt-in Shift+Drag multi-row selection for <vibe:table selectable>.
 */

import { animateTableBody, attachShiftDragRowSelection, syncPinnedTableColumns } from './core.js';

const SELECTED_ROW_CLASSES = [
    'is-selected',
    'bg-primary/5',
    'hover:bg-primary/10',
    'dark:bg-primary/10',
    'dark:hover:bg-primary/15',
];

const boundSelectableChangeTables = new WeakSet();
const tableRowCheckboxCache = new WeakMap();
const boundResizableTables = new WeakSet();
const boundRowReorderTables = new WeakSet();
const boundColReorderTables = new WeakSet();
const TABLE_TEXT_COLLATOR = new Intl.Collator(undefined, { numeric: true, sensitivity: 'base' });
const TABLE_SIZE_CLASSES = ['vibe-table-size-sm', 'vibe-table-size-md', 'vibe-table-size-lg'];

function moveNodeBefore(container, item, refNode) {
    if (!container || !item) return;
    if ('moveBefore' in Element.prototype && typeof container.moveBefore === 'function') {
        try {
            container.moveBefore(item, refNode || null);
            return;
        } catch {
            // Fall through to standard DOM move
        }
    }
    if (refNode) {
        refNode.before(item);
    } else {
        container.append(item);
    }
}

function announceTableStatus(tableEl, message) {
    if (!tableEl || !message) return;
    const region = tableEl.closest('[role="region"]');
    const statusEl = region ? region.querySelector('[vibe\\:table\\:status], .vibe-table-status') : null;
    if (!statusEl) return;
    statusEl.textContent = '';
    setTimeout(() => {
        statusEl.textContent = message;
    }, 30);
}

function readTableStorage(storageKey, suffix) {
    if (!storageKey || typeof window === 'undefined') return null;
    try {
        const raw = window.localStorage.getItem(`${storageKey}:${suffix}`);
        return raw ? JSON.parse(raw) : null;
    } catch {
        return null;
    }
}

function writeTableStorage(storageKey, suffix, value) {
    if (!storageKey || typeof window === 'undefined') return;
    try {
        if (value === null || value === undefined || (Array.isArray(value) && value.length === 0) || (typeof value === 'object' && !Array.isArray(value) && Object.keys(value).length === 0)) {
            window.localStorage.removeItem(`${storageKey}:${suffix}`);
        } else {
            window.localStorage.setItem(`${storageKey}:${suffix}`, JSON.stringify(value));
        }
    } catch {
        // Ignore quota or privacy mode errors
    }
}

function clampColWidth(val, min, max) {
    const rounded = Math.round(val);
    const withMin = Math.max(min, rounded);
    return Number.isFinite(max) && max >= min ? Math.min(max, withMin) : withMin;
}

function hasMergedCells(tableEl) {
    return Array.from(tableEl.querySelectorAll('th[colspan], td[colspan], th[rowspan], td[rowspan]')).some((cell) => {
        const cs = parseInt(cell.getAttribute('colspan') || '1', 10);
        const rs = parseInt(cell.getAttribute('rowspan') || '1', 10);
        return cs > 1 || rs > 1;
    });
}

function ensureColgroup(tableEl) {
    const ths = Array.from(tableEl.querySelectorAll('thead tr:first-child > th'));
    if (ths.length === 0) return [];
    let colgroup = tableEl.querySelector(':scope > colgroup');
    if (!colgroup) {
        colgroup = document.createElement('colgroup');
        tableEl.insertBefore(colgroup, tableEl.firstChild);
    }
    while (colgroup.children.length < ths.length) {
        colgroup.appendChild(document.createElement('col'));
    }
    while (colgroup.children.length > ths.length) {
        colgroup.lastElementChild?.remove();
    }
    return Array.from(colgroup.children);
}

function getHeaderKey(th, index) {
    return th.getAttribute('vibe:table:col-key') || th.getAttribute('vibe:datatable:col-key') || String(index);
}

function syncTableWidthFromColgroup(tableEl, activeColIndex = -1, snapshotWidths = null) {
    const cols = Array.from(tableEl.querySelectorAll(':scope > colgroup > col'));
    if (cols.length === 0) return;
    const ths = Array.from(tableEl.querySelectorAll('thead tr:first-child > th'));
    const lastIdx = cols.length - 1;
    const colWidths = [];
    let total = 0;
    let hasAll = true;
    for (let i = 0; i < cols.length; i++) {
        const key = ths[i] ? getHeaderKey(ths[i], i) : '';
        const parsed = parseFloat(cols[i].style.width);
        const snap = key && snapshotWidths ? snapshotWidths[key] : undefined;
        const val = Number.isFinite(parsed) && parsed > 0 ? parsed : (typeof snap === 'number' && Number.isFinite(snap) && snap > 0 ? snap : 0);
        if (val > 0) {
            colWidths.push(val);
            total += val;
        } else {
            colWidths.push(0);
            hasAll = false;
        }
    }
    if (total === 0) {
        tableEl.style.width = '';
        return;
    }
    const wrapperWidth = tableEl.parentElement?.clientWidth || 0;
    if (hasAll && wrapperWidth > 0 && total < wrapperWidth && activeColIndex !== lastIdx) {
        for (let i = 0; i < lastIdx; i++) {
            cols[i].style.width = `${Math.round(colWidths[i])}px`;
        }
        cols[lastIdx].style.width = '';
        tableEl.style.width = '100%';
    } else if (hasAll && total > 0) {
        for (let i = 0; i < cols.length; i++) {
            cols[i].style.width = `${Math.round(colWidths[i])}px`;
        }
        tableEl.style.width = `${Math.round(total)}px`;
    } else if (wrapperWidth > 0 && total < wrapperWidth) {
        tableEl.style.width = '100%';
    }
}

function applyColumnWidthsToTable(tableEl, widths) {
    const ths = Array.from(tableEl.querySelectorAll('thead tr:first-child > th'));
    const cols = ensureColgroup(tableEl);
    let hasAny = false;
    ths.forEach((th, idx) => {
        const key = getHeaderKey(th, idx);
        const w = widths[key];
        if (typeof w === 'number' && Number.isFinite(w) && w > 0) {
            cols[idx].style.width = `${Math.round(w)}px`;
            hasAny = true;
        } else {
            const declared = th.getAttribute('vibe:table:col-width');
            if (declared) {
                cols[idx].style.width = /^\d+$/.test(String(declared).trim()) ? `${declared}px` : String(declared);
                hasAny = true;
            } else {
                cols[idx].style.width = '';
            }
        }
    });
    tableEl.classList.toggle('vibe-table-resized', hasAny);
    if (hasAny) {
        syncTableWidthFromColgroup(tableEl);
    } else {
        tableEl.style.width = '';
    }
}

function moveColumnByIndex(tableEl, fromIdx, toIdx) {
    if (fromIdx === toIdx || fromIdx < 0 || toIdx < 0) return false;
    if (hasMergedCells(tableEl)) return false;

    const colgroup = tableEl.querySelector(':scope > colgroup');
    if (colgroup) {
        const cols = Array.from(colgroup.children);
        const srcCol = cols[fromIdx];
        const refCol = toIdx > fromIdx ? (cols[toIdx + 1] || null) : (cols[toIdx] || null);
        if (srcCol) moveNodeBefore(colgroup, srcCol, refCol);
    }

    tableEl.querySelectorAll(':scope > thead > tr, :scope > tbody > tr, :scope > tfoot > tr').forEach((tr) => {
        const cells = Array.from(tr.children);
        const srcCell = cells[fromIdx];
        if (!srcCell) return;
        const refCell = toIdx > fromIdx ? (cells[toIdx + 1] || null) : (cells[toIdx] || null);
        moveNodeBefore(tr, srcCell, refCell);
    });
    syncPinnedTableColumns(tableEl, { pinAttr: 'vibe:table:pin', hasPinnedClass: 'vibe-table-has-pinned' });
    return true;
}

export function initResizableTables(root = document) {
    if (typeof document === 'undefined') return;
    const scope = root && typeof root.querySelectorAll === 'function' ? root : document;
    const tables = [];
    if (scope.matches?.('table[vibe\\:table\\:resizable="true"]')) tables.push(scope);
    scope.querySelectorAll('table[vibe\\:table\\:resizable="true"]').forEach((t) => tables.push(t));

    tables.forEach((tableEl) => {
        const storageKey = tableEl.getAttribute('vibe:table:storage-key') || '';
        const storedWidths = readTableStorage(storageKey, 'widths');
        const widths = storedWidths && typeof storedWidths === 'object' && !Array.isArray(storedWidths) ? { ...storedWidths } : {};
        applyColumnWidthsToTable(tableEl, widths);

        if (boundResizableTables.has(tableEl)) return;
        boundResizableTables.add(tableEl);

        const defaultMin = parseInt(tableEl.getAttribute('vibe:table:min-col-width') || '64', 10) || 64;
        let dragState = null;

        const commitWidths = () => {
            writeTableStorage(storageKey, 'widths', widths);
            tableEl.dispatchEvent(new CustomEvent('vibe-table-column-resize', {
                bubbles: true,
                detail: { widths: { ...widths } },
            }));
        };

        const cleanupResize = (commit) => {
            if (!dragState) return;
            const st = dragState;
            dragState = null;
            if (st.rafId !== null) cancelAnimationFrame(st.rafId);
            document.body.classList.remove('vibe-body-col-resizing');
            st.handle.classList.remove('is-resizing');
            document.removeEventListener('pointermove', onPointerMove);
            document.removeEventListener('pointerup', onPointerUp);
            document.removeEventListener('pointercancel', onPointerCancel);
            document.removeEventListener('keydown', onEscapeKey, true);
            try {
                if (st.handle.hasPointerCapture?.(st.pointerId)) {
                    st.handle.releasePointerCapture(st.pointerId);
                }
            } catch {}

            if (commit) {
                widths[st.key] = st.currentWidth;
                if (st.colEl) st.colEl.style.width = `${st.currentWidth}px`;
                syncTableWidthFromColgroup(tableEl, st.colIdx, widths);
                syncPinnedTableColumns(tableEl, { pinAttr: 'vibe:table:pin', hasPinnedClass: 'vibe-table-has-pinned' });
                commitWidths();
                announceTableStatus(tableEl, `Column width set to ${st.currentWidth}px`);
            } else {
                if (st.colEl) {
                    const prev = widths[st.key];
                    st.colEl.style.width = prev ? `${prev}px` : '';
                }
                if (Object.keys(widths).length === 0) {
                    tableEl.classList.remove('vibe-table-resized');
                    tableEl.style.width = '';
                } else {
                    syncTableWidthFromColgroup(tableEl, -1, widths);
                }
                syncPinnedTableColumns(tableEl, { pinAttr: 'vibe:table:pin', hasPinnedClass: 'vibe-table-has-pinned' });
                announceTableStatus(tableEl, tableEl.getAttribute('vibe:table:label-reorder-cancelled') || 'Resize cancelled');
            }
        };

        const onPointerMove = (e) => {
            if (!dragState || e.pointerId !== dragState.pointerId) return;
            const deltaRaw = e.clientX - dragState.startX;
            const delta = dragState.rtl ? -deltaRaw : deltaRaw;
            dragState.currentWidth = clampColWidth(dragState.startWidth + delta, dragState.min, dragState.max);
            if (dragState.rafId === null) {
                const st = dragState;
                let ran = false;
                const id = requestAnimationFrame(() => {
                    ran = true;
                    if (!dragState) return;
                    dragState.rafId = null;
                    if (dragState.colEl) {
                        dragState.colEl.style.width = `${dragState.currentWidth}px`;
                    }
                    syncTableWidthFromColgroup(tableEl, dragState.colIdx, widths);
                    syncPinnedTableColumns(tableEl, { pinAttr: 'vibe:table:pin', hasPinnedClass: 'vibe-table-has-pinned' });
                });
                if (!ran && dragState === st) {
                    st.rafId = id;
                }
            }
        };

        const onPointerUp = (e) => {
            if (!dragState || e.pointerId !== dragState.pointerId) return;
            cleanupResize(true);
        };

        const onPointerCancel = (e) => {
            if (!dragState || e.pointerId !== dragState.pointerId) return;
            cleanupResize(false);
        };

        const onEscapeKey = (e) => {
            if (e.key === 'Escape' && dragState) {
                e.preventDefault();
                e.stopPropagation();
                cleanupResize(false);
            }
        };

        tableEl.addEventListener('pointerdown', (e) => {
            const handle = e.target?.closest?.('[vibe\\:table\\:resize-handle]');
            if (!handle || handle.closest('table') !== tableEl) return;
            if (e.button !== 0 || dragState) return;
            const th = handle.closest('th');
            if (!th) return;

            e.preventDefault();
            e.stopPropagation();

            const ths = Array.from(tableEl.querySelectorAll('thead tr:first-child > th'));
            const cols = ensureColgroup(tableEl);
            const idx = ths.indexOf(th);
            if (idx < 0) return;

            // Lock baseline widths once so neighbors don't jump when switching to table-layout: fixed
            ths.forEach((otherTh, i) => {
                const otherKey = getHeaderKey(otherTh, i);
                if (!widths[otherKey]) {
                    const rectW = otherTh.getBoundingClientRect().width;
                    if (rectW > 0) {
                        const oMin = parseInt(otherTh.getAttribute('vibe:table:col-min-width') || String(defaultMin), 10) || defaultMin;
                        widths[otherKey] = clampColWidth(rectW, oMin, Infinity);
                        if (cols[i]) cols[i].style.width = `${widths[otherKey]}px`;
                    }
                }
            });

            const key = getHeaderKey(th, idx);
            const min = parseInt(th.getAttribute('vibe:table:col-min-width') || String(defaultMin), 10) || defaultMin;
            const maxRaw = th.getAttribute('vibe:table:col-max-width');
            const max = maxRaw ? parseInt(maxRaw, 10) : Infinity;
            const startWidth = clampColWidth(widths[key] || th.getBoundingClientRect().width || 120, min, max);
            const rtl = typeof getComputedStyle === 'function' && getComputedStyle(tableEl).direction === 'rtl';

            dragState = {
                pointerId: e.pointerId,
                key,
                colIdx: idx,
                colEl: cols[idx] || null,
                handle,
                startX: e.clientX,
                startWidth,
                currentWidth: startWidth,
                min,
                max,
                rtl,
                rafId: null,
            };

            tableEl.classList.add('vibe-table-resized');
            document.body.classList.add('vibe-body-col-resizing');
            handle.classList.add('is-resizing');
            try { handle.setPointerCapture?.(e.pointerId); } catch {}

            document.addEventListener('pointermove', onPointerMove);
            document.addEventListener('pointerup', onPointerUp);
            document.addEventListener('pointercancel', onPointerCancel);
            document.addEventListener('keydown', onEscapeKey, true);
        });

        tableEl.addEventListener('dblclick', (e) => {
            const handle = e.target?.closest?.('[vibe\\:table\\:resize-handle]');
            if (!handle || handle.closest('table') !== tableEl) return;
            const th = handle.closest('th');
            if (!th) return;
            e.preventDefault();
            e.stopPropagation();
            const ths = Array.from(tableEl.querySelectorAll('thead tr:first-child > th'));
            const key = getHeaderKey(th, ths.indexOf(th));
            delete widths[key];
            applyColumnWidthsToTable(tableEl, widths);
            commitWidths();
            announceTableStatus(tableEl, 'Column width reset');
        });

        tableEl.addEventListener('keydown', (e) => {
            const handle = e.target?.closest?.('[vibe\\:table\\:resize-handle]');
            if (!handle || handle.closest('table') !== tableEl) return;
            const th = handle.closest('th');
            if (!th) return;
            const ths = Array.from(tableEl.querySelectorAll('thead tr:first-child > th'));
            const idx = ths.indexOf(th);
            if (idx < 0) return;
            const key = getHeaderKey(th, idx);

            if (e.key === 'Home') {
                e.preventDefault();
                e.stopPropagation();
                delete widths[key];
                applyColumnWidthsToTable(tableEl, widths);
                commitWidths();
                announceTableStatus(tableEl, 'Column width reset');
                return;
            }

            if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') return;
            e.preventDefault();
            e.stopPropagation();
            const rtl = typeof getComputedStyle === 'function' && getComputedStyle(tableEl).direction === 'rtl';
            const step = e.shiftKey ? 32 : 12;
            const delta = (e.key === 'ArrowRight' ? step : -step) * (rtl ? -1 : 1);
            const min = parseInt(th.getAttribute('vibe:table:col-min-width') || String(defaultMin), 10) || defaultMin;
            const maxRaw = th.getAttribute('vibe:table:col-max-width');
            const max = maxRaw ? parseInt(maxRaw, 10) : Infinity;
            const base = widths[key] || th.getBoundingClientRect().width || 120;
            widths[key] = clampColWidth(base + delta, min, max);
            applyColumnWidthsToTable(tableEl, widths);
            commitWidths();
            announceTableStatus(tableEl, `Column width set to ${widths[key]}px`);
        });
    });
}

function createGripButton(label, attrName) {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.setAttribute(attrName, 'true');
    btn.setAttribute('aria-pressed', 'false');
    btn.setAttribute('aria-label', label);
    btn.title = label;
    btn.className = 'vibe-table-reorder-handle inline-flex items-center justify-center size-5 mr-1.5 -ml-1 rounded text-muted-foreground/60 hover:text-foreground hover:bg-muted/80 align-middle focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring';
    btn.innerHTML = '<svg class="size-3.5 pointer-events-none" aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><circle cx="9" cy="6" r="1.5"/><circle cx="15" cy="6" r="1.5"/><circle cx="9" cy="12" r="1.5"/><circle cx="15" cy="12" r="1.5"/><circle cx="9" cy="18" r="1.5"/><circle cx="15" cy="18" r="1.5"/></svg>';
    return btn;
}

export function initReorderableTables(root = document) {
    if (typeof document === 'undefined') return;
    const scope = root && typeof root.querySelectorAll === 'function' ? root : document;

    // 1. Row Reordering
    const rowTables = [];
    if (scope.matches?.('table[vibe\\:table\\:reorder-rows="true"]')) rowTables.push(scope);
    scope.querySelectorAll('table[vibe\\:table\\:reorder-rows="true"]').forEach((t) => rowTables.push(t));

    rowTables.forEach((tableEl) => {
        const labelTpl = tableEl.getAttribute('vibe:table:label-reorder-row') || 'Reorder row :index';
        const movedTpl = tableEl.getAttribute('vibe:table:label-row-moved') || 'Row moved from position :from to :to';
        const cancelMsg = tableEl.getAttribute('vibe:table:label-reorder-cancelled') || 'Reorder cancelled';

        getSelectableTableRows(tableEl).forEach((row, idx) => {
            if (row.getAttribute('vibe:table:row-reorderable') === 'false') return;
            if (!row.querySelector('[vibe\\:table\\:drag-handle], .vibe-table-reorder-handle')) {
                const firstCell = row.querySelector('td, th');
                if (firstCell) {
                    const grip = createGripButton(labelTpl.replace(':index', String(idx + 1)), 'vibe:table:drag-handle');
                    firstCell.insertBefore(grip, firstCell.firstChild);
                }
            }
        });

        if (boundRowReorderTables.has(tableEl)) return;
        boundRowReorderTables.add(tableEl);

        let dragState = null;
        let kbState = null;

        const clearDropClasses = () => {
            tableEl.querySelectorAll('tr.vibe-table-drop-top, tr.vibe-table-drop-bottom').forEach((tr) => {
                tr.classList.remove('vibe-table-drop-top', 'vibe-table-drop-bottom');
            });
        };

        const emitRowMove = (fromIdx, toIdx) => {
            const values = getSelectableTableRows(tableEl).map((r, i) => getRowSelectionKey(r, i));
            tableEl.dispatchEvent(new CustomEvent('vibe-table-row-reorder', {
                bubbles: true,
                detail: { fromIndex: fromIdx, toIndex: toIdx, values },
            }));
            announceTableStatus(
                tableEl,
                movedTpl.replace(':from', String(fromIdx + 1)).replace(':to', String(toIdx + 1)),
            );
        };

        const cleanupRowDrag = (commit) => {
            if (!dragState) return;
            const st = dragState;
            dragState = null;
            clearDropClasses();
            st.row.classList.remove('vibe-table-row-dragging');
            document.body.classList.remove('vibe-body-table-reordering');
            document.removeEventListener('pointermove', onPointerMove);
            document.removeEventListener('pointerup', onPointerUp);
            document.removeEventListener('pointercancel', onPointerCancel);
            document.removeEventListener('keydown', onEscapeKey, true);
            try {
                if (st.handle.hasPointerCapture?.(st.pointerId)) {
                    st.handle.releasePointerCapture(st.pointerId);
                }
            } catch {}

            if (commit && st.targetIdx !== null && st.targetIdx !== st.fromIdx) {
                const tbody = st.row.parentElement;
                const rows = getSelectableTableRows(tableEl);
                const refNode = st.targetIdx > st.fromIdx ? (rows[st.targetIdx + 1] || null) : (rows[st.targetIdx] || null);
                moveNodeBefore(tbody, st.row, refNode);
                st.handle.focus?.({ preventScroll: true });
                emitRowMove(st.fromIdx, st.targetIdx);
            } else if (!commit) {
                announceTableStatus(tableEl, cancelMsg);
            }
        };

        const onPointerMove = (e) => {
            if (!dragState || e.pointerId !== dragState.pointerId) return;
            const rows = getSelectableTableRows(tableEl);
            clearDropClasses();
            let chosenIdx = dragState.fromIdx;
            for (let i = 0; i < rows.length; i++) {
                const rect = rows[i].getBoundingClientRect();
                const mid = rect.top + rect.height / 2;
                if (e.clientY < mid) {
                    if (i !== dragState.fromIdx) {
                        rows[i].classList.add('vibe-table-drop-top');
                    }
                    chosenIdx = i > dragState.fromIdx ? i - 1 : i;
                    dragState.targetIdx = chosenIdx;
                    return;
                }
            }
            const lastIdx = rows.length - 1;
            if (lastIdx >= 0 && lastIdx !== dragState.fromIdx) {
                rows[lastIdx].classList.add('vibe-table-drop-bottom');
            }
            dragState.targetIdx = lastIdx;
        };

        const onPointerUp = (e) => {
            if (!dragState || e.pointerId !== dragState.pointerId) return;
            cleanupRowDrag(true);
        };

        const onPointerCancel = (e) => {
            if (!dragState || e.pointerId !== dragState.pointerId) return;
            cleanupRowDrag(false);
        };

        const onEscapeKey = (e) => {
            if (e.key === 'Escape' && dragState) {
                e.preventDefault();
                e.stopPropagation();
                cleanupRowDrag(false);
            }
        };

        tableEl.addEventListener('pointerdown', (e) => {
            const handle = e.target?.closest?.('[vibe\\:table\\:drag-handle]');
            if (!handle || handle.closest('table') !== tableEl) return;
            if (e.button !== 0 || dragState) return;
            const row = handle.closest('tr');
            const rows = getSelectableTableRows(tableEl);
            const fromIdx = rows.indexOf(row);
            if (!row || fromIdx < 0) return;

            e.preventDefault();
            e.stopPropagation();

            dragState = {
                pointerId: e.pointerId,
                handle,
                row,
                fromIdx,
                targetIdx: fromIdx,
            };

            row.classList.add('vibe-table-row-dragging');
            document.body.classList.add('vibe-body-table-reordering');
            try { handle.setPointerCapture?.(e.pointerId); } catch {}

            document.addEventListener('pointermove', onPointerMove);
            document.addEventListener('pointerup', onPointerUp);
            document.addEventListener('pointercancel', onPointerCancel);
            document.addEventListener('keydown', onEscapeKey, true);
        });

        tableEl.addEventListener('keydown', (e) => {
            const handle = e.target?.closest?.('[vibe\\:table\\:drag-handle]');
            if (!handle || handle.closest('table') !== tableEl) return;
            const row = handle.closest('tr');
            const tbody = row?.parentElement;
            if (!row || !tbody) return;

            if (e.key === ' ' || e.key === 'Enter') {
                e.preventDefault();
                e.stopPropagation();
                if (!kbState) {
                    const rows = getSelectableTableRows(tableEl);
                    kbState = {
                        row,
                        handle,
                        startIdx: rows.indexOf(row),
                        originalSnapshot: rows.slice(),
                    };
                    handle.setAttribute('aria-pressed', 'true');
                    row.classList.add('vibe-table-row-dragging');
                } else {
                    const currentIdx = getSelectableTableRows(tableEl).indexOf(kbState.row);
                    kbState.handle.setAttribute('aria-pressed', 'false');
                    kbState.row.classList.remove('vibe-table-row-dragging');
                    if (currentIdx !== kbState.startIdx && currentIdx >= 0) {
                        emitRowMove(kbState.startIdx, currentIdx);
                    }
                    kbState = null;
                }
                return;
            }

            if (e.key === 'Escape' && kbState) {
                e.preventDefault();
                e.stopPropagation();
                kbState.originalSnapshot.forEach((r) => moveNodeBefore(tbody, r, null));
                kbState.handle.setAttribute('aria-pressed', 'false');
                kbState.row.classList.remove('vibe-table-row-dragging');
                kbState.handle.focus?.({ preventScroll: true });
                kbState = null;
                announceTableStatus(tableEl, cancelMsg);
                return;
            }

            if (kbState && (e.key === 'ArrowUp' || e.key === 'ArrowDown')) {
                e.preventDefault();
                e.stopPropagation();
                const rows = getSelectableTableRows(tableEl);
                const idx = rows.indexOf(row);
                const nextIdx = e.key === 'ArrowUp' ? Math.max(0, idx - 1) : Math.min(rows.length - 1, idx + 1);
                if (nextIdx !== idx) {
                    const refNode = nextIdx > idx ? (rows[nextIdx + 1] || null) : rows[nextIdx];
                    moveNodeBefore(tbody, row, refNode);
                    row.scrollIntoView?.({ block: 'nearest', inline: 'nearest' });
                    handle.focus?.({ preventScroll: true });
                }
            }
        });
    });

    // 2. Column Reordering (guard merged cells)
    const colTables = [];
    if (scope.matches?.('table[vibe\\:table\\:reorder-columns="true"]')) colTables.push(scope);
    scope.querySelectorAll('table[vibe\\:table\\:reorder-columns="true"]').forEach((t) => colTables.push(t));

    colTables.forEach((tableEl) => {
        const storageKey = tableEl.getAttribute('vibe:table:storage-key') || '';
        if (!hasMergedCells(tableEl)) {
            const savedOrder = readTableStorage(storageKey, 'colOrder');
            if (Array.isArray(savedOrder) && savedOrder.length > 0) {
                savedOrder.forEach((targetKey, targetPos) => {
                    const ths = Array.from(tableEl.querySelectorAll('thead tr:first-child > th'));
                    const currentIdx = ths.findIndex((th, i) => getHeaderKey(th, i) === targetKey);
                    if (currentIdx >= 0 && currentIdx !== targetPos) {
                        moveColumnByIndex(tableEl, currentIdx, targetPos);
                    }
                });
            }
        }

        if (boundColReorderTables.has(tableEl)) return;
        boundColReorderTables.add(tableEl);

        const movedTpl = tableEl.getAttribute('vibe:table:label-col-moved') || 'Column moved from position :from to :to';
        const cancelMsg = tableEl.getAttribute('vibe:table:label-reorder-cancelled') || 'Reorder cancelled';
        let dragState = null;
        let kbState = null;

        const clearColDropClasses = () => {
            tableEl.querySelectorAll('th.vibe-table-col-drop-start, th.vibe-table-col-drop-end').forEach((th) => {
                th.classList.remove('vibe-table-col-drop-start', 'vibe-table-col-drop-end');
            });
        };

        const emitColMove = (fromIdx, toIdx) => {
            const order = Array.from(tableEl.querySelectorAll('thead tr:first-child > th')).map((th, i) => getHeaderKey(th, i));
            writeTableStorage(storageKey, 'colOrder', order);
            tableEl.dispatchEvent(new CustomEvent('vibe-table-column-reorder', {
                bubbles: true,
                detail: { fromIndex: fromIdx, toIndex: toIdx, order },
            }));
            announceTableStatus(
                tableEl,
                movedTpl.replace(':from', String(fromIdx + 1)).replace(':to', String(toIdx + 1)),
            );
        };

        const cleanupColDrag = (commit) => {
            if (!dragState) return;
            const st = dragState;
            dragState = null;
            clearColDropClasses();
            st.th.classList.remove('vibe-table-col-dragging');
            document.body.classList.remove('vibe-body-table-reordering');
            document.removeEventListener('pointermove', onPointerMove);
            document.removeEventListener('pointerup', onPointerUp);
            document.removeEventListener('pointercancel', onPointerCancel);
            document.removeEventListener('keydown', onEscapeKey, true);
            try {
                if (st.handle.hasPointerCapture?.(st.pointerId)) {
                    st.handle.releasePointerCapture(st.pointerId);
                }
            } catch {}

            if (st.active && !st.immediate) {
                const suppressClick = (clickEvt) => {
                    clickEvt.preventDefault();
                    clickEvt.stopPropagation();
                };
                document.addEventListener('click', suppressClick, true);
                setTimeout(() => document.removeEventListener('click', suppressClick, true), 0);
            }

            if (st.active && commit && st.targetIdx !== null && st.targetIdx !== st.fromIdx) {
                if (moveColumnByIndex(tableEl, st.fromIdx, st.targetIdx)) {
                    st.handle.focus?.({ preventScroll: true });
                    emitColMove(st.fromIdx, st.targetIdx);
                }
            } else if (st.active && !commit) {
                announceTableStatus(tableEl, cancelMsg);
            }
        };

        const activateColDrag = () => {
            if (!dragState || dragState.active) return;
            dragState.active = true;
            dragState.th.classList.add('vibe-table-col-dragging');
            document.body.classList.add('vibe-body-table-reordering');
            try { dragState.handle.setPointerCapture?.(dragState.pointerId); } catch {}
        };

        const onPointerMove = (e) => {
            if (!dragState || e.pointerId !== dragState.pointerId) return;
            if (!dragState.active) {
                if (Math.abs(e.clientX - dragState.startX) < 5) return;
                activateColDrag();
            }
            const ths = Array.from(tableEl.querySelectorAll('thead tr:first-child > th'));
            const rtl = typeof getComputedStyle === 'function' && getComputedStyle(tableEl).direction === 'rtl';
            clearColDropClasses();

            for (let i = 0; i < ths.length; i++) {
                const rect = ths[i].getBoundingClientRect();
                const mid = rect.left + rect.width / 2;
                const before = rtl ? e.clientX > mid : e.clientX < mid;
                if (before) {
                    if (i !== dragState.fromIdx) ths[i].classList.add('vibe-table-col-drop-start');
                    dragState.targetIdx = i > dragState.fromIdx ? i - 1 : i;
                    return;
                }
            }
            const lastIdx = ths.length - 1;
            if (lastIdx >= 0 && lastIdx !== dragState.fromIdx) ths[lastIdx].classList.add('vibe-table-col-drop-end');
            dragState.targetIdx = lastIdx;
        };

        const onPointerUp = (e) => {
            if (!dragState || e.pointerId !== dragState.pointerId) return;
            cleanupColDrag(true);
        };

        const onPointerCancel = (e) => {
            if (!dragState || e.pointerId !== dragState.pointerId) return;
            cleanupColDrag(false);
        };

        const onEscapeKey = (e) => {
            if (dragState?.active && e.key === 'Escape') {
                e.preventDefault();
                e.stopPropagation();
                cleanupColDrag(false);
            }
        };

        tableEl.addEventListener('pointerdown', (e) => {
            if (e.button !== 0 || dragState || hasMergedCells(tableEl)) return;
            const target = e.target;
            if (target?.closest?.('[vibe\\:table\\:resize-handle], input, select, textarea, label')) return;
            const gripHandle = target?.closest?.('[vibe\\:table\\:col-handle]');
            const th = gripHandle ? gripHandle.closest('th') : target?.closest?.('th[vibe\\:table\\:col-reorderable="true"]');
            if (!th || th.closest('table') !== tableEl) return;
            const ths = Array.from(tableEl.querySelectorAll('thead tr:first-child > th'));
            const fromIdx = ths.indexOf(th);
            if (fromIdx < 0) return;

            const immediate = Boolean(gripHandle);
            if (immediate) {
                e.preventDefault();
                e.stopPropagation();
            }

            dragState = {
                pointerId: e.pointerId,
                handle: gripHandle || th,
                th,
                fromIdx,
                targetIdx: fromIdx,
                startX: e.clientX,
                immediate,
                active: immediate,
            };

            if (immediate) {
                th.classList.add('vibe-table-col-dragging');
                document.body.classList.add('vibe-body-table-reordering');
                try { dragState.handle.setPointerCapture?.(e.pointerId); } catch {}
            }

            document.addEventListener('pointermove', onPointerMove);
            document.addEventListener('pointerup', onPointerUp);
            document.addEventListener('pointercancel', onPointerCancel);
            document.addEventListener('keydown', onEscapeKey, true);
        });

        tableEl.addEventListener('keydown', (e) => {
            const handle = e.target?.closest?.('[vibe\\:table\\:col-handle]');
            if (!handle || handle.closest('table') !== tableEl || hasMergedCells(tableEl)) return;
            const th = handle.closest('th');
            if (!th) return;

            if (e.key === ' ' || e.key === 'Enter') {
                e.preventDefault();
                e.stopPropagation();
                if (!kbState) {
                    const ths = Array.from(tableEl.querySelectorAll('thead tr:first-child > th'));
                    kbState = { th, handle, startIdx: ths.indexOf(th) };
                    handle.setAttribute('aria-pressed', 'true');
                    th.classList.add('vibe-table-col-dragging');
                } else {
                    const ths = Array.from(tableEl.querySelectorAll('thead tr:first-child > th'));
                    const currentIdx = ths.indexOf(kbState.th);
                    kbState.handle.setAttribute('aria-pressed', 'false');
                    kbState.th.classList.remove('vibe-table-col-dragging');
                    if (currentIdx !== kbState.startIdx && currentIdx >= 0) {
                        emitColMove(kbState.startIdx, currentIdx);
                    }
                    kbState = null;
                }
                return;
            }

            if (e.key === 'Escape' && kbState) {
                e.preventDefault();
                e.stopPropagation();
                const ths = Array.from(tableEl.querySelectorAll('thead tr:first-child > th'));
                const currentIdx = ths.indexOf(kbState.th);
                if (currentIdx !== kbState.startIdx && currentIdx >= 0) {
                    moveColumnByIndex(tableEl, currentIdx, kbState.startIdx);
                }
                kbState.handle.setAttribute('aria-pressed', 'false');
                kbState.th.classList.remove('vibe-table-col-dragging');
                kbState.handle.focus?.({ preventScroll: true });
                kbState = null;
                announceTableStatus(tableEl, cancelMsg);
                return;
            }

            if (kbState && (e.key === 'ArrowLeft' || e.key === 'ArrowRight')) {
                e.preventDefault();
                e.stopPropagation();
                const rtl = typeof getComputedStyle === 'function' && getComputedStyle(tableEl).direction === 'rtl';
                const ths = Array.from(tableEl.querySelectorAll('thead tr:first-child > th'));
                const idx = ths.indexOf(th);
                const dir = (e.key === 'ArrowRight' ? 1 : -1) * (rtl ? -1 : 1);
                const nextIdx = Math.max(0, Math.min(ths.length - 1, idx + dir));
                if (nextIdx !== idx && moveColumnByIndex(tableEl, idx, nextIdx)) {
                    handle.focus?.({ preventScroll: true });
                }
            }
        });
    });
}

function findTableFromControl(el) {
    if (!el) return null;
    if (el.tagName === 'TABLE') return el;
    const toolbar = el.closest('.vibe-table-toolbar');
    if (toolbar) {
        const next = toolbar.nextElementSibling;
        if (next) return next.querySelector('table');
    }
    return el.closest('.vibe-table-wrapper')?.querySelector('table') || null;
}

export function vibeSetTableSize(el, size) {
    const resolved = ['sm', 'md', 'lg'].includes(size) ? size : 'md';
    const tableEl = findTableFromControl(el);
    if (!tableEl) return;

    TABLE_SIZE_CLASSES.forEach((cls) => tableEl.classList.remove(cls));
    tableEl.classList.add(`vibe-table-size-${resolved}`);
    tableEl.setAttribute('vibe:table:size', resolved);

    const toolbar = el.closest?.('.vibe-table-toolbar') || tableEl.closest('.vibe-table-wrapper')?.previousElementSibling;
    if (toolbar && toolbar.classList?.contains('vibe-table-toolbar')) {
        toolbar.querySelectorAll('[vibe\\:table\\:size-btn]').forEach((btn) => {
            const active = btn.getAttribute('vibe:table:size-btn') === resolved;
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
            btn.classList.toggle('bg-background', active);
            btn.classList.toggle('text-foreground', active);
            btn.classList.toggle('shadow-2xs', active);
            btn.classList.toggle('text-muted-foreground', !active);
        });
    }

    tableEl.dispatchEvent(new CustomEvent('vibe-table-size-change', {
        bubbles: true,
        detail: { size: resolved },
    }));
    syncPinnedTableColumns(tableEl, { pinAttr: 'vibe:table:pin', hasPinnedClass: 'vibe-table-has-pinned' });
}

export function vibeResetTableLayout(el) {
    const tableEl = findTableFromControl(el);
    if (!tableEl) return;
    const storageKey = tableEl.getAttribute('vibe:table:storage-key') || '';
    writeTableStorage(storageKey, 'widths', null);
    writeTableStorage(storageKey, 'colOrder', null);
    applyColumnWidthsToTable(tableEl, {});
    syncPinnedTableColumns(tableEl, { pinAttr: 'vibe:table:pin', hasPinnedClass: 'vibe-table-has-pinned' });
    tableEl.dispatchEvent(new CustomEvent('vibe-table-column-resize', {
        bubbles: true,
        detail: { widths: {} },
    }));
    announceTableStatus(tableEl, 'Table layout reset');
}

export function initPinnedTables(root = document) {
    if (typeof document === 'undefined') return;
    const scope = root && typeof root.querySelectorAll === 'function' ? root : document;
    const tables = new Set();
    if (scope.matches?.('table.vibe-table')) tables.add(scope);
    scope.querySelectorAll('table.vibe-table').forEach((t) => tables.add(t));
    tables.forEach((tableEl) => {
        if (tableEl.querySelector('[vibe\\:table\\:pin], .vibe-table-pin-left, .vibe-table-pin-right') || tableEl.closest('.vibe-table-scrollable')) {
            syncPinnedTableColumns(tableEl, { pinAttr: 'vibe:table:pin', hasPinnedClass: 'vibe-table-has-pinned' });
        }
    });
}

export function initTables(root = document) {
    initSelectableTables(root);
    initResizableTables(root);
    initReorderableTables(root);
    initPinnedTables(root);
    if (typeof document !== 'undefined') {
        const scope = root && typeof root.querySelectorAll === 'function' ? root : document;
        const tables = scope.matches?.('table.vibe-table') ? [scope] : Array.from(scope.querySelectorAll('table.vibe-table'));
        tables.forEach((tableEl) => animateTableBody(tableEl.tBodies?.[0]));
    }
}

export function vibeSortTable(el) {
    var th = el.tagName === 'TH' ? el : el.closest('th');
    if (!th) return;
    var table = th.closest('table');
    if (!table) return;
    var tbody = table.querySelector('tbody');
    if (!tbody) return;

    var colIndex = th.cellIndex;
    var currentDir = th.getAttribute('vibe:table:sort-direction');
    var newDir = currentDir === 'asc' ? 'desc' : 'asc';

    // 1. Reset other sortable headers in this table
    var allThs = table.querySelectorAll('th[vibe\\:table\\:sortable], th.table-col-sortable');
    allThs.forEach(function(otherTh) {
        if (otherTh !== th) {
            otherTh.removeAttribute('vibe:table:sort-direction');
            otherTh.removeAttribute('aria-sort');
            otherTh.classList.remove('is-sorted-asc', 'is-sorted-desc');
            var ascIcon = otherTh.querySelector('[vibe\\:table\\:sort-icon="asc"]');
            var descIcon = otherTh.querySelector('[vibe\\:table\\:sort-icon="desc"]');
            var neutralIcon = otherTh.querySelector('[vibe\\:table\\:sort-icon="neutral"]');
            if (ascIcon) ascIcon.style.display = 'none';
            if (descIcon) descIcon.style.display = 'none';
            if (neutralIcon) neutralIcon.style.display = '';
        }
    });

    // 2. Set new sort direction on active th and update icons
    th.setAttribute('vibe:table:sort-direction', newDir);
    th.setAttribute('aria-sort', newDir === 'asc' ? 'ascending' : 'descending');
    th.classList.remove('is-sorted-asc', 'is-sorted-desc');
    th.classList.add(newDir === 'asc' ? 'is-sorted-asc' : 'is-sorted-desc');
    var ascIcon = th.querySelector('[vibe\\:table\\:sort-icon="asc"]');
    var descIcon = th.querySelector('[vibe\\:table\\:sort-icon="desc"]');
    var neutralIcon = th.querySelector('[vibe\\:table\\:sort-icon="neutral"]');

    if (newDir === 'asc') {
        if (ascIcon) ascIcon.style.display = '';
        if (descIcon) descIcon.style.display = 'none';
        if (neutralIcon) neutralIcon.style.display = 'none';
    } else {
        if (ascIcon) ascIcon.style.display = 'none';
        if (descIcon) descIcon.style.display = '';
        if (neutralIcon) neutralIcon.style.display = 'none';
    }

    // 3. Collect direct body rows once and precompute sort keys (O(N)) without forced-layout innerText reads
    var sourceRows = tbody.children ? Array.from(tbody.children) : Array.from(tbody.querySelectorAll('tr'));
    var rows = sourceRows.filter(function(r) {
        return (!r.tagName || r.tagName === 'TR') && !r.hasAttribute('vibe:table:empty') && !r.classList.contains('vibe-table-empty');
    });
    if (rows.length <= 1) return;

    var getVal = function(row) {
        var cell = row.children[colIndex];
        if (!cell) return '';
        if (cell.dataset && cell.dataset.value !== undefined) {
            return String(cell.dataset.value).trim();
        }
        var timeEl = cell.querySelector ? cell.querySelector('time[datetime]') : null;
        if (timeEl) {
            var dt = timeEl.getAttribute('datetime');
            if (dt !== null && dt !== '') return dt.trim();
        }
        return (cell.textContent || '').trim();
    };

    var isColNumeric = true;
    var decorated = new Array(rows.length);
    for (var i = 0; i < rows.length; i++) {
        var raw = getVal(rows[i]);
        var num = 0;
        var hasNum = false;
        if (raw !== '') {
            var cleaned = raw.replace(/[$€£¥%,\s]/g, '');
            if (cleaned !== '' && !isNaN(cleaned)) {
                var parsed = parseFloat(cleaned);
                if (!isNaN(parsed)) {
                    num = parsed;
                    hasNum = true;
                }
            }
            if (!hasNum) isColNumeric = false;
        }
        decorated[i] = { row: rows[i], raw: raw, num: num };
    }

    var dirMul = newDir === 'asc' ? 1 : -1;
    decorated.sort(function(a, b) {
        if (isColNumeric) {
            return (a.num - b.num) * dirMul;
        }
        return TABLE_TEXT_COLLATOR.compare(a.raw, b.raw) * dirMul;
    });
    rows = decorated.map(function(entry) { return entry.row; });

    // 4. Batch reorder rows cleanly (moveBefore preserves active state where supported)
    if ('moveBefore' in Element.prototype) {
        rows.forEach(function(row) {
            tbody.moveBefore(row, null);
        });
    } else {
        var fragment = document.createDocumentFragment();
        rows.forEach(function(row) {
            fragment.appendChild(row);
        });
        tbody.appendChild(fragment);
    }

    var region = table.closest('[role="region"]');
    var statusEl = region ? region.querySelector('[vibe\\:table\\:status], .vibe-table-status') : null;
    if (statusEl) {
        var headerText = (th.textContent || '').trim() || ('Column ' + (colIndex + 1));
        statusEl.textContent = 'Sorted by ' + headerText + ', ' + (newDir === 'asc' ? 'ascending' : 'descending') + ', ' + rows.length + ' rows';
    }

    // 5. Dispatch custom event
    table.dispatchEvent(new CustomEvent('vibe-table-sorted', {
        bubbles: true,
        detail: { columnIndex: colIndex, direction: newDir }
    }));
}

function getSelectableTableRows(tableEl) {
    const tbody = tableEl?.querySelector('tbody');
    if (!tbody) return [];
    return Array.from(tbody.querySelectorAll('tr')).filter((row) => (
        row.closest('table') === tableEl &&
        !row.hasAttribute('vibe:table:empty') &&
        !row.classList.contains('vibe-table-empty') &&
        !row.closest('tfoot')
    ));
}

function getRowSelectionCheckbox(row) {
    if (!row) return null;
    const cached = tableRowCheckboxCache.get(row);
    if (cached !== undefined && (cached === null || cached.isConnected !== false)) {
        return cached;
    }
    const checkboxes = row.querySelectorAll?.('input[type="checkbox"]') || [];
    let resolved = null;
    for (const cb of checkboxes) {
        if (!cb.closest('[vibe\\:editable]')) {
            resolved = cb;
            break;
        }
    }
    tableRowCheckboxCache.set(row, resolved);
    return resolved;
}

function getRowSelectionKey(row, index) {
    if (row.hasAttribute('vibe:table:value')) return String(row.getAttribute('vibe:table:value'));
    if (row.dataset && row.dataset.value !== undefined) return String(row.dataset.value);
    if (row.id) return String(row.id);
    return String(index);
}

function isRowCurrentlySelected(row) {
    const cb = getRowSelectionCheckbox(row);
    if (cb) return Boolean(cb.checked);
    return row.classList.contains('is-selected') || row.getAttribute('aria-selected') === 'true';
}

function applyRowSelectedVisual(row, selected, { syncCheckbox = true } = {}) {
    SELECTED_ROW_CLASSES.forEach((cls) => row.classList.toggle(cls, Boolean(selected)));
    row.setAttribute('aria-selected', selected ? 'true' : 'false');
    if (syncCheckbox) {
        const cb = getRowSelectionCheckbox(row);
        if (cb && cb.checked !== Boolean(selected)) {
            cb.checked = Boolean(selected);
            cb.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }
}

function finalizeSelectableTableMetadata(tableEl, selectedRows, values, totalCount, { announce = true, emit = true } = {}) {
    const selectAllBox = tableEl.querySelector('thead input[type="checkbox"][vibe\\:table\\:select-all], thead input[type="checkbox"]');
    if (selectAllBox && selectAllBox.closest('table') === tableEl && totalCount > 0) {
        selectAllBox.checked = selectedRows.length > 0 && selectedRows.length === totalCount;
        selectAllBox.indeterminate = selectedRows.length > 0 && selectedRows.length < totalCount;
    }

    if (announce) {
        const region = tableEl.closest('[role="region"]');
        const statusEl = region ? region.querySelector('[vibe\\:table\\:status], .vibe-table-status') : null;
        if (statusEl) {
            statusEl.textContent = selectedRows.length > 0
                ? `${selectedRows.length} rows selected`
                : 'Selection cleared';
        }
    }

    if (emit) {
        tableEl.dispatchEvent(new CustomEvent('vibe-table-selection-change', {
            bubbles: true,
            detail: {
                values,
                selected: values,
                rows: selectedRows,
                count: selectedRows.length,
            },
        }));
    }
}

function syncSelectableTableState(tableEl, { announce = true, emit = true } = {}) {
    const rows = getSelectableTableRows(tableEl);
    const selectedRows = [];
    const values = [];

    rows.forEach((row, idx) => {
        const selected = isRowCurrentlySelected(row);
        if (row.classList.contains('is-selected') !== selected) {
            SELECTED_ROW_CLASSES.forEach((cls) => row.classList.toggle(cls, selected));
        }
        const nextAria = selected ? 'true' : 'false';
        if (row.getAttribute('aria-selected') !== nextAria) {
            row.setAttribute('aria-selected', nextAria);
        }
        if (selected) {
            selectedRows.push(row);
            values.push(getRowSelectionKey(row, idx));
        }
    });

    finalizeSelectableTableMetadata(tableEl, selectedRows, values, rows.length, { announce, emit });
}

export function initSelectableTables(root = document) {
    if (typeof document === 'undefined') return;
    const scope = root && typeof root.querySelectorAll === 'function' ? root : document;
    const tables = [];

    if (scope.matches?.('table[vibe\\:table\\:selectable="true"]')) {
        tables.push(scope);
    }
    scope.querySelectorAll('table[vibe\\:table\\:selectable="true"]').forEach((t) => tables.push(t));

    tables.forEach((tableEl) => {
        // Initialize aria-selected state on existing selectable rows without emitting initial change event
        getSelectableTableRows(tableEl).forEach((row) => {
            const initial = isRowCurrentlySelected(row);
            row.setAttribute('aria-selected', initial ? 'true' : 'false');
            const cb = getRowSelectionCheckbox(row);
            if (cb && initial !== cb.checked) {
                cb.checked = initial;
            }
        });
        syncSelectableTableState(tableEl, { announce: false, emit: false });

        if (!boundSelectableChangeTables.has(tableEl)) {
            boundSelectableChangeTables.add(tableEl);
            let syncing = false;

            tableEl.addEventListener('change', (e) => {
                if (syncing) return;
                const cb = e.target;
                if (!cb || cb.tagName !== 'INPUT' || cb.type !== 'checkbox') return;
                if (cb.closest('[vibe\\:editable]')) return;

                syncing = true;
                try {
                    const thead = tableEl.querySelector('thead');
                    if (thead && thead.contains(cb)) {
                        const checked = Boolean(cb.checked);
                        getSelectableTableRows(tableEl).forEach((row) => applyRowSelectedVisual(row, checked, { syncCheckbox: true }));
                    }
                    syncSelectableTableState(tableEl, { announce: true, emit: true });
                } finally {
                    syncing = false;
                }
            });

            attachShiftDragRowSelection(tableEl, {
                getScrollContainer: (tbl) => tbl.closest('.overflow-y-auto, [data-vibe-scroll-container]'),
                getRows: () => getSelectableTableRows(tableEl),
                getRowKey: (row, idx) => getRowSelectionKey(row, idx),
                isSelected: (row) => isRowCurrentlySelected(row),
                getSelectedCount: () => getSelectableTableRows(tableEl).filter(isRowCurrentlySelected).length,
                clearAllSelection: () => {
                    syncing = true;
                    try {
                        getSelectableTableRows(tableEl).forEach((row) => applyRowSelectedVisual(row, false, { syncCheckbox: true }));
                        const selectAllBox = tableEl.querySelector('thead input[type="checkbox"][vibe\\:table\\:select-all], thead input[type="checkbox"]');
                        if (selectAllBox && selectAllBox.closest('table') === tableEl) {
                            selectAllBox.checked = false;
                            selectAllBox.indeterminate = false;
                        }
                        syncSelectableTableState(tableEl, { announce: true, emit: true });
                    } finally {
                        syncing = false;
                    }
                },
                applyPreview: (row, previewSelected) => {
                    const next = Boolean(previewSelected);
                    if (row.classList.contains('is-selected') !== next) {
                        SELECTED_ROW_CLASSES.forEach((cls) => row.classList.toggle(cls, next));
                    }
                    const cb = getRowSelectionCheckbox(row);
                    if (cb) {
                        if (!('_vibePreDragChecked' in cb)) {
                            cb._vibePreDragChecked = cb.checked;
                        }
                        if (cb.checked !== next) {
                            cb.checked = next;
                        }
                    }
                },
                clearPreview: (row, { commit = false } = {}) => {
                    const cb = getRowSelectionCheckbox(row);
                    if (cb && '_vibePreDragChecked' in cb) {
                        if (!commit) {
                            const prev = Boolean(cb._vibePreDragChecked);
                            if (cb.checked !== prev) {
                                cb.checked = prev;
                            }
                            if (row.classList.contains('is-selected') !== prev) {
                                SELECTED_ROW_CLASSES.forEach((cls) => row.classList.toggle(cls, prev));
                            }
                        }
                        delete cb._vibePreDragChecked;
                    }
                },
                commitSelection: (nextKeys, meta) => {
                    syncing = true;
                    try {
                        const selectedRows = [];
                        const values = [];
                        meta.rowEntries.forEach((entry) => {
                            const row = entry.tr;
                            const selected = nextKeys.has(entry.key);
                            if (row.classList.contains('is-selected') !== selected) {
                                SELECTED_ROW_CLASSES.forEach((cls) => row.classList.toggle(cls, selected));
                            }
                            const nextAria = selected ? 'true' : 'false';
                            if (row.getAttribute('aria-selected') !== nextAria) {
                                row.setAttribute('aria-selected', nextAria);
                            }
                            const cb = getRowSelectionCheckbox(row);
                            if (cb && cb.checked !== selected) {
                                cb.checked = selected;
                                cb.dispatchEvent(new Event('change', { bubbles: true }));
                            }
                            if (selected) {
                                selectedRows.push(row);
                                values.push(entry.key);
                            }
                        });
                        finalizeSelectableTableMetadata(tableEl, selectedRows, values, meta.rowEntries.length, { announce: true, emit: true });
                    } finally {
                        syncing = false;
                    }
                },
            });
        }
    });
}

// Bind to window for inline onclick handlers
if (typeof window !== 'undefined') {
    window.vibeSortTable = vibeSortTable;
    window.vibeSetTableSize = vibeSetTableSize;
    window.vibeResetTableLayout = vibeResetTableLayout;
    window.VibeTable = {
        sort: vibeSortTable,
        setSize: vibeSetTableSize,
        resetLayout: vibeResetTableLayout,
        init: initTables,
        initSelectable: initSelectableTables,
        initResizable: initResizableTables,
        initReorderable: initReorderableTables,
        initPinned: initPinnedTables,
    };

    if (typeof document !== 'undefined') {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => initTables(document), { once: true });
        } else {
            initTables(document);
        }
        document.addEventListener('alpine:initialized', () => initTables(document));
        document.addEventListener('livewire:navigated', () => initTables(document));
    }
}

export default vibeSortTable;
