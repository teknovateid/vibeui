<?php

return [
    'badge' => 'Layout Architecture',
    'subtitle' => 'Scoped Shells, Auto-Discovered Previews & Contributor Guide',
    'title' => 'Layouts',
    'description' => 'Browse available panel layout shells (`sidebar`, `sidebar-classic`, `topbar`) with live interactive previews, or follow the contribution contract to register a new isolated layout for Vibe UI.',

    'hero_actions' => [
        'layouts' => 'Available Layouts',
        'contribute' => 'Contributor Guide',
        'demo' => 'Live Layout Switcher',
    ],

    'contributing' => [
        'id' => 'contributing-layout',
        'title' => '1. Guide: Creating & Contributing a New Layout',
        'desc' => 'Want to support Vibe UI by adding a new panel layout? Every layout owns its own isolated Blade wrapper, CSS scope, and `core.js` lifecycle hook. Once added to `resources/views/components/docs/layouts/{slug}.blade.php`, documentation and live demo routing pick it up automatically.',
        'steps' => [
            'blade' => [
                'step' => '01',
                'title' => 'Add Layout Blade Shell',
                'desc' => 'Create `{slug}.blade.php` in `resources/views/components/panel/layouts/` (package stub) and `resources/views/components/docs/layouts/` wrapping `<x-panel.layouts.base layout="{slug}" ...>`. Adding the docs template automatically registers `{slug}` below.',
            ],
            'css' => [
                'step' => '02',
                'title' => 'Scope CSS & Dark Tokens',
                'desc' => 'Create `resources/css/vibe/layouts/{slug}.css` defining layout tokens under `.layout-{slug}` and `.dark .layout-{slug}`. Never override bare `:root` or use `[data-*]` attribute selectors.',
            ],
            'js' => [
                'step' => '03',
                'title' => 'Hook wire:navigate Lifecycle',
                'desc' => 'Create `resources/js/vibe/layouts/{slug}.js`, import `registerLayoutHook` & `syncRootAttributes` from `./core.js`, and clean up observers/timers on `livewire:navigating`.',
            ],
            'preview' => [
                'step' => '04',
                'title' => 'Optional Custom Preview & Metadata',
                'desc' => 'Optional: add `resources/views/docs/layouts/previews/{slug}.blade.php` and a `catalog.{slug}` entry in `lang/*/docs/layouts.php`. Without them, `LayoutDocsCatalog` auto-generates a live iframe preview and layout source code tabs (`Blade` / `CSS` / `JS`).',
            ],
        ],
        'callout_title' => 'Isolation & Discovery Contract',
        'callout_desc' => 'Always inherit `base.blade.php` so `@vibeStyles`, alerts, toasts, and teleported overlays stay color-scoped across `wire:navigate`, and assign each layout a unique `@pushOnce(\'head\', \'vibe-layout-{slug}\')` key.',
        'tabs' => [
            'blade' => 'Blade Wrapper ({slug}.blade.php)',
            'css' => 'Scoped CSS ({slug}.css)',
            'js' => 'JS Hook ({slug}.js)',
        ],
    ],

    'catalog_section' => [
        'id' => 'available-layouts',
        'title' => '2. Available Layouts',
        'desc' => 'Layouts are discovered dynamically from `resources/views/components/docs/layouts/*.blade.php` (currently :count available). Any new contributed layout appears here automatically with `<vibe:preview>`.',
        'preview_demo' => 'Open Live Demo',
        'empty_title' => 'No layouts registered yet',
        'auto_preview_hint' => 'Auto-discovered layout preview for `.layout-:slug` via live frame.',
    ],

    'catalog_fallback_desc' => 'Auto-discovered Vibe UI panel layout (`docs.layouts.:slug`) rendered via dynamic `<x-panel.layouts.:slug>` shell.',

    'catalog' => [
        'sidebar' => [
            'title' => 'Modern Sidebar (sidebar)',
            'tag' => 'Inset / Floating',
            'desc' => 'Elevated rounded inset canvas on md+, seamless borderless sticky header, pill active items, and icon-rail minify.',
        ],
        'sidebar-classic' => [
            'title' => 'Classic Sidebar (sidebar-classic)',
            'tag' => 'Flush Admin',
            'desc' => 'Edge-to-edge flat admin grid with crisp structural borders, compact nav density, and left accent bar indicator.',
        ],
        'topbar' => [
            'title' => 'Horizontal Topbar (topbar)',
            'tag' => 'Responsive Navbar',
            'desc' => 'Single-DOM responsive horizontal header that measures overflow automatically and degrades into a sheet drawer.',
        ],
    ],

    'demo' => [
        'title' => 'Live Layout Switcher Demo',
        'subtitle' => 'Previewing layout style: :style',
        'back_to_docs' => 'Back to Layout Docs',
        'switch_hint' => 'Switch active layout below to inspect its dedicated CSS, JS, colors, and structural shell in real time:',
        'sample_card_title' => 'Scoped Shell Inspection',
        'sample_card_desc' => 'Notice how root spacing, border radius, header behavior, and navigation structure transform independently without leaking styles across wire:navigate.',
    ],
];
