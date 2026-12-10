<x-docs.ui.page
    :title="__('docs/checkbox.title')"
    :description="__('docs/checkbox.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/checkbox.title'), 'url' => route('docs.checkbox.index')],
    ]"
    currentRoute="docs.checkbox.index"
>
    <x-docs.ui.hero
        :badge="__('docs/checkbox.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:checkbox"
        :group="__('docs/checkbox.group')"
        :title="__('docs/checkbox.title')"
        :description="__('docs/checkbox.description')"
        currentRoute="docs.checkbox.index"
    />

    @php
        $checkboxHeroCode = <<<'BLADE'
<vibe:checkbox
    variant="card"
    name="auto_backup"
    label="Enable automatic cloud backups"
    description="Encrypt and snapshot workspace files every 24 hours."
    checked
/>
BLADE;

        $checkboxUsageCode = <<<'BLADE'
<vibe:checkbox name="terms" label="Accept terms and conditions" />
BLADE;
    @endphp

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/checkbox.hero_preview.title')">
        <vibe:preview.code :code="$checkboxHeroCode" />
        <div class="w-full max-w-md">
            <vibe:checkbox
                variant="card"
                name="hero_auto_backup"
                :label="__('docs/checkbox.hero_preview.label')"
                :description="__('docs/checkbox.hero_preview.desc')"
                checked
            />
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/checkbox.installation.title')"
        :description="__('docs/checkbox.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/checkbox.installation.cli_title')"
            code="php artisan vibe:component checkbox"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/checkbox.usage.title')"
        :description="__('docs/checkbox.usage.desc')"
        divider
    >
        <vibe:highlight
            language="blade"
            :title="__('docs/checkbox.usage.blade_title')"
            :code="$checkboxUsageCode"
        />
    </x-docs.ui.section>

    {{-- 1. Basic Usage --}}
    <x-docs.ui.section
        id="penggunaan-dasar"
        :title="__('docs/checkbox.basic_usage.title')"
        :description="__('docs/checkbox.basic_usage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/checkbox.basic_usage.preview_title')">
            <vibe:preview.code>
                <vibe:checkbox name="terms" label="{{ __('docs/checkbox.basic_usage.label') }}" description="{{ __('docs/checkbox.basic_usage.desc_text') }}" checked />
            </vibe:preview.code>
            <div class="w-full max-w-md">
                <vibe:checkbox name="terms" :label="__('docs/checkbox.basic_usage.label')" :description="__('docs/checkbox.basic_usage.desc_text')" checked />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. State Indeterminate --}}
    <x-docs.ui.section
        id="state-indeterminate"
        :title="__('docs/checkbox.indeterminate.title')"
        :description="__('docs/checkbox.indeterminate.desc')"
        divider
    >
        <vibe:preview :title="__('docs/checkbox.indeterminate.preview_title')">
            <vibe:preview.code>
                <vibe:checkbox name="select_all" :indeterminate="true" label="{{ __('docs/checkbox.indeterminate.label') }}" />
            </vibe:preview.code>
            <div class="w-full max-w-md">
                <vibe:checkbox name="select_all" :indeterminate="true" :label="__('docs/checkbox.indeterminate.label')" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Sizes --}}
    <x-docs.ui.section
        id="ukuran"
        :title="__('docs/checkbox.sizes.title')"
        :description="__('docs/checkbox.sizes.desc')"
        divider
    >
        <vibe:preview :title="__('docs/checkbox.sizes.preview_title')">
            <vibe:preview.code>
                <vibe:checkbox size="xs" label="{{ __('docs/checkbox.sizes.xs') }}" checked />
                <vibe:checkbox size="sm" label="{{ __('docs/checkbox.sizes.sm') }}" checked />
                <vibe:checkbox size="md" label="{{ __('docs/checkbox.sizes.md') }}" checked />
                <vibe:checkbox size="lg" label="{{ __('docs/checkbox.sizes.lg') }}" checked />
                <vibe:checkbox size="xl" label="{{ __('docs/checkbox.sizes.xl') }}" checked />
            </vibe:preview.code>
            <div class="flex flex-col gap-3">
                <vibe:checkbox size="xs" :label="__('docs/checkbox.sizes.xs')" checked />
                <vibe:checkbox size="sm" :label="__('docs/checkbox.sizes.sm')" checked />
                <vibe:checkbox size="md" :label="__('docs/checkbox.sizes.md')" checked />
                <vibe:checkbox size="lg" :label="__('docs/checkbox.sizes.lg')" checked />
                <vibe:checkbox size="xl" :label="__('docs/checkbox.sizes.xl')" checked />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Color Variants --}}
    <x-docs.ui.section
        id="varian-warna"
        :title="__('docs/checkbox.variants.title')"
        :description="__('docs/checkbox.variants.desc')"
        divider
    >
        <vibe:preview :title="__('docs/checkbox.variants.preview_title')">
            <vibe:preview.code>
                <div class="flex flex-wrap gap-4 sm:gap-6">
                    <vibe:checkbox name="cb_primary" variant="primary" label="Primary" checked />
                    <vibe:checkbox name="cb_secondary" variant="secondary" label="Secondary" checked />
                    <vibe:checkbox name="cb_success" variant="success" label="Success" checked />
                    <vibe:checkbox name="cb_warning" variant="warning" label="Warning" checked />
                    <vibe:checkbox name="cb_danger" variant="danger" label="Danger" checked />
                    <vibe:checkbox name="cb_info" variant="info" label="Info" checked />
                </div>
            </vibe:preview.code>
            <div class="flex flex-wrap gap-4 sm:gap-6">
                <vibe:checkbox name="cb_primary_live" variant="primary" label="Primary" checked />
                <vibe:checkbox name="cb_secondary_live" variant="secondary" label="Secondary" checked />
                <vibe:checkbox name="cb_success_live" variant="success" label="Success" checked />
                <vibe:checkbox name="cb_warning_live" variant="warning" label="Warning" checked />
                <vibe:checkbox name="cb_danger_live" variant="danger" label="Danger" checked />
                <vibe:checkbox name="cb_info_live" variant="info" label="Info" checked />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Card Variant --}}
    <x-docs.ui.section
        id="varian-card"
        :title="__('docs/checkbox.card.title')"
        :description="__('docs/checkbox.card.desc')"
        divider
    >
        <vibe:preview :title="__('docs/checkbox.card.preview_title')">
            <vibe:preview.code>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <vibe:checkbox variant="card" name="opt_email" label="{{ __('docs/checkbox.card.opt1_title') }}" description="{{ __('docs/checkbox.card.opt1_desc') }}" checked />
                    <vibe:checkbox variant="card" name="opt_2fa" label="{{ __('docs/checkbox.card.opt2_title') }}" description="{{ __('docs/checkbox.card.opt2_desc') }}" />
                </div>
            </vibe:preview.code>
            <div class="w-full grid grid-cols-1 sm:grid-cols-2 gap-3">
                <vibe:checkbox variant="card" name="opt_email" :label="__('docs/checkbox.card.opt1_title')" :description="__('docs/checkbox.card.opt1_desc')" checked />
                <vibe:checkbox variant="card" name="opt_2fa" :label="__('docs/checkbox.card.opt2_title')" :description="__('docs/checkbox.card.opt2_desc')" />
            </div>
        </vibe:preview>

        <div class="space-y-1 pt-2">
            <h3 class="text-sm font-semibold text-foreground">{{ __('docs/checkbox.card.card_hidden_title') }}</h3>
            <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/checkbox.card.card_hidden_desc')) !!}</p>
        </div>

        <vibe:preview :title="__('docs/checkbox.card.card_hidden_title')">
            <vibe:preview.code>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <vibe:checkbox variant="card" hide-indicator name="plan_pro" label="{{ __('docs/checkbox.card.hidden1_title') }}" description="{{ __('docs/checkbox.card.hidden1_desc') }}" checked />
                    <vibe:checkbox variant="card" hide-indicator name="plan_ent" label="{{ __('docs/checkbox.card.hidden2_title') }}" description="{{ __('docs/checkbox.card.hidden2_desc') }}" />
                </div>
            </vibe:preview.code>
            <div class="w-full grid grid-cols-1 sm:grid-cols-2 gap-3">
                <vibe:checkbox variant="card" hide-indicator name="plan_pro" :label="__('docs/checkbox.card.hidden1_title')" :description="__('docs/checkbox.card.hidden1_desc')" checked />
                <vibe:checkbox variant="card" hide-indicator name="plan_ent" :label="__('docs/checkbox.card.hidden2_title')" :description="__('docs/checkbox.card.hidden2_desc')" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Checkbox Group & Select All --}}
    <x-docs.ui.section
        id="checkbox-group"
        :title="__('docs/checkbox.checkbox_group.title')"
        :description="__('docs/checkbox.checkbox_group.desc')"
        divider
    >
        <vibe:preview :title="__('docs/checkbox.checkbox_group.preview_title')">
            <vibe:preview.code>
