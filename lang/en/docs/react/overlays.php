<?php

return [
    'dropdown' => [
        'title' => 'Dropdown Menu',
        'description' => 'Accessible popover menu triggered by click or ArrowDown with start/end alignment, compact spacing, shortcuts, destructive actions, and full roving keyboard focus.',
        'sections' => [
            'overview' => ['title' => 'Overview & Keyboard Navigation', 'desc' => 'Compose labeled sections, keyboard shortcut hints, separators, and destructive items cleanly inside floating menus.'],
            'variants' => ['title' => 'Density Variants (Default & Compact)', 'desc' => 'Switch effortlessly between spacious default items and tight administrative compact rows.'],
            'controlled' => ['title' => 'Controlled Open State, Alignment & Disabled Items', 'desc' => 'Manage visibility via open/onOpenChange props, dock menus to align="end", and disable locked menu items.'],
        ],
        'propGroups' => [
            'subcomponents' => ['title' => 'Menu Subcomponents & Accessibility Roles', 'desc' => 'Composable primitives wiring ARIA menu semantics automatically.'],
        ],
    ],
    'context' => [
        'title' => 'Context Menu',
        'description' => 'Right-click context menu automatically clamping floating panel coordinates safely inside viewport boundaries with full keyboard and Escape support.',
        'sections' => [
            'overview' => ['title' => 'Canvas Trigger & Viewport Clamp', 'desc' => 'Right-click anywhere inside ContextMenuTrigger to open action panels near pointer coordinates without overflowing viewport edges.'],
            'rows' => ['title' => 'Table / Card Row Actions & Callbacks', 'desc' => 'Bind record-level context actions cleanly alongside keyboard shortcuts and destructive separators.'],
        ],
    ],
    'modal' => [
        'title' => 'Modal',
        'description' => 'Native Top-Layer <dialog>.showModal() modal featuring backdrop light-dismiss with shake feedback, 12 sizes, 3 vertical positions, and 7 surface variants.',
        'sections' => [
            'overview' => ['title' => 'Overview & Form Dialog Workflow', 'desc' => 'Present interactive confirmation or editing dialogs cleanly above all stacking contexts using native Top Layer.'],
            'variants' => ['title' => 'Card-Matched Surface Variants', 'desc' => 'Cycle through default, outline, ghost, flat, muted, elevated, and container surface styles.'],
            'sizes' => ['title' => '12 Width Presets (xs – 7xl & full)', 'desc' => 'Scale effortlessly from compact single-field prompts up to 7xl multi-column previews.'],
            'positions' => ['title' => 'Vertical Positions & Non-Dismissible Shake', 'desc' => 'Dock to top, center, or bottom, and test dismissible={false} shake feedback on accidental backdrop clicks.'],
            'composition' => ['title' => 'Scrollable Content & Sticky Actions Footer', 'desc' => 'Frame long legal agreements inside scrollable bodies while keeping modal titles and action toolbars anchored.'],
        ],
        'propGroups' => [
            'subcomponents' => ['title' => 'Modal Subcomponents & useDialogController', 'desc' => 'Structural layout exports and shared Top-Layer dialog controller hook.'],
        ],
    ],
    'sheet' => [
        'title' => 'Sheet',
        'description' => 'Edge-anchored slide-over dialog rendering on the native Top Layer from left, right, top, or bottom with semantic size presets and non-dismissible shake guards.',
        'sections' => [
            'overview' => ['title' => 'Overview & Slide-Over Drawer', 'desc' => 'Ideal for multi-field detail editors, notification trays, and mobile responsive sidebar drawers.'],
            'variants' => ['title' => 'Surface & Sidebar Theme Variants', 'desc' => 'Supports default, card, muted, and dedicated sidebar palette tokens.'],
            'sizes' => ['title' => 'Size Scale & Custom Pixel Numbers', 'desc' => 'Pass named tokens sm..2xl, full, or explicit numeric pixel dimensions like 480.'],
            'edges' => ['title' => 'Four Viewport Edges & Static Drawer Lock', 'desc' => 'Anchor panels cleanly to left, right, top, or bottom view edges with optional dismissible={false} protection.'],
        ],
    ],
    'tabs' => [
        'title' => 'Tabs',
        'description' => 'WAI-ARIA keyboard-navigable tabs implementing Arrow/Home/End focus movement across pill, underline, button, and vertical sidebar styles.',
        'sections' => [
            'overview' => ['title' => 'Overview & Status Badges', 'desc' => 'Switch panels seamlessly via click or Arrow keys with hidden panel mounting and optional trigger badges.'],
            'variants' => ['title' => 'Tab Navigation Variants', 'desc' => 'Dedicated interactive previews for pill, underline, button, and vertical sidebar tab layouts.'],
            'sizes' => ['title' => 'Size Scale (xs – xl)', 'desc' => 'Five consistent trigger scales ranging from tight sub-navigation to prominent section headers.'],
            'controlled' => ['title' => 'Fitted Equal-Width, Controlled State & Disabled Tabs', 'desc' => 'Stretch triggers cleanly across full panel width via fitted while preventing interaction on disabled triggers.'],
        ],
        'propGroups' => [
            'subcomponents' => ['title' => 'Tabs Subcomponents & WAI-ARIA Wiring', 'desc' => 'Automatic tab/panel ID correlation managed smoothly via React Context.'],
        ],
    ],
    'accordion' => [
        'title' => 'Accordion',
        'description' => 'Accessible disclosure accordion using semantic <details>/<summary> elements across single/multiple modes, 6 container variants, and configurable chevrons.',
        'sections' => [
            'overview' => ['title' => 'Overview & Collapsible Groups', 'desc' => 'Zero-dependency disclosure groups with smooth chevron rotation and defaultOpen support.'],
            'variants' => ['title' => 'Container Surface Variants', 'desc' => 'Dedicated interactive previews for default, separated, card, flush, filled, and muted accordions.'],
            'sizes' => ['title' => 'Size Scale (xs – xl)', 'desc' => 'Tight inline FAQ density up to spacious marketing accordion blocks.'],
            'options' => ['title' => 'Multiple Open, Left Chevron & Disabled Panels', 'desc' => 'Allow simultaneous expansion via type="multiple" while positioning indicators on the leading left edge.'],
        ],
        'propGroups' => [
            'item' => ['title' => 'AccordionItem Props', 'desc' => 'Individual panel configuration properties.'],
        ],
    ],
    'stepper' => [
        'title' => 'Stepper',
        'description' => 'Interactive multi-step wizard tracker offering 5 visual styles, horizontal/vertical axes, linear progression constraints, and optional click navigation.',
        'sections' => [
            'overview' => ['title' => 'Overview & Multi-Step Wizard', 'desc' => 'Guide onboarding or deployment flows clearly with active checkmarks and clickable steps.'],
            'variants' => ['title' => 'Visual Stepper Variants', 'desc' => 'Dedicated interactive previews for default, dots, progress bar, card tiles, and pill steppers.'],
            'sizes' => ['title' => 'Size Scale (sm – lg)', 'desc' => 'Scale badge circles and step titles cleanly for compact widgets or full-page flows.'],
            'linear' => ['title' => 'Vertical Orientation & Strict Linear Mode', 'desc' => 'Constrain step advancement strictly step-by-step using linear paired with secondary Previous controls.'],
        ],
    ],
    'slider' => [
        'title' => 'Slider Carousel',
        'description' => 'Hardware-accelerated CSS scroll-snap carousel supporting 1–4 columns, hover-only chevron arrows, looping autoplay, and bottom dot markers.',
        'sections' => [
            'overview' => ['title' => 'Multi-Column CSS Scroll-Snap Overview', 'desc' => 'Responsive slide snapping without heavy JS animation loops or layout thrashing.'],
            'variants' => ['title' => 'Carousel Surface Variants', 'desc' => 'Dedicated interactive previews for default, card, flush, elevated, and muted tracks.'],
            'options' => ['title' => 'Hover Controls, Gaps & Non-Loop Bounds', 'desc' => 'Show prev/next chevrons exclusively on hover and control gap tokens and column densities cleanly.'],
        ],
    ],
    'image' => [
        'title' => 'Image & Lightbox',
        'description' => 'Progressive <img> wrapper displaying animated skeleton loaders, locked aspect ratios, automatic SVG error fallback, captions, and click-to-zoom lightbox.',
        'sections' => [
            'overview' => ['title' => 'Overview & Lightbox Zoom', 'desc' => 'Load assets smoothly over skeleton placeholders and open full-screen Top-Layer zoom on click.'],
            'aspects' => ['title' => 'Square, Video 16:9 & Broken-URL SVG Fallback', 'desc' => 'Lock framing ratios to avoid cumulative layout shift and swap failed URLs seamlessly to clean fallback art.'],
        ],
    ],
    'alert' => [
        'title' => 'Alert & Confirm',
        'description' => 'Promise-based async alert() & confirm() Top-Layer modal dialogs paired with inline AlertBanner status callouts across 4 appearances.',
        'sections' => [
            'overview' => ['title' => 'Overview: Async Dialogs & Inline Banners', 'desc' => 'Replace blocking native window.confirm() calls with styled, Promise-resolving Vibe UI dialogs and banners.'],
            'variants' => ['title' => 'Semantic Alert Variants', 'desc' => 'Clear informational, success, warning, and critical error treatments.'],
            'sizes' => ['title' => 'Banner Sizes & Appearance Weights', 'desc' => 'Tune AlertBanner prominence cleanly from compact subtle strips to bold solid warning banners.'],
            'promise' => ['title' => 'Async Promise Resolution & Custom Button Copy', 'desc' => 'Await boolean confirmation outcomes directly inside event handlers with custom confirm/cancel labels.'],
        ],
        'propGroups' => [
            'options' => ['title' => 'useVibeAlert() & AlertOptions API', 'desc' => 'Global async dialog methods and option payload properties.'],
        ],
    ],
    'toast' => [
        'title' => 'Toast Notifications',
        'description' => 'Native Top-Layer [popover="manual"] toast notification stack featuring hover pause, deduplication window, 6 viewport anchors, and Inertia flash listener.',
        'sections' => [
            'overview' => ['title' => 'Overview & Toast Methods', 'desc' => 'Dispatch ephemeral success, warning, error, and info notifications cleanly via useVibeToast().'],
            'options' => ['title' => 'Viewport Positions, Persistent Sticky Toasts & Inertia Flash Bridge', 'desc' => 'Override position or persistent timeout=0 per toast and sync Rust/Axum flash bags automatically.'],
        ],
        'propGroups' => [
            'hooks' => ['title' => 'Toast Hooks & Flash Payload Contract', 'desc' => 'Methods exported alongside ToastProvider for imperative and Inertia flash integration.'],
        ],
    ],
    'table' => [
        'title' => 'Table',
        'description' => 'Accessible responsive data table toolkit featuring 4 surface variants, client/Inertia sorting headers, sticky thead, empty row states, and stateless pagination.',
        'sections' => [
            'overview' => ['title' => 'Overview: Sortable Headers & Pagination', 'desc' => 'Combine accessible sorted TableHead columns with stateless TablePagination synced to backend queries.'],
            'variants' => ['title' => 'Table Surface Variants', 'desc' => 'Dedicated interactive previews for default, striped, bordered, and flush tables.'],
            'features' => ['title' => 'Dense Spacing, Clickable Selection, Sticky Header & Footer', 'desc' => 'Pin headers cleanly above scrolled viewports while highlighting selected rows and footer totals.'],
            'empty' => ['title' => 'Zero-Rows TableEmpty State', 'desc' => 'Display centered messaging and reset actions automatically across full table spans when results are empty.'],
        ],
        'propGroups' => [
            'subcomponents' => ['title' => 'Table Subcomponents & Pagination API', 'desc' => 'Modular semantic elements composing full server- or client-driven tables.'],
        ],
    ],
    'stat' => [
        'title' => 'Stat KPI',
        'description' => 'KPI metric readout tile displaying crisp labels, tabular primary figures, semantic up/down/neutral trend chips, and explanatory subtitles.',
        'sections' => [
            'overview' => ['title' => 'Overview & Dashboard Metric Cards', 'desc' => 'Present real-time analytics figures cleanly alongside percentage trend indicators.'],
            'variants' => ['title' => 'Container Surface Variants', 'desc' => 'Available across default, outline, flat, and elevated card frames.'],
            'trends' => ['title' => 'Semantic Up, Down & Neutral Trends', 'desc' => 'Pair directional growth deltas cleanly with timeframe descriptions and surface variants.'],
        ],
    ],
    'highlight' => [
        'title' => 'Highlight Code',
        'description' => 'Multi-theme code block rendering line numbers, copy button, soft wrapping, scrollable max-height, and optional highlight.js hook without forced bundle bloat.',
        'sections' => [
            'overview' => ['title' => 'Overview, Title Bar & Line Numbers', 'desc' => 'Render clean syntax containers with one-click clipboard copy and optional file headers.'],
            'variants' => ['title' => 'Curated Editor Themes', 'desc' => 'Dedicated interactive previews for vibe, github-dark, github-light, dracula, tokyo-night, and nord themes (plus one-dark and monokai).'],
            'features' => ['title' => 'Word Wrapping & Scrollable Max-Height', 'desc' => 'Handle wide Rust/TSX code lines gracefully via wrap and constrained maxHeight containers.'],
        ],
    ],
    'todo' => [
        'title' => 'Todo List & Board',
        'description' => 'Interactive task organizer switching seamlessly between sortable vertical lists and two-column Kanban boards with async persistence callbacks.',
        'sections' => [
            'overview' => ['title' => 'Overview: Add, Toggle, Reorder & Delete', 'desc' => 'Built-in optimistic local interaction paired cleanly with async backend mutation callbacks.'],
            'variants' => ['title' => 'List & Board Layout Modes', 'desc' => 'Dedicated interactive previews for single-column list and dual-column Kanban board layouts.'],
            'callbacks' => ['title' => 'Async Backend Sync Callbacks & Priority Badges', 'desc' => 'Wire onAdd, onToggle, and onDelete directly to REST endpoints or log interactive events live.'],
        ],
        'propGroups' => [
            'task' => ['title' => 'TodoTask Item Shape', 'desc' => 'Properties accepted inside items / defaultItems collections.'],
        ],
    ],
    'qrcode' => [
        'title' => 'QR Code',
        'description' => '100% dependency-free ISO/IEC 18004 SVG QR generator supporting L/M/Q/H error correction, custom colors, instant SVG file download, and clipboard copy.',
        'sections' => [
            'overview' => ['title' => 'Live Encoder, Download & Copy Actions', 'desc' => 'Encode URLs, Wi-Fi payloads, or TOTP tokens purely in client/SSR TypeScript SVG paths.'],
            'sizes' => ['title' => 'Pixel Size Presets', 'desc' => 'Adjust physical rendered SVG pixel squares crisply at any display density.'],
            'options' => ['title' => 'High Error Correction (Q/H) & Custom Palette', 'desc' => 'Configure Reed-Solomon recovery redundancy alongside custom foreground/background colors and labels.'],
        ],
        'propGroups' => [
            'engine' => ['title' => 'Standalone generateQrMatrix Utility', 'desc' => 'Pure matrix generator exported directly from vibeui.'],
        ],
    ],
    'show' => [
        'title' => 'Show Inspector',
        'description' => 'Read-only semantic <dl> key/value detail list (ShowList) and native Top-Layer ShowModal inspector featuring badges, monospace IDs, and custom footers.',
        'sections' => [
            'overview' => ['title' => 'Overview: ShowList & ShowModal', 'desc' => 'Reuse one ShowFieldItem schema cleanly between inline panels and Top-Layer inspection dialogs.'],
            'sizes' => ['title' => 'Modal Inspector Sizes (sm – 2xl)', 'desc' => 'Match inspection dialog width accurately against tabular field density.'],
            'custom_footer' => ['title' => 'Badges, Monospace, Full-Width Rows & Custom Footer', 'desc' => 'Combine status badges, full-span cryptographic hashes, and secondary/primary verification actions.'],
        ],
        'propGroups' => [
            'field' => ['title' => 'ShowList & ShowFieldItem Schema', 'desc' => 'Shared configuration array accepted by both ShowList and ShowModal.'],
        ],
    ],
    'chart' => [
        'title' => 'Charts',
        'description' => 'Unified Chart.js v4 React wrapper automatically synchronizing Vibe OKLCH colors, grid axes, loading skeletons, and live light/dark mutations.',
        'sections' => [
            'overview' => ['title' => 'Overview & Loading Skeleton Transition', 'desc' => 'Switch seamlessly between skeleton loading states and live canvas telemetry without Chart.js boilerplate.'],
            'variants' => ['title' => 'Bar, Line & Doughnut Visualizations', 'desc' => 'Dedicated interactive previews for bar, line, and doughnut chart configurations.'],
            'dataset' => ['title' => 'Reactive Dataset & Type Switching', 'desc' => 'Update chart configurations dynamically in React state while retaining automatic OKLCH palette adaptation.'],
        ],
        'propGroups' => [
            'theme' => ['title' => 'Chart OKLCH Theme Utilities', 'desc' => 'Helpers resolving live Vibe CSS variables for custom Chart.js plugins.'],
        ],
    ],
];
