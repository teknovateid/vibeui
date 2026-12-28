@blaze

@props([
    'id' => null,
    'title' => null,
    'description' => null,
    'position' => 'bottom',
    'width' => 'w-72',
    'on' => 'click',
    'hover' => false,
    'offset' => 8,
    'arrow' => false,
    'closeButton' => false,
    'closeOutside' => true,
    'closeOnEscape' => true,
    'bare' => false,
])

@php
    $popoverId = $id ?? uniqid('popover-');
    $panelId = $popoverId . '-panel';
    $titleId = $popoverId . '-title';
    $mode = ($hover || $on === 'hover') ? 'hover' : 'click';
    $validPositions = ['bottom', 'bottom-start', 'bottom-end', 'top', 'top-start', 'top-end', 'left', 'right'];
    $normalizedPosition = in_array($position, $validPositions, true) ? $position : 'bottom';
    $widthClass = (str_starts_with((string) $width, 'w-') || str_starts_with((string) $width, 'max-w-'))
        ? (string) $width
        : "w-{$width}";
    $slotHtml = (string) $slot;
    $hasCompoundSlots = ! $bare && (
        str_contains($slotHtml, 'vibe-popover-header')
        || str_contains($slotHtml, 'vibe-popover-content')
        || str_contains($slotHtml, 'vibe-popover-footer')
    );
    $hasCustomCloseButton = str_contains($slotHtml, 'vibe-popover-close');
    $hasPropHeader = ! $bare && (filled($title) || filled($description) || ($closeButton && ! $hasCompoundSlots));
    $showFloatingClose = ! $bare && $closeButton && $hasCompoundSlots && ! $hasCustomCloseButton && ! $hasPropHeader;
    $hasFooter = ! $bare && isset($footer);

    $triggerHtml = isset($trigger) ? (string) $trigger : '';
    $hasNativeInteractive = (bool) preg_match('/<(?:button|a)\b/i', $triggerHtml);
    $hasRoleButton = ! $hasNativeInteractive && (bool) preg_match('/\brole=["\']button["\']/i', $triggerHtml);
    $hasInteractiveChild = $hasNativeInteractive || $hasRoleButton;

    if ($triggerHtml !== '') {
        if ($mode === 'click') {
            $clickAttrs = ':aria-expanded="open ? \'true\' : \'false\'" aria-controls="' . e($panelId) . '"';
            if ($hasNativeInteractive) {
                $triggerHtml = preg_replace('/<(button|a)\b(?![^>]*\baria-expanded=)/i', '<$1 ' . $clickAttrs, $triggerHtml, 1) ?? $triggerHtml;
            } elseif ($hasRoleButton) {
                $triggerHtml = preg_replace('/(<[a-z0-9-]+\b[^>]*\brole=["\']button["\'])(?![^>]*\baria-expanded=)/i', '$1 ' . $clickAttrs, $triggerHtml, 1) ?? $triggerHtml;
            }
        } else {
            $hoverAttrs = 'aria-describedby="' . e($panelId) . '"';
            if ($hasNativeInteractive) {
                $triggerHtml = preg_replace('/<(button|a)\b(?![^>]*\baria-describedby=)/i', '<$1 ' . $hoverAttrs, $triggerHtml, 1) ?? $triggerHtml;
            } elseif ($hasRoleButton) {
                $triggerHtml = preg_replace('/(<[a-z0-9-]+\b[^>]*\brole=["\']button["\'])(?![^>]*\baria-describedby=)/i', '$1 ' . $hoverAttrs, $triggerHtml, 1) ?? $triggerHtml;
            }
        }
    }

    $config = [
        'id' => $popoverId,
        'position' => $normalizedPosition,
        'offset' => (int) $offset,
        'mode' => $mode,
        'arrow' => (bool) $arrow,
        'closeOutside' => (bool) $closeOutside,
        'closeOnEscape' => (bool) $closeOnEscape,
    ];
@endphp

@pushOnce('head', 'vibe-popover-scripts')
    @vite(['resources/js/vibe/popover.js'])
@endPushOnce

