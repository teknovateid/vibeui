<?php

return [
    'seo_title' => 'Typography System — Vibe UI',
    'seo_description' => 'Complete guide to Vibe UI typography: Bunny Font stacks (--font-sans), monospace scale, semantic text colors, .vibe-prose long-form readability, .vibe-kbd shortcuts, and WCAG accessibility.',
    'badge' => 'Design System',
    'group' => 'Guidelines & Tokens',
    'title' => 'Typography System',
    'description' => 'Typographic architecture built on Tailwind CSS v4 tokens, Bunny Fonts, unitless line-height, comfortable 65ch reading measure, and semantic text roles across light and dark modes.',

    'families' => [
        'id' => 'font-families',
        'title' => '1. Font Families & Stacks',
        'desc' => 'Vibe UI pre-configures four clean sans-serif typefaces via Bunny Fonts (synced live with <code>--font-sans</code> in Appearance Settings) alongside a crisp system monospace stack for code and tabular metrics.',
        'preview_title' => 'Interactive Font Family Switcher',
        'specimen_heading' => 'Ship readable Laravel interfaces fast.',
        'specimen_body' => 'Typography carries structure before color or elevation enters the page. Balanced headings, comfortable line measure, and calm body weights keep dense dashboards effortless to scan.',
        'mono_sample' => 'php artisan vibe:install --with-auth',
        'config_title' => 'vite.config.js & resources/css/vibe/app.css',
        'fonts' => [
            'Figtree' => 'Default UI typeface — crisp geometric neutrality',
            'Inter' => 'High x-height precision for dense SaaS tables',
            'Plus Jakarta Sans' => 'Warm humanist curves for editorial & hero headlines',
            'Outfit' => 'Modern display character for headings and metrics',
        ],
    ],

    'scale' => [
        'id' => 'type-scale',
        'title' => '2. Typographic Hierarchy & Scale',
        'desc' => 'Consistent semantic scale using <code>rem</code> and <code>clamp()</code> units, unitless line-heights, balanced wrapping on headlines, and <code>tabular-nums</code> for aligned metrics.',
        'preview_title' => 'Type Scale & Tabular Numbers',
        'roles' => [
            'display' => ['label' => 'Display Hero', 'sample' => 'Build consistent interfaces.', 'meta' => 'clamp(2rem, 1.5rem + 1.8vw, 3rem) · bold · tracking-tight · text-balance'],
            'h1' => ['label' => 'Page Title (H1)', 'sample' => 'Design System Architecture', 'meta' => 'text-3xl sm:text-4xl · bold · tracking-tight · text-balance'],
            'h2' => ['label' => 'Section Heading (H2)', 'sample' => 'Component Guidelines & Usage', 'meta' => 'text-xl sm:text-2xl · bold · tracking-tight · scroll-margin'],
            'h3' => ['label' => 'Subsection (H3)', 'sample' => 'Surface & Contrast Rules', 'meta' => 'text-base sm:text-lg · semibold'],
            'lead' => ['label' => 'Lead Paragraph (.vibe-lead)', 'sample' => 'Introduce pages and concepts cleanly with a 65ch max-width lead paragraph and comfortable 1.65 unitless line height.', 'meta' => '.vibe-lead · clamp(1rem, +0.2vw, 1.125rem) · max-w-[65ch]'],
            'body' => ['label' => 'Body Copy (Default)', 'sample' => 'Standard documentation and application body copy uses weight 400 (font-normal) so bold emphasis and headings create clear visual contrast.', 'meta' => 'text-sm / text-base · font-normal · leading-relaxed'],
            'caption' => ['label' => 'Caption & Metadata', 'sample' => 'Updated 2 hours ago · v1.4.0 · Baseline Widely Available', 'meta' => 'text-xs · text-muted-foreground'],
        ],
        'tabular_label' => 'Tabular Figures Comparison',
        'tabular_proportional' => 'Proportional (misaligned)',
        'tabular_aligned' => 'Tabular (tabular-nums)',
    ],

    'colors' => [
        'id' => 'semantic-colors',
        'title' => '3. Semantic Text Colors',
        'desc' => 'Always pair typography with semantic surface/text tokens rather than hardcoded palette shades so contrast stays accessible in Light, Dark, and High-Contrast modes.',
        'items' => [
            ['class' => 'text-foreground', 'token' => '--foreground', 'desc' => 'Primary headings, labels, and emphasized content'],
            ['class' => 'text-card-foreground', 'token' => '--card-foreground', 'desc' => 'Primary text inside cards and panels'],
            ['class' => 'text-muted-foreground', 'token' => '--muted-foreground', 'desc' => 'Body prose, descriptions, hints, and captions'],
            ['class' => 'text-primary', 'token' => '--primary', 'desc' => 'Inline text links and accented highlights'],
            ['class' => 'text-success', 'token' => '--success', 'desc' => 'Positive metrics, verified states, completion notices'],
            ['class' => 'text-warning', 'token' => '--warning', 'desc' => 'Cautionary notes and threshold indicators'],
            ['class' => 'text-destructive', 'token' => '--destructive', 'desc' => 'Validation messages and destructive action labels'],
            ['class' => 'text-info', 'token' => '--info', 'desc' => 'System hints and informational callout titles'],
        ],
    ],

    'prose' => [
        'id' => 'vibe-prose',
        'title' => '4. Long-Form Readability (.vibe-prose) & Inline Elements',
        'desc' => 'Wrap documentation articles, changelogs, or rich editor output in <code>.vibe-prose</code> to apply typographic rhythm, <code>65ch</code> line limits, inline code pills, blockquotes, lists, and <code>.vibe-kbd</code> keyboard badges automatically.',
        'preview_title' => 'Article Layout with .vibe-prose & .vibe-kbd',
        'sample_h2' => 'Readable Documentation by Default',
        'sample_p1' => 'Add <code>class="vibe-prose"</code> to an article container instead of repeating manual spacing classes. Inline tokens like <code>--font-sans</code> and keyboard hints such as <kbd>Ctrl</kbd> + <kbd>K</kbd> automatically receive crisp styling.',
        'sample_blockquote' => 'Good typography reduces cognitive friction: constrain line width to 60–75 characters, balance headings, and preserve user zoom preferences.',
        'sample_list_1' => 'Unitless <strong>line-height: 1.65</strong> scales cleanly across screen sizes.',
        'sample_list_2' => 'Use <a href="#semantic-colors">semantic text tokens</a> for automatic dark mode contrast.',
        'sample_list_3' => 'Apply <code>tabular-nums</code> inside tables and invoice columns.',
    ],

    'accessibility' => [
        'id' => 'readability-accessibility',
        'title' => '5. WCAG & Modern Web Best Practices',
        'desc' => 'Practical typography safeguards integrated across Vibe UI styles:',
        'callout_title' => 'Key Accessibility Guardrails',
        'callout_items' => [
            'Use <strong>rem</strong> and fluid <strong>clamp()</strong> for font sizes (never raw <code>px</code>) with maximum &le; 2.5&times; minimum so browser zoom works cleanly up to 200%+ (WCAG 1.4.4).',
            'Never set fixed <code>height</code> / <code>block-size</code> on buttons, badges, or text containers — rely on <code>min-block-size</code> and padding (WCAG 1.4.12 Text Spacing).',
            'Constrain prose lines to ~<code>65ch</code> using <code>text-wrap: pretty</code> on body paragraphs and <code>text-wrap: balance</code> on headlines.',
            'Keep body weight at <code>font-normal</code> (400) on <code>&lt;body&gt;</code> so <code>&lt;strong&gt;</code> and headings stand out distinctly.',
        ],
    ],

    'reference' => [
        'id' => 'props-reference',
        'title' => '6. Typography CSS Classes & Tokens Reference',
        'desc' => 'Built-in CSS custom properties and utility classes provided in <code>app.css</code> and <code>vibe.css</code>:',
        'headers' => ['Token / Class', 'Source', 'Default / Behavior', 'Description'],
        'rows' => [
            ['--font-sans', 'app.css', 'Figtree stack', 'Primary UI typeface controlled globally and live via Appearance Settings.'],
            ['.vibe-prose', 'vibe.css', '65ch / 1.65 lh', 'Formats headings, paragraphs, links, lists, blockquotes, inline code, and kbd tags.'],
            ['.vibe-lead', 'vibe.css', 'clamp(1rem..1.125rem)', 'Introductory lead paragraph class used in hero headers and article intros.'],
            ['.vibe-code-inline', 'vibe.css', '0.85em mono', 'Standalone inline code pill utility for snippets outside .vibe-prose.'],
            ['.vibe-kbd', 'vibe.css', 'min-h 1.35rem', 'Accessible tactile keycap badge for keyboard shortcuts like Ctrl + K.'],
            ['tabular-nums', 'Tailwind v4', 'font-variant-numeric', 'Aligns numeric columns vertically in cards, invoices, and tables.'],
        ],
    ],
];
