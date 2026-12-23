<x-docs.ui.page
    :title="__('docs/breadcrumb.title')"
    :description="__('docs/breadcrumb.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/breadcrumb.title'), 'url' => route('docs.breadcrumb.index')],
    ]"
    currentRoute="docs.breadcrumb.index"
>
    <x-docs.ui.hero
        :badge="__('docs/breadcrumb.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:breadcrumb"
        :group="__('docs/breadcrumb.group')"
        :title="__('docs/breadcrumb.title')"
        :description="__('docs/breadcrumb.description')"
        currentRoute="docs.breadcrumb.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview vibe:toc:ignore :title="__('docs/breadcrumb.hero_preview.title')" :center="false">
        <vibe:preview.code>
<\vibe:breadcrumb title="{{ __('docs/breadcrumb.hero_preview.page_title') }}" titleTag="h1">
    <\vibe:breadcrumb.item href="/">{{ __('docs/breadcrumb.hero_preview.home') }}</\vibe:breadcrumb.item>
    <\vibe:breadcrumb.item href="/workspaces">{{ __('docs/breadcrumb.hero_preview.workspace') }}</\vibe:breadcrumb.item>
    <\vibe:breadcrumb.item active>{{ __('docs/breadcrumb.hero_preview.current') }}</\vibe:breadcrumb.item>
    <x-slot:button>
        <\vibe:button variant="primary">{{ __('docs/breadcrumb.hero_preview.new_btn') }}</\vibe:button>
    </x-slot:button>
</\vibe:breadcrumb>
        </vibe:preview.code>

        <div class="w-full" vibe:toc:ignore>
            <vibe:breadcrumb :title="__('docs/breadcrumb.hero_preview.page_title')" titleTag="p">
                <vibe:breadcrumb.item href="#" :navigate="false">{{ __('docs/breadcrumb.hero_preview.home') }}</vibe:breadcrumb.item>
                <vibe:breadcrumb.item href="#" :navigate="false">{{ __('docs/breadcrumb.hero_preview.workspace') }}</vibe:breadcrumb.item>
                <vibe:breadcrumb.item active>{{ __('docs/breadcrumb.hero_preview.current') }}</vibe:breadcrumb.item>
                <x-slot:button>
                    <vibe:button variant="primary">{{ __('docs/breadcrumb.hero_preview.new_btn') }}</vibe:button>
                </x-slot:button>
            </vibe:breadcrumb>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/breadcrumb.installation.title')"
        :description="__('docs/breadcrumb.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/breadcrumb.installation.cli_title')"
            code="php artisan vibe:component breadcrumb"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/breadcrumb.usage.title')"
        :description="__('docs/breadcrumb.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/breadcrumb.usage.blade_title')">
<\vibe:breadcrumb :title="false">
    <\vibe:breadcrumb.item href="/">{{ __('docs/breadcrumb.usage.home') }}</\vibe:breadcrumb.item>
    <\vibe:breadcrumb.item href="/docs">{{ __('docs/breadcrumb.usage.docs') }}</\vibe:breadcrumb.item>
    <\vibe:breadcrumb.item active>{{ __('docs/breadcrumb.usage.current') }}</\vibe:breadcrumb.item>
</\vibe:breadcrumb>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Basic & Title Prop --}}
    <x-docs.ui.section
        id="basic-usage"
        :title="__('docs/breadcrumb.basic_usage.title')"
        :description="__('docs/breadcrumb.basic_usage.desc')"
        divider
    >
        <vibe:preview vibe:toc:ignore :title="__('docs/breadcrumb.basic_usage.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:breadcrumb title="{{ __('docs/breadcrumb.basic_usage.heading') }}">
    <\vibe:breadcrumb.item href="#">{{ __('docs/breadcrumb.basic_usage.home') }}</\vibe:breadcrumb.item>
    <\vibe:breadcrumb.item href="#">{{ __('docs/breadcrumb.basic_usage.products') }}</\vibe:breadcrumb.item>
    <\vibe:breadcrumb.item href="#">{{ __('docs/breadcrumb.basic_usage.category') }}</\vibe:breadcrumb.item>
    <\vibe:breadcrumb.item active>{{ __('docs/breadcrumb.basic_usage.item') }}</\vibe:breadcrumb.item>
