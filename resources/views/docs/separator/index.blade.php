<x-docs.ui.page
    :title="__('docs/separator.title')"
    :description="__('docs/separator.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/separator.title'), 'url' => route('docs.separator.index')],
    ]"
    currentRoute="docs.separator.index"
>
    <x-docs.ui.hero
        :badge="__('docs/separator.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:separator"
        :group="__('docs/separator.group')"
        :title="__('docs/separator.title')"
        :description="__('docs/separator.description')"
        currentRoute="docs.separator.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/separator.hero_preview.title')">
        <vibe:preview.code>
<\vibe:separator />
<\vibe:separator text="{{ __('docs/separator.hero_preview.or') }}" />
<div class="flex h-6 items-center gap-3">
    <vibe:button size="xs" variant="secondary">{{ __('docs/separator.hero_preview.save') }}</vibe:button>
    <\vibe:separator orientation="vertical" />
    <vibe:button size="xs" variant="primary">{{ __('docs/separator.hero_preview.publish') }}</vibe:button>
</div>
        </vibe:preview.code>
        <div class="w-full max-w-md space-y-4">
            <div class="flex items-center justify-between text-xs text-muted-foreground">
                <span class="font-medium text-foreground">{{ __('docs/separator.hero_preview.left') }}</span>
                <span>{{ __('docs/separator.hero_preview.right') }}</span>
            </div>
            <vibe:separator />
            <vibe:separator :text="__('docs/separator.hero_preview.or')" />
            <div class="flex h-7 items-center justify-center gap-3 pt-1">
                <vibe:button size="xs" variant="secondary">{{ __('docs/separator.hero_preview.save') }}</vibe:button>
                <vibe:separator orientation="vertical" />
                <vibe:button size="xs" variant="primary">{{ __('docs/separator.hero_preview.publish') }}</vibe:button>
            </div>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/separator.installation.title')"
        :description="__('docs/separator.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/separator.installation.cli_title')"
            code="php artisan vibe:component separator"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/separator.usage.title')"
        :description="__('docs/separator.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/separator.usage.blade_title')">
<\vibe:separator />
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Orientations --}}
    <x-docs.ui.section
        id="orientations"
        :title="__('docs/separator.orientations.title')"
        :description="__('docs/separator.orientations.desc')"
        divider
    >
        <vibe:preview :title="__('docs/separator.orientations.preview_title')">
            <vibe:preview.code>
{{-- Horizontal --}}
<\vibe:separator orientation="horizontal" />

{{-- Vertical inside flex row --}}
<div class="flex h-6 items-center gap-3 text-xs">
    <span>{{ __('docs/separator.orientations.item_bold') }}</span>
    <\vibe:separator orientation="vertical" />
    <span>{{ __('docs/separator.orientations.item_italic') }}</span>
    <\vibe:separator orientation="vertical" />
    <span>{{ __('docs/separator.orientations.item_link') }}</span>
</div>
            </vibe:preview.code>
            <div class="w-full max-w-md space-y-5">
                <div class="space-y-1.5">
                    <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">{{ __('docs/separator.orientations.row_title') }}</p>
                    <vibe:separator orientation="horizontal" />
                </div>
                <div class="space-y-2">
                    <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">{{ __('docs/separator.orientations.toolbar_title') }}</p>
                    <div class="inline-flex h-8 items-center gap-3 rounded-lg border border-border bg-card px-3 text-xs font-medium">
                        <span>{{ __('docs/separator.orientations.item_bold') }}</span>
                        <vibe:separator orientation="vertical" />
                        <span>{{ __('docs/separator.orientations.item_italic') }}</span>
                        <vibe:separator orientation="vertical" />
                        <span>{{ __('docs/separator.orientations.item_link') }}</span>
                    </div>
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Labeled Divider --}}
    <x-docs.ui.section
        id="labeled"
        :title="__('docs/separator.labeled.title')"
        :description="__('docs/separator.labeled.desc')"
        divider
    >
        <vibe:preview :title="__('docs/separator.labeled.preview_title')">
            <vibe:preview.code>
<\vibe:separator text="{{ __('docs/separator.labeled.or_continue') }}" />
<\vibe:separator>{{ __('docs/separator.labeled.advanced') }}</\vibe:separator>
            </vibe:preview.code>
            <div class="w-full max-w-md space-y-3">
                <vibe:separator :text="__('docs/separator.labeled.or_continue')" />
                <vibe:separator>{{ __('docs/separator.labeled.advanced') }}</vibe:separator>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/separator.api.title')"
        :description="__('docs/separator.api.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-separator" class="text-base font-semibold text-foreground">{{ __('docs/separator.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/separator.api.main_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-slots" class="text-base font-semibold text-foreground">{{ __('docs/separator.api.slots_title') }}</h3>
                <x-docs.ui.props-table mode="slots" :items="__('docs/separator.api.slots')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
