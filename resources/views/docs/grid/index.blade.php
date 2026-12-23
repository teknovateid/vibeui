<x-docs.ui.page
    :title="__('docs/grid.title')"
    :description="__('docs/grid.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/grid.title'), 'url' => route('docs.grid.index')],
    ]"
    currentRoute="docs.grid.index"
>
    <x-docs.ui.hero
        :badge="__('docs/grid.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:grid"
        :group="__('docs/grid.group')"
        :title="__('docs/grid.title')"
        :description="__('docs/grid.description')"
        currentRoute="docs.grid.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview vibe:toc:ignore :title="__('docs/grid.hero_preview.title')" :center="false">
        <vibe:preview.code>
<\vibe:grid id="hero-board" :cols="12" gap="4" :persist="true">
    <\vibe:grid.toolbar title="{{ __('docs/grid.hero_preview.toolbar_title') }}" description="{{ __('docs/grid.hero_preview.toolbar_desc') }}" />
    <\vibe:grid.card id="hero-users" title="{{ __('docs/grid.cards.user_stats') }}" :colSpan="4">1,240</\vibe:grid.card>
    <\vibe:grid.card id="hero-orders" title="{{ __('docs/grid.cards.recent_orders') }}" :colSpan="4">#8912</\vibe:grid.card>
    <\vibe:grid.card id="hero-rev" title="{{ __('docs/grid.cards.metric_revenue') }}" :colSpan="4">$48.2K</\vibe:grid.card>
</\vibe:grid>
        </vibe:preview.code>

        <div class="w-full" vibe:toc:ignore>
            <vibe:grid id="hero-board-live" :cols="12" gap="4" :persist="false">
                <vibe:grid.toolbar :title="__('docs/grid.hero_preview.toolbar_title')" :description="__('docs/grid.hero_preview.toolbar_desc')" />
                <vibe:grid.card id="hero-users-l" titleTag="p" :title="__('docs/grid.cards.user_stats')" :colSpan="4">
                    <p class="text-2xl font-bold text-foreground">1,240</p>
                    <p class="text-xs text-muted-foreground mt-1">{{ __('docs/grid.cards.user_stats_desc') }}</p>
                </vibe:grid.card>
                <vibe:grid.card id="hero-orders-l" titleTag="p" :title="__('docs/grid.cards.recent_orders')" :colSpan="4">
                    <p class="text-2xl font-bold text-foreground">#8912</p>
                    <p class="text-xs text-muted-foreground mt-1">{{ __('docs/grid.cards.recent_orders_desc') }}</p>
                </vibe:grid.card>
                <vibe:grid.card id="hero-rev-l" titleTag="p" :title="__('docs/grid.cards.metric_revenue')" :colSpan="4">
                    <p class="text-2xl font-bold text-success">$48.2K</p>
                    <p class="text-xs text-muted-foreground mt-1">{{ __('docs/grid.cards.metric_growth') }}</p>
                </vibe:grid.card>
            </vibe:grid>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/grid.installation.title')"
        :description="__('docs/grid.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/grid.installation.cli_title')"
            code="php artisan vibe:component grid"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/grid.usage.title')"
        :description="__('docs/grid.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/grid.usage.blade_title')">
<\vibe:grid id="dashboard-grid" :cols="12" :persist="true">
    <\vibe:grid.card id="users-card" title="{{ __('docs/grid.usage.card_a') }}" :colSpan="6">...</\vibe:grid.card>
    <\vibe:grid.card id="revenue-card" title="{{ __('docs/grid.usage.card_b') }}" :colSpan="6">...</\vibe:grid.card>
</\vibe:grid>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Interactive Showcase --}}
    <x-docs.ui.section
        id="showcase"
        :title="__('docs/grid.showcase.title')"
        :description="__('docs/grid.showcase.desc')"
        divider
    >
        <vibe:preview vibe:toc:ignore :title="__('docs/grid.showcase.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:grid id="demo-grid-board" :cols="12" gap="4" :persist="true">
    <\vibe:grid.toolbar title="Dashboard Grid" description="Drag or resize cards." />
    <\vibe:grid.card id="stats" title="User Stats" :colSpan="4" :minColSpan="3" :maxColSpan="8">
        <p class="text-xs text-muted-foreground">Resize using the edge handle.</p>
    </\vibe:grid.card>
    <\vibe:grid.card id="orders" title="Recent Orders" :colSpan="4" :minColSpan="3" :maxColSpan="8">
        <p class="text-xs text-muted-foreground">Drag header to reorder.</p>
    </\vibe:grid.card>
    <\vibe:grid.card id="latency" title="Activity Log" :colSpan="4" :minColSpan="3" :maxColSpan="12">
        <p class="text-xs text-muted-foreground">Flexible full-width expansion.</p>
    </\vibe:grid.card>
