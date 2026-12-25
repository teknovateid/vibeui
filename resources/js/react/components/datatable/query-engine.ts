import * as React from 'react';
import type {
    DataTableColumn,
    DataTableFilter,
    DataTableFilterValue,
    DataTableSortRule,
    DataTableState,
} from './types';

const TEXT_COLLATOR = new Intl.Collator(undefined, { numeric: true, sensitivity: 'base' });

export function resolveColumnRawValue<T>(row: T, column: Pick<DataTableColumn<T>, 'key' | 'accessor'>): unknown {
    if (typeof column.accessor === 'function') {
        return column.accessor(row);
    }
    const key = column.accessor ?? column.key;
    if (row !== null && typeof row === 'object') {
        return (row as Record<string, unknown>)[key];
    }
    return undefined;
}

export function resolveColumnSearchText<T>(row: T, column: DataTableColumn<T>): string {
    if (typeof column.searchValue === 'function') {
        return String(column.searchValue(row) ?? '');
    }
    const raw = resolveColumnRawValue(row, column);
    if (raw === null || raw === undefined) return '';
    if (raw instanceof Date) return raw.toISOString();
    if (typeof raw === 'object') return JSON.stringify(raw);
    return String(raw);
}

export function resolveColumnSortValue<T>(row: T, column: DataTableColumn<T>): string | number | Date | null | undefined {
    if (typeof column.sortValue === 'function') {
        return column.sortValue(row);
    }
    const raw = resolveColumnRawValue(row, column);
    if (raw instanceof Date || typeof raw === 'number' || typeof raw === 'string') {
        return raw;
    }
    if (typeof raw === 'boolean') {
        return raw ? 1 : 0;
    }
    if (raw === null || raw === undefined) {
        return null;
    }
    return String(raw);
}

function compareValues(
    a: string | number | Date | null | undefined,
    b: string | number | Date | null | undefined,
    sortType: 'auto' | 'text' | 'number' | 'date' = 'auto',
): number {
    if (a == null && b == null) return 0;
    if (a == null) return 1;
    if (b == null) return -1;

    if (sortType === 'number' || (typeof a === 'number' && typeof b === 'number')) {
        const na = Number(a);
        const nb = Number(b);
        if (!Number.isNaN(na) && !Number.isNaN(nb)) {
            return na - nb;
        }
    }

    if (sortType === 'date' || (a instanceof Date && b instanceof Date)) {
        const ta = a instanceof Date ? a.getTime() : Date.parse(String(a));
        const tb = b instanceof Date ? b.getTime() : Date.parse(String(b));
        if (!Number.isNaN(ta) && !Number.isNaN(tb)) {
            return ta - tb;
        }
    }

    return TEXT_COLLATOR.compare(String(a), String(b));
}

export function getDefaultFilterValues<T>(filters: Array<DataTableFilter<T>>): Record<string, DataTableFilterValue> {
    const defaults: Record<string, DataTableFilterValue> = {};
    for (const f of filters) {
        if (f.defaultValue !== undefined) {
            defaults[f.key] = f.defaultValue;
        } else if (f.type === 'multi-select') {
            defaults[f.key] = [];
        } else if (f.type === 'date-range' || f.type === 'number-range') {
            defaults[f.key] = ['', ''];
        } else {
            defaults[f.key] = '';
        }
    }
    return defaults;
}

export function isFilterValueActive<T>(filter: DataTableFilter<T>, val: DataTableFilterValue): boolean {
    if (val === undefined || val === null) return false;
    if (Array.isArray(val)) {
        return filter.type === 'multi-select'
            ? val.length > 0
            : Boolean(val[0]?.trim() || val[1]?.trim());
    }
    return String(val).trim() !== '';
}

