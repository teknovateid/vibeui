<?php

return [
    'pagination' => [
        'title' => 'Pagination',
        'description' => 'Bilah paginasi React aksesibel yang mendukung nomor halaman berjendela `standard`, mode `simple`, dan `cursor` beserta target gulir halus dan lokalisasi label penuh.',
        'usage' => ['desc' => 'Render `<Pagination>` bersama `currentPage`, `lastPage`, dan `onPageChange` (atau `onPrevious`/`onNext` untuk aliran cursor). Default memakai `mode="standard"` dan `maxVisible={7}`.'],
        'sections' => [
            'modes' => ['title' => 'Mode Standard, Simple & Cursor', 'desc' => 'Beralih antara deretan tombol nomor halaman berjendela (`standard`), ringkasan Prev/Next ringkas (`simple`), dan mode `cursor` dengan prop eksplisit `hasPrevPage`/`hasMorePages`.'],
            'labels_scroll' => ['title' => 'Kustomisasi `labels`, `maxVisible` & `scrollTo`', 'desc' => 'Terjemahkan seluruh string status/tombol sesuai bahasa aplikasi, batasi jumlah nomor halaman terlihat, dan gulir halus ke elemen target setiap pindah halaman.'],
        ],
        'props' => [
            'currentPage' => 'Nomor halaman aktif berbasis 1.',
            'lastPage' => 'Jumlah halaman maksimum untuk mode `standard` dan `simple`.',
            'total' => 'Total item hasil untuk menghitung teks ringkasan (`Showing X to Y of Z results`).',
            'perPage' => 'Jumlah baris per halaman untuk menurunkan indeks `from` dan `to` otomatis.',
            'from' => 'Angka indeks awal eksplisit menggantikan perhitungan otomatis.',
            'to' => 'Angka indeks akhir eksplisit menggantikan perhitungan otomatis.',
            'mode' => 'Tampilan paginasi: tombol angka berjendela (`standard`), ringkas (`simple`), atau navigasi cursor (`cursor`).',
            'hasMorePages' => 'Menyalakan tombol Berikutnya pada mode `cursor` (otomatis bila `currentPage < lastPage`).',
            'hasPrevPage' => 'Menyalakan tombol Sebelumnya pada mode `cursor` (otomatis bila `currentPage > 1`).',
            'maxVisible' => 'Batas jumlah tombol nomor halaman sebelum disisipkan pemisah `...`.',
            'scrollTo' => 'Selektor CSS yang digulir halus ke atas setelah halaman berganti (`false` menonaktifkan gulir).',
            'labels' => 'Objek opsional pengubah label `showing`, `to`, `of`, `results`, `previous`, dan `next`.',
            'onPageChange' => 'Callback yang terpanggil membawa angka halaman tujuan saat diklik.',
            'onPrevious' => 'Handler tombol Sebelumnya kustom (cocok untuk token cursor atau kunjungan Inertia).',
            'onNext' => 'Handler tombol Berikutnya kustom (cocok untuk token cursor atau kunjungan Inertia).',
            'className' => 'Class Tailwind tambahan pada pembungkus `.vibe-pagination`.',
        ],
    ],
];
