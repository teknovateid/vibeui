<?php

return [
    'seo_title' => 'Pengaturan Tampilan & Tema (Appearance) — Vibe UI',
    'seo_description' => 'Dokumentasi sistem tampilan Vibe UI dengan dual-storage: Browser Local Storage, Global Database + Cache, otorisasi Gate, dan injeksi Anti-FOUC.',
    'badge' => 'Arsitektur Tema',
    'group' => 'Dual Storage & Zero-FOUC Engine',
    'title' => 'Pengaturan Tampilan & Tema',
    'description' => 'Vibe UI menyediakan sistem pengaturan tema dinamis yang mendukung dua metode penyimpanan fleksibel: <strong>Browser Local Storage</strong> (preferensi personal per-browser) dan <strong>Global Setting</strong> (Database + Cache terpusat dengan otorisasi berbasis Laravel Gate).',

    'storage' => [
        'id' => 'metode-penyimpanan',
        'title' => '1. Dua Metode Penyimpanan',
        'desc' => 'Dirancang untuk mendukung preferensi personal pengguna sekaligus standarisasi <em>branding</em> organisasi.',
        'local' => [
            'title' => 'Metode 1: Browser Local Storage',
            'subtitle' => 'Client-Side Preferences',
            'desc' => 'Menyimpan preferensi unik per-perangkat/browser pada kunci `vibe-theme` dan `vibe-theme-tokens`. Cocok untuk mode gelap/terang personal, pilihan font, atau densitas tabel tanpa membebani database.',
        ],
        'global' => [
            'title' => 'Metode 2: Global Database + Cache',
            'subtitle' => 'Server-Side Centralized Theme',
            'desc' => 'Menyimpan token tema resmi di tabel database `theme_settings` dan di-cache secara permanen via `Cache::rememberForever()`, menghasilkan performa instan dengan <strong>0 query database</strong> saat halaman dibuka.',
        ],
    ],

    'cascade' => [
        'id' => 'hierarki-tampilan',
        'title' => '2. Alur Penentuan Tema (Cascade Strategy)',
        'desc' => 'Secara bawaan aplikasi berjalan dalam mode <strong>Hybrid</strong> dengan urutan prioritas berikut:',
        'steps' => [
            '<strong>Injeksi Server (Anti-FOUC):</strong> Server mengambil CSS tema global langsung dari cache dan menyuntikkannya ke tag `<head>` sebelum peramban menggambar halaman (<em>zero flash</em>).',
            '<strong>Pemeriksaan Penguncian (<em>Theme Lock</em>) & Mode `global_only`:</strong> Jika <em>Kunci Tampilan Global</em> (`is_locked = true`) atau mode `global_only` aktif, seluruh token desain CSS (warna utama, surface, sidebar, header, radius, font) mengikuti tema global, sedangkan pilihan <strong>Light / Dark / System</strong> tetap tersimpan lokal per perangkat.',
            '<strong>Personal Override (`hybrid` / `local_only`):</strong> Jika tema tidak dikunci dan mode bukan `global_only`, skrip klien memeriksa preferensi penuh di `localStorage` untuk diterapkan per perangkat.',
            '<strong>Pemilihan Metode Simpan Dinamis:</strong> Pengelola tema (`canManage`) dapat mengganti metode penyimpanan (`hybrid`, `local_only`, `global_only`) langsung dari Settings → Appearance via `<vibe:radio>` dan menyimpannya ke database + cache.',
        ],
    ],

    'gate' => [
        'id' => 'otorisasi-gate',
        'title' => '3. Otorisasi Fleksibel (Developer Preference)',
        'desc' => 'Vibe UI tidak memaksakan struktur role atau model user tertentu. Hak akses pengelolaan tema global sepenuhnya dikendalikan lewat <strong>Laravel Gate</strong> standar sesuai arsitektur proyek Anda.',
        'provider_note' => 'Daftarkan Gate di `app/Providers/AppServiceProvider.php` untuk membatasi siapa yang dapat menyimpan tema global:',
        'config_note' => 'Lalu tentukan nama gate serta mode penyimpanan default pada `config/vibe.php`:',
    ],

    'service' => [
        'id' => 'layanan-programatik',
        'title' => '4. Penggunaan Programatik (ThemeService)',
        'desc' => 'Manipulasi tema global secara langsung dari controller, seeder, atau perintah Artisan:',
    ],

    'endpoints' => [
        'id' => 'http-endpoints',
        'title' => '5. Rute & HTTP Endpoints',
        'desc' => 'Endpoint API bawaan yang didaftarkan oleh `VibeServiceProvider` untuk membaca, menyimpan, mengubah mode, atau mereset tema global:',
        'columns' => [
            'method' => 'Metode',
            'url' => 'URL',
            'name' => 'Nama Rute',
            'desc' => 'Deskripsi',
        ],
        'rows' => [
            ['GET', 'info', '/vibe-api/theme/global', 'vibe.theme.global.show', 'Mengambil data tema global, metode simpan aktif, dan status izin pengguna saat ini.'],
            ['POST', 'success', '/vibe-api/theme/global', 'vibe.theme.global.save', 'Menyimpan tokens dan string CSS ke database serta memperbarui cache.'],
            ['POST', 'success', '/vibe-api/theme/global/storage-mode', 'vibe.theme.global.storage-mode', 'Menyimpan pilihan metode penyimpanan tema (`hybrid`, `local_only`, `global_only`).'],
            ['POST', 'destructive', '/vibe-api/theme/global/reset', 'vibe.theme.global.reset', 'Menghapus tema kustom global dan membersihkan cache server.'],
        ],
    ],
];
