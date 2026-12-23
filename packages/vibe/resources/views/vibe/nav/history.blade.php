@blaze

@props([
    'title' => __('vibe/nav.history'),
    'open' => true,
    'persist' => true,
])

@php
    $historyId = 'vibe-nav-history-' . Str::random(6);
    $gridId = 'nav-history-grid-' . Str::random(6);
    $chevronId = 'nav-history-chevron-' . Str::random(6);
    $itemsId = 'nav-history-items-' . Str::random(6);
@endphp

<div id="{{ $historyId }}" vibe:nav:history-container style="display: none;" {{ $attributes->twMerge(['class' => 'vibe-nav-history vibe-nav-history-container w-full flex flex-col group-[.is-minified]/sheet:border-none']) }} x-data="(function() {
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
                     if (navItem && navItem.labels && navItem.labels['_history'] !== undefined) {
                         defaultOpen = navItem.labels['_history'];
                     }
                 }
             }
         } catch(e) {} @endif
    return {
        open: defaultOpen,
        ready: false,
        itemCount: 0,
        maxHistory: 10,
        init() {
            try {
                this.maxHistory = (window.VIBE_HISTORY_CONFIG || {}).display_limit ?? 10;
            } catch(e) {}

            var container = document.getElementById('{{ $historyId }}');
            var foucPopulated = container && typeof container._vibeFoucPopulated === 'number' ? container._vibeFoucPopulated : -1;

            if (foucPopulated >= 0) {
                this.itemCount = foucPopulated;
            } else {
                this.renderHistory();
            }

            this.$nextTick(() => { this.ready = true; });

            @if ($persist)
            let key = (window.VIBE_PREFIX || 'vibe') + '-nav';
            this.$watch('open', val => {
                let stored = localStorage.getItem(key);
                let data = [];
                if (stored) { try { let p = JSON.parse(stored); if (Array.isArray(p)) data = p; } catch(e) {} }
                let navEl = this.$el.closest('nav');
                let navId = navEl ? (navEl.getAttribute('vibe:nav:id') || navEl.id) : 'sidebar-menu';
                let index = data.findIndex(i => i.id === navId);
                let existing = index !== -1 ? data[index] : { id: navId, pinned: [], groups: {}, labels: {} };
                if (!existing.labels) existing.labels = {};
                existing.labels['_history'] = val;
                if (index !== -1) { data[index] = existing; } else { data.push(existing); }
                localStorage.setItem(key, JSON.stringify(data));
            });
            @endif

            window.addEventListener('vibeHistory:updated', () => { this.renderHistory(); });
            this.$watch(() => {
                try { return window.Alpine.store('vibeHistory')?.items?.length; } catch(e) { return 0; }
            }, () => { this.renderHistory(); });
        },
        clearAllHistory() {
            try {
                var prefix = window.VIBE_PREFIX || 'vibe';
                localStorage.removeItem(prefix + '-page-history');
                if (window.Alpine && window.Alpine.store('vibeHistory')) {
                    window.Alpine.store('vibeHistory').items = [];
                }
                this.renderHistory();
            } catch(e) {}
        },
        renderHistory() {
            try {
                var prefix = window.VIBE_PREFIX || 'vibe';
                var raw = localStorage.getItem(prefix + '-page-history');
                var items = [];
                if (raw) { var p = JSON.parse(raw); if (Array.isArray(p)) items = p; }

                // Deduplicate items by URL
                var seen = new Set();
                items = items.filter(function(item) {
                    if (!item || !item.url) return false;
                    if (seen.has(item.url)) return false;
                    seen.add(item.url);
                    return true;
                });

                items = items.slice(0, this.maxHistory);
                var wrapper = document.getElementById('{{ $itemsId }}');
                var container = document.getElementById('{{ $historyId }}');
                var currentUrl = window.location.pathname + window.location.search;
                var self = this;
                if (window.VibeHistoryBuilder && wrapper) {
                    window.VibeHistoryBuilder.render(wrapper, items, currentUrl, function() {
                        self.renderHistory();
                    }, @js(__('vibe/nav.remove_from_history')));
                }
                this.itemCount = items.length;
                if (container) {
                    container.style.display = items.length > 0 ? '' : 'none';
                    container._vibeFoucPopulated = items.length;
                }
            } catch(e) {
                this.itemCount = 0;
            }
        }
    };
})()">
    {{-- Label / Toggle Header --}}
    <div class="minified:hidden! flex items-center justify-between w-full py-1 text-[11px] font-semibold text-muted-foreground uppercase tracking-wider group/nav-label select-none">
        <button type="button" @click="open = !open" :aria-expanded="open ? 'true' : 'false'" aria-controls="{{ $gridId }}" class="flex items-center gap-2 hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-sm cursor-pointer flex-1 min-w-0">
            <svg id="{{ $chevronId }}" aria-hidden="true" class="vibe-nav-chevron size-3 shrink-0" :class="{ 'is-ready': ready }" style="transform: {{ $open ? 'none' : 'rotate(-90deg)' }};" x-bind:style="`transform: ${open ? 'none' : 'rotate(-90deg)'}`" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 9l-7 6-7-6" />
            </svg>
            <span class="whitespace-nowrap truncate">{{ $title }}</span>
        </button>

        <div class="inline-grid items-center justify-items-end shrink-0 mr-2 h-6">
            <!-- Trash icon (fades in on hover/focus without changing box dimensions) -->
            <button type="button" @click.stop="clearAllHistory()" title="{{ __('vibe/nav.clear_history') }}" aria-label="{{ __('vibe/nav.clear_history') }}" class="col-start-1 row-start-1 inline-flex items-center justify-center size-6 hover:text-destructive rounded cursor-pointer opacity-0 pointer-events-none group-hover/nav-label:opacity-100 group-hover/nav-label:pointer-events-auto group-focus-within/nav-label:opacity-100 group-focus-within/nav-label:pointer-events-auto focus-visible:opacity-100 focus-visible:pointer-events-auto focus-visible:outline-2 focus-visible:outline-ring transition-opacity duration-150">
                <svg class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 7h16M10 11v6M14 11v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3" />
                </svg>
            </button>
            <!-- Counter (fades out on hover/focus without collapsing layout space) -->
            <span vibe:nav:history-counter x-show="maxHistory > 0" x-text="itemCount + ' / ' + maxHistory" class="vibe-nav-history-counter col-start-1 row-start-1 inline-flex items-center h-6 font-normal normal-case tracking-normal text-muted-foreground text-[10px] leading-none transition-opacity duration-150 group-hover/nav-label:opacity-0 group-focus-within/nav-label:opacity-0 pointer-events-none"></span>
        </div>
    </div>

    {{-- Animated Grid Container --}}
    <div id="{{ $gridId }}" class="vibe-nav-collapsible {{ $open ? 'is-open ' : '' }}group-[.is-minified]/sheet:grid-rows-[1fr]!" :class="{ 'is-open': open, 'is-ready': ready }" aria-hidden="{{ $open ? 'false' : 'true' }}" :aria-hidden="(!open && !(typeof state !== 'undefined' && state === 'minified')) ? 'true' : 'false'" @if(!$open) inert @endif :inert="!open && !(typeof state !== 'undefined' && state === 'minified')" style="grid-template-rows: {{ $open ? '1fr' : '0fr' }};" x-bind:style="`grid-template-rows: ${open ? '1fr' : '0fr'}`">
        <div class="vibe-nav-collapsible-inner group-[.is-minified]/sheet:overflow-visible">
            <div id="{{ $itemsId }}" class="vibe-nav-collapsible-content flex flex-col gap-0.5 pt-0.5 pb-1"></div>
        </div>
    </div>
