@blaze

@props([
    'component' => null,
    'variant' => 'default',
    'bordered' => false,
    'striped' => false,
    'zebra' => false,
    'lazy' => false,
])

@pushOnce('head', 'vibe-datatable-styles')
    @rappasoftTableStyles
    @rappasoftTableThirdPartyStyles
@endPushOnce

@pushOnce('head', 'vibe-datatable-scripts')
    @rappasoftTableScripts
    @rappasoftTableThirdPartyScripts
    @vite(['resources/js/vibe/datatable.js'])
@endPushOnce

@php
    $classAttr = (string) $attributes->get('class', '');
    $classesList = preg_split('/\s+/', trim($classAttr)) ?: [];
    $hasBorderClass = in_array('border', $classesList, true) || in_array('bordered', $classesList, true);
    $hasStripedClass = in_array('striped', $classesList, true) || in_array('zebra', $classesList, true);
    $normalizedVariant = is_string($variant) ? strtolower(trim($variant)) : 'default';

    $isBordered = $bordered || $hasBorderClass || $normalizedVariant === 'bordered';
    $isStriped = $striped || $zebra || $hasStripedClass || in_array($normalizedVariant, ['striped', 'zebra'], true);
    $variantStyles = \Teknovate\VibeUi\DataTable\VibeDataTableComponent::variantTableClasses($isBordered, $isStriped);
@endphp

@if ($component)
    <div {{ $attributes->twMerge(['class' => "vibe-datatable w-full {$variantStyles}"]) }}>
        @if ($lazy)
            <livewire:is :$component lazy />
        @else
            <livewire:is :$component />
        @endif
    </div>
@else
    <div {{ $attributes->twMerge(['class' => "vibe-datatable w-full space-y-4 {$variantStyles}"]) }}>
        {{ $slot }}
    </div>
@endif
