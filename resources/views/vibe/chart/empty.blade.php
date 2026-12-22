@blaze

@props([
    'title' => null,
    'description' => null,
    'icon' => 'chart',
    'variant' => 'card', // card | default | dashed | compact
    'size' => 'md',
    'height' => null,
    'titleTag' => 'h3',
    'locale' => null,
])

@php
    $resolvedLocale = $locale ?: app()->getLocale();
    $rawI18n = trans('vibe/empty', [], $resolvedLocale);
    if (!is_array($rawI18n)) {
        $rawI18n = trans('vibe::vibe/empty', [], $resolvedLocale);
    }
    $i18n = is_array($rawI18n) ? $rawI18n : [];

    $customIconSlot = isset($icon) && $icon instanceof \Illuminate\View\ComponentSlot && $icon->isNotEmpty() ? $icon : null;
    $hasCustomIcon = $customIconSlot !== null;
    $hasActions = isset($actions) && $actions->isNotEmpty();
    $hasSlotContent = $slot->isNotEmpty() && trim((string) $slot) !== '';
    $isBare = ($title === null || $title === '') && ($description === null || $description === '') && !$hasActions && !$hasSlotContent;
    $resolvedTitle = $isBare ? ($i18n['chart_empty'] ?? 'No chart data available') : $title;

    $minHeightStyle = ($height !== null && trim((string) $height) !== '')
        ? 'min-height: ' . (is_numeric($height) ? trim((string) $height) . 'px' : trim((string) $height)) . '; '
        : '';
    $userStyle = trim((string) $attributes->get('style', ''));
    $mergedStyle = trim($minHeightStyle . $userStyle);
@endphp

<vibe:empty
    :title="$resolvedTitle"
    :description="$description"
    :icon="$hasCustomIcon ? null : $icon"
    :variant="$variant"
    :size="$size"
    :titleTag="$titleTag"
    :locale="$resolvedLocale"
    @if ($mergedStyle !== '') style="{{ $mergedStyle }}" @endif
    {{ $attributes->except(['style'])->twMerge(['class' => 'vibe-chart-empty']) }}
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
