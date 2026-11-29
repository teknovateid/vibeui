<x-docs.ui.page
    :title="__('docs/input_sub.quantity.seo_title')"
    :description="__('docs/input_sub.quantity.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/input_sub.common.home'), 'url' => '/'],
        ['name' => __('docs/input_sub.common.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/input_sub.common.input'), 'url' => route('docs.input.index')],
        ['name' => __('docs/input_sub.quantity.breadcrumb'), 'url' => route('docs.input.quantity')],
    ]"
    currentRoute="docs.input.quantity"
>
    <x-docs.ui.hero
        :badge="__('docs/input_sub.common.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:input.quantity"
        :group="__('docs/input_sub.quantity.sub_badge')"
        :title="__('docs/input_sub.quantity.title')"
        :description="__('docs/input_sub.quantity.description')"
    />

    {{-- 1. Basic Usage --}}
    <x-docs.ui.section
        id="penggunaan-dasar"
        :title="__('docs/input_sub.quantity.sections.basic.title')"
        :description="__('docs/input_sub.quantity.sections.basic.desc')"
    >
        <vibe:preview :title="__('docs/input_sub.quantity.sections.basic.preview_title')">
            <vibe:preview.code>
<\vibe:input.quantity
    label="{{ __('docs/input_sub.quantity.sections.basic.label') }}"
    name="qty"
    :value="1"
    :min="1"
    :max="99"
    description="{{ __('docs/input_sub.quantity.sections.basic.desc_text') }}"
/>
            </vibe:preview.code>
            <div class="w-full max-w-xs">
                <vibe:input.quantity
                    :label="__('docs/input_sub.quantity.sections.basic.label')"
                    name="qty_demo"
                    :value="1"
                    :min="1"
                    :max="99"
                    :description="__('docs/input_sub.quantity.sections.basic.desc_text')"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Layout Variations --}}
    <x-docs.ui.section
        id="pilihan-layout"
        :title="__('docs/input_sub.quantity.sections.layouts.title')"
        :description="__('docs/input_sub.quantity.sections.layouts.desc')"
        :divider="true"
    >
        {{-- A. Gap --}}
        <div id="layout-gap" class="space-y-3">
            <h3 class="text-base font-semibold text-foreground">{{ __('docs/input_sub.quantity.sections.layouts.gap_title') }}</h3>
            <p class="text-sm text-muted-foreground">{!! __('docs/input_sub.quantity.sections.layouts.gap_desc') !!}</p>
            <vibe:preview :title="__('docs/input_sub.quantity.sections.layouts.gap_preview')">
                <vibe:preview.code>
<\vibe:input.quantity label="{{ __('docs/input_sub.quantity.sections.layouts.gap_square') }}" layout="gap" :value="2" :min="1" :max="20" />
<\vibe:input.quantity label="{{ __('docs/input_sub.quantity.sections.layouts.gap_pill') }}" layout="gap" class="rounded-full" :value="5" :min="1" :max="50" />
                </vibe:preview.code>
                <div class="w-full max-w-sm space-y-5">
                    <vibe:input.quantity :label="__('docs/input_sub.quantity.sections.layouts.gap_square')" layout="gap" :value="2" :min="1" :max="20" />
                    <vibe:input.quantity :label="__('docs/input_sub.quantity.sections.layouts.gap_pill')" layout="gap" class="rounded-full" :value="5" :min="1" :max="50" />
                </div>
            </vibe:preview>
        </div>

        {{-- B. Subtle --}}
        <div id="layout-subtle" class="space-y-3 pt-4">
            <h3 class="text-base font-semibold text-foreground">{{ __('docs/input_sub.quantity.sections.layouts.subtle_title') }}</h3>
            <p class="text-sm text-muted-foreground">{!! __('docs/input_sub.quantity.sections.layouts.subtle_desc') !!}</p>
            <vibe:preview :title="__('docs/input_sub.quantity.sections.layouts.subtle_preview')">
                <vibe:preview.code>
<\vibe:input.quantity label="{{ __('docs/input_sub.quantity.sections.layouts.subtle_std') }}" layout="subtle" :value="3" :min="1" />
<\vibe:input.quantity label="{{ __('docs/input_sub.quantity.sections.layouts.subtle_pill') }}" layout="subtle" class="rounded-full" :value="8" :min="1" />
                </vibe:preview.code>
                <div class="w-full max-w-sm space-y-5">
                    <vibe:input.quantity :label="__('docs/input_sub.quantity.sections.layouts.subtle_std')" layout="subtle" :value="3" :min="1" />
                    <vibe:input.quantity :label="__('docs/input_sub.quantity.sections.layouts.subtle_pill')" layout="subtle" class="rounded-full" :value="8" :min="1" />
                </div>
            </vibe:preview>
        </div>

        {{-- C. Grouped & Stacked --}}
        <div id="layout-grouped-stacked" class="space-y-3 pt-4">
            <h3 class="text-base font-semibold text-foreground">{{ __('docs/input_sub.quantity.sections.layouts.grouped_title') }}</h3>
            <p class="text-sm text-muted-foreground">{!! __('docs/input_sub.quantity.sections.layouts.grouped_desc') !!}</p>
            <vibe:preview :title="__('docs/input_sub.quantity.sections.layouts.grouped_preview')">
                <vibe:preview.code>
