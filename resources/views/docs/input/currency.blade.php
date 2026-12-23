<x-docs.ui.page
    :title="__('docs/input_sub.currency.seo_title')"
    :description="__('docs/input_sub.currency.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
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
        currentRoute="docs.input.currency"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/input_sub.currency.hero_preview.title')">
        <vibe:preview.code>
<\vibe:input.currency
    name="price"
    label="{{ __('docs/input_sub.currency.hero_preview.label') }}"
    prefix="Rp"
    value="1500000"
    placeholder="0"
    info="{{ __('docs/input_sub.currency.hero_preview.info') }}"
/>
        </vibe:preview.code>
        <div class="w-full max-w-sm">
            <vibe:input.currency
                name="price_idr_hero"
                :label="__('docs/input_sub.currency.hero_preview.label')"
                prefix="Rp"
                value="1500000"
                placeholder="0"
                :info="__('docs/input_sub.currency.hero_preview.info')"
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
        :description="__('docs/input_sub.currency.usage.desc')"
        divider
    >
        <vibe:highlight
            language="blade"
            :title="__('docs/input_sub.common.usage.blade_title')"
        >
<\vibe:input.currency name="price" />
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- Example 1: Size --}}
    <x-docs.ui.section
        id="size"
        :title="__('docs/input_sub.currency.sections.size.title')"
        :description="__('docs/input_sub.currency.sections.size.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.currency.sections.size.preview_title')">
            <vibe:preview.code>
<\vibe:input.currency size="xs" value="15000" />
<\vibe:input.currency size="sm" value="25000" />
<\vibe:input.currency size="md" value="50000" />
<\vibe:input.currency size="lg" value="100000" />
<\vibe:input.currency size="xl" value="250000" />
            </vibe:preview.code>
            <div class="w-full max-w-sm space-y-3">
                @foreach (['xs' => '15000', 'sm' => '25000', 'md' => '50000', 'lg' => '100000', 'xl' => '250000'] as $sz => $val)
                    <div class="space-y-1">
                        <span class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">size="{{ $sz }}"</span>
                        <vibe:input.currency :name="'currency_size_' . $sz" :size="$sz" :value="$val" />
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 2: Variants --}}
    <x-docs.ui.section
        id="variants"
        :title="__('docs/input_sub.currency.sections.variants.title')"
        :description="__('docs/input_sub.currency.sections.variants.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.currency.sections.variants.preview_title')">
            <vibe:preview.code>
<\vibe:input.currency variant="primary" value="100000" />
<\vibe:input.currency variant="outline" value="100000" />
<\vibe:input.currency variant="filled" value="100000" />
<\vibe:input.currency variant="flush" value="100000" />
<\vibe:input.currency variant="ghost" value="100000" />
            </vibe:preview.code>
            <div class="w-full max-w-sm space-y-3">
                @foreach (['primary', 'outline', 'filled', 'flush', 'ghost'] as $var)
                    <div class="space-y-1">
                        <span class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">variant="{{ $var }}"</span>
                        <vibe:input.currency :name="'currency_var_' . $var" :variant="$var" value="100000" />
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 3: Decimals & Precision --}}
    <x-docs.ui.section
        id="decimals"
        :title="__('docs/input_sub.currency.sections.decimals.title')"
        :description="__('docs/input_sub.currency.sections.decimals.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.currency.sections.decimals.preview_title')">
            <vibe:preview.code>
<\vibe:input.currency
    name="shipping_cost"
    label="{{ __('docs/input_sub.currency.sections.decimals.label') }}"
    prefix="Rp"
    precision="2"
    placeholder="0,00"
    value="25500.75"
/>
            </vibe:preview.code>
            <div class="w-full max-w-sm">
                <vibe:input.currency
                    name="shipping_cost"
                    :label="__('docs/input_sub.currency.sections.decimals.label')"
                    prefix="Rp"
                    precision="2"
                    placeholder="0,00"
                    value="25500.75"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 4: Foreign Currencies, Suffixes & Negatives --}}
    <x-docs.ui.section
        id="foreign-currencies"
        :title="__('docs/input_sub.currency.sections.foreign.title')"
        :description="__('docs/input_sub.currency.sections.foreign.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.currency.sections.foreign.preview_title')">
            <vibe:preview.code>
