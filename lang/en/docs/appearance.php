<?php

return [
    'seo_title' => 'Appearance & Theme Architecture — Vibe UI',
    'seo_description' => 'Documentation for Vibe UI dual-storage theme system: browser localStorage preferences, centralized Global Database + Cache theming, Gate authorization, and Zero-FOUC server injection.',
    'badge' => 'Theme Engine',
    'group' => 'Dual Storage & Zero-FOUC Shield',
    'title' => 'Appearance & Theme System',
    'description' => 'Vibe UI provides a dynamic theme architecture supporting two flexible persistence layers: <strong>Browser Local Storage</strong> for personal device preferences and <strong>Global Setting</strong> backed by Database + Cache and Laravel Gate authorization.',

    'badges' => ['localStorage', 'Database + Cache', 'Zero-FOUC Shield', 'Theme Locking', 'Agnostic Gate'],

    'storage' => [
        'id' => 'storage-methods',
        'title' => '1. Two Storage Methods',
        'desc' => 'Designed to support both individual user preferences and centralized brand standardization across teams.',
        'local' => [
            'title' => 'Method 1: Browser Local Storage',
            'subtitle' => 'Client-Side Preferences',
            'desc' => 'Stores per-browser preferences under <code>vibe-theme</code> and <code>vibe-theme-tokens</code> keys. Ideal for dark/light mode, personal fonts, or table density without adding database overhead.',
        ],
        'global' => [
            'title' => 'Method 2: Global Database + Cache',
            'subtitle' => 'Server-Side Centralized Theme',
            'desc' => 'Persists official brand tokens in the <code>theme_settings</code> table and caches them permanently via <code>Cache::rememberForever()</code>, achieving instant rendering with <strong>0 database queries</strong> per request.',
        ],
    ],

    'cascade' => [
        'id' => 'cascade-strategy',
        'title' => '2. Theme Resolution Order (Cascade Strategy)',
        'desc' => 'By default applications run in <strong>Hybrid</strong> mode with the following precedence:',
        'steps' => [
            '<strong>Server Injection (Anti-FOUC):</strong> The server reads cached global theme CSS and injects it directly into <code>&lt;head&gt;</code> before first paint (<em>zero flash</em>).',
            '<strong>Theme Lock &amp; <code>global_only</code> Mode Check:</strong> When <em>Global Theme Lock</em> (<code>is_locked = true</code>) or <code>global_only</code> storage mode is active, all design tokens (primary color, surfaces, sidebar, header, radius, font) follow the global configuration. Light/Dark/System choice remains personal in <code>localStorage</code>.',
            '<strong>Personal Override (<code>hybrid</code> / <code>local_only</code>):</strong> When unlocked and not in <code>global_only</code>, the client applies personal overrides stored in <code>localStorage</code> per device.',
            '<strong>Dynamic Storage Switching:</strong> Authorized theme managers (<code>canManage</code>) can switch storage mode directly from Settings &rarr; Appearance using <code>&lt;vibe:radio&gt;</code>, persisting the override in <code>theme_settings</code> and cache.',
        ],
    ],

    'gate' => [
        'id' => 'authorization-gate',
        'title' => '3. Flexible Authorization (Developer Preference)',
        'desc' => 'Like modern Laravel starter kits, Vibe UI never forces a specific role package or user schema. Global theme write permissions are controlled cleanly via a standard <strong>Laravel Gate</strong>.',
        'provider_note' => 'Register your authorization gate inside <code>app/Providers/AppServiceProvider.php</code>:',
        'config_note' => 'Then configure the gate name and default storage mode in <code>config/vibe.php</code>:',
    ],

    'service' => [
        'id' => 'programmatic-service',
        'title' => '4. Programmatic API (ThemeService)',
        'desc' => 'Manipulate global theme settings programmatically from controllers, seeders, or Artisan commands:',
    ],

    'endpoints' => [
        'id' => 'http-endpoints',
        'title' => '5. Routes & HTTP Endpoints',
        'desc' => 'Built-in API routes registered by <code>VibeServiceProvider</code> to read, save, switch mode, or reset global themes:',
        'columns' => [
            'method' => 'Method',
            'url' => 'URL',
            'name' => 'Route Name',
            'desc' => 'Description',
        ],
        'rows' => [
            ['GET', 'info', '/vibe-api/theme/global', 'vibe.theme.global.show', 'Fetches global theme payload, active storage mode, and current user permissions.'],
            ['POST', 'success', '/vibe-api/theme/global', 'vibe.theme.global.save', 'Persists design tokens and compiled CSS overrides to database and cache.'],
            ['POST', 'success', '/vibe-api/theme/global/storage-mode', 'vibe.theme.global.storage-mode', 'Updates active storage mode (<code>hybrid</code>, <code>local_only</code>, <code>global_only</code>).'],
            ['POST', 'destructive', '/vibe-api/theme/global/reset', 'vibe.theme.global.reset', 'Clears custom global theme settings and flushes the cached CSS.'],
        ],
    ],
];
