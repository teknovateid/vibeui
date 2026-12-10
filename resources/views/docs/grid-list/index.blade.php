<x-docs.ui.page
    :title="__('docs/grid-list.title')"
    :description="__('docs/grid-list.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/grid-list.title'), 'url' => route('docs.grid-list.index')],
    ]"
    currentRoute="docs.grid-list.index"
>
    <x-docs.ui.hero
        :badge="__('docs/grid-list.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:grid-list"
        :group="__('docs/grid-list.group')"
        :title="__('docs/grid-list.title')"
        :description="__('docs/grid-list.description')"
        currentRoute="docs.grid-list.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/grid-list.hero_preview.title')" :center="false">
        <vibe:preview.code>
<\vibe:grid-list id="hero-clusters" title="{{ __('docs/grid-list.hero_preview.header_title') }}" badge="{{ __('docs/grid-list.hero_preview.badge') }}" defaultLayout="grid">
    <\vibe:grid-list.card title="{{ __('docs/grid-list.hero_preview.c1_title') }}" description="{{ __('docs/grid-list.hero_preview.c1_desc') }}" />
    <\vibe:grid-list.card title="{{ __('docs/grid-list.hero_preview.c2_title') }}" description="{{ __('docs/grid-list.hero_preview.c2_desc') }}" />
    <\vibe:grid-list.card title="{{ __('docs/grid-list.hero_preview.c3_title') }}" description="{{ __('docs/grid-list.hero_preview.c3_desc') }}" />
</\vibe:grid-list>
        </vibe:preview.code>

        <div class="w-full">
            <vibe:grid-list id="hero-clusters-live" :title="__('docs/grid-list.hero_preview.header_title')" :badge="__('docs/grid-list.hero_preview.badge')" defaultLayout="grid">
                <vibe:grid-list.card titleTag="p" :title="__('docs/grid-list.hero_preview.c1_title')" :description="__('docs/grid-list.hero_preview.c1_desc')" />
                <vibe:grid-list.card titleTag="p" :title="__('docs/grid-list.hero_preview.c2_title')" :description="__('docs/grid-list.hero_preview.c2_desc')" />
                <vibe:grid-list.card titleTag="p" :title="__('docs/grid-list.hero_preview.c3_title')" :description="__('docs/grid-list.hero_preview.c3_desc')" />
            </vibe:grid-list>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/grid-list.installation.title')"
        :description="__('docs/grid-list.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/grid-list.installation.cli_title')"
            code="php artisan vibe:component grid-list"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/grid-list.usage.title')"
        :description="__('docs/grid-list.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/grid-list.usage.blade_title')">
<\vibe:grid-list id="catalog-items">
    <\vibe:grid-list.card title="{{ __('docs/grid-list.usage.item_a') }}" description="{{ __('docs/grid-list.usage.item_a_desc') }}" />
    <\vibe:grid-list.card title="{{ __('docs/grid-list.usage.item_b') }}" description="{{ __('docs/grid-list.usage.item_b_desc') }}" />
</\vibe:grid-list>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Basic Grid/List Toggle --}}
    <x-docs.ui.section
        id="basic-usage"
        :title="__('docs/grid-list.basic_usage.title')"
        :description="__('docs/grid-list.basic_usage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/grid-list.basic_usage.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:grid-list id="basic-repos" defaultLayout="list">
    <\vibe:grid-list.card title="Repository #1" description="{{ __('docs/grid-list.basic_usage.item_desc') }}" />
    <\vibe:grid-list.card title="Repository #2" description="{{ __('docs/grid-list.basic_usage.item_desc') }}" />
    <\vibe:grid-list.card title="Repository #3" description="{{ __('docs/grid-list.basic_usage.item_desc') }}" />
</\vibe:grid-list>
            </vibe:preview.code>

            <div class="w-full">
                <vibe:grid-list id="basic-repos-live" defaultLayout="list">
                    @foreach (range(1, 3) as $n)
                        <vibe:grid-list.card
                            titleTag="p"
                            :title="__('docs/grid-list.basic_usage.item_title') . $n"
                            :description="__('docs/grid-list.basic_usage.item_desc')"
                        />
                    @endforeach
                </vibe:grid-list>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Header & Actions Slots --}}
    <x-docs.ui.section
        id="header-slots"
        :title="__('docs/grid-list.header_slot.title')"
        :description="__('docs/grid-list.header_slot.desc')"
        divider
    >
        <vibe:preview :title="__('docs/grid-list.header_slot.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:grid-list id="header-slot-demo" defaultLayout="grid">
    <x-slot:header>
        <div class="flex items-center gap-3 w-full max-w-sm">
            <\vibe:input placeholder="{{ __('docs/grid-list.header_slot.search_placeholder') }}" clearable />
            <\vibe:badge variant="secondary">{{ __('docs/grid-list.header_slot.count_badge') }}</\vibe:badge>
        </div>
    </x-slot:header>
    <x-slot:actions>
        <\vibe:button variant="secondary">{{ __('docs/grid-list.header_slot.export_btn') }}</\vibe:button>
    </x-slot:actions>
    <\vibe:grid-list.card title="Node Alpha" />
    <\vibe:grid-list.card title="Node Beta" />
