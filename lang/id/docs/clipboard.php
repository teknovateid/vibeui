<?php

return [
    'title' => 'Clipboard',
    'badge' => 'Komponen',
    'group' => 'Komponen UI',
    'description' => 'Pemicu salin ke papan klip yang aksesibel lewat Invoker Commands (`command="--copy"` + `commandfor`), mode kotak `field` & `code`, penyamaran nilai rahasia `masked`, bubble status, serta integrasi Vibe Toast.',

    'hero_preview' => [
        'title' => 'Pratinjau Clipboard',
        'label' => 'Perintah Publish',
    ],

    'installation' => [
        'title' => 'Instalasi',
        'desc' => 'Sudah tersedia otomatis di Vibe UI; publikasikan template Clipboard kapan saja untuk penyesuaian kustom:',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Cara Penggunaan',
        'desc' => 'Teruskan teks melalui `value` atau arahkan ke ID elemen DOM lewat `target`. Default menggunakan `variant="outline"` dan `size="md"`.',
        'blade_title' => 'resources/views/example.blade.php',
    ],

    'basic_usage' => [
        'title' => 'Pemicu Mandiri',
        'desc' => 'Render `<vibe:clipboard>` sebagai tombol ikon ringkas (`aria-label`) maupun tombol berlabel penuh.',
        'preview_title' => 'Tombol Salin Ikon & Berlabel',
        'copy_token' => 'Salin Token',
        'copy_url' => 'Salin URL',
    ],

    'target' => [
        'title' => 'Menyalin dari Elemen Target (Invoker Commands)',
        'desc' => 'Arahkan `target` ke ID elemen DOM mana saja. Menggunakan HTML Invoker Commands native (`command="--copy"` + `commandfor`) dengan cadangan klik otomatis.',
        'preview_title' => 'Salin Teks & Input Read-Only via ID',
        'target_label' => 'Salin Endpoint Webhook',
        'command_note' => 'Perintah komponen:',
    ],

    'field_code' => [
        'title' => 'Varian Field & Code Box',
        'desc' => 'Gunakan `variant="field"` (alias `input`) untuk tautan atau kunci API (tambahkan `masked` agar tersamar sampai diintip) serta `variant="code"` (alias `box`) untuk perintah terminal.',
        'preview_title' => 'Field Read-Only, Secret Masked & Kotak Kode',
        'api_label' => 'Production Secret Key',
        'api_desc' => 'Jaga kerahasiaan token ini. Menyalin tetap mengirim nilai teks aslinya.',
        'share_label' => 'Tautan Berbagi Publik',
    ],

    'sizes_bubbles' => [
        'title' => 'Ukuran, Bubble & Toast',
        'desc' => 'Tersedia dalam ukuran `xs` (28px) sampai `xl` (44px), penempatan bubble (`top`, `bottom`, `left`, `right`, `false`), serta opsi notifikasi `toast`.',
        'preview_title' => 'Skala Ukuran, Bubble & Toast',
        'with_toast' => 'Salin dengan Toast',
        'bubble_right' => 'Bubble Kanan',
    ],

    'hover_block' => [
        'title' => 'Blok Salin Berulang (.vibe-copyable)',
        'desc' => 'Bungkus kartu token atau blok kode berulang dalam `.vibe-copyable` agar pemicu muncul halus saat hover/fokus keyboard dan tetap aktif di layar sentuh.',
        'preview_title' => 'Blok Salin Hover & Fokus Keyboard',
    ],

    'bank_account' => [
        'title' => 'Nomor Rekening Berukuran Besar',
        'desc' => 'Padukan tipografi nomor rekening yang besar dan `tabular-nums` (diberi spasi agar mudah dibaca) dengan `value` angka mentah agar mudah ditempel ke aplikasi perbankan.',
        'preview_title' => 'Kartu Transfer Bank / Virtual Account',
        'bank_label' => 'Bank Mandiri · Virtual Account',
        'holder_name' => 'PT Teknovate Digital Indonesia',
        'badge' => 'Verifikasi Otomatis',
        'copy_btn' => 'Salin',
        'copied_btn' => 'Disalin',
        'toast_copied' => 'Nomor rekening berhasil disalin.',
    ],

    'api' => [
        'title' => 'Referensi API',
        'desc' => 'Daftar prop dan helper JS yang diverifikasi dari `resources/views/vibe/clipboard/index.blade.php` dan `resources/js/vibe/core.js`. Panggil `window.VibeClipboard.copy(text, opts)` atau `$vibe.copy(text)` secara terprogram.',
        'main_title' => '<vibe:clipboard> Props',
        'events_title' => 'Helper JS Terprogram',
        'events_headers' => ['Helper', 'Argumen', 'Deskripsi'],
        'main_props' => [
            ['value', 'string | null', 'null', 'String teks statis/dinamis yang disalin langsung saat diklik.'],
            ['target', 'string | null', 'null', 'ID elemen DOM target yang disalin lewat `commandfor` / fallback Invoker.'],
            ['variant', "'outline' | 'ghost' | 'primary' | 'secondary' | 'surface' | 'default' | 'field' | 'input' | 'code' | 'box'", "'outline'", 'Varian tombol atau mode kotak read-only (`input` -> `field`, `box` -> `code`).'],
            ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl' | 'icon-xs' | 'icon-sm' | 'icon-md' | 'icon-lg' | 'icon-xl'", "'md'", 'Skala tinggi, padding, dan ikon sejajar dengan `<vibe:button>` dan `<vibe:input>`.'],
            ['label', 'string | null', 'null', 'Judul di atas mode kotak, atau teks tombol saat `$slot` kosong.'],
            ['description', 'string | null', 'null', 'Teks bantuan tambahan yang ditampilkan di atas mode kotak.'],
            ['copyLabel', 'string | null', 'null', 'Teks tombol idle atau judul tooltip kustom (`__("vibe/clipboard.copy")`).'],
            ['copiedLabel', 'string | null', 'null', 'Pesan status yang tampil dan diumumkan `role="status"` setelah berhasil disalin.'],
            ['failedLabel', 'string | null', 'null', 'Pesan feedback ketika izin clipboard browser ditolak.'],
            ['bubble', "'top' | 'bottom' | 'left' | 'right' | false", "'top'", 'Arah gelembung konfirmasi (`false` hanya mengumumkan status screen-reader).'],
            ['duration', 'int', '2000', 'Durasi milidetik sebelum status berhasil kembali ke idle (minimal 300ms).'],
            ['toast', 'bool | string', 'false', 'Memicu notifikasi Vibe Toast bersamaan dengan umpan balik inline.'],
            ['masked', 'bool', 'false', 'Menyamarkan nilai dengan titik rahasia beserta tombol intip tanpa memengaruhi teks salinan.'],
            ['prefix', 'string | null', 'null', 'Teks awalan (misalnya `$`) di bagian depan mode kotak `field` atau `code`.'],
            ['icon', 'string | null', 'null', 'Markup SVG ikon kustom pengganti ikon salin/centang bawaan.'],
            ['tooltip', 'string | null', 'null', 'Atribut `title` fallback saat `ariaLabel` tidak disetel.'],
            ['ariaLabel', 'string | null', 'null', 'Label aksesibel untuk tombol salin ikon saja.'],
            ['disabled', 'bool', 'false', 'Menonaktifkan penyalinan dan interaksi tombol.'],
            ['id', 'string | null', 'Auto-generated', 'ID HTML eksplisit untuk tombol atau pembungkus kotak clipboard.'],
            ['wrapperClass', 'string | null', 'null', 'Kelas CSS tambahan yang digabungkan ke kontainer kotak luar.'],
        ],
        'events' => [
            ['window.VibeClipboard.copy(text, opts?)', 'string, object?', 'Menyalin teks secara asinkron lewat `navigator.clipboard` dengan fallback textarea.'],
            ['$vibe.copy(text, opts?)', 'string, object?', 'Wrapper magic Alpine yang meneruskan panggilan ke `VibeCore.copy()`.'],
        ],
    ],
];
