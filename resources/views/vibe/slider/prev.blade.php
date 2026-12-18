@blaze

@props([
    'variant' => 'glass',
    'size' => null,
    'label' => null,
])

@php
    $hasText = $slot->isNotEmpty() && trim((string) $slot) !== '';
    $resolvedSize = $size ?? ($hasText ? 'sm' : 'icon-md');
    $resolvedLabel = $label ?? __('vibe/slider.prev');
    $isGlass = $variant === 'glass';
    $buttonVariant = $isGlass ? 'unstyled' : $variant;
    $glassClasses = $isGlass
        ? 'bg-black/40 hover:bg-black/70 active:scale-95 text-white/85 hover:text-white backdrop-blur-md border border-white/15 shadow-lg focus-visible:ring-white/80 focus-visible:ring-offset-0'
        : '';
@endphp

<vibe:button
    type="button"
    x-ref="prevBtn"
    :variant="$buttonVariant"
    :size="$resolvedSize"
    @click="prev()"
    x-bind:disabled="!canPrev"
    aria-label="{{ $resolvedLabel }}"
    title="{{ $resolvedLabel }}"
    vibe:slider:control="prev"
    {{ $attributes->twMerge(['class' => trim('vibe-slider-control-btn vibe-slider-prev rounded-full min-w-6 min-h-6 ' . $glassClasses)]) }}
>
    @if ($hasText)
        {{ $slot }}
    @else
        <svg class="size-5 shrink-0 -ml-0.5 rtl:ml-0 rtl:-mr-0.5 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m15 18-6-6 6-6" />
        </svg>
    @endif
</vibe:button>
