@blaze(fold: true)

<li
    role="presentation"
    {{ $attributes->twMerge(['class' => 'vibe-list-header flex items-center justify-between gap-3 bg-muted/40 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-muted-foreground group-data-[size=sm]/vlist:px-3 group-data-[size=sm]/vlist:py-1.5 group-data-[size=lg]/vlist:px-5 group-data-[size=lg]/vlist:py-2.5']) }}
>
    <span class="min-w-0 truncate">{{ $slot }}</span>
    @isset($actions)
        <span class="shrink-0 inline-flex items-center gap-1.5 normal-case tracking-normal font-normal">{{ $actions }}</span>
    @endisset
</li>
