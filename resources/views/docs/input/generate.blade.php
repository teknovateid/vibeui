<x-docs.ui.page
    :title="__('docs/input_sub.generate.seo_title')"
    :description="__('docs/input_sub.generate.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/input_sub.common.home'), 'url' => '/'],
        ['name' => __('docs/input_sub.common.docs'), 'url' => route('docs.index')],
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
    >
        <div class="flex flex-wrap items-center gap-1.5">
            <vibe:badge variant="secondary" size="sm" class="font-mono text-[11px]">crypto.getRandomValues</vibe:badge>
            <vibe:badge variant="secondary" size="sm" class="font-mono text-[11px]">Async Uniqueness Check</vibe:badge>
            <vibe:badge variant="secondary" size="sm" class="font-mono text-[11px]">Pattern Masking</vibe:badge>
            <vibe:badge variant="secondary" size="sm" class="font-mono text-[11px]">Copy to Clipboard</vibe:badge>
            <vibe:badge variant="secondary" size="sm" class="font-mono text-[11px]">Livewire 3 Ready</vibe:badge>
        </div>
    </x-docs.ui.hero>

    {{-- 1. Basic Usage --}}
    <x-docs.ui.section
        id="penggunaan-dasar"
        :title="__('docs/input_sub.generate.sections.basic.title')"
        :description="__('docs/input_sub.generate.sections.basic.desc')"
    >
        <vibe:preview :title="__('docs/input_sub.generate.sections.basic.preview_title')">
            <vibe:preview.code>
<\vibe:input.generate
    label="{{ __('docs/input_sub.generate.sections.basic.label') }}"
    description="{{ __('docs/input_sub.generate.sections.basic.desc_text') }}"
    prefix="VIBE-"
    :length="6"
    placeholder="{{ __('docs/input_sub.generate.sections.basic.placeholder') }}"
    copyable
    name="referral_code"
/>
            </vibe:preview.code>
            <div class="max-w-md space-y-3">
                <vibe:input.generate
                    :label="__('docs/input_sub.generate.sections.basic.label')"
                    :description="__('docs/input_sub.generate.sections.basic.desc_text')"
                    prefix="VIBE-"
                    :length="6"
                    :placeholder="__('docs/input_sub.generate.sections.basic.placeholder')"
                    copyable
                    name="referral_code"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Custom Patterns --}}
    <x-docs.ui.section
        id="format-pola"
        :title="__('docs/input_sub.generate.sections.pattern.title')"
        :description="__('docs/input_sub.generate.sections.pattern.desc')"
        :divider="true"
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
            <div class="max-w-md space-y-4">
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

    {{-- 3. UUID v4 --}}
    <x-docs.ui.section
        id="generasi-uuid"
        :title="__('docs/input_sub.generate.sections.uuid.title')"
        :description="__('docs/input_sub.generate.sections.uuid.desc')"
        :divider="true"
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
            <div class="max-w-md space-y-3">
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

    {{-- 4. API Availability Check --}}
    <x-docs.ui.section
        id="pengecekan-api"
        :title="__('docs/input_sub.generate.sections.availability.title')"
        :description="__('docs/input_sub.generate.sections.availability.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.generate.sections.availability.preview_title')">
            <vibe:preview.code>
<\vibe:input.generate
    label="{{ __('docs/input_sub.generate.sections.availability.label') }}"
    description="{{ __('docs/input_sub.generate.sections.availability.desc_text') }}"
    prefix="PROMO-"
    :length="5"
    check-url="/docs/livewire/input/generate/api/check"
    auto-check
    copyable
    name="voucher_check"
