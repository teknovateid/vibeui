<?php

return [
    'title' => 'List',
    'badge' => 'Display',
    'group' => 'Display',
    'description' => 'Zero-JavaScript semantic vertical and horizontal lists (`<ul>`, `<ol>`, `<dl>`) for feeds, settings rows, markers, interactive link lists, key-value summaries, and empty states.',

    'hero_preview' => [
        'title' => 'Team Members List',
        'header' => 'Active Members',
        'header_count' => '3 online',
        'n_name' => 'Nadia Putri',
        'n_role' => 'Staff Infrastructure Engineer',
        'n_badge' => 'Owner',
        'r_name' => 'Rafi Pratama',
        'r_role' => 'Product Designer',
        'r_badge' => 'Editor',
        's_name' => 'Siti Aisyah',
        's_role' => 'QA Lead',
        's_badge' => 'Viewer',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Publish the Blade component views directly into your application via Artisan. No extra JavaScript asset is required.',
        'cli_title' => 'Artisan CLI',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Compose `<vibe:list>` with `<vibe:list.item>`. Defaults to `as="ul"`, `variant="divided"`, `size="md"`, and `marker="none"`.',
        'blade_title' => 'Basic List',
        'item_1_title' => 'Profile settings',
        'item_1_desc' => 'Update your display name and avatar.',
        'item_2_title' => 'Security',
        'item_2_desc' => 'Manage passwords and passkeys.',
    ],

    'variants' => [
        'title' => 'Variants',
        'desc' => 'Switch between `divided`, `bordered`, `flush`, and `default` container styles to fit cards, sidebars, or inline layouts.',
        'preview_title' => 'List Variants',
        'item_a' => 'Deploy pipeline passed',
        'item_b' => 'Database migration completed',
    ],

    'sizes' => [
        'title' => 'Sizes',
        'desc' => 'Control row padding density cleanly via `size="sm"`, `size="md"`, or `size="lg"`.',
        'preview_title' => 'Padding Scales',
        'row_title' => 'Webhook delivery',
        'row_desc' => '200 OK · 142ms',
    ],

    'markers' => [
        'title' => 'Markers (`disc` & `decimal`)',
        'desc' => 'Use `marker="disc"` with `as="ul"` or `marker="decimal"` with `as="ol"` for clean typographic bulleted and numbered lists.',
        'preview_title' => 'Bulleted & Numbered Lists',
        'bullet_1' => 'Zero JavaScript required',
        'bullet_2' => 'Semantic HTML markup',
        'bullet_3' => 'Automatic light & dark theme tokens',
        'step_1' => 'Install the component',
        'step_2' => 'Compose list items',
        'step_3' => 'Customize variant and size',
    ],

    'interactive' => [
        'title' => 'Interactive Links & States',
        'desc' => 'Pass `href` on `<vibe:list.item>` to render semantic navigation rows (with `wire:navigate` enabled by default). Highlight the current row with `active` and lock items with `disabled`.',
        'preview_title' => 'Navigation & States',
        'overview_title' => 'Overview',
        'overview_desc' => 'Usage metrics and recent deploys.',
        'billing_title' => 'Billing & Plans',
        'billing_desc' => 'Manage invoices and payment methods.',
        'audit_title' => 'Audit Logs',
        'audit_desc' => 'Available on Enterprise plan.',
    ],

    'description_list' => [
        'title' => 'Description List (`as="dl"`)',
        'desc' => 'Pair `<vibe:list as="dl">` with `<vibe:list.detail>` for crisp key-value summaries such as order details, user profiles, or API metadata.',
        'preview_title' => 'Deployment Summary',
        'env_label' => 'Environment',
        'env_value' => 'Production',
        'region_label' => 'Region',
        'region_value' => 'ap-southeast-1 (Singapore)',
        'commit_label' => 'Commit',
        'commit_value' => 'c690d5b9',
        'status_label' => 'Status',
        'status_value' => 'Healthy',
    ],

    'header_empty' => [
        'title' => 'Header & Empty State',
        'desc' => 'Group sections with `<vibe:list.header>` and gracefully handle zero-item states with `<vibe:list.empty>`.',
        'preview_title' => 'Empty List State',
        'header' => 'Notifications',
        'empty_title' => 'All caught up',
        'empty_desc' => 'New deployment alerts and mentions will appear here.',
        'empty_cta' => 'Refresh',
    ],

    'api' => [
        'title' => 'API Reference',
        'desc' => 'Complete specification for `<vibe:list>` and its subcomponents.',
        'list_title' => 'List (`<vibe:list>`)',
        'list_props' => [
            ['as', "'ul' | 'ol' | 'dl'", "'ul'", 'Semantic HTML root tag used to wrap list children.'],
            ['variant', "'default' | 'bordered' | 'divided' | 'flush'", "'divided'", 'Surface background, border, and row divider styling.'],
            ['size', "'sm' | 'md' | 'lg'", "'md'", 'Row padding scale shared across items via CSS group data attributes.'],
            ['marker', "'none' | 'disc' | 'decimal'", "'none'", 'Browser list marker style (ignored when `as="dl"`).'],
            ['hover', 'bool', 'false', 'Adds subtle hover background feedback on non-disabled rows.'],
            ['horizontal', 'bool', 'false', 'Lays items out horizontally with wrapping and vertical dividers where applicable.'],
        ],
        'item_title' => 'List Item (`<vibe:list.item>`)',
        'item_props' => [
            ['title', 'string | null', 'null', 'Primary item title shorthand.'],
            ['description', 'string | null', 'null', 'Secondary helper description beneath `title`.'],
            ['href', 'string | null', 'null', 'Renders the row as an interactive `<a>` link when not disabled.'],
            ['navigate', 'bool', 'true', 'Adds `wire:navigate` to link items when `href` is provided.'],
            ['active', 'bool', 'false', 'Highlights the row with `aria-current="true"` and muted surface.'],
            ['disabled', 'bool', 'false', 'Disables interaction with `aria-disabled="true"` and muted opacity.'],
        ],
        'item_slots_title' => 'List Item Slots',
        'item_slots' => [
            ['leading', 'Optional leading element (avatar, icon, badge, or status indicator).'],
            ['default', 'Free-form body content rendered inside the item or below `description`.'],
            ['trailing', 'Optional right-aligned slot (badge, button, timestamp, or chevron).'],
        ],
        'detail_title' => 'List Detail (`<vibe:list.detail>`)',
        'detail_props' => [
            ['label', 'string | null', 'null', 'Term label rendered inside `<dt>`.'],
            ['value', 'string | null', 'null', 'Plain value rendered inside `<dd>` when default slot is empty.'],
            ['stacked', 'bool', 'false', 'Stacks `<dt>` above `<dd>` instead of a responsive 3-column grid.'],
        ],
        'empty_title' => 'List Empty (`<vibe:list.empty>`)',
        'empty_props' => [
            ['title', 'string | null', 'null', 'Empty state heading text.'],
            ['description', 'string | null', 'null', 'Short supporting copy below the heading.'],
        ],
        'header_slots_title' => 'List Header Slots (`<vibe:list.header>`)',
        'header_slots' => [
            ['default', 'Group section label text.'],
            ['actions', 'Optional right-aligned metadata or action controls.'],
        ],
    ],
];
