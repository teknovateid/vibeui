<?php

return [
    'title' => 'Switch',
    'badge' => 'Component',
    'group' => 'Form & Input',
    'description' => 'Accessible toggle switch component with sliding thumb transitions, six semantic accent colors, five proportional sizes, flexible label placement, and optional thumb icon slot.',

    'hero_preview' => [
        'title' => 'Featured Switch Preview',
        'label' => 'Real-time deployment alerts',
        'desc' => 'Notify the team immediately whenever a production build completes.',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Publish `<vibe:switch>`, `<vibe:switch.group>`, and `<vibe:switch.all>` into your project via the Artisan CLI.',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Render `<vibe:switch>` as an accessible `role="switch"` toggle bound via `name` or `wire:model`.',
        'blade_title' => 'Basic Switch',
    ],

    'basic_usage' => [
        'title' => 'Basic Usage',
        'desc' => 'Use `<vibe:switch>` with `label` and `description` to toggle preferences or feature flags.',
        'preview_title' => 'Standard Switch',
        'airplane_label' => 'Airplane Mode',
        'airplane_desc' => 'Disable all wireless cellular and bluetooth connections.',
    ],

    'variants' => [
        'title' => 'Color Variants',
        'desc' => 'Supports semantic track accents: `primary`, `secondary`, `success`, `warning`, `danger` (`destructive`), and `info`.',
        'preview_title' => 'All Switch Color Variants',
        'primary_label' => 'Primary (Default High Contrast)',
        'secondary_label' => 'Secondary (Subtle Neutral)',
        'success_label' => 'Success (2FA Enabled)',
        'warning_label' => 'Warning (Data Limit Alert)',
        'danger_label' => 'Danger / Destructive (Auto Delete Account)',
        'info_label' => 'Info (Cloud Synchronization)',
    ],

    'sizes' => [
        'title' => 'Sizes',
        'desc' => 'Available in 5 proportional sizes: `xs`, `sm`, `md` (default), `lg`, and `xl`.',
        'preview_title' => 'Switch Sizes',
        'xs' => 'Extra Small (xs)',
        'sm' => 'Small Size (sm)',
        'md' => 'Medium Size (md - Default)',
        'lg' => 'Large Size (lg)',
        'xl' => 'Extra Large (xl)',
    ],

    'placement' => [
        'title' => 'Label Placement (Right, Left & Justify)',
        'desc' => 'Configure label alignment via `labelPlacement`: `right` (default), `left`, or `justify` (edge-to-edge settings rows).',
        'preview_title' => 'Label Placement & Settings Row',
        'right_label' => 'Right Label (Default)',
        'left_label' => 'Left Label',
        'notif_title' => 'Push Notifications',
        'notif_desc' => 'Receive instant alerts when new messages arrive.',
        'dark_title' => 'Automatic Dark Mode',
        'dark_desc' => 'Sync interface theme automatically with your device OS settings.',
    ],

    'icons' => [
        'title' => 'Thumb Icons (Slot)',
        'desc' => 'Pass an inline `<svg>` icon inside the `<vibe:switch>` default slot to display it inside the sliding circular thumb.',
        'preview_title' => 'Switch with Thumb Icon',
        'theme_label' => 'Dark Theme',
        'theme_desc' => 'Toggle visual interface between light and dark modes.',
        'security_label' => 'Security Lock',
        'security_desc' => 'Require biometric verification upon opening application.',
    ],

    'states' => [
        'title' => 'Component States (Disabled & Error)',
        'desc' => 'Supports `disabled` state in both OFF and ON positions as well as Laravel validation `error` highlighting.',
        'preview_title' => 'Disabled & Error States',
        'disabled_off_label' => 'Feature Locked (Disabled OFF)',
        'disabled_off_desc' => 'Requires an active Pro subscription to unlock.',
        'disabled_on_label' => 'Enforced Policy (Disabled ON)',
        'disabled_on_desc' => 'This setting is managed by your organization.',
        'error_label' => 'Terms & Conditions Agreement',
        'error_desc' => 'Acknowledge privacy policy and community rules.',
        'error_message' => 'You must agree to the terms and conditions to proceed.',
    ],

    'switch_group' => [
        'title' => 'Switch Group & Toggle All (<vibe:switch.group>)',
        'desc' => 'Wrap related switches inside `<vibe:switch.group>` with `check-all` or custom `<vibe:switch.all>` triggers so one master switch turns every active child switch ON or OFF together.',
        'preview_title' => 'Interactive Switch Group (check-all)',
        'group_label' => 'Notification Channels',
        'group_desc' => 'Toggle every channel at once or customize each delivery channel individually.',
        'all_label' => 'Enable all channels',
        'email_label' => 'Email Notifications',
        'push_label' => 'Push Alerts',
        'sms_label' => 'SMS Verification',
        'webhook_label' => 'Webhook Events',
        'custom_title' => 'Justified Settings Card with <vibe:switch.all>',
        'custom_desc' => 'Combine `<vibe:card>`, `labelPlacement="justify"`, and `<vibe:switch.all>` for edge-to-edge settings sections with a master toggle.',
        'custom_preview_title' => 'Settings Card with Master Switch',
        'custom_all_label' => 'Enable all security guards',
        'custom_all_desc' => 'Turn every optional account safeguard on or off in one action',
        'lock_label' => 'Hardware 2FA Required',
        'lock_desc' => 'Managed by organization policy (stays locked)',
        'backup_label' => 'Daily Session Audits',
        'backup_desc' => 'Monitor suspicious sign-in activity from unfamiliar devices',
        'audit_label' => 'API Access Alerts',
        'audit_desc' => 'Receive instant notification when personal tokens are created',
    ],

    'test' => [
        'title' => 'Form Submission Test ($request->all())',
        'desc' => 'Test submitting `<vibe:switch>` controls directly to `FormController@store` and inspect the parsed `$request->all()` payload.',
        'preview_title' => 'Form Testing Sandbox',
        'card_title' => 'Account & Notification Settings',
        'card_desc' => 'Test submitting boolean toggle switch values directly to the backend controller.',
        'push_label' => 'Push Notifications',
        'push_desc' => 'Receive important updates in real-time',
        'backup_label' => 'Automated Backup',
        'backup_desc' => 'Sync data to the cloud every 24 hours',
        'security_label' => 'Critical Security Alerts',
        'security_desc' => 'Send emergency SMS when new login detected',
        'marketing_label' => 'Marketing Emails & Newsletters',
        'marketing_desc' => 'Get weekly tips and attractive offers',
        'submit_btn' => 'Submit Form & Test $request->all()',
    ],

    'props' => [
        'title' => 'API Reference',
        'desc' => 'Complete specification of props and slots available on `<vibe:switch>`, `<vibe:switch.group>`, and `<vibe:switch.all>`.',
        'main_title' => '<vibe:switch> Props',
        'columns' => [
            'prop' => 'Prop',
            'type' => 'Type',
            'default' => 'Default',
            'desc' => 'Description',
        ],
        'items' => [
            'name' => 'Form input `name` attribute. Automatically resolved from `wire:model` when omitted.',
            'id' => 'Unique HTML `id` binding `<input type="checkbox" switch>` and `<label>`.',
            'value' => 'Submitted `value` when toggled ON (defaults to `1` automatically whenever `name` is set and `value` is `null`).',
            'label' => 'Primary label text displayed beside the switch toggle.',
            'description' => 'Optional helper description rendered beneath the label.',
            'checked' => 'Initial active (ON) or inactive (OFF) state.',
            'size' => 'Track height, thumb width, and label scale.',
            'variant' => 'Active track accent color preset.',
            'labelPlacement' => 'Alignment of the label relative to the switch track.',
            'disabled' => 'Disable toggle interaction and dim visual opacity.',
            'error' => 'Explicit validation error message string or boolean state trigger.',
            'errorName' => 'Alternative Laravel `$errors` bag key if different from `name`.',
            'wrapperClass' => 'Extra Tailwind classes merged onto the outer wrapper element.',
        ],
    ],

    'group_props' => [
        'title' => '<vibe:switch.group> Props',
        'items' => [
            'label' => 'Fieldset `<legend>` heading displayed above the switch group.',
            'description' => 'Supplementary helper copy rendered beneath the legend.',
            'orientation' => 'Child layout direction: stacked (`vertical`), inline (`horizontal`), or multi-column `grid`.',
            'columns' => 'Column count at desktop breakpoints when `orientation="grid"`.',
            'required' => 'Append a red required `*` marker next to the fieldset legend.',
            'disabled' => 'Disable all switches and the toggle-all control inside the fieldset.',
            'checkAll' => 'Render a built-in master switch above children (pass a string to customize its label).',
            'checkAllLabel' => 'Explicit label text for the built-in toggle-all switch.',
            'checkAllDescription' => 'Optional helper description rendered beneath the built-in toggle-all switch.',
            'variant' => 'Active track color passed to the built-in toggle-all switch.',
            'size' => 'Scale passed to the built-in toggle-all switch.',
            'labelPlacement' => 'Label placement passed to the built-in toggle-all switch.',
            'error' => 'Explicit group-level validation error message or boolean flag.',
            'errorName' => 'Laravel `$errors` bag key tracked automatically for group validation errors.',
        ],
    ],

    'all_props' => [
        'title' => '<vibe:switch.all> Props',
        'desc' => 'Forwards all `<vibe:switch>` props (`variant`, `size`, `labelPlacement`, `description`, thumb icon slot) and automatically binds `data-vibe-group-all="true"` inside `<vibe:switch.group>`.',
        'items' => [
            'label' => 'Label text for the master switch (defaults to `Select all` / `Pilih semua`).',
        ],
    ],

    'slots' => [
        'title' => 'Slots',
        'items' => [
            'default' => 'Optional SVG icon rendered inside the circular sliding thumb (`[&>svg]:size-[70%]`).',
        ],
    ],
];
