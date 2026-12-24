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
    DEFAULT_ALERT_SOUNDS,
    DEFAULT_TOAST_SOUNDS,
    FormActions,
    Header,
    Input,
    Nav,
    NavGroup,
    NavItem,
    NavLabel,
    Select,
    Separator,
    ShortcutModal,
    VibeForm,
    formatShortcutKeys,
    isApplePlatform,
    parseShortcutCombo,
    playAudioFeedback,
    useVibeAlert,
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
                <code className="font-mono">meta[name="color-scheme"]</code> (native browser chrome).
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
                    <Badge variant="outline" className="font-mono">Figtree</Badge>
                    <Badge variant="secondary" className="font-mono">tabular-nums</Badge>
                </div>
                <Button
                    size="sm"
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

export function LayoutVariantDemo({ shell }: { shell: 'sidebar' | 'topbar' }) {
    if (shell === 'sidebar') {
        return (
            <div className="w-full rounded-xl border border-border overflow-hidden bg-background grid grid-cols-1 sm:grid-cols-4 min-h-48">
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
                        <Badge variant="outline">Inertia Link Ready</Badge>
                    </div>
                    <div className="p-4 text-xs text-muted-foreground">Main workspace slot</div>
                </div>
            </div>
        );
    }

    return (
        <div className="w-full rounded-xl border border-border overflow-hidden bg-background min-h-48 flex flex-col">
            <div className="h-11 px-4 border-b border-border flex items-center justify-between">
                <div className="flex items-center gap-4 text-xs">
                    <span className="font-bold">Vibe App</span>
                    <span className="px-2 py-1 rounded-md bg-muted font-medium">Overview</span>
                    <span className="text-muted-foreground">Billing</span>
                </div>
                <Badge variant="secondary" className="rounded-full">v1.0</Badge>
            </div>
            <div className="p-4 text-xs text-muted-foreground flex-1">Centered max-w-7xl content container</div>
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
                <Button onClick={() => setOpen(true)}>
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

export function InstallationQuickDemo() {
    const toast = useVibeToast();
    const [project, setProject] = React.useState('acme-billing');
    const [mode, setMode] = React.useState('npm');

    return (
        <Card className="w-full max-w-md mx-auto">
            <CardHeader>
                <CardTitle>First Vibe UI Screen</CardTitle>
                <CardDescription>React 19 + Tailwind CSS v4 ready out of the box.</CardDescription>
            </CardHeader>
            <CardContent className="space-y-4">
                <Input
                    label="App Slug"
                    value={project}
                    onChange={(e) => setProject(e.currentTarget.value)}
                    prefix="vibe/"
                />
                <Select
                    label="Install Strategy"
                    value={mode}
                    onValueChange={(v) => setMode(String(v))}
                    options={[
                        { value: 'npm', label: 'NPM Package (import from @teknovate/vibeui)' },
                        { value: 'cli', label: 'CLI Copy-Paste (npx vibeui add)' },
                    ]}
                />
            </CardContent>
            <CardFooter className="justify-end gap-2">
                <Button variant="secondary" onClick={() => setProject('acme-billing')}>
                    Reset
                </Button>
                <Button
                    variant="primary"
                    onClick={() => toast.success(`Initialized ${project} via ${mode.toUpperCase()} mode`)}
                >
                    Verify Setup
                </Button>
            </CardFooter>
        </Card>
    );
}

const TOKEN_SWATCHES = [
    { name: '--primary', cls: 'bg-primary text-primary-foreground', label: 'Primary', value: '#18181b / #fafafa (dark)', role: 'Primary action, default foreground' },
    { name: '--secondary', cls: 'bg-secondary text-secondary-foreground', label: 'Secondary', value: '#f4f4f5 / #27272a (dark)', role: 'Secondary action, muted surface' },
    { name: '--success', cls: 'bg-success text-success-foreground', label: 'Success', value: '#10b981', role: 'Confirmation, completed, saved' },
    { name: '--warning', cls: 'bg-warning text-warning-foreground', label: 'Warning', value: '#f59e0b', role: 'Warning, threshold caution' },
    { name: '--destructive', cls: 'bg-destructive text-destructive-foreground', label: 'Destructive', value: '#ef4444', role: 'Error, danger, delete' },
    { name: '--info', cls: 'bg-info text-info-foreground', label: 'Info', value: '#0ea5e9', role: 'Information, help, system notice' },
    { name: '--muted', cls: 'bg-muted text-muted-foreground', label: 'Muted', value: '#f4f4f5 / #1f1f23 (dark)', role: 'Secondary text, placeholder' },
];

export function DesignSystemTokensDemo() {
    const { isDark, toggle } = useVibeTheme();

    return (
        <div className="w-full space-y-5">
            <div className="flex flex-wrap items-center justify-between gap-2">
                <div className="flex flex-wrap gap-1.5">
                    <Badge variant="outline" className="font-mono">CSS Tokens</Badge>
                    <Badge variant="secondary" className="rounded-full font-mono">@theme inline</Badge>
                </div>
                <Button variant="secondary" onClick={toggle}>
                    Preview {isDark ? 'Light' : 'Dark'} Tokens
                </Button>
            </div>
            <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
                {TOKEN_SWATCHES.map((swatch) => (
                    <div key={swatch.name} className="vibe-card border border-border bg-card shadow-2xs p-0 overflow-hidden">
                        <div className={`${swatch.cls} px-4 py-5 flex flex-col gap-1`}>
                            <span className="text-xs font-mono font-bold opacity-80">{swatch.name}</span>
                            <span className="text-base font-semibold">{swatch.label}</span>
                        </div>
                        <div className="px-3 py-2.5 space-y-0.5">
                            <p className="text-[11px] text-muted-foreground font-mono truncate">{swatch.value}</p>
                            <p className="text-[11px] text-muted-foreground/70">{swatch.role}</p>
                        </div>
                    </div>
                ))}
            </div>
            <div className="grid grid-cols-2 sm:grid-cols-4 gap-3">
                {['rounded-sm', 'rounded-md', 'rounded-lg', 'rounded-2xl'].map((r) => (
                    <div key={r} className={`border border-border bg-muted/40 p-3 text-center font-mono text-xs ${r}`}>
                        {r}
                    </div>
                ))}
            </div>
        </div>
    );
}

export function DesignSystemSurfacesDemo() {
    return (
        <div className="w-full grid grid-cols-1 md:grid-cols-2 gap-4">
            <Card>
                <CardHeader>
                    <div className="flex items-center justify-between">
                        <CardTitle>Semantic Card Surface</CardTitle>
                        <Badge variant="success" dot>Active</Badge>
                    </div>
                    <CardDescription>Uses --card, --card-foreground, and --border tokens automatically.</CardDescription>
                </CardHeader>
                <CardContent className="space-y-3">
                    <Input label="API Endpoint" defaultValue="https://api.vibe.test/v1" />
                </CardContent>
                <CardFooter className="justify-end gap-2">
                    <Button variant="secondary">Cancel</Button>
                    <Button variant="primary">Save Token</Button>
                </CardFooter>
            </Card>
            <div className="space-y-3">
                <AlertBanner variant="info" title="Border & Ring Cascade">
                    All controls share <code className="font-mono">--input</code> borders and{' '}
                    <code className="font-mono">--ring</code> focus halos.
                </AlertBanner>
                <AlertBanner variant="warning" title="Theme Inheritance">
                    Override tokens once in <code className="font-mono">app.css</code> and every React primitive updates live.
                </AlertBanner>
            </div>
        </div>
    );
}

export function DesignSystemAlphaDemo() {
    return (
        <div className="w-full grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div className="rounded-xl border border-primary/25 bg-primary/10 p-4 space-y-1">
                <p className="font-mono text-xs font-semibold text-primary">bg-primary/10</p>
                <p className="text-xs text-muted-foreground">Soft active highlight surface with /25 border contrast.</p>
            </div>
            <div className="rounded-xl border border-success/30 bg-success/10 p-4 space-y-1">
                <p className="font-mono text-xs font-semibold text-success">bg-success/10</p>
                <p className="text-xs text-muted-foreground">Tailwind slash opacity preserves crisp contrast across both light and dark modes.</p>
            </div>
            <div className="rounded-xl border border-destructive/30 bg-destructive/10 p-4 space-y-1">
                <p className="font-mono text-xs font-semibold text-destructive">bg-destructive/10</p>
                <p className="text-xs text-muted-foreground">Consistent semantic alert wash without hard-coded hex opacity hacks.</p>
            </div>
        </div>
    );
}

export function TypographyScaleDemo() {
    return (
        <div className="w-full space-y-4 rounded-xl border border-border bg-card p-5">
            <div className="flex items-baseline justify-between gap-4 border-b border-border/60 pb-3">
                <span className="text-4xl font-extrabold tracking-tight">Display — 36px</span>
                <code className="font-mono text-xs text-muted-foreground">text-4xl font-extrabold tracking-tight</code>
            </div>
            <div className="flex items-baseline justify-between gap-4 border-b border-border/60 pb-3">
                <span className="text-3xl font-bold tracking-tight">Heading H1 — 30px</span>
                <code className="font-mono text-xs text-muted-foreground">text-3xl font-bold tracking-tight</code>
            </div>
            <div className="flex items-baseline justify-between gap-4 border-b border-border/60 pb-3">
                <span className="text-2xl font-semibold tracking-tight">Heading H2 — 24px</span>
                <code className="font-mono text-xs text-muted-foreground">text-2xl font-semibold</code>
            </div>
            <div className="flex items-baseline justify-between gap-4 border-b border-border/60 pb-3">
                <span className="text-lg font-semibold">Section H3 — 18px</span>
                <code className="font-mono text-xs text-muted-foreground">text-lg font-semibold</code>
            </div>
            <div className="flex items-baseline justify-between gap-4 border-b border-border/60 pb-3">
                <span className="vibe-lead">Lead Copy — 18px/20px (.vibe-lead)</span>
                <code className="font-mono text-xs text-muted-foreground">vibe-lead</code>
            </div>
            <div className="flex items-baseline justify-between gap-4 border-b border-border/60 pb-3">
                <span className="text-sm text-foreground">Body Paragraph — 14px</span>
                <code className="font-mono text-xs text-muted-foreground">text-sm text-foreground</code>
            </div>
            <div className="flex items-baseline justify-between gap-4 border-b border-border/60 pb-3">
                <span className="text-xs text-muted-foreground">Caption / Metadata — 12px</span>
                <code className="font-mono text-xs text-muted-foreground">text-xs text-muted-foreground</code>
            </div>
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                <div className="rounded-lg border border-border/70 bg-muted/20 p-3">
                    <p className="text-[11px] font-mono text-muted-foreground mb-1">Proportional (default)</p>
                    <p className="text-sm font-semibold">1,111.00 / 9,888.88</p>
                </div>
                <div className="rounded-lg border border-border/70 bg-muted/20 p-3">
                    <p className="text-[11px] font-mono text-muted-foreground mb-1">tabular-nums</p>
                    <p className="text-sm font-semibold tabular-nums font-mono">1,111.00 / 9,888.88</p>
                </div>
            </div>
        </div>
    );
}

export function TypographyColorsDemo() {
    return (
        <div className="w-full grid grid-cols-1 sm:grid-cols-2 gap-3 rounded-xl border border-border bg-card p-5 text-sm">
            <div>
                <p className="text-foreground font-medium">text-foreground — Primary ink</p>
                <span className="text-[11px] font-mono text-muted-foreground">--foreground</span>
            </div>
            <div>
                <p className="text-card-foreground font-medium">text-card-foreground — Card surface text</p>
                <span className="text-[11px] font-mono text-muted-foreground">--card-foreground</span>
            </div>
            <div>
                <p className="text-muted-foreground">text-muted-foreground — Captions &amp; hints</p>
                <span className="text-[11px] font-mono text-muted-foreground">--muted-foreground</span>
            </div>
            <div>
                <p className="text-primary font-medium">text-primary — Links &amp; active indicators</p>
                <span className="text-[11px] font-mono text-muted-foreground">--primary</span>
            </div>
            <div>
                <p className="text-success font-medium">text-success — Healthy metrics</p>
                <span className="text-[11px] font-mono text-muted-foreground">--success</span>
            </div>
            <div>
                <p className="text-warning font-medium">text-warning — Caution notices</p>
                <span className="text-[11px] font-mono text-muted-foreground">--warning</span>
            </div>
            <div>
                <p className="text-info font-medium">text-info — System guidance</p>
                <span className="text-[11px] font-mono text-muted-foreground">--info</span>
            </div>
            <div>
                <p className="text-destructive font-medium">text-destructive — Errors &amp; deletes</p>
                <span className="text-[11px] font-mono text-muted-foreground">--destructive</span>
            </div>
        </div>
    );
}

export function TypographyProseDemo() {
    return (
        <article className="vibe-prose w-full rounded-xl border border-border bg-card p-6">
            <h2>Designing Readable Editorial Content</h2>
            <p className="vibe-lead">
                Apply <code className="vibe-code-inline">.vibe-prose</code> for clean optical vertical rhythm, heading spacing,
                inline code chips, and keyboard caps automatically.
            </p>
            <p>
                Press <kbd className="vibe-kbd">Ctrl</kbd> + <kbd className="vibe-kbd">K</kbd> anytime or import{' '}
                <code className="vibe-code-inline">vibeui/styles.css</code> to keep headings, lists, and blockquotes unified.
            </p>
            <ul>
                <li>Readable ~65ch line measure preventing horizontal eye strain.</li>
                <li>Semantic borders and surfaces adapting seamlessly in dark mode.</li>
            </ul>
            <blockquote>
                Pair clean geometric headings with tabular numerals so numbers align down every table column.
            </blockquote>
        </article>
    );
}

export function ThemingSyncDemo() {
    const { mode, isDark, setMode, toggle } = useVibeTheme();
    const [domSnapshot, setDomSnapshot] = React.useState({ htmlDark: false, metaContent: 'light dark' });

    React.useEffect(() => {
        const readSnapshot = () => {
            const meta = document.querySelector<HTMLMetaElement>('meta[name="color-scheme"]');
            setDomSnapshot({
                htmlDark: document.documentElement.classList.contains('dark'),
                metaContent: meta?.content || 'unset',
            });
        };
        readSnapshot();
        window.addEventListener('vibe-theme-changed', readSnapshot);
        return () => window.removeEventListener('vibe-theme-changed', readSnapshot);
    }, [mode, isDark]);

    return (
        <div className="w-full max-w-xl space-y-4">
            <div className="flex flex-wrap items-center justify-between gap-3">
                <ButtonGroup>
                    {(['light', 'dark', 'system'] as const).map((m) => (
                        <Button key={m} variant={mode === m ? 'primary' : 'secondary'} onClick={() => setMode(m)}>
                            {m}
                        </Button>
                    ))}
                </ButtonGroup>
                <Button variant="secondary" onClick={toggle}>
                    Toggle ({isDark ? 'Dark' : 'Light'})
                </Button>
            </div>
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs font-mono">
                <div className="rounded-lg border border-border bg-card p-3">
                    <span className="text-muted-foreground block mb-1">html.dark</span>
                    <span className="font-semibold text-foreground">{String(domSnapshot.htmlDark)}</span>
                </div>
                <div className="rounded-lg border border-border bg-card p-3">
                    <span className="text-muted-foreground block mb-1">meta[name="color-scheme"]</span>
                    <span className="font-semibold text-foreground">{domSnapshot.metaContent}</span>
                </div>
            </div>
        </div>
    );
}

export function LayoutCustomShellDemo() {
    const [section, setSection] = React.useState('overview');

    return (
        <div className="w-full rounded-xl border border-border overflow-hidden bg-background">
            <Header
                variant="bordered"
                brand={<span className="text-sm font-bold tracking-tight">Studio Cockpit</span>}
                actions={<Badge variant="secondary" className="rounded-full">Prod v2</Badge>}
            />
            <div className="grid grid-cols-1 sm:grid-cols-3 min-h-44">
                <div className="border-b sm:border-b-0 sm:border-r border-border bg-sidebar p-3">
                    <Nav variant="sidebar" density="compact">
                        <NavLabel>Workspace</NavLabel>
                        <NavItem active={section === 'overview'} onClick={() => setSection('overview')}>
                            Overview
                        </NavItem>
                        <NavGroup title="Telemetry" defaultOpen>
                            <NavItem active={section === 'traces'} onClick={() => setSection('traces')}>
                                Live Traces
                            </NavItem>
                            <NavItem active={section === 'queues'} onClick={() => setSection('queues')}>
                                Job Queues
                            </NavItem>
                        </NavGroup>
                    </Nav>
                </div>
                <div className="sm:col-span-2 p-4 flex flex-col justify-between gap-3">
                    <div>
                        <p className="text-xs font-semibold uppercase tracking-wider text-muted-foreground">Active Panel</p>
                        <h4 className="text-base font-semibold capitalize mt-0.5">{section}</h4>
                    </div>
                    <p className="text-xs text-muted-foreground">
                        Compose custom shells directly from Header, Nav, NavGroup, and Sheet when SidebarLayout is too opinionated.
                    </p>
                </div>
            </div>
        </div>
    );
}

export function ShortcutFormatDemo() {
    const [combo, setCombo] = React.useState('mod+shift+k');
    const formatted = formatShortcutKeys(combo);
    const parsed = parseShortcutCombo(combo);
    const apple = isApplePlatform();

    return (
        <div className="w-full max-w-lg space-y-4">
            <div className="flex flex-wrap gap-2">
                {['mod+k', 'mod+shift+k', 'alt+s', 'F1'].map((preset) => (
                    <Button
                        key={preset}
                        size="sm"
                        variant={combo === preset ? 'primary' : 'secondary'}
                        onClick={() => setCombo(preset)}
                    >
                        {preset}
                    </Button>
                ))}
            </div>
            <div className="rounded-xl border border-border bg-card p-4 space-y-2.5 text-xs">
                <div className="flex items-center justify-between">
                    <span className="text-muted-foreground">Formatted ({apple ? 'Apple' : 'Windows/Linux'}):</span>
                    <div className="flex items-center gap-1">
                        {formatted.map((key, idx) => (
                            <kbd key={idx} className="px-2 py-0.5 rounded border border-border bg-muted font-mono font-semibold">
                                {key}
                            </kbd>
                        ))}
                    </div>
                </div>
                <div className="flex items-center justify-between font-mono text-muted-foreground">
                    <span>parseShortcutCombo:</span>
                    <span>{JSON.stringify(parsed)}</span>
                </div>
            </div>
        </div>
    );
}

const SYNTH_PRESETS: Array<{ token: string; type: string; label: string }> = [
    { token: 'chime', type: 'info', label: 'chime' },
    { token: 'pop', type: 'info', label: 'pop' },
    { token: 'beep', type: 'info', label: 'beep' },
    { token: 'auto', type: 'success', label: 'auto (success)' },
    { token: 'auto', type: 'info', label: 'auto (info)' },
    { token: 'auto', type: 'warning', label: 'auto (warning)' },
    { token: 'auto', type: 'confirm', label: 'auto (confirm)' },
    { token: 'auto', type: 'error', label: 'auto (error)' },
];

export function SoundPresetsDemo() {
    const [channel, setChannel] = React.useState<'toast' | 'alert'>('toast');
    const [lastPlayed, setLastPlayed] = React.useState('Click a preset to audition');
    const toast = useVibeToast();

    const triggerPreset = (item: (typeof SYNTH_PRESETS)[number]) => {
        playAudioFeedback(item.token, { type: item.type, channel });
        setLastPlayed(`${item.label} · ${channel}`);
    };

    return (
        <div className="w-full max-w-2xl space-y-4">
            <div className="flex flex-wrap items-center justify-between gap-3 border-b border-border/60 pb-3">
                <ButtonGroup>
                    {(['toast', 'alert'] as const).map((ch) => (
                        <Button
                            key={ch}
                            variant={channel === ch ? 'primary' : 'secondary'}
                            onClick={() => setChannel(ch)}
                            className="capitalize"
                        >
                            {ch} channel
                        </Button>
                    ))}
                </ButtonGroup>
                <Badge variant="secondary" className="rounded-full font-mono text-xs">
                    {lastPlayed}
                </Badge>
            </div>
            <div className="space-y-3">
                <div className="space-y-1.5">
                    <p className="text-[11px] font-medium uppercase tracking-wider text-muted-foreground">
                        Presets
                    </p>
                    <div className="flex flex-wrap items-center gap-2">
                        {SYNTH_PRESETS.filter((item) => item.token !== 'auto').map((item) => (
                            <Button
                                key={item.label}
                                variant="secondary"
                                onClick={() => triggerPreset(item)}
                            >
                                {item.label}
                            </Button>
                        ))}
                        <Button
                            variant="primary"
                            onClick={() =>
                                toast.toast({
                                    type: 'success',
                                    sound: 'chime',
                                    title: 'Chime Toast',
                                    message: 'Warm Fmaj9 Web Audio chime played with zero asset fetch.',
                                })
                            }
                        >
                            Toast + Chime
                        </Button>
                    </div>
                </div>
                <div className="space-y-1.5">
                    <p className="text-[11px] font-medium uppercase tracking-wider text-muted-foreground">
                        Auto by Type
                    </p>
                    <div className="flex flex-wrap items-center gap-2">
                        {SYNTH_PRESETS.filter((item) => item.token === 'auto').map((item) => (
                            <Button
                                key={item.label}
                                variant="secondary"
                                onClick={() => triggerPreset(item)}
                            >
                                {item.label}
                            </Button>
                        ))}
                    </div>
                </div>
            </div>
        </div>
    );
}

export function SoundAssetsDemo() {
    const { alert } = useVibeAlert();
    const toast = useVibeToast();

    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            <Button
                variant="primary"
                onClick={() =>
                    toast.toast({
                        type: 'success',
                        sound: DEFAULT_TOAST_SOUNDS.success,
                        title: 'Default MP3 (Success)',
                        message: DEFAULT_TOAST_SOUNDS.success,
                    })
                }
            >
                Toast MP3 (Success)
            </Button>
            <Button
                variant="secondary"
                onClick={() =>
                    void alert({
                        type: 'confirm',
                        sound: DEFAULT_ALERT_SOUNDS.confirm,
                        title: 'Confirm MP3 Asset',
                        message: DEFAULT_ALERT_SOUNDS.confirm,
                    })
                }
            >
                Alert MP3 (Confirm)
            </Button>
            <Button
                variant="secondary"
                onClick={() =>
                    toast.toast({
                        type: 'info',
                        sound: '/vibe/sounds/mixkit-software-interface-remove-2576.wav',
                        title: 'Custom WAV Asset',
                        message: 'Plays /vibe/sounds/mixkit-software-interface-remove-2576.wav.',
                    })
                }
            >
                Custom WAV
            </Button>
            <Button
                variant="secondary"
                onClick={() =>
                    toast.toast({
                        type: 'info',
                        sound: false,
                        title: 'Muted Notification',
                        message: 'Silenced cleanly with sound: false.',
                    })
                }
            >
                Muted (false)
            </Button>
        </div>
    );
}
