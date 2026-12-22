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
    GridEmpty,
    GridItem,
    GridList,
    GridListCard,
    GridListEmpty,
    GridToolbar,
    Highlight,
    Input,
    QrCode,
    type HighlightTheme,
} from '../index';

export function GridOverviewDemo() {
    return (
        <div className="w-full">
            <Grid id="hero-grid-board" cols={12} gap="4" reorderable resizable persist={false} dragHandle="visible">
                <GridToolbar
                    title="Operations Cockpit"
                    description="Drag cards by their handle to reorder or use +/- to resize spans."
                />
                <GridCard id="hero-tenants" title="Active Tenants" description="colSpan 4" colSpan={4}>
                    <p className="text-2xl font-bold tabular-nums">1,284</p>
                </GridCard>
                <GridCard id="hero-throughput" title="Queue Throughput" description="colSpan 4" colSpan={4} variant="elevated">
                    <p className="text-2xl font-bold tabular-nums">4,920/s</p>
                </GridCard>
                <GridCard id="hero-latency" title="Edge Latency" description="colSpan 4" colSpan={4} variant="muted">
                    <p className="text-2xl font-bold font-mono tabular-nums">11.4 ms</p>
                </GridCard>
            </Grid>
        </div>
    );
}

export function GridListOverviewDemo() {
    return (
        <GridList
            className="w-full"
            title="Active Microservices"
            description="Toggle between multi-column cards and dense stacked list rows."
            badge={<Badge variant="success" className="rounded-full">4 Online</Badge>}
            defaultLayout="list"
        >
            {['vibe-edge', 'inertia-bridge', 'vite-ssr', 'pg-pool'].map((svc) => (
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
import { VibeForm, Input, Button } from '../index';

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

export function HighlightBasicDemo() {
    return (
        <div className="w-full max-w-xl">
            <Highlight
                language="bash"
                code="npx vibeui init && npx vibeui add button input modal table"
            />
        </div>
    );
}

export function HighlightLineNumbersDemo() {
    return (
        <div className="w-full max-w-2xl">
            <Highlight
                language="tsx"
                title="src/hooks/useCounter.ts"
                lineNumbers
                badge="TypeScript"
                code={`import { useState } from 'react';\n\nexport function useCounter(initial = 0) {\n  const [count, setCount] = useState(initial);\n  return { count, increment: () => setCount((c) => c + 1) };\n}`}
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
    return (
        <div className="flex flex-col items-center justify-center">
            <QrCode
                value="https://vibeui.teknovate.co.id"
                downloadable
                copyable
                label="Scan for Documentation"
            />
        </div>
    );
}

export function QrCodeSizesDemo() {
    return (
        <div className="flex flex-wrap items-end justify-center gap-6">
            {([120, 180, 240] as const).map((sz) => (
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

export function GridEmptyDemo() {
    return (
        <div className="w-full">
            <Grid id="empty-grid-board" cols={12} gap="4" persist={false}>
                <GridToolbar title="Operations Widgets" showReset={false} />
                <GridEmpty
                    titleTag="p"
                    title="No Dashboard Widgets Configured"
                    description="Add KPI widgets or connect data sources to populate this board."
                    actions={<Button variant="secondary">Add Widget</Button>}
                />
            </Grid>
        </div>
    );
}

export function GridListBasicDemo() {
    return (
        <GridList title="Workspace Services" defaultLayout="grid" showSwitcher>
            {['api-gateway', 'auth-service', 'billing-worker'].map((svc) => (
                <Card key={svc}>
                    <CardHeader>
                        <CardTitle className="text-sm font-mono">{svc}</CardTitle>
                        <CardDescription>Active production deployment</CardDescription>
                    </CardHeader>
                </Card>
            ))}
        </GridList>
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
                <GridListEmpty
                    title="No matching deployments"
                    description="Reset filters or trigger a new release build."
                >
                    <Button size="xs" variant="secondary" onClick={() => setShowEmpty(false)}>
                        Reset Filter
                    </Button>
                </GridListEmpty>
            ) : (
                <>
                    <GridListCard
                        variant="default"
                        title="edge-gateway-v4"
                        description="Zero-downtime edge container serving ASEAN edge POPs."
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
    const sample = `export async function GET() {\n  return Response.json({ status: 'ok' });\n}`;

    return (
        <Highlight
            code={sample}
            language="ts"
            title="src/routes/health.ts"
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
                language="ts"
                filename="src/main.ts"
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
            <QrCode value="https://vibeui.dev/docs/react" size={140} level="H" color="#0f172a" background="#f8fafc" margin={3} label="High ECC (H) · Slate" />
            <QrCode value="https://vibeui.dev" size={140} level="Q" color="#4f46e5" background="#eef2ff" label="Brand Indigo" />
            <QrCode value="https://vibeui.dev" size={140} level="M" color="#047857" background="#ecfdf5" label="Emerald Quiet" />
        </div>
    );
}

export function QrCodeTotpDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-6">
            <QrCode
                value="otpauth://totp/VibeUI:dev@teknovate.co.id?secret=JBSWY3DPEHPK3PXP&issuer=VibeUI"
                size={160}
                level="Q"
                copyable
                label="Authenticator App (2FA TOTP)"
            />
        </div>
    );
}

export function QrCodeActionsDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-6">
            <QrCode
                value="https://vibeui.teknovate.co.id/docs/react"
                size={160}
                downloadable
                copyable
                label="Download SVG/PNG or Copy"
            />
        </div>
    );
}

export function QrCodeInteractivePlaygroundDemo() {
    const [value, setValue] = React.useState('https://vibeui.dev/docs/react');
    const [level, setLevel] = React.useState<'L' | 'M' | 'Q' | 'H'>('M');

    return (
        <div className="flex flex-col sm:flex-row items-center gap-6 w-full max-w-lg">
            <QrCode value={value || 'https://vibeui.dev'} level={level} size={160} downloadable copyable label="Live Output" />
            <div className="flex-1 space-y-3 w-full">
                <Input
                    label="Encode Text / URL"
                    value={value}
                    onChange={(e) => setValue(e.currentTarget.value)}
                    placeholder="https://..."
                />
                <div className="flex flex-wrap gap-1.5">
                    {(['L', 'M', 'Q', 'H'] as const).map((ecc) => (
                        <Button key={ecc} size="xs" variant={level === ecc ? 'primary' : 'secondary'} onClick={() => setLevel(ecc)}>
                            ECC {ecc}
                        </Button>
                    ))}
                </div>
            </div>
        </div>
    );
}
