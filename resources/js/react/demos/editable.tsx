import * as React from 'react';
import { Badge } from '../components/Badge';
import { Button } from '../components/Button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '../components/Card';
import { DataTable } from '../components/DataTable';
import type { DataTableColumn } from '../components/datatable/types';
import { DateTime } from '../components/DateTime';
import { Editable } from '../components/Editable';
import { VibeForm } from '../components/Form';
import { InputCurrency } from '../components/InputCurrency';
import { Select } from '../components/Select';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '../components/Table';
import { Textarea } from '../components/Textarea';
import { useVibeToast } from '../components/Toast';

const CUSTOM_PENCIL_ICON = (
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
        <path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
        <path d="m15 5 4 4" />
    </svg>
);

const STATUS_OPTIONS = [
    { value: 'draft', label: 'Draft' },
    { value: 'active', label: 'Active' },
    { value: 'paused', label: 'Paused' },
];

const VISIBILITY_OPTIONS = [
    { value: 'public', label: 'Public' },
    { value: 'team', label: 'Team Only' },
    { value: 'private', label: 'Private' },
];

function formatIdr(raw: string): string {
    const num = Number(raw || 0);
    if (!Number.isFinite(num)) return raw;
    return `Rp ${num.toLocaleString('id-ID')}`;
}

export function EditableOverviewDemo() {
    return (
        <div className="w-full max-w-md">
            <Editable
                label="Project Title"
                name="hero_project_title"
                defaultValue="Vibe UI Design System"
                variant="outline"
                savedToast
                block
            />
        </div>
    );
}

export function EditableBasicDemo() {
    return (
        <div className="grid gap-4 sm:grid-cols-2 w-full max-w-2xl">
            <div className="space-y-1.5">
                <span className="block text-xs font-semibold text-muted-foreground">Default: Keyboard &amp; Blur (No Buttons)</span>
                <Editable name="title" defaultValue="Vibe UI Design System" savedToast block />
            </div>
            <div className="space-y-1.5">
                <span className="block text-xs font-semibold text-muted-foreground">Optional: Check &amp; X Buttons (actions)</span>
                <Editable name="with_actions" actions defaultValue="With Check & X buttons" savedToast block />
            </div>
            <div className="sm:col-span-2 pt-1">
                <Editable
                    name="subtitle"
                    placeholder="Click to add subtitle..."
                    emptyText="No subtitle yet — click to edit"
                    block
                />
            </div>
        </div>
    );
}

export function EditableVariantsSizesDemo() {
    return (
        <div className="w-full max-w-2xl space-y-5">
            <div className="space-y-3">
                <p className="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                    Variants &amp; Full Width
                </p>
                <div className="flex flex-wrap items-center justify-center gap-2.5">
                    <Editable variant="ghost" defaultValue="Ghost (default)" />
                    <Editable variant="outline" defaultValue="Outline" />
                    <Editable variant="underline" defaultValue="Underline" />
                    <Editable variant="flush" defaultValue="Flush compact" />
                </div>
                <div className="max-w-md mx-auto">
                    <Editable block variant="outline" defaultValue="Full-width block editable" />
                </div>
            </div>

            <div className="border-t border-border/60 pt-4 space-y-2.5">
                <p className="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                    Sizes (xs–xl)
                </p>
                <div className="flex flex-wrap items-center justify-center gap-2.5">
                    {(['xs', 'sm', 'md', 'lg', 'xl'] as const).map((sz) => (
                        <Editable key={sz} size={sz} variant="outline" defaultValue={sz} />
                    ))}
                </div>
            </div>

            <div className="border-t border-border/60 pt-4 space-y-2.5">
                <p className="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                    Triggers &amp; Custom Icon
                </p>
                <div className="flex flex-wrap items-center justify-center gap-3">
                    <Editable trigger="dblclick" variant="outline" defaultValue="Double-click to edit" />
                    <Editable trigger="button" defaultValue="Dedicated Edit button" />
                    <Editable variant="outline" icon={CUSTOM_PENCIL_ICON} defaultValue="Custom icon prop" />
                    <Editable
                        variant="outline"
                        icon={CUSTOM_PENCIL_ICON}
                        showEditIcon="hover"
                        defaultValue="Custom icon on hover"
                    />
                </div>
            </div>
        </div>
    );
}

