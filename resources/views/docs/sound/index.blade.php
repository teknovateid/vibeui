@php
    $configSnippet = <<<'PHP'
// config/vibe.php
'sounds' => [
    'alert' => [
        'success' => env('VIBE_ALERT_SOUND_SUCCESS', 'vibe/sounds/alert-toast-success.mp3'),
        'error' => env('VIBE_ALERT_SOUND_ERROR', 'vibe/sounds/alert-toast-error.mp3'),
        'warning' => env('VIBE_ALERT_SOUND_WARNING', 'vibe/sounds/alert-toast-warning.mp3'),
        'info' => env('VIBE_ALERT_SOUND_INFO', 'vibe/sounds/alert-toast-info.mp3'),
        'confirm' => env('VIBE_ALERT_SOUND_CONFIRM', 'vibe/sounds/alert-confirm.mp3'),
    ],
    'toast' => [
        'success' => env('VIBE_TOAST_SOUND_SUCCESS', 'vibe/sounds/alert-toast-success.mp3'),
        'error' => env('VIBE_TOAST_SOUND_ERROR', 'vibe/sounds/alert-toast-error.mp3'),
        'warning' => env('VIBE_TOAST_SOUND_WARNING', 'vibe/sounds/alert-toast-warning.mp3'),
        'info' => env('VIBE_TOAST_SOUND_INFO', 'vibe/sounds/alert-toast-info.mp3'),
    ],
],
PHP;

    $overrideSnippet = <<<'BLADE'
{{-- 1. Override globally per container (preset or full URL) --}}
<\vibe:alert sound="chime" />
<\vibe:toast sound="https://cdn.example.com/sounds/notify.mp3" />

{{-- 2. Mute container defaults completely --}}
<\vibe:alert :sound="false" />
<\vibe:toast :sound="false" />

{{-- 3. Override per notification or play directly in JS --}}
<\vibe:button variant="secondary" @click="vibeToast({ type: 'success', sound: 'chime', title: 'Saved', message: 'Record updated.' })">
    Play Toast Chime
</\vibe:button>
<\vibe:button variant="secondary" @click="$vibe.playAudio('pop', { channel: 'toast' })">
    Play Pop Direct
</\vibe:button>
BLADE;

    $customPatchSnippet = <<<'JS'
// 1. Register a declarative multi-note patch
window.VibeSound?.register('coin', {
    cutoff: 3600,
    notes: [
        { delay: 0, freq: 987.77, duration: 0.12, gain: 0.8 },
        { delay: 0.08, freq: 1318.51, duration: 0.28, gain: 0.85, harmonic: 2 },
    ],
});

// 2. Or register a raw Web Audio callback
window.VibeSound?.register('soft-ping', (ctx, { destination, volume, scheduleTone }) => {
    scheduleTone(ctx.currentTime + 0.005, 523.25, 783.99, 0.18, volume);
});

// Now use it anywhere:
vibeToast({ type: 'success', sound: 'coin', title: 'Paid', message: 'Payment received.' });
JS;

    $customEditSnippet = <<<'JS'
