@php
    $searchModalI18n = [
        'filters' => [
            'all' => __('docs/search.filters.all'),
            'menu' => __('docs/search.filters.menu'),
            'database' => __('docs/search.filters.database'),
            'history' => __('docs/search.filters.history'),
            'pinned' => __('docs/search.filters.pinned'),
            'action' => __('docs/search.filters.action'),
        ],
        'history_subtitle' => __('docs/search.history.subtitle', ['url' => '']),
        'history_category' => __('docs/search.categories.history'),
        'history_section' => __('docs/search.sections.recent_pages'),
        'pinned_subtitle' => __('docs/search.pinned.subtitle'),
        'pinned_category' => __('docs/search.categories.pinned'),
        'pinned_section' => __('docs/search.sections.favorites'),
        'pinned_fallback_title' => __('docs/search.pinned.fallback_title', ['id' => '']),
        'pinned_fallback_subtitle' => __('docs/search.pinned.fallback_subtitle'),
        'database_category' => __('docs/search.categories.database'),
        'clear_history_toast' => __('docs/search.actions.clear_history_toast'),
    ];
@endphp

<vibe:modal id="global-search-modal" position="top" maxWidth="2xl" :dismissibleButton="false">
    <div x-data="globalSearchModal({
        catalogUrl: '{{ route('docs.search.catalog', ['locale' => app()->getLocale()]) }}',
        searchApiUrl: '{{ route('docs.search.query') }}',
        i18n: {{ Js::from($searchModalI18n) }}
    })" @open-modal.window="if ($event.detail === 'global-search-modal' || (Array.isArray($event.detail) && $event.detail[0] === 'global-search-modal')) { onModalOpen(); }" @open-search-modal.window="const d = document.getElementById('global-search-modal'); if (!d || !d.open) { $dispatch('open-modal', 'global-search-modal'); } else { onModalOpen(); }" class="flex flex-col">
        <vibe:modal.header class="p-0 gap-0 border-b border-border font-normal">
            <div class="relative px-4 sm:px-5 py-3 sm:py-3.5 bg-card">
                <div class="rounded-xl bg-muted/70 border border-border/70 focus-within:bg-muted focus-within:border-primary/40 transition-colors">
                    <vibe:input variant="ghost" size="lg" class="hover:bg-transparent focus-within:ring-0" x-ref="searchInput" x-model="query" @input="onQueryInput()" @keydown.down.prevent="nextItem()" @keydown.up.prevent="prevItem()" @keydown.enter.prevent="selectActiveItem()" @keydown.tab.prevent="cycleFilter()" @keydown.escape.prevent="$dispatch('close-modal', 'global-search-modal')" placeholder="{{ __('docs/search.placeholder') }}" autocomplete="off" spellcheck="false">
                    <x-slot:icon>
                        <template x-if="isLoadingDb">
                            <svg class="size-5 animate-spin text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </template>
                        <template x-if="!isLoadingDb">
                            <svg class="size-5 text-muted-foreground/70" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11.5" cy="11.5" r="9.5" />
                                <path d="M18.5 18.5L22 22" />
                            </svg>
                        </template>
                    </x-slot:icon>
                    <x-slot:trailingIcon>
                        <button x-show="query.length > 0" x-cloak type="button" @click="clearSearch()" class="p-1 rounded-md text-muted-foreground hover:text-foreground hover:bg-muted transition-colors cursor-pointer" aria-label="{{ __('docs/search.clear_search') }}" vibe:tooltip="{{ __('docs/search.clear_search') }}">
                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 5L5 19M19 19L5 5" />
                            </svg>
                        </button>
                    </x-slot:trailingIcon>
                    </vibe:input>
                </div>
            </div>

            {{-- Filter Category Pills --}}
            <div class="flex items-center gap-1 px-4 sm:px-5 py-2 border-t border-border/60 overflow-x-auto scrollbar bg-card text-xs select-none">
                <template x-for="filter in filterOptions" :key="filter.id">
                    <button type="button" @click="setFilter(filter.id)" class="inline-flex items-center justify-center gap-1.5 h-7 px-3 rounded-full text-xs transition-colors duration-150 shrink-0 cursor-pointer" :class="activeFilter === filter.id ?
                        'bg-primary text-primary-foreground shadow-xs font-semibold' :
                        'text-muted-foreground hover:text-foreground hover:bg-muted/70 font-medium'">
                        <span class="leading-none" x-text="filter.label"></span>
                        <span x-show="filter.count !== null && filter.count > 0" x-text="filter.count" class="text-[11px] font-medium tabular-nums leading-none" :class="activeFilter === filter.id ? 'text-primary-foreground/75' : 'text-muted-foreground/65'"></span>
                    </button>
                </template>
            </div>
        </vibe:modal.header>

        {{-- Modal Content: Results List Container --}}
        <vibe:modal.content x-ref="resultsContainer" class="p-2 sm:p-2.5 max-h-96 sm:max-h-104 space-y-1 scrollbar">
            {{-- When there are items --}}
            <template x-if="filteredItems.length > 0">
                <div class="flex flex-col gap-1">
                    <template x-for="(item, index) in filteredItems" :key="item.id || index">
                        <div :vibe:search:index="index" @click="selectItem(item)" @mouseenter="selectedIndex = index" class="relative overflow-hidden flex items-center gap-3 px-3 py-2.5 rounded-xl cursor-pointer transition-all duration-150 group/search-item" :class="selectedIndex === index ?
                            'bg-secondary text-foreground shadow-2xs ring-1 ring-border' :
                            'text-foreground/85 hover:bg-muted/50 hover:text-foreground'">
                            {{-- Icon container --}}
                            <div class="shrink-0 size-9 rounded-lg flex items-center justify-center transition-colors border" :class="selectedIndex === index ?
                                'bg-background text-foreground border-border shadow-2xs' :
                                'bg-muted/60 text-muted-foreground border-border/50 group-hover/search-item:text-foreground'">
                                <span x-html="renderIcon(item.icon, item.category)"></span>
                            </div>

                            {{-- Text Info --}}
                            <div class="flex-1 min-w-0">
                                <p class="text-xs sm:text-sm font-medium truncate tracking-tight text-foreground" :class="selectedIndex === index ? 'font-semibold' : ''" x-text="item.title"></p>
                                <p x-show="item.subtitle" class="text-[11px] sm:text-xs text-muted-foreground truncate mt-0.5" x-text="item.subtitle"></p>
                            </div>

                            {{-- Category Badge / Shortcut Badge --}}
                            <div class="shrink-0 flex items-center gap-1.5">
                                <template x-if="item.subCategory || item.section">
                                    <span class="hidden sm:inline-flex items-center h-5 px-2.5 rounded-full text-[10px] font-medium shrink-0 border transition-colors" :class="selectedIndex === index ? 'bg-background/80 text-secondary-foreground border-border/80' : 'bg-secondary text-secondary-foreground border-border/60'" x-text="item.subCategory || item.section"></span>
                                </template>

                                <template x-if="item.shortcut">
                                    <kbd class="hidden sm:inline-flex items-center h-5 px-2 text-[10px] font-mono rounded-full shrink-0 border transition-colors" :class="selectedIndex === index ? 'bg-background/80 text-secondary-foreground border-border/80' : 'bg-secondary text-secondary-foreground border-border/60'" x-text="item.shortcut"></kbd>
                                </template>

                                <span class="inline-flex items-center h-5 px-2.5 rounded-full text-[10px] font-semibold shrink-0 transition-colors" :class="getCategoryBadgeClass(item.category, selectedIndex === index)" x-text="item.category"></span>

                                {{-- Active Arrow Indicator --}}
                                <svg class="size-4 transition-transform shrink-0 opacity-0 group-hover/search-item:opacity-100" :class="selectedIndex === index ? 'opacity-100 translate-x-0.5 text-foreground' : 'text-muted-foreground'" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 5l7 7-7 7" />
                                </svg>
                            </div>
                        </div>
                    </template>
                </div>
            </template>

            {{-- Empty State --}}
            <template x-if="filteredItems.length === 0">
                <div class="py-12 px-4 text-center flex flex-col items-center justify-center">
                    <div class="size-12 rounded-full bg-muted flex items-center justify-center text-muted-foreground mb-3 shadow-inner border border-border/60">
                        <svg class="size-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11.5" cy="11.5" r="9.5" />
                            <path d="M18.5 18.5L22 22" />
                            <path d="M9 11.5h5" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-foreground">{{ __('docs/search.no_results.title') }}</h3>
                    <p class="text-xs text-muted-foreground max-w-xs mt-1">
                        {{ __('docs/search.no_results.desc_prefix') }}<span class="font-medium text-foreground" x-text="query"></span>{{ __('docs/search.no_results.desc_suffix') }}
                    </p>
                </div>
            </template>
        </vibe:modal.content>

        {{-- Modal Footer: Keyboard Controls & Hint --}}
        <vibe:modal.footer class="justify-between px-4 sm:px-5 py-2.5 text-[11px] select-none border-t border-border bg-card">
            <div class="flex items-center gap-3 text-muted-foreground">
                <span class="flex items-center gap-1">
                    <kbd class="font-mono bg-muted text-muted-foreground border border-border/70 rounded px-1.5 py-0.5 text-[10px]">↑</kbd>
                    <kbd class="font-mono bg-muted text-muted-foreground border border-border/70 rounded px-1.5 py-0.5 text-[10px]">↓</kbd>
                    <span>{{ __('docs/search.footer.navigation') }}</span>
                </span>
                <span class="flex items-center gap-1">
                    <kbd class="font-mono bg-muted text-muted-foreground border border-border/70 rounded px-1.5 py-0.5 text-[10px]">↵</kbd>
                    <span>{{ __('docs/search.footer.select') }}</span>
                </span>
                <span class="hidden sm:flex items-center gap-1">
                    <kbd class="font-mono bg-muted text-muted-foreground border border-border/70 rounded px-1.5 py-0.5 text-[10px]">Tab</kbd>
                    <span>{{ __('docs/search.footer.category') }}</span>
                </span>
                <span class="hidden sm:flex items-center gap-1">
                    <kbd class="font-mono bg-muted text-muted-foreground border border-border/70 rounded px-1.5 py-0.5 text-[10px]">ESC</kbd>
                    <span>{{ __('docs/search.footer.close') }}</span>
                </span>
            </div>

            <div class="flex items-center gap-2">
                <span x-text="filteredItems.length + ' {{ __('docs/search.footer.results') }}'"></span>
                <span class="text-border">•</span>
                <span class="font-medium text-foreground/80">{{ __('docs/search.footer.branding') }}</span>
            </div>
        </vibe:modal.footer>
    </div>
