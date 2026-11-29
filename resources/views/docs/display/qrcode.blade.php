<x-docs.ui.page
    :title="__('docs/display_qrcode.seo_title')"
    :description="__('docs/display_qrcode.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/display_qrcode.breadcrumb_display'), 'url' => route('docs.display.qrcode')],
        ['name' => __('docs/display_qrcode.breadcrumb'), 'url' => route('docs.display.qrcode')],
    ]"
    currentRoute="docs.display.qrcode"
>
    <x-docs.ui.hero
        :badge="__('docs/display_qrcode.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:display.qrcode"
        :group="__('docs/display_qrcode.sub_badge')"
        :title="__('docs/display_qrcode.title')"
        :description="__('docs/display_qrcode.description')"
    />

    {{-- 1. Interactive QR Playground --}}
    <x-docs.ui.section
        id="interactive-playground"
        :title="__('docs/display_qrcode.sections.playground.title')"
        :description="__('docs/display_qrcode.sections.playground.desc')"
    >
        <div
            class="p-6 rounded-2xl border border-border bg-card shadow-xs space-y-6"
            x-data="{
                text: 'https://vibeui.teknovate.co.id',
                qrSize: 180,
                qrLevel: 'M'
            }"
        >
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                <div class="md:col-span-5 flex flex-col items-center justify-center p-6 rounded-xl bg-muted/40 border border-border/80 min-h-65">
                    <vibe:display.qrcode
                        x-bind:value="text"
                        x-bind:size="qrSize"
                        x-bind:level="qrLevel"
                        :downloadable="true"
                        :copyable="true"
                        :label="__('docs/display_qrcode.sections.playground.scan_label')"
                    />
                </div>

                <div class="md:col-span-7 space-y-4">
                    <vibe:input
                        x-model="text"
                        :label="__('docs/display_qrcode.sections.playground.input_label')"
                        :placeholder="__('docs/display_qrcode.sections.playground.input_placeholder')"
                    />

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-foreground">{{ __('docs/display_qrcode.sections.playground.size_label') }}</label>
                            <select x-model.number="qrSize" class="w-full h-9 px-3 rounded-lg border border-input bg-background text-sm text-foreground focus:outline-none focus:ring-2 focus:ring-primary/20">
                                <option :value="140">140 px (Small)</option>
                                <option :value="180">180 px (Standard)</option>
                                <option :value="220">220 px (Large)</option>
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-foreground">{{ __('docs/display_qrcode.sections.playground.level_label') }}</label>
                            <select x-model="qrLevel" class="w-full h-9 px-3 rounded-lg border border-input bg-background text-sm text-foreground focus:outline-none focus:ring-2 focus:ring-primary/20">
                                <option value="L">L — Low (~7%)</option>
                                <option value="M">M — Medium (~15%)</option>
                                <option value="Q">Q — Quartile (~25%)</option>
                                <option value="H">H — High (~30%)</option>
                            </select>
                        </div>
                    </div>

                    <x-docs.ui.callout variant="info" :title="__('docs/display_qrcode.sections.playground.info_title')">
                        {{ __('docs/display_qrcode.sections.playground.info_desc') }}
                    </x-docs.ui.callout>
                </div>
            </div>
        </div>
    </x-docs.ui.section>

    {{-- 2. Basic Usage --}}
    <x-docs.ui.section
        id="penggunaan-dasar"
        :title="__('docs/display_qrcode.sections.basic.title')"
        :description="__('docs/display_qrcode.sections.basic.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/display_qrcode.sections.basic.preview_title')">
            <vibe:preview.code>
<\vibe:display.qrcode
    value="https://vibeui.teknovate.co.id"
    size="180"
/>
            </vibe:preview.code>
            <div class="p-2">
                <vibe:display.qrcode
                    value="https://vibeui.teknovate.co.id"
                    size="180"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. 2FA / TOTP Format --}}
    <x-docs.ui.section
        id="format-totp-2fa"
        :title="__('docs/display_qrcode.sections.totp.title')"
        :description="__('docs/display_qrcode.sections.totp.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/display_qrcode.sections.totp.preview_title')">
            <vibe:preview.code>
<\vibe:display.qrcode
    value="otpauth://totp/Vibe%20UI:user@example.com?secret=JBSWY3DPEHPK3PXP&issuer=Vibe%20UI"
    size="180"
    level="M"
    label="{{ __('docs/display_qrcode.sections.totp.scan_label') }}"
/>
            </vibe:preview.code>
            <div class="p-2">
                <vibe:display.qrcode
                    value="otpauth://totp/Vibe%20UI:user@example.com?secret=JBSWY3DPEHPK3PXP&issuer=Vibe%20UI"
                    size="180"
                    level="M"
                    :label="__('docs/display_qrcode.sections.totp.scan_label')"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Download & Copy Actions --}}
    <x-docs.ui.section
        id="tombol-aksi"
        :title="__('docs/display_qrcode.sections.actions.title')"
        :description="__('docs/display_qrcode.sections.actions.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/display_qrcode.sections.actions.preview_title')">
            <vibe:preview.code>
<\vibe:display.qrcode
    value="https://teknovate.co.id"
    size="180"
    label="{{ __('docs/display_qrcode.sections.actions.label') }}"
    downloadable
    copyable
/>
            </vibe:preview.code>
            <div class="p-2">
                <vibe:display.qrcode
                    value="https://teknovate.co.id"
                    size="180"
                    :label="__('docs/display_qrcode.sections.actions.label')"
                    downloadable
                    copyable
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Colors & Margin --}}
    <x-docs.ui.section
        id="kustomisasi-warna"
        :title="__('docs/display_qrcode.sections.colors.title')"
        :description="__('docs/display_qrcode.sections.colors.desc')"
        :divider="true"
    >
        <vibe:preview :title="__('docs/display_qrcode.sections.colors.preview_title')">
            <vibe:preview.code>
<\vibe:display.qrcode
    value="https://teknovate.co.id"
    color="#4f46e5"
    background="#eef2ff"
    size="180"
    margin="3"
    label="{{ __('docs/display_qrcode.sections.colors.label') }}"
/>
            </vibe:preview.code>
            <div class="p-2">
                <vibe:display.qrcode
                    value="https://teknovate.co.id"
                    color="#4f46e5"
                    background="#eef2ff"
                    size="180"
                    margin="3"
                    :label="__('docs/display_qrcode.sections.colors.label')"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Props Reference --}}
    <x-docs.ui.section
        id="tabel-props"
        :title="__('docs/display_qrcode.sections.props.title')"
        :description="__('docs/display_qrcode.sections.props.desc')"
        :divider="true"
    >
        <x-docs.ui.props-table :items="__('docs/display_qrcode.props_items')" />
    </x-docs.ui.section>
</x-docs.ui.page>
