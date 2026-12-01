@blaze(fold: true)

@php
    $classes = 'vibe-header-actions flex items-center gap-3 shrink-0';
@endphp

<div {{ $attributes->twMerge(['class' => $classes]) }}>
    {{ $slot }}
</div>
