<x-docs.ui.page
    :title="__('docs/switch.title')"
    :description="__('docs/switch.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/switch.title'), 'url' => route('docs.switch.index')],
    ]"
    currentRoute="docs.switch.index"
>
    <x-docs.ui.hero
        :badge="__('docs/switch.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:switch"
        :group="__('docs/switch.group')"
        :title="__('docs/switch.title')"
        :description="__('docs/switch.description')"
        currentRoute="docs.switch.index"
    />

    @php
        $switchHeroCode = <<<'BLADE'
<vibe:switch
    name="deploy_alerts"
    label="Real-time deployment alerts"
    description="Notify the team immediately whenever a production build completes."
    checked
/>
BLADE;

        $switchUsageCode = <<<'BLADE'
<vibe:switch name="notifications" label="Enable notifications" />
BLADE;
    @endphp

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/switch.hero_preview.title')">
        <vibe:preview.code :code="$switchHeroCode" />
        <div class="w-full max-w-md">
            <vibe:switch
                name="hero_deploy_alerts"
                :label="__('docs/switch.hero_preview.label')"
                :description="__('docs/switch.hero_preview.desc')"
                checked
            />
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/switch.installation.title')"
        :description="__('docs/switch.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/switch.installation.cli_title')"
            code="php artisan vibe:component switch"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/switch.usage.title')"
        :description="__('docs/switch.usage.desc')"
        divider
    >
        <vibe:highlight
            language="blade"
            :title="__('docs/switch.usage.blade_title')"
            :code="$switchUsageCode"
        />
    </x-docs.ui.section>

    {{-- 1. Basic Usage --}}
    <x-docs.ui.section
        id="penggunaan-dasar"
        :title="__('docs/switch.basic_usage.title')"
        :description="__('docs/switch.basic_usage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/switch.basic_usage.preview_title')">
            <vibe:preview.code>
                <vibe:switch name="airplane_mode" label="{{ __('docs/switch.basic_usage.airplane_label') }}" description="{{ __('docs/switch.basic_usage.airplane_desc') }}" checked />
            </vibe:preview.code>
            <div class="w-full max-w-md">
                <vibe:switch name="airplane_mode" :label="__('docs/switch.basic_usage.airplane_label')" :description="__('docs/switch.basic_usage.airplane_desc')" checked />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Color Variants --}}
    <x-docs.ui.section
        id="varian-warna"
        :title="__('docs/switch.variants.title')"
        :description="__('docs/switch.variants.desc')"
        divider
    >
        <vibe:preview :title="__('docs/switch.variants.preview_title')">
            <vibe:preview.code>
                <vibe:switch variant="primary" label="{{ __('docs/switch.variants.primary_label') }}" checked />
                <vibe:switch variant="secondary" label="{{ __('docs/switch.variants.secondary_label') }}" checked />
                <vibe:switch variant="success" label="{{ __('docs/switch.variants.success_label') }}" checked />
                <vibe:switch variant="warning" label="{{ __('docs/switch.variants.warning_label') }}" checked />
                <vibe:switch variant="danger" label="{{ __('docs/switch.variants.danger_label') }}" checked />
                <vibe:switch variant="info" label="{{ __('docs/switch.variants.info_label') }}" checked />
            </vibe:preview.code>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full max-w-2xl">
                <vibe:switch variant="primary" :label="__('docs/switch.variants.primary_label')" checked />
                <vibe:switch variant="secondary" :label="__('docs/switch.variants.secondary_label')" checked />
                <vibe:switch variant="success" :label="__('docs/switch.variants.success_label')" checked />
                <vibe:switch variant="warning" :label="__('docs/switch.variants.warning_label')" checked />
                <vibe:switch variant="danger" :label="__('docs/switch.variants.danger_label')" checked />
                <vibe:switch variant="info" :label="__('docs/switch.variants.info_label')" checked />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Sizes --}}
    <x-docs.ui.section
        id="ukuran"
        :title="__('docs/switch.sizes.title')"
        :description="__('docs/switch.sizes.desc')"
        divider
    >
        <vibe:preview :title="__('docs/switch.sizes.preview_title')">
            <vibe:preview.code>
                <vibe:switch size="xs" label="{{ __('docs/switch.sizes.xs') }}" checked />
                <vibe:switch size="sm" label="{{ __('docs/switch.sizes.sm') }}" checked />
                <vibe:switch size="md" label="{{ __('docs/switch.sizes.md') }}" checked />
                <vibe:switch size="lg" label="{{ __('docs/switch.sizes.lg') }}" checked />
                <vibe:switch size="xl" label="{{ __('docs/switch.sizes.xl') }}" checked />
            </vibe:preview.code>
            <div class="flex flex-col gap-3">
                <vibe:switch size="xs" :label="__('docs/switch.sizes.xs')" checked />
                <vibe:switch size="sm" :label="__('docs/switch.sizes.sm')" checked />
                <vibe:switch size="md" :label="__('docs/switch.sizes.md')" checked />
                <vibe:switch size="lg" :label="__('docs/switch.sizes.lg')" checked />
                <vibe:switch size="xl" :label="__('docs/switch.sizes.xl')" checked />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Label Placement (Right, Left & Justify) --}}
    <x-docs.ui.section
        id="penempatan-label"
        :title="__('docs/switch.placement.title')"
        :description="__('docs/switch.placement.desc')"
        divider
    >
        <vibe:preview :title="__('docs/switch.placement.preview_title')">
            <vibe:preview.code>
                <vibe:switch labelPlacement="right" label="{{ __('docs/switch.placement.right_label') }}" checked />

                <vibe:switch labelPlacement="left" label="{{ __('docs/switch.placement.left_label') }}" checked />

                <vibe:card class="w-full max-w-md divide-y divide-border space-y-4">
                    <vibe:switch labelPlacement="justify" name="push_notif" label="{{ __('docs/switch.placement.notif_title') }}" description="{{ __('docs/switch.placement.notif_desc') }}" checked />
                    <div class="pt-4">
                        <vibe:switch labelPlacement="justify" name="auto_dark" variant="success" label="{{ __('docs/switch.placement.dark_title') }}" description="{{ __('docs/switch.placement.dark_desc') }}" />
                    </div>
                </vibe:card>
            </vibe:preview.code>
            <div class="flex flex-col gap-5 w-full max-w-md">
                <vibe:switch labelPlacement="right" :label="__('docs/switch.placement.right_label')" checked />
                <vibe:switch labelPlacement="left" :label="__('docs/switch.placement.left_label')" checked />

                <vibe:card class="w-full divide-y divide-border space-y-4">
                    <vibe:switch labelPlacement="justify" name="push_notif_demo" :label="__('docs/switch.placement.notif_title')" :description="__('docs/switch.placement.notif_desc')" checked />
                    <div class="pt-4">
                        <vibe:switch labelPlacement="justify" name="auto_dark_demo" variant="success" :label="__('docs/switch.placement.dark_title')" :description="__('docs/switch.placement.dark_desc')" />
                    </div>
                </vibe:card>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Thumb Icons (Slot) --}}
    <x-docs.ui.section
        id="ikon-thumb"
        :title="__('docs/switch.icons.title')"
        :description="__('docs/switch.icons.desc')"
        divider
    >
        <vibe:preview :title="__('docs/switch.icons.preview_title')">
            <vibe:preview.code>
                <vibe:switch name="theme_mode" size="lg" label="{{ __('docs/switch.icons.theme_label') }}" description="{{ __('docs/switch.icons.theme_desc') }}" checked>
                    <svg class="text-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>
                    </svg>
                </vibe:switch>

                <vibe:switch name="security_pin" size="md" variant="success" label="{{ __('docs/switch.icons.security_label') }}" description="{{ __('docs/switch.icons.security_desc') }}" checked>
                    <svg class="text-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                </vibe:switch>
            </vibe:preview.code>
            <div class="flex flex-col gap-4 w-full max-w-md">
                <vibe:switch name="theme_mode_demo" size="lg" :label="__('docs/switch.icons.theme_label')" :description="__('docs/switch.icons.theme_desc')" checked>
                    <svg class="text-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>
                    </svg>
                </vibe:switch>

                <vibe:switch name="security_pin_demo" size="md" variant="success" :label="__('docs/switch.icons.security_label')" :description="__('docs/switch.icons.security_desc')" checked>
                    <svg class="text-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                </vibe:switch>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Component States (Disabled & Error) --}}
    <x-docs.ui.section
        id="status-komponen"
        :title="__('docs/switch.states.title')"
        :description="__('docs/switch.states.desc')"
        divider
    >
        <vibe:preview :title="__('docs/switch.states.preview_title')">
            <vibe:preview.code>
                <vibe:switch disabled label="{{ __('docs/switch.states.disabled_off_label') }}" description="{{ __('docs/switch.states.disabled_off_desc') }}" />

                <vibe:switch disabled checked label="{{ __('docs/switch.states.disabled_on_label') }}" description="{{ __('docs/switch.states.disabled_on_desc') }}" />

                <vibe:switch name="terms_agreement" error="{{ __('docs/switch.states.error_message') }}" label="{{ __('docs/switch.states.error_label') }}" description="{{ __('docs/switch.states.error_desc') }}" />
            </vibe:preview.code>
            <div class="flex flex-col gap-4 w-full max-w-md">
                <vibe:switch disabled :label="__('docs/switch.states.disabled_off_label')" :description="__('docs/switch.states.disabled_off_desc')" />
                <vibe:switch disabled checked :label="__('docs/switch.states.disabled_on_label')" :description="__('docs/switch.states.disabled_on_desc')" />
                <vibe:switch name="terms_agreement_demo" :error="__('docs/switch.states.error_message')" :label="__('docs/switch.states.error_label')" :description="__('docs/switch.states.error_desc')" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 7. Switch Group & Toggle All --}}
    <x-docs.ui.section
        id="switch-group"
        :title="__('docs/switch.switch_group.title')"
        :description="__('docs/switch.switch_group.desc')"
        divider
    >
        <vibe:preview :title="__('docs/switch.switch_group.preview_title')">
            <vibe:preview.code>
