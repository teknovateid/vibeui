@blaze(fold: true)

@props([
    'title' => null,
    'description' => null,
    'href' => null,
    'navigate' => true,
    'active' => false,
    'disabled' => false,
])

@php
    $isLink = filled($href) && ! $disabled;
    $padClass = 'px-4 py-3 group-data-[size=sm]/vlist:px-3 group-data-[size=sm]/vlist:py-2 group-data-[size=lg]/vlist:px-5 group-data-[size=lg]/vlist:py-4';
    $stateClass = trim(implode(' ', array_filter([
        $active ? 'bg-muted/70 text-foreground font-medium' : '',
        $disabled ? 'opacity-50 pointer-events-none select-none' : '',
        (! $disabled && ! $active) ? 'group-data-[hover=true]/vlist:hover:bg-muted/50 transition-colors' : '',
        $isLink ? 'hover:bg-muted/50 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-ring' : '',
    ])));
    $hasStructured = filled($title) || filled($description) || isset($leading) || isset($trailing);
@endphp

<li
    @if ($active) aria-current="true" @endif
    @if ($disabled) aria-disabled="true" @endif
    {{ $attributes->only('class')->twMerge(['class' => trim('vibe-list-item relative ' . ($isLink ? '' : "{$padClass} {$stateClass}"))]) }}
>
    @if ($isLink)
        <a
            href="{{ $href }}"
            @if ($navigate) wire:navigate @endif
            @if ($active) aria-current="true" @endif
            {{ $attributes->except('class')->merge(['class' => trim("flex items-center gap-3 w-full text-left {$padClass} {$stateClass}")]) }}
        >
            @isset($leading)
                <span class="shrink-0 inline-flex items-center justify-center">{{ $leading }}</span>
            @endisset

            <span class="min-w-0 flex-1">
                @if (filled($title))
                    <span class="block text-sm font-medium text-foreground truncate">{{ $title }}</span>
                @endif
                @if (filled($description))
                    <span class="block text-xs text-muted-foreground leading-relaxed mt-0.5">{{ $description }}</span>
                @endif
                @if (trim((string) $slot) !== '')
                    {{ $slot }}
                @endif
            </span>

            @isset($trailing)
                <span class="shrink-0 inline-flex items-center gap-2 text-xs text-muted-foreground">{{ $trailing }}</span>
            @endisset
        </a>
    @elseif ($hasStructured)
        <div class="flex items-center gap-3 w-full">
            @isset($leading)
                <span class="shrink-0 inline-flex items-center justify-center">{{ $leading }}</span>
            @endisset

            <div class="min-w-0 flex-1">
                @if (filled($title))
                    <div class="text-sm font-medium text-foreground truncate">{{ $title }}</div>
                @endif
                @if (filled($description))
                    <p class="text-xs text-muted-foreground leading-relaxed mt-0.5">{{ $description }}</p>
                @endif
                @if (trim((string) $slot) !== '')
                    {{ $slot }}
                @endif
            </div>

            @isset($trailing)
                <div class="shrink-0 inline-flex items-center gap-2 text-xs text-muted-foreground">{{ $trailing }}</div>
            @endisset
        </div>
    @else
        {{ $slot }}
    @endif
</li>