export function EditableLabelsSlotsDemo() {
    const [visibility, setVisibility] = React.useState('public');
    const visBadgeVariant = visibility === 'public' ? 'success' : visibility === 'team' ? 'warning' : 'secondary';
    const visLabel = VISIBILITY_OPTIONS.find((o) => o.value === visibility)?.label ?? visibility;

    return (
        <div className="grid gap-4 md:grid-cols-2 w-full max-w-2xl">
            <Editable
                label="Workspace Slug"
                description="Shown with prefix/suffix and accessible field description."
                name="slug"
                defaultValue="vibe-design-system"
                variant="outline"
                required
                block
                prefix={<span className="text-xs text-muted-foreground">vibeui.id/</span>}
                suffix={<Badge variant="secondary" size="xs">Live</Badge>}
            />

            <Editable
                label="Custom Display Slot"
                type="select"
                name="visibility"
                value={visibility}
                onValueChange={setVisibility}
                options={VISIBILITY_OPTIONS}
                variant="outline"
                block
                display={<Badge variant={visBadgeVariant} dot>{visLabel}</Badge>}
            />

            <Editable label="Readonly Field" defaultValue="Owner (Read-Only)" variant="outline" readOnly block />
            <Editable label="Disabled Field" defaultValue="vk_live_locked" variant="outline" disabled block />
        </div>
    );
}

export function EditableTypesDemo() {
    return (
        <div className="grid gap-4 md:grid-cols-2 w-full max-w-2xl">
            <Editable
                label="Status (Select)"
                type="select"
                variant="outline"
                options={[
                    { value: 'draft', label: 'Draft' },
                    { value: 'published', label: 'Published' },
                    { value: 'archived', label: 'Archived' },
                ]}
                defaultValue="draft"
                searchable
                clearable
                block
            />
            <Editable label="Release Date (DateTime)" type="date" variant="outline" defaultValue="2026-12-03" block />
            <Editable
                label="Native Browser Select (native)"
                type="select"
                native
                variant="outline"
                options={[
                    { value: 'id', label: 'Indonesia' },
                    { value: 'en', label: 'English' },
                ]}
                defaultValue="id"
                block
            />
            <Editable label="Email Input" type="email" variant="outline" defaultValue="team@vibeui.id" block />
            <div className="md:col-span-2">
                <Editable
                    label="Notes (Textarea)"
                    type="textarea"
                    variant="outline"
                    rows={2}
                    defaultValue="Multiline note: Enter submits, Shift+Enter inserts a new line, and Esc exits edit mode."
                    block
                />
            </div>
        </div>
    );
}

export function EditableApiDemo() {
    const toast = useVibeToast();

    return (
        <div className="grid gap-4 sm:grid-cols-2 w-full max-w-2xl">
            <Editable
                label="Display Name (Async min:3)"
                name="display_name"
                defaultValue="Fahril Teknovate"
                variant="outline"
                block
                onSave={async (next) => {
                    await new Promise((r) => setTimeout(r, 280));
                    if (next.trim().length < 3) {
                        throw new Error('The display name field must be at least 3 characters.');
                    }
                    toast.success(`Saved "${next}" via PATCH /api/profile`);
                }}
            />
            <Editable
                label="Contact Email (422 validation demo)"
                type="email"
                name="email"
                defaultValue="hello@vibeui.id"
                variant="outline"
                block
                onSave={async (next) => {
                    await new Promise((r) => setTimeout(r, 280));
                    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(next)) {
                        throw new Error('The email field must be a valid email address.');
                    }
                    toast.success(`Saved "${next}" via PATCH /api/profile`);
                }}
            />
        </div>
    );
}

