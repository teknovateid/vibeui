import * as React from 'react';
import {
    Badge,
    Button,
    ButtonGroup,
    ContextMenu,
    ContextMenuContent,
    ContextMenuItem,
    ContextMenuItemDelete,
    ContextMenuLabel,
    ContextMenuSeparator,
    ContextMenuSub,
    ContextMenuSubItems,
    ContextMenuSubTrigger,
    ContextMenuTrigger,
    Dropdown,
    DropdownItem,
    DropdownLabel,
    DropdownMenu,
    DropdownSeparator,
    DropdownSub,
    DropdownSubItems,
    DropdownSubTrigger,
    DropdownTrigger,
    FormActions,
    Input,
    Modal,
    Sheet,
    SheetContent,
    SheetFooter,
    SheetHandle,
    SheetHeader,
    VibeForm,
    openContextMenu,
    useContextMenuData,
    useVibeToast,
    type ModalAnimation,
    type ModalPosition,
    type ModalSize,
    type ModalVariant,
    type SheetAnimation,
    type SheetBehavior,
    type SheetLayout,
    type SheetPosition,
    type SheetSize,
    type SheetVariant,
    type ToastInput,
    type ToastPosition,
} from '../index';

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
                    Dismissible: {dismissible ? 'true (light-dismiss + Esc)' : 'false (pop feedback)'}
                </Button>
            </div>
            <Modal
                open={open}
                onOpenChange={setOpen}
                position={position}
                dismissible={dismissible}
                title={`Modal (${position})`}
                description={dismissible ? 'Click backdrop or press Escape to close.' : 'Backdrop click pops the dialog instead of closing.'}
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
                footer={<Button variant="secondary" onClick={() => setVariant(null)}>Close</Button>}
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
                footer={<Button variant="secondary" onClick={() => setSize(null)}>Done</Button>}
            >
                <p className="text-sm text-muted-foreground">
                    Supports xs, sm, md, lg, xl, 2xl, 3xl, 4xl, 5xl, 6xl, 7xl, and full.
                </p>
            </Modal>
        </div>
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
                Non-Dismissible (Pop)
            </Button>

            <Modal
                open={pos !== null}
                onOpenChange={(open) => { if (!open) setPos(null); }}
                position={pos ?? 'center'}
                title={`Modal position="${pos}"`}
                description="Rendered in native HTML <dialog> Top Layer."
                footer={<Button variant="secondary" onClick={() => setPos(null)}>Close</Button>}
            >
                <p className="text-sm text-muted-foreground">Aligned cleanly inside viewport with Escape &amp; backdrop dismissal.</p>
            </Modal>

            <Modal
                open={staticOpen}
                onOpenChange={setStaticOpen}
                dismissible={false}
                showClose={false}
                title="Confirm Security Action"
                description="Clicking backdrop or pressing Escape triggers pop feedback instead of closing."
                footer={<Button variant="primary" onClick={() => setStaticOpen(false)}>Acknowledge</Button>}
            >
                <p className="text-sm text-muted-foreground">Critical confirmations stay anchored until an explicit button is clicked.</p>
            </Modal>
        </div>
    );
}

export function ModalAnimationsDemo() {
    const [anim, setAnim] = React.useState<ModalAnimation | null>(null);
    const presets: Exclude<ModalAnimation, false>[] = ['fade-up', 'pop', 'bounce', 'pulse', 'wobble', 'shake'];

    return (
        <div className="flex flex-wrap items-center justify-center gap-2">
            {presets.map((preset) => (
                <Button key={preset} variant="secondary" size="sm" onClick={() => setAnim(preset)}>
                    {preset}
                </Button>
            ))}
            <Modal
                open={anim !== null}
                onOpenChange={(next) => { if (!next) setAnim(null); }}
                animation={anim ?? 'fade-up'}
                size="sm"
                title={`animation="${anim}"`}
                description="CSS keyframe entry animation paired with @starting-style."
                footer={<Button variant="secondary" onClick={() => setAnim(null)}>Close</Button>}
            >
                <p className="text-sm text-muted-foreground">Pass animation=&#123;false&#125; to disable dialog motion completely.</p>
            </Modal>
        </div>
    );
}

