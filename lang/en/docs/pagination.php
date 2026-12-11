<?php

return [
    'title' => 'Pagination',
    'badge' => 'Component',
    'group' => 'Navigation & Data',
    'description' => 'Accessible Tailwind + Livewire pagination view supporting localized summaries, keyboard shortcut triggers (`Alt+Left` / `Alt+Right`), RTL directional controls, and smooth `scrollTo` anchoring.',

    'hero_preview' => [
        'title' => 'Live Interactive Pagination View',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Included by default with Vibe UI; publish the pagination view anytime to customize button sizing or translations:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Pass `' . "vibe.pagination.index" . '` to `$items->links()` inside Livewire or render `<vibe:pagination>` directly with `$paginator` and `$elements`.',
        'blade_title' => 'resources/views/livewire/users-table.blade.php',
    ],

    'scroll_to' => [
        'title' => 'Scroll Anchoring (`scrollTo`) & Keyboard Navigation',
        'desc' => 'Control auto-scrolling when users change pages (`scrollTo="body"` by default, `:scrollTo="false"` to disable) and inspect keyboard attributes `vibe:shortcut:prev-page` / `next-page`.',
        'preview_title' => 'Scroll Target & Localization Configuration',
        'live_title' => 'Simulated Paginator Window (125 Total Items)',
        'note' => 'Tip: Livewire triggers `wire:click="gotoPage(...)"` / `nextPage` / `previousPage`, while URL query links preserve standard GET navigation cleanly.',
    ],

    'localization' => [
        'title' => 'Built-in Localization (`vibe/pagination`)',
        'desc' => 'All screen-reader labels and result summary strings (`Showing 1 to 15 of 125 results`) automatically load from `lang/{locale}/vibe/pagination.php`.',
        'code_title' => 'lang/en/vibe/pagination.php',
    ],

    'api' => [
        'title' => 'API Reference',
        'desc' => 'Complete prop specifications verified from `resources/views/vibe/pagination/index.blade.php`.',
        'main_title' => '<vibe:pagination> Props',
        'main_props' => [
            ['paginator', 'LengthAwarePaginator | Paginator', 'required', 'Laravel paginator instance providing `hasPages()`, page metadata, and `currentPage()`.'],
            ['elements', 'array', 'Laravel links view data', 'Slide/URL window array provided automatically by `$items->links(\'vibe.pagination.index\')`.'],
            ['scrollTo', 'string | false', "'body'", 'CSS selector passed to `.closest()` / `document.querySelector()` and `.scrollIntoView()`, or `false` to disable auto-scroll.'],
            ['class', 'string | null', 'null', 'Additional Tailwind classes merged onto the outer `.vibe-pagination` wrapper.'],
        ],
    ],
];
