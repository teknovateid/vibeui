@blaze

@props([
    'title' => null,
    'description' => null,
    'icon' => 'checklist',
    'variant' => 'dashed',
    'size' => 'md',
    'locale' => null,
])

@php
    $resolvedTitle = $title ?? __('vibe/todo.empty_title');
    $resolvedDescription = $description ?? __('vibe/todo.empty_description');
    $customIconSlot = isset($icon) && $icon instanceof \Illuminate\View\ComponentSlot && $icon->isNotEmpty() ? $icon : null;
    $hasCustomIcon = $customIconSlot !== null;
    $hasActions = isset($actions) && $actions->isNotEmpty();
    $hasSlotContent = $slot->isNotEmpty() && trim((string) $slot) !== '';
@endphp

<vibe:empty
    :variant="$variant"
    :size="$size"
    :icon="$hasCustomIcon ? null : $icon"
    titleTag="h4"
    :title="$resolvedTitle"
    :description="$resolvedDescription"
    :locale="$locale"
    {{ $attributes->twMerge(['class' => 'vibe-todo-empty rounded-none border-border/80 bg-muted/20 p-8 gap-2']) }}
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
