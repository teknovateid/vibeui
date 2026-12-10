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
        badgeVariant="primary"
        secondaryBadge="useVibeShortcut"
        :group="__('docs/react.groups.get_started')"
        :title="__('docs/react.pages.shortcut.title')"
        :description="__('docs/react.pages.shortcut.description')"
        currentRoute="docs.react.shortcut"
    />

    <x-docs.ui.callout variant="info" :title="__('docs/react.pages.shortcut.callout_title')">
        {!! \App\Support\DocsText::inline(__('docs/react.pages.shortcut.callout_body')) !!}
    </x-docs.ui.callout>

    <x-docs.ui.section id="overview" :title="__('docs/react.pages.shortcut.demo_title')" :description="__('docs/react.pages.shortcut.demo_desc')" divider>
        <x-docs.ui.react-preview demo="shortcut-demo" :code="$demoCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="keycaps" :title="__('docs/react.pages.shortcut.format_title')" :description="__('docs/react.pages.shortcut.format_desc')" divider>
        <x-docs.ui.react-preview demo="shortcut-format" :code="$formatCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="scoped-inputs" :title="__('docs/react.pages.shortcut.scoped_title')" :description="__('docs/react.pages.shortcut.scoped_desc')" divider>
        <vibe:highlight language="tsx" :title="__('docs/react.pages.shortcut.scoped_code_title')" :lineNumbers="true" :code="$scopedInputsCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="api-reference" :title="__('docs/react.pages.shortcut.api_title')" :description="__('docs/react.pages.shortcut.api_desc')" divider>
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="shortcut-props" class="text-base font-semibold text-foreground">{!! \App\Support\DocsText::inline(__('docs/react.pages.shortcut.props_title')) !!}</h3>
                <x-docs.ui.props-table :items="__('docs/react.pages.shortcut.hook_rows')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="modal-props" class="text-base font-semibold text-foreground">{!! \App\Support\DocsText::inline(__('docs/react.pages.shortcut.modal_props_title')) !!}</h3>
                <x-docs.ui.props-table :items="__('docs/react.pages.shortcut.modal_rows')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="helpers" class="text-base font-semibold text-foreground">{!! \App\Support\DocsText::inline(__('docs/react.pages.shortcut.helpers_title')) !!}</h3>
                <x-docs.ui.props-table :headers="__('docs/react.pages.shortcut.helpers_headers')" :items="__('docs/react.pages.shortcut.helpers_rows')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
