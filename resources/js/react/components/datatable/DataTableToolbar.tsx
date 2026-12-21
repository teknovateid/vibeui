import * as React from 'react';
import { cn } from '../../lib/cn';
import { useVibeShortcut } from '../../hooks/useVibeShortcut';
import { Button } from '../Button';
import { Checkbox } from '../Checkbox';
import { DateTime } from '../DateTime';
import { Dropdown, DropdownItem, DropdownMenu, DropdownTrigger } from '../Dropdown';
import { Select } from '../Select';
import { formatFilterPillValue, isFilterValueActive } from './query-engine';
import type {
    DataTableColumn,
    DataTableDensity,
    DataTableFilter,
    DataTableFilterLayout,
    DataTableFilterValue,
    DataTableLabels,
    DataTableSortRule,
} from './types';

export interface DataTableToolbarProps<T> {
    tableId: string;
    searchable: boolean;
    searchInputValue: string;
    onSearchInputChange: (val: string) => void;
    searchPlaceholder: string;
    clearSearchLabel: string;
    keyboardShortcuts: boolean;
    isScopeActive?: () => boolean;

    filters: Array<DataTableFilter<T>>;
    filterLayout: DataTableFilterLayout;
    defaultFiltersOpen?: boolean;
    filterValues: Record<string, DataTableFilterValue>;
    onFilterChange: (key: string, val: DataTableFilterValue) => void;
    onResetFilter: (key: string) => void;
    onResetAllFilters: () => void;
    showFilterPills: boolean;

    sorts: DataTableSortRule[];
    columns: Array<DataTableColumn<T>>;
    onClearSort: (key?: string) => void;
    showSortPills: boolean;

    columnSelect: boolean;
    visibleColumnKeys: string[];
    onToggleColumn: (key: string) => void;
    onSelectAllColumns: () => void;
    onDeselectAllColumns: () => void;
    columnSelectHiddenOn?: 'mobile' | 'tablet' | null;

    showPerPage: boolean;
    perPage: number;
    perPageOptions: number[];
    onPerPageChange: (next: number) => void;

    reorderable: boolean;
    reordering: boolean;
    onStartReorder: () => void;
    onFinishReorder: () => void;
    onCancelReorder: () => void;

    reorderableColumns?: boolean;
    onMoveColumn?: (key: string, direction: -1 | 1) => void;
    onResetColumnLayout?: () => void;
    hasCustomColumnLayout?: boolean;

    showDensityToggle?: boolean;
    density?: DataTableDensity;
    onDensityChange?: (density: DataTableDensity) => void;

    toolbarLeftStart?: React.ReactNode;
    toolbarLeftEnd?: React.ReactNode;
    toolbarRightStart?: React.ReactNode;
    toolbarRightEnd?: React.ReactNode;
    labels: Required<DataTableLabels>;
}

