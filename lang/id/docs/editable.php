<?php

return [
    'badge' => 'Editor Inline Ultra-Ringan',
    'group' => 'Formulir & Input',
    'title' => 'Editable',
    'description' => 'Edit nilai langsung (inline) dengan arsitektur Zero-Idle-DOM untuk tabel padat, DataTable, card, Livewire 3, integrasi penuh vibe:form AJAX REST API & Controller Laravel, serta seluruh komponen input Vibe UI.',
    'demo_saved_field' => ':field diperbarui menjadi ":value"',
    'api_saved' => 'Berhasil menyimpan ":value" via PATCH API.',
    'api_item_saved' => 'Item #:id diperbarui menjadi ":value".',
    'api_campaign_saved' => 'Data #:id berhasil disimpan via vibe:form.',
    'datatable_saved' => 'Baris #:id (:field) diperbarui menjadi ":value".',

    'basic' => [
        'title' => 'Penggunaan Dasar, Default Tanpa Tombol & Placeholder',
        'desc' => 'Klik pemicu <code class="font-mono text-xs text-foreground">&lt;vibe:editable&gt;</code> untuk mengedit langsung di tempat. Secara default (<code class="font-mono text-xs text-foreground">actions=false</code>), simpan memakai <code class="font-mono text-xs text-foreground">Enter</code> atau klik luar dan batal dengan <code class="font-mono text-xs text-foreground">Esc</code>; tambahkan <code class="font-mono text-xs text-foreground">:actions="true"</code> bila ingin menampilkan tombol Check &amp; X, serta gunakan <code class="font-mono text-xs text-foreground">placeholder</code>/<code class="font-mono text-xs text-foreground">empty-text</code> untuk nilai kosong.',
        'preview' => 'Default Tanpa Tombol, Tombol Opsional & Placeholder',
        'without_buttons' => 'Default: Enter / Blur / Esc (Tanpa Tombol)',
        'with_buttons' => 'Opsional: Tombol Check & X (:actions="true")',
    ],

    'variants' => [
        'title' => 'Varian, Ukuran & Mode Trigger',
        'desc' => 'Pilih gaya <code class="font-mono text-xs text-foreground">ghost</code>, <code class="font-mono text-xs text-foreground">outline</code>, <code class="font-mono text-xs text-foreground">underline</code>, atau <code class="font-mono text-xs text-foreground">flush</code> dalam ukuran <code class="font-mono text-xs text-foreground">xs</code>–<code class="font-mono text-xs text-foreground">xl</code>, atur <code class="font-mono text-xs text-foreground">trigger</code> (<code class="font-mono text-xs text-foreground">click</code>, <code class="font-mono text-xs text-foreground">dblclick</code>, atau <code class="font-mono text-xs text-foreground">button</code>), tambahkan ikon mandiri melalui slot <code class="font-mono text-xs text-foreground">&lt;x-slot:icon&gt;</code> (dan atur visibilitas hover via <code class="font-mono text-xs text-foreground">show-edit-icon</code>), atau tambahkan <code class="font-mono text-xs text-foreground">block</code> agar penuh selebar container.',
        'preview' => 'Varian, Ukuran & Trigger',
    ],

    'labels_slots' => [
        'title' => 'Label, Prefix/Suffix, Slot Display Kustom & Status Terkunci',
        'desc' => 'Pasang label dan keterangan via <code class="font-mono text-xs text-foreground">label</code>, <code class="font-mono text-xs text-foreground">description</code>, dan <code class="font-mono text-xs text-foreground">required</code>. Ubah tampilan mode baca dengan slot <code class="font-mono text-xs text-foreground">&lt;x-slot:display&gt;</code>, <code class="font-mono text-xs text-foreground">&lt;x-slot:prefix&gt;</code>, dan <code class="font-mono text-xs text-foreground">&lt;x-slot:suffix&gt;</code>, atau kunci pengeditan dengan <code class="font-mono text-xs text-foreground">disabled</code> / <code class="font-mono text-xs text-foreground">readonly</code>.',
        'preview' => 'Label, Slot Display Kustom, Prefix/Suffix & Status Disabled/Readonly',
    ],

    'types' => [
        'title' => 'Tipe Vibe Bawaan (Select, Date-Time & Textarea)',
        'desc' => 'Secara default, <code class="font-mono text-xs text-foreground">type="select"</code>, <code class="font-mono text-xs text-foreground">type="date|datetime|time"</code>, dan <code class="font-mono text-xs text-foreground">type="textarea"</code> otomatis memakai komponen Vibe (<code class="font-mono text-xs text-foreground">&lt;vibe:select&gt;</code>, <code class="font-mono text-xs text-foreground">&lt;vibe:date-time&gt;</code>, <code class="font-mono text-xs text-foreground">&lt;vibe:textarea&gt;</code>) secara lazy saat diklik (gunakan <code class="font-mono text-xs text-foreground">:native="true"</code> bila butuh kontrol native browser). <code class="font-mono text-xs text-foreground">textarea</code> langsung menyimpan saat <code class="font-mono text-xs text-foreground">Enter</code> dan menambah baris baru dengan <code class="font-mono text-xs text-foreground">Shift+Enter</code>.',
        'preview' => 'Tipe Field Vibe Bawaan',
    ],

    'keyboard_errors' => [
        'title' => 'Pintasan Keyboard, Aturan Blur & Penanganan Validasi Error',
        'desc' => 'Panduan pintasan keyboard bawaan, perilaku simpan otomatis (<code class="font-mono text-xs text-foreground">saveOnBlur</code>, <code class="font-mono text-xs text-foreground">saveOnChange</code>), serta bagaimana error validasi <code class="font-mono text-xs text-foreground">422</code> dari <code class="font-mono text-xs text-foreground">&lt;vibe:form&gt;</code> atau Livewire menempel langsung pada field yang bersangkutan.',
        'shortcuts_title' => 'Referensi Keyboard & Fokus',
        'shortcuts' => [
            ['Enter', 'Langsung menyimpan pada input maupun textarea (saat submitOnEnter=true). Aman saat komposisi IME atau popup anak masih terbuka.'],
            ['Shift + Enter', 'Membuat baris baru di dalam textarea tanpa men-submit.'],
            ['Ctrl / Cmd + Enter', 'Memaksa simpan pada textarea meskipun :submit-on-enter="false".'],
            ['Esc', 'Membatalkan pengeditan, mengembalikan teks awal, dan memindahkan fokus kembali ke pemicu.'],
            ['Blur / Klik Luar', 'Menyimpan perubahan otomatis secara default (actions=false); menutup tenang jika nilai tidak berubah.'],
        ],
    ],

    'livewire' => [
        'title' => 'Integrasi Livewire 3 (Card & Table)',
        'desc' => 'Gunakan binding langsung <code class="font-mono text-xs text-foreground">wire:model</code> atau <code class="font-mono text-xs text-foreground">wire-save</code> + <code class="font-mono text-xs text-foreground">:wire-params</code> pada baris tabel. Error validasi Laravel otomatis menjaga editor tetap terbuka.',
        'preview' => 'Demo Interaktif Card & Tabel Livewire',
    ],

    'api' => [
        'title' => 'Mode Hybrid REST API: vibe:form & Shorthand url',
        'desc' => 'Gunakan pola hybrid: bungkus form/card dengan <code class="font-mono text-xs text-foreground">&lt;vibe:form&gt;</code> untuk update multi-field, custom <code class="font-mono text-xs text-foreground">headers</code>/<code class="font-mono text-xs text-foreground">beforeRequest</code>, <code class="font-mono text-xs text-foreground">423</code> confirm password, dan callback—atau gunakan shorthand ringkas <code class="font-mono text-xs text-foreground">url</code> (default <code class="font-mono text-xs text-foreground">PATCH</code>) langsung pada sel <code class="font-mono text-xs text-foreground">&lt;vibe:table&gt;</code> agar markup tetap 1 baris bersih.',
        'preview' => 'Hybrid REST API: Pembungkus vibe:form + Shorthand url Ringkas',
    ],

    'backend_controller' => [
        'title' => 'Panduan Backend: Controller, Route, Livewire & DataTable',
        'desc' => 'Implementasi backend lengkap yang menjalankan demo di halaman ini: <code class="font-mono text-xs text-foreground">EditableController</code> Laravel (mendukung payload <code class="font-mono text-xs text-foreground">&lt;vibe:form&gt;</code> satu field maupun multi-field), route, komponen Livewire <code class="font-mono text-xs text-foreground">DemoEditable</code>, DataTable <code class="font-mono text-xs text-foreground">DemoEditableTable</code>, dan kontrak JSON-nya.',
        'tab_controller' => 'EditableController',
        'tab_routes' => 'Routes (web.php)',
        'tab_livewire' => 'Komponen Livewire',
        'tab_datatable' => 'Komponen DataTable',
        'controller_title' => 'app/Http/Controllers/EditableController.php',
        'controller_desc' => 'Memvalidasi field PATCH dari <code class="font-mono text-xs text-foreground">&lt;vibe:form&gt;</code> memakai <code class="font-mono text-xs text-foreground">$request->validate()</code> (otomatis JSON HTTP <code class="font-mono text-xs text-foreground">422</code>) dan mengembalikan label terformat di key <code class="font-mono text-xs text-foreground">displays</code>.',
        'routes_title' => 'Definisi Route',
        'routes_desc' => 'Daftarkan route halaman GET beserta endpoint API <code class="font-mono text-xs text-foreground">PATCH</code> untuk update profil maupun item.',
        'livewire_title' => 'app/Livewire/DemoEditable.php',
        'livewire_desc' => 'Mendukung binding properti langsung <code class="font-mono text-xs text-foreground">wire:model</code> (hook <code class="font-mono text-xs text-foreground">updated*()</code>) sekaligus pemanggilan aksi baris <code class="font-mono text-xs text-foreground">wire-save="updateMember"</code>.',
        'datatable_title' => 'app/Livewire/DemoEditableTable.php',
        'datatable_desc' => 'Mewarisi <code class="font-mono text-xs text-foreground">VibeDataTableComponent</code> menggunakan kolom khusus <code class="font-mono text-xs text-foreground">EditableColumn::make(...)</code> (tanpa boilerplate <code class="font-mono text-xs text-foreground">format()</code>/<code class="font-mono text-xs text-foreground">label()</code>/<code class="font-mono text-xs text-foreground">Blade::render()</code>) untuk kolom <code class="font-mono text-xs text-foreground">Name</code>, <code class="font-mono text-xs text-foreground">Email</code>, dan <code class="font-mono text-xs text-foreground">Role</code> (<code class="font-mono text-xs text-foreground">&lt;vibe:select&gt;</code>).',
        'contract_title' => 'Kontrak Request & Response JSON vibe:form',
        'contract_desc' => 'Bagaimana <code class="font-mono text-xs text-foreground">&lt;vibe:form&gt;</code> mengirim data dan memperbarui tampilan <code class="font-mono text-xs text-foreground">&lt;vibe:editable&gt;</code>:',
        'contract_headers' => ['Arah / Status', 'Payload / Struktur JSON', 'Perilaku di Antarmuka'],
        'contract_rows' => [
            ['Submit Form (PATCH)', 'FormData(form) + @csrf & _method=PATCH', 'Ditangani <vibe:form> lengkap dengan CSRF, headers, params, credentials, beforeRequest, dan 423 confirmPassword.'],
            ['200 OK (Single / Multi)', '{ "success": true, "display": "...", "displays": { "price": "Rp 450.000" } }', 'Memperbarui nilai & teks tampilan terformat dari data.displays[name] atau data.display/data.label.'],
            ['422 Validasi Gagal', '{ "message": "...", "errors": { "<errorName|name>": ["..."] } }', 'Mencocokkan key error ke <vibe:editable> terkait dan menampilkan pesan error tepat di bawah field.'],
        ],
    ],

    'widgets' => [
        'title' => 'Dukungan Penuh Komponen Vibe (Select, Date-Time & Currency)',
        'desc' => 'Letakkan <code class="font-mono text-xs text-foreground">&lt;vibe:select&gt;</code>, <code class="font-mono text-xs text-foreground">&lt;vibe:date-time&gt;</code>, <code class="font-mono text-xs text-foreground">&lt;vibe:input.currency&gt;</code>, atau <code class="font-mono text-xs text-foreground">&lt;vibe:switch&gt;</code> ke dalam <code class="font-mono text-xs text-foreground">&lt;x-slot:editor&gt;</code>. Widget berada di dalam <code class="font-mono text-xs text-foreground">&lt;template&gt;</code> inert sampai sel benar-benar diklik.',
        'preview' => 'Slot Vibe Select, Date-Time, Currency & Textarea',
    ],

    'card_demo' => [
        'title' => 'Demo Card (REST API)',
        'desc' => 'Pasang <code class="font-mono text-xs text-foreground">&lt;vibe:editable&gt;</code> di dalam <code class="font-mono text-xs text-foreground">&lt;vibe:card&gt;</code> untuk mengedit judul, status, anggaran, tenggat, maupun ringkasan langsung melalui <code class="font-mono text-xs text-foreground">EditableController@updateItem</code>.',
        'preview' => 'Editable di Dalam Card',
        'card_heading' => 'Klik nilai mana saja di bawah ini untuk mengedit',
    ],

    'table_demo' => [
        'title' => 'Demo Table (Shorthand url Ringkas)',
        'desc' => 'Di dalam baris <code class="font-mono text-xs text-foreground">&lt;vibe:table&gt;</code> yang padat, cukup pasang <code class="font-mono text-xs text-foreground">:url</code> langsung dengan <code class="font-mono text-xs text-foreground">variant="flush"</code> dan <code class="font-mono text-xs text-foreground">saved-toast</code> agar setiap sel tetap ringkas 1 baris tanpa perlu membungkus tiap sel dengan <code class="font-mono text-xs text-foreground">&lt;vibe:form&gt;</code>.',
        'preview' => 'Editable di Dalam Table (Sintaks 1 Baris per Sel)',
    ],

    'datatable_guide' => [
        'title' => 'Demo Live DataTable (DemoEditableTable)',
        'desc' => 'Komponen baru <code class="font-mono text-xs text-foreground">DemoEditableTable</code> yang menggabungkan search, sorting, dan paginasi dengan sel <code class="font-mono text-xs text-foreground">&lt;vibe:editable&gt;</code> tanpa tombol Check/X (<code class="font-mono text-xs text-foreground">actions=false</code>): tekan <code class="font-mono text-xs text-foreground">Enter</code> atau klik luar untuk menyimpan, dan <code class="font-mono text-xs text-foreground">Esc</code> untuk keluar dari mode edit. Buka tab Kode di bawah untuk menyalin pemanggilan Blade sekaligus class Livewire <code class="font-mono text-xs text-foreground">DemoEditableTable</code> secara lengkap.',
        'preview' => 'DataTable Interaktif (Tanpa Tombol Check & X)',
    ],

    'local_form' => [
        'title' => 'Mode Batch Submit Form & Sinkronisasi Lokal (vibe:form dengan Tombol Submit)',
        'desc' => 'Ketika <code class="font-mono text-xs text-foreground">&lt;vibe:form&gt;</code> memiliki <code class="font-mono text-xs text-foreground">&lt;vibe:button type="submit"&gt;</code> (atau <code class="font-mono text-xs text-foreground">:auto-submit="false"</code>), pengeditan hanya memperbarui hidden input terlebih dahulu agar seluruh field dikirim sekaligus—lengkap dengan <code class="font-mono text-xs text-foreground">save-to-storage</code> serta pemetaan error <code class="font-mono text-xs text-foreground">422</code> per field.',
        'preview' => 'Batch Submit di Dalam vibe:form & Sinkronisasi Hidden Input',
    ],

    'events_api' => [
        'title' => 'DOM Events & Programmatic JavaScript API',
        'desc' => 'Tangkap siklus hidup melalui event (<code class="font-mono text-xs text-foreground">vibe:editable:edit</code>, <code class="font-mono text-xs text-foreground">save</code>, <code class="font-mono text-xs text-foreground">saved</code>, <code class="font-mono text-xs text-foreground">cancel</code>, <code class="font-mono text-xs text-foreground">error</code>) atau kendalikan sesi edit secara programatis lewat <code class="font-mono text-xs text-foreground">window.VibeEditable</code>.',
        'preview' => 'Monitor Event & Kontrol Programatis',
        'last_event' => 'Event Terakhir',
        'waiting' => 'Menunggu interaksi...',
        'btn_open' => 'open()',
        'btn_save' => 'save()',
        'btn_cancel' => 'cancel()',
    ],

    'props' => [
        'title' => 'Referensi Lengkap API (Props, Slots, Events & JS API)',
        'desc' => 'Props ringkas untuk <code class="font-mono text-xs text-foreground">&lt;vibe:editable&gt;</code>: gunakan shorthand <code class="font-mono text-xs text-foreground">url</code>/<code class="font-mono text-xs text-foreground">method</code> untuk sel tunggal yang ringkas, bungkus dengan <code class="font-mono text-xs text-foreground">&lt;vibe:form&gt;</code> untuk multi-field / HTTP kustom, atau gunakan Livewire.',
        'core_title' => 'Props Inti, Nilai & Tampilan',
        'behavior_title' => 'Props Interaksi, Keyboard & Validasi',
        'backend_title' => 'Props Shorthand REST & Integrasi Livewire',
        'slots_title' => 'Slot Blade yang Tersedia',
        'events_title' => 'DOM Events yang Dipancarkan',
        'methods_title' => 'JavaScript API (window.VibeEditable)',
        'method_headers' => ['Metode', 'Signature', 'Deskripsi'],
        'columns' => [
            'prop' => 'Prop',
            'type' => 'Tipe',
            'default' => 'Default',
            'desc' => 'Deskripsi',
        ],
    ],

    'props_items' => [
        'id' => 'ID unik pada elemen host terluar (dibuat otomatis bila dikosongkan)',
        'name' => 'Nama field yang disinkronkan ke hidden input, <code>FormData</code> <code>&lt;vibe:form&gt;</code>, dan pencocokan error validasi',
        'value' => 'Nilai awal terkomit (string, angka, atau array/objek untuk widget multi-nilai)',
        'displayValue' => 'Label terformat pada mode baca (mis. format mata uang atau nama status)',
        'type' => 'Tipe kontrol: text, email, url, tel, number, date, datetime, time, textarea, select',
        'options' => 'Opsi untuk type="select" berupa array asosiatif atau list [value, label]',
        'searchable' => 'Aktifkan kolom pencarian saat <code>type="select"</code> memakai <code>&lt;vibe:select&gt;</code>',
        'clearable' => 'Aktifkan tombol hapus pilihan pada type="select" / tanggal',
        'native' => 'Pakai kontrol HTML browser standar alih-alih komponen Vibe UI',
        'label' => 'Label opsional yang ditampilkan di atas pemicu editable',
        'description' => 'Teks bantuan di bawah label dan terhubung via aria-describedby',
        'placeholder' => 'Teks placeholder di dalam editor sekaligus fallback saat kosong',
        'emptyText' => 'Teks kondisi kosong khusus yang tampil saat nilai baca kosong',
        'variant' => "Gaya mode baca: 'ghost', 'outline', 'underline', atau 'flush'",
        'size' => "Skala ukuran proporsional 'xs' hingga 'xl'",
        'trigger' => "Cara aktivasi: 'click', 'dblclick', atau tombol khusus 'button'",
        'icon' => 'Ikon kustom opsional yang ditambahkan developer secara mandiri via slot <code>&lt;x-slot:icon&gt;</code> (default tanpa ikon)',
        'showEditIcon' => "Mengatur visibilitas slot <code>&lt;x-slot:icon&gt;</code> kustom: true, 'hover', atau false",
        'block' => 'Membuat trigger dan editor selebar penuh container',
        'wrapperClass' => 'Class CSS tambahan yang digabung ke elemen pembungkus terluar',
        'actions' => 'Tampilkan tombol Check (Simpan) & X (Batal) secara eksplisit (opsional; default false memakai Enter/Esc/blur)',
        'actionLayout' => "Tata letak tombol saat actions=true: 'auto', 'inline', atau 'below'",
        'editLabel' => 'Teks fallback tombol saat <code>trigger="button"</code> dan tidak ada slot <code>&lt;x-slot:icon&gt;</code>',
        'saveLabel' => 'Tooltip / aria-label khusus untuk tombol simpan Check',
        'cancelLabel' => 'Tooltip / aria-label khusus untuk tombol batal X',
        'saveOnBlur' => "Otomatis simpan saat fokus keluar ('auto' menjadi true saat actions=false dan false saat :actions=\"true\")",
        'saveOnChange' => "Langsung menyimpan saat pilihan select/tanggal berubah ('auto' menjadi true saat actions=false pada tipe select/tanggal)",
        'submitOnEnter' => 'Khusus textarea: Enter langsung simpan sementara Shift+Enter membuat baris baru (Ctrl/Cmd+Enter selalu simpan)',
        'autoResize' => 'Otomatis menyesuaikan tinggi textarea saat mengetik',
        'rows' => 'Jumlah baris awal untuk editor textarea bawaan',
        'disabled_group' => 'Nonaktifkan edit total (disabled), kunci baca saja (readonly), atau validasi HTML5 required',
        'error_group' => 'Pesan error manual serta penentu key error validasi Laravel / Livewire (errorName)',
        'savedToast' => 'Toast opsional di sisi klien saat tersimpan (untuk Livewire/lokal; untuk REST API pakai <code>&lt;vibe:form on-success="..."&gt;</code>)',
        'url' => 'Shorthand opsional endpoint PATCH/AJAX untuk sel tunggal (juga mewarisi konfigurasi global $vibe.configureApi; gunakan &lt;vibe:form&gt; untuk HTTP lanjutan / multi-field)',
        'method' => 'Metode HTTP saat memakai shorthand url (default PATCH)',
        'wireSave' => 'Nama method Livewire yang dipanggil dengan (...wireParams, newValue)',
        'wireParams' => 'Parameter posisi sebelum newValue saat memanggil method Livewire wireSave',
    ],

    'slots_items' => [
        'display' => 'Markup Blade kustom untuk mode baca di dalam pemicu (mis. <code>&lt;vibe:badge&gt;</code>, <code>&lt;vibe:avatar&gt;</code>, format harga).',
        'editor' => 'Komponen input kustom yang disimpan di dalam <code>&lt;template&gt;</code> inert dan dimount lazy saat diedit (mis. <code>&lt;vibe:select&gt;</code>, <code>&lt;vibe:date-time&gt;</code>, <code>&lt;vibe:input.currency&gt;</code>).',
        'icon' => 'Ikon opsional yang disediakan secara mandiri oleh developer pada pemicu (atau di dalam tombol saat <code>trigger="button"</code>); tidak ada ikon bawaan secara default.',
        'prefix' => 'Ikon atau teks awalan sebelum nilai tampilan pada mode baca.',
        'suffix' => 'Badge, satuan, atau teks akhiran setelah nilai tampilan pada mode baca.',
    ],

    'events_items' => [
        'edit' => 'Dipancarkan saat komponen masuk ke mode edit.',
        'save' => 'Event yang dapat dibatalkan tepat sebelum menyimpan; panggil event.preventDefault() untuk membatalkan.',
        'saved' => 'Dipancarkan setelah penyimpanan berhasil (juga memancarkan alias legacy editable-saved).',
        'cancel' => 'Dipancarkan saat pengguna menekan Esc atau mengklik Batal.',
        'error' => 'Dipancarkan saat validasi atau request gagal (juga memancarkan alias legacy editable-error).',
    ],

    'methods_items' => [
        'open' => 'Membuka mode edit secara programatis pada elemen host (menutup sesi lain yang sedang aktif).',
        'save' => 'Memvalidasi dan menyimpan sesi edit aktif atau sesi target.',
        'cancel' => 'Keluar dari mode edit dan mengembalikan tampilan awal.',
        'getActiveSession' => 'Mengembalikan objek sesi edit yang sedang aktif atau null.',
        'syncWireModels' => 'Menyinkronkan ulang nilai host wire:model idle setelah pembaruan DOM Livewire.',
        'destroy' => 'Membersihkan sesi aktif bila ada (berguna saat teardown navigasi SPA).',
    ],
];
