import * as React from 'react';
import {
    Badge,
    Breadcrumb,
    BreadcrumbItem,
    Button,
    ButtonDelete,
    ButtonEdit,
    ButtonGroup,
    ButtonShow,
    Header,
    HeaderActions,
    HeaderHeading,
    HeaderSubheading,
    Nav,
    NavGroup,
    NavHistory,
    NavItem,
    NavLabel,
    NavPinned,
    Show,
    ShowEach,
    ShowList,
    ShowModal,
    ShowProvider,
    Swipe,
    useVibeToast,
    type BreadcrumbSeparatorType,
    type HeaderVariant,
    type NavVariant,
    type ShowFieldItem,
} from '../index';

function PlusIcon() {
    return (
        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <path d="M12 5v14M5 12h14" />
        </svg>
    );
}

function ArrowUpIcon() {
    return (
        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <path d="m18 15-6-6-6 6" />
        </svg>
    );
}

function DownloadIcon() {
    return (
        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
            <polyline points="7 10 12 15 17 10" />
            <line x1="12" y1="15" x2="12" y2="3" />
        </svg>
    );
}

function ArrowRightIcon() {
    return (
        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <path d="M5 12h14" />
            <path d="m12 5 7 7-7 7" />
        </svg>
    );
}

/* -------------------------------------------------------------------------- */
/* Button Demos                                                               */
/* -------------------------------------------------------------------------- */

export function ButtonOverviewDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Button variant="primary">Button</Button>
            <Button variant="secondary">Secondary</Button>
            <Button variant="secondary" size="icon-md" aria-label="Scroll to top">
                <ArrowUpIcon />
            </Button>
        </div>
    );
}

export function ButtonVariantsDemo() {
    return (
        <div className="w-full max-w-2xl space-y-5">
            <div className="space-y-2.5">
                <p className="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                    Core Variants
                </p>
                <div className="flex flex-wrap items-center justify-center gap-2.5">
                    <Button variant="default">Default</Button>
                    <Button variant="primary">Primary</Button>
                    <Button variant="secondary">Secondary</Button>
                    <Button variant="outline">Outline</Button>
                    <Button variant="ghost">Ghost</Button>
                    <Button variant="surface">Surface</Button>
                    <Button variant="link">Link</Button>
                    <Button variant="tab">Tab</Button>
                    <Button variant="plain">Plain</Button>
                    <Button variant="unstyled">Unstyled</Button>
                </div>
            </div>

            <div className="border-t border-border/60 pt-4 space-y-2.5">
                <p className="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                    Semantic Variants
                </p>
                <div className="flex flex-wrap items-center justify-center gap-2.5">
                    <Button variant="destructive">Destructive</Button>
                    <Button variant="danger">Danger</Button>
                    <Button variant="success">Success</Button>
                    <Button variant="warning">Warning</Button>
                    <Button variant="info">Info</Button>
                </div>
            </div>
        </div>
    );
}

export function ButtonSizesDemo() {
    return (
        <div className="space-y-3">
            <div className="flex flex-wrap items-center justify-center gap-2.5">
                <Button size="xs">Extra Small (xs)</Button>
                <Button size="sm">Small (sm)</Button>
                <Button size="md">Medium (md)</Button>
                <Button size="lg">Large (lg)</Button>
                <Button size="xl">Extra Large (xl)</Button>
            </div>
            <div className="flex flex-wrap items-center justify-center gap-2.5">
                {(['icon-xs', 'icon-sm', 'icon-md', 'icon-lg', 'icon-xl'] as const).map((sz) => (
                    <Button key={sz} size={sz} variant="secondary" aria-label={sz}><PlusIcon /></Button>
                ))}
            </div>
        </div>
    );
}

export function ButtonIconsDemo() {
    return (
        <div className="w-full max-w-2xl space-y-5">
            <div className="flex flex-wrap items-center justify-center gap-3">
                <Button variant="primary">
                    <DownloadIcon />
                    <span>Download</span>
                </Button>
                <Button variant="secondary">
                    <span>Continue</span>
                    <ArrowRightIcon />
                </Button>
                {(['icon-xs', 'icon-sm', 'icon-md', 'icon-lg', 'icon-xl'] as const).map((sz) => (
                    <Button key={sz} size={sz} variant="secondary" aria-label={sz}>
                        <PlusIcon />
                    </Button>
                ))}
            </div>
            <div className="border-t border-border/60 pt-4 flex flex-wrap items-center justify-center gap-3">
                <Button variant="secondary" className="flex-col min-w-24">
                    <DownloadIcon />
                    <span className="text-xs">Upload File</span>
                </Button>
                <Button variant="primary" className="flex-col min-w-24">
                    <ArrowUpIcon />
                    <span className="text-xs">Deploy App</span>
                </Button>
            </div>
        </div>
    );
}

