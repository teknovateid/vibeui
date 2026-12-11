@php
    $currentPage = max(1, min(9, (int) request()->query('page', 2)));
    $items = collect(range(1, 135));
    $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
        $items->forPage($currentPage, 15),
        $items->count(),
        15,
        $currentPage,
        ['path' => route('docs.pagination.index', [], false)]
    );

    $usageSnippet = <<<'BLADE'
{{-- Standard Livewire view with default smooth scroll to body --}}
{{ $users->links('vibe.pagination.index') }}

{{-- Disable scroll or target a specific scroll container --}}
{{ $users->links('vibe.pagination.index', data: ['scrollTo' => false]) }}
BLADE;

    $localizationSnippet = <<<'PHP'
// lang/en/vibe/pagination.php
return [
    'navigation' => 'Pagination Navigation',
    'previous'   => '&laquo; Previous',
    'next'       => 'Next &raquo;',
    'showing'    => 'Showing',
    'to'         => 'to',
    'of'         => 'of',
    'results'    => 'results',
    'goto_page'  => 'Go to page :page',
];
PHP;
@endphp

<x-docs.ui.page
    :title="__('docs/pagination.title')"
    :description="__('docs/pagination.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/pagination.title'), 'url' => route('docs.pagination.index')],
    ]"
    currentRoute="docs.pagination.index"
>
    <x-docs.ui.hero
        :badge="__('docs/pagination.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:pagination"
        :group="__('docs/pagination.group')"
        :title="__('docs/pagination.title')"
        :description="__('docs/pagination.description')"
        currentRoute="docs.pagination.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/pagination.hero_preview.title')">
        <vibe:preview.code>
@verbatim
{{-- Inside Livewire or Blade views --}}
{{ $users->links('vibe.pagination.index') }}
@endverbatim
        </vibe:preview.code>
        <div class="w-full max-w-2xl">
            {{ $paginator->links('vibe.pagination.index') }}
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/pagination.installation.title')"
        :description="__('docs/pagination.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/pagination.installation.cli_title')"
            code="php artisan vibe:component pagination"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/pagination.usage.title')"
        :description="__('docs/pagination.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/pagination.usage.blade_title')" :code="$usageSnippet" />
    </x-docs.ui.section>

    {{-- 1. Scroll Anchoring & Keyboard Navigation --}}
    <x-docs.ui.section
        id="scroll-to"
        :title="__('docs/pagination.scroll_to.title')"
        :description="__('docs/pagination.scroll_to.desc')"
        divider
    >
        <vibe:preview :title="__('docs/pagination.scroll_to.preview_title')">
            <vibe:preview.code>
@verbatim
{{ $records->links('vibe.pagination.index', data: ['scrollTo' => '#records-table']) }}
{{ $records->links('vibe.pagination.index', data: ['scrollTo' => false]) }}
@endverbatim
            </vibe:preview.code>
            <div class="w-full max-w-2xl space-y-4">
                <p class="text-xs font-medium text-muted-foreground">{{ __('docs/pagination.scroll_to.live_title') }}</p>
                {{ $paginator->links('vibe.pagination.index', ['scrollTo' => false]) }}
                <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/pagination.scroll_to.note')) !!}</p>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Localization --}}
    <x-docs.ui.section
        id="localization"
        :title="__('docs/pagination.localization.title')"
        :description="__('docs/pagination.localization.desc')"
        divider
    >
        <vibe:highlight language="php" :title="__('docs/pagination.localization.code_title')" :code="$localizationSnippet" />
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/pagination.api.title')"
        :description="__('docs/pagination.api.desc')"
        divider
    >
        <div class="space-y-2.5">
            <h3 id="api-pagination" class="text-base font-semibold text-foreground">{{ __('docs/pagination.api.main_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/pagination.api.main_props')" />
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
