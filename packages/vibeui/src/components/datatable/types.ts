import type * as React from 'react';
import type { EditableOption, EditableVariant } from '../Editable';
import type { EmptyIconPreset } from '../Empty';
import type { InputSize } from '../Input';

export type DataTableVariant = 'default' | 'striped' | 'zebra' | 'bordered';
export type DataTableDensity = 'compact' | 'default' | 'relaxed';
export type DataTableSortDirection = 'asc' | 'desc';
export type DataTableCollapseMode = 'always' | 'tablet' | 'mobile';
export type DataTableFilterLayout = 'popover' | 'slide-down';
export type DataTablePaginationMethod = 'standard' | 'simple' | 'cursor';
export type DataTableMode = 'client' | 'server';

export interface DataTableSortRule {
    key: string;
    direction: DataTableSortDirection;
}

export type DataTableEditableType =
    | 'text'
    | 'email'
    | 'url'
    | 'tel'
    | 'number'
    | 'date'
    | 'datetime'
    | 'time'
    | 'textarea'
    | 'select';

export interface DataTableEditableConfig<T> {
    name?: string;
    type?: DataTableEditableType;
    options?: EditableOption[] | ((row: T) => EditableOption[]);
    native?: boolean;
    searchable?: boolean;
    clearable?: boolean;
    variant?: EditableVariant;
    size?: InputSize;
    block?: boolean;
    actions?: boolean;
    saveOnBlur?: boolean;
    placeholder?: string;
    emptyText?: string;
    disabled?: boolean | ((row: T) => boolean);
    getValue?: (row: T) => string;
    formatDisplay?: (value: string, row: T) => React.ReactNode;
    onSave?: (row: T, field: string, nextValue: string) => void | Promise<void>;
    savedToast?: boolean | string | ((row: T, nextValue: string) => string);
}

export interface DataTableColumnSearchConfig {
    placeholder?: string;
    className?: string;
    location?: 'secondaryHeader' | 'footer';
}

export interface DataTableColumnSlotContext<T> {
    columnSearch: Record<string, string>;
    setColumnSearch: (key: string, value: string) => void;
    clearColumnSearch: (key?: string) => void;
    visibleRows: T[];
    filteredRows: T[];
}

export interface DataTableColumn<T> {
    key: string;
    title: React.ReactNode;
    accessor?: (keyof T & string) | ((row: T) => unknown);
    sortable?: boolean;
    sortKey?: string;
    sortType?: 'auto' | 'text' | 'number' | 'date';
    sortValue?: (row: T) => string | number | Date | null | undefined;
    searchable?: boolean;
    searchValue?: (row: T) => string;
    render?: (row: T, rowIndex: number, colIndex: number) => React.ReactNode;
    align?: 'left' | 'center' | 'right';
    collapse?: DataTableCollapseMode;
    hide?: boolean;
    excludeFromColumnSelect?: boolean;
    clickable?: boolean;
    columnSearch?: boolean | DataTableColumnSearchConfig;
    secondaryHeader?: React.ReactNode | ((ctx: DataTableColumnSlotContext<T>) => React.ReactNode);
    footer?: React.ReactNode | ((visibleRows: T[], filteredRows: T[], ctx: DataTableColumnSlotContext<T>) => React.ReactNode);
    editable?: boolean | DataTableEditableConfig<T>;
    headerClassName?: string;
    cellClassName?: string | ((row: T, rowIndex: number) => string);
    footerClassName?: string;
    width?: number | string;
    minWidth?: number;
    maxWidth?: number;
    resizable?: boolean;
    reorderable?: boolean;
    pin?: 'left' | 'right';
}

export interface DataTableFilterOption {
    value: string;
    label: string;
    description?: string;
}

export type DataTableFilterValue = string | string[] | [string, string] | undefined;

export interface DataTableBaseFilter<T> {
    key: string;
    label: string;
    defaultValue?: DataTableFilterValue;
    filterFn?: (row: T, value: DataTableFilterValue) => boolean;
}

