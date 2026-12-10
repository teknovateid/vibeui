<?php

return [
    'title' => 'Editor (WYSIWYG)',
    'badge' => 'Component',
    'group' => 'Form & Input',
    'description' => 'Rich-text WYSIWYG editor powered by TinyMCE 7 featuring `{{ model.column }}` variable autocompletion, automatic Vibe UI light/dark theme syncing, toolbar presets, image uploads, and Livewire v3 support.',

    'hero_preview' => [
        'title' => 'Featured Editor Preview',
        'label' => 'Announcement Draft',
        'placeholder' => 'Compose your announcement here...',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Publish `<vibe:editor>` into your application via the Artisan CLI.',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Render `<vibe:editor>` in forms with a single tag bound via `name` or `wire:model`.',
        'blade_title' => 'Basic Rich-Text Editor',
    ],

    'basic_usage' => [
        'title' => 'Basic Usage',
        'desc' => 'Use `<vibe:editor>` to capture formatted HTML synced automatically into a backing `<textarea>` for native form submissions.',
        'preview_title' => 'Standard Editor',
        'label' => 'Article Content',
        'placeholder' => 'Start writing your article or announcement content here...',
    ],

    'variables' => [
        'title' => 'Variable Autocomplete & Dropdown ({{ model.column }})',
        'desc' => 'Insert dynamic placeholder tokens such as `{{ user.name }}`. Type `{{` inside the editor for instant autocomplete, or pick fields from the toolbar variable menu.',
        'preview_title' => 'Editor with Variable Autocomplete',
        'label' => 'Notification Template',
        'placeholder' => 'Type {{ to see available variables for user and order data...',
        'structure_title' => 'Variable Data Structure Format',
        'structure_desc' => 'Pass `:variables` as grouped sections (`[\'group\' => [\'label\' => ..., \'items\' => [...]]]`) or a flat dot-notation map.',
        'sample_code_title' => 'Controller Variable Definition',
    ],

    'parsing' => [
        'title' => 'Backend Variable Parsing & Interpolation (Laravel)',
        'desc' => 'Interpolate saved HTML templates against Eloquent models or arrays using `Vibe::parseTemplate()` or `vibe_parse_template()` with automatic XSS protection.',
        'method_title' => 'Using Built-In Vibe UI Helper',
        'method_desc' => 'Automatically resolves dot-notation keys, strips `editor-variable` badge spans for clean email/PDF markup, and escapes interpolated values by default.',
        'mailable_title' => 'Mailable / Email Blast Integration Example',
        'mailable_desc' => 'Pass parsed HTML cleanly directly into Laravel Mailable views:',
        'manual_title' => 'Manual Regex Parsing (Optional)',
        'manual_desc' => 'Custom PHP regex fallback when bespoke parsing behavior is required outside `Vibe::parseTemplate()`:',
    ],

    'presets' => [
        'title' => 'Toolbar Presets (Minimal, Basic, Standard, Full)',
        'desc' => 'Pick from 4 tuned toolbar presets via `preset`:',
        'items' => [
            'minimal' => '`minimal`: Undo, Redo, Bold, Italic, Link, Clear formatting (ideal for comments and short notes).',
            'basic' => '`basic`: Adds heading/paragraph blocks, blockquote, and bullet/numbered lists.',
            'standard' => '`standard` (Default): Full formatting, alignment, highlights, tables, images, and HTML source code view.',
            'full' => '`full`: Enables the top menubar, advanced table tools, Find & Replace, word count, media, and fullscreen.',
        ],
        'preview_title' => 'Minimal & Full Presets',
        'minimal_label' => 'Short Comment (preset="minimal")',
        'full_label' => 'Complete Document Editor (preset="full" :menubar="true")',
    ],

    'custom_toolbar' => [
        'title' => 'Custom Toolbar & Plugins',
        'desc' => 'Override buttons with `toolbar="..."` and selectively enable TinyMCE plugins via `:plugins="[...]"`.',
        'preview_title' => 'Custom Toolbar & Plugins',
        'label' => 'Custom Editor (Text Formatting, Lists, & Code View Only)',
    ],

    'autoresize' => [
        'title' => 'Autoresize Mode (Dynamic Height)',
        'desc' => 'Set `:autoresize="true"` alongside `:min-height` and `:max-height` so the editor expands organically with user content.',
        'preview_title' => 'Editor with Autoresize',
        'label' => 'Write Long Notes (Editor Grows Automatically)',
    ],

    'image_upload' => [
        'title' => 'Image Upload Integration (Drag & Drop / Paste)',
        'desc' => 'Pass an endpoint URL to `upload-url="..."` for drag-and-drop and clipboard image uploads with automatic Laravel CSRF headers.',
        'controller_title' => 'Example Laravel Controller for Image Uploads',
        'controller_desc' => 'Validate the uploaded image and return JSON containing `{ "location": "https://..." }`:',
        'blade_usage_label' => 'Blade template usage:',
    ],

    'livewire' => [
        'title' => 'Livewire v3 Integration (Two-Way Data Binding)',
        'desc' => 'Bind `<vibe:editor>` directly via `wire:model` or `wire:model.live.debounce` with cursor-preserving Alpine synchronization.',
        'class_step' => '1. Livewire Component (PHP Class)',
        'blade_step' => '2. Livewire Blade Template',
    ],

    'states' => [
        'title' => 'Interaction States: Readonly, Disabled & Validation Error',
        'desc' => 'Supports `readonly`, `disabled`, and Laravel validation `error` state styling:',
        'preview_title' => 'Readonly & Validation Error State',
        'readonly_label' => 'Published Article (Read-only)',
        'disabled_label' => 'Disabled Editor',
        'error_label' => 'Content with Validation Error Message',
        'error_msg' => 'The article summary must be at least 100 characters.',
    ],

    'test' => [
        'title' => 'Form Submission Test ($request->all())',
        'desc' => 'Submit rich HTML payloads from `<vibe:editor>` straight to `FormController@store` and inspect the parsed `$request->all()` response.',
        'preview_title' => 'Form Testing Sandbox',
        'card_title' => 'Article & Email Blast Publisher',
        'card_desc' => 'Submit WYSIWYG editor content to the backend controller.',
        'label' => 'Newsletter Content',
        'submit_btn' => 'Submit Form & Test $request->all()',
    ],

    'props' => [
        'title' => 'API Reference',
        'desc' => 'Complete specification of props, slots, and DOM events supported by `<vibe:editor>`.',
        'main_title' => '<vibe:editor> Props',
        'columns' => [
            'prop' => 'Prop',
            'type' => 'Type',
            'default' => 'Default',
            'desc' => 'Description',
        ],
        'items' => [
            'name' => 'Form input `name` attribute. Automatically resolved from `wire:model` when omitted.',
            'id' => 'Unique HTML `id` shared by the editor wrapper and hidden `<textarea>`.',
            'label' => 'Primary label text rendered above the editor.',
            'value' => 'Initial HTML string content (overridden cleanly by default `$slot` if non-empty).',
            'description' => 'Helper copy placed beneath the label.',
            'placeholder' => 'Placeholder copy displayed when the editor is empty.',
            'preset' => 'Preconfigured TinyMCE toolbar and plugin suite.',
            'variables' => 'Grouped or dot-notation variable dictionary for `{{` autocomplete and variable dropdown.',
            'variableStyle' => 'Rendering format when inserting variables (`badge` atomic chip or `raw` text token).',
            'variablePrefix' => 'Opening delimiter surrounding raw or parsed variable keys.',
            'variableSuffix' => 'Closing delimiter surrounding raw or parsed variable keys.',
            'variableButtonLabel' => 'Custom toolbar menu label for inserting variables (localized default when `null`).',
            'height' => 'Initial editor height in pixels (numeric or CSS length string).',
            'minHeight' => 'Minimum editor height in pixels.',
            'maxHeight' => 'Upper height limit in pixels when `autoresize` is enabled.',
            'autoresize' => 'Grow editor vertically to fit content automatically.',
            'menubar' => 'Toggle top TinyMCE menubar (`bool`) or configure specific menu categories (`string`).',
            'toolbar' => 'Custom TinyMCE toolbar layout string overriding `preset`.',
            'toolbarMode' => 'Toolbar overflow display behavior inside narrow viewports.',
            'toolbarSticky' => 'Enable TinyMCE JS sticky toolbar docking on page scroll.',
            'toolbarStickyOffset' => 'Top offset in pixels when sticky toolbar docking is enabled.',
            'plugins' => 'Explicit list of TinyMCE plugins overriding preset defaults.',
            'statusbar' => 'Show bottom status bar with word count and resize grip.',
            'uploadUrl' => 'Endpoint URL accepting image uploads (`multipart/form-data`) returning `{ "location": url }`.',
            'uploadParam' => 'Multipart field key used when uploading images to `uploadUrl`.',
            'uploadDisk' => 'Optional filesystem disk hint forwarded in upload requests.',
            'uploadFolder' => 'Optional destination directory hint forwarded in upload requests.',
            'uploadHeaders' => 'Extra HTTP headers sent on upload requests (legacy alias merged with `headers`).',
            'uploadParams' => 'Extra form-data fields appended to upload requests (merged with `params`).',
            'uploadCredentials' => 'Fetch/XHR credentials mode override specifically for upload requests.',
            'headers' => 'Extra HTTP headers merged into upload requests.',
            'params' => 'Extra form-data parameters merged into upload requests.',
            'credentials' => 'Credentials mode applied to upload requests (`same-origin`, `include`, `omit`).',
            'beforeRequest' => 'JavaScript hook function modifying request headers/body before image upload dispatch.',
            'request' => 'Additional XHR/Fetch request configuration options.',
            'baseUrl' => 'Optional custom TinyMCE static asset base URL.',
            'readonly' => 'Put the editor into read-only viewing mode.',
            'disabled' => 'Disable editing and dim control visuals.',
            'required' => 'Mark field required and show `*` beside label.',
            'error' => 'Explicit validation error message string or boolean trigger.',
            'errorName' => 'Alternative Laravel `$errors` bag key if different from `name`.',
            'info' => 'Helper note rendered beneath the editor.',
            'wrapperClass' => 'Extra Tailwind classes merged onto the outer wrapper element.',
        ],
    ],

    'slots' => [
        'title' => 'Slots',
        'items' => [
            'default' => 'Initial HTML content inserted into the editor on initial mount instead of passing `value`.',
        ],
    ],

    'events' => [
        'title' => 'Events & JavaScript API',
        'columns' => [
            'event' => 'Event / API',
            'target' => 'Target',
            'desc' => 'Description',
        ],
        'items' => [
            'change' => '`<textarea>` element',
            'change_desc' => 'Dispatched when TinyMCE content changes or the editor blurs.',
            'input' => '`<textarea>` element',
            'input_desc' => 'Dispatched continuously as the user types inside the editor.',
            'ready' => '`window`',
            'ready_desc' => 'Custom event `vibe-editor-ready` dispatched once the editor instance completes initialization.',
            'tinymce_get' => '`window.tinymce.get(id)`',
            'tinymce_get_desc' => 'Access the underlying TinyMCE instance directly for `getContent()` or `setContent()`.',
        ],
    ],
];