export function ButtonPillDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Button variant="primary" className="rounded-full">Get Started</Button>
            <Button variant="secondary" className="rounded-full">Learn More</Button>
            <Button variant="surface" className="rounded-full">Filter Tag</Button>
            <Button variant="secondary" size="icon-md" className="rounded-full" aria-label="Add">
                <PlusIcon />
            </Button>
        </div>
    );
}

export function ButtonLoadingDemo() {
    const [isProcessing, setIsProcessing] = React.useState(false);

    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Button loading variant="primary">Saving...</Button>
            <Button loading="Deploying..." variant="secondary">Deploy App</Button>
            <Button loading variant="secondary" size="icon-md" aria-label="Loading spinner" />
            <Button
                variant="primary"
                loading={isProcessing ? 'Deploying...' : false}
                onClick={() => {
                    setIsProcessing(true);
                    window.setTimeout(() => setIsProcessing(false), 1800);
                }}
            >
                Click to Deploy
            </Button>
        </div>
    );
}

export function ButtonAnimationsDemo() {
    const [active, setActive] = React.useState<'pop' | 'shake' | 'wobble' | null>(null);
    const replay = (anim: 'pop' | 'shake' | 'wobble') => {
        setActive(null);
        window.requestAnimationFrame(() => setActive(anim));
    };

    return (
        <div className="w-full max-w-2xl space-y-5">
            <div className="space-y-2.5">
                <p className="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                    Click to Replay / Continuous Pulse
                </p>
                <div className="flex flex-wrap items-center justify-center gap-3">
                    <Button variant="primary" pulse>Continuous Pulse</Button>
                    <Button variant="secondary" animation={active === 'pop' ? 'pop' : false} onClick={() => replay('pop')}>
                        Click Pop
                    </Button>
                    <Button variant="destructive" animation={active === 'shake' ? 'shake' : false} onClick={() => replay('shake')}>
                        Click Shake
                    </Button>
                    <Button variant="warning" animation={active === 'wobble' ? 'wobble' : false} onClick={() => replay('wobble')}>
                        Click Wobble
                    </Button>
                </div>
            </div>

            <div className="border-t border-border/60 pt-4 space-y-2.5">
                <p className="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                    Disabled &amp; Native Form Types
                </p>
                <div className="flex flex-wrap items-center justify-center gap-3">
                    <Button disabled variant="primary">Disabled Primary</Button>
                    <Button disabled variant="secondary">Disabled Secondary</Button>
                    <Button type="submit" variant="primary">Submit Form</Button>
                    <Button type="reset" variant="secondary">Reset Form</Button>
                </div>
            </div>
        </div>
    );
}

export function ButtonLinksStatesDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Button href="/docs/react" variant="primary">Dashboard Link</Button>
            <Button href="#as-link" variant="secondary">Jump Anchor</Button>
            <Button href="/docs/react/installation" variant="link">Text Hyperlink</Button>
        </div>
    );
}

export function ButtonGroupDemo() {
    const [period, setPeriod] = React.useState<'day' | 'week' | 'month'>('week');

    return (
        <div className="w-full max-w-2xl space-y-5">
            <div className="flex flex-wrap items-center justify-center gap-4">
                <ButtonGroup variant="attached">
                    {(['day', 'week', 'month'] as const).map((item) => (
                        <Button
                            key={item}
                            variant={period === item ? 'primary' : 'secondary'}
                            className="capitalize"
                            onClick={() => setPeriod(item)}
                        >
                            {item}
                        </Button>
                    ))}
                </ButtonGroup>

                <ButtonGroup variant="surface" size="md">
                    <Button variant="secondary">Active</Button>
                    <Button variant="ghost">Pending</Button>
                </ButtonGroup>

                <ButtonGroup variant="attached" className="rounded-full">
                    <Button variant="secondary">Prev</Button>
                    <Button variant="primary">Next</Button>
                </ButtonGroup>
            </div>

            <div className="border-t border-border/60 pt-4 flex flex-wrap items-center justify-center gap-6">
                <ButtonGroup orientation="vertical" variant="attached" className="w-40">
                    <Button variant="default">Overview</Button>
                    <Button variant="default">Reports</Button>
                    <Button variant="default">Settings</Button>
                </ButtonGroup>
            </div>
        </div>
    );
}

