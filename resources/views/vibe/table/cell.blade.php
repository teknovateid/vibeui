@blaze(fold: true)

@props([
    'align' => 'left', // left, center, right
    'variant' => 'default', // default, strong, muted
    'nowrap' => false,
    'pin' => null, // left, right
])

@php
    $resolvedPin = in_array($pin, ['left', 'right'], true) ? $pin : null;
    $alignClasses = match ($align) {
        'center' => 'text-center',
        'right' => 'text-right',
        default => 'text-left',
    };

    $variantClasses = match ($variant) {
        'strong' => 'font-semibold text-foreground',
        'muted' => 'text-muted-foreground',
        default => 'text-foreground',
    };

    $nowrapClasses = $nowrap ? 'whitespace-nowrap' : '';
    $pinClass = $resolvedPin ? "vibe-table-pin-{$resolvedPin}" : '';

    $compiledClasses = trim("vibe-table-cell align-middle {$alignClasses} {$variantClasses} {$nowrapClasses} {$pinClass}");
@endphp

<td {{ $attributes->twMerge(['class' => $compiledClasses]) }} @if($resolvedPin) vibe:table:pin="{{ $resolvedPin }}" @endif>
    {{ $slot }}
</td>
