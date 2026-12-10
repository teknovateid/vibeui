<?php

return [
    'title' => 'Input',
    'badge' => 'Component',
    'group' => 'Form & Input',
    'family_label' => 'Input Family',
    'description' => 'Modern and flexible text input component supporting 5 visual variants, 5 sizes, leading/trailing icons, prefix/suffix affixes, error & disabled states, and seamless Livewire wire:model binding.',

    'hero_preview' => [
        'title' => 'Featured Text Input Preview',
        'label' => 'Email Address',
        'placeholder' => 'name@company.com',
        'info' => 'We will never share your email with third parties.',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Publish the Input component family (base text input plus currency, number, phone, OTP, quantity, generator, multiple tags, and file upload inputs) via the Artisan CLI.',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Render an input field cleanly using `<vibe:input>` with integrated label and validation support.',
        'blade_title' => 'Minimal Input',
    ],

    // Section 1: Basic Usage
    'basic_usage' => [
        'title' => 'Basic Usage',
        'desc' => 'Use `<vibe:input>` to create an input with an integrated label. The `name` prop automatically syncs with `id` and Laravel validation.',
        'preview_title' => 'Basic Input',
        'label' => 'Full Name',
        'placeholder' => 'Enter your full name...',
    ],

    // Section 2: Variants
    'variants' => [
        'title' => 'Visual Variants',
        'desc' => 'The `variant` prop controls the container appearance across 5 styles (`primary`, `outline`, `filled`, `flush`, `ghost`).',
        'preview_title' => 'Input Visual Variants',
        'primary' => [
            'label' => 'Primary (Default)',
            'placeholder' => 'Default variant with primary focus ring...',
        ],
        'outline' => [
            'label' => 'Outline',
            'placeholder' => 'Neutral border variant...',
        ],
        'filled' => [
            'label' => 'Filled',
            'placeholder' => 'Solid background look...',
        ],
        'flush' => [
            'label' => 'Flush',
            'placeholder' => 'Bottom border line only...',
        ],
        'ghost' => [
            'label' => 'Ghost',
            'placeholder' => 'Transparent background...',
        ],
    ],

    // Section 3: Sizes
    'sizes' => [
        'title' => 'Sizes',
        'desc' => '5 size options available: `xs` (28px), `sm` (32px), `md` (36px, default), `lg` (40px), and `xl` (44px).',
        'preview_title' => 'Input Sizes',
        'xs' => [
            'label' => 'Extra Small (xs)',
            'placeholder' => 'Height 28px, text-xs...',
        ],
        'sm' => [
            'label' => 'Small (sm)',
            'placeholder' => 'Height 32px, text-xs...',
        ],
        'md' => [
            'label' => 'Medium (md)',
            'placeholder' => 'Height 36px, text-sm...',
        ],
        'lg' => [
            'label' => 'Large (lg)',
            'placeholder' => 'Height 40px, text-sm...',
        ],
        'xl' => [
            'label' => 'Extra Large (xl)',
            'placeholder' => 'Height 44px, text-base...',
        ],
    ],

    // Section 4: Icons & Addons
    'icons_addons' => [
        'title' => 'Icons & Addons',
        'desc' => 'Use `<x-slot:icon>` on the leading edge and `<x-slot:trailingIcon>` on the trailing edge, or pass `prefix` / `suffix` for text affixes.',
        'preview_title' => 'Icons & Addons',
        'search' => [
            'label' => 'Quick Search',
            'placeholder' => 'Search products, articles, or users...',
        ],
        'price' => [
            'label' => 'Unit Price',
            'placeholder' => '0.00',
        ],
        'website' => [
            'label' => 'Store Subdomain',
            'placeholder' => 'store-name',
        ],
    ],

    // Section 5: Rounded / Pill
    'pill' => [
        'title' => 'Rounded Pill Style',
        'desc' => 'Use Tailwind\'s `class="rounded-full"` utility class to make fully rounded pill-shaped search bars or inputs.',
        'preview_title' => 'Rounded Pill Style Input',
        'placeholder' => 'Type search keywords...',
    ],

    // Section 6: Helper & Description
    'helper' => [
        'title' => 'Description & Help Text',
        'desc' => 'Use `description` for guidance below the label and `info` for helper notes beneath the input box.',
        'preview_title' => 'Label Description & Helper Text',
        'label' => 'Official Email Address',
        'placeholder' => 'name@company.com',
        'description' => 'This email will be used for transaction confirmations and account activation.',
        'info' => 'Ensure your email domain is active and can receive messages.',
    ],

    // Section 7: Error & Validation
    'error' => [
        'title' => 'Error, Validation & Shake Animation',
        'desc' => 'Automatically reads Laravel `$errors` matching `name` (or `errorName`), or accepts an explicit `error` string. Enable `:animation="true"` or `animation="shake"` for validation shake feedback.',
        'preview_title' => 'Validation Error State & Shake Animation',
        'label' => 'User Email',
        'placeholder' => 'invalid-email@',
        'message' => 'The email address format you entered is invalid.',
    ],

    // Section 8: Status
    'status' => [
        'title' => 'Status: Disabled & Readonly',
        'desc' => 'Supports `disabled` and `readonly` attributes with accessible visual and pointer treatment.',
        'preview_title' => 'Disabled & Readonly Status',
        'disabled_label' => 'License Key (Disabled)',
        'readonly_label' => 'Tracking Number (Readonly)',
    ],

    // Section 9: Livewire
    'livewire' => [
        'title' => 'Livewire Integration',
        'desc' => 'Works seamlessly with `wire:model`, `wire:model.live`, and `wire:model.blur` directives.',
        'preview_title' => 'Livewire Model Binding Integration',
        'label' => 'Live Filter Input',
        'placeholder' => 'Type to instantly filter...',
    ],

    'livewire_demo' => [
        'email_label' => 'Email',
        'email_info' => 'Used for login.',
        'save_btn' => 'Save Changes',
    ],

    // Section 10: API Reference
    'props' => [
        'title' => 'API Reference',
        'desc' => 'Complete props and named slots reference for `<vibe:input>`.',
        'main_title' => '<vibe:input> Props',
        'columns' => [
            'prop' => 'Prop',
            'type' => 'Type',
            'default' => 'Default',
            'desc' => 'Description',
        ],
    ],

    'slots' => [
        'title' => 'Slots',
        'desc' => 'Available named slots for the input component.',
        'columns' => [
            'slot' => 'Slot',
            'desc' => 'Description',
        ],
    ],

    'props_items' => [
        'label' => 'Label text displayed above the input.',
        'id' => 'HTML `id` attribute (auto-derived from `name` or `uniqid()`).',
        'name' => 'HTML `name` attribute (inferred from `wire:model` if omitted).',
        'type' => 'Native HTML input type (`text`, `email`, `password`, `number`, `url`, `tel`, etc.).',
        'size' => 'Input height & font scale (`xs`, `sm`, `md`, `lg`, `xl`).',
        'variant' => 'Visual surface style (`primary`, `outline`, `filled`, `flush`, `ghost`).',
        'description' => 'Helper copy shown directly below the label and above the field.',
        'info' => 'Helper note rendered beneath the field (hidden automatically when an error is active).',
        'error' => 'Explicit error message string or boolean error state toggle.',
        'errorName' => 'Override Laravel `$errors` lookup key when it differs from `name` (e.g. `user.phone`).',
        'animation' => 'Animation keyframe effect (`shake`, `pop`, `pulse`, `wobble`, `auto`, or `true` to shake when invalid).',
        'prefix' => 'Static text affix rendered at the left edge inside the control (e.g. `https://`, `$`).',
        'suffix' => 'Static text affix rendered at the right edge inside the control (e.g. `.com`, `/month`).',
        'icon' => 'Leading SVG icon markup or string (prefer `<x-slot:icon>`).',
        'trailingIcon' => 'Trailing SVG icon markup or string (prefer `<x-slot:trailingIcon>`).',
        'viewable' => 'Show interactive reveal/hide eye toggle button when `type="password"`.',
        'disabled' => 'Disable user input and apply muted disabled styles.',
        'readonly' => 'Make input value read-only while keeping it selectable and submittable.',
        'wrapperClass' => 'Additional utility classes merged onto the outer field wrapper.',
    ],

    'slots_items' => [
        'icon' => 'Leading icon SVG rendered inside `<x-slot:icon>`.',
        'trailingIcon' => 'Trailing icon SVG rendered inside `<x-slot:trailingIcon>`.',
    ],

    'test' => [
        'title' => 'Form Testing ($request->all())',
        'badge' => 'Live Controller Test',
        'desc' => 'Submit multiple `<vibe:input>` fields directly to `FormController@store` and inspect the parsed `$request->all()` payload in a live response modal.',
        'preview_title' => 'Form Testing Sandbox',
        'card_title' => 'Profile & Account Data Form',
        'card_desc' => 'Test submitting various input field values directly to the backend controller.',
        'username_label' => 'Username',
        'email_label' => 'Email Address',
        'password_label' => 'Password',
        'phone_label' => 'Phone Number',
        'budget_label' => 'Estimated Budget',
        'submit_btn' => 'Submit Form & Test $request->all()',
    ],
];
