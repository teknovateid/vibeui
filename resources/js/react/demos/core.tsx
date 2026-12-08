import * as React from 'react';
import type { ChartConfiguration } from 'chart.js/auto';
import {
    AlertBanner,
    Avatar,
    AvatarGroup,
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
    Clipboard,
    Empty,
    Modal,
    Separator,
    Sheet,
    Skeleton,
    Stat,
    Swipe,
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
    VibeChart,
    useVibeAlert,
    useVibeToast,
    type ModalPosition,
    type ModalSize,
    type ModalVariant,
    type SheetPosition,
    type SheetSize,
    type SheetVariant,
    type ToastPosition,
} from '../index';

function PlusIcon() {
    return (
        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
            <path strokeLinecap="round" d="M12 5v14M5 12h14" />
        </svg>
    );
}

export function ButtonOverviewDemo() {
    const [loading, setLoading] = React.useState(false);

    return (
        <div className="space-y-4 w-full max-w-xl">
            <div className="flex flex-wrap items-center justify-center gap-2.5">
                <Button
                    variant="primary"
                    loading={loading ? 'Deploying...' : false}
                    onClick={() => {
                        setLoading(true);
                        window.setTimeout(() => setLoading(false), 1200);
                    }}
                >
                    Trigger Loading
                </Button>
                <Button variant="secondary"><PlusIcon /><span>With Leading Icon</span></Button>
                <Button variant="primary" className="rounded-full">Rounded Full</Button>
                <Button disabled variant="secondary">Disabled</Button>
                <Button href="#overview" variant="link">Anchor Link</Button>
                <Button variant="ghost" size="icon-md" aria-label="Add item"><PlusIcon /></Button>
            </div>
            <div className="flex justify-center">
                <ButtonGroup variant="attached">
                    <Button variant="secondary" size="sm">Day</Button>
                    <Button variant="primary" size="sm">Week</Button>
                    <Button variant="secondary" size="sm">Month</Button>
                </ButtonGroup>
            </div>
        </div>
    );
}

export function ButtonVariantsDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5 max-w-2xl">
            <Button variant="default">Default</Button>
            <Button variant="primary">Primary</Button>
            <Button variant="secondary">Secondary</Button>
            <Button variant="outline">Outline</Button>
            <Button variant="ghost">Ghost</Button>
            <Button variant="surface">Surface</Button>
            <Button variant="destructive">Destructive</Button>
            <Button variant="danger">Danger</Button>
            <Button variant="success">Success</Button>
            <Button variant="warning">Warning</Button>
            <Button variant="info">Info</Button>
            <Button variant="link">Link</Button>
            <Button variant="tab">Tab</Button>
            <Button variant="plain">Plain</Button>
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

export function BadgeOverviewDemo() {
    const [tags, setTags] = React.useState(['React 19', 'Inertia v3', 'Rust Axum']);

    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            <Badge variant="success" dot className="rounded-full">Online</Badge>
            <Badge variant="warning" dot pulse>Deploying</Badge>
            <Badge variant="primary" className="rounded-full">Rounded Full</Badge>
            {tags.map((tag) => (
                <Badge key={tag} variant="secondary" onDismiss={() => setTags((prev) => prev.filter((t) => t !== tag))}>
                    {tag}
                </Badge>
            ))}
            {tags.length < 3 ? (
                <Button size="xs" variant="ghost" onClick={() => setTags(['React 19', 'Inertia v3', 'Rust Axum'])}>
                    Reset tags
                </Button>
            ) : null}
        </div>
    );
}

export function BadgeVariantsDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-2">
            {(['default', 'primary', 'secondary', 'outline', 'ghost', 'destructive', 'success', 'warning', 'info'] as const).map((v) => (
                <Badge key={v} variant={v} className="capitalize">
                    {v}
                </Badge>
            ))}
        </div>
    );
}

