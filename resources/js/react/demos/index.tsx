import * as React from 'react';
import type { ChartConfiguration } from 'chart.js/auto';
import {
    AlertBanner,
    Badge,
    Button,
    ButtonGroup,
    Card,
    CardAlert,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
    Checkbox,
    CheckboxGroup,
    Clipboard,
    FormActions,
    Input,
    Modal,
    Radio,
    RadioGroup,
    Select,
    Sheet,
    ShortcutModal,
    Switch,
    Table,
    TableBody,
    TableCell,
    TableEmpty,
    TableHead,
    TableHeader,
    TablePagination,
    TableRow,
    Tabs,
    TabsList,
    TabsPanel,
    TabsPanels,
    TabsTrigger,
    Textarea,
    VibeChart,
    VibeForm,
    normalizeInertiaError,
    useVibeAlert,
    useVibeShortcut,
    useVibeTheme,
    useVibeToast,
    type ShortcutItem,
    type VibeSelectOption,
} from '../index';

function ThemingDemo() {
    const { mode, isDark, setMode } = useVibeTheme();

    return (
        <div className="space-y-4 w-full max-w-lg">
            <div className="flex flex-wrap items-center justify-between gap-3">
                <ButtonGroup>
                    {(['light', 'dark', 'system'] as const).map((m) => (
                        <Button
                            key={m}
                            size="sm"
                            variant={mode === m ? 'primary' : 'outline'}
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

function LayoutsDemo() {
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
                        variant={activeShell === 'sidebar' ? 'primary' : 'outline'}
                        onClick={() => setActiveShell('sidebar')}
                    >
                        SidebarLayout
                    </Button>
                    <Button
                        size="xs"
                        variant={activeShell === 'topbar' ? 'primary' : 'outline'}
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

function ShortcutDemo() {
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

function FormDemo() {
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
                            variant="outline"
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

function ButtonVariantsDemo() {
    return (
        <div className="flex flex-wrap items-center gap-2.5">
            <Button variant="default">Default</Button>
            <Button variant="primary">Primary</Button>
            <Button variant="secondary">Secondary</Button>
            <Button variant="outline">Outline</Button>
            <Button variant="ghost">Ghost</Button>
            <Button variant="surface">Surface</Button>
            <Button variant="destructive">Destructive</Button>
            <Button variant="success">Success</Button>
            <Button variant="warning">Warning</Button>
            <Button variant="info">Info</Button>
            <Button variant="link">Link</Button>
            <Button variant="primary" className="rounded-full">Rounded Full</Button>
        </div>
    );
}

function ButtonStatesDemo() {
    const [loading, setLoading] = React.useState(false);

    return (
        <div className="flex flex-wrap items-center gap-3">
            <Button
                loading={loading ? 'Deploying...' : false}
                onClick={() => {
                    setLoading(true);
                    window.setTimeout(() => setLoading(false), 1200);
                }}
            >
                Trigger Loading
            </Button>
            <Button disabled>Disabled</Button>
            <ButtonGroup>
                <Button variant="ghost" size="sm">Day</Button>
                <Button variant="ghost" size="sm">Week</Button>
                <Button variant="primary" size="sm">Month</Button>
            </ButtonGroup>
        </div>
    );
}

function ButtonSizesDemo() {
    return (
        <div className="space-y-4">
            <div className="flex flex-wrap items-center gap-2.5">
                <Button size="xs">Extra Small (xs)</Button>
                <Button size="sm">Small (sm)</Button>
                <Button size="md">Medium (md)</Button>
                <Button size="lg">Large (lg)</Button>
                <Button size="xl">Extra Large (xl)</Button>
            </div>
            <div className="flex flex-wrap items-center gap-2.5">
                {(['icon-xs', 'icon-sm', 'icon-md', 'icon-lg', 'icon-xl'] as const).map((iconSize) => (
                    <Button key={iconSize} size={iconSize} variant="outline" aria-label={iconSize}>
                        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                    </Button>
                ))}
            </div>
        </div>
    );
}

function BadgeDemo() {
    return (
        <div className="space-y-3">
            <div className="flex flex-wrap items-center gap-2">
                <Badge variant="default">Default</Badge>
                <Badge variant="secondary">Secondary</Badge>
                <Badge variant="outline">Outline</Badge>
                <Badge variant="ghost">Ghost</Badge>
                <Badge variant="success">Success</Badge>
                <Badge variant="warning">Warning</Badge>
                <Badge variant="destructive">Destructive</Badge>
                <Badge variant="info">Info</Badge>
            </div>
            <div className="flex flex-wrap items-center gap-2">
                <Badge variant="secondary" className="rounded-full">Pill Badge</Badge>
                <Badge variant="success" dot dotPulse className="rounded-full">Operational</Badge>
                <Badge variant="warning" dot className="rounded-full">Degraded</Badge>
                <Badge variant="primary" size="xs">XS</Badge>
                <Badge variant="primary" size="lg">LG</Badge>
            </div>
        </div>
    );
}

function CardDemo() {
    return (
        <Card className="w-full max-w-md">
            <CardHeader>
                <CardTitle>Axum + Inertia Telemetry</CardTitle>
                <CardDescription>Realtime worker throughput and build status.</CardDescription>
            </CardHeader>
            <CardContent className="space-y-3">
                <CardAlert variant="success">
                    All Rust SSR workers are healthy across 4 regions.
                </CardAlert>
                <p className="text-xs text-muted-foreground leading-relaxed">
                    Cards compose CardHeader, CardContent, CardAlert, and CardFooter using shared Tailwind v4 tokens.
                </p>
            </CardContent>
            <CardFooter className="justify-between">
                <Badge variant="outline" size="sm">Updated 2m ago</Badge>
                <Button size="xs">View Logs</Button>
            </CardFooter>
        </Card>
    );
}

function ClipboardDemo() {
    return (
        <div className="w-full max-w-md space-y-4">
            <Clipboard
                label="NPM Install Command"
                variant="code"
                value="npm install vibeui"
                prefix="$"
            />
            <Clipboard
                label="Production Webhook Secret"
                description="Click eye icon to inspect before copying."
                masked
                value="whsec_9a8f7e6d5c4b3a2f1e0d9c8b7a6f"
            />
        </div>
    );
}

function InputDemo() {
    const [val, setVal] = React.useState('');

    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full">
            <Input
                label="Workspace Domain"
                prefix="https://"
                suffix=".teknovate.id"
                placeholder="acme"
                value={val}
                onChange={(e) => setVal(e.currentTarget.value)}
                info="Subdomain for your React frontend."
            />
            <Input
                label="API Password"
                type="password"
                viewable
                defaultValue="vibe-react-secret"
            />
            <Input
                label="Filled Variant"
                variant="filled"
                placeholder="Search components..."
            />
            <Input
                label="Validation Error"
                defaultValue="invalid-handle"
                error="Handle contains unsupported characters."
            />
        </div>
    );
}

function InputSizesDemo() {
    return (
        <div className="w-full max-w-md space-y-3">
            <Input size="xs" placeholder="Extra small (xs)" />
            <Input size="sm" placeholder="Small (sm)" />
            <Input size="md" placeholder="Medium (md - default)" />
            <Input size="lg" placeholder="Large (lg)" />
            <Input size="xl" placeholder="Extra large (xl)" />
        </div>
    );
}

function TextareaDemo() {
    const [bio, setBio] = React.useState('Shipping fast UI with React 19 and Vibe CSS tokens.');

    return (
        <div className="w-full max-w-lg space-y-4">
            <Textarea
                label="Release Notes"
                description="Automatically grows as you type using CSS field-sizing with scrollHeight fallback."
                autoResize
                showCount
                maxLength={180}
                value={bio}
                onChange={(e) => setBio(e.currentTarget.value)}
            />
        </div>
    );
}

const FRAMEWORKS: VibeSelectOption[] = [
    { value: 'laravel-rust', label: 'Laravel Rust + Inertia v3', description: 'Axum backend + React 19' },
    { value: 'nextjs', label: 'Next.js App Router', description: 'React Server Components' },
    { value: 'vite-react', label: 'Vite Plus + React', description: 'Single-page application' },
    { value: 'astro', label: 'Astro Islands', description: 'Static-first hydration' },
];

function SelectDemo() {
    const [single, setSingle] = React.useState<string>('laravel-rust');
    const [multi, setMulti] = React.useState<string[]>(['laravel-rust', 'vite-react']);

    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full">
            <Select
                label="Target Runtime (Searchable)"
                searchable
                clearable
                options={FRAMEWORKS}
                value={single}
                onValueChange={(v) => setSingle(String(v))}
            />
            <Select
                label="Supported Packages (Multiple)"
                multiple
                searchable
                clearable
                options={FRAMEWORKS}
                value={multi}
                onValueChange={(v) => setMulti(Array.isArray(v) ? v : [v])}
            />
        </div>
    );
}

function CheckboxDemo() {
    const [a, setA] = React.useState(true);
    const [b, setB] = React.useState(false);

    return (
        <div className="space-y-5 w-full max-w-lg">
            <CheckboxGroup legend="Capabilities">
                <Checkbox
                    label="Select all telemetry streams"
                    indeterminate={a !== b}
                    checked={a && b}
                    onCheckedChange={(next) => {
                        setA(next);
                        setB(next);
                    }}
                />
                <Checkbox label="Real-time WebSockets" checked={a} onCheckedChange={setA} />
                <Checkbox label="Audit log streaming" checked={b} onCheckedChange={setB} />
            </CheckboxGroup>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <Checkbox
                    card
                    defaultChecked
                    variant="primary"
                    label="React TSX Source"
                    description="Copy editable components directly."
                />
                <Checkbox
                    card
                    variant="success"
                    label="Tailwind v4 Tokens"
                    description="Uses shared OKLCH color variables."
                />
            </div>
        </div>
    );
}

function RadioDemo() {
    const [tier, setTier] = React.useState('pro');

    return (
        <div className="space-y-4 w-full max-w-lg">
            <RadioGroup
                legend={`Selected Plan: ${tier}`}
                value={tier}
                onValueChange={setTier}
                className="w-full"
            >
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <Radio card value="starter" label="Starter" description="Personal Rust & React side projects." />
                    <Radio card value="pro" variant="primary" label="Pro Team" description="Production workspaces with SSO." />
                </div>
            </RadioGroup>
        </div>
    );
}

function SwitchDemo() {
    const [enabled, setEnabled] = React.useState(true);

    return (
        <div className="space-y-3 w-full max-w-md">
            <Switch
                label="Strict TypeScript Mode"
                description="Enforce zero implicit any across React components."
                checked={enabled}
                onCheckedChange={setEnabled}
            />
            <Switch
                label="Auto-sync Theme Tokens"
                variant="success"
                labelPlacement="justify"
                defaultChecked
            />
        </div>
    );
}

function ModalDemo() {
    const [open, setOpen] = React.useState(false);
    const [lockedOpen, setLockedOpen] = React.useState(false);

    return (
        <div className="flex flex-wrap gap-2.5">
            <Button size="sm" onClick={() => setOpen(true)}>
                Open Modal
            </Button>
            <Button size="sm" variant="outline" onClick={() => setLockedOpen(true)}>
                Non-Dismissible Modal
            </Button>

            <Modal
                open={open}
                onOpenChange={setOpen}
                title="Deploy to Production"
                description="Review your Rust + React release artifact before shipping."
                footer={
                    <>
                        <Button variant="secondary" size="sm" onClick={() => setOpen(false)}>Cancel</Button>
                        <Button size="sm" onClick={() => setOpen(false)}>Confirm Deploy</Button>
                    </>
                }
            >
                <p className="text-muted-foreground leading-relaxed">
                    Built on the native HTML <code className="font-mono">&lt;dialog&gt;</code> Top Layer with Escape handling and light dismiss.
                </p>
            </Modal>

            <Modal
                open={lockedOpen}
                onOpenChange={setLockedOpen}
                dismissible={false}
                showClose={false}
                size="sm"
                title="Required Action"
                description="Click outside or press Escape to test gentle shake feedback."
                footer={<Button size="sm" onClick={() => setLockedOpen(false)}>Acknowledge</Button>}
            >
                <p className="text-xs text-muted-foreground">Explicit confirmation is required to proceed.</p>
            </Modal>
        </div>
    );
}

function SheetDemo() {
    const [position, setPosition] = React.useState<'right' | 'left' | 'top' | 'bottom' | null>(null);

    return (
        <div className="flex flex-wrap gap-2">
            {(['right', 'left', 'top', 'bottom'] as const).map((pos) => (
                <Button key={pos} variant="outline" size="sm" onClick={() => setPosition(pos)} className="capitalize">
                    Open {pos} Sheet
                </Button>
            ))}

            <Sheet
                open={position !== null}
                onOpenChange={(next) => !next && setPosition(null)}
                position={position ?? 'right'}
                title={`Slide-over (${position ?? 'right'})`}
                description="Uses native dialog top layer without manual z-index conflicts."
                footer={<Button size="sm" onClick={() => setPosition(null)}>Done</Button>}
            >
                <p className="text-sm text-muted-foreground">
                    Ideal for inspection drawers, mobile navigation menus, and quick filters in Inertia apps.
                </p>
            </Sheet>
        </div>
    );
}

function TabsDemo() {
    const [tab, setTab] = React.useState('overview');

    return (
        <div className="w-full space-y-5">
            <Tabs value={tab} onValueChange={setTab} variant="pill">
                <TabsList>
                    <TabsTrigger value="overview">Overview</TabsTrigger>
                    <TabsTrigger value="tokens">Design Tokens</TabsTrigger>
                    <TabsTrigger value="inertia">Inertia Adapter</TabsTrigger>
                </TabsList>
                <TabsPanels>
                    <TabsPanel value="overview" className="rounded-xl border border-border p-4 text-xs text-muted-foreground">
                        Keyboard accessible with ArrowRight / ArrowLeft / Home / End navigation.
                    </TabsPanel>
                    <TabsPanel value="tokens" className="rounded-xl border border-border p-4 text-xs text-muted-foreground">
                        Reuses OKLCH tokens from <code className="font-mono">resources/css/vibe/app.css</code>.
                    </TabsPanel>
                    <TabsPanel value="inertia" className="rounded-xl border border-border p-4 text-xs text-muted-foreground">
                        Zero PHP or Livewire coupling; drops cleanly into Vite Plus React setups.
                    </TabsPanel>
                </TabsPanels>
            </Tabs>

            <Tabs defaultValue="general" variant="underline">
                <TabsList>
                    <TabsTrigger value="general">General</TabsTrigger>
                    <TabsTrigger value="security">Security</TabsTrigger>
                </TabsList>
                <TabsPanels>
                    <TabsPanel value="general" className="pt-2 text-xs text-muted-foreground">
                        Underline tab variant follows clean border contrast without relying on color alone.
                    </TabsPanel>
                    <TabsPanel value="security" className="pt-2 text-xs text-muted-foreground">
                        Configure CSP headers and API tokens here.
                    </TabsPanel>
                </TabsPanels>
            </Tabs>
        </div>
    );
}

function AlertDemo() {
    const { alert, confirm } = useVibeAlert();
    const toast = useVibeToast();

    return (
        <div className="w-full space-y-4">
            <div className="flex flex-wrap gap-2">
                <Button
                    size="sm"
                    variant="info"
                    onClick={() => alert({ type: 'info', title: 'Sync Started', message: 'Indexing repository metadata.' })}
                >
                    Info Alert
                </Button>
                <Button
                    size="sm"
                    variant="success"
                    onClick={() => alert({ type: 'success', title: 'Build Passed', message: 'TypeScript check completed with 0 errors.' })}
                >
                    Success Alert
                </Button>
                <Button
                    size="sm"
                    variant="destructive"
                    onClick={async () => {
                        const ok = await confirm({
                            title: 'Revoke API Key?',
                            message: 'Connected Rust workers using this token will lose access immediately.',
                            confirmText: 'Revoke Key',
                        });
                        toast.info(ok ? 'User confirmed revocation.' : 'Action cancelled.');
                    }}
                >
                    Async Confirm Dialog
                </Button>
            </div>

            <AlertBanner variant="warning" title="Inline Callout">
                Use <code className="font-mono">AlertBanner</code> for persistent inline page banners alongside modal alerts.
            </AlertBanner>
        </div>
    );
}

function ToastDemo() {
    const { success, error, warning, info } = useVibeToast();

    return (
        <div className="flex flex-wrap gap-2">
            <Button size="sm" variant="success" onClick={() => success('Record persisted to PostgreSQL.', 'Saved')}>
                Success Toast
            </Button>
            <Button size="sm" variant="destructive" onClick={() => error('Axum endpoint returned HTTP 500.', 'Request Failed')}>
                Error Toast
            </Button>
            <Button size="sm" variant="warning" onClick={() => warning('Rate limit reaches 90% capacity.', 'Heads up')}>
                Warning Toast
            </Button>
            <Button size="sm" variant="info" onClick={() => info('Hovering over a toast pauses auto-dismiss.')}>
                Info Toast
            </Button>
        </div>
    );
}

const SAMPLE_ROWS = Array.from({ length: 8 }, (_, i) => ({
    id: `svc-${i + 1}`,
    service: ['auth-worker', 'billing-api', 'pdf-renderer', 'edge-proxy', 'mail-queue', 'search-indexer', 'webhook-fanout', 'metrics-ingest'][i],
    runtime: i % 2 === 0 ? 'Rust / Axum' : 'React / Vite',
    latency: `${12 + i * 7} ms`,
    status: i === 5 ? 'Degraded' : 'Healthy',
}));

function TableDemo() {
    const [page, setPage] = React.useState(1);
    const [showEmpty, setShowEmpty] = React.useState(false);
    const pageSize = 4;
    const totalPages = Math.ceil(SAMPLE_ROWS.length / pageSize);
    const rows = showEmpty ? [] : SAMPLE_ROWS.slice((page - 1) * pageSize, page * pageSize);

    return (
        <div className="w-full space-y-3">
            <div className="flex justify-end">
                <Button size="xs" variant="outline" onClick={() => setShowEmpty((prev) => !prev)}>
                    {showEmpty ? 'Restore Sample Rows' : 'Preview Empty State'}
                </Button>
            </div>
            <Table variant="striped" caption="Active microservices telemetry">
                <TableHeader>
                    <TableRow>
                        <TableHead>Service</TableHead>
                        <TableHead>Runtime</TableHead>
                        <TableHead>P95 Latency</TableHead>
                        <TableHead>Status</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    {rows.length === 0 ? (
                        <TableEmpty colSpan={4} />
                    ) : (
                        rows.map((row) => (
                            <TableRow key={row.id}>
                                <TableCell className="font-mono text-xs">{row.service}</TableCell>
                                <TableCell>{row.runtime}</TableCell>
                                <TableCell className="font-mono text-xs">{row.latency}</TableCell>
                                <TableCell>
                                    <Badge size="sm" variant={row.status === 'Healthy' ? 'success' : 'warning'} dot className="rounded-full">
                                        {row.status}
                                    </Badge>
                                </TableCell>
                            </TableRow>
                        ))
                    )}
                </TableBody>
            </Table>
            {!showEmpty ? (
                <TablePagination
                    page={page}
                    totalPages={totalPages}
                    totalItems={SAMPLE_ROWS.length}
                    onPageChange={setPage}
                />
            ) : null}
        </div>
    );
}

const BAR_CONFIG: ChartConfiguration<'bar'> = {
    type: 'bar',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [
            { label: 'Rust API', data: [42, 58, 64, 79, 86, 95] },
            { label: 'React SSR', data: [28, 41, 49, 55, 67, 74] },
        ],
    },
    options: { responsive: true, maintainAspectRatio: false },
};

const LINE_CONFIG: ChartConfiguration<'line'> = {
    type: 'line',
    data: {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        datasets: [
            { label: 'Throughput (req/s)', data: [1200, 1480, 1390, 1720, 1950, 1610, 2100], tension: 0.35 },
        ],
    },
    options: { responsive: true, maintainAspectRatio: false },
};

const DOUGHNUT_CONFIG: ChartConfiguration<'doughnut'> = {
    type: 'doughnut',
    data: {
        labels: ['Compute', 'Storage', 'Bandwidth', 'Edge'],
        datasets: [{ label: 'Spend', data: [45, 25, 18, 12] }],
    },
    options: { responsive: true, maintainAspectRatio: false },
};

export const REACT_DEMO_REGISTRY: Record<string, React.ComponentType> = {
    'theming-demo': ThemingDemo,
    'layouts-demo': LayoutsDemo,
    'shortcut-demo': ShortcutDemo,
    'form-demo': FormDemo,
    'button-variants': ButtonVariantsDemo,
    'button-states': ButtonStatesDemo,
    'button-sizes': ButtonSizesDemo,
    'badge-demo': BadgeDemo,
    'card-demo': CardDemo,
    'clipboard-demo': ClipboardDemo,
    'input-demo': InputDemo,
    'input-sizes': InputSizesDemo,
    'textarea-demo': TextareaDemo,
    'select-demo': SelectDemo,
    'checkbox-demo': CheckboxDemo,
    'radio-demo': RadioDemo,
    'switch-demo': SwitchDemo,
    'modal-demo': ModalDemo,
    'sheet-demo': SheetDemo,
    'tabs-demo': TabsDemo,
    'alert-demo': AlertDemo,
    'toast-demo': ToastDemo,
    'table-demo': TableDemo,
    'chart-bar': () => <VibeChart config={BAR_CONFIG} height={260} ariaLabel="Monthly API requests bar chart" />,
    'chart-line': () => <VibeChart config={LINE_CONFIG} height={260} ariaLabel="Weekly throughput line chart" />,
    'chart-doughnut': () => <VibeChart config={DOUGHNUT_CONFIG} height={260} ariaLabel="Infrastructure spend doughnut chart" />,
};
