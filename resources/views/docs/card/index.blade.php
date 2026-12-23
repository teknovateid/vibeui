<x-docs.ui.page
    :title="__('docs/card.title')"
    :description="__('docs/card.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/card.title'), 'url' => route('docs.card.index')],
    ]"
    currentRoute="docs.card.index"
>
    <x-docs.ui.hero
        :badge="__('docs/card.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:card"
        :group="__('docs/card.group')"
        :title="__('docs/card.title')"
        :description="__('docs/card.description')"
        currentRoute="docs.card.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/card.hero_preview.title')">
        <vibe:preview.code>
<\vibe:card class="max-w-md w-full">
    <\vibe:card.header>
        <div class="flex items-center justify-between gap-2">
            <\vibe:card.title>{{ __('docs/card.hero_preview.heading') }}</\vibe:card.title>
            <\vibe:badge variant="success" dot dotPulse class="rounded-full">{{ __('docs/card.hero_preview.status') }}</\vibe:badge>
        </div>
        <\vibe:card.description>{{ __('docs/card.hero_preview.subtitle') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>{{ __('docs/card.hero_preview.body') }}</\vibe:card.content>
    <\vibe:card.footer>
        <\vibe:button variant="secondary">{{ __('docs/card.hero_preview.cancel') }}</\vibe:button>
        <\vibe:button variant="primary">{{ __('docs/card.hero_preview.confirm') }}</\vibe:button>
    </\vibe:card.footer>
</\vibe:card>
        </vibe:preview.code>
        <div class="w-full flex justify-center">
            <vibe:card class="max-w-md w-full">
                <vibe:card.header>
                    <div class="flex items-center justify-between gap-2">
                        <vibe:card.title>{{ __('docs/card.hero_preview.heading') }}</vibe:card.title>
                        <vibe:badge variant="success" dot dotPulse class="rounded-full">{{ __('docs/card.hero_preview.status') }}</vibe:badge>
                    </div>
                    <vibe:card.description>{{ __('docs/card.hero_preview.subtitle') }}</vibe:card.description>
                </vibe:card.header>
                <vibe:card.content>{{ __('docs/card.hero_preview.body') }}</vibe:card.content>
                <vibe:card.footer>
                    <vibe:button variant="secondary">{{ __('docs/card.hero_preview.cancel') }}</vibe:button>
                    <vibe:button variant="primary">{{ __('docs/card.hero_preview.confirm') }}</vibe:button>
                </vibe:card.footer>
            </vibe:card>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/card.installation.title')"
        :description="__('docs/card.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/card.installation.cli_title')"
            code="php artisan vibe:component card"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/card.usage.title')"
        :description="__('docs/card.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/card.usage.blade_title')">
<\vibe:card class="max-w-md">
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/card.usage.sample_title') }}</\vibe:card.title>
    </\vibe:card.header>
    <\vibe:card.content>{{ __('docs/card.usage.sample_body') }}</\vibe:card.content>
</\vibe:card>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Modular Composition --}}
    <x-docs.ui.section
        id="composition"
        :title="__('docs/card.structured.title')"
        :description="__('docs/card.structured.desc')"
        divider
    >
        <vibe:preview :title="__('docs/card.structured.preview_title')">
            <vibe:preview.code>
