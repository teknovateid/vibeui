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
    TableFooter,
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
    type AlertPosition,
    type CardVariant,
    type EmptyVariant,
    type ModalPosition,
    type ModalSize,
    type ModalVariant,
    type SheetPosition,
    type SheetSize,
    type SheetVariant,
    type TableVariant,
    type TabsVariant,
    type ToastPosition,
} from '../index';

function PlusIcon() {
    return (
        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
            <path strokeLinecap="round" d="M12 5v14M5 12h14" />
        </svg>
    );
}

function ArrowUpIcon() {
    return (
        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <path d="m5 12 7-7 7 7" />
            <path d="M12 19V5" />
        </svg>
    );
}

function DownloadIcon() {
    return (
        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
            <polyline points="7 10 12 15 17 10" />
            <line x1="12" x2="12" y1="15" y2="3" />
        </svg>
    );
}

function ArrowRightIcon() {
    return (
        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <path d="M5 12h14" />
            <path d="m12 5 7 7-7 7" />
        </svg>
    );
}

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
            {(['default', 'primary', 'secondary', 'outline', 'ghost', 'destructive', 'danger', 'success', 'warning', 'info'] as const).map((v) => (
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
                <Clipboard mode="inline" variant="secondary" value="npm install vibeui" buttonText="Copy Command" />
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
                    <Badge variant="success" dot className="rounded-full">Active</Badge>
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
                <Button variant="ghost">Logs</Button>
                <Button variant="primary">Scale Up</Button>
            </CardFooter>
        </Card>
    );
}

export function CardVariantDemo({ variant }: { variant: CardVariant }) {
    return (
        <div className="w-full max-w-sm">
            <Card variant={variant}>
                <CardHeader>
                    <CardTitle className="capitalize">{variant}</CardTitle>
                    <CardDescription>Surface variant=&quot;{variant}&quot;</CardDescription>
                </CardHeader>
                <CardContent className="text-xs text-muted-foreground">
                    Consistent padding, OKLCH borders, and surface elevation.
                </CardContent>
            </Card>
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
            action={<Button variant="primary">Create Deployment</Button>}
        />
    );
}

export function EmptyVariantDemo({ variant }: { variant: EmptyVariant }) {
    return (
        <div className="w-full max-w-md">
            <Empty
                variant={variant}
                title={`Variant "${variant}"`}
                description="Reusable empty state container."
            />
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
    const { alert, confirm } = useVibeAlert();
    const toast = useVibeToast();
    const [outcome, setOutcome] = React.useState('Ready');

    return (
        <div className="w-full max-w-xl space-y-4">
            <div className="flex flex-wrap items-center justify-center gap-3">
                <Button
                    variant="primary"
                    onClick={() =>
                        void alert({
                            type: 'success',
                            title: 'Changes Published',
                            message: 'Your workspace settings are live with centered ambient glow, blur, and built-in audio.',
                        }).then(() => setOutcome('Acknowledged'))
                    }
                >
                    Show Alert
                </Button>
                <Button
                    variant="secondary"
                    onClick={() =>
                        void confirm({
                            title: 'Archive Project?',
                            message: 'Members will lose write access until the project is restored.',
                            confirmText: 'Yes, Archive',
                            cancelText: 'Cancel',
                        }).then((ok) => {
                            setOutcome(ok ? 'Confirmed' : 'Cancelled');
                            if (ok) toast.success('Project archived successfully.');
                        })
                    }
                >
                    Confirm Action
                </Button>
                <Button
                    variant="secondary"
                    onClick={() =>
                        void alert({
                            type: 'info',
                            position: 'top-right',
                            blur: false,
                            title: 'Sync Completed',
                            message: 'Non-blocking corner alert rendered without backdrop blur.',
                        }).then(() => setOutcome('Corner closed'))
                    }
                >
                    Corner Notice
                </Button>
                <Badge variant="outline" className="font-mono text-xs">{outcome}</Badge>
            </div>
        </div>
    );
}

export function AlertTypesDemo() {
    const { info, success, warning, error } = useVibeAlert();
    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Button variant="info" onClick={() => void info('Version 2.4 updates have been deployed cleanly.', 'System Update')}>
                Info Alert
            </Button>
            <Button variant="success" onClick={() => void success('Your order payment has been verified.', 'Transaction Completed')}>
                Success Alert
            </Button>
            <Button variant="warning" onClick={() => void warning('Your current plan will expire in 3 days.', 'Subscription Warning')}>
                Warning Alert
            </Button>
            <Button variant="destructive" onClick={() => void error('The credentials provided do not match our records.', 'Authentication Failed')}>
                Error Alert
            </Button>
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

export function AlertBlurDemo() {
    const { alert } = useVibeAlert();
    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Button
                variant="destructive"
                onClick={() =>
                    void alert({
                        type: 'error',
                        blur: 'lg',
                        title: 'Centered Ambient Glow',
                        message: 'Intense backdrop blur (lg) paired with an ambient glow matching the alert type.',
                    })
                }
            >
                Blurred + Ambient (lg)
            </Button>
            <Button
                variant="secondary"
                onClick={() =>
                    void alert({
                        type: 'info',
                        blur: false,
                        title: 'Without Backdrop Blur',
                        message: 'Non-blocking without backdrop blur or ambient glow, keeping background UI clickable.',
                    })
                }
            >
                Without Blur (false)
            </Button>
            <Button
                variant="secondary"
                onClick={() =>
                    void alert({
                        type: 'warning',
                        blur: 'none',
                        blocking: true,
                        title: 'Dimmed Scrim, No Blur',
                        message: 'Combines blur: "none" with blocking: true for a dark overlay without Gaussian blur.',
                    })
                }
            >
                Dimmed Backdrop Without Blur
            </Button>
            <Button
                variant="secondary"
                onClick={() =>
                    void alert({
                        type: 'success',
                        position: 'top-right',
                        blur: 'md',
                        title: 'Top-Right Subtle Ambient',
                        message: 'Non-centered alerts automatically switch from the full halo to a subtle colored ambient edge.',
                    })
                }
            >
                Corner With Subtle Ambient
            </Button>
        </div>
    );
}

export function AlertSoundTimeoutDemo() {
    const { alert } = useVibeAlert();
    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Button
                variant="primary"
                onClick={() =>
                    void alert({
                        type: 'success',
                        title: 'Built-in Default Audio',
                        message: 'Plays /vibe/sounds/alert-toast-success.mp3 automatically matching Blade, with Web Audio fallback.',
                    })
                }
            >
                Default Sound (MP3)
            </Button>
            <Button
                variant="secondary"
                onClick={() =>
                    void alert({
                        type: 'success',
                        sound: 'chime',
                        title: 'Chime Preset',
                        message: 'Synthesized directly in the browser via Web Audio API ("chime", "pop", or "beep").',
                    })
                }
            >
                Preset Sound (Chime)
            </Button>
            <Button
                variant="secondary"
                onClick={() =>
                    void alert({
                        type: 'info',
                        sound: '/vibe/sounds/mixkit-software-interface-remove-2576.wav',
                        title: 'Custom Audio URL',
                        message: 'Played using the configured WAV/MP3 path or external audio URL.',
                    })
                }
            >
                Custom Audio URL
            </Button>
            <Button
                variant="secondary"
                onClick={() =>
                    void alert({
                        type: 'success',
                        sound: false,
                        title: 'Silent Alert',
                        message: 'Audio feedback is silenced cleanly using sound: false.',
                    })
                }
            >
                Without Sound (Muted)
            </Button>
            <Button
                variant="secondary"
                onClick={() =>
                    void alert({
                        type: 'warning',
                        timeout: 3000,
                        title: 'Auto-Dismiss (3000ms)',
                        message: 'Closes automatically after 3 seconds and pauses countdown while hovering.',
                    })
                }
            >
                Auto-Dismiss (3s)
            </Button>
        </div>
    );
}

const ALERT_POSITIONS: Array<{ pos: AlertPosition; label: string; primary?: boolean }> = [
    { pos: 'top-left', label: 'Top Left' },
    { pos: 'top-center', label: 'Top Center' },
    { pos: 'top-right', label: 'Top Right' },
    { pos: 'center', label: 'Center (Default)', primary: true },
    { pos: 'bottom-left', label: 'Bottom Left' },
    { pos: 'bottom-center', label: 'Bottom Center' },
    { pos: 'bottom-right', label: 'Bottom Right' },
];

export function AlertPositionsDemo() {
    const { alert } = useVibeAlert();
    const rocketSvg = (
        <svg className="size-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
            <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09Z" />
            <path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2Z" />
            <path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0" />
            <path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5" />
        </svg>
    );

    return (
        <div className="w-full max-w-xl space-y-6">
            <div className="space-y-3">
                <p className="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                    Screen Anchors (7 Positions)
                </p>
                <div className="max-w-md mx-auto grid grid-cols-3 gap-2">
                    {ALERT_POSITIONS.map((item) =>
                        item.primary ? (
                            <React.Fragment key={item.pos}>
                                <div />
                                <Button
                                    variant="primary"
                                    onClick={() =>
                                        void alert({
                                            position: item.pos,
                                            type: 'info',
                                            title: 'Position Dialog',
                                            message: 'Alert dialog positioned at Center.',
                                        })
                                    }
                                >
                                    {item.label}
                                </Button>
                                <div />
                            </React.Fragment>
                        ) : (
                            <Button
                                key={item.pos}
                                variant="secondary"
                                onClick={() =>
                                    void alert({
                                        position: item.pos,
                                        type: 'info',
                                        title: 'Position Dialog',
                                        message: `Alert dialog positioned at ${item.pos}.`,
                                    })
                                }
                            >
                                {item.label}
                            </Button>
                        ),
                    )}
                </div>
            </div>

            <div className="border-t border-border/60 pt-5 space-y-3">
                <p className="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                    Body Alignment & Custom Icon
                </p>
                <div className="flex flex-wrap items-center justify-center gap-3">
                    <Button
                        variant="secondary"
                        onClick={() =>
                            void alert({
                                type: 'info',
                                align: 'start',
                                title: 'Left-Aligned Alert',
                                message: 'Uses align: "start" with left-aligned body copy and trailing action buttons.',
                            })
                        }
                    >
                        Align Start (Left)
                    </Button>
                    <Button
                        variant="secondary"
                        onClick={() =>
                            void alert({
                                type: 'info',
                                align: 'end',
                                title: 'Right-Aligned Alert',
                                message: 'Uses align: "end" to align icon, heading, and actions cleanly right.',
                            })
                        }
                    >
                        Align End (Right)
                    </Button>
                    <Button
                        variant="secondary"
                        onClick={() =>
                            void alert({
                                type: 'success',
                                icon: rocketSvg,
                                title: 'Deployment Ready',
                                message: 'Custom SVG icons inherit the semantic alert color without extra circular borders.',
                            })
                        }
                    >
                        Custom SVG Icon
                    </Button>
                </div>
            </div>
        </div>
    );
}

export function AlertButtonsDemo() {
    const { alert } = useVibeAlert();
    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Button
                variant="secondary"
                onClick={() =>
                    void alert({
                        type: 'warning',
                        title: 'Save Changes?',
                        message: 'Action buttons sit side-by-side in a horizontal row.',
                        buttonLayout: 'row',
                        showCancel: true,
                        confirmText: 'Save',
                        cancelText: 'Discard',
                    })
                }
            >
                Horizontal Row
            </Button>
            <Button
                variant="secondary"
                onClick={() =>
                    void alert({
                        type: 'info',
                        title: 'Choose Verification Method',
                        message: 'Action buttons stack vertically for touch-friendly primary and cancel choices.',
                        buttonLayout: 'col',
                        showCancel: true,
                        confirmText: 'Action 1',
                        cancelText: 'Action 2',
                    })
                }
            >
                Vertical Column
            </Button>
            <Button
                variant="secondary"
                onClick={() =>
                    void alert({
                        type: 'warning',
                        closeOnOutside: false,
                        timeout: false,
                        title: 'Action Required',
                        message: 'Clicking outside or pressing Esc shakes the dialog instead of closing (closeOnOutside: false).',
                    })
                }
            >
                Locked Outside Click
            </Button>
        </div>
    );
}

