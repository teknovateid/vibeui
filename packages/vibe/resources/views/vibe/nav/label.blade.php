@blaze

@props(['title', 'persist' => false, 'id' => null, 'active' => false, 'open' => true, 'pinnable' => false, 'pinnedContainer' => false])

@php
    $labelId = $id ?? Str::slug($title);
    $gridId = 'nav-label-grid-' . Str::random(6);
    $chevronId = 'nav-label-chevron-' . Str::random(6);
    $defaultOpenState = $active || $open ? true : false;
@endphp

<div {{ $attributes->twMerge(['class' => trim('vibe-nav-label ' . ($pinnedContainer ? 'vibe-nav-pinned-container ' : '') . 'w-full flex flex-col group-[.is-minified]/sheet:border-none')]) }} @if ($pinnedContainer) vibe:nav:pinned-container style="display: none;" @endif @if ($persist) data-nav-persist="label" data-nav-label-id="{{ $labelId }}" data-nav-active="{{ $active ? '1' : '0' }}" data-nav-default-open="{{ $defaultOpenState ? '1' : '0' }}" data-nav-grid-id="{{ $gridId }}" data-nav-chevron-id="{{ $chevronId }}" @endif x-data="{
    open: {{ $defaultOpenState ? 'true' : 'false' }},
    ready: false,
    init() {
        @if ($persist) let key = (window.VIBE_PREFIX || 'vibe') + '-nav';
                let navEl = this.$el.closest('nav');
                let navId = navEl ? (navEl.getAttribute('vibe:nav:id') || navEl.id) : 'sidebar-menu';
                
                try {
                    let stored = localStorage.getItem(key);
                    if (stored) {
                        let data = JSON.parse(stored);
                        if (Array.isArray(data)) {
                            let item = data.find(i => i.id === navId);
                            if (item && item.labels && item.labels['{{ $labelId }}'] !== undefined && !{{ $active ? 'true' : 'false' }}) {
                                this.open = Boolean(item.labels['{{ $labelId }}']);
                            }
                        }
                    }
                } catch(e) {}

                this.$watch('open', val => {
                    try {
                        let stored = localStorage.getItem(key);
                        let data = stored ? JSON.parse(stored) : [];
                        if (!Array.isArray(data)) data = [];
                        let index = data.findIndex(i => i.id === navId);
                        let existing = index !== -1 ? data[index] : { id: navId, pinned: [], groups: {}, labels: {} };
                        if (!existing.labels) existing.labels = {};
                        existing.labels['{{ $labelId }}'] = val;
                        if (index !== -1) {
                            data[index] = existing;
                        } else {
                            data.push(existing);
                        }
                        localStorage.setItem(key, JSON.stringify(data));
                    } catch(e) {}
                }); @endif

        this.$nextTick(() => { this.ready = true; });
    }
}">
    <button type="button" @click="open = !open" :aria-expanded="open ? 'true' : 'false'" aria-controls="{{ $gridId }}" class="minified:hidden! flex items-center gap-2 w-full py-1.5 text-[11px] font-semibold text-muted-foreground uppercase tracking-wider hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-sm transition-colors group/nav-label cursor-pointer select-none">
        <div class="flex items-center">
            @if ($pinnable)
                <div @click.stop="if(typeof togglePin !== 'undefined') togglePin('{{ $labelId }}')" class="inline-flex items-center justify-center size-6 rounded-sm hover:bg-muted hover:text-foreground transition-colors" :class="typeof isPinned !== 'undefined' && isPinned('{{ $labelId }}') ? 'text-foreground' : 'text-muted-foreground group-hover/nav-label:text-foreground'" :title="typeof isPinned !== 'undefined' && isPinned('{{ $labelId }}') ? '{{ __('vibe/nav.unpin') }}' : '{{ __('vibe/nav.pin') }}'" title="{{ __('vibe/nav.pin') }}" aria-label="{{ __('vibe/nav.pin') }}">
                    <!-- Pinned Icon -->
                    <svg x-show="typeof isPinned !== 'undefined' && isPinned('{{ $labelId }}')" class="size-3" aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><use href="#vibe-nav-icon-pin-solid" /></svg>
                    <!-- Unpinned Icon -->
                    <svg x-show="!(typeof isPinned !== 'undefined' && isPinned('{{ $labelId }}'))" class="size-3" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><use href="#vibe-nav-icon-pin-outline" /></svg>
                </div>
            @endif

            <svg id="{{ $chevronId }}" aria-hidden="true" class="vibe-nav-chevron size-3 shrink-0" :class="{ 'is-ready': ready }" style="transform: {{ $defaultOpenState ? 'none' : 'rotate(-90deg)' }};" x-bind:style="`transform: ${open ? 'none' : 'rotate(-90deg)'}`" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 9l-7 6-7-6" />
            </svg>
        </div>
        <div class="flex items-center gap-1 justify-between w-full">
            <span class="whitespace-nowrap">{{ $title }}</span>
            @if ($pinnedContainer)
                <span x-show="$data.maxpin" x-text="($data.maxpin ? (($data.pinned ? $data.pinned.length : 0) + ' / ' + $data.maxpin) : '')" class="font-normal normal-case tracking-normal text-muted-foreground mr-2"></span>
            @endif
        </div>
    </button>

    <!-- Animated Container -->
    <div id="{{ $gridId }}" class="vibe-nav-collapsible {{ $defaultOpenState ? 'is-open ' : '' }}group-[.is-minified]/sheet:grid-rows-[1fr]!" :class="{ 'is-open': open, 'is-ready': ready }" aria-hidden="{{ $defaultOpenState ? 'false' : 'true' }}" :aria-hidden="(!open && !(typeof state !== 'undefined' && state === 'minified')) ? 'true' : 'false'" @if(!$defaultOpenState) inert @endif :inert="!open && !(typeof state !== 'undefined' && state === 'minified')" :style="{ gridTemplateRows: open ? '1fr' : '0fr' }" style="{{ $defaultOpenState ? 'grid-template-rows: 1fr;' : 'grid-template-rows: 0fr;' }}">
        <div class="vibe-nav-collapsible-inner group-[.is-minified]/sheet:overflow-visible">
            <div @if ($pinnedContainer) vibe:nav:pinned-items @endif class="{{ $pinnedContainer ? 'vibe-nav-pinned-items ' : '' }}vibe-nav-collapsible-content flex flex-col gap-1 pt-0.5 pb-1">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
