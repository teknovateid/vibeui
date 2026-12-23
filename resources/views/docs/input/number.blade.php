<x-docs.ui.page
    :title="__('docs/number.title')"
    :description="__('docs/number.description')"
    :breadcrumbs="[
        ['name' => __('docs/number.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/number.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/number.breadcrumbs.input'), 'url' => route('docs.input.index')],
        ['name' => __('docs/number.breadcrumbs.input_number'), 'url' => route('docs.input.number')],
    ]"
    currentRoute="docs.input.number"
>
    <x-docs.ui.hero
        :badge="__('docs/number.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:input.number"
        :group="__('docs/number.sub_badge')"
        :title="__('docs/number.title')"
        :description="__('docs/number.description')"
        currentRoute="docs.input.number"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/number.hero_preview.title')">
        <vibe:preview.code>
<\vibe:input.number
    name="inventory_value"
    label="{{ __('docs/number.hero_preview.label') }}"
    value="1250000"
    stepper
    info="{{ __('docs/number.hero_preview.info') }}"
/>
        </vibe:preview.code>
        <div class="w-full max-w-sm">
            <vibe:input.number
                name="hero_inventory_value"
                :label="__('docs/number.hero_preview.label')"
                value="1250000"
                stepper
                :info="__('docs/number.hero_preview.info')"
            />
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/number.installation.title')"
        :description="__('docs/number.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/number.installation.cli_title')"
            code="php artisan vibe:component input"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/number.usage.title')"
        :description="__('docs/number.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/number.usage.blade_title')">
<\vibe:input.number name="stock" value="1500000" />
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Basic Usage --}}
    <x-docs.ui.section
        id="penggunaan-dasar"
        :title="__('docs/number.basic_usage.title')"
        :description="__('docs/number.basic_usage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/number.basic_usage.preview_title')">
            <vibe:preview.code>
<\vibe:input.number
    name="total_visitors"
    label="{{ __('docs/number.basic_usage.label') }}"
    value="1250000"
    placeholder="0"
/>
            </vibe:preview.code>
            <div class="w-full max-w-sm space-y-3">
                <vibe:input.number
                    name="total_visitors"
                    :label="__('docs/number.basic_usage.label')"
                    value="1250000"
                    placeholder="0"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Data Posting Control --}}
    <x-docs.ui.section
        id="data-posting"
        :title="__('docs/number.data_posting.title')"
        :description="__('docs/number.data_posting.desc')"
        divider
    >
        <vibe:preview :title="__('docs/number.data_posting.preview_title')">
            <vibe:preview.code>
<\vibe:input.number name="stock_clean" label="Stock (Clean Numeric)" value="1500000" />
<p class="text-[11px] text-muted-foreground">Submitted value: <\vibe:badge variant="secondary" size="sm"><code>1500000</code></\vibe:badge></p>

<\vibe:input.number name="stock_formatted" label="Stock (Formatted)" value="1500000" keep-format />
<p class="text-[11px] text-muted-foreground">Submitted value: <\vibe:badge variant="secondary" size="sm"><code>"1.500.000"</code></\vibe:badge></p>
            </vibe:preview.code>
            <div class="w-full grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-4 rounded-xl border border-border bg-card space-y-2">
                    <span class="text-xs font-bold text-foreground">{{ __('docs/number.data_posting.clean_card_title') }}</span>
                    <vibe:input.number
                        name="stock_clean"
                        :label="__('docs/number.data_posting.clean_label')"
                        value="1500000"
                    />
                    <p class="text-[11px] text-muted-foreground">{{ __('docs/number.data_posting.clean_hint') }} <vibe:badge variant="secondary" size="sm"><code>1500000</code></vibe:badge></p>
                </div>
                <div class="p-4 rounded-xl border border-border bg-card space-y-2">
                    <span class="text-xs font-bold text-foreground">{{ __('docs/number.data_posting.formatted_card_title') }}</span>
                    <vibe:input.number
                        name="stock_formatted"
                        :label="__('docs/number.data_posting.formatted_label')"
                        value="1500000"
                        keep-format
                    />
                    <p class="text-[11px] text-muted-foreground">{{ __('docs/number.data_posting.formatted_hint') }} <vibe:badge variant="secondary" size="sm"><code>"1.500.000"</code></vibe:badge></p>
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Unit Suffixes --}}
    <x-docs.ui.section
        id="satuan-suffix"
        :title="__('docs/number.suffix.title')"
        :description="__('docs/number.suffix.desc')"
        divider
    >
        <vibe:preview :title="__('docs/number.suffix.preview_title')">
            <vibe:preview.code>
