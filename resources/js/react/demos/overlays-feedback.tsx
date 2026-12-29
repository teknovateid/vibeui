import * as React from 'react';
import {
    Avatar,
    Badge,
    Button,
    ButtonGroup,
    CardAlert,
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
    List,
    ListDetail,
    ListEmpty,
    ListHeader,
    ListItem,
    Modal,
    ModalClose,
    ModalContent,
    ModalDescription,
    ModalFooter,
    ModalHeader,
    ModalTitle,
    Popover,
    PopoverClose,
    PopoverContent,
    PopoverFooter,
    Select,
    SelectOption,
    Switch,
    Sheet,
    SheetGroup,
    SheetContent,
    SheetDescription,
    SheetFooter,
    SheetHandle,
    SheetHeader,
    SheetTitle,
    SheetClose,
    Tooltip,
    VibeForm,
    bindContextMenu,
    closeAllDropdowns,
    closeAllModals,
    closeAllPopovers,
    closeAllSheets,
    closeSheetGroup,
    closeTopSheet,
    closeContextMenu,
    closeDropdown,
    closeModal,
    closePopover,
    closeSheet,
    openContextMenu,
    openDropdown,
    openModal,
    openPopover,
    openSheet,
    toggleDropdown,
    toggleModal,
    togglePopover,
    toggleSheet,
    useContextMenuData,
    usePopoverClose,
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
                <Button variant="ghost" onClick={() => setDismissible((d) => !d)}>
                    Dismissible: {dismissible ? 'true (light-dismiss + Esc)' : 'false (pop feedback)'}
                </Button>
            </div>
            <Modal open={open} onOpenChange={setOpen} position={position} dismissible={dismissible}>
                <ModalHeader>
                    <ModalTitle>Modal ({position})</ModalTitle>
                    <ModalDescription>
                        {dismissible ? 'Click backdrop or press Escape to close.' : 'Backdrop click pops the dialog instead of closing.'}
                    </ModalDescription>
                </ModalHeader>
                <ModalContent>
                    <p className="text-sm text-muted-foreground">
                        Renders in the browser Top Layer via native <code className="font-mono">&lt;dialog&gt;</code> with automatic scroll locking.
                    </p>
                </ModalContent>
                <ModalFooter>
                    <Button variant="secondary" onClick={() => setOpen(false)}>Cancel</Button>
                    <Button variant="primary" onClick={() => setOpen(false)}>Confirm</Button>
                </ModalFooter>
            </Modal>
        </div>
    );
}

