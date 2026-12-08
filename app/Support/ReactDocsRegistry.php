<?php

namespace App\Support;

/**
 * Shared structural configuration and TypeScript/TSX code examples
 * for the 17 React component documentation pages (/docs/react/*).
 */
class ReactDocsRegistry
{
    /**
     * @return array<string, mixed>
     */
    public static function component(string $key): array
    {
        $catalog = self::allComponents();

        abort_unless(isset($catalog[$key]), 404);

        return $catalog[$key];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public static function allComponents(): array
    {
        return [
            'button' => [
                'route' => 'docs.react.button.index',
                'groupKey' => 'actions',
                'badges' => ['variant', 'size', 'loading', 'href', 'className="rounded-full"'],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.button.sections.variants.title',
                        'descKey' => 'components.button.sections.variants.desc',
                        'demo' => 'button-variants',
                        'code' => <<<'TSX'
import { Button } from 'vibeui';

export function ButtonVariants() {
  return (
    <div className="flex flex-wrap gap-2.5">
      <Button variant="default">Default</Button>
      <Button variant="primary">Primary</Button>
      <Button variant="secondary">Secondary</Button>
      <Button variant="outline">Outline</Button>
      <Button variant="ghost">Ghost</Button>
      <Button variant="surface">Surface</Button>
      <Button variant="destructive">Destructive</Button>
      <Button variant="success">Success</Button>
      <Button variant="warning">Warning</Button>
      <Button variant="info">Info</Button>
      <Button variant="link">Link</Button>
      <Button variant="primary" className="rounded-full">Rounded Full</Button>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.button.sections.sizes.title',
                        'descKey' => 'components.button.sections.sizes.desc',
                        'demo' => 'button-sizes',
                        'code' => <<<'TSX'
import { Button } from 'vibeui';

export function ButtonSizes() {
  return (
    <div className="flex flex-wrap items-center gap-2.5">
      <Button size="xs">Extra Small</Button>
      <Button size="sm">Small</Button>
      <Button size="md">Medium</Button>
      <Button size="lg">Large</Button>
      <Button size="xl">Extra Large</Button>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'states',
                        'titleKey' => 'components.button.sections.states.title',
                        'descKey' => 'components.button.sections.states.desc',
                        'demo' => 'button-states',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, ButtonGroup } from 'vibeui';

export function ButtonStates() {
  const [loading, setLoading] = useState(false);

  return (
    <div className="flex flex-wrap items-center gap-3">
      <Button loading={loading ? 'Deploying...' : false} onClick={() => setLoading(true)}>
        Trigger Loading
      </Button>
      <Button disabled>Disabled</Button>
      <ButtonGroup>
        <Button variant="ghost" size="sm">Day</Button>
        <Button variant="ghost" size="sm">Week</Button>
        <Button variant="primary" size="sm">Month</Button>
      </ButtonGroup>
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'default' | 'primary' | 'secondary' | 'outline' | 'ghost' | 'surface' | 'destructive' | 'danger' | 'success' | 'warning' | 'info' | 'link'", "'primary'", 'Matches Vibe UI Livewire button palette 1:1.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl' | 'icon-xs' | 'icon-sm' | 'icon-md' | 'icon-lg' | 'icon-xl' | 'icon-2xl' | '10' | 'icon-10' | '12' | 'icon-12' | 'auto' | 'none'", "'md'", 'Button height and padding scale matching Livewire <vibe:button>.'],
                    ['loading', 'boolean | string', 'false', 'Renders spinner and sets aria-busy; string values show custom loading text.'],
                    ['pulse / animation', "boolean | 'pulse' | 'shake' | 'pop' | 'bounce' | 'wobble'", 'false', 'Applies Vibe UI keyframe entrance or attention animation.'],
                    ['className', 'string | undefined', 'undefined', 'Use className="rounded-full" for pill styling (no pill prop).'],
                ],
            ],
            'badge' => [
                'route' => 'docs.react.badge.index',
                'groupKey' => 'actions',
                'badges' => ['variant', 'size', 'dot', 'dotPulse', 'onDismiss'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.badge.sections.overview.title',
                        'descKey' => 'components.badge.sections.overview.desc',
                        'demo' => 'badge-demo',
                        'code' => <<<'TSX'
import { Badge } from 'vibeui';

export function BadgeExamples() {
  return (
    <div className="flex flex-wrap items-center gap-2">
      <Badge variant="default">Default</Badge>
      <Badge variant="success" dot dotPulse>Operational</Badge>
      <Badge variant="warning" dot>Degraded</Badge>
      <Badge variant="destructive" size="xs">XS</Badge>
      <Badge variant="outline" className="rounded-full">v1.0</Badge>
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'default' | 'primary' | 'secondary' | 'outline' | 'ghost' | 'destructive' | 'danger' | 'success' | 'warning' | 'info'", "'default'", 'Semantic badge palette matching Vibe Blade.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Padding, height, and font-size scale.'],
                    ['dot', 'boolean', 'false', 'Prepends a colored status indicator dot.'],
                    ['dotPulse', 'boolean', 'false', 'Animates a ping ring on the dot when dot is enabled.'],
                    ['onDismiss', '(() => void) | undefined', 'undefined', 'Renders an accessible remove button inside the badge.'],
                ],
            ],
            'card' => [
                'route' => 'docs.react.card.index',
                'groupKey' => 'actions',
                'badges' => ['CardHeader', 'CardContent', 'CardAlert', 'CardFooter'],
                'sections' => [
                    [
                        'id' => 'composition',
                        'titleKey' => 'components.card.sections.composition.title',
                        'descKey' => 'components.card.sections.composition.desc',
                        'demo' => 'card-demo',
                        'code' => <<<'TSX'
import {
  Badge, Button, Card, CardAlert, CardContent,
  CardDescription, CardFooter, CardHeader, CardTitle,
} from 'vibeui';

export function TelemetryCard() {
  return (
    <Card>
      <CardHeader>
        <CardTitle>Axum + Inertia Telemetry</CardTitle>
        <CardDescription>Realtime worker throughput and build status.</CardDescription>
      </CardHeader>
      <CardContent className="space-y-3">
        <CardAlert variant="success">All Rust SSR workers are healthy.</CardAlert>
      </CardContent>
      <CardFooter className="justify-between">
        <Badge variant="outline" size="sm">Updated 2m ago</Badge>
        <Button size="xs">View Logs</Button>
      </CardFooter>
    </Card>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'default' | 'outline' | 'ghost' | 'flat' | 'muted' | 'elevated' | 'container'", "'default'", 'Surface border, shadow, and background treatment matching Vibe Blade.'],
                    ['CardAlert.variant', "'default' | 'info' | 'success' | 'warning' | 'destructive' | 'primary'", "'info'", 'Semantic alert tone inside cards.'],
                    ['CardAlert.appearance', "'subtle' | 'outline' | 'solid' | 'accent-left'", "'subtle'", 'Border and fill intensity matching <vibe:card.alert>.'],
                ],
            ],
            'clipboard' => [
                'route' => 'docs.react.clipboard.index',
                'groupKey' => 'actions',
                'badges' => ['box', 'inline', 'masked', 'aria-live'],
                'sections' => [
                    [
                        'id' => 'copy-boxes',
                        'titleKey' => 'components.clipboard.sections.boxes.title',
                        'descKey' => 'components.clipboard.sections.boxes.desc',
                        'demo' => 'clipboard-demo',
                        'code' => <<<'TSX'
import { Clipboard } from 'vibeui';

export function CopySecrets() {
  return (
    <div className="space-y-4">
      <Clipboard
        label="NPM Install Command"
        variant="code"
        prefix="$"
        value="npm install vibeui"
      />
      <Clipboard
        label="Webhook Secret"
        masked
        value="whsec_9a8f7e6d5c4b3a2f"
      />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['value', 'string', '—', 'Text value copied via Clipboard API (with legacy fallback).'],
                    ['mode', "'box' | 'inline' | undefined", 'auto', 'Defaults to box for field/code variants or inline icon trigger otherwise.'],
                    ['variant', "'field' | 'code' | 'outline' | 'ghost' | 'primary' | 'secondary' | 'surface' | 'default'", "'field'", 'Box or button trigger variant matching <vibe:clipboard>.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl' | 'icon-xs' | 'icon-sm' | 'icon-md' | 'icon-lg' | 'icon-xl'", "'md'", 'Box height or icon trigger size preset.'],
                    ['bubble', "'top' | 'bottom' | 'left' | 'right' | false", "'top'", 'Floating tooltip feedback position (.vibe-clipboard-tip).'],
                    ['masked', 'boolean', 'false', 'Masks value as password until user toggles reveal.'],
                    ['onCopy', '((value: string) => void) | undefined', 'undefined', 'Callback fired immediately after a successful copy.'],
                ],
            ],
            'input' => [
                'route' => 'docs.react.input.index',
                'groupKey' => 'forms',
                'badges' => ['prefix / suffix', 'viewable', 'error', 'className="rounded-full"'],
                'sections' => [
                    [
                        'id' => 'inputs',
                        'titleKey' => 'components.input.sections.variants.title',
                        'descKey' => 'components.input.sections.variants.desc',
                        'demo' => 'input-demo',
                        'code' => <<<'TSX'
import { Input } from 'vibeui';

export function InputExamples() {
  return (
    <div className="grid sm:grid-cols-2 gap-4">
      <Input label="Workspace Domain" prefix="https://" suffix=".teknovate.id" placeholder="acme" />
      <Input label="API Password" type="password" viewable defaultValue="secret" />
      <Input label="Search" variant="filled" className="rounded-full" placeholder="Query..." />
      <Input label="Email" error="Work email is required." />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'input-sizes',
                        'titleKey' => 'components.input.sections.sizes.title',
                        'descKey' => 'components.input.sections.sizes.desc',
                        'demo' => 'input-sizes',
                        'code' => <<<'TSX'
import { Input } from 'vibeui';

export function InputSizes() {
  return (
    <div className="space-y-3">
      <Input size="xs" placeholder="Extra small (xs)" />
      <Input size="sm" placeholder="Small (sm)" />
      <Input size="md" placeholder="Medium (md)" />
      <Input size="lg" placeholder="Large (lg)" />
      <Input size="xl" placeholder="Extra large (xl)" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'default' | 'primary' | 'outline' | 'filled' | 'flush' | 'ghost'", "'default'", 'Border and surface styling.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Height and typography scale.'],
                    ['prefix / suffix', 'ReactNode', 'undefined', 'Inline non-interactive or clickable text add-ons.'],
                    ['viewable', 'boolean', 'false', 'Adds password visibility toggle button when type="password".'],
                    ['error', 'string | boolean | null', 'undefined', 'Marks field aria-invalid="true" and renders accessible alert text.'],
                ],
            ],
            'textarea' => [
                'route' => 'docs.react.textarea.index',
                'groupKey' => 'forms',
                'badges' => ['autoResize', 'field-sizing', 'showCount'],
                'sections' => [
                    [
                        'id' => 'autoresize',
                        'titleKey' => 'components.textarea.sections.autoresize.title',
                        'descKey' => 'components.textarea.sections.autoresize.desc',
                        'demo' => 'textarea-demo',
                        'code' => <<<'TSX'
import { Textarea } from 'vibeui';

export function NotesField() {
  return (
    <Textarea
      label="Release Notes"
      autoResize
      showCount
      maxLength={180}
      placeholder="Summarize your deployment..."
    />
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Text padding and border-radius scale.'],
                    ['autoResize', 'boolean', 'false', 'Progressive CSS field-sizing with scrollHeight JS fallback.'],
                    ['showCount', 'boolean', 'false', 'Displays live character counter when maxLength is set.'],
                    ['variant', "'default' | 'primary' | 'outline' | 'filled' | 'flush' | 'ghost'", "'default'", 'Surface style matching <Input>.'],
                ],
            ],
            'select' => [
                'route' => 'docs.react.select.index',
                'groupKey' => 'forms',
                'badges' => ['searchable', 'multiple', 'clearable', 'role="combobox"'],
                'sections' => [
                    [
                        'id' => 'searchable-multi',
                        'titleKey' => 'components.select.sections.searchable.title',
                        'descKey' => 'components.select.sections.searchable.desc',
                        'demo' => 'select-demo',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Select } from 'vibeui';

const options = [
  { value: 'laravel-rust', label: 'Laravel Rust + Inertia v3' },
  { value: 'vite-react', label: 'Vite Plus + React 19' },
];

export function RuntimeSelect() {
  const [value, setValue] = useState('laravel-rust');
  return <Select label="Target Runtime" searchable clearable options={options} value={value} onValueChange={(v) => setValue(String(v))} />;
}
TSX,
                    ],
                ],
                'props' => [
                    ['options', 'VibeSelectOption[]', '—', 'Structured options with value, label, optional description and disabled.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Trigger height, chip badge scale, and chevron size.'],
                    ['multiple', 'boolean', 'false', 'Enables removable multi-select chips and array values.'],
                    ['searchable', 'boolean', 'false', 'Shows a live filter input inside the dropdown listbox.'],
                    ['clearable', 'boolean', 'false', 'Adds a button to reset selection to empty or [].'],
                ],
            ],
            'checkbox' => [
                'route' => 'docs.react.checkbox.index',
                'groupKey' => 'forms',
                'badges' => ['indeterminate', 'card', 'CheckboxGroup'],
                'sections' => [
                    [
                        'id' => 'groups-cards',
                        'titleKey' => 'components.checkbox.sections.groups.title',
                        'descKey' => 'components.checkbox.sections.groups.desc',
                        'demo' => 'checkbox-demo',
                        'code' => <<<'TSX'
import { Checkbox, CheckboxGroup } from 'vibeui';

export function CapabilityCheckboxes() {
  return (
    <CheckboxGroup legend="Capabilities">
      <Checkbox label="Select all" indeterminate />
      <Checkbox card variant="primary" label="React TSX" description="Copy local sources." />
    </CheckboxGroup>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Checkbox square indicator and label typography scale.'],
                    ['indeterminate', 'boolean', 'false', 'Syncs native HTMLInputElement.indeterminate visual & ARIA state.'],
                    ['card', 'boolean', 'false', 'Renders a selectable card surface around checkbox + description.'],
                    ['onCheckedChange', '((checked: boolean) => void) | undefined', 'undefined', 'Boolean change convenience handler.'],
                ],
            ],
            'radio' => [
                'route' => 'docs.react.radio.index',
                'groupKey' => 'forms',
                'badges' => ['RadioGroup', 'card', 'orientation'],
                'sections' => [
                    [
                        'id' => 'radio-group',
                        'titleKey' => 'components.radio.sections.group.title',
                        'descKey' => 'components.radio.sections.group.desc',
                        'demo' => 'radio-demo',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Radio, RadioGroup } from 'vibeui';

export function PlanSelector() {
  const [plan, setPlan] = useState('pro');
  return (
    <RadioGroup legend="Plan" value={plan} onValueChange={setPlan}>
      <Radio card value="starter" label="Starter" description="Side projects" />
      <Radio card value="pro" label="Pro Team" description="Production workspaces" />
    </RadioGroup>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['RadioGroup.value', 'string | undefined', 'undefined', 'Controlled selected radio value.'],
                    ['RadioGroup.onValueChange', '((value: string) => void) | undefined', 'undefined', 'Fires with the selected item value.'],
                    ['Radio.size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Radio circle and label typography scale.'],
                    ['Radio.card', 'boolean', 'false', 'Enables selectable card tile styling.'],
                ],
            ],
            'switch' => [
                'route' => 'docs.react.switch.index',
                'groupKey' => 'forms',
                'badges' => ['role="switch"', 'labelPlacement', 'variants'],
                'sections' => [
                    [
                        'id' => 'switches',
                        'titleKey' => 'components.switch.sections.overview.title',
                        'descKey' => 'components.switch.sections.overview.desc',
                        'demo' => 'switch-demo',
                        'code' => <<<'TSX'
import { Switch } from 'vibeui';

export function SettingsSwitches() {
  return (
    <div className="space-y-3">
      <Switch label="Strict TypeScript" description="Disallow implicit any." defaultChecked />
      <Switch label="Auto-sync Tokens" variant="success" labelPlacement="justify" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Track, thumb, and label scale matching <vibe:switch>.'],
                    ['labelPlacement', "'right' | 'left' | 'justify'", "'right'", 'Positions text before, after, or spread across full container width.'],
                    ['variant', "'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'info'", "'primary'", 'Active track color token.'],
                    ['onCheckedChange', '((checked: boolean) => void) | undefined', 'undefined', 'Boolean change convenience handler.'],
                ],
            ],
            'modal' => [
                'route' => 'docs.react.modal.index',
                'groupKey' => 'data_nav',
                'badges' => ['<dialog>', 'closedby', 'dismissible'],
                'sections' => [
                    [
                        'id' => 'native-dialog',
                        'titleKey' => 'components.modal.sections.dialog.title',
                        'descKey' => 'components.modal.sections.dialog.desc',
                        'demo' => 'modal-demo',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Modal } from 'vibeui';

export function DeployModal() {
  const [open, setOpen] = useState(false);

  return (
    <>
      <Button onClick={() => setOpen(true)}>Open Modal</Button>
      <Modal
        open={open}
        onOpenChange={setOpen}
        title="Deploy to Production"
        description="Built on native Top-Layer <dialog>."
        footer={<Button onClick={() => setOpen(false)}>Confirm</Button>}
      >
        <p className="text-muted-foreground">Press Escape or click outside to close.</p>
      </Modal>
    </>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['open', 'boolean', '—', 'Controls dialog.showModal() and dialog.close().'],
                    ['onOpenChange', '(open: boolean) => void', '—', 'Synchronizes close requests from Escape, backdrop click, or close button.'],
                    ['dismissible', 'boolean', 'true', 'Sets closedby="any"|"none" and triggers gentle shake if false.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl' | '3xl' | '4xl' | '5xl' | '6xl' | '7xl' | 'full'", "'md'", 'Max-width constraint.'],
                ],
            ],
            'sheet' => [
                'route' => 'docs.react.sheet.index',
                'groupKey' => 'data_nav',
                'badges' => ['position', '<dialog>', 'slide-over'],
                'sections' => [
                    [
                        'id' => 'positions',
                        'titleKey' => 'components.sheet.sections.positions.title',
                        'descKey' => 'components.sheet.sections.positions.desc',
                        'demo' => 'sheet-demo',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Sheet } from 'vibeui';

export function DrawerExample() {
  const [open, setOpen] = useState(false);

  return (
    <>
      <Button onClick={() => setOpen(true)}>Open Sheet</Button>
      <Sheet open={open} onOpenChange={setOpen} position="right" title="Filters">
        Slide-over panel content here.
      </Sheet>
    </>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['position', "'right' | 'left' | 'top' | 'bottom'", "'right'", 'Screen edge the drawer anchors to.'],
                    ['size', "'sm' | 'md' | 'lg' | 'xl' | '2xl' | 'full' | number", "'md'", 'Drawer width/height preset or custom pixel number.'],
                    ['dismissible', 'boolean', 'true', 'Whether Escape or outside click closes the sheet.'],
                ],
            ],
            'tabs' => [
                'route' => 'docs.react.tabs.index',
                'groupKey' => 'data_nav',
                'badges' => ['pill', 'underline', 'button', 'sidebar'],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.tabs.sections.variants.title',
                        'descKey' => 'components.tabs.sections.variants.desc',
                        'demo' => 'tabs-demo',
                        'code' => <<<'TSX'
import { Tabs, TabsList, TabsPanel, TabsPanels, TabsTrigger } from 'vibeui';

export function SettingsTabs() {
  return (
    <Tabs defaultValue="general" variant="underline">
      <TabsList>
        <TabsTrigger value="general">General</TabsTrigger>
        <TabsTrigger value="security">Security</TabsTrigger>
      </TabsList>
      <TabsPanels>
        <TabsPanel value="general">General preferences</TabsPanel>
        <TabsPanel value="security">API tokens & CSP</TabsPanel>
      </TabsPanels>
    </Tabs>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'pill' | 'underline' | 'button' | 'sidebar'", "'pill'", 'Tab list presentation variant.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Tab trigger height, padding, and text scale.'],
                    ['layout', "'rows' | 'cols'", "'rows'", 'Horizontal tab bar or vertical sidebar tabs.'],
                    ['value / defaultValue', 'string', "''", 'Controlled or uncontrolled active tab identifier.'],
                ],
            ],
            'alert' => [
                'route' => 'docs.react.alert.index',
                'groupKey' => 'data_nav',
                'badges' => ['AlertProvider', 'useVibeAlert', 'confirm()', 'AlertBanner'],
                'sections' => [
                    [
                        'id' => 'async-confirm',
                        'titleKey' => 'components.alert.sections.confirm.title',
                        'descKey' => 'components.alert.sections.confirm.desc',
                        'demo' => 'alert-demo',
                        'code' => <<<'TSX'
import { AlertBanner, Button, useVibeAlert } from 'vibeui';

export function RevokeKeyAction() {
  const { confirm } = useVibeAlert();

  async function handleRevoke() {
    const confirmed = await confirm({
      title: 'Revoke API Key?',
      message: 'Connected workers will lose access immediately.',
    });
    if (confirmed) console.log('Revoked');
  }

  return (
    <div className="space-y-3">
      <Button variant="destructive" onClick={handleRevoke}>Revoke Key</Button>
      <AlertBanner variant="warning" title="Inline Callout">Non-blocking page warning.</AlertBanner>
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['alert(options)', '(AlertOptions | string) => Promise<boolean>', '—', 'Displays modal alertdialog and resolves true on confirmation.'],
                    ['confirm(options)', '(AlertOptions | string) => Promise<boolean>', '—', 'Pre-configured destructive confirm dialog resolving boolean.'],
                    ['AlertBanner.variant', "'info' | 'success' | 'warning' | 'error'", "'info'", 'Inline non-modal callout variant.'],
                    ['AlertBanner.size', "'sm' | 'md' | 'lg'", "'md'", 'Inline callout padding and typography scale.'],
                ],
            ],
            'toast' => [
                'route' => 'docs.react.toast.index',
                'groupKey' => 'data_nav',
                'badges' => ['popover="manual"', 'useVibeToast', 'useInertiaFlashToast'],
                'sections' => [
                    [
                        'id' => 'top-layer-toast',
                        'titleKey' => 'components.toast.sections.overview.title',
                        'descKey' => 'components.toast.sections.overview.desc',
                        'demo' => 'toast-demo',
                        'code' => <<<'TSX'
import { Button, useVibeToast, useInertiaFlashToast } from 'vibeui';

export function ToastActions({ flash }: { flash?: { toast_success?: string } }) {
  const toast = useVibeToast();
  useInertiaFlashToast(flash);

  return (
    <Button variant="success" onClick={() => toast.success('Record persisted.', 'Saved')}>
      Trigger Success Toast
    </Button>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['position', "'top-right' | 'top-left' | 'bottom-right' | 'bottom-left' | 'top-center' | 'bottom-center'", "'bottom-right'", 'Top-Layer popover corner alignment.'],
                    ['timeout', 'number', '3200', 'Auto-dismiss delay in milliseconds (paused on hover/focus).'],
                    ['useInertiaFlashToast', '(flash?: InertiaFlashPayload) => void', '—', 'Automatically converts Inertia flash props into live Vibe toasts.'],
                ],
            ],
            'table' => [
                'route' => 'docs.react.table.index',
                'groupKey' => 'data_nav',
                'badges' => ['TablePagination', 'TableEmpty', 'No Livewire'],
                'sections' => [
                    [
                        'id' => 'structured-table',
                        'titleKey' => 'components.table.sections.overview.title',
                        'descKey' => 'components.table.sections.overview.desc',
                        'demo' => 'table-demo',
                        'center' => false,
                        'code' => <<<'TSX'
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from 'vibeui';

export function ServiceTable({ rows }: { rows: Array<{ id: string; name: string }> }) {
  return (
    <Table variant="striped" caption="Active microservices">
      <TableHeader>
        <TableRow>
          <TableHead>Service</TableHead>
        </TableRow>
      </TableHeader>
      <TableBody>
        {rows.map((r) => (
          <TableRow key={r.id}><TableCell>{r.name}</TableCell></TableRow>
        ))}
      </TableBody>
    </Table>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'default' | 'striped' | 'bordered' | 'flush'", "'default'", 'Row striping, cell borders, or flush container edges.'],
                    ['dense', 'boolean', 'false', 'Reduces header and cell padding for compact tables.'],
                    ['hoverable', 'boolean', 'true', 'Highlights table body rows on pointer hover.'],
                    ['TablePagination', '{ page, totalPages, onPageChange }', '—', 'Stateless pagination footer ready for Inertia server-paginated meta.'],
                ],
            ],
            'chart' => [
                'route' => 'docs.react.chart.index',
                'groupKey' => 'data_nav',
                'badges' => ['Chart.js v4', 'applyVibeChartTheme', 'Dark-mode Observer'],
                'sections' => [
                    [
                        'id' => 'bar-chart',
                        'titleKey' => 'components.chart.sections.bar.title',
                        'descKey' => 'components.chart.sections.bar.desc',
                        'demo' => 'chart-bar',
                        'center' => false,
                        'code' => <<<'TSX'
import { VibeChart } from 'vibeui';

export function MonthlyBarChart() {
  return (
    <VibeChart
      height={260}
      ariaLabel="Monthly API requests bar chart"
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
                        'id' => 'line-chart',
                        'titleKey' => 'components.chart.sections.line.title',
                        'descKey' => 'components.chart.sections.line.desc',
                        'demo' => 'chart-line',
                        'center' => false,
                        'code' => <<<'TSX'
import { VibeChart } from 'vibeui';

export function ThroughputLineChart() {
  return (
    <VibeChart
      height={260}
      ariaLabel="Weekly throughput line chart"
      config={{
        type: 'line',
        data: {
          labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
          datasets: [{ label: 'req/s', data: [1200, 1480, 1390, 1720, 1950], tension: 0.35 }],
        },
      }}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'doughnut-chart',
                        'titleKey' => 'components.chart.sections.doughnut.title',
                        'descKey' => 'components.chart.sections.doughnut.desc',
                        'demo' => 'chart-doughnut',
                        'center' => false,
                        'code' => <<<'TSX'
import { VibeChart } from 'vibeui';

export function SpendDoughnutChart() {
  return (
    <VibeChart
      height={260}
      ariaLabel="Infrastructure spend doughnut chart"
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
