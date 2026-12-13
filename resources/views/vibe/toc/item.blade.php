@blaze(fold: true)

@props([
    'href' => '',
    'depth' => 1, // 1 for h2, 2 for h3, 3 for h4
    'active' => false,
])

@php
    $targetId = ltrim($href, '#');
    $depthClasses = match ((int)$depth) {
        2 => 'ps-5 text-[11.5px]',
        3 => 'ps-8 text-[11px]',
        default => 'ps-3 text-xs',
    };
@endphp

<li class="relative">
    <a 
        href="{{ $href }}" 
        vibe:toc:href="{{ $targetId }}"
        @if($active) aria-current="location" @endif
        :aria-current="activeId === '{{ $targetId }}' ? 'location' : null"
        @click="scrollTo('{{ $targetId }}', $event)"
        :class="activeId === '{{ $targetId }}' 
            ? 'text-card-foreground font-semibold border-primary bg-muted/60' 
            : 'text-muted-foreground hover:text-card-foreground hover:border-border border-transparent'"
        {{ $attributes->twMerge(['class' => 'vibe-toc-link group flex items-center py-1 pe-2 transition-all duration-150 border-s-2 -ms-px rounded-e-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring ' . $depthClasses . ($active ? ' text-card-foreground font-semibold border-primary bg-muted/60' : ' text-muted-foreground border-transparent')]) }}
    >
        <span class="truncate leading-relaxed">{{ $slot }}</span>
    </a>
 </li>
