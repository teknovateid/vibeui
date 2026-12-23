<x-docs.ui.page
    :title="__('docs/nav.title')"
    :description="__('docs/nav.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/nav.title'), 'url' => route('docs.nav.index')],
    ]"
    currentRoute="docs.nav.index"
>
    <x-docs.ui.hero
        :badge="__('docs/nav.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:nav"
        :group="__('docs/nav.group')"
        :title="__('docs/nav.title')"
        :description="__('docs/nav.description')"
        currentRoute="docs.nav.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/nav.hero_preview.title')">
        <vibe:preview.code>
<\vibe:nav id="hero-nav" variant="sidebar" class="w-64">
    <\vibe:nav.item href="#" :active="true">{{ __('docs/nav.hero_preview.dashboard') }}</\vibe:nav.item>
    <\vibe:nav.item href="#" badge="12" badgeColor="primary">{{ __('docs/nav.hero_preview.analytics') }}</\vibe:nav.item>
    <\vibe:nav.group title="{{ __('docs/nav.hero_preview.settings_group') }}" :open="true">
        <\vibe:nav.item href="#">{{ __('docs/nav.hero_preview.general') }}</\vibe:nav.item>
        <\vibe:nav.item href="#">{{ __('docs/nav.hero_preview.security') }}</\vibe:nav.item>
    </\vibe:nav.group>
</\vibe:nav>
        </vibe:preview.code>

        <div class="w-full max-w-xs border border-border rounded-xl p-3 bg-card">
            <vibe:nav id="hero-nav-live" variant="sidebar">
                <vibe:nav.item href="#" :active="true" :navigate="false">
                    <x-slot:icon><svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg></x-slot:icon>
                    {{ __('docs/nav.hero_preview.dashboard') }}
                </vibe:nav.item>
                <vibe:nav.item href="#" badge="12" badgeColor="primary" :navigate="false">
                    <x-slot:icon><svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg></x-slot:icon>
                    {{ __('docs/nav.hero_preview.analytics') }}
                </vibe:nav.item>
                <vibe:nav.group :title="__('docs/nav.hero_preview.settings_group')" :open="true">
                    <vibe:nav.item href="#" :navigate="false">{{ __('docs/nav.hero_preview.general') }}</vibe:nav.item>
                    <vibe:nav.item href="#" :navigate="false">{{ __('docs/nav.hero_preview.security') }}</vibe:nav.item>
                </vibe:nav.group>
            </vibe:nav>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/nav.installation.title')"
        :description="__('docs/nav.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/nav.installation.cli_title')"
            code="php artisan vibe:component nav"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/nav.usage.title')"
        :description="__('docs/nav.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/nav.usage.blade_title')">
<\vibe:nav id="main-sidebar">
    <\vibe:nav.item href="/dashboard" :active="true">{{ __('docs/nav.usage.home') }}</\vibe:nav.item>
    <\vibe:nav.item href="/projects">{{ __('docs/nav.usage.projects') }}</\vibe:nav.item>
</\vibe:nav>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Basic Usage --}}
    <x-docs.ui.section
        id="basic-usage"
        :title="__('docs/nav.basic_usage.title')"
        :description="__('docs/nav.basic_usage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/nav.basic_usage.preview_title')">
            <vibe:preview.code>
<\vibe:nav id="basic-nav">
    <\vibe:nav.item href="#" :active="true">{{ __('docs/nav.basic_usage.dashboard') }}</\vibe:nav.item>
    <\vibe:nav.item href="#">{{ __('docs/nav.basic_usage.analytics') }}</\vibe:nav.item>
    <\vibe:nav.item href="#" badge="4" badgeColor="info">{{ __('docs/nav.basic_usage.messages') }}</\vibe:nav.item>
    <\vibe:nav.item href="#" badge="New" badgeColor="success">{{ __('docs/nav.basic_usage.notifications') }}</\vibe:nav.item>