</div>

@pushOnce('head', 'vibe-history-builder-script')
<script data-navigate-once="true">
    if (!window.VibeHistoryBuilder) {
        window.VibeHistoryBuilder = {
            clockSvg: '<svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10" /><path d="M12 6v6l4 2" /></svg>',
            createSvgIcon: function(cls, paths) {
                var ns = 'http://www.w3.org/2000/svg';
                var svg = document.createElementNS(ns, 'svg');
                svg.setAttribute('class', cls);
                svg.setAttribute('aria-hidden', 'true');
                svg.setAttribute('viewBox', '0 0 24 24');
                svg.setAttribute('fill', 'none');
                svg.setAttribute('stroke', 'currentColor');
                svg.setAttribute('stroke-width', '1.5');
                svg.setAttribute('stroke-linecap', 'round');
                svg.setAttribute('stroke-linejoin', 'round');
                paths.forEach(function(def) {
                    var node = document.createElementNS(ns, def[0]);
                    Object.keys(def[1]).forEach(function(k) { node.setAttribute(k, def[1][k]); });
                    svg.appendChild(node);
                });
                return svg;
            },
            render: function(wrapper, items, currentUrl, onDeleted, removeLabel) {
                if (!wrapper) return;
                wrapper.replaceChildren();
                var delLabel = removeLabel || (window.VibeCommonI18n && window.VibeCommonI18n.delete) || 'Remove from history';
                var minCls = 'group-[.is-minified]/sheet:w-11 group-[.is-minified]/sheet:h-11 group-[.is-minified]/sheet:rounded-lg group-[.is-minified]/sheet:px-0 group-[.is-minified]/sheet:justify-center group-[.is-minified]/sheet:mx-auto';
                items.forEach(function(item) {
                    var safeHref = (!window.VibeCore || window.VibeCore.isSafeUrl(item.url)) ? item.url : '#';
                    var isActive = currentUrl === item.url;
                    var row = document.createElement('div');
                    row.className = 'group/nav-item relative flex items-center gap-1 rounded-md w-full ' +
                        (isActive ? 'bg-muted text-foreground font-semibold'
                                  : 'text-muted-foreground hover:bg-muted hover:text-foreground');

                    var a = document.createElement('a');
                    a.href = safeHref;
                    if (isActive) a.setAttribute('aria-current', 'page');
                    a.setAttribute('vibe:nav:pin-title', item.title || item.url);
                    a.setAttribute('vibe:nav:tooltip', item.title || item.url);
                    a.className = 'flex items-center flex-1 min-w-0 px-2.5 py-1.5 min-h-7 rounded-md text-xs font-medium relative focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring cursor-pointer ' + minCls;

                    a.addEventListener('click', function(e) {
                        e.preventDefault();
                        if (safeHref === '#') return;
                        if (window.Livewire && window.Livewire.navigate) {
                            window.Livewire.navigate(safeHref);
                        } else {
                            window.location.href = safeHref;
                        }
                    });

                    var iconSpan = document.createElement('span');
                    iconSpan.className = 'shrink-0 flex items-center justify-center size-4 text-muted-foreground group-hover/nav-item:text-foreground';
                    if (item.icon && window.VibeCore) {
                        window.VibeCore.setSafeHtml(iconSpan, item.icon);
                    }
                    if (!iconSpan.firstElementChild) {
                        iconSpan.replaceChildren(window.VibeHistoryBuilder.createSvgIcon('size-3.5', [
                            ['circle', { cx: '12', cy: '12', r: '10' }],
                            ['path', { d: 'M12 6v6l4 2' }],
                        ]));
                    }
                    a.appendChild(iconSpan);

                    var labelDiv = document.createElement('div');
                    labelDiv.className = 'flex flex-1 min-w-0 w-full items-center overflow-hidden max-w-[100vw] opacity-100 ml-2.5 group-[.is-minified]/sheet:hidden';
                    var labelSpan = document.createElement('span');
                    labelSpan.className = 'whitespace-nowrap truncate text-xs';
                    labelSpan.textContent = item.title || item.url;
                    labelDiv.appendChild(labelSpan);
                    a.appendChild(labelDiv);

                    row.appendChild(a);

                    // Delete single item button (sibling outside <a> with >=24x24px target size)
                    var delBtn = document.createElement('button');
                    delBtn.type = 'button';
                    delBtn.setAttribute('vibe:nav:history-delete', 'true');
                    delBtn.title = delLabel;
                    delBtn.setAttribute('aria-label', delLabel);
                    delBtn.className = 'vibe-nav-history-delete inline-flex items-center justify-center size-6 mr-1 rounded hover:bg-background/60 text-muted-foreground hover:text-foreground shrink-0 opacity-0 pointer-events-none group-hover/nav-item:opacity-100 group-hover/nav-item:pointer-events-auto group-focus-within/nav-item:opacity-100 group-focus-within/nav-item:pointer-events-auto focus-visible:opacity-100 focus-visible:pointer-events-auto transition-opacity duration-150 group-[.is-minified]/sheet:hidden cursor-pointer [@media(hover:none)]:opacity-100 [@media(hover:none)]:pointer-events-auto';
                    delBtn.replaceChildren(window.VibeHistoryBuilder.createSvgIcon('size-3.5 pointer-events-none', [
                        ['path', { d: 'M19 5L5 19M19 19L5 5' }],
                    ]));
                    
                    var handleDelete = function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        e.stopImmediatePropagation();
                        try {
                            var prefix = window.VIBE_PREFIX || 'vibe';
                            var raw = localStorage.getItem(prefix + '-page-history');
                            if (raw) {
                                var all = JSON.parse(raw);
                                if (Array.isArray(all)) {
                                    all = all.filter(function(h) { return h.url !== item.url; });
                                    localStorage.setItem(prefix + '-page-history', JSON.stringify(all));
                                    if (window.Alpine && window.Alpine.store('vibeHistory')) {
                                        window.Alpine.store('vibeHistory').items = all;
                                    }
                                }
                            }
                            if (typeof onDeleted === 'function') onDeleted();
                        } catch(err) {}
                    };

                    delBtn.addEventListener('click', handleDelete, true);
                    delBtn.addEventListener('mousedown', function(e) { e.stopPropagation(); }, true);
                    row.appendChild(delBtn);

                    wrapper.appendChild(row);
                });
            }
        };
    }