export function ButtonResourceActionsDemo() {
    const toast = useVibeToast();

    return (
        <div className="w-full max-w-lg rounded-xl border border-border bg-card p-4 flex flex-wrap items-center justify-between gap-3">
            <div className="space-y-0.5">
                <p className="text-sm font-semibold text-foreground">edge_prod_token_94</p>
                <p className="text-xs text-muted-foreground">Hover or click CRUD action controls with async spinners and modal confirmation.</p>
            </div>
            <div className="flex items-center gap-1.5">
                <ButtonShow
                    size="sm"
                    variant="secondary"
                    onLoad={async () => {
                        await new Promise((r) => setTimeout(r, 450));
                        toast.info('Fetched key audit trail (Show action).');
                    }}
                />
                <ButtonEdit
                    size="sm"
                    variant="secondary"
                    onLoad={async () => {
                        await new Promise((r) => setTimeout(r, 450));
                        toast.info('Opened key permissions drawer (Edit action).');
                    }}
                >
                    Edit
                </ButtonEdit>
                <ButtonDelete
                    size="sm"
                    variant="secondary"
                    confirm
                    confirmTitle="Revoke API token?"
                    confirmMessage="Requests authenticating with edge_prod_token_94 will immediately fail."
                    confirmText="Revoke Token"
                    onConfirm={async () => {
                        await new Promise((r) => setTimeout(r, 500));
                        toast.success('API token revoked safely.');
                    }}
                />
            </div>
        </div>
    );
}

/* -------------------------------------------------------------------------- */
/* Swipe Demos                                                                */
/* -------------------------------------------------------------------------- */

export function SwipeOverviewDemo() {
    const [loading, setLoading] = React.useState(false);

    return (
        <div className="w-full max-w-sm space-y-3">
            <Swipe
                label="Slide to deploy release"
                confirmedLabel="Release Dispatched"
                loadingLabel="Deploying..."
                loading={loading}
                autoReset
                onConfirm={() => {
                    setLoading(true);
                    window.setTimeout(() => setLoading(false), 1100);
                }}
            />
        </div>
    );
}

export function SwipeVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 w-full max-w-2xl">
            <Swipe variant="primary" label="Primary confirm" />
            <Swipe variant="success" label="Approve payout" />
            <Swipe variant="destructive" label="Slide to delete" />
            <Swipe variant="warning" label="Force restart" />
        </div>
    );
}

export function SwipeSizesDemo() {
    return (
        <div className="space-y-3 w-full max-w-md">
            {(['xs', 'sm', 'md', 'lg', 'xl'] as const).map((sz) => (
                <Swipe key={sz} size={sz} label={`Slide size ${sz}`} />
            ))}
        </div>
    );
}

export function SwipeAsyncDemo() {
    const toast = useVibeToast();

    return (
        <div className="space-y-4 w-full max-w-md">
            <Swipe
                variant="destructive"
                label="Slide to purge Redis cache"
                loadingLabel="Purging keys..."
                confirmedLabel="Cache Cleared"
                threshold={0.8}
                autoReset={1400}
                onConfirm={async () => {
                    await new Promise((r) => setTimeout(r, 700));
                    toast.success('Production cache cleared asynchronously.');
                }}
            />
            <Swipe label="Locked Swipe Track" disabled />
        </div>
    );
}

