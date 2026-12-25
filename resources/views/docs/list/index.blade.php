<x-docs.ui.page
    :title="__('docs/list.title')"
    :description="__('docs/list.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/list.title'), 'url' => route('docs.list.index')],
    ]"
    currentRoute="docs.list.index"
>
    <x-docs.ui.hero
        :badge="__('docs/list.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:list"
        :group="__('docs/list.group')"
        :title="__('docs/list.title')"
        :description="__('docs/list.description')"
        currentRoute="docs.list.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/list.hero_preview.title')" minHeight="260px">
        <vibe:preview.code>
<\vibe:list hover class="max-w-lg">
    <\vibe:list.header>
        {{ __('docs/list.hero_preview.header') }}
        <x-slot:actions>{{ __('docs/list.hero_preview.header_count') }}</x-slot:actions>
    </\vibe:list.header>
    <\vibe:list.item title="{{ __('docs/list.hero_preview.n_name') }}" description="{{ __('docs/list.hero_preview.n_role') }}">
        <x-slot:leading>
            <\vibe:avatar size="sm" initials="NP" />
        </x-slot:leading>
        <x-slot:trailing>
            <\vibe:badge variant="primary" size="sm">{{ __('docs/list.hero_preview.n_badge') }}</\vibe:badge>
        </x-slot:trailing>
    </\vibe:list.item>
    <\vibe:list.item title="{{ __('docs/list.hero_preview.r_name') }}" description="{{ __('docs/list.hero_preview.r_role') }}">
        <x-slot:leading>
            <\vibe:avatar size="sm" initials="RP" />
        </x-slot:leading>
        <x-slot:trailing>
            <\vibe:badge variant="secondary" size="sm">{{ __('docs/list.hero_preview.r_badge') }}</\vibe:badge>
        </x-slot:trailing>
    </\vibe:list.item>
    <\vibe:list.item title="{{ __('docs/list.hero_preview.s_name') }}" description="{{ __('docs/list.hero_preview.s_role') }}">
        <x-slot:leading>
            <\vibe:avatar size="sm" initials="SA" />
        </x-slot:leading>
        <x-slot:trailing>
            <\vibe:badge variant="secondary" size="sm">{{ __('docs/list.hero_preview.s_badge') }}</\vibe:badge>
        </x-slot:trailing>
    </\vibe:list.item>
</\vibe:list>
        </vibe:preview.code>

        <div class="w-full max-w-lg mx-auto">
            <vibe:list hover>
                <vibe:list.header>
                    {{ __('docs/list.hero_preview.header') }}
                    <x-slot:actions>{{ __('docs/list.hero_preview.header_count') }}</x-slot:actions>
                </vibe:list.header>
                <vibe:list.item :title="__('docs/list.hero_preview.n_name')" :description="__('docs/list.hero_preview.n_role')">
                    <x-slot:leading>
                        <vibe:avatar size="sm" initials="NP" />
                    </x-slot:leading>
                    <x-slot:trailing>
                        <vibe:badge variant="primary" size="sm">{{ __('docs/list.hero_preview.n_badge') }}</vibe:badge>
                    </x-slot:trailing>
                </vibe:list.item>
                <vibe:list.item :title="__('docs/list.hero_preview.r_name')" :description="__('docs/list.hero_preview.r_role')">
                    <x-slot:leading>
                        <vibe:avatar size="sm" initials="RP" />
                    </x-slot:leading>
                    <x-slot:trailing>
                        <vibe:badge variant="secondary" size="sm">{{ __('docs/list.hero_preview.r_badge') }}</vibe:badge>
                    </x-slot:trailing>
                </vibe:list.item>
                <vibe:list.item :title="__('docs/list.hero_preview.s_name')" :description="__('docs/list.hero_preview.s_role')">
                    <x-slot:leading>
                        <vibe:avatar size="sm" initials="SA" />
                    </x-slot:leading>
                    <x-slot:trailing>
                        <vibe:badge variant="secondary" size="sm">{{ __('docs/list.hero_preview.s_badge') }}</vibe:badge>
                    </x-slot:trailing>
                </vibe:list.item>
            </vibe:list>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/list.installation.title')"
        :description="__('docs/list.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/list.installation.cli_title')"
            code="php artisan vibe:component list"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/list.usage.title')"
        :description="__('docs/list.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/list.usage.blade_title')">
<\vibe:list>
    <\vibe:list.item title="{{ __('docs/list.usage.item_1_title') }}" description="{{ __('docs/list.usage.item_1_desc') }}" />
    <\vibe:list.item title="{{ __('docs/list.usage.item_2_title') }}" description="{{ __('docs/list.usage.item_2_desc') }}" />
</\vibe:list>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- Variants --}}
    <x-docs.ui.section
        id="variants"
        :title="__('docs/list.variants.title')"
        :description="__('docs/list.variants.desc')"
        divider
    >
        <vibe:preview :title="__('docs/list.variants.preview_title')" minHeight="240px">
            <vibe:preview.code>
