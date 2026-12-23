<x-docs.ui.page
    :title="__('docs/stepper.title')"
    :description="__('docs/stepper.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/stepper.title'), 'url' => route('docs.stepper.index')],
    ]"
    currentRoute="docs.stepper.index"
>
    <x-docs.ui.hero
        :badge="__('docs/stepper.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:stepper"
        :group="__('docs/stepper.group')"
        :title="__('docs/stepper.title')"
        :description="__('docs/stepper.description')"
        currentRoute="docs.stepper.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/stepper.hero_preview.title')">
        <vibe:preview.code>
<\vibe:stepper :default="1">
    <\vibe:stepper.header>
        <\vibe:stepper.step step="1" title="Account" description="Basic info" />
        <\vibe:stepper.step step="2" title="Workspace" description="Team preferences" />
        <\vibe:stepper.step step="3" title="Review" description="Confirm setup" />
    </\vibe:stepper.header>

    <\vibe:stepper.panels>
        <\vibe:stepper.panel step="1">
            <\vibe:card variant="container">
                <p class="font-semibold text-sm text-foreground">Account Setup</p>
                <p class="text-xs text-muted-foreground mt-1">Configure your profile details.</p>
            </\vibe:card>
        </\vibe:stepper.panel>
        <\vibe:stepper.panel step="2">
            <\vibe:card variant="container">
                <p class="font-semibold text-sm text-foreground">Workspace</p>
                <p class="text-xs text-muted-foreground mt-1">Choose regional defaults.</p>
            </\vibe:card>
        </\vibe:stepper.panel>
        <\vibe:stepper.panel step="3">
            <\vibe:card variant="container">
                <p class="font-semibold text-sm text-foreground">Review</p>
                <p class="text-xs text-muted-foreground mt-1">Double-check before finishing.</p>
            </\vibe:card>
        </\vibe:stepper.panel>
    </\vibe:stepper.panels>

    <\vibe:stepper.actions class="pt-4">
        <\vibe:stepper.previous />
        <div class="flex items-center gap-2">
            <\vibe:stepper.next :hideOnLast="true" />
            <\vibe:stepper.finish />
        </div>
    </\vibe:stepper.actions>
</\vibe:stepper>
        </vibe:preview.code>

        <div class="w-full max-w-2xl">
            <vibe:stepper :default="1">
                <vibe:stepper.header>
                    <vibe:stepper.step step="1" :title="__('docs/stepper.hero_preview.step1_title')" :description="__('docs/stepper.hero_preview.step1_desc')" />
                    <vibe:stepper.step step="2" :title="__('docs/stepper.hero_preview.step2_title')" :description="__('docs/stepper.hero_preview.step2_desc')" />
                    <vibe:stepper.step step="3" :title="__('docs/stepper.hero_preview.step3_title')" :description="__('docs/stepper.hero_preview.step3_desc')" />
                </vibe:stepper.header>

                <vibe:stepper.panels>
                    <vibe:stepper.panel step="1">
                        <vibe:card variant="container">
                            <p class="font-semibold text-sm text-foreground">{{ __('docs/stepper.hero_preview.panel1_title') }}</p>
                            <p class="text-xs text-muted-foreground mt-1">{{ __('docs/stepper.hero_preview.panel1_desc') }}</p>
                        </vibe:card>
                    </vibe:stepper.panel>
                    <vibe:stepper.panel step="2">
                        <vibe:card variant="container">
                            <p class="font-semibold text-sm text-foreground">{{ __('docs/stepper.hero_preview.panel2_title') }}</p>
                            <p class="text-xs text-muted-foreground mt-1">{{ __('docs/stepper.hero_preview.panel2_desc') }}</p>
                        </vibe:card>
                    </vibe:stepper.panel>
                    <vibe:stepper.panel step="3">
                        <vibe:card variant="container">
                            <p class="font-semibold text-sm text-foreground">{{ __('docs/stepper.hero_preview.panel3_title') }}</p>
                            <p class="text-xs text-muted-foreground mt-1">{{ __('docs/stepper.hero_preview.panel3_desc') }}</p>
                        </vibe:card>
                    </vibe:stepper.panel>
                </vibe:stepper.panels>

                <vibe:stepper.actions class="pt-4">
                    <vibe:stepper.previous />
                    <div class="flex items-center gap-2">
                        <vibe:stepper.next :hideOnLast="true" />
                        <vibe:stepper.finish @click="$vibe.toast.success({{ \Illuminate\Support\Js::from(__('docs/stepper.hero_preview.finish_toast')) }})" />
                    </div>
                </vibe:stepper.actions>
            </vibe:stepper>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/stepper.installation.title')"
        :description="__('docs/stepper.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/stepper.installation.cli_title')"
            code="php artisan vibe:component stepper"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/stepper.usage.title')"
        :description="__('docs/stepper.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/stepper.usage.blade_title')">
