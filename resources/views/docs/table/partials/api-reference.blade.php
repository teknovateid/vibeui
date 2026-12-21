<x-docs.ui.section
    id="api-reference"
    :title="__('docs/table.api.title')"
    :description="__('docs/table.api.desc')"
>
    <div class="space-y-8">
        <div class="space-y-3">
            <h3 id="api-table-props" class="text-base font-semibold text-foreground">{{ __('docs/table.api.main_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/table.api.main_props')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-table-header-props" class="text-base font-semibold text-foreground">{{ __('docs/table.api.header_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/table.api.header_props')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-table-footer-props" class="text-base font-semibold text-foreground">{{ __('docs/table.api.footer_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/table.api.footer_props')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-table-column-props" class="text-base font-semibold text-foreground">{{ __('docs/table.api.column_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/table.api.column_props')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-table-row-props" class="text-base font-semibold text-foreground">{{ __('docs/table.api.row_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/table.api.row_props')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-table-cell-props" class="text-base font-semibold text-foreground">{{ __('docs/table.api.cell_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/table.api.cell_props')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-table-empty-props" class="text-base font-semibold text-foreground">{{ __('docs/table.api.empty_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/table.api.empty_props')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-table-slots" class="text-base font-semibold text-foreground">{{ __('docs/table.api.slots_title') }}</h3>
            <x-docs.ui.props-table mode="slots" :items="__('docs/table.api.slots')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-table-events" class="text-base font-semibold text-foreground">{{ __('docs/table.api.events_title') }}</h3>
            <x-docs.ui.props-table mode="events" :headers="__('docs/table.api.events_headers')" :items="__('docs/table.api.events')" />
        </div>
    </div>
</x-docs.ui.section>