/>
            </vibe:preview.code>
            <div class="max-w-md space-y-3">
                <vibe:input.generate
                    :label="__('docs/input_sub.generate.sections.availability.label')"
                    :description="__('docs/input_sub.generate.sections.availability.desc_text')"
                    prefix="PROMO-"
                    :length="5"
                    check-url="/docs/livewire/input/generate/api/check"
                    auto-check
                    copyable
                    name="voucher_check"
                />
            </div>
        </vibe:preview>

        <x-docs.ui.callout variant="info" :title="__('docs/input_sub.generate.sections.availability.json_title')">
            <p class="mb-2 text-xs">{!! __('docs/input_sub.generate.sections.availability.json_desc') !!}</p>
            <vibe:highlight language="json">
{
    "available": true,
    "code": "PROMO-7K9W2",
    "message": "Code 'PROMO-7K9W2' is available."
}
            </vibe:highlight>
        </x-docs.ui.callout>
    </x-docs.ui.section>

    {{-- 5. Direct Backend Generation --}}
    <x-docs.ui.section
        id="generasi-api"
        :title="__('docs/input_sub.generate.sections.server.title')"
        :description="__('docs/input_sub.generate.sections.server.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.generate.sections.server.preview_title')">
            <vibe:preview.code>
<\vibe:input.generate
    label="{{ __('docs/input_sub.generate.sections.server.label') }}"
    description="{{ __('docs/input_sub.generate.sections.server.desc_text') }}"
    url="/docs/livewire/input/generate/api/code"
    method="POST"
    prefix="INV-2026-"
    :length="8"
    placeholder="{{ __('docs/input_sub.generate.sections.server.placeholder') }}"
    copyable
    name="invoice_number"
/>
            </vibe:preview.code>
            <div class="max-w-md space-y-3">
                <vibe:input.generate
                    :label="__('docs/input_sub.generate.sections.server.label')"
                    :description="__('docs/input_sub.generate.sections.server.desc_text')"
                    url="/docs/livewire/input/generate/api/code"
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

    {{-- 6. Sizes --}}
    <x-docs.ui.section
        id="pilihan-ukuran"
        :title="__('docs/input_sub.generate.sections.sizes.title')"
        :description="__('docs/input_sub.generate.sections.sizes.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.generate.sections.sizes.preview_title')">
            <vibe:preview.code>
<\vibe:input.generate size="xs" prefix="XS-" placeholder="Size XS" />
<\vibe:input.generate size="sm" prefix="SM-" placeholder="Size SM" />
<\vibe:input.generate size="md" prefix="MD-" placeholder="Size MD (Default)" />
<\vibe:input.generate size="lg" prefix="LG-" placeholder="Size LG" />
<\vibe:input.generate size="xl" prefix="XL-" placeholder="Size XL" />
            </vibe:preview.code>
            <div class="max-w-md space-y-3">
                @foreach (['xs', 'sm', 'md', 'lg', 'xl'] as $sz)
                    <div class="space-y-1">
                        <span class="text-xs text-muted-foreground font-mono">size="{{ $sz }}"</span>
                        <vibe:input.generate :size="$sz" :prefix="strtoupper($sz) . '-'" :placeholder="'Size ' . strtoupper($sz)" />
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 7. Variants --}}
    <x-docs.ui.section
        id="varian-desain"
        :title="__('docs/input_sub.generate.sections.variants.title')"
        :description="__('docs/input_sub.generate.sections.variants.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.generate.sections.variants.preview_title')">
            <vibe:preview.code>
<\vibe:input.generate variant="primary" prefix="PRM-" placeholder="Primary Variant" />
<\vibe:input.generate variant="outline" prefix="OUT-" placeholder="Outline Variant" />
<\vibe:input.generate variant="filled" prefix="FLD-" placeholder="Filled Variant" />
<\vibe:input.generate variant="flush" prefix="FLS-" placeholder="Flush Variant" />
            </vibe:preview.code>
            <div class="max-w-md space-y-3">
                @foreach (['primary' => 'PRM-', 'outline' => 'OUT-', 'filled' => 'FLD-', 'flush' => 'FLS-'] as $var => $pre)
                    <div class="space-y-1">
                        <span class="text-xs text-muted-foreground font-mono">variant="{{ $var }}"</span>
                        <vibe:input.generate :variant="$var" :prefix="$pre" :placeholder="ucfirst($var) . ' Variant'" />
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 8. Props Reference --}}
    <x-docs.ui.section
        id="referensi-properti"
        :title="__('docs/input_sub.generate.sections.props.title')"
        :description="__('docs/input_sub.generate.sections.props.desc')"
        :divider="true"
    >
        <x-docs.ui.props-table :items="__('docs/input_sub.generate.props_items')" />
    </x-docs.ui.section>
</x-docs.ui.page>
