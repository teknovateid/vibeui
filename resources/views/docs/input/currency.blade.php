<x-docs.ui.page
    :title="__('docs/input_sub.currency.seo_title')"
    :description="__('docs/input_sub.currency.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/input_sub.common.home'), 'url' => '/'],
        ['name' => __('docs/input_sub.common.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/input_sub.common.input'), 'url' => route('docs.input.index')],
        ['name' => __('docs/input_sub.currency.breadcrumb'), 'url' => route('docs.input.currency')],
    ]"
    currentRoute="docs.input.currency"
>
    <x-docs.ui.hero
        :badge="__('docs/input_sub.common.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:input.currency"
        :group="__('docs/input_sub.currency.sub_badge')"
        :title="__('docs/input_sub.currency.title')"
        :description="__('docs/input_sub.currency.description')"
    />

    {{-- 1. Indonesian Rupiah --}}
    <x-docs.ui.section
        id="format-rupiah"
        :title="__('docs/input_sub.currency.sections.idr.title')"
        :description="__('docs/input_sub.currency.sections.idr.desc')"
    >
        <vibe:preview :title="__('docs/input_sub.currency.sections.idr.preview_title')">
            <vibe:preview.code>
<\vibe:input.currency
    name="price"
    label="{{ __('docs/input_sub.currency.sections.idr.label') }}"
    prefix="Rp"
    value="1500000"
    placeholder="0"
/>
            </vibe:preview.code>
            <div class="w-full max-w-sm space-y-3">
                <vibe:input.currency
                    name="price_idr"
                    :label="__('docs/input_sub.currency.sections.idr.label')"
                    prefix="Rp"
                    value="1500000"
                    placeholder="0"
                    :info="__('docs/input_sub.currency.sections.idr.info')"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Decimals --}}
    <x-docs.ui.section
        id="format-desimal"
        :title="__('docs/input_sub.currency.sections.decimal.title')"
        :description="__('docs/input_sub.currency.sections.decimal.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.currency.sections.decimal.preview_title')">
            <vibe:preview.code>
<\vibe:input.currency
    name="shipping_cost"
    label="{{ __('docs/input_sub.currency.sections.decimal.label') }}"
    prefix="Rp"
    precision="2"
    placeholder="0,00"
    value="25500.75"
/>
            </vibe:preview.code>
            <div class="w-full max-w-sm space-y-3">
                <vibe:input.currency
                    name="shipping_cost"
                    :label="__('docs/input_sub.currency.sections.decimal.label')"
                    prefix="Rp"
                    precision="2"
                    placeholder="0,00"
                    value="25500.75"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Foreign Currencies --}}
    <x-docs.ui.section
        id="mata-uang-asing"
        :title="__('docs/input_sub.currency.sections.foreign.title')"
        :description="__('docs/input_sub.currency.sections.foreign.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.currency.sections.foreign.preview_title')">
            <vibe:preview.code>
<\vibe:input.currency
    name="usd_price"
    label="{{ __('docs/input_sub.currency.sections.foreign.label') }}"
    prefix="$"
    thousand-separator=","
    decimal-separator="."
    precision="2"
    placeholder="0.00"
    value="1299.99"
/>
            </vibe:preview.code>
            <div class="w-full max-w-sm space-y-3">
                <vibe:input.currency
                    name="usd_price"
                    :label="__('docs/input_sub.currency.sections.foreign.label')"
                    prefix="$"
                    thousand-separator=","
                    decimal-separator="."
                    precision="2"
                    placeholder="0.00"
                    value="1299.99"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Clean Integer Option --}}
    <x-docs.ui.section
        id="tanpa-desimal"
        :title="__('docs/input_sub.currency.sections.integer.title')"
        :description="__('docs/input_sub.currency.sections.integer.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.currency.sections.integer.preview_title')">
            <vibe:preview.code>
<\vibe:input.currency
    name="price_integer"
    label="{{ __('docs/input_sub.currency.sections.integer.int_label') }}"
    prefix="Rp"
    value="150000.00"
    integer
/>

<\vibe:input.currency
    name="price_rounded"
    label="{{ __('docs/input_sub.currency.sections.integer.round_label') }}"
    prefix="Rp"
    value="12500.75"
    integer
    round