<\vibe:stepper :default="1">
    <\vibe:stepper.header>
        <\vibe:stepper.step step="1" title="{{ __('docs/stepper.usage.step1') }}" />
        <\vibe:stepper.step step="2" title="{{ __('docs/stepper.usage.step2') }}" />
    </\vibe:stepper.header>
    <\vibe:stepper.panels>
        <\vibe:stepper.panel step="1">{{ __('docs/stepper.usage.panel1') }}</\vibe:stepper.panel>
        <\vibe:stepper.panel step="2">{{ __('docs/stepper.usage.panel2') }}</\vibe:stepper.panel>
    </\vibe:stepper.panels>
    <\vibe:stepper.actions>
        <\vibe:stepper.previous />
        <\vibe:stepper.next :hideOnLast="true" />
        <\vibe:stepper.finish />
    </\vibe:stepper.actions>
</\vibe:stepper>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Basic Form Wizard --}}
    <x-docs.ui.section
        id="basic-usage"
        :title="__('docs/stepper.basic.title')"
        :description="__('docs/stepper.basic.desc')"
        divider
    >
        <vibe:preview :title="__('docs/stepper.basic.preview_title')">
            <vibe:preview.code>
<\vibe:stepper :default="1">
    <\vibe:stepper.header>
        <\vibe:stepper.step step="1" title="Company" description="Legal identity" />
        <\vibe:stepper.step step="2" title="Contact" description="Primary PIC" />
        <\vibe:stepper.step step="3" title="Confirm" description="Review details" />
    </\vibe:stepper.header>

    <\vibe:stepper.panels>
        <\vibe:stepper.panel step="1">
            <\vibe:card class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <\vibe:input label="Company Name" placeholder="PT Teknovate Digital" />
                <\vibe:input label="Tax / Business ID" placeholder="1234567890" />
            </\vibe:card>
        </\vibe:stepper.panel>
        <\vibe:stepper.panel step="2">
            <\vibe:card class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <\vibe:input label="Contact Name" placeholder="Alya Kusuma" />
                <\vibe:input label="Phone" placeholder="+62 812..." />
            </\vibe:card>
        </\vibe:stepper.panel>
        <\vibe:stepper.panel step="3">
            <\vibe:card.alert variant="info" title="Ready to submit" description="Verify your details before submitting." />
        </\vibe:stepper.panel>
    </\vibe:stepper.panels>

    <\vibe:stepper.actions class="pt-4">
        <\vibe:stepper.previous />
        <div class="flex items-center gap-2">
            <\vibe:stepper.next :hideOnLast="true" />
            <\vibe:stepper.finish />
        </div>
    </\vibe:stepper.actions>
