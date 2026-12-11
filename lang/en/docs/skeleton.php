<?php

return [
    'title' => 'Skeleton',
    'badge' => 'Component',
    'group' => 'UI Components',
    'description' => 'Accessible shimmer loading placeholders (`aria-busy="true"`) featuring text paragraphs, avatars, cards, buttons, and custom rectangles.',

    'hero_preview' => [
        'title' => 'Loading Placeholder Presets',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Included by default with Vibe UI; publish editable Blade templates anytime:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Drop `<vibe:skeleton />` with `variant`, `lines`, or explicit CSS dimensions while async content loads.',
        'blade_title' => 'resources/views/example.blade.php',
    ],

    'variants' => [
        'title' => 'Shape Variants (`text`, `circle`, `rect`, `button`, `card`)',
        'desc' => 'Switch shape presets automatically matched to circular avatars, rectangular banners, action buttons, and composite profile cards.',
        'preview_title' => 'All Built-in Shape Variants',
    ],

    'lines' => [
        'title' => 'Multi-Line Text Blocks & Custom Dimensions',
        'desc' => 'Pass `lines="3"` to auto-stagger line widths (`w-full`, `w-11/12`, `w-2/3`), override `width`/`height` inline styles, override `rounded`, or disable shimmer with `:animated="false"`.',
        'preview_title' => 'Staggered Lines, Sizing & Static Mode',
        'multi_heading' => '3 Staggered Text Lines',
        'custom_heading' => 'Custom Dimensions & Static (animated=false)',
    ],

    'api' => [
        'title' => 'API Reference',
        'desc' => 'Complete prop specifications verified from `resources/views/vibe/skeleton/index.blade.php`.',
        'main_title' => '<vibe:skeleton> Props',
        'main_props' => [
            ['variant', "'text' | 'circle' | 'avatar' | 'rect' | 'card' | 'button'", "'text'", 'Preset placeholder geometry (`card` renders an avatar + 2 header lines + 3 body lines).'],
            ['lines', 'int', '1', 'Number of auto-staggered lines rendered when `variant="text"`.'],
            ['width', 'string | null', 'null', 'Inline CSS width override (e.g. `"12rem"` or `"60%"`).'],
            ['height', 'string | null', 'null', 'Inline CSS height override (e.g. `"140px"`).'],
            ['rounded', 'string | null', 'null', 'Tailwind radius override replacing the variant default (`rounded-full`, `rounded-xl`, etc.).'],
            ['animated', 'bool', 'true', 'Enables subtle shimmer pulse animation (`vibe-skeleton-animated`).'],
            ['class', 'string | null', 'null', 'Additional Tailwind utility classes merged onto the placeholder root.'],
        ],
    ],
];
