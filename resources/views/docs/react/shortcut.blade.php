@php
    $demoCode = <<<'TSX'
import { useState } from 'react';
import { Button, ShortcutModal, useVibeShortcut, type ShortcutItem } from 'vibeui';

export function ShortcutExample() {
  const [open, setOpen] = useState(false);
  const [items, setItems] = useState<ShortcutItem[]>([
    { id: 'search', label: 'Quick search', combo: 'mod+k', group: 'Navigation' },
    { id: 'save', label: 'Save settings', combo: 'mod+s', group: 'Editor' },
  ]);

  useVibeShortcut(
    items.map((item) => ({
      id: item.id,
      keys: item.combo,
      action: () => console.log('Fired:', item.id),
    })),
  );

  return (
    <>
      <Button onClick={() => setOpen(true)}>Open Shortcuts Modal</Button>
      <ShortcutModal
        open={open}
        onOpenChange={setOpen}
        shortcuts={items}
        onChangeCombo={(id, combo) =>
          setItems((prev) => prev.map((it) => (it.id === id ? { ...it, combo } : it)))
        }
        onResetDefaults={() => console.log('reset')}
      />
    </>
  );
}
TSX;

    $formatCode = <<<'TSX'
import { formatShortcutKeys, isApplePlatform, parseShortcutCombo } from 'vibeui';

const keys = formatShortcutKeys('mod+shift+k'); // ['⌘', 'Shift', 'K'] on macOS or ['Ctrl', 'Shift', 'K']
const tokens = parseShortcutCombo('mod+shift+k'); // ['mod', 'shift', 'k']
const apple = isApplePlatform();
TSX;

    $scopedInputsCode = <<<'TSX'
import { useVibeShortcut } from 'vibeui';

useVibeShortcut([
  {
    id: 'command-palette',
    keys: 'mod+k',
    altKeys: ['/'],
    // Ignore '/' inside <input> / <textarea>, still allow mod+k everywhere
    triggerInInputs: (_event, comboIndex) => comboIndex === 0,
    available: () => !document.querySelector('dialog[open]'),
    action: () => setSearchOpen(true),
  },
]);
TSX;

    $hookBindings = [
        ['id', 'string', 'required', 'Unique identifier used when updating or debugging registered bindings.'],
        ['keys', 'string | string[]', 'required', 'Primary key combo ("mod+k", "mod+shift+n", "Escape", "F1").'],
        ['altKeys', 'Array<string | string[]>', '—', 'Secondary key combinations mapped to the same handler.'],
        ['triggerInInputs', 'boolean | ((event, comboIndex) => boolean)', 'false', 'Allows firing inside input/textarea/contenteditable or conditionally per combo.'],
        ['allowRepeat', 'boolean', 'false', 'Re-runs action when key is held down continuously.'],
        ['preventDefault', 'boolean', 'true', 'Prevents default browser bindings (such as Ctrl+S / Cmd+K).'],
        ['available', '() => boolean', '—', 'Predicate evaluated before running the callback.'],
        ['action', '(event: KeyboardEvent) => void', 'required', 'Handler invoked when shortcut matches cleanly.'],
    ];

    $modalProps = [
        ['open / onOpenChange', 'boolean / (open: boolean) => void', '—', 'Controlled dialog state (works uncontrolled when omitted).'],
        ['shortcuts', 'ShortcutItem[]', 'required', 'Array of { id, label, combo, group? } rendered inside the help list.'],
        ['toggleCombo', 'string', "'F1'", 'Global shortcut toggled even inside form inputs to open or close the modal.'],
        ['title / description', 'string', 'defaults provided', 'Header copy shown at the top of the native <dialog> Modal.'],
        ['onChangeCombo', '(id: string, nextCombo: string) => void', '—', 'Enables inline "Record" buttons to capture new custom key combos.'],
        ['onResetDefaults', '() => void', '—', 'Displays "Reset defaults" footer action when provided.'],
    ];

    $helperRows = [
        ['formatShortcutKeys(combo)', 'string[]', 'Formats cross-platform keycaps ("mod" becomes ⌘ on macOS / Ctrl elsewhere).'],
        ['parseShortcutCombo(combo)', 'string[]', 'Splits key combination strings cleanly while preserving literal "+".'],
        ['matchesShortcutCombo(event, combo)', 'boolean', 'Matches physical KeyboardEvent modifiers and keys including shifted symbols.'],
        ['isApplePlatform()', 'boolean', 'SSR-safe check for Apple operating systems.'],
    ];
@endphp

<x-docs.ui.page
    :title="__('docs/react.pages.shortcut.title')"
    :description="__('docs/react.pages.shortcut.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.home'), 'url' => '/'],
        ['name' => __('docs/common.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/react.pages.group'), 'url' => route('docs.react.index')],
        ['name' => __('docs/react.nav.shortcut'), 'url' => route('docs.react.shortcut')],
    ]"
    currentRoute="docs.react.shortcut"
>
    <x-docs.ui.hero
        :badge="__('docs/react.pages.badge')"
        secondaryBadge="useVibeShortcut"
        :group="__('docs/react.groups.get_started')"
        :title="__('docs/react.pages.shortcut.title')"
        :description="__('docs/react.pages.shortcut.description')"
    />

    <x-docs.ui.callout variant="info" :title="__('docs/react.pages.shortcut.callout_title')">
        {{ __('docs/react.pages.shortcut.callout_body') }}
    </x-docs.ui.callout>

    <x-docs.ui.section id="overview" :title="__('docs/react.pages.shortcut.demo_title')" :description="__('docs/react.pages.shortcut.demo_desc')">
        <x-docs.ui.react-preview demo="shortcut-demo" :code="$demoCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="keycaps" :title="__('docs/react.pages.shortcut.format_title')" :description="__('docs/react.pages.shortcut.format_desc')" divider>
        <x-docs.ui.react-preview demo="shortcut-format" :code="$formatCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="scoped-inputs" :title="__('docs/react.pages.shortcut.scoped_title')" :description="__('docs/react.pages.shortcut.scoped_desc')" divider>
        <vibe:highlight language="tsx" title="Scoped Input & Modal Guard" :lineNumbers="true" :code="$scopedInputsCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="shortcut-props" :title="__('docs/react.pages.shortcut.props_title')" divider>
        <x-docs.ui.props-table :items="$hookBindings" />
    </x-docs.ui.section>

    <x-docs.ui.section id="modal-props" :title="__('docs/react.pages.shortcut.modal_props_title')" divider>
        <x-docs.ui.props-table :items="$modalProps" />
    </x-docs.ui.section>

    <x-docs.ui.section id="helpers" :title="__('docs/react.pages.shortcut.helpers_title')" divider>
        <x-docs.ui.props-table :headers="['Helper', 'Return Type', 'Description']" :items="$helperRows" />
    </x-docs.ui.section>
</x-docs.ui.page>
