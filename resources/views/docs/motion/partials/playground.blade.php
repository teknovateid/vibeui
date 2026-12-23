@php
    $playgroundDefaults = [
        'preset' => 'fadeUp',
        'trigger' => 'load',
        'ease' => 'popover',
        'duration' => 0.45,
        'delay' => 0,
        'stagger' => 0.08,
        'repeat' => 'none',
        'staggerMode' => false,
    ];

    $presetOptions = [
        'fadeIn', 'fadeUp', 'fadeDown', 'slideLeft', 'slideRight',
        'zoomIn', 'zoomOut', 'blurIn', 'flipUp', 'popIn',
        'bounce', 'pulse', 'shake', 'wiggle', 'float',
        'count', 'custom',
    ];

    $triggerOptions = ['load', 'scroll', 'hover', 'click'];
    $easeOptions = ['snappy', 'popover', 'bouncy', 'soft', 'sheet', 'outExpo', 'outQuart', 'exit'];
    $repeatOptions = ['none', '1', '2', 'infinite'];

    $presetSelectOptions = array_combine($presetOptions, $presetOptions);
    $triggerSelectOptions = array_combine($triggerOptions, $triggerOptions);
    $easeSelectOptions = array_combine($easeOptions, $easeOptions);
    $repeatSelectOptions = array_combine($repeatOptions, $repeatOptions);
@endphp

<x-docs.ui.section
    id="playground"
    :title="__('docs/motion.playground.title')"
    :description="__('docs/motion.playground.desc')"
>
    <vibe:preview :title="__('docs/motion.playground.preview_title')">
        <vibe:preview.code>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
    <div class="lg:col-span-5 rounded-xl border border-border bg-card p-4 space-y-4">
        <\vibe:select name="motion_preset" label="Preset" :options="['fadeUp' => 'fadeUp', 'zoomIn' => 'zoomIn', 'bounce' => 'bounce']" value="fadeUp" />
        <\vibe:select name="motion_trigger" label="Trigger" :options="['load' => 'load', 'scroll' => 'scroll', 'hover' => 'hover', 'click' => 'click']" value="load" />
        <\vibe:range name="motion_duration" label="Duration" min="0.15" max="1.4" step="0.05" value="0.45" showValue valueSuffix="s" />
        <\vibe:checkbox label="Stagger Group Mode" />
        <div class="flex gap-2">
            <\vibe:button variant="primary" @click="replay()">Replay</\vibe:button>
            <\vibe:button variant="secondary" @click="resetControls()">Reset</\vibe:button>
        </div>
    </div>

    <div class="lg:col-span-7 space-y-4">
        <div vibe:motion="fadeUp" vibe:motion:ease="popover" class="rounded-xl border border-border bg-card p-5 space-y-3">
            <\vibe:badge variant="primary" class="rounded-full text-xs">Motion Stage</\vibe:badge>
            <p class="text-sm text-muted-foreground">Live spring physics playground.</p>
        </div>
        <\vibe:button.group>
            <\vibe:button size="sm" variant="secondary">HTML</\vibe:button>
            <\vibe:button size="sm" variant="secondary">JS</\vibe:button>
        </\vibe:button.group>
    </div>
</div>
        </vibe:preview.code>