export function ModalVariantsDemo() {
    const [variant, setVariant] = React.useState<ModalVariant | null>(null);

    return (
        <div className="flex flex-wrap items-center justify-center gap-2">
            {(['default', 'elevated', 'container'] as const).map((v) => (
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
            >
                <ModalHeader>
                    <ModalTitle>Modal variant=&quot;{variant}&quot;</ModalTitle>
                    <ModalDescription>Solid opaque modal surface variants.</ModalDescription>
                </ModalHeader>
                <ModalContent>
                    <p className="text-sm text-muted-foreground">Inspect backdrop border, elevation, and surface contrast.</p>
                </ModalContent>
                <ModalFooter>
                    <Button variant="secondary" onClick={() => setVariant(null)}>Close</Button>
                </ModalFooter>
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
            >
                <ModalHeader>
                    <ModalTitle>Modal size=&quot;{size}&quot;</ModalTitle>
                    <ModalDescription>Responsive max-width scale from xs (20rem) to full viewport.</ModalDescription>
                </ModalHeader>
                <ModalContent>
                    <p className="text-sm text-muted-foreground">
                        Supports xs, sm, md, lg, xl, 2xl, 3xl, 4xl, 5xl, 6xl, 7xl, and full.
                    </p>
                </ModalContent>
                <ModalFooter>
                    <Button variant="secondary" onClick={() => setSize(null)}>Done</Button>
                </ModalFooter>
            </Modal>
        </div>
    );
}

export function ModalPositionsDemo() {
    const [pos, setPos] = React.useState<ModalPosition | null>(null);

    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            {(['top', 'center', 'bottom'] as const).map((p) => (
                <Button key={p} variant="secondary" onClick={() => setPos(p)}>
                    position=&quot;{p}&quot;
                </Button>
            ))}

            <Modal
                open={pos !== null}
                onOpenChange={(open) => { if (!open) setPos(null); }}
                position={pos ?? 'center'}
                size="md"
            >
                <ModalHeader>
                    <ModalTitle>Modal position=&quot;{pos}&quot;</ModalTitle>
                    <ModalDescription>Rendered in native HTML &lt;dialog&gt; Top Layer.</ModalDescription>
                </ModalHeader>
                <ModalContent>
                    <p className="text-sm text-muted-foreground">Aligned cleanly inside viewport with Escape &amp; backdrop dismissal.</p>
                </ModalContent>
                <ModalFooter>
                    <Button variant="secondary" onClick={() => setPos(null)}>Close</Button>
                </ModalFooter>
            </Modal>
        </div>
    );
}

export function ModalBasicUsageDemo() {
    const [open, setOpen] = React.useState(false);

    return (
        <div className="flex justify-center">
            <Button variant="primary" onClick={() => setOpen(true)}>
                Open Simple Modal
            </Button>
            <Modal open={open} onOpenChange={setOpen} showClose={false}>
                <ModalHeader>
                    <div className="flex items-start justify-between gap-4">
                        <div className="space-y-1">
                            <ModalTitle>Welcome to Vibe UI</ModalTitle>
                            <ModalDescription>
                                Compound subcomponents keep header, body, and footer cleanly isolated.
                            </ModalDescription>
                        </div>
                        <ModalClose aria-label="Close modal" className="shrink-0">
                            Close
                        </ModalClose>
                    </div>
                </ModalHeader>
                <ModalContent>
                    <p className="text-sm text-muted-foreground leading-relaxed">
                        Isolated header, content, and footer slots keep long forms and confirmation dialogs structured in the native Top Layer.
                    </p>
                </ModalContent>
                <ModalFooter>
                    <ModalClose>Close</ModalClose>
                    <Button variant="primary" onClick={() => setOpen(false)}>Got It</Button>
                </ModalFooter>
            </Modal>
        </div>
    );
}

export function ModalNonDismissibleDemo() {
    const [open, setOpen] = React.useState(false);

    return (
        <div className="flex justify-center">
            <Button variant="destructive" onClick={() => setOpen(true)}>
                Open Static Modal
            </Button>
            <Modal open={open} onOpenChange={setOpen} dismissible={false} showClose={false} size="md">
                <ModalHeader>
                    <ModalTitle className="text-destructive">Confirm Permanent Deletion</ModalTitle>
                    <ModalDescription>Click outside on the backdrop or press Escape to see the non-dismissible pop rejection feedback.</ModalDescription>
                </ModalHeader>
                <ModalContent>
                    <p className="text-sm text-muted-foreground leading-relaxed">
                        Critical confirmations stay anchored until an explicit action button is clicked.
                    </p>
                </ModalContent>
                <ModalFooter>
                    <Button variant="secondary" onClick={() => setOpen(false)}>Cancel</Button>
                    <Button variant="destructive" onClick={() => setOpen(false)}>Yes, Delete Now</Button>
                </ModalFooter>
            </Modal>
        </div>
    );
}

export function ModalFormAutofocusDemo() {
    const toast = useVibeToast();
    const [open, setOpen] = React.useState(false);

    return (
        <div className="flex justify-center">
            <Button variant="primary" onClick={() => setOpen(true)}>
                Open Form Modal
            </Button>
            <Modal open={open} onOpenChange={setOpen} size="lg">
                <VibeForm
                    onSubmit={(e) => {
                        e.preventDefault();
                        toast.success('Invitation sent.');
                        setOpen(false);
                    }}
                >
                    <ModalHeader>
                        <ModalTitle>Invite Team Member</ModalTitle>
                        <ModalDescription>
                            Opening the modal focuses the first enabled form control automatically.
                        </ModalDescription>
                    </ModalHeader>
                    <ModalContent className="space-y-4">
                        <Input name="full_name" label="Full Name" placeholder="e.g. Budi Pratama" required />
                        <Input name="email" type="email" label="Email Address" placeholder="budi@teknovate.co.id" required />
                        <Select name="role" label="Account Role" placeholder="Select role...">
                            <SelectOption value="admin">Administrator</SelectOption>
                            <SelectOption value="editor">Content Editor</SelectOption>
                            <SelectOption value="viewer">Read-Only Viewer</SelectOption>
                        </Select>
                    </ModalContent>
                    <ModalFooter>
                        <Button type="button" variant="secondary" onClick={() => setOpen(false)}>Cancel</Button>
                        <Button type="submit" variant="primary">Send Invite</Button>
                    </ModalFooter>
                </VibeForm>
            </Modal>
        </div>
    );
}

export function ModalPersistenceDemo() {
    const toast = useVibeToast();

    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Button variant="secondary" onClick={() => openModal('docs-persist-only-modal')}>
                Open Persisted Modal
            </Button>
            <Button
                variant="secondary"
                onClick={() => {
                    if (typeof window !== 'undefined') window.localStorage.removeItem('vibe-modal:docs-persist-only-modal');
                    closeModal('docs-persist-only-modal');
                    toast.info('Persisted modal state cleared.');
                }}
            >
                Reset Stored State
            </Button>
            <Modal id="docs-persist-only-modal" persist size="md">
                <ModalHeader>
                    <ModalTitle>System Release v2.4</ModalTitle>
                    <ModalDescription>While open, this dialog stays open even if you refresh the page.</ModalDescription>
                </ModalHeader>
                <ModalContent className="space-y-3">
                    <CardAlert variant="info" description="Try refreshing your page before closing this modal to verify state restoration." />
                    <ul className="list-disc pl-5 space-y-1 text-muted-foreground text-xs">
                        <li>Synchronous initial hydration for uncontrolled modals.</li>
                        <li>Top-Layer dialog stacking with native backdrop blur.</li>
                        <li>Combine defaultOpen and persist for one-time announcements.</li>
                    </ul>
                </ModalContent>
                <ModalFooter>
                    <Button variant="secondary" onClick={() => closeModal('docs-persist-only-modal')}>Dismiss</Button>
                    <Button variant="primary" onClick={() => closeModal('docs-persist-only-modal')}>Close &amp; Save State</Button>
                </ModalFooter>
            </Modal>
        </div>
    );
}

export function ModalProgrammaticDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            <Button variant="primary" onClick={() => openModal('demo-programmatic-modal')}>
                Open (openModal)
            </Button>
            <Button variant="secondary" onClick={() => toggleModal('demo-programmatic-modal')}>
                Toggle (toggleModal)
            </Button>
            <Button variant="secondary" onClick={() => closeAllModals()}>
                Close All (closeAllModals)
            </Button>
            <Modal id="demo-programmatic-modal" size="md">
                <ModalHeader>
                    <ModalTitle>Programmatic Modal</ModalTitle>
                    <ModalDescription>Uncontrolled dialog driven solely by openModal(), toggleModal(), closeModal(), and closeAllModals().</ModalDescription>
                </ModalHeader>
                <ModalContent>
                    <p className="text-sm text-muted-foreground">
                        No parent <code className="font-mono">useState</code> required when using an explicit <code className="font-mono">id</code>.
                    </p>
                </ModalContent>
                <ModalFooter>
                    <Button variant="secondary" onClick={() => closeModal('demo-programmatic-modal')}>
                        closeModal()
                    </Button>
                    <Button variant="primary" onClick={() => closeAllModals()}>
                        closeAllModals()
                    </Button>
                </ModalFooter>
            </Modal>
        </div>
    );
}

