<x-docs.ui.page
    :title="__('docs/header.title')"
    :description="__('docs/header.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/header.title'), 'url' => route('docs.header.index')],
    ]"
    currentRoute="docs.header.index"
>
    <x-docs.ui.hero
        :badge="__('docs/header.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:header"
        :group="__('docs/header.group')"
        :title="__('docs/header.title')"
        :description="__('docs/header.description')"
        currentRoute="docs.header.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview vibe:toc:ignore :title="__('docs/header.hero_preview.title')" :center="false">
        <vibe:preview.code>
<\vibe:header class="rounded-xl border">
    <div>
        <\vibe:header.heading>{{ __('docs/header.hero_preview.heading') }}</\vibe:header.heading>
        <\vibe:header.subheading>{{ __('docs/header.hero_preview.subheading') }}</\vibe:header.subheading>
    </div>
    <\vibe:header.actions>
        <\vibe:button variant="secondary">{{ __('docs/header.hero_preview.btn_docs') }}</\vibe:button>
        <\vibe:button variant="primary">{{ __('docs/header.hero_preview.btn_deploy') }}</\vibe:button>
    </\vibe:header.actions>
</\vibe:header>
        </vibe:preview.code>

        <div class="w-full" vibe:toc:ignore>
            <vibe:header class="rounded-xl border">
                <div>
                    <vibe:header.heading vibe:toc:ignore>{{ __('docs/header.hero_preview.heading') }}</vibe:header.heading>
                    <vibe:header.subheading>{{ __('docs/header.hero_preview.subheading') }}</vibe:header.subheading>
                </div>
                <vibe:header.actions>
                    <vibe:button variant="secondary">{{ __('docs/header.hero_preview.btn_docs') }}</vibe:button>
                    <vibe:button variant="primary">{{ __('docs/header.hero_preview.btn_deploy') }}</vibe:button>
                </vibe:header.actions>
            </vibe:header>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/header.installation.title')"
        :description="__('docs/header.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/header.installation.cli_title')"
            code="php artisan vibe:component header"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/header.usage.title')"
        :description="__('docs/header.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/header.usage.blade_title')">
<\vibe:header>
    <div>
        <\vibe:header.heading>{{ __('docs/header.usage.heading') }}</\vibe:header.heading>
        <\vibe:header.subheading>{{ __('docs/header.usage.subheading') }}</\vibe:header.subheading>
    </div>
    <\vibe:header.actions>
        <\vibe:button variant="primary">{{ __('docs/header.usage.cta') }}</\vibe:button>
    </\vibe:header.actions>
</\vibe:header>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Basic Usage --}}
    <x-docs.ui.section
        id="basic-usage"
        :title="__('docs/header.basic_usage.title')"
        :description="__('docs/header.basic_usage.desc')"
        divider
    >
        <vibe:preview vibe:toc:ignore :title="__('docs/header.basic_usage.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:header class="rounded-xl border">
    <div>
        <\vibe:header.heading>{{ __('docs/header.basic_usage.heading') }}</\vibe:header.heading>
        <\vibe:header.subheading>{{ __('docs/header.basic_usage.subheading') }}</\vibe:header.subheading>
    </div>
    <\vibe:header.actions>
        <\vibe:button variant="secondary">{{ __('docs/header.basic_usage.export_btn') }}</\vibe:button>
        <\vibe:button variant="primary">{{ __('docs/header.basic_usage.create_btn') }}</\vibe:button>
    </\vibe:header.actions>
</\vibe:header>
            </vibe:preview.code>

            <div class="w-full" vibe:toc:ignore>
                <vibe:header class="rounded-xl border">
                    <div>
                        <vibe:header.heading vibe:toc:ignore>{{ __('docs/header.basic_usage.heading') }}</vibe:header.heading>
                        <vibe:header.subheading>{{ __('docs/header.basic_usage.subheading') }}</vibe:header.subheading>
                    </div>
                    <vibe:header.actions>
                        <vibe:button variant="secondary">{{ __('docs/header.basic_usage.export_btn') }}</vibe:button>
                        <vibe:button variant="primary">{{ __('docs/header.basic_usage.create_btn') }}</vibe:button>
                    </vibe:header.actions>
                </vibe:header>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Padding Sizes --}}
    <x-docs.ui.section
        id="sizes"
        :title="__('docs/header.sizes.title')"
        :description="__('docs/header.sizes.desc')"
        divider
    >
        <vibe:preview vibe:toc:ignore :title="__('docs/header.sizes.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:header size="sm" class="rounded-xl border">
    <div>
        <\vibe:header.heading>Small Header</\vibe:header.heading>
        <\vibe:header.subheading>Compact padding for drawers or modals.</\vibe:header.subheading>
    </div>
    <\vibe:header.actions><\vibe:badge variant="outline" class="font-mono">size="sm"</\vibe:badge></\vibe:header.actions>
