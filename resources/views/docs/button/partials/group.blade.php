{{-- 6. Button Group (<vibe:button.group>) --}}
<x-docs.ui.section
    id="button-group"
    :title="__('docs/button.button_group.title')"
    :description="__('docs/button.button_group.desc')"
    divider
>
    <div class="space-y-6">
        <vibe:preview :title="__('docs/button.button_group.preview_horizontal_title')">
            <vibe:preview.code>
{{-- 1. Attached Segmented Group --}}
<\vibe:button.group :attached="true">
    <\vibe:button variant="default">{{ __('docs/button.button_group.segmented.daily') }}</\vibe:button>
    <\vibe:button variant="default">{{ __('docs/button.button_group.segmented.weekly') }}</\vibe:button>
    <\vibe:button variant="primary">{{ __('docs/button.button_group.segmented.monthly') }}</\vibe:button>
    <\vibe:button variant="default">{{ __('docs/button.button_group.segmented.yearly') }}</\vibe:button>
</\vibe:button.group>

{{-- 2. Native Container Track --}}
<\vibe:button.group size="md">
    <\vibe:button variant="secondary">{{ __('docs/button.button_group.padded_active') }}</\vibe:button>
    <\vibe:button variant="ghost">{{ __('docs/button.button_group.padded_pending') }}</\vibe:button>
    <\vibe:button variant="ghost">{{ __('docs/button.button_group.padded_completed') }}</\vibe:button>
</\vibe:button.group>

{{-- 3. Pill Groups (rounded-full) --}}
<\vibe:button.group size="md" class="rounded-full">
    <\vibe:button variant="primary">{{ __('docs/button.button_group.padded_active') }}</\vibe:button>
    <\vibe:button variant="ghost">{{ __('docs/button.button_group.padded_pending') }}</\vibe:button>
    <\vibe:button variant="ghost">{{ __('docs/button.button_group.padded_completed') }}</\vibe:button>
</\vibe:button.group>

<\vibe:button.group :attached="true" class="rounded-full">
    <\vibe:button variant="secondary">{{ __('docs/button.button_group.segmented.daily') }}</\vibe:button>
    <\vibe:button variant="secondary">{{ __('docs/button.button_group.segmented.weekly') }}</\vibe:button>
    <\vibe:button variant="secondary">{{ __('docs/button.button_group.segmented.monthly') }}</\vibe:button>
</\vibe:button.group>
            </vibe:preview.code>
            <div class="w-full max-w-2xl flex flex-col items-center gap-6">
                <div class="flex flex-col items-center gap-2">
                    <span class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">{{ __('docs/button.button_group.attached_label') }}</span>
                    <vibe:button.group :attached="true">
                        <vibe:button variant="default">{{ __('docs/button.button_group.segmented.daily') }}</vibe:button>
                        <vibe:button variant="default">{{ __('docs/button.button_group.segmented.weekly') }}</vibe:button>
                        <vibe:button variant="primary">{{ __('docs/button.button_group.segmented.monthly') }}</vibe:button>
                        <vibe:button variant="default">{{ __('docs/button.button_group.segmented.yearly') }}</vibe:button>
                    </vibe:button.group>
                </div>

                <div class="flex flex-col items-center gap-2">
                    <span class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">{{ __('docs/button.button_group.track_label') }}</span>
                    <vibe:button.group size="md">
                        <vibe:button variant="secondary">{{ __('docs/button.button_group.padded_active') }}</vibe:button>
                        <vibe:button variant="ghost">{{ __('docs/button.button_group.padded_pending') }}</vibe:button>
                        <vibe:button variant="ghost">{{ __('docs/button.button_group.padded_completed') }}</vibe:button>
                    </vibe:button.group>
                </div>

                <div class="flex flex-col items-center gap-2">
                    <span class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">{{ __('docs/button.button_group.pill_label') }}</span>
                    <div class="flex flex-wrap items-center justify-center gap-4">
                        <vibe:button.group size="md" class="rounded-full">
                            <vibe:button variant="primary">{{ __('docs/button.button_group.padded_active') }}</vibe:button>
                            <vibe:button variant="ghost">{{ __('docs/button.button_group.padded_pending') }}</vibe:button>
                            <vibe:button variant="ghost">{{ __('docs/button.button_group.padded_completed') }}</vibe:button>
                        </vibe:button.group>

                        <vibe:button.group :attached="true" class="rounded-full">
                            <vibe:button variant="secondary">{{ __('docs/button.button_group.segmented.daily') }}</vibe:button>
                            <vibe:button variant="secondary">{{ __('docs/button.button_group.segmented.weekly') }}</vibe:button>
                            <vibe:button variant="secondary">{{ __('docs/button.button_group.segmented.monthly') }}</vibe:button>
                        </vibe:button.group>
                    </div>
                </div>
            </div>
        </vibe:preview>

        <vibe:preview :title="__('docs/button.button_group.preview_layouts_title')">
            <vibe:preview.code>
{{-- 1. Split Button --}}
<\vibe:button.group :attached="true">
    <\vibe:button variant="primary">{{ __('docs/button.button_group.split.save') }}</\vibe:button>
    <\vibe:button variant="primary" size="icon-md" aria-label="{{ __('docs/button.button_group.more_options') }}">
        <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
    </\vibe:button>
