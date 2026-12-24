import * as React from 'react';
import {
    Accordion,
    AccordionContent,
    AccordionHeading,
    AccordionItem,
    Badge,
    Button,
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
    ImageGallery,
    ImageLightbox,
    Input,
    Stepper,
    StepperActions,
    StepperFinish,
    StepperHeader,
    StepperNext,
    StepperPanel,
    StepperPanels,
    StepperPrevious,
    StepperStep,
    Tabs,
    TabsList,
    TabsPanel,
    TabsPanels,
    TabsTrigger,
    VibeImage,
    type AccordionVariant,
    type StepperStepItem,
    type StepperVariant,
    type TabsVariant,
} from '../index';

function UserIcon() {
    return (
        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
            <circle cx="12" cy="7" r="4" />
        </svg>
    );
}

function ShieldIcon() {
    return (
        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
        </svg>
    );
}

function KeyIcon() {
    return (
        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
            <circle cx="7.5" cy="15.5" r="4.5" />
            <path d="m21 2-9.6 9.6" />
            <path d="m15.5 7.5 3 3L22 7l-3-3" />
        </svg>
    );
}

function BoltIcon() {
    return (
        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
            <path d="M13 2 3 14h9l-1 8 10-12h-9z" />
        </svg>
    );
}

/* -------------------------------------------------------------------------- */
/* Tabs Demos                                                                 */
/* -------------------------------------------------------------------------- */

