<x-docs.ui.section
    id="referensi-props"
    :title="__('docs/todo.props.title')"
    :description="__('docs/todo.props.desc')"
    :divider="false"
>
    <div class="space-y-8">
        <div class="space-y-3">
            <h3 id="api-todo-root" class="text-base font-semibold text-foreground">{{ __('docs/todo.props.root_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['id', 'string | null', 'auto', __('docs/todo.props.todo_id')],
                ['mode', '\'livewire\' | \'api\' | \'form\' | \'local\'', '\'local\'', __('docs/todo.props.todo_mode')],
                ['layout', '\'list\' | \'board\'', '\'list\'', __('docs/todo.props.todo_layout')],
                ['name', 'string', '\'todos\'', __('docs/todo.props.todo_name')],
                ['gap', '\'1\' | \'2\' | \'3\' | \'4\' | \'6\'', '\'3\'', __('docs/todo.props.todo_gap')],
                ['checkbox', 'bool | null', 'null', __('docs/todo.props.todo_checkbox')],
                ['checkable', 'bool | null', 'null', __('docs/todo.props.todo_checkable')],
                ['nav-buttons', 'bool', 'false', __('docs/todo.props.todo_nav_buttons')],
                ['lock', 'bool', 'false', __('docs/todo.props.todo_lock')],
                ['locked', 'bool', 'false', __('docs/todo.props.todo_locked')],
                ['lockable', 'bool', 'false', __('docs/todo.props.todo_lockable')],
                ['editable', 'bool', 'false', __('docs/todo.props.todo_editable')],
                ['quick-add', 'bool', 'false', __('docs/todo.props.todo_quick_add')],
                ['searchable', 'bool', 'false', __('docs/todo.props.todo_searchable')],
                ['search-placeholder', 'string | null', 'null', __('docs/todo.props.todo_search_placeholder')],
                ['keyboard-navigation', 'bool', 'true', __('docs/todo.props.todo_keyboard')],
                ['reorderable', 'bool', 'true', __('docs/todo.props.todo_reorderable')],
                ['persist', 'bool', 'false', __('docs/todo.props.todo_persist')],
                ['storage-key', 'string | null', 'null', __('docs/todo.props.todo_storage_key')],
                ['expire-hours', 'int', '720', __('docs/todo.props.todo_expire_hours')],
                ['wire-reorder', 'string | null', 'null', __('docs/todo.props.todo_wire_reorder')],
                ['wire-toggle', 'string | null', 'null', __('docs/todo.props.todo_wire_toggle')],
                ['wire-delete', 'string | null', 'null', __('docs/todo.props.todo_wire_delete')],
                ['wire-add', 'string | null', 'null', __('docs/todo.props.todo_wire_add')],
                ['wire-update', 'string | null', 'null', __('docs/todo.props.todo_wire_update')],
                ['wire-lock', 'string | null', 'null', __('docs/todo.props.todo_wire_lock')],
                ['endpoint', 'string | null', 'null', __('docs/todo.props.todo_endpoint')],
                ['reorder-url', 'string | null', 'null', __('docs/todo.props.todo_reorder_url')],
                ['toggle-url', 'string | null', 'null', __('docs/todo.props.todo_toggle_url')],
                ['delete-url', 'string | null', 'null', __('docs/todo.props.todo_delete_url')],
                ['add-url', 'string | null', 'null', __('docs/todo.props.todo_add_url')],
                ['update-url', 'string | null', 'null', __('docs/todo.props.todo_update_url')],
                ['headers', 'array', '[]', __('docs/todo.props.todo_headers')],
                ['params', 'array', '[]', __('docs/todo.props.todo_params')],
                ['credentials', 'string | null', 'null', __('docs/todo.props.todo_credentials')],
                ['before-request', 'string | null', 'null', __('docs/todo.props.todo_before_request')],
                ['request', 'array', '[]', __('docs/todo.props.todo_request')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-todo-group" class="text-base font-semibold text-foreground">{{ __('docs/todo.props.group_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['name', 'string', '\'default\'', __('docs/todo.props.group_name')],
                ['title', 'string | null', 'null', __('docs/todo.props.group_title')],
                ['count', 'int | string | null', 'null', __('docs/todo.props.group_count')],
                ['color', '\'default\' | \'blue\' | \'amber\' | \'emerald\' | \'purple\'', '\'default\'', __('docs/todo.props.group_color')],
                ['empty-text', 'string | null', 'null', __('docs/todo.props.group_empty_text')],
                ['lock', 'bool | null', 'null', __('docs/todo.props.group_lock')],
                ['locked', 'bool | null', 'null', __('docs/todo.props.group_locked')],
                ['quick-add', 'bool | null', 'null', __('docs/todo.props.group_quick_add')],
                ['quick-add-text', 'string | null', 'null', __('docs/todo.props.group_quick_add_text')],
                ['max', 'int | null', 'null', __('docs/todo.props.group_max')],
                ['wip-limit', 'int | null', 'null', __('docs/todo.props.group_wip_limit')],
                ['wip', 'int | null', 'null', __('docs/todo.props.group_wip')],
                ['collapsible', 'bool', 'false', __('docs/todo.props.group_collapsible')],
                ['collapsed', 'bool', 'false', __('docs/todo.props.group_collapsed')],
                ['scrollable', 'bool', 'true', __('docs/todo.props.group_scrollable')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-todo-item" class="text-base font-semibold text-foreground">{{ __('docs/todo.props.item_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['id', 'string | int | null', 'auto', __('docs/todo.props.item_id')],
                ['title', 'string | null', 'null', __('docs/todo.props.item_title')],
                ['description', 'string | null', 'null', __('docs/todo.props.item_description')],
                ['completed', 'bool', 'false', __('docs/todo.props.item_completed')],
                ['checkbox', 'bool | null', 'null', __('docs/todo.props.item_checkbox')],
                ['checkable', 'bool | null', 'null', __('docs/todo.props.item_checkable')],
                ['group', 'string | null', 'null', __('docs/todo.props.item_group')],
                ['order', 'int | null', 'null', __('docs/todo.props.item_order')],
                ['reorderable', 'bool', 'true', __('docs/todo.props.item_reorderable')],
                ['deletable', 'bool', 'true', __('docs/todo.props.item_deletable')],
                ['badge', 'string | null', 'null', __('docs/todo.props.item_badge')],
                ['badge-variant', '\'default\' | \'primary\' | \'warning\' | \'destructive\' | \'secondary\'', '\'default\'', __('docs/todo.props.item_badge_variant')],
                ['labels', 'array | null', 'null', __('docs/todo.props.item_labels')],
                ['tags', 'array | string | null', 'null', __('docs/todo.props.item_tags')],
                ['subtasks', 'array | null', 'null', __('docs/todo.props.item_subtasks')],
                ['due-date', 'string | null', 'null', __('docs/todo.props.item_due_date')],
                ['assignee', 'array | null', 'null', __('docs/todo.props.item_assignee')],
                ['assignees', 'array | null', 'null', __('docs/todo.props.item_assignees')],
                ['variant', '\'default\' | \'card\' | \'flat\' | \'outline\'', '\'default\'', __('docs/todo.props.item_variant')],
                ['nav-buttons', 'bool | null', 'null', __('docs/todo.props.item_nav_buttons')],
                ['wire-update', 'string | null', 'null', __('docs/todo.props.item_wire_update')],
                ['update-url', 'string | null', 'null', __('docs/todo.props.item_update_url')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-todo-header" class="text-base font-semibold text-foreground">{{ __('docs/todo.props.header_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['as', 'string', '\'div\'', __('docs/todo.props.header_as')],
                ['lock', 'bool | null', 'null', __('docs/todo.props.header_lock')],
                ['locked', 'bool | null', 'null', __('docs/todo.props.header_locked')],
                ['lockable', 'bool | null', 'null', __('docs/todo.props.header_lockable')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-todo-title" class="text-base font-semibold text-foreground">{{ __('docs/todo.props.title_comp_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['as', '\'div\' | \'h3\' | \'h4\' | \'span\'', '\'div\'', __('docs/todo.props.title_as')],
                ['editable', 'bool | null', 'null', __('docs/todo.props.title_editable')],
                ['class', 'string | null', 'null', __('docs/todo.props.title_class')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-todo-description" class="text-base font-semibold text-foreground">{{ __('docs/todo.props.desc_comp_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['as', '\'p\' | \'span\' | \'div\'', '\'p\'', __('docs/todo.props.description_as')],
                ['editable', 'bool | null', 'null', __('docs/todo.props.description_editable')],
                ['class', 'string | null', 'null', __('docs/todo.props.description_class')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-todo-content" class="text-base font-semibold text-foreground">{{ __('docs/todo.props.content_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['class', 'string | null', 'null', __('docs/todo.props.content_class')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-todo-subitem" class="text-base font-semibold text-foreground">{{ __('docs/todo.props.subitem_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['total', 'int | null', 'null', __('docs/todo.props.subitem_total')],
                ['completed', 'int', '0', __('docs/todo.props.subitem_completed')],
                ['progress', 'bool', 'true', __('docs/todo.props.subitem_progress')],
                ['percentage', 'bool', 'true', __('docs/todo.props.subitem_percentage')],
                ['color', 'string', '\'primary\'', __('docs/todo.props.subitem_color')],
                ['title', 'string | null', 'localized', __('docs/todo.props.subitem_title')],
                ['class', 'string | null', 'null', __('docs/todo.props.subitem_class')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-todo-footer" class="text-base font-semibold text-foreground">{{ __('docs/todo.props.footer_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['class', 'string | null', 'null', __('docs/todo.props.footer_class')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-todo-subtask" class="text-base font-semibold text-foreground">{{ __('docs/todo.props.subtask_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['id', 'string | int | null', 'auto', __('docs/todo.props.subtask_id')],
                ['title', 'string', '\'\'', __('docs/todo.props.subtask_title')],
                ['completed', 'bool', 'false', __('docs/todo.props.subtask_completed')],
                ['disabled', 'bool', 'false', __('docs/todo.props.subtask_disabled')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-todo-input" class="text-base font-semibold text-foreground">{{ __('docs/todo.props.input_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['placeholder', 'string | null', 'localized', __('docs/todo.props.input_placeholder')],
                ['group', 'string | null', 'null', __('docs/todo.props.input_group')],
                ['buttonText', 'string | null', 'localized', __('docs/todo.props.input_button_text')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-todo-empty" class="text-base font-semibold text-foreground">{{ __('docs/todo.props.empty_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['title', 'string | null', 'localized', __('docs/todo.props.empty_title')],
                ['description', 'string | null', 'localized', __('docs/todo.props.empty_description')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-todo-slots" class="text-base font-semibold text-foreground">{{ __('docs/todo.props.slots_title') }}</h3>
            <x-docs.ui.props-table mode="slots" :items="[
                ['default', __('docs/todo.props.slot_default')],
                ['content (item)', __('docs/todo.props.slot_content')],
                ['actions (item)', __('docs/todo.props.slot_actions')],
                ['header-actions (item)', __('docs/todo.props.slot_header_actions')],
                ['icon (empty)', __('docs/todo.props.slot_empty_icon')],
            ]" />
        </div>
    </div>
</x-docs.ui.section>
