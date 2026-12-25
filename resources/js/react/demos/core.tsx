import * as React from 'react';
import {
    AlertBanner,
    Avatar,
    AvatarGroup,
    Badge,
    Button,
    Card,
    CardAlert,
    CardContent,
    CardDescription,
    CardEmpty,
    CardFooter,
    CardHeader,
    CardTitle,
    Clipboard,
    Empty,
    Modal,
    ModalClose,
    ModalContent,
    ModalDescription,
    ModalFooter,
    ModalHeader,
    ModalTitle,
    Separator,
    Skeleton,
    Stat,
    Table,
    TableBody,
    TableCell,
    TableEmpty,
    TableFooter,
    TableHead,
    TableHeader,
    TablePagination,
    TableRow,
    useVibeAlert,
    useVibeToast,
    type AlertPosition,
    type CardVariant,
    type EmptyVariant,
    type TableVariant,
} from '../index';

export function BadgeOverviewDemo() {
    const [visible, setVisible] = React.useState(true);

    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            <Badge variant="success" dot dotPulse>Live</Badge>
            <Badge variant="primary" className="rounded-full" prefix="v">2.4.0</Badge>
            <Badge variant="info" className="rounded-full">New Release</Badge>
            {visible ? (
                <Badge variant="secondary" onDismiss={() => setVisible(false)}>
                    Dismissible
                </Badge>
            ) : (
                <Button variant="secondary" onClick={() => setVisible(true)}>
                    Restore
                </Button>
            )}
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

export function ClipboardOverviewDemo() {
    return (
        <div className="w-full max-w-md">
            <Clipboard
                mode="box"
                variant="code"
                prefix="$"
                label="Install CLI Component"
                value="npx vibe add clipboard"
                bubble="top"
            />
        </div>
    );
}

export function ClipboardVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 w-full max-w-2xl">
            <Clipboard mode="box" variant="default" value="default box token" label="default" />
            <Clipboard mode="box" variant="field" value="field box token" label="field" />
            <Clipboard mode="box" variant="input" value="input box token" label="input" />
            <Clipboard mode="box" variant="code" value="npm run dev" label="code" />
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
                        <CardTitle>Edge Cluster Node</CardTitle>
                        <CardDescription>High-throughput TypeScript worker serving SSR responses.</CardDescription>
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
        <div className="space-y-4 w-full max-w-lg">
            <div className="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                {(['none', 'sm', 'md', 'lg'] as const).map((pad) => (
                    <Card key={pad} variant="outline" padding={pad} className="text-xs font-mono">
                        padding=&quot;{pad}&quot;
                    </Card>
                ))}
            </div>
            <div className="space-y-2.5">
                {(['sm', 'md', 'lg'] as const).map((sz) => (
                    <CardAlert key={sz} size={sz} variant="info" appearance="accent-left" title={`CardAlert size="${sz}"`}>
                        Proportional padding inside structured card banners.
                    </CardAlert>
                ))}
            </div>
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
    return (
        <div className="w-full max-w-md">
            <Skeleton variant="card" />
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
            description="Push a commit or run npm run build to deploy your first React service."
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
                description="5xx responses across API edges"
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

export function StatChartDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-3 gap-3 w-full">
            <Stat
                label="Monthly Revenue"
                value="$48,920"
                change="+14.2%"
                trend="up"
                description="area sparkline"
                chart={[18, 26, 22, 31, 35, 33, 48, 52, 49, 64]}
                chartType="area"
            />
            <Stat
                label="Response Latency"
                value="38 ms"
                change="-6.4%"
                trend="down"
                description="line sparkline"
                chart={[62, 58, 54, 49, 53, 46, 44, 41, 39, 38]}
                chartType="line"
            />
            <Stat
                label="Daily Signups"
                value="1,482"
                change="+9.8%"
                trend="up"
                description="bar sparkline"
                chart={[120, 148, 132, 165, 190, 174, 212, 238, 221, 264]}
                chartType="bar"
                chartColor="primary"
            />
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
            <AlertBanner variant="success" appearance="subtle" title="Success (subtle)">Production bundle compiled cleanly.</AlertBanner>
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
                        message: 'Clicking outside or pressing Esc pops the dialog instead of closing (closeOnOutside: false).',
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

const ROWS = [
    { id: 1, service: 'api-gateway', region: 'ap-southeast-1', latency: '11ms', status: 'Healthy' },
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
                <Button variant="secondary" onClick={() => setEmpty((v) => !v)}>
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

export function BadgePillDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            <Badge className="rounded-full" variant="primary">Default Pill</Badge>
            <Badge className="rounded-full" variant="secondary">Secondary Pill</Badge>
            <Badge className="rounded-full" variant="success">Success Pill</Badge>
            <Badge className="rounded-full" variant="warning">Warning Pill</Badge>
            <Badge className="rounded-full" variant="destructive">Danger Pill</Badge>
            <Badge className="rounded-full" variant="info">Info Pill</Badge>
        </div>
    );
}

export function BadgeIndicatorsDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            <Badge variant="success" dot>Operational</Badge>
            <Badge variant="success" dot dotPulse>Live Streaming</Badge>
            <Badge variant="info" dot dotPulse>Queue Active</Badge>
            <Badge variant="destructive" dot dotPulse>Incident Alert</Badge>
        </div>
    );
}

