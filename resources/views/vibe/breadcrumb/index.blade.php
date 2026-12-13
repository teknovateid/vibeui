@blaze

@props([
    'title' => config('app.name'),
    'separator' => 'chevron',
    'wrap' => false,
    'titleClass' => null,
    'titleTag' => null,
    'auto' => false,
    'items' => [],
    'homeLabel' => null,
    'homeUrl' => '/',
    'routeLabels' => [],
    'hideNumericIds' => false,
])

@php
    $resolvedItems = is_array($items) ? $items : [];

    if ($auto && $slot->isEmpty() && $resolvedItems === []) {
        $segments = request()->segments();
        $resolvedHomeLabel = $homeLabel ?? __('vibe/breadcrumb.home');
        $resolvedItems[] = [
            'label' => $resolvedHomeLabel,
            'href' => $segments === [] ? null : $homeUrl,
            'active' => $segments === [],
        ];

        $visibleSegments = [];
        $accumulated = '';
        foreach ($segments as $seg) {
            $accumulated .= '/' . $seg;
            $isNumericOrUuid = ctype_digit($seg) || preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $seg) === 1;
            if ($hideNumericIds && $isNumericOrUuid) {
                continue;
            }
            $label = $routeLabels[$seg]
                ?? $routeLabels[ltrim($accumulated, '/')]
                ?? $routeLabels[$accumulated]
                ?? \Illuminate\Support\Str::headline(str_replace(['-', '_'], ' ', $seg));
            $visibleSegments[] = [
                'label' => $label,
                'href' => url($accumulated),
            ];
        }

        $totalVisible = count($visibleSegments);
        foreach ($visibleSegments as $idx => $entry) {
            $isLast = ($idx === $totalVisible - 1);
            $resolvedItems[] = [
                'label' => $entry['label'],
                'href' => $isLast ? null : $entry['href'],
                'active' => $isLast,
            ];
        }
    }

    $hasItems = $slot->isNotEmpty() || count($resolvedItems) > 0;
    $hasButton = isset($button) && $button->isNotEmpty();
@endphp

@if ($title && $hasItems)
    <div {{ $attributes->twMerge(['class' => 'vibe-breadcrumb flex flex-wrap gap-4 items-center justify-between w-full']) }}>
        <nav aria-label="{{ __('vibe/breadcrumb.breadcrumb') }}" class="flex flex-col gap-1.5 text-sm font-medium text-muted-foreground min-w-0">
            @php
                $resolvedHeadingTag = preg_replace('/[^a-zA-Z0-9]/', '', (string) ($titleTag ?? 'h2')) ?: 'h2';
                $titleUserClasses = trim($titleClass ?? '');
                $hasTitleCustomFontSize = (bool) preg_match('/(?:^|\s)(?:[a-z0-9-]+:)*text-(xs|sm|base|lg|[0-9]+xl|\[[^\]]+\])(?:\s|$)/', $titleUserClasses);
                $headingDefaultSize = $hasTitleCustomFontSize ? '' : 'text-xl md:text-2xl ';
                $headingClasses = trim($headingDefaultSize . 'font-bold text-foreground leading-tight');
                if ($titleClass) {
                    $headingClasses = twMerge($headingClasses, $titleClass);
                }
            @endphp
            <{{ $resolvedHeadingTag }} class="{{ $headingClasses }}">
                {{ $title === true ? config('app.name') : $title }}
            </{{ $resolvedHeadingTag }}>
            <ol class="vibe-breadcrumb-list flex items-center {{ $wrap ? 'flex-wrap' : 'flex-nowrap overflow-x-auto hide-scroll' }} gap-2 sm:gap-2.5 min-w-0 list-none p-0 m-0">
                @if ($slot->isNotEmpty())
                    {{ $slot }}
                @else
                    @foreach ($resolvedItems as $bcItem)
                        <vibe:breadcrumb.item
                            :href="$bcItem['href'] ?? null"
                            :active="(bool) ($bcItem['active'] ?? false)"
                            :separator="$separator"
                        >{{ $bcItem['label'] ?? '' }}</vibe:breadcrumb.item>
                    @endforeach
                @endif
            </ol>
        </nav>
        @if ($hasButton)
            <div class="shrink-0">
                {{ $button }}
            </div>
        @endif
    </div>
@elseif ($title && !$hasItems)
    @php
        $tag = preg_replace('/[^a-zA-Z0-9]/', '', (string) ($titleTag ?? 'span')) ?: 'span';
        $userClasses = trim(($attributes->get('class') ?? '') . ' ' . ($titleClass ?? ''));
        $hasCustomFontSize = (bool) preg_match('/(?:^|\s)(?:[a-z0-9-]+:)*text-(xs|sm|base|lg|[0-9]+xl|\[[^\]]+\])(?:\s|$)/', $userClasses);
        $defaultSize = $hasCustomFontSize ? '' : 'text-xl md:text-2xl ';
        $baseTitleClasses = trim('vibe-breadcrumb ' . $defaultSize . 'font-bold text-foreground leading-none inline-flex items-center min-w-0');
        if ($titleClass) {
            $baseTitleClasses = twMerge($baseTitleClasses, $titleClass);
        }
    @endphp
    @if ($hasButton)
        <div {{ $attributes->twMerge(['class' => 'vibe-breadcrumb flex items-center justify-between w-full gap-4']) }}>
            <{{ $tag }} class="{{ $baseTitleClasses }}">
                {{ $title === true ? config('app.name') : $title }}
            </{{ $tag }}>
            <div class="shrink-0">
                {{ $button }}
            </div>
        </div>
    @else
        <{{ $tag }} {{ $attributes->twMerge(['class' => $baseTitleClasses]) }}>
            {{ $title === true ? config('app.name') : $title }}
        </{{ $tag }}>
    @endif
@elseif (!$title && $hasItems)
    <nav aria-label="{{ __('vibe/breadcrumb.breadcrumb') }}" {{ $attributes->twMerge(['class' => 'vibe-breadcrumb inline-flex items-center text-sm font-medium text-muted-foreground min-w-0']) }}>
        <ol class="vibe-breadcrumb-list flex items-center {{ $wrap ? 'flex-wrap' : 'flex-nowrap overflow-x-auto hide-scroll' }} gap-2 sm:gap-2.5 min-w-0 list-none p-0 m-0">
            @if ($slot->isNotEmpty())
                {{ $slot }}
            @else
                @foreach ($resolvedItems as $bcItem)
                    <vibe:breadcrumb.item
                        :href="$bcItem['href'] ?? null"
                        :active="(bool) ($bcItem['active'] ?? false)"
                        :separator="$separator"
                    >{{ $bcItem['label'] ?? '' }}</vibe:breadcrumb.item>
                @endforeach
            @endif
        </ol>
    </nav>
@endif
