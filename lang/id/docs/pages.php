<?php

return [
    'title' => 'Membuat Halaman (Blade)',
    'badge' => 'Arsitektur Aplikasi',
    'subtitle' => 'Generator CLI, Halaman Blade Manual, Livewire 3 & CRUD',
    'description' => 'Pelajari cara membuat halaman baru di dalam layout panel Vibe UI—secara otomatis lewat `php artisan vibe:page` atau `vibe:crud`, maupun secara manual dengan template Blade dan Livewire 3 full-page.',

    'hero_actions' => [
        'cli' => 'Generator CLI',
        'manual' => 'Blade Manual',
        'livewire' => 'Livewire 3',
        'crud' => 'Generator CRUD',
    ],

    'cli_page' => [
        'id' => 'cli-page',
        'title' => '1. Buat Halaman Instan dengan `php artisan vibe:page`',
        'desc' => 'Gunakan `vibe:page` untuk membuat view baru di dalam panel layout yang sudah ada (`routes/{layout}.php`), sekaligus mendaftarkan route dan item navigasi secara otomatis.',
        'callout_title' => 'Prasyarat: Buat Panel Layout Terlebih Dahulu',
        'callout_desc' => 'Perintah `php artisan vibe:page` membutuhkan `routes/{layout}.php` dan folder `resources/views/components/{layout}/layouts/` hasil dari `php artisan vibe:layout {layout}` (misalnya `php artisan vibe:layout admin --style=sidebar`).',
        'cli_title' => 'Generate Halaman Standar, Kosong, atau Resource',
        'outputs_title' => 'File & Konfigurasi yang Dibuat/Diperbarui `vibe:page`',
        'outputs_headers' => ['Target', 'File yang Dibuat / Diperbarui', 'Perilaku'],
        'outputs_rows' => [
            ['File View Halaman', '`resources/views/{layout}/{name}/index.blade.php` (plus `create` / `edit` dengan `--resource`)', 'Otomatis dibungkus `<x-{layout}.layouts.{style}>` dan dilengkapi tag `<vibe:seo>`.'],
            ['Grup Route', '`routes/{layout}.php`', 'Menambahkan blok `Route::prefix(\'{name}\')->name(\'{name}.\')` di dalam grup route panel.'],
            ['Menu Sidebar / Topbar', '`resources/views/components/{layout}/partials/{style}-menu.blade.php`', 'Menyisipkan `<vibe:nav.item>` (atau grup lipat `<vibe:nav.group>` untuk `--resource`) tepat sebelum `</vibe:nav>`.'],
        ],
    ],

    'manual_page' => [
        'id' => 'manual-blade-page',
        'title' => '2. Membuat Halaman Blade Secara Manual (3 Langkah)',
        'desc' => 'Anda selalu bebas membuat halaman secara manual: buat view Blade yang membungkus layout panel, daftarkan route di `routes/{layout}.php`, lalu tambahkan tautan menu memakai `wire:navigate.hover`.',
        'view_caption' => 'Langkah 1 · Buat view (`resources/views/admin/invoices/index.blade.php`) membungkus `<x-admin.layouts.sidebar>` dengan `<vibe:seo>` dan komponen Vibe:',
        'route_caption' => 'Langkah 2 · Daftarkan route di dalam `routes/admin.php`:',
        'menu_caption' => 'Langkah 3 · Tambahkan item di `resources/views/components/admin/partials/sidebar-menu.blade.php` (`wire:navigate.hover` mengaktifkan navigasi SPA mulus tanpa reload penuh):',
    ],

    'livewire_page' => [
        'id' => 'livewire-page',
        'title' => '3. Halaman Full-Page Livewire 3',
        'desc' => 'Untuk halaman dengan DataTable interaktif, filter reaktif, atau validasi server dinamis, arahkan route langsung ke kelas komponen Livewire memakai atribut `#[Layout(...)]`.',
        'php_caption' => 'Langkah 1 · Pasang `#[Layout(\'components.admin.layouts.sidebar\')]` dan `#[Title(...)]` pada kelas Livewire, lalu daftarkan dengan `Route::get(...)`:',
        'blade_caption' => 'Langkah 2 · Di dalam template Blade Livewire, hubungkan input Vibe memakai `wire:model` dan indikator loading saat submit:',
    ],

    'crud_generator' => [
        'id' => 'crud-generator',
        'title' => '4. Halaman CRUD Otomatis dari Skema DB (`php artisan vibe:crud`)',
        'desc' => 'Sudah punya model Eloquent dan tabel migrasi? Generate tabel DataTable plus form Modal, Slide-over Sheet, atau halaman Resource Create/Edit langsung berdasarkan kolom database.',
        'cli_title' => 'Generate CRUD dari Model Eloquent',
        'callout_title' => 'Mode Interaktif via `vibe:page`',
        'callout_desc' => 'Menjalankan `php artisan vibe:page` tanpa opsi `--blank` atau `--resource` akan langsung menanyakan apakah Anda ingin template statis biasa atau generator CRUD berbasis database (`crud-sheet`, `crud-index`, `crud-resource`).',
    ],

    'api_reference' => [
        'id' => 'api-reference',
        'title' => '5. Referensi Perintah CLI',
        'desc' => 'Daftar argumen dan opsi flag yang diterima oleh `php artisan vibe:page` dan `php artisan vibe:crud`.',
        'page_title' => 'Argumen & Opsi `php artisan vibe:page`',
        'page_headers' => ['Argumen / Opsi', 'Nilai / Tipe', 'Default', 'Deskripsi'],
        'page_rows' => [
            ['layout', 'string (slug)', 'wajib', 'Nama panel layout yang sudah memiliki file `routes/{layout}.php` (ditanyakan interaktif bila kosong).'],
            ['name', 'string (slug)', 'wajib', 'Nama folder halaman dan segmen URL (contoh `reports` -> `/{layout}/reports`).'],
            ['--style', "'sidebar' | 'sidebar-classic' | 'topbar'", 'terdeteksi otomatis', 'Menentukan gaya komponen layout spesifik bila panel memiliki lebih dari satu shell.'],
            ['--resource (-r)', 'boolean flag', 'false', 'Membuat view `index`, `create`, dan `edit` sekaligus route dan grup menu `<vibe:nav.group>`.'],
            ['--blank (-b)', 'boolean flag', 'false', 'Membuat satu halaman kanvas bersih minimal di dalam `<x-{layout}.layouts.{style}>`.'],
        ],
        'crud_title' => 'Argumen & Opsi `php artisan vibe:crud`',
        'crud_headers' => ['Argumen / Opsi', 'Nilai / Tipe', 'Default', 'Deskripsi'],
        'crud_rows' => [
            ['layout', 'string (slug)', 'wajib', 'Nama panel layout tempat file CRUD Livewire, view, dan route disimpan.'],
            ['name', 'string (slug)', 'wajib', 'Nama segmen resource untuk direktori, URL, dan label menu navigasi.'],
            ['--model', 'Nama Model Eloquent', 'Str::studly(singular(name))', 'Nama kelas Model di `App\\Models\\` yang skema tabelnya dibaca otomatis.'],
            ['--type', "'crud-index' | 'crud-sheet' | 'crud-resource'", 'pilihan interaktif', 'Memilih CRUD 1 halaman Modal (`crud-index`), Slide-over Sheet (`crud-sheet`), atau Resource terpisah (`crud-resource`).'],
        ],
    ],
];
