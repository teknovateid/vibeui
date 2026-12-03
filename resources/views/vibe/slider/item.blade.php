@blaze

@php
    $__itemAspect = $aspect ?? $attributes['aspect'] ?? null;
    $__itemGroup = $group ?? $attributes['group'] ?? null;
    $__itemZoom = $zoom ?? $attributes['zoom'] ?? null;
    $__itemFullscreen = $fullscreen ?? $attributes['fullscreen'] ?? null;
@endphp

@aware([
    'aspect' => null,
    'group' => null,
    'zoom' => false,
    'fullscreen' => false,
    'fullscreenPosition' => 'media',
    'controlsVariant' => 'surface',
    'fullscreenClass' => null,
])

@props([
    'src' => null,
    'previewSrc' => null,
    'video' => null,
    'poster' => null,
    'videoType' => null,
    'muted' => true,
    'loopVideo' => true,
    'videoControls' => false,
    'autoplayVideo' => true,
    'playsinline' => true,
    'videoWidth' => 1280,
    'videoHeight' => 720,
    'trackSrc' => null,
    'trackLabel' => 'Captions',
    'trackSrclang' => 'en',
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
    'textPosition' => 'overlay-bottom', // 'overlay-bottom' | 'overlay-center' | 'overlay-top' | 'card' | 'none'
    'textAlign' => 'left', // 'left' | 'center' | 'right'
    'scrim' => false,
    'href' => null,
    'navigate' => null,
    'label' => null,
    'thumb' => null,
    'aspect' => null,
    'imgClass' => 'w-full h-full object-cover',
    'videoClass' => null,
    'mediaClass' => null,
    'contentClass' => null,
    'overlayClass' => null,
    'titleClass' => null,
    'descriptionClass' => null,
])

@php
    $isSlotVal = static fn (mixed $v): bool => $v instanceof \Illuminate\View\ComponentSlot || $v instanceof \Illuminate\Contracts\Support\Htmlable;

    $resolvedAspect = $__itemAspect ?? $aspect;
    $resolvedGroup = $__itemGroup ?? $group;
    $resolvedZoom = $__itemZoom !== null ? filter_var($__itemZoom, FILTER_VALIDATE_BOOLEAN) : filter_var($zoom, FILTER_VALIDATE_BOOLEAN);
    $explicitFullscreen = $__itemFullscreen !== null ? filter_var($__itemFullscreen, FILTER_VALIDATE_BOOLEAN) : null;
    $resolvedFullscreen = $explicitFullscreen ?? (filter_var($fullscreen, FILTER_VALIDATE_BOOLEAN) && $fullscreenPosition === 'media');
    $resolvedControlsVariant = is_string($controlsVariant) && $controlsVariant !== '' ? $controlsVariant : 'surface';
    $resolvedFullscreenClass = $fullscreenClass;

    $hasSrc = is_string($src) && trim($src) !== '';
    $hasVideo = is_string($video) && trim($video) !== '';
    $hasMediaSlot = isset($media);
    $hasVisualMedia = $hasSrc || $hasVideo || $hasMediaSlot;
    $isImageOnlyMedia = $hasSrc && !$hasVideo && !$hasMediaSlot;
    $showMediaFullscreen = $hasVisualMedia && $resolvedFullscreen && !($isImageOnlyMedia && $resolvedZoom);

    $resolvedVideoType = $videoType ?? ($hasVideo ? match (strtolower((string) pathinfo(parse_url($video, PHP_URL_PATH) ?: '', PATHINFO_EXTENSION))) {
        'webm' => 'video/webm',
        'ogg', 'ogv' => 'video/ogg',
        default => 'video/mp4',
    } : null);
    $isLazyVideo = !$priority && filter_var($lazy, FILTER_VALIDATE_BOOLEAN);
    $isMutedVideo = filter_var($muted, FILTER_VALIDATE_BOOLEAN);
    $isLoopVideo = filter_var($loopVideo, FILTER_VALIDATE_BOOLEAN);
    $hasVideoControls = filter_var($videoControls, FILTER_VALIDATE_BOOLEAN);
    $isAutoplayVideo = filter_var($autoplayVideo, FILTER_VALIDATE_BOOLEAN);
    $isPlaysinline = filter_var($playsinline, FILTER_VALIDATE_BOOLEAN);

    $plainTitle = $isSlotVal($title) ? trim(strip_tags((string) $title)) : (is_string($title) ? trim($title) : '');
    $plainDesc = $isSlotVal($description) ? trim(strip_tags((string) $description)) : (is_string($description) ? trim($description) : '');

    $hasStructuredText = ($plainTitle !== '' || $isSlotVal($title))
        || !empty($subtitle)
        || ($plainDesc !== '' || $isSlotVal($description))
        || (!empty($badge) || $isSlotVal($badge))
        || isset($actions)
        || isset($overlay);

    $resolvedTextPosition = $hasVisualMedia
        ? match ((string) $textPosition) {
            'none' => 'none',
            'overlay-top', 'top' => 'overlay-top',
            'overlay-center' => 'overlay-center',
            default => 'overlay-bottom',
        }
        : (str_starts_with((string) $textPosition, 'overlay-') ? 'card' : (string) $textPosition);

    $isOverlayText = $hasVisualMedia && str_starts_with($resolvedTextPosition, 'overlay-');
    $isTopText = $resolvedTextPosition === 'top';
    $isPureImageMode = $isImageOnlyMedia && $slot->isEmpty() && !isset($actions) && !isset($overlay);

    $aspectClass = match ($resolvedAspect) {
        null, '' => '',
        'square', '1/1', '1:1' => 'aspect-square',
        'video', '16/9', '16:9' => 'aspect-video',
        '4/3', '4:3', '4-3' => 'aspect-[4/3]',
        '3/2', '3:2', '3-2' => 'aspect-[3/2]',
        '21/9', '21:9', '21-9' => 'aspect-[21/9]',
        default => str_starts_with((string) $resolvedAspect, 'aspect-') ? (string) $resolvedAspect : "aspect-[{$resolvedAspect}]",
    };

    $aspectRatioCss = match ($resolvedAspect) {
        null, '' => null,
        'square', '1/1', '1:1' => '1 / 1',
        'video', '16/9', '16:9' => '16 / 9',
        '4/3', '4:3', '4-3' => '4 / 3',
        '3/2', '3:2', '3-2' => '3 / 2',
        '21/9', '21:9', '21-9' => '21 / 9',
        default => preg_match('/^\d+(?:\.\d+)?\s*[\/:]\s*\d+(?:\.\d+)?$/', (string) $resolvedAspect)
            ? preg_replace('/\s*[\/:]\s*/', ' / ', trim((string) $resolvedAspect))
            : null,
    };

    $resolvedAlt = $alt !== '' ? $alt : ($plainTitle !== '' ? $plainTitle : ($label ?? ''));
    $resolvedLabel = $label ?? ($plainTitle !== '' ? $plainTitle : ($alt !== '' ? $alt : null));
    $resolvedThumb = $thumb ?? ($hasSrc ? $src : ($poster ?: null));

    $lightboxCaption = $caption ?? trim(implode(' — ', array_filter([$plainTitle, $plainDesc])));
    $lightboxType = $isPureImageMode ? 'image' : 'slide';

    $shouldNavigate = $href && ($navigate !== false && $navigate !== 'false') && (! $attributes->has('target') || $attributes->get('target') === '_self');
    $baseItemClasses = 'vibe-slider-item relative flex flex-col min-w-0 overflow-hidden rounded-xl';
    if ($resolvedTextPosition === 'card' || (!$hasVisualMedia && $hasStructuredText)) {
        $baseItemClasses .= ' bg-card text-card-foreground border border-border shadow-2xs';
    }

    $resolvedVideoClass = trim('block w-full ' . ($aspectRatioCss ? 'h-full object-cover ' : 'h-auto object-cover ') . ($videoClass ?? ''));

    $mediaWrapperClasses = trim(implode(' ', array_filter([
        'vibe-slider-media relative w-full overflow-hidden',
        $aspectRatioCss ? 'vibe-slider-media-aspect' : '',
        $hasMediaSlot ? $aspectClass : '',
        (!$hasSrc && !$hasVideo) && !$aspectClass ? 'h-full flex-1 min-h-0' : '',
        $mediaClass,
    ])));

    $vibeImageClass = trim('w-full rounded-none ' . $aspectClass);
