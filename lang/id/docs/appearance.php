<?php

return [
    'seo_title' => 'Pengaturan Tampilan & Tema (Appearance) — Vibe UI',
    'seo_description' => 'Dokumentasi sistem tampilan Vibe UI dengan dual-storage: Browser Local Storage, Global Database + Cache, otorisasi Gate, dan injeksi Anti-FOUC.',
    'badge' => 'Arsitektur Tema',
    'group' => 'Dual Storage & Zero-FOUC Engine',
    'title' => 'Pengaturan Tampilan & Tema',
    'description' => 'Vibe UI menyediakan sistem pengaturan tema dinamis yang mendukung dua metode penyimpanan fleksibel: <strong>Browser Local Storage</strong> (preferensi personal per-browser) dan <strong>Global Setting</strong> (Database + Cache terpusat dengan otorisasi berbasis Laravel Gate).',

    'badges' => ['localStorage', 'Database + Cache', 'Zero-FOUC Shield', 'Theme Locking', 'Agnostic Gate'],

    'storage' => [
        'id' => 'metode-penyimpanan',
        'title' => '1. Dua Metode Penyimpanan',
        'desc' => 'Dirancang untuk mendukung preferensi personal pengguna sekaligus standarisasi <em>branding</em> organisasi.',
        'local' => [
            'title' => 'Metode 1: Browser Local Storage',
            'subtitle' => 'Client-Side Preferences',
            'desc' => 'Menyimpan preferensi unik per-perangkat/browser pada kunci <code>vibe-theme</code> dan <code>vibe-theme-tokens</code>. Cocok untuk mode gelap/terang personal, pilihan font, atau densitas tabel tanpa membebani database.',
        ],
        'global' => [
            'title' => 'Metode 2: Global Database + Cache',
            'subtitle' => 'Server-Side Centralized Theme',
            'desc' => 'Menyimpan token tema resmi di tabel database <code>theme_settings</code> dan di-cache secara permanen via <code>Cache::rememberForever()</code>, menghasilkan performa instan dengan <strong>0 query database</strong> saat halaman dibuka.',
        ],
    ],

    'cascade' => [
        'id' => 'hierarki-tampilan',
        'title' => '2. Alur Penentuan Tema (Cascade Strategy)',
        'desc' => 'Secara bawaan aplikasi berjalan dalam mode <strong>Hybrid</strong> dengan urutan prioritas berikut:',
        'steps' => [
            '<strong>Injeksi Server (Anti-FOUC):</strong> Server mengambil CSS tema global langsung dari cache dan menyuntikkannya ke tag <code>&lt;head&gt;</code> sebelum peramban menggambar halaman (<em>zero flash</em>).',
            '<strong>Pemeriksaan Penguncian (<em>Theme Lock</em>) &amp; Mode <code>global_only</code>:</strong> Jika <em>Kunci Tampilan Global</em> (<code>is_locked = true</code>) atau mode <code>global_only</code> aktif, seluruh token desain CSS (warna utama, surface, sidebar, header, radius, font) mengikuti tema global, sedangkan pilihan <strong>Light / Dark / System</strong> tetap tersimpan lokal per perangkat.',
            '<strong>Personal Override (<code>hybrid</code> / <code>local_only</code>):</strong> Jika tema tidak dikunci dan mode bukan <code>global_only</code>, skrip klien memeriksa preferensi penuh di <code>localStorage</code> untuk diterapkan per perangkat.',
            '<strong>Pemilihan Metode Simpan Dinamis:</strong> Pengelola tema (<code>canManage</code>) dapat mengganti metode penyimpanan (<code>hybrid</code>, <code>local_only</code>, <code>global_only</code>) langsung dari Settings &rarr; Appearance via <code>&lt;vibe:radio&gt;</code> dan menyimpannya ke database + cache.',
        ],
    ],

    'gate' => [
        'id' => 'otorisasi-gate',
        'title' => '3. Otorisasi Fleksibel (Developer Preference)',
        'desc' => 'Vibe UI tidak memaksakan struktur role atau model user tertentu. Hak akses pengelolaan tema global sepenuhnya dikendalikan lewat <strong>Laravel Gate</strong> standar sesuai arsitektur proyek Anda.',
        'provider_note' => 'Daftarkan Gate di <code>app/Providers/AppServiceProvider.php</code> untuk membatasi siapa yang dapat menyimpan tema global:',
        'config_note' => 'Lalu tentukan nama gate serta mode penyimpanan default pada <code>config/vibe.php</code>:',
    ],

    'service' => [
        'id' => 'layanan-programatik',
        'title' => '4. Penggunaan Programatik (ThemeService)',
        'desc' => 'Manipulasi tema global secara langsung dari controller, seeder, atau perintah Artisan:',
    ],

    'endpoints' => [
        'id' => 'http-endpoints',
        'title' => '5. Rute & HTTP Endpoints',
        'desc' => 'Endpoint API bawaan yang didaftarkan oleh <code>VibeServiceProvider</code> untuk membaca, menyimpan, mengubah mode, atau mereset tema global:',
        'columns' => [
            'method' => 'Metode',
            'url' => 'URL',
            'name' => 'Nama Rute',
            'desc' => 'Deskripsi',
        ],
        'rows' => [
            ['GET', 'info', '/vibe-api/theme/global', 'vibe.theme.global.show', 'Mengambil data tema global, metode simpan aktif, dan status izin pengguna saat ini.'],
            ['POST', 'success', '/vibe-api/theme/global', 'vibe.theme.global.save', 'Menyimpan tokens dan string CSS ke database serta memperbarui cache.'],
            ['POST', 'success', '/vibe-api/theme/global/storage-mode', 'vibe.theme.global.storage-mode', 'Menyimpan pilihan metode penyimpanan tema (<code>hybrid</code>, <code>local_only</code>, <code>global_only</code>).'],
            ['POST', 'destructive', '/vibe-api/theme/global/reset', 'vibe.theme.global.reset', 'Menghapus tema kustom global dan membersihkan cache server.'],
        ],
    ],
];
