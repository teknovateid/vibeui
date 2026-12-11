<?php

return [
    'badge' => 'Komponen',
    'group' => 'Form & Input',
    'title' => 'Editable',
    'description' => 'Edit nilai langsung (inline) dengan arsitektur Zero-Idle-DOM untuk tabel padat, DataTable, card, Livewire 3, integrasi penuh `vibe:form` AJAX REST API & Controller Laravel, serta seluruh komponen input Vibe UI.',
    'demo_saved_field' => ':field diperbarui menjadi ":value"',
    'api_saved' => 'Berhasil menyimpan ":value" via PATCH API.',
    'api_item_saved' => 'Item #:id diperbarui menjadi ":value".',
    'api_campaign_saved' => 'Data #:id berhasil disimpan via vibe:form.',
    'datatable_saved' => 'Baris #:id (:field) diperbarui menjadi ":value".',

    'hero_preview' => [
        'title' => 'Pratinjau Unggulan Editable',
        'label' => 'Judul Proyek',
        'value' => 'Sistem Desain Vibe UI',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Publikasikan `<vibe:editable>` beserta runtime klien pendukungnya ke aplikasi Anda melalui Artisan CLI.',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Cara Penggunaan',
        'desc' => 'Render `<vibe:editable>` secara inline atau di dalam `<vibe:form>` dengan simpan cepat via keyboard (`Enter`), batal `Esc`, dan auto-simpan saat blur.',
        'blade_title' => 'Editable Dasar',
    ],

    'basic' => [
        'title' => 'Penggunaan Dasar, Default Tanpa Tombol & Placeholder',
        'desc' => 'Klik pemicu `<vibe:editable>` untuk mengedit langsung di tempat. Secara default (`actions=false`), simpan memakai `Enter` atau klik luar dan batal dengan `Esc`; tambahkan `:actions="true"` bila ingin menampilkan tombol Check & X, serta gunakan `placeholder` / `empty-text` untuk nilai kosong.',
        'preview' => 'Default Tanpa Tombol, Tombol Opsional & Placeholder',
        'without_buttons' => 'Default: Enter / Blur / Esc (Tanpa Tombol)',
        'with_buttons' => 'Opsional: Tombol Check & X (:actions="true")',
    ],

    'variants' => [
        'title' => 'Varian, Ukuran & Mode Trigger',
        'desc' => 'Pilih gaya `ghost`, `outline`, `underline`, atau `flush` dalam ukuran `xs`–`xl`, atur `trigger` (`click`, `dblclick`, atau `button`), tambahkan ikon mandiri melalui slot `<x-slot:icon>` (dan atur visibilitas hover via `show-edit-icon`), atau tambahkan `block` agar penuh selebar container.',
        'preview' => 'Varian, Ukuran & Trigger',
        'variants_heading' => 'Varian & Lebar Penuh',
        'sizes_heading' => 'Ukuran (xs–xl)',
        'triggers_heading' => 'Mode Trigger & Ikon Kustom',
    ],

    'labels_slots' => [
        'title' => 'Label, Prefix/Suffix, Slot Display Kustom & Status Terkunci',
        'desc' => 'Pasang label dan keterangan via `label`, `description`, dan `required`. Ubah tampilan mode baca dengan slot `<x-slot:display>`, `<x-slot:prefix>`, dan `<x-slot:suffix>`, atau kunci pengeditan dengan `disabled` / `readonly`.',
        'preview' => 'Label, Slot Display Kustom, Prefix/Suffix & Status Disabled/Readonly',
    ],

    'types' => [
        'title' => 'Tipe Vibe Bawaan (Select, Date-Time & Textarea)',
        'desc' => 'Secara default, `type="select"`, `type="date|datetime|time"`, dan `type="textarea"` otomatis memakai komponen Vibe (`<vibe:select>`, `<vibe:date-time>`, `<vibe:textarea>`) secara lazy saat diklik (gunakan `:native="true"` bila butuh kontrol native browser). `textarea` langsung menyimpan saat `Enter` dan menambah baris baru dengan `Shift+Enter`.',
        'preview' => 'Tipe Field Vibe Bawaan',
    ],

    'keyboard_errors' => [
        'title' => 'Pintasan Keyboard, Aturan Blur & Penanganan Validasi Error',
        'desc' => 'Panduan pintasan keyboard bawaan, perilaku simpan otomatis (`saveOnBlur`, `saveOnChange`), serta bagaimana error validasi `422` dari `<vibe:form>` atau Livewire menempel langsung pada field yang bersangkutan.',
        'shortcuts_title' => 'Referensi Keyboard & Fokus',
        'shortcuts' => [
            ['Enter', 'Langsung menyimpan pada input maupun textarea (saat `submitOnEnter=true`). Aman saat komposisi IME atau popup anak masih terbuka.'],
            ['Shift + Enter', 'Membuat baris baru di dalam textarea tanpa men-submit.'],
            ['Ctrl / Cmd + Enter', 'Memaksa simpan pada textarea meskipun `:submit-on-enter="false"`.'],
            ['Esc', 'Membatalkan pengeditan, mengembalikan teks awal, dan memindahkan fokus kembali ke pemicu.'],
            ['Blur / Klik Luar', 'Menyimpan perubahan otomatis secara default (`actions=false`); menutup tenang jika nilai tidak berubah.'],
        ],
    ],

    'livewire' => [
        'title' => 'Integrasi Livewire 3 (Card & Table)',
        'desc' => 'Gunakan binding langsung `wire:model` atau `wire-save` + `:wire-params` pada baris tabel. Error validasi Laravel otomatis menjaga editor tetap terbuka.',
        'preview' => 'Demo Interaktif Card & Tabel Livewire',
        'card_title' => 'Judul Proyek (wire:model)',
        'card_summary' => 'Ringkasan (wire:model)',
        'card_status' => 'Status',
        'card_due_date' => 'Tenggat Waktu',
        'table_heading' => 'Edit Inline Baris Tabel (wireSave + :wireParams)',
    ],

    'api' => [
        'title' => 'Mode Hybrid REST API: vibe:form & Shorthand url',
        'desc' => 'Gunakan pola hybrid: bungkus form/card dengan `<vibe:form>` untuk update multi-field, custom `headers` / `beforeRequest`, `423` confirm password, dan callback—atau gunakan shorthand ringkas `url` (default `PATCH`) langsung pada sel `<vibe:table>` agar markup tetap 1 baris bersih.',
        'preview' => 'Hybrid REST API: Pembungkus vibe:form + Shorthand url Ringkas',
    ],

    'backend_controller' => [
        'title' => 'Panduan Backend: Controller, Route, Livewire & DataTable',
        'desc' => 'Implementasi backend lengkap yang menjalankan demo di halaman ini: `EditableController` Laravel (mendukung payload `<vibe:form>` satu field maupun multi-field), route, komponen Livewire `DemoEditable`, DataTable `DemoEditableTable`, dan kontrak JSON-nya.',
        'tab_controller' => 'EditableController',
        'tab_routes' => 'Routes (web.php)',
        'tab_livewire' => 'Komponen Livewire',
        'tab_datatable' => 'Komponen DataTable',
        'controller_title' => 'app/Http/Controllers/EditableController.php',
        'controller_desc' => 'Memvalidasi field PATCH dari `<vibe:form>` memakai `$request->validate()` (otomatis JSON HTTP `422`) dan mengembalikan label terformat di key `displays`.',
        'routes_title' => 'Definisi Route',
        'routes_desc' => 'Daftarkan route halaman GET beserta endpoint API `PATCH` untuk update profil maupun item.',
        'livewire_title' => 'app/Livewire/DemoEditable.php',
        'livewire_desc' => 'Mendukung binding properti langsung `wire:model` (hook `updated*()`) sekaligus pemanggilan aksi baris `wire-save="updateMember"`.',
        'datatable_title' => 'app/Livewire/DemoEditableTable.php',
        'datatable_desc' => 'Mewarisi `VibeDataTableComponent` menggunakan kolom khusus `EditableColumn::make(...)` (tanpa boilerplate `format()` / `label()` / `Blade::render()`) untuk kolom `Name`, `Email`, dan `Role` (`<vibe:select>`).',
        'contract_title' => 'Kontrak Request & Response JSON vibe:form',
        'contract_desc' => 'Bagaimana `<vibe:form>` mengirim data dan memperbarui tampilan `<vibe:editable>`:',
        'contract_headers' => ['Arah / Status', 'Payload / Struktur JSON', 'Perilaku di Antarmuka'],
        'contract_rows' => [
            ['Submit Form (PATCH)', 'FormData(form) + @csrf & _method=PATCH', 'Ditangani `<vibe:form>` lengkap dengan CSRF, `headers`, `params`, `credentials`, `beforeRequest`, dan `423` confirmPassword.'],
            ['200 OK (Single / Multi)', '{ "success": true, "display": "...", "displays": { "price": "Rp 450.000" } }', 'Memperbarui nilai & teks tampilan terformat dari `data.displays[name]` atau `data.display` / `data.label`.'],
            ['422 Validasi Gagal', '{ "message": "...", "errors": { "<errorName|name>": ["..."] } }', 'Mencocokkan key error ke `<vibe:editable>` terkait dan menampilkan pesan error tepat di bawah field.'],
        ],
    ],

    'widgets' => [
        'title' => 'Dukungan Penuh Komponen Vibe (Select, Date-Time & Currency)',
        'desc' => 'Letakkan `<vibe:select>`, `<vibe:date-time>`, `<vibe:input.currency>`, atau `<vibe:switch>` ke dalam `<x-slot:editor>`. Widget berada di dalam `<template>` inert sampai sel benar-benar diklik.',
        'preview' => 'Slot Vibe Select, Date-Time, Currency & Textarea',
    ],

    'card_demo' => [
        'title' => 'Demo Card (REST API)',
        'desc' => 'Pasang `<vibe:editable>` di dalam `<vibe:card>` untuk mengedit judul, status, anggaran, tenggat, maupun ringkasan langsung melalui `EditableController@updateItem`.',
        'preview' => 'Editable di Dalam Card',
        'card_heading' => 'Klik nilai mana saja di bawah ini untuk mengedit',
    ],

    'table_demo' => [
        'title' => 'Demo Table (Shorthand url Ringkas)',
        'desc' => 'Di dalam baris `<vibe:table>` yang padat, cukup pasang `:url` langsung dengan `variant="flush"` dan `saved-toast` agar setiap sel tetap ringkas 1 baris tanpa perlu membungkus tiap sel dengan `<vibe:form>`.',
        'preview' => 'Editable di Dalam Table (Sintaks 1 Baris per Sel)',
    ],

    'datatable_guide' => [
        'title' => 'Demo Live DataTable (DemoEditableTable)',
        'desc' => 'Komponen `DemoEditableTable` yang menggabungkan search, sorting, dan paginasi dengan sel `<vibe:editable>` tanpa tombol Check/X (`actions=false`): tekan `Enter` atau klik luar untuk menyimpan, dan `Esc` untuk keluar dari mode edit. Buka tab Kode di bawah untuk menyalin pemanggilan Blade sekaligus class Livewire `DemoEditableTable` secara lengkap.',
        'preview' => 'DataTable Interaktif (Tanpa Tombol Check & X)',
    ],

    'local_form' => [
        'title' => 'Mode Batch Submit Form & Sinkronisasi Lokal (vibe:form dengan Tombol Submit)',
        'desc' => 'Ketika `<vibe:form>` memiliki `<vibe:button type="submit">` (atau `:auto-submit="false"`), pengeditan hanya memperbarui hidden input terlebih dahulu agar seluruh field dikirim sekaligus—lengkap dengan `save-to-storage` serta pemetaan error `422` per field.',
        'preview' => 'Batch Submit di Dalam vibe:form & Sinkronisasi Hidden Input',
        'submit_btn' => 'Simpan Form Batch',
        'default_value' => 'Edit lokal, simpan lewat tombol',
    ],

    'events_api' => [
        'title' => 'DOM Events & Programmatic JavaScript API',
        'desc' => 'Tangkap siklus hidup melalui event (`vibe:editable:edit`, `save`, `saved`, `cancel`, `error`) atau kendalikan sesi edit secara programatis lewat `window.VibeEditable`.',
        'preview' => 'Monitor Event & Kontrol Programatis',
        'last_event' => 'Event Terakhir',
        'waiting' => 'Menunggu interaksi...',
        'btn_open' => 'open()',
        'btn_save' => 'save()',
        'btn_cancel' => 'cancel()',
    ],

    'props' => [
        'title' => 'Referensi API',
        'desc' => 'Referensi lengkap props, slot Blade, event DOM, serta metode `window.VibeEditable` untuk `<vibe:editable>`: gunakan shorthand `url` / `method` untuk sel tunggal yang ringkas, bungkus dengan `<vibe:form>` untuk multi-field / HTTP kustom, atau binding langsung via Livewire.',
        'core_title' => 'Props Inti, Nilai & Tampilan (`<vibe:editable>`)',
        'behavior_title' => 'Props Interaksi, Keyboard & Validasi (`<vibe:editable>`)',
        'backend_title' => 'Props Shorthand REST, Livewire & Template (`<vibe:editable>`)',
        'slots_title' => 'Slots (`<vibe:editable>`)',
        'events_title' => 'Events (`<vibe:editable>`)',
        'methods_title' => 'JavaScript API (`window.VibeEditable`)',
        'method_headers' => ['Metode', 'Signature', 'Deskripsi'],
        'columns' => [
            'prop' => 'Prop',
            'type' => 'Tipe',
            'default' => 'Default',
            'desc' => 'Deskripsi',
        ],
    ],

    'props_items' => [
        'id' => 'ID unik pada elemen host terluar (dibuat otomatis bila dikosongkan).',
        'name' => 'Nama field yang disinkronkan ke hidden input, `FormData` `<vibe:form>`, dan pencocokan error validasi.',
        'value' => 'Nilai awal terkomit (string, angka, atau array/objek untuk widget multi-nilai).',
        'displayValue' => 'Label terformat pada mode baca (mis. format mata uang atau nama status).',
        'type' => 'Tipe editor bawaan yang dimount secara lazy saat diklik (`select`, `date`, `datetime`, `time`, `textarea` otomatis memakai komponen Vibe).',
        'options' => 'Opsi untuk `type="select"` berupa array asosiatif key-value atau list `[value, label]`.',
        'searchable' => 'Aktifkan kolom pencarian saat `type="select"` memakai `<vibe:select>`.',
        'clearable' => 'Aktifkan tombol hapus pilihan pada `type="select"` atau tipe tanggal/waktu.',
        'native' => 'Pakai kontrol HTML browser standar alih-alih komponen Vibe UI.',
        'label' => 'Label opsional yang ditampilkan di atas pemicu editable.',
        'description' => 'Teks bantuan di bawah label dan terhubung via `aria-describedby`.',
        'placeholder' => 'Teks placeholder di dalam editor sekaligus fallback saat kosong.',
        'emptyText' => 'Teks kondisi kosong khusus yang tampil saat nilai baca kosong.',
        'variant' => 'Gaya mode baca: `ghost`, `outline`, `underline`, atau `flush`.',
        'size' => 'Skala ukuran proporsional dari `xs` hingga `xl`.',
        'trigger' => 'Cara aktivasi: `click`, `dblclick`, atau tombol khusus `button`.',
        'icon' => 'Ikon kustom opsional yang ditambahkan developer secara mandiri via prop atau slot `<x-slot:icon>` (default tanpa ikon).',
        'showEditIcon' => 'Mengatur visibilitas slot `<x-slot:icon>` kustom: `true`, `\'hover\'`, atau `false`.',
        'block' => 'Membuat trigger dan editor selebar penuh container.',
        'wrapperClass' => 'Class CSS tambahan yang digabung ke elemen `<span>` pembungkus terluar.',
        'actions' => 'Tampilkan tombol Check (Simpan) & X (Batal) secara eksplisit (opsional; default `false` memakai `Enter` / `Esc` / blur).',
        'actionLayout' => 'Tata letak tombol saat `actions=true`: `auto`, `inline`, atau `below`.',
        'editLabel' => 'Teks fallback tombol saat `trigger="button"` dan tidak ada slot `<x-slot:icon>`.',
        'saveLabel' => 'Tooltip / `aria-label` khusus untuk tombol simpan.',
        'cancelLabel' => 'Tooltip / `aria-label` khusus untuk tombol batal.',
        'saveOnBlur' => 'Otomatis simpan saat fokus keluar (`\'auto\'` menjadi `true` saat `actions=false` dan `false` saat `:actions="true"`).',
        'saveOnChange' => 'Langsung menyimpan saat pilihan select/tanggal berubah (`\'auto\'` menjadi `true` saat `actions=false` pada tipe select/tanggal).',
        'submitOnEnter' => 'Khusus `textarea`: `Enter` langsung simpan sementara `Shift+Enter` membuat baris baru (`Ctrl`/`Cmd+Enter` selalu simpan).',
        'autoResize' => 'Otomatis menyesuaikan tinggi textarea saat mengetik.',
        'rows' => 'Jumlah baris awal untuk editor textarea bawaan.',
        'disabled' => 'Menonaktifkan pengeditan sepenuhnya dan menerapkan gaya disabled.',
        'readonly' => 'Menampilkan nilai dalam mode baca sambil mengunci pengeditan.',
        'required' => 'Menandai input form sebagai wajib diisi untuk validasi HTML5.',
        'error' => 'Pesan error manual atau indikator boolean status error.',
        'errorName' => 'Penentu key error bag validasi Laravel / Livewire ketika berbeda dari `name`.',
        'savedToast' => 'Toast opsional di sisi klien saat tersimpan (`true` untuk pesan default atau string pesan kustom; untuk REST API disarankan `<vibe:form on-success="...">`).',
        'url' => 'Shorthand opsional endpoint `PATCH`/AJAX untuk sel tunggal (juga mewarisi konfigurasi global `$vibe.configureApi`; gunakan `<vibe:form>` untuk HTTP lanjutan / multi-field).',
        'method' => 'Metode HTTP saat memakai shorthand `url`.',
        'wireSave' => 'Nama method Livewire yang dipanggil dengan `(...wireParams, newValue)`.',
        'wireParams' => 'Parameter posisi sebelum `newValue` saat memanggil method Livewire `wireSave` (array atau JSON string).',
        'template' => 'ID DOM elemen `<template>` eksternal bersama (dengan atribut opsional `data-vibe-options`) agar baris tabel padat tidak menduplikasi markup editor.',
    ],

    'slots_items' => [
        'display' => 'Markup Blade kustom untuk mode baca di dalam pemicu (mis. `<vibe:badge>`, `<vibe:avatar>`, format harga).',
        'editor' => 'Komponen input kustom yang disimpan di dalam `<template>` inert dan dimount lazy saat diedit (mis. `<vibe:select>`, `<vibe:date-time>`, `<vibe:input.currency>`).',
        'icon' => 'Ikon opsional yang disediakan secara mandiri oleh developer pada pemicu (atau di dalam tombol saat `trigger="button"`); tidak ada ikon bawaan secara default.',
        'prefix' => 'Ikon atau teks awalan sebelum nilai tampilan pada mode baca.',
        'suffix' => 'Badge, satuan, atau teks akhiran setelah nilai tampilan pada mode baca.',
    ],

    'events_items' => [
        'edit' => 'Dipancarkan saat komponen masuk ke mode edit.',
        'save' => 'Event yang dapat dibatalkan tepat sebelum menyimpan; panggil `event.preventDefault()` untuk membatalkan.',
        'saved' => 'Dipancarkan setelah penyimpanan berhasil (juga memancarkan alias legacy `editable-saved`).',
        'cancel' => 'Dipancarkan saat pengguna menekan `Esc` atau mengklik Batal.',
        'error' => 'Dipancarkan saat validasi atau request gagal (juga memancarkan alias legacy `editable-error`).',
    ],

    'methods_items' => [
        'open' => 'Membuka mode edit secara programatis pada elemen host (menutup sesi lain yang sedang aktif).',
        'save' => 'Memvalidasi dan menyimpan sesi edit aktif atau sesi target.',
        'cancel' => 'Keluar dari mode edit dan mengembalikan tampilan awal.',
        'getActiveSession' => 'Mengembalikan objek sesi edit yang sedang aktif atau `null`.',
        'syncWireModels' => 'Menyinkronkan ulang nilai host `wire:model` idle setelah pembaruan DOM Livewire.',
        'destroy' => 'Membersihkan sesi aktif bila ada (berguna saat teardown navigasi SPA).',
    ],
];
