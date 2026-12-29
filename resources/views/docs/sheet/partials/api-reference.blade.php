<x-docs.ui.section
    id="api-reference"
    :title="__('docs/sheet.api.title')"
    :description="__('docs/sheet.api.desc')"
>
    <div class="space-y-8">
        <div class="space-y-3">
            <h3 id="api-sheet-props" class="text-base font-semibold text-foreground">{{ __('docs/sheet.api.main_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/sheet.api.props')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-sheet-group-props" class="text-base font-semibold text-foreground">{{ __('docs/sheet.api.group_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/sheet.api.group_props')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-sheet-subcomponents" class="text-base font-semibold text-foreground">{{ __('docs/sheet.api.sub_title') }}</h3>
            <x-docs.ui.props-table mode="events" :headers="__('docs/sheet.api.sub_headers')" :items="__('docs/sheet.api.subcomponents')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-sheet-events" class="text-base font-semibold text-foreground">{{ __('docs/sheet.api.events_title') }}</h3>
            <x-docs.ui.props-table mode="events" :headers="__('docs/sheet.api.events_headers')" :items="__('docs/sheet.api.events')" />
        </div>
    </div>
</x-docs.ui.section>