export function formatFilterPillValue<T>(filter: DataTableFilter<T>, val: DataTableFilterValue): string {
    if (val === undefined || val === null) return '';
    if (filter.type === 'select') {
        return filter.options.find((o) => o.value === val)?.label ?? String(val);
    }
    if (filter.type === 'multi-select' && Array.isArray(val)) {
        return val
            .map((v) => filter.options.find((o) => o.value === v)?.label ?? v)
            .join(', ');
    }
    if (filter.type === 'boolean') {
        if (val === 'true') return filter.trueLabel ?? 'Yes';
        if (val === 'false') return filter.falseLabel ?? 'No';
        return '';
    }
    if ((filter.type === 'date-range' || filter.type === 'number-range') && Array.isArray(val)) {
        const [from, to] = val;
        if (from && to) return `${from} – ${to}`;
        if (from) return `>= ${from}`;
        if (to) return `<= ${to}`;
        return '';
    }
    return String(val);
}

function matchesDefaultFilter<T>(row: T, filter: DataTableFilter<T>, value: DataTableFilterValue): boolean {
    if (!isFilterValueActive(filter, value)) return true;

    if (filter.filterFn) {
        return filter.filterFn(row, value);
    }

    const raw =
        row !== null && typeof row === 'object'
            ? (row as Record<string, unknown>)[filter.key]
            : undefined;

    switch (filter.type) {
        case 'select': {
            return String(raw ?? '') === String(value);
        }
        case 'multi-select': {
            const list = Array.isArray(value) ? value : [];
            return list.includes(String(raw ?? ''));
        }
        case 'number': {
            const num = Number(raw);
            const target = Number(value);
            return !Number.isNaN(num) && !Number.isNaN(target) && num === target;
        }
        case 'text': {
            return String(raw ?? '')
                .toLowerCase()
                .includes(String(value).trim().toLowerCase());
        }
        case 'boolean': {
            const truthy = raw === true || raw === 1 || raw === '1' || raw === 'true' || Boolean(raw && raw !== 'false' && raw !== '0');
            return value === 'true' ? truthy : !truthy;
        }
        case 'date': {
            const iso = String(raw ?? '').slice(0, 10);
            return iso === String(value).slice(0, 10);
        }
        case 'datetime': {
            const rawStr = String(raw ?? '').trim().replace(' ', 'T');
            const targetStr = String(value).trim().replace(' ', 'T');
            return rawStr.slice(0, 16) === targetStr.slice(0, 16) || rawStr.slice(0, 10) === targetStr.slice(0, 10);
        }
        case 'date-range': {
            const [start, end] = Array.isArray(value) ? value : ['', ''];
            const iso = String(raw ?? '').slice(0, 10);
            if (!iso) return false;
            if (start && iso < start) return false;
            if (end && iso > end) return false;
            return true;
        }
        case 'number-range': {
            const [minStr, maxStr] = Array.isArray(value) ? value : ['', ''];
            const num = Number(raw);
            if (Number.isNaN(num)) return false;
            if (minStr !== '' && num < Number(minStr)) return false;
            if (maxStr !== '' && num > Number(maxStr)) return false;
            return true;
        }
    }
}

export interface DataTableQueryResult<T> {
    filteredRows: T[];
    sortedRows: T[];
    pagedRows: T[];
    totalItems: number;
    totalPages: number;
    currentPage: number;
    from: number;
    to: number;
}

function prepareSortKey(
    value: string | number | Date | null | undefined,
    sortType: 'auto' | 'text' | 'number' | 'date',
): string | number | null {
    if (value == null) return null;
    if (sortType === 'number') {
        const n = Number(value);
        return Number.isNaN(n) ? String(value) : n;
    }
    if (sortType === 'date') {
        if (value instanceof Date) return value.getTime();
        const t = Date.parse(String(value));
        return Number.isNaN(t) ? String(value) : t;
    }
    if (typeof value === 'number') return value;
    if (value instanceof Date) return value.getTime();
    return String(value);
}