export function SwipeFormResetDemo() {
    const toast = useVibeToast();
    const [resetCount, setResetCount] = React.useState(0);
    const [swipeKey, setSwipeKey] = React.useState(0);

    return (
        <div className="space-y-4 w-full max-w-md">
            <form
                onSubmit={(e) => {
                    e.preventDefault();
                    const val = new FormData(e.currentTarget).get('authorize_transfer');
                    toast.success(`Form submitted with authorize_transfer="${String(val)}"`);
                }}
                className="space-y-3"
            >
                <Swipe
                    key={swipeKey}
                    name="authorize_transfer"
                    value="approved"
                    type="submit"
                    variant="success"
                    className="rounded-full"
                    label="Pill Submit · Release Funds"
                    confirmedLabel="Transfer Submitted"
                    autoReset={2200}
                    onReset={() => setResetCount((c) => c + 1)}
                />
            </form>
            <div className="flex flex-wrap items-center justify-between gap-2 text-xs text-muted-foreground">
                <Button size="xs" variant="secondary" onClick={() => setSwipeKey((k) => k + 1)}>
                    Reset Swipe Manually
                </Button>
                <Swipe label="Read-only preview track" readOnly size="xs" className="max-w-52" />
            </div>
            {resetCount > 0 ? (
                <p className="text-xs text-muted-foreground">Triggered <code className="font-mono">onReset</code> ({resetCount}x).</p>
            ) : null}
        </div>
    );
}

/* -------------------------------------------------------------------------- */
/* Show Demos                                                                 */
/* -------------------------------------------------------------------------- */

const INSPECT_FIELDS: ShowFieldItem[] = [
    { label: 'Service ID', value: 'svc_axum_prod_01', mono: true },
    { label: 'Status', value: 'Healthy', badge: true },
    { label: 'Region', value: 'ap-southeast-1 (Singapore)' },
    { label: 'Endpoint', value: 'https://edge.teknovate.id/api/v1', fullWidth: true, mono: true },
];

export function ShowOverviewDemo() {
    const [open, setOpen] = React.useState(false);

    return (
        <div className="w-full max-w-lg space-y-4">
            <ShowList fields={INSPECT_FIELDS} className="rounded-xl border border-border bg-card p-4" />
            <div className="flex justify-center">
                <Button variant="primary" onClick={() => setOpen(true)}>
                    Open ShowModal Inspector
                </Button>
            </div>
            <ShowModal
                open={open}
                onOpenChange={setOpen}
                title="Service Record Details"
                description="Structured read-only detail drawer inside a Top-Layer modal."
                fields={INSPECT_FIELDS}
            />
        </div>
    );
}

export function ShowProviderLoopDemo() {
    const tenantRecord = {
        name: 'Teknovate Cloud Enterprise',
        mrr: 1490,
        active: true,
        deployedAt: '2026-12-01T09:30:00Z',
        nodes: [
            { id: 'sg-edge-01', latency: '9ms' },
            { id: 'tyo-edge-02', latency: '14ms' },
        ],
    };

    return (
        <div className="w-full max-w-lg rounded-xl border border-border bg-card p-4 space-y-3 text-sm">
            <ShowProvider data={tenantRecord}>
                <div className="grid grid-cols-2 gap-3">
                    <div>
                        <span className="text-[11px] font-semibold uppercase tracking-wider text-muted-foreground block">Organization</span>
                        <Show field="name" className="font-semibold text-foreground" />
                    </div>
                    <div>
                        <span className="text-[11px] font-semibold uppercase tracking-wider text-muted-foreground block">Monthly Spend</span>
                        <Show field="mrr" format="currency" currency="USD" className="font-mono text-foreground" />
                    </div>
                    <div>
                        <span className="text-[11px] font-semibold uppercase tracking-wider text-muted-foreground block">Production Active</span>
                        <Show field="active" format="boolean" className="text-foreground" />
                    </div>
                    <div>
                        <span className="text-[11px] font-semibold uppercase tracking-wider text-muted-foreground block">Deployed</span>
                        <Show field="deployedAt" format="datetime" className="text-foreground" />
                    </div>
                </div>
                <div className="border-t border-border/60 pt-2.5 space-y-1.5">
                    <span className="text-[11px] font-semibold uppercase tracking-wider text-muted-foreground block">Active Edge Nodes (ShowEach)</span>
                    <ShowEach<{ id: string; latency: string }> path="nodes" className="grid grid-cols-2 gap-2">
                        {(node) => (
                            <div key={node.id} className="rounded-lg border border-border/60 bg-muted/30 px-3 py-1.5 text-xs flex justify-between font-mono">
                                <span>{node.id}</span>
                                <span className="text-muted-foreground">{node.latency}</span>
                            </div>
                        )}
                    </ShowEach>
                </div>
            </ShowProvider>
        </div>
    );
}