</\vibe:header>

<\vibe:header size="default" class="rounded-xl border">
    <div>
        <\vibe:header.heading>Default Header</\vibe:header.heading>
        <\vibe:header.subheading>Standard responsive page spacing.</\vibe:header.subheading>
    </div>
    <\vibe:header.actions><\vibe:badge variant="outline" class="font-mono">size="default"</\vibe:badge></\vibe:header.actions>
</\vibe:header>

<\vibe:header size="lg" class="rounded-xl border">
    <div>
        <\vibe:header.heading>Large Header</\vibe:header.heading>
        <\vibe:header.subheading>Spacious layout for top-level hubs.</\vibe:header.subheading>
    </div>
    <\vibe:header.actions><\vibe:badge variant="outline" class="font-mono">size="lg"</\vibe:badge></\vibe:header.actions>
</\vibe:header>
            </vibe:preview.code>

            <div class="w-full space-y-4" vibe:toc:ignore>
                @foreach ([
                    ['size' => 'sm', 'title' => __('docs/header.sizes.small_title'), 'sub' => __('docs/header.sizes.small_sub')],
                    ['size' => 'default', 'title' => __('docs/header.sizes.default_title'), 'sub' => __('docs/header.sizes.default_sub')],
                    ['size' => 'lg', 'title' => __('docs/header.sizes.large_title'), 'sub' => __('docs/header.sizes.large_sub')],
                ] as $h)
                    <vibe:header size="{{ $h['size'] }}" class="rounded-xl border">
                        <div>
                            <vibe:header.heading vibe:toc:ignore>{{ $h['title'] }}</vibe:header.heading>
                            <vibe:header.subheading>{{ $h['sub'] }}</vibe:header.subheading>
                        </div>
                        <vibe:header.actions>
                            <vibe:badge variant="outline" class="font-mono">size="{{ $h['size'] }}"</vibe:badge>
                        </vibe:header.actions>
                    </vibe:header>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Color Variants --}}
    <x-docs.ui.section
        id="variants"
        :title="__('docs/header.variants.title')"
        :description="__('docs/header.variants.desc')"
        divider
    >
        <vibe:preview vibe:toc:ignore :title="__('docs/header.variants.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:header variant="default" class="rounded-xl border">
    <div>
        <\vibe:header.heading>Default Variant</\vibe:header.heading>
        <\vibe:header.subheading>Card surface background.</\vibe:header.subheading>
    </div>
    <\vibe:header.actions><\vibe:badge variant="secondary" class="font-mono">default</\vibe:badge></\vibe:header.actions>
</\vibe:header>

<\vibe:header variant="header" class="rounded-xl border">
    <div>
        <\vibe:header.heading>Header Variant</\vibe:header.heading>
        <\vibe:header.subheading>Dedicated header surface token.</\vibe:header.subheading>
    </div>
    <\vibe:header.actions><\vibe:badge variant="secondary" class="font-mono">header</\vibe:badge></\vibe:header.actions>
</\vibe:header>

<\vibe:header variant="muted" class="rounded-xl border">
    <div>
        <\vibe:header.heading>Muted Variant</\vibe:header.heading>
        <\vibe:header.subheading>Subtle neutral background.</\vibe:header.subheading>
    </div>
    <\vibe:header.actions><\vibe:badge variant="secondary" class="font-mono">muted</\vibe:badge></\vibe:header.actions>
</\vibe:header>
            </vibe:preview.code>

            <div class="w-full space-y-4" vibe:toc:ignore>
                @foreach ([
                    ['variant' => 'default', 'label' => __('docs/header.variants.card_label')],
                    ['variant' => 'header', 'label' => __('docs/header.variants.header_label')],
                    ['variant' => 'muted', 'label' => __('docs/header.variants.muted_label')],
                ] as $v)
                    <vibe:header variant="{{ $v['variant'] }}" class="rounded-xl border">
                        <div>
                            <vibe:header.heading vibe:toc:ignore>{{ $v['label'] }}</vibe:header.heading>
                            <vibe:header.subheading>{{ __('docs/header.basic_usage.subheading') }}</vibe:header.subheading>
                        </div>
                        <vibe:header.actions>
                            <vibe:badge variant="secondary" class="font-mono">{{ $v['variant'] }}</vibe:badge>
                        </vibe:header.actions>
                    </vibe:header>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Sticky Scroll Glassmorphism --}}
    <x-docs.ui.section
        id="sticky"
        :title="__('docs/header.sticky.title')"
        :description="__('docs/header.sticky.desc')"
        divider
    >
        <vibe:preview vibe:toc:ignore :title="__('docs/header.sticky.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:header variant="sticky" :threshold="10">
    <div>
        <\vibe:header.heading>{{ __('docs/header.sticky.sticky_heading') }}</\vibe:header.heading>
        <\vibe:header.subheading>{{ __('docs/header.sticky.sticky_sub') }}</\vibe:header.subheading>
    </div>
    <\vibe:header.actions>
        <\vibe:button variant="primary">{{ __('docs/header.sticky.save_btn') }}</\vibe:button>
    </\vibe:header.actions>
