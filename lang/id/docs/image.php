<?php

return [
    'title' => 'Image',
    'badge' => 'Komponen',
    'group' => 'Media & Tampilan',
    'description' => 'Komponen media semantik `<figure>` + `<img>` dengan kerangka shimmer anti-CLS, optimasi LCP `<link rel="preload">`, fallback SVG/inisial, rasio aspek terisolasi, modal lightbox zoom (`<vibe:image.lightbox>`), dan grup galeri.',

    'hero_preview' => [
        'title' => 'Pratinjau Image',
        'alt' => 'Pemandangan danau pegunungan saat fajar',
        'caption' => 'Klik gambar di atas untuk membuka lightbox interaktif lengkap dengan zoom, geser, dan unduh.',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Tersedia bawaan pada Vibe UI; publish seluruh template Image yang dapat dimodifikasi kapan saja:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Penggunaan Dasar',
        'desc' => 'Sertakan `src` dan `alt` pada `<vibe:image>`. Tambahkan utility rasio lewat `class="aspect-video"` tanpa mengganggu prop `caption`.',
        'blade_title' => 'resources/views/example.blade.php',
        'alt' => 'Panorama lanskap alam',
    ],

    'basic_usage' => [
        'title' => 'Tampilan Dasar & Shimmer Skeleton',
        'desc' => 'Membungkus gambar di dalam `<figure>` dengan animasi fade-in mulus serta kerangka `skeleton` aktif bawaan (`:skeleton="false"` untuk menonaktifkan).',
        'preview_title' => 'Gambar Responsif dengan Shimmer Skeleton',
        'alt_text' => 'Siluet pegunungan berkabut',
    ],

    'priority' => [
        'title' => 'Optimasi LCP Prioritas Tinggi (`priority`)',
        'desc' => 'Tambahkan `:priority="true"` khusus untuk gambar hero di atas lipatan layar guna mengaktifkan `fetchpriority="high"`, memuat secara eager, dan menyisipkan `<link rel="preload" as="image">` ke `<head>`.',
        'preview_title' => 'Banner Hero dengan Head Preload Otomatis',
        'alt_text' => 'Ruang kerja studio developer berkecepatan tinggi',
        'caption' => 'Aset hero dimuat instan dengan fetchpriority="high".',
    ],

    'fallback' => [
        'title' => 'Penanganan Gambar Rusak & Fallback (`fallback`, `initials`, `name`)',
        'desc' => 'URL gambar gagal muat otomatis tertangani lewat placeholder SVG bawaan, URL pengganti pada `fallback`, inisial kustom `initials`, maupun ekstraksi otomatis dari `name`.',
        'preview_title' => 'Placeholder SVG, Inisial & URL Pengganti Otomatis',
        'broken_label' => 'Placeholder SVG Bawaan',
        'initials_label' => 'Fallback Inisial Kustom',
        'name_label' => 'Inisial Otomatis dari Name',
        'fallback_label' => 'URL Gambar Pengganti',
        'broken_alt' => 'Gambar produk tidak ditemukan',
        'custom_url_alt' => 'Ilustrasi seni abstrak cadangan',
    ],

    'lightbox' => [
        'title' => 'Modal Zoom Lightbox & Galeri (`zoom`, `previewSrc`, `<vibe:image.gallery>`)',
        'desc' => 'Tambahkan `zoom` (atau `preview`) untuk fitur perbesaran hingga 300%, pan, unduh, serta tombol Escape; padukan `previewSrc` untuk pratinjau HD atau kelompokkan dengan `<vibe:image.gallery>`.',
        'preview_title' => 'Pratinjau Zoomable & Galeri Lightbox Terhubung',
        'single_label' => 'Gambar Dapat Diperbesar (zoom)',
        'hd_label' => 'Thumbnail + Pratinjau HD (previewSrc)',
        'standalone_label' => 'Modal Mandiri (standalone)',
        'room_1' => 'Interior Ruang Keluarga Modern',
        'room_2' => 'Kamar Tidur Minimalis',
        'room_3' => 'Dapur & Ruang Makan',
        'room_4' => 'Balkon Taman Hijau',
    ],

    'aspect_ratios' => [
        'title' => 'Rasio Aspek & Keterangan Gambar',
        'desc' => 'Pasang utility `aspect-*` langsung lewat atribut `class`; batas rasio hanya membungkus media agar teks `caption` maupun slot `<figcaption>` tetap proporsional.',
        'preview_title' => 'Variasi Rasio Aspek & Slot Figcaption',
        'ratio_16_9' => '16:9 (`aspect-video`)',
        'ratio_1_1' => '1:1 (`aspect-square`)',
        'ratio_4_3' => '4:3 (`aspect-4/3`)',
        'ratio_21_9' => '21:9 (`aspect-[21/9]`)',
        'caption_text' => 'Dokumentasi peluncuran rilis sistem desain tim.',
        'slot_title' => 'Paket Media Sistem Desain',
        'slot_tag' => 'Resolusi Tinggi',
    ],

    'styling' => [
        'title' => 'Object Fit & Filter Gambar (`imgClass`)',
        'desc' => 'Atur kelas CSS langsung ke elemen `<img>` internal lewat prop `imgClass` (`object-contain`, `hover:scale-105`, `grayscale hover:grayscale-0`).',
        'preview_title' => 'Kustomisasi Tampilan Gambar Internal',
        'cover_label' => 'Object Cover (Default)',
        'contain_label' => 'Object Contain (Bingkai Penuh)',
        'zoom_label' => 'Efek Zoom Halus saat Hover',
        'filter_label' => 'Filter Hitam-Putih saat Hover',
    ],

    'compositions' => [
        'title' => 'Komposisi Kartu & Artikel Nyata',
        'desc' => 'Kombinasikan `<vibe:image>` bersama `<vibe:card>`, `<vibe:badge>`, dan `<vibe:button>` untuk tampilan kartu blog maupun profil pengguna.',
        'preview_title' => 'Tata Letak Kartu Artikel & Profil',
        'blog_card_category' => 'Rekayasa',
        'blog_card_date' => '26 Okt 2026',
        'blog_card_title' => 'Alur Media Zero-CLS di Blade',
        'blog_card_desc' => 'Optimalkan header preload LCP, kerangka shimmer, serta modal lightbox secara mudah.',
        'blog_card_btn' => 'Baca Artikel',
        'profile_card_name' => 'Dr. Jessica Melinda',
        'profile_card_role' => 'Principal Product Designer',
        'profile_card_btn' => 'Lihat Profil',
    ],

    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Props dan slot yang diverifikasi langsung dari `resources/views/vibe/image/*.blade.php`.',
        'main_title' => 'Props <vibe:image>',
        'gallery_title' => 'Props <vibe:image.gallery>',
        'slots_title' => 'Referensi Slot',
        'main_props' => [
            ['src', 'string | null', 'null', 'URL sumber media utama (otomatis menampilkan inisial atau placeholder SVG jika kosong/error).'],
            ['alt', 'string', "''", 'Teks alternatif aksesibilitas gambar (mengambil `name` otomatis bila kosong).'],
            ['name', 'string | null', 'null', 'Nama lengkap untuk mengekstrak inisial 2 huruf saat gambar gagal dimuat.'],
            ['initials', 'string | null', 'null', 'Teks inisial eksplisit yang ditampilkan pada kartu fallback.'],
            ['fallback', 'string | bool', "`asset('vibe/images/not-found.png')`", "URL gambar pengganti, `'placeholder'` (SVG), `'initials'`, atau `false`/`'none'`."],
            ['lazy', 'bool', 'true', 'Mengaktifkan atribut `loading="lazy"` native (`priority="true"` otomatis menonaktifkannya).'],
            ['priority', 'bool', 'false', 'Menandai aset hero dengan `fetchpriority="high"` dan menyisipkan `<link rel="preload" as="image">`.'],
            ['skeleton', 'bool', 'true', 'Menampilkan animasi kerangka shimmer berdenyut selama gambar masih diunduh.'],
            ['caption', 'string | null', 'null', 'Teks keterangan semantik di dalam `<figcaption>` di bawah bingkai gambar.'],
            ['zoom', 'bool', 'false', 'Mengaktifkan klik untuk memperbesar media pada modal interaktif `<vibe:image.lightbox>`.'],
            ['preview', 'bool', 'false', 'Alias untuk prop `zoom`.'],
            ['previewSrc', 'string | null', 'null', 'URL gambar beresolusi tinggi opsional saat modal lightbox dibuka.'],
            ['group', 'string | null', "'default'", 'Kunci grup galeri untuk navigasi panah Sebelum/Sesudah antar gambar di lightbox.'],
            ['standalone', 'bool', 'false', 'Membuka pratinjau lightbox secara terpisah tanpa navigasi grup meski berada di dalam galeri.'],
            ['zoomIcon', 'bool', 'true', 'Menampilkan indikator ikon kaca pembesar mengambang saat hover.'],
            ['initialsClass', 'string | null', 'null', 'Class Tailwind tambahan pada tipografi teks inisial fallback.'],
            ['imgClass', 'string', "'w-full h-full object-cover'", 'Class utility Tailwind yang diterapkan langsung pada elemen `<img>` internal.'],
        ],
        'gallery_props' => [
            ['group', 'string', "'default'", 'Nama grup galeri default yang dibagikan via `@aware` ke seluruh anak `<vibe:image>`.'],
        ],
        'slots' => [
            ['default ($slot)', 'Konten teks maupun markup HTML kustom yang dirender di dalam `<figcaption>` di bawah gambar.'],
        ],
    ],
];
