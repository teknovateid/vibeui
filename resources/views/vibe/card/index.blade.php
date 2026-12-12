@blaze(fold: true)

@props([
    'variant' => 'default',
    'padding' => 'md',
])

@php
    $variantClasses = match ($variant) {
        'outline' => 'bg-transparent border border-border shadow-none',
        'ghost' => 'bg-transparent border-transparent shadow-none',
        'flat', 'muted' => 'bg-muted/50 border-transparent shadow-none',
        'elevated' => 'bg-card border border-border/80 shadow-md',
        'container' => 'bg-container text-container-foreground border border-container-border shadow-xs',
        default => 'bg-card border border-border shadow-2xs',
    };

    $paddingClasses = match ($padding) {
        'none' => 'p-0',
        'sm' => 'p-3',
        'lg' => 'p-6',
        default => 'p-4',
    };

    $classes = "vibe-card text-card-foreground {$paddingClasses} {$variantClasses}";
@endphp

<div {{ $attributes->twMerge(['class' => $classes]) }}>
    {{ $slot }}
</div>