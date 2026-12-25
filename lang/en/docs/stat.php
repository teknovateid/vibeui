<?php

return [
    'title' => 'Stat',
    'badge' => 'Component',
    'group' => 'UI Components',
    'description' => 'KPI metric cards with tabular numerals, semantic trend deltas (`up`, `down`, `neutral`), four card surfaces, `#icon` slots, and optional clickable links.',

    'hero_preview' => [
        'title' => 'Executive KPI Cards',
        'revenue_label' => 'Monthly Revenue',
        'revenue_value' => '$48,920',
        'revenue_change' => '+14.2%',
        'revenue_desc' => 'vs previous 30 days',
        'churn_label' => 'Churned Accounts',
        'churn_value' => '1.8%',
        'churn_change' => '-0.4%',
        'churn_desc' => 'improved retention',
        'latency_label' => 'Median Latency',
        'latency_value' => '42 ms',
        'latency_change' => '0.0%',
        'latency_desc' => 'steady baseline',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Included by default with Vibe UI; publish editable Blade markup anytime:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Render `<vibe:stat>` inside responsive grid rows with `label`, tabular `value`, and optional trend badges.',
        'blade_title' => 'resources/views/example.blade.php',
        'active_users' => 'Active Users',
        'vs_last_week' => 'since last week',
    ],

    'variants' => [
        'title' => 'Card Surface Variants',
        'desc' => 'Choose between `default`, `outline`, `flat` (`muted`), and `elevated` finishes for dashboards or inset cards.',
        'preview_title' => 'All 4 Stat Variants',
        'orders_label' => 'Orders Shipped',
        'outline_label' => 'Conversion Rate',
        'flat_label' => 'Cache Hit Ratio',
        'elevated_label' => 'Net Promoter',
        'footer_note' => 'Synced 2m ago',
    ],

    'trends_links' => [
        'title' => 'Trend Deltas, Icons & Interactive Links',
        'desc' => 'Set `trend="up"` / `"down"` / `"neutral"`, attach icons via `#icon`, add footer slots via `$slot`, or supply `href` to render an interactive `wire:navigate` anchor.',
        'preview_title' => 'Clickable Stat Links & Extra Content Slot',
        'api_label' => 'API Requests (24h)',
        'api_desc' => 'Click card to inspect route telemetry',
        'quota_label' => 'Storage Used',
        'quota_change' => '78% of 500 GB',
    ],

    'chart' => [
        'title' => 'Sparkline Charts',
        'desc' => 'Pass numeric series via `chart` with `chartType` (`area`, `line`, `bar`) to render lightweight inline SVG sparklines (zero JS library overhead, dark-mode native). For interactive tooltips, place `<vibe:chart sparkline>` in the default slot.',
        'preview_title' => 'Area, Line & Bar Sparkline Stat Cards',
        'area_label' => 'Monthly Revenue',
        'area_value' => '$48,920',
        'area_desc' => 'area sparkline',
        'line_label' => 'Response Latency',
        'line_value' => '38 ms',
        'line_desc' => 'line sparkline',
        'bar_label' => 'Daily Signups',
        'bar_value' => '1,482',
        'bar_desc' => 'bar sparkline',
    ],

    'api' => [
        'title' => 'API Reference',
        'desc' => 'Complete prop and slot reference verified from `resources/views/vibe/stat/index.blade.php`.',
        'main_title' => '<vibe:stat> Props',
        'slots_title' => 'Slots',
        'main_props' => [
            ['label', 'string | null', 'null', 'Metric heading label rendered above the bold `value`.'],
            ['title', 'string | null', 'null', 'Alternative prop alias resolved when `label` is omitted.'],
            ['value', 'string | int | float | null', 'null', 'Primary KPI figure displayed in large `tabular-nums` typography.'],
            ['change', 'string | null', 'null', 'Delta text pill rendered alongside directional trend arrows.'],
            ['trend', "'up' | 'down' | 'neutral' | 'positive' | 'negative' | 'success' | 'destructive'", "'neutral'", 'Colors and icon arrow inside the `change` trend pill.'],
            ['description', 'string | null', 'null', 'Helper context string rendered next to the trend pill.'],
            ['variant', "'default' | 'outline' | 'flat' | 'muted' | 'elevated'", "'default'", 'Outer surface treatment ranging from subtle borderless `flat` to shadowed `elevated`.'],
            ['chart', 'array<int|float> | null', 'null', 'Optional numeric array (at least 2 finite values) rendered as a lightweight inline SVG sparkline.'],
            ['chartType', "'area' | 'line' | 'bar'", "'area'", 'Visual style of the inline sparkline chart.'],
            ['chartColor', "'primary' | 'success' | 'destructive' | 'warning' | 'info' | 'muted' | null", 'null', 'Overrides stroke/fill token color; defaults to matching `trend`.'],
            ['chartHeight', 'int', '44', 'Sparkline SVG height in pixels (clamped `20`–`160`).'],
            ['chartLabel', 'string | null', 'null', 'Accessible `aria-label` applied to `role="img"` on the sparkline SVG.'],
            ['href', 'string | null', 'null', 'Turns the card into an accessible `<a>` link with `wire:navigate` and hover border feedback.'],
            ['class', 'string | null', 'null', 'Additional Tailwind utility classes merged onto the stat container.'],
        ],
        'slots' => [
            ['default ($slot)', 'Optional bottom area inside `.vibe-stat-extra` for badges, progress bars, or footnotes.'],
            ['icon', 'Named slot rendering a framed `40x40` icon container at top-right.'],
        ],
    ],
];
