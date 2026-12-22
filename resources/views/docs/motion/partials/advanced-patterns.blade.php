@php
    $sequenceSnippet = <<<'JS'
await VibeMotion.sequence([
    ['#hero-badge', { opacity: [0.001, 1], y: [8, 0] }, { duration: 0.28, ease: 'outExpo' }],
    ['#hero-title', { opacity: [0.001, 1], y: [14, 0] }, { at: '-0.12', duration: 0.36, ease: 'outExpo' }],
    ['#hero-cta',   { opacity: [0.001, 1], scale: [0.92, 1] }, { at: '+0.04', ...VibeMotion.SPRING.popover }],
]).finished;
JS;

    $registrySnippet = <<<'JS'
// Register once in resources/js/app.js
window.VibeMotion?.register('hero-drop', {
    opacity: [0.001, 1],
    y: [-22, 0],
    scale: [0.92, 1],
    rotate: [-3, 0],
}, {
    ...window.VibeMotion.SPRING.bouncy,
});

// Invoke via declarative HTML attribute or JS:
// <vibe:card vibe:motion="hero-drop">...</vibe:card>
window.VibeMotion?.preset('hero-drop', '#my-card');
JS;

    $scrollSnippet = <<<'JS'
// 1. Progress bar inside Blade docs scroll container (#docs-main-scroll auto-detected)
VibeMotion.scroll('#reading-progress', { scaleX: [0, 1] });

// 2. Parallax card inside a custom scrollable wrapper
VibeMotion.scroll('#parallax-card', { y: [24, -24] }, {
    container: '#scroll-demo-box',
});
JS;
@endphp

<x-docs.ui.section
    id="advanced-patterns"
    :title="__('docs/motion.advanced.title')"
    :description="__('docs/motion.advanced.desc')"
    divider
