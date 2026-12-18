@blaze

@props([
    'id' => null,
    'label' => null,
    'value' => null,
    'default' => 0,
    'cols' => 1, // int | 'auto' | responsive string e.g. '1 sm:2 lg:3' | array
    'gap' => 'md', // 'none' | 'xs' | 'sm' | 'md' | 'lg' | 'xl' | CSS length
    'step' => 1, // int | 'page'
    'orientation' => 'horizontal', // 'horizontal' | 'vertical'
    'align' => 'start', // 'start' | 'center' | 'end'
    'snap' => 'mandatory', // 'mandatory' | 'proximity' | 'none'
    'peek' => false, // false | true | 'sm' | 'md' | 'lg' | CSS length
    'aspect' => null,
    'variant' => 'default', // 'default' | 'card' | 'flush' | 'elevated' | 'muted'
    'effect' => 'slide', // 'slide' | 'fade' | 'zoom-fade' | 'slide-up' | 'ken-burns' | 'scale' | 'coverflow' | 'lift'
    'duration' => null, // int (ms) | CSS time string e.g. '500ms', '0.6s'
    'loop' => false,
    'draggable' => true,
    'autoplay' => false, // false | true | ms
    'pauseOnHover' => true,
    'pauseOnFocus' => true,
    'playButton' => 'auto', // 'auto' | true | false
    'keyboard' => false,
    'fullscreen' => false,
    'fullscreenPosition' => 'media', // 'media' | 'top-right' | 'top-left' | 'controls' | 'custom' | 'none'
    'fullscreenSync' => true,
    'group' => null,
    'zoom' => false,
    'controls' => 'hover', // 'hover' | true | false
    'controlsPosition' => 'inside', // 'inside' | 'outside' | 'top-right' | 'bottom-right' | 'bottom-between'
    'controlsVariant' => 'glass',
    'controlsSize' => null,
    'prevLabel' => null,
    'nextLabel' => null,
    'counter' => false,
    'counterPosition' => 'auto', // 'auto' | 'top-left' | 'top-right' | 'bottom-right' | 'controls'
    'indicators' => 'dots', // 'dots' | 'pills' | 'bars' | 'numbers' | 'fraction' | 'progress' | 'thumbnails' | 'none' | bool
    'indicatorsPosition' => 'bottom', // 'bottom' | 'bottom-inside' | 'top' | 'top-inside' | 'left' | 'left-inside' | 'right' | 'right-inside'
    'indicatorVariant' => null, // null auto-resolves to 'light' for *-inside positions and 'primary' for outside positions
    'items' => null,
    'trackClass' => null,
    'viewportClass' => null,
    'controlsClass' => null,
    'prevClass' => null,
    'nextClass' => null,
    'indicatorsClass' => null,
    'indicatorClass' => null,
    'activeIndicatorClass' => null,
    'counterClass' => null,
    'fullscreenClass' => null,
])

