@blaze

@props([
    'label' => null,
])

<div
    role="separator"
    tabindex="0"
    aria-label="{{ $label ?? __('vibe/sheet.resize') }}"
    :aria-orientation="isHorizontal ? 'vertical' : 'horizontal'"
    :aria-valuenow="Math.round(Number(currentSize) || 0)"
    :aria-valuemin="minSize"
    :aria-valuemax="maxSize"
    @mousedown.prevent="startResize($event)"
    @touchstart.prevent="startResize($event)"
    @keydown="stepResize($event)"
    :class="isHorizontal ? 'cursor-col-resize' : 'cursor-row-resize'"
    {{ $attributes->twMerge(['class' => 'vibe-sheet-custom-handle group/handle inline-flex w-fit shrink-0 self-center items-center justify-center p-1.5 touch-none select-none [-webkit-user-select:none] rounded-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring']) }}
>
    @if ($slot->isNotEmpty())
        {{ $slot }}
    @else
        <span
            aria-hidden="true"
            class="block rounded-full transition-colors bg-muted-foreground/30 group-hover/handle:bg-muted-foreground/60"
            :class="[
                isHorizontal ? 'w-1.5 h-10' : 'h-1.5 w-12',
                isResizing ? 'bg-primary!' : ''
            ]"
        ></span>
    @endif
</div>