</script>
@endPushOnce

<script>
    (function() {
        try {
            var prefix = window.VIBE_PREFIX || 'vibe';
            var cfg = window.VIBE_HISTORY_CONFIG || {};
            var maxHistory = cfg.display_limit ?? 10;

            var raw = localStorage.getItem(prefix + '-page-history');
            if (!raw) return;
            var items = JSON.parse(raw);
            if (!Array.isArray(items) || items.length === 0) return;

            // Deduplicate items by URL
            var seen = new Set();
            items = items.filter(function(item) {
                if (!item || !item.url) return false;
                if (seen.has(item.url)) return false;
                seen.add(item.url);
                return true;
            });

            items = items.slice(0, maxHistory);

            var container = document.getElementById('{{ $historyId }}');
            var wrapper = document.getElementById('{{ $itemsId }}');
            if (!container || !wrapper) return;

            var currentUrl = window.location.pathname + window.location.search;
            if (window.VibeHistoryBuilder) {
                window.VibeHistoryBuilder.render(wrapper, items, currentUrl, null, @js(__('vibe/nav.remove_from_history')));
            }

            // Counter (anti-FOUC untuk teks "X / max")
            var counter = container.querySelector('.vibe-nav-history-counter, [vibe\\:nav\\:history-counter]');
            if (counter) counter.textContent = items.length + ' / ' + maxHistory;

            // Tampilkan container — items sudah ada, zero flash
            container._vibeFoucPopulated = items.length;
            container.style.display = '';

            // Restore open/closed state
            @if ($persist)
            try {
                var navKey = prefix + '-nav';
                var navStored = localStorage.getItem(navKey);
                if (navStored) {
                    var navData = JSON.parse(navStored);
                    if (Array.isArray(navData)) {
                        var navEl = document.getElementById('{{ $gridId }}')?.closest('nav');
                        var navId = navEl ? (navEl.getAttribute('vibe:nav:id') || navEl.id) : 'sidebar-menu';
                        var navItem = navData.find(function(i) { return i.id === navId; });
                        if (navItem && navItem.labels && navItem.labels['_history'] !== undefined) {
                            var saved = navItem.labels['_history'];
                            var grid = document.getElementById('{{ $gridId }}');
                            var chevron = document.getElementById('{{ $chevronId }}');
                            if (saved === false && grid) {
                                grid.style.gridTemplateRows = '0fr';
                                grid.classList.remove('is-open');
                                grid.setAttribute('aria-hidden', 'true');
                                grid.setAttribute('inert', '');
                                if (chevron) chevron.style.transform = 'rotate(-90deg)';
                            } else if (saved === true && grid) {
                                grid.style.gridTemplateRows = '1fr';
                                grid.classList.add('is-open');
                                grid.setAttribute('aria-hidden', 'false');
                                grid.removeAttribute('inert');
                                if (chevron) chevron.style.transform = 'none';
                            }
                        }
                    }
                }
            } catch(e2) {}
            @endif

        } catch(e) {}
    })();
</script>