@pushOnce('head', 'vibe-motion-playground-script')
<script data-navigate-once="true">
    if (typeof window.vibeMotionPlayground !== 'function') {
        window.vibeMotionPlayground = function (config) {
            return {
                ...config.defaults,
                presets: config.presets,
                triggers: config.triggers,
                eases: config.eases,
                repeats: config.repeats,
                codeTab: 'html',
                copied: false,
                activeControl: null,
                stopScrollObserver: null,
                init() {
                    this.$nextTick(() => this.replay());
                    ['preset', 'trigger', 'ease', 'duration', 'delay', 'stagger', 'repeat', 'staggerMode'].forEach((prop) => {
                        this.$watch(prop, () => this.$nextTick(() => this.setupOrReplay()));
                    });
                },
                stopActive() {
                    try { this.activeControl?.stop?.(); } catch (e) {}
                    this.activeControl = null;
                    try { this.stopScrollObserver?.(); } catch (e) {}
                    this.stopScrollObserver = null;
                },
                setupOrReplay() {
                    this.stopActive();
                    if (this.trigger === 'scroll') {
                        const scrollRoot = this.$refs.scrollBox;
                        if (scrollRoot) scrollRoot.scrollTop = 0;
                        this.$nextTick(() => {
                            const target = this.getTarget();
                            if (!target || !window.VibeMotion) return;
                            this.stopScrollObserver = window.VibeMotion.onReveal(
                                this.$refs.scrollSentinel || target,
                                () => this.playNow(),
                                { once: true, threshold: 0.2 },
                            );
                        });
                        return;
                    }
                    if (this.trigger === 'load') {
                        this.playNow();
                    }
                },
                getTarget() {
                    if (this.staggerMode && this.preset !== 'count') {
                        return this.$refs.staggerStage ? Array.from(this.$refs.staggerStage.querySelectorAll('.vibe-stagger-item')) : [];
                    }
                    return this.preset === 'count' ? this.$refs.counterEl : this.$refs.singleCard;
                },
                playNow() {
                    const vm = window.VibeMotion;
                    if (!vm) return;
                    this.stopActive();
                    const dur = Number(this.duration) || 0.45;
                    const del = Number(this.delay) || 0;
                    const stg = Number(this.stagger) || 0.08;
                    const rep = this.repeat === 'infinite' ? Infinity : (this.repeat === 'none' ? undefined : Number(this.repeat));

                    if (this.preset === 'count') {
                        const el = this.$refs.counterEl;
                        if (el) {
                            this.activeControl = vm.countTo(el, 0, '$24,890', { duration: dur, delay: del });
                        }
                        return;
                    }

                    const opts = { duration: dur, delay: del, ease: this.ease, repeat: rep };
                    const target = this.getTarget();
                    if (!target || (Array.isArray(target) && target.length === 0)) return;

                    if (this.preset === 'custom') {
                        const kfs = { opacity: [0.2, 1, 0.9, 1], scale: [0.85, 1.06, 0.98, 1], rotate: [-4, 2, -1, 0] };
                        this.activeControl = Array.isArray(target)
                            ? vm.stagger(target, (el, i) => vm.play(el, kfs, { ...opts, delay: del + i * stg }))
                            : vm.play(target, kfs, opts);
                        return;
                    }

                    if (Array.isArray(target)) {
                        this.activeControl = vm.stagger(target, this.preset, { ...opts, stagger: stg });
                    } else {
                        this.activeControl = vm.preset(this.preset, target, opts);
                    }
                },
                replay() {
                    if (this.trigger === 'scroll' && this.$refs.scrollBox) {
                        this.$refs.scrollBox.scrollTop = this.$refs.scrollBox.scrollHeight;
                    }
                    this.playNow();
                },
                resetControls() {
                    this.preset = 'fadeUp';
                    this.trigger = 'load';
                    this.ease = 'popover';
                    this.duration = 0.45;
                    this.delay = 0;
                    this.stagger = 0.08;
                    this.repeat = 'none';
                    this.staggerMode = false;
                    this.$nextTick(() => {
                        ['preset', 'trigger', 'ease', 'repeat'].forEach((k) => {
                            const hidden = this.$el.querySelector('input[vibe\\:select\\:input="motion_' + k + '"]');
                            if (hidden) {
                                hidden.value = this[k];
                                hidden.dispatchEvent(new Event('change', { bubbles: true }));
                            }
                        });
                        ['duration', 'delay', 'stagger'].forEach((k) => {
                            const rangeEl = this.$el.querySelector('input[type="range"][name="motion_' + k + '"]');
                            if (rangeEl) {
                                rangeEl.value = this[k];
                                rangeEl.dispatchEvent(new Event('input', { bubbles: true }));
                            }
                        });
                    });
                },
                onSelectControlChange(detail) {
                    if (!detail || !detail.name) return;
                    if (detail.name === 'motion_preset') this.preset = detail.value;
                    else if (detail.name === 'motion_trigger') this.trigger = detail.value;
                    else if (detail.name === 'motion_ease') this.ease = detail.value;
                    else if (detail.name === 'motion_repeat') this.repeat = detail.value;
                },
                onTargetHover() {
                    if (this.trigger === 'hover') this.playNow();
                },
                onTargetClick() {
                    if (this.trigger === 'click') this.playNow();
                },
                get generatedPlainHtml() {
                    if (this.preset === 'count') {
                        const attrs = [
                            'vibe:motion="count"',
                            'vibe:motion:to="$24,890"',
                            'vibe:motion:duration="' + this.duration + '"',
                            Number(this.delay) > 0 ? 'vibe:motion:delay="' + this.delay + '"' : '',
                        ].filter(Boolean).join(' ');
                        return '<' + 'span ' + attrs + '>$24,890<' + '/span>';
                    }
                    const attrs = [
                        'vibe:motion="' + this.preset + '"',
                        this.trigger !== 'load' ? 'vibe:motion:trigger="' + this.trigger + '"' : '',
                        'vibe:motion:ease="' + this.ease + '"',
                        'vibe:motion:duration="' + this.duration + '"',
                        Number(this.delay) > 0 ? 'vibe:motion:delay="' + this.delay + '"' : '',
                        this.repeat !== 'none' ? 'vibe:motion:repeat="' + this.repeat + '"' : '',
                        this.staggerMode ? 'vibe:motion:stagger="' + this.stagger + '"' : '',
                        this.preset === 'custom' ? 'vibe:motion:keyframes=\'{"scale":[0.85,1.06,1],"rotate":[-4,2,0]}\'' : '',
                    ].filter(Boolean).join('\n    ');
                    if (this.staggerMode) {
                        return '<' + 'div\n    ' + attrs + '\n>\n    <' + 'div class="vibe-stagger-item">Card 1<' + '/div>\n    <' + 'div class="vibe-stagger-item">Card 2<' + '/div>\n    <' + 'div class="vibe-stagger-item">Card 3<' + '/div>\n<' + '/div>';
                    }
                    return '<' + 'vibe:card\n    ' + attrs + '\n>\n    Vibe UI Motion Card\n<' + '/vibe:card>';
                },
                get generatedJs() {
                    const opts = [];
                    opts.push('ease: ' + JSON.stringify(this.ease));
                    opts.push('duration: ' + Number(this.duration));
                    if (Number(this.delay) > 0) opts.push('delay: ' + Number(this.delay));
                    if (this.repeat === 'infinite') opts.push('repeat: Infinity');
                    else if (this.repeat !== 'none') opts.push('repeat: ' + Number(this.repeat));

                    if (this.preset === 'count') {
                        return 'VibeMotion.countTo(\'#revenue-stat\', 0, \'$24,890\', {\n    duration: ' + Number(this.duration) + ',\n    delay: ' + Number(this.delay) + ',\n});';
                    }
                    if (this.staggerMode) {
                        opts.push('stagger: ' + Number(this.stagger));
                        return 'VibeMotion.stagger(\'.vibe-stagger-item\', \'' + this.preset + '\', {\n    ' + opts.join(',\n    ') + ',\n});';
                    }
                    if (this.preset === 'custom') {
                        return 'VibeMotion.play(\'#target-card\', {\n    opacity: [0.2, 1, 0.9, 1],\n    scale: [0.85, 1.06, 0.98, 1],\n    rotate: [-4, 2, -1, 0],\n}, {\n    ' + opts.join(',\n    ') + ',\n});';
                    }
                    return 'VibeMotion.preset(\'' + this.preset + '\', \'#target-card\', {\n    ' + opts.join(',\n    ') + ',\n});';
                },
                async copySnippet() {
                    const txt = this.codeTab === 'html' ? this.generatedPlainHtml : this.generatedJs;
                    try {
                        await navigator.clipboard.writeText(txt);
                        this.copied = true;
                        setTimeout(() => { this.copied = false; }, 1600);
                    } catch (e) {}
                }
            };
        };
    }
