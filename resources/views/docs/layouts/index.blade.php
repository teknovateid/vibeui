@php
    $anatomyHtml = <<<'BLADE'
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" translate="no">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vibeStyles                                      {{-- Meta color-scheme, Anti-FOUC theme & scroll restore --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {!! \Teknovate\VibeUi\Vibe::renderAssetTags($styles, $scripts) !!}
    @livewireStyles
    @stack('head')                                   {{-- Per-layout @pushOnce CSS & JS dimuat di sini --}}
</head>
<body
    @if ($cssVarsStyle !== '') style="{{ $cssVarsStyle }}" @endif
    class="font-normal font-sans antialiased bg-background text-foreground scrollbar layout-theme-{{ $layout }} panel-{{ $panel }}"
>
    <div
        @if ($cssVarsStyle !== '') style="{{ $cssVarsStyle }}" @endif
        class="layout-root layout-{{ $layout }} layout-group-{{ $layoutGroup }} panel-{{ $panel }} shell-{{ $shell }} min-h-dvh w-full"
    >
        {{ $slot }}
    </div>

    {{-- Overlay di bawah mewarisi warna tema & font langsung dari <body> --}}
    <vibe:alert position="top-right" />
    <vibe:toast position="top-right" />
    @isset($overlays) {{ $overlays }} @endisset
    @livewireScripts
    @stack('body')
</body>
</html>
BLADE;

    $inlineVarsSnippet = <<<'BLADE'
{{-- Panel A: Modern Sidebar — Latar Putih + Aksen Hitam --}}
<x-panel.layouts.sidebar
    panel="marketing"
    shell="inset"
    :cssVars="[
        'background' => '#ffffff',
        'foreground' => '#09090b',
        'card' => '#fafafa',
        'primary' => '#09090b',
        'primary-foreground' => '#ffffff',
        'ring' => '#09090b',
        'sidebar' => '#f8fafc',
        'radius' => '1rem',
    ]"
>
    {{ $slot }}
</x-panel.layouts.sidebar>

{{-- Panel B: Horizontal Topbar — Latar Abu-abu Lembut + Aksen Biru --}}
<x-panel.layouts.topbar
    panel="billing"
    :cssVars="[
        'background' => '#f4f4f5',
        'card' => '#ffffff',
        'primary' => '#2563eb',
        'primary-foreground' => '#ffffff',
        'ring' => '#2563eb',
        'header' => '#ffffff',
        'font-sans' => '\'Plus Jakarta Sans\', ui-sans-serif, system-ui, sans-serif',
    ]"
    :styles="['/css/billing-overrides.css']"
    :scripts="['/js/billing-shortcuts.js']"
>
    {{ $slot }}
</x-panel.layouts.topbar>
BLADE;

    $scopedCssSnippet = <<<'CSS'
@import './topbar.css';
@reference "tailwindcss";
@reference "../app.css";

@layer theme, base, components, utilities;

/* 1. Theme Layer — Scope Light & Dark Tokens ke panel tertentu (AMAN terhadap wire:navigate) */
@layer theme {
    .panel-billing,
    .layout-topbar.panel-billing {
        --background: #f4f4f5;
        --foreground: #09090b;
        --card: #ffffff;
        --card-foreground: #09090b;
        --primary: #2563eb;
        --primary-foreground: #ffffff;
        --ring: #2563eb;
        --header: #ffffff;
        --header-border: #e4e4e7;
        --border: #e4e4e7;
        --vibe-layout-radius: 0.875rem;
        --chart-1: #2563eb;
        --chart-2: #06b6d4;
    }

    .dark .panel-billing,
    .dark .layout-topbar.panel-billing {
        --background: #0b1120;
        --foreground: #f8fafc;
        --card: #111827;
        --card-foreground: #f8fafc;
        --primary: #38bdf8;
        --primary-foreground: #082f49;
        --ring: #38bdf8;
        --header: #0f172a;
        --header-border: #1e293b;
        --border: #1e293b;
    }
}

/* 3. Components Layer — Override komponen terisolasi agar masih bisa ditimpa utility halaman */
@layer components {
    :where(.layout-topbar.panel-billing) .vibe-card {
        @apply rounded-2xl;
    }
}
CSS;

    $customBladeSnippet = <<<'BLADE'
