<?php

return [
    'title' => 'Separator',
    'badge' => 'Komponen',
    'group' => 'Komponen UI',
    'description' => 'Garis pemisah horizontal dan vertikal aksesibel dengan dukungan label teks di tengah untuk formulir, kartu autentikasi, dan bilah alat ringkas.',

    'hero_preview' => [
        'title' => 'Pemisah Horizontal, Berlabel & Vertikal',
        'left' => 'Ringkasan Tagihan',
        'right' => 'Faktur #2048',
        'or' => 'ATAU',
        'save' => 'Simpan Draf',
        'publish' => 'Terbitkan',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Tersedia bawaan di Vibe UI; publikasikan template Blade kapan saja bila perlu disesuaikan:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Penggunaan',
        'desc' => 'Render `<vibe:separator />` langsung di antara blok konten maupun di dalam baris flex.',
        'blade_title' => 'resources/views/example.blade.php',
    ],

    'orientations' => [
        'title' => 'Orientasi Horizontal & Vertikal',
        'desc' => 'Gunakan `orientation="horizontal"` secara default antar-bagian, atau `orientation="vertical"` di dalam baris flex seperti toolbar dan deretan tombol.',
        'preview_title' => 'Pratinjau Orientasi',
        'row_title' => 'Tumpukan Horizontal',
        'toolbar_title' => 'Pembatas Toolbar Vertikal',
        'item_bold' => 'Tebal',
        'item_italic' => 'Miring',
        'item_link' => 'Tautan',
    ],

    'labeled' => [
        'title' => 'Teks Label di Tengah Garis',
        'desc' => 'Berikan atribut `text="..."` atau isi slot untuk membagi garis horizontal di kiri dan kanan teks pemisah ringkas.',
        'preview_title' => 'Atribut Teks & Slot Bawaan',
        'or_continue' => 'Atau lanjutkan dengan',
        'advanced' => 'Pengaturan Lanjutan',
    ],

    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Daftar lengkap prop dan slot terverifikasi dari `resources/views/vibe/separator/index.blade.php`.',
        'main_title' => 'Props <vibe:separator>',
        'slots_title' => 'Slot',
        'main_props' => [
            ['text', 'string | null', 'null', 'Label opsional di tengah garis pemisah horizontal.'],
            ['orientation', "'horizontal' | 'vertical'", "'horizontal'", 'Arah garis pemisah (`vertical` membutuhkan kontainer induk flex).'],
            ['class', 'string | null', 'null', 'Class Tailwind tambahan pada elemen akar `role="separator"`.'],
        ],
        'slots' => [
            ['default ($slot)', 'Konten label alternatif saat prop `text` tidak diisi pada pemisah horizontal.'],
        ],
    ],
];
