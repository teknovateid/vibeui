<?php

return [
    'title' => 'Image',
    'badge' => 'Component',
    'group' => 'Media & Display',
    'description' => 'Semantic `<figure>` + `<img>` media suite with CLS-preventing shimmer skeleton, LCP `<link rel="preload">` optimization, SVG/initials fallbacks, aspect-ratio isolation, zoom lightbox (`<vibe:image.lightbox>`), and gallery groups.',

    'hero_preview' => [
        'title' => 'Image Showcase',
        'alt' => 'Alpine forest lake sunrise',
        'caption' => 'Click the image to launch the interactive lightbox with zoom, pan, and download.',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Included by default with Vibe UI; publish all editable Image templates anytime:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Pass `src` and `alt` to `<vibe:image>`. Add utility aspect classes via `class="aspect-video"` without compressing optional `caption` text.',
        'blade_title' => 'resources/views/example.blade.php',
        'alt' => 'Scenic landscape view',
    ],

    'basic_usage' => [
        'title' => 'Basic Rendering & Shimmer Skeleton',
        'desc' => 'Wraps media in a semantic `<figure>` with smooth opacity fade-in and an animated `skeleton` placeholder enabled by default (`:skeleton="false"` disables it).',
        'preview_title' => 'Responsive Image with Active Shimmer Skeleton',
        'alt_text' => 'Misty mountain skyline panorama',
    ],

    'priority' => [
        'title' => 'LCP High-Priority Loading (`priority`)',
        'desc' => 'Add `:priority="true"` strictly for above-the-fold hero imagery to set `fetchpriority="high"`, eager loading, and inject `<link rel="preload" as="image">` into document `<head>`.',
        'preview_title' => 'Hero Banner with Automated Head Preload',
        'alt_text' => 'High-productivity developer studio',
        'caption' => 'Preloaded hero asset with eager fetchpriority="high".',
    ],

    'fallback' => [
        'title' => 'Error Resilience & Fallbacks (`fallback`, `initials`, `name`)',
        'desc' => 'Broken URLs recover automatically using built-in SVG placeholders, custom `fallback` replacement URLs, `initials`, or auto-derived `name` initials.',
        'preview_title' => 'Placeholder SVG, Initials & Custom Replacement Fallbacks',
        'broken_label' => 'Built-in SVG Placeholder',
        'initials_label' => 'Custom Initials Fallback',
        'name_label' => 'Derived from Name Prop',
        'fallback_label' => 'Alternative Fallback URL',
        'broken_alt' => 'Missing product media',
        'custom_url_alt' => 'Abstract replacement artwork',
    ],

    'lightbox' => [
        'title' => 'Zoom Lightbox & Gallery (`zoom`, `previewSrc`, `<vibe:image.gallery>`)',
        'desc' => 'Enable `zoom` (or `preview`) for interactive 300% zoom, pan, download, and Escape dismissal; pair `previewSrc` for HD zoom previews or wrap slides inside `<vibe:image.gallery>`.',
        'preview_title' => 'Zoomable Previews & Linked Lightbox Gallery',
        'single_label' => 'Zoomable Image (zoom)',
        'hd_label' => 'Thumbnail + High-Res previewSrc',
        'standalone_label' => 'Standalone Modal (standalone)',
        'room_1' => 'Living Room Interior',
        'room_2' => 'Scandinavian Bedroom',
        'room_3' => 'Kitchen & Dining Hall',
        'room_4' => 'Garden Terrace Balcony',
    ],

    'aspect_ratios' => [
        'title' => 'Aspect Ratios & Captions',
        'desc' => 'Supply Tailwind `aspect-*` utilities directly on `class`; aspect bounds stay isolated around media so `caption` props or `$slot` markup render naturally inside `<figcaption>`.',
        'preview_title' => 'Aspect-Ratio Grid & Rich Figcaption Slot',
        'ratio_16_9' => '16:9 (`aspect-video`)',
        'ratio_1_1' => '1:1 (`aspect-square`)',
        'ratio_4_3' => '4:3 (`aspect-4/3`)',
        'ratio_21_9' => '21:9 (`aspect-[21/9]`)',
        'caption_text' => 'Team release milestone celebration.',
        'slot_title' => 'Design System Media Kit',
        'slot_tag' => 'High Resolution',
    ],

    'styling' => [
        'title' => 'Object Fit & Hover Filters (`imgClass`)',
        'desc' => 'Pass internal `<img>` utility classes via `imgClass` (`object-contain`, `hover:scale-105`, `grayscale hover:grayscale-0`) without disturbing wrapper geometry.',
        'preview_title' => 'Custom Inner Image Styling',
        'cover_label' => 'Object Cover (Default)',
        'contain_label' => 'Object Contain (Contained Frame)',
        'zoom_label' => 'Smooth Hover Scale',
        'filter_label' => 'Grayscale Reveal on Hover',
    ],

    'compositions' => [
        'title' => 'Card & Article Compositions',
        'desc' => 'Combine `<vibe:image>` cleanly with `<vibe:card>`, `<vibe:badge>`, and `<vibe:button>` for edge-to-edge editorial layouts.',
        'preview_title' => 'Editorial Card & Profile Card Layouts',
        'blog_card_category' => 'Engineering',
        'blog_card_date' => 'Oct 26, 2026',
        'blog_card_title' => 'Zero-CLS Media Workflows in Blade',
        'blog_card_desc' => 'Optimize LCP preload headers, shimmer skeletons, and lightbox modals seamlessly.',
        'blog_card_btn' => 'Read More',
        'profile_card_name' => 'Dr. Jessica Melinda',
        'profile_card_role' => 'Principal Product Designer',
        'profile_card_btn' => 'View Profile',
    ],

    'api' => [
        'title' => 'API Reference',
        'desc' => 'Props and slots verified directly from `resources/views/vibe/image/*.blade.php`.',
        'main_title' => '<vibe:image> Props',
        'gallery_title' => '<vibe:image.gallery> Props',
        'slots_title' => 'Slots Reference',
        'main_props' => [
            ['src', 'string | null', 'null', 'Primary media URL (`initials` or SVG placeholder renders automatically when absent or broken).'],
            ['alt', 'string', "''", 'Accessible image description (`defaults` to stripped `name` when omitted).'],
            ['name', 'string | null', 'null', 'Full name used to compute two-letter fallback initials when image fails or `src` is empty.'],
            ['initials', 'string | null', 'null', 'Explicit uppercase fallback initials rendered inside fallback card.'],
            ['fallback', 'string | bool', "`asset('vibe/images/not-found.png')`", "Fallback URL, `'placeholder'` (SVG), `'initials'`, or `false`/`'none'`."],
            ['lazy', 'bool', 'true', 'Applies native `loading="lazy"` (`priority="true"` overrides to eager).'],
            ['priority', 'bool', 'false', 'Marks hero media for `fetchpriority="high"` and injects `<link rel="preload" as="image">`.'],
            ['skeleton', 'bool', 'true', 'Displays animated shimmer placeholder while image bytes download.'],
            ['caption', 'string | null', 'null', 'Semantic `<figcaption>` text rendered beneath the media frame.'],
            ['zoom', 'bool', 'false', 'Enables click-to-open interactive `<vibe:image.lightbox>` detail viewer.'],
            ['preview', 'bool', 'false', 'Alias for `zoom` activating the lightbox detail viewer.'],
            ['previewSrc', 'string | null', 'null', 'Optional high-resolution image URL opened inside the lightbox modal.'],
            ['group', 'string | null', "'default'", 'Lightbox gallery group key linking Prev/Next arrow traversal across related images.'],
            ['standalone', 'bool', 'false', 'Forces single-image lightbox modal isolated from shared groups.'],
            ['zoomIcon', 'bool', 'true', 'Displays subtle hover zoom lens indicator on zoomable thumbnails.'],
            ['initialsClass', 'string | null', 'null', 'Extra CSS classes merged onto the fallback initials label.'],
            ['imgClass', 'string', "'w-full h-full object-cover'", 'Tailwind utility classes forwarded directly to the inner `<img>` element.'],
        ],
        'gallery_props' => [
            ['group', 'string', "'default'", 'Shared gallery group key provided via `@aware` to descendant `<vibe:image>` elements.'],
        ],
        'slots' => [
            ['default ($slot)', 'Rich caption HTML or Blade markup rendered inside the semantic `<figcaption>` beneath the image.'],
        ],
    ],
];
