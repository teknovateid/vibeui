<?php

return [
    'title' => 'Breadcrumb',
    'badge' => 'Component',
    'group' => 'Navigation & Layout',
    'description' => 'Hierarchical breadcrumb trail with integrated page heading, `#button` action slot, automatic URL-segment inference (`auto`), `wire:navigate` support, and customizable SVG separators.',

    'hero_preview' => [
        'title' => 'Breadcrumb Showcase',
        'page_title' => 'Project Overview',
        'home' => 'Home',
        'workspace' => 'Workspaces',
        'current' => 'Core UI',
        'new_btn' => 'Deploy',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Included by default with Vibe UI; publish editable Breadcrumb templates anytime:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Place `<vibe:breadcrumb.item>` entries inside `<vibe:breadcrumb>`. Pass `:title="false"` to render only the trail without a header.',
        'blade_title' => 'resources/views/example.blade.php',
        'home' => 'Home',
        'docs' => 'Docs',
        'current' => 'Breadcrumb',
    ],

    'basic_usage' => [
        'title' => 'Standard Trail & Page Title',
        'desc' => 'Include a string `title` (and optional `titleTag="p|h1|h2"` + `titleClass`) above the link hierarchy, or `:title="false"` for breadcrumbs alone.',
        'preview_title' => 'With & Without Heading Title',
        'heading' => 'User Management',
        'home' => 'Home',
        'products' => 'Products',
        'category' => 'Electronics',
        'item' => 'Workstation Pro',
    ],

    'button_slot' => [
        'title' => 'Header Actions (`#button` Slot)',
        'desc' => 'Pass primary or secondary triggers into `<x-slot:button>` to right-align page actions next to the breadcrumb heading.',
        'preview_title' => 'Breadcrumb Heading with Action Triggers',
        'export' => 'Export',
        'add_user' => 'Add Member',
    ],

    'icons_separators' => [
        'title' => 'Icons, Wrapping & Custom Separators',
        'desc' => 'Choose `separator` presets (`chevron`, `/`/`slash`, `arrow`, `dot`, or custom text/slot), drop SVG icons into `<vibe:breadcrumb.item>`, or set `wrap` for multi-line trails.',
        'preview_title' => 'Icon Prefixes & Separator Variants',
        'home' => 'Home',
        'orders' => 'Orders',
        'invoice' => 'Invoice #INV-2026',
    ],

    'auto_items' => [
        'title' => 'Auto URL Inference & Data Arrays (`auto` / `items`)',
        'desc' => 'Generate breadcrumbs automatically from the request URI via `:auto="true"` (`routeLabels`, `hideNumericIds`, `homeUrl`) or pass an explicit `$items` array.',
        'blade_title' => 'resources/views/layouts/app.blade.php',
    ],

    'api' => [
        'title' => 'API Reference',
        'desc' => 'Props and slots verified directly from `resources/views/vibe/breadcrumb/*.blade.php`.',
        'main_title' => '<vibe:breadcrumb> Props',
        'item_title' => '<vibe:breadcrumb.item> Props',
        'slots_title' => 'Named Slots',
        'main_props' => [
            ['title', 'string | bool', "config('app.name')", 'Optional heading rendered above the breadcrumb trail (`false` hides the heading).'],
            ['separator', "'chevron' | '/' | 'slash' | 'arrow' | 'dot' | string", "'chevron'", 'Default separator glyph/SVG rendered between nested items.'],
            ['wrap', 'bool', 'false', 'Wraps long trails cleanly onto multiple lines instead of scrolling horizontally.'],
            ['titleClass', 'string | null', 'null', 'Extra CSS classes merged onto the page heading element.'],
            ['titleTag', "'h1'..'h6' | 'div' | 'p' | null", 'Auto (`h1`)', 'HTML heading tag rendered for `title`.'],
            ['auto', 'bool', 'false', 'Automatically constructs breadcrumb segments from `request()->segments()` when empty.'],
            ['items', 'array', '[]', "Array of `['label', 'href', 'active']` entries rendered without manual item tags."],
            ['homeLabel', 'string | null', "Localized (`__('vibe/breadcrumb.home')`)", 'Label used for the root segment when `auto` is enabled.'],
            ['homeUrl', 'string', "'/'", 'Link href for the root breadcrumb item in `auto` mode.'],
            ['routeLabels', 'array', '[]', 'Associative segment/path overrides customizing humanized segment labels in `auto` mode.'],
            ['hideNumericIds', 'bool', 'false', 'Skips pure numeric IDs and UUIDs from inferred segments when `auto` is enabled.'],
        ],
        'item_props' => [
            ['href', 'string | null', 'null', 'Target link destination (omitting renders a muted/active `<span>`).'],
            ['active', 'bool', 'false', 'Marks current active breadcrumb item with semibold foreground styling.'],
            ['separator', 'string | null', 'Inherited', 'Overrides parent `<vibe:breadcrumb separator>` for one transition.'],
            ['navigate', 'bool | null', 'true', 'Enables `wire:navigate` SPA routing (`false` disables Livewire prefetching).'],
            ['wrapperClass', 'string | null', 'null', 'Extra Tailwind CSS classes appended to the parent `<li>` item node.'],
        ],
        'slots' => [
            ['#button (<vibe:breadcrumb>)', 'Named slot placed opposite the page heading for right-aligned CTA controls.'],
            ['#separator (<vibe:breadcrumb> / item)', 'Named slot providing custom separator HTML/SVG icons between items.'],
        ],
    ],
];