export function ModalAnimationsDemo() {
    const [anim, setAnim] = React.useState<ModalAnimation | null>(null);
    const presets: Exclude<ModalAnimation, boolean | 'auto' | 'none' | 'false'>[] = ['fade-up', 'pop', 'bounce', 'pulse', 'wobble', 'shake'];

    return (
        <div className="flex flex-wrap items-center justify-center gap-2">
            {presets.map((preset) => (
                <Button key={preset} variant="secondary" onClick={() => setAnim(preset)}>
                    {preset}
                </Button>
            ))}
            <Modal
                open={anim !== null}
                onOpenChange={(next) => { if (!next) setAnim(null); }}
                animation={anim ?? 'fade-up'}
                size="sm"
            >
                <ModalHeader>
                    <ModalTitle>animation=&quot;{anim}&quot;</ModalTitle>
                    <ModalDescription>CSS keyframe entry animation paired with @starting-style.</ModalDescription>
                </ModalHeader>
                <ModalContent>
                    <p className="text-sm text-muted-foreground">Pass animation=&#123;false&#125; to disable dialog motion completely.</p>
                </ModalContent>
                <ModalFooter>
                    <Button variant="secondary" onClick={() => setAnim(null)}>Close</Button>
                </ModalFooter>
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

            <Modal id="docs-persist-modal" persist open={open} onOpenChange={setOpen} size="md">
                <VibeForm
                    onSubmit={(e) => {
                        e.preventDefault();
                        toast.success('API token rotated.');
                        setOpen(false);
                    }}
                >
                    <ModalHeader>
                        <ModalTitle>Edit API Token</ModalTitle>
                        <ModalDescription>Open state hydrates from localStorage and autofocus highlights the first field.</ModalDescription>
                    </ModalHeader>
                    <ModalContent className="space-y-4">
                        <Input name="label" label="Token Label" autoFocus defaultValue="prod-edge-cluster" required />
                    </ModalContent>
                    <ModalFooter>
                        <Button type="button" variant="secondary" onClick={() => setOpen(false)}>Cancel</Button>
                        <Button type="submit" variant="primary">Save Key</Button>
                    </ModalFooter>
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
            <Modal open={open} onOpenChange={setOpen} size="lg">
                <ModalHeader>
                    <ModalTitle>Data Processing Addendum</ModalTitle>
                    <ModalDescription>Subcomponents handle overflow scrolling inside long compliance copy.</ModalDescription>
                </ModalHeader>
                <ModalContent className="max-h-52 space-y-3 text-sm text-muted-foreground">
                    <p>Clause 1 — All tenant records persist encrypted at rest inside PostgreSQL 17 volumes.</p>
                    <p>Clause 2 — Telemetry retention automatically rotates every 90 calendar days.</p>
                    <p>Clause 3 — Webhook retries enforce exponential backoff up to 24 hours.</p>
                    <p>Clause 4 — Audit events emit structured JSON logs with HMAC SHA-256 verification headers.</p>
                    <p>Clause 5 — Workspace owners may export complete SQL snapshots on demand.</p>
                </ModalContent>
                <ModalFooter>
                    <Button variant="secondary" onClick={() => setOpen(false)}>Decline</Button>
                    <Button variant="primary" onClick={() => setOpen(false)}>Accept Terms</Button>
                </ModalFooter>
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
            <Sheet open={open} onOpenChange={setOpen} position={pos} showClose={false}>
                <SheetHeader>
                    <div className="min-w-0">
                        <SheetTitle>Workspace Drawer ({pos})</SheetTitle>
                        <SheetDescription>Edge-anchored Top-Layer drawer with smooth @starting-style animation.</SheetDescription>
                    </div>
                    <SheetClose className="shrink-0">Close</SheetClose>
                </SheetHeader>
                <SheetContent>
                    <p className="text-sm text-muted-foreground">Slide-over content stays crisp without z-index wars.</p>
                </SheetContent>
                <SheetFooter>
                    <Button variant="secondary" onClick={() => setOpen(false)}>Close</Button>
                    <Button variant="primary" onClick={() => setOpen(false)}>Apply Filters</Button>
                </SheetFooter>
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
                showClose={false}
            >
                <SheetHeader>
                    <SheetTitle>Sheet variant=&quot;{variant}&quot;</SheetTitle>
                    <SheetClose className="shrink-0">Close</SheetClose>
                </SheetHeader>
                <SheetContent>
                    <p className="text-sm text-muted-foreground">Surface styling adapted for sidebars, drawers, and inspector panels.</p>
                </SheetContent>
                <SheetFooter>
                    <Button variant="secondary" onClick={() => setVariant(null)}>Close</Button>
                </SheetFooter>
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
                showClose={false}
            >
                <SheetHeader>
                    <SheetTitle>Sheet size=&quot;{size}&quot;</SheetTitle>
                    <SheetClose className="shrink-0">Close</SheetClose>
                </SheetHeader>
                <SheetContent>
                    <p className="text-sm text-muted-foreground">Supports preset keywords and custom pixel numbers.</p>
                </SheetContent>
                <SheetFooter>
                    <Button variant="secondary" onClick={() => setSize(null)}>Close</Button>
                </SheetFooter>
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
                showClose={false}
            >
                <SheetHeader>
                    <div className="min-w-0">
                        <SheetTitle>Sheet edge &quot;{edge}&quot;</SheetTitle>
                        <SheetDescription>
                            {edge === 'bottom' ? 'Swipe downwards on the top drag pill to dismiss on mobile.' : 'Top-Layer dialog panel anchored cleanly to viewport edge.'}
                        </SheetDescription>
                    </div>
                    <SheetClose className="shrink-0">Close</SheetClose>
                </SheetHeader>
                <SheetContent>
                    <p className="text-sm text-muted-foreground">Swipe/Escape/backdrop dismiss works automatically when dismissible=true.</p>
                </SheetContent>
                <SheetFooter>
                    <Button variant="secondary" onClick={() => setEdge(null)}>Close</Button>
                </SheetFooter>
            </Sheet>

            <Sheet open={lockedOpen} onOpenChange={setLockedOpen} dismissible={false} showClose={false}>
                <SheetHeader>
                    <div className="min-w-0">
                        <SheetTitle>Unfinished Draft Guard</SheetTitle>
                        <SheetDescription>dismissible=&#123;false&#125; protects edits from accidental Escape or click-outside.</SheetDescription>
                    </div>
                </SheetHeader>
                <SheetContent>
                    <p className="text-sm text-muted-foreground">Close explicitly using footer actions.</p>
                </SheetContent>
                <SheetFooter>
                    <Button variant="primary" onClick={() => setLockedOpen(false)}>Done Editing</Button>
                </SheetFooter>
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
            <Sheet open={open} onOpenChange={setOpen} position="right" resizable minSize={280} maxSize={640} showClose={false}>
                <SheetHeader>
                    <div className="min-w-0">
                        <SheetTitle>Drag-Resizable Sheet</SheetTitle>
                        <SheetDescription>Drag the left vertical hairline handle between 280px and 640px (or use keyboard ArrowLeft/Right).</SheetDescription>
                    </div>
                    <SheetClose className="shrink-0">Close</SheetClose>
                </SheetHeader>
                <SheetContent>
                    <p className="text-sm text-muted-foreground">
                        Powered by <code className="font-mono">SheetResizeHandle</code> and <code className="font-mono">useResizableSize</code>.
                    </p>
                </SheetContent>
                <SheetFooter>
                    <Button variant="secondary" onClick={() => setOpen(false)}>Done</Button>
                </SheetFooter>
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
                <SheetHeader className="py-2">
                    <SheetTitle className="text-sm">Custom Draggable Bottom Sheet</SheetTitle>
                    <Button variant="secondary" onClick={() => setCustomOpen(false)}>Done</Button>
                </SheetHeader>
                <SheetContent className="text-sm text-muted-foreground">
                    Drag the SVG indicator handle above to resize height between 180px and 460px.
                </SheetContent>
            </Sheet>
        </div>
    );
}

