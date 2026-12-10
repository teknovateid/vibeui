@blaze

@props([
    'label' => null,
])

@if ($slot->isNotEmpty())
    <vibe:checkbox
        :label="$label"
        {{ $attributes->merge(['data-vibe-group-all' => 'true']) }}
    >{{ $slot }}</vibe:checkbox>
@else
    <vibe:checkbox
        :label="$label ?? __('vibe/common.select_all')"
        {{ $attributes->merge(['data-vibe-group-all' => 'true']) }}
    />
@endif
