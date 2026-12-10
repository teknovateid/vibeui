{{-- 3. Backdrop Blur, No-Blur & Ambient Glow --}}
<x-docs.ui.section
    id="background-blur"
    :title="__('docs/alert.blur.title')"
    :description="__('docs/alert.blur.desc')"
    divider
>
    <div class="space-y-4">
        <vibe:preview :title="__('docs/alert.blur.preview_title')">
            <vibe:preview.code>
{{-- 1. Blurred Center Alert (triggers ambient glow + frosted backdrop) --}}
vibeAlert({
    type: 'error',
    blur: 'lg',
    title: '{{ __('docs/alert.blur.blur_center_title') }}',
    message: '{{ __('docs/alert.blur.blur_center_msg') }}'
});

{{-- 2. Without Blur (disables backdrop blur, ambient glow, and default scrim) --}}
vibeAlert({
    type: 'info',
    blur: false,
    title: '{{ __('docs/alert.blur.no_blur_title') }}',
    message: '{{ __('docs/alert.blur.no_blur_msg') }}'
});

{{-- 3. Dimmed Scrim Without Blur --}}
vibeAlert({
    type: 'warning',
    blur: 'none',
    blocking: true,
    title: '{{ __('docs/alert.blur.no_blur_blocking_title') }}',
    message: '{{ __('docs/alert.blur.no_blur_blocking_msg') }}'
});

{{-- 4. Non-Centered Blurred Alert (border + minimal ambient only) --}}
vibeAlert({
    type: 'success',
    position: 'top-right',
    blur: 'md',
    title: '{{ __('docs/alert.blur.corner_blur_title') }}',
    message: '{{ __('docs/alert.blur.corner_blur_msg') }}'
});
            </vibe:preview.code>
            @php
                $blurDemos = [
                    'blurCenter' => [
                        'type' => 'error',
                        'blur' => 'lg',
                        'title' => __('docs/alert.blur.blur_center_title'),
                        'message' => __('docs/alert.blur.blur_center_msg'),
                    ],
                    'noBlur' => [
                        'type' => 'info',
                        'blur' => false,
                        'title' => __('docs/alert.blur.no_blur_title'),
                        'message' => __('docs/alert.blur.no_blur_msg'),
                    ],
                    'noBlurBlocking' => [
                        'type' => 'warning',
                        'blur' => 'none',
                        'blocking' => true,
                        'title' => __('docs/alert.blur.no_blur_blocking_title'),
                        'message' => __('docs/alert.blur.no_blur_blocking_msg'),
                    ],
                    'cornerBlur' => [
                        'type' => 'success',
                        'position' => 'top-right',
                        'blur' => 'md',
                        'title' => __('docs/alert.blur.corner_blur_title'),
                        'message' => __('docs/alert.blur.corner_blur_msg'),
                    ],
                ];
            @endphp
            <div x-data="{ demos: {{ \Illuminate\Support\Js::from($blurDemos) }} }" class="flex flex-wrap items-center justify-center gap-3">
                <vibe:button :x-data="false" variant="destructive" @click="vibeAlert(demos.blurCenter)">
                    {{ __('docs/alert.blur.blur_center_btn') }}
                </vibe:button>

                <vibe:button :x-data="false" variant="secondary" @click="vibeAlert(demos.noBlur)">
                    {{ __('docs/alert.blur.no_blur_btn') }}
                </vibe:button>

                <vibe:button :x-data="false" variant="secondary" @click="vibeAlert(demos.noBlurBlocking)">
                    {{ __('docs/alert.blur.no_blur_blocking_btn') }}
                </vibe:button>

                <vibe:button :x-data="false" variant="secondary" @click="vibeAlert(demos.cornerBlur)">
                    {{ __('docs/alert.blur.corner_blur_btn') }}
                </vibe:button>
            </div>
        </vibe:preview>

        <vibe:card.alert variant="info">
            {!! \App\Support\DocsText::inline(__('docs/alert.blur.note')) !!}
        </vibe:card.alert>
    </div>
</x-docs.ui.section>

{{-- 4. Audio, Without Sound & Auto-Dismiss --}}
<x-docs.ui.section
    id="audio-dan-durasi"
    :title="__('docs/alert.sound_timeout.title')"
    :description="__('docs/alert.sound_timeout.desc')"
    divider
