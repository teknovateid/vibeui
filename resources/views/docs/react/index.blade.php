<x-docs.ui.page
    :title="__('docs/react.pages.overview.title')"
    :description="__('docs/react.pages.overview.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.home'), 'url' => '/'],
        ['name' => __('docs/common.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/react.pages.overview.title'), 'url' => route('docs.react.index')],
    ]"
    currentRoute="docs.react.index"
>
    <x-docs.ui.hero
        :badge="__('docs/react.pages.badge')"
        badgeVariant="primary"
        secondaryBadge="vibeui"
        :group="__('docs/react.pages.group')"
        :title="__('docs/react.pages.overview.title')"
        :description="__('docs/react.pages.overview.description')"
        currentRoute="docs.react.index"
    >
        <div class="flex flex-wrap gap-2.5 pt-2">
            <vibe:button href="{{ route('docs.react.installation') }}" variant="primary">
                {{ __('docs/react.pages.overview.cta_install') }}
            </vibe:button>
            <vibe:button href="{{ route('docs.react.ai') }}" variant="secondary">
                {{ __('docs/react.pages.overview.cta_ai') }}
            </vibe:button>
            <vibe:button href="{{ route('docs.index') }}" variant="secondary" :navigate="false">
                {{ __('docs/react.pages.overview.cta_blade') }}
            </vibe:button>
        </div>
    </x-docs.ui.hero>

    <x-docs.ui.callout variant="info" :title="__('docs/react.pages.overview.callout_title')">
        {!! \App\Support\DocsText::inline(__('docs/react.pages.overview.callout_body')) !!}
    </x-docs.ui.callout>

    <x-docs.ui.section
        id="quick-start"
        :title="__('docs/react.pages.overview.quick_start_title')"
        :description="__('docs/react.pages.overview.quick_start_desc')"
        divider
    >
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <vibe:highlight
                language="bash"
                :title="__('docs/react.pages.overview.install_tab_npm')"
                code="npm install vibeui clsx tailwind-merge"
            />
            <vibe:highlight
                language="bash"
                :title="__('docs/react.pages.overview.install_tab_cli')"
                :code='"npx vibeui init\nnpx vibeui add button input modal table toast"'
            />
        </div>
    </x-docs.ui.section>

    <x-docs.ui.section
        id="pillars"
        :title="__('docs/react.pages.overview.pillars_title')"
        divider
    >
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach (__('docs/react.pages.overview.pillars') as $pillar)
                <vibe:card variant="default">
                    <vibe:card.header>
                        <vibe:card.title class="text-base">{{ $pillar['title'] }}</vibe:card.title>
                    </vibe:card.header>
                    <vibe:card.content class="text-sm text-muted-foreground leading-relaxed">
                        {!! \App\Support\DocsText::inline($pillar['desc']) !!}
                    </vibe:card.content>
                </vibe:card>
            @endforeach
        </div>
    </x-docs.ui.section>

    <x-docs.ui.section
        id="foundations"
        :title="__('docs/react.pages.overview.foundations_title')"
        :description="__('docs/react.pages.overview.foundations_desc')"
        divider
    >
        @php
            $guideRoutes = collect(\App\Support\DocsCatalog::grouped('react')['get_started'] ?? [])
                ->reject(fn ($item) => $item['route'] === 'docs.react.index')
                ->values();
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach ($guideRoutes as $item)
                <a
                    href="{{ route($item['route']) }}"
                    wire:navigate
                    class="group flex flex-col justify-between gap-2 rounded-xl border border-border bg-card p-4 transition-colors hover:border-primary/50 hover:bg-muted/30"
                >
                    <div class="flex items-start justify-between gap-2">
                        <span class="font-semibold text-sm text-foreground group-hover:text-primary transition-colors">
                            {{ __($item['label_key']) }}
                        </span>
                        <vibe:badge variant="secondary" class="rounded-full font-mono">{{ $item['tag'] }}</vibe:badge>
                    </div>
                    <p class="text-xs text-muted-foreground leading-relaxed">{{ __($item['desc_key']) }}</p>
                </a>
            @endforeach
        </div>
    </x-docs.ui.section>

    <x-docs.ui.section
        id="catalog"
        :title="__('docs/react.pages.overview.catalog_title')"
        :description="__('docs/react.pages.overview.catalog_desc')"
        divider
    >
        @php
            $grouped = \App\Support\DocsCatalog::grouped('react');
            $groupsMeta = [
                'forms' => __('docs/react.groups.forms'),
                'actions' => __('docs/react.groups.actions'),
                'data_nav' => __('docs/react.groups.data_nav'),
            ];
        @endphp
        <div x-data="{ q: '' }" class="space-y-8">
            <div class="max-w-md">
                <vibe:input
                    x-model="q"
                    type="search"
                    placeholder="{{ __('docs/react.pages.overview.search_placeholder') }}"
                />
            </div>

            @foreach ($groupsMeta as $groupKey => $groupLabel)
                @php $items = $grouped[$groupKey] ?? []; @endphp
                <div class="space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-sm font-semibold text-foreground uppercase tracking-wider">{{ $groupLabel }}</h3>
                        <vibe:badge variant="outline" class="rounded-full font-mono">{{ count($items) }}</vibe:badge>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach ($items as $item)
                            @php
                                $itemLabel = __($item['label_key']);
                                $itemDesc = __($item['desc_key']);
                                $needle = strtolower($itemLabel . ' ' . $item['tag'] . ' ' . $itemDesc);
                            @endphp
                            <a
                                href="{{ route($item['route']) }}"
                                wire:navigate
                                x-show="!q.trim() || @js($needle).includes(q.trim().toLowerCase())"
                                class="group flex flex-col justify-between gap-1.5 rounded-xl border border-border bg-card p-4 transition-colors hover:border-primary/50 hover:bg-muted/30"
                            >
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-medium text-sm text-foreground group-hover:text-primary transition-colors">{{ $itemLabel }}</span>
                                    <vibe:badge variant="outline" class="rounded-full font-mono">{{ $item['tag'] }}</vibe:badge>
                                </div>
                                <p class="text-xs text-muted-foreground line-clamp-2">{{ $itemDesc }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
