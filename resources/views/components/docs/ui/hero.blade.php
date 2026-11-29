@props([
    'badge' => null,
    'badgeVariant' => 'secondary',
    'secondaryBadge' => null,
    'group' => null,
    'title',
    'description' => null,
    'localeSwitch' => true,
])

@php
    $currentLocale = app()->getLocale();
    $targetLocale = $currentLocale === 'id' ? 'en' : 'id';
@endphp

<header class="space-y-4 pb-6 border-b border-border/70">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2 min-w-0">
            @if ($badge)
                <vibe:badge :variant="$badgeVariant" class="rounded-full">{{ $badge }}</vibe:badge>
            @endif
            @if ($secondaryBadge)
                <vibe:badge variant="outline" class="rounded-full font-mono text-[11px]">{{ $secondaryBadge }}</vibe:badge>
            @endif
            @if ($group)
                <span class="text-xs text-muted-foreground">{{ $group }}</span>
            @endif
        </div>

        @if ($localeSwitch && Route::has('locale.switch'))
            <div class="inline-flex items-center rounded-lg border border-border bg-muted/40 p-0.5 text-[11px] font-medium shrink-0" role="group" aria-label="{{ __('docs/common.language') }}">
                <a href="{{ route('locale.switch', 'id') }}"
                   class="px-2 py-0.5 rounded-md transition-colors {{ $currentLocale === 'id' ? 'bg-card text-foreground shadow-2xs font-semibold' : 'text-muted-foreground hover:text-foreground' }}"
                   @if($currentLocale === 'id') aria-current="true" @endif>
                    ID
                </a>
                <a href="{{ route('locale.switch', 'en') }}"
                   class="px-2 py-0.5 rounded-md transition-colors {{ $currentLocale === 'en' ? 'bg-card text-foreground shadow-2xs font-semibold' : 'text-muted-foreground hover:text-foreground' }}"
                   @if($currentLocale === 'en') aria-current="true" @endif>
                    EN
                </a>
            </div>
        @endif
    </div>

    <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-foreground text-balance">
        {{ $title }}
    </h1>

    @if ($description)
        <p class="vibe-lead">
            {!! $description !!}
        </p>
    @endif

    @if ($slot->isNotEmpty())
        <div class="pt-1">
            {{ $slot }}
        </div>
    @endif
</header>
