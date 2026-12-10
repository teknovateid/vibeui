<?php

return [
    'title' => 'Highlight',
    'badge' => 'Komponen',
    'group' => 'Komponen UI',
    'description' => 'Blok penyorotan sintaks kode bertenaga Highlight.js dengan deteksi otomatis perintah Bash/CLI, nomor baris anti-seleksi (`lineNumbers`), tombol salin `<vibe:button>` interaktif, header nama berkas, batas tinggi, dan pembungkusan baris.',

    'hero_preview' => [
        'title' => 'Pratinjau Highlight',
        'file_title' => 'routes/api.php',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Tersedia bawaan pada Vibe UI; publish template Highlight yang dapat dimodifikasi kapan saja:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Penggunaan Dasar',
        'desc' => 'Tentukan `language` (atau `lang`) dan kirim kode melalui `:code="$snippet"` atau di dalam slot konten default.',
        'blade_title' => 'resources/views/example.blade.php',
    ],

    'basic_usage' => [
        'title' => 'Penyorotan Sintaks Multi-Bahasa',
        'desc' => 'Mendukung `php`, `blade`, `javascript`, `typescript`, `bash`, `css`, `json`, `sql`, dan puluhan bahasa Highlight.js lengkap dengan kontras adaptif mode terang/gelap.',
        'preview_title' => 'Sintaks Layanan PHP & Blade',
    ],

    'titles_terminal' => [
        'title' => 'Judul Berkas & Deteksi Terminal Otomatis',
        'desc' => 'Isi `title` (atau `filename`) untuk menampilkan path file pada bilah atas, atau biarkan kosong untuk perintah CLI (`php artisan`, `npm`, `composer`, `git`) agar otomatis terdeteksi sebagai **Bash Terminal**.',
        'preview_title' => 'Judul File & Blok Terminal Otomatis',
    ],

    'line_numbers' => [
        'title' => 'Nomor Baris Anti-Seleksi (`lineNumbers`)',
        'desc' => 'Aktifkan `:lineNumbers="true"` (atau alias `lines`) untuk menampilkan indeks baris di sisi kiri yang otomatis diabaikan saat pengguna menyalin teks.',
        'preview_title' => 'Blok Kode dengan Nomor Baris',
    ],

    'copy_and_badges' => [
        'title' => 'Mode Tanpa Header & Badge Kustom',
        'desc' => 'Atur `:header="false"` untuk menampilkan tombol salin mengambang saja, matikan tombol via `:copyable="false"`, atau ganti teks badge melalui `badge`.',
        'preview_title' => 'Tombol Salin Mengambang & Badge Kustom',
    ],

    'height_wrap' => [
        'title' => 'Batas Tinggi Gulir & Pembungkusan Baris (`maxHeight`, `wrap`)',
        'desc' => 'Batasi tinggi area kode dengan `maxHeight="200"` agar log panjang tetap rapi di-scroll, atau gunakan `wrap` agar baris panjang otomatis turun tanpa scrollbar horizontal.',
        'preview_title' => 'Kontainer Gulir & Baris Terbungkus',
    ],

    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Props yang diverifikasi langsung dari `resources/views/vibe/highlight/index.blade.php`.',
        'main_title' => 'Props <vibe:highlight>',
        'main_props' => [
            ['code', 'string | null', 'null', 'String kode sumber yang disorot (menggunakan isi default `$slot` jika kosong).'],
            ['language', 'string | null', 'Deteksi otomatis', 'Nama bahasa pemrograman (`php`, `blade`, `javascript`, `bash`, `json`, `sql`, `tsx`, dll.).'],
            ['lang', 'string | null', 'null', 'Alias singkat untuk `language`.'],
            ['title', 'string | null', 'null', 'Judul atau alamat path berkas yang ditampilkan pada header atas.'],
            ['filename', 'string | null', 'null', 'Alias semantik untuk `title`.'],
            ['icon', 'string | null', 'null', 'String SVG kustom menggantikan ikon bahasa/terminal default pada header.'],
            ['theme', 'string', "'vibe'", 'Skema tema warna sintaks Highlight.js yang diterapkan pada token kode.'],
            ['copyable', 'bool', 'true', 'Menampilkan tombol salin ikon ke clipboard dengan konfirmasi centang.'],
            ['lineNumbers', 'bool', 'false', 'Menampilkan nomor baris tidak terseleksi di margin kiri blok kode.'],
            ['lines', 'bool | null', 'null', 'Alias singkat untuk `lineNumbers`.'],
            ['wrap', 'bool', 'false', 'Membungkus baris kode panjang agar turun baris otomatis alih-alih menggulir horizontal.'],
            ['maxHeight', 'int | string | null', 'null', 'Membatasi tinggi vertikal area kode (`220` atau `"300px"`) dengan scroll internal.'],
            ['header', 'bool | null', 'true', 'Menampilkan bilah header atas (`false` hanya mengambangkan tombol salin di kanan atas).'],
            ['badge', 'bool | string', 'true', 'Menampilkan badge bahasa di header (`string` menetapkan label teks khusus).'],
        ],
    ],
];
