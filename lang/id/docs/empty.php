<?php

return [
    'title' => 'Empty',
    'badge' => 'Komponen',
    'group' => 'Komponen UI',
    'description' => 'Komponen status data kosong berpusat dengan variasi bingkai, skala ukuran proporsional, preset ikon bawaan, slot `#icon`, dan slot tombol aksi.',

    'hero_preview' => [
        'title' => 'Belum Ada Proyek Cocok',
        'desc' => 'Coba ubah filter pencarian Anda atau buat ruang kerja proyek baru untuk memulai.',
        'create' => 'Buat Proyek',
        'reset' => 'Reset Filter',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Tersedia bawaan di Vibe UI; publikasikan template Blade kapan saja bila diperlukan kustomisasi:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Penggunaan',
        'desc' => 'Render `<vibe:empty>` di dalam tabel kosong, hasil pencarian nihil, maupun kartu onboarding.',
        'blade_title' => 'resources/views/example.blade.php',
        'title_sample' => 'Belum ada data',
        'desc_sample' => 'Data baru pada ruang kerja ini akan tampil di sini.',
    ],

    'variants' => [
        'title' => 'Varian Permukaan & Skala Ukuran',
        'desc' => 'Pilih bingkai `default`, `card`, `dashed`, atau `compact` pada skala ruang `sm`, `md`, maupun `lg`.',
        'preview_title' => 'Status Kosong Card, Dashed & Compact',
        'card_title' => 'Permukaan Card',
        'card_desc' => 'Kontainer terangkat untuk panel utama dasbor.',
        'dashed_title' => 'Bingkai Garis Putus',
        'dashed_desc' => 'Ideal untuk koleksi kosong yang menanti berkas unggahan atau impor.',
        'compact_title' => 'Ringkas Inline',
        'compact_desc' => 'Padding `size="sm"` yang rapat untuk dropdown maupun bilah samping.',
    ],

    'icons_actions' => [
        'title' => 'Preset Ikon Bawaan & Slot Kustom',
        'desc' => 'Gunakan ikon `inbox`, `search`, `folder`, `users`, atau `file`, ganti ikon lewat `#icon`, dan pasang tombol aksi via `#actions`.',
        'preview_title' => 'Preset Ikon & Slot Ikon / Aksi Kustom',
        'users_title' => 'Belum Ada Anggota Tim',
        'users_desc' => 'Undang rekan kerja lewat email untuk mengatur peran repositori.',
        'invite' => 'Undang Anggota',
        'custom_title' => 'Slot SVG Kustom',
        'custom_desc' => 'Menampilkan ilustrasi merek sendiri lewat named slot `#icon` dan `#actions`.',
        'learn_more' => 'Baca Panduan',
    ],

    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Daftar lengkap prop dan slot terverifikasi dari `resources/views/vibe/empty/index.blade.php`.',
        'main_title' => 'Props <vibe:empty>',
        'slots_title' => 'Slot',
        'main_props' => [
            ['title', 'string | null', 'null', 'Judul utama di bawah ikon (otomatis memakai `Belum ada data` bila `<vibe:empty />` dipanggil kosong tanpa teks, aksi, maupun slot).'],
            ['description', 'string | null', 'null', 'Teks penjelas berlebar maksimum `max-w-sm`.'],
            ['icon', "'inbox' | 'search' | 'folder' | 'users' | 'file' | 'database' | 'chart' | 'checklist' | null", "'inbox'", 'Preset ikon SVG bawaan (`null` atau `false` menyembunyikan ikon).'],
            ['variant', "'default' | 'card' | 'dashed' | 'compact'", "'default'", 'Gaya bingkai wadah dari tanpa tepi `compact` hingga kartu berbayang `card`.'],
            ['size', "'sm' | 'md' | 'lg'", "'md'", 'Skala jarak padding, spasi antar-elemen, serta dimensi kotak ikon.'],
            ['titleTag', "'h2' | 'h3' | 'h4' | 'p' | 'div'", "'h3'", 'Tag HTML untuk elemen `title` (`p` menghindari lompatan level heading di dalam tabel/daftar).'],
            ['locale', "'en' | 'id' | null", 'null', 'Override bahasa saat menyelesaikan judul default kosong.'],
            ['class', 'string | null', 'null', 'Class Tailwind tambahan yang digabung pada kontainer akar.'],
        ],
        'slots' => [
            ['default ($slot)', 'Area tombol aksi cadangan ketika slot `#actions` tidak dipakai.'],
            ['icon', 'Slot elemen SVG kustom (`<x-slot:icon>`) pengganti kotak preset `icon`.'],
            ['actions', 'Pembungkus aksi terstruktur untuk tombol `<vibe:button>` primer maupun sekunder.'],
        ],
    ],
];
