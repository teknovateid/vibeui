{{-- 10. Props & API Reference --}}
<x-docs.ui.section
    id="referensi-props"
    :title="__('docs/button.api.title')"
    :description="__('docs/button.api.desc')"
    divider
>
    <div class="space-y-8">
        <div class="space-y-2.5">
            <h3 class="text-base font-semibold text-foreground">{{ __('docs/button.api.button_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/button.api.button_props')" />
        </div>

        <div class="space-y-2.5">
            <h3 class="text-base font-semibold text-foreground">{{ __('docs/button.api.group_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/button.api.group_props')" />
        </div>

        <div class="space-y-2.5">
            <h3 class="text-base font-semibold text-foreground">{{ __('docs/button.api.show_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/button.api.show_props')" />
        </div>

        <div class="space-y-2.5">
            <h3 class="text-base font-semibold text-foreground">{{ __('docs/button.api.edit_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/button.api.edit_props')" />
        </div>

        <div class="space-y-2.5">
            <h3 class="text-base font-semibold text-foreground">{{ __('docs/button.api.delete_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/button.api.delete_props')" />
        </div>

        <div class="space-y-2.5">
            <h3 class="text-base font-semibold text-foreground">{{ __('docs/button.api.slots_title') }}</h3>
            <x-docs.ui.props-table mode="slots" :items="__('docs/button.api.slots')" />
        </div>
    </div>
</x-docs.ui.section>
