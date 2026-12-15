<x-docs.ui.page
    :title="__('docs/toast.title')"
    :description="__('docs/toast.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/toast.title'), 'url' => route('docs.toast.index')],
    ]"
    currentRoute="docs.toast.index"
>
    <x-docs.ui.hero
        :badge="__('docs/toast.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:toast"
        :group="__('docs/toast.group')"
        :title="__('docs/toast.title')"
        :description="__('docs/toast.description')"
        currentRoute="docs.toast.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/toast.hero_preview.title')">
        <vibe:preview.code>
<\vibe:button variant="primary" @click="$vibe.toast.success('{{ __('docs/toast.hero_preview.success_msg') }}', '{{ __('docs/toast.hero_preview.success_title') }}')">
    {{ __('docs/toast.hero_preview.success_btn') }}
</\vibe:button>

<\vibe:button variant="secondary" @click="const job = $vibe.toast.loading('{{ __('docs/toast.hero_preview.loading_msg') }}', '{{ __('docs/toast.hero_preview.loading_title') }}', { progress: 15 }); setTimeout(() => job.success('{{ __('docs/toast.hero_preview.done_msg') }}', '{{ __('docs/toast.hero_preview.done_title') }}'), 1200)">
    {{ __('docs/toast.hero_preview.loading_btn') }}
</\vibe:button>

<\vibe:button variant="secondary" @click="$vibe.toast.warning('{{ __('docs/toast.hero_preview.warning_msg') }}', '{{ __('docs/toast.hero_preview.warning_title') }}')">
    {{ __('docs/toast.hero_preview.warning_btn') }}
</\vibe:button>
        </vibe:preview.code>
        @php
            $heroToastConfig = [
                'successTitle' => __('docs/toast.hero_preview.success_title'),
                'successMsg' => __('docs/toast.hero_preview.success_msg'),
                'loadingTitle' => __('docs/toast.hero_preview.loading_title'),
                'loadingMsg' => __('docs/toast.hero_preview.loading_msg'),
                'loadingMidMsg' => __('docs/toast.hero_preview.loading_mid_msg'),
                'doneTitle' => __('docs/toast.hero_preview.done_title'),
                'doneMsg' => __('docs/toast.hero_preview.done_msg'),
                'warningTitle' => __('docs/toast.hero_preview.warning_title'),
                'warningMsg' => __('docs/toast.hero_preview.warning_msg'),
            ];
        @endphp
        <div
            x-data="{
                hero: {{ \Illuminate\Support\Js::from($heroToastConfig) }},
                runLoadingDemo() {
                    const handle = $vibe.toast.loading(this.hero.loadingMsg, this.hero.loadingTitle, { progress: 15 });
                    setTimeout(() => handle.progress(65, this.hero.loadingMidMsg), 500);
                    setTimeout(() => handle.success(this.hero.doneMsg, this.hero.doneTitle), 1200);
                },
            }"
            class="flex flex-wrap items-center justify-center gap-3"
        >
            <vibe:button :x-data="false" variant="primary" @click="$vibe.toast.success(hero.successMsg, hero.successTitle)">
                {{ __('docs/toast.hero_preview.success_btn') }}
            </vibe:button>

            <vibe:button :x-data="false" variant="secondary" @click="runLoadingDemo()">
                {{ __('docs/toast.hero_preview.loading_btn') }}
            </vibe:button>

            <vibe:button :x-data="false" variant="secondary" @click="$vibe.toast.warning(hero.warningMsg, hero.warningTitle)">
                {{ __('docs/toast.hero_preview.warning_btn') }}
            </vibe:button>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/toast.installation.title')"
        :description="__('docs/toast.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/toast.installation.cli_title')"
            code="php artisan vibe:component toast"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/toast.usage.title')"
        :description="__('docs/toast.usage.desc')"
        divider
    >
        <div class="space-y-4">
            <vibe:highlight language="blade" :title="__('docs/toast.usage.layout_title')">
{{-- Default: bottom-right anchor, 2800ms timeout, max 3 stacked cards, compact titles, config sounds --}}
<\vibe:toast />

{{-- Optional: top-right anchor and muted globally --}}
<\vibe:toast position="top-right" :sound="false" />
            </vibe:highlight>

            <vibe:card.alert variant="info">
                {!! \App\Support\DocsText::inline(__('docs/toast.usage.note')) !!}
            </vibe:card.alert>
        </div>
    </x-docs.ui.section>

    {{-- 1. Semantic Types & Basic Usage --}}
    <x-docs.ui.section
        id="tipe-dasar"
        :title="__('docs/toast.basic_usage.title')"
        :description="__('docs/toast.basic_usage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/toast.basic_usage.preview_title')">
            <vibe:preview.code>
<\vibe:button variant="info" @click="vibeToast({
    type: 'info',
    title: '{{ __('docs/toast.basic_usage.types.info.title') }}',
    message: '{{ __('docs/toast.basic_usage.types.info.msg') }}'
})">
    {{ __('docs/toast.basic_usage.types.info.btn') }}