<\vibe:card class="max-w-lg w-full">
    <\vibe:card.header>
        <div class="flex items-center justify-between gap-2">
            <\vibe:card.title>{{ __('docs/card.structured.title_text') }}</\vibe:card.title>
            <\vibe:badge variant="success" dot dotPulse class="rounded-full">{{ __('docs/card.structured.badge_active') }}</\vibe:badge>
        </div>
        <\vibe:card.description>{{ __('docs/card.structured.desc_text') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <p class="leading-relaxed">{{ __('docs/card.structured.content_text') }}</p>
    </\vibe:card.content>
    <\vibe:card.footer>
        <\vibe:button variant="secondary">{{ __('docs/card.structured.footer_cancel') }}</\vibe:button>
        <\vibe:button variant="primary">{{ __('docs/card.structured.footer_action') }}</\vibe:button>
    </\vibe:card.footer>
</\vibe:card>
            </vibe:preview.code>
            <div class="w-full flex justify-center">
                <vibe:card class="max-w-lg w-full">
                    <vibe:card.header>
                        <div class="flex items-center justify-between gap-2">
                            <vibe:card.title>{{ __('docs/card.structured.title_text') }}</vibe:card.title>
                            <vibe:badge variant="success" dot dotPulse class="rounded-full">{{ __('docs/card.structured.badge_active') }}</vibe:badge>
                        </div>
                        <vibe:card.description>{{ __('docs/card.structured.desc_text') }}</vibe:card.description>
                    </vibe:card.header>
                    <vibe:card.content>
                        <p class="leading-relaxed">{{ __('docs/card.structured.content_text') }}</p>
                    </vibe:card.content>
                    <vibe:card.footer>
                        <vibe:button variant="secondary">{{ __('docs/card.structured.footer_cancel') }}</vibe:button>
                        <vibe:button variant="primary">{{ __('docs/card.structured.footer_action') }}</vibe:button>
                    </vibe:card.footer>
                </vibe:card>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Variants --}}
    <x-docs.ui.section
        id="variants"
        :title="__('docs/card.variants.title')"
        :description="__('docs/card.variants.desc')"
        divider
    >
        <vibe:preview :title="__('docs/card.variants.preview_title')">
            <vibe:preview.code>
<\vibe:card variant="default">
    <\vibe:badge variant="secondary" size="xs">Default</\vibe:badge>
    <p class="text-xs text-muted-foreground">Standard card surface.</p>
</\vibe:card>
<\vibe:card variant="outline">
    <\vibe:badge variant="secondary" size="xs">Outline</\vibe:badge>
    <p class="text-xs text-muted-foreground">Bordered transparent fill.</p>
</\vibe:card>
<\vibe:card variant="flat">
    <\vibe:badge variant="secondary" size="xs">Flat</\vibe:badge>
    <p class="text-xs text-muted-foreground">Flat surface without elevation.</p>
</\vibe:card>
<\vibe:card variant="elevated">
    <\vibe:badge variant="secondary" size="xs">Elevated</\vibe:badge>
    <p class="text-xs text-muted-foreground">Raised shadow card.</p>
</\vibe:card>
<\vibe:card variant="container">
    <\vibe:badge variant="secondary" size="xs">Container</\vibe:badge>
    <p class="text-xs text-muted-foreground">Muted container token.</p>
</\vibe:card>
<\vibe:card variant="ghost">
    <\vibe:badge variant="secondary" size="xs">Ghost</\vibe:badge>
    <p class="text-xs text-muted-foreground">Borderless transparent wrapper.</p>
</\vibe:card>
            </vibe:preview.code>
            <div class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach (['default', 'outline', 'flat', 'elevated', 'container', 'ghost'] as $v)
                    <vibe:card :variant="$v">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <span class="text-xs font-mono text-muted-foreground">variant="{{ $v }}"</span>
                            <vibe:badge variant="secondary" size="xs">{{ __('docs/card.variants.' . $v) }}</vibe:badge>
                        </div>
                        <p class="text-xs text-muted-foreground">{{ __('docs/card.variants.' . $v . '_desc') }}</p>
                    </vibe:card>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Edge-to-Edge Media & Utility Spacing --}}
    <x-docs.ui.section
        id="spacing"
        :title="__('docs/card.edge_to_edge.title')"
        :description="__('docs/card.edge_to_edge.desc')"
        divider
    >
        <vibe:preview :title="__('docs/card.edge_to_edge.preview_title')">
            <vibe:preview.code>
