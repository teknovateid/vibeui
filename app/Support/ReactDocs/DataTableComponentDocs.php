<?php

namespace App\Support\ReactDocs;

class DataTableComponentDocs
{
    /**
     * Complete specification for the React <DataTable /> documentation page (/docs/react/datatable).
     *
     * @return array<string, mixed>
     */
    public static function spec(): array
    {
        return [
            'route' => 'docs.react.datatable.index',
            'groupKey' => 'data_nav',
            'secondaryBadge' => '<DataTable>',
            'installSlug' => 'datatable',
            'heroPreview' => [
                'demo' => 'datatable-overview',
                'center' => false,
                'code' => <<<'TSX'
import { DataTable, type DataTableColumn } from '@teknovate/vibeui';

const columns: Array<DataTableColumn<User>> = [
  { key: 'id', title: 'ID', sortable: true, sortType: 'number' },
  { key: 'name', title: 'Name', sortable: true, searchable: true },
  { key: 'email', title: 'Email', sortable: true, searchable: true },
  { key: 'created_at', title: 'Created At', sortable: true, sortType: 'date' },
];

export function UsersDataTable({ users }: { users: User[] }) {
  return <DataTable rows={users} columns={columns} striped defaultPerPage={5} perPageOptions={[5, 10, 25]} />;
}
TSX,
            ],
            'usage' => [
                'descKey' => 'components.datatable.usage.desc',
                'code' => <<<'TSX'
import { DataTable, type DataTableColumn } from '@teknovate/vibeui';

const columns: Array<DataTableColumn<User>> = [
  { key: 'id', title: 'ID', sortable: true },
  { key: 'name', title: 'Name', sortable: true, searchable: true },
  { key: 'email', title: 'Email', sortable: true, searchable: true },
];

export function Example({ users }: { users: User[] }) {
  return <DataTable rows={users} columns={columns} />;
}
TSX,
            ],
            'sections' => [
                [
                    'id' => 'variants',
                    'titleKey' => 'components.datatable.sections.variants.title',
                    'descKey' => 'components.datatable.sections.variants.desc',
                    'center' => false,
                    'previews' => [
                        [
                            'title' => 'bordered',
                            'demo' => 'datatable-bordered',
                            'code' => '<DataTable rows={users} columns={columns} bordered />',
                        ],
                        [
                            'title' => 'variant="zebra" / striped',
                            'demo' => 'datatable-striped',
                            'code' => '<DataTable rows={users} columns={columns} variant="zebra" />',
                        ],
                        [
                            'title' => 'bordered + striped',
                            'demo' => 'datatable-striped-bordered',
                            'code' => '<DataTable rows={users} columns={columns} bordered striped />',
                        ],
                    ],
                ],
                [
                    'id' => 'columns-actions',
                    'titleKey' => 'components.datatable.sections.columns_actions.title',
                    'descKey' => 'components.datatable.sections.columns_actions.desc',
                    'center' => false,
                    'demo' => 'datatable-actions',
                    'code' => <<<'TSX'
const columns: Array<DataTableColumn<User>> = [
  { key: 'name', title: 'Name', sortable: true, searchable: true },
  {
    key: 'status',
    title: 'Status',
    render: (row) => <Badge variant={row.status === 'active' ? 'success' : 'secondary'} dot className="rounded-full">{row.status}</Badge>,
  },
  {
    key: 'actions',
    title: 'Actions',
    excludeFromColumnSelect: true,
    clickable: false,
    render: (row) => (
      <ButtonGroup variant="ghost">
        <Button size="icon-xs" variant="ghost" aria-label={`Edit ${row.name}`} onClick={() => editRow(row)}>Edit</Button>
        <Button size="icon-xs" variant="ghost" aria-label={`Delete ${row.name}`} onClick={() => deleteRow(row)}>Delete</Button>
      </ButtonGroup>
    ),
  },
];
TSX,
                ],
                [
                    'id' => 'editable-columns',
                    'titleKey' => 'components.datatable.sections.editable_columns.title',
                    'descKey' => 'components.datatable.sections.editable_columns.desc',
                    'center' => false,
                    'demo' => 'datatable-editable',
                    'code' => <<<'TSX'
const columns: Array<DataTableColumn<User>> = [
  {
    key: 'name',
    title: 'Name',
    sortable: true,
    searchable: true,
    editable: {
      type: 'text',
      block: true,
      onSave: async (row, field, next) => await api.patchCell(row.id, field, next),
    },
  },
  {
    key: 'role',
    title: 'Role',
    editable: {
      type: 'select',
      searchable: true,
      options: [{ value: 'admin', label: 'Admin' }, { value: 'editor', label: 'Editor' }],
      formatDisplay: (val) => <Badge className="rounded-full uppercase">{val}</Badge>,
      onSave: async (row, field, next) => await api.patchCell(row.id, field, next),
    },
  },
];
TSX,
                ],
                [
                    'id' => 'collapsible-columns',
                    'titleKey' => 'components.datatable.sections.collapsible_columns.title',
                    'descKey' => 'components.datatable.sections.collapsible_columns.desc',
                    'center' => false,
                    'demo' => 'datatable-collapse-always',
                    'code' => <<<'TSX'
const columns: Array<DataTableColumn<User>> = [
  { key: 'name', title: 'Name', sortable: true },
  { key: 'email', title: 'Email', sortable: true },
  { key: 'username', title: 'Username', collapse: 'always', render: (r) => `@${r.username}` },
  { key: 'phone', title: 'Phone', collapse: 'always' },
  { key: 'created_at', title: 'Joined At', collapse: 'always' },
];

<DataTable rows={users} columns={columns} />;
TSX,
                ],
                [
                    'id' => 'context-menu',
                    'titleKey' => 'components.datatable.sections.context_menu.title',
                    'descKey' => 'components.datatable.sections.context_menu.desc',
                    'center' => false,
                    'demo' => 'datatable-context-menu',
                    'code' => <<<'TSX'
<DataTable
  rows={users}
  columns={columns}
  contextMenuWidth="56"
  contextMenuItems={(row) => [
    { type: 'label', label: row.name },
    { type: 'separator' },
    { type: 'item', label: 'Edit User', onSelect: (r) => openEditor(r) },
    { type: 'item', label: 'Open Profile', href: `/users/${row.id}` },
    { type: 'separator' },
    { type: 'item', label: 'Delete User', destructive: true, confirm: 'Delete user?', onSelect: (r) => removeUser(r.id) },
  ]}
/>
TSX,
                ],
                [
                    'id' => 'bulk-actions',
                    'titleKey' => 'components.datatable.sections.bulk_actions.title',
                    'descKey' => 'components.datatable.sections.bulk_actions.desc',
                    'center' => false,
                    'previews' => [
                        [
                            'titleKey' => 'components.datatable.sections.bulk_actions.default_title',
                            'demo' => 'datatable-bulk-actions',
                            'code' => <<<'TSX'
<DataTable
  rows={users}
  columns={columns}
  bulkActions={[
    { key: 'export', label: 'Export CSV', onClick: (ids, { clearSelected }) => exportRows(ids, clearSelected) },
    { key: 'delete', label: 'Delete Selected', variant: 'destructive', confirm: 'Delete selected rows?', onClick: (ids) => deleteRows(ids) },
  ]}
/>
TSX,
                        ],
                        [
                            'titleKey' => 'components.datatable.sections.bulk_actions.dropdown_title',
                            'demo' => 'datatable-bulk-dropdown',
                            'code' => '<DataTable rows={users} columns={columns} bulkActions={bulkActions} bulkActionsAsDropdown />',
                        ],
                        [
                            'titleKey' => 'components.datatable.sections.bulk_actions.custom_title',
                            'demo' => 'datatable-bulk-custom',
                            'code' => <<<'TSX'
<DataTable
  rows={users}
  columns={columns}
  bulkActions={bulkActions}
  renderBulkActions={({ selectedKeys, clearSelected }) => (
    <Button size="xs" variant="secondary" className="rounded-full" onClick={() => archiveRows(selectedKeys, clearSelected)}>
      Archive ({selectedKeys.length})
    </Button>
  )}
/>
TSX,
                        ],
                    ],
                ],
                [
                    'id' => 'column-search',
                    'titleKey' => 'components.datatable.sections.column_search.title',
                    'descKey' => 'components.datatable.sections.column_search.desc',
                    'center' => false,
                    'demo' => 'datatable-column-search',
                    'code' => <<<'TSX'
const columns: Array<DataTableColumn<User>> = [
  { key: 'id', title: 'ID', sortable: true, columnSearch: { placeholder: 'ID...', className: 'w-20' } },
  { key: 'name', title: 'Name', sortable: true, columnSearch: { placeholder: 'Search name...' } },
  { key: 'email', title: 'Email', sortable: true, columnSearch: { placeholder: 'Search email...' } },
];

<DataTable rows={users} columns={columns} secondaryHeader />;
TSX,
                ],
                [
                    'id' => 'footer-column-search',
                    'titleKey' => 'components.datatable.sections.footer_column_search.title',
                    'descKey' => 'components.datatable.sections.footer_column_search.desc',
                    'center' => false,
                    'demo' => 'datatable-footer-column-search',
                    'code' => <<<'TSX'
const columns: Array<DataTableColumn<User>> = [
  { key: 'id', title: 'ID', columnSearch: { placeholder: 'ID...', className: 'w-20', location: 'footer' } },
  { key: 'name', title: 'Name', columnSearch: { placeholder: 'Search name...', location: 'footer' } },
  { key: 'email', title: 'Email', columnSearch: { placeholder: 'Search email...', location: 'footer' } },
];

<DataTable rows={users} columns={columns} footer />;
TSX,
                ],
                [
                    'id' => 'filters',
                    'titleKey' => 'components.datatable.sections.filters.title',
                    'descKey' => 'components.datatable.sections.filters.desc',
                    'center' => false,
                    'previews' => [
                        [
                            'titleKey' => 'components.datatable.sections.filters.popover_title',
                            'demo' => 'datatable-filters',
                            'code' => <<<'TSX'
const filters: Array<DataTableFilter<User>> = [
  { type: 'select', key: 'domain', label: 'Email Domain', options: [{ value: '', label: 'All' }, { value: 'example.com', label: '@example.com' }], filterFn: (r, v) => !v || r.email.endsWith(String(v)) },
  { type: 'multi-select', key: 'role', label: 'Roles', options: [{ value: 'admin', label: 'Admin' }, { value: 'editor', label: 'Editor' }] },
  { type: 'boolean', key: 'verified_at', label: 'Verified' },
  { type: 'number-range', key: 'score', label: 'Score Range' },
];

<DataTable rows={users} columns={columns} filters={filters} showSortPills />;
TSX,
                        ],
                        [
                            'titleKey' => 'components.datatable.sections.filters.slidedown_title',
                            'demo' => 'datatable-filters-slidedown',
                            'code' => '<DataTable rows={users} columns={columns} filters={filters} filterLayout="slide-down" />',
                        ],
                    ],
                ],
                [
                    'id' => 'footer-calculations',
                    'titleKey' => 'components.datatable.sections.footer_calc.title',
                    'descKey' => 'components.datatable.sections.footer_calc.desc',
                    'center' => false,
                    'demo' => 'datatable-footer',
                    'code' => <<<'TSX'
const columns: Array<DataTableColumn<User>> = [
  { key: 'id', title: 'ID', footer: (visibleRows) => `Rows: ${visibleRows.length}` },
  { key: 'name', title: 'Name', footer: (_visible, filtered) => `Filtered: ${filtered.length}` },
  { key: 'score', title: 'Score', align: 'right', footer: (visible) => `Avg: ${(visible.reduce((s, r) => s + r.score, 0) / Math.max(1, visible.length)).toFixed(1)}` },
];

<DataTable rows={users} columns={columns} footer />;
TSX,
                ],
                [
                    'id' => 'header-as-footer',
                    'titleKey' => 'components.datatable.sections.header_as_footer.title',
                    'descKey' => 'components.datatable.sections.header_as_footer.desc',
                    'center' => false,
                    'demo' => 'datatable-header-as-footer',
                    'code' => '<DataTable rows={users} columns={columns} footer useHeaderAsFooter />',
                ],
                [
                    'id' => 'row-reordering',
                    'titleKey' => 'components.datatable.sections.reorder.title',
                    'descKey' => 'components.datatable.sections.reorder.desc',
                    'center' => false,
                    'demo' => 'datatable-reorder',
                    'code' => '<DataTable rows={rows} columns={columns} reorderable onReorder={(nextRows) => setRows(nextRows)} pagination={false} />',
                ],
                [
                    'id' => 'performance-lazy',
                    'titleKey' => 'components.datatable.sections.performance.title',
                    'descKey' => 'components.datatable.sections.performance.desc',
                    'center' => false,
                    'demo' => 'datatable-performance-lazy',
                    'code' => '<DataTable rows={largeDataset} columns={columns} lazy footer defaultPerPage={25} perPageOptions={[25, 50, 100, 250, -1]} />',
                ],
                [
                    'id' => 'server-inertia',
                    'titleKey' => 'components.datatable.sections.server_inertia.title',
                    'descKey' => 'components.datatable.sections.server_inertia.desc',
                    'center' => false,
                    'demo' => 'datatable-server-inertia',
                    'code' => <<<'TSX'
import { router } from '@inertiajs/react';
import { DataTable, useDataTableState } from '@teknovate/vibeui';

export function ServerUsersTable({ paginator }: { paginator: { data: User[]; total: number; current_page: number; per_page: number } }) {
  const dt = useDataTableState({ perPage: paginator.per_page });

  return (
    <DataTable
      mode="server"
      rows={paginator.data}
      totalItems={paginator.total}
      page={paginator.current_page}
      perPage={paginator.per_page}
      columns={columns}
      onStateChange={(next) => {
        router.get('/users', { page: next.page, per_page: next.perPage, search: next.search }, { preserveState: true, replace: true });
      }}
    />
  );
}
TSX,
                ],
                [
                    'id' => 'reorder-resize',
                    'titleKey' => 'components.datatable.sections.reorder_resize.title',
                    'descKey' => 'components.datatable.sections.reorder_resize.desc',
                    'center' => false,
                    'demo' => 'datatable-reorder-resize',
                    'code' => <<<'TSX'
<DataTable
  rows={rows}
  columns={[
    { key: 'id', title: 'ID', width: 88, minWidth: 64 },
    { key: 'name', title: 'Name', width: 200, minWidth: 120, sortable: true },
    { key: 'role', title: 'Role', width: 130, sortable: true },
    { key: 'email', title: 'Email', width: 240, sortable: true },
  ]}
  resizableColumns
  reorderableColumns
  showDensityToggle
  reorderable
  storageKey="docs-react-datatable-layout"
  onReorder={setRows}
/>
TSX,
                ],
                [
                    'id' => 'sticky-pinned',
                    'titleKey' => 'components.datatable.sections.sticky_pinned.title',
                    'descKey' => 'components.datatable.sections.sticky_pinned.desc',
                    'center' => false,
                    'demo' => 'datatable-sticky-pinned',
                    'code' => <<<'TSX'
<DataTable
  rows={users}
  columns={[
    { key: 'id', title: 'ID', width: 78, pin: 'left', footer: (visible) => `Rows: ${visible.length}` },
    { key: 'name', title: 'Name', width: 190, pin: 'left', sortable: true },
    { key: 'email', title: 'Email', width: 260, sortable: true },
    { key: 'status', title: 'Status', width: 120, align: 'right', pin: 'right', footer: 'Pinned Right' },
  ]}
  stickyHeader
  stickyFooter
  maxHeight="320px"
  footer
  striped
/>
TSX,
                ],
                [
                    'id' => 'full-spec',
                    'titleKey' => 'components.datatable.sections.full_spec.title',
                    'descKey' => 'components.datatable.sections.full_spec.desc',
                    'center' => false,
                    'demo' => 'datatable-full-spec',
                    'code' => <<<'TSX'
<DataTable
  rows={records}
  columns={columns}
  variant="zebra"
  secondaryHeader
  footer
  filters={filters}
  bulkActions={bulkActions}
  contextMenuItems={(row) => [
    { type: 'label', label: row.name },
    { type: 'separator' },
    { type: 'item', label: 'View Detail', onSelect: (r) => setDetailRow(r) },
    { type: 'item', label: 'Edit User', onSelect: (r) => openEditModal(r) },
    { type: 'item', label: 'Delete User', destructive: true, confirm: 'Delete row?', onSelect: (r) => deleteRow(r.id) },
  ]}
/>
TSX,
                ],
            ],
            'props' => [
                ['rows', 'T[]', '—', 'components.datatable.props.rows'],
                ['columns', 'DataTableColumn<T>[]', '—', 'components.datatable.props.columns'],
                ['primaryKey', 'string', "'id'", 'components.datatable.props.primaryKey'],
                ['mode', "'client' | 'server'", "'client'", 'components.datatable.props.mode'],
                ['totalItems', 'number', 'rows.length', 'components.datatable.props.totalItems'],
                ['variant', "'default' | 'striped' | 'zebra' | 'bordered'", "'default'", 'components.datatable.props.variant'],
                ['bordered', 'boolean', 'false', 'components.datatable.props.bordered'],
                ['striped', 'boolean', 'false', 'components.datatable.props.striped'],
                ['zebra', 'boolean', 'false', 'components.datatable.props.zebra'],
                ['lazy', 'boolean', 'false', 'components.datatable.props.lazy'],
                ['loading', 'boolean', 'false', 'components.datatable.props.loading'],
                ['searchable', 'boolean', 'true', 'components.datatable.props.searchable'],
                ['searchDebounce', 'number', '350', 'components.datatable.props.searchDebounce'],
                ['filters', 'DataTableFilter<T>[]', '[]', 'components.datatable.props.filters'],
                ['filterLayout', "'popover' | 'slide-down'", "'popover'", 'components.datatable.props.filterLayout'],
                ['defaultFiltersOpen', 'boolean', 'false', 'components.datatable.props.defaultFiltersOpen'],
                ['showFilterPills', 'boolean', 'true', 'components.datatable.props.showFilterPills'],
                ['showSortPills', 'boolean', 'false', 'components.datatable.props.showSortPills'],
                ['columnSelect', 'boolean', 'true', 'components.datatable.props.columnSelect'],
                ['collapsibleColumns', 'boolean', 'true', 'components.datatable.props.collapsibleColumns'],
                ['secondaryHeader', 'boolean', 'false', 'components.datatable.props.secondaryHeader'],
                ['footer', 'boolean', 'false', 'components.datatable.props.footer'],
                ['useHeaderAsFooter', 'boolean', 'false', 'components.datatable.props.useHeaderAsFooter'],
                ['stickyHeader', 'boolean', 'false', 'components.datatable.props.stickyHeader'],
                ['stickyFooter', 'boolean', 'false', 'components.datatable.props.stickyFooter'],
                ['maxHeight', 'number | string', '—', 'components.datatable.props.maxHeight'],
                ['bulkActions', 'DataTableBulkAction<T>[]', '[]', 'components.datatable.props.bulkActions'],
                ['bulkActionsAsDropdown', 'boolean', 'false', 'components.datatable.props.bulkActionsAsDropdown'],
                ['hideBulkActionsWhenEmpty', 'boolean', 'true', 'components.datatable.props.hideBulkActionsWhenEmpty'],
                ['dragSelect', 'boolean', 'true', 'components.datatable.props.dragSelect'],
                ['reorderable', 'boolean', 'false', 'components.datatable.props.reorderable'],
                ['onReorder', '(orderedRows: T[]) => void | Promise<void>', '—', 'components.datatable.props.onReorder'],
                ['resizableColumns', 'boolean', 'false', 'components.datatable.props.resizableColumns'],
                ['minColumnWidth', 'number', '64', 'components.datatable.props.minColumnWidth'],
                ['columnWidths', 'Record<string, number>', '—', 'components.datatable.props.columnWidths'],
                ['defaultColumnWidths', 'Record<string, number>', '{}', 'components.datatable.props.defaultColumnWidths'],
                ['onColumnWidthsChange', '(widths: Record<string, number>) => void', '—', 'components.datatable.props.onColumnWidthsChange'],
                ['reorderableColumns', 'boolean', 'false', 'components.datatable.props.reorderableColumns'],
                ['columnOrder', 'string[]', '—', 'components.datatable.props.columnOrder'],
                ['defaultColumnOrder', 'string[]', '[]', 'components.datatable.props.defaultColumnOrder'],
                ['onColumnOrderChange', '(order: string[]) => void', '—', 'components.datatable.props.onColumnOrderChange'],
                ['density', "'compact' | 'default' | 'relaxed'", '—', 'components.datatable.props.density'],
                ['defaultDensity', "'compact' | 'default' | 'relaxed'", "'default'", 'components.datatable.props.defaultDensity'],
                ['onDensityChange', '(density: DataTableDensity) => void', '—', 'components.datatable.props.onDensityChange'],
                ['showDensityToggle', 'boolean', 'false', 'components.datatable.props.showDensityToggle'],
                ['storageKey', 'string', '—', 'components.datatable.props.storageKey'],
                ['contextMenuItems', '(row: T) => DataTableContextMenuEntry<T>[]', '—', 'components.datatable.props.contextMenuItems'],
                ['contextMenu', '(row: T, helpers) => ReactNode', '—', 'components.datatable.props.contextMenu'],
                ['pagination', 'boolean', 'true', 'components.datatable.props.pagination'],
                ['paginationMethod', "'standard' | 'simple' | 'cursor'", "'standard'", 'components.datatable.props.paginationMethod'],
                ['perPageOptions', 'number[]', '[10, 25, 50, 100]', 'components.datatable.props.perPageOptions'],
                ['onStateChange', '(state: DataTableState) => void', '—', 'components.datatable.props.onStateChange'],
                ['emptyTitle', 'string', "'No records found.'", 'components.datatable.props.emptyTitle'],
                ['emptyDescription', 'string', 'Default search/filter hint', 'components.datatable.props.emptyDescription'],
                ['emptyIcon', "'inbox' | 'search' | 'folder' | 'users' | 'file' | 'database' | 'chart' | 'checklist' | ReactNode", "'search'", 'components.datatable.props.emptyIcon'],
                ['emptyActions', 'ReactNode', '—', 'components.datatable.props.emptyActions'],
                ['emptyState', 'ReactNode', '—', 'components.datatable.props.emptyState'],
                ['slots', 'DataTableConfigurableSlots', '—', 'components.datatable.props.slots'],
                ['labels', 'Partial<DataTableLabels>', '—', 'components.datatable.props.labels'],
            ],
            'propGroups' => [
                [
                    'id' => 'api-datatable-column',
                    'titleKey' => 'components.datatable.propGroups.column.title',
                    'descKey' => 'components.datatable.propGroups.column.desc',
                    'headersKey' => 'components.datatable.propGroups.column.headers',
                    'items' => [
                        ['key', 'string', 'components.datatable.propGroups.column.items.key'],
                        ['title', 'ReactNode', 'components.datatable.propGroups.column.items.title'],
                        ['accessor', 'keyof T | ((row: T) => unknown)', 'components.datatable.propGroups.column.items.accessor'],
                        ['sortable', 'boolean', 'components.datatable.propGroups.column.items.sortable'],
                        ['sortType', "'auto' | 'text' | 'number' | 'date'", 'components.datatable.propGroups.column.items.sortType'],
                        ['searchable', 'boolean', 'components.datatable.propGroups.column.items.searchable'],
                        ['render', '(row: T, rowIndex: number, colIndex: number) => ReactNode', 'components.datatable.propGroups.column.items.render'],
                        ['collapse', "'always' | 'tablet' | 'mobile'", 'components.datatable.propGroups.column.items.collapse'],
                        ['editable', 'boolean | DataTableEditableConfig<T>', 'components.datatable.propGroups.column.items.editable'],
                        ['columnSearch', 'boolean | DataTableColumnSearchConfig', 'components.datatable.propGroups.column.items.columnSearch'],
                        ['secondaryHeader', 'ReactNode | ((ctx) => ReactNode)', 'components.datatable.propGroups.column.items.secondaryHeader'],
                        ['footer', 'ReactNode | ((visibleRows, filteredRows, ctx) => ReactNode)', 'components.datatable.propGroups.column.items.footer'],
                        ['width', 'string | number', 'components.datatable.propGroups.column.items.width'],
                        ['minWidth', 'number', 'components.datatable.propGroups.column.items.minWidth'],
                        ['maxWidth', 'number', 'components.datatable.propGroups.column.items.maxWidth'],
                        ['resizable', 'boolean', 'components.datatable.propGroups.column.items.resizable'],
                        ['reorderable', 'boolean', 'components.datatable.propGroups.column.items.reorderable'],
                        ['pin', "'left' | 'right'", 'components.datatable.propGroups.column.items.pin'],
                    ],
                ],
                [
                    'id' => 'api-datatable-editable',
                    'titleKey' => 'components.datatable.propGroups.editable.title',
                    'descKey' => 'components.datatable.propGroups.editable.desc',
                    'headersKey' => 'components.datatable.propGroups.editable.headers',
                    'items' => [
                        ['type', "'text' | 'email' | 'url' | 'tel' | 'number' | 'date' | 'datetime' | 'time' | 'textarea' | 'select'", 'components.datatable.propGroups.editable.items.type'],
                        ['options', 'EditableOption[] | ((row: T) => EditableOption[])', 'components.datatable.propGroups.editable.items.options'],
                        ['searchable', 'boolean', 'components.datatable.propGroups.editable.items.searchable'],
                        ['clearable', 'boolean', 'components.datatable.propGroups.editable.items.clearable'],
                        ['native', 'boolean', 'components.datatable.propGroups.editable.items.native'],
                        ['getValue', '(row: T) => string', 'components.datatable.propGroups.editable.items.getValue'],
                        ['formatDisplay', '(value: string, row: T) => ReactNode', 'components.datatable.propGroups.editable.items.formatDisplay'],
                        ['onSave', '(row: T, field: string, nextValue: string) => void | Promise<void>', 'components.datatable.propGroups.editable.items.onSave'],
                        ['savedToast', 'boolean | string | ((row: T, nextValue: string) => string)', 'components.datatable.propGroups.editable.items.savedToast'],
                    ],
                ],
                [
                    'id' => 'api-datatable-slots',
                    'titleKey' => 'components.datatable.propGroups.slots.title',
                    'descKey' => 'components.datatable.propGroups.slots.desc',
                    'mode' => 'slots',
                    'items' => [
                        ['beforeWrapper', 'components.datatable.propGroups.slots.items.beforeWrapper'],
                        ['afterWrapper', 'components.datatable.propGroups.slots.items.afterWrapper'],
                        ['beforeTools', 'components.datatable.propGroups.slots.items.beforeTools'],
                        ['afterTools', 'components.datatable.propGroups.slots.items.afterTools'],
                        ['beforeToolbar', 'components.datatable.propGroups.slots.items.beforeToolbar'],
                        ['afterToolbar', 'components.datatable.propGroups.slots.items.afterToolbar'],
                        ['toolbarLeftStart', 'components.datatable.propGroups.slots.items.toolbarLeftStart'],
                        ['toolbarLeftEnd', 'components.datatable.propGroups.slots.items.toolbarLeftEnd'],
                        ['toolbarRightStart', 'components.datatable.propGroups.slots.items.toolbarRightStart'],
                        ['toolbarRightEnd', 'components.datatable.propGroups.slots.items.toolbarRightEnd'],
                        ['beforePagination', 'components.datatable.propGroups.slots.items.beforePagination'],
                        ['afterPagination', 'components.datatable.propGroups.slots.items.afterPagination'],
                    ],
                ],
            ],
        ];
    }
}
