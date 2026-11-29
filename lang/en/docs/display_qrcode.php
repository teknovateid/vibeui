<?php

return [
    'seo_title' => 'Display QR Code Component — Vibe UI',
    'seo_description' => 'Interactive documentation and live generator for <vibe:display.qrcode> producing crisp scannable vector SVGs for TOTP 2FA, links, and cross-device apps.',
    'breadcrumb_display' => 'Display',
    'breadcrumb' => 'QR Code',
    'badge' => 'Display Component',
    'sub_badge' => 'ISO/IEC 18004 + SVG Vector',
    'title' => 'Display QR Code',
    'description' => 'A self-contained ISO/IEC 18004 vector QR Code renderer. Outputs pure SVG graphics razor-sharp at any display density and 100% <em>scannable</em> by phone cameras and authenticator apps (Google Authenticator, Authy, 1Password) with zero third-party API dependencies.',
    'sections' => [
        'playground' => [
            'title' => '1. Interactive QR Code Generator',
            'desc' => 'Type any text or URL below to watch the SVG QR matrix regenerate in real time:',
            'scan_label' => 'Scan with smartphone camera',
            'input_label' => 'Text Content / Target URL',
            'input_placeholder' => 'Enter URL or text payload...',
            'size_label' => 'Dimensions (Size Px)',
            'level_label' => 'Error Correction',
            'info_title' => 'Direct SVG Rendering',
            'info_desc' => 'Every module uses pure SVG geometry without canvas pixelation, ready for retina screens, exports, or high-resolution printing.',
        ],
        'basic' => [
            'title' => '2. Basic Usage',
            'desc' => 'Pass the <code>value</code> string and desired pixel <code>size</code>:',
            'preview_title' => 'Website Link QR Code',
        ],
        'totp' => [
            'title' => '3. Two-Factor Authentication (2FA / TOTP)',
            'desc' => 'For authenticator apps such as Google Authenticator, Authy, or Microsoft Authenticator, format payloads with the <code>otpauth://totp/</code> URI scheme:',
            'preview_title' => '2FA Authenticator URI Format',
            'scan_label' => 'Scan with Google Authenticator',
        ],
        'actions' => [
            'title' => '4. Export Actions (Download & Copy)',
            'desc' => 'Enable <code>downloadable</code> for one-click SVG/PNG export buttons and <code>copyable</code> to copy the raw payload text:',
            'preview_title' => 'QR Code with Action Toolbar',
            'label' => 'Teknovate Digital Solutions',
        ],
        'colors' => [
            'title' => '5. Brand Colors & Quiet Margin',
            'desc' => 'Customize module fill (<code>color</code>) and backdrop fill (<code>background</code>) to match product branding:',
            'preview_title' => 'Custom Brand Palette',
            'label' => 'Indigo Brand Theme',
        ],
        'props' => [
            'title' => '6. Props & Configuration Reference',
            'desc' => 'Available configuration parameters on <code>&lt;vibe:display.qrcode&gt;</code>:',
        ],
    ],
    'props_items' => [
        ['value', 'string', "''", 'Text payload, URL, or URI scheme encoded into the QR matrix.'],
        ['size', 'int|string', '180', 'Rendered width and height of the SVG QR code in pixels.'],
        ['level', 'string', "'M'", "Error tolerance level: <code>'L'</code> (7%), <code>'M'</code> (15%), <code>'Q'</code> (25%), <code>'H'</code> (30%)."],
        ['color', 'string', "'#000000'", 'Foreground fill color for QR modules (hex or CSS color).'],
        ['background', 'string', "'#ffffff'", "Background fill color behind modules (hex, CSS color, or <code>'transparent'</code>)."],
        ['margin', 'int', '2', 'Thickness of the outer border <em>quiet zone</em> measured in modules.'],
        ['downloadable', 'bool', 'false', 'Renders buttons to download vector SVG or raster PNG files.'],
        ['copyable', 'bool', 'false', 'Displays a copy button to copy the encoded string payload.'],
        ['label', 'string|null', 'null', 'Short caption rendered directly underneath the QR code.'],
    ],
];