export function AlertAnimationDemo() {
    const { alert } = useVibeAlert();
    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Button variant="destructive" onClick={() => void alert({ type: 'error', animation: 'shake', title: 'Validation Failed!', message: 'Horizontal shake motion highlights critical errors.' })}>
                Shake (Error)
            </Button>
            <Button variant="success" onClick={() => void alert({ type: 'success', animation: 'pop', title: 'Action Successful!', message: 'Elastic pop entrance effect.' })}>
                Pop (Success)
            </Button>
            <Button variant="warning" onClick={() => void alert({ type: 'warning', animation: 'pulse', title: 'Attention Required!', message: 'Soft warning pulse animation.' })}>
                Pulse (Warning)
            </Button>
            <Button variant="info" onClick={() => void alert({ type: 'info', animation: 'wobble', title: 'New Tip Available', message: 'Light wobble motion for gentle notices.' })}>
                Wobble (Info)
            </Button>
            <Button variant="secondary" onClick={() => void alert({ type: 'success', animation: 'auto', title: 'Auto-Mapped Animation', message: 'Uses animation: "auto" tailored automatically to alert type.' })}>
                Auto by Type
            </Button>
        </div>
    );
}

export function AlertPersistDemo() {
    const { alert, reset } = useVibeAlert();
    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Button
                variant="secondary"
                onClick={() =>
                    void alert({
                        id: 'demo-persist-alert',
                        persist: true,
                        type: 'info',
                        timeout: false,
                        confirmText: 'OK',
                        title: 'Cookie & Privacy Policy',
                        message: 'This persistent alert remembers its open state across reloads in localStorage until acknowledged.',
                    })
                }
            >
                Open Persistent (localStorage)
            </Button>
            <Button
                variant="secondary"
                onClick={() =>
                    void alert({
                        id: 'demo-session-alert',
                        persist: 'session',
                        type: 'warning',
                        timeout: false,
                        confirmText: 'OK',
                        title: 'Session Notice',
                        message: 'Stored in sessionStorage only until the browser tab closes.',
                    })
                }
            >
                Open Session-Only Alert
            </Button>
            <Button
                variant="secondary"
                onClick={() => {
                    reset('demo-persist-alert');
                    reset('demo-session-alert');
                    void alert({
                        type: 'success',
                        title: 'Storage Cleared',
                        message: 'Cleared stored persistent alert state via reset().',
                    });
                }}
            >
                Reset Stored State
            </Button>
        </div>
    );
}

