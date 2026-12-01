@blaze(fold: true)

<p {{ $attributes->twMerge(['class' => 'vibe-card-description text-sm text-muted-foreground leading-relaxed']) }}>
    {{ $slot }}
</p>