export function BadgeSizesDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            {(['xs', 'sm', 'md', 'lg', 'xl'] as const).map((s) => (
                <Badge key={s} size={s} variant="primary">
                    Size {s}
                </Badge>
            ))}
        </div>
    );
}

export function AvatarOverviewDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-6">
            <Avatar name="Fahril Pratama" color="primary" indicator="online" />
            <Avatar name="Aria Nadia" color="info" indicator="away" />
            <Avatar name="Teknovate Core" color="zinc" shape="square" />
            <AvatarGroup max={3} size="md">
                <Avatar name="Ayu Sari" color="primary" />
                <Avatar name="Budi Santoso" color="success" />
                <Avatar name="Citra Dewi" color="warning" />
                <Avatar name="Dimas Putra" color="info" />
                <Avatar name="Eka Wijaya" color="danger" />
            </AvatarGroup>
        </div>
    );
}

export function AvatarVariantsDemo() {
    return (
        <div className="space-y-3">
            <div className="flex flex-wrap items-center justify-center gap-3">
                <Avatar name="Circle Primary" shape="circle" color="primary" />
                <Avatar name="Square Info" shape="square" color="info" />
                <Avatar name="Success" shape="circle" color="success" />
                <Avatar name="Warning" shape="square" color="warning" />
                <Avatar name="Danger" shape="circle" color="danger" />
                <Avatar name="Zinc" shape="square" color="zinc" />
            </div>
        </div>
    );
}

export function AvatarSizesDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            {(['xs', 'sm', 'md', 'lg', 'xl', '2xl'] as const).map((sz) => (
                <Avatar key={sz} size={sz} name={sz.toUpperCase()} color="primary" />
            ))}
        </div>
    );
}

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

export function ClipboardOverviewDemo() {
    return (
        <div className="w-full max-w-md space-y-4">
            <Clipboard
                label="API Endpoint"
                mode="box"
                variant="input"
                prefix="GET"
                value="https://api.vibeui.dev/v1/projects"
                bubble="top"
            />
            <Clipboard
                label="Secret Signing Key"
                mode="box"
                variant="code"
                masked
                value="sk_live_vibeui_928374928374"
                bubble="right"
            />
            <div className="flex flex-wrap items-center gap-2 pt-1">
                <Clipboard mode="inline" variant="outline" size="sm" value="npm install vibeui" buttonText="Copy Command" />
                <Clipboard mode="inline" variant="ghost" size="icon-sm" value="vibeui@1.0" aria-label="Copy version" />
            </div>
        </div>
    );
}

export function ClipboardVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 w-full max-w-2xl">
            <Clipboard mode="box" variant="default" value="default box token" label="default" />
            <Clipboard mode="box" variant="field" value="field box token" label="field" />
            <Clipboard mode="box" variant="input" value="input box token" label="input" />
            <Clipboard mode="box" variant="code" value="cargo run --release" label="code" />
            <Clipboard mode="inline" variant="outline" value="outline inline" buttonText="Outline" />
            <Clipboard mode="inline" variant="primary" value="primary inline" buttonText="Primary" />
        </div>
    );
}

export function ClipboardSizesDemo() {
    return (
        <div className="space-y-2.5 w-full max-w-md">
            {(['xs', 'sm', 'md', 'lg', 'xl'] as const).map((sz) => (
                <Clipboard key={sz} mode="box" size={sz} value={`vibeui --size=${sz}`} />
            ))}
        </div>
    );
}

