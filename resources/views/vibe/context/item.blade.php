@blaze(fold: true)

@props([
    'href' => null,
    'type' => 'button',
    'destructive' => false,
    'variant' => 'default',
    'disabled' => false,
    'closeOnClick' => true,
])

@php
    $closeOnClick = filter_var($closeOnClick, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? true;

    $isDestructive = $destructive
        || $variant === 'destructive'
        || $variant === 'danger'
        || str_contains($attributes->get('class', ''), 'text-destructive')
        || str_contains($attributes->get('class', ''), 'destructive');

    $itemClasses = $isDestructive
        ? 'w-full min-w-0 max-w-full overflow-hidden justify-start whitespace-normal text-left leading-snug font-normal px-3 py-1.5 text-sm rounded-md transition-colors text-destructive hover:bg-destructive/10 hover:text-destructive focus-visible:bg-destructive/10 focus-visible:text-destructive active:bg-destructive/20'
        : 'w-full min-w-0 max-w-full overflow-hidden justify-start whitespace-normal text-left leading-snug font-normal px-3 py-1.5 text-sm rounded-md transition-colors text-popover-foreground hover:bg-muted hover:text-foreground focus-visible:bg-muted focus-visible:text-foreground';

    $disabledClasses = $disabled ? 'opacity-50 pointer-events-none' : '';
@endphp

<vibe:button
    variant="ghost"
    :href="$href"
    :type="$type"
    :disabled="$disabled"
    role="menuitem"
    tabindex="-1"
    vibe:context:close-on-click="{{ $closeOnClick ? 'true' : 'false' }}"
    {{ $attributes->twMerge(['class' => 'vibe-context-item ' . $itemClasses . ' ' . $disabledClasses]) }}
>
    {{ $slot }}
</vibe:button>
