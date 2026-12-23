import * as React from 'react';
import {
    Badge,
    Button,
    ButtonGroup,
    DataTable,
    Input,
    Modal,
    ModalContent,
    ModalDescription,
    ModalFooter,
    ModalHeader,
    ModalTitle,
    Radio,
    RadioGroup,
    Switch,
    useOptionalVibeAlert,
    useOptionalVibeToast,
    type DataTableBulkAction,
    type DataTableColumn,
    type DataTableContextMenuEntry,
    type DataTableFilter,
} from '../index';

interface DemoUserRow {
    id: number;
    name: string;
    email: string;
    username: string;
    phone: string;
    role: 'admin' | 'editor' | 'viewer';
    status: 'active' | 'pending';
    verified_at: string | null;
    score: number;
    created_at: string;
}

const BASE_USERS: DemoUserRow[] = [
    { id: 1, name: 'Aulia Pratama', email: 'aulia@example.com', username: 'aulia.p', phone: '+62 812-3001-1101', role: 'admin', status: 'active', verified_at: '2026-10-02', score: 98, created_at: '2026-10-01' },
    { id: 2, name: 'Bima Saputra', email: 'bima@example.org', username: 'bimas', phone: '+62 813-4420-8812', role: 'editor', status: 'active', verified_at: '2026-10-05', score: 87, created_at: '2026-10-04' },
    { id: 3, name: 'Citra Wijaya', email: 'citra@example.net', username: 'citraw', phone: '+62 811-9023-4410', role: 'viewer', status: 'pending', verified_at: null, score: 74, created_at: '2026-10-08' },
    { id: 4, name: 'Dimas Nugroho', email: 'dimas@example.com', username: 'dimasn', phone: '+62 815-7731-2094', role: 'editor', status: 'active', verified_at: '2026-10-12', score: 91, created_at: '2026-10-11' },
    { id: 5, name: 'Eka Lestari', email: 'eka@example.org', username: 'ekalestari', phone: '+62 818-5501-3345', role: 'viewer', status: 'pending', verified_at: null, score: 66, created_at: '2026-10-15' },
    { id: 6, name: 'Fajar Ramadhan', email: 'fajar@example.com', username: 'fajarr', phone: '+62 817-2209-7781', role: 'admin', status: 'active', verified_at: '2026-10-19', score: 95, created_at: '2026-10-18' },
    { id: 7, name: 'Gita Purnama', email: 'gita@example.net', username: 'gitap', phone: '+62 819-6610-5502', role: 'editor', status: 'active', verified_at: '2026-10-22', score: 83, created_at: '2026-10-21' },
    { id: 8, name: 'Hendra Kusuma', email: 'hendra@example.com', username: 'hendrak', phone: '+62 821-8840-9012', role: 'viewer', status: 'pending', verified_at: null, score: 71, created_at: '2026-10-25' },
    { id: 9, name: 'Intan Permata', email: 'intan@example.org', username: 'intanp', phone: '+62 822-3319-6120', role: 'editor', status: 'active', verified_at: '2026-10-29', score: 89, created_at: '2026-10-28' },
    { id: 10, name: 'Joko Santoso', email: 'joko@example.com', username: 'jokos', phone: '+62 856-9012-3401', role: 'admin', status: 'active', verified_at: '2026-11-02', score: 94, created_at: '2026-11-01' },
    { id: 11, name: 'Kartika Sari', email: 'kartika@example.net', username: 'kartikas', phone: '+62 857-4120-8832', role: 'viewer', status: 'active', verified_at: '2026-11-05', score: 82, created_at: '2026-11-04' },
    { id: 12, name: 'Lukas Halim', email: 'lukas@example.com', username: 'lukash', phone: '+62 878-9940-1123', role: 'editor', status: 'pending', verified_at: null, score: 69, created_at: '2026-11-09' },
];

const LARGE_USERS: DemoUserRow[] = Array.from({ length: 250 }, (_, idx) => {
    const base = BASE_USERS[idx % BASE_USERS.length];
    return {
        ...base,
        id: idx + 1,
        name: `${base.name} #${idx + 1}`,
        email: base.email.replace('@', `.${idx + 1}@`),
        username: `${base.username}${idx + 1}`,
    };
});

const BASIC_COLUMNS: Array<DataTableColumn<DemoUserRow>> = [
    { key: 'id', title: 'ID', sortable: true, sortType: 'number', searchable: true },
    { key: 'name', title: 'Name', sortable: true, searchable: true },
    { key: 'email', title: 'Email', sortable: true, searchable: true },
    { key: 'created_at', title: 'Created At', sortable: true, sortType: 'date', searchable: true },
];

