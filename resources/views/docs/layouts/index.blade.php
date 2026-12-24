@php
    $layouts = \App\Support\LayoutDocsCatalog::all();

    $createLayoutCli = <<<'BASH'
# Interactive style selection (sidebar, sidebar-classic, topbar)
php artisan vibe:layout admin

# Non-interactive explicit flags
php artisan vibe:layout admin --style=sidebar
php artisan vibe:layout portal --style=topbar --with-assets
BASH;

    $layoutUsageBlade = <<<'BLADE'
{{-- resources/views/admin/dashboard.blade.php --}}
<x-admin.layouts.sidebar shell="inset" sidebarBehavior="minify">
    <vibe:seo title="Dashboard" description="Admin overview metrics." />

    <x-slot:brand>
        <a href="{{ route('admin.index') }}" wire:navigate class="font-bold text-lg tracking-tight">
            Acme Admin
        </a>
    </x-slot:brand>

    <x-slot:headerStart>
        <vibe:breadcrumb>
            <vibe:breadcrumb.item :href="route('admin.index')">Admin</vibe:breadcrumb.item>
            <vibe:breadcrumb.item active>Dashboard</vibe:breadcrumb.item>
        </vibe:breadcrumb>
    </x-slot:headerStart>

    <x-slot:headerActions>
        <vibe:button variant="primary" href="{{ route('admin.reports.index') }}" wire:navigate>
            New Report
        </vibe:button>
    </x-slot:headerActions>

    <div class="space-y-6">
        <vibe:card>
            <vibe:card.header>
                <vibe:card.title>Workspace Ready</vibe:card.title>
                <vibe:card.description>Wrapped inside the scoped sidebar layout shell.</vibe:card.description>
            </vibe:card.header>
        </vibe:card>
    </div>
</x-admin.layouts.sidebar>
BLADE;

    $contributorBladeSnippet = <<<'BLADE'
{{-- resources/views/components/docs/layouts/{slug}.blade.php (synced to panel/layouts stub) --}}
@props(['panel' => 'app', 'cssVars' => [], 'styles' => [], 'scripts' => [], 'bodyClass' => null])

@pushOnce('head', 'vibe-layout-{slug}')
    @vite(['resources/css/vibe/layouts/{slug}.css', 'resources/js/vibe/layouts/{slug}.js'])
@endPushOnce

<x-docs.layouts.base layout="{slug}" :panel="$panel" shell="{slug}" :cssVars="$cssVars" :styles="$styles" :scripts="$scripts" :bodyClass="$bodyClass">
    <main id="vibe-main-content" tabindex="-1" vibe:scroll="main">
        {{ $slot }}
    </main>
</x-docs.layouts.base>
BLADE;

    $contributorCssSnippet = <<<'CSS'
@layer theme {
    .layout-{slug} {
        --vibe-layout-radius: 0.75rem;
    }

    .dark .layout-{slug} {
        --background: #09090b;
    }
}

@layer components {
    .layout-{slug} {
        display: grid;
        min-block-size: 100dvh;
    }
}
CSS;

    $contributorJsSnippet = <<<'JS'
import { registerLayoutHook, syncRootAttributes } from './core';

function initCustomLayout() {
    if (!document.querySelector('.layout-{slug}')) return;
    syncRootAttributes();
}

registerLayoutHook('__vibeLayout_{slug}', initCustomLayout);
JS;
@endphp

