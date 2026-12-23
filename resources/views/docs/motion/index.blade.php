@php
    $entrancePresets = ['fadeIn', 'fadeUp', 'fadeDown', 'slideLeft', 'slideRight', 'zoomIn', 'zoomOut', 'blurIn', 'flipUp', 'popIn'];
    $attentionPresets = ['bounce', 'pulse', 'shake', 'wiggle', 'float'];

    $componentDemoSnippet = <<<'BLADE'
{{-- Enabled by default across Modal, Sheet, Alert, Toast, Dropdown, ContextMenu, Tabs, Accordion, Stepper & Stat --}}
<\vibe:modal id="demo-modal" title="Spring Modal">
    Opens with VibeMotion SPRING.popover physics.
</\vibe:modal>

{{-- Disable motion explicitly on any built-in component --}}
<\vibe:tabs :animation="false">...</\vibe:tabs>
<\vibe:accordion :animation="false">...</\vibe:accordion>
<\vibe:stat label="MRR" value="$12,450" :animation="false" />
BLADE;
@endphp

<x-docs.ui.page
    :title="__('docs/motion.title')"
    :description="__('docs/motion.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/motion.title'), 'url' => route('docs.motion.index')],
    ]"
    currentRoute="docs.motion.index"
>
    <x-docs.ui.hero
        :badge="__('docs/motion.badge')"
        badgeVariant="primary"
        secondaryBadge="motion.js · VibeMotion"
        :group="__('docs/motion.group')"
        :title="__('docs/motion.title')"
        :description="__('docs/motion.description')"
        currentRoute="docs.motion.index"
    >
        <div class="flex flex-wrap items-center gap-2">
            <vibe:button href="#playground" variant="primary">
                {{ __('docs/motion.hero.btn_playground') }}
            </vibe:button>
            <vibe:button href="#presets" variant="secondary">
                {{ __('docs/motion.hero.btn_presets') }}
            </vibe:button>
            <vibe:button href="#advanced-patterns" variant="secondary">
                {{ __('docs/motion.hero.btn_patterns') }}
            </vibe:button>
            <vibe:button href="#built-in-defaults" variant="secondary">
                {{ __('docs/motion.hero.btn_components') }}
            </vibe:button>
            <vibe:button href="#api-reference" variant="secondary">
                {{ __('docs/motion.hero.btn_api') }}
            </vibe:button>
        </div>
    </x-docs.ui.hero>

    <div class="mb-8">
        <x-docs.ui.callout
            variant="info"
            :title="__('docs/motion.callout.title')"
        >
            <p class="text-xs text-muted-foreground leading-relaxed">
                {!! \App\Support\DocsText::inline(__('docs/motion.callout.desc')) !!}
            </p>
        </x-docs.ui.callout>
    </div>

    {{-- 1. Interactive Playground --}}
    @include('docs.motion.partials.playground')

    {{-- 2. Built-in Preset Gallery & Attributes --}}
    <x-docs.ui.section
        id="presets"
        :title="__('docs/motion.presets.title')"
        :description="__('docs/motion.presets.desc')"
        divider
    >
        <vibe:preview :title="__('docs/motion.presets.preview_title')">
            <vibe:preview.code>
<div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5">
    <button type="button" @click="window.VibeMotion?.preset('fadeUp', $el)" class="rounded-xl border border-border bg-card p-3 text-left">
        <span class="block text-sm font-semibold">fadeUp</span>
        <span class="block text-[11px] text-muted-foreground">Click to replay</span>
    </button>
    <button type="button" @click="window.VibeMotion?.preset('zoomIn', $el)" class="rounded-xl border border-border bg-card p-3 text-left">
        <span class="block text-sm font-semibold">zoomIn</span>
        <span class="block text-[11px] text-muted-foreground">Click to replay</span>
    </button>
    <button type="button" @click="window.VibeMotion?.preset('bounce', $el)" class="rounded-xl border border-border bg-card p-3 text-left">
        <span class="block text-sm font-semibold">bounce</span>
        <span class="block text-[11px] text-muted-foreground">Click to replay</span>
    </button>
    <button type="button" @click="window.VibeMotion?.countTo($el.querySelector('span'), 0, '$18,920')" class="rounded-xl border border-border bg-card p-3 text-left">
        <span class="text-xl font-bold tabular-nums">$18,920</span>
    </button>
