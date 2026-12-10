<?php

return [
    'title' => 'QR Code',
    'badge' => 'Component',
    'group' => 'Display',
    'description' => 'A self-contained ISO/IEC 18004 vector QR Code renderer (`<vibe:display.qrcode>`). Generates razor-sharp SVG matrices scannable by mobile cameras and authenticator apps with zero external dependencies.',

    // Hero Preview
    'hero_preview' => [
        'title' => 'QR Code Showcase',
        'label' => 'Scan to open Vibe UI',
    ],

    // Installation
    'installation' => [
        'title' => 'Installation',
        'desc' => 'Included automatically when installing Vibe UI; publish the editable Display Blade templates and standalone QR engine into your app whenever needed:',
        'cli_title' => 'Terminal',
    ],

    // Usage
    'usage' => [
        'title' => 'Usage',
        'desc' => 'Render `<vibe:display.qrcode>` with any text, URL, or URI payload via `value`. Defaults to `size="180"`, `level="M"`, and `margin="2"`.',
        'blade_title' => 'resources/views/example.blade.php',
    ],

    // Example 1: Size & Error Correction
    'sizes' => [
        'title' => 'Size & Error Correction',
        'desc' => 'Adjust pixel dimensions with `size` and choose Reed-Solomon error tolerance with `level` (`L`, `M`, `Q`, or `H`).',
        'preview_title' => 'Sizes & Error Correction Levels',
        'compact_label' => '120px · Level L',
        'standard_label' => '160px · Level M',
        'high_label' => '200px · Level H',
    ],

    // Example 2: 2FA / TOTP Format
    'totp' => [
        'title' => 'Two-Factor Authentication (2FA / TOTP)',
        'desc' => 'For authenticator apps such as Google Authenticator, Authy, or 1Password, format the `value` payload using the `otpauth://totp/` URI scheme and `level="M"` or higher.',
        'preview_title' => '2FA Authenticator URI Format',
        'scan_label' => 'Scan with Google Authenticator',
    ],

    // Example 3: Export Actions (Download & Copy)
    'actions' => [
        'title' => 'Download & Copy Actions',
        'desc' => 'Enable `:downloadable="true"` for built-in PNG and SVG export buttons, and `:copyable="true"` to copy the raw payload text to the clipboard.',
        'preview_title' => 'QR Code with Action Toolbar',
        'label' => 'Teknovate Digital Solutions',
    ],

    // Example 4: Brand Colors & Quiet Margin
    'colors' => [
        'title' => 'Colors & Quiet Margin',
        'desc' => 'Customize module fill (`color`), backdrop fill (`background`, including `transparent`), and quiet-zone module padding (`margin`) to match your brand palette.',
        'preview_title' => 'Custom Brand Palette & Margin',
        'indigo_label' => 'Indigo Brand · margin="3"',
        'slate_label' => 'Slate Contrast · margin="4"',
    ],

    // Example 5: Interactive Playground
    'playground' => [
        'title' => 'Interactive Generator',
        'desc' => 'Edit the text payload, pixel size, or error correction level below using reactive Alpine bindings (`x-bind:value`, `x-bind:size`, `x-bind:level`).',
        'preview_title' => 'Live Reactive QR Playground',
        'scan_label' => 'Scan with smartphone camera',
        'input_label' => 'Text Content / Target URL',
        'input_placeholder' => 'Enter URL or text payload...',
        'size_label' => 'Dimensions (Size Px)',
        'level_label' => 'Error Correction',
        'sizes' => [
            '140' => '140 px (Small)',
            '180' => '180 px (Standard)',
            '220' => '220 px (Large)',
        ],
        'levels' => [
            'L' => 'L — Low (~7%)',
            'M' => 'M — Medium (~15%)',
            'Q' => 'Q — Quartile (~25%)',
            'H' => 'H — High (~30%)',
        ],
        'info_title' => 'Direct SVG Rendering',
        'info_desc' => 'Every module uses crisp vector SVG geometry without canvas pixelation, ready for high-DPI displays, SVG/PNG downloads, or print output.',
    ],

    // API Reference
    'api' => [
        'title' => 'API Reference',
        'desc' => 'Complete reference for `<vibe:display.qrcode>` Blade props, `window.VibeQrCode` JavaScript helpers, and lifecycle events.',
        'main_title' => '<vibe:display.qrcode> Props',
        'main_props' => [
            ['value', 'string', "''", 'Text payload, URL, or URI scheme encoded into the QR matrix. Supports reactive `x-bind:value` or DOM `.value`.'],
            ['size', 'int | string', '180', 'Rendered square width and height of the SVG QR code in pixels. Supports reactive `x-bind:size`.'],
            ['level', "'L' | 'M' | 'Q' | 'H'", "'M'", "ISO/IEC 18004 error tolerance level: `'L'` (~7%), `'M'` (~15%), `'Q'` (~25%), or `'H'` (~30%). Supports reactive `x-bind:level`."],
            ['color', 'string', "'#000000'", 'Foreground fill color for dark QR modules (hex or CSS color).'],
            ['background', 'string', "'#ffffff'", "Background fill color behind modules (hex, CSS color, or `'transparent'`)."],
            ['margin', 'int | string', '2', 'Thickness of the outer quiet zone border measured in QR modules.'],
            ['downloadable', 'bool', 'false', 'Renders PNG and SVG export buttons in the action bar below the QR code.'],
            ['copyable', 'bool', 'false', 'Displays a copy button in the action bar to copy `value` to the clipboard.'],
            ['label', 'string | null', 'null', 'Short caption rendered directly underneath the QR code matrix.'],
            ['id', 'string | null', 'null', 'Optional DOM ID for the outer wrapper element (auto-generates `vibe-qr-*` when omitted).'],
        ],
        'helpers_title' => 'window.VibeQrCode JavaScript Helpers',
        'helpers_headers' => [
            'method' => 'Method',
            'returns' => 'Returns',
            'description' => 'Description',
        ],
        'helpers' => [
            ['VibeQrCode.renderSvg(text, options?)', 'string', 'Generates a crisp vector `<svg>` string using `{ size, level, color, background, margin }`.'],
            ['VibeQrCode.generateMatrix(text, level?)', 'QRCodeModel', 'Builds the underlying ISO/IEC 18004 QR matrix (`getModuleCount()`, `isDark(r, c)`).'],
            ['VibeQrCode.downloadSvg(svgHtml, filename?)', 'void', 'Downloads an SVG markup string as a `.svg` file (defaults to `qrcode.svg`).'],
            ['VibeQrCode.downloadPng(svgHtml, size?, filename?)', 'void', 'Rasterizes the SVG onto an offscreen `<canvas>` and downloads a PNG file (`qrcode.png`).'],
        ],
        'events_title' => 'Events',
        'events' => [
            ['vibe-qrcode-ready', 'none', 'Dispatched on `window` once the standalone `VibeQrCode` engine finishes initializing.'],
        ],
    ],
];
