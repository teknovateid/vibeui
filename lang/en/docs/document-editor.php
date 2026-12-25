<?php

return [
    'title' => 'Document Editor',
    'badge' => 'External',
    'group' => 'External',
    'description' => 'Word / Google Docs-style TipTap v3 editor with A4/Letter/Legal/A5 paper canvas, margins, headers & footers, zoom, split preview, fullscreen, lazy-loaded Mammoth DOCX import, docx export, and PDF print layout.',

    'hero_preview' => [
        'title' => 'NDA Document Editor (DOCX / PDF / Page Setup)',
        'header_left' => 'Non-disclosure agreement',
        'header_right' => 'Vibe UI Document',
        'footer_left' => 'Vibe UI © 2026',
        'footer_center' => 'Confidential',
        'footer_right' => '1 of 1',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Publish the Blade component and assets via Artisan, then install TipTap v3 and optional lazy-loaded DOCX packages via npm.',
        'cli_title' => 'Artisan CLI',
        'npm_title' => 'NPM Dependencies',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Drop `<vibe:document-editor>` into any form or Livewire component. Initial HTML can be passed through the `value` prop or the default slot.',
        'blade_title' => 'Basic Document Editor',
    ],

    'page_setup' => [
        'title' => 'Page Setup, Margins & Headers/Footers',
        'desc' => 'Configure paper preset (`A4`, `Letter`, `Legal`, `A5`), `orientation` (`portrait` or `landscape`), `margins` in centimeters, and header/footer text directly from Blade. Users can adjust every value live inside the **Document Settings** drawer.',
        'blade_title' => 'Custom Letter Landscape Layout',
        'header_left' => 'Quarterly Report',
        'header_right' => 'Q4 2026',
        'footer_left' => 'Internal Use',
        'footer_center' => 'Acme Corp',
        'footer_right' => 'Draft',
    ],

    'image_upload' => [
        'title' => 'Inline Image Upload & Modes',
        'desc' => 'Insert images by external URL, direct file upload, or both. When `uploadUrl` is provided, `imageMode` defaults to `both`; without it, `imageMode` defaults to `url`. Uploaded files are sent as `multipart/form-data` with `X-CSRF-TOKEN` and validated against `maxImageSize` (MB) before upload.',
        'preview_title' => 'Image Upload Modes',
        'both_caption' => 'Combined upload and URL mode (default when `uploadUrl` is set):',
        'both_title' => 'Upload + URL (both)',
        'upload_only_caption' => 'Restrict users strictly to uploading local image files with a custom field name and size limit:',
        'upload_only_title' => 'Upload Only (upload)',
        'url_only_caption' => 'Allow only external image URLs with no backend upload endpoint required:',
        'url_only_title' => 'URL Only (url)',
    ],

    'backend' => [
        'title' => 'Backend Integration (Laravel)',
        'desc' => 'Follow the contracts below for handling image uploads, validating and sanitizing submitted HTML, and rendering saved documents safely in read-only mode.',
        'modes_title' => 'Endpoint & Controller Recipes',
        'route_caption' => 'Register the authenticated upload and store routes in `routes/web.php`:',
        'route_title' => 'routes/web.php',
        'upload_caption' => 'Implement the upload endpoint returning JSON `{ "url": "..." }` on success (HTTP 200) or `{ "message": "..." }` on validation failure:',
        'upload_title' => 'DocumentUploadController.php',
        'storage_note' => 'Run `php artisan storage:link` once so files saved on the `public` disk are accessible via `Storage::url($path)`.',
        'store_caption' => 'Validate and sanitize submitted HTML before saving to the database using `DocumentEditor::sanitize()`:',
        'store_title' => 'DocumentController.php (Store / Update)',
        'response_caption' => 'Expected JSON response contract for `uploadUrl`:',
        'response_title' => 'JSON Response Contract',
        'readonly_caption' => 'Render saved documents cleanly without toolbar or settings drawer using `readonly`:',
        'readonly_title' => 'Read-Only Document View',
    ],

    'livewire' => [
        'title' => 'Livewire Integration (`wire:model`)',
        'desc' => 'Any `wire:*` attributes on `<vibe:document-editor>` pass directly onto the synced hidden `<textarea>`. Every document update dispatches bubbling `input` and `change` events (with temporary upload placeholders stripped), and active TipTap instances destroy cleanly during `wire:navigate`.',
        'php_title' => 'EditDocument.php (Livewire Component)',
        'blade_title' => 'edit-document.blade.php',
    ],

    'docx_pdf' => [
        'title' => 'DOCX Import/Export & PDF Print',
        'desc' => 'Both `mammoth` (import) and `docx` (export) are loaded lazily via dynamic `import()` only when triggered by the user, keeping initial page loads lean. PDF export opens an isolated print iframe with active `@page` dimensions, orientation, margins, headers, and footers. Disable any action individually with `:allowImportDocx="false"`, `:allowExportDocx="false"`, or `:allowExportPdf="false"`.',
        'blade_title' => 'Disable DOCX Import (Export & PDF Only)',
    ],

    'js_api' => [
        'title' => 'Programmatic Control (`window.VibeDocumentEditor`)',
        'desc' => 'Access the editor handle by element ID to read/update HTML, export DOCX, open PDF print preview, control zoom, or subscribe to `change` events.',
        'code_title' => 'window.VibeDocumentEditor API',
    ],

    'sanitization' => [
        'title' => 'Server-Side Sanitization (`DocumentEditor::sanitize`)',
        'desc' => 'Always sanitize submitted HTML on the server before storing or rendering with `Teknovate\\VibeUi\\Support\\DocumentEditor::sanitize()`. It keeps safe typography, tables, task lists, images, links, and page breaks while stripping scripts, iframes, `on*` handlers, and unsafe CSS expressions.',
        'code_title' => 'Laravel Controller Sanitization',
    ],

    'api' => [
        'title' => 'API Reference',
        'desc' => 'Complete specification for `<vibe:document-editor>` props, slots, events, and JavaScript API methods.',
        'main_title' => 'Props (`<vibe:document-editor>`)',
        'main_props' => [
            ['id', 'string | null', 'auto', 'Root element ID used with `window.VibeDocumentEditor.get(id)`. Auto-generated if omitted.'],
            ['name', 'string | null', 'null', 'Name attribute on the synced hidden `<textarea>` for form submission and `wire:model`.'],
            ['value', 'string | null', 'null', 'Initial HTML content (overridden when non-empty default slot HTML is provided).'],
            ['filename', 'string', "'document'", 'Default base filename (without `.docx`) used when exporting Word or printing PDF.'],
            ['placeholder', 'string', "'Start writing your document...'", 'Placeholder text displayed when the document is empty.'],
            ['pageFormat', "'A4' | 'Letter' | 'Legal' | 'A5'", "'A4'", 'Paper size preset from `DocumentEditor::PAGE_FORMATS`.'],
            ['orientation', "'portrait' | 'landscape'", "'portrait'", 'Page orientation for the paper canvas, DOCX export, and PDF print layout.'],
            ['margins', 'array', "['top'=>2.54,...]", 'Default page margins in centimeters (`top`, `right`, `bottom`, `left`).'],
            ['headerLeft', 'string', "''", 'Left header text rendered on paper and exported to DOCX/PDF.'],
            ['headerRight', 'string', "''", 'Right header text rendered on paper and exported to DOCX/PDF.'],
            ['footerLeft', 'string', "''", 'Left footer text rendered on paper and exported to DOCX/PDF.'],
            ['footerCenter', 'string', "''", 'Center footer text rendered on paper and exported to DOCX/PDF.'],
            ['footerRight', 'string', "''", 'Right footer text rendered on paper and exported to DOCX/PDF.'],
            ['uploadUrl', 'string | null', 'null', 'Optional `POST` endpoint URL for inline image uploads (`multipart/form-data` + `X-CSRF-TOKEN`, returning `{ url }`).'],
            ['imageMode', "'both' | 'upload' | 'url' | null", 'auto', 'Image insertion mode. Defaults to `both` when `uploadUrl` is set, otherwise `url`.'],
            ['maxImageSize', 'int', '5', 'Maximum client-side image upload size in MB.'],
            ['uploadField', 'string', "'image'", 'Multipart FormData field name sent to `uploadUrl`.'],
            ['height', 'string', "'760px'", 'CSS height of the workspace container.'],
            ['allowImportDocx', 'bool', 'true', 'Enables browser `.docx` import via lazy-loaded `mammoth`.'],
            ['allowExportDocx', 'bool', 'true', 'Enables browser `.docx` export via lazy-loaded `docx`.'],
            ['allowExportPdf', 'bool', 'true', 'Enables print-ready PDF export with configured `@page` rules.'],
            ['disabled', 'bool', 'false', 'Disables editing and disables the synced hidden `<textarea>`.'],
            ['readonly', 'bool', 'false', 'Renders the document paper without toolbar or settings drawer.'],
        ],
        'slots_title' => 'Slots',
        'slots' => [
            ['default', 'Initial HTML document content (takes precedence over `value` when non-empty).'],
        ],
        'events_title' => 'Events',
        'events' => [
            ['input', 'Event (bubbles: true)', 'Dispatched on `#<id>-input` whenever document HTML changes for Livewire `wire:model` and form listeners.'],
            ['change', 'Event (bubbles: true)', 'Dispatched alongside `input` with temporary upload placeholders stripped.'],
        ],
        'js_title' => 'JavaScript API (`window.VibeDocumentEditor`)',
        'js_headers' => ['Method', 'Signature', 'Description'],
        'js_methods' => [
            ['get', '(idOrEl) => DocHandle | null', 'Returns the editor handle for the given element ID or DOM node.'],
            ['editor', 'Editor | null', 'Accesses the underlying native TipTap v3 `Editor` instance.'],
            ['getHTML', '() => string', 'Returns current document HTML with temporary upload placeholders stripped.'],
            ['getText', '() => string', 'Returns plain text content of the document.'],
            ['setContent', '(html: string) => void', 'Replaces document content and emits synced `input`/`change` events.'],
            ['exportDocx', '(filename?: string) => Promise<void>', 'Lazy-loads `docx` and downloads a styled `.docx` file.'],
            ['printPdf', '() => void', 'Opens an isolated print iframe with active `@page` size, margins, headers, and footers.'],
            ['setZoom', "(pct: number | '+10' | '-10' | 'reset') => void", 'Sets canvas zoom percentage clamped between `50` and `150`.'],
            ['on', "('change', fn) => () => void", 'Subscribes to `change` events (`{ id, html, text }`). Returns unsubscribe function.'],
        ],
    ],
];