</\vibe:button>

<\vibe:button variant="success" @click="vibeToast({
    type: 'success',
    title: '{{ __('docs/toast.basic_usage.types.success.title') }}',
    message: '{{ __('docs/toast.basic_usage.types.success.msg') }}'
})">
    {{ __('docs/toast.basic_usage.types.success.btn') }}
</\vibe:button>

<\vibe:button variant="warning" @click="vibeToast({
    type: 'warning',
    title: '{{ __('docs/toast.basic_usage.types.warning.title') }}',
    message: '{{ __('docs/toast.basic_usage.types.warning.msg') }}'
})">
    {{ __('docs/toast.basic_usage.types.warning.btn') }}
</\vibe:button>

<\vibe:button variant="destructive" @click="vibeToast({
    type: 'error',
    title: '{{ __('docs/toast.basic_usage.types.error.title') }}',
    message: '{{ __('docs/toast.basic_usage.types.error.msg') }}'
})">
    {{ __('docs/toast.basic_usage.types.error.btn') }}
</\vibe:button>

<\vibe:button variant="primary" @click="vibeToast.loading(
    '{{ __('docs/toast.basic_usage.types.loading.msg') }}',
    '{{ __('docs/toast.basic_usage.types.loading.title') }}'
)">
    {{ __('docs/toast.basic_usage.types.loading.btn') }}
</\vibe:button>
            </vibe:preview.code>
            @php
                $basicToastDemos = [
                    'info' => [
                        'type' => 'info',
                        'title' => __('docs/toast.basic_usage.types.info.title'),
                        'message' => __('docs/toast.basic_usage.types.info.msg'),
                    ],
                    'success' => [
                        'type' => 'success',
                        'title' => __('docs/toast.basic_usage.types.success.title'),
                        'message' => __('docs/toast.basic_usage.types.success.msg'),
                    ],
                    'warning' => [
                        'type' => 'warning',
                        'title' => __('docs/toast.basic_usage.types.warning.title'),
                        'message' => __('docs/toast.basic_usage.types.warning.msg'),
                    ],
                    'error' => [
                        'type' => 'error',
                        'title' => __('docs/toast.basic_usage.types.error.title'),
                        'message' => __('docs/toast.basic_usage.types.error.msg'),
                    ],
                    'loading' => [
                        'type' => 'loading',
                        'title' => __('docs/toast.basic_usage.types.loading.title'),
                        'message' => __('docs/toast.basic_usage.types.loading.msg'),
                    ],
                ];
            @endphp
            <div x-data="{ demos: {{ \Illuminate\Support\Js::from($basicToastDemos) }} }" class="flex flex-wrap items-center justify-center gap-3">
                <vibe:button :x-data="false" variant="info" @click="vibeToast(demos.info)">
                    {{ __('docs/toast.basic_usage.types.info.btn') }}
                </vibe:button>
                <vibe:button :x-data="false" variant="success" @click="vibeToast(demos.success)">
                    {{ __('docs/toast.basic_usage.types.success.btn') }}
                </vibe:button>
                <vibe:button :x-data="false" variant="warning" @click="vibeToast(demos.warning)">
                    {{ __('docs/toast.basic_usage.types.warning.btn') }}
                </vibe:button>
                <vibe:button :x-data="false" variant="destructive" @click="vibeToast(demos.error)">
                    {{ __('docs/toast.basic_usage.types.error.btn') }}
                </vibe:button>
                <vibe:button :x-data="false" variant="primary" @click="vibeToast(demos.loading)">
                    {{ __('docs/toast.basic_usage.types.loading.btn') }}
                </vibe:button>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Loading, Upload Progress & Async Promise --}}
    <x-docs.ui.section
        id="loading-dan-progres"
        :title="__('docs/toast.loading.title')"
        :description="__('docs/toast.loading.desc')"
        divider
    >
        <div class="space-y-4">
            <vibe:preview :title="__('docs/toast.loading.preview_title')">
                <vibe:preview.code>
{{-- 1. Spinner loading that resolves to success on the same toast --}}
<script>
    const job = $vibe.toast.loading('Compiling Q4 analytics CSV...', 'Generating Export');
    setTimeout(() => {
        job.success('report-q4-2026.csv is ready to download.', 'Export Complete');
    }, 1500);
</script>

{{-- 2. File upload progress (0% -> 100%) updating in-place --}}
<script>
    const upload = $vibe.toast.loading('Starting upload...', 'Uploading Media', { progress: 0 });
    upload.progress(45, 'Uploading invoice-archive.zip...');
    upload.progress(85, 'Uploading invoice-archive.zip...');
    upload.success('invoice-archive.zip stored safely.', 'Upload Complete');
</script>

