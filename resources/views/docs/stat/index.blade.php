<x-docs.ui.page
    :title="__('docs/stat.title')"
    :description="__('docs/stat.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/stat.title'), 'url' => route('docs.stat.index')],
    ]"
    currentRoute="docs.stat.index"
>
    <x-docs.ui.hero
        :badge="__('docs/stat.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:stat"
        :group="__('docs/stat.group')"
        :title="__('docs/stat.title')"
        :description="__('docs/stat.description')"
        currentRoute="docs.stat.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/stat.hero_preview.title')">
        <vibe:preview.code>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <\vibe:stat :label="__('docs/stat.hero_preview.revenue_label')" :value="__('docs/stat.hero_preview.revenue_value')" :change="__('docs/stat.hero_preview.revenue_change')" trend="up" :description="__('docs/stat.hero_preview.revenue_desc')" />
    <\vibe:stat :label="__('docs/stat.hero_preview.churn_label')" :value="__('docs/stat.hero_preview.churn_value')" :change="__('docs/stat.hero_preview.churn_change')" trend="down" :description="__('docs/stat.hero_preview.churn_desc')" />
    <\vibe:stat :label="__('docs/stat.hero_preview.latency_label')" :value="__('docs/stat.hero_preview.latency_value')" :change="__('docs/stat.hero_preview.latency_change')" trend="neutral" :description="__('docs/stat.hero_preview.latency_desc')" />
</div>
        </vibe:preview.code>
        <div class="w-full grid grid-cols-1 md:grid-cols-3 gap-4">
            <vibe:stat :label="__('docs/stat.hero_preview.revenue_label')" :value="__('docs/stat.hero_preview.revenue_value')" :change="__('docs/stat.hero_preview.revenue_change')" trend="up" :description="__('docs/stat.hero_preview.revenue_desc')" />
            <vibe:stat :label="__('docs/stat.hero_preview.churn_label')" :value="__('docs/stat.hero_preview.churn_value')" :change="__('docs/stat.hero_preview.churn_change')" trend="down" :description="__('docs/stat.hero_preview.churn_desc')" />
            <vibe:stat :label="__('docs/stat.hero_preview.latency_label')" :value="__('docs/stat.hero_preview.latency_value')" :change="__('docs/stat.hero_preview.latency_change')" trend="neutral" :description="__('docs/stat.hero_preview.latency_desc')" />
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/stat.installation.title')"
        :description="__('docs/stat.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/stat.installation.cli_title')"
            code="php artisan vibe:component stat"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/stat.usage.title')"
        :description="__('docs/stat.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/stat.usage.blade_title')">
<\vibe:stat
    label="{{ __('docs/stat.usage.active_users') }}"
    value="12,840"
    change="+9.4%"
    trend="up"
    description="{{ __('docs/stat.usage.vs_last_week') }}"
/>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Variants --}}
    <x-docs.ui.section
        id="variants"
        :title="__('docs/stat.variants.title')"
        :description="__('docs/stat.variants.desc')"
        divider
    >
        <vibe:preview :title="__('docs/stat.variants.preview_title')">
            <vibe:preview.code>
<\vibe:stat variant="default" label="{{ __('docs/stat.variants.orders_label') }}" value="1,248" change="+6.1%" trend="up" />
<\vibe:stat variant="outline" label="{{ __('docs/stat.variants.outline_label') }}" value="4.6%" change="+0.8%" trend="up" />
<\vibe:stat variant="flat" label="{{ __('docs/stat.variants.flat_label') }}" value="98.2%" trend="neutral" :description="__('docs/stat.variants.footer_note')" />
<\vibe:stat variant="elevated" label="{{ __('docs/stat.variants.elevated_label') }}" value="72" change="+4" trend="up" />
            </vibe:preview.code>
            <div class="w-full grid grid-cols-1 sm:grid-cols-2 gap-4">
                <vibe:stat variant="default" :label="__('docs/stat.variants.orders_label')" value="1,248" change="+6.1%" trend="up" />
                <vibe:stat variant="outline" :label="__('docs/stat.variants.outline_label')" value="4.6%" change="+0.8%" trend="up" />
                <vibe:stat variant="flat" :label="__('docs/stat.variants.flat_label')" value="98.2%" trend="neutral" :description="__('docs/stat.variants.footer_note')" />
                <vibe:stat variant="elevated" :label="__('docs/stat.variants.elevated_label')" value="72" change="+4" trend="up" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Trends, Icons & Clickable Links --}}
    <x-docs.ui.section
        id="trends-links"
        :title="__('docs/stat.trends_links.title')"
        :description="__('docs/stat.trends_links.desc')"
        divider
    >
        <vibe:preview :title="__('docs/stat.trends_links.preview_title')">
            <vibe:preview.code>