export function SheetMobileBottomDemo() {
    const [open, setOpen] = React.useState(false);

    return (
        <div className="flex justify-center">
            <Button variant="secondary" onClick={() => setOpen((prev) => !prev)}>
                Toggle Bottom Sheet
            </Button>

            <Sheet
                id="demo-react-mobile-sheet"
                open={open}
                onOpenChange={setOpen}
                position="bottom"
                layout="fixed"
                behavior="collapsible"
                resizable
                size={280}
                minSize={160}
                maxSize={420}
                showClose={false}
                className="rounded-t-3xl border-t border-x border-border shadow-2xl bg-card"
            >
                <SheetHandle className="mt-1.5" />

                <SheetHeader className="px-5 py-2 border-b-0">
                    <div className="space-y-0.5 min-w-0">
                        <SheetTitle className="font-bold text-xs">Action Menu</SheetTitle>
                        <SheetDescription className="text-[10px]">Drag the handle above to resize height.</SheetDescription>
                    </div>
                    <SheetClose className="shrink-0">Close</SheetClose>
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
                showClose={false}
            >
                <SheetHeader>
                    <SheetTitle>{minified ? 'Nav' : 'Navigation Shell'}</SheetTitle>
                    {!minified ? <SheetClose className="shrink-0">Close</SheetClose> : null}
                </SheetHeader>
                <SheetContent>
                    <p className="text-xs text-muted-foreground">
                        {minified ? 'Mini' : 'Full navigation drawer body collapses cleanly to minifiedSize (68px).'}
                    </p>
                </SheetContent>
                <SheetFooter>
                    <Button variant="secondary" onClick={() => setMinified((m) => !m)}>
                        {minified ? 'Expand' : 'Minify'}
                    </Button>
                </SheetFooter>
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
                <Button key={a} variant="secondary" onClick={() => { setAnim(a); setOpen(true); }}>
                    anim: {a}
                </Button>
            ))}
            <Button variant="secondary" onClick={() => setBackdrop((b) => !b)}>
                backdrop: {String(backdrop)}
            </Button>
            <Sheet
                id="docs-persist-sheet"
                persist
                open={open}
                onOpenChange={setOpen}
                animation={anim}
                backdrop={backdrop}
                showClose={false}
            >
                <SheetHeader>
                    <div className="min-w-0">
                        <SheetTitle>Persist &amp; {String(anim)}</SheetTitle>
                        <SheetDescription>Remembers open state in localStorage across reloads.</SheetDescription>
                    </div>
                    <SheetClose className="shrink-0">Close</SheetClose>
                </SheetHeader>
                <SheetContent>
                    <p className="text-sm text-muted-foreground">backdrop=&#123;false&#125; lets background canvas stay crystal clear without dimming.</p>
                </SheetContent>
                <SheetFooter>
                    <Button variant="secondary" onClick={() => setOpen(false)}>Close</Button>
                </SheetFooter>
            </Sheet>
        </div>
    );
}

export function SheetGroupOneDemo() {
    const [orderOpen, setOrderOpen] = React.useState(false);
    const [customerOpen, setCustomerOpen] = React.useState(false);
    const [addressOpen, setAddressOpen] = React.useState(false);

    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            <Button variant="primary" onClick={() => setOrderOpen(true)}>
                Open Order Stack
            </Button>
            <Button
                variant="secondary"
                onClick={() => {
                    setOrderOpen(true);
                    setCustomerOpen(true);
                    setAddressOpen(true);
                }}
            >
                Open All 3 Sheets
            </Button>

            <SheetGroup id="react-grp-one" closeMode="one">
                <Sheet open={orderOpen} onOpenChange={setOrderOpen} size="lg" title="Order #1024" description="Outside click / Escape closes one layer at a time.">
                    <div className="space-y-4">
                        <p className="text-sm text-muted-foreground">Open a second sheet on top to see dynamic Top-Layer ordering, single shared blur, and subtle depth offset.</p>
                        <Button variant="secondary" onClick={() => setCustomerOpen(true)}>View Customer</Button>
                    </div>
                </Sheet>
                <Sheet open={customerOpen} onOpenChange={setCustomerOpen} size="md" title="Customer Details">
                    <div className="space-y-4">
                        <p className="text-sm text-muted-foreground">Clicking outside closes only this layer.</p>
                        <Button variant="secondary" onClick={() => setAddressOpen(true)}>View Address</Button>
                    </div>
                </Sheet>
                <Sheet
                    open={addressOpen}
                    onOpenChange={setAddressOpen}
                    size="sm"
                    title="Shipping Address"
                    footer={
                        <div className="flex justify-end gap-2">
                            <Button variant="secondary" onClick={() => closeTopSheet('react-grp-one')}>Close Top</Button>
                            <Button variant="primary" onClick={() => closeSheetGroup('react-grp-one')}>Close All</Button>
                        </div>
                    }
                >
                    <p className="text-sm text-muted-foreground">Three stacked layers share a single dimmed backdrop without double-dimming.</p>
                </Sheet>
            </SheetGroup>
        </div>
    );
}

