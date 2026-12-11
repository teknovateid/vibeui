import * as React from 'react';
import {
    Accordion,
    AccordionItem,
    Badge,
    Breadcrumb,
    Button,
    Card,
    CardDescription,
    CardHeader,
    CardTitle,
    ContextMenu,
    ContextMenuContent,
    ContextMenuItem,
    ContextMenuLabel,
    ContextMenuSeparator,
    ContextMenuTrigger,
    Dropdown,
    DropdownItem,
    DropdownLabel,
    DropdownMenu,
    DropdownSeparator,
    DropdownTrigger,
    Grid,
    GridItem,
    GridList,
    Header,
    Highlight,
    Nav,
    NavGroup,
    NavItem,
    NavLabel,
    QrCode,
    ShowList,
    ShowModal,
    Slider,
    Stepper,
    Todo,
    VibeImage,
    type AccordionVariant,
    type BreadcrumbSeparatorType,
    type HeaderVariant,
    type HighlightTheme,
    type NavVariant,
    type ShowFieldItem,
    type SliderVariant,
    type StepperStepItem,
    type StepperVariant,
} from '../index';

export function DropdownOverviewDemo() {
    const [lastAction, setLastAction] = React.useState('None selected');

    return (
        <div className="flex flex-wrap items-center justify-center gap-4">
            <Dropdown>
                <DropdownTrigger className="inline-flex items-center gap-2 rounded-lg border border-border bg-card px-3.5 py-2 text-sm font-medium text-foreground shadow-xs hover:bg-muted cursor-pointer">
                    Workspace Actions
                    <span aria-hidden="true">▾</span>
                </DropdownTrigger>
                <DropdownMenu align="start">
                    <DropdownLabel>Release Actions</DropdownLabel>
                    <DropdownItem shortcut="⌘D" onClick={() => setLastAction('Deploy to Staging')}>
                        Deploy to Staging
                    </DropdownItem>
                    <DropdownItem shortcut="⌘R" onClick={() => setLastAction('Rollback Snapshot')}>
                        Rollback Snapshot
                    </DropdownItem>
                    <DropdownSeparator />
                    <DropdownItem variant="destructive" onClick={() => setLastAction('Archive Service')}>
                        Archive Service
                    </DropdownItem>
                </DropdownMenu>
            </Dropdown>
            <Badge variant="outline" className="font-mono text-xs">{lastAction}</Badge>
        </div>
    );
}

export function DropdownVariantsDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-4">
            {(['default', 'compact'] as const).map((v) => (
                <Dropdown key={v}>
                    <DropdownTrigger className="inline-flex items-center gap-2 rounded-lg border border-border bg-card px-3 py-1.5 text-xs font-medium capitalize hover:bg-muted cursor-pointer">
                        variant=&quot;{v}&quot; ▾
                    </DropdownTrigger>
                    <DropdownMenu variant={v}>
                        <DropdownItem>Edit Route</DropdownItem>
                        <DropdownItem>Inspect Logs</DropdownItem>
                        <DropdownSeparator />
                        <DropdownItem variant="destructive">Disable</DropdownItem>
                    </DropdownMenu>
                </Dropdown>
            ))}
        </div>
    );
}

export function ContextOverviewDemo() {
    const [event, setEvent] = React.useState('Right-click the box to open menu');

    return (
        <div className="w-full max-w-md space-y-2 text-center">
            <ContextMenu>
                <ContextMenuTrigger className="rounded-xl border border-dashed border-border bg-muted/30 p-8 text-sm text-muted-foreground hover:bg-muted/50 select-none transition-colors cursor-context-menu">
                    Right-click anywhere inside this canvas
                </ContextMenuTrigger>
                <ContextMenuContent>
                    <ContextMenuLabel>Node Commands</ContextMenuLabel>
                    <ContextMenuItem shortcut="⌘C" onClick={() => setEvent('Copied endpoint URL')}>Copy URL</ContextMenuItem>
                    <ContextMenuItem shortcut="⌘E" onClick={() => setEvent('Opened inspector')}>Inspect Node</ContextMenuItem>
                    <ContextMenuSeparator />
                    <ContextMenuItem variant="destructive" onClick={() => setEvent('Drained worker node')}>Drain Node</ContextMenuItem>
                </ContextMenuContent>
            </ContextMenu>
            <p className="text-xs font-mono text-muted-foreground">{event}</p>
        </div>
    );
}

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

