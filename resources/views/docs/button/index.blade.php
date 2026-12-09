<x-docs.ui.page
    :title="__('docs/button.title')"
    :description="__('docs/button.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/button.title'), 'url' => route('docs.button.index')],
    ]"
    currentRoute="docs.button.index"
>
    <x-docs.ui.hero
        :badge="__('docs/button.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:button"
        :group="__('docs/button.group')"
        :title="__('docs/button.title')"
        :description="__('docs/button.description')"
    >
        <div class="flex flex-wrap items-center gap-1.5">
            <vibe:badge variant="outline" class="font-mono text-[11px]">{{ __('docs/button.hero.variants') }}</vibe:badge>
            <span class="text-muted-foreground/40 text-xs">|</span>
            @foreach (['vibe:button.group', 'vibe:button.show', 'vibe:button.edit', 'vibe:button.delete'] as $sub)
                <vibe:badge variant="outline" class="font-mono text-[11px]">&lt;{{ $sub }}&gt;</vibe:badge>
            @endforeach
            <span class="text-muted-foreground/40 text-xs">|</span>
            <vibe:badge variant="outline" class="font-mono text-[11px]">{{ __('docs/button.hero.features') }}</vibe:badge>
        </div>
    </x-docs.ui.hero>

    @include('docs.button.partials.basics')
    @include('docs.button.partials.states-and-links')
    @include('docs.button.partials.group')
    @include('docs.button.partials.crud-actions')
    @include('docs.button.partials.api-reference')
</x-docs.ui.page>
