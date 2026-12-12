@blaze

@props([
    'variant' => 'text', // text, circle, avatar, rect, card, button
    'lines' => 1,
    'width' => null,
    'height' => null,
    'rounded' => null,
    'animated' => true,
    'label' => null,
])

@php
    $lineCount = max(1, (int) $lines);
    $animClass = $animated ? 'vibe-skeleton-animated' : '';

    $defaultRounded = match ($variant) {
        'circle', 'avatar' => 'rounded-full',
        'card' => 'rounded-xl',
        'button' => 'rounded-lg',
        default => 'rounded-md',
    };
    $roundedClass = $rounded ?: $defaultRounded;

    $sizeStyle = '';
    if ($width) {
        $sizeStyle .= 'width: ' . e($width) . '; ';
    }
    if ($height) {
        $sizeStyle .= 'height: ' . e($height) . '; ';
    }
    $sizeStyle = trim($sizeStyle);
    $userStyle = trim((string) $attributes->get('style', ''));
    $mergedStyle = trim($sizeStyle . ($sizeStyle !== '' && $userStyle !== '' ? ' ' : '') . $userStyle);

    $resolvedLabel = $attributes->get('aria-label') ?? $label;
    $forwardedAttrs = $attributes->except(['style', 'aria-label']);
@endphp

@if ($variant === 'card')
    <div
        aria-busy="true"
        @if ($resolvedLabel) role="status" aria-label="{{ $resolvedLabel }}" @endif
        @if ($mergedStyle !== '') style="{{ $mergedStyle }}" @endif
        {{ $forwardedAttrs->twMerge(['class' => "vibe-skeleton vibe-skeleton-card bg-card border border-border rounded-xl p-4 space-y-3 {$animClass}"]) }}
    >
        <div class="flex items-center gap-3" aria-hidden="true">
            <div class="vibe-skeleton-item size-10 rounded-full shrink-0"></div>
            <div class="flex-1 space-y-2">
                <div class="vibe-skeleton-item h-3.5 w-1/2 rounded-md"></div>
                <div class="vibe-skeleton-item h-3 w-1/3 rounded-md"></div>
            </div>
        </div>
        <div class="space-y-2 pt-1" aria-hidden="true">
            <div class="vibe-skeleton-item h-3 w-full rounded-md"></div>
            <div class="vibe-skeleton-item h-3 w-11/12 rounded-md"></div>
            <div class="vibe-skeleton-item h-3 w-2/3 rounded-md"></div>
        </div>
    </div>
@elseif ($variant === 'text' && $lineCount > 1)
    <div
        aria-busy="true"
        @if ($resolvedLabel) role="status" aria-label="{{ $resolvedLabel }}" @endif
        @if ($mergedStyle !== '') style="{{ $mergedStyle }}" @endif
        {{ $forwardedAttrs->twMerge(['class' => "vibe-skeleton flex flex-col gap-2 w-full {$animClass}"]) }}
    >
        @for ($i = 0; $i < $lineCount; $i++)
            @php
                $lineWidth = $i === $lineCount - 1 ? 'w-2/3' : ($i % 2 === 1 ? 'w-11/12' : 'w-full');
            @endphp
            <div aria-hidden="true" class="vibe-skeleton-item h-3.5 {{ $lineWidth }} {{ $roundedClass }}"></div>
        @endfor
    </div>
@else
    @php
        $shapeDefaults = match ($variant) {
            'circle', 'avatar' => 'size-10',
            'button' => 'h-9 w-24',
            'rect' => 'h-24 w-full',
            default => 'h-4 w-full',
        };
    @endphp
    <div
        @if ($resolvedLabel)
            role="status"
            aria-busy="true"
            aria-label="{{ $resolvedLabel }}"
        @else
            aria-hidden="true"
        @endif
        @if ($mergedStyle !== '') style="{{ $mergedStyle }}" @endif
        {{ $forwardedAttrs->twMerge(['class' => "vibe-skeleton vibe-skeleton-item {$shapeDefaults} {$roundedClass} {$animClass}"]) }}
    ></div>
@endif
