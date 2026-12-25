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
    'chart' => null, // array<int|float> sparkline series (>= 2 numeric values)
    'chartType' => 'area', // area, line, bar
    'chartColor' => null, // null (auto from trend), primary, success, destructive, warning, info, muted
    'chartHeight' => 44,
    'chartLabel' => null,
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
    $chartPoints = is_array($chart)
        ? array_values(array_map('floatval', array_filter($chart, static fn ($v): bool => is_numeric($v) && is_finite((float) $v))))
        : [];
    $hasChart = count($chartPoints) >= 2;
    $resolvedChartType = in_array($chartType, ['area', 'line', 'bar'], true) ? $chartType : 'area';
    $resolvedChartHeight = max(20, min(160, (int) $chartHeight));
    $chartColorClass = match ($chartColor) {
        'primary' => 'text-primary',
        'success', 'up', 'positive' => 'text-success',
        'destructive', 'danger', 'down', 'negative' => 'text-destructive',
        'warning' => 'text-warning',
        'info' => 'text-info',
        'muted', 'neutral' => 'text-muted-foreground',
        default => match ($trend) {
            'up', 'positive', 'success' => 'text-success',
            'down', 'negative', 'destructive' => 'text-destructive',
            default => 'text-primary',
        },
    };
    $chartSvg = null;
    $chartGradId = null;
    $chartAriaLabel = null;
    if ($hasChart) {
        $vw = 160.0;
        $vh = (float) $resolvedChartHeight;
        $padX = 1.0;
        $padY = 4.0;
        $innerW = $vw - ($padX * 2.0);
        $innerH = max(8.0, $vh - ($padY * 2.0));
        $count = count($chartPoints);
        $minVal = min($chartPoints);
        $maxVal = max($chartPoints);
        $isFlat = abs($maxVal - $minVal) < 1e-9;
        $span = $isFlat ? 1.0 : ($maxVal - $minVal);
        $chartGradId = 'vibe-stat-grad-' . bin2hex(random_bytes(4));
        $chartAriaLabel = ($chartLabel !== null && $chartLabel !== '')
            ? (string) $chartLabel
            : ($displayLabel ? "{$displayLabel} chart" : null);

        if ($resolvedChartType === 'bar') {
            $gap = $count > 16 ? 1.5 : 3.0;
            $barW = max(1.5, ($innerW - $gap * ($count - 1)) / $count);
            $bars = [];
            foreach ($chartPoints as $idx => $pt) {
                $barH = $isFlat ? ($innerH * 0.5) : max(4.0, (($pt - $minVal) / $span) * $innerH);
                $x = round($padX + $idx * ($barW + $gap), 1);
                $y = round($vh - $barH, 1);
                $bars[] = ['x' => $x, 'y' => $y, 'w' => round($barW, 1), 'h' => round($barH, 1), 'last' => $idx === $count - 1];
            }
            $chartSvg = ['bars' => $bars, 'vw' => $vw, 'vh' => $vh];
        } else {
            $coords = [];
            foreach ($chartPoints as $idx => $pt) {
                $x = round($padX + ($idx / ($count - 1)) * $innerW, 1);
                $y = $isFlat ? round($vh / 2.0, 1) : round($padY + $innerH - (($pt - $minVal) / $span) * $innerH, 1);
                $coords[] = "{$x} {$y}";
            }
            $linePath = 'M ' . implode(' L ', $coords);
            $lastX = round($padX + $innerW, 1);
            $areaPath = "{$linePath} L {$lastX} {$vh} L {$padX} {$vh} Z";
            $chartSvg = ['line' => $linePath, 'area' => $areaPath, 'vw' => $vw, 'vh' => $vh];
        }
    }

    $animEnabled = $animation !== false && $animation !== 'false' && $animation !== 'none';
    $chartMotionClause = $hasChart
        ? " const c = el.querySelector('.vibe-stat-chart'); if (c) window.VibeMotion.play(c, { opacity: [0.001, 1], y: [4, 0] }, { duration: 0.32, ease: 'outExpo', delay: 0.08 });"
        : '';
    $statMotionInit = "window.VibeMotion?.onReveal(\$el, (el) => { const v = el.querySelector('.vibe-stat-value'); if (v && /\d/.test(v.textContent || '')) window.VibeMotion.countTo(v); const i = el.querySelector('.vibe-stat-icon'); if (i) window.VibeMotion.play(i, { scale: [0.82, 1.06, 1] }, { ease: 'bouncy', duration: 0.45 }); const t = el.querySelector('.vibe-stat-trend'); if (t) window.VibeMotion.play(t, { opacity: [0.001, 1], y: [4, 0] }, { duration: 0.3, ease: 'outExpo', delay: 0.12 });{$chartMotionClause} })";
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

        @if ($hasChart && $chartSvg !== null)
            <div class="vibe-stat-chart w-full pt-0.5 {{ $chartColorClass }}" style="height: {{ $resolvedChartHeight }}px;">
                <svg
                    class="block h-full w-full overflow-visible"
                    viewBox="0 0 {{ $chartSvg['vw'] }} {{ $chartSvg['vh'] }}"
                    preserveAspectRatio="none"
                    @if ($chartAriaLabel) role="img" aria-label="{{ $chartAriaLabel }}" @else aria-hidden="true" @endif
                >
                    @if ($resolvedChartType === 'bar')
                        @foreach ($chartSvg['bars'] as $bar)
                            <rect
                                x="{{ $bar['x'] }}"
                                y="{{ $bar['y'] }}"
                                width="{{ $bar['w'] }}"
                                height="{{ $bar['h'] }}"
                                rx="2"
                                fill="currentColor"
                                fill-opacity="{{ $bar['last'] ? '0.95' : '0.38' }}"
                            />
                        @endforeach
                    @else
                        @if ($resolvedChartType === 'area')
                            <defs>
                                <linearGradient id="{{ $chartGradId }}" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="currentColor" stop-opacity="0.24" />
                                    <stop offset="100%" stop-color="currentColor" stop-opacity="0.01" />
                                </linearGradient>
                            </defs>
                            <path d="{{ $chartSvg['area'] }}" fill="url(#{{ $chartGradId }})" />
                        @endif
                        <path
                            d="{{ $chartSvg['line'] }}"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            vector-effect="non-scaling-stroke"
                        />
                    @endif
                </svg>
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
