<?php

return [
    'title' => 'Avatar',
    'badge' => 'Komponen',
    'group' => 'Komponen UI',
    'description' => 'Avatar profil yang menampilkan foto, ekstraksi inisial otomatis dari `name`, pewarnaan hash deterministik `auto`, titik status kehadiran, serta tumpukan grup `<vibe:avatar.group>`.',

    'hero_preview' => [
        'title' => 'Pratinjau Avatar',
        'team' => 'Tim Engineering',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Tersedia otomatis di Vibe UI; publikasikan template Blade avatar dan group kapan saja bila diperlukan:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Cara Penggunaan',
        'desc' => 'Teruskan `src` untuk foto, `name` untuk ekstraksi inisial otomatis, `initials` eksplisit, ikon kustom di `$slot`, atau kosongkan untuk siluet default.',
        'blade_title' => 'resources/views/example.blade.php',
    ],

    'basic_usage' => [
        'title' => 'Fallback & Ekstraksi Inisial',
        'desc' => 'Beralih mulus ketika `src` kosong/gagal menuju `initials`, karakter otomatis dari `name`, ikon SVG kustom, atau siluet default.',
        'preview_title' => 'Foto, Inisial Nama Otomatis, Ikon Slot & Siluet',
        'image_label' => 'Foto Profil',
        'name_label' => 'Inisial Otomatis (name)',
        'custom_icon_label' => 'Ikon Slot',
        'fallback_label' => 'Siluet Default',
    ],

    'sizes' => [
        'title' => 'Ukuran (Sizes)',
        'desc' => 'Pilih 6 skala dimensi proporsional mulai dari `xs` (24px) hingga `2xl` (64px) dengan default `md` (40px).',
        'preview_title' => 'Ukuran Avatar (xs–2xl)',
    ],

    'shapes' => [
        'title' => 'Bentuk Sudut (Shapes)',
        'desc' => 'Pilih `circle` (default `rounded-full`), `rounded` (`rounded-md`), atau `square` (`rounded-lg`); posisi indikator status menyesuaikan bentuk secara otomatis.',
        'preview_title' => 'Geometri Sudut Avatar',
    ],

    'indicators' => [
        'title' => 'Indikator Status Kehadiran',
        'desc' => 'Sematkan `indicator` (`online`, `busy`, `away`, `offline`) lengkap dengan ring pemisah kontras latar belakang.',
        'preview_title' => 'Titik Status Kehadiran',
        'online' => 'Online',
        'busy' => 'Sibuk',
        'away' => 'Pergi',
        'offline' => 'Offline',
    ],

    'colors' => [
        'title' => 'Palet Warna Inisial & Auto Hash',
        'desc' => 'Pilih 7 palet semantik (`blue`, `green`, `red`, `purple`, `yellow`, `pink`, `orange`) atau gunakan `color="auto"` untuk hash deterministik CRC32 dari `initials`/`alt`.',
        'preview_title' => 'Palet Warna & Hash Otomatis',
    ],

    'group_sec' => [
        'title' => 'Avatar Group (<vibe:avatar.group>)',
        'desc' => 'Susun avatar anggota tim secara bertumpuk lewat `<vibe:avatar.group>` dengan ring pembatas, batas `limit`, lencana sisa (`+N`), serta kontrol `overlap`.',
        'preview_title' => 'Tumpukan Bertumpuk & Mode Renggang',
        'sample_team' => 'Bertumpuk dengan Counter (+5)',
        'spaced_team' => 'Mode Renggang (:overlap="false")',
    ],

    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Prop dan slot akurat yang diverifikasi dari `resources/views/vibe/avatar/index.blade.php` dan `group.blade.php`.',
        'avatar_title' => '<vibe:avatar> Props',
        'group_title' => '<vibe:avatar.group> Props',
        'slots_title' => 'Slots',
        'avatar_props' => [
            ['src', 'string | null', 'null', 'URL foto profil (path kosong `/storage` otomatis ditangani sebagai fallback).'],
            ['alt', 'string', "''", 'Teks `alt` aksesibilitas gambar (otomatis memakai `name` bila kosong).'],
            ['name', 'string | null', 'null', 'Nama lengkap untuk mengekstrak 2 huruf inisial kapital dan mengisi `alt`.'],
            ['initials', 'string | null', 'null', 'Teks inisial eksplisit yang menimpa hasil ekstraksi `name`.'],
            ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl'", "'md'", 'Skala lebar/tinggi avatar (24px hingga 64px) beserta ukuran indikatornya.'],
            ['shape', "'circle' | 'rounded' | 'square'", "'circle'", 'Bentuk sudut avatar: `rounded-full`, `rounded-md`, atau `rounded-lg`.'],
            ['indicator', "'online' | 'busy' | 'away' | 'offline' | null", 'null', 'Titik status kehadiran di kanan bawah (circle) atau kanan atas (square/rounded).'],
            ['color', "'auto' | 'blue' | 'green' | 'red' | 'purple' | 'yellow' | 'pink' | 'orange' | null", 'null', 'Palet latar inisial (`auto` memakai hash deterministik; `null` memakai `bg-secondary`).'],
        ],
        'group_props' => [
            ['limit', 'int | null', 'null', 'Jumlah maksimum `<vibe:avatar>` yang terlihat sebelum sisa avatar disembunyikan.'],
            ['total', 'int | null', 'null', 'Total anggota keseluruhan untuk menampilkan lencana sisa `+N` saat `total > limit`.'],
            ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl'", "'md'", 'Ukuran bersama untuk lencana overflow grup (`--avatar-dim`).'],
            ['overlap', 'bool', 'true', 'Menerapkan jarak saling tumpang `-space-x-3` saat `true`, atau `gap-2` saat `false`.'],
        ],
        'slots' => [
            ['default ($slot)', 'Markup/ikon fallback kustom di `<vibe:avatar>`, atau kumpulan item `<vibe:avatar>` di `<vibe:avatar.group>`.'],
        ],
    ],
];
