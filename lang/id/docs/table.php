<?php

return [
    'title' => 'Table',
    'badge' => 'Komponen',
    'group' => 'Data & Navigasi',
    'description' => 'Komponen tabel data compound responsif dengan 4 varian visual (`default`, `striped`, `bordered`, `flush`), mode `dense`, header menempel (`sticky`), pengurutan kolom (`sortable`), seleksi Shift+Drag, dan state kosong.',

    'hero_preview' => [
        'title' => 'Pratinjau Table',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Tersedia bawaan pada Vibe UI; publish seluruh template Table yang dapat dimodifikasi kapan saja:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Penggunaan Dasar',
        'desc' => 'Susun `<vibe:table.header>`, `<vibe:table.column>`, `<vibe:table.rows>`, `<vibe:table.row>`, dan `<vibe:table.cell>` di dalam `<vibe:table>`.',
        'blade_title' => 'resources/views/example.blade.php',
        'col_name' => 'Nama',
        'col_email' => 'Email',
        'col_role' => 'Peran',
        'sample_role' => 'Administrator',
    ],

    'basic_usage' => [
        'title' => 'Baris Data Terstruktur',
        'desc' => 'Sajikan data tabel dengan perataan kolom rapi, badge status, dan tombol aksi dalam `<vibe:table>`.',
        'preview_title' => 'Tabel Daftar Anggota Tim',
    ],

    'columns' => [
        'name' => 'Nama',
        'email' => 'Email',
        'role' => 'Peran',
        'status' => 'Status',
        'actions' => 'Aksi',
    ],

    'sample_data' => [
        'roles' => [
            'admin' => 'Administrator',
            'editor' => 'Editor',
            'member' => 'Anggota',
            'developer' => 'Developer',
            'designer' => 'Desainer UI',
            'manager' => 'Manajer Produk',
            'viewer' => 'Viewer',
        ],
        'statuses' => [
            'active' => 'Aktif',
            'inactive' => 'Nonaktif',
            'pending' => 'Tertunda',
            'offline' => 'Offline',
        ],
    ],

    'variants' => [
        'title' => 'Varian Tampilan (`default`, `striped`, `bordered`, `flush`)',
        'desc' => 'Atur gaya garis dan latar baris lewat `variant`: `default` (pemisah horizontal), `striped` (baris belang selang-seling), `bordered` (kotak penuh tiap sel), atau `flush` (tanpa bingkai luar).',
        'preview_title' => 'Perbandingan Varian Visual Tabel',
        'default' => 'Default (Pemisah Halus)',
        'striped' => 'Striped (Baris Zebra)',
        'bordered' => 'Bordered (Kotak Penuh)',
        'flush' => 'Flush (Tanpa Bingkai)',
        'product' => 'Produk',
        'category' => 'Kategori',
        'price' => 'Harga',
        'keyboard' => 'Keyboard Mekanikal',
        'mouse' => 'Mouse Nirkabel',
        'monitor' => 'Monitor 4K 27"',
        'cat_accessories' => 'Aksesori',
        'cat_display' => 'Layar',
    ],

    'dense' => [
        'title' => 'Kepadatan Ringkas (`dense`) & Footer',
        'desc' => 'Tambahkan `:dense="true"` (`dense`) untuk mempersempit tinggi baris pada data padat, lalu tampilkan ringkasan di `<vibe:table.footer>`.',
        'preview_title' => 'Tabel Faktur Ringkas',
        'invoice' => 'Faktur #',
        'date' => 'Tanggal',
        'client' => 'Klien',
        'amount' => 'Jumlah',
        'total' => 'Total',
    ],

    'sortable' => [
        'title' => 'Kolom Pengurutan (`sortable`)',
        'desc' => 'Tambahkan `sortable` pada `<vibe:table.column>` bersama `sorted` dan `direction="asc|desc"` untuk pengurutan kolom klien melalui `table.js`.',
        'preview_title' => 'Header Kolom Dapat Diurutkan',
        'department' => 'Departemen',
        'performance' => 'Performa',
        'dept_engineering' => 'Engineering',
        'dept_product' => 'Produk',
        'dept_design' => 'Desain',
    ],

    'selection' => [
        'title' => 'Seleksi Shift+Click / Shift+Drag (`selectable`)',
        'desc' => 'Pasang `selectable` di `<vibe:table>` bersama `<vibe:checkbox vibe:table:select-all>` serta `value` pada tiap `<vibe:table.row>` untuk memilih rentang via Shift+Click, sapuan Shift+Drag, dan event `vibe-table-selection-change`.',
        'preview_title' => 'Seleksi Baris & Sinkronisasi Checkbox Massal',
        'user' => 'Pengguna',
        'plan' => 'Paket',
        'action' => 'Aksi',
        'selected_badge' => '(Dipilih)',
        'edit' => 'Edit',
        'shift_hint' => 'Tips: Tahan Shift + klik atau Shift + tarik (drag) melewati baris untuk memilih banyak item.',
        'selected_count' => 'dipilih',
        'select_all_rows' => 'Pilih semua baris',
        'select_row' => 'Pilih :name',
    ],

    'empty_state' => [
        'title' => 'Keadaan Kosong (<vibe:table.empty>)',
        'desc' => 'Render `<vibe:table.empty>` di dalam `<vibe:table.rows>` saat pencarian nihil atau dataset belum terisi.',
        'preview_title' => 'Tampilan Dataset Kosong',
        'stock' => 'Stok',
        'empty_title' => 'Data Tidak Ditemukan',
        'empty_desc' => 'Coba ubah filter pencarian Anda atau tambahkan entri baru.',
        'clear_filters' => 'Reset Filter',
    ],

    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Props, subkomponen, dan custom event yang diverifikasi langsung dari `resources/views/vibe/table/*.blade.php`.',
        'main_title' => 'Props <vibe:table>',
        'header_title' => 'Props <vibe:table.header>',
        'column_title' => 'Props <vibe:table.column>',
        'row_title' => 'Props <vibe:table.row>',
        'cell_title' => 'Props <vibe:table.cell>',
        'empty_title' => 'Props <vibe:table.empty>',
        'slots_title' => 'Subkomponen & Named Slot',
        'events_title' => 'Event Kustom',
        'events_headers' => ['Nama Event', 'Payload Detail', 'Keterangan'],
        'main_props' => [
            ['variant', "'default' | 'striped' | 'bordered' | 'flush'", "'default'", 'Preset tampilan garis batas dan efek baris zebra tabel.'],
            ['dense', 'bool', 'false', 'Mengaktifkan mode padat dengan padding lebih ringkas (`py-2 px-3 text-xs`).'],
            ['hoverable', 'bool', 'true', 'Menambahkan sorotan latar baris `--table-row-hover` saat kursor melintas.'],
            ['caption', 'string | null', 'null', 'Teks keterangan aksesibel `<caption>` opsional di bawah tabel.'],
            ['containerClass', 'string | null', 'null', 'Class CSS tambahan pada kontainer pembungkus `vibe-table-wrapper`.'],
            ['selectable', 'bool', 'false', 'Mengaktifkan seleksi massal Shift+Click & Shift+Drag tersinkron ke `<vibe:checkbox>`.'],
        ],
        'header_props' => [
            ['sticky', 'bool', 'false', 'Menempelkan baris header (`sticky top-0 bg-table-header z-10`) saat digulir.'],
        ],
        'column_props' => [
            ['align', "'left' | 'center' | 'right'", "'left'", 'Perataan teks horizontal pada sel header `<th>`.'],
            ['sortable', 'bool', 'false', 'Merender tombol pemicu sortir interaktif yang memanggil `window.vibeSortTable(this)`.'],
            ['sorted', 'bool', 'false', 'Menandai kolom sedang menjadi acuan pengurutan aktif (`is-sorted-asc` / `is-sorted-desc`).'],
            ['direction', "'asc' | 'desc' | null", 'null', 'Arah `aria-sort` dan ikon panah sortir saat `sorted` aktif.'],
        ],
        'row_props' => [
            ['selected', 'bool', 'false', 'Memberi warna latar aksen aktif menandakan baris terpilih.'],
            ['clickable', 'bool', 'false', 'Menambahkan kursor pointer serta efek klik pada baris interaktif.'],
            ['value', 'string | null', 'null', 'Nilai identifier baris (`vibe:table:value`) pada event `vibe-table-selection-change`.'],
        ],
        'cell_props' => [
            ['align', "'left' | 'center' | 'right'", "'left'", 'Perataan teks horizontal pada sel data `<td>`.'],
            ['variant', "'default' | 'strong' | 'muted'", "'default'", 'Varian ketebalan dan kontras teks sel (`strong` tebal atau `muted`).'],
            ['nowrap', 'bool', 'false', 'Menambahkan `whitespace-nowrap` mencegah teks turun baris.'],
        ],
        'empty_props' => [
            ['title', 'string', "Terlokalisasi (`__('vibe/table.no_data')`)", 'Judul utama pesan kosong di tengah baris tabel.'],
            ['description', 'string | null', 'null', 'Keterangan penjelas opsional di bawah `title`.'],
            ['colspan', 'int', '100', 'Atribut HTML `colspan` merentang penuh di seluruh kolom tabel.'],
        ],
        'slots' => [
            ['<vibe:table.rows>', 'Pembungkus semantik `<tbody>` dengan garis pemisah `divide-table-border`.'],
            ['<vibe:table.footer>', 'Pembungkus semantik `<tfoot>` bergaya `bg-table-footer` untuk baris total/ringkasan.'],
            ['#icon (<vibe:table.empty>)', 'Slot bernama untuk mengganti ikon kaca pembesar bawaan di state kosong.'],
        ],
        'events' => [
            ['vibe-table-selection-change', '{ values }', 'Dipancarkan setiap kali seleksi baris berubah lewat checkbox, Shift+Click, atau Shift+Drag.'],
        ],
    ],
];