{{-- 3. Indeterminate progress bar before byte size is known --}}
<\vibe:button variant="secondary" @click="$vibe.toast.loading('{{ __('docs/toast.loading.indeterminate_bar_msg') }}', '{{ __('docs/toast.loading.indeterminate_bar_title') }}', { progress: 'indeterminate' })">
    {{ __('docs/toast.loading.bar_indeterminate_btn') }}
</\vibe:button>

{{-- 4. Automatic Promise lifecycle helper --}}
<\vibe:button variant="secondary" @click="$vibe.toast.promise(
    (handle) => fetch('/api/sync').then((r) => r.json()),
    {
        loading: { title: '{{ __('docs/toast.loading.promise_loading_title') }}', message: '{{ __('docs/toast.loading.promise_loading_msg') }}' },
        success: { title: '{{ __('docs/toast.loading.promise_success_title') }}', message: '{{ __('docs/toast.loading.promise_success_msg') }}' },
        error: { title: '{{ __('docs/toast.loading.promise_error_title') }}', message: '{{ __('docs/toast.loading.promise_error_msg') }}' }
    }
)">
    {{ __('docs/toast.loading.promise_btn') }}
</\vibe:button>
                </vibe:preview.code>
                @php
                    $loadingDemoConfig = [
                        'spinnerStartTitle' => __('docs/toast.loading.spinner_start_title'),
                        'spinnerStartMsg' => __('docs/toast.loading.spinner_start_msg'),
                        'spinnerDoneTitle' => __('docs/toast.loading.spinner_done_title'),
                        'spinnerDoneMsg' => __('docs/toast.loading.spinner_done_msg'),
                        'uploadTitle' => __('docs/toast.loading.upload_title'),
                        'uploadStartMsg' => __('docs/toast.loading.upload_start_msg'),
                        'uploadProgressMsg' => __('docs/toast.loading.upload_progress_msg'),
                        'uploadDoneTitle' => __('docs/toast.loading.upload_done_title'),
                        'uploadDoneMsg' => __('docs/toast.loading.upload_done_msg'),
                        'uploadFailTitle' => __('docs/toast.loading.upload_fail_title'),
                        'uploadFailMsg' => __('docs/toast.loading.upload_fail_msg'),
                        'indeterminateTitle' => __('docs/toast.loading.indeterminate_bar_title'),
                        'indeterminateMsg' => __('docs/toast.loading.indeterminate_bar_msg'),
                        'promiseLoadingTitle' => __('docs/toast.loading.promise_loading_title'),
                        'promiseLoadingMsg' => __('docs/toast.loading.promise_loading_msg'),
                        'promiseSuccessTitle' => __('docs/toast.loading.promise_success_title'),
                        'promiseSuccessMsg' => __('docs/toast.loading.promise_success_msg'),
                        'promiseErrorTitle' => __('docs/toast.loading.promise_error_title'),
                        'promiseErrorMsg' => __('docs/toast.loading.promise_error_msg'),
                    ];
                @endphp
                <div
                    x-data="{
                        cfg: {{ \Illuminate\Support\Js::from($loadingDemoConfig) }},
                        timer: null,
                        clearActiveTimer() {
                            if (this.timer) {
                                clearInterval(this.timer);
                                this.timer = null;
                            }
                        },
                        runSpinnerFlow() {
                            const handle = $vibe.toast.loading(this.cfg.spinnerStartMsg, this.cfg.spinnerStartTitle);
                            setTimeout(() => {
                                handle.success(this.cfg.spinnerDoneMsg, this.cfg.spinnerDoneTitle);
                            }, 1600);
                        },
                        runUploadFlow(shouldFail = false) {
                            this.clearActiveTimer();
                            let pct = 0;
                            const handle = $vibe.toast.loading(this.cfg.uploadStartMsg, this.cfg.uploadTitle, { progress: 0 });
                            this.timer = setInterval(() => {
                                pct += 15;
                                if (shouldFail && pct >= 45) {
                                    this.clearActiveTimer();
                                    handle.error(this.cfg.uploadFailMsg, this.cfg.uploadFailTitle);
                                    return;
                                }
                                if (pct >= 100) {
                                    this.clearActiveTimer();
                                    handle.progress(100, this.cfg.uploadProgressMsg);
                                    setTimeout(() => handle.success(this.cfg.uploadDoneMsg, this.cfg.uploadDoneTitle), 250);
                                    return;
                                }
                                handle.progress(pct, this.cfg.uploadProgressMsg);
                            }, 280);
                        },
                        runIndeterminateBar() {
                            $vibe.toast.loading(this.cfg.indeterminateMsg, this.cfg.indeterminateTitle, { progress: 'indeterminate' });
                        },
                        runPromiseFlow() {
                            $vibe.toast.promise(
                                (handle) => new Promise((resolve) => {
                                    setTimeout(() => handle.progress(50), 450);
                                    setTimeout(() => resolve({ ok: true }), 1400);
                                }),
                                {
                                    loading: { title: this.cfg.promiseLoadingTitle, message: this.cfg.promiseLoadingMsg, progress: 10 },
                                    success: { title: this.cfg.promiseSuccessTitle, message: this.cfg.promiseSuccessMsg },
                                    error: { title: this.cfg.promiseErrorTitle, message: this.cfg.promiseErrorMsg },
                                }
                            );
                        },
                    }"
                    class="flex flex-wrap items-center justify-center gap-3"
                >
                    <vibe:button :x-data="false" variant="primary" @click="runSpinnerFlow()">
                        {{ __('docs/toast.loading.indeterminate_btn') }}
                    </vibe:button>
                    <vibe:button :x-data="false" variant="info" @click="runUploadFlow(false)">
                        {{ __('docs/toast.loading.upload_btn') }}
                    </vibe:button>
                    <vibe:button :x-data="false" variant="destructive" @click="runUploadFlow(true)">
                        {{ __('docs/toast.loading.upload_error_btn') }}
                    </vibe:button>
                    <vibe:button :x-data="false" variant="secondary" @click="runIndeterminateBar()">
                        {{ __('docs/toast.loading.bar_indeterminate_btn') }}
                    </vibe:button>
                    <vibe:button :x-data="false" variant="success" @click="runPromiseFlow()">
                        {{ __('docs/toast.loading.promise_btn') }}
                    </vibe:button>
                    <vibe:button :x-data="false" variant="secondary" @click="clearActiveTimer(); $vibe.toasts.close()">
                        {{ __('docs/toast.loading.clear_btn') }}
                    </vibe:button>
                </div>
            </vibe:preview>

            <vibe:card.alert variant="info">
                {!! \App\Support\DocsText::inline(__('docs/toast.loading.note')) !!}
            </vibe:card.alert>
        </div>
    </x-docs.ui.section>

    {{-- 3. Stacked Depth & Screen Positions --}}
    <x-docs.ui.section
        id="stack-dan-posisi"
        :title="__('docs/toast.stack.title')"
        :description="__('docs/toast.stack.desc')"
        divider
    >
        <vibe:preview :title="__('docs/toast.stack.preview_title')">
            <vibe:preview.code>
{{-- Burst multiple notifications simultaneously --}}
<\vibe:button variant="secondary" @click="
    $vibe.toast.info('{{ __('docs/toast.stack.burst.m1') }}', '{{ __('docs/toast.stack.burst.t1') }}');
    $vibe.toast.warning('{{ __('docs/toast.stack.burst.m2') }}', '{{ __('docs/toast.stack.burst.t2') }}');
    $vibe.toast.success('{{ __('docs/toast.stack.burst.m3') }}', '{{ __('docs/toast.stack.burst.t3') }}');
