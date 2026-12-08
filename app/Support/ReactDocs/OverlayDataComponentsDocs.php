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
                ],
                'props' => [
                    ['open / onOpenChange', 'boolean / (open: boolean) => void', '—', 'Controlled or uncontrolled menu popover visibility.'],
                    ['DropdownMenu.align', "'start' | 'end'", "'start'", 'Aligns floating panel left or right edge to the trigger.'],
                    ['DropdownMenu.variant', "'default' | 'compact'", "'default'", 'Comfortable or compact item height spacing.'],
                    ['DropdownItem', '{ variant?: default|destructive, icon?, shortcut? }', '—', 'Accessible menuitem button supporting arrow-key roving focus.'],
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
                ],
                'props' => [
                    ['ContextMenuTrigger', 'HTMLAttributes<HTMLDivElement>', '—', 'Captures contextmenu events cleanly and opens at clamped viewport coordinates.'],
                    ['ContextMenuContent', 'HTMLAttributes<HTMLDivElement>', '—', 'Floating ARIA role="menu" panel supporting Escape and Arrow keys.'],
                    ['ContextMenuItem', 'DropdownItemProps', '—', 'Action button supporting keyboard shortcuts and destructive highlight.'],
                ],
            ],

            'modal' => [
                'route' => 'docs.react.modal.index',
                'groupKey' => 'data_nav',
                'badges' => ['Top-Layer <dialog>', 'size: xs–7xl|full', 'variant', 'position: top|center|bottom', 'dismissible shake', 'useDialogController'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.modal.sections.overview.title',
                        'descKey' => 'components.modal.sections.overview.desc',
                        'demo' => 'modal-overview',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Modal } from 'vibeui';

export function ModalOverview() {
  const [open, setOpen] = useState(false);

  return (
    <>
      <Button onClick={() => setOpen(true)}>Open Confirmation Modal</Button>
      <Modal
        open={open}
        onOpenChange={setOpen}
        position="center"
        dismissible
        title="Confirm Production Release"
        description="Axum workers will roll forward without dropping live connections."
        footer={
          <>
            <Button variant="secondary" size="sm" onClick={() => setOpen(false)}>Cancel</Button>
            <Button variant="primary" size="sm" onClick={() => setOpen(false)}>Confirm</Button>
          </>
        }
      >
        <p className="text-sm text-muted-foreground">Rendered in the browser Top Layer via showModal().</p>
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
      <Button onClick={() => setVariant('elevated')}>Open Elevated Modal</Button>
      <Modal
        open={variant !== null}
        onOpenChange={(next) => !next && setVariant(null)}
        variant={variant ?? 'default'}
        title={`Modal variant="${variant}"`}
      >
        Matches Card surface contrast across light and dark mode.
      </Modal>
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

export function ModalSizes({ open, onOpenChange }: { open: boolean; onOpenChange: (o: boolean) => void }) {
  return (
    <Modal open={open} onOpenChange={onOpenChange} size="2xl" title="Wide Inspector Modal">
      Supports xs, sm, md, lg, xl, 2xl, 3xl, 4xl, 5xl, 6xl, 7xl, and full viewport width.
    </Modal>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['open', 'boolean', 'false', 'Synchronizes native <dialog>.showModal() / close() lifecycle.'],
                    ['onOpenChange', '(open: boolean) => void', '—', 'Fired on Escape, light-dismiss backdrop click, or close icon activation.'],
                    ['position', "'top' | 'center' | 'bottom'", "'center'", 'Vertical alignment of modal panel in viewport.'],
                    ['variant', "'default' | 'outline' | 'ghost' | 'flat' | 'muted' | 'elevated' | 'container'", "'default'", 'Surface framing matching Card variants.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl' | '3xl' | '4xl' | '5xl' | '6xl' | '7xl' | 'full'", "'md'", 'Responsive max-width constraint.'],
                    ['dismissible', 'boolean', 'true', 'When false, Escape or outside backdrop click triggers a visual shake warning instead of closing.'],
                    ['showClose', 'boolean', 'true', 'Renders an accessible close icon button inside the modal header.'],
                    ['title / description / footer', 'ReactNode', '—', 'Header title/subtitle and bottom action bar slots (or compose ModalHeader/Content/Footer directly).'],
                ],
            ],

            'sheet' => [
                'route' => 'docs.react.sheet.index',
                'groupKey' => 'data_nav',
                'badges' => ['Top-Layer <dialog>', 'position: left|right|top|bottom', 'size', 'variant', 'dismissible'],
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
      <Button onClick={() => setOpen(true)}>Open Right Drawer</Button>
      <Sheet
        open={open}
        onOpenChange={setOpen}
        position="right"
        title="Workspace Filters"
        description="Slide-over panel rendered in browser Top Layer."
        footer={<Button onClick={() => setOpen(false)}>Apply</Button>}
      >
        Drawer body content...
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
import { Sheet } from 'vibeui';

export function SheetVariantExample({ open, onOpenChange }) {
  return (
    <Sheet open={open} onOpenChange={onOpenChange} variant="sidebar" title="Sidebar Drawer">
      Matches app sidebar token surface automatically.
    </Sheet>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.sheet.sections.sizes.title',
                        'descKey' => 'components.sheet.sections.sizes.desc',
                        'demo' => 'sheet-sizes',
                        'code' => <<<'TSX'
import { Sheet } from 'vibeui';

export function SheetSizeExample({ open, onOpenChange }) {
  return (
    <Sheet open={open} onOpenChange={onOpenChange} size="lg" title="Wide Sheet">
      Supports sm, md, lg, xl, 2xl, full, or a custom numeric pixel width/height.
    </Sheet>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['open / onOpenChange', 'boolean / (open: boolean) => void', '—', 'Controlled visibility via native showModal().'],
                    ['position', "'right' | 'left' | 'top' | 'bottom'", "'right'", 'Viewport anchor edge and @starting-style slide direction.'],
                    ['variant', "'default' | 'card' | 'muted' | 'sidebar'", "'default'", 'Surface palette across drawers & sidebars.'],
                    ['size', "'sm' | 'md' | 'lg' | 'xl' | '2xl' | 'full' | number", "'md'", 'Width (left/right) or height (top/bottom) constraint.'],
                    ['dismissible / showClose', 'boolean', 'true / true', 'Esc/backdrop dismissal behavior and top-right close trigger.'],
                ],
            ],

            'tabs' => [
                'route' => 'docs.react.tabs.index',
                'groupKey' => 'data_nav',
                'badges' => ['variant: pill|underline|button|sidebar', 'size: xs–xl', 'layout: rows|cols', 'roving tabindex'],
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
    <Tabs defaultValue="account" layout="rows">
      <TabsList>
        <TabsTrigger value="account" badge={2}>Account</TabsTrigger>
        <TabsTrigger value="security">Security</TabsTrigger>
        <TabsTrigger value="tokens" badge="New">API Tokens</TabsTrigger>
      </TabsList>
      <TabsPanels>
        <TabsPanel value="account">Account preferences</TabsPanel>
        <TabsPanel value="security">WebAuthn & 2FA</TabsPanel>
        <TabsPanel value="tokens">Bearer API tokens</TabsPanel>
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
                        'previews' => array_map(
                            fn (string $v): array => [
                                'title' => sprintf('variant="%s"', $v),
                                'demo' => 'tabs-variant-'.$v,
                                'code' => <<<TSX
import { Tabs, TabsList, TabsPanel, TabsPanels, TabsTrigger } from 'vibeui';

export function TabsVariantExample() {
  return (
    <Tabs variant="{$v}" defaultValue="a" size="sm">
      <TabsList>
        <TabsTrigger value="a">{$v}: Overview</TabsTrigger>
        <TabsTrigger value="b">Analytics</TabsTrigger>
      </TabsList>
      <TabsPanels>
        <TabsPanel value="a">Active tab panel for variant="{$v}".</TabsPanel>
        <TabsPanel value="b">Analytics panel.</TabsPanel>
      </TabsPanels>
    </Tabs>
  );
}
TSX,
                            ],
                            ['pill', 'underline', 'button', 'sidebar']
                        ),
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.tabs.sections.sizes.title',
                        'descKey' => 'components.tabs.sections.sizes.desc',
                        'demo' => 'tabs-sizes',
                        'code' => <<<'TSX'
import { Tabs, TabsList, TabsTrigger } from 'vibeui';

export function TabsSizes() {
  return (
    <div className="space-y-3">
      <Tabs size="xs" defaultValue="a"><TabsList><TabsTrigger value="a">xs</TabsTrigger></TabsList></Tabs>
      <Tabs size="md" defaultValue="a"><TabsList><TabsTrigger value="a">md</TabsTrigger></TabsList></Tabs>
      <Tabs size="xl" defaultValue="a"><TabsList><TabsTrigger value="a">xl</TabsTrigger></TabsList></Tabs>
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['value / defaultValue / onValueChange', 'string', '—', 'Controlled or default selected tab identifier.'],
                    ['variant', "'pill' | 'underline' | 'button' | 'sidebar'", "'pill'", 'Tab bar visual indicator styling.'],
                    ['layout', "'rows' | 'cols'", "'rows'", 'Horizontal tablist vs vertical split sidebar column.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Scales tab trigger height and typography.'],
                    ['TabsTrigger.badge / icon', 'string | number / ReactNode', '—', 'Inline count pill or leading SVG icon on tab triggers.'],
                ],
            ],

            'accordion' => [
                'route' => 'docs.react.accordion.index',
                'groupKey' => 'data_nav',
                'badges' => ['type: single|multiple', 'collapsible', 'variant', 'size', 'chevronPosition'],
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
    <Accordion type="single" collapsible variant="card">
      <AccordionItem title="Does Vibe UI React require Livewire?" defaultOpen>
        No — install vibeui via npm or copy source files via npx vibeui add.
      </AccordionItem>
      <AccordionItem title="How does Inertia v3 integration work?">
        Wrap your form with VibeForm and map backend 422 errors seamlessly.
      </AccordionItem>
    </Accordion>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.accordion.sections.variants.title',
                        'descKey' => 'components.accordion.sections.variants.desc',
                        'previews' => array_map(
                            fn (string $v): array => [
                                'title' => sprintf('variant="%s"', $v),
                                'demo' => 'accordion-variant-'.$v,
                                'code' => <<<TSX
import { Accordion, AccordionItem } from 'vibeui';

export function AccordionVariantExample() {
  return (
    <Accordion variant="{$v}" size="sm">
      <AccordionItem title='variant="{$v}"' defaultOpen>
        Smooth animated disclosure panel.
      </AccordionItem>
      <AccordionItem title="Secondary Section">Accessible keyboard navigation.</AccordionItem>
    </Accordion>
  );
}
TSX,
                            ],
                            ['default', 'separated', 'card', 'flush', 'filled', 'muted']
                        ),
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
    <div className="space-y-3">
      <Accordion variant="card" size="xs"><AccordionItem title="xs">Panel</AccordionItem></Accordion>
      <Accordion variant="card" size="sm"><AccordionItem title="sm">Panel</AccordionItem></Accordion>
      <Accordion variant="card" size="md"><AccordionItem title="md">Panel</AccordionItem></Accordion>
      <Accordion variant="card" size="lg"><AccordionItem title="lg">Panel</AccordionItem></Accordion>
      <Accordion variant="card" size="xl"><AccordionItem title="xl">Panel</AccordionItem></Accordion>
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['type / collapsible', "'single' | 'multiple' / boolean", "'single' / true", 'Exclusive single-item accordion vs independent panels.'],
                    ['variant', "'default' | 'separated' | 'card' | 'flush' | 'filled' | 'muted'", "'default'", 'Surface framing and divider styling.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Trigger padding and heading typography scale.'],
                    ['chevron / chevronPosition', "boolean / 'left' | 'right'", "true / 'right'", 'Toggle animated disclosure indicator arrow.'],
                    ['AccordionItem', '{ title, defaultOpen?, disabled? }', '—', 'Accessible button + region panel item.'],
                ],
            ],

            'stepper' => [
                'route' => 'docs.react.stepper.index',
                'groupKey' => 'data_nav',
                'badges' => ['steps', 'clickable / linear', 'variant', 'size', 'orientation'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.stepper.sections.overview.title',
                        'descKey' => 'components.stepper.sections.overview.desc',
                        'demo' => 'stepper-overview',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Stepper } from 'vibeui';

const steps = [
  { title: 'Workspace', description: 'Configure Rust & Vite Plus' },
  { title: 'Schema', description: 'Define Inertia validation' },
  { title: 'Deploy', description: 'Ship release bundle' },
];

export function StepperOverview() {
  const [step, setStep] = useState(0);

  return (
    <div className="space-y-4">
      <Stepper steps={steps} step={step} onStepChange={setStep} clickable />
      <Button onClick={() => setStep((s) => Math.min(2, s + 1))}>Next Step</Button>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.stepper.sections.variants.title',
                        'descKey' => 'components.stepper.sections.variants.desc',
                        'previews' => array_map(
                            fn (string $v): array => [
                                'title' => sprintf('variant="%s"', $v),
                                'demo' => 'stepper-variant-'.$v,
                                'code' => <<<TSX
import { Stepper } from 'vibeui';

export function StepperVariantExample({ steps }) {
  return <Stepper steps={steps} defaultStep={1} variant="{$v}" size="sm" clickable={false} />;
}
TSX,
                            ],
                            ['default', 'dots', 'progress', 'cards', 'pill']
                        ),
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.stepper.sections.sizes.title',
                        'descKey' => 'components.stepper.sections.sizes.desc',
                        'demo' => 'stepper-sizes',
                        'code' => <<<'TSX'
import { Stepper } from 'vibeui';

export function StepperSizes({ steps }) {
  return (
    <div className="space-y-4">
      <Stepper steps={steps} defaultStep={1} size="sm" />
      <Stepper steps={steps} defaultStep={1} size="md" />
      <Stepper steps={steps} defaultStep={1} size="lg" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['steps', 'StepperStepItem[]', '—', 'Array of { title, description?, content? } step descriptors.'],
                    ['step / defaultStep / onStepChange', 'number', '0', 'Controlled active zero-based step index and change callback.'],
                    ['variant', "'default' | 'dots' | 'progress' | 'cards' | 'pill'", "'default'", 'Visual style of step indicators and progress bars.'],
                    ['size', "'sm' | 'md' | 'lg'", "'md'", 'Marker diameter and step typography size.'],
                    ['orientation / clickable / linear', "'horizontal'|'vertical' / boolean / boolean", "'horizontal' / true / false", 'Axis, interactive navigation, and strict sequential guard.'],
                ],
            ],

            'slider' => [
                'route' => 'docs.react.slider.index',
                'groupKey' => 'data_nav',
                'badges' => ['CSS scroll-snap', 'cols: 1–4', 'variant', 'controls / markers / loop / autoplay'],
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
    <Slider cols={2} gap="md" variant="card" controls markers loop label="Featured releases">
      <div className="p-5">Slide 01</div>
      <div className="p-5">Slide 02</div>
      <div className="p-5">Slide 03</div>
    </Slider>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.slider.sections.variants.title',
                        'descKey' => 'components.slider.sections.variants.desc',
                        'previews' => array_map(
                            fn (string $v): array => [
                                'title' => sprintf('variant="%s"', $v),
                                'demo' => 'slider-variant-'.$v,
                                'code' => <<<TSX
import { Slider } from 'vibeui';

export function SliderVariantExample() {
  return (
    <Slider variant="{$v}" cols={1} markers>
      <div className="p-5">Slide 1</div>
      <div className="p-5">Slide 2</div>
    </Slider>
  );
}
TSX,
                            ],
                            ['default', 'card', 'flush', 'elevated', 'muted']
                        ),
                    ],
                ],
                'props' => [
                    ['cols', '1 | 2 | 3 | 4', '1', 'Number of visible slides across desktop track.'],
                    ['gap', "'none' | 'xs' | 'sm' | 'md' | 'lg'", "'md'", 'Slide gap spacing.'],
                    ['variant', "'default' | 'card' | 'flush' | 'elevated' | 'muted'", "'default'", 'Track wrapper border & background surface.'],
                    ['controls / markers / loop / autoplay', "boolean | 'hover' / boolean / boolean / boolean|number", 'true / true / false / false', 'Previous/Next arrows, pagination indicators, wrapping, and timer interval.'],
                ],
            ],

            'image' => [
                'route' => 'docs.react.image.index',
                'groupKey' => 'data_nav',
                'badges' => ['VibeImage', 'skeleton', 'zoom lightbox', 'fallback', 'aspectRatio'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.image.sections.overview.title',
                        'descKey' => 'components.image.sections.overview.desc',
                        'demo' => 'image-overview',
                        'code' => <<<'TSX'
import { VibeImage } from 'vibeui';

export function ImageOverview() {
  return (
    <VibeImage
      src="/images/preview.jpg"
      fallback="/images/placeholder.svg"
      caption="Click image to open Top-Layer lightbox zoom"
      aspectRatio="video"
      skeleton
      zoom
    />
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['src / fallback / alt', 'string', '—', 'Source image URL with graceful error fallback container.'],
                    ['skeleton', 'boolean', 'true', 'Shows animated loading box until onLoad finishes cleanly.'],
                    ['zoom', 'boolean', 'false', 'Enables click-to-zoom full viewport native <dialog> lightbox.'],
                    ['aspectRatio', "'auto' | 'square' | 'video' | 'portrait'", "'auto'", 'Locks frame ratio prior to download to eliminate CLS.'],
                    ['caption', 'ReactNode', '—', 'Optional <figcaption> footer copy.'],
                ],
            ],

            'alert' => [
                'route' => 'docs.react.alert.index',
                'groupKey' => 'data_nav',
                'badges' => ['AlertProvider', 'useVibeAlert', 'AlertBanner', 'variant', 'appearance', 'size'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.alert.sections.overview.title',
                        'descKey' => 'components.alert.sections.overview.desc',
                        'demo' => 'alert-overview',
                        'code' => <<<'TSX'
import { AlertBanner, Button, useVibeAlert } from 'vibeui';

export function AlertOverview() {
  const alert = useVibeAlert();

  return (
    <div className="space-y-3">
      <Button
        variant="destructive"
        onClick={async () => {
          const ok = await alert.confirm({
            title: 'Revoke API Token?',
            message: 'Connected workers will stop authenticating.',
          });
          if (ok) console.log('Confirmed');
        }}
      >
        Confirm Promise
      </Button>
      <AlertBanner variant="info" title="AlertProvider Context">
        Async dialogs + inline AlertBanner callouts sharing identical tokens.
      </AlertBanner>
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
      <AlertBanner variant="info" appearance="accent-left" title="Info">Details...</AlertBanner>
      <AlertBanner variant="success" appearance="subtle" title="Success">Deployed cleanly.</AlertBanner>
      <AlertBanner variant="warning" appearance="outline" title="Warning">Quota 85%.</AlertBanner>
      <AlertBanner variant="error" appearance="solid" title="Error">Connection failed.</AlertBanner>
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

export function AlertSizes() {
  return (
    <div className="space-y-3">
      <AlertBanner size="sm" variant="info" title="Small Banner">Compact padding.</AlertBanner>
      <AlertBanner size="md" variant="info" title="Medium Banner">Default padding.</AlertBanner>
      <AlertBanner size="lg" variant="info" title="Large Banner">Expanded callout padding.</AlertBanner>
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['useVibeAlert().alert(opts)', 'Promise<boolean>', '—', 'Displays an async Top-Layer alert modal resolved on acknowledge.'],
                    ['useVibeAlert().confirm(opts)', 'Promise<boolean>', '—', 'Resolves true on Confirm or false on Cancel / Esc dismissal.'],
                    ['AlertBanner.variant', "'info' | 'success' | 'warning' | 'error'", "'info'", 'Semantic color family on inline banners.'],
                    ['AlertBanner.appearance', "'subtle' | 'outline' | 'solid' | 'accent-left'", "'accent-left'", 'Inline banner fill/border emphasis.'],
                    ['AlertBanner.size', "'sm' | 'md' | 'lg'", "'md'", 'Banner internal padding scale.'],
                ],
            ],

            'toast' => [
                'route' => 'docs.react.toast.index',
                'groupKey' => 'data_nav',
                'badges' => ['ToastProvider', 'useVibeToast', 'useInertiaFlashToast', '[popover="manual"]', 'position'],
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
      <Button variant="success" onClick={() => toast.toast({ type: 'success', title: 'Saved', message: 'Settings synced with Axum.' })}>
        Success Toast
      </Button>
      <Button variant="destructive" onClick={() => toast.toast({ type: 'error', title: 'Error', message: 'Upstream 504.', position: 'top-right' })}>
        Error Toast
      </Button>
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['toast(input)', 'ToastInput | string => string', '—', 'Enqueues a Top-Layer [popover="manual"] toast notification.'],
                    ['success / error / warning / info', '(message, title?) => string', '—', 'Shorthand methods for common severity notifications.'],
                    ['position', "'top-right' | 'top-left' | 'bottom-right' | 'bottom-left' | 'top-center' | 'bottom-center'", "'bottom-right'", 'Default stack corner configurable on ToastProvider or per toast.'],
                    ['useInertiaFlashToast()', 'Hook', '—', 'Automatically turns Inertia flash props into live toasts on navigation.'],
                ],
            ],

            'table' => [
                'route' => 'docs.react.table.index',
                'groupKey' => 'data_nav',
                'badges' => ['Table', 'TableHeader', 'TableEmpty', 'TablePagination', 'variant'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.table.sections.overview.title',
                        'descKey' => 'components.table.sections.overview.desc',
                        'demo' => 'table-overview',
                        'center' => false,
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Badge, Table, TableBody, TableCell, TableEmpty, TableHead, TableHeader, TablePagination, TableRow } from 'vibeui';

export function TableOverview({ rows }: { rows: Array<{ id: number; service: string; status: string }> }) {
  const [page, setPage] = useState(1);

  return (
    <div className="space-y-3">
      <Table>
        <TableHeader>
          <TableRow>
            <TableHead>Service</TableHead>
            <TableHead>Status</TableHead>
          </TableRow>
        </TableHeader>
        <TableBody>
          {rows.length === 0 ? (
            <TableEmpty colSpan={2} title="No matching nodes" />
          ) : (
            rows.map((r) => (
              <TableRow key={r.id} clickable>
                <TableCell className="font-mono">{r.service}</TableCell>
                <TableCell><Badge variant="success">{r.status}</Badge></TableCell>
              </TableRow>
            ))
          )}
        </TableBody>
      </Table>
      <TablePagination page={page} totalPages={5} totalItems={50} onPageChange={setPage} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.table.sections.variants.title',
                        'descKey' => 'components.table.sections.variants.desc',
                        'center' => false,
                        'previews' => array_map(
                            fn (string $v): array => [
                                'title' => sprintf('variant="%s"', $v),
                                'demo' => 'table-variant-'.$v,
                                'code' => <<<TSX
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from 'vibeui';

export function TableVariantExample() {
  return (
    <Table variant="{$v}" dense>
      <TableHeader>
        <TableRow>
          <TableHead>Route</TableHead>
          <TableHead>Method</TableHead>
          <TableHead align="right">Hits</TableHead>
        </TableRow>
      </TableHeader>
      <TableBody>
        <TableRow><TableCell>/api/users</TableCell><TableCell>GET</TableCell><TableCell align="right">12,480</TableCell></TableRow>
        <TableRow><TableCell>/api/billing</TableCell><TableCell>POST</TableCell><TableCell align="right">3,910</TableCell></TableRow>
      </TableBody>
    </Table>
  );
}
TSX,
                            ],
                            ['default', 'striped', 'bordered', 'flush']
                        ),
                    ],
                ],
                'props' => [
                    ['variant', "'default' | 'striped' | 'bordered' | 'flush'", "'default'", 'Row alternating zebra shading and outer borders.'],
                    ['dense / hoverable', 'boolean', 'false / true', 'Toggles tight padding density and pointer row hover highlighting.'],
                    ['TableHeader.sticky', 'boolean', 'false', 'Sticks column headers cleanly inside scrolling containers.'],
                    ['TableEmpty', '{ colSpan, title?, description? }', '—', 'Dedicated full-width empty table state slot.'],
                    ['TablePagination', '{ page, totalPages, totalItems?, onPageChange }', '—', 'Stateless pagination bar ready for Inertia server pagination.'],
                ],
            ],

            'stat' => [
                'route' => 'docs.react.stat.index',
                'groupKey' => 'data_nav',
                'badges' => ['KPI metric', 'trend: up|down|neutral', 'change', 'variant'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.stat.sections.overview.title',
                        'descKey' => 'components.stat.sections.overview.desc',
                        'demo' => 'stat-overview',
                        'center' => false,
                        'code' => <<<'TSX'
import { Stat } from 'vibeui';

export function StatOverview() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
      <Stat label="Monthly Revenue" value="$48,920" change="+12.4%" trend="up" description="vs last 30 days" />
      <Stat label="Error Rate" value="0.08%" change="-0.03%" trend="down" />
      <Stat label="Active Sessions" value="1,420" change="Steady" trend="neutral" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.stat.sections.variants.title',
                        'descKey' => 'components.stat.sections.variants.desc',
                        'demo' => 'stat-variants',
                        'center' => false,
                        'code' => <<<'TSX'
import { Stat } from 'vibeui';

export function StatVariants() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
      <Stat variant="default" label="Default" value="99.98%" change="+0.02%" trend="up" />
      <Stat variant="outline" label="Outline" value="99.98%" change="+0.02%" trend="up" />
      <Stat variant="flat" label="Flat" value="99.98%" change="+0.02%" trend="up" />
      <Stat variant="elevated" label="Elevated" value="99.98%" change="+0.02%" trend="up" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['label / value / description', 'ReactNode', '—', 'Metric title, prominent tabular numeric readout, and footnote.'],
                    ['change / trend', "string / 'up' | 'down' | 'neutral'", "— / 'neutral'", 'Trend indicator pill colored cleanly via semantic tokens.'],
                    ['variant', "'default' | 'outline' | 'flat' | 'elevated'", "'default'", 'KPI card surface styling.'],
                ],
            ],

            'highlight' => [
                'route' => 'docs.react.highlight.index',
                'groupKey' => 'data_nav',
                'badges' => ['theme', 'lineNumbers', 'copyable', 'wrap', 'optional hljs peer'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.highlight.sections.overview.title',
                        'descKey' => 'components.highlight.sections.overview.desc',
                        'demo' => 'highlight-overview',
                        'center' => false,
                        'code' => <<<'TSX'
import { Highlight } from 'vibeui';

export function HighlightOverview({ source }: { source: string }) {
  return (
    <Highlight
      title="resources/js/pages/Profile.tsx"
      language="tsx"
      theme="vibe"
      lineNumbers
      copyable
      code={source}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.highlight.sections.variants.title',
                        'descKey' => 'components.highlight.sections.variants.desc',
                        'center' => false,
                        'previews' => array_map(
                            fn (string $theme): array => [
                                'title' => sprintf('theme="%s"', $theme),
                                'demo' => 'highlight-variant-'.$theme,
                                'code' => <<<TSX
import { Highlight } from 'vibeui';

export function HighlightThemeExample({ source }: { source: string }) {
  return <Highlight title="Example.tsx" language="tsx" theme="{$theme}" lineNumbers copyable code={source} />;
}
TSX,
                            ],
                            ['vibe', 'github-dark', 'github-light', 'dracula', 'tokyo-night', 'nord']
                        ),
                    ],
                ],
                'props' => [
                    ['code / language / title', 'string / string / ReactNode', "— / 'tsx' / —", 'Source block, language tag pill, and header filename label.'],
                    ['theme', "'vibe' | 'github-dark' | 'github-light' | 'dracula' | 'tokyo-night' | 'one-dark' | 'monokai' | 'nord'", "'vibe'", 'Color palette token theme applied when highlightjs.css loads.'],
                    ['lineNumbers / copyable / wrap', 'boolean', 'false / true / false', 'Gutter line indices, clipboard copy trigger, and horizontal wrap mode.'],
                    ['highlighter', '(code: string, lang?: string) => string', '—', 'Optional custom highlight.js callback; gracefully falls back to clean safe text or window.hljs.'],
                ],
            ],

            'todo' => [
                'route' => 'docs.react.todo.index',
                'groupKey' => 'data_nav',
                'badges' => ['layout: list|board', 'reorderable', 'onAdd / onToggle / onDelete / onReorder'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.todo.sections.overview.title',
                        'descKey' => 'components.todo.sections.overview.desc',
                        'demo' => 'todo-overview',
                        'center' => false,
                        'code' => <<<'TSX'
import { Todo, type TodoTask } from 'vibeui';

const tasks: TodoTask[] = [
  { id: '1', title: 'Wire Inertia errors', completed: true, group: 'Frontend', priority: 'high' },
  { id: '2', title: 'Verify Top-Layer modals', completed: false, group: 'Frontend', priority: 'medium' },
];

export function TodoOverview() {
  return <Todo defaultItems={tasks} layout="list" reorderable />;
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.todo.sections.variants.title',
                        'descKey' => 'components.todo.sections.variants.desc',
                        'center' => false,
                        'previews' => [
                            [
                                'title' => 'layout="list"',
                                'demo' => 'todo-variant-list',
                                'code' => <<<'TSX'
import { Todo } from 'vibeui';

export function TodoListVariant() {
  return <Todo layout="list" reorderable />;
}
TSX,
                            ],
                            [
                                'title' => 'layout="board"',
                                'demo' => 'todo-variant-board',
                                'code' => <<<'TSX'
import { Todo } from 'vibeui';

export function TodoBoardVariant() {
  return <Todo layout="board" />;
}
TSX,
                            ],
                        ],
                    ],
                ],
                'props' => [
                    ['items / defaultItems / onItemsChange', 'TodoTask[]', 'Default sample', 'Controlled or local task state array.'],
                    ['layout', "'list' | 'board'", "'list'", 'Toggle between vertical checklist rows and Kanban group columns.'],
                    ['reorderable', 'boolean', 'true', 'Allows keyboard/button moving of tasks up and down in list mode.'],
                    ['onAdd / onToggle / onReorder / onDelete', 'Callbacks', '—', 'Hooks ready for Inertia router / Rust API mutations.'],
                ],
            ],

            'qrcode' => [
                'route' => 'docs.react.display.qrcode',
                'groupKey' => 'data_nav',
                'badges' => ['Zero dependencies', 'ISO 18004 SVG', 'level: L|M|Q|H', 'size', 'downloadable / copyable'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.qrcode.sections.overview.title',
                        'descKey' => 'components.qrcode.sections.overview.desc',
                        'demo' => 'qrcode-overview',
                        'code' => <<<'TSX'
import { QrCode } from 'vibeui';

export function QrCodeOverview() {
  return (
    <QrCode
      value="https://vibeui.dev/docs/react"
      level="M"
      size={160}
      downloadable
      copyable
      label="Scan Documentation"
    />
  );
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

export function QrCodeSizes() {
  return (
    <div className="flex items-end gap-5">
      <QrCode size={100} value="https://vibeui.dev" label="100×100px" />
      <QrCode size={140} value="https://vibeui.dev" label="140×140px" />
      <QrCode size={180} value="https://vibeui.dev" label="180×180px" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['value', 'string', '—', 'Arbitrary UTF-8 text or URL encoded directly in pure TypeScript.'],
                    ['size', 'number', '180', 'Rendered SVG width & height in pixels.'],
                    ['level', "'L' | 'M' | 'Q' | 'H'", "'M'", 'Reed-Solomon error correction capacity (7% to 30%).'],
                    ['color / background / margin', 'string / string / number', "'#09090b' / '#ffffff' / 2", 'Custom module foreground, backdrop, and quiet zone modules.'],
                    ['downloadable / copyable', 'boolean', 'false / false', 'Adds Export SVG and Copy Content buttons cleanly.'],
                ],
            ],

            'show' => [
                'route' => 'docs.react.show.index',
                'groupKey' => 'data_nav',
                'badges' => ['ShowList', 'ShowModal', 'ShowFieldItem', 'size: sm–2xl'],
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
  { label: 'Service ID', value: 'svc_axum_prod_01', mono: true },
  { label: 'Status', value: 'Healthy', badge: true },
  { label: 'Endpoint', value: 'https://edge.teknovate.id/api/v1', fullWidth: true, mono: true },
];

export function ShowOverview() {
  const [open, setOpen] = useState(false);

  return (
    <div className="space-y-4">
      <ShowList fields={fields} />
      <Button onClick={() => setOpen(true)}>Inspect Record</Button>
      <ShowModal open={open} onOpenChange={setOpen} title="Service Details" fields={fields} />
    </div>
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
import { ShowModal } from 'vibeui';

export function ShowSizes({ open, onOpenChange, fields }) {
  return (
    <ShowModal open={open} onOpenChange={onOpenChange} size="xl" title="Extra Large Inspector" fields={fields} />
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['fields', 'ShowFieldItem[]', '—', 'Array of { label, value, badge?, mono?, fullWidth? }.'],
                    ['ShowModal.open / onOpenChange', 'boolean / fn', '—', 'Controls Top-Layer inspection dialog visibility.'],
                    ['ShowModal.size', "'sm' | 'md' | 'lg' | 'xl' | '2xl'", "'lg'", 'Maximum dialog width preset for detail inspection.'],
                ],
            ],

            'chart' => [
                'route' => 'docs.react.chart.index',
                'groupKey' => 'data_nav',
                'badges' => ['Chart.js v4', 'applyVibeChartTheme', 'Dark-mode Observer', 'loading skeleton'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.chart.sections.overview.title',
                        'descKey' => 'components.chart.sections.overview.desc',
                        'demo' => 'chart-overview',
                        'center' => false,
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, VibeChart } from 'vibeui';

export function ChartOverview() {
  const [loading, setLoading] = useState(false);

  return (
    <div className="space-y-4">
      <div className="flex justify-end">
        <Button size="xs" variant="secondary" onClick={() => setLoading((v) => !v)}>Toggle Skeleton</Button>
      </div>
      <VibeChart
        height={260}
        loading={loading}
        ariaLabel="Metrics bar chart"
        config={{
          type: 'bar',
          data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{ label: 'Rust API Requests', data: [42, 58, 64, 79, 86, 95] }],
          },
        }}
      />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.chart.sections.variants.title',
                        'descKey' => 'components.chart.sections.variants.desc',
                        'center' => false,
                        'previews' => [
                            [
                                'title' => 'type="bar"',
                                'demo' => 'chart-variant-bar',
                                'code' => <<<'TSX'
import { VibeChart } from 'vibeui';

export function BarChartExample() {
  return (
    <VibeChart
      height={260}
      ariaLabel="Bar chart"
      config={{
        type: 'bar',
        data: {
          labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
          datasets: [{ label: 'Rust API', data: [42, 58, 64, 79, 86, 95] }],
        },
      }}
    />
  );
}
TSX,
                            ],
                            [
                                'title' => 'type="line"',
                                'demo' => 'chart-variant-line',
                                'code' => <<<'TSX'
import { VibeChart } from 'vibeui';

export function LineChartExample() {
  return (
    <VibeChart
      height={260}
      ariaLabel="Line chart"
      config={{
        type: 'line',
        data: {
          labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
          datasets: [{ label: 'Throughput (req/s)', data: [1200, 1480, 1390, 1720, 1950, 1610, 2100], tension: 0.35 }],
        },
      }}
    />
  );
}
TSX,
                            ],
                            [
                                'title' => 'type="doughnut"',
                                'demo' => 'chart-variant-doughnut',
                                'code' => <<<'TSX'
import { VibeChart } from 'vibeui';

export function DoughnutChartExample() {
  return (
    <VibeChart
      height={260}
      ariaLabel="Doughnut chart"
      config={{
        type: 'doughnut',
        data: {
          labels: ['Compute', 'Storage', 'Bandwidth', 'Edge'],
          datasets: [{ label: 'Spend', data: [45, 25, 18, 12] }],
        },
      }}
    />
  );
}
TSX,
                            ],
                        ],
                    ],
                ],
                'props' => [
                    ['config', 'ChartConfiguration<TType>', '—', 'Standard Chart.js v4 config object; Vibe tokens resolve colors & axes automatically.'],
                    ['height', 'number | string', '280', 'Responsive canvas container height.'],
                    ['loading', 'boolean', 'false', 'Renders an accessible animated skeleton placeholder instead of mounting Chart.js.'],
                    ['ariaLabel', 'string', "'Interactive chart'", 'Screenreader label and fallback content for <canvas>.'],
                ],
            ],
        ];
    }
}
