import * as React from 'react';
import {
    Avatar,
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
    Sheet,
    SheetContent,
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

export function SwipeBasicUsageDemo() {
    const toast = useVibeToast();
    return (
        <div className="w-full max-w-sm">
            <Swipe
                label="Slide to confirm action"
                confirmedLabel="Confirmed"
                onConfirm={() => {
                    toast.success('Swipe confirmation completed.');
                }}
            />
        </div>
    );
}

export function SwipeCornerShapeDemo() {
    return (
        <div className="space-y-3 w-full max-w-md">
            <Swipe label="Standard Rounded Track" variant="primary" />
            <Swipe label="Full Pill Shape (rounded-full)" className="rounded-full" variant="success" />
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
                <Button variant="secondary" onClick={() => setSwipeKey((k) => k + 1)}>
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

export function ShowFormattingDemo() {
    const record = {
        plan: 'Enterprise Annual',
        amount: 2499.5,
        seats: 42,
        active: true,
        renewedAt: '2026-12-15T09:30:00Z',
        docsUrl: 'https://vibeui.id/docs/react/show',
        notes: null,
    };

    return (
        <ShowProvider data={record}>
            <div className="w-full max-w-lg grid grid-cols-1 sm:grid-cols-2 gap-3 rounded-xl border border-border bg-card p-4 text-sm">
                <div><span className="block text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">Currency</span><Show field="amount" format="currency" currency="USD" /></div>
                <div><span className="block text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">Number</span><Show field="seats" format="number" /></div>
                <div><span className="block text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">DateTime</span><Show field="renewedAt" format="datetime" /></div>
                <div><span className="block text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">Boolean</span><Show field="active" format="boolean" /></div>
                <div><span className="block text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">Empty Fallback</span><Show field="notes" empty="No notes yet" className="text-muted-foreground" /></div>
                <div><span className="block text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">Safe Attribute Binding</span><Show as="a" field="docsUrl" attr="href" className="text-primary underline underline-offset-4">Open Reference</Show></div>
            </div>
        </ShowProvider>
    );
}

/* -------------------------------------------------------------------------- */
/* Header Demos                                                               */
/* -------------------------------------------------------------------------- */

export function HeaderOverviewDemo() {
    return (
        <Header className="w-full rounded-xl border">
            <div>
                <HeaderHeading>Deployments Overview</HeaderHeading>
                <HeaderSubheading>
                    Monitor regional edge rollout pipelines, audit logs, and environment secrets.
                </HeaderSubheading>
            </div>
            <HeaderActions>
                <Button variant="secondary">View Logs</Button>
                <Button variant="primary">New Release</Button>
            </HeaderActions>
        </Header>
    );
}

export function HeaderBasicDemo() {
    return (
        <Header className="w-full rounded-xl border">
            <div>
                <HeaderHeading>Team Directory</HeaderHeading>
                <HeaderSubheading>Configure role permissions and multi-factor requirements.</HeaderSubheading>
            </div>
            <HeaderActions>
                <Button variant="secondary">Export CSV</Button>
                <Button variant="primary">Add Member</Button>
            </HeaderActions>
        </Header>
    );
}

export function HeaderSizesDemo() {
    const items = [
        { size: 'sm' as const, title: 'Small Header (sm)', sub: 'Compact padding for drawer or dialog containers.' },
        { size: 'default' as const, title: 'Default Header (default)', sub: 'Standard responsive page header spacing.' },
        { size: 'lg' as const, title: 'Large Header (lg)', sub: 'Spacious overview spacing for top-level hubs.' },
    ];

    return (
        <div className="space-y-4 w-full">
            {items.map((h) => (
                <Header key={h.size} size={h.size} className="rounded-xl border">
                    <div>
                        <HeaderHeading>{h.title}</HeaderHeading>
                        <HeaderSubheading>{h.sub}</HeaderSubheading>
                    </div>
                    <HeaderActions>
                        <Badge variant="outline" className="font-mono">
                            size=&quot;{h.size}&quot;
                        </Badge>
                    </HeaderActions>
                </Header>
            ))}
        </div>
    );
}

export function HeaderVariantsDemo() {
    const variants: Array<{ variant: HeaderVariant; label: string }> = [
        { variant: 'default', label: 'Default / Card Surface' },
        { variant: 'header', label: 'Header Token Surface (variant="header")' },
        { variant: 'muted', label: 'Muted Surface (variant="muted")' },
        { variant: 'glass', label: 'Translucent Glass (variant="glass")' },
        { variant: 'primary', label: 'Primary Accent (variant="primary")' },
    ];

    return (
        <div className="space-y-4 w-full">
            {variants.map((v) => (
                <Header key={v.variant} variant={v.variant} className="rounded-xl border">
                    <div>
                        <HeaderHeading>{v.label}</HeaderHeading>
                        <HeaderSubheading>
                            Configure role permissions and multi-factor requirements.
                        </HeaderSubheading>
                    </div>
                    <HeaderActions>
                        <Badge variant="secondary" className="font-mono">
                            {v.variant}
                        </Badge>
                    </HeaderActions>
                </Header>
            ))}
        </div>
    );
}

export function HeaderVariantDemo({ variant }: { variant: HeaderVariant }) {
    return (
        <Header variant={variant} sticky={false} className="rounded-xl border w-full">
            <div>
                <HeaderHeading className="capitalize">{variant} Header</HeaderHeading>
                <HeaderSubheading>Surface token preview for Header variants.</HeaderSubheading>
            </div>
            <HeaderActions>
                <Button variant="secondary">Action</Button>
            </HeaderActions>
        </Header>
    );
}

export function HeaderStickyDemo() {
    return (
        <div className="w-full h-56 overflow-y-auto rounded-xl border border-border bg-muted/10 relative">
            <Header sticky size="sm" variant="header" threshold={10}>
                <div>
                    <HeaderHeading>Payment Transaction Details</HeaderHeading>
                    <HeaderSubheading>Reference ID: TRX-2026-981023</HeaderSubheading>
                </div>
                <HeaderActions>
                    <Button size="sm" variant="primary">Save Changes</Button>
                </HeaderActions>
            </Header>
            <div className="p-6 space-y-6 text-xs text-muted-foreground">
                <p>Scroll down inside this box to observe backdrop blur activation when `is-scrolled` toggles.</p>
                <div className="h-24 rounded-lg bg-card border border-border/60" />
                <div className="h-24 rounded-lg bg-card border border-border/60" />
            </div>
        </div>
    );
}

export function HeaderCompositionDemo() {
    return (
        <Header className="w-full rounded-xl border">
            <div className="flex items-center gap-3.5">
                <Avatar name="Sarah Jenkins" size="md" />
                <div>
                    <div className="flex items-center gap-2">
                        <HeaderHeading>Sarah Jenkins</HeaderHeading>
                        <Badge variant="success">Active</Badge>
                    </div>
                    <HeaderSubheading>Lead Product Designer • Design Systems</HeaderSubheading>
                </div>
            </div>
            <HeaderActions>
                <Button variant="secondary">Settings</Button>
                <Button variant="primary">Edit Profile</Button>
            </HeaderActions>
        </Header>
    );
}

/* -------------------------------------------------------------------------- */
/* Nav Demos                                                                  */
/* -------------------------------------------------------------------------- */

const NavDashboardIcon = (
    <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} aria-hidden="true">
        <rect width="7" height="9" x="3" y="3" rx="1" />
        <rect width="7" height="5" x="14" y="3" rx="1" />
        <rect width="7" height="9" x="14" y="12" rx="1" />
        <rect width="7" height="5" x="3" y="16" rx="1" />
    </svg>
);

const NavChartIcon = (
    <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} aria-hidden="true">
        <path d="M3 3v18h18" />
        <path d="m19 9-5 5-4-4-3 3" />
    </svg>
);

export function NavOverviewDemo() {
    const [active, setActive] = React.useState('dashboard');

    return (
        <div className="w-full max-w-xs border border-border rounded-xl p-3 bg-card">
            <Nav variant="sidebar">
                <NavItem
                    href="#dashboard"
                    icon={NavDashboardIcon}
                    active={active === 'dashboard'}
                    onClick={(e) => {
                        e.preventDefault();
                        setActive('dashboard');
                    }}
                >
                    Dashboard
                </NavItem>
                <NavItem
                    href="#analytics"
                    icon={NavChartIcon}
                    badge="12"
                    badgeColor="primary"
                    active={active === 'analytics'}
                    onClick={(e) => {
                        e.preventDefault();
                        setActive('analytics');
                    }}
                >
                    Analytics
                </NavItem>
                <NavGroup title="Settings" defaultOpen>
                    <NavItem
                        href="#general"
                        active={active === 'general'}
                        onClick={(e) => {
                            e.preventDefault();
                            setActive('general');
                        }}
                    >
                        General
                    </NavItem>
                    <NavItem
                        href="#security"
                        active={active === 'security'}
                        onClick={(e) => {
                            e.preventDefault();
                            setActive('security');
                        }}
                    >
                        Security
                    </NavItem>
                </NavGroup>
            </Nav>
        </div>
    );
}

export function NavBasicDemo() {
    return (
        <div className="w-full max-w-xs border border-border rounded-xl p-3 bg-card">
            <Nav>
                <NavItem href="#dashboard" active onClick={(e) => e.preventDefault()}>
                    Dashboard
                </NavItem>
                <NavItem href="#analytics" onClick={(e) => e.preventDefault()}>
                    Analytics
                </NavItem>
                <NavItem href="#inbox" badge="4" badgeColor="info" onClick={(e) => e.preventDefault()}>
                    Inbox
                </NavItem>
                <NavItem href="#notifications" badge="New" badgeColor="success" onClick={(e) => e.preventDefault()}>
                    Notifications
                </NavItem>
            </Nav>
        </div>
    );
}

export function NavLabelsDemo() {
    return (
        <div className="w-full max-w-xs border border-border rounded-xl p-3 bg-card">
            <Nav>
                <NavLabel title="WORKSPACE" collapsible defaultOpen>
                    <NavItem href="#dashboard" onClick={(e) => e.preventDefault()}>
                        Dashboard
                    </NavItem>
                </NavLabel>
                <NavLabel title="ADMINISTRATION" collapsible defaultOpen>
                    <NavItem href="#users" onClick={(e) => e.preventDefault()}>
                        Users &amp; Roles
                    </NavItem>
                    <NavItem href="#security" onClick={(e) => e.preventDefault()}>
                        Security
                    </NavItem>
                    <NavItem href="#audit" onClick={(e) => e.preventDefault()}>
                        Audit Logs
                    </NavItem>
                </NavLabel>
            </Nav>
        </div>
    );
}

export function NavVariantDemo({ variant }: { variant: NavVariant }) {
    return (
        <div className="w-full max-w-xs rounded-xl border border-border bg-card p-3">
            <Nav variant={variant} indicator={variant === 'line'}>
                <NavItem active href="#dashboard" onClick={(e) => e.preventDefault()}>
                    Dashboard
                </NavItem>
                <NavItem href="#orders" onClick={(e) => e.preventDefault()}>
                    Orders
                </NavItem>
            </Nav>
        </div>
    );
}

export function NavDensityDemo() {
    return (
        <div className="w-full grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-xl">
            <div className="border border-border rounded-xl p-3 bg-card space-y-2">
                <Badge variant="outline" className="font-mono">
                    variant=&quot;line&quot; indicator
                </Badge>
                <Nav variant="line" indicator>
                    <NavItem href="#dashboard" active onClick={(e) => e.preventDefault()}>
                        Dashboard
                    </NavItem>
                    <NavItem href="#orders" onClick={(e) => e.preventDefault()}>
                        Orders
                    </NavItem>
                </Nav>
            </div>
            <div className="border border-border rounded-xl p-3 bg-card space-y-2">
                <Badge variant="outline" className="font-mono">
                    variant=&quot;subtle&quot; density=&quot;compact&quot;
                </Badge>
                <Nav variant="subtle" density="compact">
                    <NavItem href="#dashboard" active onClick={(e) => e.preventDefault()}>
                        Dashboard
                    </NavItem>
                    <NavItem href="#orders" onClick={(e) => e.preventDefault()}>
                        Orders
                    </NavItem>
                </Nav>
            </div>
        </div>
    );
}

export function NavGroupsDemo() {
    return (
        <div className="w-full max-w-xs border border-border rounded-xl p-3 bg-card">
            <Nav>
                <NavGroup title="E-Commerce" active defaultOpen>
                    <NavItem href="#products" active onClick={(e) => e.preventDefault()}>
                        Products
                    </NavItem>
                    <NavItem href="#orders" onClick={(e) => e.preventDefault()}>
                        Orders
                    </NavItem>
                    <NavItem href="#customers" onClick={(e) => e.preventDefault()}>
                        Customers
                    </NavItem>
                </NavGroup>
                <NavGroup title="Content">
                    <NavItem href="#articles" onClick={(e) => e.preventDefault()}>
                        Articles
                    </NavItem>
                    <NavItem href="#categories" onClick={(e) => e.preventDefault()}>
                        Categories
                    </NavItem>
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
        <div className="w-full max-w-xs space-y-3">
            <p className="text-xs text-muted-foreground text-center">
                Hover over menu rows below and click the Pin toggle to pin or unpin items live.
            </p>
            <div className="border border-border rounded-xl p-3 bg-card">
                <Nav variant="sidebar" pinnable maxPin={3} storageKey="vibe-docs-demo-nav-pins">
                    <NavPinned title="Pinned Shortcuts" />
                    <NavHistory
                        title="Recently Visited"
                        items={history}
                        onSelect={(entry) => {
                            window.location.hash = entry.url;
                        }}
                        onClear={() => setHistory([])}
                    />
                    <NavLabel title="WORKSPACE FEATURES" collapsible defaultOpen>
                        <NavItem pinId="pin-perf" href="#perf" onClick={(e) => e.preventDefault()}>
                            Performance
                        </NavItem>
                        <NavItem pinId="pin-orders" href="#orders" badge={4} badgeColor="info" onClick={(e) => e.preventDefault()}>
                            Incoming Orders
                        </NavItem>
                        <NavItem pinId="pin-audit" href="#audit" badge="Warn" badgeColor="warning" onClick={(e) => e.preventDefault()}>
                            Audit Logs
                        </NavItem>
                    </NavLabel>
                </Nav>
            </div>
        </div>
    );
}

export function NavMinifiedSheetDemo() {
    const [minified, setMinified] = React.useState(false);

    return (
        <div className="w-full max-w-lg rounded-xl border border-border overflow-hidden flex h-56 bg-muted/20">
            <Sheet
                layout="relative"
                position="left"
                variant="sidebar"
                behavior="minify"
                size={210}
                minifiedSize={64}
                minified={minified}
                onMinifiedChange={setMinified}
                showToggle
                showClose={false}
            >
                <SheetContent className="p-2.5">
                    <Nav variant="sidebar" density="compact">
                        <NavItem active href="#overview" onClick={(e) => e.preventDefault()} icon={<PlusIcon />}>
                            {minified ? '' : 'Overview'}
                        </NavItem>
                        <NavItem href="#analytics" onClick={(e) => e.preventDefault()} badge={minified ? undefined : 3} icon={<ArrowUpIcon />}>
                            {minified ? '' : 'Analytics'}
                        </NavItem>
                    </Nav>
                </SheetContent>
            </Sheet>
            <div className="flex-1 p-4 flex flex-col items-center justify-center gap-2">
                <p className="text-xs text-muted-foreground">{minified ? 'Minified icon rail (64px)' : 'Expanded sidebar (210px)'}</p>
                <Button variant="secondary" onClick={() => setMinified((m) => !m)}>
                    {minified ? 'Expand Rail' : 'Minify Rail'}
                </Button>
            </div>
        </div>
    );
}

/* -------------------------------------------------------------------------- */
/* Breadcrumb Demos                                                           */
/* -------------------------------------------------------------------------- */

const HomeGlyph = (
    <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} aria-hidden="true">
        <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
    </svg>
);