</\vibe:nav>
            </vibe:preview.code>

            <div class="w-full max-w-xs border border-border rounded-xl p-3 bg-card">
                <vibe:nav id="basic-nav-live">
                    <vibe:nav.item href="#" :active="true" :navigate="false">{{ __('docs/nav.basic_usage.dashboard') }}</vibe:nav.item>
                    <vibe:nav.item href="#" :navigate="false">{{ __('docs/nav.basic_usage.analytics') }}</vibe:nav.item>
                    <vibe:nav.item href="#" badge="4" badgeColor="info" :navigate="false">{{ __('docs/nav.basic_usage.messages') }}</vibe:nav.item>
                    <vibe:nav.item href="#" badge="New" badgeColor="success" :navigate="false">{{ __('docs/nav.basic_usage.notifications') }}</vibe:nav.item>
                </vibe:nav>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Collapsible Groups --}}
    <x-docs.ui.section
        id="groups"
        :title="__('docs/nav.groups.title')"
        :description="__('docs/nav.groups.desc')"
        divider
    >
        <vibe:preview :title="__('docs/nav.groups.preview_title')">
            <vibe:preview.code>
<\vibe:nav id="groups-nav">
    <\vibe:nav.group title="{{ __('docs/nav.groups.ecommerce') }}" :active="true">
        <\vibe:nav.item href="#" :active="true">{{ __('docs/nav.groups.products') }}</\vibe:nav.item>
        <\vibe:nav.item href="#">{{ __('docs/nav.groups.orders') }}</\vibe:nav.item>
        <\vibe:nav.item href="#">{{ __('docs/nav.groups.customers') }}</\vibe:nav.item>
    </\vibe:nav.group>
    <\vibe:nav.group title="{{ __('docs/nav.groups.content') }}">
        <\vibe:nav.item href="#">{{ __('docs/nav.groups.articles') }}</\vibe:nav.item>
        <\vibe:nav.item href="#">{{ __('docs/nav.groups.categories') }}</\vibe:nav.item>
    </\vibe:nav.group>
</\vibe:nav>
            </vibe:preview.code>

            <div class="w-full max-w-xs border border-border rounded-xl p-3 bg-card">
                <vibe:nav id="groups-nav-live">
                    <vibe:nav.group :title="__('docs/nav.groups.ecommerce')" :active="true">
                        <vibe:nav.item href="#" :active="true" :navigate="false">{{ __('docs/nav.groups.products') }}</vibe:nav.item>
                        <vibe:nav.item href="#" :navigate="false">{{ __('docs/nav.groups.orders') }}</vibe:nav.item>
                        <vibe:nav.item href="#" :navigate="false">{{ __('docs/nav.groups.customers') }}</vibe:nav.item>
                    </vibe:nav.group>
                    <vibe:nav.group :title="__('docs/nav.groups.content')">
                        <vibe:nav.item href="#" :navigate="false">{{ __('docs/nav.groups.articles') }}</vibe:nav.item>
                        <vibe:nav.item href="#" :navigate="false">{{ __('docs/nav.groups.categories') }}</vibe:nav.item>
                    </vibe:nav.group>
                </vibe:nav>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Section Labels --}}
    <x-docs.ui.section
        id="labels"
        :title="__('docs/nav.labels.title')"
        :description="__('docs/nav.labels.desc')"
        divider
    >
        <vibe:preview :title="__('docs/nav.labels.preview_title')">
            <vibe:preview.code>
<\vibe:nav id="labels-nav">
    <\vibe:nav.label title="{{ __('docs/nav.labels.main_section') }}">
        <\vibe:nav.item href="#">{{ __('docs/nav.basic_usage.dashboard') }}</\vibe:nav.item>
    </\vibe:nav.label>
    <\vibe:nav.label title="{{ __('docs/nav.labels.system_section') }}">
        <\vibe:nav.item href="#">{{ __('docs/nav.labels.users') }}</\vibe:nav.item>
        <\vibe:nav.item href="#">{{ __('docs/nav.labels.security') }}</\vibe:nav.item>
    </\vibe:nav.label>
