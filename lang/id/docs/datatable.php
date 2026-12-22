<?php

return [
    'title' => 'DataTable',
    'badge' => 'Komponen',
    'group' => 'Data & Navigasi',
    'description' => 'Tabel data server-side berperforma tinggi bertenaga Rappasoft yang didesain ulang sepenuhnya menggunakan token tema Vibe UI. Dilengkapi pencarian debounced, sorting multi-kolom, seleksi visibilitas kolom, aksi massal (bulk actions), filter per-kolom, baris footer agregasi, mode bergaris (bordered) & zebra/striped, serta navigasi paginasi elegan.',

    'common' => [
        'preview_component' => 'Komponen Preview',
        'livewire_component' => 'Komponen Livewire',
        'home' => 'Beranda',
        'docs' => 'Dokumentasi',
    ],

    'hero_preview' => [
        'title' => 'Pratinjau Unggulan DataTable',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Publikasikan `<vibe:datatable>`, `VibeDataTableComponent`, `EditableColumn`, serta tampilan tema Rappasoft melalui Artisan CLI.',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Cara Penggunaan',
        'desc' => 'Render subclass `VibeDataTableComponent` mana saja melalui tag `<vibe:datatable :component="..." />`.',
        'blade_title' => 'DataTable Dasar',
    ],

    'code' => [
        'blade_call_1' => 'Cara 1: Menggunakan Tag Helper Vibe UI (Direkomendasikan)',
        'blade_call_2' => 'Atau menggunakan alias Livewire kebab-case',
        'blade_call_3' => 'Cara 2: Menggunakan Tag Livewire Asli',
        'blade_call_4' => 'Cara 3: Menggunakan Direktif Blade Klasik',
        'prop_forwarding_1' => 'Forwarding parameter id dan status ke komponen Livewire',
        'prop_forwarding_2' => 'Menambahkan class styling wrapper kustom',
        'bordered_1' => 'Cara 1: Menggunakan Class Utility (Sangat Praktis & Bersih)',
        'bordered_2' => 'Cara 2: Menggunakan Atribut Boolean "bordered"',
        'bordered_3' => 'Cara 3: Menggunakan Komponen dengan Konfigurasi PHP Class',
        'comment_bordered_enabled' => 'Mengaktifkan border penuh pada setiap baris & kolom',
        'striped_1' => 'Cara 1: Menggunakan Atribut variant ("zebra" atau "striped")',
        'striped_2' => 'Cara 2: Menggunakan Atribut Boolean atau Class Utility',
        'striped_3' => 'Cara 3: Menggabungkan Striped + Bordered Sekaligus',
        'striped_4' => 'Cara 4: Menggunakan Komponen dengan Konfigurasi PHP Class',
        'comment_striped_enabled' => 'Mengaktifkan pewarnaan baris selang-seling (zebra / striped)',
        'comment_default_sort' => 'Urutan bawaan',
        'comment_export_csv' => 'Ekspor data terpilih ke file CSV',
        'comment_delete_selected' => 'Hapus data terpilih',
        'comment_clear_selected' => 'Bersihkan pilihan setelah aksi selesai',
        'comment_secondary_header' => 'Mengaktifkan baris header sekunder untuk pencarian per kolom',
        'comment_footer_status' => 'Mengaktifkan baris footer tabel',
        'comment_header_as_footer' => 'Menampilkan baris judul kolom juga sebagai footer di bagian bawah tabel',
        'comment_large_dataset' => 'Menetapkan pilihan data per halaman hingga 250 baris dengan default 50 baris',
        'placeholder_id' => 'ID...',
        'placeholder_name' => 'Cari nama...',
        'placeholder_email' => 'Cari email...',
        'filter_all_domains' => 'Semua Domain',
        'blade_call_lazy' => 'Cara 1: Menggunakan Tag Helper dengan Atribut Boolean "lazy"',
        'blade_call_binding' => 'Cara 2: Menggunakan Dynamic Boolean Binding (:lazy)',
        'blade_call_native_lazy' => 'Cara 3: Menggunakan Tag Asli Livewire dengan Atribut lazy',
        'comment_placeholder' => 'Tampilan placeholder loading kustom sebelum tabel masuk ke viewport',
        'comment_custom_bulk_actions_view' => 'Kustomisasi tampilan tombol aksi massal (opsional)',
        'loading_text' => 'Memuat data tabel...',
    ],

    'how_to_call' => [
        'title' => 'Cara Memanggil DataTable',
        'desc' => 'Komponen DataTable di Vibe UI berbasis Livewire, sehingga Anda memiliki berbagai cara fleksibel untuk memanggil dan merendernya di dalam file Blade view aplikasi Anda:',
        'vibe_tag' => [
            'title' => 'Menggunakan Tag Helper <vibe:datatable>',
            'desc' => 'Cara paling bersih dan direkomendasikan di ekosistem Vibe UI. Menerima nama class FQCN (Fully Qualified Class Name) secara langsung atau string alias Livewire:',
        ],
        'livewire_tag' => [
            'title' => 'Menggunakan Tag Asli <livewire:...>',
            'desc' => 'Jika Anda lebih menyukai sintaks tag bawaan Livewire, Anda tetap dapat memanggilnya langsung menggunakan nama alias kebab-case komponen:',
        ],
        'blade_directive' => [
            'title' => 'Menggunakan Direktif @livewire',
            'desc' => 'Sintaks klasik Blade helper `@livewire(...)` juga didukung penuh untuk memanggil class maupun alias:',
        ],
        'prop_forwarding' => [
            'title' => 'Meneruskan Properti & Parameter (Prop Forwarding)',
            'desc' => 'Semua atribut tambahan yang Anda sematkan pada tag `<vibe:datatable>` akan otomatis diteruskan (forwarded) ke komponen Livewire di dalamnya:',
        ],
    ],

    'basic_usage' => [
        'title' => 'Basic Usage',
        'desc' => 'Contoh implementasi dasar DataTable dengan mewarisi `VibeDataTableComponent`. Mendukung pengurutan kolom klik header dan pencarian debounced live secara otomatis.',
        'preview_title' => 'Preview: Basic DataTable',
        'livewire_title' => 'Komponen Livewire',
        'livewire_desc' => 'Kode PHP class lengkap menggunakan `parent::configure()` dan pendefinisian query model via `builder()`.',
    ],

    'bordered' => [
        'title' => 'Bordered Table',
        'desc' => 'Menampilkan garis batas pembatas (borders) vertikal dan horizontal pada setiap sel header (`<th>`) dan data (`<td>`). Dapat diaktifkan secara instan dengan `class="border"` atau atribut `bordered` pada tag Blade, maupun `$this->setBorderedEnabled()` di PHP class.',
        'preview_title' => 'Preview: Bordered DataTable',
        'livewire_title' => 'Komponen Livewire',
        'livewire_desc' => 'Kode PHP class lengkap menggunakan method `setBorderedEnabled()` atau `setBorderedStatus(true)` di dalam `configure()`.',
    ],

    'striped' => [
        'title' => 'Zebra / Striped Table',
        'desc' => 'Memberikan warna latar selang-seling pada setiap baris genap (`<tbody>` `tr:nth-child(even)`) agar tabel berkolom lebar lebih mudah dibaca sambil tetap menjaga highlight hover dan seleksi baris. Aktifkan via <code class="font-mono text-xs">variant="zebra"</code> / <code class="font-mono text-xs">variant="striped"</code>, atribut boolean `striped` / `zebra`, `class="striped"`, atau via `$this->setVariant(\'zebra\')`, `$this->setStripedEnabled()`, maupun `$this->setZebraEnabled()`. Bisa digabungkan dengan `bordered`.',
        'preview_title' => 'Preview: Zebra / Striped DataTable',
        'livewire_title' => 'Komponen Livewire',
        'livewire_desc' => 'Kode PHP class lengkap menggunakan `setVariant(\'zebra\')` (`setStripedEnabled()` / `setZebraEnabled()`) di dalam `configure()`.',
    ],

    'columns' => [
        'title' => 'Kustomisasi Kolom & Tombol Aksi',
        'desc' => 'Menampilkan data terformat (seperti badge avatar atau tanggal) dan tombol aksi (Edit, Hapus) pada setiap baris data menggunakan method `format()` dan `html()`.',
        'preview_title' => 'Preview: Kolom Kustom & Tombol Aksi',
        'livewire_title' => 'Komponen Livewire',
        'livewire_desc' => 'Kode PHP class lengkap dengan kolom badge kustom dan tombol aksi baris menggunakan `<vibe:button>`.',
    ],

    'editable_columns' => [
        'title' => 'Kolom Editable Inline (EditableColumn)',
        'desc' => 'Ubah sel DataTable langsung menjadi input, dropdown select, atau pemilih tanggal interaktif sekali klik menggunakan <code class="font-mono text-xs">EditableColumn::make()</code> (atau `$this->editableColumn()`). Template editor dibagikan sekali per kolom agar tabel tetap ringan. Lihat referensi lengkap di <a href=":editable_url" class="text-primary underline underline-offset-2 font-medium">Dokumentasi Editable</a>.',
        'preview_title' => 'Preview: DataTable Editable Inline',
        'livewire_title' => 'Komponen Livewire',
        'livewire_desc' => 'Kode lengkap `DemoEditableTable` menggunakan `EditableColumn` untuk teks, email, dan select tanpa tombol check/close yang terhubung ke `updateCell()`. Gunakan `->native()` jika ingin kontrol HTML native minimal.',
    ],

    'collapse_always' => [
        'title' => 'Baris Detail Kolapsibel (collapseAlways)',
        'desc' => 'Jaga tabel utama tetap ringkas di seluruh ukuran layar dengan melipat kolom sekunder (`Username`, `Phone`, `Verification`, `Joined At`) ke panel detail baris menggunakan `->collapseAlways()`. Klik tombol chevron di sebelah kiri baris untuk membuka rinciannya.',
        'preview_title' => 'Preview: Baris Detail Kolapsibel (collapseAlways)',
        'livewire_desc' => 'Kode lengkap `DemoCollapseAlwaysTable` yang menampilkan 4 kolom utama dan memindahkan field sekunder ke drawer detail bertema Vibe di seluruh viewport.',
    ],

    'context_menu' => [
        'title' => 'Context Menu Baris (Klik Kanan)',
        'desc' => 'Pasang satu instance `<vibe:context.menu>` bersama untuk seluruh baris DataTable langsung dari `VibeDataTableComponent`. Aktifkan via `$this->setContextMenuEnabled()` (atau `$this->contextMenu = true`), kirim payload baris lewat `contextData($row)`, dan susun item menu di `contextMenu()`. Lihat detail di <a href=":context_url" class="text-primary underline underline-offset-2 font-medium">Dokumentasi Context Menu</a>.',
        'preview_title' => 'Preview: Klik Kanan pada Baris Tabel',
        'livewire_title' => 'Komponen Livewire',
        'livewire_desc' => 'Kode lengkap `DemoContextMenuTable` yang mendefinisikan `contextData($row)` dan `contextMenu()` untuk aksi klik kanan termasuk konfirmasi hapus.',
    ],

    'bulk_actions' => [
        'title' => 'Aksi Massal (Bulk Actions)',
        'desc' => 'Memungkinkan pengguna memilih beberapa atau seluruh baris data menggunakan checkbox—maupun menahan **Shift + Click** (1 baris) atau **Shift + Drag** (banyak baris)—lalu mengeksekusi aksi massal seperti ekspor CSV atau hapus data serentak. Secara bawaan aksi massal otomatis ditampilkan sebagai **Button Group** yang rapi.',
        'preview_title' => 'Preview: Aksi Massal (Bulk Actions)',
        'livewire_title' => 'Komponen Livewire',
        'livewire_desc' => 'Kode PHP class lengkap dengan pendefinisian `setBulkActions()` dan method handler aksi massal.',
        'custom_title' => 'Kustomisasi Tampilan Aksi Massal (bulkActionsView)',
        'custom_desc' => 'Secara bawaan, Vibe UI merender aksi massal sebagai Button Group dengan `<vibe:button.group>` dan tombol `<vibe:button.delete>` untuk aksi penghapusan. Override method `bulkActionsView(): ?string` pada class DataTable Anda (serupa `contextMenu()` atau `placeholder()`) jika ingin tata letak kustom.',
    ],

    'column_search' => [
        'title' => 'Pencarian di Setiap Kolom',
        'desc' => 'Memasang input pencarian langsung di bawah judul masing-masing kolom menggunakan fitur `secondaryHeader`, memungkinkan pengguna memfilter baris berdasarkan kolom ID, nama, atau email secara independen.',
        'preview_title' => 'Preview: Pencarian di Setiap Kolom',
        'livewire_title' => 'Komponen Livewire',
        'livewire_desc' => 'Kode PHP lengkap dengan public properties terikat, pengaktifan `setSecondaryHeaderStatus(true)`, dan query bersyarat `when()`.',
    ],

    'footer_column_search' => [
        'title' => 'Pencarian di Setiap Kolom (Footer)',
        'desc' => 'Menempatkan input pencarian per kolom di bagian bawah tabel (`<tfoot>`) menggunakan fitur `->footer(...)` dan `$this->setFooterStatus(true)`.',
        'preview_title' => 'Preview: Pencarian di Setiap Kolom (Footer)',
        'livewire_title' => 'Komponen Livewire',
        'livewire_desc' => 'Kode PHP lengkap dengan pemanggilan `setFooterStatus(true)` di dalam `configure()` dan closure `->footer(...)` pada definisi setiap kolom.',
    ],

    'filters' => [
        'title' => 'Filter Popover Kustom',
        'desc' => 'Menambahkan tombol popover filter di toolbar atas tabel untuk memfilter data dengan dropdown kriteria tertentu (misalnya domain email atau rentang tanggal).',
        'preview_title' => 'Preview: Filter Popover Kustom',
        'livewire_title' => 'Komponen Livewire',
        'livewire_desc' => 'Kode PHP class lengkap dengan method `filters()` menggunakan class `SelectFilter`.',
    ],

    'footer_calc' => [
        'title' => 'Footer Kolom & Kalkulasi Ringkasan',
        'desc' => 'Menampilkan baris kalkulasi ringkasan (summary / aggregate) di bagian bawah tabel (`<tfoot>`), seperti total baris, jumlah nominal, atau statistik lainnya.',
        'preview_title' => 'Preview: Footer Kolom & Kalkulasi Ringkasan',
        'livewire_title' => 'Komponen Livewire',
        'livewire_desc' => 'Kode PHP class lengkap dengan method `setFooterStatus(true)` dan closure callback `footer()` pada kolom.',
    ],

    'header_as_footer' => [
        'title' => 'Header Sebagai Footer (Use Header as Footer)',
        'desc' => 'Menampilkan ulang judul kolom header di bagian paling bawah tabel (`<tfoot>`) dengan styling identik agar mudah dibaca pada tabel data panjang.',
        'preview_title' => 'Preview: Header Sebagai Footer',
        'livewire_title' => 'Komponen Livewire',
        'livewire_desc' => 'Tambahkan `setUseHeaderAsFooterStatus(true)` di dalam method `configure()`.',
    ],

    'performance' => [
        'title' => 'Performa Dataset Besar (Large Dataset)',
        'desc' => 'Mendemonstrasikan kecepatan pemrosesan server-side DataTable pada ribuan data baris dengan opsi 25, 50, 100, hingga 250 data per halaman.',
        'preview_title' => 'Preview: Performa Dataset Besar',
        'livewire_title' => 'Komponen Livewire',
        'livewire_desc' => 'Kode PHP class lengkap dengan opsi per-page besar (`25, 50, 100, 250`), default 50 data per halaman, dan pengurutan multi-kolom.',
    ],

    'lazy_loading' => [
        'title' => 'Lazy Loading (Optimasi Performa)',
        'desc' => 'Gunakan atribut `lazy` pada tag `<vibe:datatable>` untuk menunda pemuatan komponen Livewire dan eksekusi query database sampai tabel terlihat di layar (Intersection Observer).',
        'preview_title' => 'Preview: Lazy Loading DataTable',
        'syntax_title' => 'Sintaks Penggunaan',
        'benefits_title' => 'Keuntungan Utama Lazy Loading',
        'card_1_title' => 'Hemat Query Database',
        'benefit_1' => 'Database tidak akan menjalankan query `COUNT(*)` atau `SELECT` sebelum tabel masuk ke viewport pengguna.',
        'card_2_title' => 'Render First Paint Cepat',
        'benefit_2' => 'Memangkas ukuran awal payload HTML dan mempercepat proses render DOM browser.',
        'card_3_title' => 'Ideal untuk Multi-Tabel',
        'benefit_3' => 'Sangat ideal untuk halaman dashboard analitik, layout bertab, atau halaman yang memuat banyak tabel.',
        'placeholder_title' => 'Kustomisasi Tampilan Placeholder Loading (Opsional)',
        'placeholder_desc' => 'Vibe UI menyediakan skeleton loading table shimmer bawaan di dalam `VibeDataTableComponent` untuk mencegah CLS. Override method `placeholder()` pada class DataTable Anda jika ingin tampilan khusus.',
    ],

    'reorder_resize' => [
        'title' => 'Resize Kolom, Reorder & Kepadatan',
        'desc' => 'Aktifkan perubahan lebar kolom, reorder kolom via drag/keyboard header maupun dropdown Kolom, pengatur kepadatan (`compact | default | relaxed`), dan persistensi lebar di `localStorage` melalui method fluent `VibeDataTableComponent`.',
        'preview_title' => 'Preview: Kolom Resizable, Reorder & Kepadatan',
        'livewire_title' => 'Komponen Livewire',
        'livewire_desc' => 'Rantai `setResizableColumnsEnabled()`, `setColumnReorderEnabled()`, `setDensityToggleEnabled()`, dan `setLayoutStorageKey()` di dalam `configure()`.',
    ],

    'sticky_pinned' => [
        'title' => 'Header Melekat, Scroll Konten, Footer Melekat & Kolom Tersemat',
        'desc' => 'Jaga toolbar pencarian dan paginasi tetap diam di luar sementara guliran vertikal & horizontal terisolasi pada area konten tabel melalui `setStickyHeaderEnabled()`, `setStickyFooterEnabled()`, `setTableMaxHeight()`, serta kolom semat kiri/kanan via `setPinnedColumns()`.',
        'preview_title' => 'Preview: Sticky Header/Footer & Kolom Pin Kiri/Kanan',
        'livewire_title' => 'Komponen Livewire',
        'livewire_desc' => 'Rantai `setStickyHeaderEnabled()`, `setStickyFooterEnabled()`, `setTableMaxHeight(\'320px\')`, dan `setPinnedColumns([\'id\' => \'left\', \'name\' => \'left\', \'created_at\' => \'right\'])` di dalam `configure()`.',
    ],

    'full_spec' => [
        'title' => 'DataTable Full-Spec Enterprise (All-in-One)',
        'desc' => 'Blueprint lengkap siap produksi yang menggabungkan baris zebra, global search debounced, search di setiap kolom (`secondaryHeader`), filter popover toolbar (`email_verified_at` & domain), kolom editable inline, modal Detail & Edit tersimpan ke database, context menu klik kanan pada baris, floating bulk dock (Ekspor CSV nyata, Aktifkan/Nonaktifkan massal, Pilih Semua & Shift+Drag), simulasi hapus aman, column selector dinamis, ringkasan footer, dan lazy loading.',
        'preview_title' => 'Preview: DataTable Full-Spec (All-in-One)',
        'livewire_title' => 'Komponen Livewire (Full-Spec)',
        'livewire_desc' => 'Kode lengkap `DemoFullSpecTable` dan `full-spec-modals.blade.php` menggabungkan `setVariant(\'zebra\')`, `setSecondaryHeaderStatus(true)`, `setFooterStatus(true)`, `setBulkActions()` dengan ekspor CSV & toggle `email_verified_at` nyata, `setContextMenuEnabled()`, modal Detail/Edit via `after-wrapper`, `filters()`, dan `EditableColumn`.',
        'features' => [
            'Varian Zebra',
            'Context Menu (Klik Kanan)',
            'Search Setiap Kolom',
            'Filter Popover (DB)',
            'Kolom Editable Inline',
            'Modal Detail & Edit',
            'Ekspor CSV Nyata',
            'Floating Bulk Dock',
            'Seleksi Shift+Drag',
            'Pilih Semua Halaman',
            'Ringkasan Footer',
            'Safe Delete Demo',
        ],
    ],

    'api_reference' => [
        'title' => 'Referensi API & Konfigurasi',
        'desc' => 'Referensi lengkap metode `VibeDataTableComponent::configure()`, fluent builder `EditableColumn`, serta props dan slot tag `<vibe:datatable>`.',
        'configure_table' => [
            'title' => 'Metode configure() Umum (`VibeDataTableComponent`)',
            'method_col' => 'Metode',
            'desc_col' => 'Penjelasan',
            'methods' => [
                'parent_configure' => 'Wajib dipanggil pertama kali untuk memuat tema dan token styling Vibe UI.',
                'set_primary_key' => 'Menentukan primary key unik model untuk seleksi baris dan identifikasi data.',
                'set_bordered_enabled' => 'Mengaktifkan garis batas pembatas (border) vertikal dan horizontal pada setiap sel tabel.',
                'set_striped_enabled' => 'Mengaktifkan warna baris selang-seling zebra / striped (alias: `setZebraEnabled()`, `setStripedStatus(bool)`). Dapat digabungkan dengan `setBorderedEnabled()`.',
                'set_variant' => 'Menetapkan varian visual tabel (`default`, `striped`, `zebra`, atau `bordered`). Rantai `setBorderedEnabled()->setStripedEnabled()` untuk menggabungkan keduanya.',
                'set_default_sort' => 'Menetapkan kolom dan arah pengurutan bawaan saat pertama kali dimuat.',
                'set_bulk_actions' => 'Mendefinisikan aksi massal checkbox baris (seperti export CSV atau hapus terpilih). Otomatis mengaktifkan seleksi `Shift + Click` & `Shift + Drag`.',
                'set_select_all_enabled' => 'Langsung menandai seluruh baris di semua halaman saat pertama kali tabel dimuat (`$this->selectAll = true`). Biarkan nonaktif secara bawaan agar pengguna memilih melalui Select All.',
                'set_drag_select_disabled' => 'Menonaktifkan seleksi baris `Shift + Click` / `Shift + Drag` mouse meskipun aksi massal sedang aktif.',
                'bulk_actions_view' => 'Meng-override tampilan bawaan Button Group aksi massal dengan template HTML/Blade kustom.',
                'set_context_menu_enabled' => 'Mengaktifkan context menu klik kanan pada baris (`<vibe:context.menu>`) lewat `contextData($row)` dan `contextMenu()`.',
                'set_context_menu_width' => 'Mengatur lebar dropdown context menu baris (misal `48` atau `56`).',
                'set_secondary_header_status' => 'Mengaktifkan baris header sekunder tepat di bawah judul kolom untuk input pencarian per kolom.',
                'set_footer_status' => 'Mengaktifkan baris footer di bagian bawah tabel untuk agregasi / total baris.',
                'set_use_header_as_footer_status' => 'Menjadikan dan menampilkan baris judul header kolom juga sebagai footer di bagian bawah tabel.',
                'set_search_debounce' => 'Mengatur jeda waktu (dalam milidetik) penundaan query pencarian live agar hemat server.',
                'set_per_page_accepted' => 'Daftar opsi jumlah data per halaman yang tersedia pada dropdown paginasi.',
                'set_column_select_status' => 'Mengaktifkan tombol selector untuk menyembunyikan atau menampilkan kolom secara dinamis.',
                'set_collapsing_columns_enabled' => 'Mengaktifkan bagian detail baris kolapsibel secara eksplisit untuk kolom `collapseAlways()`, `collapseOnTablet()`, dan `collapseOnMobile()` (aktif secara bawaan).',
                'set_resizable_columns_enabled' => 'Mengaktifkan resize lebar kolom berbasis `<colgroup>` dengan pointer capture, keyboard, dan reset klik ganda.',
                'set_column_reorder_enabled' => 'Mengaktifkan reorder kolom via drag/keyboard header serta tombol Naik/Turun/Reset di dropdown Kolom.',
                'set_density_toggle_enabled' => 'Menampilkan tombol pengatur Kepadatan (`compact | default | relaxed`) di toolbar DataTable.',
                'set_density' => 'Menetapkan kepadatan baris awal (`compact`, `default`, atau `relaxed`).',
                'set_layout_storage_key' => 'Menyimpan lebar kolom hasil resize di `localStorage` dengan kunci `<key>:widths` melewati reload dan morph Livewire.',
                'set_sticky_header_enabled' => 'Menempelkan `<thead>` di tepi atas area gulir DataTable sementara toolbar dan paginasi tetap diam di luar.',
                'set_sticky_footer_enabled' => 'Menempelkan baris ringkasan `<tfoot>` di tepi bawah kontainer gulir tabel.',
                'set_table_max_height' => 'Membatasi tinggi kontainer gulir `--vibe-table-max-height` agar hanya isi baris tabel yang menggulir (`overflow: auto`).',
                'set_pinned_columns' => 'Menyematkan slug/field kolom ke tepi `left` atau `right` saat digulir horizontal (otomatis menyematkan kolom checkbox bulk di kiri bila ada pin kiri).',
                'set_empty_message' => 'Mengatur judul pesan kosong pada baris `<vibe:empty>` DataTable saat tidak ada data yang cocok.',
                'set_empty_description' => 'Menimpa teks deskripsi penjelas pada baris fallback `<vibe:empty>` DataTable.',
                'set_empty_icon' => 'Memilih preset ikon (`search`, `inbox`, `database`, `users`, `file`, dll.) untuk baris `<vibe:empty>` DataTable.',
                'editable_column' => 'Helper praktis di `VibeDataTableComponent` untuk membuat instance kolom `EditableColumn`.',
            ],
        ],
        'collapse_table' => [
            'title' => 'Metode Kolom Kolapsibel (`Column`)',
            'method_col' => 'Metode',
            'desc_col' => 'Penjelasan',
            'methods' => [
                'collapse_always' => 'Selalu menyembunyikan kolom dari baris utama tabel di semua ukuran layar dan memindahkan nilainya ke panel detail yang dapat dibuka per baris.',
                'collapse_on_tablet' => 'Melipat kolom ke panel detail baris pada ukuran layar di bawah desktop (`< lg`).',
                'collapse_on_mobile' => 'Melipat kolom ke panel detail baris khusus pada viewport seluler (`< md`).',
            ],
        ],
        'editable_table' => [
            'title' => 'Metode Fluent EditableColumn (`EditableColumn`)',
            'method_col' => 'Metode',
            'desc_col' => 'Penjelasan',
            'methods' => [
                'make' => 'Membuat kolom editable inline yang terikat ke field model (atau kolom virtual bila `$from` dikosongkan).',
                'type' => 'Menentukan tipe editor bawaan (`text`, `email`, `date`, `datetime`, `time`, `textarea`, `select`).',
                'select' => 'Mengubah sel menjadi editor `<vibe:select>` inline menggunakan opsi array atau `Closure`.',
                'native' => 'Merender kontrol `<select>` / `<input>` native browser alih-alih template widget Vibe penuh untuk tabel ratusan baris.',
                'wire_save' => 'Menentukan method Livewire (bawaan `updateCell`) yang dipanggil saat blur/change dengan `($id, $field, $value)`.',
                'wire_params' => 'Menyesuaikan daftar argumen posisi yang dikirim sebelum nilai baru saat memanggil `wireSave`.',
                'url' => 'Memasang URL shorthand REST (`PATCH` secara default) untuk menyimpan edit via AJAX tanpa Livewire.',
                'value_using' => 'Mengkustomisasi resolusi nilai mentah awal editor untuk setiap baris model.',
                'display_using' => 'Memformat teks tampilan mode baca pemicu secara terpisah dari nilai mentah editor.',
            ],
        ],
        'props_table' => [
            'title' => 'Props Komponen (`<vibe:datatable>`)',
            'props' => [
                'component' => 'Nama class FQCN Livewire (misal `App\\Livewire\\DemoBasicTable::class`) atau alias kebab-case Livewire.',
                'variant' => 'Varian visual tabel: `default`, `striped`, `zebra`, atau `bordered`.',
                'bordered' => 'Mengaktifkan garis batas penuh di sekeliling setiap sel `<th>` dan `<td>` langsung dari Blade.',
                'striped' => 'Mengaktifkan pewarnaan baris selang-seling striped langsung dari Blade.',
                'zebra' => 'Alias dari `striped` untuk mengaktifkan pewarnaan baris selang-seling zebra langsung dari Blade.',
                'lazy' => 'Mengaktifkan pemuatan lazy berbasis Intersection Observer ketika komponen masuk ke viewport.',
            ],
        ],
        'slots_table' => [
            'title' => 'Slots (`<vibe:datatable>`)',
            'items' => [
                'default' => 'Konten slot opsional saat `<vibe:datatable>` dipakai sebagai pembungkus layout tabel kustom tanpa `:component`. Atribut HTML tambahan diteruskan otomatis.',
            ],
        ],
    ],
];
