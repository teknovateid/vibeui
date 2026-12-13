@blaze

@props([
    'href' => '#',
    'active' => false,
    'badge' => null,
    'badgeColor' => 'vibe',
    'collapsed' => false,
    'pinnable' => false,
    'id' => null,
    'variant' => null,
    'density' => null,
    'indicator' => null,
    'navigate' => null,
])

@php
    $itemId = $id ?? Str::slug(strip_tags($slot));
    $minifiedClasses = '[&.is-collapsed]:w-11 [&.is-collapsed]:h-11 [&.is-collapsed]:px-0 [&.is-collapsed]:justify-center [&.is-collapsed]:mx-auto group-[.is-minified]/sheet:w-11 group-[.is-minified]/sheet:h-11 group-[.is-minified]/sheet:px-0 group-[.is-minified]/sheet:justify-center group-[.is-minified]/sheet:mx-auto group-[.is-minified]/sheet:overflow-visible';
    
    $itemDensity = match($density) {
        'compact', 'sm' => 'compact',
        'relaxed', 'lg' => 'relaxed',
        default => $density,
    };
    $densityClasses = match($itemDensity) {
        'compact' => 'min-h-8 px-2.5 py-1 text-xs',
        'relaxed' => 'min-h-11 sm:min-h-10 px-4 sm:px-3.5 py-2.5 text-sm',
        default => 'min-h-10 sm:min-h-9 px-3.5 sm:px-3 py-2 text-sm',
    };

    $hasIndicator = $indicator || $variant === 'line';
    $variantHook = $variant ? "vibe-nav-variant-{$variant}" : '';
    $densityHook = $itemDensity ? "vibe-nav-density-{$itemDensity}" : '';
    $indicatorHook = $hasIndicator ? 'vibe-nav-indicator' : '';
    $collapsedHook = $collapsed ? 'is-collapsed' : '';

    $baseClasses = "vibe-nav-item vibe-nav-type-item flex items-center rounded-lg font-medium w-full relative group/nav-item focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring {$densityClasses} {$minifiedClasses} {$variantHook} {$densityHook} {$indicatorHook} {$collapsedHook}";

    $indicatorClasses = ($active && $hasIndicator) 
        ? 'before:absolute before:left-0 before:top-1.5 before:bottom-1.5 before:w-1 before:rounded-r-sm before:bg-[var(--nav-indicator)]' 
        : '';

    $variantClasses = match ($variant) {
        'primary' => $active ? 'bg-primary text-primary-foreground font-semibold shadow-xs' : 'text-muted-foreground hover:bg-primary/10 hover:text-primary',
        'subtle' => $active ? 'bg-muted text-foreground font-semibold' : 'text-muted-foreground hover:bg-muted/80 hover:text-foreground',
        'line' => $active ? 'bg-transparent text-foreground font-semibold' : 'text-muted-foreground hover:bg-[var(--nav-hover-bg)] hover:text-[var(--nav-hover-fg)]',
        default => $active ? 'bg-[var(--nav-active-bg)] text-[var(--nav-active-fg)] font-semibold' : 'text-muted-foreground hover:bg-[var(--nav-hover-bg)] hover:text-[var(--nav-hover-fg)]',
    };

    $activeMarker = $active ? 'vibe-nav-item-active' : '';
    $compiledClasses = trim(preg_replace('/\s+/', ' ', "$baseClasses $variantClasses $indicatorClasses $activeMarker"));

    $badgeClasses = match ($badgeColor) {
        'green', 'success' => 'bg-success/15 text-success border border-success/20',
        'blue', 'info' => 'bg-info/15 text-info border border-info/20',
        'red', 'danger', 'destructive' => 'bg-destructive/15 text-destructive border border-destructive/20',
        'yellow', 'warning' => 'bg-warning/15 text-warning border border-warning/20',
        default => 'bg-secondary text-secondary-foreground',
    };

    $target = $attributes->get('target');
    $hasExternalTarget = ! empty($target) && $target !== '_self';
    $isNavigateExplicitlyFalse = $navigate === false || $navigate === 'false' || $navigate === 0 || $navigate === '0';
    $isNavigateExplicitlyTrue = $navigate === true || $navigate === 'true' || $navigate === 1 || $navigate === '1';

    if ($isNavigateExplicitlyTrue) {
        $shouldNavigate = true;
    } elseif ($isNavigateExplicitlyFalse || $hasExternalTarget) {
        $shouldNavigate = false;
    } else {
        $shouldNavigate = true;
    }

    if (! $shouldNavigate) {
        $attributes = $attributes->except([
            'wire:navigate',
            'wire:navigate.hover',
            'wire:navigate.preserve-scroll',
            'wire:navigate.hover.preserve-scroll',
            'wire:navigate.preserve-scroll.hover',
        ]);
    }

    $hasCustomNavigateAttr = $attributes->has('wire:navigate')
        || $attributes->has('wire:navigate.hover')
        || $attributes->has('wire:navigate.preserve-scroll');
@endphp