</\vibe:nav>
            </vibe:preview.code>

            <div class="w-full max-w-xs border border-border rounded-xl p-3 bg-card">
                <vibe:nav id="labels-nav-live">
                    <vibe:nav.label :title="__('docs/nav.labels.main_section')">
                        <vibe:nav.item href="#" :navigate="false">{{ __('docs/nav.basic_usage.dashboard') }}</vibe:nav.item>
                    </vibe:nav.label>
                    <vibe:nav.label :title="__('docs/nav.labels.system_section')">
                        <vibe:nav.item href="#" :navigate="false">{{ __('docs/nav.labels.users') }}</vibe:nav.item>
                        <vibe:nav.item href="#" :navigate="false">{{ __('docs/nav.labels.security') }}</vibe:nav.item>
                        <vibe:nav.item href="#" :navigate="false">{{ __('docs/nav.labels.audit') }}</vibe:nav.item>
                    </vibe:nav.label>
                </vibe:nav>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Variants & Density --}}
    <x-docs.ui.section
        id="variants"
        :title="__('docs/nav.variants.title')"
        :description="__('docs/nav.variants.desc')"
        divider
    >
        <vibe:preview :title="__('docs/nav.variants.preview_title')">
            <vibe:preview.code>
<\vibe:badge variant="outline" class="font-mono">line</\vibe:badge>
<\vibe:nav id="nav-line" variant="line" :indicator="true">
    <\vibe:nav.item href="#" :active="true" variant="line" :indicator="true">Dashboard</\vibe:nav.item>
    <\vibe:nav.item href="#" variant="line" :indicator="true">Orders</\vibe:nav.item>
</\vibe:nav>

<\vibe:badge variant="outline" class="font-mono">subtle</\vibe:badge>
<\vibe:nav id="nav-subtle" variant="subtle" density="compact">
    <\vibe:nav.item href="#" :active="true" variant="subtle" density="compact">Dashboard</\vibe:nav.item>
    <\vibe:nav.item href="#" variant="subtle" density="compact">Orders</\vibe:nav.item>
</\vibe:nav>
            </vibe:preview.code>

            <div class="w-full grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-xl">
                <div class="border border-border rounded-xl p-3 bg-card space-y-2">
                    <vibe:badge variant="outline" class="font-mono">{{ __('docs/nav.variants.line_label') }}</vibe:badge>
                    <vibe:nav id="nav-var-line" variant="line" :indicator="true">
                        <vibe:nav.item href="#" :active="true" variant="line" :indicator="true" :navigate="false">{{ __('docs/nav.hero_preview.dashboard') }}</vibe:nav.item>
                        <vibe:nav.item href="#" variant="line" :indicator="true" :navigate="false">{{ __('docs/nav.hero_preview.orders') }}</vibe:nav.item>
                    </vibe:nav>
                </div>
                <div class="border border-border rounded-xl p-3 bg-card space-y-2">
                    <vibe:badge variant="outline" class="font-mono">{{ __('docs/nav.variants.subtle_label') }}</vibe:badge>
                    <vibe:nav id="nav-var-subtle" variant="subtle" density="compact">
                        <vibe:nav.item href="#" :active="true" variant="subtle" density="compact" :navigate="false">{{ __('docs/nav.hero_preview.dashboard') }}</vibe:nav.item>
                        <vibe:nav.item href="#" variant="subtle" density="compact" :navigate="false">{{ __('docs/nav.hero_preview.orders') }}</vibe:nav.item>
                    </vibe:nav>
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Pinning --}}
    <x-docs.ui.section
        id="pinning"
        :title="__('docs/nav.pinning.title')"
        :description="__('docs/nav.pinning.desc')"
        divider
    >
        <vibe:preview :title="__('docs/nav.pinning.preview_title')">
            <vibe:preview.code>
<\vibe:nav id="pinnable-nav" pinnable :maxpin="3">
    <\vibe:nav.pinned title="{{ __('docs/nav.pinning.pinned_title') }}" />
    <\vibe:nav.label title="{{ __('docs/nav.pinning.available_features') }}">
        <\vibe:nav.item id="pin-perf" href="#">{{ __('docs/nav.pinning.perf_analytics') }}</\vibe:nav.item>
        <\vibe:nav.item id="pin-orders" href="#">{{ __('docs/nav.pinning.incoming_orders') }}</\vibe:nav.item>
    </\vibe:nav.label>
