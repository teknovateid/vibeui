<?php

return [
    'title' => 'Radio',
    'badge' => 'Component',
    'group' => 'Form & Input',
    'description' => 'Exclusive single-choice radio control supporting five proportional sizes, semantic accent colors, selectable card tiles, and grouped fieldset layouts.',

    'hero_preview' => [
        'title' => 'Featured Radio Preview',
        'plan_label' => 'Deployment Region',
        'opt1' => 'Singapore (ap-southeast-1)',
        'opt2' => 'Tokyo (ap-northeast-1)',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Publish `<vibe:radio>` and `<vibe:radio.group>` into your application via the Artisan CLI.',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Group mutually exclusive `<vibe:radio>` choices inside `<vibe:radio.group>`.',
        'blade_title' => 'Basic Radio Group',
    ],

    'basic_usage' => [
        'title' => 'Basic Usage',
        'desc' => 'Use `<vibe:radio>` inside `<vibe:radio.group>` with a shared `name` for single-option selection.',
        'preview_title' => 'Standard Radio Group',
        'plan_label' => 'Subscription Plan',
        'plan_desc' => 'Choose your billing cycle.',
        'opt1' => 'Monthly (Billed every month)',
        'opt2' => 'Yearly (Save 20% with annual billing)',
        'opt3' => 'Lifetime (Perpetual access with one-time payment)',
    ],

    'sizes' => [
        'title' => 'Sizes',
        'desc' => 'Available in 5 proportional sizes: `xs`, `sm`, `md` (default), `lg`, and `xl`.',
        'preview_title' => 'Radio Button Sizes',
        'xs' => 'Extra Small (xs)',
        'sm' => 'Small Size (sm)',
        'md' => 'Medium Size (md - Default)',
        'lg' => 'Large Size (lg)',
        'xl' => 'Extra Large (xl)',
    ],

    'variants' => [
        'title' => 'Semantic Color Variants',
        'desc' => 'Radio buttons support semantic accent presets: `primary`, `secondary`, `success`, `warning`, `danger` (`destructive`), and `info`.',
        'preview_title' => 'Radio Color Variants',
    ],

    'card' => [
        'title' => 'Radio Card Variant',
        'desc' => 'Use `variant="card"` (or `:card="true"`) to render options as interactive selection tiles, optionally with `color` or `hide-indicator`.',
        'preview_title' => 'Radio Card Selection',
        'card1_title' => 'Developer Plan',
        'card1_desc' => 'Best for personal side-projects and rapid experiments with up to 10k daily requests.',
        'card2_title' => 'Business Plan (Team)',
        'card2_desc' => 'Unlimited team seats, advanced audit logs, dedicated support, and guaranteed 99.9% SLA.',
        'card_hidden_title' => 'Card Without Radio Indicator',
        'card_hidden_desc' => 'Selectable card tiles without the circular indicator dot using `hide-indicator`.',
        'hidden1_title' => 'Monthly Billing',
        'hidden1_desc' => '$19 billed each month. Cancel anytime.',
        'hidden2_title' => 'Annual Billing',
        'hidden2_desc' => '$15/mo billed annually. Save 20%.',
    ],

    'test' => [
        'title' => 'Form Submission Test ($request->all())',
        'desc' => 'Test submitting standard and card radio groups directly to `FormController@store` and inspect the parsed `$request->all()` payload.',
        'preview_title' => 'Form Testing Sandbox',
        'card_title' => 'Subscription & Payment',
        'card_desc' => 'Test submitting standard radio and card radio group values directly to the backend controller.',
        'tier_group_label' => 'Membership Tier',
        'tier_group_desc' => 'Select the account access level that fits your needs',
        'tier_starter' => 'Starter Plan (Free)',
        'tier_pro' => 'Professional ($29/mo)',
        'tier_enterprise' => 'Enterprise Custom',
        'payment_group_label' => 'Primary Payment Method',
        'payment_group_desc' => 'Select your preferred payment gateway',
        'pay_cc_label' => 'Credit / Debit Card',
        'pay_cc_desc' => 'Visa, Mastercard, JCB instant',
        'pay_va_label' => 'Bank Virtual Account',
        'pay_va_desc' => 'BCA, Mandiri, BNI, BRI automated',
        'pay_qris_label' => 'QRIS & E-Wallet',
        'pay_qris_desc' => 'GoPay, OVO, ShopeePay, Dana',
        'submit_btn' => 'Submit Form & Test $request->all()',
    ],

    'props' => [
        'title' => 'API Reference',
        'desc' => 'Complete specification of props and slots for `<vibe:radio>` and `<vibe:radio.group>`.',
        'main_title' => '<vibe:radio> Props',
        'columns' => [
            'prop' => 'Prop',
            'type' => 'Type',
            'default' => 'Default',
            'desc' => 'Description',
        ],
        'items' => [
            'name' => 'Form input `name` attribute (shared across mutually exclusive options; falls back from `wire:model`).',
            'id' => 'Unique HTML `id` connecting `<input type="radio">` and `<label>`.',
            'value' => 'Submitted option value when this radio item is selected.',
            'label' => 'Primary label text displayed beside the radio dot or inside the card.',
            'description' => 'Optional helper description rendered beneath the label.',
            'checked' => 'Pre-select this radio option on initial render.',
            'size' => 'Circular dot size and label typography scale.',
            'variant' => 'Visual accent color preset or `card` layout.',
            'color' => 'Semantic color override applied alongside card mode.',
            'card' => 'Enable interactive card wrapper layout explicitly.',
            'indicator' => 'Controls visibility of the circular radio indicator dot (`false` hides it).',
            'hideIndicator' => 'Convenience boolean flag hiding the circular radio dot on selectable cards.',
            'error' => 'Explicit validation error message string or boolean trigger.',
            'errorName' => 'Alternative Laravel `$errors` bag key if different from `name`.',
            'disabled' => 'Forwarded native HTML attribute disabling interaction and reducing opacity.',
            'wrapperClass' => 'Extra Tailwind utility classes merged onto the outer wrapper element.',
        ],
    ],

    'group_props' => [
        'title' => '<vibe:radio.group> Props',
        'items' => [
            'label' => 'Fieldset `<legend>` heading displayed above the radio group.',
            'name' => 'Optional group `name` identifier metadata.',
            'description' => 'Supplementary helper copy rendered beneath the fieldset legend.',
            'orientation' => 'Child layout direction: `vertical`, `horizontal`, or `grid`.',
            'columns' => 'Grid column count at desktop breakpoints when `orientation="grid"`.',
            'required' => 'Append a red required `*` indicator next to the fieldset legend.',
            'error' => 'Explicit group-level validation error message or boolean flag.',
            'errorName' => 'Laravel `$errors` bag key tracked automatically for group validation errors.',
        ],
    ],

    'slots' => [
        'title' => 'Slots',
        'items' => [
            'default' => 'Fallback inline label content when `label` is omitted, or rich card body markup inside `variant="card"`.',
        ],
    ],
];
