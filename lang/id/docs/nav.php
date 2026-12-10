<?php

return [
    'title' => 'Nav',
    'badge' => 'Komponen',
    'group' => 'Navigasi & Tata Letak',
    'description' => 'Sistem navigasi sidebar modular dengan grup accordion berjenjang, pembatas kategori, pin favorit (`<vibe:nav.pinned>`), riwayat kunjungan (`<vibe:nav.history>`), varian gaya, serta menu melayang pada `<vibe:sheet>` mode minify.',

    'hero_preview' => [
        'title' => 'Pratinjau Nav',
        'dashboard' => 'Dashboard',
        'analytics' => 'Analitik',
        'orders' => 'Pesanan',
        'customers' => 'Pelanggan',
        'settings_group' => 'Pengaturan',
        'general' => 'Umum',
        'security' => 'Keamanan',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Tersedia bawaan pada Vibe UI; publish seluruh template Nav yang dapat dimodifikasi kapan saja:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Penggunaan Dasar',
        'desc' => 'Susun `<vibe:nav.item>`, `<vibe:nav.group>`, dan `<vibe:nav.label>` di dalam `<vibe:nav>`. Ikon dipasang melalui slot `#icon`.',
        'blade_title' => 'resources/views/example.blade.php',
        'home' => 'Dashboard',
        'projects' => 'Proyek',
    ],

    'basic_usage' => [
        'title' => 'Item Navigasi, Ikon & Badge',
        'desc' => 'Buat tautan utama memakai `<vibe:nav.item>` dilengkapi slot `#icon` SVG, penanda rute aktif `:active="true"`, serta badge angka (`badge`, `badgeColor`).',
        'preview_title' => 'Menu Navigasi Vertikal Sederhana',
        'dashboard' => 'Dashboard',
        'analytics' => 'Analitik',
        'messages' => 'Kotak Masuk',
        'notifications' => 'Notifikasi',
    ],

    'groups' => [
        'title' => 'Grup Lipat (<vibe:nav.group>)',
        'desc' => 'Susun hierarki tautan di dalam `<vibe:nav.group title="...">`. Grup otomatis terbuka bila ada item aktif di dalamnya dan dapat disimpan dengan `:persist="true"`.',
        'preview_title' => 'Menu Accordion Bersarang',
        'ecommerce' => 'E-Commerce',
        'products' => 'Produk',
        'orders' => 'Pesanan',
        'customers' => 'Pelanggan',
        'content' => 'Konten',
        'articles' => 'Artikel',
        'categories' => 'Kategori',
    ],

    'labels' => [
        'title' => 'Pembatas Kategori (<vibe:nav.label>)',
        'desc' => 'Kelompokkan menu menjadi beberapa bagian struktural via `<vibe:nav.label title="...">` lengkap dengan kontrol lipat terpisah per kategori.',
        'preview_title' => 'Navigasi Bertingkat dengan Label',
        'main_section' => 'WORKSPACE',
        'system_section' => 'ADMINISTRASI',
        'users' => 'Pengguna & Peran',
        'security' => 'Keamanan',
        'audit' => 'Log Aktivitas',
    ],

    'variants' => [
        'title' => 'Varian Gaya & Kepadatan (`variant`, `density`, `indicator`)',
        'desc' => 'Sesuaikan gaya aktif lewat `variant` (`sidebar`, `primary`, `subtle`, `line`), kepadatan baris via `density` (`compact`, `default`, `relaxed`), serta garis indikator vertikal `indicator`.',
        'preview_title' => 'Gaya Line Indicator & Subtle Compact',
        'line_label' => 'variant="line" indicator',
        'subtle_label' => 'variant="subtle" density="compact"',
    ],

    'pinning' => [
        'title' => 'Sematkan Favorit (<vibe:nav.pinned>)',
        'desc' => 'Aktifkan `pinnable` (dan batas `:maxpin`) pada `<vibe:nav>` lalu letakkan `<vibe:nav.pinned />` untuk menyalin pintasan favorit pengguna ke LocalStorage tanpa kedipan.',
        'preview_title' => 'Pintasan Menu yang Dapat Disematkan',
        'hint' => 'Arahkan kursor pada baris menu di bawah dan klik ikon Pin untuk menyematkan atau melepas item secara langsung.',
        'pinned_title' => 'Pintasan Tersemat',
        'available_features' => 'FITUR WORKSPACE',
        'perf_analytics' => 'Analitik Performa',
        'incoming_orders' => 'Pesanan Masuk',
    ],

    'history' => [
        'title' => 'Riwayat Halaman Terkini (<vibe:nav.history>)',
        'desc' => 'Sisipkan `<vibe:nav.history />` di sidebar untuk menampilkan daftar rute yang baru saja dikunjungi pengguna secara otomatis.',
        'preview_title' => 'Kontainer Riwayat Navigasi',
        'history_title' => 'Baru Dikunjungi',
    ],

    'minified' => [
        'title' => 'Integrasi Sheet Mode Minify',
        'desc' => 'Pasangkan `<vibe:nav>` di dalam `<vibe:sheet behavior="minify">` agar teks otomatis terlipat ke ikon terpusat dengan popup melayang saat hover.',
        'preview_title' => 'Rel Sidebar Ramping dengan Popup Hover',
        'toggle_btn' => 'Toggle Sheet Minify',
    ],

    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Props yang diverifikasi langsung dari `resources/views/vibe/nav/*.blade.php`.',
        'root_title' => 'Props <vibe:nav>',
        'item_title' => 'Props <vibe:nav.item>',
        'group_title' => 'Props <vibe:nav.group>',
        'label_title' => 'Props <vibe:nav.label>',
        'pinned_history_title' => 'Props <vibe:nav.pinned> & <vibe:nav.history>',
        'root_props' => [
            ['id', 'string | null', "'sidebar-menu'", 'Identifier unik untuk memisahkan penyimpanan state pin, grup, dan riwayat di LocalStorage.'],
            ['collapsed', 'bool', 'false', 'Melipat item menu menjadi tombol ikon ringkas 44x44 terpusat.'],
            ['pinnable', 'bool', 'false', 'Menampilkan tombol pin/unpin saat hover di setiap item maupun grup navigasi.'],
            ['maxpin', 'int | null', 'null', 'Batas maksimal jumlah item yang bisa disematkan sekaligus.'],
            ['variant', "'sidebar' | 'primary' | 'subtle' | 'line' | null", 'null', 'Preset gaya sorotan item aktif (`line` menampilkan garis aksen di samping).'],
            ['density', "'compact' | 'default' | 'relaxed' | null", 'null', 'Skala tinggi baris dan padding vertikal (`sm`/`lg` tersedia pada level item).'],
            ['indicator', 'bool', 'false', 'Menampilkan batang indikator vertikal di tepi kiri item yang sedang aktif.'],
        ],
        'item_props' => [
            ['href', 'string', "'#'", 'URL tujuan tautan navigasi.'],
            ['active', 'bool', 'false', 'Menandai rute aktif serta otomatis memperluas `<vibe:nav.group>` pembungkusnya.'],
            ['badge', 'string | int | null', 'null', 'Angka penghitung atau label badge status di tepi kanan item.'],
            ['badgeColor', 'string', "'vibe'", 'Varian warna untuk `<vibe:badge>` (`primary`, `success`, `info`, `warning`, `destructive`).'],
            ['collapsed', 'bool', 'false', 'Memaksa mode ikon terpusat khusus pada item ini.'],
            ['pinnable', 'bool', 'false', 'Mengaktifkan tombol pin pada item ini meski root tidak mengatur `pinnable`.'],
            ['variant', 'string | null', 'Diwariskan', 'Menimpa preset gaya visual khusus item ini.'],
            ['density', "'compact' | 'sm' | 'default' | 'relaxed' | 'lg' | null", 'Diwariskan', 'Menimpa skala kepadatan padding khusus item ini.'],
            ['indicator', 'bool | null', 'Diwariskan', 'Menyalakan garis indikator aktif khusus untuk item ini.'],
            ['navigate', 'bool | null', 'null', 'Mengontrol penambahan atribut `wire:navigate` pada tag `<a>`.'],
            ['id', 'string | null', 'Slug dari slot', 'ID eksplisit untuk pemetaan fitur pin.'],
        ],
        'group_props' => [
            ['title', 'string', 'Wajib', 'Label judul pemicu accordion grup menu bersarang.'],
            ['active', 'bool', 'false', 'Menyoroti grup dan langsung membuka sub-item saat render awal.'],
            ['open', 'bool', 'false', 'Status awal terbuka apabila tidak ditentukan `active` atau cache.'],
            ['persist', 'bool', 'false', 'Menyimpan status terbuka/tertutup grup ke LocalStorage berdasarkan `id`.'],
            ['pinnable', 'bool', 'false', 'Mengizinkan fitur pin di dalam anak grup navigasi.'],
            ['variant', 'string | null', 'Diwariskan', 'Override gaya visual untuk pemicu grup.'],
            ['density', 'string | null', 'Diwariskan', 'Override kepadatan baris pemicu grup.'],
            ['indicator', 'bool | null', 'Diwariskan', 'Garis indikator aktif vertikal di tepi grup.'],
            ['id', 'string | null', 'Slug dari `title`', 'Kunci unik grup untuk persistensi browser.'],
        ],
        'label_props' => [
            ['title', 'string', 'Wajib', 'Teks judul pembatas kategori huruf kapital di atas daftar menu.'],
            ['open', 'bool', 'true', 'Visibilitas awal daftar item di bawah pembatas kategori ini.'],
            ['persist', 'bool', 'false', 'Menyimpan status lipat/buka kategori ke LocalStorage.'],
            ['active', 'bool', 'false', 'Menandai sorotan aktif pada judul kategori.'],
            ['pinnable', 'bool', 'false', 'Dukungan metadata pin pada item di bawah label ini.'],
            ['pinnedContainer', 'bool', 'false', 'Flag internal kontainer penyimpan item tersemat.'],
            ['id', 'string | null', 'Slug dari `title`', 'ID eksplisit untuk pemetaan penyimpanan state kategori.'],
        ],
        'pinned_history_props' => [
            ['title', 'string', 'Terlokalisasi', 'Judul accordion pada kontainer `<vibe:nav.pinned>` atau `<vibe:nav.history>`.'],
            ['open', 'bool', 'true', 'Status awal apakah kontainer pintasan/riwayat langsung terbuka.'],
            ['persist', 'bool', 'true', 'Menyimpan status terbuka/tertutup bagian tersebut di LocalStorage.'],
            ['id', 'string | null', "`'_pinned'`", 'Identifier penyimpanan yang didukung pada `<vibe:nav.pinned>`.'],
        ],
    ],
];
