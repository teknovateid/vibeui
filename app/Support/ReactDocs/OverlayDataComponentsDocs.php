<?php

namespace App\Support\ReactDocs;

class OverlayDataComponentsDocs
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        return [
            'dropdown' => [
                'route' => 'docs.react.dropdown.index',
                'groupKey' => 'data_nav',
                'badges' => ['DropdownMenu', 'DropdownItem', 'align: start|end', 'variant: default|compact', 'keyboard navigation'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.dropdown.sections.overview.title',
                        'descKey' => 'components.dropdown.sections.overview.desc',
                        'demo' => 'dropdown-overview',
                        'code' => <<<'TSX'
import { Dropdown, DropdownItem, DropdownLabel, DropdownMenu, DropdownSeparator, DropdownTrigger } from 'vibeui';

export function DropdownOverview() {
  return (
    <Dropdown>
      <DropdownTrigger className="rounded-lg border border-border px-3.5 py-2 text-sm font-medium">
        Workspace Actions ▾
      </DropdownTrigger>
      <DropdownMenu align="start">
        <DropdownLabel>Release Actions</DropdownLabel>
        <DropdownItem shortcut="⌘D" onClick={() => console.log('deploy')}>Deploy</DropdownItem>
        <DropdownItem shortcut="⌘R" onClick={() => console.log('rollback')}>Rollback</DropdownItem>
        <DropdownSeparator />
        <DropdownItem variant="destructive">Archive Service</DropdownItem>
      </DropdownMenu>
    </Dropdown>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.dropdown.sections.variants.title',
                        'descKey' => 'components.dropdown.sections.variants.desc',
                        'demo' => 'dropdown-variants',
                        'code' => <<<'TSX'
import { Dropdown, DropdownItem, DropdownMenu, DropdownTrigger } from 'vibeui';

export function DropdownVariants() {
  return (
    <div className="flex gap-4">
      <Dropdown>
        <DropdownTrigger>Default ▾</DropdownTrigger>
        <DropdownMenu variant="default">
          <DropdownItem>Edit</DropdownItem>
        </DropdownMenu>
      </Dropdown>
      <Dropdown>
        <DropdownTrigger>Compact ▾</DropdownTrigger>
        <DropdownMenu variant="compact">
          <DropdownItem>Edit</DropdownItem>
        </DropdownMenu>
      </Dropdown>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'controlled',
                        'titleKey' => 'components.dropdown.sections.controlled.title',
                        'descKey' => 'components.dropdown.sections.controlled.desc',
                        'demo' => 'dropdown-controlled',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Dropdown, DropdownItem, DropdownLabel, DropdownMenu, DropdownTrigger } from 'vibeui';

export function ControlledDropdown() {
  const [open, setOpen] = useState(false);
  return (
    <Dropdown open={open} onOpenChange={setOpen}>
      <DropdownTrigger>End-Aligned ▾</DropdownTrigger>
      <DropdownMenu align="end" variant="compact">
        <DropdownLabel>Cluster Targets</DropdownLabel>
        <DropdownItem shortcut="⌘S">Staging</DropdownItem>
        <DropdownItem disabled>Disabled Option</DropdownItem>
      </DropdownMenu>
    </Dropdown>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['open / onOpenChange', 'boolean / (open: boolean) => void', '—', 'Controlled or uncontrolled popover visibility with Escape & outside click close.'],
                    ['DropdownMenu.align', "'start' | 'end'", "'start'", 'Aligns floating panel flush left or right against trigger container.'],
                    ['DropdownMenu.variant', "'default' | 'compact'", "'default'", 'Standard vs dense menu item row height & font scale.'],
                    ['DropdownItem.variant', "'default' | 'destructive'", "'default'", 'Applies destructive ink styling for irreversible menu actions.'],
                    ['DropdownItem.icon / shortcut', 'ReactNode / string', '—', 'Leading action icon and right-aligned keyboard shortcut hint.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'dropdown-subcomponents',
                        'titleKey' => 'components.dropdown.propGroups.subcomponents.title',
                        'descKey' => 'components.dropdown.propGroups.subcomponents.desc',
                        'headers' => ['Primitive', 'ARIA Role', 'Notes'],
                        'items' => [
                            ['DropdownTrigger', 'aria-haspopup="menu"', 'Opens menu cleanly via click or ArrowDown keypress.'],
                            ['DropdownMenu', 'role="menu"', 'Handles ArrowUp/Down/Home/End/Tab keyboard roving focus automatically.'],
                            ['DropdownLabel', 'Static section caption', 'Uppercase grouped heading inside the menu surface.'],
                            ['DropdownSeparator', 'role="separator"', 'Clean horizontal rule separating action groups.'],
                        ],
                    ],
                ],
            ],

            'context' => [
                'route' => 'docs.react.context.index',
                'groupKey' => 'data_nav',
                'badges' => ['right-click viewport clamp', 'ContextMenuTrigger', 'ContextMenuContent', 'ContextMenuItem'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.context.sections.overview.title',
                        'descKey' => 'components.context.sections.overview.desc',
                        'demo' => 'context-overview',
                        'code' => <<<'TSX'
import { ContextMenu, ContextMenuContent, ContextMenuItem, ContextMenuLabel, ContextMenuSeparator, ContextMenuTrigger } from 'vibeui';

export function ContextOverview() {
  return (
    <ContextMenu>
      <ContextMenuTrigger className="rounded-xl border border-dashed p-8 text-sm">
        Right-click anywhere inside this canvas
      </ContextMenuTrigger>
      <ContextMenuContent>
        <ContextMenuLabel>Canvas Actions</ContextMenuLabel>
        <ContextMenuItem shortcut="⌘C">Copy Node</ContextMenuItem>
        <ContextMenuSeparator />
        <ContextMenuItem variant="destructive">Delete</ContextMenuItem>
      </ContextMenuContent>
    </ContextMenu>
  );
}
TSX,
                    ],
                    [
                        'id' => 'rows',
                        'titleKey' => 'components.context.sections.rows.title',
                        'descKey' => 'components.context.sections.rows.desc',
                        'demo' => 'context-rows',
                        'code' => <<<'TSX'
import { ContextMenu, ContextMenuContent, ContextMenuItem, ContextMenuLabel, ContextMenuSeparator, ContextMenuTrigger } from 'vibeui';

export function InvoiceRowContext() {
  return (
    <ContextMenu>
      <ContextMenuTrigger className="rounded-xl border border-border p-4 cursor-context-menu">
        INV-2026-0091 · Acme Corp
      </ContextMenuTrigger>
      <ContextMenuContent>
        <ContextMenuLabel>Invoice Actions</ContextMenuLabel>
        <ContextMenuItem shortcut="⌘P">Download PDF</ContextMenuItem>
        <ContextMenuItem shortcut="⌘D">Duplicate Draft</ContextMenuItem>
        <ContextMenuSeparator />
        <ContextMenuItem variant="destructive">Void Invoice</ContextMenuItem>
      </ContextMenuContent>
    </ContextMenu>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['ContextMenu.className', 'string', '—', 'Root wrapper element class overrides.'],
                    ['ContextMenuTrigger', 'HTMLAttributes<HTMLDivElement>', '—', 'Captures onContextMenu coordinates clamped within window dimensions.'],
                    ['ContextMenuContent', 'HTMLAttributes<HTMLDivElement>', '—', 'Fixed-positioned Top-Level floating menu panel closed automatically on Escape or outside click.'],
                    ['ContextMenuItem', 'DropdownItemProps', '—', 'Supports variant="destructive", icon, shortcut keycaps, and Arrow navigation.'],
                ],
            ],

            'modal' => [
                'route' => 'docs.react.modal.index',
                'groupKey' => 'data_nav',
                'badges' => ['native <dialog> Top Layer', 'dismissible shake', '12 sizes', '3 positions', '7 variants', 'useDialogController'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.modal.sections.overview.title',
                        'descKey' => 'components.modal.sections.overview.desc',
                        'demo' => 'modal-overview',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Input, Modal } from 'vibeui';

export function ModalOverview() {
  const [open, setOpen] = useState(false);

  return (
    <>
      <Button variant="primary" onClick={() => setOpen(true)}>Edit API Key</Button>
      <Modal
        open={open}
        onOpenChange={setOpen}
        title="Rotate Signing Key"
        description="Immediately revokes previous secret tokens across edge workers."
        footer={
          <>
            <Button variant="secondary" onClick={() => setOpen(false)}>Cancel</Button>
            <Button variant="primary" onClick={() => setOpen(false)}>Confirm Rotate</Button>
          </>
        }
      >
        <Input label="Key Alias" defaultValue="prod-signing-v2" />
      </Modal>
    </>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.modal.sections.variants.title',
                        'descKey' => 'components.modal.sections.variants.desc',
                        'demo' => 'modal-variants',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Modal, type ModalVariant } from 'vibeui';

export function ModalVariants() {
  const [variant, setVariant] = useState<ModalVariant | null>(null);
  return (
    <>
      <Button variant="secondary" onClick={() => setVariant('elevated')}>Elevated</Button>
      <Button variant="secondary" onClick={() => setVariant('container')}>Container</Button>
      <Modal open={variant !== null} onOpenChange={() => setVariant(null)} variant={variant ?? 'default'} title="Surface Variant" />
    </>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.modal.sections.sizes.title',
                        'descKey' => 'components.modal.sections.sizes.desc',
                        'demo' => 'modal-sizes',
                        'code' => <<<'TSX'
import { Modal } from 'vibeui';

// Supports sizes: 'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl' | '3xl' | '4xl' | '5xl' | '6xl' | '7xl' | 'full'
export function ModalSizesExample({ open, onOpenChange }: { open: boolean; onOpenChange: (o: boolean) => void }) {
  return <Modal open={open} onOpenChange={onOpenChange} size="3xl" title="Wide Reporting Modal" />;
}
TSX,
                    ],
                    [
                        'id' => 'positions',
                        'titleKey' => 'components.modal.sections.positions.title',
                        'descKey' => 'components.modal.sections.positions.desc',
                        'demo' => 'modal-positions',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Modal } from 'vibeui';

export function StaticConfirmModal() {
  const [open, setOpen] = useState(false);
  return (
    <>
      <Button variant="primary" onClick={() => setOpen(true)}>Non-Dismissible (Shake)</Button>
      <Modal
        open={open}
        onOpenChange={setOpen}
        position="top"
        dismissible={false}
        showClose={false}
        title="Confirm Security Action"
        footer={<Button variant="primary" onClick={() => setOpen(false)}>Acknowledge</Button>}
      >
        Click outside to trigger subtle shake animation instead of dismissing accidentally.
      </Modal>
    </>
  );
}
TSX,
                    ],
                    [
                        'id' => 'composition',
                        'titleKey' => 'components.modal.sections.composition.title',
                        'descKey' => 'components.modal.sections.composition.desc',
                        'demo' => 'modal-composition',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Modal } from 'vibeui';

export function ScrollableTermsModal() {
  const [open, setOpen] = useState(false);
  return (
    <Modal
      open={open}
      onOpenChange={setOpen}
      size="lg"
      title="Data Processing Addendum"
      footer={
        <>
          <Button variant="secondary" onClick={() => setOpen(false)}>Decline</Button>
          <Button variant="primary" onClick={() => setOpen(false)}>Accept Terms</Button>
        </>
      }
    >
      <div className="max-h-52 overflow-y-auto space-y-3 text-sm text-muted-foreground">
        <p>Long scrolling clauses keep header and footer pinned cleanly inside Top Layer.</p>
      </div>
    </Modal>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['open', 'boolean', 'required', 'Controls native dialog.showModal() / dialog.close() Top Layer visibility.'],
                    ['onOpenChange', '(open: boolean) => void', 'required', 'Invoked cleanly on Escape key, close button click, or light backdrop dismissal.'],
                    ['dismissible', 'boolean', 'true', 'Sets closedby="any"|"none" and triggers shake animation if false when user clicks backdrop.'],
                    ['showClose', 'boolean', 'true', 'Renders accessible top-right X close trigger inside modal header.'],
                    ['size', "'xs' .. '7xl' | 'full'", "'md'", '12 responsive viewport max-width steps.'],
                    ['position', "'top' | 'center' | 'bottom'", "'center'", 'Vertical alignment inside viewport flex canvas.'],
                    ['variant', "'default' | 'outline' | 'ghost' | 'flat' | 'muted' | 'elevated' | 'container'", "'default'", 'Surface styling and elevation tokens.'],
                    ['title / description / footer', 'ReactNode', '—', 'Structured accessible modal header caption, subtitle, and sticky footer toolbar.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'modal-subcomponents',
                        'titleKey' => 'components.modal.propGroups.subcomponents.title',
                        'descKey' => 'components.modal.propGroups.subcomponents.desc',
                        'headers' => ['Export', 'Role / Usage', 'Notes'],
                        'items' => [
                            ['ModalHeader / ModalFooter', 'Semantic container divs', 'Exports available for custom low-level dialog layouts.'],
                            ['ModalTitle / ModalDescription', 'Typography headings', 'Clean tracking-tight title and muted description copy.'],
                            ['ModalContent', 'Body slot wrapper', 'Provides balanced spacing between header and footer dividers.'],
                            ['useDialogController', 'Hook', 'Powers native dialog.showModal(), closedby fallback, and returnValue cleanup.'],
                        ],
                    ],
                ],
            ],

            'sheet' => [
                'route' => 'docs.react.sheet.index',
                'groupKey' => 'data_nav',
                'badges' => ['position: left|right|top|bottom', '6 sizes + numeric px', '4 variants', 'native <dialog>'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.sheet.sections.overview.title',
                        'descKey' => 'components.sheet.sections.overview.desc',
                        'demo' => 'sheet-overview',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Sheet } from 'vibeui';

export function SheetOverview() {
  const [open, setOpen] = useState(false);
  return (
    <>
      <Button variant="primary" onClick={() => setOpen(true)}>Open Drawer</Button>
      <Sheet open={open} onOpenChange={setOpen} title="Inspector" footer={<Button variant="secondary" onClick={() => setOpen(false)}>Close</Button>}>
        Slide-over details panel.
      </Sheet>
    </>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.sheet.sections.variants.title',
                        'descKey' => 'components.sheet.sections.variants.desc',
                        'demo' => 'sheet-variants',
                        'code' => <<<'TSX'
// Supports variants: 'default' | 'card' | 'muted' | 'sidebar'
<Sheet variant="sidebar" position="left" open={open} onOpenChange={setOpen} title="Sidebar Drawer" />
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.sheet.sections.sizes.title',
                        'descKey' => 'components.sheet.sections.sizes.desc',
                        'demo' => 'sheet-sizes',
                        'code' => <<<'TSX'
// Supports sizes: 'sm' | 'md' | 'lg' | 'xl' | '2xl' | 'full' | number (pixels)
<Sheet size="xl" open={open} onOpenChange={setOpen} title="640px Drawer" />
TSX,
                    ],
                    [
                        'id' => 'edges',
                        'titleKey' => 'components.sheet.sections.edges.title',
                        'descKey' => 'components.sheet.sections.edges.desc',
                        'demo' => 'sheet-edges',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Sheet, type SheetPosition } from 'vibeui';

export function SheetEdgeShowcase() {
  const [edge, setEdge] = useState<SheetPosition | null>(null);
  return (
    <>
      <Button variant="secondary" onClick={() => setEdge('left')}>Left</Button>
      <Button variant="secondary" onClick={() => setEdge('bottom')}>Bottom</Button>
      <Sheet open={edge !== null} onOpenChange={() => setEdge(null)} position={edge ?? 'right'} title="Edge Drawer" />
    </>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['open / onOpenChange', 'boolean / (open: boolean) => void', 'required', 'Controls native HTML <dialog> Top Layer visibility cleanly.'],
                    ['position', "'right' | 'left' | 'top' | 'bottom'", "'right'", 'Viewport edge to dock full-height or full-width drawer panel.'],
                    ['size', "'sm' | 'md' | 'lg' | 'xl' | '2xl' | 'full' | number", "'md'", 'Drawer width (horizontal) or height (vertical), accepting exact integer px numbers too.'],
                    ['variant', "'default' | 'card' | 'muted' | 'sidebar'", "'default'", 'Panel theme palette (sidebar binds sidebar semantic surface tokens).'],
                    ['dismissible / showClose', 'boolean / boolean', 'true / true', 'Protects unsaved edits via backdrop shake feedback when dismissible=false.'],
                    ['title / description / footer', 'ReactNode', '—', 'Accessible header title, helper text, and sticky bottom action footer.'],
                ],
            ],

            'tabs' => [
                'route' => 'docs.react.tabs.index',
                'groupKey' => 'data_nav',
                'badges' => ['pill | underline | button | sidebar', 'rows | cols layout', 'fitted', 'Arrow/Home/End keyboard'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.tabs.sections.overview.title',
                        'descKey' => 'components.tabs.sections.overview.desc',
                        'demo' => 'tabs-overview',
                        'code' => <<<'TSX'
import { Tabs, TabsList, TabsPanel, TabsPanels, TabsTrigger } from 'vibeui';

export function TabsOverview() {
  return (
    <Tabs defaultValue="general">
      <TabsList>
        <TabsTrigger value="general">General</TabsTrigger>
        <TabsTrigger value="security" badge="2FA">Security</TabsTrigger>
      </TabsList>
      <TabsPanels>
        <TabsPanel value="general">General settings panel.</TabsPanel>
        <TabsPanel value="security">Two-factor configuration.</TabsPanel>
      </TabsPanels>
    </Tabs>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.tabs.sections.variants.title',
                        'descKey' => 'components.tabs.sections.variants.desc',
                        'previews' => [
                            ['title' => 'variant="pill"', 'demo' => 'tabs-variant-pill', 'code' => '<Tabs variant="pill" defaultValue="1">...</Tabs>'],
                            ['title' => 'variant="underline"', 'demo' => 'tabs-variant-underline', 'code' => '<Tabs variant="underline" defaultValue="1">...</Tabs>'],
                            ['title' => 'variant="button"', 'demo' => 'tabs-variant-button', 'code' => '<Tabs variant="button" defaultValue="1">...</Tabs>'],
                            ['title' => 'variant="sidebar"', 'demo' => 'tabs-variant-sidebar', 'code' => '<Tabs variant="sidebar" defaultValue="1">...</Tabs>'],
                        ],
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.tabs.sections.sizes.title',
                        'descKey' => 'components.tabs.sections.sizes.desc',
                        'demo' => 'tabs-sizes',
                        'code' => <<<'TSX'
import { Tabs, TabsList, TabsPanel, TabsPanels, TabsTrigger } from 'vibeui';

export function TabsSizes() {
  return (
    <Tabs size="sm" defaultValue="a">
      <TabsList><TabsTrigger value="a">Small Tab</TabsTrigger><TabsTrigger value="b">Second</TabsTrigger></TabsList>
      <TabsPanels><TabsPanel value="a">Content</TabsPanel><TabsPanel value="b">Other</TabsPanel></TabsPanels>
    </Tabs>
  );
}
TSX,
                    ],
                    [
                        'id' => 'controlled',
                        'titleKey' => 'components.tabs.sections.controlled.title',
                        'descKey' => 'components.tabs.sections.controlled.desc',
                        'demo' => 'tabs-controlled',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Tabs, TabsList, TabsPanel, TabsPanels, TabsTrigger } from 'vibeui';

export function ControlledFittedTabs() {
  const [tab, setTab] = useState('api');
  return (
    <Tabs value={tab} onValueChange={setTab} fitted variant="pill">
      <TabsList>
        <TabsTrigger value="api" badge="v3">API Routes</TabsTrigger>
        <TabsTrigger value="webhooks" badge={4} badgeVariant="info">Webhooks</TabsTrigger>
        <TabsTrigger value="billing" disabled>Locked</TabsTrigger>
      </TabsList>
      <TabsPanels>
        <TabsPanel value="api">API Content</TabsPanel>
        <TabsPanel value="webhooks">Webhooks</TabsPanel>
        <TabsPanel value="billing">Locked</TabsPanel>
      </TabsPanels>
    </Tabs>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['value / defaultValue / onValueChange', 'string / string / (value: string) => void', "''", 'Controlled or uncontrolled active tab panel selection.'],
                    ['variant', "'pill' | 'underline' | 'button' | 'sidebar'", "'pill'", 'Trigger tab indicator styling (sidebar switches layout cleanly to cols).'],
                    ['layout', "'rows' | 'cols'", "'rows'", 'Top horizontal list or side-by-side vertical tab navigation.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Trigger tab dimensions and typography scale.'],
                    ['fitted', 'boolean', 'false', 'Distributes equal flex-1 widths evenly across all TabsTrigger items.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'tabs-subcomponents',
                        'titleKey' => 'components.tabs.propGroups.subcomponents.title',
                        'descKey' => 'components.tabs.propGroups.subcomponents.desc',
                        'headers' => ['Subcomponent', 'Props', 'Accessibility / Notes'],
                        'items' => [
                            ['TabsList', 'HTMLAttributes<HTMLDivElement>', 'Implements WAI-ARIA role="tablist" with full Arrow/Home/End roving keyboard focus.'],
                            ['TabsTrigger', 'value, icon?, badge?, badgeVariant?, disabled?', 'Linked automatically via aria-controls and aria-selected.'],
                            ['TabsPanels / TabsPanel', 'value', 'Applies HTML `hidden` attribute cleanly to inactive tab panels.'],
                        ],
                    ],
                ],
            ],

            'accordion' => [
                'route' => 'docs.react.accordion.index',
                'groupKey' => 'data_nav',
                'badges' => ['single | multiple', '6 variants', '5 sizes', 'chevronPosition', 'collapsible'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.accordion.sections.overview.title',
                        'descKey' => 'components.accordion.sections.overview.desc',
                        'demo' => 'accordion-overview',
                        'code' => <<<'TSX'
import { Accordion, AccordionItem } from 'vibeui';

export function AccordionOverview() {
  return (
    <Accordion>
      <AccordionItem title="Does Vibe UI React require PHP?" defaultOpen>No — ships pure TypeScript components.</AccordionItem>
      <AccordionItem title="Can I copy editable TSX files?">Yes — run npx vibeui add.</AccordionItem>
    </Accordion>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.accordion.sections.variants.title',
                        'descKey' => 'components.accordion.sections.variants.desc',
                        'previews' => [
                            ['title' => 'variant="default"', 'demo' => 'accordion-variant-default', 'code' => '<Accordion variant="default">...</Accordion>'],
                            ['title' => 'variant="separated"', 'demo' => 'accordion-variant-separated', 'code' => '<Accordion variant="separated">...</Accordion>'],
                            ['title' => 'variant="card"', 'demo' => 'accordion-variant-card', 'code' => '<Accordion variant="card">...</Accordion>'],
                            ['title' => 'variant="flush"', 'demo' => 'accordion-variant-flush', 'code' => '<Accordion variant="flush">...</Accordion>'],
                            ['title' => 'variant="filled"', 'demo' => 'accordion-variant-filled', 'code' => '<Accordion variant="filled">...</Accordion>'],
                            ['title' => 'variant="muted"', 'demo' => 'accordion-variant-muted', 'code' => '<Accordion variant="muted">...</Accordion>'],
                        ],
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.accordion.sections.sizes.title',
                        'descKey' => 'components.accordion.sections.sizes.desc',
                        'demo' => 'accordion-sizes',
                        'code' => <<<'TSX'
import { Accordion, AccordionItem } from 'vibeui';

export function AccordionSizes() {
  return (
    <Accordion size="sm">
      <AccordionItem title="Compact sm Accordion">Compact spacing for dense sidebars.</AccordionItem>
    </Accordion>
  );
}
TSX,
                    ],
                    [
                        'id' => 'options',
                        'titleKey' => 'components.accordion.sections.options.title',
                        'descKey' => 'components.accordion.sections.options.desc',
                        'demo' => 'accordion-options',
                        'code' => <<<'TSX'
import { Accordion, AccordionItem } from 'vibeui';

export function MultiAccordion() {
  return (
    <Accordion type="multiple" variant="card" chevronPosition="left">
      <AccordionItem title="Open by Default" defaultOpen>Simultaneous panel expansion enabled.</AccordionItem>
      <AccordionItem title="Disabled Panel" disabled>Cannot be expanded.</AccordionItem>
    </Accordion>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['type', "'single' | 'multiple'", "'single'", 'Coordinates exclusive radio-style <details> groups or allows multiple panels open simultaneously.'],
                    ['collapsible', 'boolean', 'true', 'Permits closing all open items cleanly in single mode.'],
                    ['variant', "'default' | 'separated' | 'card' | 'flush' | 'filled' | 'muted'", "'default'", 'Surface framing and panel separation styling.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Trigger padding and content font sizing.'],
                    ['chevron / chevronPosition', "boolean / 'left' | 'right'", "true / 'right'", 'Shows/hides rotating disclosure indicator and picks horizontal edge.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'accordion-item-props',
                        'titleKey' => 'components.accordion.propGroups.item.title',
                        'descKey' => 'components.accordion.propGroups.item.desc',
                        'items' => [
                            ['title', 'ReactNode', 'required', 'Clickable disclosure summary heading.'],
                            ['defaultOpen / disabled', 'boolean / boolean', 'false / false', 'Initial open state and interaction lock.'],
                        ],
                    ],
                ],
            ],

            'stepper' => [
                'route' => 'docs.react.stepper.index',
                'groupKey' => 'data_nav',
                'badges' => ['5 variants', 'horizontal | vertical', 'linear', 'clickable', 'sm | md | lg'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.stepper.sections.overview.title',
                        'descKey' => 'components.stepper.sections.overview.desc',
                        'demo' => 'stepper-overview',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Stepper } from 'vibeui';

export function StepperOverview() {
  const [step, setStep] = useState(1);
  return (
    <Stepper
      step={step}
      onStepChange={setStep}
      steps={[
        { title: 'Account', description: 'Owner info' },
        { title: 'Cluster', description: 'Region select' },
        { title: 'Deploy', description: 'Verify launch' },
      ]}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.stepper.sections.variants.title',
                        'descKey' => 'components.stepper.sections.variants.desc',
                        'previews' => [
                            ['title' => 'variant="default"', 'demo' => 'stepper-variant-default', 'code' => '<Stepper variant="default" steps={[...]} />'],
                            ['title' => 'variant="dots"', 'demo' => 'stepper-variant-dots', 'code' => '<Stepper variant="dots" steps={[...]} />'],
                            ['title' => 'variant="progress"', 'demo' => 'stepper-variant-progress', 'code' => '<Stepper variant="progress" steps={[...]} />'],
                            ['title' => 'variant="cards"', 'demo' => 'stepper-variant-cards', 'code' => '<Stepper variant="cards" steps={[...]} />'],
                            ['title' => 'variant="pill"', 'demo' => 'stepper-variant-pill', 'code' => '<Stepper variant="pill" steps={[...]} />'],
                        ],
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.stepper.sections.sizes.title',
                        'descKey' => 'components.stepper.sections.sizes.desc',
                        'demo' => 'stepper-sizes',
                        'code' => <<<'TSX'
import { Stepper } from 'vibeui';

export function StepperSizes() {
  const steps = [{ title: 'Init' }, { title: 'Config' }, { title: 'Done' }];
  return <Stepper size="lg" steps={steps} defaultStep={1} />;
}
TSX,
                    ],
                    [
                        'id' => 'linear',
                        'titleKey' => 'components.stepper.sections.linear.title',
                        'descKey' => 'components.stepper.sections.linear.desc',
                        'demo' => 'stepper-linear',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Stepper } from 'vibeui';

export function LinearVerticalStepper() {
  const [step, setStep] = useState(1);
  return (
    <div className="space-y-4">
      <Stepper
        orientation="vertical"
        linear
        step={step}
        onStepChange={setStep}
        steps={[{ title: 'Repo' }, { title: 'Env' }, { title: 'Live' }]}
      />
      <div className="flex gap-2">
        <Button size="xs" variant="secondary" onClick={() => setStep((s) => Math.max(0, s - 1))}>Previous</Button>
        <Button size="xs" variant="primary" onClick={() => setStep((s) => Math.min(2, s + 1))}>Next Step</Button>
      </div>
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['steps', 'StepperStepItem[]', 'required', 'Ordered step descriptors ({ title, description?, content? }).'],
                    ['step / defaultStep / onStepChange', 'number / number / (step: number) => void', '0', 'Controlled or uncontrolled active zero-based step index.'],
                    ['variant', "'default' | 'dots' | 'progress' | 'cards' | 'pill'", "'default'", 'Five distinct onboarding/wizard visual indicators.'],
                    ['size', "'sm' | 'md' | 'lg'", "'md'", 'Circle node dimensions and title typography.'],
                    ['orientation', "'horizontal' | 'vertical'", "'horizontal'", 'Step arrangement axis.'],
                    ['clickable / linear', 'boolean / boolean', 'true / false', 'Permits clicking headers directly and optionally blocks skipping steps ahead.'],
                ],
            ],

            'slider' => [
                'route' => 'docs.react.slider.index',
                'groupKey' => 'data_nav',
                'badges' => ['CSS scroll-snap', 'cols: 1..4', 'autoplay & loop', 'hover controls', 'markers'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.slider.sections.overview.title',
                        'descKey' => 'components.slider.sections.overview.desc',
                        'demo' => 'slider-overview',
                        'code' => <<<'TSX'
import { Slider } from 'vibeui';

export function SliderOverview() {
  return (
    <Slider cols={3} gap="md" label="Feature highlights">
      <div className="p-6 rounded-xl border">Slide 1</div>
      <div className="p-6 rounded-xl border">Slide 2</div>
      <div className="p-6 rounded-xl border">Slide 3</div>
    </Slider>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.slider.sections.variants.title',
                        'descKey' => 'components.slider.sections.variants.desc',
                        'previews' => [
                            ['title' => 'variant="default"', 'demo' => 'slider-variant-default', 'code' => '<Slider variant="default">...</Slider>'],
                            ['title' => 'variant="card"', 'demo' => 'slider-variant-card', 'code' => '<Slider variant="card">...</Slider>'],
                            ['title' => 'variant="flush"', 'demo' => 'slider-variant-flush', 'code' => '<Slider variant="flush">...</Slider>'],
                            ['title' => 'variant="elevated"', 'demo' => 'slider-variant-elevated', 'code' => '<Slider variant="elevated">...</Slider>'],
                            ['title' => 'variant="muted"', 'demo' => 'slider-variant-muted', 'code' => '<Slider variant="muted">...</Slider>'],
                        ],
                    ],
                    [
                        'id' => 'options',
                        'titleKey' => 'components.slider.sections.options.title',
                        'descKey' => 'components.slider.sections.options.desc',
                        'demo' => 'slider-options',
                        'code' => <<<'TSX'
import { Slider } from 'vibeui';

export function HoverSlider() {
  return (
    <Slider cols={2} gap="sm" variant="card" controls="hover" loop={false}>
      <div className="p-6">Slide 1</div>
      <div className="p-6">Slide 2</div>
      <div className="p-6">Slide 3</div>
    </Slider>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['cols', '1 | 2 | 3 | 4', '1', 'Number of horizontal visible slide cards per snap viewport.'],
                    ['gap', "'none' | 'xs' | 'sm' | 'md' | 'lg'", "'md'", 'Spacing gap separating slides cleanly.'],
                    ['variant', "'default' | 'card' | 'flush' | 'elevated' | 'muted'", "'default'", 'Surface border and framing styling around carousel track.'],
                    ['loop', 'boolean', 'true', 'Wraps back cleanly from last slide to first slide on Next/autoplay.'],
                    ['autoplay', 'boolean | number', 'false', 'Automatic slide timer (3500ms default when true; pauses smoothly on pointer hover).'],
                    ['controls / markers', "boolean | 'hover' / boolean", 'true / true', 'Renders prev/next chevron overlay buttons (or hover-only) plus bottom dot indicators.'],
                    ['label', 'string', "'Carousel showcase'", 'Accessible aria-label on outer region role="region".'],
                ],
            ],

            'image' => [
                'route' => 'docs.react.image.index',
                'groupKey' => 'data_nav',
                'badges' => ['zoom lightbox', 'aspectRatio', 'skeleton shimmer', 'fallback SVG', 'caption'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.image.sections.overview.title',
                        'descKey' => 'components.image.sections.overview.desc',
                        'demo' => 'image-overview',
                        'code' => <<<'TSX'
import { VibeImage } from 'vibeui';

export function ImageOverview() {
  return <VibeImage src="/preview.jpg" aspectRatio="video" zoom caption="Click image to inspect fullscreen" />;
}
TSX,
                    ],
                    [
                        'id' => 'aspects',
                        'titleKey' => 'components.image.sections.aspects.title',
                        'descKey' => 'components.image.sections.aspects.desc',
                        'demo' => 'image-aspects',
                        'code' => <<<'TSX'
import { VibeImage } from 'vibeui';

export function ImageAspectsAndFallback() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <VibeImage src="/square.jpg" aspectRatio="square" zoom caption="Square (Click to Zoom)" />
      <VibeImage src="/wide.jpg" aspectRatio="video" zoom caption="16:9 Video Aspect" />
      <VibeImage src="/missing.png" aspectRatio="video" caption="Graceful SVG Fallback" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['src / alt', 'string / string', '—', 'Native image URL and alt text forwarded directly to <img>.'],
                    ['aspectRatio', "'auto' | 'square' | 'video' | 'portrait'", "'auto'", 'Locks frame aspect cleanly (`1:1`, `16:9`, `3:4`) without layout shift.'],
                    ['zoom', 'boolean', 'false', 'Enables click-to-open native <dialog> full-viewport image lightbox.'],
                    ['skeleton', 'boolean', 'true', 'Shows animated placeholder until onLoad settles cleanly.'],
                    ['fallback', 'string', 'built-in SVG data URI', 'Guaranteed fallback source swapped smoothly whenever image loading fails.'],
                    ['caption / wrapperClassName', 'ReactNode / string', '—', 'Structured <figcaption> rendered below container frame.'],
                ],
            ],

            'alert' => [
                'route' => 'docs.react.alert.index',
                'groupKey' => 'data_nav',
                'badges' => ['AlertProvider', 'useVibeAlert', 'async confirm() & alert()', 'AlertBanner (4 appearances)'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.alert.sections.overview.title',
                        'descKey' => 'components.alert.sections.overview.desc',
                        'demo' => 'alert-overview',
                        'code' => <<<'TSX'
import { AlertBanner, Button, useVibeAlert } from 'vibeui';

export function AlertOverview() {
  const { alert, confirm } = useVibeAlert();
  return (
    <div className="space-y-4">
      <AlertBanner variant="info" title="Async Dialogs">Calls resolve Promises directly.</AlertBanner>
      <Button variant="secondary" onClick={() => confirm('Revoke deployment token?')}>Confirm Dialog</Button>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.alert.sections.variants.title',
                        'descKey' => 'components.alert.sections.variants.desc',
                        'demo' => 'alert-variants',
                        'code' => <<<'TSX'
import { AlertBanner } from 'vibeui';

export function AlertVariants() {
  return (
    <div className="space-y-3">
      <AlertBanner variant="info" title="Info">Informational banner</AlertBanner>
      <AlertBanner variant="success" title="Success">Migration completed</AlertBanner>
      <AlertBanner variant="warning" title="Warning">Approaching limit</AlertBanner>
      <AlertBanner variant="error" title="Error">Webhook failed</AlertBanner>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.alert.sections.sizes.title',
                        'descKey' => 'components.alert.sections.sizes.desc',
                        'demo' => 'alert-sizes',
                        'code' => <<<'TSX'
import { AlertBanner } from 'vibeui';

export function AlertBannerAppearances() {
  return (
    <div className="space-y-3">
      <AlertBanner size="sm" appearance="subtle" variant="info" title="sm subtle">Compact</AlertBanner>
      <AlertBanner size="md" appearance="accent-left" variant="success" title="md accent-left">Default</AlertBanner>
      <AlertBanner size="lg" appearance="solid" variant="warning" title="lg solid">Bold Alert</AlertBanner>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'promise',
                        'titleKey' => 'components.alert.sections.promise.title',
                        'descKey' => 'components.alert.sections.promise.desc',
                        'demo' => 'alert-promise',
                        'code' => <<<'TSX'
import { Button, useVibeAlert } from 'vibeui';

export function AsyncConfirmAction() {
  const { alert, confirm } = useVibeAlert();
  return (
    <Button
      variant="destructive"
      onClick={async () => {
        const ok = await confirm({
          title: 'Delete Environment?',
          message: 'Containers will be permanently destroyed.',
          confirmText: 'Yes, Destroy',
          cancelText: 'Keep Environment',
        });
        if (ok) await alert({ type: 'success', title: 'Deleted', message: 'Cleanup complete.' });
      }}
    >
      Delete Environment
    </Button>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['AlertBanner.variant', "'info' | 'success' | 'warning' | 'error'", "'info'", 'Semantic alert tone mapping cleanly onto CardAlert colors.'],
                    ['AlertBanner.appearance', "'subtle' | 'outline' | 'solid' | 'accent-left'", "'accent-left'", 'Visual banner intensity weight.'],
                    ['AlertBanner.size', "'sm' | 'md' | 'lg'", "'md'", 'Banner internal padding and icon proportions.'],
                    ['AlertBanner.title', 'string', '—', 'Bold alert summary heading above body message.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'alert-hook-options',
                        'titleKey' => 'components.alert.propGroups.options.title',
                        'descKey' => 'components.alert.propGroups.options.desc',
                        'items' => [
                            ['useVibeAlert().alert / confirm', '(options: AlertOptions | string) => Promise<boolean>', '—', 'Displays native <dialog> Top Layer modal resolving true/false asynchronously.'],
                            ['AlertOptions.type', "'info' | 'success' | 'warning' | 'error' | 'confirm'", "'info'", 'Chooses vector icon badge and confirm CTA variant (`destructive` for confirm/error).'],
                            ['AlertOptions.confirmText / cancelText', 'string', "'OK'/'Confirm' & 'Cancel'", 'Localized CTA button captions inside dialog actions row.'],
                            ['AlertOptions.showCancel / dismissible', 'boolean / boolean', 'confirm?true:false / true', 'Controls cancel button display and Escape/backdrop cancelability.'],
                        ],
                    ],
                ],
            ],

            'toast' => [
                'route' => 'docs.react.toast.index',
                'groupKey' => 'data_nav',
                'badges' => ['ToastProvider [popover="manual"]', 'useVibeToast', 'useInertiaFlashToast', 'hover pause', 'dedupMs'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.toast.sections.overview.title',
                        'descKey' => 'components.toast.sections.overview.desc',
                        'demo' => 'toast-overview',
                        'code' => <<<'TSX'
import { Button, useVibeToast } from 'vibeui';

export function ToastOverview() {
  const toast = useVibeToast();
  return (
    <div className="flex flex-wrap gap-2">
      <Button variant="primary" onClick={() => toast.success('Invoice sent to customer', 'Email Queued')}>Success</Button>
      <Button variant="secondary" onClick={() => toast.warning('Quota reached 85%')}>Warning</Button>
      <Button variant="destructive" onClick={() => toast.error('Axum handler returned 500')}>Error</Button>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'options',
                        'titleKey' => 'components.toast.sections.options.title',
                        'descKey' => 'components.toast.sections.options.desc',
                        'demo' => 'toast-options',
                        'highlight' => [
                            'language' => 'tsx',
                            'title' => 'useInertiaFlashToast Bridge',
                            'lineNumbers' => true,
                            'code' => <<<'TSX'
import { usePage } from '@inertiajs/react';
import { useInertiaFlashToast, type InertiaFlashPayload } from 'vibeui';

export function FlashToastListener() {
  const { props } = usePage<{ flash?: InertiaFlashPayload }>();
  // Automatically listens to toast_success, toast_error, toast_warning, toast_info
  useInertiaFlashToast(props.flash);
  return null;
}
TSX,
                        ],
                        'code' => <<<'TSX'
import { Button, useVibeToast } from 'vibeui';

export function ToastPositionAndDuration() {
  const toast = useVibeToast();
  return (
    <div className="flex flex-wrap gap-2">
      <Button
        variant="secondary"
        onClick={() => toast.toast({ type: 'info', title: 'Top-Center', message: 'Temporary position override', position: 'top-center', timeout: 2500 })}
      >
        Top-Center Toast
      </Button>
      <Button
        variant="secondary"
        onClick={() => toast.toast({ type: 'warning', title: 'Persistent', message: 'Stays until dismissed', timeout: 0 })}
      >
        Sticky (0ms)
      </Button>
      <Button variant="secondary" onClick={() => toast.dismiss()}>Clear All</Button>
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['ToastProvider.position', "'top-right' | 'top-left' | 'bottom-right' | 'bottom-left' | 'top-center' | 'bottom-center'", "'bottom-right'", 'Default Top-Layer `[popover="manual"]` viewport stack anchor.'],
                    ['ToastProvider.timeout', 'number', '3200', 'Auto-dismiss timeout in milliseconds (`0` disables auto-dismiss; hover pauses timers).'],
                    ['ToastProvider.max', 'number', '4', 'Maximum simultaneous toast notifications retained on screen cleanly.'],
                    ['ToastProvider.dedupMs', 'number', '1200', 'Prevents accidental duplicate rapid triggers with matching type & message.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'toast-api-hooks',
                        'titleKey' => 'components.toast.propGroups.hooks.title',
                        'descKey' => 'components.toast.propGroups.hooks.desc',
                        'headers' => ['Export / Option', 'Signature', 'Behavior'],
                        'items' => [
                            ['useVibeToast()', '{ toast, success, error, warning, info, dismiss }', 'Emits typed notifications anywhere under ToastProvider.'],
                            ['ToastInput', '{ id?, type?, title?, message, timeout?, position? }', 'Overrides default stack edge or timeout per individual toast call.'],
                            ['useInertiaFlashToast(flash)', '(flash?: InertiaFlashPayload | null) => void', 'Triggers automatic toasts on Inertia flash keys toast_success, toast_error, toast_warning, toast_info.'],
                        ],
                    ],
                ],
            ],

            'table' => [
                'route' => 'docs.react.table.index',
                'groupKey' => 'data_nav',
                'badges' => ['default | striped | bordered | flush', 'dense', 'sortable TableHead', 'sticky header', 'TableEmpty', 'TablePagination'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.table.sections.overview.title',
                        'descKey' => 'components.table.sections.overview.desc',
                        'demo' => 'table-overview',
                        'code' => <<<'TSX'
import { Table, TableBody, TableCell, TableHead, TableHeader, TablePagination, TableRow } from 'vibeui';

export function TableOverview() {
  return (
    <>
      <Table>
        <TableHeader><TableRow><TableHead sortable sorted direction="asc" onSort={() => {}}>Route</TableHead><TableHead align="right">Hits</TableHead></TableRow></TableHeader>
        <TableBody><TableRow><TableCell>/api/users</TableCell><TableCell align="right">12,480</TableCell></TableRow></TableBody>
      </Table>
      <TablePagination page={1} totalPages={5} totalItems={50} onPageChange={(p) => console.log('Visit page', p)} />
    </>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.table.sections.variants.title',
                        'descKey' => 'components.table.sections.variants.desc',
                        'previews' => [
                            ['title' => 'variant="default"', 'demo' => 'table-variant-default', 'code' => '<Table variant="default">...</Table>'],
                            ['title' => 'variant="striped"', 'demo' => 'table-variant-striped', 'code' => '<Table variant="striped">...</Table>'],
                            ['title' => 'variant="bordered"', 'demo' => 'table-variant-bordered', 'code' => '<Table variant="bordered">...</Table>'],
                            ['title' => 'variant="flush"', 'demo' => 'table-variant-flush', 'code' => '<Table variant="flush">...</Table>'],
                        ],
                    ],
                    [
                        'id' => 'features',
                        'titleKey' => 'components.table.sections.features.title',
                        'descKey' => 'components.table.sections.features.desc',
                        'demo' => 'table-features',
                        'code' => <<<'TSX'
import { Table, TableBody, TableCell, TableFooter, TableHead, TableHeader, TableRow } from 'vibeui';

export function StickyDenseTable() {
  return (
    <Table dense wrapperClassName="max-h-56 overflow-y-auto" caption="Sticky Header & Summary Footer">
      <TableHeader sticky><TableRow><TableHead>Service</TableHead><TableHead align="right">Latency</TableHead></TableRow></TableHeader>
      <TableBody><TableRow clickable selected><TableCell variant="strong" nowrap>auth-edge</TableCell><TableCell align="right">4.1 ms</TableCell></TableRow></TableBody>
      <TableFooter><TableRow><TableCell>Total</TableCell><TableCell align="right">4 active</TableCell></TableRow></TableFooter>
    </Table>
  );
}
TSX,
                    ],
                    [
                        'id' => 'empty-state',
                        'titleKey' => 'components.table.sections.empty.title',
                        'descKey' => 'components.table.sections.empty.desc',
                        'demo' => 'table-empty',
                        'code' => <<<'TSX'
import { Button, Table, TableBody, TableEmpty, TableHead, TableHeader, TableRow } from 'vibeui';

export function EmptyTable() {
  return (
    <Table>
      <TableHeader><TableRow><TableHead>Invoice ID</TableHead><TableHead>Customer</TableHead><TableHead align="right">Amount</TableHead></TableRow></TableHeader>
      <TableBody>
        <TableEmpty colSpan={3} title="No invoices match filters" description="Reset filters below.">
          <Button size="xs" variant="secondary">Clear Filters</Button>
        </TableEmpty>
      </TableBody>
    </Table>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'default' | 'striped' | 'bordered' | 'flush'", "'default'", 'Row striping, cell borders, or borderless flush styling.'],
                    ['dense', 'boolean', 'false', 'Reduces vertical & horizontal padding cleanly for high-density data tables.'],
                    ['hoverable', 'boolean', 'true', 'Applies semantic hover background highlight along table body rows.'],
                    ['caption', 'ReactNode', '—', 'Renders accessible bottom table <caption> plus aria-label on scrollable region.'],
                    ['wrapperClassName', 'string', '—', 'Controls scrollable viewport height (max-h-*) when combined with sticky TableHeader.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'table-subcomponents',
                        'titleKey' => 'components.table.propGroups.subcomponents.title',
                        'descKey' => 'components.table.propGroups.subcomponents.desc',
                        'headers' => ['Component', 'Props', 'Notes'],
                        'items' => [
                            ['TableHeader', 'sticky?: boolean', 'Sticks header bar at top-0 while scrolling rows vertically inside bounded wrapper.'],
                            ['TableRow', 'selected?: boolean, clickable?: boolean', 'Applies primary selection tint and interactive cursor treatment.'],
                            ['TableHead', 'align?, sortable?, sorted?, direction?, onSort?', 'Enables accessible button triggers + aria-sort ascending/descending indicators.'],
                            ['TableCell', "align?, variant?: 'default'|'strong'|'muted', nowrap?", 'Styles typography weight, numeric text alignment, and whitespace protection.'],
                            ['TableEmpty', 'colSpan, title?, description?, icon?, children?', 'Centered empty state row spanning entire table column count.'],
                            ['TablePagination', 'page, totalPages, onPageChange, totalItems?', 'Stateless Previous/Next controls synced cleanly with Inertia router.get().'],
                        ],
                    ],
                ],
            ],

            'stat' => [
                'route' => 'docs.react.stat.index',
                'groupKey' => 'data_nav',
                'badges' => ['default | outline | flat | elevated', 'trend: up|down|neutral', 'icon & change'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.stat.sections.overview.title',
                        'descKey' => 'components.stat.sections.overview.desc',
                        'demo' => 'stat-overview',
                        'code' => <<<'TSX'
import { Stat } from 'vibeui';

export function StatOverview() {
  return <Stat label="Active Tenants" value="1,284" change="+14.2%" trend="up" description="Last 30 days" />;
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.stat.sections.variants.title',
                        'descKey' => 'components.stat.sections.variants.desc',
                        'demo' => 'stat-variants',
                        'code' => <<<'TSX'
import { Stat } from 'vibeui';

export function StatVariants() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
      <Stat variant="default" label="Default" value="420" />
      <Stat variant="outline" label="Outline" value="420" />
      <Stat variant="flat" label="Flat" value="420" />
      <Stat variant="elevated" label="Elevated" value="420" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'trends',
                        'titleKey' => 'components.stat.sections.trends.title',
                        'descKey' => 'components.stat.sections.trends.desc',
                        'demo' => 'stat-trends',
                        'code' => <<<'TSX'
import { Stat } from 'vibeui';

export function StatTrends() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <Stat label="Monthly Recurring" value="Rp 128,4M" change="+18.4%" trend="up" />
      <Stat label="p99 Error Rate" value="0.04%" change="-0.12%" trend="down" variant="outline" />
      <Stat label="Active Seats" value="412" change="0%" trend="neutral" variant="elevated" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['label / value', 'ReactNode / ReactNode', 'required', 'Metric title caption and bold tabular-friendly primary KPI readout.'],
                    ['change / trend', "ReactNode / 'up' | 'down' | 'neutral'", "— / 'neutral'", 'Trend delta badge styled semantically green (up), red (down), or neutral gray.'],
                    ['description / icon', 'ReactNode / ReactNode', '—', 'Comparison timeframe subtitle and optional top-right icon tile.'],
                    ['variant', "'default' | 'outline' | 'flat' | 'elevated'", "'default'", 'KPI card elevation and background treatment.'],
                ],
            ],

            'highlight' => [
                'route' => 'docs.react.highlight.index',
                'groupKey' => 'data_nav',
                'badges' => ['8 built-in themes', 'lineNumbers', 'copyable', 'wrap & maxHeight', 'custom highlighter'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.highlight.sections.overview.title',
                        'descKey' => 'components.highlight.sections.overview.desc',
                        'demo' => 'highlight-overview',
                        'code' => <<<'TSX'
import { Highlight } from 'vibeui';

export function HighlightOverview() {
  return <Highlight language="tsx" title="Counter.tsx" lineNumbers code="export const n = 42;" />;
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.highlight.sections.variants.title',
                        'descKey' => 'components.highlight.sections.variants.desc',
                        'previews' => [
                            ['title' => 'theme="vibe"', 'demo' => 'highlight-variant-vibe', 'code' => '<Highlight theme="vibe" code="..." />'],
                            ['title' => 'theme="github-dark"', 'demo' => 'highlight-variant-github-dark', 'code' => '<Highlight theme="github-dark" code="..." />'],
                            ['title' => 'theme="github-light"', 'demo' => 'highlight-variant-github-light', 'code' => '<Highlight theme="github-light" code="..." />'],
                            ['title' => 'theme="dracula"', 'demo' => 'highlight-variant-dracula', 'code' => '<Highlight theme="dracula" code="..." />'],
                            ['title' => 'theme="tokyo-night"', 'demo' => 'highlight-variant-tokyo-night', 'code' => '<Highlight theme="tokyo-night" code="..." />'],
                            ['title' => 'theme="nord"', 'demo' => 'highlight-variant-nord', 'code' => '<Highlight theme="nord" code="..." />'],
                        ],
                    ],
                    [
                        'id' => 'features',
                        'titleKey' => 'components.highlight.sections.features.title',
                        'descKey' => 'components.highlight.sections.features.desc',
                        'demo' => 'highlight-features',
                        'code' => <<<'TSX'
import { Highlight } from 'vibeui';

export function WrappedScrollableHighlight() {
  return (
    <Highlight
      code="use axum::{routing::get, Router};"
      language="rust"
      title="src/routes/health.rs"
      theme="tokyo-night"
      lineNumbers
      wrap
      maxHeight="140px"
    />
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['code / language', 'string / string', "required / 'tsx'", 'Source snippet normalized cleanly across line endings + language label.'],
                    ['theme', "'vibe' | 'github-dark' | 'github-light' | 'dracula' | 'tokyo-night' | 'one-dark' | 'monokai' | 'nord'", "'vibe'", 'Eight curated editor surface palettes adapting header/code chrome.'],
                    ['title / badge', 'ReactNode / boolean', '— / true', 'Header filename label and uppercase language badge toggle.'],
                    ['lineNumbers / copyable / wrap', 'boolean', 'false / true / false', 'Shows line gutter indices, clipboard Copy button, and soft text wrapping.'],
                    ['maxHeight', 'number | string', '—', 'Caps vertical height cleanly with smooth scrollable overflow.'],
                    ['highlighter', '(code: string, language?: string) => string', '—', 'Optional custom colorizer hook (integrates cleanly with highlight.js or Shiki without bundling either).'],
                ],
            ],

            'todo' => [
                'route' => 'docs.react.todo.index',
                'groupKey' => 'data_nav',
                'badges' => ['list & board layouts', 'reorderable', 'async callbacks', 'priority badges'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.todo.sections.overview.title',
                        'descKey' => 'components.todo.sections.overview.desc',
                        'demo' => 'todo-overview',
                        'code' => <<<'TSX'
import { Todo } from 'vibeui';

export function TodoOverview() {
  return <Todo layout="list" reorderable />;
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.todo.sections.variants.title',
                        'descKey' => 'components.todo.sections.variants.desc',
                        'previews' => [
                            ['title' => 'layout="list"', 'demo' => 'todo-variant-list', 'code' => '<Todo layout="list" />'],
                            ['title' => 'layout="board"', 'demo' => 'todo-variant-board', 'code' => '<Todo layout="board" />'],
                        ],
                    ],
                    [
                        'id' => 'callbacks',
                        'titleKey' => 'components.todo.sections.callbacks.title',
                        'descKey' => 'components.todo.sections.callbacks.desc',
                        'demo' => 'todo-callbacks',
                        'code' => <<<'TSX'
import { Todo } from 'vibeui';

export function BackendSyncedTodo() {
  return (
    <Todo
      reorderable={false}
      placeholder="Add deployment checklist item..."
      onAdd={async (title) => await post('/api/todos', { title })}
      onToggle={async (id, completed) => await patch(`/api/todos/${id}`, { completed })}
      onDelete={async (id) => await del(`/api/todos/${id}`)}
    />
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['items / defaultItems / onItemsChange', 'TodoTask[]', '3 starter items', 'Controlled or uncontrolled task items synchronized via callback.'],
                    ['layout', "'list' | 'board'", "'list'", 'Single flat list or Pending / Completed Kanban columns.'],
                    ['reorderable', 'boolean', 'true', 'Enables up/down ordering move buttons on tasks in list view.'],
                    ['onAdd / onToggle / onReorder / onDelete', 'Promise<void> callbacks', '—', 'Async persistence hooks triggered neatly alongside local optimistic UI updates.'],
                    ['placeholder', 'string', "'Add a new task...'", 'Quick-add input field placeholder caption.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'todo-task-shape',
                        'titleKey' => 'components.todo.propGroups.task.title',
                        'descKey' => 'components.todo.propGroups.task.desc',
                        'headers' => ['Key', 'Type', 'Notes'],
                        'items' => [
                            ['id / title', 'string / string', 'Stable task key and readable description.'],
                            ['completed', 'boolean?', 'Completion checkbox state cleanly moving cards between board columns.'],
                            ['group / priority', "string? / 'low' | 'medium' | 'high'", 'Category badge and semantic low/medium/high urgency badge colors.'],
                        ],
                    ],
                ],
            ],

            'qrcode' => [
                'route' => 'docs.react.display.qrcode',
                'groupKey' => 'data_nav',
                'badges' => ['ISO/IEC 18004 SVG Engine', 'error level L|M|Q|H', 'downloadable', 'copyable', 'zero dependency'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.qrcode.sections.overview.title',
                        'descKey' => 'components.qrcode.sections.overview.desc',
                        'demo' => 'qrcode-overview',
                        'code' => <<<'TSX'
import { QrCode } from 'vibeui';

export function QrCodeOverview() {
  return <QrCode value="https://vibeui.dev/docs/react" downloadable copyable label="Documentation" />;
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.qrcode.sections.sizes.title',
                        'descKey' => 'components.qrcode.sections.sizes.desc',
                        'demo' => 'qrcode-sizes',
                        'code' => <<<'TSX'
import { QrCode } from 'vibeui';

export function QrSizes() {
  return (
    <div className="flex flex-wrap items-end gap-6">
      <QrCode value="vibeui.dev" size={110} label="110px" />
      <QrCode value="vibeui.dev" size={160} label="160px" />
      <QrCode value="vibeui.dev" size={210} label="210px" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'options',
                        'titleKey' => 'components.qrcode.sections.options.title',
                        'descKey' => 'components.qrcode.sections.options.desc',
                        'demo' => 'qrcode-options',
                        'code' => <<<'TSX'
import { QrCode } from 'vibeui';

export function QrColorsAndEcc() {
  return (
    <div className="flex flex-wrap gap-6">
      <QrCode value="https://vibeui.dev" size={140} level="H" color="#0f172a" background="#f8fafc" downloadable />
      <QrCode value="otpauth://totp/VibeUI:dev" size={140} level="Q" copyable />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['value', 'string', 'required', 'URL, TOTP URI, or raw text encoded into vector SVG path matrix.'],
                    ['size', 'number', '180', 'Rendered pixel square dimension (`width` & `height`).'],
                    ['level', "'L' | 'M' | 'Q' | 'H'", "'M'", 'ISO/IEC 18004 Reed-Solomon error correction recovery level.'],
                    ['color / background', 'string', "'#09090b' / '#ffffff'", 'SVG module foreground & quiet-zone fill colors.'],
                    ['margin', 'number', '2', 'Quiet-zone module border padding around matrix edges.'],
                    ['label', 'ReactNode', '—', 'Caption displayed below the crisp SVG graphic.'],
                    ['downloadable / copyable', 'boolean', 'false / false', 'Adds buttons to export clean `.svg` file or copy source value text.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'qrcode-engine',
                        'titleKey' => 'components.qrcode.propGroups.engine.title',
                        'descKey' => 'components.qrcode.propGroups.engine.desc',
                        'headers' => ['Helper', 'Signature', 'Purpose'],
                        'items' => [
                            ['generateQrMatrix', "(value: string, level?: 'L'|'M'|'Q'|'H') => boolean[][]", 'Pure zero-dependency TypeScript encoder usable in Node SSR or canvas renderers.'],
                        ],
                    ],
                ],
            ],

            'show' => [
                'route' => 'docs.react.show.index',
                'groupKey' => 'data_nav',
                'badges' => ['ShowList', 'ShowModal', 'badge / mono / fullWidth', 'sm..2xl', 'custom footer'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.show.sections.overview.title',
                        'descKey' => 'components.show.sections.overview.desc',
                        'demo' => 'show-overview',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, ShowList, ShowModal, type ShowFieldItem } from 'vibeui';

const fields: ShowFieldItem[] = [
  { label: 'Service', value: 'vibe-axum-worker', mono: true },
  { label: 'Status', value: 'Healthy', badge: true },
];

export function ShowOverview() {
  const [open, setOpen] = useState(false);
  return (
    <>
      <ShowList fields={fields} />
      <Button variant="primary" onClick={() => setOpen(true)}>Open ShowModal</Button>
      <ShowModal open={open} onOpenChange={setOpen} title="Service Details" fields={fields} />
    </>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.show.sections.sizes.title',
                        'descKey' => 'components.show.sections.sizes.desc',
                        'demo' => 'show-sizes',
                        'code' => <<<'TSX'
// ShowModal supports dialog max-width presets: 'sm' | 'md' | 'lg' | 'xl' | '2xl'
<ShowModal size="xl" open={open} onOpenChange={setOpen} fields={fields} />
TSX,
                    ],
                    [
                        'id' => 'custom-footer',
                        'titleKey' => 'components.show.sections.custom_footer.title',
                        'descKey' => 'components.show.sections.custom_footer.desc',
                        'demo' => 'show-custom-footer',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, ShowList, ShowModal, type ShowFieldItem } from 'vibeui';

const fields: ShowFieldItem[] = [
  { label: 'Service ID', value: 'svc_rust_prod_09', mono: true },
  { label: 'Status', value: 'Healthy', badge: true },
  { label: 'Audit Fingerprint', value: 'sha256:9f84b2c1...', mono: true, fullWidth: true },
];

export function AuditRecordInspector() {
  const [open, setOpen] = useState(false);
  return (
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
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['open / onOpenChange', 'boolean / (open: boolean) => void', 'required', 'Controlled visibility of native Top-Layer ShowModal dialog.'],
                    ['fields', 'ShowFieldItem[]', 'required', 'Structured key/value records rendered smoothly inside a semantic <dl> grid.'],
                    ['title / description', 'ReactNode', "'Record Details' / —", 'Modal heading metadata displayed cleanly above detail fields.'],
                    ['size', "'sm' | 'md' | 'lg' | 'xl' | '2xl'", "'lg'", 'Maximum width of Top-Layer detail modal dialog.'],
                    ['footer', 'ReactNode', 'Default Close CTA', 'Custom toolbar buttons replacing default secondary Close footer.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'show-field-item',
                        'titleKey' => 'components.show.propGroups.field.title',
                        'descKey' => 'components.show.propGroups.field.desc',
                        'headers' => ['Item / Prop', 'Type', 'Notes'],
                        'items' => [
                            ['ShowList.fields', 'ShowFieldItem[]', 'Standalone semantic <dl> inspector list embeddable inside Cards or Sheets.'],
                            ['ShowFieldItem.label / value', 'string / ReactNode', 'Metadata term label and arbitrary React value node.'],
                            ['ShowFieldItem.badge / mono / fullWidth', 'boolean', 'Wraps value inside Badge pill, monospace font, or full-span grid row.'],
                        ],
                    ],
                ],
            ],

            'chart' => [
                'route' => 'docs.react.chart.index',
                'groupKey' => 'data_nav',
                'badges' => ['Chart.js v4 wrapper', 'bar | line | doughnut', 'auto OKLCH theme observer', 'loading skeleton'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.chart.sections.overview.title',
                        'descKey' => 'components.chart.sections.overview.desc',
                        'demo' => 'chart-overview',
                        'code' => <<<'TSX'
import { VibeChart } from 'vibeui';

export function RevenueChart({ loading }: { loading?: boolean }) {
  return (
    <VibeChart
      height={260}
      loading={loading}
      config={{
        type: 'bar',
        data: { labels: ['Jan', 'Feb', 'Mar'], datasets: [{ label: 'MRR', data: [42, 58, 76] }] },
      }}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.chart.sections.variants.title',
                        'descKey' => 'components.chart.sections.variants.desc',
                        'previews' => [
                            ['title' => 'type="bar"', 'demo' => 'chart-variant-bar', 'code' => '<VibeChart config={{ type: "bar", data }} />'],
                            ['title' => 'type="line"', 'demo' => 'chart-variant-line', 'code' => '<VibeChart config={{ type: "line", data }} />'],
                            ['title' => 'type="doughnut"', 'demo' => 'chart-variant-doughnut', 'code' => '<VibeChart config={{ type: "doughnut", data }} />'],
                        ],
                    ],
                    [
                        'id' => 'dataset-switching',
                        'titleKey' => 'components.chart.sections.dataset.title',
                        'descKey' => 'components.chart.sections.dataset.desc',
                        'demo' => 'chart-dataset',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, VibeChart } from 'vibeui';

export function SwitchingChart() {
  const [kind, setKind] = useState<'bar' | 'line'>('bar');
  return (
    <div className="space-y-4">
      <Button size="xs" variant="secondary" onClick={() => setKind((k) => (k === 'bar' ? 'line' : 'bar'))}>
        Switch Type ({kind})
      </Button>
      <VibeChart
        height={240}
        config={{
          type: kind,
          data: { labels: ['Q1', 'Q2', 'Q3', 'Q4'], datasets: [{ label: 'ARR', data: [42, 68, 91, 128] }] },
        }}
      />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['config', 'ChartConfiguration<TType>', 'required', 'Standard Chart.js v4 configuration cloned and automatically themed with Vibe OKLCH palette.'],
                    ['height', 'number | string', '280', 'Responsive canvas wrapper height (`px` or CSS unit string).'],
                    ['loading', 'boolean', 'false', 'Renders fallback or animated rounded-xl skeleton shimmer before chart data mounts.'],
                    ['ariaLabel', 'string', "'Interactive chart'", 'Accessible `<canvas role="img">` description for screen readers.'],
                    ['fallback / className', 'ReactNode / string', '—', 'Custom loading skeleton node and outer container Tailwind classes.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'chart-theme-helpers',
                        'titleKey' => 'components.chart.propGroups.theme.title',
                        'descKey' => 'components.chart.propGroups.theme.desc',
                        'headers' => ['Helper', 'Signature', 'Notes'],
                        'items' => [
                            ['applyVibeChartTheme', '(config, containerEl?) => ChartConfiguration', 'Resolves live CSS colors, grid lines, legend contrast, and tooltip backgrounds automatically.'],
                            ['getDefaultChartPalette', '(el?) => string[]', 'Extracts OKLCH Vibe chart palette CSS tokens for multi-series datasets.'],
                            ['resolveVibeColor / isVibeDarkActive', 'Helpers', 'SSR-safe helpers reading current resolved light/dark theme surface tokens.'],
                        ],
                    ],
                ],
            ],
        ];
    }
}