export function ModalPersistFormDemo() {
    const toast = useVibeToast();
    const [open, setOpen] = React.useState(false);

    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Button variant="primary" onClick={() => setOpen(true)}>Open Persistent Form Modal</Button>
            <Button
                variant="secondary"
                onClick={() => {
                    if (typeof window !== 'undefined') window.localStorage.removeItem('vibe-modal:docs-persist-modal');
                    setOpen(false);
                    toast.info('Cleared persisted modal state.');
                }}
            >
                Clear Persisted Flag
            </Button>

            <Modal
                id="docs-persist-modal"
                persist
                open={open}
                onOpenChange={setOpen}
                size="md"
                title="Edit API Token"
                description="Open state hydrates from localStorage and autofocus highlights the first field."
            >
                <VibeForm
                    className="space-y-4"
                    onSubmit={(e) => {
                        e.preventDefault();
                        toast.success('API token rotated.');
                        setOpen(false);
                    }}
                >
                    <Input name="label" label="Token Label" autoFocus defaultValue="prod-edge-cluster" required />
                    <FormActions>
                        <Button type="button" variant="secondary" onClick={() => setOpen(false)}>Cancel</Button>
                        <Button type="submit" variant="primary">Save Key</Button>
                    </FormActions>
                </VibeForm>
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
                footer={<Button variant="secondary" onClick={() => setVariant(null)}>Close</Button>}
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
                footer={<Button variant="secondary" onClick={() => setSize(null)}>Close</Button>}
            >
                <p className="text-sm text-muted-foreground">Supports preset keywords and custom pixel numbers.</p>
            </Sheet>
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
                description={edge === 'bottom' ? 'Swipe downwards on the top drag pill to dismiss on mobile.' : 'Top-Layer dialog panel anchored cleanly to viewport edge.'}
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

export function SheetResizableDemo() {
    const [open, setOpen] = React.useState(false);
    const [customOpen, setCustomOpen] = React.useState(false);

    return (
        <div className="flex flex-wrap items-center justify-center gap-2 text-center">
            <Button variant="secondary" onClick={() => setOpen(true)}>
                Open Resizable Inspector (Drag Left Edge)
            </Button>
            <Button variant="secondary" onClick={() => setCustomOpen(true)}>
                Custom Handle (SVG Indicator)
            </Button>
            <Sheet
                open={open}
                onOpenChange={setOpen}
                position="right"
                resizable
                minSize={280}
                maxSize={640}
                title="Drag-Resizable Sheet"
                description="Drag the left vertical hairline handle between 280px and 640px (or use keyboard ArrowLeft/Right)."
                footer={<Button variant="secondary" onClick={() => setOpen(false)}>Done</Button>}
            >
                <p className="text-sm text-muted-foreground">
                    Powered by <code className="font-mono">SheetResizeHandle</code> and <code className="font-mono">useResizableSize</code>.
                </p>
            </Sheet>
            <Sheet
                open={customOpen}
                onOpenChange={setCustomOpen}
                position="bottom"
                resizable
                size={280}
                minSize={180}
                maxSize={460}
                showClose={false}
                className="rounded-t-3xl"
            >
                <SheetHandle className="mt-1.5">
                    <svg className="h-3 w-12 text-muted-foreground/60" viewBox="0 0 48 12" fill="none" aria-hidden="true">
                        <rect x="4" y="4" width="40" height="4" rx="2" fill="currentColor" />
                    </svg>
                </SheetHandle>
                <div className="px-4 py-2 border-b border-border flex items-center justify-between">
                    <h3 className="text-sm font-semibold text-foreground">Custom Draggable Bottom Sheet</h3>
                    <Button variant="secondary" size="sm" onClick={() => setCustomOpen(false)}>Done</Button>
                </div>
                <div className="p-4 text-sm text-muted-foreground">
                    Drag the SVG indicator handle above to resize height between 180px and 460px.
                </div>
            </Sheet>
        </div>
    );
}

export function SheetMobileBottomDemo() {
    const [open, setOpen] = React.useState(true);

    return (
        <div className="w-full space-y-4">
            <div className="flex justify-center">
                <Button variant="secondary" onClick={() => setOpen((prev) => !prev)}>
                    Toggle Mobile Sheet
                </Button>
            </div>

            <div className="max-w-xs mx-auto h-112 rounded-[2.5rem] border-4 border-muted-foreground/25 shadow-2xl bg-muted/20 relative overflow-hidden flex flex-col isolate">
                <div className="h-10 shrink-0 px-6 flex items-center justify-between z-30 select-none pointer-events-none">
                    <span className="text-[11px] font-semibold text-foreground">9:41</span>
                    <div className="w-20 h-4 bg-foreground/90 rounded-full" />
                    <div className="w-4 h-2.5 rounded-xs border border-foreground p-0.5">
                        <div className="w-full h-full bg-foreground" />
                    </div>
                </div>

                <div className="flex-1 p-4 space-y-3 overflow-y-auto">
                    <div className="h-28 rounded-2xl bg-primary/10 border border-border p-4 flex flex-col justify-end">
                        <span className="text-xs font-bold text-foreground">Mobile Workspace</span>
                    </div>
                </div>

                <Sheet
                    id="demo-react-mobile-sheet"
                    open={open}
                    onOpenChange={setOpen}
                    position="bottom"
                    layout="absolute"
                    behavior="collapsible"
                    resizable
                    size={260}
                    minSize={140}
                    maxSize={380}
                    showClose={false}
                    className="rounded-t-3xl border-t border-x border-border shadow-2xl bg-card"
                >
                    <SheetHandle className="mt-1.5" />

                    <SheetHeader className="px-5 py-2 flex items-center justify-between border-b-0">
                        <div className="space-y-0.5">
                            <p className="font-bold text-xs text-foreground">Action Menu</p>
                            <p className="text-[10px] text-muted-foreground">Drag the handle above to resize height.</p>
                        </div>
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon-sm"
                            aria-label="Close"
                            className="text-muted-foreground hover:text-foreground rounded-lg"
                            onClick={() => setOpen(false)}
                        >
                            <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M19 5L5 19M19 19L5 5" />
                            </svg>
                        </Button>
                    </SheetHeader>

                    <SheetContent className="px-4 py-1 space-y-1">
                        <Button type="button" variant="ghost" className="w-full justify-start gap-2.5 text-xs">
                            Share Document Link
                        </Button>
                        <Button type="button" variant="ghost" className="w-full justify-start gap-2.5 text-xs">
                            Download Attachments
                        </Button>
                        <Button type="button" variant="ghost" className="w-full justify-start gap-2.5 text-xs">
                            Save to Bookmarks
                        </Button>
                        <Button type="button" variant="ghost" className="w-full justify-start gap-2.5 text-xs text-destructive hover:bg-destructive/10">
                            Delete Item
                        </Button>
                    </SheetContent>

                    <SheetFooter className="px-5 py-3 flex justify-center">
                        <Button type="button" variant="secondary" className="w-full rounded-full" onClick={() => setOpen(false)}>
                            Close Menu
                        </Button>
                    </SheetFooter>
                </Sheet>
            </div>
        </div>
    );
}

export function SheetBehaviorsLayoutsDemo() {
    const [open, setOpen] = React.useState(false);
    const [behavior, setBehavior] = React.useState<SheetBehavior>('minify');
    const [layout, setLayout] = React.useState<SheetLayout>('fixed');
    const [minified, setMinified] = React.useState(false);

    return (
        <div className="flex flex-wrap items-center justify-center gap-2">
            <Button variant="secondary" onClick={() => { setBehavior('minify'); setLayout('fixed'); setOpen(true); }}>
                Minify Rail Behavior
            </Button>
            <Button variant="secondary" onClick={() => { setBehavior('static'); setLayout('sticky'); setOpen(true); }}>
                Static + Sticky Drawer
            </Button>
            <Sheet
                open={open}
                onOpenChange={setOpen}
                position="left"
                variant="sidebar"
                behavior={behavior}
                layout={layout}
                minified={minified}
                onMinifiedChange={setMinified}
                title={minified ? 'Nav' : 'Navigation Shell'}
                footer={
                    <Button size="xs" variant="secondary" onClick={() => setMinified((m) => !m)}>
                        {minified ? 'Expand' : 'Minify'}
                    </Button>
                }
            >
                <p className="text-xs text-muted-foreground">
                    {minified ? 'Mini' : 'Full navigation drawer body collapses cleanly to minifiedSize (68px).'}
                </p>
            </Sheet>
        </div>
    );
}

export function SheetPersistAnimationsDemo() {
    const [open, setOpen] = React.useState(false);
    const [anim, setAnim] = React.useState<SheetAnimation>('slide');
    const [backdrop, setBackdrop] = React.useState(true);

    return (
        <div className="flex flex-wrap items-center justify-center gap-2">
            {(['slide', 'fade-up', 'pop', 'bounce'] as const).map((a) => (
                <Button key={a} size="xs" variant="secondary" onClick={() => { setAnim(a); setOpen(true); }}>
                    anim: {a}
                </Button>
            ))}
            <Button size="xs" variant="secondary" onClick={() => setBackdrop((b) => !b)}>
                backdrop: {String(backdrop)}
            </Button>
            <Sheet
                id="docs-persist-sheet"
                persist
                open={open}
                onOpenChange={setOpen}
                animation={anim}
                backdrop={backdrop}
                title={`Persist & ${String(anim)}`}
                description="Remembers open state in localStorage across reloads."
                footer={<Button variant="secondary" onClick={() => setOpen(false)}>Close</Button>}
            >
                <p className="text-sm text-muted-foreground">backdrop=&#123;false&#125; lets background canvas stay crystal clear without dimming.</p>
            </Sheet>
        </div>
    );
}

export function ToastOverviewDemo() {
    const toast = useVibeToast();

    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            <Button variant="primary" onClick={() => toast.success('Invoice sent to customer.', 'Email Queued')}>
                Trigger Toast
            </Button>
            <Button variant="secondary" onClick={() => toast.info('Background sync completed.', 'Info')}>
                Info Notification
            </Button>
            <Button variant="secondary" onClick={() => toast.warning('Quota usage reached 85%.', 'Warning')}>
                Warning
            </Button>
        </div>
    );
}

