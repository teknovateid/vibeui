{{-- 15. Complete API Reference --}}
<x-docs.ui.section
    id="props-reference"
    :title="__('docs/editable.props.title')"
    :description="__('docs/editable.props.desc')"
    divider
>
    <div class="space-y-8">
        <div class="space-y-3">
            <h3 id="api-editable-core" class="text-base font-semibold text-foreground">{!! \App\Support\DocsText::inline(__('docs/editable.props.core_title')) !!}</h3>
            <x-docs.ui.props-table :items="[
                ['id', 'string | null', 'auto', __('docs/editable.props_items.id')],
                ['name', 'string', '\'value\'', __('docs/editable.props_items.name')],
                ['value', 'string | int | array | null', 'null', __('docs/editable.props_items.value')],
                ['displayValue', 'string | null', 'null', __('docs/editable.props_items.displayValue')],
                ['type', '\'text\' | \'email\' | \'url\' | \'tel\' | \'number\' | \'date\' | \'datetime\' | \'time\' | \'textarea\' | \'select\'', '\'text\'', __('docs/editable.props_items.type')],
                ['options', 'array', '[]', __('docs/editable.props_items.options')],
                ['searchable', 'bool', 'false', __('docs/editable.props_items.searchable')],
                ['clearable', 'bool', 'false', __('docs/editable.props_items.clearable')],
                ['native', 'bool', 'false', __('docs/editable.props_items.native')],
                ['label', 'string | null', 'null', __('docs/editable.props_items.label')],
                ['description', 'string | null', 'null', __('docs/editable.props_items.description')],
                ['placeholder', 'string | null', 'null', __('docs/editable.props_items.placeholder')],
                ['emptyText', 'string | null', 'localized', __('docs/editable.props_items.emptyText')],
                ['variant', '\'ghost\' | \'outline\' | \'underline\' | \'flush\'', '\'ghost\'', __('docs/editable.props_items.variant')],
                ['size', '\'xs\' | \'sm\' | \'md\' | \'lg\' | \'xl\'', '\'md\'', __('docs/editable.props_items.size')],
                ['trigger', '\'click\' | \'dblclick\' | \'button\'', '\'click\'', __('docs/editable.props_items.trigger')],
                ['icon', 'slot | Htmlable | null', 'null', __('docs/editable.props_items.icon')],
                ['showEditIcon', 'bool | \'hover\'', 'true', __('docs/editable.props_items.showEditIcon')],
                ['block', 'bool', 'false', __('docs/editable.props_items.block')],
                ['wrapperClass', 'string | null', 'null', __('docs/editable.props_items.wrapperClass')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-editable-behavior" class="text-base font-semibold text-foreground">{!! \App\Support\DocsText::inline(__('docs/editable.props.behavior_title')) !!}</h3>
            <x-docs.ui.props-table :items="[
                ['actions', 'bool', 'false', __('docs/editable.props_items.actions')],
                ['actionLayout', '\'auto\' | \'inline\' | \'below\'', '\'auto\'', __('docs/editable.props_items.actionLayout')],
                ['editLabel', 'string | null', 'localized', __('docs/editable.props_items.editLabel')],
                ['saveLabel', 'string | null', 'localized', __('docs/editable.props_items.saveLabel')],
                ['cancelLabel', 'string | null', 'localized', __('docs/editable.props_items.cancelLabel')],
                ['saveOnBlur', 'bool | \'auto\'', '\'auto\'', __('docs/editable.props_items.saveOnBlur')],
                ['saveOnChange', 'bool | \'auto\'', '\'auto\'', __('docs/editable.props_items.saveOnChange')],
                ['submitOnEnter', 'bool', 'true', __('docs/editable.props_items.submitOnEnter')],
                ['autoResize', 'bool', 'true', __('docs/editable.props_items.autoResize')],
                ['rows', 'int', '3', __('docs/editable.props_items.rows')],
                ['disabled', 'bool', 'false', __('docs/editable.props_items.disabled')],
                ['readonly', 'bool', 'false', __('docs/editable.props_items.readonly')],
                ['required', 'bool', 'false', __('docs/editable.props_items.required')],
                ['error', 'string | bool | null', 'null', __('docs/editable.props_items.error')],
                ['errorName', 'string | null', 'null', __('docs/editable.props_items.errorName')],
                ['savedToast', 'bool | string', 'false', __('docs/editable.props_items.savedToast')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-editable-backend" class="text-base font-semibold text-foreground">{!! \App\Support\DocsText::inline(__('docs/editable.props.backend_title')) !!}</h3>
            <x-docs.ui.props-table :items="[
                ['url', 'string | null', 'null', __('docs/editable.props_items.url')],
                ['method', 'string', '\'PATCH\'', __('docs/editable.props_items.method')],
                ['wireSave', 'string | null', 'null', __('docs/editable.props_items.wireSave')],
                ['wireParams', 'array | string', '[]', __('docs/editable.props_items.wireParams')],
                ['template', 'string | null', 'null', __('docs/editable.props_items.template')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-editable-slots" class="text-base font-semibold text-foreground">{!! \App\Support\DocsText::inline(__('docs/editable.props.slots_title')) !!}</h3>
            <x-docs.ui.props-table mode="slots" :items="[
                ['display', __('docs/editable.slots_items.display')],
                ['editor', __('docs/editable.slots_items.editor')],
                ['icon', __('docs/editable.slots_items.icon')],
                ['prefix', __('docs/editable.slots_items.prefix')],
                ['suffix', __('docs/editable.slots_items.suffix')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-editable-events" class="text-base font-semibold text-foreground">{!! \App\Support\DocsText::inline(__('docs/editable.props.events_title')) !!}</h3>
            <x-docs.ui.props-table mode="events" :items="[
                ['vibe:editable:edit', '{ id, name, value }', __('docs/editable.events_items.edit')],
                ['vibe:editable:save', '{ id, name, value, previousValue }', __('docs/editable.events_items.save')],
                ['vibe:editable:saved', '{ id, name, value, display, data, response }', __('docs/editable.events_items.saved')],
                ['vibe:editable:cancel', '{ id, value }', __('docs/editable.events_items.cancel')],
                ['vibe:editable:error', '{ id, name, message, error, response }', __('docs/editable.events_items.error')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-editable-methods" class="text-base font-semibold text-foreground">{!! \App\Support\DocsText::inline(__('docs/editable.props.methods_title')) !!}</h3>
            <x-docs.ui.props-table mode="events" :headers="__('docs/editable.props.method_headers')" :items="[
                ['VibeEditable.open(host)', '(HTMLElement) => Session|null', __('docs/editable.methods_items.open')],
                ['VibeEditable.save(session?, opts?)', '(Session?, { fromBlur? }) => Promise<void>', __('docs/editable.methods_items.save')],
                ['VibeEditable.cancel(session?, opts?)', '(Session?, { restoreFocus? }) => void', __('docs/editable.methods_items.cancel')],
                ['VibeEditable.getActiveSession()', '() => Session|null', __('docs/editable.methods_items.getActiveSession')],
                ['VibeEditable.syncWireModels()', '() => void', __('docs/editable.methods_items.syncWireModels')],
                ['VibeEditable.destroy()', '() => void', __('docs/editable.methods_items.destroy')],
            ]" />
        </div>
    </div>
</x-docs.ui.section>
