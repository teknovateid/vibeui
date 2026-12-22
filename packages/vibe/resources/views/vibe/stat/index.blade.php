@blaze

@props([
    'label' => null,
    'title' => null,
    'value' => null,
    'change' => null,
    'trend' => 'neutral', // up, down, neutral
    'description' => null,
    'variant' => 'default', // default, outline, flat, elevated
    'href' => null,
    'navigate' => null,
    'animation' => 'auto',
])

@php
    $displayLabel = $label ?? $title;

    $variantClasses = match ($variant) {
        'outline' => 'bg-transparent border border-border shadow-none',
        'flat', 'muted' => 'bg-muted/50 border border-transparent shadow-none',
        'elevated' => 'bg-card border border-border/80 shadow-md',
        default => 'bg-card border border-border shadow-2xs',
    };

    $trendClasses = match ($trend) {
        'up', 'positive', 'success' => 'bg-success/10 text-success border-success/20',
        'down', 'negative', 'destructive' => 'bg-destructive/10 text-destructive border-destructive/20',
        default => 'bg-muted text-muted-foreground border-border/60',
    };

    $target = $attributes->get('target');
    $hasExternalTarget = ! empty($target) && $target !== '_self';
    $isNavigateExplicitlyFalse = $navigate === false || $navigate === 'false' || $navigate === 0 || $navigate === '0';
    $isNavigateExplicitlyTrue = $navigate === true || $navigate === 'true' || $navigate === 1 || $navigate === '1';

    if ($isNavigateExplicitlyTrue) {
        $shouldNavigate = true;
    } elseif ($isNavigateExplicitlyFalse || $hasExternalTarget) {
        $shouldNavigate = false;
    } else {
        $shouldNavigate = true;
    }

    if (! $shouldNavigate) {
        $attributes = $attributes->except([
            'wire:navigate',
            'wire:navigate.hover',
            'wire:navigate.preserve-scroll',
            'wire:navigate.hover.preserve-scroll',
            'wire:navigate.preserve-scroll.hover',
        ]);
    }

    $hasCustomNavigateAttr = $attributes->has('wire:navigate')
        || $attributes->has('wire:navigate.hover')
        || $attributes->has('wire:navigate.preserve-scroll');

    $hasIcon = isset($icon) && $icon->isNotEmpty();
    $animEnabled = $animation !== false && $animation !== 'false' && $animation !== 'none';
    $statMotionInit = "window.VibeMotion?.onReveal(\$el, (el) => { const v = el.querySelector('.vibe-stat-value'); if (v && /\d/.test(v.textContent || '')) window.VibeMotion.countTo(v); const i = el.querySelector('.vibe-stat-icon'); if (i) window.VibeMotion.play(i, { scale: [0.82, 1.06, 1] }, { ease: 'bouncy', duration: 0.45 }); const t = el.querySelector('.vibe-stat-trend'); if (t) window.VibeMotion.play(t, { opacity: [0.001, 1], y: [4, 0] }, { duration: 0.3, ease: 'outExpo', delay: 0.12 }); })";
    $linkInteractiveClasses = $href ? 'hover:border-primary/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background' : '';
    $baseClasses = trim("vibe-stat flex flex-col gap-3 rounded-xl p-4 sm:p-5 text-card-foreground transition-colors {$variantClasses} {$linkInteractiveClasses}");
@endphp

@if ($href)
    <a href="{{ $href }}" @if ($shouldNavigate && ! $hasCustomNavigateAttr) wire:navigate @endif @if ($animEnabled && ! $attributes->has('x-data')) x-data @endif @if ($animEnabled) x-init="{{ $statMotionInit }}" @endif {{ $attributes->twMerge(['class' => $baseClasses]) }}>
@else
    <div @if ($animEnabled && ! $attributes->has('x-data')) x-data @endif @if ($animEnabled) x-init="{{ $statMotionInit }}" @endif {{ $attributes->twMerge(['class' => $baseClasses]) }}>
@endif
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0 space-y-1">
                @if ($displayLabel)
                    <p class="vibe-stat-label text-xs sm:text-sm font-medium text-muted-foreground truncate">{{ $displayLabel }}</p>
                @endif
                @if ($value !== null)
                    <div class="vibe-stat-value text-2xl sm:text-3xl font-bold tracking-tight text-foreground tabular-nums">{{ $value }}</div>
                @endif
            </div>
            @if ($hasIcon)
                <div class="vibe-stat-icon shrink-0 size-10 rounded-lg bg-muted/70 text-muted-foreground border border-border/60 flex items-center justify-center [&>svg]:size-5" aria-hidden="true">
                    {{ $icon }}
                </div>
            @endif
        </div>

        @if ($change !== null || ($description !== null && $description !== ''))
            <div class="vibe-stat-meta flex flex-wrap items-center gap-2 text-xs">
                @if ($change !== null)
                    <span class="vibe-stat-trend inline-flex items-center gap-1 rounded-full border px-2 py-0.5 font-medium tabular-nums {{ $trendClasses }}">
                        @if (in_array($trend, ['up', 'positive', 'success'], true))
                            <svg class="size-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m7 17 10-10"/><path d="M7 7h10v10"/></svg>
                        @elseif (in_array($trend, ['down', 'negative', 'destructive'], true))
                            <svg class="size-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m7 7 10 10"/><path d="M17 7v10H7"/></svg>
                        @endif
                        <span>{{ $change }}</span>
                    </span>
                @endif
                @if ($description !== null && $description !== '')
                    <span class="vibe-stat-description text-muted-foreground">{{ $description }}</span>
                @endif
            </div>
        @endif

        @if ($slot->isNotEmpty())
            <div class="vibe-stat-extra pt-1">
                {{ $slot }}
            </div>
        @endif
@if ($href)
    </a>
@else
    </div>
@endif