function renderFilterControl<T>(
    tableId: string,
    filter: DataTableFilter<T>,
    value: DataTableFilterValue,
    onChange: (next: DataTableFilterValue) => void,
    allLabel: string,
) {
    const inputId = `${tableId}-filter-${filter.key}`;

    switch (filter.type) {
        case 'select': {
            const opts = filter.options.map((o) => ({ value: o.value, label: o.label, description: o.description }));
            return (
                <Select
                    id={inputId}
                    label={filter.label}
                    size="sm"
                    options={opts}
                    value={typeof value === 'string' ? value : ''}
                    placeholder={filter.placeholder ?? 'Select...'}
                    searchable={filter.searchable}
                    clearable={filter.clearable}
                    onValueChange={(next) => onChange(typeof next === 'string' ? next : (next[0] ?? ''))}
                />
            );
        }
        case 'multi-select': {
            const opts = filter.options.map((o) => ({ value: o.value, label: o.label, description: o.description }));
            return (
                <Select
                    id={inputId}
                    label={filter.label}
                    size="sm"
                    multiple
                    options={opts}
                    value={Array.isArray(value) ? value : []}
                    placeholder={filter.placeholder ?? 'Select...'}
                    searchable={filter.searchable}
                    clearable
                    onValueChange={(next) => onChange(Array.isArray(next) ? next : (next ? [next] : []))}
                />
            );
        }
        case 'boolean': {
            const opts = [
                { value: '', label: filter.allLabel ?? allLabel },
                { value: 'true', label: filter.trueLabel ?? 'Yes' },
                { value: 'false', label: filter.falseLabel ?? 'No' },
            ];
            return (
                <Select
                    id={inputId}
                    label={filter.label}
                    size="sm"
                    options={opts}
                    value={typeof value === 'string' ? value : ''}
                    onValueChange={(next) => onChange((typeof next === 'string' ? next : '') as '' | 'true' | 'false')}
                />
            );
        }
        case 'date': {
            return (
                <DateTime
                    id={inputId}
                    label={filter.label}
                    size="sm"
                    type="single"
                    value={typeof value === 'string' ? value : ''}
                    minDate={filter.minDate}
                    maxDate={filter.maxDate}
                    placeholder={filter.placeholder ?? 'YYYY-MM-DD'}
                    clearable
                    onValueChange={(next) => onChange(typeof next === 'string' ? next : (next[0] ?? ''))}
                />
            );
        }
        case 'datetime': {
            return (
                <DateTime
                    id={inputId}
                    label={filter.label}
                    size="sm"
                    type="datetime"
                    value={typeof value === 'string' ? value : ''}
                    minDate={filter.minDate}
                    maxDate={filter.maxDate}
                    placeholder={filter.placeholder ?? 'YYYY-MM-DD HH:mm'}
                    clearable
                    onValueChange={(next) => onChange(typeof next === 'string' ? next : (next[0] ?? ''))}
                />
            );
        }
        case 'number': {
            return (
                <div className="space-y-1.5">
                    <label htmlFor={inputId} className="block text-xs font-medium text-foreground">
                        {filter.label}
                    </label>
                    <input
                        id={inputId}
                        type="number"
                        value={typeof value === 'string' ? value : ''}
                        min={filter.min}
                        max={filter.max}
                        step={filter.step}
                        placeholder={filter.placeholder ?? '0'}
                        onChange={(e) => onChange(e.currentTarget.value)}
                        className="vibe-datatable-control h-9 w-full rounded-lg border border-input bg-background px-3 text-xs text-foreground shadow-2xs placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring/20 focus:border-ring"
                    />
                </div>
            );
        }
        case 'date-range': {
            return (
                <DateTime
                    id={inputId}
                    label={filter.label}
                    size="sm"
                    type="range"
                    value={Array.isArray(value) ? value.filter(Boolean) : []}
                    minDate={filter.minDate}
                    maxDate={filter.maxDate}
                    clearable
                    onValueChange={(next) => {
                        const arr = Array.isArray(next) ? next : [next];
                        onChange([arr[0] ?? '', arr[1] ?? '']);
                    }}
                />
            );
        }
        case 'number-range': {
            const pair = Array.isArray(value) ? value : ['', ''];
            return (
                <div className="space-y-1.5">
                    <label htmlFor={`${inputId}-min`} className="block text-xs font-medium text-foreground">
                        {filter.label}
                    </label>
                    <div className="grid grid-cols-2 gap-2">
                        <input
                            id={`${inputId}-min`}
                            type="number"
                            value={pair[0] ?? ''}
                            placeholder={filter.minPlaceholder ?? 'Min'}
                            onChange={(e) => onChange([e.currentTarget.value, pair[1] ?? ''])}
                            className="vibe-datatable-control h-9 w-full rounded-lg border border-input bg-background px-2.5 text-xs text-foreground shadow-2xs focus:outline-none focus:ring-2 focus:ring-ring/20 focus:border-ring"
                        />
                        <input
                            id={`${inputId}-max`}
                            type="number"
                            value={pair[1] ?? ''}
                            placeholder={filter.maxPlaceholder ?? 'Max'}
                            onChange={(e) => onChange([pair[0] ?? '', e.currentTarget.value])}
                            className="vibe-datatable-control h-9 w-full rounded-lg border border-input bg-background px-2.5 text-xs text-foreground shadow-2xs focus:outline-none focus:ring-2 focus:ring-ring/20 focus:border-ring"
                        />
                    </div>
                </div>
            );
        }
        case 'text': {
            return (
                <div className="space-y-1.5">
                    <label htmlFor={inputId} className="block text-xs font-medium text-foreground">
                        {filter.label}
                    </label>
                    <input
                        id={inputId}
                        type="text"
                        value={typeof value === 'string' ? value : ''}
                        placeholder={filter.placeholder ?? 'Search...'}
                        onChange={(e) => onChange(e.currentTarget.value)}
                        className="vibe-datatable-control h-9 w-full rounded-lg border border-input bg-background px-3 text-xs text-foreground shadow-2xs placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring/20 focus:border-ring"
                    />
                </div>
            );
        }
    }
}

