@blaze

@props([
    'title' => null,
    'description' => null,
    'icon' => 'inbox',
    'variant' => 'default', // default, card, dashed, compact
    'size' => 'md', // sm, md, lg
])

@php
    $variantClasses = match ($variant) {
        'card' => 'bg-card border border-border rounded-xl shadow-2xs',
        'dashed' => 'bg-muted/25 border border-dashed border-border rounded-xl',
        'compact' => 'bg-transparent border-0',
        default => 'bg-transparent border border-border/60 rounded-xl',
    };

    $sizeClasses = match ($size) {
        'sm' => 'px-4 py-6 gap-2.5',
        'lg' => 'px-8 py-14 gap-4',
        default => 'px-6 py-10 gap-3',
    };

    $iconBoxClasses = match ($size) {
        'sm' => 'size-10 rounded-lg [&>svg]:size-5',
        'lg' => 'size-14 rounded-2xl [&>svg]:size-7',
        default => 'size-12 rounded-xl [&>svg]:size-6',
    };

    [$titleSizeClass, $descSizeClass] = match ($size) {
        'sm' => ['text-sm', 'text-xs'],
        'lg' => ['text-lg', 'text-sm'],
        default => ['text-sm sm:text-base', 'text-xs sm:text-sm'],
    };

    $showIcon = $icon !== false && $icon !== 'false' && $icon !== 'none' && $icon !== null && $icon !== '';
    $hasCustomIcon = isset($iconSlot) && $iconSlot->isNotEmpty();
    $hasActions = isset($actions) && $actions->isNotEmpty();
    $hasSlotContent = $slot->isNotEmpty() && trim((string) $slot) !== '';
    $classes = trim("vibe-empty flex flex-col items-center justify-center text-center w-full {$variantClasses} {$sizeClasses}");
@endphp

<div {{ $attributes->twMerge(['class' => $classes]) }}>
    @if ($hasCustomIcon)
        <div class="vibe-empty-icon inline-flex items-center justify-center bg-muted/70 text-muted-foreground border border-border/60 {{ $iconBoxClasses }}" aria-hidden="true">
            {{ $iconSlot }}
        </div>
    @elseif ($showIcon)
        <div class="vibe-empty-icon inline-flex items-center justify-center bg-muted/70 text-muted-foreground border border-border/60 {{ $iconBoxClasses }}" aria-hidden="true">
            @switch($icon)
                @case('search')
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    @break
                @case('folder')
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z"/></svg>
                    @break
                @case('users')
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    @break
                @case('file')
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2Z"/><polyline points="14 2 14 8 20 8"/></svg>
                    @break
                @default
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11Z"/></svg>
            @endswitch
        </div>
    @endif

    @if ($title)
        <h3 class="vibe-empty-title {{ $titleSizeClass }} font-semibold text-foreground">{{ $title }}</h3>
    @endif

    @if ($description)
        <p class="vibe-empty-description {{ $descSizeClass }} text-muted-foreground max-w-sm leading-relaxed">{{ $description }}</p>
    @endif

    @if ($hasActions || $hasSlotContent)
        <div class="vibe-empty-actions mt-1 flex flex-wrap items-center justify-center gap-2">
            @if ($hasActions)
                {{ $actions }}
            @endif
            @if ($hasSlotContent)
                {{ $slot }}
            @endif
        </div>
    @endif
</div>
