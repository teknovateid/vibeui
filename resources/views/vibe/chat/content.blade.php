@blaze

@aware([
    'align' => 'split',
    'gap' => 'md',
    'surface' => null,
    'label' => null,
    'emptyTitle' => null,
    'emptyDescription' => null,
    'locale' => null,
])

@props([
    'padding' => null, // null | none | sm | md | lg
])

@php
    $resolvedAlign = $attributes->get('align', $align ?? 'split');
    $resolvedGap = $attributes->get('gap', $gap ?? 'md');
    $resolvedLabelInput = $attributes->get('label', $label);
    $resolvedEmptyTitleInput = $attributes->get('emptyTitle', $attributes->get('empty-title', $emptyTitle));
    $resolvedEmptyDescInput = $attributes->get('emptyDescription', $attributes->get('empty-description', $emptyDescription));
    $resolvedLocaleInput = $attributes->get('locale', $locale);
    $attributes = $attributes->except(['align', 'gap', 'label', 'emptyTitle', 'empty-title', 'emptyDescription', 'empty-description', 'locale']);

    $resolvedLocale = $resolvedLocaleInput ?: app()->getLocale();
    $rawI18n = trans('vibe/chat', [], $resolvedLocale);
    if (!is_array($rawI18n)) {
        $rawI18n = trans('vibe::vibe/chat', [], $resolvedLocale);
    }
    $i18n = is_array($rawI18n) ? $rawI18n : [];

    $alignClass = match ($resolvedAlign) {
        'left' => 'vibe-chat-left',
        'right' => 'vibe-chat-right',
        default => 'vibe-chat-split',
    };

    $gapClass = match ($resolvedGap) {
        'sm' => 'gap-2',
        'lg' => 'gap-5',
        default => 'gap-3.5',
    };

    $paddingClass = $padding !== null
        ? match ($padding) {
            'none' => 'p-0',
            'sm' => 'p-3',
            'lg' => 'p-6',
            default => 'p-4',
        }
        : ($surface === false ? 'p-0' : 'p-4');

    $resolvedLabel = $resolvedLabelInput ?? ($i18n['thread_label'] ?? 'Conversation messages');
    $resolvedEmptyTitle = $resolvedEmptyTitleInput ?? ($i18n['empty_title'] ?? 'No messages yet');
    $resolvedEmptyDesc = $resolvedEmptyDescInput ?? ($i18n['empty_desc'] ?? 'Start the conversation by sending a message below.');
    $hasEmptySlot = isset($empty) && $empty->isNotEmpty();
@endphp

<div
    x-ref="log"
    role="log"
    aria-live="polite"
    aria-relevant="additions text"
    aria-label="{{ $resolvedLabel }}"
    {{ $attributes->twMerge(['class' => trim("vibe-chat-content vibe-chat-log {$alignClass} flex-1 min-h-0 flex flex-col {$gapClass} {$paddingClass} overflow-y-auto overflow-x-hidden scrollbar first:rounded-t-[inherit] last:rounded-b-[inherit]")]) }}
>
    @if ($slot->isNotEmpty())
        {{ $slot }}
    @elseif ($hasEmptySlot)
        {{ $empty }}
    @else
        <vibe:empty variant="dashed" size="sm" :title="$resolvedEmptyTitle" :description="$resolvedEmptyDesc" />
    @endif

    <div x-ref="optimistic" wire:ignore class="vibe-chat-optimistic-layer flex flex-col {{ $gapClass }} empty:hidden"></div>
</div>
