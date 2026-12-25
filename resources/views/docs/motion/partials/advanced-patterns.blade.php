@php
    $seqPresetOptions = [
        'sequence' => 'choreographed',
        'fadeUp' => 'fadeUp',
        'fadeIn' => 'fadeIn',
        'fadeDown' => 'fadeDown',
        'slideLeft' => 'slideLeft',
        'slideRight' => 'slideRight',
        'zoomIn' => 'zoomIn',
        'popIn' => 'popIn',
        'blurIn' => 'blurIn',
        'flipUp' => 'flipUp',
    ];
    $seqOrderOptions = [
        'forward' => 'forward',
        'reverse' => 'reverse',
        'center' => 'center',
    ];
    $seqEaseOptions = array_combine(
        ['popover', 'snappy', 'bouncy', 'soft', 'sheet', 'outExpo', 'outQuart', 'exit'],
        ['popover', 'snappy', 'bouncy', 'soft', 'sheet', 'outExpo', 'outQuart', 'exit'],
    );
    $seqRepeatOptions = array_combine(['none', '1', '2', 'infinite'], ['none', '1', '2', 'infinite']);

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

            @pushOnce('head', 'vibe-motion-sequence-script')
            <script data-navigate-once="true">
                if (typeof window.vibeMotionSequence !== 'function') {
                    window.vibeMotionSequence = function () {
                        return {
                            preset: 'sequence',
                            order: 'forward',
                            ease: 'popover',
                            repeat: 'none',
                            duration: 0.3,
                            offset: -0.08,
                            delay: 0,
                            copied: false,
                            activeSeq: null,
                            init() {
                                ['preset', 'order', 'ease', 'repeat', 'duration', 'offset', 'delay'].forEach((prop) => {
                                    this.$watch(prop, () => this.$nextTick(() => this.playSequence()));
                                });
                            },
                            getOrderedRefs() {
                                const all = [this.$refs.step1, this.$refs.step2, this.$refs.step3, this.$refs.step4];
                                if (this.order === 'reverse') return [all[3], all[2], all[1], all[0]];
                                if (this.order === 'center') return [all[1], all[2], all[0], all[3]];
                                return all;
                            },
                            formatAt(val) {
                                const n = Number(val) || 0;
                                return (n >= 0 ? '+' : '') + Number(n.toFixed(2));
                            },
                            getStepOffsetLabel(index) {
                                const orderIdx = this.order === 'reverse'
                                    ? 3 - index
                                    : (this.order === 'center' ? [2, 0, 1, 3][index] : index);
                                if (orderIdx === 0) return 'at: ' + Number(this.delay || 0) + 's';
                                return 'at: ' + this.formatAt(this.offset) + 's';
                            },
                            stopActive() {
                                try { this.activeSeq?.stop?.(); } catch (e) {}
                                this.activeSeq = null;
                            },
                            playSequence() {
                                const vm = window.VibeMotion;
                                if (!vm) return;
                                this.stopActive();
                                const targets = this.getOrderedRefs().filter(Boolean);
                                if (targets.length === 0) return;

                                const dur = Number(this.duration) || 0.3;
                                const off = Number(this.offset) || 0;
                                const del = Number(this.delay) || 0;
                                const rep = this.repeat === 'infinite' ? Infinity : (this.repeat === 'none' ? undefined : Number(this.repeat));
                                const baseOpts = { duration: dur, ease: this.ease, ...(rep !== undefined ? { repeat: rep } : {}) };
                                const choreo = [
                                    { opacity: [0.001, 1], y: [10, 0] },
                                    { opacity: [0.001, 1], y: [12, 0] },
                                    { opacity: [0.001, 1], scale: [0.95, 1] },
                                    { opacity: [0.001, 1], y: [8, 0] },
                                ];
                                const steps = targets.map((el, i) => {
                                    const stepOpts = i === 0
                                        ? { ...baseOpts, ...(del > 0 ? { delay: del } : {}) }
                                        : { ...baseOpts, at: this.formatAt(off) };
                                    if (this.preset === 'sequence') {
                                        return [el, choreo[i % choreo.length], stepOpts];
                                    }
                                    return [el, this.preset, stepOpts];
                                });
                                this.activeSeq = vm.sequence(steps);
                            },
                            resetControls() {
                                this.preset = 'sequence';
                                this.order = 'forward';
                                this.ease = 'popover';
                                this.repeat = 'none';
                                this.duration = 0.3;
                                this.offset = -0.08;
                                this.delay = 0;
                                this.$nextTick(() => {
                                    ['preset', 'order', 'ease', 'repeat'].forEach((k) => {
                                        const hidden = this.$el.querySelector('input[vibe\\:select\\:input="motion_seq_' + k + '"]');
                                        if (hidden) {
                                            hidden.value = this[k];
                                            hidden.dispatchEvent(new Event('change', { bubbles: true }));
                                        }
                                    });
                                    ['duration', 'offset', 'delay'].forEach((k) => {
                                        const rangeEl = this.$el.querySelector('input[type="range"][name="motion_seq_' + k + '"]');
                                        if (rangeEl) {
                                            rangeEl.value = this[k];
                                            rangeEl.dispatchEvent(new Event('input', { bubbles: true }));
                                        }
                                    });
                                });
                            },
                            onSelectControlChange(detail) {
                                if (!detail || !detail.name) return;
                                if (detail.name === 'motion_seq_preset') this.preset = detail.value;
                                else if (detail.name === 'motion_seq_order') this.order = detail.value;
                                else if (detail.name === 'motion_seq_ease') this.ease = detail.value;
                                else if (detail.name === 'motion_seq_repeat') this.repeat = detail.value;
                            },
                            get generatedJs() {
                                const selectors = this.order === 'reverse'
                                    ? ['#step-4', '#step-3', '#step-2', '#step-1']
                                    : (this.order === 'center' ? ['#step-2', '#step-3', '#step-1', '#step-4'] : ['#step-1', '#step-2', '#step-3', '#step-4']);
                                const choreo = [
                                    '{ opacity: [0.001, 1], y: [10, 0] }',
                                    '{ opacity: [0.001, 1], y: [12, 0] }',
                                    '{ opacity: [0.001, 1], scale: [0.95, 1] }',
                                    '{ opacity: [0.001, 1], y: [8, 0] }',
                                ];
                                const repPart = this.repeat === 'infinite'
                                    ? ', repeat: Infinity'
                                    : (this.repeat !== 'none' ? ', repeat: ' + Number(this.repeat) : '');
                                const lines = selectors.map((sel, i) => {
                                    const target = this.preset === 'sequence' ? choreo[i] : JSON.stringify(this.preset);
                                    const opts = i === 0
                                        ? 'duration: ' + Number(this.duration) + ', ease: ' + JSON.stringify(this.ease) + (Number(this.delay) > 0 ? ', delay: ' + Number(this.delay) : '') + repPart
                                        : 'at: ' + JSON.stringify(this.formatAt(this.offset)) + ', duration: ' + Number(this.duration) + ', ease: ' + JSON.stringify(this.ease) + repPart;
                                    return '    [' + JSON.stringify(sel) + ', ' + target + ', { ' + opts + ' }],';
                                });
                                return 'await VibeMotion.sequence([\n' + lines.join('\n') + '\n]).finished;';
                            },
                            async copySnippet() {
                                try {
                                    await navigator.clipboard.writeText(this.generatedJs);
                                    this.copied = true;
                                    setTimeout(() => { this.copied = false; }, 1600);
                                } catch (e) {}
                            },
                        };
                    };
                }
            </script>
            @endPushOnce

            <div x-data="window.vibeMotionSequence()" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                {{-- Left Motion Controls Panel --}}
                <div class="lg:col-span-5 rounded-xl border border-border bg-card p-4 space-y-4 shadow-2xs">
                    <div>
                        <h4 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/motion.advanced.sequence_controls_title') }}</h4>
                        <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/motion.advanced.sequence_controls_desc') }}</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" @vibe-select-change="onSelectControlChange($event.detail)">
                        <vibe:select
                            id="motion-seq-preset"
                            name="motion_seq_preset"
                            :label="__('docs/motion.advanced.sequence_preset_label')"
                            :options="$seqPresetOptions"
                            value="sequence"
                        />
                        <vibe:select
                            id="motion-seq-order"
                            name="motion_seq_order"
                            :label="__('docs/motion.advanced.sequence_order_label')"
                            :options="$seqOrderOptions"
                            value="forward"
                        />
                        <vibe:select
                            id="motion-seq-ease"
                            name="motion_seq_ease"
                            :label="__('docs/motion.playground.ease_label')"
                            :options="$seqEaseOptions"
                            value="popover"
                        />
                        <vibe:select
                            id="motion-seq-repeat"
                            name="motion_seq_repeat"
                            :label="__('docs/motion.playground.repeat_label')"
                            :options="$seqRepeatOptions"
                            value="none"
                        />
                    </div>

                    <div class="space-y-3 pt-1">
                        <vibe:range
                            id="motion-seq-duration"
                            name="motion_seq_duration"
                            :label="__('docs/motion.playground.duration_label')"
                            min="0.15"
                            max="1.2"
                            step="0.05"
                            value="0.3"
                            showValue
                            valueSuffix="s"
                            x-model.number="duration"
                        />
                        <vibe:range
                            id="motion-seq-offset"
                            name="motion_seq_offset"
                            :label="__('docs/motion.advanced.sequence_offset_label')"
                            min="-0.25"
                            max="0.25"
                            step="0.01"
                            value="-0.08"
                            showValue
                            valueSuffix="s"
                            x-model.number="offset"
                        />
                        <vibe:range
                            id="motion-seq-delay"
                            name="motion_seq_delay"
                            :label="__('docs/motion.advanced.sequence_delay_label')"
                            min="0"
                            max="0.6"
                            step="0.05"
                            value="0"
                            showValue
                            valueSuffix="s"
                            x-model.number="delay"
                        />
                    </div>

                    <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-border/60">
                        <vibe:button :x-data="false" variant="primary" @click="playSequence()">
                            {{ __('docs/motion.advanced.sequence_btn') }}
                        </vibe:button>
                        <vibe:button :x-data="false" variant="secondary" @click="resetControls()">
                            {{ __('docs/motion.advanced.sequence_reset_btn') }}
                        </vibe:button>
                    </div>
                </div>

                {{-- Right Stage & Live Code --}}
                <div class="lg:col-span-7 space-y-4">
                    <div class="rounded-xl border border-border bg-muted/25 p-5 min-h-56 flex items-center">
                        <div class="w-full grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div x-ref="step1" class="rounded-lg border border-border bg-card p-3.5 shadow-2xs space-y-1">
                                <p class="text-xs font-medium text-foreground">{{ __('docs/motion.advanced.sequence_step1') }}</p>
                                <span class="block font-mono text-[11px] text-muted-foreground" x-text="getStepOffsetLabel(0)"></span>
                            </div>
                            <div x-ref="step2" class="rounded-lg border border-border bg-card p-3.5 shadow-2xs space-y-1">
                                <p class="text-xs font-medium text-foreground">{{ __('docs/motion.advanced.sequence_step2') }}</p>
                                <span class="block font-mono text-[11px] text-muted-foreground" x-text="getStepOffsetLabel(1)"></span>
                            </div>
                            <div x-ref="step3" class="rounded-lg border border-border bg-card p-3.5 shadow-2xs space-y-1">
                                <p class="text-xs font-medium text-foreground">{{ __('docs/motion.advanced.sequence_step3') }}</p>
                                <span class="block font-mono text-[11px] text-muted-foreground" x-text="getStepOffsetLabel(2)"></span>
                            </div>
                            <div x-ref="step4" class="rounded-lg border border-border bg-card p-3.5 shadow-2xs space-y-1">
                                <p class="text-xs font-medium text-foreground">{{ __('docs/motion.advanced.sequence_step4') }}</p>
                                <span class="block font-mono text-[11px] text-muted-foreground" x-text="getStepOffsetLabel(3)"></span>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-border bg-card overflow-hidden">
                        <div class="flex items-center justify-between gap-2 px-3 py-2 border-b border-border bg-muted/40">
                            <span class="text-xs font-mono text-muted-foreground">VibeMotion.sequence()</span>
                            <vibe:button :x-data="false" size="sm" variant="secondary" @click="copySnippet()">
                                <span x-text="copied ? {{ \Illuminate\Support\Js::from(__('docs/motion.playground.copied')) }} : {{ \Illuminate\Support\Js::from(__('docs/motion.playground.copy_btn')) }}"></span>
                            </vibe:button>
                        </div>
                        <div class="p-4 font-mono text-xs whitespace-pre overflow-x-auto text-foreground leading-relaxed" x-text="generatedJs"></div>
                    </div>
                </div>
            </div>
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
