@blaze(fold: true)

@props([
    'title' => null,
    'description' => null,
])

<li {{ $attributes->twMerge(['class' => 'vibe-list-empty px-4 py-8 text-center flex flex-col items-center justify-center gap-1.5']) }}>
    @if (filled($title))
        <p class="text-sm font-medium text-foreground">{{ $title }}</p>
    @endif
    @if (filled($description))
        <p class="text-xs text-muted-foreground max-w-sm leading-relaxed">{{ $description }}</p>
    @endif
    @if (trim((string) $slot) !== '')
        <div class="mt-2 flex flex-wrap items-center justify-center gap-2">{{ $slot }}</div>
    @endif
</li>