@props([
    'panel' => 'studio',
    'title' => null,
    'inspectorOpen' => true,
    'styles' => [],
    'scripts' => [],
    'cssVars' => [],
    'bodyClass' => null,
    'includeDefaultAssets' => true,
])

@if ($includeDefaultAssets)
    @pushOnce('head', 'vibe-layout-studio-cockpit')
        @vite([
            'resources/css/vibe/layouts/studio-cockpit.css',
            'resources/js/vibe/layouts/studio-cockpit.js',
        ])
    @endPushOnce
@endif

{{-- Membungkus base.blade.php mewariskan @vibeStyles, Livewire hooks, toast, alert, & overlay --}}
<x-panel.layouts.base
    layout="cockpit"
    layoutGroup="panel"
    :panel="$panel"
    shell="cockpit"
    :styles="$styles"
    :scripts="$scripts"
    :cssVars="$cssVars"
    :bodyClass="$bodyClass"
>
    <div
        class="cockpit-grid"
        x-data="{ inspectorOpen: @js($inspectorOpen) }"
        @toggle-cockpit-inspector.window="inspectorOpen = !inspectorOpen"
    >
        {{-- 1. Rail Ikon Kiri --}}
        <aside class="cockpit-rail" aria-label="Primary Studio Tools">
            <div class="cockpit-rail-brand">
                @isset($brand) {{ $brand }} @else <span class="font-bold">ST</span> @endisset
            </div>

            <nav class="cockpit-rail-nav">
                @isset($railMenu) {{ $railMenu }} @endisset
            </nav>

            <div class="cockpit-rail-footer">
                @isset($railFooter) {{ $railFooter }} @endisset
            </div>
        </aside>

        {{-- 2. Command Header Atas --}}
        <header class="cockpit-header">
            <div class="flex items-center gap-3 min-w-0">
                @isset($headerStart) {{ $headerStart }} @endisset
            </div>
            <div class="flex items-center gap-2 shrink-0">
                @isset($headerActions) {{ $headerActions }} @endisset
                <vibe:button
                    variant="secondary"
                    size="xs"
                    @click="$dispatch('toggle-cockpit-inspector')"
                    aria-label="Toggle Inspector"
                >
                    Inspector <span class="vibe-kbd ml-1">⌘I</span>
                </vibe:button>
            </div>
        </header>

        {{-- 3. Workspace Utama --}}
        <main id="vibe-main-content" tabindex="-1" vibe:scroll="main" class="cockpit-main scrollbar page-enter">
            {{ $slot }}
        </main>

        {{-- 4. Right Inspector Drawer (Opsional & Bisa Ditutup) --}}
        <aside class="cockpit-inspector scrollbar" x-show="inspectorOpen" x-transition>
            @isset($inspector)
                {{ $inspector }}
            @endisset
        </aside>

        {{-- 5. Bottom Dock Mobile --}}
        <nav class="cockpit-mobile-dock" aria-label="Mobile Dock">
            @isset($mobileDock) {{ $mobileDock }} @endisset
        </nav>
    </div>
</x-panel.layouts.base>
BLADE;

    $customCssSnippet = <<<'CSS'
@reference "tailwindcss";
@reference "../app.css";

@layer theme, base, components, utilities;

/* 1. Theme Layer — Palette Terisolasi untuk Layout Studio Cockpit */
@layer theme {
    .panel-studio,
    .layout-cockpit {
        --background: #f8fafc;
        --foreground: #0f172a;
        --card: #ffffff;
        --card-foreground: #0f172a;
        --primary: #4f46e5;
        --primary-foreground: #ffffff;
        --ring: #4f46e5;
        --border: #e2e8f0;
        --muted: #f1f5f9;
        --muted-foreground: #64748b;
        --cockpit-rail-bg: #eef2ff;
        --cockpit-rail-width: 4.25rem;
        --cockpit-inspector-width: 20rem;
        --cockpit-header-height: 3.25rem;
    }

    .dark .panel-studio,
    .dark .layout-cockpit {
        --background: #090d16;
        --foreground: #f8fafc;
        --card: #111827;
        --card-foreground: #f8fafc;
        --primary: #f59e0b;
        --primary-foreground: #090d16;
        --ring: #f59e0b;
        --border: #1e293b;
        --muted: #1e293b;
        --muted-foreground: #94a3b8;
        --cockpit-rail-bg: #0f172a;
    }
}

