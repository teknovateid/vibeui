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
                'secondaryBadge' => '<Dropdown>',
                'installSlug' => 'dropdown',
                'heroPreview' => [
                    'demo' => 'dropdown-overview',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { Badge, Dropdown, DropdownItem, DropdownLabel, DropdownMenu, DropdownSeparator, DropdownTrigger } from 'vibeui';

export function DropdownOverview() {
  const [lastAction, setLastAction] = useState('None selected');

  return (
    <div className="flex flex-wrap items-center justify-center gap-4">
      <Dropdown>
        <DropdownTrigger className="inline-flex items-center gap-2 rounded-lg border border-border bg-card px-3.5 py-2 text-sm font-medium text-foreground shadow-xs hover:bg-muted cursor-pointer">
          Workspace Actions <span aria-hidden="true">▾</span>
        </DropdownTrigger>
        <DropdownMenu align="start">
          <DropdownLabel>Release Actions</DropdownLabel>
          <DropdownItem shortcut="⌘D" onClick={() => setLastAction('Deploy to Staging')}>Deploy to Staging</DropdownItem>
          <DropdownItem shortcut="⌘R" onClick={() => setLastAction('Rollback Snapshot')}>Rollback Snapshot</DropdownItem>
          <DropdownSeparator />
          <DropdownItem variant="destructive" onClick={() => setLastAction('Archive Service')}>Archive Service</DropdownItem>
        </DropdownMenu>
      </Dropdown>
      <Badge variant="outline" className="font-mono text-xs">{lastAction}</Badge>
    </div>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.dropdown.usage.desc',
                    'code' => <<<'TSX'
import { Dropdown, DropdownItem, DropdownMenu, DropdownTrigger } from 'vibeui';

export function Example() {
  return (
    <Dropdown>
      <DropdownTrigger className="rounded-lg border px-3 py-1.5 text-sm">Actions ▾</DropdownTrigger>
      <DropdownMenu>
        <DropdownItem>Edit</DropdownItem>
        <DropdownItem variant="destructive">Delete</DropdownItem>
      </DropdownMenu>
    </Dropdown>
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.dropdown.sections.variants.title',
                        'descKey' => 'components.dropdown.sections.variants.desc',
                        'demo' => 'dropdown-variants',
                        'code' => <<<'TSX'
import { Dropdown, DropdownItem, DropdownMenu, DropdownSeparator, DropdownTrigger } from 'vibeui';

export function DropdownDensityVariants() {
  return (
    <div className="flex flex-wrap gap-4">
      {(['default', 'compact'] as const).map((v) => (
        <Dropdown key={v}>
          <DropdownTrigger className="rounded-lg border border-border bg-card px-3 py-1.5 text-xs font-medium capitalize">
            variant="{v}" ▾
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
TSX,
                    ],
                    [
                        'id' => 'controlled',
                        'titleKey' => 'components.dropdown.sections.controlled.title',
                        'descKey' => 'components.dropdown.sections.controlled.desc',
                        'demo' => 'dropdown-controlled',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Dropdown, DropdownItem, DropdownLabel, DropdownMenu, DropdownSeparator, DropdownTrigger } from 'vibeui';

export function DropdownControlled() {
  const [open, setOpen] = useState(false);

  return (
    <div className="flex flex-wrap items-center gap-4">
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
TSX,
                    ],
                ],
                'props' => [
                    ['open', 'boolean', '—', 'components.dropdown.props.open'],
                    ['onOpenChange', '(open: boolean) => void', '—', 'components.dropdown.props.onOpenChange'],
                    ['children', 'ReactNode', 'required', 'components.dropdown.props.children'],
                    ['className', 'string', '—', 'components.dropdown.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'dropdown-subcomponents',
                        'titleKey' => 'components.dropdown.propGroups.subcomponents.title',
                        'descKey' => 'components.dropdown.propGroups.subcomponents.desc',
                        'headersKey' => 'components.dropdown.propGroups.subcomponents.headers',
                        'items' => [
                            ['DropdownMenu.align', "'start' | 'end'", "'start'", 'components.dropdown.propGroups.subcomponents.items.menu_align'],
                            ['DropdownMenu.variant', "'default' | 'compact'", "'default'", 'components.dropdown.propGroups.subcomponents.items.menu_variant'],
                            ['DropdownItem.variant', "'default' | 'destructive'", "'default'", 'components.dropdown.propGroups.subcomponents.items.item_variant'],
                            ['DropdownItem.icon', 'ReactNode', '—', 'components.dropdown.propGroups.subcomponents.items.item_icon'],
                            ['DropdownItem.shortcut', 'string', '—', 'components.dropdown.propGroups.subcomponents.items.item_shortcut'],
                            ['DropdownTrigger', 'ButtonHTMLAttributes<HTMLButtonElement>', 'required', 'components.dropdown.propGroups.subcomponents.items.trigger'],
                            ['DropdownLabel', 'HTMLAttributes<HTMLDivElement>', '—', 'components.dropdown.propGroups.subcomponents.items.label'],
                            ['DropdownSeparator', '{ className?: string }', '—', 'components.dropdown.propGroups.subcomponents.items.separator'],
                        ],
                    ],
                ],
            ],

            'context' => [
                'route' => 'docs.react.context.index',
                'groupKey' => 'data_nav',
                'secondaryBadge' => '<ContextMenu>',
                'installSlug' => 'context',
                'heroPreview' => [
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
        <ContextMenuLabel>Node Commands</ContextMenuLabel>
        <ContextMenuItem shortcut="⌘C">Copy URL</ContextMenuItem>
        <ContextMenuItem shortcut="⌘E">Inspect Node</ContextMenuItem>
        <ContextMenuSeparator />
        <ContextMenuItem variant="destructive">Drain Node</ContextMenuItem>
      </ContextMenuContent>
    </ContextMenu>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.context.usage.desc',
                    'code' => <<<'TSX'
import { ContextMenu, ContextMenuContent, ContextMenuItem, ContextMenuTrigger } from 'vibeui';

export function Example() {
  return (
    <ContextMenu>
      <ContextMenuTrigger className="rounded-lg border p-4">Right-click target</ContextMenuTrigger>
      <ContextMenuContent>
        <ContextMenuItem>Copy Link</ContextMenuItem>
      </ContextMenuContent>
    </ContextMenu>
  );
}
TSX,
                ],
                'sections' => [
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
                    [
                        'id' => 'datatable-integration',
                        'titleKey' => 'components.context.sections.datatable.title',
                        'descKey' => 'components.context.sections.datatable.desc',
                        'center' => false,
                        'demo' => 'datatable-context-menu',
                        'code' => <<<'TSX'
import { DataTable, type DataTableColumn } from 'vibeui';

export function UsersContextMenuTable({ users }: { users: User[] }) {
  return (
    <DataTable
      rows={users}
      columns={columns}
      contextMenuWidth="56"
      contextMenuItems={(row) => [
        { type: 'label', label: row.name },
        { type: 'separator' },
        { type: 'item', label: 'Edit User', onSelect: (r) => openEditor(r) },
        { type: 'item', label: 'Open Profile URL', href: `/users/${row.username}` },
        { type: 'separator' },
        { type: 'item', label: 'Delete User', destructive: true, confirm: `Delete ${row.name}?`, onSelect: (r) => removeUser(r.id) },
      ]}
    />
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['children', 'ReactNode', 'required', 'components.context.props.children'],
                    ['className', 'string', '—', 'components.context.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'context-subcomponents',
                        'titleKey' => 'components.context.propGroups.subcomponents.title',
                        'descKey' => 'components.context.propGroups.subcomponents.desc',
                        'items' => [
                            ['ContextMenuTrigger', 'HTMLAttributes<HTMLDivElement>', '—', 'components.context.propGroups.subcomponents.items.trigger'],
                            ['ContextMenuContent', 'HTMLAttributes<HTMLDivElement>', '—', 'components.context.propGroups.subcomponents.items.content'],
                            ['ContextMenuItem', 'DropdownItemProps', '—', 'components.context.propGroups.subcomponents.items.item'],
                            ['ContextMenuLabel', 'HTMLAttributes<HTMLDivElement>', '—', 'components.context.propGroups.subcomponents.items.label'],
                            ['ContextMenuSeparator', '{ className?: string }', '—', 'components.context.propGroups.subcomponents.items.separator'],
                        ],
                    ],
                ],
            ],

            'modal' => [
                'route' => 'docs.react.modal.index',
                'groupKey' => 'data_nav',
                'secondaryBadge' => '<Modal>',
                'installSlug' => 'modal',
                'heroPreview' => [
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
                'usage' => [
                    'descKey' => 'components.modal.usage.desc',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Modal } from 'vibeui';

export function Example() {
  const [open, setOpen] = useState(false);

  return (
    <>
      <Button variant="secondary" onClick={() => setOpen(true)}>Open Modal</Button>
      <Modal open={open} onOpenChange={setOpen} title="Settings">
        Dialog content rendered in the native Top Layer.
      </Modal>
    </>
  );
}
TSX,
                ],
                'sections' => [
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
                    ['id', 'string', 'React.useId()', 'components.modal.props.id'],
                    ['open', 'boolean', 'required', 'components.modal.props.open'],
                    ['onOpenChange', '(open: boolean) => void', 'required', 'components.modal.props.onOpenChange'],
                    ['dismissible', 'boolean', 'true', 'components.modal.props.dismissible'],
                    ['showClose', 'boolean', 'true', 'components.modal.props.showClose'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl' | '3xl' | '4xl' | '5xl' | '6xl' | '7xl' | 'full'", "'2xl'", 'components.modal.props.size'],
                    ['position', "'top' | 'center' | 'bottom'", "'center'", 'components.modal.props.position'],
                    ['variant', "'default' | 'outline' | 'ghost' | 'flat' | 'muted' | 'elevated' | 'container'", "'default'", 'components.modal.props.variant'],
                    ['maxWidth', 'ModalSize', "'2xl'", 'components.modal.props.maxWidth'],
                    ['animation', "'fade-up' | 'pop' | 'bounce' | 'pulse' | 'wobble' | 'shake' | false", "'fade-up'", 'components.modal.props.animation'],
                    ['title', 'ReactNode', '—', 'components.modal.props.title'],
                    ['description', 'ReactNode', '—', 'components.modal.props.description'],
                    ['footer', 'ReactNode', '—', 'components.modal.props.footer'],
                    ['className', 'string', '—', 'components.modal.props.className'],
                    ['children', 'ReactNode', '—', 'components.modal.props.children'],
                ],
                'propGroups' => [
                    [
                        'id' => 'modal-subcomponents',
                        'titleKey' => 'components.modal.propGroups.subcomponents.title',
                        'descKey' => 'components.modal.propGroups.subcomponents.desc',
                        'headersKey' => 'components.modal.propGroups.subcomponents.headers',
                        'items' => [
                            ['ModalHeader', 'HTMLAttributes<HTMLDivElement>', 'components.modal.propGroups.subcomponents.items.ModalHeader'],
                            ['ModalFooter', 'HTMLAttributes<HTMLDivElement>', 'components.modal.propGroups.subcomponents.items.ModalFooter'],
                            ['ModalTitle', 'HTMLAttributes<HTMLHeadingElement>', 'components.modal.propGroups.subcomponents.items.ModalTitle'],
                            ['ModalDescription', 'HTMLAttributes<HTMLParagraphElement>', 'components.modal.propGroups.subcomponents.items.ModalDescription'],
                            ['ModalContent', 'HTMLAttributes<HTMLDivElement>', 'components.modal.propGroups.subcomponents.items.ModalContent'],
                            ['ModalClose', 'ButtonHTMLAttributes<HTMLButtonElement>', 'components.modal.propGroups.subcomponents.items.ModalClose'],
                            ['useDialogController', '({ open, onOpenChange, dismissible })', 'components.modal.propGroups.subcomponents.items.useDialogController'],
                        ],
                    ],
                ],
            ],

            'sheet' => [
                'route' => 'docs.react.sheet.index',
                'groupKey' => 'data_nav',
                'secondaryBadge' => '<Sheet>',
                'installSlug' => 'sheet',
                'heroPreview' => [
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
                'usage' => [
                    'descKey' => 'components.sheet.usage.desc',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Sheet } from 'vibeui';

export function Example() {
  const [open, setOpen] = useState(false);

  return (
    <>
      <Button variant="secondary" onClick={() => setOpen(true)}>Filters</Button>
      <Sheet open={open} onOpenChange={setOpen} position="right" title="Filter Records">
        Drawer body content.
      </Sheet>
    </>
  );
}
TSX,
                ],
                'sections' => [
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
                    ['id', 'string', 'React.useId()', 'components.sheet.props.id'],
                    ['open', 'boolean', 'required', 'components.sheet.props.open'],
                    ['onOpenChange', '(open: boolean) => void', 'required', 'components.sheet.props.onOpenChange'],
                    ['position', "'right' | 'left' | 'top' | 'bottom'", "'right'", 'components.sheet.props.position'],
                    ['size', "'sm' | 'md' | 'lg' | 'xl' | '2xl' | 'full' | number", "'md'", 'components.sheet.props.size'],
                    ['variant', "'default' | 'card' | 'muted' | 'sidebar'", "'default'", 'components.sheet.props.variant'],
                    ['dismissible', 'boolean', 'true', 'components.sheet.props.dismissible'],
                    ['showClose', 'boolean', 'true', 'components.sheet.props.showClose'],
                    ['title', 'ReactNode', '—', 'components.sheet.props.title'],
                    ['description', 'ReactNode', '—', 'components.sheet.props.description'],
                    ['footer', 'ReactNode', '—', 'components.sheet.props.footer'],
                    ['className', 'string', '—', 'components.sheet.props.className'],
                    ['children', 'ReactNode', '—', 'components.sheet.props.children'],
                ],
            ],

            'tabs' => [
                'route' => 'docs.react.tabs.index',
                'groupKey' => 'data_nav',
                'secondaryBadge' => '<Tabs>',
                'installSlug' => 'tabs',
                'heroPreview' => [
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
                'usage' => [
                    'descKey' => 'components.tabs.usage.desc',
                    'code' => <<<'TSX'
import { Tabs, TabsList, TabsPanel, TabsPanels, TabsTrigger } from 'vibeui';

export function Example() {
  return (
    <Tabs defaultValue="overview">
      <TabsList>
        <TabsTrigger value="overview">Overview</TabsTrigger>
        <TabsTrigger value="logs">Logs</TabsTrigger>
      </TabsList>
      <TabsPanels>
        <TabsPanel value="overview">Service health summary.</TabsPanel>
        <TabsPanel value="logs">Recent request logs.</TabsPanel>
      </TabsPanels>
    </Tabs>
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.tabs.sections.variants.title',
                        'descKey' => 'components.tabs.sections.variants.desc',
                        'previews' => [
                            ['title' => 'variant="pill"', 'demo' => 'tabs-variant-pill', 'code' => '<Tabs variant="pill" defaultValue="1"><TabsList><TabsTrigger value="1">Overview</TabsTrigger><TabsTrigger value="2">Logs</TabsTrigger></TabsList><TabsPanels><TabsPanel value="1">Summary panel</TabsPanel><TabsPanel value="2">Audit stream</TabsPanel></TabsPanels></Tabs>'],
                            ['title' => 'variant="underline"', 'demo' => 'tabs-variant-underline', 'code' => '<Tabs variant="underline" defaultValue="1"><TabsList><TabsTrigger value="1">Overview</TabsTrigger><TabsTrigger value="2">Logs</TabsTrigger></TabsList><TabsPanels><TabsPanel value="1">Summary panel</TabsPanel><TabsPanel value="2">Audit stream</TabsPanel></TabsPanels></Tabs>'],
                            ['title' => 'variant="button"', 'demo' => 'tabs-variant-button', 'code' => '<Tabs variant="button" defaultValue="1"><TabsList><TabsTrigger value="1">Overview</TabsTrigger><TabsTrigger value="2">Logs</TabsTrigger></TabsList><TabsPanels><TabsPanel value="1">Summary panel</TabsPanel><TabsPanel value="2">Audit stream</TabsPanel></TabsPanels></Tabs>'],
                            ['title' => 'variant="sidebar"', 'demo' => 'tabs-variant-sidebar', 'code' => '<Tabs variant="sidebar" defaultValue="1"><TabsList><TabsTrigger value="1">Overview</TabsTrigger><TabsTrigger value="2">Logs</TabsTrigger></TabsList><TabsPanels><TabsPanel value="1">Summary panel</TabsPanel><TabsPanel value="2">Audit stream</TabsPanel></TabsPanels></Tabs>'],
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
                    ['value', 'string', '—', 'components.tabs.props.value'],
                    ['defaultValue', 'string', "''", 'components.tabs.props.defaultValue'],
                    ['onValueChange', '(value: string) => void', '—', 'components.tabs.props.onValueChange'],
                    ['variant', "'pill' | 'underline' | 'button' | 'sidebar'", "'pill'", 'components.tabs.props.variant'],
                    ['layout', "'rows' | 'cols'", "'rows'", 'components.tabs.props.layout'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.tabs.props.size'],
                    ['fitted', 'boolean', 'false', 'components.tabs.props.fitted'],
                    ['className', 'string', '—', 'components.tabs.props.className'],
                    ['children', 'ReactNode', '—', 'components.tabs.props.children'],
                ],
                'propGroups' => [
                    [
                        'id' => 'tabs-subcomponents',
                        'titleKey' => 'components.tabs.propGroups.subcomponents.title',
                        'descKey' => 'components.tabs.propGroups.subcomponents.desc',
                        'headersKey' => 'components.tabs.propGroups.subcomponents.headers',
                        'items' => [
                            ['TabsList', 'HTMLAttributes<HTMLDivElement>', 'components.tabs.propGroups.subcomponents.items.TabsList'],
                            ['TabsTrigger', '{ value, icon?, badge?, badgeVariant?, disabled? }', 'components.tabs.propGroups.subcomponents.items.TabsTrigger'],
                            ['TabsPanels', 'HTMLAttributes<HTMLDivElement>', 'components.tabs.propGroups.subcomponents.items.TabsPanels'],
                            ['TabsPanel', '{ value: string }', 'components.tabs.propGroups.subcomponents.items.TabsPanel'],
                        ],
                    ],
                ],
            ],

            'accordion' => [
                'route' => 'docs.react.accordion.index',
                'groupKey' => 'data_nav',
                'secondaryBadge' => '<Accordion>',
                'installSlug' => 'accordion',
                'heroPreview' => [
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
                'usage' => [
                    'descKey' => 'components.accordion.usage.desc',
                    'code' => <<<'TSX'
import { Accordion, AccordionItem } from 'vibeui';

export function Example() {
  return (
    <Accordion>
      <AccordionItem title="Billing FAQ" defaultOpen>Invoices reset on the 1st of each month.</AccordionItem>
      <AccordionItem title="Cancel anytime">Downgrade or cancel anytime inside settings.</AccordionItem>
    </Accordion>
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.accordion.sections.variants.title',
                        'descKey' => 'components.accordion.sections.variants.desc',
                        'previews' => [
                            ['title' => 'variant="default"', 'demo' => 'accordion-variant-default', 'code' => '<Accordion variant="default"><AccordionItem title="Default Accordion" defaultOpen>Standard panel content.</AccordionItem></Accordion>'],
                            ['title' => 'variant="separated"', 'demo' => 'accordion-variant-separated', 'code' => '<Accordion variant="separated"><AccordionItem title="Separated Item" defaultOpen>Detached bordered panel.</AccordionItem></Accordion>'],
                            ['title' => 'variant="card"', 'demo' => 'accordion-variant-card', 'code' => '<Accordion variant="card"><AccordionItem title="Card Variant" defaultOpen>Elevated active highlight card.</AccordionItem></Accordion>'],
                            ['title' => 'variant="flush"', 'demo' => 'accordion-variant-flush', 'code' => '<Accordion variant="flush"><AccordionItem title="Flush Variant" defaultOpen>Clean horizontal dividers only.</AccordionItem></Accordion>'],
                            ['title' => 'variant="filled"', 'demo' => 'accordion-variant-filled', 'code' => '<Accordion variant="filled"><AccordionItem title="Filled Variant" defaultOpen>Subtle muted card fill.</AccordionItem></Accordion>'],
                            ['title' => 'variant="muted"', 'demo' => 'accordion-variant-muted', 'code' => '<Accordion variant="muted"><AccordionItem title="Muted Variant" defaultOpen>Soft background container.</AccordionItem></Accordion>'],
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
                    ['type', "'single' | 'multiple'", "'single'", 'components.accordion.props.type'],
                    ['value', 'string | string[]', '—', 'components.accordion.props.value'],
                    ['defaultValue', 'string | string[]', '—', 'components.accordion.props.defaultValue'],
                    ['onValueChange', '(value: string | string[]) => void', '—', 'components.accordion.props.onValueChange'],
                    ['collapsible', 'boolean', 'true', 'components.accordion.props.collapsible'],
                    ['headingLevel', "'h2' | 'h3' | 'h4' | 'div'", "'h3'", 'components.accordion.props.headingLevel'],
                    ['variant', "'default' | 'separated' | 'card' | 'flush' | 'filled' | 'muted'", "'default'", 'components.accordion.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.accordion.props.size'],
                    ['chevron', 'boolean', 'true', 'components.accordion.props.chevron'],
                    ['chevronPosition', "'left' | 'right'", "'right'", 'components.accordion.props.chevronPosition'],
                    ['className', 'string', '—', 'components.accordion.props.className'],
                    ['children', 'ReactNode', '—', 'components.accordion.props.children'],
                ],
                'propGroups' => [
                    [
                        'id' => 'accordion-item-props',
                        'titleKey' => 'components.accordion.propGroups.item.title',
                        'descKey' => 'components.accordion.propGroups.item.desc',
                        'items' => [
                            ['value', 'string', '—', 'components.accordion.propGroups.item.props.value'],
                            ['title', 'ReactNode', 'required', 'components.accordion.propGroups.item.props.title'],
                            ['subtitle', 'ReactNode', '—', 'components.accordion.propGroups.item.props.subtitle'],
                            ['icon', 'ReactNode', '—', 'components.accordion.propGroups.item.props.icon'],
                            ['badge', 'ReactNode', '—', 'components.accordion.propGroups.item.props.badge'],
                            ['badgeVariant', "'default' | 'secondary' | 'outline' | 'destructive'", "'secondary'", 'components.accordion.propGroups.item.props.badgeVariant'],
                            ['defaultOpen', 'boolean', 'false', 'components.accordion.propGroups.item.props.defaultOpen'],
                            ['disabled', 'boolean', 'false', 'components.accordion.propGroups.item.props.disabled'],
                            ['children', 'ReactNode', 'required', 'components.accordion.propGroups.item.props.children'],
                            ['className', 'string', '—', 'components.accordion.propGroups.item.props.className'],
                        ],
                    ],
                ],
            ],

            'stepper' => [
                'route' => 'docs.react.stepper.index',
                'groupKey' => 'data_nav',
                'secondaryBadge' => '<Stepper>',
                'installSlug' => 'stepper',
                'heroPreview' => [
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
                'usage' => [
                    'descKey' => 'components.stepper.usage.desc',
                    'code' => <<<'TSX'
import { Stepper } from 'vibeui';

export function Example() {
  return (
    <Stepper
      defaultStep={1}
      steps={[
        { title: 'Draft' },
        { title: 'Review' },
        { title: 'Published' },
      ]}
    />
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.stepper.sections.variants.title',
                        'descKey' => 'components.stepper.sections.variants.desc',
                        'previews' => [
                            ['title' => 'variant="default"', 'demo' => 'stepper-variant-default', 'code' => '<Stepper variant="default" steps={[{ title: \'Account\' }, { title: \'Billing\' }, { title: \'Launch\' }]} defaultStep={1} />'],
                            ['title' => 'variant="dots"', 'demo' => 'stepper-variant-dots', 'code' => '<Stepper variant="dots" steps={[{ title: \'Account\' }, { title: \'Billing\' }, { title: \'Launch\' }]} defaultStep={1} />'],
                            ['title' => 'variant="progress"', 'demo' => 'stepper-variant-progress', 'code' => '<Stepper variant="progress" steps={[{ title: \'Account\' }, { title: \'Billing\' }, { title: \'Launch\' }]} defaultStep={1} />'],
                            ['title' => 'variant="cards"', 'demo' => 'stepper-variant-cards', 'code' => '<Stepper variant="cards" steps={[{ title: \'Account\' }, { title: \'Billing\' }, { title: \'Launch\' }]} defaultStep={1} />'],
                            ['title' => 'variant="pill"', 'demo' => 'stepper-variant-pill', 'code' => '<Stepper variant="pill" steps={[{ title: \'Account\' }, { title: \'Billing\' }, { title: \'Launch\' }]} defaultStep={1} />'],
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
                    ['steps', 'StepperStepItem[]', 'required', 'components.stepper.props.steps'],
                    ['step', 'number', '—', 'components.stepper.props.step'],
                    ['defaultStep', 'number', '0', 'components.stepper.props.defaultStep'],
                    ['onStepChange', '(step: number) => void', '—', 'components.stepper.props.onStepChange'],
                    ['variant', "'default' | 'dots' | 'progress' | 'cards' | 'pill'", "'default'", 'components.stepper.props.variant'],
                    ['size', "'sm' | 'md' | 'lg'", "'md'", 'components.stepper.props.size'],
                    ['orientation', "'horizontal' | 'vertical'", "'horizontal'", 'components.stepper.props.orientation'],
                    ['clickable', 'boolean', 'true', 'components.stepper.props.clickable'],
                    ['linear', 'boolean', 'false', 'components.stepper.props.linear'],
                    ['className', 'string', '—', 'components.stepper.props.className'],
                ],
            ],

            'slider' => [
                'route' => 'docs.react.slider.index',
                'groupKey' => 'data_nav',
                'secondaryBadge' => '<Slider>',
                'installSlug' => 'slider',
                'heroPreview' => [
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
                'usage' => [
                    'descKey' => 'components.slider.usage.desc',
                    'code' => <<<'TSX'
import { Slider } from 'vibeui';

export function Example() {
  return (
    <Slider cols={2} gap="md">
      <div className="p-6 border rounded-xl">Slide A</div>
      <div className="p-6 border rounded-xl">Slide B</div>
    </Slider>
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.slider.sections.variants.title',
                        'descKey' => 'components.slider.sections.variants.desc',
                        'previews' => [
                            ['title' => 'variant="default"', 'demo' => 'slider-variant-default', 'code' => '<Slider variant="default"><div className="p-6">Slide 1</div><div className="p-6">Slide 2</div></Slider>'],
                            ['title' => 'variant="card"', 'demo' => 'slider-variant-card', 'code' => '<Slider variant="card"><div className="p-6">Slide 1</div><div className="p-6">Slide 2</div></Slider>'],
                            ['title' => 'variant="flush"', 'demo' => 'slider-variant-flush', 'code' => '<Slider variant="flush"><div className="p-6">Slide 1</div><div className="p-6">Slide 2</div></Slider>'],
                            ['title' => 'variant="elevated"', 'demo' => 'slider-variant-elevated', 'code' => '<Slider variant="elevated"><div className="p-6">Slide 1</div><div className="p-6">Slide 2</div></Slider>'],
                            ['title' => 'variant="muted"', 'demo' => 'slider-variant-muted', 'code' => '<Slider variant="muted"><div className="p-6">Slide 1</div><div className="p-6">Slide 2</div></Slider>'],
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
                    ['label', 'string', "'Carousel showcase'", 'components.slider.props.label'],
                    ['cols', '1 | 2 | 3 | 4', '1', 'components.slider.props.cols'],
                    ['gap', "'none' | 'xs' | 'sm' | 'md' | 'lg'", "'md'", 'components.slider.props.gap'],
                    ['variant', "'default' | 'card' | 'flush' | 'elevated' | 'muted'", "'default'", 'components.slider.props.variant'],
                    ['loop', 'boolean', 'true', 'components.slider.props.loop'],
                    ['autoplay', 'boolean | number', 'false', 'components.slider.props.autoplay'],
                    ['controls', "boolean | 'hover'", 'true', 'components.slider.props.controls'],
                    ['markers', 'boolean', 'true', 'components.slider.props.markers'],
                    ['children', 'ReactNode', 'required', 'components.slider.props.children'],
                    ['className', 'string', '—', 'components.slider.props.className'],
                ],
            ],

            'image' => [
                'route' => 'docs.react.image.index',
                'groupKey' => 'data_nav',
                'secondaryBadge' => '<VibeImage>',
                'installSlug' => 'image',
                'heroPreview' => [
                    'demo' => 'image-overview',
                    'code' => <<<'TSX'
import { VibeImage } from 'vibeui';

export function ImageOverview() {
  return <VibeImage src="/preview.jpg" aspectRatio="video" zoom caption="Click image to inspect fullscreen" />;
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.image.usage.desc',
                    'code' => <<<'TSX'
import { VibeImage } from 'vibeui';

export function Example() {
  return <VibeImage src="/cover.jpg" alt="Product cover" aspectRatio="video" zoom />;
}
TSX,
                ],
                'sections' => [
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
                    ['src', 'string', '—', 'components.image.props.src'],
                    ['alt', 'string', "''", 'components.image.props.alt'],
                    ['aspectRatio', "'auto' | 'square' | 'video' | 'portrait'", "'auto'", 'components.image.props.aspectRatio'],
                    ['zoom', 'boolean', 'false', 'components.image.props.zoom'],
                    ['skeleton', 'boolean', 'true', 'components.image.props.skeleton'],
                    ['fallback', 'string', 'Built-in SVG data URI', 'components.image.props.fallback'],
                    ['caption', 'ReactNode', '—', 'components.image.props.caption'],
                    ['wrapperClassName', 'string', '—', 'components.image.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.image.props.className'],
                ],
            ],

            'alert' => [
                'route' => 'docs.react.alert.index',
                'groupKey' => 'data_nav',
                'secondaryBadge' => '<AlertProvider>',
                'installSlug' => 'alert',
                'heroPreview' => [
                    'demo' => 'alert-overview',
                    'code' => <<<'TSX'
import { Button, useVibeAlert, useVibeToast } from 'vibeui';

export function AlertOverview() {
  const { alert, confirm } = useVibeAlert();
  const toast = useVibeToast();

  return (
    <div className="flex flex-wrap items-center gap-3">
      <Button
        variant="primary"
        onClick={() =>
          void alert({
            type: 'success',
            title: 'Changes Published',
            message: 'Your workspace settings are live with centered ambient glow, blur, and built-in audio.',
          })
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
          }).then((ok) => ok && toast.success('Project archived successfully.'))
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
          })
        }
      >
        Corner Notice
      </Button>
    </div>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.alert.usage.desc',
                    'codeTitle' => 'app/layouts/AppLayout.tsx',
                    'code' => <<<'TSX'
import { AlertProvider, ToastProvider, AlertBanner } from 'vibeui';

export function AppLayout({ children }: { children: React.ReactNode }) {
  return (
    <ToastProvider>
      {/* Default: center position, blur active (with ambient glow), built-in MP3 sounds (/vibe/sounds/alert-*.mp3) */}
      <AlertProvider>
        <AlertBanner variant="info" title="Inline Callout">
          Inline status banners work anywhere inside your JSX tree.
        </AlertBanner>
        {children}
      </AlertProvider>
    </ToastProvider>
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'types',
                        'titleKey' => 'components.alert.sections.types.title',
                        'descKey' => 'components.alert.sections.types.desc',
                        'demo' => 'alert-types',
                        'code' => <<<'TSX'
import { Button, useVibeAlert } from 'vibeui';

export function SemanticAlertTypes() {
  const { info, success, warning, error } = useVibeAlert();

  return (
    <div className="flex flex-wrap gap-3">
      <Button variant="info" onClick={() => void info('Version 2.4 updates deployed cleanly.', 'System Update')}>
        Info Alert
      </Button>
      <Button variant="success" onClick={() => void success('Your order payment has been verified.', 'Transaction Completed')}>
        Success Alert
      </Button>
      <Button variant="warning" onClick={() => void warning('Your current plan will expire in 3 days.', 'Subscription Warning')}>
        Warning Alert
      </Button>
      <Button variant="destructive" onClick={() => void error('The credentials provided do not match.', 'Authentication Failed')}>
        Error Alert
      </Button>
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
          destructive: true,
        });
        if (ok) await alert({ type: 'success', title: 'Deleted', message: 'Cleanup complete.' });
      }}
    >
      Trigger Destructive Confirm
    </Button>
  );
}
TSX,
                    ],
                    [
                        'id' => 'blur',
                        'titleKey' => 'components.alert.sections.blur.title',
                        'descKey' => 'components.alert.sections.blur.desc',
                        'demo' => 'alert-blur',
                        'callout' => [
                            'variant' => 'info',
                            'bodyKey' => 'components.alert.sections.blur.note',
                        ],
                        'code' => <<<'TSX'
// 1. Intense centered blur + colored ambient halo
alert({ type: 'error', blur: 'lg', title: 'Centered Ambient Glow', message: 'Frosted backdrop blur matching the tone.' });

// 2. Non-blocking without blur or halo
alert({ type: 'info', blur: false, title: 'Without Backdrop Blur', message: 'Keeps background UI interactive.' });

// 3. Dimmed scrim without Gaussian blur
alert({ type: 'warning', blur: 'none', blocking: true, title: 'Dimmed Scrim', message: 'Dark backdrop overlay without blur.' });

// 4. Non-centered alert with subtle ambient edge
alert({ type: 'success', position: 'top-right', blur: 'md', title: 'Top-Right Subtle Ambient', message: 'Corner edge glow.' });
TSX,
                    ],
                    [
                        'id' => 'sound-timeout',
                        'titleKey' => 'components.alert.sections.sound_timeout.title',
                        'descKey' => 'components.alert.sections.sound_timeout.desc',
                        'demo' => 'alert-sound-timeout',
                        'callout' => [
                            'variant' => 'info',
                            'bodyKey' => 'components.alert.sections.sound_timeout.note',
                        ],
                        'code' => <<<'TSX'
// 1. Default built-in MP3 sound (/vibe/sounds/alert-toast-success.mp3, auto Web Audio fallback if absent)
alert({ type: 'success', title: 'Built-in Audio', message: 'Plays built-in MP3 feedback by default.' });

// 2. Built-in Web Audio synthesis preset ('chime', 'pop', or 'beep')
alert({ type: 'success', sound: 'chime', title: 'Chime Preset', message: 'Synthesized directly via Web Audio API.' });

// 3. Custom WAV / MP3 asset URL
alert({ type: 'info', sound: '/vibe/sounds/mixkit-software-interface-remove-2576.wav', title: 'Custom Audio URL', message: 'Custom asset playback.' });

// 4. Silenced cleanly & custom auto-dismiss timeout
alert({ type: 'success', sound: false, title: 'Muted Alert', message: 'Silenced cleanly via sound: false.' });
alert({ type: 'warning', timeout: 3000, title: 'Auto-Dismiss (3s)', message: 'Pauses countdown while hovered.' });
TSX,
                    ],
                    [
                        'id' => 'positions',
                        'titleKey' => 'components.alert.sections.positions.title',
                        'descKey' => 'components.alert.sections.positions.desc',
                        'demo' => 'alert-positions',
                        'code' => <<<'TSX'
// 7 screen anchors: 'center' | 'top-center' | 'bottom-center' | 'top-left' | 'top-right' | 'bottom-left' | 'bottom-right'
alert({ position: 'top-right', type: 'info', message: 'Anchored at top-right.' });

// Align body ('start' | 'center' | 'end') & supply custom bare SVG icon
alert({
  type: 'success',
  align: 'start',
  icon: <svg className="size-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5">...</svg>,
  title: 'Deployment Ready',
  message: 'Custom SVG icons inherit semantic alert color cleanly.',
});
TSX,
                    ],
                    [
                        'id' => 'buttons',
                        'titleKey' => 'components.alert.sections.buttons.title',
                        'descKey' => 'components.alert.sections.buttons.desc',
                        'demo' => 'alert-buttons',
                        'code' => <<<'TSX'
// Horizontal row vs stacked touch-friendly vertical buttons
alert({
  type: 'info',
  title: 'Choose Verification Method',
  message: 'Action buttons stack vertically.',
  buttonLayout: 'col',
  showCancel: true,
  confirmText: 'Action 1',
  cancelText: 'Action 2',
});

// Prevent backdrop / Esc dismissal with shake feedback
alert({ type: 'warning', closeOnOutside: false, timeout: false, title: 'Action Required', message: 'Click Confirm to continue.' });
TSX,
                    ],
                    [
                        'id' => 'animation',
                        'titleKey' => 'components.alert.sections.animation.title',
                        'descKey' => 'components.alert.sections.animation.desc',
                        'demo' => 'alert-animation',
                        'code' => <<<'TSX'
alert({ type: 'error', animation: 'shake', title: 'Validation Failed!', message: 'Horizontal shake motion.' });
alert({ type: 'success', animation: 'pop', title: 'Action Successful!', message: 'Elastic pop entrance.' });
alert({ type: 'warning', animation: 'pulse', title: 'Attention Required!', message: 'Soft warning pulse.' });
alert({ type: 'info', animation: 'wobble', title: 'New Tip Available', message: 'Gentle wobble cue.' });
alert({ type: 'success', animation: 'auto', title: 'Auto-Mapped Animation', message: 'Adapts motion by type.' });
TSX,
                    ],
                    [
                        'id' => 'persist',
                        'titleKey' => 'components.alert.sections.persist.title',
                        'descKey' => 'components.alert.sections.persist.desc',
                        'demo' => 'alert-persist',
                        'code' => <<<'TSX'
import { Button, useVibeAlert } from 'vibeui';

export function PersistExample() {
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
TSX,
                    ],
                    [
                        'id' => 'invocation',
                        'titleKey' => 'components.alert.sections.invocation.title',
                        'descKey' => 'components.alert.sections.invocation.desc',
                        'highlights' => [
                            [
                                'captionKey' => 'components.alert.sections.invocation.provider_caption',
                                'titleKey' => 'components.alert.sections.invocation.provider_title',
                                'language' => 'tsx',
                                'code' => <<<'TSX'
import { AlertProvider, DEFAULT_ALERT_SOUNDS } from 'vibeui';

// Default built-in MP3 sounds active; mute globally with sound={false} or set timeout={3000}
<AlertProvider sound={DEFAULT_ALERT_SOUNDS} blur={true}>
  <App />
</AlertProvider>
TSX,
                            ],
                            [
                                'captionKey' => 'components.alert.sections.invocation.hook_caption',
                                'titleKey' => 'components.alert.sections.invocation.hook_title',
                                'language' => 'tsx',
                                'code' => <<<'TSX'
import { useVibeAlert } from 'vibeui';

function UserToolbar() {
  const { alert, confirm, success, error, closeAll } = useVibeAlert();

  async function onArchive() {
    if (await confirm('Archive workspace?')) {
      await success('Workspace archived cleanly.', 'Archived');
    }
  }
}
TSX,
                            ],
                            [
                                'captionKey' => 'components.alert.sections.invocation.inertia_caption',
                                'titleKey' => 'components.alert.sections.invocation.inertia_title',
                                'language' => 'tsx',
                                'code' => <<<'TSX'
import { router } from '@inertiajs/react';
import { useVibeAlert } from 'vibeui';

function DeleteRecordButton({ id }: { id: number }) {
  const { confirm, success } = useVibeAlert();

  async function handleDelete() {
    const ok = await confirm({ title: 'Delete Record?', message: 'This cannot be undone.', destructive: true });
    if (!ok) return;
    router.delete(`/users/${id}`, {
      onSuccess: () => void success('Record deleted.', 'Done'),
    });
  }
}
TSX,
                            ],
                        ],
                    ],
                    [
                        'id' => 'programmatic',
                        'titleKey' => 'components.alert.sections.programmatic.title',
                        'descKey' => 'components.alert.sections.programmatic.desc',
                        'demo' => 'alert-programmatic',
                        'code' => <<<'TSX'
import { Button, useVibeAlert } from 'vibeui';

export function ProgrammaticControls() {
  const { success, error, warning, info, confirm, closeAll } = useVibeAlert();

  return (
    <div className="flex flex-wrap gap-3">
      <Button variant="success" onClick={() => void success('Your data has been saved.', 'Operation Succeeded')}>Success</Button>
      <Button variant="destructive" onClick={() => void error('Failed to process transaction.', 'An Error Occurred')}>Error</Button>
      <Button variant="warning" onClick={() => void warning('Session expires soon.', 'Security Warning')}>Warning</Button>
      <Button variant="info" onClick={() => void info('Maintenance tonight at 00:00.', 'Important Notice')}>Info</Button>
      <Button variant="secondary" onClick={() => void confirm('Proceed with action?')}>Confirm</Button>
      <Button variant="secondary" onClick={() => closeAll()}>Close All</Button>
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
      <AlertBanner variant="info" appearance="accent-left" title="Info">Informational banner</AlertBanner>
      <AlertBanner variant="success" appearance="subtle" title="Success">Migration completed</AlertBanner>
      <AlertBanner variant="warning" appearance="outline" title="Warning">Approaching limit</AlertBanner>
      <AlertBanner variant="error" appearance="solid" title="Error">Webhook failed</AlertBanner>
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
                ],
                'props' => [
                    ['position', "'center' | 'top-center' | 'bottom-center' | 'top-right' | 'top-left' | 'bottom-right' | 'bottom-left'", "'center'", 'components.alert.props.provider_position'],
                    ['align', "'start' | 'center' | 'end'", "'center'", 'components.alert.props.provider_align'],
                    ['timeout', 'number | false', 'false', 'components.alert.props.provider_timeout'],
                    ['sound', 'VibeSoundSetting', 'DEFAULT_ALERT_SOUNDS', 'components.alert.props.provider_sound'],
                    ['blur', "boolean | 'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl' | '3xl' | 'none'", 'true', 'components.alert.props.provider_blur'],
                    ['ambient', 'boolean', 'true', 'components.alert.props.provider_ambient'],
                    ['closeOnOutside', 'boolean', 'Auto (`false` for confirm)', 'components.alert.props.provider_close_outside'],
                    ['persist', 'boolean', 'false', 'components.alert.props.provider_persist'],
                    ['animation', "boolean | 'auto' | 'fade-up' | 'shake' | 'pop' | 'bounce' | 'pulse' | 'wobble'", 'false', 'components.alert.props.provider_animation'],
                    ['children', 'ReactNode', 'required', 'components.alert.props.provider_children'],
                ],
                'propGroups' => [
                    [
                        'id' => 'alert-hook-options',
                        'titleKey' => 'components.alert.propGroups.options.title',
                        'descKey' => 'components.alert.propGroups.options.desc',
                        'items' => [
                            ['type', "'info' | 'success' | 'warning' | 'error' | 'danger' | 'destructive' | 'confirm'", "'info'", 'components.alert.propGroups.options.items.option_type'],
                            ['title', 'string', 'Type fallback', 'components.alert.propGroups.options.items.option_title'],
                            ['message', 'string', 'required', 'components.alert.propGroups.options.items.option_message'],
                            ['icon', 'ReactNode', '—', 'components.alert.propGroups.options.items.option_icon'],
                            ['position', "'center' | 'top-center' | 'bottom-center' | 'top-right' | 'top-left' | 'bottom-right' | 'bottom-left'", 'Inherit', 'components.alert.propGroups.options.items.option_position'],
                            ['align', "'start' | 'center' | 'end'", 'Inherit', 'components.alert.propGroups.options.items.option_align'],
                            ['timeout', 'number | false', 'Inherit', 'components.alert.propGroups.options.items.option_timeout'],
                            ['blocking', 'boolean', 'Auto', 'components.alert.propGroups.options.items.option_blocking'],
                            ['blur', "boolean | 'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl' | '3xl' | 'none'", 'Inherit (`true`)', 'components.alert.propGroups.options.items.option_blur'],
                            ['sound', 'VibeSoundSetting', 'Inherit (MP3 map)', 'components.alert.propGroups.options.items.option_sound'],
                            ['ambient', 'boolean', 'Inherit (`true`)', 'components.alert.propGroups.options.items.option_ambient'],
                            ['confirmText', 'string', "'OK' / 'Confirm'", 'components.alert.propGroups.options.items.option_confirm'],
                            ['cancelText', 'string', "'Cancel'", 'components.alert.propGroups.options.items.option_cancel'],
                            ['confirmButton', 'string | AlertActionConfig', '—', 'components.alert.propGroups.options.items.option_confirm_btn'],
                            ['closeButton', 'string | AlertActionConfig', '—', 'components.alert.propGroups.options.items.option_close_btn'],
                            ['confirmVariant', "'primary' | 'destructive'", "'primary'", 'components.alert.propGroups.options.items.option_confirm_variant'],
                            ['destructive', 'boolean', 'false', 'components.alert.propGroups.options.items.option_destructive'],
                            ['showCancel', 'boolean', "type === 'confirm'", 'components.alert.propGroups.options.items.option_show_cancel'],
                            ['buttonLayout', "'row' | 'col'", 'Auto', 'components.alert.propGroups.options.items.option_button_layout'],
                            ['dismissible', 'boolean', 'true', 'components.alert.propGroups.options.items.option_dismissible'],
                            ['closeOnOutside', 'boolean', 'Auto', 'components.alert.propGroups.options.items.option_close_outside'],
                            ['animation', "boolean | 'auto' | 'fade-up' | 'shake' | 'pop' | 'bounce' | 'pulse' | 'wobble'", 'Inherit (`false`)', 'components.alert.propGroups.options.items.option_animation'],
                            ['id', 'string', 'Auto', 'components.alert.propGroups.options.items.option_id'],
                            ['persist', "boolean | 'session' | string", 'false', 'components.alert.propGroups.options.items.option_persist'],
                        ],
                    ],
                    [
                        'id' => 'alert-hook-methods',
                        'titleKey' => 'components.alert.propGroups.methods.title',
                        'descKey' => 'components.alert.propGroups.methods.desc',
                        'headersKey' => 'components.alert.propGroups.methods.headers',
                        'items' => [
                            ['alert(options | string)', 'Promise<boolean>', 'components.alert.propGroups.methods.items.alert'],
                            ['confirm(options | string)', 'Promise<boolean>', 'components.alert.propGroups.methods.items.confirm'],
                            ['success(msg, title?, opts?)', 'Promise<boolean>', 'components.alert.propGroups.methods.items.success'],
                            ['error(msg, title?, opts?)', 'Promise<boolean>', 'components.alert.propGroups.methods.items.error'],
                            ['warning(msg, title?, opts?)', 'Promise<boolean>', 'components.alert.propGroups.methods.items.warning'],
                            ['info(msg, title?, opts?)', 'Promise<boolean>', 'components.alert.propGroups.methods.items.info'],
                            ['close(id?)', 'void', 'components.alert.propGroups.methods.items.close'],
                            ['closeAll()', 'void', 'components.alert.propGroups.methods.items.closeAll'],
                            ['reset(id?)', 'void', 'components.alert.propGroups.methods.items.reset'],
                            ['resetVibeAlert(id?)', 'void', 'components.alert.propGroups.methods.items.reset_standalone'],
                        ],
                    ],
                    [
                        'id' => 'alert-banner-props',
                        'titleKey' => 'components.alert.propGroups.banner.title',
                        'descKey' => 'components.alert.propGroups.banner.desc',
                        'items' => [
                            ['variant', "'info' | 'success' | 'warning' | 'error' | 'danger' | 'destructive'", "'info'", 'components.alert.props.variant'],
                            ['appearance', "'subtle' | 'outline' | 'solid' | 'accent-left'", "'accent-left'", 'components.alert.props.appearance'],
                            ['size', "'sm' | 'md' | 'lg'", "'md'", 'components.alert.props.size'],
                            ['title', 'string', '—', 'components.alert.props.title'],
                            ['className', 'string', '—', 'components.alert.props.className'],
                            ['children', 'ReactNode', '—', 'components.alert.props.children'],
                        ],
                    ],
                ],
            ],

            'toast' => [
                'route' => 'docs.react.toast.index',
                'groupKey' => 'data_nav',
                'secondaryBadge' => '<ToastProvider>',
                'installSlug' => 'toast',
                'heroPreview' => [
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
                'usage' => [
                    'descKey' => 'components.toast.usage.desc',
                    'code' => <<<'TSX'
import { Button, useVibeToast } from 'vibeui';

export function Example() {
  const toast = useVibeToast();
  return <Button variant="secondary" onClick={() => toast.success('Saved changes')}>Save</Button>;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'options',
                        'titleKey' => 'components.toast.sections.options.title',
                        'descKey' => 'components.toast.sections.options.desc',
                        'demo' => 'toast-options',
                        'highlights' => [
                            [
                                'language' => 'tsx',
                                'titleKey' => 'components.toast.sections.options.highlight_title',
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
                    ['position', "'top-right' | 'top-left' | 'bottom-right' | 'bottom-left' | 'top-center' | 'bottom-center'", "'bottom-right'", 'components.toast.props.position'],
                    ['timeout', 'number', '2800', 'components.toast.props.timeout'],
                    ['max', 'number', '4', 'components.toast.props.max'],
                    ['dedupMs', 'number', '1200', 'components.toast.props.dedupMs'],
                    ['sound', 'VibeSoundSetting', 'true', 'components.toast.props.sound'],
                    ['children', 'ReactNode', 'required', 'components.toast.props.children'],
                ],
                'propGroups' => [
                    [
                        'id' => 'toast-api-hooks',
                        'titleKey' => 'components.toast.propGroups.hooks.title',
                        'descKey' => 'components.toast.propGroups.hooks.desc',
                        'headersKey' => 'components.toast.propGroups.hooks.headers',
                        'items' => [
                            ['useVibeToast()', '{ toast, success, error, warning, info, dismiss }', 'components.toast.propGroups.hooks.items.useVibeToast'],
                            ['ToastInput', '{ id?, type?, title?, message, timeout?, position? }', 'components.toast.propGroups.hooks.items.ToastInput'],
                            ['useInertiaFlashToast(flash)', '(flash?: InertiaFlashPayload | null) => void', 'components.toast.propGroups.hooks.items.useInertiaFlashToast'],
                        ],
                    ],
                ],
            ],

            'table' => [
                'route' => 'docs.react.table.index',
                'groupKey' => 'data_nav',
                'secondaryBadge' => '<Table>',
                'installSlug' => 'table',
                'heroPreview' => [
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
                'usage' => [
                    'descKey' => 'components.table.usage.desc',
                    'code' => <<<'TSX'
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from 'vibeui';

export function Example() {
  return (
    <Table>
      <TableHeader><TableRow><TableHead>User</TableHead><TableHead align="right">Role</TableHead></TableRow></TableHeader>
      <TableBody><TableRow><TableCell>Fahril</TableCell><TableCell align="right">Admin</TableCell></TableRow></TableBody>
    </Table>
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.table.sections.variants.title',
                        'descKey' => 'components.table.sections.variants.desc',
                        'previews' => [
                            ['title' => 'variant="default"', 'demo' => 'table-variant-default', 'code' => '<Table variant="default"><TableHeader><TableRow><TableHead>Name</TableHead><TableHead align="right">Status</TableHead></TableRow></TableHeader><TableBody><TableRow><TableCell>worker-01</TableCell><TableCell align="right">Ready</TableCell></TableRow></TableBody></Table>'],
                            ['title' => 'variant="striped"', 'demo' => 'table-variant-striped', 'code' => '<Table variant="striped"><TableHeader><TableRow><TableHead>Name</TableHead><TableHead align="right">Status</TableHead></TableRow></TableHeader><TableBody><TableRow><TableCell>worker-01</TableCell><TableCell align="right">Ready</TableCell></TableRow></TableBody></Table>'],
                            ['title' => 'variant="bordered"', 'demo' => 'table-variant-bordered', 'code' => '<Table variant="bordered"><TableHeader><TableRow><TableHead>Name</TableHead><TableHead align="right">Status</TableHead></TableRow></TableHeader><TableBody><TableRow><TableCell>worker-01</TableCell><TableCell align="right">Ready</TableCell></TableRow></TableBody></Table>'],
                            ['title' => 'variant="flush"', 'demo' => 'table-variant-flush', 'code' => '<Table variant="flush"><TableHeader><TableRow><TableHead>Name</TableHead><TableHead align="right">Status</TableHead></TableRow></TableHeader><TableBody><TableRow><TableCell>worker-01</TableCell><TableCell align="right">Ready</TableCell></TableRow></TableBody></Table>'],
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
                    ['variant', "'default' | 'striped' | 'bordered' | 'flush'", "'default'", 'components.table.props.variant'],
                    ['dense', 'boolean', 'false', 'components.table.props.dense'],
                    ['hoverable', 'boolean', 'true', 'components.table.props.hoverable'],
                    ['caption', 'ReactNode', '—', 'components.table.props.caption'],
                    ['wrapperClassName', 'string', '—', 'components.table.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.table.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'table-subcomponents',
                        'titleKey' => 'components.table.propGroups.subcomponents.title',
                        'descKey' => 'components.table.propGroups.subcomponents.desc',
                        'headersKey' => 'components.table.propGroups.subcomponents.headers',
                        'items' => [
                            ['TableHeader', 'sticky?: boolean', 'components.table.propGroups.subcomponents.items.TableHeader'],
                            ['TableBody', 'HTMLAttributes<HTMLTableSectionElement>', 'components.table.propGroups.subcomponents.items.TableBody'],
                            ['TableFooter', 'HTMLAttributes<HTMLTableSectionElement>', 'components.table.propGroups.subcomponents.items.TableFooter'],
                            ['TableRow', 'selected?: boolean, clickable?: boolean', 'components.table.propGroups.subcomponents.items.TableRow'],
                            ['TableHead', 'align?, sortable?, sorted?, direction?, onSort?', 'components.table.propGroups.subcomponents.items.TableHead'],
                            ['TableCell', "align?, variant?: 'default' | 'strong' | 'muted', nowrap?", 'components.table.propGroups.subcomponents.items.TableCell'],
                            ['TableEmpty', 'colSpan, title?, description?, icon?, children?', 'components.table.propGroups.subcomponents.items.TableEmpty'],
                            ['TablePagination', 'page, totalPages, onPageChange, totalItems?', 'components.table.propGroups.subcomponents.items.TablePagination'],
                        ],
                    ],
                ],
            ],

            'stat' => [
                'route' => 'docs.react.stat.index',
                'groupKey' => 'data_nav',
                'secondaryBadge' => '<Stat>',
                'installSlug' => 'stat',
                'heroPreview' => [
                    'demo' => 'stat-overview',
                    'code' => <<<'TSX'
import { Stat } from 'vibeui';

export function StatOverview() {
  return <Stat label="Active Tenants" value="1,284" change="+14.2%" trend="up" description="Last 30 days" />;
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.stat.usage.desc',
                    'code' => <<<'TSX'
import { Stat } from 'vibeui';

export function Example() {
  return <Stat label="Revenue" value="$12,480" change="+9.4%" trend="up" />;
}
TSX,
                ],
                'sections' => [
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
                    ['label', 'ReactNode', 'required', 'components.stat.props.label'],
                    ['value', 'ReactNode', 'required', 'components.stat.props.value'],
                    ['change', 'ReactNode', '—', 'components.stat.props.change'],
                    ['trend', "'up' | 'down' | 'neutral'", "'neutral'", 'components.stat.props.trend'],
                    ['description', 'ReactNode', '—', 'components.stat.props.description'],
                    ['icon', 'ReactNode', '—', 'components.stat.props.icon'],
                    ['variant', "'default' | 'outline' | 'flat' | 'elevated'", "'default'", 'components.stat.props.variant'],
                    ['className', 'string', '—', 'components.stat.props.className'],
                ],
            ],

            'highlight' => [
                'route' => 'docs.react.highlight.index',
                'groupKey' => 'data_nav',
                'secondaryBadge' => '<Highlight>',
                'installSlug' => 'highlight',
                'heroPreview' => [
                    'demo' => 'highlight-overview',
                    'code' => <<<'TSX'
import { Highlight } from 'vibeui';

export function HighlightOverview() {
  return <Highlight language="tsx" title="Counter.tsx" lineNumbers code="export const n = 42;" />;
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.highlight.usage.desc',
                    'code' => <<<'TSX'
import { Highlight } from 'vibeui';

export function Example() {
  return <Highlight language="ts" code="const ready: boolean = true;" lineNumbers />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.highlight.sections.variants.title',
                        'descKey' => 'components.highlight.sections.variants.desc',
                        'previews' => [
                            ['title' => 'theme="vibe"', 'demo' => 'highlight-variant-vibe', 'code' => '<Highlight theme="vibe" language="ts" code="const status = \'ready\';" />'],
                            ['title' => 'theme="github-dark"', 'demo' => 'highlight-variant-github-dark', 'code' => '<Highlight theme="github-dark" language="ts" code="const status = \'ready\';" />'],
                            ['title' => 'theme="github-light"', 'demo' => 'highlight-variant-github-light', 'code' => '<Highlight theme="github-light" language="ts" code="const status = \'ready\';" />'],
                            ['title' => 'theme="dracula"', 'demo' => 'highlight-variant-dracula', 'code' => '<Highlight theme="dracula" language="ts" code="const status = \'ready\';" />'],
                            ['title' => 'theme="tokyo-night"', 'demo' => 'highlight-variant-tokyo-night', 'code' => '<Highlight theme="tokyo-night" language="ts" code="const status = \'ready\';" />'],
                            ['title' => 'theme="nord"', 'demo' => 'highlight-variant-nord', 'code' => '<Highlight theme="nord" language="ts" code="const status = \'ready\';" />'],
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
                    ['code', 'string', 'required', 'components.highlight.props.code'],
                    ['language', 'string', "'tsx'", 'components.highlight.props.language'],
                    ['title', 'ReactNode', '—', 'components.highlight.props.title'],
                    ['theme', "'vibe' | 'github-dark' | 'github-light' | 'dracula' | 'tokyo-night' | 'one-dark' | 'monokai' | 'nord'", "'vibe'", 'components.highlight.props.theme'],
                    ['badge', 'boolean', 'true', 'components.highlight.props.badge'],
                    ['lineNumbers', 'boolean', 'false', 'components.highlight.props.lineNumbers'],
                    ['copyable', 'boolean', 'true', 'components.highlight.props.copyable'],
                    ['copyMode', "'label' | 'icon'", "'label'", 'components.highlight.props.copyMode'],
                    ['wrap', 'boolean', 'false', 'components.highlight.props.wrap'],
                    ['maxHeight', 'number | string', '—', 'components.highlight.props.maxHeight'],
                    ['highlighter', '(code: string, language?: string) => string', '—', 'components.highlight.props.highlighter'],
                    ['className', 'string', '—', 'components.highlight.props.className'],
                ],
            ],

            'todo' => [
                'route' => 'docs.react.todo.index',
                'groupKey' => 'data_nav',
                'secondaryBadge' => '<Todo>',
                'installSlug' => 'todo',
                'heroPreview' => [
                    'center' => false,
                    'demo' => 'todo-overview',
                    'code' => <<<'TSX'
import { Todo } from 'vibeui';

export function TodoOverview() {
  return <Todo layout="list" reorderable />;
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.todo.usage.desc',
                    'code' => <<<'TSX'
import { Todo } from 'vibeui';

export function Example() {
  return <Todo defaultItems={[{ id: '1', title: 'Ship v2.0', completed: false, priority: 'high' }]} />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.todo.sections.variants.title',
                        'descKey' => 'components.todo.sections.variants.desc',
                        'center' => false,
                        'previews' => [
                            ['title' => 'layout="list"', 'center' => false, 'demo' => 'todo-variant-list', 'code' => '<Todo layout="list" defaultItems={[{ id: \'1\', title: \'Draft spec\', completed: false }]} />'],
                            ['title' => 'layout="board"', 'center' => false, 'demo' => 'todo-variant-board', 'code' => '<Todo layout="board" defaultItems={[{ id: \'1\', title: \'Draft spec\', completed: false, group: \'Backlog\' }]} />'],
                        ],
                    ],
                    [
                        'id' => 'callbacks',
                        'titleKey' => 'components.todo.sections.callbacks.title',
                        'descKey' => 'components.todo.sections.callbacks.desc',
                        'center' => false,
                        'demo' => 'todo-callbacks',
                        'code' => <<<'TSX'
import { Todo, type TodoTask } from 'vibeui';

const starterTasks: TodoTask[] = [
  { id: '1', title: 'Audit endpoints', completed: false, priority: 'high' },
];

export function BackendSyncedTodo() {
  return (
    <Todo
      reorderable={false}
      defaultItems={starterTasks}
      placeholder="Add deployment checklist item"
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
                    ['items', 'TodoTask[]', '—', 'components.todo.props.items'],
                    ['defaultItems', 'TodoTask[]', '[]', 'components.todo.props.defaultItems'],
                    ['onItemsChange', '(items: TodoTask[]) => void', '—', 'components.todo.props.onItemsChange'],
                    ['layout', "'list' | 'board'", "'list'", 'components.todo.props.layout'],
                    ['reorderable', 'boolean', 'true', 'components.todo.props.reorderable'],
                    ['onAdd', '(title: string, group?: string) => void | Promise<void>', '—', 'components.todo.props.onAdd'],
                    ['onToggle', '(id: string, completed: boolean) => void | Promise<void>', '—', 'components.todo.props.onToggle'],
                    ['onReorder', '(items: TodoTask[]) => void | Promise<void>', '—', 'components.todo.props.onReorder'],
                    ['onDelete', '(id: string) => void | Promise<void>', '—', 'components.todo.props.onDelete'],
                    ['placeholder', 'string', "'Add a new task...'", 'components.todo.props.placeholder'],
                    ['className', 'string', '—', 'components.todo.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'todo-task-shape',
                        'titleKey' => 'components.todo.propGroups.task.title',
                        'descKey' => 'components.todo.propGroups.task.desc',
                        'headersKey' => 'components.todo.propGroups.task.headers',
                        'items' => [
                            ['id', 'string', 'components.todo.propGroups.task.items.id'],
                            ['title', 'string', 'components.todo.propGroups.task.items.title'],
                            ['completed', 'boolean?', 'components.todo.propGroups.task.items.completed'],
                            ['group', 'string?', 'components.todo.propGroups.task.items.group'],
                            ['priority', "'low' | 'medium' | 'high'", 'components.todo.propGroups.task.items.priority'],
                        ],
                    ],
                ],
            ],

            'qrcode' => [
                'route' => 'docs.react.display.qrcode',
                'groupKey' => 'data_nav',
                'secondaryBadge' => '<QrCode>',
                'installSlug' => 'qrcode',
                'heroPreview' => [
                    'demo' => 'qrcode-overview',
                    'code' => <<<'TSX'
import { QrCode } from 'vibeui';

export function QrCodeOverview() {
  return <QrCode value="https://vibeui.dev/docs/react" downloadable copyable label="Documentation" />;
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.qrcode.usage.desc',
                    'code' => <<<'TSX'
import { QrCode } from 'vibeui';

export function Example() {
  return <QrCode value="https://vibeui.dev" level="M" />;
}
TSX,
                ],
                'sections' => [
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
                    ['value', 'string', 'required', 'components.qrcode.props.value'],
                    ['size', 'number', '180', 'components.qrcode.props.size'],
                    ['level', "'L' | 'M' | 'Q' | 'H'", "'M'", 'components.qrcode.props.level'],
                    ['color', 'string', "'#09090b'", 'components.qrcode.props.color'],
                    ['background', 'string', "'#ffffff'", 'components.qrcode.props.background'],
                    ['margin', 'number', '2', 'components.qrcode.props.margin'],
                    ['label', 'ReactNode', '—', 'components.qrcode.props.label'],
                    ['downloadable', 'boolean', 'false', 'components.qrcode.props.downloadable'],
                    ['copyable', 'boolean', 'false', 'components.qrcode.props.copyable'],
                    ['className', 'string', '—', 'components.qrcode.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'qrcode-engine',
                        'titleKey' => 'components.qrcode.propGroups.engine.title',
                        'descKey' => 'components.qrcode.propGroups.engine.desc',
                        'headersKey' => 'components.qrcode.propGroups.engine.headers',
                        'items' => [
                            ['generateQrMatrix', "(value: string, level?: 'L' | 'M' | 'Q' | 'H') => boolean[][]", 'components.qrcode.propGroups.engine.items.generateQrMatrix'],
                        ],
                    ],
                ],
            ],

            'show' => [
                'route' => 'docs.react.show.index',
                'groupKey' => 'data_nav',
                'secondaryBadge' => '<ShowModal>',
                'installSlug' => 'show',
                'heroPreview' => [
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
                'usage' => [
                    'descKey' => 'components.show.usage.desc',
                    'code' => <<<'TSX'
import { ShowList, type ShowFieldItem } from 'vibeui';

const fields: ShowFieldItem[] = [
  { label: 'Region', value: 'ap-southeast-1', mono: true },
  { label: 'Plan', value: 'Enterprise', badge: true },
];

export function Example() {
  return <ShowList fields={fields} />;
}
TSX,
                ],
                'sections' => [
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
                    ['open', 'boolean', 'required', 'components.show.props.open'],
                    ['onOpenChange', '(open: boolean) => void', 'required', 'components.show.props.onOpenChange'],
                    ['fields', 'ShowFieldItem[]', 'required', 'components.show.props.fields'],
                    ['title', 'ReactNode', "'Record Details'", 'components.show.props.title'],
                    ['description', 'ReactNode', '—', 'components.show.props.description'],
                    ['size', "'sm' | 'md' | 'lg' | 'xl' | '2xl'", "'lg'", 'components.show.props.size'],
                    ['footer', 'ReactNode', 'Default Close CTA', 'components.show.props.footer'],
                ],
                'propGroups' => [
                    [
                        'id' => 'show-field-item',
                        'titleKey' => 'components.show.propGroups.field.title',
                        'descKey' => 'components.show.propGroups.field.desc',
                        'headersKey' => 'components.show.propGroups.field.headers',
                        'items' => [
                            ['ShowList.fields', 'ShowFieldItem[]', 'components.show.propGroups.field.items.show_list_fields'],
                            ['ShowFieldItem.label', 'string', 'components.show.propGroups.field.items.item_label'],
                            ['ShowFieldItem.value', 'ReactNode', 'components.show.propGroups.field.items.item_value'],
                            ['ShowFieldItem.badge', 'boolean?', 'components.show.propGroups.field.items.item_badge'],
                            ['ShowFieldItem.mono', 'boolean?', 'components.show.propGroups.field.items.item_mono'],
                            ['ShowFieldItem.fullWidth', 'boolean?', 'components.show.propGroups.field.items.item_full_width'],
                        ],
                    ],
                ],
            ],

            'chart' => [
                'route' => 'docs.react.chart.index',
                'groupKey' => 'data_nav',
                'secondaryBadge' => '<VibeChart>',
                'installSlug' => 'chart',
                'heroPreview' => [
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
                'usage' => [
                    'descKey' => 'components.chart.usage.desc',
                    'code' => <<<'TSX'
import { VibeChart } from 'vibeui';

export function Example() {
  return (
    <VibeChart
      height={240}
      config={{
        type: 'line',
        data: { labels: ['Q1', 'Q2', 'Q3'], datasets: [{ label: 'Growth', data: [12, 24, 48] }] },
      }}
    />
  );
}
TSX,
                ],
                'sections' => [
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
                    ['config', 'ChartConfiguration<TType>', 'required', 'components.chart.props.config'],
                    ['height', 'number | string', '280', 'components.chart.props.height'],
                    ['loading', 'boolean', 'false', 'components.chart.props.loading'],
                    ['ariaLabel', 'string', "'Interactive chart'", 'components.chart.props.ariaLabel'],
                    ['fallback', 'ReactNode', '—', 'components.chart.props.fallback'],
                    ['className', 'string', '—', 'components.chart.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'chart-theme-helpers',
                        'titleKey' => 'components.chart.propGroups.theme.title',
                        'descKey' => 'components.chart.propGroups.theme.desc',
                        'headersKey' => 'components.chart.propGroups.theme.headers',
                        'items' => [
                            ['applyVibeChartTheme', '(config, containerEl?) => ChartConfiguration', 'components.chart.propGroups.theme.items.applyVibeChartTheme'],
                            ['getDefaultChartPalette', '(el?) => string[]', 'components.chart.propGroups.theme.items.getDefaultChartPalette'],
                            ['resolveVibeColor', '(cssVar, fallback?, el?) => string', 'components.chart.propGroups.theme.items.resolveVibeColor'],
                            ['isVibeDarkActive', '(el?) => boolean', 'components.chart.propGroups.theme.items.isVibeDarkActive'],
                        ],
                    ],
                ],
            ],
        ];
    }
}
