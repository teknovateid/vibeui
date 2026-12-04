@props([
    'showSearch' => true,
    'showNotifications' => true,
    'compactSearch' => false,
])

@php
    $searchLabel = \Illuminate\Support\Facades\Lang::has('docs/sidebar.search')
        ? __('docs/sidebar.search')
        : (\Illuminate\Support\Facades\Lang::has('vibe/common.search') ? __('vibe/common.search') : 'Search...');
@endphp

<div {{ $attributes->twMerge(['class' => 'flex items-center gap-1.5 shrink-0']) }}>
    @if ($showSearch)
        <vibe:button variant="ghost" size="icon-md" class="{{ $compactSearch ? '' : 'md:hidden' }} text-muted-foreground hover:text-foreground transition-colors" @click="$dispatch('open-modal', 'global-search-modal')" aria-label="{{ $searchLabel }}">
            <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11.5" cy="11.5" r="9.5" />
                <path d="M18.5 18.5L22 22" />
            </svg>
        </vibe:button>
        @if (! $compactSearch)
            <vibe:button variant="default" size="sm" type="button" @click="$dispatch('open-modal', 'global-search-modal')" class="hidden md:inline-flex items-center gap-2 ps-3 pe-1.5 rounded-full text-muted-foreground hover:text-foreground transition-all duration-200 cursor-pointer mr-0.5" title="Quick Search (⌘K / Ctrl+K)">
                <svg class="size-3.5 text-muted-foreground shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11.5" cy="11.5" r="9.5" />
                    <path d="M18.5 18.5L22 22" />
                </svg>
                <span class="vibe-text-trim font-normal leading-none">{{ $searchLabel }}</span>
                <kbd class="hidden md:inline-flex items-center justify-center gap-0.5 h-5 px-2 rounded-full bg-muted/70 border border-border/80 text-[11px] font-sans font-medium leading-none text-muted-foreground shrink-0">
                    <span class="vibe-text-trim leading-none" aria-hidden="true">⌘</span><span class="vibe-text-trim leading-none">K</span>
                </kbd>
            </vibe:button>
        @endif
    @endif

    @if ($showNotifications)
        <vibe:button variant="ghost" size="icon-md" class="text-muted-foreground hover:text-foreground transition-colors relative" @click.stop="$dispatch('toggle-sheet', 'notification-sheet')" aria-label="Toggle notifications" title="Notifications">
            <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                <path d="M0 0h24v24H0z" fill="none" />
                <g fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M18.7491 9.70957V9.00496C18.7491 5.13623 15.7274 2 12 2C8.27256 2 5.25087 5.13623 5.25087 9.00496V9.70957C5.25087 10.5552 5.00972 11.3818 4.5578 12.0854L3.45036 13.8095C2.43882 15.3843 3.21105 17.5249 4.97036 18.0229C9.57274 19.3257 14.4273 19.3257 19.0296 18.0229C20.789 17.5249 21.5612 15.3843 20.5496 13.8095L19.4422 12.0854C18.9903 11.3818 18.7491 10.5552 18.7491 9.70957Z" />
                    <path stroke-linecap="round" d="M7.5 19C8.15503 20.7478 9.92246 22 12 22C14.0775 22 15.845 20.7478 16.5 19" opacity=".5" />
                </g>
            </svg>
            <span class="absolute top-2 right-2 size-2 bg-red-500 rounded-full ring-2 ring-background"></span>
        </vibe:button>
    @endif

    {{ $slot }}
</div>
