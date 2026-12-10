<?php

return [
    'title' => 'Avatar',
    'badge' => 'Component',
    'group' => 'UI Components',
    'description' => 'Profile avatar rendering images, auto-extracted `name` initials, deterministic `auto` color hashing, presence indicators, and overlapping `<vibe:avatar.group>` stacks.',

    'hero_preview' => [
        'title' => 'Avatar Showcase',
        'team' => 'Core Engineering',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Included by default with Vibe UI; publish editable avatar and group templates anytime:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Pass `src` for photos, `name` for auto-extracted initials, explicit `initials`, a custom icon via `$slot`, or omit all for the default silhouette fallback.',
        'blade_title' => 'resources/views/example.blade.php',
    ],

    'basic_usage' => [
        'title' => 'Fallbacks & Initials',
        'desc' => 'Gracefully falls back from broken or empty `src` URLs to `initials`, auto-extracted `name` characters, custom slot SVG icons, or the built-in silhouette.',
        'preview_title' => 'Photo, Auto Name Initials, Custom Icon & Silhouette',
        'image_label' => 'Profile Photo',
        'name_label' => 'Auto Initials (name)',
        'custom_icon_label' => 'Custom Icon Slot',
        'fallback_label' => 'Silhouette',
    ],

    'sizes' => [
        'title' => 'Sizes',
        'desc' => 'Switch across 6 proportional dimensions from `xs` (24px) up to `2xl` (64px) with `' . 'md' . '` (40px) as default.',
        'preview_title' => 'Avatar Sizes (xs–2xl)',
    ],

    'shapes' => [
        'title' => 'Shapes',
        'desc' => 'Choose `circle` (default `rounded-full`), `rounded` (`rounded-md`), or `square` (`rounded-lg`); status indicators reposition automatically per geometry.',
        'preview_title' => 'Shape Geometries',
    ],

    'indicators' => [
        'title' => 'Status Indicators',
        'desc' => 'Attach `indicator` (`online`, `busy`, `away`, `offline`) with automatic background contrast ring separation.',
        'preview_title' => 'Presence Status Dots',
        'online' => 'Online',
        'busy' => 'Busy',
        'away' => 'Away',
        'offline' => 'Offline',
    ],

    'colors' => [
        'title' => 'Initials Colors & Auto Hashing',
        'desc' => 'Pick from 7 semantic palettes (`blue`, `green`, `red`, `purple`, `yellow`, `pink`, `orange`) or pass `color="auto"` for deterministic CRC32 hashing from `initials`/`alt`.',
        'preview_title' => 'Initials Palettes & Auto Hash',
    ],

    'group_sec' => [
        'title' => 'Avatar Group (<vibe:avatar.group>)',
        'desc' => 'Stack team avatars cleanly with `<vibe:avatar.group>`, enforcing shared ring borders, visible `limit`, total overflow badge (`+N`), and `overlap` toggling.',
        'preview_title' => 'Overlapping Stack & Spaced Row',
        'sample_team' => 'Overlapping with Overflow (+5)',
        'spaced_team' => 'Spaced Mode (:overlap="false")',
    ],

    'api' => [
        'title' => 'API Reference',
        'desc' => 'Verified props and slots from `resources/views/vibe/avatar/index.blade.php` and `group.blade.php`.',
        'avatar_title' => '<vibe:avatar> Props',
        'group_title' => '<vibe:avatar.group> Props',
        'slots_title' => 'Slots',
        'avatar_props' => [
            ['src', 'string | null', 'null', 'Profile photo URL (invalid `/storage` empty paths automatically fall back cleanly).'],
            ['alt', 'string', "''", 'Accessible image `alt` text (falls back to `name` when omitted).'],
            ['name', 'string | null', 'null', 'Full name used to extract 2-letter uppercase `initials` and populate `alt` automatically.'],
            ['initials', 'string | null', 'null', 'Explicit uppercase initials fallback overriding extracted `name` letters.'],
            ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl'", "'md'", 'Avatar width/height scale (24px up to 64px) and matching indicator sizing.'],
            ['shape', "'circle' | 'rounded' | 'square'", "'circle'", 'Border radius preset: `rounded-full`, `rounded-md`, or `rounded-lg`.'],
            ['indicator', "'online' | 'busy' | 'away' | 'offline' | null", 'null', 'Presence status dot rendered at bottom-right (circle) or top-right (square/rounded).'],
            ['color', "'auto' | 'blue' | 'green' | 'red' | 'purple' | 'yellow' | 'pink' | 'orange' | null", 'null', 'Initials background palette (`auto` computes a deterministic hash; `null` uses `bg-secondary`).'],
        ],
        'group_props' => [
            ['limit', 'int | null', 'null', 'Maximum visible `<vibe:avatar>` elements before hiding remaining items.'],
            ['total', 'int | null', 'null', 'Explicit total count to display the `+N` overflow badge when `total > limit`.'],
            ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl'", "'md'", 'Shared sizing context applied to group overflow badge (`--avatar-dim`).'],
            ['overlap', 'bool', 'true', 'Applies `-space-x-3` overlap spacing when `true`, or `gap-2` spacing when `false`.'],
        ],
        'slots' => [
            ['default ($slot)', 'Custom icon/markup fallback inside `<vibe:avatar>`, or nested `<vibe:avatar>` items inside `<vibe:avatar.group>`.'],
        ],
    ],
];
