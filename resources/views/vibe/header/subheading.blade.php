@blaze(fold: true)

@php
    $classes = 'header-subheading text-sm text-muted-foreground group-[.header-variant-header]/header:text-header-foreground/70 mt-1';
@endphp

<p {{ $attributes->twMerge(['class' => $classes]) }}>
    {{ $slot }}
</p>