<\vibe:card class="max-w-md w-full p-0 overflow-hidden">
    <div class="h-24 bg-linear-to-r from-primary/90 to-primary/60 flex items-center justify-center text-primary-foreground font-semibold">
        Vibe UI v2.4
    </div>
    <div class="p-6 space-y-4">
        <\vibe:card.header>
            <\vibe:card.title>{{ __('docs/card.edge_to_edge.banner_title') }}</\vibe:card.title>
            <\vibe:card.description>{{ __('docs/card.edge_to_edge.banner_desc') }}</\vibe:card.description>
        </\vibe:card.header>
        <\vibe:card.footer>
            <\vibe:badge variant="outline">v2.4.0</\vibe:badge>
            <\vibe:button variant="secondary">{{ __('docs/card.edge_to_edge.read_more') }}</\vibe:button>
        </\vibe:card.footer>
    </div>
</\vibe:card>
            </vibe:preview.code>
            <div class="w-full flex justify-center">
                <vibe:card class="max-w-md w-full p-0 overflow-hidden">
                    <div class="h-24 bg-linear-to-r from-primary/90 to-primary/60 flex items-center justify-center text-primary-foreground font-semibold tracking-tight">
                        Vibe UI v2.4
                    </div>
                    <div class="p-6 space-y-4">
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/card.edge_to_edge.banner_title') }}</vibe:card.title>
                            <vibe:card.description>{{ __('docs/card.edge_to_edge.banner_desc') }}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.footer>
                            <vibe:badge variant="outline">v2.4.0</vibe:badge>
                            <vibe:button variant="secondary">{{ __('docs/card.edge_to_edge.read_more') }}</vibe:button>
                        </vibe:card.footer>
                    </div>
                </vibe:card>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Card Alert (<vibe:card.alert>) --}}
    <x-docs.ui.section
        id="card-alert"
        :title="__('docs/card.alert.title')"
        :description="__('docs/card.alert.desc')"
        divider
    >
        <div class="space-y-6">
            <vibe:preview :title="__('docs/card.alert.preview_variants_title')">
                <vibe:preview.code>
<\vibe:card.alert variant="info" title="{{ __('docs/card.alert.info_title') }}" description="{{ __('docs/card.alert.info_desc') }}" />
<\vibe:card.alert variant="success" title="{{ __('docs/card.alert.success_title') }}" description="{{ __('docs/card.alert.success_desc') }}" />
<\vibe:card.alert variant="warning" title="{{ __('docs/card.alert.warning_title') }}" description="{{ __('docs/card.alert.warning_desc') }}" />
<\vibe:card.alert variant="destructive" title="{{ __('docs/card.alert.danger_title') }}" description="{{ __('docs/card.alert.danger_desc') }}" />
                </vibe:preview.code>
                <div class="w-full space-y-3">
                    <vibe:card.alert variant="info" :title="__('docs/card.alert.info_title')" :description="__('docs/card.alert.info_desc')" />
                    <vibe:card.alert variant="success" :title="__('docs/card.alert.success_title')" :description="__('docs/card.alert.success_desc')" />
                    <vibe:card.alert variant="warning" :title="__('docs/card.alert.warning_title')" :description="__('docs/card.alert.warning_desc')" />
                    <vibe:card.alert variant="destructive" :title="__('docs/card.alert.danger_title')" :description="__('docs/card.alert.danger_desc')" />
                </div>
            </vibe:preview>

            <vibe:preview :title="__('docs/card.alert.preview_appearances_title')">
                <vibe:preview.code>