<\vibe:input.quantity label="{{ __('docs/input_sub.quantity.sections.layouts.grouped_label') }}" layout="grouped" :value="5" :min="1" />
<\vibe:input.quantity label="{{ __('docs/input_sub.quantity.sections.layouts.stacked_label') }}" layout="stacked" :value="10" :min="0" />
                </vibe:preview.code>
                <div class="w-full max-w-sm space-y-5">
                    <vibe:input.quantity :label="__('docs/input_sub.quantity.sections.layouts.grouped_label')" layout="grouped" :value="5" :min="1" />
                    <vibe:input.quantity :label="__('docs/input_sub.quantity.sections.layouts.stacked_label')" layout="stacked" :value="10" :min="0" />
                </div>
            </vibe:preview>
        </div>
    </x-docs.ui.section>

    {{-- 3. Sizes --}}
    <x-docs.ui.section
        id="skala-ukuran"
        :title="__('docs/input_sub.quantity.sections.sizes.title')"
        :description="__('docs/input_sub.quantity.sections.sizes.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.quantity.sections.sizes.preview_title')">
            <vibe:preview.code>
<\vibe:input.quantity size="xs" label="XS (28px)" :value="1" />
<\vibe:input.quantity size="sm" label="SM (32px)" :value="2" />
<\vibe:input.quantity size="md" label="MD (36px)" :value="4" />
<\vibe:input.quantity size="lg" label="LG (40px)" :value="8" />
<\vibe:input.quantity size="xl" label="XL (44px)" :value="16" />
            </vibe:preview.code>
            <div class="w-full max-w-sm space-y-4">
                <vibe:input.quantity size="xs" label="XS (28px)" :value="1" />
                <vibe:input.quantity size="sm" label="SM (32px)" :value="2" />
                <vibe:input.quantity size="md" label="MD (36px)" :value="4" />
                <vibe:input.quantity size="lg" label="LG (40px)" :value="8" />
                <vibe:input.quantity size="xl" label="XL (44px)" :value="16" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Units & Steps --}}
    <x-docs.ui.section
        id="satuan-dan-step"
        :title="__('docs/input_sub.quantity.sections.units.title')"
        :description="__('docs/input_sub.quantity.sections.units.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.quantity.sections.units.preview_title')">
            <vibe:preview.code>
<\vibe:input.quantity label="{{ __('docs/input_sub.quantity.sections.units.pcs_label') }}" unit="pcs" :value="12" :min="1" />
<\vibe:input.quantity label="{{ __('docs/input_sub.quantity.sections.units.kg_label') }}" unit="kg" :step="0.5" :value="1.5" :min="0.5" :max="25" />
            </vibe:preview.code>
            <div class="w-full max-w-sm space-y-5">
                <vibe:input.quantity :label="__('docs/input_sub.quantity.sections.units.pcs_label')" unit="pcs" :value="12" :min="1" />
                <vibe:input.quantity :label="__('docs/input_sub.quantity.sections.units.kg_label')" unit="kg" :step="0.5" :value="1.5" :min="0.5" :max="25" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Continuous Hold & Keyboard --}}
    <x-docs.ui.section
        id="interaksi-kontrol"
        :title="__('docs/input_sub.quantity.sections.interactions.title')"
        :description="__('docs/input_sub.quantity.sections.interactions.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.quantity.sections.interactions.preview_title')">
            <vibe:preview.code>
<\vibe:input.quantity
    label="{{ __('docs/input_sub.quantity.sections.interactions.label') }}"
    description="{{ __('docs/input_sub.quantity.sections.interactions.desc_text') }}"
    :value="100"
    :step="5"
    :min="0"
    :max="1000"
/>
            </vibe:preview.code>
            <div class="w-full max-w-sm">
                <vibe:input.quantity
                    :label="__('docs/input_sub.quantity.sections.interactions.label')"
                    :description="__('docs/input_sub.quantity.sections.interactions.desc_text')"
                    :value="100"
                    :step="5"
                    :min="0"
                    :max="1000"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Disabled, Readonly & Error --}}
    <x-docs.ui.section
        id="state-komponen"
        :title="__('docs/input_sub.quantity.sections.states.title')"
        :description="__('docs/input_sub.quantity.sections.states.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.quantity.sections.states.preview_title')">
            <vibe:preview.code>
