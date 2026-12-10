<x-docs.ui.page
    :title="__('docs/input_sub.quantity.seo_title')"
    :description="__('docs/input_sub.quantity.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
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
        currentRoute="docs.input.quantity"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/input_sub.quantity.hero_preview.title')">
        <vibe:preview.code>
<\vibe:input.quantity
    label="{{ __('docs/input_sub.quantity.hero_preview.label') }}"
    name="qty"
    :value="1"
    :min="1"
    :max="99"
    description="{{ __('docs/input_sub.quantity.hero_preview.desc_text') }}"
/>
        </vibe:preview.code>
        <div class="w-full max-w-xs">
            <vibe:input.quantity
                :label="__('docs/input_sub.quantity.hero_preview.label')"
                name="qty_hero"
                :value="1"
                :min="1"
                :max="99"
                :description="__('docs/input_sub.quantity.hero_preview.desc_text')"
            />
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/input_sub.common.installation.title')"
        :description="__('docs/input_sub.common.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/input_sub.common.installation.cli_title')"
            code="php artisan vibe:component input"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/input_sub.common.usage.title')"
        :description="__('docs/input_sub.quantity.usage.desc')"
        divider
    >
        <vibe:highlight
            language="blade"
            :title="__('docs/input_sub.common.usage.blade_title')"
        >
<\vibe:input.quantity name="qty" :value="1" :min="1" :max="99" />
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- Example 1: Size --}}
    <x-docs.ui.section
        id="size"
        :title="__('docs/input_sub.quantity.sections.size.title')"
        :description="__('docs/input_sub.quantity.sections.size.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.quantity.sections.size.preview_title')">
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

    {{-- Example 2: Variants --}}
    <x-docs.ui.section
        id="variants"
        :title="__('docs/input_sub.quantity.sections.variants.title')"
        :description="__('docs/input_sub.quantity.sections.variants.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.quantity.sections.variants.preview_title')">
            <vibe:preview.code>
<\vibe:input.quantity variant="default" :value="2" />
<\vibe:input.quantity variant="outline" :value="2" />
<\vibe:input.quantity variant="filled" :value="2" />
<\vibe:input.quantity variant="ghost" :value="2" />
            </vibe:preview.code>
            <div class="w-full max-w-sm space-y-3">
                @foreach (['default', 'outline', 'filled', 'ghost'] as $var)
                    <div class="space-y-1">
                        <span class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">variant="{{ $var }}"</span>
                        <vibe:input.quantity :name="'qty_var_' . $var" :variant="$var" :value="2" />
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 3: Layout Variations --}}
    <x-docs.ui.section
        id="layouts"
        :title="__('docs/input_sub.quantity.sections.layouts.title')"
        :description="__('docs/input_sub.quantity.sections.layouts.desc')"
        divider
    >
        <div class="space-y-6">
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

    {{-- Example 4: Units & Steps --}}
    <x-docs.ui.section
        id="units-and-steps"
        :title="__('docs/input_sub.quantity.sections.units.title')"
        :description="__('docs/input_sub.quantity.sections.units.desc')"
        divider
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

    {{-- Example 5: Continuous Hold & Keyboard --}}
    <x-docs.ui.section
        id="interactions"
        :title="__('docs/input_sub.quantity.sections.interactions.title')"
        :description="__('docs/input_sub.quantity.sections.interactions.desc')"
        divider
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

    {{-- Example 6: Disabled, Readonly & Error --}}
    <x-docs.ui.section
        id="states"
        :title="__('docs/input_sub.quantity.sections.states.title')"
        :description="__('docs/input_sub.quantity.sections.states.desc')"
        divider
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

    {{-- Example 7: Real-World Cases --}}
    <x-docs.ui.section
        id="real-world-examples"
        :title="__('docs/input_sub.quantity.sections.cart_cases.title')"
        :description="__('docs/input_sub.quantity.sections.cart_cases.desc')"
        divider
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
            <\vibe:input.quantity layout="gap" class="rounded-full" :value="2" :min="1" :max="10" />
        </div>
    </div>

    <div class="p-4 bg-card rounded-xl border border-border flex items-center justify-between gap-4">
        <div>
            <h4 class="text-sm font-semibold">{{ __('docs/input_sub.quantity.sections.cart_cases.guest_title') }}</h4>
            <p class="text-xs text-muted-foreground">{{ __('docs/input_sub.quantity.sections.cart_cases.guest_sub') }}</p>
        </div>
        <div class="w-36">
            <\vibe:input.quantity layout="subtle" unit="{{ __('docs/input_sub.quantity.sections.cart_cases.guest_unit') }}" :value="2" :min="1" :max="8" />
        </div>
    </div>
</div>
            </vibe:preview.code>
            <div class="w-full max-w-md space-y-4">
                <div class="p-4 bg-card rounded-xl border border-border flex items-center justify-between gap-4 shadow-2xs">
                    <div class="min-w-0">
                        <h4 vibe:toc:ignore class="text-sm font-semibold text-foreground truncate">{{ __('docs/input_sub.quantity.sections.cart_cases.item_title') }}</h4>
                        <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/input_sub.quantity.sections.cart_cases.item_sub') }}</p>
                        <span class="text-xs font-bold text-primary mt-1 inline-block tabular-nums">Rp 38.000</span>
                    </div>
                    <div class="w-36 shrink-0">
                        <vibe:input.quantity layout="gap" class="rounded-full" :value="2" :min="1" :max="10" />
                    </div>
                </div>

                <div class="p-4 bg-card rounded-xl border border-border flex items-center justify-between gap-4 shadow-2xs">
                    <div class="min-w-0">
                        <h4 vibe:toc:ignore class="text-sm font-semibold text-foreground truncate">{{ __('docs/input_sub.quantity.sections.cart_cases.guest_title') }}</h4>
                        <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/input_sub.quantity.sections.cart_cases.guest_sub') }}</p>
                    </div>
                    <div class="w-36 shrink-0">
                        <vibe:input.quantity layout="subtle" :unit="__('docs/input_sub.quantity.sections.cart_cases.guest_unit')" :value="2" :min="1" :max="8" />
                    </div>
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/input_sub.common.api.title')"
        :description="__('docs/input_sub.quantity.api.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-input-quantity" class="text-base font-semibold text-foreground">{{ __('docs/input_sub.quantity.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/input_sub.quantity.api.props')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
