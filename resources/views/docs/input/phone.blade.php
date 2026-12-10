<x-docs.ui.page
    :title="__('docs/input_sub.phone.seo_title')"
    :description="__('docs/input_sub.phone.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/input_sub.common.input'), 'url' => route('docs.input.index')],
        ['name' => __('docs/input_sub.phone.breadcrumb'), 'url' => route('docs.input.phone')],
    ]"
    currentRoute="docs.input.phone"
>
    <x-docs.ui.hero
        :badge="__('docs/input_sub.common.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:input.phone"
        :group="__('docs/input_sub.phone.sub_badge')"
        :title="__('docs/input_sub.phone.title')"
        :description="__('docs/input_sub.phone.description')"
        currentRoute="docs.input.phone"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/input_sub.phone.hero_preview.title')">
        <vibe:preview.code>
<\vibe:input.phone
    label="{{ __('docs/input_sub.phone.hero_preview.label') }}"
    name="whatsapp"
    placeholder="+62 812-3456-7890"
    info="{{ __('docs/input_sub.phone.hero_preview.info') }}"
/>
        </vibe:preview.code>
        <div class="w-full max-w-sm">
            <vibe:input.phone
                :label="__('docs/input_sub.phone.hero_preview.label')"
                name="whatsapp_hero"
                placeholder="+62 812-3456-7890"
                :info="__('docs/input_sub.phone.hero_preview.info')"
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
        :description="__('docs/input_sub.phone.usage.desc')"
        divider
    >
        <vibe:highlight
            language="blade"
            :title="__('docs/input_sub.common.usage.blade_title')"
        >
<\vibe:input.phone name="phone" />
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- Example 1: Size --}}
    <x-docs.ui.section
        id="size"
        :title="__('docs/input_sub.phone.sections.size.title')"
        :description="__('docs/input_sub.phone.sections.size.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.phone.sections.size.preview_title')">
            <vibe:preview.code>
<\vibe:input.phone size="xs" value="081234567890" />
<\vibe:input.phone size="sm" value="081234567890" />
<\vibe:input.phone size="md" value="081234567890" />
<\vibe:input.phone size="lg" value="081234567890" />
<\vibe:input.phone size="xl" value="081234567890" />
            </vibe:preview.code>
            <div class="w-full max-w-sm space-y-3">
                @foreach (['xs', 'sm', 'md', 'lg', 'xl'] as $sz)
                    <div class="space-y-1">
                        <span class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">size="{{ $sz }}"</span>
                        <vibe:input.phone :name="'phone_size_' . $sz" :size="$sz" value="081234567890" />
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 2: Variants --}}
    <x-docs.ui.section
        id="variants"
        :title="__('docs/input_sub.phone.sections.variants.title')"
        :description="__('docs/input_sub.phone.sections.variants.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.phone.sections.variants.preview_title')">
            <vibe:preview.code>
<\vibe:input.phone variant="primary" value="081234567890" />
<\vibe:input.phone variant="outline" value="081234567890" />
<\vibe:input.phone variant="filled" value="081234567890" />
<\vibe:input.phone variant="flush" value="081234567890" />
<\vibe:input.phone variant="ghost" value="081234567890" />
            </vibe:preview.code>
            <div class="w-full max-w-sm space-y-3">
                @foreach (['primary', 'outline', 'filled', 'flush', 'ghost'] as $var)
                    <div class="space-y-1">
                        <span class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">variant="{{ $var }}"</span>
                        <vibe:input.phone :name="'phone_var_' . $var" :variant="$var" value="081234567890" />
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 3: Custom Mask & Area Codes --}}
    <x-docs.ui.section
        id="custom-mask"
        :title="__('docs/input_sub.phone.sections.landline.title')"
        :description="__('docs/input_sub.phone.sections.landline.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.phone.sections.landline.preview_title')">
            <vibe:preview.code>
<\vibe:input.phone
    label="{{ __('docs/input_sub.phone.sections.landline.label') }}"
    name="office_phone"
    country="NONE"
    mask="(021) ###-####"
    placeholder="(021) 555-0192"