function StatusBadge({ status }: { status: 'active' | 'pending' }) {
    return (
        <Badge variant={status === 'active' ? 'success' : 'secondary'} dot className="rounded-full">
            {status === 'active' ? 'Active' : 'Pending'}
        </Badge>
    );
}

function RoleBadge({ role }: { role: DemoUserRow['role'] }) {
    const variant = role === 'admin' ? 'primary' : role === 'editor' ? 'info' : 'secondary';
    return (
        <Badge variant={variant} className="rounded-full uppercase">
            {role}
        </Badge>
    );
}

export function DataTableOverviewDemo() {
    return (
        <div className="w-full">
            <DataTable
                rows={BASE_USERS}
                columns={BASIC_COLUMNS}
                striped
                defaultPerPage={5}
                perPageOptions={[5, 10, 25]}
            />
        </div>
    );
}

export function DataTableVariantDemo({
    variant = 'default',
    bordered = false,
    striped = false,
}: {
    variant?: 'default' | 'striped' | 'zebra' | 'bordered';
    bordered?: boolean;
    striped?: boolean;
}) {
    return (
        <div className="w-full">
            <DataTable
                rows={BASE_USERS.slice(0, 6)}
                columns={BASIC_COLUMNS}
                variant={variant}
                bordered={bordered}
                striped={striped}
                defaultPerPage={5}
                perPageOptions={[5, 10, 25]}
            />
        </div>
    );
}

export function DataTableActionsDemo() {
    const toast = useOptionalVibeToast();
    const alert = useOptionalVibeAlert();

    const columns: Array<DataTableColumn<DemoUserRow>> = [
        { key: 'id', title: 'ID', sortable: true, sortType: 'number', searchable: true },
        { key: 'name', title: 'Name', sortable: true, searchable: true },
        { key: 'email', title: 'Email', sortable: true, searchable: true },
        {
            key: 'status',
            title: 'Status',
            sortable: true,
            searchable: true,
            render: (row) => <StatusBadge status={row.status} />,
        },
        {
            key: 'actions',
            title: 'Actions',
            searchable: false,
            excludeFromColumnSelect: true,
            clickable: false,
            render: (row) => (
                <ButtonGroup variant="ghost">
                    <Button
                        size="icon-xs"
                        variant="ghost"
                        aria-label={`Edit ${row.name}`}
                        title="Edit"
                        onClick={() => toast?.info(`Editing ${row.name} (#${row.id})`)}
                    >
                        <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                            <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                            <path d="m15 5 4 4" />
                        </svg>
                    </Button>
                    <Button
                        size="icon-xs"
                        variant="ghost"
                        aria-label={`Delete ${row.name}`}
                        title="Delete"
                        className="text-destructive hover:text-destructive hover:bg-destructive/10"
                        onClick={async () => {
                            const ok = alert
                                ? await alert.confirm({
                                      title: 'Delete User?',
                                      message: `Safe demo mode: permanent deletion for ${row.name} (#${row.id}) is disabled.`,
                                      confirmText: 'Simulate Delete',
                                      destructive: true,
                                  })
                                : true;
                            if (ok) toast?.warning(`Simulated delete for ${row.name}`);
                        }}
                    >
                        <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                            <path d="M4 7h16M10 11v6M14 11v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3" />
                        </svg>
                    </Button>
                </ButtonGroup>
            ),
        },
    ];

    return (
        <div className="w-full">
            <DataTable rows={BASE_USERS} columns={columns} defaultPerPage={5} perPageOptions={[5, 10, 25]} />
        </div>
    );
}

