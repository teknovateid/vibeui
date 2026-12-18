@blaze

@props([
    'type' => 'dots', // 'dots' | 'pills' | 'bars' | 'numbers' | 'fraction' | 'progress' | 'thumbnails'
    'variant' => 'primary', // 'primary' | 'light' | 'dark' | 'muted'
    'orientation' => 'horizontal', // 'horizontal' | 'vertical'
    'indicatorClass' => null,
    'activeClass' => null,
])

@php
    $isVertical = $orientation === 'vertical';
    $resolvedType = match ($type) {
        true, 'true' => 'dots',
        false, 'false', 'none' => 'none',
        default => (string) $type,
    };

    [$activeBg, $inactiveBg, $activeText, $ringColor] = match ($variant) {
        'light' => ['bg-white ring-2 ring-white/50 shadow-[0_1px_3px_rgba(0,0,0,0.45)]', 'bg-white/55 hover:bg-white/85 shadow-[0_1px_2px_rgba(0,0,0,0.35)]', 'bg-white text-neutral-900 border-white shadow-xs', 'bg-white'],
        'dark' => ['bg-neutral-900 ring-2 ring-neutral-900/30', 'bg-neutral-900/35 hover:bg-neutral-900/60', 'bg-neutral-900 text-white border-neutral-900', 'bg-neutral-900'],
        'muted' => ['bg-foreground ring-2 ring-foreground/25', 'bg-muted-foreground/35 hover:bg-muted-foreground/60', 'bg-foreground text-background border-foreground', 'bg-foreground'],
        default => ['bg-primary ring-2 ring-primary/30', 'bg-muted-foreground/30 hover:bg-muted-foreground/55', 'bg-primary text-primary-foreground border-primary', 'bg-primary'],
    };

    $goLabelTemplate = __('vibe/slider.go_to_slide');
@endphp

