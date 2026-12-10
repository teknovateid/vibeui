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
        'desc' => 'Publikasikan `<vibe:switch>`, `<vibe:switch.group>`, dan `<vibe:switch.all>` ke proyek Anda melalui Artisan CLI.',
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

    'switch_group' => [
        'title' => 'Switch Group & Toggle Semua (<vibe:switch.group>)',
        'desc' => 'Bungkus kumpulan switch di dalam `<vibe:switch.group>` menggunakan `check-all` atau `<vibe:switch.all>` kustom agar satu sakelar induk mengaktifkan atau mematikan semua child switch sekaligus.',
        'preview_title' => 'Switch Group Interaktif (check-all)',
        'group_label' => 'Saluran Notifikasi',
        'group_desc' => 'Aktifkan seluruh saluran sekaligus atau sesuaikan masing-masing kanal pengiriman.',
        'all_label' => 'Aktifkan semua saluran',
        'email_label' => 'Notifikasi Email',
        'push_label' => 'Peringatan Push',
        'sms_label' => 'Verifikasi SMS',
        'webhook_label' => 'Event Webhook',
        'custom_title' => 'Kartu Pengaturan Penuh dengan <vibe:switch.all>',
        'custom_desc' => 'Gabungkan `<vibe:card>`, `labelPlacement="justify"`, dan `<vibe:switch.all>` untuk daftar pengaturan tepi-ke-tepi dengan satu tombol induk.',
        'custom_preview_title' => 'Kartu Pengaturan dengan Sakelar Induk',
        'custom_all_label' => 'Aktifkan semua perlindungan keamanan',
        'custom_all_desc' => 'Nyalakan atau matikan seluruh proteksi akun opsional dalam sekali klik',
        'lock_label' => 'Wajib 2FA Perangkat Keras',
        'lock_desc' => 'Dikelola oleh kebijakan organisasi (terkunci)',
        'backup_label' => 'Audit Sesi Harian',
        'backup_desc' => 'Pantau aktivitas login mencurigakan dari perangkat baru',
        'audit_label' => 'Notifikasi Akses API',
        'audit_desc' => 'Terima peringatan instan saat token akses baru dibuat',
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
        'desc' => 'Spesifikasi lengkap properti dan slot yang tersedia pada `<vibe:switch>`, `<vibe:switch.group>`, dan `<vibe:switch.all>`.',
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

    'group_props' => [
        'title' => 'Properti <vibe:switch.group>',
        'items' => [
            'label' => 'Judul `<legend>` fieldset di atas kelompok switch.',
            'description' => 'Teks panduan tambahan yang tampil di bawah legend.',
            'orientation' => 'Arah tata letak anak: bertumpuk (`vertical`), sebaris (`horizontal`), atau `grid`.',
            'columns' => 'Jumlah kolom layar lebar saat `orientation="grid"`.',
            'required' => 'Menambahkan penanda bintang merah `*` pada judul fieldset.',
            'disabled' => 'Menonaktifkan semua switch beserta sakelar induk di dalam fieldset.',
            'checkAll' => 'Menampilkan switch aktifkan-semua bawaan di atas anak (isi string untuk mengatur teks labelnya).',
            'checkAllLabel' => 'Teks label eksplisit untuk switch aktifkan-semua bawaan.',
            'checkAllDescription' => 'Keterangan bantu opsional di bawah switch aktifkan-semua bawaan.',
            'variant' => 'Warna track aktif untuk switch induk bawaan.',
            'size' => 'Ukuran skala untuk switch induk bawaan.',
            'labelPlacement' => 'Penempatan label untuk switch induk bawaan.',
            'error' => 'Pesan error tingkat grup eksplisit atau flag boolean error.',
            'errorName' => 'Kunci `$errors` Laravel untuk melacak error validasi tingkat grup.',
        ],
    ],

    'all_props' => [
        'title' => 'Properti <vibe:switch.all>',
        'desc' => 'Meneruskan seluruh properti `<vibe:switch>` (`variant`, `size`, `labelPlacement`, `description`, slot ikon thumb) dan otomatis mengikat `data-vibe-group-all="true"` pada `<vibe:switch.group>` terdekat.',
        'items' => [
            'label' => 'Teks label untuk switch induk (default `Select all` / `Pilih semua`).',
        ],
    ],

    'slots' => [
        'title' => 'Slots',
        'items' => [
            'default' => 'Ikon SVG opsional yang dirender di dalam bulatan thumb geser (`[&>svg]:size-[70%]`).',
        ],
    ],
];
