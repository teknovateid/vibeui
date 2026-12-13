@blaze(fold: true)

@props([
    'value',
    'label' => null,
    'description' => null,
    'icon' => null,
    'avatar' => null,
    'disabled' => false,
    'selected' => false,
])

@php
    $slotContent = $slot->isNotEmpty() ? trim($slot) : null;
    $cleanSlot = $slotContent ? trim(preg_replace('/blaze_placeholder_\d+_?/', '', strip_tags($slotContent))) : null;
    $effectiveLabel = $label ?? ($cleanSlot ?: (string)$value);
    if ($effectiveLabel !== null) {
        $effectiveLabel = html_entity_decode((string) $effectiveLabel, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
    $isSelectedDefault = $selected || $attributes->has('selected');
@endphp

<div
    role="option"
    tabindex="-1"
    vibe:select:option="true"
    vibe:select:value="{{ $value }}"
    vibe:select:label="{{ $effectiveLabel }}"
    @if ($avatar !== null && $avatar !== '') vibe:select:avatar="{{ $avatar }}" @endif
    @if ($icon !== null && $icon !== '') vibe:select:icon="{{ $icon }}" @endif
    @if ($description !== null && $description !== '') vibe:select:description="{{ $description }}" @endif
    @if ($isSelectedDefault) vibe:select:selected="true" @endif
    x-show="isOptionVisible($el)"
    @if(!$disabled)
        @click="selectOption($el)"
        @keydown.enter.prevent="selectOption($el)"
        @keydown.space.prevent="selectOption($el)"
    @endif
    :aria-selected="isSelected($el.getAttribute('vibe:select:value'))"
    :aria-disabled="isOptionDisabled($el.getAttribute('vibe:select:value'), {{ $disabled ? 'true' : 'false' }}) ? 'true' : null"
    @class([
        'vibe-select-option relative flex items-center gap-2.5 w-full px-3 sm:px-2.5 py-2.5 sm:py-1.5 text-sm sm:text-xs rounded-lg select-none transition-colors group focus:outline-none',
        'opacity-40 cursor-not-allowed pointer-events-none' => $disabled,
        'cursor-pointer focus:bg-muted focus:text-foreground focus:ring-1 focus:ring-foreground/15 focus:ring-inset' => !$disabled,
    ])
    :class="getOptionClasses($el, {{ $disabled ? 'true' : 'false' }})"
>@if ($avatar)<img src="{{ $avatar }}" class="size-6 rounded-full object-cover shrink-0 border border-border/60" alt="{{ $effectiveLabel }}" />@elseif ($icon)<span aria-hidden="true" class="size-4 shrink-0 flex items-center justify-center [&>svg]:size-4 text-muted-foreground group-hover:text-foreground transition-colors">{!! $icon !!}</span>@endif<div class="flex-1 min-w-0 text-left"><span class="block truncate font-medium">{{ $slotContent ? $slot : $effectiveLabel }}</span>@if ($description)<span class="block text-[11px] text-muted-foreground font-normal leading-snug truncate">{{ $description }}</span>@endif</div><span class="vibe-select-indicator shrink-0 flex items-center justify-center" aria-hidden="true"><svg x-cloak x-show="isSelected(@js((string) $value))" class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12.611 8.923 17.5 20 6.5" /></svg></span></div>