@php
    $sliderId = $id ?? uniqid('vibe-slider-');
    $resolvedGroup = $group ?? $sliderId;
    $resolvedLabel = $label ?? __('vibe/slider.carousel_label');
    $initialIndex = max(0, (int) ($value ?? $default ?? 0));
    $isVertical = $orientation === 'vertical';
    $isFullscreen = filter_var($fullscreen, FILTER_VALIDATE_BOOLEAN);
    $isKeyboard = filter_var($keyboard, FILTER_VALIDATE_BOOLEAN);
    $isLoop = filter_var($loop, FILTER_VALIDATE_BOOLEAN);
    $isDraggable = filter_var($draggable, FILTER_VALIDATE_BOOLEAN);
    $isAutoplay = is_numeric($autoplay) ? ((int) $autoplay > 0) : filter_var($autoplay, FILTER_VALIDATE_BOOLEAN);
    $autoplayMs = is_numeric($autoplay) ? max(0, (int) $autoplay) : ($isAutoplay ? 4000 : 0);

    $isSlotVal = static fn (mixed $v): bool => $v instanceof \Illuminate\View\ComponentSlot || $v instanceof \Illuminate\Contracts\Support\Htmlable;

    $hasControlsSlot = $isSlotVal($controls) && trim((string) $controls) !== '';
    $hasIndicatorsSlot = $isSlotVal($indicators) && trim((string) $indicators) !== '';
    $hasPlayButtonSlot = $isSlotVal($playButton) && trim((string) $playButton) !== '';

    $showPlayButton = $hasPlayButtonSlot || match ($playButton) {
        true, 'true' => true,
        false, 'false' => false,
        default => $autoplayMs > 0,
    };

    $showControls = $hasControlsSlot || ($controls !== false && $controls !== 'false');
    $isHoverControls = !$hasControlsSlot && ($controls === 'hover' || $controls === null);

    $resolvedIndicators = $hasIndicatorsSlot ? 'custom' : match ($indicators) {
        false, 'false', 'none', null => 'none',
        true, 'true' => 'dots',
        default => (string) $indicators,
    };
    $isSideIndicatorsOutside = $resolvedIndicators !== 'none' && in_array($indicatorsPosition, ['left', 'right'], true);
    $isInsideIndicatorsPosition = in_array($indicatorsPosition, ['inside', 'bottom-inside', 'top-inside', 'left-inside', 'right-inside'], true);
    $resolvedIndicatorVariant = (is_string($indicatorVariant) && trim($indicatorVariant) !== '')
        ? trim($indicatorVariant)
        : ($isInsideIndicatorsPosition ? 'light' : 'primary');

    // Parse responsive columns into CSS custom properties (--vibe-slider-cols*)
    $isAutoCols = $cols === 'auto';
    $colVars = [];
    if (!$isAutoCols) {
        if (is_array($cols)) {
            foreach ($cols as $bp => $val) {
                $num = max(0.5, min(12, (float) $val));
                $colVars[$bp === 'default' ? '--vibe-slider-cols' : "--vibe-slider-cols-{$bp}"] = $num;
            }
        } elseif (is_string($cols) && preg_match('/\b(sm|md|lg|xl|2xl):/', $cols)) {
            foreach (preg_split('/\s+/', trim($cols)) ?: [] as $token) {
                if (str_contains($token, ':')) {
                    [$bp, $val] = explode(':', $token, 2);
                    if (in_array($bp, ['sm', 'md', 'lg', 'xl', '2xl'], true) && is_numeric($val)) {
                        $colVars["--vibe-slider-cols-{$bp}"] = max(0.5, min(12, (float) $val));
                    }
                } elseif (is_numeric($token)) {
                    $colVars['--vibe-slider-cols'] = max(0.5, min(12, (float) $token));
                }
            }
        } elseif (is_numeric($cols)) {
            $colVars['--vibe-slider-cols'] = max(0.5, min(12, (float) $cols));
        }
        if (!isset($colVars['--vibe-slider-cols'])) {
            $colVars['--vibe-slider-cols'] = 1;
        }
    }

    $gapValue = match ((string) $gap) {
        'none', '0' => '0px',
        'xs', '2' => '0.5rem',
        'sm', '3' => '0.75rem',
        'md', '4' => '1rem',
        'lg', '6' => '1.5rem',
        'xl', '8' => '2rem',
        default => preg_match('/^[0-9.]+(px|rem|em|%|vw)$/', (string) $gap) ? (string) $gap : '1rem',
    };

    $peekRaw = match ($peek) {
        false, 'false', 'none', null, 0, '0' => null,
        true, 'true', 'md' => '3rem',
        'sm' => '1.75rem',
        'lg' => '5rem',
        default => preg_match('/^[0-9.]+(px|rem|em|%)$/', (string) $peek) ? (string) $peek : '3rem',
    };
    $peekValue = $peekRaw !== null ? "calc({$gapValue} + {$peekRaw})" : '0px';

    $resolvedCounterPosition = $counterPosition === 'auto'
        ? ($controlsPosition === 'bottom-between' ? 'controls' : 'top-left')
        : (string) $counterPosition;

    $hasCustomFullscreenTrigger = (isset($header) && str_contains((string) $header, 'vibe-slider-fullscreen-btn'))
        || (isset($footer) && str_contains((string) $footer, 'vibe-slider-fullscreen-btn'))
        || ($hasControlsSlot && str_contains((string) $controls, 'vibe-slider-fullscreen-btn'))
        || isset($fullscreenButton);
    $hasMediaFullscreenTrigger = ($slot->isNotEmpty() && str_contains((string) $slot, 'vibe:slider:fullscreen-btn'))
        || (is_array($items) && count(array_filter($items, static fn (array $item): bool => !empty($item['fullscreen']))) > 0);
    $enableLightbox = $isFullscreen || $hasMediaFullscreenTrigger;
    $showFloatingFullscreen = $isFullscreen
        && (isset($fullscreenButton) || (in_array($fullscreenPosition, ['top-right', 'top-left'], true) && !$hasCustomFullscreenTrigger));

    $alignValue = in_array($align, ['start', 'center', 'end'], true) ? $align : 'start';

    $durationCss = null;
    if (is_numeric($duration) && (float) $duration >= 0) {
        $durationCss = rtrim(rtrim(number_format((float) $duration, 2, '.', ''), '0'), '.') . 'ms';
    } elseif (is_string($duration) && preg_match('/^\d+(?:\.\d+)?(ms|s)$/', trim($duration))) {
        $durationCss = trim($duration);
    }

    $trackStyleParts = [
        "--vibe-slider-gap: {$gapValue}",
        "--vibe-slider-peek: {$peekValue}",
        "--vibe-slider-align: {$alignValue}",
    ];
    if ($durationCss !== null) {
        $trackStyleParts[] = "--vibe-slider-duration: {$durationCss}";
    }
    foreach ($colVars as $var => $val) {
        $trackStyleParts[] = "{$var}: {$val}";
    }
    $trackStyle = implode('; ', $trackStyleParts) . ';';

    $variantClasses = match ($variant) {
        'card' => 'vibe-slider-surface bg-card border border-border p-3 sm:p-4 shadow-2xs',
        'elevated' => 'vibe-slider-surface bg-card border border-border/80 p-3 sm:p-4 shadow-sm',
        'muted' => 'vibe-slider-surface bg-muted/40 border border-border/60 p-3 sm:p-4',
        'flush' => 'vibe-slider-flush rounded-none',
        default => '',
    };

    $stackedEffects = ['fade', 'zoom-fade', 'slide-up', 'ken-burns'];
    $scrollEffects = ['scale', 'coverflow', 'lift'];
    $effectClasses = in_array($effect, $stackedEffects, true)
        ? "vibe-slider-effect-stacked vibe-slider-effect-{$effect}"
        : (in_array($effect, $scrollEffects, true) ? "vibe-slider-effect-{$effect}" : '');

    $rawSliderClass = trim((string) $attributes->get('class', ''));
    $customRoundedClasses = '';
    if ($rawSliderClass !== '' && preg_match_all('/(?<=^|\s)(?:[a-zA-Z0-9\-_:!]+:)?!?rounded(?:-[a-zA-Z0-9\-_\/\[\]\(\)\.]+)?(?=\s|$)/', $rawSliderClass, $roundedMatches)) {
        $customRoundedClasses = implode(' ', $roundedMatches[0]);
    }
    $hasHeightClass = $rawSliderClass !== ''
        && (bool) preg_match('/(?<=^|\s)!?(?:max-)?h-(?!auto\b|fit\b|min\b|max\b)[a-zA-Z0-9\-_\/\[\]\(\)\.]+(?=\s|$)/', $rawSliderClass);

    $isSingleFlushCols = !$isAutoCols && count($colVars) === 1 && ($colVars['--vibe-slider-cols'] ?? 1) <= 1;
    $hasOuterChrome = in_array($variant, ['card', 'elevated', 'muted'], true)
        || $controlsPosition === 'outside'
        || $controlsPosition === 'top-right'
        || str_starts_with((string) $controlsPosition, 'bottom')
        || in_array($indicatorsPosition, ['top', 'bottom', 'left', 'right'], true)
        || isset($header)
        || isset($footer);
    $clipOnRoot = $customRoundedClasses !== '' && !$hasOuterChrome && $gapValue === '0px' && $isSingleFlushCols;
    $forwardRoundedClasses = $clipOnRoot ? '' : $customRoundedClasses;

    // Automatic safe overlay/caption clearance variables when indicators or controls live inside the viewport
    $rootInsetVars = [];
    if ($resolvedIndicators !== 'none' && in_array($indicatorsPosition, ['bottom-inside', 'inside'], true)) {
        $rootInsetVars['--vibe-slider-bottom-inset'] = match ($resolvedIndicators) {
            'thumbnails' => '4rem',
            'progress' => '1rem',
            default => '2.25rem',
        };
    } elseif ($counter && $resolvedCounterPosition === 'bottom-right') {
        $rootInsetVars['--vibe-slider-bottom-inset'] = '2rem';
    }

    if ($resolvedIndicators !== 'none' && $indicatorsPosition === 'top-inside') {
        $rootInsetVars['--vibe-slider-top-inset'] = match ($resolvedIndicators) {
            'thumbnails' => '4rem',
            'progress' => '1rem',
            default => '2.25rem',
        };
    } elseif (
        ($counter && in_array($resolvedCounterPosition, ['top-left', 'top-right'], true))
        || $showFloatingFullscreen
        || ($showPlayButton && $controlsPosition !== 'top-right')
    ) {
        $rootInsetVars['--vibe-slider-top-inset'] = '2.25rem';
    }

    if ($resolvedIndicators !== 'none' && $indicatorsPosition === 'left-inside') {
        $rootInsetVars['--vibe-slider-inline-start-inset'] = '2.25rem';
    }
    if ($resolvedIndicators !== 'none' && $indicatorsPosition === 'right-inside') {
        $rootInsetVars['--vibe-slider-inline-end-inset'] = '2.25rem';
    }
    if ($showControls && $controlsPosition === 'inside') {
        $rootInsetVars['--vibe-slider-controls-inset'] = '2.5rem';
    }

    $rootInsetStyle = '';
    foreach ($rootInsetVars as $varName => $varVal) {
        $rootInsetStyle .= "{$varName}: {$varVal}; ";
    }
    $consumerStyle = trim((string) $attributes->get('style', ''));
    $mergedRootStyle = trim($rootInsetStyle . $consumerStyle);

    $rootStateClasses = trim(implode(' ', array_filter([
        'vibe-slider group/slider relative w-full select-none',
        $variantClasses,
        $isVertical ? 'vibe-slider-vertical' : 'vibe-slider-horizontal',
        $isAutoCols ? 'vibe-slider-cols-auto' : '',
        $snap === 'proximity' ? 'vibe-slider-snap-proximity' : ($snap === 'none' ? 'vibe-slider-snap-none' : ''),
        $isLoop ? 'vibe-slider-loop' : '',
        $effectClasses,
        $isHoverControls ? 'vibe-slider-controls-hover' : '',
        !$isVertical && $alignValue === 'center' ? 'vibe-slider-align-center' : '',
        $hasCustomFullscreenTrigger ? 'vibe-slider-custom-fullscreen' : '',
        $hasHeightClass ? 'vibe-slider-has-height' : '',
        $clipOnRoot ? 'vibe-slider-root-clip overflow-hidden' : '',
        $forwardRoundedClasses !== '' ? 'vibe-slider-custom-radius' : '',
    ])));

    $playLabelJs = \Illuminate\Support\Js::from(__('vibe/slider.play'));
    $pauseLabelJs = \Illuminate\Support\Js::from(__('vibe/slider.pause'));
    $playTitleExpr = "isPlaying ? {$pauseLabelJs} : {$playLabelJs}";
    $sliderConfig = [
        'id' => $sliderId,
        'initial' => $initialIndex,
        'orientation' => $isVertical ? 'vertical' : 'horizontal',
        'align' => $alignValue,
        'step' => $step === 'page' ? 'page' : max(1, (int) $step),
        'loop' => $isLoop,
        'effect' => $effect,
        'duration' => $durationCss,
        'draggable' => $isDraggable,
        'keyboard' => $isKeyboard,
        'fullscreen' => $isFullscreen,
        'fullscreenSync' => (bool) $fullscreenSync,
        'autoplay' => $autoplayMs,
        'pauseOnHover' => (bool) $pauseOnHover,
        'pauseOnFocus' => (bool) $pauseOnFocus,
        'i18n' => [
            'slide_of' => __('vibe/slider.slide_of'),
            'slide_label' => __('vibe/slider.slide_label'),
        ],
    ];
    $sliderConfigJson = \Illuminate\Support\Js::from($sliderConfig);

    $fallbackInitExpr = "typeof window.vibeSlider === 'function' ? window.vibeSlider({$sliderConfigJson}) : {
        id: " . \Illuminate\Support\Js::from($sliderId) . ",
        activeIndex: {$initialIndex},
        totalSlides: 0,
        slides: [],
        navStops: [],
        activeStopIndex: 0,
        canPrev: false,
        canNext: false,
        effect: " . \Illuminate\Support\Js::from($effect) . ",
        duration: " . \Illuminate\Support\Js::from($durationCss) . ",
        autoplayInterval: {$autoplayMs},
        isPlaying: false,
        isDragging: false,
        scrollProgress: 0,
        statusMessage: '',
        keyboard: " . ($isKeyboard ? 'true' : 'false') . ",
        fullscreen: " . ($isFullscreen ? 'true' : 'false') . ",
        init() {
            var self = this;
            var bound = false;
            var bindSlider = function() {
                if (bound || typeof window.vibeSlider !== 'function') return;
                bound = true;
                clearInterval(timer);
                if (window.Alpine && typeof window.Alpine.initTree === 'function' && self.\$el) {
                    var el = self.\$el;
                    if (typeof window.Alpine.destroyTree === 'function') {
                        try { window.Alpine.destroyTree(el); } catch (e) {}
                    }
                    delete el._x_dataStack;
                    window.Alpine.initTree(el);
                }
            };
            window.addEventListener('vibe-slider-ready', bindSlider, { once: true });
            var timer = setInterval(bindSlider, 25);
            setTimeout(function() { clearInterval(timer); }, 3000);
        },
        prev() {}, next() {}, goTo() {}, toggleAutoplay() {}, setAutoplay() {}, setDuration() {}, setEffect() {}, openFullscreen() {},
        handleKeydown() {}, onMouseEnter() {}, onMouseLeave() {}, onFocusIn() {}, onFocusOut() {},
        onPointerDown() {}, onTouchStart() {}, onTouchEnd() {}
    }";
