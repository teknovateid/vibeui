import * as React from 'react';
import {
    Badge,
    Button,
    Card,
    CardDescription,
    CardHeader,
    CardTitle,
    Grid,
    GridCard,
    GridItem,
    GridList,
    GridListCard,
    GridListEmpty,
    GridToolbar,
    Highlight,
    QrCode,
    type HighlightTheme,
} from '../index';

export function GridOverviewDemo() {
    return (
        <Grid cols={12} gap="3" className="w-full">
            <GridItem colSpan={12} className="rounded-lg border border-border bg-card p-3 text-xs font-mono">colSpan=12 (Full Span)</GridItem>
            <GridItem colSpan={4} className="rounded-lg border border-border bg-card p-3 text-xs font-mono">colSpan=4</GridItem>
            <GridItem colSpan={8} className="rounded-lg border border-border bg-card p-3 text-xs font-mono">colSpan=8</GridItem>
            <GridItem colSpan={6} className="rounded-lg border border-border bg-card p-3 text-xs font-mono">colSpan=6</GridItem>
            <GridItem colSpan={6} className="rounded-lg border border-border bg-card p-3 text-xs font-mono">colSpan=6</GridItem>
        </Grid>
    );
}

export function GridListOverviewDemo() {
    return (
        <GridList
            className="w-full"
            title="Active Microservices"
            description="Toggle between multi-column cards and dense stacked list rows."
            badge={<Badge variant="success" className="rounded-full">4 Online</Badge>}
            defaultLayout="grid"
        >
            {['axum-edge', 'inertia-bridge', 'vite-ssr', 'pg-pool'].map((svc) => (
                <Card key={svc} variant="outline">
                    <CardHeader>
                        <CardTitle className="font-mono text-sm">{svc}</CardTitle>
                        <CardDescription>Healthy · 99.98% uptime</CardDescription>
                    </CardHeader>
                </Card>
            ))}
        </GridList>
    );
}

const SAMPLE_SNIPPET = `import { useForm } from '@inertiajs/react';
import { VibeForm, Input, Button } from 'vibeui';

export function ProfileSettings({ initialEmail }: { initialEmail: string }) {
  const { data, setData, post, processing, errors } = useForm({ email: initialEmail });

  return (
    <VibeForm errors={errors} processing={processing} onSubmit={() => post('/profile')}>
      <Input label="Work Email" value={data.email} onChange={(e) => setData('email', e.target.value)} />
      <Button type="submit" loading={processing}>Save</Button>
    </VibeForm>
  );
}`;

export function HighlightOverviewDemo() {
    return (
        <div className="w-full max-w-2xl">
            <Highlight
                title="resources/js/pages/Profile.tsx"
                language="tsx"
                theme="vibe"
                lineNumbers
                copyable
                code={SAMPLE_SNIPPET}
            />
        </div>
    );
}

export function HighlightVariantDemo({ theme }: { theme: HighlightTheme }) {
    return (
        <div className="w-full max-w-2xl">
            <Highlight
                title={`theme="${theme}"`}
                language="tsx"
                theme={theme}
                lineNumbers
                copyable
                code={SAMPLE_SNIPPET}
            />
        </div>
    );
}

export function QrCodeOverviewDemo() {
    const [value, setValue] = React.useState('https://vibeui.dev/docs/react');
    const [level, setLevel] = React.useState<'L' | 'M' | 'Q' | 'H'>('M');

    return (
        <div className="flex flex-col sm:flex-row items-center gap-6 w-full max-w-lg">
            <QrCode value={value || 'https://vibeui.dev'} level={level} size={160} downloadable copyable label="Scan Documentation" />
            <div className="flex-1 space-y-3 w-full">
                <div className="flex flex-wrap gap-1.5">
                    {(['L', 'M', 'Q', 'H'] as const).map((ecc) => (
                        <Button key={ecc} size="xs" variant={level === ecc ? 'primary' : 'secondary'} onClick={() => setLevel(ecc)}>
                            ECC {ecc}
                        </Button>
                    ))}
                </div>
                <input
                    type="text"
                    value={value}
                    onChange={(e) => setValue(e.currentTarget.value)}
                    aria-label="QR payload"
                    className="w-full rounded-lg border border-border bg-card px-3 py-1.5 text-xs font-mono text-foreground"
                />
            </div>
        </div>
    );
}

export function QrCodeSizesDemo() {
    return (
        <div className="flex flex-wrap items-end justify-center gap-5">
            {([100, 140, 180] as const).map((sz) => (
                <QrCode key={sz} size={sz} value="https://vibeui.dev" label={`${sz}×${sz}px`} />
            ))}
        </div>
    );
}

export function GridColumnsDemo() {
    return (
        <Grid cols={4} gap="3">
            <GridItem>1 / 4 Column</GridItem>
            <GridItem>2 / 4 Column</GridItem>
            <GridItem>3 / 4 Column</GridItem>
            <GridItem>4 / 4 Column</GridItem>
        </Grid>
    );
}

export function GridBentoDemo() {
    return (
        <Grid cols={12} gap="4">
            <GridItem colSpan={8}>colSpan=8 Primary Workspace Canvas</GridItem>
            <GridItem colSpan={4}>colSpan=4 Inspector Drawer</GridItem>
            <GridItem colSpan={6}>colSpan=6 Left Metric</GridItem>
            <GridItem colSpan={6}>colSpan=6 Right Metric</GridItem>
        </Grid>
    );
}