">
    {{ __('docs/toast.stack.burst_btn') }}
</\vibe:button>

{{-- Override anchor position per toast or globally via <vibe:toast position="..." /> --}}
<\vibe:button variant="secondary" @click="vibeToast({
    position: 'top-center',
    type: 'info',
    title: '{{ __('docs/toast.stack.positions.top_center') }}',
    message: '{{ __('docs/toast.stack.demo_msg', ['position' => 'top-center']) }}'
})">
    {{ __('docs/toast.stack.positions.top_center') }}
</\vibe:button>
            </vibe:preview.code>
            @php
                $stackPositionDemos = [
                    'burst' => [
                        ['type' => 'success', 'title' => __('docs/toast.stack.burst.t1'), 'message' => __('docs/toast.stack.burst.m1')],
                        ['type' => 'warning', 'title' => __('docs/toast.stack.burst.t2'), 'message' => __('docs/toast.stack.burst.m2')],
                        ['type' => 'info', 'title' => __('docs/toast.stack.burst.t3'), 'message' => __('docs/toast.stack.burst.m3')],
                    ],
                    'positions' => [
                        'bottom-right' => ['label' => __('docs/toast.stack.positions.bottom_right'), 'message' => __('docs/toast.stack.demo_msg', ['position' => 'bottom-right'])],
                        'bottom-center' => ['label' => __('docs/toast.stack.positions.bottom_center'), 'message' => __('docs/toast.stack.demo_msg', ['position' => 'bottom-center'])],
                        'bottom-left' => ['label' => __('docs/toast.stack.positions.bottom_left'), 'message' => __('docs/toast.stack.demo_msg', ['position' => 'bottom-left'])],
                        'top-right' => ['label' => __('docs/toast.stack.positions.top_right'), 'message' => __('docs/toast.stack.demo_msg', ['position' => 'top-right'])],
                        'top-center' => ['label' => __('docs/toast.stack.positions.top_center'), 'message' => __('docs/toast.stack.demo_msg', ['position' => 'top-center'])],
                        'top-left' => ['label' => __('docs/toast.stack.positions.top_left'), 'message' => __('docs/toast.stack.demo_msg', ['position' => 'top-left'])],
                    ],
                ];
            @endphp
            <div x-data="{ demos: {{ \Illuminate\Support\Js::from($stackPositionDemos) }} }" class="flex flex-col items-center gap-4">
                <vibe:button
                    :x-data="false"
                    variant="secondary"
                    @click="demos.burst.forEach((item) => vibeToast(item))"
                >
                    {{ __('docs/toast.stack.burst_btn') }}
                </vibe:button>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                    @foreach (['bottom-right', 'bottom-center', 'bottom-left', 'top-right', 'top-center', 'top-left'] as $pos)
                        <vibe:button
                            :x-data="false"
                            variant="secondary"
                            @click="vibeToast({ position: '{{ $pos }}', type: 'info', title: demos.positions['{{ $pos }}'].label, message: demos.positions['{{ $pos }}'].message })"
                        >
                            {{ $stackPositionDemos['positions'][$pos]['label'] }}
                        </vibe:button>
                    @endforeach
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Animations, Custom Icon, Sound & Timeout --}}
    <x-docs.ui.section
        id="animasi-dan-suara"
        :title="__('docs/toast.animation_sound.title')"
        :description="__('docs/toast.animation_sound.desc')"
        divider
    >
        <vibe:preview :title="__('docs/toast.animation_sound.preview_title')">
            <vibe:preview.code>
{{-- Animation presets --}}
<\vibe:button variant="success" @click="vibeToast({ type: 'success', animation: 'pop', title: '{{ __('docs/toast.animation_sound.pop_title') }}', message: '{{ __('docs/toast.animation_sound.pop_msg') }}' })">{{ __('docs/toast.animation_sound.pop_btn') }}</\vibe:button>
<\vibe:button variant="destructive" @click="vibeToast({ type: 'error', animation: 'shake', title: '{{ __('docs/toast.animation_sound.shake_title') }}', message: '{{ __('docs/toast.animation_sound.shake_msg') }}' })">{{ __('docs/toast.animation_sound.shake_btn') }}</\vibe:button>

