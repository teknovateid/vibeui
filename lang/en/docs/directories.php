<?php

return [
    'title' => 'Directory Structure',
    'badge' => 'Documentation',
    'subtitle' => 'Architecture & File Layout',
    'description' => 'Understand the folder layout and file architecture of Vibe UI in a Laravel project for streamlined customization of Blade components, Tailwind CSS v4 styling, JavaScript assets, and multi-language localization.',

    // Section 1: Overview
    'overview' => [
        'title' => 'Directory Structure Overview',
        'desc' => 'After running the installation command <code class="px-1.5 py-0.5 rounded bg-muted text-xs font-mono text-foreground">php artisan vibe:install</code>, Vibe UI files and assets are established in the following locations:',
        'tree_title' => 'Vibe UI Directory Tree',
        'tree_comments' => [
            'config' => 'Main Vibe UI configuration (prefix, theme, etc.)',
            'lang_en' => 'Component translation files (English)',
            'lang_id' => 'Component translation files (Bahasa Indonesia)',
            'css_app' => 'Main CSS entry: semantic colors, radius, and dark mode tokens',
            'css_variant' => 'Tailwind CSS v4 custom variants and .vibe-prose typography utilities',
            'css_highlight' => 'Built-in Syntax Highlighter theme',
            'css_layouts' => 'Scoped CSS per layout (sidebar, sidebar-classic, topbar, auth-*)',
            'js_highlight' => 'Highlight.js syntax renderer helper',
            'js_theme' => 'Theme manager (Dark / Light mode switcher)',
            'js_shortcut' => 'Global VibeShortcut engine & SHORTCUT_DEFINITIONS (editable)',
            'js_layouts' => 'Interactive JS per layout & shared VibeLayout core',
            'views' => 'All Vibe UI Blade component templates',
            'routes' => 'Modular application routing files',
        ],
    ],

    // Section 2: Blade Views
    'blade_views' => [
        'title' => '1. Blade Components (resources/views/vibe/)',
        'desc' => 'All Vibe UI components are constructed with standard Blade Views. Once published, you have 100% control to modify HTML markup, Tailwind CSS classes, or Alpine.js interactions directly in this folder.',
        'structure_card' => [
            'title' => 'Component Structure',
            'desc' => 'Each component has its own dedicated subfolder (e.g., <code class="font-mono text-foreground">vibe/input/</code>, <code class="font-mono text-foreground">vibe/sheet/</code>). The <code class="font-mono text-foreground">index.blade.php</code> file serves as the primary component entry point.',
        ],
        'props_card' => [
            'title' => 'Clean Prop Definitions',
            'desc' => 'All properties and default values are concisely declared using the <code class="font-mono text-foreground">@props</code> directive, including built-in localized string lookups.',
        ],
    ],

    // Section 3: CSS Styling
    'css_styling' => [
        'title' => '2. CSS Tokens & Styling (resources/css/vibe/)',
        'desc' => 'This folder manages all Vibe UI Design System tokens powered by Tailwind CSS v4:',
        'columns' => [
            'file' => 'CSS File',
            'desc' => 'Role & Usage',
        ],
        'rows' => [
            'app' => 'Main package stylesheet imported first in <code class="font-mono text-foreground">resources/css/app.css</code>: defines <code class="font-mono text-foreground">--background</code>, <code class="font-mono text-foreground">--primary</code>, <code class="font-mono text-foreground">--radius-*</code>, and dark mode tokens.',
            'variant' => 'Registers Tailwind CSS v4 custom variants (<code class="font-mono text-foreground">select:</code>, <code class="font-mono text-foreground">minified:</code>) alongside <code class="font-mono text-foreground">vibe.css</code> component &amp; <code class="font-mono text-foreground">.vibe-prose</code> readability styles.',
            'highlight' => 'Codeblock syntax color themes that seamlessly transition between light and dark modes.',
        ],
    ],

    // Section 4: JavaScript Assets
    'js_assets' => [
        'title' => '3. JavaScript Assets (resources/js/vibe/)',
        'desc' => 'Vibe UI emphasizes peak performance without heavy JavaScript dependencies. Helper scripts are organized modularly:',
        'theme_card' => [
            'title' => 'Theme Manager',
            'desc' => 'Handles instant Dark/Light mode switching, synchronizes with OS preference, and stores state in LocalStorage without FOUC (<i>Flash of Unstyled Content</i>).',
        ],
        'highlight_card' => [
            'title' => 'Syntax Highlighter',
            'desc' => 'Lightweight initializer for <code class="font-mono text-foreground">&lt;vibe:highlight&gt;</code> and <code class="font-mono text-foreground">&lt;vibe:preview&gt;</code> with code copying and automatic language detection.',
        ],
        'shortcut_card' => [
            'title' => 'Keyboard Shortcut Engine (Editable)',
            'desc' => 'Manages global &amp; CRUD shortcuts, declarative <code class="font-mono text-foreground">vibe:shortcut:*</code> attributes, and the <kbd class="vibe-kbd">F1</kbd> modal. Safe to edit directly in your app to add or remove defaults in <code class="font-mono text-foreground">SHORTCUT_DEFINITIONS</code>.',
        ],
    ],

    // Section 5: Localization
    'localization' => [
        'title' => '4. Languages & Localization (lang/{locale}/vibe/)',
        'desc' => 'All labels and UI strings across Vibe UI components natively support multiple languages via Laravel translation keys:',
        'card_desc' => 'Language files are partitioned by component for clear organization and easy modification:',
    ],

    // Section 6: Configuration
    'config' => [
        'title' => '5. Configuration File (config/vibe.php)',
        'desc' => 'Primary configuration file to adjust global Vibe UI behavior in your application:',
    ],
];
