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
import { Badge, Dropdown, DropdownItem, DropdownLabel, DropdownMenu, DropdownSeparator, DropdownTrigger } from '@teknovate/vibeui';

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
import { Dropdown, DropdownItem, DropdownMenu, DropdownTrigger } from '@teknovate/vibeui';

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
                        'id' => 'basic-usage',
                        'titleKey' => 'components.dropdown.sections.basic_usage.title',
                        'descKey' => 'components.dropdown.sections.basic_usage.desc',
                        'demo' => 'dropdown-basic',
                        'code' => <<<'TSX'
import { Button, Dropdown, DropdownItem, DropdownMenu, DropdownSeparator, DropdownTrigger } from '@teknovate/vibeui';

export function DropdownBasic() {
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
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.dropdown.sections.variants.title',
                        'descKey' => 'components.dropdown.sections.variants.desc',
                        'demo' => 'dropdown-variants',
                        'code' => <<<'TSX'
import { Dropdown, DropdownItem, DropdownMenu, DropdownSeparator, DropdownTrigger } from '@teknovate/vibeui';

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
                        'id' => 'icons-alignment',
                        'titleKey' => 'components.dropdown.sections.icons_align.title',
                        'descKey' => 'components.dropdown.sections.icons_align.desc',
                        'demo' => 'dropdown-icons-align',
                        'code' => <<<'TSX'
import { Button, Dropdown, DropdownItem, DropdownLabel, DropdownMenu, DropdownTrigger } from '@teknovate/vibeui';

export function AlignedIconDropdown() {
  return (
    <Dropdown>
      <DropdownTrigger asChild>
        <Button variant="secondary">align="end" · width="64" ▾</Button>
      </DropdownTrigger>
      <DropdownMenu align="end" width="64">
        <DropdownLabel>Shortcuts &amp; Links</DropdownLabel>
        <DropdownItem shortcut="⌘E">Rename Project</DropdownItem>
        <DropdownItem href="#api-reference">Jump to API Reference</DropdownItem>
      </DropdownMenu>
    </Dropdown>
  );
}
TSX,
                    ],
                    [
                        'id' => 'submenus',
                        'titleKey' => 'components.dropdown.sections.submenus.title',
                        'descKey' => 'components.dropdown.sections.submenus.desc',
                        'demo' => 'dropdown-submenus',
                        'code' => <<<'TSX'
import { Button, Dropdown, DropdownItem, DropdownMenu, DropdownSub, DropdownSubItems, DropdownSubTrigger, DropdownTrigger } from '@teknovate/vibeui';

export function SubmenuDropdown() {
  return (
    <Dropdown>
      <DropdownTrigger asChild>
        <Button variant="secondary">Nested Submenu ▾</Button>
      </DropdownTrigger>
      <DropdownMenu width="56">
        <DropdownSub>
          <DropdownSubTrigger>Export Format</DropdownSubTrigger>
          <DropdownSubItems>
            <DropdownItem>Export CSV</DropdownItem>
            <DropdownItem>Export JSON</DropdownItem>
          </DropdownSubItems>
        </DropdownSub>
        <DropdownSub label="Inline Tree Group" position="tree">
          <DropdownItem>Slack Channel</DropdownItem>
          <DropdownItem>Linear Issue</DropdownItem>
        </DropdownSub>
      </DropdownMenu>
    </Dropdown>
  );
}
TSX,
                    ],
                    [
                        'id' => 'keyboard',
                        'titleKey' => 'components.dropdown.sections.keyboard.title',
                        'descKey' => 'components.dropdown.sections.keyboard.desc',
                        'demo' => 'dropdown-keyboard',
                        'code' => <<<'TSX'
import { Button, Dropdown, DropdownItem, DropdownLabel, DropdownMenu, DropdownTrigger } from '@teknovate/vibeui';

export function DropdownKeyboardNav() {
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
      </DropdownMenu>
    </Dropdown>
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
import { Button, Dropdown, DropdownItem, DropdownLabel, DropdownMenu, DropdownSeparator, DropdownTrigger } from '@teknovate/vibeui';

export function DropdownControlled() {
  const [open, setOpen] = useState(false);

  return (
    <div className="flex flex-wrap items-center gap-4">
      <Button variant="secondary" onClick={() => setOpen((o) => !o)}>
        Programmatic Toggle ({open ? 'Open' : 'Closed'})
      </Button>
      <Dropdown open={open} onOpenChange={setOpen}>
        <DropdownTrigger asChild>
          <Button variant="secondary" className="rounded-full">asChild Pill Trigger ▾</Button>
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
                    [
                        'id' => 'programmatic',
                        'titleKey' => 'components.dropdown.sections.programmatic.title',
                        'descKey' => 'components.dropdown.sections.programmatic.desc',
                        'demo' => 'dropdown-programmatic',
                        'code' => <<<'TSX'
import {
  Button, Dropdown, DropdownItem, DropdownLabel, DropdownMenu, DropdownTrigger,
  closeAllDropdowns, closeDropdown, openDropdown, toggleDropdown,
} from '@teknovate/vibeui';

export function DropdownProgrammatic() {
  return (
    <div className="flex flex-wrap items-center gap-2">
      <Button variant="secondary" onClick={() => openDropdown('actions-menu')}>Open</Button>
      <Button variant="secondary" onClick={() => toggleDropdown('actions-menu')}>Toggle</Button>
      <Button variant="secondary" onClick={() => closeDropdown('actions-menu')}>Close</Button>
      <Button variant="secondary" onClick={() => closeAllDropdowns()}>Close All</Button>

      <Dropdown id="actions-menu">
        <DropdownTrigger>Target Menu</DropdownTrigger>
        <DropdownMenu align="end">
          <DropdownLabel>Remote Control</DropdownLabel>
          <DropdownItem>Rename Item</DropdownItem>
          <DropdownItem>Duplicate</DropdownItem>
        </DropdownMenu>
      </Dropdown>
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['id', 'string', 'React.useId()', 'components.dropdown.props.id'],
                    ['open', 'boolean', '—', 'components.dropdown.props.open'],
                    ['onOpenChange', '(open: boolean) => void', '—', 'components.dropdown.props.onOpenChange'],
                    ['keyboard', 'boolean', 'true', 'components.dropdown.props.keyboard'],
                    ['animation', "boolean | 'auto'", "'auto'", 'components.dropdown.props.animation'],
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
                            ['DropdownTrigger', 'ButtonHTMLAttributes<HTMLButtonElement>', '—', 'components.dropdown.propGroups.subcomponents.items.trigger'],
                            ['DropdownTrigger.asChild', 'boolean', 'false', 'components.dropdown.propGroups.subcomponents.items.trigger_as_child'],
                            ['DropdownMenu.align', "'start' | 'end' | 'left' | 'right' | 'center' | 'top' | 'top-start' | 'top-end'", "'start'", 'components.dropdown.propGroups.subcomponents.items.menu_align'],
                            ['DropdownMenu.placement', "'auto' | 'top' | 'bottom'", "'auto'", 'components.dropdown.propGroups.subcomponents.items.menu_placement'],
                            ['DropdownMenu.width', "DropdownWidth ('48'..'96' | 'xs'..'2xl' | 'min' | 'full' | 'auto')", '—', 'components.dropdown.propGroups.subcomponents.items.menu_width'],
                            ['DropdownMenu.variant', "'default' | 'compact'", "'default'", 'components.dropdown.propGroups.subcomponents.items.menu_variant'],
                            ['DropdownMenu.className', 'string', '—', 'components.dropdown.propGroups.subcomponents.items.menu_class_name'],
                            ['DropdownItem.variant', "'default' | 'destructive'", "'default'", 'components.dropdown.propGroups.subcomponents.items.item_variant'],
                            ['DropdownItem.destructive', 'boolean', 'false', 'components.dropdown.propGroups.subcomponents.items.item_destructive'],
                            ['DropdownItem.disabled', 'boolean', 'false', 'components.dropdown.propGroups.subcomponents.items.item_disabled'],
                            ['DropdownItem.href', 'string', '—', 'components.dropdown.propGroups.subcomponents.items.item_href'],
                            ['DropdownItem.target', 'string', '—', 'components.dropdown.propGroups.subcomponents.items.item_target'],
                            ['DropdownItem.rel', 'string', '—', 'components.dropdown.propGroups.subcomponents.items.item_rel'],
                            ['DropdownItem.icon', 'ReactNode', '—', 'components.dropdown.propGroups.subcomponents.items.item_icon'],
                            ['DropdownItem.shortcut', 'string', '—', 'components.dropdown.propGroups.subcomponents.items.item_shortcut'],
                            ['DropdownSub.defaultOpen', 'boolean', 'false', 'components.dropdown.propGroups.subcomponents.items.sub_default_open'],
                            ['DropdownSub.position', "'absolute' | 'tree'", "'absolute'", 'components.dropdown.propGroups.subcomponents.items.sub_position'],
                            ['DropdownSub.align', "'left' | 'right' | 'default'", "'right'", 'components.dropdown.propGroups.subcomponents.items.sub_align'],
                            ['DropdownSub.width', 'DropdownWidth', "'48'", 'components.dropdown.propGroups.subcomponents.items.sub_width'],
                            ['DropdownSubTrigger', 'ButtonHTMLAttributes<HTMLButtonElement>', '—', 'components.dropdown.propGroups.subcomponents.items.sub_trigger'],
                            ['DropdownSubItems', 'DropdownSubItemsProps', '—', 'components.dropdown.propGroups.subcomponents.items.sub_items'],
                            ['DropdownLabel', 'HTMLAttributes<HTMLDivElement>', '—', 'components.dropdown.propGroups.subcomponents.items.label'],
                            ['DropdownSeparator', '{ className?: string }', '—', 'components.dropdown.propGroups.subcomponents.items.separator'],
                        ],
                    ],
                    [
                        'id' => 'dropdown-imperative-helpers',
                        'titleKey' => 'components.dropdown.propGroups.helpers.title',
                        'descKey' => 'components.dropdown.propGroups.helpers.desc',
                        'headersKey' => 'components.dropdown.propGroups.helpers.headers',
                        'items' => [
                            ['openDropdown', '(id: string) => void', 'components.dropdown.propGroups.helpers.items.openDropdown'],
                            ['closeDropdown', '(id?: string) => void', 'components.dropdown.propGroups.helpers.items.closeDropdown'],
                            ['toggleDropdown', '(id: string) => void', 'components.dropdown.propGroups.helpers.items.toggleDropdown'],
                            ['closeAllDropdowns', '() => void', 'components.dropdown.propGroups.helpers.items.closeAllDropdowns'],
                        ],
                    ],
                ],
            ],

            'popover' => [
                'route' => 'docs.react.popover.index',
                'groupKey' => 'data_nav',
                'secondaryBadge' => '<Popover>',
                'installSlug' => 'popover',
                'heroPreview' => [
                    'demo' => 'popover-overview',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Popover, Select, SelectOption, Switch, usePopoverClose } from '@teknovate/vibeui';

function PopoverFooter() {
  const close = usePopoverClose();
  return (
    <div className="flex justify-end gap-2">
      <Button variant="secondary" onClick={close}>Reset</Button>
      <Button onClick={close}>Apply</Button>
    </div>
  );
}

export function PopoverOverview() {
  const [env, setEnv] = useState('production');
  const [failedOnly, setFailedOnly] = useState(false);

  return (
    <Popover
      id="filter-popover"
      title="Filter deployments"
      description="Narrow down results by environment and status."
      width="w-80"
      closeButton
      trigger={<Button variant="secondary">Filters</Button>}
      footer={<PopoverFooter />}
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
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.popover.usage.desc',
                    'code' => <<<'TSX'
import { Button, Popover } from '@teknovate/vibeui';

export function Example() {
  return (
    <Popover
      title="Quick settings"
      trigger={<Button variant="secondary">Open popover</Button>}
    >
      <p className="text-sm text-muted-foreground">
        Update your workspace preferences without leaving the current page.
      </p>
    </Popover>
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'placements',
                        'titleKey' => 'components.popover.sections.placements.title',
                        'descKey' => 'components.popover.sections.placements.desc',
                        'demo' => 'popover-placements',
                        'code' => <<<'TSX'
import { Button, Popover } from '@teknovate/vibeui';

export function PopoverPlacements() {
  return (
    <div className="flex flex-wrap items-center justify-center gap-3">
      <Popover position="top" arrow title="Top Placement" trigger={<Button variant="secondary">Top + Arrow</Button>}>
        <p className="text-xs leading-relaxed text-muted-foreground">Appears above the trigger.</p>
      </Popover>
      <Popover position="bottom" arrow title="Bottom Placement" trigger={<Button variant="secondary">Bottom + Arrow</Button>}>
        <p className="text-xs leading-relaxed text-muted-foreground">Appears below the trigger.</p>
      </Popover>
      <Popover position="left" arrow title="Left Placement" trigger={<Button variant="secondary">Left + Arrow</Button>}>
        <p className="text-xs leading-relaxed text-muted-foreground">Appears left of the trigger.</p>
      </Popover>
      <Popover position="right" arrow title="Right Placement" trigger={<Button variant="secondary">Right + Arrow</Button>}>
        <p className="text-xs leading-relaxed text-muted-foreground">Appears right of the trigger.</p>
      </Popover>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'hover-bare',
                        'titleKey' => 'components.popover.sections.hover_bare.title',
                        'descKey' => 'components.popover.sections.hover_bare.desc',
                        'demo' => 'popover-hover-bare',
                        'code' => <<<'TSX'
import { Button, Popover } from '@teknovate/vibeui';

export function PopoverHoverBare() {
  return (
    <Popover
      hover
      bare
      position="bottom-start"
      width="w-72"
      trigger={<Button variant="ghost">@nadia (Hover me)</Button>}
    >
      <div className="p-4">
        <p className="text-sm font-medium text-foreground">Nadia Putri</p>
        <p className="text-xs text-muted-foreground">Staff Infrastructure Engineer</p>
      </div>
    </Popover>
  );
}
TSX,
                    ],
                    [
                        'id' => 'mega-menu',
                        'titleKey' => 'components.popover.sections.mega_menu.title',
                        'descKey' => 'components.popover.sections.mega_menu.desc',
                        'demo' => 'popover-mega-menu',
                        'code' => <<<'TSX'
import { Button, Popover, PopoverClose, PopoverContent, PopoverFooter } from '@teknovate/vibeui';

export function PopoverMegaMenu() {
  return (
    <Popover
      id="mega-menu-popover"
      position="bottom-start"
      offset={10}
      width="w-[680px]"
      trigger={<Button variant="secondary">Products</Button>}
    >
      <PopoverContent className="p-0">
        <div className="grid grid-cols-1 sm:grid-cols-12">
          <div className="p-4 sm:col-span-8">
            <p className="mb-2.5 px-2 text-xs font-medium text-muted-foreground">Platform</p>
            <div className="grid grid-cols-1 gap-1 sm:grid-cols-2">
              <a href="/deployments" className="rounded-lg p-2.5 hover:bg-muted/70">
                <span className="block text-sm font-medium text-foreground">Deployments</span>
                <span className="mt-0.5 block text-xs text-muted-foreground">Zero-downtime rollouts with instant rollback.</span>
              </a>
              {/* ...more links */}
            </div>
          </div>
          <div className="border-t border-border/60 bg-muted/30 p-4 sm:col-span-4 sm:border-t-0 sm:border-l">
            <p className="text-xs font-medium text-muted-foreground">Changelog</p>
            <h4 className="mt-2 text-sm font-semibold text-foreground">Regional failover v2</h4>
            <p className="mt-1 text-xs text-muted-foreground">Automatic failover in under 30 seconds.</p>
          </div>
        </div>
      </PopoverContent>
      <PopoverFooter className="justify-between">
        <span className="text-xs text-muted-foreground">Need help choosing a plan?</span>
        <PopoverClose>Talk to sales</PopoverClose>
      </PopoverFooter>
    </Popover>
  );
}
TSX,
                    ],
                    [
                        'id' => 'programmatic',
                        'titleKey' => 'components.popover.sections.programmatic.title',
                        'descKey' => 'components.popover.sections.programmatic.desc',
                        'demo' => 'popover-programmatic',
                        'code' => <<<'TSX'
import {
  Button, Popover,
  openPopover, togglePopover, closePopover, closeAllPopovers,
} from '@teknovate/vibeui';

export function PopoverProgrammatic() {
  return (
    <div className="flex flex-wrap items-center gap-2">
      <Button variant="secondary" onClick={() => openPopover('demo-prog-popover')}>Open</Button>
      <Button variant="secondary" onClick={() => togglePopover('demo-prog-popover')}>Toggle</Button>
      <Button variant="secondary" onClick={() => closePopover('demo-prog-popover')}>Close</Button>
      <Button variant="secondary" onClick={() => closeAllPopovers()}>Close All</Button>

      <Popover id="demo-prog-popover" title="Programmatic Popover" closeButton trigger={<Button variant="ghost">Target</Button>}>
        <p className="text-xs text-muted-foreground">Controlled externally by ID.</p>
      </Popover>
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['id', 'string', 'React.useId()', 'components.popover.props.id'],
                    ['title', 'ReactNode', '—', 'components.popover.props.title'],
                    ['description', 'ReactNode', '—', 'components.popover.props.description'],
                    ['trigger', 'ReactNode', 'required', 'components.popover.props.trigger'],
                    ['footer', 'ReactNode', '—', 'components.popover.props.footer'],
                    ['position', "'bottom' | 'bottom-start' | 'bottom-end' | 'top' | 'top-start' | 'top-end' | 'left' | 'right'", "'bottom'", 'components.popover.props.position'],
                    ['width', 'string', "'w-72'", 'components.popover.props.width'],
                    ['on', "'click' | 'hover'", "'click'", 'components.popover.props.on'],
                    ['hover', 'boolean', 'false', 'components.popover.props.hover'],
                    ['offset', 'number', '8', 'components.popover.props.offset'],
                    ['arrow', 'boolean', 'false', 'components.popover.props.arrow'],
                    ['closeButton', 'boolean', 'false', 'components.popover.props.closeButton'],
                    ['closeOutside', 'boolean', 'true', 'components.popover.props.closeOutside'],
                    ['closeOnEscape', 'boolean', 'true', 'components.popover.props.closeOnEscape'],
                    ['bare', 'boolean', 'false', 'components.popover.props.bare'],
                    ['open', 'boolean', '—', 'components.popover.props.open'],
                    ['defaultOpen', 'boolean', 'false', 'components.popover.props.defaultOpen'],
                    ['onOpenChange', '(open: boolean) => void', '—', 'components.popover.props.onOpenChange'],
                    ['children', 'ReactNode', '—', 'components.popover.props.children'],
                    ['className', 'string', '—', 'components.popover.props.className'],
                    ['panelClassName', 'string', '—', 'components.popover.props.panelClassName'],
                ],
                'propGroups' => [
                    [
                        'id' => 'popover-helpers',
                        'titleKey' => 'components.popover.propGroups.helpers.title',
                        'descKey' => 'components.popover.propGroups.helpers.desc',
                        'headersKey' => 'components.popover.propGroups.helpers.headers',
                        'items' => [
                            ['openPopover', '(id: string) => void', 'components.popover.propGroups.helpers.items.openPopover'],
                            ['closePopover', '(id?: string) => void', 'components.popover.propGroups.helpers.items.closePopover'],
                            ['togglePopover', '(id: string) => void', 'components.popover.propGroups.helpers.items.togglePopover'],
                            ['closeAllPopovers', '() => void', 'components.popover.propGroups.helpers.items.closeAllPopovers'],
                            ['usePopoverClose', '() => () => void', 'components.popover.propGroups.helpers.items.usePopoverClose'],
                        ],
                    ],
                ],
            ],

            'tooltip' => [
                'route' => 'docs.react.tooltip.index',
                'groupKey' => 'data_nav',
                'secondaryBadge' => '<Tooltip>',
                'installSlug' => 'tooltip',
                'heroPreview' => [
                    'demo' => 'tooltip-overview',
                    'code' => <<<'TSX'
import { Button, Tooltip } from '@teknovate/vibeui';

export function TooltipOverview() {
  return (
    <div className="flex flex-wrap items-center justify-center gap-3">
      <Tooltip content="Save changes to your workspace (Ctrl+S)">
        <Button>Save changes</Button>
      </Tooltip>
      <Tooltip variant="surface" content="Matches popover card surface with subtle border.">
        <Button variant="secondary">Surface variant</Button>
      </Tooltip>
      <Tooltip toggletip variant="surface" content="Requests are limited to 120 per minute per token.">
        <Button variant="ghost" size="icon-sm" className="rounded-full border border-border" aria-label="More about API rate limits">?</Button>
      </Tooltip>
    </div>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.tooltip.usage.desc',
                    'code' => <<<'TSX'
import { Button, Tooltip } from '@teknovate/vibeui';

export function Example() {
  return (
    <Tooltip content="Helpful clarification without leaving context.">
      <Button variant="secondary">Hover or focus me</Button>
    </Tooltip>
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'positions',
                        'titleKey' => 'components.tooltip.sections.positions.title',
                        'descKey' => 'components.tooltip.sections.positions.desc',
                        'demo' => 'tooltip-positions',
                        'code' => <<<'TSX'
import { Button, Tooltip } from '@teknovate/vibeui';

export function TooltipPositions() {
  return (
    <div className="flex flex-wrap items-center justify-center gap-3">
      <Tooltip position="top" content="Appears above the trigger"><Button variant="secondary">Top</Button></Tooltip>
      <Tooltip position="bottom" content="Appears below the trigger"><Button variant="secondary">Bottom</Button></Tooltip>
      <Tooltip position="left" content="Appears to the left"><Button variant="secondary">Left</Button></Tooltip>
      <Tooltip position="right" content="Appears to the right"><Button variant="secondary">Right</Button></Tooltip>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.tooltip.sections.variants.title',
                        'descKey' => 'components.tooltip.sections.variants.desc',
                        'demo' => 'tooltip-variants',
                        'code' => <<<'TSX'
import { Button, Tooltip } from '@teknovate/vibeui';

export function TooltipVariants() {
  return (
    <div className="flex flex-wrap items-center justify-center gap-3">
      <Tooltip variant="default" content="High-contrast default tooltip"><Button variant="secondary">Default</Button></Tooltip>
      <Tooltip variant="surface" content="Bordered popover surface tooltip"><Button variant="secondary">Surface</Button></Tooltip>
      <Tooltip arrow={false} content="Clean tooltip without arrow"><Button variant="secondary">No arrow</Button></Tooltip>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'toggletip',
                        'titleKey' => 'components.tooltip.sections.toggletip.title',
                        'descKey' => 'components.tooltip.sections.toggletip.desc',
                        'demo' => 'tooltip-toggletip',
                        'code' => <<<'TSX'
import { Button, Tooltip } from '@teknovate/vibeui';

export function TooltipToggletip() {
  return (
    <Tooltip
      toggletip
      variant="surface"
      position="right"
      content={(
        <div className="space-y-1 p-0.5">
          <p className="font-semibold text-foreground">Signature verification</p>
          <p className="text-muted-foreground">Every webhook request includes an X-Vibe-Signature header.</p>
        </div>
      )}
    >
      <Button variant="ghost" size="icon-xs" className="rounded-full border border-border" aria-label="Learn how webhook signing works">?</Button>
    </Tooltip>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['id', 'string', 'React.useId()', 'components.tooltip.props.id'],
                    ['content', 'ReactNode', 'required', 'components.tooltip.props.content'],
                    ['position', "'top' | 'bottom' | 'left' | 'right'", "'top'", 'components.tooltip.props.position'],
                    ['variant', "'default' | 'surface'", "'default'", 'components.tooltip.props.variant'],
                    ['delay', 'number', '180', 'components.tooltip.props.delay'],
                    ['offset', 'number', '6', 'components.tooltip.props.offset'],
                    ['arrow', 'boolean', 'true', 'components.tooltip.props.arrow'],
                    ['toggletip', 'boolean', 'false', 'components.tooltip.props.toggletip'],
                    ['disabled', 'boolean', 'false', 'components.tooltip.props.disabled'],
                    ['open', 'boolean', '—', 'components.tooltip.props.open'],
                    ['defaultOpen', 'boolean', 'false', 'components.tooltip.props.defaultOpen'],
                    ['onOpenChange', '(open: boolean) => void', '—', 'components.tooltip.props.onOpenChange'],
                    ['className', 'string', '—', 'components.tooltip.props.className'],
                    ['panelClassName', 'string', '—', 'components.tooltip.props.panelClassName'],
                    ['children', 'ReactNode', 'required', 'components.tooltip.props.children'],
                ],
            ],

            'list' => [
                'route' => 'docs.react.list.index',
                'groupKey' => 'data_nav',
                'secondaryBadge' => '<List>',
                'installSlug' => 'list',
                'heroPreview' => [
                    'demo' => 'list-overview',
                    'code' => <<<'TSX'
import { Avatar, Badge, List, ListHeader, ListItem } from '@teknovate/vibeui';

export function ListOverview() {
  return (
    <List hover className="max-w-lg">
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
    </List>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.list.usage.desc',
                    'code' => <<<'TSX'
import { List, ListItem } from '@teknovate/vibeui';

export function Example() {
  return (
    <List>
      <ListItem title="Profile settings" description="Update your display name and avatar." />
      <ListItem title="Security" description="Manage passwords and passkeys." />
    </List>
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.list.sections.variants.title',
                        'descKey' => 'components.list.sections.variants.desc',
                        'demo' => 'list-variants',
                        'code' => <<<'TSX'
<List variant="divided">...</List>
<List variant="bordered">...</List>
<List variant="flush">...</List>
<List variant="default">...</List>
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.list.sections.sizes.title',
                        'descKey' => 'components.list.sections.sizes.desc',
                        'demo' => 'list-sizes',
                        'code' => <<<'TSX'
<List size="sm">...</List>
<List size="md">...</List>
<List size="lg">...</List>
TSX,
                    ],
                    [
                        'id' => 'markers',
                        'titleKey' => 'components.list.sections.markers.title',
                        'descKey' => 'components.list.sections.markers.desc',
                        'demo' => 'list-markers',
                        'code' => <<<'TSX'
<List as="ul" variant="default" marker="disc">
  <ListItem>Zero JavaScript required</ListItem>
  <ListItem>Semantic HTML markup</ListItem>
</List>

<List as="ol" variant="default" marker="decimal">
  <ListItem>Install the component</ListItem>
  <ListItem>Compose list items</ListItem>
</List>
TSX,
                    ],
                    [
                        'id' => 'interactive',
                        'titleKey' => 'components.list.sections.interactive.title',
                        'descKey' => 'components.list.sections.interactive.desc',
                        'demo' => 'list-interactive',
                        'code' => <<<'TSX'
<List>
  <ListItem active onClick={() => setTab('overview')} title="Overview" description="Usage metrics." />
  <ListItem href="/billing" title="Billing & Plans" description="Manage invoices." />
  <ListItem disabled title="Audit Logs" description="Enterprise plan only." />
</List>
TSX,
                    ],
                    [
                        'id' => 'description-list',
                        'titleKey' => 'components.list.sections.description_list.title',
                        'descKey' => 'components.list.sections.description_list.desc',
                        'demo' => 'list-description',
                        'code' => <<<'TSX'
<List as="dl">
  <ListDetail label="Environment" value="Production" />
  <ListDetail label="Region" value="ap-southeast-1" />
  <ListDetail label="Status"><Badge variant="success" size="sm">Healthy</Badge></ListDetail>
</List>
TSX,
                    ],
                    [
                        'id' => 'header-empty',
                        'titleKey' => 'components.list.sections.header_empty.title',
                        'descKey' => 'components.list.sections.header_empty.desc',
                        'demo' => 'list-header-empty',
                        'code' => <<<'TSX'
<List>
  <ListHeader>Notifications</ListHeader>
  <ListEmpty title="All caught up" description="New alerts will appear here.">
    <Button variant="secondary">Refresh</Button>
  </ListEmpty>
</List>
TSX,
                    ],
                ],
                'props' => [
                    ['as', "'ul' | 'ol' | 'dl'", "'ul'", 'components.list.props.as'],
                    ['variant', "'default' | 'bordered' | 'divided' | 'flush'", "'divided'", 'components.list.props.variant'],
                    ['size', "'sm' | 'md' | 'lg'", "'md'", 'components.list.props.size'],
                    ['marker', "'none' | 'disc' | 'decimal'", "'none'", 'components.list.props.marker'],
                    ['hover', 'boolean', 'false', 'components.list.props.hover'],
                    ['horizontal', 'boolean', 'false', 'components.list.props.horizontal'],
                    ['className', 'string', '—', 'components.list.props.className'],
                    ['children', 'ReactNode', '—', 'components.list.props.children'],
                ],
                'propGroups' => [
                    [
                        'id' => 'list-subcomponents',
                        'titleKey' => 'components.list.propGroups.subcomponents.title',
                        'descKey' => 'components.list.propGroups.subcomponents.desc',
                        'headersKey' => 'components.list.propGroups.subcomponents.headers',
                        'items' => [
                            ['ListItem', 'title, description, leading, trailing, href, renderAnchor, onClick, active, disabled', '—', 'components.list.propGroups.subcomponents.items.item'],
                            ['ListHeader', 'actions, children', '—', 'components.list.propGroups.subcomponents.items.header'],
                            ['ListDetail', 'label, value, stacked, children', '—', 'components.list.propGroups.subcomponents.items.detail'],
                            ['ListEmpty', 'title, description, children', '—', 'components.list.propGroups.subcomponents.items.empty'],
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
import { ContextMenu, ContextMenuContent, ContextMenuItem, ContextMenuLabel, ContextMenuSeparator, ContextMenuTrigger } from '@teknovate/vibeui';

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
import { ContextMenu, ContextMenuContent, ContextMenuItem, ContextMenuTrigger } from '@teknovate/vibeui';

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
                        'id' => 'basic-usage',
                        'titleKey' => 'components.context.sections.basic_usage.title',
                        'descKey' => 'components.context.sections.basic_usage.desc',
                        'demo' => 'context-basic-usage',
                        'code' => <<<'TSX'
import { ContextMenu, ContextMenuContent, ContextMenuItem, ContextMenuLabel, ContextMenuSeparator, ContextMenuTrigger } from '@teknovate/vibeui';

export function BasicContextMenu() {
  return (
    <ContextMenu>
      <ContextMenuTrigger className="rounded-xl border border-dashed p-8 text-center">
        Right-click anywhere inside this region
      </ContextMenuTrigger>
      <ContextMenuContent width="48">
        <ContextMenuLabel>Workspace</ContextMenuLabel>
        <ContextMenuItem>Copy Link</ContextMenuItem>
        <ContextMenuItem>Rename</ContextMenuItem>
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
import { ContextMenu, ContextMenuContent, ContextMenuItem, ContextMenuLabel, ContextMenuSeparator, ContextMenuTrigger } from '@teknovate/vibeui';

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
                        'id' => 'submenu',
                        'titleKey' => 'components.context.sections.submenu.title',
                        'descKey' => 'components.context.sections.submenu.desc',
                        'demo' => 'context-submenu',
                        'code' => <<<'TSX'
import { ContextMenu, ContextMenuContent, ContextMenuItem, ContextMenuItemDelete, ContextMenuLabel, ContextMenuSeparator, ContextMenuSub, ContextMenuSubItems, ContextMenuSubTrigger, ContextMenuTrigger } from '@teknovate/vibeui';

export function ContextSubmenuExample() {
  return (
    <ContextMenu>
      <ContextMenuTrigger className="rounded-xl border border-dashed p-6">Right-click for submenus</ContextMenuTrigger>
      <ContextMenuContent width="56">
        <ContextMenuLabel>Share &amp; Export</ContextMenuLabel>
        <ContextMenuSub>
          <ContextMenuSubTrigger>Export Format</ContextMenuSubTrigger>
          <ContextMenuSubItems>
            <ContextMenuItem>Export as PNG</ContextMenuItem>
            <ContextMenuItem>Export as SVG</ContextMenuItem>
          </ContextMenuSubItems>
        </ContextMenuSub>
        <ContextMenuSeparator />
        <ContextMenuItemDelete confirmTitle="Archive asset?">Archive Asset</ContextMenuItemDelete>
      </ContextMenuContent>
    </ContextMenu>
  );
}
TSX,
                    ],
                    [
                        'id' => 'shared-menu-delete',
                        'titleKey' => 'components.context.sections.shared_menu.title',
                        'descKey' => 'components.context.sections.shared_menu.desc',
                        'demo' => 'context-shared-menu',
                        'code' => <<<'TSX'
import {
  Button, ContextMenu, ContextMenuContent, ContextMenuItem, ContextMenuItemDelete,
  ContextMenuLabel, ContextMenuSeparator, ContextMenuSub, ContextMenuSubItems,
  ContextMenuSubTrigger, ContextMenuTrigger, openContextMenu, useContextMenuData,
} from '@teknovate/vibeui';

function SharedMenuContent() {
  const row = useContextMenuData<{ id: string; name: string }>();
  return (
    <ContextMenuContent width="56">
      <ContextMenuLabel>{row.name ?? 'Actions'}</ContextMenuLabel>
      <ContextMenuSub>
        <ContextMenuSubTrigger>Assign Role</ContextMenuSubTrigger>
        <ContextMenuSubItems>
          <ContextMenuItem>Owner</ContextMenuItem>
          <ContextMenuItem>Maintainer</ContextMenuItem>
        </ContextMenuSubItems>
      </ContextMenuSub>
      <ContextMenuSeparator />
      <ContextMenuItemDelete url={`/api/members/${row.id}`} confirmTitle={`Delete ${row.name}?`}>
        Remove Member
      </ContextMenuItemDelete>
    </ContextMenuContent>
  );
}

export function SharedRows({ records }) {
  return (
    <>
      {records.map((rec) => (
        <ContextMenuTrigger key={rec.id} menu="members-menu" data={rec}>
          {rec.name}
        </ContextMenuTrigger>
      ))}
      <ContextMenu id="members-menu"><SharedMenuContent /></ContextMenu>
    </>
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
import { DataTable, type DataTableColumn } from '@teknovate/vibeui';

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
                    [
                        'id' => 'programmatic',
                        'titleKey' => 'components.context.sections.programmatic.title',
                        'descKey' => 'components.context.sections.programmatic.desc',
                        'demo' => 'context-programmatic',
                        'code' => <<<'TSX'
import {
  Button, ContextMenu, ContextMenuContent, ContextMenuItem, ContextMenuLabel,
  bindContextMenu, closeContextMenu, openContextMenu,
} from '@teknovate/vibeui';

export function ContextProgrammatic() {
  return (
    <>
      <Button onClick={(e) => {
        const rect = e.currentTarget.getBoundingClientRect();
        openContextMenu('prog-menu', rect.left, rect.bottom + 6, { label: 'Button' });
      }}>
        openContextMenu()
      </Button>
      <Button variant="secondary" onContextMenu={bindContextMenu('prog-menu', { label: 'Right-Click' })}>
        Right-click (bindContextMenu)
      </Button>
      <Button variant="secondary" onClick={() => closeContextMenu('prog-menu')}>closeContextMenu()</Button>
      <ContextMenu id="prog-menu">
        <ContextMenuContent width="48">
          <ContextMenuLabel>Programmatic Menu</ContextMenuLabel>
          <ContextMenuItem>Inspect Record</ContextMenuItem>
          <ContextMenuItem>Export JSON</ContextMenuItem>
        </ContextMenuContent>
      </ContextMenu>
    </>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['id', 'string', '—', 'components.context.props.id'],
                    ['closeOnClick', 'boolean', 'true', 'components.context.props.closeOnClick'],
                    ['animation', "boolean | 'auto'", "'auto'", 'components.context.props.animation'],
                    ['children', 'ReactNode', 'required', 'components.context.props.children'],
                    ['className', 'string', '—', 'components.context.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'context-subcomponents',
                        'titleKey' => 'components.context.propGroups.subcomponents.title',
                        'descKey' => 'components.context.propGroups.subcomponents.desc',
                        'items' => [
                            ['ContextMenuTrigger', 'menu?, data?, HTMLAttributes<HTMLDivElement>', '—', 'components.context.propGroups.subcomponents.items.trigger'],
                            ['ContextMenuContent', "width?: '36'..'96' | 'auto' | string", '—', 'components.context.propGroups.subcomponents.items.content'],
                            ['ContextMenuItem', 'closeOnClick?, DropdownItemProps', '—', 'components.context.propGroups.subcomponents.items.item'],
                            ['ContextMenuItemDelete', "confirm?, confirmTitle?, confirmMessage?, url?, method ('DELETE'|'POST'|...), onConfirm?", '—', 'components.context.propGroups.subcomponents.items.item_delete'],
                            ['ContextMenuSub', 'children, label?', '—', 'components.context.propGroups.subcomponents.items.sub'],
                            ['ContextMenuSubTrigger', 'children', '—', 'components.context.propGroups.subcomponents.items.sub_trigger'],
                            ['ContextMenuSubItems', 'children', '—', 'components.context.propGroups.subcomponents.items.sub_items'],
                            ['ContextMenuLabel', 'HTMLAttributes<HTMLDivElement>', '—', 'components.context.propGroups.subcomponents.items.label'],
                            ['ContextMenuSeparator', '{ className?: string }', '—', 'components.context.propGroups.subcomponents.items.separator'],
                        ],
                    ],
                    [
                        'id' => 'context-imperative-helpers',
                        'titleKey' => 'components.context.propGroups.helpers.title',
                        'descKey' => 'components.context.propGroups.helpers.desc',
                        'headersKey' => 'components.context.propGroups.helpers.headers',
                        'items' => [
                            ['openContextMenu', '(menu, x, y, data?) => void', 'components.context.propGroups.helpers.items.openContextMenu'],
                            ['closeContextMenu', "(menu?: string) => void", 'components.context.propGroups.helpers.items.closeContextMenu'],
                            ['bindContextMenu', '(menu, dataOrResolver) => { onContextMenu }', 'components.context.propGroups.helpers.items.bindContextMenu'],
                            ['useContextMenuData', '<T>() => T', 'components.context.propGroups.helpers.items.useContextMenuData'],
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
import { Button, Input, Modal } from '@teknovate/vibeui';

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
import {
  Button,
  Modal,
  ModalContent,
  ModalDescription,
  ModalFooter,
  ModalHeader,
  ModalTitle,
} from '@teknovate/vibeui';

export function Example() {
  const [open, setOpen] = useState(false);

  return (
    <>
      <Button variant="secondary" onClick={() => setOpen(true)}>Open Modal</Button>
      <Modal open={open} onOpenChange={setOpen}>
        <ModalHeader>
          <ModalTitle>Settings</ModalTitle>
          <ModalDescription>Manage workspace preferences.</ModalDescription>
        </ModalHeader>
        <ModalContent>
          Dialog content rendered in the native Top Layer.
        </ModalContent>
        <ModalFooter>
          <Button variant="secondary" onClick={() => setOpen(false)}>Close</Button>
        </ModalFooter>
      </Modal>
    </>
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'basic-usage',
                        'titleKey' => 'components.modal.sections.basic_usage.title',
                        'descKey' => 'components.modal.sections.basic_usage.desc',
                        'demo' => 'modal-basic-usage',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Modal, ModalClose, ModalContent, ModalDescription, ModalFooter, ModalHeader, ModalTitle } from '@teknovate/vibeui';

export function CompoundModal() {
  const [open, setOpen] = useState(false);
  return (
    <>
      <Button variant="primary" onClick={() => setOpen(true)}>Open Simple Modal</Button>
      <Modal open={open} onOpenChange={setOpen} showClose={false}>
        <ModalHeader>
          <div className="flex items-start justify-between gap-4">
            <div>
              <ModalTitle>Welcome to Vibe UI</ModalTitle>
              <ModalDescription>Compound subcomponents keep header, body, and footer isolated.</ModalDescription>
            </div>
            <ModalClose>Close</ModalClose>
          </div>
        </ModalHeader>
        <ModalContent>
          Isolated header, content, and footer slots keep long dialogs structured.
        </ModalContent>
        <ModalFooter>
          <ModalClose>Close</ModalClose>
          <Button variant="primary" onClick={() => setOpen(false)}>Got It</Button>
        </ModalFooter>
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
import { Button, Modal, type ModalVariant } from '@teknovate/vibeui';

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
import { Modal } from '@teknovate/vibeui';

// Supports 'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl' | '3xl' | '4xl' | '5xl' | '6xl' | '7xl' | 'full' or custom class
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
import { Modal } from '@teknovate/vibeui';

export function ModalPositionsExample({ open, onOpenChange }: { open: boolean; onOpenChange: (o: boolean) => void }) {
  return (
    <>
      <Modal open={open} onOpenChange={onOpenChange} position="top" size="md" title="Top" />
      <Modal open={open} onOpenChange={onOpenChange} position="center" size="md" title="Center" />
      <Modal open={open} onOpenChange={onOpenChange} position="bottom" size="md" title="Bottom" />
    </>
  );
}
TSX,
                    ],
                    [
                        'id' => 'non-dismissible',
                        'titleKey' => 'components.modal.sections.non_dismissible.title',
                        'descKey' => 'components.modal.sections.non_dismissible.desc',
                        'demo' => 'modal-non-dismissible',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Modal } from '@teknovate/vibeui';

export function StaticConfirmModal() {
  const [open, setOpen] = useState(false);
  return (
    <>
      <Button variant="destructive" onClick={() => setOpen(true)}>Open Static Modal</Button>
      <Modal
        open={open}
        onOpenChange={setOpen}
        dismissible={false}
        showClose={false}
        size="md"
        title="Confirm Permanent Deletion"
        footer={
          <>
            <Button variant="secondary" onClick={() => setOpen(false)}>Cancel</Button>
            <Button variant="destructive" onClick={() => setOpen(false)}>Yes, Delete Now</Button>
          </>
        }
      >
        Click outside or press Escape to trigger pop feedback instead of closing.
      </Modal>
    </>
  );
}
TSX,
                    ],
                    [
                        'id' => 'animations',
                        'titleKey' => 'components.modal.sections.animations.title',
                        'descKey' => 'components.modal.sections.animations.desc',
                        'demo' => 'modal-animations',
                        'code' => <<<'TSX'
import { Modal } from '@teknovate/vibeui';

// Supports: 'fade-up' | 'pop' | 'bounce' | 'pulse' | 'wobble' | 'shake' | 'auto' | 'none' | false
export function AnimatedModal({ open, onOpenChange }) {
  return <Modal animation="pop" size="sm" open={open} onOpenChange={onOpenChange} title="Pop Entrance" />;
}
TSX,
                    ],
                    [
                        'id' => 'form-autofocus',
                        'titleKey' => 'components.modal.sections.form_autofocus.title',
                        'descKey' => 'components.modal.sections.form_autofocus.desc',
                        'demo' => 'modal-form-autofocus',
                        'code' => <<<'TSX'
import { Button, Input, Modal, ModalContent, ModalFooter, ModalHeader, ModalTitle, Select, SelectOption, VibeForm } from '@teknovate/vibeui';

export function InviteMemberModal({ open, onOpenChange }) {
  return (
    <Modal open={open} onOpenChange={onOpenChange} size="lg">
      <VibeForm onSubmit={(e) => { e.preventDefault(); onOpenChange(false); }}>
        <ModalHeader><ModalTitle>Invite Team Member</ModalTitle></ModalHeader>
        <ModalContent className="space-y-4">
          <Input name="full_name" label="Full Name" required />
          <Input name="email" type="email" label="Email Address" required />
          <Select name="role" label="Account Role">
            <SelectOption value="admin">Administrator</SelectOption>
            <SelectOption value="editor">Content Editor</SelectOption>
          </Select>
        </ModalContent>
        <ModalFooter>
          <Button type="button" variant="secondary" onClick={() => onOpenChange(false)}>Cancel</Button>
          <Button type="submit" variant="primary">Send Invite</Button>
        </ModalFooter>
      </VibeForm>
    </Modal>
  );
}
TSX,
                    ],
                    [
                        'id' => 'persistence',
                        'titleKey' => 'components.modal.sections.persistence.title',
                        'descKey' => 'components.modal.sections.persistence.desc',
                        'demo' => 'modal-persistence',
                        'code' => <<<'TSX'
import { Button, Modal, closeModal, openModal } from '@teknovate/vibeui';

export function PersistentAnnouncementModal() {
  return (
    <>
      <Button variant="secondary" onClick={() => openModal('release-v24')}>Open Persisted Modal</Button>
      <Modal
        id="release-v24"
        persist
        defaultOpen
        size="md"
        title="System Release v2.4"
        footer={<Button variant="primary" onClick={() => closeModal('release-v24')}>Close &amp; Save State</Button>}
      >
        Combine defaultOpen and persist for onboarding announcements.
      </Modal>
    </>
  );
}
TSX,
                    ],
                    [
                        'id' => 'programmatic-control',
                        'titleKey' => 'components.modal.sections.programmatic.title',
                        'descKey' => 'components.modal.sections.programmatic.desc',
                        'demo' => 'modal-programmatic',
                        'code' => <<<'TSX'
import { Button, Modal, closeAllModals, closeModal, openModal, toggleModal } from '@teknovate/vibeui';

export function ProgrammaticModalExample() {
  return (
    <>
      <Button variant="primary" onClick={() => openModal('demo-modal')}>Open</Button>
      <Button variant="secondary" onClick={() => toggleModal('demo-modal')}>Toggle</Button>
      <Button variant="secondary" onClick={() => closeAllModals()}>Close All</Button>
      <Modal id="demo-modal" size="md" title="Programmatic Modal">
        Controlled via openModal(), toggleModal(), closeModal(), and closeAllModals().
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
import { Button, Modal } from '@teknovate/vibeui';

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
                    ['open', 'boolean', 'optional (controlled)', 'components.modal.props.open'],
                    ['defaultOpen', 'boolean', 'false', 'components.modal.props.defaultOpen'],
                    ['show', 'boolean', 'false', 'components.modal.props.show'],
                    ['onOpenChange', '(open: boolean) => void', 'optional', 'components.modal.props.onOpenChange'],
                    ['dismissible', 'boolean', 'true', 'components.modal.props.dismissible'],
                    ['showClose', 'boolean', 'true', 'components.modal.props.showClose'],
                    ['dismissibleButton', 'boolean', '—', 'components.modal.props.dismissibleButton'],
                    ['persist', 'boolean', 'false', 'components.modal.props.persist'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl' | '3xl' | '4xl' | '5xl' | '6xl' | '7xl' | 'full' | string", "'2xl'", 'components.modal.props.size'],
                    ['position', "'top' | 'center' | 'bottom'", "'center'", 'components.modal.props.position'],
                    ['variant', "'default' | 'elevated' | 'container'", "'default'", 'components.modal.props.variant'],
                    ['maxWidth', 'ModalSize', "'2xl'", 'components.modal.props.maxWidth'],
                    ['animation', "'fade-up' | 'pop' | 'bounce' | 'pulse' | 'wobble' | 'shake' | 'auto' | 'none' | boolean", "'fade-up'", 'components.modal.props.animation'],
                    ['backdropClassName', 'string', '—', 'components.modal.props.backdropClassName'],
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
                            ['useDialogController', '({ open, onOpenChange, dismissible, autoFocusFirstField })', 'components.modal.propGroups.subcomponents.items.useDialogController'],
                        ],
                    ],
                    [
                        'id' => 'modal-imperative-helpers',
                        'titleKey' => 'components.modal.propGroups.helpers.title',
                        'descKey' => 'components.modal.propGroups.helpers.desc',
                        'headersKey' => 'components.modal.propGroups.helpers.headers',
                        'items' => [
                            ['openModal', '(id: string) => void', 'components.modal.propGroups.helpers.items.openModal'],
                            ['closeModal', '(id?: string) => void', 'components.modal.propGroups.helpers.items.closeModal'],
                            ['toggleModal', '(id: string) => void', 'components.modal.propGroups.helpers.items.toggleModal'],
                            ['closeAllModals', '() => void', 'components.modal.propGroups.helpers.items.closeAllModals'],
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
import { Button, Sheet } from '@teknovate/vibeui';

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
import {
  Button,
  Sheet,
  SheetClose,
  SheetContent,
  SheetDescription,
  SheetFooter,
  SheetHeader,
  SheetTitle,
} from '@teknovate/vibeui';

export function Example() {
  const [open, setOpen] = useState(false);

  return (
    <>
      <Button variant="secondary" onClick={() => setOpen(true)}>Filters</Button>
      <Sheet open={open} onOpenChange={setOpen} position="right" showClose={false}>
        <SheetHeader>
          <div className="min-w-0">
            <SheetTitle>Filter Records</SheetTitle>
            <SheetDescription>Refine table results by status and date.</SheetDescription>
          </div>
          <SheetClose className="shrink-0">Close</SheetClose>
        </SheetHeader>
        <SheetContent>
          Drawer body content.
        </SheetContent>
        <SheetFooter>
          <SheetClose>Cancel</SheetClose>
          <Button variant="primary" onClick={() => setOpen(false)}>Apply</Button>
        </SheetFooter>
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
import { Button, Sheet, type SheetPosition } from '@teknovate/vibeui';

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
                    [
                        'id' => 'resizable',
                        'titleKey' => 'components.sheet.sections.resizable.title',
                        'descKey' => 'components.sheet.sections.resizable.desc',
                        'demo' => 'sheet-resizable',
                        'code' => <<<'TSX'
import { Sheet, SheetHandle } from '@teknovate/vibeui';

export function ResizableSheet({ open, onOpenChange }) {
  return (
    <Sheet
      open={open}
      onOpenChange={onOpenChange}
      position="right"
      resizable
      resizeHandle={<svg className="size-3" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="6" r="1.5" /><circle cx="12" cy="12" r="1.5" /><circle cx="12" cy="18" r="1.5" /></svg>}
      minSize={280}
      maxSize={640}
      title="Resizable Drawer"
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'bottom-sheet',
                        'titleKey' => 'components.sheet.sections.bottom_sheet.title',
                        'descKey' => 'components.sheet.sections.bottom_sheet.desc',
                        'demo' => 'sheet-mobile-bottom',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Sheet, SheetContent, SheetFooter, SheetHandle, SheetHeader } from '@teknovate/vibeui';

export function MobileBottomSheet({ open, onOpenChange }) {
  return (
    <Sheet
      open={open}
      onOpenChange={onOpenChange}
      position="bottom"
      layout="fixed"
      resizable
      size={280}
      minSize={160}
      maxSize={420}
      showClose={false}
      className="rounded-t-3xl border-t border-x border-border shadow-2xl bg-card"
    >
      <SheetHandle className="mt-1.5" />
      <SheetHeader className="px-5 py-2 border-b-0">Action Menu</SheetHeader>
      <SheetContent className="px-4 py-1">...</SheetContent>
      <SheetFooter className="px-5 py-3">
        <Button variant="secondary" className="w-full rounded-full" onClick={() => onOpenChange(false)}>
          Close Menu
        </Button>
      </SheetFooter>
    </Sheet>
  );
}
TSX,
                    ],
                    [
                        'id' => 'behaviors-layouts',
                        'titleKey' => 'components.sheet.sections.behaviors_layouts.title',
                        'descKey' => 'components.sheet.sections.behaviors_layouts.desc',
                        'demo' => 'sheet-behaviors-layouts',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Sheet } from '@teknovate/vibeui';

export function MinifiableSidebarSheet({ open, onOpenChange }) {
  const [minified, setMinified] = useState(false);
  return <Sheet open={open} onOpenChange={onOpenChange} variant="sidebar" position="left" behavior="minify" minified={minified} onMinifiedChange={setMinified} />;
}
TSX,
                    ],
                    [
                        'id' => 'persist-animations',
                        'titleKey' => 'components.sheet.sections.persist_animations.title',
                        'descKey' => 'components.sheet.sections.persist_animations.desc',
                        'demo' => 'sheet-persist-animations',
                        'code' => <<<'TSX'
import { Sheet } from '@teknovate/vibeui';

export function PersistentAnimatedSheet({ open, onOpenChange }) {
  return <Sheet id="filters-drawer" persist open={open} onOpenChange={onOpenChange} animation="pop" backdrop={false} title="Filters" />;
}
TSX,
                    ],
                    [
                        'id' => 'basic-usage',
                        'titleKey' => 'components.sheet.sections.basic_usage.title',
                        'descKey' => 'components.sheet.sections.basic_usage.desc',
                        'demo' => 'sheet-basic-usage',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Sheet, SheetClose, SheetContent, SheetDescription, SheetFooter, SheetHeader, SheetTitle } from '@teknovate/vibeui';

export function CompoundSheet() {
  const [open, setOpen] = useState(false);
  return (
    <>
      <Button variant="primary" onClick={() => setOpen(true)}>Open Compound Sheet</Button>
      <Sheet open={open} onOpenChange={setOpen} showClose={false}>
        <SheetHeader>
          <div>
            <SheetTitle>Inspector Panel</SheetTitle>
            <SheetDescription>Composed with SheetHeader, SheetContent, and SheetFooter.</SheetDescription>
          </div>
          <SheetClose>Close</SheetClose>
        </SheetHeader>
        <SheetContent>Slide-over body content.</SheetContent>
        <SheetFooter>
          <SheetClose>Cancel</SheetClose>
          <Button variant="primary" onClick={() => setOpen(false)}>Save</Button>
        </SheetFooter>
      </Sheet>
    </>
  );
}
TSX,
                    ],
                    [
                        'id' => 'show-toggle',
                        'titleKey' => 'components.sheet.sections.show_toggle.title',
                        'descKey' => 'components.sheet.sections.show_toggle.desc',
                        'demo' => 'sheet-show-toggle',
                        'code' => <<<'TSX'
import { Sheet } from '@teknovate/vibeui';

export function ToggleEdgeSheet() {
  return <Sheet layout="relative" position="left" variant="sidebar" size={210} showToggle title="Navigation">Menu</Sheet>;
}
TSX,
                    ],
                    [
                        'id' => 'outside-click',
                        'titleKey' => 'components.sheet.sections.outside_click.title',
                        'descKey' => 'components.sheet.sections.outside_click.desc',
                        'demo' => 'sheet-outside-click',
                        'code' => <<<'TSX'
import { Sheet } from '@teknovate/vibeui';

export function NoBackdropSheet({ open, onOpenChange }) {
  return <Sheet open={open} onOpenChange={onOpenChange} backdrop={false} closeOnOutsideClick title="Backdrop Off" />;
}
TSX,
                    ],
                    [
                        'id' => 'programmatic-control',
                        'titleKey' => 'components.sheet.sections.programmatic.title',
                        'descKey' => 'components.sheet.sections.programmatic.desc',
                        'demo' => 'sheet-programmatic',
                        'code' => <<<'TSX'
import { Button, Sheet, closeAllSheets, closeSheet, openSheet, toggleSheet } from '@teknovate/vibeui';

export function ProgrammaticSheet() {
  return (
    <>
      <Button variant="primary" onClick={() => openSheet('inspector')}>Open</Button>
      <Button variant="secondary" onClick={() => toggleSheet('inspector')}>Toggle</Button>
      <Button variant="secondary" onClick={() => closeAllSheets()}>Close All</Button>
      <Sheet id="inspector" defaultOpen={false} title="Programmatic Sheet" />
    </>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sheet-group-one',
                        'titleKey' => 'components.sheet.sections.group_one.title',
                        'descKey' => 'components.sheet.sections.group_one.desc',
                        'demo' => 'sheet-group-one',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Sheet, SheetGroup, closeSheetGroup, closeTopSheet } from '@teknovate/vibeui';

export function StackedSheetsOne() {
  const [order, setOrder] = useState(false);
  const [customer, setCustomer] = useState(false);
  const [address, setAddress] = useState(false);

  return (
    <>
      <Button variant="primary" onClick={() => setOrder(true)}>Open Order Stack</Button>
      <Button variant="secondary" onClick={() => { setOrder(true); setCustomer(true); setAddress(true); }}>
        Open All 3 Sheets
      </Button>
      <SheetGroup id="order-group" closeMode="one">
        <Sheet open={order} onOpenChange={setOrder} size="lg" title="Order #1024">
          <Button variant="secondary" onClick={() => setCustomer(true)}>View Customer</Button>
        </Sheet>
        <Sheet open={customer} onOpenChange={setCustomer} size="md" title="Customer Details">
          <Button variant="secondary" onClick={() => setAddress(true)}>View Address</Button>
        </Sheet>
        <Sheet
          open={address}
          onOpenChange={setAddress}
          size="sm"
          title="Shipping Address"
          footer={
            <>
              <Button variant="secondary" onClick={() => closeTopSheet('order-group')}>Close Top</Button>
              <Button variant="primary" onClick={() => closeSheetGroup('order-group')}>Close All</Button>
            </>
          }
        />
      </SheetGroup>
    </>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sheet-group-all',
                        'titleKey' => 'components.sheet.sections.group_all.title',
                        'descKey' => 'components.sheet.sections.group_all.desc',
                        'demo' => 'sheet-group-all',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Sheet, SheetGroup } from '@teknovate/vibeui';

export function StackedSheetsAll() {
  const [filter, setFilter] = useState(false);
  const [date, setDate] = useState(false);
  const [sort, setSort] = useState(false);

  return (
    <>
      <Button variant="primary" onClick={() => setFilter(true)}>Open Filter Stack</Button>
      <Button variant="secondary" onClick={() => { setFilter(true); setDate(true); setSort(true); }}>
        Open All 3 Sheets
      </Button>
      <SheetGroup id="filter-group" closeMode="all" escapeMode="one">
        <Sheet open={filter} onOpenChange={setFilter} size="lg" title="Filters" />
        <Sheet open={date} onOpenChange={setDate} size="md" title="Date Range" />
        <Sheet open={sort} onOpenChange={setSort} size="sm" title="Sort Order" />
      </SheetGroup>
    </>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sheet-group-sizing',
                        'titleKey' => 'components.sheet.sections.group_sizing.title',
                        'descKey' => 'components.sheet.sections.group_sizing.desc',
                        'demo' => 'sheet-group-one',
                        'code' => <<<'TSX'
import { Sheet, SheetGroup } from '@teknovate/vibeui';

export function SizedSheetStack({ s1, s2, s3, setS1, setS2, setS3 }) {
  return (
    <SheetGroup id="sized-stack" closeMode="one" offset={24} maxVisibleDepth={3}>
      {/* Layer 1 (widest / back): 500px */}
      <Sheet open={s1} onOpenChange={setS1} size="lg" title="Order" />
      {/* Layer 2 (middle): custom 420px */}
      <Sheet open={s2} onOpenChange={setS2} size={420} title="Customer" />
      {/* Layer 3 (front): 300px */}
      <Sheet open={s3} onOpenChange={setS3} size="sm" title="Address" />
    </SheetGroup>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['id', 'string', 'React.useId()', 'components.sheet.props.id'],
                    ['group', 'string', '—', 'components.sheet.props.group'],
                    ['open', 'boolean', '—', 'components.sheet.props.open'],
                    ['defaultOpen', 'boolean', 'true', 'components.sheet.props.defaultOpen'],
                    ['onOpenChange', '(open: boolean) => void', '—', 'components.sheet.props.onOpenChange'],
                    ['position', "'right' | 'left' | 'top' | 'bottom'", "'right'", 'components.sheet.props.position'],
                    ['size', "'sm' | 'md' | 'lg' | 'xl' | '2xl' | 'full' | number", "'md'", 'components.sheet.props.size'],
                    ['variant', "'default' | 'card' | 'muted' | 'sidebar'", "'default'", 'components.sheet.props.variant'],
                    ['layout', "'fixed' | 'absolute' | 'relative' | 'sticky'", "'fixed'", 'components.sheet.props.layout'],
                    ['behavior', "'collapsible' | 'static' | 'minify'", "'collapsible'", 'components.sheet.props.behavior'],
                    ['animation', "'slide' | 'fade-up' | 'pop' | 'bounce' | 'shake' | 'pulse' | 'wobble' | 'auto' | 'none' | boolean", "'slide'", 'components.sheet.props.animation'],
                    ['resizable', 'boolean', 'false', 'components.sheet.props.resizable'],
                    ['resizeHandle', "'auto' | 'edge' | 'both' | 'none' | false | ReactNode", "'auto'", 'components.sheet.props.resizeHandle'],
                    ['showToggle', 'boolean', 'false', 'components.sheet.props.showToggle'],
                    ['minSize', 'number', '180', 'components.sheet.props.minSize'],
                    ['maxSize', 'number', '640', 'components.sheet.props.maxSize'],
                    ['minifiedSize', 'number', '80', 'components.sheet.props.minifiedSize'],
                    ['minified', 'boolean', '—', 'components.sheet.props.minified'],
                    ['onMinifiedChange', '(minified: boolean) => void', '—', 'components.sheet.props.onMinifiedChange'],
                    ['persist', 'boolean', 'false', 'components.sheet.props.persist'],
                    ['backdrop', 'boolean', 'true', 'components.sheet.props.backdrop'],
                    ['backdropClassName', 'string', '—', 'components.sheet.props.backdropClassName'],
                    ['dismissible', 'boolean', 'true', 'components.sheet.props.dismissible'],
                    ['closeOnOutsideClick', 'boolean', '—', 'components.sheet.props.closeOnOutsideClick'],
                    ['showClose', 'boolean', 'true', 'components.sheet.props.showClose'],
                    ['dismissibleButton', 'boolean', '—', 'components.sheet.props.dismissibleButton'],
                    ['title', 'ReactNode', '—', 'components.sheet.props.title'],
                    ['description', 'ReactNode', '—', 'components.sheet.props.description'],
                    ['footer', 'ReactNode', '—', 'components.sheet.props.footer'],
                    ['className', 'string', '—', 'components.sheet.props.className'],
                    ['children', 'ReactNode', '—', 'components.sheet.props.children'],
                ],
                'propGroups' => [
                    [
                        'id' => 'sheet-group-props',
                        'titleKey' => 'components.sheet.propGroups.groupProps.title',
                        'descKey' => 'components.sheet.propGroups.groupProps.desc',
                        'headersKey' => 'components.sheet.propGroups.groupProps.headers',
                        'items' => [
                            ['id', 'string', 'React.useId()', 'components.sheet.propGroups.groupProps.items.id'],
                            ['closeMode', "'one' | 'all'", "'one'", 'components.sheet.propGroups.groupProps.items.closeMode'],
                            ['escapeMode', "'one' | 'all'", 'closeMode', 'components.sheet.propGroups.groupProps.items.escapeMode'],
                            ['stackedEffect', 'boolean', 'true', 'components.sheet.propGroups.groupProps.items.stackedEffect'],
                            ['singleBackdrop', 'boolean', 'true', 'components.sheet.propGroups.groupProps.items.singleBackdrop'],
                            ['underlayClick', "'dismiss' | 'focus'", "'dismiss'", 'components.sheet.propGroups.groupProps.items.underlayClick'],
                            ['offset', 'number', '16', 'components.sheet.propGroups.groupProps.items.offset'],
                            ['maxVisibleDepth', 'number', '3', 'components.sheet.propGroups.groupProps.items.maxVisibleDepth'],
                            ['baseZIndex', 'number', '60', 'components.sheet.propGroups.groupProps.items.baseZIndex'],
                            ['zStep', 'number', '10', 'components.sheet.propGroups.groupProps.items.zStep'],
                        ],
                    ],
                    [
                        'id' => 'sheet-subcomponents',
                        'titleKey' => 'components.sheet.propGroups.subcomponents.title',
                        'descKey' => 'components.sheet.propGroups.subcomponents.desc',
                        'headersKey' => 'components.sheet.propGroups.subcomponents.headers',
                        'items' => [
                            ['SheetGroup', 'SheetGroupProps', 'components.sheet.propGroups.subcomponents.items.SheetGroup'],
                            ['SheetHeader', 'HTMLAttributes<HTMLDivElement>', 'components.sheet.propGroups.subcomponents.items.SheetHeader'],
                            ['SheetTitle', 'HTMLAttributes<HTMLHeadingElement>', 'components.sheet.propGroups.subcomponents.items.SheetTitle'],
                            ['SheetDescription', 'HTMLAttributes<HTMLParagraphElement>', 'components.sheet.propGroups.subcomponents.items.SheetDescription'],
                            ['SheetContent', 'HTMLAttributes<HTMLDivElement>', 'components.sheet.propGroups.subcomponents.items.SheetContent'],
                            ['SheetFooter', 'HTMLAttributes<HTMLDivElement>', 'components.sheet.propGroups.subcomponents.items.SheetFooter'],
                            ['SheetClose', 'ButtonHTMLAttributes<HTMLButtonElement>', 'components.sheet.propGroups.subcomponents.items.SheetClose'],
                            ['SheetHandle', 'SheetHandleProps', 'components.sheet.propGroups.subcomponents.items.SheetHandle'],
                            ['SheetResizeHandle', 'SheetResizeHandleProps', 'components.sheet.propGroups.subcomponents.items.SheetResizeHandle'],
                        ],
                    ],
                    [
                        'id' => 'sheet-imperative-helpers',
                        'titleKey' => 'components.sheet.propGroups.helpers.title',
                        'descKey' => 'components.sheet.propGroups.helpers.desc',
                        'headersKey' => 'components.sheet.propGroups.helpers.headers',
                        'items' => [
                            ['openSheet', '(id: string) => void', 'components.sheet.propGroups.helpers.items.openSheet'],
                            ['closeSheet', '(id?: string) => void', 'components.sheet.propGroups.helpers.items.closeSheet'],
                            ['toggleSheet', '(id: string) => void', 'components.sheet.propGroups.helpers.items.toggleSheet'],
                            ['closeAllSheets', '() => void', 'components.sheet.propGroups.helpers.items.closeAllSheets'],
                            ['closeSheetGroup', '(groupId: string) => void', 'components.sheet.propGroups.helpers.items.closeSheetGroup'],
                            ['closeTopSheet', '(groupId: string) => void', 'components.sheet.propGroups.helpers.items.closeTopSheet'],
                            ['getSheetGroupStack', '(groupId: string) => string[]', 'components.sheet.propGroups.helpers.items.getSheetGroupStack'],
                            ['getSheetGroupCount', '(groupId: string) => number', 'components.sheet.propGroups.helpers.items.getSheetGroupCount'],
                            ['getSheetGroupTop', '(groupId: string) => string | null', 'components.sheet.propGroups.helpers.items.getSheetGroupTop'],
                        ],
                    ],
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
import { Tabs, TabsList, TabsPanel, TabsPanels, TabsTrigger } from '@teknovate/vibeui';

export function TabsOverview() {
  return (
    <Tabs defaultValue="general">
      <TabsList>
        <TabsTrigger value="general" badge={2}>General</TabsTrigger>
        <TabsTrigger value="security">Security</TabsTrigger>
        <TabsTrigger value="tokens" badge="New">API Tokens</TabsTrigger>
      </TabsList>
      <TabsPanels>
        <TabsPanel value="general">General workspace configuration.</TabsPanel>
        <TabsPanel value="security">WebAuthn passkeys and 2FA rules.</TabsPanel>
        <TabsPanel value="tokens">Scoped API bearer keys.</TabsPanel>
      </TabsPanels>
    </Tabs>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.tabs.usage.desc',
                    'code' => <<<'TSX'
import { Tabs, TabsList, TabsPanel, TabsPanels, TabsTrigger } from '@teknovate/vibeui';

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
                        'id' => 'layouts-card',
                        'titleKey' => 'components.tabs.sections.layoutsCard.title',
                        'descKey' => 'components.tabs.sections.layoutsCard.desc',
                        'demo' => 'tabs-layouts-card',
                        'code' => <<<'TSX'
import { Card, CardContent, CardHeader, CardTitle, Tabs, TabsList, TabsPanel, TabsPanels, TabsTrigger } from '@teknovate/vibeui';

export function WorkspaceTabsCard() {
  return (
    <Card>
      <CardHeader>
        <CardTitle>Workspace Settings</CardTitle>
      </CardHeader>
      <CardContent>
        <Tabs defaultValue="general" layout="cols" variant="sidebar">
          <TabsList mobileTitle="Workspace section">
            <TabsTrigger value="general">General</TabsTrigger>
            <TabsTrigger value="security" badge="2FA">Security</TabsTrigger>
            <TabsTrigger value="billing">Plan & Quotas</TabsTrigger>
          </TabsList>
          <TabsPanels>
            <TabsPanel value="general">Organization settings</TabsPanel>
            <TabsPanel value="security">Hardware passkey enforcement</TabsPanel>
            <TabsPanel value="billing">Enterprise quotas</TabsPanel>
          </TabsPanels>
        </Tabs>
      </CardContent>
    </Card>
  );
}
TSX,
                    ],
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
import { Tabs, TabsList, TabsPanel, TabsPanels, TabsTrigger } from '@teknovate/vibeui';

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
                        'id' => 'icons-badges',
                        'titleKey' => 'components.tabs.sections.iconsBadges.title',
                        'descKey' => 'components.tabs.sections.iconsBadges.desc',
                        'demo' => 'tabs-icons-badges',
                        'code' => <<<'TSX'
import { Tabs, TabsList, TabsPanel, TabsPanels, TabsTrigger } from '@teknovate/vibeui';

export function TabsWithIconsAndLazyPanel() {
  return (
    <Tabs defaultValue="profile" variant="underline">
      <TabsList>
        <TabsTrigger value="profile" icon={<UserIcon />}>Profile</TabsTrigger>
        <TabsTrigger value="alerts" icon={<BellIcon />} badge={3} badgeVariant="warning">Alerts</TabsTrigger>
        <TabsTrigger value="telemetry" badge="Lazy" badgeVariant="info">Telemetry</TabsTrigger>
      </TabsList>
      <TabsPanels>
        <TabsPanel value="profile">User settings</TabsPanel>
        <TabsPanel value="alerts">Alert rules</TabsPanel>
        <TabsPanel value="telemetry" lazy><HeavyCharts /></TabsPanel>
      </TabsPanels>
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
import { Tabs, TabsList, TabsPanel, TabsPanels, TabsTrigger } from '@teknovate/vibeui';

export function ControlledFittedTabs() {
  const [tab, setTab] = useState('api');
  return (
    <Tabs value={tab} onValueChange={setTab} fitted variant="pill">
      <TabsList grow>
        <TabsTrigger value="api" badge="v3">API Routes</TabsTrigger>
        <TabsTrigger value="webhooks" badge={4} badgeVariant="info">Webhooks</TabsTrigger>
        <TabsTrigger value="billing" disabled>Billing (Locked)</TabsTrigger>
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
                    [
                        'id' => 'persistence',
                        'titleKey' => 'components.tabs.sections.persistence.title',
                        'descKey' => 'components.tabs.sections.persistence.desc',
                        'demo' => 'tabs-persistence',
                        'code' => <<<'TSX'
import { Tabs, TabsList, TabsPanel, TabsPanels, TabsTrigger } from '@teknovate/vibeui';

export function PersistentUrlTabs() {
  return (
    <Tabs id="workspace-tabs" defaultValue="overview" persist syncUrl="tab" mobileMode="collapsible" variant="button">
      <TabsList mobileTitle="Select persisted view">
        <TabsTrigger value="overview">Overview</TabsTrigger>
        <TabsTrigger value="deploys">Deploys</TabsTrigger>
        <TabsTrigger value="audit">Audit Log</TabsTrigger>
      </TabsList>
      <TabsPanels>
        <TabsPanel value="overview">Saved to localStorage and synced to ?tab=overview</TabsPanel>
        <TabsPanel value="deploys">Deploys view</TabsPanel>
        <TabsPanel value="audit">Audit view</TabsPanel>
      </TabsPanels>
    </Tabs>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['id', 'string', 'Auto useId', 'components.tabs.props.id'],
                    ['value', 'string', '—', 'components.tabs.props.value'],
                    ['selected', 'string', '—', 'components.tabs.props.selected'],
                    ['defaultValue', 'string', "''", 'components.tabs.props.defaultValue'],
                    ['default', 'string', "''", 'components.tabs.props.default'],
                    ['onValueChange', '(value: string) => void', '—', 'components.tabs.props.onValueChange'],
                    ['variant', "'pill' | 'underline' | 'button' | 'sidebar'", "'pill'", 'components.tabs.props.variant'],
                    ['layout', "'rows' | 'cols'", "'rows'", 'components.tabs.props.layout'],
                    ['orientation', "'horizontal' | 'vertical'", "'horizontal'", 'components.tabs.props.orientation'],
                    ['mobileMode', "'auto' | 'collapsible' | 'scroll' | 'stack'", "'auto'", 'components.tabs.props.mobileMode'],
                    ['persist', 'boolean', 'false', 'components.tabs.props.persist'],
                    ['syncUrl', 'boolean | string', 'false', 'components.tabs.props.syncUrl'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.tabs.props.size'],
                    ['fitted', 'boolean', 'false', 'components.tabs.props.fitted'],
                    ['animation', "boolean | 'auto'", "'auto'", 'components.tabs.props.animation'],
                    ['className', 'string', '—', 'components.tabs.props.className'],
                    ['children', 'ReactNode', '—', 'components.tabs.props.children'],
                ],
                'propGroups' => [
                    [
                        'id' => 'tabs-list-props',
                        'titleKey' => 'components.tabs.propGroups.list.title',
                        'descKey' => 'components.tabs.propGroups.list.desc',
                        'items' => [
                            ['fitted', 'boolean', 'false', 'components.tabs.propGroups.list.props.fitted'],
                            ['grow', 'boolean', 'false', 'components.tabs.propGroups.list.props.grow'],
                            ['footer', 'ReactNode', '—', 'components.tabs.propGroups.list.props.footer'],
                            ['label', 'string', '—', 'components.tabs.propGroups.list.props.label'],
                            ['mobileTitle', 'string', "'Select tab'", 'components.tabs.propGroups.list.props.mobileTitle'],
                            ['className', 'string', '—', 'components.tabs.propGroups.list.props.className'],
                        ],
                    ],
                    [
                        'id' => 'tabs-trigger-props',
                        'titleKey' => 'components.tabs.propGroups.trigger.title',
                        'descKey' => 'components.tabs.propGroups.trigger.desc',
                        'items' => [
                            ['value', 'string', 'required', 'components.tabs.propGroups.trigger.props.value'],
                            ['icon', 'ReactNode', '—', 'components.tabs.propGroups.trigger.props.icon'],
                            ['right', 'ReactNode', '—', 'components.tabs.propGroups.trigger.props.right'],
                            ['badge', 'string | number', '—', 'components.tabs.propGroups.trigger.props.badge'],
                            ['badgeVariant', "'default' | 'secondary' | 'outline' | 'destructive' | 'success' | 'warning' | 'info'", "'secondary'", 'components.tabs.propGroups.trigger.props.badgeVariant'],
                            ['href', 'string', '—', 'components.tabs.propGroups.trigger.props.href'],
                            ['target', 'string', '—', 'components.tabs.propGroups.trigger.props.target'],
                            ['rel', 'string', '—', 'components.tabs.propGroups.trigger.props.rel'],
                            ['activeVariant', 'TabsButtonVariant', '—', 'components.tabs.propGroups.trigger.props.activeVariant'],
                            ['inactiveVariant', 'TabsButtonVariant', '—', 'components.tabs.propGroups.trigger.props.inactiveVariant'],
                            ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", 'Inherit', 'components.tabs.propGroups.trigger.props.size'],
                            ['disabled', 'boolean', 'false', 'components.tabs.propGroups.trigger.props.disabled'],
                            ['className', 'string', '—', 'components.tabs.propGroups.trigger.props.className'],
                        ],
                    ],
                    [
                        'id' => 'tabs-panel-props',
                        'titleKey' => 'components.tabs.propGroups.panel.title',
                        'descKey' => 'components.tabs.propGroups.panel.desc',
                        'items' => [
                            ['value', 'string', 'required', 'components.tabs.propGroups.panel.props.value'],
                            ['lazy', 'boolean', 'false', 'components.tabs.propGroups.panel.props.lazy'],
                            ['className', 'string', '—', 'components.tabs.propGroups.panel.props.className'],
                        ],
                    ],
                    [
                        'id' => 'tabs-subcomponents',
                        'titleKey' => 'components.tabs.propGroups.subcomponents.title',
                        'descKey' => 'components.tabs.propGroups.subcomponents.desc',
                        'headersKey' => 'components.tabs.propGroups.subcomponents.headers',
                        'items' => [
                            ['TabsList', 'role="tablist" + mobile collapsible', 'components.tabs.propGroups.subcomponents.items.TabsList'],
                            ['TabsTrigger', 'Aliases: TabsItem, Tab', 'components.tabs.propGroups.subcomponents.items.TabsTrigger'],
                            ['TabsPanels', 'Alias: TabsContent', 'components.tabs.propGroups.subcomponents.items.TabsPanels'],
                            ['TabsPanel', 'role="tabpanel" + beforematch', 'components.tabs.propGroups.subcomponents.items.TabsPanel'],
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
import { Accordion, AccordionItem } from '@teknovate/vibeui';

export function AccordionOverview() {
  return (
    <Accordion type="single" collapsible variant="card">
      <AccordionItem title="Does Vibe UI React require PHP?" defaultOpen>No — ships pure TypeScript components.</AccordionItem>
      <AccordionItem title="Can I copy editable TSX files?">Yes — run npx vibe add.</AccordionItem>
      <AccordionItem title="Disabled section" disabled>Locked content.</AccordionItem>
    </Accordion>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.accordion.usage.desc',
                    'code' => <<<'TSX'
import { Accordion, AccordionItem } from '@teknovate/vibeui';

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
                        'id' => 'basic-usage',
                        'titleKey' => 'components.accordion.sections.basic_usage.title',
                        'descKey' => 'components.accordion.sections.basic_usage.desc',
                        'demo' => 'accordion-basic',
                        'code' => <<<'TSX'
import { Accordion, AccordionItem } from '@teknovate/vibeui';

export function AccordionBasic() {
  return (
    <Accordion type="single" collapsible defaultValue="q1">
      <AccordionItem value="q1" title="What is Vibe UI React?">Pure TypeScript + Tailwind v4 components sharing Vibe UI design tokens.</AccordionItem>
      <AccordionItem value="q2" title="How are theme colors customized?">Configure OKLCH custom properties once in your CSS layer.</AccordionItem>
    </Accordion>
  );
}
TSX,
                    ],
                    [
                        'id' => 'composable',
                        'titleKey' => 'components.accordion.sections.composable.title',
                        'descKey' => 'components.accordion.sections.composable.desc',
                        'demo' => 'accordion-composable',
                        'code' => <<<'TSX'
import { Accordion, AccordionContent, AccordionHeading, AccordionItem } from '@teknovate/vibeui';

export function ComposableAccordion() {
  return (
    <Accordion type="single" collapsible>
      <AccordionItem value="shorthand" title="Shorthand Item" defaultOpen>
        Uses title prop shorthand.
      </AccordionItem>
      <AccordionItem value="granular">
        <AccordionHeading headingLevel="h4" subtitle="Custom trigger region" badge="Composable" badgeVariant="info">
          Granular AccordionHeading
        </AccordionHeading>
        <AccordionContent forceMount>
          Revealed via hidden="until-found" and kept mounted with forceMount.
        </AccordionContent>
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
import { Accordion, AccordionItem } from '@teknovate/vibeui';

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
                        'id' => 'icons-badges',
                        'titleKey' => 'components.accordion.sections.iconsBadges.title',
                        'descKey' => 'components.accordion.sections.iconsBadges.desc',
                        'demo' => 'accordion-icons-badges',
                        'code' => <<<'TSX'
import { Accordion, AccordionItem } from '@teknovate/vibeui';

export function RichAccordionHeaders() {
  return (
    <Accordion variant="separated">
      <AccordionItem
        title="Production API Keys"
        subtitle="Bearer token rotation and IP allowlists"
        icon={<KeyIcon />}
        badge="Active"
        badgeVariant="success"
        defaultOpen
      >
        Rotate server-side secret tokens without downtime.
      </AccordionItem>
    </Accordion>
  );
}
TSX,
                    ],
                    [
                        'id' => 'actions',
                        'titleKey' => 'components.toast.sections.actions.title',
                        'descKey' => 'components.toast.sections.actions.desc',
                        'demo' => 'toast-actions',
                        'code' => <<<'TSX'
import { Button, useVibeToast } from '@teknovate/vibeui';

export function ToastActionsExample() {
  const toast = useVibeToast();

  return (
    <div className="flex flex-wrap gap-2">
      <Button
        variant="secondary"
        onClick={() =>
          toast.success('Archived Q4-Roadmap.md cleanly.', {
            title: 'Document Archived',
            keepTitle: true,
            action: { label: 'Undo', onClick: () => toast.info('Restored.') },
          })
        }
      >
        Archive + Undo
      </Button>
      <Button
        variant="secondary"
        onClick={() =>
          toast.info('Invited to Core Design.', {
            title: 'Team Invitation',
            actions: [
              { label: 'View Docs', href: '#toast-api-hooks' },
              { label: 'Accept', variant: 'primary', onClick: () => toast.success('Accepted!') },
            ],
          })
        }
      >
        Multi Actions
      </Button>
    </div>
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
import { Accordion, AccordionItem } from '@teknovate/vibeui';

export function AccordionOptions() {
  return (
    <div className="space-y-4">
      <Accordion type="multiple" variant="card" chevronPosition="left">
        <AccordionItem title="Open by Default" defaultOpen>Simultaneous panel expansion enabled.</AccordionItem>
        <AccordionItem title="Disabled Panel" disabled>Cannot be expanded.</AccordionItem>
      </Accordion>
      <Accordion type="single" collapsible={false} chevron={false} variant="filled">
        <AccordionItem title="Always One Panel Open" defaultOpen>Cannot collapse all items.</AccordionItem>
        <AccordionItem title="Second Locked Panel">Switch active item.</AccordionItem>
      </Accordion>
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['type', "'single' | 'multiple'", "'single'", 'components.accordion.props.type'],
                    ['collapsible', 'boolean', 'true', 'components.accordion.props.collapsible'],
                    ['disabled', 'boolean', 'false', 'components.accordion.props.disabled'],
                    ['variant', "'default' | 'separated' | 'card' | 'flush' | 'filled' | 'muted'", "'default'", 'components.accordion.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.accordion.props.size'],
                    ['chevron', 'boolean', 'true', 'components.accordion.props.chevron'],
                    ['chevronPosition', "'left' | 'right'", "'right'", 'components.accordion.props.chevronPosition'],
                    ['value', 'string | string[]', '—', 'components.accordion.props.value'],
                    ['selected', 'string | string[]', '—', 'components.accordion.props.selected'],
                    ['defaultValue', 'string | string[]', '—', 'components.accordion.props.defaultValue'],
                    ['onValueChange', '(value: string | string[]) => void', '—', 'components.accordion.props.onValueChange'],
                    ['animation', "boolean | 'auto'", "'auto'", 'components.accordion.props.animation'],
                    ['className', 'string', '—', 'components.accordion.props.className'],
                    ['children', 'ReactNode', '—', 'components.accordion.props.children'],
                ],
                'propGroups' => [
                    [
                        'id' => 'accordion-item-props',
                        'titleKey' => 'components.accordion.propGroups.item.title',
                        'descKey' => 'components.accordion.propGroups.item.desc',
                        'items' => [
                            ['value', 'string', 'Auto useId', 'components.accordion.propGroups.item.props.value'],
                            ['title', 'ReactNode', '—', 'components.accordion.propGroups.item.props.title'],
                            ['subtitle', 'ReactNode', '—', 'components.accordion.propGroups.item.props.subtitle'],
                            ['icon', 'ReactNode', '—', 'components.accordion.propGroups.item.props.icon'],
                            ['badge', 'ReactNode', '—', 'components.accordion.propGroups.item.props.badge'],
                            ['badgeVariant', "'default' | 'secondary' | 'outline' | 'destructive' | 'success' | 'warning' | 'info'", "'secondary'", 'components.accordion.propGroups.item.props.badgeVariant'],
                            ['defaultOpen', 'boolean', 'false', 'components.accordion.propGroups.item.props.defaultOpen'],
                            ['open', 'boolean', '—', 'components.accordion.propGroups.item.props.open'],
                            ['disabled', 'boolean', 'false', 'components.accordion.propGroups.item.props.disabled'],
                            ['headingLevel', "'h2' | 'h3' | 'h4' | 'h5' | 'h6' | 'div'", "'h3'", 'components.accordion.propGroups.item.props.headingLevel'],
                            ['children', 'ReactNode', 'required', 'components.accordion.propGroups.item.props.children'],
                            ['className', 'string', '—', 'components.accordion.propGroups.item.props.className'],
                        ],
                    ],
                    [
                        'id' => 'accordion-heading-content-props',
                        'titleKey' => 'components.accordion.propGroups.headingContent.title',
                        'descKey' => 'components.accordion.propGroups.headingContent.desc',
                        'items' => [
                            ['headingLevel', "'h2' | 'h3' | 'h4' | 'h5' | 'h6' | 'div'", "'h3'", 'components.accordion.propGroups.headingContent.props.headingLevel'],
                            ['subtitle', 'ReactNode', '—', 'components.accordion.propGroups.headingContent.props.subtitle'],
                            ['icon', 'ReactNode', '—', 'components.accordion.propGroups.headingContent.props.icon'],
                            ['badge', 'ReactNode', '—', 'components.accordion.propGroups.headingContent.props.badge'],
                            ['badgeVariant', 'BadgeVariant', "'secondary'", 'components.accordion.propGroups.headingContent.props.badgeVariant'],
                            ['chevron', 'boolean', 'Inherit', 'components.accordion.propGroups.headingContent.props.chevron'],
                            ['chevronPosition', "'left' | 'right'", 'Inherit', 'components.accordion.propGroups.headingContent.props.chevronPosition'],
                            ['forceMount', 'boolean', 'false', 'components.accordion.propGroups.headingContent.props.forceMount'],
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
import { Stepper } from '@teknovate/vibeui';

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
import { Stepper } from '@teknovate/vibeui';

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
                        'id' => 'compound',
                        'titleKey' => 'components.stepper.sections.compound.title',
                        'descKey' => 'components.stepper.sections.compound.desc',
                        'demo' => 'stepper-compound',
                        'code' => <<<'TSX'
import {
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
} from '@teknovate/vibeui';

export function WizardStepper() {
  return (
    <Stepper defaultStep="account" onFinish={() => alert('Done!')}>
      <StepperHeader>
        <StepperStep value="account" title="Organization" description="Company details" />
        <StepperStep value="region" title="Cluster Region" description="Edge placement" />
        <StepperStep value="launch" title="Review" description="Launch wizard" />
      </StepperHeader>
      <StepperPanels>
        <StepperPanel value="account"><Input label="Organization" /></StepperPanel>
        <StepperPanel value="region">Region summary</StepperPanel>
        <StepperPanel value="launch">Ready to launch</StepperPanel>
      </StepperPanels>
      <StepperActions>
        <StepperPrevious />
        <StepperNext>Continue</StepperNext>
        <StepperFinish>Finish Setup</StepperFinish>
      </StepperActions>
    </Stepper>
  );
}
TSX,
                    ],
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
import { Stepper } from '@teknovate/vibeui';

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
import { Button, Stepper } from '@teknovate/vibeui';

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
        <Button variant="secondary" onClick={() => setStep((s) => Math.max(0, s - 1))}>Previous</Button>
        <Button variant="primary" onClick={() => setStep((s) => Math.min(2, s + 1))}>Next Step</Button>
      </div>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'states',
                        'titleKey' => 'components.stepper.sections.states.title',
                        'descKey' => 'components.stepper.sections.states.desc',
                        'demo' => 'stepper-icons-errors',
                        'code' => <<<'TSX'
import { Stepper, StepperHeader, StepperPanel, StepperPanels, StepperStep } from '@teknovate/vibeui';

export function StepperIconsAndErrors() {
  return (
    <Stepper defaultValue="billing">
      <StepperHeader>
        <StepperStep value="identity" title="Identity Verified" icon={<UserIcon />} completedIcon={<CheckIcon />} />
        <StepperStep value="billing" title="Payment Failed" description="Card authorization error" error />
        <StepperStep value="archive" title="Locked Archive" disabled />
      </StepperHeader>
      <StepperPanels>
        <StepperPanel value="identity">Verified</StepperPanel>
        <StepperPanel value="billing">Retry card authorization</StepperPanel>
        <StepperPanel value="archive">Locked</StepperPanel>
      </StepperPanels>
    </Stepper>
  );
}
TSX,
                    ],
                    [
                        'id' => 'persistence',
                        'titleKey' => 'components.stepper.sections.persistence.title',
                        'descKey' => 'components.stepper.sections.persistence.desc',
                        'demo' => 'stepper-persistence',
                        'code' => <<<'TSX'
import { Stepper, StepperActions, StepperFinish, StepperNext, StepperPrevious } from '@teknovate/vibeui';

export function PersistedStepper() {
  return (
    <Stepper id="onboarding-wizard" persist syncUrl="docsStep" defaultStep="account" steps={items}>
      <StepperActions>
        <StepperPrevious />
        <StepperNext />
        <StepperFinish />
      </StepperActions>
    </Stepper>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['steps', 'StepperStepItem[]', '—', 'components.stepper.props.steps'],
                    ['step', 'number', '—', 'components.stepper.props.step'],
                    ['value', 'string | number', '—', 'components.stepper.props.value'],
                    ['defaultStep', 'number', '0', 'components.stepper.props.defaultStep'],
                    ['default', 'string | number', '—', 'components.stepper.props.default'],
                    ['persist', 'boolean', 'false', 'components.stepper.props.persist'],
                    ['syncUrl', 'boolean | string', 'false', 'components.stepper.props.syncUrl'],
                    ['animation', "boolean | 'auto'", "'auto'", 'components.stepper.props.animation'],
                    ['onStepChange', '(step: number) => void', '—', 'components.stepper.props.onStepChange'],
                    ['onValueChange', '(value: string) => void', '—', 'components.stepper.props.onValueChange'],
                    ['onFinish', '() => void', '—', 'components.stepper.props.onFinish'],
                    ['variant', "'default' | 'dots' | 'progress' | 'cards' | 'pill'", "'default'", 'components.stepper.props.variant'],
                    ['size', "'sm' | 'md' | 'lg'", "'md'", 'components.stepper.props.size'],
                    ['orientation', "'horizontal' | 'vertical'", "'horizontal'", 'components.stepper.props.orientation'],
                    ['clickable', 'boolean', 'true', 'components.stepper.props.clickable'],
                    ['linear', 'boolean', 'false', 'components.stepper.props.linear'],
                    ['className', 'string', '—', 'components.stepper.props.className'],
                    ['children', 'ReactNode', '—', 'components.stepper.props.children'],
                ],
                'propGroups' => [
                    [
                        'id' => 'stepper-step-props',
                        'titleKey' => 'components.stepper.propGroups.step.title',
                        'descKey' => 'components.stepper.propGroups.step.desc',
                        'items' => [
                            ['value', 'string | number', 'Index', 'components.stepper.propGroups.step.props.value'],
                            ['step', 'string | number', '—', 'components.stepper.propGroups.step.props.step'],
                            ['indexOverride', 'number', '—', 'components.stepper.propGroups.step.props.indexOverride'],
                            ['title', 'ReactNode', '—', 'components.stepper.propGroups.step.props.title'],
                            ['description', 'ReactNode', '—', 'components.stepper.propGroups.step.props.description'],
                            ['icon', 'ReactNode', 'Step #', 'components.stepper.propGroups.step.props.icon'],
                            ['completedIcon', 'ReactNode', "'✓'", 'components.stepper.propGroups.step.props.completedIcon'],
                            ['disabled', 'boolean', 'false', 'components.stepper.propGroups.step.props.disabled'],
                            ['error', 'boolean', 'false', 'components.stepper.propGroups.step.props.error'],
                            ['clickable', 'boolean', 'Inherit', 'components.stepper.propGroups.step.props.clickable'],
                        ],
                    ],
                    [
                        'id' => 'stepper-subcomponents',
                        'titleKey' => 'components.stepper.propGroups.subcomponents.title',
                        'descKey' => 'components.stepper.propGroups.subcomponents.desc',
                        'headersKey' => 'components.stepper.propGroups.subcomponents.headers',
                        'items' => [
                            ['StepperHeader', 'role="tablist" wrapper', 'components.stepper.propGroups.subcomponents.items.StepperHeader'],
                            ['StepperPanels', 'Step panel wrapper', 'components.stepper.propGroups.subcomponents.items.StepperPanels'],
                            ['StepperPanel', 'step / value prop', 'components.stepper.propGroups.subcomponents.items.StepperPanel'],
                            ['StepperActions', 'Action bar footer', 'components.stepper.propGroups.subcomponents.items.StepperActions'],
                            ['StepperPrevious', 'Secondary Back button', 'components.stepper.propGroups.subcomponents.items.StepperPrevious'],
                            ['StepperNext', 'Hidden on last step', 'components.stepper.propGroups.subcomponents.items.StepperNext'],
                            ['StepperFinish', 'Triggers onFinish on last step', 'components.stepper.propGroups.subcomponents.items.StepperFinish'],
                        ],
                    ],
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
import { VibeImage } from '@teknovate/vibeui';

export function ImageOverview() {
  return <VibeImage src="/preview.jpg" aspectRatio="video" zoom caption="Click image to inspect fullscreen" />;
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.image.usage.desc',
                    'code' => <<<'TSX'
import { VibeImage } from '@teknovate/vibeui';

export function Example() {
  return <VibeImage src="/cover.jpg" alt="Product cover" aspectRatio="video" zoom />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'basic-usage',
                        'titleKey' => 'components.image.sections.basic_usage.title',
                        'descKey' => 'components.image.sections.basic_usage.desc',
                        'demo' => 'image-basic',
                        'code' => <<<'TSX'
import { VibeImage } from '@teknovate/vibeui';

export function ImageBasic() {
  return <VibeImage src="/photo.jpg" alt="Landscape reflection" aspectRatio="video" caption="Responsive lazy image frame with shimmer loader." />;
}
TSX,
                    ],
                    [
                        'id' => 'fallbacks',
                        'titleKey' => 'components.image.sections.fallbacks.title',
                        'descKey' => 'components.image.sections.fallbacks.desc',
                        'demo' => 'image-fallbacks',
                        'code' => <<<'TSX'
import { VibeImage } from '@teknovate/vibeui';

export function ImageFallbacks() {
  return (
    <div className="grid grid-cols-2 sm:grid-cols-4 gap-4">
      <VibeImage src="/missing.png" name="Fahril Hafizh" fallback="initials" aspectRatio="square" />
      <VibeImage src="/missing.png" initials="VU" fallback="initials" initialsClassName="bg-primary/15 text-primary" aspectRatio="square" />
      <VibeImage src="/missing.png" fallback="placeholder" aspectRatio="square" />
      <VibeImage src="/missing.png" fallback="/backup-cover.jpg" aspectRatio="square" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'gallery-lightbox',
                        'titleKey' => 'components.image.sections.galleryLightbox.title',
                        'descKey' => 'components.image.sections.galleryLightbox.desc',
                        'demo' => 'image-gallery-lightbox',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, ImageGallery, ImageLightbox, VibeImage } from '@teknovate/vibeui';

export function GalleryWithStandaloneLightbox() {
  const [open, setOpen] = useState(false);
  return (
    <>
      <ImageGallery group="product-gallery" className="grid grid-cols-3 gap-3">
        <VibeImage src="/thumb-1.jpg" previewSrc="/full-1.jpg" zoom caption="Slide 1 (HD previewSrc)" />
        <VibeImage src="/thumb-2.jpg" previewSrc="/full-2.jpg" preview caption="Slide 2 (preview alias)" />
        <VibeImage src="/thumb-3.jpg" zoom zoomIcon={false} caption="Slide 3 (zoomIcon hidden)" />
      </ImageGallery>
      <Button variant="secondary" onClick={() => setOpen(true)}>Open Standalone Lightbox</Button>
      <ImageLightbox open={open} onOpenChange={setOpen} src="/full-1.jpg" alt="Fullscreen Lightbox" />
    </>
  );
}
TSX,
                    ],
                    [
                        'id' => 'aspects',
                        'titleKey' => 'components.image.sections.aspects.title',
                        'descKey' => 'components.image.sections.aspects.desc',
                        'demo' => 'image-aspects',
                        'code' => <<<'TSX'
import { VibeImage } from '@teknovate/vibeui';

export function ImageAspectsAndCaption() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <VibeImage src="/square.jpg" aspectRatio="square" zoom caption="Square (1:1)" />
      <VibeImage src="/wide.jpg" aspectRatio="video" zoom caption="16:9 Video Aspect" />
      <VibeImage src="/tall.jpg" aspectRatio="portrait" zoom caption={<span>Portrait 3:4 Caption</span>} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'styling',
                        'titleKey' => 'components.image.sections.styling.title',
                        'descKey' => 'components.image.sections.styling.desc',
                        'demo' => 'image-styling',
                        'code' => <<<'TSX'
import { VibeImage } from '@teknovate/vibeui';

export function PriorityAndHoverFilterImage() {
  return (
    <div className="grid grid-cols-2 gap-4">
      <VibeImage
        src="/hero.jpg"
        aspectRatio="video"
        priority
        wrapperClassName="ring-2 ring-primary/30 rounded-2xl"
        imgClassName="grayscale hover:grayscale-0 hover:scale-105 transition-all"
        caption="Priority LCP preload & hover zoom"
      />
      <VibeImage
        src="/logo.png"
        aspectRatio="video"
        lazy={false}
        skeleton={false}
        imgClassName="object-contain bg-zinc-950 p-2"
        caption="No skeleton + object-contain"
      />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'priority',
                        'titleKey' => 'components.image.sections.priority.title',
                        'descKey' => 'components.image.sections.priority.desc',
                        'demo' => 'image-priority',
                        'code' => <<<'TSX'
import { VibeImage } from '@teknovate/vibeui';

export function PriorityImageLoading() {
  return (
    <div className="grid grid-cols-2 gap-4">
      <VibeImage src="/hero.jpg" aspect="16/9" priority fetchPriority="high" lazy={false} caption="High priority hero" />
      <VibeImage src="/thumb.jpg" aspect="16/9" lazy skeleton caption="Lazy + skeleton shimmer" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['src', 'string', '—', 'components.image.props.src'],
                    ['alt', 'string', "''", 'components.image.props.alt'],
                    ['name', 'string', '—', 'components.image.props.name'],
                    ['initials', 'string', '—', 'components.image.props.initials'],
                    ['fallback', "string | 'initials' | 'placeholder' | 'none'", 'Built-in SVG URI', 'components.image.props.fallback'],
                    ['caption', 'ReactNode', '—', 'components.image.props.caption'],
                    ['skeleton', 'boolean', 'true', 'components.image.props.skeleton'],
                    ['lazy', 'boolean', 'true', 'components.image.props.lazy'],
                    ['priority', 'boolean', 'false', 'components.image.props.priority'],
                    ['fetchPriority', "'high' | 'low' | 'auto'", '—', 'components.image.props.fetchPriority'],
                    ['zoom', 'boolean', 'false', 'components.image.props.zoom'],
                    ['preview', 'boolean', 'false', 'components.image.props.preview'],
                    ['previewSrc', 'string', '—', 'components.image.props.previewSrc'],
                    ['standalone', 'boolean', 'false', 'components.image.props.standalone'],
                    ['zoomIcon', 'boolean', 'true', 'components.image.props.zoomIcon'],
                    ['aspectRatio', "'auto' | 'square' | 'video' | 'portrait'", "'auto'", 'components.image.props.aspectRatio'],
                    ['aspect', "'auto' | 'square' | 'video' | 'portrait' | '4/3' | '3/2' | '21/9' | '1/1' | '16/9' | string", '—', 'components.image.props.aspect'],
                    ['wrapperClassName', 'string', '—', 'components.image.props.wrapperClassName'],
                    ['imgClassName', 'string', '—', 'components.image.props.imgClassName'],
                    ['initialsClassName', 'string', '—', 'components.image.props.initialsClassName'],
                    ['className', 'string', '—', 'components.image.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'image-gallery-lightbox-props',
                        'titleKey' => 'components.image.propGroups.galleryLightbox.title',
                        'descKey' => 'components.image.propGroups.galleryLightbox.desc',
                        'items' => [
                            ['group', 'string', "'default'", 'components.image.propGroups.galleryLightbox.props.group'],
                            ['open', 'boolean', 'false', 'components.image.propGroups.galleryLightbox.props.open'],
                            ['onOpenChange', '(open: boolean) => void', '—', 'components.image.propGroups.galleryLightbox.props.onOpenChange'],
                            ['src', 'string', '—', 'components.image.propGroups.galleryLightbox.props.src'],
                            ['alt', 'string', '—', 'components.image.propGroups.galleryLightbox.props.alt'],
                            ['caption', 'ReactNode', '—', 'components.image.propGroups.galleryLightbox.props.caption'],
                        ],
                    ],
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
import { Button, useVibeAlert, useVibeToast } from '@teknovate/vibeui';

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
import { AlertProvider, ToastProvider, AlertBanner } from '@teknovate/vibeui';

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
import { Button, useVibeAlert } from '@teknovate/vibeui';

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
import { Button, useVibeAlert } from '@teknovate/vibeui';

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
                        'id' => 'confirm-cancel-callbacks',
                        'titleKey' => 'components.alert.sections.callbacks.title',
                        'descKey' => 'components.alert.sections.callbacks.desc',
                        'demo' => 'alert-callbacks',
                        'callout' => [
                            'variant' => 'info',
                            'bodyKey' => 'components.alert.sections.callbacks.queue_note',
                        ],
                        'code' => <<<'TSX'
import { Button, useVibeAlert, useVibeToast } from '@teknovate/vibeui';

export function ChainedConfirmFlows() {
  const { alert, confirm } = useVibeAlert();
  const toast = useVibeToast();

  // 1. On Confirm -> Toast, On Cancel -> New Confirmation Alert
  async function handlePublishFlow() {
    const published = await confirm({
      title: 'Publish Release?',
      message: 'Click Publish for a success Toast, or Cancel to verify discarding the draft.',
      confirmText: 'Publish',
      cancelText: 'Cancel',
    });

    if (published) {
      toast.success('Release published cleanly!');
      return;
    }

    const discard = await confirm({
      title: 'Discard Draft Changes?',
      message: 'You cancelled publishing. Discard unsaved draft?',
      confirmText: 'Yes, Discard',
      cancelText: 'Keep Editing',
      destructive: true,
    });
    if (discard) toast.warning('Unsaved draft discarded.');
  }

  // 2. Reversed (via button action callbacks): On Confirm -> Follow-up Alert, On Cancel -> Toast
  function handleStepWithCallbacks() {
    void confirm({
      title: 'Verify Step 1?',
      message: 'Proceed to follow-up alert or cancel for a quiet Toast.',
      confirmButton: {
        text: 'Confirm Step',
        action: () => void alert({ type: 'success', title: 'Step 1 Verified', message: 'Ready for next phase.' }),
      },
      closeButton: {
        text: 'Cancel',
        action: () => toast.info('Action cancelled. No changes were modified.'),
      },
    });
  }

  return (
    <div className="flex flex-wrap gap-3">
      <Button variant="primary" onClick={handlePublishFlow}>Confirm -&gt; Toast | Cancel -&gt; Confirm</Button>
      <Button variant="secondary" onClick={handleStepWithCallbacks}>Confirm -&gt; Alert | Cancel -&gt; Toast</Button>
    </div>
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

// Prevent backdrop / Esc dismissal with pop feedback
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
import { Button, useVibeAlert } from '@teknovate/vibeui';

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
import { AlertProvider, DEFAULT_ALERT_SOUNDS } from '@teknovate/vibeui';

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
import { useVibeAlert } from '@teknovate/vibeui';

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
import { useVibeAlert } from '@teknovate/vibeui';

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
import { Button, useVibeAlert } from '@teknovate/vibeui';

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
import { AlertBanner } from '@teknovate/vibeui';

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
import { AlertBanner } from '@teknovate/vibeui';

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
                            ['primaryAction', 'string', '—', 'components.alert.propGroups.options.items.option_primary_action'],
                            ['primaryCallback', '() => void', '—', 'components.alert.propGroups.options.items.option_primary_callback'],
                            ['secondaryAction', 'string', '—', 'components.alert.propGroups.options.items.option_secondary_action'],
                            ['secondaryCallback', '() => void', '—', 'components.alert.propGroups.options.items.option_secondary_callback'],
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
import { Button, useVibeToast } from '@teknovate/vibeui';

export function ToastOverview() {
  const toast = useVibeToast();
  return (
    <div className="flex flex-wrap gap-2">
      <Button variant="primary" onClick={() => toast.success('Invoice sent to customer', 'Email Queued')}>Success</Button>
      <Button variant="secondary" onClick={() => toast.warning('Quota reached 85%')}>Warning</Button>
      <Button variant="destructive" onClick={() => toast.error('API handler returned 500')}>Error</Button>
    </div>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.toast.usage.desc',
                    'code' => <<<'TSX'
import { Button, useVibeToast } from '@teknovate/vibeui';

export function Example() {
  const toast = useVibeToast();
  return <Button variant="secondary" onClick={() => toast.success('Saved changes')}>Save</Button>;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'basic-types',
                        'titleKey' => 'components.toast.sections.basic_types.title',
                        'descKey' => 'components.toast.sections.basic_types.desc',
                        'demo' => 'toast-basic-types',
                        'code' => <<<'TSX'
import { Button, useVibeToast } from '@teknovate/vibeui';

export function ToastBasicTypes() {
  const toast = useVibeToast();
  return (
    <div className="flex flex-wrap gap-2">
      <Button variant="success" onClick={() => toast.success('Configuration updated.', 'Success')}>Success</Button>
      <Button variant="destructive" onClick={() => toast.error('Upstream returned 502.', 'Error')}>Error</Button>
      <Button variant="warning" onClick={() => toast.warning('API rate limit reached.', 'Warning')}>Warning</Button>
      <Button variant="info" onClick={() => toast.info('Scheduled digest queued.', 'Info')}>Info</Button>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'loading-promise',
                        'titleKey' => 'components.toast.sections.loading_promise.title',
                        'descKey' => 'components.toast.sections.loading_promise.desc',
                        'demo' => 'toast-loading-promise',
                        'code' => <<<'TSX'
import { Button, useVibeToast } from '@teknovate/vibeui';

export function AsyncProgressToast() {
  const toast = useVibeToast();

  const upload = () => {
    const id = toast.loading('Uploading bundle...', { progress: 20, progressLabel: '20%' });
    setTimeout(() => toast.update(id, { type: 'success', message: 'Upload finished!', progress: 100, timeout: 3000 }), 1000);
  };

  const publish = () => toast.promise(fetch('/api/publish'), {
    loading: 'Publishing release...',
    success: 'Published cleanly!',
    error: 'Publish failed',
  });

  return <Button variant="primary" onClick={publish}>Run Promise</Button>;
}
TSX,
                    ],
                    [
                        'id' => 'positions-stack',
                        'titleKey' => 'components.toast.sections.positions_stack.title',
                        'descKey' => 'components.toast.sections.positions_stack.desc',
                        'demo' => 'toast-positions-stack',
                        'code' => <<<'TSX'
import { Button, useVibeToast } from '@teknovate/vibeui';

export function ToastPositionAnchors() {
  const toast = useVibeToast();
  return (
    <div className="flex flex-wrap gap-2">
      <Button variant="secondary" onClick={() => toast.toast({ type: 'info', title: 'Top Center', message: 'Anchored cleanly.', position: 'top-center' })}>
        top-center
      </Button>
      <Button variant="secondary" onClick={() => toast.toast({ type: 'info', title: 'Bottom Right', message: 'Anchored cleanly.', position: 'bottom-right' })}>
        bottom-right
      </Button>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'animations-sound',
                        'titleKey' => 'components.toast.sections.animations_sound.title',
                        'descKey' => 'components.toast.sections.animations_sound.desc',
                        'demo' => 'toast-animations-sound',
                        'code' => <<<'TSX'
import { Button, useVibeToast } from '@teknovate/vibeui';

export function CustomSoundAndMotion() {
  const toast = useVibeToast();
  return (
    <Button onClick={() => toast.toast({ type: 'info', title: 'Pop Motion', message: 'Muted chime notice.', animation: 'pop', sound: false })}>
      Trigger Muted Pop Toast
    </Button>
  );
}
TSX,
                    ],
                    [
                        'id' => 'actions',
                        'titleKey' => 'components.toast.sections.actions.title',
                        'descKey' => 'components.toast.sections.actions.desc',
                        'demo' => 'toast-actions',
                        'code' => <<<'TSX'
import { Button, useVibeToast } from '@teknovate/vibeui';

export function ToastActionsExample() {
  const toast = useVibeToast();

  return (
    <div className="flex flex-wrap gap-2">
      <Button
        variant="secondary"
        onClick={() =>
          toast.success('Archived Q4-Roadmap.md cleanly.', {
            title: 'Document Archived',
            keepTitle: true,
            action: { label: 'Undo', onClick: () => toast.info('Restored.') },
          })
        }
      >
        Archive + Undo
      </Button>
      <Button
        variant="secondary"
        onClick={() =>
          toast.info('Invited to Core Design.', {
            title: 'Team Invitation',
            actions: [
              { label: 'View Docs', href: '#toast-api-hooks' },
              { label: 'Accept', variant: 'primary', onClick: () => toast.success('Accepted!') },
            ],
          })
        }
      >
        Multi Actions
      </Button>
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
                        'highlights' => [
                            [
                                'language' => 'tsx',
                                'titleKey' => 'components.toast.sections.options.highlight_title',
                                'lineNumbers' => true,
                                'code' => <<<'TSX'
import { usePage } from '@inertiajs/react';
import { useInertiaFlashToast, type InertiaFlashPayload } from '@teknovate/vibeui';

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
import { Button, useVibeToast } from '@teknovate/vibeui';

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
                    ['compact', 'boolean', 'true', 'components.toast.props.compact'],
                    ['sound', 'VibeSoundSetting', 'true', 'components.toast.props.sound'],
                    ['animation', "boolean | 'fade-up' | 'pop' | 'bounce' | 'pulse' | 'shake' | 'wobble'", 'true', 'components.toast.props.animation'],
                    ['children', 'ReactNode', 'required', 'components.toast.props.children'],
                ],
                'propGroups' => [
                    [
                        'id' => 'toast-api-hooks',
                        'titleKey' => 'components.toast.propGroups.hooks.title',
                        'descKey' => 'components.toast.propGroups.hooks.desc',
                        'headersKey' => 'components.toast.propGroups.hooks.headers',
                        'items' => [
                            ['useVibeToast()', '{ toast, success, error, warning, info, loading, update, promise, dismiss }', 'components.toast.propGroups.hooks.items.useVibeToast'],
                            ['ToastInput', '{ id?, type?, title?, message, timeout?, position?, progress?, progressLabel?, sound?, animation?, icon?, action?, cancel?, actions?, dismissible? }', 'components.toast.propGroups.hooks.items.ToastInput'],
                            ['ToastPromiseMessages', '{ loading, success, error }', 'components.toast.propGroups.hooks.items.ToastPromiseMessages'],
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
import { Table, TableBody, TableCell, TableHead, TableHeader, TablePagination, TableRow } from '@teknovate/vibeui';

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
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@teknovate/vibeui';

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
import { Table, TableBody, TableCell, TableFooter, TableHead, TableHeader, TableRow } from '@teknovate/vibeui';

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
                        'id' => 'sortable',
                        'titleKey' => 'components.table.sections.sortable.title',
                        'descKey' => 'components.table.sections.sortable.desc',
                        'demo' => 'table-sortable',
                        'code' => <<<'TSX'
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@teknovate/vibeui';

export function SortableTable() {
  return (
    <Table caption="Built-in natural sort with live aria-sort feedback">
      <TableHeader>
        <TableRow>
          <TableHead sortable>Service</TableHead>
          <TableHead sortable>Region</TableHead>
          <TableHead sortable align="right">Requests / min</TableHead>
        </TableRow>
      </TableHeader>
      <TableBody>
        <TableRow><TableCell>api-gateway</TableCell><TableCell>sin-1</TableCell><TableCell align="right">14200</TableCell></TableRow>
        <TableRow><TableCell>auth-worker</TableCell><TableCell>iad-1</TableCell><TableCell align="right">3850</TableCell></TableRow>
      </TableBody>
    </Table>
  );
}
TSX,
                    ],
                    [
                        'id' => 'selection',
                        'titleKey' => 'components.table.sections.selection.title',
                        'descKey' => 'components.table.sections.selection.desc',
                        'demo' => 'table-selection',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@teknovate/vibeui';

export function SelectableTable() {
  const [selectedKeys, setSelectedKeys] = useState<string[]>(['srv-1']);
  return (
    <Table selectable dragSelect selectedKeys={selectedKeys} onSelectionChange={setSelectedKeys}>
      <TableHeader>
        <TableRow>
          <TableHead><input type="checkbox" aria-label="Select all" /></TableHead>
          <TableHead>Node</TableHead>
        </TableRow>
      </TableHeader>
      <TableBody>
        <TableRow value="srv-1"><TableCell><input type="checkbox" /></TableCell><TableCell>edge-node-01</TableCell></TableRow>
        <TableRow value="srv-2"><TableCell><input type="checkbox" /></TableCell><TableCell>edge-node-02</TableCell></TableRow>
      </TableBody>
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
import { Button, Table, TableBody, TableEmpty, TableHead, TableHeader, TableRow } from '@teknovate/vibeui';

export function EmptyTable() {
  return (
    <Table>
      <TableHeader><TableRow><TableHead>Invoice ID</TableHead><TableHead>Customer</TableHead><TableHead align="right">Amount</TableHead></TableRow></TableHeader>
      <TableBody>
        <TableEmpty colSpan={3} title="No invoices match filters" description="Reset filters below.">
          <Button variant="secondary">Clear Filters</Button>
        </TableEmpty>
      </TableBody>
    </Table>
  );
}
TSX,
                    ],
                    [
                        'id' => 'reorder-resize',
                        'titleKey' => 'components.table.sections.reorder_resize.title',
                        'descKey' => 'components.table.sections.reorder_resize.desc',
                        'demo' => 'table-reorder-resize',
                        'code' => <<<'TSX'
<Table
  resizable
  showSizeControl
  reorderRows
  reorderColumns
  storageKey="docs-react-table-layout"
  onRowReorder={(_from, _to, order) => setRowOrder(order)}
  onColumnReorder={(_from, _to, order) => setColOrder(order)}
>
  <TableHeader>
    <TableRow>
      <TableHead columnKey="task" width={220} minWidth={140}>Task</TableHead>
      <TableHead columnKey="owner" width={140}>Owner</TableHead>
      <TableHead columnKey="priority" width={130} align="right">Priority</TableHead>
    </TableRow>
  </TableHeader>
  <TableBody>
    <TableRow value="t-1">...</TableRow>
  </TableBody>
</Table>
TSX,
                    ],
                    [
                        'id' => 'sticky-pinned',
                        'titleKey' => 'components.table.sections.sticky_pinned.title',
                        'descKey' => 'components.table.sections.sticky_pinned.desc',
                        'demo' => 'table-sticky-pinned',
                        'code' => <<<'TSX'
<Table stickyHeader stickyFooter maxHeight="280px" variant="striped">
  <TableHeader>
    <TableRow>
      <TableHead pin="left" width={92}>ID</TableHead>
      <TableHead pin="left" width={175}>Service</TableHead>
      <TableHead width={160}>Region</TableHead>
      <TableHead width={270}>Internal Endpoint</TableHead>
      <TableHead pin="right" width={120} align="right">Status</TableHead>
    </TableRow>
  </TableHeader>
  <TableBody>
    <TableRow>...</TableRow>
  </TableBody>
  <TableFooter>
    <TableRow>
      <TableCell colSpan={4}>Total Services</TableCell>
      <TableCell align="right">8 active</TableCell>
    </TableRow>
  </TableFooter>
</Table>
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'default' | 'striped' | 'bordered' | 'flush'", "'default'", 'components.table.props.variant'],
                    ['dense', 'boolean', 'false', 'components.table.props.dense'],
                    ['size', "'sm' | 'md' | 'lg'", '—', 'components.table.props.size'],
                    ['showSizeControl', 'boolean', 'false', 'components.table.props.showSizeControl'],
                    ['resizable', 'boolean', 'false', 'components.table.props.resizable'],
                    ['minColumnWidth', 'number', '64', 'components.table.props.minColumnWidth'],
                    ['columnWidths', 'Record<string, number>', '—', 'components.table.props.columnWidths'],
                    ['defaultColumnWidths', 'Record<string, number>', '{}', 'components.table.props.defaultColumnWidths'],
                    ['onColumnWidthsChange', '(widths: Record<string, number>) => void', '—', 'components.table.props.onColumnWidthsChange'],
                    ['reorderRows', 'boolean', 'false', 'components.table.props.reorderRows'],
                    ['onRowReorder', '(fromIndex: number, toIndex: number, orderedValues: string[]) => void', '—', 'components.table.props.onRowReorder'],
                    ['reorderColumns', 'boolean', 'false', 'components.table.props.reorderColumns'],
                    ['onColumnReorder', '(fromIndex: number, toIndex: number, orderedKeys: string[]) => void', '—', 'components.table.props.onColumnReorder'],
                    ['storageKey', 'string', '—', 'components.table.props.storageKey'],
                    ['stickyHeader', 'boolean', 'false', 'components.table.props.stickyHeader'],
                    ['stickyFooter', 'boolean', 'false', 'components.table.props.stickyFooter'],
                    ['maxHeight', 'number | string', '—', 'components.table.props.maxHeight'],
                    ['hoverable', 'boolean', 'true', 'components.table.props.hoverable'],
                    ['caption', 'ReactNode', '—', 'components.table.props.caption'],
                    ['selectable', 'boolean', 'false', 'components.table.props.selectable'],
                    ['dragSelect', 'boolean', 'true', 'components.table.props.dragSelect'],
                    ['selectedKeys', 'string[]', '—', 'components.table.props.selectedKeys'],
                    ['defaultSelectedKeys', 'string[]', '[]', 'components.table.props.defaultSelectedKeys'],
                    ['onSelectionChange', '(keys: string[]) => void', '—', 'components.table.props.onSelectionChange'],
                    ['confirmUnselectLabels', '{ title?, message?, confirm?, cancel? }', 'Default EN copy', 'components.table.props.confirmUnselectLabels'],
                    ['dragLabels', '{ selecting?, deselecting? }', 'Default EN copy', 'components.table.props.dragLabels'],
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
                            ['TableFooter', 'sticky?: boolean', 'components.table.propGroups.subcomponents.items.TableFooter'],
                            ['TableRow', 'selected?, clickable?, value?: string | number', 'components.table.propGroups.subcomponents.items.TableRow'],
                            ['TableHead', "align?, sortable?, sorted?, direction?, onSort?, pin?: 'left' | 'right'", 'components.table.propGroups.subcomponents.items.TableHead'],
                            ['TableCell', "align?, variant?: 'default' | 'strong' | 'muted', nowrap?, pin?: 'left' | 'right'", 'components.table.propGroups.subcomponents.items.TableCell'],
                            ['TableEmpty', 'colSpan, title?, description?, icon?, variant?, size?, actions?, children?', 'components.table.propGroups.subcomponents.items.TableEmpty'],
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
import { Stat } from '@teknovate/vibeui';

export function StatOverview() {
  return <Stat label="Active Tenants" value="1,284" change="+14.2%" trend="up" description="Last 30 days" />;
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.stat.usage.desc',
                    'code' => <<<'TSX'
import { Stat } from '@teknovate/vibeui';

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
import { Stat } from '@teknovate/vibeui';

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
import { Stat } from '@teknovate/vibeui';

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
                    [
                        'id' => 'charts',
                        'titleKey' => 'components.stat.sections.charts.title',
                        'descKey' => 'components.stat.sections.charts.desc',
                        'demo' => 'stat-charts',
                        'code' => <<<'TSX'
import { Stat } from '@teknovate/vibeui';

export function StatCharts() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <Stat
        label="Monthly Revenue"
        value="$48,920"
        change="+14.2%"
        trend="up"
        chart={[18, 26, 22, 31, 35, 33, 48, 52, 49, 64]}
        chartType="area"
      />
      <Stat
        label="Response Latency"
        value="38 ms"
        change="-6.4%"
        trend="down"
        chart={[62, 58, 54, 49, 53, 46, 44, 41, 39, 38]}
        chartType="line"
      />
      <Stat
        label="Daily Signups"
        value="1,482"
        change="+9.8%"
        trend="up"
        chart={[120, 148, 132, 165, 190, 174, 212, 238, 221, 264]}
        chartType="bar"
        chartColor="primary"
      />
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
                    ['chart', 'number[]', '—', 'components.stat.props.chart'],
                    ['chartType', "'area' | 'line' | 'bar'", "'area'", 'components.stat.props.chartType'],
                    ['chartColor', "'primary' | 'success' | 'destructive' | 'warning' | 'info' | 'muted'", '—', 'components.stat.props.chartColor'],
                    ['chartHeight', 'number', '44', 'components.stat.props.chartHeight'],
                    ['chartLabel', 'string', '—', 'components.stat.props.chartLabel'],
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
import { Highlight } from '@teknovate/vibeui';

export function HighlightOverview() {
  return <Highlight language="tsx" title="Counter.tsx" lineNumbers code="export const n = 42;" />;
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.highlight.usage.desc',
                    'code' => <<<'TSX'
import { Highlight } from '@teknovate/vibeui';

export function Example() {
  return <Highlight language="ts" code="const ready: boolean = true;" lineNumbers />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'basic-usage',
                        'titleKey' => 'components.highlight.sections.basic_usage.title',
                        'descKey' => 'components.highlight.sections.basic_usage.desc',
                        'demo' => 'highlight-basic',
                        'code' => <<<'TSX'
import { Highlight } from '@teknovate/vibeui';

export function HighlightBasic() {
  return <Highlight language="bash" code="npx vibe init && npx vibe add button input modal table" />;
}
TSX,
                    ],
                    [
                        'id' => 'line-numbers',
                        'titleKey' => 'components.highlight.sections.line_numbers.title',
                        'descKey' => 'components.highlight.sections.line_numbers.desc',
                        'demo' => 'highlight-line-numbers',
                        'code' => <<<'TSX'
import { Highlight } from '@teknovate/vibeui';

export function HighlightLineNumbers() {
  return (
    <Highlight
      language="tsx"
      title="src/hooks/useCounter.ts"
      lineNumbers
      badge="TypeScript"
      code={`export function useCounter(initial = 0) {\n  return initial;\n}`}
    />
  );
}
TSX,
                    ],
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
import { Highlight } from '@teknovate/vibeui';

export function WrappedScrollableHighlight() {
  return (
    <Highlight
      code="export async function GET() { return Response.json({ ok: true }); }"
      language="ts"
      title="src/routes/health.ts"
      theme="tokyo-night"
      lineNumbers
      wrap
      maxHeight="140px"
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'composition',
                        'titleKey' => 'components.highlight.sections.composition.title',
                        'descKey' => 'components.highlight.sections.composition.desc',
                        'demo' => 'highlight-composition',
                        'code' => <<<'TSX'
import { Highlight } from '@teknovate/vibeui';

export function TerminalAndCustomHighlighter() {
  return (
    <div className="space-y-4">
      <Highlight lang="bash" filename="Deploy CLI" icon="terminal" badge="SHELL" copyMode="icon" code="npx vibe init" />
      <Highlight header={false} language="json" code='{ "status": "ok" }' />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['code', 'string', 'required', 'components.highlight.props.code'],
                    ['language', 'string', "'tsx'", 'components.highlight.props.language'],
                    ['lang', 'string', '—', 'components.highlight.props.lang'],
                    ['title', 'ReactNode', '—', 'components.highlight.props.title'],
                    ['filename', 'ReactNode', '—', 'components.highlight.props.filename'],
                    ['icon', "'terminal' | 'file' | 'code' | ReactNode", 'Auto', 'components.highlight.props.icon'],
                    ['header', 'boolean', 'Auto', 'components.highlight.props.header'],
                    ['theme', "'vibe' | 'github-dark' | 'github-light' | 'dracula' | 'tokyo-night' | 'one-dark' | 'monokai' | 'nord'", "'vibe'", 'components.highlight.props.theme'],
                    ['badge', 'boolean | string', 'true', 'components.highlight.props.badge'],
                    ['lineNumbers', 'boolean', 'false', 'components.highlight.props.lineNumbers'],
                    ['lines', 'boolean', 'false', 'components.highlight.props.lines'],
                    ['copyable', 'boolean', 'true', 'components.highlight.props.copyable'],
                    ['copyMode', "'label' | 'icon'", "'label'", 'components.highlight.props.copyMode'],
                    ['wrap', 'boolean', 'false', 'components.highlight.props.wrap'],
                    ['maxHeight', 'number | string', '—', 'components.highlight.props.maxHeight'],
                    ['highlighter', '(code: string, language?: string) => string', '—', 'components.highlight.props.highlighter'],
                    ['className', 'string', '—', 'components.highlight.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'highlight-engine',
                        'titleKey' => 'components.highlight.propGroups.engine.title',
                        'descKey' => 'components.highlight.propGroups.engine.desc',
                        'headersKey' => 'components.highlight.propGroups.engine.headers',
                        'items' => [
                            ['registerVibeHighlightEngine', '(engine: HljsLike | null) => void', 'components.highlight.propGroups.engine.items.registerVibeHighlightEngine'],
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
import { QrCode } from '@teknovate/vibeui';

export function QrCodeOverview() {
  return <QrCode value="https://vibeui.teknovate.co.id" downloadable copyable label="Scan for Documentation" />;
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.qrcode.usage.desc',
                    'code' => <<<'TSX'
import { QrCode } from '@teknovate/vibeui';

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
import { QrCode } from '@teknovate/vibeui';

export function QrSizes() {
  return (
    <div className="flex flex-wrap items-end gap-6">
      <QrCode value="vibeui.dev" size={120} label="120px" />
      <QrCode value="vibeui.dev" size={180} label="180px" />
      <QrCode value="vibeui.dev" size={240} label="240px" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'totp',
                        'titleKey' => 'components.qrcode.sections.totp.title',
                        'descKey' => 'components.qrcode.sections.totp.desc',
                        'demo' => 'qrcode-totp',
                        'code' => <<<'TSX'
import { QrCode } from '@teknovate/vibeui';

export function QrAuthenticator() {
  return (
    <QrCode
      value="otpauth://totp/VibeUI:dev@teknovate.co.id?secret=JBSWY3DPEHPK3PXP&issuer=VibeUI"
      size={160}
      level="Q"
      copyable
      label="Authenticator App (2FA TOTP)"
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'actions',
                        'titleKey' => 'components.qrcode.sections.actions.title',
                        'descKey' => 'components.qrcode.sections.actions.desc',
                        'demo' => 'qrcode-actions',
                        'code' => <<<'TSX'
import { QrCode } from '@teknovate/vibeui';

export function QrExportActions() {
  return <QrCode value="https://vibeui.teknovate.co.id/docs/react" size={160} downloadable copyable label="Download SVG/PNG or Copy" />;
}
TSX,
                    ],
                    [
                        'id' => 'actions',
                        'titleKey' => 'components.toast.sections.actions.title',
                        'descKey' => 'components.toast.sections.actions.desc',
                        'demo' => 'toast-actions',
                        'code' => <<<'TSX'
import { Button, useVibeToast } from '@teknovate/vibeui';

export function ToastActionsExample() {
  const toast = useVibeToast();

  return (
    <div className="flex flex-wrap gap-2">
      <Button
        variant="secondary"
        onClick={() =>
          toast.success('Archived Q4-Roadmap.md cleanly.', {
            title: 'Document Archived',
            keepTitle: true,
            action: { label: 'Undo', onClick: () => toast.info('Restored.') },
          })
        }
      >
        Archive + Undo
      </Button>
      <Button
        variant="secondary"
        onClick={() =>
          toast.info('Invited to Core Design.', {
            title: 'Team Invitation',
            actions: [
              { label: 'View Docs', href: '#toast-api-hooks' },
              { label: 'Accept', variant: 'primary', onClick: () => toast.success('Accepted!') },
            ],
          })
        }
      >
        Multi Actions
      </Button>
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
import { QrCode } from '@teknovate/vibeui';

export function QrColorsAndEcc() {
  return (
    <div className="flex flex-wrap gap-6">
      <QrCode value="https://vibeui.dev" size={140} level="H" color="#0f172a" background="#f8fafc" label="High ECC (H)" />
      <QrCode value="https://vibeui.dev" size={140} level="Q" color="#4f46e5" background="#eef2ff" label="Brand Indigo" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'interactive-playground',
                        'titleKey' => 'components.qrcode.sections.playground.title',
                        'descKey' => 'components.qrcode.sections.playground.desc',
                        'demo' => 'qrcode-playground',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Input, QrCode } from '@teknovate/vibeui';

export function QrPlayground() {
  const [value, setValue] = useState('https://vibeui.dev/docs/react');
  return (
    <div className="space-y-3">
      <Input label="Encode Text / URL" value={value} onChange={(e) => setValue(e.currentTarget.value)} />
      <QrCode value={value || 'https://vibeui.dev'} size={160} downloadable copyable />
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
                    ['color', 'string', "'#000000'", 'components.qrcode.props.color'],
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
import { Button, ShowList, ShowModal, type ShowFieldItem } from '@teknovate/vibeui';

const fields: ShowFieldItem[] = [
  { label: 'Service', value: 'vibe-edge-worker', mono: true },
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
import { ShowList, type ShowFieldItem } from '@teknovate/vibeui';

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
                        'id' => 'provider-loop',
                        'titleKey' => 'components.show.sections.provider_loop.title',
                        'descKey' => 'components.show.sections.provider_loop.desc',
                        'demo' => 'show-provider-loop',
                        'code' => <<<'TSX'
import { Show, ShowEach, ShowProvider } from '@teknovate/vibeui';

export function OrganizationRecord({ record }: { record: Record<string, unknown> }) {
  return (
    <ShowProvider data={record}>
      <Show field="name" />
      <Show field="mrr" format="currency" currency="USD" />
      <Show field="active" format="boolean" />
      <Show field="deployedAt" format="datetime" />
      <ShowEach<{ id: string; latency: string }> path="nodes">
        {(node) => <div key={node.id}>{node.id} · {node.latency}</div>}
      </ShowEach>
    </ShowProvider>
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
                        'id' => 'sheet-async',
                        'titleKey' => 'components.show.sections.sheet_async.title',
                        'descKey' => 'components.show.sections.sheet_async.desc',
                        'demo' => 'show-sheet-async',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, ShowList, ShowModal, type ShowFieldItem } from '@teknovate/vibeui';

export function AsyncSheetInspector() {
  const [open, setOpen] = useState(false);
  return (
    <>
      <ShowList fields={staticFields} variant="bordered" columns={2} />
      <Button variant="secondary" onClick={() => setOpen(true)}>Inspect Async Sheet</Button>
      <ShowModal
        open={open}
        onOpenChange={setOpen}
        mode="sheet"
        sheetPosition="right"
        variant="flat"
        url="/api/nodes/4"
        mapDataToFields={(json) => [
          { label: 'Node ID', value: String(json.id), mono: true },
          { label: 'State', value: String(json.state), badge: true },
        ]}
      />
    </>
  );
}
TSX,
                    ],
                    [
                        'id' => 'custom-footer',
                        'titleKey' => 'components.show.sections.custom_footer.title',
                        'descKey' => 'components.show.sections.custom_footer.desc',
                        'demo' => 'show-custom-footer',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, ShowList, ShowModal, type ShowFieldItem } from '@teknovate/vibeui';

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
                    [
                        'id' => 'formatting',
                        'titleKey' => 'components.show.sections.formatting.title',
                        'descKey' => 'components.show.sections.formatting.desc',
                        'demo' => 'show-formatting',
                        'code' => <<<'TSX'
import { Show, ShowProvider } from '@teknovate/vibeui';

export function ShowFormattedValues({ record }) {
  return (
    <ShowProvider data={record}>
      <Show field="amount" format="currency" currency="USD" />
      <Show field="seats" format="number" />
      <Show field="renewedAt" format="datetime" />
      <Show field="active" format="boolean" />
      <Show field="notes" empty="No notes yet" />
      <Show as="a" field="docsUrl" attr="href">Open Reference</Show>
    </ShowProvider>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['open', 'boolean', 'required', 'components.show.props.open'],
                    ['onOpenChange', '(open: boolean) => void', 'required', 'components.show.props.onOpenChange'],
                    ['mode', "'modal' | 'sheet'", "'modal'", 'components.show.props.mode'],
                    ['sheetPosition', "'right' | 'left' | 'top' | 'bottom'", "'right'", 'components.show.props.sheetPosition'],
                    ['fields', 'ShowFieldItem[]', '[]', 'components.show.props.fields'],
                    ['url', 'string', '—', 'components.show.props.url'],
                    ['method', 'string', "'GET'", 'components.show.props.method'],
                    ['headers', 'HeadersInit', '—', 'components.show.props.headers'],
                    ['mapDataToFields', '(payload: Record<string, unknown>) => ShowFieldItem[]', 'Auto title-case', 'components.show.props.mapDataToFields'],
                    ['asyncData', '() => Promise<ShowFieldItem[]>', '—', 'components.show.props.asyncData'],
                    ['loading', 'boolean', 'false', 'components.show.props.loading'],
                    ['columns', '1 | 2 | 3 | 4', '2', 'components.show.props.columns'],
                    ['variant', "'cards' | 'bordered' | 'minimal' | 'flat'", "'cards'", 'components.show.props.variant'],
                    ['title', 'ReactNode', "'Record Details'", 'components.show.props.title'],
                    ['description', 'ReactNode', '—', 'components.show.props.description'],
                    ['size', "'sm' | 'md' | 'lg' | 'xl' | '2xl'", "'lg'", 'components.show.props.size'],
                    ['footer', 'ReactNode', 'Default Close CTA', 'components.show.props.footer'],
                    ['children', 'ReactNode', '—', 'components.show.props.children'],
                ],
                'propGroups' => [
                    [
                        'id' => 'show-value-each-props',
                        'titleKey' => 'components.show.propGroups.binding.title',
                        'descKey' => 'components.show.propGroups.binding.desc',
                        'items' => [
                            ['ShowProvider.data', 'Record<string, unknown> | null', 'null', 'components.show.propGroups.binding.props.provider_data'],
                            ['Show.field', 'string', '—', 'components.show.propGroups.binding.props.show_field'],
                            ['Show.format', "'text' | 'date' | 'datetime' | 'currency' | 'number' | 'boolean'", "'text'", 'components.show.propGroups.binding.props.show_format'],
                            ['Show.locale', 'string', "'en-US'", 'components.show.propGroups.binding.props.show_locale'],
                            ['Show.currency', 'string', "'USD'", 'components.show.propGroups.binding.props.show_currency'],
                            ['Show.empty', 'ReactNode', "'—'", 'components.show.propGroups.binding.props.show_empty'],
                            ['Show.as', 'React.ElementType', "'span'", 'components.show.propGroups.binding.props.show_as'],
                            ['ShowEach.path', 'string', '—', 'components.show.propGroups.binding.props.each_path'],
                            ['ShowEach.items', 'T[] | null', '—', 'components.show.propGroups.binding.props.each_items'],
                            ['ShowEach.emptyColSpan', 'number', '—', 'components.show.propGroups.binding.props.each_empty_col_span'],
                        ],
                    ],
                    [
                        'id' => 'show-list-props',
                        'titleKey' => 'components.show.propGroups.list.title',
                        'descKey' => 'components.show.propGroups.list.desc',
                        'items' => [
                            ['fields', 'ShowFieldItem[]', 'required', 'components.show.propGroups.list.props.fields'],
                            ['columns', '1 | 2 | 3 | 4', '2', 'components.show.propGroups.list.props.columns'],
                            ['variant', "'cards' | 'bordered' | 'minimal' | 'flat'", "'cards'", 'components.show.propGroups.list.props.variant'],
                            ['className', 'string', '—', 'components.show.propGroups.list.props.className'],
                        ],
                    ],
                    [
                        'id' => 'show-field-item',
                        'titleKey' => 'components.show.propGroups.field.title',
                        'descKey' => 'components.show.propGroups.field.desc',
                        'headersKey' => 'components.show.propGroups.field.headers',
                        'items' => [
                            ['ShowFieldItem.label', 'string', 'components.show.propGroups.field.items.item_label'],
                            ['ShowFieldItem.value', 'ReactNode', 'components.show.propGroups.field.items.item_value'],
                            ['ShowFieldItem.badge', 'boolean?', 'components.show.propGroups.field.items.item_badge'],
                            ['ShowFieldItem.mono', 'boolean?', 'components.show.propGroups.field.items.item_mono'],
                            ['ShowFieldItem.fullWidth', 'boolean?', 'components.show.propGroups.field.items.item_full_width'],
                        ],
                    ],
                ],
            ],

            'document-editor' => [
                'route' => 'docs.react.document-editor.index',
                'groupKey' => 'data_nav',
                'secondaryBadge' => '<DocumentEditor>',
                'installSlug' => 'document-editor',
                'heroPreview' => [
                    'demo' => 'document-editor-overview',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { DocumentEditor } from '@teknovate/vibeui';

export function ContractEditor() {
  const [html, setHtml] = useState('<h1>NON-DISCLOSURE AGREEMENT</h1><p>Start writing...</p>');

  return (
    <DocumentEditor
      name="document_html"
      filename="non-disclosure-agreement"
      value={html}
      onChange={setHtml}
      pageFormat="A4"
      height={520}
      headerLeft="CONFIDENTIAL"
      headerRight="Ref: NDA-2026-01"
      footerLeft="Vibe UI Legal"
      footerCenter="Non-Disclosure Agreement"
      footerRight="Page 1"
      uploadUrl="/api/documents/upload-image"
    />
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.document-editor.usage.desc',
                    'code' => <<<'TSX'
import { DocumentEditor } from '@teknovate/vibeui';

export function Example() {
  return (
    <DocumentEditor
      name="content"
      filename="project-brief"
      pageFormat="A4"
      defaultValue="<h1>Project Brief</h1><p>Outline goals and milestones.</p>"
    />
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'page-setup',
                        'titleKey' => 'components.document-editor.sections.page_setup.title',
                        'descKey' => 'components.document-editor.sections.page_setup.desc',
                        'demo' => 'document-editor-page-setup',
                        'code' => <<<'TSX'
import { DocumentEditor } from '@teknovate/vibeui';

export function QuarterlyReport() {
  return (
    <DocumentEditor
      filename="quarterly-report"
      pageFormat="Letter"
      orientation="landscape"
      margins={{ top: 1.5, right: 1.8, bottom: 1.5, left: 1.8 }}
      headerLeft="Quarterly Report"
      headerRight="Q4 2026"
      footerLeft="Internal Use"
      footerCenter="Acme Corp"
      footerRight="Draft"
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'image-upload',
                        'titleKey' => 'components.document-editor.sections.image_upload.title',
                        'descKey' => 'components.document-editor.sections.image_upload.desc',
                        'demo' => 'document-editor-image-upload',
                        'code' => <<<'TSX'
import { DocumentEditor } from '@teknovate/vibeui';

export function EditorWithUpload() {
  return (
    <DocumentEditor
      filename="image-demo"
      imageMode="both"
      maxImageSize={5}
      onImageUpload={async (file) => {
        const body = new FormData();
        body.append('image', file);
        const res = await fetch('/api/documents/upload-image', { method: 'POST', body });
        const data = (await res.json()) as { url: string };
        return data.url;
      }}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'readonly',
                        'titleKey' => 'components.document-editor.sections.readonly.title',
                        'descKey' => 'components.document-editor.sections.readonly.desc',
                        'demo' => 'document-editor-readonly',
                        'code' => <<<'TSX'
import { DocumentEditor } from '@teknovate/vibeui';

export function ApprovedContract({ html }: { html: string }) {
  return (
    <DocumentEditor
      readonly
      value={html}
      headerLeft="APPROVED"
      headerRight="v2.1"
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'imperative-ref',
                        'titleKey' => 'components.document-editor.sections.imperative_ref.title',
                        'descKey' => 'components.document-editor.sections.imperative_ref.desc',
                        'code' => <<<'TSX'
import { useRef } from 'react';
import { Button, DocumentEditor, type DocumentEditorHandle } from '@teknovate/vibeui';

export function ControlledActions() {
  const editorRef = useRef<DocumentEditorHandle>(null);

  return (
    <div className="space-y-3">
      <div className="flex gap-2">
        <Button variant="secondary" onClick={() => editorRef.current?.exportDocx('contract')}>Export DOCX</Button>
        <Button variant="secondary" onClick={() => editorRef.current?.printPdf()}>Print PDF</Button>
        <Button variant="secondary" onClick={() => editorRef.current?.setFullscreen(true)}>Fullscreen</Button>
      </div>
      <DocumentEditor ref={editorRef} filename="contract" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['value', 'string', '—', 'components.document-editor.props.value'],
                    ['defaultValue', 'string', "''", 'components.document-editor.props.defaultValue'],
                    ['onChange', '(html: string) => void', '—', 'components.document-editor.props.onChange'],
                    ['name', 'string', '—', 'components.document-editor.props.name'],
                    ['filename', 'string', "'document'", 'components.document-editor.props.filename'],
                    ['pageFormat', "'A4' | 'Letter' | 'Legal' | 'A5'", "'A4'", 'components.document-editor.props.pageFormat'],
                    ['orientation', "'portrait' | 'landscape'", "'portrait'", 'components.document-editor.props.orientation'],
                    ['margins', 'Partial<DocumentMargins>', '{ top: 2.54, ... }', 'components.document-editor.props.margins'],
                    ['headerLeft', 'string', "''", 'components.document-editor.props.headerLeft'],
                    ['headerRight', 'string', "''", 'components.document-editor.props.headerRight'],
                    ['footerLeft', 'string', "''", 'components.document-editor.props.footerLeft'],
                    ['footerCenter', 'string', "''", 'components.document-editor.props.footerCenter'],
                    ['footerRight', 'string', "''", 'components.document-editor.props.footerRight'],
                    ['uploadUrl', 'string', '—', 'components.document-editor.props.uploadUrl'],
                    ['uploadField', 'string', "'image'", 'components.document-editor.props.uploadField'],
                    ['imageMode', "'url' | 'upload' | 'both'", "'url' / 'both'", 'components.document-editor.props.imageMode'],
                    ['maxImageSize', 'number', '5', 'components.document-editor.props.maxImageSize'],
                    ['onImageUpload', '(file: File) => Promise<string>', '—', 'components.document-editor.props.onImageUpload'],
                    ['height', 'number | string', "'760px'", 'components.document-editor.props.height'],
                    ['allowImportDocx', 'boolean', 'true', 'components.document-editor.props.allowImportDocx'],
                    ['allowExportDocx', 'boolean', 'true', 'components.document-editor.props.allowExportDocx'],
                    ['allowExportPdf', 'boolean', 'true', 'components.document-editor.props.allowExportPdf'],
                    ['disabled', 'boolean', 'false', 'components.document-editor.props.disabled'],
                    ['readonly', 'boolean', 'false', 'components.document-editor.props.readonly'],
                ],
            ],

        ];
    }
}
