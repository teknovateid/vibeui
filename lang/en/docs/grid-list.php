<?php

return [
    'title' => 'Grid List',
    'badge' => 'Component',
    'group' => 'Data & Display',
    'description' => 'Responsive Grid/List view switcher container with zero-FOUC LocalStorage persistence, built-in `<vibe:grid-list.card>` / `.empty` subcomponents, and header/action slots.',

    'hero_preview' => [
        'title' => 'Grid List Showcase',
        'header_title' => 'Active Clusters',
        'badge' => '3 Online',
        'c1_title' => 'Edge Asia South',
        'c1_desc' => 'Singapore • 12ms latency • Healthy',
        'c2_title' => 'Edge Indonesia',
        'c2_desc' => 'Jakarta • 8ms latency • Healthy',
        'c3_title' => 'Edge US West',
        'c3_desc' => 'Oregon • 140ms latency • Healthy',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Included by default with Vibe UI; publish all editable Grid List templates anytime:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Wrap `<vibe:grid-list.card>` items inside `<vibe:grid-list>` with a unique `id`. Defaults to `defaultLayout="list"`.',
        'blade_title' => 'resources/views/example.blade.php',
        'item_a' => 'Billing Engine',
        'item_a_desc' => 'Invoices and recurring payouts.',
        'item_b' => 'Webhook Relay',
        'item_b_desc' => 'Guaranteed event delivery queue.',
    ],

    'basic_usage' => [
        'title' => 'Interactive Grid / List Switching',
        'desc' => 'Toggle between `list` rows and multi-column `grid` cards automatically with built-in `<vibe:button>` controls.',
        'preview_title' => 'Basic Project Catalog',
        'item_title' => 'Repository #',
        'item_desc' => 'Production service repository synced via automated workflows.',
    ],

    'default_layout' => [
        'title' => 'Default Layout (`defaultLayout`)',
        'desc' => 'Specify `defaultLayout="grid"` to open in multi-column mode immediately, or `defaultLayout="list"` for compact rows first.',
        'preview_title' => 'Starting in Grid Mode (`defaultLayout="grid"`)',
    ],

    'header_slot' => [
        'title' => 'Custom `#header` & `#actions` Slots',
        'desc' => 'Inject search inputs, status badges, or filter triggers into `#header` and `#actions` right alongside the built-in layout toggle.',
        'preview_title' => 'Searchable Catalog Header',
        'search_placeholder' => 'Filter nodes...',
        'count_badge' => '4 Active',
        'export_btn' => 'Export',
    ],

    'rich_cards' => [
        'title' => 'Card Header, Actions & Empty States',
        'desc' => 'Compose rich catalog cards with `#actions` and `#footer` slots inside `<vibe:grid-list.card>`, or render centered feedback with `<vibe:grid-list.empty>`.',
        'preview_title' => 'Server Inventory Cards & Empty Feedback',
        'status_active' => 'Running',
        'status_maintenance' => 'Maintenance',
        'view_details' => 'Inspect',
        'empty_title' => 'No Matching Nodes',
        'empty_desc' => 'Clear search criteria or adjust active workspace filters.',
    ],

    'persistence' => [
        'title' => 'Zero-FOUC LocalStorage Persistence',
        'desc' => 'Each `<vibe:grid-list>` reads persisted view preferences inside a tiny inline script before Alpine paints, completely preventing layout flash on page reloads.',
        'blade_title' => 'resources/views/catalog.blade.php',
    ],

    'api' => [
        'title' => 'API Reference',
        'desc' => 'Props and named slots verified directly from `resources/views/vibe/grid-list/*.blade.php`.',
        'main_title' => '<vibe:grid-list> Props',
        'card_title' => '<vibe:grid-list.card> & <vibe:grid-list.item> Props',
        'empty_title' => '<vibe:grid-list.empty> Props',
        'slots_title' => 'Named Slots',
        'main_props' => [
            ['id', 'string', "'default_page'", 'Unique key separating saved layout mode preferences in LocalStorage.'],
            ['title', 'string | null', 'null', 'Optional heading displayed top-left inside the header bar.'],
            ['description', 'string | null', 'null', 'Subtitle copy displayed beneath `title`.'],
            ['badge', 'string | null', 'null', 'Badge label displayed inline beside the heading title.'],
            ['badgeVariant', 'string', "'secondary'", 'Color variant passed to the header `<vibe:badge>`.'],
            ['header', 'string | null', 'null', 'Fallback header string when not providing the named `#header` slot.'],
            ['actions', 'string | null', 'null', 'Fallback actions string when not providing the `#actions` slot.'],
            ['defaultLayout', "'list' | 'grid'", "'list'", 'Initial layout mode when no user preference has been stored yet.'],
            ['gridClasses', 'string', "'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4'", 'Tailwind utility classes applied when active layout is `grid`.'],
            ['listClasses', 'string', "'flex flex-col gap-4'", 'Tailwind utility classes applied when active layout is `list`.'],
            ['showSwitcher', 'bool', 'true', 'Renders the Grid / List view switcher buttons on the top right.'],
        ],
        'card_props' => [
            ['variant', "'default' | 'outline' | 'ghost' | 'flat' | 'muted' | 'elevated' | 'container'", "'default'", 'Card surface theme preset forwarded cleanly to `<vibe:card>`.'],
            ['padding', "'none' | 'sm' | 'default' | 'lg'", "'sm'", 'Inner spacing scale applied around card content.'],
            ['hover', 'bool', 'true', 'Enables subtle elevation and border transitions on hover.'],
            ['title', 'string | null', 'null', 'Optional automatic header title inside the catalog card.'],
            ['titleTag', "'h1'..'h6' | 'div' | 'p' | 'span'", "'h4'", 'Heading tag used when `title` is set (`p` avoids adding preview headings to TOC).'],
            ['description', 'string | null', 'null', 'Optional descriptive subtitle below the card title.'],
        ],
        'empty_props' => [
            ['title', 'string | null', "Localized (`__('vibe/table.no_data')`)", 'Heading rendered inside the centered `<vibe:empty>` spanning all grid columns automatically (`col-span-full`).'],
            ['description', 'string | null', 'null', 'Helpful suggestion text rendered beneath `title`.'],
            ['icon', "'search' | 'inbox' | 'folder' | 'users' | 'file' | 'database' | 'chart' | 'checklist' | null", "'search'", 'Preset icon key forwarded to `<vibe:empty>`.'],
            ['variant', "'default' | 'card' | 'dashed' | 'compact'", "'default'", 'Surface framing preset forwarded to `<vibe:empty>`.'],
            ['size', "'sm' | 'md' | 'lg'", "'md'", 'Spacing and icon proportions forwarded to `<vibe:empty>`.'],
        ],
        'slots' => [
            ['#header (<vibe:grid-list>)', 'Replaces default top-left heading with custom titles, filters, or search inputs.'],
            ['#actions (<vibe:grid-list>)', 'Inserts custom controls next to the Grid / List switcher trigger.'],
            ['#header (<vibe:grid-list.card>)', 'Replaces the card title block with custom thumbnail/header layouts.'],
            ['#actions (<vibe:grid-list.card>)', 'Renders trailing action triggers in the top-right corner of cards.'],
            ['#footer (<vibe:grid-list.card>)', 'Renders bottom metadata/action footer strips on cards.'],
            ['#icon (<vibe:grid-list.empty>)', 'Replaces the default icon preset on empty state screens.'],
            ['#actions (<vibe:grid-list.empty>)', 'Dedicated action slot rendered beneath the empty state copy.'],
        ],
    ],
];
