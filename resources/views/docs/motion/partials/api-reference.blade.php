<x-docs.ui.section
    id="api-reference"
    :title="__('docs/motion.api.title')"
    :description="__('docs/motion.api.desc')"
    divider
>
    <div class="space-y-8">
        <div class="space-y-2.5">
            <h3 id="api-js-methods" class="text-base font-semibold text-foreground">{!! \App\Support\DocsText::inline(__('docs/motion.api.js_title')) !!}</h3>
            <x-docs.ui.props-table :items="__('docs/motion.api.js_props')" />
        </div>

        <div class="space-y-2.5">
            <h3 id="api-curves-springs" class="text-base font-semibold text-foreground">{{ __('docs/motion.api.tokens_title') }}</h3>
            <x-docs.ui.props-table :headers="__('docs/motion.api.tokens_headers')" :items="__('docs/motion.api.tokens_rows')" />
        </div>
    </div>
</x-docs.ui.section>