<a @if($shouldNavigate && ! $hasCustomNavigateAttr) wire:navigate @endif href="{{ $href }}" @if($active) aria-current="page" @endif @click="if ($event.target.closest('.vibe-nav-pin-btn, [vibe\\:nav\\:pin-btn]')) { $event.preventDefault(); $event.stopPropagation(); return false; }" vibe:nav:pin-id="{{ $itemId }}" vibe:nav:pin-type="item" vibe:nav:pin-title="{{ html_entity_decode(strip_tags($slot), ENT_QUOTES, 'UTF-8') }}" vibe:nav:pin-href="{{ $href }}" :class="{ 'is-collapsed': typeof state !== 'undefined' && state === 'minified', 'transition-[width,height,padding,margin] duration-300': typeof isInitialized === 'undefined' || isInitialized }" {{ $attributes->twMerge(['class' => $compiledClasses]) }}>

    <!-- Icon -->
    @if (isset($icon))
        <span vibe:nav:pin-icon aria-hidden="true" class="vibe-nav-pin-icon shrink-0 flex items-center justify-center w-5 h-5 {{ $active ? 'text-current' : 'text-muted-foreground group-hover/nav-item:text-foreground' }}">
            {{ $icon }}
        </span>
    @endif

    <!-- Animated Wrapper for Label & Badge -->
    <div :class="(typeof isInitialized !== 'undefined' && !isInitialized) ? '' : 'transition-[max-width,opacity,margin] duration-300 ease-in-out'" class="flex flex-1 min-w-0 w-full items-center justify-between overflow-hidden {{ $collapsed ? 'max-w-0 opacity-0 ml-0 hidden' : 'max-w-[100vw] opacity-100 ml-3' }} group-[.is-collapsed]/nav-item:hidden group-[.is-minified]/sheet:hidden">
        <!-- Label -->
        <span class="whitespace-nowrap truncate">
            {{ $slot }}
        </span>

        <div class="flex items-center gap-2 shrink-0 ml-auto">
            <!-- Badge -->
            @if ($badge)
                <span class="inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-semibold rounded-sm {{ $badgeClasses }}">
                    {{ $badge }}
                </span>
            @endif

            {{-- Pin button: visible when parent nav has pinnable OR this item has pinnable prop, but NEVER when inside a group --}}
            <div 
                role="button"
                tabindex="0"
                vibe:nav:pin-btn
                :aria-pressed="(typeof isPinned !== 'undefined' && isPinned('{{ $itemId }}')) ? 'true' : 'false'"
                :class="{ 'is-pinned': typeof isPinned !== 'undefined' && isPinned('{{ $itemId }}') }"
                x-show="(! (typeof isGroupChild !== 'undefined' && isGroupChild)) && ((typeof pinnable !== 'undefined' && pinnable) || {{ $pinnable ? 'true' : 'false' }})" 
                @click.stop.prevent="if(typeof togglePin !== 'undefined') togglePin('{{ $itemId }}')" 
                @keydown.enter.stop.prevent="if(typeof togglePin !== 'undefined') togglePin('{{ $itemId }}')" 
                @keydown.space.stop.prevent="if(typeof togglePin !== 'undefined') togglePin('{{ $itemId }}')" 
                class="vibe-nav-pin-btn inline-flex items-center justify-center size-6 rounded-sm hover:bg-muted hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:opacity-100 transition-colors cursor-pointer text-muted-foreground opacity-100 lg:opacity-0 lg:group-hover/nav-item:opacity-100 group-hover/nav-item:text-foreground [&.is-pinned]:text-foreground [&.is-pinned]:opacity-100" 
                style="display:none" 
                :title="typeof isPinned !== 'undefined' && isPinned('{{ $itemId }}') ? '{{ __('vibe/nav.unpin') }}' : '{{ __('vibe/nav.pin') }}'"
                title="{{ __('vibe/nav.pin') }}"
                aria-label="{{ __('vibe/nav.pin') }}"
            >
                <!-- Pinned Icon (Solid Fill) -->
                <svg class="size-3 vibe-nav-pin-icon-pinned pointer-events-none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M19.184 7.805l-2.965-2.967C14.192 2.809 13.18 1.795 12.09 2.035c-1.088.24-1.581 1.586-2.568 4.28L8.854 8.138c-.263.718-.395 1.077-.632 1.355a2.5 2.5 0 0 1-.36.331c-.296.213-.664.315-1.4.518-1.661.458-2.492.687-2.804 1.23-.136.235-.206.502-.204.773.004.627.613 1.236 1.83 2.455l1.415 1.416-4.476 4.48a.75.75 0 1 0 1.079 1.08l4.476-4.48 1.466 1.467c1.225 1.227 1.838 1.84 2.469 1.841.266 0 .527-.069.758-.201.548-.312.778-1.149 1.238-2.821.202-.735.304-1.103.516-1.399.093-.13.201-.248.322-.352.275-.239.632-.373 1.345-.641l1.844-.693c2.664-1.001 3.996-1.501 4.23-2.587.235-1.085-.77-2.092-2.783-4.106Z"/>
                </svg>

                <!-- Unpinned Icon (Outline) -->
                <svg class="size-3 vibe-nav-pin-icon-unpinned pointer-events-none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 22l4.653-4.658M19.072 8.036L15.99 4.95C13.882 2.84 12.829 1.786 11.697 2.036c-1.131.25-1.644 1.65-2.67 4.45L8.332 8.382c-.273.746-.41 1.12-.656 1.408a2.5 2.5 0 0 1-.374.345c-.308.222-.69.327-1.457.538-1.726.476-2.589.714-2.914 1.279a1.5 1.5 0 0 0-.212.803c.004.652.637 1.286 1.903 2.553l4.117 4.12c1.274 1.276 1.911 1.914 2.567 1.915a1.5 1.5 0 0 0 .788-.208c.57-.325.809-1.195 1.288-2.934.21-.764.315-1.147.536-1.455.097-.134.209-.257.334-.366.286-.248.657-.387 1.399-.666l1.917-.72c2.77-1.04 4.154-1.56 4.398-2.69.244-1.128-.802-2.175-2.894-4.269Z"/>
                </svg>
            </div>
        </div>
    </div>
</a>
