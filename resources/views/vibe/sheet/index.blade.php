@blaze

@props([
    'variant' => 'default',
    'layout' => 'fixed', // relative, fixed, sticky, absolute (default: fixed for slide-over drawer)
    'id' => null,
    'position' => 'right', // left, right, top, bottom (default: right)
    'behavior' => 'collapsible', // static, collapsible, minify (default: collapsible)
    'resizable' => false,
    'resizeHandle' => 'auto', // 'auto' | 'edge' | 'both' | 'none' | false | named slot <x-slot:resizeHandle>
    'size' => null, // preset: sm, md, lg, xl, 2xl, or numeric px
    'defaultSize' => null, // explicit default size in px
    'mobileSize' => null, // explicit mobile size in px (default: min(defaultSize, 280))
    'minSize' => 0,
    'maxSize' => 600,
    'minifiedSize' => 80,
    'showToggle' => false,
    'persist' => false, // save to localstorage
    'defaultState' => null, // smart default: 'collapsed' for fixed/absolute, 'expanded' for relative/sticky
    'closeOnOutsideClick' => null, // smart default: true for fixed/absolute, false for relative/sticky
    'dismissible' => null, // alias for closeOnOutsideClick
    'backdrop' => null, // smart default: true for fixed, false for relative/absolute/sticky
    'backdropClass' => null,
    'teleport' => null, // smart default: true for fixed, false for relative/absolute/sticky
    'dismissibleButton' => null, // smart default: true for fixed/absolute, false for relative/sticky
    'animation' => 'slide', // slide (default)/true/auto, pop, bounce, shake, pulse, wobble, false/'none'
])

