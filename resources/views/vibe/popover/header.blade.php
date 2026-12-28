@blaze(fold: true)

<div {{ $attributes->twMerge(['class' => 'vibe-popover-header relative z-10 flex flex-col gap-0.5 px-4 pt-3.5 pb-2.5 border-b border-border/60 rounded-t-[inherit] shrink-0']) }}>
    {{ $slot }}
</div>