</\vibe:stepper>
            </vibe:preview.code>

            <div class="w-full max-w-2xl">
                <vibe:stepper :default="1">
                    <vibe:stepper.header>
                        <vibe:stepper.step step="1" :title="__('docs/stepper.basic.step1_title')" :description="__('docs/stepper.basic.step1_desc')" />
                        <vibe:stepper.step step="2" :title="__('docs/stepper.basic.step2_title')" :description="__('docs/stepper.basic.step2_desc')" />
                        <vibe:stepper.step step="3" :title="__('docs/stepper.basic.step3_title')" :description="__('docs/stepper.basic.step3_desc')" />
                    </vibe:stepper.header>

                    <vibe:stepper.panels>
                        <vibe:stepper.panel step="1">
                            <vibe:card class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <vibe:input :label="__('docs/stepper.basic.company_name_label')" :placeholder="__('docs/stepper.basic.company_name_placeholder')" />
                                <vibe:input :label="__('docs/stepper.basic.nib_label')" :placeholder="__('docs/stepper.basic.nib_placeholder')" />
                            </vibe:card>
                        </vibe:stepper.panel>
                        <vibe:stepper.panel step="2">
                            <vibe:card class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <vibe:input :label="__('docs/stepper.basic.pic_name_label')" :placeholder="__('docs/stepper.basic.pic_name_placeholder')" />
                                <vibe:input :label="__('docs/stepper.basic.pic_phone_label')" :placeholder="__('docs/stepper.basic.pic_phone_placeholder')" />
                            </vibe:card>
                        </vibe:stepper.panel>
                        <vibe:stepper.panel step="3">
                            <vibe:card.alert variant="info" :title="__('docs/stepper.basic.confirm_title')" :description="__('docs/stepper.basic.confirm_desc')" />
                        </vibe:stepper.panel>
                    </vibe:stepper.panels>

                    <vibe:stepper.actions class="pt-4">
                        <vibe:stepper.previous />
                        <div class="flex items-center gap-2">
                            <vibe:stepper.next :hideOnLast="true" />
                            <vibe:stepper.finish />
                        </div>
                    </vibe:stepper.actions>
                </vibe:stepper>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Linear Mode --}}
    <x-docs.ui.section
        id="linear-mode"
        :title="__('docs/stepper.linear.title')"
        :description="__('docs/stepper.linear.desc')"
        divider
    >
        <vibe:preview :title="__('docs/stepper.linear.preview_title')">
            <vibe:preview.code>
<\vibe:stepper :default="1" :linear="true">
    <\vibe:stepper.header>
        <\vibe:stepper.step step="1" title="Step 1" />
        <\vibe:stepper.step step="2" title="Step 2" />
        <\vibe:stepper.step step="3" title="Step 3" />
        <\vibe:stepper.step step="4" title="Step 4" />
    </\vibe:stepper.header>
    <\vibe:stepper.panels>
        <\vibe:stepper.panel step="1"><\vibe:card variant="container"><p class="text-sm text-muted-foreground">Complete step 1 first.</p></\vibe:card></\vibe:stepper.panel>
        <\vibe:stepper.panel step="2"><\vibe:card variant="container"><p class="text-sm text-muted-foreground">Step 2 unlocked after step 1.</p></\vibe:card></\vibe:stepper.panel>
        <\vibe:stepper.panel step="3"><\vibe:card variant="container"><p class="text-sm text-muted-foreground">Step 3 unlocked after step 2.</p></\vibe:card></\vibe:stepper.panel>
        <\vibe:stepper.panel step="4"><\vibe:card variant="container"><p class="text-sm text-muted-foreground">Final confirmation step.</p></\vibe:card></\vibe:stepper.panel>
    </\vibe:stepper.panels>
    <\vibe:stepper.actions class="pt-4">
        <\vibe:stepper.previous />
        <div class="flex items-center gap-2">
            <\vibe:stepper.next :hideOnLast="true" />
            <\vibe:stepper.finish />
        </div>
    </\vibe:stepper.actions>
