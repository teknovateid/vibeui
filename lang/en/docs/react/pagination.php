<?php

return [
    'pagination' => [
        'title' => 'Pagination',
        'description' => 'Accessible React pagination bar supporting `standard` windowed page numbers, `simple`, and `cursor` modes alongside smooth scroll targets and custom localized labels.',
        'hero_preview_title' => 'Live Interactive Pagination View',
        'usage' => ['desc' => 'Render `<Pagination>` with `currentPage`, `lastPage`, and `onPageChange` (or `onPrevious`/`onNext` for cursor feeds). Defaults to `mode="standard"` and `maxVisible={7}`.'],
        'sections' => [
            'modes' => [
                'title' => 'Standard, Simple & Cursor Modes',
                'desc' => 'Switch between windowed numeric page pills (`standard`), concise Prev/Next summaries (`simple`), and server-driven `cursor` mode using explicit `hasPrevPage`/`hasMorePages`.',
                'preview_title' => 'Simple & Cursor Modes Showcase',
            ],
            'labels_scroll' => [
                'title' => 'Scroll Anchoring (`scrollTo`), `maxVisible` & Localization',
                'desc' => 'Control auto-scrolling when users switch pages (`scrollTo="#records-container"` or `false`), customize window width, and pass localized text overrides via `labels`.',
                'preview_title' => 'Scroll Target & Localization Configuration',
            ],
        ],
        'props' => [
            'currentPage' => 'Active 1-based page number.',
            'lastPage' => 'Total page count in `standard` or `simple` pagination.',
            'total' => 'Total matching item count used to compute summary ranges (`Showing X to Y of Z results`).',
            'perPage' => 'Items per page used to derive default `from` and `to` indices.',
            'from' => 'Explicit first-item index overriding auto-computed range start.',
            'to' => 'Explicit last-item index overriding auto-computed range end.',
            'mode' => 'Display style: windowed numbers (`standard`), summary + prev/next (`simple`), or cursor triggers (`cursor`).',
            'hasMorePages' => 'Enables Next navigation in `cursor` mode (auto-derived in numeric modes).',
            'hasPrevPage' => 'Enables Previous navigation in `cursor` mode (auto-derived when `currentPage > 1`).',
            'maxVisible' => 'Maximum numeric page buttons rendered before inserting `...` ellipsis gaps.',
            'scrollTo' => 'CSS selector scrolled smoothly to start after clicking a page button (`false` disables auto-scroll).',
            'labels' => 'Optional dictionary overriding `navigation`, `showing`, `to`, `of`, `results`, `previous`, `next`, and `gotoPage`.',
            'onPageChange' => 'Callback invoked with the target numeric page index when clicked.',
            'onPrevious' => 'Optional custom Previous handler (useful for cursor URL tokens or Inertia visits).',
            'onNext' => 'Optional custom Next handler (useful for cursor URL tokens or Inertia visits).',
            'className' => 'Additional Tailwind classes merged onto the outer `.vibe-pagination` container.',
        ],
    ],
];
