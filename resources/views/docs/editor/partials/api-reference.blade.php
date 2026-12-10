<x-docs.ui.section
    id="referensi-props"
    :title="__('docs/editor.props.title')"
    :description="__('docs/editor.props.desc')"
    divider
>
    <div class="space-y-8">
        <div class="space-y-3">
            <h3 id="api-editor-props" class="text-base font-semibold text-foreground">{{ __('docs/editor.props.main_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['name', 'string | null', 'null', __('docs/editor.props.items.name')],
                ['id', 'string | null', 'auto', __('docs/editor.props.items.id')],
                ['label', 'string | null', 'null', __('docs/editor.props.items.label')],
                ['value', 'string | null', 'null', __('docs/editor.props.items.value')],
                ['description', 'string | null', 'null', __('docs/editor.props.items.description')],
                ['placeholder', 'string | null', 'null', __('docs/editor.props.items.placeholder')],
                ['preset', '\'minimal\' | \'basic\' | \'standard\' | \'full\'', '\'standard\'', __('docs/editor.props.items.preset')],
                ['variables', 'array', '[]', __('docs/editor.props.items.variables')],
                ['variableStyle', '\'badge\' | \'raw\'', '\'badge\'', __('docs/editor.props.items.variableStyle')],
                ['variablePrefix', 'string', '\'{{ \'', __('docs/editor.props.items.variablePrefix')],
                ['variableSuffix', 'string', '\' }}\'', __('docs/editor.props.items.variableSuffix')],
                ['variableButtonLabel', 'string | null', 'null', __('docs/editor.props.items.variableButtonLabel')],
                ['height', 'int | string', '350', __('docs/editor.props.items.height')],
                ['minHeight', 'int', '200', __('docs/editor.props.items.minHeight')],
                ['maxHeight', 'int | null', 'null', __('docs/editor.props.items.maxHeight')],
                ['autoresize', 'bool', 'false', __('docs/editor.props.items.autoresize')],
                ['menubar', 'bool | string', 'false', __('docs/editor.props.items.menubar')],
                ['toolbar', 'string | null', 'null', __('docs/editor.props.items.toolbar')],
                ['toolbarMode', '\'sliding\' | \'floating\' | \'wrap\' | \'scrolling\'', '\'sliding\'', __('docs/editor.props.items.toolbarMode')],
                ['toolbarSticky', 'bool', 'false', __('docs/editor.props.items.toolbarSticky')],
                ['toolbarStickyOffset', 'int', '0', __('docs/editor.props.items.toolbarStickyOffset')],
                ['plugins', 'array | string | null', 'null', __('docs/editor.props.items.plugins')],
                ['statusbar', 'bool', 'true', __('docs/editor.props.items.statusbar')],
                ['uploadUrl', 'string | null', 'null', __('docs/editor.props.items.uploadUrl')],
                ['uploadParam', 'string', '\'file\'', __('docs/editor.props.items.uploadParam')],
                ['uploadDisk', 'string | null', 'null', __('docs/editor.props.items.uploadDisk')],
                ['uploadFolder', 'string | null', 'null', __('docs/editor.props.items.uploadFolder')],
                ['uploadHeaders', 'array', '[]', __('docs/editor.props.items.uploadHeaders')],
                ['uploadParams', 'array', '[]', __('docs/editor.props.items.uploadParams')],
                ['uploadCredentials', 'string | null', 'null', __('docs/editor.props.items.uploadCredentials')],
                ['headers', 'array', '[]', __('docs/editor.props.items.headers')],
                ['params', 'array', '[]', __('docs/editor.props.items.params')],
                ['credentials', '\'same-origin\' | \'include\' | \'omit\' | null', 'null', __('docs/editor.props.items.credentials')],
                ['beforeRequest', 'string | null', 'null', __('docs/editor.props.items.beforeRequest')],
                ['request', 'array', '[]', __('docs/editor.props.items.request')],
                ['baseUrl', 'string | null', 'null', __('docs/editor.props.items.baseUrl')],
                ['readonly', 'bool', 'false', __('docs/editor.props.items.readonly')],
                ['disabled', 'bool', 'false', __('docs/editor.props.items.disabled')],
                ['required', 'bool', 'false', __('docs/editor.props.items.required')],
                ['error', 'string | bool | null', 'null', __('docs/editor.props.items.error')],
                ['errorName', 'string | null', 'null', __('docs/editor.props.items.errorName')],
                ['info', 'string | null', 'null', __('docs/editor.props.items.info')],
                ['wrapperClass', 'string | null', 'null', __('docs/editor.props.items.wrapperClass')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="referensi-slots" class="text-base font-semibold text-foreground">{{ __('docs/editor.slots.title') }}</h3>
            <x-docs.ui.props-table
                mode="slots"
                :items="[
                    ['default', __('docs/editor.slots.items.default')],
                ]"
            />
        </div>

        <div class="space-y-3">
            <h3 id="events-javascript" class="text-base font-semibold text-foreground">{{ __('docs/editor.events.title') }}</h3>
            <x-docs.ui.props-table
                mode="events"
                :headers="[
                    __('docs/editor.events.columns.event'),
                    __('docs/editor.events.columns.target'),
                    __('docs/editor.events.columns.desc'),
                ]"
                :items="[
                    ['change', __('docs/editor.events.items.change'), __('docs/editor.events.items.change_desc')],
                    ['input', __('docs/editor.events.items.input'), __('docs/editor.events.items.input_desc')],
                    ['vibe-editor-ready', __('docs/editor.events.items.ready'), __('docs/editor.events.items.ready_desc')],
                    ['tinymce.get(id)', __('docs/editor.events.items.tinymce_get'), __('docs/editor.events.items.tinymce_get_desc')],
                ]"
            />
        </div>
    </div>
</x-docs.ui.section>