</\vibe:grid>
            </vibe:preview.code>

            <div class="w-full space-y-3" vibe:toc:ignore>
                <vibe:grid id="demo-grid-showcase-live" :cols="12" gap="4" :persist="true">
                    <vibe:grid.toolbar :title="__('docs/grid.showcase.toolbar_title')" :description="__('docs/grid.showcase.toolbar_desc')" />
                    <vibe:grid.card id="sc-stats" titleTag="p" :title="__('docs/grid.cards.user_stats')" :colSpan="4" :minColSpan="3" :maxColSpan="8">
                        <p class="text-xs text-muted-foreground">{{ __('docs/grid.cards.resize_drag_instruction') }}</p>
                    </vibe:grid.card>
                    <vibe:grid.card id="sc-orders" titleTag="p" :title="__('docs/grid.cards.recent_orders')" :colSpan="4" :minColSpan="3" :maxColSpan="8">
                        <p class="text-xs text-muted-foreground">{{ __('docs/grid.cards.reorder_drag_instruction') }}</p>
                    </vibe:grid.card>
                    <vibe:grid.card id="sc-latency" titleTag="p" :title="__('docs/grid.cards.activity_log')" :colSpan="4" :minColSpan="3" :maxColSpan="12">
                        <p class="text-xs text-muted-foreground">{{ __('docs/grid.cards.resize_flexible_instruction') }}</p>
                    </vibe:grid.card>
                </vibe:grid>
                <p class="text-xs text-muted-foreground">{{ __('docs/grid.showcase.hint') }}</p>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Lock Modes --}}
    <x-docs.ui.section
        id="lock-modes"
        :title="__('docs/grid.lock.title')"
        :description="__('docs/grid.lock.desc')"
        divider
    >
        <vibe:preview vibe:toc:ignore :title="__('docs/grid.lock.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:grid id="lock-demo" :cols="12" :persist="false" dragHandle="visible">
    <\vibe:grid.card id="lock-pos" title="Position Locked" :colSpan="4" :reorderable="false">
        <p class="text-xs text-muted-foreground">Resizable only.</p>
    </\vibe:grid.card>
    <\vibe:grid.card id="lock-size" title="Size Locked" :colSpan="4" :resizable="false">
        <p class="text-xs text-muted-foreground">Reorderable only.</p>
    </\vibe:grid.card>
    <\vibe:grid.card id="lock-both" title="Fully Locked" :colSpan="4" :reorderable="false" :resizable="false">
        <p class="text-xs text-muted-foreground">Fixed position and width.</p>
    </\vibe:grid.card>
</\vibe:grid>
            </vibe:preview.code>

            <div class="w-full" vibe:toc:ignore>
                <vibe:grid id="lock-demo-live" :cols="12" :persist="false" dragHandle="visible">
                    <vibe:grid.card id="lock-pos-l" titleTag="p" :title="__('docs/grid.cards.card_lock_pos')" :colSpan="4" :reorderable="false">
                        <p class="text-xs text-muted-foreground">{{ __('docs/grid.cards.lock_pos_desc') }}</p>
                    </vibe:grid.card>
                    <vibe:grid.card id="lock-size-l" titleTag="p" :title="__('docs/grid.cards.card_lock_size')" :colSpan="4" :resizable="false">
                        <p class="text-xs text-muted-foreground">{{ __('docs/grid.cards.lock_size_desc') }}</p>
                    </vibe:grid.card>
                    <vibe:grid.card id="lock-both-l" titleTag="p" :title="__('docs/grid.cards.card_lock_both')" :colSpan="4" :reorderable="false" :resizable="false">
                        <p class="text-xs text-muted-foreground">{{ __('docs/grid.cards.lock_both_desc') }}</p>
                    </vibe:grid.card>
                </vibe:grid>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Empty State (<vibe:grid.empty>) --}}
    <x-docs.ui.section
        id="empty-state"
        :title="__('docs/grid.empty.title')"
        :description="__('docs/grid.empty.desc')"
        divider
    >
        <vibe:preview vibe:toc:ignore :title="__('docs/grid.empty.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:grid id="empty-board" :cols="12" gap="4" :persist="false">
    <\vibe:grid.toolbar title="{{ __('docs/grid.empty.toolbar_title') }}" :showReset="false" />
    <\vibe:grid.empty
        title="{{ __('docs/grid.empty.empty_title') }}"
        description="{{ __('docs/grid.empty.empty_desc') }}"
    >
        <x-slot:actions>
            <\vibe:button variant="secondary">{{ __('docs/grid.empty.action') }}</\vibe:button>
        </x-slot:actions>
    </\vibe:grid.empty>
</\vibe:grid>
            </vibe:preview.code>

            <div class="w-full" vibe:toc:ignore>
                <vibe:grid id="empty-board-live" :cols="12" gap="4" :persist="false">
                    <vibe:grid.toolbar :title="__('docs/grid.empty.toolbar_title')" :showReset="false" />
                    <vibe:grid.empty
                        titleTag="p"
                        :title="__('docs/grid.empty.empty_title')"
                        :description="__('docs/grid.empty.empty_desc')"
                    >
                        <x-slot:actions>
                            <vibe:button variant="secondary">{{ __('docs/grid.empty.action') }}</vibe:button>
                        </x-slot:actions>
                    </vibe:grid.empty>
                </vibe:grid>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/grid.api.title')"
        :description="__('docs/grid.api.desc')"
    >
        <div class="space-y-8">
            <div class="space-y-3">
                <h3 id="api-grid-props" class="text-base font-semibold text-foreground">{{ __('docs/grid.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/grid.api.main_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-grid-card-props" class="text-base font-semibold text-foreground">{{ __('docs/grid.api.card_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/grid.api.card_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-grid-toolbar-props" class="text-base font-semibold text-foreground">{{ __('docs/grid.api.toolbar_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/grid.api.toolbar_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-grid-empty-props" class="text-base font-semibold text-foreground">{{ __('docs/grid.api.empty_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/grid.api.empty_props')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