/>
            </vibe:preview.code>
            <div class="w-full max-w-sm space-y-4">
                <vibe:input.currency
                    name="price_integer"
                    :label="__('docs/input_sub.currency.sections.integer.int_label')"
                    prefix="Rp"
                    value="150000.00"
                    integer
                />
                <vibe:input.currency
                    name="price_rounded"
                    :label="__('docs/input_sub.currency.sections.integer.round_label')"
                    prefix="Rp"
                    value="12500.75"
                    integer
                    round
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Live Clean Numeric Proof --}}
    <x-docs.ui.section
        id="uji-nilai-numerik"
        :title="__('docs/input_sub.currency.sections.live_proof.title')"
        :description="__('docs/input_sub.currency.sections.live_proof.desc')"
        :divider="true"
    >
        <div class="p-5 rounded-2xl border border-border bg-card space-y-4 shadow-xs" x-data="{ testPrice: '2500000' }">
            <div class="max-w-sm">
                <vibe:input.currency
                    :label="__('docs/input_sub.currency.sections.live_proof.input_label')"
                    prefix="Rp"
                    name="demo_price"
                    value="2500000"
                    @input="testPrice = $event.target.value"
                />
            </div>

            <div class="p-3.5 rounded-xl bg-muted/40 border border-border text-xs space-y-1.5 font-mono">
                <div class="flex items-center justify-between text-muted-foreground">
                    <span>{{ __('docs/input_sub.currency.sections.live_proof.sent_label') }}</span>
                    <span class="text-primary font-bold text-sm tabular-nums" x-text="testPrice || '0'"></span>
                </div>
                <p class="text-[11px] text-muted-foreground font-sans">{!! __('docs/input_sub.currency.sections.live_proof.hint') !!}</p>
            </div>
        </div>
    </x-docs.ui.section>

    {{-- 6. vibe:form & vibe:show Integration --}}
    <x-docs.ui.section
        id="dukungan-vibe-form"
        :title="__('docs/input_sub.currency.sections.vibe_show.title')"
        :description="__('docs/input_sub.currency.sections.vibe_show.desc')"
        :divider="true"
    >
        @once
            @vite('resources/js/vibe/show.js')
        @endonce

        <vibe:preview :title="__('docs/input_sub.currency.sections.vibe_show.preview_title')">
            <vibe:preview.code>
<\div class="flex flex-wrap gap-2 mb-4">
    <\vibe:button type="button" size="sm" variant="secondary"
        @click="$dispatch('vibe:show', { target: 'currency-show-demo', open: false, data: { min_spent: '300000.00', service_fee: '12500.50' } })">
        {{ __('docs/input_sub.currency.sections.vibe_show.btn_1') }}
    </\vibe:button>
    <\vibe:button type="button" size="sm" variant="secondary"
        @click="$dispatch('vibe:show', { target: 'currency-show-demo', open: false, data: { min_spent: '2500000.00', service_fee: '0.00' } })">
        {{ __('docs/input_sub.currency.sections.vibe_show.btn_2') }}
    </\vibe:button>
<\/div>

<\vibe:form id="currency-show-demo" action="{{ route('docs.form.store') }}" method="POST">
    @@csrf
    <\vibe:input.currency name="min_spent" label="{{ __('docs/input_sub.currency.sections.vibe_show.min_spent') }}" prefix="Rp" placeholder="0" required />
    <\vibe:input.currency name="service_fee" label="{{ __('docs/input_sub.currency.sections.vibe_show.service_fee') }}" prefix="Rp" thousand-separator="." decimal-separator="," precision="2" placeholder="0,00" />
    <\vibe:button type="submit">{{ __('docs/input_sub.currency.sections.vibe_show.submit_btn') }}</\vibe:button>
