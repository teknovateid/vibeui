@blaze

@props([
    'variant' => 'glass',
    'size' => null,
    'label' => null,
    'index' => null,
])

@php
    $hasText = $slot->isNotEmpty() && trim((string) $slot) !== '';
    $resolvedSize = $size ?? ($hasText ? 'sm' : 'icon-md');
    $resolvedLabel = $label ?? __('vibe/slider.fullscreen');
    $indexExpr = $index !== null ? (int) $index : 'null';
    $isGlass = $variant === 'glass';
    $buttonVariant = $isGlass ? 'unstyled' : $variant;
    $glassClasses = $isGlass
        ? 'bg-black/40 hover:bg-black/70 active:scale-95 text-white/85 hover:text-white backdrop-blur-md border border-white/15 shadow-lg focus-visible:ring-white/80 focus-visible:ring-offset-0'
        : '';
@endphp

<vibe:button
    type="button"
    :variant="$buttonVariant"
    :size="$resolvedSize"
    @click.stop="openFullscreen({{ $indexExpr }}, $el)"
    aria-label="{{ $resolvedLabel }}"
    title="{{ $resolvedLabel }}"
    vibe:slider:fullscreen-btn
    {{ $attributes->twMerge(['class' => trim('vibe-slider-control-btn vibe-slider-fullscreen-btn rounded-full min-w-6 min-h-6 ' . $glassClasses)]) }}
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
