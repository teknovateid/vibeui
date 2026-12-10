<x-docs.ui.page
    :title="__('docs/input_sub.otp.seo_title')"
    :description="__('docs/input_sub.otp.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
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
        currentRoute="docs.input.otp"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/input_sub.otp.hero_preview.title')">
        <vibe:preview.code>
<\vibe:input.otp
    name="otp_code"
    label="{{ __('docs/input_sub.otp.hero_preview.label') }}"
    length="6"
    separator="-"
    info="{{ __('docs/input_sub.otp.hero_preview.info') }}"
/>
        </vibe:preview.code>
        <div class="flex flex-col items-center justify-center">
            <vibe:input.otp
                name="otp_hero"
                :label="__('docs/input_sub.otp.hero_preview.label')"
                length="6"
                separator="-"
                :info="__('docs/input_sub.otp.hero_preview.info')"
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
        :description="__('docs/input_sub.otp.usage.desc')"
        divider
    >
        <vibe:highlight
            language="blade"
            :title="__('docs/input_sub.common.usage.blade_title')"
        >
<\vibe:input.otp name="otp_code" />
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- Example 1: Size --}}
    <x-docs.ui.section
        id="size"
        :title="__('docs/input_sub.otp.sections.size.title')"
        :description="__('docs/input_sub.otp.sections.size.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.otp.sections.size.preview_title')">
            <vibe:preview.code>
<\vibe:input.otp name="otp_xs" length="4" size="xs" />
<\vibe:input.otp name="otp_sm" length="4" size="sm" />
<\vibe:input.otp name="otp_md" length="4" size="md" />
<\vibe:input.otp name="otp_lg" length="4" size="lg" />
<\vibe:input.otp name="otp_xl" length="4" size="xl" />
            </vibe:preview.code>
            <div class="flex flex-col items-center justify-center gap-5">
                @foreach (['xs', 'sm', 'md', 'lg', 'xl'] as $sz)
                    <div class="flex flex-col items-center gap-1.5">
                        <span class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">size="{{ $sz }}"</span>
                        <vibe:input.otp :name="'otp_size_' . $sz" length="4" :size="$sz" />
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 2: Variants --}}
    <x-docs.ui.section
        id="variants"
        :title="__('docs/input_sub.otp.sections.variants.title')"
        :description="__('docs/input_sub.otp.sections.variants.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.otp.sections.variants.preview_title')">
            <vibe:preview.code>
<\vibe:input.otp name="otp_primary" length="4" variant="primary" value="1234" />
<\vibe:input.otp name="otp_outline" length="4" variant="outline" value="1234" />
<\vibe:input.otp name="otp_filled" length="4" variant="filled" value="1234" />
            </vibe:preview.code>
            <div class="flex flex-wrap items-center justify-center gap-6">
                @foreach (['primary', 'outline', 'filled'] as $var)
                    <div class="flex flex-col items-center gap-1.5">
                        <span class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">variant="{{ $var }}"</span>
                        <vibe:input.otp :name="'otp_var_' . $var" length="4" :variant="$var" value="1234" />
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 3: Masked Security PIN --}}
    <x-docs.ui.section
        id="mask"
        :title="__('docs/input_sub.otp.sections.mask.title')"
        :description="__('docs/input_sub.otp.sections.mask.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.otp.sections.mask.preview_title')">
            <vibe:preview.code>
<\vibe:input.otp
    name="security_pin"
    label="{{ __('docs/input_sub.otp.sections.mask.label') }}"
    length="6"
    mask
    info="{{ __('docs/input_sub.otp.sections.mask.info') }}"
/>
            </vibe:preview.code>
            <div class="flex flex-col items-center justify-center">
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

    {{-- Example 4: Alphanumeric Mode & Separators --}}
    <x-docs.ui.section
        id="alphanumeric"
        :title="__('docs/input_sub.otp.sections.alphanumeric.title')"
        :description="__('docs/input_sub.otp.sections.alphanumeric.desc')"
        divider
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
            <div class="flex flex-col items-center justify-center">
                <vibe:input.otp
                    name="pairing_code_demo"
                    :label="__('docs/input_sub.otp.sections.alphanumeric.label')"
                    length="8"
                    alphanumeric
                    separator="-"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 5: Form, Livewire & <vibe:form> Integration --}}
    <x-docs.ui.section
        id="form-integration"
        :title="__('docs/input_sub.otp.sections.form_integration.title')"
        :description="__('docs/input_sub.otp.sections.form_integration.desc')"
        divider
    >
        <div class="space-y-4">
            <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/input_sub.common.execution_modes_title') }}</h3>
            <div class="space-y-5">
                <div class="space-y-2">
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/input_sub.otp.sections.form_integration.traditional_desc')) !!}</p>
                    <vibe:highlight language="blade" :title="__('docs/input_sub.otp.sections.form_integration.traditional_title')">
<form method="POST" action="/verify">
    @@csrf
    <\vibe:input.otp name="token" length="6" />
    <\vibe:button type="submit" variant="primary">Submit</\vibe:button>
</form>
                    </vibe:highlight>
                </div>

                <div class="space-y-2">
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/input_sub.otp.sections.form_integration.vibe_form_desc')) !!}</p>
                    <vibe:highlight language="blade" :title="__('docs/input_sub.otp.sections.form_integration.vibe_form_title')">
<\vibe:form id="otp-form" action="/verify" method="POST" save-to-storage>
    @@csrf
    <\vibe:input.otp name="token" length="6" auto-submit />
</\vibe:form>
                    </vibe:highlight>
                </div>

                <div class="space-y-2">
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/input_sub.otp.sections.form_integration.livewire_desc')) !!}</p>
                    <vibe:highlight language="blade" :title="__('docs/input_sub.otp.sections.form_integration.livewire_title')">
<\vibe:input.otp wire:model="otp" length="6" separator="-" />
                    </vibe:highlight>
                </div>
            </div>
        </div>
    </x-docs.ui.section>

    {{-- Example 6: Live Controller Request Test --}}
    <x-docs.ui.section
        id="controller-test"
        :title="__('docs/input_sub.otp.sections.controller_test.title')"
        :description="__('docs/input_sub.otp.sections.controller_test.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.otp.sections.controller_test.preview_title')">
            <vibe:preview.code>
<\vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-sm mx-auto">
    @@csrf
    <\vibe:card>
        <\vibe:card.header>
            <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/input_sub.otp.sections.controller_test.card_title') }}</h3>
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
                        <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/input_sub.otp.sections.controller_test.card_title') }}</h3>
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

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/input_sub.common.api.title')"
        :description="__('docs/input_sub.otp.api.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-input-otp" class="text-base font-semibold text-foreground">{{ __('docs/input_sub.otp.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/input_sub.otp.api.props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-events" class="text-base font-semibold text-foreground">{{ __('docs/input_sub.common.api.events_title') }}</h3>
                <x-docs.ui.props-table mode="events" :items="__('docs/input_sub.otp.api.events')" />
            </div>
        </div>
    </x-docs.ui.section>

    <x-slot:overlays>
        @include('docs.partials.form-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
