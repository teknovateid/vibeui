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
                    <vibe:badge variant="outline" class="font-mono text-[11px]">{{ $tag }}</vibe:badge>
                @endforeach
            </div>
        @endif
    </x-docs.ui.hero>

    @if (!empty($spec['callout']))
        <div class="mb-6">
            <x-docs.ui.callout
                :variant="$spec['callout']['variant'] ?? 'info'"
                :title="!empty($spec['callout']['titleKey']) ? __('docs/react.' . $spec['callout']['titleKey']) : ($spec['callout']['title'] ?? null)"
            >
                {{ !empty($spec['callout']['bodyKey']) ? __('docs/react.' . $spec['callout']['bodyKey']) : ($spec['callout']['body'] ?? '') }}
            </x-docs.ui.callout>
        </div>
    @endif

    @foreach ($spec['sections'] as $idx => $section)
        @php
            $sectionTitle = !empty($section['titleKey']) ? __('docs/react.' . $section['titleKey']) : ($section['title'] ?? '');
            $sectionDesc = !empty($section['descKey']) ? __('docs/react.' . $section['descKey']) : ($section['description'] ?? null);
            $sectionPreviewTitle = !empty($section['previewTitleKey'])
                ? __('docs/react.' . $section['previewTitleKey'])
                : ($section['previewTitle'] ?? __('docs/react.pages.common.live_preview'));
        @endphp
        <x-docs.ui.section
            :id="$section['id']"
            :title="$sectionTitle"
            :description="$sectionDesc"
            :divider="$idx > 0"
        >
            @if (!empty($section['callout']))
                <div class="mb-4">
                    <x-docs.ui.callout
                        :variant="$section['callout']['variant'] ?? 'info'"
                        :title="!empty($section['callout']['titleKey']) ? __('docs/react.' . $section['callout']['titleKey']) : ($section['callout']['title'] ?? null)"
                    >
                        {{ !empty($section['callout']['bodyKey']) ? __('docs/react.' . $section['callout']['bodyKey']) : ($section['callout']['body'] ?? '') }}
                    </x-docs.ui.callout>
                </div>
            @endif

            @if (!empty($section['previews']))
                <div class="space-y-6">
                    @foreach ($section['previews'] as $preview)
                        @php
                            $previewTitle = !empty($preview['titleKey'])
                                ? __('docs/react.' . $preview['titleKey'])
                                : ($preview['title'] ?? __('docs/react.pages.common.live_preview'));
                        @endphp
                        <x-docs.ui.react-preview
                            :demo="$preview['demo']"
                            :code="$preview['code']"
                            :title="$previewTitle"
                            :center="$preview['center'] ?? ($section['center'] ?? true)"
                            :min-height="$preview['minHeight'] ?? ($section['minHeight'] ?? '180px')"
                        />
                    @endforeach
                </div>
            @elseif (!empty($section['demo']))
                <x-docs.ui.react-preview
                    :demo="$section['demo']"
                    :code="$section['code']"
                    :title="$sectionPreviewTitle"
                    :center="$section['center'] ?? true"
                    :min-height="$section['minHeight'] ?? '180px'"
                />
            @endif

            @if (!empty($section['highlights']))
                <div class="space-y-4 {{ (!empty($section['previews']) || !empty($section['demo'])) ? 'mt-6' : '' }}">
                    @foreach ($section['highlights'] as $hl)
                        <vibe:highlight
                            :language="$hl['language'] ?? 'tsx'"
                            :title="$hl['title'] ?? null"
                            :lineNumbers="$hl['lineNumbers'] ?? false"
                            :code="$hl['code']"
                        />
                    @endforeach
                </div>
            @elseif (!empty($section['highlight']))
                <div class="{{ (!empty($section['previews']) || !empty($section['demo'])) ? 'mt-6' : '' }}">
                    <vibe:highlight
                        :language="$section['highlight']['language'] ?? 'tsx'"
                        :title="$section['highlight']['title'] ?? null"
                        :lineNumbers="$section['highlight']['lineNumbers'] ?? false"
                        :code="$section['highlight']['code']"
                    />
                </div>
            @endif
        </x-docs.ui.section>
    @endforeach

    @if (!empty($spec['props']))
        <x-docs.ui.section
            id="api-props"
            :title="__('docs/react.pages.common.props_title')"
            :description="!empty($spec['propsDescKey']) ? __('docs/react.' . $spec['propsDescKey']) : null"
            divider
        >
            <x-docs.ui.props-table :items="$spec['props']" />
        </x-docs.ui.section>
    @endif

    @foreach (($spec['propGroups'] ?? []) as $group)
        <x-docs.ui.section
            :id="$group['id']"
            :title="!empty($group['titleKey']) ? __('docs/react.' . $group['titleKey']) : ($group['title'] ?? '')"
            :description="!empty($group['descKey']) ? __('docs/react.' . $group['descKey']) : ($group['description'] ?? null)"
            divider
        >
            <x-docs.ui.props-table
                :items="$group['items']"
                :mode="$group['mode'] ?? 'props'"
                :headers="$group['headers'] ?? null"
            />
        </x-docs.ui.section>
    @endforeach
</x-docs.ui.page>