@endphp

@pushOnce('head', 'vibe-slider-assets')
    @vite(['resources/css/vibe/slider.css', 'resources/js/vibe/slider.js'])
@endPushOnce

@if ($enableLightbox)
    @pushOnce('head', 'vibe-image-lightbox-js')
        @vite(['resources/js/vibe/image-lightbox.js'])
    @endPushOnce
    @pushOnce('body', 'vibe-image-lightbox')
        <vibe:image.lightbox />
    @endPushOnce
@endif

<section
    id="{{ $sliderId }}"
    role="region"
    aria-roledescription="carousel"
    aria-label="{{ $resolvedLabel }}"
    vibe:slider
    vibe:slider:group="{{ $resolvedGroup }}"
    @if ($isKeyboard) vibe:slider:keyboard="true" @endif
    @if ($isFullscreen) vibe:slider:fullscreen="true" @endif
    x-data="{!! $fallbackInitExpr !!}"
    @keydown="handleKeydown($event)"
    @mouseenter="onMouseEnter()"
    @mouseleave="onMouseLeave()"
    @focusin="onFocusIn()"
    @focusout="onFocusOut($event)"
    @if ($mergedRootStyle !== '') style="{{ $mergedRootStyle }}" @endif
    {{ $attributes->except('style')->twMerge(['class' => $rootStateClasses]) }}