export function BadgeAnimationsDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Badge variant="primary" animation="pulse">animation=&quot;pulse&quot;</Badge>
            <Badge variant="success" animation="pop">animation=&quot;pop&quot;</Badge>
            <Badge variant="warning" animation="shake">animation=&quot;shake&quot;</Badge>
            <Badge variant="info" animation="wobble">animation=&quot;wobble&quot;</Badge>
        </div>
    );
}

export function BadgeAffixesDemo() {
    const tagIcon = (
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
            <path d="M12 2v4m0 12v4M4.93 4.93l2.83 2.83m8.48 8.48 2.83 2.83M2 12h4m12 0h4M4.93 19.07l2.83-2.83m8.48-8.48 2.83-2.83" />
        </svg>
    );
    const shieldIcon = (
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
        </svg>
    );

    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            <Badge variant="primary" className="rounded-full" icon={tagIcon} prefix="v">2.4.0</Badge>
            <Badge variant="secondary" suffix="ms">14.2</Badge>
            <Badge variant="success" icon={shieldIcon}>Verified Publisher</Badge>
        </div>
    );
}

export function BadgeLinksDemo() {
    const extIcon = (
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
            <path d="M7 17 17 7M7 7h10v10" />
        </svg>
    );

    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            <Badge variant="primary" href="#api-reference" trailingIcon={extIcon}>API Reference</Badge>
            <Badge variant="info" href="/docs/react/button" trailingIcon={extIcon}>Explore Buttons</Badge>
            <Badge variant="outline" href="#installation" className="rounded-full" trailingIcon={extIcon}>Installation</Badge>
        </div>
    );
}

export function BadgeDismissDemo() {
    const [tags, setTags] = React.useState(['React 19', 'TypeScript', 'Tailwind v4', 'Vite']);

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
                <Button variant="secondary" onClick={() => setTags(['React 19', 'TypeScript', 'Tailwind v4', 'Vite'])}>
                    Restore Badges
                </Button>
            ) : null}
        </div>
    );
}

export function AvatarFallbacksDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-4">
            <Avatar name="Fahril Pratama" />
            <Avatar initials="VT" color="info" />
            <Avatar src="/invalid-avatar.jpg" name="Broken Fallback" color="warning" />
            <Avatar />
        </div>
    );
}

export function AvatarIndicatorsDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-5">
            <Avatar name="Online User" color="primary" indicator="online" />
            <Avatar name="Away User" color="warning" indicator="away" />
            <Avatar name="Busy User" color="danger" indicator="busy" />
            <Avatar name="Offline User" color="zinc" indicator="offline" />
        </div>
    );
}

export function AvatarShapesDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-4">
            <Avatar name="Circle User" shape="circle" color="primary" />
            <Avatar name="Square Workspace" shape="square" color="info" />
            <Avatar initials="VX" shape="square" color="warning" />
            <Avatar name="Engineering" shape="circle" color="success" />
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

export function ClipboardBasicUsageDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Clipboard mode="inline" variant="secondary" value="npx vibe init" buttonText="Copy CLI Command" />
            <Clipboard mode="inline" variant="primary" value="https://vibeui.dev" buttonText="Copy Link" />
        </div>
    );
}

export function ClipboardTargetDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <code id="clipboard-dom-target-el" className="rounded-lg border border-border bg-muted/50 px-3 py-1.5 text-xs font-mono">
                vibe_dom_token_88a2_live
            </code>
            <Clipboard
                mode="inline"
                variant="secondary"
                target="#clipboard-dom-target-el"
                copyLabel="Copy Target Text"
                copiedLabel="Copied Target!"
                toast="Copied token from #clipboard-dom-target-el"
            />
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
                value="npx vibe add modal table toast"
                onCopy={(v) => toast.success(`Copied: ${v}`)}
            />
            <Clipboard
                mode="box"
                masked
                label="Webhook Secret"
                value="whsec_live_9f8a7c6b5e4d"
                description="Rendered masked until copied cleanly to clipboard."
            />
            <div className="flex flex-wrap items-center gap-3">
                <Clipboard mode="inline" variant="secondary" buttonText="Copy License Key" copiedText="Copied!" value="VIBE-2026-PRO" />
                <code id="clipboard-dom-target" className="rounded-md bg-muted px-2.5 py-1 text-xs font-mono">
                    vibe_dom_token_88a2
                </code>
                <Clipboard
                    mode="inline"
                    variant="secondary"
                    target="#clipboard-dom-target"
                    copyLabel="Copy DOM Target"
                    copiedLabel="Copied Target!"
                    toast="Copied token from #clipboard-dom-target"
                />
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
        <Card className="w-full max-w-xl" padding="none">
            <CardContent className="p-5 sm:p-6 space-y-4">
                <div className="flex items-start justify-between gap-3">
                    <div>
                        <p className="text-xs font-medium uppercase tracking-wider text-muted-foreground">Bank Mandiri · Virtual Account</p>
                        <p className="mt-0.5 text-sm font-medium text-foreground">PT Teknovate Digital Indonesia</p>
                    </div>
                    <Badge variant="info">Instant Verification</Badge>
                </div>

                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 rounded-xl border border-border/80 bg-muted/40 px-4 py-3.5">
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
            </CardContent>
        </Card>
    );
}