</\vibe:stepper>
            </vibe:preview.code>

            <div class="w-full max-w-2xl">
                <vibe:stepper :default="1" :linear="true">
                    <vibe:stepper.header>
                        <vibe:stepper.step step="1" :title="__('docs/stepper.linear.step1_title')" />
                        <vibe:stepper.step step="2" :title="__('docs/stepper.linear.step2_title')" />
                        <vibe:stepper.step step="3" :title="__('docs/stepper.linear.step3_title')" />
                        <vibe:stepper.step step="4" :title="__('docs/stepper.linear.step4_title')" />
                    </vibe:stepper.header>
                    <vibe:stepper.panels>
                        <vibe:stepper.panel step="1"><vibe:card variant="container"><p class="text-sm text-muted-foreground">{{ __('docs/stepper.linear.step1_body') }}</p></vibe:card></vibe:stepper.panel>
                        <vibe:stepper.panel step="2"><vibe:card variant="container"><p class="text-sm text-muted-foreground">{{ __('docs/stepper.linear.step2_body') }}</p></vibe:card></vibe:stepper.panel>
                        <vibe:stepper.panel step="3"><vibe:card variant="container"><p class="text-sm text-muted-foreground">{{ __('docs/stepper.linear.step3_body') }}</p></vibe:card></vibe:stepper.panel>
                        <vibe:stepper.panel step="4"><vibe:card variant="container"><p class="text-sm text-muted-foreground">{{ __('docs/stepper.linear.step4_body') }}</p></vibe:card></vibe:stepper.panel>
                    </vibe:stepper.panels>
                    <vibe:stepper.actions class="pt-4">
                        <vibe:stepper.previous />
                        <div class="flex items-center gap-2">
                            <vibe:stepper.next :hideOnLast="true" />
                            <vibe:stepper.finish />
                        </div>
                    </vibe:stepper.actions>
                </vibe:stepper>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Vertical Orientation --}}
    <x-docs.ui.section
        id="vertical-layout"
        :title="__('docs/stepper.vertical.title')"
        :description="__('docs/stepper.vertical.desc')"
        divider
    >
        <vibe:preview :title="__('docs/stepper.vertical.preview_title')">
            <vibe:preview.code>
<\vibe:stepper orientation="vertical" :default="1">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
        <div class="md:col-span-5">
            <\vibe:stepper.header>
                <\vibe:stepper.step step="1" title="Organization" description="Name and domain" />
                <\vibe:stepper.step step="2" title="Admin" description="Owner account" />
                <\vibe:stepper.step step="3" title="Invite" description="Add teammates" />
                <\vibe:stepper.step step="4" title="Done" description="Ready to launch" />
            </\vibe:stepper.header>
        </div>
        <div class="md:col-span-7 space-y-4">
            <\vibe:stepper.panels class="mt-0">
                <\vibe:stepper.panel step="1">
                    <\vibe:card class="space-y-3">
                        <\vibe:input label="Organization Name" placeholder="Teknovate" />
                        <\vibe:input label="Domain" placeholder="teknovate.id" />
                    </\vibe:card>
                </\vibe:stepper.panel>
                <\vibe:stepper.panel step="2">
                    <\vibe:card class="space-y-3">
                        <\vibe:input label="Admin Name" placeholder="Fahril" />
                        <\vibe:input type="email" label="Email" placeholder="fahril@teknovate.id" />
                    </\vibe:card>
                </\vibe:stepper.panel>
                <\vibe:stepper.panel step="3">
                    <\vibe:card>
                        <\vibe:input type="email" label="Invite Email" placeholder="team@teknovate.id" />
                    </\vibe:card>
                </\vibe:stepper.panel>
                <\vibe:stepper.panel step="4">
                    <\vibe:card.alert variant="success" description="Workspace is ready to launch." />
                </\vibe:stepper.panel>
            </\vibe:stepper.panels>
            <\vibe:stepper.actions class="pt-4 border-t border-border/60">
                <\vibe:stepper.previous />
                <div class="flex items-center gap-2">
                    <\vibe:stepper.next :hideOnLast="true" />
                    <\vibe:stepper.finish variant="primary">Launch</\vibe:stepper.finish>
                </div>
            </\vibe:stepper.actions>
        </div>
    </div>
