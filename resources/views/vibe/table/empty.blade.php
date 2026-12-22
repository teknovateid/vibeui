@blaze

@props([
    'title' => null,
    'description' => null,
    'colspan' => 100,
    'icon' => 'search',
    'variant' => 'compact',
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

<tr vibe:table:empty="true" {{ $attributes->twMerge(['class' => 'vibe-table-row vibe-table-empty hover:bg-transparent!']) }}>
    <td colspan="{{ $colspan }}" class="p-0">
        <vibe:empty
            :variant="$variant"
            :size="$size"
            :icon="$hasCustomIcon ? null : $icon"
            titleTag="p"
            :title="$resolvedTitle"
            :description="$description"
            :locale="$locale"
            class="py-12 px-4"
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
    </td>
</tr>
