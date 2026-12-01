@blaze(fold: true)

<div vibe:context:static {{ $attributes->twMerge(['class' => 'vibe-context-static vibe-context-label px-3 py-1.5 text-xs font-semibold text-muted-foreground uppercase tracking-wider select-none']) }}>
    {{ $slot }}
</div>
