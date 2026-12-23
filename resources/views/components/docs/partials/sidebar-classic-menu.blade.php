@props([
    'variant' => null,
    'density' => null,
    'indicator' => null,
    'pinnable' => true,
])

<vibe:nav id="sidebar-menu" :variant="$variant" :density="$density" :indicator="$indicator" :pinnable="$pinnable" {{ $attributes->twMerge(['class' => 'gap-2']) }} maxpin="5">
    <x-docs.partials.stack-switcher />

    <vibe:nav.pinned persist />

    <div class="h-px bg-border"></div>

    @if (request()->routeIs('docs.react.*'))
        <x-docs.partials.react-nav-items />
    @else
        <x-docs.partials.blade-nav-items />
    @endif
</vibe:nav>
