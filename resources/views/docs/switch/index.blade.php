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
        :group="__('docs/switch.group')"
        :title="__('docs/switch.title')"
        :description="__('docs/switch.description')"
    >
        <div class="flex flex-wrap items-center gap-1.5">
            @foreach (['xs', 'sm', 'md (default)', 'lg', 'xl'] as $sz)
                <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">{{ $sz }}</vibe:badge>
            @endforeach
            <span class="text-muted-foreground/40 text-xs">|</span>
            @foreach (['primary', 'secondary', 'success', 'warning', 'danger', 'info'] as $v)
                <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">{{ $v }}</vibe:badge>
            @endforeach
            <span class="text-muted-foreground/40 text-xs">|</span>
            @foreach (['labelPlacement', 'disabled', 'error'] as $extra)
                <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">{{ $extra }}</vibe:badge>
            @endforeach
        </div>
    </x-docs.ui.hero>

            {{-- 1. Basic Usage --}}
            <section id="penggunaan-dasar" class="space-y-4">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/switch.basic_usage.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/switch.basic_usage.desc') !!}
                    </p>
                </div>

                <vibe:preview :title="__('docs/switch.basic_usage.preview_title')">
                    <vibe:preview.code>
                        <vibe:switch name="airplane_mode" label="{{ __('docs/switch.basic_usage.airplane_label') }}" description="{{ __('docs/switch.basic_usage.airplane_desc') }}" checked />
                    </vibe:preview.code>
                    <div class="w-full max-w-md">
                        <vibe:switch name="airplane_mode" :label="__('docs/switch.basic_usage.airplane_label')" :description="__('docs/switch.basic_usage.airplane_desc')" checked />
                    </div>
                </vibe:preview>
            </section>

            {{-- 2. Color Variants --}}
            <section id="varian-warna" class="space-y-4">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/switch.variants.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/switch.variants.desc') !!}
                    </p>
                </div>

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
            </section>

            {{-- 3. Sizes --}}
            <section id="ukuran" class="space-y-4">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/switch.sizes.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/switch.sizes.desc') !!}
                    </p>
                </div>

                <vibe:preview :title="__('docs/switch.sizes.preview_title')">
                    <vibe:preview.code>
                        <vibe:switch size="xs" label="Ekstra Kecil (xs)" checked />
                        <vibe:switch size="sm" label="{{ __('docs/switch.sizes.sm') }}" checked />
                        <vibe:switch size="md" label="{{ __('docs/switch.sizes.md') }}" checked />
                        <vibe:switch size="lg" label="{{ __('docs/switch.sizes.lg') }}" checked />
                        <vibe:switch size="xl" label="Ekstra Besar (xl)" checked />
                    </vibe:preview.code>
                    <div class="flex flex-col gap-3">
                        <vibe:switch size="xs" label="Ekstra Kecil (xs)" checked />
                        <vibe:switch size="sm" :label="__('docs/switch.sizes.sm')" checked />
                        <vibe:switch size="md" :label="__('docs/switch.sizes.md')" checked />
                        <vibe:switch size="lg" :label="__('docs/switch.sizes.lg')" checked />
                        <vibe:switch size="xl" label="Ekstra Besar (xl)" checked />
                    </div>
                </vibe:preview>
            </section>

            {{-- 4. Label Placement (Right, Left & Justify) --}}
            <section id="penempatan-label" class="space-y-4">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/switch.placement.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/switch.placement.desc') !!}
                    </p>
                </div>

                <vibe:preview :title="__('docs/switch.placement.preview_title')">
                    <vibe:preview.code>
                        {{-- 1. Right Placement (Default) --}}
                        <vibe:switch labelPlacement="right" label="{{ __('docs/switch.placement.right_label') }}" checked />

                        {{-- 2. Left Placement --}}
                        <vibe:switch labelPlacement="left" label="{{ __('docs/switch.placement.left_label') }}" checked />

                        {{-- 3. Justify Placement (Settings Row inside Card) --}}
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
            </section>

            {{-- 5. Thumb Icons (Slot) --}}
            <section id="ikon-thumb" class="space-y-4">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/switch.icons.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/switch.icons.desc') !!}
                    </p>
                </div>

                <vibe:preview :title="__('docs/switch.icons.preview_title')">
                    <vibe:preview.code>
                        {{-- Switch dengan Ikon Bulan / Gelap --}}
                        <vibe:switch name="theme_mode" size="lg" label="{{ __('docs/switch.icons.theme_label') }}" description="{{ __('docs/switch.icons.theme_desc') }}" checked>
                            <svg class="text-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>
                            </svg>
                        </vibe:switch>

                        {{-- Switch dengan Ikon Gembok / Keamanan --}}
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
            </section>

            {{-- 6. Component States (Disabled & Error) --}}
            <section id="status-komponen" class="space-y-4">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/switch.states.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/switch.states.desc') !!}
                    </p>
                </div>

                <vibe:preview :title="__('docs/switch.states.preview_title')">
                    <vibe:preview.code>
                        {{-- Disabled (OFF) --}}
                        <vibe:switch disabled label="{{ __('docs/switch.states.disabled_off_label') }}" description="{{ __('docs/switch.states.disabled_off_desc') }}" />

                        {{-- Disabled (ON) --}}
                        <vibe:switch disabled checked label="{{ __('docs/switch.states.disabled_on_label') }}" description="{{ __('docs/switch.states.disabled_on_desc') }}" />

                        {{-- Error State --}}
                        <vibe:switch name="terms_agreement" :error="__('docs/switch.states.error_message')" label="{{ __('docs/switch.states.error_label') }}" description="{{ __('docs/switch.states.error_desc') }}" />
                    </vibe:preview.code>
                    <div class="flex flex-col gap-4 w-full max-w-md">
                        <vibe:switch disabled :label="__('docs/switch.states.disabled_off_label')" :description="__('docs/switch.states.disabled_off_desc')" />
                        <vibe:switch disabled checked :label="__('docs/switch.states.disabled_on_label')" :description="__('docs/switch.states.disabled_on_desc')" />
                        <vibe:switch name="terms_agreement_demo" :error="__('docs/switch.states.error_message')" :label="__('docs/switch.states.error_label')" :description="__('docs/switch.states.error_desc')" />
                    </div>
                </vibe:preview>
            </section>

            {{-- 7. Form Testing ($request->all()) --}}
            <section id="pengujian-form" class="space-y-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <h2 class="text-xl font-bold text-foreground">{{ __('docs/switch.test.title') }}</h2>
                        <vibe:badge variant="primary" size="sm" class="rounded-full">{{ __('docs/switch.test.badge') }}</vibe:badge>
                    </div>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/switch.test.desc') !!}
                    </p>
                </div>

                <vibe:preview :title="__('docs/switch.test.preview_title')">
                    <vibe:preview.code>
                        <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
                            @csrf
                            <vibe:card>
                                <vibe:card.header>
                                    <h3 class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/switch.test.card_title') }}</h3>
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
                    </vibe:preview.code>

                    <vibe:form action="{{ route('docs.form.store') }}" method="POST" class="w-full max-w-lg mx-auto">
                        @csrf
                        <vibe:card>
                            <vibe:card.header>
                                <h3 class="text-sm sm:text-base font-semibold text-foreground">{{ __('docs/switch.test.card_title') }}</h3>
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
            </section>

            {{-- 8. Props Reference --}}
            <section id="referensi-props" class="space-y-6">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-foreground">{{ __('docs/switch.props.title') }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {!! __('docs/switch.props.desc') !!}
                    </p>
                </div>

                <vibe:table>
                    <vibe:table.header>
                        <vibe:table.column class="whitespace-nowrap">{{ __('docs/switch.props.columns.prop') }}</vibe:table.column>
                        <vibe:table.column class="whitespace-nowrap">{{ __('docs/switch.props.columns.type') }}</vibe:table.column>
                        <vibe:table.column class="whitespace-nowrap">{{ __('docs/switch.props.columns.default') }}</vibe:table.column>
                        <vibe:table.column>{{ __('docs/switch.props.columns.desc') }}</vibe:table.column>
                    </vibe:table.header>
                    <vibe:table.rows>
                        @php
                            $switchProps = [['name', 'string', 'null', __('docs/switch.props.items.name')], ['id', 'string', 'auto', __('docs/switch.props.items.id')], ['value', 'string', "'1'", __('docs/switch.props.items.value')], ['label', 'string', 'null', __('docs/switch.props.items.label')], ['description', 'string', 'null', __('docs/switch.props.items.description')], ['checked', 'bool', 'false', __('docs/switch.props.items.checked')], ['size', "'xs'|'sm'|'md'|'lg'|'xl'", "'md'", __('docs/switch.props.items.size')], ['variant', "'primary'|'secondary'|'success'|'warning'|'danger'|'info'", "'primary'", __('docs/switch.props.items.variant')], ['labelPlacement', "'right'|'left'|'justify'", "'right'", __('docs/switch.props.items.labelPlacement')], ['error', 'string|bool', 'null', __('docs/switch.props.items.error')], ['errorName', 'string', 'null', __('docs/switch.props.items.errorName')], ['disabled', 'bool', 'false', __('docs/switch.props.items.disabled')], ['wrapperClass', 'string', 'null', __('docs/switch.props.items.wrapperClass')]];
                        @endphp
                        @foreach ($switchProps as [$prop, $type, $default, $desc])
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">{{ $prop }}</vibe:table.cell>
                                <vibe:table.cell class="font-mono text-muted-foreground whitespace-nowrap">{{ $type }}</vibe:table.cell>
                                <vibe:table.cell class="font-mono text-muted-foreground/70 whitespace-nowrap">{{ $default }}</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{!! $desc !!}</vibe:table.cell>
                            </vibe:table.row>
                        @endforeach
                    </vibe:table.rows>
                </vibe:table>

                {{-- Slots Table --}}
                <div class="space-y-3 pt-4">
                    <div class="space-y-1">
                        <h3 class="text-lg font-bold text-foreground">{{ __('docs/switch.slots.title') }}</h3>
                        <p class="text-sm text-muted-foreground">
                            {!! __('docs/switch.slots.desc') !!}
                        </p>
                    </div>

                    <vibe:table>
                        <vibe:table.header>
                            <vibe:table.column class="whitespace-nowrap">{{ __('docs/switch.slots.columns.slot') }}</vibe:table.column>
                            <vibe:table.column>{{ __('docs/switch.slots.columns.desc') }}</vibe:table.column>
                        </vibe:table.header>
                        <vibe:table.rows>
                            <vibe:table.row>
                                <vibe:table.cell class="font-mono font-bold text-foreground whitespace-nowrap">default ($slot)</vibe:table.cell>
                                <vibe:table.cell class="text-muted-foreground">{!! __('docs/switch.slots.items.default') !!}</vibe:table.cell>
                            </vibe:table.row>
                        </vibe:table.rows>
                    </vibe:table>
                </div>
            </section>

    <x-slot:overlays>
        {{-- Reusable Modal Pengujian $request->all() --}}
        @include('docs.partials.form-test-modal')
    </x-slot:overlays>
</x-docs.ui.page>