// resources/js/vibe/sound.js -> SOUND_PRESETS
export const SOUND_PRESETS = {
    // ...built-in presets (chime, pop, beep, success, error, warning, confirm, info)
    checkout: {
        cutoff: 3400,
        notes: [
            { delay: 0, freq: 523.25, duration: 0.16, gain: 0.8, harmonic: 2 },
            { delay: 0.07, freq: 659.25, duration: 0.2, gain: 0.82, harmonic: 2 },
            { delay: 0.14, freq: 1046.5, duration: 0.34, gain: 0.85, harmonic: 2 },
        ],
    },
};
JS;

    $assetDemos = [
        'toastSuccess' => [
            'type' => 'success',
            'sound' => asset('vibe/sounds/alert-toast-success.mp3'),
            'title' => __('docs/sound.assets.btn_default_toast'),
            'message' => '/vibe/sounds/alert-toast-success.mp3',
        ],
        'alertConfirm' => [
            'type' => 'confirm',
            'sound' => asset('vibe/sounds/alert-confirm.mp3'),
            'title' => __('docs/sound.assets.btn_default_confirm'),
            'message' => '/vibe/sounds/alert-confirm.mp3',
        ],
        'customWav' => [
            'type' => 'info',
            'sound' => asset('vibe/sounds/mixkit-software-interface-remove-2576.wav'),
            'title' => __('docs/sound.assets.btn_custom_wav'),
            'message' => '/vibe/sounds/mixkit-software-interface-remove-2576.wav',
        ],
        'muted' => [
            'type' => 'info',
            'sound' => false,
            'title' => __('docs/sound.assets.btn_muted'),
            'message' => 'sound: false',
        ],
    ];

    $synthPresets = [
        ['token' => 'chime', 'type' => 'info', 'label' => __('docs/sound.presets.btn_chime')],
        ['token' => 'pop', 'type' => 'info', 'label' => __('docs/sound.presets.btn_pop')],
        ['token' => 'beep', 'type' => 'info', 'label' => __('docs/sound.presets.btn_beep')],
        ['token' => 'auto', 'type' => 'success', 'label' => __('docs/sound.presets.btn_success')],
        ['token' => 'auto', 'type' => 'info', 'label' => __('docs/sound.presets.btn_info')],
        ['token' => 'auto', 'type' => 'warning', 'label' => __('docs/sound.presets.btn_warning')],
        ['token' => 'auto', 'type' => 'confirm', 'label' => __('docs/sound.presets.btn_confirm')],
        ['token' => 'auto', 'type' => 'error', 'label' => __('docs/sound.presets.btn_error')],
    ];
@endphp

<x-docs.ui.page
    :title="__('docs/sound.title')"
    :description="__('docs/sound.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/sound.title'), 'url' => route('docs.sound.index')],
    ]"
    currentRoute="docs.sound.index"
>
    <x-docs.ui.hero
        :badge="__('docs/sound.badge')"
        badgeVariant="primary"
        secondaryBadge="core.js · vibe/sounds"
        :group="__('docs/sound.group')"
        :title="__('docs/sound.title')"
        :description="__('docs/sound.description')"
        currentRoute="docs.sound.index"
    >
        <div class="flex flex-wrap items-center gap-2">
            <vibe:button href="#presets" variant="primary">
                {{ __('docs/sound.hero.btn_presets') }}
            </vibe:button>
            <vibe:button href="#assets" variant="secondary">
                {{ __('docs/sound.hero.btn_assets') }}
            </vibe:button>
            <vibe:button href="#configuration" variant="secondary">
                {{ __('docs/sound.hero.btn_config') }}
            </vibe:button>
        </div>
    </x-docs.ui.hero>

    {{-- 1. Built-in Web Audio Presets & Synth Studio --}}
    <x-docs.ui.section
        id="presets"
        :title="__('docs/sound.presets.title')"
        :description="__('docs/sound.presets.desc')"
    >
        <x-docs.ui.callout
            variant="info"
            :title="__('docs/sound.presets.callout_title')"
        >
            <p class="text-xs text-muted-foreground leading-relaxed">
                {!! \App\Support\DocsText::inline(__('docs/sound.presets.callout_desc')) !!}
            </p>
        </x-docs.ui.callout>

        <vibe:preview :title="__('docs/sound.presets.preview_title')">
            <vibe:preview.code>
<div x-data="{ channel: 'toast', lastPlayed: 'Idle' }" class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <\vibe:button.group>
            <\vibe:button ::variant="channel === 'toast' ? 'primary' : 'secondary'" @click="channel = 'toast'">Toast</\vibe:button>
            <\vibe:button ::variant="channel === 'alert' ? 'primary' : 'secondary'" @click="channel = 'alert'">Alert</\vibe:button>
        </\vibe:button.group>
        <\vibe:badge variant="secondary" class="rounded-full font-mono text-xs" x-text="lastPlayed" />
    </div>
    <div class="flex flex-wrap gap-2">
        <\vibe:button variant="secondary" @click="$vibe.playAudio('chime', { channel })">chime</\vibe:button>
        <\vibe:button variant="secondary" @click="$vibe.playAudio('pop', { channel })">pop</\vibe:button>
        <\vibe:button variant="secondary" @click="$vibe.playAudio('beep', { channel })">beep</\vibe:button>
        <\vibe:button variant="primary" @click="vibeToast({ type: 'success', sound: 'chime', title: 'Saved', message: 'Played Web Audio chime.' })">Toast + Chime</\vibe:button>
    </div>
