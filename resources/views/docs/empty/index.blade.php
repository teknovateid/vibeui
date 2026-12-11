<x-docs.ui.page
    :title="__('docs/empty.title')"
    :description="__('docs/empty.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/empty.title'), 'url' => route('docs.empty.index')],
    ]"
    currentRoute="docs.empty.index"
>
    <x-docs.ui.hero
        :badge="__('docs/empty.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:empty"
        :group="__('docs/empty.group')"
        :title="__('docs/empty.title')"
        :description="__('docs/empty.description')"
        currentRoute="docs.empty.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/empty.hero_preview.title')">
        <vibe:preview.code>
<\vibe:empty
    icon="folder"
    variant="card"
    :title="__('docs/empty.hero_preview.title')"
    :description="__('docs/empty.hero_preview.desc')"
>
    <x-slot:actions>
        <\vibe:button variant="primary" size="sm">{{ __('docs/empty.hero_preview.create') }}</\vibe:button>
        <\vibe:button variant="secondary" size="sm">{{ __('docs/empty.hero_preview.reset') }}</\vibe:button>
    </x-slot:actions>
</\vibe:empty>
        </vibe:preview.code>
        <div class="w-full max-w-lg">
            <vibe:empty
                icon="folder"
                variant="card"
                :title="__('docs/empty.hero_preview.title')"
                :description="__('docs/empty.hero_preview.desc')"
            >
                <x-slot:actions>
                    <vibe:button variant="primary" size="sm">{{ __('docs/empty.hero_preview.create') }}</vibe:button>
                    <vibe:button variant="secondary" size="sm">{{ __('docs/empty.hero_preview.reset') }}</vibe:button>
                </x-slot:actions>
            </vibe:empty>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/empty.installation.title')"
        :description="__('docs/empty.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/empty.installation.cli_title')"
            code="php artisan vibe:component empty"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/empty.usage.title')"
        :description="__('docs/empty.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/empty.usage.blade_title')">
<\vibe:empty title="{{ __('docs/empty.usage.title_sample') }}" description="{{ __('docs/empty.usage.desc_sample') }}" />
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Surface Variants & Sizes --}}
    <x-docs.ui.section
        id="variants"
        :title="__('docs/empty.variants.title')"
        :description="__('docs/empty.variants.desc')"
        divider
    >
        <vibe:preview :title="__('docs/empty.variants.preview_title')">
            <vibe:preview.code>
<\vibe:empty variant="card" :title="__('docs/empty.variants.card_title')" :description="__('docs/empty.variants.card_desc')" />
<\vibe:empty variant="dashed" icon="file" :title="__('docs/empty.variants.dashed_title')" :description="__('docs/empty.variants.dashed_desc')" />
<\vibe:empty variant="compact" size="sm" icon="search" :title="__('docs/empty.variants.compact_title')" :description="__('docs/empty.variants.compact_desc')" />
            </vibe:preview.code>
            <div class="w-full grid grid-cols-1 md:grid-cols-3 gap-4">
                <vibe:empty variant="card" size="sm" :title="__('docs/empty.variants.card_title')" :description="__('docs/empty.variants.card_desc')" />
                <vibe:empty variant="dashed" size="sm" icon="file" :title="__('docs/empty.variants.dashed_title')" :description="__('docs/empty.variants.dashed_desc')" />
                <vibe:empty variant="compact" size="sm" icon="search" :title="__('docs/empty.variants.compact_title')" :description="__('docs/empty.variants.compact_desc')" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Icon Presets & Custom Slots --}}
    <x-docs.ui.section
        id="icons-actions"
        :title="__('docs/empty.icons_actions.title')"
        :description="__('docs/empty.icons_actions.desc')"
        divider
    >
        <vibe:preview :title="__('docs/empty.icons_actions.preview_title')">
            <vibe:preview.code>
<\vibe:empty icon="users" :title="__('docs/empty.icons_actions.users_title')" :description="__('docs/empty.icons_actions.users_desc')">
    <x-slot:actions>
        <\vibe:button variant="primary" size="sm">{{ __('docs/empty.icons_actions.invite') }}</\vibe:button>
    </x-slot:actions>
</\vibe:empty>

<\vibe:empty :title="__('docs/empty.icons_actions.custom_title')" :description="__('docs/empty.icons_actions.custom_desc')">
    <x-slot:iconSlot>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z" /></svg>
    </x-slot:iconSlot>
    <x-slot:actions>
        <\vibe:button variant="secondary" size="sm">{{ __('docs/empty.icons_actions.learn_more') }}</\vibe:button>
    </x-slot:actions>
</\vibe:empty>
            </vibe:preview.code>
            <div class="w-full grid grid-cols-1 md:grid-cols-2 gap-4">
                <vibe:empty icon="users" :title="__('docs/empty.icons_actions.users_title')" :description="__('docs/empty.icons_actions.users_desc')">
                    <x-slot:actions>
                        <vibe:button variant="primary" size="sm">{{ __('docs/empty.icons_actions.invite') }}</vibe:button>
                    </x-slot:actions>
                </vibe:empty>
                <vibe:empty :title="__('docs/empty.icons_actions.custom_title')" :description="__('docs/empty.icons_actions.custom_desc')">
                    <x-slot:iconSlot>
                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z" /></svg>
                    </x-slot:iconSlot>
                    <x-slot:actions>
                        <vibe:button variant="secondary" size="sm">{{ __('docs/empty.icons_actions.learn_more') }}</vibe:button>
                    </x-slot:actions>
                </vibe:empty>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/empty.api.title')"
        :description="__('docs/empty.api.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-empty" class="text-base font-semibold text-foreground">{{ __('docs/empty.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/empty.api.main_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-slots" class="text-base font-semibold text-foreground">{{ __('docs/empty.api.slots_title') }}</h3>
                <x-docs.ui.props-table mode="slots" :items="__('docs/empty.api.slots')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
