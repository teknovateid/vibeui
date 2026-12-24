<?php

return [
    'badge' => 'Arsitektur Layout',
    'subtitle' => 'Generator Panel, Shell Terisolasi & Panduan Kontributor',
    'title' => 'Layouts',
    'description' => 'Buat panel aplikasi lengkap (`sidebar`, `sidebar-classic`, `topbar`) lewat `php artisan vibe:layout`, kustomisasi slot & props di template Blade, coba preview interaktif, atau ikuti kontrak kontributor untuk mendaftarkan shell baru.',

    'hero_actions' => [
        'create' => 'Buat & Pakai Layout',
        'layouts' => 'Daftar Layout Tersedia',
        'contribute' => 'Panduan Kontributor',
        'demo' => 'Demo Switcher Live',
    ],

    'usage' => [
        'id' => 'creating-layout',
        'title' => '1. Membuat & Menggunakan Layout Panel di Aplikasi',
        'desc' => 'Jalankan `php artisan vibe:layout` untuk membuat shell panel lengkap beserta route, partial menu navigasi, serta halaman pengaturan bawaan (`profile`, `appearance`).',
        'cli_title' => 'Generate Panel Layout (`vibe:layout`)',
        'files_title' => 'File yang Dihasilkan & Integrasi Otomatis',
        'files_headers' => ['File / Folder Hasil', 'Kegunaan', 'Catatan'],
        'files_rows' => [
            ['`resources/views/components/{path}/layouts/`', 'Template shell panel (`sidebar.blade.php`, `base.blade.php`)', 'Membungkus setiap halaman panel menggunakan `<x-{path}.layouts.{style}>`.'],
            ['`resources/views/components/{path}/partials/`', 'Partial menu navigasi (`sidebar-menu.blade.php`, dll.)', 'Edit tautan menu di sini; perintah `vibe:page` otomatis menambahkan item baru.'],
            ['`resources/views/{path}/index.blade.php` & `settings/*`', 'Halaman beranda panel & halaman pengaturan bawaan', 'Sudah mencakup halaman profil dan kustomisasi tema tampilan secara langsung.'],
            ['`routes/{path}.php` & `bootstrap/app.php`', 'Grup route panel yang langsung terdaftar', 'Dapat diakses di `/{path}` dengan prefix nama route `{path}.*`.'],
            ['`resources/{css,js}/vibe/layouts/{style}.*`', 'Aset CSS/JS khusus layout + entri `vite.config.js`', 'Diterbitkan dan didaftarkan otomatis di Vite (kecuali opsi `--skip-vite` dipakai).'],
        ],
        'blade_usage_caption' => 'Bungkus halaman Blade Anda dengan `<x-admin.layouts.sidebar>` (atau `<x-admin.layouts.sidebar-classic>` / `<x-admin.layouts.topbar>`). Kustomisasi logo, aksi header, dan footer lewat `<x-slot:*>`:',
        'options_title' => 'Opsi CLI `vibe:layout` & Props Shell',
        'options_headers' => ['Opsi / Prop', 'Nilai / Tipe', 'Default', 'Deskripsi'],
        'options_rows' => [
            ['--style', "'sidebar' | 'sidebar-classic' | 'topbar'", 'pilihan interaktif', 'Memilih gaya template layout yang disalin ke `components/{path}/layouts/`.'],
            ['--with-assets', 'boolean flag', 'false', 'Membuat file CSS & JS override terpisah khusus untuk kustomisasi lanjutan panel `{path}`.'],
            ['--no-route', 'boolean flag', 'false', 'Melewati pembuatan `routes/{path}.php` dan pendaftaran ke `bootstrap/app.php`.'],
            ['shell (prop)', "'inset' | 'floating' | 'flush'", "'inset'", 'Mengatur bentuk bingkai kanvas utama pada `<x-{path}.layouts.sidebar>` di layar `md+`.'],
            ['sidebarBehavior (prop)', "'minify' | 'collapsible' | 'static'", "'minify'", 'Menentukan perilaku toggle sidebar: mengecil menjadi rail ikon (`minify`), tersembunyi penuh (`collapsible`), atau tetap (`static`).'],
        ],
        'callout_title' => 'Langkah Selanjutnya: Membuat Halaman di Dalam Layout',
        'callout_desc' => 'Setelah panel layout siap (mis. `admin`), jalankan `php artisan vibe:page admin products` atau buat halaman Blade/Livewire manual. Lihat panduan **Halaman (Pages)** untuk contoh lengkapnya.',
        'callout_cta' => 'Buka Panduan Halaman Blade',
    ],

    'contributing' => [
        'id' => 'contributing-layout',
        'title' => '3. Panduan Kontributor: Membuat Style Shell Baru',
        'desc' => 'Ingin berkontribusi menambahkan gaya layout baru ke repo inti Vibe UI? Setiap layout membawa shell Blade terpisah, CSS terisolasi, dan hook `core.js`. Menambahkan `resources/views/components/docs/layouts/{slug}.blade.php` akan mendaftarkannya otomatis.',
        'steps' => [
            'blade' => [
                'step' => '01',
                'title' => 'Buat Shell Blade Layout',
                'desc' => 'Tambahkan `{slug}.blade.php` di `resources/views/components/docs/layouts/` yang membungkus `<x-docs.layouts.base layout="{slug}" ...>`. Perintah `php artisan vibe:sync` menyinkronkannya otomatis ke stub paket (`packages/vibe/stubs/...`).',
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
        'title' => '2. Daftar Layout Bawaan Tersedia',
        'desc' => 'Jelajahi seluruh :count shell bawaan Vibe UI (`resources/views/components/docs/layouts/*.blade.php`) lengkap dengan preview responsif terang/gelap serta source code Blade/CSS/JS.',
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
