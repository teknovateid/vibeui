@blaze(fold: true)

<div {{ $attributes->twMerge(['class' => 'sheet-header px-4 py-3 border-b border-border group-[.sheet-variant-sidebar]/sheet:border-sidebar-border shrink-0']) }}>
    {{ $slot }}
</div>