>
    {{-- Optional Header Slot (supports custom titles & placed controls) --}}
    @if (isset($header))
        <div class="vibe-slider-header w-full">
            {{ $header }}
        </div>
    @endif

    {{-- Top Outside Indicators --}}
    @if ($resolvedIndicators !== 'none' && $indicatorsPosition === 'top')
        @if ($hasIndicatorsSlot)
            <div class="{{ trim('vibe-slider-outside-chrome mb-3 ' . $indicatorsClass) }}">{{ $indicators }}</div>
        @else
            <vibe:slider.indicators
                :type="$resolvedIndicators"
                :variant="$resolvedIndicatorVariant"
                :indicatorClass="$indicatorClass"
                :activeClass="$activeIndicatorClass"
                class="{{ trim('vibe-slider-outside-chrome mb-3 ' . $indicatorsClass) }}"
            />
        @endif
    @endif

    {{-- Top-Right Controls Bar (when controlsPosition="top-right") --}}
    @if ($showControls && $controlsPosition === 'top-right')
        <div vibe:slider:controls class="{{ trim('flex items-center justify-end gap-2 mb-3 ' . $controlsClass) }}">
            @if ($hasControlsSlot)
                {{ $controls }}
            @else
                @if ($showPlayButton)
                    <vibe:button
                        type="button"
                        :variant="$controlsVariant === 'glass' ? 'unstyled' : $controlsVariant"
                        size="icon-md"
                        @click="toggleAutoplay()"
                        x-bind:aria-label="{{ $playTitleExpr }}"
                        x-bind:title="{{ $playTitleExpr }}"
                        class="{{ trim('vibe-slider-control-btn rounded-full min-w-6 min-h-6 ' . ($controlsVariant === 'glass' ? 'bg-black/40 hover:bg-black/70 active:scale-95 text-white/85 hover:text-white backdrop-blur-md border border-white/15 shadow-lg focus-visible:ring-white/80 focus-visible:ring-offset-0' : '')) }}"
                    >
                        <template x-if="isPlaying">
                            <svg class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="4" width="4" height="16" rx="1"/><rect x="14" y="4" width="4" height="16" rx="1"/></svg>
                        </template>
                        <template x-if="!isPlaying">
                            <svg class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                        </template>
                    </vibe:button>
                @endif
                @if ($isFullscreen && $fullscreenPosition === 'controls')
                    <vibe:slider.fullscreen :variant="$controlsVariant" :size="$controlsSize" :class="$fullscreenClass" />
                @endif
                @if (isset($prev))
                    {{ $prev }}
                @else
                    <vibe:slider.prev :variant="$controlsVariant" :size="$controlsSize" :label="$prevLabel" :class="$prevClass" />
                @endif
                @if (isset($next))
                    {{ $next }}
                @else
                    <vibe:slider.next :variant="$controlsVariant" :size="$controlsSize" :label="$nextLabel" :class="$nextClass" />
                @endif
            @endif
        </div>
    @endif

    {{-- Main Body (Supports Left / Right Side Indicators alongside Viewport) --}}
    @if ($isSideIndicatorsOutside)
        <div class="vibe-slider-body flex items-center gap-3 w-full min-w-0">
    @endif

    @if ($resolvedIndicators !== 'none' && $indicatorsPosition === 'left')
        @if ($hasIndicatorsSlot)
            <div class="{{ trim('shrink-0 ' . $indicatorsClass) }}">{{ $indicators }}</div>
        @else
            <vibe:slider.indicators
                :type="$resolvedIndicators"
                :variant="$resolvedIndicatorVariant"
                orientation="vertical"
                :indicatorClass="$indicatorClass"
                :activeClass="$activeIndicatorClass"
                class="{{ trim('shrink-0 ' . $indicatorsClass) }}"
            />
        @endif
    @endif

    {{-- Main Viewport Container --}}
    <div class="{{ trim('vibe-slider-viewport relative ' . ($isSideIndicatorsOutside ? 'flex-1 min-w-0 ' : 'w-full ') . ($isVertical ? 'h-full min-h-0 ' : '') . ($controlsPosition === 'outside' ? 'flex items-center gap-2 sm:gap-3 ' : '') . ($forwardRoundedClasses !== '' && $controlsPosition !== 'outside' ? 'overflow-hidden ' . $forwardRoundedClasses . ' ' : '') . $viewportClass) }}">
        {{-- Controls BEFORE Track in DOM Order (Accessibility & Tab Sequence) --}}
        @if ($showControls && $controlsPosition === 'outside')
            <div vibe:slider:controls class="shrink-0 z-20">
                @if (isset($prev))
                    {{ $prev }}
                @else
                    <vibe:slider.prev :variant="$controlsVariant" :size="$controlsSize" :label="$prevLabel" :class="$prevClass" />
                @endif
            </div>
        @elseif ($showControls && $controlsPosition === 'inside')
            <div vibe:slider:controls class="{{ trim('pointer-events-none absolute inset-0 z-20 flex items-center justify-between px-2 sm:px-3 ' . $controlsClass) }}">
                @if ($hasControlsSlot)
                    <div class="pointer-events-auto w-full flex items-center justify-between">{{ $controls }}</div>
                @else
                    <div class="pointer-events-auto">
                        @if (isset($prev))
                            {{ $prev }}
                        @else
                            <vibe:slider.prev :variant="$controlsVariant" :size="$controlsSize" :label="$prevLabel" :class="$prevClass" />
                        @endif
                    </div>
                    <div class="pointer-events-auto">
                        @if (isset($next))
                            {{ $next }}
                        @else
                            <vibe:slider.next :variant="$controlsVariant" :size="$controlsSize" :label="$nextLabel" :class="$nextClass" />
                        @endif
                    </div>
                @endif
            </div>
        @endif

        {{-- Top-Left / Top-Right Floating Counter, Play/Pause & Fullscreen Triggers --}}
        @if ($counter && in_array($resolvedCounterPosition, ['top-left', 'top-right'], true))
            <div class="{{ trim('pointer-events-none absolute top-3 z-20 ' . ($resolvedCounterPosition === 'top-right' ? 'right-3' : 'left-3')) }}">
                <span class="{{ trim('inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-black/40 backdrop-blur-md border border-white/15 text-white text-xs font-mono font-medium ' . $counterClass) }}">
                    <span x-text="totalSlides > 0 ? (activeIndex + 1) : 0">1</span>
                    <span>/</span>
                    <span x-text="totalSlides">0</span>
                </span>
            </div>
        @endif

        @if ($showFloatingFullscreen || ($showPlayButton && $controlsPosition !== 'top-right'))
            <div class="{{ trim('absolute top-3 z-20 flex items-center gap-1.5 ' . ($fullscreenPosition === 'top-left' ? 'left-3' : 'right-3')) }}">
                @if ($showPlayButton && $controlsPosition !== 'top-right')
                    @if ($hasPlayButtonSlot)
                        {{ $playButton }}
                    @else
                        <vibe:button
                            type="button"
                            :variant="$controlsVariant === 'glass' ? 'unstyled' : $controlsVariant"
                            size="icon-md"
                            @click="toggleAutoplay()"
                            x-bind:aria-label="{{ $playTitleExpr }}"
                            x-bind:title="{{ $playTitleExpr }}"
                            class="{{ trim('vibe-slider-control-btn rounded-full min-w-6 min-h-6 ' . ($controlsVariant === 'glass' ? 'bg-black/40 hover:bg-black/70 active:scale-95 text-white/85 hover:text-white backdrop-blur-md border border-white/15 shadow-lg focus-visible:ring-white/80 focus-visible:ring-offset-0' : '')) }}"
                        >
                            <template x-if="isPlaying">
                                <svg class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="4" width="4" height="16" rx="1"/><rect x="14" y="4" width="4" height="16" rx="1"/></svg>
                            </template>
                            <template x-if="!isPlaying">
                                <svg class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                            </template>
                        </vibe:button>
                    @endif
                @endif

                @if ($showFloatingFullscreen)
                    @if (isset($fullscreenButton))
                        {{ $fullscreenButton }}
                    @else
                        <vibe:slider.fullscreen :variant="$controlsVariant" :class="$fullscreenClass" />
                    @endif
                @endif
            </div>
        @endif

        {{-- Top Inside Indicators --}}
        @if ($resolvedIndicators !== 'none' && $indicatorsPosition === 'top-inside')
            <div class="pointer-events-none absolute inset-x-0 top-3 z-20 flex justify-center px-4">
                <div class="pointer-events-auto">
                    @if ($hasIndicatorsSlot)
                        {{ $indicators }}
                    @else
                        <vibe:slider.indicators
                            :type="$resolvedIndicators"
                            :variant="$resolvedIndicatorVariant"
                            :indicatorClass="$indicatorClass"
                            :activeClass="$activeIndicatorClass"
                            :class="$indicatorsClass"
                        />
                    @endif
                </div>
            </div>
        @endif

        {{-- Scroll-Snap Track --}}
        <div
            x-ref="track"
            vibe:slider:track
            role="group"
            tabindex="0"
            aria-label="{{ __('vibe/slider.slides_label') }}"
            style="{{ $trackStyle }}"
            @pointerdown="onPointerDown($event)"
            @touchstart.passive="onTouchStart($event)"
            @touchend.passive="onTouchEnd($event)"
            :class="{ 'is-dragging cursor-grabbing': isDragging }"
            class="{{ trim('vibe-slider-track w-full min-w-0 focus-visible:outline-2 focus-visible:outline-ring focus-visible:outline-offset-2 ' . ($controlsPosition === 'outside' ? 'flex-1 ' : '') . ($forwardRoundedClasses !== '' ? $forwardRoundedClasses . ' ' : '') . $trackClass) }}"
        >
            @if (is_array($items) && count($items) > 0)
                @foreach ($items as $item)
                    <vibe:slider.item
                        :src="$item['src'] ?? null"
                        :previewSrc="$item['previewSrc'] ?? null"
                        :video="$item['video'] ?? null"
                        :poster="$item['poster'] ?? null"
                        :videoType="$item['videoType'] ?? null"
                        :muted="$item['muted'] ?? true"
                        :loopVideo="$item['loopVideo'] ?? true"
                        :videoControls="$item['videoControls'] ?? false"
                        :autoplayVideo="$item['autoplayVideo'] ?? true"
                        :alt="$item['alt'] ?? ''"
                        :title="$item['title'] ?? null"
                        :subtitle="$item['subtitle'] ?? null"
                        :description="$item['description'] ?? null"
                        :caption="$item['caption'] ?? null"
                        :badge="$item['badge'] ?? null"
                        :href="$item['href'] ?? null"
                        :label="$item['label'] ?? null"
                        :thumb="$item['thumb'] ?? null"
                        :textPosition="$item['textPosition'] ?? 'overlay-bottom'"
                        :scrim="$item['scrim'] ?? false"
                        :zoom="$item['zoom'] ?? null"
                        :fullscreen="$item['fullscreen'] ?? null"
                    />
                @endforeach
            @else
                {{ $slot }}
            @endif
        </div>

        {{-- Outside Next Control (after track visually while prev precedes track) --}}
        @if ($showControls && $controlsPosition === 'outside')
            <div vibe:slider:controls class="shrink-0 z-20">
                @if (isset($next))
                    {{ $next }}
                @else
                    <vibe:slider.next :variant="$controlsVariant" :size="$controlsSize" :label="$nextLabel" :class="$nextClass" />
                @endif
            </div>
        @endif

        {{-- Bottom Inside Indicators --}}
        @if ($resolvedIndicators !== 'none' && in_array($indicatorsPosition, ['bottom-inside', 'inside'], true))
            <div class="pointer-events-none absolute inset-x-0 bottom-3 z-20 flex justify-center px-4">
                <div class="pointer-events-auto">
                    @if ($hasIndicatorsSlot)
                        {{ $indicators }}
                    @else
                        <vibe:slider.indicators
                            :type="$resolvedIndicators"
                            :variant="$resolvedIndicatorVariant"
                            :indicatorClass="$indicatorClass"
                            :activeClass="$activeIndicatorClass"
                            :class="$indicatorsClass"
                        />
                    @endif
                </div>
            </div>
        @endif

        {{-- Left / Right Inside Indicators --}}
        @if ($resolvedIndicators !== 'none' && in_array($indicatorsPosition, ['left-inside', 'right-inside'], true))
            <div class="{{ trim('pointer-events-none absolute inset-y-0 z-20 flex items-center ' . ($indicatorsPosition === 'left-inside' ? 'left-3' : 'right-3')) }}">
                <div class="pointer-events-auto">
                    @if ($hasIndicatorsSlot)
                        {{ $indicators }}
                    @else
                        <vibe:slider.indicators
                            :type="$resolvedIndicators"
                            :variant="$resolvedIndicatorVariant"
                            orientation="vertical"
                            :indicatorClass="$indicatorClass"
                            :activeClass="$activeIndicatorClass"
                            :class="$indicatorsClass"
                        />
                    @endif
                </div>
            </div>
        @endif

        {{-- Bottom-Right Floating Counter --}}
        @if ($counter && $resolvedCounterPosition === 'bottom-right')
            <div class="pointer-events-none absolute bottom-3 right-3 z-20">
                <span class="{{ trim('inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-black/40 backdrop-blur-md border border-white/15 text-white text-xs font-mono font-medium ' . $counterClass) }}">
                    <span x-text="totalSlides > 0 ? (activeIndex + 1) : 0">1</span>
                    <span>/</span>
                    <span x-text="totalSlides">0</span>
                </span>
            </div>
        @endif
    </div>

    @if ($resolvedIndicators !== 'none' && $indicatorsPosition === 'right')
        @if ($hasIndicatorsSlot)
            <div class="{{ trim('shrink-0 ' . $indicatorsClass) }}">{{ $indicators }}</div>
        @else
            <vibe:slider.indicators
                :type="$resolvedIndicators"
                :variant="$resolvedIndicatorVariant"
                orientation="vertical"
                :indicatorClass="$indicatorClass"
                :activeClass="$activeIndicatorClass"
                class="{{ trim('shrink-0 ' . $indicatorsClass) }}"
            />
        @endif
    @endif

    @if ($isSideIndicatorsOutside)
        </div>
    @endif

    {{-- Bottom Controls Bar (when controlsPosition="bottom-right" or "bottom-between") --}}
    @if ($showControls && in_array($controlsPosition, ['bottom-right', 'bottom-between'], true))
        <div vibe:slider:controls class="{{ trim('flex items-center gap-2 mt-3 ' . ($controlsPosition === 'bottom-between' ? 'justify-between' : 'justify-end') . ' ' . $controlsClass) }}">
            @if ($controlsPosition === 'bottom-between' && $counter)
                <span class="{{ trim('text-xs font-mono text-muted-foreground ' . $counterClass) }}">
                    <span x-text="totalSlides > 0 ? (activeIndex + 1) : 0">1</span> / <span x-text="totalSlides">0</span>
                </span>
            @endif
            <div class="flex items-center gap-2">
                @if ($isFullscreen && $fullscreenPosition === 'controls')
                    <vibe:slider.fullscreen :variant="$controlsVariant" :size="$controlsSize" :class="$fullscreenClass" />
                @endif
                @if (isset($prev))
                    {{ $prev }}
                @else
                    <vibe:slider.prev :variant="$controlsVariant" :size="$controlsSize" :label="$prevLabel" :class="$prevClass" />
                @endif
                @if (isset($next))
                    {{ $next }}
                @else
                    <vibe:slider.next :variant="$controlsVariant" :size="$controlsSize" :label="$nextLabel" :class="$nextClass" />
                @endif
            </div>
        </div>
    @endif

    {{-- Bottom Outside Indicators --}}
    @if ($resolvedIndicators !== 'none' && $indicatorsPosition === 'bottom')
        @if ($hasIndicatorsSlot)
            <div class="{{ trim('vibe-slider-outside-chrome mt-3 ' . $indicatorsClass) }}">{{ $indicators }}</div>
        @else
            <vibe:slider.indicators
                :type="$resolvedIndicators"
                :variant="$resolvedIndicatorVariant"
                :indicatorClass="$indicatorClass"
                :activeClass="$activeIndicatorClass"
                class="{{ trim('vibe-slider-outside-chrome mt-3 ' . $indicatorsClass) }}"
            />
        @endif
    @endif

    {{-- Polite Live Region for Screen Readers (silent on initial load) --}}
    <p class="sr-only" role="status" aria-live="polite" x-text="statusMessage"></p>

    {{-- Optional Footer Slot --}}
    @if (isset($footer))
        <div class="vibe-slider-footer w-full mt-3">
            {{ $footer }}
        </div>
    @endif
</section>