export function AccordionOverviewDemo() {
    return (
        <div className="w-full max-w-xl">
            <Accordion type="single" collapsible variant="card">
                <AccordionItem title="Does Vibe UI React require Composer or Livewire?" defaultOpen>
                    No — install <code className="font-mono">vibeui</code> via npm or scaffold TSX components directly with <code className="font-mono">npx vibeui add</code>.
                </AccordionItem>
                <AccordionItem title="How does Inertia v3 validation integrate?">
                    Wrap your form with <code className="font-mono">&lt;VibeForm errors=&#123;errors&#125; processing=&#123;processing&#125;&gt;</code> and pass errors to inputs via <code className="font-mono">normalizeInertiaError</code>.
                </AccordionItem>
                <AccordionItem title="Disabled Policy Section" disabled>
                    This section cannot be expanded when disabled.
                </AccordionItem>
            </Accordion>
        </div>
    );
}

export function AccordionVariantDemo({ variant }: { variant: AccordionVariant }) {
    return (
        <div className="w-full max-w-lg">
            <Accordion variant={variant}>
                <AccordionItem title={`variant="${variant}"`} defaultOpen>
                    Smooth animated disclosure panel using modern <code className="font-mono">grid-rows</code> transition.
                </AccordionItem>
                <AccordionItem title="Secondary Section">
                    Accessible keyboard navigation across panels.
                </AccordionItem>
            </Accordion>
        </div>
    );
}

export function AccordionSizesDemo() {
    return (
        <div className="space-y-3 w-full max-w-lg">
            {(['xs', 'sm', 'md', 'lg', 'xl'] as const).map((sz) => (
                <Accordion key={sz} variant="card" size={sz}>
                    <AccordionItem title={`Accordion size="${sz}"`}>
                        Balanced summary padding and trigger font scaling.
                    </AccordionItem>
                </Accordion>
            ))}
        </div>
    );
}

const STEPS: StepperStepItem[] = [
    { title: 'Workspace', description: 'Configure Rust crate & Vite Plus' },
    { title: 'Schema', description: 'Define Inertia props & validation' },
    { title: 'Deploy', description: 'Verify SSR & ship bundle' },
];

export function StepperOverviewDemo() {
    const [step, setStep] = React.useState(0);

    return (
        <div className="w-full max-w-xl space-y-4">
            <Stepper steps={STEPS} step={step} onStepChange={setStep} clickable />
            <div className="flex items-center justify-between pt-1">
                <Button size="xs" variant="secondary" disabled={step <= 0} onClick={() => setStep((s) => Math.max(0, s - 1))}>
                    Previous
                </Button>
                <span className="text-xs font-mono text-muted-foreground">Step {step + 1} of {STEPS.length}</span>
                <Button size="xs" variant="primary" disabled={step >= STEPS.length - 1} onClick={() => setStep((s) => Math.min(STEPS.length - 1, s + 1))}>
                    Continue
                </Button>
            </div>
        </div>
    );
}

export function StepperVariantDemo({ variant }: { variant: StepperVariant }) {
    return (
        <div className="w-full max-w-xl">
            <Stepper steps={STEPS} defaultStep={1} variant={variant} clickable={false} />
        </div>
    );
}

export function StepperSizesDemo() {
    return (
        <div className="space-y-4 w-full max-w-xl">
            {(['sm', 'md', 'lg'] as const).map((sz) => (
                <Stepper key={sz} steps={STEPS} defaultStep={1} size={sz} clickable={false} />
            ))}
        </div>
    );
}

export function SliderOverviewDemo() {
    return (
        <div className="w-full max-w-2xl">
            <Slider cols={2} gap="md" variant="card" controls markers loop label="Featured releases carousel">
                {[1, 2, 3, 4].map((num) => (
                    <div key={num} className="rounded-lg border border-border bg-card p-5 space-y-1.5">
                        <Badge variant="outline" size="xs" className="font-mono">Slide 0{num}</Badge>
                        <p className="font-semibold text-sm">Release Module #{num}</p>
                        <p className="text-xs text-muted-foreground">Native CSS scroll-snap carousel with zero layout shift.</p>
                    </div>
                ))}
            </Slider>
        </div>
    );
}

