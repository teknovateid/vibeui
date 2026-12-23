@props([
    'id' => 'sidebar-menu',
    'variant' => null,
    'density' => null,
    'indicator' => null,
    'pinnable' => true,
])

<vibe:nav :id="$id" :variant="$variant" :density="$density" :indicator="$indicator" :pinnable="$pinnable" {{ $attributes->twMerge(['class' => 'gap-2']) }} maxpin="5">
    <x-docs.partials.stack-switcher />

    @if ($pinnable)
        <vibe:nav.pinned persist />
    @endif

    @if (request()->routeIs('docs.react.*'))
        <x-docs.partials.react-nav-items />
    @else
        <x-docs.partials.blade-nav-items />
    @endif
</vibe:nav>
