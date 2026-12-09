@props([
    'id',
    'title',
    'description' => null,
    'divider' => false,
    'badge' => null,
    'badgeVariant' => 'outline',
])

<section aria-labelledby="{{ $id }}" {{ $attributes->twMerge(['class' => trim('space-y-4 ' . ($divider ? 'pt-6 border-t border-border/60' : ''))]) }}>
    <div class="space-y-1.5">
        <div class="group/heading flex flex-wrap items-center gap-2">
            <h2 id="{{ $id }}" class="text-xl sm:text-2xl font-bold tracking-tight text-foreground">
                {{ $title }}
            </h2>
            @if ($badge)
                <vibe:badge :variant="$badgeVariant" size="xs" class="rounded-full">{{ $badge }}</vibe:badge>
            @endif
            <a href="#{{ $id }}" class="docs-heading-anchor" aria-label="{{ __('docs/common.copy_link') }}: {{ strip_tags($title) }}" title="#{{ $id }}">#</a>
        </div>
        @if ($description)
            <p class="text-sm text-muted-foreground leading-relaxed max-w-[68ch]">
                {!! \App\Support\DocsText::inline($description) !!}
            </p>
        @endif
    </div>

    {{ $slot }}
</section>
