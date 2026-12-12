@blaze(fold: true)

@props([
    'as' => 'h2',
])

@php
    $tag = in_array($as, ['h1', 'h2', 'h3', 'h4', 'div'], true) ? $as : 'h2';
    $classes = 'vibe-header-heading text-lg font-semibold tracking-tight text-inherit group-[.vibe-header-variant-header]/header:text-header-foreground';
@endphp

<{{ $tag }} {{ $attributes->twMerge(['class' => $classes]) }}>
    {{ $slot }}
</{{ $tag }}>
