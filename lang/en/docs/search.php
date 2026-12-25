<?php

return [
    'placeholder' => 'Search menu, database, history, pinned, or actions...',
    'clear_search' => 'Clear search',

    'categories' => [
        'menu' => 'Menu',
        'database' => 'Database',
        'history' => 'History',
        'pinned' => 'Pinned',
        'action' => 'Action',
    ],

    'filters' => [
        'all' => 'All',
        'menu' => 'Menu',
        'database' => 'Database',
        'history' => 'History',
        'pinned' => 'Pinned',
        'action' => 'Actions',
    ],

    'sections' => [
        'start' => 'Getting Started',
        'auth' => 'Authentication',
        'forms' => 'Form Components',
        'ui' => 'UI Components',
        'navigation' => 'Navigation Components',
        'layout' => 'Layout Components',
        'data' => 'Data Components',
        'feedback' => 'Feedback Components',
        'extra' => 'Extra Components',
        'display' => 'Display Components',
        'dashboard' => 'Dashboard Pages',
        'settings' => 'Settings Pages',
        'quick_actions' => 'Quick Shortcuts',
        'recent_pages' => 'Recent Pages',
        'favorites' => 'Favorites',
    ],

    'no_results' => [
        'title' => 'No results found',
        'desc' => 'No matching results for ":query". Try another search term or switch category filters above.',
        'desc_prefix' => 'No matching results for "',
        'desc_suffix' => '". Try another search term or switch category filters above.',
    ],

    'footer' => [
        'navigation' => 'Navigate',
        'select' => 'Select',
        'category' => 'Category',
        'close' => 'Close',
        'results' => 'results',
        'branding' => 'Vibe Search',
    ],

    'actions' => [
        'theme_title' => 'Toggle Dark / Light Mode',
        'theme_subtitle' => 'Switch between Dark Mode and Light Mode',
        'switch_lang_en' => 'Switch Language to English (EN)',
        'switch_lang_id' => 'Switch Language to Indonesia (ID)',
        'switch_lang_target' => 'Switch Language to Indonesia (ID)',
        'target_locale' => 'id',
        'switch_lang_subtitle' => 'Change application interface language',
        'settings_title' => 'Customize Appearance & Colors',
        'settings_subtitle' => 'Open sidebar and header styling studio',
        'fullscreen_title' => 'Toggle Fullscreen Mode',
        'fullscreen_subtitle' => 'Enter or exit browser fullscreen view',
        'clear_history_title' => 'Clear All Browsing History',
        'clear_history_subtitle' => 'Remove page visit history from local storage',
        'clear_history_toast' => 'Search & browsing history cleared successfully.',
    ],

    'history' => [
        'subtitle' => 'Visited: :url',
    ],

    'pinned' => [
        'subtitle' => 'Pinned navigation item',
        'fallback_title' => 'Item :id',
        'fallback_subtitle' => 'Favorite navigation',
    ],

    'menu_items' => [
        'docs' => [
            'title' => 'Documentation',
            'subtitle' => 'Introductory guide and Vibe UI concepts',
        ],
        'instalation' => [
            'title' => 'Installation',
            'subtitle' => 'Setup and installation guide for Vibe UI package',
        ],
        'directories' => [
            'title' => 'Directories',
            'subtitle' => 'Folder structure and codebase architecture',
        ],
        'layouts' => [
            'title' => 'Layouts',
            'subtitle' => 'Per-layout CSS/JS assets, sidebar, topbar, props, and named slots',
        ],
        'pages' => [
            'title' => 'Creating Pages',
            'subtitle' => 'Generate pages with vibe:page / vibe:crud or write manual Blade & Livewire 3 pages',
        ],
        'design_system' => [
            'title' => 'Color Design System',
            'subtitle' => 'Semantic color variant rules, UI guidelines, and palette',
        ],
        'typography' => [
            'title' => 'Typography',
            'subtitle' => 'Font stacks, type hierarchy, .vibe-prose readability, and semantic text colors',
        ],
        'appearance' => [
            'title' => 'Appearance',
            'subtitle' => 'Theme settings with dual storage (Local Storage & Global Database + Cache)',
        ],
        'mcp' => [
            'title' => 'AI & MCP Server',
            'subtitle' => 'Connect Antigravity, Cursor, Claude Code, and Windsurf to Vibe UI via Model Context Protocol',
        ],
        'shortcut' => [
            'title' => 'Keyboard Shortcuts',
            'subtitle' => 'Edit resources/js/vibe/shortcut.js to add/remove shortcuts, VibeShortcut.add(), and Blade attributes',
        ],
        'sound' => [
            'title' => 'Sound & Audio Feedback',
            'subtitle' => 'Warm Web Audio presets (chime, pop, beep), bundled MP3/WAV assets, and config/vibe.php overrides',
        ],
        'motion' => [
            'title' => 'Motion & Animations',
            'subtitle' => 'VibeMotion springs, 15 presets, scroll parallax, countTo, and built-in component defaults',
        ],
        'form' => [
            'title' => 'Form',
            'subtitle' => 'Form container, validation, and input handling',
        ],
        'input' => [
            'title' => 'Input',
            'subtitle' => 'Text, email, password, and icon input components',
        ],
        'textarea' => [
            'title' => 'Textarea',
            'subtitle' => 'Multi-line text input with auto-resize capability',
        ],
        'select' => [
            'title' => 'Select',
            'subtitle' => 'Single and multi-selection dropdown picker',
        ],
        'checkbox' => [
            'title' => 'Checkbox',
            'subtitle' => 'Interactive multi-option checkbox controls',
        ],
        'radio' => [
            'title' => 'Radio',
            'subtitle' => 'Single choice radio button controls',
        ],
        'switch' => [
            'title' => 'Switch',
            'subtitle' => 'Modern on/off toggle switches',
        ],
        'range' => [
            'title' => 'Range Slider',
            'subtitle' => 'Interactive numeric range slider inputs',
        ],
        'date_time' => [
            'title' => 'Date & Time',
            'subtitle' => 'Date, time, and calendar range pickers',
        ],
        'filepond' => [
            'title' => 'FilePond',
            'subtitle' => 'Drag-and-drop file upload with preview support',
        ],
        'editable' => [
            'title' => 'Editable',
            'subtitle' => 'Ultra-light inline editing for Livewire, REST API, tables & cards',
        ],
        'button' => [
            'title' => 'Button',
            'subtitle' => 'Action buttons: primary, secondary, outline, ghost',
        ],
        'dropdown' => [
            'title' => 'Dropdown',
            'subtitle' => 'Contextual dropdown menus & keyboard navigation',
        ],
        'popover' => [
            'title' => 'Popover',
            'subtitle' => 'Floating interactive panels, hovercards & directional arrows',
        ],
        'tooltip' => [
            'title' => 'Tooltip',
            'subtitle' => 'Accessible hover & focus hints, toggletips & vibe:tooltip attribute',
        ],
        'context' => [
            'title' => 'Context Menu',
            'subtitle' => 'Right-click contextual menu with dynamic positioning',
        ],
        'badge' => [
            'title' => 'Badge',
            'subtitle' => 'Colorful status pills and indicator tags',
        ],
        'avatar' => [
            'title' => 'Avatar',
            'subtitle' => 'Profile pictures, fallback initials, and status indicators',
        ],
        'image' => [
            'title' => 'Image',
            'subtitle' => 'Optimized image with aspect ratios and lazy loading',
        ],
        'slider' => [
            'title' => 'Slider',
            'subtitle' => 'Multi-column carousel with text, keyboard nav, and image lightbox fullscreen',
        ],
        'card' => [
            'title' => 'Card',
            'subtitle' => 'Structured content containers with varied styling',
        ],
        'separator' => [
            'title' => 'Separator',
            'subtitle' => 'Horizontal and vertical divider rules with optional centered labels',
        ],
        'skeleton' => [
            'title' => 'Skeleton',
            'subtitle' => 'Accessible shimmer loading placeholders for text, avatars, and cards',
        ],
        'empty' => [
            'title' => 'Empty',
            'subtitle' => 'Centered empty state panels with icon presets and action slots',
        ],
        'list' => [
            'title' => 'List',
            'subtitle' => 'Semantic ul/ol/dl lists, rows, markers & key-value details',
        ],
        'document-editor' => [
            'title' => 'Document Editor',
            'subtitle' => 'Word-style TipTap v3 editor with DOCX import/export & PDF print',
        ],
        'grid_list' => [
            'title' => 'Grid List',
            'subtitle' => 'Interactive card-based grid collection layout',
        ],
        'header' => [
            'title' => 'Header',
            'subtitle' => 'Top navigation bar (sticky & default layouts)',
        ],
        'nav' => [
            'title' => 'Nav',
            'subtitle' => 'Tree navigation, pinnable items, and visit history',
        ],
        'breadcrumb' => [
            'title' => 'Breadcrumb',
            'subtitle' => 'Hierarchical page navigation path trail',
        ],
        'table' => [
            'title' => 'Table',
            'subtitle' => 'Simple and elegant Tailwind-styled HTML data table',
        ],
        'grid' => [
            'title' => 'Grid',
            'subtitle' => 'Responsive CSS grid column layout system',
        ],
        'datatable' => [
            'title' => 'DataTable',
            'subtitle' => 'Advanced table with sorting, filters, and pagination',
        ],
        'pagination' => [
            'title' => 'Pagination',
            'subtitle' => 'Accessible Tailwind + Livewire pagination bar with scrollTo anchoring',
        ],
        'stat' => [
            'title' => 'Stat',
            'subtitle' => 'KPI metric cards with semantic trend deltas and clickable links',
        ],
        'toc' => [
            'title' => 'Table of Contents (TOC)',
            'subtitle' => 'Auto-scanning Table of Contents with Alpine scrollspy and manual items',
        ],
        'alert' => [
            'title' => 'Alert',
            'subtitle' => 'Informative, warning, success, and danger callouts',
        ],
        'toast' => [
            'title' => 'Toast',
            'subtitle' => 'Dynamic floating pop-up notifications via JS/Alpine',
        ],
        'modal' => [
            'title' => 'Modal',
            'subtitle' => 'Overlay dialogs, spotlight modal, and confirmations',
        ],
        'sheet' => [
            'title' => 'Sheet',
            'subtitle' => 'Slide-over side drawer panel container',
        ],
        'tabs' => [
            'title' => 'Tabs',
            'subtitle' => 'Modular tab-based content panel switcher',
        ],
        'highlight' => [
            'title' => 'Highlight',
            'subtitle' => 'Syntax highlighter with varied theme styles',
        ],
        'highlightjs' => [
            'title' => 'Highlight',
            'subtitle' => 'Syntax highlighter with varied theme styles',
        ],
        'clipboard' => [
            'title' => 'Clipboard',
            'subtitle' => 'Copy-to-clipboard button, target & masked field',
        ],
        'chart' => [
            'title' => 'Chart',
            'subtitle' => 'Interactive Chart.js bar, line, and donut graphs',
        ],
        'calendar' => [
            'title' => 'Calendar',
            'subtitle' => 'Interactive event schedule calendar with Month, Week, Day, and Agenda views',
        ],
        'chat' => [
            'title' => 'Chat Bubble',
            'subtitle' => 'Split, left, and right chat threads with grouped bubbles, attachments, reactions, and composer demos',
        ],
        'dashboard_products' => [
            'title' => 'Dashboard: All Products',
            'subtitle' => 'Sales, inventory, and products analytics summary',
        ],
        'settings' => [
            'title' => 'Appearance Settings',
            'subtitle' => 'Customize theme colors, palette, sidebar, and header',
        ],
        'auth_overview' => [
            'title' => 'Authentication Overview',
            'subtitle' => 'Architecture, starter kit, and feature guide for Vibe UI authentication',
        ],
        'auth_installation' => [
            'title' => 'Auth Installation',
            'subtitle' => 'CLI vibe:auth scaffolding, starter kit, and WebAuthn dependency setup',
        ],
        'auth_confirm' => [
            'title' => 'Password Confirmation',
            'subtitle' => 'Sudo mode password verification before sensitive actions run',
        ],
        'auth_idle' => [
            'title' => 'Idle Timeout',
            'subtitle' => 'Automatic session lockout with countdown timer upon inactivity',
        ],
        'auth_two_factor' => [
            'title' => 'Two-Factor Authentication (2FA)',
            'subtitle' => 'Two-step verification using TOTP and QR Code scanning',
        ],
        'auth_passkey' => [
            'title' => 'Passkey (WebAuthn)',
            'subtitle' => 'Modern biometric passwordless login via TouchID, FaceID, & FIDO2',
        ],
        'auth_qr_login' => [
            'title' => 'QR Code Login',
            'subtitle' => 'Cross-device passwordless login via Pusher or any swappable Laravel broadcast driver',
        ],
        'input_standard' => [
            'title' => 'Standard Input',
            'subtitle' => 'Text, password, email, prefix icons, and helper text',
        ],
        'input_otp' => [
            'title' => 'Input OTP',
            'subtitle' => 'Interactive multi-box One-Time Password input with auto-focus',
        ],
        'input_currency' => [
            'title' => 'Input Currency',
            'subtitle' => 'Automatic real-time currency formatting and numerical input',
        ],
        'input_number' => [
            'title' => 'Input Number',
            'subtitle' => 'Numeric input with automatic thousand separator, raw data control, and steppers',
        ],
        'input_phone' => [
            'title' => 'Input Phone',
            'subtitle' => 'Telephone number input with automatic country code picker',
        ],
        'show' => [
            'title' => 'Show Component',
            'subtitle' => 'Reactive client-side data binding and automated population into HTML',
        ],
        'accordion' => [
            'title' => 'Accordion',
            'subtitle' => 'Collapsible disclosure panels & interactive FAQ lists',
        ],
        'dynamic_form' => [
            'title' => 'Dynamic Form',
            'subtitle' => 'Form repeater for adding and removing dynamic input rows',
        ],
        'display_qrcode' => [
            'title' => 'Display QR Code',
            'subtitle' => 'ISO/IEC 18004 conforming SVG QR Code generator without third-party dependencies',
        ],
        'settings_appearance' => [
            'title' => 'Appearance Settings',
            'subtitle' => 'Customize theme colors, palette, sidebar, and header studio',
        ],
        'settings_account' => [
            'title' => 'Account Settings',
            'subtitle' => 'User profile, username, email, and personal information',
        ],
        'settings_security' => [
            'title' => 'Security Settings',
            'subtitle' => 'Change password, sudo mode, and user account protection',
        ],
        'settings_passkey' => [
            'title' => 'Passkey Settings',
            'subtitle' => 'Biometric security key and FIDO2 credential management',
        ],
        'settings_login_history' => [
            'title' => 'Login History',
            'subtitle' => 'User login sessions, browser client, and IP address log',
        ],
    ],
];
