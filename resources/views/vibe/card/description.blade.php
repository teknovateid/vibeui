@blaze(fold: true)

<p {{ $attributes->twMerge(['class' => 'card-description text-sm text-muted-foreground leading-relaxed']) }}>
    {{ $slot }}
</p>