export function GridInteractiveBoardDemo() {
    return (
        <div className="w-full">
            <Grid
                id="docs-interactive-grid"
                cols={12}
                gap="4"
                reorderable
                resizable
                persist={false}
                dragHandle="visible"
            >
                <GridToolbar
                    title="Operations Cockpit"
                    description="Drag visible card handles to reorder or click +/- controls to resize column spans."
                />
                <GridCard
                    id="metric-users"
                    title="Active Tenants"
                    description="colSpan 4 · min 3 · max 8"
                    colSpan={4}
                    minColSpan={3}
                    maxColSpan={8}
                    variant="default"
                >
                    <p className="text-2xl font-bold tabular-nums">1,284</p>
                </GridCard>
                <GridCard
                    id="metric-queue"
                    title="Queue Throughput (Fixed Span)"
                    description="resizable={false}"
                    colSpan={4}
                    resizable={false}
                    variant="elevated"
                >
                    <p className="text-2xl font-bold tabular-nums">4,920/s</p>
                </GridCard>
                <GridCard
                    id="metric-latency"
                    title="Edge Latency (Pinned Order)"
                    description="reorderable={false}"
                    colSpan={4}
                    reorderable={false}
                    variant="muted"
                >
                    <p className="text-2xl font-bold font-mono tabular-nums">11.4 ms</p>
                </GridCard>
            </Grid>
        </div>
    );
}

export function GridListCustomDemo() {
    return (
        <GridList
            title="Cluster Nodes"
            description="Pre-configured to start in list layout with custom action buttons."
            badge="3 active"
            defaultLayout="list"
            actions={<Button size="xs" variant="secondary">Export CSV</Button>}
        >
            <Card>
                <CardHeader>
                    <CardTitle className="text-sm">edge-sin-01</CardTitle>
                    <CardDescription>Singapore · 2 vCPU · 99.99% uptime</CardDescription>
                </CardHeader>
            </Card>
            <Card>
                <CardHeader>
                    <CardTitle className="text-sm">edge-iad-02</CardTitle>
                    <CardDescription>Virginia · 4 vCPU · 99.98% uptime</CardDescription>
                </CardHeader>
            </Card>
        </GridList>
    );
}

export function GridListRichEmptyDemo() {
    const [showEmpty, setShowEmpty] = React.useState(false);

    return (
        <GridList
            id="docs-persist-gridlist"
            persist
            title="Production Deployments"
            description="Uses persist localStorage state, GridListCard header/actions/footer slots, and GridListEmpty."
            badge={showEmpty ? '0 matches' : '2 live'}
            badgeVariant={showEmpty ? 'warning' : 'success'}
            defaultLayout="grid"
            actions={
                <Button size="xs" variant="secondary" onClick={() => setShowEmpty((v) => !v)}>
                    {showEmpty ? 'Restore Items' : 'Preview Empty State'}
                </Button>
            }
        >
            {showEmpty ? (
                <div className="col-span-full">
                    <GridListEmpty
                        title="No matching deployments"
                        description="Reset filters or trigger a new release build."
                    >
                        <Button size="xs" variant="secondary" onClick={() => setShowEmpty(false)}>
                            Reset Filter
                        </Button>
                    </GridListEmpty>
                </div>
            ) : (
                <>
                    <GridListCard
                        variant="default"
                        title="edge-gateway-v4"
                        description="Zero-downtime Axum container serving ASEAN edge POPs."
                        actions={<Badge variant="success" size="xs">Live</Badge>}
                        footer={
                            <>
                                <span className="font-mono">sha:8f2d11</span>
                                <span>99.99% SLA</span>
                            </>
                        }
                    />
                    <GridListCard
                        variant="outline"
                        title="billing-ledger-cron"
                        description="PostgreSQL idempotent invoice worker."
                        actions={<Badge variant="info" size="xs">Worker</Badge>}
                        footer={
                            <>
                                <span className="font-mono">sha:4c90ae</span>
                                <span>24 jobs/min</span>
                            </>
                        }
                    />
                </>
            )}
        </GridList>
    );
}

export function HighlightFeaturesDemo() {
    const sample = `use axum::{routing::get, Json, Router};\npub fn router() -> Router {\n  Router::new().route("/api/health", get(|| async { Json("ok") }))\n}`;

    return (
        <Highlight
            code={sample}
            language="rust"
            title="src/routes/health.rs"
            theme="tokyo-night"
            lineNumbers
            wrap
            maxHeight="140px"
        />
    );
}

export function HighlightCompositionDemo() {
    const escapeHtml = (s: string) =>
        s.replaceAll('&', '&amp;').replaceAll('<', '&lt;').replaceAll('>', '&gt;');
    const customRustColorizer = (code: string) =>
        escapeHtml(code).replace(
            /\b(pub|fn|async|let|return|use)\b/g,
            '<span class="text-sky-400 font-semibold">$1</span>',
        );

    return (
        <div className="w-full max-w-2xl space-y-4">
            <Highlight
                lang="bash"
                filename="Deploy CLI"
                icon="terminal"
                badge="SHELL"
                copyMode="icon"
                code="npx vibeui init && npx vibeui add button table highlight"
            />
            <Highlight
                language="rust"
                filename="src/main.rs"
                badge="Custom Highlighter"
                theme="dracula"
                lines
                highlighter={customRustColorizer}
                code={'pub async fn boot() {\n  println!("Ready on :3000");\n}'}
            />
            <Highlight
                header={false}
                language="json"
                theme="vibe"
                code='{ "status": "ok", "version": 3 }'
            />
        </div>
    );
}

export function QrCodeOptionsDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-6">
            <QrCode value="https://vibeui.dev/docs/react" size={140} level="H" color="#0f172a" background="#f8fafc" margin={3} label="Level H · Margin 3" downloadable />
            <QrCode value="otpauth://totp/VibeUI:dev@teknovate.id?secret=JBSWY3DPEHPK3PXP" size={140} level="Q" margin={1} background="transparent" copyable label="TOTP Auth URI" />
        </div>
    );
}
