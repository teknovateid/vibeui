<?php

return [
    'badge' => 'Layout Architecture',
    'subtitle' => 'Panel Generator, Scoped Shells & Contributor Guide',
    'title' => 'Layouts',
    'description' => 'Create complete application panels (`sidebar`, `sidebar-classic`, `topbar`) with `php artisan vibe:layout`, customize slots and props in Blade views, browse live interactive previews, or follow the contributor contract to register a new shell.',

    'hero_actions' => [
        'create' => 'Create & Use Layout',
        'layouts' => 'Available Layouts',
        'contribute' => 'Contributor Guide',
        'demo' => 'Live Layout Switcher',
    ],

    'usage' => [
        'id' => 'creating-layout',
        'title' => '1. Creating & Using a Layout Panel in Your App',
        'desc' => 'Use `php artisan vibe:layout` to scaffold a dedicated panel with scoped layouts, routes, sidebar menu partials, and built-in settings views (`profile`, `appearance`).',
        'cli_title' => 'Generate a Panel Layout (`vibe:layout`)',
        'files_title' => 'Generated Files & Auto-Wiring',
        'files_headers' => ['Generated File / Folder', 'Purpose', 'Notes'],
        'files_rows' => [
            ['`resources/views/components/{path}/layouts/`', 'Panel shell templates (`sidebar.blade.php`, `base.blade.php`)', 'Wraps every page in the panel via `<x-{path}.layouts.{style}>`.'],
            ['`resources/views/components/{path}/partials/`', 'Navigation menu partials (`sidebar-menu.blade.php`, etc.)', 'Edit navigation links here; `vibe:page` appends new items automatically.'],
            ['`resources/views/{path}/index.blade.php` & `settings/*`', 'Initial panel home & built-in settings pages', 'Includes profile & appearance theme customization pages out of the box.'],
            ['`routes/{path}.php` & `bootstrap/app.php`', 'Dedicated route group linked into Laravel', 'Accessible directly at `/{path}` with named prefix `{path}.*`.'],
            ['`resources/{css,js}/vibe/layouts/{style}.*`', 'Published layout-specific CSS & JS + `vite.config.js`', 'Automatically published and registered in Vite unless `--skip-vite` is passed.'],
        ],
        'blade_usage_caption' => 'Wrap any Blade view with `<x-admin.layouts.sidebar>` (or `<x-admin.layouts.sidebar-classic>` / `<x-admin.layouts.topbar>`). Customize branding, header actions, and footer via named `<x-slot:*>` blocks:',
        'options_title' => '`php artisan vibe:layout` Flags & Shell Props',
        'options_headers' => ['Option / Prop', 'Values / Type', 'Default', 'Description'],
        'options_rows' => [
            ['--style', "'sidebar' | 'sidebar-classic' | 'topbar'", 'interactive prompt', 'Selects the layout style template to scaffold into `components/{path}/layouts/`.'],
            ['--with-assets', 'boolean flag', 'false', 'Generates additional custom CSS & JS override files specifically for `{path}` layout tweaks.'],
            ['--no-route', 'boolean flag', 'false', 'Skips creating `routes/{path}.php` and registering it inside `bootstrap/app.php`.'],
            ['shell (prop)', "'inset' | 'floating' | 'flush'", "'inset'", 'Controls the framed canvas look on `<x-{path}.layouts.sidebar>` at `md+` screens.'],
            ['sidebarBehavior (prop)', "'minify' | 'collapsible' | 'static'", "'minify'", 'Controls whether toggling collapses to an icon rail (`minify`), hides fully (`collapsible`), or stays fixed.'],
        ],
        'callout_title' => 'Next Step: Creating Pages Inside Your Layout',
        'callout_desc' => 'Once your layout panel exists (e.g. `admin`), run `php artisan vibe:page admin products` or create Blade/Livewire pages manually. See the dedicated **Pages** guide for full examples.',
        'callout_cta' => 'Open Blade Pages Guide',
    ],

    'contributing' => [
        'id' => 'contributing-layout',
        'title' => '3. Contributor Guide: Creating a New Shell Style',
        'desc' => 'Want to contribute a new layout shell to Vibe UI itself? Every layout owns its own isolated Blade wrapper, CSS scope, and `core.js` lifecycle hook. Adding `resources/views/components/docs/layouts/{slug}.blade.php` registers it automatically below.',
        'steps' => [
            'blade' => [
                'step' => '01',
                'title' => 'Add Layout Blade Shell',
                'desc' => 'Create `{slug}.blade.php` in `resources/views/components/docs/layouts/` wrapping `<x-docs.layouts.base layout="{slug}" ...>`. Running `php artisan vibe:sync` syncs it automatically to package stubs (`packages/vibe/stubs/...`).',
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
        'title' => '2. Available Built-in Layouts',
        'desc' => 'Browse all :count built-in Vibe UI panel shells (`resources/views/components/docs/layouts/*.blade.php`) with interactive viewport & dark-mode previews plus full Blade/CSS/JS source.',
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
