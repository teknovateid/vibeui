@blaze

@props([
    'popoverId' => null,
])

<vibe:button
    type="button"
    variant="ghost"
    size="icon-sm"
    vibe:popover-close="{{ $popoverId ?? '' }}"
    aria-label="Close popover"
    {{ $attributes->twMerge(['class' => 'vibe-popover-close size-6 shrink-0 rounded-md text-muted-foreground hover:bg-muted hover:text-foreground']) }}
>
    <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M18 6 6 18" />
        <path d="m6 6 12 12" />
    </svg>
</vibe:button>
