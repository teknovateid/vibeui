<x-docs.ui.page
    :title="__('docs/alert.title')"
    :description="__('docs/alert.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/alert.title'), 'url' => route('docs.alert.index')],
    ]"
    currentRoute="docs.alert.index"
>
    <x-docs.ui.hero
        :badge="__('docs/alert.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:alert"
        :group="__('docs/alert.group')"
        :title="__('docs/alert.title')"
        :description="__('docs/alert.description')"
        currentRoute="docs.alert.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/alert.hero_preview.title')">
        <vibe:preview.code>
<\vibe:button variant="primary" @click="vibeAlert({
    type: 'success',
    title: '{{ __('docs/alert.hero_preview.success_title') }}',
    message: '{{ __('docs/alert.hero_preview.success_msg') }}'
})">
    {{ __('docs/alert.hero_preview.success_btn') }}
</\vibe:button>

<\vibe:button variant="secondary" @click="$vibe.alert.confirm({
    title: '{{ __('docs/alert.hero_preview.confirm_title') }}',
    message: '{{ __('docs/alert.hero_preview.confirm_msg') }}',
    confirmButton: {
        text: '{{ __('docs/alert.hero_preview.confirm_yes') }}',
        action: () => $vibe.toast.success('{{ __('docs/alert.hero_preview.confirm_done') }}')
    }
})">
    {{ __('docs/alert.hero_preview.confirm_btn') }}
</\vibe:button>

<\vibe:button variant="secondary" @click="vibeAlert({
    type: 'info',
    position: 'top-right',
    blur: false,
    title: '{{ __('docs/alert.hero_preview.corner_title') }}',
    message: '{{ __('docs/alert.hero_preview.corner_msg') }}'
})">
    {{ __('docs/alert.hero_preview.corner_btn') }}
</\vibe:button>
        </vibe:preview.code>
        @php
            $heroAlertDemos = [
                'success' => [
                    'type' => 'success',
                    'title' => __('docs/alert.hero_preview.success_title'),
                    'message' => __('docs/alert.hero_preview.success_msg'),
                ],
                'corner' => [
                    'type' => 'info',
                    'position' => 'top-right',
                    'blur' => false,
                    'title' => __('docs/alert.hero_preview.corner_title'),
                    'message' => __('docs/alert.hero_preview.corner_msg'),
                ],
                'confirm' => [
                    'title' => __('docs/alert.hero_preview.confirm_title'),
                    'message' => __('docs/alert.hero_preview.confirm_msg'),
                    'yes' => __('docs/alert.hero_preview.confirm_yes'),
                    'done' => __('docs/alert.hero_preview.confirm_done'),
                ],
            ];
        @endphp
        <div
            x-data="{
                hero: {{ \Illuminate\Support\Js::from($heroAlertDemos) }},
                openConfirm() {
                    $vibe.alert.confirm({
                        title: this.hero.confirm.title,
                        message: this.hero.confirm.message,
                        confirmButton: {
                            text: this.hero.confirm.yes,
                            action: () => $vibe.toast.success(this.hero.confirm.done),
                        },
                    });
                },
            }"
            class="flex flex-wrap items-center justify-center gap-3"
        >
            <vibe:button :x-data="false" variant="primary" @click="vibeAlert(hero.success)">
                {{ __('docs/alert.hero_preview.success_btn') }}
            </vibe:button>

            <vibe:button :x-data="false" variant="secondary" @click="openConfirm()">
                {{ __('docs/alert.hero_preview.confirm_btn') }}
            </vibe:button>

            <vibe:button :x-data="false" variant="secondary" @click="vibeAlert(hero.corner)">
                {{ __('docs/alert.hero_preview.corner_btn') }}
            </vibe:button>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/alert.installation.title')"
        :description="__('docs/alert.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/alert.installation.cli_title')"
            code="php artisan vibe:component alert"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/alert.usage.title')"
        :description="__('docs/alert.usage.desc')"
        divider
    >
        <div class="space-y-4">
            <vibe:highlight language="blade" :title="__('docs/alert.usage.layout_title')">
{{-- Default: center position, blur active (with ambient glow), 3000ms timeout, config sounds --}}
<\vibe:alert />

