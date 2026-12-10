<?php

return [
    'title' => 'Dokumentasi Vibe UI — Komponen Blade & Livewire Modern',
    'description' => 'Dokumentasi resmi dan katalog interaktif Vibe UI: token Tailwind CSS v4, tipografi, arsitektur multi-layout, starter kit autentikasi, serta 50+ komponen Blade & Livewire.',
    'badge' => 'Vibe UI v1',
    'group' => 'Laravel 11/12/13 + Tailwind CSS v4',
    'hero_title' => 'Bangun Antarmuka Laravel yang Rapi & Modern',
    'hero_desc' => 'Library komponen UI terpadu untuk Laravel Blade, Livewire 3, Alpine.js, dan Tailwind CSS v4. Kustomisasi token tema secara fleksibel, gunakan sintaks ringkas `<vibe:*>`, dan hadirkan UX aksesibel dalam hitungan menit.',

    'breadcrumbs' => [
        'home' => 'Beranda',
        'docs' => 'Dokumentasi',
    ],

    'actions' => [
        'start_installing' => 'Mulai Instalasi',
        'explore_typography' => 'Sistem Tipografi',
        'quick_search' => 'Pencarian Cepat',
    ],

    'quick_start' => [
        'id' => 'quick-start',
        'title' => '1. Mulai Cepat dalam 3 Langkah',
        'desc' => 'Pasang paket lewat Composer, publikasikan aset dan konfigurasi, lalu panggil komponen dengan sintaks tag `<vibe:*>`.',
        'steps' => [
            [
                'step' => '01',
                'title' => 'Instalasi via Composer',
                'desc' => 'Tambahkan paket Vibe UI langsung ke proyek Laravel Anda.',
                'code' => 'composer require teknovate/vibeui',
            ],
            [
                'step' => '02',
                'title' => 'Publikasikan Aset & Konfigurasi',
                'desc' => 'Terbitkan token Tailwind v4, layout shell, dan skrip ke folder resources/.',
                'code' => 'php artisan vibe:install',
            ],
            [
                'step' => '03',
                'title' => 'Generate Layout & Autentikasi',
                'desc' => 'Bangun panel sidebar/topbar lengkap beserta sistem login modern lewat satu baris CLI.',
                'code' => 'php artisan vibe:layout admin && php artisan vibe:auth',
            ],
        ],
    ],

    'foundations' => [
        'id' => 'foundations',
        'title' => '2. Fondasi Arsitektur & Desain Sistem',
        'desc' => 'Panduan inti mengenai struktur direktori, pilihan layout terisolasi, sistem warna, tipografi, penyimpanan tema live, dan modul keamanan.',
        'cards' => [
            [
                'route' => 'docs.instalation.index',
                'badge' => 'Setup',
                'title' => 'Instalasi & Konfigurasi Awal',
                'desc' => 'Pemasangan Composer, integrasi Tailwind CSS v4, serta urutan tag `@vibeStyles` di head.',
            ],
            [
                'route' => 'docs.layouts.index',
                'badge' => '3 Shell',
                'title' => 'Sistem Multi-Layout',
                'desc' => 'Modern Sidebar, Classic Sidebar, dan Horizontal Topbar dengan aset CSS/JS terisolasi.',
            ],
            [
                'route' => 'docs.design-system.index',
                'badge' => 'Warna',
                'title' => 'Desain Sistem Warna',
                'desc' => 'Token CSS semantik, rumus varian Solid vs Soft, dan pedoman mode gelap otomatis.',
            ],
            [
                'route' => 'docs.typography.index',
                'badge' => 'Font & Prose',
                'title' => 'Sistem Tipografi',
                'desc' => 'Bunny Fonts stack, skala heading/body, utilitas baca `.vibe-prose`, dan tabular numbers.',
            ],
            [
                'route' => 'docs.appearance.index',
                'badge' => 'Dual Storage',
                'title' => 'Tampilan & Mesin Tema',
                'desc' => 'Kombinasi localStorage dan database/cache global dengan proteksi Anti-FOUC.',
            ],
            [
                'route' => 'docs.auth.index',
                'badge' => 'Keamanan',
                'title' => 'Sistem Autentikasi',
                'desc' => 'Passkey (WebAuthn), 2FA TOTP, Login QR, Idle Timeout, dan Konfirmasi Password.',
            ],
        ],
    ],

    'catalog' => [
        'id' => 'component-catalog',
        'title' => '3. Katalog Lengkap Komponen',
        'desc' => 'Jelajahi seluruh halaman panduan dan komponen Vibe UI berdasarkan kategori, atau saring secara instan lewat kotak filter.',
        'filter_placeholder' => 'Filter komponen (mis. modal, input, table, auth, chart)...',
        'categories_aria' => 'Kategori komponen',
        'all_label' => 'Semua',
        'empty' => 'Tidak ada komponen yang cocok dengan ":query". Kosongkan filter atau tekan Ctrl+K.',
        'groups' => [
            'get_started' => 'Mulai & Fondasi',
            'auth' => 'Autentikasi & Keamanan',
            'forms' => 'Formulir & Input',
            'actions' => 'Aksi, Overlay & Elemen UI',
            'data_nav' => 'Navigasi, Data & Visualisasi',
        ],
    ],
];
