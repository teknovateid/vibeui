<?php

return [
    'title' => 'Switch',
    'badge' => 'Komponen',
    'group' => 'Form & Input',
    'description' => 'Komponen toggle switch aksesibel dengan animasi thumb halus, enam warna aksen semantik, lima ukuran proporsional, penempatan label fleksibel, dan slot ikon di dalam thumb.',

    'hero_preview' => [
        'title' => 'Pratinjau Unggulan Switch',
        'label' => 'Notifikasi deployment real-time',
        'desc' => 'Kirim pemberitahuan ke tim segera setelah proses build produksi selesai.',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Publikasikan `<vibe:switch>` ke proyek Anda melalui Artisan CLI.',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Cara Penggunaan',
        'desc' => 'Gunakan `<vibe:switch>` sebagai kontrol `role="switch"` dengan `name` atau `wire:model`.',
        'blade_title' => 'Switch Dasar',
    ],

    'basic_usage' => [
        'title' => 'Penggunaan Dasar',
        'desc' => 'Gunakan `<vibe:switch>` bersama `label` dan `description` untuk mengaktifkan atau menonaktifkan pengaturan.',
        'preview_title' => 'Switch Standar',
        'airplane_label' => 'Mode Pesawat',
        'airplane_desc' => 'Matikan semua koneksi nirkabel dan bluetooth saat berada di pesawat.',
    ],

    'variants' => [
        'title' => 'Varian Warna',
        'desc' => 'Mendukung aksen track semantik: `primary`, `secondary`, `success`, `warning`, `danger` (`destructive`), dan `info`.',
        'preview_title' => 'Semua Varian Warna Switch',
        'primary_label' => 'Primary (Default Kontras Tinggi)',
        'secondary_label' => 'Secondary (Netral Lembut)',
        'success_label' => 'Success (Autentikasi 2FA Aktif)',
        'warning_label' => 'Warning (Peringatan Kuota Data)',
        'danger_label' => 'Danger / Destructive (Hapus Akun Otomatis)',
        'info_label' => 'Info (Sinkronisasi Cloud)',
    ],

    'sizes' => [
        'title' => 'Ukuran',
        'desc' => 'Tersedia dalam 5 ukuran proporsional: `xs`, `sm`, `md` (default), `lg`, dan `xl`.',
        'preview_title' => 'Ukuran Switch',
        'xs' => 'Ekstra Kecil (xs)',
        'sm' => 'Ukuran Kecil (sm)',
        'md' => 'Ukuran Sedang (md - Default)',
        'lg' => 'Ukuran Besar (lg)',
        'xl' => 'Ekstra Besar (xl)',
    ],

    'placement' => [
        'title' => 'Penempatan Label (Right, Left & Justify)',
        'desc' => 'Atur perataan label via `labelPlacement`: `right` (default), `left`, atau `justify` (baris pengaturan penuh kiri-kanan).',
        'preview_title' => 'Penempatan Label & Settings Row',
        'right_label' => 'Label di Kanan (Default)',
        'left_label' => 'Label di Kiri',
        'notif_title' => 'Notifikasi Push',
        'notif_desc' => 'Dapatkan pemberitahuan seketika saat ada pesan baru.',
        'dark_title' => 'Mode Gelap Otomatis',
        'dark_desc' => 'Sesuaikan tema secara otomatis mengikuti preferensi sistem perangkat Anda.',
    ],

    'icons' => [
        'title' => 'Ikon di Dalam Thumb (Slot)',
        'desc' => 'Sisipkan `<svg>` ke dalam slot default `<vibe:switch>` untuk ditampilkan di dalam bulatan thumb geser.',
        'preview_title' => 'Switch dengan Ikon Thumb',
        'theme_label' => 'Mode Gelap',
        'theme_desc' => 'Alihkan mode tampilan antara terang dan gelap.',
        'security_label' => 'Kunci Keamanan',
        'security_desc' => 'Wajibkan PIN atau biometrik setiap membuka aplikasi.',
    ],

    'states' => [
        'title' => 'Status Komponen (Disabled & Error)',
        'desc' => 'Mendukung status `disabled` saat OFF maupun ON serta validasi error Laravel (`error`).',
        'preview_title' => 'Status Disabled & Error',
        'disabled_off_label' => 'Fitur Terkunci (Disabled OFF)',
        'disabled_off_desc' => 'Memerlukan langganan paket Pro untuk mengaktifkan.',
        'disabled_on_label' => 'Fitur Wajib (Disabled ON)',
        'disabled_on_desc' => 'Pengaturan ini dikelola oleh kebijakan sistem organisasi.',
        'error_label' => 'Syarat & Ketentuan Layanan',
        'error_desc' => 'Persetujuan kebijakan privasi pengguna.',
        'error_message' => 'Anda wajib menyetujui syarat & ketentuan layanan untuk melanjutkan.',
    ],

    'test' => [
        'title' => 'Pengujian Form ($request->all())',
        'desc' => 'Uji coba pengiriman nilai `<vibe:switch>` langsung ke `FormController@store` serta periksa payload `$request->all()`.',
        'preview_title' => 'Form Testing Sandbox',
        'card_title' => 'Pengaturan Akun & Notifikasi',
        'card_desc' => 'Uji coba pengiriman nilai boolean toggle switch langsung ke backend controller.',
        'push_label' => 'Notifikasi Push',
        'push_desc' => 'Terima pembaruan penting secara real-time',
        'backup_label' => 'Pencadangan Otomatis',
        'backup_desc' => 'Sinkronisasi data ke cloud setiap 24 jam',
        'security_label' => 'Peringatan Keamanan Kritis',
        'security_desc' => 'Kirim SMS darurat saat terdeteksi login baru',
        'marketing_label' => 'Email Promo & Buletin',
        'marketing_desc' => 'Dapatkan tips mingguan dan info penawaran menarik',
        'submit_btn' => 'Kirim Form & Uji $request->all()',
    ],

    'props' => [
        'title' => 'Referensi API',
        'desc' => 'Spesifikasi lengkap properti dan slot yang tersedia pada `<vibe:switch>`.',
        'main_title' => 'Properti <vibe:switch>',
        'columns' => [
            'prop' => 'Prop',
            'type' => 'Tipe',
            'default' => 'Default',
            'desc' => 'Deskripsi',
        ],
        'items' => [
            'name' => 'Atribut `name` input form. Otomatis terisi dari `wire:model` bila tidak ditentukan.',
            'id' => 'ID unik HTML yang menghubungkan `<input type="checkbox" switch>` dengan `<label>`.',
            'value' => 'Nilai `value` saat aktif (otomatis menggunakan `1` bila `name` ada dan `value` bernilai `null`).',
            'label' => 'Teks label utama yang tampil di samping tombol switch.',
            'description' => 'Teks panduan opsional yang tampil di bawah label.',
            'checked' => 'Status awal aktif (ON) atau nonaktif (OFF).',
            'size' => 'Tinggi track, ukuran bulatan thumb, dan skala teks label.',
            'variant' => 'Preset warna latar track saat kondisi aktif.',
            'labelPlacement' => 'Perataan posisi label terhadap track switch.',
            'disabled' => 'Menonaktifkan interaksi dan memudarkan tampilan visual switch.',
            'error' => 'Pesan error validasi eksplisit atau flag boolean status error.',
            'errorName' => 'Kunci `$errors` Laravel alternatif jika berbeda dari `name`.',
            'wrapperClass' => 'Kelas Tailwind tambahan yang digabung ke pembungkus terluar.',
        ],
    ],

    'slots' => [
        'title' => 'Slots',
        'items' => [
            'default' => 'Ikon SVG opsional yang dirender di dalam bulatan thumb geser (`[&>svg]:size-[70%]`).',
        ],
    ],
];