@foreach (['divided', 'bordered', 'flush', 'default'] as $v)
    <\vibe:list variant="{{ $v }}">
        <\vibe:list.item title="{{ __('docs/list.variants.item_a') }}" />
        <\vibe:list.item title="{{ __('docs/list.variants.item_b') }}" />
    </\vibe:list>
@endforeach
            </vibe:preview.code>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full">
                @foreach (['divided', 'bordered', 'flush', 'default'] as $variant)
                    <div class="space-y-2">
                        <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">{{ $variant }}</p>
                        <vibe:list :variant="$variant">
                            <vibe:list.item :title="__('docs/list.variants.item_a')" />
                            <vibe:list.item :title="__('docs/list.variants.item_b')" />
                        </vibe:list>
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Sizes --}}
    <x-docs.ui.section
        id="sizes"
        :title="__('docs/list.sizes.title')"
        :description="__('docs/list.sizes.desc')"
        divider
    >
        <vibe:preview :title="__('docs/list.sizes.preview_title')" minHeight="200px">
            <vibe:preview.code>
<\vibe:list size="sm">...</\vibe:list>
<\vibe:list size="md">...</\vibe:list>
<\vibe:list size="lg">...</\vibe:list>
            </vibe:preview.code>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 w-full">
                @foreach (['sm', 'md', 'lg'] as $sz)
                    <div class="space-y-2">
                        <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">{{ $sz }}</p>
                        <vibe:list :size="$sz">
                            <vibe:list.item :title="__('docs/list.sizes.row_title')" :description="__('docs/list.sizes.row_desc')" />
                            <vibe:list.item :title="__('docs/list.sizes.row_title')" :description="__('docs/list.sizes.row_desc')" />
                        </vibe:list>
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Markers --}}
    <x-docs.ui.section
        id="markers"
        :title="__('docs/list.markers.title')"
        :description="__('docs/list.markers.desc')"
        divider
    >
        <vibe:preview :title="__('docs/list.markers.preview_title')" minHeight="180px">
            <vibe:preview.code>
<\vibe:list as="ul" variant="default" marker="disc">
    <\vibe:list.item>{{ __('docs/list.markers.bullet_1') }}</\vibe:list.item>
    <\vibe:list.item>{{ __('docs/list.markers.bullet_2') }}</\vibe:list.item>
    <\vibe:list.item>{{ __('docs/list.markers.bullet_3') }}</\vibe:list.item>
</\vibe:list>

<\vibe:list as="ol" variant="default" marker="decimal">
    <\vibe:list.item>{{ __('docs/list.markers.step_1') }}</\vibe:list.item>
    <\vibe:list.item>{{ __('docs/list.markers.step_2') }}</\vibe:list.item>
    <\vibe:list.item>{{ __('docs/list.markers.step_3') }}</\vibe:list.item>
</\vibe:list>
            </vibe:preview.code>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 w-full max-w-2xl mx-auto">
                <vibe:list as="ul" variant="default" marker="disc" size="sm" class="text-sm text-foreground">
                    <vibe:list.item>{{ __('docs/list.markers.bullet_1') }}</vibe:list.item>
                    <vibe:list.item>{{ __('docs/list.markers.bullet_2') }}</vibe:list.item>
                    <vibe:list.item>{{ __('docs/list.markers.bullet_3') }}</vibe:list.item>
                </vibe:list>

                <vibe:list as="ol" variant="default" marker="decimal" size="sm" class="text-sm text-foreground">
                    <vibe:list.item>{{ __('docs/list.markers.step_1') }}</vibe:list.item>
                    <vibe:list.item>{{ __('docs/list.markers.step_2') }}</vibe:list.item>
                    <vibe:list.item>{{ __('docs/list.markers.step_3') }}</vibe:list.item>
                </vibe:list>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Interactive Links & States --}}
    <x-docs.ui.section
        id="interactive"
        :title="__('docs/list.interactive.title')"
        :description="__('docs/list.interactive.desc')"
        divider
    >
        <vibe:preview :title="__('docs/list.interactive.preview_title')" minHeight="220px">
            <vibe:preview.code>
<\vibe:list>
    <\vibe:list.item href="#interactive" active title="{{ __('docs/list.interactive.overview_title') }}" description="{{ __('docs/list.interactive.overview_desc') }}" />
    <\vibe:list.item href="#interactive" title="{{ __('docs/list.interactive.billing_title') }}" description="{{ __('docs/list.interactive.billing_desc') }}" />
    <\vibe:list.item disabled title="{{ __('docs/list.interactive.audit_title') }}" description="{{ __('docs/list.interactive.audit_desc') }}" />
