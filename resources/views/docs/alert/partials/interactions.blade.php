{{-- 6. Button Layout & Dismissal Controls --}}
<x-docs.ui.section
    id="kustomisasi-tombol"
    :title="__('docs/alert.buttons.title')"
    :description="__('docs/alert.buttons.desc')"
    divider
>
    <vibe:preview :title="__('docs/alert.buttons.preview_title')">
        <vibe:preview.code>
<\vibe:button variant="secondary" @click="vibeAlert({
    type: 'warning',
    title: 'Row Buttons',
    message: 'Buttons displayed horizontally.',
    buttonLayout: 'row',
    confirmButton: { text: 'OK' }
})">
    Row Layout
</\vibe:button>

<\vibe:button variant="secondary" @click="vibeAlert({
    type: 'info',
    title: 'Column Buttons',
    message: 'Buttons stacked vertically.',
    buttonLayout: 'col',
    confirmButton: { text: 'Action 1' },
    closeButton: { text: 'Action 2' }
})">
    Column Layout
</\vibe:button>

<\vibe:button variant="secondary" @click="vibeAlert({
    type: 'warning',
    closeOnOutside: false,
    timeout: false,
    title: 'Locked Dialog',
    message: 'Backdrop click and Escape are disabled.'
})">
    Locked Dismiss
</\vibe:button>
        </vibe:preview.code>
        @php
            $layoutDemos = [
                'row' => [
                    'type' => 'warning',
                    'title' => __('docs/alert.buttons.row_title'),
                    'message' => __('docs/alert.buttons.row_msg'),
                    'buttonLayout' => 'row',
                    'confirmButton' => ['text' => 'OK'],
                ],
                'col' => [
                    'type' => 'info',
                    'title' => __('docs/alert.buttons.col_title'),
                    'message' => __('docs/alert.buttons.col_msg'),
                    'buttonLayout' => 'col',
                    'confirmButton' => ['text' => 'Action 1'],
                    'closeButton' => ['text' => 'Action 2'],
                ],
                'locked' => [
                    'type' => 'warning',
                    'closeOnOutside' => false,
                    'timeout' => false,
                    'title' => __('docs/alert.buttons.locked_title'),
                    'message' => __('docs/alert.buttons.locked_msg'),
                ],
            ];
        @endphp
        <div x-data="{ demos: {{ \Illuminate\Support\Js::from($layoutDemos) }} }" class="flex flex-wrap items-center justify-center gap-3">
            <vibe:button :x-data="false" variant="secondary" @click="vibeAlert(demos.row)">
                {{ __('docs/alert.buttons.row_btn') }}
            </vibe:button>

            <vibe:button :x-data="false" variant="secondary" @click="vibeAlert(demos.col)">
                {{ __('docs/alert.buttons.col_btn') }}
            </vibe:button>

            <vibe:button :x-data="false" variant="secondary" @click="vibeAlert(demos.locked)">
                {{ __('docs/alert.buttons.locked_btn') }}
            </vibe:button>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- 7. Interactive Animations --}}
<x-docs.ui.section
    id="animasi-alert"
    :title="__('docs/alert.animation.title')"
    :description="__('docs/alert.animation.desc')"
    divider
>
    <vibe:preview :title="__('docs/alert.animation.preview_title')">
        <vibe:preview.code>
<\vibe:button variant="destructive" @click="vibeAlert({
    type: 'error',
    animation: 'shake',
    title: '{{ __('docs/alert.animation.shake_title') }}',
    message: '{{ __('docs/alert.animation.shake_msg') }}'
})">
    {{ __('docs/alert.animation.shake_btn') }}
</\vibe:button>

<\vibe:button variant="success" @click="vibeAlert({
    type: 'success',
    animation: 'pop',
    title: '{{ __('docs/alert.animation.pop_title') }}',
    message: '{{ __('docs/alert.animation.pop_msg') }}'
})">
    {{ __('docs/alert.animation.pop_btn') }}
</\vibe:button>

<\vibe:button variant="warning" @click="vibeAlert({
    type: 'warning',
    animation: 'pulse',
    title: '{{ __('docs/alert.animation.pulse_title') }}',
    message: '{{ __('docs/alert.animation.pulse_msg') }}'
})">
    {{ __('docs/alert.animation.pulse_btn') }}
</\vibe:button>

<\vibe:button variant="info" @click="vibeAlert({
    type: 'info',
    animation: 'wobble',
    title: '{{ __('docs/alert.animation.wobble_title') }}',
    message: '{{ __('docs/alert.animation.wobble_msg') }}'
})">
    {{ __('docs/alert.animation.wobble_btn') }}
</\vibe:button>

<\vibe:button variant="secondary" @click="vibeAlert({
    type: 'success',
    animation: 'auto',
    title: '{{ __('docs/alert.animation.auto_title') }}',
    message: '{{ __('docs/alert.animation.auto_msg') }}'
})">
    {{ __('docs/alert.animation.auto_btn') }}
