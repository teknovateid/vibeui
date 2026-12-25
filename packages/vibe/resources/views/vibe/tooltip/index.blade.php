@blaze

@props([
    'id' => null,
    'text' => null,
    'position' => 'top',
    'variant' => 'default',
    'delay' => 180,
    'offset' => 6,
    'arrow' => true,
    'toggletip' => false,
    'disabled' => false,
])

@php
    $tooltipId = $id ?? uniqid('tooltip-');
    $validPositions = ['top', 'bottom', 'left', 'right'];
    $normalizedPosition = in_array($position, $validPositions, true) ? $position : 'top';
    $normalizedVariant = $variant === 'surface' ? 'surface' : 'default';
    $hasRichMode = isset($content) || $toggletip;
    $triggerHtml = (string) $slot;
@endphp

@if ($disabled)
    {{ $slot }}
@elseif ($hasRichMode)
    @php
        $triggerAttrs = 'vibe:tooltip:target="' . e($tooltipId) . '"'
            . ($toggletip ? ' vibe:tooltip:toggletip aria-expanded="false" aria-controls="' . e($tooltipId) . '"' : '');
        $hasInteractive = (bool) preg_match('/<(?:button|a)\b/i', $triggerHtml);
        if ($hasInteractive) {
            $triggerHtml = preg_replace('/<(button|a)\b/i', '<$1 ' . $triggerAttrs, $triggerHtml, 1) ?? $triggerHtml;
        }
    @endphp
    @if ($hasInteractive)
        {!! $triggerHtml !!}
    @else
        <span
            {!! $triggerAttrs !!}
            tabindex="0"
            @if ($toggletip) role="button" @endif
            {{ $attributes->twMerge(['class' => 'inline-flex items-center cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-sm']) }}
        >
            {!! $triggerHtml !!}
        </span>
    @endif

    <div
        id="{{ $tooltipId }}"
        popover="hint"
        role="tooltip"
        hidden
        @if ($toggletip) data-toggletip @endif
        data-variant="{{ $normalizedVariant }}"
        data-placement="{{ $normalizedPosition }}"
        data-preferred-placement="{{ $normalizedPosition }}"
        data-offset="{{ (int) $offset }}"
        data-delay="{{ (int) $delay }}"
        data-arrow="{{ $arrow ? 'true' : 'false' }}"
        class="vibe-tooltip-panel fixed"
    >
        <div class="vibe-tooltip-surface">
            @isset($content)
                {{ $content }}
            @else
                {{ $text }}
            @endisset
            @if ($arrow)
                <span class="vibe-tooltip-arrow" aria-hidden="true"></span>
            @endif
        </div>
    </div>
@else
    @php
        $attrParts = 'vibe:tooltip="' . e((string) $text) . '"'
            . ' vibe:tooltip:position="' . e($normalizedPosition) . '"'
            . ($normalizedVariant !== 'default' ? ' vibe:tooltip:variant="' . e($normalizedVariant) . '"' : '')
            . ((int) $delay !== 180 ? ' vibe:tooltip:delay="' . (int) $delay . '"' : '')
            . ((int) $offset !== 6 ? ' vibe:tooltip:offset="' . (int) $offset . '"' : '')
            . (! $arrow ? ' vibe:tooltip:arrow="false"' : '');
        $hasInteractive = (bool) preg_match('/<(?:button|a)\b/i', $triggerHtml);
        if ($hasInteractive) {
            $triggerHtml = preg_replace('/<(button|a)\b/i', '<$1 ' . $attrParts, $triggerHtml, 1) ?? $triggerHtml;
        }
    @endphp
    @if ($hasInteractive)
        {!! $triggerHtml !!}
    @else
        <span
            {!! $attrParts !!}
            tabindex="0"
            {{ $attributes->twMerge(['class' => 'inline-flex items-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-sm']) }}
        >
            {!! $triggerHtml !!}
        </span>
    @endif
@endif
