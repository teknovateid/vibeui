@php
    $shortcutCode = <<<'TSX'
import { useState } from 'react';
import { Button, ShortcutModal, useVibeShortcut, type ShortcutItem } from 'vibeui';

export function ShortcutsWorkspace() {
  const [open, setOpen] = useState(false);
  const [items, setItems] = useState<ShortcutItem[]>([
    { id: 'search', label: 'Quick search', combo: 'mod+k', group: 'Navigation' },
    { id: 'save', label: 'Save changes', combo: 'mod+s', group: 'Editor' },
  ]);

  useVibeShortcut(
    items.map((item) => ({
      id: item.id,
      keys: item.combo,
      action: () => console.log('Triggered:', item.id),
    })),
  );

  return (
    <>
      <Button onClick={() => setOpen(true)}>Open Shortcuts (F1)</Button>
      <ShortcutModal
        open={open}
        onOpenChange={setOpen}
        shortcuts={items}
        onChangeCombo={(id, nextCombo) =>
          setItems((prev) => prev.map((it) => (it.id === id ? { ...it, combo: nextCombo } : it)))
        }
      />
    </>
  );
}
TSX;

    $props = [
        ['VibeShortcutBinding.keys', 'string | string[]', '—', 'Key combination string like `"mod+k"`, `"mod+shift+n"`, or `"F1"`.'],
        ['VibeShortcutBinding.triggerInInputs', 'boolean | fn', 'false', 'Whether shortcut still triggers while typing in inputs/textareas.'],
        ['VibeShortcutBinding.action', '(event: KeyboardEvent) => void', '—', 'Callback invoked when combination matches.'],
        ['ShortcutModal.toggleCombo', 'string', "'F1'", 'Global hotkey that toggles the shortcuts help modal open or closed.'],
        ['ShortcutModal.onChangeCombo', '(id: string, nextCombo: string) => void', 'undefined', 'Enables interactive Record button next to each binding row.'],
    ];
@endphp

<x-docs.ui.page
    :title="__('docs/react.pages.shortcut.title')"
    :description="__('docs/react.pages.shortcut.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/react.pages.group'), 'url' => route('docs.react.index')],
        ['name' => __('docs/react.nav.shortcut'), 'url' => route('docs.react.shortcut')],
    ]"
    currentRoute="docs.react.shortcut"
>
    <x-docs.ui.hero
        :badge="__('docs/react.pages.badge')"
        :group="__('docs/react.groups.get_started')"
        :title="__('docs/react.pages.shortcut.title')"
        :description="__('docs/react.pages.shortcut.description')"
    />

    <x-docs.ui.section
        id="shortcut-demo"
        :title="__('docs/react.pages.shortcut.demo_title')"
        :description="__('docs/react.pages.shortcut.demo_desc')"
    >
        <x-docs.ui.react-preview demo="shortcut-demo" :code="$shortcutCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="shortcut-props" :title="__('docs/react.pages.shortcut.props_title')" divider>
        <x-docs.ui.props-table :items="$props" />
    </x-docs.ui.section>
</x-docs.ui.page>