export function SliderVariantDemo({ variant }: { variant: SliderVariant }) {
    return (
        <div className="w-full max-w-xl">
            <Slider variant={variant} cols={1} markers>
                <div className="p-5 text-xs font-mono">variant=&quot;{variant}&quot; · Slide 1</div>
                <div className="p-5 text-xs font-mono">variant=&quot;{variant}&quot; · Slide 2</div>
            </Slider>
        </div>
    );
}

export function ImageOverviewDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full max-w-xl">
            <VibeImage
                src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=640&auto=format&fit=crop&q=80"
                alt="Abstract OKLCH surface gradient"
                caption="Click image to open Top-Layer lightbox zoom"
                aspectRatio="video"
                zoom
                skeleton
            />
            <VibeImage
                src="/invalid-image-path-demonstrating-fallback.png"
                alt="Graceful error state"
                caption="Graceful fallback placeholder when remote asset fails"
                aspectRatio="video"
                zoom={false}
            />
        </div>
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

const DEMO_TODO_TASKS = [
    { id: '1', title: 'Wire Inertia useForm errors', completed: true, group: 'Frontend', priority: 'high' as const },
    { id: '2', title: 'Verify Top-Layer modals & sheets', completed: false, group: 'Frontend', priority: 'medium' as const },
    { id: '3', title: 'Review DataTable bulk selection UX', completed: false, group: 'Release', priority: 'low' as const },
];

export function TodoOverviewDemo() {
    return (
        <div className="w-full">
            <Todo layout="list" reorderable defaultItems={DEMO_TODO_TASKS} />
        </div>
    );
}

