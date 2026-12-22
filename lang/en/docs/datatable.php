<?php

return [
    'title' => 'DataTable',
    'badge' => 'Component',
    'group' => 'Data & Navigation',
    'description' => 'High-performance server-side data table powered by Rappasoft and completely redesigned with Vibe UI theme tokens. Features debounced live search, multi-column sorting, dynamic column visibility, bulk actions, column filters, footer summary rows, bordered and zebra/striped modes, and seamless pagination.',

    'common' => [
        'preview_component' => 'Preview Component',
        'livewire_component' => 'Livewire Component',
        'home' => 'Home',
        'docs' => 'Docs',
    ],

    'hero_preview' => [
        'title' => 'Featured DataTable Preview',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Publish `<vibe:datatable>`, `VibeDataTableComponent`, `EditableColumn`, and Rappasoft theme views via the Artisan CLI.',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Render any `VibeDataTableComponent` subclass via `<vibe:datatable :component="..." />`.',
        'blade_title' => 'Basic DataTable',
    ],

    'code' => [
        'blade_call_1' => 'Approach 1: Using Vibe UI Tag Helper (Recommended)',
        'blade_call_2' => 'Or using Livewire kebab-case alias string',
        'blade_call_3' => 'Approach 2: Using Native Livewire Tag',
        'blade_call_4' => 'Approach 3: Using Classic Blade Directive',
        'prop_forwarding_1' => 'Forwarding id and status parameters to the Livewire component',
        'prop_forwarding_2' => 'Adding a custom wrapper styling class',
        'bordered_1' => 'Approach 1: Using Utility Class (Clean & Convenient)',
        'bordered_2' => 'Approach 2: Using Boolean "bordered" Attribute',
        'bordered_3' => 'Approach 3: Using Component with PHP Class Configuration',
        'comment_bordered_enabled' => 'Enable full borders on every row & column cell',
        'striped_1' => 'Approach 1: Using the variant Attribute ("zebra" or "striped")',
        'striped_2' => 'Approach 2: Using the Boolean Attribute or Utility Class',
        'striped_3' => 'Approach 3: Combining Striped + Bordered Together',
        'striped_4' => 'Approach 4: Using Component with PHP Class Configuration',
        'comment_striped_enabled' => 'Enable alternating zebra / striped row shading',
        'comment_default_sort' => 'Default sorting order',
        'comment_export_csv' => 'Export selected rows to CSV file',
        'comment_delete_selected' => 'Delete selected rows',
        'comment_clear_selected' => 'Clear row selections after action completes',
        'comment_secondary_header' => 'Enable secondary header row for per-column search',
        'comment_footer_status' => 'Enable table footer row',
        'comment_header_as_footer' => 'Mirror column headers as footer row at the bottom of the table',
        'comment_large_dataset' => 'Set per-page options up to 250 rows with 50 rows by default',
        'placeholder_id' => 'ID...',
        'placeholder_name' => 'Search name...',
        'placeholder_email' => 'Search email...',
        'filter_all_domains' => 'All Domains',
        'blade_call_lazy' => 'Method 1: Using Tag Helper with Boolean "lazy" Attribute',
        'blade_call_binding' => 'Method 2: Using Dynamic Boolean Binding (:lazy)',
        'blade_call_native_lazy' => 'Method 3: Using Native Livewire Tag with lazy Attribute',
        'comment_placeholder' => 'Custom loading placeholder view before table enters the viewport',
        'comment_custom_bulk_actions_view' => 'Customize bulk action buttons / view (optional)',
        'loading_text' => 'Loading table data...',
    ],

    'how_to_call' => [
        'title' => 'Calling DataTable',
        'desc' => 'DataTable components in Vibe UI are built on Livewire, providing versatile and flexible ways to invoke and render them within your Blade views:',
        'vibe_tag' => [
            'title' => 'Using the <vibe:datatable> Tag Helper',
            'desc' => 'The cleanest and recommended way in the Vibe UI ecosystem. Accepts either a Fully Qualified Class Name (FQCN) or a Livewire alias string:',
        ],
        'livewire_tag' => [
            'title' => 'Using the Native <livewire:...> Tag',
            'desc' => 'If you prefer standard Livewire tag syntax, you can invoke your table directly using its kebab-case component alias:',
        ],
        'blade_directive' => [
            'title' => 'Using the @livewire Directive',
            'desc' => 'The classic Blade directive `@livewire(...)` is also fully supported with either class names or aliases:',
        ],
        'prop_forwarding' => [
            'title' => 'Passing Properties & Parameters (Prop Forwarding)',
            'desc' => 'Any extra HTML attributes or props specified on `<vibe:datatable>` will be automatically forwarded to the underlying Livewire component:',
        ],
    ],

    'basic_usage' => [
        'title' => 'Basic Usage',
        'desc' => 'Basic DataTable implementation by extending `VibeDataTableComponent`. Provides interactive column sorting and debounced live search out of the box.',
        'preview_title' => 'Preview: Basic DataTable',
        'livewire_title' => 'Livewire Component',
        'livewire_desc' => 'Complete PHP class code calling `parent::configure()` and defining model queries via `builder()`.',
    ],

    'bordered' => [
        'title' => 'Bordered Table',
        'desc' => 'Displays vertical and horizontal divider borders on every header (`<th>`) and data (`<td>`) cell. Activate immediately with `class="border"` or `bordered` on the Blade tag, or call `$this->setBorderedEnabled()` inside your PHP class.',
        'preview_title' => 'Preview: Bordered DataTable',
        'livewire_title' => 'Livewire Component',
        'livewire_desc' => 'Complete PHP class code calling `setBorderedEnabled()` or `setBorderedStatus(true)` inside `configure()`.',
    ],

    'striped' => [
        'title' => 'Zebra / Striped Table',
        'desc' => 'Applies subtle alternating row shading on even body rows (`<tbody>` `tr:nth-child(even)`) for easier scanning across wide tables while preserving hover and selection highlights. Activate via <code class="font-mono text-xs">variant="zebra"</code> / <code class="font-mono text-xs">variant="striped"</code>, `striped` / `zebra`, or `class="striped"`, or via `$this->setVariant(\'zebra\')` / `$this->setStripedEnabled()` / `$this->setZebraEnabled()`. Composes cleanly with `bordered`.',
        'preview_title' => 'Preview: Zebra / Striped DataTable',
        'livewire_title' => 'Livewire Component',
        'livewire_desc' => 'Complete PHP class code calling `setVariant(\'zebra\')`, `setStripedEnabled()`, or `setZebraEnabled()` inside `configure()`.',
    ],

    'columns' => [
        'title' => 'Column Customization & Action Buttons',
        'desc' => 'Display formatted data (such as avatar badges or dates) and action buttons (Edit, Delete) on each row using the `format()` and `html()` methods.',
        'preview_title' => 'Preview: Custom Columns & Action Buttons',
        'livewire_title' => 'Livewire Component',
        'livewire_desc' => 'Complete PHP class code with custom badge columns and row action buttons using `<vibe:button>`.',
    ],

    'editable_columns' => [
        'title' => 'Inline Editable Columns (EditableColumn)',
        'desc' => 'Turn any DataTable cell into an interactive click-to-edit input, select dropdown, or date picker directly using <code class="font-mono text-xs">EditableColumn::make()</code> (or `$this->editableColumn()`). Editor templates are automatically shared per column so multi-row tables stay lightweight. See full options in <a href=":editable_url" class="text-primary underline underline-offset-2 font-medium">Editable Docs</a>.',
        'preview_title' => 'Preview: Inline Editable DataTable',
        'livewire_title' => 'Livewire Component',
        'livewire_desc' => 'Complete `DemoEditableTable` class using `EditableColumn` for text, email, and searchable buttonless select cells connected to `updateCell()`. Pass `->native()` to fall back to minimal native HTML controls.',
    ],

    'collapse_always' => [
        'title' => 'Collapsible Detail Rows (collapseAlways)',
        'desc' => 'Keep the primary table compact across all screen widths by collapsing secondary columns (`Username`, `Phone`, `Verification`, `Joined At`) into an expandable detail drawer via `->collapseAlways()`. Click any row chevron button to inspect full details cleanly.',
        'preview_title' => 'Preview: Collapsible Detail Rows (collapseAlways)',
        'livewire_desc' => 'Complete `DemoCollapseAlwaysTable` class displaying 4 primary columns while folding secondary fields into the Vibe-themed collapsible detail drawer on every viewport.',
    ],

    'context_menu' => [
        'title' => 'Row Context Menu (Right-Click)',
        'desc' => 'Attach a single shared `<vibe:context.menu>` across every DataTable row directly from `VibeDataTableComponent`. Enable with `$this->setContextMenuEnabled()` (or `$this->contextMenu = true`), customize row payload in `contextData($row)`, and define items in `contextMenu()`. See more in <a href=":context_url" class="text-primary underline underline-offset-2 font-medium">Context Menu Docs</a>.',
        'preview_title' => 'Preview: Right-Click Any Row',
        'livewire_title' => 'Livewire Component',
        'livewire_desc' => 'Complete `DemoContextMenuTable` class defining `contextData($row)` and `contextMenu()` for cursor-anchored row actions including confirmed delete.',
    ],

    'bulk_actions' => [
        'title' => 'Bulk Actions',
        'desc' => 'Enables users to select multiple or all rows using checkboxes—or hold **Shift + Click** (single row) or **Shift + Drag** (range)—then execute batch actions such as CSV export or bulk delete. By default, bulk actions are automatically presented as a sleek **Button Group**.',
        'preview_title' => 'Preview: Bulk Actions',
        'livewire_title' => 'Livewire Component',
        'livewire_desc' => 'Complete PHP class code defining `setBulkActions()` and bulk action handler methods.',
        'custom_title' => 'Custom Bulk Actions View (bulkActionsView)',
        'custom_desc' => 'By default, Vibe UI renders bulk actions as a cohesive Button Group using `<vibe:button.group>` and `<vibe:button.delete>`. To customize the design, add bespoke buttons, or adjust count badges, override `bulkActionsView(): ?string` in your DataTable class (similar to `contextMenu()` or `placeholder()`).',
    ],

    'column_search' => [
        'title' => 'Per-Column Search',
        'desc' => 'Embed search inputs directly beneath column headers using `secondaryHeader`, allowing users to filter rows independently by ID, name, or email.',
        'preview_title' => 'Preview: Per-Column Search',
        'livewire_title' => 'Livewire Component',
        'livewire_desc' => 'Complete PHP class code with bound public properties, `setSecondaryHeaderStatus(true)`, and conditional `when()` queries.',
    ],

    'footer_column_search' => [
        'title' => 'Per-Column Search (Footer)',
        'desc' => 'Place per-column search inputs at the bottom of the table (`<tfoot>`) instead of beneath headers using `->footer(...)` and `$this->setFooterStatus(true)`.',
        'preview_title' => 'Preview: Per-Column Search (Footer)',
        'livewire_title' => 'Livewire Component',
        'livewire_desc' => 'Complete PHP class code calling `setFooterStatus(true)` inside `configure()` and closure callbacks on column definitions.',
    ],

    'filters' => [
        'title' => 'Custom Popover Filters',
        'desc' => 'Add toolbar popover filters to refine data by criteria such as email domains, status, or date ranges.',
        'preview_title' => 'Preview: Custom Popover Filters',
        'livewire_title' => 'Livewire Component',
        'livewire_desc' => 'Complete PHP class code with the `filters()` method using `SelectFilter`.',
    ],

    'footer_calc' => [
        'title' => 'Column Footer & Summary Calculations',
        'desc' => 'Display summary calculation rows at the bottom of the table (`<tfoot>`), such as total counts, numeric sums, or statistical averages.',
        'preview_title' => 'Preview: Column Footer & Summary Calculations',
        'livewire_title' => 'Livewire Component',
        'livewire_desc' => 'Complete PHP class code calling `setFooterStatus(true)` and closure callbacks with `footer()`.',
    ],

    'header_as_footer' => [
        'title' => 'Header as Footer (Use Header as Footer)',
        'desc' => 'Mirror column headers at the bottom of the table (`<tfoot>`) with matching styling for lengthy datasets.',
        'preview_title' => 'Preview: Header as Footer',
        'livewire_title' => 'Livewire Component',
        'livewire_desc' => 'Add `setUseHeaderAsFooterStatus(true)` within the `configure()` method.',
    ],

    'performance' => [
        'title' => 'Large Dataset Performance',
        'desc' => 'Demonstrates server-side DataTable speed across thousands of records with page sizes from 25 up to 250 records per page.',
        'preview_title' => 'Preview: Large Dataset Performance',
        'livewire_title' => 'Livewire Component',
        'livewire_desc' => 'Complete PHP component with large per-page options (`25, 50, 100, 250`), default 50 rows per page, and multi-column sorting.',
    ],

    'lazy_loading' => [
        'title' => 'Lazy Loading (Performance Optimization)',
        'desc' => 'Use the `lazy` attribute on `<vibe:datatable>` to defer table booting and database queries until the component enters the viewport (Intersection Observer).',
        'preview_title' => 'Preview: Lazy Loading DataTable',
        'syntax_title' => 'Usage Syntax',
        'benefits_title' => 'Key Benefits of Lazy Loading',
        'card_1_title' => 'Save Database Queries',
        'benefit_1' => 'Avoid executing `COUNT(*)` or `SELECT` queries until the table is scrolled into view.',
        'card_2_title' => 'Fast First Paint',
        'benefit_2' => 'Reduces initial HTML payload and speeds up browser DOM rendering.',
        'card_3_title' => 'Multi-Table View',
        'benefit_3' => 'Ideal for analytics dashboards, tabbed views, or pages displaying multiple data tables.',
        'placeholder_title' => 'Custom Loading Placeholder (Optional)',
        'placeholder_desc' => 'Vibe UI provides a built-in skeleton table shimmer in `VibeDataTableComponent` to prevent CLS. Override `placeholder()` in your DataTable class for custom loading markup.',
    ],

    'reorder_resize' => [
        'title' => 'Column Resize, Reorder & Density',
        'desc' => 'Enable opt-in column width resizing, header drag/keyboard & toolbar column reordering, density switching (`compact | default | relaxed`), and `localStorage` width persistence via `VibeDataTableComponent` fluent methods.',
        'preview_title' => 'Preview: Resizable, Reorderable & Density Controls',
        'livewire_title' => 'Livewire Component',
        'livewire_desc' => 'Chain `setResizableColumnsEnabled()`, `setColumnReorderEnabled()`, `setDensityToggleEnabled()`, and `setLayoutStorageKey()` inside `configure()`.',
    ],

    'sticky_pinned' => [
        'title' => 'Sticky Header, Scrollable Body, Sticky Footer & Pinned Columns',
        'desc' => 'Keep toolbar search and pagination fixed outside while scrolling strictly within the table container via `setStickyHeaderEnabled()`, `setStickyFooterEnabled()`, `setTableMaxHeight()`, and frozen left/right columns via `setPinnedColumns()`.',
        'preview_title' => 'Preview: Sticky Header/Footer & Pinned Left/Right Columns',
        'livewire_title' => 'Livewire Component',
        'livewire_desc' => 'Chain `setStickyHeaderEnabled()`, `setStickyFooterEnabled()`, `setTableMaxHeight(\'320px\')`, and `setPinnedColumns([\'id\' => \'left\', \'name\' => \'left\', \'created_at\' => \'right\'])` inside `configure()`.',
    ],

    'full_spec' => [
        'title' => 'Full-Spec Enterprise DataTable (All-in-One)',
        'desc' => 'Production blueprint combining zebra rows, debounced global search, per-column search (`secondaryHeader`), toolbar popover filters (`email_verified_at` & domain), inline editable columns, database-persisted Detail & Edit modals, right-click row context menu, floating bulk dock (real CSV export, bulk status toggle, Select All & Shift+Drag), safe delete demo, dynamic column selector, footer summary metrics, and lazy loading.',
        'preview_title' => 'Preview: Full-Spec Enterprise DataTable',
        'livewire_title' => 'Livewire Component (Full-Spec)',
        'livewire_desc' => 'Complete `DemoFullSpecTable` and `full-spec-modals.blade.php` combining `setVariant(\'zebra\')`, `setSecondaryHeaderStatus(true)`, `setFooterStatus(true)`, `setBulkActions()` with real CSV export and `email_verified_at` toggling, `setContextMenuEnabled()`, Detail/Edit modals via `after-wrapper`, `filters()`, and `EditableColumn`.',
        'features' => [
            'Zebra Rows',
            'Context Menu (Right-Click)',
            'Per-Column Search',
            'Popover Filters (DB)',
            'Inline Editable',
            'Detail & Edit Modals',
            'Real CSV Export',
            'Floating Bulk Dock',
            'Shift+Drag Select',
            'Select All Pages',
            'Footer Summary',
            'Safe Delete Demo',
        ],
    ],

    'api_reference' => [
        'title' => 'API Reference & Configuration',
        'desc' => 'Complete reference for `VibeDataTableComponent::configure()` methods, `EditableColumn` fluent builders, and `<vibe:datatable>` component props and slots.',
        'configure_table' => [
            'title' => 'Common configure() Methods (`VibeDataTableComponent`)',
            'method_col' => 'Method',
            'desc_col' => 'Description',
            'methods' => [
                'parent_configure' => 'Must be called first to load Vibe UI theme and styling tokens.',
                'set_primary_key' => 'Specifies the unique model primary key for row selection and data identification.',
                'set_bordered_enabled' => 'Enables full border dividers around every cell.',
                'set_striped_enabled' => 'Enables alternating zebra / striped row shading (aliases: `setZebraEnabled()`, `setStripedStatus(bool)`). Composes with `setBorderedEnabled()`.',
                'set_variant' => 'Applies visual preset (`default`, `striped`, `zebra`, or `bordered`). Chain `setBorderedEnabled()->setStripedEnabled()` to combine both.',
                'set_default_sort' => 'Sets initial default sort column and direction.',
                'set_bulk_actions' => 'Defines mass checkbox row actions (e.g. CSV export or bulk delete). Automatically enables `Shift + Click` & `Shift + Drag` selection.',
                'set_select_all_enabled' => 'Pre-selects every row across all pages on mount (`$this->selectAll = true`). Leave disabled by default so users opt in via Select All.',
                'set_drag_select_disabled' => 'Disables `Shift + Click` / `Shift + Drag` mouse selection even when bulk actions are enabled.',
                'bulk_actions_view' => 'Overrides the default Button Group bulk actions layout with custom HTML/Blade markup.',
                'set_context_menu_enabled' => 'Enables right-click row context menu (`<vibe:context.menu>`) configured via `contextData($row)` and `contextMenu()`.',
                'set_context_menu_width' => 'Sets dropdown width token for the row context menu (e.g. `48` or `56`).',
                'set_secondary_header_status' => 'Enables secondary header row directly below column titles for per-column search inputs.',
                'set_footer_status' => 'Enables table footer row for aggregation / totals.',
                'set_use_header_as_footer_status' => 'Reuses header column titles as the table footer.',
                'set_search_debounce' => 'Sets debounce delay (in milliseconds) for live search queries.',
                'set_per_page_accepted' => 'Available options in the pagination per-page dropdown.',
                'set_column_select_status' => 'Enables interactive selector button to dynamically toggle column visibility.',
                'set_collapsing_columns_enabled' => 'Explicitly enables expandable row detail sections for `collapseAlways()`, `collapseOnTablet()`, and `collapseOnMobile()` columns (enabled by default).',
                'set_resizable_columns_enabled' => 'Enables opt-in `<colgroup>` column width resizing with pointer capture, keyboard navigation, and double-click reset.',
                'set_column_reorder_enabled' => 'Enables header drag/keyboard column reordering and Up/Down/Reset controls inside the Columns selector dropdown.',
                'set_density_toggle_enabled' => 'Shows a compact Density switcher (`compact | default | relaxed`) inside the DataTable toolbar.',
                'set_density' => 'Sets the initial row density (`compact`, `default`, or `relaxed`).',
                'set_layout_storage_key' => 'Persists resized column widths in `localStorage` under `<key>:widths` across reloads and Livewire morphs.',
                'set_sticky_header_enabled' => 'Pins `<thead>` inside the DataTable scroll container while keeping toolbar controls and pagination outside.',
                'set_sticky_footer_enabled' => 'Pins `<tfoot>` summary or header-as-footer row cleanly to the bottom of the scroll viewport.',
                'set_table_max_height' => 'Sets bounded `--vibe-table-max-height` on `.vibe-datatable-wrapper` so only table rows scroll vertically (`overflow: auto`).',
                'set_pinned_columns' => 'Pins column slugs/fields horizontally to `left` or `right` (auto-pinning bulk checkbox column left when left pins are active).',
                'set_empty_message' => 'Sets custom heading text shown inside the DataTable `<vibe:empty>` row when no records match.',
                'set_empty_description' => 'Overrides the supporting description rendered inside the DataTable `<vibe:empty>` fallback row.',
                'set_empty_icon' => 'Chooses an icon preset (`search`, `inbox`, `database`, `users`, `file`, etc.) for the DataTable `<vibe:empty>` row.',
                'editable_column' => 'Shortcut helper in `VibeDataTableComponent` to build an inline `EditableColumn` instance.',
            ],
        ],
        'collapse_table' => [
            'title' => 'Collapsible Column Methods (`Column`)',
            'method_col' => 'Method',
            'desc_col' => 'Description',
            'methods' => [
                'collapse_always' => 'Always hides the column from the main table row on every screen width and moves its value inside the expandable row details panel.',
                'collapse_on_tablet' => 'Collapses the column into the expandable details panel below desktop (`< lg`) breakpoints.',
                'collapse_on_mobile' => 'Collapses the column into the expandable details panel on small mobile (`< md`) viewports.',
            ],
        ],
        'editable_table' => [
            'title' => 'EditableColumn Fluent Methods (`EditableColumn`)',
            'method_col' => 'Method',
            'desc_col' => 'Description',
            'methods' => [
                'make' => 'Creates an inline-editable column bound to a model field (or computed name if `$from` is omitted).',
                'type' => 'Sets the built-in editor type (`text`, `email`, `date`, `datetime`, `time`, `textarea`, `select`).',
                'select' => 'Converts the cell into an inline `<vibe:select>` editor using the provided array or `Closure` options.',
                'native' => 'Renders native browser `<select>` / `<input>` controls instead of shared rich Vibe widget templates for extreme row scale.',
                'wire_save' => 'Specifies the Livewire method (default `updateCell`) invoked on blur/change with `($id, $field, $value)`.',
                'wire_params' => 'Overrides positional arguments passed before the updated value when invoking `wireSave`.',
                'url' => 'Attaches a direct REST shorthand URL (`PATCH` by default) to save edits via AJAX instead of Livewire.',
                'value_using' => 'Customizes how raw editor initial values are resolved for each model row.',
                'display_using' => 'Formats idle cell trigger display text (or returns a label from a closure/format string) separately from the raw editor value.',
            ],
        ],
        'props_table' => [
            'title' => 'Component Props (`<vibe:datatable>`)',
            'props' => [
                'component' => 'FQCN Livewire component class (e.g. `App\\Livewire\\DemoBasicTable::class`) or kebab-case Livewire alias.',
                'variant' => 'Visual table preset: `default`, `striped`, `zebra`, or `bordered`.',
                'bordered' => 'Enables full cell divider borders on every `<th>` and `<td>` directly from Blade.',
                'striped' => 'Enables alternating striped row shading directly from Blade.',
                'zebra' => 'Alias for `striped` enabling alternating zebra row shading directly from Blade.',
                'lazy' => 'Enables Intersection Observer lazy loading so the Livewire table boots when entering the viewport.',
            ],
        ],
        'slots_table' => [
            'title' => 'Slots (`<vibe:datatable>`)',
            'items' => [
                'default' => 'Optional slot content when `<vibe:datatable>` is used as a styled custom table layout wrapper without `:component`. Extra HTML attributes on the tag are forwarded automatically.',
            ],
        ],
    ],
];
