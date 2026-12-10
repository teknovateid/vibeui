@php
    $catalogItems = collect(\App\Support\DocsCatalog::all())
        ->reject(fn (array $item): bool => $item['route'] === 'docs.index')
        ->map(fn (array $item): array => [
            'route' => $item['route'],
            'url' => route($item['route'], $item['params'] ?? []),
            'title' => __($item['label_key']),
            'desc' => isset($item['desc_key']) ? __($item['desc_key']) : '',
            'group' => $item['group'],
            'tag' => $item['tag'] ?? '',
        ])
        ->values();
@endphp

<x-docs.ui.page
    :title="__('docs/index.title')"
    :description="__('docs/index.description')"
    :breadcrumbs="[
        ['name' => __('docs/index.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/index.breadcrumbs.docs'), 'url' => route('docs.index')],
    ]"
    currentRoute="docs.index"
>
    <x-docs.ui.hero
        :badge="__('docs/index.badge')"
        badgeVariant="primary"
        secondaryBadge="Blade + Livewire 3"
        :group="__('docs/index.group')"
        :title="__('docs/index.hero_title')"
        :description="__('docs/index.hero_desc')"
        currentRoute="docs.index"
    >
        <div class="flex flex-wrap items-center gap-2.5 pt-1">
            <vibe:button href="{{ route('docs.instalation.index') }}" variant="primary">
                {{ __('docs/index.actions.start_installing') }}
            </vibe:button>
            <vibe:button href="{{ route('docs.typography.index') }}" variant="secondary">
                {{ __('docs/index.actions.explore_typography') }}
            </vibe:button>
            <vibe:button type="button" variant="ghost" @click="$dispatch('open-modal', 'global-search-modal')">
                <span>{{ __('docs/index.actions.quick_search') }}</span>
                <kbd class="vibe-kbd ml-1">Ctrl+K</kbd>
            </vibe:button>
        </div>
    </x-docs.ui.hero>

    {{-- 1. Quick Start --}}
    <x-docs.ui.section
        :id="__('docs/index.quick_start.id')"
        :title="__('docs/index.quick_start.title')"
        :description="__('docs/index.quick_start.desc')"
        divider
    >
        <div class="space-y-4">
            @foreach (__('docs/index.quick_start.steps') as $step)
                <vibe:card class="p-5 space-y-3">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-primary/10 text-primary font-mono text-[11px] font-bold">
                            {{ $step['step'] }}
                        </span>
                        <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ $step['title'] }}</h3>
                    </div>
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline($step['desc']) !!}</p>
                    <vibe:highlight language="bash" :title="$step['step'] . ' — ' . $step['title']" :code="$step['code']" />
                </vibe:card>
            @endforeach
        </div>
    </x-docs.ui.section>

    {{-- 2. Design & Architecture Foundations --}}
    <x-docs.ui.section
        :id="__('docs/index.foundations.id')"
        :title="__('docs/index.foundations.title')"
        :description="__('docs/index.foundations.desc')"
        divider
    >
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach (__('docs/index.foundations.cards') as $card)
                <a href="{{ route($card['route']) }}" wire:navigate class="group block rounded-xl border border-border bg-card p-5 space-y-2.5 transition-colors hover:border-primary/50 hover:bg-muted/30 focus-visible:outline-2 focus-visible:outline-ring">
                    <div class="flex items-center justify-between gap-2">
                        <vibe:badge variant="secondary" class="rounded-full">{{ $card['badge'] }}</vibe:badge>
                        <svg class="size-4 text-muted-foreground transition-transform group-hover:translate-x-0.5 group-hover:text-primary" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </div>
                    <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground group-hover:text-primary transition-colors">{{ $card['title'] }}</h3>
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline($card['desc']) !!}</p>
                </a>
            @endforeach
        </div>
    </x-docs.ui.section>

    {{-- 3. Component Catalog --}}
    <x-docs.ui.section
        :id="__('docs/index.catalog.id')"
        :title="__('docs/index.catalog.title')"
        :description="__('docs/index.catalog.desc')"
        divider
    >
        <div
            class="space-y-6"
            x-data="{
                query: '',
                group: 'all',
                items: {{ \Illuminate\Support\Js::from($catalogItems) }},
                emptyTemplate: {{ \Illuminate\Support\Js::from(__('docs/index.catalog.empty')) }},
                get filtered() {
                    const q = this.query.trim().toLowerCase();
                    return this.items.filter(item => {
                        if (this.group !== 'all' && item.group !== this.group) return false;
                        if (!q) return true;
                        return item.title.toLowerCase().includes(q)
                            || item.desc.toLowerCase().includes(q)
                            || item.tag.toLowerCase().includes(q);
                    });
                }
            }"
        >
            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                <div class="w-full sm:max-w-sm">
                    <vibe:input
                        x-model.debounce.120ms="query"
                        :placeholder="__('docs/index.catalog.filter_placeholder')"
                    />
                </div>
                <vibe:button.group variant="ghost" class="flex-wrap gap-1.5 p-0" :aria-label="__('docs/index.catalog.categories_aria')">
                    <vibe:button
                        size="xs"
                        variant="secondary"
                        :x-data="false"
                        @click="group = 'all'"
                        x-bind:aria-pressed="group === 'all'"
                        x-bind:class="group === 'all' ? 'border-primary! bg-primary/10! text-primary!' : ''"
                    >
                        {{ __('docs/index.catalog.all_label') }} ({{ $catalogItems->count() }})
                    </vibe:button>
                    @foreach (__('docs/index.catalog.groups') as $groupKey => $groupLabel)
                        <vibe:button
                            size="xs"
                            variant="secondary"
                            :x-data="false"
                            @click="group = '{{ $groupKey }}'"
                            x-bind:aria-pressed="group === '{{ $groupKey }}'"
                            x-bind:class="group === '{{ $groupKey }}' ? 'border-primary! bg-primary/10! text-primary!' : ''"
                        >
                            {{ $groupLabel }}
                        </vibe:button>
                    @endforeach
                </vibe:button.group>
            </div>

            <div x-show="filtered.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                <template x-for="item in filtered" :key="item.route + '-' + item.title">
                    <a
                        :href="item.url"
                        wire:navigate
                        class="group flex flex-col justify-between gap-2 rounded-xl border border-border bg-card p-4 transition-colors hover:border-primary/50 hover:bg-muted/30 focus-visible:outline-2 focus-visible:outline-ring"
                    >
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-sm font-semibold text-foreground group-hover:text-primary transition-colors truncate" x-text="item.title"></span>
                                <span class="shrink-0 font-mono text-[10px] px-1.5 py-0.5 rounded bg-muted text-muted-foreground border border-border/60" x-text="item.tag" x-show="item.tag"></span>
                            </div>
                            <p class="text-xs text-muted-foreground leading-relaxed line-clamp-2" x-text="item.desc"></p>
                        </div>
                    </a>
                </template>
            </div>

            <div x-show="filtered.length === 0" style="display: none;">
                <x-docs.ui.callout variant="default">
                    <span x-text="emptyTemplate.replace(':query', query)"></span>
                </x-docs.ui.callout>
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