<\vibe:input.currency
    name="usd_price"
    label="{{ __('docs/input_sub.currency.sections.foreign.usd_label') }}"
    prefix="$"
    suffix="/mo"
    thousand-separator=","
    decimal-separator="."
    precision="2"
    placeholder="0.00"
    value="1299.99"
/>

<\vibe:input.currency
    name="eur_adjustment"
    label="{{ __('docs/input_sub.currency.sections.foreign.adj_label') }}"
    prefix="€"
    precision="2"
    allow-negative
    value="-420.50"
/>
            </vibe:preview.code>
            <div class="w-full max-w-sm space-y-4">
                <vibe:input.currency
                    name="usd_price"
                    :label="__('docs/input_sub.currency.sections.foreign.usd_label')"
                    prefix="$"
                    suffix="/mo"
                    thousand-separator=","
                    decimal-separator="."
                    precision="2"
                    placeholder="0.00"
                    value="1299.99"
                />
                <vibe:input.currency
                    name="eur_adjustment"
                    :label="__('docs/input_sub.currency.sections.foreign.adj_label')"
                    prefix="€"
                    precision="2"
                    allow-negative
                    value="-420.50"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 5: Clean Integer Output --}}
    <x-docs.ui.section
        id="integer-output"
        :title="__('docs/input_sub.currency.sections.integer.title')"
        :description="__('docs/input_sub.currency.sections.integer.desc')"
        divider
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

    {{-- Example 6: Live Clean Numeric Proof --}}
    <x-docs.ui.section
        id="live-numeric-proof"
        :title="__('docs/input_sub.currency.sections.live_proof.title')"
        :description="__('docs/input_sub.currency.sections.live_proof.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.currency.sections.live_proof.preview_title')">
            <vibe:preview.code>
<div x-data="{ testPrice: '2500000' }" class="w-full max-w-sm space-y-4">
    <\vibe:input.currency
        label="{{ __('docs/input_sub.currency.sections.live_proof.input_label') }}"
        prefix="Rp"
        name="demo_price"
        value="2500000"
        @input="testPrice = $event.target.value"
    />
    <div class="p-3 rounded-lg bg-muted/40 border border-border text-xs font-mono flex items-center justify-between">
        <span>{{ __('docs/input_sub.currency.sections.live_proof.sent_label') }}</span>
        <span class="text-primary font-bold tabular-nums" x-text="testPrice || '0'"></span>
    </div>
</div>
            </vibe:preview.code>
            <div class="w-full max-w-md space-y-4" x-data="{ testPrice: '2500000' }">
                <vibe:input.currency
                    :label="__('docs/input_sub.currency.sections.live_proof.input_label')"
                    prefix="Rp"
                    name="demo_price"
                    value="2500000"
                    @input="testPrice = $event.target.value"
                />

                <div class="p-3.5 rounded-xl bg-muted/40 border border-border text-xs space-y-1.5 font-mono">
                    <div class="flex items-center justify-between text-muted-foreground">
                        <span>{{ __('docs/input_sub.currency.sections.live_proof.sent_label') }}</span>
                        <span class="text-primary font-bold text-sm tabular-nums" x-text="testPrice || '0'"></span>
                    </div>
                    <p class="text-[11px] text-muted-foreground font-sans">{!! \App\Support\DocsText::inline(__('docs/input_sub.currency.sections.live_proof.hint')) !!}</p>
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 7: vibe:form & vibe:show Integration --}}
    <x-docs.ui.section
        id="vibe-form-show"
        :title="__('docs/input_sub.currency.sections.vibe_show.title')"
        :description="__('docs/input_sub.currency.sections.vibe_show.desc')"
        divider
    >
        @once
            @vite('resources/js/vibe/show.js')
        @endonce

        @php
            $currencyShowPayloads = [
                'first' => [
                    'target' => 'currency-show-demo',
                    'open' => false,
                    'data' => ['min_spent' => '300000.00', 'service_fee' => '12500.50'],
                ],
                'second' => [
                    'target' => 'currency-show-demo',
                    'open' => false,
                    'data' => ['min_spent' => '2500000.00', 'service_fee' => '0.00'],
                ],
            ];
        @endphp

        <vibe:preview :title="__('docs/input_sub.currency.sections.vibe_show.preview_title')">
            <vibe:preview.code>
