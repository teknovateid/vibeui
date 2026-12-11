<?php

return [
    'toc' => [
        'title' => 'Table of Contents (TOC)',
        'description' => 'Sticky documentation Table of Contents featuring automatic DOM heading extraction (`selector` + `levels`), manual `<TocLink>` children or `items` arrays, scrollspy highlighting, and responsive mobile accordions.',
        'hero_preview_title' => 'Interactive Table of Contents & Manual Slotted Items',
        'usage' => ['desc' => 'Render `<Toc>` beside long-form articles to scan `selector` headings, pass structured `TocItem[]` arrays, or compose manual `<TocLink>` children. Defaults to `selector="main"`, `levels="h2, h3"`, and `offset={72}`.'],
        'sections' => [
            'auto_scan' => [
                'title' => 'Auto DOM Heading Scan (`selector` & `levels`)',
                'desc' => 'Point `selector` to `#article-body` and customize `levels="h2, h3"` to collect headings automatically while ignoring nodes inside `.vibe-toc-ignore` or `[vibe:toc:ignore]`.',
                'preview_title' => 'Scoped Container Heading Scanner',
            ],
            'items_variants' => [
                'title' => 'Manual `<TocLink>`, `items[]` Composition & Rail Variants',
                'desc' => 'Compose explicit `<TocLink>` children or structured `TocItem[]` entries with nested depth (`1`, `2`, `3`), mobile `collapsible` accordions, and `bordered={false}` borderless rails.',
                'preview_title' => 'Bordered vs Borderless Manual Outlines',
            ],
        ],
        'props' => [
            'title' => 'Uppercase heading rendered with list icon above outline links (and inside mobile trigger).',
            'selector' => 'CSS selector scoping which DOM element is scanned automatically when `items` and `children` are omitted.',
            'levels' => 'Comma-separated heading tags matched during automatic extraction.',
            'offset' => 'Top scroll threshold in pixels used by scroll container / window scrollspy tracking.',
            'collapsible' => 'Renders a collapsible accordion trigger bar on screens below `md`.',
            'bordered' => 'Draws the subtle left hairline border rail along outline items.',
            'items' => 'Explicit array of `TocItem` entries bypassing automatic DOM scanning.',
            'children' => 'Manual `<TocLink>` outline elements rendered directly inside `<Toc>`.',
            'className' => 'Additional Tailwind classes merged onto the outer `<aside>` card.',
        ],
        'propGroups' => [
            'link' => [
                'title' => '<TocLink> Props',
                'desc' => 'Composable link item matching `<vibe:toc.item>` syntax for manual outlines.',
                'props' => [
                    'href' => 'Hash anchor target ID such as `"#installation"`.',
                    'depth' => 'Indentation level (`1` top-level heading, `2` subheading, `3` deep nested section).',
                    'active' => 'Marks the initial link active with left border highlight and `font-semibold`.',
                ],
            ],
            'item' => [
                'title' => '`TocItem` Interface',
                'desc' => 'Structured outline item accepted by `<Toc items={...}>`.',
                'headers' => ['Key', 'Type', 'Notes'],
                'items' => [
                    'id' => 'Target element HTML ID without `#` (used for `#id` anchors and smooth scrolling).',
                    'label' => 'Visible link text rendered inside the outline list.',
                    'depth' => 'Numeric depth level (`1` for primary headings, `2` / `3` indent deeper levels).',
                ],
            ],
        ],
    ],
];
