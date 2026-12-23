@blaze

@props([
    'title', 
    'active' => false, 
    'open' => false, 
    'persist' => false, 
    'id' => null, 
    'pinnable' => false,
    'variant' => null,
    'density' => null,
    'indicator' => null,
])

@php
    $groupId = $id ?? Str::slug($title);
    $gridId = 'nav-group-grid-' . Str::random(6);
    $chevronId = 'nav-group-chevron-' . Str::random(6);
    $defaultOpenState = ($active || $open) ? true : false;
    $minifiedClasses = '[&.is-collapsed]:w-11 [&.is-collapsed]:h-11 [&.is-collapsed]:mx-auto [&.is-collapsed]:justify-center [&.is-collapsed]:px-0 group-[.is-minified]/sheet:w-11 group-[.is-minified]/sheet:h-11 group-[.is-minified]/sheet:px-0 group-[.is-minified]/sheet:justify-center group-[.is-minified]/sheet:mx-auto group-[.is-minified]/sheet:overflow-visible';
    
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

    $baseClasses = "vibe-nav-group-trigger flex items-center rounded-lg font-medium w-full relative overflow-hidden group/nav-item cursor-pointer select-none outline-none focus-visible:ring-2 focus-visible:ring-ring {$densityClasses} {$minifiedClasses} {$variantHook} {$densityHook} {$indicatorHook}";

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
@endphp

<div 
    x-data="{
        open: ($el.classList.contains('vibe-nav-pinned-shortcut') || $el.hasAttribute('vibe:nav:pinned-shortcut-for')) ? false : {{ $defaultOpenState ? 'true' : 'false' }},
        ready: false,
        isGroupChild: true,
        init() {
            if (this.$el.classList.contains('vibe-nav-pinned-shortcut') || this.$el.hasAttribute('vibe:nav:pinned-shortcut-for')) {
                this.open = false;
                this.$nextTick(() => { this.ready = true; });
                return;
            }
            @if ($persist)
                let key = (window.VIBE_PREFIX || 'vibe') + '-nav';
                let navEl = this.$el.closest('nav');
                let navId = navEl ? (navEl.getAttribute('vibe:nav:id') || navEl.id) : 'sidebar-menu';
                
                try {
                    let stored = localStorage.getItem(key);
                    if (stored) {
                        let data = JSON.parse(stored);
                        if (Array.isArray(data)) {
                            let item = data.find(i => i.id === navId);
                            if (item && item.groups && item.groups['{{ $groupId }}'] !== undefined && !{{ $active ? 'true' : 'false' }}) {
                                this.open = Boolean(item.groups['{{ $groupId }}']);
                            }
                        }
                    }
                } catch(e) {}

                let saveGroup = (val) => {
                    try {
                        let stored = localStorage.getItem(key);
                        let data = stored ? JSON.parse(stored) : [];
                        if (!Array.isArray(data)) data = [];
                        let index = data.findIndex(i => i.id === navId);
                        let existing = index !== -1 ? data[index] : { id: navId, pinned: [], groups: {}, labels: {} };
                        if (!existing.groups) existing.groups = {};
                        existing.groups['{{ $groupId }}'] = val;
                        if (index !== -1) {
                            data[index] = existing;
                        } else {
                            data.push(existing);
                        }
                        localStorage.setItem(key, JSON.stringify(data));
                    } catch(e) {}
                };

                if ({{ $active ? 'true' : 'false' }}) {
                    saveGroup(true);
                }

                this.$watch('open', val => {
                    saveGroup(val);
                });
            @endif

            this.$nextTick(() => { this.ready = true; });
        }
    }" 
    vibe:nav:pin-id="{{ $groupId }}" 
    vibe:nav:pin-type="group" 
    vibe:nav:pin-title="{{ $title }}" 
    @if ($persist)
        data-nav-persist="group"
        data-nav-group-id="{{ $groupId }}"
        data-nav-active="{{ $active ? '1' : '0' }}"
        data-nav-grid-id="{{ $gridId }}"
        data-nav-chevron-id="{{ $chevronId }}"
    @endif
    class="vibe-nav-group vibe-nav-type-group {{ $active ? 'vibe-nav-group-active ' : '' }}w-full flex flex-col relative group/group-wrapper"
