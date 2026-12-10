<?php

return [
    'title' => 'Show (Data Binding)',
    'badge' => 'Component',
    'group' => 'UI Components',
    'description' => 'Declarative JSON population and DOM binding engine pairing `<vibe:button.show>` AJAX triggers with `<vibe:show>`, `<vibe:show.each>`, HTML attributes (`vibe:show:attr`), arrays, and Vibe UI form components.',

    'hero_preview' => [
        'title' => 'Data Show & Binding Showcase',
        'trigger_btn' => 'Inspect User Record',
        'modal_name_label' => 'Full Name',
        'modal_email_label' => 'Email',
        'modal_bio_label' => 'Bio',
        'modal_role_label' => 'Role',
        'modal_min_spent_label' => 'Min. Spent',
        'modal_active_label' => 'Active Account Status',
        'products_heading' => 'Registered Products',
        'col_no' => 'No',
        'col_product' => 'Product',
        'col_price' => 'Price',
        'empty_products' => 'No products listed.',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Included by default with Vibe UI; publish editable `<vibe:show>` templates anytime:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Use `<vibe:show key="..." />` (or `vibe:show="..."`) inside targets populated by `<vibe:button.show>`, Livewire `$this->dispatch(\'vibe:show\')`, or `VibeShow.populate()`.',
        'blade_title' => 'resources/views/example.blade.php',
        'trigger_btn' => 'Load Details',
    ],

    'basic_usage' => [
        'title' => 'Key & Nested Dot-Notation Binding',
        'desc' => 'Bind text safely via `<vibe:show key="user.profile.name" />` or `<span vibe:show="items[0].title"></span>` using dot notation and bracket array indexing.',
        'preview_title' => 'Single Text & Nested Property Binding',
    ],

    'advanced_binding' => [
        'title' => 'Attribute & Sanitized HTML Binding',
        'desc' => 'Bind dynamic URLs or properties with `vibe:show:attr="src"` (`<vibe:show attr="src" />`) or safely inject HTML with `vibe:show:html` (`<vibe:show html />`).',
        'preview_title' => 'Dynamic Attributes (vibe:show:attr) & Safe HTML (vibe:show:html)',
    ],

    'button_show' => [
        'title' => 'AJAX Fetch Triggers (<vibe:button.show>)',
        'desc' => 'Use `<vibe:button.show>` to fetch JSON from `url`, show loading state, bind into `target`, and automatically open target Modals or Sheets.',
        'preview_title' => 'Modal, Sheet & Inline Card Targets',
        'trigger_btn' => 'Show in Modal',
        'trigger_sheet_btn' => 'Show in Side Sheet',
        'trigger_inline_btn' => 'Load into Card',
        'waiting_title' => 'Waiting for data...',
        'waiting_subtitle' => 'Click "Load into Card" above to populate this container live.',
    ],

    'looping' => [
        'title' => 'Array & Collection Looping (<vibe:show.each>)',
        'desc' => 'Repeat table rows (`as="tbody"`) or card lists (`as="div"`) via `<vibe:show.each>` or `vibe:show:each`. Supports `$iteration` (1-based), `$index` (0-based), `empty` fallbacks, and `.` for primitive string arrays.',
        'preview_title' => 'Table Rows (`vibe:show.each` / `vibe:show:each`)',
        'grid_preview_title' => 'Primitive Array Tags (`vibe:show="."`)',
    ],

    'components_support' => [
        'title' => 'Vibe UI Form Auto-Population',
        'desc' => 'Any `<vibe:input>`, `<vibe:input.currency>`, `<vibe:textarea>`, `<vibe:select>`, `<vibe:checkbox>`, `<vibe:radio>`, `<vibe:switch>`, `<vibe:range>`, `<vibe:avatar>`, or `<vibe:badge>` inside a target automatically binds via `name` or `vibe:show`.',
        'preview_title' => 'Synchronized Form Controls',
    ],

    'javascript_api' => [
        'title' => 'JavaScript API & Livewire Dispatch',
        'desc' => 'Populate containers manually with `VibeShow.populate(data, el)` or `VibeShow.fetchAndShow()`, or dispatch directly from Livewire via `$this->dispatch(\'vibe:show\', target: \'id\', data: $data)`.',
        'preview_title' => 'Interactive VibeShow.populate() & DOM Events',
        'demo_btn' => 'Run VibeShow.populate()',
        'default_title' => 'Pending Programmatic Update',
        'default_desc' => 'Click above to populate this card dynamically and observe the `vibe:show:success` timestamp.',
    ],

    'api' => [
        'title' => 'API Reference',
        'desc' => 'Props, HTML directives, and JavaScript events verified from `resources/views/vibe/show/*.blade.php` and `resources/js/vibe/show.js`.',
        'show_title' => '<vibe:show> Props',
        'each_title' => '<vibe:show.each> Props',
        'directives_title' => 'HTML Attributes & Loop Variables',
        'directives_headers' => ['Attribute / Variable', 'Context', 'Description'],
        'events_title' => 'JS API & Events',
        'events_headers' => ['Helper / Event', 'Arguments / Detail', 'Description'],
        'show_props' => [
            ['key', 'string | null', 'null', 'JSON object key path (dot or bracket notation) resolved from payload (`vibe:show`).'],
            ['as', 'string', "'span'", 'Underlying HTML tag name rendered around bound content (`span`, `p`, `img`, `a`, etc.).'],
            ['html', 'bool', 'false', 'Marks binding with `vibe:show:html` to safely inject sanitized HTML markup via `setSafeHtml`.'],
            ['attr', 'string | null', 'null', 'Target DOM attribute name (`vibe:show:attr`, e.g. `src`, `href`, `alt`) populated with the bound value.'],
        ],
        'each_props' => [
            ['key', 'string | null', 'null', 'Array collection path resolved from payload (`vibe:show:each`).'],
            ['as', 'string', "'div'", 'Container HTML tag wrapping cloned `<template>` rows (`tbody`, `ul`, `div`).'],
            ['empty', 'string | null', 'null', 'Fallback message displayed automatically inside `[vibe:show:empty]` when array is empty.'],
            ['emptyColspan', 'int | string | null', 'null', 'Optional `colspan` attribute applied to empty table rows when `as="tbody"`.'],
        ],
        'directives' => [
            ['vibe:show="path"', 'Any element', 'Binds text value (`textContent`) or Vibe UI component state matching JSON key path.'],
            ['vibe:show:attr="name"', '<img>, <a>, etc.', 'Binds safe sanitized URL or string value to specified element attribute.'],
            ['vibe:show:html', '<div>, <p>', 'Injects sanitized HTML content instead of plain text (`setSafeHtml`).'],
            ['vibe:show:each="path"', '<tbody|div>', 'Repeats its inner `<template>` once per array item; displays `[vibe:show:empty]` if empty.'],
            ['vibe:show="."', 'Inside loop', 'Binds the current primitive array item value (strings or numbers).'],
            ['vibe:show="$iteration"', 'Inside loop', '1-based index counter of the current loop iteration.'],
            ['vibe:show="$index"', 'Inside loop', '0-based index counter of the current loop iteration.'],
        ],
        'events' => [
            ['VibeShow.populate(data, el)', 'object, Element', 'Binds an explicit JS object directly onto matching descendant targets inside `el`.'],
            ['VibeShow.fetchAndShow(trigger, opts)', 'Element | null, object', 'Programmatically executes AJAX JSON fetch and populates/opens target container.'],
            ['vibe:show', '{ target, data }', 'Window event (from Livewire `$this->dispatch` or Alpine `$dispatch`) to populate and open target.'],
            ['vibe:show:updated', '{ value }', 'Element custom event dispatched whenever a `[vibe:show]` binding receives a new value.'],
            ['vibe:show:success', '{ data }', 'Container custom event emitted once `populate()` completes binding all descendants.'],
        ],
    ],
];