export function DataTableEditableDemo() {
    const toast = useOptionalVibeToast();
    const [records, setRecords] = React.useState<DemoUserRow[]>(() => BASE_USERS.slice(0, 8));

    const updateField = async (row: DemoUserRow, field: string, nextValue: string) => {
        if (field === 'name' && nextValue.trim().length < 3) {
            throw new Error('Name must be at least 3 characters.');
        }
        if (field === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(nextValue.trim())) {
            throw new Error('Enter a valid email address.');
        }
        await new Promise((r) => setTimeout(r, 150));
        setRecords((prev) =>
            prev.map((item) => (item.id === row.id ? { ...item, [field]: nextValue.trim() } : item)),
        );
        toast?.success(`Updated #${row.id} ${field} to "${nextValue.trim()}"`);
    };

    const columns: Array<DataTableColumn<DemoUserRow>> = [
        { key: 'id', title: 'ID', sortable: true, sortType: 'number', searchable: true },
        {
            key: 'name',
            title: 'Name',
            sortable: true,
            searchable: true,
            editable: {
                type: 'text',
                block: true,
                onSave: updateField,
            },
        },
        {
            key: 'email',
            title: 'Email',
            sortable: true,
            searchable: true,
            editable: {
                type: 'email',
                block: true,
                onSave: updateField,
            },
        },
        {
            key: 'role',
            title: 'Role',
            sortable: true,
            searchable: true,
            editable: {
                type: 'select',
                searchable: true,
                options: [
                    { value: 'admin', label: 'Admin' },
                    { value: 'editor', label: 'Editor' },
                    { value: 'viewer', label: 'Viewer' },
                ],
                formatDisplay: (val) => <RoleBadge role={(val as DemoUserRow['role']) || 'viewer'} />,
                onSave: updateField,
            },
        },
        {
            key: 'created_at',
            title: 'Joined',
            sortable: true,
            sortType: 'date',
            searchable: true,
            editable: {
                type: 'date',
                onSave: updateField,
            },
        },
    ];

    return (
        <div className="w-full">
            <DataTable rows={records} columns={columns} defaultPerPage={5} perPageOptions={[5, 10, 25]} />
        </div>
    );
}

export function DataTableCollapseAlwaysDemo() {
    const columns: Array<DataTableColumn<DemoUserRow>> = [
        { key: 'id', title: 'ID', sortable: true, sortType: 'number', searchable: true },
        { key: 'name', title: 'Name', sortable: true, searchable: true },
        { key: 'email', title: 'Email', sortable: true, searchable: true },
        {
            key: 'role',
            title: 'Role',
            sortable: true,
            searchable: true,
            render: (row) => <RoleBadge role={row.role} />,
        },
        {
            key: 'username',
            title: 'Username',
            searchable: true,
            collapse: 'always',
            render: (row) => `@${row.username}`,
        },
        {
            key: 'phone',
            title: 'Phone',
            searchable: true,
            collapse: 'always',
        },
        {
            key: 'status',
            title: 'Verification',
            searchable: true,
            collapse: 'always',
            render: (row) => <StatusBadge status={row.status} />,
        },
        {
            key: 'created_at',
            title: 'Joined At',
            sortable: true,
            searchable: true,
            collapse: 'always',
        },
    ];

    return (
        <div className="w-full">
            <DataTable rows={BASE_USERS} columns={columns} defaultPerPage={5} perPageOptions={[5, 10, 25]} />
        </div>
    );
}

export function DataTableContextMenuDemo() {
    const toast = useOptionalVibeToast();

    const columns: Array<DataTableColumn<DemoUserRow>> = [
        { key: 'id', title: 'ID', sortable: true, sortType: 'number', searchable: true },
        { key: 'name', title: 'Name', sortable: true, searchable: true },
        { key: 'email', title: 'Email', sortable: true, searchable: true },
        {
            key: 'status',
            title: 'Status',
            searchable: true,
            render: (row) => <StatusBadge status={row.status} />,
        },
    ];

    const menuItems = (row: DemoUserRow): Array<DataTableContextMenuEntry<DemoUserRow>> => [
        { type: 'label', label: row.name },
        { type: 'separator' },
        {
            type: 'item',
            label: 'Edit User',
            onSelect: (r) => {
                toast?.info(`Opening editor for ${r.name} (#${r.id})`);
            },
        },
        {
            type: 'item',
            label: 'Open Profile URL',
            href: `https://example.com/users/${row.username}`,
        },
        { type: 'separator' },
        {
            type: 'item',
            label: 'Delete User',
            destructive: true,
            confirm: `Safe demo mode: confirm simulating deletion of ${row.name}?`,
            onSelect: (r) => {
                toast?.warning(`Simulated delete for ${r.name} (#${r.id})`);
            },
        },
    ];

    return (
        <div className="w-full">
            <DataTable
                rows={BASE_USERS}
                columns={columns}
                contextMenuItems={menuItems}
                contextMenuWidth="56"
                defaultPerPage={5}
                perPageOptions={[5, 10, 25]}
            />
        </div>
    );
}