>
    <div class="space-y-8">
        {{-- 1. Sequence --}}
        <div class="space-y-3">
            <h3 id="pattern-sequence" class="text-base font-semibold text-foreground">{!! \App\Support\DocsText::inline(__('docs/motion.advanced.sequence_title')) !!}</h3>
            <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/motion.advanced.sequence_desc')) !!}</p>

            <div
                x-data="{
                    playSequence() {
                        const vm = window.VibeMotion;
                        if (!vm) return;
                        const s1 = this.$refs.step1;
                        const s2 = this.$refs.step2;
                        const s3 = this.$refs.step3;
                        const s4 = this.$refs.step4;
                        vm.sequence([
                            [s1, { opacity: [0.001, 1], y: [10, 0] }, { duration: 0.25, ease: 'outExpo' }],
                            [s2, { opacity: [0.001, 1], y: [12, 0] }, { at: '-0.08', duration: 0.3, ease: 'outExpo' }],
                            [s3, { opacity: [0.001, 1], scale: [0.95, 1] }, { at: '-0.1', ...vm.SPRING.popover }],
                            [s4, { opacity: [0.001, 1], y: [8, 0] }, { ...vm.SPRING.bouncy }],
                        ]);
                    }
                }"
                class="rounded-xl border border-border bg-card p-4 sm:p-5 space-y-4"
            >
                <div class="flex items-center justify-between gap-2">
                    <vibe:button :x-data="false" variant="primary" @click="playSequence()">
                        {{ __('docs/motion.advanced.sequence_btn') }}
                    </vibe:button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <div x-ref="step1" class="rounded-lg border border-border bg-muted/40 p-3 text-xs font-medium text-foreground">
                        {{ __('docs/motion.advanced.sequence_step1') }}
                    </div>
                    <div x-ref="step2" class="rounded-lg border border-border bg-muted/40 p-3 text-xs font-medium text-foreground">
                        {{ __('docs/motion.advanced.sequence_step2') }}
                    </div>
                    <div x-ref="step3" class="rounded-lg border border-border bg-muted/40 p-3 text-xs font-medium text-foreground">
                        {{ __('docs/motion.advanced.sequence_step3') }}
                    </div>
                    <div x-ref="step4" class="rounded-lg border border-border bg-muted/40 p-3 text-xs font-medium text-foreground">
                        {{ __('docs/motion.advanced.sequence_step4') }}
                    </div>
                </div>
            </div>

            <vibe:highlight language="js" title="VibeMotion.sequence()" :lineNumbers="true" :code="$sequenceSnippet" />
        </div>

        {{-- 2. Custom Registry --}}
        <div class="space-y-3">
            <h3 id="pattern-registry" class="text-base font-semibold text-foreground">{!! \App\Support\DocsText::inline(__('docs/motion.advanced.registry_title')) !!}</h3>
            <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/motion.advanced.registry_desc')) !!}</p>

            <div
                x-data="{
                    registerAndPlay() {
                        const vm = window.VibeMotion;
                        if (!vm || !this.$refs.registryCard) return;
                        vm.register('hero-drop', {
                            opacity: [0.001, 1],
                            y: [-22, 0],
                            scale: [0.92, 1],
                            rotate: [-3, 0],
                        }, { ...vm.SPRING.bouncy });
                        vm.preset('hero-drop', this.$refs.registryCard);
                    }
                }"
                class="rounded-xl border border-border bg-card p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4"
            >
                <div x-ref="registryCard" class="rounded-lg border border-border bg-muted/35 p-4 space-y-1 flex-1">
                    <h4 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/motion.advanced.registry_card_title') }}</h4>
                    <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/motion.advanced.registry_card_desc')) !!}</p>
                </div>
                <vibe:button :x-data="false" variant="secondary" @click="registerAndPlay()">
                    {!! \App\Support\DocsText::inline(__('docs/motion.advanced.registry_btn')) !!}
                </vibe:button>
            </div>

            <vibe:highlight language="js" title="VibeMotion.register()" :lineNumbers="true" :code="$registrySnippet" />
        </div>

        {{-- 3. Scroll-Linked Parallax & Progress --}}
        <div class="space-y-3">
            <h3 id="pattern-scroll" class="text-base font-semibold text-foreground">{!! \App\Support\DocsText::inline(__('docs/motion.advanced.scroll_title')) !!}</h3>
            <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/motion.advanced.scroll_desc')) !!}</p>

            <div
                x-data="{
                    cleanups: [],
                    init() {
                        this.$nextTick(() => {
                            const vm = window.VibeMotion;
                            const container = this.$refs.scrollDemoBox;
                            if (!vm || !container) return;
                            if (this.$refs.scrollBar) {
                                this.cleanups.push(vm.scroll(this.$refs.scrollBar, { scaleX: [0, 1] }, { container }));
                            }
                            if (this.$refs.parallaxCard) {
                                this.cleanups.push(vm.scroll(this.$refs.parallaxCard, { y: [24, -24] }, { container }));
                            }
                        });
                    },
                    destroy() {
                        this.cleanups.forEach((fn) => fn?.());
                    }
                }"
                class="rounded-xl border border-border bg-card overflow-hidden"
            >
                <div class="px-4 py-2.5 border-b border-border flex items-center justify-between gap-3 bg-muted/40">
                    <span class="text-xs font-semibold text-foreground">{{ __('docs/motion.advanced.scroll_box_title') }}</span>
                    <span class="text-[11px] font-mono text-muted-foreground">{{ __('docs/motion.advanced.scroll_progress_label') }}</span>
                </div>
                <div class="h-1.5 w-full bg-muted overflow-hidden">
                    <div x-ref="scrollBar" class="h-full bg-primary origin-left" style="transform: scaleX(0);"></div>
                </div>
                <div x-ref="scrollDemoBox" class="h-56 overflow-y-auto p-6 space-y-24 bg-muted/15">
                    <p class="text-xs text-muted-foreground text-center">Start of scroll range (0%)</p>
                    <div x-ref="parallaxCard" class="max-w-sm mx-auto rounded-xl border border-border bg-card p-4 shadow-sm space-y-1">
                        <h4 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/motion.advanced.scroll_card_title') }}</h4>
                        <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/motion.advanced.scroll_card_desc')) !!}</p>
                    </div>
                    <p class="text-xs text-muted-foreground text-center pb-4">End of scroll range (100%)</p>
                </div>
            </div>

            <vibe:highlight language="js" title="VibeMotion.scroll()" :lineNumbers="true" :code="$scrollSnippet" />
        </div>
    </div>
</x-docs.ui.section>
