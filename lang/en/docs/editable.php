<?php

return [
    'badge' => 'Ultra-Light Inline Editor',
    'group' => 'Forms & Inputs',
    'title' => 'Editable',
    'description' => 'Zero-idle-DOM inline editing built for dense tables, DataTables, cards, Livewire 3, vibe:form AJAX REST APIs & Laravel Controllers, and nested Vibe UI input components.',
    'demo_saved_field' => ':field updated to ":value"',
    'api_saved' => 'Saved ":value" via PATCH API.',
    'api_item_saved' => 'Item #:id updated to ":value".',
    'api_campaign_saved' => 'Record #:id saved successfully via vibe:form.',
    'datatable_saved' => 'Row #:id (:field) updated to ":value".',

    'basic' => [
        'title' => 'Basic Usage, Buttonless Default & Placeholder',
        'desc' => 'Click any <code class="font-mono text-xs text-foreground">&lt;vibe:editable&gt;</code> trigger to edit inline. By default (<code class="font-mono text-xs text-foreground">actions=false</code>), edits submit cleanly with <code class="font-mono text-xs text-foreground">Enter</code> or blur and exit on <code class="font-mono text-xs text-foreground">Esc</code>; pass <code class="font-mono text-xs text-foreground">:actions="true"</code> to show Check &amp; X buttons, or use <code class="font-mono text-xs text-foreground">placeholder</code>/<code class="font-mono text-xs text-foreground">empty-text</code> for empty states.',
        'preview' => 'Buttonless Default, Optional Check/X Buttons & Placeholder',
        'without_buttons' => 'Default: Keyboard & Blur (No Buttons)',
        'with_buttons' => 'Optional: With Check & X Buttons (:actions="true")',
    ],

    'variants' => [
        'title' => 'Variants, Sizes & Trigger Modes',
        'desc' => 'Choose <code class="font-mono text-xs text-foreground">ghost</code>, <code class="font-mono text-xs text-foreground">outline</code>, <code class="font-mono text-xs text-foreground">underline</code>, or <code class="font-mono text-xs text-foreground">flush</code> across <code class="font-mono text-xs text-foreground">xs</code>–<code class="font-mono text-xs text-foreground">xl</code> scales, configure <code class="font-mono text-xs text-foreground">trigger</code> (<code class="font-mono text-xs text-foreground">click</code>, <code class="font-mono text-xs text-foreground">dblclick</code>, or <code class="font-mono text-xs text-foreground">button</code>), add your own icon independently via <code class="font-mono text-xs text-foreground">&lt;x-slot:icon&gt;</code> (and control hover visibility via <code class="font-mono text-xs text-foreground">show-edit-icon</code>), or set <code class="font-mono text-xs text-foreground">block</code> for full width.',
        'preview' => 'Variants, Sizes & Triggers',
    ],

    'labels_slots' => [
        'title' => 'Labels, Prefix/Suffix, Custom Display Slot & States',
        'desc' => 'Attach form labels and helper text via <code class="font-mono text-xs text-foreground">label</code>, <code class="font-mono text-xs text-foreground">description</code>, and <code class="font-mono text-xs text-foreground">required</code>. Customize read mode with <code class="font-mono text-xs text-foreground">&lt;x-slot:display&gt;</code>, <code class="font-mono text-xs text-foreground">&lt;x-slot:prefix&gt;</code>, and <code class="font-mono text-xs text-foreground">&lt;x-slot:suffix&gt;</code>, or lock interaction with <code class="font-mono text-xs text-foreground">disabled</code> / <code class="font-mono text-xs text-foreground">readonly</code>.',
        'preview' => 'Labels, Display Slots, Prefix/Suffix & Locked States',
    ],

    'types' => [
        'title' => 'Vibe Field Types (Select, Date-Time & Textarea)',
        'desc' => 'By default, <code class="font-mono text-xs text-foreground">type="select"</code>, <code class="font-mono text-xs text-foreground">type="date|datetime|time"</code>, and <code class="font-mono text-xs text-foreground">type="textarea"</code> automatically mount <code class="font-mono text-xs text-foreground">&lt;vibe:select&gt;</code>, <code class="font-mono text-xs text-foreground">&lt;vibe:date-time&gt;</code>, and <code class="font-mono text-xs text-foreground">&lt;vibe:textarea&gt;</code> lazily on click (pass <code class="font-mono text-xs text-foreground">:native="true"</code> for raw browser controls). <code class="font-mono text-xs text-foreground">textarea</code> submits on <code class="font-mono text-xs text-foreground">Enter</code> (IME-safe) and inserts a new line on <code class="font-mono text-xs text-foreground">Shift+Enter</code>.',
        'preview' => 'Built-in Vibe Field Types',
    ],

    'keyboard_errors' => [
        'title' => 'Keyboard Shortcuts, Blur Rules & Validation Errors',
        'desc' => 'Understand built-in keyboard bindings, auto-save timing (<code class="font-mono text-xs text-foreground">saveOnBlur</code>, <code class="font-mono text-xs text-foreground">saveOnChange</code>), and how <code class="font-mono text-xs text-foreground">422</code> validation errors returned by <code class="font-mono text-xs text-foreground">&lt;vibe:form&gt;</code> or Livewire attach inline to the active field.',
        'shortcuts_title' => 'Keyboard & Focus Reference',
        'shortcuts' => [
            ['Enter', 'Commit edit on inputs and textarea (when submitOnEnter=true). Ignored during IME composition or open child popups.'],
            ['Shift + Enter', 'Insert a newline inside textarea without submitting.'],
            ['Ctrl / Cmd + Enter', 'Force-commit textarea edits even when :submit-on-enter="false".'],
            ['Esc', 'Cancel edit mode, restore original text, and return focus to trigger (even when focus left the input).'],
            ['Blur / Outside Click', 'Auto-saves changes by default (actions=false); cancels quietly if value is unchanged.'],
        ],
    ],

    'livewire' => [
        'title' => 'Livewire 3 Integration (Card & Table)',
        'desc' => 'Use direct <code class="font-mono text-xs text-foreground">wire:model</code> binding or table-friendly <code class="font-mono text-xs text-foreground">wire-save</code> + <code class="font-mono text-xs text-foreground">:wire-params</code>. Laravel validation errors automatically keep edit mode open and display inline.',
        'preview' => 'Interactive Livewire Card & Table',
    ],

    'api' => [
        'title' => 'Hybrid REST API: vibe:form & url Shorthand',
        'desc' => 'Use a hybrid approach: wrap forms and cards in <code class="font-mono text-xs text-foreground">&lt;vibe:form&gt;</code> for multi-field updates, custom <code class="font-mono text-xs text-foreground">headers</code>/<code class="font-mono text-xs text-foreground">beforeRequest</code>, <code class="font-mono text-xs text-foreground">423</code> confirm password, and callbacks—or pass a lightweight <code class="font-mono text-xs text-foreground">url</code> (default <code class="font-mono text-xs text-foreground">PATCH</code>) directly for concise 1-line table cells.',
        'preview' => 'Hybrid REST API: vibe:form Wrapper + Compact url Shorthand',
    ],

    'backend_controller' => [
        'title' => 'Backend Guide: Controller, Routes, Livewire & DataTable',
        'desc' => 'Complete backend implementations backing the live demos on this page: Laravel <code class="font-mono text-xs text-foreground">EditableController</code> (supporting both single-field &amp; multi-field <code class="font-mono text-xs text-foreground">&lt;vibe:form&gt;</code> PATCH payloads), routes, Livewire component <code class="font-mono text-xs text-foreground">DemoEditable</code>, DataTable class <code class="font-mono text-xs text-foreground">DemoEditableTable</code>, plus the JSON contract.',
        'tab_controller' => 'EditableController',
        'tab_routes' => 'Routes (web.php)',
        'tab_livewire' => 'Livewire Component',
        'tab_datatable' => 'DataTable Component',
        'controller_title' => 'app/Http/Controllers/EditableController.php',
        'controller_desc' => 'Validates incoming <code class="font-mono text-xs text-foreground">&lt;vibe:form&gt;</code> PATCH fields with Laravel <code class="font-mono text-xs text-foreground">$request->validate()</code> (returning HTTP <code class="font-mono text-xs text-foreground">422</code> JSON automatically) and returns formatted <code class="font-mono text-xs text-foreground">displays</code> per field.',
        'routes_title' => 'Route Definitions',
        'routes_desc' => 'Register GET page rendering and <code class="font-mono text-xs text-foreground">PATCH</code> API endpoints for profile and row/item updates.',
        'livewire_title' => 'app/Livewire/DemoEditable.php',
        'livewire_desc' => 'Supports both direct <code class="font-mono text-xs text-foreground">wire:model</code> properties with <code class="font-mono text-xs text-foreground">updated*()</code> hooks and parameterized <code class="font-mono text-xs text-foreground">wire-save="updateMember"</code> row actions.',
        'datatable_title' => 'app/Livewire/DemoEditableTable.php',
        'datatable_desc' => 'Extends <code class="font-mono text-xs text-foreground">VibeDataTableComponent</code> using dedicated <code class="font-mono text-xs text-foreground">EditableColumn::make(...)</code> (no manual <code class="font-mono text-xs text-foreground">format()</code>/<code class="font-mono text-xs text-foreground">label()</code>/<code class="font-mono text-xs text-foreground">Blade::render()</code> boilerplate required) for <code class="font-mono text-xs text-foreground">Name</code>, <code class="font-mono text-xs text-foreground">Email</code>, and <code class="font-mono text-xs text-foreground">Role</code> (<code class="font-mono text-xs text-foreground">&lt;vibe:select&gt;</code>) cells.',
        'contract_title' => 'vibe:form JSON Request & Response Contract',
        'contract_desc' => 'How enclosing <code class="font-mono text-xs text-foreground">&lt;vibe:form&gt;</code> sends field data and updates <code class="font-mono text-xs text-foreground">&lt;vibe:editable&gt;</code>:',
        'contract_headers' => ['Direction / Status', 'Payload / JSON Structure', 'Behavior in UI'],
        'contract_rows' => [
            ['Form Submit (PATCH)', 'FormData(form) with @csrf & _method=PATCH', 'Handled by <vibe:form> with CSRF, headers, params, credentials, beforeRequest, and 423 confirmPassword.'],
            ['200 OK (Single / Multi)', '{ "success": true, "display": "...", "displays": { "price": "Rp 450.000" } }', 'Updates committed value & formatted display text from data.displays[name] or data.display/data.label.'],
            ['422 Validation Error', '{ "message": "...", "errors": { "<errorName|name>": ["..."] } }', 'Matches error field to each <vibe:editable> and shows inline alert message right below the field.'],
        ],
    ],

    'widgets' => [
        'title' => 'Full Vibe Component Support (Select, Date-Time & Currency)',
        'desc' => 'Place <code class="font-mono text-xs text-foreground">&lt;vibe:select&gt;</code>, <code class="font-mono text-xs text-foreground">&lt;vibe:date-time&gt;</code>, <code class="font-mono text-xs text-foreground">&lt;vibe:input.currency&gt;</code>, or <code class="font-mono text-xs text-foreground">&lt;vibe:switch&gt;</code> inside <code class="font-mono text-xs text-foreground">&lt;x-slot:editor&gt;</code>. Child widgets sit inside an inert <code class="font-mono text-xs text-foreground">&lt;template&gt;</code> until clicked and mount lazily for the active cell only.',
        'preview' => 'Slotted Vibe Select, Date-Time, Currency & Textarea',
    ],

    'card_demo' => [
        'title' => 'Card Demo (REST API)',
        'desc' => 'Use <code class="font-mono text-xs text-foreground">&lt;vibe:editable&gt;</code> inside <code class="font-mono text-xs text-foreground">&lt;vibe:card&gt;</code> for profile headers, budgets, dates, and campaign summaries backed by <code class="font-mono text-xs text-foreground">EditableController@updateItem</code>.',
        'preview' => 'Editable Campaign Card',
        'card_heading' => 'Click any value below to edit inline',
    ],

    'table_demo' => [
        'title' => 'Table Demo (Compact url Shorthand)',
        'desc' => 'Inside dense <code class="font-mono text-xs text-foreground">&lt;vibe:table&gt;</code> rows, pass <code class="font-mono text-xs text-foreground">:url</code> directly with <code class="font-mono text-xs text-foreground">variant="flush"</code> and <code class="font-mono text-xs text-foreground">saved-toast</code> to keep cells clean 1-liners without repeating <code class="font-mono text-xs text-foreground">&lt;vibe:form&gt;</code> wrappers.',
        'preview' => 'Editable Project Tasks Table (1-Line Cell Syntax)',
    ],

    'datatable_guide' => [
        'title' => 'DataTable Live Demo (DemoEditableTable)',
        'desc' => 'Dedicated <code class="font-mono text-xs text-foreground">DemoEditableTable</code> combining search, sorting, and pagination with buttonless (<code class="font-mono text-xs text-foreground">actions=false</code>) <code class="font-mono text-xs text-foreground">&lt;vibe:editable&gt;</code> cells: press <code class="font-mono text-xs text-foreground">Enter</code> or blur to submit, and <code class="font-mono text-xs text-foreground">Esc</code> to exit. Open the Code tab below to copy both the Blade call and the full Livewire <code class="font-mono text-xs text-foreground">DemoEditableTable</code> class.',
        'preview' => 'Interactive Editable DataTable (Buttonless)',
    ],

    'local_form' => [
        'title' => 'Batch Submit Form & Standalone Sync (vibe:form with Submit Button)',
        'desc' => 'When <code class="font-mono text-xs text-foreground">&lt;vibe:form&gt;</code> includes an explicit <code class="font-mono text-xs text-foreground">&lt;vibe:button type="submit"&gt;</code> (or sets <code class="font-mono text-xs text-foreground">:auto-submit="false"</code>), edits update the hidden input locally so the entire form submits together in one request—complete with <code class="font-mono text-xs text-foreground">save-to-storage</code> and <code class="font-mono text-xs text-foreground">422</code> field error mapping.',
        'preview' => 'Batch Submit inside vibe:form + Local Hidden Input Sync',
    ],

    'events_api' => [
        'title' => 'DOM Events & Programmatic JavaScript API',
        'desc' => 'Listen to lifecycle events (<code class="font-mono text-xs text-foreground">vibe:editable:edit</code>, <code class="font-mono text-xs text-foreground">save</code>, <code class="font-mono text-xs text-foreground">saved</code>, <code class="font-mono text-xs text-foreground">cancel</code>, <code class="font-mono text-xs text-foreground">error</code>) or drive edit sessions programmatically using <code class="font-mono text-xs text-foreground">window.VibeEditable</code>.',
        'preview' => 'Event Monitor & Programmatic Controls',
        'last_event' => 'Last Event',
        'waiting' => 'Waiting for interaction...',
        'btn_open' => 'open()',
        'btn_save' => 'save()',
        'btn_cancel' => 'cancel()',
    ],

    'props' => [
        'title' => 'Complete API Reference (Props, Slots, Events & JS Methods)',
        'desc' => 'Minimal props for <code class="font-mono text-xs text-foreground">&lt;vibe:editable&gt;</code>: use compact <code class="font-mono text-xs text-foreground">url</code>/<code class="font-mono text-xs text-foreground">method</code> for single cells, wrap in <code class="font-mono text-xs text-foreground">&lt;vibe:form&gt;</code> for multi-field or custom HTTP config, or use Livewire bindings.',
        'core_title' => 'Core, Value & Appearance Props',
        'behavior_title' => 'Interaction, Keyboard & Validation Props',
        'backend_title' => 'Hybrid REST Shorthand & Livewire Props',
        'slots_title' => 'Available Blade Slots',
        'events_title' => 'Dispatched DOM Events',
        'methods_title' => 'JavaScript API (window.VibeEditable)',
        'method_headers' => ['Method', 'Signature', 'Description'],
        'columns' => [
            'prop' => 'Prop',
            'type' => 'Type',
            'default' => 'Default',
            'desc' => 'Description',
        ],
    ],

    'props_items' => [
        'id' => 'Unique element ID on the host wrapper (auto-generated if omitted)',
        'name' => 'Form field name synced to hidden input, <code>&lt;vibe:form&gt;</code> FormData, and validation error matching',
        'value' => 'Initial committed value (string, number, or array/object for multi-value widgets)',
        'displayValue' => 'Formatted label displayed at rest (e.g., formatted currency or status label)',
        'type' => 'Control type: text, email, url, tel, number, date, datetime, time, textarea, select',
        'options' => 'Select options as key-value array or list of [value, label] items',
        'searchable' => 'Enable search input when <code>type="select"</code> mounts <code>&lt;vibe:select&gt;</code>',
        'clearable' => 'Allow clearing selection on type="select" or date types',
        'native' => 'Use raw browser select/date/textarea instead of Vibe widgets',
        'label' => 'Optional field label rendered above the editable trigger',
        'description' => 'Helper text rendered beneath label and linked via aria-describedby',
        'placeholder' => 'Placeholder shown inside editor and as fallback text when empty',
        'emptyText' => 'Custom empty-state text shown when display value is blank',
        'variant' => "Idle appearance: 'ghost', 'outline', 'underline', or 'flush'",
        'size' => "Proportional scale from 'xs' to 'xl'",
        'trigger' => "Activation method: 'click', 'dblclick', or dedicated edit 'button'",
        'icon' => 'Optional custom trigger icon provided manually via <code>&lt;x-slot:icon&gt;</code> (none rendered by default)',
        'showEditIcon' => "Controls visibility of your custom <code>&lt;x-slot:icon&gt;</code>: true, 'hover', or false",
        'block' => 'Expand trigger and editor to full container width',
        'wrapperClass' => 'Additional CSS classes merged onto the outer host span',
        'actions' => 'Show explicit Check (Save) and X (Cancel) buttons (opt-in; default false uses Enter/Esc/blur)',
        'actionLayout' => "Button placement when actions=true: 'auto', 'inline', or 'below'",
        'editLabel' => 'Fallback button text when <code>trigger="button"</code> and no custom <code>&lt;x-slot:icon&gt;</code> is supplied',
        'saveLabel' => 'Accessible aria-label/tooltip for Check save button',
        'cancelLabel' => 'Accessible aria-label/tooltip for X cancel button',
        'saveOnBlur' => "Commit edits automatically on blur ('auto' resolves true when actions=false and false when :actions=\"true\")",
        'saveOnChange' => "Auto-commit when select/date selection changes ('auto' resolves true when actions=false for select/date types)",
        'submitOnEnter' => 'For textarea: Enter commits while Shift+Enter inserts a new line (Ctrl/Cmd+Enter always commits)',
        'autoResize' => 'Automatically grow textarea height as user types',
        'rows' => 'Initial row count for built-in textarea editor',
        'disabled_group' => 'Disable editing completely, lock editing (readonly), or mark HTML5 required constraint',
        'error_group' => 'Explicit error message and validation bag key override (errorName) for Laravel / Livewire errors',
        'savedToast' => 'Optional client-side toast on commit (useful for Livewire/local; for REST forms use <code>&lt;vibe:form on-success="..."&gt;</code>)',
        'url' => 'Optional shorthand PATCH/AJAX URL for standalone single-field cells (also supports global $vibe.configureApi; use &lt;vibe:form&gt; for full HTTP/multi-field config)',
        'method' => 'HTTP verb used when url shorthand is provided (default PATCH)',
        'wireSave' => 'Livewire method name called with (...wireParams, newValue)',
        'wireParams' => 'Positional parameters prepended before newValue in Livewire wireSave calls',
    ],

    'slots_items' => [
        'display' => 'Custom Blade markup rendered in read mode inside trigger (e.g., <code>&lt;vibe:badge&gt;</code>, <code>&lt;vibe:avatar&gt;</code>, formatted price).',
        'editor' => 'Custom input component placed inside an inert <code>&lt;template&gt;</code> and lazily hydrated on edit (e.g., <code>&lt;vibe:select&gt;</code>, <code>&lt;vibe:date-time&gt;</code>, <code>&lt;vibe:input.currency&gt;</code>).',
        'icon' => 'Optional developer-supplied icon rendered on the trigger (or inside the edit button when <code>trigger="button"</code>); no built-in icon is rendered by default.',
        'prefix' => 'Leading icon or label rendered before the display text.',
        'suffix' => 'Trailing badge, unit, or adornment rendered after the display text.',
    ],

    'events_items' => [
        'edit' => 'Fired when an instance enters edit mode.',
        'save' => 'Cancelable event fired right before committing; call event.preventDefault() to abort.',
        'saved' => 'Fired after save succeeds (also dispatches legacy editable-saved alias).',
        'cancel' => 'Fired when user presses Esc or clicks Cancel.',
        'error' => 'Fired on validation or network error (also dispatches legacy editable-error alias).',
    ],

    'methods_items' => [
        'open' => 'Programmatically open edit mode for a host element (closes any other active session).',
        'save' => 'Validate and commit the current or specified edit session.',
        'cancel' => 'Exit active or specified edit session and restore initial display.',
        'getActiveSession' => 'Returns the currently active edit session object or null.',
        'syncWireModels' => 'Resync idle wire:model host values after Livewire DOM updates.',
        'destroy' => 'Clean up any currently active edit session (useful on SPA teardown).',
    ],
];
