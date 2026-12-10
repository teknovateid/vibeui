<?php

return [
    'title' => 'Breadcrumb',
    'badge' => 'Komponen',
    'group' => 'Navigasi & Tata Letak',
    'description' => 'Navigasi jejak halaman hierarkis dilengkapi judul halaman opsional, slot aksi `#button`, inferensi segmen URL otomatis (`auto`), dukungan `wire:navigate`, dan variasi pemisah SVG.',

    'hero_preview' => [
        'title' => 'Pratinjau Breadcrumb',
        'page_title' => 'Ringkasan Proyek',
        'home' => 'Beranda',
        'workspace' => 'Workspace',
        'current' => 'Core UI',
        'new_btn' => 'Deploy',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Tersedia bawaan pada Vibe UI; publish template Breadcrumb yang dapat dimodifikasi kapan saja:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Penggunaan Dasar',
        'desc' => 'Letakkan daftar `<vibe:breadcrumb.item>` di dalam `<vibe:breadcrumb>`. Gunakan `:title="false"` untuk menyembunyikan judul halaman.',
        'blade_title' => 'resources/views/example.blade.php',
        'home' => 'Beranda',
        'docs' => 'Dokumentasi',
        'current' => 'Breadcrumb',
    ],

    'basic_usage' => [
        'title' => 'Jejak Standar & Judul Halaman',
        'desc' => 'Tambahkan string `title` (serta `titleTag="p|h1|h2"` + `titleClass`) di atas jejak tautan, atau `:title="false"` agar hanya menampilkan tautan.',
        'preview_title' => 'Dengan & Tanpa Judul Halaman',
        'heading' => 'Manajemen Pengguna',
        'home' => 'Beranda',
        'products' => 'Produk',
        'category' => 'Elektronik',
        'item' => 'Workstation Pro',
    ],

    'button_slot' => [
        'title' => 'Tombol Aksi Header (Slot `#button`)',
        'desc' => 'Sisipkan tombol primer atau sekunder ke `<x-slot:button>` agar sejajar rapi di kanan berhadapan dengan judul halaman.',
        'preview_title' => 'Judul Breadcrumb dengan Tombol Aksi',
        'export' => 'Ekspor',
        'add_user' => 'Tambah Anggota',
    ],

    'icons_separators' => [
        'title' => 'Ikon, Wrap & Pemisah Kustom',
        'desc' => 'Pilih preset `separator` (`chevron`, `/`/`slash`, `arrow`, `dot`, atau slot kustom), tambahkan ikon SVG pada item, atau aktifkan `wrap` untuk jejak panjang multi-baris.',
        'preview_title' => 'Ikon Awal & Variasi Pemisah',
        'home' => 'Beranda',
        'orders' => 'Pesanan',
        'invoice' => 'Faktur #INV-2026',
    ],

    'auto_items' => [
        'title' => 'Inferensi URL Otomatis & Array Data (`auto` / `items`)',
        'desc' => 'Bangun breadcrumb otomatis dari URL request saat ini menggunakan `:auto="true"` (`routeLabels`, `hideNumericIds`, `homeUrl`), atau oper array `$items` secara langsung.',
        'blade_title' => 'resources/views/layouts/app.blade.php',
    ],

    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Props dan named slot yang diverifikasi langsung dari `resources/views/vibe/breadcrumb/*.blade.php`.',
        'main_title' => 'Props <vibe:breadcrumb>',
        'item_title' => 'Props <vibe:breadcrumb.item>',
        'slots_title' => 'Named Slot',
        'main_props' => [
            ['title', 'string | bool', "config('app.name')", 'Judul halaman opsional di atas jejak breadcrumb (`false` untuk menyembunyikan).'],
            ['separator', "'chevron' | '/' | 'slash' | 'arrow' | 'dot' | string", "'chevron'", 'Preset ikon/simbol pemisah bawaan antar-item breadcrumb.'],
            ['wrap', 'bool', 'false', 'Mengizinkan item breadcrumb turun baris otomatis pada jejak panjang.'],
            ['titleClass', 'string | null', 'null', 'Class CSS tambahan yang digabung ke elemen judul halaman.'],
            ['titleTag', "'h1'..'h6' | 'div' | 'p' | null", 'Auto (`h1`)', 'Tag elemen HTML untuk judul `title`.'],
            ['auto', 'bool', 'false', 'Membuat item breadcrumb otomatis dari `request()->segments()` bila slot kosong.'],
            ['items', 'array', '[]', "Array `['label', 'href', 'active']` untuk merender daftar secara terprogram."],
            ['homeLabel', 'string | null', "Terlokalisasi (`__('vibe/breadcrumb.home')`)", 'Label awal untuk rute root saat mode `auto` aktif.'],
            ['homeUrl', 'string', "'/'", 'URL tautan akar pada mode `auto`.'],
            ['routeLabels', 'array', '[]', 'Peta penamaan kustom untuk segmen path URL pada mode `auto`.'],
            ['hideNumericIds', 'bool', 'false', 'Melewati angka ID murni serta UUID dari tampilan segmen `auto`.'],
        ],
        'item_props' => [
            ['href', 'string | null', 'null', 'URL tujuan tautan (bila null akan merender elemen `<span>`).'],
            ['active', 'bool', 'false', 'Menandai item lokasi saat ini dengan teks tebal kontras.'],
            ['separator', 'string | null', 'Diwariskan', 'Menimpa `separator` induk khusus setelah item ini.'],
            ['navigate', 'bool | null', 'true', 'Mengontrol navigasi SPA `wire:navigate` (`false` untuk mematikannya).'],
            ['wrapperClass', 'string | null', 'null', 'Class Tailwind CSS tambahan pada tag pembungkus `<li>`.'],
        ],
        'slots' => [
            ['#button (<vibe:breadcrumb>)', 'Slot bernama di sebelah kanan judul untuk menempatkan tombol aksi.'],
            ['#separator (<vibe:breadcrumb> / item)', 'Slot bernama untuk menyisipkan markup atau SVG pemisah khusus.'],
        ],
    ],
];
