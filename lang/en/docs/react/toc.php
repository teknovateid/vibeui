<?php

return [
    'toc' => [
        'title' => 'Table of Contents (TOC)',
        'description' => 'Sticky outline navigation supporting automatic DOM heading scanning, explicit `items` arrays, scrollspy highlighting, and responsive mobile accordions.',
        'usage' => ['desc' => 'Render `<Toc>` beside long-form articles or documentation pages to scan `selector` headings or pass structured `TocItem[]` arrays. Defaults to `selector="main"`, `levels="h2, h3"`, and `offset={72}`.'],
        'sections' => [
            'items_variants' => ['title' => 'Explicit `items`, Mobile `collapsible` & `bordered` Rail', 'desc' => 'Provide an explicit `items` array for static/inertia routes, toggle the left hairline border with `bordered`, and enable `collapsible` for a compact mobile accordion.'],
        ],
        'props' => [
            'title' => 'Uppercase heading rendered above outline links (and inside mobile trigger button).',
            'selector' => 'CSS selector scoping which DOM element is scanned automatically when `items` is omitted.',
            'levels' => 'Comma-separated heading tags matched during automatic extraction.',
            'offset' => 'Top scroll threshold in pixels used by the viewport scrollspy listener.',
            'collapsible' => 'Renders a collapsible accordion trigger bar on screens below `lg`.',
            'bordered' => 'Displays the thin vertical hairline rail along the left edge of items.',
            'items' => 'Explicit array of `TocItem` entries bypassing automatic DOM scanning.',
            'className' => 'Additional Tailwind classes merged onto the `<aside>` container.',
        ],
        'propGroups' => [
            'item' => [
                'title' => '`TocItem` Interface',
                'desc' => 'Structured outline item accepted by `<Toc items={...}>`.',
                'headers' => ['Key', 'Type', 'Notes'],
                'items' => [
                    'id' => 'Target element HTML ID without `#` (used for `#id` anchors and `scrollToHeading`).',
                    'label' => 'Visible link text rendered inside the outline list.',
                    'depth' => 'Numeric heading level (`2` for top-level headings, `3+` indents child items).',
                ],
            ],
        ],
    ],
];