<\vibe:switch.group
    label="{{ __('docs/switch.switch_group.group_label') }}"
    description="{{ __('docs/switch.switch_group.group_desc') }}"
    check-all
    check-all-label="{{ __('docs/switch.switch_group.all_label') }}"
    orientation="grid"
    :columns="2"
>
    <\vibe:switch name="notify_email" label="{{ __('docs/switch.switch_group.email_label') }}" checked />
    <\vibe:switch name="notify_push" label="{{ __('docs/switch.switch_group.push_label') }}" checked />
    <\vibe:switch name="notify_sms" label="{{ __('docs/switch.switch_group.sms_label') }}" />
    <\vibe:switch name="notify_webhook" label="{{ __('docs/switch.switch_group.webhook_label') }}" />
</\vibe:switch.group>
            </vibe:preview.code>
            <div class="w-full max-w-lg">
                <vibe:switch.group
                    :label="__('docs/switch.switch_group.group_label')"
                    :description="__('docs/switch.switch_group.group_desc')"
                    check-all
                    :check-all-label="__('docs/switch.switch_group.all_label')"
                    orientation="grid"
                    :columns="2"
                >
                    <vibe:switch name="notify_email_group" :label="__('docs/switch.switch_group.email_label')" checked />
                    <vibe:switch name="notify_push_group" :label="__('docs/switch.switch_group.push_label')" checked />
                    <vibe:switch name="notify_sms_group" :label="__('docs/switch.switch_group.sms_label')" />
                    <vibe:switch name="notify_webhook_group" :label="__('docs/switch.switch_group.webhook_label')" />
                </vibe:switch.group>
            </div>
        </vibe:preview>

        <div class="space-y-1 pt-2">
            <h3 class="text-sm font-semibold text-foreground">{{ __('docs/switch.switch_group.custom_title') }}</h3>
            <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/switch.switch_group.custom_desc')) !!}</p>
        </div>

        <vibe:preview :title="__('docs/switch.switch_group.custom_preview_title')">
            <vibe:preview.code>