function comparePreparedValues(
    a: string | number | null,
    b: string | number | null,
    sortType: 'auto' | 'text' | 'number' | 'date',
): number {
    if (a === null && b === null) return 0;
    if (a === null) return 1;
    if (b === null) return -1;
    if (typeof a === 'number' && typeof b === 'number') {
        return a - b;
    }
    if (sortType === 'number') {
        const na = Number(a);
        const nb = Number(b);
        if (!Number.isNaN(na) && !Number.isNaN(nb)) {
            return na - nb;
        }
    }
    return TEXT_COLLATOR.compare(String(a), String(b));
}

function prepareFilterMatcher<T>(filter: DataTableFilter<T>, value: DataTableFilterValue): ((row: T) => boolean) | null {
    if (!isFilterValueActive(filter, value)) return null;
    if (filter.filterFn) {
        return (row: T) => filter.filterFn!(row, value);
    }
    const key = filter.key;
    switch (filter.type) {
        case 'select': {
            const expected = String(value);
            return (row) => String(row !== null && typeof row === 'object' ? (row as Record<string, unknown>)[key] ?? '' : '') === expected;
        }
        case 'multi-select': {
            const allowed = new Set(Array.isArray(value) ? value : []);
            return (row) => allowed.has(String(row !== null && typeof row === 'object' ? (row as Record<string, unknown>)[key] ?? '' : ''));
        }
        case 'number': {
            const target = Number(value);
            if (Number.isNaN(target)) return () => false;
            return (row) => {
                const raw = row !== null && typeof row === 'object' ? (row as Record<string, unknown>)[key] : undefined;
                const num = Number(raw);
                return !Number.isNaN(num) && num === target;
            };
        }
        case 'text': {
            const needle = String(value).trim().toLowerCase();
            return (row) => {
                const raw = row !== null && typeof row === 'object' ? (row as Record<string, unknown>)[key] : undefined;
                return String(raw ?? '').toLowerCase().includes(needle);
            };
        }
        case 'boolean': {
            const wantTrue = value === 'true';
            return (row) => {
                const raw = row !== null && typeof row === 'object' ? (row as Record<string, unknown>)[key] : undefined;
                const truthy = raw === true || raw === 1 || raw === '1' || raw === 'true' || Boolean(raw && raw !== 'false' && raw !== '0');
                return wantTrue ? truthy : !truthy;
            };
        }
        case 'date': {
            const targetIso = String(value).slice(0, 10);
            return (row) => {
                const raw = row !== null && typeof row === 'object' ? (row as Record<string, unknown>)[key] : undefined;
                return String(raw ?? '').slice(0, 10) === targetIso;
            };
        }
        case 'datetime': {
            const targetStr = String(value).trim().replace(' ', 'T');
            const target16 = targetStr.slice(0, 16);
            const target10 = targetStr.slice(0, 10);
            return (row) => {
                const raw = row !== null && typeof row === 'object' ? (row as Record<string, unknown>)[key] : undefined;
                const rawStr = String(raw ?? '').trim().replace(' ', 'T');
                return rawStr.slice(0, 16) === target16 || rawStr.slice(0, 10) === target10;
            };
        }
        case 'date-range': {
            const [start, end] = Array.isArray(value) ? value : ['', ''];
            return (row) => {
                const raw = row !== null && typeof row === 'object' ? (row as Record<string, unknown>)[key] : undefined;
                const iso = String(raw ?? '').slice(0, 10);
                if (!iso) return false;
                if (start && iso < start) return false;
                if (end && iso > end) return false;
                return true;
            };
        }
        case 'number-range': {
            const [minStr, maxStr] = Array.isArray(value) ? value : ['', ''];
            const hasMin = minStr !== '';
            const hasMax = maxStr !== '';
            const minNum = hasMin ? Number(minStr) : 0;
            const maxNum = hasMax ? Number(maxStr) : 0;
            return (row) => {
                const raw = row !== null && typeof row === 'object' ? (row as Record<string, unknown>)[key] : undefined;
                const num = Number(raw);
                if (Number.isNaN(num)) return false;
                if (hasMin && num < minNum) return false;
                if (hasMax && num > maxNum) return false;
                return true;
            };
        }
    }
}

