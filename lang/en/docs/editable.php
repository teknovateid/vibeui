<?php

return [
    'badge' => 'Component',
    'group' => 'Form & Input',
    'title' => 'Editable',
    'description' => 'Zero-idle-DOM inline editing built for dense tables, DataTables, cards, Livewire 3, `vibe:form` AJAX REST APIs & Laravel Controllers, and nested Vibe UI input components.',
    'demo_saved_field' => ':field updated to ":value"',
    'api_saved' => 'Saved ":value" via PATCH API.',
    'api_item_saved' => 'Item #:id updated to ":value".',
    'api_campaign_saved' => 'Record #:id saved successfully via vibe:form.',
    'datatable_saved' => 'Row #:id (:field) updated to ":value".',

    'hero_preview' => [
        'title' => 'Featured Editable Preview',
        'label' => 'Project Title',
        'value' => 'Vibe UI Design System',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Publish `<vibe:editable>` and its companion client runtime into your application via the Artisan CLI.',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Render `<vibe:editable>` inline or inside `<vibe:form>` with keyboard-first submit (`Enter`), `Esc` cancel, and blur auto-save.',
        'blade_title' => 'Basic Editable',
    ],

    'basic' => [
        'title' => 'Basic Usage, Buttonless Default & Placeholder',
        'desc' => 'Click any `<vibe:editable>` trigger to edit inline. By default (`actions=false`), edits submit cleanly with `Enter` or blur and exit on `Esc`; pass `:actions="true"` to show Check & X buttons, or use `placeholder` / `empty-text` for empty states.',
        'preview' => 'Buttonless Default, Optional Check/X Buttons & Placeholder',
        'without_buttons' => 'Default: Keyboard & Blur (No Buttons)',
        'with_buttons' => 'Optional: With Check & X Buttons (:actions="true")',
    ],

    'variants' => [
        'title' => 'Variants, Sizes & Trigger Modes',
        'desc' => 'Choose `ghost`, `outline`, `underline`, or `flush` across `xs`–`xl` scales, configure `trigger` (`click`, `dblclick`, or `button`), add your own icon independently via `<x-slot:icon>` (and control hover visibility via `show-edit-icon`), or set `block` for full width.',
        'preview' => 'Variants, Sizes & Triggers',
        'variants_heading' => 'Variants & Full Width',
        'sizes_heading' => 'Sizes (xs–xl)',
        'triggers_heading' => 'Triggers & Custom Icon',
    ],

    'labels_slots' => [
        'title' => 'Labels, Prefix/Suffix, Custom Display Slot & States',
        'desc' => 'Attach form labels and helper text via `label`, `description`, and `required`. Customize read mode with `<x-slot:display>`, `<x-slot:prefix>`, and `<x-slot:suffix>`, or lock interaction with `disabled` / `readonly`.',
        'preview' => 'Labels, Display Slots, Prefix/Suffix & Locked States',
    ],

    'types' => [
        'title' => 'Vibe Field Types (Select, Date-Time & Textarea)',
        'desc' => 'By default, `type="select"`, `type="date|datetime|time"`, and `type="textarea"` automatically mount `<vibe:select>`, `<vibe:date-time>`, and `<vibe:textarea>` lazily on click (pass `:native="true"` for raw browser controls). `textarea` submits on `Enter` (IME-safe) and inserts a new line on `Shift+Enter`.',
        'preview' => 'Built-in Vibe Field Types',
    ],

    'keyboard_errors' => [
        'title' => 'Keyboard Shortcuts, Blur Rules & Validation Errors',
        'desc' => 'Understand built-in keyboard bindings, auto-save timing (`saveOnBlur`, `saveOnChange`), and how `422` validation errors returned by `<vibe:form>` or Livewire attach inline to the active field.',
        'shortcuts_title' => 'Keyboard & Focus Reference',
        'shortcuts' => [
            ['Enter', 'Commit edit on inputs and textarea (when `submitOnEnter=true`). Ignored during IME composition or open child popups.'],
            ['Shift + Enter', 'Insert a newline inside textarea without submitting.'],
            ['Ctrl / Cmd + Enter', 'Force-commit textarea edits even when `:submit-on-enter="false"`.'],
            ['Esc', 'Cancel edit mode, restore original text, and return focus to trigger (even when focus left the input).'],
            ['Blur / Outside Click', 'Auto-saves changes by default (`actions=false`); cancels quietly if value is unchanged.'],
        ],
    ],

    'livewire' => [
        'title' => 'Livewire 3 Integration (Card & Table)',
        'desc' => 'Use direct `wire:model` binding or table-friendly `wire-save` + `:wire-params`. Laravel validation errors automatically keep edit mode open and display inline.',
        'preview' => 'Interactive Livewire Card & Table',
        'card_title' => 'Project Title (wire:model)',
        'card_summary' => 'Summary (wire:model)',
        'card_status' => 'Status',
        'card_due_date' => 'Due Date',
        'table_heading' => 'Table Row Inline Edit (wireSave + :wireParams)',
    ],

    'api' => [
        'title' => 'Hybrid REST API Mode: vibe:form & url Shorthand',
        'desc' => 'Use a hybrid approach: wrap forms and cards in `<vibe:form>` for multi-field updates, custom `headers` / `beforeRequest`, `423` confirm password, and callbacks—or pass a lightweight `url` (default `PATCH`) directly for concise 1-line table cells.',
        'preview' => 'Hybrid REST API: vibe:form Wrapper + Compact url Shorthand',
    ],

    'backend_controller' => [
        'title' => 'Backend Guide: Controller, Routes, Livewire & DataTable',
        'desc' => 'Complete backend implementation powering this page: Laravel `EditableController` (handling single or multi-field `<vibe:form>` payloads), route definitions, `DemoEditable` Livewire component, `DemoEditableTable`, and JSON contract.',
        'tab_controller' => 'EditableController',
        'tab_routes' => 'Routes (web.php)',
        'tab_livewire' => 'Livewire Component',
        'tab_datatable' => 'DataTable Component',
        'controller_title' => 'app/Http/Controllers/EditableController.php',
        'controller_desc' => 'Validates incoming `<vibe:form>` PATCH fields with Laravel `$request->validate()` (returning HTTP `422` JSON automatically) and returns formatted `displays` per field.',
        'routes_title' => 'Route Definitions',
        'routes_desc' => 'Register GET page rendering and `PATCH` API endpoints for profile and row/item updates.',
        'livewire_title' => 'app/Livewire/DemoEditable.php',
        'livewire_desc' => 'Supports both direct `wire:model` properties with `updated*()` hooks and parameterized `wire-save="updateMember"` row actions.',
        'datatable_title' => 'app/Livewire/DemoEditableTable.php',
        'datatable_desc' => 'Extends `VibeDataTableComponent` using dedicated `EditableColumn::make(...)` (no manual `format()` / `label()` / `Blade::render()` boilerplate required) for `Name`, `Email`, and `Role` (`<vibe:select>`) cells.',
        'contract_title' => 'vibe:form JSON Request & Response Contract',
        'contract_desc' => 'How enclosing `<vibe:form>` sends field data and updates `<vibe:editable>`:',
        'contract_headers' => ['Direction / Status', 'Payload / JSON Structure', 'Behavior in UI'],
        'contract_rows' => [
            ['Form Submit (PATCH)', 'FormData(form) with @csrf & _method=PATCH', 'Handled by `<vibe:form>` with CSRF, `headers`, `params`, `credentials`, `beforeRequest`, and `423` confirmPassword.'],
            ['200 OK (Single / Multi)', '{ "success": true, "display": "...", "displays": { "price": "Rp 450.000" } }', 'Updates committed value and formatted display text from `data.displays[name]` or `data.display` / `data.label`.'],
            ['422 Validation Error', '{ "message": "...", "errors": { "<errorName|name>": ["..."] } }', 'Matches error field to each `<vibe:editable>` and shows inline alert message right below the field.'],
        ],
    ],

    'widgets' => [
        'title' => 'Full Vibe Component Support (Select, Date-Time & Currency)',
        'desc' => 'Place `<vibe:select>`, `<vibe:date-time>`, `<vibe:input.currency>`, or `<vibe:switch>` inside `<x-slot:editor>`. Child widgets sit inside an inert `<template>` until clicked and mount lazily for the active cell only.',
        'preview' => 'Slotted Vibe Select, Date-Time, Currency & Textarea',
    ],

    'card_demo' => [
        'title' => 'Card Demo (REST API)',
        'desc' => 'Use `<vibe:editable>` inside `<vibe:card>` for profile headers, budgets, dates, and campaign summaries backed by `EditableController@updateItem`.',
        'preview' => 'Editable Campaign Card',
        'card_heading' => 'Click any value below to edit inline',
    ],

    'table_demo' => [
        'title' => 'Table Demo (Compact url Shorthand)',
        'desc' => 'Inside dense `<vibe:table>` rows, pass `:url` directly with `variant="flush"` and `saved-toast` to keep cells clean 1-liners without repeating `<vibe:form>` on every row.',
        'preview' => 'Editable Data Table (1-Line Cell Syntax)',
    ],

    'datatable_guide' => [
        'title' => 'Live Interactive DataTable Demo (DemoEditableTable)',
        'desc' => 'Live `DemoEditableTable` combining search, sorting, and pagination with buttonless `<vibe:editable>` cells (`actions=false`): press `Enter` or blur to save, and `Esc` to cancel. Switch to the Code tab below to copy both the Blade tag and the complete `DemoEditableTable` Livewire class.',
        'preview' => 'Live Interactive Editable DataTable',
    ],

    'local_form' => [
        'title' => 'Batch Form Submit & Local Hidden-Input Sync (vibe:form with Submit Button)',
        'desc' => 'When `<vibe:form>` contains a `<vibe:button type="submit">` (or `:auto-submit="false"`), edits stage cleanly into hidden inputs for batch submission with full `save-to-storage` support and automatic `422` field error mapping.',
        'preview' => 'Batch Form Submit with Editable Fields',
        'submit_btn' => 'Save Batch Form',
        'default_value' => 'Edit locally, submit with button',
    ],

    'events_api' => [
        'title' => 'DOM Events & Programmatic JavaScript API',
        'desc' => 'Listen to lifecycle events (`vibe:editable:edit`, `save`, `saved`, `cancel`, `error`) or control active edit sessions programmatically via `window.VibeEditable`.',
        'preview' => 'Interactive Event Monitor & Programmatic Triggers',
        'last_event' => 'Last Dispatched Event',
        'waiting' => 'Waiting for interaction...',
        'btn_open' => 'open()',
        'btn_save' => 'save()',
        'btn_cancel' => 'cancel()',
    ],

    'props' => [
        'title' => 'API Reference',
        'desc' => 'Complete props, Blade slots, DOM lifecycle events, and `window.VibeEditable` methods for `<vibe:editable>`: use compact `url` / `method` for single cells, wrap in `<vibe:form>` for multi-field or custom HTTP config, or bind directly via Livewire.',
        'core_title' => 'Core, Value & Appearance Props (`<vibe:editable>`)',
        'behavior_title' => 'Interaction, Keyboard & Validation Props (`<vibe:editable>`)',
        'backend_title' => 'Hybrid REST Shorthand, Livewire & Template Props (`<vibe:editable>`)',
        'slots_title' => 'Slots (`<vibe:editable>`)',
        'events_title' => 'Events (`<vibe:editable>`)',
        'methods_title' => 'JavaScript API (`window.VibeEditable`)',
        'method_headers' => ['Method', 'Signature', 'Description'],
        'columns' => [
            'prop' => 'Prop',
            'type' => 'Type',
            'default' => 'Default',
            'desc' => 'Description',
        ],
    ],

    'props_items' => [
        'id' => 'Unique element ID on the host wrapper (auto-generated if omitted).',
        'name' => 'Form field name synced to hidden input, `<vibe:form>` FormData, and validation error matching.',
        'value' => 'Initial committed value (string, number, or array/object for multi-value widgets).',
        'displayValue' => 'Formatted label displayed at rest (e.g., formatted currency or status label).',
        'type' => 'Built-in editor type rendered lazily on activation (`select`, `date`, `datetime`, `time`, `textarea` mount Vibe components by default).',
        'options' => 'Select options passed as a key-value associative array or list of `[value, label]` items.',
        'searchable' => 'Enable search input when `type="select"` mounts `<vibe:select>`.',
        'clearable' => 'Allow clearing selection on `type="select"` or date/time types.',
        'native' => 'Use raw browser `<select>`, date input, or `<textarea>` instead of Vibe widgets.',
        'label' => 'Optional field label rendered above the editable trigger.',
        'description' => 'Helper text rendered beneath the label and linked via `aria-describedby`.',
        'placeholder' => 'Placeholder shown inside the editor and as fallback text when empty.',
        'emptyText' => 'Custom empty-state text shown when display value is blank.',
        'variant' => 'Idle appearance: `ghost`, `outline`, `underline`, or `flush`.',
        'size' => 'Proportional size scale from `xs` to `xl`.',
        'trigger' => 'Activation method: `click`, `dblclick`, or dedicated edit `button`.',
        'icon' => 'Optional custom trigger icon provided manually via prop or `<x-slot:icon>` (none rendered by default).',
        'showEditIcon' => 'Controls visibility of your custom `<x-slot:icon>`: `true`, `\'hover\'`, or `false`.',
        'block' => 'Expand trigger and editor to full container width.',
        'wrapperClass' => 'Additional CSS classes merged onto the outer host `<span>`.',
        'actions' => 'Show explicit Check (Save) and X (Cancel) buttons (opt-in; default `false` uses `Enter` / `Esc` / blur).',
        'actionLayout' => 'Button placement when `actions=true`: `auto`, `inline`, or `below`.',
        'editLabel' => 'Fallback button text when `trigger="button"` and no custom `<x-slot:icon>` is supplied.',
        'saveLabel' => 'Accessible `aria-label` and tooltip text for the Save button.',
        'cancelLabel' => 'Accessible `aria-label` and tooltip text for the Cancel button.',
        'saveOnBlur' => 'Commit edits automatically on blur (`\'auto\'` resolves `true` when `actions=false` and `false` when `:actions="true"`).',
        'saveOnChange' => 'Auto-commit when select or date selection changes (`\'auto\'` resolves `true` when `actions=false` for select/date types).',
        'submitOnEnter' => 'For `textarea`: `Enter` commits while `Shift+Enter` inserts a new line (`Ctrl`/`Cmd+Enter` always commits).',
        'autoResize' => 'Automatically grow textarea height as the user types.',
        'rows' => 'Initial row count for built-in textarea editor.',
        'disabled' => 'Disable interactive editing and apply disabled styling.',
        'readonly' => 'Display value cleanly in read mode while preventing edits.',
        'required' => 'Mark the underlying form field as required for HTML5 constraint validation.',
        'error' => 'Explicit error message string or boolean error state indicator.',
        'errorName' => 'Validation error bag key override used to match Laravel or Livewire errors when different from `name`.',
        'savedToast' => 'Optional client-side toast on commit (`true` for default message or custom message string; for REST forms prefer `<vibe:form on-success="...">`).',
        'url' => 'Optional shorthand `PATCH`/AJAX URL for standalone single-field cells (also honors global `$vibe.configureApi`; use `<vibe:form>` for full HTTP/multi-field config).',
        'method' => 'HTTP verb used when `url` shorthand is provided.',
        'wireSave' => 'Livewire method name called with `(...wireParams, newValue)`.',
        'wireParams' => 'Positional parameters prepended before `newValue` in Livewire `wireSave` calls (array or JSON string).',
        'template' => 'DOM ID of a shared external `<template>` element (with optional `data-vibe-options`) reused across dense table rows so editors are not duplicated per cell.',
    ],

    'slots_items' => [
        'display' => 'Custom Blade markup rendered in read mode inside trigger (e.g., `<vibe:badge>`, `<vibe:avatar>`, formatted price).',
        'editor' => 'Custom input component placed inside an inert `<template>` and lazily hydrated on edit (e.g., `<vibe:select>`, `<vibe:date-time>`, `<vibe:input.currency>`).',
        'icon' => 'Optional developer-supplied icon rendered on the trigger (or inside the edit button when `trigger="button"`); no built-in icon is rendered by default.',
        'prefix' => 'Leading icon or label rendered before the display text.',
        'suffix' => 'Trailing badge, unit, or adornment rendered after the display text.',
    ],

    'events_items' => [
        'edit' => 'Fired when an instance enters edit mode.',
        'save' => 'Cancelable event fired right before committing; call `event.preventDefault()` to abort.',
        'saved' => 'Fired after save succeeds (also dispatches legacy `editable-saved` alias).',
        'cancel' => 'Fired when user presses `Esc` or clicks Cancel.',
        'error' => 'Fired on validation or network error (also dispatches legacy `editable-error` alias).',
    ],

    'methods_items' => [
        'open' => 'Programmatically open edit mode for a host element (closes any other active session).',
        'save' => 'Validate and commit the current or specified edit session.',
        'cancel' => 'Exit active or specified edit session and restore initial display.',
        'getActiveSession' => 'Returns the currently active edit session object or `null`.',
        'syncWireModels' => 'Resync idle `wire:model` host values after Livewire DOM updates.',
        'destroy' => 'Clean up any currently active edit session (useful on SPA teardown).',
    ],
];
