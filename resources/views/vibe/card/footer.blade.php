@blaze(fold: true)

<div {{ $attributes->twMerge(['class' => 'vibe-card-footer flex items-center justify-between gap-3 pt-4 border-t border-border']) }}>
    {{ $slot }}
</div>
