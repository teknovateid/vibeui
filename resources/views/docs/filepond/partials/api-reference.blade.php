<x-docs.ui.section
    id="referensi-props"
    :title="__('docs/filepond.props.title')"
    :description="__('docs/filepond.props.desc')"
    divider
>
    <div class="space-y-8">
        <div class="space-y-3">
            <h3 id="api-filepond-props" class="text-base font-semibold text-foreground">{{ __('docs/filepond.props.main_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['id', 'string | null', 'auto', __('docs/filepond.props.items.id')],
                ['name', 'string | null', 'null', __('docs/filepond.props.items.name')],
                ['label', 'string | null', 'null', __('docs/filepond.props.items.label')],
                ['description', 'string | null', 'null', __('docs/filepond.props.items.description')],
                ['info', 'string | null', 'null', __('docs/filepond.props.items.info')],
                ['error', 'string | bool | null', 'null', __('docs/filepond.props.items.error')],
                ['errorName', 'string | null', 'null', __('docs/filepond.props.items.errorName')],
                ['wrapperClass', 'string | null', 'null', __('docs/filepond.props.items.wrapperClass')],
                ['title', 'string | null', 'localized', __('docs/filepond.props.items.title')],
                ['subtitle', 'string | null', 'auto', __('docs/filepond.props.items.subtitle')],
                ['hint', 'string | null', 'null', __('docs/filepond.props.items.hint')],
                ['browseLabel', 'string | null', 'localized', __('docs/filepond.props.items.browseLabel')],
                ['buttonText', 'string | null', 'null', __('docs/filepond.props.items.buttonText')],
                ['icon', '\'cloud\' | \'upload\' | \'folder\' | \'none\' | string', '\'cloud\'', __('docs/filepond.props.items.icon')],
                ['variant', '\'default\' | \'compact\' | \'avatar\'', '\'default\'', __('docs/filepond.props.items.variant')],
                ['size', '\'sm\' | \'md\' | \'lg\'', '\'md\'', __('docs/filepond.props.items.size')],
                ['dashed', 'bool', 'true', __('docs/filepond.props.items.dashed')],
                ['dropHeight', 'string | null', 'null', __('docs/filepond.props.items.dropHeight')],
                ['multiple', 'bool', 'false', __('docs/filepond.props.items.multiple')],
                ['maxFiles', 'int | null', 'null', __('docs/filepond.props.items.maxFiles')],
                ['maxFileSize', 'string | null', 'null', __('docs/filepond.props.items.maxFileSize')],
                ['minFileSize', 'string | null', 'null', __('docs/filepond.props.items.minFileSize')],
                ['maxTotalFileSize', 'string | null', 'null', __('docs/filepond.props.items.maxTotalFileSize')],
                ['acceptedFileTypes', 'string | array | null', 'null', __('docs/filepond.props.items.acceptedFileTypes')],
                ['accept', 'string | array | null', 'null', __('docs/filepond.props.items.accept')],
                ['imagePreview', 'bool', 'true', __('docs/filepond.props.items.imagePreview')],
                ['imagePreviewHeight', 'int | null', 'null', __('docs/filepond.props.items.imagePreviewHeight')],
                ['imagePreviewMinHeight', 'int | null', 'null', __('docs/filepond.props.items.imagePreviewMinHeight')],
                ['imagePreviewMaxHeight', 'int | null', 'null', __('docs/filepond.props.items.imagePreviewMaxHeight')],
                ['imageCrop', 'bool', 'false', __('docs/filepond.props.items.imageCrop')],
                ['imageCropAspectRatio', 'string | null', 'null', __('docs/filepond.props.items.imageCropAspectRatio')],
                ['imageResize', 'bool', 'false', __('docs/filepond.props.items.imageResize')],
                ['imageResizeTargetWidth', 'int | null', 'null', __('docs/filepond.props.items.imageResizeTargetWidth')],
                ['imageResizeTargetHeight', 'int | null', 'null', __('docs/filepond.props.items.imageResizeTargetHeight')],
                ['imageResizeMode', '\'cover\' | \'contain\' | \'force\'', '\'cover\'', __('docs/filepond.props.items.imageResizeMode')],
                ['imageTransform', 'bool', 'false', __('docs/filepond.props.items.imageTransform')],
                ['imageQuality', 'int | null', 'null', __('docs/filepond.props.items.imageQuality')],
                ['avatar', 'bool', 'false', __('docs/filepond.props.items.avatar')],
                ['encode', 'bool', 'false', __('docs/filepond.props.items.encode')],
                ['server', 'string | array | null', 'null', __('docs/filepond.props.items.server')],
                ['presignUrl', 'string | null', 'null', __('docs/filepond.props.items.presignUrl')],
                ['presignMethod', '\'PUT\' | \'POST\'', '\'PUT\'', __('docs/filepond.props.items.presignMethod')],
                ['headers', 'array', '[]', __('docs/filepond.props.items.headers')],
                ['params', 'array', '[]', __('docs/filepond.props.items.params')],
                ['credentials', '\'same-origin\' | \'include\' | \'omit\' | null', 'null', __('docs/filepond.props.items.credentials')],
                ['beforeRequest', 'string | null', 'null', __('docs/filepond.props.items.beforeRequest')],
                ['request', 'array', '[]', __('docs/filepond.props.items.request')],
                ['chunkUploads', 'bool', 'false', __('docs/filepond.props.items.chunkUploads')],
                ['chunkSize', 'int', '2000000', __('docs/filepond.props.items.chunkSize')],
                ['files', 'string | array | null', 'null', __('docs/filepond.props.items.files')],
                ['existingFiles', 'string | array', '[]', __('docs/filepond.props.items.existingFiles')],
                ['disabled', 'bool', 'false', __('docs/filepond.props.items.disabled')],
                ['required', 'bool', 'false', __('docs/filepond.props.items.required')],
                ['instantUpload', 'bool', 'true', __('docs/filepond.props.items.instantUpload')],
                ['labels', 'array', '[]', __('docs/filepond.props.items.labels')],
                ['panelLayout', 'string | null', 'null', __('docs/filepond.props.items.panelLayout')],
                ['storeAsFile', 'bool | null', 'null', __('docs/filepond.props.items.storeAsFile')],
                ['protectUpload', 'bool', 'false', __('docs/filepond.props.items.protectUpload')],
                ['preventUnload', 'bool', 'false', __('docs/filepond.props.items.preventUnload')],
                ['preventNavigation', 'bool', 'false', __('docs/filepond.props.items.preventNavigation')],
                ['protectSubmit', 'bool', 'false', __('docs/filepond.props.items.protectSubmit')],
                ['protectTitle', 'string | null', 'null', __('docs/filepond.props.items.protectTitle')],
                ['protectMessage', 'string | null', 'null', __('docs/filepond.props.items.protectMessage')],
                ['reorder', 'bool', 'false', __('docs/filepond.props.items.reorder')],
                ['allowReorder', 'bool', 'false', __('docs/filepond.props.items.allowReorder')],
                ['status', '\'toast\' | \'alert\' | false', '\'toast\'', __('docs/filepond.props.items.status')],
                ['onError', 'string | null', 'null', __('docs/filepond.props.items.onError')],
                ['locale', 'string | null', 'app()->getLocale()', __('docs/filepond.props.items.locale')],
                ['dragHandle', '\'visible\' | \'hover\' | \'hidden\' | bool | null', '\'hover\'', __('docs/filepond.props.items.dragHandle')],
                ['dragIndicator', '\'visible\' | \'hover\' | \'hidden\' | bool | null', 'null', __('docs/filepond.props.items.dragIndicator')],
                ['handle', '\'visible\' | \'hover\' | \'hidden\' | bool | null', 'null', __('docs/filepond.props.items.handle')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-filepond-slots" class="text-base font-semibold text-foreground">{{ __('docs/filepond.slots.title') }}</h3>
            <x-docs.ui.props-table
                mode="slots"
                :items="[
                    ['default', __('docs/filepond.slots.items.default')],
                ]"
            />
        </div>
    </div>
</x-docs.ui.section>
