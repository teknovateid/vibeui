{{-- Compound Drawer --}}
<x-docs.ui.section
    id="basic-usage"
    :title="__('docs/sheet.basic_usage.title')"
    :description="__('docs/sheet.basic_usage.desc')"
    divider
>
    <vibe:preview :title="__('docs/sheet.basic_usage.preview_title')">
        <vibe:preview.code>
<\vibe:button @click="$dispatch('toggle-sheet', 'demo-sheet-basic')" variant="primary">
    {{ __('docs/sheet.basic_usage.btn_toggle') }}
</\vibe:button>

<\vibe:sheet id="demo-sheet-basic" position="right" layout="relative" :defaultSize="340" defaultState="expanded">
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

        <div class="w-full h-80 border border-border rounded-xl overflow-hidden flex bg-background">
            <div class="flex-1 p-6 flex flex-col justify-between bg-muted/10">
                <div class="space-y-2">
                    <vibe:button @click="$dispatch('toggle-sheet', 'demo-sheet-basic-live')" variant="primary">
                        {{ __('docs/sheet.basic_usage.btn_toggle') }}
                    </vibe:button>
                    <p class="text-xs text-muted-foreground">{{ __('docs/sheet.interactive.main_content_flexible') }}</p>
                </div>
                <div class="text-xs text-muted-foreground/70">{{ __('docs/sheet.interactive.form_placeholder') }}</div>
            </div>

            <vibe:sheet id="demo-sheet-basic-live" position="right" layout="relative" :defaultSize="320" defaultState="expanded">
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
<\vibe:button variant="secondary" @click="$dispatch('toggle-sheet', 'sheet-pos-right')">Right</\vibe:button>
<\vibe:button variant="secondary" @click="$dispatch('toggle-sheet', 'sheet-pos-left')">Left</\vibe:button>
<\vibe:button variant="secondary" @click="$dispatch('toggle-sheet', 'sheet-pos-top')">Top</\vibe:button>
<\vibe:button variant="secondary" @click="$dispatch('toggle-sheet', 'sheet-pos-bottom')">Bottom</\vibe:button>

<\vibe:sheet id="sheet-pos-right" position="right" size="sm">...</\vibe:sheet>
<\vibe:sheet id="sheet-pos-left" position="left" size="sm">...</\vibe:sheet>
<\vibe:sheet id="sheet-pos-top" position="top" :defaultSize="220">...</\vibe:sheet>
<\vibe:sheet id="sheet-pos-bottom" position="bottom" :defaultSize="240">...</\vibe:sheet>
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

{{-- Theme Variants --}}
<x-docs.ui.section
    id="variants"
    :title="__('docs/sheet.variants.title')"
    :description="__('docs/sheet.variants.desc')"
    divider
>
    <vibe:preview :title="__('docs/sheet.variants.preview_title')">
        <vibe:preview.code>
<\vibe:sheet variant="default">...</\vibe:sheet>
<\vibe:sheet variant="sidebar">...</\vibe:sheet>
<\vibe:sheet variant="muted">...</\vibe:sheet>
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
<\vibe:sheet
    id="demo-sheet-resizable"
    position="left"
    layout="relative"
    :resizable="true"
    :defaultSize="260"
    :minSize="180"
    :maxSize="420"
>
    <x-slot:resizeHandle>
        <span class="flex h-8 w-3.5 items-center justify-center rounded-full border border-border bg-card shadow-xs text-muted-foreground group-hover/resizer:text-foreground">
            <svg class="size-3" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <circle cx="9" cy="6" r="1.5" /><circle cx="15" cy="6" r="1.5" />
                <circle cx="9" cy="12" r="1.5" /><circle cx="15" cy="12" r="1.5" />
                <circle cx="9" cy="18" r="1.5" /><circle cx="15" cy="18" r="1.5" />
            </svg>
        </span>
    </x-slot:resizeHandle>
    ...
</\vibe:sheet>
        </vibe:preview.code>

        <div class="w-full h-72 border border-border rounded-xl overflow-hidden flex bg-background">
            <vibe:sheet
                id="demo-sheet-resizable-live"
                position="left"
                layout="relative"
                variant="sidebar"
                :resizable="true"
                :defaultSize="250"
                :minSize="170"
                :maxSize="420"
                defaultState="expanded"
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
                <vibe:sheet.content>
                    <p class="text-xs text-muted-foreground leading-relaxed">{{ __('docs/sheet.resizable.sheet_desc') }}</p>
                </vibe:sheet.content>
            </vibe:sheet>

            <div class="flex-1 p-6 flex flex-col justify-center items-center text-center bg-muted/10">
                <p class="text-xs text-muted-foreground max-w-xs">{{ __('docs/sheet.resizable.hint') }}</p>
            </div>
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
<\vibe:sheet
    id="demo-mobile-sheet"
    position="bottom"
    layout="absolute"
    :resizable="true"
    :defaultSize="260"
    :minSize="140"
    :maxSize="390"
    class="rounded-t-3xl border-t border-x border-border shadow-2xl bg-card"
>
    <\vibe:sheet.handle class="mt-1.5" />
    ...
</\vibe:sheet>
        </vibe:preview.code>

        <div class="w-full space-y-4">
            <div class="flex justify-center">
                <vibe:button variant="secondary" @click="$dispatch('toggle-sheet', 'demo-mobile-sheet-live')">
                    {{ __('docs/sheet.bottom_sheet.btn_toggle') }}
                </vibe:button>
            </div>

            <div class="max-w-xs mx-auto h-112 rounded-[2.5rem] border-4 border-muted-foreground/25 shadow-2xl bg-muted/20 relative overflow-hidden flex flex-col isolate">
                <div class="h-10 shrink-0 px-6 flex items-center justify-between z-30 select-none pointer-events-none">
                    <span class="text-[11px] font-semibold text-foreground">9:41</span>
                    <div class="w-20 h-4 bg-foreground/90 rounded-full"></div>
                    <div class="w-4 h-2.5 rounded-xs border border-foreground p-0.5"><div class="w-full h-full bg-foreground"></div></div>
                </div>

                <div class="flex-1 p-4 space-y-3 overflow-y-auto">
                    <div class="h-28 rounded-2xl bg-primary/10 border border-border p-4 flex flex-col justify-end">
                        <span class="text-xs font-bold text-foreground">Mobile Workspace</span>
                    </div>
                </div>

                <vibe:sheet
                    id="demo-mobile-sheet-live"
                    position="bottom"
                    layout="absolute"
                    behavior="collapsible"
                    defaultState="expanded"
                    :resizable="true"
                    :defaultSize="260"
                    :minSize="140"
                    :maxSize="380"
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
        </div>
    </vibe:preview>
</x-docs.ui.section>