>
    <div class="space-y-4">
        <vibe:preview :title="__('docs/alert.sound_timeout.preview_title')">
            <vibe:preview.code>
{{-- 1. Built-in Web Audio preset ('chime', 'pop', 'beep') --}}
vibeAlert({
    type: 'success',
    sound: 'chime',
    title: '{{ __('docs/alert.sound_timeout.preset_title') }}',
    message: '{{ __('docs/alert.sound_timeout.preset_msg') }}'
});

{{-- 2. Custom audio URL / asset path --}}
vibeAlert({
    type: 'info',
    sound: '{{ asset('vibe/sounds/mixkit-software-interface-remove-2576.wav') }}',
    title: '{{ __('docs/alert.sound_timeout.custom_url_title') }}',
    message: '{{ __('docs/alert.sound_timeout.custom_url_msg') }}'
});

{{-- 3. Without Sound (silenced per alert via false, null, or 'none') --}}
vibeAlert({
    type: 'success',
    sound: false,
    title: '{{ __('docs/alert.sound_timeout.muted_title') }}',
    message: '{{ __('docs/alert.sound_timeout.muted_msg') }}'
});

{{-- 4. Sticky alert (disable auto-dismiss) --}}
vibeAlert({
    type: 'warning',
    timeout: false,
    title: '{{ __('docs/alert.sound_timeout.sticky_title') }}',
    message: '{{ __('docs/alert.sound_timeout.sticky_msg') }}'
});
            </vibe:preview.code>
            @php
                $audioDemos = [
                    'preset' => [
                        'type' => 'success',
                        'sound' => 'chime',
                        'title' => __('docs/alert.sound_timeout.preset_title'),
                        'message' => __('docs/alert.sound_timeout.preset_msg'),
                    ],
                    'customUrl' => [
                        'type' => 'info',
                        'sound' => asset('vibe/sounds/mixkit-software-interface-remove-2576.wav'),
                        'title' => __('docs/alert.sound_timeout.custom_url_title'),
                        'message' => __('docs/alert.sound_timeout.custom_url_msg'),
                    ],
                    'muted' => [
                        'type' => 'success',
                        'sound' => false,
                        'title' => __('docs/alert.sound_timeout.muted_title'),
                        'message' => __('docs/alert.sound_timeout.muted_msg'),
                    ],
                    'sticky' => [
                        'type' => 'warning',
                        'timeout' => false,
                        'title' => __('docs/alert.sound_timeout.sticky_title'),
                        'message' => __('docs/alert.sound_timeout.sticky_msg'),
                    ],
                ];
            @endphp
            <div x-data="{ demos: {{ \Illuminate\Support\Js::from($audioDemos) }} }" class="flex flex-wrap items-center justify-center gap-3">
                <vibe:button :x-data="false" variant="secondary" @click="vibeAlert(demos.preset)">
                    <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5" />
                        <path d="M15.54 8.46a5 5 0 0 1 0 7.07" />
                        <path d="M19.07 4.93a10 10 0 0 1 0 14.14" />
                    </svg>
                    {{ __('docs/alert.sound_timeout.preset_btn') }}
                </vibe:button>

                <vibe:button :x-data="false" variant="secondary" @click="vibeAlert(demos.customUrl)">
                    {{ __('docs/alert.sound_timeout.custom_url_btn') }}
                </vibe:button>

                <vibe:button :x-data="false" variant="secondary" @click="vibeAlert(demos.muted)">
                    <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5" />
                        <line x1="22" y1="9" x2="16" y2="15" />
                        <line x1="16" y1="9" x2="22" y2="15" />
                    </svg>
                    {{ __('docs/alert.sound_timeout.muted_btn') }}
                </vibe:button>

                <vibe:button :x-data="false" variant="secondary" @click="vibeAlert(demos.sticky)">
                    {{ __('docs/alert.sound_timeout.sticky_btn') }}
                </vibe:button>
            </div>
        </vibe:preview>

        <vibe:card.alert variant="info">
            {!! \App\Support\DocsText::inline(__('docs/alert.sound_timeout.note')) !!}
        </vibe:card.alert>
    </div>
</x-docs.ui.section>

{{-- 5. Positions, Alignment & Custom Icon --}}
<x-docs.ui.section
    id="pilihan-posisi"
    :title="__('docs/alert.positions.title')"
    :description="__('docs/alert.positions.desc')"
    divider