export function ShowSizesDemo() {
    const [size, setSize] = React.useState<'sm' | 'md' | 'lg' | 'xl' | '2xl' | null>(null);

    return (
        <div className="flex flex-wrap items-center justify-center gap-2">
            {(['sm', 'md', 'lg', 'xl', '2xl'] as const).map((sz) => (
                <Button key={sz} variant="secondary" onClick={() => setSize(sz)}>
                    size=&quot;{sz}&quot;
                </Button>
            ))}
            <ShowModal
                open={size !== null}
                onOpenChange={(next) => { if (!next) setSize(null); }}
                size={size ?? 'lg'}
                title={`ShowModal size="${size}"`}
                fields={INSPECT_FIELDS}
            />
        </div>
    );
}

export function ShowSheetAsyncDemo() {
    const [open, setOpen] = React.useState(false);

    return (
        <div className="w-full max-w-lg space-y-4">
            <ShowList fields={INSPECT_FIELDS} variant="bordered" columns={2} className="px-1" />
            <Button variant="secondary" onClick={() => setOpen(true)}>
                Open Async Sheet Inspector
            </Button>
            <ShowModal
                open={open}
                onOpenChange={setOpen}
                mode="sheet"
                sheetPosition="right"
                variant="flat"
                title="Live Node Snapshot"
                description="Simulated asyncData() loader displaying Skeleton placeholders before settling."
                asyncData={async () => {
                    await new Promise((r) => setTimeout(r, 650));
                    return [
                        { label: 'Node ID', value: 'edge_sin_node_4', mono: true },
                        { label: 'State', value: 'Ready', badge: true },
                        { label: 'Uptime', value: '99.99%' },
                        { label: 'Kernel', value: 'Linux 6.8 · x86_64', mono: true },
                    ];
                }}
            />
        </div>
    );
}

export function ShowCustomFooterDemo() {
    const [open, setOpen] = React.useState(false);
    const fields: ShowFieldItem[] = [
        { label: 'Service ID', value: 'svc_rust_prod_09', mono: true },
        { label: 'Status', value: 'Healthy', badge: true },
        { label: 'Audit Fingerprint', value: 'sha256:9f84b2c1d8374a9e821c', mono: true, fullWidth: true },
    ];

    return (
        <div className="space-y-3 w-full max-w-lg">
            <ShowList fields={fields} className="rounded-xl border border-border bg-card p-4" />
            <Button variant="secondary" onClick={() => setOpen(true)}>
                Open With Custom Footer
            </Button>
            <ShowModal
                open={open}
                onOpenChange={setOpen}
                title="Audit Fingerprint Details"
                fields={fields}
                footer={
                    <>
                        <Button variant="secondary" onClick={() => setOpen(false)}>Close</Button>
                        <Button variant="primary" onClick={() => setOpen(false)}>Verify Checksum</Button>
                    </>
                }
            />
        </div>
    );
}

/* -------------------------------------------------------------------------- */
/* Header Demos                                                               */
/* -------------------------------------------------------------------------- */

export function HeaderOverviewDemo() {
    return (
        <Header
            className="w-full rounded-xl"
            sticky={false}
            brand={
                <div className="flex items-center gap-2">
                    <span className="size-2.5 rounded-full bg-primary" />
                    <span className="font-bold text-sm">Teknovate Cloud</span>
                </div>
            }
            actions={
                <div className="flex items-center gap-2">
                    <Badge variant="outline" className="font-mono">v1.0</Badge>
                    <Button variant="primary" size="xs">Deploy</Button>
                </div>
            }
        >
            <nav className="hidden sm:flex items-center gap-4 text-xs text-muted-foreground">
                <a href="#overview" className="text-foreground font-medium">Overview</a>
                <a href="#variants" className="hover:text-foreground">Metrics</a>
                <a href="#sizes" className="hover:text-foreground">Billing</a>
            </nav>
        </Header>
    );
}

export function HeaderVariantDemo({ variant }: { variant: HeaderVariant }) {
    return (
        <Header
            variant={variant}
            sticky={false}
            className="rounded-lg w-full"
            brand={<span className="font-semibold text-xs capitalize">{variant} Header</span>}
            actions={<Button size="xs" variant="secondary">Action</Button>}
        />
    );
}