@php
    $id = $id ?? uniqid('sheet-');

    $resolvedSize = 350;
    if ($defaultSize !== null) {
        $resolvedSize = (int) $defaultSize;
    } elseif ($size !== null) {
        $resolvedSize = match ($size) {
            'sm' => 300,
            'md' => 380,
            'lg' => 500,
            'xl' => 640,
            '2xl' => 768,
            default => is_numeric($size) ? (int) $size : 350,
        };
    }
    $defaultSize = $resolvedSize;
    if ($maxSize < $defaultSize) {
        $maxSize = $defaultSize + 200;
    }

    $hasWFullClass = str_contains($attributes->get('class', ''), 'w-full');
    $resolvedMobileSize = 280;
    if ($mobileSize !== null) {
        $resolvedMobileSize = $mobileSize === 'full' ? 'full' : (is_numeric($mobileSize) ? (int) $mobileSize : $mobileSize);
    } elseif ($hasWFullClass) {
        $resolvedMobileSize = 'full';
    } elseif ($variant === 'sidebar') {
        $resolvedMobileSize = min($defaultSize, 280);
    } else {
        $resolvedMobileSize = min($defaultSize, 280);
    }
    $mobileSize = $resolvedMobileSize;

    $dimensionLimitClasses = ($variant === 'sidebar')
        ? (in_array($position, ['left', 'right'])
            ? 'max-w-[calc(100vw-3rem)] md:max-w-full max-h-full'
            : 'max-h-[calc(100dvh-3rem)] md:max-h-full max-w-full')
        : 'max-w-full max-h-full';

    $isOverlay = in_array($layout, ['fixed', 'absolute']);

    if ($defaultState === null) {
        $defaultState = $isOverlay ? 'collapsed' : 'expanded';
    }

    if ($closeOnOutsideClick === null) {
        if ($dismissible !== null) {
            $closeOnOutsideClick = (bool) $dismissible;
        } else {
            $closeOnOutsideClick = $isOverlay;
        }
    }

    if ($backdrop === null) {
        $backdrop = ($layout === 'fixed');
    }

    if ($teleport === null) {
        $teleport = ($layout === 'fixed');
    }

    $hasCustomCloseButton = isset($slot) && str_contains((string) $slot, 'vibe-sheet-close');

    $customEdgeHandleSlot = $resizeHandle instanceof \Illuminate\View\ComponentSlot ? $resizeHandle : null;
    $resizeHandleMode = $customEdgeHandleSlot !== null
        ? 'edge'
        : ($resizeHandle === false || $resizeHandle === 'false' || $resizeHandle === 'none'
            ? 'none'
            : (is_string($resizeHandle) ? $resizeHandle : 'auto'));
    $hasCustomResizeHandle = isset($slot) && str_contains((string) $slot, 'vibe-sheet-custom-handle');
    $showEdgeResizeHandle = (bool) $resizable && match ($resizeHandleMode) {
        'none' => false,
        'edge', 'both' => true,
        default => ! $hasCustomResizeHandle,
    };

    if ($dismissibleButton === null) {
        $dismissibleButton = $isOverlay && ! $hasCustomCloseButton;
    } else {
        $parsed = filter_var($dismissibleButton, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        $dismissibleButton = $parsed !== null ? $parsed : (bool) $dismissibleButton;
    }

    $positionClasses = match ($position) {
        'left' => 'border-r',
        'right' => 'border-l',
        'top' => 'border-b',
        'bottom' => 'border-t',
        default => 'border-l',
    };

    $variantClasses = match ($variant) {
        'sidebar' => 'bg-sidebar text-sidebar-foreground border-sidebar-border',
        'muted' => 'bg-muted text-muted-foreground border-border',
        'card', 'default' => 'bg-card text-card-foreground border-border',
        default => 'bg-card text-card-foreground border-border',
    };

    $layoutClasses = match ($layout) {
        'fixed' => match ($position) {
            'left' => 'fixed left-0 top-0 bottom-0 h-screen h-dvh shadow-2xl',
            'right' => 'fixed right-0 top-0 bottom-0 h-screen h-dvh shadow-2xl',
            'top' => 'fixed top-0 left-0 right-0 w-full shadow-2xl',
            'bottom' => 'fixed bottom-0 left-0 right-0 w-full shadow-2xl',
            default => 'fixed right-0 top-0 bottom-0 h-screen h-dvh shadow-2xl',
        },
        'absolute' => match ($position) {
            'left' => 'absolute left-0 top-0 bottom-0 h-full shadow-2xl',
            'right' => 'absolute right-0 top-0 bottom-0 h-full shadow-2xl',
            'top' => 'absolute top-0 left-0 right-0 w-full shadow-2xl',
            'bottom' => 'absolute bottom-0 left-0 right-0 w-full shadow-2xl',
            default => 'absolute right-0 top-0 bottom-0 h-full shadow-2xl',
        },
        'sticky' => match ($position) {
            'left', 'right' => 'sticky top-0 h-screen h-dvh',
            'top', 'bottom' => 'sticky left-0 w-full',
            default => 'sticky top-0 h-screen h-dvh',
        },
        default => match ($position) {
            'right' => 'relative order-last h-full self-stretch min-h-0',
            'bottom' => 'relative order-last w-full',
            'top' => 'relative w-full',
            default => 'relative h-full self-stretch min-h-0',
        },
    };

    $zIndexClasses = match ($layout) {
        'fixed' => 'z-60',
        'absolute' => 'z-60',
        'sticky' => 'z-20',
        default => 'z-10',
    };

    $usesOverlayGpu = in_array($layout, ['fixed', 'absolute'], true) && $behavior === 'collapsible';

    $initialSize = $defaultSize;
    if ($behavior !== 'static' && ! $usesOverlayGpu) {
        if ($defaultState === 'collapsed') {
            $initialSize = 0;
        } elseif ($defaultState === 'minified') {
            $initialSize = $minifiedSize;
        }
    }

    $innerStyle = $behavior !== 'minify'
        ? match ($position) {
            'right' => "top: 0; right: 0; bottom: 0; width: {$defaultSize}px",
            'bottom' => "left: 0; right: 0; top: 0; height: {$defaultSize}px",
            'top' => "left: 0; right: 0; bottom: 0; height: {$defaultSize}px",
            default => "top: 0; left: 0; bottom: 0; width: {$defaultSize}px",
        }
        : 'top: 0; left: 0; right: 0; bottom: 0';

    $sheetConfigJson = \Illuminate\Support\Js::from([
        'id' => $id,
        'layout' => $layout,
        'behavior' => $behavior,
        'position' => $position,
        'animation' => $animation,
        'minifiedSize' => (int) $minifiedSize,
        'minSize' => (int) $minSize,
        'maxSize' => (int) $maxSize,
        'mobileSize' => (string) $mobileSize,
        'defaultSize' => (int) $defaultSize,
        'size' => (int) $defaultSize,
        'state' => $defaultState,
        'persist' => (bool) $persist,
        'persistKey' => config('vibe.prefix', 'vibe') . '-sheet',
        'resizable' => (bool) $resizable,
        'closeOnOutsideClick' => (bool) $closeOnOutsideClick,
        'teleport' => (bool) $teleport,
    ])->toHtml();

    $sheetXDataExpr = "typeof window.vibeSheet === 'function' ? window.vibeSheet({$sheetConfigJson}) : Object.assign({$sheetConfigJson}, { isResizing: false, isExpanding: false, isEntering: false, isClosing: false, isPopping: false, isInitialized: false, lastTriggerTime: 0, startSize: 0, startPos: 0, isMobile: typeof window !== 'undefined' ? window.innerWidth < 768 : false, get isHorizontal() { return this.position === 'left' || this.position === 'right'; }, get usesOverlayGpuTransition() { return (this.layout === 'fixed' || this.layout === 'absolute') && this.behavior === 'collapsible'; }, get normalizedAnimation() { if (!this.animation || this.animation === false || this.animation === 'false' || this.animation === 'none') return null; if (this.animation === true || this.animation === 'auto' || this.animation === 'slide') return 'slide'; return ['fade-up', 'pop', 'bounce', 'pulse', 'wobble', 'shake'].includes(this.animation) ? this.animation : null; }, get usesOverlayEntryKeyframe() { var a = this.normalizedAnimation; return Boolean(a && a !== 'pulse' && (this.layout === 'fixed' || this.layout === 'absolute')); }, get activeAnimationClass() { var c = []; if (this.isPopping) c.push('animate-vibe-dismiss-pop'); var a = this.normalizedAnimation; if (this.state !== 'collapsed' && a === 'pulse') c.push('animate-vibe-pulse'); if (this.isEntering) { if (a === 'slide' && (this.layout === 'fixed' || this.layout === 'absolute')) c.push('animate-vibe-slide-' + (this.position || 'right')); else if (a === 'fade-up') c.push('animate-vibe-fade-up'); else if (a === 'pop') c.push('animate-vibe-pop'); else if (a === 'bounce') c.push('animate-vibe-bounce'); else if (a === 'wobble') c.push('animate-vibe-wobble'); else if (a === 'shake' && !c.includes('animate-vibe-shake')) c.push('animate-vibe-shake'); } return c.join(' '); }, get currentSize() { if (this.isResizing || this.behavior === 'static') return this.size; if (!this.usesOverlayGpuTransition && this.state === 'collapsed') return 0; if (this.state === 'minified') return this.isMobile ? 0 : this.minifiedSize; if (this.isMobile) { if (this.mobileSize === 'full') return '100%'; var n = parseInt(this.mobileSize, 10) || 280; var m = this.isHorizontal ? Math.min(n, window.innerWidth - 48) : Math.min(n, window.innerHeight - 48); return Math.max(0, m); } return this.size; }, toggle() {}, close() {}, open() {}, saveToStorage() {}, startResize() {}, doResize() {}, stopResize() {}, stepResize() {}, handleOutsideClick() {}, handleEscape() {}, triggerPop() {}, handleBackdropClick() {}, handleAnimationEnd() {}, init() { var self = this; var attach = function() { if (self._vibeSheetBound || typeof window.vibeSheet !== 'function') return; self._vibeSheetBound = true; var comp = window.vibeSheet({$sheetConfigJson}); Object.keys(comp).forEach(function(k) { if (k !== 'init' && k !== 'isHorizontal' && k !== 'currentSize' && k !== 'usesOverlayGpuTransition' && k !== 'normalizedAnimation' && k !== 'usesOverlayEntryKeyframe' && k !== 'activeAnimationClass' && typeof comp[k] === 'function') { self[k] = comp[k]; } }); comp.init.call(self); }; if (typeof window.vibeSheet === 'function') { attach(); } else { window.addEventListener('vibe-sheet-ready', attach, { once: true }); } } })";

    $xPersist = $attributes->get('x-persist');
    $sheetAttributes = $xPersist !== null ? $attributes->except('x-persist') : $attributes;

    $sheetWindowEventsAttr = "@mouseup.window=\"stopResize()\" @touchend.window=\"stopResize()\" @touchcancel.window=\"stopResize()\" @open-sheet.window=\"let d = \$event.detail; let t = Array.isArray(d) ? d[0] : (typeof d === 'object' && d !== null ? Object.values(d)[0] : d); if (t === '{$id}') { lastTriggerTime = Date.now(); state = 'expanded'; saveToStorage(); }\" @close-sheet.window=\"let d = \$event.detail; let t = Array.isArray(d) ? d[0] : (typeof d === 'object' && d !== null ? Object.values(d)[0] : d); if (t === '{$id}' || t === '*' || !t) { state = 'collapsed'; saveToStorage(); }\" @toggle-sheet.window=\"let d = \$event.detail; let t = Array.isArray(d) ? d[0] : (typeof d === 'object' && d !== null ? Object.values(d)[0] : d); if (t === '{$id}') { lastTriggerTime = Date.now(); toggle(); }\" @keydown.escape.window=\"handleEscape()\"";
    $sheetInitialInlineStyle = ($position === 'left' || $position === 'right' ? "width: {$initialSize}px" : "height: {$initialSize}px") . ($initialSize === 0 ? '; border-width: 0px' : '');
    $sheetAlpineStyleExpr = "[isHorizontal ? (typeof currentSize === 'string' ? `width: \${currentSize}` : `width: \${currentSize}px`) : (typeof currentSize === 'string' ? `height: \${currentSize}` : `height: \${currentSize}px`), (!usesOverlayGpuTransition && currentSize === 0) ? 'border-width: 0' : '', isExpanding ? 'overflow: hidden' : ''].filter(Boolean).join('; ')";
    $sheetAlpineClassExpr = "{ 'is-expanded': state === 'expanded', 'is-collapsed': state === 'collapsed', 'is-minified': state === 'minified', 'is-entering': isEntering, 'is-closing': isClosing, 'is-popping': isPopping, 'vibe-sheet-transition-gpu': usesOverlayGpuTransition && !isResizing && isInitialized && !(isEntering && usesOverlayEntryKeyframe), 'transition-[width,height,transform] duration-300 ease-in-out': !usesOverlayGpuTransition && !isResizing && isInitialized, 'animate-vibe-dismiss-pop': isPopping, 'animate-vibe-shake': isEntering && normalizedAnimation === 'shake', 'animate-vibe-pulse': state !== 'collapsed' && normalizedAnimation === 'pulse', 'animate-vibe-fade-up': isEntering && normalizedAnimation === 'fade-up', 'animate-vibe-pop': isEntering && normalizedAnimation === 'pop', 'animate-vibe-bounce': isEntering && normalizedAnimation === 'bounce', 'animate-vibe-wobble': isEntering && normalizedAnimation === 'wobble', 'animate-vibe-slide-right': isEntering && normalizedAnimation === 'slide' && (layout === 'fixed' || layout === 'absolute') && (position || 'right') === 'right', 'animate-vibe-slide-left': isEntering && normalizedAnimation === 'slide' && (layout === 'fixed' || layout === 'absolute') && position === 'left', 'animate-vibe-slide-top': isEntering && normalizedAnimation === 'slide' && (layout === 'fixed' || layout === 'absolute') && position === 'top', 'animate-vibe-slide-bottom': isEntering && normalizedAnimation === 'slide' && (layout === 'fixed' || layout === 'absolute') && position === 'bottom' }";
    $sheetStaticBaseClass = trim("vibe-sheet vibe-sheet-variant-{$variant}" . ($variant === 'sidebar' ? ' vibe-sheet-sidebar' : '') . " vibe-sheet-{$layout} vibe-sheet-{$position}" . ($usesOverlayGpu ? ' vibe-sheet-overlay-gpu' : '') . " is-{$defaultState}" . ($closeOnOutsideClick ? ' vibe-sheet-dismissible' : '') . " {$variantClasses} flex flex-col shrink-0 " . ($teleport ? 'z-20 pointer-events-auto' : $zIndexClasses) . " {$positionClasses} {$layoutClasses} group/sheet {$dimensionLimitClasses} overflow-visible group-[.is-collapsed]/sheet:overflow-hidden group-[.is-collapsed]/sheet:pointer-events-none group-[.is-collapsed]/sheet:shadow-none");
@endphp

@pushOnce('head', 'vibe-sheet-scripts')
    @vite(['resources/js/vibe/sheet.js'])
@endPushOnce

@if ($xPersist !== null)
<div x-persist="{{ $xPersist }}" class="contents">
@endif
@if ($teleport)
<div class="vibe-sheet-root contents" x-data="{!! $sheetXDataExpr !!}" {!! $sheetWindowEventsAttr !!}>
    <template x-teleport="body">
        <div class="vibe-sheet-overlay-container fixed inset-0 z-60 overflow-hidden pointer-events-none" :class="{ 'pointer-events-none': state === 'collapsed' }">
            @if ($backdrop)
                <div
                    class="vibe-sheet-backdrop fixed inset-0 bg-black/50 backdrop-blur-xs z-10 {{ $defaultState === 'collapsed' ? 'opacity-0 invisible pointer-events-none' : 'opacity-100 visible pointer-events-auto' }} {{ $backdropClass }}"
                    :class="state === 'collapsed' ? 'opacity-0 invisible pointer-events-none' : 'opacity-100 visible pointer-events-auto'"
                    aria-hidden="true"
                    @click="handleBackdropClick()"
                ></div>
            @endif

            <div
                id="{{ $id }}"
                @if ($layout === 'fixed')
                    role="dialog"
                    aria-modal="{{ $backdrop ? 'true' : 'false' }}"
                @endif
                style="{{ $sheetInitialInlineStyle }}"
                :style="{{ $sheetAlpineStyleExpr }}"
                :class="{{ $sheetAlpineClassExpr }}"
                @animationend="handleAnimationEnd($event)"
                @click.outside="handleOutsideClick($event)"
                {{ $sheetAttributes->twMerge(['class' => $sheetStaticBaseClass]) }}
            >
                <vibe:partials.sheet-body
                    :id="$id"
                    :layout="$layout"
                    :behavior="$behavior"
                    :position="$position"
                    :persist="$persist"
                    :defaultSize="$defaultSize"
                    :defaultState="$defaultState"
                    :minSize="$minSize"
                    :maxSize="$maxSize"
                    :minifiedSize="$minifiedSize"
                    :mobileSize="$mobileSize"
                    :innerStyle="$innerStyle"
                    :dismissibleButton="$dismissibleButton"
                    :showToggle="$showToggle"
                    :resizable="$resizable"
                    :showEdgeResizeHandle="$showEdgeResizeHandle"
                    :customEdgeHandle="$customEdgeHandleSlot"
                >{{ $slot }}</vibe:partials.sheet-body>
            </div>
        </div>
    </template>
</div>
@else
<div
    id="{{ $id }}"
    x-data="{!! $sheetXDataExpr !!}"
    @if ($layout === 'fixed' || $layout === 'absolute')
        role="dialog"
        aria-modal="{{ $backdrop ? 'true' : 'false' }}"
    @endif
    {!! $sheetWindowEventsAttr !!}
    @animationend="handleAnimationEnd($event)"
    @click.outside="handleOutsideClick($event)"
    style="{{ $sheetInitialInlineStyle }}"
    :style="{{ $sheetAlpineStyleExpr }}"
    :class="{{ $sheetAlpineClassExpr }}"
    {{ $sheetAttributes->twMerge(['class' => $sheetStaticBaseClass]) }}
>
    <vibe:partials.sheet-body
        :id="$id"
        :layout="$layout"
        :behavior="$behavior"
        :position="$position"
        :persist="$persist"
        :defaultSize="$defaultSize"
        :defaultState="$defaultState"
        :minSize="$minSize"
        :maxSize="$maxSize"
        :minifiedSize="$minifiedSize"
        :mobileSize="$mobileSize"
        :innerStyle="$innerStyle"
        :dismissibleButton="$dismissibleButton"
        :showToggle="$showToggle"
        :resizable="$resizable"
        :showEdgeResizeHandle="$showEdgeResizeHandle"
        :customEdgeHandle="$customEdgeHandleSlot"
    >{{ $slot }}</vibe:partials.sheet-body>
</div>
@endif
@if ($xPersist !== null)
</div>
@endif