</div>
            </vibe:preview.code>
            <div
                x-data="{
                    channel: 'toast',
                    lastPlayed: {{ \Illuminate\Support\Js::from(__('docs/sound.presets.status_idle')) }},
                    presets: {{ \Illuminate\Support\Js::from($synthPresets) }},
                    playPreset(item) {
                        window.VibeCore?.playAudio(item.token, { type: item.type, channel: this.channel });
                        this.lastPlayed = item.label + ' · ' + this.channel;
                    },
                    triggerToastChime() {
                        vibeToast({
                            type: 'success',
                            sound: 'chime',
                            title: 'Chime Toast',
                            message: 'Warm Fmaj9 Web Audio chime played cleanly.',
                        });
                    }
                }"
                class="w-full max-w-2xl p-4 sm:p-5 space-y-4"
            >
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border/60 pb-3">
                    <vibe:button.group>
                        <vibe:button
                            :x-data="false"
                            ::variant="channel === 'toast' ? 'primary' : 'secondary'"
                            @click="channel = 'toast'"
                        >
                            {{ __('docs/sound.presets.channel_toast') }}
                        </vibe:button>
                        <vibe:button
                            :x-data="false"
                            ::variant="channel === 'alert' ? 'primary' : 'secondary'"
                            @click="channel = 'alert'"
                        >
                            {{ __('docs/sound.presets.channel_alert') }}
                        </vibe:button>
                    </vibe:button.group>
                    <vibe:badge variant="secondary" class="rounded-full font-mono text-xs" x-text="lastPlayed" />
                </div>

                <div class="space-y-3">
                    <div class="space-y-1.5">
                        <p class="text-[11px] font-medium uppercase tracking-wider text-muted-foreground">Presets</p>
                        <div class="flex flex-wrap items-center gap-2">
                            <template x-for="item in presets.filter((p) => p.token !== 'auto')" :key="item.label">
                                <vibe:button :x-data="false" variant="secondary" @click="playPreset(item)">
                                    <span x-text="item.label"></span>
                                </vibe:button>
                            </template>
                            <vibe:button :x-data="false" variant="primary" @click="triggerToastChime()">
                                {{ __('docs/sound.presets.btn_toast_chime') }}
                            </vibe:button>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <p class="text-[11px] font-medium uppercase tracking-wider text-muted-foreground">Auto by Type</p>
                        <div class="flex flex-wrap items-center gap-2">
                            <template x-for="item in presets.filter((p) => p.token === 'auto')" :key="item.label">
                                <vibe:button :x-data="false" variant="secondary" @click="playPreset(item)">
                                    <span x-text="item.label"></span>
                                </vibe:button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </vibe:preview>

        <div class="space-y-2.5 mt-6">
            <h3 id="synth-patches" class="text-base font-semibold text-foreground">{!! \App\Support\DocsText::inline(__('docs/sound.presets.table_title')) !!}</h3>
            <x-docs.ui.props-table :headers="__('docs/sound.presets.headers')" :items="__('docs/sound.presets.rows')" />
        </div>
    </x-docs.ui.section>

    {{-- 2. Bundled MP3 / WAV Assets & Preloading --}}
    <x-docs.ui.section
        id="assets"
        :title="__('docs/sound.assets.title')"
        :description="__('docs/sound.assets.desc')"
        divider
    >
        <vibe:preview :title="__('docs/sound.assets.preview_title')">
            <vibe:preview.code>
