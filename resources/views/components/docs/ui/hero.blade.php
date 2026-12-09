@props([
    'badge' => null,
    'badgeVariant' => 'secondary',
    'secondaryBadge' => null,
    'group' => null,
    'title',
    'description' => null,
    'localeSwitch' => true,
    'currentRoute' => null,
])

@php
    $currentLocale = app()->getLocale();
    $resolveNavUrl = static fn (?array $item): ?string => ($item && isset($item['route']) && Route::has($item['route']))
        ? route($item['route'], $item['params'] ?? [])
        : null;
    $resolveNavLabel = static fn (?array $item): string => $item && isset($item['label_key']) ? __($item['label_key']) : ($item['label'] ?? '');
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

        <div class="flex items-center gap-2 shrink-0">

            @if ($localeSwitch && Route::has('locale.switch'))
                <vibe:button.group variant="surface" class="rounded-full text-[11px] font-medium shrink-0" aria-label="{{ __('docs/common.language') }}">
                    @foreach (['id' => 'ID', 'en' => 'EN'] as $localeCode => $localeLabel)
                        <vibe:button
                            variant="plain"
                            size="none"
                            :navigate="false"
                            href="{{ route('locale.switch', $localeCode) }}"
                            @class([
                                'px-2.5 py-0.5 min-h-6 text-[11px] rounded-full transition-colors',
                                'bg-muted text-card-foreground shadow-2xs ring-1 ring-border/60 font-semibold' => $currentLocale === $localeCode,
                                'text-muted-foreground hover:text-card-foreground hover:bg-muted/50' => $currentLocale !== $localeCode,
                            ])
                            :aria-current="$currentLocale === $localeCode ? 'true' : null"
                        >
                            {{ $localeLabel }}
                        </vibe:button>
                    @endforeach
                </vibe:button.group>
            @endif
        </div>
    </div>

    <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-foreground text-balance">
        {{ $title }}
    </h1>

    @if ($description)
        <p class="vibe-lead">
            {!! \App\Support\DocsText::inline($description) !!}
        </p>
    @endif

    @if ($slot->isNotEmpty())
        <div class="pt-1">
            {{ $slot }}
        </div>
    @endif
</header>