<div class="flex flex-wrap gap-2 mb-4">
    <\vibe:button type="button" variant="secondary"
        @click="$dispatch('vibe:show', { target: 'currency-show-demo', open: false, data: { min_spent: '300000.00', service_fee: '12500.50' } })">
        {{ __('docs/input_sub.currency.sections.vibe_show.btn_1') }}
    </\vibe:button>
    <\vibe:button type="button" variant="secondary"
        @click="$dispatch('vibe:show', { target: 'currency-show-demo', open: false, data: { min_spent: '2500000.00', service_fee: '0.00' } })">
        {{ __('docs/input_sub.currency.sections.vibe_show.btn_2') }}
    </\vibe:button>
</div>

<\vibe:form id="currency-show-demo" action="{{ route('docs.form.store') }}" method="POST">
    @@csrf
    <\vibe:card>
        <\vibe:card.content class="space-y-4 pt-5">
            <\vibe:input.currency name="min_spent" label="Minimum Spent" prefix="Rp" placeholder="0" required />
            <\vibe:input.currency name="service_fee" label="Service Fee" prefix="Rp" thousand-separator="." decimal-separator="," precision="2" placeholder="0,00" />
        </\vibe:card.content>
        <\vibe:card.footer>
            <\vibe:button class="w-full" type="submit" variant="primary">Submit</\vibe:button>
        </\vibe:card.footer>
    </\vibe:card>
</\vibe:form>
            </vibe:preview.code>

            <div class="w-full max-w-lg mx-auto space-y-4" x-data="{ showPayloads: {{ \Illuminate\Support\Js::from($currencyShowPayloads) }} }">
                <div class="flex flex-wrap items-center justify-center gap-2">
                    <vibe:button
                        type="button"
                        variant="secondary"
                        :x-data="false"
                        @click="$dispatch('vibe:show', showPayloads.first)"
                    >
                        {{ __('docs/input_sub.currency.sections.vibe_show.btn_1') }}
                    </vibe:button>
                    <vibe:button
                        type="button"
                        variant="secondary"
                        :x-data="false"
                        @click="$dispatch('vibe:show', showPayloads.second)"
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

    {{-- Example 8: Controller Form Test --}}
    <x-docs.ui.section
        id="controller-test"
        :title="__('docs/input_sub.currency.sections.controller_test.title')"
        :description="__('docs/input_sub.currency.sections.controller_test.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.currency.sections.controller_test.preview_title')">
            <vibe:preview.code>
<\vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
    @@csrf
    <\vibe:card>
        <\vibe:card.header>
            <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/input_sub.currency.sections.controller_test.card_title') }}</h3>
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
                        <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/input_sub.currency.sections.controller_test.card_title') }}</h3>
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

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/input_sub.common.api.title')"
        :description="__('docs/input_sub.currency.api.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-input-currency" class="text-base font-semibold text-foreground">{{ __('docs/input_sub.currency.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/input_sub.currency.api.props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-events" class="text-base font-semibold text-foreground">{{ __('docs/input_sub.common.api.events_title') }}</h3>
                <x-docs.ui.props-table mode="events" :items="__('docs/input_sub.currency.api.events')" />
            </div>
        </div>
    </x-docs.ui.section>

    <x-slot:overlays>
        @include('docs.partials.form-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
