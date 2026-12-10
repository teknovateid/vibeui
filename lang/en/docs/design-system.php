<?php

return [
    'seo_title' => 'Color Design System — Vibe UI',
    'seo_description' => 'Comprehensive guide to semantic color usage in Vibe UI: CSS tokens, component variant patterns, match() formulas, and system-wide color consistency rules.',
    'breadcrumb' => 'Color Design System',

    'header' => [
        'badge' => 'Design System',
        'subtitle' => 'Guidelines & Reference',
        'title' => 'Color Design System',
        'desc' => 'Comprehensive guide to Vibe UI semantic color tokens, per-component `match()` variant formulas, `color-mix()` usage patterns, and color consistency rules across all components.',
    ],

    'sections' => [
        'tokens' => [
            'title' => 'Semantic Color Tokens',
            'desc' => 'Vibe UI uses CSS Custom Properties as the single source of truth for colors. All components <strong>must</strong> use these tokens — never raw hex values — to ensure light/dark theme switching works automatically.',
            'palette' => [
                'primary' => ['name' => 'primary', 'role' => 'Primary action, default foreground'],
                'secondary' => ['name' => 'secondary', 'role' => 'Secondary action, muted surface'],
                'success' => ['name' => 'success', 'role' => 'Confirmation, completed, saved'],
                'warning' => ['name' => 'warning', 'role' => 'Warning, threshold caution'],
                'destructive' => ['name' => 'destructive', 'role' => 'Error, danger, delete'],
                'info' => ['name' => 'info', 'role' => 'Information, help, system notice'],
                'accent' => ['name' => 'accent', 'role' => 'Hover surface, subtle highlight'],
                'muted' => ['name' => 'muted', 'role' => 'Secondary text, placeholder'],
            ],
            'surface_table' => [
                'title' => 'Surface & Structural Tokens',
                'columns' => [
                    'token' => 'CSS Token',
                    'light' => 'Light',
                    'dark' => 'Dark',
                    'usage' => 'Usage',
                ],
                'items' => [
                    'background' => 'Main page background',
                    'foreground' => 'Primary text on background',
                    'card' => 'Card & panel surface',
                    'card_foreground' => 'Text on cards',
                    'popover' => 'Dropdown, tooltip, popover surface',
                    'border' => 'Dividers, borders, outlines',
                    'input' => 'Empty input background / slider track',
                    'ring' => 'Focus ring outline',
                    'muted_foreground' => 'Placeholder text, hint, caption',
                    'sidebar' => 'Sidebar navigation background',
                    'header' => 'Header/topbar background',
                ],
            ],
        ],

        'formulas' => [
            'title' => 'Variant Formulas: Solid vs Soft',
            'desc' => 'Vibe UI uses two primary formulas for interactive components. Choose a formula based on the desired <strong>visual weight</strong>.',
            'solid' => [
                'title' => 'SOLID Formula',
                'badge' => 'Button, Switch Track, Range',
                'desc' => 'Used for high-priority interactive elements: primary buttons, active slider tracks, toggle switches.',
                'code_title' => 'Solid Variant Pattern',
            ],
            'soft' => [
                'title' => 'SOFT (Tinted) Formula',
                'badge' => 'Badge, Alert, Card Highlight',
                'desc' => 'Used for status indicators, badges, and gentle highlights to prevent visual dominance.',
                'code_title' => 'Soft Tinted Variant Pattern',
            ],
            'opacity' => [
                'title' => 'Standard Opacity Modifier Rules',
                'columns' => [
                    'modifier' => 'Modifier',
                    'usage' => 'Usage',
                    'example' => 'Example Class',
                ],
                'items' => [
                    ['/90', 'hover:bg-primary/90', 'Hover state for solid buttons'],
                    ['/80', 'hover:bg-secondary/80', 'Hover state for secondary/muted controls'],
                    ['/15', 'bg-success/15', 'Background for soft badge and alert surfaces'],
                    ['/20', 'border-success/20', 'Border for soft badge and alert surfaces'],
                    ['/10', 'hover:bg-foreground/10', 'Hover overlay for ghost and icon buttons'],
                    ['/25–35', 'color-mix(in srgb, var(--primary) 25%, transparent)', 'Focus ring derived dynamically via `color-mix()`'],
                    ['/50', 'disabled:opacity-50', 'Disabled control opacity'],
                    ['/70', 'text-muted-foreground/70', 'Secondary text and subtle captions'],
                ],
            ],
        ],

        'components' => [
            'title' => 'Per-Component Color Formulas',
            'desc' => 'Reference table of color patterns for every component. All components use PHP `match($variant)` to generate clean Tailwind classes.',
            'button' => [
                'title' => 'Button',
                'columns' => [
                    'variant' => 'Variant',
                    'formula' => 'Color Formula',
                    'hover' => 'Hover & State',
                ],
            ],
            'badge' => [
                'title' => 'Badge',
                'formula_label' => 'Badge Formula (Soft/Tinted — distinct from Button):',
                'code_title' => 'resources/views/vibe/badge/index.blade.php',
                'note' => 'Badges use a <strong>soft tinted</strong> pattern (`/15` background opacity + direct text color) rather than solid backgrounds like Buttons.',
            ],
            'switch' => [
                'title' => 'Switch',
                'formula_label' => 'Switch Track Formula (Checked State):',
                'code_title' => 'resources/views/vibe/switch/index.blade.php',
                'note' => 'Switch uses a <strong>SOLID pattern</strong> on active tracks, with thumb using `bg-white` / `dark:bg-zinc-200` (`dark:peer-checked:bg-primary-foreground`) for maximum contrast.',
            ],
            'range' => [
                'title' => 'Range Slider',
                'formula_label' => 'Range Formula (CSS Custom Property via PHP match()):',
                'code_title' => 'resources/views/vibe/range/index.blade.php',
            ],
            'form_group' => [
                'title' => 'Input, Textarea, Select, Date-Time',
                'badge' => 'Form Group',
                'labels' => [
                    'default' => 'Default',
                    'default_placeholder' => 'Normal value',
                    'error' => 'Error State',
                    'error_placeholder' => 'Invalid value',
                    'error_msg' => 'This field is required.',
                    'info' => 'Info State',
                    'info_placeholder' => 'Value with helper hint',
                    'info_msg' => 'Format: dd/mm/yyyy',
                    'readonly' => 'Readonly',
                    'readonly_val' => 'Cannot be modified',
                ],
                'formula_label' => 'Form Group Formula (state-based, no color variant prop):',
                'code_title' => 'resources/views/vibe/input/index.blade.php',
                'note' => 'Form components <strong>do not have a semantic color `variant` prop</strong>. Semantic error colors switch solely based on validation/input state (`normal`, `error`, `disabled`, `readonly`).',
            ],
            'dropdown' => [
                'title' => 'Dropdown',
                'formula_label' => 'Dropdown Item Color Formula:',
                'code_title' => 'resources/views/vibe/dropdown/item.blade.php',
                'note' => 'Dropdown items use neutral `hover:bg-muted` by default, while `destructive` / `danger` items use `text-destructive` + `hover:bg-destructive/10`.',
            ],
            'modal_sheet' => [
                'title' => 'Modal & Sheet',
                'formula_label' => 'Modal & Sheet Formula:',
                'code_title' => 'resources/views/vibe/modal/index.blade.php',
            ],
        ],

        'color_mix' => [
            'title' => 'Formula color-mix() — Focus Ring & Hover Glow',
            'desc' => 'CSS `color-mix(in srgb, ...)` is used to generate semi-transparent shades from solid tokens — ideal for focus rings and glowing active states.',
            'columns' => [
                'formula' => 'Formula',
                'usage' => 'Usage',
                'where' => 'Used In',
            ],
            'items' => [
                ['color-mix(in srgb, var(--primary) 25%, transparent)', 'Button :active ring, Input focus', 'Soft focus ring for buttons and inputs'],
                ['color-mix(in srgb, var(--range-active-color) 25%, transparent)', 'Range Slider :active state', 'Active ring around the slider thumb'],
                ['color-mix(in srgb, var(--ring) 35%, transparent)', 'Range Slider :focus-visible', 'Main focus-visible keyboard indicator'],
                ['color-mix(in srgb, var(--primary-foreground) 35%, transparent)', 'NProgress bar ::after', 'Progress bar shimmer beam highlight'],
            ],
            'faq_title' => 'Why color-mix() instead of Tailwind opacity modifiers?',
            'faq_desc' => 'Tailwind opacity modifiers (`bg-primary/25`) work cleanly on utility classes, whereas custom CSS rules for `box-shadow`, `backdrop`, and dynamic properties (`--range-active-color`) use `color-mix()` so transparency stays bound to live theme tokens across all modern browsers.',
        ],

        'dark_mode' => [
            'title' => 'Dark Mode Rules',
            'desc' => 'Because all component colors rely on CSS tokens (rather than raw hex values), dark mode functions automatically by updating CSS variables on the `.dark` root — without writing `dark:` classes per component.',
            'correct_title' => 'Recommended Pattern',
            'correct_code_title' => 'Semantic Token Usage',
            'correct_desc' => 'These tokens automatically adapt when switching themes.',
            'avoid_title' => 'Patterns to Avoid',
            'avoid_code_title' => 'Hardcoded Palette Shades',
            'avoid_desc' => 'Literal color values cannot adapt to theme changes.',
            'exceptions_title' => 'Permitted Exceptions',
            'exceptions' => [
                '`bg-black/50` / `backdrop:bg-black/60` color for modal overlay backdrops (an absolute dark overlay desired in both themes).',
                'Chart colors (`--chart-1` through `--chart-5`) which may differ between light and dark themes.',
            ],
        ],

        'guidelines' => [
            'title' => 'Variant Selection Guide',
            'desc' => 'Use this table as a quick reference for choosing the semantically appropriate variant in any UI context.',
            'columns' => [
                'context' => 'Context / Scenario',
                'variant' => 'Recommended Variant',
                'note' => 'Notes',
            ],
            'items' => [
                ['Primary action (Submit, Save, Confirm)', 'primary', 'Always use `primary` for the most critical CTA on the page'],
                ['Secondary action (Cancel, Back, Reset)', 'secondary', 'Always use `secondary` for supporting or functional actions (avoid `outline` on functional buttons)'],
                ['Delete / Destructive / Irreversible', 'destructive', 'Use `destructive` (or alias `danger`) for permanent actions that cannot be undone'],
                ['Success / Done / Active / Saved', 'success', 'Payment confirmation, active status badge, optimal slider range'],
                ['Warning / Threshold / Almost full', 'warning', 'Usage quota alert, soft validation, important settings warning'],
                ['Information / Guide / System notice', 'info', 'Informational alerts, info badges, system parameter ranges'],
                ['Ghost action / inline in card or list', 'ghost', 'Inline edit buttons, icon actions, context menus'],
                ['Card surface / panel / container action', 'surface', 'Buttons matching the card surface for low-priority actions'],
            ],
        ],
    ],
];