@pushOnce('head', 'vibe-layout-docs-preview-helper')
<script>
window.VibeLayoutPreview = {
    syncTheme(frame, mode) {
        try {
            const doc = frame?.contentDocument;
            const root = doc?.documentElement;
            if (!root) return;
            const rootEl = document.documentElement;
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            const docDark = rootEl.classList.contains('dark');
            const docLight = rootEl.classList.contains('light');
            const isDark = mode === 'dark' ? true : (mode === 'light' ? false : (docDark || (!docLight && prefersDark)));
            root.classList.toggle('dark', isDark);
            root.classList.toggle('light', !isDark);
            const meta = doc.querySelector('meta[name="color-scheme"]');
            if (meta) meta.setAttribute('content', isDark ? 'dark' : 'light');
            frame.contentWindow?.dispatchEvent(new CustomEvent('vibe-theme-changed', { detail: { mode, isDark } }));
        } catch (e) {}
    },
    frameWidth(viewport) {
        if (viewport === '768px') return 768;
        if (viewport === '375px') return 375;
        return 1240;
    },
    frameHeight(viewport) {
        if (viewport === '768px') return 760;
        if (viewport === '375px') return 680;
        return 880;
    },
    scaleRatio(containerWidth, viewport) {
        const targetW = this.frameWidth(viewport);
        if (!containerWidth || containerWidth <= 0) return 1;
        return containerWidth < targetW ? (containerWidth / targetW) : 1;
    },
    stageHeight(containerWidth, viewport) {
        return Math.round(this.frameHeight(viewport) * this.scaleRatio(containerWidth, viewport));
    }
};
</script>
@endPushOnce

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
        :secondaryBadge="count($layouts) . ' Layouts'"
        :group="__('docs/layouts.subtitle')"
        :title="__('docs/layouts.title')"
        :description="__('docs/layouts.description')"
        currentRoute="docs.layouts.index"
    >
        <div class="flex flex-wrap items-center gap-2 pt-1">
            <vibe:button href="#creating-layout" variant="primary">
                {{ __('docs/layouts.hero_actions.create') }}
            </vibe:button>
            <vibe:button href="#available-layouts" variant="secondary">
                {{ __('docs/layouts.hero_actions.layouts') }}
            </vibe:button>
            <vibe:button href="#contributing-layout" variant="secondary">
                {{ __('docs/layouts.hero_actions.contribute') }}
            </vibe:button>
            @if (!empty($layouts[0]))
                <vibe:button href="{{ route('docs.layouts.demo', $layouts[0]['slug']) }}" variant="secondary">
                    {{ __('docs/layouts.hero_actions.demo') }}
                </vibe:button>
            @endif
        </div>
    </x-docs.ui.hero>

    {{-- Section 1: Creating & Using a Layout Panel in Your App (NO divider on first section) --}}
    <x-docs.ui.section
        :id="__('docs/layouts.usage.id')"
        :title="__('docs/layouts.usage.title')"
        :description="__('docs/layouts.usage.desc')"
    >
        <div class="space-y-6">
            <div class="space-y-2">
                <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">
                    {{ __('docs/layouts.usage.cli_title') }}
                </h3>
                <vibe:highlight language="bash" title="Terminal" :code="$createLayoutCli" />
            </div>

            <div class="space-y-2.5">
                <h3 id="layout-generated-files" class="text-base font-semibold text-foreground">
                    {{ __('docs/layouts.usage.files_title') }}
                </h3>
                <x-docs.ui.props-table
                    :headers="__('docs/layouts.usage.files_headers')"
                    :items="__('docs/layouts.usage.files_rows')"
                />
            </div>

            <div class="space-y-2.5">
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/layouts.usage.blade_usage_caption')) !!}
                </p>
                <vibe:highlight language="blade" title="resources/views/admin/dashboard.blade.php" :lineNumbers="true" :code="$layoutUsageBlade" />
            </div>

            <div class="space-y-2.5">
                <h3 id="layout-cli-options" class="text-base font-semibold text-foreground">
                    {{ __('docs/layouts.usage.options_title') }}
                </h3>
                <x-docs.ui.props-table
                    :headers="__('docs/layouts.usage.options_headers')"
                    :items="__('docs/layouts.usage.options_rows')"
                />
            </div>

            <x-docs.ui.callout
                variant="info"
                :title="__('docs/layouts.usage.callout_title')"
            >
                <div class="space-y-3">
                    <p class="text-xs text-muted-foreground leading-relaxed">
                        {!! \App\Support\DocsText::inline(__('docs/layouts.usage.callout_desc')) !!}
                    </p>
                    <vibe:button href="{{ route('docs.pages.index') }}" variant="secondary" wire:navigate>
                        {{ __('docs/layouts.usage.callout_cta') }}
                    </vibe:button>
                </div>
            </x-docs.ui.callout>
        </div>
    </x-docs.ui.section>

    {{-- Section 2: Dynamic Catalog of Currently Available Layouts --}}
    <x-docs.ui.section
        :id="__('docs/layouts.catalog_section.id')"
        divider
        :badge="(string) count($layouts)"
        badgeVariant="secondary"
        :title="__('docs/layouts.catalog_section.title')"
        :description="__('docs/layouts.catalog_section.desc', ['count' => count($layouts)])"
    >
        @if ($layouts === [])
            <x-docs.ui.callout variant="info" :title="__('docs/layouts.catalog_section.empty_title')" />
        @else
            <div class="space-y-8">
                @foreach ($layouts as $layout)
                    <div class="space-y-3 {{ !$loop->first ? 'pt-6 border-t border-border/60' : '' }}">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="group/heading flex flex-wrap items-center gap-2 min-w-0">
                                <h3 id="layout-{{ $layout['slug'] }}" class="text-base sm:text-lg font-semibold tracking-tight text-foreground">
                                    {{ $layout['title'] }}
                                </h3>
                                <vibe:badge variant="secondary" size="xs" class="rounded-full font-mono">{{ $layout['tag'] }}</vibe:badge>
                                <a href="#layout-{{ $layout['slug'] }}" class="docs-heading-anchor" aria-label="{{ __('docs/common.copy_link') }}: {{ $layout['title'] }}" title="#layout-{{ $layout['slug'] }}">#</a>
                            </div>

                            <div class="flex flex-wrap items-center gap-1.5">
                                @if ($layout['css_file'])
                                    <vibe:badge variant="outline" size="xs" class="font-mono text-[11px]">{{ basename($layout['css_file']) }}</vibe:badge>
                                @endif
                                @if ($layout['js_file'])
                                    <vibe:badge variant="outline" size="xs" class="font-mono text-[11px]">{{ basename($layout['js_file']) }}</vibe:badge>
                                @endif
                                <vibe:button href="{{ route('docs.layouts.demo', $layout['slug']) }}" variant="secondary" size="xs" class="shrink-0">
                                    {{ __('docs/layouts.catalog_section.preview_demo') }}
                                </vibe:button>
                            </div>
                        </div>

                        <p class="text-sm text-muted-foreground">{{ $layout['desc'] }}</p>

                        <vibe:preview :id="'preview-layout-' . $layout['slug']" :title="$layout['title']" :center="false" minHeight="560">
                            <x-slot:codeSlot>
                                @if ($layout['css_code'] || $layout['js_code'])
                                    <div class="vibe-preview-code w-full border-t border-border">
                                        <vibe:tabs :id="'layout-code-tabs-' . $layout['slug']" default="blade" layout="rows" variant="underline" class="gap-0">
                                            <vibe:tabs.list class="px-4 bg-muted/20">
                                                <vibe:tabs.tab name="blade">{{ basename($layout['blade_file']) }}</vibe:tabs.tab>
                                                @if ($layout['css_code'])
                                                    <vibe:tabs.tab name="css">{{ basename($layout['css_file']) }}</vibe:tabs.tab>
                                                @endif
                                                @if ($layout['js_code'])
                                                    <vibe:tabs.tab name="js">{{ basename($layout['js_file']) }}</vibe:tabs.tab>
                                                @endif
                                            </vibe:tabs.list>

                                            <vibe:tabs.panel name="blade">
                                                <vibe:highlight language="blade" :title="$layout['blade_file']" :code="$layout['blade_code']" :lineNumbers="true" maxHeight="560px" class="rounded-none! border-none! shadow-none!" />
                                            </vibe:tabs.panel>

                                            @if ($layout['css_code'])
                                                <vibe:tabs.panel name="css">
                                                    <vibe:highlight language="css" :title="$layout['css_file']" :code="$layout['css_code']" :lineNumbers="true" maxHeight="560px" class="rounded-none! border-none! shadow-none!" />
                                                </vibe:tabs.panel>
                                            @endif

                                            @if ($layout['js_code'])
                                                <vibe:tabs.panel name="js">
                                                    <vibe:highlight language="javascript" :title="$layout['js_file']" :code="$layout['js_code']" :lineNumbers="true" maxHeight="560px" class="rounded-none! border-none! shadow-none!" />
                                                </vibe:tabs.panel>
                                            @endif
                                        </vibe:tabs>
                                    </div>
                                @else
                                    <div class="vibe-preview-code relative w-full border-t border-border">
                                        <vibe:highlight language="blade" :title="$layout['blade_file']" :code="$layout['blade_code']" :lineNumbers="true" maxHeight="560px" class="rounded-none! border-none! shadow-none!" />
                                    </div>
                                @endif
                            </x-slot:codeSlot>

                            @if ($layout['preview_view'])
                                @include($layout['preview_view'], ['layout' => $layout])
                            @else
                                <div
                                    class="w-full"
                                    x-data="{ containerW: 860 }"
                                    x-init="
                                        const updateW = () => { containerW = $refs.stage ? $refs.stage.clientWidth : 860; };
                                        updateW();
                                        if (typeof ResizeObserver !== 'undefined' && $refs.stage) {
                                            const ro = new ResizeObserver(updateW);
                                            ro.observe($refs.stage);
                                        }
                                        window.addEventListener('vibe-theme-changed', () => {
                                            window.VibeLayoutPreview?.syncTheme($refs.frame, canvasTheme);
                                        });
                                    "
                                    x-effect="window.VibeLayoutPreview?.syncTheme($refs.frame, canvasTheme)"
                                >
                                    <div
                                        x-ref="stage"
                                        class="relative w-full overflow-hidden rounded-xl border border-border bg-background shadow-2xs"
                                        style="height: 580px;"
                                        :style="`height: ${window.VibeLayoutPreview ? window.VibeLayoutPreview.stageHeight(containerW, viewport) : 580}px`"
                                    >
                                        <iframe
                                            x-ref="frame"
                                            src="{{ route('docs.layouts.demo', ['style' => $layout['slug'], 'embed' => 1]) }}"
                                            title="{{ $layout['title'] }}"
                                            loading="lazy"
                                            @load="window.VibeLayoutPreview?.syncTheme($el, canvasTheme)"
                                            class="border-0 block origin-top-left"
                                            style="width: 100%; height: 880px;"
                                            :style="window.VibeLayoutPreview ? `width: ${window.VibeLayoutPreview.frameWidth(viewport)}px; height: ${window.VibeLayoutPreview.frameHeight(viewport)}px; transform: scale(${window.VibeLayoutPreview.scaleRatio(containerW, viewport)});` : 'width: 100%; height: 880px;'"
                                        ></iframe>
                                    </div>
                                </div>
                            @endif
                        </vibe:preview>
                    </div>
                @endforeach
            </div>
        @endif
    </x-docs.ui.section>

    {{-- Section 3: Contributor Guide for Building a New Shell Style --}}
    <x-docs.ui.section
        :id="__('docs/layouts.contributing.id')"
        :title="__('docs/layouts.contributing.title')"
        :description="__('docs/layouts.contributing.desc')"
        divider
    >
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach (__('docs/layouts.contributing.steps') as $step)
                <vibe:card class="p-4 space-y-2">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-primary/10 text-primary font-mono text-[11px] font-bold">
                            {{ $step['step'] }}
                        </span>
                        <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ $step['title'] }}</h3>
                    </div>
                    <p class="text-xs text-muted-foreground leading-relaxed">
                        {!! \App\Support\DocsText::inline($step['desc']) !!}
                    </p>
                </vibe:card>
            @endforeach
        </div>

        <x-docs.ui.callout
            variant="info"
            :title="__('docs/layouts.contributing.callout_title')"
        >
            <p class="text-xs text-muted-foreground leading-relaxed">
                {!! \App\Support\DocsText::inline(__('docs/layouts.contributing.callout_desc')) !!}
            </p>
        </x-docs.ui.callout>

        <vibe:tabs default="blade" layout="rows" variant="underline">
            <vibe:tabs.list>
                <vibe:tabs.tab name="blade">{{ __('docs/layouts.contributing.tabs.blade') }}</vibe:tabs.tab>
                <vibe:tabs.tab name="css">{{ __('docs/layouts.contributing.tabs.css') }}</vibe:tabs.tab>
                <vibe:tabs.tab name="js">{{ __('docs/layouts.contributing.tabs.js') }}</vibe:tabs.tab>
            </vibe:tabs.list>

            <vibe:tabs.panel name="blade" class="pt-2">
                <vibe:highlight language="blade" title="resources/views/components/docs/layouts/{slug}.blade.php" :code="$contributorBladeSnippet" :lineNumbers="true" />
            </vibe:tabs.panel>

            <vibe:tabs.panel name="css" class="pt-2">
                <vibe:highlight language="css" title="resources/css/vibe/layouts/{slug}.css" :code="$contributorCssSnippet" :lineNumbers="true" />
            </vibe:tabs.panel>

            <vibe:tabs.panel name="js" class="pt-2">
                <vibe:highlight language="javascript" title="resources/js/vibe/layouts/{slug}.js" :code="$contributorJsSnippet" :lineNumbers="true" />
            </vibe:tabs.panel>
        </vibe:tabs>
    </x-docs.ui.section>
</x-docs.ui.page>
