<x-docs.ui.page
    :title="__('docs/skeleton.title')"
    :description="__('docs/skeleton.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/skeleton.title'), 'url' => route('docs.skeleton.index')],
    ]"
    currentRoute="docs.skeleton.index"
>
    <x-docs.ui.hero
        :badge="__('docs/skeleton.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:skeleton"
        :group="__('docs/skeleton.group')"
        :title="__('docs/skeleton.title')"
        :description="__('docs/skeleton.description')"
        currentRoute="docs.skeleton.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/skeleton.hero_preview.title')">
        <vibe:preview.code>
<\vibe:skeleton variant="card" />
        </vibe:preview.code>
        <div class="w-full max-w-md">
            <vibe:skeleton variant="card" />
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/skeleton.installation.title')"
        :description="__('docs/skeleton.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/skeleton.installation.cli_title')"
            code="php artisan vibe:component skeleton"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/skeleton.usage.title')"
        :description="__('docs/skeleton.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/skeleton.usage.blade_title')">
<\vibe:skeleton variant="text" :lines="3" />
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Shape Variants --}}
    <x-docs.ui.section
        id="variants"
        :title="__('docs/skeleton.variants.title')"
        :description="__('docs/skeleton.variants.desc')"
        divider
    >
        <vibe:preview :title="__('docs/skeleton.variants.preview_title')">
            <vibe:preview.code>
<\vibe:skeleton variant="text" />
<\vibe:skeleton variant="circle" />
<\vibe:skeleton variant="button" />
<\vibe:skeleton variant="rect" />
<\vibe:skeleton variant="card" />
            </vibe:preview.code>
            <div class="w-full max-w-xl space-y-5">
                <div class="flex flex-wrap items-center gap-4">
                    <vibe:skeleton variant="circle" />
                    <vibe:skeleton variant="button" />
                    <div class="flex-1 min-w-40">
                        <vibe:skeleton variant="text" />
                    </div>
                </div>
                <vibe:skeleton variant="rect" />
                <vibe:skeleton variant="card" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Lines & Custom Dimensions --}}
    <x-docs.ui.section
        id="lines"
        :title="__('docs/skeleton.lines.title')"
        :description="__('docs/skeleton.lines.desc')"
        divider
    >
        <vibe:preview :title="__('docs/skeleton.lines.preview_title')">
            <vibe:preview.code>
<\vibe:skeleton variant="text" :lines="3" />
<\vibe:skeleton variant="rect" width="220px" height="48px" rounded="rounded-full" :animated="false" />
            </vibe:preview.code>
            <div class="w-full max-w-lg space-y-5">
                <div class="space-y-2">
                    <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">{{ __('docs/skeleton.lines.multi_heading') }}</p>
                    <vibe:skeleton variant="text" :lines="3" />
                </div>
                <div class="space-y-2">
                    <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">{{ __('docs/skeleton.lines.custom_heading') }}</p>
                    <vibe:skeleton variant="rect" width="220px" height="48px" rounded="rounded-full" :animated="false" />
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/skeleton.api.title')"
        :description="__('docs/skeleton.api.desc')"
        divider
    >
        <div class="space-y-2.5">
            <h3 id="api-skeleton" class="text-base font-semibold text-foreground">{{ __('docs/skeleton.api.main_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/skeleton.api.main_props')" />
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
