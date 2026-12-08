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
    type BreadcrumbSeparatorType,
    type HighlightTheme,
    type ShowFieldItem,
    type StepperStepItem,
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
                    <Badge variant="outline" size="sm" className="font-mono">v1.0</Badge>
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

export function HeaderVariantsDemo() {
    return (
        <div className="space-y-3 w-full">
            {(['default', 'glass', 'bordered', 'transparent', 'primary'] as const).map((v) => (
                <Header
                    key={v}
                    variant={v}
                    size="sm"
                    sticky={false}
                    className="rounded-lg"
                    brand={<span className="font-semibold text-xs capitalize">{v} Header</span>}
                    actions={<Button size="xs" variant="secondary">Action</Button>}
                />
            ))}
        </div>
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

export function NavVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 w-full">
            {(['sidebar', 'primary', 'subtle', 'line'] as const).map((v) => (
                <div key={v} className="rounded-xl border border-border bg-card p-2.5">
                    <Nav variant={v} density="compact">
                        <NavLabel>{v}</NavLabel>
                        <NavItem active href="#a">Active Item</NavItem>
                        <NavItem href="#b">Inactive Item</NavItem>
                    </Nav>
                </div>
            ))}
        </div>
    );
}

export function BreadcrumbOverviewDemo() {
    const [sep, setSep] = React.useState<BreadcrumbSeparatorType>('chevron');

    return (
        <div className="space-y-4 w-full max-w-xl">
            <div className="flex flex-wrap gap-1.5">
                {(['chevron', 'slash', 'arrow', 'dot'] as const).map((s) => (
                    <Button key={s} size="xs" variant={sep === s ? 'primary' : 'secondary'} onClick={() => setSep(s)}>
                        {s}
                    </Button>
                ))}
            </div>
            <Breadcrumb
                showHome
                separator={sep}
                items={[
                    { label: 'Docs', href: '#docs' },
                    { label: 'React', href: '#react' },
                    { label: 'Navigation', href: '#nav' },
                    { label: 'Breadcrumb', current: true },
                ]}
            />
        </div>
    );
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
            badge={<Badge size="sm" variant="success" className="rounded-full">4 Online</Badge>}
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

export function AccordionVariantsDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full">
            {(['default', 'separated', 'card', 'flush', 'filled', 'muted'] as const).map((v) => (
                <Accordion key={v} variant={v} size="sm">
                    <AccordionItem title={`variant="${v}"`} defaultOpen>
                        Smooth animated disclosure panel using modern <code className="font-mono">grid-rows</code> transition.
                    </AccordionItem>
                </Accordion>
            ))}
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

export function StepperVariantsDemo() {
    return (
        <div className="space-y-5 w-full max-w-2xl">
            {(['default', 'dots', 'progress', 'cards', 'pill'] as const).map((v) => (
                <div key={v} className="space-y-1.5">
                    <span className="text-xs font-mono text-muted-foreground">variant=&quot;{v}&quot;</span>
                    <Stepper steps={STEPS} defaultStep={1} variant={v} size="sm" clickable={false} />
                </div>
            ))}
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

export function SliderVariantsDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full">
            {(['default', 'card', 'flush', 'elevated', 'muted'] as const).map((v) => (
                <Slider key={v} variant={v} cols={1} markers={false}>
                    <div className="p-4 text-xs font-mono">variant=&quot;{v}&quot; · Slide 1</div>
                    <div className="p-4 text-xs font-mono">variant=&quot;{v}&quot; · Slide 2</div>
                </Slider>
            ))}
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
    const [theme, setTheme] = React.useState<HighlightTheme>('vibe');
    const [lineNumbers, setLineNumbers] = React.useState(true);

    return (
        <div className="w-full max-w-2xl space-y-3">
            <div className="flex flex-wrap items-center justify-between gap-2">
                <div className="flex flex-wrap gap-1.5">
                    {(['vibe', 'github-dark', 'github-light', 'dracula', 'tokyo-night', 'nord'] as const).map((t) => (
                        <Button key={t} size="xs" variant={theme === t ? 'primary' : 'secondary'} onClick={() => setTheme(t)}>
                            {t}
                        </Button>
                    ))}
                </div>
                <Button size="xs" variant="ghost" onClick={() => setLineNumbers((v) => !v)}>
                    Lines: {lineNumbers ? 'On' : 'Off'}
                </Button>
            </div>
            <Highlight
                title="resources/js/pages/Profile.tsx"
                language="tsx"
                theme={theme}
                lineNumbers={lineNumbers}
                copyable
                code={SAMPLE_SNIPPET}
            />
        </div>
    );
}

export function TodoOverviewDemo() {
    const [layout, setLayout] = React.useState<'list' | 'board'>('list');

    return (
        <div className="w-full max-w-2xl space-y-3">
            <div className="flex justify-end gap-1.5">
                <Button size="xs" variant={layout === 'list' ? 'primary' : 'secondary'} onClick={() => setLayout('list')}>List</Button>
                <Button size="xs" variant={layout === 'board' ? 'primary' : 'secondary'} onClick={() => setLayout('board')}>Board</Button>
            </div>
            <Todo layout={layout} reorderable />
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
                <Button size="sm" variant="primary" onClick={() => setOpen(true)}>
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
                <Button key={sz} size="sm" variant="secondary" onClick={() => setSize(sz)}>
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