@verbatim
<\vibe:button variant="primary" @click="vibeToast({ type: 'success', title: 'Default MP3', message: 'Plays alert-toast-success.mp3' })">Toast MP3</\vibe:button>
<\vibe:button variant="secondary" @click="vibeAlert({ type: 'confirm', title: 'Confirm', message: 'Plays alert-confirm.mp3' })">Alert MP3</\vibe:button>
<\vibe:button variant="secondary" @click="vibeToast({ type: 'info', sound: '/vibe/sounds/mixkit-software-interface-remove-2576.wav', title: 'Custom WAV', message: 'Plays custom WAV asset.' })">Custom WAV</\vibe:button>
<\vibe:button variant="secondary" @click="vibeToast({ type: 'info', sound: false, title: 'Muted', message: 'Silent notification.' })">Muted</\vibe:button>
@endverbatim
            </vibe:preview.code>
            <div x-data="{ demos: {{ \Illuminate\Support\Js::from($assetDemos) }} }" class="flex flex-wrap items-center justify-center gap-3">
                <vibe:button :x-data="false" variant="primary" @click="vibeToast(demos.toastSuccess)">
                    {{ __('docs/sound.assets.btn_default_toast') }}
                </vibe:button>
                <vibe:button :x-data="false" variant="secondary" @click="vibeAlert(demos.alertConfirm)">
                    {{ __('docs/sound.assets.btn_default_confirm') }}
                </vibe:button>
                <vibe:button :x-data="false" variant="secondary" @click="vibeToast(demos.customWav)">
                    {{ __('docs/sound.assets.btn_custom_wav') }}
                </vibe:button>
                <vibe:button :x-data="false" variant="secondary" @click="vibeToast(demos.muted)">
                    {{ __('docs/sound.assets.btn_muted') }}
                </vibe:button>
            </div>
        </vibe:preview>

        <div class="space-y-2.5 mt-6">
            <h3 id="bundled-files" class="text-base font-semibold text-foreground">{!! \App\Support\DocsText::inline(__('docs/sound.assets.table_title')) !!}</h3>
            <x-docs.ui.props-table :headers="__('docs/sound.assets.headers')" :items="__('docs/sound.assets.rows')" />
        </div>
    </x-docs.ui.section>

    {{-- 3. Global Configuration & Per-Call Overrides --}}
    <x-docs.ui.section
        id="configuration"
        :title="__('docs/sound.configuration.title')"
        :description="__('docs/sound.configuration.desc')"
        divider
    >
        <div class="space-y-5">
            <div class="space-y-2">
                <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/sound.configuration.config_title') }}</h3>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/sound.configuration.config_caption')) !!}</p>
                <vibe:highlight language="php" title="config/vibe.php" :lineNumbers="true" :code="$configSnippet" />
            </div>

            <div class="space-y-2">
                <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/sound.configuration.override_title') }}</h3>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/sound.configuration.override_caption')) !!}</p>
                <vibe:highlight language="blade" title="Blade & JS Overrides" :lineNumbers="true" :code="$overrideSnippet" />
            </div>
        </div>
    </x-docs.ui.section>

    {{-- 4. Adding Custom Sounds via Code --}}
    <x-docs.ui.section
        id="custom-code"
        :title="__('docs/sound.custom_code.title')"
        :description="__('docs/sound.custom_code.desc')"
        divider
    >
        <div class="space-y-5">
            <div class="space-y-2">
                <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/sound.custom_code.patch_title') }}</h3>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/sound.custom_code.patch_caption')) !!}</p>
                <vibe:highlight language="js" title="VibeSound.register()" :lineNumbers="true" :code="$customPatchSnippet" />
            </div>

            <div class="space-y-2">
                <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/sound.custom_code.edit_title') }}</h3>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/sound.custom_code.edit_caption')) !!}</p>
                <vibe:highlight language="js" title="resources/js/vibe/sound.js" :lineNumbers="true" :code="$customEditSnippet" />
            </div>
        </div>
    </x-docs.ui.section>

    {{-- 5. API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/sound.api.title')"
        :description="__('docs/sound.api.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-js-methods" class="text-base font-semibold text-foreground">{{ __('docs/sound.api.js_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/sound.api.js_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-tokens" class="text-base font-semibold text-foreground">{{ __('docs/sound.api.tokens_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/sound.api.tokens_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-php-config" class="text-base font-semibold text-foreground">{{ __('docs/sound.api.php_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/sound.api.php_props')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
