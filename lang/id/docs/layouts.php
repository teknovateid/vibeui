<?php

return [
    'badge' => 'Arsitektur Layout',
    'subtitle' => 'Shell Terisolasi, Preview Otomatis & Panduan Kontributor',
    'title' => 'Layouts',
    'description' => 'Daftar layout panel yang tersedia saat ini (`sidebar`, `sidebar-classic`, `topbar`) lengkap dengan preview interaktif, serta panduan singkat bagi developer yang ingin berkontribusi membuat layout baru di Vibe UI.',

    'hero_actions' => [
        'layouts' => 'Daftar Layout',
        'contribute' => 'Panduan Kontribusi Layout',
        'demo' => 'Demo Switcher Live',
    ],

    'contributing' => [
        'id' => 'contributing-layout',
        'title' => '1. Panduan Membuat Layout Baru untuk Kontributor Vibe UI',
        'desc' => 'Ingin mendukung Vibe UI dengan menambahkan layout panel baru? Setiap layout cukup membawa shell Blade terpisah, CSS terisolasi, dan hook `core.js`. Begitu file `resources/views/components/docs/layouts/{slug}.blade.php` ditambahkan, dokumentasi dan route demo akan mendaftarkannya secara otomatis.',
        'steps' => [
            'blade' => [
                'step' => '01',
                'title' => 'Buat Shell Blade Layout',
                'desc' => 'Tambahkan `{slug}.blade.php` di `resources/views/components/panel/layouts/` dan `resources/views/components/docs/layouts/` yang membungkus `<x-panel.layouts.base layout="{slug}" ...>`. File di docs otomatis mendaftarkan layout ke daftar di bawah.',
            ],
            'css' => [
                'step' => '02',
                'title' => 'Isolasi CSS & Token Dark Mode',
                'desc' => 'Buat `resources/css/vibe/layouts/{slug}.css` dan scope semua aturan di bawah `.layout-{slug}` beserta `.dark .layout-{slug}`. Hindari selector `:root` telanjang maupun `[data-*]`.',
            ],
            'js' => [
                'step' => '03',
                'title' => 'Daftarkan Lifecycle wire:navigate',
                'desc' => 'Buat `resources/js/vibe/layouts/{slug}.js`, panggil `registerLayoutHook()` dan `syncRootAttributes()` dari `./core.js`, lalu bersihkan listener pada `livewire:navigating`.',
            ],
            'preview' => [
                'step' => '04',
                'title' => 'Opsional: Custom Preview & Metadata',
                'desc' => 'Opsional tambahkan partial `resources/views/docs/layouts/previews/{slug}.blade.php` serta key `catalog.{slug}` di `lang/*/docs/layouts.php`. Tanpa keduanya, `LayoutDocsCatalog` tetap membuatkan preview live dan tab source code layout (`Blade` / `CSS` / `JS`) secara otomatis.',
            ],
        ],
        'callout_title' => 'Kontrak Isolasi & Auto-Discovery',
        'callout_desc' => 'Selalu bungkus `base.blade.php` agar `@vibeStyles`, alert, toast, dan overlay teleport ikut terisolasi di tiap transisi `wire:navigate`, serta beri `@pushOnce(\'head\', \'vibe-layout-{slug}\')` ber-key unik per layout.',
        'tabs' => [
            'blade' => 'Blade Shell ({slug}.blade.php)',
            'css' => 'Scoped CSS ({slug}.css)',
            'js' => 'JS Hook ({slug}.js)',
        ],
    ],

    'catalog_section' => [
        'id' => 'available-layouts',
        'title' => '2. Daftar Layout Tersedia',
        'desc' => 'Daftar ini dimuat secara dinamis dari `resources/views/components/docs/layouts/*.blade.php` (saat ini tersedia :count layout). Layout baru yang Anda tambahkan akan otomatis tampil beserta `<vibe:preview>`.',
        'preview_demo' => 'Buka Demo Live',
        'empty_title' => 'Belum ada layout terdaftar',
        'auto_preview_hint' => 'Preview live otomatis untuk layout baru `.layout-:slug`.',
    ],

    'catalog_fallback_desc' => 'Layout panel Vibe UI yang terdeteksi otomatis (`docs.layouts.:slug`) menggunakan shell `<x-panel.layouts.:slug>`.',

    'catalog' => [
        'sidebar' => [
            'title' => 'Modern Sidebar (sidebar)',
            'tag' => 'Inset / Floating',
            'desc' => 'Kanvas inset membulat di layar md+, sticky header mulus tanpa border pemisah, nav pill modern, dan icon-rail minify.',
        ],
        'sidebar-classic' => [
            'title' => 'Classic Sidebar (sidebar-classic)',
            'tag' => 'Flush Admin',
            'desc' => 'Grid admin klasik datar penuh tanpa inset, batas border tegas, densitas kompak, dan indikator garis kiri.',
        ],
        'topbar' => [
            'title' => 'Horizontal Topbar (topbar)',
            'tag' => 'Responsive Navbar',
            'desc' => 'Header navigasi horizontal satu struktur DOM yang otomatis mengukur overflow lalu berpindah ke menu popover/drawer.',
        ],
    ],

    'demo' => [
        'title' => 'Demo Live Switcher Layout',
        'subtitle' => 'Menampilkan gaya layout: :style',
        'back_to_docs' => 'Kembali ke Dokumentasi',
        'switch_hint' => 'Pilih style layout di bawah ini untuk melihat perbedaan CSS, JS, warna, dan tata letak shell secara langsung:',
        'sample_card_title' => 'Inspeksi Shell Terisolasi',
        'sample_card_desc' => 'Perhatikan bagaimana radius kanvas, header, navigasi, dan tata letak utama berubah total per layout tanpa kebocoran style saat wire:navigate.',
    ],
];
