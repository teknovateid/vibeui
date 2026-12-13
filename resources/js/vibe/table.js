/**
 * Vibe UI - Table Component Vanilla JS
 * Handles client-side table sorting, direction indicator toggling, row reordering,
 * and opt-in Shift+Drag multi-row selection for <vibe:table selectable>.
 */

import { attachShiftDragRowSelection } from './core.js';

const SELECTED_ROW_CLASSES = [
    'is-selected',
    'bg-primary/5',
    'hover:bg-primary/10',
    'dark:bg-primary/10',
    'dark:hover:bg-primary/15',
];

const boundSelectableChangeTables = new WeakSet();
const TABLE_TEXT_COLLATOR = new Intl.Collator(undefined, { numeric: true, sensitivity: 'base' });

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

    // 3. Collect rows from tbody
    var rows = Array.from(tbody.querySelectorAll('tr')).filter(function(r) {
        return !r.hasAttribute('vibe:table:empty') && !r.classList.contains('vibe-table-empty') && !r.closest('tfoot');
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
        return (cell.innerText || cell.textContent || '').trim();
    };

    var cleanVal = function(v) {
        return v.replace(/[$€£¥%,\s]/g, '');
    };

    var isNumeric = function(v) {
        if (!v || v.trim() === '') return false;
        var cleaned = cleanVal(v);
        return !isNaN(cleaned) && !isNaN(parseFloat(cleaned));
    };

    var isColNumeric = rows.length > 0 && rows.every(function(r) {
        var v = getVal(r);
        return v === '' || isNumeric(v);
    });

    rows.sort(function(a, b) {
        var valA = getVal(a);
        var valB = getVal(b);
        if (isColNumeric) {
            var numA = isNumeric(valA) ? parseFloat(cleanVal(valA)) : 0;
            var numB = isNumeric(valB) ? parseFloat(cleanVal(valB)) : 0;
            return newDir === 'asc' ? numA - numB : numB - numA;
        }
        var cmp = TABLE_TEXT_COLLATOR.compare(valA, valB);
        return newDir === 'asc' ? cmp : -cmp;
    });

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
        var headerText = (th.innerText || th.textContent || '').trim() || ('Column ' + (colIndex + 1));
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
    const checkboxes = row?.querySelectorAll?.('input[type="checkbox"]') || [];
    for (const cb of checkboxes) {
        if (!cb.closest('[vibe\\:editable]')) return cb;
    }
    return null;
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

function syncSelectableTableState(tableEl, { announce = true, emit = true } = {}) {
    const rows = getSelectableTableRows(tableEl);
    const selectedRows = [];
    const values = [];

    rows.forEach((row, idx) => {
        const selected = isRowCurrentlySelected(row);
        SELECTED_ROW_CLASSES.forEach((cls) => row.classList.toggle(cls, selected));
        row.setAttribute('aria-selected', selected ? 'true' : 'false');
        if (selected) {
            selectedRows.push(row);
            values.push(getRowSelectionKey(row, idx));
        }
    });

    const selectAllBox = tableEl.querySelector('thead input[type="checkbox"][vibe\\:table\\:select-all], thead input[type="checkbox"]');
    if (selectAllBox && selectAllBox.closest('table') === tableEl && rows.length > 0) {
        selectAllBox.checked = selectedRows.length > 0 && selectedRows.length === rows.length;
        selectAllBox.indeterminate = selectedRows.length > 0 && selectedRows.length < rows.length;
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
                    SELECTED_ROW_CLASSES.forEach((cls) => row.classList.toggle(cls, Boolean(previewSelected)));
                    const cb = getRowSelectionCheckbox(row);
                    if (cb) {
                        if (!('_vibePreDragChecked' in cb)) {
                            cb._vibePreDragChecked = cb.checked;
                        }
                        cb.checked = Boolean(previewSelected);
                    }
                },
                clearPreview: (row, { commit = false } = {}) => {
                    const cb = getRowSelectionCheckbox(row);
                    if (cb && '_vibePreDragChecked' in cb) {
                        if (!commit) {
                            cb.checked = Boolean(cb._vibePreDragChecked);
                            SELECTED_ROW_CLASSES.forEach((cls) => row.classList.toggle(cls, Boolean(cb._vibePreDragChecked)));
                        }
                        delete cb._vibePreDragChecked;
                    }
                },
                commitSelection: (nextKeys, meta) => {
                    syncing = true;
                    try {
                        meta.rowEntries.forEach((entry) => {
                            applyRowSelectedVisual(entry.tr, nextKeys.has(entry.key), { syncCheckbox: true });
                        });
                        syncSelectableTableState(tableEl, { announce: true, emit: true });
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
    window.VibeTable = {
        sort: vibeSortTable,
        initSelectable: initSelectableTables,
    };

    if (typeof document !== 'undefined') {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => initSelectableTables(document), { once: true });
        } else {
            initSelectableTables(document);
        }
        document.addEventListener('alpine:initialized', () => initSelectableTables(document));
        document.addEventListener('livewire:navigated', () => initSelectableTables(document));
    }
}

export default vibeSortTable;