</vibe:modal>

<script data-navigate-once="true">
    function globalSearchModal(config) {
        return {
            query: '',
            activeFilter: 'all',
            selectedIndex: 0,
            isLoadingDb: false,
            i18n: config.i18n || {},
            catalogUrl: config.catalogUrl || '',
            catalogLoaded: Array.isArray(config.menuItems) && config.menuItems.length > 0,
            catalogLoading: false,
            allMenuItems: config.menuItems || [],
            allActionItems: config.actionItems || [],
            searchApiUrl: config.searchApiUrl || '/docs/blade/search/query',
            dbResults: [],
            historyItems: [],
            pinnedItems: [],
            debounceTimer: null,

            filterOptions: [
                { id: 'all', label: (config.i18n?.filters?.all || 'All'), count: null },
                { id: 'menu', label: (config.i18n?.filters?.menu || 'Menu'), count: null },
                { id: 'database', label: (config.i18n?.filters?.database || 'Database'), count: null },
                { id: 'history', label: (config.i18n?.filters?.history || 'History'), count: null },
                { id: 'pinned', label: (config.i18n?.filters?.pinned || 'Pinned'), count: null },
                { id: 'action', label: (config.i18n?.filters?.action || 'Actions'), count: null },
            ],

            init() {
                this.loadLocalData();
                window.addEventListener('vibeHistory:updated', () => {
                    this.loadHistory();
                });
            },

            ensureCatalogLoaded() {
                if (this.catalogLoaded || this.catalogLoading || !this.catalogUrl) return;
                window.__vibeDocsSearchCatalog = window.__vibeDocsSearchCatalog || {};
                const cached = window.__vibeDocsSearchCatalog[this.catalogUrl];
                if (cached) {
                    this.allMenuItems = cached.menuItems || [];
                    this.allActionItems = cached.actionItems || [];
                    this.catalogLoaded = true;
                    return;
                }
                this.catalogLoading = true;
                fetch(this.catalogUrl, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data && typeof data === 'object') {
                            window.__vibeDocsSearchCatalog[this.catalogUrl] = data;
                            this.allMenuItems = Array.isArray(data.menuItems) ? data.menuItems : [];
                            this.allActionItems = Array.isArray(data.actionItems) ? data.actionItems : [];
                            this.catalogLoaded = true;
                        }
                    })
                    .catch(err => {
                        console.error('Search catalog load failed:', err);
                    })
                    .finally(() => {
                        this.catalogLoading = false;
                    });
            },

            onModalOpen() {
                this.ensureCatalogLoaded();
                this.loadLocalData();
                this.selectedIndex = 0;
                setTimeout(() => {
                    requestAnimationFrame(() => {
                        if (this.$refs.searchInput) {
                            this.$refs.searchInput.focus();
                            this.$refs.searchInput.select();
                        }
                    });
                }, 70);
            },

            loadLocalData() {
                this.loadHistory();
                this.loadPinned();
            },

            loadHistory() {
                try {
                    const prefix = window.VIBE_PREFIX || 'vibe';
                    const raw = localStorage.getItem(prefix + '-page-history');
                    if (raw) {
                        const parsed = JSON.parse(raw);
                        if (Array.isArray(parsed)) {
                            // Deduplicate
                            const seen = new Set();
                            this.historyItems = parsed
                                .filter(item => {
                                    if (!item || !item.url || seen.has(item.url)) return false;
                                    seen.add(item.url);
                                    return true;
                                })
                                .slice(0, 10)
                                .map((item, idx) => ({
                                    id: 'history-' + idx,
                                    title: item.title || item.url,
                                    subtitle: (this.i18n.history_subtitle || '') + (item.url || ''),
                                    category: (this.i18n.history_category || 'History'),
                                    section: (this.i18n.history_section || 'Recent Pages'),
                                    url: item.url,
                                    icon: 'history',
                                    keywords: (item.title || '') + ' ' + (item.url || ''),
                                }));
                        }
                    } else {
                        this.historyItems = [];
                    }
                } catch (e) {
                    this.historyItems = [];
                }
            },

            loadPinned() {
                try {
                    const prefix = window.VIBE_PREFIX || 'vibe';
                    const raw = localStorage.getItem(prefix + '-nav');
                    let pinnedIds = [];
                    if (raw) {
                        const parsed = JSON.parse(raw);
                        if (Array.isArray(parsed)) {
                            const navData = parsed.find(n => n.id === 'sidebar-menu');
                            if (navData && Array.isArray(navData.pinned)) {
                                pinnedIds = navData.pinned;
                            }
                        }
                    }

                    // Extract items from DOM or match with allMenuItems
                    const pins = [];
                    pinnedIds.forEach((pinId, idx) => {
                        const el = document.querySelector(`[vibe\\:nav\\:pin-id="${pinId}"]`);
                        if (el) {
                            const title = el.getAttribute('vibe:nav:pin-title') || el.innerText.trim();
                            const href = el.getAttribute('href') || '#';
                            pins.push({
                                id: 'pinned-' + idx,
                                title: title,
                                subtitle: (this.i18n.pinned_subtitle || ''),
                                category: (this.i18n.pinned_category || 'Pinned'),
                                section: (this.i18n.pinned_section || 'Favorites'),
                                url: href,
                                icon: 'pin',
                                keywords: title + ' ' + href,
                            });
                        }
                    });

                    // Fallback: If no DOM elements found yet, check allMenuItems matching IDs
                    if (pins.length === 0 && pinnedIds.length > 0) {
                        pinnedIds.forEach((pinId, idx) => {
                            pins.push({
                                id: 'pinned-' + idx,
                                title: (this.i18n.pinned_fallback_title || '') + pinId,
                                subtitle: (this.i18n.pinned_fallback_subtitle || ''),
                                category: (this.i18n.pinned_category || 'Pinned'),
                                section: (this.i18n.pinned_section || 'Favorites'),
                                url: '#',
                                icon: 'pin',
                                keywords: pinId,
                            });
                        });
                    }

                    this.pinnedItems = pins;
                } catch (e) {
                    this.pinnedItems = [];
                }
            },

            onQueryInput() {
                this.ensureCatalogLoaded();
                this.selectedIndex = 0;
                clearTimeout(this.debounceTimer);

                const q = this.query.trim();
                if (q.length >= 1) {
                    this.debounceTimer = setTimeout(() => {
                        this.fetchDatabaseResults(q);
                    }, 250);
                } else {
                    this.dbResults = [];
                    this.isLoadingDb = false;
                }
            },

            fetchDatabaseResults(q) {
                this.isLoadingDb = true;
                const url = new URL(this.searchApiUrl, window.location.origin);
                url.searchParams.set('q', q);

                fetch(url.toString(), {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (Array.isArray(data)) {
                            this.dbResults = data.map(item => ({
                                id: item.id,
                                title: item.title,
                                subtitle: item.subtitle,
                                category: item.category || (this.i18n.database_category || 'Database'),
                                subCategory: item.subCategory,
                                url: item.url,
                                icon: item.icon || 'database',
                                keywords: item.title + ' ' + (item.subtitle || ''),
                            }));
                        } else {
                            this.dbResults = [];
                        }
                    })
                    .catch(err => {
                        console.error('Search query failed:', err);
                        this.dbResults = [];
                    })
                    .finally(() => {
                        this.isLoadingDb = false;
                    });
            },

            scoreSearchMatch(item, rawQuery) {
                const q = (rawQuery || '').toLowerCase().trim();
                if (!q) return 1;

                const title = (item.title || '').toLowerCase();
                const subtitle = (item.subtitle || '').toLowerCase();
                const keywords = (item.keywords || '').toLowerCase();
                const category = (item.category || '').toLowerCase();
                const section = (item.section || '').toLowerCase();
                const tokens = q.split(/\s+/).filter(Boolean);
                const keywordTokens = keywords.split(/[\s,]+/).filter(Boolean);
                const isWordStart = (text, term) => {
                    const idx = text.indexOf(term);
                    return idx === 0 || (idx > 0 && /[\s\-_\/(&.]/.test(text[idx - 1]));
                };

                let total = 0;
                for (const token of tokens) {
                    let s = 0;
                    if (title === token) s = 100;
                    else if (title.startsWith(token)) s = 85;
                    else if (isWordStart(title, token)) s = 70;
                    else if (title.includes(token)) s = 55;
                    else if (keywordTokens.includes(token)) s = 40;
                    else if (keywordTokens.some((k) => k.startsWith(token))) s = 30;
                    else if (isWordStart(subtitle, token)) s = 22;
                    else if (subtitle.includes(token)) s = 16;
                    else if (keywords.includes(token)) s = 12;
                    else if (category.includes(token) || section.includes(token)) s = 5;

                    if (s === 0) return 0;
                    total += s;
                }

                // Prefer exact full-query title matches when searching multi-word phrases
                if (tokens.length > 1) {
                    if (title === q) total += 40;
                    else if (title.startsWith(q)) total += 25;
                    else if (title.includes(q)) total += 15;
                }

                return total;
            },

            get filteredItems() {
                const q = this.query.toLowerCase().trim();
                let list = [];

                if (q === '') {
                    // Empty query: provide curated default list
                    if (this.activeFilter === 'menu') {
                        list = this.allMenuItems;
                    } else if (this.activeFilter === 'database') {
                        list = this.dbResults;
                    } else if (this.activeFilter === 'history') {
                        list = this.historyItems;
                    } else if (this.activeFilter === 'pinned') {
                        list = this.pinnedItems;
                    } else if (this.activeFilter === 'action') {
                        list = this.allActionItems;
                    } else {
                        // 'all': blend top history, pinned, recommended menus, and quick actions
                        list = [
                            ...this.pinnedItems.slice(0, 3),
                            ...this.historyItems.slice(0, 3),
                            ...this.allActionItems.slice(0, 3),
                            ...this.allMenuItems.slice(0, 6),
                        ];
                    }
                } else {
                    const rankItems = (items) => items
                        .map((item, idx) => ({ item, idx, score: this.scoreSearchMatch(item, q) }))
                        .filter((entry) => entry.score > 0);

                    let pool = [];
                    if (this.activeFilter === 'menu') {
                        pool = rankItems(this.allMenuItems);
                    } else if (this.activeFilter === 'database') {
                        pool = this.dbResults.map((item, idx) => ({ item, idx, score: Math.max(this.scoreSearchMatch(item, q), 20) }));
                    } else if (this.activeFilter === 'history') {
                        pool = rankItems(this.historyItems);
                    } else if (this.activeFilter === 'pinned') {
                        pool = rankItems(this.pinnedItems);
                    } else if (this.activeFilter === 'action') {
                        pool = rankItems(this.allActionItems);
                    } else {
                        // All sources, keeping database API results even when fields differ from catalog items
                        const dbEntries = this.dbResults.map((item, idx) => ({
                            item,
                            idx: 10000 + idx,
                            score: Math.max(this.scoreSearchMatch(item, q), 20),
                        }));
                        pool = [
                            ...rankItems(this.allMenuItems),
                            ...dbEntries,
                            ...rankItems(this.historyItems),
                            ...rankItems(this.pinnedItems),
                            ...rankItems(this.allActionItems),
                        ];
                    }

                    pool.sort((a, b) => {
                        if (b.score !== a.score) return b.score - a.score;
                        const lenA = (a.item.title || '').length;
                        const lenB = (b.item.title || '').length;
                        if (lenA !== lenB) return lenA - lenB;
                        return a.idx - b.idx;
                    });

                    list = pool.map((entry) => entry.item);
                }

                // Update filter counts dynamically
                this.updateFilterCounts(q);

                return list;
            },

            updateFilterCounts(q) {
                const countMatch = (item) => !q || this.scoreSearchMatch(item, q) > 0;

                const menuCount = this.allMenuItems.filter(countMatch).length;
                const dbCount = this.dbResults.length;
                const histCount = this.historyItems.filter(countMatch).length;
                const pinCount = this.pinnedItems.filter(countMatch).length;
                const actCount = this.allActionItems.filter(countMatch).length;

                this.filterOptions[1].count = menuCount;
                this.filterOptions[2].count = dbCount;
                this.filterOptions[3].count = histCount;
                this.filterOptions[4].count = pinCount;
                this.filterOptions[5].count = actCount;
            },

            setFilter(filterId) {
                this.activeFilter = filterId;
                this.selectedIndex = 0;
                this.scrollToSelected();
            },

            cycleFilter() {
                const filters = ['all', 'menu', 'database', 'history', 'pinned', 'action'];
                const curIdx = filters.indexOf(this.activeFilter);
                const nextIdx = (curIdx + 1) % filters.length;
                this.setFilter(filters[nextIdx]);
            },

            clearSearch() {
                this.query = '';
                this.dbResults = [];
                this.selectedIndex = 0;
                if (this.$refs.searchInput) {
                    this.$refs.searchInput.focus();
                }
            },

            nextItem() {
                if (this.filteredItems.length === 0) return;
                this.selectedIndex = (this.selectedIndex + 1) % this.filteredItems.length;
                this.scrollToSelected();
            },

            prevItem() {
                if (this.filteredItems.length === 0) return;
                this.selectedIndex = (this.selectedIndex - 1 + this.filteredItems.length) % this.filteredItems.length;
                this.scrollToSelected();
            },

            scrollToSelected() {
                this.$nextTick(() => {
                    if (!this.$refs.resultsContainer) return;
                    const activeEl = this.$refs.resultsContainer.querySelector(`[vibe\\:search\\:index="${this.selectedIndex}"]`);
                    if (activeEl) {
                        activeEl.scrollIntoView({
                            block: 'nearest',
                            behavior: 'smooth'
                        });
                    }
                });
            },

            selectActiveItem() {
                if (this.filteredItems.length > 0 && this.filteredItems[this.selectedIndex]) {
                    this.selectItem(this.filteredItems[this.selectedIndex]);
                }
            },

            selectItem(item) {
                if (!item) return;

                // Close the modal
                this.$dispatch('close-modal', 'global-search-modal');

                // Execute action if action property exists
                if (item.action) {
                    if (item.action === 'toggleTheme') {
                        if (window.VibeTheme) {
                            window.VibeTheme.toggle();
                        } else {
                            document.documentElement.classList.toggle('dark');
                        }
                    } else if (item.action === 'toggleFullscreen') {
                        if (!document.fullscreenElement) {
                            document.documentElement.requestFullscreen().catch(() => {});
                        } else {
                            document.exitFullscreen().catch(() => {});
                        }
                    } else if (item.action === 'clearHistory') {
                        const prefix = window.VIBE_PREFIX || 'vibe';
                        localStorage.removeItem(prefix + '-page-history');
                        this.historyItems = [];
                        window.dispatchEvent(new CustomEvent('vibeHistory:updated'));
                        if (window.vibeToast) {
                            window.vibeToast({
                                type: 'success',
                                message: (this.i18n.clear_history_toast || 'History cleared'),
                            });
                        }
                    }
                    return;
                }

                // If item has a URL, navigate
                if (item.url && item.url !== '#') {
                    const curIsReact = window.location.pathname.startsWith('/docs/react');
                    const nextIsReact = String(item.url).includes('/docs/react');
                    if (curIsReact === nextIsReact && window.Livewire && window.Livewire.navigate) {
                        window.Livewire.navigate(item.url);
                    } else {
                        window.location.href = item.url;
                    }
                }
            },

            getCategoryBadgeClass(category, isActive = false) {
                return 'bg-primary text-primary-foreground shadow-2xs';
            },

            renderIcon(iconName, category) {
                switch (iconName) {
                    case 'book':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><path d="M6 6h10M6 10h10"/></svg>`;
                    case 'download':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12m-4-4 4 4 4-4"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>`;
                    case 'folder':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"/></svg>`;
                    case 'lock':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>`;
                    case 'shield':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>`;
                    case 'clock':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>`;
                    case 'key':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6M15.5 7.5l3 3M18.5 4.5l3 3"/></svg>`;
                    case 'form':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>`;
                    case 'input':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="6" y1="12" x2="10" y2="12"/></svg>`;
                    case 'hash':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="9" x2="20" y2="9"/><line x1="4" y1="15" x2="20" y2="15"/><line x1="10" y1="3" x2="8" y2="21"/><line x1="16" y1="3" x2="14" y2="21"/></svg>`;
                    case 'currency':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M14.8 9A2 2 0 0 0 13 8h-2a2 2 0 0 0 0 4h2a2 2 0 0 1 0 4h-2a2 2 0 0 1-1.8-1M12 6v2m0 8v2"/></svg>`;
                    case 'phone':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>`;
                    case 'textarea':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22C17.523 22 22 17.523 22 12S17.523 2 12 2 2 6.477 2 12c0 1.6.376 3.112 1.043 4.453.178.356.237.763.134 1.148l-.595 2.226c-.259.966.625 1.85 1.591 1.592l2.226-.596c.385-.103.792-.044 1.148.134A9.957 9.957 0 0 0 12 22Z"/><path d="M8 10.5h8M8 14h5.5"/></svg>`;
                    case 'select':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="4"/><path d="M8 12h.01M12 12h.01M16 12h.01"/></svg>`;
                    case 'check':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 12 2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg>`;
                    case 'radio':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="4"/></svg>`;
                    case 'toggle':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="12" x="2" y="6" rx="6"/><circle cx="16" cy="12" r="2.5"/></svg>`;
                    case 'slider':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="12" x2="20" y2="12"/><circle cx="14" cy="12" r="3"/></svg>`;
                    case 'calendar':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>`;
                    case 'upload':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>`;
                    case 'button':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="4"/><line x1="8" y1="12" x2="16" y2="12"/></svg>`;
                    case 'swipe':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="10" rx="5"/><circle cx="8" cy="12" r="2.5"/><path d="m14 12 2 0"/><path d="m15 10 2 2-2 2"/></svg>`;
                    case 'eye':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>`;
                    case 'badge':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4.7 16.1C3.2 14.6 2.4 13.8 2.1 12.8c-.3-1 0-2.1.5-4.2l.3-1.2C3.3 5.6 3.5 4.7 4.1 4.1c.6-.6 1.5-.8 3.3-1.2l1.2-.3c2.1-.5 3.2-.7 4.2-.5 1 .3 1.8 1.1 3.3 2.6l1.8 1.8c2.7 2.7 4 4.1 4 5.7 0 1.7-1.3 3-4 5.7-2.7 2.7-4 4-5.7 4-1.7 0-3-1.3-5.7-4L4.7 16.1Z"/><circle cx="8.6" cy="8.9" r="2"/></svg>`;
                    case 'image':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>`;
                    case 'card':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>`;
                    case 'grid':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>`;
                    case 'header':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/></svg>`;
                    case 'nav':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><line x1="9" y1="3" x2="9" y2="21"/></svg>`;
                    case 'breadcrumb':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>`;
                    case 'table':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18M9 21V9M15 21V9"/></svg>`;
                    case 'alert':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>`;
                    case 'toast':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>`;
                    case 'modal':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><line x1="3" y1="8" x2="21" y2="8"/><line x1="7" y1="5.5" x2="7.01" y2="5.5"/><line x1="10" y1="5.5" x2="10.01" y2="5.5"/></svg>`;
                    case 'sheet':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><line x1="15" y1="3" x2="15" y2="21"/></svg>`;
                    case 'tabs':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M4 12h16M4 18h7"/></svg>`;
                    case 'accordion':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m7 15 5 5 5-5M7 9l5-5 5 5"/></svg>`;
                    case 'stepper':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="3"/><circle cx="18" cy="18" r="3"/><path d="M6 9v3a3 3 0 0 0 3 3h6"/></svg>`;
                    case 'todo':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/><path d="m9 12 2 2 4-4"/></svg>`;
                    case 'calendar':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>`;
                    case 'chat':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>`;
                    case 'code':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>`;
                    case 'clipboard':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/></svg>`;
                    case 'qrcode':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><path d="M21 21v.01"/><path d="M12 7v3a2 2 0 0 1-2 2H7"/><path d="M3 12h.01"/><path d="M12 3h.01"/><path d="M12 16v.01"/><path d="M16 12h1"/><path d="M21 12v.01"/><path d="M12 21v-1"/></svg>`;
                    case 'editable':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>`;
                    case 'dashboard':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>`;
                    case 'context':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 7H4M15 12H4M9 17H4"/></svg>`;
                    case 'dropdown':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 9l-7 6-7-6"/></svg>`;
                    case 'popover':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>`;
                    case 'tooltip':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="10" x="3" y="4" rx="2"/><path d="m10 14 2 3 2-3"/></svg>`;
                    case 'list':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>`;
                    case 'user':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="9" r="3"/><circle cx="12" cy="12" r="10"/><path d="M17.969 20C17.81 17.109 16.925 15 12 15s-5.81 2.109-5.969 5"/></svg>`;
                    case 'chart':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>`;
                    case 'history':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>`;
                    case 'pin':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 22l4.653-4.658M19.072 8.036L15.99 4.95C13.882 2.84 12.829 1.786 11.697 2.036c-1.131.25-1.644 1.65-2.67 4.45L8.332 8.382c-.273.746-.41 1.12-.656 1.408a2.5 2.5 0 0 1-.374.345c-.308.222-.69.327-1.457.538-1.726.476-2.589.714-2.914 1.279a1.5 1.5 0 0 0-.212.803c.004.652.637 1.286 1.903 2.553l4.117 4.12c1.274 1.276 1.911 1.914 2.567 1.915a1.5 1.5 0 0 0 .788-.208c.57-.325.809-1.195 1.288-2.934.21-.764.315-1.147.536-1.455.097-.134.209-.257.334-.366.286-.248.657-.387 1.399-.666l1.917-.72c2.77-1.04 4.154-1.56 4.398-2.69.244-1.128-.802-2.175-2.894-4.269Z"/></svg>`;
                    case 'theme':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22C17.523 22 22 17.523 22 12c0-.463-.693-.539-.933-.143C19.929 13.74 17.862 15 15.5 15 11.91 15 9 12.09 9 8.5c0-2.362 1.26-4.429 3.143-5.567.396-.24.32-.933-.143-.933C6.477 2 2 6.477 2 12c0 5.523 4.477 10 10 10Z"/></svg>`;
                    case 'globe':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><ellipse cx="12" cy="12" rx="4" ry="10"/><path d="M2 12h20"/></svg>`;
                    case 'settings':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M13.765 2.152C13.398 2 12.932 2 12 2c-.932 0-1.398 0-1.765.152a2.6 2.6 0 0 0-1.083.916 3.6 3.6 0 0 1-.143.864c-.02.557-.306 1.074-.79 1.353-.483.279-1.073.268-1.566.008a3.2 3.2 0 0 0-.82-.308 2.6 2.6 0 0 0-1.478.396 6.3 6.3 0 0 0-1.015 1.453c-.466.807-.7 1.21-.752 1.605a2.6 2.6 0 0 0 .396 1.478c.148.193.355.354.676.556.473.297.777.803.777 1.361s-.304 1.064-.777 1.361c-.321.202-.529.363-.676.556a2.6 2.6 0 0 0-.396 1.478c.052.395.286.798.752 1.605.466.807.7 1.21 1.015 1.453a2.6 2.6 0 0 0 1.478.396 3.2 3.2 0 0 0 .82-.308c.493-.26 1.083-.27 1.566.008.483.279.77.796.79 1.353.014.38.05.64.143.864a2.6 2.6 0 0 0 1.083.916C10.602 22 11.068 22 12 22c.932 0 1.398 0 1.765-.152a2.6 2.6 0 0 0 1.083-.916c.092-.224.129-.484.143-.864.02-.557.306-1.074.79-1.353.483-.279 1.073-.268 1.566-.008.336.177.58.276.82.308a2.6 2.6 0 0 0 1.479-.396c.315-.242.549-.646 1.014-1.453.466-.807.7-1.21.752-1.605a2.6 2.6 0 0 0-.396-1.478c-.148-.193-.355-.354-.676-.556a1.6 1.6 0 0 1-.777-1.361c0-.558.304-1.064.777-1.361.321-.202.528-.363.676-.556a2.6 2.6 0 0 0 .396-1.478c-.052-.395-.286-.798-.752-1.605-.465-.807-.7-1.21-1.014-1.453a2.6 2.6 0 0 0-1.479-.396 3.2 3.2 0 0 0-.82.308c-.493.26-1.083.27-1.566-.008-.483-.279-.77-.796-.79-1.353-.014-.38-.05-.64-.143-.864a2.6 2.6 0 0 0-1.083-.916Z"/></svg>`;
                    case 'fullscreen':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3H5a2 2 0 0 0-2 2v4M15 3h4a2 2 0 0 1 2 2v4M9 21H5a2 2 0 0 1-2-2v-4M15 21h4a2 2 0 0 0 2-2v-4"/></svg>`;
                    case 'trash':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9.17 4a3.001 3.001 0 0 1 5.66 0M20.5 6H3.5m15.333 2.5l-.46 6.899c-.177 2.655-.265 3.983-1.13 4.792C16.378 21 15.047 21 12.387 21h-.774c-2.66 0-3.991 0-4.856-.809-.865-.809-.953-2.137-1.13-4.792L5.167 8.5M9.5 11l.5 5m4.5-5l-.5 5"/></svg>`;
                    case 'database':
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>`;
                    default:
                        return `<svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11.5" cy="11.5" r="9.5"/><path d="M18.5 18.5L22 22"/></svg>`;
                }
            }
        };
    }
</script>
