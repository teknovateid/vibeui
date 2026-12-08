@props([
    'layout' => 'sidebar',
    'toc' => true,
    'tocSelector' => '#docs-content',
    'pagination' => true,
    'title' => null,
    'description' => null,
    'schema' => 'techarticle',
    'breadcrumbs' => [],
    'currentRoute' => null,
    'prev' => null,
    'next' => null,
])

<x-dynamic-component :component="'docs.layouts.' . $layout">
    @if (request()->routeIs('docs.react.*'))
        @pushOnce('head', 'vibe-react-docs-vite')
            @viteReactRefresh
            @vite(['resources/js/react-docs.tsx'])
        @endPushOnce
    @endif

    @if ($title)
        <vibe:seo :title="$title" :description="$description" :schema="$schema" :breadcrumbs="$breadcrumbs" />
    @endif

    @if ($toc)
        <div class="mx-auto w-full max-w-7xl grid grid-cols-12 gap-6 lg:gap-10 items-start">
            <div id="docs-content" {{ $attributes->twMerge(['class' => 'docs-content col-span-12 order-2 md:order-1 md:col-span-9 min-w-0 w-full space-y-12 sm:space-y-14']) }}>
                {{ $slot }}

                @if ($pagination)
                    <x-docs.ui.pagination :currentRoute="$currentRoute" :prev="$prev" :next="$next" />
                @endif
            </div>

            <aside class="col-span-12 order-1 md:order-2 md:col-span-3 w-full md:sticky md:top-6 group-has-[header.sticky]/docs:md:top-20">
                <vibe:toc :selector="$tocSelector" />
            </aside>
        </div>
    @else
        <div id="docs-content" {{ $attributes->twMerge(['class' => 'docs-content mx-auto w-full max-w-7xl space-y-12 sm:space-y-14']) }}>
            {{ $slot }}

            @if ($pagination)
                <x-docs.ui.pagination :currentRoute="$currentRoute" :prev="$prev" :next="$next" />
            @endif
        </div>
    @endif

    @isset($overlays)
        {{ $overlays }}
    @endisset
</x-dynamic-component>
