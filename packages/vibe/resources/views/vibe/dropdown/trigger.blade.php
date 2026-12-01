@blaze(fold: true)

<div @click="toggle()" {{ $attributes->twMerge(['class' => 'vibe-dropdown-trigger cursor-pointer inline-block']) }}>
    {{ $slot }}
</div>
