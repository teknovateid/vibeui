@props([
    'panel' => null,
    'shell' => 'horizontal',
    'headerVariant' => 'sticky',
    'sticky' => true,
    'collapseMode' => 'auto',
    'hoverPreview' => true,
    'showNav' => true,
    'showSheetTrigger' => true,
    'showSearch' => true,
    'showNotifications' => true,
    'showUserMenu' => true,
    'mainScrollId' => 'docs-main-scroll',
    'containerMaxWidth' => null,
    'headerClass' => null,
    'styles' => [],
    'scripts' => [],
    'includeDefaultAssets' => true,
    'cssVars' => [],
    'bodyClass' => null,
])

@php
    $isHeaderSticky = $headerVariant === 'sticky' && $sticky !== false;
    $resolvedCssVars = is_array($cssVars) ? $cssVars : [];
@endphp

@if ($includeDefaultAssets)
    @pushOnce('head', 'vibe-layout-topbar')
        @vite(['resources/css/vibe/layouts/topbar.css', 'resources/js/vibe/layouts/topbar.js'])
    @endPushOnce
@endif

<x-docs.layouts.base
    layout="topbar"
    layoutGroup="panel"
    :panel="$panel"
    :shell="$shell"
    :styles="$styles"
    :scripts="$scripts"
    :cssVars="$resolvedCssVars"
    :bodyClass="$bodyClass"
