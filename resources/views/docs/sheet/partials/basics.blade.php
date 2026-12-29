{{-- Compound Drawer --}}
<x-docs.ui.section
    id="basic-usage"
    :title="__('docs/sheet.basic_usage.title')"
    :description="__('docs/sheet.basic_usage.desc')"
    divider
>
    <vibe:preview :title="__('docs/sheet.basic_usage.preview_title')">
        <vibe:preview.code>
<\vibe:button @click="$dispatch('toggle-sheet', 'demo-sheet-basic-live')" variant="primary">
    {{ __('docs/sheet.basic_usage.btn_toggle') }}
</\vibe:button>

<\vibe:sheet id="demo-sheet-basic-live" position="right" :defaultSize="340">
    <\vibe:sheet.header>
        <div class="flex items-center justify-between">
            <p class="font-semibold text-sm text-foreground">{{ __('docs/sheet.basic_usage.header_title') }}</p>
            <\vibe:sheet.close />
        </div>
    </\vibe:sheet.header>
    <\vibe:sheet.content>
        <p class="text-xs text-muted-foreground leading-relaxed">{{ __('docs/sheet.basic_usage.body_text') }}</p>
    </\vibe:sheet.content>
    <\vibe:sheet.footer class="flex justify-end gap-2">
        <\vibe:button type="button" variant="secondary" @click="close">{{ __('docs/sheet.basic_usage.footer_cancel') }}</\vibe:button>
        <\vibe:button type="button" variant="primary" @click="close">{{ __('docs/sheet.basic_usage.footer_save') }}</\vibe:button>
    </\vibe:sheet.footer>
</\vibe:sheet>
        </vibe:preview.code>

        <div class="flex justify-center">
            <vibe:button @click="$dispatch('toggle-sheet', 'demo-sheet-basic-live')" variant="primary">
                {{ __('docs/sheet.basic_usage.btn_toggle') }}
            </vibe:button>

            <vibe:sheet id="demo-sheet-basic-live" position="right" :defaultSize="340" :dismissibleButton="false">
                <vibe:sheet.header>
                    <div class="flex items-center justify-between">
                        <p class="font-semibold text-foreground text-sm">{{ __('docs/sheet.basic_usage.header_title') }}</p>
                        <vibe:sheet.close />
                    </div>
                </vibe:sheet.header>
                <vibe:sheet.content>
                    <div class="text-xs text-muted-foreground leading-relaxed">
                        {!! \App\Support\DocsText::inline(__('docs/sheet.basic_usage.body_text')) !!}
                    </div>
                </vibe:sheet.content>
                <vibe:sheet.footer class="flex justify-end gap-2">
                    <vibe:button type="button" variant="secondary" @click="close">{{ __('docs/sheet.basic_usage.footer_cancel') }}</vibe:button>
                    <vibe:button type="button" variant="primary" @click="close">{{ __('docs/sheet.basic_usage.footer_save') }}</vibe:button>
                </vibe:sheet.footer>
            </vibe:sheet>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- 4 Edge Positions --}}
<x-docs.ui.section
    id="positions"
    :title="__('docs/sheet.positions.title')"
    :description="__('docs/sheet.positions.desc')"
    divider
>
    <vibe:preview :title="__('docs/sheet.positions.preview_title')">
        <vibe:preview.code>
<\vibe:button variant="secondary" @click="$dispatch('open-sheet', 'sheet-pos-right')">Right</\vibe:button>
<\vibe:button variant="secondary" @click="$dispatch('open-sheet', 'sheet-pos-left')">Left</\vibe:button>
<\vibe:button variant="secondary" @click="$dispatch('open-sheet', 'sheet-pos-top')">Top</\vibe:button>
<\vibe:button variant="secondary" @click="$dispatch('open-sheet', 'sheet-pos-bottom')">Bottom</\vibe:button>

