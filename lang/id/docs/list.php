<?php

return [
    'title' => 'List',
    'badge' => 'Display',
    'group' => 'Display',
    'description' => 'List semantik vertikal dan horizontal tanpa JavaScript (`<ul>`, `<ol>`, `<dl>`) untuk feed aktivitas, baris pengaturan, marker, daftar tautan interaktif, ringkasan key-value, dan empty state.',

    'hero_preview' => [
        'title' => 'Daftar Anggota Tim',
        'header' => 'Anggota Aktif',
        'header_count' => '3 online',
        'n_name' => 'Nadia Putri',
        'n_role' => 'Staff Infrastructure Engineer',
        'n_badge' => 'Owner',
        'r_name' => 'Rafi Pratama',
        'r_role' => 'Product Designer',
        'r_badge' => 'Editor',
        's_name' => 'Siti Aisyah',
        's_role' => 'QA Lead',
        's_badge' => 'Viewer',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Publikasikan view komponen Blade langsung ke aplikasi Anda melalui Artisan. Tidak diperlukan aset JavaScript tambahan.',
        'cli_title' => 'Artisan CLI',
    ],

    'usage' => [
        'title' => 'Penggunaan',
        'desc' => 'Susun `<vibe:list>` bersama `<vibe:list.item>`. Secara bawaan memakai `as="ul"`, `variant="divided"`, `size="md"`, dan `marker="none"`.',
        'blade_title' => 'List Dasar',
        'item_1_title' => 'Pengaturan profil',
        'item_1_desc' => 'Perbarui nama tampilan dan avatar Anda.',
        'item_2_title' => 'Keamanan',
        'item_2_desc' => 'Kelola kata sandi dan passkey.',
    ],

    'variants' => [
        'title' => 'Varian',
        'desc' => 'Pilih gaya permukaan `divided`, `bordered`, `flush`, atau `default` agar selaras dengan kartu, sidebar, maupun layout inline.',
        'preview_title' => 'Varian List',
        'item_a' => 'Pipeline deploy berhasil',
        'item_b' => 'Migrasi database selesai',
    ],

    'sizes' => [
        'title' => 'Ukuran',
        'desc' => 'Atur kerapatan padding baris secara bersih melalui `size="sm"`, `size="md"`, atau `size="lg"`.',
        'preview_title' => 'Skala Padding',
        'row_title' => 'Pengiriman webhook',
        'row_desc' => '200 OK · 142ms',
    ],

    'markers' => [
        'title' => 'Marker (`disc` & `decimal`)',
        'desc' => 'Gunakan `marker="disc"` bersama `as="ul"` atau `marker="decimal"` bersama `as="ol"` untuk daftar berbutir maupun bernomor.',
        'preview_title' => 'List Berbutir & Bernomor',
        'bullet_1' => 'Tanpa JavaScript tambahan',
        'bullet_2' => 'Markup HTML semantik',
        'bullet_3' => 'Token tema terang & gelap otomatis',
        'step_1' => 'Pasang komponen',
        'step_2' => 'Susun item list',
        'step_3' => 'Sesuaikan varian dan ukuran',
    ],

    'interactive' => [
        'title' => 'Tautan Interaktif & State',
        'desc' => 'Berikan `href` pada `<vibe:list.item>` untuk membuat baris navigasi semantik (dengan `wire:navigate` aktif bawaan). Tandai item aktif memakai `active` dan nonaktifkan dengan `disabled`.',
        'preview_title' => 'Navigasi & State',
        'overview_title' => 'Ringkasan',
        'overview_desc' => 'Metrik penggunaan dan deploy terbaru.',
        'billing_title' => 'Tagihan & Paket',
        'billing_desc' => 'Kelola faktur dan metode pembayaran.',
        'audit_title' => 'Log Audit',
        'audit_desc' => 'Tersedia pada paket Enterprise.',
    ],

    'description_list' => [
        'title' => 'Description List (`as="dl"`)',
        'desc' => 'Padukan `<vibe:list as="dl">` dengan `<vibe:list.detail>` untuk ringkasan key-value seperti detail pesanan, profil pengguna, atau metadata API.',
        'preview_title' => 'Ringkasan Deployment',
        'env_label' => 'Environment',
        'env_value' => 'Production',
        'region_label' => 'Region',
        'region_value' => 'ap-southeast-1 (Singapura)',
        'commit_label' => 'Commit',
        'commit_value' => 'c690d5b9',
        'status_label' => 'Status',
        'status_value' => 'Sehat',
    ],

    'header_empty' => [
        'title' => 'Header & Empty State',
        'desc' => 'Kelompokkan bagian dengan `<vibe:list.header>` dan tangani kondisi tanpa item dengan `<vibe:list.empty>`.',
        'preview_title' => 'State List Kosong',
        'header' => 'Notifikasi',
        'empty_title' => 'Sudah terbaru semua',
        'empty_desc' => 'Notifikasi deploy dan mention baru akan muncul di sini.',
        'empty_cta' => 'Muat ulang',
    ],

    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Spesifikasi lengkap untuk `<vibe:list>` dan seluruh subkomponennya.',
        'list_title' => 'List (`<vibe:list>`)',
        'list_props' => [
            ['as', "'ul' | 'ol' | 'dl'", "'ul'", 'Tag root HTML semantik yang membungkus elemen anak list.'],
            ['variant', "'default' | 'bordered' | 'divided' | 'flush'", "'divided'", 'Gaya latar permukaan, border, dan garis pemisah antar baris.'],
            ['size', "'sm' | 'md' | 'lg'", "'md'", 'Skala padding baris yang dibagikan ke seluruh item lewat atribut group data CSS.'],
            ['marker', "'none' | 'disc' | 'decimal'", "'none'", 'Gaya marker list bawaan browser (diabaikan saat `as="dl"`).'],
            ['hover', 'bool', 'false', 'Menambahkan efek latar hover halus pada baris yang tidak nonaktif.'],
            ['horizontal', 'bool', 'false', 'Menyusun item secara horizontal dengan wrapping dan pembatas vertikal bila sesuai.'],
        ],
        'item_title' => 'List Item (`<vibe:list.item>`)',
        'item_props' => [
            ['title', 'string | null', 'null', 'Shorthand judul utama item.'],
            ['description', 'string | null', 'null', 'Deskripsi sekunder di bawah `title`.'],
            ['href', 'string | null', 'null', 'Merender baris sebagai tautan `<a>` interaktif saat tidak nonaktif.'],
            ['navigate', 'bool', 'true', 'Menambahkan `wire:navigate` pada item tautan saat `href` diisi.'],
            ['active', 'bool', 'false', 'Menyorot baris aktif dengan `aria-current="true"` dan latar `bg-muted/70`.'],
            ['disabled', 'bool', 'false', 'Menonaktifkan interaksi dengan `aria-disabled="true"` dan opacity redup.'],
        ],
        'item_slots_title' => 'Slot List Item',
        'item_slots' => [
            ['leading', 'Elemen pembuka opsional (avatar, ikon, badge, atau indikator status).'],
            ['default', 'Konten bebas di dalam item atau di bawah `description`.'],
            ['trailing', 'Slot kanan opsional (badge, tombol, waktu, atau chevron).'],
        ],
        'detail_title' => 'List Detail (`<vibe:list.detail>`)',
        'detail_props' => [
            ['label', 'string | null', 'null', 'Label istilah yang dirender di dalam `<dt>`.'],
            ['value', 'string | null', 'null', 'Nilai teks biasa di dalam `<dd>` saat default slot kosong.'],
            ['stacked', 'bool', 'false', 'Menumpuk `<dt>` di atas `<dd>` alih-alih grid 3 kolom responsif.'],
        ],
        'empty_title' => 'List Empty (`<vibe:list.empty>`)',
        'empty_props' => [
            ['title', 'string | null', 'null', 'Judul tampilan saat list kosong.'],
            ['description', 'string | null', 'null', 'Deskripsi pendukung singkat di bawah judul.'],
        ],
        'header_slots_title' => 'Slot List Header (`<vibe:list.header>`)',
        'header_slots' => [
            ['default', 'Teks label bagian grup.'],
            ['actions', 'Metadata atau kontrol aksi opsional di sisi kanan.'],
        ],
    ],
];