<\vibe:card class="w-full max-w-lg">
    <\vibe:switch.group>
        <div class="pb-3 border-b border-border">
            <\vibe:switch.all
                variant="success"
                labelPlacement="justify"
                label="{{ __('docs/switch.switch_group.custom_all_label') }}"
                description="{{ __('docs/switch.switch_group.custom_all_desc') }}"
            />
        </div>
        <div class="divide-y divide-border/70 [&>*]:py-3 [&>*:last-child]:pb-0">
            <\vibe:switch name="guard_backup" labelPlacement="justify" label="{{ __('docs/switch.switch_group.backup_label') }}" description="{{ __('docs/switch.switch_group.backup_desc') }}" checked />
            <\vibe:switch name="guard_audit" labelPlacement="justify" label="{{ __('docs/switch.switch_group.audit_label') }}" description="{{ __('docs/switch.switch_group.audit_desc') }}" />
            <\vibe:switch name="guard_lock" labelPlacement="justify" label="{{ __('docs/switch.switch_group.lock_label') }}" description="{{ __('docs/switch.switch_group.lock_desc') }}" checked disabled />
        </div>
    </\vibe:switch.group>
</\vibe:card>
            </vibe:preview.code>
            <vibe:card class="w-full max-w-lg">
                <vibe:switch.group>
                    <div class="pb-3 border-b border-border">
                        <vibe:switch.all
                            variant="success"
                            labelPlacement="justify"
                            :label="__('docs/switch.switch_group.custom_all_label')"
                            :description="__('docs/switch.switch_group.custom_all_desc')"
                        />
                    </div>
                    <div class="divide-y divide-border/70 [&>*]:py-3 [&>*:last-child]:pb-0">
                        <vibe:switch name="guard_backup_demo" labelPlacement="justify" :label="__('docs/switch.switch_group.backup_label')" :description="__('docs/switch.switch_group.backup_desc')" checked />
                        <vibe:switch name="guard_audit_demo" labelPlacement="justify" :label="__('docs/switch.switch_group.audit_label')" :description="__('docs/switch.switch_group.audit_desc')" />
                        <vibe:switch name="guard_lock_demo" labelPlacement="justify" :label="__('docs/switch.switch_group.lock_label')" :description="__('docs/switch.switch_group.lock_desc')" checked disabled />
                    </div>
                </vibe:switch.group>
            </vibe:card>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 8. Form Testing ($request->all()) --}}
    <x-docs.ui.section
        id="pengujian-form"
        :title="__('docs/switch.test.title')"
        :description="__('docs/switch.test.desc')"
        divider
    >
        <vibe:preview :title="__('docs/switch.test.preview_title')">
            <vibe:preview.code>
                <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
                    @@csrf
                    <vibe:card>
                        <vibe:card.header>
                            <p class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/switch.test.card_title') }}</p>
                            <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/switch.test.card_desc') }}</p>
                        </vibe:card.header>

                        <vibe:card.content class="space-y-6">
                            <vibe:switch name="push_notifications" labelPlacement="justify" label="{{ __('docs/switch.test.push_label') }}" description="{{ __('docs/switch.test.push_desc') }}" checked />
                            <vibe:switch name="auto_backup" labelPlacement="justify" label="{{ __('docs/switch.test.backup_label') }}" description="{{ __('docs/switch.test.backup_desc') }}" variant="success" checked />
                            <vibe:switch name="security_alerts" labelPlacement="justify" label="{{ __('docs/switch.test.security_label') }}" description="{{ __('docs/switch.test.security_desc') }}" variant="danger" checked />
                            <vibe:switch name="marketing_emails" labelPlacement="justify" label="{{ __('docs/switch.test.marketing_label') }}" description="{{ __('docs/switch.test.marketing_desc') }}" />
                        </vibe:card.content>

                        <vibe:card.footer>
                            <vibe:button class="w-full" type="submit" variant="primary">
                                {{ __('docs/switch.test.submit_btn') }}
                            </vibe:button>
                        </vibe:card.footer>
                    </vibe:card>
                </vibe:form>
            </vibe:preview.code>

            <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
                @csrf
                <vibe:card>
                    <vibe:card.header>
                        <p class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/switch.test.card_title') }}</p>
                        <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/switch.test.card_desc') }}</p>
                    </vibe:card.header>

                    <vibe:card.content class="space-y-6">
                        <vibe:switch name="push_notifications" labelPlacement="justify" :label="__('docs/switch.test.push_label')" :description="__('docs/switch.test.push_desc')" checked />
                        <vibe:switch name="auto_backup" labelPlacement="justify" :label="__('docs/switch.test.backup_label')" :description="__('docs/switch.test.backup_desc')" variant="success" checked />
                        <vibe:switch name="security_alerts" labelPlacement="justify" :label="__('docs/switch.test.security_label')" :description="__('docs/switch.test.security_desc')" variant="danger" checked />
                        <vibe:switch name="marketing_emails" labelPlacement="justify" :label="__('docs/switch.test.marketing_label')" :description="__('docs/switch.test.marketing_desc')" />
                    </vibe:card.content>

                    <vibe:card.footer>
                        <vibe:button class="w-full" type="submit" variant="primary">
                            {{ __('docs/switch.test.submit_btn') }}
                        </vibe:button>
                    </vibe:card.footer>
                </vibe:card>
            </vibe:form>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 8. API Reference --}}
    <x-docs.ui.section
        id="referensi-props"
        :title="__('docs/switch.props.title')"
        :description="__('docs/switch.props.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-3">
                <h3 id="api-switch-props" class="text-base font-semibold text-foreground">{{ __('docs/switch.props.main_title') }}</h3>
                <x-docs.ui.props-table :items="[
                    ['name', 'string | null', 'null', __('docs/switch.props.items.name')],
                    ['id', 'string | null', 'auto', __('docs/switch.props.items.id')],
                    ['value', 'string | null', 'null', __('docs/switch.props.items.value')],
                    ['label', 'string | null', 'null', __('docs/switch.props.items.label')],
                    ['description', 'string | null', 'null', __('docs/switch.props.items.description')],
                    ['checked', 'bool', 'false', __('docs/switch.props.items.checked')],
                    ['size', '\'xs\' | \'sm\' | \'md\' | \'lg\' | \'xl\'', '\'md\'', __('docs/switch.props.items.size')],
                    ['variant', '\'primary\' | \'secondary\' | \'success\' | \'warning\' | \'danger\' | \'destructive\' | \'info\'', '\'primary\'', __('docs/switch.props.items.variant')],
                    ['labelPlacement', '\'right\' | \'left\' | \'justify\'', '\'right\'', __('docs/switch.props.items.labelPlacement')],
                    ['disabled', 'bool', 'false', __('docs/switch.props.items.disabled')],
                    ['error', 'string | bool | null', 'null', __('docs/switch.props.items.error')],
                    ['errorName', 'string | null', 'null', __('docs/switch.props.items.errorName')],
                    ['wrapperClass', 'string | null', 'null', __('docs/switch.props.items.wrapperClass')],
                ]" />
            </div>

            <div class="space-y-3">
                <h3 id="api-switch-group-props" class="text-base font-semibold text-foreground">{{ __('docs/switch.group_props.title') }}</h3>
                <x-docs.ui.props-table :items="[
                    ['label', 'string | null', 'null', __('docs/switch.group_props.items.label')],
                    ['description', 'string | null', 'null', __('docs/switch.group_props.items.description')],
                    ['orientation', '\'vertical\' | \'horizontal\' | \'grid\'', '\'vertical\'', __('docs/switch.group_props.items.orientation')],
                    ['columns', '1 | 2 | 3 | 4', '2', __('docs/switch.group_props.items.columns')],
                    ['required', 'bool', 'false', __('docs/switch.group_props.items.required')],
                    ['disabled', 'bool', 'false', __('docs/switch.group_props.items.disabled')],
                    ['checkAll', 'bool | string', 'false', __('docs/switch.group_props.items.checkAll')],
                    ['checkAllLabel', 'string | null', 'null', __('docs/switch.group_props.items.checkAllLabel')],
                    ['checkAllDescription', 'string | null', 'null', __('docs/switch.group_props.items.checkAllDescription')],
                    ['variant', '\'primary\' | \'secondary\' | \'success\' | \'warning\' | \'danger\' | \'destructive\' | \'info\'', '\'primary\'', __('docs/switch.group_props.items.variant')],
                    ['size', '\'xs\' | \'sm\' | \'md\' | \'lg\' | \'xl\'', '\'md\'', __('docs/switch.group_props.items.size')],
                    ['labelPlacement', '\'right\' | \'left\' | \'justify\'', '\'right\'', __('docs/switch.group_props.items.labelPlacement')],
                    ['error', 'string | bool | null', 'null', __('docs/switch.group_props.items.error')],
                    ['errorName', 'string | null', 'null', __('docs/switch.group_props.items.errorName')],
                ]" />
            </div>

            <div class="space-y-3">
                <h3 id="api-switch-all-props" class="text-base font-semibold text-foreground">{{ __('docs/switch.all_props.title') }}</h3>
                <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/switch.all_props.desc')) !!}</p>
                <x-docs.ui.props-table :items="[
                    ['label', 'string | null', '\'Select all\'', __('docs/switch.all_props.items.label')],
                ]" />
            </div>

            <div class="space-y-3">
                <h3 id="api-switch-slots" class="text-base font-semibold text-foreground">{{ __('docs/switch.slots.title') }}</h3>
                <x-docs.ui.props-table
                    mode="slots"
                    :items="[
                        ['default', __('docs/switch.slots.items.default')],
                    ]"
                />
            </div>
        </div>
    </x-docs.ui.section>

    <x-slot:overlays>
        @include('docs.partials.form-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