>
    <div class="shell-frame relative overflow-x-clip min-h-dvh flex flex-col bg-background">
        <header
            class="{{ twMerge(trim('bg-header/88 text-header-foreground border-b border-header-border/88 backdrop-blur-md ' . ($isHeaderSticky ? 'sticky-header sticky top-0 z-45' : 'relative z-30') . ' collapse-mode-' . $collapseMode . ($hoverPreview ? ' has-hover-preview' : '')), $headerClass) }}"
        >
            <div class="content-max-width flex items-center justify-between gap-4 min-h-14 mx-auto px-[clamp(1rem,2.5vw,1.5rem)] *:shrink-0 *:whitespace-nowrap" @style(['max-width: ' . $containerMaxWidth => filled($containerMaxWidth)])>
                <div class="flex items-center gap-2.5 shrink-0">
                    @if ($showSheetTrigger)
                        <vibe:button
                            type="button"
                            variant="ghost"
                            size="icon-sm"
                            class="topbar-sheet-trigger text-muted-foreground hover:text-foreground shrink-0"
                            @click.stop="$dispatch('toggle-sheet', 'topbar-menu-sheet')"
                            aria-controls="topbar-menu-sheet"
                            aria-label="Toggle navigation menu"
                            vibe:tooltip="Menu"
                            vibe:tooltip:position="bottom"
                        >
                            <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="18" x="3" y="3" rx="4" />
                                <path d="M9 3v18" />
                            </svg>
                        </vibe:button>
                    @endif

                    @isset($brand)
                        {{ $brand }}
                    @else
                        <a href="{{ Route::has('docs.index') ? route('docs.index') : '/' }}" wire:navigate class="inline-flex items-center gap-2.5 text-header-foreground focus-visible:outline-2 focus-visible:outline-ring rounded-lg">
                            <span class="size-8 rounded-lg bg-primary/10 border border-border/60 p-1.5 flex items-center justify-center shrink-0">
                                <img src="{{ asset('vibe/logo/logo.svg') }}" class="size-full aspect-square" alt="{{ config('app.name') }}">
                            </span>
                            <span class="text-base font-bold tracking-tight truncate">{{ config('app.name') }}</span>
                        </a>
                    @endisset
                </div>

                @if ($showNav)
                    <nav aria-label="Primary" class="flex items-center min-w-0">
                        <ul id="vibe-topbar-menu" class="static flex flex-row items-center gap-1 list-none m-0 p-0">
                            @isset($topbarMenu)
                                {{ $topbarMenu }}
                            @else
                                <x-docs.partials.topbar-menu />
                            @endisset
                        </ul>
                    </nav>
                @endif

                <div class="flex items-center gap-1.5 shrink-0">
                    @isset($headerActions)
                        {{ $headerActions }}
                    @else
                        <vibe:partials.layout-actions
                            :showSearch="$showSearch"
                            :showNotifications="$showNotifications"
                        >
                            @if ($showUserMenu)
                                <vibe:dropdown keyboard>
                                    <x-slot:trigger>
                                        <vibe:button type="button" variant="ghost" size="sm" class="h-8 px-2 gap-2 rounded-full border border-border/70 bg-card/85 hover:bg-card text-foreground">
                                            <vibe:avatar size="xs" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=75&w=64&h=64&auto=format&fit=crop" alt="User Avatar" />
                                            <span class="hidden sm:inline text-xs font-medium text-foreground">Account</span>
                                        </vibe:button>
                                    </x-slot:trigger>
                                    <vibe:dropdown.content align="bottom-right" width="56">
                                        <!-- Site settings -->
                                        <vibe:dropdown.item href="#" class="gap-3">Site settings</vibe:dropdown.item>
                                        <vibe:dropdown.item class="gap-3 flex w-full justify-between items-center" @click.stop="toggleTheme($event)">
                                            <span>Dark mode</span>
                                            <span class="text-xs text-muted-foreground" x-text="isDark ? 'Dark' : 'Light'">Light</span>
                                        </vibe:dropdown.item>
                                    </vibe:dropdown.content>
                                </vibe:dropdown>
                            @endif
                        </vibe:partials.layout-actions>
                    @endisset
                </div>
            </div>

            @isset($subHeader)
                <div class="border-t border-border/60 bg-background/80">
                    <div class="main-container content-max-width mx-auto w-full px-4 sm:px-6 py-2" @style(['max-width: ' . $containerMaxWidth => filled($containerMaxWidth)])>
                        {{ $subHeader }}
                    </div>
                </div>
            @endisset
        </header>

        <div id="{{ $mainScrollId }}" vibe:scroll="main" class="scroll-main vibe-scroll main-shell flex-1 min-w-0 w-full scroll-pt-18 {{ $isHeaderSticky ? 'has-sticky-header' : '' }}" style="--docs-toc-top: {{ $isHeaderSticky ? '5rem' : '1.5rem' }}; --docs-subtabs-top: {{ $isHeaderSticky ? '3.5rem' : '0px' }};">
            <main id="vibe-main-content" tabindex="-1" class="main-content-wrap p-[clamp(1rem,2.5vw,1.5rem)] w-full min-w-0 outline-none">
                <div class="main-container content-max-width mx-auto w-full" @style(['max-width: ' . $containerMaxWidth => filled($containerMaxWidth)])>
                    {{ $slot }}
                </div>
            </main>
        </div>

        @isset($footer)
            <footer class="border-t border-border bg-card/40 mt-auto">
                <div class="main-container content-max-width mx-auto w-full px-4 sm:px-6 py-4 text-xs text-muted-foreground" @style(['max-width: ' . $containerMaxWidth => filled($containerMaxWidth)])>
                    {{ $footer }}
                </div>
            </footer>
        @endisset

        <vibe:sheet
            id="topbar-menu-sheet"
            variant="sidebar"
            position="left"
            layout="fixed"
            behavior="collapsible"
            defaultState="collapsed"
            :closeOnOutsideClick="true"
            :dismissibleButton="false"
            class="panel-sheet bg-sidebar text-sidebar-foreground border border-sidebar-border w-72.5 sm:w-75 shadow-2xl"
            mobileSize="290"
            :defaultSize="290"
        >
            <vibe:sheet.header class="flex items-center justify-between border-b border-sidebar-border px-4 min-h-14">
                <div class="flex items-center gap-2.5 min-w-0">
                    @isset($brand)
                        {{ $brand }}
                    @else
                        <a href="{{ Route::has('docs.index') ? route('docs.index') : '/' }}" wire:navigate @click="$dispatch('close-sheet', 'topbar-menu-sheet')" class="inline-flex items-center gap-2.5 text-sidebar-foreground truncate focus-visible:outline-2 focus-visible:outline-ring rounded-lg">
                            <span class="size-7 rounded-lg bg-primary/10 border border-border/60 p-1 flex items-center justify-center shrink-0">
                                <img src="{{ asset('vibe/logo/logo.svg') }}" class="size-full aspect-square" alt="{{ config('app.name') }}">
                            </span>
                            <span class="text-sm font-bold tracking-tight truncate">{{ config('app.name') }}</span>
                        </a>
                    @endisset
                </div>
                <vibe:sheet.close />
            </vibe:sheet.header>

            <vibe:sheet.content class="p-3 overflow-y-auto scrollbar" @click="if ($event.target.closest('a[href]')) $dispatch('close-sheet', 'topbar-menu-sheet')">
                @isset($sheetMenu)
                    {{ $sheetMenu }}
                @else
                    <x-docs.partials.topbar-sheet-menu />
                @endisset
            </vibe:sheet.content>
        </vibe:sheet>

        @if ($showNotifications)
            <x-docs.partials.optional.notification-sheet />
        @endif
    </div>

    @if ($showSearch)
        <div x-persist="vibe-search-modal-{{ app()->getLocale() }}" class="contents">
            <x-docs.partials.optional.search-modal />
        </div>
    @endif

    @isset($modals)
        {{ $modals }}
    @endisset
</x-docs.layouts.base>
