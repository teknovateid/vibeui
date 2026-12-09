{{-- 11. API Reference --}}
<x-docs.ui.section
    id="referensi-props"
    :title="__('docs/alert.props.title')"
    :description="__('docs/alert.props.desc')"
    divider
>
    <div class="space-y-8">
        <div class="space-y-2.5">
            <h3 id="api-alert-container" class="text-base font-semibold text-foreground">{{ __('docs/alert.props.container_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/alert.props_items.container')" />
        </div>

        <div class="space-y-2.5">
            <h3 id="api-alert-payload" class="text-base font-semibold text-foreground">{{ __('docs/alert.props.payload_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/alert.props_items.payload')" />
        </div>

        <div class="space-y-2.5">
            <h3 id="api-alert-events" class="text-base font-semibold text-foreground">{{ __('docs/alert.props.events_title') }}</h3>
            <x-docs.ui.props-table mode="events" :headers="__('docs/alert.props.events_headers')" :items="__('docs/alert.props.events')" />
        </div>
    </div>
</x-docs.ui.section>
