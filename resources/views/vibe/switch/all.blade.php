@blaze

@props([
    'label' => null,
])

@if ($slot->isNotEmpty())
    <vibe:switch
        :label="$label ?? __('vibe/common.select_all')"
        {{ $attributes->merge(['data-vibe-group-all' => 'true']) }}
    >{{ $slot }}</vibe:switch>
@else
    <vibe:switch
        :label="$label ?? __('vibe/common.select_all')"
        {{ $attributes->merge(['data-vibe-group-all' => 'true']) }}
    />
@endif