export function CardOverviewDemo() {
    return (
        <Card className="w-full max-w-md">
            <CardHeader>
                <div className="flex items-start justify-between gap-2">
                    <div>
                        <CardTitle>Axum Cluster Node</CardTitle>
                        <CardDescription>Zero-allocation Rust worker serving Inertia SSR responses.</CardDescription>
                    </div>
                    <Badge variant="success" dot size="sm" className="rounded-full">Active</Badge>
                </div>
            </CardHeader>
            <CardContent className="space-y-3">
                <CardAlert variant="info" appearance="accent-left" title="Telemetry Online">
                    Streaming metrics over Server-Sent Events with sub-15ms p95 latency.
                </CardAlert>
                <p className="text-sm text-muted-foreground">
                    Compose <code className="font-mono">CardHeader</code>, <code className="font-mono">CardContent</code>, and <code className="font-mono">CardFooter</code> cleanly.
                </p>
            </CardContent>
            <CardFooter className="justify-end gap-2">
                <Button variant="ghost" size="sm">Logs</Button>
                <Button variant="primary" size="sm">Scale Up</Button>
            </CardFooter>
        </Card>
    );
}

export function CardVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 w-full">
            {(['default', 'outline', 'muted', 'flat', 'elevated', 'ghost', 'container'] as const).map((v) => (
                <Card key={v} variant={v}>
                    <CardHeader>
                        <CardTitle className="capitalize">{v}</CardTitle>
                        <CardDescription>Surface variant=&quot;{v}&quot;</CardDescription>
                    </CardHeader>
                </Card>
            ))}
        </div>
    );
}

export function CardSizesDemo() {
    return (
        <div className="space-y-3 w-full max-w-lg">
            {(['sm', 'md', 'lg'] as const).map((sz) => (
                <CardAlert key={sz} size={sz} variant="info" appearance="accent-left" title={`CardAlert size="${sz}"`}>
                    Proportional padding inside structured card banners.
                </CardAlert>
            ))}
        </div>
    );
}

export function SeparatorOverviewDemo() {
    return (
        <div className="w-full max-w-md space-y-5">
            <div className="space-y-3">
                <p className="text-xs font-medium text-muted-foreground">Horizontal & Labeled Separators</p>
                <Separator />
                <Separator text="OR CONTINUE WITH" />
            </div>
            <div className="flex items-center justify-center h-6 gap-4 text-xs text-muted-foreground">
                <span>Overview</span>
                <Separator orientation="vertical" />
                <span>API Keys</span>
                <Separator orientation="vertical" />
                <span>Webhooks</span>
            </div>
        </div>
    );
}

export function SkeletonOverviewDemo() {
    const [animated, setAnimated] = React.useState(true);

    return (
        <div className="w-full max-w-md space-y-4">
            <div className="flex justify-end">
                <Button size="xs" variant="secondary" onClick={() => setAnimated((a) => !a)}>
                    Animation: {animated ? 'Pulse On' : 'Static'}
                </Button>
            </div>
            <div className="flex items-center gap-3.5 rounded-xl border border-border p-4 bg-card">
                <Skeleton variant="avatar" animated={animated} />
                <div className="flex-1 space-y-2">
                    <Skeleton variant="text" lines={2} animated={animated} />
                </div>
            </div>
        </div>
    );
}

export function SkeletonVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full max-w-xl">
            <div className="space-y-1.5">
                <span className="text-xs font-mono text-muted-foreground">text (lines=3)</span>
                <Skeleton variant="text" lines={3} />
            </div>
            <div className="space-y-1.5 flex flex-col">
                <span className="text-xs font-mono text-muted-foreground">circle + button</span>
                <div className="flex items-center gap-3">
                    <Skeleton variant="circle" />
                    <Skeleton variant="button" />
                </div>
            </div>
            <div className="space-y-1.5">
                <span className="text-xs font-mono text-muted-foreground">rect</span>
                <Skeleton variant="rect" />
            </div>
            <div className="space-y-1.5">
                <span className="text-xs font-mono text-muted-foreground">card</span>
                <Skeleton variant="card" />
            </div>
        </div>
    );
}

export function EmptyOverviewDemo() {
    return (
        <Empty
            className="w-full max-w-lg"
            title="No deployments yet"
            description="Push a commit or run cargo build to deploy your first Laravel Rust service."
            action={<Button variant="primary" size="sm">Create Deployment</Button>}
        />
    );
}

