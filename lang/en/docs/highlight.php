<?php

return [
    'title' => 'Highlight',
    'badge' => 'Component',
    'group' => 'UI Components',
    'description' => 'Syntax-highlighted code block powered by Highlight.js with smart Bash/CLI auto-detection, unselectable line numbers (`lineNumbers`), interactive `<vibe:button>` clipboard copy, file headers, height limits, and line wrapping.',

    'hero_preview' => [
        'title' => 'Highlight Showcase',
        'file_title' => 'routes/api.php',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Included by default with Vibe UI; publish all editable Highlight templates anytime:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Specify `language` (or `lang`) and pass code via `:code="$snippet"` or inside the default slot.',
        'blade_title' => 'resources/views/example.blade.php',
    ],

    'basic_usage' => [
        'title' => 'Multi-Language Syntax Highlighting',
        'desc' => 'Supports `php`, `blade`, `javascript`, `typescript`, `bash`, `css`, `json`, `sql`, and dozens of Highlight.js grammars with automatic dark/light theme contrast.',
        'preview_title' => 'PHP Service & Blade Syntax',
    ],

    'titles_terminal' => [
        'title' => 'File Headers & Terminal Auto-Detection',
        'desc' => 'Pass `title` (or `filename`) to render path bars, or omit titles on CLI commands (`php artisan`, `npm`, `composer`, `git`) to auto-resolve **Bash** + **Terminal** icon badges.',
        'preview_title' => 'Named File Header & Auto-Detected Terminal Block',
    ],

    'line_numbers' => [
        'title' => 'Unselectable Line Numbers (`lineNumbers`)',
        'desc' => 'Enable `:lineNumbers="true"` (`lines` alias) to display gutter line indices cleanly excluded from mouse selection copy (`select-none`).',
        'preview_title' => 'Code Block with Line Numbers',
    ],

    'copy_and_badges' => [
        'title' => 'Headerless Mode & Custom Badges',
        'desc' => 'Set `:header="false"` to float only the copy button, toggle copyability via `:copyable="false"`, or pass custom header labels to `badge`.',
        'preview_title' => 'Floating Copy & Custom Header Badge',
    ],

    'height_wrap' => [
        'title' => 'Max Height Scroll & Soft Wrapping (`maxHeight`, `wrap`)',
        'desc' => 'Constrain vertical height with `maxHeight="200"` for scrollable logs or enable `wrap` to break long single lines softly without horizontal overflow.',
        'preview_title' => 'Scrollable & Wrapped Blocks',
    ],

    'api' => [
        'title' => 'API Reference',
        'desc' => 'Props verified directly from `resources/views/vibe/highlight/index.blade.php`.',
        'main_title' => '<vibe:highlight> Props',
        'main_props' => [
            ['code', 'string | null', 'null', 'Source string to syntax-highlight cleanly (falls back to default `$slot` when omitted).'],
            ['language', 'string | null', 'Auto-detected', 'Language identifier (`php`, `blade`, `javascript`, `bash`, `json`, `sql`, `tsx`, etc.).'],
            ['lang', 'string | null', 'null', 'Shorthand alias for `language`.'],
            ['title', 'string | null', 'null', 'Header title or relative filepath shown in the top chrome bar.'],
            ['filename', 'string | null', 'null', 'Semantic alias for `title`.'],
            ['icon', 'string | null', 'null', 'Custom SVG string overriding default language/terminal icon in header.'],
            ['theme', 'string', "'vibe'", 'Syntax color theme stylesheet applied to rendered tokens.'],
            ['copyable', 'bool', 'true', 'Renders interactive copy-to-clipboard icon button with check confirmation feedback.'],
            ['lineNumbers', 'bool', 'false', 'Renders non-selectable left gutter line numbers beside each code row.'],
            ['lines', 'bool | null', 'null', 'Shorthand alias for `lineNumbers`.'],
            ['wrap', 'bool', 'false', 'Soft-wraps overflowing code lines inside container bounds instead of horizontal scroll.'],
            ['maxHeight', 'int | string | null', 'null', 'Caps vertical code container height (`220` or `"300px"`) with internal scrolling.'],
            ['header', 'bool | null', 'true', 'Shows top title/badge chrome bar (`false` floats copy trigger at top-right).'],
            ['badge', 'bool | string', 'true', 'Toggles the header language badge (`string` overrides displayed pill text).'],
        ],
    ],
];
