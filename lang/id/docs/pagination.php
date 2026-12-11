<?php

return [
    'title' => 'Pagination',
    'badge' => 'Komponen',
    'group' => 'Navigasi & Data',
    'description' => 'Komponen paginasi Tailwind + Livewire aksesibel dengan ringkasan hasil terlokalisasi, pintasan keyboard (`Alt+Left` / `Alt+Right`), dukungan RTL, serta gulir halus `scrollTo`.',

    'hero_preview' => [
        'title' => 'Pratinjau Paginasi Interaktif',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Tersedia bawaan di Vibe UI; publikasikan tampilan paginasi kapan saja untuk menyesuaikan ukuran tombol atau terjemahan:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Penggunaan',
        'desc' => 'Berikan `' . "vibe.pagination.index" . '` ke `$items->links()` di dalam Livewire atau render `<vibe:pagination>` langsung bersama `$paginator` dan `$elements`.',
        'blade_title' => 'resources/views/livewire/users-table.blade.php',
    ],

    'scroll_to' => [
        'title' => 'Target Gulir (`scrollTo`) & Navigasi Keyboard',
        'desc' => 'Kendalikan perilaku gulir otomatis saat berganti halaman (`scrollTo="body"` secara default, `:scrollTo="false"` untuk menonaktifkan) serta dukungan `vibe:shortcut:prev-page` dan `next-page`.',
        'preview_title' => 'Konfigurasi Scroll Target & Lokalisasi',
        'live_title' => 'Simulasi Jendela Paginasi (125 Total Data)',
        'note' => 'Catatan: Livewire memanggil `wire:click="gotoPage(...)"` / `nextPage` / `previousPage`, sementara link query string standar mendukung navigasi halaman HTTP reguler.',
    ],

    'localization' => [
        'title' => 'Lokalisasi Bawaan (`vibe/pagination`)',
        'desc' => 'Seluruh label pembaca layar dan ringkasan angka (`Menampilkan 1 sampai 15 dari 125 hasil`) otomatis diambil dari `lang/{locale}/vibe/pagination.php`.',
        'code_title' => 'lang/id/vibe/pagination.php',
    ],

    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Daftar lengkap prop terverifikasi dari `resources/views/vibe/pagination/index.blade.php`.',
        'main_title' => 'Props <vibe:pagination>',
        'main_props' => [
            ['paginator', 'LengthAwarePaginator | Paginator', 'wajib', 'Instance paginator Laravel penyedia `hasPages()`, metadata rentang item, dan `currentPage()`.'],
            ['elements', 'array', 'data links() Laravel', 'Array jendela halaman yang otomatis diberikan oleh `$items->links(\'vibe.pagination.index\')`.'],
            ['scrollTo', 'string | false', "'body'", 'Selektor CSS target `.closest()` / `document.querySelector()` lalu `.scrollIntoView()`, atau `false` untuk menonaktifkan gulir.'],
            ['class', 'string | null', 'null', 'Class Tailwind tambahan pada pembungkus `.vibe-pagination`.'],
        ],
    ],
];
