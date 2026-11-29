<?php

return [
    'seo_title' => 'Komponen Display QR Code — Vibe UI',
    'seo_description' => 'Dokumentasi dan generator interaktif komponen vibe:display.qrcode untuk menghasilkan QR Code vektor (SVG) tajam yang 100% dapat dipindai.',
    'breadcrumb_display' => 'Display',
    'breadcrumb' => 'QR Code',
    'badge' => 'Komponen Display',
    'sub_badge' => 'ISO/IEC 18004 + Vektor SVG',
    'title' => 'Display QR Code',
    'description' => 'Komponen vektor QR Code mandiri berstandar ISO/IEC 18004. Menghasilkan grafik SVG murni yang tajam di semua layar, 100% dapat dipindai (<em>scannable</em>) oleh kamera ponsel maupun aplikasi autentikator (Google Authenticator, Authy) tanpa dependensi layanan eksternal.',
    'sections' => [
        'playground' => [
            'title' => '1. Generator QR Code Interaktif',
            'desc' => 'Ketik teks atau URL apa pun di bawah ini untuk melihat matriks QR Code berubah seketika:',
            'scan_label' => 'Pindai dengan kamera smartphone',
            'input_label' => 'Konten Teks / Tautan URL',
            'input_placeholder' => 'Masukkan teks atau URL...',
            'size_label' => 'Dimensi Ukuran (Px)',
            'level_label' => 'Tingkat Koreksi Error',
            'info_title' => 'Render Vektor SVG Langsung',
            'info_desc' => 'Setiap modul digambar memakai geometri SVG murni tanpa buram piksel, siap untuk layar retina, ekspor, maupun cetak resolusi tinggi.',
        ],
        'basic' => [
            'title' => '2. Penggunaan Dasar',
            'desc' => 'Tentukan string payload melalui <code>value</code> dan dimensi piksel lewat <code>size</code>:',
            'preview_title' => 'QR Code Tautan Website',
        ],
        'totp' => [
            'title' => '3. Format Two-Factor Authentication (2FA / TOTP)',
            'desc' => 'Untuk aplikasi autentikator seperti Google Authenticator, Authy, atau Microsoft Authenticator, gunakan skema URI <code>otpauth://totp/</code>:',
            'preview_title' => 'Format URI Autentikator 2FA',
            'scan_label' => 'Pindai dengan Google Authenticator',
        ],
        'actions' => [
            'title' => '4. Tombol Aksi (Unduh & Salin)',
            'desc' => 'Aktifkan <code>downloadable</code> untuk tombol ekspor file PNG/SVG dan <code>copyable</code> untuk menyalin isi teks ke clipboard:',
            'preview_title' => 'QR Code dengan Toolbar Ekspor',
            'label' => 'Teknovate Solusi Digital',
        ],
        'colors' => [
            'title' => '5. Kustomisasi Warna & Margin',
            'desc' => 'Sesuaikan warna modul (<code>color</code>) dan latar belakang (<code>background</code>) dengan palet merek Anda:',
            'preview_title' => 'Kustomisasi Warna Brand',
            'label' => 'Tema Indigo Brand',
        ],
        'props' => [
            'title' => '6. Daftar Props & Konfigurasi',
            'desc' => 'Parameter atribut yang didukung oleh komponen <code>&lt;vibe:display.qrcode&gt;</code>:',
        ],
    ],
    'props_items' => [
        ['value', 'string', "''", 'Payload teks, tautan URL, atau skema URI yang dikodekan menjadi QR Code.'],
        ['size', 'int|string', '180', 'Dimensi lebar dan tinggi QR Code dalam piksel (px).'],
        ['level', 'string', "'M'", "Tingkat toleransi error: <code>'L'</code> (7%), <code>'M'</code> (15%), <code>'Q'</code> (25%), <code>'H'</code> (30%)."],
        ['color', 'string', "'#000000'", 'Warna modul hitam QR Code (hex atau warna CSS).'],
        ['background', 'string', "'#ffffff'", "Warna latar QR Code (hex, warna CSS, atau <code>'transparent'</code>)."],
        ['margin', 'int', '2', 'Ketebalan zona tenang (<em>quiet zone</em>) di tepi QR dalam unit modul.'],
        ['downloadable', 'bool', 'false', 'Menampilkan tombol unduh berkas SVG vektor dan PNG raster.'],
        ['copyable', 'bool', 'false', 'Menampilkan tombol salin payload teks ke clipboard.'],
        ['label', 'string|null', 'null', 'Teks keterangan singkat di bawah matriks QR Code.'],
    ],
];
