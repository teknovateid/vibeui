import * as React from 'react';
import type { DataTableColumn, DataTableFilter, DataTableFilterValue, DataTableSortRule, DataTableState } from './types';
export declare function resolveColumnRawValue<T>(row: T, column: Pick<DataTableColumn<T>, 'key' | 'accessor'>): unknown;
export declare function resolveColumnSearchText<T>(row: T, column: DataTableColumn<T>): string;
export declare function resolveColumnSortValue<T>(row: T, column: DataTableColumn<T>): string | number | Date | null | undefined;
export declare function getDefaultFilterValues<T>(filters: Array<DataTableFilter<T>>): Record<string, DataTableFilterValue>;
export declare function isFilterValueActive<T>(filter: DataTableFilter<T>, val: DataTableFilterValue): boolean;
export declare function formatFilterPillValue<T>(filter: DataTableFilter<T>, val: DataTableFilterValue): string;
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
export declare function filterAndSortDataTableRows<T>(rows: T[], columns: Array<DataTableColumn<T>>, filters: Array<DataTableFilter<T>>, state: Pick<DataTableState, 'search' | 'columnSearch' | 'filters' | 'sorts'>): {
    filteredRows: T[];
    sortedRows: T[];
};
export declare function applyDataTableQuery<T>(rows: T[], columns: Array<DataTableColumn<T>>, filters: Array<DataTableFilter<T>>, state: Pick<DataTableState, 'search' | 'columnSearch' | 'filters' | 'sorts' | 'page' | 'perPage'>): DataTableQueryResult<T>;
export interface UseDataTableStateOptions {
    search?: string;
    perPage?: number;
    defaultSort?: DataTableSortRule[];
    filters?: Record<string, DataTableFilterValue>;
}
export declare function useDataTableState(initial?: UseDataTableStateOptions): {
    state: {
        search: string;
        columnSearch: Record<string, string>;
        filters: Record<string, DataTableFilterValue>;
        sorts: DataTableSortRule[];
        page: number;
        perPage: number;
    };
    search: string;
    columnSearch: Record<string, string>;
    filters: Record<string, DataTableFilterValue>;
    sorts: DataTableSortRule[];
    page: number;
    perPage: number;
    setSearch: (next: string) => void;
    setColumnSearch: (next: Record<string, string>) => void;
    setFilters: (next: Record<string, DataTableFilterValue>) => void;
    setSorts: React.Dispatch<React.SetStateAction<DataTableSortRule[]>>;
    setPage: React.Dispatch<React.SetStateAction<number>>;
    setPerPage: (next: number) => void;
    toQueryParams: () => Record<string, unknown>;
};