export function DataTableToolbar<T>({
    tableId,
    searchable,
    searchInputValue,
    onSearchInputChange,
    searchPlaceholder,
    clearSearchLabel,
    keyboardShortcuts,
    isScopeActive,
    filters,
    filterLayout,
    defaultFiltersOpen = false,
    filterValues,
    onFilterChange,
    onResetFilter,
    onResetAllFilters,
    showFilterPills,
    sorts,
    columns,
    onClearSort,
    showSortPills,
    columnSelect,
    visibleColumnKeys,
    onToggleColumn,
    onSelectAllColumns,
    onDeselectAllColumns,
    columnSelectHiddenOn = null,
    showPerPage,
    perPage,
    perPageOptions,
    onPerPageChange,
    reorderable,
    reordering,
    onStartReorder,
    onFinishReorder,
    onCancelReorder,
    reorderableColumns = false,
    onMoveColumn,
    onResetColumnLayout,
    hasCustomColumnLayout = false,
    showDensityToggle = false,
    density = 'default',
    onDensityChange,
    toolbarLeftStart,
    toolbarLeftEnd,
    toolbarRightStart,
    toolbarRightEnd,
    labels,
}: DataTableToolbarProps<T>) {
    const searchInputRef = React.useRef<HTMLInputElement | null>(null);
    const filterContainerRef = React.useRef<HTMLDivElement | null>(null);
    const [filtersOpen, setFiltersOpen] = React.useState(defaultFiltersOpen);

    useVibeShortcut([
        {
            id: `${tableId}-search`,
            keys: '/',
            altKeys: ['mod+f'],
            available: () =>
                keyboardShortcuts && searchable && !reordering && (isScopeActive ? isScopeActive() : true),
            action: () => {
                searchInputRef.current?.focus();
                searchInputRef.current?.select();
            },
        },
    ]);

    React.useEffect(() => {
        if (!filtersOpen || filterLayout !== 'popover' || typeof document === 'undefined') return;
        const hasOpenInnerWidget = () => {
            const root = filterContainerRef.current;
            if (!root) return false;
            return Boolean(
                root.querySelector(
                    '[role="combobox"][aria-expanded="true"], .vibe-select-dropdown, .vibe-date-time-popover, [role="listbox"]',
                ),
            );
        };
        const onPointerDown = (event: MouseEvent) => {
            const target = event.target as HTMLElement | null;
            if (filterContainerRef.current && target) {
                if (filterContainerRef.current.contains(target)) return;
                // Keep popover open if clicking inside a portaled/top-layer select/date popover belonging to a child control
                if (target.closest('.vibe-select-dropdown, .vibe-date-time-popover, [role="listbox"]')) return;
                setFiltersOpen(false);
            }
        };
        const onEscape = (event: KeyboardEvent) => {
            if (event.key === 'Escape') {
                if (event.defaultPrevented || hasOpenInnerWidget()) return;
                event.preventDefault();
                setFiltersOpen(false);
            }
        };
        document.addEventListener('mousedown', onPointerDown);
        document.addEventListener('keydown', onEscape);
        return () => {
            document.removeEventListener('mousedown', onPointerDown);
            document.removeEventListener('keydown', onEscape);
        };
    }, [filterLayout, filtersOpen]);

    const activeFilters = filters.filter((f) => isFilterValueActive(f, filterValues[f.key]));
    const activeFilterCount = activeFilters.length;
    const selectableColumns = columns.filter((col) => !col.excludeFromColumnSelect);
    const allColumnsSelected = selectableColumns.length > 0 && selectableColumns.every((c) => visibleColumnKeys.includes(c.key));
    const hasFilterControls = filters.length > 0;
    const columnSelectResponsiveClass =
        columnSelectHiddenOn === 'mobile'
            ? 'hidden sm:block'
            : columnSelectHiddenOn === 'tablet'
              ? 'hidden md:block'
              : '';

    const hasAnyControl =
        reorderable ||
        searchable ||
        hasFilterControls ||
        columnSelect ||
        showPerPage ||
        Boolean(toolbarLeftStart) ||
        Boolean(toolbarLeftEnd) ||
        Boolean(toolbarRightStart) ||
        Boolean(toolbarRightEnd);

    if (!hasAnyControl && !(showFilterPills && activeFilterCount > 0) && !(showSortPills && sorts.length > 0)) {
        return null;
    }

    return (
        <div className="flex flex-col gap-3 mb-4">
            {/* Active Sort & Filter Pills Row */}
            {(showSortPills && sorts.length > 0) || (showFilterPills && activeFilterCount > 0) ? (
                <div className="flex flex-wrap items-center gap-2 text-xs">
                    {showSortPills
                        ? sorts.map((rule) => {
                              const colTitle = columns.find((c) => (c.sortKey ?? c.key) === rule.key || c.key === rule.key)?.title ?? rule.key;
                              return (
                                  <span
                                      key={`sort-${rule.key}`}
                                      className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-muted text-foreground border border-border shadow-2xs"
                                  >
                                      <span className="font-semibold text-muted-foreground">{colTitle}:</span>
                                      <span className="uppercase">{rule.direction}</span>
                                      <button
                                          type="button"
                                          onClick={() => onClearSort(rule.key)}
                                          aria-label={`Remove sort ${String(colTitle)}`}
                                          className="ml-0.5 rounded-full p-0.5 text-muted-foreground hover:text-foreground hover:bg-background/60 transition-colors cursor-pointer"
                                      >
                                          <svg className="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                              <path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" />
                                          </svg>
                                      </button>
                                  </span>
                              );
                          })
                        : null}

                    {showFilterPills
                        ? activeFilters.map((filter) => (
                              <span
                                  key={`pill-${filter.key}`}
                                  className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-muted text-foreground border border-border shadow-2xs"
                              >
                                  <span className="font-semibold text-muted-foreground">{filter.label}:</span>
                                  <span>{formatFilterPillValue(filter, filterValues[filter.key])}</span>
                                  <button
                                      type="button"
                                      onClick={() => onResetFilter(filter.key)}
                                      aria-label={`${labels.resetFilter} ${filter.label}`}
                                      className="ml-0.5 rounded-full p-0.5 text-muted-foreground hover:text-foreground hover:bg-background/60 transition-colors cursor-pointer"
                                  >
                                      <svg className="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                          <path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" />
                                      </svg>
                                  </button>
                              </span>
                          ))
                        : null}

                    {showFilterPills && activeFilterCount > 1 ? (
                        <button
                            type="button"
                            onClick={onResetAllFilters}
                            className="text-xs font-medium text-destructive hover:underline cursor-pointer px-1.5"
                        >
                            {labels.resetAllFilters}
                        </button>
                    ) : null}
                </div>
            ) : null}

            {/* Primary Controls Row */}
            {hasAnyControl ? (
                <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between w-full">
                    {/* Left Toolbar Items */}
                    <div className="flex flex-wrap items-center gap-2 w-full sm:w-auto sm:flex-1">
                        {!reordering && toolbarLeftStart ? (
                            <div className="inline-flex items-center shrink-0">{toolbarLeftStart}</div>
                        ) : null}

                        {reorderable ? (
                            <div className="inline-flex items-center gap-1.5 shrink-0">
                                {!reordering ? (
                                    <Button variant="secondary" onClick={onStartReorder}>
                                        <svg className="size-3.5 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                            <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                                        </svg>
                                        <span>{labels.reorder}</span>
                                    </Button>
                                ) : (
                                    <>
                                        <Button variant="primary" onClick={onFinishReorder}>
                                            <span>{labels.saveOrder}</span>
                                        </Button>
                                        <Button variant="secondary" onClick={onCancelReorder}>
                                            <span>{labels.cancelReorder}</span>
                                        </Button>
                                    </>
                                )}
                            </div>
                        ) : null}

                        {searchable && !reordering ? (
                            <div className="relative flex-1 min-w-44 sm:max-w-xs">
                                <div className="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted-foreground">
                                    <svg className="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <circle cx="11.5" cy="11.5" r="9.5" />
                                        <path d="M18.5 18.5L22 22" />
                                    </svg>
                                </div>
                                <input
                                    ref={searchInputRef}
                                    type="text"
                                    value={searchInputValue}
                                    onChange={(e) => onSearchInputChange(e.currentTarget.value)}
                                    placeholder={searchPlaceholder}
                                    aria-label={searchPlaceholder}
                                    className={cn(
                                        'search-data h-9 w-full rounded-lg border border-border bg-background py-1.5 pl-9 text-sm text-foreground shadow-2xs placeholder:text-muted-foreground transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring',
                                        searchInputValue ? 'pr-9' : 'pr-3',
                                    )}
                                />
                                {searchInputValue ? (
                                    <button
                                        type="button"
                                        onClick={() => onSearchInputChange('')}
                                        title={clearSearchLabel}
                                        aria-label={clearSearchLabel}
                                        className="absolute inset-y-0 right-0 flex items-center pr-3 text-muted-foreground hover:text-foreground transition-colors cursor-pointer"
                                    >
                                        <svg className="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                            <path d="M18 6L6 18M6 6l12 12" />
                                        </svg>
                                    </button>
                                ) : null}
                            </div>
                        ) : null}

                        {hasFilterControls && !reordering ? (
                            <div ref={filterContainerRef} className="relative inline-block text-left shrink-0">
                                <button
                                    type="button"
                                    onClick={() => setFiltersOpen((prev) => !prev)}
                                    aria-haspopup="true"
                                    aria-expanded={filtersOpen}
                                    className="vibe-datatable-control inline-flex items-center justify-center gap-2 h-9 px-3 text-sm font-medium rounded-lg border border-border bg-background text-foreground shadow-2xs hover:bg-muted transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring select-none"
                                >
                                    <svg className="size-3.5 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <path d="M4 4h16c.8 0 1.2 1 .6 1.6l-5.6 6.5v6.4l-4 2v-8.4L3.4 5.6C2.8 5 3.2 4 4 4z" />
                                    </svg>
                                    <span>{labels.filters}</span>
                                    {activeFilterCount > 0 ? (
                                        <span className="inline-flex items-center justify-center min-w-5 h-5 px-1.5 text-[11px] font-semibold rounded-full bg-primary text-primary-foreground tabular-nums">
                                            {activeFilterCount}
                                        </span>
                                    ) : null}
                                </button>

                                {filterLayout === 'popover' && filtersOpen ? (
                                    <div
                                        role="dialog"
                                        aria-label={labels.filters}
                                        className="vibe-datatable-filter-popover absolute left-0 z-50 mt-2 w-72 max-w-[calc(100vw-2rem)] border border-border bg-popover p-4 text-popover-foreground shadow-lg origin-top-left space-y-4 animate-vibe-fade-up"
                                    >
                                        <div className="flex items-center justify-between border-b border-border/50 pb-2.5">
                                            <span className="text-[11px] font-bold uppercase tracking-wider text-muted-foreground">
                                                {labels.filters}
                                            </span>
                                            {activeFilterCount > 0 ? (
                                                <button
                                                    type="button"
                                                    onClick={onResetAllFilters}
                                                    className="text-xs font-medium text-destructive hover:underline cursor-pointer focus:outline-none transition-colors"
                                                >
                                                    {labels.resetFilter}
                                                </button>
                                            ) : null}
                                        </div>

                                        <div className="space-y-3">
                                            {filters.map((filter) => (
                                                <div key={filter.key}>
                                                    {renderFilterControl(
                                                        tableId,
                                                        filter,
                                                        filterValues[filter.key],
                                                        (next) => onFilterChange(filter.key, next),
                                                        labels.allRows,
                                                    )}
                                                </div>
                                            ))}
                                        </div>
                                    </div>
                                ) : null}
                            </div>
                        ) : null}

                        {!reordering && toolbarLeftEnd ? (
                            <div className="inline-flex items-center shrink-0">{toolbarLeftEnd}</div>
                        ) : null}
                    </div>

                    {/* Right Toolbar Items */}
                    {!reordering ? (
                        <div className="flex items-center gap-2 w-full sm:w-auto sm:justify-end">
                            {toolbarRightStart}

                            {columnSelect && selectableColumns.length > 0 ? (
                                <div className={cn('w-1/2 sm:w-auto flex-1 sm:flex-none shrink-0', columnSelectResponsiveClass)}>
                                    <Dropdown className="w-full sm:w-auto">
                                        <DropdownTrigger className="vibe-datatable-control inline-flex items-center justify-between sm:justify-center gap-2 h-9 px-3 w-full sm:w-auto text-xs font-medium rounded-lg border border-border bg-background text-foreground shadow-2xs hover:bg-muted transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring select-none">
                                            <span className="inline-flex items-center gap-2">
                                                <svg className="size-3.5 text-muted-foreground shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                    <rect width="18" height="18" x="3" y="3" rx="4" />
                                                    <path d="M9 3v18M15 3v18" />
                                                </svg>
                                                <span>{labels.columns}</span>
                                            </span>
                                            <svg className="size-3.5 text-muted-foreground shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                <path d="M19 9l-7 6-7-6" />
                                            </svg>
                                        </DropdownTrigger>

                                        <DropdownMenu align="end" className="w-64 max-h-72 overflow-y-auto p-1.5">
                                            <div className="border-b border-border/50 pb-1.5 mb-1.5 px-2 pt-1 flex items-center justify-between gap-2">
                                                <Checkbox
                                                    size="sm"
                                                    checked={allColumnsSelected}
                                                    label={labels.allColumns}
                                                    onCheckedChange={() => {
                                                        if (allColumnsSelected) onDeselectAllColumns();
                                                        else onSelectAllColumns();
                                                    }}
                                                />
                                                {hasCustomColumnLayout && onResetColumnLayout ? (
                                                    <button
                                                        type="button"
                                                        onClick={onResetColumnLayout}
                                                        className="text-[11px] font-medium text-muted-foreground hover:text-foreground transition-colors cursor-pointer"
                                                    >
                                                        {labels.resetColumns}
                                                    </button>
                                                ) : null}
                                            </div>
                                            <div className="space-y-1 px-2 pb-1">
                                                {selectableColumns.map((col, idx) => {
                                                    const checked = visibleColumnKeys.includes(col.key);
                                                    const canMove = Boolean(reorderableColumns && col.reorderable !== false && onMoveColumn);
                                                    return (
                                                        <div key={col.key} className="flex items-center justify-between gap-1">
                                                            <Checkbox
                                                                size="sm"
                                                                checked={checked}
                                                                label={col.title}
                                                                onCheckedChange={() => onToggleColumn(col.key)}
                                                            />
                                                            {canMove ? (
                                                                <span className="inline-flex items-center gap-0.5 shrink-0">
                                                                    <button
                                                                        type="button"
                                                                        disabled={idx === 0}
                                                                        aria-label={`${labels.moveColumnLeft}: ${typeof col.title === 'string' ? col.title : col.key}`}
                                                                        onClick={() => onMoveColumn?.(col.key, -1)}
                                                                        className="p-0.5 rounded text-muted-foreground hover:text-foreground hover:bg-muted disabled:opacity-30 cursor-pointer"
                                                                    >
                                                                        <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                                                            <path d="M18 15l-6-6-6 6" />
                                                                        </svg>
                                                                    </button>
                                                                    <button
                                                                        type="button"
                                                                        disabled={idx === selectableColumns.length - 1}
                                                                        aria-label={`${labels.moveColumnRight}: ${typeof col.title === 'string' ? col.title : col.key}`}
                                                                        onClick={() => onMoveColumn?.(col.key, 1)}
                                                                        className="p-0.5 rounded text-muted-foreground hover:text-foreground hover:bg-muted disabled:opacity-30 cursor-pointer"
                                                                    >
                                                                        <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                                                            <path d="M6 9l6 6 6-6" />
                                                                        </svg>
                                                                    </button>
                                                                </span>
                                                            ) : null}
                                                        </div>
                                                    );
                                                })}
                                            </div>
                                        </DropdownMenu>
                                    </Dropdown>
                                </div>
                            ) : null}

                            {showDensityToggle && onDensityChange ? (
                                <div className="shrink-0">
                                    <Dropdown className="w-auto">
                                        <DropdownTrigger
                                            aria-label={labels.density}
                                            title={`${labels.density}: ${
                                                density === 'compact'
                                                    ? labels.densityCompact
                                                    : density === 'relaxed'
                                                      ? labels.densityRelaxed
                                                      : labels.densityDefault
                                            }`}
                                            className="vibe-datatable-control inline-flex items-center justify-center size-9 rounded-lg border border-border bg-background text-muted-foreground hover:text-foreground hover:bg-muted shadow-2xs transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring select-none"
                                        >
                                            {density === 'compact' ? (
                                                <svg className="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" aria-hidden="true">
                                                    <path d="M4 7h16M4 10.3h16M4 13.7h16M4 17h16" />
                                                </svg>
                                            ) : density === 'relaxed' ? (
                                                <svg className="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" aria-hidden="true">
                                                    <path d="M4 6h16M4 18h16" />
                                                </svg>
                                            ) : (
                                                <svg className="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" aria-hidden="true">
                                                    <path d="M4 6.5h16M4 12h16M4 17.5h16" />
                                                </svg>
                                            )}
                                        </DropdownTrigger>
                                        <DropdownMenu align="end" variant="compact" className="min-w-36 p-1">
                                            <div className="px-2.5 py-1 text-[11px] font-medium text-muted-foreground">
                                                {labels.density}
                                            </div>
                                            {(
                                                [
                                                    ['compact', labels.densityCompact],
                                                    ['default', labels.densityDefault],
                                                    ['relaxed', labels.densityRelaxed],
                                                ] as Array<[DataTableDensity, string]>
                                            ).map(([key, text]) => (
                                                <DropdownItem
                                                    key={key}
                                                    onClick={() => onDensityChange?.(key)}
                                                    className={cn(
                                                        'flex items-center justify-between gap-2 text-xs',
                                                        density === key && 'bg-muted font-medium text-foreground',
                                                    )}
                                                >
                                                    <span>{text}</span>
                                                    {density === key ? (
                                                        <svg className="size-3.5 text-primary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                            <path d="M20 6 9 17l-5-5" />
                                                        </svg>
                                                    ) : null}
                                                </DropdownItem>
                                            ))}
                                        </DropdownMenu>
                                    </Dropdown>
                                </div>
                            ) : null}

                            {showPerPage && perPageOptions.length > 0 ? (
                                <div className="w-1/2 sm:w-auto flex-1 sm:flex-none shrink-0">
                                    <Dropdown className="w-full sm:w-auto">
                                        <DropdownTrigger className="vibe-datatable-control inline-flex items-center justify-between gap-2 h-9 px-3 w-full sm:w-auto min-w-18 text-xs font-medium rounded-lg border border-border bg-background text-foreground shadow-2xs hover:bg-muted transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring select-none">
                                            <span className="tabular-nums">{perPage <= 0 ? labels.allRows : perPage}</span>
                                            <svg className="size-3.5 text-muted-foreground shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                <path d="M19 9l-7 6-7-6" />
                                            </svg>
                                        </DropdownTrigger>

                                        <DropdownMenu align="end" variant="compact" className="min-w-20">
                                            {perPageOptions.map((item) => {
                                                const isCurrent = perPage === item;
                                                return (
                                                    <DropdownItem
                                                        key={item}
                                                        onClick={() => onPerPageChange(item)}
                                                        className={cn(
                                                            'justify-center text-xs tabular-nums',
                                                            isCurrent && 'bg-muted font-semibold',
                                                        )}
                                                    >
                                                        {item <= 0 ? labels.allRows : item}
                                                    </DropdownItem>
                                                );
                                            })}
                                        </DropdownMenu>
                                    </Dropdown>
                                </div>
                            ) : null}

                            {toolbarRightEnd}
                        </div>
                    ) : null}
                </div>
            ) : null}

            {/* Slide-Down Filters Tray */}
            {hasFilterControls && filterLayout === 'slide-down' && !reordering ? (
                <div
                    className={cn(
                        'grid transition-[grid-template-rows,opacity] duration-200 ease-out',
                        filtersOpen ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0 pointer-events-none',
                    )}
                    aria-hidden={!filtersOpen}
                >
                    <div className="overflow-hidden">
                        <div className="vibe-datatable-filter-popover border border-border bg-card/80 p-4 space-y-3 shadow-2xs">
                            <div className="flex items-center justify-between border-b border-border/50 pb-2">
                                <span className="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                                    {labels.filters}
                                </span>
                                {activeFilterCount > 0 ? (
                                    <button
                                        type="button"
                                        onClick={onResetAllFilters}
                                        className="text-xs font-medium text-destructive hover:underline cursor-pointer"
                                    >
                                        {labels.resetFilter}
                                    </button>
                                ) : null}
                            </div>
                            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
                                {filters.map((filter) => (
                                    <div key={filter.key}>
                                        {renderFilterControl(
                                            tableId,
                                            filter,
                                            filterValues[filter.key],
                                            (next) => onFilterChange(filter.key, next),
                                            labels.allRows,
                                        )}
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                </div>
            ) : null}
        </div>
    );
}