</\vibe:list>
            </vibe:preview.code>

            <div class="w-full max-w-lg mx-auto">
                <vibe:list>
                    <vibe:list.item href="#interactive" :navigate="false" active :title="__('docs/list.interactive.overview_title')" :description="__('docs/list.interactive.overview_desc')">
                        <x-slot:trailing>
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m9 18 6-6-6-6"/></svg>
                        </x-slot:trailing>
                    </vibe:list.item>
                    <vibe:list.item href="#interactive" :navigate="false" :title="__('docs/list.interactive.billing_title')" :description="__('docs/list.interactive.billing_desc')">
                        <x-slot:trailing>
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m9 18 6-6-6-6"/></svg>
                        </x-slot:trailing>
                    </vibe:list.item>
                    <vibe:list.item disabled :title="__('docs/list.interactive.audit_title')" :description="__('docs/list.interactive.audit_desc')" />
                </vibe:list>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Description List --}}
    <x-docs.ui.section
        id="description-list"
        :title="__('docs/list.description_list.title')"
        :description="__('docs/list.description_list.desc')"
        divider
    >
        <vibe:preview :title="__('docs/list.description_list.preview_title')" minHeight="220px">
            <vibe:preview.code>
<\vibe:list as="dl">
    <\vibe:list.detail label="{{ __('docs/list.description_list.env_label') }}" value="{{ __('docs/list.description_list.env_value') }}" />
    <\vibe:list.detail label="{{ __('docs/list.description_list.region_label') }}" value="{{ __('docs/list.description_list.region_value') }}" />
    <\vibe:list.detail label="{{ __('docs/list.description_list.commit_label') }}">
        <code class="font-mono text-xs">{{ __('docs/list.description_list.commit_value') }}</code>
    </\vibe:list.detail>
    <\vibe:list.detail label="{{ __('docs/list.description_list.status_label') }}">
        <\vibe:badge variant="success" size="sm">{{ __('docs/list.description_list.status_value') }}</\vibe:badge>
    </\vibe:list.detail>
</\vibe:list>
            </vibe:preview.code>

            <div class="w-full max-w-lg mx-auto">
                <vibe:list as="dl">
                    <vibe:list.detail :label="__('docs/list.description_list.env_label')" :value="__('docs/list.description_list.env_value')" />
                    <vibe:list.detail :label="__('docs/list.description_list.region_label')" :value="__('docs/list.description_list.region_value')" />
                    <vibe:list.detail :label="__('docs/list.description_list.commit_label')">
                        <code class="font-mono text-xs">{{ __('docs/list.description_list.commit_value') }}</code>
                    </vibe:list.detail>
                    <vibe:list.detail :label="__('docs/list.description_list.status_label')">
                        <vibe:badge variant="success" size="sm">{{ __('docs/list.description_list.status_value') }}</vibe:badge>
                    </vibe:list.detail>
                </vibe:list>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Header & Empty State --}}
    <x-docs.ui.section
        id="header-empty"
        :title="__('docs/list.header_empty.title')"
        :description="__('docs/list.header_empty.desc')"
        divider
    >
        <vibe:preview :title="__('docs/list.header_empty.preview_title')" minHeight="200px">
            <vibe:preview.code>
<\vibe:list>
    <\vibe:list.header>{{ __('docs/list.header_empty.header') }}</\vibe:list.header>
    <\vibe:list.empty title="{{ __('docs/list.header_empty.empty_title') }}" description="{{ __('docs/list.header_empty.empty_desc') }}">
        <\vibe:button variant="secondary">{{ __('docs/list.header_empty.empty_cta') }}</\vibe:button>
    </\vibe:list.empty>
</\vibe:list>
            </vibe:preview.code>

            <div class="w-full max-w-lg mx-auto">
                <vibe:list>
                    <vibe:list.header>{{ __('docs/list.header_empty.header') }}</vibe:list.header>
                    <vibe:list.empty :title="__('docs/list.header_empty.empty_title')" :description="__('docs/list.header_empty.empty_desc')">
                        <vibe:button variant="secondary">{{ __('docs/list.header_empty.empty_cta') }}</vibe:button>
                    </vibe:list.empty>
                </vibe:list>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/list.api.title')"
        :description="__('docs/list.api.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-list" class="text-base font-semibold text-foreground">{{ __('docs/list.api.list_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/list.api.list_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-list-item" class="text-base font-semibold text-foreground">{{ __('docs/list.api.item_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/list.api.item_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-list-item-slots" class="text-base font-semibold text-foreground">{{ __('docs/list.api.item_slots_title') }}</h3>
                <x-docs.ui.props-table mode="slots" :items="__('docs/list.api.item_slots')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-list-detail" class="text-base font-semibold text-foreground">{{ __('docs/list.api.detail_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/list.api.detail_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-list-empty" class="text-base font-semibold text-foreground">{{ __('docs/list.api.empty_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/list.api.empty_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-list-header-slots" class="text-base font-semibold text-foreground">{{ __('docs/list.api.header_slots_title') }}</h3>
                <x-docs.ui.props-table mode="slots" :items="__('docs/list.api.header_slots')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