</\vibe:button>
        </vibe:preview.code>
        @php
            $animationDemos = [
                'shake' => [
                    'type' => 'error',
                    'animation' => 'shake',
                    'title' => __('docs/alert.animation.shake_title'),
                    'message' => __('docs/alert.animation.shake_msg'),
                ],
                'pop' => [
                    'type' => 'success',
                    'animation' => 'pop',
                    'title' => __('docs/alert.animation.pop_title'),
                    'message' => __('docs/alert.animation.pop_msg'),
                ],
                'pulse' => [
                    'type' => 'warning',
                    'animation' => 'pulse',
                    'title' => __('docs/alert.animation.pulse_title'),
                    'message' => __('docs/alert.animation.pulse_msg'),
                ],
                'wobble' => [
                    'type' => 'info',
                    'animation' => 'wobble',
                    'title' => __('docs/alert.animation.wobble_title'),
                    'message' => __('docs/alert.animation.wobble_msg'),
                ],
                'auto' => [
                    'type' => 'success',
                    'animation' => 'auto',
                    'title' => __('docs/alert.animation.auto_title'),
                    'message' => __('docs/alert.animation.auto_msg'),
                ],
            ];
        @endphp
        <div x-data="{ demos: {{ \Illuminate\Support\Js::from($animationDemos) }} }" class="flex flex-wrap items-center justify-center gap-3">
            <vibe:button :x-data="false" variant="destructive" @click="vibeAlert(demos.shake)">
                {{ __('docs/alert.animation.shake_btn') }}
            </vibe:button>

            <vibe:button :x-data="false" variant="success" @click="vibeAlert(demos.pop)">
                {{ __('docs/alert.animation.pop_btn') }}
            </vibe:button>

            <vibe:button :x-data="false" variant="warning" @click="vibeAlert(demos.pulse)">
                {{ __('docs/alert.animation.pulse_btn') }}
            </vibe:button>

            <vibe:button :x-data="false" variant="info" @click="vibeAlert(demos.wobble)">
                {{ __('docs/alert.animation.wobble_btn') }}
            </vibe:button>

            <vibe:button :x-data="false" variant="secondary" @click="vibeAlert(demos.auto)">
                {{ __('docs/alert.animation.auto_btn') }}
            </vibe:button>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- 8. Storage Persistence --}}
<x-docs.ui.section
    id="persistensi-alert"
    :title="__('docs/alert.persist.title')"
    :description="__('docs/alert.persist.desc')"
    divider
>
    <vibe:preview :title="__('docs/alert.persist.preview_title')">
        <vibe:preview.code>
<\vibe:button variant="secondary" @click="vibeAlert({
    id: 'demo-persist-alert',
    persist: true,
    type: 'info',
    title: 'Persistent Alert',
    message: 'Saved in localStorage.'
})">
    LocalStorage Persist
</\vibe:button>

<\vibe:button variant="secondary" @click="vibeAlert({
    id: 'demo-session-alert',
    persist: 'session',
    type: 'warning',
    title: 'Session Alert',
    message: 'Saved for active browser tab session.'
})">
    Session Persist
</\vibe:button>

<\vibe:button variant="secondary" @click="vibeAlert.reset('demo-persist-alert'); vibeAlert.reset('demo-session-alert')">
    Reset Stored State
</\vibe:button>
        </vibe:preview.code>
        @php
            $persistDemos = [
                'local' => [
                    'id' => 'demo-persist-alert',
                    'persist' => true,
                    'type' => 'info',
                    'timeout' => false,
                    'confirmButton' => ['text' => 'OK'],
                    'title' => __('docs/alert.persist.dialog_title'),
                    'message' => __('docs/alert.persist.dialog_msg'),
                ],
                'session' => [
                    'id' => 'demo-session-alert',
                    'persist' => 'session',
                    'type' => 'warning',
                    'timeout' => false,
                    'confirmButton' => ['text' => 'OK'],
                    'title' => __('docs/alert.persist.session_title'),
                    'message' => __('docs/alert.persist.session_msg'),
                ],
                'reset' => [
                    'type' => 'success',
                    'title' => __('docs/alert.persist.reset_title'),
                    'message' => __('docs/alert.persist.reset_msg'),
                ],
            ];
        @endphp
        <div x-data="{ demos: {{ \Illuminate\Support\Js::from($persistDemos) }} }" class="flex flex-wrap items-center justify-center gap-3">
            <vibe:button :x-data="false" variant="secondary" @click="vibeAlert(demos.local)">
                {{ __('docs/alert.persist.open_btn') }}
            </vibe:button>

            <vibe:button :x-data="false" variant="secondary" @click="vibeAlert(demos.session)">
                {{ __('docs/alert.persist.session_btn') }}
            </vibe:button>

            <vibe:button :x-data="false" variant="secondary" @click="vibeAlert.reset('demo-persist-alert'); vibeAlert.reset('demo-session-alert'); vibeAlert(demos.reset)">
                {{ __('docs/alert.persist.reset_btn') }}
            </vibe:button>
        </div>
    </vibe:preview>
</x-docs.ui.section>
