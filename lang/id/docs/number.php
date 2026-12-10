<?php

return [
    'title' => 'Input Number',
    'badge' => 'Komponen Form',
    'group' => 'Form & Input',
    'sub_badge' => 'Thousand Separator & Numeric Formatting',
    'description' => 'Komponen input numerik serbaguna dengan pemisah ribuan otomatis tanpa prefix mata uang. Mengirimkan angka bersih murni (1500000) ke backend secara default, lengkap dengan opsi keep-format, satuan suffix, batas min/max, dan tombol stepper.',

    'breadcrumbs' => [
        'home' => 'Home',
        'docs' => 'Docs',
        'input' => 'Input',
        'input_number' => 'Input Number',
    ],

    'hero_preview' => [
        'title' => 'Pratinjau Input Numerik Unggulan',
        'label' => 'Total Nilai Inventaris',
        'info' => 'Menampilkan format 1.250.000 sambil mengirim nilai murni 1250000 secara bawaan.',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Publikasikan paket komponen Input untuk menyertakan `<vibe:input.number>` di proyek Anda.',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Penggunaan Dasar',
        'desc' => 'Render `<vibe:input.number>` dengan atribut `name` dan opsi pemformatan angka.',
        'blade_title' => 'Input Angka Dasar',
    ],

    // Section 1: Penggunaan Dasar
    'basic_usage' => [
        'title' => '1. Penggunaan Dasar (Format Ribuan)',
        'desc' => 'Secara bawaan, `<vibe:input.number>` memformat angka dengan pemisah ribuan titik (`.`) tanpa prefix mata uang.',
        'preview_title' => 'Input Angka Ribuan Dasar',
        'label' => 'Jumlah Pengunjung',
        'placeholder' => '0',
    ],

    // Section 2: Data Posting (Clean vs Formatted)
    'data_posting' => [
        'title' => '2. Kontrol Pengiriman Data (Bersih vs Berformat)',
        'desc' => 'Secara default (`raw=true`), payload form mengirimkan digit angka murni (`1500000`). Tambahkan `keep-format` (atau `:raw="false"`) bila ingin mengirim string lengkap beserta pemisahnya (`1.500.000`).',
        'preview_title' => 'Perbandingan Pengiriman Data Form POST',
        'clean_card_title' => 'Default: Data Bersih',
        'clean_label' => 'Stok Barang',
        'clean_hint' => 'Nilai terkirim ke server:',
        'formatted_card_title' => 'keep-format: Data Berformat',
        'formatted_label' => 'Stok Laporan',
        'formatted_hint' => 'Nilai terkirim ke server:',
    ],

    // Section 3: Satuan Unit (Suffix)
    'suffix' => [
        'title' => '3. Satuan Unit (Suffix)',
        'desc' => 'Tambahkan `suffix` untuk menampilkan indikator satuan seperti `kg`, `pcs`, `cm`, atau `%` di sisi kanan input.',
        'preview_title' => 'Input Angka dengan Satuan Suffix',
        'weight_label' => 'Berat Barang',
        'quantity_label' => 'Jumlah Unit',
        'discount_label' => 'Persentase Diskon',
    ],

    // Section 4: Desimal & Presisi
    'precision' => [
        'title' => '4. Nilai Desimal & Presisi',
        'desc' => 'Gunakan prop `precision="2"` untuk menerima digit desimal setelah `decimalSeparator`.',
        'preview_title' => 'Input Angka Desimal',
        'volume_label' => 'Volume Cairan',
        'volume_placeholder' => '0,00',
    ],

    // Section 5: Stepper Mini
    'stepper' => [
        'title' => '5. Tombol Stepper Mini (+/-) & Batasan Min/Max',
        'desc' => 'Aktifkan tombol naik/turun via `stepper`, serta batasi rentang angka dengan `min`, `max`, `step`, dan `clamp`.',
        'preview_title' => 'Stepper Mini dengan Batasan Min/Max',
        'box_label' => 'Jumlah Kotak (Min 1, Max 50, Step 5)',
    ],

    // Section 6: Controller Test
    'controller_test' => [
        'title' => '6. Pengujian Form Submit ke Controller',
        'desc' => 'Kirim form di bawah ke controller untuk menguji langsung nilai `$request->all()` yang diterima server (`raw` vs `keep-format`).',
        'preview_title' => 'Pengujian Form Submit ke Controller',
        'card_title' => 'Pengujian Form Input Number',
        'card_desc' => 'Kirim data ke controller dan lihat hasil tangkapan `$request->all()` di dalam modal.',
        'clean_label' => 'Stok Barang (Default: Data Bersih)',
        'formatted_label' => 'Angka Laporan (keep-format: Membawa Titik & Koma)',
        'order_label' => 'Kuantitas Order (Stepper Min 1, Max 100, Step 5)',
        'submit_btn' => 'Kirim Form & Uji $request->all()',
    ],

    // Section 7: Props Reference
    'props_table' => [
        'title' => '7. Referensi API',
        'desc' => 'Spesifikasi lengkap prop yang tersedia pada komponen `<vibe:input.number>`.',
        'main_title' => 'Prop <vibe:input.number>',
        'columns' => [
            'prop' => 'Prop',
            'type' => 'Tipe',
            'default' => 'Default',
            'desc' => 'Deskripsi',
        ],
        'items' => [
            'label' => 'Teks label di atas field input numerik.',
            'id' => 'Atribut HTML `id` (diambil otomatis dari `name` atau `uniqid()`).',
            'name' => 'Nama input untuk pengiriman form dan binding validasi.',
            'value' => 'Nilai awal numerik untuk input.',
            'placeholder' => 'Teks placeholder saat field belum terisi.',
            'raw' => 'Jika `true`, mengirim angka murni tanpa pemisah ke backend.',
            'keepFormat' => 'Alias untuk `:raw="false"` yang mempertahankan tanda pemisah saat POST.',
            'prefix' => 'Simbol atau label awalan opsional di sisi kiri (`null` secara bawaan).',
            'suffix' => 'Teks satuan opsional di sisi kanan (`kg`, `pcs`, `%`, dll.).',
            'thousandSeparator' => 'Karakter pemisah pengelompokan ribuan.',
            'decimalSeparator' => 'Karakter pemisah pecahan desimal.',
            'precision' => 'Jumlah maksimum digit angka di belakang koma (`0` untuk bilangan bulat).',
            'integer' => 'Membuang bagian desimal otomatis agar berlaku seperti input bilangan bulat.',
            'stripDecimals' => 'Alias untuk `integer` guna memotong angka desimal dari nilai awal.',
            'round' => 'Membulatkan nilai awal desimal ke bilangan bulat terdekat.',
            'allowNegative' => 'Mengizinkan tanda minus (`-`) untuk angka negatif.',
            'min' => 'Batas nilai numerik minimum.',
            'max' => 'Batas nilai numerik maksimum.',
            'step' => 'Langkah pertambahan/pengurangan per klik stepper atau panah keyboard.',
            'clamp' => 'Menyesuaikan nilai di luar batas ke `min` / `max` secara otomatis saat blur.',
            'stepper' => 'Menampilkan tombol tambah/kurang mini di sisi kanan field.',
            'keyboard' => 'Mendukung tombol panah atas/bawah di keyboard saat terfokus.',
            'description' => 'Teks penjelasan tambahan tepat di bawah label.',
            'info' => 'Catatan bantuan di bawah kotak kontrol input.',
            'error' => 'Pesan error eksplisit atau boolean pemicu state error.',
            'errorName' => 'Override kunci pencarian `$errors` Laravel bila berbeda dari `name`.',
            'size' => 'Skala tinggi dan teks kontrol (`xs`, `sm`, `md`, `lg`, `xl`).',
            'variant' => 'Varian gaya visual (`primary`, `outline`, `filled`, `flush`, `ghost`).',
            'disabled' => 'Menonaktifkan interaksi input dan tombol stepper.',
            'readonly' => 'Mode hanya-baca agar angka tidak dapat diubah namun tetap ikut disubmit.',
        ],
    ],
];