export function EditableWidgetsDemo() {
    const [status, setStatus] = React.useState('active');
    const [schedule, setSchedule] = React.useState('2026-12-20');
    const [price, setPrice] = React.useState('250000');
    const [summary, setSummary] = React.useState('Click plain text label to edit with Vibe Textarea');

    return (
        <div className="grid gap-4 md:grid-cols-2 w-full max-w-2xl">
            <Editable
                label="Status (Select)"
                name="status"
                value={status}
                displayValue={STATUS_OPTIONS.find((o) => o.value === status)?.label ?? status}
                variant="underline"
                savedToast
                block
                renderEditor={({ value, commit }) => (
                    <Select
                        options={STATUS_OPTIONS}
                        value={value}
                        searchable
                        defaultOpen
                        onValueChange={(next) => {
                            const nextVal = String(next);
                            setStatus(nextVal);
                            void commit(nextVal);
                        }}
                    />
                )}
            />

            <Editable
                label="Schedule (DateTime)"
                name="due_date"
                value={schedule}
                variant="underline"
                savedToast
                block
                renderEditor={({ value, commit }) => (
                    <DateTime
                        type="single"
                        value={value}
                        defaultOpen
                        onValueChange={(next) => {
                            const nextVal = String(next);
                            setSchedule(nextVal);
                            void commit(nextVal);
                        }}
                    />
                )}
            />

            <Editable
                label="Unit Price (InputCurrency)"
                name="price"
                value={price}
                formatDisplay={formatIdr}
                variant="underline"
                actions
                savedToast
                block
                onValueChange={setPrice}
                renderEditor={({ value, setValue }) => (
                    <InputCurrency
                        prefix="Rp"
                        thousandSeparator="."
                        decimalSeparator=","
                        value={value}
                        onValueChange={(raw) => setValue(raw)}
                        autoFocus
                    />
                )}
            />

            <Editable
                type="textarea"
                label="Notes (Textarea)"
                name="summary"
                value={summary}
                variant="ghost"
                actionLayout="below"
                savedToast
                block
                onValueChange={setSummary}
                renderEditor={({ value, setValue, commit, cancel }) => (
                    <Textarea
                        rows={2}
                        autoResize
                        value={value}
                        onChange={(e) => setValue(e.currentTarget.value)}
                        onKeyDown={(e) => {
                            if (e.key === 'Escape') {
                                e.preventDefault();
                                cancel();
                            } else if (e.key === 'Enter' && !e.shiftKey && !e.nativeEvent.isComposing) {
                                e.preventDefault();
                                void commit();
                            }
                        }}
                        autoFocus
                    />
                )}
            />
        </div>
    );
}

export function EditableCardDemo() {
    const [price, setPrice] = React.useState('12500000');

    return (
        <Card className="w-full max-w-lg">
            <CardHeader>
                <CardTitle>
                    <Editable name="title" defaultValue="Q4 Product Launch" variant="flush" savedToast block />
                </CardTitle>
                <CardDescription>Click any value below to edit inline</CardDescription>
            </CardHeader>
            <CardContent className="space-y-3">
                <div className="flex items-center justify-between gap-4 text-sm">
                    <span className="text-muted-foreground shrink-0">Status:</span>
                    <Editable type="select" name="status" defaultValue="active" options={STATUS_OPTIONS} variant="flush" savedToast />
                </div>
                <div className="flex items-center justify-between gap-4 text-sm">
                    <span className="text-muted-foreground shrink-0">Budget:</span>
                    <Editable
                        name="price"
                        value={price}
                        formatDisplay={formatIdr}
                        variant="flush"
                        actions
                        savedToast
                        onValueChange={setPrice}
                        renderEditor={({ value, setValue }) => (
                            <InputCurrency
                                prefix="Rp"
                                thousandSeparator="."
                                decimalSeparator=","
                                size="sm"
                                value={value}
                                onValueChange={setValue}
                                autoFocus
                            />
                        )}
                    />
                </div>
                <div className="flex items-center justify-between gap-4 text-sm">
                    <span className="text-muted-foreground shrink-0">Deadline:</span>
                    <Editable type="date" name="due_date" defaultValue="2026-12-28" variant="flush" savedToast />
                </div>
                <div className="pt-2 border-t border-border/60">
                    <Editable
                        type="textarea"
                        name="summary"
                        rows={2}
                        defaultValue="Cross-channel campaign assets (buttonless: Enter saves, Shift+Enter adds newline)"
                        variant="flush"
                        savedToast
                        block
                    />
                </div>
            </CardContent>
        </Card>
    );
}

