<?php

return [
    'title' => 'Struktur Direktori',
    'badge' => 'Dokumentasi',
    'subtitle' => 'Arsitektur & Penataan File',
    'description' => 'Pelajari penataan folder dan arsitektur file Vibe UI dalam proyek Laravel untuk memudahkan kustomisasi komponen Blade, styling Tailwind CSS v4, aset JavaScript, dan lokalisasi multi-bahasa.',

    // Section 1: Overview
    'overview' => [
        'title' => 'Ringkasan Struktur Folder',
        'desc' => 'Setelah menjalankan perintah instalasi `php artisan vibe:install`, file dan aset Vibe UI akan terpasang di lokasi berikut:',
        'tree_title' => 'Struktur Direktori Vibe UI',
        'tree_comments' => [
            'config' => 'Konfigurasi utama Vibe UI (prefix, tema, dll.)',
            'lang_en' => 'File terjemahan komponen (English)',
            'lang_id' => 'File terjemahan komponen (Bahasa Indonesia)',
            'css_app' => 'Entry CSS utama: token warna semantik, radius, & dark mode',
            'css_variant' => 'Custom variant Tailwind CSS v4 (select:, minified:)',
            'css_vibe' => 'Styling inti komponen & utilitas tipografi .vibe-prose',
            'css_highlight' => 'Tema Syntax Highlighter bawaan',
            'css_layouts' => 'CSS terisolasi per layout (sidebar, sidebar-classic, topbar, auth-*)',
            'js_highlight' => 'Helper renderer sintaks Highlight.js',
            'js_theme' => 'Theme manager (Dark / Light mode switcher)',
            'js_shortcut' => 'Engine global VibeShortcut & SHORTCUT_DEFINITIONS (boleh diedit)',
            'js_layouts' => 'Skrip JS khusus tiap layout & helper bersama VibeLayout',
            'views' => 'Seluruh template komponen Blade Vibe UI',
            'routes' => 'File routing modular aplikasi',
        ],
    ],

    // Section 2: Blade Views
    'blade_views' => [
        'title' => '1. Komponen Blade (resources/views/vibe/)',
        'desc' => 'Semua komponen Vibe UI dibangun menggunakan Blade View standar. Setelah di-publish, Anda memiliki kendali 100% untuk memodifikasi struktur HTML, styling Tailwind CSS, atau interaksi Alpine.js langsung dari folder ini.',
        'structure_card' => [
            'title' => 'Struktur Komponen',
            'desc' => 'Tiap komponen memiliki subfolder tersendiri (misal: `vibe/input/`, `vibe/sheet/`). File `index.blade.php` berfungsi sebagai entry point utama komponen.',
        ],
        'props_card' => [
            'title' => 'Konfigurasi Prop Bersih',
            'desc' => 'Seluruh properti dan nilai default dideklarasikan secara ringkas melalui direktif `@props`, termasuk string terjemahan bahasa dinamis bawaan.',
        ],
    ],

    // Section 3: CSS Styling
    'css_styling' => [
        'title' => '2. Styling & Token CSS (resources/css/vibe/)',
        'desc' => 'Folder ini mengelola seluruh token Design System Vibe UI berbasis Tailwind CSS v4:',
        'columns' => [
            'file' => 'File CSS',
            'desc' => 'Fungsi & Kegunaan',
        ],
        'rows' => [
            'app' => 'Stylesheet utama yang diimpor di `resources/css/app.css`: mendefinisikan `--background`, `--primary`, `--radius-*`, dan skema dark mode.',
            'custom_variant' => 'Mendaftarkan custom variant Tailwind CSS v4 (`select:`, `minified:`, `dark:`) untuk status komponen interaktif.',
            'vibe' => 'Styling inti komponen bersama utilitas keterbacaan `.vibe-prose`, `.vibe-lead`, `.vibe-kbd`, dan `.vibe-code-inline`.',
            'highlight' => 'Tema pewarnaan sintaks codeblock bawaan yang otomatis beradaptasi dengan mode terang dan gelap.',
        ],
    ],

    // Section 4: JavaScript Assets
    'js_assets' => [
        'title' => '3. Aset JavaScript (resources/js/vibe/)',
        'desc' => 'Vibe UI mengedepankan performa tinggi tanpa framework JS berat. Skrip pendukung diorganisasi secara modular:',
        'theme_card' => [
            'title' => 'Theme Manager',
            'desc' => 'Mengelola pergantian Dark/Light mode secara instan, menyinkronkan dengan preferensi sistem operasi, dan menyimpan status tema di LocalStorage tanpa FOUC (<em>Flash of Unstyled Content</em>).',
        ],
        'highlight_card' => [
            'title' => 'Syntax Highlighter',
            'desc' => 'Inisialisasi ringan untuk komponen `<vibe:highlight>` dan `<vibe:preview>` dengan fitur copy code dan auto-detect bahasa.',
        ],
        'shortcut_card' => [
            'title' => 'Engine Keyboard Shortcut (Boleh Diedit)',
            'desc' => 'Mengelola pintasan global & CRUD, atribut deklaratif `vibe:shortcut:*`, dan modal <kbd class="vibe-kbd">F1</kbd>. File ini dapat diedit langsung di aplikasi Anda untuk menambah atau menghapus entri `SHORTCUT_DEFINITIONS`.',
        ],
        'motion_card' => [
            'title' => 'Mesin Motion & Fisika Pegas',
            'desc' => 'Menyediakan `VibeMotion` (`$vibe.motion`), 15 preset WAAPI/spring, atribut deklaratif `vibe:motion:*`, progres gulir, dan animasi bawaan komponen.',
        ],
    ],

    // Section 5: Localization
    'localization' => [
        'title' => '4. Bahasa & Terjemahan (lang/{locale}/vibe/)',
        'desc' => 'Seluruh label dan teks UI pada komponen Vibe UI mendukung multi-bahasa secara native melalui sistem terjemahan Laravel:',
        'card_desc' => 'Struktur file bahasa dipecah per komponen sehingga sangat rapi dan mudah dimodifikasi:',
    ],

    // Section 6: Configuration
    'config' => [
        'title' => '5. File Konfigurasi (config/vibe.php)',
        'desc' => 'File konfigurasi utama untuk mengatur perilaku global Vibe UI dalam aplikasi Anda:',
    ],
];
