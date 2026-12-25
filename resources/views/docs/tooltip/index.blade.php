<x-docs.ui.page
    :title="__('docs/tooltip.title')"
    :description="__('docs/tooltip.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/tooltip.title'), 'url' => route('docs.tooltip.index')],
    ]"
    currentRoute="docs.tooltip.index"
>
    <x-docs.ui.hero
        :badge="__('docs/tooltip.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:tooltip"
        :group="__('docs/tooltip.group')"
        :title="__('docs/tooltip.title')"
        :description="__('docs/tooltip.description')"
        currentRoute="docs.tooltip.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/tooltip.hero_preview.title')" minHeight="200px">
        <vibe:preview.code>
<div class="flex flex-wrap items-center justify-center gap-3">
    <\vibe:tooltip text="{{ __('docs/tooltip.hero_preview.save_tip') }}">
        <\vibe:button>{{ __('docs/tooltip.hero_preview.save_btn') }}</\vibe:button>
    </\vibe:tooltip>

    <\vibe:tooltip variant="surface" text="{{ __('docs/tooltip.hero_preview.surface_tip') }}">
        <\vibe:button variant="secondary">{{ __('docs/tooltip.hero_preview.surface_btn') }}</\vibe:button>
    </\vibe:tooltip>

    <\vibe:tooltip toggletip variant="surface" text="{{ __('docs/tooltip.hero_preview.info_tip') }}">
        <\vibe:button variant="ghost" size="icon-sm" aria-label="{{ __('docs/tooltip.hero_preview.info_label') }}">?</\vibe:button>
    </\vibe:tooltip>
</div>
        </vibe:preview.code>

        <div class="flex flex-wrap items-center justify-center gap-3">
            <vibe:tooltip :text="__('docs/tooltip.hero_preview.save_tip')">
                <vibe:button>{{ __('docs/tooltip.hero_preview.save_btn') }}</vibe:button>
            </vibe:tooltip>

            <vibe:tooltip variant="surface" :text="__('docs/tooltip.hero_preview.surface_tip')">
                <vibe:button variant="secondary">{{ __('docs/tooltip.hero_preview.surface_btn') }}</vibe:button>
            </vibe:tooltip>

            <vibe:tooltip toggletip variant="surface" :text="__('docs/tooltip.hero_preview.info_tip')">
                <vibe:button variant="ghost" size="icon-sm" :aria-label="__('docs/tooltip.hero_preview.info_label')">?</vibe:button>
            </vibe:tooltip>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/tooltip.installation.title')"
        :description="__('docs/tooltip.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/tooltip.installation.cli_title')"
            code="php artisan vibe:component tooltip"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/tooltip.usage.title')"
        :description="__('docs/tooltip.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/tooltip.usage.blade_title')">
<\vibe:tooltip text="{{ __('docs/tooltip.usage.text') }}">
    <\vibe:button variant="secondary">{{ __('docs/tooltip.usage.trigger') }}</\vibe:button>
</\vibe:tooltip>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- Positions --}}
    <x-docs.ui.section
        id="positions"
        :title="__('docs/tooltip.positions.title')"
        :description="__('docs/tooltip.positions.desc')"
        divider
    >
        <vibe:preview :title="__('docs/tooltip.positions.preview_title')" minHeight="180px">
            <vibe:preview.code>
<div class="flex flex-wrap items-center justify-center gap-3">
    <\vibe:tooltip position="top" text="{{ __('docs/tooltip.positions.tip_top') }}">
        <\vibe:button variant="secondary">{{ __('docs/tooltip.positions.top') }}</\vibe:button>
    </\vibe:tooltip>
    <\vibe:tooltip position="bottom" text="{{ __('docs/tooltip.positions.tip_bottom') }}">
        <\vibe:button variant="secondary">{{ __('docs/tooltip.positions.bottom') }}</\vibe:button>
    </\vibe:tooltip>
    <\vibe:tooltip position="left" text="{{ __('docs/tooltip.positions.tip_left') }}">
        <\vibe:button variant="secondary">{{ __('docs/tooltip.positions.left') }}</\vibe:button>
    </\vibe:tooltip>
    <\vibe:tooltip position="right" text="{{ __('docs/tooltip.positions.tip_right') }}">
        <\vibe:button variant="secondary">{{ __('docs/tooltip.positions.right') }}</\vibe:button>
    </\vibe:tooltip>
