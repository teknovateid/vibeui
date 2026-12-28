@blaze(fold: true)

@props([
    'id' => null,
])

<div
    @if ($id) id="{{ $id }}" @endif
    :class="bodyScrollable ? 'overflow-y-auto scrollbar' : 'overflow-visible'"
    {{ $attributes->twMerge(['class' => 'vibe-popover-content relative z-10 flex-1 min-h-0 max-h-[75dvh] p-4 text-sm text-popover-foreground']) }}
>
    {{ $slot }}
</div>
