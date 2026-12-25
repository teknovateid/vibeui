<?php

return [
    'title' => 'Tooltip',
    'badge' => 'Overlay',
    'group' => 'Overlay',
    'description' => 'Petunjuk hover dan fokus ringan berbasis API native `popover="hint"` (dengan fallback otomatis), auto-flip viewport, panah arah opsional, mode klik `toggletip`, serta atribut tanpa wrapper `vibe:tooltip`.',

    'hero_preview' => [
        'title' => 'Pratinjau Tooltip',
        'save_btn' => 'Simpan perubahan',
        'save_tip' => 'Simpan perubahan ke workspace Anda (Ctrl+S)',
        'info_label' => 'Info batas rate API',
        'info_tip' => 'Permintaan dibatasi hingga 120 per menit per token. Tingkatkan paket untuk kuota lebih besar.',
        'surface_btn' => 'Varian surface',
        'surface_tip' => 'Menyesuaikan permukaan kartu popover dengan border halus.',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Publikasikan komponen Blade ke dalam aplikasi Anda melalui Artisan. Runtime global `tooltip.js` sudah tergabung di `resources/js/vibe/app.js`.',
        'cli_title' => 'Artisan CLI',
    ],

    'usage' => [
        'title' => 'Penggunaan',
        'desc' => 'Bungkus elemen pemicu interaktif di dalam `<vibe:tooltip>` dengan prop `text`. Nilai bawaan memakai `position="top"`, `variant="default"`, `delay="180"`, `offset="6"`, dan `arrow="true"`.',
        'blade_title' => 'Tooltip Dasar',
        'trigger' => 'Arahkan atau fokuskan',
        'text' => 'Penjelasan singkat tanpa meninggalkan konteks.',
    ],

    'positions' => [
        'title' => 'Posisi',
        'desc' => 'Mendukung 4 arah posisi (`top`, `bottom`, `left`, `right`). Tooltip otomatis melakukan flip ke sisi berlawanan saat mendekati tepi viewport dan menjaga panah tetap menunjuk ke tengah trigger.',
        'preview_title' => 'Arah Posisi',
        'top' => 'Atas',
        'bottom' => 'Bawah',
        'left' => 'Kiri',
        'right' => 'Kanan',
        'tip_top' => 'Muncul di atas trigger',
        'tip_bottom' => 'Muncul di bawah trigger',
        'tip_left' => 'Muncul di kiri trigger',
        'tip_right' => 'Muncul di kanan trigger',
    ],

    'variants' => [
        'title' => 'Varian & Panah',
        'desc' => 'Pilih antara `default` kontras tinggi (`bg-foreground text-background`) atau `surface` berbingkai (`bg-popover`). Atur `:arrow="false"` untuk menyembunyikan panah.',
        'preview_title' => 'Varian Gaya',
        'default_btn' => 'Default',
        'surface_btn' => 'Surface',
        'no_arrow_btn' => 'Tanpa panah',
        'default_tip' => 'Tooltip default kontras tinggi',
        'surface_tip' => 'Tooltip varian surface berbingkai',
        'no_arrow_tip' => 'Tooltip bersih tanpa panah',
    ],

    'toggletip' => [
        'title' => 'Toggletip & Konten Kaya',
        'desc' => 'Aktifkan `toggletip` pada tombol bantuan (`?` atau `i`) agar informasi tambahan dapat dibuka lewat klik, tap, atau `Enter` dengan sinkronisasi `aria-expanded` otomatis. Gunakan slot `content` untuk markup kustom.',
        'preview_title' => 'Tombol Bantuan Toggletip',
        'label' => 'Secret penandatanganan webhook',
        'aria' => 'Pelajari cara kerja tanda tangan webhook',
        'heading' => 'Verifikasi tanda tangan',
        'body' => 'Setiap permintaan webhook menyertakan header HMAC-SHA256 `X-Vibe-Signature` yang dihitung dengan secret ini.',
    ],

    'attribute_mode' => [
        'title' => 'Mode Atribut (`vibe:tooltip`)',
        'desc' => 'Untuk tombol ikon atau toolbar padat, pasang `vibe:tooltip="..."` langsung sebagai pengganti atribut native `title="..."` agar tidak menambah elemen wrapper dan mencegah tooltip ganda dari browser. Selalu pertahankan `aria-label` pada kontrol khusus ikon.',
        'preview_title' => 'Mode Atribut Tanpa Wrapper',
        'copy_label' => 'Salin token',
        'delete_label' => 'Hapus item',
        'code_title' => 'Mengganti Atribut Native title',
    ],

    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Spesifikasi lengkap untuk prop `<vibe:tooltip>`, slot, dan atribut HTML `vibe:tooltip`.',
        'main_title' => 'Prop Tooltip (`<vibe:tooltip>`)',
        'main_props' => [
            ['id', 'string | null', 'auto', 'ID unik untuk panel rich/toggletip (`uniqid(\'tooltip-\')`).'],
            ['text', 'string | null', 'null', 'Pesan tooltip teks biasa (alternatif slot `content`).'],
            ['position', "'top' | 'bottom' | 'left' | 'right'", "'top'", 'Arah posisi pilihan; otomatis flip saat mendekati tepi viewport.'],
            ['variant', "'default' | 'surface'", "'default'", 'Gaya visual: `default` kontras tinggi atau `surface` berbingkai.'],
            ['delay', 'int', '180', 'Jeda tampil dalam milidetik saat hover atau fokus.'],
            ['offset', 'int', '6', 'Jarak piksel antara trigger dan panel tooltip.'],
            ['arrow', 'bool', 'true', 'Menampilkan panah arah yang menunjuk ke tengah trigger.'],
            ['toggletip', 'bool', 'false', 'Mengaktifkan toggle klik/tap/`Enter` untuk tombol `?` / `i` dengan `aria-expanded`.'],
            ['disabled', 'bool', 'false', 'Menonaktifkan tooltip tanpa menyembunyikan trigger.'],
        ],
        'slots_title' => 'Slot',
        'slots' => [
            ['default', 'Elemen pemicu interaktif (`<button>`, `<a>`, atau teks inline yang otomatis dibungkus `tabindex="0"`).'],
            ['content', 'Konten tooltip kustom opsional di dalam panel hint melayang (mengaktifkan mode rich/toggletip).'],
        ],
        'attrs_title' => 'Atribut HTML (Mode Tanpa Wrapper)',
        'attrs_headers' => ['Atribut', 'Contoh', 'Deskripsi'],
        'attrs' => [
            ['vibe:tooltip', 'vibe:tooltip="Salin"', 'Menampilkan floating hint singleton saat hover/fokus tanpa wrapper tambahan.'],
            ['vibe:tooltip:position', 'vibe:tooltip:position="bottom"', 'Mengatur arah posisi (`top`, `bottom`, `left`, `right`).'],
            ['vibe:tooltip:variant', 'vibe:tooltip:variant="surface"', 'Mengganti gaya antara `default` dan `surface`.'],
            ['vibe:tooltip:delay', 'vibe:tooltip:delay="0"', 'Mengatur jeda buka dalam milidetik.'],
            ['vibe:tooltip:offset', 'vibe:tooltip:offset="8"', 'Mengatur jarak piksel dari elemen trigger.'],
            ['vibe:tooltip:arrow', 'vibe:tooltip:arrow="false"', 'Menyembunyikan panah saat bernilai `"false"`.'],
        ],
    ],
];