</\vibe:breadcrumb>

<\vibe:breadcrumb :title="false">
    <\vibe:breadcrumb.item href="#">{{ __('docs/breadcrumb.basic_usage.home') }}</\vibe:breadcrumb.item>
    <\vibe:breadcrumb.item active>{{ __('docs/breadcrumb.basic_usage.item') }}</\vibe:breadcrumb.item>
</\vibe:breadcrumb>
            </vibe:preview.code>

            <div class="w-full space-y-6" vibe:toc:ignore>
                <vibe:breadcrumb :title="__('docs/breadcrumb.basic_usage.heading')" titleTag="p">
                    <vibe:breadcrumb.item href="#" :navigate="false">{{ __('docs/breadcrumb.basic_usage.home') }}</vibe:breadcrumb.item>
                    <vibe:breadcrumb.item href="#" :navigate="false">{{ __('docs/breadcrumb.basic_usage.products') }}</vibe:breadcrumb.item>
                    <vibe:breadcrumb.item href="#" :navigate="false">{{ __('docs/breadcrumb.basic_usage.category') }}</vibe:breadcrumb.item>
                    <vibe:breadcrumb.item active>{{ __('docs/breadcrumb.basic_usage.item') }}</vibe:breadcrumb.item>
                </vibe:breadcrumb>

                <vibe:breadcrumb :title="false">
                    <vibe:breadcrumb.item href="#" :navigate="false">{{ __('docs/breadcrumb.basic_usage.home') }}</vibe:breadcrumb.item>
                    <vibe:breadcrumb.item active>{{ __('docs/breadcrumb.basic_usage.item') }}</vibe:breadcrumb.item>
                </vibe:breadcrumb>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Button Action Slot --}}
    <x-docs.ui.section
        id="button-slot"
        :title="__('docs/breadcrumb.button_slot.title')"
        :description="__('docs/breadcrumb.button_slot.desc')"
        divider
    >
        <vibe:preview vibe:toc:ignore :title="__('docs/breadcrumb.button_slot.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:breadcrumb title="{{ __('docs/breadcrumb.basic_usage.heading') }}">
    <\vibe:breadcrumb.item href="#">{{ __('docs/breadcrumb.basic_usage.home') }}</\vibe:breadcrumb.item>
    <\vibe:breadcrumb.item active>{{ __('docs/breadcrumb.basic_usage.heading') }}</\vibe:breadcrumb.item>
    <x-slot:button>
        <div class="flex items-center gap-2">
            <\vibe:button variant="secondary">{{ __('docs/breadcrumb.button_slot.export') }}</\vibe:button>
            <\vibe:button variant="primary">{{ __('docs/breadcrumb.button_slot.add_user') }}</\vibe:button>
        </div>
    </x-slot:button>
</\vibe:breadcrumb>
            </vibe:preview.code>

            <div class="w-full" vibe:toc:ignore>
                <vibe:breadcrumb :title="__('docs/breadcrumb.basic_usage.heading')" titleTag="p">
                    <vibe:breadcrumb.item href="#" :navigate="false">{{ __('docs/breadcrumb.basic_usage.home') }}</vibe:breadcrumb.item>
                    <vibe:breadcrumb.item active>{{ __('docs/breadcrumb.basic_usage.heading') }}</vibe:breadcrumb.item>
                    <x-slot:button>
                        <div class="flex items-center gap-2">
                            <vibe:button variant="secondary">{{ __('docs/breadcrumb.button_slot.export') }}</vibe:button>
                            <vibe:button variant="primary">{{ __('docs/breadcrumb.button_slot.add_user') }}</vibe:button>
                        </div>
                    </x-slot:button>
                </vibe:breadcrumb>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Icons & Separators --}}
    <x-docs.ui.section
        id="icons-separators"
        :title="__('docs/breadcrumb.icons_separators.title')"
        :description="__('docs/breadcrumb.icons_separators.desc')"
        divider
    >
        <vibe:preview :title="__('docs/breadcrumb.icons_separators.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:breadcrumb :title="false" separator="chevron" wrap>
    <\vibe:breadcrumb.item href="#">Home</\vibe:breadcrumb.item>
    <\vibe:breadcrumb.item href="#">Orders</\vibe:breadcrumb.item>
    <\vibe:breadcrumb.item active>Invoice</\vibe:breadcrumb.item>