export function CardAlertDemo() {
    return (
        <div className="space-y-3 w-full max-w-xl">
            <CardAlert variant="info" appearance="subtle" sparkles title="Subtle Sparkles Banner" description="Contextual info banner with optional sparkles glyph inside cards." />
            <CardAlert variant="success" appearance="accent-left" title="Accent-Left Success" description="Highlighted left accent rule for deployment events." dismissible />
            <CardAlert variant="warning" appearance="outline" title="Outline Quota Warning" description="Usage at 85% of monthly compute quota." />
            <CardAlert variant="primary" appearance="filled" title="Filled Primary" description="High-contrast filled notice banner." />
            <CardAlert variant="destructive" appearance="solid" title="Solid Critical" description="Billing webhook signature verification failed." />
        </div>
    );
}

export function CardCompositionDemo() {
    return (
        <Card className="w-full max-w-md mx-auto">
            <CardHeader>
                <div className="flex items-center justify-between gap-2">
                    <CardTitle>Edge Cluster Node</CardTitle>
                    <Badge variant="success" dot dotPulse>Healthy</Badge>
                </div>
                <CardDescription>ap-southeast-1 · TypeScript 5 Edge Worker</CardDescription>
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

export function CardEmptyDemo() {
    return (
        <Card className="w-full max-w-md mx-auto">
            <CardHeader>
                <CardTitle>Recent Sync Jobs</CardTitle>
                <CardDescription>Automated webhook sync activity for this workspace.</CardDescription>
            </CardHeader>
            <CardContent>
                <CardEmpty
                    icon="database"
                    titleTag="p"
                    title="No Sync Jobs Recorded"
                    description="Trigger an import or connect an integration to see sync runs here."
                    actions={<Button variant="secondary">Run Sync</Button>}
                />
            </CardContent>
        </Card>
    );
}

export function SeparatorOrientationsDemo() {
    return (
        <div className="w-full max-w-md space-y-5">
            <div className="space-y-2 text-xs text-muted-foreground">
                <p>Account Preferences</p>
                <Separator />
                <p>Security &amp; Tokens</p>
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

export function SeparatorContextDemo() {
    return (
        <div className="w-full max-w-md space-y-5 rounded-xl border border-border bg-card p-5">
            <Button className="w-full" variant="secondary">Continue with GitHub SSO</Button>
            <Separator text="OR CONTINUE WITH EMAIL" />
            <p className="text-center text-xs text-muted-foreground">Sign in using workspace email credentials</p>
        </div>
    );
}

export function SkeletonToggleDemo() {
    const [ready, setReady] = React.useState(false);

    return (
        <div className="w-full max-w-md space-y-4">
            <Button variant="secondary" onClick={() => setReady((r) => !r)}>
                {ready ? 'Reset to Loading' : 'Simulate Data Loaded'}
            </Button>
            <Card>
                <CardHeader className="border-b-0 pb-0">
                    <div className="flex items-start justify-between gap-3">
                        <div className="flex items-center gap-3 min-w-0 flex-1">
                            <Skeleton loading={!ready} variant="avatar" className="shrink-0">
                                <Avatar name="Edge Telemetry" size="md" />
                            </Skeleton>
                            <div className="min-w-0 flex-1 flex flex-col gap-1">
                                <Skeleton loading={!ready} className="max-w-full">
                                    <CardTitle className="truncate">Telemetry Report Ready</CardTitle>
                                </Skeleton>
                                <Skeleton loading={!ready} className="max-w-full">
                                    <CardDescription className="truncate">
                                        Loaded cleanly with zero layout shift.
                                    </CardDescription>
                                </Skeleton>
                            </div>
                        </div>
                        <Skeleton loading={!ready} rounded="rounded-full" className="shrink-0">
                            <Badge variant="success" dot className="rounded-full shrink-0">
                                Live
                            </Badge>
                        </Skeleton>
                    </div>
                </CardHeader>
            </Card>
        </div>
    );
}

const FEED_DATASET = Array.from({ length: 14 }, (_, idx) => ({
    id: idx + 1,
    title: `Deployment #${1042 + idx} — edge-cluster-${(idx % 3) + 1}`,
    meta: `${2 + idx}m ago · ${18 + idx * 3}ms p95`,
    status: idx % 4 === 0 ? 'Canary' : 'Healthy',
}));

const PLACEHOLDER_FEED_ROW = FEED_DATASET[0];

function FeedRowCard({ item, loading = false }: { item: (typeof FEED_DATASET)[number]; loading?: boolean }) {
    return (
        <div className="flex items-center justify-between gap-3 rounded-lg border border-border bg-card p-3">
            <div className="flex items-center gap-3 min-w-0 flex-1">
                <Skeleton loading={loading} variant="avatar" className="shrink-0">
                    <Avatar name={`Node ${item.id}`} size="sm" />
                </Skeleton>
                <div className="min-w-0 flex-1 space-y-0.5">
                    <Skeleton loading={loading} className="max-w-full">
                        <p className="text-xs font-medium text-foreground truncate">{item.title}</p>
                    </Skeleton>
                    <Skeleton loading={loading} className="max-w-full">
                        <p className="text-[11px] text-muted-foreground truncate">{item.meta}</p>
                    </Skeleton>
                </div>
            </div>
            <Skeleton loading={loading} rounded="rounded-full" className="shrink-0">
                <Badge variant={item.status === 'Healthy' ? 'success' : 'info'} size="xs" className="rounded-full shrink-0">
                    {item.status}
                </Badge>
            </Skeleton>
        </div>
    );
}

export function SkeletonLoadMoreDemo() {
    const PAGE_SIZE = 3;
    const MAX_ITEMS = 9;
    const [items, setItems] = React.useState(() => FEED_DATASET.slice(0, PAGE_SIZE));
    const [loading, setLoading] = React.useState(false);
    const [statusText, setStatusText] = React.useState('');
    const lastStatusRef = React.useRef('');
    const timerRef = React.useRef<ReturnType<typeof setTimeout> | null>(null);

    const announce = React.useCallback((message: string) => {
        const next = message === lastStatusRef.current ? `${message}\u00A0` : message;
        lastStatusRef.current = next;
        setStatusText(next);
    }, []);

    React.useEffect(() => {
        return () => {
            if (timerRef.current) clearTimeout(timerRef.current);
        };
    }, []);

    const hasMore = items.length < MAX_ITEMS;

    const handleLoadMore = () => {
        if (loading || !hasMore) return;
        setLoading(true);
        announce('Loading more deployment records...');
        timerRef.current = setTimeout(() => {
            setItems((prev) => {
                const next = FEED_DATASET.slice(0, Math.min(prev.length + PAGE_SIZE, MAX_ITEMS));
                announce(`Loaded ${next.length} of ${MAX_ITEMS} items.`);
                return next;
            });
            setLoading(false);
        }, 650);
    };

    const handleReset = () => {
        if (timerRef.current) clearTimeout(timerRef.current);
        setLoading(false);
        setItems(FEED_DATASET.slice(0, PAGE_SIZE));
        setStatusText('');
    };

    return (
        <div className="w-full max-w-md space-y-3">
            <p role="status" className="sr-only">
                {statusText}
            </p>
            <div aria-busy={loading ? 'true' : undefined} className="space-y-2">
                {items.map((row) => (
                    <FeedRowCard key={row.id} item={row} />
                ))}
                {loading ? (
                    <div className="space-y-2">
                        <FeedRowCard item={PLACEHOLDER_FEED_ROW} loading />
                        <FeedRowCard item={PLACEHOLDER_FEED_ROW} loading />
                    </div>
                ) : null}
            </div>
            <div className="flex items-center justify-between gap-2 pt-1">
                <span className="text-xs text-muted-foreground font-mono">
                    {items.length} / {MAX_ITEMS}
                </span>
                <div className="flex items-center gap-2">
                    {items.length > PAGE_SIZE ? (
                        <Button variant="secondary" onClick={handleReset}>
                            Reset
                        </Button>
                    ) : null}
                    <Button variant="secondary" loading={loading} disabled={!hasMore} onClick={handleLoadMore}>
                        {hasMore ? 'Load More' : 'All Loaded'}
                    </Button>
                </div>
            </div>
        </div>
    );
}

export function SkeletonInfiniteScrollDemo() {
    const INITIAL_COUNT = 5;
    const BATCH_SIZE = 3;
    const TOTAL = FEED_DATASET.length;

    const [items, setItems] = React.useState(() => FEED_DATASET.slice(0, INITIAL_COUNT));
    const [loading, setLoading] = React.useState(false);
    const [statusText, setStatusText] = React.useState('');

    const scrollRef = React.useRef<HTMLDivElement | null>(null);
    const sentinelRef = React.useRef<HTMLDivElement | null>(null);
    const loadingRef = React.useRef(false);
    const countRef = React.useRef(INITIAL_COUNT);
    const lastStatusRef = React.useRef('');
    const timerRef = React.useRef<ReturnType<typeof setTimeout> | null>(null);

    countRef.current = items.length;
    const hasMore = items.length < TOTAL;

    const announce = React.useCallback((message: string) => {
        const next = message === lastStatusRef.current ? `${message}\u00A0` : message;
        lastStatusRef.current = next;
        setStatusText(next);
    }, []);

    const appendNextBatch = React.useCallback(() => {
        if (loadingRef.current || countRef.current >= TOTAL) return;
        loadingRef.current = true;
        setLoading(true);
        announce('Loading more items while scrolling...');

        timerRef.current = setTimeout(() => {
            const nextCount = Math.min(countRef.current + BATCH_SIZE, TOTAL);
            setItems(FEED_DATASET.slice(0, nextCount));
            loadingRef.current = false;
            setLoading(false);
            announce(`Showing ${nextCount} of ${TOTAL} items.`);
        }, 650);
    }, [TOTAL, announce]);

    React.useEffect(() => {
        const root = scrollRef.current;
        const sentinel = sentinelRef.current;
        if (!root || !sentinel || !hasMore) return;

        if (typeof IntersectionObserver !== 'undefined') {
            const observer = new IntersectionObserver(
                (entries) => {
                    if (entries.some((entry) => entry.isIntersecting)) {
                        appendNextBatch();
                    }
                },
                { root, rootMargin: '40px' },
            );
            observer.observe(sentinel);
            return () => observer.disconnect();
        }
    }, [hasMore, appendNextBatch]);

    React.useEffect(() => {
        return () => {
            if (timerRef.current) clearTimeout(timerRef.current);
        };
    }, []);

    const handleScroll = (e: React.UIEvent<HTMLDivElement>) => {
        if (!hasMore || loadingRef.current) return;
        const el = e.currentTarget;
        if (el.scrollHeight - el.scrollTop - el.clientHeight <= 48) {
            appendNextBatch();
        }
    };

    const handleReset = () => {
        if (timerRef.current) clearTimeout(timerRef.current);
        loadingRef.current = false;
        setLoading(false);
        setItems(FEED_DATASET.slice(0, INITIAL_COUNT));
        setStatusText('');
        if (scrollRef.current) {
            scrollRef.current.scrollTop = 0;
        }
    };

    return (
        <div className="w-full max-w-md space-y-2.5">
            <p role="status" className="sr-only">
                {statusText}
            </p>
            <div className="flex items-center justify-between gap-2 text-xs text-muted-foreground">
                <span>
                    Scroll list (<span className="font-mono">{items.length}/{TOTAL}</span>)
                </span>
                <Button variant="secondary" onClick={handleReset} disabled={items.length === INITIAL_COUNT && !loading}>
                    Reset Scroll
                </Button>
            </div>
            <div
                ref={scrollRef}
                onScroll={handleScroll}
                aria-busy={loading ? 'true' : undefined}
                className="h-72 overflow-y-auto overscroll-contain scrollbar rounded-xl border border-border bg-background/60 p-3 space-y-2"
            >
                {items.map((row) => (
                    <FeedRowCard key={row.id} item={row} />
                ))}

                {loading ? (
                    <div className="space-y-2">
                        <FeedRowCard item={PLACEHOLDER_FEED_ROW} loading />
                        <FeedRowCard item={PLACEHOLDER_FEED_ROW} loading />
                    </div>
                ) : null}

                {hasMore ? (
                    <div ref={sentinelRef} aria-hidden="true" className="h-4 w-full" />
                ) : (
                    <p className="py-2 text-center text-xs text-muted-foreground">
                        All {TOTAL} records loaded.
                    </p>
                )}
            </div>
        </div>
    );
}

export function SkeletonModalDemo() {
    const [open, setOpen] = React.useState(false);
    const [loading, setLoading] = React.useState(true);
    const [statusText, setStatusText] = React.useState('');
    const lastStatusRef = React.useRef('');
    const timerRef = React.useRef<ReturnType<typeof setTimeout> | null>(null);

    const announce = React.useCallback((message: string) => {
        const next = message === lastStatusRef.current ? `${message}\u00A0` : message;
        lastStatusRef.current = next;
        setStatusText(next);
    }, []);

    React.useEffect(() => {
        return () => {
            if (timerRef.current) clearTimeout(timerRef.current);
        };
    }, []);

    const startAsyncLoad = () => {
        if (timerRef.current) clearTimeout(timerRef.current);
        setLoading(true);
        announce('Loading member details...');
        timerRef.current = setTimeout(() => {
            setLoading(false);
            announce('Member details ready.');
        }, 700);
    };

    const handleOpen = () => {
        setOpen(true);
        startAsyncLoad();
    };

    const handleOpenChange = (nextOpen: boolean) => {
        setOpen(nextOpen);
        if (!nextOpen) {
            if (timerRef.current) clearTimeout(timerRef.current);
            setStatusText('');
        }
    };

    return (
        <>
            <Button variant="primary" onClick={handleOpen}>
                Inspect Member in Modal
            </Button>

            <Modal open={open} onOpenChange={handleOpenChange} size="md">
                <ModalHeader>
                    <ModalTitle>Member Profile Details</ModalTitle>
                    <ModalDescription>Shows a layout-matched skeleton placeholder while fetching modal data.</ModalDescription>
                </ModalHeader>
                <ModalContent>
                <p role="status" className="sr-only">
                    {statusText}
                </p>
                <div className="space-y-4">
                    <div className="flex items-center justify-between gap-3">
                        <div className="flex items-center gap-3 min-w-0 flex-1">
                            <Skeleton loading={loading} variant="avatar" className="shrink-0">
                                <Avatar name="Raka Pratama" size="lg" indicator={loading ? undefined : 'online'} />
                            </Skeleton>
                            <div className="min-w-0 flex-1 space-y-1">
                                <Skeleton loading={loading} className="max-w-full">
                                    <p className="text-sm font-semibold text-foreground truncate">Raka Pratama</p>
                                </Skeleton>
                                <Skeleton loading={loading} className="max-w-full">
                                    <p className="text-xs text-muted-foreground truncate">raka@teknovate.id · Staff Engineer</p>
                                </Skeleton>
                            </div>
                        </div>
                        <Skeleton loading={loading} rounded="rounded-full" className="shrink-0">
                            <Badge variant="success" dot className="rounded-full shrink-0">
                                Active
                            </Badge>
                        </Skeleton>
                    </div>
                    <div className="grid grid-cols-2 gap-3">
                        <div className="rounded-xl border border-border bg-muted/30 p-3 space-y-1">
                            <Skeleton loading={loading}>
                                <p className="text-xs text-muted-foreground">Monthly Requests</p>
                            </Skeleton>
                            <Skeleton loading={loading}>
                                <p className="text-lg font-bold tabular-nums text-foreground">148,920</p>
                            </Skeleton>
                        </div>
                        <div className="rounded-xl border border-border bg-muted/30 p-3 space-y-1">
                            <Skeleton loading={loading}>
                                <p className="text-xs text-muted-foreground">Mean Latency</p>
                            </Skeleton>
                            <Skeleton loading={loading}>
                                <p className="text-lg font-bold tabular-nums text-foreground">12.4 ms</p>
                            </Skeleton>
                        </div>
                    </div>
                    <Skeleton loading={loading} lines={2} className="w-full">
                        <p className="text-xs text-muted-foreground leading-relaxed">
                            Maintains production Kubernetes edge clusters, automated canary releases, and real-time API telemetry alerts.
                        </p>
                    </Skeleton>
                </div>
                </ModalContent>
                <ModalFooter>
                    <Button variant="secondary" onClick={startAsyncLoad} disabled={loading}>
                        Reload Skeleton
                    </Button>
                    <ModalClose />
                </ModalFooter>
            </Modal>
        </>
    );
}

export function EmptyCustomDemo() {
    const toast = useVibeToast();

    return (
        <Empty
            variant="card"
            size="lg"
            title="No Webhook Endpoints Yet"
            description="Create a signed endpoint to receive real-time billing webhook events."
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
                            message: 'All 4 edge worker nodes passed health checks.',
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

export function AlertCallbacksDemo() {
    const { alert, confirm } = useVibeAlert();
    const toast = useVibeToast();
    const [flowLog, setFlowLog] = React.useState('Ready');

    return (
        <div className="w-full max-w-2xl space-y-4">
            <div className="flex flex-wrap items-center justify-center gap-2.5">
                <Button
                    variant="primary"
                    onClick={async () => {
                        const published = await confirm({
                            title: 'Publish Release?',
                            message: 'Click Publish for a success Toast, or Cancel to open a secondary abort confirmation Alert.',
                            confirmText: 'Publish',
                            cancelText: 'Cancel',
                        });
                        if (published) {
                            toast.success('Release published cleanly!');
                            setFlowLog('Confirm -> Toast');
                            return;
                        }
                        const discard = await confirm({
                            title: 'Discard Draft Changes?',
                            message: 'You cancelled publishing. Do you want to discard your unsaved draft?',
                            confirmText: 'Yes, Discard Draft',
                            cancelText: 'Keep Editing',
                            destructive: true,
                        });
                        if (discard) {
                            toast.warning('Unsaved draft discarded.');
                            setFlowLog('Cancel -> Second Confirm -> Discard Toast');
                        } else {
                            setFlowLog('Cancel -> Second Confirm -> Kept Editing');
                        }
                    }}
                >
                    Confirm -&gt; Toast | Cancel -&gt; New Confirm
                </Button>

                <Button
                    variant="secondary"
                    onClick={() =>
                        void confirm({
                            title: 'Verify Step 1?',
                            message: 'Click Confirm to open a follow-up Alert dialog, or Cancel to show an info Toast instead.',
                            confirmButton: {
                                text: 'Confirm Step',
                                action: () => {
                                    setFlowLog('Confirm -> Follow-up Alert');
                                    void alert({
                                        type: 'success',
                                        title: 'Step 1 Verified',
                                        message: 'Follow-up alert opened cleanly right after the confirmation settled.',
                                    });
                                },
                            },
                            closeButton: {
                                text: 'Cancel',
                                action: () => {
                                    setFlowLog('Cancel -> Toast');
                                    toast.info('Action cancelled. No changes were modified.');
                                },
                            },
                        })
                    }
                >
                    Confirm -&gt; Alert | Cancel -&gt; Toast
                </Button>

                <Button
                    variant="secondary"
                    onClick={async () => {
                        const p1 = confirm({
                            title: 'Queue Step 1 of 2',
                            message: 'Confirming or cancelling this dialog automatically opens Step 2 from the FIFO queue.',
                            confirmText: 'Next Step',
                        });
                        const p2 = confirm({
                            title: 'Queue Step 2 of 2',
                            message: 'Second confirmation displayed cleanly in sequence.',
                            confirmText: 'Finish',
                        });
                        const [r1, r2] = await Promise.all([p1, p2]);
                        setFlowLog(`FIFO Queue settled: [${String(r1)}, ${String(r2)}]`);
                        if (r1 && r2) {
                            toast.success('All queued confirmations finished!');
                        }
                    }}
                >
                    Queue 2 Confirmations (FIFO)
                </Button>
            </div>
            <div className="flex justify-center">
                <Badge variant="outline" className="font-mono text-xs">{flowLog}</Badge>
            </div>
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
                    <Button variant="secondary">Clear Filters</Button>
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

export function TableSortableDemo() {
    return (
        <Table caption="Click sortable column headers to sort numbers and strings with live screen reader announcements">
            <TableHeader>
                <TableRow>
                    <TableHead sortable>Service</TableHead>
                    <TableHead sortable>Region</TableHead>
                    <TableHead sortable align="right">Requests / min</TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableRow>
                    <TableCell variant="strong" className="font-mono">api-gateway</TableCell>
                    <TableCell>Singapore (sin-1)</TableCell>
                    <TableCell align="right" className="font-mono">14200</TableCell>
                </TableRow>
                <TableRow>
                    <TableCell variant="strong" className="font-mono">auth-worker</TableCell>
                    <TableCell>Virginia (iad-1)</TableCell>
                    <TableCell align="right" className="font-mono">3850</TableCell>
                </TableRow>
                <TableRow>
                    <TableCell variant="strong" className="font-mono">billing-sync</TableCell>
                    <TableCell>Frankfurt (fra-1)</TableCell>
                    <TableCell align="right" className="font-mono">890</TableCell>
                </TableRow>
            </TableBody>
        </Table>
    );
}

export function TableSelectionDemo() {
    const [selectedKeys, setSelectedKeys] = React.useState<string[]>(['srv-1']);
    const items = [
        { id: 'srv-1', name: 'edge-node-01', role: 'Primary Gateway', cpu: '42%' },
        { id: 'srv-2', name: 'edge-node-02', role: 'Failover Node', cpu: '19%' },
        { id: 'srv-3', name: 'queue-worker-01', role: 'Background Jobs', cpu: '64%' },
    ];

    return (
        <div className="w-full space-y-3">
            <div className="flex flex-wrap items-center justify-between gap-2 text-xs text-muted-foreground">
                <span>
                    Selected keys: <strong className="font-mono text-foreground">{selectedKeys.length ? selectedKeys.join(', ') : 'none'}</strong>
                </span>
                <span className="text-[11px]">Tip: hold Shift + drag across checkboxes to bulk select rows.</span>
            </div>
            <Table
                selectable
                dragSelect
                selectedKeys={selectedKeys}
                onSelectionChange={setSelectedKeys}
                confirmUnselectLabels={{
                    title: 'Clear row selection?',
                    message: 'Unselect all :count rows?',
                    confirm: 'Clear All',
                    cancel: 'Keep Selection',
                }}
            >
                <TableHeader>
                    <TableRow>
                        <TableHead className="w-10">
                            <input type="checkbox" aria-label="Select all rows" className="size-4 rounded border-border accent-primary cursor-pointer" />
                        </TableHead>
                        <TableHead>Node</TableHead>
                        <TableHead>Role</TableHead>
                        <TableHead align="right">CPU</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    {items.map((item) => (
                        <TableRow key={item.id} value={item.id}>
                            <TableCell>
                                <input type="checkbox" aria-label={`Select ${item.name}`} className="size-4 rounded border-border accent-primary cursor-pointer" />
                            </TableCell>
                            <TableCell variant="strong" className="font-mono">{item.name}</TableCell>
                            <TableCell>{item.role}</TableCell>
                            <TableCell align="right" className="font-mono">{item.cpu}</TableCell>
                        </TableRow>
                    ))}
                </TableBody>
            </Table>
        </div>
    );
}

export function TableReorderResizeDemo() {
    const [rowOrder, setRowOrder] = React.useState<string[]>(['t-1', 't-2', 't-3']);
    const [colOrder, setColOrder] = React.useState<string[]>(['task', 'owner', 'priority']);
    const rowsById: Record<string, { id: string; task: string; owner: string; priority: string; variant: 'danger' | 'warning' | 'secondary' }> = {
        't-1': { id: 't-1', task: 'Audit design tokens', owner: 'Nadia', priority: 'High', variant: 'danger' },
        't-2': { id: 't-2', task: 'Ship API pagination', owner: 'Raka', priority: 'Medium', variant: 'warning' },
        't-3': { id: 't-3', task: 'Write smoke tests', owner: 'Bima', priority: 'Normal', variant: 'secondary' },
    };
    const initialRowIds = ['t-1', 't-2', 't-3'];
    const initialColKeys = ['task', 'owner', 'priority'];
    const colTitles: Record<string, { label: string; width: number; minWidth?: number; align?: 'left' | 'right' }> = {
        task: { label: 'Task', width: 220, minWidth: 140 },
        owner: { label: 'Owner', width: 140 },
        priority: { label: 'Priority', width: 130, align: 'right' },
    };

    return (
        <div className="w-full space-y-3">
            <div className="flex flex-wrap items-center justify-between gap-2 text-xs text-muted-foreground">
                <span>Drag column dividers to resize (double-click resets), or drag/Arrow-move grip handles to reorder.</span>
                <div className="flex flex-wrap items-center gap-1.5 font-mono">
                    <Badge variant="secondary">rows: {rowOrder.join(' → ')}</Badge>
                    <Badge variant="secondary">cols: {colOrder.join(' → ')}</Badge>
                </div>
            </div>
            <Table
                resizable
                showSizeControl
                reorderRows
                reorderColumns
                storageKey="docs-react-table-layout"
                onRowReorder={(_from, _to, next) => setRowOrder(next)}
                onColumnReorder={(_from, _to, next) => setColOrder(next)}
            >
                <TableHeader>
                    <TableRow>
                        {initialColKeys.map((key) => (
                            <TableHead
                                key={key}
                                columnKey={key}
                                width={colTitles[key].width}
                                minWidth={colTitles[key].minWidth}
                                align={colTitles[key].align}
                            >
                                {colTitles[key].label}
                            </TableHead>
                        ))}
                    </TableRow>
                </TableHeader>
                <TableBody>
                    {initialRowIds.map((id) => {
                        const row = rowsById[id];
                        if (!row) return null;
                        return (
                            <TableRow key={row.id} value={row.id}>
                                {initialColKeys.map((key) => {
                                    if (key === 'task') return <TableCell key={key} variant="strong">{row.task}</TableCell>;
                                    if (key === 'owner') return <TableCell key={key} variant="muted">{row.owner}</TableCell>;
                                    return (
                                        <TableCell key={key} align="right">
                                            <Badge variant={row.variant} className="rounded-full">{row.priority}</Badge>
                                        </TableCell>
                                    );
                                })}
                            </TableRow>
                        );
                    })}
                </TableBody>
            </Table>
        </div>
    );
}

export function TableStickyPinnedDemo() {
    const services = [
        { id: 'SVC-01', name: 'Auth Gateway', region: 'ap-southeast-1', team: 'Platform Security', url: 'https://auth.edge.internal/v2/token', sla: '99.99%', status: 'Healthy', variant: 'success' as const },
        { id: 'SVC-02', name: 'Billing Worker', region: 'ap-southeast-3', team: 'Revenue Core', url: 'https://billing.edge.internal/v1/ledger', sla: '99.95%', status: 'Healthy', variant: 'success' as const },
        { id: 'SVC-03', name: 'Webhook Relay', region: 'us-east-1', team: 'Integrations', url: 'https://hooks.edge.internal/v2/dispatch', sla: '99.50%', status: 'Degraded', variant: 'warning' as const },
        { id: 'SVC-04', name: 'Media Transcoder', region: 'eu-west-1', team: 'Content Pipeline', url: 'https://media.edge.internal/v1/encode', sla: '99.98%', status: 'Healthy', variant: 'success' as const },
        { id: 'SVC-05', name: 'Search Indexer', region: 'ap-southeast-1', team: 'Discovery', url: 'https://search.edge.internal/v3/query', sla: '99.99%', status: 'Healthy', variant: 'success' as const },
        { id: 'SVC-06', name: 'Notification Bus', region: 'us-west-2', team: 'Messaging', url: 'https://notify.edge.internal/v1/push', sla: '99.90%', status: 'Healthy', variant: 'success' as const },
        { id: 'SVC-07', name: 'Report Generator', region: 'ap-southeast-1', team: 'Analytics', url: 'https://reports.edge.internal/v1/export', sla: '99.85%', status: 'Healthy', variant: 'success' as const },
        { id: 'SVC-08', name: 'Audit Archive', region: 'eu-central-1', team: 'Compliance', url: 'https://audit.edge.internal/v1/events', sla: '99.99%', status: 'Healthy', variant: 'success' as const },
    ];

    return (
        <div className="w-full space-y-2">
            <p className="text-xs text-muted-foreground">
                Scroll vertically for sticky header/footer and horizontally to verify left/right pinned columns.
            </p>
            <Table stickyHeader stickyFooter maxHeight="280px" variant="striped">
                <TableHeader>
                    <TableRow>
                        <TableHead pin="left" width={92}>ID</TableHead>
                        <TableHead pin="left" width={175}>Service</TableHead>
                        <TableHead width={160}>Region</TableHead>
                        <TableHead width={180}>Owner Team</TableHead>
                        <TableHead width={270}>Internal Endpoint</TableHead>
                        <TableHead width={130}>Monthly SLA</TableHead>
                        <TableHead pin="right" width={120} align="right">Status</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    {services.map((svc) => (
                        <TableRow key={svc.id}>
                            <TableCell className="font-mono text-xs" nowrap>{svc.id}</TableCell>
                            <TableCell variant="strong" nowrap>{svc.name}</TableCell>
                            <TableCell variant="muted" nowrap>{svc.region}</TableCell>
                            <TableCell variant="muted" nowrap>{svc.team}</TableCell>
                            <TableCell className="font-mono text-xs" nowrap>{svc.url}</TableCell>
                            <TableCell className="font-mono text-xs" nowrap>{svc.sla}</TableCell>
                            <TableCell align="right" nowrap>
                                <Badge variant={svc.variant} className="rounded-full">{svc.status}</Badge>
                            </TableCell>
                        </TableRow>
                    ))}
                </TableBody>
                <TableFooter>
                    <TableRow>
                        <TableCell colSpan={6}>Total Monitored Services</TableCell>
                        <TableCell align="right" className="font-mono">{services.length} active</TableCell>
                    </TableRow>
                </TableFooter>
            </Table>
        </div>
    );
}