export function AlertProgrammaticDemo() {
    const { success, error, warning, info, confirm, closeAll } = useVibeAlert();
    const toast = useVibeToast();

    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Button variant="success" onClick={() => void success('Your data has been safely saved.', 'Operation Succeeded')}>
                Success
            </Button>
            <Button variant="destructive" onClick={() => void error('Failed to process transaction. Please try again.', 'An Error Occurred')}>
                Error
            </Button>
            <Button variant="warning" onClick={() => void warning('Your session is about to expire in a few minutes.', 'Security Warning')}>
                Warning
            </Button>
            <Button variant="info" onClick={() => void info('Server maintenance is scheduled for tonight at 00:00.', 'Important Notice')}>
                Info
            </Button>
            <Button
                variant="secondary"
                onClick={() =>
                    void confirm({
                        title: 'Confirm Proceed Action',
                        message: 'Are you sure you want to proceed with this action?',
                        confirmText: 'Yes, Proceed',
                    }).then((ok) => {
                        if (ok) toast.success('Action successfully confirmed!');
                    })
                }
            >
                Confirm
            </Button>
            <Button variant="secondary" onClick={() => closeAll()}>
                Close All (closeAll)
            </Button>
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
                        <Button variant="secondary" onClick={() => setOpen(false)}>Cancel</Button>
                        <Button variant="primary" onClick={() => setOpen(false)}>Confirm</Button>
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
                <Button key={v} variant="secondary" className="capitalize" onClick={() => setVariant(v)}>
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
                footer={<Button onClick={() => setVariant(null)}>Close</Button>}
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
                <Button key={sz} variant="secondary" onClick={() => setSize(sz)}>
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
                footer={<Button onClick={() => setSize(null)}>Done</Button>}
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
                        <Button variant="secondary" onClick={() => setOpen(false)}>Close</Button>
                        <Button variant="primary" onClick={() => setOpen(false)}>Apply Filters</Button>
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
                <Button key={v} variant="secondary" className="capitalize" onClick={() => setVariant(v)}>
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
                footer={<Button onClick={() => setVariant(null)}>Close</Button>}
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
                <Button key={sz} variant="secondary" onClick={() => setSize(sz)}>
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
                footer={<Button onClick={() => setSize(null)}>Close</Button>}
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

export function TabsVariantDemo({ variant }: { variant: TabsVariant }) {
    return (
        <div className="w-full max-w-xl">
            <Tabs defaultValue="a" variant={variant}>
                <TabsList>
                    <TabsTrigger value="a">{variant}: Overview</TabsTrigger>
                    <TabsTrigger value="b">Analytics</TabsTrigger>
                    <TabsTrigger value="c">Logs</TabsTrigger>
                </TabsList>
                <TabsPanels>
                    <TabsPanel value="a" className="text-xs text-muted-foreground pt-1">Active tab panel for variant=&quot;{variant}&quot;.</TabsPanel>
                    <TabsPanel value="b" className="text-xs text-muted-foreground pt-1">Analytics tab panel.</TabsPanel>
                    <TabsPanel value="c" className="text-xs text-muted-foreground pt-1">Logs tab panel.</TabsPanel>
                </TabsPanels>
            </Tabs>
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
                <Button variant="success" onClick={() => toast.toast({ type: 'success', title: 'Saved', message: 'Settings synced with Axum.', position })}>
                    Success Toast
                </Button>
                <Button variant="destructive" onClick={() => toast.toast({ type: 'error', title: 'Request Failed', message: 'Upstream timed out (504).', position })}>
                    Error Toast
                </Button>
                <Button variant="warning" onClick={() => toast.toast({ type: 'warning', title: 'Rate Limit', message: '85% quota consumed.', position })}>
                    Warning Toast
                </Button>
                <Button variant="info" onClick={() => toast.toast({ type: 'info', title: 'Queue', message: 'Background job queued.', position })}>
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
                                    <Badge variant={row.status === 'Healthy' ? 'success' : 'warning'} dot className="rounded-full">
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

export function TableVariantDemo({ variant }: { variant: TableVariant }) {
    return (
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
                <TableRow><TableCell className="font-mono">/api/metrics</TableCell><TableCell>GET</TableCell><TableCell align="right">8,742</TableCell></TableRow>
            </TableBody>
        </Table>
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

export function ChartOverviewDemo() {
    const [loading, setLoading] = React.useState(false);

    return (
        <div className="w-full space-y-4">
            <div className="flex items-center justify-end">
                <Button size="xs" variant="secondary" onClick={() => setLoading((v) => !v)}>
                    {loading ? 'Show Live Chart' : 'Preview Loading Skeleton'}
                </Button>
            </div>
            <VibeChart
                config={CHART_CONFIGS.bar}
                height={260}
                loading={loading}
                ariaLabel="Vibe metrics bar chart"
            />
        </div>
    );
}

export function ChartVariantDemo({ kind }: { kind: 'bar' | 'line' | 'doughnut' }) {
    return (
        <VibeChart
            config={CHART_CONFIGS[kind]}
            height={260}
            ariaLabel={`Vibe ${kind} chart`}
        />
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

export function BadgeIndicatorsDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            <Badge variant="success" dot>Operational</Badge>
            <Badge variant="success" dot dotPulse>Streaming</Badge>
            <Badge variant="warning" animation="pulse">Indexing</Badge>
            <Badge variant="destructive" dot dotPulse>Degraded</Badge>
        </div>
    );
}

export function BadgeAffixesDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            <Badge variant="primary" className="rounded-full" prefix="v">2.4.0</Badge>
            <Badge variant="secondary" suffix="ms">14.2</Badge>
            <Badge variant="info" href="/docs/react/badge">Clickable Link Badge</Badge>
        </div>
    );
}

export function BadgeDismissDemo() {
    const [tags, setTags] = React.useState(['React 19', 'Inertia v3', 'Rust Axum', 'Tailwind v4']);

    return (
        <div className="space-y-3">
            <div className="flex flex-wrap items-center gap-2">
                {tags.map((tag) => (
                    <Badge
                        key={tag}
                        variant="secondary"
                        className="rounded-full"
                        onDismiss={() => setTags((prev) => prev.filter((x) => x !== tag))}
                        dismissLabel={`Remove ${tag}`}
                    >
                        {tag}
                    </Badge>
                ))}
            </div>
            {tags.length < 4 ? (
                <Button size="xs" variant="secondary" onClick={() => setTags(['React 19', 'Inertia v3', 'Rust Axum', 'Tailwind v4'])}>
                    Restore Badges
                </Button>
            ) : null}
        </div>
    );
}

export function AvatarShapesDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-4">
            <Avatar name="Fahril Dev" shape="circle" indicator="online" />
            <Avatar name="Lina Ops" shape="square" indicator="busy" color="info" />
            <Avatar initials="VX" shape="square" indicator="away" color="warning" />
            <Avatar src="/invalid-avatar.jpg" name="Broken Src" indicator="offline" />
        </div>
    );
}

export function AvatarGroupDemo() {
    return (
        <div className="space-y-4">
            <AvatarGroup size="md" max={3}>
                <Avatar name="Alice Ray" color="primary" />
                <Avatar name="Bob Chen" color="success" />
                <Avatar name="Cara Lin" color="warning" />
                <Avatar name="Dan Park" color="info" />
                <Avatar name="Eva Wu" color="danger" />
            </AvatarGroup>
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

export function ClipboardModesDemo() {
    const toast = useVibeToast();

    return (
        <div className="space-y-4 w-full max-w-lg">
            <Clipboard
                mode="box"
                variant="code"
                label="Publish Command"
                prefix="$"
                value="npx vibeui add modal table toast"
                onCopy={(v) => toast.success(`Copied: ${v}`)}
            />
            <Clipboard
                mode="box"
                masked
                label="Webhook Secret"
                value="whsec_live_9f8a7c6b5e4d"
                description="Rendered masked until copied cleanly to clipboard."
            />
            <div className="flex items-center gap-3">
                <Clipboard mode="inline" variant="secondary" buttonText="Copy License Key" copiedText="Copied!" value="VIBE-2026-PRO" />
            </div>
        </div>
    );
}

export function ClipboardBubblesDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-3 py-4">
            <Clipboard mode="inline" variant="secondary" bubble="top" buttonText="Bubble Top" value="top" />
            <Clipboard mode="inline" variant="secondary" bubble="bottom" buttonText="Bubble Bottom" value="bottom" />
            <Clipboard mode="inline" variant="secondary" bubble="left" buttonText="Bubble Left" value="left" />
            <Clipboard mode="inline" variant="secondary" bubble="right" buttonText="Bubble Right" value="right" />
        </div>
    );
}

export function ClipboardBankAccountDemo() {
    const toast = useVibeToast();

    return (
        <Card className="w-full max-w-xl p-5 sm:p-6">
            <div className="flex items-start justify-between gap-3">
                <div>
                    <p className="text-xs font-medium uppercase tracking-wider text-muted-foreground">Bank Mandiri · Virtual Account</p>
                    <p className="mt-0.5 text-sm font-medium text-foreground">PT Teknovate Digital Indonesia</p>
                </div>
                <Badge variant="info">Instant Verification</Badge>
            </div>

            <div className="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 rounded-xl border border-border/80 bg-muted/40 px-4 py-3.5">
                <span className="font-mono text-xl sm:text-3xl font-bold tracking-wide tabular-nums text-foreground select-all">
                    8801 2345 6789 0120
                </span>
                <Clipboard
                    mode="inline"
                    variant="secondary"
                    bubble="top"
                    buttonText="Copy"
                    copiedText="Copied"
                    value="8801234567890120"
                    className="shrink-0 self-start sm:self-auto"
                    onCopy={() => toast.success('Account number copied to clipboard.')}
                />
            </div>
        </Card>
    );
}

export function CardAlertDemo() {
    return (
        <div className="space-y-3 w-full max-w-xl">
            <CardAlert variant="info" appearance="subtle" title="Subtle Banner" description="Soft contextual info banner inside cards." />
            <CardAlert variant="success" appearance="accent-left" title="Accent-Left Success" description="Highlighted left accent rule for deployment events." dismissible />
            <CardAlert variant="warning" appearance="outline" title="Outline Quota Warning" description="Usage at 85% of monthly compute quota." />
            <CardAlert variant="destructive" appearance="solid" title="Solid Critical" description="Billing webhook signature verification failed." />
        </div>
    );
}

export function CardCompositionDemo() {
    return (
        <Card className="w-full max-w-md mx-auto">
            <CardHeader>
                <div className="flex items-center justify-between gap-2">
                    <CardTitle>Axum Cluster Node</CardTitle>
                    <Badge variant="success" dot dotPulse>Healthy</Badge>
                </div>
                <CardDescription>ap-southeast-1 · Rust 2024 Release Binary</CardDescription>
            </CardHeader>
            <CardContent className="space-y-3">
                <CardAlert variant="info" appearance="subtle" title="SSR Warmup Active" description="Zero cold starts detected across 4 workers." />
                <div className="flex justify-between text-xs">
                    <span className="text-muted-foreground">p99 Latency</span>
                    <span className="font-mono font-semibold">4.2 ms</span>
                </div>
            </CardContent>
            <CardFooter className="justify-end gap-2">
                <Button variant="secondary">View Logs</Button>
                <Button variant="primary">Scale Node</Button>
            </CardFooter>
        </Card>
    );
}

export function SeparatorContextDemo() {
    return (
        <div className="w-full max-w-md space-y-5 rounded-xl border border-border bg-card p-5">
            <Button className="w-full" variant="secondary">Continue with GitHub SSO</Button>
            <Separator text="OR CONTINUE WITH EMAIL" />
            <div className="flex items-center justify-between gap-3 text-xs text-muted-foreground h-6">
                <span>Terms of Service</span>
                <Separator orientation="vertical" />
                <span>Privacy Policy</span>
                <Separator orientation="vertical" />
                <span>Security SOC2</span>
            </div>
        </div>
    );
}

export function SkeletonToggleDemo() {
    const [ready, setReady] = React.useState(false);

    return (
        <div className="w-full max-w-md space-y-4">
            <Button size="xs" variant="secondary" onClick={() => setReady((r) => !r)}>
                {ready ? 'Reset to Loading' : 'Simulate Data Loaded'}
            </Button>
            {ready ? (
                <Card>
                    <CardHeader>
                        <CardTitle>Telemetry Report Ready</CardTitle>
                        <CardDescription>Loaded cleanly after async Inertia partial reload.</CardDescription>
                    </CardHeader>
                </Card>
            ) : (
                <div className="space-y-3 rounded-xl border border-border p-4">
                    <div className="flex items-center gap-3">
                        <Skeleton variant="avatar" />
                        <div className="flex-1 space-y-2">
                            <Skeleton variant="text" width="60%" />
                            <Skeleton variant="text" width="40%" animated={false} />
                        </div>
                    </div>
                    <Skeleton variant="rect" height="68px" />
                </div>
            )}
        </div>
    );
}

export function EmptyCustomDemo() {
    const toast = useVibeToast();

    return (
        <Empty
            variant="card"
            size="lg"
            title="No Webhook Endpoints Yet"
            description="Create a signed endpoint to receive real-time billing events from Axum."
            icon={
                <svg className="size-7 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                </svg>
            }
            action={
                <div className="flex flex-wrap gap-2">
                    <Button variant="secondary" onClick={() => toast.info('Opened CLI docs')}>
                        CLI Instructions
                    </Button>
                    <Button variant="primary" onClick={() => toast.success('Created endpoint')}>
                        Add Endpoint
                    </Button>
                </div>
            }
        />
    );
}

export function ModalPositionsDemo() {
    const [pos, setPos] = React.useState<ModalPosition | null>(null);
    const [staticOpen, setStaticOpen] = React.useState(false);

    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            {(['top', 'center', 'bottom'] as const).map((p) => (
                <Button key={p} variant="secondary" onClick={() => setPos(p)}>
                    position=&quot;{p}&quot;
                </Button>
            ))}
            <Button variant="primary" onClick={() => setStaticOpen(true)}>
                Non-Dismissible (Shake)
            </Button>

            <Modal
                open={pos !== null}
                onOpenChange={(open) => { if (!open) setPos(null); }}
                position={pos ?? 'center'}
                title={`Modal position="${pos}"`}
                description="Rendered in native HTML <dialog> Top Layer."
                footer={<Button variant="secondary" onClick={() => setPos(null)}>Close</Button>}
            >
                <p className="text-sm text-muted-foreground">Aligned cleanly inside viewport with Escape & backdrop dismissal.</p>
            </Modal>

            <Modal
                open={staticOpen}
                onOpenChange={setStaticOpen}
                dismissible={false}
                showClose={false}
                title="Confirm Security Action"
                description="Clicking backdrop or pressing Escape triggers shake feedback instead of closing."
                footer={<Button variant="primary" onClick={() => setStaticOpen(false)}>Acknowledge</Button>}
            >
                <p className="text-sm text-muted-foreground">Critical confirmations stay anchored until an explicit button is clicked.</p>
            </Modal>
        </div>
    );
}