</\vibe:nav>
            </vibe:preview.code>

            <div class="w-full max-w-xs space-y-3">
                <p class="text-xs text-muted-foreground text-center">{{ __('docs/nav.pinning.hint') }}</p>
                <div class="border border-border rounded-xl p-3 bg-card">
                    <vibe:nav id="pinnable-nav-live" pinnable :maxpin="3">
                        <vibe:nav.pinned :title="__('docs/nav.pinning.pinned_title')" />
                        <vibe:nav.label :title="__('docs/nav.pinning.available_features')">
                            <vibe:nav.item id="pin-perf-l" href="#" :navigate="false">{{ __('docs/nav.pinning.perf_analytics') }}</vibe:nav.item>
                            <vibe:nav.item id="pin-orders-l" href="#" :navigate="false">{{ __('docs/nav.pinning.incoming_orders') }}</vibe:nav.item>
                        </vibe:nav.label>
                    </vibe:nav>
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Minified Sheet Integration --}}
    <x-docs.ui.section
        id="minified-sheet"
        :title="__('docs/nav.minified.title')"
        :description="__('docs/nav.minified.desc')"
        divider
    >
        <vibe:preview vibe:toc:ignore :title="__('docs/nav.minified.preview_title')" :center="false">
            <vibe:preview.code>
<div class="w-full h-64 border border-border rounded-xl overflow-hidden flex bg-background">
    <\vibe:sheet id="sidebar-mini" position="left" layout="relative" variant="sidebar" behavior="minify" :defaultSize="220" :minifiedSize="68" defaultState="expanded">
        <\vibe:sheet.content class="p-2">
            <\vibe:nav id="minified-nav">
                <\vibe:nav.item href="#" :active="true">Dashboard</\vibe:nav.item>
                <\vibe:nav.item href="#">Analytics</\vibe:nav.item>
            </\vibe:nav>
        </\vibe:sheet.content>
    </\vibe:sheet>

    <div class="flex-1 p-6 flex items-center justify-center bg-muted/10">
        <\vibe:button variant="secondary" @click="$dispatch('toggle-sheet', 'sidebar-mini')">
            Toggle Minify
        </\vibe:button>
    </div>
</div>
            </vibe:preview.code>

            <div class="w-full h-64 border border-border rounded-xl overflow-hidden flex bg-background">
                <vibe:sheet id="sidebar-mini-live" position="left" layout="relative" variant="sidebar" behavior="minify" :defaultSize="220" :minifiedSize="68" defaultState="expanded">
                    <vibe:sheet.content class="p-2">
                        <vibe:nav id="minified-nav-live">
                            <vibe:nav.item href="#" :active="true" :navigate="false">
                                <x-slot:icon><svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg></x-slot:icon>
                                {{ __('docs/nav.hero_preview.dashboard') }}
                            </vibe:nav.item>
                            <vibe:nav.item href="#" :navigate="false">
                                <x-slot:icon><svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg></x-slot:icon>
                                {{ __('docs/nav.hero_preview.analytics') }}
                            </vibe:nav.item>
                        </vibe:nav>
                    </vibe:sheet.content>
                </vibe:sheet>

                <div class="flex-1 p-6 flex items-center justify-center bg-muted/10">
                    <vibe:button variant="secondary" @click="$dispatch('toggle-sheet', 'sidebar-mini-live')">
                        {{ __('docs/nav.minified.toggle_btn') }}
                    </vibe:button>
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/nav.api.title')"
        :description="__('docs/nav.api.desc')"
    >
        <div class="space-y-8">
            <div class="space-y-3">
                <h3 id="api-nav-root" class="text-base font-semibold text-foreground">{{ __('docs/nav.api.root_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/nav.api.root_props')" />
            </div>
            <div class="space-y-3">
                <h3 id="api-nav-item" class="text-base font-semibold text-foreground">{{ __('docs/nav.api.item_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/nav.api.item_props')" />
            </div>
            <div class="space-y-3">
                <h3 id="api-nav-group" class="text-base font-semibold text-foreground">{{ __('docs/nav.api.group_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/nav.api.group_props')" />
            </div>
            <div class="space-y-3">
                <h3 id="api-nav-label" class="text-base font-semibold text-foreground">{{ __('docs/nav.api.label_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/nav.api.label_props')" />
            </div>
            <div class="space-y-3">
                <h3 id="api-nav-pinned" class="text-base font-semibold text-foreground">{{ __('docs/nav.api.pinned_history_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/nav.api.pinned_history_props')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
