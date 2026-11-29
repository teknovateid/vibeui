@props([
    'variant' => null,
    'density' => 'default',
    'indicator' => false,
])

<x-docs.partials.sidebar-menu
    id="topbar-sheet-menu"
    :variant="$variant"
    :density="$density"
    :indicator="$indicator"
    :pinnable="false"
    {{ $attributes }}
/>
