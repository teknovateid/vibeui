<x-docs.ui.section
    id="api-reference"
    :title="__('docs/show.api.title')"
    :description="__('docs/show.api.desc')"
>
    <div class="space-y-8">
        <div class="space-y-3">
            <h3 id="api-show-props" class="text-base font-semibold text-foreground">{{ __('docs/show.api.show_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/show.api.show_props')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-show-each-props" class="text-base font-semibold text-foreground">{{ __('docs/show.api.each_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/show.api.each_props')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-show-directives" class="text-base font-semibold text-foreground">{{ __('docs/show.api.directives_title') }}</h3>
            <x-docs.ui.props-table mode="events" :headers="__('docs/show.api.directives_headers')" :items="__('docs/show.api.directives')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-show-events" class="text-base font-semibold text-foreground">{{ __('docs/show.api.events_title') }}</h3>
            <x-docs.ui.props-table mode="events" :headers="__('docs/show.api.events_headers')" :items="__('docs/show.api.events')" />
        </div>
    </div>
</x-docs.ui.section>