export function BreadcrumbOverviewDemo() {
    return (
        <div className="w-full">
            <Breadcrumb
                title="Project Overview"
                titleTag="span"
                showHome={false}
                actions={<Button variant="primary">Deploy</Button>}
            >
                <BreadcrumbItem href="#home">Home</BreadcrumbItem>
                <BreadcrumbItem href="#workspaces">Workspaces</BreadcrumbItem>
                <BreadcrumbItem current>Core UI</BreadcrumbItem>
            </Breadcrumb>
        </div>
    );
}

export function BreadcrumbBasicDemo() {
    return (
        <div className="w-full space-y-6">
            <Breadcrumb title="User Management" titleTag="span" showHome={false}>
                <BreadcrumbItem href="#home">Home</BreadcrumbItem>
                <BreadcrumbItem href="#products">Products</BreadcrumbItem>
                <BreadcrumbItem href="#electronics">Electronics</BreadcrumbItem>
                <BreadcrumbItem current>Workstation Pro</BreadcrumbItem>
            </Breadcrumb>
            <Breadcrumb showHome={false}>
                <BreadcrumbItem href="#home">Home</BreadcrumbItem>
                <BreadcrumbItem current>Workstation Pro</BreadcrumbItem>
            </Breadcrumb>
        </div>
    );
}

