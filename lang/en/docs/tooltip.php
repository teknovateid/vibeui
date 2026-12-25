<?php

return [
    'title' => 'Tooltip',
    'badge' => 'Overlay',
    'group' => 'Overlay',
    'description' => 'Lightweight hover and focus hint powered by the native `popover="hint"` API (with graceful fallback), automatic viewport flipping, optional directional arrow, `toggletip` click mode, and a zero-wrapper `vibe:tooltip` attribute.',

    'hero_preview' => [
        'title' => 'Tooltip Showcase',
        'save_btn' => 'Save changes',
        'save_tip' => 'Save changes to your workspace (Ctrl+S)',
        'info_label' => 'More about API rate limits',
        'info_tip' => 'Requests are limited to 120 per minute per token. Upgrade your plan for higher throughput.',
        'surface_btn' => 'Surface variant',
        'surface_tip' => 'Matches popover card surface with subtle border.',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Publish the Blade component into your application via Artisan. The global `tooltip.js` runtime is already bundled in `resources/js/vibe/app.js`.',
        'cli_title' => 'Artisan CLI',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Wrap any interactive trigger inside `<vibe:tooltip>` with the `text` prop. Defaults to `position="top"`, `variant="default"`, `delay="180"`, `offset="6"`, and `arrow="true"`.',
        'blade_title' => 'Basic Tooltip',
        'trigger' => 'Hover or focus me',
        'text' => 'Helpful clarification without leaving context.',
    ],

    'positions' => [
        'title' => 'Positions',
        'desc' => 'Supports 4 placement directions (`top`, `bottom`, `left`, `right`). Tooltips automatically flip to the opposite side when near a viewport edge while keeping the arrow aligned to the trigger center.',
        'preview_title' => 'Placement Directions',
        'top' => 'Top',
        'bottom' => 'Bottom',
        'left' => 'Left',
        'right' => 'Right',
        'tip_top' => 'Appears above the trigger',
        'tip_bottom' => 'Appears below the trigger',
        'tip_left' => 'Appears to the left',
        'tip_right' => 'Appears to the right',
    ],

    'variants' => [
        'title' => 'Variants & Arrow',
        'desc' => 'Choose between high-contrast `default` (`bg-foreground text-background`) and bordered `surface` (`bg-popover`). Set `:arrow="false"` to hide the pointer diamond.',
        'preview_title' => 'Style Variants',
        'default_btn' => 'Default',
        'surface_btn' => 'Surface',
        'no_arrow_btn' => 'No arrow',
        'default_tip' => 'High-contrast default tooltip',
        'surface_tip' => 'Bordered popover surface tooltip',
        'no_arrow_tip' => 'Clean tooltip without arrow',
    ],

    'toggletip' => [
        'title' => 'Toggletip & Rich Content',
        'desc' => 'Enable `toggletip` on help buttons (`?` or `i`) so users can also reveal supplemental information by click, tap, or `Enter` with `aria-expanded` synced automatically. Pass custom markup using the `content` slot.',
        'preview_title' => 'Toggletip Help Button',
        'label' => 'Webhook signing secret',
        'aria' => 'Learn how webhook signing works',
        'heading' => 'Signature verification',
        'body' => 'Every webhook request includes an `X-Vibe-Signature` HMAC-SHA256 header computed with this secret.',
    ],

    'attribute_mode' => [
        'title' => 'Attribute Mode (`vibe:tooltip`)',
        'desc' => 'For icon-only buttons or dense UI toolbars, apply `vibe:tooltip="..."` directly instead of native HTML `title="..."` to avoid extra wrapper DOM and prevent double browser tooltips. Always keep `aria-label` on icon-only controls.',
        'preview_title' => 'Zero-Wrapper Attribute Mode',
        'copy_label' => 'Copy token',
        'delete_label' => 'Delete item',
        'code_title' => 'Replacing Native title Attributes',
    ],

    'api' => [
        'title' => 'API Reference',
        'desc' => 'Complete specification for `<vibe:tooltip>` props, slots, and `vibe:tooltip` HTML attributes.',
        'main_title' => 'Tooltip Props (`<vibe:tooltip>`)',
        'main_props' => [
            ['id', 'string | null', 'auto', 'Unique ID for rich/toggletip panels (`uniqid(\'tooltip-\')`).'],
            ['text', 'string | null', 'null', 'Plain tooltip message (alternative to the `content` slot).'],
            ['position', "'top' | 'bottom' | 'left' | 'right'", "'top'", 'Preferred placement direction; flips automatically near viewport edges.'],
            ['variant', "'default' | 'surface'", "'default'", 'Visual style: high-contrast `default` or bordered `surface`.'],
            ['delay', 'int', '180', 'Open delay in milliseconds on pointer hover or focus.'],
            ['offset', 'int', '6', 'Gap in pixels between the trigger and tooltip panel.'],
            ['arrow', 'bool', 'true', 'Displays a directional arrow pointing to the trigger center.'],
            ['toggletip', 'bool', 'false', 'Enables click/tap/`Enter` toggle mode for `?` / `i` help buttons with `aria-expanded`.'],
            ['disabled', 'bool', 'false', 'Disables the tooltip while rendering the trigger unchanged.'],
        ],
        'slots_title' => 'Slots',
        'slots' => [
            ['default', 'Interactive trigger element (`<button>`, `<a>`, or inline text wrapped automatically with `tabindex="0"`).'],
            ['content', 'Optional rich tooltip content rendered inside the floating hint panel (enables rich/toggletip panel mode).'],
        ],
        'attrs_title' => 'HTML Attributes (Zero-Wrapper Mode)',
        'attrs_headers' => ['Attribute', 'Example', 'Description'],
        'attrs' => [
            ['vibe:tooltip', 'vibe:tooltip="Copy"', 'Displays a singleton floating hint on hover/focus without adding wrapper elements.'],
            ['vibe:tooltip:position', 'vibe:tooltip:position="bottom"', 'Overrides placement direction (`top`, `bottom`, `left`, `right`).'],
            ['vibe:tooltip:variant', 'vibe:tooltip:variant="surface"', 'Switches style between `default` and `surface`.'],
            ['vibe:tooltip:delay', 'vibe:tooltip:delay="0"', 'Overrides open delay in milliseconds.'],
            ['vibe:tooltip:offset', 'vibe:tooltip:offset="8"', 'Overrides pixel gap from the trigger element.'],
            ['vibe:tooltip:arrow', 'vibe:tooltip:arrow="false"', 'Hides the pointer arrow when set to `"false"`.'],
        ],
    ],
];
