@blaze(fold: true)

@props([
    'variant' => 'default',
    'size' => 'default',
    'sticky' => false,
    'scrolledClass' => null,
    'unscrolledClass' => null,
    'threshold' => 10,
])

@php
    $isSticky = $variant === 'sticky' || (bool) $sticky;
    $colorVariant = $variant === 'sticky' ? 'header' : $variant;
    $hasCustomClasses = !empty($scrolledClass) || !empty($unscrolledClass);

    $colorClasses = match ($colorVariant) {
        'header' => [
            'normal' => 'bg-header text-header-foreground border-b border-header-border',
            'scrolled' => '[&.is-scrolled]:bg-header/80 [&.is-scrolled]:border-header-border/80',
            'text' => 'text-header-foreground',
        ],
        'muted' => [
            'normal' => 'bg-muted text-muted-foreground border-b border-border',
            'scrolled' => '[&.is-scrolled]:bg-muted/80 [&.is-scrolled]:border-border/80',
            'text' => 'text-muted-foreground',
        ],
        'glass' => [
            'normal' => 'bg-header/80 text-header-foreground backdrop-blur-md border-b border-header-border/70',
            'scrolled' => '[&.is-scrolled]:bg-header/80 [&.is-scrolled]:border-header-border/80',
            'text' => 'text-header-foreground',
        ],
        'bordered' => [
            'normal' => 'bg-card text-card-foreground border border-border rounded-xl',
            'scrolled' => '[&.is-scrolled]:bg-card/85 [&.is-scrolled]:border-border/80',
            'text' => 'text-card-foreground',
        ],
        'transparent' => [
            'normal' => 'bg-transparent text-foreground border-b border-transparent',
            'scrolled' => '[&.is-scrolled]:bg-card/80 [&.is-scrolled]:border-border/80',
            'text' => 'text-foreground',
        ],
        'primary' => [
            'normal' => 'bg-primary text-primary-foreground border-b border-primary/80',
            'scrolled' => '[&.is-scrolled]:bg-primary/90 [&.is-scrolled]:border-primary/80',
            'text' => 'text-primary-foreground',
        ],
        'card', 'default' => [
            'normal' => 'bg-card text-card-foreground border-b border-border',
            'scrolled' => '[&.is-scrolled]:bg-card/80 [&.is-scrolled]:border-border/80',
            'text' => 'text-card-foreground',
        ],
        default => [
            'normal' => 'bg-card text-card-foreground border-b border-border',
            'scrolled' => '[&.is-scrolled]:bg-card/80 [&.is-scrolled]:border-border/80',
            'text' => 'text-card-foreground',
        ],
    };

    $baseClasses = $isSticky
        ? "flex items-center justify-between shrink-0 {$colorClasses['text']} border-b border-transparent bg-transparent transition-[background-color,border-color,backdrop-filter,box-shadow] duration-200" . (!$hasCustomClasses ? " {$colorClasses['scrolled']} [&.is-scrolled]:backdrop-blur-md [&.is-scrolled]:shadow-2xs" : '')
        : "flex items-center justify-between shrink-0 {$colorClasses['normal']}";

    $variantClasses = $isSticky
        ? trim('vibe-header-sticky vibe-header-variant-sticky sticky top-0 z-50' . ($hasCustomClasses ? ' has-custom-scrolled' : ''))
        : '';

    $sizeClasses = match ($size) {
        'sm' => 'py-1.5 px-3 sm:py-2.5 sm:px-4',
        'md', 'default' => 'py-4 px-6',
        'lg' => 'py-6 px-8',
        default => 'py-4 px-6',
    };

    $compiledClasses = trim("vibe-header vibe-header-variant-{$colorVariant} {$baseClasses} {$sizeClasses} {$variantClasses} group/header");
@endphp

@if ($isSticky)
    <header
        x-data="{
            isScrolled: false,
            threshold: {{ (int) $threshold }},
            _target: null,
            _onScroll: null,
            init() {
                let findScrollTarget = () => {
                    if (window.VibeCore) return window.VibeCore.getScrollContainer(this.$el);
                    let parent = this.$el.parentElement;
                    while (parent && parent !== document.body && parent !== document.documentElement) {
                        let style = window.getComputedStyle(parent);
                        if (style.overflowY === 'auto' || style.overflowY === 'scroll') {
                            return parent;
                        }
                        parent = parent.parentElement;
                    }
                    return window;
                };

                this._target = findScrollTarget();
                this._onScroll = () => {
                    let containerScroll = (this._target !== window) ? this._target.scrollTop : 0;
                    let windowScroll = window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
                    let currentScroll = Math.max(containerScroll, windowScroll);
                    this.isScrolled = currentScroll > this.threshold;
                };

                this._onScroll();
                this._target.addEventListener('scroll', this._onScroll, { passive: true });
                if (this._target !== window) {
                    window.addEventListener('scroll', this._onScroll, { passive: true });
                }
            },
            destroy() {
                if (this._target && this._onScroll) {
                    this._target.removeEventListener('scroll', this._onScroll);
                    if (this._target !== window) {
                        window.removeEventListener('scroll', this._onScroll);
                    }
                }
            }
        }"
        @if ($hasCustomClasses)
            :class="isScrolled ? 'is-scrolled {{ $scrolledClass }}' : '{{ $unscrolledClass }}'"
        @else
            :class="{ 'is-scrolled': isScrolled }"
        @endif
        {{ $attributes->twMerge(['class' => $compiledClasses]) }}
    >
        {{ $slot }}
    </header>
@else
    <header {{ $attributes->twMerge(['class' => $compiledClasses]) }}>
        {{ $slot }}
    </header>
@endif
