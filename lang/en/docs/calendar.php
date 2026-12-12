<?php

return [
    'badge' => 'Schedule & Agenda',
    'group' => 'Data, Overlays & Feedback',
    'title' => 'Calendar',
    'description' => 'Full-featured scheduling & agenda calendar (`<vibe:calendar>`) with Month, Week, Day, and Agenda views, timezone-safe plain-date math, concurrent time-grid overlap lanes, category filtering, roving grid keyboard navigation, and a native Top-Layer event detail modal.',

    'hero_preview' => [
        'title' => 'Interactive Schedule Calendar (Month / Week / Day / Agenda)',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Publish the Blade Calendar component views, `calendar.js` engine, and EN/ID translations directly via the Vibe UI Artisan CLI.',
        'cli_title' => 'Artisan CLI',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Pass an array of `events` (`id`, `title`, `start`, optional `end`, `allDay`, `category`, `color`, `location`, `description`, `url`) and `categories` (`key`, `label`, `color`). By default `<vibe:calendar>` starts on `month` view with all 4 views enabled, Monday week start (`firstDayOfWeek="1"`), `card` surface, and the built-in event detail modal active.',
        'blade_title' => 'Basic Schedule Calendar',
    ],

    'views' => [
        'title' => 'Multi-View Switching (Month, Week, Day & Agenda)',
        'desc' => 'Switch seamlessly across `month`, `week`, `day`, and `agenda` views, or constrain available views via `views` and `defaultView`.',
        'preview_month' => 'Month & Multi-View Default',
        'preview_agenda' => 'Agenda List Mode (`defaultView="agenda"`)',
    ],

    'filtering' => [
        'title' => 'Categories, Colors & Search Filtering',
        'desc' => 'Group schedules by semantic `categories` (`primary`, `info`, `success`, `warning`, `destructive`, `secondary`, `violet`), toggle filter pills, and enable live keyword search with `:searchable="true"`.',
        'preview_title' => 'Searchable Calendar with Category Filters',
    ],

    'timed' => [
        'title' => 'Timed Events, Overlap Lanes & Multi-Day Spans',
        'desc' => 'Timed events in Week and Day views automatically resolve overlapping meetings into side-by-side columns, while multi-day spans and all-day items stay pinned cleanly across dates and the All-Day header.',
        'preview_title' => 'Concurrent Meetings in Week View (`defaultView="week"`)',
    ],

    'callbacks' => [
        'title' => 'Interactive Events, Slots & Detail Modal Control',
        'desc' => 'Listen to `vibe:calendar-event-click` (cancelable via `$event.preventDefault()` to suppress the built-in detail modal), `vibe:calendar-date-click`, `vibe:calendar-view-change`, and `vibe:calendar-navigate`, plus inject custom actions into `headerStart` / `headerEnd` / `empty` slots.',
        'preview_title' => 'Custom Slot + Cancelable Detail Modal & Toast Feedback',
    ],

    'variants' => [
        'title' => 'Variants & Preferences',
        'desc' => 'Choose `variant="card"` (default), `variant="bordered"`, or `variant="minimal"`, and customize `firstDayOfWeek="0"` (Sunday), `startHour`/`endHour`, `maxEventsPerDay`, `showOutsideDays`, and `weekendTint`.',
        'preview_bordered' => 'Bordered & Sunday-First (`variant="bordered"`, `firstDayOfWeek="0"`)',
        'preview_minimal' => 'Minimal Surface (`variant="minimal"`)',
    ],

    'props' => [
        'title' => 'API Reference',
        'desc' => 'Complete specification of props, event/category data structures, named slots, and dispatched DOM events for `<vibe:calendar>`.',
        'main_title' => '<vibe:calendar> Props',
        'slots_title' => '<vibe:calendar> Slots',
        'events_title' => 'DOM Events & Payloads',
        'items' => [
            'id' => 'Unique DOM ID used to scope the calendar instance and native detail `<dialog>`.',
            'events' => 'Array of event objects (`id`, `title`, `start` as `YYYY-MM-DD` or `YYYY-MM-DDTHH:mm`, optional `end`, `allDay`, `category`, `color`, `location`, `description`, `url`).',
            'categories' => 'Array of category definitions (`key`, `label`, optional semantic `color`).',
            'defaultView' => 'Initial active view mode (`\'month\' | \'week\' | \'day\' | \'agenda\'`).',
            'views' => 'Subset or ordering of enabled view switcher tabs.',
            'date' => 'Initial anchor date (`YYYY-MM-DD`). Defaults to today when omitted.',
            'firstDayOfWeek' => 'First weekday column index (`0` = Sunday, `1` = Monday, ..., `6` = Saturday).',
            'startHour' => 'First hour displayed on Week/Day vertical time grids (`0`–`22`).',
            'endHour' => 'Ending boundary hour on Week/Day vertical time grids (`1`–`24`).',
            'hourHeight' => 'Pixel height per hour row inside Week/Day time grids.',
            'maxEventsPerDay' => 'Maximum event pills rendered per Month cell before showing `+N more`.',
            'showTodayButton' => 'Show or hide the `Today` jump button in the header.',
            'showViewSwitcher' => 'Show or hide the segmented view switcher toolbar.',
            'showCategoryFilter' => 'Render interactive category filter chips beneath the toolbar when `categories` are provided.',
            'searchable' => 'Display live search input filtering titles, locations, descriptions, and categories.',
            'showOutsideDays' => 'Keep adjacent-month days visible at the start/end of Month rows (`false` dims outside cells).',
            'weekendTint' => 'Apply subtle background shading to Saturday/Sunday columns.',
            'detailModal' => 'Automatically open the built-in Top-Layer event detail `<dialog>` on event clicks.',
            'contextMenu' => 'Enable built-in right-click and keyboard (`Shift+F10` / `ContextMenu`) context menu to add, edit, or delete calendar events.',
            'locale' => 'Override translation dictionary locale (`\'en\'` or `\'id\'`). Defaults to `app()->getLocale()`.',
            'emptyTitle' => 'Custom empty-state heading shown in Agenda view when no events match.',
            'emptyDescription' => 'Custom empty-state helper description shown in Agenda view.',
            'variant' => 'Outer container treatment (`\'card\' | \'bordered\' | \'minimal\'`).',
        ],
        'slots' => [
            'headerStart' => 'Inline custom controls rendered immediately next to the navigation arrows and period title.',
            'headerEnd' => 'Trailing controls rendered beside the search field and view switcher.',
            'empty' => 'Replaces the default Agenda `<vibe:empty>` state when no events match the current month or filter.',
        ],
        'dom_events' => [
            'event_click' => 'Fired when clicking an event chip/block (`{ event, date, view }`). Call `$event.preventDefault()` to suppress the built-in detail modal.',
            'date_click' => 'Fired when clicking a Month day button, Week/Day header, or hourly time slot (`{ date, time, view, events }`).',
            'view_change' => 'Fired after switching active view (`{ view, currentDate, start, end }`).',
            'navigate' => 'Fired on `Prev`, `Next`, `Today`, or keyboard navigation across month boundaries (`{ currentDate, view, start, end }`).',
            'event_create' => 'Fired when creating a new event via the context menu modal (`{ event, date, events }`). Call `$event.preventDefault()` to handle persistence externally.',
            'event_update' => 'Fired when editing an event via the context menu or detail modal (`{ event, previousEvent, events }`). Call `$event.preventDefault()` to handle persistence externally.',
            'event_delete' => 'Fired when deleting an event via the context menu or modal (`{ event, events }`). Call `$event.preventDefault()` to handle removal externally.',
        ],
    ],
];