export function ModalCompositionDemo() {
    const [open, setOpen] = React.useState(false);

    return (
        <div>
            <Button variant="secondary" onClick={() => setOpen(true)}>
                Open Scrollable Legal Modal
            </Button>
            <Modal
                open={open}
                onOpenChange={setOpen}
                size="lg"
                title="Data Processing Addendum"
                description="Subcomponents handle overflow scrolling inside long compliance copy."
                footer={
                    <>
                        <Button variant="secondary" onClick={() => setOpen(false)}>Decline</Button>
                        <Button variant="primary" onClick={() => setOpen(false)}>Accept Terms</Button>
                    </>
                }
            >
                <div className="max-h-52 overflow-y-auto space-y-3 pr-1 text-sm text-muted-foreground">
                    <p>Clause 1 — All tenant records persist encrypted at rest inside PostgreSQL 17 volumes.</p>
                    <p>Clause 2 — Telemetry retention automatically rotates every 90 calendar days.</p>
                    <p>Clause 3 — Webhook retries enforce exponential backoff up to 24 hours.</p>
                    <p>Clause 4 — Audit events emit structured JSON logs with HMAC SHA-256 verification headers.</p>
                    <p>Clause 5 — Workspace owners may export complete SQL snapshots on demand.</p>
                </div>
            </Modal>
        </div>
    );
}

