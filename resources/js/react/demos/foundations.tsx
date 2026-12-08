import * as React from 'react';
import {
    AlertBanner,
    Badge,
    Button,
    ButtonGroup,
    Card,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
    Checkbox,
    FormActions,
    Input,
    Select,
    Separator,
    ShortcutModal,
    Textarea,
    VibeForm,
    normalizeInertiaError,
    useVibeShortcut,
    useVibeTheme,
    useVibeToast,
    type ShortcutItem,
} from '../index';

export function ThemingDemo() {
    const { mode, isDark, setMode } = useVibeTheme();

    return (
        <div className="space-y-4 w-full max-w-lg">
            <div className="flex flex-wrap items-center justify-between gap-3">
                <ButtonGroup>
                    {(['light', 'dark', 'system'] as const).map((m) => (
                        <Button
                            key={m}
                            size="sm"
                            variant={mode === m ? 'primary' : 'secondary'}
                            onClick={() => setMode(m)}
                            className="capitalize"
                        >
                            {m}
                        </Button>
                    ))}
                </ButtonGroup>
                <Badge variant={isDark ? 'secondary' : 'outline'} className="rounded-full font-mono">
                    {isDark ? 'dark active' : 'light active'}
                </Badge>
            </div>
            <AlertBanner variant="info" title="Dual Dark-Mode Sync">
                Toggles both <code className="font-mono">.dark</code> (Tailwind class strategy) and{' '}
                <code className="font-mono">meta[name="color-scheme"]</code> (Laravel Rust Tera shell).
            </AlertBanner>
        </div>
    );
}

export function TypographyDemo() {
    const [monoNums, setMonoNums] = React.useState(true);

    return (
        <div className="w-full max-w-2xl space-y-5">
            <div className="flex flex-wrap items-center justify-between gap-2">
                <div className="flex items-center gap-2">
                    <Badge variant="outline" size="sm" className="font-mono">Figtree</Badge>
                    <Badge variant="secondary" size="sm" className="font-mono">tabular-nums</Badge>
                </div>
                <Button
                    size="xs"
                    variant="secondary"
                    onClick={() => setMonoNums((v) => !v)}
                >
                    {monoNums ? 'Tabular Metrics: On' : 'Tabular Metrics: Off'}
                </Button>
            </div>

            <div className="space-y-3 rounded-xl border border-border bg-card p-5">
                <p className="text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                    Type Hierarchy
                </p>
                <h1 className="text-3xl font-bold tracking-tight text-foreground">
                    Build Faster with Vibe UI React
                </h1>
                <p className="text-base leading-relaxed text-muted-foreground">
                    Consistent tracking, line-height, and optical contrast across headings, forms, KPI figures, and editorial documentation.
                </p>
                <Separator />
                <div className="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-1">
                    <div>
                        <p className="text-xs text-muted-foreground">API Latency</p>
                        <p className={monoNums ? 'text-xl font-bold font-mono tabular-nums' : 'text-xl font-bold'}>
                            14.08 ms
                        </p>
                    </div>
                    <div>
                        <p className="text-xs text-muted-foreground">Monthly MRR</p>
                        <p className={monoNums ? 'text-xl font-bold font-mono tabular-nums' : 'text-xl font-bold'}>
                            Rp 48.250.000
                        </p>
                    </div>
                    <div>
                        <p className="text-xs text-muted-foreground">Inertia Route</p>
                        <code className="text-xs font-mono px-1.5 py-0.5 rounded bg-muted text-foreground">
                            /docs/react/typography
                        </code>
                    </div>
                </div>
            </div>
        </div>
    );
}

export function LayoutsDemo() {
    const [activeShell, setActiveShell] = React.useState<'sidebar' | 'topbar'>('sidebar');

    return (
        <div className="w-full space-y-4">
            <div className="flex items-center justify-between gap-3">
                <span className="text-xs font-medium text-muted-foreground">
                    Switch shell preview to inspect responsive navigation slots:
                </span>
                <ButtonGroup>
                    <Button
                        size="xs"
                        variant={activeShell === 'sidebar' ? 'primary' : 'secondary'}
                        onClick={() => setActiveShell('sidebar')}
                    >
                        SidebarLayout
                    </Button>
                    <Button
                        size="xs"
                        variant={activeShell === 'topbar' ? 'primary' : 'secondary'}
                        onClick={() => setActiveShell('topbar')}
                    >
                        TopbarLayout
                    </Button>
                </ButtonGroup>
            </div>

            {activeShell === 'sidebar' ? (
                <div className="rounded-xl border border-border overflow-hidden bg-background grid grid-cols-1 sm:grid-cols-4 min-h-48">
                    <div className="border-b sm:border-b-0 sm:border-r border-border bg-sidebar p-3 space-y-2">
                        <div className="text-xs font-bold tracking-tight">Vibe App</div>
                        <div className="space-y-1 text-xs">
                            <div className="px-2 py-1.5 rounded-md bg-primary text-primary-foreground font-medium">Overview</div>
                            <div className="px-2 py-1.5 rounded-md text-muted-foreground">Projects</div>
                            <div className="px-2 py-1.5 rounded-md text-muted-foreground">Settings</div>
                        </div>
                    </div>
                    <div className="sm:col-span-3 flex flex-col">
                        <div className="h-10 px-4 border-b border-border flex items-center justify-between text-xs text-muted-foreground">
                            <span>Sticky Header + Mobile Sheet Drawer</span>
                            <Badge size="sm" variant="outline">Inertia Link Ready</Badge>
                        </div>
                        <div className="p-4 text-xs text-muted-foreground">Main workspace slot</div>
                    </div>
                </div>
            ) : (
                <div className="rounded-xl border border-border overflow-hidden bg-background min-h-48 flex flex-col">
                    <div className="h-11 px-4 border-b border-border flex items-center justify-between">
                        <div className="flex items-center gap-4 text-xs">
                            <span className="font-bold">Vibe App</span>
                            <span className="px-2 py-1 rounded-md bg-muted font-medium">Overview</span>
                            <span className="text-muted-foreground">Billing</span>
                        </div>
                        <Badge size="sm" variant="secondary" className="rounded-full">v1.0</Badge>
                    </div>
                    <div className="p-4 text-xs text-muted-foreground flex-1">Centered max-w-7xl content container</div>
                </div>
            )}
        </div>
    );
}

