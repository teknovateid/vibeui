{{-- Example 1: Size --}}
<x-docs.ui.section
    id="size"
    :title="__('docs/button.sizes.title')"
    :description="__('docs/button.sizes.desc')"
    divider
>
    <vibe:preview :title="__('docs/button.sizes.preview_title')">
        <vibe:preview.code>
<\vibe:button size="xs">Extra Small (xs)</\vibe:button>
<\vibe:button size="sm">Small (sm)</\vibe:button>
<\vibe:button size="md">Medium (md)</\vibe:button>
<\vibe:button size="lg">Large (lg)</\vibe:button>
<\vibe:button size="xl">Extra Large (xl)</\vibe:button>
        </vibe:preview.code>
        <div class="flex flex-wrap items-center justify-center gap-3">
            <vibe:button size="xs">Extra Small (xs)</vibe:button>
            <vibe:button size="sm">Small (sm)</vibe:button>
            <vibe:button size="md">Medium (md)</vibe:button>
            <vibe:button size="lg">Large (lg)</vibe:button>
            <vibe:button size="xl">Extra Large (xl)</vibe:button>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- Example 2: Variants --}}
<x-docs.ui.section
    id="variants"
    :title="__('docs/button.variants.title')"
    :description="__('docs/button.variants.desc')"
    divider
>
    <vibe:preview :title="__('docs/button.variants.preview_title')">
        <vibe:preview.code>
{{-- Core Variants --}}
<\vibe:button variant="default">{{ __('docs/button.variants.items.default') }}</\vibe:button>
<\vibe:button variant="primary">{{ __('docs/button.variants.items.primary') }}</\vibe:button>
<\vibe:button variant="secondary">{{ __('docs/button.variants.items.secondary') }}</\vibe:button>
<\vibe:button variant="outline">{{ __('docs/button.variants.items.outline') }}</\vibe:button>
<\vibe:button variant="ghost">{{ __('docs/button.variants.items.ghost') }}</\vibe:button>
<\vibe:button variant="surface">{{ __('docs/button.variants.items.surface') }}</\vibe:button>
<\vibe:button variant="link">{{ __('docs/button.variants.items.link') }}</\vibe:button>

{{-- Semantic Variants --}}
<\vibe:button variant="destructive">{{ __('docs/button.variants.items.destructive') }}</\vibe:button>
<\vibe:button variant="success">{{ __('docs/button.variants.items.success') }}</\vibe:button>
<\vibe:button variant="warning">{{ __('docs/button.variants.items.warning') }}</\vibe:button>
<\vibe:button variant="info">{{ __('docs/button.variants.items.info') }}</\vibe:button>
        </vibe:preview.code>
        <div class="w-full max-w-2xl space-y-5">
            <div class="space-y-2.5">
                <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                    {{ __('docs/button.variants.core_heading') }}
                </p>
                <div class="flex flex-wrap items-center justify-center gap-2.5">
                    @foreach (['default', 'primary', 'secondary', 'outline', 'ghost', 'surface', 'link'] as $v)
                        <vibe:button :variant="$v">{{ __('docs/button.variants.items.' . $v) }}</vibe:button>
                    @endforeach
                </div>
            </div>

            <div class="border-t border-border/60 pt-4 space-y-2.5">
                <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                    {{ __('docs/button.variants.semantic_heading') }}
                </p>
                <div class="flex flex-wrap items-center justify-center gap-2.5">
                    @foreach (['destructive', 'success', 'warning', 'info'] as $v)
                        <vibe:button :variant="$v">{{ __('docs/button.variants.items.' . $v) }}</vibe:button>
                    @endforeach
                </div>
            </div>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- Example 3: Icon & With Icon --}}
<x-docs.ui.section
    id="icon"
    :title="__('docs/button.icons.title')"
    :description="__('docs/button.icons.desc')"
    divider
>
    <div class="space-y-6">
        <vibe:preview :title="__('docs/button.icons.preview_title')">
            <vibe:preview.code>
{{-- Leading & Trailing Icons --}}
<\vibe:button variant="primary">
    <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="6" x2="6" y1="3" y2="15"/><circle cx="18" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M18 9a9 9 0 0 1-9 9"/></svg>
    {{ __('docs/button.icons.download') }}
</\vibe:button>

<\vibe:button variant="secondary">
    {{ __('docs/button.icons.continue') }}
    <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
</\vibe:button>

{{-- Icon-Only Scales --}}
<\vibe:button size="icon-xs" variant="secondary" aria-label="Filter">
    <svg class="size-3" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
</\vibe:button>
<\vibe:button size="icon-sm" variant="secondary" aria-label="Filter">
    <svg class="size-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
</\vibe:button>
<\vibe:button size="icon-md" variant="secondary" aria-label="Filter">
    <svg class="size-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