<\vibe:input.quantity label="{{ __('docs/input_sub.quantity.sections.states.disabled_label') }}" :value="0" disabled />
<\vibe:input.quantity label="{{ __('docs/input_sub.quantity.sections.states.readonly_label') }}" :value="5" readonly />
<\vibe:input.quantity
    label="{{ __('docs/input_sub.quantity.sections.states.error_label') }}"
    :value="15"
    error="{{ __('docs/input_sub.quantity.sections.states.error_msg') }}"
/>
            </vibe:preview.code>
            <div class="w-full max-w-sm space-y-5">
                <vibe:input.quantity :label="__('docs/input_sub.quantity.sections.states.disabled_label')" :value="0" disabled />
                <vibe:input.quantity :label="__('docs/input_sub.quantity.sections.states.readonly_label')" :value="5" readonly />
                <vibe:input.quantity
                    :label="__('docs/input_sub.quantity.sections.states.error_label')"
                    :value="15"
                    :error="__('docs/input_sub.quantity.sections.states.error_msg')"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 7. Real-World Cases --}}
    <x-docs.ui.section
        id="kasus-cart"
        :title="__('docs/input_sub.quantity.sections.cart_cases.title')"
        :description="__('docs/input_sub.quantity.sections.cart_cases.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.quantity.sections.cart_cases.preview_title')">
            <vibe:preview.code>
<div class="space-y-4">
    <div class="p-4 bg-card rounded-xl border border-border flex items-center justify-between gap-4">
        <div>
            <h4 class="text-sm font-semibold">{{ __('docs/input_sub.quantity.sections.cart_cases.item_title') }}</h4>
            <p class="text-xs text-muted-foreground">{{ __('docs/input_sub.quantity.sections.cart_cases.item_sub') }}</p>
            <span class="text-xs font-bold text-primary">Rp 38.000</span>
        </div>
        <div class="w-36">
            <\vibe:input.quantity size="sm" layout="gap" class="rounded-full" :value="2" :min="1" :max="10" />
        </div>
    </div>

    <div class="p-4 bg-card rounded-xl border border-border flex items-center justify-between gap-4">
        <div>
            <h4 class="text-sm font-semibold">{{ __('docs/input_sub.quantity.sections.cart_cases.guest_title') }}</h4>
            <p class="text-xs text-muted-foreground">{{ __('docs/input_sub.quantity.sections.cart_cases.guest_sub') }}</p>
        </div>
        <div class="w-36">
            <\vibe:input.quantity size="sm" layout="subtle" unit="{{ __('docs/input_sub.quantity.sections.cart_cases.guest_unit') }}" :value="2" :min="1" :max="8" />
        </div>
    </div>
</div>
            </vibe:preview.code>
            <div class="w-full max-w-md space-y-4">
                <div class="p-4 bg-card rounded-xl border border-border flex items-center justify-between gap-4 shadow-2xs">
                    <div class="min-w-0">
                        <h4 class="text-sm font-semibold text-foreground truncate">{{ __('docs/input_sub.quantity.sections.cart_cases.item_title') }}</h4>
                        <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/input_sub.quantity.sections.cart_cases.item_sub') }}</p>
                        <span class="text-xs font-bold text-primary mt-1 inline-block tabular-nums">Rp 38.000</span>
                    </div>
                    <div class="w-36 shrink-0">
                        <vibe:input.quantity size="sm" layout="gap" class="rounded-full" :value="2" :min="1" :max="10" />
                    </div>
                </div>

                <div class="p-4 bg-card rounded-xl border border-border flex items-center justify-between gap-4 shadow-2xs">
                    <div class="min-w-0">
                        <h4 class="text-sm font-semibold text-foreground truncate">{{ __('docs/input_sub.quantity.sections.cart_cases.guest_title') }}</h4>
                        <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/input_sub.quantity.sections.cart_cases.guest_sub') }}</p>
                    </div>
                    <div class="w-36 shrink-0">
                        <vibe:input.quantity size="sm" layout="subtle" :unit="__('docs/input_sub.quantity.sections.cart_cases.guest_unit')" :value="2" :min="1" :max="8" />
                    </div>
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 8. Props Reference --}}
    <x-docs.ui.section
        id="daftar-props"
        :title="__('docs/input_sub.quantity.sections.props.title')"
        :description="__('docs/input_sub.quantity.sections.props.desc')"
        :divider="true"
    >
        <x-docs.ui.props-table :items="__('docs/input_sub.quantity.props_items')" />
    </x-docs.ui.section>
</x-docs.ui.page>