{{-- Optional: disable blur or sound globally across all alerts --}}
<\vibe:alert :blur="false" :sound="false" />
            </vibe:highlight>

            <vibe:card.alert variant="info">
                {!! \App\Support\DocsText::inline(__('docs/alert.usage.note')) !!}
            </vibe:card.alert>
        </div>
    </x-docs.ui.section>

    {{-- 1. Types & Basic Usage --}}
    <x-docs.ui.section
        id="penggunaan-dasar"
        :title="__('docs/alert.basic_usage.title')"
        :description="__('docs/alert.basic_usage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/alert.basic_usage.preview_title')">
            <vibe:preview.code>
<\vibe:button variant="info" @click="vibeAlert({
    type: 'info',
    title: '{{ __('docs/alert.basic_usage.types.info.title') }}',
    message: '{{ __('docs/alert.basic_usage.types.info.msg') }}'
})">
    {{ __('docs/alert.basic_usage.types.info.btn') }}
</\vibe:button>

<\vibe:button variant="success" @click="vibeAlert({
    type: 'success',
    title: '{{ __('docs/alert.basic_usage.types.success.title') }}',
    message: '{{ __('docs/alert.basic_usage.types.success.msg') }}'
})">
    {{ __('docs/alert.basic_usage.types.success.btn') }}
</\vibe:button>

<\vibe:button variant="warning" @click="vibeAlert({
    type: 'warning',
    title: '{{ __('docs/alert.basic_usage.types.warning.title') }}',
    message: '{{ __('docs/alert.basic_usage.types.warning.msg') }}'
})">
    {{ __('docs/alert.basic_usage.types.warning.btn') }}
</\vibe:button>

<\vibe:button variant="destructive" @click="vibeAlert({
    type: 'error',
    title: '{{ __('docs/alert.basic_usage.types.error.title') }}',
    message: '{{ __('docs/alert.basic_usage.types.error.msg') }}'
})">
    {{ __('docs/alert.basic_usage.types.error.btn') }}
</\vibe:button>
            </vibe:preview.code>
            @php
                $basicAlertDemos = [
                    'info' => [
                        'type' => 'info',
                        'title' => __('docs/alert.basic_usage.types.info.title'),
                        'message' => __('docs/alert.basic_usage.types.info.msg'),
                    ],
                    'success' => [
                        'type' => 'success',
                        'title' => __('docs/alert.basic_usage.types.success.title'),
                        'message' => __('docs/alert.basic_usage.types.success.msg'),
                    ],
                    'warning' => [
                        'type' => 'warning',
                        'title' => __('docs/alert.basic_usage.types.warning.title'),
                        'message' => __('docs/alert.basic_usage.types.warning.msg'),
                    ],
                    'error' => [
                        'type' => 'error',
                        'title' => __('docs/alert.basic_usage.types.error.title'),
                        'message' => __('docs/alert.basic_usage.types.error.msg'),
                    ],
                ];
            @endphp
            <div x-data="{ demos: {{ \Illuminate\Support\Js::from($basicAlertDemos) }} }" class="flex flex-wrap items-center justify-center gap-3">
                <vibe:button :x-data="false" variant="info" @click="vibeAlert(demos.info)">
                    <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="16" x2="12" y2="12" />
                        <line x1="12" y1="8" x2="12.01" y2="8" />
                    </svg>
                    {{ __('docs/alert.basic_usage.types.info.btn') }}
                </vibe:button>

                <vibe:button :x-data="false" variant="success" @click="vibeAlert(demos.success)">
                    <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                    {{ __('docs/alert.basic_usage.types.success.btn') }}
                </vibe:button>

                <vibe:button :x-data="false" variant="warning" @click="vibeAlert(demos.warning)">
                    <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                        <line x1="12" y1="9" x2="12" y2="13" />
                        <line x1="12" y1="17" x2="12.01" y2="17" />
                    </svg>
                    {{ __('docs/alert.basic_usage.types.warning.btn') }}
                </vibe:button>

                <vibe:button :x-data="false" variant="destructive" @click="vibeAlert(demos.error)">
                    <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="15" y1="9" x2="9" y2="15" />
                        <line x1="9" y1="9" x2="15" y2="15" />
                    </svg>
                    {{ __('docs/alert.basic_usage.types.error.btn') }}
                </vibe:button>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Confirmation Dialog --}}
    <x-docs.ui.section
        id="dialog-konfirmasi"
        :title="__('docs/alert.confirm.title')"
        :description="__('docs/alert.confirm.desc')"
        divider
    >
        <vibe:preview :title="__('docs/alert.confirm.preview_title')">
            <vibe:preview.code>
{{-- Option A: Interactive type: 'confirm' payload --}}
<\vibe:button variant="destructive" @click="vibeAlert({
    type: 'confirm',
    title: '{{ __('docs/alert.confirm.dialog_title') }}',
    message: '{{ __('docs/alert.confirm.dialog_msg') }}',
    confirmButton: {
        text: '{{ __('docs/alert.confirm.yes_btn') }}',
        class: 'bg-destructive text-destructive-foreground hover:bg-destructive/90',
        action: () => vibeAlert({
            type: 'success',
            title: '{{ __('docs/alert.confirm.confirmed_title') }}',
            message: '{{ __('docs/alert.confirm.confirmed_msg') }}'
        })
    },
    closeButton: {
        text: '{{ __('docs/alert.confirm.cancel_btn') }}'
    }
})">
    {{ __('docs/alert.confirm.open_btn') }}