{{-- Web Audio preset, silent mode & sticky timeout --}}
<\vibe:button variant="secondary" @click="vibeToast({ type: 'info', sound: 'chime', title: '{{ __('docs/toast.animation_sound.chime_title') }}', message: '{{ __('docs/toast.animation_sound.chime_msg') }}' })">{{ __('docs/toast.animation_sound.chime_btn') }}</\vibe:button>
<\vibe:button variant="secondary" @click="vibeToast({ type: 'info', sound: false, title: '{{ __('docs/toast.animation_sound.muted_title') }}', message: '{{ __('docs/toast.animation_sound.muted_msg') }}' })">{{ __('docs/toast.animation_sound.muted_btn') }}</\vibe:button>
<\vibe:button variant="secondary" @click="vibeToast({ type: 'warning', timeout: false, title: '{{ __('docs/toast.animation_sound.sticky_title') }}', message: '{{ __('docs/toast.animation_sound.sticky_msg') }}' })">{{ __('docs/toast.animation_sound.sticky_btn') }}</\vibe:button>

{{-- Dismiss all active notifications --}}
<\vibe:button variant="secondary" @click="$vibe.toasts.close()">{{ __('docs/toast.animation_sound.dismiss_all_btn') }}</\vibe:button>
            </vibe:preview.code>
            @php
                $animSoundDemos = [
                    'pop' => ['type' => 'success', 'animation' => 'pop', 'title' => __('docs/toast.animation_sound.pop_title'), 'message' => __('docs/toast.animation_sound.pop_msg')],
                    'shake' => ['type' => 'error', 'animation' => 'shake', 'title' => __('docs/toast.animation_sound.shake_title'), 'message' => __('docs/toast.animation_sound.shake_msg')],
                    'pulse' => ['type' => 'warning', 'animation' => 'pulse', 'title' => __('docs/toast.animation_sound.pulse_title'), 'message' => __('docs/toast.animation_sound.pulse_msg')],
                    'wobble' => ['type' => 'info', 'animation' => 'wobble', 'title' => __('docs/toast.animation_sound.wobble_title'), 'message' => __('docs/toast.animation_sound.wobble_msg')],
                    'chime' => ['type' => 'info', 'sound' => 'chime', 'title' => __('docs/toast.animation_sound.chime_title'), 'message' => __('docs/toast.animation_sound.chime_msg')],
                    'muted' => ['type' => 'info', 'sound' => false, 'title' => __('docs/toast.animation_sound.muted_title'), 'message' => __('docs/toast.animation_sound.muted_msg')],
                    'sticky' => ['type' => 'warning', 'timeout' => false, 'title' => __('docs/toast.animation_sound.sticky_title'), 'message' => __('docs/toast.animation_sound.sticky_msg')],
                    'custom_icon' => [
                        'type' => 'success',
                        'title' => __('docs/toast.animation_sound.custom_icon_title'),
                        'message' => __('docs/toast.animation_sound.custom_icon_msg'),
                        'icon' => '<svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z" /><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z" /><path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0" /><path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5" /></svg>',
                    ],
                ];
            @endphp
            <div x-data="{ demos: {{ \Illuminate\Support\Js::from($animSoundDemos) }} }" class="flex flex-wrap items-center justify-center gap-3">
                <vibe:button :x-data="false" variant="success" @click="vibeToast(demos.pop)">
                    {{ __('docs/toast.animation_sound.pop_btn') }}
                </vibe:button>
                <vibe:button :x-data="false" variant="destructive" @click="vibeToast(demos.shake)">
                    {{ __('docs/toast.animation_sound.shake_btn') }}
                </vibe:button>
                <vibe:button :x-data="false" variant="warning" @click="vibeToast(demos.pulse)">
                    {{ __('docs/toast.animation_sound.pulse_btn') }}
                </vibe:button>
                <vibe:button :x-data="false" variant="info" @click="vibeToast(demos.wobble)">
                    {{ __('docs/toast.animation_sound.wobble_btn') }}
                </vibe:button>
                <vibe:button :x-data="false" variant="secondary" @click="vibeToast(demos.chime)">
                    {{ __('docs/toast.animation_sound.chime_btn') }}
                </vibe:button>
                <vibe:button :x-data="false" variant="secondary" @click="vibeToast(demos.muted)">
                    {{ __('docs/toast.animation_sound.muted_btn') }}
                </vibe:button>
                <vibe:button :x-data="false" variant="secondary" @click="vibeToast(demos.sticky)">
                    {{ __('docs/toast.animation_sound.sticky_btn') }}
                </vibe:button>
                <vibe:button :x-data="false" variant="secondary" @click="vibeToast(demos.custom_icon)">
                    {{ __('docs/toast.animation_sound.custom_icon_btn') }}
                </vibe:button>
                <vibe:button :x-data="false" variant="secondary" @click="$vibe.toasts.close()">
                    {{ __('docs/toast.animation_sound.dismiss_all_btn') }}
                </vibe:button>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4b. Custom Actions & Undo Buttons --}}
    <x-docs.ui.section
        id="aksi-toast"
        :title="__('docs/toast.actions.title')"
        :description="__('docs/toast.actions.desc')"
        divider
    >
        <vibe:preview :title="__('docs/toast.actions.preview_title')">
            <vibe:preview.code>