export function DataTableBulkActionsDemo({ mode = 'default' }: { mode?: 'default' | 'dropdown' | 'custom' }) {
    const toast = useOptionalVibeToast();

    const bulkActions: Array<DataTableBulkAction<DemoUserRow>> = [
        {
            key: 'exportSelected',
            label: 'Export CSV',
            onClick: (keys, { clearSelected }) => {
                toast?.success(`Exported ${keys.length} selected users.`);
                clearSelected();
            },
        },
        {
            key: 'deleteSelected',
            label: 'Delete Selected',
            variant: 'destructive',
            confirm: {
                title: 'Delete Selected Rows?',
                message: 'Safe demo mode: no permanent records will be removed.',
                confirmText: 'Simulate Delete',
            },
            onClick: (keys, { clearSelected }) => {
                toast?.warning(`Simulated removal of ${keys.length} records.`);
                clearSelected();
            },
        },
    ];

    return (
        <div className="w-full">
            <DataTable
                rows={BASE_USERS}
                columns={BASIC_COLUMNS}
                bulkActions={bulkActions}
                bulkActionsAsDropdown={mode === 'dropdown'}
                renderBulkActions={
                    mode === 'custom'
                        ? ({ selectedKeys, clearSelected }) => (
                              <div className="flex flex-wrap items-center gap-1.5">
                                  <Button
                                      size="xs"
                                      variant="secondary"
                                      className="rounded-full min-h-7 px-3"
                                      onClick={() => {
                                          toast?.success(`Archived ${selectedKeys.length} rows`);
                                          clearSelected();
                                      }}
                                  >
                                      Archive ({selectedKeys.length})
                                  </Button>
                                  <Button
                                      size="xs"
                                      variant="destructive"
                                      className="rounded-full min-h-7 px-3"
                                      onClick={() => {
                                          toast?.warning(`Purged ${selectedKeys.length} rows`);
                                          clearSelected();
                                      }}
                                  >
                                      Purge ({selectedKeys.length})
                                  </Button>
                              </div>
                          )
                        : undefined
                }
                defaultPerPage={5}
                perPageOptions={[5, 10, 25]}
            />
        </div>
    );
}

export function DataTableColumnSearchDemo({ placement = 'secondaryHeader' }: { placement?: 'secondaryHeader' | 'footer' }) {
    const columns: Array<DataTableColumn<DemoUserRow>> = [
        {
            key: 'id',
            title: 'ID',
            sortable: true,
            sortType: 'number',
            searchable: true,
            columnSearch: { placeholder: 'ID...', className: 'w-20', location: placement },
        },
        {
            key: 'name',
            title: 'Name',
            sortable: true,
            searchable: true,
            columnSearch: { placeholder: 'Search name...', location: placement },
        },
        {
            key: 'email',
            title: 'Email',
            sortable: true,
            searchable: true,
            columnSearch: { placeholder: 'Search email...', location: placement },
        },
        {
            key: 'created_at',
            title: 'Created At',
            sortable: true,
            sortType: 'date',
            searchable: true,
            ...(placement === 'secondaryHeader'
                ? { secondaryHeader: <span className="text-xs text-muted-foreground">-</span> }
                : { footer: <span className="text-xs text-muted-foreground">-</span> }),
        },
    ];

    return (
        <div className="w-full">
            <DataTable
                rows={BASE_USERS}
                columns={columns}
                secondaryHeader={placement === 'secondaryHeader'}
                footer={placement === 'footer'}
                defaultPerPage={5}
                perPageOptions={[5, 10, 25]}
            />
        </div>
    );
}

export function DataTableFiltersDemo({ layout = 'popover' }: { layout?: 'popover' | 'slide-down' }) {
    const filters: Array<DataTableFilter<DemoUserRow>> = [
        {
            type: 'select',
            key: 'domain',
            label: 'Email Domain',
            options: [
                { value: '', label: 'All Domains' },
                { value: 'example.com', label: '@example.com' },
                { value: 'example.org', label: '@example.org' },
                { value: 'example.net', label: '@example.net' },
            ],
            filterFn: (row, val) => !val || row.email.endsWith(String(val)),
        },
        {
            type: 'multi-select',
            key: 'role',
            label: 'Roles',
            options: [
                { value: 'admin', label: 'Admin' },
                { value: 'editor', label: 'Editor' },
                { value: 'viewer', label: 'Viewer' },
            ],
        },
        {
            type: 'boolean',
            key: 'verified_at',
            label: 'Email Verified',
            trueLabel: 'Verified',
            falseLabel: 'Unverified',
        },
        {
            type: 'number-range',
            key: 'score',
            label: 'Score Range',
            minPlaceholder: 'Min 0',
            maxPlaceholder: 'Max 100',
        },
    ];

    const columns: Array<DataTableColumn<DemoUserRow>> = [
        { key: 'id', title: 'ID', sortable: true, sortType: 'number', searchable: true },
        { key: 'name', title: 'Name', sortable: true, searchable: true },
        { key: 'email', title: 'Email', sortable: true, searchable: true },
        { key: 'role', title: 'Role', sortable: true, searchable: true, render: (r) => <RoleBadge role={r.role} /> },
        { key: 'score', title: 'Score', sortable: true, sortType: 'number', searchable: true, align: 'right' },
    ];

    return (
        <div className="w-full">
            <DataTable
                rows={BASE_USERS}
                columns={columns}
                filters={filters}
                filterLayout={layout}
                showSortPills
                defaultPerPage={5}
                perPageOptions={[5, 10, 25]}
            />
        </div>
    );
}

