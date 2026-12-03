@blaze

@props([
    'src' => null,
    'previewSrc' => null,
    'alt' => '',
    'fallback' => null,
    'lazy' => true,
    'priority' => false,
    'skeleton' => true,
    'zoom' => null,
    'fullscreen' => null,
    'group' => null,
    'title' => null,
    'subtitle' => null,
    'description' => null,
    'caption' => null,
    'badge' => null,
    'badgeVariant' => 'primary',
    'textPosition' => 'overlay-bottom', // 'overlay-bottom' | 'overlay-center' | 'overlay-top' | 'bottom' | 'top' | 'card' | 'none'
    'textAlign' => 'left', // 'left' | 'center' | 'right'
    'scrim' => true,
    'href' => null,
    'navigate' => null,
    'label' => null,
    'thumb' => null,
    'aspect' => null,
    'imgClass' => 'w-full h-full object-cover',
    'mediaClass' => null,
    'contentClass' => null,
    'overlayClass' => null,
    'titleClass' => null,
    'descriptionClass' => null,
])

@php
    $isSlotVal = static fn (mixed $v): bool => $v instanceof \Illuminate\View\ComponentSlot || $v instanceof \Illuminate\Contracts\Support\Htmlable;

    $parentAspect = $__env->getConsumableComponentData('aspect');
    $parentGroup = $__env->getConsumableComponentData('group');
    $parentZoom = $__env->getConsumableComponentData('zoom', false);

    $resolvedAspect = $aspect ?? $parentAspect;
    $resolvedGroup = $group ?? $parentGroup;
    $resolvedZoom = $zoom !== null ? filter_var($zoom, FILTER_VALIDATE_BOOLEAN) : (bool) $parentZoom;

    $hasSrc = is_string($src) && trim($src) !== '';
    $hasMediaSlot = isset($media);
    $hasVisualMedia = $hasSrc || $hasMediaSlot;

    $plainTitle = $isSlotVal($title) ? trim(strip_tags((string) $title)) : (is_string($title) ? trim($title) : '');
    $plainDesc = $isSlotVal($description) ? trim(strip_tags((string) $description)) : (is_string($description) ? trim($description) : '');

    $hasStructuredText = ($plainTitle !== '' || $isSlotVal($title))
        || !empty($subtitle)
        || ($plainDesc !== '' || $isSlotVal($description))
        || (!empty($badge) || $isSlotVal($badge))
        || isset($actions)
        || isset($overlay);

    $resolvedTextPosition = $hasVisualMedia
        ? (string) $textPosition
        : (str_starts_with((string) $textPosition, 'overlay-') ? 'card' : (string) $textPosition);

    $isOverlayText = $hasVisualMedia && str_starts_with($resolvedTextPosition, 'overlay-');
    $isTopText = $resolvedTextPosition === 'top';
    $isPureImageMode = $hasSrc && !$hasMediaSlot && $slot->isEmpty() && !isset($actions) && !isset($overlay);

    $aspectClass = match ($resolvedAspect) {
        null, '' => '',
        'square', '1/1', '1:1' => 'aspect-square',
        'video', '16/9', '16:9' => 'aspect-video',
        '4/3', '4:3', '4-3' => 'aspect-[4/3]',
        '3/2', '3:2', '3-2' => 'aspect-[3/2]',
        '21/9', '21:9', '21-9' => 'aspect-[21/9]',
        default => str_starts_with((string) $resolvedAspect, 'aspect-') ? (string) $resolvedAspect : "aspect-[{$resolvedAspect}]",
    };

    $resolvedAlt = $alt !== '' ? $alt : ($plainTitle !== '' ? $plainTitle : ($label ?? ''));
    $resolvedLabel = $label ?? ($plainTitle !== '' ? $plainTitle : ($alt !== '' ? $alt : null));
    $resolvedThumb = $thumb ?? ($hasSrc ? $src : null);

    $lightboxCaption = $caption ?? trim(implode(' — ', array_filter([$plainTitle, $plainDesc])));
    $lightboxType = $isPureImageMode ? 'image' : 'slide';

    $shouldNavigate = $href && ($navigate !== false && $navigate !== 'false') && (! $attributes->has('target') || $attributes->get('target') === '_self');
    $baseItemClasses = 'vibe-slider-item relative flex flex-col min-w-0 overflow-hidden rounded-xl';
    if ($resolvedTextPosition === 'card' || (!$hasVisualMedia && $hasStructuredText)) {
        $baseItemClasses .= ' bg-card border border-border shadow-2xs';
    }

    $mediaWrapperClasses = trim(implode(' ', array_filter([
        'relative w-full overflow-hidden',
        $hasMediaSlot ? $aspectClass : '',
        (!$hasSrc || $isOverlayText) && !$aspectClass ? 'h-full flex-1 min-h-0' : '',
        $mediaClass,
    ])));

    $vibeImageClass = trim('w-full rounded-none ' . ($aspectClass ?: 'h-full'));
@endphp