export function HeaderSizesDemo() {
    return (
        <div className="space-y-3 w-full">
            {(['sm', 'md', 'lg'] as const).map((sz) => (
                <Header
                    key={sz}
                    size={sz}
                    variant="bordered"
                    sticky={false}
                    className="rounded-lg"
                    brand={<span className="font-mono text-xs">size=&quot;{sz}&quot;</span>}
                    actions={<Badge size="xs" variant="secondary">Height preset</Badge>}
                />
            ))}
        </div>
    );
}

export function HeaderStickyDemo() {
    return (
        <div className="w-full max-h-56 overflow-y-auto rounded-xl border border-border bg-background">
            <Header
                sticky
                variant="glass"
                size="md"
                brand={<span className="font-bold text-sm">Sticky Glass Header</span>}
                actions={<Button size="xs" variant="secondary">Docs</Button>}
            />
            <div className="p-4 space-y-3 text-xs text-muted-foreground">
                <p>Scroll inside this preview box to see backdrop blur stick to top-0.</p>
                <p>Supports sm (48px), md (56px), and lg (64px) bar heights cleanly.</p>
                <p>Combine brand and actions slots for authentication controls or search buttons.</p>
                <p>Extra scroll filler row 1 — semantic border stays visible.</p>
                <p>Extra scroll filler row 2 — glass translucency reveals blurred surface below.</p>
                <p>Extra scroll filler row 3 — bottom reached.</p>
            </div>
        </div>
    );
}

export function HeaderCompositionDemo() {
    return (
        <Header variant="card" size="lg" sticky={false} className="w-full rounded-xl border border-border">
            <div className="flex flex-col min-w-0">
                <HeaderHeading>Billing &amp; Usage</HeaderHeading>
                <HeaderSubheading>Manage metered compute quotas, VAT invoices, and alert limits.</HeaderSubheading>
            </div>
            <HeaderActions>
                <Button size="sm" variant="secondary">Download CSV</Button>
                <Button size="sm" variant="primary">Upgrade Tier</Button>
            </HeaderActions>
        </Header>
    );
}

/* -------------------------------------------------------------------------- */
/* Nav Demos                                                                  */
/* -------------------------------------------------------------------------- */

export function NavOverviewDemo() {
    const [active, setActive] = React.useState('overview');

    return (
        <div className="w-full max-w-xs rounded-xl border border-border bg-card p-3">
            <Nav variant="sidebar" indicator>
                <NavLabel>Workspace</NavLabel>
                <NavItem active={active === 'overview'} onClick={(e) => { e.preventDefault(); setActive('overview'); }} href="#overview">
                    Overview
                </NavItem>
                <NavItem active={active === 'tokens'} badge="4" onClick={(e) => { e.preventDefault(); setActive('tokens'); }} href="#tokens">
                    API Tokens
                </NavItem>
                <NavGroup title="Infrastructure" defaultOpen>
                    <NavItem active={active === 'rust'} onClick={(e) => { e.preventDefault(); setActive('rust'); }} href="#rust">
                        Axum Nodes
                    </NavItem>
                    <NavItem active={active === 'ssr'} onClick={(e) => { e.preventDefault(); setActive('ssr'); }} href="#ssr">
                        Vite SSR
                    </NavItem>
                </NavGroup>
            </Nav>
        </div>
    );
}

export function NavVariantDemo({ variant }: { variant: NavVariant }) {
    return (
        <div className="w-full max-w-xs rounded-xl border border-border bg-card p-2.5">
            <Nav variant={variant} density="compact">
                <NavLabel>{variant}</NavLabel>
                <NavItem active href="#overview">Active Item</NavItem>
                <NavItem href="#metrics">Inactive Item</NavItem>
            </Nav>
        </div>
    );
}

export function NavDensityDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <div className="rounded-xl border border-border bg-card p-3">
                <Nav variant="sidebar" density="compact" indicator>
                    <NavLabel>Compact Density</NavLabel>
                    <NavItem href="#overview" active badge="New">Dashboard</NavItem>
                    <NavItem href="#metrics">Telemetry</NavItem>
                </Nav>
            </div>
            <div className="rounded-xl border border-border bg-card p-3">
                <Nav variant="line" density="relaxed">
                    <NavLabel>Relaxed Line Indicator</NavLabel>
                    <NavItem href="#overview" active>Dashboard</NavItem>
                    <NavItem href="#metrics">Telemetry</NavItem>
                </Nav>
            </div>
        </div>
    );
}

