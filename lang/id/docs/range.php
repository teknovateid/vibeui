<?php

return [
    'title' => 'Range Slider',
    'badge' => 'Komponen',
    'group' => 'Form & Input',
    'description' => 'Kontrol range slider yang ditingkatkan dengan track terisi aktif, badge nilai live, penanda titik, checkpoint diskrit ketat maupun fleksibel, warna semantik, dan lima ukuran proporsional.',

    'hero_preview' => [
        'title' => 'Pratinjau Unggulan Range Slider',
        'label' => 'Anggaran Cloud Bulanan',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Publikasikan `<vibe:range>` ke proyek Anda melalui Artisan CLI.',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Cara Penggunaan',
        'desc' => 'Ikat rentang numerik kontinu maupun checkpoint bertingkat dengan `<vibe:range>`.',
        'blade_title' => 'Range Slider Dasar',
    ],

    'basic_usage' => [
        'title' => 'Penggunaan Dasar',
        'desc' => 'Gunakan `<vibe:range>` untuk memilih nilai numerik dalam rentang yang ditentukan.',
        'preview_title' => 'Slider Dasar',
        'volume_label' => 'Tingkat Volume',
        'volume_desc' => 'Atur intensitas volume audio pemutar musik.',
    ],

    'value_display' => [
        'title' => 'Indikator Nilai Live & Prefix/Suffix',
        'desc' => 'Gunakan `:showValue="true"` untuk menampilkan badge nilai live, bersama `valuePrefix` atau `valueSuffix` untuk memformat satuan.',
        'preview_title' => 'Slider dengan Nilai Live',
        'budget_label' => 'Anggaran Bulanan',
        'zoom_label' => 'Skala Zoom Layar',
    ],

    'variants' => [
        'title' => 'Varian Warna Semantik',
        'desc' => 'Mendukung preset aksen track via `variant`: `primary` (default), `secondary`, `success`, `warning`, `danger` (`destructive`), dan `info`.',
        'preview_title' => 'Koleksi Varian Warna',
        'primary_label' => 'Primary (Default Theme)',
        'secondary_label' => 'Secondary',
        'success_label' => 'Success (Kapasitas Optimal / Hemat)',
        'warning_label' => 'Warning (Ambang Batas Peringatan)',
        'danger_label' => 'Danger / Destructive (Kritis)',
        'info_label' => 'Info (Informasi / Pengaturan Sistem)',
    ],

    'sizes' => [
        'title' => 'Ukuran',
        'desc' => 'Tersedia dalam 5 skala track dan thumb via `size`: `xs`, `sm`, `md` (default), `lg`, dan `xl`.',
        'preview_title' => 'Variasi Ukuran Slider',
        'xs_label' => 'Ekstra Kecil (xs - Track 3px, Thumb 12px)',
        'sm_label' => 'Ukuran Kecil (sm - Track 4px, Thumb 14px)',
        'md_label' => 'Ukuran Standar (md - Track 6px, Thumb 16px)',
        'lg_label' => 'Ukuran Besar (lg - Track 8px, Thumb 20px)',
        'xl_label' => 'Ukuran Ekstra Besar (xl - Track 10px, Thumb 24px)',
    ],

    'steps' => [
        'title' => 'Step & Label Batas Rentang',
        'desc' => 'Atur kelipatan pergeseran dengan `step` dan tampilkan label batas kustom via `minLabel` serta `maxLabel`.',
        'preview_title' => 'Step dan Label Batas',
        'capacity_label' => 'Kapasitas Penyimpanan (Step 10 GB dengan Min/Max Label)',
    ],

    'marks_continuous' => [
        'title' => 'Titik Poin dengan Nilai Fleksibel (Nilai Antara)',
        'desc' => 'Gunakan `:marks="[2 => \'2 GB\', 4 => \'4 GB\', ...]"` untuk menampilkan label patokan sambil tetap membolehkan pengguna memilih nilai di antaranya (mis. `3 GB`).',
        'preview_title' => 'Slider RAM dengan Nilai Antara',
        'ram_label' => 'Alokasi Memori RAM Server',
        'ram_desc' => 'Titik patokan tampil pada 2 GB, 4 GB, 6 GB, dan 8 GB sementara 3 GB atau 5 GB tetap bisa dipilih.',
    ],

    'checkpoints' => [
        'title' => 'Titik Checkpoint Terkunci (Strict Snap)',
        'desc' => 'Berikan `:checkpoints="[\'10 GB\', \'20 GB\', ...]"` bersama `strict` agar thumb hanya mengunci tepat pada titik paket yang tersedia.',
        'preview_title' => 'Paket Penyimpanan Cloud (Diskrit)',
        'storage_label' => 'Pilihan Paket Penyimpanan Cloud',
        'storage_desc' => 'Paket kuota diskrit yang mengunci ketat ke titik checkpoint.',
    ],

    'checkpoints_flexible' => [
        'title' => 'Checkpoint Fleksibel (:strict="false")',
        'desc' => 'Padukan `:checkpoints` dengan `:strict="false"` untuk menyediakan tombol loncat tier sekaligus geser kontinu di antara titik.',
        'preview_title' => 'Slider Tingkat Performa (Checkpoint + Nilai Antara)',
        'bandwidth_label' => 'Tingkat Performa Server',
        'bandwidth_desc' => 'Klik tombol tier untuk loncat langsung, atau geser bebas di antara titik checkpoint.',
    ],

    'marks' => [
        'title' => 'Titik Poin Otomatis (:marks="true")',
        'desc' => 'Aktifkan `:marks="true"` untuk menghasilkan penanda visual proporsional otomatis di setiap interval `step`.',
        'preview_title' => 'Slider dengan Tick Marks Otomatis',
        'rating_label' => 'Skala Kepuasan Layanan (1 - 5 Bintang)',
    ],

    'states' => [
        'title' => 'Status Komponen (Info, Readonly, Disabled & Error)',
        'desc' => 'Mendukung catatan `info`, mode kunci `readonly`, kontrol nonaktif `disabled`, dan highlight validasi `error` Laravel.',
        'preview_title' => 'Variasi Status Komponen',
        'info_label' => 'Sensitivitas Sensor (Dengan Teks Info)',
        'info_text' => 'Nilai 50% direkomendasikan untuk stabilitas sensor optimal.',
        'readonly_label' => 'Pemakaian Kuota Bulanan (Readonly)',
        'disabled_label' => 'Alokasi Bandwidth Cadangan (Disabled)',
        'error_label' => 'Batas Penggunaan CPU Server (Error)',
        'error_msg' => 'Beban CPU tidak boleh melebihi ambang batas toleransi sistem (75%).',
    ],

    'test' => [
        'title' => 'Pengujian Form ($request->all())',
        'desc' => 'Uji coba pengiriman range kontinu, checkpoint ketat, dan slider fleksibel langsung ke `FormController@store` serta periksa payload `$request->all()`.',
        'preview_title' => 'Form Testing Sandbox',
        'card_title' => 'Pengaturan Performa Server',
        'card_desc' => 'Uji pengiriman range numerik, checkpoint strict, dan tier fleksibel langsung ke backend controller.',
        'cpu_label' => 'Batas Penggunaan CPU',
        'cpu_info' => 'Disarankan maksimal 80% untuk stabilitas sistem.',
        'storage_label' => 'Paket Penyimpanan (Strict)',
        'storage_info' => 'Slider hanya mengunci ke paket yang tersedia.',
        'ram_label' => 'Alokasi RAM Server (Nilai Antara Aktif)',
        'ram_info' => 'Titik 2/4/6/8 GB tersedia, namun nilai di antaranya (mis. 3 GB) tetap dapat dipilih.',
        'bandwidth_label' => 'Tingkat Performa Server',
        'bandwidth_info' => 'Klik tombol tier untuk loncat langsung, atau geser slider untuk memilih nilai di antaranya.',
        'submit_btn' => 'Kirim Form & Uji $request->all()',
    ],

    'props' => [
        'title' => 'Referensi API',
        'desc' => 'Spesifikasi lengkap properti yang tersedia pada `<vibe:range>`.',
        'main_title' => 'Properti <vibe:range>',
        'columns' => [
            'prop' => 'Prop',
            'type' => 'Tipe',
            'default' => 'Default',
            'desc' => 'Deskripsi',
        ],
        'items' => [
            'name' => 'Atribut `name` input form. Otomatis terisi dari `wire:model` bila dikosongkan.',
            'id' => 'ID unik HTML yang menghubungkan `<input type="range">` dengan `<label>`.',
            'label' => 'Label utama yang ditampilkan di atas track slider.',
            'description' => 'Teks panduan pembantu di bawah label.',
            'value' => 'Nilai awal slider saat mount (angka numerik atau label string checkpoint).',
            'min' => 'Batas minimum numerik (default internal `0` bila `null`).',
            'max' => 'Batas maksimum numerik (default internal `100` bila `null`).',
            'step' => 'Interval kenaikan setiap langkah pergeseran.',
            'checkpoints' => 'Daftar berurutan opsi diskrit (mengunci ketat secara default kecuali `:strict="false"`).',
            'marks' => 'Boolean `true` untuk titik otomatis per `step`, atau array asosiatif `[nilai => label]`.',
            'strict' => 'Mengunci thumb ketat pada indeks checkpoint (`true`) atau mengizinkan nilai antara (`false`).',
            'size' => 'Ketebalan track dan dimensi bulatan thumb geser.',
            'variant' => 'Warna aksen yang diterapkan pada track terisi dan thumb.',
            'showValue' => 'Menampilkan badge nilai live terformat di sebelah label.',
            'valuePrefix' => 'Teks awalan di depan nilai live badge (mis. `$` atau `Rp`).',
            'valueSuffix' => 'Teks akhiran satuan pada nilai live badge (mis. `%`, ` GB`).',
            'minLabel' => 'Label kustom untuk batas bawah di bawah track.',
            'maxLabel' => 'Label kustom untuk batas atas di bawah track.',
            'info' => 'Pesan informasi pembantu di bawah track slider.',
            'error' => 'Pesan error validasi eksplisit atau flag boolean status error.',
            'errorName' => 'Kunci `$errors` Laravel alternatif jika berbeda dari `name`.',
            'disabled' => 'Menonaktifkan interaksi slider serta tombol checkpoint.',
            'readonly' => 'Mencegah perubahan nilai sambil mempertahankan tampilan tidak redup.',
            'wrapperClass' => 'Kelas CSS Tailwind tambahan yang digabung pada kontainer pembungkus terluar.',
        ],
    ],
];
