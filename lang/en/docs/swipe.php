<?php

return [
    'title' => 'Swipe Button',
    'badge' => 'Component',
    'group' => 'Actions & Buttons',
    'description' => 'Interactive slide-to-confirm gesture button supporting `<vibe:button.swipe>` alias, native `@click` & `form.requestSubmit()` triggers, 5 ergonomic sizes, rounded-full capsules, haptic feedback, and Livewire auto-loading.',

    'hero_preview' => [
        'title' => 'Swipe Button Showcase',
        'label' => 'Slide to authorize payment',
        'confirmed' => 'Payment Authorized!',
        'toast' => 'Transaction authorized successfully!',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Included by default with Vibe UI; publish editable Swipe templates anytime:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Place `<vibe:swipe>` (or `<vibe:button.swipe>`) directly inside cards, modals, or `<form>` tags. Attach standard `@click`, `wire:click`, or `type="submit"` handlers.',
        'blade_title' => 'resources/views/example.blade.php',
        'label' => 'Slide to confirm',
        'confirmed' => 'Confirmed!',
    ],

    'basic_usage' => [
        'title' => 'Slide-to-Confirm & Click Interoperability',
        'desc' => 'Reaching `threshold` (default `0.88`) fires native click handlers automatically, updates label feedback, and locks at the completed position.',
        'preview_title' => 'Confirm Order Swipe & Native Click Counter',
        'card_title' => 'Confirm Dispatch',
        'card_desc' => 'Swipe across the track to emit `@click` natively.',
        'label' => 'Slide to execute',
        'confirmed' => 'Executed!',
        'counter' => 'Native Click Count:',
        'toast' => 'Order dispatched cleanly!',
    ],

    'form_submit' => [
        'title' => 'Form Submission (`type="submit"`)',
        'desc' => 'With `type="submit"` and `name`, `<vibe:swipe>` validates constraints via `form.requestSubmit()` before submitting.',
        'preview_title' => 'Checkout Authorization Form',
        'input_label' => 'Destination Account',
        'input_ph' => 'e.g. 8219-3910-2910',
        'label' => 'Slide to Pay $250.00',
        'confirmed' => 'Payment Sent!',
        'toast' => 'Checkout form submitted!',
    ],

    'sizes' => [
        'title' => 'Ergonomic Sizes (`xs` to `xl`)',
        'desc' => 'Select across 5 ergonomic scales: `xs` (32px), `sm` (36px), `md` (44px default), `lg` (48px), and `xl` (56px).',
        'preview_title' => 'Height Scale Comparison',
        'label' => 'Slide to confirm',
    ],

    'corner_shape' => [
        'title' => 'Rounded Capsule (`class="rounded-full"`)',
        'desc' => 'Use default button corner radii or apply Tailwind `class="rounded-full"` for smooth capsule slider tracks — never use a `pill` attribute.',
        'preview_title' => 'Default Radius vs Pill Capsule',
        'standard_label' => 'Standard Radius (Default)',
        'pill_label' => 'Capsule (`class="rounded-full"`)',
        'label_standard' => 'Slide standard corners',
        'label_pill' => 'Slide rounded-full capsule',
    ],

    'variants' => [
        'title' => 'Semantic Variants',
        'desc' => 'Style tracks and handles using `primary`, `success`, `destructive` (`danger`), `warning`, `info`, or `secondary`.',
        'preview_title' => 'Color Variants',
        'slide_continue' => 'Primary: Continue',
        'slide_pay' => 'Success: Pay Invoice',
        'slide_delete' => 'Destructive: Delete Account',
        'slide_cancel' => 'Warning: Cancel Plan',
        'slide_sync' => 'Info: Sync Storage',
        'slide_archive' => 'Secondary: Archive',
    ],

    'reset_disabled' => [
        'title' => 'Auto-Reset, External Reset & Disabled State',
        'desc' => 'Enable `:autoReset="true"` (2000ms) or pass milliseconds, emit `$dispatch(\'reset-swipe\', id)`, or lock interaction with `:disabled="true"` / `:loading="true"`.',
        'preview_title' => 'Reset Event & Disabled States',
        'label' => 'Slide to test reset',
        'confirmed' => 'Triggered!',
        'btn_reset' => 'Reset Handle',
        'disabled_label' => 'Disabled Swipe Control',
    ],

    'api' => [
        'title' => 'API Reference',
        'desc' => 'Props and events verified directly from `resources/views/vibe/swipe/index.blade.php`.',
        'main_title' => '<vibe:swipe> & <vibe:button.swipe> Props',
        'events_title' => 'DOM & Window Events',
        'events_headers' => ['Event Name', 'Detail Payload', 'Description'],
        'main_props' => [
            ['name', 'string | null', 'null', 'Form input `name` submitted cleanly when used inside `<form>`.'],
            ['value', 'string', "'1'", 'Input value submitted on confirmation when `name` is present.'],
            ['id', 'string | null', 'Auto (`vibe-swipe-*`)', 'Unique element ID referenced when dispatching `$dispatch(\'reset-swipe\', id)`.'],
            ['type', "'button' | 'submit'", "'button'", '`submit` invokes native `form.requestSubmit()` validation upon completion.'],
            ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Ergonomic track height (32px, 36px, 44px, 48px, 56px).'],
            ['variant', "'primary' | 'success' | 'destructive' | 'danger' | 'warning' | 'info' | 'secondary'", "'primary'", 'Semantic color preset applied to track, progress fill, and draggable thumb.'],
            ['label', 'string | null', 'Localized string', 'Prompt text displayed across the track while idle.'],
            ['confirmedLabel', 'string | null', 'Localized string', 'Confirmation text displayed after reaching completion threshold.'],
            ['loadingLabel', 'string | null', 'Localized string', 'Text shown alongside the spinner while `loading` is true.'],
            ['threshold', 'float', '0.88', 'Minimum horizontal travel progress ratio (`0`–`1`) needed to trigger completion.'],
            ['autoReset', 'bool | int', 'false', 'Resets handle back to origin automatically (`true` = 2000ms, or custom integer ms).'],
            ['disabled', 'bool', 'false', 'Prevents dragging and dims track appearance.'],
            ['readonly', 'bool', 'false', 'Prevents interaction while retaining readable visual emphasis.'],
            ['loading', 'bool', 'false', 'Locks handle and renders animated spinner state during async network calls.'],
            ['haptic', 'bool', 'true', 'Triggers brief Web Vibration API feedback on mobile devices on threshold cross.'],
            ['icon', 'string | null', 'null', 'Custom SVG string rendered inside the idle handle knob.'],
            ['confirmedIcon', 'string | null', 'null', 'Custom SVG string rendered inside the confirmed handle knob.'],
            ['loadingIcon', 'string | null', 'null', 'Custom SVG string overriding default loading spinner inside knob.'],
            ['wrapperClass', 'string | null', 'null', 'Extra CSS classes merged on the outer track wrapper.'],
        ],
        'events' => [
            ['click', 'MouseEvent', 'Fired natively via internal `<button>` element upon swipe confirmation.'],
            ['swipe:confirmed', '{ id, value }', 'Dispatched once swipe crosses completion `threshold`.'],
            ['swipe:start', 'none', 'Emitted immediately when pointer/touch dragging starts.'],
            ['swipe:swiping', '{ progress, currentX, maxX }', 'Continuously emitted during drag movements.'],
            ['swipe:reset', 'none', 'Emitted when thumb handle returns cleanly to rest position.'],
            ['reset-swipe', 'string (id)', 'Global Window event listened for externally resetting matching `<vibe:swipe>`.'],
        ],
    ],
];
