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
        'desc' => 'Media slides render captions as clean overlays (no background scrim by default; opt in via <code>scrim</code>). Compose standalone text cards with <code>&lt;vibe:slider.caption&gt;</code> or free-form Blade cards, all opening cleanly inside <code>&lt;vibe:image.lightbox&gt;</code>.',
        'preview_title' => 'Rich Text Cards & Mixed Fullscreen Preview',
    ],

    'customization' => [
        'title' => 'Full Button & Indicator Customization',
        'desc' => 'Customize navigation via <code>controlsPosition</code>, slots (<code>header</code>, <code>prev</code>, <code>next</code>, <code>controls</code>, <code>indicators</code>), or composable subcomponents (<code>&lt;vibe:slider.prev&gt;</code>, <code>&lt;vibe:slider.next&gt;</code>, <code>&lt;vibe:slider.indicators&gt;</code>, <code>&lt;vibe:slider.fullscreen&gt;</code>). Default Prev/Next arrows are pill-shaped (<code>rounded-full</code>) and appear cleanly on hover or keyboard focus (pass <code>controls</code> to keep them always visible).',
        'preview_title' => 'Custom Header Controls & Thumbnail Indicators',
        'preview_progress' => 'Progress Bar & Bottom-Between Controls',
        'preview_numbers' => 'Numbered Indicators & Outside Controls',
    ],

    'indicator_positions' => [
        'title' => 'Indicator Positions (Bottom, Top, Left & Right)',
        'desc' => 'Place indicators anywhere via <code>indicatorsPosition</code>: <code>bottom</code> (default), <code>top</code>, <code>left</code>, <code>right</code>, plus inset variants (<code>bottom-inside</code>, <code>top-inside</code>, <code>left-inside</code>, <code>right-inside</code>). Side placements automatically orient pills, bars, progress, numbers, and thumbnails vertically.',
        'preview_top' => 'Indicators Above Slider (indicatorsPosition="top")',
        'preview_left' => 'Indicators on Left Side (indicatorsPosition="left")',
        'preview_right' => 'Indicators on Right Side (indicatorsPosition="right")',
    ],

    'animations' => [
        'title' => 'Animation & Scroll-Driven Variants',
        'desc' => 'Each animation variant is shown independently: stacked single-view transitions (<code>fade</code>, <code>zoom-fade</code>, <code>slide-up</code>, <code>ken-burns</code>) and scroll-driven CSS timeline effects (<code>coverflow</code>, <code>scale</code>, <code>lift</code>), all honoring <code>prefers-reduced-motion</code> with a WAAPI fallback.',
        'preview_stacked' => 'Stacked Effects (Fade, Zoom Fade, Slide Up, Ken Burns)',
        'preview_coverflow' => 'Scroll-Driven Effect: Coverflow (effect="coverflow")',
        'preview_scale' => 'Scroll-Driven Effect: Scale (effect="scale")',
        'preview_lift' => 'Scroll-Driven Effect: Lift (effect="lift")',
    ],

    'video' => [
        'title' => 'Video & Mixed Media Slider',
        'desc' => 'Use <code>video</code> and <code>poster</code> props directly on <code>&lt;vibe:slider.item&gt;</code> (or pass custom <code>&lt;video&gt;</code> elements in <code>&lt;x-slot:media&gt;</code>). Videos autoplay muted and looped with native player controls hidden by default (opt-in via <code>videoControls</code>), respect <code>prefers-reduced-motion</code>, pause inactive slides, and play cleanly inside <code>&lt;vibe:image.lightbox&gt;</code>.',
        'preview_title' => 'Video Carousel with Poster Thumbnails & Fullscreen',
    ],

    'autoslide' => [
        'title' => 'Autoslide & Duration Control',
        'desc' => 'Enable automatic slide advancement with <code>autoplay</code> (<code>true</code> for <code>4000ms</code> or an exact millisecond interval such as <code>:autoplay="3000"</code>), configure pause/play triggers via <code>pauseOnHover</code>, <code>pauseOnFocus</code>, and <code>playButton</code>, and tune CSS transition duration via <code>duration</code> (e.g. <code>:duration="700"</code> or <code>duration="0.8s"</code>).',
        'preview_interval' => 'Autoslide & Interval Duration (autoplay)',
        'preview_transition' => 'Transition Animation Duration (duration)',
        'status_active' => 'Active',
        'status_paused' => 'Paused',
        'status_off' => 'Off',
    ],

    'keyboard_autoplay' => [
        'title' => 'Keyboard Navigation & Vertical Orientation',
        'desc' => 'Add the <code>keyboard</code> attribute to enable arrow-key, <code>Home</code>/<code>End</code>, <code>PageUp</code>/<code>PageDown</code>, <code>Space</code> (autoplay), and <code>F</code> (fullscreen) navigation without hijacking nested inputs or links, and pair with <code>orientation="vertical"</code> when vertical scrolling fits your layout.',
        'preview_title' => 'Vertical Slider with Keyboard Navigation & Loop',
        'keyboard_hint' => 'Focus the slider and press ArrowUp / ArrowDown / Home / End or F for fullscreen.',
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
        'effect' => 'Presentation animation: <code>slide</code>, <code>fade</code>, <code>zoom-fade</code>, <code>slide-up</code>, <code>ken-burns</code>, <code>scale</code>, <code>coverflow</code>, or <code>lift</code>.',
        'duration' => 'Transition / Ken Burns animation duration in ms or CSS time (<code>500</code>, <code>\'0.8s\'</code>) applied via <code>--vibe-slider-duration</code>; also configurable dynamically with <code>setDuration()</code>.',
        'loop' => 'Enable continuous looping (CSS order parking on single-view tracks).',
        'autoplay' => 'Auto-advance interval in ms or <code>true</code> (<code>4000ms</code>); dynamically changeable via <code>setAutoplay(ms)</code>.',
        'pause_behavior' => 'Automatically pauses autoplay while hovering or focusing inside the slider.',
        'play_button' => 'Show Play/Pause toggle control (<code>auto</code> displays it whenever <code>autoplay</code> is active).',
        'keyboard' => 'Opt-in keyboard navigation (Arrows, Home/End, PageUp/Down, Space, F).',
        'fullscreen' => 'Enable centered circular fullscreen trigger on hover/focus per media &amp; unified <code>&lt;vibe:image.lightbox&gt;</code> integration.',
        'fullscreenPosition' => 'Trigger placement: <code>media</code> (default centered hover indicator, omitted when image <code>zoom</code> is active), <code>top-right</code>, <code>top-left</code>, <code>controls</code>, <code>custom</code>, or <code>none</code>.',
        'controls' => 'Prev/Next arrow visibility: <code>hover</code> (default, shown on hover/focus with <code>rounded-full</code>), <code>true</code> (always visible), or <code>false</code>.',
        'controlsPosition' => 'Control placement: <code>inside</code>, <code>outside</code>, <code>top-right</code>, <code>bottom-right</code>, <code>bottom-between</code>.',
        'indicators' => 'Indicator style: <code>dots</code>, <code>pills</code>, <code>bars</code>, <code>numbers</code>, <code>fraction</code>, <code>progress</code>, <code>thumbnails</code>, <code>none</code>.',
        'indicatorsPosition' => 'Indicator placement: <code>bottom</code> (default), <code>bottom-inside</code>, <code>top</code>, <code>top-inside</code>, <code>left</code>, <code>left-inside</code>, <code>right</code>, <code>right-inside</code>.',
        'items' => 'Optional shorthand array of slide descriptors.',
        'item_src' => 'Image URL rendered via <code>&lt;vibe:image&gt;</code>.',
        'item_video' => 'HTML5 video source URL (<code>mp4</code>/<code>webm</code>/<code>ogg</code>) with auto-pause on inactive slides.',
        'item_poster' => 'Poster &amp; thumbnail image URL for a video slide.',
        'item_video_controls' => 'Video playback behavior: autoplays muted & looped with hidden player bar by default (opt in to native controls via <code>videoControls</code>).',
        'item_textPosition' => 'Overlay caption placement over media: <code>overlay-bottom</code> (default), <code>overlay-center</code>, <code>overlay-top</code>, or <code>none</code> (uses <code>card</code> flow automatically when slide has no media).',
        'item_scrim' => 'Optional backdrop scrim behind overlay captions (<code>false</code> by default for transparent borderless overlay text).',
        'item_zoom' => 'Enable click-to-zoom on the slide image via <code>&lt;vibe:image zoom&gt;</code> (uses hover trigger without corner button).',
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
