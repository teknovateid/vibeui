<x-docs.ui.page
    :title="__('docs/input_sub.generate.seo_title')"
    :description="__('docs/input_sub.generate.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/input_sub.common.input'), 'url' => route('docs.input.index')],
        ['name' => __('docs/input_sub.generate.breadcrumb'), 'url' => route('docs.input.generate')],
    ]"
    currentRoute="docs.input.generate"
>
    <x-docs.ui.hero
        :badge="__('docs/input_sub.common.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:input.generate"
        :group="__('docs/input_sub.generate.sub_badge')"
        :title="__('docs/input_sub.generate.title')"
        :description="__('docs/input_sub.generate.description')"
        currentRoute="docs.input.generate"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/input_sub.generate.hero_preview.title')">
        <vibe:preview.code>
<\vibe:input.generate
    label="{{ __('docs/input_sub.generate.hero_preview.label') }}"
    description="{{ __('docs/input_sub.generate.hero_preview.desc_text') }}"
    prefix="VIBE-"
    :length="6"
    placeholder="{{ __('docs/input_sub.generate.hero_preview.placeholder') }}"
    copyable
    name="referral_code"
/>
        </vibe:preview.code>
        <div class="w-full max-w-md">
            <vibe:input.generate
                :label="__('docs/input_sub.generate.hero_preview.label')"
                :description="__('docs/input_sub.generate.hero_preview.desc_text')"
                prefix="VIBE-"
                :length="6"
                :placeholder="__('docs/input_sub.generate.hero_preview.placeholder')"
                copyable
                name="referral_code_hero"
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
        :description="__('docs/input_sub.generate.usage.desc')"
        divider
    >
        <vibe:highlight
            language="blade"
            :title="__('docs/input_sub.common.usage.blade_title')"
        >
<\vibe:input.generate name="code" prefix="VIBE-" />
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- Example 1: Size --}}
    <x-docs.ui.section
        id="size"
        :title="__('docs/input_sub.generate.sections.size.title')"
        :description="__('docs/input_sub.generate.sections.size.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.generate.sections.size.preview_title')">
            <vibe:preview.code>
<\vibe:input.generate size="xs" prefix="XS-" placeholder="Size XS" />
<\vibe:input.generate size="sm" prefix="SM-" placeholder="Size SM" />
<\vibe:input.generate size="md" prefix="MD-" placeholder="Size MD (Default)" />
<\vibe:input.generate size="lg" prefix="LG-" placeholder="Size LG" />
<\vibe:input.generate size="xl" prefix="XL-" placeholder="Size XL" />
            </vibe:preview.code>
            <div class="w-full max-w-md space-y-3">
                @foreach (['xs', 'sm', 'md', 'lg', 'xl'] as $sz)
                    <div class="space-y-1">
                        <span class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">size="{{ $sz }}"</span>
                        <vibe:input.generate :name="'gen_size_' . $sz" :size="$sz" :prefix="strtoupper($sz) . '-'" :placeholder="'Size ' . strtoupper($sz)" />
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 2: Variants --}}
    <x-docs.ui.section
        id="variants"
        :title="__('docs/input_sub.generate.sections.variants.title')"
        :description="__('docs/input_sub.generate.sections.variants.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.generate.sections.variants.preview_title')">
            <vibe:preview.code>
<\vibe:input.generate variant="primary" prefix="PRM-" placeholder="Primary Variant" />
<\vibe:input.generate variant="outline" prefix="OUT-" placeholder="Outline Variant" />
<\vibe:input.generate variant="filled" prefix="FLD-" placeholder="Filled Variant" />
<\vibe:input.generate variant="flush" prefix="FLS-" placeholder="Flush Variant" />
<\vibe:input.generate variant="ghost" prefix="GHO-" placeholder="Ghost Variant" />
            </vibe:preview.code>
            <div class="w-full max-w-md space-y-3">
                @foreach (['primary' => 'PRM-', 'outline' => 'OUT-', 'filled' => 'FLD-', 'flush' => 'FLS-', 'ghost' => 'GHO-'] as $var => $pre)
                    <div class="space-y-1">
                        <span class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">variant="{{ $var }}"</span>
                        <vibe:input.generate :name="'gen_var_' . $var" :variant="$var" :prefix="$pre" :placeholder="ucfirst($var) . ' Variant'" />
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 3: Custom Pattern Masking & Chunking --}}
    <x-docs.ui.section
        id="pattern-masking"
        :title="__('docs/input_sub.generate.sections.pattern.title')"
        :description="__('docs/input_sub.generate.sections.pattern.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.generate.sections.pattern.preview_title')">
            <vibe:preview.code>
<\vibe:input.generate
    label="{{ __('docs/input_sub.generate.sections.pattern.sku_label') }}"
    generator="pattern"
    pattern="SKU-####-@@@"
    placeholder="SKU-0000-XXX"
    name="sku_number"
/>

<\vibe:input.generate
    label="{{ __('docs/input_sub.generate.sections.pattern.license_label') }}"
    :length="12"
    chunk="4"
    separator="-"
    placeholder="XXXX-XXXX-XXXX"
    name="license_key"