<div
    role="group"
    aria-roledescription="slide"
    vibe:slider:item
    vibe:slider:lightbox-type="{{ $lightboxType }}"
    @if ($hasSrc) vibe:slider:src="{{ $previewSrc ?: $src }}" @endif
    @if ($resolvedAlt !== '') vibe:slider:alt="{{ $resolvedAlt }}" @endif
    @if ($plainTitle !== '') vibe:slider:title="{{ $plainTitle }}" @endif
    @if ($lightboxCaption !== '') vibe:slider:caption="{{ $lightboxCaption }}" @endif
    @if ($resolvedLabel) vibe:slider:label="{{ $resolvedLabel }}" @endif
    @if ($resolvedThumb) vibe:slider:thumb="{{ $resolvedThumb }}" @endif
    {{ $attributes->twMerge(['class' => $baseItemClasses]) }}
>
    @if ($isTopText && $hasStructuredText)
        <vibe:slider.caption
            :title="$isSlotVal($title) ? null : $title"
            :subtitle="$subtitle"
            :description="$isSlotVal($description) ? null : $description"
            :badge="$isSlotVal($badge) ? null : $badge"
            :badgeVariant="$badgeVariant"
            position="top"
            :align="$textAlign"
            :scrim="false"
            :titleClass="$titleClass"
            :descriptionClass="$descriptionClass"
            :class="$contentClass"
        >
            @if ($isSlotVal($badge))<x-slot:badge>{{ $badge }}</x-slot:badge>@endif
            @if ($isSlotVal($title))<x-slot:title>{{ $title }}</x-slot:title>@endif
            @if ($isSlotVal($description))<x-slot:description>{{ $description }}</x-slot:description>@endif
            @isset($actions)<x-slot:actions>{{ $actions }}</x-slot:actions>@endisset
        </vibe:slider.caption>
    @endif

    @if ($hasVisualMedia)
        <div class="{{ $mediaWrapperClasses }}">
            @if ($hasMediaSlot)
                {{ $media }}
            @elseif ($hasSrc)
                @if ($href && !$resolvedZoom)
                    <a href="{{ $href }}" @if ($shouldNavigate) wire:navigate @endif class="block w-full h-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                        <vibe:image
                            :src="$src"
                            :previewSrc="$previewSrc"
                            :alt="$resolvedAlt"
                            :fallback="$fallback ?? asset('vibe/images/not-found.png')"
                            :lazy="$lazy"
                            :priority="$priority"
                            :skeleton="$skeleton"
                            :zoom="false"
                            :imgClass="$imgClass"
                            class="{{ $vibeImageClass }}"
                        />
                    </a>
                @else
                    <vibe:image
                        :src="$src"
                        :previewSrc="$previewSrc"
                        :alt="$resolvedAlt"
                        :fallback="$fallback ?? asset('vibe/images/not-found.png')"
                        :lazy="$lazy"
                        :priority="$priority"
                        :skeleton="$skeleton"
                        :zoom="$resolvedZoom"
                        :group="$resolvedGroup"
                        :imgClass="$imgClass"
                        :vibe:image:caption="$lightboxCaption !== '' ? $lightboxCaption : null"
                        class="{{ $vibeImageClass }}"
                    />
                @endif
            @endif

            @if (isset($overlay))
                <div class="{{ trim('absolute inset-0 z-10 flex flex-col justify-end p-4 sm:p-6 ' . $overlayClass) }}">
                    {{ $overlay }}
                </div>
            @elseif ($isOverlayText && $hasStructuredText)
                <vibe:slider.caption
                    :title="$isSlotVal($title) ? null : $title"
                    :subtitle="$subtitle"
                    :description="$isSlotVal($description) ? null : $description"
                    :badge="$isSlotVal($badge) ? null : $badge"
                    :badgeVariant="$badgeVariant"
                    :position="$resolvedTextPosition"
                    :align="$textAlign"
                    :scrim="$scrim"
                    :titleClass="$titleClass"
                    :descriptionClass="$descriptionClass"
                    :class="$overlayClass"
                >
                    @if ($isSlotVal($badge))<x-slot:badge>{{ $badge }}</x-slot:badge>@endif
                    @if ($isSlotVal($title))<x-slot:title>{{ $title }}</x-slot:title>@endif
                    @if ($isSlotVal($description))<x-slot:description>{{ $description }}</x-slot:description>@endif
                    @isset($actions)<x-slot:actions>{{ $actions }}</x-slot:actions>@endisset
                </vibe:slider.caption>
            @endif
        </div>
    @endif

    @if (!$isTopText && !$isOverlayText && $hasStructuredText)
        <vibe:slider.caption
            :title="$isSlotVal($title) ? null : $title"
            :subtitle="$subtitle"
            :description="$isSlotVal($description) ? null : $description"
            :badge="$isSlotVal($badge) ? null : $badge"
            :badgeVariant="$badgeVariant"
            :position="$resolvedTextPosition"
            :align="$textAlign"
            :scrim="false"
            :titleClass="$titleClass"
            :descriptionClass="$descriptionClass"
            :class="$contentClass"
        >
            @if ($isSlotVal($badge))<x-slot:badge>{{ $badge }}</x-slot:badge>@endif
            @if ($isSlotVal($title))<x-slot:title>{{ $title }}</x-slot:title>@endif
            @if ($isSlotVal($description))<x-slot:description>{{ $description }}</x-slot:description>@endif
            @isset($actions)<x-slot:actions>{{ $actions }}</x-slot:actions>@endisset
        </vibe:slider.caption>
    @endif

    @if ($slot->isNotEmpty())
        <div class="{{ trim('w-full flex-1 ' . $contentClass) }}">
            {{ $slot }}
        </div>
    @endif
</div>
