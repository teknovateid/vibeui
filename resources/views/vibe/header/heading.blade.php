@blaze(fold: true)

@php
    $classes = 'header-heading text-lg font-semibold tracking-tight text-inherit group-[.header-variant-header]/header:text-header-foreground';
@endphp

<h2 {{ $attributes->twMerge(['class' => $classes]) }}>
    {{ $slot }}
</h2>
