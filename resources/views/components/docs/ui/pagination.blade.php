@props([
    'currentRoute' => null,
    'prev' => null,
    'next' => null,
])

@php
    $adjacent = ($prev === null && $next === null)
        ? \App\Support\DocsCatalog::adjacent($currentRoute)
        : ['prev' => $prev, 'next' => $next];

    $prevItem = $adjacent['prev'];
    $nextItem = $adjacent['next'];

    $resolveUrl = static function (?array $item): ?string {
        if (! $item) {
            return null;
        }
        if (isset($item['url'])) {
            return $item['url'];
        }
        return isset($item['route']) && Route::has($item['route'])
            ? route($item['route'], $item['params'] ?? [])
            : null;
    };

    $resolveLabel = static function (?array $item): string {
        if (! $item) {
            return '';
        }
        if (isset($item['label'])) {
            return $item['label'];
        }
        return isset($item['label_key']) ? __($item['label_key']) : '';
    };

    $prevUrl = $resolveUrl($prevItem);
    $nextUrl = $resolveUrl($nextItem);
@endphp

@if ($prevUrl || $nextUrl)
    <nav vibe:toc:ignore aria-label="{{ __('docs/common.docs') }}" class="pt-8 mt-4 border-t border-border grid grid-cols-1 sm:grid-cols-2 gap-3">
        @if ($prevUrl)
            <a href="{{ $prevUrl }}" wire:navigate class="group flex items-center justify-between gap-3 rounded-xl border border-border bg-card px-4 py-3.5 transition-colors hover:border-primary/50 hover:bg-muted/30 focus-visible:outline-2 focus-visible:outline-ring">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-muted text-muted-foreground transition-colors group-hover:bg-primary/10 group-hover:text-primary" aria-hidden="true">
                        <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <span class="block text-[11px] font-medium uppercase tracking-wider text-muted-foreground">{{ __('docs/common.previous') }}</span>
                        <span class="block truncate text-sm font-semibold text-foreground group-hover:text-primary transition-colors">{{ $resolveLabel($prevItem) }}</span>
                    </div>
                </div>
            </a>
        @else
            <div class="hidden sm:block" aria-hidden="true"></div>
        @endif

        @if ($nextUrl)
            <a href="{{ $nextUrl }}" wire:navigate class="group flex items-center justify-end gap-3 rounded-xl border border-border bg-card px-4 py-3.5 text-right transition-colors hover:border-primary/50 hover:bg-muted/30 focus-visible:outline-2 focus-visible:outline-ring">
                <div class="min-w-0">
                    <span class="block text-[11px] font-medium uppercase tracking-wider text-muted-foreground">{{ __('docs/common.next') }}</span>
                    <span class="block truncate text-sm font-semibold text-foreground group-hover:text-primary transition-colors">{{ $resolveLabel($nextItem) }}</span>
                </div>
                <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-muted text-muted-foreground transition-colors group-hover:bg-primary/10 group-hover:text-primary" aria-hidden="true">
                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </span>
            </a>
        @endif
    </nav>
@endif