export function EmptyVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 w-full">
            {(['default', 'card', 'dashed', 'compact'] as const).map((v) => (
                <Empty
                    key={v}
                    variant={v}
                    size="sm"
                    title={`Variant "${v}"`}
                    description="Reusable empty state container."
                />
            ))}
        </div>
    );
}

export function EmptySizesDemo() {
    return (
        <div className="space-y-3 w-full max-w-lg">
            {(['sm', 'md', 'lg'] as const).map((sz) => (
                <Empty key={sz} variant="dashed" size={sz} title={`Empty size="${sz}"`} description="Proportional padding and icon framing." />
            ))}
        </div>
    );
}

export function StatOverviewDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-3 gap-3 w-full">
            <Stat
                label="Monthly Revenue"
                value="$48,920"
                change="+12.4%"
                trend="up"
                description="Compared to last 30 days"
            />
            <Stat
                label="Error Rate"
                value="0.08%"
                change="-0.03%"
                trend="down"
                description="5xx responses across Axum edges"
            />
            <Stat
                label="Active Sessions"
                value="1,420"
                change="Steady"
                trend="neutral"
                description="Authenticated Inertia clients"
            />
        </div>
    );
}

export function StatVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 w-full">
            {(['default', 'outline', 'flat', 'elevated'] as const).map((v) => (
                <Stat
                    key={v}
                    variant={v}
                    label={`Variant ${v}`}
                    value="99.98%"
                    change="+0.02%"
                    trend="up"
                />
            ))}
        </div>
    );
}

export function AlertOverviewDemo() {
    const alert = useVibeAlert();
    const [outcome, setOutcome] = React.useState('Waiting for action');

    return (
        <div className="w-full max-w-lg space-y-4">
            <div className="flex flex-wrap items-center gap-2">
                <Button size="sm" variant="primary" onClick={() => alert.alert({ type: 'success', title: 'Deployed', message: 'Release artifact published to edge.' }).then(() => setOutcome('Acknowledged'))}>
                    Success Alert
                </Button>
                <Button
                    size="sm"
                    variant="destructive"
                    onClick={() =>
                        alert.confirm({ title: 'Revoke API Token?', message: 'Connected Rust workers will stop authenticating.', confirmText: 'Revoke', cancelText: 'Keep' })
                            .then((ok) => setOutcome(ok ? 'Confirmed (true)' : 'Cancelled (false)'))
                    }
                >
                    Confirm Promise
                </Button>
                <Badge variant="outline" className="font-mono text-xs">{outcome}</Badge>
            </div>
            <AlertBanner variant="info" title="AlertProvider Context">
                Call <code className="font-mono">useVibeAlert().confirm()</code> anywhere inside <code className="font-mono">&lt;AlertProvider&gt;</code> for native async Top-Layer dialogs.
            </AlertBanner>
        </div>
    );
}

export function AlertVariantsDemo() {
    return (
        <div className="space-y-3 w-full max-w-lg">
            <AlertBanner variant="info" appearance="accent-left" title="Info (accent-left)">Inertia partial reloads keep shared state synchronized.</AlertBanner>
            <AlertBanner variant="success" appearance="subtle" title="Success (subtle)">Cargo release binary compiled cleanly.</AlertBanner>
            <AlertBanner variant="warning" appearance="outline" title="Warning (outline)">Token expires in 48 hours.</AlertBanner>
            <AlertBanner variant="error" appearance="solid" title="Error (solid)">Database connection pool exhausted.</AlertBanner>
        </div>
    );
}

export function AlertSizesDemo() {
    return (
        <div className="space-y-3 w-full max-w-lg">
            {(['sm', 'md', 'lg'] as const).map((sz) => (
                <AlertBanner key={sz} size={sz} variant="info" title={`AlertBanner size="${sz}"`}>
                    Compact to spacious callout proportions.
                </AlertBanner>
            ))}
        </div>
    );
}

