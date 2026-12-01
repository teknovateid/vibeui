@blaze(fold: true)

<vibe:accordion.content {{ $attributes->twMerge(['class' => 'vibe-accordion-panel']) }}>
    {{ $slot }}
</vibe:accordion.content>