<\vibe:input.number name="weight" label="{{ __('docs/number.suffix.weight_label') }}" suffix="kg" value="25" />
<\vibe:input.number name="quantity" label="{{ __('docs/number.suffix.quantity_label') }}" suffix="pcs" value="500" />
<\vibe:input.number name="discount" label="{{ __('docs/number.suffix.discount_label') }}" suffix="%" value="15" />
            </vibe:preview.code>
            <div class="w-full max-w-sm space-y-4">
                <vibe:input.number name="weight" :label="__('docs/number.suffix.weight_label')" suffix="kg" value="25" />
                <vibe:input.number name="quantity" :label="__('docs/number.suffix.quantity_label')" suffix="pcs" value="500" />
                <vibe:input.number name="discount" :label="__('docs/number.suffix.discount_label')" suffix="%" value="15" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Decimal & Precision --}}
    <x-docs.ui.section
        id="desimal-presisi"
        :title="__('docs/number.precision.title')"
        :description="__('docs/number.precision.desc')"
        divider
    >
        <vibe:preview :title="__('docs/number.precision.preview_title')">
            <vibe:preview.code>
<\vibe:input.number
    name="metric_volume"
    label="{{ __('docs/number.precision.volume_label') }}"
    suffix="liter"
    precision="2"
    value="1250.75"
    placeholder="0,00"
/>
            </vibe:preview.code>
            <div class="w-full max-w-sm space-y-3">
                <vibe:input.number
                    name="metric_volume"
                    :label="__('docs/number.precision.volume_label')"
                    suffix="liter"
                    precision="2"
                    value="1250.75"
                    placeholder="0,00"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Stepper & Min/Max --}}
    <x-docs.ui.section
        id="stepper-min-max"
        :title="__('docs/number.stepper.title')"
        :description="__('docs/number.stepper.desc')"
        divider
    >
        <vibe:preview :title="__('docs/number.stepper.preview_title')">
            <vibe:preview.code>
<\vibe:input.number
    name="box_qty"
    label="{{ __('docs/number.stepper.box_label') }}"
    stepper
    min="1"
    max="50"
    step="5"
    value="10"
    clamp
/>
            </vibe:preview.code>
            <div class="w-full max-w-sm space-y-3">
                <vibe:input.number
                    name="box_qty"
                    :label="__('docs/number.stepper.box_label')"
                    stepper
                    min="1"
                    max="50"
                    step="5"
                    value="10"
                    clamp
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Form Submit Controller Test --}}
    <x-docs.ui.section
        id="uji-coba-controller"
        :title="__('docs/number.controller_test.title')"
        :description="__('docs/number.controller_test.desc')"
        divider
    >
        <vibe:preview :title="__('docs/number.controller_test.preview_title')">
            <vibe:preview.code>
<\vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
    @@csrf
    <\vibe:card>
        <\vibe:card.header>
            <p class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/number.controller_test.card_title') }}</p>
            <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/number.controller_test.card_desc') }}</p>
        </\vibe:card.header>

        <\vibe:card.content class="space-y-4">
            <\vibe:input.number name="stock_clean" label="{{ __('docs/number.controller_test.clean_label') }}" value="2500000" suffix="pcs" placeholder="0" />
            <\vibe:input.number name="metric_formatted" label="{{ __('docs/number.controller_test.formatted_label') }}" value="1500000.75" precision="2" suffix="kg" keep-format placeholder="0,00" />
            <\vibe:input.number name="order_qty" label="{{ __('docs/number.controller_test.order_label') }}" value="15" stepper min="1" max="100" step="5" clamp />
        </\vibe:card.content>

        <\vibe:card.footer>
            <\vibe:button class="w-full" type="submit" variant="primary">
                {{ __('docs/number.controller_test.submit_btn') }}
            </\vibe:button>
        </\vibe:card.footer>
    </\vibe:card>
