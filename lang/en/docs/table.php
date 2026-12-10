<?php

return [
    'title' => 'Table',
    'badge' => 'Component',
    'group' => 'Data & Navigation',
    'description' => 'Responsive compound data table suite with 4 visual variants (`default`, `striped`, `bordered`, `flush`), dense mode, sticky headers, sortable columns, Shift+Click / Shift+Drag row selection, and empty states.',

    'hero_preview' => [
        'title' => 'Table Showcase',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Included by default with Vibe UI; publish all editable Table templates anytime:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Compose `<vibe:table.header>`, `<vibe:table.column>`, `<vibe:table.rows>`, `<vibe:table.row>`, and `<vibe:table.cell>` inside `<vibe:table>`.',
        'blade_title' => 'resources/views/example.blade.php',
        'col_name' => 'Name',
        'col_email' => 'Email',
        'col_role' => 'Role',
        'sample_role' => 'Administrator',
    ],

    'basic_usage' => [
        'title' => 'Structured Data Rows',
        'desc' => 'Render clean tabular data pairing aligned columns, semantic status badges, and row actions inside `<vibe:table>`.',
        'preview_title' => 'Basic Team Roster Table',
    ],

    'columns' => [
        'name' => 'Name',
        'email' => 'Email',
        'role' => 'Role',
        'status' => 'Status',
        'actions' => 'Actions',
    ],

    'sample_data' => [
        'roles' => [
            'admin' => 'Administrator',
            'editor' => 'Editor',
            'member' => 'Member',
            'developer' => 'Developer',
            'designer' => 'UI Designer',
            'manager' => 'Product Manager',
            'viewer' => 'Viewer',
        ],
        'statuses' => [
            'active' => 'Active',
            'inactive' => 'Inactive',
            'pending' => 'Pending',
            'offline' => 'Offline',
        ],
    ],

    'variants' => [
        'title' => 'Visual Variants (`default`, `striped`, `bordered`, `flush`)',
        'desc' => 'Customize row striping and borders via `variant`: `default` (horizontal dividers), `striped` (alternating row fill), `bordered` (full cell grid borders), or `flush` (borderless container).',
        'preview_title' => 'Table Visual Variants',
        'default' => 'Default (Clean Divider)',
        'striped' => 'Striped (Zebra Rows)',
        'bordered' => 'Bordered (Full Grid)',
        'flush' => 'Flush (Frameless)',
        'product' => 'Product',
        'category' => 'Category',
        'price' => 'Price',
        'keyboard' => 'Mechanical Keyboard',
        'mouse' => 'Wireless Mouse',
        'monitor' => '4K Monitor 27"',
        'cat_accessories' => 'Accessories',
        'cat_display' => 'Display',
    ],

    'dense' => [
        'title' => 'Dense Density (`dense`) & Table Footer',
        'desc' => 'Add `:dense="true"` (`dense`) to tighten cell padding for high-volume datasets, paired with `<vibe:table.footer>` summary totals.',
        'preview_title' => 'Compact Invoice Ledger',
        'invoice' => 'Invoice #',
        'date' => 'Date',
        'client' => 'Client',
        'amount' => 'Amount',
        'total' => 'Total',
    ],

    'sortable' => [
        'title' => 'Sortable Column Headers (`sortable`)',
        'desc' => 'Add `sortable` to `<vibe:table.column>` with optional `sorted` and `direction="asc|desc"` to wire client-side click sorting via `table.js`.',
        'preview_title' => 'Interactive Sortable Headers',
        'department' => 'Department',
        'performance' => 'Performance',
        'dept_engineering' => 'Engineering',
        'dept_product' => 'Product',
        'dept_design' => 'Design',
    ],

    'selection' => [
        'title' => 'Shift+Click / Shift+Drag Row Selection (`selectable`)',
        'desc' => 'Add `selectable` on `<vibe:table>` alongside `<vibe:checkbox vibe:table:select-all>` and unique `value` attributes per `<vibe:table.row>` to enable Shift+Click range selection, Shift+Drag box sweeps, and `vibe-table-selection-change` event telemetry.',
        'preview_title' => 'Selectable Rows & Batch Checkbox Sync',
        'user' => 'User',
        'plan' => 'Plan',
        'action' => 'Action',
        'selected_badge' => '(Selected)',
        'edit' => 'Edit',
        'shift_hint' => 'Tip: Hold Shift + click or Shift + drag across rows to multi-select/deselect.',
        'selected_count' => 'selected',
        'select_all_rows' => 'Select all rows',
        'select_row' => 'Select :name',
    ],

    'empty_state' => [
        'title' => 'Empty State (<vibe:table.empty>)',
        'desc' => 'Render `<vibe:table.empty>` inside `<vibe:table.rows>` to present clean search zero-result messaging and optional CTA triggers.',
        'preview_title' => 'Empty Dataset Feedback',
        'stock' => 'Stock',
        'empty_title' => 'No Records Found',
        'empty_desc' => 'Try broadening your search filters or create a new entry.',
        'clear_filters' => 'Clear Filters',
    ],

    'api' => [
        'title' => 'API Reference',
        'desc' => 'Props, subcomponents, and selection events verified directly from `resources/views/vibe/table/*.blade.php`.',
        'main_title' => '<vibe:table> Props',
        'header_title' => '<vibe:table.header> Props',
        'column_title' => '<vibe:table.column> Props',
        'row_title' => '<vibe:table.row> Props',
        'cell_title' => '<vibe:table.cell> Props',
        'empty_title' => '<vibe:table.empty> Props',
        'slots_title' => 'Subcomponents & Named Slots',
        'events_title' => 'Custom Events',
        'events_headers' => ['Event Name', 'Detail Payload', 'Description'],
        'main_props' => [
            ['variant', "'default' | 'striped' | 'bordered' | 'flush'", "'default'", 'Surface border and alternating row stripe style preset.'],
            ['dense', 'bool', 'false', 'Applies compact vertical and horizontal padding (`py-2 px-3 text-xs`).'],
            ['hoverable', 'bool', 'true', 'Applies `--table-row-hover` row highlight transition on pointer hover.'],
            ['caption', 'string | null', 'null', 'Optional accessible `<caption>` text rendered beneath the table.'],
            ['containerClass', 'string | null', 'null', 'Additional CSS classes appended to the outer `vibe-table-wrapper` container.'],
            ['selectable', 'bool', 'false', 'Enables Shift+Click & Shift+Drag batch selection synced with `<vibe:checkbox>` rows.'],
        ],
        'header_props' => [
            ['sticky', 'bool', 'false', 'Pins header row (`sticky top-0 bg-table-header z-10`) inside scrollable wrappers.'],
        ],
        'column_props' => [
            ['align', "'left' | 'center' | 'right'", "'left'", 'Horizontal text alignment inside the `<th>` header cell.'],
            ['sortable', 'bool', 'false', 'Renders interactive sort toggle button invoking `window.vibeSortTable(this)`.'],
            ['sorted', 'bool', 'false', 'Marks column as actively sorted (`is-sorted-asc` / `is-sorted-desc`).'],
            ['direction', "'asc' | 'desc' | null", 'null', 'Initial `aria-sort` direction icon displayed when `sorted` is true.'],
        ],
        'row_props' => [
            ['selected', 'bool', 'false', 'Applies highlighted primary tint background marking row selection.'],
            ['clickable', 'bool', 'false', 'Applies `cursor-pointer` and active press feedback on interactive rows.'],
            ['value', 'string | null', 'null', 'Unique row identifier (`vibe:table:value`) reported by `vibe-table-selection-change`.'],
        ],
        'cell_props' => [
            ['align', "'left' | 'center' | 'right'", "'left'", 'Horizontal text alignment applied to the `<td>` cell.'],
            ['variant', "'default' | 'strong' | 'muted'", "'default'", 'Text weight and contrast preset (`strong` bold foreground vs `muted`).'],
            ['nowrap', 'bool', 'false', 'Applies `whitespace-nowrap` preventing cell copy line breaks.'],
        ],
        'empty_props' => [
            ['title', 'string', "Localized (`__('vibe/table.no_data')`)", 'Heading message rendered centered inside the empty table row.'],
            ['description', 'string | null', 'null', 'Optional supporting explanation text below `title`.'],
            ['colspan', 'int', '100', 'HTML `colspan` attribute spanning all columns across `<vibe:table.empty>`.'],
        ],
        'slots' => [
            ['<vibe:table.rows>', 'Semantic `<tbody>` wrapper applying `divide-table-border` horizontal row borders.'],
            ['<vibe:table.footer>', 'Semantic `<tfoot>` wrapper styled with `bg-table-footer` summary styling.'],
            ['#icon (<vibe:table.empty>)', 'Named slot replacing the default magnifying glass illustration inside empty states.'],
        ],
        'events' => [
            ['vibe-table-selection-change', '{ values }', 'Dispatched whenever selectable rows change selection via checkboxes, Shift+Click, or Shift+Drag.'],
        ],
    ],
];