export function SheetGroupAllDemo() {
    const [filterOpen, setFilterOpen] = React.useState(false);
    const [dateOpen, setDateOpen] = React.useState(false);
    const [sortOpen, setSortOpen] = React.useState(false);

    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            <Button variant="primary" onClick={() => setFilterOpen(true)}>
                Open Filter Stack
            </Button>
            <Button
                variant="secondary"
                onClick={() => {
                    setFilterOpen(true);
                    setDateOpen(true);
                    setSortOpen(true);
                }}
            >
                Open All 3 Sheets
            </Button>

            <SheetGroup id="react-grp-all" closeMode="all" escapeMode="one">
                <Sheet open={filterOpen} onOpenChange={setFilterOpen} size="lg" title="Filters" description="Outside click closes all layers; Escape closes one at a time.">
                    <div className="space-y-4">
                        <p className="text-sm text-muted-foreground">Open nested filter layers, then click outside once to close all three together.</p>
                        <Button variant="secondary" onClick={() => setDateOpen(true)}>Date Range</Button>
                    </div>
                </Sheet>
                <Sheet open={dateOpen} onOpenChange={setDateOpen} size="md" title="Select Date Range">
                    <div className="space-y-4">
                        <p className="text-sm text-muted-foreground">Open the sort sheet or click outside to close all layers; pressing Escape closes only the top sheet.</p>
                        <Button variant="secondary" onClick={() => setSortOpen(true)}>Sort Options</Button>
                    </div>
                </Sheet>
                <Sheet open={sortOpen} onOpenChange={setSortOpen} size="sm" title="Sort Order">
                    <p className="text-sm text-muted-foreground">Top-most layer in a 3-sheet closeMode=&quot;all&quot; stack.</p>
                </Sheet>
            </SheetGroup>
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
                        <Button variant="secondary">align=&quot;{align}&quot; ▾</Button>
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
            <Button variant="secondary" onClick={() => setOpen((o) => !o)}>
                Programmatic Toggle ({open ? 'Open' : 'Closed'})
            </Button>
            <Dropdown open={open} onOpenChange={setOpen}>
                <DropdownTrigger asChild>
                    <Button variant="secondary" className="rounded-full">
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

export function SheetBasicUsageDemo() {
    const [open, setOpen] = React.useState(false);

    return (
        <div className="flex justify-center">
            <Button variant="primary" onClick={() => setOpen(true)}>Open Compound Sheet</Button>
            <Sheet open={open} onOpenChange={setOpen} position="right" size="sm" showClose={false}>
                <SheetHeader>
                    <div className="min-w-0">
                        <SheetTitle>Inspector Panel</SheetTitle>
                        <SheetDescription>Composed with SheetHeader, SheetContent, SheetFooter, and SheetClose.</SheetDescription>
                    </div>
                    <SheetClose className="shrink-0">Close</SheetClose>
                </SheetHeader>
                <SheetContent>
                    <p className="text-sm text-muted-foreground leading-relaxed">
                        Slide-over drawers keep header and footer anchored while body content scrolls independently.
                    </p>
                </SheetContent>
                <SheetFooter>
                    <SheetClose>Cancel</SheetClose>
                    <Button variant="primary" onClick={() => setOpen(false)}>Save</Button>
                </SheetFooter>
            </Sheet>
        </div>
    );
}

export function SheetShowToggleDemo() {
    const [open, setOpen] = React.useState(true);

    return (
        <div className="w-full max-w-lg rounded-xl border border-border overflow-hidden flex h-48 bg-muted/20 relative">
            <Sheet
                layout="relative"
                position="left"
                variant="sidebar"
                size={210}
                showToggle
                open={open}
                onOpenChange={setOpen}
                showClose={false}
            >
                <SheetHeader>
                    <SheetTitle>Navigation</SheetTitle>
                </SheetHeader>
                <SheetContent>
                    <p className="text-xs text-muted-foreground">Click the floating edge toggle chevron to collapse or reopen.</p>
                </SheetContent>
            </Sheet>
            <div className="flex-1 p-4 flex flex-col items-center justify-center gap-2 text-center">
                <p className="text-xs text-muted-foreground">{open ? 'Panel expanded' : 'Panel collapsed'}</p>
                {!open ? (
                    <Button variant="secondary" onClick={() => setOpen(true)}>Reopen Sheet</Button>
                ) : null}
            </div>
        </div>
    );
}

export function SheetOutsideClickDemo() {
    const [cleanOpen, setCleanOpen] = React.useState(false);
    const [backdropOpen, setBackdropOpen] = React.useState(false);

    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Button variant="secondary" onClick={() => setCleanOpen(true)}>No Backdrop (Outside Click)</Button>
            <Button variant="primary" onClick={() => setBackdropOpen(true)}>Dimmed Backdrop</Button>
            <Sheet
                open={cleanOpen}
                onOpenChange={setCleanOpen}
                position="right"
                layout="fixed"
                size={300}
                backdrop={false}
                closeOnOutsideClick
                showClose={false}
            >
                <SheetHeader>
                    <SheetTitle>Backdrop Off</SheetTitle>
                    <SheetClose className="shrink-0">Close</SheetClose>
                </SheetHeader>
                <SheetContent>
                    <p className="text-sm text-muted-foreground">Backdrop dimming is disabled while outside click and Escape still dismiss cleanly.</p>
                </SheetContent>
            </Sheet>
            <Sheet
                open={backdropOpen}
                onOpenChange={setBackdropOpen}
                position="right"
                layout="fixed"
                size="sm"
                backdrop
                closeOnOutsideClick
                showClose={false}
            >
                <SheetHeader>
                    <SheetTitle>Backdrop On</SheetTitle>
                    <SheetClose className="shrink-0">Close</SheetClose>
                </SheetHeader>
                <SheetContent>
                    <p className="text-sm text-muted-foreground">Standard modal drawer with blurred backdrop dimming.</p>
                </SheetContent>
                <SheetFooter>
                    <Button variant="secondary" onClick={() => setBackdropOpen(false)}>Close</Button>
                </SheetFooter>
            </Sheet>
        </div>
    );
}