</\vibe:breadcrumb>

<\vibe:breadcrumb :title="false" separator="slash" wrap>
    <\vibe:breadcrumb.item href="#">Home</\vibe:breadcrumb.item>
    <\vibe:breadcrumb.item href="#">Orders</\vibe:breadcrumb.item>
    <\vibe:breadcrumb.item active>Invoice</\vibe:breadcrumb.item>
</\vibe:breadcrumb>

<\vibe:breadcrumb :title="false" separator="arrow" wrap>
    <\vibe:breadcrumb.item href="#">Home</\vibe:breadcrumb.item>
    <\vibe:breadcrumb.item href="#">Orders</\vibe:breadcrumb.item>
    <\vibe:breadcrumb.item active>Invoice</\vibe:breadcrumb.item>
</\vibe:breadcrumb>

<\vibe:breadcrumb :title="false" separator="dot" wrap>
    <\vibe:breadcrumb.item href="#">Home</\vibe:breadcrumb.item>
    <\vibe:breadcrumb.item href="#">Orders</\vibe:breadcrumb.item>
    <\vibe:breadcrumb.item active>Invoice</\vibe:breadcrumb.item>
</\vibe:breadcrumb>
            </vibe:preview.code>

            <div class="w-full space-y-5">
                @foreach (['chevron', 'slash', 'arrow', 'dot'] as $sep)
                    <vibe:breadcrumb :title="false" separator="{{ $sep }}" wrap>
                        <vibe:breadcrumb.item href="#" :navigate="false">
                            <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                            <span>{{ __('docs/breadcrumb.icons_separators.home') }}</span>
                        </vibe:breadcrumb.item>
                        <vibe:breadcrumb.item href="#" :navigate="false">{{ __('docs/breadcrumb.icons_separators.orders') }}</vibe:breadcrumb.item>
                        <vibe:breadcrumb.item active>{{ __('docs/breadcrumb.icons_separators.invoice') }}</vibe:breadcrumb.item>
                    </vibe:breadcrumb>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Auto Inference & Data Arrays --}}
    <x-docs.ui.section
        id="auto-items"
        :title="__('docs/breadcrumb.auto_items.title')"
        :description="__('docs/breadcrumb.auto_items.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/breadcrumb.auto_items.blade_title')">
{{-- 1. Automatic route segment inference --}}
<\vibe:breadcrumb
    :auto="true"
    :hideNumericIds="true"
    :routeLabels="['settings' => 'Account Settings']"
/>

{{-- 2. Explicit array mapping --}}
<\vibe:breadcrumb
    :items="[
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Users', 'href' => '/users'],
        ['label' => 'Details', 'active' => true],
    ]"
/>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/breadcrumb.api.title')"
        :description="__('docs/breadcrumb.api.desc')"
    >
        <div class="space-y-8">
            <div class="space-y-3">
                <h3 id="api-breadcrumb-props" class="text-base font-semibold text-foreground">{{ __('docs/breadcrumb.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/breadcrumb.api.main_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-breadcrumb-item-props" class="text-base font-semibold text-foreground">{{ __('docs/breadcrumb.api.item_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/breadcrumb.api.item_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-breadcrumb-slots" class="text-base font-semibold text-foreground">{{ __('docs/breadcrumb.api.slots_title') }}</h3>
                <x-docs.ui.props-table mode="slots" :items="__('docs/breadcrumb.api.slots')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
