@blaze(fold: true)

<div {{ $attributes->twMerge(['class' => 'vibe-card-content text-sm text-card-foreground py-4']) }}>
    {{ $slot }}
</div>