</\vibe:header>
            </vibe:preview.code>

            <div class="w-full h-56 overflow-y-auto rounded-xl border border-border bg-muted/10 relative" vibe:toc:ignore>
                <vibe:header variant="sticky" size="sm" :threshold="10">
                    <div>
                        <vibe:header.heading vibe:toc:ignore>{{ __('docs/header.sticky.sticky_heading') }}</vibe:header.heading>
                        <vibe:header.subheading>{{ __('docs/header.sticky.sticky_sub') }}</vibe:header.subheading>
                    </div>
                    <vibe:header.actions>
                        <vibe:button size="xs" variant="primary">{{ __('docs/header.sticky.save_btn') }}</vibe:button>
                    </vibe:header.actions>
                </vibe:header>

                <div class="p-6 space-y-6 text-xs text-muted-foreground">
                    <p>{!! \App\Support\DocsText::inline(__('docs/header.sticky.hint')) !!}</p>
                    <div class="h-24 rounded-lg bg-card border border-border/60"></div>
                    <div class="h-24 rounded-lg bg-card border border-border/60"></div>
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Rich Composition --}}
    <x-docs.ui.section
        id="rich-composition"
        :title="__('docs/header.rich_composition.title')"
        :description="__('docs/header.rich_composition.desc')"
        divider
    >
        <vibe:preview vibe:toc:ignore :title="__('docs/header.rich_composition.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:header class="rounded-xl border">
    <div class="flex items-center gap-3.5">
        <\vibe:avatar name="{{ __('docs/header.rich_composition.user_name') }}" size="md" />
        <div>
            <div class="flex items-center gap-2">
                <\vibe:header.heading>{{ __('docs/header.rich_composition.user_name') }}</\vibe:header.heading>
                <\vibe:badge variant="success">{{ __('docs/header.rich_composition.status') }}</\vibe:badge>
            </div>
            <\vibe:header.subheading>{{ __('docs/header.rich_composition.user_role') }}</\vibe:header.subheading>
        </div>
    </div>
    <\vibe:header.actions>
        <\vibe:button variant="secondary">{{ __('docs/header.rich_composition.settings') }}</\vibe:button>
        <\vibe:button variant="primary">{{ __('docs/header.rich_composition.edit_profile') }}</\vibe:button>
    </\vibe:header.actions>
</\vibe:header>
            </vibe:preview.code>

            <div class="w-full" vibe:toc:ignore>
                <vibe:header class="rounded-xl border">
                    <div class="flex items-center gap-3.5">
                        <vibe:avatar :name="__('docs/header.rich_composition.user_name')" size="md" />
                        <div>
                            <div class="flex items-center gap-2">
                                <vibe:header.heading vibe:toc:ignore>{{ __('docs/header.rich_composition.user_name') }}</vibe:header.heading>
                                <vibe:badge variant="success">{{ __('docs/header.rich_composition.status') }}</vibe:badge>
                            </div>
                            <vibe:header.subheading>{{ __('docs/header.rich_composition.user_role') }}</vibe:header.subheading>
                        </div>
                    </div>
                    <vibe:header.actions>
                        <vibe:button variant="secondary">{{ __('docs/header.rich_composition.settings') }}</vibe:button>
                        <vibe:button variant="primary">{{ __('docs/header.rich_composition.edit_profile') }}</vibe:button>
                    </vibe:header.actions>
                </vibe:header>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/header.api.title')"
        :description="__('docs/header.api.desc')"
    >
        <div class="space-y-8">
            <div class="space-y-3">
                <h3 id="api-header-props" class="text-base font-semibold text-foreground">{{ __('docs/header.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/header.api.main_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-header-subcomponents" class="text-base font-semibold text-foreground">{{ __('docs/header.api.sub_title') }}</h3>
                <x-docs.ui.props-table mode="events" :headers="__('docs/header.api.sub_headers')" :items="__('docs/header.api.subcomponents')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
