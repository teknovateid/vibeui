@props([
    'variant' => null,
    'density' => 'default',
    'indicator' => false,
    'pinnable' => false,
])

<vibe:nav id="topbar-sheet-menu" :variant="$variant" :density="$density" :indicator="$indicator" :pinnable="$pinnable" {{ $attributes->twMerge(['class' => 'gap-1']) }}>
    <!-- [Title] -->
    <vibe:nav.item href="{{ route('[path].index') }}" :active="request()->routeIs('[path].index')">
        <x-slot:icon>
            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="3" y1="9" x2="21" y2="9"></line>
                <line x1="9" y1="21" x2="9" y2="9"></line>
            </svg>
        </x-slot:icon>
        [Title]
    </vibe:nav.item>
</vibe:nav>
