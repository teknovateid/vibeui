<?php

return [
    'title' => 'QR Code',
    'badge' => 'Komponen',
    'group' => 'Display',
    'description' => 'Renderer QR Code vektor berstandar ISO/IEC 18004 mandiri (`<vibe:display.qrcode>`). Menghasilkan matriks SVG tajam yang siap dipindai kamera ponsel dan aplikasi autentikator tanpa dependensi eksternal.',

    // Hero Preview
    'hero_preview' => [
        'title' => 'Pratinjau QR Code',
        'label' => 'Pindai untuk membuka Vibe UI',
    ],

    // Installation
    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Sudah tersedia otomatis saat memasang Vibe UI; publikasikan template Blade Display dan engine QR mandiri ke aplikasi Anda kapan saja:',
        'cli_title' => 'Terminal',
    ],

    // Usage
    'usage' => [
        'title' => 'Cara Penggunaan',
        'desc' => 'Render `<vibe:display.qrcode>` dengan teks, URL, atau skema URI melalui `value`. Secara default memakai `size="180"`, `level="M"`, dan `margin="2"`.',
        'blade_title' => 'resources/views/example.blade.php',
    ],

    // Example 1: Size & Error Correction
    'sizes' => [
        'title' => 'Ukuran & Koreksi Error',
        'desc' => 'Sesuaikan dimensi piksel lewat `size` serta pilih tingkat toleransi kerusakan Reed-Solomon via `level` (`L`, `M`, `Q`, atau `H`).',
        'preview_title' => 'Variasi Ukuran & Level Koreksi Error',
        'compact_label' => '120px · Level L',
        'standard_label' => '160px · Level M',
        'high_label' => '200px · Level H',
    ],

    // Example 2: 2FA / TOTP Format
    'totp' => [
        'title' => 'Two-Factor Authentication (2FA / TOTP)',
        'desc' => 'Untuk aplikasi autentikator seperti Google Authenticator, Authy, atau 1Password, format isi `value` dengan skema URI `otpauth://totp/` dan `level="M"` atau lebih tinggi.',
        'preview_title' => 'Format URI Autentikator 2FA',
        'scan_label' => 'Pindai dengan Google Authenticator',
    ],

    // Example 3: Export Actions (Download & Copy)
    'actions' => [
        'title' => 'Tombol Unduh & Salin',
        'desc' => 'Aktifkan `:downloadable="true"` untuk menampilkan tombol ekspor PNG serta SVG, dan `:copyable="true"` untuk menyalin isi teks payload ke clipboard.',
        'preview_title' => 'QR Code dengan Toolbar Aksi',
        'label' => 'Teknovate Solusi Digital',
    ],

    // Example 4: Brand Colors & Quiet Margin
    'colors' => [
        'title' => 'Warna Brand & Quiet Margin',
        'desc' => 'Kustomisasi warna modul (`color`), warna latar (`background`, termasuk `transparent`), serta ketebalan zona tenang tepi (`margin`) sesuai palet merek Anda.',
        'preview_title' => 'Palet Warna Kustom & Margin',
        'indigo_label' => 'Tema Indigo · margin="3"',
        'slate_label' => 'Kontras Slate · margin="4"',
    ],

    // Example 5: Interactive Playground
    'playground' => [
        'title' => 'Generator Interaktif',
        'desc' => 'Ubah teks payload, dimensi piksel, atau level koreksi error di bawah ini menggunakan binding Alpine reaktif (`x-bind:value`, `x-bind:size`, `x-bind:level`).',
        'preview_title' => 'Playground QR Code Reaktif',
        'scan_label' => 'Pindai dengan kamera smartphone',
        'input_label' => 'Konten Teks / Tautan URL',
        'input_placeholder' => 'Masukkan URL atau teks payload...',
        'size_label' => 'Dimensi Ukuran (Px)',
        'level_label' => 'Tingkat Koreksi Error',
        'sizes' => [
            '140' => '140 px (Kecil)',
            '180' => '180 px (Standar)',
            '220' => '220 px (Besar)',
        ],
        'levels' => [
            'L' => 'L — Rendah (~7%)',
            'M' => 'M — Sedang (~15%)',
            'Q' => 'Q — Kuartil (~25%)',
            'H' => 'H — Tinggi (~30%)',
        ],
        'info_title' => 'Render Vektor SVG Langsung',
        'info_desc' => 'Setiap modul digambar memakai geometri vektor SVG tajam tanpa buram piksel, siap untuk layar retina, unduhan SVG/PNG, maupun cetak resolusi tinggi.',
    ],

    // API Reference
    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Referensi lengkap props Blade `<vibe:display.qrcode>`, helper JavaScript `window.VibeQrCode`, serta event siklus hidup.',
        'main_title' => 'Props <vibe:display.qrcode>',
        'main_props' => [
            ['value', 'string', "''", 'Payload teks, URL, atau skema URI yang dikodekan ke matriks QR. Mendukung `x-bind:value` reaktif atau properti DOM `.value`.'],
            ['size', 'int | string', '180', 'Dimensi lebar dan tinggi persegi QR Code dalam piksel. Mendukung `x-bind:size` reaktif.'],
            ['level', "'L' | 'M' | 'Q' | 'H'", "'M'", "Tingkat toleransi error ISO/IEC 18004: `'L'` (~7%), `'M'` (~15%), `'Q'` (~25%), atau `'H'` (~30%). Mendukung `x-bind:level`."],
            ['color', 'string', "'#000000'", 'Warna isian modul gelap QR Code (hex atau warna CSS).'],
            ['background', 'string', "'#ffffff'", "Warna latar di balik modul (hex, warna CSS, atau `'transparent'`)."],
            ['margin', 'int | string', '2', 'Ketebalan batas zona tenang (`quiet zone`) luar dalam satuan modul QR.'],
            ['downloadable', 'bool', 'false', 'Menampilkan tombol ekspor PNG dan SVG pada bilah aksi di bawah QR Code.'],
            ['copyable', 'bool', 'false', 'Menampilkan tombol salin pada bilah aksi untuk menyalin `value` ke clipboard.'],
            ['label', 'string | null', 'null', 'Keterangan singkat yang ditampilkan tepat di bawah matriks QR Code.'],
            ['id', 'string | null', 'null', 'ID DOM opsional pada elemen pembungkus luar (otomatis menghasilkan `vibe-qr-*` jika dikosongkan).'],
        ],
        'helpers_title' => 'Helper JavaScript window.VibeQrCode',
        'helpers_headers' => [
            'method' => 'Metode',
            'returns' => 'Keluaran',
            'description' => 'Deskripsi',
        ],
        'helpers' => [
            ['VibeQrCode.renderSvg(text, options?)', 'string', 'Menghasilkan string vektor `<svg>` tajam menggunakan opsi `{ size, level, color, background, margin }`.'],
            ['VibeQrCode.generateMatrix(text, level?)', 'QRCodeModel', 'Membangun matriks QR ISO/IEC 18004 (`getModuleCount()`, `isDark(r, c)`).'],
            ['VibeQrCode.downloadSvg(svgHtml, filename?)', 'void', 'Mengunduh string markup SVG sebagai berkas `.svg` (default `qrcode.svg`).'],
            ['VibeQrCode.downloadPng(svgHtml, size?, filename?)', 'void', 'Merender SVG ke `<canvas>` di memori lalu mengunduh berkas PNG (`qrcode.png`).'],
        ],
        'events_title' => 'Event',
        'events' => [
            ['vibe-qrcode-ready', 'none', 'Dikirim pada `window` setelah engine mandiri `VibeQrCode` selesai diinisialisasi.'],
        ],
    ],
];