<div
    id="{{ $popoverId }}"
    vibe:popover-root
    x-data="vibePopover(@js($config))"
    @open-popover.window="handleWindowEvent($event, 'open')"
    @close-popover.window="handleWindowEvent($event, 'close')"
    @toggle-popover.window="handleWindowEvent($event, 'toggle')"
    @keydown.escape.window="handleEscape($event)"
    @click.outside="handleOutsideClick($event)"
    @mouseenter="handleMouseEnter()"
    @mouseleave="handleMouseLeave()"
    @focusin="handleFocusIn()"
    @focusout="handleFocusOut($event)"
    {{ $attributes->twMerge(['class' => 'vibe-popover relative inline-block text-left']) }}
>
    @if (isset($trigger))
        <div
            x-ref="trigger"
            class="vibe-popover-trigger inline-block cursor-pointer"
            @click="handleTriggerClick($event)"
            @if ($mode === 'click' && ! $hasInteractiveChild)
                role="button"
                tabindex="0"
                :aria-expanded="open ? 'true' : 'false'"
                aria-controls="{{ $panelId }}"
                @keydown="handleTriggerKeydown($event)"
            @elseif ($mode === 'hover' && ! $hasInteractiveChild)
                tabindex="0"
                aria-describedby="{{ $panelId }}"
            @endif
        >
            {!! $triggerHtml !!}
        </div>
    @endif

    <div
        x-ref="panel"
        id="{{ $panelId }}"
        hidden
        data-placement="{{ match (true) { str_starts_with($normalizedPosition, 'top') => 'top', $normalizedPosition === 'left' => 'left', $normalizedPosition === 'right' => 'right', default => 'bottom' } }}"
        @if ($mode === 'hover')
            role="tooltip"
        @endif
        @if (filled($title) && ! $bare)
            aria-labelledby="{{ $titleId }}"
        @endif
        x-init="$nextTick(() => { if (!$el.hasAttribute('aria-labelledby') && !$el.hasAttribute('aria-label')) { const h = $el.querySelector('.vibe-popover-header'); if (h) { if (!h.id) h.id = '{{ $titleId }}'; $el.setAttribute('aria-labelledby', h.id); } } if (!$el.hasAttribute('aria-describedby')) { const c = $el.querySelector('.vibe-popover-content[id]'); if (c) $el.setAttribute('aria-describedby', c.id); } })"
        @mouseenter="handleMouseEnter()"
        @mouseleave="handleMouseLeave()"
        @focusout="handleFocusOut($event)"
        class="vibe-popover-panel fixed z-50 {{ $widthClass }}"
    >
        <div class="vibe-popover-surface relative flex flex-col bg-popover border border-border text-popover-foreground shadow-xl">
            @if ($showFloatingClose)
                <div class="absolute top-2.5 inset-e-2.5 z-20">
                    <vibe:popover.close :popover-id="$popoverId" />
                </div>
            @endif

            @if ($hasPropHeader)
                <vibe:popover.header class="flex-row items-start justify-between gap-3">
                    <div class="min-w-0 flex-1 space-y-0.5">
                        @if (filled($title))
                            <h3 id="{{ $titleId }}" vibe:toc:ignore class="text-sm font-semibold leading-snug text-popover-foreground truncate">
                                {{ $title }}
                            </h3>
                        @endif
                        @if (filled($description))
                            <p class="text-xs leading-relaxed text-muted-foreground">
                                {{ $description }}
                            </p>
                        @endif
                    </div>
                    @if ($closeButton)
                        <vibe:popover.close :popover-id="$popoverId" />
                    @endif
                </vibe:popover.header>
            @endif

            @if ($bare || $hasCompoundSlots)
                {{ $slot }}
            @else
                <div x-ref="body" class="vibe-popover-content relative z-10 flex-1 min-h-0 max-h-[75dvh] p-4 text-sm text-popover-foreground" :class="bodyScrollable ? 'overflow-y-auto scrollbar' : 'overflow-visible'">
                    {{ $slot }}
                </div>
            @endif

            @if ($hasFooter)
                <vibe:popover.footer>
                    {{ $footer }}
                </vibe:popover.footer>
            @endif

            @if ($arrow)
                <span class="vibe-popover-arrow" aria-hidden="true"></span>
            @endif
        </div>
    </div>
</div>