// Undo action
$vibe.toast.success('{{ __('docs/toast.actions.archived_msg') }}', {
    title: '{{ __('docs/toast.actions.archived_title') }}',
    keepTitle: true,
    action: {
        label: '{{ __('docs/toast.actions.undo_btn') }}',
        onClick: () => $vibe.toast.info('{{ __('docs/toast.actions.restored_msg') }}'),
    },
});

// Retry + Cancel buttons
$vibe.toast.error('{{ __('docs/toast.actions.fail_msg') }}', {
    title: '{{ __('docs/toast.actions.fail_title') }}',
    action: {
        label: '{{ __('docs/toast.actions.retry_btn') }}',
        variant: 'primary',
        onClick: () => $vibe.toast.promise(new Promise(r => setTimeout(r, 1200)), {
            loading: '{{ __('docs/toast.actions.retry_loading') }}',
            success: '{{ __('docs/toast.actions.retry_success') }}',
            error: '{{ __('docs/toast.actions.retry_fail') }}',
        }),
    },
    cancel: '{{ __('docs/toast.actions.dismiss_btn') }}',
});

// Multiple actions with safe link & Livewire dispatch example
$vibe.toast.info('{{ __('docs/toast.actions.invite_msg') }}', {
    title: '{{ __('docs/toast.actions.invite_title') }}',
    actions: [
        { label: '{{ __('docs/toast.actions.view_btn') }}', href: '#api-reference' },
        { label: '{{ __('docs/toast.actions.accept_btn') }}', variant: 'primary', onClick: () => $vibe.toast.success('{{ __('docs/toast.actions.accepted_msg') }}') },
    ],
});
// From Livewire PHP:
// $this->dispatch('toast', ['type' => 'success', 'message' => 'Item deleted', 'action' => ['label' => 'Undo', 'event' => 'restore-post', 'payload' => ['id' => $post->id]]]);
            </vibe:preview.code>
            @php
                $actionDemos = [
                    'archivedTitle' => __('docs/toast.actions.archived_title'),
                    'archivedMsg' => __('docs/toast.actions.archived_msg'),
                    'undoBtn' => __('docs/toast.actions.undo_btn'),
                    'restoredMsg' => __('docs/toast.actions.restored_msg'),
                    'failTitle' => __('docs/toast.actions.fail_title'),
                    'failMsg' => __('docs/toast.actions.fail_msg'),
                    'retryBtn' => __('docs/toast.actions.retry_btn'),
                    'retryLoading' => __('docs/toast.actions.retry_loading'),
                    'retrySuccess' => __('docs/toast.actions.retry_success'),
                    'retryFail' => __('docs/toast.actions.retry_fail'),
                    'dismissBtn' => __('docs/toast.actions.dismiss_btn'),
                    'inviteTitle' => __('docs/toast.actions.invite_title'),
                    'inviteMsg' => __('docs/toast.actions.invite_msg'),
                    'viewBtn' => __('docs/toast.actions.view_btn'),
                    'acceptBtn' => __('docs/toast.actions.accept_btn'),
                    'acceptedMsg' => __('docs/toast.actions.accepted_msg'),
                ];
            @endphp
            <div x-data="{ t: {{ \Illuminate\Support\Js::from($actionDemos) }} }" class="flex flex-wrap items-center justify-center gap-3">
                <vibe:button
                    :x-data="false"
                    variant="secondary"
                    @click="$vibe.toast.success(t.archivedMsg, { title: t.archivedTitle, keepTitle: true, action: { label: t.undoBtn, onClick: () => $vibe.toast.info(t.restoredMsg) } })"
                >
                    {{ __('docs/toast.actions.trigger_undo_btn') }}
                </vibe:button>

                <vibe:button
                    :x-data="false"
                    variant="secondary"
                    @click="$vibe.toast.error(t.failMsg, { title: t.failTitle, action: { label: t.retryBtn, variant: 'primary', onClick: () => $vibe.toast.promise(new Promise(r => setTimeout(r, 1200)), { loading: t.retryLoading, success: t.retrySuccess, error: t.retryFail }) }, cancel: t.dismissBtn })"
                >
                    {{ __('docs/toast.actions.trigger_retry_btn') }}
                </vibe:button>

                <vibe:button
                    :x-data="false"
                    variant="secondary"
                    @click="$vibe.toast.info(t.inviteMsg, { title: t.inviteTitle, actions: [{ label: t.viewBtn, href: '#api-reference' }, { label: t.acceptBtn, variant: 'primary', onClick: () => $vibe.toast.success(t.acceptedMsg) }] })"
                >
                    {{ __('docs/toast.actions.trigger_multi_btn') }}
                </vibe:button>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Invocation Methods (1-Column Highlight Blocks) --}}
    <x-docs.ui.section
        id="metode-integrasi"
        :title="__('docs/toast.integration.title')"
        :description="__('docs/toast.integration.desc')"
        divider
    >
        <div class="space-y-5">
            <div class="space-y-2">
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/toast.integration.js_desc')) !!}</p>
                <vibe:highlight language="javascript" :title="__('docs/toast.integration.js_title')">
