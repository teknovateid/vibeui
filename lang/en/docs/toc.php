<?php

return [
    'title' => 'Table of Contents (TOC)',
    'badge' => 'Component',
    'group' => 'Navigation & Data',
    'description' => 'Sticky documentation Table of Contents featuring automatic DOM heading extraction (`selector` + `levels`), manual `<vibe:toc.item>` slots, Alpine scrollspy tracking, `vibe:toc:ignore` exclusions, and responsive mobile accordions.',

    'hero_preview' => [
        'title' => 'Interactive Table of Contents & Manual Slotted Items',
        'toc_heading' => 'Article Outline',
        'article_h2_1' => '1. Introduction',
        'article_p_1' => 'Automatic DOM scanning collects matching headings synchronously without layout flicker.',
        'article_h3_1' => '1.1 Zero-FOUC Anti-Flicker',
        'article_p_2' => 'Inline pre-hydration ensures visible outline links appear before Alpine finishes booting.',
        'article_h2_2' => '2. Custom Heading Exclusions',
        'article_p_3' => 'Add vibe:toc:ignore onto preview cards so sample titles inside demos are skipped.',
        'manual_intro' => 'Introduction',
        'manual_auth' => 'Authentication Setup',
        'manual_tokens' => 'API Token Scopes',
        'manual_deploy' => 'Production Checklist',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Included by default with Vibe UI; publish editable TOC Blade templates anytime:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Auto-scan an article container via `selector`, or render explicit `<vibe:toc.item>` children inside the default slot.',
        'blade_title' => 'resources/views/article.blade.php',
    ],

    'auto_scan' => [
        'title' => 'Auto DOM Heading Scan (`selector` & `levels`)',
        'desc' => 'Point `selector` to `#article-body` and customize `levels="h2, h3"` to collect headings automatically while ignoring nodes inside `.vibe-toc-ignore` or `[vibe:toc:ignore]`.',
        'preview_title' => 'Scoped Container Heading Scanner',
    ],

    'manual_variants' => [
        'title' => 'Manual `<vibe:toc.item>` Composition, Depth & Rail Variants',
        'desc' => 'Compose nested depth levels (`depth="1"`, `2`, `3`), active link indicators, mobile collapsible accordions, and `:bordered="false"` borderless rails.',
        'preview_title' => 'Bordered vs Borderless Manual Outlines',
        'bordered_label' => 'Default Bordered Rail',
        'borderless_label' => 'Borderless (`:bordered="false"`)',
    ],

    'api' => [
        'title' => 'API Reference',
        'desc' => 'Complete prop and subcomponent specifications verified from `resources/views/vibe/toc/`.',
        'main_title' => '<vibe:toc> Props',
        'item_title' => '<vibe:toc.item> Props',
        'main_props' => [
            ['title', 'string', "__('vibe/toc.title')", 'Uppercase section heading rendered above desktop outline links and inside the mobile drawer trigger.'],
            ['selector', 'string', "'' (falls back to `main`)", 'CSS selector scoping which DOM element is scanned for headings in auto mode.'],
            ['levels', 'string', "'h2, h3'", 'Comma-separated heading selectors extracted automatically when no `$slot` items are supplied.'],
            ['offset', 'int', '40', 'Top scroll offset clearance in pixels when tracking scrollspy and smooth-scrolling to anchors.'],
            ['collapsible', 'bool', 'false', 'Controls responsive accordion collapse affordance on compact viewports.'],
            ['bordered', 'bool', 'true', 'Draws the subtle left hairline border rail along outline items.'],
            ['id', 'string | null', 'auto (`vibe-toc-*`)', 'Unique container ID scoping Alpine scrollspy selectors cleanly when multiple TOCs appear.'],
        ],
        'item_props' => [
            ['href', 'string', "''", 'Hash anchor target ID such as `"#installation"`.'],
            ['depth', 'int', '1', 'Indentation level (`1` top-level `h2`, `2` nested `h3`, `3` deep `h4`).'],
            ['active', 'bool', 'false', 'Marks the initial link active with left border indicator and `font-semibold`.'],
        ],
    ],
];