</\vibe:stepper>
            </vibe:preview.code>

            <div class="w-full max-w-3xl">
                <vibe:stepper orientation="vertical" :default="1">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
                        <div class="md:col-span-5">
                            <vibe:stepper.header>
                                <vibe:stepper.step step="1" :title="__('docs/stepper.vertical.step1_title')" :description="__('docs/stepper.vertical.step1_desc')" />
                                <vibe:stepper.step step="2" :title="__('docs/stepper.vertical.step2_title')" :description="__('docs/stepper.vertical.step2_desc')" />
                                <vibe:stepper.step step="3" :title="__('docs/stepper.vertical.step3_title')" :description="__('docs/stepper.vertical.step3_desc')" />
                                <vibe:stepper.step step="4" :title="__('docs/stepper.vertical.step4_title')" :description="__('docs/stepper.vertical.step4_desc')" />
                            </vibe:stepper.header>
                        </div>
                        <div class="md:col-span-7 space-y-4">
                            <vibe:stepper.panels class="mt-0">
                                <vibe:stepper.panel step="1">
                                    <vibe:card class="space-y-3">
                                        <vibe:input :label="__('docs/stepper.vertical.step1_org_label')" :placeholder="__('docs/stepper.vertical.step1_org_placeholder')" />
                                        <vibe:input :label="__('docs/stepper.vertical.step1_domain_label')" :placeholder="__('docs/stepper.vertical.step1_domain_placeholder')" />
                                    </vibe:card>
                                </vibe:stepper.panel>
                                <vibe:stepper.panel step="2">
                                    <vibe:card class="space-y-3">
                                        <vibe:input :label="__('docs/stepper.vertical.step2_name_label')" :placeholder="__('docs/stepper.vertical.step2_name_placeholder')" />
                                        <vibe:input type="email" :label="__('docs/stepper.vertical.step2_email_label')" :placeholder="__('docs/stepper.vertical.step2_email_placeholder')" />
                                    </vibe:card>
                                </vibe:stepper.panel>
                                <vibe:stepper.panel step="3">
                                    <vibe:card>
                                        <vibe:input type="email" :label="__('docs/stepper.vertical.step3_email_label')" :placeholder="__('docs/stepper.vertical.step3_email_placeholder')" />
                                    </vibe:card>
                                </vibe:stepper.panel>
                                <vibe:stepper.panel step="4">
                                    <vibe:card.alert variant="success" :description="__('docs/stepper.vertical.step4_body')" />
                                </vibe:stepper.panel>
                            </vibe:stepper.panels>
                            <vibe:stepper.actions class="pt-4 border-t border-border/60">
                                <vibe:stepper.previous />
                                <div class="flex items-center gap-2">
                                    <vibe:stepper.next :hideOnLast="true" />
                                    <vibe:stepper.finish variant="primary">{{ __('docs/stepper.vertical.finish_button') }}</vibe:stepper.finish>
                                </div>
                            </vibe:stepper.actions>
                        </div>
                    </div>
                </vibe:stepper>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Variants --}}
    <x-docs.ui.section
        id="variants"
        :title="__('docs/stepper.variants.title')"
        :description="__('docs/stepper.variants.desc')"
        divider
    >
        <div class="space-y-6">
            @foreach ([
                'cards' => __('docs/stepper.variants.cards_preview_title'),
                'dots' => __('docs/stepper.variants.dots_preview_title'),
                'progress' => __('docs/stepper.variants.progress_preview_title'),
                'pill' => __('docs/stepper.variants.pill_preview_title'),
            ] as $var => $title)
                <vibe:preview :title="$title">
                    <vibe:preview.code>
<\vibe:stepper variant="{{ $var }}" :default="2">
    <\vibe:stepper.header>
        <\vibe:stepper.step step="1" title="{{ __('docs/stepper.variants.step_a') }}" description="{{ __('docs/stepper.variants.step_a_desc') }}" />
        <\vibe:stepper.step step="2" title="{{ __('docs/stepper.variants.step_b') }}" description="{{ __('docs/stepper.variants.step_b_desc') }}" />
        <\vibe:stepper.step step="3" title="{{ __('docs/stepper.variants.step_c') }}" description="{{ __('docs/stepper.variants.step_c_desc') }}" />
    </\vibe:stepper.header>
</\vibe:stepper>
                    </vibe:preview.code>

                    <div class="w-full max-w-2xl">
                        <vibe:stepper variant="{{ $var }}" :default="2">
                            <vibe:stepper.header>
                                <vibe:stepper.step step="1" :title="__('docs/stepper.variants.step_a')" :description="__('docs/stepper.variants.step_a_desc')" />
                                <vibe:stepper.step step="2" :title="__('docs/stepper.variants.step_b')" :description="__('docs/stepper.variants.step_b_desc')" />
                                <vibe:stepper.step step="3" :title="__('docs/stepper.variants.step_c')" :description="__('docs/stepper.variants.step_c_desc')" />
                            </vibe:stepper.header>
                        </vibe:stepper>
                    </div>
                </vibe:preview>
            @endforeach
        </div>
    </x-docs.ui.section>

    {{-- 5. Sizes --}}
    <x-docs.ui.section
        id="sizes"
        :title="__('docs/stepper.sizes.title')"
        :description="__('docs/stepper.sizes.desc')"
        divider
    >
        <vibe:preview :title="__('docs/stepper.sizes.preview_title')">
            <vibe:preview.code>