<\vibe:sheet id="sheet-pos-right" position="right" :defaultSize="340">
    <\vibe:sheet.header>
        <div class="flex items-center justify-between">
            <p class="font-semibold text-sm text-foreground">Right Sheet</p>
            <\vibe:sheet.close />
        </div>
    </\vibe:sheet.header>
    <\vibe:sheet.content>
        <p class="text-sm text-muted-foreground">Anchored to the right viewport edge.</p>
    </\vibe:sheet.content>
</\vibe:sheet>

<\vibe:sheet id="sheet-pos-left" position="left" :defaultSize="340">
    <\vibe:sheet.header>
        <div class="flex items-center justify-between">
            <p class="font-semibold text-sm text-foreground">Left Sheet</p>
            <\vibe:sheet.close />
        </div>
    </\vibe:sheet.header>
    <\vibe:sheet.content>
        <p class="text-sm text-muted-foreground">Anchored to the left viewport edge.</p>
    </\vibe:sheet.content>
</\vibe:sheet>

<\vibe:sheet id="sheet-pos-top" position="top" :defaultSize="220">
    <\vibe:sheet.header>
        <div class="flex items-center justify-between">
            <p class="font-semibold text-sm text-foreground">Top Sheet</p>
            <\vibe:sheet.close />
        </div>
    </\vibe:sheet.header>
    <\vibe:sheet.content>
        <p class="text-sm text-muted-foreground">Anchored to the top viewport edge.</p>
    </\vibe:sheet.content>
</\vibe:sheet>

<\vibe:sheet id="sheet-pos-bottom" position="bottom" :defaultSize="220">
    <\vibe:sheet.header>
        <div class="flex items-center justify-between">
            <p class="font-semibold text-sm text-foreground">Bottom Sheet</p>
            <\vibe:sheet.close />
        </div>
    </\vibe:sheet.header>
    <\vibe:sheet.content>
        <p class="text-sm text-muted-foreground">Anchored to the bottom viewport edge.</p>
    </\vibe:sheet.content>
</\vibe:sheet>
        </vibe:preview.code>

        <div class="w-full space-y-4">
            <div class="flex flex-wrap items-center justify-center gap-2">
                @foreach ([
                    'right' => __('docs/sheet.positions.btn_right'),
                    'left' => __('docs/sheet.positions.btn_left'),
                    'top' => __('docs/sheet.positions.btn_top'),
                    'bottom' => __('docs/sheet.positions.btn_bottom'),
                ] as $pos => $label)
                    <vibe:button variant="secondary" @click="$dispatch('open-sheet', 'sheet-pos-{{ $pos }}')">
                        {{ $label }}
                    </vibe:button>

                    <vibe:sheet
                        id="sheet-pos-{{ $pos }}"
                        position="{{ $pos }}"
                        :defaultSize="in_array($pos, ['top', 'bottom']) ? 220 : 340"
                    >
                        <vibe:sheet.header>
                            <div class="flex items-center justify-between">
                                <p class="font-semibold text-sm text-foreground">{{ __('docs/sheet.positions.sheet_title', ['pos' => $pos]) }}</p>
                                <vibe:sheet.close />
                            </div>
                        </vibe:sheet.header>
                        <vibe:sheet.content>
                            <p class="text-sm text-muted-foreground">
                                {!! \App\Support\DocsText::inline(__('docs/sheet.positions.sheet_desc', ['pos' => $pos])) !!}
                            </p>
                        </vibe:sheet.content>
                    </vibe:sheet>
                @endforeach
            </div>
            <p class="text-center text-xs text-muted-foreground">{{ __('docs/sheet.interactive.click_position_hint') }}</p>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- Sheet Sizes --}}
<x-docs.ui.section
    id="sizes"
    :title="__('docs/sheet.sizes.title')"
    :description="__('docs/sheet.sizes.desc')"
    divider
