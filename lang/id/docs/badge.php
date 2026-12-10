<?php

return [
    'title' => 'Badge',
    'badge' => 'Komponen',
    'group' => 'Komponen UI',
    'description' => 'Lencana status serbaguna dengan 9 varian visual, 5 skala ukuran proporsional (`xs`–`xl`), titik berdenyut, imbuhan prefix/suffix, animasi, chip dapat ditutup, dan tautan `wire:navigate`.',

    'hero_preview' => [
        'title' => 'Pratinjau Badge',
        'live' => 'Live Production',
        'version' => '2.4.0',
        'tag' => 'Laravel 12',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Sudah tersedia otomatis di Vibe UI; publikasikan template Blade komponen ini kapan saja bila butuh penyesuaian langsung:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Cara Penggunaan',
        'desc' => 'Render `<vibe:badge>` di view Blade mana saja. Default menggunakan `variant="default"` dan `size="md"`.',
        'blade_title' => 'resources/views/example.blade.php',
        'label' => 'Badge',
    ],

    'variants' => [
        'title' => 'Varian (Variants)',
        'desc' => 'Gunakan `variant` untuk memilih gaya dasar (`default`, `primary`, `secondary`, `outline`, `ghost`) maupun status semantik (`destructive`, `success`, `warning`, `info`).',
        'preview_title' => 'Varian Badge',
        'core_heading' => 'Core Variants',
        'semantic_heading' => 'Semantic Variants',
        'items' => [
            'default' => 'Default',
            'primary' => 'Primary',
            'secondary' => 'Secondary',
            'outline' => 'Outline',
            'ghost' => 'Ghost',
            'destructive' => 'Destruktif',
            'success' => 'Sukses',
            'warning' => 'Peringatan',
            'info' => 'Info',
        ],
    ],

    'sizes' => [
        'title' => 'Ukuran (Sizes)',
        'desc' => 'Gunakan `size` untuk memilih 5 skala (`xs`, `sm`, `md` default, `lg`, `xl`) yang menskalakan tinggi, padding, huruf, titik, dan ikon secara proporsional.',
        'preview_title' => 'Ukuran Badge (xs–xl)',
    ],

    'pill' => [
        'title' => 'Rounded / Pill',
        'desc' => 'Tambahkan class Tailwind `class="rounded-full"` untuk membuat badge pil tanpa atribut tambahan.',
        'preview_title' => 'Badge Pill (rounded-full)',
        'primary' => 'Primary Pill',
        'secondary' => 'Secondary Pill',
        'success' => 'Success Pill',
        'warning' => 'Warning Pill',
    ],

    'dot' => [
        'title' => 'Titik Status & Pulse',
        'desc' => 'Aktifkan `dot` untuk menampilkan titik indikator semantik, dan gabungkan dengan `dotPulse` untuk efek ping radar terus-menerus.',
        'preview_title' => 'Status Dot & Animasi Pulse',
        'online' => 'Online',
        'away' => 'Sibuk',
        'offline' => 'Offline',
        'maintenance' => 'Pemeliharaan',
    ],

    'animation' => [
        'title' => 'Animasi Badge',
        'desc' => 'Tambahkan efek denyut cincin via `pulse` (`animation="pulse"`) atau keyframe lewat `animation` (`"pop"`, `"bounce"`, `"shake"`, `"wobble"`).',
        'preview_title' => 'Animasi Pulse & Keyframe',
        'live' => 'LIVE STREAM',
        'active' => 'Sistem Aktif',
        'new_tag' => 'Fitur Baru',
    ],

    'icons_addons' => [
        'title' => 'Ikon, Prefix & Suffix',
        'desc' => 'Teruskan slot `#icon` atau `#trailingIcon` untuk SVG kustom, maupun string `prefix` dan `suffix` untuk satuan/versi.',
        'preview_title' => 'Ikon & Imbuhan Teks',
        'featured' => 'Unggulan',
        'verified' => 'Terverifikasi',
    ],

    'dismissible' => [
        'title' => 'Badge Dapat Ditutup',
        'desc' => 'Aktifkan `dismissible` untuk menampilkan tombol tutup aksesibel yang menghapus badge saat diklik.',
        'preview_title' => 'Chip Dismissible Interaktif',
    ],

    'link' => [
        'title' => 'Sebagai Link',
        'desc' => 'Teruskan `href` untuk merender elemen tautan `<a>` bergaya badge dengan navigasi SPA otomatis via `wire:navigate`.',
        'preview_title' => 'Badge Tautan (href)',
        'changelog' => 'Lihat Changelog v2.4',
    ],

    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Daftar lengkap prop dan slot yang diverifikasi langsung dari `resources/views/vibe/badge/index.blade.php`.',
        'main_title' => '<vibe:badge> Props',
        'slots_title' => 'Slots',
        'main_props' => [
            ['variant', "'default' | 'primary' | 'secondary' | 'outline' | 'ghost' | 'destructive' | 'danger' | 'success' | 'warning' | 'info'", "'default'", 'Palet warna dan gaya visual (`danger` adalah alias `destructive`).'],
            ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Skala tinggi, padding, tipografi, ikon, dan titik status.'],
            ['icon', 'string | null', 'null', 'Prop cadangan ikon depan (atau gunakan slot bernama `#icon`).'],
            ['trailingIcon', 'string | null', 'null', 'Prop cadangan ikon belakang (atau gunakan slot `#trailingIcon`).'],
            ['prefix', 'string | null', 'null', 'Teks awalan sebelum `$slot` saat `#icon` tidak digunakan.'],
            ['suffix', 'string | null', 'null', 'Teks akhiran setelah `$slot` saat `#trailingIcon` tidak digunakan.'],
            ['dot', 'bool', 'false', 'Menampilkan titik indikator status semantik di sisi kiri.'],
            ['dotPulse', 'bool', 'false', 'Menambahkan animasi ping berdenyut pada titik indikator status.'],
            ['pulse', 'bool', 'false', 'Menerapkan animasi penekanan berkala `.animate-vibe-pulse`.'],
            ['animation', "'pulse' | 'pop' | 'bounce' | 'shake' | 'wobble' | false", 'false', 'Preset keyframe animasi atensi pada badge.'],
            ['dismissible', 'bool', 'false', 'Menampilkan tombol tutup aksesibel (`@click.stop`) untuk menghapus badge.'],
            ['href', 'string | null', 'null', 'Merender badge sebagai tautan `<a href>` dengan efek klik.'],
            ['navigate', 'bool | null', 'null', 'Mengontrol `wire:navigate` pada tautan badge; aktif otomatis untuk URL internal.'],
            ['class', 'string | null', 'null', 'Utility Tailwind tambahan lewat `twMerge` (gunakan `rounded-full` untuk pil).'],
        ],
        'slots' => [
            ['default ($slot)', 'Label teks utama atau konten sebaris di dalam badge.'],
            ['icon', 'Slot bernama untuk menyisipkan ikon SVG di sisi kiri.'],
            ['trailingIcon', 'Slot bernama untuk menyisipkan ikon SVG di sisi kanan.'],
        ],
    ],
];
