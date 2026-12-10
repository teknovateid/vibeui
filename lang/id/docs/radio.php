<?php

return [
    'title' => 'Radio',
    'badge' => 'Komponen',
    'group' => 'Form & Input',
    'description' => 'Kontrol pilihan tunggal (radio) dengan lima ukuran proporsional, varian warna semantik, kartu pilihan interaktif, dan tata letak fieldset terkelompok.',

    'hero_preview' => [
        'title' => 'Pratinjau Unggulan Radio',
        'plan_label' => 'Wilayah Deployment',
        'opt1' => 'Singapura (ap-southeast-1)',
        'opt2' => 'Tokyo (ap-northeast-1)',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Publikasikan `<vibe:radio>` dan `<vibe:radio.group>` ke aplikasi Anda melalui Artisan CLI.',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Cara Penggunaan',
        'desc' => 'Kelompokkan opsi `<vibe:radio>` yang saling eksklusif di dalam `<vibe:radio.group>`.',
        'blade_title' => 'Radio Group Dasar',
    ],

    'basic_usage' => [
        'title' => 'Penggunaan Dasar',
        'desc' => 'Gunakan `<vibe:radio>` di dalam `<vibe:radio.group>` dengan `name` yang sama untuk pemilihan satu opsi.',
        'preview_title' => 'Radio Group Standar',
        'plan_label' => 'Paket Berlangganan',
        'plan_desc' => 'Pilih siklus penagihan akun Anda.',
        'opt1' => 'Bulanan (Tagihan setiap bulan)',
        'opt2' => 'Tahunan (Hemat 20% dengan penagihan tahunan)',
        'opt3' => 'Seumur Hidup (Akses selamanya dengan satu kali bayar)',
    ],

    'sizes' => [
        'title' => 'Ukuran',
        'desc' => 'Tersedia dalam 5 ukuran proporsional: `xs`, `sm`, `md` (default), `lg`, dan `xl`.',
        'preview_title' => 'Ukuran Radio Button',
        'xs' => 'Ekstra Kecil (xs)',
        'sm' => 'Ukuran Kecil (sm)',
        'md' => 'Ukuran Sedang (md - Default)',
        'lg' => 'Ukuran Besar (lg)',
        'xl' => 'Ekstra Besar (xl)',
    ],

    'variants' => [
        'title' => 'Varian Warna Semantik',
        'desc' => 'Radio mendukung preset warna semantik: `primary`, `secondary`, `success`, `warning`, `danger` (`destructive`), dan `info`.',
        'preview_title' => 'Varian Warna Radio',
    ],

    'card' => [
        'title' => 'Varian Radio Card',
        'desc' => 'Gunakan `variant="card"` (atau `:card="true"`) untuk menampilkan opsi sebagai kartu pilihan interaktif, opsional bersama `color` atau `hide-indicator`.',
        'preview_title' => 'Radio Card Selection',
        'card1_title' => 'Paket Pengembang (Developer)',
        'card1_desc' => 'Cocok untuk proyek pribadi dan eksperimen teknologi dengan batas 10.000 request/hari.',
        'card2_title' => 'Paket Bisnis (Team)',
        'card2_desc' => 'Dukungan tim tak terbatas, integrasi analitik mendalam, dan response time 99.9% SLA.',
        'card_hidden_title' => 'Card Tanpa Indikator Radio',
        'card_hidden_desc' => 'Kartu pilihan tanpa lingkaran dot radio menggunakan atribut `hide-indicator`.',
        'hidden1_title' => 'Penagihan Bulanan',
        'hidden1_desc' => 'Rp 190.000 ditagih setiap bulan. Batalkan kapan saja.',
        'hidden2_title' => 'Penagihan Tahunan',
        'hidden2_desc' => 'Rp 150.000/bln ditagih tahunan. Hemat 20%.',
    ],

    'test' => [
        'title' => 'Pengujian Form ($request->all())',
        'desc' => 'Uji coba pengiriman komponen radio standar dan radio card langsung ke `FormController@store` serta periksa payload `$request->all()`.',
        'preview_title' => 'Form Testing Sandbox',
        'card_title' => 'Langganan & Pembayaran',
        'card_desc' => 'Uji coba pengiriman nilai radio standar dan radio group card ke backend controller.',
        'tier_group_label' => 'Tingkat Keanggotaan',
        'tier_group_desc' => 'Pilih level akses akun yang sesuai kebutuhan',
        'tier_starter' => 'Starter Plan (Gratis)',
        'tier_pro' => 'Professional ($29/bln)',
        'tier_enterprise' => 'Enterprise Custom',
        'payment_group_label' => 'Metode Pembayaran Utama',
        'payment_group_desc' => 'Pilih gerbang pembayaran favorit',
        'pay_cc_label' => 'Kartu Kredit / Debit',
        'pay_cc_desc' => 'Visa, Mastercard, JCB instant',
        'pay_va_label' => 'Virtual Account Bank',
        'pay_va_desc' => 'BCA, Mandiri, BNI, BRI otomatis',
        'pay_qris_label' => 'QRIS & E-Wallet',
        'pay_qris_desc' => 'GoPay, OVO, ShopeePay, Dana',
        'submit_btn' => 'Kirim Form & Uji $request->all()',
    ],

    'props' => [
        'title' => 'Referensi API',
        'desc' => 'Spesifikasi lengkap properti dan slot untuk `<vibe:radio>` dan `<vibe:radio.group>`.',
        'main_title' => 'Properti <vibe:radio>',
        'columns' => [
            'prop' => 'Prop',
            'type' => 'Tipe',
            'default' => 'Default',
            'desc' => 'Deskripsi',
        ],
        'items' => [
            'name' => 'Atribut `name` input form (sama untuk seluruh opsi sekelompok; otomatis fallback dari `wire:model`).',
            'id' => 'ID unik HTML yang menghubungkan `<input type="radio">` dan `<label>`.',
            'value' => 'Nilai opsi yang dikirimkan saat radio ini dipilih.',
            'label' => 'Teks label utama di samping lingkaran radio atau di dalam kartu.',
            'description' => 'Teks panduan opsional yang tampil di bawah label.',
            'checked' => 'Status awal apakah opsi radio ini dalam kondisi terpilih.',
            'size' => 'Ukuran lingkaran dot radio dan skala tipografi label.',
            'variant' => 'Preset warna semantik atau tampilan kartu `card`.',
            'color' => 'Override warna aksen saat menggabungkan mode kartu dengan warna semantik.',
            'card' => 'Aktifkan gaya kartu pilihan secara eksplisit.',
            'indicator' => 'Mengontrol visibilitas dot lingkaran radio (`false` menyembunyikannya).',
            'hideIndicator' => 'Flag boolean praktis untuk menyembunyikan dot radio pada varian kartu.',
            'error' => 'Pesan error validasi eksplisit atau flag boolean status error.',
            'errorName' => 'Kunci `$errors` Laravel alternatif jika berbeda dari `name`.',
            'disabled' => 'Atribut native HTML yang diteruskan ke input untuk menonaktifkan interaksi.',
            'wrapperClass' => 'Kelas CSS Tailwind tambahan untuk elemen pembungkus terluar.',
        ],
    ],

    'group_props' => [
        'title' => 'Properti <vibe:radio.group>',
        'items' => [
            'label' => 'Judul `<legend>` fieldset di atas kelompok radio.',
            'name' => 'Metadata `name` opsional untuk identifikasi grup.',
            'description' => 'Teks panduan tambahan yang tampil di bawah legend fieldset.',
            'orientation' => 'Arah tata letak anak: `vertical`, `horizontal`, atau `grid`.',
            'columns' => 'Jumlah kolom layar lebar saat `orientation="grid"`.',
            'required' => 'Menambahkan penanda bintang merah `*` pada judul fieldset.',
            'error' => 'Pesan error tingkat grup eksplisit atau flag boolean error.',
            'errorName' => 'Kunci `$errors` Laravel untuk melacak error validasi tingkat grup.',
        ],
    ],

    'slots' => [
        'title' => 'Slots',
        'items' => [
            'default' => 'Konten label sebaris cadangan saat `label` dikosongkan, atau konten kartu pada `variant="card"`.',
        ],
    ],
];