export function ToastBasicTypesDemo() {
    const toast = useVibeToast();

    return (
        <div className="flex flex-wrap items-center justify-center gap-2">
            <Button variant="success" onClick={() => toast.success('Workspace configuration updated.', 'Success')}>Success</Button>
            <Button variant="destructive" onClick={() => toast.error('Upstream returned status 502.', 'Error')}>Error</Button>
            <Button variant="warning" onClick={() => toast.warning('API rate limit near threshold.', 'Warning')}>Warning</Button>
            <Button variant="info" onClick={() => toast.info('Scheduled digest queued.', 'Info')}>Info</Button>
        </div>
    );
}

export function ToastPositionsStackDemo() {
    const toast = useVibeToast();
    const [position, setPosition] = React.useState<ToastPosition>('bottom-right');

    return (
        <div className="space-y-3 text-center">
            <div className="flex flex-wrap items-center justify-center gap-1.5">
                {(['top-left', 'top-center', 'top-right', 'bottom-left', 'bottom-center', 'bottom-right'] as const).map((pos) => (
                    <Button
                        key={pos}
                        size="xs"
                        variant={position === pos ? 'primary' : 'secondary'}
                        onClick={() => {
                            setPosition(pos);
                            toast.toast({
                                type: 'info',
                                title: `Position: ${pos}`,
                                message: 'Anchored cleanly to this viewport corner.',
                                position: pos,
                            });
                        }}
                    >
                        {pos}
                    </Button>
                ))}
            </div>
        </div>
    );
}

