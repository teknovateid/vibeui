@blaze(fold: true)

<div {{ $attributes->twMerge(['class' => 'modal-footer px-6 py-4 flex items-center justify-end gap-3 border-t border-border/80 bg-muted/20 shrink-0']) }}>
    {{ $slot }}
</div>