/>
            </vibe:preview.code>
            <div class="w-full max-w-md space-y-4">
                <vibe:input.generate
                    :label="__('docs/input_sub.generate.sections.pattern.sku_label')"
                    generator="pattern"
                    pattern="SKU-####-@@@"
                    placeholder="SKU-0000-XXX"
                    name="sku_number"
                />
                <vibe:input.generate
                    :label="__('docs/input_sub.generate.sections.pattern.license_label')"
                    :length="12"
                    chunk="4"
                    separator="-"
                    placeholder="XXXX-XXXX-XXXX"
                    name="license_key"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 4: UUID v4 --}}
    <x-docs.ui.section
        id="uuid"
        :title="__('docs/input_sub.generate.sections.uuid.title')"
        :description="__('docs/input_sub.generate.sections.uuid.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.generate.sections.uuid.preview_title')">
            <vibe:preview.code>
<\vibe:input.generate
    label="{{ __('docs/input_sub.generate.sections.uuid.label') }}"
    generator="uuid"
    :uppercase="false"
    placeholder="xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx"
    copyable
    name="idempotency_key"
/>
            </vibe:preview.code>
            <div class="w-full max-w-md">
                <vibe:input.generate
                    :label="__('docs/input_sub.generate.sections.uuid.label')"
                    generator="uuid"
                    :uppercase="false"
                    placeholder="xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx"
                    copyable
                    name="idempotency_key"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 5: Real-Time API Uniqueness Check --}}
    <x-docs.ui.section
        id="availability-check"
        :title="__('docs/input_sub.generate.sections.availability.title')"
        :description="__('docs/input_sub.generate.sections.availability.desc')"
        divider
    >
        <div class="space-y-4">
            <vibe:preview :title="__('docs/input_sub.generate.sections.availability.preview_title')">
                <vibe:preview.code>
<\vibe:input.generate
    label="{{ __('docs/input_sub.generate.sections.availability.label') }}"
    description="{{ __('docs/input_sub.generate.sections.availability.desc_text') }}"
    prefix="PROMO-"
    :length="5"
    check-url="/docs/blade/input/generate/api/check"
    auto-check
    copyable
    name="voucher_check"
/>
                </vibe:preview.code>
                <div class="w-full max-w-md">
                    <vibe:input.generate
                        :label="__('docs/input_sub.generate.sections.availability.label')"
                        :description="__('docs/input_sub.generate.sections.availability.desc_text')"
                        prefix="PROMO-"
                        :length="5"
                        check-url="/docs/blade/input/generate/api/check"
                        auto-check
                        copyable
                        name="voucher_check"
                    />
                </div>
            </vibe:preview>

            <x-docs.ui.callout variant="info" :title="__('docs/input_sub.generate.sections.availability.json_title')">
                <p class="mb-3 text-xs leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/input_sub.generate.sections.availability.json_desc')) !!}</p>
                <vibe:highlight language="json" :title="__('docs/input_sub.generate.sections.availability.json_block_title')">
{
    "available": true,
    "code": "PROMO-7K9W2",
    "message": "Code 'PROMO-7K9W2' is available."
}
                </vibe:highlight>
            </x-docs.ui.callout>
        </div>
    </x-docs.ui.section>

    {{-- Example 6: Backend API Generation --}}
    <x-docs.ui.section
        id="server-generation"
        :title="__('docs/input_sub.generate.sections.server.title')"
        :description="__('docs/input_sub.generate.sections.server.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.generate.sections.server.preview_title')">
            <vibe:preview.code>
<\vibe:input.generate
    label="{{ __('docs/input_sub.generate.sections.server.label') }}"
    description="{{ __('docs/input_sub.generate.sections.server.desc_text') }}"
    url="/docs/blade/input/generate/api/code"
    method="POST"
    prefix="INV-2026-"
    :length="8"
    placeholder="{{ __('docs/input_sub.generate.sections.server.placeholder') }}"
    copyable
    name="invoice_number"
/>
            </vibe:preview.code>
            <div class="w-full max-w-md">
                <vibe:input.generate
                    :label="__('docs/input_sub.generate.sections.server.label')"
                    :description="__('docs/input_sub.generate.sections.server.desc_text')"
                    url="/docs/blade/input/generate/api/code"
                    method="POST"
                    prefix="INV-2026-"
                    :length="8"
                    :placeholder="__('docs/input_sub.generate.sections.server.placeholder')"
                    copyable
                    name="invoice_number"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/input_sub.common.api.title')"
        :description="__('docs/input_sub.generate.api.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-input-generate" class="text-base font-semibold text-foreground">{{ __('docs/input_sub.generate.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/input_sub.generate.api.props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-slots" class="text-base font-semibold text-foreground">{{ __('docs/input_sub.common.api.slots_title') }}</h3>
                <x-docs.ui.props-table mode="slots" :items="__('docs/input_sub.generate.api.slots')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-events" class="text-base font-semibold text-foreground">{{ __('docs/input_sub.common.api.events_title') }}</h3>
                <x-docs.ui.props-table mode="events" :items="__('docs/input_sub.generate.api.events')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
