@php
    $themingCode = <<<'TSX'
import { Badge, Button, ButtonGroup, useVibeTheme } from 'vibeui';

export function ThemeSwitcher() {
  const { mode, isDark, setMode } = useVibeTheme();

  return (
    <div className="flex items-center gap-3">
      <ButtonGroup>
        {(['light', 'dark', 'system'] as const).map((m) => (
          <Button
            key={m}
            size="sm"
            variant={mode === m ? 'primary' : 'secondary'}
            onClick={() => setMode(m)}
          >
            {m}
          </Button>
        ))}
      </ButtonGroup>
      <Badge variant="outline">{isDark ? 'dark active' : 'light active'}</Badge>
    </div>
  );
}
TSX;

    $props = [
        ['mode', "'light' | 'dark' | 'system'", "'system'", 'Current user preference synced with localStorage (`vibe-theme` and `color-scheme`).'],
        ['isDark', 'boolean', 'false', 'Resolved boolean reflecting current `.dark` or media query dark state.'],
        ['setMode', '(mode: VibeColorMode) => void', '—', 'Updates both `document.documentElement.classList` and `meta[name="color-scheme"]`.'],
        ['toggle', '() => void', '—', 'Toggles cleanly between light and dark modes.'],
    ];
@endphp

<x-docs.ui.page
    :title="__('docs/react.pages.theming.title')"
    :description="__('docs/react.pages.theming.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/react.pages.group'), 'url' => route('docs.react.index')],
        ['name' => __('docs/react.nav.theming'), 'url' => route('docs.react.theming')],
    ]"
    currentRoute="docs.react.theming"
>
    <x-docs.ui.hero
        :badge="__('docs/react.pages.badge')"
        :group="__('docs/react.groups.get_started')"
        :title="__('docs/react.pages.theming.title')"
        :description="__('docs/react.pages.theming.description')"
    />

    <x-docs.ui.section
        id="theming-demo"
        :title="__('docs/react.pages.theming.demo_title')"
        :description="__('docs/react.pages.theming.demo_desc')"
    >
        <x-docs.ui.react-preview demo="theming-demo" :code="$themingCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="theming-api" :title="__('docs/react.pages.theming.props_title')" divider>
        <x-docs.ui.props-table :items="$props" />
    </x-docs.ui.section>
</x-docs.ui.page>
