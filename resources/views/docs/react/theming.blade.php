@php
    $themeDemoCode = <<<'TSX'
import { Badge, Button, ButtonGroup, useVibeTheme } from 'vibeui';

export function ThemeSwitcher() {
  const { mode, isDark, setMode } = useVibeTheme();

  return (
    <div className="flex items-center justify-between gap-3">
      <ButtonGroup>
        {(['light', 'dark', 'system'] as const).map((m) => (
          <Button
            key={m}
            variant={mode === m ? 'primary' : 'secondary'}
            onClick={() => setMode(m)}
          >
            {m}
          </Button>
        ))}
      </ButtonGroup>
      <Badge variant="secondary" className="rounded-full font-mono">
        {isDark ? 'dark active' : 'light active'}
      </Badge>
    </div>
  );
}
TSX;

    $syncCode = <<<'TSX'
import { applyVibeColorMode, isVibeDarkActive, useVibeTheme } from 'vibeui';

// Apply imperatively outside React render trees
applyVibeColorMode('dark');

// Reactively track live state inside components
const { mode, isDark, setMode, toggle } = useVibeTheme('system');
TSX;

    $foucCode = <<<'HTML'
<meta name="color-scheme" content="light dark" />
<script>
  const scheme = localStorage.getItem('vibe-theme') || localStorage.getItem('color-scheme') || 'system';
  const dark = scheme === 'dark' || (scheme === 'system' && matchMedia('(prefers-color-scheme: dark)').matches);
  document.documentElement.classList.toggle('dark', dark);
</script>
HTML;

    $chartThemeCode = <<<'TSX'
import { useEffect } from 'react';
import { applyVibeChartTheme } from 'vibeui';

useEffect(() => {
  const onTheme = () => chartInstance?.update();
  window.addEventListener('vibe-theme-changed', onTheme);
  return () => window.removeEventListener('vibe-theme-changed', onTheme);
}, []);
TSX;

    $apiProps = [
        ['mode', "'light' | 'dark' | 'system'", "'system'", 'Active persisted theme preference stored under vibe-theme & color-scheme.'],
        ['isDark', 'boolean', 'false', 'Resolved effective boolean state after evaluating system prefers-color-scheme.'],
        ['setMode', '(mode: VibeColorMode) => void', '—', 'Updates html.dark, meta[name="color-scheme"], localStorage, and vibe-theme-changed event.'],
        ['toggle', '() => void', '—', 'Switches cleanly between explicit light and dark modes.'],
        ['applyVibeColorMode', '(mode: VibeColorMode) => boolean', '—', 'Standalone imperative helper returning the resolved isDark boolean.'],
    ];
@endphp

<x-docs.ui.page
    :title="__('docs/react.pages.theming.title')"
    :description="__('docs/react.pages.theming.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.home'), 'url' => '/'],
        ['name' => __('docs/common.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/react.pages.group'), 'url' => route('docs.react.index')],
        ['name' => __('docs/react.nav.theming'), 'url' => route('docs.react.theming')],
    ]"
    currentRoute="docs.react.theming"
>
    <x-docs.ui.hero
        :badge="__('docs/react.pages.badge')"
        secondaryBadge="useVibeTheme"
        :group="__('docs/react.groups.get_started')"
        :title="__('docs/react.pages.theming.title')"
        :description="__('docs/react.pages.theming.description')"
    />

    <x-docs.ui.section id="switcher" :title="__('docs/react.pages.theming.demo_title')" :description="__('docs/react.pages.theming.demo_desc')">
        <x-docs.ui.react-preview demo="theming-demo" :code="$themeDemoCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="dom-sync" :title="__('docs/react.pages.theming.sync_title')" :description="__('docs/react.pages.theming.sync_desc')" divider>
        <x-docs.ui.react-preview demo="theming-sync" :code="$syncCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="anti-fouc" :title="__('docs/react.pages.theming.fouc_title')" :description="__('docs/react.pages.theming.fouc_desc')" divider>
        <vibe:highlight language="html" title="resources/views/app.html (<head>)" :lineNumbers="true" :code="$foucCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="listeners" :title="__('docs/react.pages.theming.listeners_title')" :description="__('docs/react.pages.theming.listeners_desc')" divider>
        <vibe:highlight language="tsx" title="Listening to vibe-theme-changed" :lineNumbers="true" :code="$chartThemeCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="theming-api" :title="__('docs/react.pages.theming.props_title')" divider>
        <x-docs.ui.props-table :headers="['Member', 'Signature', 'Default', 'Description']" :items="$apiProps" />
    </x-docs.ui.section>
</x-docs.ui.page>
