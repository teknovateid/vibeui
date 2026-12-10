<?php

return [
    'title' => 'Header',
    'badge' => 'Component',
    'group' => 'Layout & Containers',
    'description' => 'Versatile page and panel header container pairing `<vibe:header.heading>`, `<vibe:header.subheading>`, and `<vibe:header.actions>` with 3 size scales, theme variants, and sticky scroll glassmorphism.',

    'hero_preview' => [
        'title' => 'Header Showcase',
        'heading' => 'Deployments Overview',
        'subheading' => 'Monitor regional edge rollout pipelines, audit logs, and environment secrets.',
        'btn_docs' => 'View Logs',
        'btn_deploy' => 'New Release',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Included by default with Vibe UI; publish all editable Header templates anytime:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Compose heading text inside `<vibe:header>` alongside optional action buttons.',
        'blade_title' => 'resources/views/example.blade.php',
        'heading' => 'User Management',
        'subheading' => 'Manage member access and security permissions.',
        'cta' => 'Invite Member',
    ],

    'basic_usage' => [
        'title' => 'Heading, Subheading & Actions',
        'desc' => 'Group page titles on the left with `<vibe:header.heading>` + `<vibe:header.subheading>` and right-align triggers inside `<vibe:header.actions>`.',
        'preview_title' => 'Standard Application Header',
        'heading' => 'Team Directory',
        'subheading' => 'Configure role permissions and multi-factor requirements.',
        'export_btn' => 'Export CSV',
        'create_btn' => 'Add Member',
    ],

    'sizes' => [
        'title' => 'Padding Sizes (`sm`, `default`, `lg`)',
        'desc' => 'Adjust vertical and horizontal rhythm via `size`: `sm` for modals/cards, `default` for standard screens, and `lg` for landing heroes.',
        'preview_title' => 'Header Scale Comparison',
        'small_title' => 'Small Header (sm)',
        'small_sub' => 'Compact padding for drawer or dialog containers.',
        'default_title' => 'Default Header (default)',
        'default_sub' => 'Standard responsive page header spacing.',
        'large_title' => 'Large Header (lg)',
        'large_sub' => 'Spacious overview spacing for top-level hubs.',
    ],

    'variants' => [
        'title' => 'Color Variants (`default`, `header`, `muted`)',
        'desc' => 'Select between `default` (`card` surface tokens), `header` (dedicated `--header` surface tokens), or `muted`.',
        'preview_title' => 'Card, Dedicated Header & Muted Surfaces',
        'card_label' => 'Default / Card Surface',
        'header_label' => 'Header Token Surface (variant="header")',
        'muted_label' => 'Muted Surface (variant="muted")',
    ],

    'sticky' => [
        'title' => 'Sticky Glassmorphic Header (`sticky` / `variant="sticky"`)',
        'desc' => 'Add `variant="sticky"` (or `:sticky="true"`) to pin the header at `top-0` and transition cleanly to a frosted backdrop once scrolled past `threshold` pixels. Override classes via `scrolledClass` and `unscrolledClass`.',
        'preview_title' => 'Sticky Header Scroll Transition',
        'sticky_heading' => 'Payment Transaction Details',
        'sticky_sub' => 'Reference ID: TRX-2026-981023',
        'save_btn' => 'Save Changes',
        'hint' => 'Scroll down inside this box to observe `is-scrolled` backdrop blur activation.',
    ],

    'rich_composition' => [
        'title' => 'Rich Profile Composition',
        'desc' => 'Pair breadcrumbs, `<vibe:avatar>`, and status badges cleanly with `<vibe:header>` for account or workspace detail views.',
        'preview_title' => 'User Profile Banner Header',
        'user_name' => 'Sarah Jenkins',
        'user_role' => 'Lead Product Designer • Design Systems',
        'status' => 'Active',
        'edit_profile' => 'Edit Profile',
        'settings' => 'Settings',
    ],

    'api' => [
        'title' => 'API Reference',
        'desc' => 'Props and subcomponents verified from `resources/views/vibe/header/*.blade.php`.',
        'main_title' => '<vibe:header> Props',
        'sub_title' => 'Subcomponents (<vibe:header.*>)',
        'sub_headers' => ['Component', 'Tag', 'Description'],
        'main_props' => [
            ['variant', "'default' | 'card' | 'header' | 'muted' | 'sticky'", "'default'", 'Surface background token preset (`sticky` enables sticky mode with `--header` surface).'],
            ['size', "'sm' | 'default' | 'lg'", "'default'", 'Padding scale preset (`py-1.5 px-3 sm:py-2.5 sm:px-4`, `py-4 px-6`, `py-6 px-8`).'],
            ['sticky', 'bool', 'false', 'Pins header at viewport top (`sticky top-0 z-50`) and toggles `.is-scrolled` on scroll.'],
            ['scrolledClass', 'string | null', 'null', 'Custom CSS classes applied when scroll position meets `threshold`.'],
            ['unscrolledClass', 'string | null', 'null', 'Custom CSS classes applied while scroll position is below `threshold`.'],
            ['threshold', 'int', '10', 'Scroll distance in pixels before toggling the `.is-scrolled` state.'],
        ],
        'subcomponents' => [
            ['<vibe:header.heading>', '<h2>', 'Semibold primary header title inheriting active foreground contrast tokens.'],
            ['<vibe:header.subheading>', '<p>', 'Muted secondary metadata description placed directly beneath the heading.'],
            ['<vibe:header.actions>', '<div>', 'Shrink-protected flex row for primary/secondary buttons, menus, and badges.'],
        ],
    ],
];