// Upload file using loading handle & live progress percentage
const uploadToast = vibeToast.loading('Uploading video.mp4...', 'Uploading Media', { progress: 0 });

xhr.upload.onprogress = (e) => {
    if (e.lengthComputable) {
        uploadToast.progress(Math.round((e.loaded / e.total) * 100), 'Uploading video.mp4...');
    }
};

xhr.onload = () => uploadToast.success('video.mp4 uploaded!', 'Complete');
xhr.onerror = () => uploadToast.error('Upload failed. Please retry.', 'Upload Error');
                </vibe:highlight>
            </div>

            <div class="space-y-2">
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/toast.integration.alpine_desc')) !!}</p>
                <vibe:highlight language="blade" :title="__('docs/toast.integration.alpine_title')">
<\vibe:button @click="$vibe.toast.loading('Exporting CSV...', 'Please Wait')">
    Export Report
</\vibe:button>

<\vibe:button variant="secondary" @click="$vibe.toasts.close()">
    Clear Notifications
</\vibe:button>
                </vibe:highlight>
            </div>

            <div class="space-y-2">
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/toast.integration.blade_desc')) !!}</p>
                <vibe:highlight language="blade" :title="__('docs/toast.integration.blade_title')">
@@vibeToast([
    'type' => 'success',
    'title' => 'Saved',
    'message' => 'Your profile has been updated.',
])
                </vibe:highlight>
            </div>

            <div class="space-y-2">
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/toast.integration.livewire_desc')) !!}</p>
                <vibe:highlight language="php" :title="__('docs/toast.integration.livewire_title')">
// Start a sticky loading toast with an explicit id
$this->dispatch('toast', [
    'id' => 'import-job',
    'type' => 'loading',
    'title' => 'Importing CSV',
    'message' => 'Processing rows (40%)...',
    'progress' => 40,
]);

// Update the same toast in-place when complete
$this->dispatch('update-toast', [
    'id' => 'import-job',
    'type' => 'success',
    'title' => 'Import Finished',
    'message' => '250 records imported cleanly.',
]);
                </vibe:highlight>
            </div>

            <div class="space-y-2">
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/toast.integration.laravel_desc')) !!}</p>
                <vibe:highlight language="php" :title="__('docs/toast.integration.laravel_title')">
