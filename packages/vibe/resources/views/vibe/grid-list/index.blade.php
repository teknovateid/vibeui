@blaze

@props([
    'id' => 'default_page',
    'title' => null,
    'description' => null,
    'badge' => null,
    'badgeVariant' => 'secondary',
    'header' => null,
    'actions' => null,
    'defaultLayout' => 'list',
    'gridClasses' => 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4',
    'listClasses' => 'flex flex-col gap-4',
    'showSwitcher' => true,
])

@php
    $activeBtnClass = 'bg-muted text-card-foreground shadow-2xs font-semibold ring-1 ring-border/60';
    $inactiveBtnClass = 'text-muted-foreground hover:text-card-foreground hover:bg-muted/50 font-medium';
    $baseBtnClass = 'inline-flex items-center gap-1.5 px-3 py-1.5 text-xs transition-all duration-200 rounded-md';
    $hasHeaderContent = $header || $title || $description || $badge;
@endphp

<div x-data="{
    layout: '{{ $defaultLayout }}',
    id: '{{ $id }}',
    storageKey: (window.VIBE_PREFIX || 'vibe') + '-grid-list',

    init() {
        try {
            let stored = localStorage.getItem(this.storageKey);
            if (stored) {
                let parsed = JSON.parse(stored);
                if (Array.isArray(parsed)) {
                    let item = parsed.find(i => i.id === this.id);
                    if (item && item.mode) {
                        this.layout = item.mode;
                        return;
                    }
                }
            }
        } catch (e) {}
        this.layout = '{{ $defaultLayout }}';
    },

    changeLayout(view) {
        this.layout = view;
        try {
            let stored = localStorage.getItem(this.storageKey);
            let data = [];
            if (stored) {
                let parsed = JSON.parse(stored);
                if (Array.isArray(parsed)) {
                    data = parsed;
                }
            }
            let index = data.findIndex(i => i.id === this.id);
            let newItem = { id: this.id, mode: view };

            if (index !== -1) {
                data[index] = newItem;
            } else {
                data.push(newItem);
            }
            localStorage.setItem(this.storageKey, JSON.stringify(data));
        } catch (e) {}
    }
}" {{ $attributes->twMerge(['class' => 'vibe-grid-list w-full mx-auto']) }}>
    @if ($hasHeaderContent || $showSwitcher || $actions)
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-3">
            <div class="w-full min-w-0">
                @if ($header)
                    {{ $header }}
                @elseif ($title || $description || $badge)
                    <div class="space-y-1 min-w-0">
                        <div class="flex items-center gap-2">
                            @if ($title)
                                <h3 class="text-base sm:text-lg font-semibold text-foreground tracking-tight">{{ $title }}</h3>
                            @endif
                            @if ($badge)
                                <vibe:badge :variant="$badgeVariant" size="sm" class="rounded-full">{{ $badge }}</vibe:badge>
                            @endif
                        </div>
                        @if ($description)
                            <p class="text-xs sm:text-sm text-muted-foreground">{{ $description }}</p>
                        @endif
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-2 shrink-0 sm:ml-auto">
                @if ($actions)
                    <div class="flex items-center gap-2">
                        {{ $actions }}
                    </div>
                @endif

                @if ($showSwitcher)
                    <vibe:button.group variant="surface" size="md" class="rounded-lg shrink-0" aria-label="{{ __('vibe/grid.grid') }} / {{ __('vibe/grid.list') }}">
                        <vibe:button id="vibe-glb-grid-{{ $id }}" type="button" size="sm" variant="plain" @click="changeLayout('grid')" aria-pressed="{{ $defaultLayout === 'grid' ? 'true' : 'false' }}" x-bind:aria-pressed="layout === 'grid' ? 'true' : 'false'" x-bind:class="{
                            '{{ $activeBtnClass }}': layout === 'grid',
                            '{{ $inactiveBtnClass }}': layout !== 'grid'
                        }" class="{{ $baseBtnClass }} {{ $defaultLayout === 'grid' ? $activeBtnClass : $inactiveBtnClass }}">
                            <svg aria-hidden="true" class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="7" height="7" x="3" y="3" rx="2" /><rect width="7" height="7" x="14" y="3" rx="2" /><rect width="7" height="7" x="3" y="14" rx="2" /><rect width="7" height="7" x="14" y="14" rx="2" />
                            </svg>
                            <span>{{ __('vibe/grid.grid') }}</span>
                        </vibe:button>

                        <vibe:button id="vibe-glb-list-{{ $id }}" type="button" size="sm" variant="plain" @click="changeLayout('list')" aria-pressed="{{ $defaultLayout !== 'grid' ? 'true' : 'false' }}" x-bind:aria-pressed="layout === 'list' ? 'true' : 'false'" x-bind:class="{
                            '{{ $activeBtnClass }}': layout === 'list',
                            '{{ $inactiveBtnClass }}': layout !== 'list'
                        }" class="{{ $baseBtnClass }} {{ $defaultLayout === 'list' ? $activeBtnClass : $inactiveBtnClass }}">
                            <svg aria-hidden="true" class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01"/>
                            </svg>
                            <span>{{ __('vibe/grid.list') }}</span>
                        </vibe:button>
                    </vibe:button.group>
                @endif
            </div>
        </div>
    @endif

    <div id="vibe-gl-container-{{ $id }}" x-bind:class="{
        '{{ $gridClasses }}': layout === 'grid',
        '{{ $listClasses }}': layout !== 'grid'
    }" class="{{ $defaultLayout === 'grid' ? $gridClasses : $listClasses }}">
        {{ $slot }}
    </div>
</div>


@pushOnce('body', 'gl-container')
    <script>
        (function() {
            try {
                let id = '{{ $id }}';
                let layout = '{{ $defaultLayout }}';
                let key = (window.VIBE_PREFIX || 'vibe') + '-grid-list';
                let stored = localStorage.getItem(key);
                if (stored) {
                    let parsed = JSON.parse(stored);
                    if (Array.isArray(parsed)) {
                        let item = parsed.find(i => i.id === id);
                        if (item && item.mode) layout = item.mode;
                    }
                }
                if (layout !== '{{ $defaultLayout }}') {
                    let container = document.getElementById('vibe-gl-container-' + id);
                    let btnGrid = document.getElementById('vibe-glb-grid-' + id);
                    let btnList = document.getElementById('vibe-glb-list-' + id);
                    let active = '{{ $activeBtnClass }}'.split(' ');
                    let inactive = '{{ $inactiveBtnClass }}'.split(' ');

                    if (layout === 'grid') {
                        if (container) container.className = '{{ $gridClasses }}';
                        if (btnGrid) {
                            btnGrid.classList.remove(...inactive);
                            btnGrid.classList.add(...active);
                            btnGrid.setAttribute('aria-pressed', 'true');
                        }
                        if (btnList) {
                            btnList.classList.remove(...active);
                            btnList.classList.add(...inactive);
                            btnList.setAttribute('aria-pressed', 'false');
                        }
                    } else {
                        if (container) container.className = '{{ $listClasses }}';
                        if (btnGrid) {
                            btnGrid.classList.remove(...active);
                            btnGrid.classList.add(...inactive);
                            btnGrid.setAttribute('aria-pressed', 'false');
                        }
                        if (btnList) {
                            btnList.classList.remove(...inactive);
                            btnList.classList.add(...active);
                            btnList.setAttribute('aria-pressed', 'true');
                        }
                    }
                }
            } catch (e) {}
        })
        ();
    </script>
@endPushOnce
