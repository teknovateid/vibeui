<?php

return [
    'title' => 'Input Number',
    'badge' => 'Form Component',
    'group' => 'Form & Input',
    'sub_badge' => 'Thousand Separator & Numeric Formatting',
    'description' => 'Versatile numeric input component with automatic thousand separator formatting and no currency prefix. Sends clean unformatted numbers (e.g. 1500000) to the backend by default, with keep-format opt-in, suffix units, min/max clamping, and stepper controls.',

    'breadcrumbs' => [
        'home' => 'Home',
        'docs' => 'Docs',
        'input' => 'Input',
        'input_number' => 'Input Number',
    ],

    'hero_preview' => [
        'title' => 'Featured Numeric Input Preview',
        'label' => 'Total Inventory Value',
        'info' => 'Displays formatted 1.250.000 while posting raw 1250000 by default.',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Publish the Input component package to include `<vibe:input.number>` in your project.',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Render `<vibe:input.number>` with a `name` and optional formatting props.',
        'blade_title' => 'Basic Number Input',
    ],

    // Section 1: Basic Usage
    'basic_usage' => [
        'title' => '1. Basic Usage (Thousand Separator)',
        'desc' => 'By default, `<vibe:input.number>` formats numbers using period (`.`) thousand separators without any currency prefix.',
        'preview_title' => 'Basic Thousand Number Input',
        'label' => 'Total Visitors',
        'placeholder' => '0',
    ],

    // Section 2: Data Posting (Clean vs Formatted)
    'data_posting' => [
        'title' => '2. Data Posting Control (Clean Raw vs Formatted)',
        'desc' => 'By default (`raw=true`), submitted form payloads contain pure numeric digits (`1500000`). Add `keep-format` (or `:raw="false"`) to submit formatted separator strings (`1.500.000`).',
        'preview_title' => 'Form POST Data Comparison',
        'clean_card_title' => 'Default: Clean Data',
        'clean_label' => 'Inventory Stock',
        'clean_hint' => 'Value sent to server:',
        'formatted_card_title' => 'keep-format: Formatted Data',
        'formatted_label' => 'Report Stock',
        'formatted_hint' => 'Value sent to server:',
    ],

    // Section 3: Unit Suffix
    'suffix' => [
        'title' => '3. Unit Suffixes',
        'desc' => 'Add `suffix` to render measurement labels such as `kg`, `pcs`, `cm`, or `%` inside the right side of the field.',
        'preview_title' => 'Number Input with Suffix Units',
        'weight_label' => 'Item Weight',
        'quantity_label' => 'Unit Quantity',
        'discount_label' => 'Discount Percentage',
    ],

    // Section 4: Decimal & Precision
    'precision' => [
        'title' => '4. Decimal Values & Precision',
        'desc' => 'Set `precision="2"` to accept decimal digits after the `decimalSeparator`.',
        'preview_title' => 'Decimal Number Input',
        'volume_label' => 'Liquid Volume',
        'volume_placeholder' => '0.00',
    ],

    // Section 5: Mini Stepper
    'stepper' => [
        'title' => '5. Mini Stepper Buttons (+/-) & Min/Max Limits',
        'desc' => 'Enable up/down buttons with `stepper`, and bound values cleanly using `min`, `max`, `step`, and `clamp`.',
        'preview_title' => 'Mini Stepper with Min/Max Limits',
        'box_label' => 'Box Count (Min 1, Max 50, Step 5)',
    ],

    // Section 6: Controller Test
    'controller_test' => [
        'title' => '6. Form Submit Controller Test',
        'desc' => 'Submit the form below to test how `$request->all()` values arrive at the Laravel backend (`raw` vs `keep-format`).',
        'preview_title' => 'Form Submit Controller Test',
        'card_title' => 'Input Number Form Test',
        'card_desc' => 'Submit data to controller and inspect the `$request->all()` payload in the response modal.',
        'clean_label' => 'Inventory Stock (Default: Clean Raw Data)',
        'formatted_label' => 'Report Metric (keep-format: Preserves Separators)',
        'order_label' => 'Order Quantity (Stepper Min 1, Max 100, Step 5)',
        'submit_btn' => 'Submit Form & Test $request->all()',
    ],

    // Section 7: Props Reference
    'props_table' => [
        'title' => '7. API Reference',
        'desc' => 'Complete specification of props supported by `<vibe:input.number>`.',
        'main_title' => '<vibe:input.number> Props',
        'columns' => [
            'prop' => 'Prop',
            'type' => 'Type',
            'default' => 'Default',
            'desc' => 'Description',
        ],
        'items' => [
            'label' => 'Label text displayed above the numeric input.',
            'id' => 'HTML `id` attribute (auto-derived from `name` or `uniqid()`).',
            'name' => 'Input `name` for form submission and validation binding.',
            'value' => 'Initial numeric value of the field.',
            'placeholder' => 'Placeholder string rendered when the field is empty.',
            'raw' => 'Submit clean unformatted numbers without separators when `true`.',
            'keepFormat' => 'Alias for `:raw="false"` preserving formatted separators during POST.',
            'prefix' => 'Optional symbol or label before the number (`null` by default).',
            'suffix' => 'Optional unit suffix on the right side (`kg`, `pcs`, `%`, etc.).',
            'thousandSeparator' => 'Character used for thousand grouping separators.',
            'decimalSeparator' => 'Character used to separate fractional decimals.',
            'precision' => 'Maximum decimal digits permitted (`0` enforces whole numbers).',
            'integer' => 'Strip decimal portions automatically and behave as integer input.',
            'stripDecimals' => 'Alias for `integer` stripping decimal values from initial state.',
            'round' => 'Round decimal initial values to the nearest integer instead of truncating.',
            'allowNegative' => 'Allow leading minus signs (`-`) for negative quantities.',
            'min' => 'Minimum allowed numeric value.',
            'max' => 'Maximum allowed numeric value.',
            'step' => 'Increment/decrement amount per stepper click or keyboard arrow press.',
            'clamp' => 'Automatically clamp out-of-range values to `min` / `max` on blur.',
            'stepper' => 'Render stacked increment/decrement buttons inside the right edge.',
            'keyboard' => 'Support Up/Down keyboard arrow increments while focused.',
            'description' => 'Helper description shown below the label.',
            'info' => 'Helper note displayed beneath the input control.',
            'error' => 'Explicit error message or boolean error state.',
            'errorName' => 'Override Laravel `$errors` lookup key if different from `name`.',
            'size' => 'Control height & font scale (`xs`, `sm`, `md`, `lg`, `xl`).',
            'variant' => 'Visual surface style (`primary`, `outline`, `filled`, `flush`, `ghost`).',
            'disabled' => 'Disable user input and stepper interaction.',
            'readonly' => 'Prevent edits while keeping number selectable and submittable.',
        ],
    ],
];
