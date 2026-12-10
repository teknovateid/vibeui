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

    $heroLayoutSnippet = <<<'BLADE'
{{-- 1. Modern Inset Sidebar --}}
<x-panel.layouts.sidebar shell="inset" :sidebarPersist="true">
    <x-slot:brand>Vibe Cloud</x-slot:brand>
    {{ $slot }}
</x-panel.layouts.sidebar>

{{-- 2. Classic Flush Admin Sidebar --}}
<x-panel.layouts.sidebar-classic shell="flush" navVariant="line" navDensity="compact">
    {{ $slot }}
</x-panel.layouts.sidebar-classic>

{{-- 3. Responsive Horizontal Topbar --}}
<x-panel.layouts.topbar :sticky="true" collapseMode="auto">
    {{ $slot }}
</x-panel.layouts.topbar>
BLADE;

    $sidebarExampleSnippet = <<<'BLADE'
<x-panel.layouts.sidebar
    shell="inset"
    sidebarBehavior="minify"
    :sidebarSize="260"
    :sidebarResizable="true"
>
    <x-slot:brand>Vibe Cloud</x-slot:brand>
    <x-slot:headerActions>
        <vibe:button variant="secondary" size="xs">Deploy</vibe:button>
    </x-slot:headerActions>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <vibe:stat label="MRR Growth" value="$48.2k" trend="up" delta="+14.2%" />
        <vibe:stat label="Active Teams" value="1,284" />
        <vibe:stat label="SLA Uptime" value="99.98%" />
    </div>
</x-panel.layouts.sidebar>
BLADE;

    $classicExampleSnippet = <<<'BLADE'
<x-panel.layouts.sidebar-classic
    shell="flush"
    headerVariant="default"
    :sticky="false"
    navVariant="line"
    navDensity="compact"
    :navIndicator="true"
>
    <x-slot:brand>Admin Core</x-slot:brand>
    <vibe:card>
        <vibe:card.header>
            <vibe:card.title>Classic Admin Workspace</vibe:card.title>
        </vibe:card.header>
        <vibe:card.content>{{ $slot }}</vibe:card.content>
    </vibe:card>
</x-panel.layouts.sidebar-classic>
BLADE;

    $topbarExampleSnippet = <<<'BLADE'
<x-panel.layouts.topbar
    :sticky="true"
    collapseMode="auto"
    :hoverPreview="true"
    containerMaxWidth="1600px"
>
    <x-slot:brand>Vibe Cloud</x-slot:brand>
    <x-slot:subHeader>
        <span class="text-xs text-muted-foreground">Environment: Production</span>
    </x-slot:subHeader>

    {{ $slot }}

    <x-slot:footer>© {{ date('Y') }} Vibe UI Portal</x-slot:footer>
</x-panel.layouts.topbar>
BLADE;

    $authLayoutsSnippet = <<<'BLADE'
{{-- Option 1: Elevated Glass / Card Auth --}}
<x-auth.layouts.card surface="elevated" backdropPattern="radial" title="Sign in">
    {{ $slot }}
</x-auth.layouts.card>

{{-- Option 2: Minimal Centered Auth --}}
<x-auth.layouts.simple backdropPattern="none" maxWidth="24rem" title="Sign in">
    {{ $slot }}
</x-auth.layouts.simple>

{{-- Option 3: Split Screen Branding + Form --}}
<x-auth.layouts.split mediaPosition="left" :ambientGlow="true" title="Sign in">
    <x-slot:branding>Isolated Auth Chrome</x-slot:branding>
    {{ $slot }}
</x-auth.layouts.split>
BLADE;
@endphp

<x-docs.ui.page
    :title="__('docs/layouts.title')"
    :description="__('docs/layouts.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/layouts.title'), 'url' => route('docs.layouts.index')],
    ]"
    currentRoute="docs.layouts.index"
