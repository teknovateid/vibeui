<?php

return [
    'title' => 'Grid',
    'badge' => 'Component',
    'group' => 'Layout & Containers',
    'description' => 'Interactive 12-column dashboard widget grid with bottom-right corner drag resizing, drag-and-drop card reordering, hover lock badges, toolbar reset controls, and LocalStorage persistence.',

    'hero_preview' => [
        'title' => 'Dashboard Grid Showcase',
        'toolbar_title' => 'Telemetry Workspace',
        'toolbar_desc' => 'Drag cards by the grip icon or resize column widths dynamically.',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Included by default with Vibe UI; publish all editable Grid templates anytime:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Place `<vibe:grid.toolbar>` and `<vibe:grid.card>` tiles inside `<vibe:grid>`. Set an explicit `id` when `:persist="true"` is enabled.',
        'blade_title' => 'resources/views/example.blade.php',
        'card_a' => 'Active Users',
        'card_b' => 'Revenue',
    ],

    'showcase' => [
        'title' => 'Interactive Resize, Reorder & Toolbar',
        'desc' => 'Grab the top-left grip indicator (`⠿`) to drag cards across positions, or pull the bottom-right corner resize handle to adjust `colSpan` dynamically with LocalStorage persistence.',
        'preview_title' => 'Full Interactive Dashboard Board',
        'toolbar_title' => 'Executive Overview',
        'toolbar_desc' => 'Rearrange or resize widgets and click Reset Layout anytime.',
        'hint' => 'Tip: Hover over any widget to reveal drag grip and resize affordances.',
    ],

    'resize' => [
        'title' => 'Resizable Width Bounds (`colSpan`, `minColSpan`, `maxColSpan`)',
        'desc' => 'Control default widget column width via `:colSpan`, minimum width via `:minColSpan`, and ceiling via `:maxColSpan`.',
        'preview_title' => 'Constrained Resizing Card',
    ],

    'reorder' => [
        'title' => 'Drag-and-Drop Reordering & Pinned Cards',
        'desc' => 'Drag tiles between slots, or lock fixed widgets via `:reorderable="false"` and/or adjust handle visibility with `dragHandle="hover|visible|hidden"`.',
        'preview_title' => 'Movable & Pinned Card Mix',
    ],

    'lock' => [
        'title' => 'Three Card Lock Modes (`resizable` + `reorderable`)',
        'desc' => 'Combine `:resizable="false"` and `:reorderable="false"` to lock card position, lock column width, or freeze widgets completely with hover lock indicators.',
        'preview_title' => 'Position Locked, Size Locked & Full Lock',
    ],

    'cards' => [
        'user_stats' => 'User Growth',
        'user_stats_desc' => '1,240 new workspaces created this week',
        'recent_orders' => 'Recent Orders',
        'recent_orders_desc' => 'Order #8912 fulfilled cleanly',
        'activity_log' => 'System Latency',
        'metric_revenue' => 'Monthly Revenue',
        'metric_growth' => '+14.2% vs trailing month',
        'resize_drag_instruction' => 'Pull the bottom-right corner grabber to resize between 3 and 8 columns.',
        'resize_flexible_instruction' => 'Starts at 4 columns; expands cleanly across the 12-column row.',
        'reorder_drag_instruction' => 'Drag the card header handle to reorder placement.',
        'reorder_locked_instruction' => 'Pinned card (`:reorderable="false"`): position cannot change.',
        'card_a' => 'Card A (Movable)',
        'card_b' => 'Card B (Pinned)',
        'card_lock_pos' => 'Position Locked',
        'card_lock_size' => 'Size Locked',
        'card_lock_both' => 'Fully Locked',
        'lock_pos_desc' => 'Cannot reorder, width can still resize.',
        'lock_size_desc' => 'Fixed 4 columns, order can swap.',
        'lock_both_desc' => 'Both reorder and resize are disabled.',
    ],

    'empty' => [
        'title' => 'Empty Grid Fallback (<vibe:grid.empty>)',
        'desc' => 'Render `<vibe:grid.empty>` inside `<vibe:grid>` when no cards exist; applies `grid-column: 1 / -1` (`col-span-full`) automatically via `<vibe:empty variant="dashed">`.',
        'preview_title' => 'Full-Span Empty Fallback Inside <vibe:grid>',
        'toolbar_title' => 'Operations Widgets',
        'empty_title' => 'No Dashboard Widgets Configured',
        'empty_desc' => 'Add KPI widgets or connect data sources to populate this board.',
        'action' => 'Add Widget',
    ],

    'api' => [
        'title' => 'API Reference',
        'desc' => 'Props and subcomponents verified from `resources/views/vibe/grid/*.blade.php`.',
        'main_title' => '<vibe:grid> Props',
        'card_title' => '<vibe:grid.card> & <vibe:grid.item> Props',
        'toolbar_title' => '<vibe:grid.toolbar> Props',
        'empty_title' => '<vibe:grid.empty> Props',
        'main_props' => [
            ['id', 'string | null', 'Auto (`vibe-grid-*`)', 'Unique board ID used to key LocalStorage persisted card states.'],
            ['cols', 'int', '12', 'Desktop CSS grid track column count (`--grid-cols`).'],
            ['gap', "'2' | '3' | '4' | '6' | '8'", "'4'", 'Grid track gap preset (`gap-2` through `gap-8`).'],
            ['responsive', 'bool', 'true', 'Applies responsive column stacking rules (`vibe-grid-responsive`) on small screens.'],
            ['persist', 'bool', 'true', 'Automatically saves card order and `colSpan` widths to LocalStorage.'],
            ['resizable', 'bool', 'true', 'Enables bottom-right corner drag resizing across child grid cards.'],
            ['reorderable', 'bool', 'true', 'Enables drag-and-drop reordering across child grid cards.'],
            ['storageKey', 'string | null', 'null', 'Custom LocalStorage key overriding default board ID key.'],
            ['dragHandle', "'hover' | 'visible' | 'hidden' | bool | null", "'hover'", 'Default visibility behavior for header 6-dot drag indicators (`dragIndicator` / `handle` aliases).'],
        ],
        'card_props' => [
            ['id', 'string | null', 'Auto (`card-*`)', 'Unique card key used for layout storage mapping.'],
            ['key', 'string | null', 'null', 'Optional shorthand alias for card `id`.'],
            ['title', 'string | null', 'null', 'Card heading text rendered beside drag handle and lock indicators.'],
            ['titleTag', "'h1'..'h6' | 'div' | 'p' | 'span'", "'h3'", 'HTML heading element rendered for `title` (`p` avoids polluting TOC anchors).'],
            ['description', 'string | null', 'null', 'Concise subtitle rendered beneath `title`.'],
            ['colSpan', 'int', '4', 'Default initial column span width inside the parent grid.'],
            ['rowSpan', 'int', '1', 'Initial CSS grid row span height (`row-span-*`).'],
            ['minColSpan', 'int', '2', 'Minimum column width allowed during drag resizing.'],
            ['maxColSpan', 'int', '12', 'Maximum column width allowed during drag resizing.'],
            ['resizable', 'bool', 'true', 'Allows resizing this card individually (`false` shows size lock indicator).'],
            ['reorderable', 'bool', 'true', 'Allows dragging this card individually (`false` pins position).'],
            ['variant', "'default' | 'outline' | 'flat' | 'elevated'", "'default'", 'Visual surface border and shadow preset for the widget card.'],
            ['padding', "'none' | 'sm' | 'default' | 'lg'", "'default'", 'Inner card spacing density preset.'],
            ['dragHandle', "'hover' | 'visible' | 'hidden' | bool | null", 'Inherited', 'Per-card override controlling drag grip icon visibility (`dragIndicator` / `handle` aliases).'],
        ],
        'toolbar_props' => [
            ['title', 'string | null', 'null', 'Optional toolbar headline rendered on the left side of the board header.'],
            ['description', 'string | null', 'null', 'Optional subtitle line beneath the toolbar headline.'],
            ['showReset', 'bool', 'true', 'Renders the integrated Reset Layout button clearing stored card positions and spans.'],
        ],
        'empty_props' => [
            ['title', 'string | null', 'null', 'Heading text (falls back to localized `No widgets or items yet` when bare).'],
            ['description', 'string | null', 'null', 'Helpful instruction copy below `title`.'],
            ['icon', "'inbox' | 'search' | 'folder' | 'users' | 'file' | 'database' | 'chart' | 'checklist' | null", "'inbox'", 'Preset icon rendered above the heading.'],
            ['variant', "'dashed' | 'default' | 'card' | 'compact'", "'dashed'", 'Container treatment spanning full grid width via `col-span-full`.'],
            ['size', "'sm' | 'md' | 'lg'", "'md'", 'Padding and icon proportions forwarded to `<vibe:empty>`.'],
            ['titleTag', "'h2' | 'h3' | 'h4' | 'p' | 'div'", "'h3'", 'HTML element used for the heading (`p` avoids TOC pollution in demos).'],
        ],
    ],
];
