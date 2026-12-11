<?php

return [
    'toc' => [
        'title' => 'Table of Contents (TOC)',
        'description' => 'Navigasi kerangka halaman sticky mendukung pemindaian judul DOM otomatis, array `items` eksplisit, penyorotan scrollspy aktif, dan akordeon seluler responsif.',
        'usage' => ['desc' => 'Render `<Toc>` di sisi halaman dokumentasi atau artikel panjang untuk memindai heading dalam `selector` atau memberikan daftar `TocItem[]`. Default memakai `selector="main"`, `levels="h2, h3"`, dan `offset={72}`.'],
        'sections' => [
            'items_variants' => ['title' => 'Array `items` Eksplisit, Mode `collapsible` & Rel `bordered`', 'desc' => 'Kirimkan array `items` untuk rute statis/Inertia, atur visibilitas garis batas kiri lewat `bordered`, dan aktifkan `collapsible` untuk dropdown ringkas di layar kecil.'],
        ],
        'props' => [
            'title' => 'Judul huruf kapital di atas tautan kerangka (dan di tombol pemicu seluler).',
            'selector' => 'Selektor CSS pembatas kontainer DOM yang dipindai otomatis ketika `items` tidak diberikan.',
            'levels' => 'Daftar tag heading dipisah koma yang diekstrak pada mode pemindaian otomatis.',
            'offset' => 'Batas kelonggaran puncak dalam piksel saat pendeteksi scrollspy menghitung bagian aktif.',
            'collapsible' => 'Menampilkan tombol pemicu akordeon pada viewport di bawah ukuran `lg`.',
            'bordered' => 'Menggambar garis batas vertikal tipis di sisi kiri daftar tautan.',
            'items' => 'Array eksplisit objek `TocItem` untuk melewati pemindaian DOM otomatis.',
            'className' => 'Class Tailwind tambahan pada elemen `<aside>` terluar.',
        ],
        'propGroups' => [
            'item' => [
                'title' => 'Antarmuka `TocItem`',
                'desc' => 'Struktur objek item yang diterima oleh `<Toc items={...}>`.',
                'headers' => ['Kunci', 'Tipe', 'Catatan'],
                'items' => [
                    'id' => 'ID elemen target HTML tanpa `#` (dipakai untuk anchor `#id` dan `scrollToHeading`).',
                    'label' => 'Teks tautan yang terlihat di dalam daftar kerangka.',
                    'depth' => 'Tingkat kedalaman heading (`2` untuk tingkat utama, `3+` memberi indentasi bersarang).',
                ],
            ],
        ],
    ],
];
