@blaze

@props([
    'title' => __('vibe/nav.pinned'),
    'open' => true,
    'persist' => true,
    'id' => null,
])

@php
    $labelId = $id ?? '_pinned';
    $pinnedContainerId = 'vibe-nav-pinned-' . Str::random(6);
    $gridId = 'nav-pinned-grid-' . Str::random(6);
    $chevronId = 'nav-pinned-chevron-' . Str::random(6);
@endphp

{{--
    Komponen dedicated untuk pinned container.
    Anti-FOUC dilakukan oleh script di index.blade.php (nav parent) yang me-clone
    DOM item yang sudah ada dan memasukkannya ke .nav-pinned-items.
    Komponen ini hanya mendeklarasikan struktur container + persist open/closed state.
--}}
<div
    id="{{ $pinnedContainerId }}"
    vibe:nav:pinned-container
    style="display: none;"
    {{ $attributes->twMerge(['class' => 'vibe-nav-pinned vibe-nav-pinned-container w-full flex flex-col group-[.is-minified]/sheet:border-none']) }}
    x-data="(function() {
        var defaultOpen = {{ $open ? 'true' : 'false' }};
        @if ($persist) try {
                 var key = (window.VIBE_PREFIX || 'vibe') + '-nav';
                 var stored = localStorage.getItem(key);
                 if (stored) {
                     var data = JSON.parse(stored);
                     if (Array.isArray(data)) {
                         var navEl = document.getElementById('{{ $gridId }}')?.closest('nav');
                         var navId = navEl ? (navEl.getAttribute('vibe:nav:id') || navEl.id) : 'sidebar-menu';
                         var navItem = data.find(i => i.id === navId);
                         if (navItem && navItem.labels && navItem.labels['{{ $labelId }}'] !== undefined) {
                             defaultOpen = navItem.labels['{{ $labelId }}'];
                         }
                     }
                 }
             } catch(e) {} @endif
        return {
            open: defaultOpen,
            ready: false,
            init() {
                @if ($persist)
                let key = (window.VIBE_PREFIX || 'vibe') + '-nav';
                this.$watch('open', val => {
                    let stored = localStorage.getItem(key);
                    let data = [];
                    if (stored) {
                        try {
                            let parsed = JSON.parse(stored);
                            if (Array.isArray(parsed)) data = parsed;
                        } catch(e) {}
                    }
                    let navEl = this.$el.closest('nav');
                    let navId = navEl ? (navEl.getAttribute('vibe:nav:id') || navEl.id) : 'sidebar-menu';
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
                });
                @endif
                this.$nextTick(() => { this.ready = true; });
            }
        };
    })()"
>
    {{-- Label / Toggle Header --}}
    <button
        type="button"
        @click="open = !open"
        :aria-expanded="open ? 'true' : 'false'"
        aria-controls="{{ $gridId }}"
        class="minified:hidden! flex items-center gap-2 w-full py-1.5 text-[11px] font-semibold text-muted-foreground uppercase tracking-wider hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-sm transition-colors group/nav-label cursor-pointer select-none"
    >
        
        {{-- Chevron --}}
        <svg
            id="{{ $chevronId }}"
            aria-hidden="true"
            class="vibe-nav-chevron size-3 shrink-0"
            :class="{ 'is-ready': ready }"
            style="transform: {{ $open ? 'none' : 'rotate(-90deg)' }};"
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

        <div class="flex items-center gap-1 justify-between w-full">
            <span class="whitespace-nowrap">{{ $title }}</span>
            {{-- Counter pinned count / maxpin — diisi oleh anti-FOUC script di index.blade.php --}}
            <span
                x-show="$data.maxpin"
                x-text="($data.maxpin ? (($data.pinned ? $data.pinned.length : 0) + ' / ' + $data.maxpin) : '')"
                class="font-normal normal-case tracking-normal text-muted-foreground mr-2"
            ></span>
        </div>
    </button>

    {{-- Animated Container --}}
    <div
        id="{{ $gridId }}"
        class="vibe-nav-collapsible {{ $open ? 'is-open ' : '' }}group-[.is-minified]/sheet:grid-rows-[1fr]!"
        :class="{ 'is-open': open, 'is-ready': ready }"
        aria-hidden="{{ $open ? 'false' : 'true' }}"
        :aria-hidden="(!open && !(typeof state !== 'undefined' && state === 'minified')) ? 'true' : 'false'"
        @if(!$open) inert @endif
        :inert="!open && !(typeof state !== 'undefined' && state === 'minified')"
        style="grid-template-rows: {{ $open ? '1fr' : '0fr' }};"
        x-bind:style="`grid-template-rows: ${open ? '1fr' : '0fr'}`"
    >
        <div class="vibe-nav-collapsible-inner group-[.is-minified]/sheet:overflow-visible">
            {{-- vibe:nav:pinned-items: digunakan oleh index.blade.php anti-FOUC script
                 untuk meng-inject clone pinned item sebelum Alpine aktif --}}
            <div vibe:nav:pinned-items class="vibe-nav-collapsible-content vibe-nav-pinned-items flex flex-col gap-1 pt-0.5 pb-1"></div>
        </div>
    </div>
</div>

@if ($persist)
<script>
    (function() {
        try {
            var key = (window.VIBE_PREFIX || 'vibe') + '-nav';
            var stored = localStorage.getItem(key);
            var defaultOpen = {{ $open ? 'true' : 'false' }};
            var savedOpen = defaultOpen;

            if (stored) {
                var data = JSON.parse(stored);
                if (Array.isArray(data)) {
                    var navEl = document.getElementById('{{ $gridId }}')?.closest('nav');
                    var navId = navEl ? (navEl.getAttribute('vibe:nav:id') || navEl.id) : 'sidebar-menu';
                    var navItem = data.find(i => i.id === navId);
                    if (navItem && navItem.labels && navItem.labels['{{ $labelId }}'] !== undefined) {
                        savedOpen = navItem.labels['{{ $labelId }}'];
                    }
                }
            }

            // Apply correct state immediately — BEFORE container becomes visible
            // This ensures Alpine finds DOM already in correct state → no FOUC on expand
            var grid = document.getElementById('{{ $gridId }}');
            var chevron = document.getElementById('{{ $chevronId }}');
            if (grid) {
                grid.style.gridTemplateRows = savedOpen ? '1fr' : '0fr';
                grid.classList.toggle('is-open', Boolean(savedOpen));
                grid.setAttribute('aria-hidden', savedOpen ? 'false' : 'true');
                if (savedOpen) { grid.removeAttribute('inert'); } else { grid.setAttribute('inert', ''); }
            }
            if (chevron) chevron.style.transform = savedOpen ? 'none' : 'rotate(-90deg)';
        } catch(e) {}
    })();
</script>
@else
<script>
    (function() {
        // No persist: apply default open state immediately to prevent FOUC
        var grid = document.getElementById('{{ $gridId }}');
        var chevron = document.getElementById('{{ $chevronId }}');
        var open = {{ $open ? 'true' : 'false' }};
        if (grid) {
            grid.style.gridTemplateRows = open ? '1fr' : '0fr';
            grid.classList.toggle('is-open', Boolean(open));
            grid.setAttribute('aria-hidden', open ? 'false' : 'true');
            if (open) { grid.removeAttribute('inert'); } else { grid.setAttribute('inert', ''); }
        }
        if (chevron) chevron.style.transform = open ? 'none' : 'rotate(-90deg)';
    })();
</script>
@endif

