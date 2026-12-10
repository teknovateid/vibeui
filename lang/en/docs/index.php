<?php

return [
    'title' => 'Vibe UI Documentation — Modern Blade & Livewire Components',
    'description' => 'Official documentation and interactive catalog for Vibe UI: Tailwind CSS v4 tokens, typography, multi-layout shells, authentication starter kit, and 50+ Blade & Livewire components.',
    'badge' => 'Vibe UI v1',
    'group' => 'Laravel 11/12/13 + Tailwind CSS v4',
    'hero_title' => 'Build Polished Laravel Interfaces Faster',
    'hero_desc' => 'A cohesive UI kit for Laravel Blade, Livewire 3, Alpine.js, and Tailwind CSS v4. Customize theme tokens without build friction, use clean `<vibe:*>` syntax, and ship accessible layouts in minutes.',

    'breadcrumbs' => [
        'home' => 'Home',
        'docs' => 'Docs',
    ],

    'actions' => [
        'start_installing' => 'Start Installation',
        'explore_typography' => 'Typography System',
        'quick_search' => 'Quick Search',
    ],

    'quick_start' => [
        'id' => 'quick-start',
        'title' => '1. Quick Start in 3 Steps',
        'desc' => 'Install the package, scaffold assets and authentication, and compose Blade templates with concise `<vibe:*>` tags.',
        'steps' => [
            [
                'step' => '01',
                'title' => 'Install via Composer',
                'desc' => 'Pull the Vibe UI package directly into your Laravel project.',
                'code' => 'composer require teknovate/vibeui',
            ],
            [
                'step' => '02',
                'title' => 'Publish Views, CSS & Config',
                'desc' => 'Publish Tailwind v4 tokens, layout shells, and JS helpers to resources/.',
                'code' => 'php artisan vibe:install',
            ],
            [
                'step' => '03',
                'title' => 'Scaffold Layout or Auth',
                'desc' => 'Generate a complete sidebar/topbar panel or modern auth suite with one CLI command.',
                'code' => 'php artisan vibe:layout admin && php artisan vibe:auth',
            ],
        ],
    ],

    'foundations' => [
        'id' => 'foundations',
        'title' => '2. Architecture & Design Foundations',
        'desc' => 'Core guides covering directory conventions, scoped layouts, color formulas, typography, live theme persistence, and authentication security.',
        'cards' => [
            [
                'route' => 'docs.instalation.index',
                'badge' => 'Setup',
                'title' => 'Installation & Base Setup',
                'desc' => 'Composer setup, Tailwind CSS v4 integration, and required `@vibeStyles` head order.',
            ],
            [
                'route' => 'docs.layouts.index',
                'badge' => '3 Shells',
                'title' => 'Multi-Layout System',
                'desc' => 'Modern Sidebar, Classic Sidebar, and Horizontal Topbar with scoped CSS/JS assets.',
            ],
            [
                'route' => 'docs.design-system.index',
                'badge' => 'Colors',
                'title' => 'Color Design System',
                'desc' => 'Semantic CSS variables, Solid vs Soft variant formulas, and Dark Mode rules.',
            ],
            [
                'route' => 'docs.typography.index',
                'badge' => 'Fonts & Prose',
                'title' => 'Typography System',
                'desc' => 'Bunny Fonts stack, heading/body scale, `.vibe-prose` readability, and tabular figures.',
            ],
            [
                'route' => 'docs.appearance.index',
                'badge' => 'Dual Storage',
                'title' => 'Appearance & Theme Engine',
                'desc' => 'Hybrid localStorage + database/cache global theming with zero-FOUC server injection.',
            ],
            [
                'route' => 'docs.auth.index',
                'badge' => 'Security',
                'title' => 'Authentication Suite',
                'desc' => 'Passkeys (WebAuthn), 2FA TOTP, QR Login, Idle Timeout, and Sudo Password Confirm.',
            ],
        ],
    ],

    'catalog' => [
        'id' => 'component-catalog',
        'title' => '3. Component Catalog',
        'desc' => 'Browse all documented Vibe UI components grouped by category, or filter instantaneously by component name or tag.',
        'filter_placeholder' => 'Filter components (e.g. modal, input, table, auth, chart)...',
        'categories_aria' => 'Component categories',
        'all_label' => 'All',
        'empty' => 'No components match ":query". Clear the filter or try Search (Ctrl+K).',
        'groups' => [
            'get_started' => 'Get Started & Foundations',
            'auth' => 'Authentication & Security',
            'forms' => 'Forms & Inputs',
            'actions' => 'Actions, Overlays & Elements',
            'data_nav' => 'Navigation, Data & Display',
        ],
    ],
];
