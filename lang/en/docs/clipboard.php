<?php

return [
    'title' => 'Clipboard',
    'badge' => 'Component',
    'group' => 'UI Components',
    'description' => 'Accessible copy-to-clipboard triggers with Invoker Commands (`command="--copy"` + `commandfor`), read-only `field` & `code` boxes, secret `masked` toggle, live-region confirmation bubbles, and Toast feedback.',

    'hero_preview' => [
        'title' => 'Clipboard Showcase',
        'label' => 'Publish Command',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Included by default with Vibe UI; publish the editable Clipboard template anytime:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Pass static text via `value` or target a DOM node ID with `target`. Defaults to `variant="outline"` and `size="md"`.',
        'blade_title' => 'resources/views/example.blade.php',
    ],

    'basic_usage' => [
        'title' => 'Standalone Triggers',
        'desc' => 'Render `<vibe:clipboard>` as compact icon-only triggers (`aria-label`) or labeled action buttons.',
        'preview_title' => 'Icon & Labeled Copy Buttons',
        'copy_token' => 'Copy Token',
        'copy_url' => 'Copy URL',
    ],

    'target' => [
        'title' => 'Copying from Target Elements (Invoker Commands)',
        'desc' => 'Point `target` to any DOM element ID. Uses native HTML Invoker Commands (`command="--copy"` + `commandfor`) with automatic click fallback on older browsers.',
        'preview_title' => 'Copy Text & Read-Only Input by ID',
        'target_label' => 'Copy Webhook Endpoint',
        'command_note' => 'Component command:',
    ],

    'field_code' => [
        'title' => 'Field & Code Box Variants',
        'desc' => 'Use `variant="field"` (`input` alias) for share links or secrets (pair with `masked` to hide text until revealed) and `variant="code"` (`box` alias) for terminal commands.',
        'preview_title' => 'Read-Only Field, Masked Secret & Code Snippet',
        'api_label' => 'Production Secret Key',
        'api_desc' => 'Keep this token private. Copying still copies the unmasked value.',
        'share_label' => 'Public Share Link',
    ],

    'sizes_bubbles' => [
        'title' => 'Sizes, Bubbles & Toast',
        'desc' => 'Scale cleanly from `xs` (28px) to `xl` (44px), adjust confirmation bubble placement (`top`, `bottom`, `left`, `right`, `false`), or emit a Vibe Toast via `toast`.',
        'preview_title' => 'Proportional Scales, Bubble & Toast Feedback',
        'with_toast' => 'Copy with Toast',
        'bubble_right' => 'Bubble Right',
    ],

    'hover_block' => [
        'title' => 'Repeated Copyable Blocks (.vibe-copyable)',
        'desc' => 'Wrap repeated code blocks or token panels inside `.vibe-copyable` so the trigger reveals smoothly on hover/focus and remains accessible on touch screens.',
        'preview_title' => 'Hover & Keyboard-Accessible Block',
    ],

    'bank_account' => [
        'title' => 'Large Bank Account Number',
        'desc' => 'Pair prominent `tabular-nums` account typography (spaced for readability) with raw numeric `value` copying so banking apps receive unformatted digits cleanly.',
        'preview_title' => 'Bank Transfer / Virtual Account Card',
        'bank_label' => 'Bank Mandiri · Virtual Account',
        'holder_name' => 'PT Teknovate Digital Indonesia',
        'badge' => 'Instant Verification',
        'copy_btn' => 'Copy',
        'copied_btn' => 'Copied',
        'toast_copied' => 'Account number copied to clipboard.',
    ],

    'api' => [
        'title' => 'API Reference',
        'desc' => 'Props and JS API helpers verified from `resources/views/vibe/clipboard/index.blade.php` and `resources/js/vibe/core.js`. Call `window.VibeClipboard.copy(text, opts)` or `$vibe.copy(text)` programmatically.',
        'main_title' => '<vibe:clipboard> Props',
        'events_title' => 'Programmatic JS Helpers',
        'events_headers' => ['Helper', 'Arguments', 'Description'],
        'main_props' => [
            ['value', 'string | null', 'null', 'Static or dynamic text copied directly when clicked.'],
            ['target', 'string | null', 'null', 'Target DOM element ID copied via `commandfor` / Invoker fallback.'],
            ['variant', "'outline' | 'ghost' | 'primary' | 'secondary' | 'surface' | 'default' | 'field' | 'input' | 'code' | 'box'", "'outline'", 'Button style preset or read-only box mode (`input` -> `field`, `box` -> `code`).'],
            ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl' | 'icon-xs' | 'icon-sm' | 'icon-md' | 'icon-lg' | 'icon-xl'", "'md'", 'Height, padding, and icon scale matching `<vibe:button>` and `<vibe:input>`.'],
            ['label', 'string | null', 'null', 'Field heading above box modes, or visible trigger text when `$slot` is empty.'],
            ['description', 'string | null', 'null', 'Helper copy displayed beneath `label` in box modes.'],
            ['copyLabel', 'string | null', 'null', 'Custom idle label or tooltip text (`__("vibe/clipboard.copy")`).'],
            ['copiedLabel', 'string | null', 'null', 'Feedback message shown and announced via `role="status"` after copy.'],
            ['failedLabel', 'string | null', 'null', 'Feedback text shown when browser denies clipboard permissions.'],
            ['bubble', "'top' | 'bottom' | 'left' | 'right' | false", "'top'", 'Floating confirmation bubble placement (`false` keeps screen-reader announcement only).'],
            ['duration', 'int', '2000', 'Milliseconds before copied feedback state resets (minimum 300ms).'],
            ['toast', 'bool | string', 'false', 'Fires a Vibe Toast notification alongside inline bubble feedback.'],
            ['masked', 'bool', 'false', 'Masks field value as bullets with a show/hide eye toggle while copying plain text.'],
            ['prefix', 'string | null', 'null', 'Leading prefix token (e.g. `$`) rendered inside `field` or `code` boxes.'],
            ['icon', 'string | null', 'null', 'Custom SVG icon markup overriding default copy/check icons.'],
            ['tooltip', 'string | null', 'null', 'Fallback native `title` attribute when `ariaLabel` is omitted.'],
            ['ariaLabel', 'string | null', 'null', 'Accessible name applied to icon-only copy buttons.'],
            ['disabled', 'bool', 'false', 'Disables copying and visual interaction.'],
            ['id', 'string | null', 'Auto-generated', 'Explicit HTML ID applied to the clipboard element or field container.'],
            ['wrapperClass', 'string | null', 'null', 'Extra CSS classes merged on the outer field/code box container.'],
        ],
        'events' => [
            ['window.VibeClipboard.copy(text, opts?)', 'string, object?', 'Copies text asynchronously using `navigator.clipboard` with legacy textarea fallback.'],
            ['$vibe.copy(text, opts?)', 'string, object?', 'Alpine magic wrapper forwarding cleanly to `VibeCore.copy()`.'],
        ],
    ],
];
