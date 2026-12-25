import * as React from 'react';
import { type EmptyIconPreset, type EmptySize, type EmptyVariant } from './Empty';
export type TableVariant = 'default' | 'striped' | 'bordered' | 'flush';
export type TableSize = 'sm' | 'md' | 'lg';
export interface TableProps extends React.TableHTMLAttributes<HTMLTableElement> {
    variant?: TableVariant;
    dense?: boolean;
    size?: TableSize;
    onSizeChange?: (size: TableSize) => void;
    showSizeControl?: boolean;
    hoverable?: boolean;
    caption?: React.ReactNode;
    wrapperClassName?: string;
    containerClass?: string;
    selectable?: boolean;
    dragSelect?: boolean;
    selectedKeys?: string[];
    defaultSelectedKeys?: string[];
    onSelectionChange?: (keys: string[]) => void;
    resizable?: boolean;
    minColumnWidth?: number;
    columnWidths?: Record<string, number>;
    defaultColumnWidths?: Record<string, number>;
    onColumnWidthsChange?: (widths: Record<string, number>) => void;
    reorderRows?: boolean;
    onRowReorder?: (fromIndex: number, toIndex: number, orderedValues: string[]) => void;
    reorderColumns?: boolean;
    onColumnReorder?: (fromIndex: number, toIndex: number, orderedKeys: string[]) => void;
    storageKey?: string;
    stickyHeader?: boolean;
    stickyFooter?: boolean;
    maxHeight?: number | string;
    confirmUnselectLabels?: {
        title?: string;
        message?: string;
        confirm?: string;
        cancel?: string;
    };
    dragLabels?: {
        selecting?: string;
        deselecting?: string;
    };
    animation?: boolean;
}
export declare const Table: React.ForwardRefExoticComponent<TableProps & React.RefAttributes<HTMLTableElement>>;
export interface TableHeaderProps extends React.HTMLAttributes<HTMLTableSectionElement> {
    sticky?: boolean;
}
export declare const TableHeader: React.ForwardRefExoticComponent<TableHeaderProps & React.RefAttributes<HTMLTableSectionElement>>;
export declare const TableBody: React.ForwardRefExoticComponent<React.HTMLAttributes<HTMLTableSectionElement> & React.RefAttributes<HTMLTableSectionElement>>;
export interface TableFooterProps extends React.HTMLAttributes<HTMLTableSectionElement> {
    sticky?: boolean;
}
export declare const TableFooter: React.ForwardRefExoticComponent<TableFooterProps & React.RefAttributes<HTMLTableSectionElement>>;
export interface TableRowProps extends React.HTMLAttributes<HTMLTableRowElement> {
    selected?: boolean;
    clickable?: boolean;
    value?: string | number;
    reorderable?: boolean;
}
export declare const TableRow: React.ForwardRefExoticComponent<TableRowProps & React.RefAttributes<HTMLTableRowElement>>;
export interface TableHeadProps extends React.ThHTMLAttributes<HTMLTableCellElement> {
    align?: 'left' | 'center' | 'right';
    sortable?: boolean;
    sorted?: boolean;
    direction?: 'asc' | 'desc' | null;
    onSort?: () => void;
    columnKey?: string;
    width?: number | string;
    minWidth?: number;
    maxWidth?: number;
    resizable?: boolean;
    reorderable?: boolean;
    pin?: 'left' | 'right';
}
export declare const TableHead: React.ForwardRefExoticComponent<TableHeadProps & React.RefAttributes<HTMLTableCellElement>>;
export interface TableCellProps extends React.TdHTMLAttributes<HTMLTableCellElement> {
    align?: 'left' | 'center' | 'right';
    variant?: 'default' | 'strong' | 'muted';
    nowrap?: boolean;
    pin?: 'left' | 'right';
}
export declare const TableCell: React.ForwardRefExoticComponent<TableCellProps & React.RefAttributes<HTMLTableCellElement>>;
export interface TableEmptyProps extends Omit<React.HTMLAttributes<HTMLTableRowElement>, 'title'> {
    colSpan?: number;
    title?: React.ReactNode;
    description?: React.ReactNode;
    icon?: EmptyIconPreset | React.ReactNode;
    variant?: EmptyVariant;
    size?: EmptySize;
    actions?: React.ReactNode;
    children?: React.ReactNode;
}
export declare const TableEmpty: React.ForwardRefExoticComponent<TableEmptyProps & React.RefAttributes<HTMLTableRowElement>>;
export interface TablePaginationProps {
    page: number;
    totalPages: number;
    onPageChange: (nextPage: number) => void;
    totalItems?: number;
    className?: string;
}
export declare const TablePagination: React.ForwardRefExoticComponent<TablePaginationProps & React.RefAttributes<HTMLDivElement>>;
