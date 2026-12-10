@props([
    'variant' => 'info',
    'appearance' => 'subtle',
    'size' => 'md',
    'title' => null,
    'description' => null,
])

<vibe:card.alert
    :variant="$variant"
    :appearance="$appearance"
    :size="$size"
    {{ $attributes }}
>
    @if ($title !== null && $title !== '')
        <x-slot:titleSlot>{!! \App\Support\DocsText::inline((string) $title) !!}</x-slot:titleSlot>
    @endif

    @if ($description !== null && $description !== '')
        @if ($slot->isNotEmpty())
            <p class="mb-1">{!! \App\Support\DocsText::inline((string) $description) !!}</p>
        @else
            {!! \App\Support\DocsText::inline((string) $description) !!}
        @endif
    @endif

    {{ $slot }}
</vibe:card.alert>