</\vibe:button>

{{-- Option B: Shorthand vibeConfirmDelete() helper --}}
<\vibe:button
    variant="secondary"
    vibe:confirm:title="{{ __('docs/alert.confirm.dialog_title') }}"
    vibe:confirm:message="{{ __('docs/alert.confirm.dialog_msg') }}"
    vibe:confirm:text="{{ __('docs/alert.confirm.yes_btn') }}"
    vibe:confirm:cancel="{{ __('docs/alert.confirm.cancel_btn') }}"
    @click="vibeConfirmDelete($el, () => $vibe.toast.success('{{ __('docs/alert.confirm.confirmed_msg') }}'))"
>
    {{ __('docs/alert.confirm.delete_helper_btn') }}
</\vibe:button>
            </vibe:preview.code>
            @php
                $confirmConfig = [
                    'title' => __('docs/alert.confirm.dialog_title'),
                    'message' => __('docs/alert.confirm.dialog_msg'),
                    'yesBtn' => __('docs/alert.confirm.yes_btn'),
                    'cancelBtn' => __('docs/alert.confirm.cancel_btn'),
                    'confirmedTitle' => __('docs/alert.confirm.confirmed_title'),
                    'confirmedMsg' => __('docs/alert.confirm.confirmed_msg'),
                ];
            @endphp
            <div x-data="{
                cfg: {{ \Illuminate\Support\Js::from($confirmConfig) }},
                openConfirm() {
                    vibeAlert({
                        type: 'confirm',
                        title: this.cfg.title,
                        message: this.cfg.message,
                        confirmButton: {
                            text: this.cfg.yesBtn,
                            class: 'bg-destructive text-destructive-foreground hover:bg-destructive/90',
                            action: () => vibeAlert({
                                type: 'success',
                                title: this.cfg.confirmedTitle,
                                message: this.cfg.confirmedMsg,
                            }),
                        },
                        closeButton: { text: this.cfg.cancelBtn },
                    });
                },
                openHelper(el) {
                    vibeConfirmDelete(el, () => $vibe.toast.success(this.cfg.confirmedMsg));
                },
            }" class="flex flex-wrap items-center justify-center gap-3">
                <vibe:button :x-data="false" variant="destructive" @click="openConfirm()">
                    <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 6h18" />
                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                        <line x1="10" y1="11" x2="10" y2="17" />
                        <line x1="14" y1="11" x2="14" y2="17" />
                    </svg>
                    {{ __('docs/alert.confirm.open_btn') }}
                </vibe:button>

                <vibe:button
                    :x-data="false"
                    variant="secondary"
                    vibe:confirm:title="{{ __('docs/alert.confirm.dialog_title') }}"
                    vibe:confirm:message="{{ __('docs/alert.confirm.dialog_msg') }}"
                    vibe:confirm:text="{{ __('docs/alert.confirm.yes_btn') }}"
                    vibe:confirm:cancel="{{ __('docs/alert.confirm.cancel_btn') }}"
                    @click="openHelper($el)"
                >
                    {{ __('docs/alert.confirm.delete_helper_btn') }}
                </vibe:button>
            </div>
        </vibe:preview>

        <vibe:card.alert variant="info" class="mt-4">
            {!! \App\Support\DocsText::inline(__('docs/alert.confirm.queue_note')) !!}
        </vibe:card.alert>
    </x-docs.ui.section>

    {{-- 2b. Confirm/Cancel Callbacks & Chained Flows --}}
    <x-docs.ui.section
        id="callback-konfirmasi-cancel"
        :title="__('docs/alert.callbacks.title')"
        :description="__('docs/alert.callbacks.desc')"
        divider
    >
        <vibe:preview :title="__('docs/alert.callbacks.preview_title')">
            <vibe:preview.code>
{{-- 1. On Confirm -> Toast, On Cancel -> New Confirmation Alert --}}
vibeAlert({
    type: 'confirm',
    title: '{{ __('docs/alert.callbacks.cancel_confirm_title') }}',
    message: '{{ __('docs/alert.callbacks.cancel_confirm_msg') }}',
    confirmButton: {
        text: '{{ __('docs/alert.callbacks.save_publish_btn') }}',
        action: () => $vibe.toast.success('{{ __('docs/alert.callbacks.published_toast') }}')
    },
    closeButton: {
        text: '{{ __('docs/alert.callbacks.cancel_btn') }}',
        action: () => vibeAlert({
            type: 'confirm',
            title: '{{ __('docs/alert.callbacks.abort_title') }}',
            message: '{{ __('docs/alert.callbacks.abort_msg') }}',
            confirmButton: {
                text: '{{ __('docs/alert.callbacks.abort_yes_btn') }}',
                class: 'bg-destructive text-destructive-foreground hover:bg-destructive/90',
                action: () => $vibe.toast.warning('{{ __('docs/alert.callbacks.aborted_toast') }}')
            },
            closeButton: { text: '{{ __('docs/alert.callbacks.keep_editing_btn') }}' }
        })
    }
});

