<div class="vibe-calendar-header flex flex-col gap-3 p-3.5 sm:p-4 border-b border-border/80">
    <div class="flex flex-wrap items-center justify-between gap-2.5">
        <div class="flex flex-wrap items-center gap-2.5 min-w-0">
            <vibe:button.group :attached="true" variant="attached" aria-label="{{ $i18n['navigation_label'] ?? 'Calendar navigation' }}">
                <vibe:button
                    type="button"
                    variant="surface"
                    size="icon-sm"
                    :x-data="false"
                    @click="navigatePeriod(-1)"
                    aria-label="{{ $i18n['previous'] ?? 'Previous period' }}"
                    title="{{ $i18n['previous'] ?? 'Previous period' }}"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                </vibe:button>

                @if ($showTodayButton)
                    <vibe:button
                        type="button"
                        variant="surface"
                        size="sm"
                        :x-data="false"
                        @click="goToday()"
                    >
                        {{ $i18n['today'] ?? 'Today' }}
                    </vibe:button>
                @endif

                <vibe:button
                    type="button"
                    variant="surface"
                    size="icon-sm"
                    :x-data="false"
                    @click="navigatePeriod(1)"
                    aria-label="{{ $i18n['next'] ?? 'Next period' }}"
                    title="{{ $i18n['next'] ?? 'Next period' }}"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </vibe:button>
            </vibe:button.group>

            <h2 aria-live="polite" aria-atomic="true" class="text-sm sm:text-base font-semibold tracking-tight text-foreground truncate" x-text="periodTitle"></h2>

            @if (isset($headerStart) && $headerStart->isNotEmpty())
                <div class="flex items-center gap-1.5">{{ $headerStart }}</div>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if ($searchable)
                <div class="relative w-44 sm:w-52">
                    <vibe:input
                        type="search"
                        size="sm"
                        x-model="searchQuery"
                        placeholder="{{ $i18n['search_placeholder'] ?? 'Search events...' }}"
                        aria-label="{{ $i18n['search_placeholder'] ?? 'Search events...' }}"
                    />
                </div>
            @endif

            @if ($showViewSwitcher && count($allowedViews) > 1)
                <div
                    role="toolbar"
                    focusgroup="toolbar wrap"
                    aria-label="{{ $i18n['view_switcher_label'] ?? 'Calendar view' }}"
                    aria-controls="{{ $calendarId }}"
                    @keydown="handleViewToolbarKeydown($event)"
                >
                    <vibe:button.group :segmented="true" size="sm" variant="surface">
                        @foreach ($allowedViews as $viewKey)
                            <vibe:button
                                type="button"
                                variant="ghost"
                                size="xs"
                                :x-data="false"
                                @click="setView(@js($viewKey))"
                                ::aria-pressed="currentView === @js($viewKey) ? 'true' : 'false'"
                                ::class="currentView === @js($viewKey) ? 'is-active' : ''"
                            >
                                {{ $i18n['views'][$viewKey] ?? ucfirst($viewKey) }}
                            </vibe:button>
                        @endforeach
                    </vibe:button.group>
                </div>
            @endif

            @if (isset($headerEnd) && $headerEnd->isNotEmpty())
                <div class="flex items-center gap-1.5">{{ $headerEnd }}</div>
            @endif
        </div>
    </div>

    @if ($showCategoryFilter && is_array($categories) && count($categories) > 0)
        <div
            class="vibe-calendar-filters items-center gap-1.5"
            role="group"
            aria-label="{{ $i18n['categories_label'] ?? 'Category filters' }}"
        >
            <button
                type="button"
                class="inline-flex items-center justify-center h-7 px-2.5 rounded-full border text-xs transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring select-none"
                @click="toggleCategory('__all__')"
                :aria-pressed="activeCategories.length === 0 ? 'true' : 'false'"
                :class="activeCategories.length === 0
                    ? 'bg-primary text-primary-foreground border-primary font-semibold shadow-2xs'
                    : 'bg-transparent text-muted-foreground border-border/70 hover:bg-muted/50 hover:text-foreground'"
            >
                {{ $i18n['all_categories'] ?? 'All' }}
            </button>

            <template x-for="cat in categories" :key="cat.key">
                <button
                    type="button"
                    class="inline-flex items-center justify-center gap-1.5 h-7 px-2.5 rounded-full border text-xs transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring select-none"
                    @click="toggleCategory(cat.key)"
                    :aria-pressed="activeCategories.includes(cat.key) ? 'true' : 'false'"
                    :class="activeCategories.includes(cat.key)
                        ? 'bg-secondary text-foreground border-foreground/25 font-medium shadow-2xs'
                        : 'bg-transparent text-muted-foreground border-border/70 hover:bg-muted/50 hover:text-foreground opacity-80 hover:opacity-100'"
                >
                    <span
                        class="size-2 rounded-full shrink-0"
                        :class="{
                            'bg-primary': !cat.color || cat.color === 'primary',
                            'bg-info': cat.color === 'info',
                            'bg-success': cat.color === 'success',
                            'bg-warning': cat.color === 'warning',
                            'bg-destructive': cat.color === 'destructive',
                            'bg-muted-foreground': cat.color === 'secondary',
                            'bg-violet-500': cat.color === 'violet',
                        }"
                        aria-hidden="true"
                    ></span>
                    <span x-text="cat.label"></span>
                </button>
            </template>
        </div>
    @endif
</div>
