@blaze

@props([
    'label' => null,
])

<div {{ $attributes->twMerge(['class' => 'vibe-chat-date flex items-center gap-3 my-1 w-full']) }}>
    <span class="flex-1 h-px bg-border/70" aria-hidden="true"></span>
    <span class="inline-flex items-center rounded-full border border-border/80 bg-muted/60 px-2.5 py-0.5 text-[11px] font-medium text-muted-foreground select-none">
        {{ $label ?? $slot }}
    </span>
    <span class="flex-1 h-px bg-border/70" aria-hidden="true"></span>
</div>
