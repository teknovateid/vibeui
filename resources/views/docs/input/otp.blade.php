<x-docs.ui.page
    :title="__('docs/input_sub.otp.seo_title')"
    :description="__('docs/input_sub.otp.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/input_sub.common.home'), 'url' => '/'],
        ['name' => __('docs/input_sub.common.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/input_sub.common.input'), 'url' => route('docs.input.index')],
        ['name' => __('docs/input_sub.otp.breadcrumb'), 'url' => route('docs.input.otp')],
    ]"
    currentRoute="docs.input.otp"
>
    <x-docs.ui.hero
        :badge="__('docs/input_sub.common.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:input.otp"
        :group="__('docs/input_sub.otp.sub_badge')"
        :title="__('docs/input_sub.otp.title')"
        :description="__('docs/input_sub.otp.description')"
    />

    {{-- 1. Basic Usage --}}
    <x-docs.ui.section
        id="penggunaan-dasar"
        :title="__('docs/input_sub.otp.sections.basic.title')"
        :description="__('docs/input_sub.otp.sections.basic.desc')"
    >
        <vibe:preview :title="__('docs/input_sub.otp.sections.basic.preview_title')">
            <vibe:preview.code>
<\vibe:input.otp
    name="otp_code"
    label="{{ __('docs/input_sub.otp.sections.basic.label') }}"
    length="6"
    info="{{ __('docs/input_sub.otp.sections.basic.info') }}"
/>
            </vibe:preview.code>
            <div class="space-y-3">
                <vibe:input.otp
                    name="otp_demo"
                    :label="__('docs/input_sub.otp.sections.basic.label')"
                    length="6"
                    :info="__('docs/input_sub.otp.sections.basic.info')"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Masked Security PIN --}}
    <x-docs.ui.section
        id="mode-pin-mask"
        :title="__('docs/input_sub.otp.sections.mask.title')"
        :description="__('docs/input_sub.otp.sections.mask.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.otp.sections.mask.preview_title')">
            <vibe:preview.code>
<\vibe:input.otp
    name="security_pin"
    label="{{ __('docs/input_sub.otp.sections.mask.label') }}"
    length="6"
    mask
/>
            </vibe:preview.code>
            <div class="space-y-3">
                <vibe:input.otp
                    name="pin_demo"
                    :label="__('docs/input_sub.otp.sections.mask.label')"
                    length="6"
                    mask
                    :info="__('docs/input_sub.otp.sections.mask.info')"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Sizes --}}
    <x-docs.ui.section
        id="pilihan-ukuran"
        :title="__('docs/input_sub.otp.sections.sizes.title')"
        :description="__('docs/input_sub.otp.sections.sizes.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.otp.sections.sizes.preview_title')">
            <vibe:preview.code>
<\vibe:input.otp name="otp_xs" length="4" size="xs" />
<\vibe:input.otp name="otp_sm" length="4" size="sm" />
<\vibe:input.otp name="otp_md" length="4" size="md" />
<\vibe:input.otp name="otp_lg" length="4" size="lg" />
<\vibe:input.otp name="otp_xl" length="4" size="xl" />
            </vibe:preview.code>
            <div class="space-y-6">
                @foreach (['xs', 'sm', 'md', 'lg', 'xl'] as $sz)
                    <div class="space-y-1">
                        <span class="text-xs text-muted-foreground font-mono">{{ __('docs/input_sub.otp.sections.sizes.' . $sz) }}</span>
                        <vibe:input.otp :name="'otp_' . $sz" length="4" :size="$sz" />
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Form Integration --}}
    <x-docs.ui.section
        id="dukungan-form"
        :title="__('docs/input_sub.otp.sections.form_integration.title')"
        :description="__('docs/input_sub.otp.sections.form_integration.desc')"
        :divider="true"
    >
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            <div class="p-4 rounded-xl border border-border bg-card space-y-2.5">
                <h3 class="font-bold text-foreground">{{ __('docs/input_sub.otp.sections.form_integration.traditional_title') }}</h3>
                <p class="text-muted-foreground leading-relaxed">{!! __('docs/input_sub.otp.sections.form_integration.traditional_desc') !!}</p>
                <vibe:highlight language="blade">
<form method="POST" action="/verify">
    @@csrf
    <\vibe:input.otp name="token" length="6" />
    <\vibe:button type="submit">Submit</\vibe:button>
