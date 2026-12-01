@blaze(fold: true)

@props([
    'href' => null,
    'type' => 'button',
    'destructive' => false,
    'variant' => 'default',
])

@php
    $isDestructive = $destructive 
        || $variant === 'destructive' 
        || $variant === 'danger' 
        || str_contains($attributes->get('class', ''), 'text-destructive')
        || str_contains($attributes->get('class', ''), 'destructive');

    $itemClasses = $isDestructive
        ? 'vibe-dropdown-item w-full justify-start font-normal px-3 py-1.5 text-sm rounded-md transition-colors text-destructive hover:bg-destructive/10 hover:text-destructive focus-visible:bg-destructive/10 focus-visible:text-destructive active:bg-destructive/20'
        : 'vibe-dropdown-item w-full justify-start font-normal px-3 py-1.5 text-sm rounded-md transition-colors text-popover-foreground hover:bg-muted hover:text-foreground focus-visible:bg-muted focus-visible:text-foreground';
@endphp

<vibe:button 
    variant="ghost" 
    :href="$href" 
    :type="$type" 
    role="menuitem" 
    tabindex="-1" 
    {{ $attributes->twMerge(['class' => $itemClasses]) }}
>
    {{ $slot }}
</vibe:button>