export function ToastLoadingPromiseDemo() {
    const toast = useVibeToast();

    const triggerProgressUpdate = () => {
        const id = toast.loading('Uploading archive.tar.gz...', { progress: 15, progressLabel: '15%' });
        window.setTimeout(() => toast.update(id, { progress: 65, progressLabel: '65%' }), 450);
        window.setTimeout(
            () =>
                toast.update(id, {
                    type: 'success',
                    title: 'Upload Complete',
                    message: 'Release artifact verified (100%).',
                    progress: 100,
                    timeout: 3000,
                }),
            950,
        );
    };

    const triggerPromiseToast = () => {
        void toast.promise(
            new Promise<string>((resolve) => window.setTimeout(() => resolve('v2.4.1'), 900)),
            {
                loading: 'Publishing npm package...',
                success: (ver) => `Published vibeui@${ver} cleanly!`,
                error: 'Publish failed',
            },
        );
    };

    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            <Button variant="secondary" onClick={triggerProgressUpdate}>
                Step Loading + Progress Bar
            </Button>
            <Button variant="primary" onClick={triggerPromiseToast}>
                Async toast.promise()
            </Button>
        </div>
    );
}

export function ToastAnimationsSoundDemo() {
    const toast = useVibeToast();
    const anims: Array<NonNullable<ToastInput['animation']>> = ['fade-up', 'pop', 'bounce', 'pulse', 'shake', 'wobble'];

    return (
        <div className="flex flex-wrap items-center justify-center gap-2">
            {anims.map((anim) => (
                <Button
                    key={String(anim)}
                    size="xs"
                    variant="secondary"
                    onClick={() =>
                        toast.toast({
                            type: 'info',
                            title: `animation="${String(anim)}"`,
                            message: 'Custom entry keyframe per notification.',
                            animation: anim,
                        })
                    }
                >
                    {String(anim)}
                </Button>
            ))}
            <Button
                size="xs"
                variant="secondary"
                onClick={() =>
                    toast.toast({
                        type: 'success',
                        title: 'Muted Notice',
                        message: 'sound: false disables chime playback.',
                        sound: false,
                    })
                }
            >
                Muted (sound: false)
            </Button>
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

export function ToastActionsDemo() {
    const toast = useVibeToast();

    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            <Button
                variant="secondary"
                onClick={() =>
                    toast.success('Archived Q4-Roadmap.md cleanly.', {
                        title: 'Document Archived',
                        keepTitle: true,
                        action: {
                            label: 'Undo',
                            onClick: () => toast.info('Q4-Roadmap.md restored.'),
                        },
                    })
                }
            >
                Archive + Undo
            </Button>
            <Button
                variant="secondary"
                onClick={() =>
                    toast.error('Failed to sync metrics snapshot.', {
                        title: 'Sync Failed',
                        action: {
                            label: 'Retry',
                            variant: 'primary',
                            onClick: () =>
                                void toast.promise(
                                    new Promise<void>((resolve) => window.setTimeout(resolve, 1000)),
                                    {
                                        loading: 'Retrying upload...',
                                        success: 'Metrics synced.',
                                        error: 'Retry failed',
                                    },
                                ),
                        },
                        cancel: 'Dismiss',
                    })
                }
            >
                Retry + Cancel
            </Button>
            <Button
                variant="secondary"
                onClick={() =>
                    toast.info('Invited to Core Design workspace.', {
                        title: 'Team Invitation',
                        actions: [
                            { label: 'View Docs', href: '#toast-api-hooks' },
                            {
                                label: 'Accept',
                                variant: 'primary',
                                onClick: () => toast.success('Invitation accepted.'),
                            },
                        ],
                    })
                }
            >
                Multi Actions
            </Button>
        </div>
    );
}

export function DropdownOverviewDemo() {
    const [lastAction, setLastAction] = React.useState('None selected');

    return (
        <div className="flex flex-wrap items-center justify-center gap-4">
            <Dropdown>
                <DropdownTrigger asChild>
                    <Button variant="secondary">Actions ▾</Button>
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

export function DropdownBasicUsageDemo() {
    return (
        <Dropdown>
            <DropdownTrigger asChild>
                <Button variant="secondary">Open Menu ▾</Button>
            </DropdownTrigger>
            <DropdownMenu>
                <DropdownItem>View Details</DropdownItem>
                <DropdownItem>Duplicate Item</DropdownItem>
                <DropdownSeparator />
                <DropdownItem variant="destructive">Delete Item</DropdownItem>
            </DropdownMenu>
        </Dropdown>
    );
}

export function DropdownKeyboardDemo() {
    return (
        <Dropdown>
            <DropdownTrigger asChild>
                <Button variant="secondary">Try ArrowDown / ↑ / ↓ / Esc</Button>
            </DropdownTrigger>
            <DropdownMenu width="56">
                <DropdownLabel>Keyboard Navigable</DropdownLabel>
                <DropdownItem shortcut="↑ / ↓">Move focus across items</DropdownItem>
                <DropdownItem shortcut="Home">Jump to first item</DropdownItem>
                <DropdownItem shortcut="End">Jump to last item</DropdownItem>
                <DropdownSeparator />
                <DropdownItem shortcut="Esc" variant="destructive">Close and restore focus</DropdownItem>
            </DropdownMenu>
        </Dropdown>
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

const EditSvg = (
    <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} aria-hidden="true">
        <path d="M12 20h9" />
        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" />
    </svg>
);

const CopySvg = (
    <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} aria-hidden="true">
        <rect width="14" height="14" x="8" y="8" rx="2" />
        <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
    </svg>
);

export function DropdownIconsAlignDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            {(['start', 'center', 'end', 'top-start'] as const).map((align) => (
                <Dropdown key={align}>
                    <DropdownTrigger asChild>
                        <Button size="sm" variant="secondary">align=&quot;{align}&quot; ▾</Button>
                    </DropdownTrigger>
                    <DropdownMenu align={align} width="64">
                        <DropdownLabel>Shortcuts &amp; Icons</DropdownLabel>
                        <DropdownItem icon={EditSvg} shortcut="⌘E">Rename Project</DropdownItem>
                        <DropdownItem icon={CopySvg} shortcut="⌘C">Duplicate Template</DropdownItem>
                        <DropdownItem href="#api-reference">Jump to API Reference</DropdownItem>
                    </DropdownMenu>
                </Dropdown>
            ))}
        </div>
    );
}

export function DropdownSubmenusDemo() {
    const toast = useVibeToast();

    return (
        <div className="flex flex-wrap items-center justify-center gap-4">
            <Dropdown>
                <DropdownTrigger asChild>
                    <Button variant="secondary">Nested Flyout Submenu ▾</Button>
                </DropdownTrigger>
                <DropdownMenu width="56">
                    <DropdownLabel>Actions</DropdownLabel>
                    <DropdownItem icon={EditSvg} onClick={() => toast.info('Opened editor')}>Edit Record</DropdownItem>
                    <DropdownSub>
                        <DropdownSubTrigger>Export Format</DropdownSubTrigger>
                        <DropdownSubItems>
                            <DropdownItem onClick={() => toast.success('Exported CSV')}>Export CSV</DropdownItem>
                            <DropdownItem onClick={() => toast.success('Exported JSON')}>Export JSON</DropdownItem>
                            <DropdownItem onClick={() => toast.success('Exported PDF')}>Export PDF</DropdownItem>
                        </DropdownSubItems>
                    </DropdownSub>
                    <DropdownSub label="Inline Tree Group" position="tree">
                        <DropdownItem onClick={() => toast.info('Synced Slack')}>Slack Channel</DropdownItem>
                        <DropdownItem onClick={() => toast.info('Synced Linear')}>Linear Issue</DropdownItem>
                    </DropdownSub>
                </DropdownMenu>
            </Dropdown>
        </div>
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
                <DropdownTrigger asChild>
                    <Button size="sm" variant="secondary" className="rounded-full">
                        asChild Pill Trigger ▾
                    </Button>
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

export function ContextOverviewDemo() {
    const [event, setEvent] = React.useState('Right-click inside the card below');

    return (
        <div className="w-full max-w-md space-y-2 text-center">
            <ContextMenu>
                <ContextMenuTrigger className="rounded-xl border border-container-border bg-container p-8 text-sm text-container-foreground shadow-xs select-none transition-colors cursor-context-menu hover:bg-muted/40">
                    Right-click anywhere inside this target card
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

export function ContextSubmenuDemo() {
    const toast = useVibeToast();

    return (
        <ContextMenu>
            <ContextMenuTrigger className="w-full max-w-md rounded-xl border border-dashed border-border bg-muted/30 p-6 text-center text-sm text-muted-foreground cursor-context-menu hover:bg-muted/50">
                Right-click for nested &lt;ContextMenuSub&gt; flyouts
            </ContextMenuTrigger>
            <ContextMenuContent width="56">
                <ContextMenuLabel>Share &amp; Export</ContextMenuLabel>
                <ContextMenuSub>
                    <ContextMenuSubTrigger>Export Format</ContextMenuSubTrigger>
                    <ContextMenuSubItems>
                        <ContextMenuItem onClick={() => toast.success('Exported PNG')}>Export as PNG</ContextMenuItem>
                        <ContextMenuItem onClick={() => toast.success('Exported SVG')}>Export as SVG</ContextMenuItem>
                        <ContextMenuItem onClick={() => toast.success('Exported PDF')}>Export as PDF</ContextMenuItem>
                    </ContextMenuSubItems>
                </ContextMenuSub>
                <ContextMenuSeparator />
                <ContextMenuItemDelete confirmTitle="Archive asset?" onConfirm={() => { toast.success('Asset archived'); }}>
                    Archive Asset
                </ContextMenuItemDelete>
            </ContextMenuContent>
        </ContextMenu>
    );
}

function SharedMenuBody() {
    const toast = useVibeToast();
    const record = useContextMenuData<{ id?: string; name?: string; role?: string }>();

    return (
        <ContextMenuContent width="56">
            <ContextMenuLabel>{record.name ?? 'Record Actions'}</ContextMenuLabel>
            <ContextMenuItem onClick={() => toast.info(`Editing ${record.name ?? 'record'}`)}>
                Inspect ({record.role ?? 'member'})
            </ContextMenuItem>
            <ContextMenuSub>
                <ContextMenuSubTrigger>Assign Role</ContextMenuSubTrigger>
                <ContextMenuSubItems>
                    <ContextMenuItem onClick={() => toast.success(`Promoted ${record.name} to Owner`)}>Owner</ContextMenuItem>
                    <ContextMenuItem onClick={() => toast.success(`Set ${record.name} as Maintainer`)}>Maintainer</ContextMenuItem>
                </ContextMenuSubItems>
            </ContextMenuSub>
            <ContextMenuSeparator />
            <ContextMenuItemDelete
                confirmTitle={`Delete ${record.name ?? 'item'}?`}
                confirmMessage="Removes workspace membership immediately."
                onConfirm={() => {
                    toast.success(`Deleted ${record.name ?? 'record'}`);
                }}
            >
                Remove Member
            </ContextMenuItemDelete>
        </ContextMenuContent>
    );
}

export function ContextSharedMenuDemo() {
    const records = [
        { id: 'u1', name: 'Nadia Kusuma', role: 'Owner' },
        { id: 'u2', name: 'Bima Pratama', role: 'Maintainer' },
        { id: 'u3', name: 'Raka Wijaya', role: 'Reviewer' },
    ];

    return (
        <div className="w-full max-w-md space-y-2.5">
            <div className="flex items-center justify-between gap-2 pb-1">
                <span className="text-xs text-muted-foreground">Right-click any row (shared menu + AlertProvider delete)</span>
                <Button
                    size="xs"
                    variant="secondary"
                    onClick={(e) => {
                        const rect = e.currentTarget.getBoundingClientRect();
                        openContextMenu('docs-shared-context', rect.left, rect.bottom + 6, records[0]);
                    }}
                >
                    openContextMenu()
                </Button>
            </div>
            {records.map((rec) => (
                <ContextMenuTrigger
                    key={rec.id}
                    menu="docs-shared-context"
                    data={rec}
                    className="rounded-xl border border-border bg-card px-4 py-2.5 flex items-center justify-between text-sm cursor-context-menu hover:bg-muted/40 transition-colors"
                >
                    <span className="font-medium">{rec.name}</span>
                    <Badge size="xs" variant="secondary">{rec.role}</Badge>
                </ContextMenuTrigger>
            ))}
            <ContextMenu id="docs-shared-context">
                <SharedMenuBody />
            </ContextMenu>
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
