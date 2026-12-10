<?php

return [
    'title' => 'Range Slider',
    'badge' => 'Component',
    'group' => 'Form & Input',
    'description' => 'Enhanced range slider control supporting active track fills, live value badges, milestone marks, strict or flexible discrete checkpoints, semantic colors, and five proportional sizes.',

    'hero_preview' => [
        'title' => 'Featured Range Preview',
        'label' => 'Monthly Cloud Budget',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Publish `<vibe:range>` into your project via the Artisan CLI.',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Bind continuous numeric bounds or discrete tier checkpoints with `<vibe:range>`.',
        'blade_title' => 'Basic Range Slider',
    ],

    'basic_usage' => [
        'title' => 'Basic Usage',
        'desc' => 'Use `<vibe:range>` to pick numeric values across a configured interval.',
        'preview_title' => 'Basic Slider',
        'volume_label' => 'Volume Level',
        'volume_desc' => 'Control audio player sound output level.',
    ],

    'value_display' => [
        'title' => 'Live Value Display & Prefix/Suffix',
        'desc' => 'Set `:showValue="true"` to display a live value badge, alongside `valuePrefix` or `valueSuffix` for unit formatting.',
        'preview_title' => 'Slider with Live Value Badge',
        'budget_label' => 'Monthly Budget',
        'zoom_label' => 'Zoom Scale',
    ],

    'variants' => [
        'title' => 'Semantic Color Variants',
        'desc' => 'Supports active fill accents via `variant`: `primary` (default), `secondary`, `success`, `warning`, `danger` (`destructive`), and `info`.',
        'preview_title' => 'Color Variant Collection',
        'primary_label' => 'Primary (Default Theme)',
        'secondary_label' => 'Secondary',
        'success_label' => 'Success (Optimal Capacity / Eco Mode)',
        'warning_label' => 'Warning (Warning Threshold)',
        'danger_label' => 'Danger / Destructive (Critical)',
        'info_label' => 'Info (Informational / System Settings)',
    ],

    'sizes' => [
        'title' => 'Sizes',
        'desc' => 'Available in 5 track and thumb scales via `size`: `xs`, `sm`, `md` (default), `lg`, and `xl`.',
        'preview_title' => 'Slider Size Variations',
        'xs_label' => 'Extra Small (xs - Track 3px, Thumb 12px)',
        'sm_label' => 'Small Size (sm - Track 4px, Thumb 14px)',
        'md_label' => 'Default Size (md - Track 6px, Thumb 16px)',
        'lg_label' => 'Large Size (lg - Track 8px, Thumb 20px)',
        'xl_label' => 'Extra Large Size (xl - Track 10px, Thumb 24px)',
    ],

    'steps' => [
        'title' => 'Step Increments & Boundary Labels',
        'desc' => 'Configure increment intervals using `step` and display custom bound labels via `minLabel` and `maxLabel`.',
        'preview_title' => 'Step Increments and Boundary Labels',
        'capacity_label' => 'Storage Capacity (Step 10 GB with Min/Max Labels)',
    ],

    'marks_continuous' => [
        'title' => 'Landmark Marks with Continuous Selection',
        'desc' => 'Pass `:marks="[2 => \'2 GB\', 4 => \'4 GB\', ...]"` to show milestone labels on the track while still letting users pick any value in-between (e.g. `3 GB`).',
        'preview_title' => 'RAM Slider with In-Between Selection',
        'ram_label' => 'Server RAM Allocation',
        'ram_desc' => 'Milestone marks appear at 2 GB, 4 GB, 6 GB, and 8 GB while allowing 3 GB or 5 GB.',
    ],

    'checkpoints' => [
        'title' => 'Locked Discrete Checkpoints (Strict Snap)',
        'desc' => 'Provide `:checkpoints="[\'10 GB\', \'20 GB\', ...]"` with `strict` to snap exclusively to predefined tier stops.',
        'preview_title' => 'Cloud Storage Plans (Strict Discrete Tiers)',
        'storage_label' => 'Cloud Storage Plan Selection',
        'storage_desc' => 'Discrete quota packages snapped strictly to available checkpoints.',
    ],

    'checkpoints_flexible' => [
        'title' => 'Flexible Checkpoints (:strict="false")',
        'desc' => 'Pair `:checkpoints` with `:strict="false"` to combine clickable tier buttons with continuous dragging in-between checkpoints.',
        'preview_title' => 'Performance Level Slider (Checkpoints + In-Between)',
        'bandwidth_label' => 'Server Performance Level',
        'bandwidth_desc' => 'Click a tier button to jump directly, or drag smoothly between checkpoints.',
    ],

    'marks' => [
        'title' => 'Automatic Tick Marks (:marks="true")',
        'desc' => 'Enable `:marks="true"` to generate proportional visual ticks across every `step` interval automatically.',
        'preview_title' => 'Slider with Automatic Tick Marks',
        'rating_label' => 'Service Satisfaction Scale (1 - 5 Stars)',
    ],

    'states' => [
        'title' => 'Component States (Info, Readonly, Disabled & Error)',
        'desc' => 'Supports `info` helper notes, `readonly` lock state, `disabled` controls, and Laravel `error` highlighting.',
        'preview_title' => 'Component State Variations',
        'info_label' => 'Sensor Sensitivity (With Info Text)',
        'info_text' => 'A value of 50% is recommended for optimal sensor stability.',
        'readonly_label' => 'Monthly Quota Allocation (Readonly)',
        'disabled_label' => 'Reserve Bandwidth (Disabled)',
        'error_label' => 'Server CPU Allocation (Error)',
        'error_msg' => 'CPU workload cannot exceed standard baseline allocation (75%).',
    ],

    'test' => [
        'title' => 'Form Submission Test ($request->all())',
        'desc' => 'Test submitting continuous ranges, strict checkpoints, and flexible sliders directly to `FormController@store` and inspect the parsed `$request->all()` payload.',
        'preview_title' => 'Form Testing Sandbox',
        'card_title' => 'Server Performance Settings',
        'card_desc' => 'Test submitting numeric ranges, strict checkpoints, and flexible tiers directly to the backend controller.',
        'cpu_label' => 'CPU Usage Limit',
        'cpu_info' => 'Max 80% recommended for system stability.',
        'storage_label' => 'Storage Tier (Strict)',
        'storage_info' => 'Slider only snaps to available tiers.',
        'ram_label' => 'Server RAM Allocation (Continuous Allowed)',
        'ram_info' => 'Marks at 2/4/6/8 GB available, while intermediate values (e.g. 3 GB) remain selectable.',
        'bandwidth_label' => 'Server Performance Tier',
        'bandwidth_info' => 'Click tier buttons to jump directly, or drag slider to select intermediate values.',
        'submit_btn' => 'Submit Form & Test $request->all()',
    ],

    'props' => [
        'title' => 'API Reference',
        'desc' => 'Complete specification of props available on `<vibe:range>`.',
        'main_title' => '<vibe:range> Props',
        'columns' => [
            'prop' => 'Prop',
            'type' => 'Type',
            'default' => 'Default',
            'desc' => 'Description',
        ],
        'items' => [
            'name' => 'Form input `name` attribute. Automatically resolved from `wire:model` when omitted.',
            'id' => 'Unique HTML `id` connecting `<input type="range">` and `<label>`.',
            'label' => 'Primary label displayed above the slider track.',
            'description' => 'Helper copy rendered beneath the label.',
            'value' => 'Initial slider value (numeric value or matching checkpoint string).',
            'min' => 'Lower numeric bound (defaults internally to `0` when omitted).',
            'max' => 'Upper numeric bound (defaults internally to `100` when omitted).',
            'step' => 'Increment interval between movable steps.',
            'checkpoints' => 'Ordered list of discrete option labels (enables strict snapping unless `:strict="false"`).',
            'marks' => 'Boolean `true` for automatic step ticks, or associative `[value => label]` milestone points.',
            'strict' => 'Lock slider thumb strictly to checkpoint indices (`true`) or allow intermediate values (`false`).',
            'size' => 'Track thickness and draggable thumb dimensions.',
            'variant' => 'Accent color applied to the filled track and thumb.',
            'showValue' => 'Display live formatted value badge beside the label.',
            'valuePrefix' => 'Unit prefix prepended in the live value badge (e.g. `$`).',
            'valueSuffix' => 'Unit suffix appended in the live value badge (e.g. `%`, ` GB`).',
            'minLabel' => 'Custom lower boundary label below the track.',
            'maxLabel' => 'Custom upper boundary label below the track.',
            'info' => 'Informational helper message displayed beneath the track.',
            'error' => 'Explicit validation error message string or boolean trigger.',
            'errorName' => 'Alternative Laravel `$errors` bag key if different from `name`.',
            'disabled' => 'Disable sliding and checkpoint buttons.',
            'readonly' => 'Prevent value adjustments while preserving non-disabled styling.',
            'wrapperClass' => 'Additional Tailwind classes merged onto the outer wrapper element.',
        ],
    ],
];
