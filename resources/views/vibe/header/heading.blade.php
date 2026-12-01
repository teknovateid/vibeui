@blaze(fold: true)

@php
    $classes = 'vibe-header-heading text-lg font-semibold tracking-tight text-inherit group-[.vibe-header-variant-header]/header:text-header-foreground';
@endphp

<h2 {{ $attributes->twMerge(['class' => $classes]) }}>
    {{ $slot }}
</h2>