/* 3. Components Layer — Struktur Grid, Rail, Header & Container Queries */
@layer components {
    .layout-cockpit .cockpit-grid {
        display: grid;
        min-block-size: 100dvh;
        background-color: var(--background);
        color: var(--foreground);
        grid-template-rows: var(--cockpit-header-height) 1fr auto;
        grid-template-areas:
            "header"
            "main"
            "dock";
    }

    .layout-cockpit .cockpit-rail {
        display: none;
        background-color: var(--cockpit-rail-bg);
        border-inline-end: 1px solid var(--border);
    }

    .layout-cockpit .cockpit-header {
        grid-area: header;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-inline: 1rem;
        border-block-end: 1px solid var(--border);
        background-color: color-mix(in oklab, var(--card) 92%, transparent);
        backdrop-filter: blur(8px);
    }

    .layout-cockpit .cockpit-main {
        grid-area: main;
        min-inline-size: 0;
        min-block-size: 0;
        overflow-y: auto;
        overscroll-behavior: contain;
        padding: clamp(1rem, 2vw, 1.75rem);
        container: cockpit-main / inline-size;
    }

    .layout-cockpit .cockpit-inspector {
        display: none;
        background-color: var(--card);
        border-inline-start: 1px solid var(--border);
        padding: 1rem;
        overflow-y: auto;
        overscroll-behavior: contain;
    }

    .layout-cockpit .cockpit-mobile-dock {
        grid-area: dock;
        display: flex;
        align-items: center;
        justify-content: space-around;
        padding-block: 0.5rem;
        border-block-start: 1px solid var(--border);
        background-color: var(--card);
    }

    @media (min-width: 1024px) {
        .layout-cockpit .cockpit-grid {
            block-size: 100dvh;
            overflow: hidden;
            grid-template-columns: var(--cockpit-rail-width) minmax(0, 1fr) auto;
            grid-template-rows: var(--cockpit-header-height) minmax(0, 1fr);
            grid-template-areas:
                "rail header inspector"
                "rail main   inspector";
        }

        .layout-cockpit .cockpit-rail {
            grid-area: rail;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            padding-block: 0.875rem;
        }

        .layout-cockpit .cockpit-inspector {
            grid-area: inspector;
            display: block;
            inline-size: var(--cockpit-inspector-width);
        }

        .layout-cockpit .cockpit-mobile-dock {
            display: none;
        }
    }

    @container cockpit-main (inline-size > 52rem) {
        .layout-cockpit .cockpit-split-cards {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }
    }
}
CSS;

    $customJsSnippet = <<<'JS'
import { registerLayoutHook } from './core';

function initStudioCockpit() {
    const root = document.querySelector('.layout-cockpit');
    if (!root) return;

    root.classList.add('is-ready');

    // Shortcut Cmd/Ctrl + I untuk toggle inspector tanpa menumpuk listener saat wire:navigate
    if (!window.__vibeCockpitKeyHandler) {
        window.__vibeCockpitKeyHandler = (event) => {
            if (!document.querySelector('.layout-cockpit')) return;
            if (!(event.metaKey || event.ctrlKey) || event.altKey || event.shiftKey) return;
            if (event.key.toLowerCase() !== 'i') return;

            const active = event.target;
            if (active && (active.closest('input, textarea, select, [contenteditable="true"]') || active.isContentEditable)) {
                return;
            }

            event.preventDefault();
            window.dispatchEvent(new CustomEvent('toggle-cockpit-inspector'));
        };

        document.addEventListener('keydown', window.__vibeCockpitKeyHandler);
    }
}

registerLayoutHook('__vibeStudioCockpitHook', initStudioCockpit);