interface DemoTaskRow {
    id: number;
    title: string;
    note: string;
    status: string;
    date: string;
}

const INITIAL_TASK_ROWS: DemoTaskRow[] = [
    { id: 301, title: 'Landing Page Hero', note: 'Explicit Check & X buttons', status: 'active', date: '2026-12-10' },
    { id: 302, title: 'Checkout API Sync', note: 'Press Esc to cancel edits', status: 'draft', date: '2026-12-14' },
    { id: 303, title: 'Mobile QA Review', note: 'Zero idle DOM overhead', status: 'paused', date: '2026-12-20' },
];

export function EditableTableDemo() {
    const [rows, setRows] = React.useState(INITIAL_TASK_ROWS);
    const updateCell = (id: number, field: keyof DemoTaskRow, val: string) => {
        setRows((prev) => prev.map((r) => (r.id === id ? { ...r, [field]: val } : r)));
    };

    return (
        <div className="w-full">
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Task (Default: Enter/Esc)</TableHead>
                        <TableHead>Note (actions)</TableHead>
                        <TableHead>Status (Select)</TableHead>
                        <TableHead>Schedule (Date)</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    {rows.map((row) => (
                        <TableRow key={row.id}>
                            <TableCell>
                                <Editable
                                    value={row.title}
                                    variant="flush"
                                    savedToast
                                    block
                                    onValueChange={(val) => updateCell(row.id, 'title', val)}
                                />
                            </TableCell>
                            <TableCell>
                                <Editable
                                    value={row.note}
                                    actions
                                    variant="flush"
                                    savedToast
                                    block
                                    onValueChange={(val) => updateCell(row.id, 'note', val)}
                                />
                            </TableCell>
                            <TableCell>
                                <Editable
                                    type="select"
                                    value={row.status}
                                    options={STATUS_OPTIONS}
                                    variant="flush"
                                    savedToast
                                    onValueChange={(val) => updateCell(row.id, 'status', val)}
                                />
                            </TableCell>
                            <TableCell>
                                <Editable
                                    type="date"
                                    value={row.date}
                                    variant="flush"
                                    savedToast
                                    onValueChange={(val) => updateCell(row.id, 'date', val)}
                                />
                            </TableCell>
                        </TableRow>
                    ))}
                </TableBody>
            </Table>
        </div>
    );
}

interface EditableMemberRow extends Record<string, unknown> {
    id: number;
    name: string;
    email: string;
    role: string;
}

const INITIAL_MEMBERS: EditableMemberRow[] = [
    { id: 1, name: 'Aulia Pratama', email: 'aulia@example.com', role: 'admin' },
    { id: 2, name: 'Bima Saputra', email: 'bima@example.org', role: 'editor' },
    { id: 3, name: 'Citra Wijaya', email: 'citra@example.net', role: 'viewer' },
    { id: 4, name: 'Dimas Nugroho', email: 'dimas@example.com', role: 'editor' },
    { id: 5, name: 'Eka Lestari', email: 'eka@example.org', role: 'admin' },
    { id: 6, name: 'Fajar Hidayat', email: 'fajar@example.com', role: 'viewer' },
];