export function SheetEdgesDemo() {
    const [edge, setEdge] = React.useState<SheetPosition | null>(null);
    const [lockedOpen, setLockedOpen] = React.useState(false);

    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            {(['left', 'right', 'top', 'bottom'] as const).map((pos) => (
                <Button key={pos} variant="secondary" onClick={() => setEdge(pos)}>
                    position=&quot;{pos}&quot;
                </Button>
            ))}
            <Button variant="primary" onClick={() => setLockedOpen(true)}>
                Static Drawer
            </Button>

            <Sheet
                open={edge !== null}
                onOpenChange={(next) => { if (!next) setEdge(null); }}
                position={edge ?? 'right'}
                title={`Sheet edge "${edge}"`}
                description="Top-Layer dialog panel anchored cleanly to viewport edge."
                footer={<Button variant="secondary" onClick={() => setEdge(null)}>Close</Button>}
            >
                <p className="text-sm text-muted-foreground">Swipe/Escape/backdrop dismiss works automatically when dismissible=true.</p>
            </Sheet>

            <Sheet
                open={lockedOpen}
                onOpenChange={setLockedOpen}
                dismissible={false}
                showClose={false}
                title="Unfinished Draft Guard"
                description="dismissible={false} protects edits from accidental Escape or click-outside."
                footer={<Button variant="primary" onClick={() => setLockedOpen(false)}>Done Editing</Button>}
            >
                <p className="text-sm text-muted-foreground">Close explicitly using footer actions.</p>
            </Sheet>
        </div>
    );
}

