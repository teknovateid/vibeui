<?php

return [
    'title' => 'Checkbox',
    'badge' => 'Komponen',
    'group' => 'Form & Input',
    'description' => 'Komponen checkbox yang dapat disesuaikan untuk toggle boolean atau pilihan jamak array, mendukung state indeterminate, varian card interaktif, lima ukuran proporsional, serta tata letak grup.',

    'hero_preview' => [
        'title' => 'Pratinjau Unggulan Checkbox',
        'label' => 'Aktifkan pencadangan cloud otomatis',
        'desc' => 'Enkripsi dan cadangkan berkas workspace setiap 24 jam.',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Publikasikan `<vibe:checkbox>`, `<vibe:checkbox.group>`, dan `<vibe:checkbox.all>` ke proyek Anda melalui Artisan CLI.',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Cara Penggunaan',
        'desc' => 'Hubungkan checkbox boolean dengan `name`, `label`, serta opsional `checked` atau `wire:model`.',
        'blade_title' => 'Checkbox Dasar',
    ],

    'basic_usage' => [
        'title' => 'Penggunaan Dasar',
        'desc' => 'Gunakan `<vibe:checkbox>` dengan prop `label` dan `name` untuk persetujuan form maupun opsi boolean.',
        'preview_title' => 'Checkbox Standar',
        'label' => 'Saya menyetujui syarat dan ketentuan',
        'desc_text' => 'Anda harus menyetujui kebijakan privasi kami sebelum melanjutkan.',
    ],

    'indeterminate' => [
        'title' => 'State Indeterminate',
        'desc' => 'Berikan `:indeterminate="true"` untuk menampilkan status pemilihan sebagian seperti kotak centang induk "Pilih Semua".',
        'preview_title' => 'Indeterminate Checkbox',
        'label' => 'Pilih semua modul (3 dari 5 terpilih)',
    ],

    'sizes' => [
        'title' => 'Ukuran',
        'desc' => 'Tersedia dalam 5 ukuran proporsional: `xs`, `sm`, `md` (default), `lg`, dan `xl`.',
        'preview_title' => 'Ukuran Checkbox',
        'xs' => 'Ekstra Kecil (xs)',
        'sm' => 'Ukuran Kecil (sm)',
        'md' => 'Ukuran Sedang (md - Default)',
        'lg' => 'Ukuran Besar (lg)',
        'xl' => 'Ekstra Besar (xl)',
    ],

    'variants' => [
        'title' => 'Varian Warna Semantik',
        'desc' => 'Mendukung preset aksen semantik: `primary`, `secondary`, `success`, `warning`, `danger` (`destructive`), dan `info`.',
        'preview_title' => 'Varian Warna Checkbox',
    ],

    'card' => [
        'title' => 'Varian Card (Pilihan Berbentuk Kartu)',
        'desc' => 'Gunakan `variant="card"` (atau `:card="true"`) untuk menampilkan kartu pilihan interaktif, opsional bersama `color` atau `hide-indicator`.',
        'preview_title' => 'Checkbox Card',
        'opt1_title' => 'Notifikasi Email',
        'opt1_desc' => 'Terima rangkuman mingguan dan laporan aktivitas sistem langsung ke inbox Anda.',
        'opt2_title' => 'Autentikasi Dua Langkah (2FA)',
        'opt2_desc' => 'Tingkatkan keamanan akun dengan verifikasi kode OTP setiap kali login.',
        'card_hidden_title' => 'Card Tanpa Indikator Checkbox',
        'card_hidden_desc' => 'Sembunyikan kotak centang visual pada kartu pilihan dengan atribut `hide-indicator`.',
        'hidden1_title' => 'Paket Pro',
        'hidden1_desc' => 'Analitik tingkat lanjut, dukungan prioritas, dan integrasi custom domain.',
        'hidden2_title' => 'Paket Enterprise',
        'hidden2_desc' => 'Infrastruktur khusus, dukungan telepon 24/7, dan SLA khusus.',
    ],

    'checkbox_group' => [
        'title' => 'Checkbox Group & Pilih Semua (<vibe:checkbox.group>)',
        'desc' => 'Bungkus checkbox sejenis di dalam `<vibe:checkbox.group>` untuk legend grup terpadu, tata letak `vertical`/`horizontal`/`grid`, dan sinkronisasi centang-semua otomatis (`check-all` atau `<vibe:checkbox.all>`) lengkap dengan status indeterminate.',
        'preview_title' => 'Grup Centang Semua Interaktif (check-all)',
        'group_label' => 'Pilih Keahlian Utama',
        'group_desc' => 'Centang satu per satu atau gunakan checkbox induk di atas untuk memilih/membatalkan seluruh opsi aktif.',
        'all_label' => 'Pilih semua keahlian',
        'custom_title' => 'Kontrol Pilih Semua Kustom (<vibe:checkbox.all>)',
        'custom_desc' => 'Letakkan `<vibe:checkbox.all>` di mana saja di dalam `<vibe:checkbox.group>` untuk tata letak kustom, mode kartu, atau daftar dengan item terkunci (`disabled`).',
        'custom_preview_title' => 'Pilih Semua Kustom dengan Opsi Terkunci',
        'perm_group_label' => 'Cakupan Izin API Key',
        'perm_group_desc' => 'Izin bertanda disabled tetap aman tidak berubah saat Pilih Semua ditekan.',
        'perm_all_label' => 'Berikan semua izin opsional',
        'perm_read' => 'Baca data workspace',
        'perm_write' => 'Tulis & deploy rilis',
        'perm_billing' => 'Kelola tagihan & faktur',
        'perm_audit' => 'Log audit permanen (Wajib)',
    ],

    'test' => [
        'title' => 'Pengujian Form ($request->all())',
        'desc' => 'Uji coba pengiriman checkbox tunggal (boolean) dan kelompok array (`notifications[]`) ke `FormController@store` serta periksa payload `$request->all()`.',
        'preview_title' => 'Form Testing Sandbox',
        'card_title' => 'Pilihan Layanan & Persetujuan',
        'card_desc' => 'Uji coba pengiriman nilai checkbox tunggal (boolean) dan kelompok array ke backend controller.',
        'agree_label' => 'Saya menyetujui syarat & ketentuan layanan',
        'agree_desc' => 'Wajib dicentang sebelum melanjutkan pendaftaran',
        'channels_group_label' => 'Saluran Notifikasi (Array)',
        'channels_group_desc' => 'Pilih kanal komunikasi yang diinginkan',
        'channel_email' => 'Notifikasi Email',
        'channel_sms' => 'Notifikasi SMS',
        'channel_whatsapp' => 'Notifikasi WhatsApp',
        'addons_heading' => 'Paket Addon Tambahan',
        'addon_backup_label' => 'Cloud Backup 100GB',
        'addon_backup_desc' => 'Pencadangan otomatis setiap malam',
        'addon_support_label' => 'Prioritas Support 24/7',
        'addon_support_desc' => 'Respon tiket di bawah 15 menit',
        'submit_btn' => 'Kirim Form & Uji $request->all()',
    ],

    'props' => [
        'title' => 'Referensi API',
        'desc' => 'Spesifikasi lengkap properti dan slot untuk `<vibe:checkbox>`, `<vibe:checkbox.group>`, dan `<vibe:checkbox.all>`.',
        'main_title' => 'Properti <vibe:checkbox>',
        'columns' => [
            'prop' => 'Prop',
            'type' => 'Tipe',
            'default' => 'Default',
            'desc' => 'Deskripsi',
        ],
        'items' => [
            'name' => 'Atribut `name` input form. Otomatis mendeteksi `wire:model` bila `name` tidak ditentukan.',
            'id' => 'ID unik HTML yang menghubungkan `<input type="checkbox">` dengan `<label>`.',
            'value' => 'Nilai form yang dikirimkan saat checkbox dalam kondisi tercentang.',
            'label' => 'Teks label utama di samping kotak centang atau di dalam kartu.',
            'description' => 'Teks panduan opsional yang tampil di bawah label utama.',
            'checked' => 'Status centang awal saat checkbox pertama kali dirender.',
            'indeterminate' => 'Menampilkan garis minus horizontal untuk status pemilihan sebagian.',
            'size' => 'Ukuran kotak centang, ikon centang, dan tipografi label.',
            'variant' => 'Preset warna semantik atau tampilan kartu `card`.',
            'color' => 'Override warna aksen saat menggabungkan tampilan kartu dengan warna semantik (`primary`, `success`, dll.).',
            'card' => 'Aktifkan gaya kartu pilihan secara eksplisit bersama varian warna semantik.',
            'indicator' => 'Mengontrol visibilitas kotak indikator centang (`false` untuk kartu pilihan tanpa kotak).',
            'hideIndicator' => 'Flag boolean praktis untuk menyembunyikan indikator kotak centang.',
            'info' => 'Catatan bantuan kecil yang tampil di bawah kontrol checkbox.',
            'error' => 'Pesan error validasi eksplisit atau flag boolean status error.',
            'errorName' => 'Kunci `$errors` Laravel alternatif jika berbeda dari `name`.',
            'disabled' => 'Atribut native HTML yang diteruskan ke input untuk menonaktifkan interaksi.',
            'wrapperClass' => 'Kelas CSS Tailwind tambahan untuk elemen pembungkus terluar.',
        ],
    ],

    'group_props' => [
        'title' => 'Properti <vibe:checkbox.group>',
        'items' => [
            'label' => 'Judul `<legend>` fieldset di atas kelompok checkbox.',
            'description' => 'Teks panduan tambahan yang tampil di bawah legend.',
            'orientation' => 'Arah tata letak anak: bertumpuk (`vertical`), sebaris (`horizontal`), atau `grid`.',
            'columns' => 'Jumlah kolom layar lebar saat `orientation="grid"`.',
            'required' => 'Menambahkan penanda bintang merah `*` pada judul fieldset.',
            'disabled' => 'Menonaktifkan semua checkbox beserta kontrol pilih-semua di dalam fieldset.',
            'checkAll' => 'Menampilkan checkbox pilih-semua bawaan di atas anak (isi string untuk langsung mengatur teks labelnya).',
            'checkAllLabel' => 'Teks label eksplisit untuk checkbox pilih-semua bawaan.',
            'checkAllDescription' => 'Keterangan bantu opsional di bawah checkbox pilih-semua bawaan.',
            'variant' => 'Varian warna semantik untuk checkbox pilih-semua bawaan.',
            'size' => 'Ukuran skala untuk checkbox pilih-semua bawaan.',
            'error' => 'Pesan error tingkat grup eksplisit atau flag boolean error.',
            'errorName' => 'Kunci `$errors` Laravel untuk melacak error validasi tingkat grup.',
        ],
    ],

    'all_props' => [
        'title' => 'Properti <vibe:checkbox.all>',
        'desc' => 'Meneruskan seluruh properti gaya `<vibe:checkbox>` (`variant`, `size`, `description`, `card`, dll.) dan otomatis mengikat `data-vibe-group-all="true"` pada `<vibe:checkbox.group>` terdekat.',
        'items' => [
            'label' => 'Teks label untuk checkbox induk (default `Select all` / `Pilih semua`).',
        ],
    ],

    'slots' => [
        'title' => 'Slots',
        'items' => [
            'default' => 'Konten label sebaris cadangan saat `label` dikosongkan, atau konten tambahan di dalam mode kartu.',
        ],
    ],
];