</\vibe:form>
            </vibe:preview.code>

            <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
                @csrf
                <vibe:card>
                    <vibe:card.header>
                        <p class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/number.controller_test.card_title') }}</p>
                        <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/number.controller_test.card_desc') }}</p>
                    </vibe:card.header>

                    <vibe:card.content class="space-y-4">
                        <vibe:input.number
                            name="stock_clean"
                            :label="__('docs/number.controller_test.clean_label')"
                            value="2500000"
                            suffix="pcs"
                            placeholder="0"
                        />

                        <vibe:input.number
                            name="metric_formatted"
                            :label="__('docs/number.controller_test.formatted_label')"
                            value="1500000.75"
                            precision="2"
                            suffix="kg"
                            keep-format
                            placeholder="0,00"
                        />

                        <vibe:input.number
                            name="order_qty"
                            :label="__('docs/number.controller_test.order_label')"
                            value="15"
                            stepper
                            min="1"
                            max="100"
                            step="5"
                            clamp
                        />
                    </vibe:card.content>

                    <vibe:card.footer>
                        <vibe:button class="w-full" type="submit" variant="primary">
                            {{ __('docs/number.controller_test.submit_btn') }}
                        </vibe:button>
                    </vibe:card.footer>
                </vibe:card>
            </vibe:form>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 7. API Reference --}}
    <x-docs.ui.section
        id="props-referensi"
        :title="__('docs/number.props_table.title')"
        :description="__('docs/number.props_table.desc')"
        :divider="false"
    >
        <div class="space-y-3">
            <h3 id="api-input-number-props" class="text-base font-semibold text-foreground">{{ __('docs/number.props_table.main_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['label', 'string | null', 'null', __('docs/number.props_table.items.label')],
                ['id', 'string | null', 'auto', __('docs/number.props_table.items.id')],
                ['name', 'string | null', 'null', __('docs/number.props_table.items.name')],
                ['value', 'string | numeric | null', 'null', __('docs/number.props_table.items.value')],
                ['placeholder', 'string', '\'0\'', __('docs/number.props_table.items.placeholder')],
                ['raw', 'bool', 'true', __('docs/number.props_table.items.raw')],
                ['keepFormat', 'bool', 'false', __('docs/number.props_table.items.keepFormat')],
                ['prefix', 'string | null', 'null', __('docs/number.props_table.items.prefix')],
                ['suffix', 'string | null', 'null', __('docs/number.props_table.items.suffix')],
                ['thousandSeparator', 'string', '\'.\'', __('docs/number.props_table.items.thousandSeparator')],
                ['decimalSeparator', 'string', '\',\'', __('docs/number.props_table.items.decimalSeparator')],
                ['precision', 'int', '0', __('docs/number.props_table.items.precision')],
                ['integer', 'bool', 'false', __('docs/number.props_table.items.integer')],
                ['stripDecimals', 'bool', 'false', __('docs/number.props_table.items.stripDecimals')],
                ['round', 'bool', 'false', __('docs/number.props_table.items.round')],
                ['allowNegative', 'bool', 'false', __('docs/number.props_table.items.allowNegative')],
                ['min', 'numeric | null', 'null', __('docs/number.props_table.items.min')],
                ['max', 'numeric | null', 'null', __('docs/number.props_table.items.max')],
                ['step', 'numeric', '1', __('docs/number.props_table.items.step')],
                ['clamp', 'bool', 'false', __('docs/number.props_table.items.clamp')],
                ['stepper', 'bool', 'false', __('docs/number.props_table.items.stepper')],
                ['keyboard', 'bool', 'true', __('docs/number.props_table.items.keyboard')],
                ['description', 'string | null', 'null', __('docs/number.props_table.items.description')],
                ['info', 'string | null', 'null', __('docs/number.props_table.items.info')],
                ['error', 'string | bool | null', 'null', __('docs/number.props_table.items.error')],
                ['errorName', 'string | null', 'null', __('docs/number.props_table.items.errorName')],
                ['size', '\'xs\' | \'sm\' | \'md\' | \'lg\' | \'xl\'', '\'md\'', __('docs/number.props_table.items.size')],
                ['variant', '\'primary\' | \'outline\' | \'filled\' | \'flush\' | \'ghost\'', '\'primary\'', __('docs/number.props_table.items.variant')],
                ['disabled', 'bool', 'false', __('docs/number.props_table.items.disabled')],
                ['readonly', 'bool', 'false', __('docs/number.props_table.items.readonly')],
            ]" />
        </div>
    </x-docs.ui.section>

    <x-slot:overlays>
        @include('docs.partials.form-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