export function TabsFittedControlledDemo() {
    const [tab, setTab] = React.useState('api');

    return (
        <div className="w-full max-w-xl space-y-4">
            <Tabs value={tab} onValueChange={setTab} fitted variant="pill">
                <TabsList>
                    <TabsTrigger value="api" badge="v3">API Routes</TabsTrigger>
                    <TabsTrigger value="webhooks" badge={4} badgeVariant="info">Webhooks</TabsTrigger>
                    <TabsTrigger value="billing" disabled>Billing (Locked)</TabsTrigger>
                </TabsList>
                <TabsPanels>
                    <TabsPanel value="api" className="text-xs text-muted-foreground">Controlled tab active: api (Home/End/Arrow keys navigate triggers cleanly).</TabsPanel>
                    <TabsPanel value="webhooks" className="text-xs text-muted-foreground">4 active signed webhook destinations configured.</TabsPanel>
                    <TabsPanel value="billing">Locked</TabsPanel>
                </TabsPanels>
            </Tabs>
        </div>
    );
}

export function AlertPromiseDemo() {
    const { alert, confirm } = useVibeAlert();
    const [result, setResult] = React.useState('No dialog resolved yet');

    return (
        <div className="space-y-4 w-full max-w-xl">
            <div className="flex flex-wrap items-center gap-2.5">
                <Button
                    variant="secondary"
                    onClick={async () => {
                        const ok = await alert({
                            type: 'success',
                            title: 'Deployment Complete',
                            message: 'All 4 Axum nodes passed health checks.',
                            confirmText: 'Nice!',
                        });
                        setResult(`alert() resolved: ${String(ok)}`);
                    }}
                >
                    Trigger Async Alert
                </Button>
                <Button
                    variant="destructive"
                    onClick={async () => {
                        const confirmed = await confirm({
                            title: 'Delete Environment?',
                            message: 'Staging containers and ephemeral volumes will be destroyed.',
                            confirmText: 'Yes, Destroy',
                            cancelText: 'Keep Environment',
                            destructive: true,
                        });
                        setResult(`confirm() resolved: ${String(confirmed)}`);
                    }}
                >
                    Trigger Destructive Confirm
                </Button>
                <Badge variant="outline" className="font-mono text-xs">{result}</Badge>
            </div>
            <AlertBanner variant="warning" appearance="outline" title="Maintenance Notice">
                Scheduled database compaction begins Sunday at 02:00 UTC.
            </AlertBanner>
        </div>
    );
}