export function ModalOverviewDemo() {
    const [open, setOpen] = React.useState(false);
    const [position, setPosition] = React.useState<ModalPosition>('center');
    const [dismissible, setDismissible] = React.useState(true);

    return (
        <div className="space-y-3 w-full max-w-lg text-center">
            <div className="flex flex-wrap items-center justify-center gap-1.5">
                {(['top', 'center', 'bottom'] as const).map((pos) => (
                    <Button
                        key={pos}
                        size="xs"
                        variant={position === pos ? 'primary' : 'secondary'}
                        onClick={() => {
                            setPosition(pos);
                            setOpen(true);
                        }}
                    >
                        {pos}
                    </Button>
                ))}
            </div>
            <div className="flex justify-center">
                <Button size="xs" variant="ghost" onClick={() => setDismissible((d) => !d)}>
                    Dismissible: {dismissible ? 'true (light-dismiss + Esc)' : 'false (shake feedback)'}
                </Button>
            </div>
            <Modal
                open={open}
                onOpenChange={setOpen}
                position={position}
                dismissible={dismissible}
                title={`Modal (${position})`}
                description={dismissible ? 'Click backdrop or press Escape to close.' : 'Backdrop click shakes the dialog instead of closing.'}
                footer={
                    <>
                        <Button variant="secondary" size="sm" onClick={() => setOpen(false)}>Cancel</Button>
                        <Button variant="primary" size="sm" onClick={() => setOpen(false)}>Confirm</Button>
                    </>
                }
            >
                <p className="text-sm text-muted-foreground">
                    Renders in the browser Top Layer via native <code className="font-mono">&lt;dialog&gt;</code> with automatic scroll locking.
                </p>
            </Modal>
        </div>
    );
}

export function ModalVariantsDemo() {
    const [variant, setVariant] = React.useState<ModalVariant | null>(null);

    return (
        <div className="flex flex-wrap items-center justify-center gap-2">
            {(['default', 'outline', 'ghost', 'flat', 'muted', 'elevated', 'container'] as const).map((v) => (
                <Button key={v} size="sm" variant="secondary" className="capitalize" onClick={() => setVariant(v)}>
                    {v}
                </Button>
            ))}
            <Modal
                open={variant !== null}
                onOpenChange={(next) => {
                    if (!next) setVariant(null);
                }}
                variant={variant ?? 'default'}
                title={`Modal variant="${variant}"`}
                description="Matches Card surface variants seamlessly."
                footer={<Button size="sm" onClick={() => setVariant(null)}>Close</Button>}
            >
                <p className="text-sm text-muted-foreground">Inspect backdrop border, elevation, and surface contrast.</p>
            </Modal>
        </div>
    );
}

export function ModalSizesDemo() {
    const [size, setSize] = React.useState<ModalSize | null>(null);

    return (
        <div className="flex flex-wrap items-center justify-center gap-2">
            {(['xs', 'sm', 'md', 'lg', 'xl', '2xl', '4xl', 'full'] as const).map((sz) => (
                <Button key={sz} size="sm" variant="secondary" onClick={() => setSize(sz)}>
                    size=&quot;{sz}&quot;
                </Button>
            ))}
            <Modal
                open={size !== null}
                onOpenChange={(next) => {
                    if (!next) setSize(null);
                }}
                size={size ?? 'md'}
                title={`Modal size="${size}"`}
                description="Responsive max-width scale from xs (20rem) to full viewport."
                footer={<Button size="sm" onClick={() => setSize(null)}>Done</Button>}
            >
                <p className="text-sm text-muted-foreground">
                    Supports xs, sm, md, lg, xl, 2xl, 3xl, 4xl, 5xl, 6xl, 7xl, and full.
                </p>
            </Modal>
        </div>
    );
}

