<?php

return [
    'title' => 'Header',
    'badge' => 'Komponen',
    'group' => 'Tata Letak & Kontainer',
    'description' => 'Kontainer header halaman dan panel yang memadukan `<vibe:header.heading>`, `<vibe:header.subheading>`, serta `<vibe:header.actions>` dengan 3 ukuran, varian warna tema, dan efek sticky kaca buram.',

    'hero_preview' => [
        'title' => 'Pratinjau Header',
        'heading' => 'Ringkasan Deployment',
        'subheading' => 'Pantau pipeline rilis edge regional, log audit, serta secret environment.',
        'btn_docs' => 'Lihat Log',
        'btn_deploy' => 'Rilis Baru',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Tersedia bawaan pada Vibe UI; publish seluruh template Header yang dapat dimodifikasi kapan saja:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Penggunaan Dasar',
        'desc' => 'Susun teks judul dan aksi tombol di dalam `<vibe:header>` secara terstruktur.',
        'blade_title' => 'resources/views/example.blade.php',
        'heading' => 'Manajemen Pengguna',
        'subheading' => 'Kelola hak akses anggota dan izin keamanan.',
        'cta' => 'Undang Anggota',
    ],

    'basic_usage' => [
        'title' => 'Heading, Subheading & Tombol Aksi',
        'desc' => 'Kelompokkan judul halaman di sisi kiri dengan `<vibe:header.heading>` + `<vibe:header.subheading>` dan sejajarkan tombol di kanan dalam `<vibe:header.actions>`.',
        'preview_title' => 'Header Halaman Standar',
        'heading' => 'Direktori Tim',
        'subheading' => 'Konfigurasikan izin peran dan syarat autentikasi ganda.',
        'export_btn' => 'Ekspor CSV',
        'create_btn' => 'Tambah Anggota',
    ],

    'sizes' => [
        'title' => 'Ukuran Padding (`sm`, `default`, `lg`)',
        'desc' => 'Atur kerapatan ruang via `size`: `sm` untuk modal/kartu, `default` untuk layar umum, dan `lg` untuk bagian utama dashboard.',
        'preview_title' => 'Perbandingan Skala Ukuran Header',
        'small_title' => 'Header Kecil (sm)',
        'small_sub' => 'Padding ringkas untuk drawer maupun dialog.',
        'default_title' => 'Header Standar (default)',
        'default_sub' => 'Jarak ruang standar yang seimbang di halaman aplikasi.',
        'large_title' => 'Header Besar (lg)',
        'large_sub' => 'Padding leluasa untuk tampilan hub utama.',
    ],

    'variants' => [
        'title' => 'Varian Warna (`default`, `header`, `muted`)',
        'desc' => 'Pilih antara `default` (token kartu), `header` (token warna khusus `--header`), atau `muted`.',
        'preview_title' => 'Permukaan Card, Header Khusus & Muted',
        'card_label' => 'Default / Permukaan Card',
        'header_label' => 'Token Header (variant="header")',
        'muted_label' => 'Permukaan Muted (variant="muted")',
    ],

    'sticky' => [
        'title' => 'Header Sticky Efek Kaca (`sticky` / `variant="sticky"`)',
        'desc' => 'Tambahkan `variant="sticky"` (atau `:sticky="true"`) agar header menempel di atas (`top-0`) lalu otomatis mengaktifkan efek frosted glass blur setelah melewati `threshold` piksel.',
        'preview_title' => 'Transisi Gulir Header Sticky',
        'sticky_heading' => 'Detail Transaksi Pembayaran',
        'sticky_sub' => 'Kode Referensi: TRX-2026-981023',
        'save_btn' => 'Simpan Perubahan',
        'hint' => 'Gulir kotak pratinjau ke bawah untuk mengamati aktivasi class `is-scrolled` dengan efek blur.',
    ],

    'rich_composition' => [
        'title' => 'Komposisi Profil Lengkap',
        'desc' => 'Gabungkan breadcrumb, `<vibe:avatar>`, serta badge status bersama `<vibe:header>` untuk header halaman profil maupun workspace.',
        'preview_title' => 'Header Banner Profil Pengguna',
        'user_name' => 'Sarah Jenkins',
        'user_role' => 'Lead Product Designer • Design Systems',
        'status' => 'Aktif',
        'edit_profile' => 'Ubah Profil',
        'settings' => 'Pengaturan',
    ],

    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Props dan subkomponen yang diverifikasi langsung dari `resources/views/vibe/header/*.blade.php`.',
        'main_title' => 'Props <vibe:header>',
        'sub_title' => 'Subkomponen (<vibe:header.*>)',
        'sub_headers' => ['Komponen', 'Tag HTML', 'Keterangan'],
        'main_props' => [
            ['variant', "'default' | 'card' | 'header' | 'muted' | 'sticky'", "'default'", 'Preset token latar permukaan (`sticky` mengaktifkan mode tempel + warna `--header`).'],
            ['size', "'sm' | 'default' | 'lg'", "'default'", 'Skala ukuran padding (`py-1.5 px-3 sm:py-2.5 sm:px-4`, `py-4 px-6`, `py-6 px-8`).'],
            ['sticky', 'bool', 'false', 'Menempelkan header di atas layar (`sticky top-0 z-50`) dan mengatur `.is-scrolled` saat scroll.'],
            ['scrolledClass', 'string | null', 'null', 'Class CSS kustom yang diterapkan ketika scroll melampaui `threshold`.'],
            ['unscrolledClass', 'string | null', 'null', 'Class CSS kustom ketika posisi scroll masih di bawah `threshold`.'],
            ['threshold', 'int', '10', 'Jarak scroll (piksel) sebelum status `.is-scrolled` diaktifkan.'],
        ],
        'subcomponents' => [
            ['<vibe:header.heading>', '<h2>', 'Judul utama semibold yang otomatis mewarisi kontras warna header aktif.'],
            ['<vibe:header.subheading>', '<p>', 'Teks keterangan sekunder teredup tepat di bawah heading.'],
            ['<vibe:header.actions>', '<div>', 'Baris flex anti-menyusut untuk tombol aksi, menu dropdown, dan badge.'],
        ],
    ],
];