@if ($resolvedType !== 'none')
    <nav
        vibe:slider:indicators="{{ $resolvedType }}"
        aria-label="{{ __('vibe/slider.indicators_label') }}"
        {{ $attributes->twMerge(['class' => trim('vibe-slider-indicators flex items-center justify-center gap-1.5 ' . ($isVertical ? 'flex-col' : ''))]) }}
    >
        @if ($slot->isNotEmpty())
            {{ $slot }}
        @elseif ($resolvedType === 'fraction')
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-card/90 backdrop-blur-xs border border-border/80 text-xs font-mono font-medium text-foreground">
                <span x-text="totalSlides > 0 ? (activeIndex + 1) : 0">1</span>
                <span class="text-muted-foreground">/</span>
                <span x-text="totalSlides">0</span>
            </div>
        @elseif ($resolvedType === 'progress')
            <div
                aria-hidden="true"
                class="{{ $isVertical ? 'vibe-slider-progress-track relative w-1.5 h-32 rounded-full bg-muted overflow-hidden' : 'vibe-slider-progress-track relative w-full max-w-xs h-1.5 rounded-full bg-muted overflow-hidden' }}"
            >
                <div
                    class="{{ $isVertical ? "vibe-slider-progress-fill w-full h-full origin-top transition-transform duration-150 ease-out rounded-full {$ringColor}" : "vibe-slider-progress-fill h-full w-full origin-left rtl:origin-right transition-transform duration-150 ease-out rounded-full {$ringColor}" }}"
                    :style="{ transform: `{{ $isVertical ? 'scaleY' : 'scaleX' }}(${scrollProgress})` }"
                ></div>
            </div>
        @elseif ($resolvedType === 'thumbnails')
            <div class="{{ $isVertical ? 'flex flex-col items-center gap-2 overflow-y-auto hide-scroll p-1 max-h-52 sm:max-h-72' : 'flex items-center gap-2 overflow-x-auto hide-scroll p-1 max-w-full' }}">
                <template x-for="(slide, idx) in slides" :key="idx">
                    <button
                        type="button"
                        @click="goTo(idx, { fromMarker: true })"
                        :aria-current="activeIndex === idx ? 'true' : 'false'"
                        :aria-label="@js($goLabelTemplate).replace(':number', idx + 1)"
                        class="{{ trim('vibe-slider-indicator-btn relative shrink-0 size-12 sm:size-14 rounded-lg overflow-hidden border-2 transition-all cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring ' . $indicatorClass) }}"
                        :class="activeIndex === idx
                            ? '{{ trim('border-primary ring-1 ring-primary/15 opacity-100 ' . $activeClass) }}'
                            : 'border-border/70 opacity-65 hover:opacity-100'"
                    >
                        <template x-if="slide.thumb">
                            <img :src="slide.thumb" :alt="slide.alt" class="size-full object-cover" loading="lazy" />
                        </template>
                        <template x-if="!slide.thumb">
                            <span class="size-full flex items-center justify-center bg-muted text-xs font-semibold text-foreground px-1 truncate" x-text="idx + 1"></span>
                        </template>
                    </button>
                </template>
            </div>
        @elseif ($resolvedType === 'numbers')
            <template x-for="(stopIdx, idx) in navStops" :key="stopIdx">
                <button
                    type="button"
                    @click="goTo(stopIdx, { fromMarker: true })"
                    :aria-current="activeStopIndex === idx ? 'true' : 'false'"
                    :aria-label="@js($goLabelTemplate).replace(':number', idx + 1)"
                    class="{{ trim('vibe-slider-indicator-btn size-7 rounded-full border text-xs font-mono font-semibold inline-flex items-center justify-center transition-all cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring ' . $indicatorClass) }}"
                    :class="activeStopIndex === idx
                        ? '{{ trim($activeText . ' shadow-xs ' . $activeClass) }}'
                        : 'bg-card border-border text-muted-foreground hover:text-foreground hover:bg-muted'"
                    x-text="idx + 1"
                ></button>
            </template>
        @else
            <template x-for="(stopIdx, idx) in navStops" :key="stopIdx">
                <button
                    type="button"
                    @click="goTo(stopIdx, { fromMarker: true })"
                    :aria-current="activeStopIndex === idx ? 'true' : 'false'"
                    :aria-label="@js($goLabelTemplate).replace(':number', idx + 1)"
                    class="vibe-slider-indicator-btn group inline-flex items-center justify-center min-w-6 min-h-6 p-1.5 rounded-full cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                >
                    @if ($resolvedType === 'bars')
                        <span
                            class="{{ trim('block ' . ($isVertical ? 'w-1.5' : 'h-1.5') . ' rounded-full transition-all duration-200 ' . $indicatorClass) }}"
                            :class="activeStopIndex === idx
                                ? '{{ trim(($isVertical ? 'h-8 ' : 'w-8 ') . $activeBg . ' ' . $activeClass) }}'
                                : '{{ ($isVertical ? 'h-4 ' : 'w-4 ') . $inactiveBg }}'"
                        ></span>
                    @elseif ($resolvedType === 'pills')
                        <span
                            class="{{ trim('block rounded-full transition-all duration-200 ' . $indicatorClass) }}"
                            :class="activeStopIndex === idx
                                ? '{{ trim(($isVertical ? 'w-2 h-6 ' : 'h-2 w-6 ') . $activeBg . ' ' . $activeClass) }}'
                                : 'size-2 {{ $inactiveBg }}'"
                        ></span>
                    @else
                        <span
                            class="{{ trim('block rounded-full transition-all duration-200 ' . $indicatorClass) }}"
                            :class="activeStopIndex === idx
                                ? '{{ trim('size-2.5 scale-110 ' . $activeBg . ' ' . $activeClass) }}'
                                : 'size-2 {{ $inactiveBg }}'"
                        ></span>
                    @endif
                </button>
            </template>
        @endif
    </nav>
@endif