export function DataTableFooterDemo({ headerAsFooter = false }: { headerAsFooter?: boolean }) {
    const columns: Array<DataTableColumn<DemoUserRow>> = [
        {
            key: 'id',
            title: 'ID',
            sortable: true,
            sortType: 'number',
            searchable: true,
            footer: (visibleRows) => `Rows: ${visibleRows.length}`,
        },
        {
            key: 'name',
            title: 'Name',
            sortable: true,
            searchable: true,
            footer: (_visible, filtered) => `Filtered: ${filtered.length}`,
        },
        {
            key: 'email',
            title: 'Email',
            sortable: true,
            searchable: true,
        },
        {
            key: 'score',
            title: 'Avg Score',
            sortable: true,
            sortType: 'number',
            searchable: true,
            align: 'right',
            footer: (visibleRows) => {
                if (visibleRows.length === 0) return '-';
                const avg = visibleRows.reduce((sum, r) => sum + r.score, 0) / visibleRows.length;
                return `Avg: ${avg.toFixed(1)}`;
            },
        },
    ];

    return (
        <div className="w-full">
            <DataTable
                rows={BASE_USERS}
                columns={columns}
                footer
                useHeaderAsFooter={headerAsFooter}
                defaultPerPage={5}
                perPageOptions={[5, 10, 25]}
            />
        </div>
    );
}

export function DataTableReorderDemo() {
    const toast = useOptionalVibeToast();
    const [orderedRows, setOrderedRows] = React.useState<DemoUserRow[]>(() => BASE_USERS.slice(0, 6));

    return (
        <div className="w-full">
            <DataTable
                rows={orderedRows}
                columns={[
                    { key: 'id', title: 'ID', searchable: true },
                    { key: 'name', title: 'Name', searchable: true },
                    { key: 'role', title: 'Role', searchable: true, render: (r) => <RoleBadge role={r.role} /> },
                    { key: 'email', title: 'Email', searchable: true },
                ]}
                reorderable
                onReorder={(nextRows) => {
                    setOrderedRows(nextRows);
                    toast?.success('Updated row sequence.');
                }}
                pagination={false}
            />
        </div>
    );
}

export function DataTableReorderResizeDemo() {
    const toast = useOptionalVibeToast();
    const [orderedRows, setOrderedRows] = React.useState<DemoUserRow[]>(() => BASE_USERS.slice(0, 6));

    return (
        <div className="w-full">
            <DataTable
                rows={orderedRows}
                columns={[
                    { key: 'id', title: 'ID', width: 88, minWidth: 64, searchable: true },
                    { key: 'name', title: 'Name', width: 200, minWidth: 120, sortable: true, searchable: true },
                    { key: 'role', title: 'Role', width: 130, sortable: true, render: (r) => <RoleBadge role={r.role} /> },
                    { key: 'email', title: 'Email', width: 240, sortable: true, searchable: true },
                ]}
                resizableColumns
                reorderableColumns
                showDensityToggle
                reorderable
                storageKey="docs-react-datatable-layout"
                onReorder={(nextRows) => {
                    setOrderedRows(nextRows);
                    toast?.success('Updated row sequence.');
                }}
                pagination={false}
            />
        </div>
    );
}

export function DataTablePerformanceLazyDemo() {
    return (
        <div className="w-full">
            <DataTable
                rows={LARGE_USERS}
                columns={[
                    { key: 'id', title: 'ID', sortable: true, sortType: 'number', searchable: true, footer: (vis) => `Page: ${vis.length}` },
                    { key: 'name', title: 'Name', sortable: true, searchable: true, footer: (_v, all) => `Total: ${all.length} rows` },
                    { key: 'email', title: 'Email', sortable: true, searchable: true },
                    { key: 'created_at', title: 'Created At', sortable: true, sortType: 'date', searchable: true },
                ]}
                lazy
                footer
                defaultPerPage={25}
                perPageOptions={[25, 50, 100, 250, -1]}
            />
        </div>
    );
}

