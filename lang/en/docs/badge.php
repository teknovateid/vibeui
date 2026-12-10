<?php

return [
    'title' => 'Badge',
    'badge' => 'Component',
    'group' => 'UI Components',
    'description' => 'Versatile status badge supporting 9 visual variants, 5 proportional sizes (`xs`–`xl`), pulsing dots, prefixes/suffixes, animations, dismissible tags, and `wire:navigate` links.',

    'hero_preview' => [
        'title' => 'Badge Showcase',
        'live' => 'Live Production',
        'version' => '2.4.0',
        'tag' => 'Laravel 12',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Included by default with Vibe UI; publish editable templates whenever custom badge markup is needed:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Render `<vibe:badge>` anywhere in your Blade views. Defaults to `variant="default"` and `size="md"`.',
        'blade_title' => 'resources/views/example.blade.php',
        'label' => 'Badge',
    ],

    'variants' => [
        'title' => 'Variants',
        'desc' => 'Use `variant` to pair core surface badges (`default`, `primary`, `secondary`, `outline`, `ghost`) with semantic status tones (`destructive`, `success`, `warning`, `info`).',
        'preview_title' => 'Badge Variants',
        'core_heading' => 'Core Variants',
        'semantic_heading' => 'Semantic Variants',
        'items' => [
            'default' => 'Default',
            'primary' => 'Primary',
            'secondary' => 'Secondary',
            'outline' => 'Outline',
            'ghost' => 'Ghost',
            'destructive' => 'Destructive',
            'success' => 'Success',
            'warning' => 'Warning',
            'info' => 'Info',
        ],
    ],

    'sizes' => [
        'title' => 'Sizes',
        'desc' => 'Use `size` across all 5 scales (`xs`, `sm`, `md` default, `lg`, `xl`), scaling height, padding, font size, dots, and icons proportionally.',
        'preview_title' => 'Badge Sizes (xs–xl)',
    ],

    'pill' => [
        'title' => 'Rounded / Pill',
        'desc' => 'Add Tailwind `class="rounded-full"` for pill-shaped badges without extra component props.',
        'preview_title' => 'Pill Badges (rounded-full)',
        'primary' => 'Primary Pill',
        'secondary' => 'Secondary Pill',
        'success' => 'Success Pill',
        'warning' => 'Warning Pill',
    ],

    'dot' => [
        'title' => 'Status Dot & Pulse',
        'desc' => 'Enable `dot` to display a semantic indicator dot, and pair with `dotPulse` for a continuous ping animation.',
        'preview_title' => 'Status Dots & Dot Pulse',
        'online' => 'Online',
        'away' => 'Busy',
        'offline' => 'Offline',
        'maintenance' => 'Maintenance',
    ],

    'animation' => [
        'title' => 'Badge Animations',
        'desc' => 'Apply ring glow with `pulse` (`animation="pulse"`) or keyframed motion via `animation` (`"pop"`, `"bounce"`, `"shake"`, `"wobble"`).',
        'preview_title' => 'Pulse & Keyframe Animations',
        'live' => 'LIVE STREAM',
        'active' => 'System Online',
        'new_tag' => 'New Feature',
    ],

    'icons_addons' => [
        'title' => 'Icons, Prefix & Suffix',
        'desc' => 'Pass `#icon` or `#trailingIcon` slots for inline SVGs, or `prefix` and `suffix` strings for monospaced units and versions.',
        'preview_title' => 'Icons & Text Affixes',
        'featured' => 'Featured',
        'verified' => 'Verified',
    ],

    'dismissible' => [
        'title' => 'Dismissible Badges',
        'desc' => 'Enable `dismissible` to attach an accessible close trigger that removes the badge on click.',
        'preview_title' => 'Interactive Dismissible Chips',
    ],

    'link' => [
        'title' => 'As Link',
        'desc' => 'Pass `href` to render an accessible `<a>` hyperlink styled as a badge with automatic `wire:navigate` support.',
        'preview_title' => 'Link Badge (href)',
        'changelog' => 'View Changelog v2.4',
    ],

    'api' => [
        'title' => 'API Reference',
        'desc' => 'Complete prop and slot definitions verified from `resources/views/vibe/badge/index.blade.php`.',
        'main_title' => '<vibe:badge> Props',
        'slots_title' => 'Slots',
        'main_props' => [
            ['variant', "'default' | 'primary' | 'secondary' | 'outline' | 'ghost' | 'destructive' | 'danger' | 'success' | 'warning' | 'info'", "'default'", 'Color palette and visual style (`danger` aliases `destructive`).'],
            ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Height, padding, typography, icon, and dot scale.'],
            ['icon', 'string | null', 'null', 'Leading icon fallback prop (or use named `#icon` slot).'],
            ['trailingIcon', 'string | null', 'null', 'Trailing icon fallback prop (or use named `#trailingIcon` slot).'],
            ['prefix', 'string | null', 'null', 'Text prefix rendered before `$slot` when `#icon` is omitted.'],
            ['suffix', 'string | null', 'null', 'Text suffix rendered after `$slot` when `#trailingIcon` is omitted.'],
            ['dot', 'bool', 'false', 'Displays a semantic status indicator dot on the leading side.'],
            ['dotPulse', 'bool', 'false', 'Adds a continuous ping radar effect to the status dot.'],
            ['pulse', 'bool', 'false', 'Applies continuous `.animate-vibe-pulse` emphasis animation.'],
            ['animation', "'pulse' | 'pop' | 'bounce' | 'shake' | 'wobble' | false", 'false', 'Keyframe attention animation preset applied to the badge.'],
            ['dismissible', 'bool', 'false', 'Renders an accessible close button (`@click.stop`) removing the badge.'],
            ['href', 'string | null', 'null', 'Renders badge as an `<a href>` anchor with button-like press feedback.'],
            ['navigate', 'bool | null', 'null', 'Controls `wire:navigate` on link badges; enabled by default for internal links.'],
            ['class', 'string | null', 'null', 'Extra Tailwind utilities merged via `twMerge` (use `rounded-full` for pills).'],
        ],
        'slots' => [
            ['default ($slot)', 'Primary text label or inline badge content.'],
            ['icon', 'Named slot for leading SVG icon on the left side.'],
            ['trailingIcon', 'Named slot for trailing SVG icon on the right side.'],
        ],
    ],
];
