@blaze(fold: true)

@props([
    'label' => null,
    'value' => null,
    'stacked' => false,
])

@php
    $padClass = 'px-4 py-3 group-data-[size=sm]/vlist:px-3 group-data-[size=sm]/vlist:py-2 group-data-[size=lg]/vlist:px-5 group-data-[size=lg]/vlist:py-4';
    $layoutClass = $stacked
        ? 'flex flex-col gap-1'
        : 'grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4 items-baseline';
@endphp

<div {{ $attributes->twMerge(['class' => "vibe-list-detail {$padClass} {$layoutClass}"]) }}>
    <dt class="text-xs font-medium text-muted-foreground sm:col-span-1">
        {{ $label }}
    </dt>
    <dd class="text-sm text-foreground min-w-0 {{ $stacked ? '' : 'sm:col-span-2' }}">
        @if (trim((string) $slot) !== '')
            {{ $slot }}
        @else
            {{ $value }}
        @endif
    </dd>
</div>