if (typeof document !== 'undefined' && !window.__vibeCockpitCleanupBound) {
    window.__vibeCockpitCleanupBound = true;
    document.addEventListener('livewire:navigating', () => {
        // Bersihkan state sementara atau observer DOM sebelum Livewire mengganti halaman
        document.querySelector('.layout-cockpit')?.classList.remove('is-ready');
    });
}
JS;

    $customUsageSnippet = <<<'BLADE'
{{-- resources/views/studio/index.blade.php --}}
<x-studio.layouts.cockpit>
    <x-slot:headerStart>
        <span class="font-semibold text-sm">Studio Editor</span>
        <vibe:badge variant="primary" size="xs" class="rounded-full">Live</vibe:badge>
    </x-slot:headerStart>

    <div class="cockpit-split-cards">
        <vibe:card><vibe:card.content>Canvas Kiri</vibe:card.content></vibe:card>
        <vibe:card><vibe:card.content>Preview Kanan</vibe:card.content></vibe:card>
    </div>

    <x-slot:inspector>
        <h3 class="text-xs font-semibold uppercase tracking-wider text-muted-foreground mb-3">Properties</h3>
        <vibe:input name="zoom" label="Zoom Level" value="100%" />
    </x-slot:inspector>
</x-studio.layouts.cockpit>
BLADE;

    $viteConfigSnippet = <<<'JS'
laravel({
    input: [
        'resources/css/app.css',
        'resources/js/app.js',
        'resources/css/vibe/layouts/studio-cockpit.css',
        'resources/js/vibe/layouts/studio-cockpit.js',
    ],
    refresh: true,
})
JS;

    $cliSnippet = <<<'BASH'
# 1. Buat panel baru dengan style tertentu + CSS/JS override terisolasi (--with-assets)
php artisan vibe:layout studio --style=topbar --with-assets

# 2. Tambah halaman baru otomatis ke route panel + menu navigasi layout terkait
php artisan vibe:page studio analytics --resource
php artisan vibe:page studio reports --blank

# 3. Setelah mengedit view/CSS/config, bersihkan cache Laravel (Vite dev server sinkron otomatis)
php artisan optimize:clear
BASH;

    $cliTreeSnippet = <<<'PLAINTEXT'
vibe-app/
├── routes/
│   └── studio.php                              # Route khusus panel studio (diload dari bootstrap/app.php)
├── resources/
│   ├── css/vibe/layouts/
│   │   └── studio-topbar.css                   # @import './topbar.css'; + .panel-studio & .dark .panel-studio
│   ├── js/vibe/layouts/
│   │   └── studio-topbar.js                    # import './topbar'; + hook khusus panel studio
│   └── views/
│       ├── studio/
│       │   ├── index.blade.php                 # Halaman dashboard awal panel
│       │   └── settings/...                    # Halaman settings terisolasi panel studio
│       └── components/studio/
│           ├── layouts/topbar.blade.php        # Sudah diset 'panel' => 'studio' & @pushOnce key unik
│           └── partials/
│               ├── topbar-menu.blade.php       # Menu navigasi independen panel studio
│               └── topbar-sheet-menu.blade.php
PLAINTEXT;

    $jsLifecycleSnippet = <<<'JS'
window.addEventListener('vibe:layout-changed', (event) => {
    const { previous, current } = event.detail;
    console.log('Layout berubah dari', previous, 'ke', current);
});

window.addEventListener('vibe-theme-changed', (event) => {
    console.log('Mode aktif:', event.detail);
});
JS;
@endphp

<x-docs.ui.page
    :title="__('docs/layouts.title')"
    :description="__('docs/layouts.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.home'), 'url' => '/'],
        ['name' => __('docs/common.docs'), 'url' => '/docs'],
        ['name' => __('docs/layouts.title'), 'url' => route('docs.layouts.index')],
    ]"
    currentRoute="docs.layouts.index"