export function DataTableServerInertiaDemo() {
    const [search, setSearch] = React.useState('');
    const [page, setPage] = React.useState(1);
    const [perPage, setPerPage] = React.useState(5);
    const [loading, setLoading] = React.useState(false);

    const filtered = React.useMemo(() => {
        const q = search.trim().toLowerCase();
        if (!q) return BASE_USERS;
        return BASE_USERS.filter(
            (u) =>
                u.name.toLowerCase().includes(q) ||
                u.email.toLowerCase().includes(q) ||
                u.status.toLowerCase().includes(q) ||
                u.role.toLowerCase().includes(q) ||
                String(u.id).includes(q),
        );
    }, [search]);

    const paged = React.useMemo(() => {
        const start = (page - 1) * perPage;
        return filtered.slice(start, start + perPage);
    }, [filtered, page, perPage]);

    const simulateNetworkFetch = (fn: () => void) => {
        setLoading(true);
        fn();
        window.setTimeout(() => setLoading(false), 260);
    };

    return (
        <div className="w-full">
            <DataTable
                mode="server"
                rows={paged}
                totalItems={filtered.length}
                loading={loading}
                search={search}
                onSearchChange={(val) => simulateNetworkFetch(() => { setSearch(val); setPage(1); })}
                page={page}
                onPageChange={(next) => simulateNetworkFetch(() => setPage(next))}
                perPage={perPage}
                onPerPageChange={(next) => simulateNetworkFetch(() => { setPerPage(next); setPage(1); })}
                perPageOptions={[5, 10]}
                columns={[
                    { key: 'id', title: 'ID', sortable: true },
                    { key: 'name', title: 'Name', searchable: true },
                    { key: 'email', title: 'Email', searchable: true },
                    { key: 'status', title: 'Status', render: (r) => <StatusBadge status={r.status} /> },
                ]}
            />
        </div>
    );
}