>
    <vibe:preview :title="__('docs/sheet.sizes.preview_title')">
        <vibe:preview.code>
{{-- Preset sizes: sm (300px), md (380px), lg (500px), xl (640px), 2xl (768px) --}}
<\vibe:sheet id="sheet-size-sm" size="sm">...</\vibe:sheet>
<\vibe:sheet id="sheet-size-md" size="md">...</\vibe:sheet>
<\vibe:sheet id="sheet-size-lg" size="lg">...</\vibe:sheet>
<\vibe:sheet id="sheet-size-xl" size="xl">...</\vibe:sheet>
<\vibe:sheet id="sheet-size-2xl" size="2xl">...</\vibe:sheet>

{{-- Custom pixel width / height --}}
<\vibe:sheet id="sheet-size-custom" :defaultSize="420">...</\vibe:sheet>

{{-- Full width on mobile, capped on larger screens --}}
<\vibe:sheet id="sheet-size-mobile-full" mobileSize="full" class="w-full sm:max-w-md">...</\vibe:sheet>
        </vibe:preview.code>

        <div class="w-full flex flex-wrap items-center justify-center gap-2">
            @foreach ([
                'sm' => 'sm (300px)',
                'md' => 'md (380px)',
                'lg' => 'lg (500px)',
                'xl' => 'xl (640px)',
                '2xl' => '2xl (768px)',
            ] as $preset => $label)
                <vibe:button variant="secondary" @click="$vibe.sheet('demo-sheet-size-{{ $preset }}').show()">
                    {{ $label }}
                </vibe:button>

                <vibe:sheet id="demo-sheet-size-{{ $preset }}" position="right" size="{{ $preset }}">
                    <vibe:sheet.header>
                        <p vibe:toc:ignore class="font-semibold text-sm text-foreground">{{ __('docs/sheet.sizes.sheet_title', ['size' => $label]) }}</p>
                    </vibe:sheet.header>
                    <vibe:sheet.content>
                        <p class="text-sm text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/sheet.sizes.preset_desc', ['preset' => $preset])) !!}</p>
                    </vibe:sheet.content>
                </vibe:sheet>
            @endforeach

            <vibe:button variant="secondary" @click="$vibe.sheet('demo-sheet-size-custom').show()">
                {{ __('docs/sheet.sizes.custom_btn') }}
            </vibe:button>
            <vibe:sheet id="demo-sheet-size-custom" position="right" :defaultSize="420">
                <vibe:sheet.header>
                    <p vibe:toc:ignore class="font-semibold text-sm text-foreground">{{ __('docs/sheet.sizes.custom_btn') }}</p>
                </vibe:sheet.header>
                <vibe:sheet.content>
                    <p class="text-sm text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/sheet.sizes.custom_desc')) !!}</p>
                </vibe:sheet.content>
            </vibe:sheet>

            <vibe:button variant="primary" @click="$vibe.sheet('demo-sheet-size-mobile-full').show()">
                {{ __('docs/sheet.sizes.mobile_full_btn') }}
            </vibe:button>
            <vibe:sheet id="demo-sheet-size-mobile-full" position="right" mobileSize="full" class="w-full sm:max-w-md">
                <vibe:sheet.header>
                    <p vibe:toc:ignore class="font-semibold text-sm text-foreground">{{ __('docs/sheet.sizes.mobile_full_btn') }}</p>
                </vibe:sheet.header>
                <vibe:sheet.content>
                    <p class="text-sm text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/sheet.sizes.mobile_full_desc')) !!}</p>
                </vibe:sheet.content>
            </vibe:sheet>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- Theme Variants --}}
<x-docs.ui.section
    id="variants"
    :title="__('docs/sheet.variants.title')"
    :description="__('docs/sheet.variants.desc')"
    divider
>
    <vibe:preview :title="__('docs/sheet.variants.preview_title')">
        <vibe:preview.code>