</div>
            </vibe:preview.code>

            <div class="flex flex-wrap items-center justify-center gap-3">
                <vibe:tooltip position="top" :text="__('docs/tooltip.positions.tip_top')">
                    <vibe:button variant="secondary">{{ __('docs/tooltip.positions.top') }}</vibe:button>
                </vibe:tooltip>
                <vibe:tooltip position="bottom" :text="__('docs/tooltip.positions.tip_bottom')">
                    <vibe:button variant="secondary">{{ __('docs/tooltip.positions.bottom') }}</vibe:button>
                </vibe:tooltip>
                <vibe:tooltip position="left" :text="__('docs/tooltip.positions.tip_left')">
                    <vibe:button variant="secondary">{{ __('docs/tooltip.positions.left') }}</vibe:button>
                </vibe:tooltip>
                <vibe:tooltip position="right" :text="__('docs/tooltip.positions.tip_right')">
                    <vibe:button variant="secondary">{{ __('docs/tooltip.positions.right') }}</vibe:button>
                </vibe:tooltip>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Variants & Arrow --}}
    <x-docs.ui.section
        id="variants"
        :title="__('docs/tooltip.variants.title')"
        :description="__('docs/tooltip.variants.desc')"
        divider
    >
        <vibe:preview :title="__('docs/tooltip.variants.preview_title')" minHeight="180px">
            <vibe:preview.code>
<div class="flex flex-wrap items-center justify-center gap-3">
    <\vibe:tooltip variant="default" text="{{ __('docs/tooltip.variants.default_tip') }}">
        <\vibe:button variant="secondary">{{ __('docs/tooltip.variants.default_btn') }}</\vibe:button>
    </\vibe:tooltip>
    <\vibe:tooltip variant="surface" text="{{ __('docs/tooltip.variants.surface_tip') }}">
        <\vibe:button variant="secondary">{{ __('docs/tooltip.variants.surface_btn') }}</\vibe:button>
    </\vibe:tooltip>
    <\vibe:tooltip :arrow="false" text="{{ __('docs/tooltip.variants.no_arrow_tip') }}">
        <\vibe:button variant="secondary">{{ __('docs/tooltip.variants.no_arrow_btn') }}</\vibe:button>
    </\vibe:tooltip>
</div>
            </vibe:preview.code>

            <div class="flex flex-wrap items-center justify-center gap-3">
                <vibe:tooltip variant="default" :text="__('docs/tooltip.variants.default_tip')">
                    <vibe:button variant="secondary">{{ __('docs/tooltip.variants.default_btn') }}</vibe:button>
                </vibe:tooltip>
                <vibe:tooltip variant="surface" :text="__('docs/tooltip.variants.surface_tip')">
                    <vibe:button variant="secondary">{{ __('docs/tooltip.variants.surface_btn') }}</vibe:button>
                </vibe:tooltip>
                <vibe:tooltip :arrow="false" :text="__('docs/tooltip.variants.no_arrow_tip')">
                    <vibe:button variant="secondary">{{ __('docs/tooltip.variants.no_arrow_btn') }}</vibe:button>
                </vibe:tooltip>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Toggletip & Rich Content --}}
    <x-docs.ui.section
        id="toggletip"
        :title="__('docs/tooltip.toggletip.title')"
        :description="__('docs/tooltip.toggletip.desc')"
        divider
    >
        <vibe:preview :title="__('docs/tooltip.toggletip.preview_title')" minHeight="180px">
            <vibe:preview.code>
<div class="flex items-center justify-center gap-2">
    <span class="text-sm font-medium text-foreground">{{ __('docs/tooltip.toggletip.label') }}</span>
    <\vibe:tooltip toggletip variant="surface" position="right">
        <\vibe:button variant="ghost" size="icon-xs" aria-label="{{ __('docs/tooltip.toggletip.aria') }}">?</\vibe:button>
        <x-slot:content>
            <div class="space-y-1 p-0.5">
                <p class="font-semibold text-foreground">{{ __('docs/tooltip.toggletip.heading') }}</p>
                <p class="text-muted-foreground">{{ __('docs/tooltip.toggletip.body') }}</p>
            </div>
        </x-slot:content>
    </\vibe:tooltip>