export function SheetProgrammaticDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            <Button variant="primary" onClick={() => openSheet('demo-programmatic-sheet')}>
                Open (openSheet)
            </Button>
            <Button variant="secondary" onClick={() => toggleSheet('demo-programmatic-sheet')}>
                Toggle (toggleSheet)
            </Button>
            <Button variant="secondary" onClick={() => closeAllSheets()}>
                Close All (closeAllSheets)
            </Button>
            <Sheet id="demo-programmatic-sheet" defaultOpen={false} position="right" size="sm" showClose={false}>
                <SheetHeader>
                    <div className="min-w-0">
                        <SheetTitle>Programmatic Sheet</SheetTitle>
                        <SheetDescription>Controlled imperatively by sheet ID without local React state.</SheetDescription>
                    </div>
                    <SheetClose className="shrink-0">Close</SheetClose>
                </SheetHeader>
                <SheetContent>
                    <p className="text-sm text-muted-foreground">Trigger from any toolbar button, shortcut, or callback.</p>
                </SheetContent>
                <SheetFooter>
                    <Button variant="secondary" onClick={() => closeSheet('demo-programmatic-sheet')}>closeSheet()</Button>
                </SheetFooter>
            </Sheet>
        </div>
    );
}

export function DropdownProgrammaticDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            <Button variant="secondary" onClick={() => openDropdown('demo-programmatic-dropdown')}>
                openDropdown()
            </Button>
            <Button variant="secondary" onClick={() => toggleDropdown('demo-programmatic-dropdown')}>
                toggleDropdown()
            </Button>
            <Button variant="secondary" onClick={() => closeDropdown('demo-programmatic-dropdown')}>
                closeDropdown()
            </Button>
            <Button variant="secondary" onClick={() => closeAllDropdowns()}>
                closeAllDropdowns()
            </Button>
            <Dropdown id="demo-programmatic-dropdown">
                <DropdownTrigger className="inline-flex items-center justify-center gap-2 h-9 px-3.5 rounded-lg border border-border bg-card text-sm font-medium">
                    Target Menu
                </DropdownTrigger>
                <DropdownMenu align="end" width="48">
                    <DropdownLabel>Remote Control</DropdownLabel>
                    <DropdownItem>Rename Item</DropdownItem>
                    <DropdownItem>Duplicate</DropdownItem>
                </DropdownMenu>
            </Dropdown>
        </div>
    );
}

export function ContextBasicUsageDemo() {
    const [lastAction, setLastAction] = React.useState('Right-click the card below');

    return (
        <div className="w-full max-w-md space-y-2.5">
            <ContextMenu>
                <ContextMenuTrigger className="rounded-xl border border-dashed border-border bg-muted/20 p-8 text-center text-sm text-muted-foreground cursor-context-menu select-none">
                    Right-click anywhere inside this region
                </ContextMenuTrigger>
                <ContextMenuContent width="48">
                    <ContextMenuLabel>Workspace</ContextMenuLabel>
                    <ContextMenuItem onClick={() => setLastAction('Copied link')}>Copy Link</ContextMenuItem>
                    <ContextMenuItem onClick={() => setLastAction('Renamed workspace')}>Rename</ContextMenuItem>
                    <ContextMenuSeparator />
                    <ContextMenuItem variant="destructive" onClick={() => setLastAction('Deleted workspace')}>Delete</ContextMenuItem>
                </ContextMenuContent>
            </ContextMenu>
            <p className="text-xs text-muted-foreground font-mono">Last action: {lastAction}</p>
        </div>
    );
}

export function ContextProgrammaticDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-2.5">
            <Button
                variant="primary"
                onClick={(e) => {
                    const rect = e.currentTarget.getBoundingClientRect();
                    openContextMenu('demo-prog-context', rect.left, rect.bottom + 6, { label: 'Button Trigger' });
                }}
            >
                openContextMenu()
            </Button>
            <Button
                variant="secondary"
                onContextMenu={bindContextMenu('demo-prog-context', { label: 'Bound Right-Click' })}
            >
                Right-click (bindContextMenu)
            </Button>
            <Button variant="secondary" onClick={() => closeContextMenu('demo-prog-context')}>
                closeContextMenu()
            </Button>
            <ContextMenu id="demo-prog-context">
                <ContextMenuContent width="48">
                    <ContextMenuLabel>Programmatic Menu</ContextMenuLabel>
                    <ContextMenuItem>Inspect Record</ContextMenuItem>
                    <ContextMenuItem>Export JSON</ContextMenuItem>
                </ContextMenuContent>
            </ContextMenu>
        </div>
    );
}

function PopoverFooterActions() {
    const close = usePopoverClose();
    return (
        <div className="flex justify-end gap-2">
            <Button variant="secondary" onClick={close}>Reset</Button>
            <Button onClick={close}>Apply</Button>
        </div>
    );
}

export function PopoverOverviewDemo() {
    const [env, setEnv] = React.useState('production');
    const [failedOnly, setFailedOnly] = React.useState(false);

    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Popover
                id="react-filter-popover"
                title="Filter deployments"
                description="Narrow down results by environment and status."
                width="w-80"
                closeButton
                trigger={
                    <Button variant="secondary">
                        Filters
                    </Button>
                }
                footer={<PopoverFooterActions />}
            >
                <div className="space-y-4">
                    <Select label="Environment" value={env} onValueChange={(v) => setEnv(String(v))}>
                        <SelectOption value="production">Production</SelectOption>
                        <SelectOption value="staging">Staging</SelectOption>
                        <SelectOption value="preview">Preview</SelectOption>
                    </Select>
                    <Switch
                        label="Only failed builds"
                        checked={failedOnly}
                        onChange={(e) => setFailedOnly(e.currentTarget.checked)}
                    />
                </div>
            </Popover>
        </div>
    );
}