</div>
            </vibe:preview.code>

            <div
                x-data="{
                    playGallery(name, el) {
                        window.VibeMotion?.preset(name, el);
                    },
                    replayGalleryCount(el) {
                        window.VibeMotion?.countTo(el, 0, '$18,920');
                    },
                    replayGalleryCustom(el) {
                        window.VibeMotion?.play(el, { opacity: [0.2, 1], scale: [0.85, 1.08, 0.96, 1], rotate: [-6, 4, -2, 0] }, { duration: 0.55, ease: 'outExpo' });
                    }
                }"
                class="w-full p-4 sm:p-5 space-y-6"
            >
                <div class="space-y-2.5">
                    <h4 vibe:toc:ignore class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">{{ __('docs/motion.presets.category_entrance') }}</h4>
                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5">
                        @foreach ($entrancePresets as $pName)
                            <button
                                type="button"
                                @click="playGallery(@js($pName), $el)"
                                class="rounded-xl border border-border bg-card hover:border-primary/50 p-3 text-left transition-colors cursor-pointer space-y-1 focus:outline-none focus:ring-2 focus:ring-ring"
                            >
                                <span class="block text-sm font-semibold text-foreground">{{ $pName }}</span>
                                <span class="block text-[11px] text-muted-foreground">{{ __('docs/motion.presets.click_hint') }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-2.5">
                    <h4 vibe:toc:ignore class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">{{ __('docs/motion.presets.category_attention') }}</h4>
                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5">
                        @foreach ($attentionPresets as $pName)
                            <button
                                type="button"
                                @click="playGallery(@js($pName), $el)"
                                class="rounded-xl border border-border bg-card hover:border-primary/50 p-3 text-left transition-colors cursor-pointer space-y-1 focus:outline-none focus:ring-2 focus:ring-ring"
                            >
                                <span class="block text-sm font-semibold text-foreground">{{ $pName }}</span>
                                <span class="block text-[11px] text-muted-foreground">{{ __('docs/motion.presets.click_hint') }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-2.5">
                    <h4 vibe:toc:ignore class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">{{ __('docs/motion.presets.category_utility') }}</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <button
                            type="button"
                            @click="replayGalleryCount($el.querySelector('.gallery-count-val'))"
                            class="rounded-xl border border-border bg-card hover:border-primary/50 p-3.5 text-left transition-colors cursor-pointer flex items-center justify-between"
                        >
                            <div>
                                <span class="block text-xs text-muted-foreground">{{ __('docs/motion.presets.count_label') }}</span>
                                <span class="gallery-count-val text-xl font-bold text-foreground tabular-nums">$18,920</span>
                            </div>
                            <span class="text-xs font-mono text-primary">countTo</span>
                        </button>

                        <button
                            type="button"
                            @click="replayGalleryCustom($el)"
                            class="rounded-xl border border-border bg-card hover:border-primary/50 p-3.5 text-left transition-colors cursor-pointer flex items-center justify-between"
                        >
                            <div>
                                <span class="block text-xs text-muted-foreground">{{ __('docs/motion.presets.custom_label') }}</span>
                                <span class="text-sm font-semibold text-foreground">scale + rotate keyframes</span>
                            </div>
                            <span class="text-xs font-mono text-primary">custom</span>
                        </button>
                    </div>
                </div>
            </div>
        </vibe:preview>

        <div class="space-y-2.5 mt-6">
            <h3 id="attributes" class="text-base font-semibold text-foreground">{{ __('docs/motion.presets.attrs_title') }}</h3>
            <x-docs.ui.props-table :headers="__('docs/motion.presets.attrs_headers')" :items="__('docs/motion.presets.attrs_rows')" />
        </div>
    </x-docs.ui.section>

    {{-- 3. Advanced Choreography --}}
    @include('docs.motion.partials.advanced-patterns')

    {{-- 4. Built-in Component Defaults --}}
    <x-docs.ui.section
        id="built-in-defaults"
        :title="__('docs/motion.components.title')"
        :description="__('docs/motion.components.desc')"
        divider
    >
        <vibe:preview :title="__('docs/motion.components.preview_title')">
            <vibe:preview.code>
<div class="flex flex-wrap items-center gap-2.5">
    <\vibe:button variant="primary" @click="vibeAlert({ type: 'success', title: 'Spring Entrance', message: 'Modal & Alert dialogs animate automatically with VibeMotion.SPRING.popover.' })">
        Spring Alert
    </\vibe:button>
    <\vibe:button variant="secondary" @click="vibeAlert({ type: 'error', title: 'Error Feedback', message: 'Error & confirm alerts add a subtle horizontal shake.' })">
        Error Alert
    </\vibe:button>
    <\vibe:button variant="secondary" @click="vibeToast({ type: 'info', title: 'Stack Spring', message: 'Toasts slide directionally and restore stack transforms cleanly.' })">
        Toast Spring
    </\vibe:button>
    <\vibe:button variant="secondary" @click="$dispatch('open-modal', 'docs-motion-modal-demo')">
        Open Spring Modal
    </\vibe:button>
</div>

<div class="max-w-xs">
    <\vibe:stat label="Active Users" value="4,820" change="+12.4%" trend="up" description="Animated counter by default" />
</div>
            </vibe:preview.code>
            <div x-data="{}" class="w-full p-4 sm:p-5 space-y-5">
                <div class="flex flex-wrap items-center gap-2.5">
                    <vibe:button :x-data="false" variant="primary" @click="vibeAlert({ type: 'success', title: 'Spring Entrance', message: 'Modal & Alert dialogs animate automatically with VibeMotion.SPRING.popover.' })">
                        {{ __('docs/motion.components.btn_alert') }}
                    </vibe:button>
                    <vibe:button :x-data="false" variant="secondary" @click="vibeAlert({ type: 'error', title: 'Error Feedback', message: 'Error & confirm alerts add a subtle horizontal shake.' })">
                        {{ __('docs/motion.components.btn_error_alert') }}
                    </vibe:button>
                    <vibe:button :x-data="false" variant="secondary" @click="vibeToast({ type: 'info', title: 'Stack Spring', message: 'Toasts slide directionally and restore stack transforms cleanly.' })">
                        {{ __('docs/motion.components.btn_toast') }}
                    </vibe:button>
                    <vibe:button :x-data="false" variant="secondary" @click="$dispatch('open-modal', 'docs-motion-modal-demo')">
                        {{ __('docs/motion.components.btn_modal') }}
                    </vibe:button>
                </div>

                <div class="max-w-xs">
                    <vibe:stat
                        :label="__('docs/motion.components.stat_label')"
                        value="4,820"
                        :change="__('docs/motion.components.stat_change')"
                        trend="up"
                        :description="__('docs/motion.components.stat_desc')"
                    />
                </div>
            </div>
        </vibe:preview>

        <vibe:modal id="docs-motion-modal-demo" title="Spring Modal Demo" size="sm">
            <p class="text-sm text-muted-foreground">{!! \App\Support\DocsText::inline('Opened with `SPRING.popover` (`scale: 0.95 → 1`) and exits briskly in `0.14s`.') !!}</p>
            <x-slot:footer>
                <vibe:button variant="primary" @click="$dispatch('close-modal', 'docs-motion-modal-demo')">Done</vibe:button>
            </x-slot:footer>
        </vibe:modal>

        <div class="mt-6">
            <x-docs.ui.props-table :headers="__('docs/motion.components.headers')" :items="__('docs/motion.components.rows')" />
        </div>
    </x-docs.ui.section>

    {{-- 5. API Reference --}}
    @include('docs.motion.partials.api-reference')
</x-docs.ui.page>
