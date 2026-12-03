@blaze

@props([
    'variant' => 'surface',
    'size' => null,
    'label' => null,
    'index' => null,
])

@php
    $hasText = $slot->isNotEmpty() && trim((string) $slot) !== '';
    $resolvedSize = $size ?? ($hasText ? 'sm' : 'icon-sm');
    $resolvedLabel = $label ?? __('vibe/slider.fullscreen');
    $indexExpr = $index !== null ? (int) $index : 'null';
@endphp

<vibe:button
    type="button"
    :variant="$variant"
    :size="$resolvedSize"
    @click.stop="openFullscreen({{ $indexExpr }}, $el)"
    aria-label="{{ $resolvedLabel }}"
    title="{{ $resolvedLabel }}"
    vibe:slider:fullscreen-btn
    {{ $attributes->twMerge(['class' => 'vibe-slider-control-btn vibe-slider-fullscreen-btn min-w-6 min-h-6']) }}
>
    @if ($hasText)
        {{ $slot }}
    @else
        <svg class="size-4 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M15 3h6v6" />
            <path d="m21 3-7 7" />
            <path d="M9 21H3v-6" />
            <path d="m3 21 7-7" />
        </svg>
    @endif
</vibe:button>
