@blaze

@props([
    'limit'   => null,
    'max'     => null,
    'total'   => null,
    'size'    => 'md',
    'overlap' => true,
])

@php
    $effectiveLimit = $limit ?? $max;
    $limitInt = $effectiveLimit !== null ? (int) $effectiveLimit : null;

    $limitClass = $limitInt ? "[&>.vibe-avatar:nth-child(n+" . ($limitInt + 1) . ")]:hidden!" : "";
    $overlapClass = $overlap ? '-space-x-3' : 'gap-2';
    $baseClasses  = "vibe-avatar-group flex items-center {$overlapClass} [&>.vibe-avatar]:ring-2 [&>.vibe-avatar]:ring-background {$limitClass}";

    $badgeSizeClasses = match ($size) {
        'xs'    => 'w-6 h-6 text-xs',
        'sm'    => 'w-8 h-8 text-xs',
        'lg'    => 'w-12 h-12 text-base',
        'xl'    => 'w-14 h-14 text-lg',
        '2xl'   => 'w-16 h-16 text-xl',
        default => 'w-10 h-10 text-sm',
    };

    $badgeClasses = "relative inline-flex items-center justify-center font-medium shrink-0 rounded-full bg-muted text-muted-foreground ring-2 ring-background z-10 select-none {$badgeSizeClasses}";

    // Map size prop to CSS dimensions (matches Tailwind's w/h scale)
    $avatarSize = match ($size) {
        'xs'    => ['dim' => '1.5rem', 'font' => '0.75rem'],   // w-6 h-6
        'sm'    => ['dim' => '2rem',   'font' => '0.875rem'],   // w-8 h-8
        'lg'    => ['dim' => '3rem',   'font' => '1.125rem'],   // w-12 h-12
        'xl'    => ['dim' => '3.5rem', 'font' => '1.25rem'],    // w-14 h-14
        '2xl'   => ['dim' => '4rem',   'font' => '1.5rem'],     // w-16 h-16
        default => ['dim' => '2.5rem', 'font' => '1rem'],       // w-10 h-10 (md)
    };
@endphp

<div
    role="group"
    {{ $attributes->twMerge(['class' => $baseClasses]) }}
    style="--avatar-dim: {{ $avatarSize['dim'] }}; --avatar-font: {{ $avatarSize['font'] }};"
>
    @php
        $slotHtml = (string) $slot;
        $computedTotal = $total !== null
            ? (int) $total
            : max(
                (int) preg_match_all('/\bclass=["\'][^"\']*\bvibe-avatar\b(?![-_])/', $slotHtml),
                substr_count($slotHtml, '<vibe:avatar'),
                substr_count($slotHtml, '<x-vibe::avatar')
            );

        $overflow = ($limitInt !== null && $computedTotal > $limitInt)
            ? $computedTotal - $limitInt
            : 0;
    @endphp

    {!! $slotHtml !!}

    @if($limitInt && $overflow > 0)
        <div class="{{ $badgeClasses }}" aria-label="+{{ $overflow }} more">+{{ $overflow }}</div>
    @endif
</div>
