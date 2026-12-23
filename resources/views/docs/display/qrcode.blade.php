@php
    $playgroundDefaults = [
        'text' => 'https://vibeui.teknovate.co.id',
        'qrSize' => 180,
        'qrLevel' => 'M',
    ];
@endphp

<x-docs.ui.page
    :title="__('docs/display_qrcode.title')"
    :description="__('docs/display_qrcode.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/display_qrcode.title'), 'url' => route('docs.display.qrcode')],
    ]"
    currentRoute="docs.display.qrcode"
>
    <x-docs.ui.hero
        :badge="__('docs/display_qrcode.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:display.qrcode"
        :group="__('docs/display_qrcode.group')"
        :title="__('docs/display_qrcode.title')"
        :description="__('docs/display_qrcode.description')"
        currentRoute="docs.display.qrcode"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/display_qrcode.hero_preview.title')">
        <vibe:preview.code>
<\vibe:display.qrcode
    value="https://vibeui.teknovate.co.id"
    :downloadable="true"
    :copyable="true"
    label="{{ __('docs/display_qrcode.hero_preview.label') }}"
/>
        </vibe:preview.code>
        <div class="flex flex-wrap items-center justify-center gap-4">
            <vibe:display.qrcode
                value="https://vibeui.teknovate.co.id"
                :downloadable="true"
                :copyable="true"
                :label="__('docs/display_qrcode.hero_preview.label')"
            />
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/display_qrcode.installation.title')"
        :description="__('docs/display_qrcode.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/display_qrcode.installation.cli_title')"
            code="php artisan vibe:component display"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/display_qrcode.usage.title')"
        :description="__('docs/display_qrcode.usage.desc')"
        divider
    >
        <vibe:highlight
            language="blade"
            :title="__('docs/display_qrcode.usage.blade_title')"
        >
<\vibe:display.qrcode value="https://vibeui.teknovate.co.id" />
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- Example 1: Size & Error Correction --}}
    <x-docs.ui.section
        id="size"
        :title="__('docs/display_qrcode.sizes.title')"
        :description="__('docs/display_qrcode.sizes.desc')"
        divider
    >
        <vibe:preview :title="__('docs/display_qrcode.sizes.preview_title')">
            <vibe:preview.code>
<\vibe:display.qrcode value="https://vibeui.teknovate.co.id" :size="120" level="L" label="{{ __('docs/display_qrcode.sizes.compact_label') }}" />
<\vibe:display.qrcode value="https://vibeui.teknovate.co.id" :size="160" level="M" label="{{ __('docs/display_qrcode.sizes.standard_label') }}" />
<\vibe:display.qrcode value="https://vibeui.teknovate.co.id" :size="200" level="H" label="{{ __('docs/display_qrcode.sizes.high_label') }}" />
            </vibe:preview.code>
            <div class="flex flex-wrap items-end justify-center gap-6">
                <vibe:display.qrcode
                    value="https://vibeui.teknovate.co.id"
                    :size="120"
                    level="L"
                    :label="__('docs/display_qrcode.sizes.compact_label')"
                />
                <vibe:display.qrcode
                    value="https://vibeui.teknovate.co.id"
                    :size="160"
                    level="M"
                    :label="__('docs/display_qrcode.sizes.standard_label')"
                />
                <vibe:display.qrcode
                    value="https://vibeui.teknovate.co.id"
                    :size="200"
                    level="H"
                    :label="__('docs/display_qrcode.sizes.high_label')"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 2: 2FA / TOTP Format --}}
    <x-docs.ui.section
        id="totp"
        :title="__('docs/display_qrcode.totp.title')"
        :description="__('docs/display_qrcode.totp.desc')"
        divider
    >
        <vibe:preview :title="__('docs/display_qrcode.totp.preview_title')">
            <vibe:preview.code>
<\vibe:display.qrcode
    value="otpauth://totp/Vibe%20UI:user@example.com?secret=JBSWY3DPEHPK3PXP&issuer=Vibe%20UI"
    :size="180"
    level="M"
    label="{{ __('docs/display_qrcode.totp.scan_label') }}"
/>
            </vibe:preview.code>
            <div class="flex flex-wrap items-center justify-center gap-4">
                <vibe:display.qrcode
                    value="otpauth://totp/Vibe%20UI:user@example.com?secret=JBSWY3DPEHPK3PXP&issuer=Vibe%20UI"
                    :size="180"
                    level="M"
                    :label="__('docs/display_qrcode.totp.scan_label')"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 3: Download & Copy Actions --}}
    <x-docs.ui.section
        id="actions"
        :title="__('docs/display_qrcode.actions.title')"
        :description="__('docs/display_qrcode.actions.desc')"
        divider
    >
        <vibe:preview :title="__('docs/display_qrcode.actions.preview_title')">
            <vibe:preview.code>
<\vibe:display.qrcode
    value="https://teknovate.co.id"
    :size="180"
    label="{{ __('docs/display_qrcode.actions.label') }}"
    :downloadable="true"
    :copyable="true"
/>
            </vibe:preview.code>
            <div class="flex flex-wrap items-center justify-center gap-4">
                <vibe:display.qrcode
                    value="https://teknovate.co.id"
                    :size="180"
                    :label="__('docs/display_qrcode.actions.label')"
                    :downloadable="true"
                    :copyable="true"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 4: Colors & Quiet Margin --}}
    <x-docs.ui.section
        id="colors"
        :title="__('docs/display_qrcode.colors.title')"
        :description="__('docs/display_qrcode.colors.desc')"
        divider
    >
        <vibe:preview :title="__('docs/display_qrcode.colors.preview_title')">
            <vibe:preview.code>