export function BreadcrumbButtonSlotDemo() {
    return (
        <div className="w-full">
            <Breadcrumb
                title="User Management"
                titleTag="span"
                showHome={false}
                actions={
                    <div className="flex items-center gap-2">
                        <Button variant="secondary">Export</Button>
                        <Button variant="primary">Add Member</Button>
                    </div>
                }
            >
                <BreadcrumbItem href="#home">Home</BreadcrumbItem>
                <BreadcrumbItem current>User Management</BreadcrumbItem>
            </Breadcrumb>
        </div>
    );
}

export function BreadcrumbVariantDemo({ separator }: { separator: BreadcrumbSeparatorType }) {
    return (
        <Breadcrumb showHome={false} separator={separator} wrap>
            <BreadcrumbItem href="#home">
                {HomeGlyph}
                <span>Home</span>
            </BreadcrumbItem>
            <BreadcrumbItem href="#orders">Orders</BreadcrumbItem>
            <BreadcrumbItem current>Invoice #INV-2026</BreadcrumbItem>
        </Breadcrumb>
    );
}

export function BreadcrumbCollapseDemo() {
    return (
        <div className="space-y-4 w-full">
            <Breadcrumb
                maxItems={3}
                separator="chevron"
                showHome={false}
                items={[
                    { label: 'Organization', href: '#org' },
                    { label: 'Production Cluster', href: '#cluster' },
                    { label: 'Workloads', href: '#workloads' },
                    { label: 'Core Edge API', current: true },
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
                actions={<Button variant="secondary">Export PDF</Button>}
            />
            <Breadcrumb wrap separator="->" showHome={false}>
                <BreadcrumbItem href="#home">Home</BreadcrumbItem>
                <BreadcrumbItem href="#settings">Settings</BreadcrumbItem>
                <BreadcrumbItem current>SSH Deploy Keys</BreadcrumbItem>
            </Breadcrumb>
        </div>
    );
}