export function filterAndSortDataTableRows<T>(
    rows: T[],
    columns: Array<DataTableColumn<T>>,
    filters: Array<DataTableFilter<T>>,
    state: Pick<DataTableState, 'search' | 'columnSearch' | 'filters' | 'sorts'>,
): { filteredRows: T[]; sortedRows: T[] } {
    const trimmedSearch = state.search.trim().toLowerCase();
    const explicitSearchableCols = columns.filter((col) => col.searchable === true);
    const searchableCols =
        explicitSearchableCols.length > 0
            ? explicitSearchableCols
            : columns.filter((col) => col.searchable !== false);

    const colMap = new Map<string, DataTableColumn<T>>();
    for (const col of columns) {
        colMap.set(col.key, col);
        if (col.sortKey) colMap.set(col.sortKey, col);
    }

    const activeColumnSearches: Array<{ col: DataTableColumn<T>; needle: string }> = [];
    for (const [colKey, rawNeedle] of Object.entries(state.columnSearch)) {
        const needle = rawNeedle.trim().toLowerCase();
        if (needle === '') continue;
        const col = colMap.get(colKey);
        if (col) activeColumnSearches.push({ col, needle });
    }

    const filterMatchers: Array<(row: T) => boolean> = [];
    for (const filter of filters) {
        const matcher = prepareFilterMatcher(filter, state.filters[filter.key]);
        if (matcher) filterMatchers.push(matcher);
    }

    const filteredRows =
        trimmedSearch === '' && activeColumnSearches.length === 0 && filterMatchers.length === 0
            ? rows
            : rows.filter((row) => {
                  if (trimmedSearch !== '' && searchableCols.length > 0) {
                      const hit = searchableCols.some((col) =>
                          resolveColumnSearchText(row, col).toLowerCase().includes(trimmedSearch),
                      );
                      if (!hit) return false;
                  }

                  for (let i = 0; i < activeColumnSearches.length; i++) {
                      const entry = activeColumnSearches[i];
                      if (!resolveColumnSearchText(row, entry.col).toLowerCase().includes(entry.needle)) {
                          return false;
                      }
                  }

                  for (let i = 0; i < filterMatchers.length; i++) {
                      if (!filterMatchers[i](row)) {
                          return false;
                      }
                  }

                  return true;
              });

    const resolvedSorts: Array<{
        col: DataTableColumn<T>;
        dir: 1 | -1;
        sortType: 'auto' | 'text' | 'number' | 'date';
    }> = [];
    for (const rule of state.sorts) {
        const col = colMap.get(rule.key);
        if (col) {
            resolvedSorts.push({
                col,
                dir: rule.direction === 'desc' ? -1 : 1,
                sortType: col.sortType ?? 'auto',
            });
        }
    }

    let sortedRows: T[];
    if (resolvedSorts.length === 0 || filteredRows.length <= 1) {
        sortedRows = filteredRows;
    } else if (resolvedSorts.length === 1) {
        // Precompute sort keys once per row (O(N)) to avoid repeated Date.parse/Number/accessor work inside sort comparator.
        const { col, dir, sortType } = resolvedSorts[0];
        const decorated = filteredRows.map((row) => ({
            row,
            key: prepareSortKey(resolveColumnSortValue(row, col), sortType),
        }));
        decorated.sort((a, b) => comparePreparedValues(a.key, b.key, sortType) * dir);
        sortedRows = decorated.map((entry) => entry.row);
    } else {
        const sortCount = resolvedSorts.length;
        const decorated = filteredRows.map((row) => {
            const keys = new Array<string | number | null>(sortCount);
            for (let i = 0; i < sortCount; i++) {
                const s = resolvedSorts[i];
                keys[i] = prepareSortKey(resolveColumnSortValue(row, s.col), s.sortType);
            }
            return { row, keys };
        });
        decorated.sort((a, b) => {
            for (let i = 0; i < sortCount; i++) {
                const s = resolvedSorts[i];
                const cmp = comparePreparedValues(a.keys[i], b.keys[i], s.sortType);
                if (cmp !== 0) return cmp * s.dir;
            }
            return 0;
        });
        sortedRows = decorated.map((entry) => entry.row);
    }

    return { filteredRows, sortedRows };
}