/>
            </vibe:preview.code>
            <div class="w-full max-w-sm">
                <vibe:input.phone
                    :label="__('docs/input_sub.phone.sections.landline.label')"
                    name="office_phone_demo"
                    country="NONE"
                    mask="(021) ###-####"
                    placeholder="(021) 555-0192"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 4: Clean Digits Extraction --}}
    <x-docs.ui.section
        id="clean-digits"
        :title="__('docs/input_sub.phone.sections.clean.title')"
        :description="__('docs/input_sub.phone.sections.clean.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.phone.sections.clean.preview_title')">
            <vibe:preview.code>
<\vibe:input.phone
    label="{{ __('docs/input_sub.phone.sections.clean.clean_label') }}"
    name="phone_clean"
    clean
    value="081234567890"
/>
            </vibe:preview.code>
            <div class="w-full max-w-sm space-y-3" x-data="{ postedVal: '6281234567890', emptyText: {{ \Illuminate\Support\Js::from(__('docs/input_sub.phone.sections.clean.empty_val')) }} }">
                <div @phone-change="postedVal = $event.detail">
                    <vibe:input.phone
                        :label="__('docs/input_sub.phone.sections.clean.clean_label')"
                        name="phone_clean_demo"
                        clean
                        value="081234567890"
                    />
                </div>
                <div class="p-2.5 rounded-lg bg-muted/50 border border-border text-xs flex items-center justify-between">
                    <span class="text-muted-foreground font-mono">{{ __('docs/input_sub.phone.sections.clean.livewire_val_label') }}</span>
                    <span class="font-mono font-bold text-primary tabular-nums" x-text="postedVal || emptyText"></span>
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 5: Local Prefix Format (08xx) --}}
    <x-docs.ui.section
        id="local-format"
        :title="__('docs/input_sub.phone.sections.local.title')"
        :description="__('docs/input_sub.phone.sections.local.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.phone.sections.local.preview_title')">
            <vibe:preview.code>
<\vibe:input.phone
    label="{{ __('docs/input_sub.phone.sections.local.local_label') }}"
    name="phone_local"
    clean="local"
    value="081234567890"
/>
            </vibe:preview.code>
            <div class="w-full max-w-sm space-y-3" x-data="{ postedLocal: '081234567890', emptyText: {{ \Illuminate\Support\Js::from(__('docs/input_sub.phone.sections.clean.empty_val')) }} }">
                <div @phone-change="postedLocal = $event.detail">
                    <vibe:input.phone
                        :label="__('docs/input_sub.phone.sections.local.local_label')"
                        name="phone_local_demo"
                        clean="local"
                        value="081234567890"
                    />
                </div>
                <div class="p-2.5 rounded-lg bg-muted/50 border border-border text-xs flex items-center justify-between">
                    <span class="text-muted-foreground font-mono">{{ __('docs/input_sub.phone.sections.clean.livewire_val_label') }}</span>
                    <span class="font-mono font-bold text-primary tabular-nums" x-text="postedLocal || emptyText"></span>
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 6: Livewire 3 & <vibe:form> Integration --}}
    <x-docs.ui.section
        id="integration"
        :title="__('docs/input_sub.phone.sections.integration.title')"
        :description="__('docs/input_sub.phone.sections.integration.desc')"
        divider
    >
        <div class="space-y-4">
            <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/input_sub.common.execution_modes_title') }}</h3>
            <div class="space-y-5">
                <div class="space-y-2">
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/input_sub.phone.sections.integration.blade_desc')) !!}</p>
                    <vibe:highlight language="blade" :title="__('docs/input_sub.phone.sections.integration.blade_title')">
<\vibe:input.phone
    wire:model="phone"
    clean
    label="WhatsApp Number"
    placeholder="+62 812-3456-7890"
/>
                    </vibe:highlight>
                </div>

                <div class="space-y-2">
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/input_sub.phone.sections.integration.php_desc')) !!}</p>
                    <vibe:highlight language="php" :title="__('docs/input_sub.phone.sections.integration.php_title')">
class ContactForm extends Component
{
    public string $phone = ''; // Syncs as clean digits, e.g. '6281234567890'

