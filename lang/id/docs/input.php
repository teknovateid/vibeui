<?php

return [
    'title' => 'Input',
    'badge' => 'Komponen',
    'group' => 'Form & Input',
    'family_label' => 'Keluarga Input',
    'description' => 'Komponen input teks modern dan fleksibel yang mendukung 5 varian tampilan, 5 ukuran, ikon leading/trailing, teks prefix/suffix, status error & disabled, serta binding Livewire wire:model.',

    'hero_preview' => [
        'title' => 'Pratinjau Input Teks Unggulan',
        'label' => 'Alamat Email',
        'placeholder' => 'nama@perusahaan.com',
        'info' => 'Kami tidak akan pernah membagikan email Anda kepada pihak ketiga.',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Publikasikan keluarga komponen Input (input teks dasar beserta currency, number, phone, OTP, quantity, generator, multi-tag, dan unggah file) via Artisan CLI.',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Penggunaan Dasar',
        'desc' => 'Render input teks dengan `<vibe:input>` lengkap bersama label terintegrasi dan dukungan validasi.',
        'blade_title' => 'Input Minimal',
    ],

    // Section 1: Basic Usage
    'basic_usage' => [
        'title' => 'Penggunaan Dasar',
        'desc' => 'Gunakan `<vibe:input>` untuk membuat input dengan label terintegrasi. Prop `name` otomatis disinkronkan dengan `id` dan validasi Laravel.',
        'preview_title' => 'Input Dasar',
        'label' => 'Nama Lengkap',
        'placeholder' => 'Masukkan nama lengkap Anda...',
    ],

    // Section 2: Variants
    'variants' => [
        'title' => 'Varian Tampilan',
        'desc' => 'Prop `variant` mengatur tampilan wadah input dalam 5 gaya visual (`primary`, `outline`, `filled`, `flush`, `ghost`).',
        'preview_title' => 'Varian Tampilan Input',
        'primary' => [
            'label' => 'Primary (Bawaan)',
            'placeholder' => 'Varian default dengan ring fokus utama...',
        ],
        'outline' => [
            'label' => 'Outline',
            'placeholder' => 'Varian garis batas netral...',
        ],
        'filled' => [
            'label' => 'Filled (Terisi)',
            'placeholder' => 'Tampilan latar solid...',
        ],
        'flush' => [
            'label' => 'Flush (Garis Bawah)',
            'placeholder' => 'Hanya garis batas bawah...',
        ],
        'ghost' => [
            'label' => 'Ghost (Transparan)',
            'placeholder' => 'Transparan tanpa border...',
        ],
    ],

    // Section 3: Sizes
    'sizes' => [
        'title' => 'Ukuran',
        'desc' => 'Tersedia 5 pilihan ukuran: `xs` (28px), `sm` (32px), `md` (36px, default), `lg` (40px), dan `xl` (44px).',
        'preview_title' => 'Ukuran Input',
        'xs' => [
            'label' => 'Ekstra Kecil (xs)',
            'placeholder' => 'Tinggi 28px, teks xs...',
        ],
        'sm' => [
            'label' => 'Kecil (sm)',
            'placeholder' => 'Tinggi 32px, teks xs...',
        ],
        'md' => [
            'label' => 'Sedang (md)',
            'placeholder' => 'Tinggi 36px, teks sm...',
        ],
        'lg' => [
            'label' => 'Besar (lg)',
            'placeholder' => 'Tinggi 40px, teks sm...',
        ],
        'xl' => [
            'label' => 'Ekstra Besar (xl)',
            'placeholder' => 'Tinggi 44px, teks base...',
        ],
    ],

    // Section 4: Icons & Addons
    'icons_addons' => [
        'title' => 'Ikon & Addon',
        'desc' => 'Gunakan `<x-slot:icon>` di sisi kiri dan `<x-slot:trailingIcon>` di sisi kanan, atau isi prop `prefix` / `suffix` untuk teks statis.',
        'preview_title' => 'Ikon & Teks Addon',
        'search' => [
            'label' => 'Pencarian Cepat',
            'placeholder' => 'Cari produk, artikel, atau pengguna...',
        ],
        'price' => [
            'label' => 'Nominal Harga',
            'placeholder' => '0',
        ],
        'website' => [
            'label' => 'Subdomain Toko',
            'placeholder' => 'nama-toko',
        ],
    ],

    // Section 5: Rounded / Pill
    'pill' => [
        'title' => 'Gaya Pill Membulat',
        'desc' => 'Gunakan class utility Tailwind `class="rounded-full"` untuk membuat input pencarian membulat penuh.',
        'preview_title' => 'Input Gaya Membulat Penuh',
        'placeholder' => 'Ketik kata kunci pencarian...',
    ],

    // Section 6: Helper & Description
    'helper' => [
        'title' => 'Deskripsi & Teks Bantuan',
        'desc' => 'Gunakan `description` untuk teks panduan di bawah label dan `info` untuk catatan di bawah kotak input.',
        'preview_title' => 'Deskripsi Label & Teks Bantuan',
        'label' => 'Alamat Surel Resmi',
        'placeholder' => 'nama@perusahaan.com',
        'description' => 'Surel ini akan digunakan untuk konfirmasi transaksi dan aktivasi akun.',
        'info' => 'Pastikan domain email Anda aktif dan dapat menerima pesan.',
    ],

    // Section 7: Error & Validation
    'error' => [
        'title' => 'Error, Validasi & Animasi Shake',
        'desc' => 'Otomatis membaca `$errors` Laravel sesuai `name` (atau `errorName`), atau menerima string pesan via prop `error`. Aktifkan `:animation="true"` atau `animation="shake"` untuk efek getar validasi.',
        'preview_title' => 'Status Kesalahan & Animasi Shake',
        'label' => 'Email Pengguna',
        'placeholder' => 'email-salah@',
        'message' => 'Format alamat email yang Anda masukkan tidak valid.',
    ],

    // Section 8: Status
    'status' => [
        'title' => 'Status: Disabled & Readonly',
        'desc' => 'Mendukung atribut HTML `disabled` dan `readonly` dengan tampilan visual aksesibel secara otomatis.',
        'preview_title' => 'Status Disabled & Readonly',
        'disabled_label' => 'Kode Lisensi (Disabled)',
        'readonly_label' => 'Nomor Resi (Readonly)',
    ],

    // Section 9: Livewire
    'livewire' => [
        'title' => 'Integrasi Livewire',
        'desc' => 'Bekerja mulus dengan direktif `wire:model`, `wire:model.live`, dan `wire:model.blur`.',
        'preview_title' => 'Integrasi Livewire Model Binding',
        'label' => 'Filter Data Live',
        'placeholder' => 'Ketik langsung untuk memperbarui...',
    ],

    'livewire_demo' => [
        'email_label' => 'Email',
        'email_info' => 'Digunakan untuk masuk.',
        'save_btn' => 'Simpan Perubahan',
    ],

    // Section 10: API Reference
    'props' => [
        'title' => 'Referensi API',
        'desc' => 'Daftar lengkap seluruh prop dan slot pada komponen `<vibe:input>`.',
        'main_title' => 'Prop <vibe:input>',
        'columns' => [
            'prop' => 'Prop',
            'type' => 'Tipe',
            'default' => 'Default',
            'desc' => 'Deskripsi',
        ],
    ],

    'slots' => [
        'title' => 'Slot',
        'desc' => 'Daftar slot bernama yang tersedia pada komponen input.',
        'columns' => [
            'slot' => 'Slot',
            'desc' => 'Deskripsi',
        ],
    ],

    'props_items' => [
        'label' => 'Teks label yang ditampilkan di atas field input.',
        'id' => 'Atribut HTML `id` (diambil otomatis dari `name` atau `uniqid()`).',
        'name' => 'Atribut HTML `name` (otomatis diekstrak dari `wire:model` jika kosong).',
        'type' => 'Tipe native HTML input (`text`, `email`, `password`, `number`, `url`, `tel`, dll.).',
        'size' => 'Skala tinggi dan ukuran teks (`xs`, `sm`, `md`, `lg`, `xl`).',
        'variant' => 'Varian gaya visual (`primary`, `outline`, `filled`, `flush`, `ghost`).',
        'description' => 'Teks petunjuk singkat di bawah label, tepat di atas kotak input.',
        'info' => 'Catatan bantuan di bawah field input (otomatis tersembunyi saat ada error).',
        'error' => 'Pesan error eksplisit atau boolean pemicu status error.',
        'errorName' => 'Override kunci pencarian `$errors` Laravel bila berbeda dari `name` (mis. `user.phone`).',
        'animation' => 'Efek animasi keyframe (`shake`, `pop`, `pulse`, `wobble`, `auto`, atau `true` untuk shake saat error).',
        'prefix' => 'Teks statis di sisi kiri dalam kotak input (mis. `https://`, `$`).',
        'suffix' => 'Teks statis di sisi kanan dalam kotak input (mis. `.com`, `/bulan`).',
        'icon' => 'Markup SVG ikon depan atau string (disarankan `<x-slot:icon>`).',
        'trailingIcon' => 'Markup SVG ikon belakang atau string (disarankan `<x-slot:trailingIcon>`).',
        'viewable' => 'Menampilkan tombol mata toggle lihat/sembunyikan kata sandi saat `type="password"`.',
        'disabled' => 'Menonaktifkan interaksi pengguna dan menerapkan gaya nonaktif redup.',
        'readonly' => 'Menjadikan input hanya-baca namun tetap bisa disalin dan dikirim.',
        'wrapperClass' => 'Utility class tambahan yang digabungkan ke pembungkus luar input.',
    ],

    'slots_items' => [
        'icon' => 'Ikon SVG di sisi kiri (leading icon) melalui `<x-slot:icon>`.',
        'trailingIcon' => 'Ikon SVG di sisi kanan (trailing icon) melalui `<x-slot:trailingIcon>`.',
    ],

    'test' => [
        'title' => 'Pengujian Form ($request->all())',
        'badge' => 'Live Controller Test',
        'desc' => 'Uji pengiriman nilai `<vibe:input>` langsung ke `FormController@store` dan tinjau hasil payload `$request->all()` di dalam modal.',
        'preview_title' => 'Form Testing Sandbox',
        'card_title' => 'Formulir Profil & Data Akun',
        'card_desc' => 'Uji coba pengiriman nilai berbagai variasi input langsung ke backend controller.',
        'username_label' => 'Nama Pengguna',
        'email_label' => 'Alamat Email',
        'password_label' => 'Kata Sandi',
        'phone_label' => 'Nomor Telepon',
        'budget_label' => 'Estimasi Anggaran',
        'submit_btn' => 'Kirim Form & Uji $request->all()',
    ],
];
