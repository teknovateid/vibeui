@props([
    'variant' => 'info',
    'appearance' => 'accent-left',
    'size' => 'md',
    'title' => null,
    'description' => null,
])

<vibe:card.alert
    :variant="$variant"
    :appearance="$appearance"
    :size="$size"
    :title="$title"
    :description="$description"
    {{ $attributes }}
>
    {{ $slot }}
</vibe:card.alert>
