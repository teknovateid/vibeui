<x-docs.ui.page
    :title="__('docs/radio.title')"
    :description="__('docs/radio.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/radio.title'), 'url' => route('docs.radio.index')],
    ]"
    currentRoute="docs.radio.index"
>
    <x-docs.ui.hero
        :badge="__('docs/radio.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:radio"
        :group="__('docs/radio.group')"
        :title="__('docs/radio.title')"
        :description="__('docs/radio.description')"
        currentRoute="docs.radio.index"
    />

    @php
        $radioHeroCode = <<<'BLADE'
<vibe:radio.group name="region" label="Deployment Region">
    <vibe:radio name="region" value="sg" label="Singapore (ap-southeast-1)" checked />
    <vibe:radio name="region" value="jp" label="Tokyo (ap-northeast-1)" />
</vibe:radio.group>
BLADE;

        $radioUsageCode = <<<'BLADE'
<vibe:radio.group name="billing" label="Subscription Plan">
    <vibe:radio name="billing" value="monthly" label="Monthly" checked />
    <vibe:radio name="billing" value="yearly" label="Yearly" />
</vibe:radio.group>
BLADE;
    @endphp

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/radio.hero_preview.title')">
        <vibe:preview.code :code="$radioHeroCode" />
        <div class="w-full max-w-md">
            <vibe:radio.group name="hero_region" :label="__('docs/radio.hero_preview.plan_label')">
                <vibe:radio name="hero_region" value="sg" :label="__('docs/radio.hero_preview.opt1')" checked />
                <vibe:radio name="hero_region" value="jp" :label="__('docs/radio.hero_preview.opt2')" />
            </vibe:radio.group>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/radio.installation.title')"
        :description="__('docs/radio.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/radio.installation.cli_title')"
            code="php artisan vibe:component radio"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/radio.usage.title')"
        :description="__('docs/radio.usage.desc')"
        divider
    >
        <vibe:highlight
            language="blade"
            :title="__('docs/radio.usage.blade_title')"
            :code="$radioUsageCode"
        />
    </x-docs.ui.section>

    {{-- 1. Basic Usage --}}
    <x-docs.ui.section
        id="penggunaan-dasar"
        :title="__('docs/radio.basic_usage.title')"
        :description="__('docs/radio.basic_usage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/radio.basic_usage.preview_title')">
            <vibe:preview.code>
                <vibe:radio.group name="billing" label="{{ __('docs/radio.basic_usage.plan_label') }}" description="{{ __('docs/radio.basic_usage.plan_desc') }}">
                    <vibe:radio name="billing" value="monthly" label="{{ __('docs/radio.basic_usage.opt1') }}" checked />
                    <vibe:radio name="billing" value="yearly" label="{{ __('docs/radio.basic_usage.opt2') }}" />
                    <vibe:radio name="billing" value="lifetime" label="{{ __('docs/radio.basic_usage.opt3') }}" />
                </vibe:radio.group>
            </vibe:preview.code>
            <div class="w-full max-w-md">
                <vibe:radio.group name="billing_demo" :label="__('docs/radio.basic_usage.plan_label')" :description="__('docs/radio.basic_usage.plan_desc')">
                    <vibe:radio name="billing_demo" value="monthly" :label="__('docs/radio.basic_usage.opt1')" checked />
                    <vibe:radio name="billing_demo" value="yearly" :label="__('docs/radio.basic_usage.opt2')" />
                    <vibe:radio name="billing_demo" value="lifetime" :label="__('docs/radio.basic_usage.opt3')" />
                </vibe:radio.group>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Sizes --}}
    <x-docs.ui.section
        id="ukuran"
        :title="__('docs/radio.sizes.title')"
        :description="__('docs/radio.sizes.desc')"
        divider
    >
        <vibe:preview :title="__('docs/radio.sizes.preview_title')">
            <vibe:preview.code>
                <vibe:radio name="demo_size" value="xs" size="xs" label="{{ __('docs/radio.sizes.xs') }}" checked />
                <vibe:radio name="demo_size" value="sm" size="sm" label="{{ __('docs/radio.sizes.sm') }}" />
                <vibe:radio name="demo_size" value="md" size="md" label="{{ __('docs/radio.sizes.md') }}" />
                <vibe:radio name="demo_size" value="lg" size="lg" label="{{ __('docs/radio.sizes.lg') }}" />
                <vibe:radio name="demo_size" value="xl" size="xl" label="{{ __('docs/radio.sizes.xl') }}" />
            </vibe:preview.code>
            <div class="flex flex-col gap-3">
                <vibe:radio name="demo_size_live" value="xs" size="xs" :label="__('docs/radio.sizes.xs')" checked />
                <vibe:radio name="demo_size_live" value="sm" size="sm" :label="__('docs/radio.sizes.sm')" />
                <vibe:radio name="demo_size_live" value="md" size="md" :label="__('docs/radio.sizes.md')" />
                <vibe:radio name="demo_size_live" value="lg" size="lg" :label="__('docs/radio.sizes.lg')" />
                <vibe:radio name="demo_size_live" value="xl" size="xl" :label="__('docs/radio.sizes.xl')" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Color Variants --}}
    <x-docs.ui.section
        id="varian-warna"
        :title="__('docs/radio.variants.title')"
        :description="__('docs/radio.variants.desc')"
        divider
    >
        <vibe:preview :title="__('docs/radio.variants.preview_title')">
            <vibe:preview.code>
                <div class="flex flex-wrap gap-4 sm:gap-6">
                    <vibe:radio name="v_color" variant="primary" label="Primary" checked />
                    <vibe:radio name="v_color" variant="secondary" label="Secondary" />
                    <vibe:radio name="v_color" variant="success" label="Success" />
                    <vibe:radio name="v_color" variant="warning" label="Warning" />
                    <vibe:radio name="v_color" variant="danger" label="Danger" />
                    <vibe:radio name="v_color" variant="info" label="Info" />
                </div>
            </vibe:preview.code>
            <div class="flex flex-wrap gap-4 sm:gap-6">
                <vibe:radio name="v_color_live" variant="primary" label="Primary" checked />
                <vibe:radio name="v_color_live" variant="secondary" label="Secondary" />
                <vibe:radio name="v_color_live" variant="success" label="Success" />
                <vibe:radio name="v_color_live" variant="warning" label="Warning" />
                <vibe:radio name="v_color_live" variant="danger" label="Danger" />
                <vibe:radio name="v_color_live" variant="info" label="Info" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Card Variant --}}
    <x-docs.ui.section
        id="varian-card"
        :title="__('docs/radio.card.title')"
        :description="__('docs/radio.card.desc')"
        divider
    >
        <vibe:preview :title="__('docs/radio.card.preview_title')">
            <vibe:preview.code>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <vibe:radio variant="card" name="plan_card" value="dev" label="{{ __('docs/radio.card.card1_title') }}" description="{{ __('docs/radio.card.card1_desc') }}" checked />
                    <vibe:radio variant="card" name="plan_card" value="business" label="{{ __('docs/radio.card.card2_title') }}" description="{{ __('docs/radio.card.card2_desc') }}" />
                </div>
            </vibe:preview.code>
            <div class="w-full grid grid-cols-1 sm:grid-cols-2 gap-3">
                <vibe:radio variant="card" name="plan_card_live" value="dev" :label="__('docs/radio.card.card1_title')" :description="__('docs/radio.card.card1_desc')" checked />
                <vibe:radio variant="card" name="plan_card_live" value="business" :label="__('docs/radio.card.card2_title')" :description="__('docs/radio.card.card2_desc')" />
            </div>
        </vibe:preview>

        <div class="space-y-1 pt-2">
            <h3 class="text-sm font-semibold text-foreground">{{ __('docs/radio.card.card_hidden_title') }}</h3>
            <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/radio.card.card_hidden_desc')) !!}</p>
        </div>

        <vibe:preview :title="__('docs/radio.card.card_hidden_title')">
            <vibe:preview.code>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <vibe:radio variant="card" hide-indicator name="billing_cycle" value="monthly" label="{{ __('docs/radio.card.hidden1_title') }}" description="{{ __('docs/radio.card.hidden1_desc') }}" />
                    <vibe:radio variant="card" hide-indicator name="billing_cycle" value="annual" label="{{ __('docs/radio.card.hidden2_title') }}" description="{{ __('docs/radio.card.hidden2_desc') }}" checked />
                </div>
            </vibe:preview.code>
            <div class="w-full grid grid-cols-1 sm:grid-cols-2 gap-3">
                <vibe:radio variant="card" hide-indicator name="billing_cycle_live" value="monthly" :label="__('docs/radio.card.hidden1_title')" :description="__('docs/radio.card.hidden1_desc')" />
                <vibe:radio variant="card" hide-indicator name="billing_cycle_live" value="annual" :label="__('docs/radio.card.hidden2_title')" :description="__('docs/radio.card.hidden2_desc')" checked />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Form Submission Test --}}
    <x-docs.ui.section
        id="pengujian-form"
        :title="__('docs/radio.test.title')"
        :description="__('docs/radio.test.desc')"
        divider
    >
        <vibe:preview :title="__('docs/radio.test.preview_title')">
            <vibe:preview.code>
                <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
                    @@csrf
                    <vibe:card>
                        <vibe:card.header>
                            <p class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/radio.test.card_title') }}</p>
                            <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/radio.test.card_desc') }}</p>
                        </vibe:card.header>

                        <vibe:card.content class="space-y-6">
                            <vibe:radio.group name="membership_tier" label="{{ __('docs/radio.test.tier_group_label') }}" description="{{ __('docs/radio.test.tier_group_desc') }}">
                                <vibe:radio name="membership_tier" value="starter" label="{{ __('docs/radio.test.tier_starter') }}" />
                                <vibe:radio name="membership_tier" value="professional" label="{{ __('docs/radio.test.tier_pro') }}" checked />
                                <vibe:radio name="membership_tier" value="enterprise" label="{{ __('docs/radio.test.tier_enterprise') }}" />
                            </vibe:radio.group>

                            <vibe:radio.group name="payment_gateway" label="{{ __('docs/radio.test.payment_group_label') }}" description="{{ __('docs/radio.test.payment_group_desc') }}" variant="card">
                                <vibe:radio variant="card" name="payment_gateway" value="credit_card" label="{{ __('docs/radio.test.pay_cc_label') }}" description="{{ __('docs/radio.test.pay_cc_desc') }}" checked />
                                <vibe:radio variant="card" name="payment_gateway" value="bank_transfer" label="{{ __('docs/radio.test.pay_va_label') }}" description="{{ __('docs/radio.test.pay_va_desc') }}" />
                                <vibe:radio variant="card" name="payment_gateway" value="qris" label="{{ __('docs/radio.test.pay_qris_label') }}" description="{{ __('docs/radio.test.pay_qris_desc') }}" />
                            </vibe:radio.group>
                        </vibe:card.content>

                        <vibe:card.footer>
                            <vibe:button class="w-full" type="submit" variant="primary">
                                {{ __('docs/radio.test.submit_btn') }}
                            </vibe:button>
                        </vibe:card.footer>
                    </vibe:card>
                </vibe:form>
            </vibe:preview.code>

            <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
                @csrf
                <vibe:card>
                    <vibe:card.header>
                        <p class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/radio.test.card_title') }}</p>
                        <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/radio.test.card_desc') }}</p>
                    </vibe:card.header>

                    <vibe:card.content class="space-y-6">
                        <vibe:radio.group name="membership_tier" :label="__('docs/radio.test.tier_group_label')" :description="__('docs/radio.test.tier_group_desc')">
                            <vibe:radio name="membership_tier" value="starter" :label="__('docs/radio.test.tier_starter')" />
                            <vibe:radio name="membership_tier" value="professional" :label="__('docs/radio.test.tier_pro')" checked />
                            <vibe:radio name="membership_tier" value="enterprise" :label="__('docs/radio.test.tier_enterprise')" />
                        </vibe:radio.group>

                        <vibe:radio.group name="payment_gateway" :label="__('docs/radio.test.payment_group_label')" :description="__('docs/radio.test.payment_group_desc')" variant="card">
                            <vibe:radio variant="card" name="payment_gateway" value="credit_card" :label="__('docs/radio.test.pay_cc_label')" :description="__('docs/radio.test.pay_cc_desc')" checked />
                            <vibe:radio variant="card" name="payment_gateway" value="bank_transfer" :label="__('docs/radio.test.pay_va_label')" :description="__('docs/radio.test.pay_va_desc')" />
                            <vibe:radio variant="card" name="payment_gateway" value="qris" :label="__('docs/radio.test.pay_qris_label')" :description="__('docs/radio.test.pay_qris_desc')" />
                        </vibe:radio.group>
                    </vibe:card.content>

                    <vibe:card.footer>
                        <vibe:button class="w-full" type="submit" variant="primary">
                            {{ __('docs/radio.test.submit_btn') }}
                        </vibe:button>
                    </vibe:card.footer>
                </vibe:card>
            </vibe:form>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. API Reference --}}
    <x-docs.ui.section
        id="referensi-props"
        :title="__('docs/radio.props.title')"
        :description="__('docs/radio.props.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-3">
                <h3 id="api-radio-props" class="text-base font-semibold text-foreground">{{ __('docs/radio.props.main_title') }}</h3>
                <x-docs.ui.props-table :items="[
                    ['name', 'string | null', 'null', __('docs/radio.props.items.name')],
                    ['id', 'string | null', 'auto', __('docs/radio.props.items.id')],
                    ['value', 'string | null', 'null', __('docs/radio.props.items.value')],
                    ['label', 'string | null', 'null', __('docs/radio.props.items.label')],
                    ['description', 'string | null', 'null', __('docs/radio.props.items.description')],
                    ['checked', 'bool', 'false', __('docs/radio.props.items.checked')],
                    ['size', '\'xs\' | \'sm\' | \'md\' | \'lg\' | \'xl\'', '\'md\'', __('docs/radio.props.items.size')],
                    ['variant', '\'primary\' | \'default\' | \'secondary\' | \'success\' | \'warning\' | \'danger\' | \'destructive\' | \'info\' | \'card\'', '\'primary\'', __('docs/radio.props.items.variant')],
                    ['color', 'string | null', 'null', __('docs/radio.props.items.color')],
                    ['card', 'bool', 'false', __('docs/radio.props.items.card')],
                    ['indicator', 'bool', 'true', __('docs/radio.props.items.indicator')],
                    ['hideIndicator', 'bool', 'false', __('docs/radio.props.items.hideIndicator')],
                    ['error', 'string | bool | null', 'null', __('docs/radio.props.items.error')],
                    ['errorName', 'string | null', 'null', __('docs/radio.props.items.errorName')],
                    ['disabled', 'bool', 'false', __('docs/radio.props.items.disabled')],
                    ['wrapperClass', 'string | null', 'null', __('docs/radio.props.items.wrapperClass')],
                ]" />
            </div>

            <div class="space-y-3">
                <h3 id="api-radio-group-props" class="text-base font-semibold text-foreground">{{ __('docs/radio.group_props.title') }}</h3>
                <x-docs.ui.props-table :items="[
                    ['label', 'string | null', 'null', __('docs/radio.group_props.items.label')],
                    ['name', 'string | null', 'null', __('docs/radio.group_props.items.name')],
                    ['description', 'string | null', 'null', __('docs/radio.group_props.items.description')],
                    ['orientation', '\'vertical\' | \'horizontal\' | \'grid\'', '\'vertical\'', __('docs/radio.group_props.items.orientation')],
                    ['columns', '2 | 3 | 4', '2', __('docs/radio.group_props.items.columns')],
                    ['required', 'bool', 'false', __('docs/radio.group_props.items.required')],
                    ['error', 'string | bool | null', 'null', __('docs/radio.group_props.items.error')],
                    ['errorName', 'string | null', 'null', __('docs/radio.group_props.items.errorName')],
                ]" />
            </div>

            <div class="space-y-3">
                <h3 id="api-radio-slots" class="text-base font-semibold text-foreground">{{ __('docs/radio.slots.title') }}</h3>
                <x-docs.ui.props-table
                    mode="slots"
                    :items="[
                        ['default', __('docs/radio.slots.items.default')],
                    ]"
                />
            </div>
        </div>
    </x-docs.ui.section>

    <x-slot:overlays>
        @include('docs.partials.form-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