>
    <x-docs.ui.hero
        :badge="__('docs/layouts.badge')"
        badgeVariant="primary"
        secondaryBadge="VibeLayout"
        :group="__('docs/layouts.subtitle')"
        :title="__('docs/layouts.title')"
        :description="__('docs/layouts.description')"
        currentRoute="docs.layouts.index"
    >
        <div class="flex flex-wrap items-center gap-2">
            <vibe:button href="{{ route('docs.layouts.demo', 'sidebar') }}" variant="primary">
                {{ __('docs/layouts.hero_actions.demo') }}
            </vibe:button>
            <vibe:button href="#buat-layout-kustom" variant="secondary">
                {{ __('docs/layouts.hero_actions.tutorial') }}
            </vibe:button>
            <vibe:button href="#tema-warna-per-layout" variant="secondary">
                {{ __('docs/layouts.hero_actions.theming') }}
            </vibe:button>
        </div>
    </x-docs.ui.hero>

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/layouts.previews.hero_title')" :center="false" minHeight="320" class="w-full">
        <vibe:preview.code filename="resources/views/layouts/panel.blade.php" :code="$heroLayoutSnippet" />
        <div
            class="w-full space-y-4"
            x-data="{
                shell: 'sidebar',
                minified: false,
                nav: 'overview',
                demoUrls: {
                    sidebar: '{{ route('docs.layouts.demo', 'sidebar') }}',
                    classic: '{{ route('docs.layouts.demo', 'sidebar-classic') }}',
                    topbar: '{{ route('docs.layouts.demo', 'topbar') }}'
                }
            }"
        >
            <div class="flex flex-wrap items-center justify-between gap-2.5">
                <vibe:button.group variant="surface" size="sm" :segmented="true" :aria-label="__('docs/layouts.previews.shell_switcher_aria')">
                    <vibe:button size="xs" variant="plain" :x-data="false" @click="shell = 'sidebar'" x-bind:class="{ 'is-active': shell === 'sidebar' }" x-bind:aria-pressed="shell === 'sidebar'">
                        Modern Sidebar
                    </vibe:button>
                    <vibe:button size="xs" variant="plain" :x-data="false" @click="shell = 'classic'" x-bind:class="{ 'is-active': shell === 'classic' }" x-bind:aria-pressed="shell === 'classic'">
                        Classic Sidebar
                    </vibe:button>
                    <vibe:button size="xs" variant="plain" :x-data="false" @click="shell = 'topbar'" x-bind:class="{ 'is-active': shell === 'topbar' }" x-bind:aria-pressed="shell === 'topbar'">
                        Horizontal Topbar
                    </vibe:button>
                </vibe:button.group>

                <div class="flex items-center gap-2">
                    <vibe:button
                        size="xs"
                        variant="secondary"
                        :x-data="false"
                        x-show="shell !== 'topbar'"
                        @click="minified = !minified"
                    >
                        <span x-text="minified ? '{{ __('docs/layouts.previews.expand_toggle') }}' : '{{ __('docs/layouts.previews.minify_toggle') }}'"></span>
                    </vibe:button>
                    <vibe:button size="xs" variant="secondary" :x-data="false" x-bind:href="demoUrls[shell]">
                        {{ __('docs/layouts.sections.architecture.preview_demo') }}
                    </vibe:button>
                </div>
            </div>

            {{-- Live Miniature Adaptive Layout Frame --}}
            <div
                class="w-full overflow-hidden border border-border transition-all duration-200"
                :class="shell === 'classic' ? 'rounded-none bg-background' : 'rounded-xl bg-sidebar/60 dark:bg-sidebar/40'"
            >
                {{-- Topbar Chrome when shell === 'topbar' --}}
                <template x-if="shell === 'topbar'">
                    <div class="flex flex-col min-h-60 bg-background">
                        <header class="h-12 px-4 border-b border-border bg-card flex items-center justify-between gap-3">
                            <div class="flex items-center gap-4 min-w-0">
                                <span class="font-bold text-xs tracking-tight text-foreground shrink-0">{{ __('docs/layouts.previews.brand_vibe') }}</span>
                                <nav class="hidden @md:flex items-center gap-1 text-xs">
                                    @foreach (['overview' => 'nav_overview', 'analytics' => 'nav_analytics', 'billing' => 'nav_billing', 'settings' => 'nav_settings'] as $k => $lbl)
                                        <vibe:button
                                            size="xs"
                                            variant="ghost"
                                            :x-data="false"
                                            @click="nav = '{{ $k }}'"
                                            x-bind:class="nav === '{{ $k }}' ? 'bg-primary text-primary-foreground font-medium' : 'text-muted-foreground'"
                                        >
                                            {{ __("docs/layouts.previews.{$lbl}") }}
                                        </vibe:button>
                                    @endforeach
                                </nav>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <vibe:badge variant="secondary" size="xs" class="rounded-full @md:hidden">{{ __('docs/layouts.previews.overflow_drawer') }}</vibe:badge>
                                <span class="size-6 rounded-full bg-primary/15 text-primary text-[10px] font-bold flex items-center justify-center">VA</span>
                            </div>
                        </header>
                        <div class="flex-1 p-4 sm:p-5 max-w-4xl w-full mx-auto space-y-3">
                            <div class="grid grid-cols-1 @sm:grid-cols-3 gap-3">
                                <div class="rounded-lg border border-border bg-card p-3">
                                    <div class="text-[11px] text-muted-foreground">{{ __('docs/layouts.previews.kpi_revenue') }}</div>
                                    <div class="text-base font-bold text-foreground mt-0.5 tabular-nums">$48.2k</div>
                                </div>
                                <div class="rounded-lg border border-border bg-card p-3">
                                    <div class="text-[11px] text-muted-foreground">{{ __('docs/layouts.previews.kpi_users') }}</div>
                                    <div class="text-base font-bold text-foreground mt-0.5 tabular-nums">1,284</div>
                                </div>
                                <div class="rounded-lg border border-border bg-card p-3">
                                    <div class="text-[11px] text-muted-foreground">{{ __('docs/layouts.previews.kpi_uptime') }}</div>
                                    <div class="text-base font-bold text-foreground mt-0.5 tabular-nums">99.98%</div>
                                </div>
                            </div>
                            <div class="rounded-lg border border-dashed border-border p-3 text-xs text-muted-foreground">
                                {{ __('docs/layouts.previews.workspace_ready') }} (<span class="font-mono text-foreground" x-text="nav"></span>)
                            </div>
                        </div>
                    </div>
                </template>

                {{-- Sidebar / Classic Shell --}}
                <template x-if="shell !== 'topbar'">
                    <div
                        class="flex flex-col @md:flex-row min-h-60 transition-all duration-200"
                        :class="shell === 'sidebar' ? 'p-0 @md:p-2 gap-2' : 'bg-background'"
                    >
                        <aside
                            class="hidden @md:flex flex-col justify-between transition-all duration-200 shrink-0"
                            :class="[
                                minified ? 'w-14 items-center px-2 py-3' : 'w-48 p-3',
                                shell === 'classic' ? 'border-r border-border bg-card' : 'bg-transparent'
                            ]"
                        >
                            <div class="space-y-3 w-full">
                                <div class="flex items-center gap-2 px-1.5" :class="minified ? 'justify-center' : ''">
                                    <span class="size-6 rounded-md bg-primary text-primary-foreground text-[11px] font-bold flex items-center justify-center shrink-0">V</span>
                                    <span x-show="!minified" class="text-xs font-bold tracking-tight text-foreground truncate" x-text="shell === 'classic' ? '{{ __('docs/layouts.previews.brand_admin') }}' : '{{ __('docs/layouts.previews.brand_vibe') }}'"></span>
                                </div>
                                <nav class="space-y-1">
                                    @foreach (['overview' => 'nav_overview', 'analytics' => 'nav_analytics', 'projects' => 'nav_projects', 'settings' => 'nav_settings'] as $k => $lbl)
                                        <button
                                            type="button"
                                            @click="nav = '{{ $k }}'"
                                            class="w-full flex items-center gap-2 text-xs transition-colors cursor-pointer"
                                            :class="[
                                                minified ? 'justify-center px-1.5 py-2' : (shell === 'classic' ? 'px-2.5 py-1.5' : 'px-2.5 py-2 rounded-lg'),
                                                nav === '{{ $k }}'
                                                    ? (shell === 'classic' ? 'bg-primary/10 text-primary font-semibold border-l-2 border-primary' : 'bg-primary text-primary-foreground font-medium shadow-2xs')
                                                    : 'text-muted-foreground hover:bg-muted/70 hover:text-foreground'
                                            ]"
                                        >
                                            <span class="size-1.5 rounded-full bg-current shrink-0"></span>
                                            <span x-show="!minified" class="truncate">{{ __("docs/layouts.previews.{$lbl}") }}</span>
                                        </button>
                                    @endforeach
                                </nav>
                            </div>
                            <div x-show="!minified" class="pt-2 border-t border-border/60 text-[11px] text-muted-foreground truncate">
                                <span x-text="shell === 'classic' ? 'shell=&quot;flush&quot;' : 'shell=&quot;inset&quot;'"></span>
                            </div>
                        </aside>

                        <main
                            class="flex-1 flex flex-col min-w-0 bg-background"
                            :class="shell === 'sidebar' ? '@md:rounded-xl @md:border @md:border-border shadow-2xs' : ''"
                        >
                            <header
                                class="h-11 px-4 flex items-center justify-between gap-2"
                                :class="shell === 'classic' ? 'border-b border-border bg-card/70' : ''"
                            >
                                <div class="flex items-center gap-2">
                                    <span class="@md:hidden size-6 rounded bg-muted flex items-center justify-center text-xs">≡</span>
                                    <span class="text-xs font-semibold text-foreground capitalize" x-text="nav"></span>
                                </div>
                                <vibe:badge variant="secondary" size="xs" class="rounded-full font-mono" x-text="shell === 'classic' ? 'sidebar-classic' : 'sidebar'"></vibe:badge>
                            </header>
                            <div class="p-4 space-y-3 flex-1">
                                <div class="grid grid-cols-1 @sm:grid-cols-2 gap-3">
                                    <div class="border border-border bg-card p-3" :class="shell === 'classic' ? 'rounded-none' : 'rounded-lg'">
                                        <div class="text-[11px] text-muted-foreground">{{ __('docs/layouts.previews.kpi_revenue') }}</div>
                                        <div class="text-sm font-bold text-foreground mt-0.5 tabular-nums">$48.2k</div>
                                    </div>
                                    <div class="border border-border bg-card p-3" :class="shell === 'classic' ? 'rounded-none' : 'rounded-lg'">
                                        <div class="text-[11px] text-muted-foreground">{{ __('docs/layouts.previews.kpi_users') }}</div>
                                        <div class="text-sm font-bold text-foreground mt-0.5 tabular-nums">1,284</div>
                                    </div>
                                </div>
                                <div class="border border-dashed border-border p-3 text-xs text-muted-foreground" :class="shell === 'classic' ? 'rounded-none' : 'rounded-lg'">
                                    {{ __('docs/layouts.previews.workspace_ready') }}
                                </div>
                            </div>
                        </main>
                    </div>
                </template>
            </div>
        </div>
    </vibe:preview>

    {{-- Section 1: Built-in Layouts --}}
    <x-docs.ui.section
        id="layout-variants"
        divider
        :title="__('docs/layouts.sections.architecture.title')"
        :description="__('docs/layouts.sections.architecture.desc')"
    >
        <div class="space-y-6">
            {{-- 1A. Modern Sidebar Preview --}}
            <vibe:preview :title="__('docs/layouts.sections.architecture.cards.sidebar.title')" :center="false" minHeight="260">
                <vibe:preview.code filename="resources/views/dashboard/index.blade.php" :code="$sidebarExampleSnippet" />
                <div class="w-full space-y-3" x-data="{ minified: false, activeNav: 'overview' }">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs text-muted-foreground">{{ __('docs/layouts.sections.architecture.cards.sidebar.desc') }}</p>
                        <div class="flex items-center gap-2 shrink-0">
                            <vibe:button size="xs" variant="secondary" :x-data="false" @click="minified = !minified">
                                <span x-text="minified ? '{{ __('docs/layouts.previews.expand_toggle') }}' : '{{ __('docs/layouts.previews.minify_toggle') }}'"></span>
                            </vibe:button>
                            <vibe:button href="{{ route('docs.layouts.demo', 'sidebar') }}" variant="secondary" size="xs">
                                {{ __('docs/layouts.sections.architecture.preview_demo') }}
                            </vibe:button>
                        </div>
                    </div>
                    <div class="rounded-xl border border-border bg-sidebar/60 dark:bg-sidebar/40 p-2 flex flex-col @md:flex-row gap-2 min-h-48 overflow-hidden">
                        <aside class="hidden @md:flex flex-col justify-between transition-all duration-200 p-2 shrink-0" :class="minified ? 'w-12 items-center' : 'w-44'">
                            <div class="space-y-2.5 w-full">
                                <div class="flex items-center gap-2 px-1" :class="minified ? 'justify-center' : ''">
                                    <span class="size-6 rounded-lg bg-primary text-primary-foreground text-[11px] font-bold flex items-center justify-center shrink-0">VC</span>
                                    <span x-show="!minified" class="text-xs font-semibold truncate">{{ __('docs/layouts.previews.brand_vibe') }}</span>
                                </div>
                                <nav class="space-y-1">
                                    @foreach (['overview' => 'nav_overview', 'analytics' => 'nav_analytics', 'billing' => 'nav_billing'] as $k => $lbl)
                                        <button
                                            type="button"
                                            @click="activeNav = '{{ $k }}'"
                                            class="w-full flex items-center gap-2 rounded-lg px-2 py-1.5 text-xs transition-colors cursor-pointer"
                                            :class="[
                                                minified ? 'justify-center' : '',
                                                activeNav === '{{ $k }}' ? 'bg-primary text-primary-foreground font-medium shadow-2xs' : 'text-muted-foreground hover:bg-muted/70 hover:text-foreground'
                                            ]"
                                        >
                                            <span class="size-1.5 rounded-full bg-current shrink-0"></span>
                                            <span x-show="!minified" class="truncate">{{ __("docs/layouts.previews.{$lbl}") }}</span>
                                        </button>
                                    @endforeach
                                </nav>
                            </div>
                        </aside>
                        <div class="flex-1 rounded-xl border border-border bg-card p-4 flex flex-col justify-between gap-3 shadow-2xs">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-semibold capitalize" x-text="activeNav"></span>
                                <vibe:badge variant="secondary" size="xs" class="rounded-full font-mono">shell="inset"</vibe:badge>
                            </div>
                            <div class="grid grid-cols-1 @sm:grid-cols-3 gap-2.5 text-xs">
                                <div class="rounded-lg border border-border/80 bg-background p-2.5">
                                    <div class="text-muted-foreground">{{ __('docs/layouts.previews.kpi_revenue') }}</div>
                                    <div class="font-bold text-sm mt-0.5 tabular-nums">$48.2k</div>
                                </div>
                                <div class="rounded-lg border border-border/80 bg-background p-2.5">
                                    <div class="text-muted-foreground">{{ __('docs/layouts.previews.kpi_users') }}</div>
                                    <div class="font-bold text-sm mt-0.5 tabular-nums">1,284</div>
                                </div>
                                <div class="rounded-lg border border-border/80 bg-background p-2.5">
                                    <div class="text-muted-foreground">{{ __('docs/layouts.previews.kpi_uptime') }}</div>
                                    <div class="font-bold text-sm mt-0.5 tabular-nums">99.98%</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </vibe:preview>

            {{-- 1B. Classic Sidebar Preview --}}
            <vibe:preview :title="__('docs/layouts.sections.architecture.cards.sidebar_classic.title')" :center="false" minHeight="250">
                <vibe:preview.code filename="resources/views/admin/index.blade.php" :code="$classicExampleSnippet" />
                <div class="w-full space-y-3" x-data="{ activeNav: 'overview' }">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs text-muted-foreground">{{ __('docs/layouts.sections.architecture.cards.sidebar_classic.desc') }}</p>
                        <vibe:button href="{{ route('docs.layouts.demo', 'sidebar-classic') }}" variant="secondary" size="xs">
                            {{ __('docs/layouts.sections.architecture.preview_demo') }}
                        </vibe:button>
                    </div>
                    <div class="border border-border bg-background flex flex-col @md:flex-row min-h-44 overflow-hidden">
                        <aside class="hidden @md:flex w-44 flex-col border-r border-border bg-card p-2.5 space-y-2 shrink-0">
                            <div class="text-xs font-bold px-2 py-1 border-b border-border/70">{{ __('docs/layouts.previews.brand_admin') }}</div>
                            <nav class="space-y-0.5">
                                @foreach (['overview' => 'nav_overview', 'projects' => 'nav_projects', 'settings' => 'nav_settings'] as $k => $lbl)
                                    <button
                                        type="button"
                                        @click="activeNav = '{{ $k }}'"
                                        class="w-full flex items-center gap-2 px-2.5 py-1.5 text-xs text-left transition-colors cursor-pointer"
                                        :class="activeNav === '{{ $k }}' ? 'border-l-2 border-primary bg-primary/10 text-primary font-semibold' : 'text-muted-foreground hover:bg-muted/50 hover:text-foreground'"
                                    >
                                        <span class="truncate">{{ __("docs/layouts.previews.{$lbl}") }}</span>
                                    </button>
                                @endforeach
                            </nav>
                        </aside>
                        <div class="flex-1 flex flex-col min-w-0">
                            <div class="h-10 px-4 border-b border-border bg-card/60 flex items-center justify-between text-xs">
                                <span class="font-medium capitalize" x-text="activeNav"></span>
                                <vibe:badge variant="outline" size="xs" class="font-mono">shell="flush"</vibe:badge>
                            </div>
                            <div class="p-4 text-xs text-muted-foreground flex-1">
                                {{ __('docs/layouts.previews.workspace_ready') }}
                            </div>
                        </div>
                    </div>
                </div>
            </vibe:preview>

            {{-- 1C. Horizontal Topbar Preview --}}
            <vibe:preview :title="__('docs/layouts.sections.architecture.cards.topbar.title')" :center="false" minHeight="250">
                <vibe:preview.code filename="resources/views/portal/index.blade.php" :code="$topbarExampleSnippet" />
                <div class="w-full space-y-3" x-data="{ tabNav: 'overview' }">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs text-muted-foreground">{{ __('docs/layouts.sections.architecture.cards.topbar.desc') }}</p>
                        <vibe:button href="{{ route('docs.layouts.demo', 'topbar') }}" variant="secondary" size="xs">
                            {{ __('docs/layouts.sections.architecture.preview_demo') }}
                        </vibe:button>
                    </div>
                    <div class="rounded-xl border border-border bg-background flex flex-col min-h-44 overflow-hidden">
                        <header class="h-11 px-4 border-b border-border bg-card flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="text-xs font-bold shrink-0">{{ __('docs/layouts.previews.brand_vibe') }}</span>
                                <nav class="hidden @md:flex items-center gap-1">
                                    @foreach (['overview' => 'nav_overview', 'analytics' => 'nav_analytics', 'billing' => 'nav_billing'] as $k => $lbl)
                                        <vibe:button
                                            size="xs"
                                            variant="ghost"
                                            :x-data="false"
                                            @click="tabNav = '{{ $k }}'"
                                            x-bind:class="tabNav === '{{ $k }}' ? 'bg-muted text-foreground font-semibold' : 'text-muted-foreground'"
                                        >
                                            {{ __("docs/layouts.previews.{$lbl}") }}
                                        </vibe:button>
                                    @endforeach
                                </nav>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <vibe:badge variant="secondary" size="xs" class="rounded-full @md:hidden">{{ __('docs/layouts.previews.overflow_drawer') }}</vibe:badge>
                                <vibe:badge variant="outline" size="xs" class="font-mono">collapseMode="auto"</vibe:badge>
                            </div>
                        </header>
                        <div class="px-4 py-1.5 border-b border-border/60 bg-muted/30 text-[11px] text-muted-foreground flex items-center justify-between">
                            <span>x-slot:subHeader</span>
                            <span class="font-mono capitalize" x-text="tabNav"></span>
                        </div>
                        <div class="p-4 max-w-2xl w-full mx-auto text-xs text-muted-foreground flex-1">
                            {{ __('docs/layouts.previews.workspace_ready') }}
                        </div>
                    </div>
                </div>
            </vibe:preview>

            {{-- 1D. Auth Layouts Preview --}}
            <vibe:preview :title="__('docs/layouts.previews.auth_title')" :center="false" minHeight="270">
                <vibe:preview.code filename="resources/views/auth/login.blade.php" :code="$authLayoutsSnippet" />
                <div class="w-full space-y-4" x-data="{ authStyle: 'card' }">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <vibe:button.group variant="surface" size="sm" :segmented="true">
                            @foreach (['card', 'simple', 'split'] as $mode)
                                <vibe:button size="xs" variant="plain" :x-data="false" @click="authStyle = '{{ $mode }}'" x-bind:class="{ 'is-active': authStyle === '{{ $mode }}' }" x-bind:aria-pressed="authStyle === '{{ $mode }}'">
                                    {{ __("docs/layouts.previews.auth_modes.{$mode}") }}
                                </vibe:button>
                            @endforeach
                        </vibe:button.group>
                        <vibe:badge variant="outline" size="xs" class="font-mono" x-text="'<x-auth.layouts.' + authStyle + '>'"></vibe:badge>
                    </div>

                    <div class="rounded-xl border border-border bg-muted/20 overflow-hidden min-h-48 flex items-stretch justify-center p-4" :class="authStyle === 'split' ? 'p-0' : ''">
                        <template x-if="authStyle !== 'split'">
                            <div
                                class="w-full max-w-xs mx-auto flex flex-col justify-center gap-3 transition-all"
                                :class="authStyle === 'card' ? 'rounded-xl border border-border bg-card p-4 shadow-sm' : 'p-2'"
                            >
                                <div>
                                    <div class="text-xs font-bold text-foreground">{{ __('docs/layouts.previews.auth_signin_heading') }}</div>
                                    <div class="text-[11px] text-muted-foreground">{{ __('docs/layouts.previews.auth_signin_sub') }}</div>
                                </div>
                                <div class="space-y-2 text-[11px]">
                                    <div class="rounded-lg border border-input bg-background px-2.5 py-1.5 text-muted-foreground">{{ __('docs/layouts.previews.auth_email') }}</div>
                                    <div class="rounded-lg border border-input bg-background px-2.5 py-1.5 text-muted-foreground">{{ __('docs/layouts.previews.auth_password') }}</div>
                                    <vibe:button size="xs" variant="primary" :x-data="false" class="w-full justify-center">{{ __('docs/layouts.previews.auth_submit') }}</vibe:button>
                                </div>
                            </div>
                        </template>

                        <template x-if="authStyle === 'split'">
                            <div class="w-full grid grid-cols-1 @md:grid-cols-2 min-h-48">
                                <div class="bg-primary/10 dark:bg-primary/15 border-b @md:border-b-0 @md:border-r border-border p-5 flex flex-col justify-between">
                                    <vibe:badge variant="primary" size="xs" class="rounded-full w-fit">ambientGlow</vibe:badge>
                                    <div class="space-y-1">
                                        <div class="text-sm font-bold text-foreground">{{ __('docs/layouts.previews.auth_brand_headline') }}</div>
                                        <p class="text-[11px] text-muted-foreground leading-relaxed">{{ __('docs/layouts.previews.auth_brand_sub') }}</p>
                                    </div>
                                </div>
                                <div class="bg-card p-5 flex flex-col justify-center gap-2.5">
                                    <div class="text-xs font-bold text-foreground">{{ __('docs/layouts.previews.auth_signin_heading') }}</div>
                                    <div class="rounded-lg border border-input bg-background px-2.5 py-1.5 text-[11px] text-muted-foreground">{{ __('docs/layouts.previews.auth_email') }}</div>
                                    <vibe:button size="xs" variant="primary" :x-data="false" class="w-full justify-center">{{ __('docs/layouts.previews.auth_submit') }}</vibe:button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </vibe:preview>
        </div>

        <x-docs.ui.callout variant="info" class="mt-2">
            <p class="text-xs text-muted-foreground leading-relaxed">
                {!! \App\Support\DocsText::inline(__('docs/layouts.sections.architecture.auth_note')) !!}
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
                    <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground font-mono">
                        {{ __("docs/layouts.sections.anatomy.layers.{$layerKey}_title") }}
                    </h3>
                    <p class="text-xs text-muted-foreground leading-relaxed">
                        {!! \App\Support\DocsText::inline(__("docs/layouts.sections.anatomy.layers.{$layerKey}_desc")) !!}
                    </p>
                </vibe:card>
            @endforeach
        </div>

        <x-docs.ui.callout
            variant="success"
            :title="__('docs/layouts.sections.anatomy.callout_title')"
        >
            <p class="text-xs text-muted-foreground leading-relaxed">
                {!! \App\Support\DocsText::inline(__('docs/layouts.sections.anatomy.callout_desc')) !!}
            </p>
        </x-docs.ui.callout>

        <vibe:highlight language="blade" title="resources/views/components/{panel}/layouts/base.blade.php" :code="$anatomyHtml" :lineNumbers="true" />
    </x-docs.ui.section>

    {{-- Section 3: Per-Layout Colors, Fonts & Dark Mode --}}
    <x-docs.ui.section
        id="tema-warna-per-layout"
        divider
        :title="__('docs/layouts.sections.theming.title')"
        :description="__('docs/layouts.sections.theming.desc')"
    >
        <div class="space-y-6">
            {{-- Approach A: Inline :cssVars Live Comparison Preview --}}
            <vibe:preview :title="__('docs/layouts.sections.theming.tab_inline')" :center="false" minHeight="250">
                <vibe:preview.code filename="resources/views/components/{panel}/layouts/*.blade.php" :code="$inlineVarsSnippet" />
                <div class="w-full space-y-3">
                    <p class="text-xs text-muted-foreground leading-relaxed">
                        {!! \App\Support\DocsText::inline(__('docs/layouts.sections.theming.inline_desc')) !!}
                    </p>
                    <div class="grid grid-cols-1 @md:grid-cols-2 gap-4">
                        {{-- Scoped Panel A Preview (#ffffff + #09090b) --}}
                        <div
                            class="p-4 border flex flex-col justify-between gap-3"
                            style="background-color: #ffffff; color: #09090b; border-color: #e4e4e7; border-radius: 1rem;"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold">{{ __('docs/layouts.previews.theming_panel_a_title') }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-mono font-medium" style="background-color: #f4f4f5; color: #09090b;">
                                    {{ __('docs/layouts.previews.theming_panel_a_badge') }}
                                </span>
                            </div>
                            <div class="p-3 border text-xs space-y-1.5" style="background-color: #fafafa; border-color: #e4e4e7; border-radius: 0.75rem;">
                                <div class="font-medium text-xs" style="color: #09090b;">panel="marketing"</div>
                                <div class="text-[11px]" style="color: #71717a;">{{ __('docs/layouts.previews.theming_panel_a_desc') }}</div>
                            </div>
                            <button type="button" class="inline-flex items-center justify-center px-3 py-1.5 text-xs font-medium rounded-lg w-fit" style="background-color: #09090b; color: #ffffff;">
                                {{ __('docs/layouts.previews.theming_panel_a_btn') }}
                            </button>
                        </div>

                        {{-- Scoped Panel B Preview (#f4f4f5 + #2563eb) --}}
                        <div
                            class="p-4 border flex flex-col justify-between gap-3"
                            style="background-color: #f4f4f5; color: #09090b; border-color: #d4d4d8; border-radius: 0.875rem;"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold">{{ __('docs/layouts.previews.theming_panel_b_title') }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-mono font-medium" style="background-color: #dbeafe; color: #1d4ed8;">
                                    {{ __('docs/layouts.previews.theming_panel_b_badge') }}
                                </span>
                            </div>
                            <div class="p-3 border text-xs space-y-1.5" style="background-color: #ffffff; border-color: #e4e4e7; border-radius: 0.75rem;">
                                <div class="font-medium text-xs" style="color: #09090b;">panel="billing"</div>
                                <div class="text-[11px]" style="color: #52525b;">{{ __('docs/layouts.previews.theming_panel_b_desc') }}</div>
                            </div>
                            <button type="button" class="inline-flex items-center justify-center px-3 py-1.5 text-xs font-medium rounded-lg w-fit" style="background-color: #2563eb; color: #ffffff;">
                                {{ __('docs/layouts.previews.theming_panel_b_btn') }}
                            </button>
                        </div>
                    </div>
                </div>
            </vibe:preview>

            {{-- Approach B: Scoped CSS + Light/Dark Palette Preview --}}
            <vibe:preview :title="__('docs/layouts.sections.theming.tab_css')" language="css" :center="false" minHeight="230">
                <vibe:preview.code language="css" filename="resources/css/vibe/layouts/billing-topbar.css" :code="$scopedCssSnippet" />
                <div class="w-full space-y-3">
                    <p class="text-xs text-muted-foreground leading-relaxed">
                        {!! \App\Support\DocsText::inline(__('docs/layouts.sections.theming.css_desc')) !!}
                    </p>
                    <div class="grid grid-cols-1 @md:grid-cols-2 gap-4">
                        <div class="rounded-2xl border p-4 space-y-2.5" style="background-color: #f4f4f5; color: #09090b; border-color: #e4e4e7;">
                            <div class="flex items-center justify-between text-xs font-semibold">
                                <span>{{ __('docs/layouts.previews.theming_light_mode') }}</span>
                                <span class="font-mono text-[10px]" style="color: #2563eb;">#2563eb</span>
                            </div>
                            <div class="rounded-xl border p-3 text-[11px]" style="background-color: #ffffff; border-color: #e4e4e7; color: #52525b;">
                                rounded-2xl scoped under <code class="font-mono">.layout-topbar.panel-billing</code>
                            </div>
                        </div>
                        <div class="rounded-2xl border p-4 space-y-2.5" style="background-color: #0b1120; color: #f8fafc; border-color: #1e293b;">
                            <div class="flex items-center justify-between text-xs font-semibold">
                                <span>{{ __('docs/layouts.previews.theming_dark_mode') }}</span>
                                <span class="font-mono text-[10px]" style="color: #38bdf8;">#38bdf8</span>
                            </div>
                            <div class="rounded-xl border p-3 text-[11px]" style="background-color: #111827; border-color: #1e293b; color: #cbd5e1;">
                                Midnight slate tokens scoped under <code class="font-mono">.dark .panel-billing</code>
                            </div>
                        </div>
                    </div>
                </div>
            </vibe:preview>
        </div>

        <x-docs.ui.callout
            variant="warning"
            :title="__('docs/layouts.sections.theming.warning_title')"
        >
            <p class="text-xs text-muted-foreground leading-relaxed">
                {!! \App\Support\DocsText::inline(__('docs/layouts.sections.theming.warning_desc')) !!}
            </p>
        </x-docs.ui.callout>

        <div class="space-y-2.5 pt-2">
            <h3 class="text-sm font-semibold text-foreground">{{ __('docs/layouts.sections.theming.tokens_title') }}</h3>
            <x-docs.ui.props-table
                :headers="__('docs/layouts.sections.theming.tokens_columns')"
                :items="__('docs/layouts.sections.theming.tokens_rows')"
            />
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
                {!! \App\Support\DocsText::inline(__('docs/layouts.sections.custom_tutorial.base_vs_scratch_desc')) !!}
            </p>
        </x-docs.ui.callout>

        {{-- Live Preview of Custom Studio Cockpit 3-Pane IDE Shell --}}
        <vibe:preview :title="__('docs/layouts.previews.cockpit_title')" :center="false" minHeight="310">
            <vibe:preview.code filename="resources/views/studio/index.blade.php" :code="$customUsageSnippet" />
            <div
                class="w-full rounded-xl border border-border overflow-hidden bg-background text-foreground shadow-2xs"
                x-data="{ inspectorOpen: true, activePane: 'canvas', zoom: '100%' }"
            >
                <div class="grid grid-cols-1 @lg:grid-cols-[4rem_minmax(0,1fr)_auto] min-h-64">
                    {{-- Left Indigo Icon Rail (Desktop @lg+) --}}
                    <aside class="hidden @lg:flex flex-col items-center justify-between py-3 border-r border-border bg-primary/5 dark:bg-primary/10">
                        <span class="size-8 rounded-lg bg-primary text-primary-foreground text-xs font-bold flex items-center justify-center">ST</span>
                        <nav class="flex flex-col gap-1.5">
                            @foreach (['canvas' => 'C', 'layers' => 'L', 'terminal' => 'T'] as $paneKey => $mono)
                                <button
                                    type="button"
                                    @click="activePane = '{{ $paneKey }}'"
                                    class="size-8 rounded-lg text-xs font-mono font-semibold flex items-center justify-center transition-colors cursor-pointer"
                                    :class="activePane === '{{ $paneKey }}' ? 'bg-primary text-primary-foreground shadow-2xs' : 'text-muted-foreground hover:bg-muted hover:text-foreground'"
                                >
                                    {{ $mono }}
                                </button>
                            @endforeach
                        </nav>
                        <span class="size-2 rounded-full bg-success" title="Live"></span>
                    </aside>

                    {{-- Main Column: Command Header + Workspace --}}
                    <div class="flex flex-col min-w-0">
                        <header class="h-12 px-4 border-b border-border bg-card/85 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="text-xs font-semibold truncate">{{ __('docs/layouts.previews.cockpit_editor') }}</span>
                                <vibe:badge variant="primary" size="xs" class="rounded-full">{{ __('docs/layouts.previews.cockpit_live') }}</vibe:badge>
                            </div>
                            <vibe:button
                                size="xs"
                                variant="secondary"
                                :x-data="false"
                                @click="inspectorOpen = !inspectorOpen"
                                x-bind:aria-pressed="inspectorOpen"
                            >
                                <span>{{ __('docs/layouts.previews.cockpit_inspector') }}</span>
                                <kbd class="vibe-kbd ml-1">⌘I</kbd>
                            </vibe:button>
                        </header>

                        <main class="p-4 space-y-3 flex-1">
                            <div class="text-[11px] text-muted-foreground">
                                {{ __('docs/layouts.previews.cockpit_active_tool') }}
                                <span class="font-mono font-semibold text-foreground capitalize" x-text="activePane"></span>
                                (<span class="font-mono" x-text="zoom"></span>)
                            </div>
                            <div class="grid grid-cols-1 @sm:grid-cols-2 gap-3">
                                <div class="rounded-xl border border-border bg-card p-3.5 text-xs font-medium">
                                    {{ __('docs/layouts.previews.cockpit_canvas_left') }}
                                </div>
                                <div class="rounded-xl border border-border bg-card p-3.5 text-xs font-medium">
                                    {{ __('docs/layouts.previews.cockpit_preview_right') }}
                                </div>
                            </div>
                        </main>

                        {{-- Bottom Mobile Dock (< @lg viewports) --}}
                        <nav class="flex @lg:hidden items-center justify-around py-2 px-3 border-t border-border bg-card text-xs">
                            @foreach (['canvas' => 'Canvas', 'layers' => 'Layers', 'terminal' => 'Console'] as $paneKey => $lbl)
                                <button
                                    type="button"
                                    @click="activePane = '{{ $paneKey }}'"
                                    class="px-2.5 py-1 rounded-md text-xs font-medium cursor-pointer"
                                    :class="activePane === '{{ $paneKey }}' ? 'bg-primary text-primary-foreground' : 'text-muted-foreground'"
                                >
                                    {{ $lbl }}
                                </button>
                            @endforeach
                        </nav>
                    </div>

                    {{-- Right Inspector Drawer --}}
                    <aside
                        x-show="inspectorOpen"
                        x-transition
                        class="w-full @lg:w-56 border-t @lg:border-t-0 @lg:border-l border-border bg-card p-3.5 space-y-3 shrink-0"
                    >
                        <div class="text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">
                            {{ __('docs/layouts.previews.cockpit_properties') }}
                        </div>
                        <vibe:input name="cockpit_zoom_preview" size="sm" :label="__('docs/layouts.previews.cockpit_zoom')" x-model="zoom" />
                    </aside>
                </div>
            </div>
        </vibe:preview>

        <div class="space-y-6 pt-2">
            <div class="space-y-2">
                <h3 class="text-sm font-semibold text-foreground">{{ __('docs/layouts.sections.custom_tutorial.step1_title') }}</h3>
                <vibe:highlight language="blade" title="resources/views/components/studio/layouts/cockpit.blade.php" :code="$customBladeSnippet" :lineNumbers="true" />
            </div>

            <div class="space-y-2">
                <h3 class="text-sm font-semibold text-foreground">{{ __('docs/layouts.sections.custom_tutorial.step2_title') }}</h3>
                <vibe:highlight language="css" title="resources/css/vibe/layouts/studio-cockpit.css" :code="$customCssSnippet" :lineNumbers="true" />
            </div>

            <div class="space-y-2">
                <h3 class="text-sm font-semibold text-foreground">{{ __('docs/layouts.sections.custom_tutorial.step3_title') }}</h3>
                <vibe:highlight language="javascript" title="resources/js/vibe/layouts/studio-cockpit.js" :code="$customJsSnippet" :lineNumbers="true" />
            </div>

            <div class="space-y-3">
                <h3 class="text-sm font-semibold text-foreground">{{ __('docs/layouts.sections.custom_tutorial.step4_title') }}</h3>
                <div class="space-y-5">
                    <vibe:highlight language="javascript" title="vite.config.js" :code="$viteConfigSnippet" :lineNumbers="true" />
                    <vibe:highlight language="blade" title="resources/views/studio/index.blade.php" :code="$customUsageSnippet" :lineNumbers="true" />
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
        <div class="space-y-5">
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
                        <li>{!! \App\Support\DocsText::inline($item) !!}</li>
                    @endforeach
                </ul>
            </x-docs.ui.callout>

            <x-docs.ui.callout variant="destructive" :title="__('docs/layouts.sections.checklist.donts_title')">
                <ul class="list-disc pl-4 space-y-1.5 text-xs text-muted-foreground leading-relaxed">
                    @foreach (__('docs/layouts.sections.checklist.donts') as $item)
                        <li>{!! \App\Support\DocsText::inline($item) !!}</li>
                    @endforeach
                </ul>
            </x-docs.ui.callout>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
