@blaze

@aware([
    'headerVariant' => 'default',
    'surface' => null,
])

@props([
    'variant' => null, // default | transparent | floating | glass | muted
])

@php
    $resolvedVariant = $variant ?? $headerVariant ?? 'default';
    $isFloating = $resolvedVariant === 'floating';

    $variantClasses = match ($resolvedVariant) {
        'transparent' => 'border-b-0 bg-transparent',
        'floating' => $surface === false
            ? 'vibe-chat-header-floating absolute inset-x-3 top-3 z-20 rounded-xl border border-border/75 bg-background/85 backdrop-blur-md shadow-md shadow-black/15'
            : 'vibe-chat-header-floating absolute inset-x-3 top-3 z-20 rounded-xl border border-border/75 bg-card/85 backdrop-blur-md shadow-md shadow-black/15',
        'glass' => 'border-b border-border/50 bg-background/55 backdrop-blur-md',
        'muted' => 'border-b border-border/75 bg-muted/40',
        default => 'border-b border-border/80 bg-muted/25',
    };

    $headerPadding = $isFloating ? 'px-3.5 py-2.5' : 'px-4 py-3';
    $headerRounding = $isFloating ? '' : 'first:rounded-t-[inherit]';
@endphp

<div {{ $attributes->twMerge(['class' => trim("vibe-chat-header shrink-0 {$headerPadding} {$variantClasses} flex items-center justify-between gap-3 {$headerRounding}")]) }}>
    {{ $slot }}
</div>
