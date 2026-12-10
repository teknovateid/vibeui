<x-docs.ui.section
    id="api-reference"
    :title="__('docs/tabs.api.title')"
    :description="__('docs/tabs.api.desc')"
>
    <div class="space-y-8">
        <div class="space-y-3">
            <h3 id="api-tabs-props" class="text-base font-semibold text-foreground">{{ __('docs/tabs.api.tabs_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/tabs.api.tabs_items')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-tabs-list-props" class="text-base font-semibold text-foreground">{{ __('docs/tabs.api.list_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/tabs.api.list_items')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-tabs-tab-props" class="text-base font-semibold text-foreground">{{ __('docs/tabs.api.tab_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/tabs.api.tab_items')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-tabs-panel-props" class="text-base font-semibold text-foreground">{{ __('docs/tabs.api.panel_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/tabs.api.panel_items')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-tabs-slots" class="text-base font-semibold text-foreground">{{ __('docs/tabs.api.slots_title') }}</h3>
            <x-docs.ui.props-table mode="slots" :items="__('docs/tabs.api.slots')" />
        </div>
    </div>
</x-docs.ui.section>