export function PopoverPlacementsDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Popover
                position="top"
                arrow
                title="Top Placement"
                trigger={<Button variant="secondary">Top + Arrow</Button>}
            >
                <p className="text-xs leading-relaxed text-muted-foreground">
                    Appears above the trigger with a bottom-facing pointer arrow.
                </p>
            </Popover>
            <Popover
                position="bottom"
                arrow
                title="Bottom Placement"
                trigger={<Button variant="secondary">Bottom + Arrow</Button>}
            >
                <p className="text-xs leading-relaxed text-muted-foreground">
                    Appears centered below the trigger.
                </p>
            </Popover>
            <Popover
                position="left"
                arrow
                title="Left Placement"
                trigger={<Button variant="secondary">Left + Arrow</Button>}
            >
                <p className="text-xs leading-relaxed text-muted-foreground">
                    Appears to the left of the trigger.
                </p>
            </Popover>
            <Popover
                position="right"
                arrow
                title="Right Placement"
                trigger={<Button variant="secondary">Right + Arrow</Button>}
            >
                <p className="text-xs leading-relaxed text-muted-foreground">
                    Appears to the right of the trigger.
                </p>
            </Popover>
            <Popover
                position="bottom-start"
                title="Bottom Start"
                trigger={<Button variant="secondary">Bottom Start</Button>}
            >
                <p className="text-xs leading-relaxed text-muted-foreground">
                    Aligns to the start edge of the trigger.
                </p>
            </Popover>
            <Popover
                position="bottom-end"
                title="Bottom End"
                trigger={<Button variant="secondary">Bottom End</Button>}
            >
                <p className="text-xs leading-relaxed text-muted-foreground">
                    Aligns to the end edge of the trigger.
                </p>
            </Popover>
        </div>
    );
}

export function PopoverHoverBareDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Popover
                hover
                bare
                position="bottom-start"
                width="w-72"
                trigger={<Button variant="ghost">@nadia (Hover me)</Button>}
            >
                <div className="p-4">
                    <div className="flex items-center gap-3">
                        <span className="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-muted text-xs font-medium text-foreground">
                            NP
                        </span>
                        <div className="min-w-0">
                            <p className="truncate text-sm font-medium text-foreground">Nadia Putri</p>
                            <p className="truncate text-xs text-muted-foreground">Staff Infrastructure Engineer</p>
                        </div>
                    </div>
                    <p className="mt-3 text-xs leading-relaxed text-muted-foreground">
                        Maintaining edge deployments, queue workers, and runtime observability across 3 regions.
                    </p>
                </div>
            </Popover>
        </div>
    );
}

const MEGA_MENU_ITEMS = [
    {
        title: 'Deployments',
        desc: 'Zero-downtime rollouts with instant rollback.',
        icon: (
            <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09Z" />
                <path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2Z" />
            </svg>
        ),
    },
    {
        title: 'Observability',
        desc: 'Traces, logs, and latency alerts in one view.',
        icon: (
            <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2" />
            </svg>
        ),
    },
    {
        title: 'Queues',
        desc: 'Managed background jobs with retry policies.',
        icon: (
            <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z" />
                <path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65" />
                <path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65" />
            </svg>
        ),
    },
    {
        title: 'Object Storage',
        desc: 'Edge-cached media and encrypted backups.',
        icon: (
            <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <ellipse cx="12" cy="5" rx="9" ry="3" />
                <path d="M3 5V19A9 3 0 0 0 21 19V5" />
                <path d="M3 12A9 3 0 0 0 21 12" />
            </svg>
        ),
    },
];

function MegaMenuLinks() {
    const close = usePopoverClose();
    return (
        <div className="grid grid-cols-1 sm:grid-cols-12">
            <div className="p-4 sm:col-span-8">
                <p className="mb-2.5 px-2 text-xs font-medium text-muted-foreground">Platform</p>
                <div className="grid grid-cols-1 gap-1 sm:grid-cols-2">
                    {MEGA_MENU_ITEMS.map((item) => (
                        <a
                            key={item.title}
                            href="#mega-menu"
                            onClick={(e) => {
                                e.preventDefault();
                                close();
                            }}
                            className="group flex items-start gap-3 rounded-lg p-2.5 transition-colors hover:bg-muted/70"
                        >
                            <span className="inline-flex size-8 shrink-0 items-center justify-center rounded-md border border-border/70 bg-muted/40 text-foreground transition-colors group-hover:bg-background">
                                {item.icon}
                            </span>
                            <span className="min-w-0">
                                <span className="block text-sm font-medium text-foreground">{item.title}</span>
                                <span className="mt-0.5 block text-xs leading-relaxed text-muted-foreground">{item.desc}</span>
                            </span>
                        </a>
                    ))}
                </div>
            </div>
            <div className="flex flex-col justify-between border-t border-border/60 bg-muted/30 p-4 sm:col-span-4 sm:border-t-0 sm:border-l">
                <div className="space-y-2">
                    <p className="text-xs font-medium text-muted-foreground">Changelog</p>
                    <h4 className="text-sm font-semibold text-foreground">Regional failover v2</h4>
                    <p className="text-xs leading-relaxed text-muted-foreground">
                        Route traffic automatically to the nearest healthy region in under 30 seconds.
                    </p>
                </div>
                <a
                    href="#mega-menu"
                    onClick={(e) => {
                        e.preventDefault();
                        close();
                    }}
                    className="mt-4 inline-flex items-center gap-1.5 text-xs font-medium text-foreground hover:underline"
                >
                    <span>Read release notes</span>
                    <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                        <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>
    );
}

export function PopoverMegaMenuDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Popover
                id="react-mega-menu-popover"
                position="bottom-start"
                offset={10}
                width="w-[680px]"
                trigger={
                    <Button variant="secondary">
                        <span>Products</span>
                        <svg className="size-4 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </Button>
                }
            >
                <PopoverContent className="p-0">
                    <MegaMenuLinks />
                </PopoverContent>
                <PopoverFooter className="justify-between">
                    <span className="text-xs text-muted-foreground">Need help choosing a plan?</span>
                    <PopoverClose>Talk to sales</PopoverClose>
                </PopoverFooter>
            </Popover>
        </div>
    );
}

export function PopoverProgrammaticDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-2">
            <Button variant="secondary" onClick={() => openPopover('demo-prog-popover')}>Open</Button>
            <Button variant="secondary" onClick={() => togglePopover('demo-prog-popover')}>Toggle</Button>
            <Button variant="secondary" onClick={() => closePopover('demo-prog-popover')}>Close</Button>
            <Button variant="secondary" onClick={() => closeAllPopovers()}>Close All</Button>
            <Popover
                id="demo-prog-popover"
                position="bottom"
                title="Programmatic Popover"
                closeButton
                trigger={<Button variant="ghost">Target Popover</Button>}
            >
                <p className="text-xs leading-relaxed text-muted-foreground">
                    Controlled externally via openPopover(), togglePopover(), closePopover(), and closeAllPopovers().
                </p>
            </Popover>
        </div>
    );
}