</\vibe:form>
            </vibe:preview.code>

            <div class="w-full max-w-lg mx-auto space-y-4">
                <div class="flex flex-wrap gap-2">
                    <vibe:button
                        type="button"
                        size="sm"
                        variant="secondary"
                        @click="$dispatch('vibe:show', { target: 'currency-show-demo', open: false, data: { min_spent: '300000.00', service_fee: '12500.50' } })"
                    >
                        {{ __('docs/input_sub.currency.sections.vibe_show.btn_1') }}
                    </vibe:button>
                    <vibe:button
                        type="button"
                        size="sm"
                        variant="secondary"
                        @click="$dispatch('vibe:show', { target: 'currency-show-demo', open: false, data: { min_spent: '2500000.00', service_fee: '0.00' } })"
                    >
                        {{ __('docs/input_sub.currency.sections.vibe_show.btn_2') }}
                    </vibe:button>
                </div>

                <vibe:form id="currency-show-demo" action="{{ route('docs.form.store') }}" method="POST">
                    @csrf
                    <vibe:card>
                        <vibe:card.content class="space-y-4 pt-5">
                            <vibe:input.currency
                                name="min_spent"
                                :label="__('docs/input_sub.currency.sections.vibe_show.min_spent')"
                                prefix="Rp"
                                placeholder="0"
                                required
                            />
                            <vibe:input.currency
                                name="service_fee"
                                :label="__('docs/input_sub.currency.sections.vibe_show.service_fee')"
                                prefix="Rp"
                                thousand-separator="."
                                decimal-separator=","
                                precision="2"
                                placeholder="0,00"
                            />
                        </vibe:card.content>
                        <vibe:card.footer>
                            <vibe:button class="w-full" type="submit" variant="primary">
                                {{ __('docs/input_sub.currency.sections.vibe_show.submit_btn') }}
                            </vibe:button>
                        </vibe:card.footer>
                    </vibe:card>
                </vibe:form>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 7. Controller Form Test --}}
    <x-docs.ui.section
        id="uji-coba-controller"
        :title="__('docs/input_sub.currency.sections.controller_test.title')"
        :description="__('docs/input_sub.currency.sections.controller_test.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.currency.sections.controller_test.preview_title')">
            <vibe:preview.code>
<\vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
    @@csrf
    <\vibe:card>
        <\vibe:card.header>
            <h3 class="text-sm font-semibold text-foreground">{{ __('docs/input_sub.currency.sections.controller_test.card_title') }}</h3>
            <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/input_sub.currency.sections.controller_test.card_desc') }}</p>
        </\vibe:card.header>
        <\vibe:card.content class="space-y-4">
            <\vibe:input.currency name="anggaran" label="{{ __('docs/input_sub.currency.sections.controller_test.budget_label') }}" prefix="Rp" thousand-separator="." placeholder="0" />
            <\vibe:input.currency name="harga_jual" label="{{ __('docs/input_sub.currency.sections.controller_test.price_label') }}" prefix="Rp" thousand-separator="." decimal-separator="," precision="2" placeholder="0,00" />
            <\vibe:input.currency name="budget_usd" label="{{ __('docs/input_sub.currency.sections.controller_test.usd_label') }}" prefix="$" thousand-separator="," decimal-separator="." precision="2" placeholder="0.00" />
        </\vibe:card.content>
        <\vibe:card.footer>
            <\vibe:button class="w-full" type="submit" variant="primary">{{ __('docs/input_sub.currency.sections.controller_test.submit_btn') }}</\vibe:button>
        </\vibe:card.footer>
    </\vibe:card>
</\vibe:form>
            </vibe:preview.code>

            <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
                @csrf
                <vibe:card>
                    <vibe:card.header>
                        <h3 class="text-sm font-semibold text-foreground">{{ __('docs/input_sub.currency.sections.controller_test.card_title') }}</h3>
                        <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/input_sub.currency.sections.controller_test.card_desc') }}</p>
                    </vibe:card.header>
                    <vibe:card.content class="space-y-4">
                        <vibe:input.currency name="anggaran" :label="__('docs/input_sub.currency.sections.controller_test.budget_label')" prefix="Rp" thousand-separator="." placeholder="0" />
                        <vibe:input.currency name="harga_jual" :label="__('docs/input_sub.currency.sections.controller_test.price_label')" prefix="Rp" thousand-separator="." decimal-separator="," precision="2" placeholder="0,00" />
                        <vibe:input.currency name="budget_usd" :label="__('docs/input_sub.currency.sections.controller_test.usd_label')" prefix="$" thousand-separator="," decimal-separator="." precision="2" placeholder="0.00" />
                    </vibe:card.content>
                    <vibe:card.footer>
                        <vibe:button class="w-full" type="submit" variant="primary">{{ __('docs/input_sub.currency.sections.controller_test.submit_btn') }}</vibe:button>
                    </vibe:card.footer>
                </vibe:card>
            </vibe:form>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 8. Props Reference --}}
    <x-docs.ui.section
        id="props-reference"
        :title="__('docs/input_sub.currency.sections.props.title')"
        :description="__('docs/input_sub.currency.sections.props.desc')"
        :divider="true"
    >
        <x-docs.ui.props-table :items="__('docs/input_sub.currency.props_items')" />
    </x-docs.ui.section>

    <x-slot:overlays>
        @include('docs.partials.form-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
