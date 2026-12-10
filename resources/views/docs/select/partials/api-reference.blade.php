<x-docs.ui.section
    id="properti-komponen"
    :title="__('docs/select.props.title')"
    :description="__('docs/select.props.desc')"
    divider
>
    <div class="space-y-8">
        <div class="space-y-3">
            <h3 id="api-select-props" class="text-base font-semibold text-foreground">{{ __('docs/select.props.main_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['label', 'string | null', 'null', __('docs/select.props_items.label')],
                ['id', 'string | null', 'auto', __('docs/select.props_items.id')],
                ['name', 'string | null', 'null', __('docs/select.props_items.name')],
                ['description', 'string | null', 'null', __('docs/select.props_items.description')],
                ['size', '\'xs\' | \'sm\' | \'md\' | \'lg\' | \'xl\'', '\'md\'', __('docs/select.props_items.size')],
                ['variant', '\'primary\' | \'outline\' | \'filled\' | \'flush\' | \'ghost\'', '\'primary\'', __('docs/select.props_items.variant')],
                ['placeholder', 'string | null', 'localized', __('docs/select.props_items.placeholder')],
                ['searchable', 'bool', 'false', __('docs/select.props_items.searchable')],
                ['searchPlaceholder', 'string | null', 'localized', __('docs/select.props_items.searchPlaceholder')],
                ['disabled', 'bool', 'false', __('docs/select.props_items.disabled')],
                ['error', 'string | bool | null', 'null', __('docs/select.props_items.error')],
                ['errorName', 'string | null', 'null', __('docs/select.props_items.errorName')],
                ['info', 'string | null', 'null', __('docs/select.props_items.info')],
                ['wrapperClass', 'string | null', 'null', __('docs/select.props_items.wrapperClass')],
                ['options', 'array | null', 'null', __('docs/select.props_items.options')],
                ['value', 'string | array | null', 'null', __('docs/select.props_items.value')],
                ['placement', '\'auto\' | \'bottom\' | \'top\'', '\'auto\'', __('docs/select.props_items.placement')],
                ['keyboard', 'bool', 'false', __('docs/select.props_items.keyboard')],
                ['multiple', 'bool', 'false', __('docs/select.props_items.multiple')],
                ['separator', 'string | null', 'null', __('docs/select.props_items.separator')],
                ['badgeVariant', '\'secondary\' | \'primary\' | \'outline\' | \'cycle\'', '\'secondary\'', __('docs/select.props_items.badgeVariant')],
                ['colorCycle', 'array', '[\'info\', \'primary\', ...]', __('docs/select.props_items.colorCycle')],
                ['min', 'int | null', 'null', __('docs/select.props_items.min')],
                ['max', 'int | null', 'null', __('docs/select.props_items.max')],
                ['clearable', 'bool', 'false', __('docs/select.props_items.clearable')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-select-group-props" class="text-base font-semibold text-foreground">{{ __('docs/select.props.group_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['label', 'string', 'required', __('docs/select.props_items.group_label')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-select-option-props" class="text-base font-semibold text-foreground">{{ __('docs/select.props.option_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['value', 'string', 'required', __('docs/select.props_items.option_value')],
                ['label', 'string | null', 'null', __('docs/select.props_items.option_label')],
                ['description', 'string | null', 'null', __('docs/select.props_items.option_description')],
                ['icon', 'string | null', 'null', __('docs/select.props_items.option_icon')],
                ['avatar', 'string | null', 'null', __('docs/select.props_items.option_avatar')],
                ['disabled', 'bool', 'false', __('docs/select.props_items.option_disabled')],
                ['selected', 'bool', 'false', __('docs/select.props_items.option_selected')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-select-remote-props" class="text-base font-semibold text-foreground">{{ __('docs/select.remote.props_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/select.remote.remote_props')" />
        </div>
    </div>
</x-docs.ui.section>
