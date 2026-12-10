<?php

return [
    'title' => 'Nav',
    'badge' => 'Component',
    'group' => 'Navigation & Layout',
    'description' => 'Modular sidebar and panel navigation suite with collapsible sub-menus, section category labels, interactive item pinning (`<vibe:nav.pinned>`), visit history (`<vibe:nav.history>`), variants, and minified `<vibe:sheet>` hover flyouts.',

    'hero_preview' => [
        'title' => 'Nav Showcase',
        'dashboard' => 'Dashboard',
        'analytics' => 'Analytics',
        'orders' => 'Orders',
        'customers' => 'Customers',
        'settings_group' => 'Settings',
        'general' => 'General',
        'security' => 'Security',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Included by default with Vibe UI; publish all editable Nav templates anytime:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Place `<vibe:nav.item>`, `<vibe:nav.group>`, and `<vibe:nav.label>` inside `<vibe:nav>`. Icons drop cleanly into `#icon`.',
        'blade_title' => 'resources/views/example.blade.php',
        'home' => 'Dashboard',
        'projects' => 'Projects',
    ],

    'basic_usage' => [
        'title' => 'Navigation Items, Icons & Badges',
        'desc' => 'Render top-level `<vibe:nav.item>` links with `#icon` SVG slots, `:active="true"` state indicators, and trailing notification badges (`badge`, `badgeColor`).',
        'preview_title' => 'Simple Vertical Menu',
        'dashboard' => 'Dashboard',
        'analytics' => 'Analytics',
        'messages' => 'Inbox',
        'notifications' => 'Notifications',
    ],

    'groups' => [
        'title' => 'Collapsible Groups (<vibe:nav.group>)',
        'desc' => 'Nest links inside `<vibe:nav.group title="...">`. Groups auto-expand when active and save toggle states via `:persist="true"`.',
        'preview_title' => 'Nested Expandable Menu Groups',
        'ecommerce' => 'E-Commerce',
        'products' => 'Products',
        'orders' => 'Orders',
        'customers' => 'Customers',
        'content' => 'Content',
        'articles' => 'Articles',
        'categories' => 'Categories',
    ],

    'labels' => [
        'title' => 'Collapsible Category Labels (<vibe:nav.label>)',
        'desc' => 'Group sections under interactive `<vibe:nav.label title="...">` dividers with independent accordion visibility toggles.',
        'preview_title' => 'Tiered Sections',
        'main_section' => 'WORKSPACE',
        'system_section' => 'ADMINISTRATION',
        'users' => 'Users & Roles',
        'security' => 'Security',
        'audit' => 'Audit Logs',
    ],

    'variants' => [
        'title' => 'Style Variants & Density (`variant`, `density`, `indicator`)',
        'desc' => 'Switch styles via `variant` (`sidebar`, `primary`, `subtle`, `line`), control spacing via `density` (`compact`, `default`, `relaxed`), and enable left accent indicators with `indicator`.',
        'preview_title' => 'Line Indicator & Subtle Compact Styles',
        'line_label' => 'variant="line" indicator',
        'subtle_label' => 'variant="subtle" density="compact"',
    ],

    'pinning' => [
        'title' => 'Interactive Pinning (<vibe:nav.pinned>)',
        'desc' => 'Set `pinnable` and optional `:maxpin` on `<vibe:nav>` and drop `<vibe:nav.pinned />` anywhere to mirror pinned items in LocalStorage without flicker.',
        'preview_title' => 'Pinnable Navigation Shortcuts',
        'hint' => 'Hover over menu rows below and click the Pin toggle to pin or unpin items live.',
        'pinned_title' => 'Pinned Shortcuts',
        'available_features' => 'WORKSPACE FEATURES',
        'perf_analytics' => 'Performance',
        'incoming_orders' => 'Incoming Orders',
    ],

    'history' => [
        'title' => 'Recent Visit History (<vibe:nav.history>)',
        'desc' => 'Place `<vibe:nav.history />` inside sidebars to surface recently visited links synced automatically in browser storage.',
        'preview_title' => 'Recent Navigation History',
        'history_title' => 'Recently Visited',
    ],

    'minified' => [
        'title' => 'Minified Sheet Integration',
        'desc' => 'Pair `<vibe:nav>` inside `<vibe:sheet behavior="minify">` so labels collapse cleanly to centered icons with hover popover flyouts.',
        'preview_title' => 'Minified Rail with Floating Flyouts',
        'toggle_btn' => 'Toggle Minify Sheet',
    ],

    'api' => [
        'title' => 'API Reference',
        'desc' => 'Props verified directly from `resources/views/vibe/nav/*.blade.php`.',
        'root_title' => '<vibe:nav> Props',
        'item_title' => '<vibe:nav.item> Props',
        'group_title' => '<vibe:nav.group> Props',
        'label_title' => '<vibe:nav.label> Props',
        'pinned_history_title' => '<vibe:nav.pinned> & <vibe:nav.history> Props',
        'root_props' => [
            ['id', 'string | null', "'sidebar-menu'", 'Unique identifier partitioning LocalStorage pinned/group/history state.'],
            ['collapsed', 'bool', 'false', 'Collapses items into compact centered 44x44 icon buttons.'],
            ['pinnable', 'bool', 'false', 'Displays hover pin/unpin buttons beside navigation items and groups.'],
            ['maxpin', 'int | null', 'null', 'Maximum number of shortcuts users may pin concurrently.'],
            ['variant', "'sidebar' | 'primary' | 'subtle' | 'line' | null", 'null', 'Active highlight visual treatment preset (`line` attaches side bar indicator).'],
            ['density', "'compact' | 'default' | 'relaxed' | null", 'null', 'Row height and vertical padding scale (`sm`/`lg` aliases supported on items).'],
            ['indicator', 'bool', 'false', 'Displays active left vertical bar indicator beside the active route item.'],
        ],
        'item_props' => [
            ['href', 'string', "'#'", 'Destination navigation URL.'],
            ['active', 'bool', 'false', 'Applies active surface styling and notifies ancestor `<vibe:nav.group>` to expand.'],
            ['badge', 'string | int | null', 'null', 'Trailing counter badge or label chip displayed on the right side.'],
            ['badgeColor', 'string', "'vibe'", 'Color variant passed to the trailing `<vibe:badge>` (`primary`, `success`, `info`, `warning`, `destructive`).'],
            ['collapsed', 'bool', 'false', 'Forces centered icon-only geometry on an individual item.'],
            ['pinnable', 'bool', 'false', 'Enables pin toggle specifically on this item even if root `pinnable` is false.'],
            ['variant', 'string | null', 'Inherited', 'Per-item style variant override.'],
            ['density', "'compact' | 'sm' | 'default' | 'relaxed' | 'lg' | null", 'Inherited', 'Per-item vertical padding scale override.'],
            ['indicator', 'bool | null', 'Inherited', 'Enables vertical accent indicator on this specific item.'],
            ['navigate', 'bool | null', 'null', 'Controls `wire:navigate` attribute emission on the `<a>` element.'],
            ['id', 'string | null', 'Slugified slot', 'Explicit ID used for pin shortcut mapping.'],
        ],
        'group_props' => [
            ['title', 'string', 'Required', 'Accordion trigger heading label for nested navigation sub-items.'],
            ['active', 'bool', 'false', 'Highlights parent group and automatically expands children on initial load.'],
            ['open', 'bool', 'false', 'Initial expanded state when not driven by `active` or stored state.'],
            ['persist', 'bool', 'false', 'Persists expanded/collapsed state in LocalStorage keyed by `id`.'],
            ['pinnable', 'bool', 'false', 'Allows pinning child group entries.'],
            ['variant', 'string | null', 'Inherited', 'Style variant override propagated inside the group.'],
            ['density', 'string | null', 'Inherited', 'Density scale override propagated to the trigger button.'],
            ['indicator', 'bool | null', 'Inherited', 'Left active bar indicator toggle for the group trigger.'],
            ['id', 'string | null', 'Slugified `title`', 'Unique group key used for persistence storage.'],
        ],
        'label_props' => [
            ['title', 'string', 'Required', 'Uppercase category divider text displayed above nested items.'],
            ['open', 'bool', 'true', 'Initial expanded visibility state of the labeled section.'],
            ['persist', 'bool', 'false', 'Stores collapsed section visibility preference in LocalStorage.'],
            ['active', 'bool', 'false', 'Highlights label divider when its section contains active context.'],
            ['pinnable', 'bool', 'false', 'Enables pin metadata integration for label items.'],
            ['pinnedContainer', 'bool', 'false', 'Internal flag marking dedicated pinned wrapper behavior.'],
            ['id', 'string | null', 'Slugified `title`', 'Explicit key used for LocalStorage persistence mapping.'],
        ],
        'pinned_history_props' => [
            ['title', 'string', 'Localized', 'Section accordion heading displayed above `<vibe:nav.pinned>` or `<vibe:nav.history>` clones.'],
            ['open', 'bool', 'true', 'Initial open/collapsed state of the pinned or history section.'],
            ['persist', 'bool', 'true', 'Persists accordion collapsed state into LocalStorage alongside `<vibe:nav>` state.'],
            ['id', 'string | null', "`'_pinned'`", 'Section persistence identifier supported on `<vibe:nav.pinned>`.'],
        ],
    ],
];