    public function save(): void
    {
        User::create(['phone' => $this->phone]);
    }
}
                    </vibe:highlight>
                </div>

                <div class="space-y-2">
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/input_sub.phone.sections.integration.form_desc')) !!}</p>
                    <vibe:highlight language="blade" :title="__('docs/input_sub.phone.sections.integration.form_title')">
<\vibe:form id="customer-form" action="/customers" method="POST" save-to-storage>
    @@csrf

    <\vibe:input.phone
        name="phone_number"
        clean
        label="Contact Number"
        placeholder="+62 812-3456-7890"
        required
    />

    <\vibe:button type="submit" variant="primary">Save Contact</\vibe:button>
</\vibe:form>
                    </vibe:highlight>
                </div>
            </div>
        </div>
    </x-docs.ui.section>

    {{-- Example 7: Controller Test --}}
    <x-docs.ui.section
        id="controller-test"
        :title="__('docs/input_sub.phone.sections.controller_test.title')"
        :description="__('docs/input_sub.phone.sections.controller_test.desc')"
        divider
    >
        <vibe:preview :title="__('docs/input_sub.phone.sections.controller_test.preview_title')">
            <vibe:preview.code>
<\vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
    @@csrf
    <\vibe:card>
        <\vibe:card.header>
            <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/input_sub.phone.sections.controller_test.card_title') }}</h3>
            <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/input_sub.phone.sections.controller_test.card_desc') }}</p>
        </\vibe:card.header>
        <\vibe:card.content class="space-y-4">
            <\vibe:input.phone name="phone_id" label="{{ __('docs/input_sub.phone.sections.controller_test.id_label') }}" placeholder="+62 812-3456-7890" />
            <\vibe:input.phone name="phone_clean" label="{{ __('docs/input_sub.phone.sections.controller_test.clean_label') }}" clean placeholder="+62 812-3456-7890" />
            <\vibe:input.phone name="phone_intl" label="{{ __('docs/input_sub.phone.sections.controller_test.intl_label') }}" country="NONE" mask="+## (###) ###-####" placeholder="+62 (812) 345-6789" />
        </\vibe:card.content>
        <\vibe:card.footer>
            <\vibe:button class="w-full" type="submit" variant="primary">{{ __('docs/input_sub.phone.sections.controller_test.submit_btn') }}</\vibe:button>
        </\vibe:card.footer>
    </\vibe:card>
</\vibe:form>
            </vibe:preview.code>

            <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
                @csrf
                <vibe:card>
                    <vibe:card.header>
                        <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/input_sub.phone.sections.controller_test.card_title') }}</h3>
                        <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/input_sub.phone.sections.controller_test.card_desc') }}</p>
                    </vibe:card.header>
                    <vibe:card.content class="space-y-4">
                        <vibe:input.phone name="phone_id" :label="__('docs/input_sub.phone.sections.controller_test.id_label')" placeholder="+62 812-3456-7890" />
                        <vibe:input.phone name="phone_clean" :label="__('docs/input_sub.phone.sections.controller_test.clean_label')" clean placeholder="+62 812-3456-7890" />
                        <vibe:input.phone name="phone_intl" :label="__('docs/input_sub.phone.sections.controller_test.intl_label')" country="NONE" mask="+## (###) ###-####" placeholder="+62 (812) 345-6789" />
                    </vibe:card.content>
                    <vibe:card.footer>
                        <vibe:button class="w-full" type="submit" variant="primary">{{ __('docs/input_sub.phone.sections.controller_test.submit_btn') }}</vibe:button>
                    </vibe:card.footer>
                </vibe:card>
            </vibe:form>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/input_sub.common.api.title')"
        :description="__('docs/input_sub.phone.api.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-input-phone" class="text-base font-semibold text-foreground">{{ __('docs/input_sub.phone.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/input_sub.phone.api.props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-events" class="text-base font-semibold text-foreground">{{ __('docs/input_sub.common.api.events_title') }}</h3>
                <x-docs.ui.props-table mode="events" :items="__('docs/input_sub.phone.api.events')" />
            </div>
        </div>
    </x-docs.ui.section>

    <x-slot:overlays>
        @include('docs.partials.form-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
