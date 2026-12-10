@php
    $spec = \App\Support\ReactDocsRegistry::component($pageKey);
    $routeName = $spec['route'];
    $groupLabel = __('docs/react.groups.' . $spec['groupKey']);
    $title = __('docs/react.components.' . $pageKey . '.title');
    $description = __('docs/react.components.' . $pageKey . '.description');
    $secondaryBadge = $spec['secondaryBadge'] ?? ('<' . str_replace(' ', '', $title) . '>');
    $heroPreview = $spec['heroPreview'] ?? null;
    $installSlug = array_key_exists('installSlug', $spec) ? $spec['installSlug'] : $pageKey;

    $resolvePropRows = static function (array $rows): array {
        return array_map(static function (array $row): array {
            $lastIdx = count($row) - 1;
            if ($lastIdx >= 0 && is_string($row[$lastIdx]) && (str_starts_with($row[$lastIdx], 'components.') || str_starts_with($row[$lastIdx], 'pages.'))) {
                $row[$lastIdx] = __('docs/react.' . $row[$lastIdx]);
            }

            return $row;
        }, $rows);
    };

    $apiDesc = !empty($spec['propsDescKey'])
        ? __('docs/react.' . $spec['propsDescKey'])
        : __('docs/react.pages.common.api_desc', ['component' => $secondaryBadge]);
    $mainPropsTitle = !empty($spec['propsTitleKey'])
        ? __('docs/react.' . $spec['propsTitleKey'])
        : __('docs/react.pages.common.main_props_title', ['component' => $secondaryBadge]);
@endphp

<x-docs.ui.page
    :title="$title"
    :description="$description"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.react.index')],
        ['name' => $groupLabel, 'url' => route('docs.react.index') . '#catalog'],
        ['name' => $title, 'url' => route($routeName)],
    ]"
    :currentRoute="$routeName"