export function NavGroupsDemo() {
    return (
        <div className="w-full max-w-xs rounded-xl border border-border bg-sidebar p-3">
            <Nav variant="sidebar" indicator>
                <NavLabel>Platform</NavLabel>
                <NavItem href="#home" active badge="99+">Overview</NavItem>
                <NavGroup title="Observability" defaultOpen>
                    <NavItem href="#logs">Access Logs</NavItem>
                    <NavItem href="#alerts">Alert Rules</NavItem>
                </NavGroup>
                <NavGroup title="Administration">
                    <NavItem href="#team">Team Members</NavItem>
                </NavGroup>
            </Nav>
        </div>
    );
}

export function NavPinnedHistoryDemo() {
    const [history, setHistory] = React.useState([
        { url: '#cluster', title: 'Production Cluster' },
        { url: '#webhooks', title: 'Webhook Deliveries' },
    ]);

    return (
        <div className="w-full max-w-xs rounded-xl border border-border bg-sidebar p-3">
            <Nav variant="sidebar" pinnable maxPin={3} storageKey="vibe-docs-demo-nav-pins">
                <NavPinned title="Pinned Shortcuts" />
                <NavHistory
                    title="Recent Views"
                    items={history}
                    onSelect={(entry) => window.location.hash = entry.url}
                    onClear={() => setHistory([])}
                />
                <NavLabel collapsible defaultOpen>Operations</NavLabel>
                <NavItem pinId="op-perf" href="#perf" active badge="Live" badgeColor="success">
                    Perf Analytics
                </NavItem>
                <NavItem pinId="op-orders" href="#orders" badge={4} badgeColor="info">
                    Incoming Webhooks
                </NavItem>
                <NavItem pinId="op-audit" href="#audit" badge="Warn" badgeColor="warning">
                    Audit Logs
                </NavItem>
            </Nav>
        </div>
    );
}

/* -------------------------------------------------------------------------- */
/* Breadcrumb Demos                                                           */
/* -------------------------------------------------------------------------- */

const BREADCRUMB_ITEMS = [
    { label: 'Docs', href: '#docs' },
    { label: 'React', href: '#react' },
    { label: 'Navigation', href: '#nav' },
    { label: 'Breadcrumb', current: true },
];

export function BreadcrumbOverviewDemo() {
    return <Breadcrumb showHome separator="chevron" items={BREADCRUMB_ITEMS} />;
}

export function BreadcrumbVariantDemo({ separator }: { separator: BreadcrumbSeparatorType }) {
    return <Breadcrumb showHome separator={separator} items={BREADCRUMB_ITEMS} />;
}

export function BreadcrumbCollapseDemo() {
    return (
        <div className="space-y-4 w-full">
            <Breadcrumb
                maxItems={3}
                separator="chevron"
                items={[
                    { label: 'Organization', href: '#org' },
                    { label: 'Production Cluster', href: '#cluster' },
                    { label: 'Workloads', href: '#workloads' },
                    { label: 'Axum Edge API', current: true },
                ]}
            />
            <Breadcrumb
                showHome={false}
                separator="slash"
                items={[
                    { label: 'Docs', href: '#docs' },
                    { label: 'React', href: '#react' },
                    { label: 'Breadcrumb', current: true },
                ]}
            />
        </div>
    );
}

export function BreadcrumbAutoTitleDemo() {
    return (
        <div className="w-full space-y-5">
            <Breadcrumb
                auto
                pathname="/organizations/42/billing/invoices"
                hideNumericIds
                routeLabels={{ billing: 'Billing & Plan' }}
                title="Invoices & Usage"
                titleTag="h3"
                actions={<Button size="xs" variant="secondary">Export PDF</Button>}
            />
            <Breadcrumb wrap separator="->">
                <BreadcrumbItem href="#home">Home</BreadcrumbItem>
                <BreadcrumbItem href="#settings">Settings</BreadcrumbItem>
                <BreadcrumbItem current>SSH Deploy Keys</BreadcrumbItem>
            </Breadcrumb>
        </div>
    );
}
