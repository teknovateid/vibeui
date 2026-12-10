<?php

return [
    'title' => 'Show (Data Binding)',
    'badge' => 'Komponen',
    'group' => 'Komponen UI',
    'description' => 'Sistem pengikatan data JSON otomatis ke DOM yang memadukan pemicu AJAX `<vibe:button.show>` dengan `<vibe:show>`, `<vibe:show.each>`, atribut (`vibe:show:attr`), loop array, dan komponen form Vibe UI.',

    'hero_preview' => [
        'title' => 'Pratinjau Data Show & Binding',
        'trigger_btn' => 'Lihat Data Pengguna',
        'modal_name_label' => 'Nama Lengkap',
        'modal_email_label' => 'Alamat Email',
        'modal_bio_label' => 'Biografi Singkat',
        'modal_role_label' => 'Peran Akun',
        'modal_min_spent_label' => 'Min. Belanja',
        'modal_active_label' => 'Status Akun Aktif',
        'products_heading' => 'Produk Terdaftar',
        'col_no' => 'No',
        'col_product' => 'Nama Produk',
        'col_price' => 'Harga',
        'empty_products' => 'Tidak ada produk.',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Tersedia bawaan pada Vibe UI; publish template `<vibe:show>` yang dapat dimodifikasi kapan saja:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Penggunaan Dasar',
        'desc' => 'Letakkan `<vibe:show key="..." />` (atau `vibe:show="..."`) di dalam kontainer yang diisi via `<vibe:button.show>`, dispatch Livewire `$this->dispatch(\'vibe:show\')`, atau `VibeShow.populate()`.',
        'blade_title' => 'resources/views/example.blade.php',
        'trigger_btn' => 'Muat Rincian',
    ],

    'basic_usage' => [
        'title' => 'Pengikatan Kunci & Dot-Notation',
        'desc' => 'Tampilkan nilai properti bersarang dengan `<vibe:show key="user.profile.name" />` atau `<span vibe:show="items[0].title"></span>`.',
        'preview_title' => 'Binding Teks Tunggal & Properti Bersarang',
    ],

    'advanced_binding' => [
        'title' => 'Binding Atribut & HTML Aman',
        'desc' => 'Ikat URL atau atribut dinamis melalui `vibe:show:attr="src"` (`<vibe:show attr="src" />`), serta sisipkan HTML aman ter-sanitasi menggunakan `vibe:show:html` (`<vibe:show html />`).',
        'preview_title' => 'Atribut Dinamis (vibe:show:attr) & HTML Aman (vibe:show:html)',
    ],

    'button_show' => [
        'title' => 'Pemicu Fetch AJAX (<vibe:button.show>)',
        'desc' => 'Komponen `<vibe:button.show>` memanggil endpoint JSON pada `url`, menampilkan spinner loading, mengisi data ke `target`, dan otomatis membuka Modal atau Sheet target.',
        'preview_title' => 'Target Modal, Sheet & Kartu Inline',
        'trigger_btn' => 'Tampilkan di Modal',
        'trigger_sheet_btn' => 'Buka di Side Sheet',
        'trigger_inline_btn' => 'Muat ke Kartu',
        'waiting_title' => 'Menunggu data...',
        'waiting_subtitle' => 'Klik tombol "Muat ke Kartu" di atas untuk mengisi area ini.',
    ],

    'looping' => [
        'title' => 'Perulangan Array & Daftar (<vibe:show.each>)',
        'desc' => 'Ulangi baris tabel (`as="tbody"`) atau grid kartu (`as="div"`) lewat `<vibe:show.each>` maupun `vibe:show:each`. Mendukung counter `$iteration` (mulai 1), `$index` (mulai 0), `empty`, dan `.` untuk array primitif.',
        'preview_title' => 'Perulangan Baris Tabel (`vibe:show.each` / `vibe:show:each`)',
        'grid_preview_title' => 'Daftar Tag Array Primitif (`vibe:show="."`)',
    ],

    'components_support' => [
        'title' => 'Sinkronisasi Komponen Form Vibe UI',
        'desc' => 'Semua komponen seperti `<vibe:input>`, `<vibe:input.currency>`, `<vibe:textarea>`, `<vibe:select>`, `<vibe:checkbox>`, `<vibe:radio>`, `<vibe:switch>`, `<vibe:range>`, `<vibe:avatar>`, dan `<vibe:badge>` di dalam target otomatis terisi melalui atribut `name` atau `vibe:show`.',
        'preview_title' => 'Kontrol Form Tersinkronisasi',
    ],

    'javascript_api' => [
        'title' => 'API JavaScript & Dispatch Livewire',
        'desc' => 'Isi kontainer secara manual lewat `VibeShow.populate(data, el)` atau `VibeShow.fetchAndShow()`, atau kirim data dari Livewire lewat `$this->dispatch(\'vibe:show\', target: \'id\', data: $data)`.',
        'preview_title' => 'Demo Interaktif VibeShow.populate() & Event DOM',
        'demo_btn' => 'Jalankan VibeShow.populate()',
        'default_title' => 'Menunggu Pembaruan Programatik',
        'default_desc' => 'Klik tombol di atas untuk mengisi kartu ini secara dinamis dan pantau event `vibe:show:success`.',
    ],

    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Props, direktif atribut HTML, serta event JavaScript yang diverifikasi langsung dari `resources/views/vibe/show/*.blade.php` dan `resources/js/vibe/show.js`.',
        'show_title' => 'Props <vibe:show>',
        'each_title' => 'Props <vibe:show.each>',
        'directives_title' => 'Atribut HTML & Variabel Loop',
        'directives_headers' => ['Atribut / Variabel', 'Konteks', 'Keterangan'],
        'events_title' => 'API JS & Event DOM',
        'events_headers' => ['Helper / Event', 'Argumen / Detail', 'Keterangan'],
        'show_props' => [
            ['key', 'string | null', 'null', 'Path kunci JSON (notasi titik atau kurung) dari payload (`vibe:show`).'],
            ['as', 'string', "'span'", 'Nama tag HTML pembungkus nilai (`span`, `p`, `img`, `a`, dll.).'],
            ['html', 'bool', 'false', 'Menambahkan `vibe:show:html` agar konten HTML aman ter-sanitasi dirender via `setSafeHtml`.'],
            ['attr', 'string | null', 'null', 'Menentukan nama atribut DOM target (`vibe:show:attr`, misal `src`, `href`, `alt`).'],
        ],
        'each_props' => [
            ['key', 'string | null', 'null', 'Path koleksi array dari respon JSON (`vibe:show:each`).'],
            ['as', 'string', "'div'", 'Tag kontainer pembungkus hasil duplikasi `<template>` (`tbody`, `ul`, `div`).'],
            ['empty', 'string | null', 'null', 'Pesan cadangan yang otomatis ditampilkan pada `[vibe:show:empty]` saat array kosong.'],
            ['emptyColspan', 'int | string | null', 'null', 'Atribut `colspan` baris kosong ketika memakai `as="tbody"`.'],
        ],
        'directives' => [
            ['vibe:show="path"', 'Elemen apa saja', 'Mengikat teks (`textContent`) atau nilai komponen Vibe UI sesuai path JSON.'],
            ['vibe:show:attr="name"', '<img>, <a>, dll.', 'Mengikat URL aman atau nilai string ke atribut HTML yang ditentukan.'],
            ['vibe:show:html', '<div>, <p>', 'Merender HTML tersanitasi aman (`setSafeHtml`) menggantikan teks biasa.'],
            ['vibe:show:each="path"', '<tbody|div>', 'Mengulang isi `<template>` per item array; menampilkan `[vibe:show:empty]` jika kosong.'],
            ['vibe:show="."', 'Dalam loop', 'Mengikat nilai langsung item pada array primitif (string atau angka).'],
            ['vibe:show="$iteration"', 'Dalam loop', 'Nomor urut iterasi loop berbasis 1 (dimulai dari 1).'],
            ['vibe:show="$index"', 'Dalam loop', 'Indeks array iterasi loop berbasis 0 (dimulai dari 0).'],
        ],
        'events' => [
            ['VibeShow.populate(data, el)', 'object, Element', 'Mengikat objek JS langsung ke seluruh elemen target di dalam `el`.'],
            ['VibeShow.fetchAndShow(trigger, opts)', 'Element | null, object', 'Memicu request JSON AJAX lalu mengisi dan membuka target secara terprogram.'],
            ['vibe:show', '{ target, data }', 'Event Window (dari `$this->dispatch` Livewire atau `$dispatch` Alpine) untuk mengisi & membuka target.'],
            ['vibe:show:updated', '{ value }', 'Event elemen saat nilai pengikatan `[vibe:show]` diperbarui.'],
            ['vibe:show:success', '{ data }', 'Event kontainer yang dipancarkan setelah `populate()` selesai mengikat seluruh anak elemen.'],
        ],
    ],
];