return redirect()->back()->with('toast_success', 'Account settings updated successfully.');
// Also supports: 'toast_error', 'toast_warning', 'toast_info'
                </vibe:highlight>
            </div>
        </div>
    </x-docs.ui.section>

    {{-- 6. Programmatic Control ($vibe.toast & $vibe.toasts) --}}
    <x-docs.ui.section
        id="kontrol-programatik"
        :title="__('docs/toast.programmatic.title')"
        :description="__('docs/toast.programmatic.desc')"
        divider
    >
        <vibe:preview :title="__('docs/toast.programmatic.preview_title')">
            <vibe:preview.code>
<\vibe:button variant="primary" @click="$vibe.toast.loading('{{ __('docs/toast.programmatic.loading_msg') }}', '{{ __('docs/toast.programmatic.loading_title') }}')">{{ __('docs/toast.programmatic.loading_btn') }}</\vibe:button>
<\vibe:button variant="success" @click="$vibe.toast.success('{{ __('docs/toast.programmatic.success_msg') }}', '{{ __('docs/toast.programmatic.success_title') }}')">{{ __('docs/toast.programmatic.success_btn') }}</\vibe:button>
<\vibe:button variant="destructive" @click="$vibe.toast.error('{{ __('docs/toast.programmatic.error_msg') }}', '{{ __('docs/toast.programmatic.error_title') }}')">{{ __('docs/toast.programmatic.error_btn') }}</\vibe:button>
<\vibe:button variant="warning" @click="$vibe.toast.warning('{{ __('docs/toast.programmatic.warning_msg') }}', '{{ __('docs/toast.programmatic.warning_title') }}')">{{ __('docs/toast.programmatic.warning_btn') }}</\vibe:button>
<\vibe:button variant="info" @click="$vibe.toast.info('{{ __('docs/toast.programmatic.info_msg') }}', '{{ __('docs/toast.programmatic.info_title') }}')">{{ __('docs/toast.programmatic.info_btn') }}</\vibe:button>
<\vibe:button variant="secondary" @click="$vibe.toasts.close()">{{ __('docs/toast.programmatic.close_all_btn') }}</\vibe:button>
            </vibe:preview.code>
            @php
                $programmaticDemos = [
                    'loading' => ['title' => __('docs/toast.programmatic.loading_title'), 'msg' => __('docs/toast.programmatic.loading_msg')],
                    'success' => ['title' => __('docs/toast.programmatic.success_title'), 'msg' => __('docs/toast.programmatic.success_msg')],
                    'error' => ['title' => __('docs/toast.programmatic.error_title'), 'msg' => __('docs/toast.programmatic.error_msg')],
                    'warning' => ['title' => __('docs/toast.programmatic.warning_title'), 'msg' => __('docs/toast.programmatic.warning_msg')],
                    'info' => ['title' => __('docs/toast.programmatic.info_title'), 'msg' => __('docs/toast.programmatic.info_msg')],
                ];
            @endphp
            <div x-data="{ p: {{ \Illuminate\Support\Js::from($programmaticDemos) }} }" class="flex flex-wrap items-center justify-center gap-3">
                <vibe:button :x-data="false" variant="primary" @click="$vibe.toast.loading(p.loading.msg, p.loading.title)">
                    {{ __('docs/toast.programmatic.loading_btn') }}
                </vibe:button>
                <vibe:button :x-data="false" variant="success" @click="$vibe.toast.success(p.success.msg, p.success.title)">
                    {{ __('docs/toast.programmatic.success_btn') }}
                </vibe:button>
                <vibe:button :x-data="false" variant="destructive" @click="$vibe.toast.error(p.error.msg, p.error.title)">
                    {{ __('docs/toast.programmatic.error_btn') }}
                </vibe:button>
                <vibe:button :x-data="false" variant="warning" @click="$vibe.toast.warning(p.warning.msg, p.warning.title)">
                    {{ __('docs/toast.programmatic.warning_btn') }}
                </vibe:button>
                <vibe:button :x-data="false" variant="info" @click="$vibe.toast.info(p.info.msg, p.info.title)">
                    {{ __('docs/toast.programmatic.info_btn') }}
                </vibe:button>
                <vibe:button :x-data="false" variant="secondary" @click="$vibe.toasts.close()">
                    {{ __('docs/toast.programmatic.close_all_btn') }}
                </vibe:button>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 7. API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/toast.props.title')"
        :description="__('docs/toast.props.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-toast-container" class="text-base font-semibold text-foreground">{{ __('docs/toast.props.container_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/toast.props_items.container')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-toast-payload" class="text-base font-semibold text-foreground">{{ __('docs/toast.props.payload_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/toast.props_items.payload')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-toast-events" class="text-base font-semibold text-foreground">{{ __('docs/toast.props.events_title') }}</h3>
                <x-docs.ui.props-table mode="events" :headers="__('docs/toast.props.events_headers')" :items="__('docs/toast.props.events')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
