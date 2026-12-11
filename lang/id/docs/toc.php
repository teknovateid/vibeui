<?php

return [
    'title' => 'Table of Contents (TOC)',
    'badge' => 'Komponen',
    'group' => 'Navigasi & Data',
    'description' => 'Daftar isi dokumentasi sticky mendukung pemindaian judul DOM otomatis (`selector` + `levels`), komposisi manual `<vibe:toc.item>`, scrollspy Alpine, pengecualian `vibe:toc:ignore`, dan akordeon seluler responsif.',

    'hero_preview' => [
        'title' => 'Daftar Isi Interaktif & Item Manual',
        'toc_heading' => 'Kerangka Artikel',
        'article_h2_1' => '1. Pendahuluan',
        'article_p_1' => 'Pemindaian DOM otomatis mengumpulkan seluruh judul yang cocok seketika tanpa kedipan tata letak.',
        'article_h3_1' => '1.1 Render Anti-Kedip (Zero-FOUC)',
        'article_p_2' => 'Skrip pra-hidrasi langsung mengisi daftar tautan sebelum Alpine selesai dimuat.',
        'article_h2_2' => '2. Mengecualikan Judul Pratinjau',
        'article_p_3' => 'Tambahkan vibe:toc:ignore pada kartu pratinjau agar judul contoh di dalamnya dilewati.',
        'manual_intro' => 'Pendahuluan',
        'manual_auth' => 'Pengaturan Autentikasi',
        'manual_tokens' => 'Cakupan Token API',
        'manual_deploy' => 'Daftar Periksa Produksi',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Tersedia bawaan di Vibe UI; publikasikan template Blade TOC kapan saja:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Penggunaan',
        'desc' => 'Pindai kontainer artikel otomatis melalui `selector`, atau susun anak `<vibe:toc.item>` secara eksplisit di dalam slot.',
        'blade_title' => 'resources/views/article.blade.php',
    ],

    'auto_scan' => [
        'title' => 'Pemindaian Judul DOM Otomatis (`selector` & `levels`)',
        'desc' => 'Arahkan `selector` ke `#article-body` dan sesuaikan `levels="h2, h3"` untuk mengekstrak heading otomatis sambil mengabaikan elemen di dalam `.vibe-toc-ignore` maupun `[vibe:toc:ignore]`.',
        'preview_title' => 'Pemindai Heading Kontainer Terbatas',
    ],

    'manual_variants' => [
        'title' => 'Komposisi `<vibe:toc.item>` Manual, Kedalaman & Varian Rel',
        'desc' => 'Atur kedalaman bertingkat (`depth="1"`, `2`, `3`), penanda tautan aktif, akordeon seluler lipat-buka, serta tampilan tanpa rel tepi (`:bordered="false"`).',
        'preview_title' => 'Daftar Isi Berbingkai vs Tanpa Rel',
        'bordered_label' => 'Rel Garis Tepi Default',
        'borderless_label' => 'Tanpa Garis Tepi (`:bordered="false"`)',
    ],

    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Spesifikasi lengkap prop dan subkomponen terverifikasi dari `resources/views/vibe/toc/`.',
        'main_title' => 'Props <vibe:toc>',
        'item_title' => 'Props <vibe:toc.item>',
        'main_props' => [
            ['title', 'string', "__('vibe/toc.title')", 'Judul bagian huruf kapital di atas tautan desktop dan pada tombol pemicu seluler.'],
            ['selector', 'string', "'' (fallback `main`)", 'Selektor CSS pembatas kontainer DOM yang dipindai judulnya pada mode otomatis.'],
            ['levels', 'string', "'h2, h3'", 'Daftar pemilih elemen judul dipisah koma yang dipindai ketika slot kosong.'],
            ['offset', 'int', '40', 'Jarak kelonggaran puncak dalam piksel untuk deteksi scrollspy maupun gulir halus ke anchor.'],
            ['collapsible', 'bool', 'false', 'Mengaktifkan tampilan akordeon ringkas yang bisa dibuka-tutup pada viewport seluler.'],
            ['bordered', 'bool', 'true', 'Menampilkan garis batas rel tipis di tepi kiri daftar tautan TOC.'],
            ['id', 'string | null', 'auto (`vibe-toc-*`)', 'ID unik kontainer agar beberapa komponen TOC di satu halaman tetap terisolasi.'],
        ],
        'item_props' => [
            ['href', 'string', "''", 'Target anchor ID hash seperti `"#installation"`.'],
            ['depth', 'int', '1', 'Tingkat indentasi bersarang (`1` `h2`, `2` `h3`, `3` `h4`).'],
            ['active', 'bool', 'false', 'Menandai item awal dalam keadaan aktif berbingkai primer tebal.'],
        ],
    ],
];
