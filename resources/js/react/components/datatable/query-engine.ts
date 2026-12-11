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

export function applyDataTableQuery<T>(
    rows: T[],
    columns: Array<DataTableColumn<T>>,
    filters: Array<DataTableFilter<T>>,
    state: Pick<DataTableState, 'search' | 'columnSearch' | 'filters' | 'sorts' | 'page' | 'perPage'>,
): DataTableQueryResult<T> {
    const trimmedSearch = state.search.trim().toLowerCase();
    const explicitSearchableCols = columns.filter((col) => col.searchable === true);
    const searchableCols =
        explicitSearchableCols.length > 0
            ? explicitSearchableCols
            : columns.filter((col) => col.searchable !== false);
    const activeColumnSearches = Object.entries(state.columnSearch).filter(([, v]) => v.trim() !== '');
    const activeFilters = filters.filter((f) => isFilterValueActive(f, state.filters[f.key]));

    const filteredRows = rows.filter((row) => {
        if (trimmedSearch !== '' && searchableCols.length > 0) {
            const hit = searchableCols.some((col) =>
                resolveColumnSearchText(row, col).toLowerCase().includes(trimmedSearch),
            );
            if (!hit) return false;
        }

        for (const [colKey, needle] of activeColumnSearches) {
            const col = columns.find((c) => c.key === colKey);
            if (!col) continue;
            if (!resolveColumnSearchText(row, col).toLowerCase().includes(needle.trim().toLowerCase())) {
                return false;
            }
        }

        for (const filter of activeFilters) {
            if (!matchesDefaultFilter(row, filter, state.filters[filter.key])) {
                return false;
            }
        }

        return true;
    });

    const sortedRows =
        state.sorts.length === 0
            ? filteredRows
            : [...filteredRows].sort((a, b) => {
                  for (const rule of state.sorts) {
                      const col = columns.find((c) => (c.sortKey ?? c.key) === rule.key || c.key === rule.key);
                      if (!col) continue;
                      const va = resolveColumnSortValue(a, col);
                      const vb = resolveColumnSortValue(b, col);
                      const cmp = compareValues(va, vb, col.sortType ?? 'auto');
                      if (cmp !== 0) {
                          return rule.direction === 'desc' ? -cmp : cmp;
                      }
                  }
                  return 0;
              });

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