export function ShortcutDemo() {
    const [open, setOpen] = React.useState(false);
    const [lastFired, setLastFired] = React.useState<string>('None yet — press Ctrl/Cmd + K');
    const [items, setItems] = React.useState<ShortcutItem[]>([
        { id: 'search', label: 'Quick search', combo: 'mod+k', group: 'Navigation' },
        { id: 'create', label: 'New invoice', combo: 'mod+shift+n', group: 'Actions' },
        { id: 'save', label: 'Save changes', combo: 'mod+s', group: 'Editor' },
    ]);

    useVibeShortcut(
        items.map((item) => ({
            id: item.id,
            keys: item.combo,
            action: () => setLastFired(`${item.label} (${item.combo})`),
        })),
    );

    return (
        <div className="w-full max-w-lg space-y-3">
            <div className="flex flex-wrap items-center gap-2">
                <Button size="sm" onClick={() => setOpen(true)}>
                    Open Shortcuts Modal
                </Button>
                <Badge variant="outline" className="font-mono text-xs">
                    Last: {lastFired}
                </Badge>
            </div>
            <ShortcutModal
                open={open}
                onOpenChange={setOpen}
                shortcuts={items}
                onChangeCombo={(id, nextCombo) =>
                    setItems((prev) => prev.map((it) => (it.id === id ? { ...it, combo: nextCombo } : it)))
                }
                onResetDefaults={() =>
                    setItems([
                        { id: 'search', label: 'Quick search', combo: 'mod+k', group: 'Navigation' },
                        { id: 'create', label: 'New invoice', combo: 'mod+shift+n', group: 'Actions' },
                        { id: 'save', label: 'Save changes', combo: 'mod+s', group: 'Editor' },
                    ])
                }
            />
        </div>
    );
}

export function FormDemo() {
    const toast = useVibeToast();
    const [email, setEmail] = React.useState('team@teknovate.id');
    const [role, setRole] = React.useState('maintainer');
    const [notes, setNotes] = React.useState('');
    const [agree, setAgree] = React.useState(true);
    const [processing, setProcessing] = React.useState(false);
    const [errors, setErrors] = React.useState<Record<string, string>>({});

    const handleSubmit = (event: React.FormEvent<HTMLFormElement>) => {
        event.preventDefault();
        const nextErrors: Record<string, string> = {};
        if (!email.includes('@')) nextErrors.email = 'Please enter a valid work email address.';
        if (notes.trim().length < 8) nextErrors.notes = 'Provide at least 8 characters describing your setup.';
        if (!agree) nextErrors.agree = 'You must accept the workspace terms.';

        if (Object.keys(nextErrors).length > 0) {
            setErrors(nextErrors);
            toast.error('Please fix the highlighted validation errors.');
            return;
        }

        setErrors({});
        setProcessing(true);
        window.setTimeout(() => {
            setProcessing(false);
            toast.success('Profile synced with Inertia/Axum handler.');
        }, 650);
    };

    return (
        <VibeForm errors={errors} processing={processing} onSubmit={handleSubmit} className="w-full max-w-lg mx-auto">
            <Card>
                <CardHeader>
                    <CardTitle>Rust Backend Integration</CardTitle>
                    <CardDescription>
                        Works directly with Inertia v3 useForm() data, setData, processing, and server validation errors.
                    </CardDescription>
                </CardHeader>
                <CardContent className="space-y-4">
                    <Input
                        name="email"
                        type="email"
                        label="Work Email"
                        required
                        value={email}
                        onChange={(e) => setEmail(e.currentTarget.value)}
                        error={normalizeInertiaError(errors, 'email')}
                    />
                    <Select
                        name="role"
                        label="Member Role"
                        value={role}
                        onValueChange={(v) => setRole(String(v))}
                        options={[
                            { value: 'owner', label: 'Owner' },
                            { value: 'maintainer', label: 'Maintainer' },
                            { value: 'viewer', label: 'Viewer' },
                        ]}
                    />
                    <Textarea
                        name="notes"
                        label="Notes"
                        autoResize
                        showCount
                        maxLength={160}
                        placeholder="Describe your Laravel Rust + Inertia v3 project..."
                        value={notes}
                        onChange={(e) => setNotes(e.currentTarget.value)}
                        error={normalizeInertiaError(errors, 'notes')}
                    />
                    <Checkbox
                        name="agree"
                        label="Send weekly changelog digests"
                        checked={agree}
                        onCheckedChange={setAgree}
                        error={normalizeInertiaError(errors, 'agree')}
                    />
                </CardContent>
                <CardFooter>
                    <FormActions className="w-full pt-0">
                        <Button
                            type="button"
                            variant="secondary"
                            onClick={() => {
                                setErrors({ email: 'Email already taken on backend (simulated 422).' });
                            }}
                        >
                            Simulate 422 Errors
                        </Button>
                        <Button type="submit" loading={processing ? 'Saving...' : false}>
                            Save Settings
                        </Button>
                    </FormActions>
                </CardFooter>
            </Card>
        </VibeForm>
    );
}
