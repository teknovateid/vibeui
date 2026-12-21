@blaze(fold: true)

@props([
    'sticky' => false,
])

@php
    $baseClasses = 'vibe-table-footer border-t-2 border-table-border bg-table-footer font-medium text-xs text-table-header-foreground';
    $stickyClasses = $sticky ? 'sticky bottom-0 bg-table-footer z-15 shadow-2xs' : '';
    $compiledClasses = trim("{$baseClasses} {$stickyClasses}");
@endphp

<tfoot {{ $attributes->twMerge(['class' => $compiledClasses]) }}>
    <tr>
        {{ $slot }}
    </tr>
</tfoot>