>
    <x-docs.ui.hero
        :badge="__('docs/layouts.badge')"
        :group="__('docs/layouts.subtitle')"
        :title="__('docs/layouts.title')"
        :description="__('docs/layouts.description')"
    >
        <div class="flex flex-wrap items-center gap-1.5 pb-2">
            @foreach (['sidebar', 'sidebar-classic', 'topbar', 'auth.card', 'auth.simple', 'auth.split', ':cssVars', '@pushOnce', 'VibeLayout'] as $chip)
                <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">{{ $chip }}</vibe:badge>
            @endforeach
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <vibe:button href="{{ route('docs.layouts.demo', 'sidebar') }}" variant="primary" size="sm">
                {{ __('docs/layouts.hero_actions.demo') }}
            </vibe:button>
            <vibe:button href="#buat-layout-kustom" variant="secondary" size="sm">
                {{ __('docs/layouts.hero_actions.tutorial') }}
            </vibe:button>
            <vibe:button href="#tema-warna-per-layout" variant="ghost" size="sm">
                {{ __('docs/layouts.hero_actions.theming') }}
            </vibe:button>
        </div>
    </x-docs.ui.hero>

    {{-- Section 1: Built-in Layouts --}}
    <x-docs.ui.section
        id="layout-variants"
        :title="__('docs/layouts.sections.architecture.title')"
        :description="__('docs/layouts.sections.architecture.desc')"
    >
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach ([
                'sidebar' => 'sidebar',
                'sidebar_classic' => 'sidebar-classic',
                'topbar' => 'topbar',
            ] as $cardKey => $styleSlug)
                <vibe:card class="flex flex-col justify-between gap-4 p-5">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">
                                {{ __("docs/layouts.sections.architecture.cards.{$cardKey}.tag") }}
                            </vibe:badge>
                        </div>
                        <h3 class="text-sm font-semibold text-foreground">
                            {{ __("docs/layouts.sections.architecture.cards.{$cardKey}.title") }}
                        </h3>
                        <p class="text-xs text-muted-foreground leading-relaxed">
                            {{ __("docs/layouts.sections.architecture.cards.{$cardKey}.desc") }}
                        </p>
                    </div>
                    <div class="pt-2 border-t border-border/60 flex items-center justify-between gap-2">
                        <code class="text-[10px] font-mono text-muted-foreground truncate">layouts/{{ $styleSlug }}.css</code>
                        <vibe:button href="{{ route('docs.layouts.demo', $styleSlug) }}" variant="secondary" size="xs">
                            {{ __('docs/layouts.sections.architecture.preview_demo') }}
                        </vibe:button>
                    </div>
                </vibe:card>
            @endforeach
        </div>

        <x-docs.ui.callout variant="info" class="mt-2">
            <p class="text-xs text-muted-foreground leading-relaxed">
                {!! __('docs/layouts.sections.architecture.auth_note') !!}
            </p>
        </x-docs.ui.callout>
    </x-docs.ui.section>

    {{-- Section 2: Anatomy & Contract --}}
    <x-docs.ui.section
        id="anatomi-base-layout"
        divider
        :title="__('docs/layouts.sections.anatomy.title')"
        :description="__('docs/layouts.sections.anatomy.desc')"
    >
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach (['head', 'body', 'root'] as $layerKey)
                <vibe:card class="p-4 space-y-2">
                    <h3 class="text-sm font-semibold text-foreground font-mono">
                        {{ __("docs/layouts.sections.anatomy.layers.{$layerKey}_title") }}
                    </h3>
                    <p class="text-xs text-muted-foreground leading-relaxed">
                        {!! __("docs/layouts.sections.anatomy.layers.{$layerKey}_desc") !!}
                    </p>
                </vibe:card>
            @endforeach
        </div>

        <x-docs.ui.callout
            variant="success"
            :title="__('docs/layouts.sections.anatomy.callout_title')"
        >
            <p class="text-xs text-muted-foreground leading-relaxed">
                {!! __('docs/layouts.sections.anatomy.callout_desc') !!}
            </p>
        </x-docs.ui.callout>

        <vibe:highlight language="html" title="resources/views/components/{panel}/layouts/base.blade.php" :code="$anatomyHtml" :lineNumbers="true" />
    </x-docs.ui.section>

    {{-- Section 3: Per-Layout Colors, Fonts & Dark Mode --}}
    <x-docs.ui.section
        id="tema-warna-per-layout"
        divider
        :title="__('docs/layouts.sections.theming.title')"
        :description="__('docs/layouts.sections.theming.desc')"
    >
        <vibe:tabs default="inline" layout="rows" variant="underline">
            <vibe:tabs.list>
                <vibe:tabs.tab name="inline">{{ __('docs/layouts.sections.theming.tab_inline') }}</vibe:tabs.tab>
                <vibe:tabs.tab name="css">{{ __('docs/layouts.sections.theming.tab_css') }}</vibe:tabs.tab>
            </vibe:tabs.list>

            <vibe:tabs.panel name="inline" class="space-y-3 pt-2">
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! __('docs/layouts.sections.theming.inline_desc') !!}
                </p>
                <vibe:highlight language="html" title=":cssVars — Multi-Palette Per Layout" :code="$inlineVarsSnippet" :lineNumbers="true" />
            </vibe:tabs.panel>

            <vibe:tabs.panel name="css" class="space-y-3 pt-2">
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! __('docs/layouts.sections.theming.css_desc') !!}
                </p>
                <vibe:highlight language="css" title="resources/css/vibe/layouts/billing-topbar.css" :code="$scopedCssSnippet" :lineNumbers="true" />
            </vibe:tabs.panel>
        </vibe:tabs>

        <x-docs.ui.callout
            variant="warning"
            :title="__('docs/layouts.sections.theming.warning_title')"
        >
            <p class="text-xs text-muted-foreground leading-relaxed">
                {!! __('docs/layouts.sections.theming.warning_desc') !!}
            </p>
        </x-docs.ui.callout>

        <div class="space-y-2 pt-2">
            <h3 class="text-sm font-semibold text-foreground">{{ __('docs/layouts.sections.theming.tokens_title') }}</h3>
            <vibe:table>
                <vibe:table.header>
                    @foreach (__('docs/layouts.sections.theming.tokens_columns') as $col)
                        <vibe:table.column>{{ $col }}</vibe:table.column>
                    @endforeach
                </vibe:table.header>
                <vibe:table.rows>
                    @foreach (__('docs/layouts.sections.theming.tokens_rows') as [$cat, $tokens, $impact])
                        <vibe:table.row>
                            <vibe:table.cell class="font-semibold text-foreground whitespace-nowrap">{{ $cat }}</vibe:table.cell>
                            <vibe:table.cell class="font-mono text-xs text-primary">{{ $tokens }}</vibe:table.cell>
                            <vibe:table.cell class="text-xs text-muted-foreground">{{ $impact }}</vibe:table.cell>
                        </vibe:table.row>
                    @endforeach
                </vibe:table.rows>
            </vibe:table>
        </div>
    </x-docs.ui.section>

    {{-- Section 4: Complete Props & Named Slots --}}
    <x-docs.ui.section
        id="referensi-props-slots"
        divider
        :title="__('docs/layouts.sections.props_slots.title')"
        :description="__('docs/layouts.sections.props_slots.desc')"
    >
        <vibe:tabs default="sidebar" layout="rows" variant="pill">
            <vibe:tabs.list>
                <vibe:tabs.tab name="sidebar">{{ __('docs/layouts.sections.props_slots.tab_sidebar') }}</vibe:tabs.tab>
                <vibe:tabs.tab name="topbar">{{ __('docs/layouts.sections.props_slots.tab_topbar') }}</vibe:tabs.tab>
                <vibe:tabs.tab name="auth">{{ __('docs/layouts.sections.props_slots.tab_auth') }}</vibe:tabs.tab>
                <vibe:tabs.tab name="slots">{{ __('docs/layouts.sections.props_slots.tab_slots') }}</vibe:tabs.tab>
            </vibe:tabs.list>

            <vibe:tabs.panel name="sidebar" class="pt-2">
                <x-docs.ui.props-table :items="__('docs/layouts.sections.props_slots.sidebar_props')" />
            </vibe:tabs.panel>

            <vibe:tabs.panel name="topbar" class="pt-2">
                <x-docs.ui.props-table :items="__('docs/layouts.sections.props_slots.topbar_props')" />
            </vibe:tabs.panel>

            <vibe:tabs.panel name="auth" class="pt-2">
                <x-docs.ui.props-table :items="__('docs/layouts.sections.props_slots.auth_props')" />
            </vibe:tabs.panel>

            <vibe:tabs.panel name="slots" class="pt-2">
                <x-docs.ui.props-table mode="slots" :items="__('docs/layouts.sections.props_slots.slots_rows')" />
            </vibe:tabs.panel>
        </vibe:tabs>
    </x-docs.ui.section>

    {{-- Section 5: Step-by-Step Build a Completely Different Custom Layout --}}
    <x-docs.ui.section
        id="buat-layout-kustom"
        divider
        :title="__('docs/layouts.sections.custom_tutorial.title')"
        :description="__('docs/layouts.sections.custom_tutorial.desc')"
    >
        <x-docs.ui.callout
            variant="info"
            :title="__('docs/layouts.sections.custom_tutorial.base_vs_scratch_title')"
        >
            <p class="text-xs text-muted-foreground leading-relaxed">
                {!! __('docs/layouts.sections.custom_tutorial.base_vs_scratch_desc') !!}
            </p>
        </x-docs.ui.callout>

        <div class="space-y-6 pt-2">
            <div class="space-y-2">
                <h3 class="text-sm font-semibold text-foreground">{{ __('docs/layouts.sections.custom_tutorial.step1_title') }}</h3>
                <vibe:highlight language="html" title="resources/views/components/studio/layouts/cockpit.blade.php" :code="$customBladeSnippet" :lineNumbers="true" />
            </div>

            <div class="space-y-2">
                <h3 class="text-sm font-semibold text-foreground">{{ __('docs/layouts.sections.custom_tutorial.step2_title') }}</h3>
                <vibe:highlight language="css" title="resources/css/vibe/layouts/studio-cockpit.css" :code="$customCssSnippet" :lineNumbers="true" />
            </div>

            <div class="space-y-2">
                <h3 class="text-sm font-semibold text-foreground">{{ __('docs/layouts.sections.custom_tutorial.step3_title') }}</h3>
                <vibe:highlight language="javascript" title="resources/js/vibe/layouts/studio-cockpit.js" :code="$customJsSnippet" :lineNumbers="true" />
            </div>

            <div class="space-y-2">
                <h3 class="text-sm font-semibold text-foreground">{{ __('docs/layouts.sections.custom_tutorial.step4_title') }}</h3>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <vibe:highlight language="javascript" title="vite.config.js" :code="$viteConfigSnippet" :lineNumbers="true" />
                    <vibe:highlight language="html" title="resources/views/studio/index.blade.php" :code="$customUsageSnippet" :lineNumbers="true" />
                </div>
            </div>
        </div>
    </x-docs.ui.section>

    {{-- Section 6: JavaScript Runtime Hooks & Events --}}
    <x-docs.ui.section
        id="js-lifecycle-hooks"
        divider
        :title="__('docs/layouts.sections.js_lifecycle.title')"
        :description="__('docs/layouts.sections.js_lifecycle.desc')"
    >
        <x-docs.ui.props-table mode="slots" :items="__('docs/layouts.sections.js_lifecycle.hooks')" />

        <div class="space-y-2 pt-2">
            <h3 class="text-sm font-semibold text-foreground">{{ __('docs/layouts.sections.js_lifecycle.events_title') }}</h3>
            <x-docs.ui.props-table mode="events" :items="__('docs/layouts.sections.js_lifecycle.events_rows')" />
        </div>

        <vibe:highlight language="javascript" title="Listening to Layout & Theme Transitions" :code="$jsLifecycleSnippet" :lineNumbers="true" />
    </x-docs.ui.section>

    {{-- Section 7: CLI Generator --}}
    <x-docs.ui.section
        id="generator-cli"
        divider
        :title="__('docs/layouts.sections.cli.title')"
        :description="__('docs/layouts.sections.cli.desc')"
    >
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <vibe:highlight language="bash" title="Artisan Layout Generator CLI" :code="$cliSnippet" :lineNumbers="true" />
            <vibe:highlight language="plaintext" :title="__('docs/layouts.sections.cli.tree_title')" :code="$cliTreeSnippet" />
        </div>
    </x-docs.ui.section>

    {{-- Section 8: Checklist & Best Practices --}}
    <x-docs.ui.section
        id="checklist-best-practices"
        divider
        :title="__('docs/layouts.sections.checklist.title')"
        :description="__('docs/layouts.sections.checklist.desc')"
    >
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-docs.ui.callout variant="success" :title="__('docs/layouts.sections.checklist.dos_title')">
                <ul class="list-disc pl-4 space-y-1.5 text-xs text-muted-foreground leading-relaxed">
                    @foreach (__('docs/layouts.sections.checklist.dos') as $item)
                        <li>{!! $item !!}</li>
                    @endforeach
                </ul>
            </x-docs.ui.callout>

            <x-docs.ui.callout variant="destructive" :title="__('docs/layouts.sections.checklist.donts_title')">
                <ul class="list-disc pl-4 space-y-1.5 text-xs text-muted-foreground leading-relaxed">
                    @foreach (__('docs/layouts.sections.checklist.donts') as $item)
                        <li>{!! $item !!}</li>
                    @endforeach
                </ul>
            </x-docs.ui.callout>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