<\vibe:checkbox.group
    label="{{ __('docs/checkbox.checkbox_group.group_label') }}"
    description="{{ __('docs/checkbox.checkbox_group.group_desc') }}"
    check-all
    check-all-label="{{ __('docs/checkbox.checkbox_group.all_label') }}"
    orientation="grid"
    :columns="2"
>
    <\vibe:checkbox name="skills[]" value="laravel" label="Laravel & PHP" checked />
    <\vibe:checkbox name="skills[]" value="tailwind" label="Tailwind CSS v4" checked />
    <\vibe:checkbox name="skills[]" value="alpine" label="Alpine.js" />
    <\vibe:checkbox name="skills[]" value="livewire" label="Livewire 3" />
</\vibe:checkbox.group>
            </vibe:preview.code>
            <div class="w-full max-w-lg">
                <vibe:checkbox.group
                    :label="__('docs/checkbox.checkbox_group.group_label')"
                    :description="__('docs/checkbox.checkbox_group.group_desc')"
                    check-all
                    :check-all-label="__('docs/checkbox.checkbox_group.all_label')"
                    orientation="grid"
                    :columns="2"
                >
                    <vibe:checkbox name="skills[]" value="laravel" label="Laravel & PHP" checked />
                    <vibe:checkbox name="skills[]" value="tailwind" label="Tailwind CSS v4" checked />
                    <vibe:checkbox name="skills[]" value="alpine" label="Alpine.js" />
                    <vibe:checkbox name="skills[]" value="livewire" label="Livewire 3" />
                </vibe:checkbox.group>
            </div>
        </vibe:preview>

        <div class="space-y-1 pt-2">
            <h3 class="text-sm font-semibold text-foreground">{{ __('docs/checkbox.checkbox_group.custom_title') }}</h3>
            <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/checkbox.checkbox_group.custom_desc')) !!}</p>
        </div>

        <vibe:preview :title="__('docs/checkbox.checkbox_group.custom_preview_title')">
            <vibe:preview.code>