export function TabsOverviewDemo() {
    const [layout, setLayout] = React.useState<'rows' | 'cols'>('rows');

    return (
        <div className="w-full max-w-xl space-y-3">
            <div className="flex justify-end">
                <Button variant="secondary" onClick={() => setLayout((l) => (l === 'rows' ? 'cols' : 'rows'))}>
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

export function TabsLayoutsCardDemo() {
    return (
        <div className="w-full max-w-2xl">
            <Card>
                <CardHeader>
                    <CardTitle>Workspace Settings</CardTitle>
                    <CardDescription>Vertical sidebar tabs (layout=&quot;cols&quot;) nested cleanly inside a Card container.</CardDescription>
                </CardHeader>
                <CardContent>
                    <Tabs defaultValue="general" layout="cols" variant="sidebar">
                        <TabsList mobileTitle="Workspace section">
                            <TabsTrigger value="general" icon={<UserIcon />}>General</TabsTrigger>
                            <TabsTrigger value="security" icon={<ShieldIcon />} badge="2FA">Security</TabsTrigger>
                            <TabsTrigger value="billing" icon={<KeyIcon />}>Plan &amp; Quotas</TabsTrigger>
                        </TabsList>
                        <TabsPanels className="rounded-xl border border-border/60 bg-muted/20 p-4">
                            <TabsPanel value="general" className="space-y-3">
                                <Input label="Workspace Name" defaultValue="Teknovate Edge" />
                                <Button size="sm" variant="primary">Save Workspace</Button>
                            </TabsPanel>
                            <TabsPanel value="security" className="space-y-2 text-sm text-muted-foreground">
                                <p className="font-medium text-foreground">Enforced Hardware Passkeys</p>
                                <p>All production operators require WebAuthn hardware keys before SSH or deploy actions.</p>
                            </TabsPanel>
                            <TabsPanel value="billing" className="space-y-2 text-sm text-muted-foreground">
                                <div className="flex items-center gap-2">
                                    <span className="font-medium text-foreground">Enterprise Tier</span>
                                    <Badge variant="success" className="rounded-full">Active</Badge>
                                </div>
                                <p>Includes unlimited edge POPs, zero-downtime deploys, and 90-day telemetry retention.</p>
                            </TabsPanel>
                        </TabsPanels>
                    </Tabs>
                </CardContent>
            </Card>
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

function LazyHeavyPanel() {
    const [mountedAt] = React.useState(() => new Date().toLocaleTimeString());
    return (
        <p className="text-xs text-muted-foreground">
            Lazily mounted on first activation at <span className="font-mono text-foreground">{mountedAt}</span> (stays mounted once opened).
        </p>
    );
}

export function TabsIconsBadgesLazyDemo() {
    return (
        <div className="w-full max-w-xl">
            <Tabs defaultValue="profile" variant="underline">
                <TabsList>
                    <TabsTrigger value="profile" icon={<UserIcon />}>Profile</TabsTrigger>
                    <TabsTrigger value="alerts" icon={<ShieldIcon />} badge={3} badgeVariant="warning">Alerts</TabsTrigger>
                    <TabsTrigger value="telemetry" icon={<BoltIcon />} badge="Lazy" badgeVariant="info">Telemetry</TabsTrigger>
                </TabsList>
                <TabsPanels className="pt-2">
                    <TabsPanel value="profile" className="text-xs text-muted-foreground">
                        Leading SVG icons inherit active tab text color automatically.
                    </TabsPanel>
                    <TabsPanel value="alerts" className="text-xs text-muted-foreground">
                        3 unacknowledged edge certificate renewal warnings.
                    </TabsPanel>
                    <TabsPanel value="telemetry" lazy>
                        <LazyHeavyPanel />
                    </TabsPanel>
                </TabsPanels>
            </Tabs>
        </div>
    );
}

export function TabsFittedControlledDemo() {
    const [tab, setTab] = React.useState('api');

    return (
        <div className="w-full max-w-xl space-y-4">
            <div className="flex flex-wrap items-center gap-2 text-xs text-muted-foreground">
                <span>Active tab: <strong className="font-mono text-foreground">{tab}</strong></span>
                <Button variant="secondary" onClick={() => setTab(tab === 'api' ? 'webhooks' : 'api')}>
                    Toggle Programmatically
                </Button>
            </div>
            <Tabs value={tab} onValueChange={setTab} fitted variant="pill">
                <TabsList grow>
                    <TabsTrigger value="api" badge="v3">API Routes</TabsTrigger>
                    <TabsTrigger value="webhooks" badge={4} badgeVariant="info">Webhooks</TabsTrigger>
                    <TabsTrigger value="billing" disabled>Billing (Locked)</TabsTrigger>
                </TabsList>
                <TabsPanels>
                    <TabsPanel value="api" className="text-xs text-muted-foreground">
                        Controlled tab active: api (Home/End/Arrow keys skip disabled tabs automatically).
                    </TabsPanel>
                    <TabsPanel value="webhooks" className="text-xs text-muted-foreground">
                        4 active signed webhook destinations configured.
                    </TabsPanel>
                    <TabsPanel value="billing">Locked</TabsPanel>
                </TabsPanels>
            </Tabs>
        </div>
    );
}

export function TabsPersistenceDemo() {
    const [syncClicks, setSyncClicks] = React.useState('overview');

    return (
        <div className="w-full max-w-xl space-y-3">
            <Tabs
                id="docs-demo-persist-tabs"
                defaultValue="overview"
                persist
                syncUrl="demo_tab"
                mobileMode="collapsible"
                onValueChange={setSyncClicks}
                variant="button"
            >
                <TabsList mobileTitle="Select persisted view">
                    <TabsTrigger value="overview">Overview</TabsTrigger>
                    <TabsTrigger value="deploys">Deploys</TabsTrigger>
                    <TabsTrigger value="audit">Audit Log</TabsTrigger>
                </TabsList>
                <TabsPanels className="rounded-xl border border-border/60 bg-muted/20 p-3 text-xs text-muted-foreground">
                    <TabsPanel value="overview">
                        Saved in localStorage (<code className="font-mono">vibe-tabs-docs-demo-persist-tabs</code>) &amp; synced to <code className="font-mono">?demo_tab={syncClicks}</code>.
                    </TabsPanel>
                    <TabsPanel value="deploys">
                        Deployment history remains selected across page reloads via anti-FOUC persistence.
                    </TabsPanel>
                    <TabsPanel value="audit">
                        Collapsible mobile accordion header activates below the <code className="font-mono">md</code> breakpoint.
                    </TabsPanel>
                </TabsPanels>
            </Tabs>
        </div>
    );
}

/* -------------------------------------------------------------------------- */
/* Accordion Demos                                                            */
/* -------------------------------------------------------------------------- */

export function AccordionOverviewDemo() {
    return (
        <div className="w-full max-w-xl">
            <Accordion type="single" collapsible variant="card">
                <AccordionItem title="Does Vibe UI React require Composer or Livewire?" defaultOpen>
                    No — install <code className="font-mono">@teknovate/vibeui</code> via npm or scaffold TSX components directly with <code className="font-mono">npx vibe add</code>.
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

export function AccordionBasicUsageDemo() {
    return (
        <div className="w-full max-w-xl">
            <Accordion type="single" collapsible defaultValue="q1">
                <AccordionItem value="q1" title="What is Vibe UI React?">
                    A cohesive library of Tailwind v4 + React 19 primitives sharing design tokens with Vibe UI Blade.
                </AccordionItem>
                <AccordionItem value="q2" title="Is zero-JS accessibility supported?">
                    Every disclosure uses semantic buttons, `aria-expanded`, keyboard activation, and optional `hidden=&quot;until-found&quot;`.
                </AccordionItem>
                <AccordionItem value="q3" title="How are theme colors customized?">
                    Configure OKLCH custom properties once in your root CSS layer and every component adapts automatically.
                </AccordionItem>
            </Accordion>
        </div>
    );
}

export function AccordionComposableDemo() {
    return (
        <div className="w-full max-w-xl">
            <Accordion type="single" collapsible variant="default">
                <AccordionItem value="shorthand" title="Shorthand Item (title prop)" defaultOpen>
                    Passing <code className="font-mono">title</code> automatically generates an accessible heading trigger and expandable region.
                </AccordionItem>
                <AccordionItem value="granular">
                    <AccordionHeading headingLevel="h4" subtitle="Composable heading trigger + custom content region" badge="Composable" badgeVariant="info">
                        Granular AccordionHeading + AccordionContent
                    </AccordionHeading>
                    <AccordionContent forceMount className="space-y-1">
                        <p>Omit <code className="font-mono">title</code> on <code className="font-mono">&lt;AccordionItem&gt;</code> and compose <code className="font-mono">&lt;AccordionHeading&gt;</code> + <code className="font-mono">&lt;AccordionContent&gt;</code> directly.</p>
                        <p className="text-xs text-muted-foreground">Uses <code className="font-mono">forceMount</code> so browser Cmd+F / Ctrl+F search still matches collapsed text via <code className="font-mono">hidden=&quot;until-found&quot;</code>.</p>
                    </AccordionContent>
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

export function AccordionIconsBadgesDemo() {
    return (
        <div className="w-full max-w-xl">
            <Accordion type="single" collapsible variant="separated">
                <AccordionItem
                    title="Production API Keys"
                    subtitle="Bearer token rotation and IP allowlists"
                    icon={<KeyIcon />}
                    badge="Active"
                    badgeVariant="success"
                    defaultOpen
                >
                    Rotate server-side secret tokens without interrupting active worker pools.
                </AccordionItem>
                <AccordionItem
                    title="Security Audit Hooks"
                    subtitle="Webhook delivery for auth events"
                    icon={<ShieldIcon />}
                    badge={2}
                    badgeVariant="warning"
                >
                    Configure signed HMAC headers and retry backoff intervals for security streams.
                </AccordionItem>
            </Accordion>
        </div>
    );
}

export function AccordionOptionsDemo() {
    return (
        <div className="w-full max-w-xl space-y-4">
            <Accordion type="multiple" variant="card" chevronPosition="left">
                <AccordionItem title="Left Chevron · Multiple Open Enabled" defaultOpen>
                    Allows expanding multiple sections simultaneously without closing siblings.
                </AccordionItem>
                <AccordionItem title="Secondary Inspectable Section" defaultOpen>
                    Both panels start open concurrently with left-aligned disclosure chevrons.
                </AccordionItem>
                <AccordionItem title="Locked Maintenance FAQ" disabled>
                    Disabled panels cannot be toggled by users.
                </AccordionItem>
            </Accordion>
            <Accordion type="single" collapsible={false} chevron={false} variant="filled">
                <AccordionItem value="locked-open" title="Non-collapsible + Hidden Chevron (Always One Panel Open)" defaultOpen>
                    With <code className="font-mono">collapsible=&#123;false&#125;</code> and <code className="font-mono">chevron=&#123;false&#125;</code>, one item remains visible at all times.
                </AccordionItem>
                <AccordionItem value="second-panel" title="Switch Active Locked Panel">
                    Clicking this header switches focus here, leaving at least one panel open.
                </AccordionItem>
            </Accordion>
        </div>
    );
}

/* -------------------------------------------------------------------------- */
/* Stepper Demos                                                              */
/* -------------------------------------------------------------------------- */

const STEPS: StepperStepItem[] = [
    { title: 'Workspace', description: 'Configure npm package & Vite' },
    { title: 'Schema', description: 'Define Inertia props & validation' },
    { title: 'Deploy', description: 'Verify SSR & ship bundle' },
];

export function StepperOverviewDemo() {
    const [step, setStep] = React.useState(0);

    return (
        <div className="w-full max-w-xl space-y-4">
            <Stepper steps={STEPS} step={step} onStepChange={setStep} clickable />
            <div className="flex items-center justify-between pt-1">
                <Button variant="secondary" disabled={step <= 0} onClick={() => setStep((s) => Math.max(0, s - 1))}>
                    Previous
                </Button>
                <span className="text-xs font-mono text-muted-foreground">Step {step + 1} of {STEPS.length}</span>
                <Button variant="primary" disabled={step >= STEPS.length - 1} onClick={() => setStep((s) => Math.min(STEPS.length - 1, s + 1))}>
                    Continue
                </Button>
            </div>
        </div>
    );
}

export function StepperCompoundDemo() {
    const [finishedCount, setFinishedCount] = React.useState(0);
    const [orgName, setOrgName] = React.useState('Teknovate Cloud');

    return (
        <div className="w-full max-w-xl space-y-3">
            <Stepper
                defaultStep="account"
                onFinish={() => setFinishedCount((c) => c + 1)}
            >
                <StepperHeader>
                    <StepperStep value="account" title="Organization" description="Company details" />
                    <StepperStep value="region" title="Cluster Region" description="Edge placement" />
                    <StepperStep value="launch" title="Review" description="Launch wizard" />
                </StepperHeader>
                <StepperPanels className="pt-3">
                    <StepperPanel value="account" className="space-y-2">
                        <Input label="Organization Name" value={orgName} onChange={(e) => setOrgName(e.target.value)} />
                    </StepperPanel>
                    <StepperPanel value="region" className="text-xs text-muted-foreground">
                        Selected primary cluster: <strong className="text-foreground">ap-southeast-1 (Singapore)</strong> for <strong className="text-foreground">{orgName}</strong>.
                    </StepperPanel>
                    <StepperPanel value="launch" className="text-xs text-muted-foreground">
                        Ready to provision workspace. Click <strong className="text-foreground">Finish Setup</strong> below to invoke <code className="font-mono">onFinish</code>.
                    </StepperPanel>
                </StepperPanels>
                <StepperActions>
                    <StepperPrevious />
                    <div className="flex items-center gap-2">
                        <StepperNext>Continue</StepperNext>
                        <StepperFinish>Finish Setup</StepperFinish>
                    </div>
                </StepperActions>
            </Stepper>
            {finishedCount > 0 ? (
                <p className="text-xs font-medium text-emerald-600 dark:text-emerald-400">
                    Wizard completed via onFinish() ({finishedCount}x).
                </p>
            ) : null}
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
                <Button variant="secondary" disabled={step <= 0} onClick={() => setStep((s) => Math.max(0, s - 1))}>
                    Previous
                </Button>
                <Button variant="primary" disabled={step >= LINEAR_STEPS.length - 1} onClick={() => setStep((s) => Math.min(LINEAR_STEPS.length - 1, s + 1))}>
                    Next Step
                </Button>
            </div>
        </div>
    );
}

export function StepperIconsErrorsDemo() {
    const [active, setActive] = React.useState('billing');

    return (
        <div className="w-full max-w-xl space-y-3">
            <Stepper value={active} onValueChange={setActive} clickable>
                <StepperHeader>
                    <StepperStep
                        value="identity"
                        title="Identity Verified"
                        icon={<UserIcon />}
                        completedIcon={<ShieldIcon />}
                    />
                    <StepperStep
                        value="billing"
                        title="Payment Failed"
                        description="Card authorization error"
                        error
                        icon={<KeyIcon />}
                    />
                    <StepperStep
                        value="archive"
                        title="Locked Archive"
                        description="Disabled step"
                        disabled
                    />
                </StepperHeader>
                <StepperPanels className="pt-2">
                    <StepperPanel value="identity" className="text-xs text-muted-foreground">
                        Custom <code className="font-mono">completedIcon</code> renders when this step index precedes the active step.
                    </StepperPanel>
                    <StepperPanel value="billing" className="text-xs text-destructive">
                        Step flagged with <code className="font-mono">error</code> styling. Switch back to step 1 or inspect locked state on step 3.
                    </StepperPanel>
                    <StepperPanel value="archive" className="text-xs text-muted-foreground">Locked</StepperPanel>
                </StepperPanels>
            </Stepper>
        </div>
    );
}

/* -------------------------------------------------------------------------- */
/* Image & Lightbox Demos                                                     */
/* -------------------------------------------------------------------------- */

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

export function ImageBasicUsageDemo() {
    return (
        <div className="w-full max-w-md">
            <VibeImage
                src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=900&auto=format&fit=crop&q=80"
                alt="Scenic mountain lake reflection"
                aspectRatio="video"
                caption="Responsive lazy image frame with shimmer loading placeholder."
            />
        </div>
    );
}

export function ImageFallbacksDemo() {
    return (
        <div className="grid grid-cols-2 sm:grid-cols-4 gap-4 w-full max-w-2xl">
            <VibeImage
                src="/broken-avatar-1.png"
                alt="Auto derived initials"
                name="Fahril Hafizh"
                fallback="initials"
                aspectRatio="square"
                caption="fallback=&quot;initials&quot; + name"
            />
            <VibeImage
                src="/broken-avatar-2.png"
                alt="Custom initials styling"
                initials="VU"
                fallback="initials"
                initialsClassName="bg-primary/15 text-primary text-2xl"
                aspectRatio="square"
                caption="Custom initials + class"
            />
            <VibeImage
                src="/broken-thumb.png"
                alt="Placeholder SVG fallback"
                fallback="placeholder"
                aspectRatio="square"
                caption="fallback=&quot;placeholder&quot;"
            />
            <VibeImage
                src="/broken-custom-url.png"
                alt="Replacement artwork"
                fallback="https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=400&q=80"
                aspectRatio="square"
                caption="Custom fallback URL"
            />
        </div>
    );
}

export function ImageGalleryLightboxDemo() {
    const [standaloneOpen, setStandaloneOpen] = React.useState(false);

    return (
        <div className="w-full max-w-2xl space-y-4">
            <ImageGallery group="react-docs-gallery" className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <VibeImage
                    src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=400&q=80"
                    previewSrc="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=1200&q=90"
                    alt="Gradient backdrop (HD previewSrc)"
                    aspectRatio="video"
                    zoom
                    caption="Slide 1 · HD previewSrc"
                />
                <VibeImage
                    src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=400&q=80"
                    previewSrc="https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=1200&q=90"
                    alt="Workspace terminal code"
                    aspectRatio="video"
                    preview
                    caption="Slide 2 · preview alias"
                />
                <VibeImage
                    src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=400&q=80"
                    alt="Circuit hardware board"
                    aspectRatio="video"
                    zoom
                    zoomIcon={false}
                    caption="Slide 3 · zoomIcon={false}"
                />
            </ImageGallery>

            <div className="flex items-center gap-3">
                <Button variant="secondary" onClick={() => setStandaloneOpen(true)}>
                    Open Standalone ImageLightbox
                </Button>
                <span className="text-xs text-muted-foreground">ArrowLeft / ArrowRight navigates slides; zoom up to 300% + Esc to close.</span>
            </div>

            <ImageLightbox
                open={standaloneOpen}
                onOpenChange={setStandaloneOpen}
                src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=1200&q=90"
                alt="Standalone Lightbox View"
                caption="Controlled standalone <ImageLightbox> triggered from an external button"
            />
        </div>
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
                caption="Square (1:1 Zoom)"
            />
            <VibeImage
                src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=500&q=80"
                alt="Code display 16:9"
                aspectRatio="video"
                zoom
                caption="16:9 Video Aspect"
            />
            <VibeImage
                src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=500&q=80"
                alt="Portrait 3:4 hardware closeup"
                aspectRatio="portrait"
                zoom
                caption={
                    <span className="flex items-center justify-between text-xs">
                        <span>Portrait 3:4</span>
                        <Badge variant="outline" size="xs">Rich Caption</Badge>
                    </span>
                }
            />
        </div>
    );
}

export function ImageStylingDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full max-w-xl">
            <VibeImage
                src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=600&q=80"
                alt="Hero banner with priority preload"
                aspectRatio="video"
                priority
                wrapperClassName="ring-2 ring-primary/30 rounded-2xl"
                imgClassName="grayscale hover:grayscale-0 hover:scale-105 transition-all duration-300"
                caption="priority + wrapperClassName + hover filter imgClassName"
            />
            <VibeImage
                src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=600&q=80"
                alt="Direct render without skeleton shimmer"
                aspectRatio="video"
                lazy={false}
                skeleton={false}
                imgClassName="object-contain bg-zinc-950 p-2"
                caption="lazy={false} + skeleton={false} + object-contain"
            />
        </div>
    );
}

export function StepperPersistenceDemo() {
    const [step, setStep] = React.useState('account');
    const items: StepperStepItem[] = [
        { value: 'account', title: 'Account', description: 'Credentials & email', content: <p className="text-xs text-muted-foreground">Active step syncs to sessionStorage and query string (`?step=...`).</p> },
        { value: 'workspace', title: 'Workspace', description: 'Team details', content: <p className="text-xs text-muted-foreground">Reload the page to resume at this exact step.</p> },
        { value: 'confirm', title: 'Confirm', description: 'Ready to launch', content: <p className="text-xs text-muted-foreground">All wizard state stays synchronized.</p> },
    ];

    return (
        <div className="w-full max-w-xl space-y-3">
            <Stepper id="docs-stepper-persist" persist syncUrl="docsStep" defaultStep="account" onValueChange={setStep} steps={items}>
                <StepperActions className="mt-4">
                    <StepperPrevious />
                    <StepperNext />
                    <StepperFinish />
                </StepperActions>
            </Stepper>
            <p className="text-xs text-muted-foreground font-mono">Current step: {step}</p>
        </div>
    );
}

export function ImagePriorityDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full max-w-xl">
            <VibeImage
                src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=800&auto=format&fit=crop&q=80"
                alt="High priority hero image"
                aspect="16/9"
                priority
                fetchPriority="high"
                lazy={false}
                caption="priority + fetchPriority=&quot;high&quot; + lazy={false}"
            />
            <VibeImage
                src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=800&auto=format&fit=crop&q=80"
                alt="Below-the-fold lazy image"
                aspect="16/9"
                lazy
                skeleton
                caption="Default lazy={true} + skeleton={true}"
            />
        </div>
    );
}
