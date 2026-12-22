@php
    $isReactDocs = request()->routeIs('docs.react.*');
@endphp

<div class="px-2 pb-1 minified:hidden">
    <vibe:button.group
        variant="surface"
        size="md"
        :segmented="true"
        class="w-full grid grid-cols-2 bg-muted/75 dark:bg-background/70 border border-border/80 shadow-none text-xs font-medium"
        aria-label="{{ __('docs/sidebar.stack.label') }}"
    >
        <vibe:button
            variant="plain"
            size="xs"
            :x-data="false"
            :navigate="false"
            href="{{ route('docs.index') }}"
            @class([
                'w-full h-7.5 justify-center gap-1.5 transition-all duration-150',
                'is-active bg-secondary text-secondary-foreground shadow-2xs border-border/80 font-semibold' => ! $isReactDocs,
                'text-muted-foreground hover:text-foreground hover:bg-muted dark:hover:bg-muted/60' => $isReactDocs,
            ])
            :aria-current="! $isReactDocs ? 'page' : null"
        >
            <svg class="size-3.5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3 3 7.5 12 12l9-4.5L12 3Z" />
                <path d="m3 12 9 4.5 9-4.5" />
                <path d="m3 16.5 9 4.5 9-4.5" />
            </svg>
            <span>{{ __('docs/sidebar.stack.blade') }}</span>
        </vibe:button>
        <vibe:button
            variant="plain"
            size="xs"
            :x-data="false"
            :navigate="false"
            href="{{ route('docs.react.index') }}"
            @class([
                'w-full h-7.5 justify-center gap-1.5 transition-all duration-150',
                'is-active bg-secondary text-secondary-foreground shadow-2xs border-border/80 font-semibold' => $isReactDocs,
                'text-muted-foreground hover:text-foreground hover:bg-muted dark:hover:bg-muted/60' => ! $isReactDocs,
            ])
            :aria-current="$isReactDocs ? 'page' : null"
        >
            <svg class="size-3.5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                <circle cx="12" cy="12" r="1.75" fill="currentColor" stroke="none" />
                <ellipse cx="12" cy="12" rx="10" ry="4.2" />
                <ellipse cx="12" cy="12" rx="10" ry="4.2" transform="rotate(60 12 12)" />
                <ellipse cx="12" cy="12" rx="10" ry="4.2" transform="rotate(120 12 12)" />
            </svg>
            <span>{{ __('docs/sidebar.stack.react') }}</span>
        </vibe:button>
    </vibe:button.group>
</div>