<\vibe:button variant="secondary" @click="$dispatch('open-sheet', 'sheet-var-default')">Default</\vibe:button>
<\vibe:button variant="secondary" @click="$dispatch('open-sheet', 'sheet-var-sidebar')">Sidebar</\vibe:button>
<\vibe:button variant="secondary" @click="$dispatch('open-sheet', 'sheet-var-muted')">Muted</\vibe:button>

<\vibe:sheet id="sheet-var-default" variant="default" size="sm">
    <\vibe:sheet.header>
        <p class="font-semibold text-sm text-foreground">Default Variant</p>
    </\vibe:sheet.header>
    <\vibe:sheet.content>
        <p class="text-sm text-muted-foreground">Standard card surface sheet.</p>
    </\vibe:sheet.content>
</\vibe:sheet>

<\vibe:sheet id="sheet-var-sidebar" variant="sidebar" size="sm">
    <\vibe:sheet.header>
        <p class="font-semibold text-sm text-foreground">Sidebar Variant</p>
    </\vibe:sheet.header>
    <\vibe:sheet.content>
        <p class="text-sm text-muted-foreground">Sidebar surface token sheet.</p>
    </\vibe:sheet.content>
</\vibe:sheet>

<\vibe:sheet id="sheet-var-muted" variant="muted" size="sm">
    <\vibe:sheet.header>
        <p class="font-semibold text-sm text-foreground">Muted Variant</p>
    </\vibe:sheet.header>
    <\vibe:sheet.content>
        <p class="text-sm text-muted-foreground">Subtle muted background sheet.</p>
    </\vibe:sheet.content>
</\vibe:sheet>
        </vibe:preview.code>

        <div class="flex flex-wrap items-center justify-center gap-2.5">
            @foreach ([
                'default' => __('docs/sheet.variants.btn_default'),
                'sidebar' => __('docs/sheet.variants.btn_sidebar'),
                'muted' => __('docs/sheet.variants.btn_muted'),
            ] as $v => $label)
                <vibe:button variant="secondary" @click="$dispatch('open-sheet', 'sheet-var-{{ $v }}')">
                    {{ $label }}
                </vibe:button>

                <vibe:sheet id="sheet-var-{{ $v }}" variant="{{ $v }}" size="sm">
                    <vibe:sheet.header>
                        <p class="font-semibold text-sm text-foreground">{{ __('docs/sheet.variants.sheet_title', ['variant' => $v]) }}</p>
                    </vibe:sheet.header>
                    <vibe:sheet.content>
                        <p class="text-sm text-muted-foreground">
                            {!! \App\Support\DocsText::inline(__('docs/sheet.variants.sheet_desc', ['variant' => $v])) !!}
                        </p>
                    </vibe:sheet.content>
                </vibe:sheet>
            @endforeach
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- Interactive Resizable --}}
<x-docs.ui.section
    id="resizable"
    :title="__('docs/sheet.resizable.title')"
    :description="__('docs/sheet.resizable.desc')"
    divider
>
    <vibe:preview :title="__('docs/sheet.resizable.preview_title')">
        <vibe:preview.code>
<\vibe:button variant="secondary" @click="$dispatch('open-sheet', 'demo-sheet-resizable')">
    Open Resizable Drawer
</\vibe:button>

<\vibe:sheet
    id="demo-sheet-resizable"
    position="left"
    variant="sidebar"
    :resizable="true"
    :defaultSize="280"
    :minSize="180"
    :maxSize="480"
>
    <x-slot:resizeHandle>
        <span class="flex h-8 w-3.5 items-center justify-center rounded-full border border-border bg-card shadow-xs text-muted-foreground group-hover/resizer:text-foreground transition-colors">
            <svg class="size-3" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <circle cx="9" cy="6" r="1.5" /><circle cx="15" cy="6" r="1.5" />
                <circle cx="9" cy="12" r="1.5" /><circle cx="15" cy="12" r="1.5" />
                <circle cx="9" cy="18" r="1.5" /><circle cx="15" cy="18" r="1.5" />
            </svg>
        </span>
    </x-slot:resizeHandle>
    <\vibe:sheet.header>
        <p class="font-semibold text-sm">Resizable Navigation</p>
    </\vibe:sheet.header>
    <\vibe:sheet.content class="space-y-2">
        <p class="text-xs text-muted-foreground leading-relaxed">Drag the handle on the right edge to resize between 180px and 480px.</p>
        <p class="text-xs text-muted-foreground/80">Double-click the handle to reset.</p>
    </\vibe:sheet.content>
