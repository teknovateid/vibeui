@blaze(fold: true)

<div @click="toggle()" aria-haspopup="menu" :aria-expanded="open ? 'true' : 'false'" :aria-controls="id + '-menu'" @keydown.arrow-down.prevent="if (!open) { show(); $nextTick(() => focusFirst()); }" {{ $attributes->twMerge(['class' => 'vibe-dropdown-trigger cursor-pointer inline-block']) }}>
    {{ $slot }}
</div>
