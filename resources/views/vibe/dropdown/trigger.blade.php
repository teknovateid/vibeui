@blaze

@props([
    'keyboard' => true,
])

@php
    $triggerHtml = (string) $slot;
    $hasNativeInteractive = (bool) preg_match('/<(?:button|a)\b/i', $triggerHtml);
    $hasRoleButton = !$hasNativeInteractive && (bool) preg_match('/\brole=["\']button["\']/i', $triggerHtml);
    $hasInteractiveChild = $hasNativeInteractive || $hasRoleButton;

    if ($hasNativeInteractive) {
        $triggerHtml = preg_replace(
            '/<(button|a)\b(?![^>]*\baria-haspopup=)/i',
            '<$1 aria-haspopup="menu" :aria-expanded="open ? \'true\' : \'false\'" :aria-controls="id + \'-menu\'"',
            $triggerHtml,
            1,
        ) ?? $triggerHtml;
    } elseif ($hasRoleButton) {
        $triggerHtml = preg_replace(
            '/(<[a-z0-9-]+\b[^>]*\brole=["\']button["\'])(?![^>]*\baria-haspopup=)/i',
            '$1 aria-haspopup="menu" :aria-expanded="open ? \'true\' : \'false\'" :aria-controls="id + \'-menu\'"',
            $triggerHtml,
            1,
        ) ?? $triggerHtml;
    }
@endphp

<div
    @click="toggle()"
    @if (!$hasInteractiveChild)
        role="button"
        tabindex="0"
        aria-haspopup="menu"
        :aria-expanded="open ? 'true' : 'false'"
        :aria-controls="id + '-menu'"
        @if ($keyboard)
            @keydown.enter.prevent="toggle()"
            @keydown.space.prevent="toggle()"
        @endif
    @endif
    @if ($keyboard)
        @keydown.arrow-down.prevent="if (!open) { show(); $nextTick(() => focusFirst()); }"
    @endif
    {{ $attributes->twMerge(['class' => 'vibe-dropdown-trigger cursor-pointer inline-block']) }}
>
    {!! $triggerHtml !!}
</div>
