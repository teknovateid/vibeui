<?php

return [
    'toc' => [
        'title' => 'Table of Contents (TOC)',
        'description' => 'Navigasi kerangka halaman sticky mendukung pemindaian judul DOM otomatis (`selector` + `levels`), anak `<TocLink>` manual atau array `items`, penyorotan scrollspy, dan akordeon seluler responsif.',
        'hero_preview_title' => 'Daftar Isi Interaktif & Item Manual Terslot',
        'usage' => ['desc' => 'Render `<Toc>` di sisi halaman dokumentasi untuk memindai heading dalam `selector`, mengirim daftar `TocItem[]`, maupun menyusun `<TocLink>` manual. Default memakai `selector="main"`, `levels="h2, h3"`, dan `offset={72}`.'],
        'sections' => [
            'auto_scan' => [
                'title' => 'Pemindaian Heading DOM Otomatis (`selector` & `levels`)',
                'desc' => 'Arahkan `selector` ke `#article-body` dan sesuaikan `levels="h2, h3"` untuk mengekstrak heading otomatis sambil mengabaikan elemen dalam `.vibe-toc-ignore` atau `[vibe:toc:ignore]`.',
                'preview_title' => 'Pemindai Heading Terlingkup Kontainer',
            ],
            'items_variants' => [
                'title' => 'Komposisi Manual `<TocLink>`, `items[]` & Varian Rel',
                'desc' => 'Susun anak `<TocLink>` secara manual atau kirim `TocItem[]` dengan kedalaman bertingkat (`1`, `2`, `3`), akordeon seluler `collapsible`, serta rel tanpa garis batas `bordered={false}`.',
                'preview_title' => 'Kerangka Manual Bergaris Batas vs Tanpa Batas',
            ],
        ],
        'props' => [
            'title' => 'Judul huruf kapital beserta ikon daftar di atas tautan kerangka (dan pada tombol pemicu seluler).',
            'selector' => 'Selektor CSS pembatas kontainer DOM yang dipindai otomatis ketika `items` dan `children` tidak diberikan.',
            'levels' => 'Daftar tag heading dipisah koma yang diekstrak pada mode pemindaian otomatis.',
            'offset' => 'Batas kelonggaran puncak dalam piksel saat pendeteksi scrollspy menghitung bagian aktif.',
            'collapsible' => 'Menampilkan tombol pemicu akordeon pada viewport di bawah ukuran `md`.',
            'bordered' => 'Menggambar garis batas vertikal tipis di sisi kiri daftar tautan.',
            'items' => 'Array eksplisit objek `TocItem` untuk melewati pemindaian DOM otomatis.',
            'children' => 'Elemen tautan manual `<TocLink>` yang disusun langsung di dalam `<Toc>`.',
            'className' => 'Class Tailwind tambahan pada kartu `<aside>` terluar.',
        ],
        'propGroups' => [
            'link' => [
                'title' => 'Props <TocLink>',
                'desc' => 'Komponen tautan deklaratif padanan `<vibe:toc.item>` untuk penyusunan daftar isi manual.',
                'props' => [
                    'href' => 'Target anchor hash ID misalnya `"#installation"`.',
                    'depth' => 'Tingkat indentasi (`1` judul utama, `2` subjudul, `3` subbagian lebih dalam).',
                    'active' => 'Menandai tautan awal aktif dengan garis indikator kiri serta huruf tebal.',
                ],
            ],
            'item' => [
                'title' => 'Antarmuka `TocItem`',
                'desc' => 'Struktur objek item yang diterima oleh `<Toc items={...}>`.',
                'headers' => ['Kunci', 'Tipe', 'Catatan'],
                'items' => [
                    'id' => 'ID elemen target HTML tanpa `#` (dipakai untuk anchor `#id` dan gulir halus).',
                    'label' => 'Teks tautan yang terlihat di dalam daftar kerangka.',
                    'depth' => 'Tingkat kedalaman numerik (`1` tingkat utama, `2` / `3` memberi indentasi bersarang).',
                ],
            ],
        ],
    ],
];