export interface DataTableSelectFilter<T> extends DataTableBaseFilter<T> {
    type: 'select';
    options: DataTableFilterOption[];
    defaultValue?: string;
    placeholder?: string;
    searchable?: boolean;
    clearable?: boolean;
}

export interface DataTableMultiSelectFilter<T> extends DataTableBaseFilter<T> {
    type: 'multi-select';
    options: DataTableFilterOption[];
    defaultValue?: string[];
    placeholder?: string;
    searchable?: boolean;
}

export interface DataTableTextFilter<T> extends DataTableBaseFilter<T> {
    type: 'text';
    defaultValue?: string;
    placeholder?: string;
}

export interface DataTableDateFilter<T> extends DataTableBaseFilter<T> {
    type: 'date' | 'datetime';
    defaultValue?: string;
    placeholder?: string;
    minDate?: string;
    maxDate?: string;
}

export interface DataTableNumberFilter<T> extends DataTableBaseFilter<T> {
    type: 'number';
    defaultValue?: string;
    placeholder?: string;
    min?: number;
    max?: number;
    step?: number | 'any';
}

export interface DataTableDateRangeFilter<T> extends DataTableBaseFilter<T> {
    type: 'date-range';
    defaultValue?: [string, string];
    minDate?: string;
    maxDate?: string;
}

export interface DataTableNumberRangeFilter<T> extends DataTableBaseFilter<T> {
    type: 'number-range';
    defaultValue?: [string, string];
    minPlaceholder?: string;
    maxPlaceholder?: string;
}

export interface DataTableBooleanFilter<T> extends DataTableBaseFilter<T> {
    type: 'boolean';
    defaultValue?: '' | 'true' | 'false';
    allLabel?: string;
    trueLabel?: string;
    falseLabel?: string;
}

export type DataTableFilter<T = Record<string, unknown>> =
    | DataTableSelectFilter<T>
    | DataTableMultiSelectFilter<T>
    | DataTableTextFilter<T>
    | DataTableNumberFilter<T>
    | DataTableDateFilter<T>
    | DataTableDateRangeFilter<T>
    | DataTableNumberRangeFilter<T>
    | DataTableBooleanFilter<T>;

export interface DataTableConfirmConfig {
    title?: string;
    message?: string;
    confirmText?: string;
    cancelText?: string;
    destructive?: boolean;
    confirmVariant?: 'primary' | 'destructive';
}

export interface DataTableBulkActionHelpers<T> {
    selectedKeys: string[];
    selectedRows: T[];
    selectAllAcrossPages: boolean;
    clearSelected: () => void;
}

export interface DataTableBulkAction<T = Record<string, unknown>> {
    key: string;
    label: string;
    icon?: React.ReactNode;
    variant?: 'default' | 'primary' | 'secondary' | 'destructive' | 'success';
    confirm?: boolean | string | DataTableConfirmConfig;
    disabled?: boolean | ((helpers: DataTableBulkActionHelpers<T>) => boolean);
    onClick: (selectedKeys: string[], helpers: DataTableBulkActionHelpers<T>) => void | Promise<void>;
}

export type DataTableContextMenuEntry<T = Record<string, unknown>> =
    | { type: 'label'; label: React.ReactNode }
    | { type: 'separator' }
    | {
          type: 'item';
          key?: string;
          label: React.ReactNode;
          icon?: React.ReactNode;
          href?: string;
          target?: string;
          destructive?: boolean;
          confirm?: boolean | string | DataTableConfirmConfig;
          disabled?: boolean;
          onSelect?: (row: T) => void | Promise<void>;
      };

export interface DataTableConfigurableSlots {
    beforeWrapper?: React.ReactNode;
    afterWrapper?: React.ReactNode;
    beforeTools?: React.ReactNode;
    afterTools?: React.ReactNode;
    beforeToolbar?: React.ReactNode;
    afterToolbar?: React.ReactNode;
    toolbarLeftStart?: React.ReactNode;
    toolbarLeftEnd?: React.ReactNode;
    toolbarRightStart?: React.ReactNode;
    toolbarRightEnd?: React.ReactNode;
    beforePagination?: React.ReactNode;
    afterPagination?: React.ReactNode;
}