>
    <button 
        @click="open = !open" 
        vibe:nav:group-trigger
        vibe:nav:pin-title="{{ $title }}" 
        type="button" 
        :aria-expanded="open ? 'true' : 'false'"
        aria-controls="{{ $gridId }}"
        :class="{ 'is-collapsed': typeof state !== 'undefined' && state === 'minified', 'transition-[width,height,padding,margin] duration-300': typeof isInitialized === 'undefined' || isInitialized }" 
        {{ $attributes->twMerge(['class' => $compiledClasses]) }}
    >
        <!-- Icon -->
        @if (isset($icon))
            <span vibe:nav:pin-icon aria-hidden="true" class="vibe-nav-pin-icon shrink-0 flex items-center justify-center w-5 h-5 {{ $active ? 'text-current' : 'text-muted-foreground group-hover/nav-item:text-foreground' }}">
                {{ $icon }}
            </span>
        @endif

        <div :class="(typeof isInitialized !== 'undefined' && !isInitialized) ? '' : 'transition-[max-width,opacity,margin] duration-300 ease-in-out'" class="flex flex-1 min-w-0 gap-2 w-full items-center justify-between overflow-hidden max-w-[100vw] opacity-100 ml-3 group-[.is-collapsed]/nav-item:hidden group-[.is-minified]/sheet:hidden">
            <span class="whitespace-nowrap">
                {{ $title }}
            </span>

            <div class="flex items-center gap-1 shrink-0 ml-auto">
                {{-- Pin button: visible when parent nav has pinnable OR this group has pinnable prop --}}
                <div 
                    role="button"
                    tabindex="0"
                    vibe:nav:pin-btn
                    :aria-pressed="(typeof isPinned !== 'undefined' && isPinned('{{ $groupId }}')) ? 'true' : 'false'"
                    aria-label="{{ __('vibe/nav.pin') }}"
                    :class="{ 'is-pinned': typeof isPinned !== 'undefined' && isPinned('{{ $groupId }}') }"
                    x-show="(typeof pinnable !== 'undefined' && pinnable) || {{ $pinnable ? 'true' : 'false' }}" 
                    @click.stop.prevent="if(typeof togglePin !== 'undefined') togglePin('{{ $groupId }}')" 
                    @keydown.enter.stop.prevent="if(typeof togglePin !== 'undefined') togglePin('{{ $groupId }}')" 
                    @keydown.space.stop.prevent="if(typeof togglePin !== 'undefined') togglePin('{{ $groupId }}')" 
                    class="vibe-nav-pin-btn inline-flex items-center justify-center size-6 rounded hover:bg-muted hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:opacity-100 transition-colors cursor-pointer text-muted-foreground opacity-100 lg:opacity-0 lg:group-hover/nav-item:opacity-100 group-hover/nav-item:text-foreground [&.is-pinned]:text-foreground [&.is-pinned]:opacity-100" 
                    style="display:none" 
                    title="{{ __('vibe/nav.pin') }}"
                >
                    <!-- Pinned Icon (Solid Fill) -->
                    <svg class="size-3 vibe-nav-pin-icon-pinned pointer-events-none" aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><use href="#vibe-nav-icon-pin-solid" /></svg>

                    <!-- Unpinned Icon (Outline) -->
                    <svg class="size-3 vibe-nav-pin-icon-unpinned pointer-events-none" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><use href="#vibe-nav-icon-pin-outline" /></svg>
                </div>

                <!-- Chevron -->
                <svg 
                    id="{{ $chevronId }}" 
                    aria-hidden="true"
                    className="vibe-nav-chevron size-3.5 shrink-0 {{ $active ? 'text-current' : 'text-muted-foreground group-hover/nav-item:text-foreground' }}" 
                    :class="{ 'is-ready': ready }" 
                    style="transform: {{ $defaultOpenState ? 'none' : 'rotate(-90deg)' }};" 
                    x-bind:style="`transform: ${open ? 'none' : 'rotate(-90deg)'}`"
                    xmlns="http://www.w3.org/2000/svg" 
                    viewBox="0 0 24 24" 
                    fill="none" 
                    stroke="currentColor" 
                    stroke-width="1.5" 
                    stroke-linecap="round" 
                    stroke-linejoin="round"
                >
                    <path d="M19 9l-7 6-7-6" />
                </svg>
            </div>
        </div>
    </button>

    <div 
        id="{{ $gridId }}" 
        class="vibe-nav-collapsible {{ $defaultOpenState ? 'is-open ' : '' }}[&.is-collapsed]:hidden! group-[.is-minified]/sheet:hidden!" 
        :class="{ 'is-open': open, 'is-ready': ready, 'is-collapsed': typeof state !== 'undefined' && state === 'minified' }" 
        aria-hidden="{{ $defaultOpenState ? 'false' : 'true' }}"
        :aria-hidden="open ? 'false' : 'true'"
        @if(!$defaultOpenState) inert @endif
        :inert="!open"
        :style="{ gridTemplateRows: open ? '1fr' : '0fr' }"
        style="{{ $defaultOpenState ? 'grid-template-rows: 1fr;' : 'grid-template-rows: 0fr;' }}"
    >
        <div class="vibe-nav-collapsible-inner">
            <div class="vibe-nav-collapsible-content vibe-nav-group-content flex flex-col gap-1 pt-1">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
