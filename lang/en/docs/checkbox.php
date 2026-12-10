<?php

return [
    'title' => 'Checkbox',
    'badge' => 'Component',
    'group' => 'Form & Input',
    'description' => 'Customizable checkbox component for boolean toggles or multi-select arrays, supporting indeterminate states, selectable card variants, five proportional sizes, and grouped layouts.',

    'hero_preview' => [
        'title' => 'Featured Checkbox Preview',
        'label' => 'Enable automatic cloud backups',
        'desc' => 'Encrypt and snapshot workspace files every 24 hours.',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Publish `<vibe:checkbox>` and `<vibe:checkbox.group>` into your application via the Artisan CLI.',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Bind boolean checkboxes with `name`, `label`, and optional `checked` or `wire:model`.',
        'blade_title' => 'Basic Checkbox',
    ],

    'basic_usage' => [
        'title' => 'Basic Usage',
        'desc' => 'Use `<vibe:checkbox>` with `label` and `name` props for standard form agreements and boolean options.',
        'preview_title' => 'Standard Checkbox',
        'label' => 'I agree to the terms and conditions',
        'desc_text' => 'You must agree to our privacy policy before proceeding.',
    ],

    'indeterminate' => [
        'title' => 'Indeterminate State',
        'desc' => 'Pass `:indeterminate="true"` to indicate a mixed or partially selected state such as a parent "Select All" checkbox.',
        'preview_title' => 'Indeterminate Checkbox',
        'label' => 'Select all modules (3 of 5 selected)',
    ],

    'sizes' => [
        'title' => 'Sizes',
        'desc' => 'Available in 5 proportional sizes: `xs`, `sm`, `md` (default), `lg`, and `xl`.',
        'preview_title' => 'Checkbox Sizes',
        'xs' => 'Extra Small (xs)',
        'sm' => 'Small Size (sm)',
        'md' => 'Medium Size (md - Default)',
        'lg' => 'Large Size (lg)',
        'xl' => 'Extra Large (xl)',
    ],

    'variants' => [
        'title' => 'Semantic Color Variants',
        'desc' => 'Supports semantic accent presets: `primary`, `secondary`, `success`, `warning`, `danger` (`destructive`), and `info`.',
        'preview_title' => 'Checkbox Color Variants',
    ],

    'card' => [
        'title' => 'Card Variant',
        'desc' => 'Use `variant="card"` (or `:card="true"`) to render full selectable cards, optionally paired with `color` or `hide-indicator`.',
        'preview_title' => 'Checkbox Card',
        'opt1_title' => 'Email Notifications',
        'opt1_desc' => 'Receive weekly digests and system activity reports directly to your inbox.',
        'opt2_title' => 'Two-Factor Authentication (2FA)',
        'opt2_desc' => 'Boost account security with one-time verification codes upon each login.',
        'card_hidden_title' => 'Card Without Checkbox Indicator',
        'card_hidden_desc' => 'Hide the visual box on selectable cards by adding `hide-indicator`.',
        'hidden1_title' => 'Pro Plan',
        'hidden1_desc' => 'Advanced analytics, priority support, and custom domain integration.',
        'hidden2_title' => 'Enterprise Plan',
        'hidden2_desc' => 'Dedicated infrastructure, 24/7 phone support, and custom SLA.',
    ],

    'checkbox_group' => [
        'title' => 'Checkbox Group (<vibe:checkbox.group>)',
        'desc' => 'Wrap related checkboxes inside `<vibe:checkbox.group>` for unified legend labels, `vertical`/`horizontal`/`grid` layouts, and shared validation error reporting.',
        'preview_title' => 'Checkbox Group with Grid Layout',
        'group_label' => 'Select Key Skills',
        'group_desc' => 'Select one or more technologies you are experienced with.',
    ],

    'test' => [
        'title' => 'Form Submission Test ($request->all())',
        'desc' => 'Test submitting single boolean checkboxes and array groups (`notifications[]`) directly to `FormController@store` and inspect the parsed `$request->all()` payload.',
        'preview_title' => 'Form Testing Sandbox',
        'card_title' => 'Services & Agreement Selection',
        'card_desc' => 'Test submitting single boolean checkboxes and array groups directly to the backend controller.',
        'agree_label' => 'I agree to the terms and conditions of service',
        'agree_desc' => 'Must be checked before proceeding with registration',
        'channels_group_label' => 'Notification Channels (Array)',
        'channels_group_desc' => 'Select preferred communication channels',
        'channel_email' => 'Email Notifications',
        'channel_sms' => 'SMS Notifications',
        'channel_whatsapp' => 'WhatsApp Notifications',
        'addons_heading' => 'Optional Addon Packages',
        'addon_backup_label' => 'Cloud Backup 100GB',
        'addon_backup_desc' => 'Automated nightly backups',
        'addon_support_label' => 'Priority 24/7 Support',
        'addon_support_desc' => 'Ticket response within 15 minutes',
        'submit_btn' => 'Submit Form & Test $request->all()',
    ],

    'props' => [
        'title' => 'API Reference',
        'desc' => 'Complete specification of props and slots for `<vibe:checkbox>` and `<vibe:checkbox.group>`.',
        'main_title' => '<vibe:checkbox> Props',
        'columns' => [
            'prop' => 'Prop',
            'type' => 'Type',
            'default' => 'Default',
            'desc' => 'Description',
        ],
        'items' => [
            'name' => 'Form input `name` attribute. Falls back automatically when using `wire:model`.',
            'id' => 'Unique HTML `id` connecting `<input type="checkbox">` and `<label>`.',
            'value' => 'Form value submitted when the checkbox is checked.',
            'label' => 'Primary label text displayed beside the checkbox or inside the card.',
            'description' => 'Optional guidance copy displayed beneath the primary label.',
            'checked' => 'Initial checked state of the checkbox.',
            'indeterminate' => 'Display horizontal indeterminate dash state for mixed selections.',
            'size' => 'Dimensions of the checkbox box, icon, and typography.',
            'variant' => 'Visual color accent or `card` layout preset.',
            'color' => 'Accent color override when combining card layout with semantic hues (`primary`, `success`, etc.).',
            'card' => 'Enable selectable card styling explicitly alongside semantic variants.',
            'indicator' => 'Controls visibility of the checkbox indicator box (`false` yields clean selectable tiles).',
            'hideIndicator' => 'Convenience boolean flag hiding the checkbox indicator box.',
            'info' => 'Helper note rendered beneath the checkbox control.',
            'error' => 'Explicit validation error message string or boolean trigger.',
            'errorName' => 'Alternative Laravel `$errors` bag key if different from `name`.',
            'disabled' => 'Forwarded native attribute disabling interactions and reducing opacity.',
            'wrapperClass' => 'Additional Tailwind classes merged onto the outer wrapper element.',
        ],
    ],

    'group_props' => [
        'title' => '<vibe:checkbox.group> Props',
        'items' => [
            'label' => 'Fieldset `<legend>` heading displayed above the group.',
            'description' => 'Supplementary helper copy rendered beneath the legend.',
            'orientation' => 'Child layout direction: stacked, inline, or responsive multi-column grid.',
            'columns' => 'Column count at desktop breakpoints when `orientation="grid"`.',
            'required' => 'Append a red required `*` marker next to the fieldset legend.',
            'error' => 'Explicit group-level validation error message or boolean flag.',
            'errorName' => 'Laravel `$errors` bag key tracked automatically for group validation errors.',
        ],
    ],

    'slots' => [
        'title' => 'Slots',
        'items' => [
            'default' => 'Fallback inline label content when `label` is omitted, or custom body content inside card mode.',
        ],
    ],
];
