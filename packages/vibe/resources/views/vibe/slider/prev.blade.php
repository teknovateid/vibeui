@blaze

@props([
    'variant' => 'surface',
    'size' => null,
    'label' => null,
])

@php
    $hasText = $slot->isNotEmpty() && trim((string) $slot) !== '';
    $resolvedSize = $size ?? ($hasText ? 'sm' : 'icon-md');
    $resolvedLabel = $label ?? __('vibe/slider.prev');
@endphp

<vibe:button
    type="button"
    x-ref="prevBtn"
    :variant="$variant"
    :size="$resolvedSize"
    @click="prev()"
    x-bind:disabled="!canPrev"
    aria-label="{{ $resolvedLabel }}"
    title="{{ $resolvedLabel }}"
    vibe:slider:control="prev"
    {{ $attributes->twMerge(['class' => 'vibe-slider-control-btn vibe-slider-prev rounded-full min-w-6 min-h-6']) }}
>
    @if ($hasText)
        {{ $slot }}
    @else
        <svg class="size-4 shrink-0 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m15 18-6-6 6-6" />
        </svg>
    @endif
</vibe:button>