export function ToastOptionsDemo() {
    const toast = useVibeToast();

    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            <Button
                variant="secondary"
                onClick={() => toast.toast({ type: 'info', title: 'Top-Center Toast', message: 'Moved stack temporarily to top-center.', position: 'top-center', timeout: 2500 })}
            >
                Position Top-Center
            </Button>
            <Button
                variant="secondary"
                onClick={() => toast.toast({ type: 'warning', title: 'Persistent Notice (timeout: 0)', message: 'Stays mounted until clicked or dismissed.', timeout: 0 })}
            >
                Persistent Toast (0ms)
            </Button>
            <Button variant="secondary" onClick={() => toast.dismiss()}>
                Clear All Toasts
            </Button>
        </div>
    );
}

export function TableStickyEmptyDemo() {
    const [selectedId, setSelectedId] = React.useState<number | null>(1);
    const rows = [
        { id: 1, service: 'auth-edge', region: 'sin-1', status: 'Healthy', latency: '4.1 ms' },
        { id: 2, service: 'billing-core', region: 'iad-1', status: 'Healthy', latency: '9.8 ms' },
        { id: 3, service: 'webhook-queue', region: 'fra-1', status: 'Degraded', latency: '48.2 ms' },
        { id: 4, service: 'pdf-renderer', region: 'sin-1', status: 'Healthy', latency: '19.4 ms' },
    ];

    return (
        <Table dense caption="Clickable & selected rows with sticky header and summary footer" wrapperClassName="max-h-56 overflow-y-auto">
            <TableHeader sticky>
                <TableRow>
                    <TableHead>Service</TableHead>
                    <TableHead>Region</TableHead>
                    <TableHead align="center">Status</TableHead>
                    <TableHead align="right">p99 Latency</TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                {rows.map((r) => (
                    <TableRow key={r.id} clickable selected={selectedId === r.id} onClick={() => setSelectedId(r.id)}>
                        <TableCell variant="strong" nowrap>{r.service}</TableCell>
                        <TableCell variant="muted">{r.region}</TableCell>
                        <TableCell align="center">
                            <Badge size="xs" variant={r.status === 'Healthy' ? 'success' : 'warning'}>{r.status}</Badge>
                        </TableCell>
                        <TableCell align="right" className="font-mono">{r.latency}</TableCell>
                    </TableRow>
                ))}
            </TableBody>
            <TableFooter>
                <TableRow>
                    <TableCell colSpan={3}>Total Services</TableCell>
                    <TableCell align="right" className="font-mono">4 active</TableCell>
                </TableRow>
            </TableFooter>
        </Table>
    );
}

