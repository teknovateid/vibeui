import * as React from 'react';
import type { DataTableLabels, DataTablePaginationMethod } from './types';
export interface DataTablePaginationProps {
    tableId: string;
    pagination: boolean;
    paginationMethod: DataTablePaginationMethod;
    showDetails: boolean;
    page: number;
    totalPages: number;
    totalItems: number;
    from: number;
    to: number;
    currentCount: number;
    onPageChange: (nextPage: number) => void;
    keyboardShortcuts: boolean;
    isScopeActive: () => boolean;
    labels: Required<DataTableLabels>;
}
export declare function DataTablePagination({ tableId, pagination, paginationMethod, showDetails, page, totalPages, totalItems, from, to, currentCount, onPageChange, keyboardShortcuts, isScopeActive, labels, }: DataTablePaginationProps): React.JSX.Element | null;