<\vibe:card.alert appearance="accent-left" variant="primary" title="{{ __('docs/card.alert.info_title') }}" description="{{ __('docs/card.alert.info_desc') }}" />
<\vibe:card.alert appearance="solid" variant="destructive" animation="shake" title="{{ __('docs/card.alert.shake_title') }}" description="{{ __('docs/card.alert.shake_desc') }}" />
<\vibe:card.alert appearance="outline" variant="success" animation="pop" title="{{ __('docs/card.alert.pop_title') }}" description="{{ __('docs/card.alert.pop_desc') }}" />
                </vibe:preview.code>
                <div class="w-full space-y-3">
                    <vibe:card.alert appearance="accent-left" variant="primary" :title="__('docs/card.alert.info_title')" :description="__('docs/card.alert.info_desc')" />
                    <vibe:card.alert appearance="solid" variant="destructive" animation="shake" :title="__('docs/card.alert.shake_title')" :description="__('docs/card.alert.shake_desc')" />
                    <vibe:card.alert appearance="outline" variant="success" animation="pop" :title="__('docs/card.alert.pop_title')" :description="__('docs/card.alert.pop_desc')" />
                </div>
            </vibe:preview>

            <vibe:preview :title="__('docs/card.alert.preview_actions_title')">
                <vibe:preview.code>
<\vibe:card.alert
    variant="primary"
    dismissible
    title="{{ __('docs/card.alert.dismissible_title') }}"
    description="{{ __('docs/card.alert.dismissible_desc') }}"
>
    <x-slot:actions>
        <\vibe:button variant="primary">{{ __('docs/card.alert.dismissible_action') }}</\vibe:button>
    </x-slot:actions>
</\vibe:card.alert>
                </vibe:preview.code>
                <div class="w-full">
                    <vibe:card.alert
                        variant="primary"
                        dismissible
                        :title="__('docs/card.alert.dismissible_title')"
                        :description="__('docs/card.alert.dismissible_desc')"
                    >
                        <x-slot:actions>
                            <vibe:button variant="primary">{{ __('docs/card.alert.dismissible_action') }}</vibe:button>
                        </x-slot:actions>
                    </vibe:card.alert>
                </div>
            </vibe:preview>
        </div>
    </x-docs.ui.section>

    {{-- 5. Empty State (<vibe:card.empty>) --}}
    <x-docs.ui.section
        id="empty-state"
        :title="__('docs/card.empty.title')"
        :description="__('docs/card.empty.desc')"
        divider
    >
        <vibe:preview :title="__('docs/card.empty.preview_title')">
            <vibe:preview.code>
<\vibe:card class="max-w-md w-full">
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/card.empty.card_heading') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/card.empty.card_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:card.empty
            icon="database"
            title="{{ __('docs/card.empty.empty_title') }}"
            description="{{ __('docs/card.empty.empty_desc') }}"
        >
            <x-slot:actions>
                <\vibe:button variant="secondary">{{ __('docs/card.empty.action') }}</\vibe:button>
            </x-slot:actions>
        </\vibe:card.empty>
    </\vibe:card.content>
</\vibe:card>
            </vibe:preview.code>
            <div class="w-full flex justify-center">
                <vibe:card class="max-w-md w-full">
                    <vibe:card.header>
                        <vibe:card.title>{{ __('docs/card.empty.card_heading') }}</vibe:card.title>
                        <vibe:card.description>{{ __('docs/card.empty.card_desc') }}</vibe:card.description>
                    </vibe:card.header>
                    <vibe:card.content>
                        <vibe:card.empty
                            icon="database"
                            titleTag="p"
                            :title="__('docs/card.empty.empty_title')"
                            :description="__('docs/card.empty.empty_desc')"
                        >
                            <x-slot:actions>
                                <vibe:button variant="secondary">{{ __('docs/card.empty.action') }}</vibe:button>
                            </x-slot:actions>
                        </vibe:card.empty>
                    </vibe:card.content>
                </vibe:card>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/card.api.title')"
        :description="__('docs/card.api.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-card" class="text-base font-semibold text-foreground">{{ __('docs/card.api.card_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/card.api.card_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-card-alert" class="text-base font-semibold text-foreground">{{ __('docs/card.api.alert_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/card.api.alert_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-card-empty" class="text-base font-semibold text-foreground">{{ __('docs/card.api.empty_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/card.api.empty_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-slots" class="text-base font-semibold text-foreground">{{ __('docs/card.api.slots_title') }}</h3>
                <x-docs.ui.props-table mode="slots" :items="__('docs/card.api.slots')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