{{-- 2. Reversed: On Confirm -> Follow-up Alert, On Cancel -> Info Toast --}}
vibeAlert({
    type: 'confirm',
    title: '{{ __('docs/alert.callbacks.confirm_alert_title') }}',
    message: '{{ __('docs/alert.callbacks.confirm_alert_msg') }}',
    confirmButton: {
        text: '{{ __('docs/alert.callbacks.proceed_btn') }}',
        action: () => vibeAlert({
            type: 'success',
            title: '{{ __('docs/alert.callbacks.step2_done_title') }}',
            message: '{{ __('docs/alert.callbacks.step2_done_msg') }}'
        })
    },
    closeButton: {
        text: '{{ __('docs/alert.callbacks.cancel_btn') }}',
        action: () => $vibe.toast.info('{{ __('docs/alert.callbacks.cancelled_toast') }}')
    }
});

{{-- 3. FIFO Confirm Queue (2 confirmations triggered together run sequentially) --}}
$vibe.alert.confirm({
    title: '{{ __('docs/alert.callbacks.queue_step1_title') }}',
    message: '{{ __('docs/alert.callbacks.queue_step1_msg') }}',
    confirmButton: { text: '{{ __('docs/alert.callbacks.next_btn') }}', action: () => $vibe.toast.info('{{ __('docs/alert.callbacks.queue_step1_done') }}') }
});
$vibe.alert.confirm({
    title: '{{ __('docs/alert.callbacks.queue_step2_title') }}',
    message: '{{ __('docs/alert.callbacks.queue_step2_msg') }}',
    confirmButton: { text: '{{ __('docs/alert.callbacks.finish_btn') }}', action: () => $vibe.toast.success('{{ __('docs/alert.callbacks.queue_step2_done') }}') }
});
            </vibe:preview.code>
            @php
                $callbacksConfig = [
                    'cancelConfirmTitle' => __('docs/alert.callbacks.cancel_confirm_title'),
                    'cancelConfirmMsg' => __('docs/alert.callbacks.cancel_confirm_msg'),
                    'savePublishBtn' => __('docs/alert.callbacks.save_publish_btn'),
                    'publishedToast' => __('docs/alert.callbacks.published_toast'),
                    'cancelBtn' => __('docs/alert.callbacks.cancel_btn'),
                    'abortTitle' => __('docs/alert.callbacks.abort_title'),
                    'abortMsg' => __('docs/alert.callbacks.abort_msg'),
                    'abortYesBtn' => __('docs/alert.callbacks.abort_yes_btn'),
                    'abortedToast' => __('docs/alert.callbacks.aborted_toast'),
                    'keepEditingBtn' => __('docs/alert.callbacks.keep_editing_btn'),
                    'confirmAlertTitle' => __('docs/alert.callbacks.confirm_alert_title'),
                    'confirmAlertMsg' => __('docs/alert.callbacks.confirm_alert_msg'),
                    'proceedBtn' => __('docs/alert.callbacks.proceed_btn'),
                    'step2DoneTitle' => __('docs/alert.callbacks.step2_done_title'),
                    'step2DoneMsg' => __('docs/alert.callbacks.step2_done_msg'),
                    'cancelledToast' => __('docs/alert.callbacks.cancelled_toast'),
                    'queueStep1Title' => __('docs/alert.callbacks.queue_step1_title'),
                    'queueStep1Msg' => __('docs/alert.callbacks.queue_step1_msg'),
                    'nextBtn' => __('docs/alert.callbacks.next_btn'),
                    'queueStep1Done' => __('docs/alert.callbacks.queue_step1_done'),
                    'queueStep2Title' => __('docs/alert.callbacks.queue_step2_title'),
                    'queueStep2Msg' => __('docs/alert.callbacks.queue_step2_msg'),
                    'finishBtn' => __('docs/alert.callbacks.finish_btn'),
                    'queueStep2Done' => __('docs/alert.callbacks.queue_step2_done'),
                ];
            @endphp
            <div x-data="{
                cbCfg: {{ \Illuminate\Support\Js::from($callbacksConfig) }},
                confirmToToastCancelToConfirm() {
                    vibeAlert({
                        type: 'confirm',
                        title: this.cbCfg.cancelConfirmTitle,
                        message: this.cbCfg.cancelConfirmMsg,
                        confirmButton: {
                            text: this.cbCfg.savePublishBtn,
                            action: () => $vibe.toast.success(this.cbCfg.publishedToast),
                        },
                        closeButton: {
                            text: this.cbCfg.cancelBtn,
                            action: () => vibeAlert({
                                type: 'confirm',
                                title: this.cbCfg.abortTitle,
                                message: this.cbCfg.abortMsg,
                                confirmButton: {
                                    text: this.cbCfg.abortYesBtn,
                                    class: 'bg-destructive text-destructive-foreground hover:bg-destructive/90',
                                    action: () => $vibe.toast.warning(this.cbCfg.abortedToast),
                                },
                                closeButton: { text: this.cbCfg.keepEditingBtn },
                            }),
                        },
                    });
                },
                confirmToAlertCancelToToast() {
                    vibeAlert({
                        type: 'confirm',
                        title: this.cbCfg.confirmAlertTitle,
                        message: this.cbCfg.confirmAlertMsg,
                        confirmButton: {
                            text: this.cbCfg.proceedBtn,
                            action: () => vibeAlert({
                                type: 'success',
                                title: this.cbCfg.step2DoneTitle,
                                message: this.cbCfg.step2DoneMsg,
                            }),
                        },
                        closeButton: {
                            text: this.cbCfg.cancelBtn,
                            action: () => $vibe.toast.info(this.cbCfg.cancelledToast),
                        },
                    });
                },
                triggerQueuedConfirms() {
                    $vibe.alert.confirm({
                        title: this.cbCfg.queueStep1Title,
                        message: this.cbCfg.queueStep1Msg,
                        confirmButton: {
                            text: this.cbCfg.nextBtn,
                            action: () => $vibe.toast.info(this.cbCfg.queueStep1Done),
                        },
                    });
                    $vibe.alert.confirm({
                        title: this.cbCfg.queueStep2Title,
                        message: this.cbCfg.queueStep2Msg,
                        confirmButton: {
                            text: this.cbCfg.finishBtn,
                            action: () => $vibe.toast.success(this.cbCfg.queueStep2Done),
                        },
                    });
                },
            }" class="flex flex-wrap items-center justify-center gap-3">
                <vibe:button :x-data="false" variant="primary" @click="confirmToToastCancelToConfirm()">
                    {{ __('docs/alert.callbacks.btn_cancel_confirm') }}
                </vibe:button>

                <vibe:button :x-data="false" variant="secondary" @click="confirmToAlertCancelToToast()">
                    {{ __('docs/alert.callbacks.btn_cancel_toast') }}
                </vibe:button>

                <vibe:button :x-data="false" variant="secondary" @click="triggerQueuedConfirms()">
                    {{ __('docs/alert.callbacks.btn_queue') }}
                </vibe:button>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    @include('docs.alert.partials.appearance-and-audio')
    @include('docs.alert.partials.interactions')
    @include('docs.alert.partials.integration')
    @include('docs.alert.partials.api-reference')
</x-docs.ui.page>
