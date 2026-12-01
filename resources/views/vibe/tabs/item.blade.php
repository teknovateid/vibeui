@blaze(fold: true)

<vibe:tabs.tab {{ $attributes->twMerge(['class' => 'vibe-tabs-item']) }}>
    @if (isset($icon))
        <x-slot:icon>{{ $icon }}</x-slot:icon>
    @endif
    {{ $slot }}
</vibe:tabs.tab>