export function SheetOverviewDemo() {
    const [open, setOpen] = React.useState(false);
    const [pos, setPos] = React.useState<SheetPosition>('right');

    return (
        <div className="flex flex-wrap items-center justify-center gap-2">
            {(['right', 'left', 'top', 'bottom'] as const).map((edge) => (
                <Button
                    key={edge}
                    size="sm"
                    variant="secondary"
                    className="capitalize"
                    onClick={() => {
                        setPos(edge);
                        setOpen(true);
                    }}
                >
                    Open {edge}
                </Button>
            ))}
            <Sheet
                open={open}
                onOpenChange={setOpen}
                position={pos}
                title={`Workspace Drawer (${pos})`}
                description="Edge-anchored Top-Layer drawer with smooth @starting-style animation."
                footer={
                    <>
                        <Button variant="secondary" size="sm" onClick={() => setOpen(false)}>Close</Button>
                        <Button variant="primary" size="sm" onClick={() => setOpen(false)}>Apply Filters</Button>
                    </>
                }
            >
                <p className="text-sm text-muted-foreground">Slide-over content stays crisp without z-index wars.</p>
            </Sheet>
        </div>
    );
}

export function SheetVariantsDemo() {
    const [variant, setVariant] = React.useState<SheetVariant | null>(null);

    return (
        <div className="flex flex-wrap items-center justify-center gap-2">
            {(['default', 'card', 'muted', 'sidebar'] as const).map((v) => (
                <Button key={v} size="sm" variant="secondary" className="capitalize" onClick={() => setVariant(v)}>
                    {v}
                </Button>
            ))}
            <Sheet
                open={variant !== null}
                onOpenChange={(next) => {
                    if (!next) setVariant(null);
                }}
                variant={variant ?? 'default'}
                title={`Sheet variant="${variant}"`}
                footer={<Button size="sm" onClick={() => setVariant(null)}>Close</Button>}
            >
                <p className="text-sm text-muted-foreground">Surface styling adapted for sidebars, drawers, and inspector panels.</p>
            </Sheet>
        </div>
    );
}

export function SheetSizesDemo() {
    const [size, setSize] = React.useState<SheetSize | null>(null);

    return (
        <div className="flex flex-wrap items-center justify-center gap-2">
            {(['sm', 'md', 'lg', 'xl', '2xl', 'full'] as const).map((sz) => (
                <Button key={sz} size="sm" variant="secondary" onClick={() => setSize(sz)}>
                    size=&quot;{sz}&quot;
                </Button>
            ))}
            <Sheet
                open={size !== null}
                onOpenChange={(next) => {
                    if (!next) setSize(null);
                }}
                size={size ?? 'md'}
                title={`Sheet size="${size}"`}
                footer={<Button size="sm" onClick={() => setSize(null)}>Close</Button>}
            >
                <p className="text-sm text-muted-foreground">Supports preset keywords and custom pixel numbers.</p>
            </Sheet>
        </div>
    );
}

export function TabsOverviewDemo() {
    const [layout, setLayout] = React.useState<'rows' | 'cols'>('rows');

    return (
        <div className="w-full max-w-xl space-y-3">
            <div className="flex justify-end">
                <Button size="xs" variant="secondary" onClick={() => setLayout((l) => (l === 'rows' ? 'cols' : 'rows'))}>
                    Layout: {layout}
                </Button>
            </div>
            <Tabs defaultValue="account" layout={layout}>
                <TabsList>
                    <TabsTrigger value="account" badge={2}>Account</TabsTrigger>
                    <TabsTrigger value="security">Security</TabsTrigger>
                    <TabsTrigger value="tokens" badge="New">API Tokens</TabsTrigger>
                </TabsList>
                <TabsPanels>
                    <TabsPanel value="account" className="text-sm text-muted-foreground">
                        Configure organization metadata and Inertia route prefixes.
                    </TabsPanel>
                    <TabsPanel value="security" className="text-sm text-muted-foreground">
                        Manage WebAuthn passkeys and 2FA enforcement policies.
                    </TabsPanel>
                    <TabsPanel value="tokens" className="text-sm text-muted-foreground">
                        Create scoped bearer keys with arrow-key roving focus across tabs.
                    </TabsPanel>
                </TabsPanels>
            </Tabs>
        </div>
    );
}

