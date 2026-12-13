@blaze

@props([
    'title' => null,
    'description' => null,
    'showReset' => true,
])

<div
    vibe:grid:toolbar
    style="order: 0;"
    {{ $attributes->twMerge(['class' => 'vibe-grid-toolbar col-span-full w-full flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-2 border-b border-border/50']) }}
>
    @if ($title || $description)
        <div class="space-y-0.5 min-w-0">
            @if ($title)
                <h3 class="text-base sm:text-lg font-semibold text-foreground tracking-tight">{{ $title }}</h3>
            @endif
            @if ($description)
                <p class="text-xs sm:text-sm text-muted-foreground">{{ $description }}</p>
            @endif
        </div>
    @endif

    <div class="flex items-center gap-2 shrink-0 sm:ml-auto">
        {{ $slot }}

        @if ($showReset)
            <vibe:button
                type="button"
                variant="secondary"
                size="sm"
                @click="($el.closest('.vibe-grid, [vibe\\:grid]')._x_dataStack ? $el.closest('.vibe-grid, [vibe\\:grid]')._x_dataStack[0] : this).resetLayout()"
                class="gap-1.5 text-xs text-muted-foreground hover:text-foreground cursor-pointer"
            >
                <svg aria-hidden="true" class="size-3.5 pointer-events-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19.728 10.686A8 8 0 1 0 12 20a7.97 7.97 0 0 0 5.657-2.343M19.728 10.686V5m0 5.686H14.042"/>
                </svg>
                <span>{{ __('vibe/grid.reset_layout') }}</span>
            </vibe:button>
        @endif
    </div>
</div>
