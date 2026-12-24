<?php

declare(strict_types=1);

namespace App\Support\ReactDocs;

use App\Support\DocsCatalog;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Lang;

/**
 * Structured payload builders for the 10 React documentation foundation & guide pages
 * plus live layout showcase specs (/docs/react/layouts/demo/{style}).
 */
class FoundationsDocs
{
    public const ROUTE_TO_KEY = [
        'docs.react.index' => 'overview',
        'docs.react.installation' => 'installation',
        'docs.react.directories' => 'directories',
        'docs.react.design_system' => 'design_system',
        'docs.react.typography' => 'typography',
        'docs.react.theming' => 'theming',
        'docs.react.layouts' => 'layouts',
        'docs.react.ai' => 'ai',
        'docs.react.shortcut' => 'shortcut',
        'docs.react.sound' => 'sound',
        'docs.react.motion' => 'motion',
    ];

    public static function keyForRoute(?string $routeName): ?string
    {
        return $routeName !== null ? (self::ROUTE_TO_KEY[$routeName] ?? null) : null;
    }

    /**
     * Live interactive layout demo specs rendered directly with React SidebarLayout / TopbarLayout.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function layoutDemos(): array
    {
        $sidebarSource = self::readSource('resources/js/react/layouts/SidebarLayout.tsx');
        $sidebarClassicSource = self::readSource('resources/js/react/layouts/SidebarClassicLayout.tsx');
        $topbarSource = self::readSource('resources/js/react/layouts/TopbarLayout.tsx');

        return [
            [
                'slug' => 'sidebar',
                'title' => 'SidebarLayout',
                'badge' => __('docs/react.pages.layouts.badge_sidebar'),
                'description' => __('docs/react.nav.layouts'),
                'iframeUrl' => route('docs.react.layouts.demo', ['style' => 'sidebar', 'embed' => 1], false),
                'liveDemoUrl' => route('docs.react.layouts.demo', ['style' => 'sidebar'], false),
                'sourceFiles' => ['SidebarLayout.tsx', 'AppShell.tsx'],
                'code' => self::sidebarUsageSnippet(),
                'codeTabs' => [
                    [
                        'label' => __('docs/react.pages.layouts.tab_usage', ['file' => 'AppShell.tsx']),
                        'language' => 'tsx',
                        'filename' => 'src/layouts/AppShell.tsx',
                        'code' => self::sidebarUsageSnippet(),
                    ],
                    [
                        'label' => __('docs/react.pages.layouts.tab_source', ['file' => 'SidebarLayout.tsx']),
                        'language' => 'tsx',
                        'filename' => 'src/layouts/SidebarLayout.tsx',
                        'code' => $sidebarSource,
                    ],
                ],
            ],
            [
                'slug' => 'sidebar-classic',
                'title' => 'SidebarClassicLayout',
                'badge' => __('docs/react.pages.layouts.badge_classic'),
                'description' => __('docs/react.pages.layouts.demo_classic_desc'),
                'iframeUrl' => route('docs.react.layouts.demo', ['style' => 'sidebar-classic', 'embed' => 1], false),
                'liveDemoUrl' => route('docs.react.layouts.demo', ['style' => 'sidebar-classic'], false),
                'sourceFiles' => ['SidebarClassicLayout.tsx', 'ClassicShell.tsx'],
                'code' => self::sidebarClassicUsageSnippet(),
                'codeTabs' => [
                    [
                        'label' => __('docs/react.pages.layouts.tab_usage', ['file' => 'ClassicShell.tsx']),
                        'language' => 'tsx',
                        'filename' => 'src/layouts/ClassicShell.tsx',
                        'code' => self::sidebarClassicUsageSnippet(),
                    ],
                    [
                        'label' => __('docs/react.pages.layouts.tab_source', ['file' => 'SidebarClassicLayout.tsx']),
                        'language' => 'tsx',
                        'filename' => 'src/layouts/SidebarClassicLayout.tsx',
                        'code' => $sidebarClassicSource,
                    ],
                ],
            ],
            [
                'slug' => 'topbar',
                'title' => 'TopbarLayout',
                'badge' => __('docs/react.pages.layouts.badge_topbar'),
                'description' => __('docs/react.pages.layouts.demo_desc'),
                'iframeUrl' => route('docs.react.layouts.demo', ['style' => 'topbar', 'embed' => 1], false),
                'liveDemoUrl' => route('docs.react.layouts.demo', ['style' => 'topbar'], false),
                'sourceFiles' => ['TopbarLayout.tsx', 'MarketingShell.tsx'],
                'code' => self::topbarUsageSnippet(),
                'codeTabs' => [
                    [
                        'label' => __('docs/react.pages.layouts.tab_usage', ['file' => 'MarketingShell.tsx']),
                        'language' => 'tsx',
                        'filename' => 'src/layouts/MarketingShell.tsx',
                        'code' => self::topbarUsageSnippet(),
                    ],
                    [
                        'label' => __('docs/react.pages.layouts.tab_source', ['file' => 'TopbarLayout.tsx']),
                        'language' => 'tsx',
                        'filename' => 'src/layouts/TopbarLayout.tsx',
                        'code' => $topbarSource,
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function build(string $key): array
    {
        return match ($key) {
            'overview' => self::overview(),
            'installation' => self::installation(),
            'directories' => self::directories(),
            'design_system' => self::designSystem(),
            'typography' => self::typography(),
            'theming' => self::theming(),
            'layouts' => self::layouts(),
            'ai' => self::ai(),
            'shortcut' => self::shortcut(),
            'sound' => self::sound(),
            'motion' => self::motion(),
            default => abort(404),
        };
    }

    /**
     * @return array<string, mixed>
     */
    private static function overview(): array
    {
        $grouped = DocsCatalog::grouped('react');
        $getStarted = collect($grouped['get_started'] ?? [])
            ->reject(static fn (array $item): bool => $item['route'] === 'docs.react.index')
            ->values()
            ->map(static fn (array $item): array => [
                'label' => __($item['label_key']),
                'description' => __($item['desc_key'] ?? ''),
                'tag' => $item['tag'] ?? '',
                'url' => route($item['route'], $item['params'] ?? [], false),
                'route' => $item['route'],
            ])
            ->all();

        $catalogGroups = [];
        foreach (['forms', 'actions', 'data_nav'] as $groupKey) {
            $items = array_map(
                static fn (array $item): array => [
                    'label' => __($item['label_key']),
                    'description' => __($item['desc_key'] ?? ''),
                    'tag' => $item['tag'] ?? '',
                    'url' => route($item['route'], $item['params'] ?? [], false),
                    'route' => $item['route'],
                ],
                $grouped[$groupKey] ?? [],
            );

            $catalogGroups[] = [
                'key' => $groupKey,
                'label' => __('docs/react.groups.'.$groupKey),
                'items' => $items,
            ];
        }

        return [
            'kind' => 'foundation',
            'key' => 'overview',
            'title' => __('docs/react.pages.overview.title'),
            'description' => __('docs/react.pages.overview.description'),
            'hero' => [
                'badge' => __('docs/react.pages.badge'),
                'badgeVariant' => 'primary',
                'secondaryBadge' => '@teknovate/vibeui',
                'group' => __('docs/react.pages.group'),
                'title' => __('docs/react.pages.overview.title'),
                'description' => __('docs/react.pages.overview.description'),
                'actions' => [
                    [
                        'label' => __('docs/react.pages.overview.cta_install'),
                        'url' => route('docs.react.installation', [], false),
                        'variant' => 'primary',
                        'spa' => true,
                    ],
                    [
                        'label' => __('docs/react.pages.overview.cta_ai'),
                        'url' => route('docs.react.ai', [], false),
                        'variant' => 'secondary',
                        'spa' => true,
                    ],
                    [
                        'label' => __('docs/react.pages.overview.cta_blade'),
                        'url' => route('docs.index', [], false),
                        'variant' => 'secondary',
                        'spa' => false,
                    ],
                ],
            ],
            'callout' => [
                'variant' => 'info',
                'title' => __('docs/react.pages.overview.callout_title'),
                'body' => __('docs/react.pages.overview.callout_body'),
            ],
            'sections' => [
                [
                    'id' => 'quick-start',
                    'title' => __('docs/react.pages.overview.quick_start_title'),
                    'description' => __('docs/react.pages.overview.quick_start_desc'),
                    'divider' => true,
                    'highlightColumns' => 2,
                    'highlights' => [
                        [
                            'language' => 'bash',
                            'title' => __('docs/react.pages.overview.install_tab_npm'),
                            'code' => 'npm install @teknovate/vibeui clsx tailwind-merge',
                        ],
                        [
                            'language' => 'bash',
                            'title' => __('docs/react.pages.overview.install_tab_cli'),
                            'code' => "npx vibeui init\nnpx vibeui add button input modal table toast",
                        ],
                    ],
                ],
                [
                    'id' => 'pillars',
                    'title' => __('docs/react.pages.overview.pillars_title'),
                    'divider' => true,
                    'cards' => __('docs/react.pages.overview.pillars'),
                ],
                [
                    'id' => 'foundations',
                    'title' => __('docs/react.pages.overview.foundations_title'),
                    'description' => __('docs/react.pages.overview.foundations_desc'),
                    'divider' => true,
                    'guideLinks' => $getStarted,
                ],
                [
                    'id' => 'catalog',
                    'title' => __('docs/react.pages.overview.catalog_title'),
                    'description' => __('docs/react.pages.overview.catalog_desc'),
                    'divider' => true,
                    'catalogSearch' => [
                        'placeholder' => __('docs/react.pages.overview.search_placeholder'),
                        'groups' => $catalogGroups,
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function installation(): array
    {
        $installCmd = 'npm install @teknovate/vibeui clsx tailwind-merge';

        $optionalPeers = <<<'BASH'
# Optional integrations
npm install chart.js          # Required only when rendering <VibeChart>
npm install highlight.js      # Optional client syntax highlighter for <Highlight>
BASH;

        $cliCommands = <<<'BASH'
# 1. Initialize shared CSS tokens & utils in your project
npx vibeui init

# 2. Check available component slugs
npx vibeui list

# 3. Copy only specific components (or copy every component)
npx vibeui add button input modal table toast
npx vibeui add all --dir resources/js/components/vibe --force
BASH;

        $cssCode = <<<'CSS'
@import "tailwindcss";
@import "@teknovate/vibeui/styles.css";

/* Or, if you ran `npx vibeui init`: */
/* @import "./vibe/index.css"; */

/* Optional brand token overrides */
:root {
  --primary: oklch(0.55 0.22 255);
  --primary-foreground: oklch(0.99 0 0);
}
CSS;

        $rootHtml = <<<'HTML'
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="color-scheme" content="light dark" />
  <script>
    (() => {
      let mode = 'system';
      try {
        const raw = localStorage.getItem('vibe-theme');
        if (raw) mode = raw.startsWith('{') ? (JSON.parse(raw).mode || 'system') : raw;
        else mode = localStorage.getItem('color-scheme') || 'system';
      } catch {}
      const dark = mode === 'dark' || (mode !== 'light' && matchMedia('(prefers-color-scheme: dark)').matches);
      document.documentElement.classList.toggle('dark', dark);
      document.documentElement.classList.toggle('light', !dark);
    })();
  </script>
</head>
<body class="bg-background text-foreground antialiased">
  <div id="root"></div>
  <script type="module" src="/src/main.tsx"></script>
</body>
</html>
HTML;

        $inertiaRootHtml = <<<'HTML'
<!-- Laravel + Inertia (resources/views/app.blade.php or app.html): -->
<!-- Keep your existing @vite / @inertia (or {{ vite(...) }} / {{ inertia }}) directives intact! -->
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="color-scheme" content="light dark" />
  <script>
    (() => {
      let mode = 'system';
      try {
        const raw = localStorage.getItem('vibe-theme');
        if (raw) mode = raw.startsWith('{') ? (JSON.parse(raw).mode || 'system') : raw;
        else mode = localStorage.getItem('color-scheme') || 'system';
      } catch {}
      const dark = mode === 'dark' || (mode !== 'light' && matchMedia('(prefers-color-scheme: dark)').matches);
      document.documentElement.classList.toggle('dark', dark);
      document.documentElement.classList.toggle('light', !dark);
    })();
  </script>
  <!-- Laravel PHP: @viteReactRefresh @vite(['resources/js/app.tsx']) @inertiaHead -->
  <!-- Laravel Rust: {{ vite_react_refresh() }} {{ vite("resources/js/app.tsx", "resources/js/pages/" ~ page.component ~ ".tsx") }} {{ inertia_head }} -->
</head>
<body class="bg-background text-foreground antialiased">
  <!-- Laravel PHP: @inertia | Laravel Rust: {{ inertia }} -->
</body>
HTML;

        $appEntryCode = <<<'TSX'
import '../css/app.css';
import { createInertiaApp } from '@inertiajs/react';
import { AlertProvider, ToastProvider } from '@teknovate/vibeui';

// Inertia v3 (with @inertiajs/vite):
createInertiaApp({
  withApp: (app) => (
    <ToastProvider position="bottom-right">
      <AlertProvider>{app}</AlertProvider>
    </ToastProvider>
  ),
});
TSX;

        $standaloneEntryCode = <<<'TSX'
import './index.css';
import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import { AlertProvider, ToastProvider } from '@teknovate/vibeui';
import App from './App';

createRoot(document.getElementById('root')!).render(
  <StrictMode>
    <ToastProvider position="bottom-right">
      <AlertProvider>
        <App />
      </AlertProvider>
    </ToastProvider>
  </StrictMode>,
);
TSX;

        $firstPageCode = <<<'TSX'
import { useState } from 'react';
import { Button, Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle, Input, Select, useVibeToast } from '@teknovate/vibeui';

export default function FirstVibePage() {
  const toast = useVibeToast();
  const [project, setProject] = useState('acme-billing');
  const [mode, setMode] = useState('npm');

  return (
    <Card className="w-full max-w-md mx-auto">
      <CardHeader>
        <CardTitle>First Vibe UI Screen</CardTitle>
        <CardDescription>React 19 + Tailwind CSS v4 ready out of the box.</CardDescription>
      </CardHeader>
      <CardContent className="space-y-4">
        <Input label="App Slug" value={project} onChange={(e) => setProject(e.currentTarget.value)} prefix="vibe/" />
        <Select
          label="Install Strategy"
          value={mode}
          onValueChange={(v) => setMode(String(v))}
          options={[
            { value: 'npm', label: 'NPM Package (import from @teknovate/vibeui)' },
            { value: 'cli', label: 'CLI Copy-Paste (npx vibeui add)' },
          ]}
        />
      </CardContent>
      <CardFooter className="justify-end gap-2">
        <Button variant="secondary" onClick={() => setProject('acme-billing')}>Reset</Button>
        <Button variant="primary" onClick={() => toast.success(`Initialized ${project} via ${mode.toUpperCase()} mode`)}>
          Verify Setup
        </Button>
      </CardFooter>
    </Card>
  );
}
TSX;

        $verifyCmd = <<<'BASH'
# Typecheck + production / SSR bundle check
npx tsc --noEmit
npm run build
BASH;

        return [
            'kind' => 'foundation',
            'key' => 'installation',
            'title' => __('docs/react.pages.installation.title'),
            'description' => __('docs/react.pages.installation.description'),
            'hero' => [
                'badge' => __('docs/react.pages.badge'),
                'badgeVariant' => 'primary',
                'secondaryBadge' => 'npm / npx',
                'group' => __('docs/react.groups.get_started'),
                'title' => __('docs/react.pages.installation.title'),
                'description' => __('docs/react.pages.installation.description'),
            ],
            'callout' => [
                'variant' => 'info',
                'title' => __('docs/react.pages.installation.callout_title'),
                'body' => __('docs/react.pages.installation.callout_body'),
            ],
            'sections' => [
                [
                    'id' => 'step-1',
                    'title' => __('docs/react.pages.installation.step1_title'),
                    'description' => __('docs/react.pages.installation.step1_desc'),
                    'divider' => true,
                    'highlights' => [
                        [
                            'language' => 'bash',
                            'title' => 'Terminal',
                            'code' => $installCmd,
                        ],
                        [
                            'language' => 'bash',
                            'title' => __('docs/react.pages.installation.step1_optional_title'),
                            'code' => $optionalPeers,
                        ],
                    ],
                ],
                [
                    'id' => 'step-2',
                    'title' => __('docs/react.pages.installation.step2_title'),
                    'description' => __('docs/react.pages.installation.step2_desc'),
                    'divider' => true,
                    'highlights' => [
                        [
                            'language' => 'bash',
                            'title' => __('docs/react.pages.installation.step2_cli_title'),
                            'code' => $cliCommands,
                        ],
                    ],
                ],
                [
                    'id' => 'step-3',
                    'title' => __('docs/react.pages.installation.step3_title'),
                    'description' => __('docs/react.pages.installation.step3_desc'),
                    'divider' => true,
                    'highlights' => [
                        [
                            'language' => 'css',
                            'title' => 'resources/css/app.css (or src/index.css)',
                            'lineNumbers' => true,
                            'code' => $cssCode,
                        ],
                        [
                            'language' => 'html',
                            'title' => 'index.html (Standalone Vite)',
                            'lineNumbers' => true,
                            'code' => $rootHtml,
                        ],
                        [
                            'language' => 'html',
                            'title' => 'resources/views/app.blade.php / app.html (Laravel + Inertia)',
                            'lineNumbers' => true,
                            'code' => $inertiaRootHtml,
                        ],
                    ],
                ],
                [
                    'id' => 'step-4',
                    'title' => __('docs/react.pages.installation.step4_title'),
                    'description' => __('docs/react.pages.installation.step4_desc'),
                    'divider' => true,
                    'highlightColumns' => 2,
                    'highlights' => [
                        [
                            'language' => 'tsx',
                            'title' => 'resources/js/app.tsx (Inertia v3)',
                            'lineNumbers' => true,
                            'code' => $appEntryCode,
                        ],
                        [
                            'language' => 'tsx',
                            'title' => 'src/main.tsx (Standalone Vite)',
                            'lineNumbers' => true,
                            'code' => $standaloneEntryCode,
                        ],
                    ],
                ],
                [
                    'id' => 'step-5',
                    'title' => __('docs/react.pages.installation.step5_title'),
                    'description' => __('docs/react.pages.installation.step5_desc'),
                    'divider' => true,
                    'demo' => 'installation-preview',
                    'previewTitle' => __('docs/react.pages.installation.preview_title'),
                    'code' => $firstPageCode,
                    'highlights' => [
                        [
                            'language' => 'bash',
                            'title' => __('docs/react.pages.installation.step5_verify_title'),
                            'code' => $verifyCmd,
                        ],
                    ],
                ],
                [
                    'id' => 'cli-reference',
                    'title' => __('docs/react.pages.installation.cli_title'),
                    'description' => __('docs/react.pages.installation.cli_desc'),
                    'divider' => true,
                    'tables' => [
                        [
                            'headers' => __('docs/react.pages.installation.cli_headers'),
                            'items' => __('docs/react.pages.installation.cli_rows'),
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function directories(): array
    {
        $treeCode = <<<'PLAINTEXT'
project-root/
├── server/                     # Optional backend API (Express, Hono, Go, Laravel, etc.)
├── src/
│   ├── styles/
│   │   ├── app.css             # Tailwind v4 + @import "@teknovate/vibeui/styles.css"
│   │   └── vibe/               # Optional copied stylesheets (via npx vibeui init)
│   ├── components/
│   │   └── vibe/               # Editable TSX components (when copied via npx vibeui add)
│   ├── layouts/                # Custom AppShell wrappers using SidebarLayout / TopbarLayout
│   ├── pages/                  # App routes or views
│   └── main.tsx                # ToastProvider + AlertProvider wrapping root <App />
├── index.html                  # Root HTML template + anti-FOUC dark-mode script
├── .agents/
│   └── skills/vibeui-react/    # Optional AI agent rules & API reference
├── package.json
└── vite.config.ts
PLAINTEXT;

        $npmImport = "import { Button, Input, Modal, Table, TablePagination } from '@teknovate/vibeui';";

        $cliImport = <<<'TSX'
import { Button } from '@/components/vibe/components/Button';
import { Modal } from '@/components/vibe/components/Modal';
TSX;

        $cssTokensSnippet = <<<'CSS'
@import "tailwindcss";
@import "@teknovate/vibeui/styles.css";

/* Override default semantic tokens (hex or OKLCH) without forking component TSX */
:root {
  --radius: 0.625rem;
  --primary: #2563eb; /* or oklch(0.55 0.22 255) */
  --primary-foreground: #ffffff;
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
} from '@teknovate/vibeui';
TSX;

        $i18nSnippet = <<<'TSX'
import { usePage } from '@inertiajs/react';
import { useInertiaFlashToast } from '@teknovate/vibeui';

export function AppFlashBridge() {
  const { props } = usePage<{ flash?: { success?: string; error?: string }; locale?: string }>();
  useInertiaFlashToast(props.flash);
  return <span className="sr-only" lang={props.locale ?? 'en'} />;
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

        return [
            'kind' => 'foundation',
            'key' => 'directories',
            'title' => __('docs/react.pages.directories.title'),
            'description' => __('docs/react.pages.directories.description'),
            'hero' => [
                'badge' => __('docs/react.pages.badge'),
                'badgeVariant' => 'primary',
                'secondaryBadge' => __('docs/react.pages.directories.secondary_badge'),
                'group' => __('docs/react.groups.get_started'),
                'title' => __('docs/react.pages.directories.title'),
                'description' => __('docs/react.pages.directories.description'),
            ],
            'sections' => [
                [
                    'id' => 'workspace-tree',
                    'title' => __('docs/react.pages.directories.tree_title'),
                    'description' => __('docs/react.pages.directories.tree_desc'),
                    'divider' => false,
                    'highlights' => [
                        [
                            'language' => 'plaintext',
                            'title' => __('docs/react.pages.directories.tree_code_title'),
                            'code' => $treeCode,
                        ],
                    ],
                ],
                [
                    'id' => 'npm-vs-cli',
                    'title' => __('docs/react.pages.directories.modes_title'),
                    'description' => __('docs/react.pages.directories.modes_desc'),
                    'divider' => true,
                    'highlightColumns' => 2,
                    'highlights' => [
                        [
                            'heading' => __('docs/react.pages.directories.npm_title'),
                            'caption' => __('docs/react.pages.directories.npm_desc'),
                            'language' => 'tsx',
                            'title' => 'resources/js/pages/Dashboard.tsx',
                            'code' => $npmImport,
                        ],
                        [
                            'heading' => __('docs/react.pages.directories.cli_title'),
                            'caption' => __('docs/react.pages.directories.cli_desc'),
                            'language' => 'tsx',
                            'title' => 'resources/js/pages/Dashboard.tsx',
                            'code' => $cliImport,
                        ],
                    ],
                ],
                [
                    'id' => 'css-tokens',
                    'title' => __('docs/react.pages.directories.css_title'),
                    'description' => __('docs/react.pages.directories.css_desc'),
                    'divider' => true,
                    'highlights' => [
                        [
                            'language' => 'css',
                            'title' => 'resources/css/app.css',
                            'lineNumbers' => true,
                            'code' => $cssTokensSnippet,
                        ],
                    ],
                    'tables' => [
                        [
                            'id' => 'css-files',
                            'headers' => __('docs/react.pages.directories.css_headers'),
                            'items' => __('docs/react.pages.directories.css_rows'),
                        ],
                    ],
                ],
                [
                    'id' => 'hooks-layouts',
                    'title' => __('docs/react.pages.directories.hooks_title'),
                    'description' => __('docs/react.pages.directories.hooks_desc'),
                    'divider' => true,
                    'highlights' => [
                        [
                            'language' => 'tsx',
                            'title' => __('docs/react.pages.directories.hooks_code_title'),
                            'code' => $hooksSnippet,
                        ],
                    ],
                ],
                [
                    'id' => 'i18n-flash',
                    'title' => __('docs/react.pages.directories.i18n_title'),
                    'description' => __('docs/react.pages.directories.i18n_desc'),
                    'divider' => true,
                    'highlights' => [
                        [
                            'language' => 'tsx',
                            'title' => __('docs/react.pages.directories.i18n_code_title'),
                            'lineNumbers' => true,
                            'code' => $i18nSnippet,
                        ],
                    ],
                ],
                [
                    'id' => 'tsconfig-vite',
                    'title' => __('docs/react.pages.directories.config_title'),
                    'description' => __('docs/react.pages.directories.config_desc'),
                    'divider' => true,
                    'highlights' => [
                        [
                            'language' => 'json',
                            'title' => 'tsconfig.json',
                            'lineNumbers' => true,
                            'code' => $viteTsSnippet,
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function designSystem(): array
    {
        $tokensDemoCode = <<<'TSX'
import { Badge, Button, useVibeTheme } from '@teknovate/vibeui';

export function TokenPalette() {
  const { isDark, toggle } = useVibeTheme();
  return (
    <div className="space-y-4">
      <Button variant="secondary" onClick={toggle}>
        Preview {isDark ? 'Light' : 'Dark'} Tokens
      </Button>
      <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
        <div className="p-3 rounded-xl bg-primary text-primary-foreground">--primary</div>
        <div className="p-3 rounded-xl bg-secondary text-secondary-foreground">--secondary</div>
        <div className="p-3 rounded-xl bg-success text-success-foreground">--success</div>
        <div className="p-3 rounded-xl bg-warning text-warning-foreground">--warning</div>
        <div className="p-3 rounded-xl bg-destructive text-destructive-foreground">--destructive</div>
        <div className="p-3 rounded-xl bg-info text-info-foreground">--info</div>
        <div className="p-3 rounded-xl bg-muted text-muted-foreground">--muted</div>
      </div>
    </div>
  );
}
TSX;

        $surfacesCode = <<<'TSX'
import { AlertBanner, Badge, Button, Card, CardContent, CardFooter, CardHeader, CardTitle, Input } from '@teknovate/vibeui';

export function SurfaceAnatomy() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <Card>
        <CardHeader>
          <div className="flex items-center justify-between">
            <CardTitle>Semantic Card Surface</CardTitle>
            <Badge variant="success" dot>Active</Badge>
          </div>
        </CardHeader>
        <CardContent>
          <Input label="API Endpoint" defaultValue="https://api.vibe.test/v1" />
        </CardContent>
        <CardFooter className="justify-end gap-2">
          <Button variant="secondary">Cancel</Button>
          <Button variant="primary">Save Token</Button>
        </CardFooter>
      </Card>
      <AlertBanner variant="info" title="Border & Ring Cascade">
        Controls share --input borders and --ring focus halos automatically.
      </AlertBanner>
    </div>
  );
}
TSX;

        $solidFormulaCode = <<<'TSX'
// High-priority interactive surfaces (Button, Switch track, Range bar)
primary:     'bg-primary text-primary-foreground shadow-xs hover:bg-primary/90',
success:     'bg-success text-success-foreground shadow-xs hover:bg-success/90',
warning:     'bg-warning text-warning-foreground shadow-xs hover:bg-warning/90',
destructive: 'bg-destructive text-destructive-foreground shadow-xs hover:bg-destructive/90',
info:        'bg-info text-info-foreground shadow-xs hover:bg-info/90',
TSX;

        $softFormulaCode = <<<'TSX'
// Subtle tinted status surfaces (Badge, AlertBanner, CardAlert)
success:     'bg-success/15 text-success border border-success/20',
warning:     'bg-warning/15 text-warning border border-warning/20',
destructive: 'bg-destructive/15 text-destructive border border-destructive/20',
info:        'bg-info/15 text-info border border-info/20',
TSX;

        $alphaCode = <<<'TSX'
export function AlphaModifiers() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
      <div className="rounded-xl border border-primary/25 bg-primary/10 p-4 text-primary">bg-primary/10</div>
      <div className="rounded-xl border border-success/30 bg-success/10 p-4 text-success">bg-success/10</div>
      <div className="rounded-xl border border-destructive/30 bg-destructive/10 p-4 text-destructive">bg-destructive/10</div>
    </div>
  );
}
TSX;

        $tokensOverride = <<<'CSS'
@import "tailwindcss";
@import "@teknovate/vibeui/styles.css";

/* Override default neutral hex tokens with custom hex or OKLCH brand hues */
:root {
  --radius: 0.625rem;
  --primary: #2563eb;
  --primary-foreground: #ffffff;
  --ring: color-mix(in srgb, var(--primary) 35%, transparent);
}

.dark {
  --primary: oklch(0.72 0.17 255);
  --primary-foreground: oklch(0.16 0.02 255);
}
CSS;

        return [
            'kind' => 'foundation',
            'key' => 'design_system',
            'title' => __('docs/react.pages.design_system.title'),
            'description' => __('docs/react.pages.design_system.description'),
            'hero' => [
                'badge' => __('docs/react.pages.badge'),
                'badgeVariant' => 'primary',
                'secondaryBadge' => __('docs/react.pages.design_system.secondary_badge'),
                'group' => __('docs/react.groups.get_started'),
                'title' => __('docs/react.pages.design_system.title'),
                'description' => __('docs/react.pages.design_system.description'),
            ],
            'callout' => [
                'variant' => 'info',
                'title' => __('docs/react.nav.typography'),
                'body' => __('docs/react.pages.design_system.typography_callout'),
            ],
            'sections' => [
                [
                    'id' => 'semantic-tokens',
                    'title' => __('docs/react.pages.design_system.tokens_title'),
                    'description' => __('docs/react.pages.design_system.tokens_desc'),
                    'divider' => true,
                    'demo' => 'design-system-tokens',
                    'code' => $tokensDemoCode,
                    'tables' => [
                        [
                            'id' => 'css-variables',
                            'headers' => __('docs/react.pages.design_system.tokens_headers'),
                            'items' => __('docs/react.pages.design_system.tokens_rows'),
                        ],
                    ],
                ],
                [
                    'id' => 'variant-formulas',
                    'title' => __('docs/react.pages.design_system.formulas_title'),
                    'description' => __('docs/react.pages.design_system.formulas_desc'),
                    'divider' => true,
                    'highlightColumns' => 2,
                    'highlights' => [
                        [
                            'heading' => __('docs/react.pages.design_system.solid_title'),
                            'caption' => __('docs/react.pages.design_system.solid_desc'),
                            'language' => 'tsx',
                            'title' => __('docs/react.pages.design_system.solid_code_title'),
                            'code' => $solidFormulaCode,
                        ],
                        [
                            'heading' => __('docs/react.pages.design_system.soft_title'),
                            'caption' => __('docs/react.pages.design_system.soft_desc'),
                            'language' => 'tsx',
                            'title' => __('docs/react.pages.design_system.soft_code_title'),
                            'code' => $softFormulaCode,
                        ],
                    ],
                    'tables' => [
                        [
                            'id' => 'opacity-rules',
                            'title' => __('docs/react.pages.design_system.opacity_title'),
                            'headers' => __('docs/react.pages.design_system.opacity_headers'),
                            'items' => __('docs/react.pages.design_system.opacity_rows'),
                        ],
                    ],
                ],
                [
                    'id' => 'component-formulas',
                    'title' => __('docs/react.pages.design_system.components_title'),
                    'description' => __('docs/react.pages.design_system.components_desc'),
                    'divider' => true,
                    'tables' => [
                        [
                            'id' => 'component-patterns',
                            'headers' => __('docs/react.pages.design_system.components_headers'),
                            'items' => __('docs/react.pages.design_system.components_rows'),
                        ],
                    ],
                ],
                [
                    'id' => 'color-mix-tokens',
                    'title' => __('docs/react.pages.design_system.color_mix_title'),
                    'description' => __('docs/react.pages.design_system.color_mix_desc'),
                    'divider' => true,
                    'tables' => [
                        [
                            'id' => 'color-mix-table',
                            'headers' => __('docs/react.pages.design_system.color_mix_headers'),
                            'items' => __('docs/react.pages.design_system.color_mix_rows'),
                        ],
                    ],
                    'callout' => [
                        'variant' => 'info',
                        'title' => __('docs/react.pages.design_system.color_mix_callout_title'),
                        'body' => __('docs/react.pages.design_system.color_mix_callout_body'),
                    ],
                ],
                [
                    'id' => 'surface-anatomy',
                    'title' => __('docs/react.pages.design_system.surfaces_title'),
                    'description' => __('docs/react.pages.design_system.surfaces_desc'),
                    'divider' => true,
                    'demo' => 'design-system-surfaces',
                    'code' => $surfacesCode,
                ],
                [
                    'id' => 'alpha-mixing',
                    'title' => __('docs/react.pages.design_system.alpha_title'),
                    'description' => __('docs/react.pages.design_system.alpha_desc'),
                    'divider' => true,
                    'demo' => 'design-system-alpha',
                    'code' => $alphaCode,
                ],
                [
                    'id' => 'token-overrides',
                    'title' => __('docs/react.pages.design_system.override_title'),
                    'description' => __('docs/react.pages.design_system.override_desc'),
                    'divider' => true,
                    'highlights' => [
                        [
                            'language' => 'css',
                            'title' => 'resources/css/app.css',
                            'lineNumbers' => true,
                            'code' => $tokensOverride,
                        ],
                    ],
                ],
                [
                    'id' => 'guidelines',
                    'title' => __('docs/react.pages.design_system.guidelines_title'),
                    'description' => __('docs/react.pages.design_system.guidelines_desc'),
                    'divider' => true,
                    'calloutGrid' => [
                        [
                            'variant' => 'success',
                            'title' => __('docs/react.pages.design_system.dos_title'),
                            'body' => __('docs/react.pages.design_system.dos_body'),
                        ],
                        [
                            'variant' => 'destructive',
                            'title' => __('docs/react.pages.design_system.donts_title'),
                            'body' => __('docs/react.pages.design_system.donts_body'),
                        ],
                    ],
                    'tables' => [
                        [
                            'id' => 'variant-selection',
                            'title' => __('docs/react.pages.design_system.guide_table_title'),
                            'headers' => __('docs/react.pages.design_system.guide_headers'),
                            'items' => __('docs/react.pages.design_system.guide_rows'),
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function typography(): array
    {
        $fontCode = <<<'TSX'
import { useState } from 'react';
import { Badge, Button, Separator } from '@teknovate/vibeui';

export function TypographyExample() {
  const [tabular, setTabular] = useState(true);
  return (
    <div className="space-y-4">
      <div className="flex items-center justify-between">
        <div className="flex items-center gap-2">
          <Badge variant="outline" className="font-mono">Figtree</Badge>
          <Badge variant="secondary" className="font-mono">tabular-nums</Badge>
        </div>
        <Button variant="secondary" onClick={() => setTabular((v) => !v)}>
          {tabular ? 'Tabular Metrics: On' : 'Tabular Metrics: Off'}
        </Button>
      </div>
      <div className="rounded-xl border border-border bg-card p-5 space-y-3">
        <h1 className="text-3xl font-bold tracking-tight">Build Faster with Vibe UI React</h1>
        <Separator />
        <p className={tabular ? 'font-mono tabular-nums text-xl font-bold' : 'text-xl font-bold'}>
          Rp 48.250.000
        </p>
      </div>
    </div>
  );
}
TSX;

        $scaleCode = <<<'TSX'
export function TypeScaleSpecimen() {
  return (
    <div className="space-y-4 rounded-xl border border-border bg-card p-5">
      <span className="text-4xl font-extrabold tracking-tight block">Display — 36px</span>
      <h1 className="text-3xl font-bold tracking-tight">Heading H1 — 30px</h1>
      <h2 className="text-2xl font-semibold tracking-tight">Heading H2 — 24px</h2>
      <h3 className="text-lg font-semibold">Section H3 — 18px</h3>
      <p className="vibe-lead">Lead Copy (.vibe-lead)</p>
      <p className="text-sm text-foreground">Body Paragraph — 14px</p>
      <p className="text-xs text-muted-foreground">Caption / Metadata — 12px</p>
    </div>
  );
}
TSX;

        $colorsCode = <<<'TSX'
export function TextColors() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
      <p className="text-foreground font-medium">text-foreground</p>
      <p className="text-card-foreground font-medium">text-card-foreground</p>
      <p className="text-muted-foreground">text-muted-foreground</p>
      <p className="text-primary font-medium">text-primary</p>
      <p className="text-success font-medium">text-success</p>
      <p className="text-warning font-medium">text-warning</p>
      <p className="text-info font-medium">text-info</p>
      <p className="text-destructive font-medium">text-destructive</p>
    </div>
  );
}
TSX;

        $proseCode = <<<'TSX'
export function EditorialProse() {
  return (
    <article className="vibe-prose w-full rounded-xl border border-border bg-card p-6">
      <h2>Designing Readable Editorial Content</h2>
      <p className="vibe-lead">
        Apply <code className="vibe-code-inline">.vibe-prose</code> for clean optical vertical rhythm, heading spacing,
        inline code chips, and keyboard caps automatically.
      </p>
      <p>
        Press <kbd className="vibe-kbd">Ctrl</kbd> + <kbd className="vibe-kbd">K</kbd> anytime or import{' '}
        <code className="vibe-code-inline">@teknovate/vibeui/styles.css</code> to keep headings unified.
      </p>
      <ul>
        <li>Readable ~65ch line measure preventing horizontal eye strain.</li>
        <li>Semantic borders and surfaces adapting seamlessly in dark mode.</li>
      </ul>
      <blockquote>
        Pair clean geometric headings with tabular numerals so numbers align down every table column.
      </blockquote>
    </article>
  );
}
TSX;

        $fontThemeCss = <<<'CSS'
@theme inline {
  --font-sans: "Figtree", ui-sans-serif, system-ui, sans-serif;
  --font-mono: "JetBrains Mono", ui-monospace, SFMono-Regular, monospace;
}
CSS;

        return [
            'kind' => 'foundation',
            'key' => 'typography',
            'title' => __('docs/react.pages.typography.title'),
            'description' => __('docs/react.pages.typography.description'),
            'hero' => [
                'badge' => __('docs/react.pages.badge'),
                'badgeVariant' => 'primary',
                'secondaryBadge' => 'Figtree · Mono',
                'group' => __('docs/react.groups.get_started'),
                'title' => __('docs/react.pages.typography.title'),
                'description' => __('docs/react.pages.typography.description'),
            ],
            'sections' => [
                [
                    'id' => 'families',
                    'title' => __('docs/react.pages.typography.families_title'),
                    'description' => __('docs/react.pages.typography.families_desc'),
                    'divider' => false,
                    'demo' => 'typography-demo',
                    'code' => $fontCode,
                    'highlights' => [
                        [
                            'language' => 'css',
                            'title' => 'resources/css/app.css (@theme)',
                            'code' => $fontThemeCss,
                        ],
                    ],
                ],
                [
                    'id' => 'scale',
                    'title' => __('docs/react.pages.typography.scale_title'),
                    'description' => __('docs/react.pages.typography.scale_desc'),
                    'divider' => true,
                    'demo' => 'typography-scale',
                    'code' => $scaleCode,
                ],
                [
                    'id' => 'colors',
                    'title' => __('docs/react.pages.typography.colors_title'),
                    'description' => __('docs/react.pages.typography.colors_desc'),
                    'divider' => true,
                    'demo' => 'typography-colors',
                    'code' => $colorsCode,
                ],
                [
                    'id' => 'prose',
                    'title' => __('docs/react.pages.typography.prose_title'),
                    'description' => __('docs/react.pages.typography.prose_desc'),
                    'divider' => true,
                    'demo' => 'typography-prose',
                    'code' => $proseCode,
                ],
                [
                    'id' => 'accessibility',
                    'title' => __('docs/react.pages.typography.a11y_title'),
                    'description' => __('docs/react.pages.typography.a11y_desc'),
                    'divider' => true,
                    'callout' => [
                        'variant' => 'info',
                        'title' => __('docs/react.pages.typography.a11y_callout_title'),
                        'body' => __('docs/react.pages.typography.a11y_callout_body'),
                    ],
                ],
                [
                    'id' => 'classes',
                    'title' => __('docs/react.pages.typography.classes_title'),
                    'description' => __('docs/react.pages.typography.classes_desc'),
                    'divider' => true,
                    'tables' => [
                        [
                            'headers' => __('docs/react.pages.typography.classes_headers'),
                            'items' => __('docs/react.pages.typography.classes_rows'),
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function theming(): array
    {
        $themeDemoCode = <<<'TSX'
import { Badge, Button, ButtonGroup, useVibeTheme } from '@teknovate/vibeui';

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
import { applyVibeColorMode, isVibeDarkActive, useVibeTheme } from '@teknovate/vibeui';

// Apply imperatively outside React render trees
applyVibeColorMode('dark');

// Reactively track live state inside components
const { mode, isDark, setMode, toggle } = useVibeTheme('system');
TSX;

        $foucCode = <<<'HTML'
<meta name="color-scheme" content="light dark" />
<script>
  (() => {
    let mode = 'system';
    try {
      const raw = localStorage.getItem('vibe-theme');
      if (raw) mode = raw.startsWith('{') ? (JSON.parse(raw).mode || 'system') : raw;
      else mode = localStorage.getItem('color-scheme') || 'system';
    } catch {}
    const dark = mode === 'dark' || (mode !== 'light' && matchMedia('(prefers-color-scheme: dark)').matches);
    document.documentElement.classList.toggle('dark', dark);
    document.documentElement.classList.toggle('light', !dark);
  })();
</script>
HTML;

        $chartThemeCode = <<<'TSX'
import { useEffect } from 'react';
import { applyVibeChartTheme } from '@teknovate/vibeui';

useEffect(() => {
  const onTheme = () => {
    applyVibeChartTheme();
    chartInstance?.update();
  };
  window.addEventListener('vibe-theme-changed', onTheme);
  return () => window.removeEventListener('vibe-theme-changed', onTheme);
}, []);
TSX;

        return [
            'kind' => 'foundation',
            'key' => 'theming',
            'title' => __('docs/react.pages.theming.title'),
            'description' => __('docs/react.pages.theming.description'),
            'hero' => [
                'badge' => __('docs/react.pages.badge'),
                'badgeVariant' => 'primary',
                'secondaryBadge' => 'useVibeTheme',
                'group' => __('docs/react.groups.get_started'),
                'title' => __('docs/react.pages.theming.title'),
                'description' => __('docs/react.pages.theming.description'),
            ],
            'sections' => [
                [
                    'id' => 'switcher',
                    'title' => __('docs/react.pages.theming.demo_title'),
                    'description' => __('docs/react.pages.theming.demo_desc'),
                    'divider' => false,
                    'demo' => 'theming-demo',
                    'code' => $themeDemoCode,
                ],
                [
                    'id' => 'dom-sync',
                    'title' => __('docs/react.pages.theming.sync_title'),
                    'description' => __('docs/react.pages.theming.sync_desc'),
                    'divider' => true,
                    'demo' => 'theming-sync',
                    'code' => $syncCode,
                ],
                [
                    'id' => 'anti-fouc',
                    'title' => __('docs/react.pages.theming.fouc_title'),
                    'description' => __('docs/react.pages.theming.fouc_desc'),
                    'divider' => true,
                    'highlights' => [
                        [
                            'language' => 'html',
                            'title' => 'index.html (<head>)',
                            'lineNumbers' => true,
                            'code' => $foucCode,
                        ],
                    ],
                ],
                [
                    'id' => 'listeners',
                    'title' => __('docs/react.pages.theming.listeners_title'),
                    'description' => __('docs/react.pages.theming.listeners_desc'),
                    'divider' => true,
                    'highlights' => [
                        [
                            'language' => 'tsx',
                            'title' => __('docs/react.pages.theming.listeners_code_title'),
                            'lineNumbers' => true,
                            'code' => $chartThemeCode,
                        ],
                    ],
                ],
                [
                    'id' => 'api-reference',
                    'title' => __('docs/react.pages.common.api_title'),
                    'description' => __('docs/react.pages.theming.api_desc'),
                    'divider' => true,
                    'tables' => [
                        [
                            'id' => 'theming-api',
                            'title' => __('docs/react.pages.theming.props_title'),
                            'headers' => __('docs/react.pages.theming.api_headers'),
                            'items' => __('docs/react.pages.theming.api_rows'),
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function layouts(): array
    {
        $inertiaLinkCode = <<<'TSX'
import { Link, usePage } from '@inertiajs/react';
import { SidebarLayout } from '@teknovate/vibeui';

export function InertiaShell({ children }: { children: React.ReactNode }) {
  const { url } = usePage();
  const groups = [
    {
      label: 'Core',
      items: [
        { label: 'Overview', href: '/app', active: url === '/app' },
        { label: 'Invoices', href: '/app/invoices', active: url.startsWith('/app/invoices') },
      ],
    },
  ];

  return (
    <SidebarLayout
      brand={<span className="font-bold">Acme Studio</span>}
      groups={groups}
      renderLink={(item, className) => (
        <Link href={item.href} aria-current={item.active ? 'page' : undefined} className={className}>
          {item.label}
        </Link>
      )}
    >
      {children}
    </SidebarLayout>
  );
}
TSX;

        $customShellCode = <<<'TSX'
import { Badge, Header, Nav, NavGroup, NavItem, NavLabel } from '@teknovate/vibeui';

export function StudioShell() {
  return (
    <div className="rounded-xl border border-border overflow-hidden">
      <Header
        variant="bordered"
        brand={<span className="font-bold">Studio Cockpit</span>}
        actions={<Badge variant="secondary" className="rounded-full">Prod v2</Badge>}
      />
      <Nav variant="sidebar" density="compact">
        <NavLabel>Workspace</NavLabel>
        <NavItem active>Overview</NavItem>
        <NavGroup title="Telemetry" defaultOpen>
          <NavItem>Live Traces</NavItem>
          <NavItem>Job Queues</NavItem>
        </NavGroup>
      </Nav>
    </div>
  );
}
TSX;

        return [
            'kind' => 'foundation',
            'key' => 'layouts',
            'title' => __('docs/react.pages.layouts.title'),
            'description' => __('docs/react.pages.layouts.description'),
            'hero' => [
                'badge' => __('docs/react.pages.badge'),
                'badgeVariant' => 'primary',
                'secondaryBadge' => 'Sidebar / Classic / Topbar',
                'group' => __('docs/react.groups.get_started'),
                'title' => __('docs/react.pages.layouts.title'),
                'description' => __('docs/react.pages.layouts.description'),
            ],
            'sections' => [
                [
                    'id' => 'shells',
                    'title' => __('docs/react.pages.layouts.demo_title'),
                    'description' => __('docs/react.pages.layouts.demo_desc'),
                    'divider' => false,
                    'liveLayoutDemos' => self::layoutDemos(),
                ],
                [
                    'id' => 'inertia-router',
                    'title' => __('docs/react.pages.layouts.inertia_title'),
                    'description' => __('docs/react.pages.layouts.inertia_desc'),
                    'divider' => true,
                    'highlights' => [
                        [
                            'language' => 'tsx',
                            'title' => __('docs/react.pages.layouts.inertia_code_title'),
                            'lineNumbers' => true,
                            'code' => $inertiaLinkCode,
                        ],
                    ],
                ],
                [
                    'id' => 'custom-composition',
                    'title' => __('docs/react.pages.layouts.custom_title'),
                    'description' => __('docs/react.pages.layouts.custom_desc'),
                    'divider' => true,
                    'demo' => 'layout-custom',
                    'previewTitle' => __('docs/react.pages.layouts.custom_preview_title'),
                    'code' => $customShellCode,
                ],
                [
                    'id' => 'guidelines',
                    'title' => __('docs/react.pages.layouts.guidelines_title'),
                    'divider' => true,
                    'calloutGrid' => [
                        [
                            'variant' => 'success',
                            'title' => __('docs/react.pages.layouts.dos_title'),
                            'body' => __('docs/react.pages.layouts.dos_body'),
                        ],
                        [
                            'variant' => 'destructive',
                            'title' => __('docs/react.pages.layouts.donts_title'),
                            'body' => __('docs/react.pages.layouts.donts_body'),
                        ],
                    ],
                ],
                [
                    'id' => 'api-reference',
                    'title' => __('docs/react.pages.layouts.api_title'),
                    'description' => __('docs/react.pages.layouts.api_desc'),
                    'divider' => true,
                    'tables' => [
                        [
                            'id' => 'layouts-props',
                            'title' => __('docs/react.pages.layouts.props_title'),
                            'items' => __('docs/react.pages.layouts.sidebar_rows'),
                        ],
                        [
                            'id' => 'classic-props',
                            'title' => __('docs/react.pages.layouts.classic_props_title'),
                            'items' => __('docs/react.pages.layouts.classic_rows'),
                        ],
                        [
                            'id' => 'topbar-props',
                            'title' => __('docs/react.pages.layouts.topbar_props_title'),
                            'items' => __('docs/react.pages.layouts.topbar_rows'),
                        ],
                        [
                            'id' => 'nav-types',
                            'title' => __('docs/react.pages.layouts.nav_types_title'),
                            'items' => __('docs/react.pages.layouts.nav_types_rows'),
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function ai(): array
    {
        $agentsRulesSnippet = <<<'MARKDOWN'
# Frontend UI Stack (React 19 + TypeScript + Vibe UI)

1. Import components from `@teknovate/vibeui` (`import { Button, Input, Modal, Table, VibeForm } from '@teknovate/vibeui'`).
2. NEVER output PHP, Blade (`<vibe:*>`), Composer, Artisan, or Livewire (`wire:model`) code in React / TypeScript views.
3. NEVER use a `pill` prop on `<Button>` or `<Input>` — use `className="rounded-full"`.
4. Always use `variant="secondary"` for supporting/non-critical action `<Button>`s; reserve `outline` strictly for showcase galleries.
5. Pass `normalizeInertiaError(errors, 'field')` for structured server validation errors inside `<VibeForm>`.
6. Keep browser APIs inside `useEffect` (`typeof window !== 'undefined'`) so SSR (`build`) succeeds with zero hydration mismatches.
MARKDOWN;

        $cliInspect = <<<'BASH'
# Inspect all CLI-installable React component slugs
npx vibeui list

# Copy local source files into resources/js/components/vibe for direct AI inspection & customization
npx vibeui add modal table input vibe-form
BASH;

        return [
            'kind' => 'foundation',
            'key' => 'ai',
            'title' => __('docs/react.pages.ai.title'),
            'description' => __('docs/react.pages.ai.description'),
            'hero' => [
                'badge' => __('docs/react.pages.badge'),
                'badgeVariant' => 'primary',
                'secondaryBadge' => __('docs/react.pages.ai.secondary_badge'),
                'group' => __('docs/react.groups.get_started'),
                'title' => __('docs/react.pages.ai.title'),
                'description' => __('docs/react.pages.ai.description'),
            ],
            'callout' => [
                'variant' => 'info',
                'title' => __('docs/react.pages.ai.callout_title'),
                'body' => __('docs/react.pages.ai.callout_body'),
            ],
            'sections' => [
                [
                    'id' => 'skills',
                    'title' => __('docs/react.pages.ai.skills_title'),
                    'description' => __('docs/react.pages.ai.skills_desc'),
                    'divider' => true,
                    'tables' => [
                        [
                            'headers' => __('docs/react.pages.ai.skills_headers'),
                            'items' => __('docs/react.pages.ai.skills_rows'),
                        ],
                    ],
                ],
                [
                    'id' => 'workspace-rules',
                    'title' => __('docs/react.pages.ai.rules_title'),
                    'description' => __('docs/react.pages.ai.rules_desc'),
                    'divider' => true,
                    'highlights' => [
                        [
                            'language' => 'markdown',
                            'title' => 'AGENTS.md / .cursor/rules/vibeui-react.mdc',
                            'lineNumbers' => true,
                            'code' => $agentsRulesSnippet,
                        ],
                        [
                            'language' => 'bash',
                            'title' => __('docs/react.pages.ai.cli_code_title'),
                            'code' => $cliInspect,
                        ],
                    ],
                ],
                [
                    'id' => 'guardrails',
                    'title' => __('docs/react.pages.ai.guardrails_title'),
                    'description' => __('docs/react.pages.ai.guardrails_desc'),
                    'divider' => true,
                    'tables' => [
                        [
                            'headers' => __('docs/react.pages.ai.guardrails_headers'),
                            'items' => __('docs/react.pages.ai.guardrails_rows'),
                        ],
                    ],
                ],
                [
                    'id' => 'prompts',
                    'title' => __('docs/react.pages.ai.prompts_title'),
                    'description' => __('docs/react.pages.ai.prompts_desc'),
                    'divider' => true,
                    'promptExamples' => __('docs/react.pages.ai.prompt_examples'),
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function shortcut(): array
    {
        $demoCode = <<<'TSX'
import { useState } from 'react';
import { Badge, Button, ShortcutModal, useVibeShortcut, type ShortcutItem } from '@teknovate/vibeui';

export function ShortcutExample() {
  const [open, setOpen] = useState(false);
  const [lastFired, setLastFired] = useState('None yet — press Ctrl/Cmd + K');
  const [items, setItems] = useState<ShortcutItem[]>([
    { id: 'search', label: 'Quick search', combo: 'mod+k', group: 'Navigation' },
    { id: 'create', label: 'New invoice', combo: 'mod+shift+n', group: 'Actions' },
    { id: 'save', label: 'Save changes', combo: 'mod+s', group: 'Editor' },
  ]);

  useVibeShortcut(
    items.map((item) => ({
      id: item.id,
      keys: item.combo,
      action: () => setLastFired(`${item.label} (${item.combo})`),
    })),
  );

  return (
    <div className="space-y-3">
      <div className="flex flex-wrap items-center gap-2">
        <Button onClick={() => setOpen(true)}>Open Shortcuts Modal</Button>
        <Badge variant="outline" className="font-mono text-xs">Last: {lastFired}</Badge>
      </div>
      <ShortcutModal
        open={open}
        onOpenChange={setOpen}
        shortcuts={items}
        onChangeCombo={(id, combo) =>
          setItems((prev) => prev.map((it) => (it.id === id ? { ...it, combo } : it)))
        }
        onResetDefaults={() => console.log('reset')}
      />
    </div>
  );
}
TSX;

        $formatCode = <<<'TSX'
import { formatShortcutKeys, isApplePlatform, parseShortcutCombo } from '@teknovate/vibeui';

const keys = formatShortcutKeys('mod+shift+k'); // ['⌘', 'Shift', 'K'] on macOS or ['Ctrl', 'Shift', 'K']
const tokens = parseShortcutCombo('mod+shift+k'); // ['mod', 'shift', 'k']
const apple = isApplePlatform();
TSX;

        $scopedInputsCode = <<<'TSX'
import { useVibeShortcut } from '@teknovate/vibeui';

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

        return [
            'kind' => 'foundation',
            'key' => 'shortcut',
            'title' => __('docs/react.pages.shortcut.title'),
            'description' => __('docs/react.pages.shortcut.description'),
            'hero' => [
                'badge' => __('docs/react.pages.badge'),
                'badgeVariant' => 'primary',
                'secondaryBadge' => 'useVibeShortcut',
                'group' => __('docs/react.groups.get_started'),
                'title' => __('docs/react.pages.shortcut.title'),
                'description' => __('docs/react.pages.shortcut.description'),
            ],
            'callout' => [
                'variant' => 'info',
                'title' => __('docs/react.pages.shortcut.callout_title'),
                'body' => __('docs/react.pages.shortcut.callout_body'),
            ],
            'sections' => [
                [
                    'id' => 'overview',
                    'title' => __('docs/react.pages.shortcut.demo_title'),
                    'description' => __('docs/react.pages.shortcut.demo_desc'),
                    'divider' => true,
                    'demo' => 'shortcut-demo',
                    'code' => $demoCode,
                ],
                [
                    'id' => 'keycaps',
                    'title' => __('docs/react.pages.shortcut.format_title'),
                    'description' => __('docs/react.pages.shortcut.format_desc'),
                    'divider' => true,
                    'demo' => 'shortcut-format',
                    'code' => $formatCode,
                ],
                [
                    'id' => 'scoped-inputs',
                    'title' => __('docs/react.pages.shortcut.scoped_title'),
                    'description' => __('docs/react.pages.shortcut.scoped_desc'),
                    'divider' => true,
                    'highlights' => [
                        [
                            'language' => 'tsx',
                            'title' => __('docs/react.pages.shortcut.scoped_code_title'),
                            'lineNumbers' => true,
                            'code' => $scopedInputsCode,
                        ],
                    ],
                ],
                [
                    'id' => 'api-reference',
                    'title' => __('docs/react.pages.shortcut.api_title'),
                    'description' => __('docs/react.pages.shortcut.api_desc'),
                    'divider' => true,
                    'tables' => [
                        [
                            'id' => 'shortcut-props',
                            'title' => __('docs/react.pages.shortcut.props_title'),
                            'items' => __('docs/react.pages.shortcut.hook_rows'),
                        ],
                        [
                            'id' => 'modal-props',
                            'title' => __('docs/react.pages.shortcut.modal_props_title'),
                            'items' => __('docs/react.pages.shortcut.modal_rows'),
                        ],
                        [
                            'id' => 'helpers',
                            'title' => __('docs/react.pages.shortcut.helpers_title'),
                            'headers' => __('docs/react.pages.shortcut.helpers_headers'),
                            'items' => __('docs/react.pages.shortcut.helpers_rows'),
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function sound(): array
    {
        $presetsCode = <<<'TSX'
import { Button, playAudioFeedback, useVibeToast } from '@teknovate/vibeui';

export function SoundPresetsExample() {
  const toast = useVibeToast();

  return (
    <div className="flex flex-wrap gap-2">
      <Button variant="secondary" onClick={() => playAudioFeedback('chime', { channel: 'toast' })}>
        chime
      </Button>
      <Button variant="secondary" onClick={() => playAudioFeedback('pop', { channel: 'toast' })}>
        pop
      </Button>
      <Button variant="secondary" onClick={() => playAudioFeedback('beep', { channel: 'toast' })}>
        beep
      </Button>
      <Button
        variant="primary"
        onClick={() => toast.toast({ type: 'success', sound: 'chime', title: 'Saved', message: 'Warm chime played.' })}
      >
        Toast + Chime
      </Button>
    </div>
  );
}
TSX;

        $assetsCode = <<<'TSX'
import { DEFAULT_ALERT_SOUNDS, DEFAULT_TOAST_SOUNDS, useVibeAlert, useVibeToast } from '@teknovate/vibeui';

export function SoundAssetsExample() {
  const { alert } = useVibeAlert();
  const toast = useVibeToast();

  return (
    <div className="flex flex-wrap gap-2">
      <Button onClick={() => toast.toast({ type: 'success', sound: DEFAULT_TOAST_SOUNDS.success, message: 'MP3 Toast' })}>
        Default MP3
      </Button>
      <Button
        variant="secondary"
        onClick={() => void alert({ type: 'confirm', sound: DEFAULT_ALERT_SOUNDS.confirm, title: 'Confirm?' })}
      >
        Confirm MP3
      </Button>
      <Button
        variant="secondary"
        onClick={() => toast.toast({ type: 'info', sound: '/vibe/sounds/mixkit-software-interface-remove-2576.wav', message: 'WAV' })}
      >
        Custom WAV
      </Button>
    </div>
  );
}
TSX;

        $providerCode = <<<'TSX'
import {
  AlertProvider,
  DEFAULT_ALERT_SOUNDS,
  DEFAULT_TOAST_SOUNDS,
  ToastProvider,
} from '@teknovate/vibeui';

export function AppProviders({ children }: { children: React.ReactNode }) {
  return (
    <ToastProvider position="top-right" sound={DEFAULT_TOAST_SOUNDS}>
      <AlertProvider sound={DEFAULT_ALERT_SOUNDS}>
        {children}
      </AlertProvider>
    </ToastProvider>
  );
}

// Or customize per notification type / mute globally:
// <ToastProvider sound={{ success: 'chime', error: 'auto', info: false }} />
TSX;

        $customCode = <<<'TSX'
import { playAudioFeedback, registerSound, useVibeToast } from '@teknovate/vibeui';

// 1. Declarative multi-note patch
registerSound('coin', {
  cutoff: 3600,
  notes: [
    { delay: 0, freq: 987.77, duration: 0.12, gain: 0.8 },
    { delay: 0.08, freq: 1318.51, duration: 0.28, gain: 0.85, harmonic: 2 },
  ],
});

// 2. Raw Web Audio synthesizer callback
registerSound('soft-ping', (ctx, { volume, scheduleTone }) => {
  scheduleTone(ctx.currentTime + 0.005, 523.25, 783.99, 0.18, volume);
});

export function PaymentButton() {
  const toast = useVibeToast();
  return (
    <button onClick={() => toast.toast({ type: 'success', sound: 'coin', title: 'Paid' })}>
      Complete Payment
    </button>
  );
}
TSX;

        return [
            'kind' => 'foundation',
            'key' => 'sound',
            'title' => __('docs/react.pages.sound.title'),
            'description' => __('docs/react.pages.sound.description'),
            'hero' => [
                'badge' => __('docs/react.pages.badge'),
                'badgeVariant' => 'primary',
                'secondaryBadge' => 'playAudioFeedback()',
                'group' => __('docs/react.groups.get_started'),
                'title' => __('docs/react.pages.sound.title'),
                'description' => __('docs/react.pages.sound.description'),
            ],
            'callout' => [
                'variant' => 'info',
                'title' => __('docs/react.pages.sound.callout_title'),
                'body' => __('docs/react.pages.sound.callout_body'),
            ],
            'sections' => [
                [
                    'id' => 'presets',
                    'title' => __('docs/react.pages.sound.presets_title'),
                    'description' => __('docs/react.pages.sound.presets_desc'),
                    'divider' => false,
                    'demo' => 'sound-presets',
                    'code' => $presetsCode,
                ],
                [
                    'id' => 'assets',
                    'title' => __('docs/react.pages.sound.assets_title'),
                    'description' => __('docs/react.pages.sound.assets_desc'),
                    'divider' => true,
                    'demo' => 'sound-assets',
                    'code' => $assetsCode,
                ],
                [
                    'id' => 'provider-config',
                    'title' => __('docs/react.pages.sound.config_title'),
                    'description' => __('docs/react.pages.sound.config_desc'),
                    'divider' => true,
                    'highlights' => [
                        [
                            'language' => 'tsx',
                            'title' => __('docs/react.pages.sound.config_code_title'),
                            'lineNumbers' => true,
                            'code' => $providerCode,
                        ],
                    ],
                ],
                [
                    'id' => 'custom-code',
                    'title' => __('docs/react.pages.sound.custom_title'),
                    'description' => __('docs/react.pages.sound.custom_desc'),
                    'divider' => true,
                    'highlights' => [
                        [
                            'language' => 'tsx',
                            'title' => __('docs/react.pages.sound.custom_code_title'),
                            'lineNumbers' => true,
                            'code' => $customCode,
                        ],
                    ],
                ],
                [
                    'id' => 'api-reference',
                    'title' => __('docs/react.pages.sound.api_title'),
                    'description' => __('docs/react.pages.sound.api_desc'),
                    'divider' => true,
                    'tables' => [
                        [
                            'id' => 'sound-exports',
                            'title' => __('docs/react.pages.sound.exports_title'),
                            'headers' => __('docs/react.pages.sound.exports_headers'),
                            'items' => __('docs/react.pages.sound.exports_rows'),
                        ],
                        [
                            'id' => 'sound-options',
                            'title' => __('docs/react.pages.sound.options_title'),
                            'items' => __('docs/react.pages.sound.options_rows'),
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function motion(): array
    {
        $playgroundCode = <<<'TSX'
import { useRef } from 'react';
import { Card, CardContent, useVibeMotion } from '@teknovate/vibeui';

export function AnimatedHeroCard() {
  const cardRef = useRef<HTMLDivElement>(null);

  useVibeMotion(cardRef, {
    preset: 'fadeUp',
    trigger: 'load',
    ease: 'popover',
    duration: 0.45,
  });

  return (
    <div ref={cardRef}>
      <Card>
        <CardContent>Spring-driven entrance via useVibeMotion()</CardContent>
      </Card>
    </div>
  );
}
TSX;

        $presetsCode = <<<'TSX'
import { useRef } from 'react';
import { VibeMotion, useVibeMotion } from '@teknovate/vibeui';

export function CounterAndStaggerDemo() {
  const statRef = useRef<HTMLSpanElement>(null);
  const gridRef = useRef<HTMLDivElement>(null);

  useVibeMotion(statRef, { preset: 'count', from: 0, to: '$18,920', trigger: 'scroll' });
  useVibeMotion(gridRef, { preset: 'zoomIn', stagger: 0.08, trigger: 'scroll', ease: 'popover' });

  return (
    <div className="space-y-4">
      <span ref={statRef} className="text-2xl font-bold tabular-nums">$18,920</span>
      <div ref={gridRef} className="grid grid-cols-3 gap-3">
        <div className="vibe-stagger-item">Fast</div>
        <div className="vibe-stagger-item">Crisp</div>
        <div className="vibe-stagger-item">Accessible</div>
      </div>
      <button onClick={(e) => VibeMotion.preset('bounce', e.currentTarget)}>
        Replay Bounce
      </button>
    </div>
  );
}
TSX;

        $sequenceCode = <<<'TSX'
import { VibeMotion, registerMotion, sequenceMotion } from '@teknovate/vibeui';

registerMotion('hero-drop', {
  opacity: [0.001, 1],
  y: [-22, 0],
  scale: [0.92, 1],
  rotate: [-3, 0],
}, VibeMotion.SPRING.bouncy);

export function playDashboardEntrance(refs: {
  badge: HTMLElement;
  title: HTMLElement;
  metrics: HTMLElement;
  cta: HTMLElement;
}) {
  return sequenceMotion([
    [refs.badge, { opacity: [0.001, 1], y: [10, 0] }, { duration: 0.25, ease: 'outExpo' }],
    [refs.title, { opacity: [0.001, 1], y: [12, 0] }, { at: '-0.08', duration: 0.3, ease: 'outExpo' }],
    [refs.metrics, { opacity: [0.001, 1], scale: [0.95, 1] }, { at: '-0.1', ...VibeMotion.SPRING.popover }],
    [refs.cta, { opacity: [0.001, 1], y: [8, 0] }, VibeMotion.SPRING.bouncy],
  ]);
}
TSX;

        $scrollCode = <<<'TSX'
import { useEffect, useRef } from 'react';
import { scrollMotion } from '@teknovate/vibeui';

export function ScrollProgressSection() {
  const containerRef = useRef<HTMLDivElement>(null);
  const barRef = useRef<HTMLDivElement>(null);
  const cardRef = useRef<HTMLDivElement>(null);

  useEffect(() => {
    const cleanups = [
      barRef.current ? scrollMotion(barRef.current, { scaleX: [0, 1] }, { container: containerRef.current ?? undefined }) : () => {},
      cardRef.current ? scrollMotion(cardRef.current, { y: [24, -24] }, { container: containerRef.current ?? undefined }) : () => {},
    ];
    return () => cleanups.forEach((stop) => stop());
  }, []);

  return (
    <div>
      <div ref={barRef} className="h-1.5 bg-primary origin-left" />
      <div ref={containerRef} className="h-56 overflow-y-auto">
        <div ref={cardRef}>Parallax Card</div>
      </div>
    </div>
  );
}
TSX;

        $defaultsCode = <<<'TSX'
import { AlertProvider, Modal, Stat, ToastProvider, configureVibe } from '@teknovate/vibeui';

// Globally disable automatic component animations if needed:
// configureVibe({ motion: { enabled: false } });

export function DefaultsShowcase({ open, onOpenChange }: { open: boolean; onOpenChange: (v: boolean) => void }) {
  return (
    <ToastProvider>
      <AlertProvider>
        <Stat label="MRR" value="$4,820" change="+18.4%" trend="up" />
        <Modal open={open} onOpenChange={onOpenChange} title="Spring Modal">
          Opens with SPRING.popover physics automatically.
        </Modal>
        <Modal open={false} onOpenChange={() => {}} animation={false} title="Opt-out Modal">
          Pass animation={false} on any built-in animated component to opt out.
        </Modal>
      </AlertProvider>
    </ToastProvider>
  );
}
TSX;

        return [
            'kind' => 'foundation',
            'key' => 'motion',
            'title' => __('docs/react.pages.motion.title'),
            'description' => __('docs/react.pages.motion.description'),
            'hero' => [
                'badge' => __('docs/react.pages.badge'),
                'badgeVariant' => 'primary',
                'secondaryBadge' => 'useVibeMotion()',
                'group' => __('docs/react.groups.get_started'),
                'title' => __('docs/react.pages.motion.title'),
                'description' => __('docs/react.pages.motion.description'),
            ],
            'callout' => [
                'variant' => 'info',
                'title' => __('docs/react.pages.motion.callout_title'),
                'body' => __('docs/react.pages.motion.callout_body'),
            ],
            'sections' => [
                [
                    'id' => 'playground',
                    'title' => __('docs/react.pages.motion.playground_title'),
                    'description' => __('docs/react.pages.motion.playground_desc'),
                    'divider' => false,
                    'demo' => 'motion-playground',
                    'code' => $playgroundCode,
                ],
                [
                    'id' => 'presets',
                    'title' => __('docs/react.pages.motion.presets_title'),
                    'description' => __('docs/react.pages.motion.presets_desc'),
                    'divider' => true,
                    'demo' => 'motion-presets',
                    'code' => $presetsCode,
                ],
                [
                    'id' => 'sequence-registry',
                    'title' => __('docs/react.pages.motion.sequence_title'),
                    'description' => __('docs/react.pages.motion.sequence_desc'),
                    'divider' => true,
                    'demo' => 'motion-sequence',
                    'code' => $sequenceCode,
                ],
                [
                    'id' => 'scroll-linked',
                    'title' => __('docs/react.pages.motion.scroll_title'),
                    'description' => __('docs/react.pages.motion.scroll_desc'),
                    'divider' => true,
                    'demo' => 'motion-scroll',
                    'code' => $scrollCode,
                ],
                [
                    'id' => 'component-defaults',
                    'title' => __('docs/react.pages.motion.defaults_title'),
                    'description' => __('docs/react.pages.motion.defaults_desc'),
                    'divider' => true,
                    'demo' => 'motion-defaults',
                    'code' => $defaultsCode,
                ],
                [
                    'id' => 'api-reference',
                    'title' => __('docs/react.pages.motion.api_title'),
                    'description' => __('docs/react.pages.motion.api_desc'),
                    'divider' => true,
                    'tables' => [
                        [
                            'id' => 'motion-hook',
                            'title' => __('docs/react.pages.motion.hook_title'),
                            'items' => __('docs/react.pages.motion.hook_rows'),
                        ],
                        [
                            'id' => 'motion-exports',
                            'title' => __('docs/react.pages.motion.exports_title'),
                            'headers' => __('docs/react.pages.motion.exports_headers'),
                            'items' => __('docs/react.pages.motion.exports_rows'),
                        ],
                    ],
                ],
            ],
        ];
    }

    private static function sidebarUsageSnippet(): string
    {
        return <<<'TSX'
import { Link } from '@inertiajs/react';
import { Button, SidebarLayout, type VibeNavGroup } from '@teknovate/vibeui';

const groups: VibeNavGroup[] = [
  {
    label: 'Workspace',
    items: [
      { label: 'Overview', href: '/dashboard', active: true },
      { label: 'Projects', href: '/projects', badge: '12' },
    ],
  },
];

export function AppShell({ children }: { children: React.ReactNode }) {
  return (
    <SidebarLayout
      brand={<span className="font-bold tracking-tight">Vibe App</span>}
      groups={groups}
      headerActions={<Button variant="primary">New Project</Button>}
      renderLink={(item, className) => (
        <Link href={item.href} className={className}>
          {item.label}
        </Link>
      )}
    >
      {children}
    </SidebarLayout>
  );
}
TSX;
    }

    private static function sidebarClassicUsageSnippet(): string
    {
        return <<<'TSX'
import { Link } from '@inertiajs/react';
import { Button, SidebarClassicLayout, type VibeNavGroup } from '@teknovate/vibeui';

const groups: VibeNavGroup[] = [
  {
    label: 'Workspace',
    items: [
      { label: 'Overview', href: '/dashboard', active: true },
      { label: 'Projects', href: '/projects', badge: '12' },
    ],
  },
];

export function ClassicShell({ children }: { children: React.ReactNode }) {
  return (
    <SidebarClassicLayout
      brand={<span className="font-bold tracking-tight">Vibe Admin</span>}
      groups={groups}
      navVariant="line"
      navDensity="compact"
      navIndicator
      behavior="minify"
      resizable
      headerActions={<Button variant="secondary">Settings</Button>}
      renderLink={(item, className) => (
        <Link href={item.href} className={className}>
          {item.label}
        </Link>
      )}
    >
      {children}
    </SidebarClassicLayout>
  );
}
TSX;
    }

    private static function topbarUsageSnippet(): string
    {
        return <<<'TSX'
import { Link } from '@inertiajs/react';
import { TopbarLayout, type VibeNavItem } from '@teknovate/vibeui';

const items: VibeNavItem[] = [
  { label: 'Overview', href: '/dashboard', active: true },
  { label: 'Billing', href: '/billing' },
  { label: 'Settings', href: '/settings' },
];

export function MarketingShell({ children }: { children: React.ReactNode }) {
  return (
    <TopbarLayout
      brand={<span className="font-bold tracking-tight">Vibe Cloud</span>}
      items={items}
      renderLink={(item, className) => (
        <Link href={item.href} className={className}>
          {item.label}
        </Link>
      )}
    >
      {children}
    </TopbarLayout>
  );
}
TSX;
    }

    private static function readSource(string $relativePath): string
    {
        $path = base_path($relativePath);

        return File::exists($path) ? trim((string) File::get($path)) : "// Source unavailable: {$relativePath}";
    }
}