@endphp

<div
    role="group"
    aria-roledescription="slide"
    vibe:slider:item
    vibe:slider:lightbox-type="{{ $lightboxType }}"
    @if ($resolvedFullscreen) vibe:slider:fullscreen="true" @endif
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
        <div
            class="{{ $mediaWrapperClasses }}"
            vibe:slider:media
            @if ($aspectRatioCss)
                style="--vibe-slider-aspect: {{ $aspectRatioCss }}; aspect-ratio: {{ $aspectRatioCss }};"
            @endif
        >
            @if ($hasMediaSlot)
                {{ $media }}
            @elseif ($hasVideo)
                <video
                    width="{{ max(1, (int) $videoWidth) }}"
                    height="{{ max(1, (int) $videoHeight) }}"
                    preload="{{ $priority ? 'metadata' : ($isLazyVideo && !$isAutoplayVideo ? 'none' : 'metadata') }}"
                    @if ($isLazyVideo) loading="lazy" @endif
                    @if ($poster) poster="{{ $poster }}" @endif
                    @if ($hasVideoControls) controls @else aria-hidden="true" @endif
                    @if ($isPlaysinline) playsinline @endif
                    @if ($isMutedVideo || $isAutoplayVideo) muted @endif
                    @if ($isLoopVideo) loop @endif
                    @if ($isAutoplayVideo) autoplay @endif
                    class="{{ $resolvedVideoClass }}"
                >
                    <source src="{{ $video }}" @if ($resolvedVideoType) type="{{ $resolvedVideoType }}" @endif />
                    @if ($trackSrc)
                        <track src="{{ $trackSrc }}" kind="captions" srclang="{{ $trackSrclang }}" label="{{ $trackLabel }}" />
                    @endif
                </video>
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

            @if ($showMediaFullscreen)
                <div class="{{ trim('vibe-slider-media-fullscreen pointer-events-none absolute inset-0 z-20 flex items-center justify-center ' . ($explicitFullscreen === true ? 'vibe-slider-media-fullscreen-explicit' : '')) }}">
                    <vibe:slider.fullscreen
                        variant="ghost"
                        :class="$resolvedFullscreenClass ?: 'pointer-events-auto size-10 rounded-full bg-black/40 hover:bg-black/60 text-white border border-white/20 backdrop-blur-md shadow-lg'"
                    />
                </div>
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
