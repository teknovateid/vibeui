<?php

return [
    'title' => 'Editor (WYSIWYG)',
    'badge' => 'Komponen',
    'group' => 'Form & Input',
    'description' => 'Editor teks kaya format (WYSIWYG) ditenagai TinyMCE 7 dengan fitur autocomplete variabel `{{ model.kolom }}`, sinkronisasi tema terang/gelap Vibe UI, preset toolbar, unggah gambar, serta dukungan Livewire v3.',

    'hero_preview' => [
        'title' => 'Pratinjau Unggulan Editor',
        'label' => 'Draf Pengumuman',
        'placeholder' => 'Tulis pengumuman Anda di sini...',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Publikasikan `<vibe:editor>` ke proyek Anda melalui Artisan CLI.',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Cara Penggunaan',
        'desc' => 'Gunakan `<vibe:editor>` pada formulir cukup dengan satu tag melalui `name` atau `wire:model`.',
        'blade_title' => 'Editor Dasar',
    ],

    'basic_usage' => [
        'title' => 'Penggunaan Dasar',
        'desc' => 'Gunakan `<vibe:editor>` untuk menuliskan konten HTML terformat yang otomatis disinkronkan ke `<textarea>` tersembunyi untuk form HTML standar.',
        'preview_title' => 'Editor Standar',
        'label' => 'Konten Artikel',
        'placeholder' => 'Mulai tuliskan konten artikel atau pengumuman Anda di sini...',
    ],

    'variables' => [
        'title' => 'Autocomplete & Dropdown Variabel ({{ model.kolom }})',
        'desc' => 'Sisipkan token variabel dinamis seperti `{{ user.name }}`. Ketik `{{` di dalam editor untuk membuka autocomplete seketika, atau pilih dari menu variabel di toolbar.',
        'preview_title' => 'Editor dengan Autocomplete Variabel',
        'label' => 'Template Pesan Notifikasi',
        'placeholder' => 'Ketik {{ untuk memunculkan pilihan variabel data pengguna dan pesanan...',
        'structure_title' => 'Format Struktur Data Variabel',
        'structure_desc' => 'Kirim `:variables` sebagai array terkelompok (`[\'group\' => [\'label\' => ..., \'items\' => [...]]]`) atau format flat dot-notation.',
        'sample_code_title' => 'Definisi Variabel Controller',
    ],

    'parsing' => [
        'title' => 'Parsing & Interpolasi Variabel di Backend (Laravel)',
        'desc' => 'Interpolasi template HTML tersimpan menggunakan model Eloquent atau array lewat `Vibe::parseTemplate()` atau `vibe_parse_template()` dengan perlindungan XSS bawaan.',
        'method_title' => 'Menggunakan Helper Bawaan Vibe UI',
        'method_desc' => 'Menyelesaikan kunci dot-notation, membersihkan wrapper `<span class="editor-variable">` agar rapi untuk email/PDF, dan melakukan escaping secara default.',
        'mailable_title' => 'Contoh Integrasi Mailable / Email Blast',
        'mailable_desc' => 'Kirim hasil HTML terparsing langsung ke Laravel Mailable:',
        'manual_title' => 'Parsing Mandiri Menggunakan Regex (Opsional)',
        'manual_desc' => 'Fallback regex PHP kustom jika membutuhkan logika parsing di luar `Vibe::parseTemplate()`:',
    ],

    'presets' => [
        'title' => 'Preset Toolbar (Minimal, Basic, Standard, Full)',
        'desc' => 'Pilih satu dari 4 preset toolbar siap pakai melalui prop `preset`:',
        'items' => [
            'minimal' => '`minimal`: Undo, Redo, Bold, Italic, Link, Clear formatting (cocok untuk komentar dan catatan ringkas).',
            'basic' => '`basic`: Menambahkan pilihan heading/paragraf, blockquote, serta daftar bullet/angka.',
            'standard' => '`standard` (Default): Format lengkap, perataan teks, sorotan warna, tabel, gambar, dan tampilan kode sumber HTML.',
            'full' => '`full`: Mengaktifkan menubar atas, perkakas tabel lanjutan, Find & Replace, hitung kata, media, dan layar penuh.',
        ],
        'preview_title' => 'Preset Minimal & Full',
        'minimal_label' => 'Komentar Singkat (preset="minimal")',
        'full_label' => 'Editor Dokumen Lengkap (preset="full" :menubar="true")',
    ],

    'custom_toolbar' => [
        'title' => 'Kustomisasi Toolbar & Plugin Bebas',
        'desc' => 'Atur susunan tombol toolbar via `toolbar="..."` dan aktifkan plugin TinyMCE tertentu melalui `:plugins="[...]"`.',
        'preview_title' => 'Custom Toolbar & Plugins',
        'label' => 'Editor Kustom (Format Teks, List, & Code View Saja)',
    ],

    'autoresize' => [
        'title' => 'Mode Autoresize (Tinggi Dinamis)',
        'desc' => 'Aktifkan `:autoresize="true"` bersama `:min-height` dan `:max-height` agar tinggi editor menyesuaikan isi tulisan.',
        'preview_title' => 'Editor dengan Autoresize',
        'label' => 'Tulis Catatan Panjang (Editor Mengembang Otomatis)',
    ],

    'image_upload' => [
        'title' => 'Integrasi Unggah Gambar (Drag & Drop / Paste)',
        'desc' => 'Sediakan URL endpoint pada `upload-url="..."` untuk mendukung drag-and-drop dan tempel gambar clipboard lengkap dengan header CSRF Laravel otomatis.',
        'controller_title' => 'Contoh Controller Laravel Penangan Upload Gambar',
        'controller_desc' => 'Validasi berkas gambar unggahan lalu kembalikan JSON berformat `{ "location": "https://..." }`:',
        'blade_usage_label' => 'Penggunaan di template Blade:',
    ],

    'livewire' => [
        'title' => 'Integrasi Livewire v3 (Two-Way Data Binding)',
        'desc' => 'Hubungkan `<vibe:editor>` dengan `wire:model` atau `wire:model.live.debounce` tanpa merusak posisi kursor mengetik.',
        'class_step' => '1. Komponen Livewire (PHP Class)',
        'blade_step' => '2. Template Blade Livewire',
    ],

    'states' => [
        'title' => 'Status Interaksi: Readonly, Disabled & Error Validasi',
        'desc' => 'Mendukung mode `readonly`, `disabled`, serta styling validasi `error` Laravel:',
        'preview_title' => 'Readonly & Validation Error State',
        'readonly_label' => 'Artikel Berstatus Publikasi (Read-only)',
        'disabled_label' => 'Editor Nonaktif (Disabled)',
        'error_label' => 'Konten dengan Pesan Error Validasi',
        'error_msg' => 'Bagian ringkasan artikel wajib diisi minimal 100 karakter.',
    ],

    'test' => [
        'title' => 'Pengujian Form ($request->all())',
        'desc' => 'Uji pengiriman konten HTML kaya dari `<vibe:editor>` langsung ke `FormController@store` serta periksa respons `$request->all()`.',
        'preview_title' => 'Form Testing Sandbox',
        'card_title' => 'Publikasi Artikel & Email Blast',
        'card_desc' => 'Uji coba pengiriman konten WYSIWYG editor ke backend controller.',
        'label' => 'Konten Buletin (Newsletter)',
        'submit_btn' => 'Kirim Form & Uji $request->all()',
    ],

    'props' => [
        'title' => 'Referensi API',
        'desc' => 'Spesifikasi lengkap properti, slot, dan event DOM yang didukung oleh `<vibe:editor>`.',
        'main_title' => 'Properti <vibe:editor>',
        'columns' => [
            'prop' => 'Prop',
            'type' => 'Tipe',
            'default' => 'Default',
            'desc' => 'Deskripsi',
        ],
        'items' => [
            'name' => 'Atribut `name` input form. Otomatis terisi dari `wire:model` bila dikosongkan.',
            'id' => 'ID unik HTML yang dipakai bersama oleh pembungkus editor dan `<textarea>` tersembunyi.',
            'label' => 'Teks label utama yang tampil di atas editor.',
            'value' => 'Konten string HTML awal (otomatis tertimpa oleh slot default bila diisi).',
            'description' => 'Teks panduan pembantu di bawah label.',
            'placeholder' => 'Teks placeholder saat konten editor kosong.',
            'preset' => 'Paket preset konfigurasi toolbar dan plugin TinyMCE.',
            'variables' => 'Kamus variabel terkelompok maupun dot-notation untuk autocomplete `{{` dan dropdown toolbar.',
            'variableStyle' => 'Gaya tampilan saat menyisipkan variabel (`badge` chip atomik atau `raw` teks polos).',
            'variablePrefix' => 'Pembuka token variabel (default `\'{{ \'`).',
            'variableSuffix' => 'Penutup token variabel (default `\' }}\'`).',
            'variableButtonLabel' => 'Label kustom untuk tombol dropdown variabel pada toolbar.',
            'height' => 'Tinggi awal editor dalam piksel atau unit CSS.',
            'minHeight' => 'Batas tinggi minimum editor dalam piksel.',
            'maxHeight' => 'Batas tinggi maksimum editor dalam piksel saat `autoresize` aktif.',
            'autoresize' => 'Memperbesar tinggi editor otomatis mengikuti isi tulisan.',
            'menubar' => 'Tampilkan menubar atas TinyMCE (`bool`) atau tentukan daftar menu (`string`).',
            'toolbar' => 'Susunan tombol toolbar TinyMCE kustom yang menimpa `preset`.',
            'toolbarMode' => 'Perilaku overflow tombol toolbar pada layar sempit.',
            'toolbarSticky' => 'Aktifkan docking toolbar sticky JS TinyMCE saat halaman digulir.',
            'toolbarStickyOffset' => 'Jarak offset dari atas layar dalam piksel saat sticky aktif.',
            'plugins' => 'Daftar plugin TinyMCE eksplisit menimpa bawaan preset.',
            'statusbar' => 'Tampilkan status bar bawah TinyMCE (penghitung kata & grip ukuran).',
            'uploadUrl' => 'URL endpoint pengunggahan gambar (`multipart/form-data`) berbalikan JSON `{ "location": url }`.',
            'uploadParam' => 'Nama field multipart untuk berkas gambar yang diunggah ke `uploadUrl`.',
            'uploadDisk' => 'Petunjuk nama disk penyimpanan opsional yang diteruskan pada request upload.',
            'uploadFolder' => 'Petunjuk folder tujuan opsional yang diteruskan pada request upload.',
            'uploadHeaders' => 'Header HTTP tambahan untuk request upload (alias lama yang digabung ke `headers`).',
            'uploadParams' => 'Parameter form-data tambahan pada request upload (digabung ke `params`).',
            'uploadCredentials' => 'Override mode kredensial XHR/Fetch khusus untuk upload gambar.',
            'headers' => 'Header HTTP tambahan yang digabung pada setiap request upload.',
            'params' => 'Parameter form-data tambahan yang digabung pada setiap request upload.',
            'credentials' => 'Mode kredensial request upload (`same-origin`, `include`, `omit`).',
            'beforeRequest' => 'Fungsi callback JavaScript untuk memodifikasi header/body sebelum upload dikirim.',
            'request' => 'Opsi konfigurasi XHR/Fetch tambahan.',
            'baseUrl' => 'URL dasar aset statis TinyMCE kustom (opsional).',
            'readonly' => 'Menjadikan editor dalam mode hanya-baca.',
            'disabled' => 'Menonaktifkan interaksi editor dan meredupkan tampilan.',
            'required' => 'Menandai field wajib diisi dengan indikator `*`.',
            'error' => 'Pesan error validasi eksplisit atau flag boolean status error.',
            'errorName' => 'Kunci `$errors` Laravel alternatif bila berbeda dari `name`.',
            'info' => 'Catatan pembantu kecil di bawah area editor.',
            'wrapperClass' => 'Kelas CSS Tailwind tambahan untuk pembungkus terluar.',
        ],
    ],

    'slots' => [
        'title' => 'Slots',
        'items' => [
            'default' => 'Konten HTML awal yang dimasukkan ke editor saat pertama kali dimuat sebagai alternatif `value`.',
        ],
    ],

    'events' => [
        'title' => 'Event & API JavaScript',
        'columns' => [
            'event' => 'Event / API',
            'target' => 'Target',
            'desc' => 'Deskripsi',
        ],
        'items' => [
            'change' => 'Elemen `<textarea>`',
            'change_desc' => 'Dipicu saat konten TinyMCE berubah atau editor kehilangan fokus (blur).',
            'input' => 'Elemen `<textarea>`',
            'input_desc' => 'Dipicu secara real-time saat pengguna mengetik di editor.',
            'ready' => '`window`',
            'ready_desc' => 'Event kustom `vibe-editor-ready` dipancarkan begitu inisialisasi instance editor selesai.',
            'tinymce_get' => '`window.tinymce.get(id)`',
            'tinymce_get_desc' => 'Mengakses langsung instance TinyMCE aktif untuk memanggil `getContent()` atau `setContent()`.',
        ],
    ],
];