</form>
                </vibe:highlight>
            </div>

            <div class="p-4 rounded-xl border border-border bg-card space-y-2.5">
                <h3 class="font-bold text-foreground">{{ __('docs/input_sub.otp.sections.form_integration.vibe_form_title') }}</h3>
                <p class="text-muted-foreground leading-relaxed">{!! __('docs/input_sub.otp.sections.form_integration.vibe_form_desc') !!}</p>
                <vibe:highlight language="blade">
<\vibe:form id="otp-form" action="/verify" save-to-storage>
    @@csrf
    <\vibe:input.otp name="token" length="6" auto-submit />
</\vibe:form>
                </vibe:highlight>
            </div>
        </div>
    </x-docs.ui.section>

    {{-- 5. Live Controller Request Test --}}
    <x-docs.ui.section
        id="uji-coba-controller"
        :title="__('docs/input_sub.otp.sections.controller_test.title')"
        :description="__('docs/input_sub.otp.sections.controller_test.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.otp.sections.controller_test.preview_title')">
            <vibe:preview.code>
<\vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-sm mx-auto">
    @@csrf
    <\vibe:card>
        <\vibe:card.header>
            <h3 class="text-sm font-semibold text-foreground">{{ __('docs/input_sub.otp.sections.controller_test.card_title') }}</h3>
            <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/input_sub.otp.sections.controller_test.card_desc') }}</p>
        </\vibe:card.header>
        <\vibe:card.content class="space-y-4">
            <\vibe:input.otp name="otp_code" length="6" label="{{ __('docs/input_sub.otp.sections.controller_test.otp_label') }}" />
            <\vibe:input.otp name="pin_4" length="4" label="{{ __('docs/input_sub.otp.sections.controller_test.pin_label') }}" mask />
        </\vibe:card.content>
        <\vibe:card.footer>
            <\vibe:button class="w-full" type="submit" variant="primary">{{ __('docs/input_sub.otp.sections.controller_test.submit_btn') }}</\vibe:button>
        </\vibe:card.footer>
    </\vibe:card>
</\vibe:form>
            </vibe:preview.code>

            <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-sm mx-auto">
                @csrf
                <vibe:card>
                    <vibe:card.header>
                        <h3 class="text-sm font-semibold text-foreground">{{ __('docs/input_sub.otp.sections.controller_test.card_title') }}</h3>
                        <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/input_sub.otp.sections.controller_test.card_desc') }}</p>
                    </vibe:card.header>
                    <vibe:card.content class="space-y-4">
                        <vibe:input.otp name="otp_code" length="6" :label="__('docs/input_sub.otp.sections.controller_test.otp_label')" />
                        <vibe:input.otp name="pin_4" length="4" :label="__('docs/input_sub.otp.sections.controller_test.pin_label')" mask />
                    </vibe:card.content>
                    <vibe:card.footer>
                        <vibe:button class="w-full" type="submit" variant="primary">{{ __('docs/input_sub.otp.sections.controller_test.submit_btn') }}</vibe:button>
                    </vibe:card.footer>
                </vibe:card>
            </vibe:form>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Alphanumeric Mode & Separators --}}
    <x-docs.ui.section
        id="mode-alfanumerik"
        :title="__('docs/input_sub.otp.sections.alphanumeric.title')"
        :description="__('docs/input_sub.otp.sections.alphanumeric.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.otp.sections.alphanumeric.preview_title')">
            <vibe:preview.code>
<\vibe:input.otp
    name="pairing_code"
    label="{{ __('docs/input_sub.otp.sections.alphanumeric.label') }}"
    length="8"
    alphanumeric
    separator="-"
    auto-submit
/>
            </vibe:preview.code>
            <vibe:input.otp
                name="pairing_code_demo"
                :label="__('docs/input_sub.otp.sections.alphanumeric.label')"
                length="8"
                alphanumeric
                separator="-"
            />
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 7. Props Reference --}}
    <x-docs.ui.section
        id="props-reference"
        :title="__('docs/input_sub.otp.sections.props.title')"
        :description="__('docs/input_sub.otp.sections.props.desc')"
        :divider="true"
    >
        <x-docs.ui.props-table :items="__('docs/input_sub.otp.props_items')" />
    </x-docs.ui.section>

    <x-slot:overlays>
        @include('docs.partials.form-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
