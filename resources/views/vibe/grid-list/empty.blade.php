@blaze

@props([
    'title' => null,
    'description' => null,
    'icon' => 'search',
    'variant' => 'default',
    'size' => 'md',
    'locale' => null,
])

@php
    $resolvedTitle = $title ?? __('vibe/table.no_data', [], $locale ?: app()->getLocale());
    $customIconSlot = isset($icon) && $icon instanceof \Illuminate\View\ComponentSlot && $icon->isNotEmpty() ? $icon : null;
    $hasCustomIcon = $customIconSlot !== null;
    $hasActions = isset($actions) && $actions->isNotEmpty();
    $hasSlotContent = $slot->isNotEmpty() && trim((string) $slot) !== '';
@endphp

<vibe:empty
    :variant="$variant"
    :size="$size"
    :icon="$hasCustomIcon ? null : $icon"
    titleTag="p"
    :title="$resolvedTitle"
    :description="$description"
    :locale="$locale"
    {{ $attributes->twMerge(['class' => 'vibe-grid-list-empty col-span-full py-12']) }}
>
    @if ($hasCustomIcon)
        <x-slot:icon>{{ $customIconSlot }}</x-slot:icon>
    @endif
    @if ($hasActions)
        <x-slot:actions>{{ $actions }}</x-slot:actions>
    @endif
    @if ($hasSlotContent)
        {{ $slot }}
    @endif
</vibe:empty>
