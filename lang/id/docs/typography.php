<?php

return [
    'seo_title' => 'Sistem Tipografi — Vibe UI',
    'seo_description' => 'Panduan lengkap tipografi Vibe UI: Bunny Fonts (--font-sans), font monospace, skala hierarki teks, warna semantik, .vibe-prose untuk keterbacaan artikel, .vibe-kbd, dan standar aksesibilitas WCAG.',
    'badge' => 'Desain Sistem',
    'group' => 'Panduan & Token',
    'title' => 'Sistem Tipografi',
    'description' => 'Arsitektur tipografi berbasis token Tailwind CSS v4, Bunny Fonts, line-height tanpa satuan, lebar baca ideal 65ch, serta warna teks semantik untuk mode terang maupun gelap.',

    'families' => [
        'id' => 'font-families',
        'title' => '1. Pilihan Font Family & Stack',
        'desc' => 'Vibe UI menyediakan empat pilihan huruf sans-serif modern melalui Bunny Fonts (terhubung langsung dengan <code>--font-sans</code> di Pengaturan Tampilan) beserta stack monospace sistem untuk kode dan metrik numerik.',
        'preview_title' => 'Penguji Font Family Interaktif',
        'specimen_heading' => 'Bangun antarmuka Laravel yang nyaman dibaca.',
        'specimen_body' => 'Tipografi membangun hierarki sebelum warna atau bayangan muncul di layar. Judul yang seimbang, lebar paragraf nyaman, dan bobot isi teks yang ringan membuat halaman dokumentasi serta dashboard mudah dipindai.',
        'mono_sample' => 'php artisan vibe:install --with-auth',
        'config_title' => 'vite.config.js & resources/css/vibe/app.css',
        'fonts' => [
            'Figtree' => 'Font bawaan utama — geometris bersih dan netral untuk UI',
            'Inter' => 'Keterbacaan tinggi (high x-height) untuk tabel dan data padat',
            'Plus Jakarta Sans' => 'Sentuhan humanis hangat untuk judul dan landing page',
            'Outfit' => 'Karakter modern tegas untuk display heading dan angka metrik',
        ],
    ],

    'scale' => [
        'id' => 'type-scale',
        'title' => '2. Skala & Hierarki Tipografi',
        'desc' => 'Skala ukuran konsisten memakai unit <code>rem</code> dan <code>clamp()</code>, <code>line-height</code> tanpa satuan, pembungkusan judul seimbang, dan <code>tabular-nums</code> untuk angka sejajar.',
        'preview_title' => 'Skala Tipografi & Tabular Numbers',
        'roles' => [
            'display' => ['label' => 'Display Hero', 'sample' => 'Bangun antarmuka yang konsisten.', 'meta' => 'clamp(2rem, 1.5rem + 1.8vw, 3rem) · bold · tracking-tight · text-balance'],
            'h1' => ['label' => 'Judul Halaman (H1)', 'sample' => 'Arsitektur Sistem Desain', 'meta' => 'text-3xl sm:text-4xl · bold · tracking-tight · text-balance'],
            'h2' => ['label' => 'Judul Bagian (H2)', 'sample' => 'Panduan Komponen & Penggunaan', 'meta' => 'text-xl sm:text-2xl · bold · tracking-tight · scroll-margin'],
            'h3' => ['label' => 'Subbagian (H3)', 'sample' => 'Aturan Surface & Kontras', 'meta' => 'text-base sm:text-lg · semibold'],
            'lead' => ['label' => 'Paragraf Pengantar (.vibe-lead)', 'sample' => 'Perkenalkan halaman dan konsep dengan paragraf pengantar selebar maksimal 65ch dan tinggi baris 1.65 yang nyaman di mata.', 'meta' => '.vibe-lead · clamp(1rem, +0.2vw, 1.125rem) · max-w-[65ch]'],
            'body' => ['label' => 'Teks Utama (Body Default)', 'sample' => 'Teks dokumentasi dan konten aplikasi memakai bobot normal 400 (font-normal) agar penekanan bold serta judul terlihat tegas.', 'meta' => 'text-sm / text-base · font-normal · leading-relaxed'],
            'caption' => ['label' => 'Caption & Metadata', 'sample' => 'Diperbarui 2 jam lalu · v1.4.0 · Baseline Widely Available', 'meta' => 'text-xs · text-muted-foreground'],
        ],
        'tabular_label' => 'Perbandingan Angka Tabular',
        'tabular_proportional' => 'Proporsional (bergeser)',
        'tabular_aligned' => 'Tabular (tabular-nums)',
    ],

    'colors' => [
        'id' => 'semantic-colors',
        'title' => '3. Warna Teks Semantik',
        'desc' => 'Selalu pasangkan teks dengan token warna semantik alih-alih warna literal agar rasio kontras tetap aman di mode Terang, Gelap, maupun Kontras Tinggi.',
        'items' => [
            ['class' => 'text-foreground', 'token' => '--foreground', 'desc' => 'Judul utama, label kontrol, dan teks penting'],
            ['class' => 'text-card-foreground', 'token' => '--card-foreground', 'desc' => 'Teks utama di dalam kartu dan panel'],
            ['class' => 'text-muted-foreground', 'token' => '--muted-foreground', 'desc' => 'Paragraf deskripsi, petunjuk input, dan caption'],
            ['class' => 'text-primary', 'token' => '--primary', 'desc' => 'Tautan teks sebaris dan aksen utama'],
            ['class' => 'text-success', 'token' => '--success', 'desc' => 'Metrik positif, status terverifikasi, dan notifikasi sukses'],
            ['class' => 'text-warning', 'token' => '--warning', 'desc' => 'Peringatan ringan dan indikator ambang batas'],
            ['class' => 'text-destructive', 'token' => '--destructive', 'desc' => 'Pesan validasi error dan aksi destruktif'],
            ['class' => 'text-info', 'token' => '--info', 'desc' => 'Catatan bantuan dan judul callout informasi'],
        ],
    ],

    'prose' => [
        'id' => 'vibe-prose',
        'title' => '4. Keterbacaan Artikel (.vibe-prose) & Elemen Sebaris',
        'desc' => 'Bungkus konten artikel panjang, dokumentasi, atau hasil rich editor dengan kelas <code>.vibe-prose</code> untuk mendapatkan ritme paragraf, batas lebar <code>65ch</code>, kode sebaris, kutipan, daftar, dan tombol pintasan <code>.vibe-kbd</code> secara otomatis.',
        'preview_title' => 'Tata Letak Artikel dengan .vibe-prose & .vibe-kbd',
        'sample_h2' => 'Dokumentasi Nyaman Dibaca Secara Bawaan',
        'sample_p1' => 'Tambahkan <code>class="vibe-prose"</code> pada wadah artikel agar Anda tidak perlu mengulang kelas jarak berulang kali. Token seperti <code>--font-sans</code> dan pintasan <kbd>Ctrl</kbd> + <kbd>K</kbd> otomatis tampil rapi.',
        'sample_blockquote' => 'Tipografi yang baik mengurangi beban kognitif: batasi panjang baris di rentang 60–75 karakter, seimbangkan baris judul, dan hormati pengaturan zoom pengguna.',
        'sample_list_1' => 'Nilai <strong>line-height: 1.65</strong> tanpa satuan ikut berskala rapi di semua ukuran teks.',
        'sample_list_2' => 'Gunakan <a href="#semantic-colors">token warna semantik</a> agar kontras mode gelap otomatis terjaga.',
        'sample_list_3' => 'Pakai kelas <code>tabular-nums</code> pada tabel keuangan dan kolom metrik.',
    ],

    'accessibility' => [
        'id' => 'readability-accessibility',
        'title' => '5. Praktik Terbaik WCAG & Web Modern',
        'desc' => 'Aturan keterbacaan yang diterapkan secara konsisten di seluruh CSS Vibe UI:',
        'callout_title' => 'Standar Aksesibilitas Tipografi',
        'callout_items' => [
            'Gunakan satuan <strong>rem</strong> dan <strong>clamp()</strong> untuk ukuran huruf (hindari <code>px</code> statis) dengan batas maksimum &le; 2,5&times; minimum agar zoom peramban hingga 200%+ tetap berfungsi (WCAG 1.4.4).',
            'Hindari properti <code>height</code> / <code>block-size</code> tetap pada tombol, badge, atau kotak teks — gunakan <code>min-block-size</code> agar teks tetap muat saat spasi huruf diperbesar (WCAG 1.4.12).',
            'Batasi lebar baris artikel di kisaran ~<code>65ch</code> dengan <code>text-wrap: pretty</code> pada paragraf dan <code>text-wrap: balance</code> pada judul.',
            'Pertahankan bobot standar <code>font-normal</code> (400) pada <code>&lt;body&gt;</code> agar penekanan <code>&lt;strong&gt;</code> dan heading langsung terlihat menonjol.',
        ],
    ],

    'reference' => [
        'id' => 'props-reference',
        'title' => '6. Referensi Token & Utilitas Tipografi',
        'desc' => 'Variabel CSS dan kelas utilitas bawaan di <code>app.css</code> serta <code>vibe.css</code>:',
        'headers' => ['Token / Kelas', 'Sumber', 'Nilai Default', 'Deskripsi'],
        'rows' => [
            ['--font-sans', 'app.css', 'Figtree stack', 'Font UI utama yang otomatis berubah saat pengguna memilih font di Appearance Settings.'],
            ['.vibe-prose', 'vibe.css', '65ch / 1.65 lh', 'Menata heading, paragraf, tautan, daftar, blockquote, kode sebaris, dan kbd.'],
            ['.vibe-lead', 'vibe.css', 'clamp(1rem..1.125rem)', 'Paragraf pengantar hero/artikel dengan lebar baca optimal 65ch.'],
            ['.vibe-code-inline', 'vibe.css', '0.85em mono', 'Utilitas kode sebaris mandiri saat berada di luar wadah .vibe-prose.'],
            ['.vibe-kbd', 'vibe.css', 'min-h 1.35rem', 'Badge tombol keyboard taktil untuk menampilkan pintasan seperti Ctrl + K.'],
            ['tabular-nums', 'Tailwind v4', 'font-variant-numeric', 'Menyejajarkan lebar setiap digit angka secara vertikal di kartu dan tabel.'],
        ],
    ],
];
