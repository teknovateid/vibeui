@blaze(fold: true)

@props([
    'selected' => false,
    'clickable' => false,
    'value' => null,
])

@php
    $baseClasses = 'vibe-table-row group/row transition-colors';
    $selectedClasses = $selected ? 'is-selected bg-primary/5 hover:bg-primary/10 dark:bg-primary/10 dark:hover:bg-primary/15' : '';
    $clickableClasses = $clickable ? 'cursor-pointer active:bg-muted/70' : '';

    $compiledClasses = trim("{$baseClasses} {$selectedClasses} {$clickableClasses}");
@endphp

<tr {{ $attributes->twMerge(['class' => $compiledClasses]) }} @if($value !== null) vibe:table:value="{{ $value }}" @endif>
    {{ $slot }}
</tr>
