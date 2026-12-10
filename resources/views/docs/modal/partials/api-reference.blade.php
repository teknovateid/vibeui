<x-docs.ui.section
    id="api-reference"
    :title="__('docs/modal.api.title')"
    :description="__('docs/modal.api.desc')"
>
    <div class="space-y-8">
        <div class="space-y-3">
            <h3 id="api-modal-props" class="text-base font-semibold text-foreground">{{ __('docs/modal.api.main_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/modal.api.main_props')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-modal-subcomponents" class="text-base font-semibold text-foreground">{{ __('docs/modal.api.sub_title') }}</h3>
            <x-docs.ui.props-table mode="events" :headers="__('docs/modal.api.sub_headers')" :items="__('docs/modal.api.subcomponents')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-modal-events" class="text-base font-semibold text-foreground">{{ __('docs/modal.api.events_title') }}</h3>
            <x-docs.ui.props-table mode="events" :headers="__('docs/modal.api.events_headers')" :items="__('docs/modal.api.events')" />
        </div>
    </div>
</x-docs.ui.section>
