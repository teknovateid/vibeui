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
