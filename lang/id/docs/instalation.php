<?php

return [
    'title' => 'Instalasi Vibe UI (Blade)',
    'badge' => 'Mulai',
    'subtitle' => 'Laravel 11+ / 12+ / 13+ · Livewire 3 · Tailwind CSS v4',
    'description' => 'Panduan langkah demi langkah memasang Vibe UI di proyek Laravel Blade—mulai dari prasyarat sistem, setup otomatis lewat `php artisan vibe:install`, verifikasi CSS/JS, membuat layout pertama, hingga solusi kendala umum.',

    'hero_actions' => [
        'quick_start' => 'Mulai Instalasi',
        'layout_guide' => 'Panduan Membuat Layout',
        'page_guide' => 'Panduan Membuat Halaman',
    ],

    'prerequisites' => [
        'title' => '1. Cek Prasyarat Sistem',
        'desc' => 'Pastikan proyek Laravel Anda sudah memenuhi versi runtime dan tooling frontend minimum di bawah ini.',
        'callout_title' => 'Yang Terjadi Saat Menjalankan `vibe:install`',
        'callout_desc' => 'Anda **tidak** perlu menyalin atau mengedit konfigurasi awal satu per satu. Perintah `php artisan vibe:install` otomatis mempublikasikan config/aset, menyuntikkan baris import ke `resources/css/app.css`, `resources/js/app.js`, `vite.config.js`, `package.json`, menambahkan route bahasa, lalu menjalankan `npm install`.',
        'headers' => ['Kebutuhan', 'Versi Minimum', 'Catatan'],
        'rows' => [
            ['PHP & Laravel', 'PHP 8.2+ · Laravel 11+', 'Mendukung penuh aplikasi Laravel 11, 12, dan 13.'],
            ['Livewire & Alpine', 'Livewire 3+', 'Terpasang otomatis lewat dependensi Composer (`livewire/livewire`).'],
            ['Framework CSS', 'Tailwind CSS v4 (`@tailwindcss/vite`)', 'Menggunakan variabel CSS native (`@theme inline`) tanpa file konfigurasi JS Tailwind v3.'],
            ['Node.js & Vite', 'Node 20+ · npm', 'Dibutuhkan untuk mengompilasi CSS, modul JS, dan aset layout saat `npm run dev`.'],
        ],
    ],

    'install_package' => [
        'title' => '2. Pasang Paket via Composer',
        'desc' => 'Jalankan perintah Composer dari root folder proyek Laravel untuk mengunduh `teknovate/vibeui` serta mendaftarkan compiler tag `<vibe:*>`.',
    ],

    'publish_assets' => [
        'title' => '3. Jalankan Installer Otomatis (`vibe:install`)',
        'desc' => 'Jalankan `php artisan vibe:install` satu kali. Lihat tabel di bawah untuk mengetahui seluruh file dan konfigurasi yang disiapkan otomatis, serta opsi flag yang tersedia.',
        'cli_title' => 'Jalankan Installer Standar (Direkomendasikan)',
        'flags_title' => 'Opsi Tambahan (`--skip-npm`, `--all-layouts`)',
        'auto_title' => 'Daftar Hal yang Otomatis Diatur `php artisan vibe:install`',
        'auto_headers' => ['Target File / Langkah', 'Lokasi / Perilaku', 'Kegunaan'],
        'auto_rows' => [
            ['Konfigurasi & Bahasa', '`config/vibe.php`, `lang/{en,id}/vibe/*`', 'Menggabungkan pengaturan Vibe UI, path audio, idle timeout, dan kamus bahasa tanpa menimpa pengaturan lama Anda.'],
            ['Aset Inti & Komponen', '`resources/{css,js}/vibe/*`, `public/vibe/*`', 'Menerbitkan skrip tema/motion inti, loader anti-FOUC `init.js`, serta aset JS/CSS komponen interaktif.'],
            ['Injeksi CSS & JS', '`resources/css/app.css`, `resources/js/app.js`', 'Menambahkan `@import \'./vibe/app.css\';` dan `import \'./vibe/app\';` ke entry utama proyek Anda.'],
            ['Vite & Dependensi NPM', '`vite.config.js`, `package.json`, `npm install`', 'Mendaftarkan entrypoint aset/font di Vite, menambah dependensi npm (`motion`, dll.), dan menjalankan `npm install`.'],
            ['Route Bahasa & AI Skill', '`routes/web.php`, `.agents/skills/vibeui`', 'Mendaftarkan route `locale.switch` dan memasang skill AI resmi Vibe UI.'],
        ],
        'options_title' => 'Opsi Perintah Installer',
        'options_headers' => ['Opsi', 'Tipe', 'Default', 'Deskripsi'],
        'options_rows' => [
            ['--skip-npm', 'boolean flag', 'false', 'Melewati `npm install` otomatis di akhir (cocok jika memakai pnpm/bun atau ingin install paket npm sendiri).'],
            ['--all-layouts', 'boolean flag', 'false', 'Sekaligus menerbitkan CSS/JS semua layout (`sidebar`, `sidebar-classic`, `topbar`, `auth-*`) daripada hanya layout yang terdeteksi dipakai.'],
        ],
    ],

    'verify_assets' => [
        'title' => '4. Verifikasi Entry File CSS & JS',
        'desc' => 'Installer sudah menyuntikkan baris berikut secara otomatis. Buka `resources/css/app.css` dan `resources/js/app.js` cukup untuk **memastikan** dua baris import ini ada—tidak perlu edit ulang jika sudah terpasang.',
        'css_caption' => 'Baris `@import "./vibe/app.css";` harus berada SEBELUM `@import "tailwindcss";` agar Tailwind v4 membaca seluruh token `@theme` Vibe UI.',
        'js_caption' => 'Memuat pengelola tema dark/light mode, pemulihan posisi scroll, shortcut keyboard, idle lock, dan runtime animasi `VibeMotion`.',
    ],

    'run_dev' => [
        'title' => '5. Bersihkan Cache & Jalankan Vite Dev Server',
        'desc' => 'Bersihkan cache Laravel agar kompilasi tag `<vibe:*>` aktif, lalu biarkan dev server tetap berjalan selama pengembangan.',
    ],

    'setup_layout' => [
        'title' => '6. Pilih Cara Menyiapkan Layout (Generator Panel vs Layout Manual)',
        'desc' => 'Pilih **Opsi A** jika ingin langsung punya shell admin lengkap beserta menu sidebar, halaman pengaturan, dan dark mode; atau **Opsi B** jika ingin membungkus HTML layout buatan sendiri.',
        'option_a_title' => 'Opsi A · Direkomendasikan: Buat Panel Layout via CLI',
        'option_a_desc' => 'Menghasilkan folder `resources/views/components/admin/layouts/`, `routes/admin.php`, halaman awal, menu pengaturan tampilan, serta aset CSS/JS layout sekaligus. Setelahnya buka `/admin`.',
        'option_a_cta_layouts' => 'Baca Panduan Layout Blade',
        'option_a_cta_pages' => 'Baca Panduan Halaman Blade',
        'option_b_title' => 'Opsi B · Layout Dasar Manual (HTML Custom)',
        'option_b_desc' => 'Jika memakai template layout sendiri, pastikan `@vibeStyles` ditaruh di dalam `<head>` (memuat `init.js` anti-FOUC & font) serta `<vibe:alert />` dan `<vibe:toast />` berada di dalam `<body>`.',
    ],

    'start_using' => [
        'title' => '7. Mulai Pakai Komponen `<vibe:*>` Pertama Anda',
        'desc' => 'Panggil komponen langsung di template Blade/Livewire dengan sintaks `<vibe:nama>`. Untuk tombol sekunder seperti Batal, gunakan `variant="secondary"`, dan pakai `class="rounded-full"` jika ingin bentuk pil.',
        'btn_save' => 'Simpan Perubahan',
        'btn_cancel' => 'Batal',
    ],

    'troubleshooting' => [
        'title' => '8. Solusi Masalah yang Sering Terjadi',
        'desc' => 'Panduan singkat bila komponen tampil polos tanpa styling, tag error saat render, atau warna sempat berkedip saat refresh.',
        'headers' => ['Gejala', 'Penyebab', 'Solusi'],
        'rows' => [
            ['Komponen polos / warna tidak muncul', 'Import Vibe di `app.css` terlewat atau Vite belum jalan', 'Pastikan `@import "./vibe/app.css";` ada di atas `@import "tailwindcss";` pada `resources/css/app.css` dan jalankan `npm run dev`.'],
            ['Layar sempat berkedip terang saat dark mode (FOUC)', 'Direktif `@vibeStyles` belum ada di `<head>`', 'Taruh `@vibeStyles` di dalam `<head>` sebelum `@vite(...)` dan `@livewireStyles`.'],
            ['Error tag `<vibe:...>` tidak dikenali', 'Cache view atau config Laravel masih usang', 'Jalankan `php artisan optimize:clear` lalu refresh browser.'],
            ['CSS sidebar atau topbar tidak termuat', 'Aset layout spesifik belum dipublikasikan ke `resources/`', 'Jalankan `php artisan vibe:layout <nama>` atau `php artisan vibe:assets --used`.'],
        ],
    ],
];
