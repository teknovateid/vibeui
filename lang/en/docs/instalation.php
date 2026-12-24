<?php

return [
    'title' => 'Vibe UI Installation (Blade)',
    'badge' => 'Get Started',
    'subtitle' => 'Laravel 11+ / 12+ / 13+ · Livewire 3 · Tailwind CSS v4',
    'description' => 'Step-by-step guide to installing Vibe UI in a Laravel Blade project—covering prerequisites, automated setup with `php artisan vibe:install`, verifying CSS/JS entrypoints, creating your first layout, and troubleshooting common issues.',

    'hero_actions' => [
        'quick_start' => 'Start Setup',
        'layout_guide' => 'Create Layouts',
        'page_guide' => 'Create Pages',
    ],

    'prerequisites' => [
        'title' => '1. Check Prerequisites',
        'desc' => 'Before installing, verify your Laravel workspace meets the minimum runtime and frontend requirements below.',
        'callout_title' => 'How `vibe:install` Works',
        'callout_desc' => 'You do **not** need to wire up files manually. Running `php artisan vibe:install` automatically publishes config/assets, updates `resources/css/app.css`, `resources/js/app.js`, `vite.config.js`, and `package.json`, adds the locale route, and runs `npm install`.',
        'headers' => ['Requirement', 'Minimum', 'Notes'],
        'rows' => [
            ['PHP & Laravel', 'PHP 8.2+ · Laravel 11+', 'Compatible with Laravel 11, 12, and 13 applications.'],
            ['Livewire & Alpine', 'Livewire 3+', 'Installed automatically via Composer dependency resolution (`livewire/livewire`).'],
            ['CSS Framework', 'Tailwind CSS v4 (`@tailwindcss/vite`)', 'Uses native CSS variables (`@theme inline`) with zero legacy Tailwind v3 JS config.'],
            ['Node.js & Vite', 'Node 20+ · npm', 'Required to compile CSS, JS modules, and layout assets during `npm run dev`.'],
        ],
    ],

    'install_package' => [
        'title' => '2. Install Package via Composer',
        'desc' => 'Run Composer from the root of your Laravel project to download `teknovate/vibeui` and register the service provider plus `<vibe:*>` Blade compiler.',
    ],

    'publish_assets' => [
        'title' => '3. Run Automated Installer (`vibe:install`)',
        'desc' => 'Execute `php artisan vibe:install` once. Review the table below to see everything this command configures for you automatically, along with optional flags.',
        'cli_title' => 'Run Default Installer (Recommended)',
        'flags_title' => 'Optional Flags (`--skip-npm`, `--all-layouts`)',
        'auto_title' => 'What `php artisan vibe:install` Automates',
        'auto_headers' => ['Target File / Step', 'Location / Behavior', 'Purpose'],
        'auto_rows' => [
            ['Configuration & Lang', '`config/vibe.php`, `lang/{en,id}/vibe/*`', 'Merges Vibe UI settings, sound paths, idle defaults, and bilingual labels safely without overwriting existing keys.'],
            ['Core & Component Assets', '`resources/{css,js}/vibe/*`, `public/vibe/*`', 'Publishes core theme/motion scripts, `init.js` anti-FOUC loader, and interactive component assets.'],
            ['CSS & JS Injection', '`resources/css/app.css`, `resources/js/app.js`', 'Prepends `@import \'./vibe/app.css\';` and appends `import \'./vibe/app\';` automatically.'],
            ['Vite & NPM Setup', '`vite.config.js`, `package.json`, `npm install`', 'Registers core CSS/JS/font entrypoints, adds required npm packages (`motion`, `@tailwindcss/vite`, etc.), and runs `npm install`.'],
            ['Locale Switch Route & Skill', '`routes/web.php`, `.agents/skills/vibeui`', 'Adds the `locale.switch` route for EN/ID switching and installs the AI coding skill guide.'],
        ],
        'options_title' => 'Installer Command Options',
        'options_headers' => ['Option', 'Type', 'Default', 'Description'],
        'options_rows' => [
            ['--skip-npm', 'boolean flag', 'false', 'Skips running `npm install` at the end (useful if you prefer pnpm/bun or want to run `npm install` manually).'],
            ['--all-layouts', 'boolean flag', 'false', 'Publishes CSS/JS for all built-in layouts (`sidebar`, `sidebar-classic`, `topbar`, `auth-*`) upfront instead of only detected layouts.'],
        ],
    ],

    'verify_assets' => [
        'title' => '4. Verify CSS & JS Entrypoints',
        'desc' => 'The installer injects Vibe UI into your entry files automatically. Open `resources/css/app.css` and `resources/js/app.js` simply to **confirm** the `@import` and `import` lines below are present—no extra edits needed unless you skipped automatic injection.',
        'css_caption' => '`@import "./vibe/app.css";` must appear BEFORE `@import "tailwindcss";` so Tailwind v4 picks up Vibe `@theme` tokens cleanly.',
        'js_caption' => 'Imports core Vibe theme manager, scroll shield, shortcut listener, idle lock runtime, and `VibeMotion` helpers.',
    ],

    'run_dev' => [
        'title' => '5. Clear Caches & Start Vite Dev Server',
        'desc' => 'Clear Laravel compiled Blade/config caches so the `<vibe:*>` tag prefix registers cleanly, then keep Vite running while developing.',
    ],

    'setup_layout' => [
        'title' => '6. Choose Your Layout Setup (Panel Generator vs Custom Base)',
        'desc' => 'Pick **Option A** if you want a complete admin/app shell with navigation, settings, and dark mode immediately, or **Option B** to wrap your own custom layout HTML.',
        'option_a_title' => 'Option A · Recommended: Generate a Panel Layout with CLI',
        'option_a_desc' => 'Generates `resources/views/components/admin/layouts/`, `routes/admin.php`, dashboard stub, appearance settings, and publishes the layout CSS/JS assets in one command. Visit `/admin` afterward.',
        'option_a_cta_layouts' => 'Read Blade Layouts Guide',
        'option_a_cta_pages' => 'Read Blade Pages Guide',
        'option_b_title' => 'Option B · Custom Base Layout (Manual HTML Shell)',
        'option_b_desc' => 'If you prefer building your own layout wrapper from scratch, keep `@vibeStyles` in `<head>` (renders anti-FOUC `init.js` + fonts before first paint) and render `<vibe:alert />` + `<vibe:toast />` inside `<body>`.',
    ],

    'start_using' => [
        'title' => '7. Use Your First `<vibe:*>` Components',
        'desc' => 'Use custom tag syntax `<vibe:component>` directly inside any Blade or Livewire view. For supporting actions like Cancel, always use `variant="secondary"`, and use `class="rounded-full"` for pill buttons.',
        'btn_save' => 'Save Changes',
        'btn_cancel' => 'Cancel',
    ],

    'troubleshooting' => [
        'title' => '8. Common Troubleshooting',
        'desc' => 'Quick fixes if components look unstyled, tags fail to compile, or theme classes flash on reload.',
        'headers' => ['Symptom', 'Cause', 'Fix'],
        'rows' => [
            ['Components look unstyled / missing colors', '`app.css` missing Vibe import or Vite not running', 'Verify `@import "./vibe/app.css";` is above `@import "tailwindcss";` in `resources/css/app.css` and run `npm run dev`.'],
            ['Flash of light mode on reload (FOUC)', '`@vibeStyles` missing or placed below CSS', 'Place `@vibeStyles` inside `<head>` above `@vite(...)` and `@livewireStyles`.'],
            ['Undefined component / tag compilation error', 'Stale compiled Blade view cache', 'Run `php artisan optimize:clear` (especially right after Composer updates).'],
            ['Sidebar or Topbar layout CSS missing', 'Layout-specific CSS/JS not published yet', 'Run `php artisan vibe:layout <name>` or `php artisan vibe:assets --used`.'],
        ],
    ],
];