</div>
            </vibe:preview.code>

            <div class="flex items-center justify-center gap-2">
                <span class="text-sm font-medium text-foreground">{{ __('docs/tooltip.toggletip.label') }}</span>
                <vibe:tooltip toggletip variant="surface" position="right">
                    <vibe:button variant="ghost" size="icon-xs" class="rounded-full border border-border" :aria-label="__('docs/tooltip.toggletip.aria')">?</vibe:button>
                    <x-slot:content>
                        <div class="space-y-1 p-0.5">
                            <p class="font-semibold text-foreground">{{ __('docs/tooltip.toggletip.heading') }}</p>
                            <p class="text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/tooltip.toggletip.body')) !!}</p>
                        </div>
                    </x-slot:content>
                </vibe:tooltip>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Attribute Mode --}}
    <x-docs.ui.section
        id="attribute-mode"
        :title="__('docs/tooltip.attribute_mode.title')"
        :description="__('docs/tooltip.attribute_mode.desc')"
        divider
    >
        <div class="space-y-5">
            <vibe:preview :title="__('docs/tooltip.attribute_mode.preview_title')" minHeight="150px">
                <vibe:preview.code>
<div class="flex items-center justify-center gap-2">
    <\vibe:button variant="secondary" size="icon-sm" aria-label="{{ __('docs/tooltip.attribute_mode.copy_label') }}" vibe:tooltip="{{ __('docs/tooltip.attribute_mode.copy_label') }}">
        ...
    </\vibe:button>
    <\vibe:button variant="ghost" size="icon-sm" aria-label="{{ __('docs/tooltip.attribute_mode.delete_label') }}" vibe:tooltip="{{ __('docs/tooltip.attribute_mode.delete_label') }}" vibe:tooltip:position="bottom">
        ...
    </\vibe:button>
</div>
                </vibe:preview.code>

                <div class="flex items-center justify-center gap-3">
                    <vibe:button variant="secondary" size="icon-sm" :aria-label="__('docs/tooltip.attribute_mode.copy_label')" :vibe:tooltip="__('docs/tooltip.attribute_mode.copy_label')">
                        <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="13" height="13" x="9" y="9" rx="2" />
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                        </svg>
                    </vibe:button>
                    <vibe:button variant="ghost" size="icon-sm" :aria-label="__('docs/tooltip.attribute_mode.delete_label')" :vibe:tooltip="__('docs/tooltip.attribute_mode.delete_label')" vibe:tooltip:position="bottom">
                        <svg class="size-4 text-destructive" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 6h18" />
                            <path d="M8 6V4h8v2" />
                            <path d="M19 6l-1 14H6L5 6" />
                        </svg>
                    </vibe:button>
                </div>
            </vibe:preview>

            <vibe:highlight language="blade" :title="__('docs/tooltip.attribute_mode.code_title')">
<\vibe:button variant="secondary" size="icon-sm" aria-label="{{ __('docs/tooltip.attribute_mode.copy_label') }}" vibe:tooltip="{{ __('docs/tooltip.attribute_mode.copy_label') }}">
    ...
</\vibe:button>
            </vibe:highlight>
        </div>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/tooltip.api.title')"
        :description="__('docs/tooltip.api.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-tooltip" class="text-base font-semibold text-foreground">{{ __('docs/tooltip.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/tooltip.api.main_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-slots" class="text-base font-semibold text-foreground">{{ __('docs/tooltip.api.slots_title') }}</h3>
                <x-docs.ui.props-table mode="slots" :items="__('docs/tooltip.api.slots')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-attrs" class="text-base font-semibold text-foreground">{{ __('docs/tooltip.api.attrs_title') }}</h3>
                <x-docs.ui.props-table :headers="__('docs/tooltip.api.attrs_headers')" :items="__('docs/tooltip.api.attrs')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