<\vibe:stat
    :label="__('docs/stat.trends_links.api_label')"
    value="2.4M"
    change="+18%"
    trend="up"
    :description="__('docs/stat.trends_links.api_desc')"
    href="{{ route('docs.chart.index') }}"
>
    <x-slot:icon>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 12h4l3-9 4 18 3-9h4" /></svg>
    </x-slot:icon>
</\vibe:stat>

<\vibe:stat
    :label="__('docs/stat.trends_links.quota_label')"
    value="390 GB"
    :change="__('docs/stat.trends_links.quota_change')"
    trend="down"
>
    <div class="h-1.5 w-full rounded-full bg-muted overflow-hidden">
        <div class="h-full w-3/4 rounded-full bg-primary"></div>
    </div>
</\vibe:stat>
            </vibe:preview.code>
            <div class="w-full grid grid-cols-1 md:grid-cols-2 gap-4">
                <vibe:stat
                    :label="__('docs/stat.trends_links.api_label')"
                    value="2.4M"
                    change="+18%"
                    trend="up"
                    :description="__('docs/stat.trends_links.api_desc')"
                    :href="route('docs.chart.index')"
                >
                    <x-slot:icon>
                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h4l3-9 4 18 3-9h4" /></svg>
                    </x-slot:icon>
                </vibe:stat>
                <vibe:stat
                    :label="__('docs/stat.trends_links.quota_label')"
                    value="390 GB"
                    :change="__('docs/stat.trends_links.quota_change')"
                    trend="down"
                >
                    <div class="h-1.5 w-full rounded-full bg-muted overflow-hidden">
                        <div class="h-full w-3/4 rounded-full bg-primary"></div>
                    </div>
                </vibe:stat>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Sparkline Charts --}}
    <x-docs.ui.section
        id="chart"
        :title="__('docs/stat.chart.title')"
        :description="__('docs/stat.chart.desc')"
        divider
    >
        <vibe:preview :title="__('docs/stat.chart.preview_title')">
            <vibe:preview.code>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <\vibe:stat
        :label="__('docs/stat.chart.area_label')"
        :value="__('docs/stat.chart.area_value')"
        change="+14.2%"
        trend="up"
        :description="__('docs/stat.chart.area_desc')"
        :chart="[18, 26, 22, 31, 35, 33, 48, 52, 49, 64]"
        chartType="area"
    />
    <\vibe:stat
        :label="__('docs/stat.chart.line_label')"
        :value="__('docs/stat.chart.line_value')"
        change="-6.4%"
        trend="down"
        :description="__('docs/stat.chart.line_desc')"
        :chart="[62, 58, 54, 49, 53, 46, 44, 41, 39, 38]"
        chartType="line"
    />
    <\vibe:stat
        :label="__('docs/stat.chart.bar_label')"
        :value="__('docs/stat.chart.bar_value')"
        change="+9.8%"
        trend="up"
        :description="__('docs/stat.chart.bar_desc')"
        :chart="[120, 148, 132, 165, 190, 174, 212, 238, 221, 264]"
        chartType="bar"
        chartColor="primary"
    />
</div>
            </vibe:preview.code>
            <div class="w-full grid grid-cols-1 md:grid-cols-3 gap-4">
                <vibe:stat
                    :label="__('docs/stat.chart.area_label')"
                    :value="__('docs/stat.chart.area_value')"
                    change="+14.2%"
                    trend="up"
                    :description="__('docs/stat.chart.area_desc')"
                    :chart="[18, 26, 22, 31, 35, 33, 48, 52, 49, 64]"
                    chartType="area"
                />
                <vibe:stat
                    :label="__('docs/stat.chart.line_label')"
                    :value="__('docs/stat.chart.line_value')"
                    change="-6.4%"
                    trend="down"
                    :description="__('docs/stat.chart.line_desc')"
                    :chart="[62, 58, 54, 49, 53, 46, 44, 41, 39, 38]"
                    chartType="line"
                />
                <vibe:stat
                    :label="__('docs/stat.chart.bar_label')"
                    :value="__('docs/stat.chart.bar_value')"
                    change="+9.8%"
                    trend="up"
                    :description="__('docs/stat.chart.bar_desc')"
                    :chart="[120, 148, 132, 165, 190, 174, 212, 238, 221, 264]"
                    chartType="bar"
                    chartColor="primary"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/stat.api.title')"
        :description="__('docs/stat.api.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-stat" class="text-base font-semibold text-foreground">{{ __('docs/stat.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/stat.api.main_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-slots" class="text-base font-semibold text-foreground">{{ __('docs/stat.api.slots_title') }}</h3>
                <x-docs.ui.props-table mode="slots" :items="__('docs/stat.api.slots')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