>
    <x-docs.ui.hero
        :badge="__('docs/react.pages.badge')"
        badgeVariant="primary"
        :secondaryBadge="$secondaryBadge"
        :group="$groupLabel"
        :title="$title"
        :description="$description"
        :currentRoute="$routeName"
    />

    @if (!empty($spec['callout']))
        <div>
            <x-docs.ui.callout
                :variant="$spec['callout']['variant'] ?? 'info'"
                :title="!empty($spec['callout']['titleKey']) ? __('docs/react.' . $spec['callout']['titleKey']) : ($spec['callout']['title'] ?? null)"
            >
                {!! \App\Support\DocsText::inline(!empty($spec['callout']['bodyKey']) ? __('docs/react.' . $spec['callout']['bodyKey']) : ($spec['callout']['body'] ?? '')) !!}
            </x-docs.ui.callout>
        </div>
    @endif

    @if (!empty($heroPreview))
        @php
            $heroTitle = !empty($heroPreview['titleKey'])
                ? __('docs/react.' . $heroPreview['titleKey'])
                : ($heroPreview['title'] ?? __('docs/react.pages.common.hero_preview_title', ['title' => $title]));
        @endphp
        <x-docs.ui.react-preview
            :id="$heroPreview['id'] ?? null"
            :demo="$heroPreview['demo']"
            :code="$heroPreview['code']"
            :title="$heroTitle"
            :center="$heroPreview['center'] ?? true"
            :min-height="$heroPreview['minHeight'] ?? '180px'"
        />
    @endif

    @if ($installSlug !== false && $installSlug !== null)
        <x-docs.ui.section
            id="installation"
            :title="__('docs/react.pages.common.installation_title')"
            :description="__('docs/react.pages.common.installation_desc', ['component' => $secondaryBadge])"
            divider
        >
            <vibe:highlight
                language="bash"
                title="Terminal"
                :code="'npx vibeui add ' . $installSlug"
            />
        </x-docs.ui.section>
    @endif

    @if (!empty($spec['usage']))
        <x-docs.ui.section
            id="usage"
            :title="__('docs/react.pages.common.usage_title')"
            :description="!empty($spec['usage']['descKey']) ? __('docs/react.' . $spec['usage']['descKey']) : ($spec['usage']['description'] ?? null)"
            divider
        >
            <vibe:highlight
                :language="$spec['usage']['language'] ?? 'tsx'"
                :title="!empty($spec['usage']['titleKey']) ? __('docs/react.' . $spec['usage']['titleKey']) : ($spec['usage']['title'] ?? __('docs/react.pages.common.usage_code_title'))"
                :code="$spec['usage']['code']"
            />
        </x-docs.ui.section>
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
            divider
        >
            @if (!empty($section['callout']))
                <div class="mb-4">
                    <x-docs.ui.callout
                        :variant="$section['callout']['variant'] ?? 'info'"
                        :title="!empty($section['callout']['titleKey']) ? __('docs/react.' . $section['callout']['titleKey']) : ($section['callout']['title'] ?? null)"
                    >
                        {!! \App\Support\DocsText::inline(!empty($section['callout']['bodyKey']) ? __('docs/react.' . $section['callout']['bodyKey']) : ($section['callout']['body'] ?? '')) !!}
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
                            :id="$preview['id'] ?? null"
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
                    :id="$section['previewId'] ?? null"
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
                        @php
                            $hlTitle = !empty($hl['titleKey']) ? __('docs/react.' . $hl['titleKey']) : ($hl['title'] ?? null);
                        @endphp
                        @if (!empty($hl['captionKey']) || !empty($hl['caption']))
                            <p class="text-xs text-muted-foreground leading-relaxed">
                                {!! \App\Support\DocsText::inline(!empty($hl['captionKey']) ? __('docs/react.' . $hl['captionKey']) : $hl['caption']) !!}
                            </p>
                        @endif
                        <vibe:highlight
                            :language="$hl['language'] ?? 'tsx'"
                            :title="$hlTitle"
                            :lineNumbers="$hl['lineNumbers'] ?? false"
                            :code="$hl['code']"
                        />
                    @endforeach
                </div>
            @elseif (!empty($section['highlight']))
                <div class="{{ (!empty($section['previews']) || !empty($section['demo'])) ? 'mt-6' : '' }}">
                    <vibe:highlight
                        :language="$section['highlight']['language'] ?? 'tsx'"
                        :title="!empty($section['highlight']['titleKey']) ? __('docs/react.' . $section['highlight']['titleKey']) : ($section['highlight']['title'] ?? null)"
                        :lineNumbers="$section['highlight']['lineNumbers'] ?? false"
                        :code="$section['highlight']['code']"
                    />
                </div>
            @endif
        </x-docs.ui.section>
    @endforeach

    @if (!empty($spec['props']) || !empty($spec['propGroups']))
        <x-docs.ui.section
            id="api-reference"
            :title="__('docs/react.pages.common.api_title')"
            :description="$apiDesc"
            divider
        >
            <div class="space-y-8">
                @if (!empty($spec['props']))
                    <div class="space-y-2.5">
                        <h3 id="api-{{ $pageKey }}" class="text-base font-semibold text-foreground">{!! \App\Support\DocsText::inline($mainPropsTitle) !!}</h3>
                        <x-docs.ui.props-table :items="$resolvePropRows($spec['props'])" />
                    </div>
                @endif

                @foreach (($spec['propGroups'] ?? []) as $group)
                    @php
                        $groupTitle = !empty($group['titleKey']) ? __('docs/react.' . $group['titleKey']) : ($group['title'] ?? '');
                        $groupDesc = !empty($group['descKey']) ? __('docs/react.' . $group['descKey']) : ($group['description'] ?? null);
                        $groupHeaders = !empty($group['headersKey']) ? __('docs/react.' . $group['headersKey']) : ($group['headers'] ?? null);
                    @endphp
                    <div class="space-y-2.5">
                        <h3 id="{{ $group['id'] }}" class="text-base font-semibold text-foreground">{!! \App\Support\DocsText::inline($groupTitle) !!}</h3>
                        @if ($groupDesc)
                            <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline($groupDesc) !!}</p>
                        @endif
                        <x-docs.ui.props-table
                            :items="$resolvePropRows($group['items'])"
                            :mode="$group['mode'] ?? 'props'"
                            :headers="$groupHeaders"
                        />
                    </div>
                @endforeach
            </div>
        </x-docs.ui.section>
    @endif
</x-docs.ui.page>