export function TabsVariantsDemo() {
    return (
        <div className="space-y-4 w-full max-w-xl">
            {(['pill', 'underline', 'button', 'sidebar'] as const).map((v) => (
                <Tabs key={v} defaultValue="a" variant={v} size="sm">
                    <TabsList>
                        <TabsTrigger value="a">{v}: Overview</TabsTrigger>
                        <TabsTrigger value="b">Analytics</TabsTrigger>
                        <TabsTrigger value="c">Logs</TabsTrigger>
                    </TabsList>
                    <TabsPanels>
                        <TabsPanel value="a" className="text-xs text-muted-foreground pt-1">Active tab panel for variant=&quot;{v}&quot;.</TabsPanel>
                        <TabsPanel value="b" className="text-xs text-muted-foreground pt-1">Analytics tab panel.</TabsPanel>
                        <TabsPanel value="c" className="text-xs text-muted-foreground pt-1">Logs tab panel.</TabsPanel>
                    </TabsPanels>
                </Tabs>
            ))}
        </div>
    );
}

export function TabsSizesDemo() {
    return (
        <div className="space-y-3 w-full max-w-lg">
            {(['xs', 'sm', 'md', 'lg', 'xl'] as const).map((sz) => (
                <Tabs key={sz} defaultValue="tab1" size={sz}>
                    <TabsList>
                        <TabsTrigger value="tab1">Size {sz}</TabsTrigger>
                        <TabsTrigger value="tab2">Second</TabsTrigger>
                    </TabsList>
                </Tabs>
            ))}
        </div>
    );
}

export function ToastOverviewDemo() {
    const toast = useVibeToast();
    const [position, setPosition] = React.useState<ToastPosition>('bottom-right');

    return (
        <div className="space-y-3 text-center">
            <div className="flex flex-wrap items-center justify-center gap-2">
                <Button size="sm" variant="success" onClick={() => toast.toast({ type: 'success', title: 'Saved', message: 'Settings synced with Axum.', position })}>
                    Success Toast
                </Button>
                <Button size="sm" variant="destructive" onClick={() => toast.toast({ type: 'error', title: 'Request Failed', message: 'Upstream timed out (504).', position })}>
                    Error Toast
                </Button>
                <Button size="sm" variant="warning" onClick={() => toast.toast({ type: 'warning', title: 'Rate Limit', message: '85% quota consumed.', position })}>
                    Warning Toast
                </Button>
                <Button size="sm" variant="info" onClick={() => toast.toast({ type: 'info', title: 'Queue', message: 'Background job queued.', position })}>
                    Info Toast
                </Button>
            </div>
            <div className="flex flex-wrap items-center justify-center gap-1.5">
                {(['top-left', 'top-right', 'top-center', 'bottom-left', 'bottom-right', 'bottom-center'] as const).map((pos) => (
                    <Button key={pos} size="xs" variant={position === pos ? 'primary' : 'ghost'} onClick={() => setPosition(pos)}>
                        {pos}
                    </Button>
                ))}
            </div>
        </div>
    );
}

const ROWS = [
    { id: 1, service: 'rust-gateway', region: 'ap-southeast-1', latency: '11ms', status: 'Healthy' },
    { id: 2, service: 'inertia-ssr', region: 'ap-southeast-1', latency: '14ms', status: 'Healthy' },
    { id: 3, service: 'worker-pdf', region: 'eu-central-1', latency: '42ms', status: 'Degraded' },
    { id: 4, service: 'edge-cache', region: 'us-east-1', latency: '9ms', status: 'Healthy' },
];

