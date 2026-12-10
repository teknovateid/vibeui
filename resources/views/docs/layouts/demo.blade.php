@php
    $componentName = "docs.layouts.{$style}";
    $catalogLayouts = \App\Support\LayoutDocsCatalog::all();
    $currentLayout = \App\Support\LayoutDocsCatalog::find($style) ?? ($catalogLayouts[0] ?? null);
    $isEmbed = request()->boolean('embed');
@endphp

@push('head')
<style data-layout-demo-tokens="true">
    html:not(.dark) body.layout-demo-showcase .layout-root.layout-sidebar-classic,
    html.light:not(.dark) body.layout-demo-showcase .layout-root.layout-sidebar-classic {
        --sidebar-border: #e4e4e7 !important;
        --color-sidebar-border: #e4e4e7 !important;
        --header-border: #e4e4e7 !important;
        --color-header-border: #e4e4e7 !important;
        --nav-active-bg: #e4e4e7 !important;
        --nav-active-fg: #09090b !important;
        --nav-indicator: #18181b !important;
        --color-nav-indicator: #18181b !important;
    }

    html.dark body.layout-demo-showcase .layout-root.layout-sidebar-classic {
        --sidebar-border: #27272a !important;
        --color-sidebar-border: #27272a !important;
        --header-border: #27272a !important;
        --color-header-border: #27272a !important;
        --nav-active-bg: #27272a !important;
        --nav-active-fg: #fafafa !important;
        --nav-indicator: #fafafa !important;
        --color-nav-indicator: #fafafa !important;
    }

    html:is(.dark, :not(.dark)) body.layout-demo-showcase .layout-root.layout-sidebar-classic .vibe-sheet-sidebar {
        border-color: var(--sidebar-border) !important;
    }

    html:not(.dark) body.layout-demo-showcase .layout-root.layout-topbar,
    html.light:not(.dark) body.layout-demo-showcase .layout-root.layout-topbar {
        --sidebar-border: #e4e4e7 !important;
        --color-sidebar-border: #e4e4e7 !important;
        --nav-indicator: #18181b !important;
        --color-nav-indicator: #18181b !important;
    }

    html.dark body.layout-demo-showcase .layout-root.layout-topbar {
        --sidebar-border: #27272a !important;
        --color-sidebar-border: #27272a !important;
        --nav-indicator: #fafafa !important;
        --color-nav-indicator: #fafafa !important;
    }
</style>
@endpush

<x-dynamic-component :component="$componentName" bodyClass="layout-demo-showcase">
    <vibe:seo :title="__('docs/layouts.demo.title') . ' — ' . $style" :description="__('docs/layouts.demo.sample_card_desc')" />

    <div class="mx-auto w-full max-w-5xl space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <vibe:badge variant="primary" class="font-mono">{{ $style }}</vibe:badge>
                    <span class="text-xs text-muted-foreground">{{ __('docs/layouts.demo.subtitle', ['style' => $style]) }}</span>
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-foreground">{{ __('docs/layouts.demo.title') }}</h1>
            </div>

            @unless ($isEmbed)
                <vibe:button href="{{ route('docs.layouts.index') }}" variant="secondary">
                    {{ __('docs/layouts.demo.back_to_docs') }}
                </vibe:button>
            @endunless
        </div>

        <vibe:card class="p-5 space-y-4">
            <p class="text-sm text-muted-foreground">{{ __('docs/layouts.demo.switch_hint') }}</p>
            <div class="flex flex-wrap items-center gap-2">
                @foreach ($catalogLayouts as $item)
                    <vibe:button
                        href="{{ route('docs.layouts.demo', array_filter(['style' => $item['slug'], 'embed' => $isEmbed ? 1 : null])) }}"
                        :variant="$style === $item['slug'] ? 'primary' : 'secondary'"
                    >
                        {{ $item['title'] }}
                    </vibe:button>
                @endforeach
            </div>
        </vibe:card>

        <vibe:card class="p-6 space-y-2">
            <h2 class="text-lg font-semibold text-foreground">{{ __('docs/layouts.demo.sample_card_title') }}</h2>
            <p class="text-sm text-muted-foreground leading-relaxed">
                {{ __('docs/layouts.demo.sample_card_desc') }}
            </p>
            <div class="pt-2 flex flex-wrap gap-2 text-xs font-mono">
                <vibe:badge variant="secondary">.layout-{{ $style }}</vibe:badge>
                @if (!empty($currentLayout['css_file']))
                    <vibe:badge variant="outline">{{ $currentLayout['css_file'] }}</vibe:badge>
                @endif
                @if (!empty($currentLayout['js_file']))
                    <vibe:badge variant="outline">{{ $currentLayout['js_file'] }}</vibe:badge>
                @endif
            </div>
        </vibe:card>
    </div>
</x-dynamic-component>
