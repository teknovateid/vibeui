import * as React from 'react';
export type PaginationMode = 'standard' | 'simple' | 'cursor';
export interface PaginationProps extends React.HTMLAttributes<HTMLDivElement> {
    currentPage: number;
    lastPage?: number;
    total?: number;
    perPage?: number;
    from?: number;
    to?: number;
    mode?: PaginationMode;
    hasMorePages?: boolean;
    hasPrevPage?: boolean;
    maxVisible?: number;
    scrollTo?: string | false;
    labels?: {
        navigation?: string;
        showing?: string;
        to?: string;
        of?: string;
        results?: string;
        previous?: string;
        next?: string;
        gotoPage?: string;
    };
    onPageChange?: (page: number) => void;
    onPrevious?: () => void;
    onNext?: () => void;
}
export declare const Pagination: React.ForwardRefExoticComponent<PaginationProps & React.RefAttributes<HTMLDivElement>>;