<\vibe:checkbox.group
    label="{{ __('docs/checkbox.checkbox_group.perm_group_label') }}"
    description="{{ __('docs/checkbox.checkbox_group.perm_group_desc') }}"
>
    <\vibe:checkbox.all variant="success" label="{{ __('docs/checkbox.checkbox_group.perm_all_label') }}" />
    <div class="pl-6 space-y-2 border-l border-border/70">
        <\vibe:checkbox name="scopes[]" value="read" label="{{ __('docs/checkbox.checkbox_group.perm_read') }}" checked />
        <\vibe:checkbox name="scopes[]" value="write" label="{{ __('docs/checkbox.checkbox_group.perm_write') }}" />
        <\vibe:checkbox name="scopes[]" value="billing" label="{{ __('docs/checkbox.checkbox_group.perm_billing') }}" />
        <\vibe:checkbox name="scopes[]" value="audit" label="{{ __('docs/checkbox.checkbox_group.perm_audit') }}" checked disabled />
    </div>
</\vibe:checkbox.group>
            </vibe:preview.code>
            <div class="w-full max-w-lg">
                <vibe:checkbox.group
                    :label="__('docs/checkbox.checkbox_group.perm_group_label')"
                    :description="__('docs/checkbox.checkbox_group.perm_group_desc')"
                >
                    <vibe:checkbox.all variant="success" :label="__('docs/checkbox.checkbox_group.perm_all_label')" />
                    <div class="pl-6 space-y-2 border-l border-border/70">
                        <vibe:checkbox name="scopes_demo[]" value="read" :label="__('docs/checkbox.checkbox_group.perm_read')" checked />
                        <vibe:checkbox name="scopes_demo[]" value="write" :label="__('docs/checkbox.checkbox_group.perm_write')" />
                        <vibe:checkbox name="scopes_demo[]" value="billing" :label="__('docs/checkbox.checkbox_group.perm_billing')" />
                        <vibe:checkbox name="scopes_demo[]" value="audit" :label="__('docs/checkbox.checkbox_group.perm_audit')" checked disabled />
                    </div>
                </vibe:checkbox.group>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 7. Form Submission Test --}}
    <x-docs.ui.section
        id="pengujian-form"
        :title="__('docs/checkbox.test.title')"
        :description="__('docs/checkbox.test.desc')"
        divider
    >
        <vibe:preview :title="__('docs/checkbox.test.preview_title')">
            <vibe:preview.code>
                <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
                    @@csrf
                    <vibe:card>
                        <vibe:card.header>
                            <p class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/checkbox.test.card_title') }}</p>
                            <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/checkbox.test.card_desc') }}</p>
                        </vibe:card.header>

                        <vibe:card.content class="space-y-5">
                            <vibe:checkbox name="agree_terms" value="1" label="{{ __('docs/checkbox.test.agree_label') }}" description="{{ __('docs/checkbox.test.agree_desc') }}" checked />

                            <vibe:checkbox.group label="{{ __('docs/checkbox.test.channels_group_label') }}" description="{{ __('docs/checkbox.test.channels_group_desc') }}">
                                <vibe:checkbox name="notifications[]" value="email" label="{{ __('docs/checkbox.test.channel_email') }}" checked />
                                <vibe:checkbox name="notifications[]" value="sms" label="{{ __('docs/checkbox.test.channel_sms') }}" />
                                <vibe:checkbox name="notifications[]" value="whatsapp" label="{{ __('docs/checkbox.test.channel_whatsapp') }}" checked />
                            </vibe:checkbox.group>

                            <div class="space-y-2">
                                <label class="block text-xs font-semibold text-foreground">{{ __('docs/checkbox.test.addons_heading') }}</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <vibe:checkbox variant="card" name="addons[]" value="cloud_backup" label="{{ __('docs/checkbox.test.addon_backup_label') }}" description="{{ __('docs/checkbox.test.addon_backup_desc') }}" checked />
                                    <vibe:checkbox variant="card" name="addons[]" value="priority_support" label="{{ __('docs/checkbox.test.addon_support_label') }}" description="{{ __('docs/checkbox.test.addon_support_desc') }}" />
                                </div>
                            </div>
                        </vibe:card.content>

                        <vibe:card.footer>
                            <vibe:button class="w-full" type="submit" variant="primary">
                                {{ __('docs/checkbox.test.submit_btn') }}
                            </vibe:button>
                        </vibe:card.footer>
                    </vibe:card>
                </vibe:form>
            </vibe:preview.code>

            <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
                @csrf
                <vibe:card>
                    <vibe:card.header>
                        <p class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/checkbox.test.card_title') }}</p>
                        <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/checkbox.test.card_desc') }}</p>
                    </vibe:card.header>

                    <vibe:card.content class="space-y-5">
                        <vibe:checkbox name="agree_terms" value="1" :label="__('docs/checkbox.test.agree_label')" :description="__('docs/checkbox.test.agree_desc')" checked />

                        <vibe:checkbox.group :label="__('docs/checkbox.test.channels_group_label')" :description="__('docs/checkbox.test.channels_group_desc')">
                            <vibe:checkbox name="notifications[]" value="email" :label="__('docs/checkbox.test.channel_email')" checked />
                            <vibe:checkbox name="notifications[]" value="sms" :label="__('docs/checkbox.test.channel_sms')" />
                            <vibe:checkbox name="notifications[]" value="whatsapp" :label="__('docs/checkbox.test.channel_whatsapp')" checked />
                        </vibe:checkbox.group>

                        <div class="space-y-2">
                            <label class="block text-xs font-semibold text-foreground">{{ __('docs/checkbox.test.addons_heading') }}</label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <vibe:checkbox variant="card" name="addons[]" value="cloud_backup" :label="__('docs/checkbox.test.addon_backup_label')" :description="__('docs/checkbox.test.addon_backup_desc')" checked />
                                <vibe:checkbox variant="card" name="addons[]" value="priority_support" :label="__('docs/checkbox.test.addon_support_label')" :description="__('docs/checkbox.test.addon_support_desc')" />
                            </div>
                        </div>
                    </vibe:card.content>

                    <vibe:card.footer>
                        <vibe:button class="w-full" type="submit" variant="primary">
                            {{ __('docs/checkbox.test.submit_btn') }}
                        </vibe:button>
                    </vibe:card.footer>
                </vibe:card>
            </vibe:form>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 8. API Reference --}}
    <x-docs.ui.section
        id="referensi-props"
        :title="__('docs/checkbox.props.title')"
        :description="__('docs/checkbox.props.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-3">
                <h3 id="api-checkbox-props" class="text-base font-semibold text-foreground">{{ __('docs/checkbox.props.main_title') }}</h3>
                <x-docs.ui.props-table :items="[
                    ['name', 'string | null', 'null', __('docs/checkbox.props.items.name')],
                    ['id', 'string | null', 'auto', __('docs/checkbox.props.items.id')],
                    ['value', 'string', '\'1\'', __('docs/checkbox.props.items.value')],
                    ['label', 'string | null', 'null', __('docs/checkbox.props.items.label')],
                    ['description', 'string | null', 'null', __('docs/checkbox.props.items.description')],
                    ['checked', 'bool', 'false', __('docs/checkbox.props.items.checked')],
                    ['indeterminate', 'bool', 'false', __('docs/checkbox.props.items.indeterminate')],
                    ['size', '\'xs\' | \'sm\' | \'md\' | \'lg\' | \'xl\'', '\'md\'', __('docs/checkbox.props.items.size')],
                    ['variant', '\'primary\' | \'default\' | \'secondary\' | \'success\' | \'warning\' | \'danger\' | \'destructive\' | \'info\' | \'card\'', '\'primary\'', __('docs/checkbox.props.items.variant')],
                    ['color', 'string | null', 'null', __('docs/checkbox.props.items.color')],
                    ['card', 'bool', 'false', __('docs/checkbox.props.items.card')],
                    ['indicator', 'bool', 'true', __('docs/checkbox.props.items.indicator')],
                    ['hideIndicator', 'bool', 'false', __('docs/checkbox.props.items.hideIndicator')],
                    ['info', 'string | null', 'null', __('docs/checkbox.props.items.info')],
                    ['error', 'string | bool | null', 'null', __('docs/checkbox.props.items.error')],
                    ['errorName', 'string | null', 'null', __('docs/checkbox.props.items.errorName')],
                    ['disabled', 'bool', 'false', __('docs/checkbox.props.items.disabled')],
                    ['wrapperClass', 'string | null', 'null', __('docs/checkbox.props.items.wrapperClass')],
                ]" />
            </div>

            <div class="space-y-3">
                <h3 id="api-checkbox-group-props" class="text-base font-semibold text-foreground">{{ __('docs/checkbox.group_props.title') }}</h3>
                <x-docs.ui.props-table :items="[
                    ['label', 'string | null', 'null', __('docs/checkbox.group_props.items.label')],
                    ['description', 'string | null', 'null', __('docs/checkbox.group_props.items.description')],
                    ['orientation', '\'vertical\' | \'horizontal\' | \'grid\'', '\'vertical\'', __('docs/checkbox.group_props.items.orientation')],
                    ['columns', '1 | 2 | 3 | 4', '2', __('docs/checkbox.group_props.items.columns')],
                    ['required', 'bool', 'false', __('docs/checkbox.group_props.items.required')],
                    ['disabled', 'bool', 'false', __('docs/checkbox.group_props.items.disabled')],
                    ['checkAll', 'bool | string', 'false', __('docs/checkbox.group_props.items.checkAll')],
                    ['checkAllLabel', 'string | null', 'null', __('docs/checkbox.group_props.items.checkAllLabel')],
                    ['checkAllDescription', 'string | null', 'null', __('docs/checkbox.group_props.items.checkAllDescription')],
                    ['variant', '\'primary\' | \'secondary\' | \'success\' | \'warning\' | \'danger\' | \'destructive\' | \'info\'', '\'primary\'', __('docs/checkbox.group_props.items.variant')],
                    ['size', '\'xs\' | \'sm\' | \'md\' | \'lg\' | \'xl\'', '\'md\'', __('docs/checkbox.group_props.items.size')],
                    ['error', 'string | bool | null', 'null', __('docs/checkbox.group_props.items.error')],
                    ['errorName', 'string | null', 'null', __('docs/checkbox.group_props.items.errorName')],
                ]" />
            </div>

            <div class="space-y-3">
                <h3 id="api-checkbox-all-props" class="text-base font-semibold text-foreground">{{ __('docs/checkbox.all_props.title') }}</h3>
                <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/checkbox.all_props.desc')) !!}</p>
                <x-docs.ui.props-table :items="[
                    ['label', 'string | null', '\'Select all\'', __('docs/checkbox.all_props.items.label')],
                ]" />
            </div>

            <div class="space-y-3">
                <h3 id="api-checkbox-slots" class="text-base font-semibold text-foreground">{{ __('docs/checkbox.slots.title') }}</h3>
                <x-docs.ui.props-table
                    mode="slots"
                    :items="[
                        ['default', __('docs/checkbox.slots.items.default')],
                    ]"
                />
            </div>
        </div>
    </x-docs.ui.section>

    <x-slot:overlays>
        @include('docs.partials.form-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