>
    <vibe:preview :title="__('docs/alert.positions.preview_title')">
        <vibe:preview.code>
{{-- 7 Screen Anchors --}}
vibeAlert({ position: 'top-right', type: 'info', message: '{{ __('docs/alert.positions.demo_msg', ['position' => 'top-right']) }}' });
vibeAlert({ position: 'center', type: 'info', message: '{{ __('docs/alert.positions.demo_msg', ['position' => 'center']) }}' });
vibeAlert({ position: 'bottom-right', type: 'info', message: '{{ __('docs/alert.positions.demo_msg', ['position' => 'bottom-right']) }}' });

{{-- Body Alignment & Custom Bare Colored Icon --}}
vibeAlert({
    type: 'success',
    align: 'start',
    icon: '<svg class="size-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09Z"/><path stroke-linecap="round" stroke-linejoin="round" d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2Z"/></svg>',
    title: '{{ __('docs/alert.positions.custom_icon_title') }}',
    message: '{{ __('docs/alert.positions.custom_icon_msg') }}'
});
        </vibe:preview.code>
        @php
            $positionAnchorItems = ['top-left' => 'top_left', 'top-center' => 'top_center', 'top-right' => 'top_right', 'center' => 'center', 'bottom-left' => 'bottom_left', 'bottom-center' => 'bottom_center', 'bottom-right' => 'bottom_right'];
            $positionDemos = [];
            foreach ($positionAnchorItems as $pos => $key) {
                $positionDemos[$pos] = [
                    'position' => $pos,
                    'type' => 'info',
                    'title' => __('docs/alert.positions.demo_title'),
                    'message' => __('docs/alert.positions.demo_msg', ['position' => $pos === 'center' ? 'Center' : $pos]),
                ];
            }
            $alignDemos = [
                'start' => [
                    'type' => 'info',
                    'align' => 'start',
                    'title' => __('docs/alert.positions.align_start_title'),
                    'message' => __('docs/alert.positions.align_start_msg'),
                ],
                'end' => [
                    'type' => 'info',
                    'align' => 'end',
                    'title' => __('docs/alert.positions.align_end_title'),
                    'message' => __('docs/alert.positions.align_end_msg'),
                ],
                'customIcon' => [
                    'type' => 'success',
                    'icon' => '<svg class="size-9" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09Z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2Z"/><path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"/><path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"/></svg>',
                    'title' => __('docs/alert.positions.custom_icon_title'),
                    'message' => __('docs/alert.positions.custom_icon_msg'),
                ],
            ];
        @endphp
        <div x-data="{ positions: {{ \Illuminate\Support\Js::from($positionDemos) }}, aligns: {{ \Illuminate\Support\Js::from($alignDemos) }} }" class="w-full max-w-xl space-y-6">
            <div class="space-y-3">
                <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                    {{ __('docs/alert.positions.positions_label') }}
                </p>
                <div class="max-w-md mx-auto grid grid-cols-3 gap-2">
                    @foreach ($positionAnchorItems as $pos => $key)
                        @if ($pos === 'center')
                            <div></div>
                            <vibe:button :x-data="false" variant="primary" @click="vibeAlert(positions['center'])">
                                {{ __('docs/alert.positions.items.center') }}
                            </vibe:button>
                            <div></div>
                        @else
                            <vibe:button :x-data="false" variant="secondary" @click="vibeAlert(positions['{{ $pos }}'])">
                                {{ __('docs/alert.positions.items.' . $key) }}
                            </vibe:button>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="border-t border-border/60 pt-5 space-y-3">
                <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                    {{ __('docs/alert.positions.align_icon_label') }}
                </p>
                <div class="flex flex-wrap items-center justify-center gap-3">
                    <vibe:button :x-data="false" variant="secondary" @click="vibeAlert(aligns.start)">
                        {{ __('docs/alert.positions.align_start_btn') }}
                    </vibe:button>

                    <vibe:button :x-data="false" variant="secondary" @click="vibeAlert(aligns.end)">
                        {{ __('docs/alert.positions.align_end_btn') }}
                    </vibe:button>

                    <vibe:button :x-data="false" variant="secondary" @click="vibeAlert(aligns.customIcon)">
                        {{ __('docs/alert.positions.custom_icon_btn') }}
                    </vibe:button>
                </div>
            </div>
        </div>
    </vibe:preview>
</x-docs.ui.section>
