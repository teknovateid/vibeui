<x-docs.ui.page
    :title="__('docs/range.title')"
    :description="__('docs/range.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/range.title'), 'url' => route('docs.range.index')],
    ]"
    currentRoute="docs.range.index"
>
    <x-docs.ui.hero
        :badge="__('docs/range.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:range"
        :group="__('docs/range.group')"
        :title="__('docs/range.title')"
        :description="__('docs/range.description')"
        currentRoute="docs.range.index"
    />

    @php
        $rangeHeroCode = <<<'BLADE'
<vibe:range
    name="cloud_budget"
    label="Monthly Cloud Budget"
    :showValue="true"
    valuePrefix="$"
    :min="50"
    :max="1000"
    :step="25"
    :value="350"
/>
BLADE;

        $rangeUsageCode = <<<'BLADE'
<vibe:range name="volume" label="Volume" :min="0" :max="100" :value="50" />
BLADE;
    @endphp

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/range.hero_preview.title')">
        <vibe:preview.code :code="$rangeHeroCode" />
        <div class="w-full max-w-md">
            <vibe:range
                name="hero_cloud_budget"
                :label="__('docs/range.hero_preview.label')"
                :showValue="true"
                valuePrefix="$"
                :min="50"
                :max="1000"
                :step="25"
                :value="350"
            />
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/range.installation.title')"
        :description="__('docs/range.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/range.installation.cli_title')"
            code="php artisan vibe:component range"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/range.usage.title')"
        :description="__('docs/range.usage.desc')"
        divider
    >
        <vibe:highlight
            language="blade"
            :title="__('docs/range.usage.blade_title')"
            :code="$rangeUsageCode"
        />
    </x-docs.ui.section>

    {{-- 1. Basic Usage --}}
    <x-docs.ui.section
        id="penggunaan-dasar"
        :title="__('docs/range.basic_usage.title')"
        :description="__('docs/range.basic_usage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/range.basic_usage.preview_title')">
            <vibe:preview.code>
                <vibe:range name="volume" label="{{ __('docs/range.basic_usage.volume_label') }}" description="{{ __('docs/range.basic_usage.volume_desc') }}" :value="60" />
            </vibe:preview.code>
            <div class="w-full max-w-md">
                <vibe:range name="volume" :label="__('docs/range.basic_usage.volume_label')" :description="__('docs/range.basic_usage.volume_desc')" :value="60" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Live Value Display --}}
    <x-docs.ui.section
        id="indikator-nilai"
        :title="__('docs/range.value_display.title')"
        :description="__('docs/range.value_display.desc')"
        divider
    >
        <vibe:preview :title="__('docs/range.value_display.preview_title')">
            <vibe:preview.code>
                <div class="space-y-6">
                    <vibe:range name="budget" label="{{ __('docs/range.value_display.budget_label') }}" :showValue="true" valuePrefix="$" :min="100" :max="2500" :step="50" :value="750" />

                    <vibe:range name="zoom" label="{{ __('docs/range.value_display.zoom_label') }}" :showValue="true" valueSuffix="%" :min="25" :max="400" :value="100" />
                </div>
            </vibe:preview.code>
            <div class="w-full max-w-md space-y-6">
                <vibe:range name="budget_live" :label="__('docs/range.value_display.budget_label')" :showValue="true" valuePrefix="$" :min="100" :max="2500" :step="50" :value="750" />

                <vibe:range name="zoom_live" :label="__('docs/range.value_display.zoom_label')" :showValue="true" valueSuffix="%" :min="25" :max="400" :value="100" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Semantic Color Variants --}}
    <x-docs.ui.section
        id="varian-warna"
        :title="__('docs/range.variants.title')"
        :description="__('docs/range.variants.desc')"
        divider
    >
        <vibe:preview :title="__('docs/range.variants.preview_title')">
            <vibe:preview.code>
                <div class="space-y-5">
                    <vibe:range variant="primary" name="v_primary" label="{{ __('docs/range.variants.primary_label') }}" :value="65" :showValue="true" valueSuffix="%" />
                    <vibe:range variant="secondary" name="v_secondary" label="{{ __('docs/range.variants.secondary_label') }}" :value="40" :showValue="true" valueSuffix="%" />
                    <vibe:range variant="success" name="v_success" label="{{ __('docs/range.variants.success_label') }}" :value="55" :showValue="true" valueSuffix="%" />
                    <vibe:range variant="warning" name="v_warning" label="{{ __('docs/range.variants.warning_label') }}" :value="72" :showValue="true" valueSuffix="%" />
                    <vibe:range variant="danger" name="v_danger" label="{{ __('docs/range.variants.danger_label') }}" :value="88" :showValue="true" valueSuffix="%" />
                    <vibe:range variant="info" name="v_info" label="{{ __('docs/range.variants.info_label') }}" :value="30" :showValue="true" valueSuffix="%" />
                </div>
            </vibe:preview.code>
            <div class="w-full max-w-md space-y-5">
                <vibe:range variant="primary" name="v_primary_demo" :label="__('docs/range.variants.primary_label')" :value="65" :showValue="true" valueSuffix="%" />
                <vibe:range variant="secondary" name="v_secondary_demo" :label="__('docs/range.variants.secondary_label')" :value="40" :showValue="true" valueSuffix="%" />
                <vibe:range variant="success" name="v_success_demo" :label="__('docs/range.variants.success_label')" :value="55" :showValue="true" valueSuffix="%" />
                <vibe:range variant="warning" name="v_warning_demo" :label="__('docs/range.variants.warning_label')" :value="72" :showValue="true" valueSuffix="%" />
                <vibe:range variant="danger" name="v_danger_demo" :label="__('docs/range.variants.danger_label')" :value="88" :showValue="true" valueSuffix="%" />
                <vibe:range variant="info" name="v_info_demo" :label="__('docs/range.variants.info_label')" :value="30" :showValue="true" valueSuffix="%" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Component Sizes --}}
    <x-docs.ui.section
        id="ukuran-komponen"
        :title="__('docs/range.sizes.title')"
        :description="__('docs/range.sizes.desc')"
        divider
    >
        <vibe:preview :title="__('docs/range.sizes.preview_title')">
            <vibe:preview.code>
                <div class="space-y-6">
                    <vibe:range name="sz_xs" label="{{ __('docs/range.sizes.xs_label') }}" size="xs" :value="25" />
                    <vibe:range name="sz_sm" label="{{ __('docs/range.sizes.sm_label') }}" size="sm" :value="40" />
                    <vibe:range name="sz_md" label="{{ __('docs/range.sizes.md_label') }}" size="md" :value="55" />
                    <vibe:range name="sz_lg" label="{{ __('docs/range.sizes.lg_label') }}" size="lg" :value="70" />
                    <vibe:range name="sz_xl" label="{{ __('docs/range.sizes.xl_label') }}" size="xl" :value="85" />
                </div>
            </vibe:preview.code>
            <div class="w-full max-w-md space-y-6">
                <vibe:range name="sz_xs_demo" :label="__('docs/range.sizes.xs_label')" size="xs" :value="25" />
                <vibe:range name="sz_sm_demo" :label="__('docs/range.sizes.sm_label')" size="sm" :value="40" />
                <vibe:range name="sz_md_demo" :label="__('docs/range.sizes.md_label')" size="md" :value="55" />
                <vibe:range name="sz_lg_demo" :label="__('docs/range.sizes.lg_label')" size="lg" :value="70" />
                <vibe:range name="sz_xl_demo" :label="__('docs/range.sizes.xl_label')" size="xl" :value="85" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Steps & Min/Max Marks --}}
    <x-docs.ui.section
        id="step-dan-label"
        :title="__('docs/range.steps.title')"
        :description="__('docs/range.steps.desc')"
        divider
    >
        <vibe:preview :title="__('docs/range.steps.preview_title')">
            <vibe:preview.code>
                <vibe:range name="storage" label="{{ __('docs/range.steps.capacity_label') }}" :showValue="true" valueSuffix=" GB" :min="10" :max="500" :step="10" :value="120" minLabel="10 GB" maxLabel="500 GB" />
            </vibe:preview.code>
            <div class="w-full max-w-md">
                <vibe:range name="storage_live" :label="__('docs/range.steps.capacity_label')" :showValue="true" valueSuffix=" GB" :min="10" :max="500" :step="10" :value="120" minLabel="10 GB" maxLabel="500 GB" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Flexible Marks --}}
    <x-docs.ui.section
        id="titik-poin-fleksibel"
        :title="__('docs/range.marks_continuous.title')"
        :description="__('docs/range.marks_continuous.desc')"
        divider
    >
        <vibe:preview :title="__('docs/range.marks_continuous.preview_title')">
            <vibe:preview.code>
                <vibe:range name="ram_flexible" label="{{ __('docs/range.marks_continuous.ram_label') }}" description="{{ __('docs/range.marks_continuous.ram_desc') }}" :min="1" :max="8" :step="1" :marks="[2 => '2 GB', 4 => '4 GB', 6 => '6 GB', 8 => '8 GB']" valueSuffix=" GB" :value="3" :showValue="true" />
            </vibe:preview.code>
            <div class="w-full max-w-md">
                <vibe:range name="ram_flexible_demo" :label="__('docs/range.marks_continuous.ram_label')" :description="__('docs/range.marks_continuous.ram_desc')" :min="1" :max="8" :step="1" :marks="[2 => '2 GB', 4 => '4 GB', 6 => '6 GB', 8 => '8 GB']" valueSuffix=" GB" :value="3" :showValue="true" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 7. Checkpoints & Strict Snap --}}
    <x-docs.ui.section
        id="titik-poin-checkpoints"
        :title="__('docs/range.checkpoints.title')"
        :description="__('docs/range.checkpoints.desc')"
        divider
    >
        <vibe:preview :title="__('docs/range.checkpoints.preview_title')">
            <vibe:preview.code>
                <vibe:range name="storage_plan" label="{{ __('docs/range.checkpoints.storage_label') }}" description="{{ __('docs/range.checkpoints.storage_desc') }}" :checkpoints="['10 GB', '20 GB', '30 GB', '50 GB', '100 GB']" strict value="20 GB" :showValue="true" />
            </vibe:preview.code>
            <div class="w-full max-w-md">
                <vibe:range name="storage_plan_demo" :label="__('docs/range.checkpoints.storage_label')" :description="__('docs/range.checkpoints.storage_desc')" :checkpoints="['10 GB', '20 GB', '30 GB', '50 GB', '100 GB']" strict value="20 GB" :showValue="true" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 8. Flexible Checkpoints (:strict="false") --}}
    <x-docs.ui.section
        id="checkpoint-fleksibel"
        :title="__('docs/range.checkpoints_flexible.title')"
        :description="__('docs/range.checkpoints_flexible.desc')"
        divider
    >
        <vibe:preview :title="__('docs/range.checkpoints_flexible.preview_title')">
            <vibe:preview.code>
                <vibe:range name="bandwidth_flex" label="{{ __('docs/range.checkpoints_flexible.bandwidth_label') }}" description="{{ __('docs/range.checkpoints_flexible.bandwidth_desc') }}" :checkpoints="['Hemat', 'Ringan', 'Normal', 'Tinggi', 'Maks']" :strict="false" value="2" :showValue="true" variant="info" />
            </vibe:preview.code>
            <div class="w-full max-w-md">
                <vibe:range name="bandwidth_flex_demo" :label="__('docs/range.checkpoints_flexible.bandwidth_label')" :description="__('docs/range.checkpoints_flexible.bandwidth_desc')" :checkpoints="['Hemat', 'Ringan', 'Normal', 'Tinggi', 'Maks']" :strict="false" value="2" :showValue="true" variant="info" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 9. Auto Marks --}}
    <x-docs.ui.section
        id="marks-otomatis"
        :title="__('docs/range.marks.title')"
        :description="__('docs/range.marks.desc')"
        divider
    >
        <vibe:preview :title="__('docs/range.marks.preview_title')">
            <vibe:preview.code>
                <vibe:range name="satisfaction" label="{{ __('docs/range.marks.rating_label') }}" :min="1" :max="5" :step="1" :marks="true" :value="4" :showValue="true" valueSuffix=" ★" />
            </vibe:preview.code>
            <div class="w-full max-w-md">
                <vibe:range name="satisfaction_demo" :label="__('docs/range.marks.rating_label')" :min="1" :max="5" :step="1" :marks="true" :value="4" :showValue="true" valueSuffix=" ★" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 10. Component States (Info, Readonly, Disabled, Error) --}}
    <x-docs.ui.section
        id="status-komponen"
        :title="__('docs/range.states.title')"
        :description="__('docs/range.states.desc')"
        divider
    >
        <vibe:preview :title="__('docs/range.states.preview_title')">
            <vibe:preview.code>
                <div class="space-y-6">
                    <vibe:range name="sensor" label="{{ __('docs/range.states.info_label') }}" :value="50" :showValue="true" valueSuffix="%" info="{{ __('docs/range.states.info_text') }}" />

                    <vibe:range name="quota_readonly" label="{{ __('docs/range.states.readonly_label') }}" :value="73" :showValue="true" valueSuffix=" GB" readonly />

                    <vibe:range name="bandwidth_disabled" label="{{ __('docs/range.states.disabled_label') }}" :value="25" :showValue="true" valueSuffix=" Mbps" disabled />

                    <vibe:range name="cpu_limit_err" label="{{ __('docs/range.states.error_label') }}" :value="85" :showValue="true" valueSuffix="%" error="{{ __('docs/range.states.error_msg') }}" />
                </div>
            </vibe:preview.code>
            <div class="w-full max-w-md space-y-6">
                <vibe:range name="sensor_demo" :label="__('docs/range.states.info_label')" :value="50" :showValue="true" valueSuffix="%" :info="__('docs/range.states.info_text')" />

                <vibe:range name="quota_readonly_demo" :label="__('docs/range.states.readonly_label')" :value="73" :showValue="true" valueSuffix=" GB" readonly />

                <vibe:range name="bandwidth_disabled_demo" :label="__('docs/range.states.disabled_label')" :value="25" :showValue="true" valueSuffix=" Mbps" disabled />

                <vibe:range name="cpu_limit_err_demo" :label="__('docs/range.states.error_label')" :value="85" :showValue="true" valueSuffix="%" :error="__('docs/range.states.error_msg')" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 11. Form Testing ($request->all()) --}}
    <x-docs.ui.section
        id="pengujian-form"
        :title="__('docs/range.test.title')"
        :description="__('docs/range.test.desc')"
        divider
    >
        <vibe:preview :title="__('docs/range.test.preview_title')">
            <vibe:preview.code>
                <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
                    @@csrf
                    <vibe:card>
                        <vibe:card.header>
                            <p class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/range.test.card_title') }}</p>
                            <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/range.test.card_desc') }}</p>
                        </vibe:card.header>

                        <vibe:card.content class="space-y-6">
                            <vibe:range name="cpu_limit" label="{{ __('docs/range.test.cpu_label') }}" :value="70" :showValue="true" valueSuffix="%" info="{{ __('docs/range.test.cpu_info') }}" />

                            <vibe:range name="storage_tier" label="{{ __('docs/range.test.storage_label') }}" :checkpoints="['10 GB', '50 GB', '100 GB', '250 GB', '1 TB']" strict value="50 GB" :showValue="true" info="{{ __('docs/range.test.storage_info') }}" />

                            <vibe:range name="ram_alloc" label="{{ __('docs/range.test.ram_label') }}" :min="1" :max="8" :step="1" :marks="[2 => '2 GB', 4 => '4 GB', 6 => '6 GB', 8 => '8 GB']" :value="3" :showValue="true" valueSuffix=" GB" info="{{ __('docs/range.test.ram_info') }}" variant="success" />

                            <vibe:range name="bandwidth_tier" label="{{ __('docs/range.test.bandwidth_label') }}" :checkpoints="['Hemat', 'Ringan', 'Normal', 'Tinggi', 'Maks']" :strict="false" value="2" :showValue="true" variant="info" info="{{ __('docs/range.test.bandwidth_info') }}" />
                        </vibe:card.content>

                        <vibe:card.footer>
                            <vibe:button class="w-full" type="submit" variant="primary">
                                {{ __('docs/range.test.submit_btn') }}
                            </vibe:button>
                        </vibe:card.footer>
                    </vibe:card>
                </vibe:form>
            </vibe:preview.code>

            <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
                @csrf
                <vibe:card>
                    <vibe:card.header>
                        <p class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/range.test.card_title') }}</p>
                        <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/range.test.card_desc') }}</p>
                    </vibe:card.header>

                    <vibe:card.content class="space-y-6">
                        <vibe:range name="cpu_limit" :label="__('docs/range.test.cpu_label')" :value="70" :showValue="true" valueSuffix="%" :info="__('docs/range.test.cpu_info')" />

                        <vibe:range name="storage_tier" :label="__('docs/range.test.storage_label')" :checkpoints="['10 GB', '50 GB', '100 GB', '250 GB', '1 TB']" strict value="50 GB" :showValue="true" :info="__('docs/range.test.storage_info')" />

                        <vibe:range name="ram_alloc" :label="__('docs/range.test.ram_label')" :min="1" :max="8" :step="1" :marks="[2 => '2 GB', 4 => '4 GB', 6 => '6 GB', 8 => '8 GB']" :value="3" :showValue="true" valueSuffix=" GB" :info="__('docs/range.test.ram_info')" variant="success" />

                        <vibe:range name="bandwidth_tier" :label="__('docs/range.test.bandwidth_label')" :checkpoints="['Hemat', 'Ringan', 'Normal', 'Tinggi', 'Maks']" :strict="false" value="2" :showValue="true" variant="info" :info="__('docs/range.test.bandwidth_info')" />
                    </vibe:card.content>

                    <vibe:card.footer>
                        <vibe:button class="w-full" type="submit" variant="primary">
                            {{ __('docs/range.test.submit_btn') }}
                        </vibe:button>
                    </vibe:card.footer>
                </vibe:card>
            </vibe:form>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 12. API Reference --}}
    <x-docs.ui.section
        id="referensi-props"
        :title="__('docs/range.props.title')"
        :description="__('docs/range.props.desc')"
        divider
    >
        <div class="space-y-3">
            <h3 id="api-range-props" class="text-base font-semibold text-foreground">{{ __('docs/range.props.main_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['name', 'string | null', 'null', __('docs/range.props.items.name')],
                ['id', 'string | null', 'auto', __('docs/range.props.items.id')],
                ['label', 'string | null', 'null', __('docs/range.props.items.label')],
                ['description', 'string | null', 'null', __('docs/range.props.items.description')],
                ['value', 'int | float | string | null', 'null', __('docs/range.props.items.value')],
                ['min', 'int | float | null', 'null', __('docs/range.props.items.min')],
                ['max', 'int | float | null', 'null', __('docs/range.props.items.max')],
                ['step', 'int | float', '1', __('docs/range.props.items.step')],
                ['checkpoints', 'array | null', 'null', __('docs/range.props.items.checkpoints')],
                ['marks', 'bool | array | null', 'null', __('docs/range.props.items.marks')],
                ['strict', 'bool | null', 'null', __('docs/range.props.items.strict')],
                ['size', '\'xs\' | \'sm\' | \'md\' | \'lg\' | \'xl\'', '\'md\'', __('docs/range.props.items.size')],
                ['variant', '\'primary\' | \'secondary\' | \'success\' | \'warning\' | \'danger\' | \'destructive\' | \'info\'', '\'primary\'', __('docs/range.props.items.variant')],
                ['showValue', 'bool', 'false', __('docs/range.props.items.showValue')],
                ['valuePrefix', 'string', '\'\'', __('docs/range.props.items.valuePrefix')],
                ['valueSuffix', 'string', '\'\'', __('docs/range.props.items.valueSuffix')],
                ['minLabel', 'string | null', 'null', __('docs/range.props.items.minLabel')],
                ['maxLabel', 'string | null', 'null', __('docs/range.props.items.maxLabel')],
                ['info', 'string | null', 'null', __('docs/range.props.items.info')],
                ['error', 'string | bool | null', 'null', __('docs/range.props.items.error')],
                ['errorName', 'string | null', 'null', __('docs/range.props.items.errorName')],
                ['disabled', 'bool', 'false', __('docs/range.props.items.disabled')],
                ['readonly', 'bool', 'false', __('docs/range.props.items.readonly')],
                ['wrapperClass', 'string | null', 'null', __('docs/range.props.items.wrapperClass')],
            ]" />
        </div>
    </x-docs.ui.section>

    <x-slot:overlays>
        @include('docs.partials.form-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