export function TableEmptyDemo() {
    return (
        <Table variant="default">
            <TableHeader>
                <TableRow>
                    <TableHead>Invoice ID</TableHead>
                    <TableHead>Customer</TableHead>
                    <TableHead align="right">Amount</TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableEmpty colSpan={3} title="No invoices match filters" description="Reset query filters or generate a manual invoice row.">
                    <Button size="xs" variant="secondary">Clear Filters</Button>
                </TableEmpty>
            </TableBody>
        </Table>
    );
}

export function StatTrendsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-3 gap-4 w-full">
            <Stat
                label="Monthly Recurring"
                value="Rp 128,4M"
                change="+18.4%"
                trend="up"
                description="Compared to prior 30d billing cycle"
            />
            <Stat
                label="p99 Error Rate"
                value="0.04%"
                change="-0.12%"
                trend="down"
                variant="outline"
                description="Fewer edge 5xx alerts triggered"
            />
            <Stat
                label="Active Seats"
                value="412"
                change="0%"
                trend="neutral"
                variant="elevated"
                description="Unchanged since Monday snapshot"
            />
        </div>
    );
}

export function ChartDatasetDemo() {
    const [dataset, setDataset] = React.useState<'revenue' | 'latency'>('revenue');

    const config = React.useMemo<ChartConfiguration>(
        () =>
            dataset === 'revenue'
                ? {
                      type: 'bar',
                      data: {
                          labels: ['Q1', 'Q2', 'Q3', 'Q4'],
                          datasets: [{ label: 'ARR ($k)', data: [42, 68, 91, 128] }],
                      },
                  }
                : {
                      type: 'line',
                      data: {
                          labels: ['Mon', 'Tue', 'Wed', 'Thu'],
                          datasets: [{ label: 'p99 ms', data: [14.2, 11.8, 12.6, 9.4], tension: 0.35 }],
                      },
                  },
        [dataset],
    );

    return (
        <div className="w-full space-y-4">
            <div className="flex gap-2">
                <Button size="xs" variant={dataset === 'revenue' ? 'primary' : 'secondary'} onClick={() => setDataset('revenue')}>
                    Quarterly ARR (Bar)
                </Button>
                <Button size="xs" variant={dataset === 'latency' ? 'primary' : 'secondary'} onClick={() => setDataset('latency')}>
                    API Latency (Line)
                </Button>
            </div>
            <VibeChart config={config} height={240} ariaLabel="Dynamic dataset chart" />
        </div>
    );
}
