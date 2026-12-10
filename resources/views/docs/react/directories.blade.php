@php
    $treeCode = <<<'PLAINTEXT'
project-root/
├── src/                        # Rust Axum handlers, extractors, Inertia props
├── resources/
│   ├── css/
│   │   ├── app.css             # Tailwind v4 + @import "vibeui/styles.css"
│   │   └── vibe/               # Optional copied stylesheets (via npx vibeui init)
│   ├── js/
│   │   ├── app.tsx             # ToastProvider + AlertProvider wrapping Inertia <App>
│   │   ├── ssr.tsx             # SSR entrypoint using renderToString()
│   │   ├── components/
│   │   │   └── vibe/           # Editable TSX components (when copied via npx vibeui add)
│   │   ├── layouts/            # Custom AppShell wrappers using SidebarLayout / TopbarLayout
│   │   └── pages/              # Inertia route pages
│   └── views/
│       └── app.html            # Tera root HTML template + anti-FOUC dark-mode script
├── .agents/
│   └── skills/vibeui-react/    # Optional AI agent rules & API reference
├── package.json
└── vite.config.ts
PLAINTEXT;

    $npmImport = <<<'TSX'
import { Button, Input, Modal, Table, TablePagination } from 'vibeui';
TSX;

    $cliImport = <<<'TSX'
import { Button } from '@/components/vibe/components/Button';
import { Modal } from '@/components/vibe/components/Modal';
TSX;

    $cssTokensSnippet = <<<'CSS'
@import "tailwindcss";
@import "vibeui/styles.css";

/* Override default OKLCH palette without forking component TSX */
:root {
  --radius: 0.625rem;
  --primary: oklch(0.55 0.22 255);
}
CSS;

    $hooksSnippet = <<<'TSX'
import {
  SidebarLayout,
  TopbarLayout,
  useVibeTheme,
  useVibeShortcut,
  useDialogController,
  applyVibeChartTheme,
  cn,
} from 'vibeui';
TSX;

    $i18nSnippet = <<<'TSX'
import { usePage } from '@inertiajs/react';
import { useInertiaFlashToast } from 'vibeui';

export function AppFlashBridge() {
  const { props } = usePage<{ flash?: { success?: string; error?: string }; locale?: string }>();
  useInertiaFlashToast(props.flash);
  return null;
}
TSX;

    $viteTsSnippet = <<<'JSON'
{
  "compilerOptions": {
    "target": "ES2022",
    "jsx": "react-jsx",
    "strict": true,
    "moduleResolution": "Bundler",
    "paths": { "@/*": ["./resources/js/*"] }
  }
}
JSON;
@endphp

<x-docs.ui.page
    :title="__('docs/react.pages.directories.title')"
    :description="__('docs/react.pages.directories.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.home'), 'url' => '/'],
        ['name' => __('docs/common.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/react.pages.group'), 'url' => route('docs.react.index')],
        ['name' => __('docs/react.nav.directories'), 'url' => route('docs.react.directories')],
    ]"
    currentRoute="docs.react.directories"
>
    <x-docs.ui.hero
        :badge="__('docs/react.pages.badge')"
        badgeVariant="primary"
        secondaryBadge="Structure"
        :group="__('docs/react.groups.get_started')"
        :title="__('docs/react.pages.directories.title')"
        :description="__('docs/react.pages.directories.description')"
        currentRoute="docs.react.directories"
    />

    <x-docs.ui.section id="workspace-tree" :title="__('docs/react.pages.directories.tree_title')" :description="__('docs/react.pages.directories.tree_desc')" divider>
        <vibe:highlight language="plaintext" :title="__('docs/react.pages.directories.tree_code_title')" :code="$treeCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="npm-vs-cli" :title="__('docs/react.pages.directories.modes_title')" :description="__('docs/react.pages.directories.modes_desc')" divider>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="space-y-3">
                <h3 vibe:toc:ignore class="text-sm font-semibold">{{ __('docs/react.pages.directories.npm_title') }}</h3>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/react.pages.directories.npm_desc')) !!}</p>
                <vibe:highlight language="tsx" title="src/pages/Dashboard.tsx" :code="$npmImport" />
            </div>
            <div class="space-y-3">
                <h3 vibe:toc:ignore class="text-sm font-semibold">{{ __('docs/react.pages.directories.cli_title') }}</h3>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/react.pages.directories.cli_desc')) !!}</p>
                <vibe:highlight language="tsx" title="resources/js/pages/Dashboard.tsx" :code="$cliImport" />
            </div>
        </div>
    </x-docs.ui.section>

    <x-docs.ui.section id="css-tokens" :title="__('docs/react.pages.directories.css_title')" :description="__('docs/react.pages.directories.css_desc')" divider>
        <vibe:highlight language="css" title="resources/css/app.css" :lineNumbers="true" :code="$cssTokensSnippet" />
    </x-docs.ui.section>

    <x-docs.ui.section id="hooks-layouts" :title="__('docs/react.pages.directories.hooks_title')" :description="__('docs/react.pages.directories.hooks_desc')" divider>
        <vibe:highlight language="tsx" :title="__('docs/react.pages.directories.hooks_code_title')" :code="$hooksSnippet" />
    </x-docs.ui.section>

    <x-docs.ui.section id="tera-localization" :title="__('docs/react.pages.directories.tera_title')" :description="__('docs/react.pages.directories.tera_desc')" divider>
        <vibe:highlight language="tsx" :title="__('docs/react.pages.directories.tera_code_title')" :lineNumbers="true" :code="$i18nSnippet" />
    </x-docs.ui.section>

    <x-docs.ui.section id="tsconfig-vite" :title="__('docs/react.pages.directories.config_title')" :description="__('docs/react.pages.directories.config_desc')" divider>
        <vibe:highlight language="json" title="tsconfig.json" :lineNumbers="true" :code="$viteTsSnippet" />
    </x-docs.ui.section>
</x-docs.ui.page>