</\vibe:button>
<\vibe:button size="icon-lg" variant="secondary" aria-label="Filter">
    <svg class="size-5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
</\vibe:button>
            </vibe:preview.code>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <vibe:button variant="primary">
                    <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="6" x2="6" y1="3" y2="15" />
                        <circle cx="18" cy="6" r="3" />
                        <circle cx="6" cy="18" r="3" />
                        <path d="M18 9a9 9 0 0 1-9 9" />
                    </svg>
                    {{ __('docs/button.icons.download') }}
                </vibe:button>

                <vibe:button variant="secondary">
                    {{ __('docs/button.icons.continue') }}
                    <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </vibe:button>

                @foreach (['icon-xs' => 'size-3', 'icon-sm' => 'size-3.5', 'icon-md' => 'size-4', 'icon-lg' => 'size-5'] as $iconSize => $svgScale)
                    <vibe:button :size="$iconSize" variant="secondary" :aria-label="__('docs/button.icons.filter') . ' (' . $iconSize . ')'">
                        <svg class="{{ $svgScale }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                        </svg>
                    </vibe:button>
                @endforeach
            </div>
        </vibe:preview>

        <vibe:preview :title="__('docs/button.icons.stacked_preview_title')">
            <vibe:preview.code>
<\vibe:button variant="ghost" class="flex flex-col py-3 px-4">
    <svg class="size-8 text-primary" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
    <span class="text-[11px] uppercase font-bold tracking-wider">{{ __('docs/button.icons.order') }}</span>
</\vibe:button>

<\vibe:button variant="secondary" class="flex flex-col py-3 px-4">
    <svg class="size-8 text-success" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
    <span class="text-[11px] uppercase font-bold tracking-wider">{{ __('docs/button.icons.payment') }}</span>
</\vibe:button>
            </vibe:preview.code>
            <div class="flex flex-wrap items-center justify-center gap-4">
                <vibe:button variant="ghost" class="flex flex-col py-3 px-4">
                    <svg class="size-8 text-primary" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                        <path d="M3 6h18" />
                        <path d="M16 10a4 4 0 0 1-8 0" />
                    </svg>
                    <span class="text-[11px] uppercase font-bold tracking-wider">{{ __('docs/button.icons.order') }}</span>
                </vibe:button>

                <vibe:button variant="secondary" class="flex flex-col py-3 px-4">
                    <svg class="size-8 text-success" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="20" height="14" x="2" y="5" rx="2" />
                        <line x1="2" x2="22" y1="10" y2="10" />
                    </svg>
                    <span class="text-[11px] uppercase font-bold tracking-wider">{{ __('docs/button.icons.payment') }}</span>
                </vibe:button>

                <vibe:button variant="surface" class="flex flex-col py-3 px-4">
                    <svg class="size-8 text-info" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="18" x="3" y="3" rx="2" />
                        <path d="M3 9h18" />
                        <path d="M9 21V9" />
                    </svg>
                    <span class="text-[11px] uppercase font-bold tracking-wider">{{ __('docs/button.icons.table') }}</span>
                </vibe:button>

                <vibe:button variant="secondary" class="flex flex-col py-3 px-4">
                    <svg class="size-8 text-muted-foreground" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                        <path d="M3 3v5h5" />
                        <path d="M12 7v5l4 2" />
                    </svg>
                    <span class="text-[11px] uppercase font-bold tracking-wider">{{ __('docs/button.icons.history') }}</span>
                </vibe:button>
            </div>
        </vibe:preview>
    </div>
</x-docs.ui.section>

{{-- Example 4: Rounded / Pill --}}
<x-docs.ui.section
    id="pill"
    :title="__('docs/button.pill.title')"
    :description="__('docs/button.pill.desc')"
    divider
>
    <vibe:preview :title="__('docs/button.pill.preview_title')">
        <vibe:preview.code>
<\vibe:button class="rounded-full" variant="primary">{{ __('docs/button.pill.popular') }}</\vibe:button>
<\vibe:button class="rounded-full" variant="secondary">{{ __('docs/button.pill.explore') }}</\vibe:button>
<\vibe:button class="rounded-full" size="icon-md" variant="primary" aria-label="{{ __('docs/button.pill.add_item') }}">
    <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
</\vibe:button>
        </vibe:preview.code>
        <div class="flex flex-wrap items-center justify-center gap-3">
            <vibe:button class="rounded-full" variant="primary">{{ __('docs/button.pill.popular') }}</vibe:button>
            <vibe:button class="rounded-full" variant="secondary">{{ __('docs/button.pill.explore') }}</vibe:button>
            <vibe:button class="rounded-full" size="icon-md" variant="primary" :aria-label="__('docs/button.pill.add_item')">
                <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14" />
                    <path d="M12 5v14" />
                </svg>
            </vibe:button>
        </div>
    </vibe:preview>
</x-docs.ui.section>
