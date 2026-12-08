@php
    $reactCatalog = \App\Support\DocsCatalog::react();
    $pillars = trans('docs/react.pages.overview.pillars');
@endphp

<x-docs.ui.page
    :title="__('docs/react.pages.overview.title')"
    :description="__('docs/react.pages.overview.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/react.pages.group'), 'url' => route('docs.react.index')],
    ]"
    currentRoute="docs.react.index"
>
    <x-docs.ui.hero
        :badge="__('docs/react.pages.badge')"
        :group="__('docs/react.pages.group')"
        :title="__('docs/react.pages.overview.title')"
        :description="__('docs/react.pages.overview.description')"
    >
        <div class="flex flex-wrap items-center gap-2 pt-1">
            <vibe:button :href="route('docs.react.installation')" variant="primary" size="sm">
                {{ __('docs/react.pages.overview.cta_install') }}
            </vibe:button>
            <vibe:button :href="route('docs.index')" :navigate="false" variant="secondary" size="sm">
                {{ __('docs/react.pages.overview.cta_livewire') }}
            </vibe:button>
        </div>
    </x-docs.ui.hero>

    <x-docs.ui.callout
        variant="info"
        :title="__('docs/react.pages.overview.callout_title')"
    >
        {{ __('docs/react.pages.overview.callout_body') }}
    </x-docs.ui.callout>

    <x-docs.ui.section
        id="react-pillars"
        :title="__('docs/react.pages.overview.pillars_title')"
    >
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach ($pillars as $pillar)
                <vibe:card class="h-full">
                    <vibe:card.header>
                        <vibe:card.title class="text-base">{{ $pillar['title'] }}</vibe:card.title>
                    </vibe:card.header>
                    <vibe:card.content>
                        <p class="text-xs text-muted-foreground leading-relaxed">{{ $pillar['desc'] }}</p>
                    </vibe:card.content>
                </vibe:card>
            @endforeach
        </div>
    </x-docs.ui.section>

    <x-docs.ui.section
        id="react-catalog"
        :title="__('docs/react.pages.overview.catalog_title')"
        divider
    >
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach ($reactCatalog as $item)
                @continue($item['route'] === 'docs.react.index')
                <a
                    href="{{ route($item['route']) }}"
                    wire:navigate
                    class="group rounded-xl border border-border bg-card p-4 transition-all hover:border-primary/50 hover:shadow-xs flex flex-col justify-between gap-2"
                >
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-semibold text-foreground group-hover:text-primary transition-colors">
                            {{ __($item['label_key']) }}
                        </span>
                        @if (!empty($item['tag']))
                            <vibe:badge variant="outline" size="xs" class="font-mono">{{ $item['tag'] }}</vibe:badge>
                        @endif
                    </div>
                    <p class="text-xs text-muted-foreground leading-relaxed">
                        {{ __($item['desc_key']) }}
                    </p>
                </a>
            @endforeach
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
