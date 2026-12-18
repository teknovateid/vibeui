@blaze

@props([
    'variant' => 'glass',
    'size' => null,
    'label' => null,
])

@php
    $hasText = $slot->isNotEmpty() && trim((string) $slot) !== '';
    $resolvedSize = $size ?? ($hasText ? 'sm' : 'icon-md');
    $resolvedLabel = $label ?? __('vibe/slider.next');
    $isGlass = $variant === 'glass';
    $buttonVariant = $isGlass ? 'unstyled' : $variant;
    $glassClasses = $isGlass
        ? 'bg-black/40 hover:bg-black/70 active:scale-95 text-white/85 hover:text-white backdrop-blur-md border border-white/15 shadow-lg focus-visible:ring-white/80 focus-visible:ring-offset-0'
        : '';
@endphp

<vibe:button
    type="button"
    x-ref="nextBtn"
    :variant="$buttonVariant"
    :size="$resolvedSize"
    @click="next()"
    x-bind:disabled="!canNext"
    aria-label="{{ $resolvedLabel }}"
    title="{{ $resolvedLabel }}"
    vibe:slider:control="next"
    {{ $attributes->twMerge(['class' => trim('vibe-slider-control-btn vibe-slider-next rounded-full min-w-6 min-h-6 ' . $glassClasses)]) }}
>
    @if ($hasText)
        {{ $slot }}
    @else
        <svg class="size-5 shrink-0 -mr-0.5 rtl:mr-0 rtl:-ml-0.5 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m9 18 6-6-6-6" />
        </svg>
    @endif
</vibe:button>