<\vibe:display.qrcode
    value="https://teknovate.co.id"
    color="#4f46e5"
    background="#eef2ff"
    :size="180"
    :margin="3"
    label="{{ __('docs/display_qrcode.colors.indigo_label') }}"
/>

<\vibe:display.qrcode
    value="https://vibeui.teknovate.co.id"
    color="#0f172a"
    background="#f8fafc"
    :size="180"
    :margin="4"
    label="{{ __('docs/display_qrcode.colors.slate_label') }}"
/>
            </vibe:preview.code>
            <div class="flex flex-wrap items-center justify-center gap-6">
                <vibe:display.qrcode
                    value="https://teknovate.co.id"
                    color="#4f46e5"
                    background="#eef2ff"
                    :size="180"
                    :margin="3"
                    :label="__('docs/display_qrcode.colors.indigo_label')"
                />
                <vibe:display.qrcode
                    value="https://vibeui.teknovate.co.id"
                    color="#0f172a"
                    background="#f8fafc"
                    :size="180"
                    :margin="4"
                    :label="__('docs/display_qrcode.colors.slate_label')"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Example 5: Interactive Playground --}}
    <x-docs.ui.section
        id="interactive-playground"
        :title="__('docs/display_qrcode.playground.title')"
        :description="__('docs/display_qrcode.playground.desc')"
        divider
    >
        <vibe:preview :title="__('docs/display_qrcode.playground.preview_title')">
            <vibe:preview.code>
<div x-data="{ text: 'https://vibeui.teknovate.co.id', qrSize: 180, qrLevel: 'M' }" class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
    <div class="md:col-span-5 flex justify-center">
        <\vibe:display.qrcode
            x-bind:value="text"
            x-bind:size="qrSize"
            x-bind:level="qrLevel"
            :downloadable="true"
            :copyable="true"
            label="Scan QR Code"
        />
    </div>
    <div class="md:col-span-7 space-y-4">
        <\vibe:input x-model="text" label="QR Content" placeholder="https://example.com" />
    </div>
</div>
            </vibe:preview.code>
            <div
                class="w-full max-w-3xl p-5 rounded-xl border border-border bg-card shadow-xs"
                x-data="{{ \Illuminate\Support\Js::from($playgroundDefaults) }}"
            >
                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                    <div class="md:col-span-5 flex flex-col items-center justify-center p-5 rounded-xl bg-muted/40 border border-border/80 min-h-64">
                        <vibe:display.qrcode
                            x-bind:value="text"
                            x-bind:size="qrSize"
                            x-bind:level="qrLevel"
                            :downloadable="true"
                            :copyable="true"
                            :label="__('docs/display_qrcode.playground.scan_label')"
                        />
                    </div>

                    <div class="md:col-span-7 space-y-4">
                        <vibe:input
                            id="qr-playground-text"
                            x-model="text"
                            autocorrect="off"
                            autocapitalize="none"
                            spellcheck="false"
                            :label="__('docs/display_qrcode.playground.input_label')"
                            :placeholder="__('docs/display_qrcode.playground.input_placeholder')"
                        />

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label for="qr-playground-size" class="block text-xs font-semibold text-foreground">
                                    {{ __('docs/display_qrcode.playground.size_label') }}
                                </label>
                                <select
                                    id="qr-playground-size"
                                    x-model.number="qrSize"
                                    class="w-full h-9 px-3 rounded-lg border border-input bg-background text-sm text-foreground focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/30"
                                >
                                    <option :value="140">{{ __('docs/display_qrcode.playground.sizes.140') }}</option>
                                    <option :value="180">{{ __('docs/display_qrcode.playground.sizes.180') }}</option>
                                    <option :value="220">{{ __('docs/display_qrcode.playground.sizes.220') }}</option>
                                </select>
                            </div>

                            <div class="space-y-1.5">
                                <label for="qr-playground-level" class="block text-xs font-semibold text-foreground">
                                    {{ __('docs/display_qrcode.playground.level_label') }}
                                </label>
                                <select
                                    id="qr-playground-level"
                                    x-model="qrLevel"
                                    class="w-full h-9 px-3 rounded-lg border border-input bg-background text-sm text-foreground focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/30"
                                >
                                    <option value="L">{{ __('docs/display_qrcode.playground.levels.L') }}</option>
                                    <option value="M">{{ __('docs/display_qrcode.playground.levels.M') }}</option>
                                    <option value="Q">{{ __('docs/display_qrcode.playground.levels.Q') }}</option>
                                    <option value="H">{{ __('docs/display_qrcode.playground.levels.H') }}</option>
                                </select>
                            </div>
                        </div>

                        <x-docs.ui.callout variant="info" :title="__('docs/display_qrcode.playground.info_title')">
                            {!! \App\Support\DocsText::inline(__('docs/display_qrcode.playground.info_desc')) !!}
                        </x-docs.ui.callout>
                    </div>
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/display_qrcode.api.title')"
        :description="__('docs/display_qrcode.api.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-qrcode" class="text-base font-semibold text-foreground">{{ __('docs/display_qrcode.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/display_qrcode.api.main_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-qrcode-js" class="text-base font-semibold text-foreground">{{ __('docs/display_qrcode.api.helpers_title') }}</h3>
                <x-docs.ui.props-table
                    :items="__('docs/display_qrcode.api.helpers')"
                    :headers="[
                        __('docs/display_qrcode.api.helpers_headers.method'),
                        __('docs/display_qrcode.api.helpers_headers.returns'),
                        __('docs/display_qrcode.api.helpers_headers.description'),
                    ]"
                />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-qrcode-events" class="text-base font-semibold text-foreground">{{ __('docs/display_qrcode.api.events_title') }}</h3>
                <x-docs.ui.props-table mode="events" :items="__('docs/display_qrcode.api.events')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