</\vibe:sheet>
        </vibe:preview.code>

        <div class="flex justify-center">
            <vibe:button variant="secondary" @click="$dispatch('open-sheet', 'demo-sheet-resizable-live')">
                {{ __('docs/sheet.resizable.btn_open') }}
            </vibe:button>

            <vibe:sheet
                id="demo-sheet-resizable-live"
                position="left"
                variant="sidebar"
                :resizable="true"
                :defaultSize="280"
                :minSize="180"
                :maxSize="480"
            >
                <x-slot:resizeHandle>
                    <span class="flex h-8 w-3.5 items-center justify-center rounded-full border border-border bg-card shadow-xs text-muted-foreground group-hover/resizer:text-foreground transition-colors">
                        <svg class="size-3" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <circle cx="9" cy="6" r="1.5" /><circle cx="15" cy="6" r="1.5" />
                            <circle cx="9" cy="12" r="1.5" /><circle cx="15" cy="12" r="1.5" />
                            <circle cx="9" cy="18" r="1.5" /><circle cx="15" cy="18" r="1.5" />
                        </svg>
                    </span>
                </x-slot:resizeHandle>
                <vibe:sheet.header>
                    <p class="font-semibold text-sm">{{ __('docs/sheet.resizable.sheet_title') }}</p>
                </vibe:sheet.header>
                <vibe:sheet.content class="space-y-2">
                    <p class="text-xs text-muted-foreground leading-relaxed">{{ __('docs/sheet.resizable.sheet_desc') }}</p>
                    <p class="text-xs text-muted-foreground/80">{{ __('docs/sheet.resizable.hint') }}</p>
                </vibe:sheet.content>
            </vibe:sheet>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- Mobile Bottom Sheet --}}
<x-docs.ui.section
    id="bottom-sheet"
    :title="__('docs/sheet.bottom_sheet.title')"
    :description="__('docs/sheet.bottom_sheet.desc')"
    divider
>
    <vibe:preview :title="__('docs/sheet.bottom_sheet.preview_title')">
        <vibe:preview.code>
<\vibe:button variant="secondary" @click="$dispatch('toggle-sheet', 'demo-mobile-sheet')">
    Open Bottom Sheet
</\vibe:button>

<\vibe:sheet
    id="demo-mobile-sheet"
    position="bottom"
    behavior="collapsible"
    :resizable="true"
    :defaultSize="280"
    :minSize="160"
    :maxSize="420"
    :dismissibleButton="false"
    class="rounded-t-3xl border-t border-x border-border shadow-2xl bg-card"
>
    <\vibe:sheet.handle class="mt-1.5" />

    <\vibe:sheet.header class="px-5 py-2 flex items-center justify-between border-b-0">
        <div class="space-y-0.5">
            <p class="font-bold text-xs text-foreground">Quick Actions</p>
            <p class="text-[10px] text-muted-foreground">Drag down to dismiss or pick an action.</p>
        </div>
        <\vibe:sheet.close />
    </\vibe:sheet.header>

    <\vibe:sheet.content class="px-4 py-1 space-y-1">
        <\vibe:button variant="ghost" class="w-full justify-start gap-2.5 text-xs">Share</\vibe:button>
        <\vibe:button variant="ghost" class="w-full justify-start gap-2.5 text-xs">Download</\vibe:button>
        <\vibe:button variant="ghost" class="w-full justify-start gap-2.5 text-xs">Bookmark</\vibe:button>
        <\vibe:button variant="ghost" class="w-full justify-start gap-2.5 text-xs text-destructive hover:bg-destructive/10">Delete</\vibe:button>
    </\vibe:sheet.content>

    <\vibe:sheet.footer class="px-5 py-3 flex justify-center">
        <\vibe:button type="button" variant="secondary" class="w-full rounded-full" @click="close">
            Cancel
        </\vibe:button>
    </\vibe:sheet.footer>
