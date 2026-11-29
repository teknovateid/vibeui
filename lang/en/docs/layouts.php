<?php

return [
    'badge' => 'Layout Architecture',
    'subtitle' => 'Complete Customization, Scoped Themes & Per-Layout Assets',
    'title' => 'Layouts & Deep Customization',
    'description' => 'Every panel and auth layout in Vibe UI owns isolated CSS, JavaScript, DOM shells, Named Slots, and color tokens that can look radically different per layout without leaking styles across Livewire wire:navigate.',

    'hero_actions' => [
        'demo' => 'Live Layout Switcher',
        'tutorial' => 'Build Custom Layout',
        'theming' => 'Per-Layout Colors',
    ],

    'sections' => [
        'architecture' => [
            'title' => '1. Built-In Panel & Auth Layouts',
            'desc' => 'Vibe UI ships three distinct panel shells (<code>sidebar</code>, <code>sidebar-classic</code>, <code>topbar</code>) and three auth layouts (<code>auth.layouts.card</code>, <code>auth.layouts.simple</code>, <code>auth.layouts.split</code>). Each loads its own CSS/JS bundle via <code>@vite</code> directly inside its component.',
            'preview_demo' => 'Open Live Demo',
            'cards' => [
                'sidebar' => [
                    'title' => 'Modern Sidebar (sidebar)',
                    'tag' => 'Inset / Floating',
                    'desc' => 'Elevated rounded inset canvas on md+, seamless borderless sticky header, pill active items, and icon-rail minify.',
                ],
                'sidebar_classic' => [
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
            'auth_note' => 'Need custom sign-in/registration branding? <code class="font-mono text-foreground">&lt;x-auth.layouts.card&gt;</code>, <code class="font-mono text-foreground">&lt;x-auth.layouts.simple&gt;</code>, and <code class="font-mono text-foreground">&lt;x-auth.layouts.split&gt;</code> also accept <code class="font-mono text-foreground">panel</code>, <code class="font-mono text-foreground">cssVars</code>, <code class="font-mono text-foreground">styles</code>, and <code class="font-mono text-foreground">scripts</code>.',
        ],

        'anatomy' => [
            'title' => '2. Base Layout Anatomy & Isolation Contract',
            'desc' => 'All built-in and custom panel layouts either wrap <code>base.blade.php</code> or follow the HTML contract below so Anti-FOUC theming, overlays, and Livewire <code>wire:navigate</code> transitions behave predictably.',
            'callout_title' => 'Why scope classes and inline CSS variables belong on both <body> and .layout-root',
            'callout_desc' => 'Overlays such as <code>&lt;vibe:alert&gt;</code>, <code>&lt;vibe:toast&gt;</code>, <code>@isset($overlays)</code>, and teleported modals/dropdowns (<code>x-teleport="body"</code>) mount directly inside <code>&lt;body&gt;</code> outside <code>.layout-root</code>. Placing <code>style="$cssVarsStyle"</code> plus <code>panel-{name}</code> and <code>layout-theme-{style}</code> on <code>&lt;body&gt;</code> as well as <code>.layout-root</code> ensures overlays inherit layout colors cleanly while JS selectors like <code>document.querySelector(\'.layout-*\')</code> keep targeting the inner shell.',
            'layers' => [
                'head_title' => '<head> Assets & Anti-FOUC Shield',
                'head_desc' => 'Include <code>@vibeStyles</code> (theme shield & scroll restore), <code>csrf-token</code>, global <code>resources/css/app.css</code>, and per-layout assets inside a unique <code>@pushOnce(\'head\', \'vibe-layout-...\')</code> key.',
                'body_title' => '<body> Color Scope & Overlays',
                'body_desc' => 'Carries <code>layout-theme-{layout}</code>, <code>panel-{panel}</code>, and inline CSS tokens so body background, alerts, toasts, and teleported dialogs automatically adopt the layout palette.',
                'root_title' => '.layout-root Structural Shell',
                'root_desc' => 'Owns structural classes <code>layout-{style}</code>, <code>shell-{shell}</code>, and sidebar states. <code>core.js</code> mirrors those classes onto <code>&lt;html&gt;</code> after every <code>wire:navigate</code>.',
            ],
        ],

        'theming' => [
            'title' => '3. Distinct Colors, Fonts & Dark Mode per Layout',
            'desc' => 'Powered by Tailwind v4 <code>@theme inline</code> and zero-specificity <code>:where(:root)</code> defaults in <code>resources/css/vibe/app.css</code>, each layout or panel can define completely independent color palettes and typography.',
            'tab_inline' => 'Approach A: Inline :cssVars Prop',
            'tab_css' => 'Approach B: Scoped CSS File + Dark Mode',
            'inline_desc' => 'Pass tokens directly to <code>:cssVars</code> (theme token names like <code>background</code>, <code>primary</code>, <code>sidebar</code>, <code>card</code> work with or without a leading <code>--</code>). For example, keep a white-and-black sidebar panel alongside a gray-and-blue topbar panel.',
            'css_desc' => 'For multi-mode customization with full Dark Mode support, declare tokens inside the layout stylesheet scoped to <code>.panel-{name}</code> / <code>.layout-{name}</code> plus a matching <code>.dark</code> rule.',
            'warning_title' => 'Never write bare unscoped :root overrides inside per-layout CSS',
            'warning_desc' => 'Livewire <code>wire:navigate</code> keeps previously loaded stylesheets in <code>&lt;head&gt;</code> across visits. An unscoped <code>:root { --primary: black; }</code> inside Layout A will leak onto Layout B after navigation. Always scope overrides under <code>.panel-*</code>, <code>.layout-theme-*</code>, or <code>.layout-*</code>.',
            'tokens_title' => 'Semantic Tokens Available for Per-Layout Overrides',
            'tokens_columns' => ['Category', 'Tokens (with or without -- in :cssVars)', 'Visual Surface Affected'],
            'tokens_rows' => [
                ['Core Surfaces', 'background, foreground, card, card-foreground, popover, popover-foreground', 'Body backdrop, page canvas, cards, dropdown/popover menus, and primary ink.'],
                ['Brand & Actions', 'primary, primary-foreground, secondary, secondary-foreground, muted, muted-foreground, ring', 'Primary buttons, active badges, focus rings, input highlights, and subtle fills.'],
                ['Sidebar & Header', 'sidebar, sidebar-foreground, sidebar-border, header, header-foreground, header-border, nav-active-bg, nav-active-fg, nav-hover-bg, nav-indicator', 'Sidebar/topbar surface, shell chrome borders, and active/hover navigation indicators.'],
                ['Feedback & Charts', 'success, warning, destructive, info, chart-1..chart-5', 'Alerts, toasts, validation states, and Vibe Chart dynamic series colors.'],
                ['Geometry & Type', 'font-sans, radius, radius-xs..4xl, --vibe-layout-radius, --vibe-layout-gap, --vibe-layout-content-padding, --vibe-layout-content-max-width', 'Border roundness across controls and shell, pane spacing, max container width, and body font.'],
            ],
        ],

        'props_slots' => [
            'title' => '4. Complete Props & Named Slots Reference',
            'desc' => 'Built-in layouts expose rich props and Blade named slots so you can swap logos, menus, headers, toolbars, and footers without duplicating core markup.',
            'tab_sidebar' => 'Sidebar & Classic',
            'tab_topbar' => 'Topbar',
            'tab_auth' => 'Auth Layouts',
            'tab_slots' => 'All Named Slots',
            'sidebar_props' => [
                ['panel', 'string|null', 'null', 'Panel scope identifier (adds <code>panel-{name}</code> to <code>&lt;body&gt;</code>, <code>.layout-root</code>, and <code>&lt;html&gt;</code>).'],
                ['shell', 'string', 'inset / flush', 'Structural frame style: <code>inset</code>, <code>floating</code> (for <code>sidebar</code>), or <code>flush</code> (default in <code>sidebar-classic</code>).'],
                ['headerVariant', 'string', 'sticky / default', 'Top header mode (<code>sticky</code> or static <code>default</code>).'],
                ['sticky', 'bool', 'true / false', 'Toggles sticky positioning and <code>sticky-header</code> class behavior.'],
                ['headerSize', 'string', 'sm', 'Vertical/horizontal padding preset (<code>sm</code>, <code>default</code>, <code>lg</code>).'],
                ['sidebarPosition', 'string', 'left', 'Places the sidebar rail on the <code>left</code> or <code>right</code> edge.'],
                ['sidebarBehavior', 'string', 'minify', 'Desktop collapsed state: <code>minify</code> (icon rail) or full collapse.'],
                ['sidebarSize / minSize / maxSize / minifiedSize / mobileSize', 'int', '260 / 150 / 420 / 76 / 280', 'Pixel dimensions for expanded width, drag bounds, minified rail, and mobile sheet.'],
                ['sidebarResizable / sidebarPersist', 'bool', 'true / true', 'Enables drag-resizing and remembers state/width in browser storage.'],
                ['navVariant / navDensity / navIndicator / navPinnable', 'string / bool', 'null / default / false / true', 'Navigation item styling (<code>null</code>, <code>primary</code>, <code>line</code>), density, indicator line, and pinned items.'],
                ['showSearch / showFullscreen / showNotifications / showHistory / showUserMenu', 'bool', 'true', 'Selectively toggles built-in header actions and footer user menu.'],
                ['containerMaxWidth', 'string', '1600px', 'Controls <code>--vibe-layout-content-max-width</code> inside main content.'],
                ['cssVars', 'array', '[]', 'Per-layout color, font, and geometry overrides (e.g. <code>[\'background\' => \'#fff\', \'primary\' => \'#000\']</code>).'],
                ['styles / scripts', 'array', '[] / []', 'Extra Vite asset paths or external CSS/JS URLs loaded for this page/layout.'],
                ['includeDefaultAssets', 'bool', 'true', 'Set to <code>false</code> to strip default layout CSS/JS and supply a completely custom stylesheet.'],
                ['bodyClass', 'string|null', 'null', 'Additional Tailwind classes merged onto <code>&lt;body&gt;</code> via <code>twMerge</code>.'],
            ],
            'topbar_props' => [
                ['panel', 'string|null', 'null', 'Panel scope identifier (emits <code>panel-{name}</code> for CSS/JS isolation).'],
                ['shell', 'string', 'horizontal', 'Structural shell modifier class (<code>shell-horizontal</code>).'],
                ['headerVariant / sticky', 'string / bool', 'sticky / true', 'Keeps the top navbar pinned during vertical scrolling.'],
                ['collapseMode', 'string', 'auto', 'Automatic overflow measurement into the mobile/responsive sheet trigger.'],
                ['hoverPreview', 'bool', 'true', 'Opens horizontal dropdown submenus on pointer hover.'],
                ['showSearch / showFullscreen / showNotifications / showUserMenu', 'bool', 'true', 'Toggles utility controls inside the topbar action cluster.'],
                ['containerMaxWidth', 'string', '1600px', 'Maximum width for centered main content.'],
                ['cssVars / styles / scripts / includeDefaultAssets / bodyClass', 'mixed', '[] / [] / [] / true / null', 'Theme token overrides, extra assets, opt-out of defaults, and extra body classes.'],
            ],
            'auth_props' => [
                ['title / description / status', 'string|null', 'null', 'Document title, form description, and session status alert.'],
                ['hideHeader', 'bool', 'false', 'Hides the default auth heading block when supplying a bespoke header.'],
                ['maxWidth', 'string', '28rem / 24rem', 'Constrains the auth card/form via <code>--vibe-auth-max-width</code>.'],
                ['surface', 'string', 'elevated', 'In <code>auth.layouts.card</code>: surface mode such as <code>elevated</code> or <code>glass</code>.'],
                ['backdropPattern', 'string', 'radial', 'Background pattern for <code>card</code>/<code>simple</code> (<code>radial</code>, <code>grid</code>, <code>none</code>).'],
                ['mediaPosition / ambientGlow', 'string / bool', 'left / true', 'In <code>auth.layouts.split</code>: showcase side (<code>left</code>/<code>right</code>) & glow accents.'],
                ['panel / bodyClass / cssVars / styles / scripts / includeDefaultAssets', 'mixed', 'null / null / []', 'Supports custom panel scoping, per-auth colors via <code>:cssVars</code>, and isolated assets.'],
            ],
            'slots_rows' => [
                ['default ($slot)', 'Main page workspace inside <code>&lt;main&gt;</code> (panel layouts) or auth form container.'],
                ['brand / brandMini', 'Full brand logo and compact icon rendered when sidebar is in <code>is-minified</code> state.'],
                ['sidebarHeader / sidebarBeforeMenu / sidebarMenu / sidebarAfterMenu / sidebarFooter', 'Full control over sidebar header, widgets above/below navigation, menu items, and footer profile card.'],
                ['topbarMenu / sheetMenu', 'Replaces both desktop horizontal nav items and responsive overflow drawer navigation.'],
                ['headerStart / headerCenter / headerActions', 'Adds breadcrumbs, workspace switchers, centered search/tabs, or custom header action buttons.'],
                ['subHeader / footer', 'Secondary ribbon right below the navbar (<code>topbar</code>) and bottom page footer (<code>topbar</code> / <code>auth</code>).'],
                ['backdrop / modals / overlays', 'Custom mobile backdrop, persistent modal slot across <code>wire:navigate</code>, and end-of-body overlays.'],
                ['seo / head / body', 'Injects custom <code>&lt;head&gt;</code> tags/meta or scripts before <code>&lt;/body&gt;</code>.'],
                ['branding (auth.layouts.split) & header (auth)', 'Replaces the showcase half in <code>auth.layouts.split</code> or the heading above auth forms.'],
            ],
        ],

        'custom_tutorial' => [
            'title' => '5. Step-by-Step Guide: Build a Radically Different Custom Layout',
            'desc' => 'Need an experience that looks completely unlike a standard admin sidebar — such as a 3-column IDE / Studio Cockpit with an icon rail, collapsible right inspector drawer, mobile bottom dock, custom Indigo-Slate + Amber palette, and <code>Cmd/Ctrl+I</code> shortcut? Follow these 4 steps.',
            'base_vs_scratch_title' => 'Wrapping base.blade.php vs Writing a Standalone Shell',
            'base_vs_scratch_desc' => 'Inside your app (after running <code>php artisan vibe:layout ...</code>), wrap <code>&lt;x-panel.layouts.base&gt;</code> (or <code>&lt;x-docs.layouts.base&gt;</code> inside this repo) so <code>@vibeStyles</code>, Livewire hooks, idle lock, toasts, alerts, and token inheritance work out of the box. For a standalone <code>&lt;!DOCTYPE html&gt;</code> shell, follow the HTML contract shown in Section 2.',
            'step1_title' => 'Step 1 — Blade Component with Bespoke 3-Pane DOM & Bottom Mobile Dock',
            'step2_title' => 'Step 2 — Scoped CSS (.layout-cockpit & .panel-studio) with Grid Areas & Dark Palette',
            'step3_title' => 'Step 3 — wire:navigate-Safe JavaScript Hook (Inspector Drawer & Cmd/Ctrl+I)',
            'step4_title' => 'Step 4 — Register Entry Points in vite.config.js & Render in Pages',
        ],

        'js_lifecycle' => [
            'title' => '6. JavaScript Runtime Lifecycle & Events (core.js)',
            'desc' => '<code>resources/js/vibe/layouts/core.js</code> exposes shared runtime primitives so bespoke layouts stay synchronized across <code>wire:navigate</code> and theme transitions.',
            'hooks' => [
                ['registerLayoutHook(flag, callback)', 'Boots shared layout runtime and runs <code>callback</code> on initial load plus every <code>livewire:navigated</code> without duplicate listeners.'],
                ['syncRootAttributes()', 'Syncs <code>layout-*</code>, <code>layout-group-*</code>, <code>panel-*</code>, <code>shell-*</code>, and <code>sidebar-state-*</code> classes onto <code>&lt;html&gt;</code> and emits <code>vibe:layout-changed</code> when switching layouts.'],
                ['vibeLayoutShell({ sidebarId })', 'Alpine <code>x-data</code> factory managing theme sync (<code>isDark</code>, <code>toggleTheme</code>), fullscreen state, sidebar state classes, and mobile backdrop closing.'],
                ['initStickyHeaders(scope)', 'Lightweight <code>IntersectionObserver</code> fallback toggling <code>.is-stuck</code> on <code>.sticky-header</code> for browsers lacking CSS <code>scroll-state(stuck: top)</code>.'],
            ],
            'events_title' => 'Window Lifecycle Events',
            'events_rows' => [
                ['vibe:layout-changed', '{ previous, current }', 'Fired when navigating between different layout shells (e.g. from <code>layout-sidebar</code> to <code>layout-topbar</code> or <code>layout-cockpit</code>).'],
                ['vibe-theme-changed', '{ mode, isDark }', 'Fired whenever light/dark mode or global appearance tokens change.'],
                ['livewire:navigated / livewire:navigating', 'Livewire events', 'Bind fresh DOM observers in <code>livewire:navigated</code> and tear down previous timers/listeners in <code>livewire:navigating</code>.'],
            ],
        ],

        'cli' => [
            'title' => '7. Generate Isolated Panel Layouts via Artisan CLI',
            'desc' => 'Use Vibe UI Artisan commands to scaffold complete panel routes, menu partials, settings pages, and optional per-panel CSS/JS overrides in seconds.',
            'tree_title' => 'Generated Files for a "studio" Panel with --with-assets',
        ],

        'checklist' => [
            'title' => '8. Custom Layout Checklist & Best Practices',
            'desc' => 'Verify these architecture rules when introducing a heavily customized layout:',
            'dos_title' => 'Do',
            'dos' => [
                'Scope every custom CSS rule and theme override under <code>.layout-name</code>, <code>.panel-name</code>, or <code>.layout-theme-name</code> plus <code>.dark</code>.',
                'Give each layout Blade component a unique <code>@pushOnce(\'head\', \'vibe-layout-{panel}-{style}\')</code> key so multi-panel navigations never collide.',
                'Keep inline <code>$cssVarsStyle</code> and panel scope classes on both <code>&lt;body&gt;</code> and <code>.layout-root</code> (handled automatically by <code>base.blade.php</code>).',
                'Compose UI with <code>&lt;vibe:*&gt;</code> tags, class-based selectors (never <code>[data-*]</code>), and logical CSS units (<code>inline-size</code>, <code>padding-inline</code>, <code>100dvh</code>).',
                'Run <code>php artisan optimize:clear</code> (and <code>php artisan vibe:sync</code> when working inside this package repo) after modifying layout files.',
            ],
            'donts_title' => 'Don\'t',
            'donts' => [
                'Never put bare <code>:root { --primary: ...; }</code> rules inside per-layout CSS files — they stay loaded across <code>wire:navigate</code> and overwrite other layouts.',
                'Never add structural <code>layout-sidebar</code> or <code>layout-topbar</code> classes directly onto <code>&lt;body&gt;</code> (use <code>layout-theme-*</code>) so shell queries target <code>.layout-root</code>.',
                'Never attach uncleaned global listeners (<code>keydown</code>, <code>ResizeObserver</code>) across <code>wire:navigate</code> without tearing them down on <code>livewire:navigating</code>.',
                'Never run <code>npm run build</code> while the background Vite dev server is managing live compilation.',
            ],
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
