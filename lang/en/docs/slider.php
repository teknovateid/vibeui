<?php

return [
    'badge' => 'Carousel & Slider',
    'group' => 'UI Components',
    'title' => 'Slider',
    'description' => 'Versatile, accessible slider & carousel supporting responsive multi-column grids, rich text/card overlays, full button & indicator customization, opt-in keyboard navigation, and unified <vibe:image.lightbox> fullscreen.',

    'basic' => [
        'title' => 'Basic Slider & Fullscreen Lightbox',
        'desc' => 'Use <code>&lt;vibe:slider&gt;</code> with <code>&lt;vibe:slider.item&gt;</code>. Image slides leverage <code>&lt;vibe:image&gt;</code> for skeletons and fallback, while <code>fullscreen</code> opens <code>&lt;vibe:image.lightbox&gt;</code> with zoom, pan, download, and index sync.',
        'preview_title' => 'Single Hero Slider with Fullscreen & Keyboard',
    ],

    'columns' => [
        'title' => 'Multi-Column Responsive Slider',
        'desc' => 'Set <code>cols="1 sm:2 lg:3"</code> (or an associative array), <code>gap</code>, <code>peek</code>, and <code>step="page"</code> to adapt column counts smoothly across breakpoints.',
        'preview_title' => '3-Column Responsive Carousel with Peek',
    ],

    'text_cards' => [
        'title' => 'Text, Overlay & Custom Card Slides',
        'desc' => 'Compose slides with <code>textPosition</code> (<code>overlay-bottom</code>, <code>overlay-center</code>, <code>overlay-top</code>, <code>bottom</code>, <code>top</code>, <code>card</code>), <code>&lt;vibe:slider.caption&gt;</code>, or free-form Blade cards. Rich card slides also open cleanly in <code>&lt;vibe:image.lightbox&gt;</code>.',
        'preview_title' => 'Rich Text Cards & Mixed Fullscreen Preview',
    ],

    'customization' => [
        'title' => 'Full Button & Indicator Customization',
        'desc' => 'Customize navigation via <code>controlsPosition</code>, slots (<code>header</code>, <code>prev</code>, <code>next</code>, <code>controls</code>, <code>indicators</code>), or composable subcomponents (<code>&lt;vibe:slider.prev&gt;</code>, <code>&lt;vibe:slider.next&gt;</code>, <code>&lt;vibe:slider.indicators&gt;</code>, <code>&lt;vibe:slider.fullscreen&gt;</code>). Built-in indicator styles include <code>dots</code>, <code>pills</code>, <code>bars</code>, <code>numbers</code>, <code>fraction</code>, <code>progress</code>, and <code>thumbnails</code>.',
        'preview_title' => 'Custom Header Controls & Thumbnail Indicators',
        'preview_indicators' => 'Indicator Variants (Progress & Numbers)',
    ],

    'keyboard_autoplay' => [
        'title' => 'Keyboard Navigation, Loop, Vertical & Autoplay',
        'desc' => 'Add the <code>keyboard</code> attribute to enable arrow-key, <code>Home</code>/<code>End</code>, <code>PageUp</code>/<code>PageDown</code>, <code>Space</code> (autoplay), and <code>F</code> (fullscreen) navigation without hijacking nested inputs or links.',
        'preview_title' => 'Vertical Slider with Keyboard, Autoplay & Loop',
        'keyboard_hint' => 'Focus the slider and press Left/Right/Home/End or F for fullscreen.',
    ],

    'props' => [
        'title' => 'API Reference',
        'desc' => 'Props, subcomponents, slots, and events available on <code>&lt;vibe:slider&gt;</code>.',
        'slider_title' => '&lt;vibe:slider&gt; Props',
        'item_title' => '&lt;vibe:slider.item&gt; Props',
        'sub_title' => 'Subcomponents',
        'slots_title' => 'Slots',
        'events_title' => 'Events',
    ],

    'props_items' => [
        'cols' => 'Columns visible at once: integer, <code>auto</code>, responsive string (<code>1 sm:2 lg:3</code>), or array.',
        'gap' => 'Spacing between slides (<code>none</code>, <code>xs</code>, <code>sm</code>, <code>md</code>, <code>lg</code>, <code>xl</code>, or CSS length).',
        'step' => 'Slides moved per Prev/Next click: integer or <code>page</code> (visible column count).',
        'orientation' => 'Scroll axis: <code>horizontal</code> or <code>vertical</code>.',
        'align' => 'CSS scroll-snap alignment: <code>start</code>, <code>center</code>, or <code>end</code>.',
        'snap' => 'Scroll-snap mode: <code>mandatory</code>, <code>proximity</code>, or <code>none</code>.',
        'peek' => 'Show a partial preview of the next slide (<code>false</code>, <code>true</code>, <code>sm</code>, <code>md</code>, <code>lg</code>).',
        'effect' => 'Presentation effect: <code>slide</code>, <code>scale</code> (scroll-driven), or <code>fade</code>.',
        'loop' => 'Enable continuous looping (CSS order parking on single-view tracks).',
        'autoplay' => 'Auto-advance interval in ms or <code>true</code> (4000ms); pauses on hover/focus.',
        'keyboard' => 'Opt-in keyboard navigation (Arrows, Home/End, PageUp/Down, Space, F).',
        'fullscreen' => 'Enable fullscreen button &amp; unified <code>&lt;vibe:image.lightbox&gt;</code> integration.',
        'controls' => 'Show Prev/Next controls (<code>true</code>, <code>false</code>, or <code>hover</code>).',
        'controlsPosition' => 'Control placement: <code>inside</code>, <code>outside</code>, <code>top-right</code>, <code>bottom-right</code>, <code>bottom-between</code>.',
        'indicators' => 'Indicator style: <code>dots</code>, <code>pills</code>, <code>bars</code>, <code>numbers</code>, <code>fraction</code>, <code>progress</code>, <code>thumbnails</code>, <code>none</code>.',
        'indicatorsPosition' => 'Indicator placement: <code>bottom</code>, <code>bottom-inside</code>, <code>top</code>, <code>top-inside</code>.',
        'items' => 'Optional shorthand array of slide descriptors.',
        'item_src' => 'Image URL rendered via <code>&lt;vibe:image&gt;</code>.',
        'item_textPosition' => 'Caption placement: <code>overlay-bottom</code>, <code>overlay-center</code>, <code>overlay-top</code>, <code>bottom</code>, <code>top</code>, <code>card</code>, <code>none</code>.',
        'item_zoom' => 'Enable click-to-zoom on the slide image via <code>&lt;vibe:image zoom&gt;</code>.',
    ],

    'subcomponents_items' => [
        'item' => 'Individual slide container supporting image props, text props, named slots, or free-form Blade content.',
        'caption' => 'Composable badge/title/description/actions overlay or card caption block.',
        'prev' => 'Customizable Previous slide button wrapping <code>&lt;vibe:button&gt;</code>.',
        'next' => 'Customizable Next slide button wrapping <code>&lt;vibe:button&gt;</code>.',
        'indicators' => 'Customizable indicator bar (<code>dots</code>, <code>pills</code>, <code>bars</code>, <code>numbers</code>, <code>fraction</code>, <code>progress</code>, <code>thumbnails</code>, or custom slot).',
        'fullscreen' => 'Fullscreen trigger button opening <code>&lt;vibe:image.lightbox&gt;</code>.',
    ],

    'slots_items' => [
        'default' => 'Slide items (<code>&lt;vibe:slider.item&gt;</code>) or custom body inside an item.',
        'header' => 'Top header region above the track (ideal for headings &amp; custom controls).',
        'prev_next' => 'Custom Prev/Next button content or replacement triggers.',
        'controls' => 'Completely replace the Prev/Next controls bar.',
        'indicators' => 'Completely replace the indicators bar.',
        'footer' => 'Bottom region below track and indicators.',
    ],

    'events_items' => [
        'slider_change' => 'Dispatched when the active slide settles on a new index.',
    ],
];