export function EditableDataTableDemo() {
    const toast = useVibeToast();
    const [members, setMembers] = React.useState(INITIAL_MEMBERS);

    const handleCellSave = async (row: EditableMemberRow, key: string, nextVal: string) => {
        await new Promise((r) => setTimeout(r, 180));
        if (key === 'name' && nextVal.trim().length < 3) {
            throw new Error('Name must be at least 3 characters.');
        }
        if (key === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(nextVal)) {
            throw new Error('Invalid email address.');
        }
        setMembers((prev) => prev.map((m) => (m.id === row.id ? { ...m, [key]: nextVal } : m)));
        toast.success(`Row #${row.id} (${key}) updated to "${nextVal}"`);
    };

    const columns: Array<DataTableColumn<EditableMemberRow>> = [
        { key: 'id', title: 'ID', sortable: true, sortType: 'number', headerClassName: 'w-16' },
        {
            key: 'name',
            title: 'Name',
            sortable: true,
            editable: { type: 'text', block: true, onSave: handleCellSave },
        },
        {
            key: 'email',
            title: 'Email',
            sortable: true,
            editable: { type: 'email', block: true, onSave: handleCellSave },
        },
        {
            key: 'role',
            title: 'Role',
            editable: {
                type: 'select',
                options: [
                    { value: 'admin', label: 'Admin' },
                    { value: 'editor', label: 'Editor' },
                    { value: 'viewer', label: 'Viewer' },
                ],
                onSave: handleCellSave,
            },
        },
    ];

    return (
        <div className="w-full">
            <DataTable
                rows={members}
                columns={columns}
                defaultPerPage={5}
                perPageOptions={[5, 10]}
                searchPlaceholder="Filter members..."
            />
        </div>
    );
}

export function EditableLocalFormDemo() {
    const toast = useVibeToast();
    const [stagedPayload, setStagedPayload] = React.useState<string | null>(null);

    return (
        <div className="w-full max-w-xl space-y-3">
            <VibeForm
                autoSubmit={false}
                onSubmit={(e) => {
                    e.preventDefault();
                    const fd = new FormData(e.currentTarget);
                    const payload = Object.fromEntries(fd.entries());
                    setStagedPayload(JSON.stringify(payload));
                    toast.success(`Submitted form payload: ${payload.display_name ?? ''}`);
                }}
                className="flex flex-wrap items-center justify-center gap-3 w-full"
            >
                <Editable name="display_name" defaultValue="Edit locally, submit with button" variant="outline" />
                <Button type="submit">Save Batch Form</Button>
            </VibeForm>

            {stagedPayload ? (
                <div className="rounded-lg border border-border bg-muted/40 px-3 py-2 text-xs font-mono text-muted-foreground text-center">
                    FormData: <span className="text-foreground">{stagedPayload}</span>
                </div>
            ) : null}
        </div>
    );
}

export function EditableEventsDemo() {
    const [value, setValue] = React.useState('Monitor editable lifecycle callbacks');
    const [lastEvent, setLastEvent] = React.useState<{ event: string; value?: string; message?: string } | null>(null);

    return (
        <div className="w-full max-w-xl space-y-4">
            <div className="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-border bg-muted/40 px-3.5 py-2.5 text-xs font-mono text-muted-foreground">
                <span className="shrink-0 font-medium text-foreground/80">Last Dispatched Event:</span>
                <span className="truncate">{lastEvent ? JSON.stringify(lastEvent) : 'Waiting for interaction...'}</span>
            </div>

            <div className="rounded-xl border border-border bg-card/60 p-4 space-y-3">
                <Editable
                    label="Lifecycle Target (min:3)"
                    name="lifecycle_note"
                    value={value}
                    variant="outline"
                    actions
                    block
                    onEditStart={() => setLastEvent({ event: 'onEditStart', value })}
                    onCancel={() => setLastEvent({ event: 'onCancel', value })}
                    onError={(message) => setLastEvent({ event: 'onError', message })}
                    onSave={async (next) => {
                        if (next.trim().length < 3) {
                            throw new Error('Must be at least 3 characters.');
                        }
                    }}
                    onSaved={(savedVal) => setLastEvent({ event: 'onSaved', value: savedVal })}
                    onValueChange={setValue}
                />
            </div>
        </div>
    );
}
