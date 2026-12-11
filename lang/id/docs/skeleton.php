<?php

return [
    'title' => 'Skeleton',
    'badge' => 'Komponen',
    'group' => 'Komponen UI',
    'description' => 'Placeholder animasi pemuatan aksesibel (`aria-busy="true"`) untuk baris teks, avatar, kartu profil, tombol, serta blok persegi kustom.',

    'hero_preview' => [
        'title' => 'Preset Placeholder Pemuatan',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Tersedia bawaan di Vibe UI; publikasikan template Blade kapan saja bila perlu disesuaikan:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Penggunaan',
        'desc' => 'Gunakan `<vibe:skeleton />` dengan `variant`, `lines`, atau ukuran CSS eksplisit selagi data asinkron dimuat.',
        'blade_title' => 'resources/views/example.blade.php',
    ],

    'variants' => [
        'title' => 'Varian Bentuk (`text`, `circle`, `rect`, `button`, `card`)',
        'desc' => 'Pilih preset bentuk untuk avatar lingkaran, spanduk persegi, tombol aksi, serta komposisi kartu profil lengkap.',
        'preview_title' => 'Seluruh Varian Bentuk Bawaan',
    ],

    'lines' => [
        'title' => 'Blok Teks Multi-Baris & Ukuran Kustom',
        'desc' => 'Tambahkan `lines="3"` untuk lebar baris bervariasi otomatis (`w-full`, `w-11/12`, `w-2/3`), atur `width`/`height` eksplisit, ubah `rounded`, atau matikan shimmer dengan `:animated="false"`.',
        'preview_title' => 'Baris Bertingkat, Dimensi & Mode Statis',
        'multi_heading' => '3 Baris Teks Bertingkat',
        'custom_heading' => 'Dimensi Kustom & Statis (animated=false)',
    ],

    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Daftar lengkap prop terverifikasi dari `resources/views/vibe/skeleton/index.blade.php`.',
        'main_title' => 'Props <vibe:skeleton>',
        'main_props' => [
            ['variant', "'text' | 'circle' | 'avatar' | 'rect' | 'card' | 'button'", "'text'", 'Bentuk preset placeholder (`card` merender avatar + 2 baris header + 3 baris isi).'],
            ['lines', 'int', '1', 'Jumlah baris teks bertingkat ketika `variant="text"`.'],
            ['width', 'string | null', 'null', 'Nilai CSS `width` inline opsional (mis. `"12rem"` atau `"60%"`).'],
            ['height', 'string | null', 'null', 'Nilai CSS `height` inline opsional (mis. `"140px"`).'],
            ['rounded', 'string | null', 'null', 'Class radius Tailwind pengganti bawaan varian (`rounded-full`, `rounded-xl`, dll.).'],
            ['animated', 'bool', 'true', 'Mengaktifkan animasi shimmer pemuatan (`vibe-skeleton-animated`).'],
            ['class', 'string | null', 'null', 'Class Tailwind tambahan yang digabung pada wadah akar skeleton.'],
        ],
    ],
];
