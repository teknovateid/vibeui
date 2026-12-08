<?php

return [
    'groups' => [
        'get_started' => 'Get Started',
        'forms' => 'Forms & Controls',
        'actions' => 'Actions & Surfaces',
        'data_nav' => 'Overlays, Data & Charts',
    ],
    'nav' => [
        'overview' => 'Overview',
        'installation' => 'Installation (Rust / NPM)',
        'theming' => 'Theming & Dark Mode',
        'layouts' => 'Layouts (Sidebar & Topbar)',
        'shortcut' => 'Keyboard Shortcuts',
        'form' => 'Form & Inertia Adapter',
        'input' => 'Input',
        'textarea' => 'Textarea',
        'select' => 'Select',
        'checkbox' => 'Checkbox',
        'radio' => 'Radio',
        'switch' => 'Switch',
        'button' => 'Button',
        'badge' => 'Badge',
        'card' => 'Card',
        'clipboard' => 'Clipboard',
        'table' => 'Table',
        'modal' => 'Modal',
        'sheet' => 'Sheet',
        'tabs' => 'Tabs',
        'alert' => 'Alert & Confirm',
        'toast' => 'Toast Notifications',
        'chart' => 'Charts',
    ],
    'search' => [
        'overview' => 'React 19 + TypeScript suite for Laravel Rust, Inertia v3, and Vite Plus',
        'installation' => 'Install vibeui via npm or copy TSX source via CLI',
        'theming' => 'Dual dark mode (.dark + color-scheme meta) with OKLCH CSS variables',
        'layouts' => 'SidebarLayout and TopbarLayout shells ready for Inertia links',
        'shortcut' => 'useVibeShortcut hook and interactive ShortcutModal recorder',
        'form' => 'VibeForm wrapper and validation helpers for Inertia useForm',
        'input' => 'Accessible text fields with add-ons, viewable password toggle, and error binding',
        'textarea' => 'Auto-resizing textarea using CSS field-sizing with fallback',
        'select' => 'Searchable single and multi-select dropdown with ARIA listbox navigation',
        'checkbox' => 'Checkboxes, indeterminate states, CheckboxGroup, and selectable cards',
        'radio' => 'RadioGroup context with standard and selectable card indicators',
        'switch' => 'Native checkbox switch controls with size and placement variants',
        'button' => 'Action buttons, loading states, icon buttons, and ButtonGroup',
        'badge' => 'Semantic status pills, indicator dots, and dismissible chips',
        'card' => 'Structured surfaces with header, alert banner, content, and footer slots',
        'clipboard' => 'One-click Clipboard copy inputs and masked secret fields',
        'table' => 'Responsive tables, empty state, and stateless Inertia pagination',
        'modal' => 'Native Top-Layer <dialog> modal with light dismiss and shake feedback',
        'sheet' => 'Slide-over Top-Layer dialog panels anchored to any edge',
        'tabs' => 'Keyboard-navigable tabs in pill, underline, button, and sidebar variants',
        'alert' => 'Async confirm/alert promise dialog plus inline AlertBanner callouts',
        'toast' => 'Top-Layer [popover="manual"] toast stack and Inertia flash listener',
        'chart' => 'Chart.js v4 wrapper with live dark/light OKLCH theme observer',
    ],
    'pages' => [
        'badge' => 'React 19 · TypeScript',
        'group' => 'Vibe UI React',
        'overview' => [
            'title' => 'Vibe UI for React & Laravel Rust',
            'description' => 'Strict TypeScript UI primitives styled with shared Vibe OKLCH CSS tokens—built for React 19, Inertia v3, Tailwind CSS v4, and Vite Plus without any PHP or Livewire runtime dependencies.',
            'callout_title' => 'Clean Scope Separation from Livewire Docs',
            'callout_body' => 'Livewire-coupled packages such as DataTable and PHP starter Authentication scaffolding remain exclusively in /docs/livewire. Here you get pure React components controlled by local state, REST/JSON endpoints, or Inertia v3 props from your Rust/Axum backend.',
            'pillars_title' => 'Designed for Laravel for Rust + Vite Plus',
            'pillars' => [
                ['title' => 'NPM-Only Workflow', 'desc' => 'Install vibeui via npm or copy editable TSX files with npx vibeui add—zero Composer or Artisan needed.'],
                ['title' => 'Strict TypeScript & SSR Safe', 'desc' => 'Zero implicit any, no build:ssr window mismatches, and full compatibility with Vite Plus (vp check).'],
                ['title' => 'Native Web Platform Primitives', 'desc' => 'Uses HTML <dialog> Top Layer, [popover="manual"], CSS field-sizing, and semantic ARIA navigation out of the box.'],
            ],
            'catalog_title' => 'Phase 1 Component Catalog',
            'cta_install' => 'Read NPM Installation Guide',
            'cta_livewire' => 'Switch to Livewire Docs',
        ],
        'installation' => [
            'title' => 'Installation (NPM & Laravel Rust)',
            'description' => 'Set up vibeui inside a Laravel for Rust (Axum + Tera + Inertia v3 + Vite Plus) or standard React 19 + Tailwind CSS v4 application using npm.',
            'callout_title' => 'No PHP or Composer Required',
            'callout_body' => 'Unlike the Blade edition, your downstream Laravel Rust workspace manages packages purely through package.json and Vite Plus (vp dev / vp check).',
            'step1_title' => '1. Install Package & Peer Utilities',
            'step1_desc' => 'Add vibeui along with clsx and tailwind-merge. Add chart.js if your app uses <VibeChart>.',
            'step2_title' => '2. Option A: NPM Import · Option B: Copy TSX Sources',
            'step2_desc' => 'Import directly from npm OR scaffold customizable local components into resources/js/components/vibe/ using the CLI.',
            'step3_title' => '3. Import CSS Tokens & Configure Tera Shell',
            'step3_desc' => 'Include Vibe OKLCH design tokens in resources/css/app.css and keep the meta color-scheme tag in Tera resources/views/app.html for flicker-free dark mode.',
            'step4_title' => '4. Mount Global Providers in Inertia Root',
            'step4_desc' => 'Wrap <App {...props} /> inside ToastProvider and AlertProvider inside resources/js/app.tsx so useVibeToast() and useVibeAlert() work everywhere (including useInertiaFlashToast).',
            'step5_title' => '5. Verify with Vite Plus & SSR Check',
            'step5_desc' => 'Validate strict types, linting, and SSR compilation using vp check or npx tsc --noEmit.',
        ],
        'theming' => [
            'title' => 'Theming & Dual Dark Mode',
            'description' => 'Share the exact OKLCH theme tokens across Blade and React. useVibeTheme() keeps Tailwind .dark and Tera meta[name="color-scheme"] synchronized automatically.',
            'demo_title' => 'Interactive Theme Switcher',
            'demo_desc' => 'Toggle light, dark, or system mode below—both Tailwind .dark utilities and native browser UI controls update live.',
            'props_title' => 'useVibeTheme() Return API',
        ],
        'layouts' => [
            'title' => 'Navigation Layouts',
            'description' => 'Responsive SidebarLayout and TopbarLayout application shells using native <dialog> mobile drawers and pluggable renderLink props for Inertia <Link>.',
            'demo_title' => 'Interactive Layout Preview',
            'demo_desc' => 'Compare SidebarLayout and TopbarLayout responsive shell structures.',
            'inertia_title' => 'Connecting Inertia v3 <Link>',
            'inertia_desc' => 'Pass renderLink so sidebar and header navigation perform client-side SPA visits without full page reloads.',
            'props_title' => 'SidebarLayout Props',
        ],
        'shortcut' => [
            'title' => 'Keyboard Shortcuts',
            'description' => 'Declare global or scoped keyboard combinations with useVibeShortcut() and let users inspect or customize bindings via <ShortcutModal>.',
            'demo_title' => 'Live Hook & Shortcut Recorder',
            'demo_desc' => 'Press Ctrl/Cmd + K or click Open Shortcuts Modal, then press Record on any action to rebind keys.',
            'props_title' => 'VibeShortcutBinding & ShortcutModal API',
        ],
        'form' => [
            'title' => 'Forms & Inertia v3 Adapter',
            'description' => 'Compose VibeForm, FormSection, and normalizeInertiaError() cleanly with @inertiajs/react useForm() validation bags returned from Axum handlers.',
            'demo_title' => 'Interactive Validation Flow',
            'demo_desc' => 'Test client validation rules or click Simulate 422 Errors to preview Inertia error display.',
            'props_title' => 'VibeForm & Helpers API',
        ],
        'common' => [
            'live_preview' => 'Interactive Preview & TSX Source',
            'props_title' => 'Component Props & API Reference',
        ],
    ],
    'components' => [
        'button' => [
            'title' => 'Button',
            'description' => 'Accessible button and anchor actions supporting semantic variants, loading spinners, ButtonGroup containers, and rounded-full pill styling via className.',
            'sections' => [
                'variants' => ['title' => 'Semantic Variants & Rounded Pill', 'desc' => 'Pass className="rounded-full" for full-pill actions without a separate pill prop.'],
                'sizes' => ['title' => 'Button & Icon Sizes (xs – xl)', 'desc' => 'Supports xs, sm, md, lg, xl text buttons plus icon-xs through icon-2xl, 10, 12, auto, and none.'],
                'states' => ['title' => 'Loading, Disabled & ButtonGroup', 'desc' => 'Built-in loading spinner disables clicks cleanly and pairs with segmented button groups.'],
            ],
        ],
        'badge' => [
            'title' => 'Badge',
            'description' => 'Compact status pills with optional pulsing dot indicators and dismiss actions.',
            'sections' => [
                'overview' => ['title' => 'Variants, Status Dots & Sizes', 'desc' => 'Highlight environment health, counters, or filter tags consistently.'],
            ],
        ],
        'card' => [
            'title' => 'Card',
            'description' => 'Modular surface container exposing CardHeader, CardTitle, CardDescription, CardContent, CardAlert, and CardFooter.',
            'sections' => [
                'composition' => ['title' => 'Structured Card Composition', 'desc' => 'Pair structured headers and footers with optional full-bleed CardAlert banners.'],
            ],
        ],
        'clipboard' => [
            'title' => 'Clipboard',
            'description' => 'Copy-to-clipboard fields supporting inline triggers, monospace code mode, secret masking, and aria-live announcements.',
            'sections' => [
                'boxes' => ['title' => 'Code & Masked Secret Copy Fields', 'desc' => 'Toggle visibility on sensitive webhook keys before copying safely.'],
            ],
        ],
        'input' => [
            'title' => 'Input',
            'description' => 'Accessible single-line text input with leading/trailing affixes, password visibility toggle, and validation bindings.',
            'sections' => [
                'variants' => ['title' => 'Prefixes, Viewable Passwords & Errors', 'desc' => 'Supports filled, outline, flush, ghost, and validation states cleanly.'],
                'sizes' => ['title' => 'Input Size Scale (xs – xl)', 'desc' => 'Consistent height and typography scaling from xs (h-7) to xl (h-11).'],
            ],
        ],
        'textarea' => [
            'title' => 'Textarea',
            'description' => 'Multi-line input featuring progressive CSS field-sizing auto-resize with scrollHeight fallback and character counter.',
            'sections' => [
                'autoresize' => ['title' => 'Auto-Resize & Character Counter', 'desc' => 'Expands organically while tracking maxLength budgets.'],
            ],
        ],
        'select' => [
            'title' => 'Select',
            'description' => 'ARIA combobox select supporting searchable filtering, multiple chip selection, clearable button, and full keyboard navigation.',
            'sections' => [
                'searchable' => ['title' => 'Searchable Single & Multi-Select', 'desc' => 'Keyboard navigable listbox with removable multi-value tags.'],
            ],
        ],
        'checkbox' => [
            'title' => 'Checkbox',
            'description' => 'Custom checkboxes supporting indeterminate states, CheckboxGroup fieldsets, and rich card selection tiles.',
            'sections' => [
                'groups' => ['title' => 'Indeterminate Group & Card Variant', 'desc' => 'Sync parent-child selection or render card checkboxes for feature toggles.'],
            ],
        ],
        'radio' => [
            'title' => 'Radio',
            'description' => 'Accessible radio buttons grouped cleanly via RadioGroup context with standard circular or card tiles.',
            'sections' => [
                'group' => ['title' => 'RadioGroup Card Selection', 'desc' => 'Manage single-choice selections with clean state updates.'],
            ],
        ],
        'switch' => [
            'title' => 'Switch',
            'description' => 'Toggle switches built atop native <input type="checkbox" role="switch"> with label placement and color variants.',
            'sections' => [
                'overview' => ['title' => 'Inline & Justified Switches', 'desc' => 'Ideal for preference panels with concise helper descriptions.'],
            ],
        ],
        'modal' => [
            'title' => 'Modal',
            'description' => 'Native Top-Layer <dialog> modal featuring closedby support, light-dismiss pointer fallback, and non-dismissible shake feedback.',
            'sections' => [
                'dialog' => ['title' => 'Dismissible & Required Modals', 'desc' => 'Top-Layer browser rendering eliminates brittle z-index stacking bugs.'],
            ],
        ],
        'sheet' => [
            'title' => 'Sheet',
            'description' => 'Edge-anchored slide-over dialog drawers powered by the native <dialog> Top Layer.',
            'sections' => [
                'positions' => ['title' => 'Four-Edge Slide-Over Panels', 'desc' => 'Launch drawers from right, left, top, or bottom viewports.'],
            ],
        ],
        'tabs' => [
            'title' => 'Tabs',
            'description' => 'WAI-ARIA tablists in pill, underline, button, and vertical sidebar layouts with Arrow/Home/End navigation.',
            'sections' => [
                'variants' => ['title' => 'Pill & Underline Tablists', 'desc' => 'Keyboard accessible with HTML hidden panels and crisp contrast indicators.'],
            ],
        ],
        'alert' => [
            'title' => 'Alert & Confirm',
            'description' => 'Promise-based modal confirmations (useVibeAlert) paired with persistent inline AlertBanner callouts.',
            'sections' => [
                'confirm' => ['title' => 'Async Promise Confirmations & Banners', 'desc' => 'Await user confirmation directly inside async event handlers.'],
            ],
        ],
        'toast' => [
            'title' => 'Toast Notifications',
            'description' => 'Non-blocking [popover="manual"] Top-Layer toast stack with hover/focus pause, dismiss buttons, and Inertia flash hook.',
            'sections' => [
                'overview' => ['title' => 'Interactive Top-Layer Toasts', 'desc' => 'Hover over active notifications to pause auto-dismissal timers.'],
            ],
        ],
        'table' => [
            'title' => 'Table',
            'description' => 'Accessible data tables with striped/bordered variants, TableEmpty states, and stateless TablePagination without Livewire.',
            'sections' => [
                'overview' => ['title' => 'Striped Telemetry Table & Pagination', 'desc' => 'Pairs directly with arrays or paginated responses from Rust/Axum endpoints.'],
            ],
        ],
        'chart' => [
            'title' => 'Charts',
            'description' => 'Chart.js v4 wrapper automatically resolving Vibe OKLCH palette variables and re-theming live across dark/light changes.',
            'sections' => [
                'bar' => ['title' => 'Bar Chart', 'desc' => 'Dedicated standalone preview showcasing multi-series comparison with theme-aware axes.'],
                'line' => ['title' => 'Line Chart', 'desc' => 'Smooth area/line throughput plot observing live light/dark toggles.'],
                'doughnut' => ['title' => 'Doughnut Chart', 'desc' => 'Proportional breakdown automatically styled with Vibe semantic colors.'],
            ],
        ],
    ],
];
