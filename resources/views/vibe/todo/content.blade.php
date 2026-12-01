@blaze(fold: true)

<div {{ $attributes->twMerge(['class' => 'vibe-todo-content w-full py-1 text-xs text-foreground/90 space-y-1.5']) }}>
    {{ $slot }}
</div>