export function TodoVariantDemo({ layout }: { layout: 'list' | 'board' }) {
    return (
        <div className="w-full">
            <Todo layout={layout} reorderable={layout === 'list'} defaultItems={DEMO_TODO_TASKS} />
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

export function DropdownControlledDemo() {
    const [open, setOpen] = React.useState(false);

    return (
        <div className="flex flex-wrap items-center justify-center gap-4">
            <Button size="xs" variant="secondary" onClick={() => setOpen((o) => !o)}>
                Programmatic Toggle ({open ? 'Open' : 'Closed'})
            </Button>
            <Dropdown open={open} onOpenChange={setOpen}>
                <DropdownTrigger className="rounded-lg border border-border px-3 py-1.5 text-sm font-medium bg-card">
                    End-Aligned Menu ▾
                </DropdownTrigger>
                <DropdownMenu align="end" variant="compact">
                    <DropdownLabel>Deployment Targets</DropdownLabel>
                    <DropdownItem shortcut="⌘S">Staging Cluster</DropdownItem>
                    <DropdownItem disabled>Maintenance Window (Disabled)</DropdownItem>
                    <DropdownSeparator />
                    <DropdownItem variant="destructive">Drain Node</DropdownItem>
                </DropdownMenu>
            </Dropdown>
        </div>
    );
}

export function ContextRowDemo() {
    const [action, setAction] = React.useState('Right-click any invoice row');

    return (
        <div className="w-full max-w-md space-y-3">
            <ContextMenu>
                <ContextMenuTrigger className="rounded-xl border border-border bg-card px-4 py-3 flex items-center justify-between text-sm cursor-context-menu hover:bg-muted/40 transition-colors">
                    <span className="font-medium">INV-2026-0091 · Acme Corp</span>
                    <Badge size="xs" variant="success">Paid</Badge>
                </ContextMenuTrigger>
                <ContextMenuContent>
                    <ContextMenuLabel>Invoice Actions</ContextMenuLabel>
                    <ContextMenuItem shortcut="⌘P" onClick={() => setAction('Downloaded PDF INV-2026-0091')}>Download PDF</ContextMenuItem>
                    <ContextMenuItem shortcut="⌘D" onClick={() => setAction('Duplicated INV-2026-0091')}>Duplicate Draft</ContextMenuItem>
                    <ContextMenuSeparator />
                    <ContextMenuItem variant="destructive" onClick={() => setAction('Voided INV-2026-0091')}>Void Invoice</ContextMenuItem>
                </ContextMenuContent>
            </ContextMenu>
            <p className="text-xs text-muted-foreground font-mono">Event: {action}</p>
        </div>
    );
}

export function AccordionOptionsDemo() {
    return (
        <Accordion type="multiple" variant="card" chevronPosition="left" className="w-full max-w-xl">
            <AccordionItem title="Left Chevron · Open by Default" defaultOpen>
                Allows expanding multiple sections simultaneously without closing siblings.
            </AccordionItem>
            <AccordionItem title="Secondary Inspectable Section">
                Keyboard Enter and Space toggle summary disclosure smoothly.
            </AccordionItem>
            <AccordionItem title="Locked Maintenance FAQ" disabled>
                Disabled panels cannot be toggled by users.
            </AccordionItem>
        </Accordion>
    );
}

const LINEAR_STEPS: StepperStepItem[] = [
    { title: 'Connect Repo', description: 'Verify SSH permissions' },
    { title: 'Configure Env', description: 'DATABASE_URL & secrets' },
    { title: 'Go Live', description: 'Zero-downtime swap' },
];

export function StepperLinearDemo() {
    const [step, setStep] = React.useState(1);

    return (
        <div className="space-y-4 w-full max-w-xl">
            <Stepper
                steps={LINEAR_STEPS}
                step={step}
                onStepChange={setStep}
                orientation="vertical"
                linear
            />
            <div className="flex gap-2">
                <Button size="xs" variant="secondary" disabled={step <= 0} onClick={() => setStep((s) => Math.max(0, s - 1))}>
                    Previous
                </Button>
                <Button size="xs" variant="primary" disabled={step >= LINEAR_STEPS.length - 1} onClick={() => setStep((s) => Math.min(LINEAR_STEPS.length - 1, s + 1))}>
                    Next Step
                </Button>
            </div>
        </div>
    );
}

export function SliderOptionsDemo() {
    return (
        <Slider cols={2} gap="sm" variant="card" controls="hover" loop={false} label="Hover-only controls multi-column track">
            <div className="rounded-lg bg-muted/40 p-6 text-center text-sm font-medium">Slide 1 · Edge Caching</div>
            <div className="rounded-lg bg-muted/40 p-6 text-center text-sm font-medium">Slide 2 · Instant Purge</div>
            <div className="rounded-lg bg-muted/40 p-6 text-center text-sm font-medium">Slide 3 · Rust Workers</div>
        </Slider>
    );
}

export function ImageAspectsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-3 gap-4 w-full max-w-2xl">
            <VibeImage
                src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=500&q=80"
                alt="Abstract square render"
                aspectRatio="square"
                zoom
                caption="Square (Click to Zoom)"
            />
            <VibeImage
                src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=500&q=80"
                alt="Code display 16:9"
                aspectRatio="video"
                zoom
                caption="16:9 Video Aspect"
            />
            <VibeImage
                src="/missing-image.png"
                alt="Broken image fallback"
                aspectRatio="video"
                caption="Graceful SVG Fallback"
            />
        </div>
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

export function TodoCallbacksDemo() {
    const [lastEvent, setLastEvent] = React.useState('Interact with tasks to log callbacks');

    return (
        <div className="space-y-3 w-full">
            <Todo
                reorderable={false}
                defaultItems={DEMO_TODO_TASKS}
                placeholder="Type task and press Enter..."
                onAdd={(title) => setLastEvent(`onAdd("${title}")`)}
                onToggle={(id, completed) => setLastEvent(`onToggle(${id}, ${String(completed)})`)}
                onDelete={(id) => setLastEvent(`onDelete(${id})`)}
            />
            <p className="text-xs font-mono text-muted-foreground">Callback: {lastEvent}</p>
        </div>
    );
}

export function QrCodeOptionsDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-6">
            <QrCode value="https://vibeui.dev/docs/react" size={140} level="H" color="#0f172a" background="#f8fafc" label="Level H · Custom Ink" downloadable />
            <QrCode value="otpauth://totp/VibeUI:dev@teknovate.id?secret=JBSWY3DPEHPK3PXP" size={140} level="Q" copyable label="TOTP Auth URI" />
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