</script>
@endPushOnce

        <div
            x-data="window.vibeMotionPlayground({{ \Illuminate\Support\Js::from([
                'defaults' => $playgroundDefaults,
                'presets' => $presetOptions,
                'triggers' => $triggerOptions,
                'eases' => $easeOptions,
                'repeats' => $repeatOptions,
            ]) }})"
            class="w-full p-4 sm:p-5 space-y-5"
        >
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                {{-- Left Controls Panel --}}
                <div class="lg:col-span-5 rounded-xl border border-border bg-card p-4 space-y-4 shadow-2xs">
                    <div>
                        <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/motion.playground.controls_title') }}</h3>
                        <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/motion.playground.controls_desc') }}</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" @vibe-select-change="onSelectControlChange($event.detail)">
                        <vibe:select
                            id="motion-pg-preset"
                            name="motion_preset"
                            :label="__('docs/motion.playground.preset_label')"
                            :options="$presetSelectOptions"
                            value="fadeUp"
                        />

                        <vibe:select
                            id="motion-pg-trigger"
                            name="motion_trigger"
                            :label="__('docs/motion.playground.trigger_label')"
                            :options="$triggerSelectOptions"
                            value="load"
                        />

                        <vibe:select
                            id="motion-pg-ease"
                            name="motion_ease"
                            :label="__('docs/motion.playground.ease_label')"
                            :options="$easeSelectOptions"
                            value="popover"
                        />

                        <vibe:select
                            id="motion-pg-repeat"
                            name="motion_repeat"
                            :label="__('docs/motion.playground.repeat_label')"
                            :options="$repeatSelectOptions"
                            value="none"
                        />
                    </div>

                    <div class="space-y-3 pt-1">
                        <vibe:range
                            id="motion-pg-duration"
                            name="motion_duration"
                            :label="__('docs/motion.playground.duration_label')"
                            min="0.15"
                            max="1.4"
                            step="0.05"
                            value="0.45"
                            showValue
                            valueSuffix="s"
                            x-model.number="duration"
                        />

                        <vibe:range
                            id="motion-pg-delay"
                            name="motion_delay"
                            :label="__('docs/motion.playground.delay_label')"
                            min="0"
                            max="0.6"
                            step="0.05"
                            value="0"
                            showValue
                            valueSuffix="s"
                            x-model.number="delay"
                        />

                        <div class="pt-1">
                            <vibe:checkbox
                                id="motion-pg-stagger-mode"
                                :label="__('docs/motion.playground.stagger_mode')"
                                x-model="staggerMode"
                                x-bind:disabled="preset === 'count'"
                            />
                        </div>

                        <div x-show="staggerMode && preset !== 'count'" x-cloak>
                            <vibe:range
                                id="motion-pg-stagger"
                                name="motion_stagger"
                                :label="__('docs/motion.playground.stagger_label')"
                                min="0.03"
                                max="0.25"
                                step="0.01"
                                value="0.08"
                                showValue
                                valueSuffix="s"
                                x-model.number="stagger"
                            />
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-border/60">
                        <vibe:button :x-data="false" variant="primary" @click="replay()">
                            {{ __('docs/motion.playground.replay_btn') }}
                        </vibe:button>
                        <vibe:button :x-data="false" variant="secondary" @click="resetControls()">
                            {{ __('docs/motion.playground.reset_btn') }}
                        </vibe:button>
                    </div>
                </div>

                {{-- Right Preview Stage + Code Snippet --}}
                <div class="lg:col-span-7 space-y-4">
                    <div class="rounded-xl border border-border bg-muted/25 p-5 min-h-60 flex flex-col items-center justify-center relative overflow-hidden">
                        <p x-show="trigger === 'hover'" class="text-xs text-muted-foreground mb-3">{{ __('docs/motion.playground.hover_hint') }}</p>
                        <p x-show="trigger === 'click'" class="text-xs text-muted-foreground mb-3">{{ __('docs/motion.playground.click_hint') }}</p>

                        <div
                            x-ref="scrollBox"
                            :class="trigger === 'scroll' ? 'w-full max-h-52 overflow-y-auto rounded-lg border border-border/70 bg-background/70 p-4 space-y-6' : 'w-full flex items-center justify-center'"
                        >
                            <template x-if="trigger === 'scroll'">
                                <div class="text-center space-y-8 py-4">
                                    <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/motion.playground.scroll_hint')) !!}</p>
                                    <p class="text-xs text-muted-foreground/70">{{ __('docs/motion.playground.scroll_filler') }}</p>
                                    <div x-ref="scrollSentinel" class="h-1"></div>
                                </div>
                            </template>

                            {{-- Single Card / Counter Stage --}}
                            <div
                                x-show="!staggerMode || preset === 'count'"
                                x-ref="singleCard"
                                @mouseenter="onTargetHover()"
                                @click="onTargetClick()"
                                :class="trigger === 'click' || trigger === 'hover' ? 'cursor-pointer' : ''"
                                class="w-full max-w-sm mx-auto rounded-xl border border-border bg-card p-5 shadow-sm space-y-3"
                            >
                                <div class="flex items-center justify-between gap-2">
                                    <vibe:badge variant="primary" class="rounded-full text-xs">
                                        {{ __('docs/motion.playground.stage_badge') }}
                                    </vibe:badge>
                                    <span class="font-mono text-xs text-muted-foreground" x-text="preset + ' · ' + ease"></span>
                                </div>

                                <div x-show="preset !== 'count'" class="space-y-1">
                                    <h4 vibe:toc:ignore class="text-base font-semibold text-foreground">{{ __('docs/motion.playground.stage_title') }}</h4>
                                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/motion.playground.stage_subtitle')) !!}</p>
                                </div>

                                <div x-show="preset === 'count'" class="space-y-1 py-1">
                                    <p class="text-xs text-muted-foreground font-medium">{{ __('docs/motion.presets.count_label') }}</p>
                                    <div x-ref="counterEl" class="text-3xl font-bold tracking-tight text-foreground tabular-nums">$24,890</div>
                                </div>
                            </div>

                            {{-- Stagger Group Stage --}}
                            <div
                                x-show="staggerMode && preset !== 'count'"
                                x-ref="staggerStage"
                                @mouseenter="onTargetHover()"
                                @click="onTargetClick()"
                                class="w-full grid grid-cols-1 sm:grid-cols-3 gap-3"
                            >
                                <div class="vibe-stagger-item rounded-xl border border-border bg-card p-4 shadow-2xs space-y-1">
                                    <span class="text-xs font-mono text-primary">01</span>
                                    <p class="text-sm font-semibold text-foreground">Spring Physics</p>
                                    <p class="text-xs text-muted-foreground">Natural momentum</p>
                                </div>
                                <div class="vibe-stagger-item rounded-xl border border-border bg-card p-4 shadow-2xs space-y-1">
                                    <span class="text-xs font-mono text-primary">02</span>
                                    <p class="text-sm font-semibold text-foreground">Stagger Wave</p>
                                    <p class="text-xs text-muted-foreground" x-text="'+' + stagger + 's offset'"></p>
                                </div>
                                <div class="vibe-stagger-item rounded-xl border border-border bg-card p-4 shadow-2xs space-y-1">
                                    <span class="text-xs font-mono text-primary">03</span>
                                    <p class="text-sm font-semibold text-foreground">Clean Settle</p>
                                    <p class="text-xs text-muted-foreground">Zero inline lock</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Live Code Output --}}
                    <div class="rounded-xl border border-border bg-card overflow-hidden">
                        <div class="flex flex-wrap items-center justify-between gap-2 px-3 py-2 border-b border-border bg-muted/40">
                            <vibe:button.group>
                                <vibe:button :x-data="false" size="sm" variant="secondary" ::class="codeTab === 'html' ? 'bg-primary! text-primary-foreground! shadow-xs hover:bg-primary/90!' : ''" @click="codeTab = 'html'">
                                    {{ __('docs/motion.playground.code_tab_html') }}
                                </vibe:button>
                                <vibe:button :x-data="false" size="sm" variant="secondary" ::class="codeTab === 'js' ? 'bg-primary! text-primary-foreground! shadow-xs hover:bg-primary/90!' : ''" @click="codeTab = 'js'">
                                    {{ __('docs/motion.playground.code_tab_js') }}
                                </vibe:button>
                            </vibe:button.group>
                            <vibe:button :x-data="false" size="sm" variant="secondary" @click="copySnippet()">
                                <span x-text="copied ? {{ \Illuminate\Support\Js::from(__('docs/motion.playground.copied')) }} : {{ \Illuminate\Support\Js::from(__('docs/motion.playground.copy_btn')) }}"></span>
                            </vibe:button>
                        </div>
                        <div x-show="codeTab === 'html'" class="p-4 font-mono text-xs whitespace-pre overflow-x-auto text-foreground leading-relaxed" x-text="generatedPlainHtml"></div>
                        <div x-show="codeTab === 'js'" class="p-4 font-mono text-xs whitespace-pre overflow-x-auto text-foreground leading-relaxed" x-text="generatedJs"></div>
                    </div>
                </div>
            </div>
        </div>
    </vibe:preview>
</x-docs.ui.section>
