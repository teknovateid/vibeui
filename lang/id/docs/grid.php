<?php

return [
    'title' => 'Grid',
    'badge' => 'Komponen',
    'group' => 'Tata Letak & Kontainer',
    'description' => 'Grid dasbor interaktif 12 kolom dengan resize sudut kanan-bawah (drag), ubah urutan kartu drag-and-drop, indikator penguncian saat hover, tombol reset toolbar, dan persistensi LocalStorage.',

    'hero_preview' => [
        'title' => 'Pratinjau Dashboard Grid',
        'toolbar_title' => 'Workspace Telemetri',
        'toolbar_desc' => 'Seret kartu lewat ikon pegangan atau tarik sudut bawah untuk mengubah lebar kolom.',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Tersedia bawaan pada Vibe UI; publish seluruh template Grid yang dapat dikustomisasi kapan saja:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Penggunaan Dasar',
        'desc' => 'Susun `<vibe:grid.toolbar>` dan kartu `<vibe:grid.card>` di dalam `<vibe:grid>`. Cantumkan `id` unik bila `:persist="true"` aktif.',
        'blade_title' => 'resources/views/example.blade.php',
        'card_a' => 'Pengguna Aktif',
        'card_b' => 'Pendapatan',
    ],

    'showcase' => [
        'title' => 'Resize Interaktif, Drag-and-Drop & Toolbar',
        'desc' => 'Tarik ikon pegangan (`⠿`) pada header untuk menukar urutan kartu, atau tarik pegangan pojok kanan-bawah untuk mengubah `colSpan` secara langsung dan menyimpannya ke LocalStorage.',
        'preview_title' => 'Papan Dasbor Interaktif Lengkap',
        'toolbar_title' => 'Ringkasan Eksekutif',
        'toolbar_desc' => 'Atur ulang susunan maupun ukuran widget lalu tekan Reset kapan saja.',
        'hint' => 'Tips: Arahkan kursor ke kartu untuk melihat pegangan drag dan handle resize.',
    ],

    'resize' => [
        'title' => 'Batas Lebar Resize (`colSpan`, `minColSpan`, `maxColSpan`)',
        'desc' => 'Tentukan lebar kolom awal widget dengan `:colSpan`, batas minimal lewat `:minColSpan`, dan batas maksimal lewat `:maxColSpan`.',
        'preview_title' => 'Kartu dengan Batasan Lebar Resize',
    ],

    'reorder' => [
        'title' => 'Susun Ulang Kartu & Widget Tersemat',
        'desc' => 'Tukar posisi widget bebas, kunci posisi kartu tertentu dengan `:reorderable="false"`, atau atur visibilitas pegangan via `dragHandle="hover|visible|hidden"`.',
        'preview_title' => 'Kombinasi Kartu Fleksibel & Terkunci',
    ],

    'lock' => [
        'title' => 'Tiga Mode Penguncian Kartu (`resizable` + `reorderable`)',
        'desc' => 'Padukan `:resizable="false"` dan `:reorderable="false"` untuk mengunci posisi, mengunci ukuran kolom, atau membekukan kartu sepenuhnya.',
        'preview_title' => 'Terkunci Posisi, Ukuran & Penuh',
    ],

    'cards' => [
        'user_stats' => 'Pertumbuhan Pengguna',
        'user_stats_desc' => '1.240 workspace baru dibuat minggu ini',
        'recent_orders' => 'Pesanan Terbaru',
        'recent_orders_desc' => 'Pesanan #8912 terverifikasi sukses',
        'activity_log' => 'Latensi Sistem',
        'metric_revenue' => 'Pendapatan Bulanan',
        'metric_growth' => '+14,2% dibanding bulan lalu',
        'resize_drag_instruction' => 'Tarik pegangan sudut kanan-bawah antara 3 hingga 8 kolom.',
        'resize_flexible_instruction' => 'Dimulai dari 4 kolom; melebar mulus pada grid 12 kolom.',
        'reorder_drag_instruction' => 'Seret tombol grip pada header untuk menukar posisi kartu.',
        'reorder_locked_instruction' => 'Kartu tersemat (`:reorderable="false"`): posisi tidak dapat digeser.',
        'card_a' => 'Kartu A (Bebas)',
        'card_b' => 'Kartu B (Tersemat)',
        'card_lock_pos' => 'Posisi Terkunci',
        'card_lock_size' => 'Ukuran Terkunci',
        'card_lock_both' => 'Terkunci Penuh',
        'lock_pos_desc' => 'Urutan terkunci, lebar tetap dapat diubah.',
        'lock_size_desc' => 'Lebar tetap 4 kolom, posisi bisa dipindah.',
        'lock_both_desc' => 'Posisi dan lebar sepenuhnya dikunci.',
    ],

    'empty' => [
        'title' => 'Fallback Grid Kosong (<vibe:grid.empty>)',
        'desc' => 'Render `<vibe:grid.empty>` di dalam `<vibe:grid>` saat belum ada kartu; otomatis merentang penuh (`grid-column: 1 / -1` / `col-span-full`) melalui `<vibe:empty variant="dashed">`.',
        'preview_title' => 'Fallback Kosong Lebar Penuh di <vibe:grid>',
        'toolbar_title' => 'Widget Operasional',
        'empty_title' => 'Belum Ada Widget Dasbor',
        'empty_desc' => 'Tambahkan widget KPI atau hubungkan sumber data untuk mengisi papan ini.',
        'action' => 'Tambah Widget',
    ],

    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Props dan subkomponen yang diverifikasi langsung dari `resources/views/vibe/grid/*.blade.php`.',
        'main_title' => 'Props <vibe:grid>',
        'card_title' => 'Props <vibe:grid.card> & <vibe:grid.item>',
        'toolbar_title' => 'Props <vibe:grid.toolbar>',
        'empty_title' => 'Props <vibe:grid.empty>',
        'main_props' => [
            ['id', 'string | null', 'Auto (`vibe-grid-*`)', 'ID unik papan grid untuk menyimpan status susunan di LocalStorage.'],
            ['cols', 'int', '12', 'Jumlah total kolom grid CSS desktop (`--grid-cols`).'],
            ['gap', "'2' | '3' | '4' | '6' | '8'", "'4'", 'Preset jarak antarkartu grid (`gap-2` hingga `gap-8`).'],
            ['responsive', 'bool', 'true', 'Menerapkan aturan susunan responsif (`vibe-grid-responsive`) di layar kecil.'],
            ['persist', 'bool', 'true', 'Menyimpan urutan dan ukuran `colSpan` tiap kartu ke LocalStorage browser otomatis.'],
            ['resizable', 'bool', 'true', 'Mengaktifkan penarikan sudut kanan-bawah untuk mengubah ukuran kartu.'],
            ['reorderable', 'bool', 'true', 'Mengaktifkan fitur seret-dan-lepas urutan antarkartu.'],
            ['storageKey', 'string | null', 'null', 'Kunci penyimpanan LocalStorage khusus menggantikan ID papan default.'],
            ['dragHandle', "'hover' | 'visible' | 'hidden' | bool | null", "'hover'", 'Mode visibilitas ikon 6-titik drag header (alias: `dragIndicator`, `handle`).'],
        ],
        'card_props' => [
            ['id', 'string | null', 'Auto (`card-*`)', 'Kunci unik identitas kartu untuk pemetaan penyimpanan layout.'],
            ['key', 'string | null', 'null', 'Alias singkat opsional untuk `id` kartu.'],
            ['title', 'string | null', 'null', 'Teks judul kartu di header bersama indikator drag & kunci.'],
            ['titleTag', "'h1'..'h6' | 'div' | 'p' | 'span'", "'h3'", 'Tag HTML judul (`p` mencegah polusi daftar isi TOC).'],
            ['description', 'string | null', 'null', 'Teks subjudul ringkas di bawah `title`.'],
            ['colSpan', 'int', '4', 'Lebar awal rentang kolom kartu pada papan grid.'],
            ['rowSpan', 'int', '1', 'Rentang baris vertikal CSS grid awal (`row-span-*`).'],
            ['minColSpan', 'int', '2', 'Batas minimal lebar kolom saat diperkecil dengan mouse.'],
            ['maxColSpan', 'int', '12', 'Batas maksimal lebar kolom saat diperlebar.'],
            ['resizable', 'bool', 'true', 'Mengizinkan kartu ini diubah ukurannya (`false` menampilkan gembok ukuran).'],
            ['reorderable', 'bool', 'true', 'Mengizinkan kartu ini digeser (`false` menyematkan posisi).'],
            ['variant', "'default' | 'outline' | 'flat' | 'elevated'", "'default'", 'Preset tampilan garis batas dan bayangan kartu.'],
            ['padding', "'none' | 'sm' | 'default' | 'lg'", "'default'", 'Preset kepadatan ruang padding di dalam kartu.'],
            ['dragHandle', "'hover' | 'visible' | 'hidden' | bool | null", 'Diwariskan', 'Pengaturan per-kartu atas tampilan ikon grip drag (alias: `dragIndicator`, `handle`).'],
        ],
        'toolbar_props' => [
            ['title', 'string | null', 'null', 'Judul seksi toolbar opsional di sisi kiri atas grid.'],
            ['description', 'string | null', 'null', 'Keterangan pendukung opsional di bawah judul toolbar.'],
            ['showReset', 'bool', 'true', 'Menampilkan tombol Reset Layout bawaan untuk memulihkan susunan awal.'],
        ],
        'empty_props' => [
            ['title', 'string | null', 'null', 'Teks judul (otomatis memakai `Belum ada widget atau item` saat dipanggil kosong).'],
            ['description', 'string | null', 'null', 'Teks panduan di bawah `title`.'],
            ['icon', "'inbox' | 'search' | 'folder' | 'users' | 'file' | 'database' | 'chart' | 'checklist' | null", "'inbox'", 'Preset ikon di atas judul.'],
            ['variant', "'dashed' | 'default' | 'card' | 'compact'", "'dashed'", 'Gaya bingkai yang otomatis merentang penuh via `col-span-full`.'],
            ['size', "'sm' | 'md' | 'lg'", "'md'", 'Skala jarak padding dan ikon yang diteruskan ke `<vibe:empty>`.'],
            ['titleTag', "'h2' | 'h3' | 'h4' | 'p' | 'div'", "'h3'", 'Tag HTML untuk elemen judul (`p` mencegah polusi TOC pada demo).'],
        ],
    ],
];
