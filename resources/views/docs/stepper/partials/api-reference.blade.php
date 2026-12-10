<x-docs.ui.section
    id="api-reference"
    :title="__('docs/stepper.api.title')"
    :description="__('docs/stepper.api.desc')"
>
    <div class="space-y-8">
        <div class="space-y-3">
            <h3 id="api-stepper-props" class="text-base font-semibold text-foreground">{{ __('docs/stepper.api.main_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/stepper.api.main_props')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-stepper-step-props" class="text-base font-semibold text-foreground">{{ __('docs/stepper.api.step_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/stepper.api.step_props')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-stepper-panel-props" class="text-base font-semibold text-foreground">{{ __('docs/stepper.api.panel_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/stepper.api.panel_props')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-stepper-actions" class="text-base font-semibold text-foreground">{{ __('docs/stepper.api.actions_title') }}</h3>
            <x-docs.ui.props-table :headers="__('docs/stepper.api.actions_headers')" :items="__('docs/stepper.api.actions')" />
        </div>

        <div class="space-y-3">
            <h3 id="api-stepper-events" class="text-base font-semibold text-foreground">{{ __('docs/stepper.api.events_title') }}</h3>
            <x-docs.ui.props-table mode="events" :headers="__('docs/stepper.api.events_headers')" :items="__('docs/stepper.api.events')" />
        </div>
    </div>
</x-docs.ui.section>