export function TooltipOverviewDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Tooltip content="Save changes to your workspace (Ctrl+S)">
                <Button>Save changes</Button>
            </Tooltip>
            <Tooltip variant="surface" content="Matches popover card surface with subtle border.">
                <Button variant="secondary">Surface variant</Button>
            </Tooltip>
            <Tooltip
                toggletip
                variant="surface"
                content="Requests are limited to 120 per minute per token."
            >
                <Button variant="ghost" size="icon-sm" className="rounded-full border border-border" aria-label="More about API rate limits">
                    ?
                </Button>
            </Tooltip>
        </div>
    );
}

export function TooltipPositionsDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Tooltip position="top" content="Appears above the trigger">
                <Button variant="secondary">Top</Button>
            </Tooltip>
            <Tooltip position="bottom" content="Appears below the trigger">
                <Button variant="secondary">Bottom</Button>
            </Tooltip>
            <Tooltip position="left" content="Appears to the left">
                <Button variant="secondary">Left</Button>
            </Tooltip>
            <Tooltip position="right" content="Appears to the right">
                <Button variant="secondary">Right</Button>
            </Tooltip>
        </div>
    );
}

export function TooltipVariantsDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Tooltip variant="default" content="High-contrast default tooltip">
                <Button variant="secondary">Default</Button>
            </Tooltip>
            <Tooltip variant="surface" content="Bordered popover surface tooltip">
                <Button variant="secondary">Surface</Button>
            </Tooltip>
            <Tooltip arrow={false} content="Clean tooltip without arrow">
                <Button variant="secondary">No arrow</Button>
            </Tooltip>
        </div>
    );
}

export function TooltipToggletipDemo() {
    return (
        <div className="flex items-center justify-center gap-2">
            <span className="text-sm font-medium text-foreground">Webhook signing secret</span>
            <Tooltip
                toggletip
                variant="surface"
                position="right"
                content={(
                    <div className="space-y-1 p-0.5">
                        <p className="font-semibold text-foreground">Signature verification</p>
                        <p className="text-muted-foreground">Every webhook request includes an X-Vibe-Signature HMAC-SHA256 header.</p>
                    </div>
                )}
            >
                <Button variant="ghost" size="icon-xs" className="rounded-full border border-border" aria-label="Learn how webhook signing works">
                    ?
                </Button>
            </Tooltip>
        </div>
    );
}

export function ListOverviewDemo() {
    return (
        <div className="w-full max-w-lg mx-auto">
            <List hover>
                <ListHeader actions="3 online">Active Members</ListHeader>
                <ListItem
                    leading={<Avatar size="sm" initials="NP" />}
                    title="Nadia Putri"
                    description="Staff Infrastructure Engineer"
                    trailing={<Badge variant="primary" size="sm">Owner</Badge>}
                />
                <ListItem
                    leading={<Avatar size="sm" initials="RP" />}
                    title="Rafi Pratama"
                    description="Product Designer"
                    trailing={<Badge variant="secondary" size="sm">Editor</Badge>}
                />
                <ListItem
                    leading={<Avatar size="sm" initials="SA" />}
                    title="Siti Aisyah"
                    description="QA Lead"
                    trailing={<Badge variant="secondary" size="sm">Viewer</Badge>}
                />
            </List>
        </div>
    );
}

export function ListVariantsDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-6 w-full">
            {(['divided', 'bordered', 'flush', 'default'] as const).map((variant) => (
                <div key={variant} className="space-y-2">
                    <p className="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">{variant}</p>
                    <List variant={variant}>
                        <ListItem title="Deploy pipeline passed" />
                        <ListItem title="Database migration completed" />
                    </List>
                </div>
            ))}
        </div>
    );
}

export function ListSizesDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 w-full">
            {(['sm', 'md', 'lg'] as const).map((size) => (
                <div key={size} className="space-y-2">
                    <p className="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">{size}</p>
                    <List size={size}>
                        <ListItem title="Webhook delivery" description="200 OK · 142ms" />
                        <ListItem title="Webhook delivery" description="200 OK · 142ms" />
                    </List>
                </div>
            ))}
        </div>
    );
}

export function ListMarkersDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-6 w-full max-w-2xl mx-auto">
            <List as="ul" variant="default" marker="disc" size="sm" className="text-sm text-foreground">
                <ListItem>Zero JavaScript required</ListItem>
                <ListItem>Semantic HTML markup</ListItem>
                <ListItem>Automatic light &amp; dark theme tokens</ListItem>
            </List>
            <List as="ol" variant="default" marker="decimal" size="sm" className="text-sm text-foreground">
                <ListItem>Install the component</ListItem>
                <ListItem>Compose list items</ListItem>
                <ListItem>Customize variant and size</ListItem>
            </List>
        </div>
    );
}

export function ListInteractiveDemo() {
    const [selected, setSelected] = React.useState('overview');
    return (
        <div className="w-full max-w-lg mx-auto">
            <List>
                <ListItem
                    active={selected === 'overview'}
                    onClick={() => setSelected('overview')}
                    title="Overview"
                    description="Usage metrics and recent deploys."
                />
                <ListItem
                    active={selected === 'billing'}
                    onClick={() => setSelected('billing')}
                    title="Billing & Plans"
                    description="Manage invoices and payment methods."
                />
                <ListItem
                    disabled
                    title="Audit Logs"
                    description="Available on Enterprise plan."
                />
            </List>
        </div>
    );
}

export function ListDescriptionDemo() {
    return (
        <div className="w-full max-w-lg mx-auto">
            <List as="dl">
                <ListDetail label="Environment" value="Production" />
                <ListDetail label="Region" value="ap-southeast-1 (Singapore)" />
                <ListDetail label="Commit">
                    <code className="font-mono text-xs">c690d5b9</code>
                </ListDetail>
                <ListDetail label="Status">
                    <Badge variant="success" size="sm">Healthy</Badge>
                </ListDetail>
            </List>
        </div>
    );
}

export function ListHeaderEmptyDemo() {
    return (
        <div className="w-full max-w-lg mx-auto">
            <List>
                <ListHeader>Notifications</ListHeader>
                <ListEmpty
                    title="All caught up"
                    description="New deployment alerts and mentions will appear here."
                >
                    <Button variant="secondary">Refresh</Button>
                </ListEmpty>
            </List>
        </div>
    );
}