export function DataTableFullSpecDemo() {
    const toast = useOptionalVibeToast();
    const [records, setRecords] = React.useState<DemoUserRow[]>(() => BASE_USERS);
    const [detailRow, setDetailRow] = React.useState<DemoUserRow | null>(null);
    const [editRow, setEditRow] = React.useState<DemoUserRow | null>(null);
    const [editForm, setEditForm] = React.useState<{ name: string; email: string; role: DemoUserRow['role']; active: boolean }>({
        name: '',
        email: '',
        role: 'viewer',
        active: true,
    });
    const [formErrors, setFormErrors] = React.useState<Record<string, string>>({});

    const openEditModal = (row: DemoUserRow) => {
        setDetailRow(null);
        setFormErrors({});
        setEditRow(row);
        setEditForm({
            name: row.name,
            email: row.email,
            role: row.role,
            active: row.status === 'active',
        });
    };

    const submitEditModal = (e: React.FormEvent) => {
        e.preventDefault();
        if (!editRow) return;
        const errs: Record<string, string> = {};
        if (editForm.name.trim().length < 3) errs.name = 'Name must be at least 3 characters.';
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(editForm.email.trim())) errs.email = 'Valid email is required.';

        if (Object.keys(errs).length > 0) {
            setFormErrors(errs);
            return;
        }

        setRecords((prev) =>
            prev.map((item) =>
                item.id === editRow.id
                    ? {
                          ...item,
                          name: editForm.name.trim(),
                          email: editForm.email.trim(),
                          role: editForm.role,
                          status: editForm.active ? 'active' : 'pending',
                          verified_at: editForm.active ? (item.verified_at ?? '2026-12-10') : null,
                      }
                    : item,
            ),
        );
        toast?.success(`Saved changes for #${editRow.id}`);
        setEditRow(null);
    };

    const handleInlineSave = async (row: DemoUserRow, field: string, nextValue: string) => {
        if (field === 'name' && nextValue.trim().length < 3) {
            throw new Error('Name must be at least 3 characters.');
        }
        setRecords((prev) =>
            prev.map((item) => (item.id === row.id ? { ...item, [field]: nextValue.trim() } : item)),
        );
        toast?.success(`Saved #${row.id} (${field})`);
    };

    const filters: Array<DataTableFilter<DemoUserRow>> = [
        {
            type: 'select',
            key: 'domain',
            label: 'Email Domain',
            options: [
                { value: '', label: 'All Domains' },
                { value: 'example.com', label: '@example.com' },
                { value: 'example.org', label: '@example.org' },
                { value: 'example.net', label: '@example.net' },
            ],
            filterFn: (row, val) => !val || row.email.endsWith(String(val)),
        },
        {
            type: 'select',
            key: 'status',
            label: 'Status',
            options: [
                { value: '', label: 'All Statuses' },
                { value: 'active', label: 'Active' },
                { value: 'pending', label: 'Pending' },
            ],
        },
    ];

    const bulkActions: Array<DataTableBulkAction<DemoUserRow>> = [
        {
            key: 'export',
            label: 'Export CSV',
            onClick: (keys, { clearSelected }) => {
                toast?.success(`Exported ${keys.length} selected records.`);
                clearSelected();
            },
        },
        {
            key: 'activate',
            label: 'Activate',
            onClick: (keys, { clearSelected }) => {
                const keySet = new Set(keys);
                setRecords((prev) =>
                    prev.map((r) => (keySet.has(String(r.id)) ? { ...r, status: 'active', verified_at: r.verified_at ?? '2026-12-10' } : r)),
                );
                toast?.success(`Activated ${keys.length} users.`);
                clearSelected();
            },
        },
        {
            key: 'delete',
            label: 'Delete Selected',
            variant: 'destructive',
            confirm: 'Safe demo mode: confirm simulating bulk delete without erasing seeded data?',
            onClick: (keys, { clearSelected }) => {
                toast?.warning(`Simulated safe bulk delete for ${keys.length} rows.`);
                clearSelected();
            },
        },
    ];

    const columns: Array<DataTableColumn<DemoUserRow>> = [
        {
            key: 'id',
            title: 'ID',
            sortable: true,
            sortType: 'number',
            searchable: true,
            columnSearch: { placeholder: 'ID...', className: 'w-16' },
            footer: (vis) => `Rows: ${vis.length}`,
        },
        {
            key: 'name',
            title: 'Name',
            sortable: true,
            searchable: true,
            columnSearch: { placeholder: 'Filter name...', className: 'min-w-32' },
            editable: { type: 'text', block: true, onSave: handleInlineSave },
            footer: (_v, filtered) => `${filtered.filter((r) => r.email.endsWith('@example.com')).length} @example.com`,
        },
        {
            key: 'email',
            title: 'Email',
            sortable: true,
            searchable: true,
            columnSearch: { placeholder: 'Filter email...', className: 'min-w-40' },
            footer: (vis) => `${new Set(vis.map((r) => r.email.split('@')[1])).size} domains`,
        },
        {
            key: 'role',
            title: 'Role',
            sortable: true,
            searchable: true,
            editable: {
                type: 'select',
                options: [
                    { value: 'admin', label: 'Admin' },
                    { value: 'editor', label: 'Editor' },
                    { value: 'viewer', label: 'Viewer' },
                ],
                formatDisplay: (v) => <RoleBadge role={(v as DemoUserRow['role']) || 'viewer'} />,
                onSave: handleInlineSave,
            },
            footer: (_v, filtered) => `${filtered.filter((r) => r.role === 'admin').length} admin`,
        },
        {
            key: 'status',
            title: 'Status',
            sortable: true,
            searchable: true,
            render: (r) => <StatusBadge status={r.status} />,
            footer: (_v, filtered) => `${filtered.filter((r) => r.status === 'active').length} active`,
        },
        {
            key: 'actions',
            title: 'Actions',
            searchable: false,
            excludeFromColumnSelect: true,
            clickable: false,
            footer: () => 'Right-click rows',
            render: (row) => (
                <ButtonGroup variant="ghost">
                    <Button size="icon-xs" variant="ghost" aria-label={`Inspect ${row.name}`} onClick={() => setDetailRow(row)}>
                        <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </Button>
                    <Button size="icon-xs" variant="ghost" aria-label={`Edit ${row.name}`} onClick={() => openEditModal(row)}>
                        <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                            <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                            <path d="m15 5 4 4" />
                        </svg>
                    </Button>
                </ButtonGroup>
            ),
        },
    ];

    return (
        <div className="w-full space-y-4">
            <DataTable
                rows={records}
                columns={columns}
                variant="zebra"
                secondaryHeader
                footer
                filters={filters}
                bulkActions={bulkActions}
                defaultPerPage={5}
                perPageOptions={[5, 10, 25, 50]}
                contextMenuItems={(row) => [
                    { type: 'label', label: row.name },
                    { type: 'separator' },
                    { type: 'item', label: 'View Detail', onSelect: (r) => setDetailRow(r) },
                    { type: 'item', label: 'Edit User', onSelect: (r) => openEditModal(r) },
                    { type: 'separator' },
                    {
                        type: 'item',
                        label: 'Delete User',
                        destructive: true,
                        confirm: `Safe demo mode: confirm simulating delete for ${row.name}?`,
                        onSelect: (r) => {
                            toast?.warning(`Simulated delete for ${r.name}`);
                        },
                    },
                ]}
            />

            <Modal open={Boolean(detailRow)} onOpenChange={(open) => !open && setDetailRow(null)} size="lg">
                <ModalHeader>
                    <ModalTitle>{detailRow ? `User Detail #${detailRow.id}` : 'User Detail'}</ModalTitle>
                    <ModalDescription>Full record snapshot inspected from DataTable row.</ModalDescription>
                </ModalHeader>
                <ModalContent>
                {detailRow ? (
                    <div className="rounded-xl border border-border/80 bg-muted/20 p-4 space-y-3 text-xs">
                        <div className="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-border/70">
                            <div>
                                <div className="text-sm font-semibold text-foreground">{detailRow.name}</div>
                                <div className="text-muted-foreground">{detailRow.email}</div>
                            </div>
                            <div className="flex items-center gap-2">
                                <RoleBadge role={detailRow.role} />
                                <StatusBadge status={detailRow.status} />
                            </div>
                        </div>
                        <dl className="grid grid-cols-2 gap-3">
                            <div><dt className="text-muted-foreground">Username</dt><dd className="font-mono font-medium">@{detailRow.username}</dd></div>
                            <div><dt className="text-muted-foreground">Joined</dt><dd className="font-medium">{detailRow.created_at}</dd></div>
                        </dl>
                    </div>
                ) : null}
                </ModalContent>
                <ModalFooter>
                    <Button variant="secondary" onClick={() => setDetailRow(null)}>Close</Button>
                    {detailRow ? <Button variant="primary" onClick={() => openEditModal(detailRow)}>Edit Data</Button> : null}
                </ModalFooter>
            </Modal>

            <Modal open={Boolean(editRow)} onOpenChange={(open) => !open && setEditRow(null)} size="lg">
                <ModalHeader>
                    <ModalTitle>{editRow ? `Edit User #${editRow.id}` : 'Edit User'}</ModalTitle>
                    <ModalDescription>Update user record with client validation feedback.</ModalDescription>
                </ModalHeader>
                <ModalContent>
                <form id="full-spec-react-edit-form" onSubmit={submitEditModal} className="space-y-4">
                    <Input
                        label="Full Name"
                        value={editForm.name}
                        error={formErrors.name}
                        onChange={(e) => {
                            setFormErrors((prev) => ({ ...prev, name: '' }));
                            setEditForm((prev) => ({ ...prev, name: e.currentTarget.value }));
                        }}
                    />
                    <Input
                        type="email"
                        label="Email"
                        value={editForm.email}
                        error={formErrors.email}
                        onChange={(e) => {
                            setFormErrors((prev) => ({ ...prev, email: '' }));
                            setEditForm((prev) => ({ ...prev, email: e.currentTarget.value }));
                        }}
                    />
                    <RadioGroup
                        legend="Role"
                        orientation="horizontal"
                        value={editForm.role}
                        onValueChange={(val) => setEditForm((prev) => ({ ...prev, role: val as DemoUserRow['role'] }))}
                    >
                        <Radio card value="admin" label="Admin" />
                        <Radio card value="editor" label="Editor" />
                        <Radio card value="viewer" label="Viewer" />
                    </RadioGroup>
                    <Switch
                        checked={editForm.active}
                        variant="success"
                        label="Verified Active Status"
                        onCheckedChange={(checked) => setEditForm((prev) => ({ ...prev, active: checked }))}
                    />
                </form>
                </ModalContent>
                <ModalFooter>
                    <Button variant="secondary" onClick={() => setEditRow(null)}>Cancel</Button>
                    <Button type="submit" form="full-spec-react-edit-form" variant="primary">Save Changes</Button>
                </ModalFooter>
            </Modal>
        </div>
    );
}