export interface DataTableState {
    search: string;
    columnSearch: Record<string, string>;
    filters: Record<string, DataTableFilterValue>;
    sorts: DataTableSortRule[];
    page: number;
    perPage: number;
    visibleColumns?: string[];
    columnOrder?: string[];
    columnWidths?: Record<string, number>;
    density?: DataTableDensity;
}

export interface DataTableLabels {
    searchPlaceholder?: string;
    clearSearch?: string;
    filters?: string;
    resetFilter?: string;
    resetAllFilters?: string;
    columns?: string;
    allColumns?: string;
    allRows?: string;
    reorder?: string;
    saveOrder?: string;
    cancelReorder?: string;
    selectedCount?: string;
    selectPageOrAll?: string;
    selectThisPage?: string;
    selectAll?: string;
    clearSelected?: string;
    deselectAll?: string;
    bulkActions?: string;
    loading?: string;
    emptyTitle?: string;
    emptyDescription?: string;
    showing?: string;
    to?: string;
    of?: string;
    results?: string;
    previous?: string;
    next?: string;
    toggleDetails?: string;
    dragSelecting?: string;
    dragDeselecting?: string;
    confirmUnselectTitle?: string;
    confirmUnselectMessage?: string;
    confirmUnselectConfirm?: string;
    confirmUnselectCancel?: string;
    confirmDeleteTitle?: string;
    confirmDeleteMessage?: string;
    confirmDeleteConfirm?: string;
    confirmDeleteCancel?: string;
    density?: string;
    densityCompact?: string;
    densityDefault?: string;
    densityRelaxed?: string;
    reorderColumns?: string;
    resetColumns?: string;
    resizeColumn?: string;
    moveColumnLeft?: string;
    moveColumnRight?: string;
    moveRowUp?: string;
    moveRowDown?: string;
}

export interface DataTableProps<T = Record<string, unknown>> {
    rows: T[];
    columns: Array<DataTableColumn<T>>;
    primaryKey?: string;
    getRowKey?: (row: T, index: number) => string | number;
    caption?: React.ReactNode;

    /** 'client' computes search/filters/sort/pagination locally; 'server' forwards state changes to backend/Inertia */
    mode?: DataTableMode;
    totalItems?: number;

    /** Visual variants matching Blade DataTable */
    variant?: DataTableVariant;
    bordered?: boolean;
    striped?: boolean;
    zebra?: boolean;

    /** Lazy mounting via IntersectionObserver + loading skeleton states */
    lazy?: boolean;
    placeholder?: React.ReactNode;
    loading?: boolean;
    loadingPlaceholder?: React.ReactNode;

    /** Global Search */
    searchable?: boolean;
    search?: string;
    defaultSearch?: string;
    onSearchChange?: (search: string) => void;
    searchDebounce?: number;
    searchPlaceholder?: string;

    /** Per-column search */
    columnSearch?: Record<string, string>;
    defaultColumnSearch?: Record<string, string>;
    onColumnSearchChange?: (columnSearch: Record<string, string>) => void;

    /** Filters */
    filters?: Array<DataTableFilter<T>>;
    filterLayout?: DataTableFilterLayout;
    defaultFiltersOpen?: boolean;
    filterValues?: Record<string, DataTableFilterValue>;
    defaultFilterValues?: Record<string, DataTableFilterValue>;
    onFiltersChange?: (values: Record<string, DataTableFilterValue>) => void;
    showFilterPills?: boolean;
    showSortPills?: boolean;

    /** Sorting */
    sorts?: DataTableSortRule[];
    defaultSort?: DataTableSortRule | DataTableSortRule[];
    onSortChange?: (sorts: DataTableSortRule[]) => void;
    multiSort?: boolean;

    /** Column Visibility & Collapsible Rows */
    columnSelect?: boolean;
    visibleColumns?: string[];
    defaultVisibleColumns?: string[];
    onVisibleColumnsChange?: (visible: string[]) => void;
    columnSelectHiddenOn?: 'mobile' | 'tablet' | null;
    collapsibleColumns?: boolean;