</\vibe:button.group>

{{-- 2. Vertical Group --}}
<\vibe:button.group :attached="true" orientation="vertical" class="w-48">
    <\vibe:button variant="default" class="w-full justify-start">{{ __('docs/button.button_group.vertical.overview') }}</\vibe:button>
    <\vibe:button variant="default" class="w-full justify-start">{{ __('docs/button.button_group.vertical.analytics') }}</\vibe:button>
    <\vibe:button variant="default" class="w-full justify-start">{{ __('docs/button.button_group.vertical.reports') }}</\vibe:button>
</\vibe:button.group>
            </vibe:preview.code>
            <div class="flex flex-wrap items-start justify-center gap-10">
                <div class="flex flex-col items-center gap-2">
                    <span class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">{{ __('docs/button.button_group.split_label') }}</span>
                    <vibe:button.group :attached="true">
                        <vibe:button variant="primary">
                            <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                            </svg>
                            {{ __('docs/button.button_group.split.save') }}
                        </vibe:button>
                        <vibe:button variant="primary" size="icon-md" :aria-label="__('docs/button.button_group.more_options')">
                            <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </vibe:button>
                    </vibe:button.group>
                </div>

                <div class="flex flex-col items-center gap-2">
                    <span class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">{{ __('docs/button.button_group.vertical_label') }}</span>
                    <vibe:button.group :attached="true" orientation="vertical" class="w-48">
                        <vibe:button variant="default" class="w-full justify-start">{{ __('docs/button.button_group.vertical.overview') }}</vibe:button>
                        <vibe:button variant="default" class="w-full justify-start">{{ __('docs/button.button_group.vertical.analytics') }}</vibe:button>
                        <vibe:button variant="default" class="w-full justify-start">{{ __('docs/button.button_group.vertical.reports') }}</vibe:button>
                    </vibe:button.group>
                </div>
            </div>
        </vibe:preview>

        <div class="space-y-3">
            <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/button.execution_modes_title') }}</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <vibe:card class="space-y-2.5">
                    <span class="font-bold text-xs text-foreground font-mono block">{{ __('docs/button.button_group.mode_1_title') }}</span>
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/button.button_group.mode_1_desc')) !!}</p>
                    <vibe:highlight language="blade" :header="false">
<\vibe:button.group :attached="true">
    <\vibe:button variant="default">{{ __('docs/button.button_group.segmented.daily') }}</\vibe:button>
    <\vibe:button variant="primary">{{ __('docs/button.button_group.segmented.monthly') }}</\vibe:button>
</\vibe:button.group>
                    </vibe:highlight>
                </vibe:card>

                <vibe:card class="space-y-2.5">
                    <span class="font-bold text-xs text-foreground font-mono block">{{ __('docs/button.button_group.mode_2_title') }}</span>
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/button.button_group.mode_2_desc')) !!}</p>
                    <vibe:highlight language="blade" :header="false">
<\vibe:button.group variant="surface" size="md">
    <\vibe:button variant="secondary">{{ __('docs/button.button_group.padded_active') }}</\vibe:button>
    <\vibe:button variant="ghost">{{ __('docs/button.button_group.padded_pending') }}</\vibe:button>
</\vibe:button.group>
                    </vibe:highlight>
                </vibe:card>

                <vibe:card class="space-y-2.5">
                    <span class="font-bold text-xs text-foreground font-mono block">{{ __('docs/button.button_group.mode_3_title') }}</span>
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/button.button_group.mode_3_desc')) !!}</p>
                    <vibe:highlight language="blade" :header="false">
<\vibe:button.group
    :attached="true"
    class="rounded-full"
>
    <\vibe:button variant="secondary">{{ __('docs/button.button_group.segmented.daily') }}</\vibe:button>
    <\vibe:button variant="secondary">{{ __('docs/button.button_group.segmented.weekly') }}</\vibe:button>
</\vibe:button.group>
                    </vibe:highlight>
                </vibe:card>

                <vibe:card class="space-y-2.5">
                    <span class="font-bold text-xs text-foreground font-mono block">{{ __('docs/button.button_group.mode_4_title') }}</span>
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/button.button_group.mode_4_desc')) !!}</p>
                    <vibe:highlight language="blade" :header="false">
<\vibe:button.group
    orientation="vertical"
    :attached="true"
    class="w-48"
>
    <\vibe:button variant="default">{{ __('docs/button.button_group.vertical.overview') }}</\vibe:button>
    <\vibe:button variant="default">{{ __('docs/button.button_group.vertical.reports') }}</\vibe:button>
</\vibe:button.group>
                    </vibe:highlight>
                </vibe:card>
            </div>
        </div>
    </div>
</x-docs.ui.section>
