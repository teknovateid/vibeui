@blaze(fold: true)

@props([
    'as' => 'ul',
    'variant' => 'divided',
    'size' => 'md',
    'marker' => 'none',
    'hover' => false,
    'horizontal' => false,
])

@php
    $tag = in_array($as, ['ul', 'ol', 'dl'], true) ? $as : 'ul';
    $normalizedVariant = in_array($variant, ['default', 'bordered', 'divided', 'flush'], true) ? $variant : 'divided';
    $normalizedSize = in_array($size, ['sm', 'md', 'lg'], true) ? $size : 'md';
    $normalizedMarker = ($tag !== 'dl' && in_array($marker, ['none', 'disc', 'decimal'], true)) ? $marker : 'none';

    $variantClasses = match ($normalizedVariant) {
        'bordered' => 'vibe-list-surface bg-card border border-border text-card-foreground shadow-2xs overflow-hidden',
        'divided' => 'vibe-list-surface bg-card border border-border text-card-foreground shadow-2xs overflow-hidden divide-y divide-border/70',
        'flush' => 'bg-transparent text-foreground divide-y divide-border/70',
        default => 'bg-transparent text-foreground flex flex-col gap-1.5',
    };

    $markerClasses = match ($normalizedMarker) {
        'disc' => 'list-disc list-inside',
        'decimal' => 'list-decimal list-inside',
        default => 'list-none',
    };

    $layoutClasses = $horizontal
        ? ($normalizedVariant === 'divided' || $normalizedVariant === 'flush'
            ? 'flex flex-wrap items-stretch divide-y-0 divide-x divide-border/70'
            : 'flex flex-wrap items-center gap-2')
        : '';

    if ($horizontal && in_array($normalizedVariant, ['divided', 'flush'], true)) {
        $variantClasses = str_replace('divide-y divide-border/70', '', $variantClasses);
    }

    $classes = trim("vibe-list group/vlist w-full {$variantClasses} {$markerClasses} {$layoutClasses}");
@endphp

<{{ $tag }}
    data-variant="{{ $normalizedVariant }}"
    data-size="{{ $normalizedSize }}"
    data-hover="{{ $hover ? 'true' : 'false' }}"
    {{ $attributes->twMerge(['class' => $classes]) }}
>
    {{ $slot }}
</{{ $tag }}>
