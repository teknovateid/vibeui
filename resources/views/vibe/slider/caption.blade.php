@blaze(fold: true)

@props([
    'title' => null,
    'subtitle' => null,
    'description' => null,
    'badge' => null,
    'badgeVariant' => 'primary',
    'position' => 'card', // 'card' | 'overlay-bottom' | 'overlay-center' | 'overlay-top' | 'none'
    'align' => 'left', // 'left' | 'center' | 'right'
    'scrim' => false,
    'titleClass' => null,
    'descriptionClass' => null,
    'badgeClass' => null,
    'actionsClass' => null,
])

@php
    $isSlotVal = static fn (mixed $v): bool => $v instanceof \Illuminate\View\ComponentSlot || $v instanceof \Illuminate\Contracts\Support\Htmlable;
    $hasBadgeSlot = $isSlotVal($badge) && trim((string) $badge) !== '';
    $hasTitleSlot = $isSlotVal($title) && trim((string) $title) !== '';
    $hasDescSlot = $isSlotVal($description) && trim((string) $description) !== '';
    $hasBadgeText = !$isSlotVal($badge) && !empty($badge);
    $hasTitleText = !$isSlotVal($title) && !empty($title);
    $hasDescText = !$isSlotVal($description) && !empty($description);

    $isOverlay = str_starts_with((string) $position, 'overlay-');

    $positionClasses = match ($position) {
        'overlay-top' => 'vibe-slider-caption-overlay-top pointer-events-none absolute inset-x-0 top-0 z-10 text-white [text-shadow:0_1px_3px_rgb(0_0_0/0.65)]' . ($scrim ? ' bg-linear-to-b from-black/30 via-black/10 to-transparent' : ''),
        'overlay-center' => 'vibe-slider-caption-overlay-center pointer-events-none absolute inset-0 z-10 flex flex-col justify-center text-white [text-shadow:0_1px_3px_rgb(0_0_0/0.65)]' . ($scrim ? ' bg-black/20 backdrop-blur-[1px]' : ''),
        'overlay-bottom' => 'vibe-slider-caption-overlay-bottom pointer-events-none absolute inset-x-0 bottom-0 z-10 text-white [text-shadow:0_1px_3px_rgb(0_0_0/0.65)]' . ($scrim ? ' bg-linear-to-t from-black/35 via-black/10 to-transparent' : ''),
        'none' => '',
        default => 'p-4 sm:p-5 text-card-foreground',
    };

    $alignClasses = match ($align) {
        'center' => 'flex flex-col items-center text-center',
        'right' => 'flex flex-col items-end text-right',
        default => 'flex flex-col items-start text-left',
    };

    $subtitleTone = $isOverlay ? 'text-white/85' : 'text-muted-foreground';
    $descTone = $isOverlay ? 'text-white/90' : 'text-muted-foreground';
    $titleTone = $isOverlay ? 'text-white' : 'text-foreground';
@endphp

@if ($position !== 'none')
    <div {{ $attributes->twMerge(['class' => trim("vibe-slider-caption gap-2 {$positionClasses} {$alignClasses}")]) }}>
        @if ($hasBadgeSlot)
            <div class="{{ $badgeClass }}">{{ $badge }}</div>
        @elseif ($hasBadgeText)
            <vibe:badge :variant="$badgeVariant" size="xs" class="{{ trim('rounded-full ' . $badgeClass) }}">{{ $badge }}</vibe:badge>
        @endif

        @if ($subtitle)
            <span class="text-xs font-medium tracking-wide uppercase {{ $subtitleTone }}">
                {{ $subtitle }}
            </span>
        @endif

        @if ($hasTitleSlot)
            <div class="{{ trim("text-base sm:text-lg font-bold leading-snug {$titleTone} {$titleClass}") }}">{{ $title }}</div>
        @elseif ($hasTitleText)
            <h3 class="{{ trim("text-base sm:text-lg font-bold leading-snug {$titleTone} {$titleClass}") }}">
                {{ $title }}
            </h3>
        @endif

        @if ($hasDescSlot)
            <div class="{{ trim("text-xs sm:text-sm leading-relaxed max-w-prose {$descTone} {$descriptionClass}") }}">{{ $description }}</div>
        @elseif ($hasDescText)
            <p class="{{ trim("text-xs sm:text-sm leading-relaxed max-w-prose {$descTone} {$descriptionClass}") }}">
                {{ $description }}
            </p>
        @endif

        @if ($slot->isNotEmpty())
            <div class="{{ $isOverlay ? 'w-full pointer-events-auto' : 'w-full' }}">{{ $slot }}</div>
        @endif

        @if (isset($actions))
            <div class="{{ trim(($isOverlay ? 'pointer-events-auto ' : '') . "flex flex-wrap items-center gap-2 pt-1 {$actionsClass}") }}">
                {{ $actions }}
            </div>
        @endif
    </div>
@endif
