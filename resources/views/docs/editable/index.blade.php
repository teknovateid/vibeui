<x-docs.ui.page
    :title="__('docs/editable.title')"
    :description="__('docs/editable.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/editable.title'), 'url' => route('docs.editable.index')],
    ]"
    currentRoute="docs.editable.index"
>
    <x-docs.ui.hero
        :badge="__('docs/editable.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:editable"
        :group="__('docs/editable.group')"
        :title="__('docs/editable.title')"
        :description="__('docs/editable.description')"
        currentRoute="docs.editable.index"
    />

    @php
        $editableHeroCode = <<<'BLADE'
<vibe:editable
    label="Project Title"
    name="project_title"
    value="Vibe UI Design System"
    variant="outline"
    saved-toast
    block
/>
BLADE;

        $editableUsageCode = <<<'BLADE'
<vibe:editable name="title" value="Vibe UI Design System" />
BLADE;
    @endphp

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/editable.hero_preview.title')">
        <vibe:preview.code :code="$editableHeroCode" />
        <div class="w-full max-w-md">
            <vibe:editable
                id="demo-editable-hero"
                :label="__('docs/editable.hero_preview.label')"
                name="hero_project_title"
                :value="__('docs/editable.hero_preview.value')"
                variant="outline"
                saved-toast
                block
            />
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/editable.installation.title')"
        :description="__('docs/editable.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/editable.installation.cli_title')"
            code="php artisan vibe:component editable"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/editable.usage.title')"
        :description="__('docs/editable.usage.desc')"
        divider
    >
        <vibe:highlight
            language="blade"
            :title="__('docs/editable.usage.blade_title')"
            :code="$editableUsageCode"
        />
    </x-docs.ui.section>

    @include('docs.editable.partials.basics')
    @include('docs.editable.partials.integrations')
    @include('docs.editable.partials.demos')
    @include('docs.editable.partials.api-reference')
</x-docs.ui.page>
