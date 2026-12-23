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

    $baseClasses = "vibe-nav-item vibe-nav-type-item flex items-center rounded-lg font-medium w-full relative group/nav-item transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring {$densityClasses} {$minifiedClasses} {$variantHook} {$densityHook} {$indicatorHook} {$collapsedHook}";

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

<a @if($shouldNavigate && ! $hasCustomNavigateAttr) wire:navigate @endif href="{{ $href }}" @if($active) aria-current="page" @endif @click="if ($event.target.closest('.vibe-nav-pin-btn, [vibe\\:nav\\:pin-btn]')) { $event.preventDefault(); $event.stopPropagation(); return false; }" vibe:nav:pin-id="{{ $itemId }}" vibe:nav:pin-type="item" vibe:nav:pin-title="{{ html_entity_decode(strip_tags($slot), ENT_QUOTES, 'UTF-8') }}" vibe:nav:pin-href="{{ $href }}" :class="{ 'is-collapsed': typeof state !== 'undefined' && state === 'minified', 'transition-[width,height,padding,margin,color,background-color,border-color,box-shadow,opacity,transform] duration-200 ease-out': typeof isInitialized === 'undefined' || isInitialized }" {{ $attributes->twMerge(['class' => $compiledClasses]) }}>

    <!-- Icon -->
    @if (isset($icon))
        <span vibe:nav:pin-icon aria-hidden="true" class="vibe-nav-pin-icon shrink-0 flex items-center justify-center w-5 h-5 transition-colors duration-200 {{ $active ? 'text-current' : 'text-muted-foreground group-hover/nav-item:text-foreground' }}">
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
                @click.stop.prevent
                @keydown.enter.stop.prevent
                @keydown.space.stop.prevent 
                class="vibe-nav-pin-btn inline-flex items-center justify-center size-6 rounded-sm hover:bg-muted hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:opacity-100 transition-[opacity,color,background-color,transform] duration-200 active:scale-90 cursor-pointer text-muted-foreground opacity-100 lg:opacity-0 lg:group-hover/nav-item:opacity-100 group-hover/nav-item:text-foreground [&.is-pinned]:text-foreground [&.is-pinned]:opacity-100" 
                style="display:none" 
                :title="typeof isPinned !== 'undefined' && isPinned('{{ $itemId }}') ? '{{ __('vibe/nav.unpin') }}' : '{{ __('vibe/nav.pin') }}'"
                title="{{ __('vibe/nav.pin') }}"
                aria-label="{{ __('vibe/nav.pin') }}"
            >
                <!-- Pinned Icon (Solid Fill) -->
                <svg class="size-3 vibe-nav-pin-icon-pinned pointer-events-none" aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><use href="#vibe-nav-icon-pin-solid" /></svg>

                <!-- Unpinned Icon (Outline) -->
                <svg class="size-3 vibe-nav-pin-icon-unpinned pointer-events-none" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><use href="#vibe-nav-icon-pin-outline" /></svg>
            </div>
        </div>
    </div>
</a>