export function TableOverviewDemo() {
    const [page, setPage] = React.useState(1);
    const [empty, setEmpty] = React.useState(false);
    const pageRows = ROWS.slice((page - 1) * 2, page * 2);

    return (
        <div className="w-full space-y-3">
            <div className="flex justify-end">
                <Button size="xs" variant="secondary" onClick={() => setEmpty((v) => !v)}>
                    {empty ? 'Show Rows' : 'Preview Empty State'}
                </Button>
            </div>
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Service</TableHead>
                        <TableHead>Region</TableHead>
                        <TableHead>Latency</TableHead>
                        <TableHead>Status</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    {empty ? (
                        <TableEmpty colSpan={4} title="No matching nodes" description="Adjust filters or retry health check." />
                    ) : (
                        pageRows.map((row) => (
                            <TableRow key={row.id} clickable>
                                <TableCell className="font-mono font-medium">{row.service}</TableCell>
                                <TableCell>{row.region}</TableCell>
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
            {!empty ? <TablePagination page={page} totalPages={2} totalItems={ROWS.length} onPageChange={setPage} /> : null}
        </div>
    );
}

export function TableVariantsDemo() {
    const [variant, setVariant] = React.useState<'default' | 'striped' | 'bordered' | 'flush'>('striped');

    return (
        <div className="w-full space-y-3">
            <div className="flex flex-wrap gap-1.5 justify-end">
                {(['default', 'striped', 'bordered', 'flush'] as const).map((v) => (
                    <Button key={v} size="xs" variant={variant === v ? 'primary' : 'secondary'} onClick={() => setVariant(v)}>
                        {v}
                    </Button>
                ))}
            </div>
            <Table variant={variant} dense>
                <TableHeader>
                    <TableRow>
                        <TableHead>Route</TableHead>
                        <TableHead>Method</TableHead>
                        <TableHead align="right">Hits</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow><TableCell className="font-mono">/api/users</TableCell><TableCell>GET</TableCell><TableCell align="right">12,480</TableCell></TableRow>
                    <TableRow><TableCell className="font-mono">/api/billing</TableCell><TableCell>POST</TableCell><TableCell align="right">3,910</TableCell></TableRow>
                </TableBody>
            </Table>
        </div>
    );
}

const CHART_CONFIGS: Record<'bar' | 'line' | 'doughnut', ChartConfiguration> = {
    bar: {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [
                { label: 'Rust API', data: [42, 58, 64, 79, 86, 95] },
                { label: 'React SSR', data: [28, 41, 49, 55, 67, 74] },
            ],
        },
        options: { responsive: true, maintainAspectRatio: false },
    },
    line: {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{ label: 'Throughput (req/s)', data: [1200, 1480, 1390, 1720, 1950, 1610, 2100], tension: 0.35 }],
        },
        options: { responsive: true, maintainAspectRatio: false },
    },
    doughnut: {
        type: 'doughnut',
        data: {
            labels: ['Compute', 'Storage', 'Bandwidth', 'Edge'],
            datasets: [{ label: 'Spend', data: [45, 25, 18, 12] }],
        },
        options: { responsive: true, maintainAspectRatio: false },
    },
};

export function ChartShowcaseDemo() {
    const [kind, setKind] = React.useState<'bar' | 'line' | 'doughnut'>('bar');
    const [loading, setLoading] = React.useState(false);

    return (
        <div className="w-full space-y-4">
            <div className="flex flex-wrap items-center justify-between gap-2">
                <ButtonGroup>
                    {(['bar', 'line', 'doughnut'] as const).map((k) => (
                        <Button key={k} size="xs" variant={kind === k ? 'primary' : 'secondary'} className="capitalize" onClick={() => setKind(k)}>
                            {k}
                        </Button>
                    ))}
                </ButtonGroup>
                <Button size="xs" variant="secondary" onClick={() => setLoading((v) => !v)}>
                    {loading ? 'Show Live Chart' : 'Preview Loading Skeleton'}
                </Button>
            </div>
            <VibeChart
                config={CHART_CONFIGS[kind]}
                height={260}
                loading={loading}
                ariaLabel={`Vibe interactive ${kind} chart`}
            />
        </div>
    );
}
