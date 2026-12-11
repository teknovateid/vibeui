<?php

return [
    'title' => 'Separator',
    'badge' => 'Component',
    'group' => 'UI Components',
    'description' => 'Accessible horizontal and vertical divider rules with optional centered divider labels for forms, auth cards, and compact toolbars.',

    'hero_preview' => [
        'title' => 'Horizontal, Labeled & Vertical Separators',
        'left' => 'Billing Summary',
        'right' => 'Invoice #2048',
        'or' => 'OR',
        'save' => 'Save Draft',
        'publish' => 'Publish',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Included by default with Vibe UI; publish editable Blade markup whenever customization is needed:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Render `<vibe:separator />` directly between content blocks or inline inside flex containers.',
        'blade_title' => 'resources/views/example.blade.php',
    ],

    'orientations' => [
        'title' => 'Horizontal & Vertical Orientations',
        'desc' => 'Use default `orientation="horizontal"` between stacked sections, or `orientation="vertical"` inside flex rows such as toolbars and button bars.',
        'preview_title' => 'Orientations Showcase',
        'row_title' => 'Horizontal Stack',
        'toolbar_title' => 'Vertical Toolbar Divider',
        'item_bold' => 'Bold',
        'item_italic' => 'Italic',
        'item_link' => 'Insert Link',
    ],

    'labeled' => [
        'title' => 'Centered Divider Text',
        'desc' => 'Pass `text="..."` or slot content to split horizontal lines around a compact uppercase divider label.',
        'preview_title' => 'Text Attribute & Default Slot',
        'or_continue' => 'Or continue with',
        'advanced' => 'Advanced Options',
    ],

    'api' => [
        'title' => 'API Reference',
        'desc' => 'Complete prop and slot reference verified from `resources/views/vibe/separator/index.blade.php`.',
        'main_title' => '<vibe:separator> Props',
        'slots_title' => 'Slots',
        'main_props' => [
            ['text', 'string | null', 'null', 'Optional centered label rendered between horizontal divider lines.'],
            ['orientation', "'horizontal' | 'vertical'", "'horizontal'", 'Divider direction (`vertical` requires a flex parent with height or `items-stretch`).'],
            ['class', 'string | null', 'null', 'Additional Tailwind utility classes merged onto the root `role="separator"` element.'],
        ],
        'slots' => [
            ['default ($slot)', 'Alternative inline label content rendered when `text` is omitted on horizontal dividers.'],
        ],
    ],
];