</\vibe:sheet>
        </vibe:preview.code>

        <div class="flex flex-wrap items-center justify-center gap-2.5">
            <vibe:button variant="secondary" @click="$dispatch('toggle-sheet', 'demo-mobile-sheet-live')">
                {{ __('docs/sheet.bottom_sheet.btn_toggle') }}
            </vibe:button>
            <vibe:button variant="primary" @click="$vibe.sheet('demo-bottom-tall').show()">
                {{ __('docs/sheet.bottom_sheet_extra.open_tall_btn') }}
            </vibe:button>

            <vibe:sheet id="demo-bottom-tall" position="bottom" :defaultSize="460" :maxSize="700" mobileSize="full" class="rounded-t-3xl border-t border-x border-border shadow-2xl bg-card">
                <vibe:sheet.header class="px-5 py-3 flex items-center justify-between">
                    <p vibe:toc:ignore class="font-semibold text-sm text-foreground">{{ __('docs/sheet.bottom_sheet_extra.tall_title') }}</p>
                    <vibe:sheet.close />
                </vibe:sheet.header>
                <vibe:sheet.content class="px-5 py-4">
                    <p class="text-sm text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/sheet.bottom_sheet_extra.tall_desc')) !!}</p>
                </vibe:sheet.content>
            </vibe:sheet>

            <vibe:sheet
                id="demo-mobile-sheet-live"
                position="bottom"
                behavior="collapsible"
                :resizable="true"
                :defaultSize="280"
                :minSize="160"
                :maxSize="420"
                :dismissibleButton="false"
                class="rounded-t-3xl border-t border-x border-border shadow-2xl bg-card"
            >
                <vibe:sheet.handle class="mt-1.5" />

                <vibe:sheet.header class="px-5 py-2 flex items-center justify-between border-b-0">
                    <div class="space-y-0.5">
                        <p class="font-bold text-xs text-foreground">{{ __('docs/sheet.bottom_sheet.sheet_title') }}</p>
                        <p class="text-[10px] text-muted-foreground">{{ __('docs/sheet.bottom_sheet.sheet_desc') }}</p>
                    </div>
                    <vibe:sheet.close />
                </vibe:sheet.header>

                <vibe:sheet.content class="px-4 py-1 space-y-1">
                    <vibe:button variant="ghost" class="w-full justify-start gap-2.5 text-xs">{{ __('docs/sheet.bottom_sheet.item_share') }}</vibe:button>
                    <vibe:button variant="ghost" class="w-full justify-start gap-2.5 text-xs">{{ __('docs/sheet.bottom_sheet.item_download') }}</vibe:button>
                    <vibe:button variant="ghost" class="w-full justify-start gap-2.5 text-xs">{{ __('docs/sheet.bottom_sheet.item_bookmark') }}</vibe:button>
                    <vibe:button variant="ghost" class="w-full justify-start gap-2.5 text-xs text-destructive hover:bg-destructive/10">{{ __('docs/sheet.bottom_sheet.item_delete') }}</vibe:button>
                </vibe:sheet.content>

                <vibe:sheet.footer class="px-5 py-3 flex justify-center">
                    <vibe:button type="button" variant="secondary" class="w-full rounded-full" @click="close">
                        {{ __('docs/sheet.bottom_sheet.btn_cancel') }}
                    </vibe:button>
                </vibe:sheet.footer>
            </vibe:sheet>
        </div>
    </vibe:preview>
</x-docs.ui.section>