export function applyDataTableQuery<T>(
    rows: T[],
    columns: Array<DataTableColumn<T>>,
    filters: Array<DataTableFilter<T>>,
    state: Pick<DataTableState, 'search' | 'columnSearch' | 'filters' | 'sorts' | 'page' | 'perPage'>,
): DataTableQueryResult<T> {
    const { filteredRows, sortedRows } = filterAndSortDataTableRows(rows, columns, filters, state);

    const totalItems = sortedRows.length;
    const isShowAll = state.perPage <= 0;
    const effectivePerPage = isShowAll ? Math.max(1, totalItems) : Math.max(1, state.perPage);
    const totalPages = Math.max(1, isShowAll ? 1 : Math.ceil(totalItems / effectivePerPage));
    const currentPage = Math.min(Math.max(1, state.page), totalPages);
    const startIdx = isShowAll ? 0 : (currentPage - 1) * effectivePerPage;
    const pagedRows = isShowAll ? sortedRows : sortedRows.slice(startIdx, startIdx + effectivePerPage);
    const from = totalItems === 0 ? 0 : startIdx + 1;
    const to = totalItems === 0 ? 0 : startIdx + pagedRows.length;

    return {
        filteredRows,
        sortedRows,
        pagedRows,
        totalItems,
        totalPages,
        currentPage,
        from,
        to,
    };
}

export interface UseDataTableStateOptions {
    search?: string;
    perPage?: number;
    defaultSort?: DataTableSortRule[];
    filters?: Record<string, DataTableFilterValue>;
}

export function useDataTableState(initial: UseDataTableStateOptions = {}) {
    const [search, setSearchState] = React.useState(initial.search ?? '');
    const [columnSearch, setColumnSearchState] = React.useState<Record<string, string>>({});
    const [filters, setFiltersState] = React.useState<Record<string, DataTableFilterValue>>(initial.filters ?? {});
    const [sorts, setSorts] = React.useState<DataTableSortRule[]>(initial.defaultSort ?? []);
    const [page, setPage] = React.useState(1);
    const [perPage, setPerPageState] = React.useState(initial.perPage ?? 10);

    const setSearch = React.useCallback((next: string) => {
        setSearchState(next);
        setPage(1);
    }, []);

    const setColumnSearch = React.useCallback((next: Record<string, string>) => {
        setColumnSearchState(next);
        setPage(1);
    }, []);

    const setFilters = React.useCallback((next: Record<string, DataTableFilterValue>) => {
        setFiltersState(next);
        setPage(1);
    }, []);

    const setPerPage = React.useCallback((next: number) => {
        setPerPageState(next);
        setPage(1);
    }, []);

    const toQueryParams = React.useCallback(() => {
        const params: Record<string, unknown> = {
            page,
            per_page: perPage,
        };
        if (search.trim() !== '') params.search = search.trim();
        if (sorts.length > 0) {
            params.sort = sorts[0].key;
            params.direction = sorts[0].direction;
        }
        Object.entries(filters).forEach(([k, v]) => {
            if (Array.isArray(v) ? v.some(Boolean) : v !== undefined && String(v).trim() !== '') {
                params[`filter_${k}`] = v;
            }
        });
        Object.entries(columnSearch).forEach(([k, v]) => {
            if (v.trim() !== '') params[`col_${k}`] = v.trim();
        });
        return params;
    }, [columnSearch, filters, page, perPage, search, sorts]);

    return {
        state: { search, columnSearch, filters, sorts, page, perPage } satisfies DataTableState,
        search,
        columnSearch,
        filters,
        sorts,
        page,
        perPage,
        setSearch,
        setColumnSearch,
        setFilters,
        setSorts,
        setPage,
        setPerPage,
        toQueryParams,
    };
}