</\vibe:grid-list>
            </vibe:preview.code>

            <div class="w-full" x-data="{ query: '' }">
                <vibe:grid-list id="header-slot-demo-live" defaultLayout="grid">
                    <x-slot:header>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <vibe:input x-model="query" :placeholder="__('docs/grid-list.header_slot.search_placeholder')" class="w-56" clearable />
                            <vibe:badge variant="secondary">{{ __('docs/grid-list.header_slot.count_badge') }}</vibe:badge>
                        </div>
                    </x-slot:header>
                    <x-slot:actions>
                        <vibe:button variant="secondary">{{ __('docs/grid-list.header_slot.export_btn') }}</vibe:button>
                    </x-slot:actions>

                    @foreach (['Node Alpha (sgp-1)', 'Node Beta (jkt-2)', 'Node Gamma (nrt-1)', 'Node Delta (fra-3)'] as $node)
                        <div x-show="!query || @js(strtolower($node)).includes(query.toLowerCase())">
                            <vibe:grid-list.card titleTag="p" :title="$node" :description="__('docs/grid-list.basic_usage.item_desc')" />
                        </div>
                    @endforeach
                </vibe:grid-list>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Rich Cards & Empty State --}}
    <x-docs.ui.section
        id="rich-cards"
        :title="__('docs/grid-list.rich_cards.title')"
        :description="__('docs/grid-list.rich_cards.desc')"
        divider
    >
        <vibe:preview :title="__('docs/grid-list.rich_cards.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:grid-list id="inventory-cards" defaultLayout="grid" :showSwitcher="false">
    <\vibe:grid-list.card title="worker-prod-01" description="Ubuntu 24.04 LTS">
        <x-slot:actions><\vibe:badge variant="success">{{ __('docs/grid-list.rich_cards.status_active') }}</\vibe:badge></x-slot:actions>
        <x-slot:footer>
            <\vibe:button variant="secondary">{{ __('docs/grid-list.rich_cards.view_details') }}</\vibe:button>
        </x-slot:footer>
    </\vibe:grid-list.card>
</\vibe:grid-list>

<\vibe:grid-list.empty
    title="{{ __('docs/grid-list.rich_cards.empty_title') }}"
    description="{{ __('docs/grid-list.rich_cards.empty_desc') }}"
/>
            </vibe:preview.code>

            <div class="w-full space-y-6">
                <vibe:grid-list id="inventory-cards-live" defaultLayout="grid">
                    <vibe:grid-list.card titleTag="p" title="worker-prod-01" description="Ubuntu 24.04 • 8 vCPU • 16 GB">
                        <x-slot:actions><vibe:badge variant="success">{{ __('docs/grid-list.rich_cards.status_active') }}</vibe:badge></x-slot:actions>
                        <x-slot:footer>
                            <div class="flex justify-end"><vibe:button variant="secondary" size="xs">{{ __('docs/grid-list.rich_cards.view_details') }}</vibe:button></div>
                        </x-slot:footer>
                    </vibe:grid-list.card>
                    <vibe:grid-list.card titleTag="p" title="worker-edge-02" description="Debian 12 • 4 vCPU • 8 GB">
                        <x-slot:actions><vibe:badge variant="warning">{{ __('docs/grid-list.rich_cards.status_maintenance') }}</vibe:badge></x-slot:actions>
                        <x-slot:footer>
                            <div class="flex justify-end"><vibe:button variant="secondary" size="xs">{{ __('docs/grid-list.rich_cards.view_details') }}</vibe:button></div>
                        </x-slot:footer>
                    </vibe:grid-list.card>
                </vibe:grid-list>

                <vibe:grid-list.empty
                    :title="__('docs/grid-list.rich_cards.empty_title')"
                    :description="__('docs/grid-list.rich_cards.empty_desc')"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/grid-list.api.title')"
        :description="__('docs/grid-list.api.desc')"
    >
        <div class="space-y-8">
            <div class="space-y-3">
                <h3 id="api-grid-list-props" class="text-base font-semibold text-foreground">{{ __('docs/grid-list.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/grid-list.api.main_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-grid-list-card-props" class="text-base font-semibold text-foreground">{{ __('docs/grid-list.api.card_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/grid-list.api.card_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-grid-list-empty-props" class="text-base font-semibold text-foreground">{{ __('docs/grid-list.api.empty_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/grid-list.api.empty_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-grid-list-slots" class="text-base font-semibold text-foreground">{{ __('docs/grid-list.api.slots_title') }}</h3>
                <x-docs.ui.props-table mode="slots" :items="__('docs/grid-list.api.slots')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
