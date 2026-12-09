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
        currentRoute="docs.button.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/button.hero_preview.title')">
        <vibe:preview.code>
<\vibe:button>{{ __('docs/button.hero_preview.primary_action') }}</\vibe:button>
<\vibe:button variant="secondary">{{ __('docs/button.hero_preview.secondary_action') }}</\vibe:button>
<\vibe:button variant="secondary" size="icon-md" aria-label="{{ __('docs/button.hero_preview.icon_aria') }}">
    <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 7-7 7 7"/><path d="M12 19V5"/></svg>
</\vibe:button>
        </vibe:preview.code>
        <div class="flex flex-wrap items-center justify-center gap-3">
            <vibe:button>{{ __('docs/button.hero_preview.primary_action') }}</vibe:button>
            <vibe:button variant="secondary">{{ __('docs/button.hero_preview.secondary_action') }}</vibe:button>
            <vibe:button variant="secondary" size="icon-md" :aria-label="__('docs/button.hero_preview.icon_aria')">
                <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m5 12 7-7 7 7" />
                    <path d="M12 19V5" />
                </svg>
            </vibe:button>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/button.installation.title')"
        :description="__('docs/button.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/button.installation.cli_title')"
            code="php artisan vibe:component button"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/button.usage.title')"
        :description="__('docs/button.usage.desc')"
        divider
    >
        <vibe:highlight
            language="blade"
            :title="__('docs/button.usage.blade_title')"
        >
<\vibe:button>{{ __('docs/button.usage.label') }}</\vibe:button>
        </vibe:highlight>
    </x-docs.ui.section>

    @include('docs.button.partials.basics')
    @include('docs.button.partials.states-and-links')
    @include('docs.button.partials.group')
    @include('docs.button.partials.crud-actions')
    @include('docs.button.partials.api-reference')
</x-docs.ui.page>
