<?php

return [
    'button' => [
        'title' => 'Button',
        'description' => 'Versatile action button supporting 15 visual variants, 17 sizes (including square icon targets), loading lockouts, keyframed animations, Inertia anchor wrappers, and ButtonGroup.',
        'sections' => [
            'overview' => ['title' => 'Overview & Core Interactions', 'desc' => 'Combine primary CTAs, Tailwind rounded-full pills, loading spinners, disabled buttons, and attached ButtonGroup toggles.'],
            'variants' => ['title' => 'Semantic Visual Variants', 'desc' => 'All 14 expressive styling treatments (reserve variant="secondary" for supporting actions outside showcases).'],
            'sizes' => ['title' => 'Size Scale & Square Icon Presets', 'desc' => 'Scale smoothly across xs–xl text sizes alongside dedicated square icon-xs through icon-2xl buttons.'],
            'animations' => ['title' => 'Micro-Animations (Pulse, Pop, Shake, Wobble)', 'desc' => 'Draw measured attention via keyframed animation tokens or the boolean pulse shorthand.'],
            'links' => ['title' => 'Anchor Links, renderAnchor & Loading Locks', 'desc' => 'Render native hyperlinks automatically when href is set or delegate SPA visits to Inertia <Link> via renderAnchor.'],
            'group' => ['title' => 'Horizontal, Attached & Vertical ButtonGroup', 'desc' => 'Merge adjacent actions into cohesive attached segmented strips or vertical toolbars.'],
        ],
        'propGroups' => [
            'group' => ['title' => 'ButtonGroup Props', 'desc' => 'Container orchestrating horizontal, attached, or vertical multi-button toolbars.'],
        ],
    ],
    'badge' => [
        'title' => 'Badge',
        'description' => 'Compact status indicator supporting 10 semantic variants, pulsing live dots, monospaced affixes, interactive dismiss triggers, and anchor links.',
        'sections' => [
            'overview' => ['title' => 'Overview & Interactive Dismiss', 'desc' => 'Display live deployment dots, prefixed version tags, and interactive filter removal chips.'],
            'variants' => ['title' => 'Semantic Variants', 'desc' => 'Solid, outlined, ghost, secondary, and soft translucent status palettes.'],
            'sizes' => ['title' => 'Size Scale (xs – xl)', 'desc' => 'Proportional pill heights and text scales across dense tables or headers.'],
            'indicators' => ['title' => 'Status Dots & Pulse Animations', 'desc' => 'Combine dot and dotPulse for real-time worker streams or warning alerts.'],
            'affixes' => ['title' => 'Prefixes, Suffixes & Clickable Links', 'desc' => 'Affix monospace metadata (units/versions) or convert any badge into a hyperlink with href.'],
            'dismiss' => ['title' => 'Interactive Dismissible Tag List', 'desc' => 'Provide onDismiss callbacks to let users remove filter chips cleanly.'],
        ],
    ],
    'avatar' => [
        'title' => 'Avatar',
        'description' => 'Profile identity circle or square falling back smoothly to deterministic initials and color hashes with presence indicator dots and AvatarGroup stacks.',
        'sections' => [
            'overview' => ['title' => 'Overview & Group Stacks', 'desc' => 'Pair individual status-badged profile photos or initials with overlapping team AvatarGroup stacks.'],
            'variants' => ['title' => 'Deterministic Hash & Semantic Colors', 'desc' => 'Assign consistent background colors automatically via name hash or explicit semantic color props.'],
            'sizes' => ['title' => 'Size Scale (xs – 2xl)', 'desc' => 'Scales smoothly from 24px inline list thumbnails to 80px profile header portraits.'],
            'shapes' => ['title' => 'Circle vs Square & Live Fallback', 'desc' => 'Choose circle or rounded-xl square geometry paired with online/busy/away/offline indicators and automatic error fallback.'],
            'group' => ['title' => 'Stacked AvatarGroup & Overflow Counter', 'desc' => 'Overlap team avatars tightly and summarize overflowing members inside an automatic +N ring tile.'],
        ],
        'propGroups' => [
            'group' => ['title' => 'AvatarGroup Props', 'desc' => 'Container managing overlapping ring offsets, shared size inheritance, and max count clipping.'],
        ],
    ],
    'swipe' => [
        'title' => 'Swipe Confirm',
        'description' => 'Deliberate slide-to-confirm safety track preventing accidental high-risk actions with threshold commitment, keyboard access, and async promises.',
        'sections' => [
            'overview' => ['title' => 'Overview & Release Lock', 'desc' => 'Smooth drag/pointer slide gesture committing cleanly once dragged past threshold.'],
            'variants' => ['title' => 'Semantic Track Variants', 'desc' => 'Style critical danger confirmations, deploys, or approvals using Vibe status colors.'],
            'sizes' => ['title' => 'Track Size Scale (xs – xl)', 'desc' => 'Compact inline confirmations up to prominent mobile lock sliders.'],
            'async' => ['title' => 'Async Promises, AutoReset & Disabled Lock', 'desc' => 'Hold loading spinner while awaiting promise handlers and optionally auto-reset back to idle.'],
        ],
    ],
    'clipboard' => [
        'title' => 'Clipboard',
        'description' => 'One-click clipboard copy utility supporting inline buttons, boxed/code fields, bullet masking for confidential tokens, and directional confirmation bubbles.',
        'sections' => [
            'overview' => ['title' => 'Overview & Code Box Copy', 'desc' => 'Accessible navigator.clipboard wrapper with automatic legacy execCommand fallback.'],
            'variants' => ['title' => 'Visual Variants', 'desc' => 'Adapt cleanly from secondary buttons inside headers to bordered terminal code boxes.'],
            'sizes' => ['title' => 'Size Scale (xs – xl)', 'desc' => 'Consistent height and button trigger scale from xs to xl.'],
            'modes' => ['title' => 'Inline Buttons, Masked Secrets & Code Prefixes', 'desc' => 'Conceal sensitive API tokens visually with masked={true} while copying real values silently.'],
            'bubbles' => ['title' => 'Confirmation Bubble Directions', 'desc' => 'Configure top, bottom, left, or right floating copy feedback pills.'],
        ],
    ],
    'card' => [
        'title' => 'Card',
        'description' => 'Modular elevated surface primitive composed with CardHeader, CardTitle, CardDescription, CardContent, CardFooter, and inline CardAlert banners.',
        'sections' => [
            'overview' => ['title' => 'Overview & Anatomy Slots', 'desc' => 'Structure content cleanly across header dividers, readable descriptions, body content, and action footers.'],
            'variants' => ['title' => 'Card Surface Variants', 'desc' => 'Dedicated interactive previews for default, outline, muted, flat, elevated, ghost, and container cards.'],
            'sizes' => ['title' => 'Flexible Spacing & Padding Scale', 'desc' => 'Tune card spacing density effortlessly via Tailwind utility classes merged with cn().'],
            'alerts' => ['title' => 'Inline CardAlert Appearances', 'desc' => 'Embed subtle, accent-left, outlined, or solid dismissible alert banners directly inside card bodies.'],
            'composition' => ['title' => 'Full Cluster Status Card Composition', 'desc' => 'Combine status badges, CardAlert hints, metrics, and secondary/primary footer actions together.'],
        ],
        'propGroups' => [
            'subcomponents' => ['title' => 'Structural Subcomponents', 'desc' => 'Composable layout slots building cohesive Card panels.'],
            'alert' => ['title' => 'CardAlert Props', 'desc' => 'Inline contextual banner tailored specifically for card interiors.'],
        ],
    ],
    'separator' => [
        'title' => 'Separator',
        'description' => 'Accessible horizontal and vertical structural rules with optional centered inline text dividers.',
        'sections' => [
            'overview' => ['title' => 'Horizontal, Labelled & Vertical Separators', 'desc' => 'Render clean 1px hairlines, centered badge dividers, or crisp vertical toolbar spacers.'],
            'context' => ['title' => 'Contextual Auth & Navigation Usage', 'desc' => 'Separate SSO providers from forms and space footer navigation links evenly.'],
        ],
    ],
    'header' => [
        'title' => 'Header',
        'description' => 'Responsive navigation top bar with backdrop-blur glass, bordered card, primary brand, transparent, and sticky surface modes.',
        'sections' => [
            'overview' => ['title' => 'Overview & Brand Slots', 'desc' => 'Align brand logos cleanly on the left with trailing action controls on the right.'],
            'variants' => ['title' => 'Header Visual Variants', 'desc' => 'Dedicated interactive previews for default, glass, bordered, transparent, and primary headers.'],
            'sizes' => ['title' => 'Height Scale (sm – lg)', 'desc' => 'Switch effortlessly between 48px compact bars and 64px spacious top headers.'],
            'sticky' => ['title' => 'Sticky Glass Backdrop Scrolling', 'desc' => 'Scroll inside the preview frame to verify sticky backdrop translucency above surface copy.'],
        ],
    ],
    'nav' => [
        'title' => 'Nav',
        'description' => 'Context-synchronized sidebar navigation tree supporting compact/relaxed density, edge indicators, collapsible NavGroup accordions, and Inertia renderLink.',
        'sections' => [
            'overview' => ['title' => 'Overview & Hierarchical Groups', 'desc' => 'Combine uppercase NavLabel headers, active links, and expandable nested folders.'],
            'variants' => ['title' => 'Active Item Style Variants', 'desc' => 'Dedicated previews for sidebar, primary, subtle, and left-border line indicators.'],
            'density' => ['title' => 'Spacing Density & Indicator Bars', 'desc' => 'Switch between compact administrative trees and relaxed reader sidebars with edge indicators.'],
            'groups' => ['title' => 'Collapsible Accordions, Badges & Inertia Links', 'desc' => 'Mix defaultOpen accordions, trailing status badges, and @inertiajs/react renderLink overrides.'],
        ],
        'propGroups' => [
            'subcomponents' => ['title' => 'NavGroup, NavItem & NavLabel API', 'desc' => 'Composable navigation tree primitives reading parent Nav context automatically.'],
        ],
    ],
    'breadcrumb' => [
        'title' => 'Breadcrumb',
        'description' => 'Semantic ARIA trail hierarchy supporting custom separator glyphs, middle-segment ellipsis collapse, and configurable Home link visibility.',
        'sections' => [
            'overview' => ['title' => 'Overview & Semantic Trail', 'desc' => 'Announce current page leaves accurately via aria-current="page" inside structured breadcrumbs.'],
            'variants' => ['title' => 'Separator Glyph Variants', 'desc' => 'Dedicated interactive previews for chevron, slash, arrow, and dot trail separators.'],
            'collapse' => ['title' => 'Auto Ellipsis Collapse & showHome={false}', 'desc' => 'Trim deep multi-level navigation paths cleanly with maxItems or hide leading Home anchors.'],
        ],
        'propGroups' => [
            'item' => ['title' => 'BreadcrumbItemData Contract', 'desc' => 'Data object properties passed inside the items prop array.'],
        ],
    ],
    'grid' => [
        'title' => 'Grid',
        'description' => 'Responsive 12-column Tailwind Grid container and asymmetric GridItem colSpan card wrapper for dashboards and Bento layouts.',
        'sections' => [
            'overview' => ['title' => '3-Column Responsive Overview', 'desc' => 'Collapses cleanly on small viewports while maintaining even multi-column gutters on desktop.'],
            'columns' => ['title' => '4-Column & Compact Gap Tracks', 'desc' => 'Switch grid column counts (`1` through `12`) and uniform gaps cleanly via props.'],
            'bento' => ['title' => 'Asymmetric 12-Col Bento Layouts', 'desc' => 'Combine cols={12} with GridItem colSpan={8} and colSpan={4} to structure workspace cockpits.'],
        ],
        'propGroups' => [
            'item' => ['title' => 'GridItem Props', 'desc' => 'Card wrapper cell supporting responsive asymmetric column spanning.'],
        ],
    ],
    'grid-list' => [
        'title' => 'Grid List',
        'description' => 'Collection showcase header paired with an interactive Grid / List view switcher, count badge, and action slots.',
        'sections' => [
            'overview' => ['title' => 'Overview & Live Grid/List Toggle', 'desc' => 'Let users toggle seamlessly between card grids and stacked vertical lists with zero wiring.'],
            'custom' => ['title' => 'Default List Orientation & Header Actions', 'desc' => 'Start in list layout by default and pair secondary export toolbar buttons alongside the toggle.'],
        ],
    ],
    'skeleton' => [
        'title' => 'Skeleton',
        'description' => 'Content placeholder shimmers matching Vibe UI headings, multi-line copy, avatars, rectangular canvases, cards, and buttons.',
        'sections' => [
            'overview' => ['title' => 'Multi-line Copy & Card Placeholders', 'desc' => 'Combine trimmed text lines with card placeholders during SSR hydration or partial reloads.'],
            'variants' => ['title' => 'Preset Geometric Shapes', 'desc' => 'Available in text, avatar, circle, button, rect, and card proportions.'],
            'toggle' => ['title' => 'Interactive Loading-to-Content Transition', 'desc' => 'Simulate transitioning smoothly between animated and static Skeleton blocks into real loaded Cards.'],
        ],
    ],
    'empty' => [
        'title' => 'Empty State',
        'description' => 'Structured empty-collection notice pairing clear iconography, descriptive messaging, and actionable CTAs across 4 container styles.',
        'sections' => [
            'overview' => ['title' => 'Overview & Action CTA', 'desc' => 'Guide users cleanly when search results, tables, or onboarding panels contain zero items.'],
            'variants' => ['title' => 'Empty Container Variants', 'desc' => 'Dedicated interactive previews for default, card, dashed, and compact containers.'],
            'sizes' => ['title' => 'Spacing Size Scale (sm – lg)', 'desc' => 'Scale vertical whitespace and icon badge dimensions proportionally from table rows to full pages.'],
            'custom' => ['title' => 'Custom SVG Icon & Dual Actions', 'desc' => 'Embed custom SVG illustrations alongside secondary and primary call-to-action pairs.'],
        ],
    ],
];
