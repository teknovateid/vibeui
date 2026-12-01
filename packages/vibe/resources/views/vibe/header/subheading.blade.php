@blaze(fold: true)

@php
    $classes = 'vibe-header-subheading text-sm text-muted-foreground group-[.vibe-header-variant-header]/header:text-header-foreground/70 mt-1';
@endphp

<p {{ $attributes->twMerge(['class' => $classes]) }}>
    {{ $slot }}
</p>
