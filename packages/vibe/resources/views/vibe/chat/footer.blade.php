@blaze

@aware([
    'footerVariant' => null,
    'composerVariant' => null,
    'surface' => null,
])

@props([
    'variant' => null, // default | transparent | floating | glass | muted
])

@php
    $resolvedVariant = $variant ?? $footerVariant ?? $composerVariant ?? 'default';
    $positionClass = $resolvedVariant === 'floating' ? 'vibe-chat-footer-floating absolute inset-x-0 bottom-0' : 'relative';

    $variantClasses = match ($resolvedVariant) {
        'transparent' => 'border-t-0 bg-transparent',
        'floating' => $surface === false
            ? 'border-t-0 pt-8 pointer-events-none [&>*]:pointer-events-auto bg-linear-to-t from-background via-background/85 to-transparent'
            : 'border-t-0 pt-8 pointer-events-none [&>*]:pointer-events-auto bg-linear-to-t from-card via-card/85 to-transparent',
        'glass' => 'border-t border-border/50 bg-background/55 backdrop-blur-md',
        'muted' => 'border-t border-border/75 bg-muted/30',
        default => 'border-t border-border/80 bg-background/60',
    };
@endphp

<div {{ $attributes->twMerge(['class' => "vibe-chat-footer {$positionClass} z-20 shrink-0 px-3 py-3 sm:px-4 {$variantClasses} flex flex-col gap-2 last:rounded-b-[inherit]"]) }}>
    {{ $slot }}
</div>