export function DataTableStickyPinnedDemo() {
    const columns: Array<DataTableColumn<DemoUserRow>> = [
        { key: 'id', title: 'ID', width: 84, sortable: true, pin: 'left', footer: (visible) => `Rows: ${visible.length}` },
        { key: 'name', title: 'Name', width: 210, sortable: true, pin: 'left' },
        { key: 'username', title: 'Username', width: 180, render: (r) => <span className="font-mono text-xs">@{r.username}</span> },
        { key: 'email', title: 'Email', width: 300, sortable: true },
        { key: 'phone', title: 'Phone', width: 200 },
        { key: 'role', title: 'Role', width: 150, sortable: true, render: (r) => <RoleBadge role={r.role} /> },
        { key: 'created_at', title: 'Joined', width: 180, sortable: true },
        {
            key: 'status',
            title: 'Status',
            width: 130,
            align: 'right',
            pin: 'right',
            render: (r) => <StatusBadge status={r.status} />,
            footer: 'Pinned Right',
        },
    ];

    return (
        <DataTable
            rows={LARGE_USERS.slice(0, 30)}
            columns={columns}
            stickyHeader
            stickyFooter
            maxHeight="320px"
            footer
            striped
            perPage={15}
            perPageOptions={[10, 15, 30]}
        />
    );
}
