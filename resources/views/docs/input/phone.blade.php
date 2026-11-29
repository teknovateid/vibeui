<x-docs.ui.page
    :title="__('docs/input_sub.phone.seo_title')"
    :description="__('docs/input_sub.phone.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/input_sub.common.home'), 'url' => '/'],
        ['name' => __('docs/input_sub.common.docs'), 'url' => route('docs.index')],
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
    />

    {{-- 1. Indonesian Mobile Format --}}
    <x-docs.ui.section
        id="format-indonesia"
        :title="__('docs/input_sub.phone.sections.id_format.title')"
        :description="__('docs/input_sub.phone.sections.id_format.desc')"
    >
        <vibe:preview :title="__('docs/input_sub.phone.sections.id_format.preview_title')">
            <vibe:preview.code>
<\vibe:input.phone
    label="{{ __('docs/input_sub.phone.sections.id_format.label') }}"
    name="whatsapp"
    placeholder="+62 812-3456-7890"
    info="{{ __('docs/input_sub.phone.sections.id_format.info') }}"
/>
            </vibe:preview.code>
            <div class="w-full max-w-sm">
                <vibe:input.phone
                    :label="__('docs/input_sub.phone.sections.id_format.label')"
                    name="whatsapp_demo"
                    placeholder="+62 812-3456-7890"
                    :info="__('docs/input_sub.phone.sections.id_format.info')"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Landline Format --}}
    <x-docs.ui.section
        id="format-kantor"
        :title="__('docs/input_sub.phone.sections.landline.title')"
        :description="__('docs/input_sub.phone.sections.landline.desc')"
        :divider="true"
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

    {{-- 3. Clean Digits Extraction --}}
    <x-docs.ui.section
        id="clean-value"
        :title="__('docs/input_sub.phone.sections.clean.title')"
        :description="__('docs/input_sub.phone.sections.clean.desc')"
        :divider="true"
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
            <div class="w-full max-w-sm space-y-3" x-data="{ postedVal: '6281234567890', emptyText: {{ Js::from(__('docs/input_sub.phone.sections.clean.empty_val')) }} }">
                <div @phone-change="postedVal = $event.detail">
                    <vibe:input.phone
                        :label="__('docs/input_sub.phone.sections.clean.clean_label')"
                        name="phone_clean"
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

        <div class="space-y-2 pt-2">
            <h3 class="text-sm font-semibold text-foreground">{{ __('docs/input_sub.phone.sections.clean.local_title') }}</h3>
            <p class="text-xs text-muted-foreground leading-relaxed">{!! __('docs/input_sub.phone.sections.clean.local_desc') !!}</p>
        </div>

        <vibe:preview :title="__('docs/input_sub.phone.sections.clean.local_preview_title')">
            <vibe:preview.code>
<\vibe:input.phone
    label="{{ __('docs/input_sub.phone.sections.clean.local_label') }}"
    name="phone_local"
    clean="local"
    value="081234567890"
/>
            </vibe:preview.code>
            <div class="w-full max-w-sm space-y-3" x-data="{ postedLocal: '081234567890', emptyText: {{ Js::from(__('docs/input_sub.phone.sections.clean.empty_val')) }} }">
                <div @phone-change="postedLocal = $event.detail">
                    <vibe:input.phone
                        :label="__('docs/input_sub.phone.sections.clean.local_label')"
                        name="phone_local"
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

    {{-- 4. Livewire 3 --}}
    <x-docs.ui.section
        id="livewire"
        :title="__('docs/input_sub.phone.sections.livewire.title')"
        :description="__('docs/input_sub.phone.sections.livewire.desc')"
        :divider="true"
    >
        <vibe:highlight language="blade">
{{-- Blade View --}}
<\vibe:input.phone
    wire:model="phone"
    clean
    label="WhatsApp Number"
    placeholder="+62 812-3456-7890"
/>
        </vibe:highlight>

        <vibe:highlight language="php">
class ContactForm extends Component
{
    public string $phone = ''; // Automatically synced as clean digits e.g. '6281234567890'

    public function save()
    {
        User::create(['phone' => $this->phone]);
    }
}
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 5. Usage inside <vibe:form> --}}
    <x-docs.ui.section
        id="dukungan-form"
        :title="__('docs/input_sub.phone.sections.vibe_form.title')"
        :description="__('docs/input_sub.phone.sections.vibe_form.desc')"
        :divider="true"
    >
        <vibe:highlight language="blade">
<\vibe:form id="customer-form" action="/customers" method="POST" save-to-storage>
    @@csrf

    <\vibe:input.phone
        name="phone_number"
        clean
        label="Contact Number"
        placeholder="+62 812-3456-7890"
        required
    />

    <\vibe:button type="submit">Save Contact</\vibe:button>
</\vibe:form>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 6. Controller Test --}}
    <x-docs.ui.section
        id="uji-coba-controller"
        :title="__('docs/input_sub.phone.sections.controller_test.title')"
        :description="__('docs/input_sub.phone.sections.controller_test.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/input_sub.phone.sections.controller_test.preview_title')">
            <vibe:preview.code>
<\vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
    @@csrf
    <\vibe:card>
        <\vibe:card.header>
            <h3 class="text-sm font-semibold text-foreground">{{ __('docs/input_sub.phone.sections.controller_test.card_title') }}</h3>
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
                        <h3 class="text-sm font-semibold text-foreground">{{ __('docs/input_sub.phone.sections.controller_test.card_title') }}</h3>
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

    {{-- 7. Props Reference --}}
    <x-docs.ui.section
        id="props-reference"
        :title="__('docs/input_sub.phone.sections.props.title')"
        :description="__('docs/input_sub.phone.sections.props.desc')"
        :divider="true"
    >
        <x-docs.ui.props-table :items="__('docs/input_sub.phone.props_items')" />
    </x-docs.ui.section>

    <x-slot:overlays>
        @include('docs.partials.form-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