<\vibe:badge variant="outline" class="font-mono">sm</\vibe:badge>
<\vibe:stepper size="sm" :default="2">
    <\vibe:stepper.header>
        <\vibe:stepper.step step="1" title="Account" />
        <\vibe:stepper.step step="2" title="Details" />
        <\vibe:stepper.step step="3" title="Done" />
    </\vibe:stepper.header>
</\vibe:stepper>

<\vibe:badge variant="outline" class="font-mono">md</\vibe:badge>
<\vibe:stepper size="md" :default="2">
    <\vibe:stepper.header>
        <\vibe:stepper.step step="1" title="Account" />
        <\vibe:stepper.step step="2" title="Details" />
        <\vibe:stepper.step step="3" title="Done" />
    </\vibe:stepper.header>
</\vibe:stepper>

<\vibe:badge variant="outline" class="font-mono">lg</\vibe:badge>
<\vibe:stepper size="lg" :default="2">
    <\vibe:stepper.header>
        <\vibe:stepper.step step="1" title="Account" />
        <\vibe:stepper.step step="2" title="Details" />
        <\vibe:stepper.step step="3" title="Done" />
    </\vibe:stepper.header>
</\vibe:stepper>
            </vibe:preview.code>

            <div class="w-full max-w-2xl space-y-8">
                @foreach (['sm', 'md', 'lg'] as $sz)
                    <div class="space-y-2">
                        <vibe:badge variant="outline" class="font-mono">{{ $sz }}</vibe:badge>
                        <vibe:stepper size="{{ $sz }}" :default="2">
                            <vibe:stepper.header>
                                <vibe:stepper.step step="1" :title="__('docs/stepper.variants.step_a')" />
                                <vibe:stepper.step step="2" :title="__('docs/stepper.variants.step_b')" />
                                <vibe:stepper.step step="3" :title="__('docs/stepper.variants.step_c')" />
                            </vibe:stepper.header>
                        </vibe:stepper>
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Error & Disabled --}}
    <x-docs.ui.section
        id="error-disabled"
        :title="__('docs/stepper.status.title')"
        :description="__('docs/stepper.status.desc')"
        divider
    >
        <vibe:preview :title="__('docs/stepper.status.preview_title')">
            <vibe:preview.code>
<\vibe:stepper :default="2">
    <\vibe:stepper.header>
        <\vibe:stepper.step step="1" title="Validated" description="Completed successfully" />
        <\vibe:stepper.step step="2" title="Error" description="Action required" :error="true" />
        <\vibe:stepper.step step="3" title="Pending" description="Waiting for review" />
        <\vibe:stepper.step step="4" title="Locked" description="Disabled step" :disabled="true" />
    </\vibe:stepper.header>
</\vibe:stepper>
<\vibe:card.alert variant="destructive" title="Validation Error" description="Fix the highlighted step before proceeding." />
            </vibe:preview.code>

            <div class="w-full max-w-2xl space-y-4">
                <vibe:stepper :default="2">
                    <vibe:stepper.header>
                        <vibe:stepper.step step="1" :title="__('docs/stepper.status.step_valid')" :description="__('docs/stepper.status.step_valid_desc')" />
                        <vibe:stepper.step step="2" :title="__('docs/stepper.status.step_error')" :description="__('docs/stepper.status.step_error_desc')" :error="true" />
                        <vibe:stepper.step step="3" :title="__('docs/stepper.status.step_pending')" :description="__('docs/stepper.status.step_pending_desc')" />
                        <vibe:stepper.step step="4" :title="__('docs/stepper.status.step_locked')" :description="__('docs/stepper.status.step_locked_desc')" :disabled="true" />
                    </vibe:stepper.header>
                </vibe:stepper>
                <vibe:card.alert variant="destructive" :title="__('docs/stepper.status.alert_title')" :description="__('docs/stepper.status.alert_desc')" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    @include('docs.stepper.partials.api-reference')
</x-docs.ui.page>
