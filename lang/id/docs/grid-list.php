<?php

return [
    'title' => 'Grid List',
    'badge' => 'Komponen',
    'group' => 'Data & Tampilan',
    'description' => 'Kontainer pengubah tampilan Grid dan List responsif dengan penyimpanan LocalStorage anti-FOUC tanpa kedipan, subkomponen `<vibe:grid-list.card>` / `.empty`, serta slot header dan aksi.',

    'hero_preview' => [
        'title' => 'Pratinjau Grid List',
        'header_title' => 'Klaster Aktif',
        'badge' => '3 Online',
        'c1_title' => 'Edge Asia Selatan',
        'c1_desc' => 'Singapura • Latensi 12ms • Sehat',
        'c2_title' => 'Edge Indonesia',
        'c2_desc' => 'Jakarta • Latensi 8ms • Sehat',
        'c3_title' => 'Edge AS Barat',
        'c3_desc' => 'Oregon • Latensi 140ms • Sehat',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Tersedia bawaan pada Vibe UI; publish seluruh template Grid List yang dapat dimodifikasi kapan saja:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Penggunaan Dasar',
        'desc' => 'Letakkan kartu `<vibe:grid-list.card>` di dalam `<vibe:grid-list>` dengan `id` unik. Default memakai `defaultLayout="list"`.',
        'blade_title' => 'resources/views/example.blade.php',
        'item_a' => 'Mesin Tagihan',
        'item_a_desc' => 'Faktur dan pembayaran berulang.',
        'item_b' => 'Relay Webhook',
        'item_b_desc' => 'Antrean pengiriman event terjamin.',
    ],

    'basic_usage' => [
        'title' => 'Pergantian Tampilan Grid / List Interaktif',
        'desc' => 'Beralih antara baris `list` vertikal dan kartu `grid` multi-kolom secara otomatis memakai tombol `<vibe:button>` bawaan.',
        'preview_title' => 'Katalog Proyek Dasar',
        'item_title' => 'Repositori #',
        'item_desc' => 'Layanan repositori produksi tersinkron melalui alur kerja otomatis.',
    ],

    'default_layout' => [
        'title' => 'Tata Letak Awal (`defaultLayout`)',
        'desc' => 'Atur `defaultLayout="grid"` agar tampilan langsung berbentuk grid multi-kolom sejak awal, atau `defaultLayout="list"` untuk daftar ringkas.',
        'preview_title' => 'Mode Grid Awal (`defaultLayout="grid"`)',
    ],

    'header_slot' => [
        'title' => 'Slot Kustom `#header` & `#actions`',
        'desc' => 'Sisipkan kolom pencarian, badge penghitung, atau tombol aksi di `#header` dan `#actions` tepat di samping pengalih tata letak.',
        'preview_title' => 'Header Katalog dengan Pencarian',
        'search_placeholder' => 'Cari node...',
        'count_badge' => '4 Aktif',
        'export_btn' => 'Ekspor',
    ],

    'rich_cards' => [
        'title' => 'Aksi Kartu & Tampilan Kosong',
        'desc' => 'Susun katalog kaya fitur memakai slot `#actions` dan `#footer` di `<vibe:grid-list.card>`, atau tampilkan keadaan kosong via `<vibe:grid-list.empty>`.',
        'preview_title' => 'Kartu Inventaris Server & State Kosong',
        'status_active' => 'Berjalan',
        'status_maintenance' => 'Pemeliharaan',
        'view_details' => 'Detail',
        'empty_title' => 'Node Tidak Ditemukan',
        'empty_desc' => 'Bersihkan kata kunci pencarian atau sesuaikan filter workspace aktif.',
    ],

    'persistence' => [
        'title' => 'Persistensi LocalStorage Anti-FOUC',
        'desc' => 'Setiap `<vibe:grid-list>` membaca preferensi tampilan terakhir melalui skrip inline ringan sebelum Alpine di-mount sehingga halaman tidak berkedip saat refresh.',
        'blade_title' => 'resources/views/catalog.blade.php',
    ],

    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Props dan named slot yang diverifikasi langsung dari `resources/views/vibe/grid-list/*.blade.php`.',
        'main_title' => 'Props <vibe:grid-list>',
        'card_title' => 'Props <vibe:grid-list.card> & <vibe:grid-list.item>',
        'empty_title' => 'Props <vibe:grid-list.empty>',
        'slots_title' => 'Named Slot',
        'main_props' => [
            ['id', 'string', "'default_page'", 'Kunci unik pemisah preferensi mode tampilan tiap katalog di LocalStorage.'],
            ['title', 'string | null', 'null', 'Judul opsional di kiri atas bilah header.'],
            ['description', 'string | null', 'null', 'Keterangan ringkas di bawah `title`.'],
            ['badge', 'string | null', 'null', 'Label badge status di sebelah judul.'],
            ['badgeVariant', 'string', "'secondary'", 'Varian warna untuk `<vibe:badge>` header.'],
            ['header', 'string | null', 'null', 'Teks header cadangan apabila slot `#header` tidak digunakan.'],
            ['actions', 'string | null', 'null', 'Teks aksi cadangan apabila slot `#actions` tidak digunakan.'],
            ['defaultLayout', "'list' | 'grid'", "'list'", 'Mode tampilan awal bila belum ada preferensi tersimpan di browser.'],
            ['gridClasses', 'string', "'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4'", 'Kelas utility Tailwind saat mode `grid` aktif.'],
            ['listClasses', 'string', "'flex flex-col gap-4'", 'Kelas utility Tailwind saat mode `list` aktif.'],
            ['showSwitcher', 'bool', 'true', 'Menampilkan tombol pengalih tampilan Grid / List di pojok kanan atas.'],
        ],
        'card_props' => [
            ['variant', "'default' | 'outline' | 'ghost' | 'flat' | 'muted' | 'elevated' | 'container'", "'default'", 'Preset tema permukaan kartu yang diteruskan ke `<vibe:card>`.'],
            ['padding', "'none' | 'sm' | 'default' | 'lg'", "'sm'", 'Skala jarak ruang dalam di sekeliling konten kartu.'],
            ['hover', 'bool', 'true', 'Menambahkan efek sorotan dan transisi halus saat kursor diarahkan.'],
            ['title', 'string | null', 'null', 'Judul otomatis pada header kartu katalog.'],
            ['titleTag', "'h1'..'h6' | 'div' | 'p' | 'span'", "'h4'", 'Elemen HTML pembungkus `title` (`p` menjaga daftar isi TOC tetap bersih).'],
            ['description', 'string | null', 'null', 'Keterangan subjudul ringkas di bawah judul kartu.'],
        ],
        'empty_props' => [
            ['title', 'string | null', "Terlokalisasi (`__('vibe/table.no_data')`)", 'Judul utama pada `<vibe:empty>` rata tengah yang otomatis merentang penuh via `col-span-full`.'],
            ['description', 'string | null', 'null', 'Saran atau informasi bantuan di bawah `title`.'],
            ['icon', "'search' | 'inbox' | 'folder' | 'users' | 'file' | 'database' | 'chart' | 'checklist' | null", "'search'", 'Preset ikon yang diteruskan ke `<vibe:empty>`.'],
            ['variant', "'default' | 'card' | 'dashed' | 'compact'", "'default'", 'Varian wadah permukaan yang diteruskan ke `<vibe:empty>`.'],
            ['size', "'sm' | 'md' | 'lg'", "'md'", 'Skala jarak dan ikon yang diteruskan ke `<vibe:empty>`.'],
        ],
        'slots' => [
            ['#header (<vibe:grid-list>)', 'Mengganti judul kiri atas bawaan dengan filter, kotak cari, atau komponen kustom.'],
            ['#actions (<vibe:grid-list>)', 'Menambahkan tombol aksi tambahan di sebelah tombol pengalih Grid / List.'],
            ['#header (<vibe:grid-list.card>)', 'Mengganti blok judul bawaan dengan tata letak thumbnail atau avatar khusus.'],
            ['#actions (<vibe:grid-list.card>)', 'Merender tombol aksi di pojok kanan atas kartu.'],
            ['#footer (<vibe:grid-list.card>)', 'Menyajikan metadata atau tombol footer di dasar kartu.'],
            ['#icon (<vibe:grid-list.empty>)', 'Mengganti ikon preset bawaan di state kosong.'],
            ['#actions (<vibe:grid-list.empty>)', 'Slot tombol aksi khusus di bawah teks penjelasan state kosong.'],
        ],
    ],
];