    /** Footer / Sticky Layout */
    secondaryHeader?: boolean;
    footer?: boolean;
    useHeaderAsFooter?: boolean;
    stickyHeader?: boolean;
    stickyFooter?: boolean;
    maxHeight?: number | string;

    /** Bulk Actions & Selection */
    bulkActions?: Array<DataTableBulkAction<T>>;
    bulkActionsAsDropdown?: boolean;
    hideBulkActionsWhenEmpty?: boolean;
    renderBulkActions?: (helpers: DataTableBulkActionHelpers<T>) => React.ReactNode;
    selectedKeys?: string[];
    defaultSelectedKeys?: string[];
    onSelectionChange?: (keys: string[]) => void;
    selectAllOnInit?: boolean;
    selectAllAcrossPages?: boolean;
    onSelectAllAcrossPagesChange?: (selectedAll: boolean) => void;
    isRowSelectable?: (row: T) => boolean;
    dragSelect?: boolean;

    /** Row Drag & Drop Reordering */
    reorderable?: boolean;
    onReorder?: (orderedRows: T[]) => void | Promise<void>;

    /** Column Width Resizing */
    resizableColumns?: boolean;
    minColumnWidth?: number;
    columnWidths?: Record<string, number>;
    defaultColumnWidths?: Record<string, number>;
    onColumnWidthsChange?: (widths: Record<string, number>) => void;

    /** Column Reordering */
    reorderableColumns?: boolean;
    columnOrder?: string[];
    defaultColumnOrder?: string[];
    onColumnOrderChange?: (order: string[]) => void;

    /** Table Density / Row Size */
    density?: DataTableDensity;
    defaultDensity?: DataTableDensity;
    onDensityChange?: (density: DataTableDensity) => void;
    showDensityToggle?: boolean;

    /** Optional localStorage key for persisting column widths, order, and density */
    storageKey?: string;

    /** Right-Click Row Context Menu */
    contextMenu?: (row: T, helpers: { close: () => void }) => React.ReactNode;
    contextMenuItems?: (row: T) => Array<DataTableContextMenuEntry<T>>;
    contextMenuWidth?: string;
    closeContextMenuOnClick?: boolean;

    /** Clickable Row Navigation */
    onRowClick?: (row: T, rowIndex: number) => void;
    rowHref?: (row: T) => string | null | undefined;
    rowTarget?: '_self' | '_blank' | '_parent' | '_top';

    /** Pagination */
    pagination?: boolean;
    paginationMethod?: DataTablePaginationMethod;
    page?: number;
    defaultPage?: number;
    onPageChange?: (page: number) => void;
    perPage?: number;
    defaultPerPage?: number;
    onPerPageChange?: (perPage: number) => void;
    perPageOptions?: number[];
    showPerPage?: boolean;
    showPaginationDetails?: boolean;

    /** State change aggregate callback (helpful for Inertia / URL sync) */
    onStateChange?: (state: DataTableState) => void;

    /** Keyboard shortcuts ('/' or Ctrl+F search focus, Alt+Arrow pagination, Escape unselect) */
    keyboardShortcuts?: boolean;

    /** Subtle compositor fade-up on initial mount and page change (default true) */
    animation?: boolean;

    /** Empty state & Slots */
    emptyTitle?: string;
    emptyDescription?: string;
    emptyIcon?: EmptyIconPreset | React.ReactNode;
    emptyActions?: React.ReactNode;
    emptyState?: React.ReactNode;
    slots?: DataTableConfigurableSlots;
    labels?: DataTableLabels;

    /** Class customization matching set*Attributes */
    className?: string;
    wrapperClassName?: string;
    tableClassName?: string;
    theadClassName?: string;
    tbodyClassName?: string;
    trClassName?: string | ((row: T, rowIndex: number) => string);
    thClassName?: string | ((column: DataTableColumn<T>) => string);
    tdClassName?: string | ((column: DataTableColumn<T>, row: T) => string);
}
