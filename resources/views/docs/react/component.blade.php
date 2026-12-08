@php
    $spec = \App\Support\ReactDocsRegistry::component($pageKey);
    $routeName = $spec['route'];
    $groupLabel = __('docs/react.groups.' . $spec['groupKey']);
    $title = __('docs/react.components.' . $pageKey . '.title');
    $description = __('docs/react.components.' . $pageKey . '.description');
@endphp

<x-docs.ui.page
    :title="$title"
    :description="$description"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/react.pages.group'), 'url' => route('docs.react.index')],
        ['name' => $title, 'url' => route($routeName)],
    ]"
    :currentRoute="$routeName"
>
    <x-docs.ui.hero
        :badge="__('docs/react.pages.badge')"
        :group="$groupLabel"
        :title="$title"
        :description="$description"
    >
        @if (!empty($spec['badges']))
            <div class="flex flex-wrap items-center gap-1.5">
                @foreach ($spec['badges'] as $tag)
                    <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">{{ $tag }}</vibe:badge>
                @endforeach
            </div>
        @endif
    </x-docs.ui.hero>

    @foreach ($spec['sections'] as $idx => $section)
        <x-docs.ui.section
            :id="$section['id']"
            :title="__('docs/react.' . $section['titleKey'])"
            :description="__('docs/react.' . $section['descKey'])"
            :divider="$idx > 0"
        >
            @if (!empty($section['previews']))
                <div class="space-y-6">
                    @foreach ($section['previews'] as $preview)
                        <x-docs.ui.react-preview
                            :demo="$preview['demo']"
                            :code="$preview['code']"
                            :title="$preview['title'] ?? __('docs/react.pages.common.live_preview')"
                            :center="$preview['center'] ?? ($section['center'] ?? true)"
                            :min-height="$preview['minHeight'] ?? ($section['minHeight'] ?? '180px')"
                        />
                    @endforeach
                </div>
            @else
                <x-docs.ui.react-preview
                    :demo="$section['demo']"
                    :code="$section['code']"
                    :title="__('docs/react.pages.common.live_preview')"
                    :center="$section['center'] ?? true"
                    :min-height="$section['minHeight'] ?? '180px'"
                />
            @endif
        </x-docs.ui.section>
    @endforeach

    @if (!empty($spec['props']))
        <x-docs.ui.section
            id="api-props"
            :title="__('docs/react.pages.common.props_title')"
            divider
        >
            <x-docs.ui.props-table :items="$spec['props']" />
        </x-docs.ui.section>
    @endif
</x-docs.ui.page>
