<?php

return [
    'title' => 'Empty',
    'badge' => 'Component',
    'group' => 'UI Components',
    'description' => 'Centered empty-state feedback component with surface variants, proportional sizes, built-in icon presets, custom `#icon` slot, and action slots.',

    'hero_preview' => [
        'title' => 'No Matching Projects',
        'desc' => 'Try adjusting your search filter or create a new project workspace to start.',
        'create' => 'Create Project',
        'reset' => 'Reset Filters',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Included by default with Vibe UI; publish editable Blade markup whenever custom layouts are needed:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Render `<vibe:empty>` inside empty tables, search screens, or onboarding containers.',
        'blade_title' => 'resources/views/example.blade.php',
        'title_sample' => 'No records found',
        'desc_sample' => 'Records added to this workspace will appear here.',
    ],

    'variants' => [
        'title' => 'Surface Variants & Size Scale',
        'desc' => 'Switch between `default`, `card`, `dashed`, and `compact` frames across `sm`, `md`, and `lg` padding scales.',
        'preview_title' => 'Card, Dashed & Compact Empty States',
        'card_title' => 'Card Surface',
        'card_desc' => 'Elevated container for main dashboard panels.',
        'dashed_title' => 'Dashed Drop Zone',
        'dashed_desc' => 'Ideal for empty collections awaiting uploads or imports.',
        'compact_title' => 'Compact Inline',
        'compact_desc' => 'Tighter `size="sm"` padding for dropdowns and sidebars.',
    ],

    'icons_actions' => [
        'title' => 'Built-in Icon Presets & Custom Slots',
        'desc' => 'Select from `inbox`, `search`, `folder`, `users`, or `file`, override the icon with `#icon`, and supply call-to-action buttons via `#actions`.',
        'preview_title' => 'Icon Presets & Custom Icon / Action Slots',
        'users_title' => 'No Team Members Invited',
        'users_desc' => 'Invite collaborators by email to assign repository roles.',
        'invite' => 'Invite Member',
        'custom_title' => 'Custom SVG Slot',
        'custom_desc' => 'Provides a brand illustration using named `#icon` and `#actions`.',
        'learn_more' => 'Read Guide',
    ],

    'api' => [
        'title' => 'API Reference',
        'desc' => 'Complete prop and slot reference verified from `resources/views/vibe/empty/index.blade.php`.',
        'main_title' => '<vibe:empty> Props',
        'slots_title' => 'Slots',
        'main_props' => [
            ['title', 'string | null', 'null', 'Primary heading rendered below the centered icon (falls back to localized `No data available` when bare `<vibe:empty />` has no copy, actions, or slot content).'],
            ['description', 'string | null', 'null', 'Supporting copy constrained to `max-w-sm`.'],
            ['icon', "'inbox' | 'search' | 'folder' | 'users' | 'file' | 'database' | 'chart' | 'checklist' | null", "'inbox'", 'Preset SVG icon displayed inside the bordered icon badge (`null` or `false` hides it).'],
            ['variant', "'default' | 'card' | 'dashed' | 'compact'", "'default'", 'Outer frame treatment ranging from borderless `compact` to raised `card`.'],
            ['size', "'sm' | 'md' | 'lg'", "'md'", 'Vertical/horizontal padding, gap rhythm, and icon tile size.'],
            ['titleTag', "'h2' | 'h3' | 'h4' | 'p' | 'div'", "'h3'", 'HTML element used for the `title` (`p` avoids heading skips inside tables/lists).'],
            ['locale', "'en' | 'id' | null", 'null', 'Locale override used when resolving the default bare empty title.'],
            ['class', 'string | null', 'null', 'Additional Tailwind utility classes merged onto the root container.'],
        ],
        'slots' => [
            ['default ($slot)', 'Fallback action area rendered below description when `#actions` is omitted.'],
            ['icon', 'Custom SVG or visual element slot (`<x-slot:icon>`) overriding the `icon` preset box.'],
            ['actions', 'Dedicated action wrapper hosting primary/secondary `<vibe:button>` CTAs.'],
        ],
    ],
];
